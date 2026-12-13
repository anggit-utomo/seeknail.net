---
project: Seeknail
document: INFORMATION_ARCHITECTURE
artifact: '034'
version: 0.3.0
supersedes: 0.2.0
status: draft
last_updated: 2026-12-13
dependencies:
  ADR-001: 1.0.0
  PRODUCT_SCOPE: 0.2.0
  BRAND_GUIDELINES: 0.4.0
  FEATURE_MATRIX: 0.3.0
  USER_JOURNEYS: 0.3.0
  FUNCTIONAL_REQUIREMENTS: 0.3.0
  API_DESIGN: 0.3.0
  SECURITY: 0.3.0
  SYSTEM_ARCHITECTURE: 0.3.0
  TECH_STACK: 0.2.0
  EVENT_LIFECYCLE: 0.1.0
  INFORMATION_ARCHITECTURE: 0.2.0
  PRD: 0.3.0
  SUCCESS_METRICS: 0.3.0
  DESIGN_SYSTEM: 0.2.0
  PAGE_SPECIFICATIONS: 0.2.0
  WIREFRAMES: 0.2.0
  COMPLIANCE_POLICY: 0.1.0
  DATA_LICENSING: 0.1.0
  LEGAL_REVIEW_CHECKLIST: 0.1.0
  J0_OWNER_POLICY_DECISIONS: 0.1.0
  M00_FINAL_DOCUMENTATION_AUDIT: 0.1.0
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
# Seeknail — Information Architecture

**Find patterns, not predictions.** | seeknail.net

## 1. Authority and purpose

Artifact 034 revision records the owner-approved website-first design review. It supersedes the customer navigation and entry decisions of v0.1.0 while retaining all 39 page IDs, scope, access boundaries and technical invariants. The approved Marko modular monolith, Inertia React and REST application services remain unchanged. SYSTEM_ARCHITECTURE_v0.2.0.md was directly accessible and inspected during this revision; its earlier absence is resolved for this drafting session, not a substitute for the final M00 dependency audit. Original artifact bytes are preserved. This is a logical information architecture, not implementation.

M00 remains in progress; M01 remains open. Both must be accepted and explicit owner implementation authorization obtained before production development. External access has independent rights, legal, security and release gates. Free beta is not an exemption. Separately authorized bounded feasibility work is distinct from implementation.

## 2. Information principles

Radar remains the flagship research capability, but Beranda (/) is the default website entry for visitors and verified users after login unless a safe authorized return destination exists. The customer experience is a normal market intelligence website, not a dashboard. Organize around observing, understanding and monitoring, not trading. Use Indonesian-first navigation and explanations; preserve canonical English tagline and technical identifiers in methodology. Present observation date, supported universe, coverage and freshness near the relevant data, not solely in a footer. Essential evidence is free. Use progressive disclosure for technical detail without hiding limitations. No score, recommendation, trade action, prediction, urgency, paid ranking or independent financial indicator. No product AI in beta. DevAI is development-only.

## 3. Audience and access model

| Audience | Entry | Permitted destinations |
|---|---|---|
| Visitor | Market-oriented homepage | Public information, methodology, glossary, legal, login/register, recovery |
| Unverified account | Verification pending | Public pages, verification/resend, permitted recovery/logout; protected research denied |
| Verified researcher | Homepage or safe original destination | Authorized research, own watchlists, own account/privacy, feedback |
| Administrator | Separate admin login and MFA | Explicitly authorized administrative pages only |
| Background service | No browser navigation | Internal service responsibilities only |

Guest research is denied: public information and labeled synthetic previews only. Verified active accounts alone are eligible for protected research and feedback, subject to current authority. Suspended accounts retain public access and a restricted identity-verified privacy channel, not general login. Unverified accounts may use restricted own security controls and identity-verified privacy requests. No administrator access merely by researcher login. No implicit private data access by administrator. Server policies, not hidden navigation, enforce access on direct URLs, Inertia props and REST resources. Unauthorized or non-disclosable resources receive safe denial; expired sessions preserve only safe local return paths. Never redirect to arbitrary external destinations.

## 4. Sitemap

```text
seeknail.net
├── Shared customer website
│   ├── Beranda (market-oriented; access-aware)
│   ├── Metodologi → rule/version detail
│   ├── Glosarium
│   ├── Status layanan / Informasi beta
│   ├── Ketentuan penggunaan
│   ├── Kebijakan privasi
│   └── Penafian
├── Account entry
│   ├── Masuk / Daftar
│   ├── Verifikasi email / Kirim ulang
│   └── Lupa kata sandi / Atur ulang kata sandi
├── Research (verified)
│   ├── Radar Pasar → Detail Kejadian → authorized revision
│   ├── Eksplorasi Saham → Detail Saham → chart / events (global search in navbar only)
│   ├── Ringkasan Pasar
│   ├── Daftar Pantauan → selected watchlist → events
│   └── Akun → security / privacy; Masukan
└── Admin (separate guard + MFA)
    ├── Overview / health
    ├── Users / sessions
    ├── Website content / configuration revisions
    ├── Data operations / quota / jobs / mail attempts
    ├── Incidents / corrections / publication holds
    └── Audit / administrator permissions
```

No customer dashboard, customer sidebar or persistent mobile bottom navigation. The homepage introduces market research; it does not duplicate the complete Radar or Pulse workflows. Event detail is contextual, not a primary tab. Chart and instrument events are contextual sections within one page; expanded chart is a workspace state, not an additional page contract. Admin UI uses approved Marko Admin foundation subject to compatibility; it need not share researcher shell. Public status and internal health are different resources.

## 5. Public page inventory

| ID | Proposed web route | Label / purpose | Traceability |
|---|---|---|---|
| IA-P01 | / | Beranda: market-oriented editorial overview, factual introduction, tagline, actual beta availability, supported scope | PUB-001, JRN-001 |
| IA-P02 | /methodology | Metodologi: data source, rule catalog, limitations | PUB-002 |
| IA-P03 | /methodology/{rule_id}/{version} | Version-specific condition explanation, no restricted observations | PUB-002, DET-001 |
| IA-P04 | /glossary | Glosarium: plain Indonesian terminology | PUB-002 |
| IA-P05 | /status | Status layanan: safe public availability and known limitations | PUB-001 |
| IA-P06 | /terms | Ketentuan penggunaan | PUB-003 |
| IA-P07 | /privacy | Kebijakan privasi | PUB-003 |
| IA-P08 | /disclaimer | Penafian | PUB-003 |

Public pages must not expose protected market data, operational internals, provider credentials or user information. No fabricated uptime, real-time claims, full IDX coverage or unapproved pricing. Legal copy and attribution require later review; routes do not establish legal sufficiency. Homepage CTA reflects actual release status: register only when authorized; otherwise explain availability. No mandatory survey or payment.

## 6. Account entry inventory

| ID | Proposed web route | Purpose |
|---|---|---|
| IA-A01 | /login | Masuk |
| IA-A02 | /register | Daftar |
| IA-A03 | /verify-email | Pending verification and resend action |
| IA-A04 | /verify-email/confirm | Safe token confirmation, explicit mutation |
| IA-A05 | /forgot-password | Recovery request |
| IA-A06 | /reset-password | Reset confirmation |

Account routes are UI proposals, not replacement API contracts. Resend, verification consumption, login/logout and password reset mutations use protected actions, not GET side effects. Token-bearing links must not leak through referrers, analytics or logs. Show generic recovery/resend results to prevent enumeration. Verification email after registration, welcome once logically after verification; SMTP acceptance is not inbox delivery. Account creation and delivery are separate states. Preserve SECURITY expiry, session and MFA policy; no new authentication settings here. Registration completion is committed account creation; verification is separate. Preserve ACT-001 168h from registration and accepted VER-001/002.

## 7. Research page inventory

| ID | Proposed web route | Label / content | Feature trace |
|---|---|---|---|
| IA-R01 | /radar | Radar Pasar: neutral feed, filters, date, scope, coverage | RAD-001–003, JRN-002/003/008 |
| IA-R02 | /events/{event_id} | Detail Kejadian: summary, evidence, limitations, status | DET-001–003, JRN-004 |
| IA-R03 | /events/{event_id}/revisions/{revision_id} | Authorized historical evidence, not active event | DET-001, OPS-004 |
| IA-R04 | /explore | Eksplorasi Saham: supported ticker/name search | EXP-001, JRN-005 |
| IA-R05 | /instruments/{instrument_id} | Detail Saham: identity, quote, daily chart, events | EXP-001/002/004 |
| IA-R06 | /pulse | Ringkasan Pasar: supported subset context | PUL-001, JRN-006 |
| IA-R07 | /watchlists | Daftar Pantauan: own lists and management | WAT-001/002, JRN-007 |
| IA-R08 | /watchlists/{id} | Selected list, members and neutral events | WAT-001/002 |
| IA-R09 | /account | Akun: profile and account controls | ACC-001/002, JRN-010 |
| IA-R10 | /account/security | Keamanan: password/session controls within approved policy | ACC-002, SEC-001 |
| IA-R11 | /account/privacy | Privasi: authorized requests and deletion workflow | ACC-002 |
| IA-R12 | /feedback | Masukan: issue reporting and feedback | FBK-001, JRN-009/013 |

IA-R04 search wording describes discovery via the shared navbar, not a second search input. Use opaque stable identifiers, not ticker alone, for instrument/event identity. Qualified symbols are visible and searchable. All research reads use authorized stored projections; no browser or page-driven Equticks fanout. Route existence does not authorize exposure of historical revisions; current rights and holds apply. No export, public developer API, billing, portfolio, screener, simulation or AI pages in B0.

## 8. Administrator page inventory

| ID | Proposed web route | Purpose |
|---|---|---|
| IA-D01 | /admin/login | Separate admin authentication |
| IA-D02 | /admin/mfa | MFA challenge/enrollment as permitted |
| IA-D03 | /admin | Operational overview |
| IA-D04 | /admin/users | Masked user list and authorized detail/actions |
| IA-D05 | /admin/content | Versioned public content |
| IA-D06 | /admin/configuration | Allowlisted settings and revision history |
| IA-D07 | /admin/data | Coverage, freshness, validation and corrections |
| IA-D08 | /admin/quota | Quota and budget diagnostics |
| IA-D09 | /admin/jobs | Work state and authorized recovery requests |
| IA-D10 | /admin/mail-attempts | Restricted delivery diagnostics |
| IA-D11 | /admin/incidents | Incidents and publication holds |
| IA-D12 | /admin/audit | Restricted audit history |
| IA-D13 | /admin/permissions | Authorized administrator permission management |

Group by Operasional, Pengguna, Konten & Konfigurasi, Keamanan & Audit. Permission bundles follow SECURITY, with action-level checks, masked PII and independent approval for high-risk changes, no self-escalation or single-operator exception. No arbitrary SQL, raw secrets, forced matches, arbitrary job payload editing, rights/quota overrides or canonical market observation editing. Content changes cannot bypass legal approval or introduce advisory claims. Configuration changes are versioned and audited. User management and website configuration follow accepted J1 and API/SECURITY v0.3.0; detailed UI mappings remain pending. Exact admin UI locale is proposed Indonesian-first with stable English diagnostic codes; validate operator needs.

## 9. Navigation and responsive hierarchy

### 9.1 Shared customer website

One website shell serves public and verified customer pages. The brand links to `/`. Desktop global navigation exposes Pasar (homepage/market context), Radar, Eksplorasi and Pantauan, with Ringkasan Pasar (`/pulse`) explicitly reachable through Pasar and market subnavigation. Account access and global instrument search sit in the main navbar. Labels may be compact but accessible names use full Indonesian terminology. Market subnavigation provides Indonesia/IDX context and authorized market destinations; no US, crypto or other market activation is implied by design references. Public links expose methodology, glossary, status and legal information; login/register reflect actual availability. Protected destinations may link to safe authentication, never expose protected results.

Only the main navbar is sticky (64px candidate). Market subnavigation, contextual tabs, filters and footer scroll normally. No customer sidebar, dashboard home, persistent bottom navigation or sticky secondary navigation. Desktop content uses wide editorial sections rather than a grid of administrative widgets. Admin alone retains a sidebar-based dashboard, separate guard/MFA, permission-filtered navigation and explicit admin identity. Authentication pages use a simplified website header and split editorial composition, stacked on mobile with form priority.

### 9.2 Mobile and tablet

Mobile main navbar: brand, global search, hamburger. Hamburger exposes all authorized primary destinations and account/help links with text labels; it is a temporary menu, not a persistent sidebar. Search expands below the navbar, with focus, dismissal and local authorized results. Guest and unverified search affordances may lead to safe authentication or verification without actual queries or matches; synthetic previews are separate and labeled. Search selection opens the canonical instrument detail. Menu and search are mutually exclusive; closing restores focus. Contextual tabs are non-sticky and keyboard accessible; no hover-only action. Radar filters and watchlist selectors may use temporary bottom sheets with explicit apply/cancel, focus management and safe-area/keyboard accommodation. Expanded chart workspace has explicit exit and accessible values, supports portrait and landscape, and restores authorized context; it is not persistent navigation.

Reference mobile width 390px, minimum reflow 320px, 16px gutters, preferred 44px touch targets. Candidate desktop navigation/table transition 1024px; tablet may use two-column content where readable. Component fit, zoom and actual testing govern final breakpoints. Only the admin shell may use a sidebar; its mobile collapse remains subject to accessibility and compatibility review.

### 9.3 Visual direction boundary

Kinetic editorial market intelligence: strong typography, asymmetric composition, sharp geometry (predominantly 0–4px corners), purposeful motion and light/dark themes. Plus Jakarta Sans primary and JetBrains Mono technical typography are owner-approved directions. Exact tokens, motion durations, font licensing/delivery and responsive components belong to 035 revision. Reduced motion, immediate removal of restricted evidence and stable security confirmations are mandatory; no fake live activity, animated price counting or urgency. No new product capability follows from visual styling.

## 10. Contextual navigation and return behavior

Homepage → Pulse, Radar or Explorer; navbar search → instrument. Radar → event → instrument or methodology → return to original filtered results. Explorer → instrument → event → evidence. Watchlist → instrument or event → return to selected list. Pulse → supported instrument only where authorized. Event detail links to exact rule version and glossary terms; historical revision links never imply active status. Use safe local return targets and preserve valid filters/date/scroll where feasible. URL query candidates: event_type, symbol, from, to, limit; no secrets or private free text. Cursor is opaque, bounded and invalidatable; restart with explanation on invalid snapshot or rights change. Current authorization overrides browser history, cached props and pagination snapshots. Deep links to inaccessible resources never disclose private identifiers through error copy. Avoid opening unnecessary new tabs; external provider attribution links only where authorized.

## 11. Content hierarchy by research surface

Homepage: market-oriented introduction → actual release/access status → clearly labeled synthetic public preview or authorized stored market context for verified users → scope/freshness/coverage where applicable → research entry links → methodology and legal footer. Public preview is synthetic, never presented as current IDX data; no protected payload in public props, cache or search. Guest research is denied. Verified homepage may reuse authorized summaries, not trigger upstream requests or duplicate the full Radar/Pulse.

Radar: page title → observation session/scope/freshness/coverage → filters → neutral event list → pagination → methodology link. Sort session descending, canonical qualified symbol ascending, event type ascending, stable ID ascending (ordinal); no magnitude or paid ranking. Desktop results use a table with inline filters; mobile uses sharp event cards and a contextual filter sheet. Event opens a dedicated page. Event card shows symbol, event label, session and factual native measurement if authorized; not a score.

Event detail: identity/status and correction notice → editorial beginner summary and prominent native measurement → event-specific comparison graphics and annotated historical chart → progressively disclosed exact condition, units, comparison window and complete evidence → provenance, rule version, observation/detection timestamps, limitations → contextual links. Essential evidence visible without payment. B0 rules are volume strictly above twice previous 20 eligible mean, close strictly above previous 20 highs or below previous 20 lows; 21 compatible completed bars, current excluded, equality nonmatch, zero volume baseline unavailable. Exact NUM-BASIC-v1 authority remains server-side; chart conversion display-only. All tied extrema occurrence sessions available in evidence. No hidden formulas.

Explorer: navbar-only global search and dedicated discovery page without a second global search input → verified identity → quote and its own observation-time disclosure → wide embedded daily chart, optional expanded workspace and accessible data alternative → relevant events → methodology/source. Unknown quote observation time is unknown, not receipt time. No implied live quote. Pulse: continuous scrolling editorial sections, supported subset scope → freshness/coverage → factual observations/counts → limitations; missing quote not unchanged, no reconstructed full-market breadth. Watchlists: numbered editorial directory → selected list → contextual Instrumen / Kejadian teknikal tabs → own members or neutral events → explicit create/rename/delete/add/remove and confirmed mutation state. Instrument bookmark opens contextual membership selector. Account: horizontal Profil / Keamanan / Privasi tabs mapped to existing routes, asymmetric settings sections stacked on mobile; status and minimal personal data, explicit security and privacy actions. Login/register use split editorial layout on desktop, compact brand introduction and form-first mobile flow. Feedback: category, optional event reference, minimal necessary text and submission result; no automatic sensitive payload attachment.

## 12. Conditional and future destinations

B1 EXP-003 indicators appear as instrument detail sections only after verified provider contract, rights, quota/cost, tests and owner activation; EVT-004–009 filters appear only when enabled. PUL-002/003 breadth/movers are optional Pulse sections, not mandatory tabs. BRF-001, RAD-004, ALT-001/002 require separate approved activation and navigation review. Disabled capabilities absent from normal navigation; direct requests safely disclose unavailable capability without fabricated data. No local RSI/EMA/MACD or AI fallback. Enabled missing inputs remain unavailable. Future Screen, Alerts, Brief, Analytics, Bot, AI research, Pro/Plus, billing and exports have no active routes or promotional promises in B0. Historical studies remain deferred; ordinary daily charts and evidence remain B0. ANA-003 retired, never a score page.

## 13. State and disclosure matrix

| State | Required presentation |
|---|---|
| Loading | Sedang memuat data; not empty success |
| Complete valid empty | Belum ada kejadian yang sesuai dengan filter Anda |
| Partial empty | No matches among evaluated inputs; disclose incomplete scope |
| Insufficient / unavailable | Data belum cukup / unavailable reason; no invented values |
| Pending / failed | Distinct processing states; not valid nonmatch |
| Delayed / stale | Actual known observation time and delay; unknown explicitly labeled |
| Corrected | Current corrected evidence and notice |
| Retracted | Not active; authorized explanation/history only |
| Suspended | No affected active evidence; safe temporary notice |
| Withheld | Generic non-disclosing response where rights require |
| Unauthorized / expired | Safe denial or reauthentication |
| Mutation failed | Preserve last confirmed state and safe retry |

Coverage is valid evaluations divided by frozen expected manifest; disabled rules excluded, enabled missing/pending/failed included, zero denominator N/A. Publication holds and freshness independent of coverage and lifecycle. Current holds override cached or historical page state. No fake zeros, no stale active output, no optimistic success for asynchronous operations. Display last valid authorized data only with accurate status and current rights.

## 14. Accessibility, discovery and privacy

Target WCAG 2.2 AA, not a conformance claim. Semantic landmarks, skip link, meaningful page titles, heading hierarchy, visible focus, keyboard-accessible navigation, readable reflow and accessible chart alternatives. Announce asynchronous state changes without excessive interruptions; restore focus after navigation/dialogs. Indonesian plain language, consistent terminology, dates with explicit WIB/session context and UTC instants where technical detail requires. Public pages may be indexed only after release approval; protected research, account and admin pages should not be indexed. Robots/noindex are not access controls. No public sitemap entries for private routes or token links. No PII in URLs, page titles, analytics or logs. Telemetry records qualifying successful research rendering, not navigation clicks as activation; use accepted registration/verification semantics in SUCCESS_METRICS v0.3.0. No unauthorized third-party analytics or AI transfer.

## 15. Delivery and reconciliation obligations

Inertia pages and REST resources share Marko application services and authorization. Web routes above are distinct from approved /api/v1 and /admin/api/v1 contracts. Use explicit page props, safe serialization, current rights checks and no raw ORM/provider payloads. Design System will define components, tokens and responsive rules; Page Specifications will define interactions, fields and state transitions; Wireframes will define layouts. No code or UI implementation here. Confirm route conflicts, package compatibility, admin guard/MFA and browser behavior against selected tagged releases. J0–J2 and API/SECURITY v0.3.0 establish the controlling policies; remaining page/component/layout mappings and evidence require review before M00. Architecture v0.2.0 source recovered and inspected; final dependency audit remains open. No material B0 reduction without owner approval. No M01 closure or external release inferred.

## 16. Acceptance fixtures (specified, not executed)

| ID | Scenario | Expected result |
|---|---|---|
| IA-T01 | Visitor opens landing | Accurate release status, no protected data |
| IA-T02 | Visitor opens methodology | Public rule explanation and limitations |
| IA-T03 | Visitor deep-links Radar | Safe authentication path |
| IA-T04 | Unverified user requests research | Denied, verification path available |
| IA-T05 | Verification link opened by scanner | No token consumption by GET |
| IA-T06 | Verified user returns from login | Safe authorized original destination or homepage |
| IA-T07 | External return URL | Rejected |
| IA-T08 | Desktop primary navigation | Global navigation and market subnavigation expose all four research destinations |
| IA-T09 | Mobile navigation | Hamburger exposes same destinations; no bottom navigation, only main navbar sticky |
| IA-T10 | Radar filter then detail/back | Valid filter context preserved |
| IA-T11 | Two same-session events | Canonical neutral order |
| IA-T12 | Event detail | Free exact evidence and source lineage |
| IA-T13 | Equality or zero baseline | No fabricated match |
| IA-T14 | Partial empty Radar | Incomplete coverage disclosed |
| IA-T15 | Disabled B1 stats failure | No B1 tab/filter or B0 blockage |
| IA-T16 | Enabled indicator missing | Unavailable, no local fallback |
| IA-T17 | Unknown quote timestamp | Explicit unknown, no receipt substitution |
| IA-T18 | Pulse missing quote | Not unchanged or full-market breadth |
| IA-T19 | Corrected event | Current notice and evidence |
| IA-T20 | Retracted event deep link | Not active; authorized history only |
| IA-T21 | Suspended event in cached page | Current hold blocks active output |
| IA-T22 | Rights revoked during pagination | Stop disclosure and invalidate snapshot |
| IA-T23 | Other user's watchlist URL | Safe denial |
| IA-T24 | User visits admin URL | Separate admin guard and MFA |
| IA-T25 | Admin without permission | Hidden navigation and server denial |
| IA-T26 | Admin config mutation | Versioned, audited, authorized action |
| IA-T27 | Admin tries forced match | Denied |
| IA-T28 | Keyboard navigation and chart | Focus, labels and accessible alternative |
| IA-T29 | Private page indexing | No public sitemap entry; auth enforced |
| IA-T30 | Feedback submission fails | Confirmed state retained; safe retry |
| IA-T31 | Future AI or billing URL | No active beta capability |
| IA-T32 | Reconciliation or M01 unresolved | No M00 closure or production authorization |
| IA-T33 | Guest opens market homepage | Clearly labeled synthetic preview; no protected data or implied live feed |
| IA-T34 | Verified login without return target | Homepage, not Radar or customer dashboard |
| IA-T35 | Desktop/mobile shell | No customer sidebar; only main navbar sticky; admin sidebar isolated |
| IA-T36 | Navbar search and hamburger | Authorized results only, mutual exclusion, focus restored |
| IA-T37 | Mobile Radar filter sheet | Explicit apply/cancel; coverage precedes cards; detail opens page |
| IA-T38 | Expanded chart exit | Restore valid context; current rights and holds override old state |
| IA-T39 | Event detail progressive evidence | Both visual evidence forms and complete free exact evidence; same authorized revision |
| IA-T40 | Watchlist/account tabs | Existing routes and ownership enforced; no new entitlement |
| IA-T41 | Reduced motion or evidence suspension | No animation delays essential content or removal |
| IA-T42 | Unapproved market or feature | No active navigation or fabricated capability |
| IA-T43 | Mobile authentication | Form priority, explicit verification mutation and safe return |

## 17. Reconciliation register

| ID | Outstanding obligation | Resolution path |
|---|---|---|
| IA-RC01 | BRAND_GUIDELINES v0.2.0 specifies Inter and earlier typography | Targeted owner-approved brand revision to Plus Jakarta Sans, JetBrains Mono retained, kinetic editorial geometry/motion; preserve old bytes; verify licenses and accessibility |
| IA-RC02 | DESIGN_SYSTEM, PAGE_SPECIFICATIONS and WIREFRAMES v0.1.0 contain superseded shell/default/layout decisions | Revise 035, 036, 037 individually, with approval between each; do not implement stale layouts |
| IA-RC03 | API_DESIGN section 15 `/explore/{instrument_id}` differs from IA `/instruments/{instrument_id}` | Retain latter as proposed canonical web route; reconcile API_DESIGN explicitly; REST unchanged |
| IA-RC04 | PS reconciliation: generic 409 versus specific 412/428, missing account security/email/session and admin permission/reveal action mappings | Preserve specific preconditions where applicable; review exact action contracts; no invented endpoints |
| IA-RC05 | PRD/FR-016/017/026/027, feature matrix, journeys and metrics | Reconcile verification, welcome, access, registration/activation, admin user/config/session workflows; review homepage entry effects on journeys without redefining WMR or activation |
| IA-RC06 | Guest research, guest feedback, watchlist capacity and privacy policy unresolved | Preserve verified baseline and actual capabilities; separate owner/legal/data rights approval |
| IA-RC07 | Architecture source recovery and release compatibility | Final M00 dependency audit; M01 provider/legal and separate implementation/release gates remain open |

## 18. Account navigation and page-state reconciliation

The 39 existing page IDs and routes are retained. No additional URL, alias, REST endpoint or permission key is selected. IA-A02 registration commits account and verification intent atomically; IA-A03 distinguishes pending verification from mail delivery; IA-A04 GET is non-consuming and explicit POST consumes a valid single-use token and commits one logical welcome intent. Generic resend/recovery, safe token handling and candidate expiry controls follow SECURITY. Login and verification return to homepage or a currently authorized normalized local destination; verification does not automatically create a session. No forced Radar. Invalid or revoked return falls back safely.

IA-R09/R10: proposed restricted own settings states for unverified accounts, subject to current authority; password change requires recent authentication and current credential proof. Email replacement keeps old verified address until new verification and transactional uniqueness; one pending change, cancellation/replacement fences old token, revoke affected sessions and notify old address where safe. Show pending, canceled, expired, conflict and committed states without claiming mail delivery. Own-session listing/revocation includes other devices, opaque references only, no tokens; current session revocation clears protected context. Exact expiry, session representation and bulk action mappings unresolved.

IA-R11: submitted/pending/completed/failed privacy status, identity-verified own requests, reviewed fulfillment and backup/current-authority reconciliation; 202 never means deletion complete. Suspended users cannot enter general account shell; proposed restricted privacy entry/state, exact route and identity proof pending. Public privacy page offers safe guidance, not unrestricted request records. Retention, lawful basis and response periods remain legal review items.

IA-R07/R08: verified ownership and current authority; mutations blocked until protective per-user/per-list capacity verified and approved, atomic concurrent checks; no numeric limits or unlimited entitlement. IA-R12 verified-active feedback only, optional contact consent separate, no raw text in analytics. Public previews cannot contain actual protected observations or count as research.

## 19. Administrator navigation and interface states

IA-D03–13 navigation is permission-filtered, not authorization. Separate guard/MFA; explicit read, mutation, reveal and approval categories per API/SECURITY v0.3.0. IA-D04 masked default; reveal requires separately scoped field/purpose grant, recent authentication, justification and restricted audit; no secrets. Session revocation and suspension remove current access. IA-D05/06 versioned content/configuration, allowlisted changes and rights checks. IA-D07/09 bounded correction/recovery intents with generation fencing; IA-D11 incident protective containment immediately when authorized, no automatic reopening. IA-D13 permission escalation and restoration/hold release require independent eligible reviewer, no self-escalation or single-operator exception; bind approval to intent, target, version/generation and evidence; material change invalidates. Missing reviewer blocks high-risk action. Mandatory audit and current authority required; exact keys, role assignments and detailed classification remain pending. Proposed approval/reveal states within existing pages, no new routes.

| Response | Proposed interface treatment |
|---|---|
| 409 | Explain safe domain/snapshot/idempotency conflict; restart invalidated pagination or review intent, no blind retry |
| 412 | Stale supplied required version; reload authorized current state and explicitly reconfirm |
| 428 | Missing required precondition; obtain authorized current version before resubmission |
| 422 | Safe field validation, preserve non-sensitive input |
| 202 | Durable acceptance, pending status, not completion |
| 401/403/404 | Safe reauthentication or denial; no protected existence disclosure |
| 503 | Safe operation unavailable; retain containment, no optimistic success |

Authorization precedes revealing precondition errors; replay requires current authority. Preserve last confirmed state only if still authorized; immediately remove revoked evidence, including history/partial props. No blind retry after ambiguous commit. Persistent worker isolation, transactional cleanup and independent recovery fencing remain mandatory.

## 20. Policy traceability and additional acceptance fixtures

| Policy | Exact owner direction | IA application |
|---|---|---|
| J0-P01 | Canonical instrument web route `/instruments/{instrument_id}` | §7/9 canonical route |
| J0-P02 | Require email verification before research | §3/18 verified access |
| J0-P03 | Guest access limited to public information and synthetic previews | §5/11 synthetic only |
| J0-P04 | Guest feedback: registered users only | §18 no anonymous feedback |
| J0-P05 | Defer numeric watchlist limits until capacity evidence | §18 capacity deferral |
| J0-P06 | Defer exact privacy and retention periods to legal review | §18 legal retention |
| J0-P07 | Feedback eligible only for verified accounts | §18 verified feedback |
| J0-P08 | Post-login and post-verification homepage or safe authorized return | §10/18 safe return |
| J0-P09 | One logical welcome email after verification | §6/18 welcome |
| J0-P10 | Recent authentication; verify new email before replacing old address | §18 email replacement |
| J0-P11 | View and revoke own sessions; support logout from other devices | §18 sessions |
| J0-P12 | Suspended accounts blocked from research; safe restricted privacy request channel retained | §18 restricted privacy |
| J0-P13 | Granular administrator permissions, deny by default | §19 permissions |
| J0-P14 | Masked by default; separately authorized, justified and audited sensitive reveal | §19 reveal |
| J0-P15 | Independent approval for high-risk privileged changes; no self-escalation | §19 approval |
| J0-P16 | Activation 168 hours from account creation; measure verification separately | §21 measurement |
| J0-P17 | Durable privacy request, status tracking and reviewed fulfillment | §18 durable privacy |
| J0-P18 | Require verified protective watchlist limits before activation | §18 capacity gate |

All additional fixtures are proposed and NOT_RUN.

| ID | Scenario | Expected result |
|---|---|---|
| IA-T44 | Guest or unverified navbar search | No actual search or protected results |
| IA-T45 | Canonical selection | Existing IA-R05 route; no alias or REST change |
| IA-T46 | Verification and return | GET non-consuming; POST single-use; safe homepage fallback |
| IA-T47 | Pending email replacement | Old address retained; stale token fenced |
| IA-T48 | Own session revoked | Protected context removed; no token disclosure |
| IA-T49 | Suspended privacy request | Restricted identity proof; truthful durable status |
| IA-T50 | Capacity unavailable or concurrent overflow | Mutation blocked atomically |
| IA-T51 | Unverified feedback | Denied; no success telemetry |
| IA-T52 | Masked admin lookup and reveal | Separate grant, reason, recent auth and audit |
| IA-T53 | High-risk approval missing or stale | Blocked; immediate authorized containment distinct |
| IA-T54 | 409/412/428 states | Distinct safe recovery, no blind retry |
| IA-T55 | Verification and synthetic previews | No activation reset or unearned WMR credit |

## 21. Reconciliation disposition and approval

IA-RC01: brand v0.4.0 direction accepted; production assets, font licensing and accessibility evidence open. IA-RC02: v0.2.0 UI revisions accepted historically; review DS/PS/WF for J3 impact individually. IA-RC03/R01: canonical route accepted and API v0.3.0 corrected; no alias approved. IA-RC04/R04: API/SECURITY action proposals accepted at documentation level; exact new URLs, schemas, permission keys and page interaction mappings remain open. IA-RC05/R02/R03/R05: J1/J2 accepted; UI propagation continues. IA-RC06/R06: J0 policies accepted, numeric capacity and privacy/legal evidence open. IA-RC07: runtime compatibility and release evidence open. Original §17 register retained as historical obligations, not current contradictory policy. R01–14 remain tracked; no formal audit closure.

WMR counts valid authorized event detail or validated chart renders, Monday–Sunday WIB; ACT-001 first valid event detail within 168h of account creation, eligible mature registrations including unverified; ACT-002 unchanged; VER-001/002 separate verification measurement; mature exact local D7/D30 unchanged. No navigation, synthetic preview, failed render or verification alone qualifies as research. Missing telemetry is not zero. No raw email/token/session/feedback/watchlist content in analytics. B0/B1/F/X, ADR-001–010 and A01–04 preserved.

Owner review requested. All 39 inventory rows and 43 original fixtures retained; IA-T44–55 proposed, all NOT_RUN. No implementation, provisioning, live provider calls or legal review. M00/M01 remain open; production requires both accepted and explicit authorization; external release separately gated. Next DESIGN_SYSTEM impact review only after explicit authorization. Source checksums available from conversation compared for FEATURE_MATRIX, USER_JOURNEYS, SUCCESS_METRICS, API_DESIGN, SECURITY v0.3.0 and ADR-001; other approval hashes unavailable in current context. Dependency resolution and exact row checks are not exhaustive semantic certification.
