<?php

declare(strict_types=1);

use App\InstrumentRegistry\Persistence\InstrumentMappingRepository;
use App\MarketData\Ingestion\CandleIngestionService;
use App\MarketData\Ingestion\DurableIngestionState;
use App\MarketData\Ingestion\FreshnessOutcome;
use App\MarketData\Ingestion\IngestionDisposition;
use App\MarketData\Ingestion\ReadinessOutcome;
use App\MarketData\Ingestion\SyntheticFixtureCorrectionHoldReleaseAuthorizer;
use App\MarketData\Ingestion\ScopeCompleteness;
use App\MarketData\Ingestion\SyntheticCandleEvidence;
use App\MarketData\Ingestion\SyntheticFixtureQuarantineResolutionAuthorizer;
use App\MarketData\Quality\QualityOutcome;
use App\MarketData\Persistence\CandleRepository;
use App\ProviderGateway\Adapter\EquticksAdapter;
use App\ProviderGateway\Exception\ProviderErrorKind;
use App\ProviderGateway\Exception\ProviderException;
use App\ProviderGateway\Json\LosslessJsonCodec;
use App\ProviderGateway\Response\ResponseCompleteness;
use App\ProviderGateway\QuotaManagement\FrozenQuotaClock;
use App\ProviderGateway\QuotaManagement\QuotaAdmissionService;
use App\ProviderGateway\QuotaManagement\QuotaAttemptIntent;
use App\ProviderGateway\QuotaManagement\QuotaConfiguration;
use App\ProviderGateway\QuotaManagement\QuotaControlledProvider;
use App\ProviderGateway\QuotaManagement\QuotaDispatchDisposition;
use App\ProviderGateway\Transport\MockTransport;
use App\ProviderGateway\Transport\TransportResponse;
use App\Operations\BackgroundJobs\BackgroundJobsPolicy;
use App\Operations\BackgroundJobs\RegisteredSyntheticIngestionWorkCatalog;
use App\Operations\BackgroundJobs\SyntheticCandleIngestionWorkHandler;
use App\Operations\BackgroundJobs\SyntheticIngestionWorkDefinition;
use App\Operations\BackgroundJobs\WorkIntentConsumer;
use App\Operations\BackgroundJobs\WorkIntentConsumerInterface;
use App\Operations\BackgroundJobs\WorkIntentRequest;
use App\Operations\BackgroundJobs\WorkIntentService;
use App\Operations\BackgroundJobs\OutboxRelay;
use App\Operations\BackgroundJobs\SyntheticScheduleTargetProviderInterface;
use App\Operations\BackgroundJobs\WorkIntentJob;
use Marko\Core\Command\CommandRunner;
use Marko\Core\Command\Input;
use Marko\Core\Command\Output;
use Marko\Queue\QueueConfig;
use Marko\Queue\QueueInterface;
use Marko\Queue\WorkerInterface;
use Marko\Queue\WorkerOptions;
use Marko\Testing\Fake\FakeClock;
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

it('authorizes the current synthetic registry scope before quota-controlled execution', function (): void {
    $service = $this->database->application()->container->get(CandleIngestionService::class);

    expect($service->isSyntheticExecutionAuthorized(evidenceFor($this->dates)))->toBeTrue()
        ->and($service->isSyntheticExecutionAuthorized(evidenceFor(
            $this->dates,
            ['providerSymbol' => 'IDX:UNKNOWN01'],
        )))->toBeFalse()
        ->and($service->isSyntheticExecutionAuthorized(evidenceFor(
            $this->dates,
            ['calendarVersion' => 'unknown-calendar'],
        )))->toBeFalse()
        ->and($service->isSyntheticExecutionAuthorized(evidenceFor(
            $this->dates,
            ['assessedAt' => '2037-03-24T00:00:00Z'],
        )))->toBeFalse();

    $this->connection->execute(
        "UPDATE rights_policies SET valid_to = '2037-03-20T00:00:00Z' WHERE rights_policy_id = ?",
        [INGESTION_IDS['rights']],
    );
    expect($service->isSyntheticExecutionAuthorized(evidenceFor($this->dates)))->toBeFalse();
});

it('keeps stale synthetic observations unavailable even when their canonical values remain valid', function (): void {
    $result = $this->database->application()->container
        ->get(CandleIngestionService::class)
        ->ingest(
            syntheticResponse(count($this->dates)),
            evidenceFor($this->dates, ['assessedAt' => '2037-03-24T00:00:00Z']),
        );

    expect($result->freshness)->toBe(FreshnessOutcome::STALE)
        ->and($result->readiness)->toBe(ReadinessOutcome::UNAVAILABLE)
        ->and($result->persistedCount)->toBe(21);
});

it('fails a durable work item before creating provider attempts when current identity authority is unknown', function (): void {
    $now = new DateTimeImmutable('2037-03-21T12:00:00Z');
    $policy = BackgroundJobsPolicy::developmentDefaults();
    $transaction = $this->database->transaction();
    $work = new WorkIntentService($this->connection, $transaction, $policy);
    $quota = new QuotaAdmissionService(
        $this->connection,
        $transaction,
        new FrozenQuotaClock($now),
    );
    $quota->configure(new QuotaConfiguration(
        'a1000000-0000-4000-8000-000000000099',
        'SYNTHETIC_FIXTURE',
        'synthetic-preflight-account',
        'a2000000-0000-4000-8000-000000000099',
        'synthetic-preflight-v1',
        $now,
        'known',
        50,
        50,
        0,
        'known',
        200,
        200,
        0,
        new DateTimeImmutable('2037-03-01T00:00:00Z'),
        new DateTimeImmutable('2037-04-01T00:00:00Z'),
        'known',
        30,
        60,
        'sliding',
        ['candles' => 2],
    ));
    $unauthorizedTarget = 'IDX:UNKNOWN01';
    $evidence = evidenceFor($this->dates, ['providerSymbol' => $unauthorizedTarget]);
    $definition = new SyntheticIngestionWorkDefinition(
        accountId: 'a1000000-0000-4000-8000-000000000099',
        providerSymbol: $unauthorizedTarget,
        count: 21,
        providerResponse: new TransportResponse(200, [], '{"candles":[]}'),
        evidence: $evidence,
        runId: 'synthetic-unauthorized-run',
        actorRef: 'synthetic-unauthorized-test',
        policyVersion: 'synthetic-preflight-v1',
    );
    $record = $work->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:unauthorized:' . bin2hex(random_bytes(6)),
        jobType: SyntheticCandleIngestionWorkHandler::JOB_TYPE,
        targetId: $unauthorizedTarget,
        generation: 1,
        schemaVersion: 1,
        availableAt: $now,
        deadlineAt: $now->modify('+300 seconds'),
    ));
    $container = $this->database->application()->container;
    $handler = new SyntheticCandleIngestionWorkHandler(
        $work,
        $quota,
        $container->get(CandleIngestionService::class),
        new DurableIngestionState($this->connection, $transaction),
        new RegisteredSyntheticIngestionWorkCatalog([$unauthorizedTarget => $definition]),
        new FakeClock($now),
        $transaction,
    );
    $consumer = new WorkIntentConsumer(
        $this->connection,
        $work,
        $handler,
        new FakeClock($now),
        $policy,
        $container->get(QueueConfig::class),
    );

    $consumer->consume($record->workId, 1);

    expect($this->connection->query(
        'SELECT state, outcome_code FROM work_intents WHERE work_id = ?',
        [$record->workId],
    )[0])->toMatchArray([
        'state' => 'failed',
        'outcome_code' => 'SYNTHETIC_SCOPE_NOT_AUTHORIZED',
    ])
        ->and((int) $this->connection->query(
            'SELECT count(*) AS count FROM work_attempts WHERE work_id = ?',
            [$record->workId],
        )[0]['count'])->toBe(0)
        ->and((int) $this->connection->query('SELECT count(*) AS count FROM quota_attempts')[0]['count'])->toBe(0)
        ->and((int) $this->connection->query('SELECT count(*) AS count FROM candle_revisions')[0]['count'])->toBe(0);
});

it('integrates quota-controlled synthetic provider dispatch with candle ingestion without promoting provider completeness', function (): void {
    $clock = new FrozenQuotaClock(new DateTimeImmutable('2037-03-22T12:00:00Z'));
    $quota = new QuotaAdmissionService(
        $this->database->connection(),
        $this->database->transaction(),
        $clock,
    );
    $quota->configure(new QuotaConfiguration(
        'a1000000-0000-4000-8000-000000000099',
        'SYNTHETIC_FIXTURE',
        'synthetic-ingestion-integration-account',
        'a2000000-0000-4000-8000-000000000099',
        'synthetic-ingestion-integration-v1',
        $clock->now(),
        'known',
        50,
        50,
        0,
        'known',
        200,
        200,
        0,
        new DateTimeImmutable('2037-03-01T00:00:00Z'),
        new DateTimeImmutable('2037-04-01T00:00:00Z'),
        'known',
        30,
        60,
        'sliding',
        ['candles' => 2],
    ));
    $payload = '{"candles":[' . implode(',', array_map(
        static fn (int $index): string => sprintf(
            '{"time":%d,"open":10.00000000000000000001,"high":12.00000000000000000002,"low":9.00000000000000000001,"close":11.00000000000000000001,"volume":0}',
            1000 + $index,
        ),
        range(1, 21),
    )) . '],"meta":{"requested":21,"returned":21}}';
    $transport = new MockTransport([
        new TransportResponse(
            200,
            ['X-Quota-Remaining' => '48', 'X-Quota-Period-Remaining' => '198'],
            $payload,
        ),
    ]);
    $provider = new QuotaControlledProvider(
        $quota,
        new EquticksAdapter($transport, new LosslessJsonCodec()),
    );
    $intent = new QuotaAttemptIntent(
        'a1000000-0000-4000-8000-000000000099',
        'a3000000-0000-4000-8000-000000000099',
        'candles',
        'synthetic-quota-ingestion-integration',
        hash('sha256', 'synthetic quota ingestion integration request'),
    );
    $dispatch = $provider->candles($intent, 'IDX:TEST01', 'D', 21);
    $ingestion = $this->database->application()->container
        ->get(CandleIngestionService::class)
        ->ingest($dispatch->response, evidenceFor($this->dates));
    $quotaState = $this->connection->query(
        'SELECT state FROM quota_attempts WHERE attempt_id = ?',
        [$intent->attemptId],
    )[0]['state'];
    $accounting = $this->connection->query(
        "SELECT sum(consumed_units) AS consumed, sum(potential_units) AS potential FROM quota_windows WHERE account_id = ?",
        ['a1000000-0000-4000-8000-000000000099'],
    )[0];

    expect($dispatch->disposition)->toBe(QuotaDispatchDisposition::DISPATCHED)
        ->and($dispatch->response)->toBeInstanceOf(\App\ProviderGateway\Response\CandlesResponse::class)
        ->and($ingestion->disposition)->toBe(IngestionDisposition::ACCEPT)
        ->and($ingestion->persistedCount)->toBe(21)
        ->and($ingestion->providerCompleteness)->toBe(ResponseCompleteness::UNKNOWN)
        ->and($quotaState)->toBe('confirmed')
        ->and((int) $accounting['consumed'])->toBe(4)
        ->and((int) $accounting['potential'])->toBe(0)
        ->and($transport->requests())->toHaveCount(1);
});

it('runs enabled synthetic scheduled work through the native scheduler, relay and worker with ack recovery', function (): void {
    if (getenv('M026_NATIVE_RUNTIME') !== '1') {
        $this->markTestSkipped('Run in a dedicated disposable database with M026_NATIVE_RUNTIME=1.');
    }

    $now = new DateTimeImmutable('2037-03-22T12:00:00Z');
    $clock = new FrozenQuotaClock($now);
    $quota = new QuotaAdmissionService(
        $this->database->connection(),
        $this->database->transaction(),
        $clock,
    );
    $quota->configure(new QuotaConfiguration(
        'a1000000-0000-4000-8000-000000000099',
        'SYNTHETIC_FIXTURE',
        'synthetic-work-handler-account',
        'a2000000-0000-4000-8000-000000000099',
        'synthetic-work-handler-v1',
        $now,
        'known',
        50,
        50,
        0,
        'known',
        200,
        200,
        0,
        new DateTimeImmutable('2037-03-01T00:00:00Z'),
        new DateTimeImmutable('2037-04-01T00:00:00Z'),
        'known',
        30,
        60,
        'sliding',
        ['candles' => 2],
    ));
    $body = '{"candles":[' . implode(',', array_map(
        static fn (int $index): string => sprintf(
            '{"time":%d,"open":10.00000000000000000001,"high":12.00000000000000000002,"low":9.00000000000000000001,"close":11.00000000000000000001,"volume":0}',
            1000 + $index,
        ),
        range(1, 21),
    )) . '],"meta":{"requested":21,"returned":21}}';
    $definition = new SyntheticIngestionWorkDefinition(
        accountId: 'a1000000-0000-4000-8000-000000000099',
        providerSymbol: 'IDX:TEST01',
        count: 21,
        providerResponse: new TransportResponse(
            200,
            ['X-Quota-Remaining' => '48', 'X-Quota-Period-Remaining' => '198'],
            $body,
        ),
        evidence: evidenceFor($this->dates),
        runId: 'synthetic-work-handler-run',
        actorRef: 'synthetic-work-handler-test',
        policyVersion: 'synthetic-work-handler-v1',
    );
    $work = new WorkIntentService(
        $this->database->connection(),
        $this->database->transaction(),
        new BackgroundJobsPolicy(
            enabled: true,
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
    );
    $container = $this->database->application()->container;
    $policy = new BackgroundJobsPolicy(
        enabled: true,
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
    );
    $container->instance(BackgroundJobsPolicy::class, $policy);
    $container->instance(\Psr\Clock\ClockInterface::class, new FakeClock($now));
    $container->instance(
        SyntheticScheduleTargetProviderInterface::class,
        new class implements SyntheticScheduleTargetProviderInterface {
            public function targets(): array
            {
                return [[
                    'target_key' => 'IDX:TEST01',
                    'job_type' => SyntheticCandleIngestionWorkHandler::JOB_TYPE,
                    'generation' => 1,
                ]];
            }
        },
    );
    $handler = new SyntheticCandleIngestionWorkHandler(
        $work,
        $quota,
        $container->get(CandleIngestionService::class),
        new DurableIngestionState($this->connection, $this->database->transaction()),
        new RegisteredSyntheticIngestionWorkCatalog(['IDX:TEST01' => $definition]),
        new FakeClock($now),
        $this->database->transaction(),
    );
    $consumerBinding = $container->get(WorkIntentConsumerInterface::class);
    $consumer = new WorkIntentConsumer(
        $this->connection,
        $work,
        $handler,
        new FakeClock($now),
        $policy,
        $container->get(QueueConfig::class),
    );
    $container->instance(WorkIntentConsumerInterface::class, $consumer);

    $outputStream = fopen('php://temp', 'w+');
    try {
        expect($container->get(CommandRunner::class)->run(
            'schedule:run',
            new Input(['marko', 'schedule:run']),
            new Output($outputStream),
        ))->toBe(0);
    } finally {
        fclose($outputStream);
    }
    $record = $this->connection->query(
        'SELECT work_id FROM work_intents WHERE job_type = ? AND target_id = ? ORDER BY created_at DESC LIMIT 1',
        [SyntheticCandleIngestionWorkHandler::JOB_TYPE, 'IDX:TEST01'],
    )[0];
    $queue = $container->get(QueueInterface::class);
    $worker = $container->get(WorkerInterface::class);
    $runtimeQueue = 'm026-native-' . bin2hex(random_bytes(6));
    $this->database->transaction()->commit();
    $transportJob = $this->connection->query(
        'SELECT transport_job_id FROM outbox_records WHERE work_id = ? ORDER BY delivery_number DESC LIMIT 1',
        [$record['work_id']],
    )[0]['transport_job_id'];
    $this->connection->execute('UPDATE jobs SET queue = ? WHERE id = ?', [$runtimeQueue, $transportJob]);
    expect($this->connection->query(
        'SELECT id FROM jobs WHERE id = ?',
        [$transportJob],
    ))->toHaveCount(1);
    $this->connection->execute('DELETE FROM jobs WHERE id = ?', [$transportJob]);
    $relay = $container->get(OutboxRelay::class);
    expect($relay->recreateMissingTransportRows())->toBe(1)
        ->and($relay->relayDue())->toBe(1)
        ->and($queue->size('default'))->toBeGreaterThanOrEqual(1);
    $recreatedTransportJob = $this->connection->query(
        'SELECT transport_job_id FROM outbox_records WHERE work_id = ? ORDER BY delivery_number DESC LIMIT 1',
        [$record['work_id']],
    )[0]['transport_job_id'];
    $this->connection->execute('UPDATE jobs SET queue = ? WHERE id = ?', [$runtimeQueue, $recreatedTransportJob]);
    expect($queue->size($runtimeQueue))->toBe(1);
    $this->connection->execute(<<<'SQL'
CREATE FUNCTION reject_native_job_ack() RETURNS trigger LANGUAGE plpgsql AS $$
BEGIN
    RAISE EXCEPTION 'synthetic queue acknowledgment fault';
END;
$$
SQL);
    $this->connection->execute(<<<'SQL'
CREATE TRIGGER reject_native_job_ack_trigger
BEFORE DELETE ON jobs
FOR EACH ROW EXECUTE FUNCTION reject_native_job_ack()
SQL);
    expect(fn () => $worker->work(
        queues: [$runtimeQueue],
        once: true,
        sleep: 0,
        options: new WorkerOptions(timeout: 45, maxJobs: 1),
    ))->toThrow(Throwable::class);
    expect($this->connection->query(
        'SELECT id FROM jobs WHERE id = ?',
        [$recreatedTransportJob],
    ))->toHaveCount(1);
    $this->connection->execute('DROP TRIGGER reject_native_job_ack_trigger ON jobs');
    $this->connection->execute('DROP FUNCTION reject_native_job_ack()');
    $this->connection->execute(
        "UPDATE jobs SET reserved_at = CURRENT_TIMESTAMP - INTERVAL '120 seconds' WHERE id = ?",
        [$recreatedTransportJob],
    );
    $worker->work(
        queues: [$runtimeQueue],
        once: true,
        sleep: 0,
        options: new WorkerOptions(timeout: 45, maxJobs: 1),
    );
    $container->instance(WorkIntentConsumerInterface::class, $consumerBinding);
    $queue->push(new WorkIntentJob($record['work_id'], 1), $runtimeQueue);
    $worker->work(
        queues: [$runtimeQueue],
        once: true,
        sleep: 0,
        options: new WorkerOptions(timeout: 45, maxJobs: 1),
    );
    $workState = $this->connection->query(
        'SELECT state, outcome_code FROM work_intents WHERE work_id = ?',
        [$record['work_id']],
    )[0];
    $attempt = $this->connection->query(
        'SELECT attempt_id, state, quota_attempt_id FROM work_attempts WHERE work_id = ?',
        [$record['work_id']],
    )[0];

    expect($workState['state'])->toBe('completed')
        ->and($workState['outcome_code'])->toBe('INGESTION_ACCEPTED')
        ->and($attempt['state'])->toBe('settled')
        ->and($attempt['quota_attempt_id'])->toBe($attempt['attempt_id'])
        ->and($this->connection->query(
            'SELECT high_water_session FROM ingestion_checkpoints WHERE checkpoint_key = ?',
            ['synthetic:IDX:TEST01:D'],
        )[0]['high_water_session'])->toBe($this->dates[20])
        ->and((int) $this->connection->query('SELECT count(*) AS count FROM candle_heads')[0]['count'])->toBe(21)
        ->and((int) $this->connection->query(
            "SELECT count(*) AS count FROM ingestion_gaps WHERE checkpoint_key = ? AND state = 'resolved'",
            ['synthetic:IDX:TEST01:D'],
        )[0]['count'])->toBe(21)
        ->and($this->connection->query(
            'SELECT state FROM quota_attempts WHERE attempt_id = ?',
            [$attempt['quota_attempt_id']],
        )[0]['state'])->toBe('confirmed');
    expect($queue->size($runtimeQueue))->toBe(0)
        ->and((int) $this->connection->query(
            'SELECT count(*) AS count FROM work_attempts WHERE work_id = ?',
            [$record['work_id']],
        )[0]['count'])->toBe(1);
});

it('rolls back canonical corrections when their durable correction handoff cannot commit', function (): void {
    $now = new DateTimeImmutable('2037-03-22T12:00:00Z');
    $this->database->application()->container
        ->get(CandleIngestionService::class)
        ->ingest(syntheticResponse(21), evidenceFor($this->dates));
    $headsBefore = $this->connection->query(
        'SELECT candle_id, revision_id, generation FROM candle_heads ORDER BY candle_id',
    );
    $this->connection->execute(<<<'SQL'
CREATE FUNCTION reject_correction_handoff() RETURNS trigger LANGUAGE plpgsql AS $$
BEGIN
    RAISE EXCEPTION 'synthetic correction-handoff commit fault';
END;
$$
SQL);
    $this->connection->execute(<<<'SQL'
CREATE TRIGGER reject_correction_handoff_trigger
BEFORE INSERT ON ingestion_correction_handoffs
FOR EACH ROW EXECUTE FUNCTION reject_correction_handoff()
SQL);

    $quota = new QuotaAdmissionService(
        $this->connection,
        $this->database->transaction(),
        new FrozenQuotaClock($now),
    );
    $quota->configure(new QuotaConfiguration(
        'a1000000-0000-4000-8000-000000000099',
        'SYNTHETIC_FIXTURE',
        'synthetic-atomic-handoff-account',
        'a2000000-0000-4000-8000-000000000099',
        'synthetic-atomic-handoff-v1',
        $now,
        'known',
        50,
        50,
        0,
        'known',
        200,
        200,
        0,
        new DateTimeImmutable('2037-03-01T00:00:00Z'),
        new DateTimeImmutable('2037-04-01T00:00:00Z'),
        'known',
        30,
        60,
        'sliding',
        ['candles' => 2],
    ));
    $correctedBody = '{"candles":[' . implode(',', array_map(
        static fn (int $index): string => sprintf(
            '{"time":%d,"open":10.00000000000000000001,"high":12.00000000000000000002,"low":9.00000000000000000001,"close":11.00000000000000000002,"volume":0}',
            1000 + $index,
        ),
        range(1, 21),
    )) . '],"meta":{"requested":21,"returned":21}}';
    $definition = new SyntheticIngestionWorkDefinition(
        accountId: 'a1000000-0000-4000-8000-000000000099',
        providerSymbol: 'IDX:TEST01',
        count: 21,
        providerResponse: new TransportResponse(
            200,
            ['X-Quota-Remaining' => '48', 'X-Quota-Period-Remaining' => '198'],
            $correctedBody,
        ),
        evidence: evidenceFor($this->dates, ['allowSyntheticRevision' => true]),
        runId: 'synthetic-atomic-handoff-run',
        actorRef: 'synthetic-atomic-handoff-test',
        policyVersion: 'synthetic-atomic-handoff-v1',
    );
    $work = new WorkIntentService(
        $this->connection,
        $this->database->transaction(),
        BackgroundJobsPolicy::developmentDefaults(),
    );
    $record = $work->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:atomic-correction:' . bin2hex(random_bytes(8)),
        jobType: SyntheticCandleIngestionWorkHandler::JOB_TYPE,
        targetId: 'IDX:TEST01',
        generation: 1,
        schemaVersion: 1,
        availableAt: $now,
        deadlineAt: $now->modify('+300 seconds'),
    ));
    $container = $this->database->application()->container;
    $handler = new SyntheticCandleIngestionWorkHandler(
        $work,
        $quota,
        $container->get(CandleIngestionService::class),
        new DurableIngestionState($this->connection, $this->database->transaction()),
        new RegisteredSyntheticIngestionWorkCatalog(['IDX:TEST01' => $definition]),
        new FakeClock($now),
        $this->database->transaction(),
    );

    $consumer = new WorkIntentConsumer(
        $this->connection,
        $work,
        $handler,
        new FakeClock($now),
        BackgroundJobsPolicy::developmentDefaults(),
        $container->get(QueueConfig::class),
    );
    $consumer->consume($record->workId, 1);
    $consumer->consume($record->workId, 1);

    expect($this->connection->query(
        'SELECT candle_id, revision_id, generation FROM candle_heads ORDER BY candle_id',
    ))->toBe($headsBefore)
        ->and((int) $this->connection->query(
            'SELECT count(*) AS count FROM ingestion_correction_handoffs',
        )[0]['count'])->toBe(0)
        ->and($this->connection->query(
            'SELECT state FROM work_intents WHERE work_id = ?',
            [$record->workId],
        )[0]['state'])->toBe('reconcile')
        ->and($this->connection->query(
            'SELECT state FROM work_attempts WHERE work_id = ?',
            [$record->workId],
        )[0]['state'])->toBe('dispatched')
        ->and((int) $this->connection->query(
            'SELECT count(*) AS count FROM work_attempts WHERE work_id = ?',
            [$record->workId],
        )[0]['count'])->toBe(1);
});

it('defers a synthetic 429 until Retry-After and re-admits a new durable provider attempt', function (): void {
    $now = new DateTimeImmutable('2037-03-22T12:00:00Z');
    $applicationClock = new FakeClock($now);
    $quotaClock = new FrozenQuotaClock($now);
    $quota = new QuotaAdmissionService(
        $this->database->connection(),
        $this->database->transaction(),
        $quotaClock,
    );
    $quota->configure(new QuotaConfiguration(
        'a1000000-0000-4000-8000-000000000099',
        'SYNTHETIC_FIXTURE',
        'synthetic-retry-account',
        'a2000000-0000-4000-8000-000000000098',
        'synthetic-retry-v1',
        $now,
        'known',
        50,
        50,
        0,
        'known',
        200,
        200,
        0,
        new DateTimeImmutable('2037-03-01T00:00:00Z'),
        new DateTimeImmutable('2037-04-01T00:00:00Z'),
        'known',
        30,
        60,
        'sliding',
        ['candles' => 2],
    ));
    $successBody = '{"candles":[' . implode(',', array_map(
        static fn (int $index): string => sprintf(
            '{"time":%d,"open":10.00000000000000000001,"high":12.00000000000000000002,"low":9.00000000000000000001,"close":11.00000000000000000001,"volume":0}',
            1000 + $index,
        ),
        range(1, 21),
    )) . '],"meta":{"requested":21,"returned":21}}';
    $definition = fn (TransportResponse $response): SyntheticIngestionWorkDefinition =>
        new SyntheticIngestionWorkDefinition(
            accountId: 'a1000000-0000-4000-8000-000000000099',
            providerSymbol: 'IDX:TEST01',
            count: 21,
            providerResponse: $response,
            evidence: evidenceFor($this->dates),
            runId: 'synthetic-retry-run',
            actorRef: 'synthetic-retry-test',
            policyVersion: 'synthetic-retry-v1',
        );
    $catalog = new class ([
        $definition(new TransportResponse(429, ['Retry-After' => '17'], '{"error":"rate limited"}')),
        $definition(new TransportResponse(
            200,
            ['X-Quota-Remaining' => '48', 'X-Quota-Period-Remaining' => '198'],
            $successBody,
        )),
    ]) implements \App\Operations\BackgroundJobs\SyntheticIngestionWorkCatalogInterface {
        /** @param list<SyntheticIngestionWorkDefinition> $definitions */
        public function __construct(private array $definitions)
        {
        }

        public function resolve(string $targetId, int $schemaVersion): ?SyntheticIngestionWorkDefinition
        {
            if ($targetId !== 'IDX:TEST01' || $schemaVersion !== 1) {
                return null;
            }

            return array_shift($this->definitions);
        }
    };
    $work = new WorkIntentService(
        $this->database->connection(),
        $this->database->transaction(),
        BackgroundJobsPolicy::developmentDefaults(),
    );
    $record = $work->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:retry-ingestion:' . bin2hex(random_bytes(8)),
        jobType: SyntheticCandleIngestionWorkHandler::JOB_TYPE,
        targetId: 'IDX:TEST01',
        generation: 1,
        schemaVersion: 1,
        availableAt: $now,
        deadlineAt: $now->modify('+300 seconds'),
    ));
    $container = $this->database->application()->container;
    $newHandler = fn (): SyntheticCandleIngestionWorkHandler => new SyntheticCandleIngestionWorkHandler(
        $work,
        $quota,
        $container->get(CandleIngestionService::class),
        new DurableIngestionState($this->connection, $this->database->transaction()),
        $catalog,
        $applicationClock,
        $this->database->transaction(),
    );
    $consumer = fn (): WorkIntentConsumer => new WorkIntentConsumer(
        $this->connection,
        $work,
        $newHandler(),
        $applicationClock,
        BackgroundJobsPolicy::developmentDefaults(),
        $container->get(QueueConfig::class),
    );

    $consumer()->consume($record->workId, 1);
    $retryState = $this->connection->query(
        'SELECT state, available_at FROM work_intents WHERE work_id = ?',
        [$record->workId],
    )[0];
    expect($retryState['state'])->toBe('retry_wait')
        ->and((new DateTimeImmutable($retryState['available_at']))->getTimestamp())
        ->toBe($now->getTimestamp() + 17);

    $applicationClock->travel('+17 seconds');
    $quotaClock->advanceSeconds(17);
    $consumer()->consume($record->workId, 1);
    $states = $this->connection->query(
        'SELECT attempt_number, state FROM work_attempts WHERE work_id = ? ORDER BY attempt_number',
        [$record->workId],
    );

    $completed = $this->connection->query(
        'SELECT state, outcome_code FROM work_intents WHERE work_id = ?',
        [$record->workId],
    )[0];
    expect($completed['state'])->toBe('completed')
        ->and($completed['outcome_code'])->toBe('INGESTION_ACCEPTED')
        ->and($states)->toHaveCount(2)
        ->and($states[0]['state'])->toBe('failed')
        ->and($states[1]['state'])->toBe('settled')
        ->and($this->connection->query(
            "SELECT count(*) AS count FROM quota_attempts WHERE account_id = ? AND state = 'confirmed'",
            ['a1000000-0000-4000-8000-000000000099'],
        )[0]['count'])->toBe(1);

    $ambiguous = $work->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:ambiguous-ingestion:' . bin2hex(random_bytes(8)),
        jobType: SyntheticCandleIngestionWorkHandler::JOB_TYPE,
        targetId: 'IDX:TEST01',
        generation: 1,
        schemaVersion: 1,
        availableAt: $applicationClock->now(),
        deadlineAt: $applicationClock->now()->modify('+300 seconds'),
    ));
    $ambiguousDefinition = new SyntheticIngestionWorkDefinition(
        accountId: 'a1000000-0000-4000-8000-000000000099',
        providerSymbol: 'IDX:TEST01',
        count: 21,
        providerResponse: TransportResponse::timeout(),
        evidence: evidenceFor($this->dates),
        runId: 'synthetic-ambiguous-run',
        actorRef: 'synthetic-ambiguous-test',
        policyVersion: 'synthetic-retry-v1',
    );
    $ambiguousHandler = new SyntheticCandleIngestionWorkHandler(
        $work,
        $quota,
        $container->get(CandleIngestionService::class),
        new DurableIngestionState($this->connection, $this->database->transaction()),
        new RegisteredSyntheticIngestionWorkCatalog(['IDX:TEST01' => $ambiguousDefinition]),
        $applicationClock,
        $this->database->transaction(),
    );
    (new WorkIntentConsumer(
        $this->connection,
        $work,
        $ambiguousHandler,
        $applicationClock,
        BackgroundJobsPolicy::developmentDefaults(),
        $container->get(QueueConfig::class),
    ))->consume($ambiguous->workId, 1);
    $ambiguousState = $this->connection->query(
        'SELECT state, outcome_code FROM work_intents WHERE work_id = ?',
        [$ambiguous->workId],
    )[0];
    $ambiguousAttempt = $this->connection->query(
        'SELECT state FROM work_attempts WHERE work_id = ?',
        [$ambiguous->workId],
    );

    expect($ambiguousState['state'])->toBe('reconcile')
        ->and($ambiguousState['outcome_code'])->toBe('RECONCILIATION_REQUIRED_PROVIDER_OUTCOME_AMBIGUOUS')
        ->and($ambiguousAttempt)->toHaveCount(1)
        ->and($ambiguousAttempt[0]['state'])->toBe('ambiguous');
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
        ->and($result->readiness)->toBe(ReadinessOutcome::UNAVAILABLE)
        ->and($result->lastValidSessionDate)->toBe($this->dates[19])
        ->and($result->freshnessLimitations)->toContain('EXPECTED_BAR_MISSING');
});

it('quarantines conflicting duplicate observations before persisting either version for that session', function (): void {
    $service = $this->database->application()->container->get(CandleIngestionService::class);
    $result = $service->ingest(
        syntheticResponse(21, ['duplicate' => 'conflicting']),
        evidenceFor($this->dates),
    );

    expect($result->reasonCodes)->toContain('REVISION_CONFLICT')
        ->and($result->qualityOutcome)->toBe(QualityOutcome::PENDING)
        ->and($result->disposition)->toBe(IngestionDisposition::QUARANTINE)
        ->and($result->readiness)->toBe(ReadinessOutcome::UNAVAILABLE)
        ->and($result->persistedCount)->toBe(20)
        ->and($result->observations[0]['disposition'])->toBe(IngestionDisposition::QUARANTINE->value)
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

it('requires authorized quarantine revalidation through normal ingestion and current scope rights before resolution', function (): void {
    $service = $this->database->application()->container->get(CandleIngestionService::class);
    $authorizedAt = new DateTimeImmutable('now', new DateTimeZone('UTC'));
    $evidence = evidenceFor($this->dates, ['assessedAt' => $authorizedAt->format(DATE_ATOM)]);
    $invalid = $service->ingest(
        syntheticResponse(21, ['high' => '9']),
        $evidence,
    );
    $work = (new WorkIntentService(
        $this->connection,
        $this->database->transaction(),
    ))->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:quarantine-revalidation:' . bin2hex(random_bytes(6)),
        jobType: 'synthetic.ingestion',
        targetId: 'IDX:TEST01',
        generation: 1,
        schemaVersion: 1,
        availableAt: new DateTimeImmutable('2037-03-22T00:00:00Z'),
        deadlineAt: new DateTimeImmutable('2037-03-22T00:05:00Z'),
    ));
    $ingestionState = new DurableIngestionState($this->connection, $this->database->transaction());
    $ingestionState->record(
        checkpointKey: 'synthetic:IDX:TEST01:revalidation',
        workId: $work->workId,
        observations: [$invalid->observations[0]],
        providerCode: 'SYNTHETIC_FIXTURE',
        endpoint: 'candles',
        runId: 'synthetic-quarantine-run',
        mappingVersion: 'synthetic-map-v1',
        policyVersion: 'synthetic-revalidation-policy-v1',
        actorRef: 'synthetic-ingestion-worker',
        discoveredAt: $authorizedAt,
    );
    $quarantineId = $this->connection->query(
        'SELECT quarantine_id FROM quarantine_cases WHERE policy_version = ?',
        ['synthetic-revalidation-policy-v1'],
    )[0]['quarantine_id'];
    $quarantineState = new DurableIngestionState(
        $this->connection,
        $this->database->transaction(),
        quarantineResolutionAuthorizer: new SyntheticFixtureQuarantineResolutionAuthorizer([[
            'quarantine_id' => $quarantineId,
            'authority_ref' => 'synthetic-independent-reviewer',
            'evidence_ref' => 'synthetic-fixture:quarantine-revalidation-evidence',
            'actor_ref' => 'synthetic-review-actor',
            'resolution_ref' => 'synthetic-quarantine-resolution',
            'disposition' => 'verified_valid',
            'policy_version' => 'synthetic-revalidation-policy-v1',
        ]]),
    );

    expect($invalid->disposition)->toBe(IngestionDisposition::QUARANTINE)
        ->and($invalid->persistedCount)->toBe(0)
        ->and($this->connection->query('SELECT revision_id FROM candle_revisions'))->toBe([])
        ->and($quarantineState->resolveQuarantine(
            $quarantineId,
            'synthetic-independent-reviewer',
            'synthetic-fixture:quarantine-revalidation-evidence',
            'synthetic-review-actor',
            'synthetic-quarantine-resolution',
            $authorizedAt,
            'verified_valid',
            'synthetic-revalidation-policy-v1',
        ))->toBeFalse()
        ->and($this->connection->query(
            'SELECT disposition FROM quarantine_cases WHERE quarantine_id = ?',
            [$quarantineId],
        )[0]['disposition'])->toBe('open');

    $revalidated = $service->ingest(syntheticResponse(21), $evidence);
    $canonicalRevisionId = $revalidated->observations[0]['revision_id'];
    $scopeCheck = $this->connection->query(
        <<<'SQL'
SELECT r.validation_status, r.completion_status, c.instrument_id, s.session_date,
       rp.status AS rights_status, rp.valid_from, rp.valid_to, rp.allowed_purposes, a.held
FROM candle_revisions r
JOIN candles c ON c.candle_id = r.candle_id
JOIN trading_sessions s ON s.session_id = c.session_id
JOIN provenance_records p ON p.provenance_id = r.provenance_id
JOIN rights_policies rp ON rp.rights_policy_id = p.rights_policy_id
JOIN ingestion_scope_authority a ON a.instrument_id = c.instrument_id AND a.series_id = c.series_id
WHERE r.revision_id = ?
SQL,
        [$canonicalRevisionId],
    );
    expect($revalidated->disposition)->toBe(IngestionDisposition::ACCEPT)
        ->and($revalidated->persistedCount)->toBe(21)
        ->and($canonicalRevisionId)->not->toBeNull()
        ->and($scopeCheck)->toHaveCount(1)
        ->and($quarantineState->resolveQuarantine(
            $quarantineId,
            'synthetic-independent-reviewer',
            'synthetic-fixture:quarantine-revalidation-evidence',
            'synthetic-review-actor',
            'synthetic-quarantine-resolution',
            $authorizedAt,
            'verified_valid',
            'synthetic-revalidation-policy-v1',
            $canonicalRevisionId,
        ))->toBeTrue();

    $resolution = $this->connection->query(
        'SELECT disposition, canonical_revision_id FROM quarantine_resolution_evidence WHERE quarantine_id = ?',
        [$quarantineId],
    )[0];
    expect($resolution['disposition'])->toBe('verified_valid')
        ->and($resolution['canonical_revision_id'])->toBe($canonicalRevisionId)
        ->and($this->connection->query(
            'SELECT disposition FROM quarantine_cases WHERE quarantine_id = ?',
            [$quarantineId],
        )[0]['disposition'])->toBe('resolved');
});

it('quarantines unknown units and labels stale data without asserting readiness', function (): void {
    $service = $this->database->application()->container->get(CandleIngestionService::class);
    $unknownUnits = $service->ingest(
        syntheticResponse(21),
        evidenceFor($this->dates, ['volumeUnit' => 'unknown']),
    );

    expect($unknownUnits->qualityOutcome)->toBe(QualityOutcome::PENDING)
        ->and($unknownUnits->reasonCodes)->toContain('UNIT_UNKNOWN')
        ->and($unknownUnits->disposition)->toBe(IngestionDisposition::QUARANTINE)
        ->and($unknownUnits->readiness)->toBe(ReadinessOutcome::PENDING)
        ->and($unknownUnits->observations[0]['disposition'])->toBe(IngestionDisposition::QUARANTINE->value)
        ->and($unknownUnits->observations[0]['affected_scope']['instrument_id'])->toBe(INGESTION_IDS['instrument'])
        ->and($unknownUnits->observations[0]['affected_scope']['session_date'])->toBe($this->dates[0])
        ->and($unknownUnits->observations[0]['affected_scope']['provider_symbol'])->toBe('IDX:TEST01')
        ->and($unknownUnits->observations[0]['affected_scope']['check_id'])->toBe('DQ-08')
        ->and($unknownUnits->observations[0]['affected_scope']['rights_policy_id'])->toBe(INGESTION_IDS['rights'])
        ->and($unknownUnits->observations[0]['affected_scope'])->not->toHaveKey('payload')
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

it('keeps unresolved-unit observations quarantined and requires verified series evidence before later acceptance', function (): void {
    $service = $this->database->application()->container->get(CandleIngestionService::class);
    $quarantined = $service->ingest(
        syntheticResponse(21),
        evidenceFor($this->dates, ['volumeUnit' => 'unknown']),
    );
    expect($quarantined->disposition)->toBe(IngestionDisposition::QUARANTINE)
        ->and($quarantined->reasonCodes)->toContain('UNIT_UNKNOWN')
        ->and((int) $this->connection->query('SELECT count(*) AS count FROM candle_revisions')[0]['count'])->toBe(0);

    $resolved = $service->ingest(syntheticResponse(21), evidenceFor($this->dates));
    expect($resolved->disposition)->toBe(IngestionDisposition::ACCEPT)
        ->and($resolved->qualityOutcome)->toBe(QualityOutcome::VALID)
        ->and($resolved->persistedCount)->toBe(21)
        ->and((int) $this->connection->query('SELECT count(*) AS count FROM candle_heads')[0]['count'])->toBe(21);
});

it('does not advance an existing valid head when a later observation has unresolved units', function (): void {
    $service = $this->database->application()->container->get(CandleIngestionService::class);
    $service->ingest(syntheticResponse(21), evidenceFor($this->dates));
    $before = $this->connection->query(
        'SELECT candle_id, revision_id, generation FROM candle_heads ORDER BY candle_id',
    );

    $result = $service->ingest(
        syntheticResponse(21, ['close' => '11.00000000000000000002']),
        evidenceFor($this->dates, ['volumeUnit' => 'unknown']),
    );
    $after = $this->connection->query(
        'SELECT candle_id, revision_id, generation FROM candle_heads ORDER BY candle_id',
    );

    expect($result->disposition)->toBe(IngestionDisposition::QUARANTINE)
        ->and($result->persistedCount)->toBe(0)
        ->and($after)->toBe($before);
});

it('withholds unavailable provider data when no authorized last-valid fallback is established', function (): void {
    $transport = new MockTransport([
        new TransportResponse(503, [], 'synthetic upstream unavailable'),
    ]);
    $adapter = new EquticksAdapter($transport, new LosslessJsonCodec());
    try {
        $adapter->candles('IDX:TEST01', 'D', 21);
        test()->fail('Synthetic provider outage should fail closed.');
    } catch (ProviderException $failure) {
        expect($failure->kind)->toBe(ProviderErrorKind::SERVER_ERROR);
    }

    $result = $this->database->application()->container
        ->get(CandleIngestionService::class)
        ->assessProviderFailure($failure);

    expect($result->disposition)->toBe(IngestionDisposition::DEFER)
        ->and($result->reasonCodes)->toContain('PROVIDER_UNAVAILABLE')
        ->and($result->readiness)->toBe(ReadinessOutcome::UNAVAILABLE)
        ->and($result->scopeCompleteness)->toBe(ScopeCompleteness::UNAVAILABLE)
        ->and($result->freshness)->toBe(FreshnessOutcome::UNKNOWN)
        ->and($result->lastValidSessionDate)->toBeNull()
        ->and($result->freshnessLimitations)->toContain('PROVIDER_UNAVAILABLE')
        ->and($transport->requests())->toHaveCount(1);
});

it('blocks ingestion when the synthetic-only rights policy has been revoked', function (): void {
    $this->connection->execute(
        "UPDATE rights_policies SET status = 'revoked' WHERE rights_policy_id = ?",
        [INGESTION_IDS['rights']],
    );

    expect(fn () => $this->database->application()->container
        ->get(CandleIngestionService::class)
        ->ingest(syntheticResponse(21), evidenceFor($this->dates)))
        ->toThrow(InvalidArgumentException::class);

    expect((int) $this->connection->query('SELECT count(*) AS count FROM candle_revisions')[0]['count'])->toBe(0)
        ->and((int) $this->connection->query('SELECT count(*) AS count FROM candle_heads')[0]['count'])->toBe(0);
});

it('resolves a reused provider ticker to distinct canonical instruments across effective periods', function (): void {
    $secondInstrument = 'a3000000-0000-4000-8000-000000000002';
    $secondMapping = 'a4000000-0000-4000-8000-000000000002';
    $secondSeries = 'a7000000-0000-4000-8000-000000000002';
    $this->connection->execute(
        "UPDATE instruments SET ticker = 'REUSE', qualified_symbol = 'IDX:REUSE-A', valid_to = ? WHERE instrument_id = ?",
        [$this->dates[10], INGESTION_IDS['instrument']],
    );
    $this->connection->execute(
        <<<'SQL'
INSERT INTO instruments (
    instrument_id, market, exchange_code, ticker, qualified_symbol, display_name,
    instrument_type, currency, exchange_timezone, listing_status, coverage_status,
    valid_from, valid_to, provenance_id
) VALUES (?, 'idx', 'IDX', 'REUSE', 'IDX:REUSE-B', 'Fictional Reused Ticker B',
          'equity', 'IDR', 'Asia/Jakarta', 'active', 'supported', ?, NULL, ?)
SQL,
        [$secondInstrument, $this->dates[10], INGESTION_IDS['provenance_instrument']],
    );
    $this->connection->execute(
        <<<'SQL'
INSERT INTO instrument_mappings (
    mapping_id, instrument_id, provider_code, provider_symbol, valid_from,
    valid_to, mapping_version, verification_status, evidence_ref
) VALUES (?, ?, 'SYNTHETIC_FIXTURE', 'IDX:REUSE01', '2030-01-01', ?,
          'synthetic-map-v1', 'verified', ?),
         (?, ?, 'SYNTHETIC_FIXTURE', 'IDX:REUSE01', ?, NULL,
          'synthetic-map-v1', 'verified', ?)
SQL,
        [
            $secondMapping,
            INGESTION_IDS['instrument'],
            $this->dates[10],
            INGESTION_IDS['provenance_mapping'],
            'a4000000-0000-4000-8000-000000000003',
            $secondInstrument,
            $this->dates[10],
            INGESTION_IDS['provenance_mapping'],
        ],
    );
    $this->connection->execute(
        'INSERT INTO universe_members (universe_id, instrument_id, eligibility_basis_ref) VALUES (?, ?, ?)',
        [INGESTION_IDS['universe'], $secondInstrument, 'fictional effective-date eligibility'],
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
        [$secondSeries, $secondInstrument, INGESTION_IDS['provenance_series']],
    );
    $this->connection->execute(
        'INSERT INTO session_eligibility (universe_id, calendar_revision_id, instrument_id, status, reason) SELECT ?, calendar_revision_id, ?, \'eligible\', \'fictional ticker reuse fixture\' FROM calendar_heads',
        [INGESTION_IDS['universe'], $secondInstrument],
    );

    $result = $this->database->application()->container->get(CandleIngestionService::class)->ingest(
        syntheticResponse(21, ['providerSymbol' => 'IDX:REUSE01']),
        evidenceFor($this->dates, ['providerSymbol' => 'IDX:REUSE01']),
    );
    $counts = $this->connection->query(
        'SELECT instrument_id, count(*) AS candle_count FROM candles GROUP BY instrument_id ORDER BY instrument_id',
    );

    expect($result->disposition)->toBe(IngestionDisposition::ACCEPT)
        ->and($result->persistedCount)->toBe(21)
        ->and($counts)->toHaveCount(2)
        ->and(array_map(static fn (array $row): int => (int) $row['candle_count'], $counts))->toBe([10, 11])
        ->and(array_column($counts, 'instrument_id'))->toContain(INGESTION_IDS['instrument'], $secondInstrument);
});

it('excludes a verified synthetic holiday while retaining a genuinely missing eligible session', function (): void {
    $holiday = $this->dates[18];
    foreach ($this->dates as $index => $date) {
        $sessionId = $this->connection->query(
            'SELECT session_id FROM trading_sessions WHERE exchange_code = ? AND session_date = ?',
            ['IDX', $date],
        )[0]['session_id'];
        $revisionId = sprintf('a5%06d-2000-4000-8000-%012d', $index + 1, $index + 1);
        $status = $date === $holiday ? 'holiday' : 'scheduled';
        $this->connection->execute(
            <<<'SQL'
INSERT INTO calendar_revisions (
    calendar_revision_id, session_id, exchange_code, calendar_version,
    status, opens_at, closes_at, provenance_id
) VALUES (?, ?, 'IDX', 'synthetic-calendar-v2', ?, ?::timestamptz, ?::timestamptz, ?)
SQL,
            [
                $revisionId,
                $sessionId,
                $status,
                $date . 'T01:00:00Z',
                $date . 'T08:00:00Z',
                INGESTION_IDS['provenance_calendar'],
            ],
        );
        $this->connection->execute(
            'UPDATE calendar_heads SET calendar_revision_id = ?, generation = generation + 1 WHERE session_id = ?',
            [$revisionId, $sessionId],
        );
        if ($status === 'scheduled') {
            $this->connection->execute(
                'INSERT INTO session_eligibility (universe_id, calendar_revision_id, instrument_id, status, reason) VALUES (?, ?, ?, \'eligible\', ?)',
                [
                    INGESTION_IDS['universe'],
                    $revisionId,
                    INGESTION_IDS['instrument'],
                    'fictional versioned calendar fixture',
                ],
            );
        }
    }
    $sessionDates = [];
    for ($index = 1; $index <= 17; $index++) {
        $sessionDates[(string) (1000 + $index)] = $this->dates[$index - 1];
    }
    $sessionDates['1018'] = $this->dates[19];
    $sessionDates['1019'] = $this->dates[20];
    $result = $this->database->application()->container->get(CandleIngestionService::class)->ingest(
        syntheticResponse(19),
        evidenceFor($this->dates, [
            'calendarVersion' => 'synthetic-calendar-v2',
            'sessionDateByProviderTime' => $sessionDates,
        ]),
    );

    expect($result->expectedCount)->toBe(20)
        ->and($result->missingSessionDates)->toBe([$this->dates[17]])
        ->and($result->missingSessionDates)->not->toContain($holiday)
        ->and($result->scopeCompleteness)->toBe(ScopeCompleteness::PARTIAL)
        ->and($result->validCount)->toBe(19)
        ->and($result->persistedCount)->toBe(19)
        ->and($result->reasonCodes)->toContain('EXPECTED_BAR_MISSING');
});

it('returns no numeric coverage for an unknown or zero expected scope', function (): void {
    $result = $this->database->application()->container->get(CandleIngestionService::class)->ingest(
        syntheticResponse(0),
        evidenceFor([]),
    );

    expect($result->expectedCount)->toBe(0)
        ->and($result->scopeCompleteness)->toBe(ScopeCompleteness::UNAVAILABLE)
        ->and($result->readiness)->toBe(ReadinessOutcome::UNAVAILABLE)
        ->and(get_object_vars($result))->not->toHaveKey('coverageRatio');
});

it('quarantines a two-bar response with unknown units and finality without claiming readiness', function (): void {
    $result = $this->database->application()->container->get(CandleIngestionService::class)->ingest(
        syntheticResponse(2),
        evidenceFor($this->dates, [
            'volumeUnit' => 'unknown',
            'completion' => ['1001' => 'unknown', '1002' => 'unknown'],
        ]),
    );

    expect($result->providerCompleteness)->toBe(ResponseCompleteness::UNKNOWN)
        ->and($result->expectedCount)->toBe(21)
        ->and($result->receivedCount)->toBe(2)
        ->and($result->qualityOutcome)->toBe(QualityOutcome::PENDING)
        ->and($result->disposition)->toBe(IngestionDisposition::QUARANTINE)
        ->and($result->readiness)->toBe(ReadinessOutcome::UNAVAILABLE)
        ->and($result->reasonCodes)->toContain('UNIT_UNKNOWN')
        ->and($result->reasonCodes)->toContain('FINALITY_UNKNOWN')
        ->and($result->reasonCodes)->toContain('HISTORY_INSUFFICIENT')
        ->and($result->persistedCount)->toBe(0);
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
    $headBeforeConflict = $this->connection->query(
        'SELECT candle_id, revision_id, generation FROM candle_heads ORDER BY candle_id',
    );
    $conflict = $service->ingest(
        syntheticResponse(21, ['close' => '11.00000000000000000002']),
        evidenceFor($this->dates),
    );
    $headAfterConflict = $this->connection->query(
        'SELECT candle_id, revision_id, generation FROM candle_heads ORDER BY candle_id',
    );

    expect($conflict->disposition)->toBe(IngestionDisposition::QUARANTINE)
        ->and($conflict->reasonCodes)->toContain('REVISION_CONFLICT')
        ->and($conflict->observations[0]['disposition'])->toBe(IngestionDisposition::QUARANTINE->value)
        ->and($conflict->persistedCount)->toBe(0)
        ->and($headAfterConflict)->toBe($headBeforeConflict);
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

    $work = new WorkIntentService(
        $this->database->connection(),
        $this->database->transaction(),
        BackgroundJobsPolicy::developmentDefaults(),
    );
    $source = $work->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:correction-handoff:' . bin2hex(random_bytes(8)),
        jobType: SyntheticCandleIngestionWorkHandler::JOB_TYPE,
        targetId: 'IDX:TEST01',
        generation: 1,
        schemaVersion: 1,
        availableAt: new DateTimeImmutable('2037-03-22T12:00:00Z'),
        deadlineAt: new DateTimeImmutable('2037-03-22T12:05:00Z'),
    ));
    $state = new DurableIngestionState(
        $this->connection,
        $this->database->transaction(),
        new SyntheticFixtureCorrectionHoldReleaseAuthorizer(),
    );
    $state->record(
        checkpointKey: 'synthetic:IDX:TEST01:D',
        workId: $source->workId,
        observations: $authorized->observations,
        providerCode: 'SYNTHETIC_FIXTURE',
        endpoint: 'candles',
        runId: 'synthetic-correction-run',
        mappingVersion: 'synthetic-map-v1',
        policyVersion: 'synthetic-policy-v1',
        actorRef: 'synthetic-correction-test',
        discoveredAt: new DateTimeImmutable('2037-03-22T12:00:00Z'),
        corrections: $authorized->corrections,
    );
    $handoffs = $state->pendingCorrectionHandoffs();
    $nextHandoffs = $state->pendingCorrectionHandoffs(
        afterCorrectionId: $handoffs[array_key_last($handoffs)]['correction_id'],
    );
    expect(count($handoffs) + count($nextHandoffs))->toBe(count($authorized->corrections))
        ->and($handoffs[0]['state'])->toBe('pending')
        ->and($handoffs[0]['reason_code'])->toBe('CORRECTION_IMPACT_REQUIRES_RECONCILIATION')
        ->and((int) $this->connection->query(
            'SELECT generation FROM ingestion_scope_authority WHERE instrument_id = ? AND series_id = ?',
            [INGESTION_IDS['instrument'], INGESTION_IDS['series']],
        )[0]['generation'])->toBe(2)
        ->and($this->connection->query(
            'SELECT held FROM ingestion_scope_authority WHERE instrument_id = ? AND series_id = ?',
            [INGESTION_IDS['instrument'], INGESTION_IDS['series']],
        )[0]['held'])->toBeTrue()
        ->and((int) $handoffs[0]['target_generation'])->toBe(2)
        ->and($state->resolveCorrectionHandoff(
            $handoffs[0]['correction_id'],
            'unauthorized',
            'stale-evidence',
            'fixture:independent-reviewer',
            new DateTimeImmutable('2037-03-22T12:01:00Z'),
        ))->toBeFalse();

    expect(fn () => $this->database->application()->container
        ->get(CandleIngestionService::class)
        ->ingest(syntheticResponse(21, ['close' => '11.00000000000000000002']), evidenceFor($this->dates), 1))
        ->toThrow(RuntimeException::class);

    $releaseEvidence = [
        'authorityRef' => 'fixture:independent-correction-review',
        'evidenceRef' => 'fixture:correction-reconciled',
        'actorRef' => 'fixture:independent-reviewer',
    ];
    foreach ([...$handoffs, ...$nextHandoffs] as $handoff) {
        expect($state->resolveCorrectionHandoff(
            $handoff['correction_id'],
            $releaseEvidence['authorityRef'],
            $releaseEvidence['evidenceRef'],
            $releaseEvidence['actorRef'],
            new DateTimeImmutable('2037-03-22T12:02:00Z'),
        ))->toBeTrue();
    }
    expect($state->resolveCorrectionHandoff(
            $handoffs[0]['correction_id'],
            $releaseEvidence['authorityRef'],
            $releaseEvidence['evidenceRef'],
            $releaseEvidence['actorRef'],
            new DateTimeImmutable('2037-03-22T12:02:00Z'),
        ))->toBeTrue()
        ->and($this->connection->query(
            'SELECT held FROM ingestion_scope_authority WHERE instrument_id = ? AND series_id = ?',
            [INGESTION_IDS['instrument'], INGESTION_IDS['series']],
        )[0]['held'])->toBeFalse()
        ->and($this->database->application()->container
            ->get(CandleIngestionService::class)
            ->ingest(
                syntheticResponse(21, ['close' => '11.00000000000000000002']),
                evidenceFor($this->dates),
                2,
            )->disposition)->toBe(IngestionDisposition::ACCEPT);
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

    return $adapter->candles(
        $overrides['providerSymbol'] ?? 'IDX:TEST01',
        'D',
        $count > 0 ? $count : null,
    );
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
        $sessionDates[$time] = $overrides['sessionDateByProviderTime'][$time] ?? $date;
        $observedAt[$time] = $sessionDates[$time] . 'T08:00:00Z';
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
        $overrides['calendarVersion'] ?? 'synthetic-calendar-v1',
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
