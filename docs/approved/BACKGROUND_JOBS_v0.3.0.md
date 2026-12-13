---
project: Seeknail
document: BACKGROUND_JOBS
artifact: 032
version: 0.3.0
status: draft
last_updated: 2026-12-13
dependencies:
  ADR-001: 1.0.0
  ADR-001_RECONCILIATION_AUDIT: 0.1.0
  SYSTEM_ARCHITECTURE: 0.3.0
  TECH_STACK: 0.2.0
  DEPLOYMENT: 0.3.0
  SECURITY: 0.3.0
  DEVELOPMENT_GUIDELINES: 0.2.0
  TESTING_STRATEGY: 0.2.0
  COMPLIANCE_POLICY: 0.1.0
  DATABASE_DESIGN: 0.2.0
  API_DESIGN: 0.3.0
  DATA_INGESTION: 0.2.0
  API_QUOTA_STRATEGY: 0.2.0
  DATA_QUALITY: 0.2.0
  DATA_DICTIONARY: 0.2.0
  EVENT_ENGINE_SPEC: 0.3.0
  EVENT_CATALOG: 0.3.0
  INDICATOR_SPEC: 0.2.0
  EVENT_LIFECYCLE: 0.1.0
  NON_FUNCTIONAL_REQUIREMENTS: 0.2.0
  PRODUCT_ROADMAP: 0.2.0
  J0_OWNER_POLICY_DECISIONS: 0.1.0
  SUCCESS_METRICS: 0.3.0
  ADR-004: 0.1.0
  ADR-005: 0.1.0
  OBSERVABILITY: 0.1.0
---
# Seeknail — Background Jobs

**Find patterns, not predictions.** | seeknail.net

**Revision authority:** §§19–24 control conflicting historical wording in §§1–18. Original registry and fixture rows are retained verbatim. Draft for owner acceptance; no implementation authorization.

## 1. Purpose and authority

Artifact 032 specifies the execution and recovery contracts for scheduled and asynchronous work in the approved Marko modular monolith. Artifact 031 is approved by the owner. This document is a design proposal, not executable configuration, a package compatibility certification or authorization to implement. M00 remains in progress; M01 remains open. Production implementation requires both accepted and explicit owner authorization. Bounded feasibility probes require separate authorization; external release has independent gates.

Preserve all ING-J01–11 categories, QTA controls, DD-21/22 manifest and work semantics, lifecycle selection and holds, NUM-BASIC-v1 and audit A01–A04. No local financial indicator calculation, scoring, recursive warm-up, product AI, billing, market email alerts or historical study workload. B1 remains disabled by default. Account transactional email is a distinct owner-requested refinement subject to targeted reconciliation.

## 2. Execution architecture

Use `marko/queue`, `marko/queue-database`, `marko/scheduler`, `marko/clock` and the PostgreSQL driver from the coherent release selected under TECH_STACK. Marko provides the candidate transport and scheduler integration; Seeknail owns business idempotency, policy admission, durable work, claims and publication integrity. No assumed package method, command syntax, locking behavior or retry guarantee. Verify CV05/06/10/14 and related controls before finalizing implementation.

```mermaid
flowchart TD
 S[Scheduler] --> D[(PostgreSQL work intents and claims)]
 W[Web mutations] --> D
 D --> O[Recoverable outbox relay]
 O --> Q[Marko database queue]
 Q --> J[Bounded workers]
 J --> D
 J --> G[Provider gateway and quota admission]
 G --> E[Equticks if authorized]
 J --> M[Approved SMTP processor]
 J -. optional invalidation .-> C[Redis cache]
```

The same immutable application image supplies web, scheduler and worker roles. Separate process supervision, connection budgets and resource limits. PostgreSQL is durable authority; Redis is optional and never owns the only copy of work, quota, leases or publication state. Queue rows are transport-owned; domain state survives transport loss. Prefer same-transaction enqueue only if demonstrated; otherwise transactional outbox and reconciler. No mandatory Redis queue, broker or separate service.

### 2.1 Runtime reconciliation (RR-R06)

Caddy is separate public ingress; RoadRunner serves HTTP through persistent PHP CLI processes. Queue consumers and scheduler run as independently supervised Marko PHP CLI processes, not RoadRunner HTTP workers or RoadRunner Jobs. Prefer the same immutable application image with pinned PHP CLI, extensions, Composer locks and RoadRunner binary; separate pinned Caddy image. Verify actual tagged Marko CLI entry points, platform requirements, numeric semantics, signals and exit behavior in each role. Separate web/CLI images require owner review, equivalent PHP semantics, common reviewed source and dependency locks, and a tested release manifest. No invented commands or automatic runtime fallback. No change to transport, job registry or scheduling semantics.

## 3. Proposed execution lanes

| Lane | Work | Isolation policy |
|---|---|---|
| recovery | Reconciliation, correction containment, restore, rights holds | Protected worker and DB capacity; cannot be starved by collection |
| collection | Shared universe, calendar, daily, bootstrap, repair, quotes and conditional provider context | Bounded upstream concurrency; Q0–Q4 admission independent of queue priority |
| evaluation | Manifest-linked exact condition evaluation | Pure evaluator; no network, no local indicator formulas |
| publication | Revision-fenced selection, evidence checks, read projection invalidation | Current rights and holds checked before visibility |
| account_mail | Verification, welcome, reset and authorized resend | Separate SMTP limits; no market alerts |
| maintenance | Authorized privacy, retention, configuration and housekeeping | Bounded batches; urgent containment escalates to recovery |

Names are proposed logical lanes, not verified Marko queue names. Separate workers or equivalent enforceable reservations must prevent starvation. A single worker may serve several lanes only if measured isolation is adequate. Prioritize integrity over throughput; do not let high-priority work bypass quota, rights or authorization. Queue depth, pool sizes and process counts are not approved here.

## 4. Job registry

| Job ID | Trigger and responsibility | Durable result / dependency |
|---|---|---|
| ING-J01 | Bootstrap and approved periodic universe reconciliation | Verified mappings and eligibility; search is not full universe |
| ING-J02 | Bootstrap, periodic or announced calendar change | Versioned calendar and eligible sessions |
| ING-J03 | Approved newly eligible instrument/series bootstrap | Compatible history, gap ledger; minimum 21 eligible completed bars |
| ING-J04 | Verified daily availability window | Validated completed candle revisions |
| ING-J05 | Recoverable missing expected observation | Repaired input or explicit unavailable |
| ING-J06 | Approved overlap scan or correction notice | Correction record, affected scope and containment |
| ING-J07 | Approved shared quote cadence | Authorized snapshots with known/unknown observation time |
| ING-J08 | Approved context refresh | Basic Pulse subset; breadth/movers only enabled B1 |
| ING-J09 | Committed eligible input or correction | Manifest-linked durable evaluation intent |
| ING-J10 | Restart, restore, interrupted handoff or publication | Reconciled work and consistency assessment |
| ING-J11 | Individually approved B1 provider indicator retrieval | Comparable provider values, contract and revision lineage |
| JOB-01 | Manifest preparation before evaluation | Frozen expected entries, universe/calendar/rule versions |
| JOB-02 | Durable evaluation intent | Exact evaluation and evidence or explicit unavailable |
| JOB-03 | Accepted evaluation / lifecycle transition | Fenced event revision and publication selection |
| JOB-04 | Correction or rights invalidation | Holds, generation increments, affected re-evaluation intents |
| JOB-05 | Committed outbox or reconciliation scan | Recoverable transport delivery |
| JOB-06 | Committed account mail intent | SMTP attempt and truthful delivery state |
| JOB-07 | Authorized privacy request or retention deadline | Verified purge/restriction outcome and audit |
| JOB-08 | Authorized configuration change | Validated effective revision and affected work reconciliation |
| JOB-09 | Approved housekeeping and health schedule | Bounded cleanup, metrics, alert or incident evidence |

JOB IDs are proposed execution categories refining, not replacing, ingestion IDs. ING-J06 discovers corrections; JOB-04 contains and coordinates impact; ING-J09 hands off; JOB-02 evaluates; JOB-03 publishes. They may share a transaction where required. Do not duplicate business effects by running both logical categories independently. Rights invalidation must not wait for a queued job before access is blocked. Backup execution belongs to deployment/operations; JOB-09 may check backup health but does not imply backup authority.

## 5. Calendar-driven scheduling

Store UTC instants and explicit Asia/Jakarta session identity. Scheduler ticks are opportunities to reconcile due occurrences, not proof of market close or provider finality. Use verified calendar, eligibility, provider availability, finality, schedule version and approved scope. No fixed exchange-close cron assumption. On holidays or non-trading days do not synthesize bars or daily events; authorized repairs, metadata and account jobs may continue.

| Schedule class | Trigger | Missed occurrence policy |
|---|---|---|
| Daily collection | Eligible session and verified provider readiness window | Reconcile missing target; bounded catch-up within rights, history and quota |
| Universe/calendar | Approved periodic cadence or change notice | Reconcile latest valid version; retain affected historical identity |
| Quotes/context | Approved shared refresh cadence | Coalesce obsolete snapshots when contract permits; disclose freshness |
| Gap/revision | Approved overlap, missing slots or correction notice | Preserve unresolved gaps and impact; bounded batches |
| Recovery/outbox | Startup and approved periodic scan | Resume durable work, not every historical tick |
| Account mail | Committed intent and eligible retry time | Check expiry, account status and generation |
| Maintenance | Approved retention/privacy/configuration policy | Reconcile overdue obligations; no blind bulk deletion |

Claim each occurrence using unique schedule/version/due occurrence and durable ownership in `schedule_claims`. Include target session, universe and policy versions in logical intent. Duplicate ticks, multiple scheduler replicas and restart must converge. If schedule changes, invalidate obsolete pending work and reconcile actual obligations; never retroactively shrink a frozen manifest. Clock drift, timezone conversion and scheduler outage require tests. Exact cron expressions, polling intervals, finality buffers and deadlines await verified contracts and capacity.

## 6. Daily execution sequence

1. Reconcile calendar, universe, rights, rule activation and series compatibility. Freeze DD-21 expected entries before evaluation; record exclusions with reasons.
2. Determine eligible collection targets and availability. Create deduplicated intents; no upstream request from page views or watchlist refresh.
3. Admit each actual provider attempt through gateway, including retries. Validate response contract, identity, units, adjustment, finality and lineage; quarantine incompatible or malformed observations.
4. Commit immutable observation revisions and authoritative heads, with durable downstream intent. Missing inputs remain explicit gaps. Never infer finality from receipt time.
5. Construct immutable input revision sets; evaluate B0 and only enabled B1 rules. Record input readiness at first validated compatible authorized availability for the generation, not job start.
6. Commit evaluation, evidence and lifecycle transition with generation fence. Publish only eligible current revisions; suspend invalidated evidence before reconciliation.
7. Update coverage/freshness and Basic Pulse from authorized subset; preserve pending, failed and unavailable distinctions. Repair bounded gaps and report unresolved coverage.

No global atomic publication of the entire market is required. Each published resource must be internally consistent and current-policy authorized. Late completion must not change chronological event ordering or retroactively improve deadline-based freshness metrics.

## 7. Durable work contract

`work_intents` is authoritative logical work. Proposed envelope: work ID, job type, target ID, generation, schema version, correlation ID; transport contains identifiers only. Persist available_at, logical idempotency key, attempt count, state and sanitized outcome in authority. No credentials, raw provider payloads, user email, verification links or encryption keys in queue payloads. Resolve authorized data at execution time.

Proposed intent states: pending, running, retry_wait, completed, failed, cancelled. A blocked policy condition records reason and next review where appropriate; it is not successful work. Map retry_wait to pending for evaluation coverage; running also counts as pending. Evaluation outcome remains matched/not_matched/unavailable, separate from work state and lifecycle. A completed unavailable evaluation is not an operational failure. Cancelled or superseded attempts do not remove expected entries; reconcile the current target state.

Idempotency keys are typed and versioned: collection by authorized target/occurrence/contract; evaluation by manifest entry and generation; publication by slot/generation/revision; mail by account intent logical key; correction by verified correction identity and affected target generation. A new legitimate retry attempt has a new attempt ID, not a new logical work identity. A newer input generation is new work, not a duplicate. Enforce uniqueness in PostgreSQL, not only in process memory.

## 8. Claims, transactions and handoff

Claim work atomically with bounded lease and unique fencing token. Renew only while owner and generation remain current. At commit lock or compare-and-set authoritative target, verify generation, claim token, lease, current policy and input revisions. A worker that lost ownership cannot commit or publish. Use short transactions; do not hold database locks during HTTP, SMTP or long computations. Define deterministic lock order and bounded retry for transient database conflicts. Retry must re-read authority.

Commit input revision/head and evaluation intent atomically; commit evaluation/evidence/lifecycle and publication intent atomically or recoverably. Outbox relay may deliver twice after crash between enqueue and delivery marking. Consumers deduplicate by logical key and generation. Acknowledge transport only after durable outcome or durable retry decision. If acknowledgement fails, replay is harmless. Reconciler detects committed inputs without intents, undelivered outbox, expired claims, incomplete publication and lost transport rows. Never assume queue empty means all work complete.

Transport failure must not erase work. If PostgreSQL authority is unavailable, stop unsafe claims, provider dispatch and publication. Recover authority before resuming. A stale cache cannot authorize reads. Current rights and holds override cached and paginated projections. Invalidation failure is monitored; safe reads bypass stale cache or fail closed.

## 9. Provider admission and priorities

Preserve QTA priority classes: Q0 critical recovery, Q1 current candles/universe/calendar, Q2 bootstrap/gap/revision work, Q3 quotes/Basic Pulse, Q4 optional stats/breadth/movers. Priority classes are provider allocation controls, not permission to bypass protected reserves. Reserve every applicable verified window atomically using U + R + k <= C - S for ordinary admission (authorized reserve use governed by QTA). Check rights, entitlement, endpoint allowlist, concurrency, cooldown, deadline, cash budget and configuration generation before dispatch. Unknown caps, weights, external consumption or cost block normal dispatch. Verified uncapped windows still have internal limits. Feasibility probes are separately authorized and bounded.

Record durable attempt reservation and dispatch state before external I/O; uncertain crash or timeout after possible dispatch remains ambiguous and conservatively charged. Never automatically refund timeout. Reconcile out-of-order quota headers without optimistic refill. Missing headers are unknown unless verified uncapped. Reset based on verified provider semantics, not local midnight. No user-facing request fanout. No automatic provider substitution or screen POST. Optional work pauses first; insufficient mandatory B0 capacity requires owner escalation, not silent scope reduction.

## 10. Retry and failure policy

| Failure | Decision |
|---|---|
| Invalid input / 400 | Stop affected request; investigate mapping or credentials |
| Not found / no data | Verify identity/availability; no zero or synthetic observation |
| Tier limited / 403 | Stop unsupported work; no automatic purchase |
| Rate limited / 429 | Shared cooldown; honor valid Retry-After; re-admit after delay |
| Timeout / upstream 5xx | Bounded eligible read retry, backoff and jitter; ambiguous quota retained |
| Malformed success | Quarantine and investigate contract drift; no blind retry |
| Rights/authorization revoked | Block affected work and visibility immediately |
| DB transient conflict | Bounded retry from fresh authoritative state |
| Permanent domain failure | Record sanitized failure; operator review |
| SMTP uncertain delivery | Record ambiguous; bounded policy-driven retry, no exactly-once promise |

Status-to-code mapping is not guaranteed. Proposed retry algorithm: exponential delay capped by configured maximum with jitter, never earlier than valid provider Retry-After or shared cooldown. Stop at attempt cap or absolute deadline, whichever first. If retry would exceed deadline, defer or fail with reason; do not shorten required cooldown. No sleeping worker for long cooldown: persist available_at and release transport safely. Avoid nested retry multiplication across HTTP client, queue and domain; one explicit attempt budget owns external dispatch. Exact caps, delays, timeouts and deadlines remain unapproved. Failed work is durable and searchable, not silently discarded. Manual replay requires permission, reason, current generation and all admission checks; no arbitrary payload editing or forced success.

## 11. Condition evaluation and correction

B0 uses 21 compatible completed eligible daily bars, current excluded from prior 20. EVT-001 compares 20V > 2S exactly with positive prior sum; equality not matched, zero mean unavailable. EVT-002 close strictly above prior maximum high; EVT-003 close strictly below prior minimum low. Retain all tied extrema sessions chronologically. NUM-BASIC-v1 exact parsing, sums, products and comparisons; 34 significant digit half-even representation only for derived decimals, not detection. No PHP float, rounded display or chart calculation determines match.

B1 requires verified provider indicator contract, two adjacent comparable eligible observations and explicit activation/rights/quota/cost approval. Missing provider values unavailable when enabled; disabled rules excluded prospectively. No local RSI/EMA/MACD, recursive replay, proprietary score or AI fallback. Basic Pulse remains independent of optional stats/breadth/movers failures.

Correction containment first: suspend affected publication and fence old generations. B0 impact includes corrected session and next 20 eligible sessions whose windows include it, including prior nonmatches/unavailable. B1 adjacent crossing and broader verified provider revisions. Re-evaluate actual lineage, not arbitrary calendar days. Valid match remains confirmed/corrected as lifecycle requires; valid nonmatch retracts; unavailable after invalidation remains suspended, not retracted. Reinstatement is corrected revision of same logical event, original detection time preserved. Competing rule versions obey active selection slot; no duplicate active event. Independent holds all must clear before publication. No operator force-match.

## 12. Account email and administrative work

Registration and verification intent commit together; successful single-use verification creates welcome intent once logically. Reset and resend follow approved account policies and throttles. JOB-06 resolves recipient and encrypted short-lived delivery material only after checking current account status, token expiry, generation, suppression and processor authorization. Hash tokens at rest; purge delivery material after use/expiry. No PII or URLs in logs or payloads. SMTP acceptance is not inbox delivery; timeout may be ambiguous. Retry with same logical intent, record distinct attempts, deduplicate where supported. Do not undo account creation on SMTP failure. Deleted/suspended/revoked accounts must not receive obsolete queued mail; already dispatched mail cannot be recalled by a job.

Admin asynchronous actions return 202 only after durable intent, with authorized status reference; never imply completion. Recheck actor permission and approved policy at execution for privileged requests; revocation blocks obsolete work. Record actor, reason, scope, generation and outcome. Configuration revisions are allowlisted and validated; cannot override rights, quota, rule integrity or mandatory scope. Privacy jobs verify actual deletion/restriction and backup reconciliation; no success until evidence. Audit failure must block privileged mutation. Account access before verification, registration/activation metrics, welcome semantics and user/config management scope remain targeted reconciliation obligations (FR/PRD-016, 026/027, feature matrix, journeys and metrics). No market alerts or marketing mail activated.

## 13. Capacity and operational controls

Bound worker concurrency per lane, provider and database; reserve recovery capacity. Connection budget includes web, workers, scheduler, maintenance, migrations, monitoring and overlapping deployments. Proposed planning relation: for N ready jobs with mean service time t and c effective concurrent workers, ideal drain time N*t/c; actual throughput limited by DB, upstream quota, locks, I/O, retries and tail latency. Example only: 800 instruments × 3 B0 rules = 2,400 expected evaluations for one fully eligible session. At hypothetical 0.1 seconds per evaluation and four effective workers, ideal compute drain is 60 seconds, excluding collection and commit overhead. Not benchmark evidence or a worker-count decision. Share compatible input sets; do not duplicate upstream calls per rule.

Track oldest ready age, ready/delayed/running/failed counts, attempt rate, lease expiry, outbox age, scheduler lag, provider latency/errors, quota headroom, input-ready-to-commit and publication latency separately, correction containment, DB connections/locks, memory, SMTP outcomes and recovery backlog. Use correlation IDs, job type and sanitized error codes; no raw payload, PII, token or secrets. Restricted audit separate from operational logs. Candidate NFR p95 15 minutes after validated inputs, RPO24h/RTO8h, separate 1.5x approved peak headroom and 60-minute approved-peak soak remain unmeasured. Warning/protective quota thresholds 70/85% are candidates, hard admission always wins. No invented alert thresholds or VPS sizing.

HTTP pool admission, waiting time, request deadlines, CPU, aggregate memory and database connections must be bounded independently of CLI concurrency. Preserve recovery and critical CLI capacity under HTTP saturation, including overlapping release generations and backup work. Measure per-role resource use, pool wait, CLI oldest-ready age and recovery progress; do not confuse HTTP recycling with job throughput or acknowledgement. Exact budgets remain open. NFR-015 specifies 1.5x approved peak headroom and separately a 60-minute soak at approved peak; this clarifies the earlier combined wording in §13, without changing the target. RR-R07 must reconcile remaining historical wording and the available NFR v0.1.0 header versus the historical v0.2.0 dependency reference.

## 14. Shutdown, deployment and restore

On graceful shutdown stop claiming new work, finish bounded safe work or release/reconcile claims; never acknowledge uncommitted effects. Forced termination leaves durable intent and conservative external attempt state. Restart workers on release; reset mutable job context between executions, bound memory and recycle processes. Version payload schema; reject incompatible work safely, migrate or reconcile old intents under reviewed deployment plan. Prevent old release workers from publishing under new policy generation. Do not run destructive migrations automatically.

Restore under maintenance and publication holds. Restore authorized encrypted backup and keys; reconcile current rights, privacy deletions, permissions, configuration, quota consumption, observation revisions, manifests and publication before reopening. Fence old workers and claims; recover durable intents/outbox; clear optional cache. Reconcile uncertain external dispatch rather than replay blindly. Verify mail suppression and token expiry. Obtain authorized restoration approval; no automatic reopening merely because queue drains. Single host is not HA.

Coordinate deployment with separate HTTP admission closure/drain and CLI stop-claim/drain. Stop scheduler admission of new occurrences while preserving durable due obligations. Verify supported signal delivery to each role and bounded shutdown; do not rely on handlers executing after forced termination. Reconcile unfinished claims, preserve committed outcomes and ambiguous quota/SMTP attempts, fence stale generations before replacement and verify current independent authority before reopening. HTTP response completion is not transport acknowledgement. Cleanup or discard unsafe reusable CLI context/connection between jobs; never retain obsolete actor or rights state. Existing §§7–12 claim, transaction, retry and publication rules remain controlling.

## 15. Compatibility and open decisions

CV05: demonstrate database queue claim concurrency, same-transaction enqueue or outbox, crash before/after commit, ack failure, lease recovery, retry persistence, shutdown and transport loss. CV06: demonstrate scheduler timezone, duplicate replicas, missed ticks, schedule changes and durable claims. CV10: SMTP sink, ambiguity, suppression, token expiry and retry. CV14: worker lifecycle, process isolation, connection budgets and recovery. CV01/02/04/08/09/13 also apply to package resolution, PHP, exact numeric hydration, encryption, optional Redis and security/license review. Use synthetic fixtures in isolated authorized feasibility environment. No package API syntax asserted here; selected tagged release and actual driver behavior remain unverified.

Open: exact worker counts, queue naming support, leases/heartbeat, timeouts/retry caps, schedule cadence, provider finality, quota and costs, SMTP processor, retention, alert thresholds, deployment server and budget. If Marko cannot satisfy invariants, propose adapter or revised decision for owner approval; do not weaken integrity. No application implementation before M00/M01 and explicit authorization.

RR-C01/05/06/07/08 remain open alongside existing CV controls. Use TEST-T66, TEST-T86–93 and DEP-T45/46 as applicable to verify CLI parity, independent roles, resource isolation, graceful and forced shutdown, fencing and recovery; no duplicate job fixtures needed. Actual compatibility requires authorized isolated synthetic execution and recorded evidence; documentation review does not satisfy runtime gates.

## 16. Acceptance fixtures (not executed)

| ID | Scenario | Expected result |
|---|---|---|
| JOB-T01 | Duplicate scheduler ticks | One logical occurrence |
| JOB-T02 | Two scheduler replicas | One durable claim |
| JOB-T03 | Holiday tick | No synthetic daily bar |
| JOB-T04 | Missed eligible session | Bounded reconciliation |
| JOB-T05 | Calendar revision | Reconcile affected targets without shrinking manifest |
| JOB-T06 | Close without verified finality | No confirmed event |
| JOB-T07 | Schedule version changes | Fence obsolete work |
| JOB-T08 | 100 users refresh charts | No per-user provider fanout |
| JOB-T09 | Crash before input commit | No partial authoritative effect |
| JOB-T10 | Crash after commit before enqueue | Recover durable intent |
| JOB-T11 | Relay crashes after enqueue | Duplicate delivery harmless |
| JOB-T12 | Commit succeeds before ack failure | Replay no duplicate effect |
| JOB-T13 | Expired lease | New claim fences old worker |
| JOB-T14 | Stale generation commit | Reject |
| JOB-T15 | Queue rows lost | Rebuild from durable work |
| JOB-T16 | Database unavailable | Stop unsafe dispatch and publication |
| JOB-T17 | Long cooldown | Persist delay, release worker |
| JOB-T18 | Incompatible payload version | Quarantine or reconcile safely |
| JOB-T19 | Graceful shutdown | No uncommitted acknowledgement |
| JOB-T20 | Forced termination | Recover claim and ambiguous attempt |
| JOB-T21 | Unknown quota cap | Block normal dispatch |
| JOB-T22 | One quota window insufficient | No partial reservation |
| JOB-T23 | Timeout after dispatch | No automatic refund |
| JOB-T24 | Out-of-order headers | No optimistic refill |
| JOB-T25 | 429 with valid Retry-After | Shared cooldown and re-admission |
| JOB-T26 | Retry exceeds deadline | Stop or defer explicitly |
| JOB-T27 | 400 invalid input | No blind retry |
| JOB-T28 | 403 tier limited | Stop unsupported work |
| JOB-T29 | Malformed 200 | Quarantine |
| JOB-T30 | Optional workload pressure | Pause Q4 first |
| JOB-T31 | Mandatory scope cannot fit | Escalate, no silent reduction |
| JOB-T32 | Nested HTTP and queue retries | One bounded external attempt budget |
| JOB-T33 | Two candles only | Unavailable, no fabricated history |
| JOB-T34 | Volume exactly twice mean | Not matched |
| JOB-T35 | Zero baseline | Unavailable |
| JOB-T36 | Tied extrema | All tied sessions in chronological evidence |
| JOB-T37 | Stats 502 with B1 disabled | B0 unaffected |
| JOB-T38 | Enabled B1 missing previous value | Unavailable remains denominator |
| JOB-T39 | Local EMA fallback proposed | Reject |
| JOB-T40 | Missing quote | Not unchanged; subset disclosed |
| JOB-T41 | Correction changes prior nonmatch | Re-evaluate affected target |
| JOB-T42 | Correction during publication | Suspend and fence stale work |
| JOB-T43 | Unavailable after invalidation | Suspend, not retract |
| JOB-T44 | Valid nonmatch after correction | Retract |
| JOB-T45 | Reinstatement | Same event identity, corrected revision |
| JOB-T46 | Competing rule versions | One active selection |
| JOB-T47 | Multiple publication holds | All must clear |
| JOB-T48 | Redis outage | Safe authority read or fail closed |
| JOB-T49 | Registration transaction rolls back | No orphan mail intent |
| JOB-T50 | Duplicate verification completion | One logical welcome intent |
| JOB-T51 | Expired reset token | No obsolete dispatch |
| JOB-T52 | Deleted account queued mail | Suppress |
| JOB-T53 | SMTP timeout | Ambiguous state, bounded retry |
| JOB-T54 | Queue payload inspected | No PII, token or secrets |
| JOB-T55 | Admin permission revoked before execution | Block obsolete action |
| JOB-T56 | Admin requests force match | Reject and audit |
| JOB-T57 | Audit persistence fails | Privileged mutation blocked |
| JOB-T58 | Restore older backup | Reconcile deletions, rights, quota and claims before reopening |
| JOB-T59 | Recovery lane under collection load | Protected capacity |
| JOB-T60 | M00 or M01 unresolved | No production implementation |

Total: 60 proposed fixtures. No tests executed.

## 17. Approval and next artifact

Proposed decisions: six execution lanes, nine supplementary job categories, durable occurrence and work keys, explicit retry-wait state, bounded retry policy, generation-fenced claims, recoverable outbox, separate account mail and recovery capacity, and operational recovery contracts. Exact Marko APIs and compatibility remain unverified; no code, package installation, live provider requests, SMTP sends, infrastructure changes or legal review performed. Prior approved documents unchanged. Targeted requirements reconciliation remains open before M00 closure. Next artifact 033 SECURITY.md only after owner approval.

## 18. RR-R06 review disposition

Compared BACKGROUND_JOBS v0.1.0 §§2, 3, 7–10, 12–16 against DEPLOYMENT v0.3.0, SYSTEM_ARCHITECTURE v0.3.0, TECH_STACK, SECURITY, DEVELOPMENT_GUIDELINES and TESTING_STRATEGY v0.2.0. Design compatible subject to explicit runtime clarifications above; no redesign. All six lanes, ING-J01–11, JOB-01–09 and 60 original fixture rows retained. Preserve ADR-001 and audit A01–A04, CP-RC01–07 and existing IA/DS/PS/WF reconciliation obligations. RR-R01–05 accepted at documentation level; RR-R06 draft awaits owner approval; RR-R07 remains open. Historical FrankenPHP direction superseded. M00 in progress, M01 open; both accepted plus explicit owner authorization before production implementation; external release independently gated. No code, installation, configuration, tests, live calls or benchmarks performed. Next: RR-R07 API_DESIGN/NFR compatibility review, then artifact 046 subject to approval. Section 17 is retained historical approval context, not the current next step.


## 19. J4.4 — controlling execution and numerical reconciliation

This amendment implements documentation reconciliation only, under J0, R01–14, ADR-001–010 and A01–04. Accepted DATABASE_DESIGN v0.2.0 §§20–21, EVENT_ENGINE_SPEC v0.3.0 §§15–17, EVENT_CATALOG v0.3.0 §§16–20, API_DESIGN v0.3.0 §§21–23 and SECURITY v0.3.0 §§22–24 control. Retain six lanes and all existing job categories; no new job ID or transport. Historical next steps in §§17–18 are superseded. J5 precedence obligations and conditional J3 closure remain unchanged.

JOB-01 freezes DD-21 expected entries before evaluation, pinning universe/eligibility, calendar, series, contract, rule/parameter, normalization, precision, methodology and evidence template. Unknown eligibility requires reconciliation; missing input stays expected. Disabled/deferred and verified ineligible entries are excluded prospectively only. At cutoff classify each expected entry exactly once for the current generation: matched, not_matched, unavailable, pending (including running/retry_wait), failed. Coverage = (matched + not_matched)/expected; zero denominator N/A. Preserve as-of reports and versioned corrections; stale success cannot survive invalidation. Publication availability and freshness are separate. No claim of no matches for incomplete or misleadingly withheld scope.

JOB-02 invokes a pure PHP evaluator with immutable ordered inputs and approved configuration only. No framework, ORM, network, queue, cache, UI, AI, mutable globals, random choices, user preferences or wall-clock predicates. Orchestration owns effects. NUM-BASIC-v1 exact finite decimal parsing without binary floats; distinguish missing/null/zero, exact sums/products/extrema/comparisons; nonterminating ratios retain exact numerator and positive denominator. Derived decimal representation only: 34 significant digits, round-half-even. No epsilon, silent underflow/overflow or rounded predicate. Reject nonfinite/unrepresentable inputs; physical bounds and numeric library remain unverified.

B0 current plus prior 20 compatible completed eligible bars; no skipped expected gaps or future/synthetic input. EVT-001 exact 20V > 2S, S > 0; equality nonmatch, zero sum unavailable, verified zero current with positive sum nonmatch. EVT-002 close > prior maximum high; EVT-003 close < prior minimum low; equality nonmatch. All tied extrema in chronological session order with exact revision references. B1 disabled; if prospectively approved, use verified adjacent comparable provider observations and catalog predicates only, no local indicator fallback; MACD 12/26/9 candidate only. EVT-010–013 deferred. No score, prediction, recommendation or AI.

## 20. Evidence, correction and durable effects

JOB-03 requires independently validated DD-14 evidence: exact ordered revisions, evaluation reference, rule/parameter versions, typed operands/units/operator/result, all ties, reference window, methodology/provenance and limitations. Authorized reproducibility or block. Immutable history subject to lawful retention/deletion. Stable identity instrument_id + timeframe + session_id + event_type + rule_version; stable event_id and original detected_at, immutable revision IDs. observed_at verified market instant. One head per identity; active slot excludes rule_version and allows at most one active publishable revision. Prospective activation at explicit session boundary; historical migration separately approved and fenced. Retirement alone is not retraction.

| Prior head | Accepted result | Effect |
|---|---|---|
| None | Valid match | Confirmed revision, publication separately gated |
| None | Nonmatch/unavailable/pending/failed | No event; retain outcome/work |
| Confirmed/corrected | Equivalent match | No new revision; resolve only validated hold |
| Confirmed/corrected | Changed match or lineage | Append corrected revision |
| Confirmed/corrected | Valid nonmatch | Append retracted revision with reason |
| Confirmed/corrected | Unavailable/pending/failed during invalidation | Retain head, suspend publication |
| Retracted | Valid match | Corrected reinstatement, same identity |
| Retracted | Nonmatch/unavailable/pending/failed | Remain retracted; no redundant revision or resurrection |
| Any | Stale/unauthorized | Reject effect |

JOB-04 immediately contains credible invalidation, records independent hold and advances generation; do not wait for queue. B0 affected own and next 20 eligible sessions as applicable, including prior nonmatches; B1 own and next crossing plus dependencies of additional provider-revised observations. Calendar/basis/identity changes may widen scope; unknown impact conservatively contained. Use target approved rule version and canonical revision authority, not arrival order. Equivalence includes exact inputs, lineage, methodology and material evidence. Rights revocation withholds independently, not fabricated retraction. Clear only validated individual hold. Neutral order: session descending, qualified symbol canonical ordinal ascending, event type ascending, stable ID ascending; no ranking or correction as new first detection.

ING-J09/JOB-02/JOB-03 atomically persist input/head and evaluation intent, then evaluation/evidence/revision/head/manifest outcome and recoverable publication intent. Same-transaction enqueue only if demonstrated; otherwise transactional outbox JOB-05. At-least-once delivery with idempotent effects. Ambiguous DB commit: authoritative lookup by logical key/generation and outcome before retry; unavailable authority blocks, no blind replay. Recheck bounded lease/token, generation, current input/activation, head/slot, rights, evidence and all holds at commit/publication. No locks across HTTP/SMTP/long compute. Acknowledge only durable outcome or retry decision. Quota reservations across every applicable window remain atomic U + R + k <= C - S under QTA; uncertain dispatched charges retained, no optimistic refund. Cache/history/cursors enforce current authority; no recall of delivered bytes.

## 21. Account, privacy and privileged work

JOB-06: registration commits unique account and verification intent together; confirmation GET non-consuming, explicit POST atomically consumes valid purpose-bound token, commits first verification and one logical welcome intent. No automatic login, enumeration or duplicate measurement; mail failure does not undo identity. Reset/password change fence credential generation and revoke affected sessions. Email replacement requires recent auth, one pending change, old verified address retained until new address verified and transactional uniqueness succeeds. Authorized replacement/cancel fences previous token; bind token to account/purpose/generation. Confirm atomically replaces address, revokes affected sessions and commits safe old-address notice intent. Protect pending address and delivery material; expiry/normalization/token representation unresolved, no activation before review. Dispatch rechecks current intent, recipient purpose, account status, expiry, generation, suppression and processor authority. SMTP timeout is ambiguous, distinct attempt records and bounded policy retry, no exactly-once or inbox-delivery claim. No obsolete mail, raw address/token/URL in payload or logs; purge short-lived material.

JOB-07: identity-verified own privacy requests, durable dedup and submitted/pending/completed/failed; 202 means committed acceptance only. Restricted reviewer verifies lawful scope, current deletion authority, actual fulfillment and backup reconciliation before completion; failure truthful. Suspended users have no general login; separate identity-proof channel unresolved, fail closed with public guidance. Retention/deadlines/processor and deletion authority remain open. Restore cannot resurrect deleted identities or permissions.

Admission and output across jobs: guests public/labeled synthetic only; unverified restricted own controls, verified active research/feedback with current rights, suspended research denied. Watchlist mutations fail closed until protective per-user/per-list limits verified and approved; serialize ownership, membership uniqueness and capacity with mutation, invalidate membership cursors. No numeric limits selected. Feedback requires verified active user at commit; separate optional contact consent, no raw text telemetry. No new background job required for synchronous controls.

JOB-08 and privileged replay/recovery: separate deny-default scoped read/mutation/reveal/approval, separate admin guard, MFA, masked defaults. Reveal separately justified, recently authenticated, audited before output; never secrets. High-risk action requires independent current reviewer distinct from requester and beneficiary where applicable, bound to exact intent/target/version/generation/evidence; material change invalidates approval. Recheck requester and reviewer authority at execution and commit/output. No self-escalation or single-operator exception; unavailable approval or ambiguous classification blocks. Immediate protective containment under explicit current grant and durable audit commits hold/fence without waiting for reopening approval or obsolete client version. Mandatory audit failure blocks affected privileged mutation/disclosure. Restoration/hold release independently approved. No forced match, arbitrary SQL/PHP or rights/quota override. Exact permissions and reviewer eligibility unresolved.

Authorize before protected conflict disclosure; 409 domain conflict/incompatible idempotency/snapshot, 412 stale supplied required version, 428 missing required version; 503 unsafe authority unavailable. Bind idempotency to actor, operation and canonical fingerprint; recheck current authority on replay. 202 durable acceptance only. No new routes or physical schemas.

## 22. R07/R08, capacity and recovery

NFR-015 scenarios independent: (A) synthetic 1.5x approved peak user request rate without quota overrun; (B) sustain approved peak for 60 minutes. Record workload, environment, release digest, throughput, latency, errors, CPU/RSS, pool wait, backlog and degradation/recovery. No approved peak, worker count or benchmark. Separate HTTP, scheduler and CLI budgets, protected recovery capacity including overlapping release and backup work. Readiness-to-commit and publication lag separate; no exchange-close SLA. R08 exact predicates, all ties and canonical ordinal order per §§19–20. No runtime tests executed.

Separate Caddy ingress, RoadRunner HTTP PHP CLI, independently supervised Marko scheduler and queue CLI; same pinned immutable application image preferred. Stop scheduler admission, HTTP admission/drain and CLI stop-claim/drain separately; bounded safe finish or durable release/reconciliation, no uncommitted ack. Forced termination preserves ambiguous attempts. Fence stale release generations, cleanup/discard unsafe reusable context/connections. Restore under holds; independently reconcile current rights, deletion, quota, configuration, correction and security authority before reopening. Restored snapshot/cache alone insufficient; missing authority blocks. Independent restoration approval and all holds cleared as applicable. No automatic reopen on empty queue.

Measurement per SUCCESS_METRICS v0.3.0: WMR qualifying authorized research only; ACT-001 168h from committed registration including eligible unverified denominator; ACT-002 unchanged; VER-001/002 first committed verification only, no replacement/mail credit; mature D7/D30 WIB cohorts. No synthetic research credit, raw private identifiers or watchlist/feedback content in telemetry. Missing instrumentation not zero.

## 23. Supplemental acceptance traceability (NOT RUN)

Original JOB-T01–60 remain unchanged. Additional scenarios refine existing fixtures and cross-reference controlling acceptance contracts; no new JOB-T identifiers.

| Existing fixtures | Additional required evidence |
|---|---|
| JOB-T05,33–39,41–47 | Frozen five buckets, exact predicates/all ties, pure evaluator, bounded correction including nonmatches, immutable evidence, active slot and canonical order; ENG-T45 and DB-T53 |
| JOB-T09–16,21–32 | Ambiguous commit lookup, atomic intent/outbox, lease/generation fencing and conservative quota; ENG-T53 |
| JOB-T49–54 | GET non-consuming, first verification/welcome race, email replacement/cancel fencing and old-address notice; DB-T55, API-DT60 |
| JOB-T55–58 | Independent reviewer binding and revocation, immediate containment, privacy fulfillment and independent recovery authority; API-DT65, DB-T60 |
| JOB-T55,57,59 | Fail-closed watchlist capacity and verified feedback admission; SEC-T79; separate NFR-015 scenarios |
| JOB-T19–20,58–60 | Independent CLI supervision, graceful/forced drain, recovery and release fencing; TEST-T66, TEST-T86–93, DEP-T45/46 |

## 24. Revision disposition

Targeted v0.3.0 draft for owner acceptance. Historical approval-hash hold superseded by explicit owner decision; existing approvals retained, not newly certified. Original versions preserved. No new architecture, job categories, fixture IDs, numeric limits, provider contracts or implementation decisions. All CV/RR controls and outstanding implementation evidence remain open as applicable; M00/M01 gates, J5 precedence obligations, conditional J3 closure and external release gates preserved. No code, live provider/SMTP requests, provisioning, compatibility probes or runtime tests. J4.5 and J4 closure require subsequent explicit authorization; do not advance on draft creation.
