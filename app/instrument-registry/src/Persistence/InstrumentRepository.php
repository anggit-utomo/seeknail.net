<?php

declare(strict_types=1);

namespace App\InstrumentRegistry\Persistence;

interface InstrumentRepository
{
    /** @param array<string, mixed> $instrument */
    public function save(array $instrument): void;

    /** @return array<string, mixed>|null */
    public function find(string $instrumentId): ?array;

    /** @return array<string, mixed>|null */
    public function findEffective(string $instrumentId, string $sessionDate): ?array;
}
