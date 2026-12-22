<?php

declare(strict_types=1);

namespace App\ConditionEngine\Value;

use InvalidArgumentException;

/**
 * An exact rational operand; the denominator is always positive.
 */
final readonly class ExactRational
{
    public string $numerator;
    public string $denominator;

    public function __construct(string $numerator, string $denominator)
    {
        $numerator = self::canonicalInteger($numerator);
        $denominator = self::canonicalInteger($denominator);

        if ($denominator === '0') {
            throw new InvalidArgumentException('A rational denominator must be non-zero.');
        }

        if (str_starts_with($denominator, '-')) {
            $numerator = $numerator === '0'
                ? '0'
                : (str_starts_with($numerator, '-') ? substr($numerator, 1) : '-' . $numerator);
            $denominator = substr($denominator, 1);
        }

        $this->numerator = $numerator;
        $this->denominator = $denominator;
    }

    public static function fromDecimals(ExactDecimal $numerator, ExactDecimal $denominator): self
    {
        if ($denominator->isZero()) {
            throw new InvalidArgumentException('A rational denominator must be non-zero.');
        }

        [$numeratorCoefficient, $numeratorScale] = self::scaledParts($numerator->value);
        [$denominatorCoefficient, $denominatorScale] = self::scaledParts($denominator->value);

        return new self(
            self::appendZeros($numeratorCoefficient, $denominatorScale),
            self::appendZeros($denominatorCoefficient, $numeratorScale),
        );
    }

    private static function canonicalInteger(string $value): string
    {
        if (preg_match('/\A-?(?:0|[1-9][0-9]*)\z/D', $value) !== 1) {
            throw new InvalidArgumentException('Rational operands must be base-10 integers.');
        }

        return $value === '-0' ? '0' : $value;
    }

    /** @return array{string, int} */
    private static function scaledParts(string $value): array
    {
        $negative = str_starts_with($value, '-');
        $absolute = $negative ? substr($value, 1) : $value;
        [$integer, $fraction] = array_pad(explode('.', $absolute, 2), 2, '');
        $coefficient = ltrim($integer . $fraction, '0') ?: '0';
        if ($negative && $coefficient !== '0') {
            $coefficient = '-' . $coefficient;
        }

        return [$coefficient, strlen($fraction)];
    }

    private static function appendZeros(string $value, int $count): string
    {
        if ($count === 0 || $value === '0') {
            return $value;
        }
        $negative = str_starts_with($value, '-');
        $absolute = $negative ? substr($value, 1) : $value;
        $result = $absolute . str_repeat('0', $count);

        return $negative ? '-' . $result : $result;
    }
}
