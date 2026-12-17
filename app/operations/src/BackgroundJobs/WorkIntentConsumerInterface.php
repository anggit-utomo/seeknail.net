<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

interface WorkIntentConsumerInterface
{
    public function consume(string $workId, int $generation): void;
}
