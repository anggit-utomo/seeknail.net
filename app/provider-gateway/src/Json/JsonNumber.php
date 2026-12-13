<?php

declare(strict_types=1);

namespace App\ProviderGateway\Json;

use InvalidArgumentException;

final readonly class JsonNumber
{
    public string $lexeme;

    public function __construct(string $lexeme)
    {
        if (!self::isValidLexeme($lexeme)) {
            throw new InvalidArgumentException('Invalid or unsupported JSON numeric lexeme.');
        }

        $this->lexeme = $lexeme;
    }

    private static function isValidLexeme(string $lexeme): bool
    {
        if (strlen($lexeme) > LosslessJsonCodec::MAX_NUMBER_TOKEN_BYTES
            || preg_match('/\A-?(?:0|[1-9][0-9]*)(?:\.[0-9]+)?(?:[eE][+-]?[0-9]+)?\z/', $lexeme) !== 1
        ) {
            return false;
        }

        $exponentPosition = strcspn($lexeme, 'eE');
        $mantissa = substr($lexeme, 0, $exponentPosition);
        preg_match_all('/[0-9]/', $mantissa, $mantissaDigits);
        if (count($mantissaDigits[0]) > LosslessJsonCodec::MAX_MANTISSA_DIGITS) {
            return false;
        }

        if ($exponentPosition < strlen($lexeme)) {
            $exponent = substr($lexeme, $exponentPosition + 1);
            $magnitude = 0;
            foreach (str_split(ltrim($exponent, '+-')) as $digit) {
                $magnitude = min(LosslessJsonCodec::MAX_EXPONENT_MAGNITUDE + 1, $magnitude * 10 + (int) $digit);
            }

            if ($magnitude > LosslessJsonCodec::MAX_EXPONENT_MAGNITUDE) {
                return false;
            }
        }

        return true;
    }
}
