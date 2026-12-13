<?php

declare(strict_types=1);

namespace App\ProviderGateway\Response;

use App\ProviderGateway\Json\JsonObject;

final readonly class QuotesResponse
{
    /**
     * @param list<Quote> $quotes
     * @param list<string> $requestedSymbols
     * @param list<string> $missingRequestedSymbols
     */
    public function __construct(
        public array $quotes,
        public array $requestedSymbols,
        public array $missingRequestedSymbols,
        public ResponseCompleteness $completeness,
        public ResponseMetadata $metadata,
        public JsonObject $sourceFields,
    ) {
    }
}
