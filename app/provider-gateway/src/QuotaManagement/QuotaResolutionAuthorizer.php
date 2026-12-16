<?php

declare(strict_types=1);

namespace App\ProviderGateway\QuotaManagement;

interface QuotaResolutionAuthorizer
{
    /**
     * Synthetic fixture authorization only. Production resolution authority is intentionally absent.
     *
     * @param list<string> $persistedCandidateWindowIds
     */
    public function authorizes(
        QuotaResolutionEvidence $evidence,
        string $accountId,
        string $attemptId,
        array $persistedCandidateWindowIds,
    ): bool;
}
