<?php

declare(strict_types=1);

namespace App\ConditionEngine\Value;

use InvalidArgumentException;
use OverflowException;

/**
 * An exact, finite decimal value with its original lexical representation.
 */
final readonly class ExactDecimal
{
    private const int MAX_INTEGER_DIGITS = 131072;
    private const int MAX_FRACTIONAL_DIGITS = 16383;
    private const int MAX_INPUT_DIGITS = self::MAX_INTEGER_DIGITS + self::MAX_FRACTIONAL_DIGITS + 1;

    private function __construct(
        public string $sourceLexeme,
        public string $value,
    ) {
    }

    public static function fromString(string $lexeme): self
    {
        if (preg_match(
            '/\A(-?)(?:(\d+)(?:\.(\d*))?|\.(\d+))(?:[eE]([+-]?\d+))?\z/D',
            $lexeme,
            $matches,
        ) !== 1) {
            throw new InvalidArgumentException('Decimal input must be a finite base-10 value.');
        }

        $negative = $matches[1] === '-';
        $integerPart = $matches[2] ?? '';
        $fractionPart = ($matches[4] ?? '') !== ''
            ? $matches[4]
            : ($matches[3] ?? '');
        $exponentText = $matches[5] ?? '0';

        if (strlen($exponentText) > 7) {
            throw new InvalidArgumentException('Decimal exponent exceeds supported bounds.');
        }

        $exponent = (int) $exponentText;
        if (abs($exponent) > self::MAX_INPUT_DIGITS) {
            throw new InvalidArgumentException('Decimal exponent exceeds supported bounds.');
        }

        $digits = $integerPart . $fractionPart;
        if (strlen($digits) > self::MAX_INPUT_DIGITS) {
            throw new InvalidArgumentException('Decimal input exceeds supported precision bounds.');
        }

        $leadingZeroes = strspn($digits, '0');
        $digits = ltrim($digits, '0');
        if ($digits === '') {
            return new self($lexeme, '0');
        }

        $point = strlen($integerPart) + $exponent - $leadingZeroes;
        $integerDigits = max(0, $point);

        if ($integerDigits > self::MAX_INTEGER_DIGITS) {
            throw new InvalidArgumentException('Decimal value exceeds supported precision bounds.');
        }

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

        $integer = ltrim($integer, '0') ?: '0';
        $fraction = rtrim($fraction, '0');
        if (strlen($fraction) > self::MAX_FRACTIONAL_DIGITS) {
            throw new InvalidArgumentException('Decimal value exceeds supported precision bounds.');
        }
        $value = $fraction === '' ? $integer : $integer . '.' . $fraction;

        return new self($lexeme, $negative ? '-' . $value : $value);
    }

    public static function sum(iterable $values): self
    {
        $sum = self::fromString('0');
        foreach ($values as $value) {
            if (!$value instanceof self) {
                throw new InvalidArgumentException('Decimal sums require exact decimal values.');
            }
            $sum = $sum->add($value);
        }

        return $sum;
    }

    public function add(self $other): self
    {
        [$left, $leftScale] = self::scaledInteger($this->value);
        [$right, $rightScale] = self::scaledInteger($other->value);
        $scale = max($leftScale, $rightScale);
        $left = self::padScale($left, $scale - $leftScale);
        $right = self::padScale($right, $scale - $rightScale);

        $leftNegative = str_starts_with($left, '-');
        $rightNegative = str_starts_with($right, '-');
        $leftAbsolute = $leftNegative ? substr($left, 1) : $left;
        $rightAbsolute = $rightNegative ? substr($right, 1) : $right;

        if ($leftNegative === $rightNegative) {
            $result = self::addUnsigned($leftAbsolute, $rightAbsolute);
            if ($leftNegative && $result !== '0') {
                $result = '-' . $result;
            }
        } else {
            $comparison = self::compareUnsigned($leftAbsolute, $rightAbsolute);
            if ($comparison === 0) {
                $result = '0';
            } elseif ($comparison > 0) {
                $result = self::subtractUnsigned($leftAbsolute, $rightAbsolute);
                if ($leftNegative) {
                    $result = '-' . $result;
                }
            } else {
                $result = self::subtractUnsigned($rightAbsolute, $leftAbsolute);
                if ($rightNegative) {
                    $result = '-' . $result;
                }
            }
        }

        return self::fromScaledInteger($result, $scale);
    }

    public function multiplyByInteger(int $factor): self
    {
        [$coefficient, $scale] = self::scaledInteger($this->value);
        $coefficientNegative = str_starts_with($coefficient, '-');
        $factorNegative = $factor < 0;
        $coefficientAbsolute = $coefficientNegative ? substr($coefficient, 1) : $coefficient;
        $factorAbsolute = ltrim((string) $factor, '-');
        $product = self::multiplyUnsigned($coefficientAbsolute, $factorAbsolute);
        if ($product !== '0' && $coefficientNegative !== $factorNegative) {
            $product = '-' . $product;
        }

        return self::fromScaledInteger($product, $scale);
    }

    public function compareTo(self $other): int
    {
        $leftNegative = str_starts_with($this->value, '-');
        $rightNegative = str_starts_with($other->value, '-');

        if ($leftNegative !== $rightNegative) {
            return $leftNegative ? -1 : 1;
        }

        $comparison = self::compareAbsoluteValues($this->value, $other->value);

        return $leftNegative ? -$comparison : $comparison;
    }

    public function isZero(): bool
    {
        return $this->value === '0';
    }

    public function sign(): int
    {
        return $this->isZero() ? 0 : (str_starts_with($this->value, '-') ? -1 : 1);
    }

    /** @param iterable<self> $values */
    public static function minimum(iterable $values): self
    {
        return self::extreme($values, -1);
    }

    /** @param iterable<self> $values */
    public static function maximum(iterable $values): self
    {
        return self::extreme($values, 1);
    }

    /**
     * Return the approved 34-significant-digit, half-even evidence representation.
     */
    public function toDerivedRepresentation(): string
    {
        $value = $this->value;
        if ($value === '0') {
            return '0';
        }

        $negative = str_starts_with($value, '-');
        $absolute = $negative ? substr($value, 1) : $value;
        [$integer, $fraction] = array_pad(explode('.', $absolute, 2), 2, '');
        $digits = $integer . $fraction;
        $firstSignificant = strspn($digits, '0');
        $significant = substr($digits, $firstSignificant);

        if (strlen($significant) <= 34) {
            return $value;
        }

        $retained = substr($significant, 0, 34);
        $discarded = substr($significant, 34);
        $firstDiscarded = $discarded[0];
        $remainingDiscarded = substr($discarded, 1);
        $roundUp = $firstDiscarded > '5'
            || (
                $firstDiscarded === '5'
                && (
                    strspn($remainingDiscarded, '0') !== strlen($remainingDiscarded)
                    || ((int) $retained[33] % 2) === 1
                )
            );

        $scale = 34 - strlen($integer) + $firstSignificant;
        if ($roundUp) {
            $retained = self::incrementUnsigned($retained);
        }

        return self::fromScaledInteger(
            ($negative ? '-' : '') . $retained,
            $scale,
        )->value;
    }

    private static function extreme(iterable $values, int $direction): self
    {
        $extreme = null;
        foreach ($values as $value) {
            if (!$value instanceof self) {
                throw new InvalidArgumentException('Extrema require exact decimal values.');
            }
            if ($extreme === null || $direction * $value->compareTo($extreme) > 0) {
                $extreme = $value;
            }
        }

        return $extreme ?? throw new InvalidArgumentException('An extrema operation requires at least one value.');
    }

    /** @return array{string, int} */
    private static function scaledInteger(string $value): array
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

    private static function fromScaledInteger(string $coefficient, int $scale): self
    {
        if ($scale < 0) {
            $coefficient .= str_repeat('0', -$scale);
            $scale = 0;
        }

        $negative = str_starts_with($coefficient, '-');
        $digits = $negative ? substr($coefficient, 1) : $coefficient;
        $digits = ltrim($digits, '0') ?: '0';

        if (strlen($digits) <= $scale) {
            $integer = '0';
            $fraction = str_repeat('0', $scale - strlen($digits)) . $digits;
        } else {
            $integer = substr($digits, 0, strlen($digits) - $scale);
            $fraction = $scale === 0 ? '' : substr($digits, -$scale);
        }

        $integer = ltrim($integer, '0') ?: '0';
        $fraction = rtrim($fraction, '0');

        if (
            strlen($integer) > self::MAX_INTEGER_DIGITS
            || strlen($fraction) > self::MAX_FRACTIONAL_DIGITS
        ) {
            throw new OverflowException('Exact decimal result exceeds supported precision bounds.');
        }

        $value = $fraction === '' ? $integer : $integer . '.' . $fraction;
        if ($negative && $value !== '0') {
            $value = '-' . $value;
        }

        return new self($value, $value);
    }

    private static function compareAbsoluteValues(string $left, string $right): int
    {
        $left = str_starts_with($left, '-') ? substr($left, 1) : $left;
        $right = str_starts_with($right, '-') ? substr($right, 1) : $right;
        [$leftInteger, $leftFraction] = array_pad(explode('.', $left, 2), 2, '');
        [$rightInteger, $rightFraction] = array_pad(explode('.', $right, 2), 2, '');
        $leftInteger = ltrim($leftInteger, '0') ?: '0';
        $rightInteger = ltrim($rightInteger, '0') ?: '0';

        if (strlen($leftInteger) !== strlen($rightInteger)) {
            return strlen($leftInteger) <=> strlen($rightInteger);
        }

        $integerComparison = strcmp($leftInteger, $rightInteger) <=> 0;
        if ($integerComparison !== 0) {
            return $integerComparison;
        }

        $fractionLength = max(strlen($leftFraction), strlen($rightFraction));

        return strcmp(
            str_pad($leftFraction, $fractionLength, '0'),
            str_pad($rightFraction, $fractionLength, '0'),
        ) <=> 0;
    }

    private static function padScale(string $coefficient, int $places): string
    {
        if ($places <= 0) {
            return $coefficient;
        }

        $negative = str_starts_with($coefficient, '-');
        $absolute = $negative ? substr($coefficient, 1) : $coefficient;
        $absolute .= str_repeat('0', $places);

        return $negative ? '-' . $absolute : $absolute;
    }

    private static function addUnsigned(string $left, string $right): string
    {
        $leftIndex = strlen($left) - 1;
        $rightIndex = strlen($right) - 1;
        $carry = 0;
        $result = '';

        while ($leftIndex >= 0 || $rightIndex >= 0 || $carry > 0) {
            $sum = ($leftIndex >= 0 ? (int) $left[$leftIndex--] : 0)
                + ($rightIndex >= 0 ? (int) $right[$rightIndex--] : 0)
                + $carry;
            $result = (string) ($sum % 10) . $result;
            $carry = intdiv($sum, 10);
        }

        return ltrim($result, '0') ?: '0';
    }

    /** Requires left >= right. */
    private static function subtractUnsigned(string $left, string $right): string
    {
        $leftIndex = strlen($left) - 1;
        $rightIndex = strlen($right) - 1;
        $borrow = 0;
        $result = '';

        while ($leftIndex >= 0) {
            $digit = (int) $left[$leftIndex--] - $borrow
                - ($rightIndex >= 0 ? (int) $right[$rightIndex--] : 0);
            $borrow = $digit < 0 ? 1 : 0;
            if ($borrow === 1) {
                $digit += 10;
            }
            $result = (string) $digit . $result;
        }

        return ltrim($result, '0') ?: '0';
    }

    private static function compareUnsigned(string $left, string $right): int
    {
        $left = ltrim($left, '0') ?: '0';
        $right = ltrim($right, '0') ?: '0';
        if (strlen($left) !== strlen($right)) {
            return strlen($left) <=> strlen($right);
        }

        return strcmp($left, $right) <=> 0;
    }

    private static function multiplyUnsigned(string $left, string $right): string
    {
        if ($left === '0' || $right === '0') {
            return '0';
        }

        $leftDigits = array_reverse(array_map('intval', str_split($left)));
        $rightDigits = array_reverse(array_map('intval', str_split($right)));
        $result = array_fill(0, count($leftDigits) + count($rightDigits), 0);

        foreach ($leftDigits as $leftIndex => $leftDigit) {
            foreach ($rightDigits as $rightIndex => $rightDigit) {
                $result[$leftIndex + $rightIndex] += $leftDigit * $rightDigit;
            }
        }

        for ($index = 0, $count = count($result); $index < $count; $index++) {
            if ($result[$index] >= 10) {
                $carry = intdiv($result[$index], 10);
                $result[$index] %= 10;
                if (!isset($result[$index + 1])) {
                    $result[$index + 1] = 0;
                }
                $result[$index + 1] += $carry;
            }
        }

        return ltrim(implode('', array_reverse($result)), '0') ?: '0';
    }

    private static function incrementUnsigned(string $value): string
    {
        return self::addUnsigned($value, '1');
    }
}
