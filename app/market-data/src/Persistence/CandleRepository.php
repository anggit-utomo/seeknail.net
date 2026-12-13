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

    /**
     * @return array<string, mixed>|null NUMERIC fields are returned as exact strings
     */
    public function findRevision(string $revisionId): ?array;
}
