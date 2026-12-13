<?php

declare(strict_types=1);

namespace App\MarketData\Persistence;

use Marko\Database\Connection\ConnectionInterface;

final readonly class PgSqlQuoteSnapshotRepository implements QuoteSnapshotRepository
{
    public function __construct(
        private ConnectionInterface $connection,
    ) {}

    public function save(array $quote): void
    {
        $this->connection->execute(
            <<<'SQL'
INSERT INTO quote_snapshots (
    quote_id, instrument_id, last_price, currency, observed_at, reference_price,
    reference_session_id, change_amount, change_percent, provenance_id
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
SQL,
            [
                $quote['quote_id'],
                $quote['instrument_id'],
                $quote['last_price'],
                $quote['currency'],
                $quote['observed_at'],
                $quote['reference_price'],
                $quote['reference_session_id'],
                $quote['change_amount'],
                $quote['change_percent'],
                $quote['provenance_id'],
            ],
        );
    }

    public function find(string $quoteId): ?array
    {
        $rows = $this->connection->query(
            <<<'SQL'
SELECT quote_id, instrument_id, last_price::text AS last_price, currency,
       observed_at, reference_price::text AS reference_price,
       reference_session_id, change_amount::text AS change_amount,
       change_percent::text AS change_percent, provenance_id
FROM quote_snapshots
WHERE quote_id = ?
SQL,
            [$quoteId],
        );

        return $rows[0] ?? null;
    }
}
