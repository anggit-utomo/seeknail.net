<?php

declare(strict_types=1);

namespace App\MarketData\Ingestion;

final readonly class SyntheticFixtureQuarantineResolutionAuthorizer implements QuarantineResolutionAuthorizerInterface
{
    /**
     * @param list<array{
     *   quarantine_id: string,
     *   authority_ref: string,
     *   evidence_ref: string,
     *   actor_ref: string,
     *   resolution_ref: string,
     *   disposition: string,
     *   policy_version: string
     * }> $grants Exact, fixture-local resolution grants.
     */
    public function __construct(private array $grants)
    {
    }

    public function authorizes(
        string $quarantineId,
        string $authorityRef,
        string $evidenceRef,
        string $actorRef,
        string $resolutionRef,
        string $evidenceDisposition,
        string $policyVersion,
    ): bool {
        foreach ($this->grants as $grant) {
            if (
                $grant['quarantine_id'] === $quarantineId
                && $grant['authority_ref'] === $authorityRef
                && $grant['evidence_ref'] === $evidenceRef
                && $grant['actor_ref'] === $actorRef
                && $grant['resolution_ref'] === $resolutionRef
                && $grant['disposition'] === $evidenceDisposition
                && $grant['policy_version'] === $policyVersion
            ) {
                return true;
            }
        }

        return false;
    }
}
