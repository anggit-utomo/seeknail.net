---
project: Seeknail
document: TECH_STACK
artifact: 029
version: 0.2.0
status: draft
last_updated: 2026-12-13
dependencies:
  SYSTEM_ARCHITECTURE: 0.3.0
  DEPLOYMENT: 0.3.0
  COMPLIANCE_POLICY: 0.1.0
  TESTING_STRATEGY: 0.1.0
  ADR-001: 1.0.0
  ADR-001_RECONCILIATION_AUDIT: 0.1.0
  INDICATOR_SPEC: 0.2.0
  FUNCTIONAL_REQUIREMENTS: 0.2.0
  NON_FUNCTIONAL_REQUIREMENTS: 0.2.0
  DATA_DICTIONARY: 0.2.0
  API_QUOTA_STRATEGY: 0.2.0
  EVENT_LIFECYCLE: 0.1.0
---
# Seeknail — Technology Stack

**Find patterns, not predictions.** | seeknail.net

## 1. Authority and status

Artifact 029 follows owner approval of architecture 028 v0.3.0, R01–R17 and its additional safeguards, and deployment 045 v0.3.0. RR-R01 is accepted at documentation level; this draft addresses RR-R02. RoadRunner + Caddy supersedes PHP-FPM and FrankenPHP preferences. Technology families are selected; exact release lock, compatibility and operational acceptance are pending. This is documentation, not a Composer manifest or authorization to implement. M00 remains in progress, M01 open; both and explicit owner authorization precede production implementation. Separately authorized bounded feasibility work may overlap documentation. External release retains independent legal, rights, security, recovery and acceptance gates.

## 2. Selected baseline

| ID | Layer | Selection | Status |
|---|---|---|---|
| TS-001 | Backend | PHP / Marko.build modular monolith | Selected family; release pending |
| TS-002 | Web | Inertia React, TypeScript, Vite | Selected; peer dependencies pending |
| TS-003 | UI | Tailwind CSS, shadcn/ui | Selected; component compatibility pending |
| TS-004 | Charts | Lightweight Charts | Selected; license/attribution and integration review |
| TS-005 | Database | PostgreSQL, Marko database-pgsql | Selected; major version pending |
| TS-006 | Queue | Marko database queue | Selected; transactional behavior unverified |
| TS-007 | Schedule | Marko scheduler and clock | Selected; fencing required |
| TS-008 | Cache | Marko Redis driver, optional Redis Compose profile | Selected support, optional runtime |
| TS-009 | Security | Marko authentication, authorization, hashing, encryption | Selected; security validation pending |
| TS-010 | Admin | Marko admin suite, separate guard | Selected; renderer pending |
| TS-011 | Mail | Marko SMTP, durable account-mail intent | Selected; processor pending |
| TS-012 | Observability | Marko errors, PSR-3 stream logs, health | Selected |
| TS-013 | Development | Marko DevAI, MCP/LSP, Pest candidate | Selected development capability |
| TS-014 | Deployment | Docker Compose, Caddy, RoadRunner persistent PHP CLI HTTP pool, separate CLI job roles | Owner-selected runtime direction; exact releases and host pending |
| TS-015 | Arithmetic | Framework-independent exact decimal/rational primitives | Required; implementation library pending |

No Go/Gin, Next.js, separate frontend service, mandatory Redis queue, product AI, billing, realtime bus or independent indicator engine in initial baseline.

## 3. Release evidence and compatibility decision

Evidence reviewed 2026-12-13: official introduction and GitHub package inventory describe PHP 8.6+ and Composer 2.x. Published Packagist metadata for marko/api 0.16.1 requires PHP ^8.5.13 and core, pagination, routing exactly 0.16.1. marko/authorization 0.16.1 requires PHP ^8.5.13 and authentication, config, core, routing exactly 0.16.1. Both list Pest ^5.3 in their own development dependencies. Older framework 0.11.0 metadata requires ^8.5 and aligned core packages; this is historical evidence, not a recommended downgrade. PHP ^8.5.13 permits compatible 8.x releases from 8.5.13, but does not prove all packages or extensions work on those releases. Repository head documentation is not a tagged release contract.

Candidate: investigate coherent Marko 0.16.1 release with a supported PHP version satisfying the complete resolved graph; PHP 8.5.13+ within the 8.5 line is a candidate only, as is 8.6 if available and supported. No exact version is approved here. Do not use dev-develop, arbitrary mixed tags, ignore-platform-reqs or fake platform settings to bypass compatibility. No full Composer resolution or runtime tests performed. Composer and Docker were not found on the inspected PATH; no installation attempted. Package metadata review is partial, not a complete compatibility certification.

## 4. Package capability inventory

All names below use marko/ prefix. Required capability does not mean every contract package must be a direct dependency: resolve transitive graph and record direct roots at validation. Inventory is based on official repository/docs and approved architecture; individual manifests other than the evidence in section 3 remain unverified.

| Capability | Package candidates | Profile / boundary |
|---|---|---|
| Foundation | core, config, env, routing, cli, framework | Production; choose metapackage or explicit roots, not redundant pins |
| Persistence | database, database-pgsql | Production; review migration SQL and numeric hydration |
| Web | inertia, inertia-react, vite, view | Production integration; no mandatory SSR |
| API | api, pagination, validation, validation-database | Production; explicit resource allowlists |
| Sessions | session, session-database | Production; durable session revocation |
| Identity | authentication, authentication-database, hashing | Production; verify recovery and remember-me behavior |
| MFA | authentication-two-factor | Candidate required admin capability; verify admin guard integration |
| Policies | authorization, security, ratelimiter | Production; deny by default, CSRF and rate limit tests |
| Admin | admin, admin-auth, admin-api, admin-panel | Production; isolated management policies |
| Admin renderer | admin-panel-latte or admin-panel-twig, corresponding view driver | Candidate; select one after verifying dependencies; no assumption React admin is supplied |
| Encryption | encryption, encryption-openssl | Production; authenticated encryption, key rotation |
| Jobs | queue, queue-database | Production; durable PostgreSQL transport |
| Schedule | scheduler, clock | Production; durable claims outside scheduler convenience API |
| Cache | cache, cache-redis, redis | Optional production profile; no authority |
| Mail | mail, mail-smtp | Production account mail; SMTP processor approval pending |
| Notifications | notification, notification-database | Candidate account notification support; no market alerts |
| HTTP | http, http-guzzle | Production provider gateway only |
| Errors | errors, errors-simple | Production safe error mapping |
| Logging | log, log-stream, health | Production redacted diagnostics |
| Localization | translation, translation-file | Production Indonesian public UI |
| Backups | filesystem, filesystem-s3 | Optional adapter; independent backup mechanism required |
| Development | devai, docs-fts, mcp, lsp, codeindexer | Development only; verify transitive dependencies |
| Testing | testing, cache-array, mail-log, errors-advanced, debugbar, devserver | Development/test only; no production debug routes |
| Runtime | roadrunner | Preferred integration candidate; exact tagged manifest and protocol unverified |

Defer queue-redis, queue-rabbitmq, database-readwrite, broadcasting, pubsub, SSE, page-cache, external search and token authentication for future external clients unless separately justified. No mandatory CORS package for same-origin delivery; verify actual middleware needs. Development sync queue may support unit tests but cannot substitute for PostgreSQL integration tests.

## 5. PHP runtime and dependency policy

Prefer a supported PHP minor and pinned patch with reproducible image digest. Verify Composer 2, PDO/pgsql, OpenSSL, JSON, mbstring, required hashing and runtime extensions against resolved manifests; Redis client/extension depends on selected driver. Exact arithmetic candidates BCMath or an audited arbitrary-precision decimal library (e.g. brick/math); no selection until precision tests. Check any required GMP, intl, curl, pcntl and process extensions against chosen libraries and worker runtime rather than assuming mandatory. Record PHP CLI and RoadRunner worker parity, extension versions and architecture (arm64 local, target VPS architecture to verify). Use lockfiles, explicit production no-dev install, dependency audit, SBOM/license review and reproducible builds. Review updates in staging; no unattended major/minor upgrades. Pin Node and package manager with frontend lockfile; Node build-only unless SSR separately approved.

## 6. Frontend and API

Inertia serves page props and navigation from Marko; REST serves bounded charts, search and interactive queries. Shared application services enforce identical authorization, rights, evidence and correction holds. No duplicated financial logic in React. Select React, TypeScript, Vite, Inertia client, Tailwind and shadcn versions after peer-dependency resolution; shadcn components are reviewed application source, not an assumed monolithic runtime dependency. Use Lightweight Charts for display only, no indicator plugins or hidden calculations. Serialize exact values as decimal strings where needed; conversion to chart coordinates is display-only and must not affect decisions. Accessible Indonesian labels, freshness, missing values, evidence and neutral ordering. Same-origin secure cookies and CSRF; no broad public API or mobile tokens in B0. Verify chart attribution and license at selected version.

## 7. PostgreSQL and exact numeric processing

PostgreSQL is authority for observations, revisions, manifests, publication, quota ledger, users, sessions, jobs, configuration and audit. Select supported major and driver after testing NUMERIC round-trip, transaction isolation, row locks, unique constraints and migration rollback/forward recovery. Review generated entity migration SQL; do not auto-run destructive migrations. Store UTC instants and explicit Asia/Jakarta session identity; calendar verified separately. Separate API, worker, scheduler and maintenance connection budgets; reserve recovery capacity. No read replica initially. Schema and index design follow artifact 030.

NUM-BASIC-v1: preserve decimal lexemes from provider JSON before any binary float conversion; standard PHP json_decode alone is insufficient for arbitrary decimal precision. Verify exact parser and arithmetic adapter, reject unsupported ranges rather than truncate. Exact sums, extrema, comparisons and products; volume rule 20V > 2S with S positive; preserve rational operands for division, 34 significant digits half-even only for derived representation. Price close strictly exceeds prior 20 maximum high or falls below minimum low; equality not matched. Require 21 compatible completed eligible bars, no gap filling. All tied extrema sessions retained. B1 only verified provider values, disabled by default. No local RSI/EMA/MACD, proprietary scores, AI fallback or chart-derived detection. Condition engine plain PHP, no Marko/ORM/network/cache dependency. Provider-equivalent source change requires approved method version.

## 8. Queue, scheduling and provider boundary

Separate web, worker and scheduler roles from same release. PostgreSQL queue initially; verify reservation, expired claim recovery, retry, failure persistence, worker shutdown and concurrent execution on selected tag. Use transactional job insertion only if demonstrated on same transaction; otherwise durable outbox and reconciler. At-least-once transport, idempotent authoritative effects, generation fencing and stale publication rejection. Scheduler duplicates must not duplicate logical intents. Freeze expected manifest before evaluation; missing/failed remain denominator. Corrections own and next 20 eligible sessions for B0, adjacent and wider provider revisions for enabled B1; no recursive replay. Isolate recovery, collection, evaluation, publication and account mail concurrency. Provider gateway exclusively admits requests against verified rights, all quota windows and budget; unknown quota blocks normal dispatch. No per-user upstream fanout or timeout refund. M01 remains open.

## 9. Redis profile

Use optional private Redis service with authentication, memory limits, bounded TTL, versioned cache keys and eviction monitoring. Cache authorized reference/read fragments only; current authority checked before output, invalidation on rights or publication hold. No decrypted PII, secrets or tokens in cache; no private full-page cache. PostgreSQL remains authority for sessions, jobs, quota and permissions. Redis outage permits bounded DB fallback or safe degradation; rate-limit enforcement cannot fail open. Flush must not lose durable work. Queue migration requires separate approval.

## 10. Identity, admin and encryption

Separate admin login, guard/session context, no public admin registration, mandatory MFA capability and least privilege. Verify Marko admin integration rather than assume built-in workflows. Manage users, session revocation, privacy requests, public content and versioned approved configuration; mask PII, audit sensitive reveal and privileged mutations. No arbitrary SQL/PHP, canonical price edits, forced matches, secret display or rights/quota bypass. Separate deployment secrets from admin-editable settings. Same policy on admin API and UI.

Marko encryption docs describe OpenSSL authenticated encryption, encrypted columns and rotation; verify selected tag and AAD behavior. Encrypt sensitive email/name where retained, private feedback and protected configuration. Passwords adaptive one-way hashes; verification/reset tokens hashed, expiring and single-use. Evaluate keyed normalized email blind index with separate key, uniqueness and rotation; no plaintext index or deterministic unkeyed hash. Keys outside image/database, environment separation, versioned rotation, recoverable encrypted backups, tamper failure closed. Prevent plaintext hydration leakage into API, jobs, cache and logs. Exact fields, retention and key management in schema/security artifacts. Encryption alone is not compliance.

## 11. Account mail

SMTP driver and durable account-mail intents. Verification after registration; welcome once logically after successful verification; reset and security notices minimal and localized. Throttle resend, prevent enumeration, suppress as appropriate for deleted/disabled accounts. Queue references rather than raw PII or tokens where possible; secure short-lived delivery material if necessary. SMTP acceptance not inbox delivery; ambiguous timeout can duplicate, bounded retry and recorded outcome. Account creation not rolled back for SMTP outage. Development sink with synthetic addresses, no real sends. Verify TLS, SPF/DKIM/DMARC, processor privacy terms and budget. No marketing or market alerts. Access before verification and metrics semantics require reconciliation.

## 12. Error handling, logs and health

Production safe localized error messages, stable correlation IDs, no stack traces/SQL/raw upstream bodies. Structured PSR-3 stdout/stderr, redaction before emission, retention and rotation, restricted access. Separate privileged audit records from diagnostics and pseudonymous product telemetry. Monitor queue lag, DB saturation, cache evictions, mail failures, quota and publication integrity. Public health minimal; internal readiness checks dependency and safe authority state. Debugbar and advanced errors development-only. Audit failure cannot silently permit privileged changes.

## 13. DevAI and testing

Marko DevAI is development-only, with MCP/LSP and documentation search candidates. Review generated agent config and permissions; source/docs and synthetic fixtures only. No production DB, secrets, PII or unauthorized provider data; no external transfer, gate approval or deployment by agent. Exclude dev tools from production. Official DevAI docs are capability evidence, not proof selected release installs. Candidate Pest version must match resolved Marko testing package and PHP. Unit tests pure evaluator; integration tests real PostgreSQL, optional Redis, mail sink and fake provider; browser tests candidate Playwright, verify version. Frontend typecheck, lint, accessibility and contract tests. No live provider tests without separate authorization. No test execution in this artifact.

## 14. Runtime and deployment decision

RoadRunner + Caddy is the owner-selected preferred web runtime, with persistent PHP CLI processes and mandatory request isolation. PHP-FPM and FrankenPHP are contingency candidates only; no automatic fallback. Swoole and ReactPHP are outside the baseline. Verify the tagged marko/roadrunner adapter and actual bootstrap/reset APIs; do not invent framework commands. Docker Compose single VPS candidate, private PostgreSQL/Redis, only ingress exposed, same immutable PHP CLI application image with pinned RoadRunner binary for web/worker/scheduler; separately pinned Caddy image. Separate web and CLI images require owner review, equivalent PHP semantics, common source and dependency locks, and tested release manifest. Off-host encrypted backups and independent authority evidence; restore keys, reconcile current rights/deletions/quota/config, revisions/manifests/holds, fence jobs, clear cache, validate before authorized reopening. No assumed high availability. 2 vCPU / 4 GiB / 80 GiB and two HTTP workers are illustrative evaluation candidates; host, SMTP vendor, budget, versions and actual limits remain open. Measure approved NFR targets, not claim achieved SLA: candidate p95 stored reads 500ms, mobile p75 LCP 2.5s, 99.5% availability, p95 15min input-ready evaluation/publication, RPO24h/RTO8h and 1.5x approved peak headroom and 60-minute soak at approved peak per NFR-015. Earlier wording conflating the two is not controlling; reconcile remaining discrepancies before capacity acceptance.

## 15. Compatibility validation register

| ID | Required evidence | Status |
|---|---|---|
| CV01 | Tagged release and complete Composer graph, platform checks | Partial metadata only |
| CV02 | PHP image/extension availability and supported patch | Open |
| CV03 | Frontend peer graph, build and chart attribution | Open |
| CV04 | PostgreSQL migrations, exact NUMERIC/JSON round-trip | Open |
| CV05 | Queue atomicity/outbox, crash recovery and fencing | Open |
| CV06 | Scheduler concurrency and timezone | Open |
| CV07 | Admin guard, MFA, session and CSRF isolation | Open |
| CV08 | Encryption, blind index, rotation and restore | Open |
| CV09 | Redis outage, invalidation and rate limits | Open |
| CV10 | SMTP sink, retry and suppression | Open |
| CV11 | Inertia/API parity and safe serialization | Open |
| CV12 | DevAI isolation, no-dev image and redaction | Open |
| CV13 | License, vulnerability, SBOM and upgrade review | Open |
| CV14 | RoadRunner/Caddy lifecycle, resource budget and recovery (RR-C01–08) | Open |

After separate authorization, resolve tagged skeleton and package manifests in isolated environment, capture Composer lock and platform report, audit dependencies, resolve frontend lock and build, run integration/negative tests, record exact versions and evidence, submit owner approval. Do not treat metadata-only checks as passing CV01. Failure blocks release selection; propose adapter or revised decision rather than weakening invariants.

## 16. Requirements reconciliation obligations

Preserve architecture 028 section 22 and all existing reconciliation obligations. CP-RC01–07, IA/DS/PS/WF reconciliation registers and ADR-001 audit A01–04 remain intact; no closure is implied. RR-R01 accepted at documentation level; RR-R02 addressed by this draft pending approval; RR-R03 SECURITY, RR-R04 DEVELOPMENT_GUIDELINES and RR-R05 TESTING_STRATEGY remain separate revisions. RR-R06 BACKGROUND_JOBS and RR-R07 API_DESIGN/NFR require compatibility review and amendments only if necessary. FRK-R01–07 superseded; historical versions retained. OBSERVABILITY and AGENTS must incorporate runtime boundaries. Record runtime selection in future decision log/ADR, without amending ADR-001. FR-016/PRD-016 account access does not explicitly define verification/welcome; reconcile access policy, resend/recovery, acceptance fixtures and registration_completed/cohort semantics. FR-026/027 operational admin does not fully define user management and website configuration; reconcile permissions, audit, versioned settings and scope. Update affected feature/requirements/metrics documents through owner-approved targeted amendments before M00 closure. FR-028 security/recovery remains intact. ALT-004 future market email delivery remains deferred. No silent scope expansion or changes to approved documents. Historical studies and product AI deferred. No B0 reduction.

## 17. Acceptance fixtures (not executed)

| ID | Scenario | Expected |
|---|---|---|
| TS-T01 | Mixed incompatible Marko tags | Resolution blocked |
| TS-T02 | PHP platform mismatch | No bypass; reject |
| TS-T03 | Unsupported frontend peers | Build selection blocked |
| TS-T04 | Decimal JSON loses precision | Reject adapter |
| TS-T05 | Exact volume equality | Not matched |
| TS-T06 | Zero baseline or missing bar | Unavailable |
| TS-T07 | Local RSI fallback | Prohibited |
| TS-T08 | Job commit interrupted | Recover durable intent |
| TS-T09 | Expired worker publishes | Fence and reject |
| TS-T10 | Scheduler duplicate | One logical intent |
| TS-T11 | Redis stale publication | Current authority blocks |
| TS-T12 | Redis outage | Bounded fallback or safe degradation |
| TS-T13 | Public session accesses admin | Deny and audit |
| TS-T14 | Admin bypasses rule/rights | Deny |
| TS-T15 | Tampered ciphertext | Fail closed |
| TS-T16 | Encrypted email duplicate | Verified uniqueness |
| TS-T17 | Rotation interrupted | Recover without plaintext fallback |
| TS-T18 | Verification replay | No duplicate welcome intent |
| TS-T19 | SMTP ambiguous timeout | Record ambiguity, bounded retry |
| TS-T20 | Mail backlog | Recovery capacity preserved |
| TS-T21 | Exception contains secret | Redact before emission |
| TS-T22 | DevAI production access | Deny |
| TS-T23 | Production image includes debug tools | Reject release |
| TS-T24 | Inertia/API policy mismatch | Reject release |
| TS-T25 | Restore obsolete rights | Hold affected output |
| TS-T26 | Unknown quota | No normal dispatch |
| TS-T27 | Unreconciled account/admin scope | M00 not accepted |
| TS-T28 | M01 open | No production implementation/release |

## 18. Sources and approval

Historical source evidence retained from v0.1.0 (not reverified in this revision):
- https://marko.build/docs/getting-started/introduction/
- https://github.com/marko-php/marko#packages
- https://marko.build/docs/packages/encryption/
- https://marko.build/docs/packages/devai/
- https://packagist.org/packages/marko/api (0.16.1 metadata)
- https://packagist.org/packages/marko/authorization (0.16.1 metadata)
- https://root.packagist.org/packages/marko/framework (historical 0.11.0 metadata)

Additional reference targets for future authorized verification (not fetched in this revision): https://marko.build/docs/packages/roadrunner/ ; https://packagist.org/packages/marko/roadrunner ; https://docs.roadrunner.dev/ ; https://caddyserver.com/docs/ .

These sources establish documented capabilities and limited release constraints, not full compatibility. No package installation, application code, provisioning, live API requests, legal review or acceptance tests. Provisional choices introduced here: coherent 0.16.1 investigation, PHP 8.5 candidate, RoadRunner + Caddy owner-selected direction, proposed verification matrix and additional fixtures, decimal library candidates, Pest and Playwright candidates, admin renderer selection deferred. Owner approval accepts technology direction and validation obligations, not exact versions or gate completion. Next targeted revision SECURITY v0.2.0 only after approval; M00/M01 remain intact.

## 19. RoadRunner release and protocol verification plan

No new package metadata has been retrieved for this revision. The previously recorded 0.16.1 API and authorization manifests do not establish a compatible marko/roadrunner release. Treat PHP 8.5.13+ within 8.5 or supported 8.6 as candidates, not resolved versions. RoadRunner is a Go binary dependency, not a new Go application or a change to the PHP domain architecture.

| Component | Evidence to capture before selection | Status |
|---|---|---|
| Marko skeleton and adapter | Tagged source, composer.json, adapter entry point, lifecycle/reset contract, supported HTTP features | Open |
| Composer graph | Direct roots, transitive packages, PHP and extension constraints, lock hash, platform check in actual image | CV01 partial only |
| PHP CLI | Supported patch, architecture, SAPI, ini, extensions, native libraries, signals, exact numeric behavior | Open |
| RoadRunner binary | Exact release, OS/CPU architecture, checksum/digest, provenance, license, selected plugins and config schema | Open |
| PHP protocol libraries | Resolved adapter dependencies, worker transport/framing and HTTP bridge compatibility with binary; verify actual manifests rather than assuming package names | Open |
| Caddy | Supported release, pinned digest, TLS storage, private upstream, forwarding policy and management exposure | Open |
| Application image | Base digest, source commit, Composer/frontend lock hashes, no-dev inventory, SBOM, build provenance | Open |
| CLI roles | Verified queue/scheduler commands, same release and extensions, signal handling, claims and fences | Open |

After separate authorization, inspect tagged manifests and release notes; resolve in a disposable environment without platform overrides; verify installed platform requirements; verify binary provenance and transport handshake; exercise HTTP and CLI entry points; run security, capacity and recovery suites; capture evidence and seek owner acceptance. Do not assume the historical adapter documentation or example configuration applies to the chosen binary. Verify streaming limitations against selected release; no B0 SSE or streaming requirement. No RoadRunner Jobs, KV or other plugin may replace authoritative Marko/PostgreSQL services without separate review.

## 20. Runtime lifecycle and compatibility crosswalk

Caddy alone exposes public HTTP/HTTPS, with durable protected certificate storage. RoadRunner HTTP, RPC/status and Caddy management interfaces are private or disabled as appropriate. Strip untrusted forwarding headers and trust only approved Caddy ingress; verify host/scheme, cookies, status/header preservation, body limits and deadlines. Static assets must match application release; no source, vendor, secrets or private storage exposure.

Each HTTP request establishes fresh actor/session, authorization, current rights and publication state, correlation ID and transaction context. Immutable configuration may be shared only with verified generation invalidation; no mutable actor-specific singleton, global or cached permission survives requests. Reset locale/timezone, request/response state, scoped services and DB transactions on success and exception. Roll back incomplete transactions; validate connection health and discard unsafe workers on cleanup failure. Verify same-process sequential actors and concurrent requests, including admin/user/anonymous, logout, rights revocation and configuration change. Recycling by request count and memory is defense in depth, never a substitute for cleanup. Exact reset hooks, thresholds and configuration keys remain unverified.

Bound HTTP pool admission, waiting time, request deadlines, aggregate RSS and DB connections; reserve recovery and CLI capacity. Measure contention with queue, scheduler and backup work. Verify crash replacement, graceful drain, bounded shutdown and stale generation fencing; do not equate HTTP worker recycling with job acknowledgement. No release until applicable controls pass. Failure holds promotion and requires owner-reviewed remediation or alternative.

| Gate | Existing register linkage | Evidence required | Status |
|---|---|---|---|
| RR-C01 | CV01/02/13/14 | Tagged adapter, binary/protocol, PHP CLI, extensions and reproducible images | Open |
| RR-C02 | CV07/11/14 | Routing, Inertia, REST, cookies, CSRF, MFA, errors and HTTP semantics | Open |
| RR-C03 | CV04/07/08/09/11/14 | Same-worker and concurrent isolation, transaction cleanup and current authority | Open |
| RR-C04 | CV07/12/13/14 | Caddy TLS, private interfaces, trusted forwarding and public assets | Open |
| RR-C05 | CV02/05/06/10/14 | Independent CLI entry points, shutdown and durable fencing | Open |
| RR-C06 | CV04/05/09/14 | Measured CPU/RSS/connections, pool wait and queue contention | Open |
| RR-C07 | CV05/07/14 | Reset, recycling, crashes, drain and soak | Open |
| RR-C08 | CV08/13/14 | Exact-digest promotion, rollback and independent authority recovery | Open |

CV01 remains partial metadata only; CV02–14 remain open. Crosswalk supplements, not replaces, the original register. Evidence record: gate/fixture ID, commit, lock and image digests, binary/adapter/PHP versions, environment, command, synthetic fixture, expected/actual result, exit status, timestamp, redacted logs and reviewer disposition. NOT_RUN is not PASS. M00/M01 and explicit owner authorization remain mandatory; no infrastructure or application code is authorized.

## 21. Additional runtime acceptance fixtures (not executed)

| ID | Scenario | Expected |
|---|---|---|
| TS-T29 | Adapter tag or binary protocol mismatch | Reject release; RR-C01 |
| TS-T30 | CLI extension or platform mismatch | No bypass; RR-C01/05 |
| TS-T31 | Inertia or HTTP response semantics differ | Block promotion; RR-C02 |
| TS-T32 | Admin then user then anonymous on same worker | Independent identity and permissions; RR-C03 |
| TS-T33 | Exception leaves transaction or scoped state | Cleanup or discard worker; RR-C03/07 |
| TS-T34 | Rights or config revoked between requests | Current authority enforced; RR-C03 |
| TS-T35 | Spoofed forwarding or exposed management interface | Deny and contain; RR-C04 |
| TS-T36 | Caddy replacement during certificate renewal | Safe certificate persistence and recovery; RR-C04/08 |
| TS-T37 | HTTP saturation while CLI recovery runs | Bounded admission and reserved recovery capacity; RR-C05/06 |
| TS-T38 | Worker memory growth, crash or recycle | Safe replacement; no leakage; RR-C07 |
| TS-T39 | Interrupted deployment drain | Durable claims and fences preserved; RR-C07/08 |
| TS-T40 | Rollback to incompatible image or obsolete authority | Hold until safe recovery; RR-C08 |

All 28 original and 12 additional fixtures remain NOT_RUN. No runtime tests, dependency resolution, installation, live provider calls or infrastructure provisioning performed. Original TECH_STACK.md preserved. This draft requires owner approval before RR-R03.
