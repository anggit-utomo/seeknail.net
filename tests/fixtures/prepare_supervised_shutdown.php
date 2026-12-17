<?php

declare(strict_types=1);

use App\Operations\BackgroundJobs\BackgroundJobsPolicy;
use App\Operations\BackgroundJobs\OutboxRelay;
use App\Operations\BackgroundJobs\SyntheticCandleIngestionWorkHandler;
use App\Operations\BackgroundJobs\WorkIntentRequest;
use App\Operations\BackgroundJobs\WorkIntentService;
use App\ProviderGateway\QuotaManagement\QuotaAdmissionService;
use App\ProviderGateway\QuotaManagement\QuotaConfiguration;
use Marko\Core\Application;
use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Migration\Migrator;
use Marko\Database\Connection\TransactionInterface;
use Marko\Queue\QueueInterface;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

[$script, $evidenceDirectory] = $argv;
$pipelineOnly = in_array('--pipeline-only', $argv, true);

try {
    $application = Application::boot(dirname(__DIR__, 2));
    $container = $application->container;
    $connection = $container->get(ConnectionInterface::class);
    $transaction = $container->get(TransactionInterface::class);
    $container->get(Migrator::class)->migrate();

    $rightsId = 'a1000000-0000-4000-8000-000000000001';
    $provenanceIds = [
        'instrument' => 'a2000000-0000-4000-8000-000000000001',
        'mapping' => 'a2000000-0000-4000-8000-000000000002',
        'calendar' => 'a2000000-0000-4000-8000-000000000003',
        'series' => 'a2000000-0000-4000-8000-000000000004',
    ];
    $instrumentId = 'a3000000-0000-4000-8000-000000000001';
    $mappingId = 'a4000000-0000-4000-8000-000000000001';
    $universeId = 'a6000000-0000-4000-8000-000000000001';
    $seriesId = 'a7000000-0000-4000-8000-000000000001';

    $connection->execute(
        <<<'SQL'
INSERT INTO rights_policies (
    rights_policy_id, provider_code, version, valid_from, allowed_purposes, evidence_ref, status
) VALUES (?, 'SYNTHETIC_FIXTURE', 'shutdown-local-v1', '2020-01-01T00:00:00Z',
          '["synthetic_test"]', 'fictional local fixture; not a provider license', 'synthetic_only')
SQL,
        [$rightsId],
    );
    foreach ($provenanceIds as $kind => $provenanceId) {
        $connection->execute(
            <<<'SQL'
INSERT INTO provenance_records (
    provenance_id, provider_code, source_operation, source_instrument_key,
    received_at, ingested_at, mapping_version, normalization_version,
    rights_policy_id, source_kind, verification_status, request_correlation_id
) VALUES (?, 'SYNTHETIC_FIXTURE', ?, 'IDX:TEST01', '2037-03-01T00:00:00Z',
          '2037-03-01T00:00:00Z', 'synthetic-map-v1', 'm02.4-exact-decimal-v1',
          ?, 'synthetic', 'verified', ?)
SQL,
            [$provenanceId, $kind, $rightsId, 'shutdown-fixture-' . $kind],
        );
    }
    $connection->execute(
        <<<'SQL'
INSERT INTO instruments (
    instrument_id, market, exchange_code, ticker, qualified_symbol, display_name,
    instrument_type, currency, exchange_timezone, listing_status, coverage_status,
    valid_from, valid_to, provenance_id
) VALUES (?, 'idx', 'IDX', 'TEST01', 'IDX:TEST01', 'Fictional Shutdown Fixture',
          'equity', 'IDR', 'Asia/Jakarta', 'active', 'supported',
          '2030-01-01', NULL, ?)
SQL,
        [$instrumentId, $provenanceIds['instrument']],
    );
    $connection->execute(
        <<<'SQL'
INSERT INTO instrument_mappings (
    mapping_id, instrument_id, provider_code, provider_symbol, valid_from,
    valid_to, mapping_version, verification_status, evidence_ref
) VALUES (?, ?, 'SYNTHETIC_FIXTURE', 'IDX:TEST01', '2030-01-01',
          NULL, 'synthetic-map-v1', 'verified', ?)
SQL,
        [$mappingId, $instrumentId, $provenanceIds['mapping']],
    );
    $connection->execute(
        <<<'SQL'
INSERT INTO universe_versions (
    universe_id, market, version, effective_from, provenance_id, approval_ref
) VALUES (?, 'idx', 'shutdown-universe-v1', '2030-01-01', ?, 'fictional fixture only')
SQL,
        [$universeId, $provenanceIds['instrument']],
    );
    $connection->execute(
        "INSERT INTO universe_members (universe_id, instrument_id, eligibility_basis_ref) VALUES (?, ?, 'fictional synthetic eligibility')",
        [$universeId, $instrumentId],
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
        [$seriesId, $instrumentId, $provenanceIds['series']],
    );

    for ($day = 1; $day <= 21; $day++) {
        $date = sprintf('2037-03-%02d', $day);
        $sessionId = sprintf('a5%06d-0000-4000-8000-%012d', $day, $day);
        $calendarRevisionId = sprintf('a5%06d-1000-4000-8000-%012d', $day, $day);
        $connection->execute(
            "INSERT INTO trading_sessions (session_id, exchange_code, session_date) VALUES (?, 'IDX', ?)",
            [$sessionId, $date],
        );
        $connection->execute(
            <<<'SQL'
INSERT INTO calendar_revisions (
    calendar_revision_id, session_id, exchange_code, calendar_version,
    status, opens_at, closes_at, provenance_id
) VALUES (?, ?, 'IDX', 'synthetic-calendar-v1', 'scheduled', ?::timestamptz, ?::timestamptz, ?)
SQL,
            [
                $calendarRevisionId,
                $sessionId,
                $date . 'T01:00:00Z',
                $date . 'T08:00:00Z',
                $provenanceIds['calendar'],
            ],
        );
        $connection->execute(
            'INSERT INTO calendar_heads (session_id, calendar_revision_id, generation) VALUES (?, ?, 1)',
            [$sessionId, $calendarRevisionId],
        );
        $connection->execute(
            <<<'SQL'
INSERT INTO session_eligibility (universe_id, calendar_revision_id, instrument_id, status, reason)
VALUES (?, ?, ?, 'eligible', 'fictional synthetic fixture')
SQL,
            [$universeId, $calendarRevisionId, $instrumentId],
        );
    }

    $now = new DateTimeImmutable('2037-03-22T12:00:00Z');
    $quota = $container->get(QuotaAdmissionService::class);
    $quota->configure(new QuotaConfiguration(
        'a1000000-0000-4000-8000-000000000099',
        'SYNTHETIC_FIXTURE',
        'supervised-shutdown-fixture',
        'a2000000-0000-4000-8000-000000000099',
        'supervised-shutdown-v1',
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
    $workIds = [];
    if (!$pipelineOnly) {
        $work = new WorkIntentService($connection, $transaction, $policy);
        foreach (['first', 'second'] as $suffix) {
            $workIds[] = $work->enqueue(new WorkIntentRequest(
                logicalKey: 'synthetic:supervised-shutdown:' . $suffix,
                jobType: SyntheticCandleIngestionWorkHandler::JOB_TYPE,
                targetId: 'IDX:TEST01',
                generation: 1,
                schemaVersion: 1,
                availableAt: $now,
                deadlineAt: $now->modify('+300 seconds'),
            ))->workId;
        }

        $relay = new OutboxRelay(
            $connection,
            $transaction,
            $container->get(QueueInterface::class),
            $container->get(\Psr\Clock\ClockInterface::class),
            $policy,
        );
        if ($relay->relayDue(limit: 2) !== 2) {
            throw new RuntimeException('Fixture failed to relay both durable synthetic work items.');
        }
    }

    file_put_contents(
        $evidenceDirectory . '/fixture.json',
        json_encode([
            'work_ids' => $workIds,
            'now' => $now->format(DATE_ATOM),
        ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT),
        LOCK_EX,
    );
    fwrite(STDOUT, $pipelineOnly
        ? "SEEDED_AUTHORITY=1\nSEEDED_WORK_ITEMS=0\n"
        : "SEEDED_WORK_ITEMS=2\nOUTBOX_RELAYED=2\n");
} catch (Throwable $exception) {
    fwrite(STDERR, $exception::class . ': ' . $exception->getMessage() . "\n");
    exit(1);
}
