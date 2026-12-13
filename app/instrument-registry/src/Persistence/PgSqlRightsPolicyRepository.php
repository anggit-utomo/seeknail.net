<?php

declare(strict_types=1);

namespace App\InstrumentRegistry\Persistence;

use Marko\Database\Connection\ConnectionInterface;

final readonly class PgSqlRightsPolicyRepository implements RightsPolicyRepository
{
    public function __construct(
        private ConnectionInterface $connection,
    ) {}

    public function save(array $policy): void
    {
        $this->connection->execute(
            <<<'SQL'
INSERT INTO rights_policies (
    rights_policy_id, provider_code, version, valid_from, valid_to,
    allowed_purposes, evidence_ref, status
) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
SQL,
            [
                $policy['rights_policy_id'],
                $policy['provider_code'],
                $policy['version'],
                $policy['valid_from'],
                $policy['valid_to'],
                $policy['allowed_purposes'],
                $policy['evidence_ref'],
                $policy['status'],
            ],
        );
    }

    public function find(string $rightsPolicyId): ?array
    {
        $rows = $this->connection->query(
            'SELECT * FROM rights_policies WHERE rights_policy_id = ?',
            [$rightsPolicyId],
        );

        return $rows[0] ?? null;
    }
}
