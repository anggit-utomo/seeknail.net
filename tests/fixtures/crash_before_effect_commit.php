<?php

declare(strict_types=1);

use App\Operations\BackgroundJobs\WorkIntentService;
use Marko\Core\Application;
use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Connection\TransactionInterface;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

[$script, $workId, $now, $readyFile] = $argv;

try {
    $application = Application::boot(dirname(__DIR__, 2));
    $container = $application->container;
    $connection = $container->get(ConnectionInterface::class);
    $transaction = $container->get(TransactionInterface::class);
    $work = new WorkIntentService($connection, $transaction);
    $claim = $work->claim(
        $workId,
        '51000000-0000-4000-8000-000000000001',
        new DateTimeImmutable($now),
        expectedWorkGeneration: 1,
    );
    if ($claim === null) {
        throw new RuntimeException('Crash fixture could not claim the synthetic work intent.');
    }
    $attempt = $work->beginExternalAttempt($claim, new DateTimeImmutable($now));
    if ($attempt === null || !$work->markExternalAttemptDispatched($claim, $attempt, new DateTimeImmutable($now))) {
        throw new RuntimeException('Crash fixture could not persist its synthetic dispatch reservation.');
    }

    $transaction->beginTransaction();
    $connection->execute(
        "UPDATE work_intents SET outcome_code = 'UNCOMMITTED_CRASH_MARKER' WHERE work_id = ?",
        [$workId],
    );
    file_put_contents($readyFile, json_encode([
        'attempt_id' => $attempt->attemptId,
        'lease_token' => $claim->token,
        'lease_generation' => $claim->leaseGeneration,
    ], JSON_THROW_ON_ERROR), LOCK_EX);
    while (true) {
        usleep(1000);
    }
} catch (Throwable $exception) {
    fwrite(STDERR, $exception::class . ': ' . $exception->getMessage() . "\n");
    exit(1);
}
