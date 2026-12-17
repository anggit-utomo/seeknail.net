<?php

declare(strict_types=1);

namespace App\MarketData\Ingestion;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Connection\TransactionInterface;

/**
 * Persists bounded ingestion progress and quarantine metadata without retaining
 * provider payloads. Market-data remains authoritative for checkpoints and gaps.
 */
final readonly class DurableIngestionState
{
    public function __construct(
        private ConnectionInterface $connection,
        private TransactionInterface $transaction,
        private CorrectionHoldReleaseAuthorizerInterface $holdReleaseAuthorizer =
            new RejectingCorrectionHoldReleaseAuthorizer(),
        private QuarantineResolutionAuthorizerInterface $quarantineResolutionAuthorizer =
            new RejectingQuarantineResolutionAuthorizer(),
    ) {
    }

    /**
     * @param list<array{
     *   session_date: string,
     *   disposition: string,
     *   revision_id: ?string,
     *   reason_codes: list<string>,
     *   affected_scope?: array<string, string>
     * }> $observations
     * @param list<string> $missingSessionDates
     * @param list<array{session_date: string, instrument_id: string, series_id: string}> $corrections
     */
    public function record(
        string $checkpointKey,
        string $workId,
        array $observations,
        string $providerCode,
        string $endpoint,
        ?string $runId,
        ?string $mappingVersion,
        string $policyVersion,
        string $actorRef,
        DateTimeImmutable $discoveredAt,
        array $missingSessionDates = [],
        array $corrections = [],
    ): void {
        if (
            $checkpointKey === ''
            || $providerCode === ''
            || $endpoint === ''
            || $policyVersion === ''
            || $actorRef === ''
        ) {
            throw new InvalidArgumentException('Ingestion checkpoint and audit metadata are required.');
        }

        $this->transaction->transaction(function () use (
            $checkpointKey,
            $workId,
            $observations,
            $providerCode,
            $endpoint,
            $runId,
            $mappingVersion,
            $policyVersion,
            $actorRef,
            $discoveredAt,
            $missingSessionDates,
            $corrections,
        ): void {
            $this->connection->execute(
                <<<'SQL'
INSERT INTO ingestion_checkpoints (checkpoint_key, generation, last_work_id, updated_at)
VALUES (?, 1, ?, CURRENT_TIMESTAMP)
ON CONFLICT (checkpoint_key) DO UPDATE
SET generation = ingestion_checkpoints.generation + 1,
    last_work_id = EXCLUDED.last_work_id,
    updated_at = CURRENT_TIMESTAMP
SQL,
                [$checkpointKey, $workId],
            );

            foreach ($missingSessionDates as $date) {
                if (preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $date) !== 1) {
                    throw new InvalidArgumentException('Missing session date must be ISO date.');
                }
                $this->connection->execute(
                    <<<'SQL'
INSERT INTO ingestion_gaps (
    gap_id, checkpoint_key, session_date, state, logical_key, reason_code, updated_at
) VALUES (?, ?, ?, 'expected', ?, 'EXPECTED_BAR_MISSING', CURRENT_TIMESTAMP)
ON CONFLICT (checkpoint_key, session_date) DO UPDATE
SET state = 'expected', reason_code = 'EXPECTED_BAR_MISSING', updated_at = CURRENT_TIMESTAMP
SQL,
                    [
                        self::uuid(),
                        $checkpointKey,
                        $date,
                        hash('sha256', $checkpointKey . "\x1f" . $date),
                    ],
                );
            }

            foreach ($observations as $observation) {
                $date = $observation['session_date'];
                if (preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $date) !== 1) {
                    throw new InvalidArgumentException('Ingestion observation session date must be ISO date.');
                }
                $disposition = $observation['disposition'];
                if ($disposition === 'quarantine') {
                    $this->recordQuarantine(
                        $checkpointKey,
                        $observation,
                        $providerCode,
                        $endpoint,
                        $runId,
                        $mappingVersion,
                        $policyVersion,
                        $actorRef,
                        $discoveredAt,
                    );
                    continue;
                }

                if ($disposition === 'defer') {
                    $gapId = self::uuid();
                    $logicalKey = hash('sha256', $checkpointKey . "\x1f" . $date);
                    $this->connection->execute(
                        <<<'SQL'
INSERT INTO ingestion_gaps (
    gap_id, checkpoint_key, session_date, state, logical_key, reason_code, updated_at
) VALUES (?, ?, ?, 'deferred', ?, ?, CURRENT_TIMESTAMP)
ON CONFLICT (checkpoint_key, session_date) DO UPDATE
SET state = 'deferred', reason_code = EXCLUDED.reason_code, updated_at = CURRENT_TIMESTAMP
SQL,
                        [
                            $gapId,
                            $checkpointKey,
                            $date,
                            $logicalKey,
                            $observation['reason_codes'][0] ?? 'INGESTION_DEFERRED',
                        ],
                    );
                    continue;
                }

                if ($disposition === 'accept') {
                    $this->connection->execute(
                        <<<'SQL'
INSERT INTO ingestion_gaps (
    gap_id, checkpoint_key, session_date, state, logical_key, updated_at
) VALUES (?, ?, ?, 'resolved', ?, CURRENT_TIMESTAMP)
ON CONFLICT (checkpoint_key, session_date) DO UPDATE
SET state = 'resolved', reason_code = NULL, updated_at = CURRENT_TIMESTAMP
SQL,
                        [
                            self::uuid(),
                            $checkpointKey,
                            $date,
                            hash('sha256', $checkpointKey . "\x1f" . $date),
                        ],
                    );
                    $this->connection->execute(
                        <<<'SQL'
UPDATE ingestion_checkpoints
SET high_water_session = GREATEST(COALESCE(high_water_session, ?::date), ?::date),
    updated_at = CURRENT_TIMESTAMP
WHERE checkpoint_key = ?
SQL,
                        [$date, $date, $checkpointKey],
                    );
                }
            }

            $targetGenerations = [];
            foreach ($corrections as $correction) {
                $date = $correction['session_date'];
                if (
                    preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $date) !== 1
                    || $correction['instrument_id'] === ''
                    || $correction['series_id'] === ''
                ) {
                    throw new InvalidArgumentException('Correction handoff scope is invalid.');
                }
                $key = hash('sha256', implode("\x1f", [
                    $workId,
                    $correction['instrument_id'],
                    $correction['series_id'],
                    $date,
                ]));
                $existing = $this->connection->query(
                    'SELECT correction_id FROM ingestion_correction_handoffs WHERE correction_key = ?',
                    [$key],
                );
                if ($existing !== []) {
                    continue;
                }
                $scopeKey = $correction['instrument_id'] . "\x1f" . $correction['series_id'];
                if (!isset($targetGenerations[$scopeKey])) {
                    $this->connection->execute(
                        <<<'SQL'
INSERT INTO ingestion_scope_authority (instrument_id, series_id, generation, held)
VALUES (?, ?, 1, FALSE)
ON CONFLICT (instrument_id, series_id) DO NOTHING
SQL,
                        [$correction['instrument_id'], $correction['series_id']],
                    );
                    $scope = $this->connection->query(
                        <<<'SQL'
UPDATE ingestion_scope_authority
SET generation = generation + 1, held = TRUE, updated_at = CURRENT_TIMESTAMP
WHERE instrument_id = ? AND series_id = ?
RETURNING generation
SQL,
                        [$correction['instrument_id'], $correction['series_id']],
                    );
                    if ($scope === []) {
                        throw new InvalidArgumentException('Correction target generation could not be advanced.');
                    }
                    $targetGenerations[$scopeKey] = (int) $scope[0]['generation'];
                }
                $this->connection->execute(
                    <<<'SQL'
INSERT INTO ingestion_correction_handoffs (
    correction_id, correction_key, source_work_id, instrument_id, series_id,
    session_date, target_generation, state, reason_code
) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', 'CORRECTION_IMPACT_REQUIRES_RECONCILIATION')
ON CONFLICT (correction_key) DO NOTHING
SQL,
                    [
                        self::uuid(),
                        $key,
                        $workId,
                        $correction['instrument_id'],
                        $correction['series_id'],
                        $date,
                        $targetGenerations[$scopeKey],
                    ],
                );
            }
        });
    }

    /**
     * @return list<array{
     *   correction_id: string,
     *   source_work_id: string,
     *   instrument_id: string,
     *   series_id: string,
     *   session_date: string,
     *   target_generation: int,
     *   state: string,
     *   reason_code: string
     * }>
     */
    public function pendingCorrectionHandoffs(int $limit = 20, ?string $afterCorrectionId = null): array
    {
        if ($limit < 1 || $limit > 20) {
            throw new InvalidArgumentException('Correction handoff reads must be bounded to 20 rows.');
        }

        return $this->connection->query(
            "SELECT correction_id, source_work_id, instrument_id, series_id, session_date, target_generation,
                    state, reason_code
             FROM ingestion_correction_handoffs
             WHERE state IN ('pending', 'reconciling')
               AND (?::uuid IS NULL OR correction_id > ?::uuid)
             ORDER BY correction_id LIMIT ?",
            [$afterCorrectionId, $afterCorrectionId, $limit],
        );
    }

    /**
     * Releases only one correction hold after a current independent authority approves it.
     */
    public function resolveCorrectionHandoff(
        string $correctionId,
        string $authorityRef,
        string $evidenceRef,
        string $actorRef,
        DateTimeImmutable $resolvedAt,
    ): bool {
        if ($correctionId === '' || $authorityRef === '' || $evidenceRef === '' || $actorRef === '') {
            throw new InvalidArgumentException('Correction hold release requires explicit authority and evidence.');
        }

        return $this->transaction->transaction(function () use (
            $correctionId,
            $authorityRef,
            $evidenceRef,
            $actorRef,
            $resolvedAt,
        ): bool {
            $rows = $this->connection->query(
                <<<'SQL'
SELECT instrument_id, series_id, target_generation, state, resolution_authority_ref,
       resolution_evidence_ref, resolved_by
FROM ingestion_correction_handoffs
WHERE correction_id = ?
FOR UPDATE
SQL,
                [$correctionId],
            );
            if ($rows === []) {
                return false;
            }
            $row = $rows[0];
            if ($row['state'] === 'reconciled') {
                return $row['resolution_authority_ref'] === $authorityRef
                    && $row['resolution_evidence_ref'] === $evidenceRef
                    && $row['resolved_by'] === $actorRef;
            }
            if (!in_array($row['state'], ['pending', 'reconciling'], true)) {
                return false;
            }
            $scope = $this->connection->query(
                <<<'SQL'
SELECT generation
FROM ingestion_scope_authority
WHERE instrument_id = ? AND series_id = ? AND held = TRUE
FOR UPDATE
SQL,
                [$row['instrument_id'], $row['series_id']],
            );
            if (
                $scope === []
                || !$this->holdReleaseAuthorizer->mayRelease(
                    $correctionId,
                    (int) $scope[0]['generation'],
                    $authorityRef,
                    $evidenceRef,
                    $actorRef,
                )
            ) {
                return false;
            }

            $updated = $this->connection->execute(
                <<<'SQL'
UPDATE ingestion_correction_handoffs
SET state = 'reconciled', resolution_authority_ref = ?, resolution_evidence_ref = ?,
    resolved_by = ?, resolved_at = ?, updated_at = CURRENT_TIMESTAMP
WHERE correction_id = ? AND state IN ('pending', 'reconciling')
SQL,
                [
                    $authorityRef,
                    $evidenceRef,
                    $actorRef,
                    self::timestamp($resolvedAt),
                    $correctionId,
                ],
            );
            if ($updated !== 1) {
                return false;
            }

            $remaining = $this->connection->query(
                <<<'SQL'
SELECT 1
FROM ingestion_correction_handoffs
WHERE instrument_id = ? AND series_id = ? AND state IN ('pending', 'reconciling', 'blocked')
LIMIT 1
SQL,
                [$row['instrument_id'], $row['series_id']],
            );
            if ($remaining === []) {
                $this->connection->execute(
                    <<<'SQL'
UPDATE ingestion_scope_authority
SET held = FALSE, updated_at = CURRENT_TIMESTAMP
WHERE instrument_id = ? AND series_id = ?
SQL,
                    [$row['instrument_id'], $row['series_id']],
                );
            }

            return true;
        });
    }

    /**
     * Resolution is explicit evidence, never a force-match or raw-payload override.
     */
    public function resolveQuarantine(
        string $quarantineId,
        string $authorityRef,
        string $evidenceRef,
        string $actorRef,
        string $resolutionRef,
        DateTimeImmutable $resolvedAt,
        string $evidenceDisposition,
        string $policyVersion,
        ?string $canonicalRevisionId = null,
    ): bool {
        if (
            $authorityRef === ''
            || $evidenceRef === ''
            || $actorRef === ''
            || $resolutionRef === ''
            || $policyVersion === ''
            || !in_array($evidenceDisposition, ['verified_valid', 'remain_quarantined', 'discard_permitted'], true)
            || ($evidenceDisposition !== 'verified_valid' && $canonicalRevisionId !== null)
        ) {
            throw new InvalidArgumentException('Quarantine resolution requires explicit authorized evidence.');
        }
        if (!$this->quarantineResolutionAuthorizer->authorizes(
            $quarantineId,
            $authorityRef,
            $evidenceRef,
            $actorRef,
            $resolutionRef,
            $evidenceDisposition,
            $policyVersion,
        )) {
            return false;
        }
        if ($evidenceDisposition === 'verified_valid' && $canonicalRevisionId === null) {
            return false;
        }

        return $this->transaction->transaction(function () use (
            $quarantineId,
            $authorityRef,
            $evidenceRef,
            $actorRef,
            $resolutionRef,
            $resolvedAt,
            $evidenceDisposition,
            $policyVersion,
            $canonicalRevisionId,
        ): bool {
            $rows = $this->connection->query(
                "SELECT disposition, affected_scope FROM quarantine_cases WHERE quarantine_id = ? FOR UPDATE",
                [$quarantineId],
            );
            if ($rows === [] || in_array($rows[0]['disposition'], ['resolved', 'rejected'], true)) {
                return false;
            }
            if ($evidenceDisposition === 'verified_valid') {
                $scope = is_string($rows[0]['affected_scope'])
                    ? json_decode($rows[0]['affected_scope'], true, flags: JSON_THROW_ON_ERROR)
                    : $rows[0]['affected_scope'];
                $instrumentId = is_array($scope) ? ($scope['instrument_id'] ?? null) : null;
                $sessionDate = is_array($scope) ? ($scope['session_date'] ?? null) : null;
                $scopeBindings = [
                    'provider_code' => $scope['provider_code'] ?? null,
                    'source_operation' => $scope['source_operation'] ?? null,
                    'provider_symbol' => $scope['provider_symbol'] ?? null,
                    'timeframe' => $scope['timeframe'] ?? null,
                    'mapping_version' => $scope['mapping_version'] ?? null,
                    'normalization_version' => $scope['normalization_version'] ?? null,
                    'rights_policy_id' => $scope['rights_policy_id'] ?? null,
                    'discovered_at' => $scope['discovered_at'] ?? null,
                ];
                if (!is_string($instrumentId) || $instrumentId === '' || $instrumentId === 'unresolved'
                    || !is_string($sessionDate) || $sessionDate === ''
                    || in_array(null, $scopeBindings, true)
                    || in_array('', $scopeBindings, true)
                ) {
                    return false;
                }
                $validated = $this->connection->query(
                    <<<'SQL'
SELECT r.revision_id
FROM candle_revisions r
JOIN candles c ON c.candle_id = r.candle_id
JOIN trading_sessions s ON s.session_id = c.session_id
JOIN provenance_records p ON p.provenance_id = r.provenance_id
JOIN rights_policies rp ON rp.rights_policy_id = p.rights_policy_id
JOIN ingestion_scope_authority a ON a.instrument_id = c.instrument_id AND a.series_id = c.series_id
WHERE r.revision_id = ?
  AND r.validation_status = 'valid'
  AND r.completion_status = 'completed'
  AND c.instrument_id = ?
  AND s.session_date = ?::date
  AND c.timeframe = ?
  AND p.provider_code = ?
  AND p.source_operation = ?
  AND p.source_instrument_key = ?
  AND p.mapping_version = ?
  AND p.normalization_version = ?
  AND p.rights_policy_id = ?::uuid
  AND r.created_at >= ?::timestamptz
  AND rp.status IN ('active', 'synthetic_only')
  AND rp.valid_from <= ?
  AND (rp.valid_to IS NULL OR rp.valid_to > ?)
  AND rp.allowed_purposes @> '["synthetic_test"]'::jsonb
  AND a.held = FALSE
FOR SHARE OF r, c, s, rp, a
SQL,
                    [
                        $canonicalRevisionId,
                        $instrumentId,
                        $sessionDate,
                        $scopeBindings['timeframe'],
                        $scopeBindings['provider_code'],
                        $scopeBindings['source_operation'],
                        $scopeBindings['provider_symbol'],
                        $scopeBindings['mapping_version'],
                        $scopeBindings['normalization_version'],
                        $scopeBindings['rights_policy_id'],
                        $scopeBindings['discovered_at'],
                        self::timestamp($resolvedAt),
                        self::timestamp($resolvedAt),
                    ],
                );
                if ($validated === []) {
                    return false;
                }
            }

            $this->connection->execute(
                <<<'SQL'
INSERT INTO quarantine_resolution_evidence (
    resolution_id, quarantine_id, authority_ref, evidence_ref, actor_ref,
    disposition, policy_version, canonical_revision_id, created_at
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
ON CONFLICT (quarantine_id, evidence_ref) DO NOTHING
SQL,
                [
                    self::uuid(),
                    $quarantineId,
                    $authorityRef,
                    $evidenceRef,
                    $actorRef,
                    $evidenceDisposition,
                    $policyVersion,
                    $canonicalRevisionId,
                    self::timestamp($resolvedAt),
                ],
            );
            if ($evidenceDisposition === 'remain_quarantined') {
                return true;
            }

            return $this->connection->execute(
                <<<'SQL'
UPDATE quarantine_cases
SET disposition = 'resolved', resolution_ref = ?, resolved_at = ?
WHERE quarantine_id = ? AND disposition IN ('open', 'deferred')
SQL,
                [$resolutionRef, self::timestamp($resolvedAt), $quarantineId],
            ) === 1;
        });
    }

    /**
     * @param array{
     *   session_date: string,
     *   disposition: string,
     *   revision_id: ?string,
     *   reason_codes: list<string>,
     *   affected_scope?: array<string, string>
     * } $observation
     */
    private function recordQuarantine(
        string $checkpointKey,
        array $observation,
        string $providerCode,
        string $endpoint,
        ?string $runId,
        ?string $mappingVersion,
        string $policyVersion,
        string $actorRef,
        DateTimeImmutable $discoveredAt,
    ): void {
        $scope = $observation['affected_scope'] ?? [];
        $caseKey = hash('sha256', implode("\x1f", [
            $checkpointKey,
            $observation['session_date'],
            $providerCode,
            $endpoint,
            $policyVersion,
            implode(',', $observation['reason_codes']),
        ]));
        $this->connection->execute(
            <<<'SQL'
INSERT INTO quarantine_cases (
    quarantine_id, case_key, subject_ref, provider_code, endpoint, run_id,
    mapping_version, policy_version, check_ids, reason_codes, affected_scope,
    disposition, actor_ref, discovered_at
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?::jsonb, ?::jsonb, ?::jsonb, 'open', ?, ?)
ON CONFLICT (case_key) DO NOTHING
SQL,
            [
                self::uuid(),
                $caseKey,
                hash('sha256', $checkpointKey . "\x1f" . $observation['session_date']),
                $providerCode,
                $endpoint,
                $runId,
                $mappingVersion,
                $policyVersion,
                json_encode(isset($scope['check_id']) ? [$scope['check_id']] : [], JSON_THROW_ON_ERROR),
                json_encode($observation['reason_codes'], JSON_THROW_ON_ERROR),
                json_encode($scope, JSON_THROW_ON_ERROR),
                $actorRef,
                self::timestamp($discoveredAt),
            ],
        );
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
