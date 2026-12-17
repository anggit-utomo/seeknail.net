<?php

declare(strict_types=1);

namespace Tests\SupervisedShutdown;

use App\Operations\BackgroundJobs\SyntheticCandleIngestionWorkHandler;
use App\Operations\BackgroundJobs\SyntheticScheduleTargetProviderInterface;

final readonly class SupervisedShutdownScheduleTargets implements SyntheticScheduleTargetProviderInterface
{
    public function targets(): array
    {
        return [[
            'target_key' => 'IDX:TEST01',
            'job_type' => SyntheticCandleIngestionWorkHandler::JOB_TYPE,
            'generation' => 1,
        ]];
    }
}
