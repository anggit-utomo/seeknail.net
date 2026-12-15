<?php

declare(strict_types=1);

namespace App\InstrumentRegistry\Persistence;

interface InstrumentMappingRepository
{
    /**
     * @param array{
     *     mapping_id: string,
     *     instrument_id: string,
     *     provider_code: string,
     *     provider_symbol: string,
     *     valid_from: string,
     *     valid_to: ?string,
     *     mapping_version: string,
     *     verification_status: 'verified'|'unverified',
     *     evidence_ref: string
     * } $mapping
     */
    public function save(array $mapping): void;

    /**
     * @return list<array<string, mixed>> Verified mappings effective on the exchange-local date
     */
    public function findEffective(
        string $providerCode,
        string $providerSymbol,
        string $sessionDate,
    ): array;
}
