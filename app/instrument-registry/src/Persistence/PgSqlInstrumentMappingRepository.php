<?php

declare(strict_types=1);

namespace App\InstrumentRegistry\Persistence;

use Marko\Database\Connection\ConnectionInterface;

final readonly class PgSqlInstrumentMappingRepository implements InstrumentMappingRepository
{
    public function __construct(
        private ConnectionInterface $connection,
    ) {}

    public function save(array $mapping): void
    {
        $this->connection->execute(
            <<<'SQL'
INSERT INTO instrument_mappings (
    mapping_id,
    instrument_id,
    provider_code,
    provider_symbol,
    valid_from,
    valid_to,
    mapping_version,
    verification_status,
    evidence_ref
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
SQL,
            [
                $mapping['mapping_id'],
                $mapping['instrument_id'],
                $mapping['provider_code'],
                $mapping['provider_symbol'],
                $mapping['valid_from'],
                $mapping['valid_to'],
                $mapping['mapping_version'],
                $mapping['verification_status'],
                $mapping['evidence_ref'],
            ],
        );
    }

    public function findEffective(
        string $providerCode,
        string $providerSymbol,
        string $sessionDate,
    ): array {
        return $this->connection->query(
            <<<'SQL'
SELECT mapping_id, instrument_id, provider_code, provider_symbol,
       valid_from, valid_to, mapping_version, verification_status, evidence_ref
FROM instrument_mappings
WHERE provider_code = ?
  AND provider_symbol = ?
  AND verification_status = 'verified'
  AND valid_from <= ?
  AND (valid_to IS NULL OR valid_to > ?)
ORDER BY valid_from, mapping_id
SQL,
            [$providerCode, $providerSymbol, $sessionDate, $sessionDate],
        );
    }
}
