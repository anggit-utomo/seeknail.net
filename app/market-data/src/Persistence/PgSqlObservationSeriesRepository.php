<?php

declare(strict_types=1);

namespace App\MarketData\Persistence;

use Marko\Database\Connection\ConnectionInterface;

final readonly class PgSqlObservationSeriesRepository implements ObservationSeriesRepository
{
    public function __construct(
        private ConnectionInterface $connection,
    ) {}

    public function save(array $series): void
    {
        $this->connection->execute(
            <<<'SQL'
INSERT INTO observation_series (
    series_id, instrument_id, provider_code, currency, volume_unit,
    price_adjustment_basis, volume_adjustment_basis, session_basis,
    adjustment_method, adjustment_version, normalization_version, provenance_id
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
SQL,
            [
                $series['series_id'],
                $series['instrument_id'],
                $series['provider_code'],
                $series['currency'],
                $series['volume_unit'],
                $series['price_adjustment_basis'],
                $series['volume_adjustment_basis'],
                $series['session_basis'],
                $series['adjustment_method'],
                $series['adjustment_version'],
                $series['normalization_version'],
                $series['provenance_id'],
            ],
        );
    }

    public function find(string $seriesId): ?array
    {
        $rows = $this->connection->query(
            'SELECT * FROM observation_series WHERE series_id = ?',
            [$seriesId],
        );

        return $rows[0] ?? null;
    }
}
