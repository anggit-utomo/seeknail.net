<?php

declare(strict_types=1);

namespace App\ProviderGateway\Response;

use App\ProviderGateway\Json\JsonObject;

final readonly class SearchResult
{
    public function __construct(
        public string $symbol,
        public string $ticker,
        public string $exchange,
        public string $description,
        public string $type,
        public JsonObject $sourceFields,
    ) {
    }
}
