<?php

declare(strict_types=1);

namespace App\MarketData\Persistence;

use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Connection\TransactionInterface;

final readonly class PgSqlCandleRepository implements CandleRepository
{
    public function __construct(
        private ConnectionInterface $connection,
        private TransactionInterface $transaction,
    ) {}

    public function saveRevisionAndAdvanceHead(
        CandleRevision $revision,
        int $expectedGeneration,
    ): void {
        if ($expectedGeneration < 0) {
            throw new \InvalidArgumentException('Expected generation cannot be negative.');
        }

        $this->transaction->transaction(function () use ($revision, $expectedGeneration): void {
            $this->connection->execute(
                <<<'SQL'
INSERT INTO candle_revisions (
    revision_id, candle_id, series_id, open, high, low, close, volume,
    currency, volume_unit, observed_at, completion_status, validation_status,
    provenance_id, supersedes_revision_id
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
SQL,
                [
                    $revision->revisionId,
                    $revision->candleId,
                    $revision->seriesId,
                    $revision->open,
                    $revision->high,
                    $revision->low,
                    $revision->close,
                    $revision->volume,
                    $revision->currency,
                    $revision->volumeUnit,
                    $revision->observedAt,
                    $revision->completionStatus,
                    $revision->validationStatus,
                    $revision->provenanceId,
                    $revision->supersedesRevisionId,
                ],
            );

            $head = $this->connection->query(
                <<<'SQL'
INSERT INTO candle_heads (candle_id, revision_id, generation)
VALUES (?, ?, 1)
ON CONFLICT (candle_id) DO UPDATE
SET revision_id = EXCLUDED.revision_id,
    generation = candle_heads.generation + 1,
    updated_at = CURRENT_TIMESTAMP
WHERE candle_heads.generation = ?
RETURNING generation
SQL,
                [
                    $revision->candleId,
                    $revision->revisionId,
                    $expectedGeneration,
                ],
            );

            if ($head === []) {
                throw new StaleCandleHeadException('Candle head generation changed before this revision could become authoritative.');
            }
        });
    }

    public function findRevision(string $revisionId): ?array
    {
        $rows = $this->connection->query(
            <<<'SQL'
SELECT revision_id, candle_id, series_id,
       open::text AS open, high::text AS high, low::text AS low,
       close::text AS close, volume::text AS volume,
       currency, volume_unit, observed_at, completion_status,
       validation_status, provenance_id, supersedes_revision_id
FROM candle_revisions
WHERE revision_id = ?
SQL,
            [$revisionId],
        );

        return $rows[0] ?? null;
    }
}
