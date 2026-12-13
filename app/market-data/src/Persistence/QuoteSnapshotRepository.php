<?php

declare(strict_types=1);

namespace App\MarketData\Persistence;

interface QuoteSnapshotRepository
{
    /**
     * @param array{
     *     quote_id: string,
     *     instrument_id: string,
     *     last_price: string,
     *     currency: string,
     *     observed_at: ?string,
     *     reference_price: ?string,
     *     reference_session_id: ?string,
     *     change_amount: ?string,
     *     change_percent: ?string,
     *     provenance_id: string
     * } $quote
     */
    public function save(array $quote): void;

    /** @return array<string, mixed>|null Decimal fields are returned as exact strings */
    public function find(string $quoteId): ?array;
}
