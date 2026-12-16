<?php

declare(strict_types=1);

namespace App\ProviderGateway\QuotaManagement;

final readonly class SyntheticFixtureQuotaResolutionAuthorizer implements QuotaResolutionAuthorizer
{
    /**
     * @param list<string> $allowedEvidenceReferences Exact fixture references granted authority by the test.
     */
    public function __construct(private array $allowedEvidenceReferences)
    {
    }

    public function authorizes(
        QuotaResolutionEvidence $evidence,
        string $accountId,
        string $attemptId,
        array $persistedCandidateWindowIds,
    ): bool {
        $candidates = $evidence->candidateWindowIds;
        $persisted = $persistedCandidateWindowIds;
        sort($candidates);
        sort($persisted);

        return in_array($evidence->evidenceReference, $this->allowedEvidenceReferences, true)
            && $evidence->accountId === $accountId
            && $evidence->attemptId === $attemptId
            && $candidates === $persisted;
    }
}
