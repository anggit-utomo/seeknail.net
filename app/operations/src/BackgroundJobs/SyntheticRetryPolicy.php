<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Deterministic development policy. These values are not production policy.
 */
final readonly class SyntheticRetryPolicy
{
    public function __construct(
        private int $maximumExternalAttempts,
        private int $initialDelaySeconds,
        private int $multiplier,
        private int $maximumDelaySeconds,
        public int $providerTimeoutSeconds,
        public int $logicalDeadlineSeconds,
    ) {
        if (
            $maximumExternalAttempts < 1
            || $initialDelaySeconds < 1
            || $multiplier < 1
            || $maximumDelaySeconds < $initialDelaySeconds
            || $providerTimeoutSeconds < 1
            || $logicalDeadlineSeconds <= $providerTimeoutSeconds
        ) {
            throw new InvalidArgumentException('Synthetic retry policy bounds are invalid.');
        }
    }

    public static function developmentDefaults(): self
    {
        return new self(
            maximumExternalAttempts: 3,
            initialDelaySeconds: 5,
            multiplier: 2,
            maximumDelaySeconds: 60,
            providerTimeoutSeconds: 15,
            logicalDeadlineSeconds: 300,
        );
    }

    public function decide(
        RetryFailure $failure,
        int $externalAttemptsStarted,
        int $priorDeferrals,
        DateTimeImmutable $now,
        DateTimeImmutable $deadline,
        ?int $retryAfterSeconds = null,
    ): RetryDecision {
        if ($externalAttemptsStarted < 0 || $priorDeferrals < 0 || $deadline <= $now) {
            throw new InvalidArgumentException('Retry state must be non-negative and before its deadline.');
        }

        if ($failure === RetryFailure::ACCOUNTING_UNAVAILABLE) {
            return new RetryDecision(RetryDisposition::BLOCKED, null, false, 'ACCOUNTING_AUTHORITY_UNAVAILABLE');
        }
        if ($failure === RetryFailure::AMBIGUOUS_DISPATCH) {
            return new RetryDecision(RetryDisposition::RECONCILE, null, false, 'DISPATCH_OUTCOME_AMBIGUOUS');
        }
        if ($failure === RetryFailure::PERMANENT) {
            return new RetryDecision(RetryDisposition::FAILED, null, false, 'PERMANENT_PROVIDER_FAILURE');
        }
        if (
            $failure !== RetryFailure::QUOTA_DEFERRED
            && $externalAttemptsStarted >= $this->maximumExternalAttempts
        ) {
            return new RetryDecision(RetryDisposition::FAILED, null, false, 'EXTERNAL_ATTEMPT_BUDGET_EXHAUSTED');
        }

        $fallback = $this->fallbackDelay(
            $failure === RetryFailure::QUOTA_DEFERRED ? $priorDeferrals : max(0, $externalAttemptsStarted - 1),
        );
        $delay = $failure === RetryFailure::RATE_LIMITED && $retryAfterSeconds !== null && $retryAfterSeconds >= 0
            ? max($fallback, $retryAfterSeconds)
            : $fallback;
        $availableAt = $now->setTimestamp($now->getTimestamp() + $delay);

        if ($availableAt >= $deadline) {
            return new RetryDecision(
                RetryDisposition::FAILED,
                null,
                false,
                'RETRY_WOULD_EXCEED_LOGICAL_DEADLINE',
            );
        }

        return new RetryDecision(
            RetryDisposition::DEFER,
            $availableAt,
            $failure !== RetryFailure::QUOTA_DEFERRED,
            $failure === RetryFailure::QUOTA_DEFERRED ? 'QUOTA_DEFERRED' : 'RETRYABLE_PROVIDER_FAILURE',
        );
    }

    private function fallbackDelay(int $retryIndex): int
    {
        $delay = $this->initialDelaySeconds;
        for ($index = 0; $index < $retryIndex && $delay < $this->maximumDelaySeconds; $index++) {
            $delay = min($this->maximumDelaySeconds, $delay * $this->multiplier);
        }

        return $delay;
    }
}
