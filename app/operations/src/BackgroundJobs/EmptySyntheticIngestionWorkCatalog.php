<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

/**
 * No synthetic target is authorized by default.
 */
final class EmptySyntheticIngestionWorkCatalog implements SyntheticIngestionWorkCatalogInterface
{
    public function resolve(string $targetId, int $schemaVersion): ?SyntheticIngestionWorkDefinition
    {
        return null;
    }
}
