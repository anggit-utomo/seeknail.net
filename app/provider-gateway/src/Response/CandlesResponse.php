<?php

declare(strict_types=1);

namespace App\ProviderGateway\Response;

use App\ProviderGateway\Json\JsonObject;

final readonly class CandlesResponse
{
    /**
     * @param list<Candle> $candles
     */
    public function __construct(
        public array $candles,
        public ?JsonObject $providerMetadata,
        public ResponseCompleteness $completeness,
        public ResponseMetadata $metadata,
        public JsonObject $sourceFields,
    ) {
    }
}
