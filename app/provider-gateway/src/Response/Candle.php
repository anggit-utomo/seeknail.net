<?php

declare(strict_types=1);

namespace App\ProviderGateway\Response;

use App\ProviderGateway\Json\JsonNumber;
use App\ProviderGateway\Json\JsonObject;

final readonly class Candle
{
    public function __construct(
        public JsonNumber $time,
        public JsonNumber $open,
        public JsonNumber $high,
        public JsonNumber $low,
        public JsonNumber $close,
        public JsonNumber $volume,
        public JsonObject $sourceFields,
    ) {
    }
}
