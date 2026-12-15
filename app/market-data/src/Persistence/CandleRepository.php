<?php

declare(strict_types=1);

namespace App\MarketData\Persistence;

interface CandleRepository
{
    /**
     * Persist an immutable revision and advance its authoritative head atomically.
     *
     * @throws StaleCandleHeadException When the expected generation is no longer current
     */
    public function saveRevisionAndAdvanceHead(
        CandleRevision $revision,
        int $expectedGeneration,
    ): void;

    public function findOrCreateCandleId(
        string $candidateCandleId,
        string $instrumentId,
        string $sessionId,
        string $timeframe,
        string $seriesId,
    ): string;

    /** @return array<string, mixed>|null */
    public function findHead(string $candleId): ?array;

    /**
     * Insert a revision and advance the head inside the caller's transaction.
     *
     * @throws StaleCandleHeadException When the expected generation is no longer current
     */
    public function insertRevisionAndAdvanceHead(
        CandleRevision $revision,
        int $expectedGeneration,
    ): void;

    /**
     * @return array<string, mixed>|null NUMERIC fields are returned as exact strings
     */
    public function findRevision(string $revisionId): ?array;
}
