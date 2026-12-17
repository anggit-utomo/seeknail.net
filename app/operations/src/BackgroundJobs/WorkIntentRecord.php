<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

final readonly class WorkIntentRecord
{
    public function __construct(
        public string $workId,
        public string $logicalKey,
        public int $generation,
        public bool $created,
    ) {
    }
}
