<?php

declare(strict_types=1);

namespace App\MarketData\Ingestion;

use InvalidArgumentException;

/**
 * Explicit, fictional evidence for a local fixture; none of its values certify provider behavior.
 */
final readonly class SyntheticCandleEvidence
{
    /**
     * @param list<string> $expectedSessionDates
     * @param array<string, string> $sessionDateByProviderTime
     * @param array<string, string> $observedAtByProviderTime
     * @param array<string, string> $completionStatusByProviderTime
     * @param array<string, bool> $zeroVolumeSemanticsVerifiedByProviderTime
     */
    public function __construct(
        public string $providerSymbol,
        public string $exchangeCode,
        public string $timeframe,
        public ?string $currency,
        public ?string $volumeUnit,
        public ?string $priceAdjustmentBasis,
        public ?string $volumeAdjustmentBasis,
        public ?string $adjustmentMethod,
        public ?string $adjustmentVersion,
        public string $sessionBasis,
        public string $mappingVersion,
        public string $normalizationVersion,
        public string $rightsPolicyId,
        public string $universeId,
        public string $calendarVersion,
        public array $expectedSessionDates,
        public array $sessionDateByProviderTime,
        public array $observedAtByProviderTime,
        public array $completionStatusByProviderTime,
        public array $zeroVolumeSemanticsVerifiedByProviderTime,
        public string $receivedAt,
        public string $assessedAt,
        public ?string $expectedAvailableAt,
        public ?string $staleAfter,
        public bool $allowSyntheticRevision = false,
    ) {
        if ($timeframe !== 'D') {
            throw new InvalidArgumentException('Synthetic M02.4 ingestion supports daily candles only.');
        }

        if (count(array_unique($expectedSessionDates)) !== count($expectedSessionDates)) {
            throw new InvalidArgumentException('Expected synthetic session dates must be unique.');
        }

        foreach ($expectedSessionDates as $sessionDate) {
            if (preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $sessionDate) !== 1) {
                throw new InvalidArgumentException('Expected session dates must use YYYY-MM-DD.');
            }
        }

        foreach ([$receivedAt, $assessedAt] as $instant) {
            if (!self::hasExplicitTimezone($instant)) {
                throw new InvalidArgumentException('Synthetic evidence instants require an explicit timezone.');
            }
        }

        if (($expectedAvailableAt === null) !== ($staleAfter === null)) {
            throw new InvalidArgumentException('Freshness requires both expected availability and stale boundary.');
        }
        foreach (array_filter([$expectedAvailableAt, $staleAfter]) as $instant) {
            if (!self::hasExplicitTimezone($instant)) {
                throw new InvalidArgumentException('Synthetic freshness instants require an explicit timezone.');
            }
        }
    }

    private static function hasExplicitTimezone(string $instant): bool
    {
        return preg_match('/(?:Z|[+-]\d{2}:\d{2})\z/i', $instant) === 1
            && strtotime($instant) !== false;
    }
}
