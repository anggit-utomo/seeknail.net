<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

interface SyntheticIngestionWorkCatalogInterface
{
    public function resolve(string $targetId, int $schemaVersion): ?SyntheticIngestionWorkDefinition;
}
