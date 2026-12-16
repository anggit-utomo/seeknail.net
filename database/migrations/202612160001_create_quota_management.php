<?php

declare(strict_types=1);

use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Migration\Migration;

return new class extends Migration {
    public function up(ConnectionInterface $connection): void
    {
        $statements = [
            <<<'SQL'
CREATE TABLE quota_accounts (
    account_id UUID PRIMARY KEY,
    provider_code TEXT NOT NULL,
    account_scope_id TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'active'
        CHECK (status IN ('active', 'blocked', 'unknown')),
    active_configuration_id UUID,
    blocked_until TIMESTAMPTZ,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (provider_code, account_scope_id),
    UNIQUE (account_id, provider_code)
)
SQL,
            <<<'SQL'
CREATE TABLE quota_configurations (
    configuration_id UUID PRIMARY KEY,
    account_id UUID NOT NULL REFERENCES quota_accounts(account_id) ON DELETE RESTRICT,
    version TEXT NOT NULL,
    state TEXT NOT NULL CHECK (state IN ('active', 'unknown', 'disabled')),
    effective_at TIMESTAMPTZ NOT NULL,
    daily_limit_state TEXT NOT NULL
        CHECK (daily_limit_state IN ('known', 'verified_uncapped', 'unknown')),
    daily_limit BIGINT,
    daily_internal_limit BIGINT NOT NULL CHECK (daily_internal_limit > 0),
    daily_reserve BIGINT NOT NULL DEFAULT 0 CHECK (daily_reserve >= 0),
    daily_reset_timezone TEXT NOT NULL CHECK (daily_reset_timezone = 'UTC'),
    period_limit_state TEXT NOT NULL
        CHECK (period_limit_state IN ('known', 'verified_uncapped', 'unknown')),
    period_limit BIGINT,
    period_internal_limit BIGINT NOT NULL CHECK (period_internal_limit > 0),
    period_reserve BIGINT NOT NULL DEFAULT 0 CHECK (period_reserve >= 0),
    period_starts_at TIMESTAMPTZ NOT NULL,
    period_ends_at TIMESTAMPTZ NOT NULL,
    rate_limit_state TEXT NOT NULL CHECK (rate_limit_state IN ('known', 'unknown')),
    rate_limit BIGINT NOT NULL CHECK (rate_limit > 0),
    rate_window_seconds INTEGER NOT NULL CHECK (rate_window_seconds > 0),
    rate_policy TEXT NOT NULL CHECK (rate_policy = 'sliding'),
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (period_ends_at > period_starts_at),
    CHECK (daily_limit IS NULL OR daily_limit > 0),
    CHECK (period_limit IS NULL OR period_limit > 0),
    CHECK (daily_reserve <= daily_internal_limit),
    CHECK (period_reserve <= period_internal_limit),
    CHECK (
        (daily_limit_state = 'known' AND daily_limit IS NOT NULL AND daily_reserve <= daily_limit)
        OR (daily_limit_state <> 'known' AND daily_limit IS NULL)
    ),
    CHECK (
        (period_limit_state = 'known' AND period_limit IS NOT NULL AND period_reserve <= period_limit)
        OR (period_limit_state <> 'known' AND period_limit IS NULL)
    ),
    UNIQUE (account_id, version),
    UNIQUE (configuration_id, account_id)
)
SQL,
            <<<'SQL'
ALTER TABLE quota_accounts
    ADD CONSTRAINT quota_accounts_active_configuration_fk
    FOREIGN KEY (active_configuration_id, account_id)
    REFERENCES quota_configurations(configuration_id, account_id)
    ON DELETE RESTRICT
SQL,
            <<<'SQL'
CREATE TABLE quota_endpoint_weights (
    configuration_id UUID NOT NULL
        REFERENCES quota_configurations(configuration_id) ON DELETE RESTRICT,
    operation TEXT NOT NULL,
    weight_state TEXT NOT NULL CHECK (weight_state IN ('known', 'unknown')),
    maximum_charge BIGINT,
    PRIMARY KEY (configuration_id, operation),
    CHECK (
        (weight_state = 'known' AND maximum_charge IS NOT NULL AND maximum_charge > 0)
        OR (weight_state = 'unknown' AND maximum_charge IS NULL)
    )
)
SQL,
            <<<'SQL'
CREATE TABLE quota_windows (
    window_id UUID PRIMARY KEY,
    account_id UUID NOT NULL REFERENCES quota_accounts(account_id) ON DELETE RESTRICT,
    configuration_id UUID NOT NULL REFERENCES quota_configurations(configuration_id) ON DELETE RESTRICT,
    window_kind TEXT NOT NULL CHECK (window_kind IN ('daily', 'period')),
    starts_at TIMESTAMPTZ NOT NULL,
    ends_at TIMESTAMPTZ NOT NULL,
    limit_state TEXT NOT NULL CHECK (limit_state IN ('known', 'verified_uncapped')),
    capacity BIGINT NOT NULL CHECK (capacity > 0),
    protected_reserve BIGINT NOT NULL CHECK (protected_reserve >= 0),
    reserved_units BIGINT NOT NULL DEFAULT 0 CHECK (reserved_units >= 0),
    potential_units BIGINT NOT NULL DEFAULT 0 CHECK (potential_units >= 0),
    consumed_units BIGINT NOT NULL DEFAULT 0 CHECK (consumed_units >= 0),
    provider_remaining_floor BIGINT CHECK (provider_remaining_floor >= 0),
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (ends_at > starts_at),
    CHECK (protected_reserve <= capacity),
    UNIQUE (account_id, window_kind, starts_at, ends_at)
)
SQL,
            <<<'SQL'
CREATE TABLE quota_attempts (
    attempt_id UUID PRIMARY KEY,
    account_id UUID NOT NULL REFERENCES quota_accounts(account_id) ON DELETE RESTRICT,
    configuration_id UUID REFERENCES quota_configurations(configuration_id) ON DELETE RESTRICT,
    operation TEXT NOT NULL,
    logical_job_id TEXT NOT NULL,
    request_fingerprint CHAR(64) NOT NULL,
    maximum_charge BIGINT,
    state TEXT NOT NULL CHECK (state IN (
        'request_intent', 'reserved', 'dispatch_authorized',
        'confirmed', 'uncertain', 'released', 'blocked', 'deferred'
    )),
    outcome_code TEXT,
    dispatch_generation BIGINT NOT NULL DEFAULT 0 CHECK (dispatch_generation >= 0),
    dispatch_token UUID,
    created_at TIMESTAMPTZ NOT NULL,
    updated_at TIMESTAMPTZ NOT NULL,
    dispatched_at TIMESTAMPTZ,
    completed_at TIMESTAMPTZ,
    response_status SMALLINT CHECK (response_status BETWEEN 100 AND 599),
    provider_error_kind TEXT,
    resolution_evidence_ref TEXT,
    source_kind TEXT NOT NULL DEFAULT 'seeknail'
        CHECK (source_kind IN ('seeknail', 'external_account')),
    UNIQUE (account_id, attempt_id),
    CHECK (request_fingerprint ~ '^[0-9a-f]{64}$'),
    CHECK (
        (state = 'dispatch_authorized' AND dispatch_token IS NOT NULL AND dispatched_at IS NOT NULL)
        OR (state <> 'dispatch_authorized')
    )
)
SQL,
            <<<'SQL'
CREATE TABLE quota_reservations (
    attempt_id UUID NOT NULL REFERENCES quota_attempts(attempt_id) ON DELETE RESTRICT,
    window_id UUID NOT NULL REFERENCES quota_windows(window_id) ON DELETE RESTRICT,
    amount BIGINT NOT NULL CHECK (amount > 0),
    state TEXT NOT NULL CHECK (state IN ('reserved', 'potential', 'confirmed', 'released')),
    created_at TIMESTAMPTZ NOT NULL,
    updated_at TIMESTAMPTZ NOT NULL,
    PRIMARY KEY (attempt_id, window_id)
)
SQL,
            <<<'SQL'
CREATE TABLE quota_rate_events (
    attempt_id UUID PRIMARY KEY REFERENCES quota_attempts(attempt_id) ON DELETE RESTRICT,
    account_id UUID NOT NULL REFERENCES quota_accounts(account_id) ON DELETE RESTRICT,
    event_at TIMESTAMPTZ NOT NULL,
    state TEXT NOT NULL CHECK (state IN ('reserved', 'counted', 'released')),
    created_at TIMESTAMPTZ NOT NULL,
    updated_at TIMESTAMPTZ NOT NULL
)
SQL,
            <<<'SQL'
CREATE INDEX quota_rate_events_window_idx
    ON quota_rate_events (account_id, event_at)
    WHERE state IN ('reserved', 'counted')
SQL,
            <<<'SQL'
CREATE TABLE quota_observations (
    observation_id UUID PRIMARY KEY,
    account_id UUID NOT NULL REFERENCES quota_accounts(account_id) ON DELETE RESTRICT,
    attempt_id UUID REFERENCES quota_attempts(attempt_id) ON DELETE RESTRICT,
    observation_fingerprint CHAR(64) NOT NULL,
    observed_at TIMESTAMPTZ NOT NULL,
    response_status SMALLINT CHECK (response_status BETWEEN 100 AND 599),
    source_kind TEXT NOT NULL
        CHECK (source_kind IN ('provider_response', 'provider_exception', 'synthetic_external')),
    charge_confidence TEXT NOT NULL CHECK (
        charge_confidence IN ('confirmed', 'potential', 'not_charged', 'unknown')
    ),
    daily_header_state TEXT NOT NULL CHECK (daily_header_state IN ('absent', 'valid', 'malformed')),
    daily_remaining BIGINT CHECK (daily_remaining >= 0),
    period_header_state TEXT NOT NULL CHECK (period_header_state IN ('absent', 'valid', 'malformed')),
    period_remaining BIGINT CHECK (period_remaining >= 0),
    retry_after_state TEXT NOT NULL CHECK (retry_after_state IN ('absent', 'valid', 'malformed')),
    retry_after_seconds BIGINT CHECK (retry_after_seconds >= 0),
    provider_error_kind TEXT,
    UNIQUE (attempt_id, observation_fingerprint),
    CHECK (observation_fingerprint ~ '^[0-9a-f]{64}$'),
    CHECK ((daily_header_state = 'valid') = (daily_remaining IS NOT NULL)),
    CHECK ((period_header_state = 'valid') = (period_remaining IS NOT NULL)),
    CHECK ((retry_after_state = 'valid') = (retry_after_seconds IS NOT NULL))
)
SQL,
        ];

        foreach ($statements as $statement) {
            $connection->execute($statement);
        }
    }

    public function down(ConnectionInterface $connection): void
    {
        foreach ([
            'DROP TABLE quota_observations',
            'DROP TABLE quota_rate_events',
            'DROP TABLE quota_reservations',
            'DROP TABLE quota_attempts',
            'DROP TABLE quota_windows',
            'DROP TABLE quota_endpoint_weights',
            'ALTER TABLE quota_accounts DROP CONSTRAINT quota_accounts_active_configuration_fk',
            'DROP TABLE quota_configurations',
            'DROP TABLE quota_accounts',
        ] as $statement) {
            $connection->execute($statement);
        }
    }
};
