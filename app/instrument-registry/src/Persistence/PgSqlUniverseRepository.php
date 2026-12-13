<?php

declare(strict_types=1);

namespace App\InstrumentRegistry\Persistence;

use Marko\Database\Connection\ConnectionInterface;

final readonly class PgSqlUniverseRepository implements UniverseRepository
{
    public function __construct(
        private ConnectionInterface $connection,
    ) {}

    public function saveVersion(array $universe): void
    {
        $this->connection->execute(
            <<<'SQL'
INSERT INTO universe_versions (universe_id, market, version, effective_from, provenance_id, approval_ref)
VALUES (?, ?, ?, ?, ?, ?)
SQL,
            [
                $universe['universe_id'],
                $universe['market'],
                $universe['version'],
                $universe['effective_from'],
                $universe['provenance_id'],
                $universe['approval_ref'],
            ],
        );
    }

    public function addMember(
        string $universeId,
        string $instrumentId,
        string $eligibilityBasisRef,
    ): void {
        $this->connection->execute(
            'INSERT INTO universe_members (universe_id, instrument_id, eligibility_basis_ref) VALUES (?, ?, ?)',
            [$universeId, $instrumentId, $eligibilityBasisRef],
        );
    }

    public function setSessionEligibility(
        string $universeId,
        string $calendarRevisionId,
        string $instrumentId,
        string $status,
        ?string $reason,
    ): void {
        $this->connection->execute(
            <<<'SQL'
INSERT INTO session_eligibility (
    universe_id, calendar_revision_id, instrument_id, status, reason
) VALUES (?, ?, ?, ?, ?)
SQL,
            [$universeId, $calendarRevisionId, $instrumentId, $status, $reason],
        );
    }
}
