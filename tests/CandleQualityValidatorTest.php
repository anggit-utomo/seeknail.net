<?php

declare(strict_types=1);

use App\MarketData\Quality\CandleQualityValidator;
use App\MarketData\Quality\QualityOutcome;
use App\ProviderGateway\Json\JsonNumber;
use App\ProviderGateway\Json\JsonObject;
use App\ProviderGateway\Response\Candle;
use Marko\Testing\TestCase as MarkoTestCase;

uses(MarkoTestCase::class);

describe('candle quality validation', function (): void {
    it('accepts exact valid OHLCV including verified zero volume', function (): void {
        $assessment = (new CandleQualityValidator())->assess(
            candle('10.00000000000000000001', '12', '9', '11', '0'),
            'IDR',
            'share',
            'raw',
            'raw',
            true,
            'completed',
        );

        expect($assessment->outcome)->toBe(QualityOutcome::VALID)
            ->and($assessment->reasonCodes)->toBe([]);
    });

    it('rejects invalid OHLC relationships and negative volume', function (): void {
        $invalidHigh = (new CandleQualityValidator())->assess(
            candle('10', '9', '8', '11', '1'),
            'IDR',
            'share',
            'raw',
            'raw',
            true,
            'completed',
        );
        $negativeVolume = (new CandleQualityValidator())->assess(
            candle('10', '12', '8', '11', '-1'),
            'IDR',
            'share',
            'raw',
            'raw',
            true,
            'completed',
        );

        expect($invalidHigh->outcome)->toBe(QualityOutcome::INVALID)
            ->and($invalidHigh->reasonCodes)->toContain('INVALID_OHLC')
            ->and($negativeVolume->outcome)->toBe(QualityOutcome::INVALID)
            ->and($negativeVolume->reasonCodes)->toContain('INVALID_VOLUME');
    });

    it('rejects a negative price directly', function (): void {
        $assessment = (new CandleQualityValidator())->assess(
            candle('-1', '12', '-2', '11', '1'),
            'IDR',
            'share',
            'raw',
            'raw',
            true,
            'completed',
        );

        expect($assessment->outcome)->toBe(QualityOutcome::INVALID)
            ->and($assessment->reasonCodes)->toContain('INVALID_OHLC');
    });

    it('keeps unknown units, bases, zero semantics, and finality pending', function (): void {
        $assessment = (new CandleQualityValidator())->assess(
            candle('10', '12', '8', '11', '0'),
            'IDR',
            'unknown',
            'unknown',
            'raw',
            false,
            'unknown',
        );

        expect($assessment->outcome)->toBe(QualityOutcome::PENDING)
            ->and($assessment->reasonCodes)->toContain('UNIT_UNKNOWN')
            ->and($assessment->reasonCodes)->toContain('BASIS_INCOMPATIBLE')
            ->and($assessment->reasonCodes)->toContain('FINALITY_UNKNOWN')
            ->and($assessment->reasonCodes)->toContain('EVIDENCE_INCONSISTENT');
    });
});

function candle(string $open, string $high, string $low, string $close, string $volume): Candle
{
    return new Candle(
        new JsonNumber('1'),
        new JsonNumber($open),
        new JsonNumber($high),
        new JsonNumber($low),
        new JsonNumber($close),
        new JsonNumber($volume),
        new JsonObject([]),
    );
}
