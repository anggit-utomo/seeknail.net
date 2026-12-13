---
project: Seeknail
document: DATA_PROVIDER
version: 0.2.0
status: draft
last_updated: 2026-12-12
depends_on:
  - ADR-001.md@1.0.0
  - PRODUCT_PRINCIPLES.md@0.2.0
  - FEATURE_MATRIX.md@0.2.0
  - PUBLIC_BETA_STRATEGY.md@0.2.0
  - PRODUCT_SCOPE.md@0.2.0
  - PRODUCT_ROADMAP.md@0.2.0
  - PRD.md@0.2.0
  - FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - NON_FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - SUCCESS_METRICS.md@0.2.0
sources:
  - equticks-market-data-api.json
  - equticks-api-test-results(1).md
---
# Seeknail — Market Data Provider

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and decision status

Equticks is the intended primary market data provider, subject to M01 for Seeknail's B0 release: supported IDX equities, completed daily candles and three approved descriptive technical events. This document establishes the provider boundary and M01 feasibility acceptance criteria. It does not select a subscription, authorize live requests, certify rights, authorize production implementation or permit external release. The fifteen preceding artifacts are approved in conversation; their original metadata remains unchanged.

Evidence classifications: DOCUMENTED means stated in the supplied OpenAPI, not independently verified; REQUIRED means an approved Seeknail need; PROPOSED means a new design or validation approach; UNKNOWN means evidence is missing; VERIFIED requires recorded authorized observations or written contractual evidence appropriate to the claim. OBSERVED means a limited result recorded in the supplied 2026-12-12 test report, not a production contract or independent reproduction. No commercial entitlement or M01 dependency is accepted in this draft. Waves A–C are approved in conversation; ADR-001 governs conflicting older specifications.

## 2. Source and documented capabilities

Primary source: supplied `equticks-market-data-api.json`, OpenAPI 3.0.3, title Equticks market-data API, API version 1.0, server `https://api.equticks.com`. Source locations below use JSON paths rather than assuming a live documentation URL. The description states data may be delayed, is informational, and plan determines timeframes, bar counts and request budgets. Market enum (`components.schemas.Market`) contains `idx`, `us`, `japan`, `hongkong`, `crypto`. Only supported IDX equities are in B0; enum membership does not establish instrument coverage or plan entitlement.

Authentication (`components.securitySchemes.ApiKey`): API key from Account → API keys, `X-API-Key` header; description also accepts `Authorization: Bearer <key>`. Use one approved server-side method; never embed keys in browsers, URLs, logs, screenshots or fixtures. Separate environments and rotate/revoke credentials. No account or plan details supplied.

| Endpoint (source: paths) | Documented inputs | Seeknail disposition |
|---|---|---|
| GET /api/candles | required symbol; optional timeframe, count, adjustment, session | Critical: daily history, charts and event inputs |
| GET /api/quotes | required comma-separated EXCHANGE:TICKER symbols, plan-limited | Candidate price snapshots; not event confirmation |
| GET /api/search | required q, market | Candidate discovery; not proof of full universe |
| GET /api/symbol | required symbol | Candidate instrument metadata |
| GET /api/breadth | required market | Conditional B1 provider breadth |
| GET /api/movers | required market; optional sort, limit | Conditional B1 provider movers |
| GET /api/stats | required symbol, market | Conditional B1; verified provider indicators only |
| GET /api/analysis | required symbol, market | Restricted; no required dependency; never expose advisory ratings |
| POST /api/screen | required JSON object, unspecified properties | Deferred; free provider plans first 20 results, paid full window; not Seeknail tier policy |

All nine success responses reference `components.responses.Ok`, whose JSON schema is only `type: object`. No response fields or example payloads are specified. Observed sample keys are recorded below; do not infer a complete contract, units, timestamps, pagination or rating labels. Candle timeframe enum is `1`, `5`, `15`, `60`, `240`, `D`, `W` (strings); use candidate `D` explicitly. Count maximum, adjustment/session values and defaults are unspecified. No date-range or historical pagination parameter is documented. No streaming endpoint, instrument master endpoint, exchange calendar or corporate-action endpoint is documented. Absence from this file does not prove the provider lacks those capabilities.

### 2.1 Supplied test evidence (2026-12-12)

| Operation | Observed request/result | Limitation |
|---|---|---|
| quotes | IDX:BBCA, 200 | One symbol; no timestamp in sample; batching/delay unknown |
| candles | IDX:BBCA, D, count=2, 200 | Two bars only; finality, units, timestamp semantics and adjustment unknown |
| search | q=BBCA, market=idx, 200 | One match; not universe enumeration |
| symbol | IDX:BBCA, 200 | One identity; lifecycle and entitlement unknown |
| movers | market=idx, limit=3, 502 | Plain text; no successful sample |
| breadth | market=idx, 502 | Plain text; no successful sample |
| stats | symbol=BBCA, market=idx, 502 | No indicator fields verified |
| analysis | symbol=BBCA, market=idx, 502 | No successful sample; restricted regardless |
| screen | POST {}, 400 INVALID_INPUT | Market required; complete schema unknown |

Observed quote envelope `quotes` keyed by qualified symbol contains symbol, ticker, name, last, change, changePercent, currency. Candles envelope `candles` contains time, open, high, low, close, volume; `meta` contains symbol, timeframe, requested, returned. Search `results` contains symbol, ticker, exchange, description, type. Symbol envelope `symbol` contains symbol, ticker, name, exchange, type, currency, resolutions. These are sample field names, not guaranteed types, nullability or completeness. Preserve provider change and changePercent as supplied after validation; do not silently replace them. A numeric time field does not establish session mapping or completion. The report does not establish volume in shares or lots.

Missing symbols produced 400 INVALID_INPUT; unauthenticated quotes returned 200 despite documented global authentication. Continue approved server-side authentication; verify enforcement with provider, not by exploiting unauthenticated access. The screen error listed idx, us, crypto, forex, japan, hongkong, singapore, futures, bond, exceeding the documented enum. Do not expand Seeknail scope. Four 502 responses were plain text, so JSON-only error handling is unsafe. No inference that those endpoints are permanently unavailable or that symbol format caused the failures.

## 3. Product dependency and feasibility matrix

| ID | Required capability | Candidate source | Acceptance evidence |
|---|---|---|---|
| DP-001 | Stable instrument identity and eligible universe | search, symbol, provider-approved universe source | Reconciled authorized list; equity classification, status, symbol changes and coverage documented |
| DP-002 | Completed daily observations | candles | Verified session/date, timezone, finality, open/high/low/close/volume semantics and units |
| DP-003 | Historical sufficiency | candles | Available count, continuity, retrieval limits and gap handling verified for each rule |
| DP-004 | Chart and snapshot consistency | candles, quotes if used | Same instrument, currency, adjustment and time basis; explicit snapshot versus completed close |
| DP-005 | Market context | quotes for B0; breadth/movers conditional B1 | Universe, denominator, comparison period, sort and missing-data semantics verified |
| DP-006 | Correction handling | candles and provider clarification | Revision behavior, detection window and reprocessing feasibility documented |
| DP-007 | Sustainable quotas and cost | plan terms and observed headers | Approved daily/period budgets, reset rules, rate limits, retries, cost and headroom |
| DP-008 | Lawful use | written provider terms/permissions and legal review | Applicable rights for each data flow and audience; restrictions recorded |
| DP-009 | Operational resilience | observed responses and provider support | Error mapping, timeout, outage, escalation and safe recovery tests |

Trace: B01–B09, FR-001–013,022–028, NFR-006–010,014,016–020, M01. Failure of a critical dependency blocks affected functionality. Basic Pulse uses authorized comparable quote observations and factual counts for the disclosed supported subset; missing quotes are not unchanged. Do not reconstruct full-market breadth or substitute local movers for optional provider outputs. B1 failures do not block B0.

## 4. Technical event input requirements

| Event | Required canonical inputs (not provider field names) | Minimum logical history |
|---|---|---|
| EVT-001 VOLUME_SPIKE | current volume and previous 20 completed-session volumes | 21 eligible session observations |
| EVT-002 PRICE_HIGH_BREAKOUT | current close and previous 20 completed-session highs | 21 eligible session observations |
| EVT-003 PRICE_LOW_BREAKDOWN | current close and previous 20 completed-session lows | 21 eligible session observations |
| EVT-004 RSI_LOWER_THRESHOLD_CROSSING | comparable provider RSI(14) values for adjacent eligible sessions (B1) | two comparable provider observations |
| EVT-005 RSI_UPPER_THRESHOLD_CROSSING | same as EVT-004 (B1) | two comparable provider observations |

The 21-observation requirement is a logical minimum for the first three candidate rules, not a sufficient production history or confirmed provider entitlement. EVT-006–009 (EMA20/50 and MACD crossings) are also conditional B1 and require comparable provider components for both adjacent eligible sessions. EVT-010–013 remain deferred. No local financial indicator formulas, recursive warm-up, checkpoints or hidden fallback are authorized. Provider-specific history requirements remain unknown. Exclude current observation from prior-session comparison. Verify corporate actions, adjusted versus raw prices and volume, currency, zero volume, suspensions, newly listed securities, holidays, missing sessions and revisions. A missing expected observation is not automatically a holiday or zero. Exact eligibility and basic comparison precision belong to DATA_QUALITY.md, INDICATOR_SPEC.md and EVENT_CATALOG.md.

## 5. Provider boundary and ownership (proposed)

Provider adapter → validated canonical observations → authorized storage → permitted basic processing → versioned condition matching → evidence and user-facing research.

Provider-specific payloads and errors remain inside an adapter boundary. Preserve provenance, source instrument identity, observation/session time, ingestion time, validation status, adjustment/session policy and revision references where permitted. Never pass an arbitrary upstream object directly to users. Canonical schema, storage engine and transport contracts are deferred. Keep raw payloads only if permitted and necessary; redact credentials and personal data. A provider switch requires explicit mapping, comparable methodology, rights and regression tests; never silently mix incompatible price histories. No second provider is selected.

Seeknail owns its rule definitions and explanations as a product design objective; ownership and permitted use of derived data must be confirmed contractually. Do not infer rights from the API disclaimer or from paying for a plan. No provider-generated buy/sell/hold or suitability ratings are exposed. No live quote may be used to confirm a completed daily event.

## 6. Quota and capacity feasibility

Documented successful-response headers: `X-Quota-Remaining` (requests left today, absent if no daily cap) and `X-Quota-Period-Remaining` (requests left in period, absent if no period cap). Actual caps, reset timezone, period duration, rate windows, concurrency, failed-request charging and header behavior remain unknown. An absent header must not be treated as unlimited operational capacity without plan confirmation. Reconcile both budgets, in-flight reservations and locally counted requests; stop before authorized capacity is exceeded.

Proposed shared collection, conditional on rights: one scheduled collection per eligible instrument/session where feasible, with authorized storage serving research reads. No user-triggered uncontrolled upstream fan-out. Quotes batching is documented but its maximum is unknown; candles has one documented symbol parameter, not a documented batch interface.

Illustrative daily request model: N × C + Q + M + H + R, where N = eligible instruments, C = candle calls per instrument, Q = quote calls, M = metadata and market context calls, H = backfill/correction calls, R = retries. Example only: N=800, C=1, Q=0, M=10, H=20, R=40 gives 870 requests/day, or 19,140 across 22 hypothetical collection days. Not a coverage estimate, quota, price or approved schedule; non-trading-day work and other windows may add cost. A backfill may require more requests or be impossible if count and retrieval semantics are insufficient.

NFR candidate warning/protective thresholds 70%/85% are planning values; hard cap enforcement must include concurrency and all applicable windows. Candidate processing lag 15 minutes is measured after required validated inputs are available, not a promise of provider freshness. Actual budget, provider price, reserve and capacity require approval in API_QUOTA_STRATEGY.md.

Observed remaining headers decreased from 29998/299998 to 29990/299990 in the supplied report. These are remaining counts, not verified total caps or charging rules. Require verified plan terms and all applicable quota windows. Atomic admission must satisfy consumed + in-flight reservations + proposed request cost <= verified capacity minus protected reserve in every applicable window. Unknown capacity blocks normal dispatch; separately authorized bounded feasibility probes are not normal dispatch. Ambiguous failures remain conservatively charged until authoritative reconciliation. Pause optional work first; do not silently reduce B0 scope. Track DAT-005, OPS-M05/M06 and CST-001–004. No actual plan price or budget is approved.

## 7. Error and failure contract

Source: `components.responses.Error` and `components.schemas.Error`. Documented status descriptions: 400 invalid input or key; 403 plan limit; 404 not found; 429 over a limit; 502/504 upstream; 500 internal. Error object describes nested `error.code` and `error.message`, without required-field declarations. Codes: INVALID_INPUT, NOT_FOUND, NO_DATA, TIER_LIMITED, RATE_LIMITED, UPSTREAM_TIMEOUT, UPSTREAM_UNAVAILABLE, INTERNAL. Exact code/status pairings are not fully specified. Retry-After is described in seconds for 429; the supplied header definition contains an anomalous `"on 429.": null` member. Verify actual headers rather than treating this member as a separate header.

| Condition | Proposed safe response |
|---|---|
| Invalid input/key | Stop affected request; validate configuration; escalate credential failures without exposing secrets |
| Plan limit | Stop unsupported operation; review entitlement; no automatic upgrade |
| Not found/no data | Distinguish unknown identity from missing observation; no fabricated zeros |
| Rate limited | Respect valid Retry-After and budget; bounded backoff with jitter; no retry storm |
| Timeout/upstream/internal failure | Bounded retries for eligible reads, circuit protection and operator visibility |
| Unknown status, malformed JSON or missing fields | Fail closed for affected evaluation; record sanitized diagnostic |
| Partial response | Validate individual observations only where semantics permit; disclose incomplete coverage |

No unbounded retries or quota bypass. Preserve last valid authorized data with observation time and stale/delayed label; do not imply freshness. Unknown delay is explicitly unknown. Correction and retraction propagate to all affected modules. Detailed retry limits, timeout values and freshness thresholds are deferred pending evidence.

## 8. Authorized validation plan

Before any live request: obtain owner approval, permitted test-use rights, a scoped key through secure configuration, approved request budget, test instruments and a stop condition. Use synthetic fixtures for malformed payloads, rate limits and load tests; do not deliberately exhaust a live quota. No key is required to approve this document.

| Test ID | Investigation | Evidence required |
|---|---|---|
| PV-01 | Authentication and plan | Successful authorized request; redacted headers; plan terms; no secret capture |
| PV-02 | Instrument discovery | Search/symbol examples, verified qualified identity, universe completeness and lifecycle method |
| PV-03 | Candle response | Sanitized permitted example, field types, units, nullability, ordering and timestamp interpretation |
| PV-04 | History retrieval | Count behavior, maximum and earliest accessible observation, continuity and 21 compatible completed eligible bars |
| PV-05 | Finality and delay | Compare authorized observations around session completion; confirm calendar/timezone and finalization semantics |
| PV-06 | Adjustments and gaps | Provider clarification and representative split/dividend, suspension, holiday and missing-bar cases |
| PV-07 | Quotes | Batch maximum, partial results, timestamps, currency and consistency if required |
| PV-08 | Breadth and movers | Definitions, coverage, period, ordering, limit and neutral display suitability |
| PV-09 | Quotas and errors | Observed headers, reset/charging rules and sanitized naturally occurring errors; synthetic failure fixtures |
| PV-10 | Revisions | Compare permitted repeated historical observations; verify correction notification or reconciliation process |
| PV-11 | Cost and capacity | Actual plan quote, measured request consumption, projected workload and owner-approved budget |
| PV-12 | Rights and legal | Written permissions, restrictions, legal review and release decision records |

Use a small representative set of liquid, less-active, newly listed and corporate-action-affected instruments where available and authorized. Sample size and instrument selection are not approved. Record test ID, UTC time, environment, endpoint, redacted parameters, status, latency, schema fingerprint, quota before/after where known, sanitized evidence location, result, limitation and reviewer. Mark PASS/FAIL/BLOCKED/NOT RUN; new validation tests are NOT RUN; supplied observations are partial evidence only. Do not generalize a successful sample to the entire market. Store evidence only under approved retention and access policies.

### 8.1 Prioritized verification and evidence status

| Priority | Investigation | Existing evidence / next action |
|---|---|---|
| P0 | PV-01,09,11,12 rights, auth, quotas, cost | Partial report only; obtain written terms and approved test budget before further calls |
| P0 | PV-02 universe and identity | Single BBCA sample; obtain authorized universe and lifecycle method |
| P0 | PV-03–06 daily observations | Two bars; verify count >=21, actual eligible history, units, calendar, finality, adjustment and gaps |
| P0 | PV-07 quotes | One quote; verify timestamp, batch limit, partial response and comparable change semantics |
| P0 | PV-10 revisions | No evidence; establish correction detection and retention feasibility |
| P1 | PV-08 breadth/movers | 502; optional, investigate only within approved budget |
| P1 | PV-13 provider indicator contract (new) | Stats 502; obtain methodology, parameters, units, session, finality, revisions, rights and adjacent-session retrieval |
| Future | PV-14 screen contract (new) | Empty object rejected; obtain supported fields/operators, limits and rights before any feature proposal |

For PV-13 verify RSI14, EMA20/50 and MACD line/signal components individually; confirm parameter definitions rather than assume defaults. A current-only snapshot cannot support a crossing. Do not recreate provider indicators for validation: test mapping and condition matching using verified provider values. Record endpoint, qualified identity, parameter set, timeframe, observed session, receipt time, revision, methodology reference and rights policy. Disabled optional features are excluded from expected coverage; enabled missing inputs are unavailable. No local or AI fallback. Optional tests do not block M01 for B0 if explicitly disabled and documented. Analysis is not required; do not consume advisory ratings. PV-13/14 are proposed additions; PV-01–12 retain their identifiers.

## 9. Commercial data rights and legal review

Obtain written clarification from the provider and any relevant rights holder before the corresponding use. Distinguish internal testing, invited beta, public free beta, stable Free and paid tiers. A free product may still require commercial redistribution permissions.

| Rights question | Current status |
|---|---|
| Internal evaluation and development | Unknown |
| Display prices, charts, volume and metadata to external users | Unknown |
| Server-side storage, cache, history, backups and retention | Unknown |
| Provider indicators, basic derived observations, event evidence and factual aggregates | Unknown |
| Redistribution through app/API, screenshots and educational content | Unknown |
| Attribution, branding, delay labeling and exchange-specific restrictions | Unknown |
| Notifications, Telegram, email and exports | Unknown; future/optional |
| Third-party processors and external AI | Unknown; future |
| Paid subscription use, user/territory limits and reporting fees | Unknown |
| Termination, deletion, portability and audit obligations | Unknown |

Request applicable agreement/version, upstream exchange restrictions, permitted audiences, data categories, retention periods, display and attribution obligations, fees, change notice, termination and derived-data treatment. Record written evidence, reviewer, effective date, expiry and affected features. Do not send proprietary samples to third parties without permission. Indonesian capital-market and privacy counsel must review actual functionality, copy, marketing and free/paid business model. No claim of licensing exemption or legal safety is made. Disclaimer alone is insufficient. Detailed controls follow DATA_LICENSING.md and LEGAL_REVIEW_CHECKLIST.md.

## 10. Provider risks and contingency

| Risk | Impact | Proposed mitigation |
|---|---|---|
| Insufficient history or missing OHLCV | Core events cannot be reproduced | Block affected rules; request provider clarification; owner-approved alternative |
| Unenumerable instrument universe | Misleading coverage | Obtain authorized universe source; publish actual scope |
| Unknown finality/adjustments | Incorrect confirmed events | Validate semantics; withhold affected publication |
| Quota or price change | Unsustainable operations | Budget reservations, review terms, defer optional workloads |
| Schema drift | Ingestion or evidence errors | Contract fixtures, schema monitoring, quarantine affected data |
| Provider outage | Delayed research | Labeled last valid data, bounded retries, incident response |
| Rights restriction or termination | Unauthorized use | Suspend affected processing/display, follow deletion obligations |
| Vendor lock-in | Migration cost and inconsistent history | Adapter boundary, documented mappings and approved migration tests |

Risk ratings and owners require actual feasibility evidence. Do not select a fallback provider or scrape another source without separate rights and approval. If Equticks fails a critical gate, hold M01, investigate authorized alternatives or request a versioned scope change. Do not invent substitute market data.

## 11. M01 acceptance and release gates

M01 acceptance requires documented B0 DP-001–009 evidence, applicable PV test results, verified provider contract and budget, resolved blocking legal/data-rights findings for intended use, documented limitations, approved capacity and explicit owner decision. Record PASS/HOLD/REWORK per dependency, evidence links and reviewer. M01 acceptance does not itself authorize external release. M02 requires M00 and M01 acceptance, approved relevant data-use rights and explicit implementation authorization; M06/M07 require separate full external-use gates including legal, security, recovery, B0 acceptance and owner approval. Rights or safety failures override performance and growth goals.

## 12. Decisions and next artifact

Proposed decisions: Equticks remains candidate primary provider; daily candles are critical; use a provider adapter and shared collection subject to rights; own transparent basic condition definitions; restrict analysis ratings; defer screen; keep stats conditional B1; adopt DP/PV identifiers and evidence classifications. No provider subscription, fallback vendor, schema, exact quota, operating budget or release date is selected.

Unresolved: complete provider contracts, OHLCV units, universe, history, finality, adjustments, corrections, delays, quotas, prices, support/SLA, commercial rights and regulatory classification. This draft was prepared from the supplied OpenAPI and existing product requirements, and supplied limited test report, not new live API tests or independent legal review. Previous artifacts are unchanged. Next: EQUTICKS_API_REFERENCE.md, a precise endpoint-by-endpoint contract reference separating documented inputs from observed sample fields, unknown contracts and future authorized observations.

## 13. API-first evidence and publication controls

For EVT-001 use current volume strictly greater than twice the arithmetic mean of the previous 20 eligible completed volumes; zero baseline is unavailable. EVT-002 compares current completed close strictly above prior 20 maximum high; EVT-003 strictly below prior 20 minimum low. All require 21 compatible completed eligible daily candles. Equality is not matched. Missing or incompatible input is unavailable; no synthetic fill or skipped expected gaps. Prefer a verified equivalent provider observation only if its window, inputs, units and revision semantics match and complete evidence remains accessible. No new financial methodology is introduced. Preserve exact operands and display rounding separately; precision policy remains for Wave D2.

Freeze expected instrument/session/enabled-rule manifest before evaluation (BR-14). Record matched, not_matched, unavailable, pending and failed separately. Disabled optional rules excluded; missing expected data retained in denominator. DAT-006 measures compatible history, DAT-007 comparable enabled provider indicators, DAT-008 provenance completeness. No active publication with unresolved invalidation (BR-15). Corrections to a daily bar may affect its own and next 20 eligible sessions; provider crossings depend on adjacent values and any additional revised provider observations. Fence stale concurrent results; preserve authorized revision lineage. No recursive financial indicator replay.

Future AI research is outside beta. No external model transfer until separate written rights, privacy, legal, safety and budget gates pass. AI may explain authorized verified facts, never fabricate missing indicators, recommend transactions or predict returns. Seeknail remains accountable. No independent financial formulas, proprietary scores or advisory ratings across frontend, backend, SQL, libraries or AI.

## 14. Proposed acceptance fixtures (not executed)

| ID | Fixture | Expected outcome |
|---|---|---|
| DP-T01 | HTTP 200 with two bars | Observed sample, insufficient core history |
| DP-T02 | Unknown volume unit or finality | Block affected evaluation |
| DP-T03 | Exactly twice prior mean | Not matched |
| DP-T04 | Missing expected bar | Unavailable, retain denominator |
| DP-T05 | Stats/breadth/movers 502 | Optional disabled; independent core remains |
| DP-T06 | Plain-text upstream error | Safe sanitized error mapping |
| DP-T07 | Unauthenticated quote succeeds | No auth waiver; investigate contract |
| DP-T08 | Remaining quota 29998 | Do not infer cap |
| DP-T09 | Unknown quota or ambiguous timeout | Block normal dispatch or conservatively account |
| DP-T10 | Single current RSI snapshot | No crossing or fallback |
| DP-T11 | Incompatible provider parameters | Unavailable if enabled |
| DP-T12 | Missing quote in Basic Pulse | Not unchanged; disclose subset coverage |
| DP-T13 | Historical correction and stale worker | Re-evaluate dependencies; fence stale result |
| DP-T14 | Rights for internal use only | No external beta display |
| DP-T15 | Provider advisory rating or AI transfer during beta | Block affected output/transfer |
| DP-T16 | Critical dependency unresolved | Hold M01; no production implementation |

## 15. Revision record

v0.2.0 preserves DP-001–009 and PV-01–12, adds PV-13/14 and DP-T01–16 as proposed review fixtures, incorporates the supplied test report, updates B0/B1 boundaries and removes independent indicator/warm-up assumptions. Original v0.1.0 preserved. All Wave A–C approvals are recorded in conversation; this artifact remains draft. No new live calls, provider correspondence, legal review, contract verification or implementation performed. M01 remains open. No fallback vendor, budget, subscription or release approved. Next: EQUTICKS_API_REFERENCE.md v0.2.0 after owner approval. Artifact 026 remains paused.
