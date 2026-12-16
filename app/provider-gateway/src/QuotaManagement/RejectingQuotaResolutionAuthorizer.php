<?php

declare(strict_types=1);

namespace App\ProviderGateway\QuotaManagement;

final readonly class RejectingQuotaResolutionAuthorizer implements QuotaResolutionAuthorizer
{
    public function authorizes(
        QuotaResolutionEvidence $evidence,
        string $accountId,
        string $attemptId,
        array $persistedCandidateWindowIds,
    ): bool {
        return false;
    }
}
