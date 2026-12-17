<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

use DateTimeImmutable;

final readonly class WorkClaim
{
    public function __construct(
        public string $workId,
        public string $ownerId,
        public string $token,
        public int $workGeneration,
        public int $leaseGeneration,
        public DateTimeImmutable $leaseUntil,
    ) {
    }
}
