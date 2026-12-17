<?php

declare(strict_types=1);

use App\Operations\BackgroundJobs\BackgroundJobsPolicy;
use App\Operations\BackgroundJobs\ScheduleOccurrenceService;
use App\Operations\BackgroundJobs\WorkIntentService;
use Marko\Core\Application;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

[$script, $scheduleKey, $scheduleVersion, $now, $readyFile, $startFile] = $argv;

try {
    $application = Application::boot(dirname(__DIR__, 2));
    $container = $application->container;
    $connection = $container->get(Marko\Database\Connection\ConnectionInterface::class);
    $transaction = $container->get(Marko\Database\Connection\TransactionInterface::class);
    $policy = BackgroundJobsPolicy::developmentDefaults();
    $service = new ScheduleOccurrenceService(
        $connection,
        $transaction,
        new WorkIntentService($connection, $transaction, $policy),
        $policy,
    );
    file_put_contents($readyFile, 'ready', LOCK_EX);
    while (!is_file($startFile)) {
        usleep(1000);
    }

    $count = $service->materializeSyntheticCatchUp(
        $scheduleKey,
        $scheduleVersion,
        new DateTimeImmutable($now),
        [[
            'target_key' => 'IDX:TEST02',
            'job_type' => 'synthetic.scheduler_race',
            'generation' => 1,
        ]],
    );
    fwrite(STDOUT, $count . "\n");
} catch (Throwable $exception) {
    fwrite(STDERR, $exception::class . ': ' . $exception->getMessage() . "\n");
    exit(1);
}
