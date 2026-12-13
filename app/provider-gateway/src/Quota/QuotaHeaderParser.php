<?php

declare(strict_types=1);

namespace App\ProviderGateway\Quota;

final class QuotaHeaderParser
{
    /**
     * @param array<string, string> $headers
     */
    public static function parse(array $headers): QuotaMetadata
    {
        return new QuotaMetadata(
            self::integerHeader($headers, 'X-Quota-Remaining'),
            self::integerHeader($headers, 'X-Quota-Period-Remaining'),
            self::integerHeader($headers, 'Retry-After'),
        );
    }

    /**
     * @param array<string, string> $headers
     */
    private static function integerHeader(array $headers, string $wantedName): QuotaHeaderValue
    {
        $matches = [];
        foreach ($headers as $name => $value) {
            if (strcasecmp($name, $wantedName) === 0) {
                $matches[] = $value;
            }
        }

        if ($matches === []) {
            return new QuotaHeaderValue(QuotaValueState::ABSENT, null);
        }
        if (count($matches) !== 1 || preg_match('/\A[0-9]+\z/', $matches[0]) !== 1) {
            return new QuotaHeaderValue(QuotaValueState::MALFORMED, null);
        }

        $digits = ltrim($matches[0], '0');
        $digits = $digits === '' ? '0' : $digits;
        $maximum = (string) PHP_INT_MAX;
        if (strlen($digits) > strlen($maximum)
            || (strlen($digits) === strlen($maximum) && strcmp($digits, $maximum) > 0)
        ) {
            return new QuotaHeaderValue(QuotaValueState::MALFORMED, null);
        }

        return new QuotaHeaderValue(QuotaValueState::VALID, (int) $digits);
    }
}
