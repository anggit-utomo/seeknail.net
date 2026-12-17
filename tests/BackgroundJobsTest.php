<?php

declare(strict_types=1);

use App\Operations\BackgroundJobs\RetryDisposition;
use App\Operations\BackgroundJobs\RetryFailure;
use App\Operations\BackgroundJobs\SyntheticRetryPolicy;
use App\Operations\BackgroundJobs\WorkIntentRequest;
use App\Operations\BackgroundJobs\WorkIntentService;
use App\Operations\BackgroundJobs\WorkIntentConsumer;
use App\Operations\BackgroundJobs\WorkIntentHandlerInterface;
use App\Operations\BackgroundJobs\WorkClaim;
use App\Operations\BackgroundJobs\WorkExecutionResult;
use Marko\Queue\QueueConfig;
use Marko\Queue\ProcessControlInterface;
use Marko\Queue\FailedJobHandlerInterface;
use Marko\Queue\JobRunnerInterface;
use Marko\Queue\RetryPolicy;
use Marko\Queue\WorkerStopReason;
use Psr\Clock\ClockInterface;
use App\MarketData\Ingestion\DurableIngestionState;
use App\Operations\BackgroundJobs\BackgroundJobsPolicy;
use App\Operations\BackgroundJobs\OutboxRelay;
use App\Operations\BackgroundJobs\ScheduleOccurrenceService;
use Marko\Testing\Fake\FakeClock;
use Marko\Testing\Fake\FakeQueue;
use Marko\Queue\QueueInterface;
use Marko\Queue\WorkerInterface;
use Marko\Queue\WorkerOptions;
use Marko\Testing\Database\RefreshDatabase;
use Marko\Testing\Database\TestDatabase;

beforeEach(function (): void {
    $this->database = TestDatabase::boot(dirname(__DIR__));
    $this->refresh = new RefreshDatabase($this->database);
    $this->refresh->begin();
    $this->connection = $this->database->connection();
    $this->transaction = $this->database->transaction();
    $this->work = new WorkIntentService($this->connection, $this->transaction);
});

afterEach(function (): void {
    $this->refresh->rollback();
});

it('bounds retryable provider attempts with deterministic exponential delays', function (): void {
    $policy = SyntheticRetryPolicy::developmentDefaults();
    $now = new DateTimeImmutable('2037-03-01T00:00:00Z');
    $deadline = $now->modify('+300 seconds');

    $first = $policy->decide(RetryFailure::TRANSIENT, 1, 0, $now, $deadline);
    $second = $policy->decide(RetryFailure::TRANSIENT, 2, 0, $now, $deadline);
    $third = $policy->decide(RetryFailure::TRANSIENT, 3, 0, $now, $deadline);

    expect($first->disposition)->toBe(RetryDisposition::DEFER)
        ->and($first->availableAt?->format('c'))->toBe('2037-03-01T00:00:05+00:00')
        ->and($second->availableAt?->format('c'))->toBe('2037-03-01T00:00:10+00:00')
        ->and($third->disposition)->toBe(RetryDisposition::FAILED);
});

it('never dispatches before a valid Retry-After or beyond the logical deadline', function (): void {
    $policy = SyntheticRetryPolicy::developmentDefaults();
    $now = new DateTimeImmutable('2037-03-01T00:00:00Z');

    $honored = $policy->decide(
        RetryFailure::RATE_LIMITED,
        1,
        0,
        $now,
        $now->modify('+300 seconds'),
        retryAfterSeconds: 17,
    );
    $invalid = $policy->decide(
        RetryFailure::RATE_LIMITED,
        1,
        0,
        $now,
        $now->modify('+300 seconds'),
        retryAfterSeconds: -1,
    );
    $pastDeadline = $policy->decide(
        RetryFailure::RATE_LIMITED,
        1,
        0,
        $now,
        $now->modify('+10 seconds'),
        retryAfterSeconds: 10,
    );

    expect($honored->availableAt?->getTimestamp())->toBe($now->getTimestamp() + 17)
        ->and($invalid->availableAt?->getTimestamp())->toBe($now->getTimestamp() + 5)
        ->and($pastDeadline->disposition)->toBe(RetryDisposition::FAILED);
});

it('does not retry permanent, ambiguous, or accounting-authority failures', function (): void {
    $policy = SyntheticRetryPolicy::developmentDefaults();
    $now = new DateTimeImmutable('2037-03-01T00:00:00Z');
    $deadline = $now->modify('+300 seconds');

    expect($policy->decide(RetryFailure::PERMANENT, 1, 0, $now, $deadline)->disposition)
        ->toBe(RetryDisposition::FAILED)
        ->and($policy->decide(RetryFailure::AMBIGUOUS_DISPATCH, 1, 0, $now, $deadline)->disposition)
        ->toBe(RetryDisposition::RECONCILE)
        ->and($policy->decide(RetryFailure::ACCOUNTING_UNAVAILABLE, 0, 0, $now, $deadline)->disposition)
        ->toBe(RetryDisposition::BLOCKED);
});

it('bounds quota deferrals by deadline without consuming a provider attempt', function (): void {
    $policy = SyntheticRetryPolicy::developmentDefaults();
    $now = new DateTimeImmutable('2037-03-01T00:00:00Z');

    $deferred = $policy->decide(
        RetryFailure::QUOTA_DEFERRED,
        externalAttemptsStarted: 0,
        priorDeferrals: 2,
        now: $now,
        deadline: $now->modify('+300 seconds'),
    );
    $expired = $policy->decide(
        RetryFailure::QUOTA_DEFERRED,
        externalAttemptsStarted: 0,
        priorDeferrals: 5,
        now: $now,
        deadline: $now->modify('+60 seconds'),
    );

    expect($deferred->disposition)->toBe(RetryDisposition::DEFER)
        ->and($deferred->consumesExternalAttempt)->toBeFalse()
        ->and($deferred->availableAt?->getTimestamp())->toBe($now->getTimestamp() + 20)
        ->and($expired->disposition)->toBe(RetryDisposition::FAILED);
});

it('creates one durable logical intent and its outbox row for duplicate enqueue', function (): void {
    $now = new DateTimeImmutable('2037-03-01T00:00:00Z');
    $request = new WorkIntentRequest(
        logicalKey: 'synthetic:collection:TEST01:2037-03-01',
        jobType: 'synthetic.collection',
        targetId: 'IDX:TEST01',
        generation: 1,
        schemaVersion: 1,
        availableAt: $now,
        deadlineAt: $now->modify('+300 seconds'),
        correlationId: 'fixture-background-job',
    );

    $first = $this->work->enqueue($request);
    $second = $this->work->enqueue($request);

    expect($first->created)->toBeTrue()
        ->and($second->created)->toBeFalse()
        ->and($second->workId)->toBe($first->workId)
        ->and($this->connection->query(
            'SELECT count(*) AS count FROM work_intents WHERE logical_key = ?',
            [$request->logicalKey],
        )[0]['count'])->toBe(1)
        ->and($this->connection->query(
            'SELECT count(*) AS count FROM outbox_records WHERE work_id = ?',
            [$first->workId],
        )[0]['count'])->toBe(1);
});

it('fences an expired worker after a replacement claim', function (): void {
    $now = new DateTimeImmutable('2037-03-01T00:00:00Z');
    $record = $this->work->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:fence:' . bin2hex(random_bytes(6)),
        jobType: 'synthetic.test',
        targetId: 'IDX:TEST01',
        generation: 4,
        schemaVersion: 1,
        availableAt: $now,
        deadlineAt: $now->modify('+300 seconds'),
    ));

    $old = $this->work->claim($record->workId, '10000000-0000-4000-8000-000000000001', $now, 60);
    $replacement = $this->work->claim(
        $record->workId,
        '10000000-0000-4000-8000-000000000002',
        $now->modify('+61 seconds'),
        60,
    );

    expect($old)->not->toBeNull()
        ->and($replacement)->not->toBeNull()
        ->and($replacement->leaseGeneration)->toBe($old->leaseGeneration + 1)
        ->and($this->work->complete($old, 'STALE_WORKER'))->toBeFalse()
        ->and($this->work->complete($replacement, 'SYNTHETIC_COMPLETE'))->toBeTrue();
});

it('renews the application lease in the consumer before invoking the handler', function (): void {
    $now = new DateTimeImmutable('2037-03-01T00:00:00Z');
    $record = $this->work->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:consumer-lease-renewal:' . bin2hex(random_bytes(6)),
        jobType: 'synthetic.lease_test',
        targetId: 'IDX:TEST01',
        generation: 1,
        schemaVersion: 1,
        availableAt: $now,
        deadlineAt: $now->modify('+300 seconds'),
    ));
    $clock = new class ($now) implements ClockInterface {
        private int $calls = 0;

        public function __construct(private DateTimeImmutable $base)
        {
        }

        public function now(): DateTimeImmutable
        {
            return $this->base->modify('+' . $this->calls++ . ' seconds');
        }
    };
    $handler = new class ($this->connection) implements WorkIntentHandlerInterface {
        public ?DateTimeImmutable $leaseObservedByHandler = null;

        public function __construct(private Marko\Database\Connection\ConnectionInterface $connection)
        {
        }

        public function handle(WorkClaim $claim, array $intent): WorkExecutionResult
        {
            $this->leaseObservedByHandler = new DateTimeImmutable($this->connection->query(
                'SELECT lease_until FROM work_intents WHERE work_id = ?',
                [$claim->workId],
            )[0]['lease_until']);

            return WorkExecutionResult::completed('LEASE_RENEWED_BEFORE_HANDLER');
        }
    };
    $consumer = new WorkIntentConsumer(
        $this->connection,
        $this->work,
        $handler,
        $clock,
        BackgroundJobsPolicy::developmentDefaults(),
        $this->database->application()->container->get(QueueConfig::class),
    );

    $consumer->consume($record->workId, 1);

    expect($handler->leaseObservedByHandler?->getTimestamp())->toBe($now->getTimestamp() + 61)
        ->and($this->connection->query(
            'SELECT state FROM work_intents WHERE work_id = ?',
            [$record->workId],
        )[0]['state'])->toBe('completed');
});

it('does not claim a work intent after its generation changes', function (): void {
    $now = new DateTimeImmutable('2037-03-01T00:00:00Z');
    $record = $this->work->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:generation-fence:' . bin2hex(random_bytes(6)),
        jobType: 'synthetic.test',
        targetId: 'IDX:TEST01',
        generation: 4,
        schemaVersion: 1,
        availableAt: $now,
        deadlineAt: $now->modify('+300 seconds'),
    ));
    $this->connection->execute(
        "UPDATE work_intents SET generation = 5 WHERE work_id = ?",
        [$record->workId],
    );

    expect($this->work->claim(
        $record->workId,
        '10000000-0000-4000-8000-000000000004',
        $now,
        expectedWorkGeneration: 4,
    ))->toBeNull();
});

it('allows only one independent PostgreSQL worker to win a concurrent intent claim', function (): void {
    $now = new DateTimeImmutable('2037-03-01T00:00:00Z');
    $record = $this->work->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:independent-claim-race:' . bin2hex(random_bytes(6)),
        jobType: 'synthetic.claim_race',
        targetId: 'IDX:TEST01',
        generation: 1,
        schemaVersion: 1,
        availableAt: $now,
        deadlineAt: $now->modify('+300 seconds'),
    ));
    $this->transaction->commit();

    $barrier = sys_get_temp_dir() . '/m026-claim-' . bin2hex(random_bytes(8));
    if (!mkdir($barrier, 0700)) {
        throw new RuntimeException('Could not create the independent-claim test barrier.');
    }
    $startFile = $barrier . '/go';
    $script = __DIR__ . '/fixtures/claim_work_intent.php';
    $children = [];
    try {
        foreach (['40000000-0000-4000-8000-000000000001', '40000000-0000-4000-8000-000000000002'] as $index => $ownerId) {
            $readyFile = $barrier . '/ready-' . $index;
            $process = proc_open(
                [
                    PHP_BINARY,
                    $script,
                    $record->workId,
                    $ownerId,
                    $now->format(DATE_ATOM),
                    $readyFile,
                    $startFile,
                ],
                [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
                $pipes,
                dirname(__DIR__),
                getenv(),
            );
            if (!is_resource($process)) {
                throw new RuntimeException('Could not start an independent synthetic worker.');
            }
            fclose($pipes[0]);
            $children[] = [$process, $pipes, $readyFile];
        }

        $deadline = microtime(true) + 10;
        while (
            (!is_file($children[0][2]) || !is_file($children[1][2]))
            && microtime(true) < $deadline
        ) {
            usleep(1000);
        }
        if (!is_file($children[0][2]) || !is_file($children[1][2])) {
            throw new RuntimeException('Independent workers did not reach the start barrier.');
        }
        file_put_contents($startFile, 'go', LOCK_EX);

        $outcomes = [];
        foreach ($children as [$process, $pipes]) {
            $outcomes[] = trim(stream_get_contents($pipes[1]));
            $stderr = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $exitCode = proc_close($process);
            if ($exitCode !== 0) {
                throw new RuntimeException('Independent claim worker failed: ' . $stderr);
            }
        }
        sort($outcomes);

        $claimedIntent = $this->connection->query(
            'SELECT state, lease_generation FROM work_intents WHERE work_id = ?',
            [$record->workId],
        )[0];
        expect($outcomes)->toBe(['BUSY', 'CLAIMED'])
            ->and($claimedIntent['state'])->toBe('running')
            ->and((int) $claimedIntent['lease_generation'])->toBe(1);
        $this->connection->execute(
            "UPDATE work_intents SET state = 'cancelled', lease_owner = NULL, lease_token = NULL, lease_until = NULL WHERE work_id = ?",
            [$record->workId],
        );
    } finally {
        foreach ($children as [$process, $pipes]) {
            if (is_resource($process)) {
                proc_terminate($process);
                foreach ([1, 2] as $pipeIndex) {
                    if (is_resource($pipes[$pipeIndex])) {
                        fclose($pipes[$pipeIndex]);
                    }
                }
                proc_close($process);
            }
        }
        foreach (glob($barrier . '/*') ?: [] as $path) {
            unlink($path);
        }
        rmdir($barrier);
    }
});

it('finalizes expired work but routes unresolved dispatched attempts to reconciliation', function (): void {
    $now = new DateTimeImmutable('2037-03-01T00:00:00Z');
    $safe = $this->work->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:expired-safe:' . bin2hex(random_bytes(6)),
        jobType: 'synthetic.test',
        targetId: 'IDX:TEST01',
        generation: 1,
        schemaVersion: 1,
        availableAt: $now,
        deadlineAt: $now->modify('+300 seconds'),
    ));
    $uncertain = $this->work->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:expired-ambiguous:' . bin2hex(random_bytes(6)),
        jobType: 'synthetic.test',
        targetId: 'IDX:TEST02',
        generation: 1,
        schemaVersion: 1,
        availableAt: $now,
        deadlineAt: $now->modify('+300 seconds'),
    ));
    $claim = $this->work->claim(
        $uncertain->workId,
        '10000000-0000-4000-8000-000000000005',
        $now,
    );
    $attempt = $this->work->beginExternalAttempt($claim, $now);
    expect($attempt)->not->toBeNull()
        ->and($this->work->markExternalAttemptDispatched($claim, $attempt, $now))->toBeTrue()
        ->and($this->work->reconcileExpired($now->modify('+301 seconds')))->toBe(2);

    $states = $this->connection->query(
        'SELECT work_id, state, outcome_code FROM work_intents WHERE work_id IN (?, ?) ORDER BY work_id',
        [$safe->workId, $uncertain->workId],
    );
    $stateById = [];
    foreach ($states as $state) {
        $stateById[$state['work_id']] = $state;
    }

    expect($stateById[$safe->workId]['state'])->toBe('failed')
        ->and($stateById[$safe->workId]['outcome_code'])->toBe('LOGICAL_DEADLINE_EXPIRED')
        ->and($stateById[$uncertain->workId]['state'])->toBe('reconcile')
        ->and($stateById[$uncertain->workId]['outcome_code'])
        ->toBe('DEADLINE_EXPIRED_REQUIRES_RECONCILIATION');
});

it('recovers an expired safe claim into durable redelivery without extending its deadline', function (): void {
    $now = new DateTimeImmutable('2037-03-01T00:00:00Z');
    $record = $this->work->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:expired-claim-safe:' . bin2hex(random_bytes(6)),
        jobType: 'synthetic.test',
        targetId: 'IDX:TEST01',
        generation: 1,
        schemaVersion: 1,
        availableAt: $now,
        deadlineAt: $now->modify('+300 seconds'),
    ));
    $oldClaim = $this->work->claim(
        $record->workId,
        '10000000-0000-4000-8000-000000000006',
        $now,
    );
    $recoveryAt = $now->modify('+61 seconds');

    expect($oldClaim)->not->toBeNull()
        ->and($this->work->reconcileExpired($recoveryAt))->toBe(1);
    $recovered = $this->connection->query(
        'SELECT state, outcome_code, available_at, deadline_at, lease_generation FROM work_intents WHERE work_id = ?',
        [$record->workId],
    )[0];
    $outbox = $this->connection->query(
        'SELECT event_type, state, available_at FROM outbox_records WHERE work_id = ? ORDER BY delivery_number DESC LIMIT 1',
        [$record->workId],
    )[0];
    $replacement = $this->work->claim(
        $record->workId,
        '10000000-0000-4000-8000-000000000007',
        $recoveryAt,
        expectedWorkGeneration: 1,
    );

    expect($recovered['state'])->toBe('pending')
        ->and($recovered['outcome_code'])->toBe('EXPIRED_CLAIM_RECOVERED_WITHOUT_PROVIDER_DISPATCH')
        ->and((new DateTimeImmutable($recovered['deadline_at']))->getTimestamp())
        ->toBe($now->getTimestamp() + 300)
        ->and($outbox['event_type'])->toBe('work.recover')
        ->and($outbox['state'])->toBe('pending')
        ->and($replacement)->not->toBeNull()
        ->and($replacement->leaseGeneration)->toBe($oldClaim->leaseGeneration + 1)
        ->and($this->work->complete($oldClaim, 'STALE_AFTER_RECOVERY'))->toBeFalse();
    expect($this->work->complete($replacement, 'RECOVERY_REPLACEMENT_CLEANUP'))->toBeTrue();
});

it('serializes independent expired-claim recovery workers without duplicate recovery outboxes', function (): void {
    $now = new DateTimeImmutable('2037-03-01T00:00:00Z');
    $record = $this->work->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:expired-claim-recovery-race:' . bin2hex(random_bytes(6)),
        jobType: 'synthetic.test',
        targetId: 'IDX:TEST01',
        generation: 1,
        schemaVersion: 1,
        availableAt: $now,
        deadlineAt: $now->modify('+300 seconds'),
    ));
    expect($this->work->claim(
        $record->workId,
        '10000000-0000-4000-8000-000000000008',
        $now,
    ))->not->toBeNull();
    $this->transaction->commit();
    $recoveryAt = $now->modify('+61 seconds');

    $barrier = sys_get_temp_dir() . '/m026-recovery-' . bin2hex(random_bytes(8));
    if (!mkdir($barrier, 0700)) {
        throw new RuntimeException('Could not create the independent-recovery test barrier.');
    }
    $startFile = $barrier . '/go';
    $script = __DIR__ . '/fixtures/recover_expired_claim.php';
    $children = [];
    try {
        foreach ([0, 1] as $index) {
            $readyFile = $barrier . '/ready-' . $index;
            $process = proc_open(
                [
                    PHP_BINARY,
                    $script,
                    $recoveryAt->format(DATE_ATOM),
                    $readyFile,
                    $startFile,
                ],
                [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
                $pipes,
                dirname(__DIR__),
                getenv(),
            );
            if (!is_resource($process)) {
                throw new RuntimeException('Could not start an independent recovery process.');
            }
            fclose($pipes[0]);
            $children[] = [$process, $pipes, $readyFile];
        }
        $deadline = microtime(true) + 10;
        while (
            (!is_file($children[0][2]) || !is_file($children[1][2]))
            && microtime(true) < $deadline
        ) {
            usleep(1000);
        }
        if (!is_file($children[0][2]) || !is_file($children[1][2])) {
            throw new RuntimeException('Independent recovery processes did not reach the start barrier.');
        }
        file_put_contents($startFile, 'go', LOCK_EX);

        $recoveredCounts = [];
        foreach ($children as [$process, $pipes]) {
            $recoveredCounts[] = (int) trim(stream_get_contents($pipes[1]));
            $stderr = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $exitCode = proc_close($process);
            if ($exitCode !== 0) {
                throw new RuntimeException('Independent recovery process failed: ' . $stderr);
            }
        }
        sort($recoveredCounts);
        $outboxes = $this->connection->query(
            "SELECT count(*) AS count FROM outbox_records WHERE work_id = ? AND event_type = 'work.recover'",
            [$record->workId],
        );

        expect($recoveredCounts)->toBe([0, 1])
            ->and((int) $outboxes[0]['count'])->toBe(1)
            ->and($this->connection->query(
                'SELECT state FROM work_intents WHERE work_id = ?',
                [$record->workId],
            )[0]['state'])->toBe('pending');
    } finally {
        foreach ($children as [$process, $pipes]) {
            if (is_resource($process)) {
                proc_terminate($process);
                foreach ([1, 2] as $pipeIndex) {
                    if (is_resource($pipes[$pipeIndex])) {
                        fclose($pipes[$pipeIndex]);
                    }
                }
                proc_close($process);
            }
        }
        foreach (glob($barrier . '/*') ?: [] as $path) {
            unlink($path);
        }
        rmdir($barrier);
    }
});

it('keeps the intent and outbox in the caller transaction until commit', function (): void {
    $now = new DateTimeImmutable('2037-03-01T00:00:00Z');
    $logicalKey = 'synthetic:rollback:' . bin2hex(random_bytes(6));

    $this->transaction->beginTransaction();
    $record = $this->work->enqueue(new WorkIntentRequest(
        logicalKey: $logicalKey,
        jobType: 'synthetic.test',
        targetId: 'IDX:TEST01',
        generation: 1,
        schemaVersion: 1,
        availableAt: $now,
        deadlineAt: $now->modify('+300 seconds'),
    ));
    $this->transaction->rollback();

    expect($record->created)->toBeTrue()
        ->and($this->connection->query('SELECT work_id FROM work_intents WHERE logical_key = ?', [$logicalKey]))
        ->toBe([])
        ->and($this->connection->query(
            'SELECT outbox_id FROM outbox_records WHERE work_id = ?',
            [$record->workId],
        ))->toBe([]);
});

it('does not consume provider budget for known quota denial but retains ambiguity', function (): void {
    $now = new DateTimeImmutable('2037-03-01T00:00:00Z');
    $record = $this->work->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:attempt:' . bin2hex(random_bytes(6)),
        jobType: 'synthetic.provider',
        targetId: 'IDX:TEST01',
        generation: 1,
        schemaVersion: 1,
        availableAt: $now,
        deadlineAt: $now->modify('+300 seconds'),
    ));
    $claim = $this->work->claim(
        $record->workId,
        '10000000-0000-4000-8000-000000000003',
        $now,
    );
    expect($claim)->not->toBeNull();

    $denied = $this->work->beginExternalAttempt($claim, $now);
    expect($denied)->not->toBeNull()
        ->and($this->work->releaseExternalAttempt(
            $claim,
            $denied,
            $now,
            'QUOTA_DENIED',
            $now->modify('+5 seconds'),
        ))->toBeTrue();

    $admitted = $this->work->beginExternalAttempt($claim, $now);
    expect($admitted?->attemptNumber)->toBe(1)
        ->and($this->work->markExternalAttemptDispatched($claim, $admitted, $now))->toBeTrue()
        ->and($this->work->finishExternalAttempt(
            $claim,
            $admitted,
            'ambiguous',
            'TRANSPORT_OUTCOME_UNKNOWN',
            $now->modify('+1 second'),
        ))->toBeTrue()
        ->and($this->connection->query(
            'SELECT external_attempts FROM work_intents WHERE work_id = ?',
            [$record->workId],
        )[0]['external_attempts'])->toBe(1)
        ->and($this->connection->query(
            "SELECT state FROM work_attempts WHERE attempt_id = ?",
            [$admitted->attemptId],
        )[0]['state'])->toBe('ambiguous')
        ->and($this->work->beginExternalAttempt($claim, $now->modify('+2 seconds')))->toBeNull();
});

it('stores only quarantine metadata and keeps unresolved observations out of the checkpoint', function (): void {
    $now = new DateTimeImmutable('2037-03-01T00:00:00Z');
    $work = $this->work->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:quarantine:' . bin2hex(random_bytes(6)),
        jobType: 'synthetic.ingestion',
        targetId: 'IDX:TEST01',
        generation: 1,
        schemaVersion: 1,
        availableAt: $now,
        deadlineAt: $now->modify('+300 seconds'),
    ));
    $state = new DurableIngestionState($this->connection, $this->transaction);

    $state->record(
        checkpointKey: 'synthetic:IDX:TEST01:D',
        workId: $work->workId,
        observations: [[
            'session_date' => '2037-02-28',
            'disposition' => 'quarantine',
            'revision_id' => null,
            'reason_codes' => ['SCHEMA_MISMATCH'],
            'affected_scope' => [
                'check_id' => 'DQ-02',
                'session_date' => '2037-02-28',
            ],
        ]],
        providerCode: 'SYNTHETIC_FIXTURE',
        endpoint: 'candles',
        runId: 'synthetic-run',
        mappingVersion: 'synthetic-map-v1',
        policyVersion: 'synthetic-policy-v1',
        actorRef: 'synthetic-test',
        discoveredAt: $now,
    );

    expect($this->connection->query(
        'SELECT high_water_session FROM ingestion_checkpoints WHERE checkpoint_key = ?',
        ['synthetic:IDX:TEST01:D'],
    )[0]['high_water_session'])->toBeNull()
        ->and($this->connection->query(
            'SELECT check_ids, reason_codes, affected_scope FROM quarantine_cases',
        ))->toHaveCount(1)
        ->and($this->connection->query(
            "SELECT column_name FROM information_schema.columns WHERE table_name = 'quarantine_cases' AND column_name ILIKE '%payload%'",
        ))->toBe([]);

    $quarantine = $this->connection->query(
        'SELECT quarantine_id FROM quarantine_cases',
    )[0];
    expect($state->resolveQuarantine(
        $quarantine['quarantine_id'],
        'caller-supplied-authority',
        'caller-supplied-evidence',
        'caller-supplied-actor',
        'caller-supplied-resolution',
        $now->modify('+1 minute'),
        'verified_valid',
        'synthetic-policy-v1',
    ))->toBeFalse()
        ->and($this->connection->query(
            'SELECT disposition FROM quarantine_cases WHERE quarantine_id = ?',
            [$quarantine['quarantine_id']],
        )[0]['disposition'])->toBe('open');
});

it('relays only durable outbox rows and records the native transport acknowledgment', function (): void {
    $now = new DateTimeImmutable('now');
    $record = $this->work->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:relay:' . bin2hex(random_bytes(6)),
        jobType: 'synthetic.test',
        targetId: 'IDX:TEST01',
        generation: 1,
        schemaVersion: 1,
        availableAt: $now,
        deadlineAt: $now->modify('+300 seconds'),
    ));
    $queue = new FakeQueue();
    $relay = new OutboxRelay(
        $this->connection,
        $this->transaction,
        $queue,
        new FakeClock($now),
        BackgroundJobsPolicy::developmentDefaults(),
    );

    expect($relay->relayDue())->toBe(1)
        ->and($queue->pushed)->toHaveCount(1)
        ->and($queue->pushed[0]['job']->workId)->toBe($record->workId)
        ->and($this->connection->query(
            'SELECT state, transport_job_id FROM outbox_records WHERE work_id = ?',
            [$record->workId],
        )[0]['state'])->toBe('delivered');
});

it('runs the durable job through Marko database queue and acknowledges after its outcome', function (): void {
    $now = new DateTimeImmutable('now');
    $record = $this->work->enqueue(new WorkIntentRequest(
        logicalKey: 'synthetic:marko-runtime:' . bin2hex(random_bytes(6)),
        jobType: 'synthetic.test',
        targetId: 'IDX:TEST01',
        generation: 1,
        schemaVersion: 1,
        availableAt: $now,
        deadlineAt: $now->modify('+300 seconds'),
    ));
    $container = $this->database->application()->container;
    $queue = $container->get(QueueInterface::class);
    $relay = new OutboxRelay(
        $this->connection,
        $this->transaction,
        $queue,
        new FakeClock($now),
        BackgroundJobsPolicy::developmentDefaults(),
    );
    $relay->relayDue();
    // The real worker must see committed producer state on its connection.
    $this->transaction->commit();

    $container->get(WorkerInterface::class)->work(
        queues: ['default'],
        once: true,
        sleep: 0,
        options: new WorkerOptions(timeout: 45, maxJobs: 1),
    );

    expect($this->connection->query(
        'SELECT state, outcome_code FROM work_intents WHERE work_id = ?',
        [$record->workId],
    )[0]['state'])->toBe('failed')
        ->and($queue->size('default'))->toBe(0);
});

it('gracefully stops claiming after the current native worker job completes', function (): void {
    $container = $this->database->application()->container;
    $processControl = new class implements ProcessControlInterface {
        private ?Closure $onTerminate = null;

        public function isSupported(): bool
        {
            return true;
        }

        public function listenForTermination(Closure $onTerminate): void
        {
            $this->onTerminate = $onTerminate;
        }

        public function stopListening(): void
        {
            $this->onTerminate = null;
        }

        public function startTimer(int $seconds, Closure $onTimeout): void
        {
        }

        public function cancelTimer(): void
        {
        }

        public function memoryUsage(): int
        {
            return 0;
        }

        public function terminate(int $status): void
        {
            throw new RuntimeException('Graceful signal test must not force process termination.');
        }

        public function sendTermination(): void
        {
            ($this->onTerminate ?? throw new RuntimeException('Worker did not register a termination handler.'))();
        }
    };
    $consumed = 0;
    $originalConsumer = $container->get(\App\Operations\BackgroundJobs\WorkIntentConsumerInterface::class);
    $container->instance(
        \App\Operations\BackgroundJobs\WorkIntentConsumerInterface::class,
        new class ($processControl, $consumed) implements \App\Operations\BackgroundJobs\WorkIntentConsumerInterface {
            public function __construct(private object $processControl, private int &$consumed)
            {
            }

            public function consume(string $workId, int $generation): void
            {
                $this->consumed++;
                $this->processControl->sendTermination();
            }
        },
    );
    $queue = new FakeQueue();
    $queue->push(new \App\Operations\BackgroundJobs\WorkIntentJob('50000000-0000-4000-8000-000000000001', 1), 'default');
    $queue->push(new \App\Operations\BackgroundJobs\WorkIntentJob('50000000-0000-4000-8000-000000000002', 1), 'default');
    $config = $container->get(QueueConfig::class);
    $worker = new Marko\Queue\Worker(
        $queue,
        $container->get(FailedJobHandlerInterface::class),
        $config,
        $container->get(JobRunnerInterface::class),
        $container->get(RetryPolicy::class),
        new FakeClock(new DateTimeImmutable('2037-03-01T00:00:00Z')),
        $container->get(Marko\Log\Contracts\LoggerInterface::class),
        $container->get(Marko\Core\RequestStateResetter::class),
        $processControl,
    );

    try {
        $reason = $worker->work(
            queues: ['default'],
            once: false,
            sleep: 0,
            options: new WorkerOptions(timeout: 45),
        );
    } finally {
        $container->instance(\App\Operations\BackgroundJobs\WorkIntentConsumerInterface::class, $originalConsumer);
    }

    expect($reason)->toBe(WorkerStopReason::Signal)
        ->and($consumed)->toBe(1)
        ->and($queue->size('default'))->toBe(1);
});

it('deduplicates repeated schedule ticks into one durable occurrence per target', function (): void {
    $now = new DateTimeImmutable('now');
    $occurrences = new ScheduleOccurrenceService(
        $this->connection,
        $this->transaction,
        $this->work,
        BackgroundJobsPolicy::developmentDefaults(),
    );
    $targets = [
        ['target_key' => 'synthetic:IDX:TEST01:D', 'job_type' => 'synthetic.collect', 'generation' => 1],
        ['target_key' => 'synthetic:IDX:TEST02:D', 'job_type' => 'synthetic.collect', 'generation' => 1],
    ];

    $first = $occurrences->materializeSyntheticCatchUp('synthetic-daily', 'v1', $now, $targets);
    $second = $occurrences->materializeSyntheticCatchUp('synthetic-daily', 'v1', $now, $targets);

    expect($first)->toBe(2)
        ->and($second)->toBe(0)
        ->and($this->connection->query(
            "SELECT count(*) AS count FROM schedule_claims WHERE schedule_key = 'synthetic-daily'",
        )[0]['count'])->toBe(2)
        ->and($this->connection->query(
            "SELECT count(*) AS count FROM work_intents WHERE job_type = 'synthetic.collect'",
        )[0]['count'])->toBe(2);
});

it('deduplicates a due occurrence claimed by independent scheduler processes', function (): void {
    $now = new DateTimeImmutable('2037-03-01T00:00:00Z');
    $scheduleKey = 'synthetic-independent-scheduler-' . bin2hex(random_bytes(6));
    $this->transaction->commit();

    $barrier = sys_get_temp_dir() . '/m026-schedule-' . bin2hex(random_bytes(8));
    if (!mkdir($barrier, 0700)) {
        throw new RuntimeException('Could not create the independent-scheduler test barrier.');
    }
    $startFile = $barrier . '/go';
    $script = __DIR__ . '/fixtures/materialize_synthetic_schedule.php';
    $children = [];
    try {
        foreach ([0, 1] as $index) {
            $readyFile = $barrier . '/ready-' . $index;
            $process = proc_open(
                [
                    PHP_BINARY,
                    $script,
                    $scheduleKey,
                    'synthetic-v1',
                    $now->format(DATE_ATOM),
                    $readyFile,
                    $startFile,
                ],
                [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
                $pipes,
                dirname(__DIR__),
                getenv(),
            );
            if (!is_resource($process)) {
                throw new RuntimeException('Could not start an independent synthetic scheduler.');
            }
            fclose($pipes[0]);
            $children[] = [$process, $pipes, $readyFile];
        }
        $deadline = microtime(true) + 10;
        while (
            (!is_file($children[0][2]) || !is_file($children[1][2]))
            && microtime(true) < $deadline
        ) {
            usleep(1000);
        }
        if (!is_file($children[0][2]) || !is_file($children[1][2])) {
            throw new RuntimeException('Independent schedulers did not reach the start barrier.');
        }
        file_put_contents($startFile, 'go', LOCK_EX);

        $materialized = [];
        foreach ($children as [$process, $pipes]) {
            $materialized[] = (int) trim(stream_get_contents($pipes[1]));
            $stderr = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $exitCode = proc_close($process);
            if ($exitCode !== 0) {
                throw new RuntimeException('Independent scheduler failed: ' . $stderr);
            }
        }
        sort($materialized);
        $claims = $this->connection->query(
            'SELECT count(*) AS count FROM schedule_claims WHERE schedule_key = ? AND schedule_version = ?',
            [$scheduleKey, 'synthetic-v1'],
        );
        $intents = $this->connection->query(
            "SELECT count(*) AS count FROM work_intents w JOIN schedule_claims s ON s.work_id = w.work_id WHERE w.job_type = 'synthetic.scheduler_race' AND s.schedule_key = ?",
            [$scheduleKey],
        );

        expect($materialized)->toBe([0, 1])
            ->and((int) $claims[0]['count'])->toBe(1)
            ->and((int) $intents[0]['count'])->toBe(1);
    } finally {
        foreach ($children as [$process, $pipes]) {
            if (is_resource($process)) {
                proc_terminate($process);
                foreach ([1, 2] as $pipeIndex) {
                    if (is_resource($pipes[$pipeIndex])) {
                        fclose($pipes[$pipeIndex]);
                    }
                }
                proc_close($process);
            }
        }
        foreach (glob($barrier . '/*') ?: [] as $path) {
            unlink($path);
        }
        rmdir($barrier);
    }
});

it('caps schedule catch-up to its configured bound', function (): void {
    $now = new DateTimeImmutable('now');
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
        scheduleCatchUpBatchSize: 4,
        providerMaximumAttempts: 3,
        providerInitialRetryDelaySeconds: 5,
        providerRetryMultiplier: 2,
        providerMaximumRetryDelaySeconds: 60,
        providerTimeoutSeconds: 15,
        logicalDeadlineSeconds: 300,
    );
    $occurrences = new ScheduleOccurrenceService(
        $this->connection,
        $this->transaction,
        $this->work,
        $policy,
    );
    $latestMissedMinute = (new DateTimeImmutable('@' . (intdiv($now->getTimestamp(), 60) * 60)))
        ->modify('-30 minutes')
        ->format('Y-m-d H:i:sP');
    $this->connection->execute(
        <<<'SQL'
INSERT INTO schedule_claims (
    occurrence_id, schedule_key, schedule_version, due_at, target_key,
    target_generation, state
) VALUES ('10000000-0000-4000-8000-000000000004', 'synthetic-catch-up', 'v1', ?, 'seed', 1, 'claimed')
SQL,
        [$latestMissedMinute],
    );

    $count = $occurrences->materializeSyntheticCatchUp(
        'synthetic-catch-up',
        'v1',
        $now,
        [['target_key' => 'synthetic:IDX:TEST03:D', 'job_type' => 'synthetic.collect', 'generation' => 1]],
    );

    expect($count)->toBe(4)
        ->and($this->connection->query(
            "SELECT count(*) AS count FROM schedule_claims WHERE schedule_key = 'synthetic-catch-up' AND state = 'materialized'",
        )[0]['count'])->toBe(4);
});
