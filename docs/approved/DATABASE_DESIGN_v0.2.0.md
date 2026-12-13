---
project: Seeknail
document: DATABASE_DESIGN
artifact: '030'
version: 0.2.0
status: draft
last_updated: 2026-12-13
dependencies:
  SYSTEM_ARCHITECTURE: 0.3.0
  TECH_STACK: 0.2.0
  ADR-001: 1.0.0
  ADR-001_RECONCILIATION_AUDIT: 0.1.0
  DATA_DICTIONARY: 0.2.0
  EVENT_LIFECYCLE: 0.1.0
  INDICATOR_SPEC: 0.2.0
  API_QUOTA_STRATEGY: 0.2.0
  DATA_INGESTION: 0.2.0
  FUNCTIONAL_REQUIREMENTS: 0.3.0
  NON_FUNCTIONAL_REQUIREMENTS: 0.2.0
  SUCCESS_METRICS: 0.3.0
  PRODUCT_ROADMAP: 0.2.0
  DATABASE_DESIGN: 0.1.0
  BACKGROUND_JOBS: 0.2.0
  EVENT_ENGINE_SPEC: 0.2.0
  EVENT_CATALOG: 0.2.0
  DATA_QUALITY: 0.2.0
  DEPLOYMENT: 0.3.0
  OBSERVABILITY: 0.1.0
  J0_OWNER_POLICY_DECISIONS: 0.1.0
  M00_FINAL_DOCUMENTATION_AUDIT: 0.1.0
  BRAND_GUIDELINES: 0.4.0
  API_DESIGN: 0.3.0
  SECURITY: 0.3.0
  INFORMATION_ARCHITECTURE: 0.3.0
  DESIGN_SYSTEM: 0.3.0
  PAGE_SPECIFICATIONS: 0.3.0
  WIREFRAMES: 0.3.0
  PRD: 0.3.0
  FEATURE_MATRIX: 0.3.0
  USER_JOURNEYS: 0.3.0
  ADR-002: 0.1.0
  ADR-003: 0.1.0
  ADR-004: 0.1.0
  ADR-005: 0.1.0
  ADR-006: 0.1.0
  ADR-007: 0.1.0
  ADR-008: 0.1.0
  ADR-009: 0.1.0
  ADR-010: 0.1.0
---
# Seeknail — Database Design

**Find patterns, not predictions.** | seeknail.net

## 1. Authority and scope

Artifact 030 follows approval of 028 v0.2.0 and 029 v0.1.0. This is a proposed PostgreSQL physical design specification, not executable DDL, Marko entities or a migration. PostgreSQL is durable authority; Marko database queue is selected; Redis is optional disposable cache. Marko release, PHP runtime, database major version and driver behavior remain unverified. M00 and M01 must both be accepted and explicit owner authorization obtained before production implementation. Bounded feasibility work requires separate authorization; external release has independent legal, rights, security and acceptance gates.

## 2. Physical conventions

Propose one database with module-owned tables and explicit prefixes or schemas; use prefixes initially if Marko discovery cannot reliably support schemas. The names below are conceptual physical names, not framework-owned table contracts. Use UUID primary keys for domain identities and immutable revisions, bigint nonnegative counts and generations, text codes with CHECK constraints or referenced registries, date for exchange-local sessions, timestamptz for instants, bytea for ciphertext and keyed digests, boolean for genuine binary facts, JSONB only for versioned bounded structured metadata. All required fields are NOT NULL unless explicitly conditional; optional absence is NULL, never zero or empty-string substitution. Every FK targets an immutable identity or exact revision as appropriate. Use RESTRICT by default for evidence; explicit authorized deletion workflows, not broad cascades. Use UTC instants and Asia/Jakarta presentation; never derive exchange calendar from weekdays. Use deterministic ordinal collation for canonical symbol/event code ordering. UUID order is a stable final tie-break, not a time surrogate.

NUM-BASIC-v1: use unconstrained PostgreSQL NUMERIC initially for exact finite decimal operands, with explicit validated digit/exponent bounds to be established from provider contracts and runtime capacity. Reject NaN and infinities explicitly; never use REAL, DOUBLE PRECISION or money for condition operands. Avoid NUMERIC(p,s) rounding on input. PHP adapter must preserve numeric lexemes before any float conversion; PDO/Marko hydration, serialization and exact library operations require CV validation. Nonterminating ratios retain exact numerator and positive denominator, with separate 34 significant digit half-even representation; PostgreSQL division defaults are not the normative rounding implementation. Display rounding never affects detection. No epsilon or silent overflow/underflow.

## 3. Module ownership and table notation

Each row below gives proposed table(s), principal fields beyond primary key, and key constraints. `ref` denotes a foreign key, `UQ` uniqueness. Common immutable revision metadata includes provenance, created_at, supersedes reference where applicable; mutable heads include generation and updated_at. Exact column names of Marko-owned tables are deferred to tagged package inspection. Cross-module mutations use application services and reviewed transactions; no unrestricted admin SQL or hidden plugins that alter evidence. Separate migration, web, worker, scheduler, backup and restricted operations privileges; no public database port. Physical role matrix belongs to SECURITY.

## 4. Instrument registry and source authority

| Table | Principal columns | Constraints / purpose |
|---|---|---|
| instruments (DD-01) | market, exchange_code, ticker, qualified_symbol, display_name, instrument_type, currency, exchange_timezone, listing_status, coverage_status, validity, provenance_id | Stable identity; ticker reuse never merges identities |
| instrument_mappings (DD-02) | instrument_id, provider_code, provider_symbol, valid_from/to, mapping_version, verification_status, evidence_ref | No overlapping verified mapping for same provider symbol; effective-dated aliases |
| trading_sessions (DD-03) | exchange_code, session_date | UQ exchange/date; stable session identity |
| calendar_revisions | session_id, calendar_version, status, opens_at, closes_at, provenance_id | UQ session/version; verified open/close ordering; calendar head versioned |
| universe_versions | market, version, effective_from, provenance_id, approval_ref | Immutable approved universe |
| universe_members | universe_id, instrument_id, eligibility_basis_ref | UQ universe/instrument |
| session_eligibility | universe_id, calendar_revision_id, instrument_id, status, reason | UQ universe/calendar revision/instrument; unknown not silently eligible |
| rights_policies | provider_code, version, effective interval, allowed purposes, evidence_ref, status | Versioned authority for collection, retention, display, derivation, transfer; default deny |
| provenance_records (DD-15) | provider_code, source_operation, source_instrument_key, received_at, ingested_at, source_observed_at?, source_published_at?, mapping_version, normalization_version, rights_policy_ref, source_kind, verification_status, upstream_revision_ref?, authorized_payload_ref?, input_revision_set_id?, correlation_id? | No secrets or user identifiers; raw payload only if authorized |

Use exclusion constraints on verified effective date ranges where supported, or serialized mapping mutation with overlap checks; validate extension availability before selecting mechanism. No inferred universe completeness from search. Calendar revisions do not rewrite historical manifest membership. Rights authority changes must invalidate affected publication and processing independently of cache TTL.

## 5. Market observations

| Table | Principal columns | Constraints / purpose |
|---|---|---|
| observation_series (DD-05) | instrument_id, provider_code, currency, volume_unit, price_adjustment_basis, volume_adjustment_basis, session_basis, adjustment_method/version?, normalization_version, provenance_id | Immutable compatible basis; unknown != raw |
| candles (DD-04 identity) | instrument_id, session_id, timeframe, series_id | UQ instrument/session/timeframe/series |
| candle_revisions | candle_id, open, high, low, close, volume, currency, volume_unit, observed_at, completion_status, validation_status, provenance_id, supersedes_revision_id? | Positive prices; high >= open/close/low; low <= open/close; volume >= 0; finite exact values; canonical rows require verified basis/time |
| candle_heads | candle_id, revision_id, generation | PK candle_id; composite FK ensures revision belongs to candle |
| quote_snapshots (DD-06) | instrument_id, last_price, currency, observed_at?, reference_price?, reference_session_id?, change_amount?, change_percent?, provenance_id | Immutable; missing time/reference remains NULL; comparison basis validated before use |
| observation_diagnostics | attempt_id, affected_scope, reason, sanitized metadata, received_at, disposition | Restricted quarantine; no canonical promotion without validation |
| freshness_assessments (DD-16) | subject reference, policy_version, assessed_at, status, last_valid_observed_at?, expected_available_at?, reason? | Independent freshness axis |
| coverage_snapshots (DD-07) | market, universe_version, timeframe, session_id, expected_count?, valid_count?, missing_count?, invalid_count?, pending_count?, assessed_at, policy_version, status | Known counts sum to expected; unknown denominator NULL; zero expected ratio N/A |
| pulse_contexts (DD-23) | universe_version, expected_subset_ref, assessed_at, comparison_basis_ref, expected_count?, positive_count?, negative_count?, unchanged_count?, unavailable_count?, freshness_policy_ref | Known counts sum; provenance links and per-instrument disposition; no full-market claim |

Use typed link tables for provenance and assessment subjects, not unchecked polymorphic IDs; where generic audit references are unavoidable, retain validated subject type and opaque ID without assuming FK existence after lawful deletion. Partial or invalid source values remain diagnostic, not valid canonical candles. No synthetic fills. Current quote selection requires verified ordering and rights, not latest receipt alone. B0 chart reads cannot use quote snapshots as completed candles.

## 6. Conditional provider observations

B1 schema contracts are reserved here; do not deploy optional collection or activate rules by creating tables. `provider_indicator_contracts` stores immutable verified methodology, parameters, components, units, session/finality, revisions, rights and approval. `parameter_sets` stores versioned typed parameters and canonical digest. `provider_indicator_values` identity is instrument/series/session/timeframe/contract/parameter set/component; `provider_indicator_revisions` stores exact value?, unit?, observed_at?, completion, validation, availability, reason?, provenance and supersedes; `provider_indicator_heads` selects one current revision. Available valid observations require verified values and units. RSI range 0–100 only under verified contract; MACD negative and zero values are valid where contract permits. No local indicator columns, warmup or recursive state.

DD-08 `breadth_snapshots` holds market, coverage, observed_at, comparison basis, advancing/declining/unchanged/comparable counts and provenance; sum equals comparable. DD-09 `mover_snapshots` and `mover_entries` hold market, coverage, observed_at, metric, basis, direction, provenance and instrument/value/unit/rank/reference session. Unique snapshot/instrument; rank positive, tie policy deferred. These are optional provider context, not desirability ratings. No successful provider payload established for these groups.

## 7. Rules, manifest and evidence

| Table | Principal columns | Constraints / purpose |
|---|---|---|
| event_rules (DD-11) | event_type, rule_version, timeframe, parameter_set_id, methodology_ref, required_input_spec_ref, effective_from/to, status | UQ event_type/version/timeframe; immutable methodology |
| rule_activations | rule_id, scope, effective interval, approval_ref, provider_contract_ref?, generation | No competing active version for same scope/session; B1 disabled by default |
| evaluation_manifests (DD-21) | version, universe_version, calendar_version, activation_policy_ref, session_id, frozen_at, provenance_ref, expected_count | Frozen before evaluation; no retrospective shrink |
| manifest_entries | manifest_id, instrument_id, session_id, timeframe, rule_id, rule_version, eligibility_basis_ref | UQ manifest/instrument/session/timeframe/rule version; enforce rule and session consistency |
| manifest_exclusions | manifest_id, instrument_id, rule_id?, reason, eligibility_ref | Explicit excluded scope; not counted as expected |
| input_revision_sets (DD-20) | method_version, series_basis_ref, canonical_digest, created_at | Immutable ordered input set; digest is accelerator, not sole equality proof |
| input_candle_refs / input_indicator_refs | input_set_id, ordinal, role, exact_revision_id, session_id, unit, conversion_version? | Typed FKs; unique ordinal across set via common slot registry |
| input_missing_slots | input_set_id, ordinal, expected_session_id, role, reason | No invented revision; common slot registry enforces one occupant |
| derived_observations / derived_revisions (DD-20) | measurement_code, instrument/session?, method_version, parameter_set_id, input_set_id, unit?, outcome, value?, numerator?, denominator?, computed_at, provenance_id, supersedes? | Available requires value and verified unit; ratio denominator positive; no score |
| rule_evaluations (DD-12) | entry_id, generation, input_set_id?, outcome, unavailable_reason?, evaluated_at | Valid match/nonmatch requires exact inputs; unavailable requires reason; UQ accepted entry/generation |
| event_evidence (DD-14) | evaluation_id, input_set_id, rule_version, parameter_set_id, methodology_ref, lookback_sessions?, template_version, limitations | UQ evaluation; required for matched result |
| evidence_measurements / evidence_comparisons | evidence_id, ordinal, typed operands, units, source kind, method/version, operator/result | Typed revision/derived references; exact operands and lineage |
| evidence_extrema_sessions | evidence_id, measurement_code, session_id, ordinal | All tied prior extrema in chronological order |

B0 requires 21 compatible completed eligible daily bars; prior 20 exclude current, no skipped gaps. EVT-001 compares 20V > 2S with S > 0; EVT-002 close > prior maximum high; EVT-003 close < prior minimum low. Equality is nonmatch; missing required inputs unavailable. B1 uses verified adjacent eligible provider values only. A01 exact arithmetic and A02 all ties govern. No proprietary score, RARITY-v1, advice or independent financial indicator. Validate complete evidence and nonempty provenance before commit; cross-row completeness is transaction/service invariant, not claimed as a simple CHECK.

## 8. Lifecycle and publication

| Table | Principal columns | Constraints / purpose |
|---|---|---|
| technical_events | instrument_id, timeframe, session_id, event_type, rule_version, rule_id, detected_at | UQ instrument/timeframe/session/type/version; original detected_at immutable |
| event_revisions | event_id, evaluation_id, evidence_id?, status, observed_at, revised_at?, supersedes_revision_id?, revision_reason? | Confirmed/corrected require matched evidence; retracted requires valid nonmatch; same-event predecessor |
| event_heads | event_id, event_revision_id, generation | PK event_id; composite FK prevents cross-event head |
| publication_slots | instrument_id, timeframe, session_id, event_type, selected_event_id?, selected_revision_id?, generation, published_at? | UQ slot key excluding rule version; composite identity checks; one selected revision |
| publication_holds | slot_id, hold_type, reason, opened_at, resolved_at?, actor_ref, audit_ref | Independent concurrent holds; resolving one never clears another |
| correction_records (DD-19) | affected subject/revisions, reason, discovered_at, applied_at?, actor_ref, correlation_id, impact_scope_ref, status | Authorized history and containment |
| correction_impacts | correction_id, entry_id, target_generation, disposition | UQ correction/entry/generation; includes prior nonmatches |

Event identity and selection slot are distinct. Eligibility, suspension, withholding and actual publication are distinct from lifecycle. No provisional events. Current head must be confirmed/corrected, selected, authorized and free of blocking holds to appear in active feeds. Direct details enforce same authority. Retraction and reinstatement append revisions; reinstatement is corrected with same event ID. Unavailable after invalidation suspends, not retracts. Equivalent replay does not append revision; changed lineage does. Prospective activation does not silently replace history. Explicit historical migration fences old selection and preserves original denominator.

## 9. Durable work, transactions and fencing

`evaluation_targets` (DD-22) has PK entry_id, current generation, accepted_evaluation_id?, state, input_set_id?, readiness_at?, current_claim_token?, lease_until?. `evaluation_attempts` records work_id, entry_id, attempt_id, generation, claim token, state, start/end, sanitized failure, correlation and result ref. Running counts as pending. `work_intents` stores unique logical idempotency key, work type, target ID, generation, available_at, state, attempts and sanitized outcome. `outbox_records` stores durable intent ref, delivery state, attempt count and timestamps. `schedule_claims` unique schedule/version/due occurrence; durable ownership and fencing. Marko queue tables are transport-owned, not a substitute for these domain records; inspect actual package migrations before mapping. If same-transaction enqueue cannot be demonstrated, use transactional outbox plus reconciler. No claim of exactly-once transport.

Proposed transaction protocol:
1. Ingestion validates authorized inputs, locks relevant authority and canonical head, writes immutable revision and advances head; durable evaluation intent in same transaction. Credible invalidation first commits hold and generation advance; unknown impact conservatively holds wider scope.
2. Worker claims current target using atomic update or row lock, records token and bounded lease, then evaluates outside long database transactions against pinned exact revisions.
3. Commit locks target and relevant authority rows; compare current input, manifest/activation, publication generation, claim token and rights. Reject stale or unauthorized work. Insert accepted evaluation, evidence, event revision/head and publication intent atomically; acknowledge only after commit.
4. Publication transaction rechecks head, slot, current generations, holds, rights and audience. Record actual publication time only on success. Reads join current authoritative visibility; cached candidates cannot bypass it.
5. Reconciliation recovers missing intents, expired claims and duplicate delivery; stale claim cannot commit after reassignment. Correction impact own + next 20 eligible sessions for B0, own + next crossing for B1 plus wider provider revisions; calendar/basis changes may expand scope.

Use short READ COMMITTED transactions with explicit row locks and compare-and-set predicates; use SERIALIZABLE with bounded retry where predicate invariants cannot otherwise be enforced. Establish deterministic lock order across authority, targets, heads and slots; validate deadlock handling. Never hold DB locks across upstream HTTP or SMTP. Generation counters never wrap or reset within authority epoch; restore introduces new fenced epoch and reconciles current external authority. Snapshot read pagination cannot override a later hold: recheck current authority at response construction and invalidate stale cursor; already delivered data cannot be recalled.

## 10. Provider quota and ingestion ledger

| Table | Principal columns | Constraints / purpose |
|---|---|---|
| ingestion_attempts (DD-17) | provider, operation, correlation, start/end?, outcome, sanitized_error?, mapping_version, scope_ref | HTTP success separate from usable response |
| quota_observations (DD-18) | provider, observed_at, daily_remaining?, period_remaining?, retry_after_seconds?, window statuses, provenance | Unknown distinct from uncapped; headers not limits |
| quota_policies | provider/account scope, version, verified charge model, limits, reserve, reset evidence, approval | Unknown blocks normal dispatch |
| quota_windows | policy_id, window identity, verified start/end?, cap?, status, conservative_consumed, outstanding_reserved, generation | UQ account/window identity; nonnegative exact charge units |
| quota_reservations | attempt_id, state, fence, created_at, dispatched_at?, settled_at?, reconciliation_ref? | UQ attempt; reserved/dispatched/settled/ambiguous/released |
| quota_reservation_windows | reservation_id, window_id, maximum_charge, accounted_charge? | UQ reservation/window; all applicable windows |
| budget_policies / spend_records | approved cash envelope, currency, period, actual/committed amounts, source, approval | Exact amounts; unknown not zero |

Lock all applicable quota windows in stable order in one transaction; admit only if each verified cap satisfies U + R + k <= C - S (consumed, reserved, proposed maximum, cap, protected reserve). Roll back all on any denial. Persist dispatch transition before network send, moving reservation to potential consumption without double count. Ambiguous timeout/crash retains conservative charge; release only proven nondispatch with fence or authoritative no-charge evidence. Retries new attempt. Cross-window uncertainty conservatively accounts against all potentially charged windows. Out-of-order headers cannot optimistically refill. No clock-only reset, assumed midnight or inferred cap from remaining counts. External consumption must be bounded or normal dispatch blocked. Unknown cash/rights/charging remains a gate. Ledger authority unavailable means fail closed.

## 11. Identity, encrypted PII and administrator data

| Table group | Principal fields / constraints |
|---|---|
| users | user_id, status, email_ciphertext, name_ciphertext?, encryption_key_version, password_hash, verified_at?, created_at, updated_at; no plaintext password/email |
| user_email_lookup | user_id, lookup_key_version, keyed_digest; UQ version/digest; one per user/version; protected access |
| user_sessions / recovery_tokens | framework-owned candidate; opaque session/token identifiers, user ref, expiry, revocation/consumption; token secrets hashed, no plaintext reset tokens at rest |
| administrators / admin_sessions | separate identity and guard/session scope, password hash, status, MFA enrollment; no public registration |
| roles / permissions / admin_role_assignments | unique role/permission codes and assignments; least privilege; explicit deny by default |
| admin_mfa_credentials | encrypted TOTP secret where used, hashed recovery codes, key version; restricted access |
| watchlists / watchlist_members | owner_id, name, timestamps; member UQ watchlist/instrument; stable instrument FK; limits pending |
| feedback | user_id?, encrypted private text, category, status, timestamps; no raw text in telemetry |
| privacy_requests | subject, request type, status, deadlines, authorized disposition; minimal retained evidence |

Marko authentication/session/admin package tables require inspection; avoid duplicate shadow identities. Encrypt sensitive fields with authenticated encryption via selected Marko driver, context-bound associated data (stable identity/field/version), keys outside database, separate lookup key. Proposed normalized email lookup uses keyed HMAC blind index, not unkeyed hash; normalization policy must be approved and consistent with login and uniqueness. During rotation maintain old/new lookup versions, dual lookup and transactional uniqueness across active versions; backfill under controlled access, verify coverage before retiring old key. Serialize concurrent registration/rotation or use equivalent locking; digest collision must fail safely, not merge accounts. Key rotation and encrypted hydration require tests. Mask PII by default; reveal permission, reason and audit. Passwords adaptive one-way hash; tokens hashed, expiring, single-use. No PII in cache keys, queue payloads, logs or market lineage. J0-P02/P03/P12 control access: verified active research only; restricted own controls and identity-verified privacy as applicable; see §20.

## 12. Account email, configuration and audit

`account_mail_intents`: user_id, message_type, logical_key, template_version, state, created_at, generation; unique logical key (welcome once per verified account, verification resend distinct authorized attempt). `mail_delivery_attempts`: intent_id, attempt_no, outcome, provider_message_ref?, sanitized_error?, timestamps; unique intent/attempt. Queue payload references intent only. Verification/reset token issuance uses hashed token record plus separately encrypted short-lived delivery material if asynchronous delivery requires it; purge material after use/expiry and never log URLs. Registration and verification intent commit atomically; verification consumes token and creates welcome intent atomically. SMTP timeout may mean delivered; record ambiguous state, bounded retries and dedup where supported; no promise of exactly-once email. Account deletion/revocation checked before dispatch. SMTP provider and access policy pending.

`website_content_revisions` and `configuration_revisions`: key, version, typed value or encrypted protected value, schema_version, actor, approval, effective_at, supersedes; current head table per key. Validate allowlisted settings; no arbitrary PHP, SQL, provider credentials reveal or methodology override. Secrets preferably external secret storage. `admin_audit_records`: actor/service, action, target scope, reason, prior/new refs, correlation, timestamp, outcome; append-only privileges, sanitized content, restricted retention. `incident_records` links holds, containment, recovery and approval. `telemetry_events` unique event ID, schema version, occurred/received instants, environment, permitted pseudonymous subject, allowlisted properties; no raw feedback or PII. Separate telemetry access and retention. Preserve registration_completed as committed account creation; email_verification_completed represents first committed verification only, per SUCCESS_METRICS v0.3.0.

## 13. Index and query design

| Query | Proposed index / strategy |
|---|---|
| Instrument resolution | verified provider symbol + effective range; canonical qualified symbol ordinal |
| Daily chart / prior 20 | candles(instrument_id, series_id, timeframe, session_id); join session date and head; verify calendar order |
| Radar | selected publication slots joined to session and canonical symbol; candidate projection indexed session_date DESC, qualified_symbol ordinal ASC, event_type ASC, event_id ASC; authoritative hold/head/rights recheck |
| Event detail | event ID and revision PK; event revisions(event_id, revised_at, revision_id) |
| Correction impact | reverse exact revision refs; manifest entries(instrument_id, session_id, rule_id) |
| Evaluation coverage | manifest_entries(manifest_id), targets(entry_id); one current accepted result per entry |
| Queue recovery | work_intents(state, available_at, id), attempts(target, generation), lease expiry; partial indexes where appropriate |
| Quota | window identity UQ, reservations(state, created_at), attempt UQ |
| Watchlists | owner_id and unique membership |
| Admin / mail / audit | status/time indexes, intent logical key, actor/time; no plaintext PII index |

Keyset pagination for Radar, bounded chart windows and filters; exact API contract next artifact. No magnitude sort or paid boost. Projection optional, not separate CQRS database. Use EXPLAIN and representative load before adding indexes; avoid excessive write amplification. Redis cache entries versioned by authority and query scope, no sensitive plaintext; bounded fallback or safe degradation. Full-page caching deferred. No partitioning initially unless measured need; if later partitioning changes uniqueness/FKs, prove equivalent invariants first.

## 14. Capacity illustration and resource budgeting

Hypothetical 800 instruments × 252 eligible sessions = 201,600 logical daily candles; three rules = 604,800 expected evaluations for that year if all eligible and active. With 21-bar evidence for every valid evaluation, up to 12,700,800 operand links before sharing input sets; shared sets can reduce repeated links only when exact ordered inputs and semantics agree. Revisions, missing slots, indexes, WAL, queue history, backups and telemetry add storage. This is not a provider entitlement, history collection authorization, budget or actual size estimate. Measure row/index sizes and revision rates on synthetic representative data. B0 bootstrap requires 21 compatible bars, not 252 sessions. No historical study collection authorized.

Connection budget includes web processes, worker/scheduler pools, migrations, monitoring, backups and reserve; limit concurrent provider and evaluation work separately. Candidate NFR targets remain untested: p95 stored reads 500ms, p95 processing 15min after validated inputs (commit/publication separate), RPO 24h/RTO 8h. NFR-015 defines two independent candidate scenarios: test 1.5x the approved peak user request rate with synthetic data and no provider quota overrun; separately sustain the approved peak for 60 minutes. Neither scenario has been executed. No hosting size selected.

## 15. Retention, migrations and recovery

Retention durations remain open pending rights, legal and privacy review. Classify canonical data, raw diagnostics, evidence, audit, personal data, sessions/tokens, queue attempts, mail and telemetry separately. Immutable means no in-place business rewrite, not permanent retention entitlement. Authorized purge must first withhold dependent publication and reconcile references; retain minimal lawful tombstones only where permitted. Do not use FK restrictions as excuse to retain prohibited data. Backup expiry and deletion obligations must be reconciled on restore; no resurrection of deleted accounts or revoked rights.

Marko entity-driven migration candidate: inspect generated SQL, review constraints/indexes/precision, test clean install and upgrade on disposable synthetic database. Use expand/backfill/validate/contract, versioned migration history and one authorized migration runner; no auto-migration on every worker startup. Backfill bounded and idempotent; no destructive rollback assumption. Validate package-owned schema upgrades, lock duration and compatible deployment order. Exact DDL and migration code deferred until implementation authorization.

Restore sequence: maintenance hold; restore encrypted off-host backup and authorized keys; reconcile current rights, deletion obligations, config and quota from independently retained authorized evidence; reconcile canonical heads, manifests, holds and revisions; fence old claims with new epoch; recover intents, clear caches; verify integrity and permissions; explicit restoration approval. If authority cannot be reconstructed, remain withheld. No assumed quota refund. Backup restore and key recovery must be tested separately.

## 16. Requirements and compatibility obligations

FR-016/PRD-016 and FR-026/027 need targeted account email and admin user/config reconciliation; update feature matrix, relevant journeys and metrics before M00 acceptance. ALT-004 market email remains future. Schema proposals do not independently expand approved B0 product scope. CV01–14 from TECH_STACK remain open; especially verify PostgreSQL numeric hydration, migration constraints, transactional enqueue, admin guard/MFA, encryption lookup/rotation, cache invalidation and SMTP. M01 still requires provider history, finality, units, calendar, revisions, rights, quota/cost and legal evidence. No provider fields invented. No billing, portfolio, historical study, product AI, local indicator or score tables in B0. DevAI development-only with synthetic fixtures; no production access.

## 17. Acceptance fixtures (not executed)

| ID | Scenario | Expected |
|---|---|---|
| DB-T01 | Reused ticker | Separate stable identities |
| DB-T02 | Overlapping verified mapping | Reject or reconcile before activation |
| DB-T03 | Unknown calendar | No fabricated eligible session |
| DB-T04 | Cross-candle revision head | FK rejects |
| DB-T05 | Invalid OHLC or nonfinite numeric | Reject canonical write |
| DB-T06 | Missing volume or unknown unit | No valid completed bar |
| DB-T07 | Quote without timestamp | NULL, no receipt substitution |
| DB-T08 | Incompatible adjustment basis | No splice |
| DB-T09 | Two daily bars | Insufficient history |
| DB-T10 | Exact 2x volume | Nonmatch |
| DB-T11 | Zero prior sum | Unavailable |
| DB-T12 | Decimal just above threshold | Match without float rounding |
| DB-T13 | Nonterminating ratio | Exact fraction plus approved representation |
| DB-T14 | Tied extrema | All occurrence sessions retained |
| DB-T15 | Disabled B1 | No expected entry |
| DB-T16 | Enabled missing adjacent indicator | Unavailable, no fallback |
| DB-T17 | Duplicate manifest entry | Reject duplicate |
| DB-T18 | Missing inputs after freeze | Denominator unchanged |
| DB-T19 | Worker failure | Failed, not nonmatch |
| DB-T20 | Duplicate delivery after commit | No duplicate accepted revision |
| DB-T21 | Stale claim after lease expiry | Reject commit |
| DB-T22 | Correction during evaluation | Fence and suspend |
| DB-T23 | Delayed publication message | Cannot resurrect stale head |
| DB-T24 | Two rule versions compete | One selected slot |
| DB-T25 | Valid negative after match | Retracted revision |
| DB-T26 | Missing input after match | Suspend, not retract |
| DB-T27 | Reinstatement | Same event ID, corrected revision |
| DB-T28 | Multiple holds | Clear only resolved hold |
| DB-T29 | Cache contains revoked data | Current authority blocks output |
| DB-T30 | Correction of prior nonmatch | Included in impact set |
| DB-T31 | One quota window insufficient | Atomic rollback all reservations |
| DB-T32 | Timeout after dispatch | Conservative ambiguous charge |
| DB-T33 | Stale larger remaining header | No optimistic refill |
| DB-T34 | Unknown cap or accounting outage | Block normal dispatch |
| DB-T35 | Concurrent email registration | Enforce normalized uniqueness |
| DB-T36 | Lookup key rotation | No duplicate account or lost lookup |
| DB-T37 | Ciphertext copied to another field | Authentication/context check fails |
| DB-T38 | Public user accesses admin | Denied |
| DB-T39 | Admin attempts forced match | Denied and audited |
| DB-T40 | Verification token replay | Reject consumed token |
| DB-T41 | Duplicate welcome job | One logical intent |
| DB-T42 | SMTP ambiguous timeout | Record uncertainty, bounded retry |
| DB-T43 | Deleted account queued email | No dispatch |
| DB-T44 | Logs contain token or PII | Reject/redact, incident review |
| DB-T45 | Restore predates rights revocation | Hold until reconciled |
| DB-T46 | Restore predates account deletion | No resurrection |
| DB-T47 | Redis lost | Durable state unaffected |
| DB-T48 | Migration rounds exact values | Reject migration |
| DB-T49 | Queue lost after data commit | Recover durable intent |
| DB-T50 | M00/M01 unresolved | No production implementation |

## 18. Approval and next artifact

Proposed decisions: UUID domain identities, exact NUMERIC with validated bounds, module-owned table groups, immutable revision/head separation, typed evidence links, frozen manifests, selection slots and independent holds, durable work/outbox, atomic quota ledger, encrypted PII and blind lookup, separate admin identity, transactional email intents, indexed SQL reads and rights-aware recovery. Physical names and Marko package table mappings are candidates; no DDL, database creation, package install, live API request, test execution or legal review performed. Prior approved documents unchanged. Exact retention, numeric bounds, framework schema compatibility, role matrix, resource budget and provider contracts remain unresolved. Historical next-artifact instruction superseded by Stage J; J4.2 requires separate owner authorization. M00/M01 gates intact.


## 19. J4.1 — capacity and domain reconciliation (controlling)

Sections 19–23 control conflicting historical wording; original table names and fields remain conceptual candidates, not approved physical schemas. ADR-005 and ADR-009 govern. R07 wording is addressed in §14; separate evidence records for headroom and sustained peak must identify workload, digest, environment, concurrency, latency, errors, throughput, backlog, CPU, aggregate/per-process RSS, pool wait, storage and recovery. Include independent CLI/scheduler, overlapping releases and recovery in connection and resource budgets. Neither approved peak nor numeric pool limits are selected. Separate processing and publication latency; safe RTO measures verified safe service. No live provider calls for synthetic load. No capacity claim from illustrative row counts.

R08: preserve NUM-BASIC-v1 exact finite decimal operands and exact rational numerator/positive denominator. Compare 20V > 2S only with S > 0; no rounded equality exception. Prior extrema include every tied session in chronological order; validate complete occurrence set against pinned inputs, not just one representative. Use verified adjacent eligible provider values for B1, no local indicator computation. Missing expected slots remain explicit; freeze manifest before evaluation. At cutoff classify each entry once as matched, not_matched, unavailable, pending (including running/retry wait), or failed for current generation. Coverage is (matched + not_matched)/expected, zero denominator N/A; publication and freshness independent. Disabled/deferred rules excluded prospectively only. Preserve as-of reports and versioned corrections. No stale success after invalidation.

Maintain one head per logical event identity and one selected revision per slot excluding rule version. Original detected_at fixed; observed_at verified market instant, never receipt or invented midnight. Equivalent replay requires exact inputs, methodology, lineage and material evidence. Changed match appends corrected; valid nonmatch retracts; unavailable/pending/failed during invalidation suspends, never retracts. Retracted nonmatch stays retracted; unavailable cannot resurrect; valid match reinstates corrected with same ID. Stale/unauthorized effects rejected. Rights revocation withholds independently of market lifecycle. Corrections include own and next 20 eligible B0 sessions including prior nonmatches; B1 own and next crossing plus dependencies of additional provider revisions. Wider calendar/basis/identity uncertainty requires conservative holds. Order session descending, canonical qualified symbol ordinal ascending, event type code ascending, stable event ID ascending. No magnitude ranking. Validate exact collation and driver hydration before selecting physical mechanisms.

## 20. J0 — proposed identity, privacy and capacity persistence refinements

These are logical invariants and proposed refinements of §§11–12, not new finalized tables, fields, endpoints or retention periods. Existing framework-owned identity/session mappings require tagged inspection.

- Registration commits unique account and verification intent together; confirmation GET never consumes; POST atomically consumes valid token, records first verification and one logical welcome intent. Concurrent confirmation cannot duplicate transition or intent. No automatic login from token. Generic recovery/resend, no enumeration. Login rotates session; homepage or currently authorized safe internal return, not persisted arbitrary redirect. Guest public/synthetic only; verified active research with current rights and holds. Unverified own controls restricted; suspended no general login.
- Password change/reset atomically validates current credential/token generation, updates hash and revokes affected sessions. Proposed email replacement retains old verified address until atomic unique verified replacement; recent auth to initiate, one pending change candidate, newer authorized request/cancel fences old token. Confirm single-use; safe old-address notice intent and affected session revocation in same durable transition. Protect pending address with encryption and blind lookup where applicable; no plaintext in queue/logs. Expiry, normalization and exact token representation unresolved. Preserve rotation uniqueness across active lookup versions.
- Own-session list/revoke requires current owner scope and opaque references, current-device marker and minimal activity metadata; no raw token/IP. Repeat revocation safe; current authority checked on every replay. Exact bulk semantics and framework representation unresolved. Suspended privacy channel requires separate identity proof, no general session restored; fail closed until approved.
- Privacy request durable deduplication and reviewed status submitted/pending/completed/failed. 202 only committed acceptance, never completed deletion. Record minimal lawful disposition evidence, authorized reviewer and current subject scope; completion only after verified fulfillment. Retention, deadlines, identity proof and independent deletion authority unresolved; no indefinite storage. Restore cannot resurrect deleted identities or stale permissions; keep hold if current authority unavailable.
- Watchlist mutations blocked until protective per-user/per-list limits verified and approved. Serialize current ownership, membership uniqueness and capacity checks with mutation; concurrent creates/adds cannot exceed approved limits. No numeric values selected. Membership generation invalidates cursors; repeat PUT/DELETE logical state safe only under current authority. Feedback acceptance requires verified active user at commit; nullable historical user reference is not anonymous admission, lawful deletion handling remains unresolved. Contact consent separate; raw text excluded from telemetry.

## 21. Proposed privileged persistence and mutation invariants

Separate scoped read, mutation, reveal and approval authority; deny default, no implicit role grant. Masked default projections; reveal separately authorized, justified, recently authenticated and durably audited before disclosure; never secrets. No unrestricted SQL or generic CRUD. Proposed high-risk minimum per API §22: escalation, MFA recovery, restoration/hold release, suspension reversal, rights/quota/rule activation or protected publication changes; high-risk reveal independently reviewed. Ambiguous classification blocks. Persist immutable intent binding to target, canonical operation, expected version/generation and evidence, requester and distinct eligible reviewer (not beneficiary where applicable), decision and audit. Material change invalidates approval. Recheck both current authorities at execution and commit. No self-escalation or single-operator exception. Approval is not execution. Exact permission keys, role assignments, reviewer eligibility and physical representation unresolved.

Protective containment under explicit current grant and mandatory durable audit commits hold and generation fence without waiting for reopening reviewer. Suspension fences sessions; restoration independently reviewed. Multiple holds independent. Mandatory audit failure blocks affected privileged mutation or disclosure. Current rights/deletion/quota/configuration/correction/security authority independently reconciled after restore; no cached or restored snapshot alone authorizes reopening. Keep durable audit distinct from optional telemetry.

Proposed mutation version and idempotency semantics follow API §23: 409 domain conflict/incompatible key reuse/invalid snapshot; 412 stale supplied required version; 428 absent required version. Authorize before disclosing protected conflicts. Watchlist PATCH/DELETE, profile PATCH, configuration/content revisions, target-state admin changes and approval-bound intents proposed version requirements; membership PUT/DELETE transactional without invented header. Emergency containment uses current authoritative scope. Bind idempotency to actor, operation and canonical fingerprint; recheck current authority on replay; ambiguous commit authoritative lookup, no blind retry. 202 durable acceptance only. Atomic work intent or transactional outbox fallback; no exactly-once transport. Quota reservation across all applicable windows remains U + R + k <= C - S; ambiguous charges retained. No locks across HTTP/SMTP/long computation.

Measurement: WMR only qualifying authorized research; ACT-001 168h from committed registration, eligible unverified remain denominator; ACT-002 unchanged. VER-001 mature eligible registrations first verified within 168h; VER-002 median first verification time among successes with sample size/rate. D7/D30 mature WIB cohorts. Emit first committed verification once logically, not mail delivery or GET/replacement. No raw email/token/session IDs/private watchlist or feedback contents in telemetry. Missing instrumentation not zero. No new telemetry schema approved.

## 22. J0 traceability and proposed acceptance additions

Exact confirmed policy text below is retained; persistence interpretation is bounded by §§19–21 and accepted J1–J3 contracts.

| Policy | Confirmed direction | Persistence mapping |
|---|---|---|
| J0-P01 | Canonical instrument web route `/instruments/{instrument_id}` | §13/19 canonical identity; no route schema change |
| J0-P02 | Require email verification before research | §20 verified authority |
| J0-P03 | Guest access limited to public information and synthetic previews | §20 public synthetic only |
| J0-P04 | Guest feedback: registered users only | §20 feedback admission |
| J0-P05 | Defer numeric watchlist limits until capacity evidence | §20 capacity gate |
| J0-P06 | Defer exact privacy and retention periods to legal review | §20 retention unresolved |
| J0-P07 | Feedback eligible only for verified accounts | §20 verified feedback |
| J0-P08 | Post-login and post-verification homepage or safe authorized return | §20 safe return |
| J0-P09 | One logical welcome email after verification | §20 atomic welcome |
| J0-P10 | Recent authentication; verify new email before replacing old address | §20 replacement |
| J0-P11 | View and revoke own sessions; support logout from other devices | §20 session scope |
| J0-P12 | Suspended accounts blocked from research; safe restricted privacy request channel retained | §20 restricted privacy |
| J0-P13 | Granular administrator permissions, deny by default | §21 scoped grants |
| J0-P14 | Masked by default; separately authorized, justified and audited sensitive reveal | §21 reveal audit |
| J0-P15 | Independent approval for high-risk privileged changes; no self-escalation | §21 independent review |
| J0-P16 | Activation 168 hours from account creation; measure verification separately | §21 metrics |
| J0-P17 | Durable privacy request, status tracking and reviewed fulfillment | §20 durable privacy |
| J0-P18 | Require verified protective watchlist limits before activation | §20 serialized capacity |

| ID | Scenario | Expected (NOT_RUN) |
|---|---|---|
| DB-T51 | Independent capacity scenarios | Separate 1.5x headroom and 60-minute approved peak evidence |
| DB-T52 | Rounded equality | Exact comparison controls; no epsilon |
| DB-T53 | Frozen cutoff | Five exclusive buckets; no denominator shrink |
| DB-T54 | Ordinal order and ties | All extrema retained; deterministic symbol order |
| DB-T55 | Registration and confirmation race | One account, first verification and welcome intent; GET non-consuming |
| DB-T56 | Password change race | Current generation and affected session revocation |
| DB-T57 | Email replacement cancellation race | Old address retained until verified unique commit; stale token denied |
| DB-T58 | Own-session revoke | Owner scope and durable revocation |
| DB-T59 | Suspended privacy | Restricted proof only; no general session |
| DB-T60 | Privacy fulfillment and restore | No completion on enqueue or resurrection |
| DB-T61 | Concurrent watchlist capacity | Block before approval; no overflow |
| DB-T62 | Feedback admission | Verified active at commit |
| DB-T63 | Sensitive reveal | Separate grant, recent auth, reason and audit |
| DB-T64 | Approval invalidation | Distinct reviewer and immutable binding; stale authority blocks |
| DB-T65 | Protective hold | Immediate audited fence; no automatic reopening |
| DB-T66 | Mutation conflict and replay | Distinct 409/412/428; current authority |
| DB-T67 | Measurement replay | First verification once; registration clock unchanged |
| DB-T68 | Independent recovery authority | Missing current evidence blocks reopening |

## 23. Reconciliation and evidence boundary

R07 wording addressed, not capacity evidence closed. R08 persistence clauses aligned with ADR-005; Event Engine and Catalog revisions remain separate J4 tasks. R01–06 persistence implications propagated without resolving exact interfaces. R01–14, A01–04, ADR-001–010 and conditional J3 closure preserved; H-J3-01–04 precedence obligations carry to J5. CV, RR-C, SCV, OBS-C, rights/legal and recovery evidence remain open. Original schema inventory and DB-T01–50 preserved; DB-T51–68 proposed, all NOT_RUN. No DDL, migrations, live provider calls or tests. No formal finding closure. M00/M01 open; production implementation blocked and external release independently gated. J4.2 requires explicit authorization.
