<?php

declare(strict_types=1);

use App\MarketData\Persistence\CandleRepository;
use App\MarketData\Persistence\CandleRevision;
use App\MarketData\Persistence\StaleCandleHeadException;
use Marko\Core\Application;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

try {
    $application = Application::boot(dirname(__DIR__, 2));
    $repository = $application->container->get(CandleRepository::class);
    $revision = new CandleRevision(
        $argv[1],
        $argv[2],
        $argv[3],
        '10',
        '12',
        '9',
        $argv[4],
        '1',
        'IDR',
        'share',
        '2037-03-01T08:00:00Z',
        'completed',
        'valid',
        $argv[5],
        $argv[6],
    );
    $repository->saveRevisionAndAdvanceHead($revision, 1);
    fwrite(STDOUT, "SAVED\n");
} catch (StaleCandleHeadException) {
    fwrite(STDOUT, "STALE\n");
} catch (Throwable $exception) {
    fwrite(STDERR, $exception::class . ': ' . $exception->getMessage() . "\n");
    exit(1);
}
