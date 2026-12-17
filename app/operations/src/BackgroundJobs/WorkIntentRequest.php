<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

use DateTimeImmutable;
use InvalidArgumentException;

final readonly class WorkIntentRequest
{
    public function __construct(
        public string $logicalKey,
        public string $jobType,
        public string $targetId,
        public int $generation,
        public int $schemaVersion,
        public DateTimeImmutable $availableAt,
        public DateTimeImmutable $deadlineAt,
        public ?string $correlationId = null,
        public int $externalAttemptLimit = 3,
    ) {
        if (
            $logicalKey === ''
            || $jobType === ''
            || $targetId === ''
            || $generation < 1
            || $schemaVersion < 1
            || $externalAttemptLimit < 1
            || $deadlineAt <= $availableAt
        ) {
            throw new InvalidArgumentException('Work intent identity, version, and deadline are invalid.');
        }
    }
}
