<?php

declare(strict_types=1);

namespace App\ProviderGateway\Response;

use App\ProviderGateway\Json\JsonObject;

final readonly class SearchResponse
{
    /**
     * @param list<SearchResult> $results
     */
    public function __construct(
        public array $results,
        public ResponseCompleteness $completeness,
        public ResponseMetadata $metadata,
        public JsonObject $sourceFields,
    ) {
    }
}
