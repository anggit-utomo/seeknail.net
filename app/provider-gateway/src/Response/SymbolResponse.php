<?php

declare(strict_types=1);

namespace App\ProviderGateway\Response;

use App\ProviderGateway\Json\JsonObject;

final readonly class SymbolResponse
{
    public function __construct(
        public SymbolDetails $symbol,
        public ResponseCompleteness $completeness,
        public ResponseMetadata $metadata,
        public JsonObject $sourceFields,
    ) {
    }
}
