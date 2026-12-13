<?php

declare(strict_types=1);

namespace App\ProviderGateway\Response;

use App\ProviderGateway\Quota\QuotaMetadata;

final readonly class ResponseMetadata
{
    public function __construct(
        public int $httpStatus,
        public ?string $contentType,
        public QuotaMetadata $quota,
    ) {
    }
}
