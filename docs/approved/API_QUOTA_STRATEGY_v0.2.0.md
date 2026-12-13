---
project: Seeknail
document: API_QUOTA_STRATEGY
version: 0.2.0
status: draft
last_updated: 2026-12-12
depends_on:
  - ADR-001.md@1.0.0
  - PRODUCT_SCOPE.md@0.2.0
  - BUSINESS_MODEL.md@0.2.0
  - PRODUCT_ROADMAP.md@0.2.0
  - FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - DATA_INGESTION.md@0.2.0
  - DATA_DICTIONARY.md@0.2.0
  - EQUTICKS_API_REFERENCE.md@0.2.0
  - DATA_PROVIDER.md@0.2.0
  - NON_FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - SUCCESS_METRICS.md@0.2.0
  - PUBLIC_BETA_STRATEGY.md@0.2.0
---
# Seeknail — API Quota Strategy

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and boundaries

Define admission control, request accounting, workload allocation and cash-budget safeguards for B0 supported IDX equities and completed daily observations. Nineteen of 25 original artifacts have been reconciled under ADR-001 and approved in conversation; their files remain unchanged. B0 requires EVT-001–003 only, with 21 compatible completed eligible daily candles per evaluation. B1 provider indicators and enhanced context are disabled until individually approved. No independent financial formulas, advisory ratings, proprietary scores or AI workloads are authorized in beta. This draft proposes policies, not a purchased plan, measured capacity, approved budget or permission to call a live API. Shared collection and reuse are conditional on written data rights. No per-user upstream refresh, quota evasion, credential rotation to bypass limits, automatic plan upgrades or unauthorized overages. Future Pro/Plus workloads must pass separate capacity and rights gates; payment does not grant priority over integrity or essential evidence.

## 2. Provider contract and unknowns

The supplied Equticks OpenAPI 1.0 documents plan-dependent requests, bar counts and timeframes. Successful responses report remaining quota; the daily and period headers are described as absent when the corresponding quota is uncapped. Retry-After is described as seconds on 429, with a malformed extra member in the source definition. Do not infer actual reset times or charging semantics from these descriptions.

| Header | Documented meaning | Proposed treatment |
|---|---|---|
| X-Quota-Remaining | Remaining daily requests | Validate nonnegative integer; reconcile against daily window |
| X-Quota-Period-Remaining | Remaining period requests | Independently enforce subscription-period window |
| Retry-After | Seconds to wait on 429 | Honor valid delay; also enforce budgets and deadline |

PV-09/PV-11 must establish actual caps, reset timezone/instant, period length, account/key scope, endpoint weights, failed-request and timeout charging, concurrent/rate limits, header consistency, missing-header behavior, price, taxes, overages and other consumers of the same account. Missing header is not evidence of unlimited capacity unless uncapped status is independently verified. Unexpected malformed or missing headers trigger conservative reconciliation. No live tests have been performed.

### 2.1 Observed evidence and contract gaps

The supplied `equticks-api-test-results(1).md` (2026-12-12) reports successful keyed requests with remaining daily/period pairs of 29998/299998 initially and 29990/299990 later. Both decreased by eight across the reported calls. This does not establish initial capacity, one unit per attempt, whether failures are charged, reset time, account scope or period length. Quotes, candles, search and symbol returned 200 samples; stats, breadth, movers and analysis returned plain-text 502; empty screen returned 400. An unauthenticated quote returned 200; retain documented server-side authentication and investigate PV-01. Do not assume unauthenticated requests are free or use them to bypass admission. The source OpenAPI and report are preserved; no new calls were made.

| Endpoint | Workload disposition | Charging evidence |
|---|---|---|
| /api/candles | B0 daily, bootstrap, overlap, repair | One symbol documented; count limits unknown |
| /api/quotes | B0 shared quotes and Basic Pulse | Comma-separated symbols documented; batch maximum and weights unknown |
| /api/search, /api/symbol | B0 identity and discovery | Cache and coalesce where authorized; weights unknown |
| /api/stats | B1 ING-J11 only after PV-13 | No successful sample; history/component packaging unknown |
| /api/breadth, /api/movers | Conditional B1 ING-J08 | No successful sample; weights unknown |
| /api/analysis | Restricted; no beta collection | No budget allocation |
| /api/screen | Deferred | No beta allocation |

PV-09 and API-C06 verify charging and window semantics; PV-11 and API-C08 verify actual plan cost and capacity; PV-13 and API-C09 verify optional indicator retrieval. Rights under PV-12 remain independent. An optional endpoint failure does not justify spending core reserve on repeated probes.

## 3. Quota configuration and accounting

QTA-001: maintain a versioned approved configuration per provider/account scope and applicable window. Fields: window_id, scope_id, cap (nullable only for verified uncapped or unknown with explicit state), window_start/end, reset_evidence, unit, endpoint_weight_policy, concurrency_limit, rate_limit, internal_cap, safety_reserve, retry_allocation, configuration_version, evidence_reference, approved_by, effective_at. Secrets are separate. DD-18 remains the canonical quota observation; this is a logical control configuration, not a physical schema.

QTA-002: maintain a durable attempt ledger linked to DD-17 ingestion attempts. Record attempt_id, logical job, endpoint, reservation_id, window identities, estimated maximum charge, dispatch state, response status, observed quota headers, timestamps, reconciliation state and sanitized correlation ID. Distinguish reserved, dispatched, settled, ambiguous and released. Track provider-counted units separately from HTTP attempts; never assume they are equal until verified. A timed-out dispatch may have consumed quota. A reservation can be released without charge only if non-dispatch is proven or authoritative reconciliation establishes no charge.

QTA-003: every request including retry, manual repair and validation probe uses the same admission controller. Unknown charging or applicable limits block normal production dispatch until verified; tightly bounded owner-authorized validation probes may use a separately approved test budget and stop condition. A verified uncapped provider window still has internal cash/rate/concurrency controls.

## 4. Atomic admission and reconciliation

For each applicable capped window w, maintain a conservative upper bound U_w of already charged or potentially charged units, excluding outstanding undispatched reservations R_w. Let C_w be the lesser of verified provider cap and approved internal cap (where comparable), S_w protected reserve, and k_w the maximum charge of the proposed attempt. Ordinary work may proceed only if U_w + R_w + k_w <= C_w - S_w for every window. Authorized reserve-class work may use its allocated reserve but never exceed C_w. Apply cash, concurrency, rate, rights, deadline and circuit checks independently. Unknown values are not zero.

Use atomic multi-window reservation, with no partial admission if one window fails. At dispatch move the reservation into potential consumption atomically; do not count it twice. Settle with authoritative evidence; keep ambiguous charges conservative. Leases may reclaim undispatched reservations only with fencing that prevents a late dispatch. A worker crash after dispatch must not automatically refund quota. Retry is a new attempt and new reservation. Persist accounting before sending requests. If accounting storage is unavailable, fail closed.

Provider headers are snapshots, not atomic reservations. Concurrent responses can arrive out of order. Do not overwrite remaining capacity with a larger stale value or sum remaining values. Reconcile using verified window identity, observation ordering and known attempt inclusion; where inclusion is uncertain, retain a conservative bound that may temporarily underutilize quota. Account for external consumers or require exclusive controlled access; if uncontrolled consumption cannot be bounded, do not claim hard-cap guarantees. An authoritative reset must be verified before opening a new window; requests crossing boundaries require conservative accounting against all potentially charged windows until attribution is known. Never reset at assumed midnight WIB. Restarts and restores reconcile ledger and provider state before resuming. No clock-only refill.

## 5. Workload allocation

| Class | Work | Policy |
|---|---|---|
| Q0 | Critical integrity repair, recovery and quota reconciliation | Protected allocation; bounded and authorized |
| Q1 | Current completed daily candles (ING-J04), essential universe/calendar (J01/J02) | Core allocation; fair across eligible instruments |
| Q2 | Required bootstrap, gap repair and revision reconciliation (J03/J05/J06) | Bounded cohorts; reserve minimum repair capacity to prevent starvation |
| Q3 | Required verified market context and quote collection (J07/J08) | Approved cadence; reduce nonessential refresh first; B0 shortfall requires owner review |
| Q4 | Optional B1, experiments and future advanced workloads | Opportunistic only; suspend under pressure |

ING-J09/J10 may involve local work without provider calls; any upstream recovery calls still require admission. ING-J11 is Q4 only; enhanced breadth/movers in J08 are Q4, while required Basic Pulse quote collection remains Q3. Local condition evaluation and Basic Pulse aggregation do not themselves consume provider requests. Class is operational importance, not stock attractiveness or customer tier. Allocate fairly across instruments and disclose incomplete coverage. No silent removal of B0 features or denominator manipulation. Define per-class daily and period allocations, protected reserve, retry allowance and borrowing policy before launch; allocations must fit each applicable cap. Unused reserve may be released only under approved policy with remaining core forecast and incident needs accounted for. Do not spend a monthly allowance early merely because daily headroom exists.

## 6. Capacity model

Use a versioned planning worksheet. For each endpoint e and window w, planned units = sum of planned attempts times verified maximum charge per attempt. Include bootstrap, current collection, context, metadata, repairs, retries, non-trading-day work, validation and external consumers. Count bars separately from requests. Candles document one symbol per request; do not assume batching. Quotes document comma-separated symbols but batch maximum and charging are unknown. History count and overlap affect payload and storage; they need not affect request units linearly. No documented date-range or pagination support.

Illustrative scenario only: 800 instruments, one candle request per instrument per session, 10 context/metadata requests, 20 repair requests and 40 retry attempts per session, no quotes, one unit per attempt. Total 870 units/session; 22 sessions = 19,140 units. An additional 800 bootstrap attempts yields 19,940 units if all fit one period; this excludes other days and reserves. Bootstrap feasibility depends on verified history count and finality. A hypothetical 1,000 daily and 25,000 period cap with 10% protected reserves allows ordinary use of 900/day and 22,500/period. The recurring example fits both; an 800-attempt bootstrap on a normal collection day does not. Spread across available authorized windows, reduce optional workload or obtain owner-approved capacity; do not compromise required history. These figures are not Equticks entitlements or actual IDX coverage.

Forecast remaining period demand from remaining expected sessions, pending cohorts, repairs, retries and other work; compare against unreserved capacity. A daily budget may be tightened by period headroom and forecast. A new instrument cohort is admitted only if history, recurring demand, storage, rights and compute fit the envelope. User growth increases application load, not necessarily upstream calls; licensing fees or user-specific future features may change this relationship.

### 6.1 Revised indicator and quote workload model

B0 has no mandatory stats requests or local financial indicator warm-up. The logical minimum of 21 bars is not a verified request count: one request may suffice if history and compatibility are confirmed, otherwise feasibility must be established without inventing pagination or date-range parameters. Incremental overlap, repair and revisions require separate measured allowances. For quotes, if verified batch size is b and N instruments require each refresh, request attempts per refresh are ceil(N/b), subject to verified weights and partial-batch handling. Basic Pulse uses validated subset quotes; it does not require provider breadth/movers. Missing observations remain missing.

For an enabled B1 cohort of I instruments, let f be approved retrieval cycles per session and a be the verified maximum attempts per instrument per cycle needed to obtain all required comparable provider values (including distinct parameter requests or previous-session retrieval). Let k be the verified maximum charge per attempt. Incremental planned units = I × f × a × k, plus separately budgeted retries, bootstrap and correction reconciliation. If any input is unknown, the workload is unapproved, not zero-cost. Multiple rules may reuse a single authorized provider observation; never assume the endpoint returns all components or historical values in one call. A stored previous-session snapshot may be reused only if comparable and authorized. No local formula or AI fallback when retrieval fails.

Illustrative scenarios (one unit per attempt, 22 sessions, no extra retries or bootstrap for B1):

| Scenario | Extra units/session | Total units/session | Total units/22 sessions |
|---|---:|---:|---:|
| Original 870-unit B0 example (no quote allowance) | 0 | 870 | 19,140 |
| Add 10 quote attempts | 10 | 880 | 19,360 |
| Add quotes and B1 cohort of 100, one attempt each | 110 | 980 | 21,560 |
| Add quotes and B1 cohort of 100, two attempts each | 210 | 1,080 | 23,760 |
| Add quotes and B1 cohort of 800, one attempt each | 810 | 1,680 | 36,960 |

Under the earlier hypothetical 900 ordinary daily / 22,500 ordinary period envelope, only the first two rows fit both recurring limits. The 980-unit row fits the period but fails the daily window. No B1 activation is justified by these examples. Actual plan, cadence, cohort, quote batching, weights and additional workloads remain unknown. Include non-session work, reserves, historical bootstrap, corrections, external consumption and cash costs before approval. Do not reduce the mandatory B0 universe or evidence to make optional indicators fit.

### 6.2 Admission worksheet and activation gate

For each workload record endpoint, job ID, class, enabled scope, instrument count, cadence, batch size, attempts, maximum charge per applicable window, retries, repair allocation, cash exposure, rights evidence and configuration version. Calculate daily peak and period forecast separately; do not use monthly averages to authorize a peak day. Verify provider concurrency and rate limits independently. Reserve capacity for current core work and repairs before any optional activation. QTA-007 (proposed): activate ING-J11 or other B1 upstream work only with verified contract, owner-approved scope, rights, measured cost and sufficient headroom in every window. Disable prospectively with recorded effective session and reason; previously expected evaluations remain in their frozen DD-21 manifests. Enabled missing values are unavailable, not disabled or not matched. Track B0/B1 coverage separately.

## 7. Pressure states and retry policy

Candidate thresholds retained from v0.1.0, supporting NFR-036 (which requires controls but does not prescribe these percentages): warning at 70% and protective review at 85% of any applicable approved quota or cash window. Evaluate actual consumption and separately projected consumption including reservations and forecast. These are candidate thresholds, not measured targets. Hard admission checks always override percentages.

| State | Action |
|---|---|
| Normal | Admit approved work within allocations |
| Warning | Notify operator; inspect forecast, retry rate and unexpected consumption |
| Protective | Suspend Q4 dispatch, reduce optional refresh, pace bootstrap and registration if needed; protect core and repair capacity |
| Blocked | Stop affected upstream dispatch when no safe capacity, unknown state, rights failure or circuit block; preserve authorized labeled data |
| Recovery | Verify reset/ledger/rights, reconcile gaps, resume bounded batches with approval |

QTA-004: bounded retry policy per endpoint and job deadline. Retry only eligible transient reads after new reservation; use exponential backoff with jitter, bounded attempts and elapsed time. On valid Retry-After wait at least the specified duration and applicable local backoff; if deadline expires defer instead of retrying. Missing or malformed delay uses approved conservative fallback. Rate-limit response pauses affected scope; if scope unknown pause provider account conservatively. Permanent invalid input, credential and tier errors stop affected operation; no blind retry. Unknown errors require classification. Timeout may count as charged; do not refund automatically. Circuit breaker prevents retry storms; half-open probes require quota and rights. Retry limits, delays, concurrency and deadlines remain TBD after validation. Synthetic failure tests must not intentionally exhaust live quota.

## 8. Shared reads and caching

QTA-005: frontend and user API read authorized canonical persisted data or derived cache, not direct provider responses. Manual refresh refreshes local view only; operators may schedule deduplicated authorized upstream work. Search uses verified local instrument index where feasible; unknown symbols do not trigger uncontrolled provider calls. Coalesce identical scheduled work and use bounded cache keys including instrument, series, session/window, methodology/revision and access scope where relevant. Never share private watchlists across users. Cache TTL is not a freshness guarantee. Display observation time, coverage and known/unknown delay; stale data remains labeled. Invalidate affected caches on corrections, retractions, rights changes and access changes. No cache may outlive authorized retention or expose restricted fields. Exact TTLs and technology deferred; daily data cadence depends on verified finality, not arbitrary short polling. No essential evidence paywall. User-specific watchlist reads and factual explanations reuse authorized canonical data. No beta AI calls or third-party AI transfer; future AI has independent request/token/cash limits and cannot bypass provider rights or admission.

## 9. Cash budget and release capacity

QTA-006: owner approves monthly IDR cash ceiling before external beta. Track provider fixed fees, variable units/overages (only if explicitly authorized), exchange/user fees, taxes, FX, compute, storage, backups, monitoring, email and other operating costs. Track founder time separately. Distinguish actual invoiced spend, committed spend, conservative projected spend and contingency. Do not count hypothetical revenue as available cash. Formula: projected cash = fixed commitments + expected variable charges + taxes/FX allowance + other costs + contingency, avoiding double counting included units. If price or charge exposure unknown, no production commitment. No automatic upgrade or paid conversion. Future Pro/Plus requires separate unit economics and paid rights review. Cost per monthly meaningful researcher = actual eligible monthly cash spend / distinct monthly meaningful researchers (N/A for zero denominator); not cost per registration. Review capacity before limited beta and public beta separately.

## 10. Observability and incident response

Report OPS-M05 provider-counted utilization and OPS-M06 verified headroom by window, plus operational unreserved headroom, reservations, ambiguous charges, reset evidence, request attempts by endpoint/class, retry rate, 429s, queue age, forecast and data coverage. CST-001–004 track cash spend, cost per meaningful researcher, budget utilization and upstream request volume. Unknown and uncapped are distinct; zero denominator N/A. Sanitize logs, restrict operator access, apply approved retention. Alert on threshold crossings, missing headers, ledger divergence, repeated rate limits, stalled core work and unexpected costs. Incident procedure: contain dispatch, preserve permitted evidence, reconcile scope and charges, assess affected data, communicate limitations, validate recovery, obtain authorized restoration and record prevention. Do not represent unavailable evaluation as no events. Example Indonesian copy (proposed): “Pembaruan data sedang tertunda. Informasi terakhir yang tersedia tetap ditampilkan dengan waktu pengamatannya.” Only show last data if authorized and valid.

### 10.1 Coverage and accounting separation

DD-18 records quota observations; DD-17 records attempts; DD-21 freezes expected evaluations and DD-22 tracks work/publication. A quota denial is not a market observation or a valid nonmatch. Before evaluation, record pending work with reason and deadline; when required inputs are unavailable record unavailable, or failed for an operational failure as applicable. Report mutually exclusive matched/not matched/unavailable/pending/failed counts under EVT-M07; retain expected denominator. DAT-005 usable responses per endpoint is separate from HTTP success and quota consumption. DAT-006 tracks 21-bar sufficiency; DAT-007 comparable provider values for enabled B1 only (N/A when disabled). Do not infer coverage from quota utilization. Track provider-counted units and actual HTTP attempts separately; unknown counts are not zero. Operational unreserved headroom is distinct from OPS-M06 provider headroom. No telemetry outage may be reported as zero consumption. Record policy changes and prospective effective sessions, and keep evidence accessible when authorized.

## 11. Acceptance tests

| ID | Scenario and expected result |
|---|---|
| QTA-T01 | Daily capacity available but period exhausted: deny |
| QTA-T02 | Concurrent workers compete for last unit: at most one reservation succeeds |
| QTA-T03 | One window fails: no partial reservation |
| QTA-T04 | Crash before dispatch: reclaim only with proof and fencing |
| QTA-T05 | Crash/timeout after dispatch: retain potential charge |
| QTA-T06 | Duplicate job replay: no duplicate active dispatch; retry charged separately |
| QTA-T07 | Out-of-order headers: no optimistic capacity increase |
| QTA-T08 | Missing/malformed header: unknown unless uncapped verified |
| QTA-T09 | Verified uncapped window: internal limits still apply |
| QTA-T10 | Reset boundary and late response: no premature refill or wrong attribution |
| QTA-T11 | 429 with valid Retry-After: wait and re-admit |
| QTA-T12 | Invalid Retry-After/deadline expiry: bounded fallback or defer |
| QTA-T13 | Permanent plan/key error: stop without retry storm |
| QTA-T14 | Protective pressure: optional work suspended, core reserve preserved |
| QTA-T15 | Large bootstrap: cohort paced across both windows |
| QTA-T16 | Many simultaneous user reads: no direct upstream fan-out |
| QTA-T17 | Correction/rights change: affected cache invalidated |
| QTA-T18 | Accounting outage or restore: fail closed until reconciled |
| QTA-T19 | External account consumption: reconcile or block unsafe admission |
| QTA-T20 | Cash forecast exceeds ceiling: stop new commitments and escalate |
| QTA-T21 | Partial collection: accurate coverage and delayed/unavailable labels |
| QTA-T22 | Synthetic load test: no live provider consumption |

| QTA-T23 | Observed 29998/299998 remaining: no inferred total cap or reset |
| QTA-T24 | Unauthenticated quote 200: no admission or authentication bypass |
| QTA-T25 | Stats 502 while B1 disabled: no recurring stats dispatch; B0 independent |
| QTA-T26 | B1 forecast fits period but exceeds daily ordinary capacity: deny activation |
| QTA-T27 | Indicator retrieval requires additional parameter requests: reforecast and reapprove before activation |
| QTA-T28 | Optional workload suspended after manifest freeze: preserve expected entries and report actual outcomes |
| QTA-T29 | Missing provider indicator: no local formula, advisory rating or AI fallback |
| QTA-T30 | Quote batch partially returned: account for attempt; missing symbols not unchanged; repair only if admitted |
| QTA-T31 | B0 21-bar history cannot fit verified plan: escalate scope/capacity decision, no silent reduction |
| QTA-T32 | Unknown cash exposure or future AI transfer: block unauthorized commitment or transfer |

All tests NOT RUN. Record fixture, config version, window identity, expected/actual result, evidence, reviewer and linked ING/NFR/PV requirements. Use synthetic concurrent and crash fixtures. Authorized live validation uses separately approved small budget and stop conditions.

## 12. Approval gates and open decisions

Before M01 acceptance: verified provider charging/reset/limits, PV-09/PV-11 evidence, written rights and applicable legal review, approved quota/cash envelope, owner decision. Before M06/M07: demonstrate atomic admission, recovery, bounded retries, cache rights, capacity/load tests, monitoring and accurate partial coverage; approve actual cohort size and escalation owners. Approval of this artifact is not release authorization.

Proposed decisions: centralized admission, conservative multi-window ledger, protected workload allocations, 70/85 candidate pressure thresholds, shared authorized reads, forecast-based capacity, QTA-007 optional activation gate and 32 tests. Deferred: actual caps, endpoint weights, reserve percentages, reset schedule, retry budgets, cache TTL, queue/storage technology, prices, budget, capacity, rights and regulatory classification. No live API requests, subscription purchases, implementation, load tests or legal verification performed. Previous artifacts unchanged. Next: DATA_QUALITY.md, defining validation rules, quality dimensions, coverage/freshness policies, quarantine, correction and acceptance evidence.


## 13. Revision record

v0.2.0 preserves QTA-001–006, Q0–Q4 and QTA-T01–22; adds proposed QTA-007 and QTA-T23–32. Incorporates observed quota evidence, approved three-event scope, conditional ING-J11, independent Basic Pulse, revised workload examples and manifest-linked degradation. Original v0.1.0 remains unchanged. Dependencies are approved in conversation; this revision remains draft. Sources reopened: original quota strategy, ADR-001, revision plan, supplied OpenAPI and test report, revised provider/API reference/dictionary/ingestion, scope, business, beta, roadmap, functional/non-functional requirements and metrics. No measured savings, plan purchase, budget, live test, implementation or legal clearance. M00 reconciliation and M01 feasibility plus owner authorization precede production implementation; external beta additionally requires release gates. Artifact 026 remains paused.
