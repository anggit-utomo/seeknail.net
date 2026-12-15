<?php

declare(strict_types=1);

namespace App\MarketData\Quality;

use App\MarketData\Normalization\CanonicalDecimal;
use App\ProviderGateway\Json\JsonNumber;
use App\ProviderGateway\Response\Candle;

final class CandleQualityValidator
{
    public function assess(
        Candle $candle,
        ?string $currency,
        ?string $volumeUnit,
        ?string $priceAdjustmentBasis,
        ?string $volumeAdjustmentBasis,
        bool $zeroVolumeSemanticsVerified,
        string $completionStatus,
        ?string $adjustmentMethod = null,
        ?string $adjustmentVersion = null,
    ): CandleQualityAssessment {
        $invalid = [];
        $pending = [];
        $open = CanonicalDecimal::fromJsonNumber($candle->open);
        $high = CanonicalDecimal::fromJsonNumber($candle->high);
        $low = CanonicalDecimal::fromJsonNumber($candle->low);
        $close = CanonicalDecimal::fromJsonNumber($candle->close);
        $volume = CanonicalDecimal::fromJsonNumber($candle->volume);
        $zero = CanonicalDecimal::fromJsonNumber(new JsonNumber('0'));

        if ($open->compareTo($zero) <= 0
            || $high->compareTo($zero) <= 0
            || $low->compareTo($zero) <= 0
            || $close->compareTo($zero) <= 0
            || $high->compareTo($open) < 0
            || $high->compareTo($close) < 0
            || $high->compareTo($low) < 0
            || $low->compareTo($open) > 0
            || $low->compareTo($close) > 0
        ) {
            $invalid[] = 'INVALID_OHLC';
        }

        if ($volume->compareTo($zero) < 0) {
            $invalid[] = 'INVALID_VOLUME';
        } elseif ($volume->compareTo($zero) === 0 && !$zeroVolumeSemanticsVerified) {
            $pending[] = 'EVIDENCE_INCONSISTENT';
        }

        if ($currency === null || preg_match('/\A[A-Z]{3}\z/', $currency) !== 1
            || $volumeUnit === null || $volumeUnit === '' || $volumeUnit === 'unknown'
        ) {
            $pending[] = 'UNIT_UNKNOWN';
        }

        if (!in_array($priceAdjustmentBasis, ['raw', 'adjusted'], true)
            || !in_array($volumeAdjustmentBasis, ['raw', 'adjusted'], true)
            || (($priceAdjustmentBasis === 'adjusted' || $volumeAdjustmentBasis === 'adjusted')
                && ($adjustmentMethod === null || $adjustmentMethod === ''
                    || $adjustmentVersion === null || $adjustmentVersion === ''))
        ) {
            $pending[] = 'BASIS_INCOMPATIBLE';
        }

        if ($completionStatus === 'unknown') {
            $pending[] = 'FINALITY_UNKNOWN';
        } elseif ($completionStatus === 'incomplete') {
            $pending[] = 'INCOMPLETE_CANDLE';
        } elseif ($completionStatus !== 'completed') {
            $invalid[] = 'SCHEMA_MISMATCH';
        }

        $invalid = array_values(array_unique($invalid));
        $pending = array_values(array_unique($pending));

        if ($invalid !== []) {
            return new CandleQualityAssessment(QualityOutcome::INVALID, $invalid);
        }

        if ($pending !== []) {
            return new CandleQualityAssessment(QualityOutcome::PENDING, $pending);
        }

        return new CandleQualityAssessment(QualityOutcome::VALID, []);
    }
}
