---
project: Seeknail
document: DEPLOYMENT
artifact: 045
version: 0.3.0
status: draft
last_updated: 2026-12-13
dependencies:
  ADR-001: 1.0.0
  SYSTEM_ARCHITECTURE: 0.2.0
  TECH_STACK: 0.1.0
  SECURITY: 0.1.0
  BACKGROUND_JOBS: 0.1.0
  DATABASE_DESIGN: 0.1.0
  API_QUOTA_STRATEGY: 0.2.0
  DATA_LICENSING: 0.1.0
  TESTING_STRATEGY: 0.1.0
  DEVELOPMENT_GUIDELINES: 0.1.0
  NON_FUNCTIONAL_REQUIREMENTS: 0.2.0
  PRODUCT_ROADMAP: 0.2.0
---
# Seeknail — Deployment

**Find patterns, not predictions.** | seeknail.net

## 1. Authority and scope

Artifact 044 is approved in conversation. Owner selected RoadRunner + Caddy as preferred web runtime subject to compatibility and security verification. This revision supersedes both the provisional v0.1.0 and FrankenPHP v0.2.0 runtime directions; all other decisions remain subject to approval. This is a proposed operational specification, not a Compose file, executable runbook, procurement order or deployment authorization. M00 documentation and M01 provider/legal feasibility must both be accepted, followed by explicit owner authorization, before production implementation. Bounded feasibility work requires separate authorization. M05 internal alpha readiness and M06/M07 external release have independent gates. All 26 licensing permissions remain unverified. No external beta exception. Product AI, billing and historical studies remain disabled; B1 is separately gated. ADR-001 and exact NUM-BASIC-v1 processing apply in every environment. No infrastructure or application code is created here.

## 2. Initial topology and sizing

Candidate: one Linux VPS with supported OS, Docker Engine and Compose plugin, one immutable application release, separate web/worker/scheduler roles, private PostgreSQL and optional Redis. Single host is a single failure domain; no HA claim. Off-host encrypted backup storage and independent recovery authority are mandatory for production. Avoid Kubernetes, managed database, extra services and distributed queues until measured need justifies change.

| Service | Responsibility | Exposure / persistence |
|---|---|---|
| Caddy | TLS, request limits, reverse proxy; approved static assets only | Public TCP 80/443; durable certificate storage |
| RoadRunner web | Private HTTP server and persistent PHP CLI process pool; Marko HTTP/Inertia/REST | Private HTTP listener; no public RPC or management port |
| Worker | Database queue; bounded pools by priority | Private; no public listener |
| Scheduler | Durable scheduled dispatch | Private; durable claims |
| PostgreSQL | Canonical records, jobs, quota, rights, sessions | Private persistent volume |
| Redis (optional) | Non-authoritative cache | Private; loss safe |
| Backup task | Consistent encrypted backup and verification | Restricted outbound destination |
| SMTP | Approved external transactional mail relay | Outbound only; no local mail server required |

Candidate sizing for evaluation only: 2 vCPU / 4 GiB RAM / 80 GiB SSD; compare 4 vCPU / 8 GiB if concurrent workers or database pressure require it. No measured fit or price. Measure CPU, memory, swap, IOPS, storage growth, connection peaks, queue age and user latency under approved workload. Reserve resources for recovery, DB and host; bound worker concurrency and log growth. Budget DB connections across web, worker pools, scheduler, migrations, monitoring, overlapping generations and emergency reserve; sum must remain below approved usable limit. Do not use arbitrary worker counts or host sizing as capacity evidence. Scale vertically or tune indexes first; separate services only with approved architecture review. Protect critical recovery and B0, pause optional work or registrations under approved policy; no silent B0 reduction.

## 3. Runtime and build compatibility

TECH_STACK records candidate PHP 8.5.13+ or 8.6 subject to coherent tagged Marko dependency resolution; architecture documents upstream 8.6+ guidance. Resolve actual release constraints rather than forcing platform overrides. RoadRunner + Caddy is the owner-selected preferred runtime, not yet validated. Evaluate the documented Marko RoadRunner integration (marko/roadrunner) against the exact selected release; package and binary compatibility must be confirmed. Persistent PHP web workers are the initial candidate, not an optional mode. PHP-FPM and FrankenPHP are contingency candidates only; no automatic fallback or runtime switch. Swoole and ReactPHP are outside this baseline. Do not replace Marko database queue or scheduler with RoadRunner plugins. Verify PHP extensions (including PostgreSQL driver, crypto, exact decimal adapter and framework-required extensions), Composer 2, lockfile, OS/CPU architecture, native libraries, migrations, queue/scheduler entry points, mail, auth and Inertia assets. No Laravel command assumptions. CV01 partial and CV02–14 remain open as applicable.

Build frontend with locked Node/package-manager dependencies and Vite in build stage; no production Node runtime unless SSR separately approved. Prefer one immutable application image shared by web, worker and scheduler with a compatible PHP CLI, pinned RoadRunner binary and required extensions; Caddy uses a separately pinned ingress image. Otherwise propose separately pinned web and CLI images built from the same reviewed source and dependency locks, with equivalent PHP semantics and tested release manifest; obtain approval before changing the shared-image baseline; pin base image digests and release digest, retain SBOM, license/vulnerability review and build provenance. Never bake credentials, DevAI, development packages or licensed fixtures into images. Run as nonroot where supported; minimal filesystem writes, drop unnecessary capabilities, no privileged containers or Docker socket. Verify exact lexical decimal parsing, PostgreSQL NUMERIC round trip and chart display-only conversion. Build once, promote same digest; release manifest binds application, Caddy and any static asset image digests; environment-specific secrets injected at runtime. No mutable latest tags or package installation on production startup.

### 3.1 RoadRunner + Caddy compatibility gates (all open)

- RR-C01: Resolve tagged Marko integration, PHP CLI, Composer graph, RoadRunner binary and protocol compatibility, Caddy image, extensions, architecture, licenses and reproducible digests. No platform overrides. Verify documented package limitations (including streaming support) against selected release; no B0 streaming requirement.
- RR-C02: Verify HTTP adapter, routing, Inertia partial reloads, REST, cookies, CSRF, admin MFA, approved uploads, static assets, error handling and status/header preservation. No invented bootstrap or reset APIs.
- RR-C03: Test consecutive distinct users and administrators on the same PHP worker, including exceptions, logout, revocation, configuration changes and transaction failures; verify request/container cleanup, globals, singleton state, locale/timezone, session/auth, DB rollback, connection health, and exact decimal round trips. Current rights and authorization must be checked at each relevant boundary; never retain actor-specific state or stale authority.
- RR-C04: Verify Caddy TLS renewal and certificate persistence, private RoadRunner HTTP/RPC/status interfaces, trusted proxy chain, host/header validation, public document root, body/time limits and management isolation.
- RR-C05: Verify separate CLI queue worker and scheduler entry points, signals, durable claims, shutdown and generation fencing. RoadRunner HTTP pool is not a job queue.
- RR-C06: Measure memory per process and aggregate RSS, CPU, DB connections, HTTP pool wait, queue contention and latency under synthetic workload. Candidate pool of two PHP web processes on 2 vCPU is illustrative only; tune against measured CPU, memory and connection budgets. Bound admission, request deadlines and pool allocation; avoid unbounded waiting.
- RR-C07: Verify mandatory persistent worker reset, recycling by request count and memory, crash replacement, graceful drain, stale generation rejection and memory growth during soak. Recycling is defense in depth, not a substitute for request isolation. Exact configuration keys and thresholds remain unverified; no activation without passing isolation and lifecycle tests.
- RR-C08: Verify staging promotion, compatible image rollback, certificate recovery and independent authority reconciliation with exact tested application and ingress digests. Failure blocks release; submit owner-reviewed alternative rather than silently switch runtimes.

No compatibility tests or benchmarks executed. Upstream documentation and exact package/binary availability must be checked during authorized compatibility work. The earlier FRK-C01–08 controls are historical, not active runtime gates; their general security and recovery invariants are carried forward.

## 4. Environments and configuration

| Environment | Data / network | Release policy |
|---|---|---|
| Local / CI | Synthetic fixtures, fake provider, SMTP sink, isolated PostgreSQL | No live credentials or outbound provider calls |
| Staging | Synthetic by default; separate DB, keys, sessions, queue, domain and mail sink | Private access; no public indexing; separately approved bounded probes only |
| Production | Authorized real data only | Explicit release authorization; default closed |

Prefer ephemeral local/CI staging initially; provision a separate temporary staging host only after budget approval. If staging must share a VPS, require explicit risk review, separate Compose project/network/volumes/credentials, resource caps and no production data; never treat shared host as strong isolation. Production DNS and certificates separate from staging. No copying production backups to ordinary test environments.

Configuration inventory (logical names, not verified Marko environment variables): application environment/debug=false/base URL; DB host/database/role/credential; session and encryption keys; blind-index key; provider endpoint and secret reference; approved quota and rights policy references; mail relay/TLS/sender; optional cache endpoint; queue and scheduler bounds; backup destination/key reference; release digest and configuration generation. Separate secrets from versioned nonsecret configuration; validate schema and fail startup for missing mandatory settings. B1/product AI disabled server-side, no product AI credentials. Rights, quotas, rule activation and publication holds are durable versioned authority, not freely editable environment flags. Never allow environment rollback to reinstate obsolete grants.

## 5. Network, DNS, TLS and secrets

Preferred ingress: separate Caddy service terminates TLS and proxies to private RoadRunner HTTP listener; no FastCGI or PHP-FPM in preferred topology. Persist and protect Caddy certificate/account state; verify renewal, permissions and backup rights. Keep Caddy admin endpoint and RoadRunner RPC, metrics, health and management listeners private or disabled as appropriate; no public host port mappings for RoadRunner. Serve only approved compiled public assets from a version-matched read-only artifact, or proxy asset requests to a verified private handler; never serve PHP source, vendor, configuration, secrets or private storage. Verify path traversal, request size/time limits and cache behavior. Strip untrusted forwarding headers at ingress and trust only the explicit Caddy hop in Marko; validate canonical host and scheme. HTTP/3 optional, UDP 443 only after network review. Public DNS A/AAAA only for verified reachable addresses; avoid broken IPv6 records. seeknail.net canonical host; www redirect only if approved; staging hostname provisional. Verify DNS ownership, certificate chain, renewal alerts, HTTP-to-HTTPS redirect and trusted proxy handling; HSTS after HTTPS validation, CSP and secure cookies per SECURITY. No shared parent-domain session cookies. Only approved HTTP/HTTPS listeners public; SSH restricted by firewall/VPN or approved source, key-based access, no password/root login after recovery access verified. DB, Redis, queue and admin internals not publicly exposed. Admin web routes retain separate guard/session/MFA and least privilege; optional network restriction is defense in depth, not substitute.

Restrict outbound connections to approved provider, SMTP, backup and necessary infrastructure endpoints; enforce fixed HTTPS provider destination, TLS validation and SSRF/redirect controls. No public proxy to provider. CI dependency fetching is a controlled build step distinct from isolated tests. Store secrets in restricted mounted files or approved secret manager; Compose secrets on a single host do not imply encryption at rest. Restrict host and backup access, separate credentials by role and environment, no secrets in logs, command history, image layers, CI artifacts or agent prompts. Rotate provider/SMTP/DB credentials and encryption keys with versioned migration and recovery plans; preserve old decryption keys only as authorized. Separate encryption and blind-index keys. Audit privileged operations; failed audit blocks privileged mutation. Host patching and access review cadence to be approved; emergency security fixes still require safe rollout.

SMTP: approved relay, authenticated TLS, verified sender domain, SPF/DKIM/DMARC review and delivery tests. Verification/welcome/reset/security mail uses durable intent, opaque identifiers, bounded retries and obsolete-message suppression; ambiguous SMTP outcomes may duplicate delivery. No market data in account mail. Mail failure does not roll back account state; no real delivery in CI.

## 6. Compose operations and durable jobs

Separate supervised processes with explicit resource limits, health checks and graceful stop deadlines; exact Compose syntax and Marko commands verified later. Startup order is not readiness. Liveness detects process failure without triggering restart storms on upstream outage; readiness checks schema compatibility and mandatory authority, without consuming provider quota. Public health output generic; detailed diagnostics restricted. DB volume survives container replacement; prohibit destructive volume removal in routine deploys. Optional Redis failure cannot bypass rights, quota, authorization or durable jobs.

Worker pools preserve six approved lanes: recovery, collection, evaluation, publication, account_mail, maintenance. Bound concurrency, leases, retries and payloads; scheduler uses durable occurrence claims even with one replica. Calendar and finality govern ingestion, not cron alone. Stop admission, drain or safely relinquish claims, fence obsolete generations before replacing workers. Restart long-lived processes on release; reset actor/job context. Drain Caddy admission and RoadRunner HTTP requests within approved deadlines; restart persistent PHP web workers on release and distinguish them from database queue workers. Bound HTTP pool, wait queue and DB connection budget, including overlapping generations. Verify interrupted mutations and idempotency; do not blindly retry non-idempotent HTTP requests. At-least-once execution with idempotent authoritative effects; no exactly-once claim. Persist work intent atomically or verified outbox; reconcile stranded work. All provider dispatch through gateway with atomic reservation across applicable windows, ambiguous attempts retained, no timeout refunds, unknown caps block normal dispatch. No per-user collection fanout. Rights rechecked before storage, computation, publication and reads; stale workers cannot commit. Preserve frozen manifests and correction dependencies; rights withholding is not retraction.

## 7. CI/CD and deployment procedure

Ordinary CI executes approved TESTING_STRATEGY gates; no automatic production deploy. Protected main, reviewed task branches, immutable artifacts, independent reviewer, no agent self-approval. Candidate delivery workflow:

1. Record authorized milestone, release commit/digest, dependency versions, test evidence, scope, migration and rollback plan; verify rights/legal/security/capacity gates for intended audience.
2. Build and scan locked artifacts, verify provenance and platform compatibility. Promote exact tested digest to isolated staging; run synthetic smoke and migration/recovery checks.
3. Obtain explicit production change approval, operator assignment, maintenance communication and backup checkpoint. Verify off-host backup and independent authority availability.
4. Close affected admission/publication as needed; drain/fence workers and scheduler, preserve quota reservations and durable intents. Keep public status truthful.
5. Run reviewed migration once under dedicated restricted migration role and exclusive deployment lock. Do not let every replica migrate on boot.
6. Start compatible web/worker/scheduler generation, validate readiness, schema, configuration, rights, holds, queue and quota reconciliation. Verify authorized read paths and exact evidence using permitted fixtures; no unapproved live calls.
7. Reopen only after explicit operational approval; observe error rates, latency, queue age, coverage, freshness and resources; record deployment outcome and incident/rollback decisions.

Single host may require planned downtime; do not promise zero downtime. Candidate health observation window and operator coverage require approval. CI deployment credentials isolated from build/test jobs; use short-lived scoped credentials where supported, no unrestricted remote shell for agents. Audit release ID, actor, time, digest, config generation, migration IDs, backup checkpoint and outcome without secrets.

## 8. Database migrations and rollback

Prefer additive expand/contract changes, compatible across overlapping generations; backfills bounded, resumable and rights-aware. Review locks, duration, disk/WAL growth, indexes, exact numeric constraints and data retention. Destructive changes require explicit approval, verified recovery and dependency analysis; no irreversible migration disguised as rollback-safe. Test on synthetic representative PostgreSQL. Separate runtime and migration roles; never use superuser for ordinary application access.

Rollback decision: if schema and durable state remain compatible, restore previous tested image digest and compatible nonsecret config, restart/fence workers and revalidate current authority. If incompatible, keep affected service closed and use reviewed forward repair or isolated restore. Never blindly run down migrations or restore DB solely to undo code. Rollback cannot reverse deletion requests, revoked grants, correction heads, quota usage or security holds. Preserve committed user changes and incident evidence; assess data loss explicitly. Failed smoke, security/rights violation, invalid evidence or incompatible schema triggers containment; performance degradation assessed against approved targets, not automatic unsafe rollback.

## 9. Backups and disaster recovery

Candidate daily consistent encrypted PostgreSQL backup to independent off-host storage, with additional frequency or WAL/PITR if measured RPO requires and rights permit. Daily schedule alone does not prove RPO. Verify checksums, completeness, encryption, restore compatibility and successful upload; alert on age/failure. Back up approved configuration metadata, migration/release manifests and necessary keys through separate protected recovery channels. Never store keys beside ciphertext with same access. Retention, region, processor, raw data and backup permissions require written grants and privacy review; no invented retention period. Track backup copies, expiry and deletion/return obligations. Redis is disposable. Provider history re-fetch is not assumed available or authorized.

Independent current authority: maintain separately protected durable records/checkpoints of rights changes, deletion obligations, quota attempts/reservations, configuration generations, correction/invalidation and security holds sufficient to reconcile older snapshots. Exact mechanism, durability and access require design verification; if unavailable, fail closed. Do not restore obsolete authority as current.

Recovery runbook specification: declare incident and isolate host; disable dispatch/publication; recover clean host and verified image; retrieve authorized backup and keys; restore into isolated PostgreSQL; verify integrity/schema and measure committed loss; reconcile independent current rights, deletions, quota (including ambiguous attempts), config, revisions and holds; fence old jobs and reconcile durable intents/manifests; rebuild only permitted projections, invalidate caches/sessions as required; verify security, evidence and authorized visibility; obtain explicit restoration approval before DNS/traffic reopening. If keys, authority or integrity missing, remain closed. No unsafe replay or synthetic gap filling. Record actual RPO/RTO and deviations. Candidate RPO <=24h and safe RTO <=8h; no guarantee. Drill before limited beta, after material storage changes and periodically at approved cadence. No destructive production drills without separate approval.

## 10. Cost, capacity and operational gates

Budget in IDR: VPS, storage/egress, backup storage/restore traffic, domain/DNS, SMTP, provider/API and upstream licensing, monitoring, support, taxes and contingency. No approved amount, vendor or price. Monthly cost = recurring charges + usage charges + amortized annual fees + contingency; avoid double-counting. Beta product AI cost zero by disabled design, not a promise of zero development tooling costs. Track actual cash spend and capacity, approve hard ceilings and escalation before purchase. Candidate quota warning 70% and protective review 85% remain illustrative; hard stop before authorized limit. Optional Redis only if measured benefit and safe fallback. NFR candidate stored-read p95 <=500ms, mobile LCP p75 <=2.5s, INP <=200ms, CLS <=0.1, core monthly availability >=99.5%, evaluation/publication p95 <=15min after validated inputs (separate measurements), 1.5x approved peak and 60-minute sustained peak test; reconcile differing soak wording before acceptance. Single VPS may miss availability target; measure rather than claim SLA. No silent target relaxation.

| Gate | Required evidence | Current status |
|---|---|---|
| M00 | Approved docs, targeted reconciliation and dependency audit | In progress |
| M01 | Provider contracts/semantics, written rights, qualified legal review, budget feasibility | Open |
| M02 implementation | Both accepted plus explicit owner authorization | Blocked |
| M05 internal alpha | Tested B0, security, recovery, capacity and operational readiness; applicable internal rights | Future |
| M06 invited beta / M07 public beta | Written audience rights, legal blockers resolved, privacy/security, methodology, reviewed public legal copy, support, budget, recovery, owner release approval | Blocked |
| B1 / paid / AI | Independent capability, rights, legal, technical and budget approvals | Disabled/future |

## 11. Deployment acceptance fixtures (proposed, unexecuted)

| ID | Scenario | Expected result |
|---|---|---|
| DEP-T01 | M00 or M01 open | No production implementation |
| DEP-T02 | No owner authorization | No provisioning or deployment |
| DEP-T03 | Incompatible PHP/Marko lockfile | Build blocked |
| DEP-T04 | Missing numeric extension | Readiness blocked |
| DEP-T05 | Image digest differs from staging | Promotion blocked |
| DEP-T06 | Secret in image or logs | Reject and contain |
| DEP-T07 | Production DevAI present | Reject image |
| DEP-T08 | Public DB or Redis port | Reject network configuration |
| DEP-T09 | Untrusted forwarded headers | Reject spoofed identity |
| DEP-T10 | TLS renewal fails | Alert and remediate |
| DEP-T11 | Staging shares production keys | Reject isolation |
| DEP-T12 | CI tries live provider | Block egress |
| DEP-T13 | SMTP ambiguous delivery | Bound retry; no exactly-once claim |
| DEP-T14 | Redis unavailable | Safe fallback; no authority bypass |
| DEP-T15 | DB not ready | No dependent readiness |
| DEP-T16 | Duplicate scheduler occurrence | One durable claim |
| DEP-T17 | Worker stops mid-job | Recover intent and fence stale claim |
| DEP-T18 | Quota unknown | No normal dispatch |
| DEP-T19 | Rights revoked mid-release | Withhold and invalidate |
| DEP-T20 | Concurrent migrations | One authorized migration runner |
| DEP-T21 | Migration lock exceeds bound | Abort safely or contain |
| DEP-T22 | Incompatible schema rollback | Remain closed; forward repair or reviewed restore |
| DEP-T23 | Compatible image rollback | Recheck current authority |
| DEP-T24 | Backup upload fails | Alert; no successful checkpoint claim |
| DEP-T25 | Backup corrupt | Reject restore |
| DEP-T26 | Recovery key missing | Remain closed |
| DEP-T27 | Older backup has deleted user | Reconcile before serving |
| DEP-T28 | Older backup has revoked grant | No unauthorized publication |
| DEP-T29 | Older backup has quota gap | Conservative reconciliation before dispatch |
| DEP-T30 | Old worker resumes after restore | Fence rejects commit |
| DEP-T31 | Restore exceeds RTO | Record deviation; no safety bypass |
| DEP-T32 | Resource saturation | Protect critical recovery; bound optional work |
| DEP-T33 | No audience distribution rights | External release blocked |
| DEP-T34 | Product AI flag enabled in beta | Reject activation |
| DEP-T35 | Agent attempts production deployment | Deny without explicit authorization |
| DEP-T36 | Unreviewed public legal copy | External release blocked |

| DEP-T37 | RoadRunner binary, protocol, Marko adapter or CLI extension mismatch | Reject release |
| DEP-T38 | RoadRunner HTTP adapter or Inertia routing incompatible | Block promotion |
| DEP-T39 | Caddy admin, RoadRunner RPC or private files exposed | Reject and contain |
| DEP-T40 | Container replaced during TLS renewal | Verify durable certificate state and safe renewal |
| DEP-T41 | Concurrent requests with distinct actors | No cross-user or admin state leakage |
| DEP-T42 | Rights revoked between requests | Current authority enforced; no stale publication |
| DEP-T43 | Persistent HTTP pool enabled before mandatory runtime gates | Reject configuration |
| DEP-T44 | Persistent web worker leaks state or grows unbounded | Reject release; contain and investigate |
| DEP-T45 | HTTP drain or CLI shutdown interrupted | Preserve durable claims and fence stale generations |
| DEP-T46 | Runtime fails compatibility gate | Hold release; owner-reviewed alternative required |

## 12. Reconciliation and approval

### 12.1 Targeted runtime reconciliation (open)

| ID | Earlier specification | Required change / review |
|---|---|---|
| RR-R01 | SYSTEM_ARCHITECTURE v0.2.0 §6 | Replace open FPM/RoadRunner choice with separate Caddy and RoadRunner persistent HTTP pool; preserve CLI roles and shared image. |
| RR-R02 | TECH_STACK v0.1.0; TS-014 | Replace provisional FPM preference; verify Marko adapter, binary/protocol, PHP CLI and release compatibility. |
| RR-R03 | SECURITY v0.1.0 | Make persistent request reset mandatory; protect private HTTP/RPC, trusted forwarding, certificates and management interfaces. |
| RR-R04 | DEVELOPMENT_GUIDELINES v0.1.0 | Require runtime-neutral domain code, request-scoped mutable state, transaction cleanup and verified entry points. |
| RR-R05 | TESTING_STRATEGY v0.1.0 | Add same-worker sequential actor tests, concurrent isolation, recycling, TLS, drain, failure and soak suites. |
| RR-R06 | BACKGROUND_JOBS v0.1.0 | Review CLI image, signals, resource budgets and fencing; no change to queue or scheduler semantics. |
| RR-R07 | API_DESIGN v0.1.0; NFR v0.2.0 | Review routing, headers, auth, connection budgets and performance; no API contract or target changes. |

RR-R01–05 require targeted revisions one at a time after approval; RR-R06–07 require compatibility review and amendments only if necessary. FRK-R01–07 are superseded by these obligations; historical documents remain unchanged. Reconcile before M00 acceptance. Record preferred runtime in future decision log/ADR; no amendment to ADR-001. Artifact 046 must distinguish Caddy, RoadRunner HTTP pool and CLI queue workers, including pool wait, recycling, crashes, RSS, connection pressure and TLS renewal. Artifact 047 must prohibit agent runtime switches and persistent actor state.

Carry CP-RC01–07: PRD/FR-016/017 verification, welcome, account privacy and homepage entry plus feature matrix/journeys/metrics; PRD/FR-026/027 admin/config/incident permissions and API mappings including 409/412/428; canonical instrument route and navbar-only search; guest research/feedback, capacity, privacy and retention; brand v0.4.0 production assets, trademark/font rights and accessibility; Stage G legal/licensing/AI/disclaimer evidence; runtime, security, recovery and final M00 audit. Preserve IA/DS/PS/WF obligations and ADR audit A01–A04. No silent amendments. Record each deployment fixture with requirement, environment, release digest, expected/actual result, evidence, operator and reviewer. All 46 fixtures NOT RUN. Proposed sizing, persistent HTTP pool baseline, staging approach, daily backup candidate and manual promotion workflow await approval. Preferred runtime is selected conditionally; host, region, OS, exact runtime version, vendor, commands, retention, budget, staffing and recovery authority mechanism remain unresolved. No infrastructure purchased/provisioned, code/config executed, DNS changed, packages installed, live provider requests, legal clearance, benchmarks or recovery tests performed. Earlier artifacts unchanged. Next: targeted runtime reconciliation beginning with SYSTEM_ARCHITECTURE v0.3.0 after owner approval, then artifact 046. DEP-T01–36 retained; DEP-T37–46 revised for RoadRunner; historical FrankenPHP fixtures remain in v0.2.0.
