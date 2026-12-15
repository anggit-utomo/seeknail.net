<?php

declare(strict_types=1);

use App\MarketData\Persistence\CandleRepository;
use App\MarketData\Persistence\CandleRevision;
use App\MarketData\Normalization\StableSyntheticId;
use Marko\Testing\Database\TestDatabase;
use Marko\Testing\TestCase as MarkoTestCase;

uses(MarkoTestCase::class);

afterEach(function (): void {
    if (!isset($this->fixtureIds, $this->database)) {
        return;
    }
    $connection = $this->database->connection();
    $connection->execute('DELETE FROM candle_heads WHERE candle_id = ?', [$this->fixtureIds['candle']]);
    $connection->execute('DELETE FROM candle_revisions WHERE candle_id = ?', [$this->fixtureIds['candle']]);
    $connection->execute('DELETE FROM candles WHERE candle_id = ?', [$this->fixtureIds['candle']]);
    $connection->execute('DELETE FROM observation_series WHERE series_id = ?', [$this->fixtureIds['series']]);
    $connection->execute('DELETE FROM trading_sessions WHERE session_id = ?', [$this->fixtureIds['session']]);
    $connection->execute('DELETE FROM instruments WHERE instrument_id = ?', [$this->fixtureIds['instrument']]);
    $connection->execute('DELETE FROM provenance_records WHERE provenance_id = ?', [$this->fixtureIds['provenance']]);
    $connection->execute('DELETE FROM rights_policies WHERE rights_policy_id = ?', [$this->fixtureIds['rights']]);
});

it('allows only one concurrent candle revision to advance a generation', function (): void {
    $this->database = TestDatabase::boot(dirname(__DIR__));
    $connection = $this->database->connection();
    $ids = [
        'rights' => StableSyntheticId::fromName('concurrent-rights-' . uniqid('', true)),
        'provenance' => StableSyntheticId::fromName('concurrent-provenance-' . uniqid('', true)),
        'instrument' => StableSyntheticId::fromName('concurrent-instrument-' . uniqid('', true)),
        'session' => StableSyntheticId::fromName('concurrent-session-' . uniqid('', true)),
        'series' => StableSyntheticId::fromName('concurrent-series-' . uniqid('', true)),
        'candle' => StableSyntheticId::fromName('concurrent-candle-' . uniqid('', true)),
        'revision' => StableSyntheticId::fromName('concurrent-revision-' . uniqid('', true)),
        'revision_a' => StableSyntheticId::fromName('concurrent-revision-a-' . uniqid('', true)),
        'revision_b' => StableSyntheticId::fromName('concurrent-revision-b-' . uniqid('', true)),
    ];
    $this->fixtureIds = $ids;

    $connection->execute(
        <<<'SQL'
INSERT INTO rights_policies (
    rights_policy_id, provider_code, version, valid_from, allowed_purposes, evidence_ref, status
) VALUES (?, 'SYNTHETIC_FIXTURE', ?, '2020-01-01T00:00:00Z',
          '["synthetic_test"]', 'fictional concurrency fixture only', 'synthetic_only')
SQL,
        [$ids['rights'], $ids['rights']],
    );
    $connection->execute(
        <<<'SQL'
INSERT INTO provenance_records (
    provenance_id, provider_code, source_operation, received_at, ingested_at,
    mapping_version, normalization_version, rights_policy_id, source_kind, verification_status
) VALUES (?, 'SYNTHETIC_FIXTURE', 'candles', '2037-03-01T00:00:00Z',
          '2037-03-01T00:00:00Z', 'synthetic-map-v1', 'm02.4-exact-decimal-v1',
          ?, 'synthetic', 'verified')
SQL,
        [$ids['provenance'], $ids['rights']],
    );
    $connection->execute(
        <<<'SQL'
INSERT INTO instruments (
    instrument_id, market, exchange_code, ticker, qualified_symbol, display_name,
    instrument_type, currency, exchange_timezone, listing_status, coverage_status, provenance_id
) VALUES (?, 'idx', 'IDX', 'TEST99', 'IDX:TEST99', 'Fictional Concurrent One',
          'equity', 'IDR', 'Asia/Jakarta', 'active', 'supported', ?)
SQL,
        [$ids['instrument'], $ids['provenance']],
    );
    $connection->execute(
        "INSERT INTO trading_sessions (session_id, exchange_code, session_date) VALUES (?, 'IDX', '2037-03-01')",
        [$ids['session']],
    );
    $connection->execute(
        <<<'SQL'
INSERT INTO observation_series (
    series_id, instrument_id, provider_code, currency, volume_unit,
    price_adjustment_basis, volume_adjustment_basis, session_basis,
    normalization_version, provenance_id
) VALUES (?, ?, 'SYNTHETIC_FIXTURE', 'IDR', 'share', 'raw', 'raw',
          'synthetic-local-session-v1', 'm02.4-exact-decimal-v1', ?)
SQL,
        [$ids['series'], $ids['instrument'], $ids['provenance']],
    );
    $connection->execute(
        "INSERT INTO candles (candle_id, instrument_id, session_id, timeframe, series_id) VALUES (?, ?, ?, 'D', ?)",
        [$ids['candle'], $ids['instrument'], $ids['session'], $ids['series']],
    );

    $repository = $this->database->application()->container->get(CandleRepository::class);
    $repository->saveRevisionAndAdvanceHead(
        new CandleRevision(
            $ids['revision'],
            $ids['candle'],
            $ids['series'],
            '10',
            '12',
            '9',
            '11',
            '1',
            'IDR',
            'share',
            '2037-03-01T08:00:00Z',
            'completed',
            'valid',
            $ids['provenance'],
            null,
        ),
        0,
    );

    $script = __DIR__ . '/fixtures/concurrent_candle_revision.php';
    $arguments = [
        [$ids['revision_a'], $ids['candle'], $ids['series'], '11.25', $ids['provenance'], $ids['revision']],
        [$ids['revision_b'], $ids['candle'], $ids['series'], '11.50', $ids['provenance'], $ids['revision']],
    ];
    $processes = [];
    foreach ($arguments as $argument) {
        $process = proc_open(
            [PHP_BINARY, $script, ...$argument],
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            dirname(__DIR__),
            getenv(),
        );
        if (!is_resource($process)) {
            throw new RuntimeException('Could not start a concurrent synthetic candle writer.');
        }
        fclose($pipes[0]);
        $processes[] = [$process, $pipes];
    }

    $outcomes = [];
    foreach ($processes as [$process, $pipes]) {
        $outcomes[] = trim(stream_get_contents($pipes[1]));
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exitCode = proc_close($process);
        if ($exitCode !== 0) {
            throw new RuntimeException(
                'Concurrent candle writer failed (exit ' . $exitCode . ', stdout ' . end($outcomes) . '): ' . $stderr,
            );
        }
    }

    sort($outcomes);
    $head = $repository->findHead($ids['candle']);
    $revisionCount = $connection->query(
        'SELECT count(*) AS count FROM candle_revisions WHERE candle_id = ?',
        [$ids['candle']],
    )[0]['count'];

    expect($outcomes)->toBe(['SAVED', 'STALE'])
        ->and((int) $head['generation'])->toBe(2)
        ->and((int) $revisionCount)->toBe(2);
});
