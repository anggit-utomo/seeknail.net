<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

use DateTimeImmutable;
use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Connection\TransactionInterface;
use RuntimeException;

final readonly class WorkIntentService
{
    public function __construct(
        private ConnectionInterface $connection,
        private TransactionInterface $transaction,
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

    public function enqueue(WorkIntentRequest $request): WorkIntentRecord
    {
        if ($request->externalAttemptLimit > $this->policy->providerMaximumAttempts) {
            throw new \InvalidArgumentException('Work attempt limit exceeds the active background-job policy.');
        }

        return $this->transaction->transaction(function () use ($request): WorkIntentRecord {
            $workId = self::uuid();
            $rows = $this->connection->query(
                <<<'SQL'
INSERT INTO work_intents (
    work_id, logical_key, job_type, target_id, generation, schema_version, correlation_id,
    state, available_at, deadline_at, external_attempt_limit, created_at, updated_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', ?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)
ON CONFLICT (logical_key, generation) DO NOTHING
RETURNING work_id
SQL,
                [
                    $workId,
                    $request->logicalKey,
                    $request->jobType,
                    $request->targetId,
                    $request->generation,
                    $request->schemaVersion,
                    $request->correlationId,
                    self::timestamp($request->availableAt),
                    self::timestamp($request->deadlineAt),
                    $request->externalAttemptLimit,
                ],
            );

            if ($rows === []) {
                $existing = $this->connection->query(
                    'SELECT work_id, job_type, target_id, schema_version FROM work_intents WHERE logical_key = ? AND generation = ?',
                    [$request->logicalKey, $request->generation],
                );
                if ($existing === []) {
                    throw new RuntimeException('Logical work identity conflict could not be reconciled.');
                }
                if (
                    $existing[0]['job_type'] !== $request->jobType
                    || $existing[0]['target_id'] !== $request->targetId
                    || (int) $existing[0]['schema_version'] !== $request->schemaVersion
                ) {
                    throw new RuntimeException('Logical work identity was reused with incompatible work.');
                }

                return new WorkIntentRecord(
                    $existing[0]['work_id'],
                    $request->logicalKey,
                    $request->generation,
                    false,
                );
            }

            $this->connection->execute(
                <<<'SQL'
INSERT INTO outbox_records (
    outbox_id, work_id, generation, delivery_number, event_type, state, available_at
) VALUES (?, ?, ?, 1, 'work.ready', 'pending', ?)
SQL,
                [
                    self::uuid(),
                    $workId,
                    $request->generation,
                    self::timestamp($request->availableAt),
                ],
            );

            return new WorkIntentRecord($workId, $request->logicalKey, $request->generation, true);
        });
    }

    /**
     * Claim one intent only while its durable availability and generation allow execution.
     */
    public function claim(
        string $workId,
        string $ownerId,
        DateTimeImmutable $now,
        ?int $leaseSeconds = null,
        ?int $expectedWorkGeneration = null,
    ): ?WorkClaim {
        $leaseSeconds ??= $this->policy->claimLeaseSeconds;
        if ($leaseSeconds !== $this->policy->claimLeaseSeconds) {
            throw new \InvalidArgumentException('Application lease must match the active policy.');
        }

        return $this->transaction->transaction(function () use (
            $workId,
            $ownerId,
            $now,
            $leaseSeconds,
            $expectedWorkGeneration,
        ): ?WorkClaim {
            $rows = $this->connection->query(
                <<<'SQL'
SELECT work_id, generation, state, available_at, deadline_at, lease_until, lease_generation
FROM work_intents
WHERE work_id = ?
FOR UPDATE
SQL,
                [$workId],
            );
            if ($rows === []) {
                return null;
            }
            $row = $rows[0];
            if (
                ($expectedWorkGeneration !== null && (int) $row['generation'] !== $expectedWorkGeneration)
                || !in_array($row['state'], ['pending', 'retry_wait', 'running'], true)
                || new DateTimeImmutable($row['available_at']) > $now
                || new DateTimeImmutable($row['deadline_at']) <= $now
                || ($row['state'] === 'running'
                    && $row['lease_until'] !== null
                    && new DateTimeImmutable($row['lease_until']) > $now)
            ) {
                return null;
            }

            $token = self::uuid();
            $leaseUntil = $now->modify('+' . $leaseSeconds . ' seconds');
            $leaseGeneration = (int) $row['lease_generation'] + 1;
            $this->connection->execute(
                <<<'SQL'
UPDATE work_intents
SET state = 'running', lease_owner = ?, lease_token = ?, lease_generation = ?, lease_until = ?,
    updated_at = CURRENT_TIMESTAMP
WHERE work_id = ?
SQL,
                [
                    $ownerId,
                    $token,
                    $leaseGeneration,
                    self::timestamp($leaseUntil),
                    $workId,
                ],
            );

            return new WorkClaim(
                $workId,
                $ownerId,
                $token,
                (int) $row['generation'],
                $leaseGeneration,
                $leaseUntil,
            );
        });
    }

    public function renew(WorkClaim $claim, DateTimeImmutable $now, ?int $leaseSeconds = null): bool
    {
        $leaseSeconds ??= $this->policy->claimLeaseSeconds;
        if ($leaseSeconds !== $this->policy->claimLeaseSeconds) {
            throw new \InvalidArgumentException('Application lease must match the active policy.');
        }
        $leaseUntil = $now->modify('+' . $leaseSeconds . ' seconds');
        return $this->connection->execute(
            <<<'SQL'
UPDATE work_intents
SET lease_until = ?, updated_at = CURRENT_TIMESTAMP
WHERE work_id = ? AND state = 'running' AND lease_owner = ? AND lease_token = ?
  AND generation = ? AND lease_generation = ? AND lease_until > ?
  AND lease_until > CURRENT_TIMESTAMP
SQL,
            [
                self::timestamp($leaseUntil),
                $claim->workId,
                $claim->ownerId,
                $claim->token,
                $claim->workGeneration,
                $claim->leaseGeneration,
                self::timestamp($now),
            ],
        ) === 1;
    }

    /**
     * Locks and verifies the current execution claim for one short effect transaction.
     */
    public function lockCurrentClaim(WorkClaim $claim, DateTimeImmutable $now): bool
    {
        $rows = $this->connection->query(
            <<<'SQL'
SELECT 1
FROM work_intents
WHERE work_id = ? AND state = 'running' AND lease_owner = ? AND lease_token = ?
  AND generation = ? AND lease_generation = ? AND lease_until > ? AND deadline_at > ?
FOR UPDATE
SQL,
            [
                $claim->workId,
                $claim->ownerId,
                $claim->token,
                $claim->workGeneration,
                $claim->leaseGeneration,
                self::timestamp($now),
                self::timestamp($now),
            ],
        );

        return $rows !== [];
    }

    public function complete(WorkClaim $claim, string $outcomeCode): bool
    {
        return $this->finish($claim, 'completed', $outcomeCode, null);
    }

    public function fail(WorkClaim $claim, string $reasonCode): bool
    {
        return $this->finish($claim, 'failed', $reasonCode, null);
    }

    public function requireReconciliation(WorkClaim $claim, string $reasonCode): bool
    {
        return $this->finish($claim, 'reconcile', $reasonCode, null);
    }

    public function defer(WorkClaim $claim, DateTimeImmutable $availableAt, string $reasonCode): bool
    {
        return $this->transaction->transaction(function () use ($claim, $availableAt, $reasonCode): bool {
            $changed = $this->finish($claim, 'retry_wait', $reasonCode, $availableAt);
            if (!$changed) {
                return false;
            }
            $next = $this->connection->query(
                'SELECT COALESCE(MAX(delivery_number), 0) + 1 AS next_delivery FROM outbox_records WHERE work_id = ? AND generation = ?',
                [$claim->workId, $claim->workGeneration],
            );
            $this->connection->execute(
                <<<'SQL'
INSERT INTO outbox_records (
    outbox_id, work_id, generation, delivery_number, event_type, state, available_at
) VALUES (?, ?, ?, ?, 'work.retry', 'pending', ?)
SQL,
                [
                    self::uuid(),
                    $claim->workId,
                    $claim->workGeneration,
                    (int) $next[0]['next_delivery'],
                    self::timestamp($availableAt),
                ],
            );
            $this->connection->execute(
                'UPDATE work_intents SET deferrals = deferrals + 1 WHERE work_id = ?',
                [$claim->workId],
            );

            return true;
        });
    }

    /**
     * Reserve one bounded external attempt before quota admission. A known no-dispatch
     * outcome must call releaseExternalAttempt; ambiguous outcomes remain consumed.
     */
    public function beginExternalAttempt(WorkClaim $claim, DateTimeImmutable $now): ?ExternalAttempt
    {
        return $this->transaction->transaction(function () use ($claim, $now): ?ExternalAttempt {
            $rows = $this->connection->query(
                <<<'SQL'
SELECT external_attempts, external_attempt_limit
FROM work_intents
WHERE work_id = ? AND state = 'running' AND lease_owner = ? AND lease_token = ?
  AND generation = ? AND lease_generation = ? AND lease_until > ? AND deadline_at > ?
  AND NOT EXISTS (
      SELECT 1 FROM work_attempts a
      WHERE a.work_id = work_intents.work_id
        AND a.state IN ('authorized', 'dispatched', 'ambiguous')
  )
FOR UPDATE
SQL,
                [
                    $claim->workId,
                    $claim->ownerId,
                    $claim->token,
                    $claim->workGeneration,
                    $claim->leaseGeneration,
                    self::timestamp($now),
                    self::timestamp($now),
                ],
            );
            if ($rows === [] || (int) $rows[0]['external_attempts'] >= (int) $rows[0]['external_attempt_limit']) {
                return null;
            }
            $attemptNumber = (int) $rows[0]['external_attempts'] + 1;
            $attemptId = self::uuid();
            $this->connection->execute(
                'UPDATE work_intents SET external_attempts = ?, updated_at = CURRENT_TIMESTAMP WHERE work_id = ?',
                [$attemptNumber, $claim->workId],
            );
            $this->connection->execute(
                <<<'SQL'
INSERT INTO work_attempts (
    attempt_id, work_id, attempt_number, attempt_kind, state, quota_attempt_id, started_at
) VALUES (?, ?, ?, 'provider', 'authorized', ?, ?)
SQL,
                [$attemptId, $claim->workId, $attemptNumber, $attemptId, self::timestamp($now)],
            );

            return new ExternalAttempt($attemptId, $attemptNumber);
        });
    }

    public function latestExternalAttemptState(string $workId): ?string
    {
        $rows = $this->connection->query(
            "SELECT state FROM work_attempts WHERE work_id = ? AND attempt_kind = 'provider' ORDER BY started_at DESC, attempt_id DESC LIMIT 1",
            [$workId],
        );

        return $rows === [] ? null : (string) $rows[0]['state'];
    }

    /**
     * Recovers expired deadlines and claims without replaying a potentially dispatched request.
     *
     * @return int Number of expired intents or claims recovered
     */
    public function reconcileExpired(DateTimeImmutable $now, int $limit = 20): int
    {
        if ($limit < 1 || $limit > 20) {
            throw new \InvalidArgumentException('Expired-work reconciliation is bounded to 20 intents.');
        }

        return $this->transaction->transaction(function () use ($now, $limit): int {
            $rows = $this->connection->query(
                <<<'SQL'
SELECT work_id, generation, state, deadline_at, external_attempts, external_attempt_limit
FROM work_intents
WHERE (deadline_at <= ? AND state IN ('pending', 'retry_wait'))
   OR (state = 'running' AND lease_until <= ?)
ORDER BY deadline_at, work_id
LIMIT ?
FOR UPDATE SKIP LOCKED
SQL,
                [self::timestamp($now), self::timestamp($now), $limit],
            );

            foreach ($rows as $row) {
                $uncertainAttempt = $this->connection->query(
                    <<<'SQL'
SELECT attempt_id
FROM work_attempts
WHERE work_id = ? AND state IN ('authorized', 'dispatched', 'ambiguous')
LIMIT 1
SQL,
                    [$row['work_id']],
                ) !== [];
                $deadlineExpired = new DateTimeImmutable($row['deadline_at']) <= $now;
                $attemptBudgetExhausted = (int) $row['external_attempts']
                    >= (int) $row['external_attempt_limit'];
                $state = $uncertainAttempt
                    ? 'reconcile'
                    : (($deadlineExpired || $attemptBudgetExhausted) ? 'failed' : 'pending');
                $outcome = match ($state) {
                    'reconcile' => $deadlineExpired
                        ? 'DEADLINE_EXPIRED_REQUIRES_RECONCILIATION'
                        : 'EXPIRED_CLAIM_HAS_UNRESOLVED_PROVIDER_ATTEMPT',
                    'failed' => $deadlineExpired
                        ? 'LOGICAL_DEADLINE_EXPIRED'
                        : 'EXTERNAL_ATTEMPT_BUDGET_EXHAUSTED',
                    default => 'EXPIRED_CLAIM_RECOVERED_WITHOUT_PROVIDER_DISPATCH',
                };
                $this->connection->execute(
                    <<<'SQL'
UPDATE work_intents
SET state = ?, outcome_code = ?, lease_owner = NULL, lease_token = NULL, lease_until = NULL,
    available_at = CASE WHEN ? = 'pending' THEN ? ELSE available_at END,
    completed_at = CASE WHEN ? = 'failed' THEN CURRENT_TIMESTAMP ELSE NULL END,
    updated_at = CURRENT_TIMESTAMP
WHERE work_id = ?
SQL,
                    [$state, $outcome, $state, self::timestamp($now), $state, $row['work_id']],
                );
                if ($state === 'pending') {
                    $next = $this->connection->query(
                        'SELECT COALESCE(MAX(delivery_number), 0) + 1 AS next_delivery FROM outbox_records WHERE work_id = ? AND generation = ?',
                        [$row['work_id'], $row['generation']],
                    );
                    $this->connection->execute(
                        <<<'SQL'
INSERT INTO outbox_records (
    outbox_id, work_id, generation, delivery_number, event_type, state, available_at
) VALUES (?, ?, ?, ?, 'work.recover', 'pending', ?)
SQL,
                        [
                            self::uuid(),
                            $row['work_id'],
                            $row['generation'],
                            (int) $next[0]['next_delivery'],
                            self::timestamp($now),
                        ],
                    );
                }
            }

            return count($rows);
        });
    }

    public function markExternalAttemptDispatched(
        WorkClaim $claim,
        ExternalAttempt $attempt,
        DateTimeImmutable $at,
    ): bool {
        return $this->connection->execute(
            <<<'SQL'
UPDATE work_attempts a
SET state = 'dispatched', started_at = ?
FROM work_intents w
WHERE a.attempt_id = ? AND a.work_id = w.work_id AND a.state = 'authorized'
  AND w.work_id = ? AND w.state = 'running' AND w.lease_token = ?
  AND w.generation = ? AND w.lease_generation = ? AND w.lease_until > ?
SQL,
            [
                self::timestamp($at),
                $attempt->attemptId,
                $claim->workId,
                $claim->token,
                $claim->workGeneration,
                $claim->leaseGeneration,
                self::timestamp($at),
            ],
        ) === 1;
    }

    /**
     * A quota denial before provider I/O releases the slot. It does not consume the
     * logical provider-attempt budget.
     */
    public function releaseExternalAttempt(
        WorkClaim $claim,
        ExternalAttempt $attempt,
        DateTimeImmutable $at,
        string $reasonCode,
        ?DateTimeImmutable $availableAt,
    ): bool {
        return $this->transaction->transaction(function () use ($claim, $attempt, $at, $reasonCode, $availableAt): bool {
            $rows = $this->connection->query(
                <<<'SQL'
SELECT external_attempts FROM work_intents
WHERE work_id = ? AND state = 'running' AND lease_owner = ? AND lease_token = ?
  AND generation = ? AND lease_generation = ? AND lease_until > ?
FOR UPDATE
SQL,
                [
                    $claim->workId,
                    $claim->ownerId,
                    $claim->token,
                    $claim->workGeneration,
                    $claim->leaseGeneration,
                    self::timestamp($at),
                ],
            );
            if ($rows === []) {
                return false;
            }
            $changed = $this->connection->execute(
                <<<'SQL'
UPDATE work_attempts SET state = 'deferred', reason_code = ?, finished_at = ?, available_at = ?
WHERE attempt_id = ? AND work_id = ? AND state = 'authorized'
SQL,
                [
                    $reasonCode,
                    self::timestamp($at),
                    $availableAt === null ? null : self::timestamp($availableAt),
                    $attempt->attemptId,
                    $claim->workId,
                ],
            );
            if ($changed !== 1) {
                return false;
            }
            $this->connection->execute(
                'UPDATE work_intents SET external_attempts = external_attempts - 1 WHERE work_id = ? AND external_attempts > 0',
                [$claim->workId],
            );

            return true;
        });
    }

    public function finishExternalAttempt(
        WorkClaim $claim,
        ExternalAttempt $attempt,
        string $state,
        string $reasonCode,
        DateTimeImmutable $at,
    ): bool {
        if (!in_array($state, ['settled', 'failed', 'ambiguous'], true)) {
            throw new \InvalidArgumentException('Provider attempt terminal state is invalid.');
        }

        return $this->connection->execute(
            <<<'SQL'
UPDATE work_attempts a
SET state = ?, reason_code = ?, finished_at = ?
FROM work_intents w
WHERE a.attempt_id = ? AND a.work_id = w.work_id AND a.state IN ('authorized', 'dispatched')
  AND w.work_id = ? AND w.state = 'running' AND w.lease_token = ?
  AND w.generation = ? AND w.lease_generation = ? AND w.lease_until > ?
SQL,
            [
                $state,
                $reasonCode,
                self::timestamp($at),
                $attempt->attemptId,
                $claim->workId,
                $claim->token,
                $claim->workGeneration,
                $claim->leaseGeneration,
                self::timestamp($at),
            ],
        ) === 1;
    }

    private function finish(
        WorkClaim $claim,
        string $state,
        string $outcomeCode,
        ?DateTimeImmutable $availableAt,
    ): bool {
        if (!in_array($state, ['completed', 'failed', 'retry_wait', 'reconcile'], true) || $outcomeCode === '') {
            throw new \InvalidArgumentException('Work completion state or outcome code is invalid.');
        }
        $timestamp = $availableAt === null ? null : self::timestamp($availableAt);
        return $this->connection->execute(
            <<<'SQL'
UPDATE work_intents
SET state = ?, available_at = COALESCE(?, available_at), outcome_code = ?,
    lease_owner = NULL, lease_token = NULL, lease_until = NULL,
    completed_at = CASE WHEN ? IN ('completed', 'failed') THEN CURRENT_TIMESTAMP ELSE NULL END,
    updated_at = CURRENT_TIMESTAMP
WHERE work_id = ? AND state = 'running' AND lease_owner = ? AND lease_token = ?
  AND generation = ? AND lease_generation = ? AND lease_until > CURRENT_TIMESTAMP
SQL,
            [
                $state,
                $timestamp,
                $outcomeCode,
                $state,
                $claim->workId,
                $claim->ownerId,
                $claim->token,
                $claim->workGeneration,
                $claim->leaseGeneration,
            ],
        ) === 1;
    }

    private static function timestamp(DateTimeImmutable $instant): string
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
