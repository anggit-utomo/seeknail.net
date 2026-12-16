<?php

declare(strict_types=1);

use App\ProviderGateway\QuotaManagement\FrozenQuotaClock;
use App\ProviderGateway\QuotaManagement\QuotaAdmissionDisposition;
use App\ProviderGateway\QuotaManagement\QuotaAdmissionService;
use App\ProviderGateway\QuotaManagement\QuotaConfiguration;
use App\ProviderGateway\QuotaManagement\QuotaIdentifier;
use Marko\Testing\Database\TestDatabase;
use Marko\Testing\TestCase as MarkoTestCase;

uses(MarkoTestCase::class);

afterEach(function (): void {
    if (!isset($this->database, $this->quotaFixtureAccount)) {
        return;
    }
    $connection = $this->database->connection();
    $connection->execute(
        'DELETE FROM quota_rate_events WHERE account_id = ?',
        [$this->quotaFixtureAccount],
    );
    $connection->execute(
        'DELETE FROM quota_reservations WHERE attempt_id IN (SELECT attempt_id FROM quota_attempts WHERE account_id = ?)',
        [$this->quotaFixtureAccount],
    );
    $connection->execute(
        'DELETE FROM quota_observations WHERE account_id = ?',
        [$this->quotaFixtureAccount],
    );
    $connection->execute(
        'DELETE FROM quota_resolution_windows WHERE account_id = ?',
        [$this->quotaFixtureAccount],
    );
    $connection->execute(
        'DELETE FROM quota_resolution_evidence WHERE account_id = ?',
        [$this->quotaFixtureAccount],
    );
    $connection->execute('DELETE FROM quota_attempts WHERE account_id = ?', [$this->quotaFixtureAccount]);
    $connection->execute('DELETE FROM quota_windows WHERE account_id = ?', [$this->quotaFixtureAccount]);
    $connection->execute(
        'DELETE FROM quota_configuration_period_windows WHERE account_id = ?',
        [$this->quotaFixtureAccount],
    );
    $connection->execute(
        'DELETE FROM quota_endpoint_weights WHERE configuration_id IN (SELECT configuration_id FROM quota_configurations WHERE account_id = ?)',
        [$this->quotaFixtureAccount],
    );
    $connection->execute(
        'UPDATE quota_accounts SET active_configuration_id = NULL WHERE account_id = ?',
        [$this->quotaFixtureAccount],
    );
    $connection->execute('DELETE FROM quota_configurations WHERE account_id = ?', [$this->quotaFixtureAccount]);
    $connection->execute('DELETE FROM quota_accounts WHERE account_id = ?', [$this->quotaFixtureAccount]);
});

it('serializes two independent connections competing for the final ordinary quota unit', function (): void {
    $this->database = TestDatabase::boot(dirname(__DIR__));
    $connection = $this->database->connection();
    $suffix = bin2hex(random_bytes(8));
    $accountId = QuotaIdentifier::fromName('concurrent-account-' . $suffix);
    $this->quotaFixtureAccount = $accountId;
    $configurationId = QuotaIdentifier::fromName('concurrent-config-' . $suffix);
    $now = new DateTimeImmutable('2037-03-01T12:00:00Z');
    $service = new QuotaAdmissionService(
        $connection,
        $this->database->transaction(),
        new FrozenQuotaClock($now),
    );
    $service->configure(new QuotaConfiguration(
        $accountId,
        'SYNTHETIC_FIXTURE',
        'concurrent-shared-' . $suffix,
        $configurationId,
        'concurrent-v1',
        $now,
        'known',
        2,
        2,
        1,
        'known',
        20,
        20,
        0,
        new DateTimeImmutable('2037-03-01T00:00:00Z'),
        new DateTimeImmutable('2037-04-01T00:00:00Z'),
        'known',
        10,
        60,
        'sliding',
        ['search' => 1],
    ));

    $script = __DIR__ . '/fixtures/concurrent_quota_admission.php';
    $attempts = [
        QuotaIdentifier::fromName('concurrent-attempt-a-' . $suffix),
        QuotaIdentifier::fromName('concurrent-attempt-b-' . $suffix),
    ];
    $processes = [];
    foreach ($attempts as $attemptId) {
        $process = proc_open(
            [PHP_BINARY, $script, $accountId, $attemptId],
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            dirname(__DIR__),
            getenv(),
        );
        if (!is_resource($process)) {
            throw new RuntimeException('Could not start an independent quota admission connection.');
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
            throw new RuntimeException('Concurrent quota admission failed: ' . $stderr);
        }
    }
    sort($outcomes);

    $window = $connection->query(
        "SELECT reserved_units, potential_units, consumed_units FROM quota_windows WHERE account_id = ? AND window_kind = 'daily'",
        [$accountId],
    )[0];

    expect(array_map(static fn (string $result): string => explode(':', $result, 2)[0], $outcomes))
        ->toBe([
            QuotaAdmissionDisposition::ADMITTED->value,
            QuotaAdmissionDisposition::DEFERRED->value,
        ])
        ->and((int) $window['reserved_units'])->toBe(1)
        ->and((int) $window['potential_units'])->toBe(0)
        ->and((int) $window['consumed_units'])->toBe(0);
});
