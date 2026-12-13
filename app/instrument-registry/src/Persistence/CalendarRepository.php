<?php

declare(strict_types=1);

namespace App\InstrumentRegistry\Persistence;

interface CalendarRepository
{
    public function saveSession(
        string $sessionId,
        string $exchangeCode,
        string $sessionDate,
    ): void;

    /** @param array<string, mixed> $revision */
    public function saveRevision(array $revision): void;

    public function advanceHead(
        string $sessionId,
        string $revisionId,
        int $expectedGeneration,
    ): void;
}
