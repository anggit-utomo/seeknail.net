<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

use InvalidArgumentException;

/**
 * Explicit allowlist used by isolated synthetic runs. Empty is the safe default.
 */
final readonly class RegisteredSyntheticIngestionWorkCatalog implements SyntheticIngestionWorkCatalogInterface
{
    /** @var array<string, SyntheticIngestionWorkDefinition> */
    private array $definitions;

    /**
     * @param array<string, SyntheticIngestionWorkDefinition> $definitions keyed by exact target ID
     */
    public function __construct(array $definitions)
    {
        foreach ($definitions as $targetId => $definition) {
            if ($targetId === ''
                || !$definition instanceof SyntheticIngestionWorkDefinition
                || $definition->providerSymbol !== $targetId
            ) {
                throw new InvalidArgumentException('Synthetic work catalog must be an exact target allowlist.');
            }
        }
        $this->definitions = $definitions;
    }

    public function resolve(string $targetId, int $schemaVersion): ?SyntheticIngestionWorkDefinition
    {
        if ($schemaVersion !== 1) {
            return null;
        }

        return $this->definitions[$targetId] ?? null;
    }
}
