<?php

declare(strict_types=1);

use Marko\Config\Env;

return [
    // The implementation is inert by default; these values describe only the
    // explicitly authorized synthetic development profile.
    'enabled' => Env::bool('BACKGROUND_JOBS_ENABLED', false),
    'scheduler_tick_seconds' => Env::int('BACKGROUND_JOBS_TICK_SECONDS', 60, min: 60),
    'worker_processes' => Env::int('BACKGROUND_JOBS_WORKERS', 1, min: 1, max: 1),
    'maximum_provider_concurrency' => Env::int('BACKGROUND_JOBS_PROVIDER_CONCURRENCY', 1, min: 1, max: 1),
    'bootstrap_cohort_size' => Env::int('BACKGROUND_JOBS_COHORT_SIZE', 10, min: 1, max: 10),
    'claim_lease_seconds' => Env::int('BACKGROUND_JOBS_LEASE_SECONDS', 60, min: 60),
    'lease_renewal_seconds' => Env::int('BACKGROUND_JOBS_LEASE_RENEWAL_SECONDS', 15, min: 15),
    'reconciliation_tick_seconds' => Env::int('BACKGROUND_JOBS_RECONCILIATION_SECONDS', 60, min: 60),
    'outbox_batch_size' => Env::int('BACKGROUND_JOBS_OUTBOX_BATCH', 20, min: 1, max: 20),
    'schedule_catch_up_batch_size' => Env::int('BACKGROUND_JOBS_CATCH_UP_BATCH', 20, min: 1, max: 20),
    'provider_maximum_attempts' => Env::int('BACKGROUND_JOBS_PROVIDER_MAX_ATTEMPTS', 3, min: 1, max: 3),
    'provider_initial_retry_delay_seconds' => Env::int('BACKGROUND_JOBS_RETRY_INITIAL_SECONDS', 5, min: 5),
    'provider_retry_multiplier' => Env::int('BACKGROUND_JOBS_RETRY_MULTIPLIER', 2, min: 2),
    'provider_maximum_retry_delay_seconds' => Env::int('BACKGROUND_JOBS_RETRY_MAX_SECONDS', 60, min: 60),
    'provider_timeout_seconds' => Env::int('BACKGROUND_JOBS_PROVIDER_TIMEOUT_SECONDS', 15, min: 15, max: 15),
    'logical_deadline_seconds' => Env::int('BACKGROUND_JOBS_DEADLINE_SECONDS', 300, min: 300),
    'cohort_pacing_seconds' => Env::int('BACKGROUND_JOBS_COHORT_PACING_SECONDS', 60, min: 1, max: 3600),
    'protected_mandatory_reserve' => Env::int('BACKGROUND_JOBS_MANDATORY_RESERVE', 1, min: 1, max: 10),
];
