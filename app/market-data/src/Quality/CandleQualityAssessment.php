<?php

declare(strict_types=1);

namespace App\MarketData\Quality;

final readonly class CandleQualityAssessment
{
    /**
     * @param list<string> $reasonCodes
     */
    public function __construct(
        public QualityOutcome $outcome,
        public array $reasonCodes,
    ) {
    }
}
