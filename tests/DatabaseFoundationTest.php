<?php

declare(strict_types=1);

use App\InstrumentRegistry\Persistence\InstrumentMappingRepository;
use App\InstrumentRegistry\Persistence\CalendarRepository;
use App\InstrumentRegistry\Persistence\InstrumentRepository;
use App\InstrumentRegistry\Persistence\ProvenanceRepository;
use App\InstrumentRegistry\Persistence\RightsPolicyRepository;
use App\InstrumentRegistry\Persistence\UniverseRepository;
use App\MarketData\Persistence\CandleRepository;
use App\MarketData\Persistence\CandleRevision;
use App\MarketData\Persistence\ObservationSeriesRepository;
use App\MarketData\Persistence\QuoteSnapshotRepository;
use App\MarketData\Persistence\StaleCandleHeadException;
use App\MarketData\Normalization\CanonicalDecimal;
use App\ProviderGateway\Adapter\EquticksAdapter;
use App\ProviderGateway\Json\LosslessJsonCodec;
use App\ProviderGateway\Transport\MockTransport;
use App\ProviderGateway\Transport\TransportResponse;
use Marko\Testing\Database\RefreshDatabase;
use Marko\Testing\Database\TestDatabase;

const FOUNDATION_IDS = [
    'rights' => '10000000-0000-4000-8000-000000000001',
    'provenance' => '20000000-0000-4000-8000-000000000001',
    'provenance_two' => '20000000-0000-4000-8000-000000000002',
    'instrument' => '30000000-0000-4000-8000-000000000001',
    'instrument_two' => '30000000-0000-4000-8000-000000000002',
    'mapping' => '40000000-0000-4000-8000-000000000001',
    'session' => '50000000-0000-4000-8000-000000000001',
    'calendar' => '51000000-0000-4000-8000-000000000001',
    'universe' => '60000000-0000-4000-8000-000000000001',
    'series' => '70000000-0000-4000-8000-000000000001',
    'series_adjusted' => '70000000-0000-4000-8000-000000000002',
    'candle' => '80000000-0000-4000-8000-000000000001',
    'candle_two' => '80000000-0000-4000-8000-000000000002',
    'revision' => '81000000-0000-4000-8000-000000000001',
    'revision_two' => '81000000-0000-4000-8000-000000000002',
    'quote' => '90000000-0000-4000-8000-000000000001',
];

beforeEach(function (): void {
    $this->database = TestDatabase::boot(dirname(__DIR__));
    $this->refresh = new RefreshDatabase($this->database);
    $this->refresh->begin();
    $this->connection = $this->database->connection();

    $this->connection->execute(
        <<<'SQL'
INSERT INTO rights_policies (
    rights_policy_id, provider_code, version, valid_from, allowed_purposes, evidence_ref, status
) VALUES (?, 'SYNTHETIC_FIXTURE', 'fixture-v1', '2020-01-01T00:00:00Z', '["synthetic_test"]', 'fictional fixture only; not a provider license', 'synthetic_only')
SQL,
        [FOUNDATION_IDS['rights']],
    );

    foreach ([FOUNDATION_IDS['provenance'], FOUNDATION_IDS['provenance_two']] as $index => $provenanceId) {
        $this->connection->execute(
            <<<'SQL'
INSERT INTO provenance_records (
    provenance_id, provider_code, source_operation, source_instrument_key,
    received_at, ingested_at, mapping_version, normalization_version,
    rights_policy_id, source_kind, verification_status, request_correlation_id
) VALUES (?, 'SYNTHETIC_FIXTURE', 'fixture', 'IDX:TEST01', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP,
          'synthetic-map-v1', 'synthetic-normalization-v1', ?, 'synthetic', 'verified', ?)
SQL,
            [$provenanceId, FOUNDATION_IDS['rights'], 'fixture-' . $index],
        );
    }

    $this->connection->execute(
        <<<'SQL'
INSERT INTO instruments (
    instrument_id, market, exchange_code, ticker, qualified_symbol, display_name,
    instrument_type, currency, exchange_timezone, listing_status, coverage_status,
    valid_from, valid_to, provenance_id
) VALUES
    (?, 'idx', 'IDX', 'TEST01', 'IDX:TEST01', 'Fictional Example One', 'equity', 'IDR',
     'Asia/Jakarta', 'active', 'pending_verification', '2020-01-01', '2022-01-01', ?),
    (?, 'idx', 'IDX', 'TEST01', 'IDX:TEST01', 'Fictional Example Two', 'equity', 'IDR',
     'Asia/Jakarta', 'active', 'pending_verification', '2022-01-01', NULL, ?)
SQL,
        [
            FOUNDATION_IDS['instrument'],
            FOUNDATION_IDS['provenance'],
            FOUNDATION_IDS['instrument_two'],
            FOUNDATION_IDS['provenance_two'],
        ],
    );

    $this->connection->execute(
        <<<'SQL'
INSERT INTO trading_sessions (session_id, exchange_code, session_date)
VALUES (?, 'IDX', '2026-01-05')
SQL,
        [FOUNDATION_IDS['session']],
    );
    $this->connection->execute(
        <<<'SQL'
INSERT INTO calendar_revisions (
    calendar_revision_id, session_id, exchange_code, calendar_version, status, provenance_id
) VALUES (?, ?, 'IDX', 'synthetic-calendar-v1', 'unknown', ?)
SQL,
        [FOUNDATION_IDS['calendar'], FOUNDATION_IDS['session'], FOUNDATION_IDS['provenance']],
    );
    $this->connection->execute(
        <<<'SQL'
INSERT INTO universe_versions (universe_id, market, version, effective_from, provenance_id, approval_ref)
VALUES (?, 'idx', 'synthetic-universe-v1', '2026-01-01', ?, 'synthetic fixture')
SQL,
        [FOUNDATION_IDS['universe'], FOUNDATION_IDS['provenance']],
    );
    $this->connection->execute(
        <<<'SQL'
INSERT INTO universe_members (universe_id, instrument_id, eligibility_basis_ref)
VALUES (?, ?, 'synthetic fixture')
SQL,
        [FOUNDATION_IDS['universe'], FOUNDATION_IDS['instrument_two']],
    );
    $this->connection->execute(
        <<<'SQL'
INSERT INTO session_eligibility (universe_id, calendar_revision_id, instrument_id, status, reason)
VALUES (?, ?, ?, 'unknown', 'synthetic calendar evidence unavailable')
SQL,
        [FOUNDATION_IDS['universe'], FOUNDATION_IDS['calendar'], FOUNDATION_IDS['instrument_two']],
    );

    foreach ([
        [FOUNDATION_IDS['series'], 'raw', 'raw', 'share'],
        [FOUNDATION_IDS['series_adjusted'], 'adjusted', 'adjusted', 'share'],
    ] as [$seriesId, $priceBasis, $volumeBasis, $volumeUnit]) {
        $this->connection->execute(
            <<<'SQL'
INSERT INTO observation_series (
    series_id, instrument_id, provider_code, currency, volume_unit,
    price_adjustment_basis, volume_adjustment_basis, session_basis,
    adjustment_method, adjustment_version, normalization_version, provenance_id
) VALUES (?, ?, 'SYNTHETIC_FIXTURE', 'IDR', ?, ?, ?, 'IDX-local-session',
          CASE WHEN ? = 'adjusted' THEN 'synthetic-adjustment' ELSE NULL END,
          CASE WHEN ? = 'adjusted' THEN 'synthetic-v1' ELSE NULL END,
          'synthetic-normalization-v1', ?)
SQL,
            [
                $seriesId,
                FOUNDATION_IDS['instrument_two'],
                $volumeUnit,
                $priceBasis,
                $volumeBasis,
                $priceBasis,
                $priceBasis,
                FOUNDATION_IDS['provenance'],
            ],
        );
    }

    $this->connection->execute(
        <<<'SQL'
INSERT INTO candles (candle_id, instrument_id, session_id, timeframe, series_id)
VALUES (?, ?, ?, 'D', ?), (?, ?, ?, 'D', ?)
SQL,
        [
            FOUNDATION_IDS['candle'],
            FOUNDATION_IDS['instrument_two'],
            FOUNDATION_IDS['session'],
            FOUNDATION_IDS['series'],
            FOUNDATION_IDS['candle_two'],
            FOUNDATION_IDS['instrument_two'],
            FOUNDATION_IDS['session'],
            FOUNDATION_IDS['series_adjusted'],
        ],
    );
});

afterEach(function (): void {
    $this->refresh->rollback();
});

it('resolves module-owned persistence interfaces from Marko discovery', function (): void {
    $container = $this->database->application()->container;

    expect($container->get(RightsPolicyRepository::class))->toBeInstanceOf(RightsPolicyRepository::class)
        ->and($container->get(ProvenanceRepository::class))->toBeInstanceOf(ProvenanceRepository::class)
        ->and($container->get(InstrumentRepository::class))->toBeInstanceOf(InstrumentRepository::class)
        ->and($container->get(InstrumentMappingRepository::class))->toBeInstanceOf(InstrumentMappingRepository::class)
        ->and($container->get(CalendarRepository::class))->toBeInstanceOf(CalendarRepository::class)
        ->and($container->get(UniverseRepository::class))->toBeInstanceOf(UniverseRepository::class)
        ->and($container->get(ObservationSeriesRepository::class))->toBeInstanceOf(ObservationSeriesRepository::class)
        ->and($container->get(CandleRepository::class))->toBeInstanceOf(CandleRepository::class)
        ->and($container->get(QuoteSnapshotRepository::class))->toBeInstanceOf(QuoteSnapshotRepository::class);
});

it('DB-T01 preserves separate stable identities when a ticker is reused', function (): void {
    $rows = $this->connection->query(
        "SELECT instrument_id FROM instruments WHERE ticker = 'TEST01' ORDER BY instrument_id",
    );

    expect($rows)->toHaveCount(2)
        ->and($rows[0]['instrument_id'])->not->toBe($rows[1]['instrument_id']);
});

it('DB-T02 rejects overlapping verified provider mappings', function (): void {
    $repository = $this->database->application()->container->get(InstrumentMappingRepository::class);
    $repository->save([
        'mapping_id' => FOUNDATION_IDS['mapping'],
        'instrument_id' => FOUNDATION_IDS['instrument'],
        'provider_code' => 'SYNTHETIC_FIXTURE',
        'provider_symbol' => 'SYNTH:TEST01',
        'valid_from' => '2020-01-01',
        'valid_to' => '2022-01-01',
        'mapping_version' => 'synthetic-map-v1',
        'verification_status' => 'verified',
        'evidence_ref' => FOUNDATION_IDS['provenance'],
    ]);

    expect(fn () => $repository->save([
        'mapping_id' => '40000000-0000-4000-8000-000000000002',
        'instrument_id' => FOUNDATION_IDS['instrument_two'],
        'provider_code' => 'SYNTHETIC_FIXTURE',
        'provider_symbol' => 'SYNTH:TEST01',
        'valid_from' => '2021-01-01',
        'valid_to' => '2023-01-01',
        'mapping_version' => 'synthetic-map-v1',
        'verification_status' => 'verified',
        'evidence_ref' => FOUNDATION_IDS['provenance_two'],
    ]))->toThrow(Throwable::class);
});

it('DB-T02 serializes competing verified mappings without a check-then-insert race', function (): void {
    $mappingRepository = $this->database->application()->container->get(InstrumentMappingRepository::class);
    $transaction = $this->database->transaction();
    $transaction->commit();

    $transaction->beginTransaction();
    $mappingRepository->save([
        'mapping_id' => '40000000-0000-4000-8000-000000000004',
        'instrument_id' => FOUNDATION_IDS['instrument'],
        'provider_code' => 'SYNTHETIC_FIXTURE',
        'provider_symbol' => 'RACE:TEST01',
        'valid_from' => '2020-01-01',
        'valid_to' => '2022-01-01',
        'mapping_version' => 'synthetic-map-v1',
        'verification_status' => 'verified',
        'evidence_ref' => FOUNDATION_IDS['provenance'],
    ]);

    $process = proc_open(
        [PHP_BINARY, __DIR__ . '/fixtures/overlap_mapping_attempt.php'],
        [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ],
        $pipes,
    );

    if (!is_resource($process)) {
        $transaction->rollback();
        throw new RuntimeException('Could not start the concurrent mapping writer.');
    }
    fclose($pipes[0]);
    stream_set_timeout($pipes[1], 5);
    $barrier = fgets($pipes[1]);
    if ($barrier !== "LOCK_HELD\n") {
        $transaction->rollback();
        proc_terminate($process);
        $childError = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        proc_close($process);
        throw new RuntimeException('Concurrent mapping writer failed its advisory-lock barrier: ' . $barrier . $childError);
    }

    $transaction->commit();
    $stdout = $barrier . stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $exitCode = proc_close($process);

    $this->connection->execute(
        "DELETE FROM instrument_mappings WHERE provider_symbol IN ('RACE:TEST01', 'SYNTH:TEST01')",
    );
    $this->connection->execute('DELETE FROM candles WHERE candle_id IN (?, ?)', [
        FOUNDATION_IDS['candle'],
        FOUNDATION_IDS['candle_two'],
    ]);
    $this->connection->execute('DELETE FROM session_eligibility WHERE universe_id = ?', [FOUNDATION_IDS['universe']]);
    $this->connection->execute('DELETE FROM universe_members WHERE universe_id = ?', [FOUNDATION_IDS['universe']]);
    $this->connection->execute('DELETE FROM universe_versions WHERE universe_id = ?', [FOUNDATION_IDS['universe']]);
    $this->connection->execute('DELETE FROM calendar_revisions WHERE session_id = ?', [FOUNDATION_IDS['session']]);
    $this->connection->execute('DELETE FROM trading_sessions WHERE session_id = ?', [FOUNDATION_IDS['session']]);
    $this->connection->execute('DELETE FROM observation_series WHERE series_id IN (?, ?)', [
        FOUNDATION_IDS['series'],
        FOUNDATION_IDS['series_adjusted'],
    ]);
    $this->connection->execute('DELETE FROM instruments WHERE instrument_id IN (?, ?)', [
        FOUNDATION_IDS['instrument'],
        FOUNDATION_IDS['instrument_two'],
    ]);
    $this->connection->execute('DELETE FROM provenance_records WHERE provenance_id IN (?, ?)', [
        FOUNDATION_IDS['provenance'],
        FOUNDATION_IDS['provenance_two'],
    ]);
    $this->connection->execute('DELETE FROM rights_policies WHERE rights_policy_id = ?', [FOUNDATION_IDS['rights']]);

    expect($exitCode)->toBe(2)
        ->and($stdout)->toBe("LOCK_HELD\n")
        ->and($stderr)->toBe('');
});

it('DB-T03 keeps unknown calendar and eligibility explicit without fabricating sessions', function (): void {
    $calendar = $this->connection->query(
        'SELECT status, opens_at, closes_at FROM calendar_revisions WHERE calendar_revision_id = ?',
        [FOUNDATION_IDS['calendar']],
    )[0];
    $eligibility = $this->connection->query(
        'SELECT status, reason FROM session_eligibility WHERE universe_id = ?',
        [FOUNDATION_IDS['universe']],
    )[0];

    expect($calendar['status'])->toBe('unknown')
        ->and($calendar['opens_at'])->toBeNull()
        ->and($calendar['closes_at'])->toBeNull()
        ->and($eligibility['status'])->toBe('unknown')
        ->and($eligibility['reason'])->toBe('synthetic calendar evidence unavailable');
});

it('DB-T04 rejects a head that points to a revision belonging to another candle', function (): void {
    $this->connection->execute(
        <<<'SQL'
INSERT INTO candle_revisions (
    revision_id, candle_id, series_id, open, high, low, close, volume,
    currency, volume_unit, observed_at, completion_status, validation_status, provenance_id
) VALUES (?, ?, ?, '1', '2', '1', '2', '0', 'IDR', 'share', '2026-01-05T09:00:00Z',
          'completed', 'valid', ?)
SQL,
        [
            FOUNDATION_IDS['revision'],
            FOUNDATION_IDS['candle'],
            FOUNDATION_IDS['series'],
            FOUNDATION_IDS['provenance'],
        ],
    );

    expect(fn () => $this->connection->execute(
        'INSERT INTO candle_heads (candle_id, revision_id, generation) VALUES (?, ?, 1)',
        [FOUNDATION_IDS['candle_two'], FOUNDATION_IDS['revision']],
    ))->toThrow(Throwable::class);
});

it('DB-T05 rejects invalid OHLC and non-finite NUMERIC values', function (): void {
    foreach ([['1', '0.5', '0.25', '0.75'], ['1', 'NaN', '0.5', '0.75']] as $index => [$open, $high, $low, $close]) {
        expect(fn () => $this->connection->execute(
            <<<'SQL'
INSERT INTO candle_revisions (
    revision_id, candle_id, series_id, open, high, low, close, volume,
    currency, volume_unit, observed_at, completion_status, validation_status, provenance_id
) VALUES (?, ?, ?, ?, ?, ?, ?, '0', 'IDR', 'share', '2026-01-05T09:00:00Z',
          'completed', 'pending', ?)
SQL,
            [
                sprintf('82000000-0000-4000-8000-%012d', $index + 1),
                FOUNDATION_IDS['candle'],
                FOUNDATION_IDS['series'],
                $open,
                $high,
                $low,
                $close,
                FOUNDATION_IDS['provenance'],
            ],
        ))->toThrow(Throwable::class);
    }
});

it('DB-T06 rejects null or unknown volume for a canonical valid completed candle', function (): void {
    expect(fn () => $this->connection->execute(
        <<<'SQL'
INSERT INTO candle_revisions (
    revision_id, candle_id, series_id, open, high, low, close, volume,
    currency, volume_unit, observed_at, completion_status, validation_status, provenance_id
) VALUES (?, ?, ?, '1', '2', '1', '2', NULL, 'IDR', 'share', '2026-01-05T09:00:00Z',
          'completed', 'valid', ?)
SQL,
        [
            FOUNDATION_IDS['revision'],
            FOUNDATION_IDS['candle'],
            FOUNDATION_IDS['series'],
            FOUNDATION_IDS['provenance'],
        ],
    ))->toThrow(Throwable::class);

    expect(fn () => $this->connection->execute(
        <<<'SQL'
INSERT INTO candle_revisions (
    revision_id, candle_id, series_id, open, high, low, close, volume,
    currency, volume_unit, observed_at, completion_status, validation_status, provenance_id
) VALUES (?, ?, ?, '1', '2', '1', '2', '0', 'IDR', 'unknown', '2026-01-05T09:00:00Z',
          'completed', 'valid', ?)
SQL,
        [
            FOUNDATION_IDS['revision'],
            FOUNDATION_IDS['candle'],
            FOUNDATION_IDS['series'],
            FOUNDATION_IDS['provenance'],
        ],
    ))->toThrow(Throwable::class);
});

it('DB-T07 preserves unknown quote time and zero values distinctly from null', function (): void {
    $repository = $this->database->application()->container->get(QuoteSnapshotRepository::class);
    $repository->save([
        'quote_id' => FOUNDATION_IDS['quote'],
        'instrument_id' => FOUNDATION_IDS['instrument_two'],
        'last_price' => '0.0000000000000000000000000000000000000125',
        'currency' => 'IDR',
        'observed_at' => null,
        'reference_price' => null,
        'reference_session_id' => null,
        'change_amount' => '0',
        'change_percent' => null,
        'provenance_id' => FOUNDATION_IDS['provenance'],
    ]);
    $quote = $repository->find(FOUNDATION_IDS['quote']);

    expect($quote['last_price'])->toBe('0.0000000000000000000000000000000000000125')
        ->and($quote['observed_at'])->toBeNull()
        ->and($quote['change_amount'])->toBe('0')
        ->and($quote['change_percent'])->toBeNull();
});

it('DB-T08 keeps incompatible adjustment bases in distinct immutable series', function (): void {
    $candleSeries = $this->connection->query(
        'SELECT series_id FROM candles WHERE candle_id IN (?, ?) ORDER BY series_id',
        [FOUNDATION_IDS['candle'], FOUNDATION_IDS['candle_two']],
    );
    $bases = $this->connection->query(
        'SELECT series_id, price_adjustment_basis FROM observation_series WHERE series_id IN (?, ?) ORDER BY series_id',
        [FOUNDATION_IDS['series'], FOUNDATION_IDS['series_adjusted']],
    );

    expect($candleSeries)->toHaveCount(2)
        ->and($candleSeries[0]['series_id'])->not->toBe($candleSeries[1]['series_id'])
        ->and($bases)->toHaveCount(2)
        ->and($bases[0]['price_adjustment_basis'])->not->toBe($bases[1]['price_adjustment_basis']);
});

it('DB-T48 round-trips exact source NUMERIC strings through the repository and rolls back stale head writes', function (): void {
    $repository = $this->database->application()->container->get(CandleRepository::class);
    $expected = [
        'open' => '123456789012345678901234567890.12345678901234567890',
        'high' => '123456789012345678901234567890.12345678901234567900',
        'low' => '123456789012345678901234567890.12345678901234567890',
        'close' => '123456789012345678901234567890.12345678901234567895',
        'volume' => '0.0000000000000000000000000000000000000000000000000123456789',
    ];
    $revision = new CandleRevision(
        FOUNDATION_IDS['revision'],
        FOUNDATION_IDS['candle'],
        FOUNDATION_IDS['series'],
        $expected['open'],
        $expected['high'],
        $expected['low'],
        $expected['close'],
        $expected['volume'],
        'IDR',
        'share',
        '2026-01-05T09:00:00Z',
        'completed',
        'valid',
        FOUNDATION_IDS['provenance'],
        null,
    );

    $repository->saveRevisionAndAdvanceHead($revision, 0);
    $actual = $repository->findRevision(FOUNDATION_IDS['revision']);

    foreach ($expected as $field => $value) {
        expect($actual[$field])->toBe($value);
    }
    expect($actual['volume'])->not->toBe('0');
    expect(fn () => $this->database->transaction()->transaction(
        fn () => $this->connection->execute(
            'UPDATE candle_revisions SET close = ? WHERE revision_id = ?',
            ['1', FOUNDATION_IDS['revision']],
        ),
    ))->toThrow(Throwable::class);

    $stale = new CandleRevision(
        FOUNDATION_IDS['revision_two'],
        FOUNDATION_IDS['candle'],
        FOUNDATION_IDS['series'],
        '1',
        '2',
        '1',
        '2',
        '0',
        'IDR',
        'share',
        '2026-01-05T09:00:00Z',
        'completed',
        'valid',
        FOUNDATION_IDS['provenance'],
        FOUNDATION_IDS['revision'],
    );
    expect(fn () => $repository->saveRevisionAndAdvanceHead($stale, 0))
        ->toThrow(StaleCandleHeadException::class);
    expect($repository->findRevision(FOUNDATION_IDS['revision_two']))->toBeNull();

    $head = $this->connection->query(
        'SELECT revision_id, generation FROM candle_heads WHERE candle_id = ?',
        [FOUNDATION_IDS['candle']],
    )[0];
    expect($head['revision_id'])->toBe(FOUNDATION_IDS['revision'])
        ->and((int) $head['generation'])->toBe(1);
});

it('M02.4 preserves adapter numeric lexemes through canonicalization and PostgreSQL NUMERIC hydration', function (): void {
    $payload = <<<'JSON'
{"candles":[{"time":1,"open":123456789012345678901234567890.12345678901234567890,"high":123456789012345678901234567890.12345678901234567900,"low":123456789012345678901234567890.12345678901234567890,"close":123456789012345678901234567890.12345678901234567895,"volume":1.23456789e-50}],"meta":{"requested":1,"returned":1}}
JSON;
    $adapter = new EquticksAdapter(
        new MockTransport([new TransportResponse(200, [], $payload)]),
        new LosslessJsonCodec(),
    );
    $response = $adapter->candles('IDX:TEST01');
    $source = $response->candles[0];
    $numbers = [
        'open' => $source->open,
        'high' => $source->high,
        'low' => $source->low,
        'close' => $source->close,
        'volume' => $source->volume,
    ];
    $expected = [
        'open' => '123456789012345678901234567890.1234567890123456789',
        'high' => '123456789012345678901234567890.123456789012345679',
        'low' => '123456789012345678901234567890.1234567890123456789',
        'close' => '123456789012345678901234567890.12345678901234567895',
        'volume' => '0.' . str_repeat('0', 49) . '123456789',
    ];
    $normalized = [];
    foreach ($numbers as $field => $number) {
        $normalized[$field] = CanonicalDecimal::fromJsonNumber($number);
    }

    expect($normalized['open']->sourceLexeme)->toBe(
        '123456789012345678901234567890.12345678901234567890',
    );

    $repository = $this->database->application()->container->get(CandleRepository::class);
    $repository->saveRevisionAndAdvanceHead(
        new CandleRevision(
            FOUNDATION_IDS['revision'],
            FOUNDATION_IDS['candle'],
            FOUNDATION_IDS['series'],
            $normalized['open']->value,
            $normalized['high']->value,
            $normalized['low']->value,
            $normalized['close']->value,
            $normalized['volume']->value,
            'IDR',
            'share',
            '2026-01-05T09:00:00Z',
            'completed',
            'valid',
            FOUNDATION_IDS['provenance'],
            null,
        ),
        0,
    );

    $stored = $repository->findRevision(FOUNDATION_IDS['revision']);
    foreach ($expected as $field => $value) {
        expect($normalized[$field]->value)->toBe($value)
            ->and($stored[$field])->toBe($value);
    }
});
