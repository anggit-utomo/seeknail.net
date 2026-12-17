<?php

declare(strict_types=1);

use App\Operations\BackgroundJobs\WorkIntentConsumerInterface;
use App\Operations\BackgroundJobs\WorkIntentService;
use Marko\Core\Application;
use Marko\Queue\WorkerInterface;
use Marko\Queue\WorkerOptions;
use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Connection\TransactionInterface;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

[$script, $workId, $queueName, $now, $readyFile] = $argv;

try {
    $application = Application::boot(dirname(__DIR__, 2));
    $container = $application->container;
    file_put_contents($readyFile . '.boot', 'booted', LOCK_EX);
    $connection = $container->get(ConnectionInterface::class);
    $work = new WorkIntentService(
        $connection,
        $container->get(TransactionInterface::class),
    );
    $container->instance(
        WorkIntentConsumerInterface::class,
        new class ($work, $now, $readyFile) implements WorkIntentConsumerInterface {
            public function __construct(
                private WorkIntentService $work,
                private string $now,
                private string $readyFile,
            ) {
            }

            public function consume(string $workId, int $generation): void
            {
                $instant = new DateTimeImmutable($this->now);
                file_put_contents($this->readyFile . '.entered', 'entered', LOCK_EX);
                $claim = $this->work->claim(
                    $workId,
                    '52000000-0000-4000-8000-000000000001',
                    $instant,
                    expectedWorkGeneration: $generation,
                );
                if ($claim === null || !$this->work->complete($claim, 'COMMITTED_BEFORE_NATIVE_ACK')) {
                    throw new RuntimeException('Crash fixture could not commit its durable synthetic outcome.');
                }

                // The parent SIGKILLs this actual worker process after observing
                // the durable marker and before Worker::process() can acknowledge.
                file_put_contents($this->readyFile, 'committed', LOCK_EX);
                while (true) {
                    usleep(1000);
                }
            }
        },
    );

    $reason = $container->get(WorkerInterface::class)->work(
        queues: [$queueName],
        once: false,
        sleep: 0,
        options: new WorkerOptions(timeout: 45, maxJobs: 1),
    );
    fwrite(STDERR, 'Worker returned: ' . $reason->name . "\n");
} catch (Throwable $exception) {
    fwrite(STDERR, $exception::class . ': ' . $exception->getMessage() . "\n");
    exit(1);
}
