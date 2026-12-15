<?php

declare(strict_types=1);

namespace App\InstrumentRegistry\Persistence;

use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Connection\TransactionInterface;
use RuntimeException;

final readonly class PgSqlCalendarRepository implements CalendarRepository
{
    public function __construct(
        private ConnectionInterface $connection,
        private TransactionInterface $transaction,
    ) {}

    public function saveSession(
        string $sessionId,
        string $exchangeCode,
        string $sessionDate,
    ): void {
        $this->connection->execute(
            'INSERT INTO trading_sessions (session_id, exchange_code, session_date) VALUES (?, ?, ?)',
            [$sessionId, $exchangeCode, $sessionDate],
        );
    }

    public function saveRevision(array $revision): void
    {
        $this->connection->execute(
            <<<'SQL'
INSERT INTO calendar_revisions (
    calendar_revision_id, session_id, exchange_code, calendar_version, status,
    opens_at, closes_at, provenance_id
) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
SQL,
            [
                $revision['calendar_revision_id'],
                $revision['session_id'],
                $revision['exchange_code'],
                $revision['calendar_version'],
                $revision['status'],
                $revision['opens_at'],
                $revision['closes_at'],
                $revision['provenance_id'],
            ],
        );
    }

    public function advanceHead(
        string $sessionId,
        string $revisionId,
        int $expectedGeneration,
    ): void {
        if ($expectedGeneration < 0) {
            throw new \InvalidArgumentException('Expected generation cannot be negative.');
        }

        $this->transaction->transaction(function () use ($sessionId, $revisionId, $expectedGeneration): void {
            $updated = $this->connection->query(
                <<<'SQL'
INSERT INTO calendar_heads (session_id, calendar_revision_id, generation)
VALUES (?, ?, 1)
ON CONFLICT (session_id) DO UPDATE
SET calendar_revision_id = EXCLUDED.calendar_revision_id,
    generation = calendar_heads.generation + 1,
    updated_at = CURRENT_TIMESTAMP
WHERE calendar_heads.generation = ?
RETURNING generation
SQL,
                [$sessionId, $revisionId, $expectedGeneration],
            );

            if ($updated === []) {
                throw new RuntimeException('Calendar head generation changed before this revision could become authoritative.');
            }
        });
    }

    public function findSessionRevision(
        string $exchangeCode,
        string $sessionDate,
        string $calendarVersion,
    ): ?array {
        $rows = $this->connection->query(
            <<<'SQL'
SELECT s.session_id, s.exchange_code, s.session_date,
       r.calendar_revision_id, r.calendar_version, r.status,
       r.opens_at, r.closes_at, r.provenance_id
FROM trading_sessions s
JOIN calendar_revisions r ON r.session_id = s.session_id
                          AND r.exchange_code = s.exchange_code
JOIN calendar_heads h ON h.session_id = s.session_id
                     AND h.calendar_revision_id = r.calendar_revision_id
WHERE s.exchange_code = ?
  AND s.session_date = ?
  AND r.calendar_version = ?
ORDER BY r.calendar_revision_id
SQL,
            [$exchangeCode, $sessionDate, $calendarVersion],
        );

        return count($rows) === 1 ? $rows[0] : null;
    }

    public function findSessionRevisions(
        string $exchangeCode,
        string $fromSessionDate,
        string $throughSessionDate,
        string $calendarVersion,
    ): array {
        return $this->connection->query(
            <<<'SQL'
SELECT s.session_id, s.exchange_code, s.session_date,
       r.calendar_revision_id, r.calendar_version, r.status,
       r.opens_at, r.closes_at, r.provenance_id
FROM trading_sessions s
JOIN calendar_revisions r ON r.session_id = s.session_id
                          AND r.exchange_code = s.exchange_code
JOIN calendar_heads h ON h.session_id = s.session_id
                     AND h.calendar_revision_id = r.calendar_revision_id
WHERE s.exchange_code = ?
  AND s.session_date >= ?
  AND s.session_date <= ?
  AND r.calendar_version = ?
ORDER BY s.session_date, r.calendar_revision_id
SQL,
            [$exchangeCode, $fromSessionDate, $throughSessionDate, $calendarVersion],
        );
    }
}
