<?php

declare(strict_types=1);

use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Migration\Migration;

return new class extends Migration {
    public function up(ConnectionInterface $connection): void
    {
        $statements = [
            <<<'SQL'
CREATE TABLE rights_policies (
    rights_policy_id UUID PRIMARY KEY,
    provider_code TEXT NOT NULL,
    version TEXT NOT NULL,
    valid_from TIMESTAMPTZ NOT NULL,
    valid_to TIMESTAMPTZ,
    allowed_purposes JSONB NOT NULL DEFAULT '[]'::jsonb,
    evidence_ref TEXT NOT NULL,
    status TEXT NOT NULL CHECK (status IN ('synthetic_only', 'pending', 'active', 'revoked', 'expired')),
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (valid_to IS NULL OR valid_to > valid_from),
    CHECK (jsonb_typeof(allowed_purposes) = 'array'),
    UNIQUE (provider_code, version)
)
SQL,
            <<<'SQL'
CREATE FUNCTION reject_immutable_mutation() RETURNS trigger
LANGUAGE plpgsql AS $$
BEGIN
    RAISE EXCEPTION 'immutable evidence rows cannot be updated'
        USING ERRCODE = '55000';
END;
$$
SQL,
            <<<'SQL'
CREATE TABLE provenance_records (
    provenance_id UUID PRIMARY KEY,
    provider_code TEXT NOT NULL,
    source_operation TEXT NOT NULL,
    source_instrument_key TEXT,
    received_at TIMESTAMPTZ NOT NULL,
    ingested_at TIMESTAMPTZ NOT NULL,
    source_observed_at TIMESTAMPTZ,
    source_published_at TIMESTAMPTZ,
    mapping_version TEXT NOT NULL,
    normalization_version TEXT NOT NULL,
    rights_policy_id UUID NOT NULL REFERENCES rights_policies(rights_policy_id) ON DELETE RESTRICT,
    source_kind TEXT NOT NULL CHECK (source_kind IN ('provider', 'derived', 'synthetic')),
    verification_status TEXT NOT NULL CHECK (verification_status IN ('verified', 'unverified')),
    upstream_revision_ref TEXT,
    authorized_payload_ref TEXT,
    input_revision_set_id UUID,
    request_correlation_id TEXT,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (source_kind <> 'derived' OR input_revision_set_id IS NOT NULL)
)
SQL,
            <<<'SQL'
CREATE TRIGGER provenance_records_immutable
BEFORE UPDATE ON provenance_records
FOR EACH ROW EXECUTE FUNCTION reject_immutable_mutation()
SQL,
            <<<'SQL'
CREATE TABLE instruments (
    instrument_id UUID PRIMARY KEY,
    market TEXT NOT NULL,
    exchange_code TEXT NOT NULL,
    ticker TEXT NOT NULL,
    qualified_symbol TEXT NOT NULL,
    display_name TEXT NOT NULL,
    instrument_type TEXT NOT NULL,
    currency TEXT NOT NULL,
    exchange_timezone TEXT NOT NULL,
    listing_status TEXT NOT NULL CHECK (listing_status IN ('active', 'suspended', 'delisted', 'unknown')),
    coverage_status TEXT NOT NULL CHECK (coverage_status IN ('supported', 'unsupported', 'pending_verification')),
    valid_from DATE,
    valid_to DATE,
    provenance_id UUID NOT NULL REFERENCES provenance_records(provenance_id) ON DELETE RESTRICT,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (valid_to IS NULL OR valid_from IS NULL OR valid_to > valid_from)
)
SQL,
            <<<'SQL'
CREATE TABLE instrument_mappings (
    mapping_id UUID PRIMARY KEY,
    instrument_id UUID NOT NULL REFERENCES instruments(instrument_id) ON DELETE RESTRICT,
    provider_code TEXT NOT NULL,
    provider_symbol TEXT NOT NULL,
    valid_from DATE NOT NULL,
    valid_to DATE,
    mapping_version TEXT NOT NULL,
    verification_status TEXT NOT NULL CHECK (verification_status IN ('verified', 'unverified')),
    evidence_ref UUID NOT NULL REFERENCES provenance_records(provenance_id) ON DELETE RESTRICT,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (valid_to IS NULL OR valid_to > valid_from),
    UNIQUE (instrument_id, provider_code, provider_symbol, valid_from)
)
SQL,
            <<<'SQL'
CREATE FUNCTION enforce_verified_mapping_nonoverlap() RETURNS trigger
LANGUAGE plpgsql AS $$
BEGIN
    IF NEW.verification_status = 'verified' THEN
        PERFORM pg_advisory_xact_lock(hashtextextended(NEW.provider_code || chr(31) || NEW.provider_symbol, 0));
        IF EXISTS (
            SELECT 1
            FROM instrument_mappings existing
            WHERE existing.provider_code = NEW.provider_code
              AND existing.provider_symbol = NEW.provider_symbol
              AND existing.verification_status = 'verified'
              AND existing.mapping_id <> NEW.mapping_id
              AND daterange(existing.valid_from, existing.valid_to, '[)')
                  && daterange(NEW.valid_from, NEW.valid_to, '[)')
        ) THEN
            RAISE EXCEPTION 'verified provider mapping overlaps an existing effective interval'
                USING ERRCODE = '23P01';
        END IF;
    END IF;
    RETURN NEW;
END;
$$
SQL,
            <<<'SQL'
CREATE TRIGGER instrument_mappings_no_verified_overlap
BEFORE INSERT OR UPDATE OF instrument_id, provider_code, provider_symbol, valid_from, valid_to, verification_status
ON instrument_mappings
FOR EACH ROW EXECUTE FUNCTION enforce_verified_mapping_nonoverlap()
SQL,
            <<<'SQL'
CREATE TABLE trading_sessions (
    session_id UUID PRIMARY KEY,
    exchange_code TEXT NOT NULL,
    session_date DATE NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (exchange_code, session_date),
    UNIQUE (session_id, exchange_code)
)
SQL,
            <<<'SQL'
CREATE TABLE calendar_revisions (
    calendar_revision_id UUID PRIMARY KEY,
    session_id UUID NOT NULL,
    exchange_code TEXT NOT NULL,
    calendar_version TEXT NOT NULL,
    status TEXT NOT NULL CHECK (status IN ('scheduled', 'closed', 'holiday', 'cancelled', 'unknown')),
    opens_at TIMESTAMPTZ,
    closes_at TIMESTAMPTZ,
    provenance_id UUID NOT NULL REFERENCES provenance_records(provenance_id) ON DELETE RESTRICT,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (session_id, exchange_code) REFERENCES trading_sessions(session_id, exchange_code) ON DELETE RESTRICT,
    CHECK ((opens_at IS NULL AND closes_at IS NULL) OR (opens_at IS NOT NULL AND closes_at IS NOT NULL AND closes_at > opens_at)),
    UNIQUE (session_id, calendar_version),
    UNIQUE (session_id, calendar_revision_id)
)
SQL,
            <<<'SQL'
CREATE TABLE calendar_heads (
    session_id UUID PRIMARY KEY,
    calendar_revision_id UUID NOT NULL,
    generation BIGINT NOT NULL CHECK (generation > 0),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (session_id, calendar_revision_id) REFERENCES calendar_revisions(session_id, calendar_revision_id) ON DELETE RESTRICT
)
SQL,
            <<<'SQL'
CREATE TABLE universe_versions (
    universe_id UUID PRIMARY KEY,
    market TEXT NOT NULL,
    version TEXT NOT NULL,
    effective_from DATE NOT NULL,
    provenance_id UUID NOT NULL REFERENCES provenance_records(provenance_id) ON DELETE RESTRICT,
    approval_ref TEXT NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (market, version)
)
SQL,
            <<<'SQL'
CREATE TABLE universe_members (
    universe_id UUID NOT NULL REFERENCES universe_versions(universe_id) ON DELETE RESTRICT,
    instrument_id UUID NOT NULL REFERENCES instruments(instrument_id) ON DELETE RESTRICT,
    eligibility_basis_ref TEXT NOT NULL,
    PRIMARY KEY (universe_id, instrument_id)
)
SQL,
            <<<'SQL'
CREATE TABLE session_eligibility (
    universe_id UUID NOT NULL,
    calendar_revision_id UUID NOT NULL REFERENCES calendar_revisions(calendar_revision_id) ON DELETE RESTRICT,
    instrument_id UUID NOT NULL,
    status TEXT NOT NULL CHECK (status IN ('eligible', 'ineligible', 'unknown')),
    reason TEXT,
    PRIMARY KEY (universe_id, calendar_revision_id, instrument_id),
    FOREIGN KEY (universe_id, instrument_id) REFERENCES universe_members(universe_id, instrument_id) ON DELETE RESTRICT,
    CHECK ((status = 'unknown') OR reason IS NOT NULL OR status = 'eligible')
)
SQL,
            <<<'SQL'
CREATE TABLE observation_series (
    series_id UUID PRIMARY KEY,
    instrument_id UUID NOT NULL REFERENCES instruments(instrument_id) ON DELETE RESTRICT,
    provider_code TEXT NOT NULL,
    currency TEXT NOT NULL,
    volume_unit TEXT NOT NULL,
    price_adjustment_basis TEXT NOT NULL CHECK (price_adjustment_basis IN ('raw', 'adjusted', 'unknown')),
    volume_adjustment_basis TEXT NOT NULL CHECK (volume_adjustment_basis IN ('raw', 'adjusted', 'unknown')),
    session_basis TEXT NOT NULL,
    adjustment_method TEXT,
    adjustment_version TEXT,
    normalization_version TEXT NOT NULL,
    provenance_id UUID NOT NULL REFERENCES provenance_records(provenance_id) ON DELETE RESTRICT,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK ((price_adjustment_basis <> 'adjusted' AND volume_adjustment_basis <> 'adjusted') OR (adjustment_method IS NOT NULL AND adjustment_version IS NOT NULL)),
    UNIQUE NULLS NOT DISTINCT (
        instrument_id, provider_code, currency, volume_unit, price_adjustment_basis,
        volume_adjustment_basis, session_basis, adjustment_method, adjustment_version, normalization_version
    ),
    UNIQUE (series_id, currency, volume_unit)
)
SQL,
            <<<'SQL'
CREATE TRIGGER observation_series_immutable
BEFORE UPDATE ON observation_series
FOR EACH ROW EXECUTE FUNCTION reject_immutable_mutation()
SQL,
            <<<'SQL'
CREATE TABLE candles (
    candle_id UUID PRIMARY KEY,
    instrument_id UUID NOT NULL REFERENCES instruments(instrument_id) ON DELETE RESTRICT,
    session_id UUID NOT NULL REFERENCES trading_sessions(session_id) ON DELETE RESTRICT,
    timeframe TEXT NOT NULL,
    series_id UUID NOT NULL REFERENCES observation_series(series_id) ON DELETE RESTRICT,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (instrument_id, session_id, timeframe, series_id),
    UNIQUE (candle_id, series_id)
)
SQL,
            <<<'SQL'
CREATE TABLE candle_revisions (
    revision_id UUID PRIMARY KEY,
    candle_id UUID NOT NULL,
    series_id UUID NOT NULL,
    open NUMERIC NOT NULL,
    high NUMERIC NOT NULL,
    low NUMERIC NOT NULL,
    close NUMERIC NOT NULL,
    volume NUMERIC NOT NULL,
    currency TEXT NOT NULL,
    volume_unit TEXT NOT NULL,
    observed_at TIMESTAMPTZ NOT NULL,
    completion_status TEXT NOT NULL CHECK (completion_status IN ('completed', 'incomplete', 'unknown')),
    validation_status TEXT NOT NULL CHECK (validation_status IN ('valid', 'invalid', 'pending')),
    provenance_id UUID NOT NULL REFERENCES provenance_records(provenance_id) ON DELETE RESTRICT,
    supersedes_revision_id UUID,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (candle_id, series_id) REFERENCES candles(candle_id, series_id) ON DELETE RESTRICT,
    FOREIGN KEY (candle_id, supersedes_revision_id) REFERENCES candle_revisions(candle_id, revision_id) ON DELETE RESTRICT,
    CHECK (
        open > 0 AND high > 0 AND low > 0 AND close > 0 AND volume >= 0
        AND open NOT IN ('NaN'::numeric, 'Infinity'::numeric, '-Infinity'::numeric)
        AND high NOT IN ('NaN'::numeric, 'Infinity'::numeric, '-Infinity'::numeric)
        AND low NOT IN ('NaN'::numeric, 'Infinity'::numeric, '-Infinity'::numeric)
        AND close NOT IN ('NaN'::numeric, 'Infinity'::numeric, '-Infinity'::numeric)
        AND volume NOT IN ('NaN'::numeric, 'Infinity'::numeric, '-Infinity'::numeric)
    ),
    CHECK (high >= open AND high >= close AND high >= low AND low <= open AND low <= close),
    CHECK (validation_status <> 'valid' OR completion_status = 'completed'),
    UNIQUE (candle_id, revision_id)
)
SQL,
            <<<'SQL'
CREATE TRIGGER candle_revisions_immutable
BEFORE UPDATE ON candle_revisions
FOR EACH ROW EXECUTE FUNCTION reject_immutable_mutation()
SQL,
            <<<'SQL'
CREATE FUNCTION validate_canonical_candle_revision() RETURNS trigger
LANGUAGE plpgsql AS $$
DECLARE
    series_record observation_series%ROWTYPE;
    provenance_record provenance_records%ROWTYPE;
    policy_record rights_policies%ROWTYPE;
BEGIN
    IF NEW.validation_status = 'valid' THEN
        SELECT * INTO STRICT series_record
        FROM observation_series
        WHERE series_id = NEW.series_id;

        SELECT * INTO STRICT provenance_record
        FROM provenance_records
        WHERE provenance_id = NEW.provenance_id;

        SELECT * INTO STRICT policy_record
        FROM rights_policies
        WHERE rights_policy_id = provenance_record.rights_policy_id;

        IF NEW.completion_status <> 'completed'
            OR series_record.price_adjustment_basis = 'unknown'
            OR series_record.volume_adjustment_basis = 'unknown'
            OR series_record.volume_unit = 'unknown'
            OR NEW.currency <> series_record.currency
            OR NEW.volume_unit = 'unknown'
            OR NEW.volume_unit <> series_record.volume_unit
            OR provenance_record.verification_status <> 'verified'
            OR NOT (
                (provenance_record.source_kind = 'synthetic' AND policy_record.status = 'synthetic_only')
                OR (provenance_record.source_kind <> 'synthetic' AND policy_record.status = 'active')
            )
            OR policy_record.valid_from > CURRENT_TIMESTAMP
            OR (policy_record.valid_to IS NOT NULL AND policy_record.valid_to <= CURRENT_TIMESTAMP)
        THEN
            RAISE EXCEPTION 'candle revision lacks compatible verified basis, provenance, or current authority'
                USING ERRCODE = '23514';
        END IF;
    END IF;
    RETURN NEW;
END;
$$
SQL,
            <<<'SQL'
CREATE TRIGGER candle_revisions_validate_canonical
BEFORE INSERT ON candle_revisions
FOR EACH ROW EXECUTE FUNCTION validate_canonical_candle_revision()
SQL,
            <<<'SQL'
CREATE TABLE candle_heads (
    candle_id UUID PRIMARY KEY,
    revision_id UUID NOT NULL,
    generation BIGINT NOT NULL CHECK (generation > 0),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (candle_id, revision_id) REFERENCES candle_revisions(candle_id, revision_id) ON DELETE RESTRICT
)
SQL,
            <<<'SQL'
CREATE TABLE quote_snapshots (
    quote_id UUID PRIMARY KEY,
    instrument_id UUID NOT NULL REFERENCES instruments(instrument_id) ON DELETE RESTRICT,
    last_price NUMERIC NOT NULL CHECK (last_price > 0 AND last_price NOT IN ('NaN'::numeric, 'Infinity'::numeric, '-Infinity'::numeric)),
    currency TEXT NOT NULL,
    observed_at TIMESTAMPTZ,
    reference_price NUMERIC CHECK (reference_price IS NULL OR (reference_price > 0 AND reference_price NOT IN ('NaN'::numeric, 'Infinity'::numeric, '-Infinity'::numeric))),
    reference_session_id UUID REFERENCES trading_sessions(session_id) ON DELETE RESTRICT,
    change_amount NUMERIC CHECK (change_amount IS NULL OR change_amount NOT IN ('NaN'::numeric, 'Infinity'::numeric, '-Infinity'::numeric)),
    change_percent NUMERIC CHECK (change_percent IS NULL OR change_percent NOT IN ('NaN'::numeric, 'Infinity'::numeric, '-Infinity'::numeric)),
    provenance_id UUID NOT NULL REFERENCES provenance_records(provenance_id) ON DELETE RESTRICT,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (reference_price IS NULL OR reference_price > 0)
)
SQL,
            <<<'SQL'
CREATE TRIGGER quote_snapshots_immutable
BEFORE UPDATE ON quote_snapshots
FOR EACH ROW EXECUTE FUNCTION reject_immutable_mutation()
SQL,
            'CREATE INDEX instrument_mappings_instrument_idx ON instrument_mappings (instrument_id, valid_from, valid_to)',
            'CREATE INDEX calendar_revisions_version_idx ON calendar_revisions (calendar_version, session_id)',
            'CREATE INDEX universe_members_instrument_idx ON universe_members (instrument_id, universe_id)',
            'CREATE INDEX session_eligibility_calendar_idx ON session_eligibility (calendar_revision_id, status)',
            'CREATE INDEX candles_session_idx ON candles (session_id, instrument_id)',
            'CREATE INDEX candle_revisions_observed_idx ON candle_revisions (observed_at, candle_id)',
            'CREATE INDEX quote_snapshots_instrument_observed_idx ON quote_snapshots (instrument_id, observed_at DESC)',
        ];

        foreach ($statements as $statement) {
            try {
                $connection->execute($statement);
            } catch (Throwable $exception) {
                throw new RuntimeException($statement . "\n" . $exception->getMessage(), previous: $exception);
            }
        }
    }

    public function down(ConnectionInterface $connection): void
    {
        $statements = [
            'DROP TABLE quote_snapshots',
            'DROP TABLE candle_heads',
            'DROP TRIGGER candle_revisions_validate_canonical ON candle_revisions',
            'DROP TRIGGER candle_revisions_immutable ON candle_revisions',
            'DROP FUNCTION validate_canonical_candle_revision()',
            'DROP TABLE candle_revisions',
            'DROP TABLE candles',
            'DROP TRIGGER observation_series_immutable ON observation_series',
            'DROP TABLE observation_series',
            'DROP TABLE session_eligibility',
            'DROP TABLE universe_members',
            'DROP TABLE universe_versions',
            'DROP TABLE calendar_heads',
            'DROP TABLE calendar_revisions',
            'DROP TABLE trading_sessions',
            'DROP TRIGGER instrument_mappings_no_verified_overlap ON instrument_mappings',
            'DROP TABLE instrument_mappings',
            'DROP FUNCTION enforce_verified_mapping_nonoverlap()',
            'DROP TABLE instruments',
            'DROP TRIGGER provenance_records_immutable ON provenance_records',
            'DROP TABLE provenance_records',
            'DROP TABLE rights_policies',
            'DROP FUNCTION reject_immutable_mutation()',
        ];

        foreach ($statements as $statement) {
            $connection->execute($statement);
        }
    }
};
