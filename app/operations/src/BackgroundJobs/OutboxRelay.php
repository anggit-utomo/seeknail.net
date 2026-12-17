<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Connection\TransactionInterface;
use Marko\Queue\QueueInterface;
use Psr\Clock\ClockInterface;
use RuntimeException;

final readonly class OutboxRelay
{
    public function __construct(
        private ConnectionInterface $connection,
        private TransactionInterface $transaction,
        private QueueInterface $queue,
        private ClockInterface $clock,
        private BackgroundJobsPolicy $policy = new BackgroundJobsPolicy(
            enabled: false,
            schedulerTickSeconds: 60,
            workerProcesses: 1,
            maximumProviderConcurrency: 1,
            bootstrapCohortSize: 10,
            claimLeaseSeconds: 60,
            leaseRenewalSeconds: 15,
            reconciliationTickSeconds: 60,
            outboxBatchSize: 20,
            scheduleCatchUpBatchSize: 20,
            providerMaximumAttempts: 3,
            providerInitialRetryDelaySeconds: 5,
            providerRetryMultiplier: 2,
            providerMaximumRetryDelaySeconds: 60,
            providerTimeoutSeconds: 15,
            logicalDeadlineSeconds: 300,
        ),
    ) {
    }

    /**
     * @return int Number of messages acknowledged by the native transport
     */
    public function relayDue(?int $limit = null): int
    {
        $limit ??= $this->policy->outboxBatchSize;
        if ($limit < 1 || $limit > $this->policy->outboxBatchSize) {
            throw new \InvalidArgumentException('Outbox relay batch exceeds its configured bound.');
        }

        $relayed = 0;
        foreach ($this->claimBatch($limit) as $record) {
            $result = $this->queue->push(new WorkIntentJob(
                $record['work_id'],
                (int) $record['generation'],
            ));
            if (!$result->pushed || $result->id === null) {
                throw new RuntimeException('Marko queue did not accept a durable work message.');
            }

            $updated = $this->connection->execute(
                <<<'SQL'
UPDATE outbox_records
SET state = 'delivered', transport_job_id = ?, delivered_at = CURRENT_TIMESTAMP,
    lease_token = NULL, lease_until = NULL
WHERE outbox_id = ? AND state = 'leased' AND lease_token = ?
SQL,
                [$result->id, $record['outbox_id'], $record['lease_token']],
            );
            if ($updated !== 1) {
                // Queue insertion may have committed. Leave the durable work to
                // duplicate-tolerant reconciliation instead of claiming success.
                continue;
            }
            $relayed++;
        }

        return $relayed;
    }

    /**
     * Rebuilds transport messages from durable intents after transport loss/ack
     * ambiguity. The application intent remains the completion authority.
     */
    public function recreateMissingTransportRows(): int
    {
        return $this->transaction->transaction(function (): int {
            $rows = $this->connection->query(
                <<<'SQL'
SELECT w.work_id, w.generation, w.available_at
FROM work_intents w
WHERE w.state IN ('pending', 'retry_wait')
  AND NOT EXISTS (
      SELECT 1 FROM jobs j
      JOIN outbox_records o ON o.transport_job_id = j.id
      WHERE o.work_id = w.work_id AND o.generation = w.generation
  )
  AND NOT EXISTS (
      SELECT 1 FROM outbox_records o
      WHERE o.work_id = w.work_id AND o.generation = w.generation
        AND o.state IN ('pending', 'leased')
  )
ORDER BY w.available_at, w.work_id
LIMIT 20
FOR UPDATE OF w SKIP LOCKED
SQL,
            );

            foreach ($rows as $row) {
                $delivery = $this->connection->query(
                    'SELECT COALESCE(MAX(delivery_number), 0) + 1 AS next_delivery FROM outbox_records WHERE work_id = ? AND generation = ?',
                    [$row['work_id'], $row['generation']],
                );
                $this->connection->execute(
                    <<<'SQL'
INSERT INTO outbox_records (
    outbox_id, work_id, generation, delivery_number, event_type, state, available_at
) VALUES (?, ?, ?, ?, 'work.reconcile', 'pending', ?)
SQL,
                    [
                        self::uuid(),
                        $row['work_id'],
                        $row['generation'],
                        (int) $delivery[0]['next_delivery'],
                        $row['available_at'],
                    ],
                );
            }

            return count($rows);
        });
    }

    public function reconcileExpiredWork(?int $limit = null): int
    {
        return (new WorkIntentService(
            $this->connection,
            $this->transaction,
            $this->policy,
        ))->reconcileExpired($this->clock->now(), $limit ?? $this->policy->outboxBatchSize);
    }

    /**
     * @return list<array{outbox_id: string, work_id: string, generation: int, lease_token: string}>
     */
    private function claimBatch(int $limit): array
    {
        return $this->transaction->transaction(function () use ($limit): array {
            $now = $this->clock->now();
            $rows = $this->connection->query(
                <<<'SQL'
SELECT outbox_id, work_id, generation
FROM outbox_records
WHERE available_at <= ?
  AND (state = 'pending' OR (state = 'leased' AND lease_until <= ?))
ORDER BY available_at, outbox_id
LIMIT ?
FOR UPDATE SKIP LOCKED
SQL,
                [self::timestamp($now), self::timestamp($now), $limit],
            );

            $claimed = [];
            foreach ($rows as $row) {
                $leaseToken = self::uuid();
                $this->connection->execute(
                    <<<'SQL'
UPDATE outbox_records
SET state = 'leased', lease_token = ?, lease_until = ?, attempts = attempts + 1
WHERE outbox_id = ?
SQL,
                    [
                        $leaseToken,
                        self::timestamp($now->modify('+60 seconds')),
                        $row['outbox_id'],
                    ],
                );
                $claimed[] = [
                    'outbox_id' => $row['outbox_id'],
                    'work_id' => $row['work_id'],
                    'generation' => (int) $row['generation'],
                    'lease_token' => $leaseToken,
                ];
            }

            return $claimed;
        });
    }

    private static function timestamp(\DateTimeImmutable $instant): string
    {
        return $instant->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d H:i:s.uP');
    }

    private static function uuid(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
        $hex = bin2hex($bytes);
        return substr($hex, 0, 8) . '-' . substr($hex, 8, 4) . '-' . substr($hex, 12, 4)
            . '-' . substr($hex, 16, 4) . '-' . substr($hex, 20);
    }
}
