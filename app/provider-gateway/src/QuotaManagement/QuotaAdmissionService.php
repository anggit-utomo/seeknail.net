<?php

declare(strict_types=1);

namespace App\ProviderGateway\QuotaManagement;

use App\ProviderGateway\Exception\ProviderErrorKind;
use App\ProviderGateway\Quota\QuotaHeaderValue;
use App\ProviderGateway\Quota\QuotaMetadata;
use App\ProviderGateway\Quota\QuotaValueState;
use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Connection\TransactionInterface;
use Throwable;

/**
 * Owns PostgreSQL quota transactions and all state transitions that can authorize dispatch.
 *
 * The quota_accounts row is the account-wide mutex. It serializes configuration,
 * every applicable-window reservation, and the local sliding-rate check.
 */
final readonly class QuotaAdmissionService
{
    public function __construct(
        private ConnectionInterface $connection,
        private TransactionInterface $transaction,
        private QuotaClock $clock,
        private ?QuotaResolutionAuthorizer $resolutionAuthorizer = null,
    ) {
    }

    public function configure(QuotaConfiguration $configuration): void
    {
        $this->transaction->transaction(function () use ($configuration): void {
            $this->connection->execute(
                <<<'SQL'
INSERT INTO quota_accounts (account_id, provider_code, account_scope_id, status)
VALUES (?, ?, ?, 'active')
ON CONFLICT (provider_code, account_scope_id) DO NOTHING
SQL,
                [$configuration->accountId, $configuration->providerCode, $configuration->accountScopeId],
            );
            $account = $this->connection->query(
                <<<'SQL'
SELECT account_id, status
FROM quota_accounts
WHERE provider_code = ? AND account_scope_id = ?
FOR UPDATE
SQL,
                [$configuration->providerCode, $configuration->accountScopeId],
            )[0] ?? null;
            if ($account === null || $account['account_id'] !== $configuration->accountId) {
                throw new InvalidArgumentException('Shared quota account identity conflicts with existing configuration.');
            }

            $this->connection->execute(
                <<<'SQL'
INSERT INTO quota_configurations (
    configuration_id, account_id, version, state, effective_at,
    daily_limit_state, daily_limit, daily_internal_limit, daily_reserve, daily_reset_timezone,
    period_limit_state, period_limit, period_internal_limit, period_reserve,
    period_starts_at, period_ends_at, rate_limit_state, rate_limit, rate_window_seconds,
    rate_policy, maximum_dispatch_duration_seconds
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'UTC', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
ON CONFLICT (configuration_id) DO NOTHING
SQL,
                [
                    $configuration->configurationId,
                    $configuration->accountId,
                    $configuration->version,
                    $configuration->status,
                    self::instant($configuration->effectiveAt),
                    $configuration->dailyLimitState,
                    $configuration->dailyLimit,
                    $configuration->dailyInternalLimit,
                    $configuration->dailyReserve,
                    $configuration->periodLimitState,
                    $configuration->periodLimit,
                    $configuration->periodInternalLimit,
                    $configuration->periodReserve,
                    self::instant($configuration->periodStartsAt),
                    self::instant($configuration->periodEndsAt),
                    $configuration->rateLimitState,
                    $configuration->rateLimit,
                    $configuration->rateWindowSeconds,
                    $configuration->ratePolicy,
                    $configuration->maximumDispatchDurationSeconds,
                ],
            );
            $stored = $this->connection->query(
                'SELECT account_id, version FROM quota_configurations WHERE configuration_id = ?',
                [$configuration->configurationId],
            )[0] ?? null;
            if ($stored === null
                || $stored['account_id'] !== $configuration->accountId
                || $stored['version'] !== $configuration->version
            ) {
                throw new InvalidArgumentException('Quota configuration identity conflicts with immutable stored configuration.');
            }

            $periodDefinitions = [
                new QuotaPeriodWindow(
                    $configuration->periodStartsAt,
                    $configuration->periodEndsAt,
                    $configuration->periodLimitState,
                    $configuration->periodLimit,
                    $configuration->periodInternalLimit,
                    $configuration->periodReserve,
                ),
                ...$configuration->additionalPeriodWindows,
            ];
            foreach ($periodDefinitions as $period) {
                $windowId = QuotaIdentifier::fromName(implode("\x1f", [
                    $configuration->accountId,
                    $configuration->configurationId,
                    'period',
                    self::instant($period->startsAt),
                    self::instant($period->endsAt),
                ]));
                $this->connection->execute(
                    <<<'SQL'
INSERT INTO quota_configuration_period_windows (
    account_id, configuration_id, window_id, starts_at, ends_at,
    limit_state, provider_limit, internal_limit, protected_reserve
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
ON CONFLICT (configuration_id, starts_at) DO NOTHING
SQL,
                    [
                        $configuration->accountId,
                        $configuration->configurationId,
                        $windowId,
                        self::instant($period->startsAt),
                        self::instant($period->endsAt),
                        $period->limitState,
                        $period->providerLimit,
                        $period->internalLimit,
                        $period->protectedReserve,
                    ],
                );
                $storedPeriod = $this->connection->query(
                    'SELECT window_id, ends_at, limit_state, provider_limit, internal_limit, protected_reserve FROM quota_configuration_period_windows WHERE configuration_id = ? AND starts_at = ?',
                    [$configuration->configurationId, self::instant($period->startsAt)],
                )[0] ?? null;
                if ($storedPeriod === null
                    || new DateTimeImmutable($storedPeriod['ends_at']) != $period->endsAt
                    || $storedPeriod['limit_state'] !== $period->limitState
                    || ($storedPeriod['provider_limit'] === null ? null : (int) $storedPeriod['provider_limit']) !== $period->providerLimit
                    || (int) $storedPeriod['internal_limit'] !== $period->internalLimit
                    || (int) $storedPeriod['protected_reserve'] !== $period->protectedReserve
                ) {
                    throw new InvalidArgumentException('Quota period window conflicts with immutable stored configuration.');
                }
            }

            foreach ($configuration->endpointWeights as $operation => $weight) {
                $this->connection->execute(
                    <<<'SQL'
INSERT INTO quota_endpoint_weights (
    configuration_id, operation, weight_state, maximum_charge
) VALUES (?, ?, ?, ?)
ON CONFLICT (configuration_id, operation) DO NOTHING
SQL,
                    [
                        $configuration->configurationId,
                        $operation,
                        $weight === null ? 'unknown' : 'known',
                        $weight,
                    ],
                );
                $storedWeight = $this->connection->query(
                    'SELECT weight_state, maximum_charge FROM quota_endpoint_weights WHERE configuration_id = ? AND operation = ?',
                    [$configuration->configurationId, $operation],
                )[0] ?? null;
                if ($storedWeight === null
                    || $storedWeight['weight_state'] !== ($weight === null ? 'unknown' : 'known')
                    || ($weight !== null && (int) $storedWeight['maximum_charge'] !== $weight)
                    || ($weight === null && $storedWeight['maximum_charge'] !== null)
                ) {
                    throw new InvalidArgumentException('Quota endpoint weight conflicts with immutable configuration.');
                }
            }

            $this->connection->execute(
                'UPDATE quota_accounts SET active_configuration_id = ?, status = ?, blocked_until = NULL WHERE account_id = ?',
                [
                    $configuration->configurationId,
                    $configuration->status === 'active' ? 'active' : 'unknown',
                    $configuration->accountId,
                ],
            );
        });
    }

    public function admit(QuotaAttemptIntent $intent): QuotaAdmissionResult
    {
        try {
            return $this->transaction->transaction(
                fn (): QuotaAdmissionResult => $this->admitWithinTransaction($intent),
            );
        } catch (Throwable) {
            // A failed or ambiguous commit never yields dispatch authority.
            return new QuotaAdmissionResult(
                QuotaAdmissionDisposition::UNCERTAIN,
                $intent->attemptId,
                'ACCOUNTING_UNAVAILABLE',
                0,
            );
        }
    }

    public function authorizeDispatch(string $attemptId): QuotaDispatchAuthorization
    {
        try {
            return $this->transaction->transaction(
                fn (): QuotaDispatchAuthorization => $this->authorizeWithinTransaction($attemptId),
            );
        } catch (Throwable) {
            // Never invoke transport when dispatch authorization commit is uncertain.
            return new QuotaDispatchAuthorization(
                QuotaAdmissionDisposition::UNCERTAIN,
                $attemptId,
                null,
                0,
                'DISPATCH_AUTHORIZATION_UNCERTAIN',
            );
        }
    }

    public function releaseUndispatched(
        string $attemptId,
        string $evidenceRef,
        ?string $dispatchToken = null,
    ): bool
    {
        if (trim($evidenceRef) === '') {
            throw new InvalidArgumentException('A known pre-dispatch cancellation requires an evidence reference.');
        }

        return $this->transaction->transaction(function () use ($attemptId, $evidenceRef, $dispatchToken): bool {
            $attempt = $this->lockAttemptAndAccount($attemptId);
            if ($attempt === null) {
                return false;
            }
            $reservationState = match ($attempt['state']) {
                'reserved' => 'reserved',
                'dispatch_authorized' => 'potential',
                default => null,
            };
            if ($reservationState === null
                || ($attempt['state'] === 'dispatch_authorized'
                    && ($dispatchToken === null || !hash_equals((string) $attempt['dispatch_token'], $dispatchToken)))
            ) {
                return false;
            }
            $counterColumn = $reservationState === 'reserved' ? 'reserved_units' : 'potential_units';
            $reservations = $this->connection->query(
                'SELECT window_id, amount FROM quota_reservations WHERE attempt_id = ? AND state = ? ORDER BY window_id',
                [$attemptId, $reservationState],
            );
            foreach ($reservations as $reservation) {
                $this->connection->execute(
                    "UPDATE quota_windows SET $counterColumn = $counterColumn - ? WHERE window_id = ? AND $counterColumn >= ?",
                    [$reservation['amount'], $reservation['window_id'], $reservation['amount']],
                );
            }
            $this->connection->execute(
                "UPDATE quota_reservations SET state = 'released', updated_at = ? WHERE attempt_id = ? AND state = ?",
                [self::instant($this->clock->now()), $attemptId, $reservationState],
            );
            $this->connection->execute(
                "UPDATE quota_rate_events SET state = 'released', updated_at = ? WHERE attempt_id = ? AND state IN ('reserved', 'counted')",
                [self::instant($this->clock->now()), $attemptId],
            );
            $this->connection->execute(
                "UPDATE quota_attempts SET state = 'released', outcome_code = 'PROVEN_NOT_DISPATCHED', resolution_evidence_ref = ?, updated_at = ?, completed_at = ? WHERE attempt_id = ? AND state = ?",
                [
                    $evidenceRef,
                    self::instant($this->clock->now()),
                    self::instant($this->clock->now()),
                    $attemptId,
                    $attempt['state'],
                ],
            );

            return true;
        });
    }

    public function recordExternalConsumption(
        string $accountId,
        string $attemptId,
        string $externalUsageId,
        int $units,
    ): void {
        if ($units < 1 || $externalUsageId === '') {
            throw new InvalidArgumentException('Synthetic external account consumption requires a positive integer and identity.');
        }

        $this->transaction->transaction(function () use ($accountId, $attemptId, $externalUsageId, $units): void {
            $account = $this->lockAccount($accountId);
            if ($account === null) {
                throw new InvalidArgumentException('Quota account is not configured.');
            }
            $configuration = $this->currentConfiguration($account, $this->clock->now());
            if ($configuration === null || $configuration['state'] !== 'active') {
                throw new InvalidArgumentException('Synthetic external usage requires an active quota configuration.');
            }
            $existing = $this->findAttempt($attemptId, true);
            $fingerprint = hash('sha256', implode("\x1f", ['external', $externalUsageId, (string) $units]));
            if ($existing !== null) {
                if ($existing['account_id'] !== $accountId
                    || $existing['request_fingerprint'] !== $fingerprint
                    || $existing['source_kind'] !== 'external_account'
                ) {
                    throw new InvalidArgumentException('External usage identity was replayed with different accounting data.');
                }

                return;
            }

            $now = $this->clock->now();
            $this->insertAttempt(
                $attemptId,
                $accountId,
                $configuration['configuration_id'],
                'external_account',
                $externalUsageId,
                $fingerprint,
                $units,
                'request_intent',
                'external_account_consumption',
                $now,
                'external_account',
            );
            $windows = $this->ensureUnitWindows($accountId, $configuration, $now, $now);
            if (count($windows) < 2) {
                throw new InvalidArgumentException('External account consumption cannot be attributed to every active quota window.');
            }
            foreach ($windows as $window) {
                $this->connection->execute(
                    'UPDATE quota_windows SET consumed_units = consumed_units + ? WHERE window_id = ?',
                    [$units, $window['window_id']],
                );
                $this->connection->execute(
                    "INSERT INTO quota_reservations (account_id, attempt_id, window_id, amount, state, created_at, updated_at) VALUES (?, ?, ?, ?, 'confirmed', ?, ?)",
                    [$accountId, $attemptId, $window['window_id'], $units, self::instant($now), self::instant($now)],
                );
            }
            $this->connection->execute(
                "UPDATE quota_attempts SET state = 'confirmed', completed_at = ?, updated_at = ? WHERE attempt_id = ?",
                [self::instant($now), self::instant($now), $attemptId],
            );
        });
    }

    /**
     * @param ProviderErrorKind|null $errorKind Null only for a successful 200 response.
     */
    public function reconcile(
        string $attemptId,
        ?int $httpStatus,
        QuotaMetadata $quota,
        ?ProviderErrorKind $errorKind,
        string $sourceKind,
    ): QuotaAdmissionDisposition {
        if (!in_array($sourceKind, ['provider_response', 'provider_exception'], true)) {
            throw new InvalidArgumentException('Quota observation source is outside the provider-gateway contract.');
        }

        try {
            return $this->transaction->transaction(function () use (
                $attemptId,
                $httpStatus,
                $quota,
                $errorKind,
                $sourceKind,
            ): QuotaAdmissionDisposition {
                $attemptHint = $this->connection->query(
                    'SELECT account_id FROM quota_attempts WHERE attempt_id = ?',
                    [$attemptId],
                )[0] ?? null;
                if ($attemptHint === null) {
                    return QuotaAdmissionDisposition::UNCERTAIN;
                }
                $this->lockAccount($attemptHint['account_id']);
                $attempt = $this->findAttempt($attemptId, true);
                if ($attempt === null) {
                    return QuotaAdmissionDisposition::UNCERTAIN;
                }

                $now = $this->clock->now();
                $observationFingerprint = hash('sha256', json_encode([
                    $sourceKind,
                    $httpStatus,
                    $errorKind?->value,
                    $quota->dailyRemaining->state->value,
                    $quota->dailyRemaining->value,
                    $quota->periodRemaining->state->value,
                    $quota->periodRemaining->value,
                    $quota->retryAfterSeconds->state->value,
                    $quota->retryAfterSeconds->value,
                ], JSON_THROW_ON_ERROR));
                $alreadyObserved = $this->connection->query(
                    'SELECT 1 AS present FROM quota_observations WHERE attempt_id = ? AND observation_fingerprint = ?',
                    [$attemptId, $observationFingerprint],
                ) !== [];
                if ($attempt['state'] === 'confirmed' && $alreadyObserved) {
                    return QuotaAdmissionDisposition::ADMITTED;
                }
                if (!in_array($attempt['state'], ['dispatch_authorized', 'uncertain'], true)) {
                    return QuotaAdmissionDisposition::UNCERTAIN;
                }
                $observationId = QuotaIdentifier::fromName($attemptId . "\x1f" . $observationFingerprint);
                $chargeConfidence = $httpStatus === 200 && $errorKind === null ? 'confirmed' : 'potential';
                $this->connection->execute(
                    <<<'SQL'
INSERT INTO quota_observations (
    observation_id, account_id, attempt_id, observation_fingerprint, observed_at,
    response_status, source_kind, charge_confidence,
    daily_header_state, daily_remaining, period_header_state, period_remaining,
    retry_after_state, retry_after_seconds, provider_error_kind
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
ON CONFLICT (attempt_id, observation_fingerprint) DO NOTHING
SQL,
                    [
                        $observationId,
                        $attempt['account_id'],
                        $attemptId,
                        $observationFingerprint,
                        self::instant($now),
                        $httpStatus,
                        $sourceKind,
                        $chargeConfidence,
                        $quota->dailyRemaining->state->value,
                        $quota->dailyRemaining->value,
                        $quota->periodRemaining->state->value,
                        $quota->periodRemaining->value,
                        $quota->retryAfterSeconds->state->value,
                        $quota->retryAfterSeconds->value,
                        $errorKind?->value,
                    ],
                );

                $this->applyProviderRemainingFloor($attemptId, 'daily', $quota->dailyRemaining);
                $this->applyProviderRemainingFloor($attemptId, 'period', $quota->periodRemaining);
                if ($errorKind === ProviderErrorKind::RATE_LIMITED) {
                    if ($quota->retryAfterSeconds->state === QuotaValueState::VALID
                        && $quota->retryAfterSeconds->value !== null
                    ) {
                        $blockedUntil = $now->modify('+' . $quota->retryAfterSeconds->value . ' seconds');
                        $this->connection->execute(
                            <<<'SQL'
UPDATE quota_accounts
SET blocked_until = CASE
    WHEN blocked_until IS NULL THEN ?
    ELSE GREATEST(blocked_until, ?)
END
WHERE account_id = ?
SQL,
                            [
                                self::instant($blockedUntil),
                                self::instant($blockedUntil),
                                $attempt['account_id'],
                            ],
                        );
                    } else {
                        $this->connection->execute(
                            "UPDATE quota_accounts SET status = 'blocked' WHERE account_id = ?",
                            [$attempt['account_id']],
                        );
                    }
                }

                if ($httpStatus === 200 && $errorKind === null) {
                    $reservations = $this->connection->query(
                        <<<'SQL'
SELECT r.window_id, r.amount, w.window_kind
FROM quota_reservations r
JOIN quota_windows w ON w.window_id = r.window_id
WHERE r.attempt_id = ? AND r.state = 'potential'
ORDER BY w.window_kind, w.starts_at, w.window_id
SQL,
                        [$attemptId],
                    );
                    $windowCounts = [];
                    foreach ($reservations as $reservation) {
                        $windowCounts[$reservation['window_kind']] = ($windowCounts[$reservation['window_kind']] ?? 0) + 1;
                    }
                    if (($windowCounts['daily'] ?? 0) !== 1
                        || ($windowCounts['period'] ?? 0) !== 1
                    ) {
                        $this->connection->execute(
                            "UPDATE quota_attempts SET state = 'uncertain', outcome_code = 'CHARGE_WINDOW_ATTRIBUTION_UNCERTAIN', response_status = ?, updated_at = ? WHERE attempt_id = ?",
                            [$httpStatus, self::instant($now), $attemptId],
                        );

                        return QuotaAdmissionDisposition::UNCERTAIN;
                    }
                    foreach ($reservations as $reservation) {
                        $this->connection->execute(
                            'UPDATE quota_windows SET potential_units = potential_units - ?, consumed_units = consumed_units + ? WHERE window_id = ? AND potential_units >= ?',
                            [
                                $reservation['amount'],
                                $reservation['amount'],
                                $reservation['window_id'],
                                $reservation['amount'],
                            ],
                        );
                    }
                    $this->connection->execute(
                        "UPDATE quota_reservations SET state = 'confirmed', updated_at = ? WHERE attempt_id = ? AND state = 'potential'",
                        [self::instant($now), $attemptId],
                    );
                    $this->connection->execute(
                        "UPDATE quota_attempts SET state = 'confirmed', outcome_code = 'PROVIDER_RESPONSE_RECONCILED', response_status = ?, provider_error_kind = NULL, updated_at = ?, completed_at = ? WHERE attempt_id = ?",
                        [$httpStatus, self::instant($now), self::instant($now), $attemptId],
                    );

                    return QuotaAdmissionDisposition::ADMITTED;
                }

                $this->connection->execute(
                    "UPDATE quota_attempts SET state = 'uncertain', outcome_code = ?, response_status = ?, provider_error_kind = ?, updated_at = ? WHERE attempt_id = ? AND state IN ('dispatch_authorized', 'uncertain')",
                    [
                        $errorKind === ProviderErrorKind::RATE_LIMITED ? 'RATE_LIMITED_CHARGE_UNCERTAIN' : 'CHARGE_UNCERTAIN',
                        $httpStatus,
                        $errorKind?->value,
                        self::instant($now),
                        $attemptId,
                    ],
                );

                return QuotaAdmissionDisposition::UNCERTAIN;
            });
        } catch (Throwable) {
            return QuotaAdmissionDisposition::UNCERTAIN;
        }
    }

    public function resolveUncertain(QuotaResolutionEvidence $evidence): bool
    {
        return $this->transaction->transaction(function () use ($evidence): bool {
            $attemptId = $evidence->attemptId;
            $attempt = $this->lockAttemptAndAccount($attemptId);
            if ($attempt === null || $attempt['state'] !== 'uncertain') {
                return false;
            }
            $now = $this->clock->now();
            $reservations = $this->connection->query(
                <<<'SQL'
SELECT r.window_id, r.amount, w.window_kind
FROM quota_reservations r
JOIN quota_windows w ON w.window_id = r.window_id
WHERE r.attempt_id = ? AND r.state = 'potential'
ORDER BY w.window_kind, w.starts_at, w.window_id
SQL,
                [$attemptId],
            );
            $candidateWindowIds = array_column($reservations, 'window_id');
            $authorizer = $this->resolutionAuthorizer;
            if ($authorizer === null
                || !$authorizer->authorizes(
                    $evidence,
                    $attempt['account_id'],
                    $attemptId,
                    $candidateWindowIds,
                )
                || $evidence->issuedAt > $now
                || $evidence->issuedAt < new DateTimeImmutable($attempt['dispatched_at'])
            ) {
                return false;
            }
            $chargedWindowIds = $evidence->chargedWindowIds;
            if ($evidence->disposition === QuotaResolutionDisposition::CONFIRMED_CHARGE) {
                $kindByWindow = [];
                foreach ($reservations as $reservation) {
                    $kindByWindow[$reservation['window_id']] = $reservation['window_kind'];
                }
                $chargedKinds = array_map(
                    static fn (string $windowId): string => $kindByWindow[$windowId] ?? '',
                    $chargedWindowIds,
                );
                if (count(array_filter($chargedKinds, static fn (string $kind): bool => $kind === 'daily')) !== 1
                    || count(array_filter($chargedKinds, static fn (string $kind): bool => $kind === 'period')) !== 1
                    || count($chargedKinds) !== 2
                ) {
                    return false;
                }
            }
            $evidenceId = QuotaIdentifier::fromName($attemptId . "\x1f" . $evidence->evidenceReference);
            $this->connection->execute(
                <<<'SQL'
INSERT INTO quota_resolution_evidence (
    evidence_id, account_id, attempt_id, disposition, evidence_reference, issued_at, recorded_at
) VALUES (?, ?, ?, ?, ?, ?, ?)
ON CONFLICT (attempt_id, evidence_reference) DO NOTHING
SQL,
                [
                    $evidenceId,
                    $attempt['account_id'],
                    $attemptId,
                    $evidence->disposition->value,
                    $evidence->evidenceReference,
                    self::instant($evidence->issuedAt),
                    self::instant($now),
                ],
            );
            foreach ($candidateWindowIds as $windowId) {
                $this->connection->execute(
                    "INSERT INTO quota_resolution_windows (evidence_id, account_id, window_id, role) VALUES (?, ?, ?, 'candidate') ON CONFLICT DO NOTHING",
                    [$evidenceId, $attempt['account_id'], $windowId],
                );
            }
            foreach ($chargedWindowIds as $windowId) {
                $this->connection->execute(
                    "INSERT INTO quota_resolution_windows (evidence_id, account_id, window_id, role) VALUES (?, ?, ?, 'charged') ON CONFLICT DO NOTHING",
                    [$evidenceId, $attempt['account_id'], $windowId],
                );
            }
            foreach ($reservations as $reservation) {
                $wasCharged = in_array($reservation['window_id'], $chargedWindowIds, true);
                if ($wasCharged) {
                    $this->connection->execute(
                        'UPDATE quota_windows SET potential_units = potential_units - ?, consumed_units = consumed_units + ? WHERE window_id = ? AND potential_units >= ?',
                        [
                            $reservation['amount'],
                            $reservation['amount'],
                            $reservation['window_id'],
                            $reservation['amount'],
                        ],
                    );
                } else {
                    $this->connection->execute(
                        'UPDATE quota_windows SET potential_units = potential_units - ? WHERE window_id = ? AND potential_units >= ?',
                        [$reservation['amount'], $reservation['window_id'], $reservation['amount']],
                    );
                }
                $this->connection->execute(
                    'UPDATE quota_reservations SET state = ?, updated_at = ? WHERE attempt_id = ? AND window_id = ? AND state = ?',
                    [
                        $wasCharged ? 'confirmed' : 'released',
                        self::instant($now),
                        $attemptId,
                        $reservation['window_id'],
                        'potential',
                    ],
                );
            }
            $this->connection->execute(
                'UPDATE quota_attempts SET state = ?, outcome_code = ?, resolution_evidence_ref = ?, updated_at = ?, completed_at = ? WHERE attempt_id = ?',
                [
                    $evidence->disposition === QuotaResolutionDisposition::CONFIRMED_CHARGE
                        ? 'confirmed'
                        : 'released',
                    $evidence->disposition === QuotaResolutionDisposition::CONFIRMED_CHARGE
                        ? 'CHARGE_CONFIRMED'
                        : 'PROVEN_NOT_CHARGED',
                    $evidence->evidenceReference,
                    self::instant($now),
                    self::instant($now),
                    $attemptId,
                ],
            );

            return true;
        });
    }

    private function admitWithinTransaction(QuotaAttemptIntent $intent): QuotaAdmissionResult
    {
        $account = $this->lockAccount($intent->accountId);
        if ($account === null) {
            return $this->blocked($intent->attemptId, 'ACCOUNT_UNKNOWN');
        }
        $now = $this->clock->now();
        if ($account['blocked_until'] !== null && new DateTimeImmutable($account['blocked_until']) > $now) {
            return new QuotaAdmissionResult(
                QuotaAdmissionDisposition::DEFERRED,
                $intent->attemptId,
                'PROVIDER_RATE_LIMIT_COOLDOWN',
                0,
                new DateTimeImmutable($account['blocked_until']),
            );
        }
        $existing = $this->findAttempt($intent->attemptId, true);
        if ($existing !== null) {
            if ($existing['account_id'] !== $intent->accountId
                || $existing['operation'] !== $intent->operation
                || $existing['request_fingerprint'] !== $intent->requestFingerprint
                || $existing['source_kind'] !== 'seeknail'
            ) {
                return $this->blocked($intent->attemptId, 'ATTEMPT_ID_CONFLICT');
            }

            return match ($existing['state']) {
                'reserved' => new QuotaAdmissionResult(
                    QuotaAdmissionDisposition::ADMITTED,
                    $intent->attemptId,
                    'IDEMPOTENT_RESERVED',
                    $this->reservationCount($intent->attemptId),
                ),
                'deferred' => new QuotaAdmissionResult(
                    QuotaAdmissionDisposition::DEFERRED,
                    $intent->attemptId,
                    (string) $existing['outcome_code'],
                    0,
                ),
                'blocked', 'released' => $this->blocked($intent->attemptId, (string) $existing['outcome_code']),
                default => new QuotaAdmissionResult(
                    QuotaAdmissionDisposition::UNCERTAIN,
                    $intent->attemptId,
                    'ATTEMPT_NOT_DISPATCHABLE',
                    $this->reservationCount($intent->attemptId),
                ),
            };
        }

        $configuration = $this->currentConfiguration($account, $now);
        if ($configuration === null) {
            $this->insertAttempt(
                $intent->attemptId,
                $intent->accountId,
                null,
                $intent->operation,
                $intent->logicalJobId,
                $intent->requestFingerprint,
                null,
                'blocked',
                'CONFIGURATION_UNKNOWN',
                $now,
            );

            return $this->blocked($intent->attemptId, 'CONFIGURATION_UNKNOWN');
        }
        $this->insertAttempt(
            $intent->attemptId,
            $intent->accountId,
            $configuration['configuration_id'],
            $intent->operation,
            $intent->logicalJobId,
            $intent->requestFingerprint,
            null,
            'request_intent',
            'REQUEST_INTENT_RECORDED',
            $now,
        );

        $activeLogicalAttempt = $this->connection->query(
            <<<'SQL'
SELECT attempt_id
FROM quota_attempts
WHERE account_id = ?
  AND logical_job_id = ?
  AND attempt_id <> ?
  AND (
      state IN ('reserved', 'dispatch_authorized')
      OR (state = 'uncertain' AND response_status IS NULL)
  )
ORDER BY created_at, attempt_id
LIMIT 1
SQL,
            [$intent->accountId, $intent->logicalJobId, $intent->attemptId],
        )[0] ?? null;
        if ($activeLogicalAttempt !== null) {
            $this->setAdmissionState($intent->attemptId, 'blocked', 'LOGICAL_JOB_ATTEMPT_ACTIVE', $now);

            return $this->blocked($intent->attemptId, 'LOGICAL_JOB_ATTEMPT_ACTIVE');
        }

        if ($account['status'] !== 'active' || $configuration['state'] !== 'active') {
            $this->setAdmissionState($intent->attemptId, 'blocked', 'ACCOUNT_OR_CONFIGURATION_NOT_ACTIVE', $now);

            return $this->blocked($intent->attemptId, 'ACCOUNT_OR_CONFIGURATION_NOT_ACTIVE');
        }
        if (new DateTimeImmutable($configuration['effective_at']) > $now) {
            $this->setAdmissionState($intent->attemptId, 'deferred', 'CONFIGURATION_NOT_YET_EFFECTIVE', $now);

            return new QuotaAdmissionResult(
                QuotaAdmissionDisposition::DEFERRED,
                $intent->attemptId,
                'CONFIGURATION_NOT_YET_EFFECTIVE',
                0,
                new DateTimeImmutable($configuration['effective_at']),
            );
        }
        if ($configuration['daily_limit_state'] === 'unknown'
            || $configuration['period_limit_state'] === 'unknown'
            || $configuration['rate_limit_state'] === 'unknown'
        ) {
            $this->setAdmissionState($intent->attemptId, 'blocked', 'LIMIT_UNKNOWN', $now);

            return $this->blocked($intent->attemptId, 'LIMIT_UNKNOWN');
        }

        $weightRows = $this->connection->query(
            'SELECT weight_state, maximum_charge FROM quota_endpoint_weights WHERE configuration_id = ? AND operation = ?',
            [$configuration['configuration_id'], $intent->operation],
        );
        if (($weightRows[0]['weight_state'] ?? null) !== 'known') {
            $this->setAdmissionState($intent->attemptId, 'blocked', 'CHARGE_UNKNOWN', $now);

            return $this->blocked($intent->attemptId, 'CHARGE_UNKNOWN');
        }
        $charge = (int) $weightRows[0]['maximum_charge'];
        $this->connection->execute(
            'UPDATE quota_attempts SET maximum_charge = ? WHERE attempt_id = ?',
            [$charge, $intent->attemptId],
        );

        $dispatchThrough = $now->modify('+' . (int) $configuration['maximum_dispatch_duration_seconds'] . ' seconds');
        $windows = $this->ensureUnitWindows($intent->accountId, $configuration, $now, $dispatchThrough);
        if (count($windows) < 2) {
            $this->setAdmissionState($intent->attemptId, 'blocked', 'WINDOW_CONFIGURATION_UNKNOWN', $now);

            return $this->blocked($intent->attemptId, 'WINDOW_CONFIGURATION_UNKNOWN');
        }
        $windows = $this->lockWindows(array_column($windows, 'window_id'));
        foreach ($windows as $window) {
            if (!$this->hasCapacity($window, $charge)) {
                $this->setAdmissionState($intent->attemptId, 'deferred', 'WINDOW_EXHAUSTED', $now);

                return new QuotaAdmissionResult(
                    QuotaAdmissionDisposition::DEFERRED,
                    $intent->attemptId,
                    'WINDOW_EXHAUSTED',
                    0,
                    new DateTimeImmutable($window['ends_at']),
                );
            }
        }

        $rateCount = $this->countSlidingRateEvents(
            $intent->accountId,
            $now->modify('-' . (int) $configuration['rate_window_seconds'] . ' seconds'),
        );
        if ($rateCount >= (int) $configuration['rate_limit']) {
            $oldest = $this->oldestSlidingRateEvent(
                $intent->accountId,
                $now->modify('-' . (int) $configuration['rate_window_seconds'] . ' seconds'),
            );
            $retryAt = $oldest?->modify('+' . (int) $configuration['rate_window_seconds'] . ' seconds');
            $this->setAdmissionState($intent->attemptId, 'deferred', 'RATE_WINDOW_EXHAUSTED', $now);

            return new QuotaAdmissionResult(
                QuotaAdmissionDisposition::DEFERRED,
                $intent->attemptId,
                'RATE_WINDOW_EXHAUSTED',
                0,
                $retryAt,
            );
        }

        foreach ($windows as $window) {
            $updated = $this->connection->execute(
                <<<'SQL'
UPDATE quota_windows
SET reserved_units = reserved_units + ?
WHERE window_id = ?
  AND capacity - protected_reserve - consumed_units - potential_units - reserved_units >= ?
SQL,
                [$charge, $window['window_id'], $charge],
            );
            if ($updated !== 1) {
                throw new InvalidArgumentException('Quota window changed during account-serialized admission.');
            }
            $this->connection->execute(
                "INSERT INTO quota_reservations (account_id, attempt_id, window_id, amount, state, created_at, updated_at) VALUES (?, ?, ?, ?, 'reserved', ?, ?)",
                [$intent->accountId, $intent->attemptId, $window['window_id'], $charge, self::instant($now), self::instant($now)],
            );
        }
        $this->connection->execute(
            "INSERT INTO quota_rate_events (attempt_id, account_id, event_at, state, created_at, updated_at) VALUES (?, ?, ?, 'reserved', ?, ?)",
            [$intent->attemptId, $intent->accountId, self::instant($now), self::instant($now), self::instant($now)],
        );
        $this->setAdmissionState($intent->attemptId, 'reserved', 'RESERVED', $now);

        return new QuotaAdmissionResult(
            QuotaAdmissionDisposition::ADMITTED,
            $intent->attemptId,
            'RESERVED',
            count($windows) + 1,
        );
    }

    private function authorizeWithinTransaction(string $attemptId): QuotaDispatchAuthorization
    {
        $attempt = $this->lockAttemptAndAccount($attemptId);
        if ($attempt === null || $attempt['state'] !== 'reserved') {
            return new QuotaDispatchAuthorization(
                QuotaAdmissionDisposition::BLOCKED,
                $attemptId,
                null,
                0,
                'ATTEMPT_NOT_RESERVED',
            );
        }
        $account = $this->connection->query(
            'SELECT status, active_configuration_id, blocked_until FROM quota_accounts WHERE account_id = ?',
            [$attempt['account_id']],
        )[0] ?? null;
        if ($account === null
            || $account['status'] !== 'active'
            || $account['active_configuration_id'] !== $attempt['configuration_id']
        ) {
            return new QuotaDispatchAuthorization(
                QuotaAdmissionDisposition::BLOCKED,
                $attemptId,
                null,
                0,
                'STALE_CONFIGURATION_FENCE',
            );
        }

        $configuration = $this->connection->query(
            'SELECT * FROM quota_configurations WHERE configuration_id = ?',
            [$attempt['configuration_id']],
        )[0] ?? null;
        if ($configuration === null || $configuration['state'] !== 'active') {
            return new QuotaDispatchAuthorization(
                QuotaAdmissionDisposition::BLOCKED,
                $attemptId,
                null,
                0,
                'CONFIGURATION_NOT_ACTIVE',
            );
        }

        $now = $this->clock->now();
        if ($account['blocked_until'] !== null && new DateTimeImmutable($account['blocked_until']) > $now) {
            return new QuotaDispatchAuthorization(
                QuotaAdmissionDisposition::DEFERRED,
                $attemptId,
                null,
                0,
                'PROVIDER_RATE_LIMIT_COOLDOWN',
                new DateTimeImmutable($account['blocked_until']),
            );
        }
        if ($configuration['daily_limit_state'] === 'unknown'
            || $configuration['period_limit_state'] === 'unknown'
            || $configuration['rate_limit_state'] === 'unknown'
        ) {
            return new QuotaDispatchAuthorization(
                QuotaAdmissionDisposition::BLOCKED,
                $attemptId,
                null,
                0,
                'LIMIT_UNKNOWN',
            );
        }
        $rateEvent = $this->connection->query(
            'SELECT event_at FROM quota_rate_events WHERE attempt_id = ? AND state = ? FOR UPDATE',
            [$attemptId, 'reserved'],
        )[0] ?? null;
        if ($rateEvent === null) {
            return new QuotaDispatchAuthorization(
                QuotaAdmissionDisposition::BLOCKED,
                $attemptId,
                null,
                0,
                'RATE_RESERVATION_MISSING',
            );
        }
        $cutoff = $now->modify('-' . (int) $configuration['rate_window_seconds'] . ' seconds');
        $activeRateCount = $this->countSlidingRateEvents($attempt['account_id'], $cutoff, $attemptId);
        if ($activeRateCount >= (int) $configuration['rate_limit']) {
            $oldest = $this->oldestSlidingRateEvent($attempt['account_id'], $cutoff, $attemptId);
            return new QuotaDispatchAuthorization(
                QuotaAdmissionDisposition::DEFERRED,
                $attemptId,
                null,
                0,
                'RATE_WINDOW_EXHAUSTED',
                $oldest?->modify('+' . (int) $configuration['rate_window_seconds'] . ' seconds'),
            );
        }

        $reservations = $this->connection->query(
            "SELECT window_id, amount FROM quota_reservations WHERE attempt_id = ? AND state = 'reserved' ORDER BY window_id",
            [$attemptId],
        );
        if (count($reservations) < 2) {
            return new QuotaDispatchAuthorization(
                QuotaAdmissionDisposition::BLOCKED,
                $attemptId,
                null,
                0,
                'MULTI_WINDOW_RESERVATION_INCOMPLETE',
            );
        }

        // A request delayed across UTC midnight is re-reserved against the new
        // daily window before the old, known-undispatched reservation is released.
        $currentWindows = $this->lockWindows(array_column(
            $this->ensureUnitWindows(
                $attempt['account_id'],
                $configuration,
                $now,
                $now->modify('+' . (int) $configuration['maximum_dispatch_duration_seconds'] . ' seconds'),
            ),
            'window_id',
        ));
        if (count($currentWindows) < 2) {
            return new QuotaDispatchAuthorization(
                QuotaAdmissionDisposition::BLOCKED,
                $attemptId,
                null,
                0,
                'WINDOW_CONFIGURATION_UNKNOWN',
            );
        }
        $existingByWindow = [];
        foreach ($reservations as $reservation) {
            $existingByWindow[$reservation['window_id']] = $reservation;
        }
        foreach ($currentWindows as $window) {
            if (!isset($existingByWindow[$window['window_id']])
                && !$this->hasCapacity($window, (int) $attempt['maximum_charge'])
            ) {
                return new QuotaDispatchAuthorization(
                    QuotaAdmissionDisposition::DEFERRED,
                    $attemptId,
                    null,
                    0,
                    'WINDOW_EXHAUSTED_AT_DISPATCH',
                    new DateTimeImmutable($window['ends_at']),
                );
            }
        }
        foreach ($currentWindows as $window) {
            if (isset($existingByWindow[$window['window_id']])) {
                continue;
            }
            $amount = (int) $existingByWindow[array_key_first($existingByWindow)]['amount'];
            $changed = $this->connection->execute(
                <<<'SQL'
UPDATE quota_windows
SET reserved_units = reserved_units + ?
WHERE window_id = ?
  AND capacity - protected_reserve - consumed_units - potential_units - reserved_units >= ?
SQL,
                [$amount, $window['window_id'], $amount],
            );
            if ($changed !== 1) {
                throw new InvalidArgumentException('Boundary reservation changed during account-serialized authorization.');
            }
            $this->connection->execute(
                "INSERT INTO quota_reservations (account_id, attempt_id, window_id, amount, state, created_at, updated_at) VALUES (?, ?, ?, ?, 'reserved', ?, ?)",
                [$attempt['account_id'], $attemptId, $window['window_id'], $amount, self::instant($now), self::instant($now)],
            );
        }
        $currentWindowIds = array_fill_keys(array_column($currentWindows, 'window_id'), true);
        foreach ($reservations as $reservation) {
            if (isset($currentWindowIds[$reservation['window_id']])) {
                continue;
            }
            $this->connection->execute(
                'UPDATE quota_windows SET reserved_units = reserved_units - ? WHERE window_id = ? AND reserved_units >= ?',
                [$reservation['amount'], $reservation['window_id'], $reservation['amount']],
            );
            $this->connection->execute(
                "UPDATE quota_reservations SET state = 'released', updated_at = ? WHERE attempt_id = ? AND window_id = ? AND state = 'reserved'",
                [self::instant($now), $attemptId, $reservation['window_id']],
            );
        }
        $reservations = $this->connection->query(
            "SELECT window_id, amount FROM quota_reservations WHERE attempt_id = ? AND state = 'reserved' ORDER BY window_id",
            [$attemptId],
        );
        if (count($reservations) !== count($currentWindowIds)) {
            throw new InvalidArgumentException('Current multi-window reservations are not complete.');
        }
        $currentWindows = $this->lockWindows(array_column($reservations, 'window_id'));
        foreach ($currentWindows as $window) {
            $ordinaryCapacity = (int) $window['capacity']
                - (int) $window['protected_reserve']
                - (int) $window['consumed_units']
                - (int) $window['potential_units']
                - (int) $window['reserved_units'];
            $providerCapacity = $window['provider_remaining_floor'] === null
                ? PHP_INT_MAX
                : (int) $window['provider_remaining_floor']
                    - (int) $window['reserved_units']
                    - (int) $window['potential_units'];
            if ($ordinaryCapacity < 0 || $providerCapacity < 0) {
                return new QuotaDispatchAuthorization(
                    QuotaAdmissionDisposition::DEFERRED,
                    $attemptId,
                    null,
                    0,
                    'WINDOW_EXHAUSTED_AT_DISPATCH',
                    new DateTimeImmutable($window['ends_at']),
                );
            }
        }

        // Refresh the local sliding-window slot only after every quota window is reserved.
        $this->connection->execute(
            "UPDATE quota_rate_events SET event_at = ?, state = 'counted', updated_at = ? WHERE attempt_id = ? AND state = 'reserved'",
            [self::instant($now), self::instant($now), $attemptId],
        );
        foreach ($reservations as $reservation) {
            $changed = $this->connection->execute(
                'UPDATE quota_windows SET reserved_units = reserved_units - ?, potential_units = potential_units + ? WHERE window_id = ? AND reserved_units >= ?',
                [
                    $reservation['amount'],
                    $reservation['amount'],
                    $reservation['window_id'],
                    $reservation['amount'],
                ],
            );
            if ($changed !== 1) {
                throw new InvalidArgumentException('Quota reservation cannot be atomically fenced for dispatch.');
            }
        }
        $this->connection->execute(
            "UPDATE quota_reservations SET state = 'potential', updated_at = ? WHERE attempt_id = ? AND state = 'reserved'",
            [self::instant($now), $attemptId],
        );
        $generation = (int) $attempt['dispatch_generation'] + 1;
        $token = QuotaIdentifier::fromName($attemptId . "\x1f" . $generation);
        $this->connection->execute(
            "UPDATE quota_attempts SET state = 'dispatch_authorized', dispatch_generation = ?, dispatch_token = ?, outcome_code = 'DISPATCH_FENCED', dispatched_at = ?, updated_at = ? WHERE attempt_id = ? AND state = 'reserved' AND dispatch_generation = ?",
            [
                $generation,
                $token,
                self::instant($now),
                self::instant($now),
                $attemptId,
                $attempt['dispatch_generation'],
            ],
        );

        return new QuotaDispatchAuthorization(
            QuotaAdmissionDisposition::ADMITTED,
            $attemptId,
            $token,
            $generation,
            'DISPATCH_FENCED',
        );
    }

    private function lockAccount(string $accountId): ?array
    {
        return $this->connection->query(
            'SELECT account_id, status, active_configuration_id, blocked_until FROM quota_accounts WHERE account_id = ? FOR UPDATE',
            [$accountId],
        )[0] ?? null;
    }

    private function currentConfiguration(array $account, DateTimeImmutable $now): ?array
    {
        if ($account['active_configuration_id'] === null) {
            return null;
        }

        return $this->connection->query(
            'SELECT * FROM quota_configurations WHERE configuration_id = ? AND account_id = ?',
            [$account['active_configuration_id'], $account['account_id']],
        )[0] ?? null;
    }

    private function findAttempt(string $attemptId, bool $forUpdate = false): ?array
    {
        return $this->connection->query(
            'SELECT * FROM quota_attempts WHERE attempt_id = ?' . ($forUpdate ? ' FOR UPDATE' : ''),
            [$attemptId],
        )[0] ?? null;
    }

    private function lockAttemptAndAccount(string $attemptId): ?array
    {
        $hint = $this->connection->query(
            'SELECT account_id FROM quota_attempts WHERE attempt_id = ?',
            [$attemptId],
        )[0] ?? null;
        if ($hint === null || $this->lockAccount($hint['account_id']) === null) {
            return null;
        }

        return $this->findAttempt($attemptId, true);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function ensureUnitWindows(
        string $accountId,
        array $configuration,
        DateTimeImmutable $from,
        DateTimeImmutable $through,
    ): array {
        $from = $from->setTimezone(new DateTimeZone('UTC'));
        $through = $through->setTimezone(new DateTimeZone('UTC'));
        if ($through < $from) {
            throw new InvalidArgumentException('Quota exposure interval cannot run backwards.');
        }

        $definitions = [];
        $dayStart = $from->setTime(0, 0, 0, 0);
        $lastDayStart = $through->setTime(0, 0, 0, 0);
        while ($dayStart <= $lastDayStart) {
            $definitions[] = [
                'kind' => 'daily',
                'window_id' => QuotaIdentifier::fromName(implode("\x1f", [
                    $accountId,
                    'daily',
                    self::instant($dayStart),
                    self::instant($dayStart->modify('+1 day')),
                ])),
                'start' => $dayStart,
                'end' => $dayStart->modify('+1 day'),
                'state' => $configuration['daily_limit_state'],
                'provider_limit' => $configuration['daily_limit'],
                'internal_limit' => (int) $configuration['daily_internal_limit'],
                'reserve' => (int) $configuration['daily_reserve'],
            ];
            $dayStart = $dayStart->modify('+1 day');
        }

        $periods = $this->connection->query(
            <<<'SQL'
SELECT window_id, starts_at, ends_at, limit_state, provider_limit, internal_limit, protected_reserve
FROM quota_configuration_period_windows
WHERE configuration_id = ?
  AND starts_at <= ?
  AND ends_at > ?
ORDER BY starts_at, window_id
SQL,
            [
                $configuration['configuration_id'],
                self::instant($through),
                self::instant($from),
            ],
        );
        $cursor = $from;
        foreach ($periods as $period) {
            $periodStart = new DateTimeImmutable($period['starts_at']);
            $periodEnd = new DateTimeImmutable($period['ends_at']);
            if ($periodStart > $cursor) {
                throw new InvalidArgumentException('Subscription period schedule has an attribution gap.');
            }
            $definitions[] = [
                'kind' => 'period',
                'window_id' => $period['window_id'],
                'start' => $periodStart,
                'end' => $periodEnd,
                'state' => $period['limit_state'],
                'provider_limit' => $period['provider_limit'],
                'internal_limit' => (int) $period['internal_limit'],
                'reserve' => (int) $period['protected_reserve'],
            ];
            if ($periodEnd > $cursor) {
                $cursor = $periodEnd;
            }
        }
        if ($periods === [] || $cursor <= $through) {
            throw new InvalidArgumentException('Subscription period schedule does not cover the full possible charging interval.');
        }

        $rows = [];
        foreach ($definitions as $definition) {
            $capacity = $definition['state'] === 'known'
                ? min((int) $definition['provider_limit'], $definition['internal_limit'])
                : $definition['internal_limit'];
            $start = self::instant($definition['start']);
            $end = self::instant($definition['end']);
            $this->connection->execute(
                <<<'SQL'
INSERT INTO quota_windows (
    window_id, account_id, configuration_id, window_kind, starts_at, ends_at,
    limit_state, capacity, protected_reserve
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
ON CONFLICT (account_id, window_kind, starts_at, ends_at) DO UPDATE
SET configuration_id = EXCLUDED.configuration_id,
    limit_state = EXCLUDED.limit_state,
    capacity = EXCLUDED.capacity,
    protected_reserve = EXCLUDED.protected_reserve
SQL,
                [
                    $definition['window_id'],
                    $accountId,
                    $configuration['configuration_id'],
                    $definition['kind'],
                    $start,
                    $end,
                    $definition['state'],
                    $capacity,
                    $definition['reserve'],
                ],
            );
            $rows[] = ['window_id' => $definition['window_id']];
        }

        return $rows;
    }

    /**
     * @param list<string> $windowIds
     * @return list<array<string, mixed>>
     */
    private function lockWindows(array $windowIds): array
    {
        $placeholders = implode(', ', array_fill(0, count($windowIds), '?'));

        return $this->connection->query(
            "SELECT * FROM quota_windows WHERE window_id IN ($placeholders) ORDER BY window_kind, starts_at, window_id FOR UPDATE",
            $windowIds,
        );
    }

    private function hasCapacity(array $window, int $amount): bool
    {
        $remaining = (int) $window['capacity']
            - (int) $window['protected_reserve']
            - (int) $window['consumed_units']
            - (int) $window['potential_units']
            - (int) $window['reserved_units'];
        if ($window['provider_remaining_floor'] !== null) {
            $remaining = min(
                $remaining,
                (int) $window['provider_remaining_floor']
                    - (int) $window['reserved_units']
                    - (int) $window['potential_units'],
            );
        }

        return $remaining >= $amount;
    }

    private function countSlidingRateEvents(
        string $accountId,
        DateTimeImmutable $cutoff,
        ?string $excludeAttemptId = null,
    ): int {
        $sql = "SELECT count(*) AS count FROM quota_rate_events WHERE account_id = ? AND event_at > ? AND state IN ('reserved', 'counted')";
        $bindings = [$accountId, self::instant($cutoff)];
        if ($excludeAttemptId !== null) {
            $sql .= ' AND attempt_id <> ?';
            $bindings[] = $excludeAttemptId;
        }

        return (int) ($this->connection->query($sql, $bindings)[0]['count'] ?? 0);
    }

    private function oldestSlidingRateEvent(
        string $accountId,
        DateTimeImmutable $cutoff,
        ?string $excludeAttemptId = null,
    ): ?DateTimeImmutable {
        $sql = "SELECT min(event_at) AS event_at FROM quota_rate_events WHERE account_id = ? AND event_at > ? AND state IN ('reserved', 'counted')";
        $bindings = [$accountId, self::instant($cutoff)];
        if ($excludeAttemptId !== null) {
            $sql .= ' AND attempt_id <> ?';
            $bindings[] = $excludeAttemptId;
        }
        $value = $this->connection->query($sql, $bindings)[0]['event_at'] ?? null;

        return $value === null ? null : new DateTimeImmutable($value);
    }

    private function insertAttempt(
        string $attemptId,
        string $accountId,
        ?string $configurationId,
        string $operation,
        string $logicalJobId,
        string $fingerprint,
        ?int $maximumCharge,
        string $state,
        string $outcomeCode,
        DateTimeImmutable $now,
        string $sourceKind = 'seeknail',
    ): void {
        $this->connection->execute(
            <<<'SQL'
INSERT INTO quota_attempts (
    attempt_id, account_id, configuration_id, operation, logical_job_id,
    request_fingerprint, maximum_charge, state, outcome_code, created_at, updated_at, source_kind
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
SQL,
            [
                $attemptId,
                $accountId,
                $configurationId,
                $operation,
                $logicalJobId,
                $fingerprint,
                $maximumCharge,
                $state,
                $outcomeCode,
                self::instant($now),
                self::instant($now),
                $sourceKind,
            ],
        );
    }

    private function setAdmissionState(string $attemptId, string $state, string $reason, DateTimeImmutable $now): void
    {
        $this->connection->execute(
            'UPDATE quota_attempts SET state = ?, outcome_code = ?, updated_at = ?, completed_at = ? WHERE attempt_id = ?',
            [$state, $reason, self::instant($now), self::instant($now), $attemptId],
        );
    }

    private function reservationCount(string $attemptId): int
    {
        return (int) ($this->connection->query(
            "SELECT count(*) AS count FROM quota_reservations WHERE attempt_id = ? AND state IN ('reserved', 'potential')",
            [$attemptId],
        )[0]['count'] ?? 0);
    }

    private function applyProviderRemainingFloor(
        string $attemptId,
        string $windowKind,
        QuotaHeaderValue $header,
    ): void {
        if ($header->state !== QuotaValueState::VALID || $header->value === null) {
            return;
        }

        $this->connection->execute(
            <<<'SQL'
UPDATE quota_windows AS w
SET provider_remaining_floor = CASE
    WHEN w.provider_remaining_floor IS NULL THEN ?
    ELSE LEAST(w.provider_remaining_floor, ?)
END
FROM quota_reservations AS r
WHERE r.attempt_id = ?
  AND r.window_id = w.window_id
  AND w.window_kind = ?
SQL,
            [$header->value, $header->value, $attemptId, $windowKind],
        );
    }

    private function blocked(string $attemptId, string $reason): QuotaAdmissionResult
    {
        return new QuotaAdmissionResult(
            QuotaAdmissionDisposition::BLOCKED,
            $attemptId,
            $reason,
            0,
        );
    }

    private static function instant(DateTimeImmutable $instant): string
    {
        return $instant->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s.uP');
    }
}
