<?php

declare(strict_types=1);

use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Migration\Migration;

return new class extends Migration {
    public function up(ConnectionInterface $connection): void
    {
        foreach ([
            <<<'SQL'
CREATE TABLE work_intents (
    work_id UUID PRIMARY KEY,
    logical_key TEXT NOT NULL,
    job_type TEXT NOT NULL,
    target_id TEXT NOT NULL,
    generation BIGINT NOT NULL CHECK (generation > 0),
    schema_version INTEGER NOT NULL CHECK (schema_version > 0),
    correlation_id TEXT,
    state TEXT NOT NULL CHECK (state IN ('pending', 'running', 'retry_wait', 'reconcile', 'completed', 'failed', 'cancelled')),
    available_at TIMESTAMPTZ NOT NULL,
    deadline_at TIMESTAMPTZ NOT NULL,
    external_attempt_limit INTEGER NOT NULL DEFAULT 3 CHECK (external_attempt_limit > 0),
    external_attempts INTEGER NOT NULL DEFAULT 0 CHECK (external_attempts >= 0),
    deferrals INTEGER NOT NULL DEFAULT 0 CHECK (deferrals >= 0),
    lease_owner UUID,
    lease_token UUID,
    lease_generation BIGINT NOT NULL DEFAULT 0 CHECK (lease_generation >= 0),
    lease_until TIMESTAMPTZ,
    outcome_code TEXT,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMPTZ,
    UNIQUE (logical_key, generation),
    CHECK (deadline_at > created_at),
    CHECK (
        (state = 'running' AND lease_owner IS NOT NULL AND lease_token IS NOT NULL AND lease_until IS NOT NULL)
        OR (state <> 'running' AND lease_owner IS NULL AND lease_token IS NULL AND lease_until IS NULL)
    )
)
SQL,
            'CREATE INDEX work_intents_ready_idx ON work_intents (state, available_at, work_id)',
            'CREATE INDEX work_intents_expired_lease_idx ON work_intents (lease_until) WHERE state = \'running\'',
            <<<'SQL'
CREATE TABLE work_attempts (
    attempt_id UUID PRIMARY KEY,
    work_id UUID NOT NULL REFERENCES work_intents(work_id) ON DELETE RESTRICT,
    attempt_number INTEGER NOT NULL CHECK (attempt_number > 0),
    attempt_kind TEXT NOT NULL CHECK (attempt_kind IN ('execution', 'provider')),
    state TEXT NOT NULL CHECK (state IN ('authorized', 'dispatched', 'settled', 'deferred', 'failed', 'ambiguous')),
    quota_attempt_id UUID,
    reason_code TEXT,
    started_at TIMESTAMPTZ NOT NULL,
    finished_at TIMESTAMPTZ,
    available_at TIMESTAMPTZ,
    CHECK (finished_at IS NULL OR finished_at >= started_at)
)
SQL,
            'CREATE INDEX work_attempts_work_idx ON work_attempts (work_id, attempt_number)',
            <<<'SQL'
CREATE TABLE outbox_records (
    outbox_id UUID PRIMARY KEY,
    work_id UUID NOT NULL REFERENCES work_intents(work_id) ON DELETE RESTRICT,
    generation BIGINT NOT NULL CHECK (generation > 0),
    delivery_number INTEGER NOT NULL CHECK (delivery_number > 0),
    event_type TEXT NOT NULL,
    state TEXT NOT NULL CHECK (state IN ('pending', 'leased', 'delivered')),
    available_at TIMESTAMPTZ NOT NULL,
    lease_token UUID,
    lease_until TIMESTAMPTZ,
    transport_job_id VARCHAR(36),
    attempts INTEGER NOT NULL DEFAULT 0 CHECK (attempts >= 0),
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    delivered_at TIMESTAMPTZ,
    UNIQUE (work_id, generation, delivery_number),
    CHECK (
        (state = 'leased' AND lease_token IS NOT NULL AND lease_until IS NOT NULL)
        OR (state <> 'leased' AND lease_token IS NULL AND lease_until IS NULL)
    )
)
SQL,
            'CREATE INDEX outbox_ready_idx ON outbox_records (state, available_at, outbox_id)',
            <<<'SQL'
CREATE TABLE schedule_claims (
    occurrence_id UUID PRIMARY KEY,
    schedule_key TEXT NOT NULL,
    schedule_version TEXT NOT NULL,
    due_at TIMESTAMPTZ NOT NULL,
    target_key TEXT NOT NULL,
    target_generation BIGINT NOT NULL CHECK (target_generation > 0),
    work_id UUID REFERENCES work_intents(work_id) ON DELETE RESTRICT,
    state TEXT NOT NULL CHECK (state IN ('claimed', 'materialized', 'skipped')),
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (schedule_key, schedule_version, due_at, target_key)
)
SQL,
            'CREATE INDEX schedule_claims_due_idx ON schedule_claims (schedule_key, due_at, state)',
            <<<'SQL'
CREATE TABLE ingestion_checkpoints (
    checkpoint_key TEXT PRIMARY KEY,
    high_water_session DATE,
    generation BIGINT NOT NULL DEFAULT 0 CHECK (generation >= 0),
    last_work_id UUID REFERENCES work_intents(work_id) ON DELETE RESTRICT,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
)
SQL,
            <<<'SQL'
CREATE TABLE ingestion_gaps (
    gap_id UUID PRIMARY KEY,
    checkpoint_key TEXT NOT NULL REFERENCES ingestion_checkpoints(checkpoint_key) ON DELETE RESTRICT,
    session_date DATE NOT NULL,
    state TEXT NOT NULL CHECK (state IN ('expected', 'deferred', 'repairing', 'resolved', 'unavailable')),
    logical_key TEXT NOT NULL UNIQUE,
    reason_code TEXT,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (checkpoint_key, session_date)
)
SQL,
            <<<'SQL'
CREATE TABLE ingestion_correction_handoffs (
    correction_id UUID PRIMARY KEY,
    correction_key TEXT NOT NULL UNIQUE,
    source_work_id UUID NOT NULL REFERENCES work_intents(work_id) ON DELETE RESTRICT,
    instrument_id UUID NOT NULL REFERENCES instruments(instrument_id) ON DELETE RESTRICT,
    series_id UUID NOT NULL REFERENCES observation_series(series_id) ON DELETE RESTRICT,
    session_date DATE NOT NULL,
    target_generation BIGINT NOT NULL CHECK (target_generation > 0),
    state TEXT NOT NULL CHECK (state IN ('pending', 'reconciling', 'reconciled', 'blocked')),
    reason_code TEXT NOT NULL,
    resolution_authority_ref TEXT,
    resolution_evidence_ref TEXT,
    resolved_by TEXT,
    resolved_at TIMESTAMPTZ,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (source_work_id, instrument_id, series_id, session_date),
    CHECK (
        (state = 'reconciled'
            AND resolution_authority_ref IS NOT NULL
            AND resolution_evidence_ref IS NOT NULL
            AND resolved_by IS NOT NULL
            AND resolved_at IS NOT NULL)
        OR (state <> 'reconciled'
            AND resolution_authority_ref IS NULL
            AND resolution_evidence_ref IS NULL
            AND resolved_by IS NULL
            AND resolved_at IS NULL)
    )
)
SQL,
            'CREATE INDEX ingestion_correction_handoffs_pending_idx ON ingestion_correction_handoffs (state, created_at)',
            <<<'SQL'
CREATE TABLE ingestion_scope_authority (
    instrument_id UUID NOT NULL REFERENCES instruments(instrument_id) ON DELETE RESTRICT,
    series_id UUID NOT NULL REFERENCES observation_series(series_id) ON DELETE RESTRICT,
    generation BIGINT NOT NULL DEFAULT 1 CHECK (generation > 0),
    held BOOLEAN NOT NULL DEFAULT FALSE,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (instrument_id, series_id)
)
SQL,
            <<<'SQL'
CREATE TABLE quarantine_cases (
    quarantine_id UUID PRIMARY KEY,
    case_key TEXT NOT NULL UNIQUE,
    subject_ref TEXT NOT NULL,
    provider_code TEXT NOT NULL,
    endpoint TEXT NOT NULL,
    run_id TEXT,
    mapping_version TEXT,
    policy_version TEXT NOT NULL,
    check_ids JSONB NOT NULL,
    reason_codes JSONB NOT NULL,
    affected_scope JSONB NOT NULL,
    disposition TEXT NOT NULL CHECK (disposition IN ('open', 'deferred', 'resolved', 'rejected')),
    actor_ref TEXT NOT NULL,
    discovered_at TIMESTAMPTZ NOT NULL,
    resolution_ref TEXT,
    resolved_at TIMESTAMPTZ,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (jsonb_typeof(check_ids) = 'array'),
    CHECK (jsonb_typeof(reason_codes) = 'array'),
    CHECK (jsonb_typeof(affected_scope) = 'object'),
    CHECK (
        (disposition = 'resolved' AND resolution_ref IS NOT NULL AND resolved_at IS NOT NULL)
        OR (disposition <> 'resolved' AND resolved_at IS NULL)
    )
)
SQL,
            'CREATE INDEX quarantine_cases_open_idx ON quarantine_cases (disposition, discovered_at)',
            <<<'SQL'
CREATE TABLE quarantine_resolution_evidence (
    resolution_id UUID PRIMARY KEY,
    quarantine_id UUID NOT NULL REFERENCES quarantine_cases(quarantine_id) ON DELETE RESTRICT,
    authority_ref TEXT NOT NULL,
    evidence_ref TEXT NOT NULL,
    actor_ref TEXT NOT NULL,
    disposition TEXT NOT NULL CHECK (disposition IN ('verified_valid', 'remain_quarantined', 'discard_permitted')),
    policy_version TEXT NOT NULL,
    canonical_revision_id UUID REFERENCES candle_revisions(revision_id) ON DELETE RESTRICT,
    created_at TIMESTAMPTZ NOT NULL,
    UNIQUE (quarantine_id, evidence_ref),
    CHECK (
        (disposition = 'verified_valid' AND canonical_revision_id IS NOT NULL)
        OR (disposition <> 'verified_valid' AND canonical_revision_id IS NULL)
    )
)
SQL,
            <<<'SQL'
CREATE TABLE work_holds (
    hold_id UUID PRIMARY KEY,
    scope_key TEXT NOT NULL,
    generation BIGINT NOT NULL CHECK (generation > 0),
    reason_code TEXT NOT NULL,
    state TEXT NOT NULL CHECK (state IN ('active', 'released')),
    created_by TEXT NOT NULL,
    created_at TIMESTAMPTZ NOT NULL,
    released_by TEXT,
    released_at TIMESTAMPTZ,
    resolution_ref TEXT,
    CHECK (
        (state = 'active' AND released_by IS NULL AND released_at IS NULL AND resolution_ref IS NULL)
        OR (state = 'released' AND released_by IS NOT NULL AND released_at IS NOT NULL AND resolution_ref IS NOT NULL)
    )
)
SQL,
            'CREATE INDEX work_holds_active_scope_idx ON work_holds (scope_key, generation) WHERE state = \'active\'',
            <<<'SQL'
CREATE TABLE workload_scope_manifests (
    scope_id UUID PRIMARY KEY,
    scope_key TEXT NOT NULL UNIQUE,
    scope_version TEXT NOT NULL,
    work_class TEXT NOT NULL CHECK (work_class IN ('mandatory', 'optional')),
    state TEXT NOT NULL CHECK (state IN ('active', 'suspended', 'completed')),
    scope_hash TEXT NOT NULL,
    target_count INTEGER NOT NULL CHECK (target_count > 0),
    next_target_ordinal INTEGER NOT NULL DEFAULT 0 CHECK (next_target_ordinal >= 0),
    next_cohort_at TIMESTAMPTZ NOT NULL,
    created_at TIMESTAMPTZ NOT NULL,
    updated_at TIMESTAMPTZ NOT NULL,
    CHECK (next_target_ordinal <= target_count),
    CHECK (state <> 'completed' OR next_target_ordinal = target_count),
    CHECK (work_class <> 'mandatory' OR state <> 'suspended')
)
SQL,
            <<<'SQL'
CREATE FUNCTION protect_workload_scope_identity() RETURNS trigger
LANGUAGE plpgsql AS $$
BEGIN
    IF NEW.scope_key <> OLD.scope_key
        OR NEW.scope_version <> OLD.scope_version
        OR NEW.work_class <> OLD.work_class
        OR NEW.scope_hash <> OLD.scope_hash
        OR NEW.target_count <> OLD.target_count
    THEN
        RAISE EXCEPTION 'frozen workload scope identity is immutable'
            USING ERRCODE = '55000';
    END IF;

    RETURN NEW;
END;
$$
SQL,
            <<<'SQL'
CREATE TRIGGER workload_scope_identity_immutable
BEFORE UPDATE ON workload_scope_manifests
FOR EACH ROW EXECUTE FUNCTION protect_workload_scope_identity()
SQL,
            <<<'SQL'
CREATE TABLE workload_scope_targets (
    scope_id UUID NOT NULL REFERENCES workload_scope_manifests(scope_id) ON DELETE RESTRICT,
    target_ordinal INTEGER NOT NULL CHECK (target_ordinal >= 0),
    target_key TEXT NOT NULL,
    job_type TEXT NOT NULL,
    target_generation BIGINT NOT NULL CHECK (target_generation > 0),
    PRIMARY KEY (scope_id, target_ordinal),
    UNIQUE (scope_id, target_key)
)
SQL,
            <<<'SQL'
CREATE TRIGGER workload_scope_targets_immutable
BEFORE UPDATE OR DELETE ON workload_scope_targets
FOR EACH ROW EXECUTE FUNCTION reject_immutable_mutation()
SQL,
        ] as $statement) {
            $connection->execute($statement);
        }
    }

    public function down(ConnectionInterface $connection): void
    {
        foreach ([
            'DROP TABLE workload_scope_targets',
            'DROP TABLE workload_scope_manifests',
            'DROP FUNCTION protect_workload_scope_identity()',
            'DROP TABLE work_holds',
            'DROP TABLE quarantine_resolution_evidence',
            'DROP TABLE quarantine_cases',
            'DROP TABLE ingestion_scope_authority',
            'DROP TABLE ingestion_correction_handoffs',
            'DROP TABLE ingestion_gaps',
            'DROP TABLE ingestion_checkpoints',
            'DROP TABLE schedule_claims',
            'DROP TABLE outbox_records',
            'DROP TABLE work_attempts',
            'DROP TABLE work_intents',
        ] as $statement) {
            $connection->execute($statement);
        }
    }
};
