<?php

declare(strict_types=1);

namespace App\ProviderGateway\QuotaManagement;

use DateTimeImmutable;
use InvalidArgumentException;

final readonly class QuotaResolutionEvidence
{
    /**
     * @param list<string> $candidateWindowIds Every window held as potential exposure for this attempt.
     * @param list<string> $chargedWindowIds One daily and one period window for confirmed charge; empty for no charge.
     */
    public function __construct(
        public string $accountId,
        public string $attemptId,
        public QuotaResolutionDisposition $disposition,
        public array $candidateWindowIds,
        public array $chargedWindowIds,
        public string $evidenceReference,
        public DateTimeImmutable $issuedAt,
    ) {
        if ($evidenceReference === ''
            || preg_match('/\Asynthetic-fixture:[a-f0-9-]{36}\z/', $evidenceReference) !== 1
            || $issuedAt->getOffset() !== 0
        ) {
            throw new InvalidArgumentException('Quota resolution requires explicitly scoped synthetic fixture evidence.');
        }
        if (count(array_unique($candidateWindowIds)) !== count($candidateWindowIds)
            || count(array_unique($chargedWindowIds)) !== count($chargedWindowIds)
            || array_diff($chargedWindowIds, $candidateWindowIds) !== []
            || ($disposition === QuotaResolutionDisposition::PROVEN_NO_CHARGE && $chargedWindowIds !== [])
            || ($disposition === QuotaResolutionDisposition::CONFIRMED_CHARGE && count($chargedWindowIds) < 2)
        ) {
            throw new InvalidArgumentException('Quota resolution window attribution is inconsistent.');
        }
    }
}
