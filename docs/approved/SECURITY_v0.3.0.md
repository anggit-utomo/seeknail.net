---
project: Seeknail
document: SECURITY
artifact: 27
version: 0.3.0
supersedes: 0.2.0
status: draft
last_updated: 2026-12-13
dependencies:
  SYSTEM_ARCHITECTURE: 0.3.0
  TECH_STACK: 0.2.0
  DEPLOYMENT: 0.3.0
  COMPLIANCE_POLICY: 0.1.0
  DATA_LICENSING: 0.1.0
  DATABASE_DESIGN: 0.1.0
  API_DESIGN: 0.3.0
  BACKGROUND_JOBS: 0.2.0
  ADR-001: 1.0.0
  ADR-001_RECONCILIATION_AUDIT: 0.1.0
  FUNCTIONAL_REQUIREMENTS: 0.3.0
  NON_FUNCTIONAL_REQUIREMENTS: 0.2.0
  API_QUOTA_STRATEGY: 0.2.0
  EVENT_LIFECYCLE: 0.1.0
  SECURITY: 0.2.0
  PRD: 0.3.0
  FEATURE_MATRIX: 0.3.0
  USER_JOURNEYS: 0.3.0
  SUCCESS_METRICS: 0.3.0
  J0_OWNER_POLICY_DECISIONS: 0.1.0
  M00_FINAL_DOCUMENTATION_AUDIT: 0.1.0
  LEGAL_REVIEW_CHECKLIST: 0.1.0
  ADR-002: 0.1.0
  ADR-003: 0.1.0
  ADR-004: 0.1.0
  ADR-005: 0.1.0
  ADR-006: 0.1.0
  ADR-007: 0.1.0
  ADR-008: 0.1.0
  ADR-009: 0.1.0
  ADR-010: 0.1.0
  INFORMATION_ARCHITECTURE: 0.2.0
  DESIGN_SYSTEM: 0.2.0
  PAGE_SPECIFICATIONS: 0.2.0
  WIREFRAMES: 0.2.0
  OBSERVABILITY: 0.1.0
  TESTING_STRATEGY: 0.2.0
  PRODUCT_ROADMAP.md: 0.2.0
---
# Seeknail — Security Architecture

**Find patterns, not predictions.** | seeknail.net

## 1. Authority and scope

Artifact 033 originally followed approval of 032. The historical v0.2.0 revision addresses RR-R03 following owner acceptance of RR-R01 and RR-R02 and DEPLOYMENT v0.3.0. RoadRunner + Caddy is the preferred runtime; PHP-FPM and FrankenPHP are historical or owner-reviewed contingency candidates only. This is a proposed security specification, not executable configuration, a penetration test, legal clearance or permission to deploy. Original Stage E approval is preserved; this revision requires separate owner acceptance. M00 remains in progress and M01 provider/legal feasibility open; both must be accepted and explicit owner authorization obtained before production implementation. Bounded feasibility requires separate authorization. External access, including invited beta, requires independent security, legal, rights, recovery and acceptance gates. Preserve ADR-001, audit A01–A04, B0 scope, conditional B1 isolation and free essential evidence. No product AI, billing, market email alerts or independent financial indicators are enabled.

## 2. Threat model and trust boundaries

Protect account credentials, PII, private watchlists, provider credentials and licensed data, quota and budget, authoritative observation/evaluation revisions, publication controls, administrative configuration, keys, backups and audit history. Threat actors include anonymous abuse, compromised users/admins, malicious dependency or agent, compromised upstream/SMTP, stale workers and accidental operator actions. A single host is a shared failure domain, not a high-availability claim.

| Boundary | Principal threats | Required control |
|---|---|---|
| Browser to TLS ingress | credential theft, CSRF, XSS, abuse | HTTPS, origin and session controls, bounded input |
| Inertia/REST/admin to services | IDOR, privilege escalation, mass assignment | explicit resource policies, allowlisted DTOs |
| Web/worker/scheduler to PostgreSQL | injection, stale writes, excess privileges | bound parameters, least privilege, transactions and fences |
| Provider gateway to Equticks | SSRF, credential leakage, quota abuse, malformed data | fixed approved destinations, admission, validation |
| Worker to SMTP | token disclosure, duplicate mail, recipient abuse | approved processor, bounded delivery, minimal payload |
| Redis cache | stale or private disclosure, outage | private optional service, current authority checks |
| Backup/restore | key loss, data resurrection | encrypted off-host copies, reconciliation before reopening |
| Build/dev/agent to runtime | supply-chain compromise, secret transfer | pinned reviewed dependencies, isolated tooling and credentials |

## 3. Security decisions and Marko integration

| ID | Decision | Marko capability candidate |
|---|---|---|
| SEC-D01 | Default deny at shared service boundary | authentication, authorization |
| SEC-D02 | Separate user and admin sessions, mandatory admin MFA | admin-auth, authentication-two-factor, session-database |
| SEC-D03 | Adaptive password hashing, expiring one-use recovery | hashing, authentication-database |
| SEC-D04 | Authenticated encryption and keyed lookup | encryption, encryption-openssl |
| SEC-D05 | Same-origin browser security and bounded requests | security, ratelimiter, validation, routing |
| SEC-D06 | Explicit API resources and safe errors | api, admin-api, errors, log |
| SEC-D07 | Durable job and publication authority | database-pgsql, queue-database, scheduler |
| SEC-D08 | Isolated development tooling and reviewed releases | devai, testing, health |

Package names are from approved TECH_STACK inventory; exact middleware ordering, algorithms, APIs and behavior require tagged-release verification. Framework preferences/plugins/observers are privileged code: review changes to guard, serialization, encryption, quota and publication bindings; no dynamic admin-installed code or runtime override of invariants. Do not assume a package name proves a control. No mandatory Redis, JWT, public developer tokens or separate auth service in B0.

## 4. Public user identity and recovery

Use Marko authentication with database-backed sessions and explicit ownership. Normalize email under a documented policy consistently for registration and login; do not silently collapse provider-specific aliases. Encrypt retained email/name and use keyed lookup (section 7). Enforce uniqueness transactionally. Proposed password policy: minimum 15 characters for password-only accounts, support at least 64 characters, allow password managers and paste, reject known compromised/common passwords using an approved privacy-preserving mechanism, no arbitrary composition or periodic rotation unless compromise. Use Argon2id where verified supported; benchmark cost and memory against worker capacity, review alternative before selection, rehash on successful authentication when policy changes. Never encrypt passwords reversibly.

Registration creates unverified account and durable verification intent. Accepted J0 access: unverified users may verify, resend, log out, request recovery and access public information and restricted own controls; protected research, watchlists and feedback are denied. See §22. Welcome mail once logically after successful verification, not each resend. Verification and reset tokens are cryptographically random, purpose/account-bound, hashed at rest, expiring and single-use with atomic consumption. Proposed expiry: verification 24h, reset 30min; invalidate superseded tokens. GET link should not itself consume a token (mail scanners); require explicit confirmation via protected action. Reset does not automatically sign in; revoke existing sessions and notify account owner. Generic responses for registration/recovery/resend avoid enumeration, including timing and rate-limit behavior where practical. No account existence leakage in public errors. Email change requires recent authentication, verification of new address, uniqueness and notice to old address where safe; revoke affected sessions. Disabled/deleted accounts cannot authenticate or receive obsolete mail.

## 5. Session and browser controls

Use separate cookie names and guard contexts for user/admin; host-only Secure HttpOnly cookies, SameSite=Lax candidate, narrow admin path where compatible, no broad domain sharing. Cookie path is not an authorization boundary. Rotate session ID on login, MFA completion and privilege change; invalidate on logout, password reset, suspension and relevant permission changes. Check current durable session and account state on every protected request; no stale cache authorization. Proposed idle/absolute lifetimes: user 2h/24h, admin 15min/8h; no persistent remember-me initially. Sensitive operations require recent authentication (candidate 5min), admin MFA where applicable. Store no auth tokens in localStorage. CSRF protection on all cookie-authenticated mutations including login/logout and Inertia actions; validate origin and token, no state changes through GET. No broad credentialed CORS. HTTPS redirect, HSTS after HTTPS validation, restrictive CSP with tested nonce/hash strategy, frame-ancestors deny, nosniff, conservative referrer policy and permissions policy. No third-party scripts by default. Escape untrusted text, sanitize approved rich content, no raw HTML from feedback/provider. Verify headers and CSP against actual Inertia/Vite/admin renderer builds. Private responses no-store; no sensitive props in browser history or shared page cache.

## 6. Administration and authorization

Separate admin identity, login and session, no public admin registration. Bootstrap via reviewed one-time operator procedure; no default credentials. Require TOTP MFA (Marko package compatibility pending); recovery codes hashed, single-use, securely delivered; no bypass via password reset or support request. MFA enrollment/replacement requires recent authentication and verified recovery workflow. Emergency access is separately controlled, time-bounded and audited, never a shared everyday account. Historical candidate roles below are permission bundles, not grants or automatic superuser access; §23 controls every action:

| Capability | Support | Content/config | Data operations | Security administrator |
|---|---|---|---|---|
| Masked user lookup | allow | deny | deny | allow |
| Suspend user/revoke user sessions | scoped | deny | deny | allow |
| Sensitive PII reveal | deny by default | deny | deny | explicit purpose + audit |
| Public content revisions | deny | allow | deny | deny by default |
| Allowlisted settings revisions | deny | scoped | scoped operational settings | scoped security settings |
| Inspect sanitized jobs/quota | deny | deny | allow | scoped |
| Request bounded correction/containment | deny | deny | allow | scoped containment |
| Release publication hold | deny | deny | verified workflow only | verified workflow only |
| Assign admin permissions/MFA recovery | deny | deny | deny | restricted, reauth and audit |

Every permission is explicit; owner approval remains required for material scope, methodology, activation and restoration decisions. Sensitive reveals require separate scoped authorization, recorded reason, recent authentication and restricted audit before disclosure. High-risk privileged changes require independent approval; no single-operator exception or self-escalation. See §23. No role may force a match, edit canonical market observations, run arbitrary SQL/PHP, reveal provider keys or override rights/quota. UI hiding is not enforcement. Apply same policy to Inertia, REST, admin API, background execution and exports if later authorized. Deny cross-account resource access even with valid UUID; non-disclosable objects return safe 404 as appropriate. Audit privileged reads and mutations; mutation and audit commit atomically or fail closed.

## 7. Encryption and secret lifecycle

Use Marko encryption/OpenSSL candidate with authenticated encryption, verified nonce generation, authentication tag, key version and context binding (AAD or reviewed equivalent). Proposed AES-256-GCM if supported correctly; no custom cryptographic primitives. Bind ciphertext to field/purpose and stable record identity where feasible; reject tampering and unknown key versions without plaintext fallback. Keep keys outside database, repository, image and logs. Separate encryption, blind-index, session signing and backup keys; separate environments. Restrict access by runtime role; maintain key inventory, version, owner, creation, rotation, retirement and recovery records. Encrypt email/name, private feedback, MFA secrets and protected configuration; password/recovery/token hashes are distinct. Minimize collection rather than encrypt unnecessary data. No decrypted PII in cache, queue, telemetry, error or API by default.

Email blind index: keyed HMAC-SHA-256 over canonical email with dedicated key; unique constraint, encrypted source value, controlled lookup only. During rotation maintain old/new lookup coverage, transactional uniqueness across active key versions and backfill under restricted process; verify no duplicate registration race before retiring old index. Equality leakage remains; protect index and lookup interface. Rotation of encryption keys: new writes use active key, bounded re-encryption of authorized old records, verify decryptability and restore, retire only when retention/backup obligations permit. Compromise triggers containment and accelerated rotation, not routine re-encryption alone. Key loss can make data unrecoverable; test recovery independently. Provider keys and SMTP credentials use restricted secret injection, not admin-editable settings; rotate/revoke and reconcile in-flight requests. Never include secrets in command arguments or URLs where avoidable. Exact key store and rotation cadence remain open.

## 8. API, input and abuse protection

Use explicit Marko API resources and allowlisted request fields, reject unknown privileged fields; validate type, length, ranges, enum, date windows, identifiers, content type and body size. Parameterize SQL, allowlist sort/column identifiers; no user-supplied expressions. Bound pagination and chart queries; cursor integrity, expiry, filter/actor binding and current rights checks. Enforce idempotency and version preconditions per API_DESIGN, including authorization on replay. Proposed starting limits for review: login 5 failed attempts/account/15min plus IP/network limit; resend/reset 3/account/hour plus IP limit; authenticated research 120 requests/min/account; tighter admin mutation limits by action. These are untested candidates, not commercial limits; tune for NAT, abuse and accessibility. Use progressive delays and generic responses, avoid permanent lockout abuse. Trusted proxy configuration must prevent spoofed client IP. PostgreSQL-backed or otherwise verified shared limiter when Redis absent; no fail-open protected operations on limiter failure. 429 with safe retry guidance; 503 for unavailable security authority. Limit concurrent expensive requests and enforce timeouts. Public health minimal, internal readiness restricted. Production errors localized with correlation ID, no stack traces, SQL, raw upstream or secrets.

## 9. Provider, market integrity and ADR-001

Only gateway dispatches Equticks requests to configured approved HTTPS host; verify certificate and hostname, reject arbitrary URLs, redirects to unapproved destinations and private/link-local targets, bound response size/time, parse content defensively. No browser access to provider key or direct provider fanout. Apply current rights, verified contract, atomic all-window quota reservation and budget before dispatch; unknown caps block normal dispatch, bounded probes only separately authorized. Ambiguous attempts remain conservatively charged. Validate identity, session, finality, units, lineage and exact numeric values; malformed or unauthorized data quarantined or discarded per rights. No local RSI/EMA/MACD or other independent formulas, hidden chart/SQL/library fallback, proprietary score, AI inference, advice or prediction. B0 three approved rules only, NUM-BASIC-v1 exact comparisons; B1 disabled unless verified and approved. Freeze manifest; unavailable/pending/failed remain denominator. No manual override of event truth. Current generation and publication holds checked on every output including cached and historical resources; suspend invalidated evidence before reconciliation. Corrections own and next 20 eligible B0 sessions, adjacent B1 plus wider provider revisions; no recursive replay. Rights revocation stops prohibited display, processing and retention, not merely UI visibility.

## 10. Background workers, mail and cache

Queue payloads contain opaque IDs, intent/version and scope, not credentials, decrypted PII or raw provider bodies. Verify payload schema, trusted producer, current permission and policy at execution; revoked admin intent cannot proceed. Durable claims and generation fences protect authoritative writes and delayed publication; at-least-once transport, idempotent effects, acknowledge only after commit. Restrict worker DB and network access by lane where practical; scheduler does not need provider or SMTP secrets. Separate account-mail capacity from core recovery. Use durable mail intents, verified recipient and purpose, short-lived token material protected at rest if needed; recheck account status and expiry before send. SMTP TLS, approved processor, SPF/DKIM/DMARC validation; no open relay, user-supplied headers or arbitrary recipients. SMTP acceptance is not inbox delivery; ambiguous retries may duplicate. No marketing or technical alerts. Redis optional private authenticated service, bounded TTL and memory; no public port, PII or secrets; current PostgreSQL authority before output. On outage bounded DB fallback or safe degradation; flush cannot lose durable state. No private full-page caching.

## 11. Infrastructure and software supply chain

Docker Compose candidate: expose only TLS ingress; private PostgreSQL/Redis, restricted management access, SSH keys and firewall, no public database/admin tooling ports. Separate web/worker/scheduler runtime identities and resource limits, non-root where supported, minimal capabilities, read-only filesystem where practical, no Docker socket in app containers. Separate migration/backup credentials from normal runtime; no DB superuser for application. Restrict egress to approved provider/SMTP/operational dependencies; web does not need provider credentials. TLS for remote DB/Redis connections as applicable; private networking is not encryption. Patch host and images, pin coherent Marko release and Composer/npm lockfiles, review transitive licenses and vulnerabilities, generate dependency inventory, verify build provenance and scan secrets. Build assets in isolated stage, exclude dev packages/debugbar/advanced errors and DevAI from production. CI uses synthetic fixtures, least-privilege short-lived credentials and reviewed deployment approvals. No production data copied to dev. RoadRunner persistent PHP CLI workers require mandatory cross-request state reset and isolation tests. Separate Caddy ingress and private RoadRunner HTTP/RPC/status interfaces are required; see sections 16–20. No silent runtime substitution. No automatic destructive migration; rollback or safe forward recovery reviewed. Resolve exploitable critical/high findings before external release per NFR-004; document residual risk and owner acceptance for others.

## 12. Privacy, audit and observability

Maintain data inventory with purpose, processor, access, retention, deletion and rights basis; legal review of Indonesian obligations remains pending. Minimize PII, no sensitive telemetry or private watchlist contents in logs. Pseudonymous metrics only with approved purpose; do not treat pseudonymization as anonymization. Privacy requests authenticate requester, restrict/delete authorized records and reconcile backups; report truthful status, not completion on enqueue. Retention durations and processor terms require approval. Structured PSR-3 logs to stdout/stderr, redact before emission including exception chains and request headers; restricted access, rotation and retention. Audit actor/service, action, target, reason, before/after version references, timestamp, result and correlation ID; avoid raw secrets/PII. Append-only application permissions and restricted audit readers; independent protected copies candidate, not claim tamper-proof. Alert on privilege changes, repeated auth failures, key errors, quota divergence, invalid publication, stalled recovery and suspicious export/access. DevAI/MCP/LSP development-only, reviewed permissions, source/docs and synthetic fixtures; no production DB, PII, credentials or unauthorized provider data, no agent gate approval or deployment. Future product AI requires separate rights/privacy/safety/budget approval.

## 13. Incident response and recovery

Classify suspected credential compromise, unauthorized disclosure, rights breach, invalid event publication, quota abuse and restore failure as potentially critical. Contain affected access/dispatch/publication promptly, revoke sessions/keys, isolate workers, preserve permitted evidence and record scope/time/actor. Investigate without exposing raw data; determine affected users, records, rights and dependencies. Assess notification obligations with qualified counsel; no invented statutory deadline. Communicate accurate limitations in Indonesian where appropriate. Remediate, rotate compromised secrets, verify corrected controls and regression fixtures; obtain authorized reopening, document prevention and residual risk. No automatic release because queue drains. Restore encrypted off-host backup and authorized keys under maintenance, reconcile current rights, deletions, permissions, configuration, quota, revisions, manifests and holds from independently protected current evidence; if missing, remain blocked. Fence old claims, clear cache, suppress obsolete mail and expired tokens, verify safe publication. Candidate RPO24h/RTO8h per NFR, not achieved or guaranteed. Exercise restore and incident tabletop before release.

## 14. Compatibility and release evidence

| Control | Required evidence | Status |
|---|---|---|
| SCV01 | coherent Marko tag, PHP/extensions, Composer graph, reviewed security packages | open |
| SCV02 | user/admin guard separation, MFA, recovery, session revocation | open |
| SCV03 | CSRF/origin/CSP and Inertia/REST/admin parity | open |
| SCV04 | authenticated encryption, tamper rejection, blind-index rotation, restore | open |
| SCV05 | exact resource serialization, injection and ownership tests | open |
| SCV06 | shared rate limiting without Redis, cache outage | open |
| SCV07 | worker permissions, fencing, queue payload and mail safety | open |
| SCV08 | provider egress, quota and rights containment | open |
| SCV09 | image/host/dependency review, dev tooling isolation | open |
| SCV10 | audit, privacy deletion, restore and incident exercise | open |

Evidence must identify version, environment, fixture, result, reviewer, remediation and retest. No executed evidence in this artifact. Map NFR-001–005 to identity/browser/audit; NFR-009/023 to correction/restore; NFR-021–026 to backup/privacy; NFR-031/032 to incidents; NFR-034–037 to build, regression, quota and prohibited processing. FR-016/017/022–029 remain controlling. Targeted reconciliation before M00: FR/PRD-016 account verification, welcome, resend/recovery, pre-verification access and registration/activation metrics; FR/PRD-026/027 admin user management, configuration, permissions and audit; update affected feature matrix, journeys and metrics through approved versions. No silent amendment. M01 remains open; security design cannot establish provider rights or legal classification.

## 15. Acceptance fixtures (not executed)

| ID | Scenario | Expected result |
|---|---|---|
| SEC-T01 | Anonymous protected read | Deny |
| SEC-T02 | Cross-account watchlist UUID | No disclosure or mutation |
| SEC-T03 | User cookie on admin route | Deny |
| SEC-T04 | Admin without MFA | No privileged access |
| SEC-T05 | Revoked admin permission | Immediate denial including queued intent |
| SEC-T06 | Session fixation | Rotate identifier |
| SEC-T07 | Password reset replay | Reject consumed token |
| SEC-T08 | Expired verification token | Reject; bounded resend |
| SEC-T09 | Mail scanner GET | No token consumption |
| SEC-T10 | Unverified protected research | Deny under proposed policy pending reconciliation |
| SEC-T11 | Duplicate email registration race | One account; generic response |
| SEC-T12 | Account enumeration | Generic response and bounded timing |
| SEC-T13 | Password hash policy change | Verified rehash on login |
| SEC-T14 | MFA recovery code replay | Reject |
| SEC-T15 | CSRF on Inertia mutation | Deny |
| SEC-T16 | CSRF on admin mutation | Deny |
| SEC-T17 | Spoofed forwarded IP | Ignore untrusted proxy headers |
| SEC-T18 | Stored script in feedback | Render safely |
| SEC-T19 | SQL injection in filter | Reject or bind safely |
| SEC-T20 | Mass assignment role field | Reject |
| SEC-T21 | Cursor replay after rights revocation | Withhold |
| SEC-T22 | Idempotent replay after permission revoked | Deny |
| SEC-T23 | Redis outage | Bounded fallback or safe failure |
| SEC-T24 | Rate limiter authority unavailable | No fail-open protected action |
| SEC-T25 | Ciphertext modified | Fail closed |
| SEC-T26 | Ciphertext swapped between records | Reject context mismatch |
| SEC-T27 | Blind index rotation race | Uniqueness preserved |
| SEC-T28 | Key absent after restore | Keep affected service blocked |
| SEC-T29 | Secret in exception | Redact before logging |
| SEC-T30 | Admin sensitive reveal | Explicit permission, reason and audit |
| SEC-T31 | Audit write fails | Rollback privileged mutation |
| SEC-T32 | Arbitrary SQL from admin | Prohibited |
| SEC-T33 | Provider redirect to private address | Block |
| SEC-T34 | Unknown quota cap | Block normal dispatch |
| SEC-T35 | Concurrent quota reservations | Atomic all-window admission |
| SEC-T36 | Provider malformed payload | Reject/quarantine per rights |
| SEC-T37 | Stale worker after correction | Reject commit and publication |
| SEC-T38 | Two independent publication holds | Clearing one leaves other |
| SEC-T39 | Missing input | Unavailable not nonmatch |
| SEC-T40 | Hidden indicator formula | Reject ADR violation |
| SEC-T41 | Provider advisory rating | Do not publish |
| SEC-T42 | Unauthorized AI transfer | Block |
| SEC-T43 | Queue payload contains PII | Reject or remediate before dispatch |
| SEC-T44 | Deleted account pending welcome | Suppress |
| SEC-T45 | SMTP ambiguous timeout | Bounded retry; no delivery claim |
| SEC-T46 | Restore old account/session | Reconcile deletion and revocation before opening |
| SEC-T47 | Restore retracted event | No resurrection |
| SEC-T48 | Production image contains DevAI/debugbar | Reject release |
| SEC-T49 | Critical dependency vulnerability | Hold external release |
| SEC-T50 | Incident containment drill | Verify escalation, audit and authorized restoration |
| SEC-T51 | M00 reconciliation incomplete | Do not accept M00 |
| SEC-T52 | M01 unresolved | No production implementation |
| SEC-T53 | Security tests passed but rights absent | No external release |
| SEC-T54 | Free user opens authorized evidence | No payment barrier |

## 16. Persistent worker security boundary

The approved topology is browser → Caddy → private RoadRunner HTTP listener → persistent Marko PHP CLI process → shared application policies and PostgreSQL. CLI queue and scheduler remain separate roles. No RoadRunner Jobs adoption. Treat every reused process as a potential cross-request disclosure boundary. Package integration and reset hooks are candidates, not verified behavior.

| Control | Mandatory invariant |
|---|---|
| SEC-RR01 | Fresh request context, actor, guard, session, CSRF and correlation ID on every request |
| SEC-RR02 | No mutable actor-specific singleton, static, global, cached response or decrypted PII survives request cleanup |
| SEC-RR03 | Roll back incomplete transactions; reset connection-local state or discard connection |
| SEC-RR04 | Recheck current durable session, authorization, rights and publication holds at relevant boundaries |
| SEC-RR05 | Cleanup on success, error, cancellation and timeout; discard worker when cleanup cannot be proven |
| SEC-RR06 | Private management interfaces, trusted ingress, bounded admission and protected recovery capacity |
| SEC-RR07 | Verified recycling, crash replacement, graceful drain and generation fencing |
| SEC-RR08 | Pinned compatible release, safe recovery and independent current authority before reopening |

### 16.1 Request lifecycle and cleanup

Bootstrap only reviewed immutable configuration and actor-neutral services. Establish fresh request-scoped dependencies, request/response objects, guard and session state, authorization context, locale/timezone, validation errors, Inertia shared props, correlation identifiers and logging context. Never retain request objects, cookies, headers, tokens, user-specific queries, private watchlists or sensitive exception objects in process-wide state. Clear or release references in all exit paths; cleanup is not a claim of guaranteed physical memory erasure. Restrict process inspection and core dumps; treat diagnostic dumps as sensitive and disabled by default. Immutable configuration is not durable permission or licensing authority.

Verify the actual tagged Marko adapter lifecycle, including middleware order and reset semantics. Do not invent framework hooks or rely on PHP-FPM request teardown. If reset fails, quarantine/terminate the affected worker before accepting another request; report sanitized incident evidence. A worker killed before cleanup must not be reused. A response already transmitted cannot be recalled; investigate exposure and contain subsequent access. Recycling is defense in depth, not authorization or cleanup.

### 16.2 Database and durable authority

Every request establishes explicit transaction ownership. On error or cancellation, roll back unfinished transactions, release request-owned locks/resources and reset any changed role, search path, session variables, temporary state and other connection-local settings. Prefer avoiding session-scoped mutations. Discard connections whose clean state cannot be established. Never acknowledge a failed mutation as committed; ambiguous outcomes require durable idempotency lookup and current authorization, not blind retries. Do not undo a committed transaction merely because delivery failed. Verify exact numeric serialization and NUM-BASIC-v1 unchanged.

Check current session/account/guard, admin MFA and permissions at admission and at sensitive action/commit boundaries. Recheck rights, publication holds, generation and revision before protected output, including cache hits, historical detail, Inertia partial reload and idempotent replay. Coordinate concurrent revocation and mutation through reviewed transactional authority checks and fencing; define and test the ordering of revocation versus commit/output. No claim of recalling bytes already delivered. If authority is unavailable or ambiguous, deny or withhold; no cached permission fallback. Revoked queued intent must not execute. Rights withholding remains distinct from event retraction. All DL01–26 remain unverified; no new data permission is granted.

## 17. Caddy and RoadRunner ingress security

Only Caddy exposes public TCP 80/443 in the preferred topology; restrict SSH separately. RoadRunner HTTP listener is reachable only by approved ingress on the private network. RPC, status, metrics, profiling, debug and management interfaces must be disabled when unnecessary or bound to a narrowly authorized private management path; never publish their ports or proxy them publicly. Restrict Caddy admin API similarly. Verify actual container reachability, including host bindings, IPv6 where enabled and unintended routes. Private networking alone is not authentication or encryption.

Caddy terminates TLS, validates approved hostnames and redirects HTTP to HTTPS. Canonical seeknail.net; www redirect only if approved. Persist certificate/account state in protected storage with restricted access and verified renewal/replacement recovery. No certificate keys in application logs, images or agent prompts. HSTS only after HTTPS validation. Trust forwarding headers solely from the verified Caddy peer; strip or replace untrusted client forwarding metadata, validate host/scheme and avoid arbitrary proxy chains. Derive secure cookies, origin checks, redirects and rate-limit identity from verified context. Test direct access denial and spoofed headers. Preserve all existing CSRF, CSP, session and admin MFA controls.

Serve only approved compiled public assets from a reviewed release-matched root. No source, dotfiles, secrets, private storage, directory listings or management endpoints. Bound header/body sizes, parsing, read/write deadlines and upstream wait; verify actual Caddy/RoadRunner configuration syntax and behavior. Preserve status codes, cookie attributes and security headers through the proxy. No automatic retry of unsafe mutations without reviewed durable idempotency semantics. Pin Caddy and application image digests and verify provenance, licenses, vulnerabilities and SBOM.

## 18. Resource exhaustion and worker lifecycle

Bound PHP pool size, allocation wait, queued HTTP requests, execution deadlines, request count and memory-triggered recycling. Exact values and configuration keys remain unverified. Two web workers on 2 vCPU/4 GiB is an evaluation candidate, not an approved limit. Measure aggregate RSS, CPU, DB connections, pool wait, worker restarts and queue contention; reserve capacity for database, recovery, scheduler and account mail. Password hashing and abuse limits must be tested under concurrent load. Shared rate-limit authority remains durable or safely unavailable; no process-local counter as sole protection. Reject excess traffic with safe bounded responses consistent with API_DESIGN; distinguish rate limiting from temporary service unavailability. No unbounded retry or restart loop. Liveness must not depend on upstream provider availability; readiness must fail closed when required authority or compatible schema is unavailable.

Recycle workers at verified bounded request/memory thresholds and on unsafe cleanup; replace crashed workers with bounded restart behavior. Monitor sanitized worker lifecycle and pool metrics without request bodies, user IDs as metric labels, credentials or licensed payloads. Repeated crashes or isolation failures trigger containment, not automatic reopening. Test sustained approved peak for 60 minutes and separate 1.5× approved peak headroom per NFR; no measured capacity claim.

During deployment or incident, close affected admission, drain in-flight HTTP within approved deadlines, stop new CLI claims, and fence stale generations before replacement. Preserve committed results, durable intents and ambiguous outcomes; no blind mutation replay. Forced termination after deadline must leave safe recovery paths. Keep recovery resources available. Verify compatible rollback with current rights, deletions, permissions, quota, configuration and holds; never restore obsolete authority. Missing independent evidence blocks reopening. No automatic fallback to another runtime.

## 19. Runtime security verification crosswalk

All original SCV01–10 remain open. Additional security controls supplement, not replace, RR-C01–08 and CV01–14.

| Verification | Required evidence | Related gates | Status |
|---|---|---|---|
| SCV11 | Exact PHP CLI/adapter/binary protocol, reviewed reset lifecycle and pinned images | RR-C01/02, SCV01/09 | open |
| SCV12 | Same-process actor transitions, exception cleanup, DB connection reset and current authority | RR-C03, SCV02/04/05/08 | open |
| SCV13 | Private RPC/status/admin interfaces, TLS renewal, host and proxy header validation | RR-C04, SCV03/09 | open |
| SCV14 | Independent CLI roles, bounded pool/admission, memory and connection budgets | RR-C05/06, SCV06/07 | open |
| SCV15 | Recycling, crash recovery, graceful drain, fencing and safe rollback | RR-C07/08, SCV07/10 | open |

Use synthetic accounts and data, deterministic same-worker assignment evidence, distinct committed DB connections for races, sanitized logs and exact release digests. Include admin→user→anonymous and reverse sequences, exceptions, cancellation, logout, revocation and worker reuse. Record expected/actual result, environment, fixture, command, reviewer and disposition; NOT_RUN is not PASS. No live provider, SMTP or production data in ordinary tests. Any failed isolation, rights or management exposure control blocks promotion regardless of throughput. No compatibility tests have been executed.

## 20. Runtime reconciliation and additional acceptance fixtures

RR-R01 and RR-R02 accepted at documentation level; RR-R03 addressed by this draft pending owner approval. RR-R04 development guidelines and RR-R05 testing strategy remain pending; RR-R06 background jobs and RR-R07 API/NFR require compatibility review. FRK direction superseded; original versions preserved. Carry CP-RC01–07, IA/DS/PS/WF obligations and A01–A04 without closure: account verification/welcome/privacy/homepage and metrics; admin permissions/action mappings and 409/412/428; canonical instrument route/navbar search; guest/feedback/capacity/retention; brand assets/rights/accessibility; legal/licensing/AI/disclaimer/M01; runtime/security/recovery/final M00 audit. OBSERVABILITY and AGENTS must inherit runtime controls. No new endpoint, schema, financial formula or legal clearance.

The original SEC-T01–54 remain unchanged and unexecuted. Additional fixtures (all NOT_RUN):

| ID | Scenario | Expected result |
|---|---|---|
| SEC-T55 | Admin then user then anonymous on same worker | Fresh identity, guard, MFA and session; no prior props or PII |
| SEC-T56 | Reverse actor sequence with distinct cookies and CSRF | No cross-request context or token reuse |
| SEC-T57 | Exception/cancellation leaves mutable service state | Cleanup verified or worker discarded |
| SEC-T58 | Failed request leaves transaction, role or connection state | Rollback/reset or discard; next request unaffected |
| SEC-T59 | Logout or permission revocation between same-worker requests | Current durable authority denies |
| SEC-T60 | Rights/hold changes during protected read or mutation | Verified ordering, no unauthorized subsequent output or commit |
| SEC-T61 | Stale cached response or Inertia partial props | Current rights and actor checked; no disclosure |
| SEC-T62 | Public access to RPC/status/Caddy admin or private HTTP | Denied; contain exposure |
| SEC-T63 | Forged host/scheme/forwarded IP through ingress | Reject or replace untrusted metadata; no policy bypass |
| SEC-T64 | Certificate renewal and Caddy replacement | Protected keys and verified TLS recovery |
| SEC-T65 | Request private file or management path | No disclosure |
| SEC-T66 | Saturated HTTP pool and expensive authentication | Bounded admission; recovery and DB capacity protected |
| SEC-T67 | Worker memory growth, recycle or crash | Safe replacement, bounded restart, no state leakage |
| SEC-T68 | Drain interrupted with committed and uncommitted actions | Preserve durable outcomes; fence stale claims; no blind replay |
| SEC-T69 | Cleanup cannot establish safe state | Worker never reused; sanitized alert |
| SEC-T70 | Rollback with obsolete permissions or missing independent authority | Remain closed until reconciled |

## 21. Approval and next artifact

Proposed decisions include password and session policy candidates, separate administrator permission bundles, mandatory MFA, authenticated encryption and keyed lookup, initial abuse limits, provider egress controls, runtime isolation and ten compatibility controls. Exact algorithms and settings depend on selected release validation; no package installation, application code, live provider requests, SMTP sends, infrastructure changes, penetration testing or legal review performed. All 70 fixtures are unexecuted. Previous approved documents remain unchanged. Additional proposals are SEC-RR01–08, SCV11–15 and SEC-T55–70. Approval accepts RR-R03 at documentation level only, not M00 or M01. Next: RR-R04 DEVELOPMENT_GUIDELINES_v0.2.0.md after owner approval. Targeted account/admin requirements reconciliation must be completed before M00 closure.


## 22. J3 — accepted identity and access policy

This amendment controls conflicting historical approval/next-artifact language in §§1,4,6,14,20–21. J0–J2 and API_DESIGN v0.3.0 are accepted at documentation level; this security revision is a draft. No candidate parameter becomes a measured or approved value.

| Actor | Public information / labeled synthetic previews | Real research / feedback | Own controls / privacy |
|---|---|---|---|
| Guest | Allowed subject to publication rights | Denied | Public privacy guidance only |
| Unverified | Allowed | Denied | Restricted own controls and identity-verified own privacy requests |
| Verified active | Allowed | Current authority, rights and activation required | Authorized own controls and identity-verified requests |
| Suspended | Public only | Denied | Restricted identity-verified privacy channel; no general login |

Apply at admission, sensitive action, commit and output across REST, Inertia, history, cache, jobs and replay. Navbar-only search; canonical web `/instruments/{instrument_id}`; REST unchanged; no alias selected. Essential evidence free for authorized visible events. No B1 activation by access grant.

Registration atomically commits unique unverified account and durable verification intent. Generic throttled recovery/resend; no enumeration. GET confirmation non-consuming; explicit POST atomically consumes purpose-bound token and commits verification plus one logical welcome intent. Concurrent confirmations cannot duplicate credit or intent. Mail failure does not roll back identity; ambiguous SMTP can duplicate transport. No automatic login from token alone. After login or verification use homepage or currently authorized internal return; reject external, malformed or unauthorized destinations, including encoded bypasses; no forced Radar. Proposed implementation must validate normalized destination against allowed internal routes at navigation time.

Password change requires recent authentication, current credential verification, password policy and atomic credential generation update with affected session revocation. Reset retains existing single-use and no automatic login controls. Profile PATCH cannot replace password/email. Email replacement follows accepted API action contract: one pending change per account, authorized cancellation or replacement fences prior token, old verified address remains until new address verified and transactional uniqueness succeeds. Bind token to account, purpose and pending generation; GET non-consuming; confirm under current authority, atomic replacement, affected session revocation and safe old-address notice intent. Expiry duration and exact token/session binding remain unresolved; do not activate until reviewed. No raw address disclosure on uniqueness conflict.

Own-session listing uses safe opaque references, current-device marker and minimal activity metadata; never expose credentials, raw IP or token. Revoke own named session including other devices; repeat safe, cross-account generic denial. Revocation and mutation ordering must be tested using committed independent connections; stale workers cannot authorize subsequent protected output. Bulk semantics and exact representation pending. No recall of delivered bytes.

Privacy channel: identity proof, scope and recovery mechanism remain unresolved; no general session restored for suspended accounts. Fail closed with public guidance if safe channel unavailable. Durable own requests use submitted/pending/completed/failed; 202 is durable acceptance only. Proposed fulfillment controls: restricted reviewer checks identity, purpose, lawful scope, current deletion authority and backup reconciliation before completion; failure remains truthful, no automatic completion on enqueue. No new retention period or processor approval. Restore cannot resurrect deleted data or revoked access. Feedback only verified active, optional contact consent distinct, raw text excluded from telemetry. Watchlist mutations blocked until verified approved per-user/per-list protective limits; atomic ownership, membership, uniqueness and capacity checks under concurrency; no numeric limit selected.

## 23. J3 — privileged action security

Accepted API §22 action categories are not permission keys or role grants. Separate guard, MFA, current scoped grant and restricted audit apply to every action. Proposed role bundles in §6 cannot confer access automatically. No generic CRUD, arbitrary SQL/PHP, forced matches, secret reveal or rights/quota override.

| Action category | Security contract |
|---|---|
| Operational / audit / mail diagnostics read | Separate scoped read, bounded sanitized projection, audit before disclosure |
| Masked user lookup | Separate read grant, masked default; no cross-purpose disclosure |
| Sensitive reveal | Separate field/purpose grant, recent auth, reason, restricted audit before output; no secrets; high-risk reveal also independent approval |
| Suspension / session revocation / protective containment | Scoped mutation, reason and mandatory audit, current target authority; immediate protective hold distinct from restoration |
| Correction replay | Bounded scope, current generation, durable intent, no manual event truth override |
| Configuration / content revision | Allowlisted change, expected version, rights and scope checks; high-risk changes independently approved |
| Restoration / hold release / permission escalation / MFA recovery | Independent approval, recent auth, reason, evidence and current authority; no self-escalation |

Bind approval to exact intent, target, expected version/generation and evidence; material change invalidates approval. Reviewer must be distinct, currently authorized and independent of requester; no self-approval or single-operator exception. Exact reviewer eligibility, high-risk classification beyond accepted API categories, permission keys and role assignments remain unresolved. If independent approval unavailable, block high-risk action. Protective containment must not wait for reopening approval or obsolete client version: use authoritative scope and transactional fencing with audit. No emergency access bypass of these controls. Mandatory audit failure blocks affected privileged mutation; privileged read/reveal requires audit before disclosure. Recheck grants, evidence, approval and generation at execution and commit/output; revoked queued intent cannot execute. Preserve §§16–20 cleanup/discard and independent recovery evidence.

## 24. J3 — mutation and measurement security

Apply accepted API §23: 409 invalidated snapshot, incompatible idempotency reuse or safe domain conflict; 412 stale supplied required version; 428 missing required version (PRECONDITION_REQUIRED accepted in API revision); 422 invalid fields, 400 malformed syntax. Authenticate and authorize before disclosive precondition errors; generic 404 where appropriate. Proposed version mapping accepted at documentation level: watchlist PATCH/DELETE, profile PATCH, config/content revisions, target-state admin changes and approval-bound intents. Membership PUT/DELETE use transactional ownership/capacity and membership generation invalidation; no invented header. Replay checks current authority, fingerprint and safe projection; no blind retry after ambiguous commit. 202 is durable intent only. 503 when safe authority unavailable. Exact error precedence and new action schemas unresolved. No new URLs selected.

Preserve WMR, ACT-001/002, VER-001/002 and mature D7/D30 from SUCCESS_METRICS v0.3.0. Registration completion is committed account creation; first verification separately measured, no duplicate credit from email replacement or mail delivery. ACT-001 168h from registration; eligible unverified accounts retained. Valid authorized research render required, HTTP success alone insufficient; synthetic previews excluded. Minimal approved pseudonymous analytics separate from restricted audit; no raw email, tokens, session identifiers, feedback text, private watchlist contents or sensitive reveal data. Missing telemetry not zero. Legal basis, retention and processor evidence pending.

## 25. J0 traceability and additional acceptance specifications

| Policy | Exact owner direction | Security mapping |
|---|---|---|
| J0-P01  |  Canonical instrument web route `/instruments/{instrument_id}` | §22 |
| J0-P02  |  Require email verification before research | §22 |
| J0-P03  |  Guest access limited to public information and synthetic previews | §22 |
| J0-P04  |  Guest feedback: registered users only | §22 |
| J0-P05  |  Defer numeric watchlist limits until capacity evidence | §22 |
| J0-P06  |  Defer exact privacy and retention periods to legal review | §24 |
| J0-P07  |  Feedback eligible only for verified accounts | §22 |
| J0-P08  |  Post-login and post-verification homepage or safe authorized return | §22 |
| J0-P09  |  One logical welcome email after verification | §22 |
| J0-P10  |  Recent authentication; verify new email before replacing old address | §22 |
| J0-P11  |  View and revoke own sessions; support logout from other devices | §22 |
| J0-P12  |  Suspended accounts blocked from research; safe restricted privacy request channel retained | §22 |
| J0-P13  |  Granular administrator permissions, deny by default | §23 |
| J0-P14  |  Masked by default; separately authorized, justified and audited sensitive reveal | §23 |
| J0-P15  |  Independent approval for high-risk privileged changes; no self-escalation | §23 |
| J0-P16  |  Activation 168 hours from account creation; measure verification separately | §24 |
| J0-P17  |  Durable privacy request, status tracking and reviewed fulfillment | §22 |
| J0-P18  |  Require verified protective watchlist limits before activation | §22 |

All original SEC-D01–08, SEC-RR01–08, SCV01–15 and SEC-T01–70 remain. SCV evidence remains open; additional specifications below are proposed NOT_RUN and supplement existing SCV02/03/05/07/10/11–15.

| ID | Scenario | Expected result |
|---|---|---|
| SEC-T71 | Guest/unverified direct or cached research | No protected output; feedback denied |
| SEC-T72 | Concurrent registration and verification | Atomic intents; GET non-consuming; one welcome |
| SEC-T73 | Unsafe return | Homepage fallback; no open redirect |
| SEC-T74 | Password change concurrent with revocation | Current credential generation; affected sessions revoked |
| SEC-T75 | Email change cancel or replace race | Old address retained until verified unique commit; stale token denied |
| SEC-T76 | Own-session listing and revocation | No token disclosure; cross-account denial; stale output blocked |
| SEC-T77 | Suspended privacy channel | Identity verified restricted scope only; no general login |
| SEC-T78 | Privacy fulfillment and restore | Pending not completed; no resurrection |
| SEC-T79 | Watchlist concurrent capacity | Absent limits block; no overflow |
| SEC-T80 | Masked read and sensitive reveal | Separate grant, reason, recent auth and audit before output |
| SEC-T81 | High-risk approval stale or self-issued | Blocked; no single-operator exception |
| SEC-T82 | Immediate protective hold | Authorized containment without reopening approval; audit and fence |
| SEC-T83 | Version and replay conflicts | 409/412/428 distinct; no existence leakage or stale authority |
| SEC-T84 | Verification and telemetry | No clock reset, duplicate credit or sensitive payload |
| SEC-T85 | Recovery without independent authority | Remain contained; no obsolete permissions or mail |

## 26. Reconciliation and review boundary

R02–04 and R06 addressed at policy/contract level, not closed. R01 canonical route and R05 accepted J2 preserved; R07 separate 1.5x headroom and 60-minute peak soak; R08 exact comparisons/all ties/ordinal ordering; R09–14 historical and evidence obligations retained. ADR-001–010, A01–04, CP-RC01–07, IA/DS/PS/WF obligations, RR-C01–08, CV01 partial/CV02–14 open, SCV01–15 open, OBS-C01–06, PV01–14, DL01–26 unverified and LR01–06 open remain. B0/B1/F/X unchanged; no local financial indicator fallback, advice, AI or billing activation. Exact source dependency index below; historical references remain historical. No code, infrastructure, live provider calls, legal review or tests performed. M00/M01 open; production implementation requires both accepted and explicit authorization; external release independently gated. Owner review required before next artifact; J3 not complete.

| Logical dependency | Version | Exact file |
|---|---|---|
| SYSTEM_ARCHITECTURE | 0.3.0 | `SYSTEM_ARCHITECTURE_v0.3.0.md` |
| TECH_STACK | 0.2.0 | `TECH_STACK_v0.2.0.md` |
| DEPLOYMENT | 0.3.0 | `DEPLOYMENT_v0.3.0.md` |
| COMPLIANCE_POLICY | 0.1.0 | `COMPLIANCE_POLICY.md` |
| DATA_LICENSING | 0.1.0 | `DATA_LICENSING.md` |
| DATABASE_DESIGN | 0.1.0 | `DATABASE_DESIGN.md` |
| API_DESIGN | 0.3.0 | `API_DESIGN_v0.3.0.md` |
| BACKGROUND_JOBS | 0.2.0 | `BACKGROUND_JOBS_v0.2.0.md` |
| ADR-001 | 1.0.0 | `ADR-001.md` |
| ADR-001_RECONCILIATION_AUDIT | 0.1.0 | `ADR-001_RECONCILIATION_AUDIT_v0.1.0.md` |
| FUNCTIONAL_REQUIREMENTS | 0.3.0 | `FUNCTIONAL_REQUIREMENTS_v0.3.0.md` |
| NON_FUNCTIONAL_REQUIREMENTS | 0.2.0 | `NON_FUNCTIONAL_REQUIREMENTS_v0.2.0.md` |
| API_QUOTA_STRATEGY | 0.2.0 | `API_QUOTA_STRATEGY_v0.2.0.md` |
| EVENT_LIFECYCLE | 0.1.0 | `EVENT_LIFECYCLE.md` |
| SECURITY | 0.2.0 | `SECURITY_v0.2.0.md` |
| PRD | 0.3.0 | `PRD_v0.3.0.md` |
| FEATURE_MATRIX | 0.3.0 | `FEATURE_MATRIX_v0.3.0.md` |
| USER_JOURNEYS | 0.3.0 | `USER_JOURNEYS_v0.3.0.md` |
| SUCCESS_METRICS | 0.3.0 | `SUCCESS_METRICS_v0.3.0.md` |
| J0_OWNER_POLICY_DECISIONS | 0.1.0 | `J0_OWNER_POLICY_DECISIONS.md` |
| M00_FINAL_DOCUMENTATION_AUDIT | 0.1.0 | `M00_FINAL_DOCUMENTATION_AUDIT.md` |
| LEGAL_REVIEW_CHECKLIST | 0.1.0 | `LEGAL_REVIEW_CHECKLIST.md` |
| ADR-002 | 0.1.0 | `ADR-002.md` |
| ADR-003 | 0.1.0 | `ADR-003.md` |
| ADR-004 | 0.1.0 | `ADR-004.md` |
| ADR-005 | 0.1.0 | `ADR-005.md` |
| ADR-006 | 0.1.0 | `ADR-006.md` |
| ADR-007 | 0.1.0 | `ADR-007.md` |
| ADR-008 | 0.1.0 | `ADR-008.md` |
| ADR-009 | 0.1.0 | `ADR-009.md` |
| ADR-010 | 0.1.0 | `ADR-010.md` |
| INFORMATION_ARCHITECTURE | 0.2.0 | `INFORMATION_ARCHITECTURE_v0.2.0.md` |
| DESIGN_SYSTEM | 0.2.0 | `DESIGN_SYSTEM_v0.2.0.md` |
| PAGE_SPECIFICATIONS | 0.2.0 | `PAGE_SPECIFICATIONS_v0.2.0.md` |
| WIREFRAMES | 0.2.0 | `WIREFRAMES_v0.2.0.md` |
| OBSERVABILITY | 0.1.0 | `OBSERVABILITY.md` |
| TESTING_STRATEGY | 0.2.0 | `TESTING_STRATEGY_v0.2.0.md` |
| PRODUCT_ROADMAP.md | 0.2.0 | `PRODUCT_ROADMAP_v0.2.0.md` |
