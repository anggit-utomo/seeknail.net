<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

use InvalidArgumentException;
use Marko\Config\ConfigRepositoryInterface;
use Marko\Queue\QueueConfig;

final readonly class BackgroundJobsPolicy
{
    public function __construct(
        public bool $enabled,
        public int $schedulerTickSeconds,
        public int $workerProcesses,
        public int $maximumProviderConcurrency,
        public int $bootstrapCohortSize,
        public int $claimLeaseSeconds,
        public int $leaseRenewalSeconds,
        public int $reconciliationTickSeconds,
        public int $outboxBatchSize,
        public int $scheduleCatchUpBatchSize,
        public int $providerMaximumAttempts,
        public int $providerInitialRetryDelaySeconds,
        public int $providerRetryMultiplier,
        public int $providerMaximumRetryDelaySeconds,
        public int $providerTimeoutSeconds,
        public int $logicalDeadlineSeconds,
        public int $workerTimeoutSeconds = 45,
        public int $cohortPacingSeconds = 60,
        public int $protectedMandatoryReserve = 1,
    ) {
        if (
            $schedulerTickSeconds < 1
            || $workerProcesses !== 1
            || $maximumProviderConcurrency !== 1
            || $bootstrapCohortSize < 1
            || $claimLeaseSeconds <= $workerTimeoutSeconds
            || $leaseRenewalSeconds < 1
            || $leaseRenewalSeconds >= $claimLeaseSeconds
            || $reconciliationTickSeconds < 1
            || $outboxBatchSize < 1
            || $scheduleCatchUpBatchSize < 1
            || $providerMaximumAttempts < 1
            || $providerInitialRetryDelaySeconds < 1
            || $providerRetryMultiplier < 1
            || $providerMaximumRetryDelaySeconds < $providerInitialRetryDelaySeconds
            || $providerTimeoutSeconds < 1
            || $providerTimeoutSeconds >= $workerTimeoutSeconds
            || $logicalDeadlineSeconds <= $providerTimeoutSeconds
            || $cohortPacingSeconds < 1
            || $protectedMandatoryReserve < 1
            || $protectedMandatoryReserve > $bootstrapCohortSize
        ) {
            throw new InvalidArgumentException('Background job policy violates its configured bounds.');
        }
    }

    public static function developmentDefaults(): self
    {
        return new self(
            enabled: false,
            schedulerTickSeconds: 60,
            workerProcesses: 1,
            maximumProviderConcurrency: 1,
            bootstrapCohortSize: 10,
            claimLeaseSeconds: 60,
            leaseRenewalSeconds: 15,
            reconciliationTickSeconds: 60,
            outboxBatchSize: 20,
            scheduleCatchUpBatchSize: 20,
            providerMaximumAttempts: 3,
            providerInitialRetryDelaySeconds: 5,
            providerRetryMultiplier: 2,
            providerMaximumRetryDelaySeconds: 60,
            providerTimeoutSeconds: 15,
            logicalDeadlineSeconds: 300,
            cohortPacingSeconds: 60,
            protectedMandatoryReserve: 1,
        );
    }

    public static function fromConfig(ConfigRepositoryInterface $config): self
    {
        return new self(
            enabled: $config->getBool('background_jobs.enabled'),
            schedulerTickSeconds: $config->getInt('background_jobs.scheduler_tick_seconds'),
            workerProcesses: $config->getInt('background_jobs.worker_processes'),
            maximumProviderConcurrency: $config->getInt('background_jobs.maximum_provider_concurrency'),
            bootstrapCohortSize: $config->getInt('background_jobs.bootstrap_cohort_size'),
            claimLeaseSeconds: $config->getInt('background_jobs.claim_lease_seconds'),
            leaseRenewalSeconds: $config->getInt('background_jobs.lease_renewal_seconds'),
            reconciliationTickSeconds: $config->getInt('background_jobs.reconciliation_tick_seconds'),
            outboxBatchSize: $config->getInt('background_jobs.outbox_batch_size'),
            scheduleCatchUpBatchSize: $config->getInt('background_jobs.schedule_catch_up_batch_size'),
            providerMaximumAttempts: $config->getInt('background_jobs.provider_maximum_attempts'),
            providerInitialRetryDelaySeconds: $config->getInt('background_jobs.provider_initial_retry_delay_seconds'),
            providerRetryMultiplier: $config->getInt('background_jobs.provider_retry_multiplier'),
            providerMaximumRetryDelaySeconds: $config->getInt('background_jobs.provider_maximum_retry_delay_seconds'),
            providerTimeoutSeconds: $config->getInt('background_jobs.provider_timeout_seconds'),
            logicalDeadlineSeconds: $config->getInt('background_jobs.logical_deadline_seconds'),
            cohortPacingSeconds: $config->getInt('background_jobs.cohort_pacing_seconds'),
            protectedMandatoryReserve: $config->getInt('background_jobs.protected_mandatory_reserve'),
        );
    }

    /**
     * Marko owns the transport reservation. Its fixed expiry must exceed the
     * application claim and its worker execution timeout must fit inside that claim.
     */
    public function assertMarkoQueueCompatible(QueueConfig $queueConfig): void
    {
        $transportReservation = $queueConfig->retryAfter($queueConfig->queue());
        if (
            $this->workerTimeoutSeconds >= $this->claimLeaseSeconds
            || $this->claimLeaseSeconds >= $transportReservation
            || $this->providerTimeoutSeconds >= $this->workerTimeoutSeconds
        ) {
            throw new InvalidArgumentException(
                'Marko queue reservation, worker timeout, and application lease are incompatible.',
            );
        }
    }
}
