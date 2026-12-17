<?php

declare(strict_types=1);

use App\Operations\BackgroundJobs\WorkIntentService;
use Marko\Core\Application;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

[$script, $workId, $ownerId, $now, $readyFile, $startFile] = $argv;

try {
    $application = Application::boot(dirname(__DIR__, 2));
    $service = new WorkIntentService(
        $application->container->get(Marko\Database\Connection\ConnectionInterface::class),
        $application->container->get(Marko\Database\Connection\TransactionInterface::class),
    );
    file_put_contents($readyFile, 'ready', LOCK_EX);
    while (!is_file($startFile)) {
        usleep(1000);
    }

    $claim = $service->claim(
        $workId,
        $ownerId,
        new DateTimeImmutable($now),
        expectedWorkGeneration: 1,
    );
    fwrite(STDOUT, $claim === null ? "BUSY\n" : "CLAIMED\n");
} catch (Throwable $exception) {
    fwrite(STDERR, $exception::class . ': ' . $exception->getMessage() . "\n");
    exit(1);
}
