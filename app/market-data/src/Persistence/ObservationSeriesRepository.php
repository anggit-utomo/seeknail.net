<?php

declare(strict_types=1);

namespace App\MarketData\Persistence;

interface ObservationSeriesRepository
{
    /** @param array<string, mixed> $series */
    public function save(array $series): void;

    /** @return array<string, mixed>|null */
    public function find(string $seriesId): ?array;

    /** @return list<array<string, mixed>> */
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
    ): array;
}
