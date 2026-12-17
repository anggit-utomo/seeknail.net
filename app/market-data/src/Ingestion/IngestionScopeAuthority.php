<?php

declare(strict_types=1);

namespace App\MarketData\Ingestion;

use InvalidArgumentException;
use Marko\Database\Connection\ConnectionInterface;
use RuntimeException;

final readonly class IngestionScopeAuthority
{
    public function __construct(
        private ConnectionInterface $connection,
    ) {
    }

    /**
     * Locks a series scope through canonical commit and rejects stale or held work.
     */
    public function assertWritable(string $instrumentId, string $seriesId, int $expectedGeneration): void
    {
        if ($instrumentId === '' || $seriesId === '' || $expectedGeneration < 1) {
            throw new InvalidArgumentException('Ingestion scope identity and generation are required.');
        }

        $this->connection->execute(
            <<<'SQL'
INSERT INTO ingestion_scope_authority (instrument_id, series_id, generation, held)
VALUES (?, ?, 1, FALSE)
ON CONFLICT (instrument_id, series_id) DO NOTHING
SQL,
            [$instrumentId, $seriesId],
        );
        $rows = $this->connection->query(
            <<<'SQL'
SELECT generation, held
FROM ingestion_scope_authority
WHERE instrument_id = ? AND series_id = ?
FOR UPDATE
SQL,
            [$instrumentId, $seriesId],
        );
        if (
            $rows === []
            || (int) $rows[0]['generation'] !== $expectedGeneration
            || $rows[0]['held'] === true
            || $rows[0]['held'] === 't'
        ) {
            throw new RuntimeException('Ingestion scope is held or its target generation is stale.');
        }
    }
}
