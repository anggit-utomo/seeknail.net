<?php

declare(strict_types=1);

namespace App\InstrumentRegistry\Persistence;

interface ProvenanceRepository
{
    /** @param array<string, mixed> $provenance */
    public function save(array $provenance): void;

    /** @return array<string, mixed>|null */
    public function find(string $provenanceId): ?array;

    /** @param array<string, mixed> $provenance */
    public function saveIfAbsent(array $provenance): void;
}
