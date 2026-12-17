<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

final class EmptySyntheticScheduleTargetProvider implements SyntheticScheduleTargetProviderInterface
{
    public function targets(): array
    {
        return [];
    }
}
