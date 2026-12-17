<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

use DateTimeImmutable;

final readonly class RetryDecision
{
    public function __construct(
        public RetryDisposition $disposition,
        public ?DateTimeImmutable $availableAt,
        public bool $consumesExternalAttempt,
        public string $reasonCode,
    ) {
    }
}
