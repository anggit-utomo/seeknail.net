---
project: Seeknail
document: NON_FUNCTIONAL_REQUIREMENTS
version: 0.2.0
status: draft
last_updated: 2026-12-12
depends_on:
  - ADR-001.md@1.0.0
  - PRODUCT_SCOPE.md@0.2.0
  - PRODUCT_GLOSSARY.md@0.2.0
  - BUSINESS_MODEL.md@0.2.0
  - FEATURE_MATRIX.md@0.2.0
  - USER_JOURNEYS.md@0.2.0
  - USER_PERSONAS.md@0.2.0
  - FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - PRD.md@0.2.0
  - SUCCESS_METRICS.md@0.2.0
  - PRODUCT_ROADMAP.md@0.2.0
  - PRODUCT_PRINCIPLES.md@0.2.0
  - BRAND_GUIDELINES.md@0.2.0
  - PUBLIC_BETA_STRATEGY.md@0.2.0
---
# Seeknail — Non-Functional Requirements

**Find patterns, not predictions.** | seeknail.net

## 1. Authority and scope

ADR-001 and fourteen reconciled artifacts are approved in conversation; original metadata remains unchanged. This draft completes Wave C subject to owner approval. M00 and M01 acceptance and explicit owner authorization precede production implementation. It elaborates quality attributes for B0: supported IDX equities, completed daily candles, three core technical events (EVT-001–003), free beta, no billing or AI. It neither authorizes coding nor release. Requirements apply to user-facing, internal and background surfaces. B1 is disabled by default; each optional provider capability requires verified contracts, rights, capacity and explicit activation approval. Future tiers and AI require separate risk, privacy, rights and capacity reviews. No AI transfer or inference during beta. Essential evidence, privacy, security and correctness must not vary by subscription.

M01 establishes provider feasibility; M02–M03 establish data and event correctness; M04–M05 establish end-to-end quality and internal alpha readiness. M06 and M07 require external-use gates. No fixed dates. Prefer simple, measurable controls over infrastructure complexity.

## 2. Requirement classes and measurement

- HARD: mandatory invariant; no error budget permits prohibited advice, unauthorized access or publication of known invalid evidence.
- CONTROL: mandatory capability with documented tests and operating procedure.
- TARGET: measurable service objective; numerical values below are proposed engineering starting points, not approved commitments, observed performance or public SLAs. Approve or revise after M01 feasibility and representative M05 tests, before external access. An unresolved target is not a passed gate.

Each measurement records definition, environment, version, time window, sample count, exclusions, denominator, owner and result. Report missing telemetry as unknown. Separate upstream delay from Seeknail processing delay, but include user-visible dependency failures in end-to-end reporting. Use UTC timestamps and Asia/Jakarta reporting periods. Never improve metrics by excluding genuine failures. Synthetic tests must be labeled and isolated from product analytics.

## 3. Security and access control

| ID / class | Requirement | Verification |
|---|---|---|
| NFR-001 HARD | Default deny; authenticate protected requests and authorize ownership and privileges at trusted service boundary. Operators have no blanket private-record access. | Cross-account, anonymous, expired-session and privilege escalation tests; no unauthorized disclosure or mutation. |
| NFR-002 CONTROL | Encrypt external transport; protect credentials and sensitive stored data, including backups. Keep provider keys server-side; separate environments; support rotation and revocation. | Transport/configuration review, secret scanning, rotation drill; no secrets in client assets, logs or errors. |
| NFR-003 CONTROL | Use reviewed authentication and recovery controls, abuse throttling, session expiry/revocation and stronger authentication for privileged operators. | Account enumeration, brute-force, session fixation/revocation and recovery tests; exact mechanism in SECURITY.md. |
| NFR-004 CONTROL | Validate untrusted inputs, enforce bounded requests, protect against injection and browser-origin attacks where applicable; review dependencies and patch vulnerabilities. | Automated and manual security tests; resolve exploitable critical/high findings before external release; document other risks. |
| NFR-005 CONTROL | Audit privileged actions, corrections, suspensions and access to sensitive operational records; restrict and protect audit integrity. | Attempt unauthorized audit access and alteration; verify actor, action, target, timestamp, result and correlation ID. |

Trace: FR-016–018,026–028; BR-07,10,12; JT-001,005,009. Security testing must use authorized environments and synthetic accounts. Exact role design, threat model, cryptographic choices and patch deadlines follow SECURITY.md.

## 4. Data integrity and event correctness

| ID / class | Requirement | Verification |
|---|---|---|
| NFR-006 HARD | Confirm only validated completed daily observations with verified identity, units, calendar, adjustment basis, finality and approved rule version. B0 requires 21 compatible eligible daily bars including the current bar, without skipped gaps or synthetic fills. Missing/invalid inputs produce unavailable, never a fabricated negative or zero. | Independent fixtures for all three B0 events, missing sessions, incomplete bars, invalid values and threshold boundaries. |
| NFR-007 HARD | Same canonical inputs and rule version yield equivalent evaluation and evidence under approved precision policy. | Repeat reference evaluations; compare permitted basic arithmetic and outcomes to independent reference fixtures; for enabled B1 compare verified provider snapshots, not locally recomputed indicators. |
| NFR-008 HARD | Repeated ingestion/evaluation and concurrent retries cannot create duplicate active events or unintended user mutations. | Replay, concurrency and interrupted-write tests; verify one logical active event and consistent committed state. |
| NFR-009 HARD | Corrections propagate to all dependent views and affected dependency windows (corrected session and next 20 eligible sessions for B0, as applicable; adjacent crossing evaluations and additional provider revisions for enabled B1); retracted events excluded from active feed. Block affected publication if consistency cannot be assured. | Correction and partial-failure fixtures; verify evidence revision, direct links and audit history; stale concurrent results cannot overwrite newer evidence. |
| NFR-010 CONTROL | Measure coverage against a frozen versioned expected instrument/session/enabled-rule manifest, freshness and unavailable reasons; disclose source, observation time, known/unknown delay and gaps. | Calendar, partial coverage, stale, unknown-delay and outage fixtures; compare DAT/EVT metric denominators; disabled optional rules excluded, missing/pending/failed expected evaluations retained. |

Trace: FR-001–013,022–025; BR-01–05,08–10,13–15; JT-002–004,008–009,010–015. All mandatory reference fixtures must pass. Sampled detection precision/recall are rule correctness measures, not investment outcomes. Production correctness is not guaranteed by fixture success. Strict thresholds and current-bar exclusion are approved; exact numerical precision and provider adjustment semantics remain for Wave D. No local financial indicator formulas, recursive warm-up, proprietary scores or hidden library/SQL/chart/AI fallback. Derived evidence identifies operands, units, window and source revisions. Provider indicator contracts must establish methodology, parameters, units, timeframe, session, finality, revisions and rights. Comparable previous/current snapshots are required for crossings.

## 5. Performance and capacity

| ID / class | Requirement | Verification |
|---|---|---|
| NFR-011 TARGET | Measure successful core API latency by route (p50/p95/p99); candidate p95 <= 500 ms for bounded stored-data reads under approved representative load. | Radar, event detail, instrument history and watchlist read tests; report errors, timeouts, payload size and cache state separately. |
| NFR-012 TARGET | Candidate p75 LCP <= 2.5 s on representative mobile browser/network for core research pages; also measure successful evidence/chart rendering and interaction latency. | Repeat lab tests before beta; field measurement only with approved privacy controls and adequate samples. LCP alone does not establish research readiness. |
| NFR-013 CONTROL | Bound pagination, history windows, request sizes, query complexity and concurrent work. Do not silently truncate or hide required evidence. | Boundary and overload tests; invalid or excessive requests rejected safely with useful feedback. |
| NFR-014 CONTROL | Establish approved beta capacity envelope: instruments, sessions, enabled rule count, compatible history depth, provider endpoint mix, users, concurrency, request mix, storage, quota and cash budget. | Representative load and soak tests; demonstrate stable queues and resources at envelope; document bottlenecks. |
| NFR-015 TARGET | Candidate load headroom: test 1.5 times approved peak user request rate using synthetic data without exceeding provider quota; candidate sustained test 60 minutes at approved peak. | Record throughput, latency, errors, resource use and backlog; verify graceful degradation and recovery. |

Trace: FR-001–015,022–024,028; OPS-M03 and CST metrics. Proposed numbers are planning hypotheses. No assumed concurrent user count, server size, provider batch size or request quota. Test cold/warm reads, representative history lengths and concurrent ingestion and correction processing; test optional endpoints disabled and failing independently; distinguish browser, network, application and provider time. Do not call the live provider in stress tests without explicit authorization and quota budget.

## 6. Reliability and freshness

| ID / class | Requirement | Verification |
|---|---|---|
| NFR-016 TARGET | Candidate monthly core service availability >= 99.5% during beta, measured over calendar time, including user-visible maintenance and dependency failures. | Synthetic core journey probes and actual failures; report unknown intervals separately, no healthy assumption. |
| NFR-017 CONTROL | Use bounded retries with backoff, jitter, timeout and quota awareness; honor verified Retry-After behavior; isolate permanent failures. | Simulate 429, timeout, malformed payload, 5xx and worker crash; no retry storm or duplicate effects. |
| NFR-018 TARGET | Candidate p95 processing lag <= 15 minutes from availability of all required validated inputs to completed evaluation/publication for eligible instrument-session-rule units. | Measure full queue and processing time, committed evaluation (EVT-M08) and publication lag separately; report overdue, pending, failed and unavailable units; do not start clock at exchange close unless provider availability is verified. |
| NFR-019 CONTROL | Define market-aware freshness deadline from verified session calendar, completion and provider delay. Show last valid timestamp; never claim real-time or current when unsupported. | Trading day, holiday, delayed, missing and partial data tests; DAT-002 denominator includes missing expected pairs. |
| NFR-020 CONTROL | Degrade safely under dependency failure or overload: preserve labeled last valid data where authorized, suspend affected output when necessary, protect core operations and pause expansion. Stop optional work first; no silent reduction of approved B0 scope. Basic Pulse and Explorer remain independent of optional breadth, movers and stats. | Outage, quota exhaustion, storage pressure and recovery drills; no false empty state or invalid confirmed event. |

Trace: FR-006,010–013,022–027; JT-006,008–010,012–014. Availability means a valid core journey can complete, not merely an HTTP 200. A legitimate disclosed historical or empty result can be valid; a failure to provide expected current data is tracked separately as freshness failure and as availability failure if the core journey cannot complete. Define probe frequency, route weights and missing-probe handling before beta. Align OPS-M01 scheduled-check denominator with the calendar-time objective using a documented sampling method; missing checks are not successes and monthly attainment cannot be inferred from an incomplete sample. At 99.5%, a 30-day month allows 216 minutes of unavailability as an illustrative service objective, never a safety allowance. No 24/7 support or SLA promised.

## 7. Backup, recovery and continuity

| ID / class | Requirement | Verification |
|---|---|---|
| NFR-021 CONTROL | Back up authorized durable records and necessary configuration; encrypt, restrict access and isolate backup failure domains. Document retention and deletion compatibility. | Verify backup completion, integrity and access; simulate unavailable primary storage. |
| NFR-022 TARGET | Candidate RPO <= 24 hours for authorized durable application state and RTO <= 8 hours for safe core service restoration after a declared recoverable incident. | Timed restore drill with known checkpoints; measure actual lost committed state and time to validated service, not just process startup. |
| NFR-023 HARD | Restored state must satisfy current rights, deletion, access, revision and event correctness policies before publication. Reconcile missing data, manifest versions, source revisions and publication restrictions; prevent resurrection of retracted events or improperly deleted accounts. | Restore older snapshot, apply authorized reconciliation, verify permissions, evidence and correction state; keep service blocked if validation fails. |

Trace: FR-025–028, BR-09,10,12, JT-009. RPO is maximum tolerable committed data loss expressed in time; RTO is time to safe restoration. These are provisional, not guarantees. Recovery may exceed RTO rather than bypass integrity. Provider history may not be recoverable; verify retention/re-fetch rights and availability. Proposed restore drill before limited beta, after material storage changes and periodically thereafter; cadence and ownership approved in operations plan.

## 8. Privacy and telemetry

| ID / class | Requirement | Verification |
|---|---|---|
| NFR-024 HARD | Collect only approved necessary data; no holdings, trade outcomes, raw feedback or secrets in analytics. Separate optional research consent and private feedback. | Inventory fields and inspect payloads/logs; test opt-in/out where applicable. |
| NFR-025 CONTROL | Document purpose, access, retention, deletion and processors for each data category. Support account privacy requests with truthful completion status. | Access/deletion workflow and backup reconciliation tests; legal review of retention and processing. |
| NFR-026 CONTROL | Deduplicate telemetry, exclude internal/bot traffic, count only qualifying successful actions, including valid event-detail exploration within 168 hours for ACT-001, report missing measurements and mature cohorts correctly. | Replay and failed-render fixtures; reproduce NS-001 (weekly meaningful researchers) and ACT-001 from approved test data. |

Trace: FR-016–018,021,028–029; BR-12; JT-001,007. No unapproved third-party tracking. Indonesian privacy obligations and exact retention periods require legal and security review.

## 9. Accessibility and localization

| ID / class | Requirement | Verification |
|---|---|---|
| NFR-027 CONTROL | Target WCAG 2.2 AA for applicable web content; keyboard navigation, visible focus, accessible names, contrast, reflow and reduced motion. | Automated checks plus manual keyboard, screen-reader and zoom tests; resolve blocking defects before release. |
| NFR-028 HARD | Never encode market direction, event status or data availability solely by color. Provide accessible text alternatives for essential chart evidence. | Monochrome and assistive-technology checks; verify signed values, labels, units and equivalent evidence. |
| NFR-029 CONTROL | Beginner-friendly Indonesian explanations with technical layer accessible to all authorized users; consistent dates, verified units, session terminology and error messages; distinguish provider observations, Seeknail-derived measurements, unavailable and valid nonmatch. | Native-language review and approved beginner comprehension tasks; remediate material misunderstanding. |

Trace: FR-004–006,008–013,019–021,030; JT-002,004. Normal text contrast target 4.5:1, large text and applicable nontext contrast 3:1. No conformance claim until verified. Exact comprehension percentage remains deferred per SUCCESS_METRICS.

## 10. Observability and incident response

| ID / class | Requirement | Verification |
|---|---|---|
| NFR-030 CONTROL | Instrument request latency/errors, ingestion, queue age, evaluation outcomes, coverage, freshness, quota, resource use and costs; include endpoint-specific usable response success, compatible history, provider provenance, enabled indicator availability and evaluation outcome breakdown; correlate operations without sensitive payloads. | Inject failures and trace affected scope; missing metrics display unknown. |
| NFR-031 CONTROL | Alert responsible operators on critical security/rights/advice incidents, invalid evidence, stalled ingestion, quota pressure and recovery failure. Document escalation and containment. | Alert delivery and incident tabletop exercise; verify authorized suspension and restoration. |
| NFR-032 CONTROL | Maintain versioned incident records, correction latency, affected scope, manifest and source revisions, communication and prevention actions. | Simulated incident from detection through verified recovery; audit evidence and user-facing notices. |

Trace: FR-024–027,029; JT-008–009. Define alert thresholds, escalation contacts, support hours and response expectations before external access. No assumed round-the-clock staffing. Critical issues trigger containment rather than waiting for a numerical SLO breach.

## 11. Maintainability, deployment and sustainability

| ID / class | Requirement | Verification |
|---|---|---|
| NFR-033 CONTROL | Version requirements, rule definitions, data contracts and changes; maintain traceability to FR/PRD/feature/test IDs. Separate provider adaptation from core evaluation behavior. Version provider contracts and preserve evidence lineage; prohibit hidden financial indicator implementations in dependencies. | Review change and reference tests; no silent modification of approved rules or scope. |
| NFR-034 CONTROL | Reproducible builds and configuration; isolated test/production environments; reviewed deployment and migration with rollback or safe forward recovery. | Clean build, migration and failed deployment drills; protect production credentials and data. |
| NFR-035 CONTROL | Automated regression checks for core rules, authorization, failure states, optional endpoint isolation, correction races, provider provenance and prohibited output; manual checks where automation insufficient. | Versioned test report; mandatory acceptance cases pass, no unresolved blocking defect. No arbitrary coverage percentage. |
| NFR-036 CONTROL | Measure quota, storage, compute and monthly cash spend against approved capacity and budget; bound optional workloads and prevent uncontrolled cost. Use atomic admission across verified quota windows, accounting for reservations and ambiguous attempts conservatively. Unknown caps block normal dispatch; only explicitly authorized bounded probes may proceed. | Simulate quota/budget pressure; verify optional-work suspension, throttling, registration pause, recovery headroom and clear disclosures; no silent B0 scope reduction. |
| NFR-037 HARD | No prohibited advice, advisory provider ratings, independent financial indicators, proprietary scores, predictions, unauthorized data use, beta AI transfer or payment requirement for released beta features; enforce across UI, API, logs exposed to users and communications. | Content and rights review, negative fixtures, external-use legal approval; suspend affected output on violation. |

Trace: FR-001–030, especially FR-019–028; P01–P14, TRU-001/002 and CST metrics. Proposed quota warning at 70% and protective review at 85% of applicable approved quota/budget window; hard stop before exceeding authorized limits, accounting for reserved capacity and in-flight requests. These thresholds are illustrative, require provider semantics and owner approval, and do not override immediate safety containment. No infrastructure or additional vendor selection in this document. Equticks remains intended primary provider subject to M01. Budget is IDR, including provider/licensing, hosting, storage, backups, support and contingency; no approved amount or AI inference cost in beta.

## 12. Target register and release evidence

| Objective | Candidate | Finalization gate |
|---|---|---|
| Core stored-data read p95 | <= 500 ms | M05 representative load |
| Mobile LCP p75 | <= 2.5 s | M05 lab, field validation during beta |
| Core availability | >= 99.5% monthly | M05 measurement design; beta baseline |
| Processing lag p95 | <= 15 min after validated inputs | M02/M03 feasibility, M05 load |
| Recovery point / time | <= 24 h / <= 8 h | M05 restore drill |
| Peak load headroom | 1.5x approved peak | M05 capacity test |
| Soak duration | 60 min at approved peak | M05 capacity test |
| Freshness deadline, capacity, budget | TBD | M01 feasibility and M05 approval |
| Prohibited advice / rights violations | Zero tolerated | All stages; zero detected is not proof |

Each NFR test record includes ID, linked FR/JT, fixture/environment, expected and actual result, sample size, evidence, owner, severity and disposition. Hard invariants cannot be waived by an error budget. For missed candidate targets, investigate and revise with owner approval and rationale before external release; do not silently lower targets. Where monthly/field evidence cannot exist before launch, require approved measurement design, representative internal tests and explicit limited-beta review; do not claim monthly attainment. Release requires approved B0 acceptance, verified provider feasibility and written rights, Indonesian legal review, privacy/security/recovery evidence, approved capacity and budget, public methodology and explicit owner approval. Limited beta is not exempt.

## 13. API-first dependency and measurement controls

The supplied Equticks test report (2026-12-12) records successful quote, candle, search and symbol requests; only two daily bars were returned in the candle example. Movers, breadth, stats and analysis returned 502; an empty screen request returned 400. These are limited reported observations, not a provider SLA or verified production capacity. Remaining-quota headers do not establish caps or reset semantics. M01 must verify authentication, schema, compatible history, calendar, finality, units, adjustment, revision behavior, quota, costs and written rights. No optional endpoint is a B0 release dependency. No live provider load test without explicit authorization.

| Quality concern | Approved metric references | Required measurement behavior |
|---|---|---|
| Core data availability | DAT-001/002/005/006 | Include expected missing pairs; distinguish usable payloads from HTTP success and compatible history from bar count. |
| Provider indicators and provenance | DAT-007/008 | Disabled B1 excluded; enabled missing snapshots remain expected; audit source and parameter metadata. |
| Condition correctness | EVT-M01–04/07 | Frozen manifest; independent reference fixtures; precision/recall measure detection correctness only, not returns. |
| Correction and latency | EVT-M05/06/08 | Record revision and correction visibility; report commit lag separately from publication and upstream delay. |
| Reliability and capacity | OPS-M01–06 | Report failures, missing probes, backlog, verified quota windows and headroom separately. |
| Sustainability | CST-001–004 | Actual IDR spend, approved budget denominator, distinct meaningful researchers and provider-counted requests; unknown is not zero. |

## 14. Cross-cutting acceptance fixtures

These proposed fixtures supplement, not replace, the verification column for NFR-001–037. Use synthetic or authorized data, record actual evidence and severity, and do not treat a fixture definition as a passing test.

| ID | Scenario | Required result | NFR |
|---|---|---|---|
| NFR-T01 | Only two compatible daily bars | No confirmed core event; unavailable and expected coverage retained | 006,010 |
| NFR-T02 | Equality at each strict threshold; zero volume baseline | Equality is nonmatch with valid inputs; zero baseline unavailable | 006,007 |
| NFR-T03 | Stats, breadth and movers fail independently | Core Explorer, Radar and Basic Pulse remain independent; optional failures disclosed | 017,020 |
| NFR-T04 | Missing or incompatible provider crossing snapshots | No crossing inferred; no local fallback | 006,007,035 |
| NFR-T05 | Chart dependency silently calculates EMA | Reject implementation | 033,035,037 |
| NFR-T06 | Historical correction races with older worker | New evidence wins; affected publication blocked until consistent | 008,009 |
| NFR-T07 | Disabled rule and failed expected core evaluation | Disabled excluded; failed core remains expected | 010,030 |
| NFR-T08 | Unknown quota or ambiguous timeout | Normal dispatch blocked when limits unknown; conservative accounting, no assumed refund | 017,036 |
| NFR-T09 | Quota pressure with optional work queued | Protect recovery headroom, stop optional work first, disclose affected coverage | 020,036 |
| NFR-T10 | Restore older backup containing retracted event or deleted account | Reconcile before publication; no resurrection | 021–023 |
| NFR-T11 | Missing probe or telemetry interval | Unknown disclosed; not counted as success | 016,026,030 |
| NFR-T12 | Cross-account watchlist and operator privilege abuse | Deny and protect audit evidence | 001,005 |
| NFR-T13 | Free user accesses event evidence with color disabled | Complete accessible evidence, no payment barrier | 027–029,037 |
| NFR-T14 | Provider advisory rating or attempted beta AI transfer | Block output or transfer; investigate and contain | 031,035,037 |
| NFR-T15 | M01 unresolved or capacity/budget unapproved | No production implementation authorization with unresolved M01; no external access without approved gates | 014,036,037 |

## 15. Open decisions and next stage

Retained: all 37 original NFR identifiers, HARD/CONTROL/TARGET classes, candidate service objectives, load and recovery tests, quota warning thresholds and release evidence format. Proposed amendments: API-first verification controls, manifest accounting, optional dependency isolation, correction concurrency, metric traceability and 15 cross-cutting fixtures. All revised requirements require owner review. Numerical targets are not measured or contractual. Unresolved: provider response schemas, historical coverage, completed-bar semantics, quotas, delay, rights and costs; legal classification; numerical precision and provider indicator contracts; guest access, authentication, infrastructure, retention, staffing, budget and capacity. No live API testing, load testing, security audit, accessibility audit, recovery drill or legal verification has occurred. Prior artifacts unchanged. Approval completes Wave C only; no coding or release authorization. Next proposed artifact: DATA_PROVIDER.md, first in Wave D1 — Market Data Foundation, to establish provider capability, validation plan, data rights and dependencies.

## 16. Revision record

Version 0.2.0 preserves NFR-001–037 and all original numerical candidate targets without promoting them to commitments. Original v0.1.0 is unchanged. Reconciles ADR-001 and approved product/business/requirements foundation; replaces five-event and recursive local calculation assumptions with three B0 conditions and conditional provider observations. Fourteen of 25 artifacts reconciled before this approval; fifteen after approval. Wave D1 and D2 remain pending; artifact 026 remains paused. M00 and M01 are not accepted by this document. No tests, live API requests, legal or licensing verification performed.
