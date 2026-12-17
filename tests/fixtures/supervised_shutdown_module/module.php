<?php

declare(strict_types=1);

use App\Operations\BackgroundJobs\SyntheticCandleIngestionWorkHandler;
use App\Operations\BackgroundJobs\SyntheticIngestionWorkCatalogInterface;
use App\Operations\BackgroundJobs\SyntheticScheduleTargetProviderInterface;
use App\Operations\BackgroundJobs\WorkIntentHandlerInterface;
use App\ProviderGateway\QuotaManagement\QuotaClock;
use Marko\Core\Container\ContainerInterface;
use Psr\Clock\ClockInterface;
use Tests\SupervisedShutdown\FixedApplicationClock;
use Tests\SupervisedShutdown\FixedQuotaClock;
use Tests\SupervisedShutdown\BarrierWorkIntentHandler;
use Tests\SupervisedShutdown\SupervisedShutdownScheduleTargets;
use Tests\SupervisedShutdown\SupervisedShutdownCatalog;

return [
    'require' => [
        'seeknail/market-data' => '*',
        'seeknail/operations' => '*',
        'seeknail/provider-gateway' => '*',
    ],
    'boot' => static function (ContainerInterface $container): void {
        $supervisedShutdownFixture = getenv('M026_SUPERVISED_SHUTDOWN_FIXTURE') === '1';
        $m027IntegrationFixture = getenv('M027_INTEGRATION_FIXTURE') === '1';
        if (!$supervisedShutdownFixture && !$m027IntegrationFixture) {
            return;
        }

        $container->instance(ClockInterface::class, new FixedApplicationClock());
        $container->instance(QuotaClock::class, new FixedQuotaClock());
        $container->instance(
            SyntheticIngestionWorkCatalogInterface::class,
            new SupervisedShutdownCatalog(),
        );
        if ($m027IntegrationFixture) {
            $container->instance(
                SyntheticScheduleTargetProviderInterface::class,
                new SupervisedShutdownScheduleTargets(),
            );
        }
        if (!$supervisedShutdownFixture) {
            return;
        }

        $container->instance(
            WorkIntentHandlerInterface::class,
            new BarrierWorkIntentHandler(
                $container->get(SyntheticCandleIngestionWorkHandler::class),
            ),
        );
    },
];
