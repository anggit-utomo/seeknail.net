---
project: Seeknail
document: DATA_INGESTION
version: 0.2.0
status: draft
last_updated: 2026-12-12
depends_on:
  - ADR-001.md@1.0.0
  - PRODUCT_SCOPE.md@0.2.0
  - PRODUCT_ROADMAP.md@0.2.0
  - PUBLIC_BETA_STRATEGY.md@0.2.0
  - PRD.md@0.2.0
  - DATA_DICTIONARY.md@0.2.0
  - EQUTICKS_API_REFERENCE.md@0.2.0
  - DATA_PROVIDER.md@0.2.0
  - FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - NON_FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - SUCCESS_METRICS.md@0.2.0
---
# Seeknail — Data Ingestion

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and scope

Specify the logical ingestion pipeline for B0 supported IDX equities, completed daily candles, instrument metadata and verified market context. Eighteen of the 25 original artifacts have been reconciled and approved in conversation; their metadata remains unchanged. ADR-001 and the approved v0.2.0 dependencies govern this revision. This draft does not authorize live integration, infrastructure purchases or external release. All new policies below are proposals. Intraday streaming, multi-market collection, provider screening, recommendation ratings and user-triggered upstream scans are outside B0. Quotes and Basic Market Pulse are required B0 capabilities, not substitutes for completed candles. Provider breadth, movers and indicators are conditional B1, disabled until individually verified and approved. No beta AI or billing.

Source authority: the supplied Equticks OpenAPI documents GET /api/candles with symbol, optional timeframe, count, adjustment and session; success responses are generic objects. There is no documented date-range or pagination contract. The supplied 2026-12-12 test report observed HTTP 200 for quotes, candles (two bars), search and symbol; HTTP 502 plain text for stats, breadth, movers and analysis; screen returned 400 for an empty body. Observed fields are provisional, not verified production contracts. Plan limits, finality, delay, units, correction semantics and rights are unverified. Never infer provider fields from canonical DD definitions.

## 2. Pipeline and boundaries

```mermaid
flowchart TD
 A[Verified universe and calendar] --> B[Plan collection units]
 B --> C[Rights and quota admission]
 C --> D[Provider adapter]
 D --> E[Decode and normalize]
 E --> F[Validate and reconcile]
 F --> G[Commit canonical revisions and checkpoint]
 G --> H[Durable evaluation handoff]
 H --> I[Basic processing and condition engine]
 I --> J[Consistent publication]
 F --> K[Unavailable or quarantined scope]
 K --> L[Coverage and incident assessment]
 J --> L
```

Separate scheduling, provider access, canonical persistence, evaluation and publication responsibilities. Shared collection serves authorized users without per-view provider calls. A single deployable worker or multiple processes may implement these boundaries later; no queue, database or framework is mandated here. Data access and storage must follow approved rights policy at every stage, including diagnostics and backups.

## 3. Collection jobs

| ID | Job | Trigger / purpose | Output |
|---|---|---|---|
| ING-J01 | Universe reconciliation | Bootstrap and approved periodic refresh | DD-01/02 verified identities and eligibility |
| ING-J02 | Calendar reconciliation | Bootstrap, periodic refresh and announced changes | DD-03 versioned sessions |
| ING-J03 | Historical bootstrap | Newly eligible instrument or approved series | DD-04/05 validated history and gaps |
| ING-J04 | Daily collection | Verified session and provider availability policy | Completed daily revisions |
| ING-J05 | Gap repair | Missing expected observation within recoverable history | Reconciled observation or explicit unavailable |
| ING-J06 | Revision reconciliation | Overlap scan or authorized correction notice | DD-19 correction and affected scope |
| ING-J07 | Quote collection | Approved snapshot cadence and batch limits | DD-06 quote snapshots |
| ING-J08 | Market context | Approved comparison period and availability | DD-07/23 Basic Pulse; DD-08/09 conditional context |
| ING-J09 | Evaluation handoff | Committed eligible input or correction | DD-21/22 manifest-linked durable evaluation work |
| ING-J10 | Recovery reconciliation | Restart, restore or interrupted publication | Recovered work and consistency assessment |

| ING-J11 | Provider indicator collection (conditional B1) | Individually approved contract and activation | DD-10 comparable provider values and revision lineage |

Job identifiers are logical categories, not queue names. J11 is a proposed new category, disabled by default. J08 Basic Pulse consumes validated quote observations independently of optional provider breadth/movers. J11 must not dispatch until its endpoint, parameters, adjacent-session retrieval, rights and budget are verified. No local indicator fallback. J07/J08 depend on verified semantics and rights; inability to deliver required B0 context requires owner review, not silent scope removal. Search is not a documented full instrument master; obtain an authorized universe and calendar independently if necessary. No automatic provider substitution.

## 4. Scheduling and eligibility

Use Asia/Jakarta exchange-local session dates and UTC instants. Build expected instrument-session pairs from versioned calendar, instrument eligibility and coverage policy before collection. Freeze DD-21 expected instrument/session/rule entries before evaluation using approved universe, calendar and activation versions. Disabled/deferred rules and verified ineligible pairs are excluded with reasons; missing data, failures and pending work never remove expected entries. Scope changes are prospective and approved; retain historical denominators and audit legitimate corrections. Holidays and cancelled sessions are not missing bars; suspensions and no-trade sessions follow verified eligibility semantics. Unknown calendar or identity blocks affected evaluation. Do not assume weekdays or fixed close times.

Proposed daily sequence: reconcile eligibility; wait until verified provider availability window; reserve quota; collect eligible instruments; validate finality; commit; enqueue evaluation; assess coverage; repair eligible gaps within budget; publish consistent results with limitations. Exchange close alone does not prove finality. A response with unknown completion remains unavailable for confirmed events. Polling intervals, finality buffer, collection deadline and retry cutoff remain TBD after PV-05 and PV-09. Do not poll indefinitely.

Maintain a schedule version, target session, universe version and collection run identifier. Repeated scheduler ticks must not create duplicate logical work. Late sessions or calendar changes invalidate affected plans and trigger reconciliation. On non-trading days, do not generate a new daily candle or event; authorized repairs and metadata jobs may still run. No promise of real-time freshness.

## 5. Bootstrap, incremental updates and backfills

For each instrument and compatible series, establish the required history from approved PRODUCT_SCOPE v0.2.0. EVT-001–003 require current plus preceding 20 compatible eligible completed sessions. Conditional EVT-004–009 require verified comparable provider RSI, EMA or MACD components for previous and current adjacent eligible sessions, not locally calculated values or initialization history. No 116/301/157-bar local warm-up, recursive checkpoints or hidden financial formula fallback is authorized. Twenty-one requested bars are not a guarantee of usable history. Additional history for charts must be authorized and within plan limits.

Bootstrap requests use documented symbol, timeframe D and verified count; adjustment/session values or defaults require evidence. Sort normalized observations by verified session, deduplicate and compare against expected sessions. Do not invent date-range, cursor or pagination parameters. If count limits or recent-window semantics prevent retrieving older gaps, mark those gaps unavailable and escalate; repeated identical calls are not a backfill strategy. An alternative authorized historical source requires owner approval, compatibility testing and rights review.

Incremental collection requests a configurable recent overlap window (TBD) to obtain the latest completed bar and detect revisions. Maintain a per-series high-water mark for latest committed session and a separate gap ledger; a high-water mark does not prove contiguous history. A checkpoint advances only after durable canonical commit. A missing older bar must not be skipped because a newer bar arrived. Repeated identical observations are no-ops; changed observations enter correction workflow. Do not overwrite a valid completed bar with incomplete or unverified data.

Prioritize essential current-session collection and critical corrections, then history required for B0, then optional refreshes, subject to rights and reserved budgets. Prevent starvation of necessary repairs with an approved allocation policy. Bootstrap in bounded cohorts; do not classify an instrument as successfully evaluated until required inputs are valid. Already expected instruments remain in the frozen manifest even if bootstrap fails. Expose actual supported/evaluated scope rather than claiming all IDX equities.

## 6. Job lifecycle and concurrency

Proposed logical work identity: job category + provider + target scope + target session/window + configuration version. Attempt identity is separate; each dispatch records DD-17 and correlation ID. States: planned, ready, running, deferred, succeeded, partial, failed, cancelled. These are job states, not DD-17 attempt outcomes; map attempts to pending/succeeded/failed/deferred independently. A partial job has explicit per-unit results; success means required units committed or reconciled, not merely HTTP 200.

Workers claim work atomically with bounded leases or equivalent ownership, renew while active, and use fencing/version checks to prevent expired workers committing stale results. Reclaim expired work after reconciliation. Bound concurrency per provider and workload, queue depth, request deadlines, batch size and retry attempts; exact values deferred. Avoid overlapping writes to the same logical candle or active revision; concurrent updates require compare-and-set or equivalent transactional protection. Never use arrival order alone to decide which conflicting revision is authoritative.

Use at-least-once processing with idempotent effects as a proposed delivery model, not an exactly-once network guarantee. Durable commit and downstream handoff must be atomic or recoverably linked (e.g. transactional outbox, or equivalent). Acknowledge work only after durable outcome; if crash occurs after commit before acknowledgement, replay must not duplicate data or events. A reconciliation job finds committed inputs lacking evaluation work. Keep job payloads minimal and free of credentials.

## 7. Provider admission and failures

Unknown quota capacity blocks normal dispatch; bounded feasibility probes require separate authorization. Before every dispatch verify endpoint allowlist, authorized scope, credentials configuration, plan entitlement, rights, applicable quota windows, in-flight reservations and retry deadline. Reserve budget atomically across workers. Reconcile conservatively after timeout or ambiguous consumption; do not assume failed calls are free. Missing headers are unknown unless verified uncapped. Parse documented X-Quota-Remaining, X-Quota-Period-Remaining and Retry-After into DD-18; account for concurrent/out-of-order responses. Observed remaining counts 29998/299998 to 29990/299990 are not total caps. Quota reset semantics and charging units remain unverified. Admission must protect recovery reserve and satisfy every applicable verified window atomically. Pause optional B1 first; no silent reduction of B0. Detailed accounting follows API_QUOTA_STRATEGY.md.

| Failure | Required behavior |
|---|---|
| INVALID_INPUT / 400 | Stop affected request, investigate configuration; no blind retry |
| NOT_FOUND / NO_DATA | Verify identity or availability; no zero substitution |
| TIER_LIMITED / 403 | Stop unsupported work; no automatic purchase |
| RATE_LIMITED / 429 | Defer, honor valid Retry-After and recheck budgets |
| UPSTREAM_TIMEOUT / UPSTREAM_UNAVAILABLE / 5xx | Bounded eligible retries with backoff and jitter |
| INTERNAL / unknown error | Sanitize diagnostics; conservative classification and bounded retry only if justified |
| Malformed or changed success schema | Quarantine affected scope; investigate mapping drift |
| Rights revoked or unknown | Block affected access, storage and publication as applicable |

Status-to-code mappings are not guaranteed. Use finite timeouts and deadlines, avoid retry storms, and apply shared cooldown where provider semantics warrant. Retry only eligible reads; no screen POST in B0. Candidate 70% warning and 85% protective thresholds inherited from NFR are provisional. Never exceed authorized caps; pause optional work and expansion when capacity is insufficient.

## 8. Validation and normalization

Decode only verified endpoint-specific contracts. Validate identity and effective mapping, session, timeframe, currency, units, finite decimal values, OHLC relationships, nonnegative volume, compatible series, finality and provenance. Retain verified provider volume units; convert lots to shares only with verified conversion and versioned lineage; zero volume requires verified semantics. No interpolation, forward fill or guessed timestamps. Unknown adjustment basis is not raw. Preserve raw and adjusted series separately; do not mix incompatible price or volume bases. Use DD-15 lineage with mapping and normalization versions, receipt and ingestion times, rights policy and authorized source evidence. Raw payloads or hashes retained only if permitted.

A valid completed candle must satisfy DD-04/05. Partial/invalid observations are diagnostics, not canonical valid candles. For multi-record responses, isolate independently verifiable records only when contract semantics permit; otherwise quarantine the response scope. Track missing, invalid, incomplete and unknown separately. A 200 response does not prove completeness. No synthetic fixtures in production. Quotes cannot fill missing candle closes; breadth/movers require verified universe, comparison period and timestamp. Provider ratings remain restricted. Preserve unknown quote observation time and comparison basis; receipt time is not market time. Basic Pulse counts only compatible verified change observations for its disclosed subset; missing or invalid values are unavailable, not unchanged. Suppress aggregate if denominator or comparison basis is unknown.

## 9. Persistence, revisions and publication

Logical candle identity is instrument + timeframe + session + series. Maintain immutable revisions where authorized and one active revision per identity. Compare normalized values and meaningful provenance under a versioned equivalence policy; identical replay must not create duplicate active revisions. Record attempt lineage separately from content identity. Conflicting values without verified precedence require quarantine/reconciliation, not last-write-wins. Physical constraints and transaction isolation deferred.

When a correction is established, record DD-19 old/new references, reason, discovery time, affected scope and status. For B0 invalidate the corrected session and up to the next 20 eligible sessions whose approved input windows include the corrected bar; determine exact affected entries from lineage and calendar, including previously unmatched or unavailable evaluations. For B1 a corrected provider value can affect the crossing at its session and the next eligible session; broader provider revisions require reconciliation of all affected snapshots. No recursive local indicator replay. Exact dependency policy follows revised EVENT_CATALOG and INDICATOR_SPEC; older conflicting requirements are superseded by ADR-001. Corporate actions may revise a whole series: verify basis, rebuild compatible history and do not silently splice. Re-evaluate affected rules using exact input revisions and approved rule versions. Previously unmatched conditions may become matched; matched events may remain corrected or become retracted. Unavailable recalculation must not be presented as a valid non-match. Preserve authorized audit history and original detection time where applicable.

Publish only when the active evidence, evaluation and observation revisions agree. Use a versioned publication boundary or equivalent consistency mechanism across Radar, Explorer and Watchlists. During correction, block affected inconsistent output or show explicitly labeled last valid historical data only if still authorized and not known misleading. Retracted events excluded from active feed; traceable correction disclosure remains subject to rights. Do not let cache refresh resurrect superseded events. No market-wide atomic batch required: publish independently valid scope with explicit partial coverage.

## 10. Coverage, freshness and observability

Assess DD-07 coverage against expected eligible pairs, not returned rows. Track validated completed bars, missing, invalid, pending and unavailable separately; DD-22 work states are independent of DD-12 outcomes and DD-13 lifecycle. Each expected entry contributes once to matched/not_matched/unavailable/pending/failed (running counts as pending); valid coverage = (matched + not_matched)/expected. Publication suspension is independent of lifecycle; zero expected denominator is N/A. Evaluation coverage is separate from candle coverage. No matching events may be stated only for evaluated scope; partial or unavailable coverage must be disclosed. DD-16 freshness uses verified calendar and provider availability policy; last valid observation time distinct from receipt and detection. Unknown delay remains unknown. Historical data may remain valid while latest data is stale.

Trace DAT-001–008, EVT-M01–08, OPS-M04–06 and CST-004 from SUCCESS_METRICS. Measure candidate NFR-018 p95 processing lag <=15 minutes from availability of all required validated inputs to completed evaluation/publication; measure EVT-M08 committed evaluation latency separately; separately report overdue and unavailable units, queue delay and upstream delay. Record run ID, expected/processed/valid/missing counts, attempts, sanitized errors, latency, quota observations, checkpoint, mapping version and correction backlog. No secrets, private watchlists or unauthorized payloads in logs. Alert operator on missed deadlines, schema drift, repeated failures, quota pressure, stuck leases, inconsistent revisions or rights incidents. Numeric alert thresholds and retention deferred.

Example beginner-facing copy (synthetic): “Data valid tersedia untuk 740 dari 800 saham dalam cakupan pemantauan. Sebagian saham belum dapat diperiksa.” If no valid data: “Data belum tersedia. Kami belum dapat memeriksa kejadian teknikal pada periode ini.” Do not imply no events occurred or recommend trades.

## 11. Recovery and release controls

On restart reconcile leases, durable checkpoints, in-flight quota reservations, active revisions and pending evaluation handoffs. On restore apply current rights and deletion policies, verify lineage and correction history, reconcile missing data and prevent resurrection of retracted events. Keep affected output blocked until validation and authorized restoration. Candidate RPO 24h and RTO 8h inherited from NFR; correctness overrides recovery speed. Incident workflow follows FR-027; operator suspension and restore require restricted authorization and audit.

Before authorized live testing: owner approval, test-use rights, secure credentials, approved quota/cost budget, verified mappings or explicit discovery plan, stop conditions and synthetic contract fixtures. Before production implementation: accepted M00 and M01 plus explicit owner authorization. Before external beta: M01 feasibility, applicable written rights and Indonesian legal review, verified B0 coverage/history/finality, reliable ingestion and correction tests, monitoring, backup/recovery, capacity and owner release approval. No automatic release on document approval.

## 12. Acceptance tests

All tests are proposed and not run. Use synthetic fixtures for failure/load tests; live contract tests only within authorized scope.

| ID | Scenario | Expected result |
|---|---|---|
| ING-T01 | Holiday or cancelled session | No false missing bar or new event |
| ING-T02 | Unknown finality after close | No confirmed evaluation |
| ING-T03 | Bootstrap returns fewer bars | Insufficient history explicit |
| ING-T04 | Older gap outside accessible window | Unavailable; no invented pagination |
| ING-T05 | Out-of-order observations | Session ordering and gap ledger correct |
| ING-T06 | Duplicate scheduler tick / replay | One logical work effect, no duplicate active candle |
| ING-T07 | Crash before commit | Retry without partial committed effect |
| ING-T08 | Crash after commit before acknowledgement | Recover handoff; no duplicate effects |
| ING-T09 | Expired lease and competing worker | Stale worker cannot overwrite newer revision |
| ING-T10 | Concurrent quota reservations | No admission beyond verified budget |
| ING-T11 | 429 or ambiguous timeout | Deferred/bounded retry; conservative accounting |
| ING-T12 | Malformed schema or unknown units | Quarantine affected scope |
| ING-T13 | Missing versus verified zero volume | Distinct states |
| ING-T14 | Incompatible corporate-action series | Block comparison; reconcile history |
| ING-T15 | Historical correction affects provider RSI | Reconcile provider revisions and affected adjacent-session crossings; no local formula |
| ING-T16 | Correction invalidates event | Retract active event consistently across views |
| ING-T17 | Partial coverage and zero matches | Disclose unevaluated scope |
| ING-T18 | Provider outage / stale snapshot | Labeled authorized last valid data or unavailable |
| ING-T19 | Restore older checkpoint | Reconcile rights, revisions and pending work |
| ING-T20 | Rights revoked / synthetic lineage | Block unauthorized or synthetic publication |

| ING-T21 | Stats, breadth and movers return 502 while disabled | Core jobs independent; no optional expected entries |
| ING-T22 | Enabled crossing has only current provider value | Unavailable; no inferred previous value |
| ING-T23 | Missing quote timestamp or comparison basis | Preserve unknown; suppress unsupported aggregate |
| ING-T24 | Frozen manifest has missing history and failed work | Denominator unchanged; separate outcomes |
| ING-T25 | Prior volume corrected | Re-evaluate exact dependent windows including nonmatches |
| ING-T26 | Provider indicator parameter changes | Do not combine incompatible snapshots |
| ING-T27 | Remaining quota counts but unknown capacity | Block normal dispatch |
| ING-T28 | Chart plugin computes EMA or AI fills missing data | Reject prohibited processing |
| ING-T29 | Confirmed event under unresolved correction | Suspend affected publication independently of lifecycle |
| ING-T30 | M00/M01 not accepted | No production implementation |

Trace: FR-022–027, BR-01–05/08–10, NFR-006–010/017–020/023, DD-T01–29, PV-01–14, API-C01–10, M01–M03. Tests require fixtures, expected outputs, versions and reviewer evidence; no test pass claimed.

## 13. Decisions and open dependencies

Proposed: eleven logical job categories (ten preserved and J11 proposed), calendar-driven daily scheduling, incremental overlap and gap ledger, bounded bootstrap, at-least-once delivery with idempotent effects, lease/fencing semantics, recoverable handoff, revision-aware publication and thirty acceptance tests (twenty preserved IDs and ten new fixtures). No physical queue, database schema, worker count, cron time, polling interval, overlap size, retention duration or infrastructure cost approved here. Exact production provider schemas, universe/calendar, finality, historical access, units, adjustment and correction semantics, quotas, pricing and commercial rights remain unverified. Legal classification pending review. No live requests, code, tests or legal verification performed. Prior artifacts unchanged.

Next: API_QUOTA_STRATEGY.md v0.2.0 — define quota windows, reservations, reconciliation, priority budgets, capacity modeling, throttling and protective controls.

## 14. Input readiness and handoff contract (proposed)

| Stage | Required evidence | Failure behavior |
|---|---|---|
| Plan | Approved scope, universe/calendar versions, rights, schedule | Hold affected work |
| Admit | Verified quota windows, reserve, entitlement, deadline | Defer or block; no upstream dispatch |
| Fetch | Attempt ID, authenticated request, response status and permitted headers | Record sanitized failure; bounded eligible retry |
| Validate | Endpoint contract, identity, units, session, finality, compatibility, lineage | Quarantine or mark unavailable |
| Commit | Immutable authorized revision, active generation, checkpoint and recoverable handoff | Retry idempotently; no partial publication |
| Evaluate | DD-21 entry, rule version, exact input revision set, generation | DD-12 unavailable or DD-22 pending/failed as appropriate |
| Publish | Current consistent evidence and rights, publication permitted | Suspend affected output |

B0 input readiness requires 21 compatible completed eligible daily candles. For EVT-001 the previous 20 volume values must have positive sum; compare current volume × 20 strictly greater than twice that sum (exact algebraic comparison proposed in DD-20). EVT-002 compares current close strictly above previous 20 maximum high; EVT-003 strictly below previous 20 minimum low. Equality is not matched; missing expected input is unavailable. Do not skip missing sessions or synthesize bars. Prefer equivalent verified provider measurements only with matching semantics and authorized evidence. Derived values retain method version, units and exact operand revisions. Numerical storage and rounding policy remain downstream decisions.

Handoff must identify manifest entry, instrument, session, rule/version, input revision set or missing slots, input generation, correlation ID and readiness time. A retry cannot create another expected entry. If a newer correction arrives, fence old work before it can publish; reconcile pending work and invalidate affected caches. Keep original detection time and authorized history; reinstatement policy remains deferred.

## 15. Collection policy by endpoint

| Endpoint | Job | Scope | Policy |
|---|---|---|---|
| quotes | J07 | B0 | Shared bounded snapshots; verified batching and comparison basis |
| candles | J03–06 | B0 | Daily D, verified count and overlap; no invented pagination |
| search / symbol | J01 | B0 | Authorized identity discovery and reconciliation; not proof of complete universe |
| stats | J11 | Conditional B1 | Comparable adjacent-session provider indicator components only |
| breadth / movers | J08 | Conditional B1 | Separate verified context; no dependency for Basic Pulse |
| analysis | None | Restricted | No beta integration or advisory ratings |
| screen | None | Deferred | No beta dispatch |

J02 calendar and J10 recovery are logical internal responsibilities; the supplied API does not document a calendar endpoint. Obtain authorized calendar evidence before scheduling. J09 evaluates committed data, not per-user upstream requests. Search requests from user workflows must be served from authorized local data where possible; any upstream discovery policy requires bounded admission and explicit approval, not unrestricted per-view fetching.

## 16. Revision record

Preserved original ING-J01–10 and ING-T01–20 identifiers, calendar-driven scheduling, overlap/gap ledger, at-least-once idempotent processing, fencing, conservative quota admission and recovery objectives. Added conditional J11, ten fixtures, endpoint policy and readiness/handoff contract; revised J08/J09 and ING-T15 to align with ADR-001 and DD-20–23. Original v0.1.0 unchanged. No queue technology, cron schedule, worker count, overlap size, retry count, provider quota, cost or physical schema approved. Candidate p95 15 minutes, RPO 24h and RTO 8h retained, not measured. No live requests, tests, code or legal review performed. M01 remains open; artifact 026 remains paused.
