<?php

declare(strict_types=1);

namespace App\MarketData\Persistence;

final readonly class CandleRevision
{
    public function __construct(
        public string $revisionId,
        public string $candleId,
        public string $seriesId,
        public string $open,
        public string $high,
        public string $low,
        public string $close,
        public string $volume,
        public string $currency,
        public string $volumeUnit,
        public string $observedAt,
        public string $completionStatus,
        public string $validationStatus,
        public string $provenanceId,
        public ?string $supersedesRevisionId,
    ) {
        foreach ([$open, $high, $low, $close, $volume] as $decimal) {
            if (!preg_match('/^-?(?:0|[1-9][0-9]*)(?:\.[0-9]+)?$/D', $decimal)) {
                throw new \InvalidArgumentException('Canonical decimal inputs must be finite base-10 strings.');
            }
        }
    }
}
