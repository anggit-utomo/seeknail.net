<?php

declare(strict_types=1);

namespace App\ProviderGateway\Quota;

final readonly class QuotaMetadata
{
    public function __construct(
        public QuotaHeaderValue $dailyRemaining,
        public QuotaHeaderValue $periodRemaining,
        public QuotaHeaderValue $retryAfterSeconds,
    ) {
    }
}
