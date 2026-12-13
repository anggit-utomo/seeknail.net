<?php

declare(strict_types=1);

namespace App\ProviderGateway\Json;

use InvalidArgumentException;
use JsonException;

/**
 * Small bounded JSON codec that keeps every JSON number as its original token.
 *
 * It intentionally does not convert numbers to PHP ints, floats, or expanded decimals.
 */
final class LosslessJsonCodec
{
    public const MAX_INPUT_BYTES = 1_048_576;
    public const MAX_DEPTH = 64;
    public const MAX_NUMBER_TOKEN_BYTES = 128;
    public const MAX_MANTISSA_DIGITS = 100;
    public const MAX_EXPONENT_MAGNITUDE = 1_000;

    public function decode(string $json): mixed
    {
        if (strlen($json) > self::MAX_INPUT_BYTES) {
            throw new InvalidArgumentException('JSON input exceeds the configured byte limit.');
        }

        return (new LosslessJsonParser($json))->parse();
    }

    public function encode(mixed $value): string
    {
        return $this->encodeValue($value, 0);
    }

    private function encodeValue(mixed $value, int $depth): string
    {
        if ($depth > self::MAX_DEPTH) {
            throw new InvalidArgumentException('JSON value exceeds the configured nesting depth.');
        }

        if ($value === null) {
            return 'null';
        }

        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if (is_string($value)) {
            return $this->encodeString($value);
        }

        if ($value instanceof JsonNumber) {
            return $value->lexeme;
        }

        if ($value instanceof JsonObject) {
            $members = [];
            foreach ($value->members() as $member) {
                $members[] = $this->encodeString($member->name) . ':' . $this->encodeValue($member->value, $depth + 1);
            }

            return '{' . implode(',', $members) . '}';
        }

        if (is_array($value) && array_is_list($value)) {
            return '[' . implode(',', array_map(
                fn (mixed $item): string => $this->encodeValue($item, $depth + 1),
                $value,
            )) . ']';
        }

        throw new InvalidArgumentException('Unsupported value for lossless JSON encoding.');
    }

    private function encodeString(string $value): string
    {
        try {
            return json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } catch (JsonException $exception) {
            throw new InvalidArgumentException('String cannot be represented as valid JSON.', previous: $exception);
        }
    }
}

/**
 * Per-decode cursor; no input or actor state survives a decode call.
 *
 * @internal
 */
final class LosslessJsonParser
{
    private const MAX_DEPTH = LosslessJsonCodec::MAX_DEPTH;
    private const MAX_NUMBER_TOKEN_BYTES = LosslessJsonCodec::MAX_NUMBER_TOKEN_BYTES;
    private const MAX_MANTISSA_DIGITS = LosslessJsonCodec::MAX_MANTISSA_DIGITS;
    private const MAX_EXPONENT_MAGNITUDE = LosslessJsonCodec::MAX_EXPONENT_MAGNITUDE;

    private int $offset = 0;
    private int $length;

    public function __construct(private readonly string $input)
    {
        $this->length = strlen($input);
    }

    public function parse(): mixed
    {
        $this->skipWhitespace();

        if ($this->offset >= $this->length) {
            throw new InvalidArgumentException('JSON input is empty.');
        }

        $value = $this->parseValue(0);
        $this->skipWhitespace();
        if ($this->offset !== $this->length) {
            throw new InvalidArgumentException('Malformed JSON has trailing content.');
        }

        return $value;
    }

    private function parseValue(int $depth): mixed
    {
        $this->skipWhitespace();

        if ($this->offset >= $this->length) {
            throw new InvalidArgumentException('Malformed JSON ended before a value.');
        }

        return match ($this->input[$this->offset]) {
            '{' => $this->parseObject($depth + 1),
            '[' => $this->parseArray($depth + 1),
            '"' => $this->parseString(),
            't' => $this->parseLiteral('true', true),
            'f' => $this->parseLiteral('false', false),
            'n' => $this->parseLiteral('null', null),
            default => $this->parseNumber(),
        };
    }

    private function parseObject(int $depth): JsonObject
    {
        $this->assertDepth($depth);
        $this->offset++;
        $this->skipWhitespace();
        $members = [];
        $seen = [];

        if ($this->consume('}')) {
            return new JsonObject([]);
        }

        while (true) {
            if ($this->offset >= $this->length || $this->input[$this->offset] !== '"') {
                throw new InvalidArgumentException('Malformed JSON object member name.');
            }

            $name = $this->parseString();
            $key = base64_encode($name);
            if (isset($seen[$key])) {
                throw new InvalidArgumentException('Duplicate JSON object member.');
            }
            $seen[$key] = true;

            $this->skipWhitespace();
            if (!$this->consume(':')) {
                throw new InvalidArgumentException('Malformed JSON object member separator.');
            }

            $members[] = new JsonMember($name, $this->parseValue($depth));
            $this->skipWhitespace();

            if ($this->consume('}')) {
                return new JsonObject($members);
            }
            if (!$this->consume(',')) {
                throw new InvalidArgumentException('Malformed JSON object delimiter.');
            }
            $this->skipWhitespace();
        }
    }

    private function parseArray(int $depth): array
    {
        $this->assertDepth($depth);
        $this->offset++;
        $this->skipWhitespace();
        $items = [];

        if ($this->consume(']')) {
            return $items;
        }

        while (true) {
            $items[] = $this->parseValue($depth);
            $this->skipWhitespace();

            if ($this->consume(']')) {
                return $items;
            }
            if (!$this->consume(',')) {
                throw new InvalidArgumentException('Malformed JSON array delimiter.');
            }
        }
    }

    private function parseString(): string
    {
        $start = $this->offset;
        $this->offset++;

        while ($this->offset < $this->length) {
            $byte = ord($this->input[$this->offset]);

            if ($byte < 0x20) {
                throw new InvalidArgumentException('Malformed JSON string contains a control byte.');
            }

            if ($this->input[$this->offset] === '"') {
                $this->offset++;
                $token = substr($this->input, $start, $this->offset - $start);

                try {
                    $decoded = json_decode($token, false, 2, JSON_THROW_ON_ERROR);
                } catch (JsonException $exception) {
                    throw new InvalidArgumentException('Malformed JSON string token.', previous: $exception);
                }

                if (!is_string($decoded)) {
                    throw new InvalidArgumentException('Unsupported JSON string token.');
                }

                return $decoded;
            }

            if ($this->input[$this->offset] === '\\') {
                $this->offset++;
                if ($this->offset >= $this->length) {
                    break;
                }
            }

            $this->offset++;
        }

        throw new InvalidArgumentException('Unterminated JSON string.');
    }

    private function parseNumber(): JsonNumber
    {
        $start = $this->offset;

        if ($this->consume('-') && $this->offset >= $this->length) {
            throw new InvalidArgumentException('Malformed JSON number.');
        }

        if ($this->consume('0')) {
            $mantissaDigits = 1;
            if ($this->isDigitAtOffset()) {
                throw new InvalidArgumentException('Malformed JSON number has a leading zero.');
            }
        } else {
            if (!$this->isDigitAtOffset() || $this->input[$this->offset] === '0') {
                throw new InvalidArgumentException('Malformed JSON number integer part.');
            }
            $integerStart = $this->offset;
            $this->consumeDigits();
            $mantissaDigits = $this->offset - $integerStart;
        }

        if ($this->consume('.')) {
            $fractionStart = $this->offset;
            $this->consumeDigits();
            if ($fractionStart === $this->offset) {
                throw new InvalidArgumentException('Malformed JSON number fraction.');
            }
            $mantissaDigits += $this->offset - $fractionStart;
        }

        if ($mantissaDigits > self::MAX_MANTISSA_DIGITS) {
            throw new InvalidArgumentException('JSON number exceeds the configured mantissa digit limit.');
        }

        if ($this->consume('e') || $this->consume('E')) {
            if ($this->consume('+')) {
                // Positive sign is part of the exponent, not the exponent's value.
            } elseif ($this->consume('-')) {
                // Exponent magnitude is bounded independently of its sign.
            }

            if (!$this->isDigitAtOffset()) {
                throw new InvalidArgumentException('Malformed JSON number exponent.');
            }

            $magnitude = 0;
            while ($this->isDigitAtOffset()) {
                $digit = ord($this->input[$this->offset]) - 48;
                $magnitude = min(self::MAX_EXPONENT_MAGNITUDE + 1, $magnitude * 10 + $digit);
                $this->offset++;
            }

            if ($magnitude > self::MAX_EXPONENT_MAGNITUDE) {
                throw new InvalidArgumentException('JSON number exponent exceeds the configured magnitude limit.');
            }
        }

        $tokenLength = $this->offset - $start;
        if ($tokenLength > self::MAX_NUMBER_TOKEN_BYTES) {
            throw new InvalidArgumentException('JSON number exceeds the configured token length limit.');
        }

        if ($this->offset < $this->length && !$this->isValueDelimiter($this->input[$this->offset])) {
            throw new InvalidArgumentException('Malformed JSON number token.');
        }

        return new JsonNumber(substr($this->input, $start, $tokenLength));
    }

    private function parseLiteral(string $literal, mixed $value): mixed
    {
        $literalLength = strlen($literal);
        if (substr($this->input, $this->offset, $literalLength) !== $literal) {
            throw new InvalidArgumentException('Malformed JSON literal.');
        }

        $this->offset += $literalLength;
        if ($this->offset < $this->length && !$this->isValueDelimiter($this->input[$this->offset])) {
            throw new InvalidArgumentException('Malformed JSON literal token.');
        }

        return $value;
    }

    private function consumeDigits(): void
    {
        while ($this->isDigitAtOffset()) {
            $this->offset++;
        }
    }

    private function isDigitAtOffset(): bool
    {
        if ($this->offset >= $this->length) {
            return false;
        }

        $byte = ord($this->input[$this->offset]);

        return $byte >= 48 && $byte <= 57;
    }

    private function skipWhitespace(): void
    {
        while ($this->offset < $this->length && str_contains(" \t\n\r", $this->input[$this->offset])) {
            $this->offset++;
        }
    }

    private function consume(string $byte): bool
    {
        if ($this->offset < $this->length && $this->input[$this->offset] === $byte) {
            $this->offset++;

            return true;
        }

        return false;
    }

    private function isValueDelimiter(string $byte): bool
    {
        return str_contains(" \t\n\r,]}", $byte);
    }

    private function assertDepth(int $depth): void
    {
        if ($depth > self::MAX_DEPTH) {
            throw new InvalidArgumentException('JSON nesting exceeds the configured depth limit.');
        }
    }
}
