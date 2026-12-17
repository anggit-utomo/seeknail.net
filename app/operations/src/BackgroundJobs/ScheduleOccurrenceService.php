<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Connection\TransactionInterface;

final readonly class ScheduleOccurrenceService
{
    public function __construct(
        private ConnectionInterface $connection,
        private TransactionInterface $transaction,
        private WorkIntentService $work,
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
     * Materialize no more than 20 missed minute occurrences and 10 synthetic cohort
     * targets per occurrence. Cadence/limits are development policy, not production sizing.
     *
     * @param list<array{target_key: string, job_type: string, generation: int}> $targets
     */
    public function materializeSyntheticCatchUp(
        string $scheduleKey,
        string $scheduleVersion,
        DateTimeImmutable $now,
        array $targets,
    ): int {
        if ($scheduleKey === '' || $scheduleVersion === '') {
            throw new InvalidArgumentException('Schedule key and version are required.');
        }
        if (count($targets) > $this->policy->bootstrapCohortSize) {
            throw new InvalidArgumentException('Synthetic bootstrap cohort exceeds its configured bound.');
        }
        foreach ($targets as $target) {
            if ($target['target_key'] === '' || $target['job_type'] === '' || $target['generation'] < 1) {
                throw new InvalidArgumentException('Synthetic schedule target is invalid.');
            }
        }
        if ($targets === []) {
            return 0;
        }

        $now = $now->setTimezone(new DateTimeZone('UTC'));
        $currentMinute = $this->floorMinute($now);
        $latest = $this->connection->query(
            'SELECT MAX(due_at) AS latest_due FROM schedule_claims WHERE schedule_key = ? AND schedule_version = ?',
            [$scheduleKey, $scheduleVersion],
        );
        $next = $latest[0]['latest_due'] === null
            ? $currentMinute
            : (new DateTimeImmutable($latest[0]['latest_due']))->setTimezone(new DateTimeZone('UTC'))->modify('+60 seconds');

        $occurrences = [];
        while ($next <= $currentMinute && count($occurrences) < $this->policy->scheduleCatchUpBatchSize) {
            $occurrences[] = $next;
            $next = $next->modify('+60 seconds');
        }

        $materialized = 0;
        foreach ($occurrences as $dueAt) {
            foreach ($targets as $target) {
                $created = $this->transaction->transaction(function () use (
                    $scheduleKey,
                    $scheduleVersion,
                    $dueAt,
                    $target,
                    $now,
                ): bool {
                    $occurrenceId = self::uuid();
                    $claimed = $this->connection->query(
                        <<<'SQL'
INSERT INTO schedule_claims (
    occurrence_id, schedule_key, schedule_version, due_at, target_key,
    target_generation, state
) VALUES (?, ?, ?, ?, ?, ?, 'claimed')
ON CONFLICT (schedule_key, schedule_version, due_at, target_key) DO NOTHING
RETURNING occurrence_id
SQL,
                        [
                            $occurrenceId,
                            $scheduleKey,
                            $scheduleVersion,
                            self::timestamp($dueAt),
                            $target['target_key'],
                            $target['generation'],
                        ],
                    );
                    if ($claimed === []) {
                        return false;
                    }

                    $logicalKey = implode(':', [
                        'schedule',
                        $scheduleKey,
                        $scheduleVersion,
                        $dueAt->format('YmdHi'),
                        hash('sha256', $target['target_key']),
                    ]);
                    $intent = $this->work->enqueue(new WorkIntentRequest(
                        logicalKey: $logicalKey,
                        jobType: $target['job_type'],
                        targetId: $target['target_key'],
                        generation: $target['generation'],
                        schemaVersion: 1,
                        availableAt: $now,
                        deadlineAt: $now->modify('+300 seconds'),
                        correlationId: $occurrenceId,
                        externalAttemptLimit: $this->policy->providerMaximumAttempts,
                    ));
                    $this->connection->execute(
                        "UPDATE schedule_claims SET state = 'materialized', work_id = ? WHERE occurrence_id = ?",
                        [$intent->workId, $occurrenceId],
                    );

                    return true;
                });
                if ($created) {
                    $materialized++;
                }
            }
        }

        return $materialized;
    }

    private function floorMinute(DateTimeImmutable $instant): DateTimeImmutable
    {
        return (new DateTimeImmutable('@' . (intdiv($instant->getTimestamp(), 60) * 60)))
            ->setTimezone(new DateTimeZone('UTC'));
    }

    private static function timestamp(DateTimeImmutable $instant): string
    {
        return $instant->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s.uP');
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
