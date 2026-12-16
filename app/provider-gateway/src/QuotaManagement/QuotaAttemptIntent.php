<?php

declare(strict_types=1);

namespace App\ProviderGateway\QuotaManagement;

use InvalidArgumentException;

final readonly class QuotaAttemptIntent
{
    public function __construct(
        public string $accountId,
        public string $attemptId,
        public string $operation,
        public string $logicalJobId,
        public string $requestFingerprint,
    ) {
        foreach ([$accountId, $attemptId] as $id) {
            if (preg_match('/\A[0-9a-f]{8}-[0-9a-f]{4}-[1-8][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}\z/i', $id) !== 1) {
                throw new InvalidArgumentException('Quota attempt and account identities must be UUIDs.');
            }
        }
        if ($operation === '' || $logicalJobId === ''
            || preg_match('/\A[0-9a-f]{64}\z/', $requestFingerprint) !== 1
        ) {
            throw new InvalidArgumentException('Quota attempt intent requires an operation, logical job, and SHA-256 fingerprint.');
        }
    }
}
