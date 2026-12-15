<?php

declare(strict_types=1);

namespace App\MarketData\Normalization;

use App\ProviderGateway\Json\JsonNumber;
use InvalidArgumentException;

/**
 * Exact finite decimal operand normalized for PostgreSQL NUMERIC.
 */
final readonly class CanonicalDecimal
{
    private const int MAX_INTEGER_DIGITS = 131072;
    private const int MAX_FRACTIONAL_DIGITS = 16383;

    private function __construct(
        public string $sourceLexeme,
        public string $value,
    ) {
    }

    public static function fromJsonNumber(JsonNumber $number): self
    {
        $lexeme = $number->lexeme;
        $negative = str_starts_with($lexeme, '-');
        $unsigned = $negative ? substr($lexeme, 1) : $lexeme;

        $exponentPosition = strcspn($unsigned, 'eE');
        $mantissa = substr($unsigned, 0, $exponentPosition);
        $exponent = $exponentPosition < strlen($unsigned)
            ? (int) substr($unsigned, $exponentPosition + 1)
            : 0;

        $decimalPosition = strpos($mantissa, '.');
        $fractionalDigits = $decimalPosition === false
            ? 0
            : strlen($mantissa) - $decimalPosition - 1;
        $digits = str_replace('.', '', $mantissa);
        $digits = ltrim($digits, '0');

        if ($digits === '') {
            return new self($lexeme, '0');
        }

        $point = strlen($digits) + $exponent - $fractionalDigits;

        if ($point <= 0) {
            $integer = '0';
            $fraction = str_repeat('0', -$point) . $digits;
        } elseif ($point >= strlen($digits)) {
            $integer = $digits . str_repeat('0', $point - strlen($digits));
            $fraction = '';
        } else {
            $integer = substr($digits, 0, $point);
            $fraction = substr($digits, $point);
        }

        $integer = ltrim($integer, '0');
        $integer = $integer === '' ? '0' : $integer;
        $fraction = rtrim($fraction, '0');

        if (strlen($integer) > self::MAX_INTEGER_DIGITS
            || strlen($fraction) > self::MAX_FRACTIONAL_DIGITS
        ) {
            throw new InvalidArgumentException('Decimal value exceeds PostgreSQL NUMERIC bounds.');
        }

        $value = $fraction === '' ? $integer : $integer . '.' . $fraction;
        if ($negative) {
            $value = '-' . $value;
        }

        return new self($lexeme, $value);
    }

    public function compareTo(self $other): int
    {
        $leftNegative = str_starts_with($this->value, '-');
        $rightNegative = str_starts_with($other->value, '-');

        if ($leftNegative !== $rightNegative) {
            return $leftNegative ? -1 : 1;
        }

        $comparison = self::compareAbsolute(
            $leftNegative ? substr($this->value, 1) : $this->value,
            $rightNegative ? substr($other->value, 1) : $other->value,
        );

        return $leftNegative ? -$comparison : $comparison;
    }

    private static function compareAbsolute(string $left, string $right): int
    {
        [$leftInteger, $leftFraction] = array_pad(explode('.', $left, 2), 2, '');
        [$rightInteger, $rightFraction] = array_pad(explode('.', $right, 2), 2, '');

        $leftInteger = ltrim($leftInteger, '0') ?: '0';
        $rightInteger = ltrim($rightInteger, '0') ?: '0';

        if (strlen($leftInteger) !== strlen($rightInteger)) {
            return strlen($leftInteger) <=> strlen($rightInteger);
        }

        $integerComparison = strcmp($leftInteger, $rightInteger);
        if ($integerComparison !== 0) {
            return $integerComparison <=> 0;
        }

        $fractionLength = max(strlen($leftFraction), strlen($rightFraction));
        $fractionComparison = strcmp(
            str_pad($leftFraction, $fractionLength, '0'),
            str_pad($rightFraction, $fractionLength, '0'),
        );

        return $fractionComparison <=> 0;
    }
}
