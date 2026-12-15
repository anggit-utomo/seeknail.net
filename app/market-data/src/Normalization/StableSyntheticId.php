<?php

declare(strict_types=1);

namespace App\MarketData\Normalization;

/**
 * Deterministic UUIDv8 identifiers for synthetic ingestion identities.
 */
final class StableSyntheticId
{
    public static function fromName(string $name): string
    {
        $bytes = substr(hash('sha256', "seeknail-m02.4\x1F" . $name, true), 0, 16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x80);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
        $hex = bin2hex($bytes);

        return substr($hex, 0, 8) . '-'
            . substr($hex, 8, 4) . '-'
            . substr($hex, 12, 4) . '-'
            . substr($hex, 16, 4) . '-'
            . substr($hex, 20, 12);
    }
}
