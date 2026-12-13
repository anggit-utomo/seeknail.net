---
project: Seeknail
document: DATA_DICTIONARY
version: 0.2.0
status: draft
last_updated: 2026-12-12
depends_on:
  - ADR-001.md@1.0.0
  - ARTIFACT_REVISION_PLAN.md@0.1.0
  - PRD.md@0.2.0
  - SUCCESS_METRICS.md@0.2.0
  - PRODUCT_GLOSSARY.md@0.2.0
  - PRODUCT_SCOPE.md@0.2.0
  - FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - NON_FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - DATA_PROVIDER.md@0.2.0
  - EQUTICKS_API_REFERENCE.md@0.2.0
---
# Seeknail — Data Dictionary

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and authority

Define provider-independent logical data contracts for B0 supported IDX equities and completed daily technical events. Seventeen original artifacts have been reconciled and approved in conversation; file metadata remains unchanged. ADR-001 governs conflicting legacy requirements. This draft elaborates those decisions without authorizing implementation or release. It is not a PostgreSQL schema, Go struct specification, public API contract or guaranteed description of actual Equticks response fields.

The supplied Equticks OpenAPI 3.0.3 specification documents nine endpoints and generic object success responses, not field-level market data schemas. The supplied December 12 test report demonstrates provisional field paths for four endpoints; no production mapping has been verified. Canonical fields below are proposed Seeknail definitions. Production values require authorized evidence, validated mapping and applicable data rights. Synthetic examples are fictional and must remain isolated from production and beta metrics.

## 2. Conventions and logical types

| Type | Meaning and proposed representation |
|---|---|
| ID | Opaque stable identifier; physical UUID/integer choice deferred |
| Code | Stable machine-readable string; not a translated label |
| Text | Unicode string; bounded length defined in API design |
| Date | ISO 8601 calendar date YYYY-MM-DD; exchange session date where specified |
| Instant | Unambiguous UTC instant; RFC 3339 in illustrative JSON |
| Decimal | Finite exact base-10 logical number; decimal string in illustrative JSON |
| Count | Nonnegative integer, no fractional counts |
| Boolean | True or false, never unknown disguised as false |
| Enum | Closed, versioned vocabulary; unknown upstream values require explicit mapping |
| Ref | Reference to a stable entity or immutable revision |

Use English snake_case field names and uppercase snake_case event type codes. R = required for a valid record; C = conditionally required; O = optional. Required values cannot be null. Conditional and optional values may be null only with meaningful absence semantics; required evidence missing blocks confirmation. Empty string, zero and null are distinct. No NaN or infinity. Unknown enum values must not silently map to a valid state.

Price uses verified quote currency and price unit for IDX equities, volume uses a verified provider unit or an explicitly approved canonical conversion where authorized, ratios are dimensionless multiples, percentage changes are numeric percent values (2.5 means 2.5%, not 0.025). Store currency as ISO 4217 code where verified; IDR expected for initial equities but not assumed from ticker alone. Lots, shares and monetary turnover are distinct. Preserve source units and conversion policy. Decimal precision, rounding, scale, overflow and calculation tolerances require later numerical and database specifications; compare unrounded values under approved methodology, round only for display unless the methodology explicitly specifies otherwise.

## 3. Instrument and market calendar

### DD-01 Instrument

| Field | Type | Presence | Definition |
|---|---|---|---|
| instrument_id | ID | R | Stable internal identity, not ticker alone |
| market | Code | R | Canonical market; idx in B0 |
| exchange_code | Code | R | Verified exchange identifier |
| ticker | Code | R | Current verified trading symbol |
| qualified_symbol | Code | R | Display identity, e.g. IDX:BBCA |
| display_name | Text | R | Verified instrument name |
| instrument_type | Enum | R | equity in B0; unsupported types excluded |
| currency | Code | R | Verified price currency |
| exchange_timezone | Code | R | IANA timezone; Asia/Jakarta for IDX |
| listing_status | Enum | R | active, suspended, delisted, unknown (proposed) |
| coverage_status | Enum | R | supported, unsupported, pending_verification |
| valid_from | Date | C | Effective date if established |
| valid_to | Date | O | End of identity validity, exclusive |
| provenance_id | Ref | R | Verified source/mapping evidence |

Ticker changes must not merge unrelated instruments or break historical identity. Maintain effective-dated aliases and provider symbol mappings (DD-02): mapping_id, instrument_id, provider_code, provider_symbol, valid_from, valid_to, mapping_version, verification_status, evidence_ref. Unverified aliases cannot resolve to a confirmed instrument. Search results alone do not establish complete market coverage. Suspension is not delisting and does not imply zero volume.

### DD-03 Trading session

| Field | Type | Presence | Definition |
|---|---|---|---|
| session_id | ID | R | Stable exchange/session identity |
| exchange_code | Code | R | Applicable exchange |
| session_date | Date | R | Local exchange date |
| session_status | Enum | R | scheduled, closed, holiday, cancelled, unknown |
| opens_at | Instant | C | Verified opening instant for trading session |
| closes_at | Instant | C | Verified closing instant for trading session |
| calendar_version | Code | R | Version of authoritative calendar mapping |
| provenance_id | Ref | R | Calendar source evidence |

A closed exchange session does not establish provider candle finality. Special sessions, holidays, suspensions and instrument-specific eligibility require verified policy. Do not infer calendar from weekdays. Expected instrument-session pairs must be defined separately from received bars.

## 4. Canonical market observations

### DD-04 Daily candle (OHLCV)

| Field | Type | Presence | Definition |
|---|---|---|---|
| candle_id | ID | R | Stable logical candle identity |
| revision_id | ID | R | Immutable observation revision |
| instrument_id | Ref | R | DD-01 identity |
| session_id | Ref | R | DD-03 trading session |
| timeframe | Code | R | D in B0 |
| series_id | Ref | R | DD-05 compatible price/volume series |
| open | Decimal | R | First price in verified session basis |
| high | Decimal | R | Maximum price in same basis |
| low | Decimal | R | Minimum price in same basis |
| close | Decimal | R | Final price in same basis |
| volume | Decimal | R | Verified volume in canonical units |
| currency | Code | R | Same currency as series |
| volume_unit | Code | R | Verified volume unit; never assume shares |
| observed_at | Instant | R | Time represented by observation, not receipt |
| completion_status | Enum | R | completed, incomplete, unknown |
| validation_status | Enum | R | valid, invalid, pending |
| provenance_id | Ref | R | Source and transformation lineage |
| supersedes_revision_id | Ref | O | Previous revision of same logical candle |

Logical identity: instrument + timeframe + session + series. Only one active revision per logical identity. A canonical valid completed candle requires verified identity, time, units, basis and finite values; prices positive, high >= max(open,close), low <= min(open,close), high >= low, volume >= 0. Zero volume may be legitimate only when verified; missing volume is not zero. Partial or invalid source observations remain diagnostic records, not valid candles. All three B0 rules require 21 compatible completed eligible daily bars; zero volume baseline is unavailable; do not fabricate a complete OHLCV record. No interpolation or forward fill for event evaluation.

### DD-05 Observation series

Required fields: series_id (ID), instrument_id (Ref), provider_code (Code), currency (Code), volume_unit (Code), price_adjustment_basis (Enum: raw, adjusted, unknown), volume_adjustment_basis (Enum: raw, adjusted, unknown), session_basis (Code), normalization_version (Code), provenance_id (Ref). Adjustment method/version and effective corporate-action information are conditional when adjusted. Unknown basis is not equivalent to raw. A series with unknown compatibility cannot support comparisons requiring verified consistency. Provider changes, splits and changes in adjustment policy require explicit reconciliation and regression tests; never silently splice incompatible histories.

### DD-06 Quote snapshot

| Field | Type | Presence | Definition |
|---|---|---|---|
| quote_id | ID | R | Snapshot identity |
| instrument_id | Ref | R | Verified instrument |
| last_price | Decimal | R | Latest observed price, not necessarily close |
| currency | Code | R | Verified quote currency |
| observed_at | Instant | C | Verified source observation instant; unknown if absent |
| reference_price | Decimal | C | Verified comparison price if supplied or needed for approved derivation |
| reference_session_id | Ref | C | Comparison session where applicable |
| change_amount | Decimal | C | Provider-reported change or explicitly approved derived difference |
| change_percent | Decimal | C | Provider-reported percent or explicitly approved derived percent |
| provenance_id | Ref | R | Source and mapping lineage |

Provider change fields require verified comparison semantics before comparable display or counting; an absent reference price must not be reverse-engineered. Derived change requires a positive comparable reference and explicit basis. Unknown observation time is not receipt time; freshness eligibility requires approved policy. Preserve provisional parsed values separately from publishable observations. Provider-reported and independently derived values must be distinguishable in lineage. Quote snapshots cannot replace completed daily candles. No real-time claim unless independently verified and authorized.

## 5. Market context and coverage

### DD-07 Coverage snapshot

Required: coverage_id (ID), market (Code), universe_version (Code), timeframe (Code), session_id (Ref), expected_count (Count), valid_count (Count), missing_count (Count), invalid_count (Count), pending_count (Count), assessed_at (Instant), policy_version (Code). Counts are mutually exclusive for the expected universe at assessment time; sum of valid, missing, invalid and pending equals expected. Excluded instruments tracked separately with reason. If expected universe cannot be established, do not publish a numeric coverage ratio; use an unavailable assessment with reason. Coverage ratio = valid / expected, undefined when expected = 0. Rule evaluation coverage is separate and includes rule/version in its denominator. DAT-001/002 and EVT-M01 govern metric reporting.

### DD-08 Market breadth snapshot (conditional B1)

Required: snapshot_id, market, coverage_id, observed_at, comparison_basis, provenance_id, advancing_count, declining_count, unchanged_count, comparable_count. IDs/references and instant follow common types; counts are nonnegative integers. Comparable count equals sum of three direction counts and cannot exceed the eligible universe. Unavailable or incomparable instruments are excluded from direction counts but disclosed in coverage. If provider aggregate definitions are unverified, do not display them as equivalent to Seeknail counts. Distinguish market-wide from supported-universe breadth.

### DD-09 Market movers snapshot and entries (conditional B1)

Snapshot: snapshot_id (ID), market (Code), coverage_id (Ref), observed_at (Instant), metric_code (Code), comparison_basis (Code), sort_direction (Enum asc/desc), provenance_id (Ref). Entry: snapshot_id, instrument_id, metric_value (Decimal), metric_unit (Code), rank (Count, positive), reference_session_id (C). Rank is observed metric order only; deterministic tie-break policy deferred. Never interpret rank as investment attractiveness. Unknown comparison basis blocks display as a comparable mover. Market overview may compose these records and authorized index/quote observations; no invented index data.

## 6. Indicators, evaluations and technical events

### DD-10 Provider indicator value (conditional B1)

| Field | Type | Presence | Definition |
|---|---|---|---|
| indicator_value_id | ID | R | Stable observation identity |
| revision_id | ID | R | Immutable provider observation revision |
| instrument_id | Ref | R | Verified instrument |
| series_id | Ref | R | Compatible observation basis |
| session_id | Ref | R | Verified eligible session |
| timeframe | Code | R | Verified provider timeframe |
| indicator_code | Code | R | Approved non-advisory indicator |
| provider_contract_ref | Ref | R | Verified provider methodology and semantics |
| parameter_set_id | Ref | R | Immutable verified parameter set |
| component_code | Code | R | Named component, e.g. MACD line or signal line |
| value | Decimal | C | Required for valid observation; absent for unavailable |
| unit | Code | C | Verified unit for valid value |
| observed_at | Instant | C | Verified market instant if supplied; session association mandatory |
| completion_status | Enum | R | completed, incomplete, unknown |
| validation_status | Enum | R | pending, valid, invalid |
| availability_status | Enum | R | available, unavailable |
| unavailable_reason | Code | C | Required if unavailable |
| provenance_id | Ref | R | Provider source and mapping lineage |
| supersedes_revision_id | Ref | O | Previous revision |

No local formula, calculated_at, recursive state, warm-up or locally reconstructed input history is required. Provider contract records meaning, methodology/version, parameters, component names, units, time/session basis, finality, revisions, mapping and rights evidence. A valid crossing requires comparable completed provider values for both adjacent eligible sessions and all required components. No successful stats response is available; no provider indicator JSON path is established. Disabled rules have no expected evaluations. Missing values for enabled rules are unavailable, never calculated by Go, SQL, chart libraries or AI.

### DD-11 Event rule definition

Required: rule_id (ID), event_type (Code), rule_version (Code), timeframe (Code), parameter_set_id (Ref), methodology_ref (Ref), required_input_spec_ref (Ref), effective_from (Instant), rule_status (Enum draft/active/retired). Optional effective_to (Instant). Preserve historical versions where licensed. Draft rules cannot publish confirmed events. B0 event types: EVT-001 VOLUME_SPIKE, EVT-002 PRICE_HIGH_BREAKOUT, EVT-003 PRICE_LOW_BREAKDOWN. EVT-004–009 are conditional B1 provider crossings; EVT-010–013 deferred. Rule definition and activation are separate; activation must reference approved scope and provider contract where applicable. Exact rule definitions belong to EVENT_CATALOG.md.

### DD-12 Rule evaluation

Required: evaluation_id (ID), instrument_id (Ref), session_id (Ref), timeframe (Code), rule_id (Ref), rule_version (Code), outcome (Enum matched/not_matched/unavailable), evaluated_at (Instant). Conditional: input_revision_set_id (Ref; required for matched/not_matched), unavailable_reason (Code; required for unavailable), evidence_id (Ref; required for matched). Valid non-match is not missing data. Repeat processing of identical inputs and rule version must be equivalent and idempotent. Input revision set identifies exact ordered inputs and dependencies, including exact provider indicator revisions when applicable; no recursive local state.

### DD-13 Technical event

| Field | Type | Presence | Definition |
|---|---|---|---|
| event_id | ID | R | Stable logical event identity |
| event_revision_id | ID | R | Immutable event revision |
| instrument_id | Ref | R | Verified instrument |
| session_id | Ref | R | Observation session |
| timeframe | Code | R | D in B0 |
| event_type | Code | R | Canonical event code |
| rule_id | Ref | R | Approved rule |
| rule_version | Code | R | Exact methodology version |
| evaluation_id | Ref | R | Supporting evaluation |
| evidence_id | Ref | C | Required for active confirmed/corrected event |
| status | Enum | R | confirmed, corrected, retracted |
| observed_at | Instant | R | Market observation time |
| detected_at | Instant | R | Original detection time |
| revised_at | Instant | C | Required for correction/retraction |
| supersedes_revision_id | Ref | C | Required for correction/retraction |
| revision_reason | Code | C | Required for correction/retraction |

Logical deduplication follows FR-023: instrument + timeframe + observation session + event type + rule version. Active-version policy and series migration are deferred; do not count competing versions as multiple active observations. Corrected active events require valid matched evidence; retracted events are excluded from active feed and retain authorized audit references. Provisional events are outside B0; proprietary scores and advisory ratings are excluded under ADR-001. Publication suspension is independent of lifecycle status and must block affected active output. No buy/sell/hold, target, stop loss, profit probability or suitability fields.

### DD-14 Event evidence

Required: evidence_id (ID), evaluation_id (Ref), input_revision_set_id (Ref), rule_version (Code), parameter_set_id (Ref), measured_values (collection of named typed values with units), conditions (collection of named comparisons and outcomes), lookback_sessions (Count where applicable; otherwise explicit methodology reference), provenance_refs (nonempty collection), methodology_ref (Ref), limitations (collection, explicitly empty only if none known under policy). Each comparison identifies operands, operator, threshold and result; each measured value identifies source/derived status and calculation version where relevant. Evidence must reproduce the same revision displayed in every view. Plain Indonesian explanation is derived deterministically from evidence and versioned templates; not an independent market fact. Required evidence cannot be paywalled.

## 7. Provenance, time and revisions

### DD-15 Provenance record

Required: provenance_id (ID), provider_code (Code), source_operation (Code), source_instrument_key (C for instrument data), received_at (Instant), ingested_at (Instant), mapping_version (Code), normalization_version (Code), rights_policy_ref (Ref), source_kind (Enum provider/derived/synthetic), verification_status (Enum verified/unverified). Conditional: source_observed_at, source_published_at (Instant if established), upstream_revision_ref, authorized_payload_ref, input_revision_set_id (required for derived records), request_correlation_id. Raw payload retention and hashes only where permitted; no credentials, personal information or arbitrary upstream payloads in public evidence. Synthetic lineage must never become production evidence.

| Time | Meaning |
|---|---|
| session_date | Exchange-local trading date |
| observed_at | Market instant represented by data |
| source_published_at | Provider availability instant, if verified |
| received_at | Seeknail receipt instant |
| ingested_at | Successful canonical ingestion instant |
| evaluated_at | Evaluation completion instant |
| detected_at | Original matched event recording instant |
| revised_at | Correction/retraction recording instant |
| assessed_at | Coverage or freshness assessment instant |
| displayed_at | Presentation time, not market time |

Persist instants in UTC; show IDX context in WIB (Asia/Jakarta) with explicit timezone. Do not convert session date by treating it as midnight UTC. Provider delay = source_published_at minus observed_at only when both are verified and comparable. Receipt lag includes transport/polling; not equivalent to provider delay. Processing lag follows NFR-018. Negative or inconsistent intervals require investigation, not silent clamping. Unknown delay is labeled unknown.

## 8. Quality and availability vocabulary

Keep independent axes instead of one overloaded status field.

| Axis | Proposed values | Interpretation |
|---|---|---|
| Validation | pending, valid, invalid | Structural and semantic checks |
| Completion | completed, incomplete, unknown | Candle finality |
| Freshness | fresh, delayed, stale, unknown | Relative to approved market-aware policy |
| Coverage | complete, partial, unavailable, unknown | Expected universe assessment |
| Evaluation | matched, not_matched, unavailable | Rule result |
| Event lifecycle | confirmed, corrected, retracted | Published event revision |

Freshness assessment (DD-16): assessment_id, subject_ref, policy_version, assessed_at, freshness_status, last_valid_observed_at (C), expected_available_at (C), reason_code (C). No numeric deadline is approved here. Historical valid data is not inherently invalid because it is old. A stale latest snapshot must not be labeled current. Missing expected bars and unknown coverage cannot be represented as no events.

Proposed unavailable reason codes: MISSING_OBSERVATION, INSUFFICIENT_HISTORY, INVALID_VALUE, UNKNOWN_IDENTITY, UNKNOWN_UNIT, UNKNOWN_ADJUSTMENT, INCOMPLETE_CANDLE, UNKNOWN_FINALITY, INCOMPATIBLE_SERIES, PROVIDER_UNAVAILABLE, QUOTA_LIMITED, RIGHTS_RESTRICTED, METHODOLOGY_UNAVAILABLE. Codes are internal, not Equticks errors; map to plain Indonesian explanations and avoid exposing sensitive diagnostics. Multiple reasons may be retained; primary reason ordering deferred.

## 9. Operational records and boundaries

DD-17 Ingestion attempt: attempt_id, provider_code, operation, correlation_id, started_at, finished_at (C), outcome (pending/succeeded/failed/deferred), sanitized_error_code (C), quota_observation_ref (O), mapping_version, affected_scope_ref. A successful HTTP response is not proof of valid market data. DD-18 Quota observation: observation_id, provider_code, observed_at, daily_remaining (Count or null), period_remaining (Count or null), retry_after_seconds (Count or null), daily_window_status and period_window_status (capped/uncapped/unknown), provenance_ref. Missing headers are not unlimited unless plan semantics verified. Reset times and charging units deferred.

DD-19 Correction record: correction_id, affected_entity_ref, old_revision_ref, new_revision_ref (C), reason_code, discovered_at, applied_at (C), actor_ref, correlation_id, impact_scope_ref, status (pending/applied/failed). Re-evaluate affected rolling windows (own session and next 20 eligible sessions, subject to field dependencies) and enabled provider crossings (own and next adjacent eligible session, plus other provider-revised observations), reconcile active views, preserve authorized history and block inconsistent publication. Detailed lifecycle deferred.

Accounts, watchlists, feedback, telemetry and billing are not market observations. Keep separate access/retention domains. Watchlist membership references instrument_id, not provider symbol; personal identifiers must not appear in market data lineage. Telemetry follows SUCCESS_METRICS and NFR-024–026. No user holdings or trade outcomes in B0 analytics. Physical tables and permissions deferred.

## 10. Provider mapping register

| Canonical entities | Candidate source | Mapping status |
|---|---|---|
| DD-01/02 | /api/search, /api/symbol | Unverified |
| DD-03 | Authorized calendar source, not documented endpoint | Unverified |
| DD-04/05 | /api/candles | Unverified |
| DD-06 | /api/quotes | Unverified |
| DD-07 | Seeknail derived from verified universe and observations | Proposed |
| DD-08/09 | /api/breadth, /api/movers only; conditional B1 | Unverified |
| DD-10 | /api/stats candidate; no successful payload | Unverified |
| DD-11–14 | Approved rule registry, condition matching and evidence | Proposed |
| DD-20–23 | Basic derived observations, manifest, work state, subset context | Proposed |
| DD-15–19 | Adapter and internal operations | Proposed |

Each external field mapping records endpoint, canonical field, provider JSON path, provider type, nullability, units, conversion, timestamp interpretation, validation rule, mapping version, authorized evidence reference and status. The generic success schema defines no field paths; observed paths are recorded in section 13 and remain provisional. /api/stats optional; /api/analysis restricted; /api/screen deferred. Do not use provider ratings as canonical events. Verify mapping with applicable PV-01–14 and API-C01–10 before production use.

## 11. Synthetic example and acceptance fixtures

Illustrative canonical candle fragment (not an Equticks payload; IDs and values fictional; complete record requires verified series, session and provenance references):

```json
{
  "instrument_id": "demo-instrument-01",
  "session_id": "demo-session-01",
  "timeframe": "D",
  "open": "1000",
  "high": "1060",
  "low": "990",
  "close": "1050",
  "volume": "3400000",
  "currency": "IDR",
  "volume_unit": "shares",
  "completion_status": "completed",
  "validation_status": "valid"
}
```

If the previous 20 eligible completed sessions have verified mean volume 1,000,000 shares, the candidate relative volume is 3.4× and exceeds 2×. This is a technical condition, not a recommendation. The strict condition is approved in PRODUCT_SCOPE v0.2.0; this example is synthetic, not provider evidence.

| Test | Expected behavior |
|---|---|
| DD-T01 Ticker reused or renamed | Resolve effective identity without merging unrelated instruments |
| DD-T02 Missing volume vs verified zero | Distinct states; missing never zero-filled |
| DD-T03 High below close | Reject candle |
| DD-T04 Unknown lot/share conversion | Block affected canonical volume |
| DD-T05 Incomplete or unknown finality | No confirmed event |
| DD-T06 Holiday vs missing expected bar | Distinct coverage treatment |
| DD-T07 Incompatible adjustment series | Block affected comparison |
| DD-T08 Repeat identical ingestion | No duplicate active candle/event |
| DD-T09 Corrected historical bar | Trace revision and invalidate/recompute dependencies |
| DD-T10 Unknown delay | Explicit unknown, not zero |
| DD-T11 Valid non-match vs unavailable | Separate evaluation outcomes and denominators |
| DD-T12 Missing evidence or mismatched revision | Block valid confirmed presentation |
| DD-T13 Unknown quota header | No assumption of unlimited capacity |
| DD-T14 Synthetic provenance | Exclude from production and beta metrics |
| DD-T15 Unauthorized retained data | Block access/publication and apply rights policy |

Trace: FR-004–013,022–025; BR-01–05,08–10; NFR-006–010,019,023; DP-001–009; DAT/EVT metrics. All tests proposed, not executed.

## 12. Decisions and open dependencies (read with sections 13–15)

Proposed for approval: 23 logical entity groups (19 preserved and four proposed additions), opaque stable identities, explicit series compatibility, decimal logical values and string examples, verified volume units rather than assumed shares, separate session/instant semantics, independent quality axes, immutable revisions, versioned provenance and mapping register, 15 preserved acceptance fixtures plus additional fixtures in section 15. These do not fix physical schema, serialization contract, precision or implementation technology.

Open: production provider field contracts, identity lifecycle, authorized universe/calendar, units and adjustments, candle finality, history, correction behavior, quota windows, retention and licensing, provider indicator contracts and numerical precision, freshness deadlines, active-version policy, public API types, legal review and operating budget. No live requests, provider communications, legal verification, database creation or application code performed. Existing artifacts unchanged. Next: DATA_INGESTION.md, defining scheduling, backfill, validation, idempotency, publication and reconciliation under approved rights and quota policies.


## 13. Observed provider mapping register

Source: `equticks-market-data-api.json` (OpenAPI 3.0.3) and `equticks-api-test-results(1).md` (2026-12-12), reconciled in approved EQUTICKS_API_REFERENCE v0.2.0. Paths below describe observed samples, not guaranteed requiredness, types or entitlement. No production mapping is accepted.

| Operation / observed path | Sample type/value | Canonical target | Verification needed |
|---|---|---|---|
| quotes.quotes[qualified_symbol].symbol | string IDX:BBCA | DD-02 provider_symbol | Key/payload/request consistency |
| quotes.quotes[qualified_symbol].ticker / name | strings | DD-01 ticker / display_name | Identity reconciliation |
| quotes.quotes[qualified_symbol].last | number 5900 | DD-06 last_price | Price basis, precision |
| quotes.quotes[qualified_symbol].change | number -125 | DD-06 change_amount | Reference semantics |
| quotes.quotes[qualified_symbol].changePercent | number -2.07 | DD-06 change_percent | Percent convention, rounding, reference |
| quotes.quotes[qualified_symbol].currency | string IDR | DD-06 currency | Currency contract |
| candles.candles[].time | number 1796954400 | DD-04 source timestamp candidate | Unit, timezone, session, finality |
| candles.candles[].open/high/low/close | numbers 6000/6000/5875/5900 | DD-04 corresponding prices | Currency, adjustment, price precision |
| candles.candles[].volume | number 82010000 | DD-04 volume | Unit, adjustment, zero semantics |
| candles.meta.symbol/timeframe | strings IDX:BBCA/D | DD-02/04 identity and timeframe | Request consistency |
| candles.meta.requested/returned | integers 2/2 | DD-17 response diagnostics | Truncation, actual count, history |
| search.results[].symbol/ticker/exchange/description/type | strings | DD-01/02 identity candidates | stock→equity mapping, completeness |
| symbol.symbol.symbol/ticker/name/exchange/type/currency | strings | DD-01/02 identity candidates | Identity, lifecycle, currency |
| symbol.symbol.resolutions[] | strings 1,5,15,60,240,D,W | Provider capability metadata | Not proof of entitlement |

Path notation prefixes operation name for clarity; actual JSON roots are quotes, candles/meta, results and symbol respectively. Quote observation timestamp, reference price and reference session are absent from the sample. Do not fabricate them. No successful stats, breadth, movers, analysis or screen payload was observed. Four plain-text 502 failures and one screen 400 do not define successful schemas. Quota remaining counts are observations, not limits. Authenticated access remains required by policy despite the observed unauthenticated 200.

## 14. Additional logical entity groups (proposed)

### DD-20 Derived observation and input revision set

Required: derived_observation_id (ID), revision_id (ID), instrument_id (Ref where applicable), session_id (Ref where applicable), measurement_code (Code), method_version (Code), parameter_set_id (Ref), input_revision_set_id (Ref), unit (Code for available value), outcome (available/unavailable), value (Decimal conditional on available), computed_at (Instant), provenance_id (Ref), unavailable_reason (C), supersedes_revision_id (O). Input set records ordered immutable operand references, roles, session range, series basis, source kind, units and conversion versions. For unavailable records retain known inputs and missing expected slots, never invent revisions. Allowed methods are approved arithmetic mean, sum, count, min/max, ratio, percentage, verified unit conversion and factual comparisons. Prefer equivalent verified provider measurements with exact matching semantics and lineage; switching source/method requires approval. No financial indicator or composite score method. For volume threshold, exact comparison can use current_volume × 20 > 2 × sum(previous volumes), with positive sum; avoid rounded means changing outcomes. This algebraic representation is proposed, not a physical precision decision. For high/low use previous 20 extrema, excluding current. Display native values with units, not attractiveness scores.

### DD-21 Expected evaluation manifest

Manifest: manifest_id (ID), version (Code), universe_version (Code), calendar_version (Code), activation_policy_ref (Ref), session_id (Ref), frozen_at (Instant), provenance_ref (Ref), expected_count (Count). Entries: entry_id (ID), manifest_id (Ref), instrument_id (Ref), session_id (Ref), timeframe (Code), rule_id (Ref), rule_version (Code), eligibility_basis_ref (Ref). Unique expected combination per manifest. Freeze before evaluation; exclude disabled/deferred rules and verified ineligible pairs. Record exclusions separately with reasons. Missing inputs never remove entries. Changes are versioned, approved and prospective; preserve historical denominator and audit any legitimate correction. Zero expected count means N/A, not 100%. DD-12 references entry_id and exact input revision set; retain unavailable reasons and known input references.

### DD-22 Evaluation work and publication control

Work record: work_id (ID), entry_id (Ref), attempt_id (ID), state (pending/running/failed/completed), started_at (C), finished_at (C), sanitized_failure_reason (C), input_generation_ref (C), evaluation_id (C on completed), correlation_id (ID). Running contributes to pending reporting. At assessment time each expected entry contributes exactly once to matched/not_matched/unavailable/pending/failed, based on current accepted generation. Valid coverage = (matched + not_matched)/expected. Retries are attempts, not extra expected entries. Publication control: control_id, subject_ref, generation_ref, publication_state (permitted/suspended), reason_code (C), effective_at, actor_ref, audit_ref. Lifecycle remains confirmed/corrected/retracted independently. Reject stale generation commits and inconsistent active evidence; restore only after verified recovery. Exact fencing and transaction design deferred.

### DD-23 Basic Market Pulse supported-subset context

Required: context_id (ID), universe_version (Code), expected_subset_ref (Ref), assessed_at (Instant), comparison_basis_ref (Ref), expected_count, positive_count, negative_count, unchanged_count, unavailable_count (Count), provenance_refs (collection), freshness_policy_ref (Ref). Valid count equals positive + negative + unchanged; expected equals valid + unavailable. Counts use only eligible compatible verified provider change observations, with exact zero distinct from missing. Keep missing/invalid/stale/pending reasons separately. If denominator or comparison basis unknown, suppress unsupported aggregate and disclose unknown. Never call this full IDX breadth; DD-08 is a separate conditional provider aggregate. Quote source time unknown remains unknown. No provider breadth or movers dependency.

## 15. Additional acceptance fixtures and revision record

| ID | Fixture | Expected outcome |
|---|---|---|
| DD-T16 | Observed quote has no timestamp/reference price | Preserve absence; no invented time or reference |
| DD-T17 | Two returned candles | Insufficient B0 history |
| DD-T18 | Volume unit unknown | No confirmed volume event |
| DD-T19 | Provider RSI current only | No crossing; no fallback |
| DD-T20 | Provider parameter or session mismatch | Unavailable |
| DD-T21 | Disabled optional rule | Excluded from manifest |
| DD-T22 | Missing expected input or failed worker | Retain denominator, distinct outcome |
| DD-T23 | Duplicate retry | One expected entry, no duplicate active event |
| DD-T24 | Correction races older result | Reject stale publication |
| DD-T25 | Missing quote in subset | Unavailable, never unchanged |
| DD-T26 | Provider advisory rating or local EMA | Reject prohibited processing/output |
| DD-T27 | Exact 2× volume or equal prior extreme | Not matched |
| DD-T28 | Publication suspended with confirmed lifecycle | Exclude active output without conflating states |
| DD-T29 | Derived value without operands or rights | Block publication |

All 29 fixtures are proposed, not executed. DD-01–19 and DD-T01–15 preserved; DD-20–23 and DD-T16–29 proposed for approval. DD-10 supersedes the local indicator model; DD-08/09 conditional, DD-23 independent. Trace FR-009/011–013/022–025, BR-13–15, NFR-006–010/036–037, DAT-005–008 and EVT-M01/M07/M08. No production schema, API tests, provider verification, legal review or implementation performed. M01 remains open; rights, history, units, finality, precision, quota and budget unresolved. No beta AI or billing. Original file unchanged. Next DATA_INGESTION.md v0.2.0 after approval; artifact 026 remains paused.
