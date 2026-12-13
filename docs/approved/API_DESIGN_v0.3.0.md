---
project: Seeknail
document: API_DESIGN
artifact: '031'
version: 0.3.0
status: draft
last_updated: 2026-12-13
dependencies:
  SYSTEM_ARCHITECTURE: 0.3.0
  TECH_STACK: 0.2.0
  DEPLOYMENT: 0.3.0
  SECURITY: 0.2.0
  DEVELOPMENT_GUIDELINES: 0.2.0
  TESTING_STRATEGY: 0.2.0
  BACKGROUND_JOBS: 0.2.0
  COMPLIANCE_POLICY: 0.1.0
  DATABASE_DESIGN: 0.1.0
  ADR-001: 1.0.0
  ADR-001_RECONCILIATION_AUDIT: 0.1.0
  FUNCTIONAL_REQUIREMENTS: 0.3.0
  NON_FUNCTIONAL_REQUIREMENTS: 0.2.0
  DATA_DICTIONARY: 0.2.0
  EVENT_LIFECYCLE: 0.1.0
  EVENT_SCORING: 0.2.0
  INDICATOR_SPEC: 0.2.0
  PRODUCT_SCOPE: 0.2.0
  API_QUOTA_STRATEGY: 0.2.0
  API_DESIGN: 0.2.0
  PRD: 0.3.0
  FEATURE_MATRIX: 0.3.0
  USER_JOURNEYS: 0.3.0
  SUCCESS_METRICS: 0.3.0
  INFORMATION_ARCHITECTURE: 0.2.0
  DESIGN_SYSTEM: 0.2.0
  PAGE_SPECIFICATIONS: 0.2.0
  WIREFRAMES: 0.2.0
  J0_OWNER_POLICY_DECISIONS: 0.1.0
  M00_FINAL_DOCUMENTATION_AUDIT: 0.1.0
  OBSERVABILITY: 0.1.0
  AGENTS: 0.1.0
  DATA_LICENSING: 0.1.0
  LEGAL_REVIEW_CHECKLIST: 0.1.0
  PUBLIC_BETA_STRATEGY: 0.2.0
  DECISION_LOG: 0.1.0
  ADR-002: 0.1.0
  ADR-003: 0.1.0
  ADR-004: 0.1.0
  ADR-005: 0.1.0
  ADR-006: 0.1.0
  ADR-007: 0.1.0
  ADR-008: 0.1.0
  ADR-009: 0.1.0
  ADR-010: 0.1.0
  PRODUCT_ROADMAP.md: 0.2.0
---
# Seeknail — API Design

**Find patterns, not predictions.** | seeknail.net

## 1. Authority and scope

Artifact 031 follows owner approval of 030. This is a proposed HTTP contract, not application code, an executable OpenAPI definition or a public developer API commitment. B0 is authenticated research of supported IDX equities and completed daily events, with public information available without login. Guests and unverified accounts have public information and labeled synthetic previews only; protected research requires a verified active account. All released beta evidence is free. B1 provider indicators, breadth and movers are disabled by default. Historical studies, custom screening, market alerts, product AI, billing, trading execution and public bulk redistribution are excluded. M00 and M01 acceptance plus explicit owner authorization precede production implementation; external release has separate gates. Bounded feasibility work requires separate authorization.

## 2. Delivery architecture and Marko integration

Use same-origin Inertia React pages and versioned JSON resources in one Marko modular monolith. Marko routing, api, validation, pagination, authentication, authorization, session and admin packages are selected capability families per TECH_STACK; exact APIs and compatibility remain CV01–14 obligations. No assumed package method names or automatic security guarantees. Controllers validate transport inputs and call shared application services; explicit resource allowlists serialize authorized projections, never raw ORM entities. Domain condition engine remains framework-independent. Web, REST and admin use identical current rights and publication checks. PostgreSQL is authority; Redis is optional cache only. No browser credentials for Equticks, no per-user provider calls, no raw provider proxy. Worker and scheduler entrypoints are internal, not HTTP job triggers available to users.

```mermaid
flowchart TD
 B[Browser] --> W[Inertia controllers]
 B --> R[REST resources]
 A[Admin browser] --> D[Admin controllers and resources]
 W --> S[Shared application services]
 R --> S
 D --> S
 S --> P[Authorization and current publication policy]
 P --> DB[(PostgreSQL)]
 P -. optional bounded cache .-> C[(Redis)]
 DB --> J[Durable work intents]
 J --> K[Internal workers]
 K --> G[Controlled provider gateway]
```

## 3. Protocol conventions

Proposed base `/api/v1` for browser JSON; `/admin/api/v1` for restricted admin JSON; ordinary web routes are unversioned and Inertia protocol-compliant. JSON UTF-8, HTTPS, snake_case fields, uppercase event and reason codes, opaque UUID domain IDs, ISO 8601 UTC instants and YYYY-MM-DD session dates interpreted in verified exchange calendar (IDX Asia/Jakarta). Decimal financial values are strings, not JSON floats; counts bounded integers, large counters/generations strings if beyond safe JS integer range. No invented timestamps; nullable observation time accompanied by reason. Required nullable fields differ from absent optional fields. Explicit resource schema per operation; unknown mutation fields rejected to prevent mass assignment. GET safe and read-only; POST creates or requests action; PUT replaces named membership or approved representation; PATCH bounded partial update; DELETE removes named resource or membership. No GET mutation. Content negotiation and Inertia redirects must not cause JSON clients to receive HTML login pages. Proposed API version changes: additive optional fields only within v1, breaking semantics require new version and documented transition; clients tolerate unknown response fields but not unknown critical states as valid. No external API stability promise during internal development.

## 4. Authentication and authorization

Same-origin secure HttpOnly session cookies, CSRF for every cookie-authenticated mutation including login/logout, session rotation at authentication and privilege change, safe return paths, explicit origin policy. No public token issuance, broad CORS or mobile API in B0. Researcher guard and administrator guard/session separated; admin MFA required before privileged operations, no public admin registration. Default deny, ownership resolved server-side on every request, never trust client user_id or role. Admin role does not imply access to private watchlists or plaintext PII. Sensitive actions require reauthentication as defined in SECURITY. Public routes only published content and approved account entry flows. Unverified accounts have restricted own security controls and identity-verified privacy access only; suspended accounts have no general account access and require a restricted privacy channel (design pending). Unauthorized resource identifiers return generic 404 where existence disclosure would leak; otherwise 403. Session expiry returns 401 JSON or safe Inertia authentication flow. Rate-limit login, reset, resend and sensitive actions without enumeration; exact thresholds pending capacity/security approval.

## 5. Response and error contract

Successful JSON reads use `data` and `meta`; collection `data` is array, detail object. `meta.request_id` opaque correlation ID; `meta.as_of` response authority snapshot instant, not provider observation time. Collection metadata includes pagination, scope and applicable coverage/freshness. Mutations return committed representation or 204 with no body; 201 Location for created resource, 202 only for durably accepted asynchronous intent with authorized status reference. Never claim job completion or email delivery on acceptance. Errors use `error.code`, safe localized `error.message`, optional allowlisted `error.fields` and `meta.request_id`. No stack traces, SQL, upstream bodies, secrets, token values or private data in errors. Inertia validation uses protocol-appropriate redirect/error props, sharing same validation and safe messages, not forced JSON envelope.

| HTTP | Proposed code | Meaning |
|---|---|---|
| 400 | INVALID_REQUEST | Malformed JSON/query/cursor syntax |
| 401 | AUTHENTICATION_REQUIRED | Missing or expired session |
| 403 | ACCESS_DENIED | Known permitted-to-disclose action forbidden |
| 404 | NOT_FOUND | Missing or non-disclosable resource |
| 409 | SNAPSHOT_INVALIDATED / VERSION_CONFLICT | Restart invalidated read or resolve domain conflict; never substitute for 412/428 |
| 412 | PRECONDITION_FAILED | Supplied required version is stale |
| 428 | PRECONDITION_REQUIRED (proposed code) | Required version absent |
| 409 | IDEMPOTENCY_CONFLICT | Same key with different intent |
| 422 | VALIDATION_FAILED | Unsupported filter, invalid range or field |
| 429 | RATE_LIMITED | Seeknail request limit, Retry-After if known |
| 503 | SERVICE_UNAVAILABLE | No safe read/write possible; retry if appropriate |
| 500 | INTERNAL_ERROR | Unexpected failure, sanitized |

Known partial coverage or missing observation is a successful domain response with explicit availability, not an HTTP failure. Disabled optional feature has no active route/capability; known disabled request returns generic 404 or capability state via bootstrap. Upstream 502/429 is not automatically propagated as client error; stored authorized data may remain usable with truthful freshness. Do not conflate upstream quota with user rate limit.

## 6. Research endpoint registry

All paths below relative to `/api/v1`. R = authorized researcher; P = public approved content; C = conditional disabled B1. Route names and limits are proposals, not deployed endpoints.

| Method and path | Access | Contract / requirement |
|---|---|---|
| GET /capabilities | R | Enabled features, approved limits, available scope; FR-024 |
| GET /events | R | Radar/history, filters and cursor; FR-001–003 |
| GET /events/{event_id} | R | Current authorized detail, lifecycle, explanation and evidence; FR-004–006 |
| GET /events/{event_id}/revisions/{revision_id} | R | Explicit historical authorized evidence, never active by implication; FR-006/025 |
| GET /instruments | R | Stored supported ticker/name search; FR-007 |
| GET /instruments/{instrument_id} | R | Identity, quote and available series context; FR-007/008 |
| GET /instruments/{instrument_id}/candles | R | Bounded daily chart and textual alternative; FR-008 |
| GET /instruments/{instrument_id}/events | R | Same event service scoped to instrument; FR-010 |
| GET /instruments/{instrument_id}/indicators | C | Individually approved provider values; FR-009 |
| GET /pulse | R | Basic supported subset quotes and counts; FR-011 |
| GET /pulse/breadth | C | Verified provider breadth only; FR-012 |
| GET /pulse/movers | C | Verified factual provider movers only; FR-013 |
| GET /watchlists | R | Own lists; FR-014 |
| POST /watchlists | R | Create own list; FR-014 |
| GET /watchlists/{id} | R | Own list and members; FR-014 |
| PATCH /watchlists/{id} | R | Rename with version check; FR-014 |
| DELETE /watchlists/{id} | R | Delete own list only; FR-014 |
| PUT /watchlists/{id}/members/{instrument_id} | R | Idempotent add; FR-014 |
| DELETE /watchlists/{id}/members/{instrument_id} | R | Idempotent remove; FR-014 |
| GET /watchlists/{id}/events | R | Current membership, shared event policy; FR-015 |
| POST /feedback | R | Minimal accepted feedback; FR-018 |
| GET /public/status | P | Actual beta status; FR-019 |
| GET /public/methodology/{rule_id}/{version} | P | Approved rule explanation, no restricted data; FR-020 |
| GET /public/glossary | P | Approved definitions; FR-020 |
| GET /public/legal/{document} | P | Reviewed published version; FR-021 |

Public information may be delivered exclusively through Inertia/server pages if JSON adds no need; equivalent behavior required. No anonymous research endpoint implied. Search uses local authorized registry; unsupported and unavailable distinguished without upstream fallback. No raw dumps or unrestricted export.

## 7. Filtering, pagination and bounded reads

Events accept `event_type` repeated values, `symbol` repeated qualified symbols, `from`, `to`, `limit`, `cursor`. AND across dimensions, OR within approved multi-select dimension. Date range inclusive by eligible session date; reject reversed or unsupported values, do not silently broaden. Default latest available authorized session scope, not necessarily today; response states effective range. Neutral ordering session date DESC, canonical qualified symbol ordinal ASC, event type ASC, stable event ID ASC. No score/magnitude sort or paid boost. Proposed default 25, maximum 100 events/page; search default 20 maximum 50; chart maximum 252 eligible sessions/request, subject to rights and measured capacity, not entitlement to collect history. Watchlist capacity and history retention remain owner decisions. Reject excessive bounds with actionable error, disclose available range; never silently truncate. Essential evidence of a visible event is not subject to chart browse limit.

Use keyset cursor with opaque integrity-protected token or server-side reference, bound to normalized filters, actor/audience, membership version where applicable, authority snapshot, last sort tuple and expiry. Proposed 15-minute cursor lifetime, not final SLA. Cursor never grants authorization. Check current rights, holds, event heads and membership on every page; invalidate affected snapshot and return 409 restart when consistency cannot be maintained. Expired cursor also requires restart; malformed cursor 400. No stale cached rows or counts after revocation. Return `next_cursor`, `has_more`, effective filters and scope; count only if exact within stated authorized snapshot, otherwise null with reason. Empty results distinguish complete no-match from partial, unavailable and withheld limitations. Do not reveal restricted counts or existence through metadata.

## 8. Event summary and evidence resources

Summary includes event_id, revision_id, instrument_id, qualified_symbol, display_name, event_type, rule_id/version, timeframe D, session_date, lifecycle, publication disposition where disclosable, evidence link, deterministic Indonesian summary, freshness and correction notice. No proprietary score or recommendation. Detail must resolve same revision as summary or explicitly signal newer revision and require refresh; never combine old summary with new evidence. Active detail includes exact operands, units, current/prior window session identities, comparison operator and threshold, method version, provider/derived origin, authorized source revision references, finality and adjustment context, observation/detection/publication timestamps as known, limitations and methodology link. Expose safe opaque lineage references rather than raw provider payloads. For extrema all tied occurrence sessions chronological. Evidence available free to authorized readers.

Synthetic volume detail fragment (not a provider payload):

```json
{"data":{"event_type":"VOLUME_SPIKE","rule_id":"EVT-001","timeframe":"D","lifecycle":"confirmed","publication":"eligible","measurement":{"origin":"seeknail_derived","method":"NUM-BASIC-v1","current_volume":"210","prior_sum":"2000","prior_count":20,"prior_mean":"100","ratio":{"numerator":"4200","denominator":"2000","decimal":"2.1"},"operator":">","threshold":"2","unit":"synthetic_volume_unit"}},"meta":{"synthetic":true}}
```

Illustrative fragment omits required identity and lineage fields; production schema must include them. Compare 20V > 2S with positive S, exact arithmetic; 21 compatible completed bars, current excluded. Breakout/breakdown strict close versus prior extrema; equality not matched. NUM-BASIC-v1 exact decimal lexemes and rational operands; 34 significant digits half-even only derived representation, never comparison. Chart conversion to JS number display-only. No local RSI/EMA/MACD or hidden fallback in serializers, SQL or React.

## 9. Lifecycle, coverage and freshness

Current active reads require selected current confirmed/corrected revision, valid evidence, authorized rights and no blocking holds. Suspended direct detail returns neutral hold notice without suspect magnitude; retracted detail returns retraction notice and only permitted historical context; reinstatement corrected same event ID. Rights/access withheld returns generic response without existence leak. Historical revision access explicitly historical, current authorization checked. Multiple holds independent. Publication eligibility is not actual publication. No provisional events. Use authoritative database visibility at response selection; define concurrent response linearization at final authority check, do not promise recall of already delivered bytes. Cache and pagination cannot extend authorization.

Coverage resource fields: manifest reference/version, authorized universe and date/rule scope, cutoff, expected, matched, not_matched, unavailable, pending, failed, valid coverage ratio and limitations. Each expected entry counted once at current generation; disabled/deferred excluded prospectively, missing/failed retained. Zero expected yields null/N/A. Example synthetic 300 expected, 240 valid, 40 unavailable, 10 pending, 10 failed = 80%; matched and not_matched separately provided in actual response. Evaluation coverage distinct from publication limitations; if counts themselves restricted, suppress rather than infer. Freshness fields distinguish observation instant, session date, receipt, validation and publication instants, known/unknown delay, stale/missing status and cutoff. Unknown is not zero. No stale result presented as current.

## 10. Charts and Pulse

Candles require explicit compatible series selection or server-declared default with basis; timeframe D only. Return ordered validated completed bars with decimal OHLCV, session date, revision reference, units, adjustment and completion context; gap list for missing expected sessions and authorized available range. No synthetic fill, no incompatible splice, no inferred holiday. Text alternative shares same data. Quote observation time may be null with reason; receipt time separate. Pulse returns supported subset identity/version, eligible count, valid comparable quote count, positive/negative/unchanged counts and missing/incomparable count with basis and timestamps. Missing quote not unchanged; do not claim full-market breadth. Conditional breadth/movers use verified provider contract and factual ordering only; no local reconstruction or advisory rating. Conditional indicators require verified methodology/parameters/units/session/finality/revision/rights; unavailable if missing, no local formula. Optional failure does not break B0.

## 11. Account and transactional mail interfaces

Proposed same-origin web actions (JSON equivalents only if needed): POST /register, /login, /logout, /forgot-password, /reset-password, /email/verification/resend, /email/verification/confirm; GET /account, PATCH /account, POST /account/privacy-requests, GET /account/privacy-requests/{id}. Verification link GET may show confirmation page but must not consume token; POST consumes expiring single-use token. Avoid token logging/referrer leakage, enumeration and open redirects. Registration creates durable account and verification intent atomically; welcome intent once logically after successful verification. SMTP failure does not undo account creation; response distinguishes queued from delivered. Reset/resend generic accepted response regardless of account existence; throttle. No plaintext PII in resource defaults; own account may reveal necessary authorized fields after policy checks. Privacy request status submitted/pending/completed/failed, never claim deletion until verified. Research and feedback require verified active accounts. registration_completed means committed account creation; first committed verification is separately measured. Verification and one logical welcome intent commit atomically; SMTP delivery is not exactly once. No market alert or marketing email activation.

## 12. Restricted administration

Separate `/admin/login` and admin session/MFA flows. All paths below relative to `/admin/api/v1`; explicit permission per operation, audit privileged access and mutations. No generic CRUD over canonical tables.

| Method/path | Purpose |
|---|---|
| GET /health, /ingestion-attempts, /evaluations, /coverage, /quota, /jobs | Sanitized bounded operational views FR-026 |
| GET /incidents; POST /incidents | Inspect/create incident FR-027 |
| POST /incidents/{id}/containment-requests | Durable scoped containment; synchronous hold before acknowledging when required |
| POST /incidents/{id}/restoration-requests | Verified recovery and approval, not immediate restore |
| POST /corrections/{id}/replay-requests | Bounded authorized replay intent; no force match |
| GET /operations/{id} | Authorized asynchronous request status |
| GET /users; GET /users/{id} | Masked user management, reconciliation pending |
| POST /users/{id}/suspension-requests; POST /users/{id}/session-revocations | Audited authorized actions |
| GET /configuration; POST /configuration/revisions | Versioned allowlisted settings, expected version and reason |
| GET /content; POST /content/revisions | Versioned reviewed public content |
| GET /audit; GET /mail-attempts | Restricted redacted diagnostics |

Separate read, mutation, sensitive reveal and approval permissions. SECURITY role bundles remain candidates; J0 overrides any single-operator exception or optional independent review for high-risk changes. See §22. Configuration cannot bypass provider rights, quotas, budget, approved rule versions or material scope; no arbitrary SQL/PHP, secret display, direct price edits or forced event publication. Require expected version and reason, audit redacted before/after and outcome, atomic authority invalidation where relevant. Rollback cannot restore revoked rights. Account/admin scope extensions pending targeted requirements amendments, not silently approved by route design.

## 13. Mutation consistency and asynchronous contracts

Ownership, capacity, version and uniqueness enforced in database transaction. PUT membership repeated yields same final state; DELETE absent owned membership may return 204 without leaking other accounts. POST creation/feedback/operation requests use proposed Idempotency-Key scoped to actor, operation and canonical request fingerprint; same key/different payload 409; same committed intent returns same logical result only after current authorization recheck. Persist idempotency outcome atomically with effect, protect sensitive fields, retention and key length pending SECURITY. Concurrent capacity checks serialized. Configuration revision POST and watchlist PATCH use expected version (proposed If-Match with opaque version tag; stale 412 PRECONDITION_FAILED); missing required precondition 428. No optimistic success before commit. Durable 202 operation includes operation_id, status accepted, status link; later pending/running/succeeded/failed or safely cancelled where supported. Job transport at-least-once; generation fencing and outbox per 030/032. No client-triggered arbitrary upstream dispatch. Unknown provider quota blocks normal dispatch, not authorized stored reads. No timeout refund.

## 14. Cache, privacy and observability

Default Cache-Control: no-store for authenticated research, admin, account and sensitive responses; public reviewed static content may use bounded caching after policy review. Redis internal cache stores authorized candidate projections only; final current authority check required; bounded DB fallback or safe degradation. No full-page research cache, plaintext PII or shared private responses. Avoid conditional 304 bypass of current rights. Rate limits and query bounds protect DB, separate from provider ledger. No raw request bodies, credentials, tokens, private feedback, PII or unauthorized market payload in logs. Structured request ID, route template, safe outcome, latency, response size, actor class and correlation with authorized operations; redact query strings and headers. Telemetry successful detail/chart rendering distinct from HTTP 200; approved pseudonymous events deduped, no raw user content. Candidate stored read p95 500ms and other NFR targets unmeasured; test bounded pagination, correction races, cache outage and 1.5x approved peak. Localized Indonesian errors, accessibility and no color-only status.

## 15. Inertia page mapping and compatibility validation

Proposed pages `/radar`, `/events/{id}`, `/explore`, `/instruments/{instrument_id}`, `/pulse`, `/watchlists`, `/account`, public landing/methodology/glossary/legal and `/admin/*`. Inertia initial props and partial reloads use same resource projections and policy; never expose raw model or global sensitive props. REST used for chart/search/filter interactions as needed, not duplicate business logic. Browser back/forward cached state must revalidate before showing current restricted evidence; clear sensitive client state on logout and privilege changes. Verify selected Marko tag supports resource allowlists, decimal strings, status/header control, routing conflicts, validation, CSRF, separate guards, admin MFA, pagination and Inertia partial reload behavior. Custom adapters permitted only if equivalent invariants tested. No package installation or runtime compatibility verification performed here. OpenAPI machine-readable contract and generated client may follow approved routes after implementation authorization; this document is not a claim of deployed API.

## 16. Acceptance fixtures (not executed)

| ID | Scenario | Expected result |
|---|---|---|
| API-DT01 | Anonymous research | 401; no data |
| API-DT02 | Public methodology | Approved version accessible |
| API-DT03 | Cross-account list | Generic denial |
| API-DT04 | Admin cookie on user guard | No implicit access |
| API-DT05 | Admin without MFA | Privileged action blocked |
| API-DT06 | Missing CSRF | Mutation denied |
| API-DT07 | Unknown mutation field | 422; no mass assignment |
| API-DT08 | Invalid date range | 422; no broadened query |
| API-DT09 | Oversized page | 422 with limit |
| API-DT10 | Neutral ties | Canonical ordinal order |
| API-DT11 | Cursor tampering | 400 |
| API-DT12 | Cursor reused by other actor | Denied |
| API-DT13 | Correction between pages | 409 restart |
| API-DT14 | Rights revoked during cache hit | No restricted output |
| API-DT15 | Redis outage | Bounded fallback or safe failure |
| API-DT16 | Exact decimal round trip | No float coercion |
| API-DT17 | Volume equality | Not matched |
| API-DT18 | Zero prior sum | Unavailable |
| API-DT19 | Tied extrema | All sessions chronological |
| API-DT20 | Evidence revision mismatch | Refresh or block |
| API-DT21 | Suspended direct link | Notice without suspect value |
| API-DT22 | Retracted event | Excluded active feed |
| API-DT23 | Reinstated event | Same ID corrected |
| API-DT24 | Historical revision rights revoked | Generic denial |
| API-DT25 | Missing expected evaluation | Denominator retained |
| API-DT26 | Zero expected | N/A |
| API-DT27 | Partial empty feed | Not complete no-match |
| API-DT28 | Unknown quote time | Null with reason |
| API-DT29 | Missing quote | Not unchanged |
| API-DT30 | Missing chart session | Explicit gap |
| API-DT31 | Incompatible chart series | No splice |
| API-DT32 | Disabled B1 | No active capability |
| API-DT33 | Enabled missing indicator | Unavailable; no fallback |
| API-DT34 | Optional provider failure | B0 independent |
| API-DT35 | Repeated membership PUT | One membership |
| API-DT36 | Concurrent list capacity | No overflow |
| API-DT37 | Repeated POST same key | One logical effect |
| API-DT38 | Same key different payload | 409 |
| API-DT39 | Stale configuration version | 412 |
| API-DT40 | Failed transaction | No success response |
| API-DT41 | Accepted replay | 202 durable intent only |
| API-DT42 | Unapproved restore | Denied |
| API-DT43 | Admin force match | Denied and audited |
| API-DT44 | Reset enumeration | Generic response |
| API-DT45 | Verification GET | No token consumption |
| API-DT46 | Duplicate verification | One logical welcome |
| API-DT47 | SMTP outage | Account retained; truthful status |
| API-DT48 | Privacy request pending | No deletion claim |
| API-DT49 | Error with upstream secret | Redacted |
| API-DT50 | Inertia versus REST | Same policy and evidence |
| API-DT51 | HTTP 200 failed render | No qualifying research metric |
| API-DT52 | Unknown quota | No normal provider dispatch |
| API-DT53 | Product AI or score field | Rejected |
| API-DT54 | Unreconciled account/admin requirements | M00 remains open |
| API-DT55 | M01 unresolved | No production authorization |

## 17. Approval and outstanding decisions

Proposed decisions: same-origin versioned REST and separate admin namespace, explicit resource envelopes, bounded keyset pagination and cursor invalidation, exact decimal strings, current authority read checks, endpoint inventory, idempotency and version preconditions, account mail and admin interfaces. Numerical page limits and cursor lifetime are candidates, not measured or commercial entitlements. Exact Marko release, route bindings, permission matrix, retention, rate limits, guest policy, account verification access and metrics, admin user/configuration scope and provider contracts remain open. Targeted amendments to FR/PRD-016, FR/PRD-026/027, feature matrix and affected journeys/metrics must be approved before M00 closure. Preserve ADR-001 and reconciliation audit A01–A04. No prior approved document modified; no application code, executable OpenAPI, live provider request, package installation, legal review or acceptance execution performed. Next artifact 032 BACKGROUND_JOBS.md only after owner approval. M00/M01 and separate external release gates intact.


## 18. RR-R07 — HTTP runtime compatibility amendment

This section supplements §§2–5, 9, 13–14 without changing any endpoint, resource envelope, status contract, access policy, numerical representation or business semantics. Section 17 records historical approval context, not the current next artifact. RoadRunner + separate Caddy is the owner-selected preferred runtime, subject to RR-C01–08, CV01–14 and SCV01–15. PHP-FPM and FrankenPHP are contingencies only with explicit owner review. No runtime configuration or implementation is authorized.

- Caddy is the only public HTTP ingress; RoadRunner HTTP is reachable only from approved ingress. RPC, administration, diagnostics and metrics are private or disabled. Validate host, scheme and forwarding metadata against the approved proxy boundary; reject or replace untrusted values. Preserve HTTPS cookie semantics, safe return paths, origin/CSRF controls and rate-limit identity. No direct backend bypass. TLS issuance, renewal, certificate persistence and recovery require evidence; local TLS tests do not prove public ACME readiness.
- Verify the tagged Marko adapter, PHP CLI platform, binary and protocol together. Exercise actual Caddy/RoadRunner HTTP delivery for routing, query/body parsing, content negotiation, Inertia redirects and partial reloads, JSON envelopes, status, Location, cookies, cache and security headers. Preserve REST/Inertia policy and evidence parity; do not force JSON clients into HTML authentication redirects. No assumed framework hooks or new streaming requirement.
- Establish fresh actor, guard, session, CSRF, request, locale, correlation and response context on every request. Admin MFA and current ownership/permissions remain mandatory. No actor-specific process singleton, static cache or stale Inertia props. Enforce current licensing, publication holds and authorization at authoritative mutation and protected output boundaries, including cache hits and historical reads; preserve §9 response ordering and no recall promise. Authority unavailable means safe failure, not stale authorization.
- Explicit transaction ownership; rollback unfinished transactions and reset or discard contaminated connections. Clean up on success, exceptions, cancellation and timeout; discard unsafe workers. Committed mutations survive response failure; resolve retry via existing durable idempotency and current authority. No automatic unsafe proxy retries of mutations. HTTP recycling does not acknowledge CLI jobs. Independent HTTP drain and CLI claim shutdown preserve generation fences and durable outcomes.
- Bound body/header size, query complexity, pagination, admission, pool wait, deadlines, worker memory and database connections. Coordinate proxy and application limits and reserve recovery/CLI capacity, including overlapping releases. Exact limits and keys remain unresolved. Preserve existing application-level 429/503 and other response contracts; transport-level rejection may occur before application execution and must be tested for safe client handling without inventing a new application envelope or status mapping. No upstream quota conflation or silent truncation of essential evidence.

## 19. RR-R07 — NFR source and evidence review

The exact files NON_FUNCTIONAL_REQUIREMENTS.md (v0.1.0) and NON_FUNCTIONAL_REQUIREMENTS_v0.2.0.md (v0.2.0) were reopened. The latter is the controlling logical dependency NON_FUNCTIONAL_REQUIREMENTS@0.2.0; the unversioned filename is the preserved original, not a metadata defect. Historical references to the logical name/version are retained; final dependency audit must resolve them to the versioned file. No NFR amendment is necessary: all 37 requirements and 15 cross-cutting fixtures remain unchanged.

| Review area | Controlling source | Evidence required (not run) |
|---|---|---|
| HTTP adapter and parity | API §§2–5; RR-C01/02 | API-DT50; TEST-T65–67; actual ingress and adapter |
| Sessions and current authority | NFR-001–005; API §§4,9,14 | TEST-T68–78; same generation and concurrent actors, revocation and cleanup |
| Trusted proxy, TLS and private interfaces | NFR-002/004; RR-C04 | TEST-T79–82; private network and TLS evidence |
| Request limits and resource isolation | NFR-013–015; RR-C05/06 | TEST-T86–87,90–91; bounded admission and independent CLI progress |
| Recycling, shutdown and recovery | RR-C07/08; BACKGROUND_JOBS v0.2.0 | TEST-T83–89,92–93; durable outcomes and current authority |

NFR-015 and §12 distinguish 1.5 times approved peak user request rate headroom from a separate 60-minute soak at approved peak. Neither target is measured. Use synthetic data, approved representative workload, concurrent CLI and recovery activity, record offered/completed throughput, p50/p95/p99, errors, timeouts, pool wait, memory, CPU, connections and backlog. No live provider stress tests. Preserve p95 stored reads 500 ms, mobile p75 LCP 2.5 s, monthly availability 99.5%, processing lag p95 15 minutes after validated inputs (commit/publication separately), RPO 24 h and RTO 8 h as candidates. INP 200 ms and CLS 0.1 remain supplemental proposed testing/deployment targets, not newly adopted NFR commitments. No approved peak, host sizing or exact limits inferred.

DATABASE_DESIGN 14. Capacity illustration and resource budgeting contains combined 1.5x/60-minute wording (locate by text if section numbering differs); BACKGROUND_JOBS v0.2.0 §13 retains historical combined wording followed by explicit clarification. Apply NFR-015 as controlling interpretation; carry residual database wording and historical references to final M00 dependency audit for owner-reviewed correction, not silent edits. No stronger combined test is imposed or prohibited; any additional diagnostic needs explicit scope and evidence.

## 20. Reconciliation disposition and gates

RR-R01–06 accepted at documentation level; RR-R07 addressed by this draft pending owner approval. All 55 original API-DT fixture rows retained unchanged; no new API fixture IDs needed because TEST-T65–94 and existing API fixtures cover runtime evidence. All runtime tests remain NOT_RUN. Preserve ADR-001 and audit A01–A04, CP-RC01–07, IA/DS/PS/WF obligations, including canonical instrument route/navbar search, account verification/welcome/privacy/homepage and metrics, admin permissions/action mapping and 409/412/428, guest/feedback/capacity/retention, brand/assets/accessibility, licensing/legal and final runtime/recovery audit. Historical RR-R07 scope only; J3 amendments in §§21–24 control current policy. M00 in progress; M01 open; both accepted plus explicit owner authorization before production implementation; external release independently gated. No code, configuration, dependency installation, live calls, upstream research, benchmarks or tests performed. Next artifact 046 OBSERVABILITY after approval; distinguish Caddy ingress, RoadRunner HTTP pool and independent CLI telemetry. Artifact 047 AGENTS inherits runtime restrictions. Future decision record documents runtime choice without changing ADR-001.


## 21. J3 — account and research contract reconciliation

This amendment controls conflicting historical language in §§1,4,11,13,15,17–20. Existing route registries remain design baselines, not deployed interfaces. No alias or redirect from the former instrument detail route is approved. Global instrument search is navbar-only; `/explore` remains a landing surface, not a second global search. REST instrument paths unchanged. R = verified active researcher with current session, rights, scope and publication authority; C additionally requires individual B1 activation. Guests and unverified accounts cannot retrieve real search results, charts, events, Pulse or watchlists through any transport. Public previews are synthetic and labeled. Feedback requires verified active status. Essential evidence remains free.

### Existing actions and proposed action semantics

All new action descriptions below are proposals for review; no new URL is selected. Existing web actions in §11 remain unchanged. JSON equivalents are not automatically created. For all cookie mutations require CSRF, origin, current authority and allowlisted input. Sensitive actions require recent authentication per SECURITY candidates. Never trust actor IDs supplied by clients.

| Action | Contract and outcome | Concurrency / failure |
|---|---|---|
| POST /register | Atomic unverified account and verification intent; generic safe response; no research access | Unique identity and durable intent; duplicate retry cannot create another account; no enumeration |
| POST /login | Rotate session; verified active → homepage or currently authorized internal return; unverified → restricted verification flow | Generic failure; no open redirect, no forced Radar; suspended denied general login |
| POST /logout | Revoke own session; clear protected client state | Repeat safe; no stale session reuse |
| POST /forgot-password; POST /email/verification/resend | Generic accepted response, throttled, durable intent when eligible | No existence disclosure; deduplication and token policy reviewed |
| POST /reset-password | Consume valid single-use token atomically with password change and affected session revocation | Invalid/expired/replayed token safe denial; no automatic login |
| Verification confirmation GET; POST /email/verification/confirm | GET non-consuming; POST atomically verifies and creates one logical welcome intent | Concurrent confirmations one effect; no extra first-verification credit; no automatic login from token alone |
| GET /account; PATCH /account | Minimal own projection and allowlisted non-sensitive profile changes; no direct email/password replacement | Proposed version requirement for mutable profile; 412 stale, 428 absent |
| Password change (proposed action, route unresolved) | Recent auth, validate current credential and new password; atomic update and affected session revocation | Recheck credential generation at commit; stale supplied version 412; no silent overwrite |
| Email change request / confirm / cancel (proposed actions, routes unresolved) | Recent auth to initiate; retain old verified address; verify new address with single-use confirmation; atomic uniqueness, replacement, affected session revocation and safe old-address notice intent | Proposed one pending change per account; newer authorized request or cancellation fences prior token; expiry duration unresolved; uniqueness conflict safe generic 409; no address disclosure; GET non-consuming |
| Own-session list / revoke (proposed actions, routes unresolved) | Safe opaque own-session references, current-device marker and minimal activity metadata; revoke named own session including another device | No token/IP disclosure; cross-account generic 404; repeat revocation safe; bulk semantics and exact metadata pending |
| POST /account/privacy-requests; GET /account/privacy-requests/{id} | Identity-verified durable own request; submitted/pending/completed/failed; 202 only durable acceptance with authorized status reference | Dedup intent; no deletion claim on enqueue; reviewed fulfillment, backups and current deletion authority |
| Suspended privacy channel (proposed interface, route unresolved) | Restricted identity verification and own request submission/status only; no general session or research restored | Fail closed if identity or channel unavailable; public guidance remains; exact proof and recovery mechanism pending security/legal review |

Email change expiry, token invalidation details, session bulk revocation, exact request schemas and restricted privacy identity proof require owner-reviewed SECURITY/UI reconciliation. Do not activate these actions until contracts and evidence are approved. No new retention periods. Welcome and verification mail failure do not reverse committed identity state; ambiguous SMTP delivery may duplicate transport, not logical intent.

Watchlist create/add and other mutations remain blocked until protective per-user/per-list limits are verified and approved. Transactionally check current ownership, membership, uniqueness and capacity under concurrent writes; no numeric limits selected. Repeated PUT/DELETE preserve logical state; never bypass current authority on retry. Membership changes invalidate affected cursors; 409 restart, no stale counts. Feedback acceptance only after verified active eligibility and commit; no raw feedback in telemetry.

## 22. J3 — administrator action matrix (proposed permission mapping)

The following are action categories, not approved permission keys or role grants. Separate guard, MFA, current explicit scoped grant and restricted audit apply to every row. Deny by default. No self-escalation or single-operator exception. Mandatory audit failure blocks affected mutation; privileged reads/reveals require recorded audit before disclosure. Existing SECURITY bundles do not automatically confer these grants.

| Existing interface or proposed action | Separate grant category | Additional proposed controls |
|---|---|---|
| GET /health, /ingestion-attempts, /evaluations, /coverage, /quota, /jobs | Operational read | Sanitized bounded views |
| GET /incidents; POST /incidents | Incident read; incident create | Separate grants, scoped reason for creation |
| POST /incidents/{id}/containment-requests | Protective containment | Immediate authorized hold when required; durable audit and generation invalidation; no wait for reopening reviewer |
| POST /incidents/{id}/restoration-requests | Restoration request | Recent auth, reason, independent approval and current recovery evidence before execution |
| POST /corrections/{id}/replay-requests | Correction request | Bounded replay, expected generation, no force match; independent approval if high-risk scope or reopening |
| GET /operations/{id} | Scoped operation read | Current grant and target scope, no cross-scope status leak |
| GET /users; GET /users/{id} | Masked user read | No private watchlists or plaintext by default |
| Sensitive reveal (proposed action, route unresolved) | Separate reveal | Recent auth, justification, minimal field projection, mandatory audit; never secrets; high-risk reveal requires independent approval |
| POST /users/{id}/suspension-requests | Suspension request | Reason, recent auth, current target version; protective suspension fences sessions; reversal requires independent review |
| POST /users/{id}/session-revocations | Admin session revocation | Scoped target, reason, recent auth, current authority; protective revocation not privilege escalation |
| GET /configuration; POST /configuration/revisions | Config read; revision request | Allowlist, expected version, reason; high-risk changes independently approved; no rights/quota bypass |
| GET /content; POST /content/revisions | Content read; revision request | Expected version, reason, reviewed publication rights; high-risk publication independently approved |
| GET /audit; GET /mail-attempts | Separate audit read; mail diagnostic read | Redacted bounded projections; no token or secret |
| Permission/MFA recovery changes (proposed actions, routes unresolved) | Separate request and approval grants | Recent auth, independent review, no self-escalation, no bypass |
| Approve/reject high-risk intent (proposed actions, routes unresolved) | Independent approval grant | Reviewer distinct from requester and beneficiary where applicable; current scope, MFA, recent auth, reason and immutable intent/version binding |

Proposed high-risk minimum: privilege escalation, MFA recovery, hold release/restoration, suspension reversal, changes affecting rights/quota/rule activation or protected publication. Exact classification and reviewer eligibility require SECURITY review; ambiguous classification blocks execution. Approval is bound to target, canonical intent, expected version/generation and evidence; material change invalidates approval. Requester and reviewer authority rechecked at execution and commit; revoked grants or stale evidence block. Approval does not substitute for owner scope approval, licensing or legal clearance. If reviewer unavailable, remain blocked. Protective containment may proceed only under explicit current grant with mandatory audit; no automatic reopening. No generic CRUD, direct canonical edits or arbitrary job payload.

## 23. J3 — status, replay and measurement mapping

409 for invalidated snapshots, incompatible idempotency key reuse or safe domain conflict (e.g. capacity or uniqueness); 412 for stale supplied required version; 428 for missing required version. Proposed required version mapping: watchlist PATCH/DELETE, profile PATCH, configuration/content revisions, target-state admin changes and approval-bound intents. Membership PUT/DELETE use transactional ownership and capacity plus membership generation invalidation; no invented required header for these existing idempotent actions. Protective emergency hold must not wait for an obsolete client version: use current authoritative scope and transactionally fence, with audit; exact transport contract pending. Validate malformed inputs as 400, invalid fields as 422, unauthorized as 401/403 or generic 404 as appropriate. Do not leak target existence via precondition errors. No automatic retry of committed mutation after transport failure. Idempotency replay requires current authority, same fingerprint and safe projection; 202 durable acceptance not completion. Retention/key limits unresolved. Current authority unavailable means safe failure (503 where appropriate), not cached authorization.

Preserve §18 persistent-worker isolation, fresh request context, transaction cleanup/discard, independent CLI claims, generation fencing and output authority. Recovery must reconcile independently current rights, deletion, permissions, configuration, quota, revisions and holds; missing evidence blocks reopening. No recall of delivered bytes. Separate NFR-015 headroom and soak obligations unchanged.

SUCCESS_METRICS v0.3.0 controls WMR, ACT-001/002, VER-001/002 and mature D7/D30. registration_completed is committed account creation; email_verification_completed is first committed verification only. ACT-001 168h from registration, eligible unverified accounts retained; no clock reset. HTTP 200 alone does not qualify; valid authorized event detail or validated chart render for WMR, first valid event detail for activation. No synthetic previews, email replacement, welcome delivery or revoked session credit. Minimal approved pseudonymous telemetry separate from restricted audit; no raw email, token, session identifier, feedback text or private watchlist contents. No new retention or processor approval.

## 24. J0 traceability and proposed acceptance additions

| Policy | Exact owner direction | API mapping |
|---|---|---|
| J0-P01 | Canonical instrument web route `/instruments/{instrument_id}` | §15,21 |
| J0-P02 | Require email verification before research | §4,21 |
| J0-P03 | Guest access limited to public information and synthetic previews | §1,21 |
| J0-P04 | Guest feedback: registered users only | §6,21 (narrowed by P07) |
| J0-P05 | Defer numeric watchlist limits until capacity evidence | §13,21 |
| J0-P06 | Defer exact privacy and retention periods to legal review | §14,21,23 |
| J0-P07 | Feedback eligible only for verified accounts | §6,21 |
| J0-P08 | Post-login and post-verification homepage or safe authorized return | §11,21 |
| J0-P09 | One logical welcome email after verification | §11,21 |
| J0-P10 | Recent authentication; verify new email before replacing old address | §21 |
| J0-P11 | View and revoke own sessions; support logout from other devices | §21 |
| J0-P12 | Suspended accounts blocked from research; safe restricted privacy request channel retained | §21 |
| J0-P13 | Granular administrator permissions, deny by default | §12,22 |
| J0-P14 | Masked by default; separately authorized, justified and audited sensitive reveal | §22 |
| J0-P15 | Independent approval for high-risk privileged changes; no self-escalation | §22 |
| J0-P16 | Activation 168 hours from account creation; measure verification separately | §23 |
| J0-P17 | Durable privacy request, status tracking and reviewed fulfillment | §21 |
| J0-P18 | Require verified protective watchlist limits before activation | §13,21 |

All additions below are proposed and NOT_RUN. Original API-DT01–55 remain unchanged.

| ID | Scenario | Expected result |
|---|---|---|
| API-DT56 | Guest/unverified direct research and feedback | No protected output; public synthetic previews only |
| API-DT57 | Canonical instrument navigation | Web /instruments/{instrument_id}; REST unchanged; navbar-only search |
| API-DT58 | Concurrent registration/verification | Atomic account and intents; GET non-consuming; one logical welcome |
| API-DT59 | Unsafe return | Homepage fallback; no open redirect |
| API-DT60 | Concurrent email replacement/cancel | Old address retained until verified unique replacement; stale token fenced |
| API-DT61 | Own session revocation | Current authority denies subsequent output; cross-account denied |
| API-DT62 | Suspended privacy request | Restricted identity channel only; durable status, no false completion |
| API-DT63 | Watchlist limits absent or concurrent excess | Block activation or reject atomically |
| API-DT64 | Admin masked read/reveal | Separate grant, recent auth, reason and audit; no secrets |
| API-DT65 | Independent approval missing or stale | High-risk action blocked; no self-escalation |
| API-DT66 | Protective containment | Immediate authorized hold; no automatic reopening |
| API-DT67 | Preconditions and replay | 409/412/428 distinct; current authority on replay |
| API-DT68 | Verification telemetry | One first verification; registration clock and mature denominator unchanged |
| API-DT69 | Recovery authority unavailable | Remain contained; no stale permission or publication |

### Reconciliation disposition

R01 canonical mapping addressed in draft; R02 account/measurement/privacy policy propagated, restricted channel and exact action interfaces pending; R03 proposed action matrix and independent approval contract pending owner and SECURITY review; R04 status and concurrency mapping proposed, exact schemas/routes pending; R06 guest/feedback/capacity policy propagated, capacity and retention evidence open. R05 J2 accepted; R07–14 remain tracked. No finding is formally closed here. Preserve ADR-001–010, A01–04, CP-RC01–07, IA-RC01–07, DS-RC01–08, PS-RC01–10, WF §7, RR-C01–08, CV01–14, SCV01–15, OBS-C01–06, PV01–14, DL01–26 and LR01–06. M00/M01 open; production implementation requires both accepted plus explicit authorization; external release independently gated. No code, infrastructure, live calls, legal review or application tests performed. Next affected specification only after explicit authorization.
