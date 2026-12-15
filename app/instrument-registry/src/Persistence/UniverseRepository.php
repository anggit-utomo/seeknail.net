<?php

declare(strict_types=1);

namespace App\InstrumentRegistry\Persistence;

interface UniverseRepository
{
    /** @param array<string, mixed> $universe */
    public function saveVersion(array $universe): void;

    public function addMember(
        string $universeId,
        string $instrumentId,
        string $eligibilityBasisRef,
    ): void;

    public function setSessionEligibility(
        string $universeId,
        string $calendarRevisionId,
        string $instrumentId,
        string $status,
        ?string $reason,
    ): void;

    /** @return array<string, mixed>|null */
    public function findSessionEligibility(
        string $universeId,
        string $calendarRevisionId,
        string $instrumentId,
    ): ?array;
}
