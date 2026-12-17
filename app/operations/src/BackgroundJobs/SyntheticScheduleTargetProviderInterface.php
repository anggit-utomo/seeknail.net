<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

interface SyntheticScheduleTargetProviderInterface
{
    /**
     * @return list<array{target_key: string, job_type: string, generation: int}>
     */
    public function targets(): array;
}
