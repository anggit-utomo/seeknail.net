<?php

declare(strict_types=1);

namespace App\MarketData\Ingestion;

/**
 * Explicit synthetic-test authority; never suitable for operational configuration.
 */
final readonly class SyntheticFixtureCorrectionHoldReleaseAuthorizer implements CorrectionHoldReleaseAuthorizerInterface
{
    public function mayRelease(
        string $correctionId,
        int $currentGeneration,
        string $authorityRef,
        string $evidenceRef,
        string $actorRef,
    ): bool {
        return $correctionId !== ''
            && $currentGeneration > 1
            && $authorityRef === 'fixture:independent-correction-review'
            && $evidenceRef === 'fixture:correction-reconciled'
            && $actorRef === 'fixture:independent-reviewer';
    }
}
