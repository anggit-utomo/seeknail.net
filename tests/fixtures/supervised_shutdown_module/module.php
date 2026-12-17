<?php

declare(strict_types=1);

use App\Operations\BackgroundJobs\SyntheticCandleIngestionWorkHandler;
use App\Operations\BackgroundJobs\SyntheticIngestionWorkCatalogInterface;
use App\Operations\BackgroundJobs\WorkIntentHandlerInterface;
use App\ProviderGateway\QuotaManagement\QuotaClock;
use Marko\Core\Container\ContainerInterface;
use Psr\Clock\ClockInterface;
use Tests\SupervisedShutdown\FixedApplicationClock;
use Tests\SupervisedShutdown\FixedQuotaClock;
use Tests\SupervisedShutdown\BarrierWorkIntentHandler;
use Tests\SupervisedShutdown\SupervisedShutdownCatalog;

return [
    'require' => [
        'seeknail/market-data' => '*',
        'seeknail/operations' => '*',
        'seeknail/provider-gateway' => '*',
    ],
    'boot' => static function (ContainerInterface $container): void {
        if (getenv('M026_SUPERVISED_SHUTDOWN_FIXTURE') !== '1') {
            return;
        }

        $container->instance(ClockInterface::class, new FixedApplicationClock());
        $container->instance(QuotaClock::class, new FixedQuotaClock());
        $container->instance(
            SyntheticIngestionWorkCatalogInterface::class,
            new SupervisedShutdownCatalog(),
        );
        $container->instance(
            WorkIntentHandlerInterface::class,
            new BarrierWorkIntentHandler(
                $container->get(SyntheticCandleIngestionWorkHandler::class),
            ),
        );
    },
];
