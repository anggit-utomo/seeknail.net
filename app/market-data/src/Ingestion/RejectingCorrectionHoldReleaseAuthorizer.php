<?php

declare(strict_types=1);

namespace App\MarketData\Ingestion;

final readonly class RejectingCorrectionHoldReleaseAuthorizer implements CorrectionHoldReleaseAuthorizerInterface
{
    public function mayRelease(
        string $correctionId,
        int $currentGeneration,
        string $authorityRef,
        string $evidenceRef,
        string $actorRef,
    ): bool {
        return false;
    }
}
