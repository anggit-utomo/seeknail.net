<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

use DateTimeImmutable;

final readonly class WorkExecutionResult
{
    private function __construct(
        public string $state,
        public string $reasonCode,
        public ?DateTimeImmutable $availableAt = null,
    ) {
    }

    public static function completed(string $reasonCode = 'COMPLETED'): self
    {
        return new self('completed', $reasonCode);
    }

    public static function failed(string $reasonCode): self
    {
        return new self('failed', $reasonCode);
    }

    public static function deferred(DateTimeImmutable $availableAt, string $reasonCode): self
    {
        return new self('retry_wait', $reasonCode, $availableAt);
    }

    public static function reconcile(string $reasonCode): self
    {
        return new self('reconcile', $reasonCode);
    }
}
