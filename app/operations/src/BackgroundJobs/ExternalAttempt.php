<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

final readonly class ExternalAttempt
{
    public function __construct(
        public string $attemptId,
        public int $attemptNumber,
    ) {
    }
}
