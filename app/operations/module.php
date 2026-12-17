<?php

declare(strict_types=1);

use App\Operations\BackgroundJobs\EmptySyntheticScheduleTargetProvider;
use App\Operations\BackgroundJobs\EmptySyntheticIngestionWorkCatalog;
use App\Operations\BackgroundJobs\BackgroundJobsPolicy;
use App\Operations\BackgroundJobs\OutboxRelay;
use App\Operations\BackgroundJobs\ScheduleOccurrenceService;
use App\Operations\BackgroundJobs\SyntheticScheduleTargetProviderInterface;
use App\Operations\BackgroundJobs\WorkIntentConsumer;
use App\Operations\BackgroundJobs\WorkIntentConsumerInterface;
use App\Operations\BackgroundJobs\WorkIntentHandlerInterface;
use App\Operations\BackgroundJobs\WorkIntentService;
use App\Operations\BackgroundJobs\SyntheticCandleIngestionWorkHandler;
use App\Operations\BackgroundJobs\SyntheticIngestionWorkCatalogInterface;
use App\Operations\BackgroundJobs\SyntheticRetryPolicy;
use Marko\Config\ConfigRepositoryInterface;
use Marko\Core\Container\ContainerInterface;
use Marko\Scheduler\Schedule;

return [
    'bindings' => [
        BackgroundJobsPolicy::class => static fn (ContainerInterface $container): BackgroundJobsPolicy =>
            BackgroundJobsPolicy::fromConfig($container->get(ConfigRepositoryInterface::class)),
        OutboxRelay::class => OutboxRelay::class,
        ScheduleOccurrenceService::class => ScheduleOccurrenceService::class,
        SyntheticScheduleTargetProviderInterface::class => EmptySyntheticScheduleTargetProvider::class,
        WorkIntentConsumerInterface::class => WorkIntentConsumer::class,
        SyntheticIngestionWorkCatalogInterface::class => EmptySyntheticIngestionWorkCatalog::class,
        SyntheticRetryPolicy::class => static fn (): SyntheticRetryPolicy => SyntheticRetryPolicy::developmentDefaults(),
        WorkIntentHandlerInterface::class => SyntheticCandleIngestionWorkHandler::class,
        WorkIntentService::class => WorkIntentService::class,
    ],
    'boot' => static function (Schedule $schedule): void {
        $schedule->command('background-jobs:tick')
            ->everyMinute()
            ->description('Materialize bounded synthetic work from durable schedule claims');
        $schedule->command('background-jobs:relay')
            ->everyMinute()
            ->description('Reconcile durable work and relay outbox messages');
    },
];
