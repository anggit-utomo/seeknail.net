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
}
