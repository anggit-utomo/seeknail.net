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
use App\ProviderGateway\Transport\MockTransport;
use App\ProviderGateway\Transport\TransportResponse;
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
    $this->quota->resolveUncertain(
        $first->attemptId,
        false,
        'synthetic-authoritative-no-charge-resolution',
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
    $this->quota->resolveUncertain(
        $intent->attemptId,
        false,
        'synthetic-evidence-proves-no-charge',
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
        ->and($after['resolution_evidence_ref'])->toBe('synthetic-evidence-proves-no-charge');
    foreach ($windows as $window) {
        expect((int) $window['potential_units'])->toBe(0)
            ->and((int) $window['consumed_units'])->toBe(0);
    }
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
    string $configurationId = QUOTA_TEST_CONFIGURATION,
    string $version = 'fixture-v1',
    int $dailyLimit = 10,
    int $dailyInternalLimit = 10,
    int $dailyReserve = 1,
    int $periodLimit = 20,
    int $periodInternalLimit = 20,
    int $periodReserve = 2,
    int $rateLimit = 2,
    int $rateWindowSeconds = 60,
    array $weights = ['candles' => 2, 'quotes' => 1, 'search' => 1, 'symbol' => 1],
): QuotaConfiguration {
    return new QuotaConfiguration(
        QUOTA_TEST_ACCOUNT,
        'SYNTHETIC_FIXTURE',
        'synthetic-shared-account-a',
        $configurationId,
        $version,
        new DateTimeImmutable('2037-03-01T12:00:00Z'),
        'known',
        $dailyLimit,
        $dailyInternalLimit,
        $dailyReserve,
        'known',
        $periodLimit,
        $periodInternalLimit,
        $periodReserve,
        new DateTimeImmutable('2037-03-01T00:00:00Z'),
        new DateTimeImmutable('2037-04-01T00:00:00Z'),
        'known',
        $rateLimit,
        $rateWindowSeconds,
        'sliding',
        $weights,
    );
}
