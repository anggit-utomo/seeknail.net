<?php

declare(strict_types=1);

namespace App\MarketData\Ingestion;

use App\InstrumentRegistry\Persistence\InstrumentMappingRepository;
use App\InstrumentRegistry\Persistence\InstrumentRepository;
use App\InstrumentRegistry\Persistence\ProvenanceRepository;
use App\InstrumentRegistry\Persistence\RightsPolicyRepository;
use App\InstrumentRegistry\Persistence\CalendarRepository;
use App\InstrumentRegistry\Persistence\UniverseRepository;
use App\MarketData\Normalization\CanonicalDecimal;
use App\MarketData\Normalization\StableSyntheticId;
use App\MarketData\Persistence\CandleRepository;
use App\MarketData\Persistence\CandleRevision;
use App\MarketData\Persistence\ObservationSeriesRepository;
use App\MarketData\Quality\CandleQualityValidator;
use App\MarketData\Quality\QualityOutcome;
use App\ProviderGateway\Response\CandlesResponse;
use App\ProviderGateway\Exception\ProviderErrorKind;
use App\ProviderGateway\Exception\ProviderException;
use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use Marko\Database\Connection\TransactionInterface;

final readonly class CandleIngestionService
{
    private const string SYNTHETIC_PROVIDER = 'SYNTHETIC_FIXTURE';
    private const string SOURCE_OPERATION = 'candles';
    private const string NORMALIZATION_VERSION = 'm02.4-exact-decimal-v1';

    public function __construct(
        private InstrumentMappingRepository $mappings,
        private InstrumentRepository $instruments,
        private CalendarRepository $calendars,
        private UniverseRepository $universes,
        private RightsPolicyRepository $rightsPolicies,
        private ProvenanceRepository $provenance,
        private ObservationSeriesRepository $series,
        private CandleRepository $candles,
        private IngestionScopeAuthority $scopeAuthority,
        private TransactionInterface $transaction,
        private CandleQualityValidator $quality,
    ) {
    }

    /**
     * Revalidate the synthetic scope before its quota reservation is allowed to
     * reach provider I/O. Ingestion repeats these checks after the response so
     * authority changes during dispatch cannot authorize a canonical write.
     */
    public function isSyntheticExecutionAuthorized(SyntheticCandleEvidence $evidence): bool
    {
        try {
            $this->assertSyntheticRights($evidence);
        } catch (InvalidArgumentException) {
            return false;
        }

        if (
            $evidence->expectedSessionDates === []
            || in_array($this->assessFreshness($evidence), [
                FreshnessOutcome::UNKNOWN,
                FreshnessOutcome::STALE,
            ], true)
        ) {
            return false;
        }

        $instrumentId = null;
        foreach ($evidence->expectedSessionDates as $sessionDate) {
            $resolution = $this->resolveSession($sessionDate, $evidence);
            if ($resolution['state'] !== 'eligible') {
                return false;
            }
            $instrumentId = $resolution['data']['instrument']['instrument_id'];
        }

        if ($instrumentId === null) {
            return false;
        }

        $seriesMatches = $this->series->findCompatible(
            $instrumentId,
            self::SYNTHETIC_PROVIDER,
            $evidence->currency ?? 'unknown',
            $evidence->volumeUnit ?? 'unknown',
            $evidence->priceAdjustmentBasis ?? 'unknown',
            $evidence->volumeAdjustmentBasis ?? 'unknown',
            $evidence->adjustmentMethod,
            $evidence->adjustmentVersion,
            $evidence->sessionBasis,
            $evidence->normalizationVersion,
        );
        if (count($seriesMatches) !== 1) {
            return false;
        }

        return $this->isVerifiedSyntheticProvenance(
            $this->provenance->find($seriesMatches[0]['provenance_id']),
            $evidence,
        );
    }

    public function ingest(
        CandlesResponse $response,
        SyntheticCandleEvidence $evidence,
        int $expectedScopeGeneration = 1,
    ): CandleIngestionResult {
        $this->assertSyntheticRights($evidence);
        $expected = array_fill_keys($evidence->expectedSessionDates, true);
        $resolved = [];
        $globalReasons = [];
        $qualityOutcomes = [];

        foreach ($evidence->expectedSessionDates as $sessionDate) {
            $resolution = $this->resolveSession($sessionDate, $evidence);
            if ($resolution['state'] === 'excluded') {
                unset($expected[$sessionDate]);
            } elseif ($resolution['state'] === 'unknown') {
                $globalReasons[] = $resolution['reason'];
                $qualityOutcomes[] = QualityOutcome::PENDING;
            } else {
                $resolved[$sessionDate] = $resolution['data'];
            }
        }

        if ($expected !== []) {
            $dates = array_keys($expected);
            sort($dates, SORT_STRING);
            $calendarRows = $this->calendars->findSessionRevisions(
                $evidence->exchangeCode,
                $dates[0],
                $dates[array_key_last($dates)],
                $evidence->calendarVersion,
            );
            foreach ($calendarRows as $calendarRow) {
                if ($calendarRow['status'] !== 'scheduled') {
                    continue;
                }
                $date = $calendarRow['session_date'];
                $resolution = $this->resolveSession($date, $evidence);
                if ($resolution['state'] === 'unknown') {
                    $globalReasons[] = $resolution['reason'];
                } elseif ($resolution['state'] === 'eligible' && !isset($expected[$date])) {
                    $expected[$date] = true;
                    $resolved[$date] = $resolution['data'];
                }
            }
        }

        $seenDates = [];
        $observations = [];
        $outOfOrder = false;
        $lastDate = null;
        $validCount = 0;
        $acceptedCount = 0;
        $persistedCount = 0;
        $lastValidSessionDate = null;
        $correctionScopes = [];
        $firstByDate = [];
        $conflictingDates = [];
        $uniqueEntries = [];

        foreach ($response->candles as $responseIndex => $candle) {
            $timeLexeme = $candle->time->lexeme;
            $sessionDate = $evidence->sessionDateByProviderTime[$timeLexeme] ?? null;
            if ($sessionDate === null || !isset($expected[$sessionDate])) {
                $uniqueEntries[] = [
                    'index' => $responseIndex,
                    'candle' => $candle,
                    'session_date' => $sessionDate,
                ];
                continue;
            }

            $signature = $this->candleSignature($candle, $timeLexeme, $sessionDate, $evidence);
            if (!isset($firstByDate[$sessionDate])) {
                $firstByDate[$sessionDate] = [
                    'index' => $responseIndex,
                    'candle' => $candle,
                    'signature' => $signature,
                ];
                continue;
            }
            if ($firstByDate[$sessionDate]['signature'] !== $signature) {
                $conflictingDates[$sessionDate] = true;
            }
        }
        foreach ($firstByDate as $sessionDate => $entry) {
            if (!isset($conflictingDates[$sessionDate])) {
                $uniqueEntries[] = [
                    'index' => $entry['index'],
                    'candle' => $entry['candle'],
                    'session_date' => $sessionDate,
                ];
            }
        }
        usort($uniqueEntries, static fn (array $left, array $right): int => $left['index'] <=> $right['index']);
        foreach (array_keys($conflictingDates) as $sessionDate) {
            $seenDates[$sessionDate] = true;
            $globalReasons[] = 'REVISION_CONFLICT';
            $qualityOutcomes[] = QualityOutcome::PENDING;
            $observations[] = [
                'session_date' => $sessionDate,
                'disposition' => IngestionDisposition::QUARANTINE->value,
                'revision_id' => null,
                'reason_codes' => ['REVISION_CONFLICT'],
                'affected_scope' => $this->affectedScope(
                    $sessionDate,
                    $resolved[$sessionDate] ?? null,
                    $evidence,
                    'DQ-10',
                ),
            ];
        }

        foreach ($uniqueEntries as $entry) {
            $candle = $entry['candle'];
            $timeLexeme = $candle->time->lexeme;
            $sessionDate = $entry['session_date'];

            if ($sessionDate === null || !isset($expected[$sessionDate])) {
                $globalReasons[] = 'SESSION_UNKNOWN';
                $qualityOutcomes[] = QualityOutcome::PENDING;
                $observations[] = [
                    'session_date' => $sessionDate ?? '',
                    'disposition' => IngestionDisposition::QUARANTINE->value,
                    'revision_id' => null,
                    'reason_codes' => ['SESSION_UNKNOWN'],
                ];
                continue;
            }

            if ($lastDate !== null && strcmp($sessionDate, $lastDate) < 0) {
                $outOfOrder = true;
            }
            $lastDate = $sessionDate;

            $seenDates[$sessionDate] = true;

            $session = $resolved[$sessionDate] ?? null;
            if ($session === null) {
                $qualityOutcomes[] = QualityOutcome::PENDING;
                $observations[] = [
                    'session_date' => $sessionDate,
                    'disposition' => IngestionDisposition::DEFER->value,
                    'revision_id' => null,
                    'reason_codes' => ['SESSION_UNKNOWN'],
                ];
                continue;
            }

            $observedAt = $evidence->observedAtByProviderTime[$timeLexeme] ?? null;
            $completion = $evidence->completionStatusByProviderTime[$timeLexeme] ?? 'unknown';
            $zeroSemanticsVerified = $evidence->zeroVolumeSemanticsVerifiedByProviderTime[$timeLexeme] ?? false;
            if ($observedAt === null || !self::hasExplicitTimezone($observedAt)) {
                $globalReasons[] = 'PROVENANCE_MISSING';
                $qualityOutcomes[] = QualityOutcome::PENDING;
                $observations[] = [
                    'session_date' => $sessionDate,
                    'disposition' => IngestionDisposition::DEFER->value,
                    'revision_id' => null,
                    'reason_codes' => ['PROVENANCE_MISSING'],
                ];
                continue;
            }

            if (!$this->isWithinCalendarBounds($observedAt, $session['session'])) {
                $globalReasons[] = 'EVIDENCE_INCONSISTENT';
                $qualityOutcomes[] = QualityOutcome::PENDING;
                $observations[] = [
                    'session_date' => $sessionDate,
                    'disposition' => IngestionDisposition::DEFER->value,
                    'revision_id' => null,
                    'reason_codes' => ['EVIDENCE_INCONSISTENT'],
                ];
                continue;
            }

            $assessment = $this->quality->assess(
                $candle,
                $evidence->currency,
                $evidence->volumeUnit,
                $evidence->priceAdjustmentBasis,
                $evidence->volumeAdjustmentBasis,
                $zeroSemanticsVerified,
                $completion,
                $evidence->adjustmentMethod,
                $evidence->adjustmentVersion,
            );
            $qualityOutcomes[] = $assessment->outcome;
            if ($assessment->outcome !== QualityOutcome::VALID) {
                array_push($globalReasons, ...$assessment->reasonCodes);
                $quarantine = $assessment->outcome === QualityOutcome::INVALID
                    || in_array('UNIT_UNKNOWN', $assessment->reasonCodes, true);
                $observations[] = [
                    'session_date' => $sessionDate,
                    'disposition' => $quarantine
                        ? IngestionDisposition::QUARANTINE->value
                        : IngestionDisposition::DEFER->value,
                    'revision_id' => null,
                    'reason_codes' => $assessment->reasonCodes,
                    ...($quarantine ? [
                        'affected_scope' => $this->affectedScope(
                            $sessionDate,
                            $session,
                            $evidence,
                            $this->diagnosticCheckId($assessment->reasonCodes),
                        ),
                    ] : []),
                ];
                continue;
            }

            $seriesMatches = $this->series->findCompatible(
                $session['instrument']['instrument_id'],
                self::SYNTHETIC_PROVIDER,
                $evidence->currency ?? 'unknown',
                $evidence->volumeUnit ?? 'unknown',
                $evidence->priceAdjustmentBasis ?? 'unknown',
                $evidence->volumeAdjustmentBasis ?? 'unknown',
                $evidence->adjustmentMethod,
                $evidence->adjustmentVersion,
                $evidence->sessionBasis,
                $evidence->normalizationVersion,
            );
            if (count($seriesMatches) !== 1) {
                $globalReasons[] = 'BASIS_INCOMPATIBLE';
                $qualityOutcomes[] = QualityOutcome::PENDING;
                $observations[] = [
                    'session_date' => $sessionDate,
                    'disposition' => IngestionDisposition::DEFER->value,
                    'revision_id' => null,
                    'reason_codes' => ['BASIS_INCOMPATIBLE'],
                ];
                continue;
            }
            $series = $seriesMatches[0];
            $seriesProvenance = $this->provenance->find($series['provenance_id']);
            if (!$this->isVerifiedSyntheticProvenance($seriesProvenance, $evidence)) {
                $globalReasons[] = 'PROVENANCE_MISSING';
                $qualityOutcomes[] = QualityOutcome::PENDING;
                $observations[] = [
                    'session_date' => $sessionDate,
                    'disposition' => IngestionDisposition::DEFER->value,
                    'revision_id' => null,
                    'reason_codes' => ['PROVENANCE_MISSING'],
                ];
                continue;
            }

            $normalized = [
                'open' => CanonicalDecimal::fromJsonNumber($candle->open)->value,
                'high' => CanonicalDecimal::fromJsonNumber($candle->high)->value,
                'low' => CanonicalDecimal::fromJsonNumber($candle->low)->value,
                'close' => CanonicalDecimal::fromJsonNumber($candle->close)->value,
                'volume' => CanonicalDecimal::fromJsonNumber($candle->volume)->value,
            ];
            $validCount++;
            $persist = $this->persistObservation(
                $session,
                $series,
                $normalized,
                $observedAt,
                $evidence,
                $expectedScopeGeneration,
            );
            if ($persist['correction']) {
                $correctionScopes[] = [
                    'session_date' => $sessionDate,
                    'instrument_id' => $session['instrument']['instrument_id'],
                    'series_id' => $series['series_id'],
                ];
            }

            if ($persist['disposition'] === IngestionDisposition::QUARANTINE) {
                $globalReasons[] = 'REVISION_CONFLICT';
            } else {
                $acceptedCount++;
                if ($lastValidSessionDate === null || strcmp($sessionDate, $lastValidSessionDate) > 0) {
                    $lastValidSessionDate = $sessionDate;
                }
                if ($persist['persisted']) {
                    $persistedCount++;
                }
            }

            $observations[] = [
                'session_date' => $sessionDate,
                'disposition' => $persist['disposition']->value,
                'revision_id' => $persist['revision_id'],
                'reason_codes' => $persist['reason_codes'],
                ...($persist['disposition'] === IngestionDisposition::QUARANTINE ? [
                    'affected_scope' => $this->affectedScope(
                        $sessionDate,
                        $session,
                        $evidence,
                        'DQ-10',
                    ),
                ] : []),
            ];
        }

        $missingDates = array_values(array_diff(
            array_keys($expected),
            array_keys($seenDates),
        ));
        if ($missingDates !== []) {
            $globalReasons[] = 'EXPECTED_BAR_MISSING';
        }

        $expectedCount = count($expected);
        $receivedCount = count($response->candles);
        $scopeCompleteness = $expectedCount === 0
            ? ScopeCompleteness::UNAVAILABLE
            : ($missingDates === []
                ? ScopeCompleteness::COMPLETE
                : ScopeCompleteness::PARTIAL);

        if ($outOfOrder) {
            // Ordering is normalized by the verified session keys, never provider timestamps.
            usort($observations, static fn (array $a, array $b): int => strcmp($a['session_date'], $b['session_date']));
        }

        $freshness = $this->assessFreshness($evidence);
        $freshnessLimitations = [];
        if ($missingDates !== []) {
            $freshnessLimitations[] = 'EXPECTED_BAR_MISSING';
        }
        if ($freshness === FreshnessOutcome::STALE) {
            $freshnessLimitations[] = FreshnessOutcome::STALE->value;
        } elseif ($freshness === FreshnessOutcome::UNKNOWN) {
            $freshnessLimitations[] = FreshnessOutcome::UNKNOWN->value;
        }
        if ($validCount < 21) {
            $globalReasons[] = 'HISTORY_INSUFFICIENT';
        }
        $globalReasons = array_values(array_unique($globalReasons));
        $qualityOutcome = in_array(QualityOutcome::INVALID, $qualityOutcomes, true)
            ? QualityOutcome::INVALID
            : (in_array(QualityOutcome::PENDING, $qualityOutcomes, true)
                ? QualityOutcome::PENDING
                : QualityOutcome::VALID);

        $readiness = $this->readiness(
            $expectedCount,
            $acceptedCount,
            $missingDates,
            $qualityOutcome,
            $freshness,
            $scopeCompleteness,
            $globalReasons,
        );
        $disposition = $this->aggregateDisposition($globalReasons, $scopeCompleteness, $qualityOutcome);

        return new CandleIngestionResult(
            $disposition,
            $qualityOutcome,
            $readiness,
            $response->completeness,
            $scopeCompleteness,
            $freshness,
            $expectedCount,
            $receivedCount,
            $validCount,
            $persistedCount,
            $missingDates,
            $globalReasons,
            $observations,
            $lastValidSessionDate,
            $freshnessLimitations,
            $correctionScopes,
        );
    }

    public function assessProviderFailure(ProviderException $failure): CandleIngestionResult
    {
        $schemaFailure = in_array($failure->kind, [
            ProviderErrorKind::CONTRACT_VIOLATION,
            ProviderErrorKind::MALFORMED_JSON,
        ], true);
        $reasonCode = match ($failure->kind) {
            ProviderErrorKind::CONTRACT_VIOLATION,
            ProviderErrorKind::MALFORMED_JSON => 'SCHEMA_MISMATCH',
            ProviderErrorKind::RATE_LIMITED => 'QUOTA_DEFERRED',
            ProviderErrorKind::AUTHENTICATION,
            ProviderErrorKind::AUTHORIZATION_OR_PLAN_LIMIT => 'RIGHTS_RESTRICTED',
            default => 'PROVIDER_UNAVAILABLE',
        };

        return new CandleIngestionResult(
            $schemaFailure ? IngestionDisposition::QUARANTINE : IngestionDisposition::DEFER,
            $schemaFailure ? QualityOutcome::INVALID : QualityOutcome::PENDING,
            ReadinessOutcome::UNAVAILABLE,
            \App\ProviderGateway\Response\ResponseCompleteness::UNKNOWN,
            ScopeCompleteness::UNAVAILABLE,
            FreshnessOutcome::UNKNOWN,
            0,
            0,
            0,
            0,
            [],
            [$reasonCode],
            [],
            null,
            [$reasonCode],
        );
    }

    /**
     * @return array{state: 'eligible', data: array{instrument: array<string, mixed>, session: array<string, mixed>}}
     *     |array{state: 'excluded', reason: null}
     *     |array{state: 'unknown', reason: string}
     */
    private function resolveSession(string $sessionDate, SyntheticCandleEvidence $evidence): array
    {
        $mappings = $this->mappings->findEffective(
            self::SYNTHETIC_PROVIDER,
            $evidence->providerSymbol,
            $sessionDate,
        );
        if (count($mappings) !== 1 || $mappings[0]['mapping_version'] !== $evidence->mappingVersion) {
            return ['state' => 'unknown', 'reason' => 'IDENTITY_UNVERIFIED'];
        }

        $mappingEvidence = $this->provenance->find($mappings[0]['evidence_ref']);
        if (!$this->isVerifiedSyntheticProvenance($mappingEvidence, $evidence)) {
            return ['state' => 'unknown', 'reason' => 'IDENTITY_UNVERIFIED'];
        }

        $instrument = $this->instruments->findEffective($mappings[0]['instrument_id'], $sessionDate);
        if ($instrument === null
            || $instrument['listing_status'] !== 'active'
            || $instrument['coverage_status'] !== 'supported'
            || $instrument['exchange_code'] !== $evidence->exchangeCode
            || $instrument['market'] !== 'idx'
        ) {
            return ['state' => 'unknown', 'reason' => 'IDENTITY_UNVERIFIED'];
        }
        $instrumentProvenance = $this->provenance->find($instrument['provenance_id']);
        if (!$this->isVerifiedSyntheticProvenance($instrumentProvenance, $evidence)) {
            return ['state' => 'unknown', 'reason' => 'IDENTITY_UNVERIFIED'];
        }

        $calendar = $this->calendars->findSessionRevision(
            $evidence->exchangeCode,
            $sessionDate,
            $evidence->calendarVersion,
        );
        if ($calendar === null) {
            return ['state' => 'unknown', 'reason' => 'SESSION_UNKNOWN'];
        }
        if (in_array($calendar['status'], ['holiday', 'cancelled', 'closed'], true)) {
            return ['state' => 'excluded', 'reason' => null];
        }
        if ($calendar['status'] !== 'scheduled') {
            return ['state' => 'unknown', 'reason' => 'SESSION_UNKNOWN'];
        }
        $calendarProvenance = $this->provenance->find($calendar['provenance_id']);
        if (!$this->isVerifiedSyntheticProvenance($calendarProvenance, $evidence)) {
            return ['state' => 'unknown', 'reason' => 'SESSION_UNKNOWN'];
        }

        $eligibility = $this->universes->findSessionEligibility(
            $evidence->universeId,
            $calendar['calendar_revision_id'],
            $instrument['instrument_id'],
        );
        if ($eligibility === null || $eligibility['status'] === 'unknown') {
            return ['state' => 'unknown', 'reason' => 'SESSION_UNKNOWN'];
        }
        if ($eligibility['status'] === 'ineligible') {
            return ['state' => 'excluded', 'reason' => null];
        }
        if ($eligibility['status'] !== 'eligible') {
            return ['state' => 'unknown', 'reason' => 'SESSION_UNKNOWN'];
        }

        return ['state' => 'eligible', 'data' => ['instrument' => $instrument, 'session' => $calendar]];
    }

    private function assertSyntheticRights(SyntheticCandleEvidence $evidence): void
    {
        $policy = $this->rightsPolicies->find($evidence->rightsPolicyId);
        $purposes = $policy === null
            ? null
            : json_decode((string) $policy['allowed_purposes'], true);
        if ($policy === null
            || $policy['provider_code'] !== self::SYNTHETIC_PROVIDER
            || $policy['status'] !== 'synthetic_only'
            || !is_array($purposes)
            || !in_array('synthetic_test', $purposes, true)
            || new DateTimeImmutable($policy['valid_from']) > new DateTimeImmutable($evidence->assessedAt)
            || ($policy['valid_to'] !== null && new DateTimeImmutable($policy['valid_to']) <= new DateTimeImmutable($evidence->assessedAt))
        ) {
            throw new InvalidArgumentException('Current synthetic-only rights evidence is required; this policy is not a provider license grant.');
        }
    }

    /**
     * @param array<string, mixed>|null $provenance
     */
    private function isVerifiedSyntheticProvenance(
        ?array $provenance,
        SyntheticCandleEvidence $evidence,
    ): bool
    {
        return $provenance !== null
            && $provenance['provider_code'] === self::SYNTHETIC_PROVIDER
            && $provenance['source_kind'] === 'synthetic'
            && $provenance['verification_status'] === 'verified'
            && $provenance['rights_policy_id'] === $evidence->rightsPolicyId
            && $provenance['mapping_version'] === $evidence->mappingVersion
            && $provenance['normalization_version'] === $evidence->normalizationVersion;
    }

    /**
     * @param array{instrument: array<string, mixed>, session: array<string, mixed>}|null $session
     * @return array<string, string>
     */
    private function affectedScope(
        string $sessionDate,
        ?array $session,
        SyntheticCandleEvidence $evidence,
        string $checkId,
    ): array {
        return [
            'check_id' => $checkId,
            'provider_code' => self::SYNTHETIC_PROVIDER,
            'source_operation' => self::SOURCE_OPERATION,
            'provider_symbol' => $evidence->providerSymbol,
            'exchange_code' => $evidence->exchangeCode,
            'instrument_id' => $session['instrument']['instrument_id'] ?? 'unresolved',
            'session_id' => $session['session']['session_id'] ?? 'unresolved',
            'session_date' => $sessionDate,
            'timeframe' => $evidence->timeframe,
            'mapping_version' => $evidence->mappingVersion,
            'normalization_version' => $evidence->normalizationVersion,
            'rights_policy_id' => $evidence->rightsPolicyId,
            'discovered_at' => self::canonicalInstant($evidence->assessedAt),
        ];
    }

    /**
     * @param list<string> $reasonCodes
     */
    private function diagnosticCheckId(array $reasonCodes): string
    {
        if (in_array('UNIT_UNKNOWN', $reasonCodes, true)) {
            return 'DQ-08';
        }
        if (in_array('INVALID_OHLC', $reasonCodes, true)) {
            return 'DQ-07';
        }

        return 'DQ-02';
    }

    /**
     * @param array<string, mixed> $session
     * @param array<string, mixed> $series
     * @param array{open: string, high: string, low: string, close: string, volume: string} $values
     * @return array{disposition: IngestionDisposition, revision_id: ?string, persisted: bool, correction: bool, reason_codes: list<string>}
     */
    private function persistObservation(
        array $session,
        array $series,
        array $values,
        string $observedAt,
        SyntheticCandleEvidence $evidence,
        int $expectedScopeGeneration,
    ): array {
        $instrumentId = $session['instrument']['instrument_id'];
        $sessionId = $session['session']['session_id'];
        $seriesId = $series['series_id'];
        $candleId = StableSyntheticId::fromName(
            implode("\x1f", [$instrumentId, $sessionId, 'D', $seriesId]),
        );
        $canonicalObservedAt = self::canonicalInstant($observedAt);
        $provenanceId = StableSyntheticId::fromName(implode("\x1f", [
            self::SYNTHETIC_PROVIDER,
            self::SOURCE_OPERATION,
            $evidence->providerSymbol,
            $evidence->mappingVersion,
            $evidence->normalizationVersion,
            $evidence->rightsPolicyId,
            $instrumentId,
            $sessionId,
            $seriesId,
            $canonicalObservedAt,
            ...array_values($values),
        ]));
        $revisionId = StableSyntheticId::fromName(implode("\x1f", [
            $candleId,
            $provenanceId,
            ...array_values($values),
        ]));

        return $this->transaction->transaction(function () use (
            $candleId,
            $instrumentId,
            $sessionId,
            $seriesId,
            $values,
            $canonicalObservedAt,
            $provenanceId,
            $revisionId,
            $session,
            $evidence,
            $expectedScopeGeneration,
        ): array {
            $this->scopeAuthority->assertWritable($instrumentId, $seriesId, $expectedScopeGeneration);
            $resolvedCandleId = $this->candles->findOrCreateCandleId(
                $candleId,
                $instrumentId,
                $sessionId,
                'D',
                $seriesId,
            );
            $head = $this->candles->findHead($resolvedCandleId);

            if ($head !== null && $this->sameObservation($head, $values, $canonicalObservedAt, $evidence, $provenanceId)) {
                return [
                    'disposition' => IngestionDisposition::ACCEPT,
                    'revision_id' => $head['revision_id'],
                    'persisted' => false,
                    'correction' => false,
                    'reason_codes' => [],
                ];
            }

            if ($head !== null && !$evidence->allowSyntheticRevision) {
                return [
                    'disposition' => IngestionDisposition::QUARANTINE,
                    'revision_id' => $head['revision_id'],
                    'persisted' => false,
                    'correction' => false,
                    'reason_codes' => ['REVISION_CONFLICT'],
                ];
            }

            $this->provenance->saveIfAbsent([
                'provenance_id' => $provenanceId,
                'provider_code' => self::SYNTHETIC_PROVIDER,
                'source_operation' => self::SOURCE_OPERATION,
                'source_instrument_key' => $evidence->providerSymbol,
                'received_at' => self::canonicalInstant($evidence->receivedAt),
                'ingested_at' => self::canonicalInstant($evidence->assessedAt),
                'source_observed_at' => $canonicalObservedAt,
                'source_published_at' => null,
                'mapping_version' => $evidence->mappingVersion,
                'normalization_version' => $evidence->normalizationVersion,
                'rights_policy_id' => $evidence->rightsPolicyId,
                'source_kind' => 'synthetic',
                'verification_status' => 'verified',
                'upstream_revision_ref' => null,
                'authorized_payload_ref' => null,
                'input_revision_set_id' => null,
                'request_correlation_id' => 'synthetic:' . substr($provenanceId, 0, 18),
            ]);
            $this->assertStableProvenance($provenanceId, $evidence);

            $revision = new CandleRevision(
                $revisionId,
                $resolvedCandleId,
                $seriesId,
                $values['open'],
                $values['high'],
                $values['low'],
                $values['close'],
                $values['volume'],
                $evidence->currency ?? 'unknown',
                $evidence->volumeUnit ?? 'unknown',
                $canonicalObservedAt,
                'completed',
                'valid',
                $provenanceId,
                $head['revision_id'] ?? null,
            );
            $this->candles->insertRevisionAndAdvanceHead(
                $revision,
                $head === null ? 0 : (int) $head['generation'],
            );

            return [
                'disposition' => IngestionDisposition::ACCEPT,
                'revision_id' => $revisionId,
                'persisted' => true,
                'correction' => $head !== null,
                'reason_codes' => [],
            ];
        });
    }

    /**
     * @param array<string, mixed> $head
     * @param array{open: string, high: string, low: string, close: string, volume: string} $values
     */
    private function sameObservation(
        array $head,
        array $values,
        string $observedAt,
        SyntheticCandleEvidence $evidence,
        string $provenanceId,
    ): bool {
        foreach ($values as $field => $value) {
            if ($head[$field] !== $value) {
                return false;
            }
        }

        return $head['currency'] === $evidence->currency
            && $head['volume_unit'] === $evidence->volumeUnit
            && $head['completion_status'] === 'completed'
            && $head['validation_status'] === 'valid'
            && $head['provenance_id'] === $provenanceId
            && self::canonicalInstant($head['observed_at']) === $observedAt;
    }

    private function assertStableProvenance(string $provenanceId, SyntheticCandleEvidence $evidence): void
    {
        $saved = $this->provenance->find($provenanceId);
        if ($saved === null
            || $saved['provider_code'] !== self::SYNTHETIC_PROVIDER
            || $saved['source_operation'] !== self::SOURCE_OPERATION
            || $saved['mapping_version'] !== $evidence->mappingVersion
            || $saved['normalization_version'] !== $evidence->normalizationVersion
            || $saved['rights_policy_id'] !== $evidence->rightsPolicyId
            || $saved['source_kind'] !== 'synthetic'
            || $saved['verification_status'] !== 'verified'
        ) {
            throw new InvalidArgumentException('Synthetic provenance identity conflicts with existing immutable evidence.');
        }
    }

    private function candleSignature(
        \App\ProviderGateway\Response\Candle $candle,
        string $timeLexeme,
        string $sessionDate,
        SyntheticCandleEvidence $evidence,
    ): string {
        $signature = [
            $timeLexeme,
            $sessionDate,
            $evidence->observedAtByProviderTime[$timeLexeme] ?? null,
            $evidence->completionStatusByProviderTime[$timeLexeme] ?? 'unknown',
            $evidence->zeroVolumeSemanticsVerifiedByProviderTime[$timeLexeme] ?? false,
            CanonicalDecimal::fromJsonNumber($candle->open)->value,
            CanonicalDecimal::fromJsonNumber($candle->high)->value,
            CanonicalDecimal::fromJsonNumber($candle->low)->value,
            CanonicalDecimal::fromJsonNumber($candle->close)->value,
            CanonicalDecimal::fromJsonNumber($candle->volume)->value,
        ];

        return hash('sha256', json_encode($signature, JSON_THROW_ON_ERROR));
    }

    private function assessFreshness(SyntheticCandleEvidence $evidence): FreshnessOutcome
    {
        if ($evidence->expectedAvailableAt === null || $evidence->staleAfter === null) {
            return FreshnessOutcome::UNKNOWN;
        }

        $assessedAt = new DateTimeImmutable($evidence->assessedAt);
        $expected = new DateTimeImmutable($evidence->expectedAvailableAt);
        $staleAfter = new DateTimeImmutable($evidence->staleAfter);
        if ($staleAfter < $expected) {
            return FreshnessOutcome::UNKNOWN;
        }
        if ($assessedAt <= $expected) {
            return FreshnessOutcome::FRESH;
        }
        if ($assessedAt <= $staleAfter) {
            return FreshnessOutcome::DELAYED;
        }

        return FreshnessOutcome::STALE;
    }

    /**
     * @param array<string, mixed> $session
     */
    private function isWithinCalendarBounds(string $observedAt, array $session): bool
    {
        if ($session['opens_at'] === null || $session['closes_at'] === null) {
            return true;
        }

        $observed = new DateTimeImmutable($observedAt);

        return $observed >= new DateTimeImmutable($session['opens_at'])
            && $observed <= new DateTimeImmutable($session['closes_at']);
    }

    /**
     * @param list<string> $missingDates
     */
    private function readiness(
        int $expectedCount,
        int $acceptedCount,
        array $missingDates,
        QualityOutcome $qualityOutcome,
        FreshnessOutcome $freshness,
        ScopeCompleteness $scopeCompleteness,
        array $reasonCodes,
    ): ReadinessOutcome {
        if ($expectedCount < 21 || $missingDates !== [] || $qualityOutcome === QualityOutcome::INVALID
            || $scopeCompleteness !== ScopeCompleteness::COMPLETE || $freshness === FreshnessOutcome::STALE
            || in_array('REVISION_CONFLICT', $reasonCodes, true)
            || in_array('IDENTITY_UNVERIFIED', $reasonCodes, true)
            || in_array('SESSION_UNKNOWN', $reasonCodes, true)
        ) {
            return ReadinessOutcome::UNAVAILABLE;
        }
        if ($qualityOutcome === QualityOutcome::PENDING || $freshness === FreshnessOutcome::UNKNOWN
            || $freshness === FreshnessOutcome::DELAYED || $acceptedCount !== $expectedCount
        ) {
            return ReadinessOutcome::PENDING;
        }

        return ReadinessOutcome::READY;
    }

    /**
     * @param list<string> $reasons
     */
    private function aggregateDisposition(
        array $reasons,
        ScopeCompleteness $completeness,
        QualityOutcome $quality,
    ): IngestionDisposition {
        if (in_array('REVISION_CONFLICT', $reasons, true)
            || in_array('UNIT_UNKNOWN', $reasons, true)
        ) {
            return IngestionDisposition::QUARANTINE;
        }
        if ($quality === QualityOutcome::INVALID) {
            return IngestionDisposition::QUARANTINE;
        }
        if ($quality === QualityOutcome::PENDING || in_array('SESSION_UNKNOWN', $reasons, true)
            || in_array('IDENTITY_UNVERIFIED', $reasons, true)
        ) {
            return IngestionDisposition::DEFER;
        }
        if ($completeness !== ScopeCompleteness::COMPLETE || $reasons !== []) {
            return IngestionDisposition::PARTIAL;
        }

        return IngestionDisposition::ACCEPT;
    }

    private static function hasExplicitTimezone(string $instant): bool
    {
        return preg_match('/(?:Z|[+-]\d{2}(?::?\d{2})?)\z/i', $instant) === 1
            && strtotime($instant) !== false;
    }

    private static function canonicalInstant(string $instant): string
    {
        if (!self::hasExplicitTimezone($instant)) {
            throw new InvalidArgumentException('Ingestion instants require an explicit timezone.');
        }

        return (new DateTimeImmutable($instant))
            ->setTimezone(new DateTimeZone('UTC'))
            ->format('Y-m-d H:i:s.uP');
    }
}
