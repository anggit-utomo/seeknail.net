<?php

declare(strict_types=1);

namespace App\InstrumentRegistry\Persistence;

use Marko\Database\Connection\ConnectionInterface;

final readonly class PgSqlInstrumentRepository implements InstrumentRepository
{
    public function __construct(
        private ConnectionInterface $connection,
    ) {}

    public function save(array $instrument): void
    {
        $this->connection->execute(
            <<<'SQL'
INSERT INTO instruments (
    instrument_id, market, exchange_code, ticker, qualified_symbol, display_name,
    instrument_type, currency, exchange_timezone, listing_status, coverage_status,
    valid_from, valid_to, provenance_id
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
SQL,
            [
                $instrument['instrument_id'],
                $instrument['market'],
                $instrument['exchange_code'],
                $instrument['ticker'],
                $instrument['qualified_symbol'],
                $instrument['display_name'],
                $instrument['instrument_type'],
                $instrument['currency'],
                $instrument['exchange_timezone'],
                $instrument['listing_status'],
                $instrument['coverage_status'],
                $instrument['valid_from'],
                $instrument['valid_to'],
                $instrument['provenance_id'],
            ],
        );
    }

    public function find(string $instrumentId): ?array
    {
        $rows = $this->connection->query(
            'SELECT * FROM instruments WHERE instrument_id = ?',
            [$instrumentId],
        );

        return $rows[0] ?? null;
    }

    public function findEffective(string $instrumentId, string $sessionDate): ?array
    {
        $rows = $this->connection->query(
            <<<'SQL'
SELECT *
FROM instruments
WHERE instrument_id = ?
  AND (valid_from IS NULL OR valid_from <= ?)
  AND (valid_to IS NULL OR valid_to > ?)
SQL,
            [$instrumentId, $sessionDate, $sessionDate],
        );

        return $rows[0] ?? null;
    }
}
