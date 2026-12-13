<?php

declare(strict_types=1);

namespace App\ProviderGateway\Response;

use App\ProviderGateway\Json\JsonNumber;
use App\ProviderGateway\Json\JsonObject;

final readonly class Quote
{
    public function __construct(
        public string $qualifiedSymbol,
        public string $symbol,
        public string $ticker,
        public string $name,
        public JsonNumber $last,
        public JsonNumber $change,
        public JsonNumber $changePercent,
        public string $currency,
        public JsonObject $sourceFields,
    ) {
    }
}
