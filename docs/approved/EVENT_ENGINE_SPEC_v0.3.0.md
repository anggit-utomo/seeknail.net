---
project: Seeknail
document: EVENT_ENGINE_SPEC
version: 0.3.0
status: draft
last_updated: '2026-12-13'
depends_on:
- ADR-001.md@1.0.0
- DATABASE_DESIGN.md@0.2.0
- NON_FUNCTIONAL_REQUIREMENTS.md@0.2.0
- BACKGROUND_JOBS.md@0.2.0
- EVENT_ENGINE_SPEC.md@0.2.0
- EVENT_CATALOG.md@0.2.0
- EVENT_LIFECYCLE.md@0.1.0
- DATA_DICTIONARY.md@0.2.0
- DATA_QUALITY.md@0.2.0
- DATA_INGESTION.md@0.2.0
- API_QUOTA_STRATEGY.md@0.2.0
- SYSTEM_ARCHITECTURE.md@0.3.0
- TECH_STACK.md@0.2.0
- DEPLOYMENT.md@0.3.0
- OBSERVABILITY.md@0.1.0
- J0_OWNER_POLICY_DECISIONS.md@0.1.0
- M00_FINAL_DOCUMENTATION_AUDIT.md@0.1.0
- BRAND_GUIDELINES.md@0.4.0
- API_DESIGN.md@0.3.0
- SECURITY.md@0.3.0
- INFORMATION_ARCHITECTURE.md@0.3.0
- DESIGN_SYSTEM.md@0.3.0
- PAGE_SPECIFICATIONS.md@0.3.0
- WIREFRAMES.md@0.3.0
- PRD.md@0.3.0
- FUNCTIONAL_REQUIREMENTS.md@0.3.0
- FEATURE_MATRIX.md@0.3.0
- USER_JOURNEYS.md@0.3.0
- SUCCESS_METRICS.md@0.3.0
- ADR-002.md@0.1.0
- ADR-003.md@0.1.0
- ADR-004.md@0.1.0
- ADR-005.md@0.1.0
- ADR-006.md@0.1.0
- ADR-007.md@0.1.0
- ADR-008.md@0.1.0
- ADR-009.md@0.1.0
- ADR-010.md@0.1.0
- DATA_PROVIDER.md@0.2.0
- TESTING_STRATEGY.md@0.2.0
- DEVELOPMENT_GUIDELINES.md@0.2.0
- ADR-001_RECONCILIATION_AUDIT.md@0.1.0
- INDICATOR_SPEC.md@0.2.0
- EVENT_SCORING.md@0.2.0
- DATA_LICENSING.md@0.1.0
- COMPLIANCE_POLICY.md@0.1.0
- EQUTICKS_API_REFERENCE.md@0.2.0
- PRODUCT_ROADMAP.md@0.2.0
- PUBLIC_BETA_STRATEGY.md@0.2.0
- PRODUCT_PRINCIPLES.md@0.2.0
- PRODUCT_SCOPE.md@0.2.0
---

# Seeknail — Technical Event Engine Specification

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and boundaries

Define the logical engine contract for deterministic technical event detection. ADR-001 governs this revision. This draft carries forward approved B0 scope, FR-023/025, BR-01–06/08–10, NFR-006–010/018/033/035/037, DD-10–15, ING-J09 and DQ-12/16/18. New engine contracts below are proposed for approval. MUST denotes an inherited or proposed mandatory invariant; it does not imply implementation or verification.

The engine consumes authorized canonical market observations and produces reproducible evaluations and evidence. It does not fetch provider data, recommend securities, predict prices, execute trades, rank investment suitability or calculate expected profits. No LLM is needed for B0. No proprietary financial score, composite intensity score, advisory rating or independent financial indicator calculation is authorized. Future AI research is outside beta and cannot supply missing inputs. The word signal is internal shorthand only; public terminology is technical event (kejadian teknikal). The initial universe is verified supported IDX equities, not necessarily all IDX listings. Only completed daily bars are eligible. Free beta includes all three B0 events and their essential evidence; paid tiers cannot weaken correctness or unlock advice.

## 2. Logical architecture

```mermaid
flowchart TD
 A[Committed canonical revisions] --> B[Durable evaluation handoff]
 B --> C[Eligibility and dependency planner]
 C --> D[Immutable input snapshot]
 D --> E[Approved basic processing]
 D --> F[Rule evaluator]
 E --> F
 F --> G[Outcome and evidence validator]
 G --> H[Revision-aware commit]
 H --> I[Consistent publication boundary]
 I --> J[Market Radar / Explorer / Watchlists]
 H --> K[Coverage and audit records]
 L[Verified correction] --> C
 M[Approved registry and frozen expected manifest] --> C
 M --> F
```

Logical components may run in one modular application and worker; no microservices requirement. The provider adapter remains upstream. The evaluator is a pure condition-matching boundary: no network calls, mutable global state, user preferences, wall-clock-dependent predicates or random choices. Orchestration supplies a fixed input snapshot and versioned configuration. Persistence and publication are separate from mathematical evaluation. A worker cannot directly publish a result that bypasses evidence validation.

## 3. Rule inventory and activation

| Feature | Event code | Candidate predicate at session t | Scope |
|---|---|---|---|
| EVT-001 | VOLUME_SPIKE | volume(t) > 2 × mean(volume of previous 20 eligible sessions) | B0 |
| EVT-002 | PRICE_HIGH_BREAKOUT | close(t) > max(high of previous 20 eligible sessions) | B0 |
| EVT-003 | PRICE_LOW_BREAKDOWN | close(t) < min(low of previous 20 eligible sessions) | B0 |
| EVT-004 | RSI_LOWER_THRESHOLD_CROSSING | Provider RSI14 previous >= 30 and current < 30 | B1 conditional |
| EVT-005 | RSI_UPPER_THRESHOLD_CROSSING | Provider RSI14 previous <= 70 and current > 70 | B1 conditional |
| EVT-006/007 | EMA_UPWARD_CROSSOVER / EMA_DOWNWARD_CROSSOVER | Comparable provider EMA20/50 pairs cross | B1 conditional |
| EVT-008/009 | MACD_UPWARD_CROSSOVER / MACD_DOWNWARD_CROSSOVER | Comparable provider MACD line and signal line pairs cross | B1 conditional |
| EVT-010–013 | Existing catalog codes retained | No active predicate authorized | F deferred |

The three B0 predicates and strict boundaries are approved in PRODUCT_SCOPE and FR-023. Each requires the current completed eligible daily candle and the preceding 20 compatible completed eligible candles. Equality does not match. Zero historical volume sum makes EVT-001 unavailable. For exact comparison use 20 × current volume > 2 × sum of previous volumes, with positive sum; display rounding cannot affect the decision. This equivalent arithmetic is inherited from DD-20, not a financial indicator. Prefer verified equivalent provider measurements only when the exact definition, window, units and lineage are established; pin the source/method in the approved manifest and do not silently switch. B1 requires comparable provider values for both adjacent eligible sessions. Proposed crossing convention for EMA and MACD: previous left <= right and current left > right for upward; previous left >= right and current left < right for downward. Final catalog review must confirm these conventions and provider parameters before activation. No local RSI/EMA/MACD computation, recursive state, seed, warm-up or checkpoint. Repeated threshold-side values are not crossings; repeated rolling matches on distinct sessions may be distinct events. No extra B0 rule or combined recommendation.

DD-11 registry records rule_id, event_type, rule_version, timeframe, parameter_set_id, methodology_ref, required_input_spec_ref, effective_from/to and rule_status. Draft rules cannot publish. Proposed activation: owner-approved immutable manifest pins rule, provider contract (when applicable), source/method, calendar/eligibility, normalization, precision and evidence-template versions; activate at an explicit session boundary after fixture verification. No silent retroactive replacement. Historical evaluation under a new rule version is separately identified; active feed policy and reinstatement finalized in EVENT_LIFECYCLE. B1 and future rules disabled by default. B1 activation requires verified provider contracts, rights, quota/cash capacity, independent condition fixtures, owner approval and prospective manifest activation. F remains deferred. No silent B0 scope reduction. Custom user rules and historical studies require separate scope approval.

## 4. Input and evaluation contract

| Input | Requirement |
|---|---|
| Instrument/session/timeframe | Verified stable identity, eligible session, D |
| Series | Compatible price/volume adjustment basis, currency, units |
| Input revisions | Exact ordered canonical candle revisions and required provider indicator revisions (B1 only) |
| Rule | Active approved version and immutable parameter set |
| Calendar | Versioned eligible session sequence; no assumed weekdays |
| Methodology | Approved basic method, provider contract, comparison and evidence versions |
| Authorization | Current rights for computation, storage and intended display |

Resolve all dependencies as of target session t; no later observation may influence the result. Missing expected observations cannot be skipped or filled with zero, interpolation or a previous close. Holidays and ineligible sessions are not missing bars. Unknown eligibility is not proof of ineligibility. Zero volume is distinct from missing volume; a zero comparison mean makes relative-volume evaluation unavailable pending exact catalog policy. Incomplete or unverified finality blocks confirmed evaluation. A stale historical observation may remain valid for its own session but cannot masquerade as current data. No silent mixing of series, provider histories or adjustment versions.

Proposed internal evaluation request (logical, not wire schema): instrument_id, session_id, timeframe, series_id, rule_id, rule_version, parameter_set_id, input_revision_set_id, methodology manifest reference, run correlation ID. The ordered input revision set includes both adjacent provider observations and their contract lineage when B1 is enabled. Repeated execution on equivalent inputs and versions must yield equivalent outcomes and evidence values. Operational IDs and timestamps may differ; they must not change the mathematical result. Numeric overflow, nonfinite results and undefined arithmetic fail closed. Exact decimal observations and rational operands are mandatory; physical numeric bounds and library selection remain deferred. Derived decimal representation uses 34 significant digits, round-half-even, never for predicates. Never compare rounded display values. NUM-BASIC-v1 and A01 permit no rounded comparison exception for any currently approved rule.

## 5. Outcomes and evidence

| Outcome (DD-12) | Meaning | Effect |
|---|---|---|
| matched | Valid inputs satisfy approved predicate | Candidate event, subject to evidence and publication checks |
| not_matched | Valid inputs do not satisfy predicate | Record evaluated condition; no new event |
| unavailable | Required data, computation or verification cannot be established | Record reason; no confirmed event and no valid negative |

Pending work is an operational state, not a fourth mathematical outcome. Unexpected worker failure remains retryable/failed operational work; do not label it not_matched. At reporting cutoff, unresolved expected work contributes to incomplete coverage. Unavailable reason codes reuse DATA_QUALITY where applicable (FINALITY_UNKNOWN, HISTORY_INSUFFICIENT, BASIS_INCOMPATIBLE, ANOMALY_UNRESOLVED, EVIDENCE_INCONSISTENT); proposed engine-specific codes RULE_VERSION_UNAVAILABLE, BASIC_ARITHMETIC_UNDEFINED, INPUT_REVISION_SUPERSEDED. Final code registry requires review. Unavailable records carry no invented numeric values.

DD-14 evidence MUST contain evaluation reference, exact input revision set, rule and parameter versions, named typed measured values and units, comparison operands/operator/result, lookback or methodology reference, provenance references and limitations. Derived values identify approved basic method version and exact operands (DD-20); provider values identify endpoint, contract and revision lineage. Never label a local derived measurement as provider-supplied. Native factual measurements retain units and are not scores. Active event evidence must be reproducible from authorized retained inputs or another approved reproducibility mechanism. If rights prevent sufficient evidence, block the affected feature and seek owner decision. Evidence validation independently checks consistency with the evaluation and active revision; no credentials or raw unauthorized provider payloads in public output.

Synthetic example (not provider data or a final API schema):

```json
{
  "event_type": "VOLUME_SPIKE",
  "timeframe": "D",
  "rule_version": "example-only",
  "outcome": "matched",
  "measured_values": {
    "current_volume": "3400000",
    "previous_mean_volume": "1000000",
    "relative_volume": "3.4"
  },
  "condition": {"operator": ">", "threshold": "2", "result": true},
  "lookback_sessions": 20,
  "unit": "synthetic_units",
  "source_kind": "synthetic"
}
```

This abbreviated example omits mandatory production references and cannot pass production evidence validation. Decimal strings are illustrative, not a serialization decision. Proposed Indonesian Ringkasan: “Volume perdagangan pada sesi ini mencapai 3,4 kali rata-rata volume selama 20 sesi perdagangan sebelumnya.” Detail teknikal includes measured values, units, comparison, rule version, source, observation/detection times and limitations. Use deterministic versioned templates, no causal speculation or transaction suggestion. Both layers available without payment. Missing evidence blocks active publication rather than generating generic text.

## 6. Scheduling and dependency planning

Trigger evaluation after durable validated canonical commit or verified correction, not a user opening a chart. ING-J09 hands off work atomically or recoverably with commit. A reconciliation job detects missing work. Freeze DD-21 expected scope before evaluation from eligible instrument-session-rule combinations and approved activation manifest. Record exclusions separately; disabled/deferred rules and verified ineligible pairs are excluded. Missing inputs, unavailable, pending and failed entries remain in the denominator. Unknown eligibility requires reconciliation, not silent exclusion. Changes are approved, versioned and prospective; preserve historical denominators and audit legitimate corrections. DD-22 running work counts as pending. At cutoff each expected entry contributes exactly once to matched, not_matched, unavailable, pending or failed based on current accepted generation. Deduplicate scheduled work; bound queue, concurrency, deadlines and retry attempts. No upstream API call from evaluator; request repair through ingestion under quota controller if authorized.

For each target, resolve dependencies, resolve verified provider values where enabled and compute approved reusable basic measurements, evaluate active rules, validate evidence, commit outcome and publish eligible scope. Share basic measurements only when instrument, series, target, methodology, parameters and exact inputs match. A missing dependency in one rule does not block unrelated valid rules if isolation is demonstrable. Prioritize integrity corrections and core daily work; historical experiments cannot starve B0. Candidate NFR-018 p95 <=15 minutes from availability of all required validated inputs to completed evaluation/publication; track committed evaluation latency (EVT-M08) and publication lag separately; not exchange-close SLA. Track unavailable and overdue work separately. No fixed worker count, batch size or schedule committed.

## 7. Identity, concurrency and durable effects

Proposed logical event key: instrument_id + timeframe + session_id + event_type + rule_version (consistent with FR-023); rule version must unambiguously identify the approved rule for that event type. If future multiple rule variants are needed, revise identity explicitly before activation. Series is pinned by manifest and evidence; never create competing active events from incompatible series under the same key. Evaluation equivalence key additionally includes rule_id, parameter set, input revision set and methodology manifest. Physical IDs, unique indexes and hashing algorithm deferred. Hashes alone are not evidence; verify canonical equivalence and rights before retention.

Use at-least-once processing with idempotent effects. Claim work atomically with bounded lease and fencing or equivalent. Before commit verify worker ownership, current input revisions and activation/publication generation. A stale worker cannot replace a newer result. Repeated identical evaluation must not create duplicate active events or inflate coverage. Commit evaluation, evidence, event revision and recoverable publication work atomically or with equivalent recoverable consistency. Acknowledge only after durable outcome. Crash before commit replays; crash after commit reconciles without duplicate effects. Retry only transient operational failures with bounded policy. Deterministic invalid inputs require repair or configuration change, not endless retries. Quota reservations remain upstream.

## 8. Corrections and lifecycle boundary

When DD-19 correction is verified, determine earliest affected input and all dependent evaluations. For a 20-session rolling baseline, a corrected bar may affect its own evaluation and the following 20 eligible sessions; exact dependencies depend on rule and changed fields. For B1 provider crossings, examine the corrected observation session and next eligible session, plus every additional provider-revised observation and its dependent crossings. No recursive local indicator replay. Re-evaluate previous nonmatches as well as matches. If affected evidence is suspect, suspend publication before repair; generation fencing must cover both commits and publication work. Corporate action basis changes may require full compatible series rebuild. Do not splice incompatible histories.

| Previous state | Re-evaluation | Proposed effect |
|---|---|---|
| No active event | matched | Create confirmed event with actual detection time and historical observation time |
| Active event | matched, changed evidence | Corrected revision; preserve original detection time |
| Active event | not_matched | Retract with reason and superseded revision reference |
| Active event | unavailable | Suspend affected active publication; do not claim valid non-match |
| Any | equivalent result/evidence | No duplicate revision |

EVENT_LIFECYCLE v0.1.0 and ADR-005 control transitions, reinstatement, visibility and unavailable-correction disposition; see §16. DD-13 statuses remain confirmed/corrected/retracted; suspension is a publication control, not an invented lifecycle enum. Preserve authorized revision history and correction timestamps. Block inconsistent affected views while recomputation proceeds; last valid historical data may be shown only if authorized, explicitly labeled and not known misleading. Retracted events excluded from active feeds. Cache invalidation and restore reconciliation must prevent resurrection. No market-wide atomic publication requirement; publish independently consistent scope with explicit coverage.

## 9. Publication and product interfaces

Market Radar consumes active event revisions and coverage metadata; Explorer and Watchlists consume the same active evidence. Neutral default order is observation session descending, canonical qualified symbol ordinal ascending, event type code ascending, stable event ID ascending (A03); never expected profit. Filters by event type, symbol and date. No ranking by attractiveness, urgency or predictive confidence. Public output includes observation session, source, timeframe, rule version, evidence, freshness, limitations and correction state. Separate observed_at, evaluated_at, detected_at and revised_at; store UTC instants, display IDX context in Asia/Jakarta. Historical event discovered today is not today's market observation.

No matching events is only valid for completely evaluated selected scope; otherwise disclose partial/unavailable results. Example: “Belum ada kejadian yang terdeteksi dari data yang berhasil diperiksa. Sebagian kondisi belum dapat diperiksa.” No notification or billing dependency in B0. Future alerts consume authorized published revisions only and need separate correction/delivery policies. No direct public provider ratings or recommendation fields. No AI, billing or notification dependency in beta core; optional alerts need separate approval. Basic Pulse remains independent of provider breadth/movers and the condition engine; do not infer full-market coverage. Accepted API_DESIGN v0.3.0 and DATABASE_DESIGN v0.2.0 control interfaces and logical persistence; unresolved physical mappings remain deferred.

## 10. Observability, safety and metrics

Record run ID, manifest version, expected scope, matched/not_matched/unavailable counts, pending/failed work, queue lag, basic processing duration, publication lag, duplicate suppression, revision conflicts, correction backlog and sanitized reason codes. Restrict operator access and audit activation, suspension, replay and restoration. No private watchlists, credentials or unauthorized payloads in logs. Synthetic/test lineage cannot enter production. On restart reconcile ownership, committed outcomes, handoffs and active generations. On restore verify rights, deletion, revisions and evidence before publication.

Use EVT-M01 evaluation coverage = successfully evaluated eligible combinations / expected eligible combinations; EVT-M02 precision and EVT-M03 recall against independent reference fixtures/samples, including non-events; EVT-M04 evidence completeness; EVT-M05 correction rate and EVT-M06 correction latency per SUCCESS_METRICS. Zero denominator N/A. EVT-M07 reports mutually exclusive outcome counts; EVT-M08 measures validated-input-ready to committed evaluation latency. Pending, failed and unavailable are not successful evaluations. Missing telemetry is unknown, not zero. Deduplicate by logical scope, not attempt count. Separate DAT coverage from rule coverage. Precision/recall measure mathematical correctness, never future returns. Hard evidence and advice/rights invariants cannot be waived by performance targets. Numeric sample sizes and operational alert thresholds deferred. Critical integrity or rights incidents contain affected output immediately and follow FR-027/DATA_QUALITY.

## 11. Acceptance tests and traceability

All tests specified, not executed. Use synthetic fixtures and independent reference calculations; authorized provider samples only after M01 controls. Exact basic arithmetic and provider-value comparison fixtures finalized in revised catalog/indicator artifacts; independent references must not recreate financial indicator formulas. Test evidence includes ID, fixture version, manifest, input revisions, expected/actual result, environment, reviewer and disposition.

| Test | Scenario | Expected result | Trace |
|---|---|---|---|
| ENG-T01 | Unsupported instrument/timeframe | No confirmed evaluation | DQ-03/05 |
| ENG-T02 | Incomplete daily candle | Unavailable | DQ-05 |
| ENG-T03 | Missing required history | Unavailable, not negative | DQ-12 |
| ENG-T04 | Holiday in lookback | Eligible session sequence used | DQ-04 |
| ENG-T05 | Current bar included in baseline fixture | Reference rejects incorrect baseline | EVT-001–003 |
| ENG-T06 | Volume 3.4× and exactly 2× | Candidate match and non-match respectively | EVT-001 |
| ENG-T07 | Zero mean volume | Unavailable ratio | DQ-12 |
| ENG-T08 | Close equals prior high/low | No strict breakout/breakdown | EVT-002/003 |
| ENG-T09 | RSI 32→28, then 28→27 | First crossing only with verified comparable provider values and enabled B1 | EVT-004 |
| ENG-T10 | RSI 68→72, then 72→73 | First crossing only with verified comparable provider values and enabled B1 | EVT-005 |
| ENG-T11 | Later candle added | Prior as-of result unchanged | NFR-007 |
| ENG-T12 | Incompatible adjustment series | Block affected calculation | DQ-09 |
| ENG-T13 | Undefined/nonfinite arithmetic | Unavailable; no fabricated value | DQ-16 |
| ENG-T14 | Identical input replay | Equivalent result, no duplicate event | NFR-008 |
| ENG-T15 | Crash before commit | Recover work safely | ING-T07 |
| ENG-T16 | Crash after commit | Reconcile handoff, no duplicate | ING-T08 |
| ENG-T17 | Expired worker / superseded inputs | Stale commit rejected | ING-T09 |
| ENG-T18 | Historical rolling correction | All affected windows re-evaluated | FR-025 |
| ENG-T19 | Provider indicator correction (supersedes recursive fixture) | Re-evaluate affected adjacent crossings and additional provider revisions; no local replay | FR-025/DQ-19 |
| ENG-T20 | Match becomes non-match | Retract consistently | DQ-18 |
| ENG-T21 | Correction inputs unavailable | Suspend affected output, no false negative | BR-04/09 |
| ENG-T22 | Missing or mismatched evidence | Block active publication | DQ-16 |
| ENG-T23 | Partial coverage, zero matches | Disclose incomplete scope | FR-003/024 |
| ENG-T24 | Draft or retired rule scheduled | No unauthorized active publication | DD-11 |
| ENG-T25 | Synthetic or unauthorized lineage | Block production output | DQ-01 |
| ENG-T26 | Restore older publication state | No resurrection of retracted events | NFR-023 |
| ENG-T27 | Advice-like output or paywalled evidence | Reject output; remediate | NFR-037/BR-03 |
| ENG-T28 | Independent reference sample | Report precision/recall and coverage correctly | EVT-M01–04 |
| ENG-T29 | Two returned candles, unknown finality or units | B0 unavailable; no inferred readiness | DQ-T25 |
| ENG-T30 | B1 disabled, stats endpoint fails | No B1 manifest entry; B0 independent | DQ-19/21 |
| ENG-T31 | Enabled B1 with only current RSI | Unavailable; no local or AI fallback | DQ-T28 |
| ENG-T32 | Provider parameter or session mismatch | Crossing unavailable | DQ-T29 |
| ENG-T33 | Hidden indicator library or composite score | Reject prohibited processing | DQ-20 |
| ENG-T34 | 300 expected, 240 valid, 40 unavailable, 10 pending, 10 failed | 80% valid coverage; no denominator shrink | FR-024 |
| ENG-T35 | Exact threshold with rounded display value | Exact operands govern, not rounded ratio | DD-20 |
| ENG-T36 | Equivalent provider measurement changes source | Block silent switch; require approved method version | ADR-D02 |
| ENG-T37 | Correction turns prior nonmatch into match | Re-evaluate and create only with valid evidence | FR-025 |
| ENG-T38 | B1 activation without verified quota or rights | Remain disabled | QTA-007 |
| ENG-T39 | Publication worker races correction | Reject stale generation; no inconsistent active views | DD-22 |
| ENG-T40 | M00/M01 not accepted | No production implementation authorization | PRODUCT_ROADMAP |

## 12. Logical evaluation and evidence readiness contract

Proposed processing sequence (not application code):

1. Resolve the frozen DD-21 entry and approved rule/parameter/source versions. A disabled rule is not an expected evaluation; an enabled rule cannot disappear because its inputs are missing.
2. Check current authorization and resolve the exact ordered input revision set, including missing expected slots. For B0, verify all 21 eligible completed daily bars and compatible series; for B1, verify both adjacent provider observations and their contract. Do not substitute a different timeframe, instrument, adjustment basis or session.
3. If a required dependency is unavailable, persist the reason and known lineage without invented operands. If an operational attempt fails, retain failed work and bounded retry policy; do not turn it into a mathematical nonmatch.
4. Apply only the approved basic operation or provider-value comparison. For EVT-001 use exact cross-multiplication with positive baseline sum; for EVT-002/003 use strict extrema comparisons. B1 compares supplied values only. No network, user-specific preference, AI or hidden formula inside the evaluator.
5. Independently validate evidence against exact input revisions, source/method, units, operator, result and template. A matched result with missing evidence cannot publish. Preserve nonmatch evidence sufficient for correctness audit within authorized retention.
6. Commit against the current ownership and input/publication generation. Reconcile evaluation, evidence, event revision, manifest outcome and recoverable publication handoff. Reject stale commits and stale downstream publication attempts.
7. Expose consistent authorized results and explicit coverage/freshness. Reconcile interrupted work and corrections without duplicate active events.

Input readiness is the first instant at which all required validated compatible authorized inputs for the target generation are available; it is not exchange close, request start or job start. Record this separately from evaluation commit and publication time. Missing inputs have no fabricated readiness timestamp. Revisions create a new generation and readiness record; report correction latency separately. Exact physical timestamps, transaction and queue implementation remain deferred.

### Synthetic boundary fixtures

| Condition | Inputs (synthetic, otherwise eligible) | Outcome |
|---|---|---|
| EVT-001 | Prior volume sum 20,000; current 2,000 | Not matched (equality) |
| EVT-001 | Prior volume sum 20,000; current 2,001 | Matched |
| EVT-001 | Prior volume sum zero; current 1 | Unavailable |
| EVT-002 | Prior maximum high 6,000; close 6,000 | Not matched |
| EVT-003 | Prior minimum low 5,800; close 5,799 | Matched |
| EVT-004 | Enabled, verified RSI14 30 then 29 | Matched |
| EVT-005 | Enabled, verified RSI14 70 then 71 | Matched |
| EVT-006 | Enabled, comparable EMA pairs (10,10) then (11,10) | Proposed upward match, catalog confirmation required |
| EVT-008 | Enabled, comparable MACD pairs (0,0) then (1,0) | Proposed upward match, catalog confirmation required |
| Any B1 | Missing prior observation | Unavailable if enabled; excluded if disabled |

These examples are not market observations, indicator calculations, strategy performance tests or recommendations.

## 13. Open decisions and release gates

Proposed decisions: pure condition evaluator, immutable activation and expected manifests, as-of dependency planning, exact basic arithmetic, evaluation equivalence key, deterministic evidence templates, revision-fenced commits and publication, input readiness contract, scoped suspension and 40 acceptance fixtures. NUM-BASIC-v1 representation and lifecycle reinstatement are accepted per ADR-005. Provider contract mappings, evidence templates, physical numeric bounds, physical schema, tagged queue integration, rule activation dates and retention remain open. EMA/MACD exact crossing predicates are accepted but provider methodology and parameters remain unverified. No scoring algorithm, local indicator formula, historical study implementation or AI beta dependency is authorized.

M01 remains open: provider schemas, finality, calendar, units, adjustment, compatible history, revisions, rights, quotas, costs and qualified Indonesian legal review. Supplied API report observed two candles and 502 for stats; neither establishes production readiness or permanent endpoint failure. M00 reconciliation and M01 acceptance plus owner authorization precede production implementation. M03 requires approved revised catalog, indicator contract and scoring boundary, M01/M02 dependencies, independent fixtures and correction/evidence tests. M05 internal alpha and M06/M07 external gates remain separate. No live requests, code implementation, tests or legal verification performed.

## 14. Revision record

Preserved ENG-T01–28 identifiers, pure evaluator, logical event identity, at-least-once idempotency, fencing, correction and publication separation. ENG-T19 explicitly supersedes recursive replay with provider revision dependencies. Added ENG-T29–40 and logical readiness contract; moved EVT-004/005 to conditional B1 per approved scope; retained EVT-001–003 and all existing catalog IDs. Original v0.1.0 unchanged. Draft metadata retained pending owner approval. Historical next-artifact sequence superseded: J4.3 requires separate owner authorization. Wave D2 and artifact 026 are accepted at documentation level.


## 15. J4.2 — controlling numerical and evaluator reconciliation

Sections 15–19 control conflicting historical proposal language. ADR-001 D01–05, A01–04, ADR-005 and EVENT_LIFECYCLE govern; this revision introduces no new methodology. The pure PHP evaluator receives immutable ordered inputs and approved configuration only: no framework, ORM, network, queue, cache, UI, AI, runtime transport, mutable globals, random choices, user preferences or wall-clock predicates. Orchestration owns durable effects. NUM-BASIC-v1 parses finite decimals exactly without binary float conversion; preserve supplied precision and distinguish missing/null/zero. Exact sums, products, extrema and comparisons; rational numerator and positive denominator for nonterminating divisions. Derived decimal representation uses 34 significant digits round-half-even only. No epsilon, rounded exceptions, inferred precision, silent underflow or overflow. Reject unrepresentable/nonfinite inputs. Physical bounds, library and round-trip verification remain open. Display extra precision or exact explanation if rounding obscures a boundary.

B0 requires current plus previous 20 compatible completed eligible daily bars, no skipped expected gaps, synthetic fill or future observation. EVT-001: 20V > 2S with S the exact prior sum and S > 0; zero sum unavailable. EVT-002: current close strictly greater than prior maximum high; EVT-003 strictly less than prior minimum low. Equality is nonmatch. Retain every tied extrema occurrence in chronological session order, exact window and revision references; one representative is insufficient. Optional price/RSI distances are evidence only, not required detection inputs or ranking. Prefer verified equivalent provider measurements only when exact definition, window, units and lineage are pinned; no silent method switch.

B1 disabled: EVT-004 previous RSI14 >=30 and current <30; EVT-005 previous <=70 and current >70; EVT-006 previous EMA20 <= EMA50 and current >; EVT-007 previous >= and current <; EVT-008 previous MACD line <= signal and current >; EVT-009 previous >= and current <. Both observations must be verified comparable adjacent eligible provider sessions. MACD 12/26/9 remains candidate, not observed default. No local indicator formulas, recursive warm-up, hidden library/SQL/chart/LLM fallback. Missing prior/current values unavailable if enabled, excluded if disabled. Activation requires verified methodology/parameters, rights, quota/cost, independent fixtures and owner-approved prospective manifest. EVT-010–013 deferred. No scores, rarity, predictions, recommendations or beta AI.

## 16. Frozen scope, evidence and lifecycle (controlling)

Freeze expected DD-21 entries before evaluation, pin calendar, eligibility, series, source contract, rule/parameter, normalization, precision, methodology and evidence template. At cutoff classify each expected entry exactly once for current accepted generation: matched, not_matched, unavailable, pending (including running/retry wait), failed. Disabled/deferred and verified ineligible entries excluded prospectively; unknown eligibility reconciled, not silently excluded. Missing inputs remain expected. Coverage = (matched + not_matched)/expected, zero denominator N/A. Preserve as-of reports and versioned corrections; invalidated work cannot count as stale success. Publication availability and freshness separate. No matches claim only for completely evaluated selected scope with no misleading publication limitation.

DD-14 evidence retains exact ordered revision set, evaluation reference, rule/parameter versions, typed measurements and units, operands/operator/result, all ties, reference window, methodology/provenance and limitations. Independent validation; authorized reproducibility required, otherwise block. Immutable history subject to lawful retention/deletion. Stable event identity instrument_id + timeframe + session_id + event_type + rule_version; stable event_id, immutable event_revision_id, original detected_at fixed. observed_at verified market instant, never receipt or invented midnight. One authoritative head per identity; active selection slot excludes rule_version, at most one active publishable revision. Prospective activation at explicit session boundary; historical migration separately approved and fenced, preserving manifest accounting. Retirement alone not retraction.

| Prior head | Accepted result | Required effect |
|---|---|---|
| None | matched + valid evidence | Confirmed revision; publication separately gated |
| None | not_matched/unavailable/pending/failed | No event; retain outcome/work |
| confirmed/corrected | equivalent match | No revision; resolve only validated hold |
| confirmed/corrected | changed match or lineage | Append corrected revision |
| confirmed/corrected | valid nonmatch | Append retracted revision with reason |
| confirmed/corrected | unavailable/pending/failed during invalidation | Retain head; suspend publication |
| retracted | valid match | Corrected reinstatement, same ID |
| retracted | nonmatch | Remain retracted, no redundant revision |
| retracted | unavailable/pending/failed | Remain retracted, no resurrection |
| Any | stale or unauthorized | Reject effect |

Equivalence requires exact inputs, methodology, lineage and material evidence, not equal display. On credible invalidation immediately contain affected output, advance generation and record hold. B0 changed fields affect own and next 20 eligible sessions as applicable, including prior nonmatches. B1 own and next crossing plus dependencies of additional provider-revised observations. Calendar/basis/identity changes may require wider reconciliation; unknown impact conservatively contained. Recompute target approved version, not latest by default; canonical revision authority, not arrival order. Rights revocation withholds independently, never fabricates retraction. Clearing one hold never clears others. Neutral order per §9; corrections/reinstatements retain observation session and are not new first detections.

## 17. Durable orchestration, authority and capacity

ADR-004 and DATABASE_DESIGN v0.2.0 govern: bounded lease/token and generation, compute outside long transactions, atomically commit evaluation/evidence/revision/head/manifest outcome and recoverable publication intent. Atomic queue enqueue only when verified; otherwise transactional outbox. Acknowledge durable outcome only; ambiguous commit authoritative lookup before retry. At-least-once delivery, idempotent effects, no exactly-once transport claim. Recheck current input/activation/publication generation, worker ownership, head/slot, rights, evidence and independent holds at commit and publication. Read paths including cache/history/cursors enforce current audience authority. No recall of already delivered bytes. No operator forced match. Repair via ingestion under durable quota reservations across every applicable window U + R + k <= C - S; ambiguous dispatched charges retained, no optimistic refund. No locks across HTTP/SMTP/long compute. Restore independent current rights/deletion/quota/configuration/correction/security authority before reopening; missing authority blocks.

J0 and accepted J3 govern audience and privileged actions outside evaluator: guests public/synthetic only, verified active research with current rights, suspended research denied. Watchlist mutations blocked until verified protective limits approved; feedback verified active. Granular deny-default admin read/mutation/reveal/approval, masked defaults, separate justified recently authenticated audited reveal, independent approval for high-risk changes with immutable binding and current requester/reviewer authority; no self-escalation or single operator exception. Immediate audited protective containment under explicit grant, no wait for reopening reviewer. Exact permission keys and action schemas unresolved. 409 conflict, 412 stale supplied version, 428 missing required version; authorize before disclosure. 202 durable acceptance only. Account/verification/privacy persistence per DB §§20–21; no new engine-owned account state. WMR qualifying authorized research only; ACT-001 168h from registration, eligible unverified remain denominator, ACT-002 unchanged; VER-001/002 separate first committed verification, mature D7/D30 WIB cohorts. No synthetic research credit, raw private identifiers or watchlist/feedback contents in telemetry; missing instrumentation not zero.

R07: NFR-015 independent candidate scenarios: synthetic 1.5x approved peak user request rate without quota overrun; separately sustain approved peak for 60 minutes. Record workload, environment, digest, throughput, latency, errors, CPU/RSS, pool wait, backlog and graceful degradation/recovery; include independent HTTP/CLI/scheduler, overlapping release and recovery budgets. No selected peak or worker count. Evaluation readiness-to-commit and publication lag separate; no exchange-close SLA. Neither scenario executed.

## 18. Proposed reconciliation acceptance additions

All NOT_RUN; original ENG-T01–40 and synthetic examples retained. These supplement, not replace, existing fixtures.

| Test | Scenario | Expected result | Trace |
|---|---|---|---|
| ENG-T41 | Exact threshold obscured by display | Exact equality nonmatch; just above matches; no epsilon | A01/ADR-005 |
| ENG-T42 | Nonterminating ratio round-trip | Exact rational retained; 34-digit representation never predicate | NUM-BASIC-v1 |
| ENG-T43 | Multiple tied highs/lows | All tied sessions chronological with revisions | A02/DD-14 |
| ENG-T44 | Adjacent provider crossing | Missing or incompatible prior unavailable; disabled excluded | EVT-004–009 |
| ENG-T45 | Frozen manifest invalidation | Five exclusive buckets; stale success removed without denominator shrink | DD-21/22 |
| ENG-T46 | Zero expected scope | Coverage N/A; no success claim | ADR-005 |
| ENG-T47 | Ordinal discovery | Session desc, qualified symbol ordinal, type, ID asc | A03 |
| ENG-T48 | Equivalent replay versus changed lineage | No duplicate for exact equivalence; corrected for changed evidence | ADR-005 |
| ENG-T49 | Retracted reinstatement | Valid match corrected same ID and detection time | EVENT_LIFECYCLE |
| ENG-T50 | Independent holds | Rights withholding not retraction; clearing one hold cannot reopen others | ADR-005 |
| ENG-T51 | Active slot version race | One head per identity and one selected revision per slot | DB/ADR-005 |
| ENG-T52 | Correction fanout | Own and next 20 eligible B0; B1 adjacent plus provider revisions; prior nonmatches included | DD-19 |
| ENG-T53 | Ambiguous commit/outbox | Lookup durable outcome; no duplicate effects or stale publish | ADR-004 |
| ENG-T54 | Recovery authority missing | Keep hold; no stale resurrection | ADR-009 |
| ENG-T55 | Protective containment and approval | Immediate audited fence; reopening requires independent current authority | J0-P13–15 |
| ENG-T56 | Separate capacity scenarios | 1.5x headroom and 60-minute approved peak measured separately | NFR-015 |
| ENG-T57 | Audience and measurement | Unauthorized or synthetic render earns no research credit | J0-P02/03/16 |

## 19. Reconciliation and evidence boundary

R08 engine clauses reconciled with A01–04 and ADR-005; Catalog revision remains J4.3. R07 separate capacity wording propagated, measured evidence open. Original inventory, rule rows and ENG-T01–40 retained; ENG-T41–57 proposed. Historical proposal wording in original tables/examples is controlled by §§15–17; no new rule or physical schema approved. J0 account/privacy/administrator contracts remain outside evaluator; exact interfaces unresolved. R01–14, ADR-001–010, A01–04, conditional J3 closure and H-J3-01–04 J5 precedence obligations preserved. Provider methodology, units, calendar, finality, adjustment, rights, legal, quota/cost, numeric library/bounds, runtime, recovery, security and accessibility evidence remain open. M00/M01 open; production implementation requires both accepted and explicit authorization; external release independently gated. No code, provider requests, provisioning or tests performed. J4.3 and J4 closure require separate authorization.
