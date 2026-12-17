<?php

declare(strict_types=1);

namespace App\ProviderGateway\QuotaManagement;

use App\ProviderGateway\Exception\ProviderErrorKind;
use DateTimeImmutable;

final readonly class QuotaDispatchOutcome
{
    public function __construct(
        public QuotaDispatchDisposition $disposition,
        public string $attemptId,
        public string $reasonCode,
        public ?object $response = null,
        public ?ProviderErrorKind $providerError = null,
        public ?int $retryAfterSeconds = null,
        public ?DateTimeImmutable $availableAt = null,
    ) {
    }
}
