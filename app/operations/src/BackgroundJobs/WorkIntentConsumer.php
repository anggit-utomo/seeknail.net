<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

use DateTimeImmutable;
use Marko\Database\Connection\ConnectionInterface;
use Marko\Queue\QueueConfig;
use Psr\Clock\ClockInterface;

final readonly class WorkIntentConsumer implements WorkIntentConsumerInterface
{
    public function __construct(
        private ConnectionInterface $connection,
        private WorkIntentService $work,
        private WorkIntentHandlerInterface $handler,
        private ClockInterface $clock,
        private BackgroundJobsPolicy $policy,
        QueueConfig $queueConfig,
    ) {
        $this->policy->assertMarkoQueueCompatible($queueConfig);
    }

    public function consume(string $workId, int $generation): void
    {
        $rows = $this->connection->query(
            'SELECT work_id, generation, state, job_type, target_id, schema_version, deadline_at, external_attempts, external_attempt_limit, deferrals FROM work_intents WHERE work_id = ?',
            [$workId],
        );
        if ($rows === [] || (int) $rows[0]['generation'] !== $generation) {
            return;
        }

        $ownerId = self::uuid();
        $claim = $this->work->claim(
            $workId,
            $ownerId,
            $this->clock->now(),
            expectedWorkGeneration: $generation,
        );
        if ($claim === null) {
            return;
        }
        if (!$this->work->renew($claim, $this->clock->now())) {
            return;
        }

        $intent = $rows[0];
        $intent['deadline_at'] = new DateTimeImmutable($intent['deadline_at']);
        try {
            $result = $this->handler->handle($claim, $intent);
        } catch (\Throwable) {
            // A handler exception can follow a committed side effect. Retain the
            // lease-fenced intent for reconciliation instead of replaying blindly.
            $this->work->requireReconciliation($claim, 'HANDLER_OUTCOME_AMBIGUOUS');
            return;
        }

        match ($result->state) {
            'completed' => $this->work->complete($claim, $result->reasonCode),
            'failed' => $this->work->fail($claim, $result->reasonCode),
            'retry_wait' => $result->availableAt === null
                ? $this->work->fail($claim, 'INVALID_RETRY_DECISION')
                : $this->work->defer($claim, $result->availableAt, $result->reasonCode),
            'reconcile' => $this->work->requireReconciliation(
                $claim,
                'RECONCILIATION_REQUIRED_' . $result->reasonCode,
            ),
            default => $this->work->fail($claim, 'INVALID_HANDLER_RESULT'),
        };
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
