<?php

declare(strict_types=1);

namespace App\InstrumentRegistry\Persistence;

use Marko\Database\Connection\ConnectionInterface;

final readonly class PgSqlProvenanceRepository implements ProvenanceRepository
{
    public function __construct(
        private ConnectionInterface $connection,
    ) {}

    public function save(array $provenance): void
    {
        $this->connection->execute(
            <<<'SQL'
INSERT INTO provenance_records (
    provenance_id, provider_code, source_operation, source_instrument_key,
    received_at, ingested_at, source_observed_at, source_published_at,
    mapping_version, normalization_version, rights_policy_id, source_kind,
    verification_status, upstream_revision_ref, authorized_payload_ref,
    input_revision_set_id, request_correlation_id
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
SQL,
            [
                $provenance['provenance_id'],
                $provenance['provider_code'],
                $provenance['source_operation'],
                $provenance['source_instrument_key'],
                $provenance['received_at'],
                $provenance['ingested_at'],
                $provenance['source_observed_at'],
                $provenance['source_published_at'],
                $provenance['mapping_version'],
                $provenance['normalization_version'],
                $provenance['rights_policy_id'],
                $provenance['source_kind'],
                $provenance['verification_status'],
                $provenance['upstream_revision_ref'],
                $provenance['authorized_payload_ref'],
                $provenance['input_revision_set_id'],
                $provenance['request_correlation_id'],
            ],
        );
    }

    public function find(string $provenanceId): ?array
    {
        $rows = $this->connection->query(
            'SELECT * FROM provenance_records WHERE provenance_id = ?',
            [$provenanceId],
        );

        return $rows[0] ?? null;
    }

    public function saveIfAbsent(array $provenance): void
    {
        $this->connection->execute(
            <<<'SQL'
INSERT INTO provenance_records (
    provenance_id, provider_code, source_operation, source_instrument_key,
    received_at, ingested_at, source_observed_at, source_published_at,
    mapping_version, normalization_version, rights_policy_id, source_kind,
    verification_status, upstream_revision_ref, authorized_payload_ref,
    input_revision_set_id, request_correlation_id
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
ON CONFLICT (provenance_id) DO NOTHING
SQL,
            [
                $provenance['provenance_id'],
                $provenance['provider_code'],
                $provenance['source_operation'],
                $provenance['source_instrument_key'],
                $provenance['received_at'],
                $provenance['ingested_at'],
                $provenance['source_observed_at'],
                $provenance['source_published_at'],
                $provenance['mapping_version'],
                $provenance['normalization_version'],
                $provenance['rights_policy_id'],
                $provenance['source_kind'],
                $provenance['verification_status'],
                $provenance['upstream_revision_ref'],
                $provenance['authorized_payload_ref'],
                $provenance['input_revision_set_id'],
                $provenance['request_correlation_id'],
            ],
        );
    }
}
