---
project: Seeknail
document: M01_PROVIDER_FEASIBILITY
version: 0.9.0
status: draft
last_updated: '2026-12-13'
dependencies:
  DATA_PROVIDER: 0.2.0
  EQUTICKS_API_REFERENCE: 0.2.0
  DATA_LICENSING: 0.1.0
  API_QUOTA_STRATEGY: 0.2.0
  LEGAL_REVIEW_CHECKLIST: 0.1.0
  M00_FINAL_DOCUMENTATION_AUDIT: 0.2.0
  PRODUCT_ROADMAP.md: 0.3.0
  COMPLIANCE_POLICY: 0.1.0
previous_version: 0.8.0
previous_sha256: 67ff398b582aad28a2d6335280f83e68730274d5dbc575eab545c563401593ad
---
# M01 — Provider feasibility evidence register

## 1. Authority and disposition

M00 conditionally closed by explicit owner approval in this conversation. M01.1 read-only review authorized; M01 remains HOLD. H-J3-01–04, J0-P01–18, ADR-001–010, A01–04, R01–14 and residual obligations remain binding. No live requests, purchases, implementation or release. Acceptance of this register is not M01 acceptance.

## 2. Source register

Local sources inspected (SHA-256 identifies bytes, not approval):

| File | SHA-256 |
|---|---|
| DATA_PROVIDER_v0.2.0.md | `ff6da1ce517847d3c7f59998d4ed831653577428141e7e97a34c773b5b9f161b` |
| EQUTICKS_API_REFERENCE_v0.2.0.md | `8acef3e8317018e800be9ca1bbb1c771a1acc71dc78a163da1208bfc14fa342f` |
| DATA_LICENSING.md | `54519aad8648a847969f79449a8596e1609d068b38a7af40d0f443ddb46962cf` |
| API_QUOTA_STRATEGY_v0.2.0.md | `4ae750edb4eb782a98cdd1769421619ca6c32bcf96ff0fdbce58aa4c327d0486` |
| LEGAL_REVIEW_CHECKLIST.md | `63be5ac9c1b2cf85bba4d729f0042495302c25d7eed656260cca56beee339596` |
| M00_FINAL_DOCUMENTATION_AUDIT_v0.2.0.md | `d180e42d15951274d531017e4bd40034ae58a066619f91faae5e3fba8d140c2c` |
| PRODUCT_ROADMAP_v0.3.0.md | `b2e16e79017f179cd37976fe35893a2dba1cb6cd021a82025f16e413b80b0587` |

Original provider sources retrieved as indexed text from the Library: `equticks-market-data-api.json` (OpenAPI 3.0.3, API 1.0, file ID file_00000000d95882118dcda4326cc4aeed) and `equticks-api-test-results(1).md` (2026-12-12, file ID file_0000000033c0821195c53d4c6fbb57aa). The similarly named report without (1) shows the same observations; not counted as independent replication. Original provider bytes were not materialized or hashed; the reference's recorded OpenAPI digest is not independently verified here. Report excerpts cover results, samples and notes; no raw request logs or signed terms inspected. DOCUMENTED = source contract; OBSERVED = historical report only; REQUIRED = existing Seeknail criterion; UNKNOWN = missing evidence. No new VERIFIED live behavior or rights.

## 3. Endpoint evidence

| Operation | Documented input | Historical observation | Disposition / gap |
|---|---|---|---|
| GET /api/candles | symbol; timeframe/count/adjustment/session optional | 200, IDX:BBCA, D, count=2, two bars | Critical B0; history, units, finality, corrections unknown |
| GET /api/search | q, market | 200, BBCA/idx, one match | B0; universe and lifecycle unknown |
| GET /api/symbol | symbol | 200, IDX:BBCA, stock, IDR, resolutions | B0; identity lifecycle and entitlement unknown |
| GET /api/quotes | symbols, comma-separated qualified IDs | 200, IDX:BBCA; missing symbols 400; no key 200 | B0 context; batch, reference and timestamps unknown; auth discrepancy |
| GET /api/breadth | market | 502 plain text | B1 disabled; no successful schema |
| GET /api/movers | market, optional sort/limit | 502 plain text | B1 disabled; no successful schema |
| GET /api/stats | symbol, market | 502 plain text | B1 disabled; no indicator contract |
| GET /api/analysis | symbol, market | 502 plain text | Restricted; no beta dependency |
| POST /api/screen | JSON object | 400 INVALID_INPUT for empty object | Deferred; no valid request contract |

All nine documented success bodies are generic objects. Global X-API-Key (or Bearer) remains required by policy; unauthenticated success is not permission or a quota workaround. Four 502s contradict the documented JSON error shape, not proof of permanent failure. Screen error lists additional markets beyond the five-value Market enum; do not expand scope. Retry-After header definition contains a malformed extra member; actual 429 behavior unknown. No documented date-range/pagination, calendar or instrument master operation; absence does not establish provider incapability.

## 4. Candle and identity evidence

Historical report shows candles with time, open, high, low, close, volume and meta.symbol/timeframe/requested/returned. Two timestamps differ by 86400; this does not establish timestamp units or exchange session finality. Quote sample lacks observation timestamp and reference session; changePercent convention unverified. Search and symbol agree on BBCA qualified identity in this sample only. Resolutions are not plan entitlements. Do not promote observed keys to required schema or infer adjustment/session defaults.

B0 requires EVT-001–003 and exact NUM-BASIC-v1: current plus prior 20 compatible completed eligible daily bars. Two bars do not demonstrate 21-bar sufficiency; no event computed. Confirm currency, volume units, precision, gaps, corporate actions, session/calendar, revisions and universe eligibility. No local financial-indicator or AI fallback. Preserve frozen manifests, distinct B0/B1 and matched/not_matched/unavailable/pending/failed outcomes; no denominator shrink. Guest public/synthetic only; verified active research subject to rights.

## 5. Provider verification register

All PV obligations remain open; historical observations are partial evidence, not PASS. API-C mappings retain existing identifiers.

| Existing ID | Evidence / remaining requirement | Next package |
|---|---|---|
| PV-01 | Keyed 200 and unkeyed quote 200; confirm auth, plan and test rights | M01.2/3 |
| PV-02 | Single search/symbol match; verify eligible universe and lifecycle | M01.3 |
| PV-03 | Two OHLCV samples; schema, precision, units, nullability and timestamp unknown | M01.3 |
| PV-04 | count=2 returned 2; verify 21 eligible bars, limits and continuity | M01.3 |
| PV-05 | No finality/delay/calendar evidence | M01.3 |
| PV-06 | No adjustment, suspension, holiday or gap evidence | M01.3 |
| PV-07 | One quote; verify batch, partials, currency and timestamps | M01.3 |
| PV-08 | Breadth/movers 502; optional disabled | Deferred B1 |
| PV-09 | Header pairs and errors observed; reset, charge and error behavior unknown | M01.3/4 |
| PV-10 | No revision evidence; verify correction process | M01.3 |
| PV-11 | No verified plan price/capacity or budget | M01.4 |
| PV-12 | No written rights or legal clearance inspected | M01.2/5 |
| PV-13 | Stats 502; methodology, components and adjacent observations unknown | Deferred B1 |
| PV-14 | Empty screen 400; valid request/rights unknown | Deferred future |

## 6. B0 dependency disposition

| Existing dependency | Required evidence (from DATA_PROVIDER) | Disposition |
|---|---|---|
| DP-001 — Stable instrument identity and eligible universe | Reconciled authorized list; equity classification, status, symbol changes and coverage documented | HOLD |
| DP-002 — Completed daily observations | Verified session/date, timezone, finality, open/high/low/close/volume semantics and units | HOLD |
| DP-003 — Historical sufficiency | Available count, continuity, retrieval limits and gap handling verified for each rule | HOLD |
| DP-004 — Chart and snapshot consistency | Same instrument, currency, adjustment and time basis; explicit snapshot versus completed close | HOLD |
| DP-005 — Market context | Universe, denominator, comparison period, sort and missing-data semantics verified | HOLD |
| DP-006 — Correction handling | Revision behavior, detection window and reprocessing feasibility documented | HOLD |
| DP-007 — Sustainable quotas and cost | Approved daily/period budgets, reset rules, rate limits, retries, cost and headroom | HOLD |
| DP-008 — Lawful use | Applicable rights for each data flow and audience; restrictions recorded | HOLD |
| DP-009 — Operational resilience | Error mapping, timeout, outage, escalation and safe recovery tests | HOLD |

## 7. Rights register

All DL-01–26 remain UNKNOWN; no grant inferred from API access, free beta or subscription. LR-01–06 and DL-RC obligations preserved. M01.2 must establish written test permission (DL-01), permitted sample handling, development/staging boundaries, authorized endpoints, personnel, quota and retention before live testing. B0 rights for collection, storage, cache, charts, quotes, derived events and operands, aggregate display, backups/logs, termination and external audiences must be independently established at applicable gates. Counsel must resolve upstream authority, conflicting terms and applicable legal duties. No correspondence sent. Synthetic default; no unauthorized data transfer or public previews.

| Existing right | Scope | Status |
|---|---|---|
| DL-01 | Internal feasibility calls | UNKNOWN |
| DL-02 | Development and staging | UNKNOWN |
| DL-03 | Production collection | UNKNOWN |
| DL-04 | Raw payload retention | UNKNOWN |
| DL-05 | Normalized database storage | UNKNOWN |
| DL-06 | Transient cache | UNKNOWN |
| DL-07 | Historical OHLCV chart | UNKNOWN |
| DL-08 | Quotes and instrument metadata | UNKNOWN |
| DL-09 | Basic Pulse subset aggregates | UNKNOWN |
| DL-10 | Derived technical event computation | UNKNOWN |
| DL-11 | Event evidence and revision display | UNKNOWN |
| DL-12 | Invited external alpha/beta | UNKNOWN |
| DL-13 | Public free beta | UNKNOWN |
| DL-14 | Stable Free | UNKNOWN |
| DL-15 | Paid Pro/Plus | UNKNOWN |
| DL-16 | Provider indicators/breadth/movers | UNKNOWN |
| DL-17 | In-app condition notifications | UNKNOWN |
| DL-18 | Telegram notifications | UNKNOWN |
| DL-19 | Market email notifications | UNKNOWN |
| DL-20 | Exports and downloads | UNKNOWN |
| DL-21 | AI inference transfer | UNKNOWN |
| DL-22 | AI retention/training/outputs | UNKNOWN |
| DL-23 | Backups and disaster recovery | UNKNOWN |
| DL-24 | Operational logs and audit | UNKNOWN |
| DL-25 | Termination and post-term handling | UNKNOWN |
| DL-26 | Marketing screenshots and previews | UNKNOWN |

## 8. Quota and economics

Historical remaining pairs 29998/299998 and 29990/299990 decreased by eight each. Neither initial caps, period duration, reset, charging per attempt, failure charging, concurrent limits nor account scope is established. Missing header is not proof of uncapped plan. No unauthenticated bypass, automatic upgrades or overages.

Existing illustrative model: 800 candle + 10 metadata/context + 20 repairs + 40 retries = 870 attempts/session; 22 sessions = 19,140 attempts; plus 800 bootstrap = 19,940. One unit per attempt is hypothetical, no quotes included. Not a budget or provider entitlement. M01.4 must include quote batching, non-session work, correction overlap, maximum verified weights, other consumers, protected reserves, daily and period headroom, price/taxes and owner-approved cash ceiling. Preserve separate R07 1.5x peak and 60-minute peak soak as later implementation evidence; quota model is not a load test.

## 9. Next work and gate

M01.2 proposed next: review existing written terms and test authorization; prepare an unsent provider question set covering test scope, storage/retention, display and derived rights, upstream authority, plan terms and costs. If missing, request owner-supplied evidence or separate correspondence authorization. M01.3 requires written permission, separately approved request cap, endpoint scope, stop conditions and secure credential handling; no deliberate quota exhaustion. M01.4 uses verified inputs only. M01.5 requires DP-001–009 disposition, applicable PV evidence, approved budget and rights, legal review and explicit owner decision. Optional B1 and screen remain disabled/deferred. M02 requires separate implementation authorization; external release requires separate rights, legal, security, recovery and acceptance gates.

## 10. Validation and limitations

Structural checks: nine endpoint rows, fourteen PV rows, nine DP rows and twenty-six DL rows; dependency metadata parsed and local source hashes unchanged. Historical report is not independently reproduced. No live API calls, implementation tests, purchases, correspondence or external release performed. No new requirement IDs or acceptance fixtures. This incremental register is a proposed organizational artifact; owner approval accepts M01.1 evidence review only, not provider feasibility.


## 11. M01.2 controlling disposition — rights review

Owner accepted v0.1.0 by exact digest and authorized this read-only revision. Sections 1–10 remain historical evidence; this section and following sections control current status. M01.2 review and unsent questions are complete for available evidence; actual test authorization is BLOCKED. M01.3 is NOT RUN and not authorized. M01 and DP-008 remain HOLD; PV-12 and every DL-01–26 remain open/UNKNOWN. No new requirement or acceptance IDs. Conditional M00 closure, H-J3-01–04, J0-P01–18, ADR-001–010, A01–04, R01–14 and all residual obligations remain binding.

### Evidence reviewed

| Source | Finding | Limit |
|---|---|---|
| Supplied OpenAPI, API 1.0 (indexed excerpts reviewed in M01.1) | Technical authentication, plan-dependent access, possible delay, informational use | Not a licence or permission to redistribute |
| Historical report dated 2026-12-12 | Four B0 endpoint successes, two daily bars, quota observations | Not permission, entitlement or independent replication |
| DATA_LICENSING §§1–4, 7–12 | Independent rights matrix, evidence authority, fail-closed and termination controls; existing bilingual unsent templates | Internal policy only |
| LEGAL_REVIEW_CHECKLIST §§4–7 | LRC-26–32 and other applicable legal reviews | No counsel determination |
| COMPLIANCE_POLICY | Internal product and legal boundaries | No regulatory clearance |
| DATA_PROVIDER §§8–11, EQUTICKS_API_REFERENCE, API_QUOTA_STRATEGY §§2–4 | Technical and quota prerequisites | No verified commercial terms or approved budget |

Targeted Library search for Equticks terms, licence, subscription agreement, upstream permission and correspondence returned internal documents and historical evidence, not an executed agreement. Search is not exhaustive; no conclusion that terms do not exist. No new web retrieval, provider contact, raw provider source hash verification or legal opinion. No provider agreement, plan order, written test grant, tariff, retention schedule or upstream chain was available for inspection. Prior test access does not retroactively authorize testing. Existing samples restricted to authorized internal evidence handling; do not duplicate, publish or transfer; confirm retention and isolate or purge as required with counsel.

## 12. Unsent provider questions — prioritized request

Subject: Equticks — internal evaluation permission and IDX data rights for Seeknail

Hello Equticks team,

We are preparing Seeknail (seeknail.net), a factual market intelligence service for supported IDX equities, initially a free public beta. We do not provide investment recommendations or trade execution. Before further API testing, could you provide the applicable agreement, plan/order terms and written clarification of the following? Please identify the contracting entity, authorized respondent, upstream licensors, effective dates, applicable clauses, exclusions and any required separate IDX agreement. Distinguish permitted, prohibited, conditional and separately priced uses.

**First priority — internal evaluation only:**

- DL-01/PV-01: May we perform bounded authenticated internal tests of candles, search, symbol and quotes? Specify account/plan, environment, instruments, permitted parameters, test dates, personnel and request limits; clarify authentication requirements and whether repeated historical observations are allowed.
- DL-02/04/05/06/23/24/25: May we inspect, retain and normalize test responses and sanitized metadata, compare corrections, cache or back up evidence? Specify fields, storage locations, access, permitted durations, deletion/return and audit obligations, including existing historical samples. Can we retain minimal schema fingerprints and quota observations?
- PV-09/11: What are daily and period caps, reset timezone/time, period duration, scope, endpoint weights, failure/timeout charging, rate and concurrency limits, quote batch and candle count limits? Provide actual plan price, currency, taxes, fees, overages, renewal and cancellation terms. Is a no-overage bounded test possible? Clarify 429 and missing quota headers without requiring deliberate exhaustion.
- PV-02–07/10: Please document eligible instrument universe, stable identities and lifecycle, daily bar timestamp/session/finality, delay, currency, precision, volume units, adjustment/session options, historical continuity, gaps and revisions; confirm retrieval of at least 21 compatible completed eligible daily bars, quote timestamps and reference basis. Provide schema documentation where available.

**Second priority — production and external rights, not requested as immediate activation:**

- DL-01 — Internal feasibility calls: please confirm written test permission, endpoints, quota, sample handling and applicable contractual restrictions.
- DL-02 — Development and staging: please confirm environment and personnel limits; synthetic default and applicable contractual restrictions.
- DL-03 — Production collection: please confirm authorized endpoints, instruments, frequency, delay and applicable contractual restrictions.
- DL-04 — Raw payload retention: please confirm permitted fields, purpose and maximum duration and applicable contractual restrictions.
- DL-05 — Normalized database storage: please confirm history and retention limits, transformations and applicable contractual restrictions.
- DL-06 — Transient cache: please confirm tTL, audience isolation, purge obligations and applicable contractual restrictions.
- DL-07 — Historical OHLCV chart: please confirm history depth, delay, display rights and applicable contractual restrictions.
- DL-08 — Quotes and instrument metadata: please confirm field-level display, names and attribution and applicable contractual restrictions.
- DL-09 — Basic Pulse subset aggregates: please confirm counts, denominator and derived distribution and applicable contractual restrictions.
- DL-10 — Derived technical event computation: please confirm explicit treatment of basic comparisons and outputs and applicable contractual restrictions.
- DL-11 — Event evidence and revision display: please confirm operands, historical windows, corrections and derived rights and applicable contractual restrictions.
- DL-12 — Invited external alpha/beta: please confirm named audience and external distribution permission and applicable contractual restrictions.
- DL-13 — Public free beta: please confirm public audience, registration limits, territory and applicable contractual restrictions.
- DL-14 — Stable Free: please confirm continuing free distribution and term and applicable contractual restrictions.
- DL-15 — Paid Pro/Plus: please confirm commercial use, fees, metering and reporting and applicable contractual restrictions.
- DL-16 — Provider indicators/breadth/movers: please confirm field-specific rights and validated contracts and applicable contractual restrictions.
- DL-17 — In-app condition notifications: please confirm delivery and content permissions and applicable contractual restrictions.
- DL-18 — Telegram notifications: please confirm third-party channel and onward distribution and applicable contractual restrictions.
- DL-19 — Market email notifications: please confirm channel-specific rights; not account mail and applicable contractual restrictions.
- DL-20 — Exports and downloads: please confirm machine-readable redistribution and recipient restrictions and applicable contractual restrictions.
- DL-21 — AI inference transfer: please confirm named processor, fields, geography and purpose and applicable contractual restrictions.
- DL-22 — AI retention/training/outputs: please confirm separate retention, training prohibition/permission, output distribution and applicable contractual restrictions.
- DL-23 — Backups and disaster recovery: please confirm copies, locations, expiry and restoration restrictions and applicable contractual restrictions.
- DL-24 — Operational logs and audit: please confirm minimal authorized metadata and evidence retention and applicable contractual restrictions.
- DL-25 — Termination and post-term handling: please confirm return/deletion, backup expiry, permitted surviving rights and applicable contractual restrictions.
- DL-26 — Marketing screenshots and previews: please confirm public promotional use; synthetic default and applicable contractual restrictions.

For DL-10/11 specifically, our three factual events compare completed daily volume against the prior 20 eligible bars, or current close against their maximum high/minimum low. Please distinguish computation, derived output distribution, exact operands, historical charts and revision evidence. For DL-09, clarify factual subset aggregates and denominator disclosure. For DL-12–15, distinguish invited external, free public beta, stable free and future paid audiences. Guests receive only public information/synthetic previews under our current policy; real research requires verified active accounts. No B1, AI, exports, external notifications or paid feature is being activated by this request.

Please specify attribution, delay, territories, user/reporting limits, change notice, suspension, termination, backup expiry and surviving rights. We would appreciate written answers and relevant agreements before proceeding. No subscription order or commitment is implied.

Thank you,
Seeknail team

**UNSENT.** No recipient address assumed. The owner may supply existing documents or separately authorize correspondence; do not send credentials, proprietary payloads or personal information. Existing Indonesian template in DATA_LICENSING §10 remains available.

## 13. Test authorization checklist — all unresolved

| Prerequisite | Required evidence | Current state |
|---|---|---|
| Authority and scope | Written applicable grant, upstream authority, effective dates, authorized account and personnel | BLOCKED |
| Test data handling | Explicit permitted inspection, sample retention, locations, access, sanitization and deletion; no external transfer | BLOCKED |
| Legal review | Resolve applicable internal-test blockers and conflicting terms; retain LRC-26–31 and all other applicable LRC obligations | BLOCKED |
| Budget | Verified applicable limits and conservative maximum charge, approved attempt and unit caps per window, cash ceiling, reserve and no unauthorized overages | BLOCKED |
| Test manifest | Approved instruments, endpoints, parameters, time window, sample sizes, expected evidence and stop conditions | NOT APPROVED |
| Credential handling | Secure server-side injection, no key in chat, URLs, logs or artifacts; approved environment | NOT APPROVED |
| Owner authorization | Separate explicit approval of bounded manifest after above prerequisites | NOT GRANTED |

Proposed M01.3 scope: only four B0 endpoints, representative eligible instruments selected after permission; no deliberate auth bypass, rate-limit exhaustion, stress test, screen, analysis or B1 probes. No numeric cap selected because plan and charges are unknown. Count all attempts including retries and potentially charged timeouts; independently enforce each quota window, rate/concurrency and cash ceiling. Stop on rights uncertainty, expired grant, cap/reserve exhaustion, ambiguous charging, unexpected fees, credential exposure, repeated errors, invalid schema or inability to safely retain evidence. No automatic retry outside approved budget. Record sanitized attempt evidence, UTC timestamps, status, latency, schema, quota and limitations only as permitted. Synthetic fixtures remain default. A test grant does not authorize production, public display or onward transfer.

## 14. Evidence intake and next decision

For each DL row record evidence reference/hash where permitted, contracting entity, authorized signer, upstream chain, clause/version, scope/fields, purpose, environment, audience, territory, channel, delay, retention, attribution, limits, effective/expiry, restrictions, reviewer and decision. Use existing UNKNOWN/UNDER_REVIEW/GRANTED/DENIED/EXPIRED/REVOKED/SUSPENDED states; only current complete GRANTED permits the covered use, subject to other gates. Resolve conflicting terms with counsel, not permissive inference. No admin override. Owner approves scope/cost, counsel resolves legal authority, engineering verifies enforcement. No grant inferred from silence, sales claims, free beta or API success.

M01.2 documentation acceptance does not close rights verification. Next action: owner supplies applicable written terms/test permission or separately authorizes sending the unsent questions. Review replies and revise this register before requesting M01.3 authorization. If permission cannot be established, hold M01 or seek separately approved lawful alternative/scope change. M01.4/5, M02 and external release remain gated. Preserve DL-RC01–07, DL-T01–32, LR-01–06, LRC-01–38 and LR-T01–18; no fixtures executed. No new retention duration, provider plan, cost commitment, feature or legal conclusion selected.

## 15. Revision provenance and structural validation

Source hashes calculated in this revision (not independent approval certification):

| File | SHA-256 |
|---|---|
| M01_PROVIDER_FEASIBILITY_v0.1.0.md | `c9387d2e307af09c9c6c8e9cf242f518498d9258e042aefeda1c82658a9974e0` |
| DATA_LICENSING.md | `54519aad8648a847969f79449a8596e1609d068b38a7af40d0f443ddb46962cf` |
| LEGAL_REVIEW_CHECKLIST.md | `63be5ac9c1b2cf85bba4d729f0042495302c25d7eed656260cca56beee339596` |
| COMPLIANCE_POLICY.md | `71b31d1411fd3ff46537218e7ff11badab9ca43b511c72ffaa39c9d1dc919e03` |
| DATA_PROVIDER_v0.2.0.md | `ff6da1ce517847d3c7f59998d4ed831653577428141e7e97a34c773b5b9f161b` |
| EQUTICKS_API_REFERENCE_v0.2.0.md | `8acef3e8317018e800be9ca1bbb1c771a1acc71dc78a163da1208bfc14fa342f` |
| API_QUOTA_STRATEGY_v0.2.0.md | `4ae750edb4eb782a98cdd1769421619ca6c32bcf96ff0fdbce58aa4c327d0486` |
| M00_FINAL_DOCUMENTATION_AUDIT_v0.2.0.md | `d180e42d15951274d531017e4bd40034ae58a066619f91faae5e3fba8d140c2c` |
| PRODUCT_ROADMAP_v0.3.0.md | `b2e16e79017f179cd37976fe35893a2dba1cb6cd021a82025f16e413b80b0587` |

Original body preserved verbatim; prior metadata version updated and COMPLIANCE_POLICY dependency added. All 26 original rights rows remain UNKNOWN. The unsent request covers all 26 existing rights IDs. No live API requests, correspondence, purchases, production implementation, external release or implementation tests performed. Structural validation only; no contractual or legal certification.

## 16. M01.3 preparation — current controlling disposition

2026-12-13: owner approved v0.2.0 (SHA-256 recorded in front matter), confirmed possession of API key and access to all endpoints, explicitly confirmed internal testing permission for Seeknail and approved a maximum of 50 requests, subject to quota and cost verification before execution. Owner authorized preparation only, not live requests before manifest approval. This section supersedes earlier preparation status statements in §§1, 9, 13–14 only to the extent explicitly stated here; historical records remain intact. M01.1 and M01.2 accepted at documentation level; M00 conditionally closed; M01 HOLD.

Owner statement is evidence of reported permission, not an independently inspected written grant from the rights holder. DL-01 remains UNKNOWN/under review; all DL-01–26 remain UNKNOWN in the authoritative rights register. No waiver of written grant, upstream authority, permitted sample handling or applicable legal review. No provider correspondence requested or sent. Existing owner confirmation can be supplemented by existing written evidence, including a provider message, without requiring a formal new letter. No API key requested or stored. No actual plan, rate, price, quota, reset, charge or cash ceiling verified. No test executed.

## 17. Proposed bounded manifest — approval required

The following is a proposed allocation, not a dispatch schedule or a commitment to consume all 50 attempts. Sequential execution only, in an approved internal environment and time window, after all prerequisites in §18. Exact qualified instruments, parameter values, dates and minimum spacing must be confirmed in the final manifest before execution. IDX:BBCA is the sole historical candidate, not verified current eligibility; choose up to three additional authorized instruments representing less-active, recently listed and corporate-action-affected cases where available. No substitution without approval. Do not claim full-market coverage.

| Workload | Maximum attempts | Proposed parameters and purpose | Existing verification |
|---|---:|---|---|
| Search | 4 | q=approved ticker, market=idx; one per candidate | PV-02 |
| Symbol | 4 | symbol=approved qualified identity; reconcile search and metadata | PV-01/02 |
| Candles initial | 8 | D, count=21 and one approved larger count per candidate; explicit approved adjustment/session only if documented | PV-03/04/06 |
| Candles follow-up | 12 | Up to three repeat observations per candidate at approved session/finality checkpoints; compare overlap and corrections | PV-05/06/10 |
| Quotes | 8 | Up to four single-symbol requests and four permitted batch/repeat requests; batch size within verified entitlement | PV-07 |
| Contingency | 14 | Only approved B0 requests for bounded retry or evidence gaps; no automatic use, no new endpoint or unapproved parameters | PV-01–07/09/10 |
| Total | 50 | 36 planned maximum + 14 reserve | PV-09/11 |

All outbound attempts count, including failures, retries, redirects if allowed (automatic redirects disabled), and ambiguous timeouts. No retries by default; contingency use requires recorded authorization within manifest and budget. No preflight API probe outside cap. No unauthenticated or invalid-key probe, deliberate 429, load test, malformed live request, B1, analysis or screen. PV-08/13/14 remain deferred/disabled; PV-12 remains independent rights gate. No provider requests to verify budget before authorization: use existing account/plan documentation or owner-supplied evidence. If insufficient, hold.

Expected evidence: PV-01 authenticated response without secret capture; PV-02 consistent qualified identity and documented universe/lifecycle source (sample not enumeration); PV-03 schema/type/order/unit checks; PV-04 at least 21 compatible completed eligible bars, count/truncation and history constraints; PV-05 verified exchange calendar, timestamp, delay and finality (repeat samples alone insufficient); PV-06 adjustment basis, gaps and corporate actions (no gap compression); PV-07 timestamp/reference basis, currency, batch and partial response semantics; PV-09 observed quota changes and naturally occurring errors, not proof of charging contract; PV-10 overlapping revisions and documented correction process (absence of observed change not proof of immutability); PV-11 actual plan economics and later M01.4 model; PV-12 rights/legal evidence. Each remains OPEN, tests NOT_RUN. Missing contract semantics remain HOLD even with HTTP 200. Synthetic fixtures for adverse cases only, separately authorized later.

B0 event input acceptance: current plus prior 20 eligible compatible completed daily bars, exact finite decimal/rational comparisons, positive volume baseline, strict breakout/breakdown inequalities; equality nonmatch, incompatible/missing data unavailable. No local indicator fallback, no advice, no production event publication. This manifest is evidence collection, not event engine testing.

## 18. Pre-execution gates and budget

| Gate | Current disposition |
|---|---|
| Owner internal permission statement | RECEIVED; not provider grant |
| Applicable written test grant, scope, account, authority and expiry | HOLD |
| Sample inspection, storage, retention, deletion and minimal audit rights | HOLD |
| Applicable legal review and conflicts resolved | HOLD |
| Verified plan caps, reset windows, rate/concurrency, weights, failure charging and other consumers | HOLD |
| Verified price/tax/fees, no unauthorized overage, approved cash ceiling | HOLD |
| Exact instruments, counts, time window, checkpoints, spacing and contingency authorization | HOLD |
| Secure credential injection and approved execution environment | HOLD |
| Separate explicit final manifest and execution approval | NOT GRANTED |

50 is an absolute attempt ceiling, not a quota-unit or cash budget. For each applicable window, consumed + inflight reserved + proposed worst-case charge must be <= verified capacity minus protected reserve. Reserve all applicable units atomically before dispatch; reconcile authoritative outcomes; ambiguous charges remain reserved/charged until resolved. Use the stricter of 50 attempts, verified rate/window budgets and approved cash ceiling. Unknown weights or caps block dispatch. No assumption of free requests, no automatic upgrade, no unauthorized overage. Cost model requires actual currency, incremental cost, taxes, fixed plan costs and maximum permitted spend; no purchase. Stop before first request if any gate unresolved. Stop during run on rights uncertainty, expiry, unexpected cost, missing/malformed quota headers unless verified uncapped, ambiguous charging, credential exposure, unexpected schema or repeated errors; pause on any 429, honor valid Retry-After and require review before resuming. No silent B0 scope reduction.

## 19. Evidence and approval handoff

For each authorized attempt record manifest row, UTC timestamp, environment, endpoint, redacted parameters, status, latency, schema fingerprint, quota before/after where known, charged/reserved units, evidence location, result PASS/FAIL/BLOCKED/NOT_RUN and limitation/reviewer. Store only permitted minimal evidence; no key, auth header, raw payload or restricted data in chat/logs/artifacts. Raw retention defaults to no persistence pending explicit rights; if even minimal evidence is not permitted, stop. Do not send samples to third parties. Evidence retention and deletion follow DATA_LICENSING, not an invented duration. Keep existing historical observations separate from future run. Final manifest approval must specify exact values and verified evidence for §18; approval of this draft alone cannot authorize live calls.

Preserve all prior governance and release gates including H-J3-01–04, J0-P01–18, ADR-001–010, A01–04, R01–14, residual M00 obligations, all PV/DP/DL/LR registers, B1 disabled, M01.4/5 acceptance and separate M02 implementation authorization, M06/M07 external-use gates. No new requirement IDs. No provider correspondence, live calls, purchases, production implementation, release or implementation tests. Next: owner review of this preparation artifact, supply missing permission/plan evidence, finalize exact manifest and seek separate execution approval.

## 20. Revision validation

Additive revision: prior body preserved verbatim; metadata version and previous checksum updated. Structural validation only, not legal clearance or live feasibility. Allocation checked: 4+4+8+12+8+14=50. All historical rights rows remain UNKNOWN. No source edits. Proposed allocation and candidate selection strategy are author choices for owner review; exact instrument list and dates deliberately unset. No verified contract or quota evidence newly supplied beyond owner statement.


## 21. M01.3 finalization — owner acceptance and remaining gates

Owner approved v0.3.0 by exact SHA-256 and authorized manifest finalization only. The actual prior artifact digest matches. M01.3 preparation is accepted at documentation level; execution remains BLOCKED and NOT_RUN. This revision is a finalization candidate, not an executable approved manifest. Sections 16–19 remain binding except for the updated preparation acceptance. No new permission, plan or account evidence accompanied this approval.

Reviewed local EQUTICKS_API_REFERENCE v0.2.0 §§2–3 and the existing evidence register. GET and X-API-Key are documented; search q/market, symbol symbol, candles symbol/timeframe/count and quotes symbols are documented. No date-range parameter is documented. Adjustment and session values/defaults remain unknown. Historical BBCA count=2 and remaining quota observations do not establish current entitlement or price. Owner reports permission and access; written rights-holder scope and sample handling remain unverified. No external retrieval or requests were made.

## 22. Candidate manifest — exact proposed request matrix

Candidate A = IDX:BBCA; B/C/D = unresolved less-active, recently listed and corporate-action-affected IDX equities respectively. Do not invent current eligibility or substitute symbols. Each candidate must be confirmed against an authorized existing instrument source before approval. If a category is unavailable, explicitly revise the manifest and document the coverage gap. Proposed larger candle count = 30, subject to verified entitlement; 21 returned bars alone may include an incomplete bar. Omit adjustment/session until defaults are documented as compatible or explicitly approved values replace omission. No inferred defaults.

| Group | Candidate request parameters (URL encoded at execution) | Attempts |
|---|---|---:|
| Search | q=ticker(A/B/C/D), market=idx; one each | 4 |
| Symbol | symbol=A/B/C/D; one each | 4 |
| Initial candles | symbol=A/B/C/D, timeframe=D, count=21 then 30; two each | 8 |
| Follow-up candles | symbol=A/B/C/D, timeframe=D, count=30; one each at three approved checkpoints | 12 |
| Single quotes | symbols=A/B/C/D; one each | 4 |
| Batch quotes | symbols=A,B and C,D; each pair at two approved checkpoints | 4 |
| Reserve | Same approved B0 parameters only; individually authorized | 14 |
| Total | 36 planned maximum + 14 reserve | 50 |

Sequence: search and symbol identity first; stop on unresolved identity; initial candles and single quotes next; batch only if two-symbol entitlement verified; follow-up only within approved dates and finality checkpoints. Proposed checkpoints: after documented finality on first eligible session, after documented finality on next eligible session, and one later approved correction observation. Exact WIB/UTC dates, exchange calendar, provider delay, timeout and minimum request spacing remain unset pending evidence. Sequential only; no automatic retry or redirect. All attempts count. No live negative tests or deliberate exhaustion. Do not dispatch any row until all prerequisites are satisfied. Record results per §19; a missing timestamp, insufficient completed bars or unknown basis is a gap, not a pass. Recently listed candidate may legitimately lack 21 eligible bars; record unavailable, never fabricate or compress history.

## 23. Evidence intake and approval blockers

| Required input | Current evidence | Disposition |
|---|---|---|
| Internal permission and sample handling | Owner confirmation only | Written scope/authority, retention and minimal evidence rights missing |
| Plan and quota | Historical remaining 29990/299990 | Current caps, remaining, reset, scope, weights, failure charging, rate and concurrency unknown |
| Cost | No tariff or plan invoice | Currency, fixed/incremental fees, taxes, overage and owner cash ceiling unknown |
| Instruments | Historical BBCA only | Current eligibility and B/C/D identities missing |
| Parameters | Reference documents names and D | Count 30 and batch 2 entitlement, session/adjustment basis unknown |
| Timing and environment | No approved values | Dates, checkpoints, spacing, timeout, secure scoped credential and environment missing |
| Legal and final approval | Prior preparation approval only | Applicable legal review and separate execution approval missing |

Owner may supply existing provider messages or agreement, redacted account plan/usage screenshots or invoice, and authorized instrument list. No need for new formal correspondence if existing evidence suffices. Do not supply API key in chat. If plan evidence establishes zero incremental charge, owner may approve a zero incremental cash ceiling; do not assume it. No live preflight. Use §18 atomic admission and stop rules; maximum attempts = min(50, approved remaining attempt budget), with separate worst-case quota and cash constraints in every window. No dispatch if any prerequisite remains unknown. Final approval must bind exact resolved matrix, dates, environment, evidence and cash ceiling; this draft approval cannot authorize execution.

## 24. Validation and disposition

Prior body preserved verbatim, metadata updated, allocation 4+4+8+12+4+4+14=50. All 26 rights rows remain UNKNOWN; PV and DP dispositions unchanged. No new requirement IDs. Proposed count 30, pair batching and checkpoint pattern are author choices, not verified provider capabilities. No live requests, correspondence, purchases, implementation or tests performed. M01.4/5 pending, M02 separately gated; all H-J3-01–04, governance, licensing and release obligations preserved. M01 remains HOLD pending evidence and separate execution approval.


## 25. Owner-supplied PRO account evidence — controlling update

2026-12-13: owner authorized this additive revision and candidate selection, not live requests. v0.4.0 digest matches the prior published digest; no separate explicit acceptance of v0.4.0 is inferred. M01.3 preparation remains accepted; this candidate awaits review. §§25–29 update §§21–24 only where explicitly stated. All prior gates remain binding.

| Evidence | Source and disposition |
|---|---|
| PRO; 300,000 requests/month; unlimited daily | Owner-supplied account information; planning inputs, not independently verified entitlement |
| Rp149,000/month | Owner-authorized cost assumption; billing period, tax, overage and incremental charges unverified |
| Account dashboard text | Owner supplied: own-platform API calls; keys carry plan markets/timeframes/request limits; all keys share account limits |
| Key inventory | One of five active keys, testing-local active; no credential or prefix retained here; scoped test use not established |
| Authentication | Dashboard quick start and local reference agree on X-API-Key; no live verification |
| Rights | Dashboard supports technical own-platform access; does not establish written test scope, upstream authority, sample retention, storage or redistribution rights |

Historical remaining quota 29990/299990 is not current capacity. Daily unlimited is owner-reported and does not imply unlimited rate, concurrency or absence of other windows. No current remaining quota, reset, charging weights, failure charging or other consumer usage established. DL-01–26 remain UNKNOWN; DP-008 HOLD; PV-01–14 open. No provider contact or purchase.

## 26. Preliminary economics (not M01.4 acceptance)

Assuming one quota unit per attempt and fixed monthly price, 50 attempts = 0.0166667% of nominal monthly cap; allocated equivalent Rp24.83, not incremental invoice cost. Planned 36 = 0.012%; reserve 14 = 0.0046667%. Illustrative B0: 800 instruments x one daily candle call + 70 additional calls = 870/day; 22 collection days = 19,140/month (6.38%), nominal remainder 280,860, allocated equivalent Rp9,506.20. Excludes initial backfill, corrections beyond allowance, other account consumers, taxes and unknown charging weights. No measured coverage or approved production schedule. No per-user provider dispatch assumption; centralized ingestion remains conditional on rights. No cash ceiling inferred from package price; require verified incremental charges and explicit cash ceiling before dispatch. M01.4 remains pending.

## 27. Candidate manifest — named instruments and request matrix

Selected research samples (not investment recommendations or verified current eligibility): A IDX:BBCA historical successful sample; B IDX:BBRI second established-equity candidate and documented quote example; C IDX:WIFI candidate for corporate-action history investigation; D IDX:CDIA candidate for relatively recent listing investigation. B is a comparison instrument, not asserted low-liquidity; C/D characteristics, dates and current eligibility are unverified hypotheses. Low-activity and short-history coverage remain gaps unless authorized existing evidence establishes them; do not claim either condition from ticker choice. Confirm each identity, market, eligibility and intended characteristic from authorized existing evidence before execution; revise with approval if unsuitable. No external lookup performed. No substitution during run.

| Group | Exact proposed parameter expansion | Attempts |
|---|---|---:|
| Search | GET /api/search; market=idx; q=BBCA, BBRI, WIFI, CDIA individually | 4 |
| Symbol | GET /api/symbol; symbol=IDX:BBCA, IDX:BBRI, IDX:WIFI, IDX:CDIA individually | 4 |
| Initial candles | GET /api/candles; symbol each of A/B/C/D; timeframe=D; count=21 then 30 per symbol | 8 |
| Follow-up candles | Same four symbols, timeframe=D, count=30 at each of three approved checkpoints | 12 |
| Single quotes | GET /api/quotes; symbols each qualified symbol individually | 4 |
| Batch quotes | GET /api/quotes; symbols=IDX:BBCA,IDX:BBRI or IDX:WIFI,IDX:CDIA; each pair at two approved checkpoints | 4 |
| Reserve | Up to 14 individually authorized repeats of approved rows only | 14 |
| Total | 36 planned maximum + 14 reserve | 50 |

All calls HTTPS GET to documented api.equticks.com, X-API-Key via secure runtime only, URL-encode values. No date-range parameter. Adjustment/session omitted only after compatible defaults established, otherwise revise exact parameters before approval. Count 30, batch 2, D entitlement not verified. Search then symbol identity reconciliation, initial candles then single quotes, batch and follow-ups only at approved checkpoints. Checkpoints proposed: first eligible completed session after documented finality, next eligible completed session after finality, later approved correction observation; batch at first two. Exact dates WIB/UTC, calendar, delay, timeout, minimum spacing and approved environment remain unresolved. Sequential only, no auto retry/redirect; count all attempts including ambiguous outcomes; no live preflight. Stop on identity mismatch or §18 conditions. No reserve automatically released. Preserve §17 B0 input and evidence criteria; missing 21 eligible bars is unavailable, not a pass; no synthetic fill or gap compression. No B1, analysis, screen, negative live tests or quota exhaustion. All tests NOT_RUN.

## 28. Remaining execution gates and handoff

| Gate | Disposition |
|---|---|
| Owner internal permission and 50-attempt cap | Received; not a written rights-holder grant |
| Written test scope, authority, sample inspection/retention/deletion/minimal audit rights and applicable legal review | HOLD |
| PRO plan nominal capacity and price | Owner supplied; independent verification and current remaining/reset/weights/rate/concurrency/other consumers HOLD |
| Cash ceiling, tax, incremental charges and overage protection | HOLD |
| Named candidates and parameter names | Proposed; current identity/eligibility, count/batch entitlement and adjustment/session semantics HOLD |
| Exact timing, calendar, spacing, timeout, environment and secure scoped key | HOLD |
| Final resolved manifest and separate execution approval | NOT GRANTED |

Use existing redacted account plan/usage evidence and written provider permission where available; no requirement to initiate correspondence if existing evidence suffices. No key in chat. Before first call apply §18 atomic admission in every applicable window, including shared account consumption, protected reserve, worst-case weights and cash ceiling; unknown blocks. If any gate cannot be resolved, remain HOLD. No live verification to resolve pre-execution gaps. Record evidence per §19 only within permitted handling rights. Candidate approval alone is not execution authorization. No new document required merely to restate unresolved inputs.

## 29. Revision validation and disposition

Prior body preserved verbatim; version and previous digest updated. Allocation 4+4+8+12+4+4+14=50; four distinct named candidates; 36 planned and 14 reserve. All 26 rights rows remain UNKNOWN. No new requirement IDs. Candidate choices, counts, batch pairing and checkpoint pattern are author proposals, not verified instrument characteristics or provider capabilities. Structural validation only. M00 conditionally closed; M01.1/2 and M01.3 preparation accepted at documentation level; M01.3 execution BLOCKED/NOT_RUN; M01.4/5 pending; M02 separate implementation gate. Preserve H-J3-01–04, J0-P01–18, ADR-001–010, A01–04, R01–14, all residual M00, PV/DP/DL/LR and governance obligations, B1 disabled and M06/M07 external release gates. No live requests, correspondence, purchases, implementation, tests or release. M01 HOLD.


## 30. Controlling update — bounded probe acceptance and pause

Owner approved v0.5.0 by exact digest, then explicitly simplified internal-test evidence to owner attestation and temporary sample inspection, approved local manual cURL execution of four named requests after confirming prerequisites, and subsequently accepted the initial probe results and ordered a pause. This section and §§31–34 supersede earlier NOT_RUN/BLOCKED statements only for the four completed observations and the specific internal-test authorization. The remaining 46 attempts are not authorized for dispatch. No formal rights-holder grant or legal clearance is inferred. Owner attestation does not change DL-01–26 UNKNOWN, DP-008 HOLD, or PV-12 open. No permanent raw storage, redistribution, upgrade, incremental expenditure or implementation authorized.

Owner-supplied dashboard and subsequent correction: PRO, daily cap 30,000 (supersedes unlimited), monthly cap 300,000, shared account quota, 60 requests/minute, daily reset reported 00:00 UTC/07:00 WIB; hard exhaustion without upgrade per owner. Rp149,000/month remains an assumption. Dashboard values are historical, not live capacity. Owner confirmed final prerequisites including charging bound, reserve, no competing usage and minimal metadata handling, but exact reserve/weight values were not supplied. Local manual configuration: sequential, minimum two seconds, timeout 15 seconds, no retry or redirect, Rp0 incremental ceiling. Pasted commands show timeout but not explicit disabling of curl configuration/retry; actual local curl configuration and elapsed latency are not independently established.

## 31. Sanitized owner-executed evidence

Source: owner-pasted terminal observations in this conversation, 2026-12-13; not independently executed or captured by reviewer. Owner accepted initial results. All four responses reported HTTP/2 200 and application/json. Date header is server response time, not measured client latency. No raw market values, response bodies, credentials, request IDs, or network telemetry copied into this revision. Metadata only; no additional data transfer authorized. Raw responses were pasted by owner in conversation despite prior metadata-only guidance; this revision does not reproduce them or claim their deletion. Retention/handling obligations remain open.

| Test | GET endpoint and parameters | Server date UTC | Daily remaining | Period remaining | Sample disposition |
|---|---|---|---:|---:|---|
| FP-01 | /api/search; q=BBCA; market=idx | 10:08:15 | 29999 | 299988 | PASS identity discovery |
| FP-02 | /api/symbol; symbol=IDX:BBCA | 10:08:22 | 29998 | 299987 | PASS sample identity/metadata |
| FP-03 | /api/candles; symbol=IDX:BBCA; timeframe=D; count=21 | 10:08:27 | 29997 | 299986 | PARTIAL: structure/count observed |
| FP-04 | /api/quotes; symbols=IDX:BBCA | 10:08:32 | 29996 | 299985 | PARTIAL: single quote structure/timestamp |

Baseline dashboard remaining 30000/299989; observed decrement one per call in both windows, including first relative to historical dashboard. Later consecutive headers corroborate this for three calls. No universal charging rule inferred. Server date spacing 7/5/5 seconds is consistent with approved pacing, not proof of client start intervals. No retries reported. Four attempts charged to M01.3; 46 unused, held (32 planned + 14 reserve). No further requests. No measured latency, independent schema fingerprint or complete audit record available; do not fabricate.

Search and symbol identity matched qualified symbol, ticker, exchange and stock type. Symbol metadata includes currency IDR, timezone Asia/Bangkok (UTC+7 at observation), price scale, minimum move, sessions, status, extended-hours flag and resolutions including D. Provider timezone label and session metadata do not establish authoritative IDX calendar, holidays, auctions or finality.

Candles: 21 requested/returned; time/open/high/low/close/volume present; exhausted=false, truncated=false, adjustment=splits, session=regular. Observed timestamps span 2026-11-13 09:00 WIB to 2026-12-11 09:00 WIB (UTC+7), ascending, distinct, weekday dates; this does not verify eligible-session continuity against exchange calendar. No price/volume values retained. Adjustment label observed, not methodology or consistency. No explicit completed-bar flag established. Quote includes updatedAt, currency, last, change, changePercent, open/high/low, prevClose, volume, bid/ask and sizes. Quote timestamp converts to 2026-12-11 17:00:48 WIB; Sunday observation is consistent with weekend closure but not proof of freshness semantics. Latest quote/candle values appeared consistent in sample inspection; no raw values retained. B0 input fields available, not 21 verified compatible completed bars; no event computation or event-engine test performed.

## 32. Residual verification register

All PV items remain open; partial observations do not constitute closure.

| PV | Updated evidence and residual |
|---|---|
| PV-01 | Keyed success reported; auth enforcement, plan entitlement and scope beyond sample unresolved |
| PV-02 | BBCA identity consistent; universe, lifecycle, other instruments unresolved |
| PV-03 | OHLCV fields observed; units, precision, nullability and full contract unresolved |
| PV-04 | Count 21 returned; completed eligible compatible bars, calendar continuity, larger limits unresolved |
| PV-05 | Timestamp and closed status observed; finality, delay and authoritative calendar unresolved |
| PV-06 | splits/regular labels observed; methodology, gaps, suspensions, adjustments unresolved |
| PV-07 | Single quote with updatedAt; timestamp semantics, batch and partials unresolved |
| PV-08 | Deferred B1, disabled |
| PV-09 | Four successful calls observed; universal weights, failure charging, reset reconciliation, shared usage unresolved |
| PV-10 | No repeated historical observation; corrections unresolved |
| PV-11 | Owner plan/cost and sample charging support preliminary model; capacity, reserves and full costs unresolved |
| PV-12 | Owner internal attestation only; rights-holder grant, storage, redistribution and applicable legal review unresolved |
| PV-13 | Deferred B1, disabled |
| PV-14 | Deferred future, disabled |

Cross-instrument, low-activity, short-history, corporate-action, batch, longer-history and correction coverage not run. No automatic release of remaining budget. H-J3-01–04 and all prior governance and residual obligations remain open as previously recorded.

## 33. M01.4 readiness assessment (not execution or acceptance)

Recommend READY FOR DOCUMENTATION-LEVEL M01.4 REVIEW subject to separate owner approval; M01.3 initial probe accepted, full verification incomplete and paused. M01 overall HOLD. No new live tests required merely to model economics. Inputs: nominal daily 30,000, monthly 300,000, 60/min, Rp149,000/month assumption; sample successful weight one, not guaranteed. Illustrative 800 instruments + 70 extra calls/day, 22 days: 870/day (2.9% daily cap), 19,140/month (6.38%), nominal remainder 280,860/month, equivalent allocation Rp9,506.20, fixed subscription assumption Rp149,000. At 30 calls/min illustrative sequential pacing, 870 calls require about 29 minutes excluding latency and pauses; not measured throughput or approved production schedule. Initial backfill, shared consumers, protected reserve, failure/correction costs, weights, rate windows, taxes and actual billing must be modeled. No per-user dispatch assumption. Centralized storage remains rights-gated. M01.4 may assess scenarios without closing PV-09/11 or any licensing/legal item. M01.5 must explicitly decide whether residual gaps require targeted tests or HOLD; no automatic M02 authorization.

## 34. Revision validation and disposition

Additive revision of exact approved v0.5.0; previous body preserved verbatim, version and previous digest updated. Structural validation only. M00 conditionally closed; M01.1/2 accepted; M01.3 initial probe accepted by owner, remaining verification paused; M01.4 review candidate pending approval; M01.5 pending; M02 separately gated. Preserve DL-01–26 UNKNOWN, DP-008 HOLD, PV-01–14 open, H-J3-01–04, J0-P01–18, ADR-001–010, A01–04, R01–14, all residual M00, LR and governance obligations, B1 disabled, M06/M07 release gates. No new requirement IDs. No reviewer-executed API requests, provider contact, purchases, production implementation, implementation tests or external release. Owner executed four calls before pause; no new calls in this revision. No assertion of legal clearance, verified production capacity or release readiness.

## 35. M01.4 — authority and model inputs

Owner accepted v0.6.0 by exact SHA-256 and authorized documentation-only M01.4 and v0.7.0. M01.3 remains paused at 4/50; 46 attempts held, not authorized. M01 HOLD. This section supersedes §33 pending-review status only. Model results are conditional arithmetic, not verified capacity, new requirements, production configuration, or a cash commitment.

Reopened exact v0.6.0 and local API_QUOTA_STRATEGY_v0.2.0 (SHA-256 4ae750edb4eb782a98cdd1769421619ca6c32bcf96ff0fdbce58aa4c327d0486), DATA_INGESTION_v0.2.0 (653e6df202d6ce9c7b47370e93b9acc5caad6b320d5a60391861a95ba84b8ec3), EQUTICKS_API_REFERENCE_v0.2.0 (8acef3e8317018e800be9ca1bbb1c771a1acc71dc78a163da1208bfc14fa342f), BACKGROUND_JOBS_v0.3.0 (17d65be536a2a3715070a732ab05169b1b4ecceab1f19a088474c4f4cd202d18). Preserve QTA-001–007, ING-J01–11 and JOB controls; no changes to those artifacts. §31 remains the sanitized evidence basis; no new raw evidence copied.

Owner-reported nominal caps 30,000 daily, 300,000 subscription period, 60 requests/minute, shared account; assumed fixed Rp149,000/period, no automatic overage or upgrade. Four sample successes observed one unit each, not a maximum weight contract. Daily reset reported 00:00 UTC, period boundary and attribution require verification. All scenario inputs below are author-selected planning assumptions, not owner-approved operating settings: 22 sessions plus 9 non-session days, 10% protected reserve in both quota windows, 30 attempts/minute illustrative pacing, one unit per attempt baseline, no B1. No actual current balance assumed. Period may not equal calendar month.

## 36. Workload worksheet and initial backfill

For N eligible instruments, daily attempts A = N*c + ceil(P/b)*f + M + H + R, where c is candle calls/instrument/session, P quote subset size, b verified batch size, f snapshot cycles, M identity/calendar allowance, H repair/correction retrieval, R retry attempts. Each endpoint's attempts multiplied by its verified maximum charge per applicable window; use separate weights, including ambiguous dispatches. Period forecast = sum of session and non-session demand + bootstrap + other account consumers + any test/maintenance demand not already counted. Never double count settled usage and forecast. Unknown weight or rights blocks normal dispatch.

Baseline illustrative N=800, c=1, P=100, b=1 (no assumed batch entitlement), f=1, M=10, H=20, R=40: 970 attempts/session. Nine non-session days at 20 attempts/day (maintenance/repair allowance) = 180. Quote allowance is additional to the earlier 870 example, which excluded quotes. Basic Pulse remains required B0; subset/cadence not approved and must be adequate for its disclosed scope. Search is not a full universe source; M is a placeholder, not evidence that a calendar endpoint exists. No per-user upstream refresh. ING-J09/J10 local computation does not itself consume provider calls.

Bootstrap: minimum current + preceding 20 compatible completed eligible bars. At N=800, 16,800 observations, conditional 800 candle attempts if one count=21 call suffices per instrument. Add up to 800 search and 800 symbol calls as illustrative identity reconciliation, not proof of universe enumeration. Base bootstrap 2,400 attempts; separate 240 contingency attempts (10%, ordinary retry/repair allowance, not protected reserve), total 2,640. Do not duplicate daily and bootstrap collection when authorized compatible inputs can be reused; model conservatively counts both. At 200 instruments per session, 660 extra attempts/session over four sessions, baseline peak 1,630. One-day alternative 3,610 attempts. At 30/min these imply ideal 54.3 or 120.3 minutes respectively, excluding latency/pauses. No dispatch schedule approved. Larger chart history (e.g. 250 bars) would be 200,000 observations and conditionally 800 candle calls only if count entitlement and compatible history are verified; not authorized scope. No date-range/pagination invented; if recent window cannot reach gaps, mark unavailable and escalate, not repeated identical calls or unauthorized vendor. Short history does not shrink frozen expected denominator.

## 37. Corrections, shared quota and protected reserve

Normal overlap count TBD after finality/contract verification. H=20/day models separate retrieval, not guaranteed correction coverage. A stress incident affecting all 800 instruments adds 800 retrieval attempts if one call each suffices; on a baseline day with no bootstrap this is 1,770 attempts; period increases by 800. Older gaps may be unrecoverable through documented recent-count API. A corrected candle may affect its own and next 20 eligible sessions as applicable; up to 21 x 3 local rule evaluations per instrument, including prior nonmatches, not 63 upstream requests. Preserve independent holds, immutable evidence, generation fencing, authoritative reconciliation and publication controls. Do not infer absence of corrections from one sample.

Proposed 10% reserve: daily 3,000, period 30,000; ordinary envelope 27,000/day and 270,000/period before shared consumers. Illustrative shared external use 5,000 peak daily and 50,000/period (not observed); leaves Seeknail ordinary planning envelope 22,000/day and 220,000/period. Baseline first period 24,160 attempts (970*22+180+2640); with 50,000 external units = 74,160 total ordinary units; 195,840 ordinary headroom, reserve untouched. Peak cohort day 1,630+5,000=6,630; ordinary headroom 20,370. If shared consumption cannot be bounded, require exclusive controlled access or fail closed; keys do not create independent quota. Rate shared too: 30/min local candidate only if other consumers and actual window semantics allow. 60/min nominal is not measured throughput. No clock-only reset.

Atomic admission per QTA: U_w + R_w + k_w <= C_w - S_w in every applicable window, where U includes charged/potentially charged dispatches (including external bound), R outstanding undispatched reservations, k worst-case charge, C lesser verified/approved cap, S protected reserve. Move reservation into potential consumption at dispatch without double counting; timeout remains charged conservatively until authoritative reconciliation. No optimistic refunds, stale-header overwrite, or automatic reserve borrowing. Q0 critical integrity/recovery uses explicitly approved reserve allocation; Q1 current core, Q2 bootstrap/repair with anti-starvation, Q3 required context, Q4 disabled. Candidate warning/protective thresholds 70/85% of applicable approved windows remain candidates; hard admission wins. Pause optional work first, pace bootstrap, escalate B0 shortfall without silent scope reduction. Rate, concurrency, cash, rights, deadline and circuit gates independent. Restore/restart reconcile before reopening.

## 38. Growth and sensitivity scenarios

All scenarios use 22 sessions, 180 non-session attempts, one unit/attempt, no B1. Growth assumptions: N=400/800/1200, P=50/100/150, M=5/10/15, H=10/20/30, R=20/40/60, c=b=f=1. Bootstrap = 3N + 10% ordinary contingency. These are hypothetical cohorts, not verified IDX counts. Recurring includes non-session work; first period adds bootstrap.

| N | Session attempts | Recurring period | Bootstrap | First period | First period / nominal cap |
|---:|---:|---:|---:|---:|---:|
| 400 | 485 | 10850 | 1320 | 12170 | 4.06% |
| 800 | 970 | 21520 | 2640 | 24160 | 8.05% |
| 1200 | 1455 | 32190 | 3960 | 36150 | 12.05% |

Baseline first period weight sensitivity (uniform hypothetical weight, external use separately 50,000 units): weight 1/2/5/10 => Seeknail 24,160/48,320/120,800/241,600 units; combined 74,160/98,320/170,800/291,600. Weight 10 fails ordinary period envelope 270,000 even though below nominal cap; cohort peak 16,300+5,000=21,300 fits ordinary daily envelope. Weight 5 fits both under assumptions. These are not charging estimates or upper bounds. Quote sensitivity P=100: b=1, f=5 => 500 quote attempts/session, total 1,370/session, first period 32,960; b=20, f=1 => 5 quote attempts/session, total 875/session, first period 22,070, only if batch entitlement/weight/partial handling verified. No batching assumed in baseline. Non-session work, correction storms, retry weights, rate windows and actual other usage can change result. At 30/min baseline 970 attempts require ideal 32.3 minutes, growth 1,455 requires 48.5 minutes; no exchange-close SLA or measured throughput. NFR separate 1.5x approved peak and 60-minute soak remain NOT_RUN.

User growth 100/1,000/10,000 monthly meaningful researchers does not by itself change upstream model if authorized shared collection and fixed scope/cadence hold. Provider-only fixed allocation per meaningful researcher Rp1,490/Rp149/Rp14.90 respectively; not actual CST metric, total cost, registration count or revenue forecast. User growth increases local HTTP, DB, cache, bandwidth and potentially licensing fees. No paid features or B1 activation assumed.

## 39. Cash feasibility and decision handoff

Rp149,000/300,000 = Rp0.4966667 nominal allocated equivalent per quota unit, not marginal billing. Baseline recurring 21,520 units equivalent Rp10,688.27; first period 24,160 equivalent Rp11,999.47; bootstrap 2,640 equivalent Rp1,311.20. Fixed assumed subscription remains Rp149,000, not fixed plus equivalents. Four probe units already used; no new expenditure authorized. If modeling the current period rather than a fresh period, include actual settled consumption (including probe) once and remaining sessions, not a full fresh period plus overlapping actuals. No current dashboard refresh performed.

Total cash = provider fixed + authorized variable charges + exchange/user/license fees + taxes/FX + compute + storage + backups + monitoring + email + bandwidth/other costs + contingency, avoiding double counting. All non-provider amounts and actual invoice/tax terms unknown, not zero; total beta budget and owner cash ceiling not established. No overage, upgrade, purchase, paid conversion or hypothetical revenue used. Free public beta remains product intent, not release authorization.

M01.4 result: CONDITIONAL MODEL FIT / documentation review ready, not verified operational feasibility. Under baseline and growth scenarios nominal quotas appear sufficient; rate/deadline, rights, history, actual charging and total cash remain blockers. PV-09/11 remain OPEN. Before production configuration or M01 acceptance obtain verified weights (including failure/timeout/batch), period/reset/rate/concurrency and shared consumption bounds, actual billing and approved cash envelope, authorized universe/history/finality and quote scope/cadence, reserve/class allocations and correction strategy, written rights and applicable legal review. M01.5 may evaluate evidence and decide HOLD or targeted verification with separate authorization; no automatic M02 or M06/M07. No further live testing necessary merely to review arithmetic; any targeted calls require separate approval within held budget. Do not silently close M01.3 or any residual.

## 40. Revision validation and disposition

Exact approved v0.6.0 body preserved; front matter version and previous digest updated. Arithmetic checked programmatically against scenario inputs; structural validation only. No raw market data copied into new sections. All DL-01–26 UNKNOWN, DP-008 HOLD, PV-01–14 OPEN, H-J3-01–04 unresolved, J0-P01–18, ADR-001–010, A01–04, R01–14, all residual M00 and LR obligations, QTA/ING/JOB controls, B1 disabled, implementation and release gates preserved. M00 conditionally closed; M01.1/2 accepted; M01.3 initial probe accepted, remaining verification paused 4/50; M01.4 draft pending owner approval; M01.5 pending; M01 HOLD; M02 separately gated. No live API requests, provider contact, purchases, implementation, runtime tests, legal clearance or release. Scenario sizes, reserves, rates, cadence, retry allowances and external usage are author proposals for modeling only.

## 41. M01.5 — controlling final feasibility recommendation

Owner accepted v0.7.0 by exact SHA-256 35f37bcf3c3b1cc7e7809693355d270c1a17b6beaaa97650d7f06d9e41f2fff8 and authorized documentation-only M01.5. M01.4 is accepted as a conditional model, not production configuration. Reviewed exact prior artifact and PRODUCT_ROADMAP v0.3.0 §§4–6,20–21 and M00_FINAL_DOCUMENTATION_AUDIT v0.2.0 residual disposition. This section controls current status over historical statements. Recommend retaining Equticks PRO as primary candidate: CONDITIONAL TECHNICAL FEASIBILITY / CONDITIONAL MODEL FIT; M01 exit HOLD. M01.5 decision draft awaits owner acceptance; accepting this HOLD decision does not accept M01 exit. No scope change, provider replacement, upgrade, execution or release authorized.

Four owner-executed BBCA calls support sample identity, metadata, OHLCV count and quote timestamp only. All residuals in §32 remain open. The 800-instrument first-period model is 24,160 attempts, 8.05% nominal period quota at assumed unit weight; 970/session recurring, 21,520/period recurring. Rp149,000 is assumed fixed subscription, not total cost or verified invoice. At hypothetical weight 10 with 50,000 external units, ordinary period envelope fails. Neither model nor sample establishes operational capacity or rights. No new evidence since v0.7.0.

## 42. DP exit assessment and evidence required

| Dependency | Current disposition | Minimum next evidence for exit |
|---|---|---|
| DP-001 | HOLD; sample identity only | Authorized eligible universe, stable identity/lifecycle and coverage reconciliation |
| DP-002 | HOLD; daily fields observed | Authoritative IDX calendar, completed-session/finality, timestamp, currency, OHLCV units and precision contract |
| DP-003 | HOLD; count 21 observed | Compatible completed eligible history across approved scope, limits and gaps; no skipped sessions |
| DP-004 | HOLD; sample consistency only | Chart/quote basis, adjustment, reference session and freshness semantics |
| DP-005 | HOLD | Basic Pulse approved subset, denominator, comparison period, sorting, missing-data and coverage semantics |
| DP-006 | HOLD | Correction detection, retrieval reach, revision semantics and bounded recovery strategy |
| DP-007 | HOLD; conditional model fit | Verified charging, failures, rate/reset/concurrency, shared bounds, approved reserves, deadlines and actual cost/cash ceiling |
| DP-008 | HOLD | Written applicable rights and upstream authority, retention, storage/cache, derivation/display/sharing and legal path reviewed |
| DP-009 | HOLD | Provider error/recovery contract and feasible controls; runtime acceptance tests remain later M02/M05 obligations, NOT_RUN |

All PV-01–14 remain OPEN, including PV-08/13 deferred B1 and PV-14 future screen; deferred optional items do not independently block B0 exit if disabled and applicable gates remain. No DP row promoted to PASS. DL-01–26 remain UNKNOWN; narrow owner attestation for four internal calls is not a general grant. Applicable B0 rights must be documented before affected implementation; external and paid rights remain independently gated. No requirement to activate B1 or future features to exit B0. If core capability cannot be established, HOLD or explicit owner-approved scope decision; never silent reduction.

## 43. Residual resolution sequence (proposed, not execution authority)

First obtain existing provider contract/owner-supplied authoritative answers on universe, completed bars, adjustment/volume, historical retrieval/corrections, quote semantics, error/charging/limits and account billing; obtain written rights for intended data flows and applicable legal review path. No correspondence sent. Review evidence once against §§32,42; do not repeat historical audits. Identify only remaining material gaps and decide whether targeted observations are necessary. If needed, propose a separate exact manifest within remaining 46 attempts (32 planned + 14 contingency, all held); preserve original constraints and obtain explicit execution approval. No deliberate exhaustion, unauthorized negative tests, automatic retry, upgrade or raw persistence. No obligation to spend remaining budget. Prefer evidence over repeated successful calls. If rights or feasibility cannot be resolved, retain HOLD and request owner decision; no automatic alternate vendor. Raw responses previously pasted are not reproduced or claimed deleted. No new live requests in this revision.

## 44. M02 entry and later release gates

M02 entry requires M00 accepted under its explicit conditional closure and residual restrictions, M01 exit explicitly accepted after applicable DP/PV/rights/cost evidence and legal path review, and separate explicit owner implementation authorization defining scope. Current M01 HOLD blocks M02. Synthetic internal experiments are not authorized here; any such exception requires separate explicit scope and cannot substitute for M01 or production rights. Resolve H-J3-01–04 before affected work as required; no invented historical mappings. M02 exit requires validated authorized ingestion, completed bars, freshness, retry/idempotency, correction/recovery and operational controls per roadmap; M03 independent deterministic fixtures and exact NUM-BASIC-v1 remain separate. Preserve frozen denominators, five outcome buckets, immutable evidence, active slots, atomic durable handoff, generation fencing and authoritative reconciliation. No local indicator fallback, AI or B1 activation. R07 separate 1.5x approved peak and 60-minute approved-peak soak remain NOT_RUN. M06 invited and M07 public beta require independent applicable written rights, Indonesian capital-market legal review of actual functionality/language/marketing/free and paid models, security/privacy, accessibility, recovery, capacity and explicit release approval. M09/M10 separately gated; no billing or paid conversion. No buy/sell/hold recommendations.

## 45. Revision validation and owner decision

Additive revision preserves prior body verbatim; front matter version and previous digest updated. M00 conditionally closed; M01.1/2 accepted at documentation level; M01.3 initial probe accepted, remaining verification paused at 4/50; M01.4 accepted conditional model; M01.5 decision candidate awaiting owner approval; M01 HOLD; M02 blocked. Preserve H-J3-01–04, J0-P01–18, ADR-001–010, A01–04, R01–14, CP/IA/DS/PS/WF, all M00 residual RR/CV/SCV/OBS obligations, PV-01–14, DL-01–26, LR-01–06 and QTA/ING/JOB controls. No new requirement IDs. Structural validation only; no independent live reproduction, legal clearance, implementation, runtime tests, purchases, provider contact or release. Proposed sequencing and conditional candidate recommendation are author judgments for owner review. Next: accept or revise this HOLD decision; then resolve targeted provider/rights evidence under separate applicable authorization, not M02 implementation.

## 46. Controlling owner-approved simplification and conditional closure

Owner accepted v0.8.0 SHA-256 67ff398b582aad28a2d6335280f83e68730274d5dbc575eab545c563401593ad and explicitly approved simplifying M01, using available Equticks capabilities as baseline, conditional M01 closure and proposed limited internal M02 readiness. This section and §§47–50 supersede the M01 HOLD and universal pre-M02 verification sequencing in §§1,39–45 and the corresponding M01-to-M02 entry gate in PRODUCT_ROADMAP v0.3.0 only for the limited synthetic scope below. Historical text remains evidence, not current authority. Roadmap source is not edited here; record this explicit exception when next revising roadmap/decision log/index. No other gate is waived. M01 CONDITIONALLY CLOSED by owner decision; M01.5 prior HOLD recommendation accepted historically then superseded as stated. Equticks PRO accepted as planning provider, not production certification. No provider questionnaire or repeated audit required as a blanket entry condition. Adapt to documented/observed capability; unknowns fail closed, not guessed. No live calls, implementation, purchases, release or provider contact authorized by this revision.

Baseline: owner-confirmed 30,000 daily, 300,000 per subscription period, 60 requests/minute shared account limits, Rp149,000 assumed monthly subscription. Four successful owner-executed BBCA calls, one observed quota unit each; no universal charging inference. M01.3 paused at 4/50, 32 remaining planned and 14 reserve held, no automatic execution. M01.4 conditional model accepted; no production schedule, reserve or cost ceiling approved. Existing source contracts and sample shapes guide synthetic fixtures, not guarantees. All DP-001–009 remain HOLD for affected actual-data capability; PV-01–14 OPEN; DL-01–26 UNKNOWN. No new requirement IDs.

## 47. Residual verification moved to dependency-specific gates

| Existing obligation | Relevant stage and mandatory gate |
|---|---|
| PV-01 / DP-007,009 | M02 before any separately authorized actual API dispatch: auth, entitlement, secure key and permitted scope; no unauthenticated workaround |
| PV-02 / DP-001 | M02 before accepting actual instrument universe: stable identity, lifecycle, eligibility, coverage reconciliation |
| PV-03 / DP-002 | M02 before accepting actual normalized data: schema, units, precision, nullability, timestamp and currency |
| PV-04 / DP-003 | M02 before actual history accepted; M03 before actual event evaluation: 21 compatible completed eligible bars, continuity, limits and retrieval reach |
| PV-05 / DP-002,004 | M02 before actual completed-session ingestion or freshness claims: authoritative calendar, finality, delay and timestamp semantics |
| PV-06 / DP-002,003,004 | M02 before actual bars accepted and M03 before actual event evaluation: adjustment, session, gaps, suspension and corporate-action basis |
| PV-07 / DP-004,005 | Before actual quotes/charts/Basic Pulse activation: reference session, currency, freshness, batch/partial behavior if batching used, approved subset, comparison, sorting and denominator semantics |
| PV-09 / DP-007,009 | Before actual dispatch: applicable charging including failure/timeout, shared quota bounds, rate/reset/concurrency and safe admission; M02/M05 before operational acceptance: recovery/error tests and reconciliation |
| PV-10 / DP-006 | M02 before actual historical correction processing; M03 before actual affected event reevaluation: revision detection, retrieval reach, immutable evidence and bounded recovery |
| PV-11 / DP-007 | Before actual workload authorization: verified applicable capacity, protected reserve, shared consumption, deadlines, cash ceiling; before release actual billing and total cost envelope |
| PV-12 / DP-008 / DL-01–26 / LR-01–06 | Before each affected actual-data activity: applicable rights and legal requirements; before external or paid release independent applicable written rights and legal clearance |
| PV-08,13 / PV-14 | B1 and future screen remain disabled; verify before separately authorized activation, not a B0 synthetic entry condition |

Evidence may come from existing documentation, owner-provided evidence or separately authorized targeted verification; no mandatory provider interview or spending remaining test budget. Unavailable instruments/history are unavailable, not nonmatches; unknown finality blocks actual event evaluation. No silent denominator shrink, gap compression, fallback provider, local financial indicator substitution, B1 or AI activation. If capability is insufficient, hold affected operation or obtain explicit scope change. Runtime tests remain NOT_RUN. M02 exit and M03/M05 acceptance criteria unchanged for their applicable scope; synthetic results cannot satisfy actual-data criteria.

## 48. Proposed M02 internal development readiness (not authorization)

After owner approval of this revision and separate explicit implementation authorization, a narrowly scoped M02 internal synthetic-only foundation may be undertaken: local schema/migrations, repository and provider adapter interfaces, mock HTTP transport with no network, original synthetic fixtures, normalization/validation, quota admission and job/recovery design/tests within approved M02 scope. No real provider payloads copied into fixtures, no API keys required, no actual provider requests, no production database, no external users or release. Do not implement M03 event engine or later milestones under this exception. Existing accepted architecture, database, ingestion, background jobs, testing, security and observability specifications remain binding. Resolve H-J3-01–04 before affected work; if a mapping is unknown, hold that work, do not invent it. Scope-specific rights for any actual data, applicable legal checks and separate execution approval remain prerequisites before crossing synthetic boundary. No deployment/provisioning or purchases implied. M02 readiness is PROPOSED / SYNTHETIC ONLY; implementation remains NOT AUTHORIZED. M02 exit is not granted.

## 49. Unchanged governance and release boundaries

Preserve J0-P01–18, ADR-001–010, A01–04, R01–14, CP/IA/DS/PS/WF, RR/CV/SCV/OBS, QTA/ING/JOB, H-J3-01–04 and all existing residual obligations. Preserve exact NUM-BASIC-v1, current plus prior 20 eligible compatible completed daily bars, frozen manifests, five outcome buckets, separate B0/B1, immutable evidence, active slots, atomic durable handoff, generation fencing and authoritative reconciliation. R07 separate 1.5x approved peak and 60-minute approved-peak soak NOT_RUN. DL-01–26 remain UNKNOWN; narrow internal test attestation does not grant storage, cache, backup, derivation, display, redistribution or commercial rights. M06/M07 and M09/M10 remain independently gated by applicable written rights including upstream authority, Indonesian capital-market legal review, security/privacy/accessibility, recovery, capacity and explicit release authorization. No buy/sell/hold recommendations. No change to other accepted artifacts or milestone exits.

## 50. Revision disposition

Draft v0.9.0 for owner review; owner-approved conditional closure is recorded, not a claim of full M01 acceptance. Exact prior body retained, front matter version and predecessor hash updated. Structural validation only. No new provider evidence, live requests, implementation, runtime tests, legal clearance or release. Proposed synthetic work boundaries and residual stage allocation are author recommendations for owner review; no execution authority. Next: approve artifact and separately define/authorize limited M02 scope, or revise. No further historical audit required merely to enter the approved synthetic scope.
