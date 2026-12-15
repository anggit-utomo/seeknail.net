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
        $this->transaction->transaction(
            fn () => $this->insertRevisionAndAdvanceHead($revision, $expectedGeneration),
        );
    }

    public function findOrCreateCandleId(
        string $candidateCandleId,
        string $instrumentId,
        string $sessionId,
        string $timeframe,
        string $seriesId,
    ): string {
        $this->connection->execute(
            <<<'SQL'
INSERT INTO candles (candle_id, instrument_id, session_id, timeframe, series_id)
VALUES (?, ?, ?, ?, ?)
ON CONFLICT (instrument_id, session_id, timeframe, series_id) DO NOTHING
SQL,
            [$candidateCandleId, $instrumentId, $sessionId, $timeframe, $seriesId],
        );

        $rows = $this->connection->query(
            <<<'SQL'
SELECT candle_id
FROM candles
WHERE instrument_id = ?
  AND session_id = ?
  AND timeframe = ?
  AND series_id = ?
FOR UPDATE
SQL,
            [$instrumentId, $sessionId, $timeframe, $seriesId],
        );

        if ($rows === []) {
            throw new \RuntimeException('Canonical candle identity could not be created or resolved.');
        }

        return $rows[0]['candle_id'];
    }

    public function findHead(string $candleId): ?array
    {
        $rows = $this->connection->query(
            <<<'SQL'
SELECT h.candle_id, h.revision_id, h.generation,
       r.series_id, r.open::text AS open, r.high::text AS high,
       r.low::text AS low, r.close::text AS close, r.volume::text AS volume,
       r.currency, r.volume_unit, r.observed_at, r.completion_status,
       r.validation_status, r.provenance_id, r.supersedes_revision_id
FROM candle_heads h
JOIN candle_revisions r ON r.candle_id = h.candle_id AND r.revision_id = h.revision_id
WHERE h.candle_id = ?
SQL,
            [$candleId],
        );

        return $rows[0] ?? null;
    }

    public function insertRevisionAndAdvanceHead(
        CandleRevision $revision,
        int $expectedGeneration,
    ): void {
        if ($expectedGeneration < 0) {
            throw new \InvalidArgumentException('Expected generation cannot be negative.');
        }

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
