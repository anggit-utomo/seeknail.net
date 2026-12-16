<?php

declare(strict_types=1);

use App\ProviderGateway\QuotaManagement\FrozenQuotaClock;
use App\ProviderGateway\QuotaManagement\QuotaAdmissionService;
use App\ProviderGateway\QuotaManagement\QuotaAttemptIntent;
use Marko\Core\Application;
use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Connection\TransactionInterface;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

try {
    $application = Application::boot(dirname(__DIR__, 2));
    $container = $application->container;
    $clock = new FrozenQuotaClock(new DateTimeImmutable('2037-03-01T12:00:00Z'));
    $service = new QuotaAdmissionService(
        $container->get(ConnectionInterface::class),
        $container->get(TransactionInterface::class),
        $clock,
    );
    $intent = new QuotaAttemptIntent(
        $argv[1],
        $argv[2],
        'search',
        'synthetic-concurrent-quota-job-' . $argv[2],
        hash('sha256', 'synthetic concurrent attempt ' . $argv[2]),
    );
    $result = $service->admit($intent);
    fwrite(STDOUT, $result->disposition->value . ':' . $result->reasonCode . "\n");
} catch (Throwable $exception) {
    fwrite(STDERR, $exception::class . ': ' . $exception->getMessage() . "\n");
    exit(1);
}
