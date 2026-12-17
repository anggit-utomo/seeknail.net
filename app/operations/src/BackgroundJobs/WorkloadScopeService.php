<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

use DateTimeImmutable;
use InvalidArgumentException;
use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Connection\TransactionInterface;
use RuntimeException;

final readonly class WorkloadScopeService
{
    public function __construct(
        private ConnectionInterface $connection,
        private TransactionInterface $transaction,
        private WorkIntentService $work,
        private BackgroundJobsPolicy $policy,
    ) {
    }

    /**
     * @param list<array{target_key: string, job_type: string, generation: int}> $targets
     */
    public function register(
        string $scopeKey,
        string $scopeVersion,
        string $workClass,
        array $targets,
        DateTimeImmutable $startsAt,
    ): string {
        if (
            $scopeKey === ''
            || $scopeVersion === ''
            || !in_array($workClass, ['mandatory', 'optional'], true)
            || $targets === []
            || count($targets) > 10000
        ) {
            throw new InvalidArgumentException('Workload scope identity, class, and bounded targets are required.');
        }
        $seen = [];
        foreach ($targets as $target) {
            if (
                $target['target_key'] === ''
                || $target['job_type'] === ''
                || $target['generation'] < 1
                || isset($seen[$target['target_key']])
            ) {
                throw new InvalidArgumentException('Workload scope targets must be valid and unique.');
            }
            $seen[$target['target_key']] = true;
        }

        $encodedTargets = json_encode($targets, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        $scopeHash = hash('sha256', $encodedTargets);

        return $this->transaction->transaction(function () use (
            $scopeKey,
            $scopeVersion,
            $workClass,
            $targets,
            $startsAt,
            $scopeHash,
        ): string {
            $existing = $this->connection->query(
                'SELECT scope_id, scope_version, work_class, scope_hash FROM workload_scope_manifests WHERE scope_key = ? FOR UPDATE',
                [$scopeKey],
            );
            if ($existing !== []) {
                if (
                    $existing[0]['scope_version'] !== $scopeVersion
                    || $existing[0]['work_class'] !== $workClass
                    || $existing[0]['scope_hash'] !== $scopeHash
                ) {
                    throw new RuntimeException('Frozen workload scope identity cannot be changed or reused.');
                }

                return $existing[0]['scope_id'];
            }

            $scopeId = self::uuid();
            $timestamp = self::timestamp($startsAt);
            $this->connection->execute(
                <<<'SQL'
INSERT INTO workload_scope_manifests (
    scope_id, scope_key, scope_version, work_class, state, scope_hash,
    target_count, next_target_ordinal, next_cohort_at, created_at, updated_at
) VALUES (?, ?, ?, ?, 'active', ?, ?, 0, ?, ?, ?)
SQL,
                [
                    $scopeId,
                    $scopeKey,
                    $scopeVersion,
                    $workClass,
                    $scopeHash,
                    count($targets),
                    $timestamp,
                    $timestamp,
                    $timestamp,
                ],
            );
            foreach ($targets as $ordinal => $target) {
                $this->connection->execute(
                    <<<'SQL'
INSERT INTO workload_scope_targets (scope_id, target_ordinal, target_key, job_type, target_generation)
VALUES (?, ?, ?, ?, ?)
SQL,
                    [$scopeId, $ordinal, $target['target_key'], $target['job_type'], $target['generation']],
                );
            }

            return $scopeId;
        });
    }

    public function suspendOptional(string $scopeKey, DateTimeImmutable $at): bool
    {
        return $this->transaction->transaction(function () use ($scopeKey, $at): bool {
            return $this->connection->execute(
                <<<'SQL'
UPDATE workload_scope_manifests
SET state = 'suspended', updated_at = ?
WHERE scope_key = ? AND work_class = 'optional' AND state = 'active'
SQL,
                [self::timestamp($at), $scopeKey],
            ) === 1;
        });
    }

    public function resumeOptional(string $scopeKey, DateTimeImmutable $at): bool
    {
        return $this->transaction->transaction(function () use ($scopeKey, $at): bool {
            return $this->connection->execute(
                <<<'SQL'
UPDATE workload_scope_manifests
SET state = 'active', next_cohort_at = ?, updated_at = ?
WHERE scope_key = ? AND work_class = 'optional' AND state = 'suspended'
SQL,
                [self::timestamp($at), self::timestamp($at), $scopeKey],
            ) === 1;
        });
    }

    /**
     * Materialize one paced cohort. Optional work yields the configured reserve
     * to already-pending mandatory targets and can be durably suspended at any time.
     */
    public function materializeNextCohort(string $scopeKey, DateTimeImmutable $now): int
    {
        return $this->transaction->transaction(function () use ($scopeKey, $now): int {
            $rows = $this->connection->query(
                'SELECT * FROM workload_scope_manifests WHERE scope_key = ? FOR UPDATE',
                [$scopeKey],
            );
            if ($rows === []) {
                return 0;
            }
            $manifest = $rows[0];
            if (
                $manifest['state'] !== 'active'
                || new DateTimeImmutable($manifest['next_cohort_at']) > $now
                || (int) $manifest['next_target_ordinal'] >= (int) $manifest['target_count']
            ) {
                return 0;
            }
            if ($manifest['work_class'] === 'optional') {
                $mandatory = $this->connection->query(
                    <<<'SQL'
SELECT COALESCE(sum(target_count - next_target_ordinal), 0) AS remaining
FROM workload_scope_manifests
WHERE work_class = 'mandatory' AND state = 'active'
SQL,
                );
                if ((int) $mandatory[0]['remaining'] >= $this->policy->protectedMandatoryReserve) {
                    return 0;
                }
            }

            $start = (int) $manifest['next_target_ordinal'];
            $limit = min($start + $this->policy->bootstrapCohortSize, (int) $manifest['target_count']);
            $targets = $this->connection->query(
                <<<'SQL'
SELECT target_ordinal, target_key, job_type, target_generation
FROM workload_scope_targets
WHERE scope_id = ? AND target_ordinal >= ? AND target_ordinal < ?
ORDER BY target_ordinal
FOR SHARE
SQL,
                [$manifest['scope_id'], $start, $limit],
            );
            if (count($targets) !== $limit - $start) {
                throw new RuntimeException('Frozen workload scope target manifest is incomplete.');
            }

            foreach ($targets as $target) {
                $this->work->enqueue(new WorkIntentRequest(
                    logicalKey: 'scope:' . $manifest['scope_key'] . ':' . $manifest['scope_version'] . ':'
                        . hash('sha256', $target['target_key']),
                    jobType: $target['job_type'],
                    targetId: $target['target_key'],
                    generation: (int) $target['target_generation'],
                    schemaVersion: 1,
                    availableAt: $now,
                    deadlineAt: $now->modify('+' . $this->policy->logicalDeadlineSeconds . ' seconds'),
                    externalAttemptLimit: $this->policy->providerMaximumAttempts,
                ));
            }

            $nextState = $limit === (int) $manifest['target_count'] ? 'completed' : 'active';
            $nextAt = self::timestamp($now->modify('+' . $this->policy->cohortPacingSeconds . ' seconds'));
            $this->connection->execute(
                <<<'SQL'
UPDATE workload_scope_manifests
SET next_target_ordinal = ?, state = ?, next_cohort_at = ?, updated_at = ?
WHERE scope_id = ?
SQL,
                [$limit, $nextState, $nextAt, self::timestamp($now), $manifest['scope_id']],
            );

            return count($targets);
        });
    }

    private static function timestamp(DateTimeImmutable $instant): string
    {
        return $instant->format('Y-m-d H:i:s.uP');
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
