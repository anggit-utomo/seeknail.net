<?php

declare(strict_types=1);

namespace App\MarketData\Ingestion;

final readonly class RejectingQuarantineResolutionAuthorizer implements QuarantineResolutionAuthorizerInterface
{
    public function authorizes(
        string $quarantineId,
        string $authorityRef,
        string $evidenceRef,
        string $actorRef,
        string $resolutionRef,
        string $evidenceDisposition,
        string $policyVersion,
    ): bool {
        return false;
    }
}
