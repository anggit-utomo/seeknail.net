<?php

declare(strict_types=1);

use App\ProviderGateway\Adapter\EquticksAdapter;
use App\ProviderGateway\Json\LosslessJsonCodec;
use App\ProviderGateway\QuotaManagement\QuotaAdmissionDisposition;
use App\ProviderGateway\QuotaManagement\QuotaAdmissionService;
use App\ProviderGateway\QuotaManagement\QuotaAttemptIntent;
use App\ProviderGateway\QuotaManagement\QuotaConfiguration;
use App\ProviderGateway\QuotaManagement\QuotaControlledProvider;
use App\ProviderGateway\QuotaManagement\QuotaDispatchDisposition;
use App\ProviderGateway\QuotaManagement\FrozenQuotaClock;
use App\ProviderGateway\QuotaManagement\QuotaPeriodWindow;
use App\ProviderGateway\QuotaManagement\QuotaResolutionDisposition;
use App\ProviderGateway\QuotaManagement\QuotaResolutionEvidence;
use App\ProviderGateway\QuotaManagement\QuotaIdentifier;
use App\ProviderGateway\QuotaManagement\SyntheticFixtureQuotaResolutionAuthorizer;
use App\ProviderGateway\Transport\MockTransport;
use App\ProviderGateway\Transport\TransportResponse;
use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Connection\StatementInterface;
use Marko\Database\Connection\TransactionInterface;
use Marko\Testing\Database\RefreshDatabase;
use Marko\Testing\Database\TestDatabase;
use Marko\Testing\TestCase as MarkoTestCase;

uses(MarkoTestCase::class);

const QUOTA_TEST_ACCOUNT = 'b1000000-0000-4000-8000-000000000001';
const QUOTA_TEST_CONFIGURATION = 'b2000000-0000-4000-8000-000000000001';

beforeEach(function (): void {
    $this->database = TestDatabase::boot(dirname(__DIR__));
    $this->refresh = new RefreshDatabase($this->database);
    $this->refresh->begin();
    $this->connection = $this->database->connection();
    $now = new DateTimeImmutable('2037-03-01T12:00:00Z');
    $this->clock = new FrozenQuotaClock($now);
    $this->quota = new QuotaAdmissionService(
        $this->database->connection(),
        $this->database->transaction(),
        $this->clock,
    );

    $this->quota->configure(quotaConfiguration());
});

afterEach(function (): void {
    $this->refresh->rollback();
});

it('atomically admits a known-weight attempt across daily, period, and sliding-rate limits', function (): void {
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000001');

    $result = $this->quota->admit($intent);

    expect($result->disposition)->toBe(QuotaAdmissionDisposition::ADMITTED)
        ->and($result->attemptId)->toBe($intent->attemptId)
        ->and($result->reservationCount)->toBe(3)
        ->and($this->connection->query(
            "SELECT state FROM quota_attempts WHERE attempt_id = ?",
            [$intent->attemptId],
        )[0]['state'])->toBe('reserved');
});

it('blocks an unknown endpoint weight without creating a dispatchable reservation', function (): void {
    $unknown = new QuotaAttemptIntent(
        QUOTA_TEST_ACCOUNT,
        'b3000000-0000-4000-8000-000000000002',
        'analysis',
        'synthetic-job-2',
        hash('sha256', 'synthetic analysis attempt'),
    );

    $result = $this->quota->admit($unknown);

    expect($result->disposition)->toBe(QuotaAdmissionDisposition::BLOCKED)
        ->and($result->reasonCode)->toBe('CHARGE_UNKNOWN')
        ->and((int) $this->connection->query(
            "SELECT count(*) AS count FROM quota_reservations WHERE attempt_id = ?",
            [$unknown->attemptId],
        )[0]['count'])->toBe(0);
});

it('blocks daily, period, and rate admission independently when each applicable limit is unknown', function (
    string $configurationId,
    string $version,
    string $unknownDimension,
): void {
    $overrides = match ($unknownDimension) {
        'daily' => ['dailyLimitState' => 'unknown', 'dailyLimit' => null],
        'period' => ['periodLimitState' => 'unknown', 'periodLimit' => null],
        'rate' => ['rateLimitState' => 'unknown'],
    };
    $this->quota->configure(quotaConfiguration(...array_merge(
        ['configurationId' => $configurationId, 'version' => $version],
        $overrides,
    )));
    $transport = new MockTransport([
        new TransportResponse(200, [], '{"candles":[],"meta":{"requested":0,"returned":0}}'),
    ]);
    $provider = new QuotaControlledProvider(
        $this->quota,
        new EquticksAdapter($transport, new LosslessJsonCodec()),
    );
    $result = $provider->candles(
        quotaIntent(QuotaIdentifier::fromName('unknown-' . $unknownDimension . '-' . $version)),
        'IDX:TEST01',
        'D',
        1,
    );

    expect($result->disposition)->toBe(QuotaDispatchDisposition::BLOCKED)
        ->and($result->reasonCode)->toBe('LIMIT_UNKNOWN')
        ->and($transport->requests())->toBe([])
        ->and((int) $this->connection->query(
            "SELECT count(*) AS count FROM quota_reservations WHERE attempt_id = ? AND state IN ('reserved', 'potential')",
            [$result->attemptId],
        )[0]['count'])->toBe(0);
})->with([
    'unknown daily limit' => [
        'b2000000-0000-4000-8000-000000000041',
        'unknown-daily-v1',
        'daily',
    ],
    'unknown period limit' => [
        'b2000000-0000-4000-8000-000000000042',
        'unknown-period-v1',
        'period',
    ],
    'unknown rate limit' => [
        'b2000000-0000-4000-8000-000000000043',
        'unknown-rate-v1',
        'rate',
    ],
]);

it('blocks ordinary dispatch when the applicable endpoint charge is unknown', function (): void {
    $this->quota->configure(quotaConfiguration(
        configurationId: 'b2000000-0000-4000-8000-000000000044',
        version: 'unknown-weight-v2',
        weights: ['candles' => null],
    ));
    $transport = new MockTransport([
        new TransportResponse(200, [], '{"candles":[],"meta":{"requested":0,"returned":0}}'),
    ]);
    $provider = new QuotaControlledProvider(
        $this->quota,
        new EquticksAdapter($transport, new LosslessJsonCodec()),
    );
    $result = $provider->candles(
        quotaIntent('b3000000-0000-4000-8000-000000000044'),
        'IDX:TEST01',
        'D',
        1,
    );

    expect($result->disposition)->toBe(QuotaDispatchDisposition::BLOCKED)
        ->and($result->reasonCode)->toBe('CHARGE_UNKNOWN')
        ->and($transport->requests())->toBe([]);
});

it('denies a dispatch after an applicable daily window is exhausted', function (): void {
    $this->quota->recordExternalConsumption(
        QUOTA_TEST_ACCOUNT,
        'b4000000-0000-4000-8000-000000000001',
        'synthetic-external-a',
        10,
    );

    $intent = quotaIntent('b3000000-0000-4000-8000-000000000003');
    $result = $this->quota->admit($intent);

    expect($result->disposition)->toBe(QuotaAdmissionDisposition::DEFERRED)
        ->and($result->reasonCode)->toBe('WINDOW_EXHAUSTED');
});

it('rolls back every window reservation when the subscription period cannot admit the charge', function (): void {
    $this->quota->configure(quotaConfiguration(
        configurationId: 'b2000000-0000-4000-8000-000000000013',
        version: 'period-tight-v1',
        periodLimit: 4,
        periodInternalLimit: 4,
        periodReserve: 0,
    ));
    $this->quota->recordExternalConsumption(
        QUOTA_TEST_ACCOUNT,
        'b4000000-0000-4000-8000-000000000003',
        'synthetic-external-period-use',
        3,
    );

    $result = $this->quota->admit(quotaIntent('b3000000-0000-4000-8000-000000000013'));
    $windows = $this->connection->query(
        'SELECT window_kind, reserved_units FROM quota_windows WHERE account_id = ? ORDER BY window_kind',
        [QUOTA_TEST_ACCOUNT],
    );

    expect($result->disposition)->toBe(QuotaAdmissionDisposition::DEFERRED)
        ->and($result->reasonCode)->toBe('WINDOW_EXHAUSTED');
    foreach ($windows as $window) {
        expect((int) $window['reserved_units'])->toBe(0);
    }
    expect((int) $this->connection->query(
        'SELECT count(*) AS count FROM quota_reservations WHERE attempt_id = ?',
        ['b3000000-0000-4000-8000-000000000013'],
    )[0]['count'])->toBe(0);
});

it('does not invoke mock transport when quota-controlled dispatch is denied', function (): void {
    $transport = new MockTransport([
        new TransportResponse(200, [], '{"candles":[],"meta":{"requested":0,"returned":0}}'),
    ]);
    $provider = new QuotaControlledProvider(
        $this->quota,
        new EquticksAdapter($transport, new LosslessJsonCodec()),
    );
    $this->quota->recordExternalConsumption(
        QUOTA_TEST_ACCOUNT,
        'b4000000-0000-4000-8000-000000000002',
        'synthetic-external-b',
        10,
    );

    $result = $provider->candles(
        quotaIntent('b3000000-0000-4000-8000-000000000004'),
        'IDX:TEST01',
        'D',
        1,
    );

    expect($result->disposition)->toBe(QuotaDispatchDisposition::DEFERRED)
        ->and($transport->requests())->toBe([]);
});

it('rejects an intent whose configured endpoint weight does not match the dispatched method', function (): void {
    $transport = new MockTransport([
        new TransportResponse(200, [], '{"candles":[],"meta":{"requested":0,"returned":0}}'),
    ]);
    $provider = new QuotaControlledProvider(
        $this->quota,
        new EquticksAdapter($transport, new LosslessJsonCodec()),
    );
    $intent = new QuotaAttemptIntent(
        QUOTA_TEST_ACCOUNT,
        'b3000000-0000-4000-8000-000000000019',
        'search',
        'synthetic-mismatched-operation',
        hash('sha256', 'synthetic mismatch'),
    );

    $outcome = $provider->candles($intent, 'IDX:TEST01', 'D', 1);

    expect($outcome->disposition)->toBe(QuotaDispatchDisposition::BLOCKED)
        ->and($outcome->reasonCode)->toBe('ENDPOINT_WEIGHT_OPERATION_MISMATCH')
        ->and($transport->requests())->toBe([]);
});

it('does not make protected reserve available to ordinary work and supports verified uncapped internal limits', function (): void {
    $this->quota->recordExternalConsumption(
        QUOTA_TEST_ACCOUNT,
        'b4000000-0000-4000-8000-000000000004',
        'synthetic-external-preserves-reserve',
        9,
    );
    $denied = $this->quota->admit(quotaIntent('b3000000-0000-4000-8000-000000000014'));
    $this->clock->advanceSeconds(12 * 60 * 60);

    $this->quota->configure(new QuotaConfiguration(
        QUOTA_TEST_ACCOUNT,
        'SYNTHETIC_FIXTURE',
        'synthetic-shared-account-a',
        'b2000000-0000-4000-8000-000000000014',
        'verified-uncapped-fixture',
        $this->clock->now(),
        'verified_uncapped',
        null,
        20,
        1,
        'verified_uncapped',
        null,
        20,
        1,
        new DateTimeImmutable('2037-03-01T00:00:00Z'),
        new DateTimeImmutable('2037-04-01T00:00:00Z'),
        'known',
        4,
        60,
        'sliding',
        ['search' => 1],
    ));
    $uncapped = $this->quota->admit(new QuotaAttemptIntent(
        QUOTA_TEST_ACCOUNT,
        'b3000000-0000-4000-8000-000000000015',
        'search',
        'synthetic-job-uncapped',
        hash('sha256', 'synthetic uncapped internal limit'),
    ));

    expect($denied->disposition)->toBe(QuotaAdmissionDisposition::DEFERRED)
        ->and($uncapped->disposition)->toBe(QuotaAdmissionDisposition::ADMITTED)
        ->and($uncapped->reasonCode)->toBe('RESERVED');
});

it('enforces a synthetic internal cap when provider capacity is explicitly represented as verified uncapped', function (): void {
    $this->quota->configure(new QuotaConfiguration(
        QUOTA_TEST_ACCOUNT,
        'SYNTHETIC_FIXTURE',
        'synthetic-shared-account-a',
        'b2000000-0000-4000-8000-000000000045',
        'uncapped-internal-cap-v2',
        $this->clock->now(),
        'verified_uncapped',
        null,
        2,
        0,
        'verified_uncapped',
        null,
        10,
        0,
        new DateTimeImmutable('2037-03-01T00:00:00Z'),
        new DateTimeImmutable('2037-04-01T00:00:00Z'),
        'known',
        10,
        60,
        'sliding',
        ['search' => 1],
    ));
    $admissions = [];
    for ($index = 1; $index <= 3; $index++) {
        $admissions[] = $this->quota->admit(new QuotaAttemptIntent(
            QUOTA_TEST_ACCOUNT,
            sprintf('b3000000-0000-4000-8000-%012d', 45 + $index),
            'search',
            'synthetic-uncapped-cap-' . $index,
            hash('sha256', 'synthetic uncapped internal request ' . $index),
        ));
    }

    expect($admissions[0]->disposition)->toBe(QuotaAdmissionDisposition::ADMITTED)
        ->and($admissions[1]->disposition)->toBe(QuotaAdmissionDisposition::ADMITTED)
        ->and($admissions[2]->disposition)->toBe(QuotaAdmissionDisposition::DEFERRED)
        ->and($admissions[2]->reasonCode)->toBe('WINDOW_EXHAUSTED');
});

it('rejects cross-account attempt-configuration and reservation-window references at the database boundary', function (): void {
    $secondAccount = 'b1000000-0000-4000-8000-000000000060';
    $secondConfiguration = 'b2000000-0000-4000-8000-000000000060';
    $firstIntent = quotaIntent('b3000000-0000-4000-8000-000000000061');
    $this->quota->admit($firstIntent);
    $this->quota->configure(quotaConfiguration(
        accountId: $secondAccount,
        accountScopeId: 'synthetic-cross-account-integrity',
        configurationId: $secondConfiguration,
        version: 'cross-account-integrity-v1',
    ));
    $secondIntent = new QuotaAttemptIntent(
        $secondAccount,
        'b3000000-0000-4000-8000-000000000060',
        'candles',
        'synthetic-cross-account-integrity',
        hash('sha256', 'synthetic cross account integrity'),
    );
    $this->quota->admit($secondIntent);
    $secondWindow = $this->connection->query(
        "SELECT window_id FROM quota_windows WHERE account_id = ? AND window_kind = 'daily'",
        [$secondAccount],
    )[0]['window_id'];

    expect(fn () => $this->database->transaction()->transaction(
        fn () => $this->connection->execute(
            'UPDATE quota_attempts SET configuration_id = ? WHERE attempt_id = ?',
            [$secondConfiguration, $firstIntent->attemptId],
        ),
    ))->toThrow(Throwable::class)
        ->and(fn () => $this->database->transaction()->transaction(
            fn () => $this->connection->execute(
                "INSERT INTO quota_reservations (account_id, attempt_id, window_id, amount, state, created_at, updated_at) VALUES (?, ?, ?, 1, 'reserved', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)",
                [QUOTA_TEST_ACCOUNT, $secondIntent->attemptId, $secondWindow],
            ),
        ))->toThrow(Throwable::class);
});

it('treats a duplicate attempt as the same reservation and rejects identity reuse with a different fingerprint', function (): void {
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000005');
    $first = $this->quota->admit($intent);
    $replay = $this->quota->admit($intent);
    $conflict = $this->quota->admit(new QuotaAttemptIntent(
        $intent->accountId,
        $intent->attemptId,
        $intent->operation,
        $intent->logicalJobId,
        hash('sha256', 'different synthetic request'),
    ));

    expect($first->disposition)->toBe(QuotaAdmissionDisposition::ADMITTED)
        ->and($replay->disposition)->toBe(QuotaAdmissionDisposition::ADMITTED)
        ->and($replay->reasonCode)->toBe('IDEMPOTENT_RESERVED')
        ->and($conflict->disposition)->toBe(QuotaAdmissionDisposition::BLOCKED)
        ->and($conflict->reasonCode)->toBe('ATTEMPT_ID_CONFLICT')
        ->and((int) $this->connection->query(
            'SELECT count(*) AS count FROM quota_reservations WHERE attempt_id = ?',
            [$intent->attemptId],
        )[0]['count'])->toBe(2);
});

it('blocks a second active attempt for the same logical job but permits a separately charged retry after resolution', function (): void {
    $first = new QuotaAttemptIntent(
        QUOTA_TEST_ACCOUNT,
        'b3000000-0000-4000-8000-000000000025',
        'candles',
        'synthetic-logical-job-replay',
        hash('sha256', 'synthetic logical job first attempt'),
    );
    $duplicate = new QuotaAttemptIntent(
        QUOTA_TEST_ACCOUNT,
        'b3000000-0000-4000-8000-000000000026',
        'candles',
        'synthetic-logical-job-replay',
        hash('sha256', 'synthetic logical job duplicate attempt'),
    );
    $firstAdmission = $this->quota->admit($first);
    $duplicateAdmission = $this->quota->admit($duplicate);
    $this->quota->authorizeDispatch($first->attemptId);
    $this->quota->reconcile(
        $first->attemptId,
        null,
        \App\ProviderGateway\Quota\QuotaHeaderParser::parse([]),
        \App\ProviderGateway\Exception\ProviderErrorKind::TIMEOUT,
        'provider_exception',
    );
    $candidateWindowIds = array_column($this->connection->query(
        "SELECT window_id FROM quota_reservations WHERE attempt_id = ? AND state = 'potential' ORDER BY window_id",
        [$first->attemptId],
    ), 'window_id');
    $evidenceReference = 'synthetic-fixture:12345678-1234-4123-8123-123456789025';
    quotaServiceWithResolutionEvidence($this, [$evidenceReference])->resolveUncertain(
        new QuotaResolutionEvidence(
            QUOTA_TEST_ACCOUNT,
            $first->attemptId,
            QuotaResolutionDisposition::PROVEN_NO_CHARGE,
            $candidateWindowIds,
            [],
            $evidenceReference,
            $this->clock->now(),
        ),
    );
    $retry = new QuotaAttemptIntent(
        QUOTA_TEST_ACCOUNT,
        'b3000000-0000-4000-8000-000000000027',
        'candles',
        'synthetic-logical-job-replay',
        hash('sha256', 'synthetic logical job authorized retry'),
    );
    $retryAdmission = $this->quota->admit($retry);

    expect($firstAdmission->disposition)->toBe(QuotaAdmissionDisposition::ADMITTED)
        ->and($duplicateAdmission->disposition)->toBe(QuotaAdmissionDisposition::BLOCKED)
        ->and($duplicateAdmission->reasonCode)->toBe('LOGICAL_JOB_ATTEMPT_ACTIVE')
        ->and($retryAdmission->disposition)->toBe(QuotaAdmissionDisposition::ADMITTED)
        ->and($retryAdmission->reservationCount)->toBe(3);
});

it('releases a pre-dispatch reservation only with evidence and fences later dispatch', function (): void {
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000022');
    $this->quota->admit($intent);
    $released = $this->quota->releaseUndispatched(
        $intent->attemptId,
        'synthetic-job-cancelled-before-authorization',
    );
    $authorization = $this->quota->authorizeDispatch($intent->attemptId);
    $attempt = $this->connection->query(
        'SELECT state, resolution_evidence_ref FROM quota_attempts WHERE attempt_id = ?',
        [$intent->attemptId],
    )[0];
    $reservations = $this->connection->query(
        'SELECT state FROM quota_reservations WHERE attempt_id = ?',
        [$intent->attemptId],
    );

    expect($released)->toBeTrue()
        ->and($authorization->dispatchToken)->toBeNull()
        ->and($attempt['state'])->toBe('released')
        ->and($attempt['resolution_evidence_ref'])->toBe('synthetic-job-cancelled-before-authorization')
        ->and(array_column($reservations, 'state'))->toBe(['released', 'released']);
});

it('rechecks shared account consumption immediately before dispatch', function (): void {
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000023');
    $this->quota->admit($intent);
    $this->quota->recordExternalConsumption(
        QUOTA_TEST_ACCOUNT,
        'b4000000-0000-4000-8000-000000000005',
        'synthetic-shared-consumption-after-reservation',
        8,
    );

    $authorization = $this->quota->authorizeDispatch($intent->attemptId);
    $attempt = $this->connection->query(
        'SELECT state FROM quota_attempts WHERE attempt_id = ?',
        [$intent->attemptId],
    )[0];

    expect($authorization->disposition)->toBe(QuotaAdmissionDisposition::DEFERRED)
        ->and($authorization->reasonCode)->toBe('WINDOW_EXHAUSTED_AT_DISPATCH')
        ->and($authorization->dispatchToken)->toBeNull()
        ->and($attempt['state'])->toBe('reserved');
});

it('uses a local sliding request window and expires rate events without deleting attempt history', function (): void {
    $this->quota->configure(quotaConfiguration(
        configurationId: 'b2000000-0000-4000-8000-000000000002',
        version: 'fixture-v2',
        rateLimit: 1,
        rateWindowSeconds: 60,
        weights: ['search' => 1],
    ));
    $first = new QuotaAttemptIntent(
        QUOTA_TEST_ACCOUNT,
        'b3000000-0000-4000-8000-000000000006',
        'search',
        'synthetic-rate-job-1',
        hash('sha256', 'synthetic rate request one'),
    );
    $second = new QuotaAttemptIntent(
        QUOTA_TEST_ACCOUNT,
        'b3000000-0000-4000-8000-000000000007',
        'search',
        'synthetic-rate-job-2',
        hash('sha256', 'synthetic rate request two'),
    );
    $this->quota->admit($first);
    $limited = $this->quota->admit($second);
    $this->clock->advanceSeconds(60);
    $afterWindow = $this->quota->admit(new QuotaAttemptIntent(
        QUOTA_TEST_ACCOUNT,
        'b3000000-0000-4000-8000-000000000012',
        'search',
        'synthetic-rate-job-3',
        hash('sha256', 'synthetic rate request three'),
    ));

    expect($limited->disposition)->toBe(QuotaAdmissionDisposition::DEFERRED)
        ->and($limited->reasonCode)->toBe('RATE_WINDOW_EXHAUSTED')
        ->and($afterWindow->disposition)->toBe(QuotaAdmissionDisposition::ADMITTED)
        ->and((int) $this->connection->query('SELECT count(*) AS count FROM quota_rate_events')[0]['count'])->toBe(2);
});

it('rebinds a reserved but undispatched attempt to the new UTC day before dispatch authorization', function (): void {
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000016');
    $this->clock->set(new DateTimeImmutable('2037-03-01T23:59:30Z'));
    $this->quota->admit($intent);
    $this->clock->advanceSeconds(60);

    $authorization = $this->quota->authorizeDispatch($intent->attemptId);
    $reservations = $this->connection->query(
        <<<'SQL'
SELECT r.state, w.window_kind, w.starts_at, w.reserved_units, w.potential_units
FROM quota_reservations r
JOIN quota_windows w ON w.window_id = r.window_id
WHERE r.attempt_id = ?
ORDER BY w.window_kind, w.starts_at
SQL,
        [$intent->attemptId],
    );
    $active = array_values(array_filter($reservations, static fn (array $row): bool => $row['state'] === 'potential'));

    expect($authorization->dispatchToken)->not->toBeNull()
        ->and($active)->toHaveCount(2)
        ->and(array_column($active, 'starts_at'))->toContain('2037-03-01 00:00:00+00', '2037-03-02 00:00:00+00');
});

it('retains a dispatched attempt as exposure in both daily windows when authorization crosses UTC midnight', function (): void {
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000028');
    $this->quota->configure(quotaConfiguration(
        configurationId: 'b2000000-0000-4000-8000-000000000028',
        version: 'daily-crossing-v1',
        dailyLimit: 2,
        dailyInternalLimit: 2,
        dailyReserve: 0,
        maximumDispatchDurationSeconds: 60,
    ));
    $this->clock->set(new DateTimeImmutable('2037-03-01T23:59:30Z'));
    $this->quota->admit($intent);
    $authorization = $this->quota->authorizeDispatch($intent->attemptId);

    expect($authorization->dispatchToken)->not->toBeNull();
    $daily = $this->connection->query(
        <<<'SQL'
SELECT w.starts_at, w.potential_units, r.state
FROM quota_reservations r JOIN quota_windows w ON w.window_id = r.window_id
WHERE r.attempt_id = ? AND w.window_kind = 'daily'
ORDER BY w.starts_at
SQL,
        [$intent->attemptId],
    );

    expect($daily)->toHaveCount(2)
        ->and($daily[0]['starts_at'])->toContain('2037-03-01')
        ->and($daily[1]['starts_at'])->toContain('2037-03-02');
    foreach ($daily as $row) {
        expect((int) $row['potential_units'])->toBe(2)
            ->and($row['state'])->toBe('potential');
    }

    $this->clock->advanceSeconds(60);
    $lateSuccess = $this->quota->reconcile(
        $intent->attemptId,
        200,
        \App\ProviderGateway\Quota\QuotaHeaderParser::parse(['X-Quota-Remaining' => '8']),
        null,
        'provider_response',
    );
    $after = $this->connection->query(
        'SELECT state FROM quota_attempts WHERE attempt_id = ?',
        [$intent->attemptId],
    )[0]['state'];
    $nextAttempt = new QuotaAttemptIntent(
        QUOTA_TEST_ACCOUNT,
        'b3000000-0000-4000-8000-000000000029',
        'candles',
        'synthetic-next-daily-attempt',
        hash('sha256', 'next daily attempt'),
    );
    $nextAdmission = $this->quota->admit($nextAttempt);

    expect($lateSuccess)->toBe(QuotaAdmissionDisposition::UNCERTAIN)
        ->and($after)->toBe('uncertain')
        ->and($nextAdmission->disposition)->toBe(QuotaAdmissionDisposition::DEFERRED)
        ->and($nextAdmission->reasonCode)->toBe('WINDOW_EXHAUSTED');
});

it('retains ambiguous transport exposure in every plausible daily window after a reset', function (): void {
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000030');
    $this->quota->configure(quotaConfiguration(
        configurationId: 'b2000000-0000-4000-8000-000000000030',
        version: 'daily-timeout-crossing-v1',
        maximumDispatchDurationSeconds: 60,
    ));
    $this->clock->set(new DateTimeImmutable('2037-03-01T23:59:30Z'));
    $this->quota->admit($intent);
    $this->quota->authorizeDispatch($intent->attemptId);
    $this->clock->advanceSeconds(60);
    $result = $this->quota->reconcile(
        $intent->attemptId,
        null,
        \App\ProviderGateway\Quota\QuotaHeaderParser::parse([]),
        \App\ProviderGateway\Exception\ProviderErrorKind::TIMEOUT,
        'provider_exception',
    );
    $exposure = $this->connection->query(
        <<<'SQL'
SELECT w.starts_at, w.potential_units, r.state
FROM quota_reservations r JOIN quota_windows w ON w.window_id = r.window_id
WHERE r.attempt_id = ? AND w.window_kind = 'daily'
ORDER BY w.starts_at
SQL,
        [$intent->attemptId],
    );

    expect($result)->toBe(QuotaAdmissionDisposition::UNCERTAIN)
        ->and($exposure)->toHaveCount(2);
    foreach ($exposure as $row) {
        expect((int) $row['potential_units'])->toBe(2)
            ->and($row['state'])->toBe('potential');
    }
});

it('reserves both explicit subscription periods for an attempt whose dispatch interval crosses their boundary', function (): void {
    $this->clock->set(new DateTimeImmutable('2037-03-31T23:59:30Z'));
    $firstPeriodEnd = new DateTimeImmutable('2037-04-01T00:00:00Z');
    $this->quota->configure(quotaConfiguration(
        configurationId: 'b2000000-0000-4000-8000-000000000031',
        version: 'period-transition-v1',
        periodStartsAt: new DateTimeImmutable('2037-03-01T00:00:00Z'),
        periodEndsAt: $firstPeriodEnd,
        maximumDispatchDurationSeconds: 60,
        additionalPeriodWindows: [
            new QuotaPeriodWindow(
                $firstPeriodEnd,
                new DateTimeImmutable('2037-05-01T00:00:00Z'),
                'known',
                20,
                20,
                2,
            ),
        ],
    ));
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000031');
    $admission = $this->quota->admit($intent);
    $authorization = $this->quota->authorizeDispatch($intent->attemptId);
    $periodExposure = $this->connection->query(
        <<<'SQL'
SELECT w.starts_at, w.potential_units, r.state
FROM quota_reservations r JOIN quota_windows w ON w.window_id = r.window_id
WHERE r.attempt_id = ? AND w.window_kind = 'period'
ORDER BY w.starts_at
SQL,
        [$intent->attemptId],
    );

    expect($admission->disposition)->toBe(QuotaAdmissionDisposition::ADMITTED)
        ->and($authorization->dispatchToken)->not->toBeNull()
        ->and($periodExposure)->toHaveCount(2);
    foreach ($periodExposure as $row) {
        expect((int) $row['potential_units'])->toBe(2)
            ->and($row['state'])->toBe('potential');
    }
});

it('retains exposure across overlapping daily and subscription boundaries and releases only with authorized window evidence', function (): void {
    $this->clock->set(new DateTimeImmutable('2037-03-31T23:59:30Z'));
    $periodBoundary = new DateTimeImmutable('2037-04-01T00:00:00Z');
    $this->quota->configure(quotaConfiguration(
        configurationId: 'b2000000-0000-4000-8000-000000000032',
        version: 'both-boundaries-v1',
        dailyLimit: 3,
        dailyInternalLimit: 3,
        dailyReserve: 0,
        periodStartsAt: new DateTimeImmutable('2037-03-01T00:00:00Z'),
        periodEndsAt: $periodBoundary,
        maximumDispatchDurationSeconds: 60,
        additionalPeriodWindows: [
            new QuotaPeriodWindow(
                $periodBoundary,
                new DateTimeImmutable('2037-05-01T00:00:00Z'),
                'known',
                20,
                20,
                0,
            ),
        ],
    ));
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000032');
    $this->quota->admit($intent);
    $this->quota->authorizeDispatch($intent->attemptId);
    $this->clock->advanceSeconds(60);
    $this->quota->reconcile(
        $intent->attemptId,
        200,
        \App\ProviderGateway\Quota\QuotaHeaderParser::parse([]),
        null,
        'provider_response',
    );
    $attempt = $this->connection->query(
        'SELECT state FROM quota_attempts WHERE attempt_id = ?',
        [$intent->attemptId],
    )[0]['state'];
    $candidates = $this->connection->query(
        "SELECT r.window_id, w.window_kind FROM quota_reservations r JOIN quota_windows w ON w.window_id = r.window_id WHERE r.attempt_id = ? AND r.state = 'potential' ORDER BY w.window_kind, w.starts_at",
        [$intent->attemptId],
    );
    $daily = array_values(array_filter($candidates, static fn (array $row): bool => $row['window_kind'] === 'daily'));
    $period = array_values(array_filter($candidates, static fn (array $row): bool => $row['window_kind'] === 'period'));
    expect($attempt)->toBe('uncertain')
        ->and($daily)->toHaveCount(2)
        ->and($period)->toHaveCount(2);

    $evidenceReference = 'synthetic-fixture:12345678-1234-4123-8123-123456789032';
    $evidence = new QuotaResolutionEvidence(
        QUOTA_TEST_ACCOUNT,
        $intent->attemptId,
        QuotaResolutionDisposition::CONFIRMED_CHARGE,
        array_column($candidates, 'window_id'),
        [$daily[1]['window_id'], $period[1]['window_id']],
        $evidenceReference,
        $this->clock->now(),
    );
    $authorizedService = quotaServiceWithResolutionEvidence($this, [$evidenceReference]);
    expect($authorizedService->resolveUncertain($evidence))->toBeTrue();

    $rows = $this->connection->query(
        'SELECT w.window_kind, w.starts_at, w.potential_units, w.consumed_units, r.state FROM quota_reservations r JOIN quota_windows w ON w.window_id = r.window_id WHERE r.attempt_id = ? ORDER BY w.window_kind, w.starts_at',
        [$intent->attemptId],
    );
    foreach ($rows as $row) {
        if (in_array($row['state'], ['confirmed'], true)) {
            expect((int) $row['potential_units'])->toBe(0)
                ->and((int) $row['consumed_units'])->toBe(2);
        } else {
            expect($row['state'])->toBe('released')
                ->and((int) $row['potential_units'])->toBe(0)
                ->and((int) $row['consumed_units'])->toBe(0);
        }
    }
});

it('records valid, absent, malformed, and zero quota observations without optimistic capacity restoration', function (): void {
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000008');
    $this->quota->admit($intent);
    $authorization = $this->quota->authorizeDispatch($intent->attemptId);
    expect($authorization->dispatchToken)->not->toBeNull();

    $adapter = new EquticksAdapter(
        new MockTransport([
            new TransportResponse(200, [
                'X-Quota-Remaining' => '0',
                'X-Quota-Period-Remaining' => '19',
            ], '{"candles":[],"meta":{"requested":0,"returned":0}}'),
        ]),
        new LosslessJsonCodec(),
    );
    $response = $adapter->candles('IDX:TEST01', 'D', 1);
    $this->quota->reconcile(
        $intent->attemptId,
        200,
        $response->metadata->quota,
        null,
        'provider_response',
    );
    $next = $this->quota->admit(quotaIntent('b3000000-0000-4000-8000-000000000009'));
    $observation = $this->connection->query(
        'SELECT daily_header_state, daily_remaining, period_remaining FROM quota_observations WHERE attempt_id = ?',
        [$intent->attemptId],
    )[0];

    expect($observation['daily_header_state'])->toBe('valid')
        ->and((int) $observation['daily_remaining'])->toBe(0)
        ->and((int) $observation['period_remaining'])->toBe(19)
        ->and($next->disposition)->toBe(QuotaAdmissionDisposition::DEFERRED)
        ->and($next->reasonCode)->toBe('WINDOW_EXHAUSTED');
});

it('keeps the most conservative provider remaining snapshot when responses arrive out of order', function (): void {
    $first = quotaIntent('b3000000-0000-4000-8000-000000000020');
    $second = quotaIntent('b3000000-0000-4000-8000-000000000021');
    foreach ([$first, $second] as $intent) {
        $this->quota->admit($intent);
        $this->quota->authorizeDispatch($intent->attemptId);
    }

    $this->quota->reconcile(
        $first->attemptId,
        200,
        \App\ProviderGateway\Quota\QuotaHeaderParser::parse([
            'X-Quota-Remaining' => '0',
            'X-Quota-Period-Remaining' => '18',
        ]),
        null,
        'provider_response',
    );
    $this->quota->reconcile(
        $second->attemptId,
        200,
        \App\ProviderGateway\Quota\QuotaHeaderParser::parse([
            'X-Quota-Remaining' => '8',
            'X-Quota-Period-Remaining' => '19',
        ]),
        null,
        'provider_response',
    );
    $floors = $this->connection->query(
        'SELECT window_kind, provider_remaining_floor FROM quota_windows WHERE account_id = ? ORDER BY window_kind',
        [QUOTA_TEST_ACCOUNT],
    );

    expect((int) $floors[0]['provider_remaining_floor'])->toBe(0)
        ->and((int) $floors[1]['provider_remaining_floor'])->toBe(18);
});

it('preserves other attempts reserved and potential counters while reconciling an out-of-order response', function (): void {
    $older = quotaIntent('b3000000-0000-4000-8000-000000000047');
    $newer = quotaIntent('b3000000-0000-4000-8000-000000000048');
    $this->quota->admit($older);
    $this->quota->authorizeDispatch($older->attemptId);
    $this->quota->admit($newer);
    $this->quota->authorizeDispatch($newer->attemptId);
    $before = $this->connection->query(
        "SELECT r.window_id, r.state, r.amount FROM quota_reservations r WHERE r.attempt_id = ? ORDER BY r.window_id",
        [$newer->attemptId],
    );

    $this->quota->reconcile(
        $older->attemptId,
        200,
        \App\ProviderGateway\Quota\QuotaHeaderParser::parse([
            'X-Quota-Remaining' => '0',
            'X-Quota-Period-Remaining' => '0',
        ]),
        null,
        'provider_response',
    );
    $after = $this->connection->query(
        "SELECT r.window_id, r.state, r.amount FROM quota_reservations r WHERE r.attempt_id = ? ORDER BY r.window_id",
        [$newer->attemptId],
    );
    foreach ($before as $index => $window) {
        expect($after[$index]['window_id'])->toBe($window['window_id'])
            ->and($after[$index]['state'])->toBe($window['state'])
            ->and($after[$index]['state'])->toBe('potential')
            ->and((int) $after[$index]['amount'])->toBe((int) $window['amount']);
    }
});

it('reconciles an authorized successful controlled dispatch once without double-counting charge', function (): void {
    $transport = new MockTransport([
        new TransportResponse(
            200,
            ['X-Quota-Remaining' => '8', 'X-Quota-Period-Remaining' => '18'],
            '{"candles":[{"time":1,"open":1,"high":2,"low":1,"close":2,"volume":0}],"meta":{"requested":1,"returned":1}}',
        ),
    ]);
    $provider = new QuotaControlledProvider(
        $this->quota,
        new EquticksAdapter($transport, new LosslessJsonCodec()),
    );
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000049');

    $outcome = $provider->candles($intent, 'IDX:TEST01', 'D', 1);
    $duplicateReconcile = $this->quota->reconcile(
        $intent->attemptId,
        $outcome->response->metadata->httpStatus,
        $outcome->response->metadata->quota,
        null,
        'provider_response',
    );
    $attempt = $this->connection->query(
        'SELECT state FROM quota_attempts WHERE attempt_id = ?',
        [$intent->attemptId],
    )[0];
    $totals = $this->connection->query(
        'SELECT sum(reserved_units) AS reserved, sum(potential_units) AS potential, sum(consumed_units) AS consumed FROM quota_windows WHERE account_id = ?',
        [QUOTA_TEST_ACCOUNT],
    )[0];
    $observations = $this->connection->query(
        'SELECT count(*) AS count FROM quota_observations WHERE attempt_id = ?',
        [$intent->attemptId],
    )[0];

    expect($outcome->disposition)->toBe(QuotaDispatchDisposition::DISPATCHED)
        ->and($duplicateReconcile)->toBe(QuotaAdmissionDisposition::ADMITTED)
        ->and($transport->requests())->toHaveCount(1)
        ->and($attempt['state'])->toBe('confirmed')
        ->and((int) $totals['reserved'])->toBe(0)
        ->and((int) $totals['potential'])->toBe(0)
        ->and((int) $totals['consumed'])->toBe(4)
        ->and((int) $observations['count'])->toBe(1);
});

it('returns uncertain and makes zero transport calls after a known admission rollback', function (): void {
    $faults = new QuotaFaultInjectingTransaction($this->database->transaction(), [1], []);
    $quota = new QuotaAdmissionService($this->connection, $faults, $this->clock);
    $transport = new MockTransport([
        new TransportResponse(200, [], '{"candles":[],"meta":{"requested":0,"returned":0}}'),
    ]);
    $provider = new QuotaControlledProvider(
        $quota,
        new EquticksAdapter($transport, new LosslessJsonCodec()),
    );

    $outcome = $provider->candles(
        quotaIntent('b3000000-0000-4000-8000-000000000051'),
        'IDX:TEST01',
        'D',
        1,
    );

    expect($outcome->disposition)->toBe(QuotaDispatchDisposition::UNCERTAIN)
        ->and($transport->requests())->toBe([])
        ->and((int) $this->connection->query(
            'SELECT count(*) AS count FROM quota_attempts WHERE attempt_id = ?',
            ['b3000000-0000-4000-8000-000000000051'],
        )[0]['count'])->toBe(0);
});

it('distinguishes a committed admission with lost acknowledgment and still makes zero transport calls', function (): void {
    $faults = new QuotaFaultInjectingTransaction($this->database->transaction(), [], [1]);
    $quota = new QuotaAdmissionService($this->connection, $faults, $this->clock);
    $transport = new MockTransport([
        new TransportResponse(200, [], '{"candles":[],"meta":{"requested":0,"returned":0}}'),
    ]);
    $provider = new QuotaControlledProvider(
        $quota,
        new EquticksAdapter($transport, new LosslessJsonCodec()),
    );

    $outcome = $provider->candles(
        quotaIntent('b3000000-0000-4000-8000-000000000052'),
        'IDX:TEST01',
        'D',
        1,
    );
    $attempt = $this->connection->query(
        'SELECT state FROM quota_attempts WHERE attempt_id = ?',
        ['b3000000-0000-4000-8000-000000000052'],
    )[0];

    expect($outcome->disposition)->toBe(QuotaDispatchDisposition::UNCERTAIN)
        ->and($transport->requests())->toBe([])
        ->and($attempt['state'])->toBe('reserved');
});

it('does not dispatch when the authorization commit succeeds but its acknowledgment is lost', function (): void {
    $faults = new QuotaFaultInjectingTransaction($this->database->transaction(), [], [2]);
    $quota = new QuotaAdmissionService($this->connection, $faults, $this->clock);
    $transport = new MockTransport([
        new TransportResponse(200, [], '{"candles":[],"meta":{"requested":0,"returned":0}}'),
    ]);
    $provider = new QuotaControlledProvider(
        $quota,
        new EquticksAdapter($transport, new LosslessJsonCodec()),
    );

    $outcome = $provider->candles(
        quotaIntent('b3000000-0000-4000-8000-000000000053'),
        'IDX:TEST01',
        'D',
        1,
    );
    $attempt = $this->connection->query(
        'SELECT state, dispatch_generation FROM quota_attempts WHERE attempt_id = ?',
        ['b3000000-0000-4000-8000-000000000053'],
    )[0];
    $potential = (int) $this->connection->query(
        "SELECT sum(potential_units) AS total FROM quota_windows WHERE window_id IN (SELECT window_id FROM quota_reservations WHERE attempt_id = ?)",
        ['b3000000-0000-4000-8000-000000000053'],
    )[0]['total'];

    expect($outcome->disposition)->toBe(QuotaDispatchDisposition::UNCERTAIN)
        ->and($transport->requests())->toBe([])
        ->and($attempt['state'])->toBe('dispatch_authorized')
        ->and((int) $attempt['dispatch_generation'])->toBe(1)
        ->and($potential)->toBe(4);
});

it('releases quota authorization when a work-claim fence rejects before provider I/O', function (): void {
    $transport = new MockTransport([
        new TransportResponse(200, [], '{"candles":[],"meta":{"requested":1,"returned":0}}'),
    ]);
    $provider = new QuotaControlledProvider(
        $this->quota,
        new EquticksAdapter($transport, new LosslessJsonCodec()),
    );
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000056');
    $guardCalled = false;

    $outcome = $provider->candles(
        $intent,
        'IDX:TEST01',
        'D',
        1,
        beforeProviderIo: function () use (&$guardCalled): bool {
            $guardCalled = true;

            return false;
        },
    );
    $attempt = $this->connection->query(
        'SELECT state, resolution_evidence_ref FROM quota_attempts WHERE attempt_id = ?',
        [$intent->attemptId],
    )[0];
    $potential = (int) $this->connection->query(
        'SELECT COALESCE(sum(potential_units), 0) AS total FROM quota_windows WHERE account_id = ?',
        [QUOTA_TEST_ACCOUNT],
    )[0]['total'];

    expect($guardCalled)->toBeTrue()
        ->and($outcome->disposition)->toBe(QuotaDispatchDisposition::BLOCKED)
        ->and($outcome->reasonCode)->toBe('WORK_CLAIM_FENCED_BEFORE_PROVIDER_IO')
        ->and($transport->requests())->toBe([])
        ->and($attempt['state'])->toBe('released')
        ->and($attempt['resolution_evidence_ref'])->toBe('work_claim_fenced_before_provider_io')
        ->and($potential)->toBe(0);
});

it('fails closed when accounting storage is unavailable before quota admission', function (): void {
    $unavailable = new QuotaFaultingConnection($this->connection);
    $quota = new QuotaAdmissionService($unavailable, $this->database->transaction(), $this->clock);
    $transport = new MockTransport([
        new TransportResponse(200, [], '{"candles":[],"meta":{"requested":0,"returned":0}}'),
    ]);
    $provider = new QuotaControlledProvider(
        $quota,
        new EquticksAdapter($transport, new LosslessJsonCodec()),
    );

    $outcome = $provider->candles(
        quotaIntent('b3000000-0000-4000-8000-000000000054'),
        'IDX:TEST01',
        'D',
        1,
    );

    expect($outcome->disposition)->toBe(QuotaDispatchDisposition::UNCERTAIN)
        ->and($transport->requests())->toBe([]);
});

it('prevents a repeated controlled call from reusing stale or already consumed dispatch authorization', function (): void {
    $transport = new MockTransport([
        new TransportResponse(200, [], '{"candles":[],"meta":{"requested":0,"returned":0}}'),
    ]);
    $provider = new QuotaControlledProvider(
        $this->quota,
        new EquticksAdapter($transport, new LosslessJsonCodec()),
    );
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000055');

    $first = $provider->candles($intent, 'IDX:TEST01', 'D', 1);
    $replay = $provider->candles($intent, 'IDX:TEST01', 'D', 1);

    expect($first->disposition)->toBe(QuotaDispatchDisposition::DISPATCHED)
        ->and($replay->disposition)->toBe(QuotaDispatchDisposition::UNCERTAIN)
        ->and($transport->requests())->toHaveCount(1);
});

it('retains potential charge after an ambiguous controlled mock transport failure', function (): void {
    $transport = new MockTransport([]);
    $provider = new QuotaControlledProvider(
        $this->quota,
        new EquticksAdapter($transport, new LosslessJsonCodec()),
    );
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000050');

    $outcome = $provider->candles($intent, 'IDX:TEST01', 'D', 1);
    $attempt = $this->connection->query(
        'SELECT state FROM quota_attempts WHERE attempt_id = ?',
        [$intent->attemptId],
    )[0];
    $totals = $this->connection->query(
        'SELECT sum(potential_units) AS potential FROM quota_windows WHERE account_id = ?',
        [QUOTA_TEST_ACCOUNT],
    )[0];

    expect($outcome->disposition)->toBe(QuotaDispatchDisposition::UNCERTAIN)
        ->and($transport->requests())->toHaveCount(1)
        ->and($attempt['state'])->toBe('uncertain')
        ->and((int) $totals['potential'])->toBe(4);
});

it('persists absent and malformed headers without treating either as uncapped or replenished capacity', function (): void {
    $absent = quotaIntent('b3000000-0000-4000-8000-000000000017');
    $malformed = quotaIntent('b3000000-0000-4000-8000-000000000018');
    foreach ([$absent, $malformed] as $intent) {
        $this->quota->admit($intent);
        $this->quota->authorizeDispatch($intent->attemptId);
    }

    $this->quota->reconcile(
        $absent->attemptId,
        null,
        \App\ProviderGateway\Quota\QuotaHeaderParser::parse([]),
        \App\ProviderGateway\Exception\ProviderErrorKind::TIMEOUT,
        'provider_exception',
    );
    $this->quota->reconcile(
        $malformed->attemptId,
        429,
        \App\ProviderGateway\Quota\QuotaHeaderParser::parse([
            'X-Quota-Remaining' => 'many',
            'X-Quota-Period-Remaining' => '-1',
            'Retry-After' => 'later',
        ]),
        \App\ProviderGateway\Exception\ProviderErrorKind::RATE_LIMITED,
        'provider_exception',
    );
    $rows = $this->connection->query(
        'SELECT daily_header_state, period_header_state, retry_after_state FROM quota_observations ORDER BY observed_at, observation_id',
    );
    usort($rows, static fn (array $left, array $right): int => strcmp(
        $left['daily_header_state'],
        $right['daily_header_state'],
    ));

    expect($rows)->toHaveCount(2)
        ->and($rows[0])->toBe([
            'daily_header_state' => 'absent',
            'period_header_state' => 'absent',
            'retry_after_state' => 'absent',
        ])
        ->and($rows[1])->toBe([
            'daily_header_state' => 'malformed',
            'period_header_state' => 'malformed',
            'retry_after_state' => 'malformed',
        ]);
    expect($this->connection->query(
        'SELECT status FROM quota_accounts WHERE account_id = ?',
        [QUOTA_TEST_ACCOUNT],
    )[0]['status'])->toBe('blocked');
});

it('retains potential consumption after a synthetic timeout and resolves it only with explicit evidence', function (): void {
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000010');
    $this->quota->admit($intent);
    $this->quota->authorizeDispatch($intent->attemptId);
    $this->quota->reconcile(
        $intent->attemptId,
        null,
        \App\ProviderGateway\Quota\QuotaHeaderParser::parse([]),
        \App\ProviderGateway\Exception\ProviderErrorKind::TIMEOUT,
        'provider_exception',
    );
    $before = $this->connection->query(
        'SELECT state FROM quota_attempts WHERE attempt_id = ?',
        [$intent->attemptId],
    )[0]['state'];
    $candidateWindowIds = array_column($this->connection->query(
        "SELECT window_id FROM quota_reservations WHERE attempt_id = ? AND state = 'potential' ORDER BY window_id",
        [$intent->attemptId],
    ), 'window_id');
    $evidenceReference = 'synthetic-fixture:12345678-1234-4123-8123-123456789010';
    quotaServiceWithResolutionEvidence($this, [$evidenceReference])->resolveUncertain(
        new QuotaResolutionEvidence(
            QUOTA_TEST_ACCOUNT,
            $intent->attemptId,
            QuotaResolutionDisposition::PROVEN_NO_CHARGE,
            $candidateWindowIds,
            [],
            $evidenceReference,
            $this->clock->now(),
        ),
    );
    $after = $this->connection->query(
        'SELECT state, resolution_evidence_ref FROM quota_attempts WHERE attempt_id = ?',
        [$intent->attemptId],
    )[0];
    $windows = $this->connection->query(
        'SELECT consumed_units, potential_units FROM quota_windows ORDER BY window_kind',
    );

    expect($before)->toBe('uncertain')
        ->and($after['state'])->toBe('released')
        ->and($after['resolution_evidence_ref'])->toBe($evidenceReference);
    foreach ($windows as $window) {
        expect((int) $window['potential_units'])->toBe(0)
            ->and((int) $window['consumed_units'])->toBe(0);
    }
});

it('rejects arbitrary, mismatched, stale, or unauthorized uncertain-charge resolution evidence', function (): void {
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000046');
    $this->quota->admit($intent);
    $this->quota->authorizeDispatch($intent->attemptId);
    $this->quota->reconcile(
        $intent->attemptId,
        null,
        \App\ProviderGateway\Quota\QuotaHeaderParser::parse([]),
        \App\ProviderGateway\Exception\ProviderErrorKind::TIMEOUT,
        'provider_exception',
    );
    $candidateWindowIds = array_column($this->connection->query(
        "SELECT window_id FROM quota_reservations WHERE attempt_id = ? AND state = 'potential' ORDER BY window_id",
        [$intent->attemptId],
    ), 'window_id');
    $evidenceReference = 'synthetic-fixture:12345678-1234-4123-8123-123456789046';
    $validShape = new QuotaResolutionEvidence(
        QUOTA_TEST_ACCOUNT,
        $intent->attemptId,
        QuotaResolutionDisposition::PROVEN_NO_CHARGE,
        $candidateWindowIds,
        [],
        $evidenceReference,
        $this->clock->now(),
    );
    $unauthorized = quotaServiceWithResolutionEvidence($this, [])->resolveUncertain($validShape);
    $mismatched = new QuotaResolutionEvidence(
        'b1000000-0000-4000-8000-000000000099',
        $intent->attemptId,
        QuotaResolutionDisposition::PROVEN_NO_CHARGE,
        $candidateWindowIds,
        [],
        'synthetic-fixture:12345678-1234-4123-8123-123456789047',
        $this->clock->now(),
    );
    $stale = new QuotaResolutionEvidence(
        QUOTA_TEST_ACCOUNT,
        $intent->attemptId,
        QuotaResolutionDisposition::PROVEN_NO_CHARGE,
        $candidateWindowIds,
        [],
        'synthetic-fixture:12345678-1234-4123-8123-123456789048',
        new DateTimeImmutable('2037-03-01T11:59:59Z'),
    );
    $authorized = quotaServiceWithResolutionEvidence(
        $this,
        [$mismatched->evidenceReference, $stale->evidenceReference],
    );
    $mismatchResult = $authorized->resolveUncertain($mismatched);
    $staleResult = $authorized->resolveUncertain($stale);

    expect(fn () => new QuotaResolutionEvidence(
        QUOTA_TEST_ACCOUNT,
        $intent->attemptId,
        QuotaResolutionDisposition::PROVEN_NO_CHARGE,
        $candidateWindowIds,
        [],
        'arbitrary nonempty reference',
        $this->clock->now(),
    ))->toThrow(InvalidArgumentException::class)
        ->and($unauthorized)->toBeFalse()
        ->and($mismatchResult)->toBeFalse()
        ->and($staleResult)->toBeFalse()
        ->and((int) $this->connection->query(
            "SELECT sum(potential_units) AS total FROM quota_windows WHERE window_id IN (SELECT window_id FROM quota_reservations WHERE attempt_id = ?)",
            [$intent->attemptId],
        )[0]['total'])->toBe(4);
});

it('keeps restored accounting storage blocked until exact independent synthetic recovery evidence reconciles ambiguity', function (): void {
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000047');
    $this->quota->admit($intent);
    $this->quota->authorizeDispatch($intent->attemptId);
    $this->quota->reconcile(
        $intent->attemptId,
        null,
        \App\ProviderGateway\Quota\QuotaHeaderParser::parse([]),
        \App\ProviderGateway\Exception\ProviderErrorKind::TIMEOUT,
        'provider_exception',
    );
    $candidateWindowIds = array_column($this->connection->query(
        "SELECT window_id FROM quota_reservations WHERE attempt_id = ? AND state = 'potential' ORDER BY window_id",
        [$intent->attemptId],
    ), 'window_id');
    $evidenceReference = 'synthetic-fixture:12345678-1234-4123-8123-123456789049';
    $evidence = new QuotaResolutionEvidence(
        QUOTA_TEST_ACCOUNT,
        $intent->attemptId,
        QuotaResolutionDisposition::PROVEN_NO_CHARGE,
        $candidateWindowIds,
        [],
        $evidenceReference,
        $this->clock->now(),
    );

    $storageOnlyResolution = $this->quota->resolveUncertain($evidence);
    $stillUncertain = $this->connection->query(
        'SELECT state FROM quota_attempts WHERE attempt_id = ?',
        [$intent->attemptId],
    )[0]['state'];
    $potentialBeforeAuthority = (int) $this->connection->query(
        'SELECT sum(potential_units) AS total FROM quota_windows WHERE window_id IN (SELECT window_id FROM quota_reservations WHERE attempt_id = ?)',
        [$intent->attemptId],
    )[0]['total'];
    $replayBeforeAuthority = $this->quota->authorizeDispatch($intent->attemptId);

    $authorized = quotaServiceWithResolutionEvidence($this, [$evidenceReference]);
    $independentResolution = $authorized->resolveUncertain($evidence);
    $resolvedAttempt = $this->connection->query(
        'SELECT state, resolution_evidence_ref FROM quota_attempts WHERE attempt_id = ?',
        [$intent->attemptId],
    )[0];

    expect($storageOnlyResolution)->toBeFalse()
        ->and($stillUncertain)->toBe('uncertain')
        ->and($potentialBeforeAuthority)->toBe(4)
        ->and($replayBeforeAuthority->dispatchToken)->toBeNull()
        ->and($independentResolution)->toBeTrue()
        ->and($resolvedAttempt['state'])->toBe('released')
        ->and($resolvedAttempt['resolution_evidence_ref'])->toBe($evidenceReference)
        ->and((int) $this->connection->query(
            'SELECT sum(potential_units) AS total FROM quota_windows WHERE window_id IN (SELECT window_id FROM quota_reservations WHERE attempt_id = ?)',
            [$intent->attemptId],
        )[0]['total'])->toBe(0);
});

it('fences dispatch authorization and reconciles a synthetic 429 without retrying', function (): void {
    $transport = new MockTransport([
        new TransportResponse(429, ['Retry-After' => '7'], 'synthetic rate limited'),
    ]);
    $provider = new QuotaControlledProvider(
        $this->quota,
        new EquticksAdapter($transport, new LosslessJsonCodec()),
    );
    $intent = quotaIntent('b3000000-0000-4000-8000-000000000011');
    $result = $provider->candles($intent, 'IDX:TEST01', 'D', 1);
    $duringCooldown = $this->quota->admit(quotaIntent('b3000000-0000-4000-8000-000000000024'));
    $replayAuthorization = $this->quota->authorizeDispatch($intent->attemptId);
    $attempt = $this->connection->query(
        'SELECT state, dispatch_generation, dispatch_token FROM quota_attempts WHERE attempt_id = ?',
        [$intent->attemptId],
    )[0];

    expect($result->disposition)->toBe(QuotaDispatchDisposition::DEFERRED)
        ->and($result->providerError)->toBe(\App\ProviderGateway\Exception\ProviderErrorKind::RATE_LIMITED)
        ->and($result->retryAfterSeconds)->toBe(7)
        ->and($duringCooldown->disposition)->toBe(QuotaAdmissionDisposition::DEFERRED)
        ->and($duringCooldown->reasonCode)->toBe('PROVIDER_RATE_LIMIT_COOLDOWN')
        ->and($duringCooldown->retryAt?->format('Y-m-d H:i:s'))->toBe('2037-03-01 12:00:07')
        ->and($transport->requests())->toHaveCount(1)
        ->and($attempt['state'])->toBe('uncertain')
        ->and((int) $attempt['dispatch_generation'])->toBe(1)
        ->and($replayAuthorization->dispatchToken)->toBeNull();
});

function quotaIntent(string $attemptId): QuotaAttemptIntent
{
    return new QuotaAttemptIntent(
        QUOTA_TEST_ACCOUNT,
        $attemptId,
        'candles',
        'synthetic-job-' . substr($attemptId, -4),
        hash('sha256', 'synthetic candle request ' . $attemptId),
    );
}

function quotaConfiguration(
    string $accountId = QUOTA_TEST_ACCOUNT,
    string $accountScopeId = 'synthetic-shared-account-a',
    string $configurationId = QUOTA_TEST_CONFIGURATION,
    string $version = 'fixture-v1',
    ?int $dailyLimit = 10,
    int $dailyInternalLimit = 10,
    int $dailyReserve = 1,
    ?int $periodLimit = 20,
    int $periodInternalLimit = 20,
    int $periodReserve = 2,
    int $rateLimit = 2,
    int $rateWindowSeconds = 60,
    array $weights = ['candles' => 2, 'quotes' => 1, 'search' => 1, 'symbol' => 1],
    string $dailyLimitState = 'known',
    string $periodLimitState = 'known',
    string $rateLimitState = 'known',
    ?DateTimeImmutable $periodStartsAt = null,
    ?DateTimeImmutable $periodEndsAt = null,
    int $maximumDispatchDurationSeconds = 0,
    array $additionalPeriodWindows = [],
): QuotaConfiguration {
    return new QuotaConfiguration(
        $accountId,
        'SYNTHETIC_FIXTURE',
        $accountScopeId,
        $configurationId,
        $version,
        new DateTimeImmutable('2037-03-01T12:00:00Z'),
        $dailyLimitState,
        $dailyLimit,
        $dailyInternalLimit,
        $dailyReserve,
        $periodLimitState,
        $periodLimit,
        $periodInternalLimit,
        $periodReserve,
        $periodStartsAt ?? new DateTimeImmutable('2037-03-01T00:00:00Z'),
        $periodEndsAt ?? new DateTimeImmutable('2037-04-01T00:00:00Z'),
        $rateLimitState,
        $rateLimit,
        $rateWindowSeconds,
        'sliding',
        $weights,
        'active',
        $maximumDispatchDurationSeconds,
        $additionalPeriodWindows,
    );
}

function quotaServiceWithResolutionEvidence(object $test, array $evidenceReferences): QuotaAdmissionService
{
    return new QuotaAdmissionService(
        $test->database->connection(),
        $test->database->transaction(),
        $test->clock,
        new SyntheticFixtureQuotaResolutionAuthorizer($evidenceReferences),
    );
}

final class QuotaFaultInjectingTransaction implements TransactionInterface
{
    private int $calls = 0;

    public function __construct(
        private readonly TransactionInterface $inner,
        private readonly array $failBeforeCalls,
        private readonly array $loseCommitAcknowledgmentCalls,
    ) {
    }

    public function beginTransaction(): void
    {
        $this->inner->beginTransaction();
    }

    public function commit(): void
    {
        $this->inner->commit();
    }

    public function rollback(): void
    {
        $this->inner->rollback();
    }

    public function inTransaction(): bool
    {
        return $this->inner->inTransaction();
    }

    public function transactionLevel(): int
    {
        return $this->inner->transactionLevel();
    }

    public function transaction(
        callable $callback,
        int $attempts = 1,
        int|\Closure|null $backoff = null,
    ): mixed {
        $this->calls++;
        if (in_array($this->calls, $this->failBeforeCalls, true)) {
            throw new RuntimeException('Synthetic known rollback before transaction start.');
        }
        $result = $this->inner->transaction($callback, $attempts, $backoff);
        if (in_array($this->calls, $this->loseCommitAcknowledgmentCalls, true)) {
            throw new RuntimeException('Synthetic commit completed but acknowledgment was lost.');
        }

        return $result;
    }

    public function afterCommit(callable $callback): void
    {
        $this->inner->afterCommit($callback);
    }

    public function afterRollback(callable $callback): void
    {
        $this->inner->afterRollback($callback);
    }
}

final class QuotaFaultingConnection implements ConnectionInterface
{
    public function __construct(private readonly ConnectionInterface $inner)
    {
    }

    public function connect(): void
    {
        $this->inner->connect();
    }

    public function disconnect(): void
    {
        $this->inner->disconnect();
    }

    public function isConnected(): bool
    {
        return $this->inner->isConnected();
    }

    public function query(string $sql, array $bindings = []): array
    {
        throw new RuntimeException('Synthetic quota accounting storage unavailable.');
    }

    public function execute(string $sql, array $bindings = []): int
    {
        throw new RuntimeException('Synthetic quota accounting storage unavailable.');
    }

    public function prepare(string $sql): StatementInterface
    {
        return $this->inner->prepare($sql);
    }

    public function lastInsertId(): int
    {
        return $this->inner->lastInsertId();
    }

    public function driverName(): string
    {
        return $this->inner->driverName();
    }

    public function supportsReturning(): bool
    {
        return $this->inner->supportsReturning();
    }

    public function quoteIdentifier(string $identifier): string
    {
        return $this->inner->quoteIdentifier($identifier);
    }
}
