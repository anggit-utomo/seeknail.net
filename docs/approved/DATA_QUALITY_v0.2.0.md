---
project: Seeknail
document: DATA_QUALITY
version: 0.2.0
status: draft
last_updated: 2026-12-12
depends_on:
  - ADR-001.md@1.0.0
  - PRODUCT_SCOPE.md@0.2.0
  - PRODUCT_ROADMAP.md@0.2.0
  - DATA_DICTIONARY.md@0.2.0
  - DATA_INGESTION.md@0.2.0
  - API_QUOTA_STRATEGY.md@0.2.0
  - DATA_PROVIDER.md@0.2.0
  - EQUTICKS_API_REFERENCE.md@0.2.0
  - FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - NON_FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - SUCCESS_METRICS.md@0.2.0
  - PRODUCT_PRINCIPLES.md@0.2.0
---
# Seeknail — Data Quality

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and authority

Define quality gates for B0 supported IDX equities, completed daily OHLCV, market context and the three approved core technical events. Twenty of 25 original artifacts have been reconciled and approved in conversation; their files remain unchanged. ADR-001 governs conflicting earlier requirements. This draft completes the Market Data Foundation group subject to approval. It does not authorize implementation, live collection or public release.

Quality means correct identity, valid values, compatible history, reproducible evidence, transparent availability and authorized use. A valid historical observation need not be current. A successful HTTP response does not prove valid market data. A matched technical condition is not an investment recommendation. Free and future paid users receive the same correctness and evidence standards.

The original Equticks OpenAPI specifies request parameters and generic object success schemas, not actual OHLCV fields, units, finality, delay or revision semantics. The supplied test report adds provisional samples, not verified production contracts. All applicable provider mappings and operational deadlines require verification under PV-01–14 and API-C01–10. Canonical definitions come from DATA_DICTIONARY.md; this document adds quality controls, not a new provider contract or physical database schema.

## 2. Quality policy and decision model

Quality policy is versioned, effective-dated and auditable. Each check records policy version, check ID, subject/revision, result, reason, assessment instant and authorized evidence reference. Proposed check outcomes: pass, fail, pending, not_applicable (with reason). These are check outcomes, not replacements for DD quality enums. Unknown required facts cannot pass. Optional absent fields cannot be fabricated. Warnings are not permission to bypass hard checks.

| Dimension | Canonical states | Meaning |
|---|---|---|
| Validation | pending, valid, invalid | Structural and semantic validity |
| Completion | completed, incomplete, unknown | Provider finality |
| Freshness | fresh, delayed, stale, unknown | Relative to approved market-aware policy |
| Coverage | complete, partial, unavailable, unknown | Expected universe assessment |
| Evaluation | matched, not_matched, unavailable | Rule-specific result |
| Event lifecycle | confirmed, corrected, retracted | Published event revision state |
| Operational work | pending, running, failed, completed | DD-22 processing state |
| Publication | permitted, suspended | Independent restriction on active output |

Use separate operational dispositions: accept, defer, quarantine, reject, reconcile. Quarantine is restricted diagnostic handling, not a new canonical candle status. A valid but incomplete observation cannot be used as a confirmed daily input. An unresolved anomaly that materially threatens correctness blocks affected evaluation; a verified unusual observation may pass without being altered. An unaffected scope may continue only when isolation is demonstrable.

## 3. Validation catalog

H = hard gate for applicable use; R = review control whose unresolved material findings block affected use. Apply checks before active publication; validate dependent evidence again at read/publication boundary. Each row has a stable ID for tests and audit.

| ID | Class | Check | Failure handling |
|---|---|---|---|
| DQ-01 | H | Rights, permitted purpose and environment | Stop unauthorized processing/display; contain |
| DQ-02 | H | Verified endpoint schema and mapping version; required fields/types | Quarantine affected payload; investigate drift |
| DQ-03 | H | Stable instrument identity and effective-dated provider mapping | Defer ambiguous identity; never merge tickers blindly |
| DQ-04 | H | Verified calendar, session and eligibility | Defer unknown session; exclude only verified ineligible pairs |
| DQ-05 | H | Timeframe D, correct session basis and verified completed status for B0 | Incomplete/unknown not eligible |
| DQ-06 | H | Required OHLCV values present and finite, exact decimal parsing | Invalid or pending; no substitution |
| DQ-07 | H | Positive prices; high >= max(open,close,low); low <= min(open,close) | Reject invalid canonical candle |
| DQ-08 | H | Verified currency, volume units/conversion; volume >= 0 | Block unknown units; missing is not zero |
| DQ-09 | H | Compatible price/volume adjustment and session basis across required series | Block incompatible comparisons |
| DQ-10 | H | Logical identity and one active revision; duplicate replay idempotent | Deduplicate or quarantine conflicting revisions |
| DQ-11 | H | Source, mapping, transformation and timestamp lineage | Block untraceable observation |
| DQ-12 | H | Required compatible lookback, ordered eligible sessions, no fabricated gaps | Rule evaluation unavailable |
| DQ-13 | R | Unexpected price/volume changes, repeated values or timestamp anomalies | Investigate without automatically removing genuine moves |
| DQ-14 | H | Quote change basis verified and comparable; reference positive where required | Suppress unsupported change fields; no quote-as-close |
| DQ-15 | H | Breadth/movers definitions, scope, units, period and denominator | Withhold unsupported aggregate or ranking |
| DQ-16 | H | Rule version, verified provider contract or approved basic processing, exact input revisions and evidence | Block inconsistent event publication |
| DQ-17 | H | Freshness and coverage disclosures consistent with assessed scope | Withhold misleading current/complete claims |
| DQ-18 | H | Correction precedence and consistent active revisions across dependent views | Suspend affected publication until reconciled |
| DQ-19 | H | Provider indicator methodology, parameters, units, session, finality, components and revision compatibility | Disable unverified capability; enabled missing inputs unavailable |
| DQ-20 | H | ADR-001 processing boundary and source attribution | Reject local financial formulas, advisory ratings, scoring and AI fallback |
| DQ-21 | H | Frozen expected manifest and mutually exclusive reporting outcomes | Reject denominator manipulation; reconcile work ledger |
| DQ-22 | H | Basic Pulse comparable subset, verified movement basis and explicit missing counts | Withhold unsupported counts; never claim full-market breadth |

Zero volume requires verified semantics, not just a numeric zero. Do not infer no trades from a missing response or suspension. Do not round inputs to display precision before evaluation. Exact numerical implementation and rounding remain for revised INDICATOR_SPEC.md; no independent financial formulas are authorized. Unknown adjustment is not raw. No interpolation, forward fill, winsorization or synthetic candles in confirmed evaluation. Raw diagnostic records may be retained only if authorized.

## 4. Quality pipeline and quarantine

1. Check rights and environment before requesting or retaining data; enforce quota admission.
2. Decode against verified contract; preserve authorized source reference and mapping version.
3. Resolve identity, calendar, units, basis and finality; normalize without guessing.
4. Validate structure and semantics; assess anomalies and revision precedence.
5. Commit valid canonical observations and durable handoff idempotently. Invalid/pending observations do not replace a valid completed revision. If a credible defect undermines the old revision, suspend affected use rather than silently serve it as correct.
6. Evaluate rule-specific history, calculation and evidence; publish consistent active revisions with coverage/freshness.
7. Record gaps, deferred work and incidents; reconcile under quota and rights controls.

Proposed reason codes: SCHEMA_MISMATCH, IDENTITY_UNVERIFIED, SESSION_UNKNOWN, FINALITY_UNKNOWN, INCOMPLETE_CANDLE, REQUIRED_VALUE_MISSING, INVALID_OHLC, INVALID_VOLUME, UNIT_UNKNOWN, BASIS_INCOMPATIBLE, REVISION_CONFLICT, HISTORY_INSUFFICIENT, EXPECTED_BAR_MISSING, ANOMALY_UNRESOLVED, PROVENANCE_MISSING, PROVIDER_UNAVAILABLE, QUOTA_DEFERRED, RIGHTS_RESTRICTED, EVIDENCE_INCONSISTENT. These are internal reason codes, not Equticks errors. Map to DD states according to context; do not expose sensitive diagnostic detail.

Quarantine record (logical proposal): quarantine_id, subject_ref or permitted fingerprint, provider/endpoint, run_id, mapping_version, policy_version, check_ids, reason_codes, discovered_at, affected_scope, disposition, actor_ref, resolution_ref, resolved_at. Restrict access; redact credentials and private user data. Payload retention is conditional on license, security and retention policy. If payload storage is forbidden, retain only permitted metadata. No direct operator override to valid: resolution requires verified evidence and rerun of all applicable gates. Replay must use versioned mapping and idempotent commit; no silent deletion of audit history where retention is permitted.

## 5. Anomaly detection and corporate actions

Anomaly flags are quality-review triggers, not technical events or forecasts. Candidate checks: absolute close-to-close change, relative volume, abrupt series discontinuity, repeated identical bars across expected sessions, unexpected timestamp ordering, conflicting revisions and cross-field discrepancies. Numeric anomaly thresholds are deliberately TBD; calibrate using authorized samples and known exchange/corporate-action semantics. Do not assume a universal daily price limit or treat extreme moves as errors. A high-volume observation may be the very pattern Market Radar should detect.

For a suspected split, reverse split, rights issue or other corporate action: verify effective session and adjustment methodology; distinguish raw from adjusted prices and volume; establish a compatible series; determine affected historical and provider-observation dependencies; reconcile and retest before publication. Do not infer split ratios from price movement alone. If no authoritative explanation is available, label uncertainty and block comparisons whose basis is unverified. Never fabricate causal narratives.

## 6. Calendar-aware freshness

Use exchange-local session dates (Asia/Jakarta for IDX) and UTC instants. For each expected pair, establish expected_available_at from verified calendar and provider availability policy. Configure a collection deadline, stale boundary, retry cutoff and policy version; all numeric values TBD after PV-05/PV-09 and owner review. Do not equate exchange close with provider finality. Holidays and cancelled sessions create no new expected daily bars; last completed session may remain the appropriate latest observation. Special sessions and suspensions require verified eligibility.

Proposed interpretation for latest-data surfaces: fresh when the required latest valid completed observation is available within current policy; delayed when an expected observation is overdue but within the approved stale boundary; stale when the boundary is exceeded; unknown when the calendar, availability or timing basis cannot be established. Missing latest data remains missing even if last valid history can be shown. Historical views show their actual dates, not a misleading current-data badge. Unknown provider delay is disclosed independently of freshness assessment. A late arrival may restore current availability but must not retroactively improve DAT-002 deadline compliance.

Track observed_at, source_published_at if verified, received_at, ingested_at, detected_at and assessed_at separately. Ingestion lag is not necessarily provider delay. No fixed collection hour, real-time claim or SLA is approved. NFR-018 candidate processing target is measured after all required validated inputs become available, not after market close.

## 7. Coverage and evaluation readiness

Construct expected instrument-session pairs from a versioned universe and calendar before collection. DD-07 partitions expected_count into valid_count, missing_count, invalid_count and pending_count. For daily readiness, valid means validated required completed candle. Pending includes unresolved completion or validation. Each pair has exactly one category at assessment time; excluded pairs are separately reasoned. Unknown denominator or zero expected count yields no numeric coverage ratio. Do not shrink denominator after failure to improve reported quality.

Rule readiness is separate: expected instrument-session-rule combinations are defined by approved rule eligibility and version. Missing required history produces unavailable; processing failure remains a separate operational failed state, not not_matched. Distinguish legitimate pre-eligibility (e.g. rule not applicable under approved policy) from insufficient history in an expected combination. For B0 require 21 compatible completed eligible daily candles, including the current candle and preceding 20. No local indicator warm-up. Zero historical volume mean is unavailable; equality at the strict threshold is not matched. Freeze DD-21 before evaluation; disabled/deferred B1 excluded, enabled missing/pending/failed combinations retained. Running work is grouped with pending at reporting cutoff.

Synthetic example: 800 expected instruments; 740 valid completed, 20 missing, 10 invalid, 30 pending. Coverage = 740/800 = 92.5%. For three rules and an assumed 2,400 eligible combinations, 2,100 matched or not_matched evaluations give 87.5% evaluation coverage. These denominators are illustrative and not actual IDX coverage. A feed with zero matches and 300 unavailable evaluations must disclose the incomplete evaluation scope. Basic Pulse DD-23 counts positive, negative and unchanged comparable observations for a disclosed supported subset; missing/incomparable instruments are disclosed, never counted as unchanged. Provider breadth and movers remain conditional B1, with verified scope and factual ordering only.

## 8. Quality metrics and monitoring

Preserve approved SUCCESS_METRICS.md definitions. Report counts, denominators, scope, policy/rule version, period and missing telemetry; zero denominator is N/A. No arbitrary composite quality score or investment score.

| Metric | Operational use |
|---|---|
| DAT-001 | Valid required daily bars / expected eligible pairs |
| DAT-002 | Valid data available by deadline / expected pairs due |
| DAT-003 | Median/p95 ingestion minus observation time for valid records; report missing separately |
| DAT-004 | Rejected incoming observations / evaluated incoming observations; separate duplicates and missing |
| DAT-005 | Usable provider responses / attempted requests by endpoint; HTTP success separate |
| DAT-006 | Expected B0 pairs with 21 compatible completed eligible bars / expected B0 pairs |
| DAT-007 | Enabled B1 combinations with comparable provider values for both sessions / expected enabled B1 combinations; N/A when disabled |
| DAT-008 | Audited consumed provider observations with complete applicable provenance / audited consumed observations |
| EVT-M01 | Successfully evaluated / expected eligible combinations |
| EVT-M02 | Independently verified correct detections / sampled detections |
| EVT-M03 | Correct detections / reference events in independent sample |
| EVT-M04 | Complete evidence / audited displayed events |
| EVT-M05 | Distinct corrected or retracted events / confirmed events in same mature publication cohort |
| EVT-M06 | Median/p95 verified defect to visible correction/retraction |
| EVT-M07 | Mutually exclusive matched, not_matched, unavailable, pending and failed counts |
| EVT-M08 | Median/p95 validated input readiness to committed evaluation; missing/failed separately |

Monitor gap age, quarantine backlog, unknown finality, mapping drift, correction backlog and repeated provider failures as diagnostic counts/distributions, not new approved success targets. Correlate ingestion runs and revision IDs with quota deferrals. Sample both events and non-events independently; document sample selection, rule version and limitations. Mandatory gates require all applicable acceptance fixtures to pass. Numeric coverage/freshness targets, alert thresholds and sampling sizes remain TBD; no measured performance claimed. Evidence completeness is a hard requirement, not an allowable error budget.

## 9. Corrections, incidents and recovery

When a verified correction or suspected material defect arrives: identify scope; contain affected publication; record DD-19 correction and incident; establish authoritative precedence; create immutable revision where permitted; recompute affected rolling and provider-observation dependencies; reconcile evaluations and event revisions; invalidate affected caches; verify all views and direct links; restore only after evidence and authorized approval. A late worker must not overwrite newer verified revisions. If condition remains matched with changed evidence, correct; if no longer supported, retract from active feed and show status on authorized direct links. If inputs remain unavailable, do not publish a confirmed replacement. Preserve distinction between not_matched and unavailable in evaluation records. Exact lifecycle transitions and reinstatement policy belong in EVENT_LIFECYCLE.md.

Proposed severity: critical — unauthorized data exposure, recommendation leakage, systemic incorrect confirmed events or compromised integrity; immediately contain and escalate. High — localized incorrect event, significant stale/missing data or unresolved schema drift; suspend affected scope and investigate. Routine — isolated recoverable gaps or nonmaterial diagnostics; queue repair within quota. Severity depends on impact, not number of records alone. No fixed response-time promise. Follow ADM-002 incident controls and current rights on retention. Recovery from backup must reconcile current corrections, deletions and permissions before serving. Never restore retracted events as active merely because a backup predates the correction.

## 10. Beginner-friendly Indonesian disclosures

Use deterministic templates with verified counts, dates and units; no LLM needed. Keep essential evidence and limitations free. Do not imply all IDX equities were checked unless verified. Use text as well as color; separate observation from detection time. Proposed copy, subject to beginner comprehension and legal review:

| State | Example copy |
|---|---|
| Partial coverage | Data valid tersedia untuk 740 dari 800 saham dalam cakupan pemantauan. Sebagian saham belum dapat diperiksa. |
| No matches, complete evaluation | Tidak ada kejadian teknikal yang memenuhi kondisi ini pada periode yang dipilih. |
| No matches, partial evaluation | Belum ada kejadian yang terdeteksi dari data yang berhasil diperiksa. Sebagian data belum dapat diperiksa. |
| Insufficient history | Data historis belum cukup untuk memeriksa kondisi ini. |
| Unknown delay | Waktu keterlambatan data dari penyedia belum dapat dipastikan. |
| Stale latest data | Data terbaru belum tersedia. Data terakhir yang valid berasal dari [tanggal dan waktu]. |
| Corrected event | Informasi kejadian ini telah diperbarui setelah koreksi data. |
| Retracted event | Kejadian ini tidak lagi ditampilkan sebagai hasil deteksi aktif karena data pendukungnya telah dikoreksi atau tidak dapat dipastikan. |

Templates must not render placeholders as actual values. Show source attribution as authorized, session date, observation time, rule/version and limitations. Avoid claims such as “tidak ada peluang”, “saham aman”, or “sinyal pasti”. Test comprehension using UX-001 and JT-002/003/004/006/009. All example counts are synthetic.

## 11. Acceptance tests

All tests are specified, not executed. Use synthetic fixtures and independently computed references; live verification only when authorized and quota-budgeted.

| ID | Fixture | Expected result |
|---|---|---|
| DQ-T01 | Missing required field or schema drift | No valid canonical record; diagnostic reason |
| DQ-T02 | Ticker reused or mapping ambiguous | No identity merge or confirmed evaluation |
| DQ-T03 | Holiday versus missing expected session | Correct denominator and gap treatment |
| DQ-T04 | Unknown finality after close | No confirmed daily event |
| DQ-T05 | High below close, negative price or nonfinite number | Reject invalid candle |
| DQ-T06 | Missing volume versus verified zero | Distinct states; no fabricated zero |
| DQ-T07 | Unknown lots conversion | Block canonical volume |
| DQ-T08 | Mixed adjusted/raw series | Block incompatible comparison |
| DQ-T09 | Identical replay and conflicting revision | Idempotent replay; conflict quarantined |
| DQ-T10 | Genuine extreme move with verified data | No arbitrary clipping or deletion |
| DQ-T11 | Suspected corporate action without evidence | No invented ratio or cause; affected comparisons blocked |
| DQ-T12 | Gap inside required lookback | Unavailable evaluation, no interpolation |
| DQ-T13 | Quote with invalid reference | No change metric; never substitute daily close |
| DQ-T14 | Breadth inconsistent counts or unknown scope | Withhold unsupported aggregate |
| DQ-T15 | Missing latest data, valid older history | Label last valid date and freshness limitation |
| DQ-T16 | Late arrival after deadline | Current state may recover; deadline metric unchanged |
| DQ-T17 | Unknown/zero expected universe | No numeric coverage ratio |
| DQ-T18 | Zero matches with partial evaluation | Explicit unavailable scope |
| DQ-T19 | Missing or mismatched evidence revision | Block event publication |
| DQ-T20 | Historical correction affects rolling baseline or provider crossing | Re-evaluate exact dependent windows and reconcile all views |
| DQ-T21 | Correction interrupted or stale worker commits | No inconsistent active publication |
| DQ-T22 | Unauthorized payload retention or synthetic leakage | Contain; no unauthorized display/storage |
| DQ-T23 | Restore backup predating retraction | Reconcile before serving; no resurrection |
| DQ-T24 | Beginner reads partial/stale/corrected state | Understands limitation and non-advisory meaning; record test evidence |

Trace: FR-001–013,022–030; NFR-006–010,017–020,023,027–032,035–037; DD-01–23; ING-T01–30; DAT/EVT metrics; P01–P14. Tests complement rather than replace earlier fixtures. M01 verifies provider feasibility, M02 data quality controls, M03 event reference correctness, M05 end-to-end alpha and recovery; M06/M07 require applicable rights/legal and owner gates.

## 12. API-first readiness and source evidence

The supplied 2026-12-12 report observed HTTP 200 for quotes, candles, search and symbol. Candles returned two bars, with numeric time and volume but no verified unit, finality or adjustment basis. Quotes supplied last, change and changePercent but no observation timestamp or reference basis. These samples may be used for offline decoding fixtures, not as proof of completed history or comparable changes. Stats, breadth, movers and analysis returned plain-text 502; no successful indicator contract exists in the supplied evidence. Empty screen returned 400. Unauthenticated quotes succeeded once; continue documented authentication. Remaining quota headers are not verified caps. No new live verification was performed.

### B0 condition readiness

| Rule | Required inputs and comparison | Unavailable examples |
|---|---|---|
| EVT-001 | Current volume strictly greater than twice mean of previous 20 eligible sessions | Zero baseline, missing bar, unknown unit |
| EVT-002 | Current close strictly greater than maximum prior 20 highs | Missing bar, incompatible adjustment |
| EVT-003 | Current close strictly below minimum prior 20 lows | Unknown finality, incompatible series |

Use exact logical decimal operands; for volume compare 20 times current volume against twice the sum of the previous 20 volumes to avoid display rounding. This is equivalent basic arithmetic, not a new financial indicator. Record DD-20 operands, window, units, method and revision lineage. Prefer a verified provider equivalent only when definition, input window and lineage match; never silently switch source. Equality is a valid nonmatch only with all required inputs valid. Missing expected sessions cannot be skipped. No synthetic fill or local recursive warm-up.

### Conditional provider indicators

DD-10 requires verified provider contract ID/version, indicator name/component, parameters, methodology evidence, instrument, timeframe, session, units, finality, source/receipt times and revision references as applicable. Validate the actual response, not inferred fields. For EVT-004–009 require adjacent eligible sessions with comparable parameter sets and components. A single RSI value cannot establish a crossing; a MACD rating cannot substitute for line and signal values. Unknown methodology or mismatched parameters block consumption. Provider-specific history requirements are unverified. Do not recreate RSI, EMA, MACD, Bollinger Bands or ATR in code, SQL, chart plugins, libraries or AI. Disabled rules are outside the manifest; enabled rules with missing inputs remain expected and unavailable. Optional endpoint failures do not block unrelated B0 paths.

### Correction scope and publication

A corrected B0 candle may affect its own evaluation and up to the next 20 eligible sessions; inspect exact dependencies including prior nonmatches. A corrected provider indicator can affect its own and next eligible crossing, with broader reconciliation if provider revisions extend further. Do not recursively calculate indicators locally. Fence stale workers by current input generation; invalidate affected caches and direct views. Publication suspension is independent of lifecycle. A confirmed record with unresolved evidence must not appear as an active result. Preserve authorized lineage and disclose corrected/retracted status without exposing restricted payloads.

### Additional internal reasons and disclosures

Proposed reasons: PROVIDER_CONTRACT_UNVERIFIED, INDICATOR_INCOMPATIBLE, PROCESSING_PROHIBITED, MANIFEST_INCONSISTENT, PUBLICATION_SUSPENDED, QUOTE_BASIS_UNKNOWN. These extend the internal diagnostic vocabulary, not provider error codes. Use restricted diagnostic detail and deterministic public templates. Examples: “Indikator dari penyedia belum tersedia untuk periode ini.”; “Pemeriksaan data masih berlangsung.”; “Hasil kejadian sementara tidak ditampilkan karena data pendukung sedang diperiksa.” Do not imply disabled indicators were evaluated or unavailable observations were nonmatches.

### Additional acceptance fixtures

| ID | Fixture | Expected result |
|---|---|---|
| DQ-T25 | Observed two-bar response with unknown units/finality | Decode provisionally; no confirmed B0 evaluation |
| DQ-T26 | Valid 21-bar window, volume equals twice mean | Not matched; zero mean separately unavailable |
| DQ-T27 | Current close equals prior maximum high or minimum low | Not matched for respective rule |
| DQ-T28 | Single provider RSI observation | No crossing; enabled evaluation unavailable |
| DQ-T29 | Provider EMA or MACD parameters/components differ | Block incompatible crossing |
| DQ-T30 | Stats/breadth/movers plain-text 502 | Isolate optional failure; no fabricated fallback |
| DQ-T31 | Disabled B1 and enabled missing B1 | Disabled excluded; enabled missing retained |
| DQ-T32 | Pending/failed worker and missing history | Distinct outcomes; frozen denominator retained |
| DQ-T33 | Missing quote or unknown comparison basis | No unchanged classification or unsupported aggregate |
| DQ-T34 | Local indicator plugin, advisory rating or AI-generated substitute | Reject prohibited processing/publication |
| DQ-T35 | Provider correction races stale worker | Fence old generation; suspend affected output until reconciled |
| DQ-T36 | Unknown quota, rights or unauthorized AI transfer | Block normal dispatch or transfer; retain only permitted diagnostics |

All 36 fixtures are specifications, not executed tests. Independent B1 fixtures validate matching on supplied values, not recreation of provider formulas. B0 fixtures independently verify basic arithmetic and exact comparisons. TRU-006/007 monitor prohibited processing and evidence access; essential evidence remains free. No AI or billing in beta. Future AI requires separate rights, privacy, grounding and safety approval.

## 13. Decisions and unresolved dependencies

Proposed: 22 validation controls, check outcomes and quarantine dispositions, internal reason codes, anomaly review without automatic clipping, calendar-aware freshness interpretation, separate coverage and rule readiness, correction containment, severity categories, Indonesian templates and 36 acceptance tests. No new physical schema or service architecture. Exact thresholds, deadlines, sample sizes, retention, provider indicator contracts, numerical implementation and lifecycle details remain deferred. Provider schema, units, finality, history, corrections, quota, commercial rights and Indonesian regulatory classification remain unverified. No live API calls, tests, legal verification or application implementation performed. Prior artifacts unchanged. Approval completes Wave D1, not Wave D2 or release authorization. Cross-reference reconciliation: DD-01–23, ING-J01–11, QTA-001–007, PV-01–14 and API-C01–10 remain the governing logical references; no physical schema selected. M00 remains open until Wave D2 approval. M01 remains independently open. Next: EVENT_ENGINE_SPEC.md v0.2.0, followed by EVENT_CATALOG, INDICATOR_SPEC and EVENT_SCORING revisions. Artifact 026 EVENT_LIFECYCLE remains paused until all revision waves are approved. Historical studies remain deferred.

## 14. Change history

| Version | Change | Status |
|---|---|---|
| 0.1.0 | Original quality baseline | Preserved |
| 0.2.0 | ADR-001 alignment; four additional controls and twelve additional fixtures; provider contracts, manifest, subset context and correction boundaries | Draft |
