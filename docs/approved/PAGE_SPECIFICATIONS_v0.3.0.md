---
project: Seeknail
document: PAGE_SPECIFICATIONS
artifact: '036'
version: 0.3.0
status: draft
last_updated: 2026-12-13
dependencies:
  BRAND_GUIDELINES: 0.4.0
  INFORMATION_ARCHITECTURE: 0.3.0
  SYSTEM_ARCHITECTURE: 0.3.0
  TECH_STACK: 0.2.0
  SECURITY: 0.3.0
  API_DESIGN: 0.3.0
  ADR-001: 1.0.0
  ADR-001_RECONCILIATION_AUDIT: 0.1.0
  INDICATOR_SPEC: 0.2.0
  EVENT_SCORING: 0.2.0
  EVENT_LIFECYCLE: 0.1.0
  NON_FUNCTIONAL_REQUIREMENTS: 0.2.0
  PRODUCT_ROADMAP.md: 0.2.0
  DESIGN_SYSTEM: 0.3.0
  PRD: 0.3.0
  FUNCTIONAL_REQUIREMENTS: 0.3.0
  FEATURE_MATRIX: 0.3.0
  USER_JOURNEYS: 0.3.0
  SUCCESS_METRICS: 0.3.0
  PAGE_SPECIFICATIONS: 0.2.0
  WIREFRAMES: 0.2.0
  J0_OWNER_POLICY_DECISIONS: 0.1.0
  M00_FINAL_DOCUMENTATION_AUDIT: 0.1.0
  COMPLIANCE_POLICY: 0.1.0
  DATA_LICENSING: 0.1.0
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
supersedes: 0.2.0
---
# Seeknail — Page Specifications

**Find patterns, not predictions.** | seeknail.net

## 1. Authority and scope

Artifact 036 v0.3.0 supersedes the previous presentation contracts, not their security or data obligations. Artifact 036 translates all 39 approved IA page entries into page contracts. IA identifiers remain stable; PS identifiers use the same suffix. These are requirements, not deployed routes, code or wireframes. Use Marko Inertia React, Tailwind, shadcn/ui and Lightweight Charts; native Marko Admin templates may implement equivalent contracts. All B0 features remain free for authorized researchers. B1 sections require separate activation. Guest research is prohibited; verified active access with current authority is required. §§12–16 control any conflicting historical wording. No billing, market alerts, studies, scores, trading or product AI activation. ADR-001 governs all surfaces. M00 and M01 acceptance plus explicit owner implementation authorization are required before production implementation; external release has independent rights/legal/security/recovery gates.

## 2. Shared page contract

Every page has a descriptive title, one main heading, semantic landmarks, skip link, safe navigation, appropriate loading/error handling and responsive layout. Customer pages share the website-first global navbar, authorized links and normal-flow legal footer. Only the main navbar is sticky (64px candidate); market subnavigation and contextual tabs scroll. Desktop global navigation and search transition to hamburger and search icon at candidate 1024px, or earlier if content does not fit. No customer sidebar or persistent bottom navigation. Account entry uses split editorial composition with 480px maximum form; admin alone uses separate permission-filtered sidebar. Apply approved DS-C01–28, semantic light/dark/system tokens, Plus Jakarta Sans and JetBrains Mono, Indonesian-first copy, 16px mobile gutters and 24–32px desktop gutters. At 320px reflow, no page-wide overflow; tables may have labeled scroll regions. Preserve focus, safe filters and context; no sensitive browser history. Keyboard, screen reader, 200% text zoom, 400% reflow and reduced motion tests required. Essential warnings are not caption-only.

Data dependencies below are logical resource contracts, not mandatory browser requests. Inertia initial props and REST partial reads share authorization and serialization. Research paths in resource references are relative to /api/v1; admin paths relative to /admin/api/v1; account actions are same-origin web actions. Never fetch Equticks from the browser or trigger arbitrary upstream work. Public content may be server-rendered without JSON. No raw models, secrets, unauthorized data or PII in shared props. Current authorization, rights and holds override cache/history; clear sensitive state on logout or privilege change. No-store for protected responses. A final server authority check governs each response; already delivered bytes cannot be recalled.

## 3. Shared interaction and state rules

- Loading: skeleton without invented numbers; announce progress without repeated alerts. Failed request: safe retry, sanitized error and correlation reference where appropriate. Distinguish 401 expired session, 403 permitted-to-disclose denial, generic 404, 422 field errors, 429 throttling and 503 unsafe/unavailable service. Do not expose upstream credentials or stack traces.
- Domain states: valid empty only with complete relevant evaluation; partial empty explicitly says no matches among evaluated inputs; unavailable, pending and failed distinct. Freshness, evaluation coverage, lifecycle and publication are independent. Unknown timestamps/values never become zero or receipt time.
- Filters: repeated event_type/symbol, inclusive from/to, AND across dimensions, OR within dimension. Default latest authorized session scope, not necessarily today. Proposed event page 25/max100, search 20/max50, chart max252 sessions per request; these are API candidates, not history entitlements. Reject invalid ranges, no silent broadening. Opaque cursor bound to actor, filters, membership and authority; 409 invalidation restarts with explanation. No invented totals. Preserve safe filters on return.
- Mutations: CSRF, ownership, allowlisted fields, idempotency and expected version as applicable. Disable duplicate submission while pending, but rely on server transaction. 412 stale version/428 missing precondition reload current state; 409 conflicting intent requires review. 202 means durable accepted work, not completed. Do not show success before commit. Confirm destructive actions by resource and reason where required.
- Display: exact decimal strings authoritative; Indonesian grouping/decimal formatting, verified units, WIB dates/times and distinct receipt/detection/publication times. NUM-BASIC-v1 exact server comparisons, no client financial calculation. Chart conversion only for rendering. No color-only meaning or advice framing.

## 4. Public pages (8)

| ID / route | Purpose and ordered content | Resources, actions and acceptance |
|---|---|---|
| PS-P01 `/` | Beranda: market-oriented editorial introduction, tagline, actual beta/access status, labeled synthetic market preview for guests or authorized stored context for verified users, scope/freshness/coverage where applicable, Radar/Explorer/Pulse/Watchlist entry links, methodology, limitations, CTA, legal footer | Public status; register only if authorized, otherwise explain availability. DS-C02/09/19/21/22/28. Never mix synthetic and actual counts; no protected guest props. No invented coverage, pricing or live claims; mobile stack. FR-019. |
| PS-P02 `/methodology` | Metodologi: source, daily scope, approved rule catalog, data gaps, correction and nonadvice limitations | Approved content, links to exact rule versions and glossary; no restricted observations. DS-C19. FR-020. |
| PS-P03 `/methodology/{rule_id}/{version}` | Detail Metodologi: identity/version, condition, inputs, comparison window, synthetic example, limitations | GET /public/methodology/{rule_id}/{version}; unknown version safe 404; historical method labeled, no implied activation. DS-C08/19. FR-020/006. |
| PS-P04 `/glossary` | Glosarium: searchable plain Indonesian definitions and related methodology | GET /public/glossary; local filtering of approved content; no results distinct from failure. DS-C04/13/19. FR-020. |
| PS-P05 `/status` | Status layanan: actual availability, affected public features, known limitations, update time | GET /public/status; unknown status explicit, no internal health, quotas or secrets. DS-C09/15. FR-019. |
| PS-P06 `/terms` | Ketentuan Penggunaan: reviewed version, effective date, readable sections | GET /public/legal/{document}; only approved publication, no draft presented as binding. FR-021. |
| PS-P07 `/privacy` | Kebijakan Privasi: reviewed purposes, rights/contact and request guidance | Same legal resource; no invented retention or legal guarantees; link account privacy where authorized. FR-021/017. |
| PS-P08 `/disclaimer` | Penafian: limitations, data delay, independent research and no recommendations | Same legal resource; reviewed copy, no assertion disclaimer alone ensures compliance. FR-021. |

Public pages use single-column readable text on mobile and bounded 1120px desktop content (market surfaces may use research width). Legal publication and attribution remain gated. Missing reviewed legal content blocks external release rather than substituting invented text.

## 5. Account entry pages (6)

| ID / route | Content and interaction | Resource and acceptance |
|---|---|---|
| PS-A01 `/login` | Masuk: email, password, show/hide, recovery/register links | POST /login; generic failure, rate limit, rotate session; verified → safe authorized return or homepage, unverified → verification. DS-C03/17. |
| PS-A02 `/register` | Daftar: necessary identity fields, email, password, confirmation, reviewed legal links | POST /register; 15-character minimum, support at least 64, paste/password managers; generic duplicate response; durable account + verification intent, not delivery claim. No mandatory survey. |
| PS-A03 `/verify-email` | Verification pending, masked destination where authorized, resend, logout/recovery | POST /email/verification/resend; generic accepted response, throttle; no protected research until verified; SMTP outage does not undo account. |
| PS-A04 `/verify-email/confirm` | Explicit confirmation, expired/invalid token guidance | POST /email/verification/confirm; GET preview never consumes token; 24h candidate expiry; atomic one-use; one logical welcome intent after first verification. |
| PS-A05 `/forgot-password` | Email input, generic recovery instructions, return to login | POST /forgot-password; same public response regardless of existence, throttle; no inbox delivery guarantee. |
| PS-A06 `/reset-password` | New password/confirmation, token state, return to login | POST /reset-password; 30min candidate expiry, atomic one-use, revoke sessions, security notice, no automatic login. |

All use DS-C02/03/13/15/17/27, FR-016/017/028 and SECURITY. Login/register use split desktop composition with decorative non-live observation motif; mobile compact introduction then form, no full-screen hero. Recovery and verification use simplified form-first shell. Tokens must not leak via logs, analytics, referrers or unsafe redirects. Focus error summary/first invalid field. No remember-me initially. Account creation, verification and delivery distinct. Registration and verification are separate committed events under SUCCESS_METRICS v0.3.0.

## 6. Research pages (12)

### PS-R01 — Radar Pasar `/radar`

FR-001–003/024/030; DS-C01/05/07/09/10/13/16/19. Flagship research destination, verified account; not default website entry. Order: heading/purpose, effective session/scope/freshness/coverage, filters, neutral feed, pagination, methodology. GET /capabilities and /events. Filter event types, qualified symbols and date; apply/reset; preserve safe query on detail return. Only enabled types selectable. Each row/card shows identity, event label, session, native measurement, lifecycle notice and evidence link. Sort session descending, qualified symbol ordinal ascending, event type then stable ID ascending. No magnitude ranking. Desktop inline filter bar and semantic table; mobile explicit apply/cancel filter sheet and sharp stacked cards, visible coverage before list. Complete empty versus partial empty must differ; stale snapshot restarts. Acceptance: same filters produce same authorized order, no stale/retracted/withheld card, no fabricated count. Event opens dedicated page, not modal. DS-C21/22/23 as applicable.

### PS-R02 — Detail Kejadian `/events/{event_id}`

FR-004–006/025/030; DS-C07/08/09/13/19. GET /events/{event_id}. Identity, status/correction, beginner summary, exact measured values and condition, prior window, provenance, limitations, instrument and methodology links. Volume: current volume, prior sum/count/mean, ratio numerator/denominator, strict 20V > 2S with positive S; high/low: current close, prior extrema, all tied occurrence sessions chronological. All require 21 compatible completed eligible daily bars, current excluded, no missing gaps. Equality nonmatch; zero baseline unavailable. Show exact operands and units, method/rule version, authorized revision references, finality/adjustment, known timestamps. Display rounding never determines outcome. No score or future direction. Desktop asymmetric editorial report with prominent native measurement; mobile sequential sections. DS-C25 comparison graphic and annotated historical chart precede progressive exact evidence disclosure. Volume graphic uses consistent zero-based scale for current volume, prior mean and twice-mean threshold; price graphic uses labeled price axis with current close and prior extrema. All tied sessions remain in exact evidence. Graphics and evidence share authorized revision; if chart unavailable disclose and retain authorized exact evidence. No paywall, projections or distorted axes. If revision differs from feed, explicitly refresh or disclose newer revision; never mix evidence. Suspended: notice without suspect values; retracted: notice and permitted history only; withheld: generic response. Acceptance: valid evidence fully accessible, current authority checked, no recommendation.

### PS-R03 — Riwayat Koreksi `/events/{event_id}/revisions/{revision_id}`

FR-006/025; DS-C08/09/19. GET matching revision resource. Clearly historical header, revision and correction context, authorized evidence, link current detail. No active implication or stale values reused as current. Current rights apply even to historical records; generic denial if withheld. Same responsive evidence layout. Acceptance: retracted or superseded history cannot enter active feed; revoked rights block direct URL.

### PS-R04 — Eksplorasi Saham `/explore`

FR-007; DS-C04/06/13/16. GET /instruments; authorized discovery directory, qualified identity and supported scope. Global ticker/name search exclusively in navbar; results link stable instrument ID. No arbitrary provider search or unsupported market inference. Mobile stacked results; desktop semantic table. Distinguish unsupported, no match and service failure. Acceptance: duplicate ticker across markets remains unambiguous; no upstream fanout.

### PS-R05 — Detail Saham `/instruments/{instrument_id}`

FR-007–010; DS-C09/11/12/13/16/19. GET instrument, candles, events; conditional indicators only when activated. Order identity, quote with own time/source, daily chart and accessible table, relevant neutral events, source/methodology. Select compatible series/range within bounds; crosshair and keyboard-accessible range controls; show gaps versus market closure, no synthetic fill or incompatible splice. Quote observation time unknown remains unknown. Exact strings in table, chart coordinates display-only. Neutral markers link authorized event, not buy/sell arrows. Desktop wide embedded chart; mobile responsive chart and labeled table scroll. DS-C24 expanded contextual workspace (no new route), explicit exit, Escape where appropriate, portrait/landscape without forced rotation, accessible values and restored focus/range/scroll only after authority check. Candidate default three months if available, disclose actual range. DS-C26 bookmark opens own-list selector; confirmed membership only. B1 provider RSI/EMA/MACD only verified values; missing unavailable, no local formula. Acceptance: chart failure isolated from other authorized sections; no stale marker or fabricated quote.

### PS-R06 — Ringkasan Pasar `/pulse`

FR-011–013/024; DS-C06/09/10/11/13. GET /pulse, conditional /pulse/breadth and /pulse/movers. Scope/version, eligible instruments, valid comparable quote count, positive/negative/unchanged and missing/incomparable counts, basis/time, limitations. Label supported subset, not full IDX; missing not unchanged. Optional provider breadth/movers only approved factual contract, no local reconstruction or desirability ranking. Continuous editorial sections on desktop and mobile: scope, freshness, coverage, factual counts and limitations, then authorized instrument directory and recent event links using existing Explorer/Radar resources where available. Quote and evaluation coverage are separate denominators; no new provider calls or formulas. No heatmap, index chart or news requirement. Acceptance: optional failure does not break basic Pulse; no invented full-market coverage.

### PS-R07 — Daftar Pantauan `/watchlists`

FR-014; DS-C02/03/06/13/14/15. GET/POST /watchlists; own lists, create, open, rename/delete via approved resource actions. All watchlist mutations blocked until verified protective limits are approved; use server capabilities, no invented limits. Confirm deletion names list; no instrument deletion. Empty guidance to create list. DS-C21 numbered editorial directory, sharp separators, prominent create action; mobile stacked rows. Acceptance: repeated create intent one effect, cross-account access denied, conflict reload.

### PS-R08 — Detail Daftar Pantauan `/watchlists/{id}`

FR-014/015; DS-C04/06/07/09/14/16. GET list and /events; PATCH rename, DELETE list, PUT/DELETE members/{instrument_id}. List title, members, contextual membership selection (not global search), remove, neutral events scoped to current membership. No portfolio/holdings/trade controls. Membership mutation idempotent; cursor invalidated when membership changes. DS-C23 contextual Instrumen / Kejadian teknikal tabs, desktop member table or rows and neutral event list; mobile member rows and event cards. DS-C26 selector with explicit pending/committed state; optional authorized stored quote requires own time/source disclosure. Acceptance: concurrent capacity enforced server-side, no optimistic success or stale membership events.

### PS-R09 — Akun `/account`

FR-017/028; DS-C03/09/15/17/20. GET/PATCH /account; own minimal profile, verification state, theme, security/privacy links and logout POST. Email change requires recent authentication, new-address verification, uniqueness and old-address notice where safe; exact action mapping pending. No plaintext shared props. Horizontal Profil / Keamanan / Privasi route tabs across PS-R09–11; asymmetric description/control columns, stacked mobile. Theme preference non-sensitive local state, no account synchronization requirement. Mobile single column. Acceptance: current session/ownership checked, no false completion.

### PS-R10 — Keamanan `/account/security`

FR-017/028; DS-C03/14/15/17. Password and session controls within SECURITY, recent authentication for sensitive action, revoke sessions as authorized. Exact password/session action contracts not enumerated in API_DESIGN; resolve before implementation, no invented endpoint. No persistent remember-me. Acceptance: expired reauthentication blocks action, revoked session cannot read cached protected data.

### PS-R11 — Privasi `/account/privacy`

FR-017/028; DS-C03/09/14/15. POST /account/privacy-requests and GET /account/privacy-requests/{id}. Explain reviewed request types, scope, confirmation, status submitted/pending/completed/failed. No claim deletion on enqueue; reconcile backups and current authority. No unrestricted market data export. Acceptance: own request only, actual verified completion, no sensitive telemetry.

### PS-R12 — Masukan `/feedback`

FR-018; DS-C03/13/15. POST /feedback; category, optional authorized event reference, minimal text, privacy guidance, submit result. No automatic raw provider payload, PII or screenshot attachment. Generic safe failure, idempotent submit. Verified active accounts only; no guest or unverified submission. Acceptance: one logical submission, no raw text in analytics, feedback not investment advice request workflow.

## 7. Administrator pages (13)

All admin pages require separate guard and MFA except entry/challenge, action-level permissions, current authority and redacted audit. DS-C18 for privileged actions, DS-C06/09/13/14/15 for diagnostics. Separate admin sidebar, permission-filtered navigation and explicit admin identity. Desktop bounded tables and detail panels; mobile readable summaries and labeled scroll, no hidden security controls. Admin API resources below are relative to /admin/api/v1. No arbitrary SQL, secret display, forced match, direct canonical edit, arbitrary job payload or quota/rights bypass.

| ID / route | Ordered content and actions | Resource / acceptance |
|---|---|---|
| PS-D01 `/admin/login` | Separate identity/password, generic errors, MFA transition | Approved admin auth flow; no public registration, user cookie insufficient. |
| PS-D02 `/admin/mfa` | TOTP challenge/enrollment/recovery as authorized | Approved MFA flow; no protected props before completion, no bypass. |
| PS-D03 `/admin` | Operational health, coverage, incidents, links | GET /health, /coverage, /incidents; no fabricated uptime; permission-filtered. |
| PS-D04 `/admin/users` | Masked list/detail, scoped suspension and session revocation | GET /users, /users/{id}; POST suspension-requests/session-revocations; reason/audit, sensitive reveal separately authorized; reconciliation pending. |
| PS-D05 `/admin/content` | Current public content, draft revision, review/publish status | GET /content; POST /content/revisions; no legal approval bypass or advisory copy. |
| PS-D06 `/admin/configuration` | Allowlisted settings, current version, proposed diff, reason | GET /configuration; POST /configuration/revisions; version precondition, atomic authority invalidation, no arbitrary overrides. |
| PS-D07 `/admin/data` | Ingestion, evaluation coverage, freshness, validation, correction scope | GET /ingestion-attempts, /evaluations, /coverage; POST /corrections/{id}/replay-requests; bounded intent, no force match. |
| PS-D08 `/admin/quota` | Verified windows, remaining observations, reservations, uncertainty, budget status | GET /quota; unknown caps not zero/unlimited; no override or inferred reset. |
| PS-D09 `/admin/jobs` | Sanitized job states, attempts, generation, operation status | GET /jobs, /operations/{id}; recovery only approved bounded workflows, no arbitrary retry endpoint assumed. |
| PS-D10 `/admin/mail-attempts` | Restricted delivery state, attempts, safe diagnostics | GET /mail-attempts; no recipient plaintext/token/body; SMTP accepted not delivered. |
| PS-D11 `/admin/incidents` | Scope, status, holds, containment/restoration requests | GET/POST /incidents; POST /incidents/{id}/containment-requests or restoration-requests; hold before acknowledgement when required; restoration not automatic. |
| PS-D12 `/admin/audit` | Restricted actor/action/target/reason/version/outcome/time | GET /audit; no raw PII/secrets, no editing audit records. |
| PS-D13 `/admin/permissions` | Authorized administrator permissions, scoped changes, recent auth/MFA | SECURITY policy; exact API action mapping pending; no self-escalation or unreviewed emergency access. |

FR-026/027/028 apply; admin user/config/content extensions remain targeted reconciliation. Privileged mutation fails if required audit cannot commit. Recheck queued intent permissions and generation. Restoration must reconcile rights, deletions, permissions, configuration, quota, revisions and holds before reopening.

## 8. Cross-page navigation and responsive behavior

Radar → event → instrument/methodology → original filters; Explorer → instrument → event; Watchlist → member/event → selected list; Pulse → authorized instrument. Safe local return targets only. Current authority overrides cached props. Mobile hamburger exposes authorized destinations and account/help links; desktop global navbar with market subnavigation (IDX only in B0). Navbar search and menu mutually exclusive, focus restored on dismissal. Guest search gates protected results without leaking matches; synthetic preview clearly separate. Homepage is default after login unless safe authorized return. No additional sticky tabs or filters. Expanded chart is temporary workspace, not navigation. Contextual sheets accommodate safe areas and keyboard, with explicit apply/cancel. Detail pages use contextual breadcrumbs and back links; no redundant dashboard. Public and admin shells remain distinct. No future feature placeholders or upgrade prompts. Theme changes preserve safe filters and chart range. Sticky controls cannot obscure focus. Use DS v0.3.0 sharp 0–4px geometry, editorial rules and asymmetric grids; 390px reference, 320px reflow. Apply DS motion tokens to headline/rule entrance, menu, tabs, sheets and chart expansion; security confirmations remain stable. Reduced motion overrides decoration; no animation delays removal of restricted evidence. Artifact 037 will illustrate these contracts, not redefine them.

## 9. Telemetry and validation

FR-029 and SUCCESS_METRICS control: approved minimal pseudonymous events only, deduplicate, exclude bot/test/operator traffic. event_detail_viewed qualifies only successfully rendered valid essential evidence; instrument_viewed qualifies for WMR only validated chart render. HTTP 200, loading, empty or suspended detail alone not qualifying. WMR distinct eligible registered researchers Monday–Sunday WIB; ACT-001 first valid detail within 168h mature cohort. registration_completed is committed account creation; email_verification_completed is first committed verification only. No raw feedback, PII, private watchlist contents, tokens or trading outcomes. Telemetry outage missing, not zero. Candidate stored read p95 500ms and mobile p75 LCP 2.5s remain unmeasured; candidate mobile p75 INP ≤200ms and CLS ≤0.1 also unmeasured; measure chart/evidence readiness separately. Test keyboard, screen reader, reflow, actual contrast, CSP, Inertia/REST parity and selected Marko versions. No compatibility claims.

## 10. Acceptance fixtures (not executed)

| ID | Scenario | Expected |
|---|---|---|
| PS-T01 | Every IA entry | 39 page contracts mapped |
| PS-T02 | Anonymous research | No protected props |
| PS-T03 | Unverified direct URL | Verification gate |
| PS-T04 | Admin user cookie | Denied |
| PS-T05 | Admin without MFA | Denied |
| PS-T06 | Landing before release | No unauthorized CTA |
| PS-T07 | Missing reviewed legal copy | Release blocked |
| PS-T08 | Verification GET | No token consumption |
| PS-T09 | Repeated verification | One logical welcome |
| PS-T10 | SMTP outage | Account retained |
| PS-T11 | Reset replay | Denied |
| PS-T12 | Recovery enumeration | Generic response |
| PS-T13 | Invalid filter | No broadening |
| PS-T14 | Cursor invalidation | Restart with explanation |
| PS-T15 | Neutral order | Ordinal ties |
| PS-T16 | Partial empty | Incomplete scope disclosed |
| PS-T17 | Zero expected | N/A |
| PS-T18 | Volume equality | No match |
| PS-T19 | Zero baseline | Unavailable |
| PS-T20 | Rounded threshold | Exact outcome |
| PS-T21 | Tied extrema | All sessions |
| PS-T22 | Revision mismatch | Refresh or explicit newer revision |
| PS-T23 | Suspended event | No suspect magnitude |
| PS-T24 | Retracted event | Not active |
| PS-T25 | Revoked historical rights | Generic denial |
| PS-T26 | Unknown quote time | Not receipt time |
| PS-T27 | Missing candle | No fill |
| PS-T28 | Missing quote | Not unchanged |
| PS-T29 | B1 disabled | No controls |
| PS-T30 | B1 missing | No local fallback |
| PS-T31 | Optional failure | B0 remains usable |
| PS-T32 | Cross-account list | Denied |
| PS-T33 | Duplicate membership | One effect |
| PS-T34 | Stale version | Reload |
| PS-T35 | Privacy request accepted | Not deletion claim |
| PS-T36 | Admin PII | Masked |
| PS-T37 | Admin config audit failure | No commit |
| PS-T38 | Replay accepted | Not completed |
| PS-T39 | Unknown quota | No dispatch |
| PS-T40 | Restore request | No automatic reopening |
| PS-T41 | Keyboard and reflow | Accessible all pages |
| PS-T42 | Chart alternative | Equivalent evidence |
| PS-T43 | Theme change | Safe context retained |
| PS-T44 | Failed render | No WMR qualification |
| PS-T45 | Feedback telemetry | No raw text |
| PS-T46 | Cache after rights change | Current authority wins |
| PS-T47 | Unresolved requirements | M00 open |
| PS-T48 | Unresolved M01 | No implementation authorization |

| PS-T49 | Verified login without safe return | Homepage, not Radar |
| PS-T50 | Guest homepage | Synthetic preview labeled; no protected payload |
| PS-T51 | Guest navbar search | No protected match leakage |
| PS-T52 | Mobile menu and search | Mutually exclusive; focus restored |
| PS-T53 | Scroll customer page | Only main navbar sticky |
| PS-T54 | Desktop Radar | Inline filters and table |
| PS-T55 | Mobile Radar | Cards; cancel sheet preserves filters |
| PS-T56 | Event selection | Dedicated page |
| PS-T57 | Expanded chart exit | Authorized context restored |
| PS-T58 | Chart authority changes | Invalidated data removed immediately |
| PS-T59 | Event comparison graphic | Labeled axes and same revision |
| PS-T60 | Progressive evidence | Complete exact evidence accessible |
| PS-T61 | Pulse continuous sections | Separate quote and evaluation coverage |
| PS-T62 | Watchlist directory | Numbered rows; confirmed mutations |
| PS-T63 | Watchlist tab change | Current membership and neutral order |
| PS-T64 | Instrument bookmark | Confirmed membership, no provider fanout |
| PS-T65 | Account tabs | Existing routes; no sidebar |
| PS-T66 | Mobile authentication | Form priority, no blocking hero |
| PS-T67 | Reduced motion | Decorative motion disabled |
| PS-T68 | Font fallback and zoom | No clipped essential evidence |

## 11. Reconciliation and approval

The canonical IA route `/instruments/{instrument_id}` is accepted and aligned with API_DESIGN v0.3.0; REST unchanged; no legacy alias or redirect approved. Verification confirmation web page and POST action intentionally differ. API_DESIGN generic 409 version conflict and specific 412/428 mutation preconditions need consistent implementation mapping; use specific precondition behavior as proposed here, verify before M00. Account security/email change and admin permission/reveal action contracts need explicit mapping; no new endpoints authorized. Preserve targeted FR/PRD-016/017/026/027, feature matrix, journeys and metrics reconciliation. Architecture source recovery recorded by artifact 035 remains subject to final M00 audit.

New proposals: page content ordering, interaction details and canonical web route choice. No new product scope, capacity, pricing or retention approved. All 68 fixtures unexecuted. No application code, production UI, package installation, live provider requests, legal review or user testing performed. Next planned impact review: WIREFRAMES v0.2.0, subject to explicit authorization; preserve original.


| ID | Outstanding reconciliation | Disposition |
|---|---|---|
| PS-RC01 | Canonical instrument web route | IA-RC03 / DS-RC03; API_DESIGN revision pending |
| PS-RC02 | 409 versus 412/428 | Specific preconditions retained; mapping pending |
| PS-RC03 | Account password/email/session actions | Explicit contract review before implementation |
| PS-RC04 | Admin permissions and sensitive reveal | Explicit contract review before implementation |
| PS-RC05 | Requirements, journeys, feature matrix and metrics | IA-RC05 / DS-RC05; verification, welcome, admin and homepage entry |
| PS-RC06 | Brand typography and motion | IA-RC01 / DS-RC01; targeted brand revision pending |
| PS-RC07 | Wireframes | IA-RC02 / DS-RC02; revise 037 after approval |
| PS-RC08 | Guest access/feedback, capacity, privacy | IA-RC06 / DS-RC06; unresolved policies |
| PS-RC09 | Runtime, rights, legal and final dependency audit | IA-RC07 / DS-RC07; gates remain open |
| PS-RC10 | Responsive, motion, typography and performance verification | DS-RC08; actual browser/accessibility tests pending |

Original page IDs, routes and fixtures retained. New presentation decisions are proposals where the approved sources leave exact mechanics open. No scope, entitlement or provider contract expansion.

## 12. J3 controlling page-state and action mapping

Accepted policies are controlling; the following component compositions and state details are proposed page specifications, not new routes, permission keys, schemas or activation approval. API_DESIGN §§21–23 and SECURITY §§22–24 govern action semantics; IA and DS v0.3.0 govern navigation and components. Original PS-RC rows are historical tracking records. All 39 pages retain their identifiers and routes. All protected output requires current session, verified active status (research), rights, scope, publication and activation checks; unverified users have restricted own security controls and identity-verified privacy only. Suspended users have public information and a restricted privacy channel, not general login. No guest actual data/search through any transport, including hidden props, prefetch and cached history. Clear revoked content immediately, cancel transitions, and recheck authority before restoring focus/context. Already delivered bytes cannot be recalled.

| Pages | Controlling state and action mapping | Existing components |
|---|---|---|
| PS-P01 | Guest/unverified/suspended public shell, labeled isolated synthetic previews only; verified active authorized stored context separately labeled; actual release CTA only if permitted. | DS-C01/22/28 |
| PS-P02–04 | Approved public methodology/version/glossary only; no restricted evidence; glossary filtering is not global instrument search. | DS-C04/08/19 |
| PS-P05–08 | Approved public status/legal content; safe privacy guidance even without general session; no invented legal or retention text. | DS-C09/15/19 |
| PS-A01 | POST /login; rotate session, generic failure, unverified restricted verification, suspended denied general login. Verified active homepage or normalized safe currently authorized internal return. | DS-C03/17/27 |
| PS-A02 | POST /register; atomic unverified account plus durable verification intent, duplicate safe; no delivery guarantee or research access. | DS-C03/15/17/27 |
| PS-A03 | POST /email/verification/resend; generic throttled acceptance, pending verification distinct from mail delivery; no enumeration. | DS-C03/15/17 |
| PS-A04 | Existing GET /verify-email/confirm non-consuming; explicit POST /email/verification/confirm single-use atomic verification plus one logical welcome intent; no automatic session; homepage or safe authorized return only with current authority. | DS-C02/03/15/17 |
| PS-A05–06 | POST /forgot-password and POST /reset-password; generic recovery, atomic single-use reset and affected-session revocation; no automatic login; inherited expiry candidates unchanged. | DS-C03/15/17/27 |
| PS-R01–03 | Existing events and revision reads; current authorized exact evidence, neutral order, separate coverage/lifecycle/publication; 409 invalid snapshot restarts, no suspect values during suspension. | DS-C05/07/08/09/10/16/25 |
| PS-R04–05 | Existing instrument reads; navbar-only global search, canonical detail route; Explorer discovery not second global search. Chart gaps and exact table, current revision and rights; bookmark uses gated own membership selector. | DS-C04/06/12/22/24/26 |
| PS-R06 | Existing Pulse reads, conditional B1 only; separate quote and evaluation coverage, missing not unchanged, no fallback formulas. | DS-C09/10/11/13 |
| PS-R07–08 | Existing GET/POST /watchlists, PATCH/DELETE list and PUT/DELETE members; block all mutations until verified approved protective limits; transactional ownership, uniqueness, capacity and membership checks; no optimistic success. Contextual membership selection does not add a global search. | DS-C02/03/06/14/16/23/26 |
| PS-R09 | GET/PATCH /account minimal own profile, allowlisted non-sensitive fields; POST /logout. No direct email/password replacement via profile PATCH. Link security and privacy only as authorized. | DS-C03/17/20/23 |
| PS-R10 | Proposed password change, email request/confirm/cancel and own-session list/revoke (URLs unresolved); see below. | DS-C03/09/14/15/17/23 |
| PS-R11 | Existing POST /account/privacy-requests and GET /account/privacy-requests/{id}; identity-verified own durable status; suspended restricted channel proposed, no route selected. | DS-C03/09/14/15/23 |
| PS-R12 | POST /feedback only verified active; one logical committed submission; optional authorized reference, no raw text telemetry. | DS-C03/13/15 |

Account security state details: password change requires recent auth, current credential and atomic affected-session revocation, recheck credential generation. Email replacement retains old verified address until single-use new-address confirmation and atomic uniqueness/replacement, affected-session revocation and safe old-address notice intent. One pending change proposed; cancel/new request fences old token; GET non-consuming; expiry unresolved. Show masked pending destination only to authorized owner. Own-session list uses opaque references, current-device marker and minimal activity metadata; revoke other devices or current session, no token/raw IP disclosure; repeated revocation safe, bulk semantics and exact metadata unresolved. On current-session revocation clear protected context and require authentication. Do not enable proposed actions until exact contracts and evidence accepted.

Privacy state details: submitted/pending/completed/failed reflect durable authoritative records, not delivery or queue success. 202 only durable acceptance with authorized status reference. Identity proof, restricted suspended entry and recovery procedure unresolved; fail closed, public guidance remains. Reviewed fulfillment, lawful retention and backup/current deletion authority required; no deletion claim on enqueue, no unrestricted export. Exact periods deferred to legal review, not indefinite storage authorization.

## 13. Administrator page-state mapping

Separate guard/MFA, explicit scoped grants, deny default, restricted audit before privileged disclosure and atomic audit with mutations. Sidebar and controls permission-filtered, not authorization. Role bundles remain candidates. All relative admin resource paths below use existing /admin/api/v1 contracts; proposed actions have no selected URL. No generic CRUD or arbitrary job payload.

| Page | Existing action or unresolved proposal | Required page state |
|---|---|---|
| PS-D01 | Existing admin authentication flow | Generic failure; no customer cookie or public registration |
| PS-D02 | Existing MFA challenge; recovery proposal unresolved | No protected props before MFA; independent recovery review, no bypass |
| PS-D03 | GET /health, /coverage, /incidents | Separate operational/incident read grants, sanitized partial availability |
| PS-D04 | GET /users, /users/{id}; POST /users/{id}/suspension-requests, /users/{id}/session-revocations; reveal proposal unresolved | Masked default, separate reveal, reason/recent auth; suspension fences sessions; reversal independent |
| PS-D05 | GET /content; POST /content/revisions | Separate read/revision grants, reviewed rights, expected version; high-risk publication approval |
| PS-D06 | GET /configuration; POST /configuration/revisions | Allowlisted diff, reason, expected version, high-risk approval; no quota/rights bypass |
| PS-D07 | GET /ingestion-attempts, /evaluations, /coverage; POST /corrections/{id}/replay-requests | Bounded generation-fenced correction, no force match; high-risk/reopening independent |
| PS-D08 | GET /quota | Separate operational grant, uncertainty visible, no arbitrary override |
| PS-D09 | GET /jobs, /operations/{id} | Scoped status read, accepted distinct from complete; no arbitrary retry |
| PS-D10 | GET /mail-attempts | Separate diagnostic grant; redacted, SMTP accepted not delivered |
| PS-D11 | GET/POST /incidents; POST /incidents/{id}/containment-requests, /incidents/{id}/restoration-requests | Separate grants; immediate protective hold and fencing, restoration independently reviewed |
| PS-D12 | GET /audit | Separate audit read, bounded redacted immutable history |
| PS-D13 | Proposed permission/MFA recovery and approve/reject actions; routes unresolved | Separate request/approval grants; no self-escalation, no single-operator exception |

Use DS-C18 with DS-C02/03/06/09/13/14/15. Sensitive reveal separately authorized by field and purpose, recent auth, reason, minimal projection, restricted audit; never secrets or hidden preloaded plaintext. High-risk reveal independently approved. Clear disclosure on scope loss immediately. Proposed high-risk minimum: privilege escalation, MFA recovery, hold release/restoration, suspension reversal, rights/quota/rule activation and protected publication changes. Ambiguous classification blocks. Reviewer distinct from requester and beneficiary where applicable, current grant/MFA/recent auth/reason; bind approval to immutable intent, target, version/generation and evidence. Material change invalidates approval; recheck requester/reviewer authority at execution and commit. UI distinguishes requested, reviewed, approved, rejected, pending execution and confirmed outcome; approval not execution. No reviewer means blocked. Immediate authorized protective containment with mandatory audit and generation fencing does not wait for reopening approval. Mandatory audit failure blocks affected action; remain contained. Independent current recovery authority required before reopening, including rights, deletions, permissions, quota, configuration, revisions and holds.

## 14. Shared response, accessibility and measurement reconciliation

| Response | Page treatment |
|---|---|
| 409 | Safe domain/idempotency conflict or invalid snapshot; review original intent or restart snapshot; no blind retry |
| 412 | Supplied required version stale; reload authorized current resource, explicitly reconfirm |
| 428 | Required version absent; obtain authorized version before resubmission |
| 202 | Durable acceptance, pending status not completed fulfillment |
| 422 | Safe linked field errors, retain only non-sensitive input |
| 401/403/404 | Reauthenticate or safely deny; no existence leak |
| 503 | Authority/service unavailable; no optimistic success, remain contained |

Authorization precedes protected precondition disclosure. Proposed required versions for watchlist PATCH/DELETE, profile PATCH, config/content revisions, target-state admin changes and approval-bound intents; no invented header for membership PUT/DELETE. Protective hold uses current authoritative scope, not obsolete client version. Current authority on idempotent replay; ambiguous commit requires authoritative lookup. Preserve focus and announce status without repeated alerts; critical notices persistent, not color-only or toast-only. 320px reflow, 200% text zoom, 400% reflow, keyboard/screen reader, reduced motion and chart alternatives remain requirements, not verified conformance. No security-state animation delay. Preserve DS tokens and 28 components, approved logo concept, website-first shell, admin-only sidebar, no persistent mobile bottom nav. No new assets.

WMR remains distinct eligible researchers with valid authorized qualifying render in Monday–Sunday WIB week. ACT-001 first valid event detail within 168h of committed registration among eligible mature registrations, including eligible unverified accounts in denominator; ACT-002 median elapsed among activated. VER-001 first committed verification within same 168h mature cohort; VER-002 median among VER-001 successes with rate and sample size. No clock reset, no verification credit from GET/resend/mail delivery/replacement/replay. Preserve mature D7/D30 exact local-day retention definitions in SUCCESS_METRICS. Synthetic previews, navigation, HTTP success alone, failed or suspended renders do not qualify. Missing telemetry not zero; no raw email, token, session ID, private watchlist, feedback or reveal data. No new targets. Exact comparisons, all ties, ordinal order, frozen evaluation denominators, API-first no local financial formulas, B0/B1/F/X boundaries unchanged.

## 15. Owner policy traceability and proposed acceptance specifications

| ID | Exact owner policy | Page propagation |
|---|---|---|
| J0-P01 | Canonical instrument web route `/instruments/{instrument_id}` | PS-R04–05; §12 |
| J0-P02 | Require email verification before research | PS-A01–04, R01–08; §12 |
| J0-P03 | Guest access limited to public information and synthetic previews | PS-P01–08; §12 |
| J0-P04 | Guest feedback: registered users only | PS-R12; §12 |
| J0-P05 | Defer numeric watchlist limits until capacity evidence | PS-R07–08; §12 |
| J0-P06 | Defer exact privacy and retention periods to legal review | PS-P07/R11; §12 |
| J0-P07 | Feedback eligible only for verified accounts | PS-R12; §12 |
| J0-P08 | Post-login and post-verification homepage or safe authorized return | PS-A01/A04; §12 |
| J0-P09 | One logical welcome email after verification | PS-A04; §12 |
| J0-P10 | Recent authentication; verify new email before replacing old address | PS-R09–10; §12 |
| J0-P11 | View and revoke own sessions; support logout from other devices | PS-R10; §12 |
| J0-P12 | Suspended accounts blocked from research; safe restricted privacy request channel retained | PS-P07/R11; §12 |
| J0-P13 | Granular administrator permissions, deny by default | PS-D01–13; §13 |
| J0-P14 | Masked by default; separately authorized, justified and audited sensitive reveal | PS-D04/D12; §13 |
| J0-P15 | Independent approval for high-risk privileged changes; no self-escalation | PS-D02/D04–07/D11/D13; §13 |
| J0-P16 | Activation 168 hours from account creation; measure verification separately | §14 |
| J0-P17 | Durable privacy request, status tracking and reviewed fulfillment | PS-R11; §12 |
| J0-P18 | Require verified protective watchlist limits before activation | PS-R07–08; §12 |

All original PS-T01–68 remain NOT_RUN. Proposed additions (NOT_RUN):

| ID | Scenario | Expected |
|---|---|---|
| PS-T69 | Guest/unverified/suspended direct or prefetched research | No protected data; public synthetic only |
| PS-T70 | Navbar selection and Explorer | Canonical route; no second global search or alias |
| PS-T71 | Registration race and mail outage | Atomic account/intent; no delivery claim |
| PS-T72 | Confirmation replay and unsafe return | GET non-consuming; POST once; safe homepage fallback; no automatic session |
| PS-T73 | Password change race | Recent auth and generation check; affected sessions revoked |
| PS-T74 | Email cancel/replacement race | Old address retained until verified atomic replacement; stale token denied |
| PS-T75 | Own-session list/revoke | Opaque own references; no raw IP/token; current session cleared |
| PS-T76 | Suspended privacy entry | Restricted identity proof only; no general login |
| PS-T77 | Privacy status and recovery | Durable status; no false deletion or resurrection |
| PS-T78 | Watchlist unknown limits/concurrent overflow | Block mutation; transactional ownership and capacity |
| PS-T79 | Feedback unverified or suspended | Denied; no committed success event |
| PS-T80 | Admin scoped read and reveal | Masked default; separate grant/reason/recent auth/audit; clear on revocation |
| PS-T81 | Independent approval stale or self-issued | Blocked; current reviewer and intent binding |
| PS-T82 | Protective containment and restore | Immediate authorized audited hold; no automatic reopening |
| PS-T83 | 409/412/428 and ambiguous commit | Distinct safe recovery; no blind retry or disclosure |
| PS-T84 | Revocation during chart or dialog motion | Immediate clear; safe focus; no stale context |
| PS-T85 | Verification and activation cohorts | Separate first verification; no clock reset; mature denominators |
| PS-T86 | Responsive critical states | Keyboard, screen reader, zoom, reflow and reduced motion; no hidden warnings |

## 16. Reconciliation and evidence boundary

PS-RC01 canonical route aligned; RC02 status mappings propagated; RC03 account and RC04 admin exact action schemas/routes and grants unresolved; RC05 accepted requirements/journeys/metrics propagated; RC06 approved brand direction retained, production assets/font evidence open; RC07 wireframes impact review pending explicit authorization; RC08 guest/feedback policies resolved, numeric capacity and legal retention evidence open; RC09 runtime/rights/legal/recovery and final dependency audit open; RC10 actual browser/accessibility/performance verification open. R01–06 addressed at page specification level where applicable, R10/R13 evidence remains open. No audit finding formally closed. ADR-001–010 and A01–04 unchanged; M00/M01 open, production implementation blocked until both accepted and explicit authorization, external release independently gated. No code, provisioning, provider calls, legal review or tests executed.

Validation scope: original page identifiers/routes, fixture and reconciliation rows checked; targeted wording amendments and separate controlling mappings, not exhaustive semantic certification or full endpoint/schema parser. Exact dependencies resolved by metadata. Approval hashes available for eight source files compared with actual bytes; other approval hashes unavailable in current context. No mismatch among compared files. Proposed states do not approve unresolved interfaces. Await owner approval; do not start wireframes automatically.
