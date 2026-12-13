<?php

declare(strict_types=1);

namespace App\ProviderGateway\Contract;

use App\ProviderGateway\Response\CandlesResponse;
use App\ProviderGateway\Response\QuotesResponse;
use App\ProviderGateway\Response\SearchResponse;
use App\ProviderGateway\Response\SymbolResponse;

interface MarketDataProvider
{
    public function search(string $query, string $market): SearchResponse;

    public function symbol(string $symbol): SymbolResponse;

    public function candles(
        string $symbol,
        ?string $timeframe = null,
        ?int $count = null,
        ?string $adjustment = null,
        ?string $session = null,
    ): CandlesResponse;

    /**
     * @param non-empty-list<string> $symbols
     */
    public function quotes(array $symbols): QuotesResponse;
}
