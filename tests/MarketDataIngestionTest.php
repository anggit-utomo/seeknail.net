<?php

declare(strict_types=1);

use App\InstrumentRegistry\Persistence\InstrumentMappingRepository;
use App\MarketData\Ingestion\CandleIngestionService;
use App\MarketData\Ingestion\FreshnessOutcome;
use App\MarketData\Ingestion\IngestionDisposition;
use App\MarketData\Ingestion\ReadinessOutcome;
use App\MarketData\Ingestion\ScopeCompleteness;
use App\MarketData\Ingestion\SyntheticCandleEvidence;
use App\MarketData\Quality\QualityOutcome;
use App\MarketData\Persistence\CandleRepository;
use App\ProviderGateway\Adapter\EquticksAdapter;
use App\ProviderGateway\Exception\ProviderErrorKind;
use App\ProviderGateway\Exception\ProviderException;
use App\ProviderGateway\Json\LosslessJsonCodec;
use App\ProviderGateway\Response\ResponseCompleteness;
use App\ProviderGateway\Transport\MockTransport;
use App\ProviderGateway\Transport\TransportResponse;
use Marko\Testing\Database\RefreshDatabase;
use Marko\Testing\Database\TestDatabase;
use Marko\Testing\TestCase as MarkoTestCase;

uses(MarkoTestCase::class);

const INGESTION_IDS = [
    'rights' => 'a1000000-0000-4000-8000-000000000001',
    'provenance_instrument' => 'a2000000-0000-4000-8000-000000000001',
    'provenance_mapping' => 'a2000000-0000-4000-8000-000000000002',
    'provenance_calendar' => 'a2000000-0000-4000-8000-000000000003',
    'provenance_series' => 'a2000000-0000-4000-8000-000000000004',
    'instrument' => 'a3000000-0000-4000-8000-000000000001',
    'mapping' => 'a4000000-0000-4000-8000-000000000001',
    'universe' => 'a6000000-0000-4000-8000-000000000001',
    'series' => 'a7000000-0000-4000-8000-000000000001',
];

beforeEach(function (): void {
    $this->database = TestDatabase::boot(dirname(__DIR__));
    $this->refresh = new RefreshDatabase($this->database);
    $this->refresh->begin();
    $this->connection = $this->database->connection();
    $this->dates = [];

    $this->connection->execute(
        <<<'SQL'
INSERT INTO rights_policies (
    rights_policy_id, provider_code, version, valid_from, allowed_purposes, evidence_ref, status
) VALUES (?, 'SYNTHETIC_FIXTURE', 'local-only-v1', '2020-01-01T00:00:00Z',
          '["synthetic_test"]', 'fictional local fixture; not a provider license', 'synthetic_only')
SQL,
        [INGESTION_IDS['rights']],
    );

    foreach ([
        'instrument' => INGESTION_IDS['provenance_instrument'],
        'mapping' => INGESTION_IDS['provenance_mapping'],
        'calendar' => INGESTION_IDS['provenance_calendar'],
        'series' => INGESTION_IDS['provenance_series'],
    ] as $kind => $provenanceId) {
        $this->connection->execute(
            <<<'SQL'
INSERT INTO provenance_records (
    provenance_id, provider_code, source_operation, source_instrument_key,
    received_at, ingested_at, mapping_version, normalization_version,
    rights_policy_id, source_kind, verification_status, request_correlation_id
) VALUES (?, 'SYNTHETIC_FIXTURE', ?, 'IDX:TEST01', '2037-03-01T00:00:00Z',
          '2037-03-01T00:00:00Z', 'synthetic-map-v1', 'm02.4-exact-decimal-v1',
          ?, 'synthetic', 'verified', ?)
SQL,
            [
                $provenanceId,
                $kind,
                INGESTION_IDS['rights'],
                'fixture-' . $kind,
            ],
        );
    }

    $this->connection->execute(
        <<<'SQL'
INSERT INTO instruments (
    instrument_id, market, exchange_code, ticker, qualified_symbol, display_name,
    instrument_type, currency, exchange_timezone, listing_status, coverage_status,
    valid_from, valid_to, provenance_id
) VALUES (?, 'idx', 'IDX', 'TEST01', 'IDX:TEST01', 'Fictional Example One',
          'equity', 'IDR', 'Asia/Jakarta', 'active', 'supported',
          '2030-01-01', NULL, ?)
SQL,
        [INGESTION_IDS['instrument'], INGESTION_IDS['provenance_instrument']],
    );
    $this->connection->execute(
        <<<'SQL'
INSERT INTO instrument_mappings (
    mapping_id, instrument_id, provider_code, provider_symbol, valid_from,
    valid_to, mapping_version, verification_status, evidence_ref
) VALUES (?, ?, 'SYNTHETIC_FIXTURE', 'IDX:TEST01', '2030-01-01',
          NULL, 'synthetic-map-v1', 'verified', ?)
SQL,
        [
            INGESTION_IDS['mapping'],
            INGESTION_IDS['instrument'],
            INGESTION_IDS['provenance_mapping'],
        ],
    );
    $this->connection->execute(
        <<<'SQL'
INSERT INTO universe_versions (
    universe_id, market, version, effective_from, provenance_id, approval_ref
) VALUES (?, 'idx', 'synthetic-universe-v1', '2030-01-01', ?, 'fictional fixture only')
SQL,
        [INGESTION_IDS['universe'], INGESTION_IDS['provenance_instrument']],
    );
    $this->connection->execute(
        <<<'SQL'
INSERT INTO universe_members (universe_id, instrument_id, eligibility_basis_ref)
VALUES (?, ?, 'fictional synthetic eligibility')
SQL,
        [INGESTION_IDS['universe'], INGESTION_IDS['instrument']],
    );
    $this->connection->execute(
        <<<'SQL'
INSERT INTO observation_series (
    series_id, instrument_id, provider_code, currency, volume_unit,
    price_adjustment_basis, volume_adjustment_basis, session_basis,
    normalization_version, provenance_id
) VALUES (?, ?, 'SYNTHETIC_FIXTURE', 'IDR', 'share', 'raw', 'raw',
          'synthetic-local-session-v1', 'm02.4-exact-decimal-v1', ?)
SQL,
        [
            INGESTION_IDS['series'],
            INGESTION_IDS['instrument'],
            INGESTION_IDS['provenance_series'],
        ],
    );

    for ($day = 1; $day <= 21; $day++) {
        $date = sprintf('2037-03-%02d', $day);
        $this->dates[] = $date;
        $sessionId = sprintf('a5%06d-0000-4000-8000-%012d', $day, $day);
        $calendarRevisionId = sprintf('a5%06d-1000-4000-8000-%012d', $day, $day);
        $this->connection->execute(
            'INSERT INTO trading_sessions (session_id, exchange_code, session_date) VALUES (?, \'IDX\', ?)',
            [$sessionId, $date],
        );
        $this->connection->execute(
            <<<'SQL'
INSERT INTO calendar_revisions (
    calendar_revision_id, session_id, exchange_code, calendar_version,
    status, opens_at, closes_at, provenance_id
) VALUES (?, ?, 'IDX', 'synthetic-calendar-v1', 'scheduled',
          ?::timestamptz, ?::timestamptz, ?)
SQL,
            [
                $calendarRevisionId,
                $sessionId,
                $date . 'T01:00:00Z',
                $date . 'T08:00:00Z',
                INGESTION_IDS['provenance_calendar'],
            ],
        );
        $this->connection->execute(
            <<<'SQL'
INSERT INTO calendar_heads (session_id, calendar_revision_id, generation)
VALUES (?, ?, 1)
SQL,
            [$sessionId, $calendarRevisionId],
        );
        $this->connection->execute(
            <<<'SQL'
INSERT INTO session_eligibility (
    universe_id, calendar_revision_id, instrument_id, status, reason
) VALUES (?, ?, ?, 'eligible', 'fictional synthetic fixture')
SQL,
            [INGESTION_IDS['universe'], $calendarRevisionId, INGESTION_IDS['instrument']],
        );
    }
});

afterEach(function (): void {
    $this->refresh->rollback();
});

it('ingests a complete synthetic daily scope and replays idempotently without promoting provider completeness', function (): void {
    $service = $this->database->application()->container->get(CandleIngestionService::class);
    $response = syntheticResponse(count($this->dates));
    $evidence = evidenceFor($this->dates);

    $first = $service->ingest($response, $evidence);
    $second = $service->ingest($response, $evidence);

    expect($first->disposition)->toBe(IngestionDisposition::ACCEPT)
        ->and($first->qualityOutcome->value)->toBe('valid')
        ->and($first->readiness)->toBe(ReadinessOutcome::READY)
        ->and($first->providerCompleteness)->toBe(ResponseCompleteness::UNKNOWN)
        ->and($first->scopeCompleteness)->toBe(ScopeCompleteness::COMPLETE)
        ->and($first->freshness)->toBe(FreshnessOutcome::FRESH)
        ->and($first->expectedCount)->toBe(21)
        ->and($first->receivedCount)->toBe(21)
        ->and($first->persistedCount)->toBe(21)
        ->and($second->persistedCount)->toBe(0);

    $heads = $this->connection->query('SELECT generation FROM candle_heads ORDER BY candle_id');
    expect($heads)->toHaveCount(21);
    foreach ($heads as $head) {
        expect((int) $head['generation'])->toBe(1);
    }
});

it('keeps missing expected sessions in the denominator and blocks readiness', function (): void {
    $service = $this->database->application()->container->get(CandleIngestionService::class);
    $result = $service->ingest(syntheticResponse(20), evidenceFor($this->dates));

    expect($result->expectedCount)->toBe(21)
        ->and($result->receivedCount)->toBe(20)
        ->and($result->scopeCompleteness)->toBe(ScopeCompleteness::PARTIAL)
        ->and($result->missingSessionDates)->toBe([$this->dates[20]])
        ->and($result->reasonCodes)->toContain('EXPECTED_BAR_MISSING')
        ->and($result->reasonCodes)->toContain('HISTORY_INSUFFICIENT')
        ->and($result->readiness)->toBe(ReadinessOutcome::UNAVAILABLE);
});

it('reconciles conflicting duplicate observations before persisting either version for that session', function (): void {
    $service = $this->database->application()->container->get(CandleIngestionService::class);
    $result = $service->ingest(
        syntheticResponse(21, ['duplicate' => 'conflicting']),
        evidenceFor($this->dates),
    );

    expect($result->reasonCodes)->toContain('REVISION_CONFLICT')
        ->and($result->qualityOutcome)->toBe(QualityOutcome::PENDING)
        ->and($result->readiness)->toBe(ReadinessOutcome::UNAVAILABLE)
        ->and($result->persistedCount)->toBe(20)
        ->and((int) $this->connection->query('SELECT count(*) AS count FROM candle_heads')[0]['count'])->toBe(20);
});

it('deduplicates identical observations, orders by verified session, and detects omitted eligible sessions', function (): void {
    $service = $this->database->application()->container->get(CandleIngestionService::class);
    $duplicate = $service->ingest(
        syntheticResponse(21, ['duplicate' => 'identical']),
        evidenceFor($this->dates),
    );
    expect($duplicate->receivedCount)->toBe(22)
        ->and($duplicate->persistedCount)->toBe(21)
        ->and($duplicate->readiness)->toBe(ReadinessOutcome::READY);

    $outOfOrderService = $this->database->application()->container->get(CandleIngestionService::class);
    $outOfOrder = $outOfOrderService->ingest(
        syntheticResponse(21, ['reverse' => true]),
        evidenceFor($this->dates),
    );
    expect(array_column($outOfOrder->observations, 'session_date'))->toBe($this->dates);

    $gapService = $this->database->application()->container->get(CandleIngestionService::class);
    $gap = $gapService->ingest(
        syntheticResponse(2),
        evidenceFor([$this->dates[0], $this->dates[20]]),
    );
    expect($gap->expectedCount)->toBe(21)
        ->and($gap->missingSessionDates)->toHaveCount(19)
        ->and($gap->reasonCodes)->toContain('EXPECTED_BAR_MISSING')
        ->and($gap->readiness)->toBe(ReadinessOutcome::UNAVAILABLE);
});

it('does not make unknown finality canonical or downstream-ready', function (): void {
    $service = $this->database->application()->container->get(CandleIngestionService::class);
    $result = $service->ingest(
        syntheticResponse(21),
        evidenceFor($this->dates, ['completion' => ['1001' => 'unknown']]),
    );

    expect($result->qualityOutcome)->toBe(QualityOutcome::PENDING)
        ->and($result->reasonCodes)->toContain('FINALITY_UNKNOWN')
        ->and($result->readiness)->toBe(ReadinessOutcome::PENDING)
        ->and($result->persistedCount)->toBe(20)
        ->and((int) $this->connection->query('SELECT count(*) AS count FROM candle_heads')[0]['count'])->toBe(20);
});

it('quarantines invalid OHLC without persisting a canonical revision', function (): void {
    $service = $this->database->application()->container->get(CandleIngestionService::class);
    $result = $service->ingest(
        syntheticResponse(21, ['high' => '9']),
        evidenceFor($this->dates),
    );

    expect($result->qualityOutcome)->toBe(QualityOutcome::INVALID)
        ->and($result->disposition)->toBe(IngestionDisposition::QUARANTINE)
        ->and($result->reasonCodes)->toContain('INVALID_OHLC')
        ->and($result->persistedCount)->toBe(0)
        ->and((int) $this->connection->query('SELECT count(*) AS count FROM candle_revisions')[0]['count'])->toBe(0);
});

it('defers unknown units and stale data instead of asserting readiness', function (): void {
    $service = $this->database->application()->container->get(CandleIngestionService::class);
    $unknownUnits = $service->ingest(
        syntheticResponse(21),
        evidenceFor($this->dates, ['volumeUnit' => 'unknown']),
    );

    expect($unknownUnits->qualityOutcome)->toBe(QualityOutcome::PENDING)
        ->and($unknownUnits->reasonCodes)->toContain('UNIT_UNKNOWN')
        ->and($unknownUnits->persistedCount)->toBe(0);

    $stale = $service->ingest(
        syntheticResponse(21),
        evidenceFor($this->dates, ['assessedAt' => '2037-03-24T00:00:00Z']),
    );
    expect($stale->freshness)->toBe(FreshnessOutcome::STALE)
        ->and($stale->readiness)->toBe(ReadinessOutcome::UNAVAILABLE);

    $incompatibleBasis = $service->ingest(
        syntheticResponse(21),
        evidenceFor($this->dates, [
            'priceAdjustmentBasis' => 'adjusted',
            'volumeAdjustmentBasis' => 'adjusted',
            'adjustmentMethod' => 'fictional-method',
            'adjustmentVersion' => 'fixture-v1',
        ]),
    );
    expect($incompatibleBasis->qualityOutcome)->toBe(QualityOutcome::PENDING)
        ->and($incompatibleBasis->reasonCodes)->toContain('BASIS_INCOMPATIBLE')
        ->and($incompatibleBasis->persistedCount)->toBe(0);
});

it('blocks unresolved provider identity and never creates an instrument from a ticker', function (): void {
    $service = $this->database->application()->container->get(CandleIngestionService::class);
    $result = $service->ingest(
        syntheticResponse(21),
        evidenceFor($this->dates, ['providerSymbol' => 'IDX:UNKNOWN01']),
    );

    expect($result->reasonCodes)->toContain('IDENTITY_UNVERIFIED')
        ->and($result->qualityOutcome)->toBe(QualityOutcome::PENDING)
        ->and($result->readiness)->toBe(ReadinessOutcome::UNAVAILABLE)
        ->and((int) $this->connection->query('SELECT count(*) AS count FROM instruments')[0]['count'])->toBe(1)
        ->and((int) $this->connection->query('SELECT count(*) AS count FROM candle_revisions')[0]['count'])->toBe(0);
});

it('maps malformed adapter responses to a sanitized quarantine without persistence or retry', function (): void {
    $service = $this->database->application()->container->get(CandleIngestionService::class);
    $transport = new MockTransport([new TransportResponse(200, [], '{"candles":[}')]);
    $adapter = new EquticksAdapter($transport, new LosslessJsonCodec());

    try {
        $adapter->candles('IDX:TEST01', 'D', 1);
        test()->fail('Malformed synthetic response should fail closed.');
    } catch (ProviderException $exception) {
        $result = $service->assessProviderFailure($exception);
    }

    expect($exception->kind)->toBe(ProviderErrorKind::MALFORMED_JSON)
        ->and($result->disposition)->toBe(IngestionDisposition::QUARANTINE)
        ->and($result->reasonCodes)->toBe(['SCHEMA_MISMATCH'])
        ->and($result->readiness)->toBe(ReadinessOutcome::UNAVAILABLE)
        ->and($transport->requests())->toHaveCount(1)
        ->and((int) $this->connection->query('SELECT count(*) AS count FROM candle_revisions')[0]['count'])->toBe(0);
});

it('requires explicit authorization before a conflicting synthetic revision can advance the head', function (): void {
    $service = $this->database->application()->container->get(CandleIngestionService::class);
    $service->ingest(syntheticResponse(21), evidenceFor($this->dates));
    $conflict = $service->ingest(
        syntheticResponse(21, ['close' => '11.00000000000000000002']),
        evidenceFor($this->dates),
    );

    expect($conflict->disposition)->toBe(IngestionDisposition::RECONCILE)
        ->and($conflict->reasonCodes)->toContain('REVISION_CONFLICT')
        ->and($conflict->persistedCount)->toBe(0);
    $headCount = $this->connection->query('SELECT count(*) AS count FROM candle_revisions')[0]['count'];

    $authorized = $service->ingest(
        syntheticResponse(21, ['close' => '11.00000000000000000002']),
        evidenceFor($this->dates, ['allowSyntheticRevision' => true]),
    );
    $heads = $this->connection->query('SELECT generation FROM candle_heads ORDER BY candle_id');

    expect((int) $headCount)->toBe(21)
        ->and($authorized->persistedCount)->toBe(21)
        ->and($heads)->toHaveCount(21);
    foreach ($heads as $head) {
        expect((int) $head['generation'])->toBe(2);
    }
});

function syntheticResponse(int $count, array $overrides = []): \App\ProviderGateway\Response\CandlesResponse
{
    $rows = [];
    for ($index = 1; $index <= $count; $index++) {
        $rows[] = sprintf(
            '{"time":%d,"open":%s,"high":%s,"low":%s,"close":%s,"volume":%s}',
            1000 + $index,
            $overrides['open'] ?? '10.00000000000000000001',
            $overrides['high'] ?? '12.00000000000000000002',
            $overrides['low'] ?? '9.00000000000000000001',
            $overrides['close'] ?? '11.00000000000000000001',
            $overrides['volume'] ?? '0',
        );
    }
    if (($overrides['duplicate'] ?? null) === 'identical') {
        $rows[] = $rows[0];
    } elseif (($overrides['duplicate'] ?? null) === 'conflicting') {
        $rows[] = str_replace(
            '"close":11.00000000000000000001',
            '"close":11.00000000000000000002',
            $rows[0],
        );
    }
    if ($overrides['reverse'] ?? false) {
        $rows = array_reverse($rows);
    }
    $payload = '{"candles":[' . implode(',', $rows) . '],"meta":{"requested":' . $count . ',"returned":' . $count . '}}';
    $adapter = new EquticksAdapter(
        new MockTransport([new TransportResponse(200, [], $payload)]),
        new LosslessJsonCodec(),
    );

    return $adapter->candles('IDX:TEST01', 'D', $count);
}

/**
 * @param list<string> $dates
 */
function evidenceFor(array $dates, array $overrides = []): SyntheticCandleEvidence
{
    $sessionDates = [];
    $observedAt = [];
    $completion = [];
    $zeroVerified = [];
    foreach ($dates as $index => $date) {
        $time = (string) (1001 + $index);
        $sessionDates[$time] = $date;
        $observedAt[$time] = $date . 'T08:00:00Z';
        $completion[$time] = $overrides['completion'][$time] ?? 'completed';
        $zeroVerified[$time] = $overrides['zeroVolumeVerified'][$time] ?? true;
    }

    return new SyntheticCandleEvidence(
        $overrides['providerSymbol'] ?? 'IDX:TEST01',
        'IDX',
        'D',
        $overrides['currency'] ?? 'IDR',
        $overrides['volumeUnit'] ?? 'share',
        $overrides['priceAdjustmentBasis'] ?? 'raw',
        $overrides['volumeAdjustmentBasis'] ?? 'raw',
        $overrides['adjustmentMethod'] ?? null,
        $overrides['adjustmentVersion'] ?? null,
        'synthetic-local-session-v1',
        'synthetic-map-v1',
        'm02.4-exact-decimal-v1',
        INGESTION_IDS['rights'],
        INGESTION_IDS['universe'],
        'synthetic-calendar-v1',
        $dates,
        $sessionDates,
        $observedAt,
        $completion,
        $zeroVerified,
        '2037-03-22T00:00:00Z',
        $overrides['assessedAt'] ?? '2037-03-21T00:00:00Z',
        '2037-03-22T00:00:00Z',
        '2037-03-23T00:00:00Z',
        $overrides['allowSyntheticRevision'] ?? false,
    );
}
