<?php

declare(strict_types=1);

use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Migration\Migration;

return new class extends Migration {
    public function up(ConnectionInterface $connection): void
    {
        foreach ([
            <<<'SQL'
ALTER TABLE quota_configurations
    ADD COLUMN maximum_dispatch_duration_seconds INTEGER NOT NULL DEFAULT 0
        CHECK (maximum_dispatch_duration_seconds >= 0)
SQL,
            <<<'SQL'
ALTER TABLE quota_windows
    ADD CONSTRAINT quota_windows_account_window_unique UNIQUE (account_id, window_id)
SQL,
            <<<'SQL'
ALTER TABLE quota_windows
    ADD CONSTRAINT quota_windows_configuration_account_fk
    FOREIGN KEY (configuration_id, account_id)
    REFERENCES quota_configurations(configuration_id, account_id)
    ON DELETE RESTRICT
SQL,
            <<<'SQL'
ALTER TABLE quota_attempts
    ADD CONSTRAINT quota_attempts_configuration_account_fk
    FOREIGN KEY (configuration_id, account_id)
    REFERENCES quota_configurations(configuration_id, account_id)
    ON DELETE RESTRICT
SQL,
            <<<'SQL'
ALTER TABLE quota_reservations
    ADD COLUMN account_id UUID
SQL,
            <<<'SQL'
UPDATE quota_reservations r
SET account_id = a.account_id
FROM quota_attempts a
WHERE a.attempt_id = r.attempt_id
SQL,
            <<<'SQL'
ALTER TABLE quota_reservations
    ALTER COLUMN account_id SET NOT NULL
SQL,
            <<<'SQL'
ALTER TABLE quota_reservations
    ADD CONSTRAINT quota_reservations_account_attempt_fk
    FOREIGN KEY (account_id, attempt_id)
    REFERENCES quota_attempts(account_id, attempt_id)
    ON DELETE RESTRICT
SQL,
            <<<'SQL'
ALTER TABLE quota_reservations
    ADD CONSTRAINT quota_reservations_account_window_fk
    FOREIGN KEY (account_id, window_id)
    REFERENCES quota_windows(account_id, window_id)
    ON DELETE RESTRICT
SQL,
            <<<'SQL'
ALTER TABLE quota_rate_events
    ADD CONSTRAINT quota_rate_events_account_attempt_fk
    FOREIGN KEY (account_id, attempt_id)
    REFERENCES quota_attempts(account_id, attempt_id)
    ON DELETE RESTRICT
SQL,
            <<<'SQL'
ALTER TABLE quota_observations
    ADD CONSTRAINT quota_observations_account_attempt_fk
    FOREIGN KEY (account_id, attempt_id)
    REFERENCES quota_attempts(account_id, attempt_id)
    ON DELETE RESTRICT
SQL,
            <<<'SQL'
CREATE UNIQUE INDEX quota_observations_unattached_fingerprint_unique
    ON quota_observations (account_id, source_kind, observation_fingerprint)
    WHERE attempt_id IS NULL
SQL,
            <<<'SQL'
CREATE TABLE quota_configuration_period_windows (
    account_id UUID NOT NULL,
    configuration_id UUID NOT NULL,
    window_id UUID NOT NULL,
    starts_at TIMESTAMPTZ NOT NULL,
    ends_at TIMESTAMPTZ NOT NULL,
    limit_state TEXT NOT NULL CHECK (limit_state IN ('known', 'verified_uncapped', 'unknown')),
    provider_limit BIGINT,
    internal_limit BIGINT NOT NULL CHECK (internal_limit > 0),
    protected_reserve BIGINT NOT NULL CHECK (protected_reserve >= 0),
    PRIMARY KEY (configuration_id, starts_at),
    UNIQUE (account_id, window_id),
    UNIQUE (window_id),
    CHECK (ends_at > starts_at),
    CHECK (protected_reserve <= internal_limit),
    CHECK (provider_limit IS NULL OR provider_limit > 0),
    CHECK (
        (limit_state = 'known' AND provider_limit IS NOT NULL AND protected_reserve <= provider_limit)
        OR (limit_state <> 'known' AND provider_limit IS NULL)
    ),
    FOREIGN KEY (configuration_id, account_id)
        REFERENCES quota_configurations(configuration_id, account_id)
        ON DELETE RESTRICT
)
SQL,
            <<<'SQL'
CREATE TABLE quota_resolution_evidence (
    evidence_id UUID PRIMARY KEY,
    account_id UUID NOT NULL,
    attempt_id UUID NOT NULL,
    disposition TEXT NOT NULL CHECK (disposition IN ('confirmed_charge', 'proven_no_charge')),
    evidence_reference TEXT NOT NULL,
    issued_at TIMESTAMPTZ NOT NULL,
    recorded_at TIMESTAMPTZ NOT NULL,
    UNIQUE (evidence_id, account_id),
    UNIQUE (attempt_id, evidence_reference),
    FOREIGN KEY (account_id, attempt_id)
        REFERENCES quota_attempts(account_id, attempt_id)
        ON DELETE RESTRICT
)
SQL,
            <<<'SQL'
CREATE TABLE quota_resolution_windows (
    evidence_id UUID NOT NULL,
    account_id UUID NOT NULL,
    window_id UUID NOT NULL,
    role TEXT NOT NULL CHECK (role IN ('candidate', 'charged')),
    PRIMARY KEY (evidence_id, window_id, role),
    FOREIGN KEY (evidence_id, account_id)
        REFERENCES quota_resolution_evidence(evidence_id, account_id)
        ON DELETE RESTRICT,
    FOREIGN KEY (account_id, window_id)
        REFERENCES quota_windows(account_id, window_id)
        ON DELETE RESTRICT
)
SQL,
        ] as $statement) {
            $connection->execute($statement);
        }

        $connection->execute(
            <<<'SQL'
INSERT INTO quota_configuration_period_windows (
    account_id, configuration_id, window_id, starts_at, ends_at,
    limit_state, provider_limit, internal_limit, protected_reserve
)
SELECT c.account_id, c.configuration_id,
       md5(c.configuration_id::text || ':period:' || c.period_starts_at::text)::uuid,
       c.period_starts_at, c.period_ends_at, c.period_limit_state, c.period_limit,
       c.period_internal_limit, c.period_reserve
FROM quota_configurations c
SQL,
        );
    }

    public function down(ConnectionInterface $connection): void
    {
        foreach ([
            'DROP TABLE quota_resolution_windows',
            'DROP TABLE quota_resolution_evidence',
            'DROP TABLE quota_configuration_period_windows',
            'DROP INDEX quota_observations_unattached_fingerprint_unique',
            'ALTER TABLE quota_observations DROP CONSTRAINT quota_observations_account_attempt_fk',
            'ALTER TABLE quota_rate_events DROP CONSTRAINT quota_rate_events_account_attempt_fk',
            'ALTER TABLE quota_reservations DROP CONSTRAINT quota_reservations_account_window_fk',
            'ALTER TABLE quota_reservations DROP CONSTRAINT quota_reservations_account_attempt_fk',
            'ALTER TABLE quota_reservations DROP COLUMN account_id',
            'ALTER TABLE quota_attempts DROP CONSTRAINT quota_attempts_configuration_account_fk',
            'ALTER TABLE quota_windows DROP CONSTRAINT quota_windows_configuration_account_fk',
            'ALTER TABLE quota_windows DROP CONSTRAINT quota_windows_account_window_unique',
            'ALTER TABLE quota_configurations DROP COLUMN maximum_dispatch_duration_seconds',
        ] as $statement) {
            $connection->execute($statement);
        }
    }
};
