<?php

declare(strict_types=1);

namespace App\InstrumentRegistry\Persistence;

interface RightsPolicyRepository
{
    /** @param array<string, mixed> $policy */
    public function save(array $policy): void;

    /** @return array<string, mixed>|null */
    public function find(string $rightsPolicyId): ?array;
}
