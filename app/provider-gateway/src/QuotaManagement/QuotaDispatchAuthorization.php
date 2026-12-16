<?php

declare(strict_types=1);

namespace App\ProviderGateway\QuotaManagement;

use DateTimeImmutable;

final readonly class QuotaDispatchAuthorization
{
    public function __construct(
        public QuotaAdmissionDisposition $disposition,
        public string $attemptId,
        public ?string $dispatchToken,
        public int $dispatchGeneration,
        public string $reasonCode,
        public ?DateTimeImmutable $retryAt = null,
    ) {
    }
}
