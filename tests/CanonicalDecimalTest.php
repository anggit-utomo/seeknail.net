<?php

declare(strict_types=1);

use App\MarketData\Normalization\CanonicalDecimal;
use App\ProviderGateway\Json\JsonNumber;
use Marko\Testing\TestCase as MarkoTestCase;

uses(MarkoTestCase::class);

describe('canonical decimal normalization', function (): void {
    it('expands scientific notation without changing exact decimal value', function (): void {
        $decimal = CanonicalDecimal::fromJsonNumber(new JsonNumber('1.2300e+3'));

        expect($decimal->sourceLexeme)->toBe('1.2300e+3')
            ->and($decimal->value)->toBe('1230');
    });

    it('preserves high precision, large integers, and small fractions exactly', function (): void {
        $precise = CanonicalDecimal::fromJsonNumber(
            new JsonNumber('1.0000000000000000000000000000000000000001'),
        );
        $large = CanonicalDecimal::fromJsonNumber(
            new JsonNumber('12345678901234567890123456789012345678901234567890.000'),
        );
        $small = CanonicalDecimal::fromJsonNumber(new JsonNumber('1e-1000'));

        expect($precise->value)->toBe('1.0000000000000000000000000000000000000001')
            ->and($large->value)->toBe('12345678901234567890123456789012345678901234567890')
            ->and($small->value)->toBe('0.' . str_repeat('0', 999) . '1');
    });

    it('canonicalizes negative zero while retaining the original operand lexeme', function (): void {
        $decimal = CanonicalDecimal::fromJsonNumber(new JsonNumber('-0.000e+1000'));

        expect($decimal->value)->toBe('0')
            ->and($decimal->sourceLexeme)->toBe('-0.000e+1000');
    });

    it('compares exact decimal operands without converting them to floats', function (): void {
        $boundary = CanonicalDecimal::fromJsonNumber(new JsonNumber('2.0000000000000000000000000000000000000000'));
        $above = CanonicalDecimal::fromJsonNumber(new JsonNumber('2.0000000000000000000000000000000000000001'));
        $belowZero = CanonicalDecimal::fromJsonNumber(new JsonNumber('-0.0001'));

        expect($above->compareTo($boundary))->toBe(1)
            ->and($boundary->compareTo($above))->toBe(-1)
            ->and($belowZero->compareTo(CanonicalDecimal::fromJsonNumber(new JsonNumber('0'))))->toBe(-1)
            ->and($boundary->compareTo(CanonicalDecimal::fromJsonNumber(new JsonNumber('2.00'))))->toBe(0);
    });

    it('does not accept values outside the bounded JSON numeric grammar', function (): void {
        expect(fn () => new JsonNumber('1e1001'))
            ->toThrow(InvalidArgumentException::class);
    });
});
