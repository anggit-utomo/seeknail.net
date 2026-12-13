---
project: Seeknail
document: SYSTEM_ARCHITECTURE
artifact: 028
version: 0.3.0
status: draft
last_updated: 2026-12-13
supersedes: 0.2.0
dependencies:
  DEPLOYMENT: 0.3.0
  FEATURE_MATRIX: 0.2.0
  PRD: 0.2.0
  ADR-001: 1.0.0
  ADR-001_RECONCILIATION_AUDIT: 0.1.0
  PRODUCT_SCOPE: 0.2.0
  PRODUCT_ROADMAP: 0.2.0
  FUNCTIONAL_REQUIREMENTS: 0.2.0
  NON_FUNCTIONAL_REQUIREMENTS: 0.2.0
  DATA_PROVIDER: 0.2.0
  DATA_DICTIONARY: 0.2.0
  DATA_INGESTION: 0.2.0
  API_QUOTA_STRATEGY: 0.2.0
  DATA_QUALITY: 0.2.0
  EVENT_ENGINE_SPEC: 0.2.0
  INDICATOR_SPEC: 0.2.0
  EVENT_SCORING: 0.2.0
  EVENT_LIFECYCLE: 0.1.0
  HISTORICAL_EVENT_STUDIES: 0.1.0
---
# Seeknail — System Architecture

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and authority

Artifact 028 originally opened Stage E after owner approval of artifact 027 and closure of Stage D. This targeted revision follows owner approval of DEPLOYMENT v0.3.0 and addresses RR-R01; the prior architecture v0.2.0 was approved and remains preserved. This is a proposed logical and deployment architecture, not application code or authorization to provision infrastructure. The 25-artifact reconciliation and A01–A04 are accepted; all previous approved bytes remain unchanged. M00 is in progress; M01 remains open. M02 production implementation requires both gates accepted and explicit owner authorization. Bounded feasibility work may overlap documentation only with separate authorization. External release has independent rights, legal, security, recovery and acceptance gates.

## 2. Architectural drivers

Retain B01–B09, supported IDX daily observations, three mandatory B0 events, free released beta features and beginner-friendly Indonesian presentation. Prioritize correctness, provenance, bounded operating cost, simple deployment and recoverability over speculative scale. Separate user-facing reads from upstream collection. No provider request per chart view or watchlist refresh. Any necessary on-demand discovery or repair must be authorized, deduplicated, bounded and admitted through the same provider boundary. No silent reduction of B0 scope. B1 disabled by default; historical studies, billing and AI are not beta dependencies.

## 3. Proposed architecture decisions

| ID | Decision | Rationale / consequence |
|---|---|---|
| ARCH-001 | Marko PHP modular monolith, separate web, worker and scheduler runtime roles | Shared domain contracts and transactions; independent resource limits; requires disciplined module ownership |
| ARCH-002 | Durable relational authority | Consistent revisions, manifests, rights, work and publication; database availability critical |
| ARCH-003 | Recoverable asynchronous handoff | At-least-once delivery, idempotent effects; reconciliation required |
| ARCH-004 | Single controlled provider egress boundary | Central quota, rights and contract enforcement; no direct browser or evaluator access |
| ARCH-005 | Read from authorized stored data and bounded SQL projections | Predictable user latency and shared collection; projection freshness and invalidation must be explicit |
| ARCH-006 | Separate operational administration and public/user permissions | Least privilege and auditable containment |
| ARCH-007 | Start with small deployment footprint, scale by measured bottlenecks | Lower operational burden; no implied high availability |
| ARCH-008 | Fail closed for uncertain integrity or rights | May temporarily reduce visibility; never manufacture data |

The owner previously approved R01–R17 in v0.2.0; this runtime reconciliation awaits approval. Marko.build replaces Go/Gin and Next.js. PostgreSQL is the selected durable database; Marko database queue is the initial transport; Redis cache support is selected but Redis is not a mandatory runtime dependency. RoadRunner + separate Caddy is the owner-selected preferred web runtime, conditional on compatibility and security verification. Exact package and binary versions, host and budget remain open; TECH_STACK requires RR-R02 reconciliation. The additional account-mail and admin capabilities below are explicit owner-requested architecture refinements; their detailed scope and acceptance contracts require reconciliation before M00 closes.

## 4. System context and trust boundaries

```mermaid
flowchart LR
 U[Browser] --> I[Caddy TLS ingress]
 O[Administrator] --> I
 I --> R[Private RoadRunner HTTP server]
 R --> W[Persistent Marko PHP CLI web pool: Inertia and REST]
 W --> D[(PostgreSQL authority)]
 W -. optional .-> C[(Redis cache)]
 S[Marko scheduler] --> D
 D --> J[Marko queue workers]
 J --> D
 J --> P[Provider gateway]
 P --> E[Equticks subject to M01]
 J --> M[Approved SMTP processor]
 D --> B[Encrypted off-host backups]
```

One public origin, seeknail.net; server routes serve Inertia pages and bounded REST resources, with separate admin login and authorization. Browser is untrusted. No direct provider access, raw provider API, secret exposure or private account access by default. Account mail is distinct from deferred market alerts. No product AI or billing in B0. Node is a build dependency; SSR is optional and not initially required. Arrows are logical flows, not service boundaries.

## 5. Module boundaries

| Module | Owns | Primary consumers |
|---|---|---|
| Identity and privacy | Accounts, sessions, ownership, privacy requests | B06, all protected modules |
| Instrument registry | Canonical identity, mappings, eligibility, calendar and series basis | Explorer, ingestion, manifest |
| Provider gateway | Authenticated transport, contract mapping, quota reservations and attempt ledger | Ingestion only through controlled interface |
| Market data | Validated immutable observations, revisions, freshness, quality and coverage | Explorer, Pulse, evaluator |
| Condition engine | Approved rule registry, exact comparisons, evaluation evidence | Event lifecycle |
| Event lifecycle | Stable identity, revision heads, selection slots, holds, publication intent | Radar, details, Explorer, Watchlists |
| Research read model | B01–B04 bounded queries and neutral ordering | Web/API |
| Watchlists | User-owned lists and membership | B05, research reads |
| Feedback and public information | Feedback, methodology, coverage explanations and approved policy content | B06/B08 |
| Operations and policy | Rights, activation, incident controls, audit and health | B07/B09, all protected boundaries |
| Telemetry | Approved minimal product and operational measurements | Metrics and restricted operations |

Modules are logical ownership boundaries, not separate databases or services. Each owns mutations to its records; other modules use explicit interfaces or reviewed read projections. No arbitrary cross-module writes. A composition/application layer coordinates transactions spanning market data, evaluation and publication when needed. Pure condition logic has no network, queue, UI or provider dependency. Shared utilities are limited to approved primitives, not a dumping ground for business rules. No score service, financial indicator calculator or AI module in B0.

## 6. Runtime and deployment topology

One Marko application release, shared immutable application image containing compatible PHP CLI, required extensions and pinned RoadRunner binary; separately supervised web (RoadRunner HTTP pool serving Inertia and REST), worker (Marko database queue), scheduler (durable scheduled dispatch). Separate pinned Caddy ingress image terminates TLS and proxies private HTTP to RoadRunner. Docker Compose on a single VPS remains the candidate, not an approved host. PostgreSQL and optional Redis remain private; encrypted off-host backups remain isolated. Release manifest binds tested application and ingress digests and any separately delivered public assets. If a shared image proves incompatible, propose separate web/CLI images from the same reviewed source and locks for owner approval; no silent change. PHP-FPM and FrankenPHP are contingency candidates only; Swoole and ReactPHP are outside baseline. No automatic runtime fallback. Scheduler uses durable claims across replicas; calendar/finality controls govern collection, not cron alone. Separate bounded CLI worker pools for critical recovery, collection, evaluation/publication and account mail; reserve recovery capacity. RoadRunner HTTP workers do not consume Marko queue jobs; RoadRunner Jobs is not selected. No production Node runtime unless SSR separately justified.

### 6.1 Persistent HTTP lifecycle

Bootstrap the Marko application per PHP web worker lifecycle using the verified integration candidate `marko/roadrunner`. For every request establish fresh request-scoped actor, session, authorization, locale/timezone, correlation and transaction context; check current rights, activation and publication authority at relevant boundaries. Never retain actor-specific mutable state, request/response objects, protected payloads or stale permissions in globals, static properties, singletons or shared service state. Immutable configuration and safe reusable resources may persist only with verified invalidation and isolation. On success, error, exception or cancellation, clean request/container state and roll back unfinished transactions; verify connection health and discard unsafe connections/workers. Reset failure prevents worker reuse. Recycling by bounded request count and memory is defense in depth, not a substitute for cleanup. Verify actual adapter APIs rather than inventing reset hooks. Domain logic remains runtime-neutral.

### 6.2 Ingress and resource boundaries

Only approved public HTTP/HTTPS ingress is exposed; administrative SSH remains restricted. RoadRunner HTTP/RPC/status and Caddy administration interfaces are private or disabled as appropriate. Strip untrusted forwarding headers, trust only the explicit Caddy hop, validate host/scheme, preserve status and headers, protect TLS certificate/account state across replacements. Serve only version-matched approved public assets or proxy to a verified private handler; never expose PHP source, vendor, secrets or private storage. Bound request bodies, deadlines, HTTP admission and pool wait. Separate HTTP draining from CLI job shutdown; preserve durable claims and generation fencing on interruption. Candidate two PHP web workers on 2 vCPU/4 GiB VPS is illustrative, not a configured limit or capacity guarantee. Verify aggregate RSS, CPU, DB connections and contention with background work before selecting pool size. Exact configuration keys, thresholds and versions remain unresolved.

### 6.3 Runtime compatibility gates

All eight DEPLOYMENT v0.3.0 gates remain open: RR-C01 tagged Marko adapter, binary/protocol, PHP CLI/extensions and reproducible build; RR-C02 routing, Inertia/REST, auth, sessions and HTTP semantics; RR-C03 same-worker sequential and concurrent actor isolation, transaction cleanup and current authority; RR-C04 Caddy TLS, private interfaces and trusted forwarding; RR-C05 independent CLI queue/scheduler entry points and fencing; RR-C06 measured pool sizing, memory, CPU and connection budgets; RR-C07 reset, recycling, crash replacement, graceful drain and soak; RR-C08 exact-digest promotion, rollback and independent authority recovery. DEPLOYMENT is the detailed gate and fixture authority. No persistent pool activation or release before applicable gates pass in authorized verification; failure requires hold and owner-reviewed alternative. No B0 streaming requirement; verify selected adapter limitations rather than assuming support.

Budget connections across all web processes, workers, scheduler, migrations, monitoring and reserve; include overlapping deployment generations. Bound memory, CPU, query duration, job payloads, retries and queue backlog. Single host is a single failure domain; test recovery, do not claim HA. No Kubernetes, separate read database, event sourcing or distributed bus initially. Separate environments and synthetic development fixtures. No provisioning authorized.

## 7. Durable state and asynchronous consistency

The relational authority owns DD records, canonical revision selection, rights/activation policy, expected manifests, work claims, event heads and publication controls. Transport messages contain minimal identifiers and generation references, not secrets or unnecessary raw data. Cache/queue loss cannot erase authoritative work or authorize visibility. Use a transactional outbox or equivalent recoverable mechanism for committed input -> evaluation and evaluation -> publication. Reconciliation finds missing handoffs and retries bounded work. Acknowledge only after durable effect; duplicate deliveries must be harmless. Do not claim exactly-once transport.

Commit accepted evaluation, evidence, event revision/head and publication intent atomically or with equivalent recoverable consistency. Current authority validates input revisions, manifest/activation generation, publication generation and worker ownership on every authoritative write. Invalidation and head/visibility changes serialize against stale commits. A lease alone is insufficient. Publication consumer rechecks all gates; actual publication time is separate from eligibility. Multiple holds coexist; resolving one never clears another. Read path enforces current visibility even if asynchronous cache invalidation lags. If authority is unavailable, affected data fails closed. No requirement for market-wide atomic publication.

## 8. Main data flows

### 8.1 Shared ingestion and quota

Verified universe/calendar and approved activation define expected scope. Freeze DD-21 before evaluation; unknown eligibility reconciled, disabled/deferred excluded. ING-J01–J11 remain governing jobs, J11 conditional. Scheduler requests collection through provider gateway. Atomically reserve all verified applicable quota windows before dispatch; unknown caps block normal dispatch, ambiguous attempts conservatively accounted, bounded probes only with authorization. Prioritize critical recovery and B0 before optional work. Validate schema, identity, units, finality, calendar, adjustment, rights and lineage before canonical commit. Quarantine or defer suspect input; never substitute synthetic bars. Persist work intent and reconcile missing handoff. No raw upstream errors exposed to users.

### 8.2 Evaluation and publication

B0 EVT-001 current volume strictly greater than twice prior 20-session mean (positive baseline); EVT-002 current close strictly above prior 20 maximum high; EVT-003 strictly below prior 20 minimum low. All require 21 compatible completed eligible daily bars without skipped expected gaps. Use exact NUM-BASIC-v1 comparisons, all tied extrema sessions chronologically, separate display rounding. DD-20 derived operands and DD-14 evidence remain reproducible. Prefer verified equivalent provider observations only with approved comparable contract and complete evidence; no silent substitution. B1 EVT-004–009 use verified comparable adjacent provider values only after activation. No local financial formulas, warm-up, scoring, prediction or AI fallback in any layer.

Each expected entry contributes once to matched, not_matched, unavailable, pending or failed at cutoff; running counts as pending. Coverage = (matched + not_matched)/expected, zero denominator N/A. Publication eligibility and actual publication are independent. Only current authorized confirmed/corrected heads appear in active views. Stable order: session descending, canonical qualified symbol ordinal ascending, event type ascending, event ID ascending. Essential evidence remains free.

### 8.3 User reads and mutations

Both Inertia controllers and REST resources invoke the same application services. API validates bounded filters, pagination and history windows; resolves current authorization and visibility before returning projections. No client-side indicator computation. Charts render authorized observations and event evidence, not hidden financial formulas. Quote observation time unknown stays unknown; receipt time never substitutes. Basic Pulse reports supported subset and actual coverage; missing quote not unchanged. Optional stats/breadth/movers failures do not block B0. Watchlist mutations verify ownership and idempotency as applicable; no upstream fanout. Cursor snapshots must not leak superseded or rights-withheld records; invalidate/restart affected snapshots when authority changes. No shared cache of private responses without safe isolation; prefer no such caching initially.

### 8.4 Correction and recovery

Credible invalidation suspends affected publication and advances generation before stale work can commit. Resolve canonical provider revision authority, not arrival order alone. Re-evaluate actual dependencies including prior nonmatches: own and next 20 eligible sessions for rolling rules, own and next crossing for B1 plus further provider revisions; wider reconciliation if identity/calendar/basis changes. No recursive indicator replay. Equivalent evidence releases resolved hold after validation; changed match appends corrected revision; valid nonmatch retracts; valid match after retraction reinstates as corrected with same event ID. Unavailable is not retraction. One active selection per instrument/timeframe/session/type; event identity additionally includes rule version. Preserve original detection time and observation session. Rights revocation stops prohibited processing/retention and withholds output independently. Restore must reconcile current rights, deletions, manifests, revisions and holds before serving.

## 9. Failure containment

| Failure | Required behavior |
|---|---|
| Provider outage or 429 | Bounded retries under quota; authorized labeled last valid data; disclose missing coverage |
| Unknown quota or cash limit | Block normal dispatch; escalate; no assumed refund or cap |
| Optional endpoint failure | Isolate B1; preserve independent B0 |
| Queue unavailable | Durable intents retained; recover/reconcile; bounded backlog |
| Cache unavailable | Bounded authoritative reads if safe, otherwise degrade; no provider fanout |
| Database unavailable | Block affected authoritative reads/writes and publication; no stale cache bypass |
| Correction race | Fence old work and suppress invalidated output |
| Storage pressure | Pause optional work and expansion; preserve critical operations or safely hold affected scope |
| Rights change | Withhold immediately; enforce processing/deletion policy |
| Worker crash | Recover durable work; idempotent retry; no duplicate events |
| HTTP worker reset failure or cross-actor leak | Remove unsafe worker, contain affected access and investigate; block release |
| HTTP pool saturation | Bound admission and wait; protect database and CLI recovery capacity |

## 10. Security, privacy and operational controls

Default deny, server-side authorization, TLS, secret rotation, environment isolation, bounded input, protected backups and privileged audit. Stronger operator authentication and separate permissions; no manual force-match or rights bypass. Record actor/action/target/time/result/correlation for privileged changes. No provider keys, raw feedback, holdings, trade outcomes or sensitive payloads in telemetry. Separate private feedback from analytics; approved pseudonymous identifiers and consent as applicable. Protect account deletion and rights obligations across restore. Detailed auth, threat model, network policies and retention follow SECURITY and later compliance artifacts. No external AI transfer of production data in beta; development tooling is separately isolated. No unapproved third-party processor or public raw provider API.

## 11. Observability and capacity

Trace ingestion attempt -> canonical revision -> manifest/work -> evaluation -> event revision -> publication with correlation identifiers. Measure endpoint usability separately from HTTP success, quota reservations/remaining, queue age, retry counts, unavailable reasons, coverage, freshness, provenance completeness, evaluation commit lag and publication lag separately. Measure user read latency, successful rendering, availability, storage, compute and cash spend. Unknown intervals are not success. Candidate NFR targets (not SLA): stored core read p95 <=500 ms; mobile p75 LCP <=2.5 s; monthly core availability >=99.5%; p95 validated-input-to-evaluation/publication <=15 minutes with separate measurements; RPO <=24h and safe RTO <=8h; load headroom 1.5x approved peak and 60-minute sustained peak test. Actual capacity envelope and budget require approval. Scale API or worker roles only after measuring bottlenecks; increase database capacity/index efficiency before unnecessary service extraction. Any extraction must preserve transactional invariants or prove equivalent recovery and fencing. Distinguish Caddy ingress, RoadRunner HTTP pool and CLI queue/scheduler metrics: pool wait, active/idle workers, RSS, recycling, crashes, connection pressure, TLS renewal and drain outcomes. No actor data in metrics labels. No measured performance or cost claims.

## 12. Alternatives and tradeoffs

| Alternative | Disposition |
|---|---|
| Single synchronous web process | Rejected as baseline: provider latency and long jobs couple user requests to ingestion |
| Modular monolith plus workers | Retained: manageable deployment and shared consistency; discipline and resource isolation required |
| PHP-FPM / FrankenPHP | Contingency only; owner review required if RoadRunner fails |
| Swoole / ReactPHP | Outside preferred baseline |
| Microservices from day one | Deferred: additional network failures, distributed consistency and operational overhead without measured need |
| Browser-to-provider | Rejected: credentials, quota, rights and evidence bypass |
| Queue/cache as sole authority | Rejected: durable recovery and current visibility cannot depend on ephemeral transport |

## 13. Traceability and subsequent architecture artifacts

ARCH-001/002/003 support FR-023–025, BR-08/09/14/15, NFR-008/009/023; ARCH-004 supports NFR-002/017/036 and QTA controls; ARCH-005 supports B01–B05 and NFR-011/013/019/020; ARCH-006 supports NFR-001–005/024/025; ARCH-007 supports NFR-014–016/021/022/034; ARCH-008 supports NFR-006/007/037 and lifecycle holds. These are architecture mappings, not executed verification.

029 TECH_STACK: verify selected Marko/PHP stack, package compatibility, runtime, cache, mail, numeric library, hosting candidates and version policy. 030 DATABASE_DESIGN: physical schemas, constraints, numeric representation, transaction/fencing and retention design. 031 API_DESIGN: bounded contracts, auth, errors, pagination and visibility. 032 BACKGROUND_JOBS: scheduling, claims, retry, outbox, reconciliation and priority. 033 SECURITY: threat model, auth, network, secrets, audit and recovery. No physical schema, endpoint list or job timing is finalized here.

## 14. Proposed acceptance fixtures (not executed)

| ID | Scenario | Expected result |
|---|---|---|
| ARCH-T01 | Browser requests provider directly | No credentials or direct integration |
| ARCH-T02 | 100 users view same instrument | Shared stored reads; no per-user upstream fanout |
| ARCH-T03 | Unknown quota window | Normal dispatch blocked |
| ARCH-T04 | Concurrent reservations | All windows admitted atomically |
| ARCH-T05 | Ambiguous timeout | Conservative consumption |
| ARCH-T06 | Commit then crash before handoff | Reconciliation recovers intent |
| ARCH-T07 | Duplicate job delivery | One authoritative effect |
| ARCH-T08 | Queue loss | Recover work from durable authority |
| ARCH-T09 | Correction races stale worker | Old generation rejected |
| ARCH-T10 | Delayed publication after retraction | No resurrection |
| ARCH-T11 | Cache contains invalidated evidence | Current gate blocks read |
| ARCH-T12 | Two independent holds, one resolved | Other hold persists |
| ARCH-T13 | Missing required candle | Unavailable; denominator retained |
| ARCH-T14 | Exact threshold equality | Valid nonmatch |
| ARCH-T15 | Tied historical extrema | All tied sessions chronological |
| ARCH-T16 | Stats 502 | B0 independent |
| ARCH-T17 | Hidden EMA in chart library | Reject dependency behavior |
| ARCH-T18 | Missing quote in Pulse | Disclose subset; not unchanged |
| ARCH-T19 | Cross-account watchlist | Deny |
| ARCH-T20 | Operator attempts force-match | Deny and audit |
| ARCH-T21 | Rights revoked during pagination | Invalidate affected snapshot |
| ARCH-T22 | Restored deleted account or retracted event | Reconcile before serving |
| ARCH-T23 | Database authority unavailable | Fail closed for affected output |
| ARCH-T24 | Optional work competes with critical recovery | Protect recovery capacity |
| ARCH-T25 | Late historical event | Original session determines order |
| ARCH-T26 | Telemetry contains secret/raw feedback | Block and contain |
| ARCH-T27 | External AI transfer in beta | Block |
| ARCH-T28 | Historical study requested in B0 | Deferred; no new workload |
| ARCH-T29 | M00 or M01 not accepted | No production implementation |
| ARCH-T30 | M01 accepted but external rights unresolved | No external release |
| ARCH-T31 | Reinstatement after valid match | Same identity, corrected revision |
| ARCH-T32 | Competing rule versions | One active selection slot |

## 15. Marko package architecture and selected refinements

Source basis: official [introduction](https://marko.build/docs/getting-started/introduction/), [package inventory](https://github.com/marko-php/marko#packages), [DevAI](https://marko.build/docs/packages/devai/) and [encryption](https://marko.build/docs/packages/encryption/), reviewed 2026-12-13. Package availability is documented, not installed or tested. The repository describes active pre-1.0 development and PHP 8.6+ / Composer 2.x requirements. Verify actual tagged release, PHP availability, extensions, lockfile resolution and licenses before implementation; no unsupported runtime workaround.

| Selection | Architecture disposition |
|---|---|
| R01–04 | Marko PHP, Inertia React/TypeScript/Vite, one modular application, native Composer modules |
| R05–08 | PostgreSQL, database queue, scheduler, optional Redis cache |
| R09–10 | Marko API resources, authentication and authorization; application policies still required |
| R11–12 | Tailwind CSS, shadcn/ui, Lightweight Charts; render only approved observations |
| R13–14 | Separate web/worker/scheduler roles, Compose candidate |
| R15–17 | Pure condition engine, compatibility gate, ADR-001 and M00/M01 unchanged |

Package names below use the `marko/` prefix. Required capabilities do not imply every listed package is a direct Composer dependency; resolve transitive dependencies in 029.

| Capability | Package candidates | Boundary |
|---|---|---|
| Foundation | core, config, env, routing, cli | Native discovery, explicit bindings |
| Web | inertia, inertia-react, vite, view | Shared use cases, no duplicate backend |
| HTTP runtime adapter | roadrunner | Candidate; verify tagged integration and request reset |
| API | api, validation, validation-database, pagination | Explicit allowlisted resources and bounded queries |
| Storage | database, database-pgsql | Reviewed migrations, transactions, exact numerics |
| Work | queue, queue-database, scheduler, clock | Durable intent and fencing independent of driver |
| Cache | cache, cache-redis, redis; cache-array for tests | Optional acceleration, never authority |
| Identity | authentication, authentication-database, authorization, hashing, session, session-database, security, ratelimiter | Verify guard and policy integration |
| Admin | admin, admin-auth, admin-api, admin-panel; compatible Latte or Twig adapter | Restricted console; UI adapter selection deferred |
| Protection | encryption, encryption-openssl | Field-level authenticated encryption |
| Mail | mail, mail-smtp, mail-log (development only) | Transactional account mail; approved processor |
| Notifications | notification, notification-database | Candidate account inbox, not market alerts |
| Provider | http, http-guzzle | Central quota and rights boundary |
| Diagnostics | errors, errors-simple, errors-advanced (development only), log, log-stream, health | Safe errors and structured redacted logs |
| Localization | translation, translation-file | Indonesian UI, English engineering |
| Backups | filesystem, filesystem-s3 or approved equivalent | Isolated authorized storage |
| Development | devai, mcp, lsp, codeindexer, docs-fts, testing, debugbar | Dev/test only; resolve dependencies |

Full framework metapackage versus selective packages, admin templates, SMTP provider, rate-limit storage and exact versions remain open. RoadRunner + Caddy is preferred; `marko/roadrunner` is an integration candidate pending RR-C01–08. Queue-redis, realtime broadcasting, page caching, read replicas and token API authentication are not required initially. No package claim substitutes for application acceptance tests.

## 16. Module structure and dependency discipline

Proposed native layout (not generated code):

```text
seeknail/
  app/
    identity/  instrument/  provider/  market-data/
    condition-engine/  event-lifecycle/  research/
    watchlist/  feedback/  operations/  telemetry/
    web/  admin/  account-mail/
  modules/  vendor/  config/  public/  tests/  docs/  deploy/
  composer.json  composer.lock  package.json  vite.config.ts
```

Each app module declares Composer autoloading and Marko module metadata; exact skeleton paths and frontend asset placement verified in 029. The eleven domain ownership boundaries in section 5 remain; web/admin/account-mail are delivery or supporting adapters, not additional autonomous domains. Controllers and jobs invoke application services; domain owns invariants; infrastructure implements contracts. Condition engine is plain PHP with exact decimal primitives and no Marko, HTTP, ORM, cache or AI dependency. Do not use PHP floats for detection or silently convert provider JSON decimals through binary floating point. Verify exact lexical parsing, arbitrary precision and NUM-BASIC-v1 representation in 029/030.

Marko module precedence and interception are powerful but risky: review all preferences, plugins, observers and bindings that touch authorization, quotas, evidence, numeric processing or publication. No override may weaken invariants. Observers are not a substitute for durable transaction handoff. No vendor edits; pin dependencies and test effective runtime wiring. Use explicit interfaces where boundaries justify them, not generic repositories everywhere.

## 17. Administrator login and configuration

Dedicated admin guard/session context and login route, no public admin registration, separately provisioned operator identities, mandatory MFA capability and least privilege. Candidate roles: user support, content/config editor, data operator, security administrator; final matrix in SECURITY. User management permits authorized account status, session revocation and privacy workflows, not unrestricted impersonation or PII exports. Mask PII by default; sensitive reveal requires specific permission, reason and audit. No plaintext passwords or secrets displayed.

Manage public content, beta registration controls, supported universe configuration, approved operational schedules, feature flags and data health through validated versioned settings. Changes to rights, quota, rules, scope, activation or publication require appropriate evidence and approval; no arbitrary PHP/SQL/config execution, no direct edits to canonical candles/events, no force-match. Secrets are write-only references or encrypted values; separate deployment-only configuration. Record actor, reason, redacted before/after, version, time and outcome. Apply configuration atomically with generation invalidation where relevant; rollback cannot restore revoked rights or obsolete quota. Separate admin API policy from public API and require CSRF for cookie-authenticated mutations. Admin package is a foundation, not an assertion that these workflows exist out of box.

## 18. Redis cache and read integrity

Optional Compose Redis profile, preferred cache driver when enabled. PostgreSQL remains authority for sessions, jobs, quotas, permissions, rights, revisions and publication. Cache public reference data and authorized read fragments only with bounded TTL, versioned keys and current authority checks; no private full-page caching initially. Never cache decrypted PII, tokens or provider secrets. Rights/hold changes invalidate affected entries; TTL alone is insufficient. If Redis fails, bounded database reads or safe degradation; no upstream fanout, no rate-limit bypass. Security-critical rate limiting must retain safe enforcement or fail closed. Private network, authentication, memory limits, eviction monitoring and environment separation. Cache can be flushed without loss of durable work. No Redis queue migration without separate review.

## 19. Encryption and personal information

Official encryption docs describe an interface and OpenSSL AES-256-GCM driver, associated data, key rotation and encrypted entity columns. Adopt authenticated field encryption for sensitive PII and stored protected configuration, subject to selected release verification. Minimize collection; classify fields before schema design. Encrypt email/name where retained and sensitive, private feedback and stored credentials as applicable. Passwords use adaptive one-way hashing, never reversible encryption. Verification/reset tokens stored as hashes, short-lived and single-use. For encrypted email lookup/uniqueness, evaluate normalized keyed blind index with separate key and collision/rotation handling; never deterministic plaintext hash as a privacy substitute. No raw PII in indexes, queue payloads, logs or telemetry.

Keys outside database and image, restricted access, separate environment/purpose keys, rotation with version tracking and verified re-encryption. Bind ciphertext to field/record context where supported; verify AAD fallback disabled for new data. Fail closed on tampering or missing keys. Review automatic entity hydration to avoid accidental plaintext serialization. TLS in transit; encrypted backups and separate recoverable keys; deletion and retention obligations survive restore. Encryption is not legal compliance by itself. Exact fields, key storage, rotation and retention follow 030/033.

## 20. Account email and notification lifecycle

Owner requests verification, welcome and account notifications. Treat as transactional identity support under FR-016/028, not ALT-004 market email delivery (still future). Proposed flow: registration commits account and durable verification intent; worker sends approved localized email through SMTP; token verification atomically marks account verified; welcome intent once per account after verification; password reset and security notices use minimal data. Resend throttled, expiry and single-use tokens, generic responses to prevent enumeration. Define access before verification and metric semantics in requirements reconciliation; do not silently change registration_completed or cohort definitions.

Use durable notification intent with idempotency key, bounded retry, delivery attempt status and suppression for deleted/disabled accounts as applicable. SMTP acceptance is not proof of inbox delivery; ambiguous send can duplicate, no exactly-once promise. Do not roll back account creation on SMTP outage; provide safe resend and operational visibility. Mail queue isolated from market recovery. Never log verification URLs or reset tokens; development mail uses synthetic addresses and safe sink. Verify sender domain SPF/DKIM/DMARC, TLS, processor terms, privacy and cost before release. No promotional mail, market recommendations or market alerts by default. In-app account notifications candidate only; no new market notification entitlement.

## 21. Errors, logs and development AI

Production errors use safe localized messages and stable correlation IDs; no stack traces, SQL, upstream raw bodies, tokens or PII. Detailed development errors only in isolated environment. PSR-3 structured stdout/stderr logging via log-stream candidate; bounded retention, access control, rotation and redaction before emission. Separate privileged audit from operational logs and product telemetry. Log severity, component, correlation, job generation, sanitized error category and outcome; monitor queue lag, mail failure, cache hit/eviction, DB saturation and health. Public health endpoints disclose minimal readiness; detailed diagnostics restricted. Logging failure must not silently bypass required audit or authorization.

DevAI is development-only: official docs describe installing agent guidance, MCP/LSP and documentation indexing. Candidate `marko/devai` and `marko/docs-fts` as development dependencies; no installation now. Review generated agent configuration, skills and tool permissions; restrict agents to source/docs and synthetic fixtures. No production credentials, database access, customer PII, licensed raw market data or external AI transfer. Human review of generated changes, dependency/security checks and deterministic tests; no agent approval of gates or deployment. Exclude dev tooling and debug endpoints from production image. Product AI remains deferred under ADR-001.

## 22. Compatibility, recovery and cross-document impact

Before selecting versions, verify RR-C01–08, PHP CLI runtime/extensions, Composer resolution, supported Marko release, package licenses, admin guard isolation, encrypted columns and rotation, PostgreSQL numeric parsing, transaction/job atomicity, queue crash recovery, scheduler fencing, Inertia/REST serialization, SMTP and cache outage behavior. Pin lockfiles and image digests, review migration SQL, test upgrades and rollback; no automatic vendor upgrade in production. If framework cannot meet invariant, stop and propose a reviewed adapter or architecture change. No silent downgrade of requirements.

Recovery order: maintenance/hold; restore durable DB and keys; reconcile current rights, deletion obligations, quota and config authority from independently retained evidence; reconcile canonical revisions, manifests and holds; invalidate stale claims; recover jobs and clear cache; verify integrity and permissions; explicit authorized restoration. If post-backup authority cannot be reconstructed, keep affected scope withheld. No assumed quota refund or restored permission.

Historical v0.2.0 scan of 27 active numbered documents (24 revised, vision, lifecycle and historical studies) for Gin, Golang, Go/, Next.js, Asynq, River, pgx, sqlc, Goose, Redis and Go backend found no matching lines using the recorded case-insensitive word-boundary search. This is not exhaustive semantic reconciliation. Original 028 contains superseded Go/Next.js candidates; retain its bytes. FR-016 and PRD-016 cover secure account access but do not specify verification/welcome; FR-026/027 cover operational admin, not full user/config management. FEATURE_MATRIX ALT-004 remains future market email delivery. Record owner-requested account/admin refinements as scope clarifications pending targeted requirement/feature/metrics reconciliation before M00 acceptance; do not silently modify approved documents. No B0 event or ADR change. 

## 23. Additional acceptance fixtures (not executed)

| ID | Scenario | Expected result |
|---|---|---|
| ARCH-T33 | Marko plugin bypasses policy | Reject wiring/release |
| ARCH-T34 | Public session accesses admin | Deny and audit |
| ARCH-T35 | Admin edits rule or rights without approval | Deny; no activation |
| ARCH-T36 | Admin reads sensitive user field | Mask unless separately authorized and audited |
| ARCH-T37 | Redis unavailable | Bounded safe fallback, no upstream fanout |
| ARCH-T38 | Redis contains stale event | Current authority blocks output |
| ARCH-T39 | Ciphertext tampered or wrong context | Fail closed |
| ARCH-T40 | Key rotation interrupted | Recover safely; no plaintext fallback |
| ARCH-T41 | Encrypted email duplicate | Enforce verified uniqueness without plaintext leak |
| ARCH-T42 | Verification token replay | Deny; no duplicate welcome intent |
| ARCH-T43 | SMTP timeout after acceptance | Record ambiguity, bounded retry, no exactly-once claim |
| ARCH-T44 | Mail backlog | Critical market recovery capacity preserved |
| ARCH-T45 | Production exception contains secret | Redact; generic response |
| ARCH-T46 | DevAI attempts production access | Deny; no transfer |
| ARCH-T47 | PHP float changes strict boundary | Reject implementation |
| ARCH-T48 | Scheduler replicas race | One authoritative scheduled intent |
| ARCH-T49 | Inertia and REST same protected resource | Same policy and evidence visibility |
| ARCH-T50 | Restore obsolete config or key | Hold until current authority reconciled |
| ARCH-T51 | Unsupported PHP/package combination | Block implementation selection |
| ARCH-T52 | Account mail confused with market alerts | No market notification activation |

## 24. Runtime acceptance fixtures (not executed)

Original ARCH-T01–52 remain unchanged. Additional proposed architecture fixtures complement DEP-T37–46 and do not replace them.

| ID | Scenario | Expected result |
|---|---|---|
| ARCH-T53 | Same web worker serves user A, then user B, then anonymous request | No actor, session, locale or protected response leakage |
| ARCH-T54 | Request exception leaves transaction open | Rollback and verified cleanup; unsafe worker not reused |
| ARCH-T55 | Rights or admin permission revoked between requests | Current authority enforced; no stale cached permission |
| ARCH-T56 | Direct access to RoadRunner RPC or spoofed forwarding headers | Deny management access and reject untrusted identity |
| ARCH-T57 | HTTP pool saturates while CLI recovery runs | Bounded wait and preserved critical capacity |
| ARCH-T58 | Web worker recycling or crash during request | Safe replacement; no duplicate durable mutation or stale authority |
| ARCH-T59 | Deployment interrupts HTTP drain and CLI work | Separate shutdown semantics; durable claims and fencing preserved |
| ARCH-T60 | Adapter incompatible or image differs from tested release | Hold promotion; no automatic runtime switch |

## 25. Reconciliation and approval

RR-R01 addressed by this draft, pending owner approval and final dependency audit. RR-R02 TECH_STACK, RR-R03 SECURITY, RR-R04 DEVELOPMENT_GUIDELINES and RR-R05 TESTING_STRATEGY require separate targeted revisions. RR-R06 BACKGROUND_JOBS and RR-R07 API_DESIGN/NFR require compatibility review; amend only if necessary. FRK-R01–07 superseded, historical versions retained. No other artifact changed. OBSERVABILITY and AGENTS must incorporate persistent runtime boundaries; future decision log/ADR records selection without amending ADR-001.

Carry all existing reconciliation obligations: CP-RC01 PRD/FR-016/017 verification, welcome, account privacy and homepage entry, feature matrix/journeys/metrics; CP-RC02 PRD/FR-026/027 admin/config/incident permissions, audit and API action mappings including 409/412/428; CP-RC03 canonical instrument route and navbar-only search; CP-RC04 guest research/feedback, capacity, privacy and retention; CP-RC05 brand v0.4.0 production assets, trademark/font rights and accessibility; CP-RC06 legal/licensing/AI/disclaimer evidence and M01; CP-RC07 runtime/security/recovery and final M00 audit. Preserve IA/DS/PS/WF obligations and ADR audit A01–A04. No scope or API contract change; no new financial formulas, provider permissions or product AI activation.

Retain ARCH-001–008, R01–17, eleven domain modules, all 52 original fixtures and eight additional proposed fixtures (60 total, NOT RUN). Owner-approved runtime direction is conditional, not operational acceptance. New fixture inventory and detailed architectural reset/ingress controls await approval. Exact package versions, host, SMTP, budget, schema, permissions, retention and performance remain unresolved. Historical source references retained; no new upstream research or compatibility verification performed. M00 in progress, M01 open; both plus explicit owner authorization required before production implementation. Separate external release gates intact. No live provider calls, installs, code, provisioning, tests or legal review performed. Original v0.1.0 SHA-256: `28fdfa95ab0811d593cb139610f844ebc0441ba1f936a69338bd20f7918ae375`. Preserved v0.2.0 SHA-256: `1e1b699111ee9c033edb96409d3022c11d8c08dd9ced11a3071570e61ef87f57`. Next: TECH_STACK v0.2.0 only after owner approval of this revision.
