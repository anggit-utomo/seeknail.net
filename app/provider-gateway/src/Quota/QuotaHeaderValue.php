<?php

declare(strict_types=1);

namespace App\ProviderGateway\Quota;

final readonly class QuotaHeaderValue
{
    public function __construct(
        public QuotaValueState $state,
        public ?int $value,
    ) {
    }
}
