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

    public function findCompatible(
        string $instrumentId,
        string $providerCode,
        string $currency,
        string $volumeUnit,
        string $priceAdjustmentBasis,
        string $volumeAdjustmentBasis,
        ?string $adjustmentMethod,
        ?string $adjustmentVersion,
        string $sessionBasis,
        string $normalizationVersion,
    ): array {
        return $this->connection->query(
            <<<'SQL'
SELECT *
FROM observation_series
WHERE instrument_id = ?
  AND provider_code = ?
  AND currency = ?
  AND volume_unit = ?
  AND price_adjustment_basis = ?
  AND volume_adjustment_basis = ?
  AND adjustment_method IS NOT DISTINCT FROM ?
  AND adjustment_version IS NOT DISTINCT FROM ?
  AND session_basis = ?
  AND normalization_version = ?
ORDER BY series_id
SQL,
            [
                $instrumentId,
                $providerCode,
                $currency,
                $volumeUnit,
                $priceAdjustmentBasis,
                $volumeAdjustmentBasis,
                $adjustmentMethod,
                $adjustmentVersion,
                $sessionBasis,
                $normalizationVersion,
            ],
        );
    }
}
