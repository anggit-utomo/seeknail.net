<?php

declare(strict_types=1);

namespace App\ProviderGateway\Transport;

final readonly class ProviderRequest
{
    private const array ALLOWED_PATHS = [
        'search' => '/api/search',
        'symbol' => '/api/symbol',
        'candles' => '/api/candles',
        'quotes' => '/api/quotes',
    ];

    /**
     * @param array<string, string|int> $query
     */
    public function __construct(
        public string $operation,
        public string $method,
        public string $path,
        public array $query,
    ) {
        if ($method !== 'GET' || (self::ALLOWED_PATHS[$operation] ?? null) !== $path) {
            throw new \InvalidArgumentException('Provider request is outside the approved read-only path boundary.');
        }
    }
}
