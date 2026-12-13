<?php

declare(strict_types=1);

namespace App\ProviderGateway\Response;

use App\ProviderGateway\Json\JsonObject;

final readonly class SymbolDetails
{
    /**
     * @param list<string> $resolutions
     */
    public function __construct(
        public string $symbol,
        public string $ticker,
        public string $name,
        public string $exchange,
        public string $type,
        public string $currency,
        public array $resolutions,
        public JsonObject $sourceFields,
    ) {
    }
}
