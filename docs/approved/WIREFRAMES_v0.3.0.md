---
project: Seeknail
document: WIREFRAMES
artifact: '037'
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
  PAGE_SPECIFICATIONS: 0.3.0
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
# Seeknail — Wireframes

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and authority

Low-fidelity, text-based wireframes for all 39 approved page contracts. Each WF identifier corresponds to the same PS and IA suffix. Layouts are proposals, not application code or final visual assets. The approved Marko/Inertia React, Tailwind, shadcn/ui and Lightweight Charts architecture remains unchanged; native Marko Admin may use equivalent layouts. Page contracts control behavior; these sketches do not authorize new routes, actions, data rights or product scope.

## 2. Shared shells and dimensions

Website-first, kinetic editorial composition. Plus Jakarta Sans primary, JetBrains Mono technical; 0–4px corners, 1px separators, 2px editorial rules, 12-column desktop grid (7:5 or 8:4 candidate), 8-column tablet and 4-column mobile. Use DS v0.3.0 semantic colors and typography, not default framework styling. Desktop 1440px and mobile 390px reference; test 320px reflow. Candidate 1024px transition subject to content fit. Gutters 24–32px desktop, 16px mobile; research max 1440px, public 1120px (market may use research width), auth form 480px. Only main customer navbar sticky (64px candidate).

```text
DESKTOP CUSTOMER
+------------------------------------------------------------------+
| seeknail. | Pasar Radar Eksplorasi Pantauan | Search | Account    | sticky
+------------------------------------------------------------------+
| Indonesia / IDX | Ringkasan Pasar (where relevant)               | scroll
| Eyebrow / heading                                                |
| Main editorial content / contextual tabs / filters               |
| Normal-flow footer / methodology / legal                         |
+------------------------------------------------------------------+
MOBILE CUSTOMER
+----------------------------+
| seeknail. | Search | Menu  | sticky
+----------------------------+
| IDX context (if relevant)  | scroll
| Heading / status           |
| Stacked content            |
| Footer                     |
+----------------------------+
ADMIN DESKTOP (separate guard + MFA)
+----------------------------+
| Admin identity / account   |
+---------+------------------+
| Allowed | Operational page |
| sidebar | diagnostics      |
+---------+------------------+
```

No customer sidebar or persistent bottom navigation. Guest, unverified and suspended visitors receive public information and labeled synthetic previews only; verified active researchers receive protected navigation subject to current authority. No actual search for other actors. Shared shell sketches are conditional, not unconditional links. §§8–11 control conflicting historical wording. Login/register simplified header and split editorial layout; mobile form priority. Admin sidebar 240px candidate; mobile permission-filtered drawer. Skip link, landmarks, focus order, 44px preferred targets, 200% text zoom, 400% reflow, labeled local table scroll, light/dark/system and reduced motion. No fixed evidence clipping. Menu and search mutually exclusive; restore focus on close.

## 3. Page wireframe inventory

Each line in a desktop/mobile sketch represents an ordered content region, not literal dimensions. Shared shell surrounds each sketch. Controls are conditional on current authority and approved contracts. No invented counts or values are required.


### WF-P01 — `/`

Trace: PS-P01, IA-P01.

```text
DESKTOP
[ Market headline / tagline ]
[ Actual release and access status ]
[ Labeled synthetic guest preview OR authorized verified context ]
[ Scope / freshness / coverage where applicable ]
[ Research entry links ]
[ Methodology / limitations / authorized CTA ]
[ Legal footer ]

MOBILE
[ Market headline / tagline ]
[ Actual access status ]
[ Labeled preview or authorized context ]
[ Scope / freshness / coverage ]
[ Stacked research links ]
[ Methodology / limitations / CTA ]
[ Footer ]
```

Beranda: market-oriented editorial introduction, tagline, actual beta/access status, labeled synthetic market preview for guests or authorized stored context for verified users, scope/freshness/coverage where applicable, Radar/Explorer/Pulse/Watchlist entry links, methodology, limitations, CTA, legal footer — Public status; register only if authorized, otherwise explain availability. DS-C02/09/19/21/22/28. Never mix synthetic and actual counts; no protected guest props. No invented coverage, pricing or live claims; mobile stack. FR-019.


### WF-P02 — `/methodology`

Trace: PS-P02, IA-P02.

```text
DESKTOP
[ Title ]
[ source and daily scope ]
[ rule catalog ]
[ limitations ]

MOBILE
[ Title ]
[ source ]
[ stacked rules ]
[ limitations ]
```

Metodologi: source, daily scope, approved rule catalog, data gaps, correction and nonadvice limitations — Approved content, links to exact rule versions and glossary; no restricted observations. DS-C19. FR-020.


### WF-P03 — `/methodology/{rule_id}/{version}`

Trace: PS-P03, IA-P03.

```text
DESKTOP
[ Breadcrumb ]
[ rule/version ]
[ condition ]
[ comparison window ]
[ limitations ]
[ related glossary ]

MOBILE
[ Back ]
[ rule/version ]
[ condition ]
[ window ]
[ limitations ]
[ glossary ]
```

Detail Metodologi: identity/version, condition, inputs, comparison window, synthetic example, limitations — GET /public/methodology/{rule_id}/{version}; unknown version safe 404; historical method labeled, no implied activation. DS-C08/19. FR-020/006.


### WF-P04 — `/glossary`

Trace: PS-P04, IA-P04.

```text
DESKTOP
[ Title ]
[ discovery directory / contextual filters ]
[ definition list ]
[ related links ]

MOBILE
[ Title ]
[ discovery directory / contextual filters ]
[ stacked definitions ]
[ links ]
```

Glosarium: searchable plain Indonesian definitions and related methodology — GET /public/glossary; local filtering of approved content; no results distinct from failure. DS-C04/13/19. FR-020.


### WF-P05 — `/status`

Trace: PS-P05, IA-P05.

```text
DESKTOP
[ Title ]
[ public status ]
[ affected features ]
[ update time ]
[ limitations ]

MOBILE
[ Title ]
[ status ]
[ affected features ]
[ time ]
[ limitations ]
```

Status layanan: actual availability, affected public features, known limitations, update time — GET /public/status; unknown status explicit, no internal health, quotas or secrets. DS-C09/15. FR-019.


### WF-P06 — `/terms`

Trace: PS-P06, IA-P06.

```text
DESKTOP
[ Title ]
[ effective date/version ]
[ reviewed terms sections ]

MOBILE
[ Title ]
[ version ]
[ readable sections ]
```

Ketentuan Penggunaan: reviewed version, effective date, readable sections — GET /public/legal/{document}; only approved publication, no draft presented as binding. FR-021.


### WF-P07 — `/privacy`

Trace: PS-P07, IA-P07.

```text
DESKTOP
[ Title ]
[ version ]
[ purposes ]
[ rights/contact ]
[ request guidance ]

MOBILE
[ Title ]
[ version ]
[ stacked sections ]
[ privacy link ]
```

Kebijakan Privasi: reviewed purposes, rights/contact and request guidance — Same legal resource; no invented retention or legal guarantees; link account privacy where authorized. FR-021/017.


### WF-P08 — `/disclaimer`

Trace: PS-P08, IA-P08.

```text
DESKTOP
[ Title ]
[ version ]
[ limitations ]
[ delay ]
[ independent research ]
[ no recommendations ]

MOBILE
[ Title ]
[ version ]
[ stacked reviewed limitations ]
```

Penafian: limitations, data delay, independent research and no recommendations — Same legal resource; reviewed copy, no assertion disclaimer alone ensures compliance. FR-021.


### WF-A01 — `/login`

Trace: PS-A01, IA-A01.

```text
DESKTOP
[ Brand motif and tagline ⟷ Email / password / show-hide ]
[ Form error / submit ]
[ Recovery / register / legal links ]

MOBILE
[ Compact brand introduction ]
[ Email / password / show-hide ]
[ Error / submit ]
[ Recovery / register / legal links ]
```

Masuk: email, password, show/hide, recovery/register links — POST /login; generic failure, rate limit, rotate session; verified → safe authorized return or homepage, unverified → verification. DS-C03/17.


### WF-A02 — `/register`

Trace: PS-A02, IA-A02.

```text
DESKTOP
[ Brand motif ⟷ Necessary identity / email / password / confirmation ]
[ Reviewed legal links / submit ]
[ Login link ]

MOBILE
[ Compact brand introduction ]
[ Identity / email / password / confirmation ]
[ Reviewed legal links / submit ]
[ Login link ]
```

Daftar: necessary identity fields, email, password, confirmation, reviewed legal links — POST /register; 15-character minimum, support at least 64, paste/password managers; generic duplicate response; durable account + verification intent, not delivery claim. No mandatory survey.


### WF-A03 — `/verify-email`

Trace: PS-A03, IA-A03.

```text
DESKTOP
[ Centered status ]
[ masked destination ]
[ resend ]
[ recovery/logout ]

MOBILE
[ Status ]
[ destination ]
[ resend ]
[ recovery/logout ]
```

Verification pending, masked destination where authorized, resend, logout/recovery — POST /email/verification/resend; generic accepted response, throttle; no protected research until verified; SMTP outage does not undo account.


### WF-A04 — `/verify-email/confirm`

Trace: PS-A04, IA-A04.

```text
DESKTOP
[ Centered token status ]
[ explicit confirm ]
[ invalid/expired guidance ]

MOBILE
[ Status ]
[ confirm ]
[ guidance ]
```

Explicit confirmation, expired/invalid token guidance — POST /email/verification/confirm; GET preview never consumes token; 24h candidate expiry; atomic one-use; one logical welcome intent after first verification.


### WF-A05 — `/forgot-password`

Trace: PS-A05, IA-A05.

```text
DESKTOP
[ Centered email form ]
[ submit ]
[ generic result ]
[ login link ]

MOBILE
[ Email ]
[ submit ]
[ generic result ]
[ login link ]
```

Email input, generic recovery instructions, return to login — POST /forgot-password; same public response regardless of existence, throttle; no inbox delivery guarantee.


### WF-A06 — `/reset-password`

Trace: PS-A06, IA-A06.

```text
DESKTOP
[ Centered token status ]
[ new password ]
[ independent review / confirmation / actual outcome ]
[ submit ]
[ login ]

MOBILE
[ Token status ]
[ fields ]
[ submit ]
[ login ]
```

New password/confirmation, token state, return to login — POST /reset-password; 30min candidate expiry, atomic one-use, revoke sessions, security notice, no automatic login.


### WF-R01 — `/radar`

Trace: PS-R01, IA-R01.

```text
DESKTOP
[ Editorial heading ]
[ Session / scope / freshness / coverage ]
[ Inline date / symbol / enabled type filters / apply / reset ]
[ Table: instrument / event / session / measurement / status / detail ]
[ Cursor / methodology ]

MOBILE
[ Heading ]
[ Session / scope / freshness / coverage ]
[ Filter trigger / applied chips ]
[ Sharp event cards: identity / session / measurement / status / detail ]
[ Cursor / methodology ]
```

FR-001–003/024/030; DS-C01/05/07/09/10/13/16/19. Flagship research destination, verified account; not default website entry. Order: heading/purpose, effective session/scope/freshness/coverage, filters, neutral feed, pagination, methodology. GET /capabilities and /events. Filter event types, qualified symbols and date; apply/reset; preserve safe query on detail return. Only enabled types selectable. Each row/card shows identity, event label, session, native measurement, lifecycle notice and evidence link. Sort session descending, qualified symbol ordinal ascending, event type then stable ID ascending. No magnitude ranking. Desktop inline filter bar and semantic table; mobile explicit apply/cancel filter sheet and sharp stacked cards, visible coverage before list. Complete empty versus partial empty must differ; stale snapshot restarts. Acceptance: same filters produce same authorized order, no stale/retracted/withheld card, no fabricated count. Event opens dedicated page, not modal. DS-C21/22/23 as applicable.


### WF-R02 — `/events/{event_id}`

Trace: PS-R02, IA-R02.

```text
DESKTOP
[ Back / identity / lifecycle notice ]
[ Beginner summary ⟷ prominent native measurement ]
[ Comparison graphic ⟷ annotated historical chart ]
[ Progressive exact condition / units / 21-session evidence ]
[ Provenance / revision / timestamps / limitations ]
[ Instrument / methodology links ]

MOBILE
[ Back / identity / lifecycle notice ]
[ Summary / native measurement ]
[ Comparison graphic ]
[ Annotated chart or unavailable notice ]
[ Expandable complete exact evidence ]
[ Provenance / revision / timestamps / limitations ]
[ Related links ]
```

FR-004–006/025/030; DS-C07/08/09/13/19. GET /events/{event_id}. Identity, status/correction, beginner summary, exact measured values and condition, prior window, provenance, limitations, instrument and methodology links. Volume: current volume, prior sum/count/mean, ratio numerator/denominator, strict 20V > 2S with positive S; high/low: current close, prior extrema, all tied occurrence sessions chronological. All require 21 compatible completed eligible daily bars, current excluded, no missing gaps. Equality nonmatch; zero baseline unavailable. Show exact operands and units, method/rule version, authorized revision references, finality/adjustment, known timestamps. Display rounding never determines outcome. No score or future direction. Desktop asymmetric editorial report with prominent native measurement; mobile sequential sections. DS-C25 comparison graphic and annotated historical chart precede progressive exact evidence disclosure. Volume graphic uses consistent zero-based scale for current volume, prior mean and twice-mean threshold; price graphic uses labeled price axis with current close and prior extrema. All tied sessions remain in exact evidence. Graphics and evidence share authorized revision; if chart unavailable disclose and retain authorized exact evidence. No paywall, projections or distorted axes. If revision differs from feed, explicitly refresh or disclose newer revision; never mix evidence. Suspended: notice without suspect values; retracted: notice and permitted history only; withheld: generic response. Acceptance: valid evidence fully accessible, current authority checked, no recommendation.


### WF-R03 — `/events/{event_id}/revisions/{revision_id}`

Trace: PS-R03, IA-R03.

```text
DESKTOP
[ Historical banner / current link ]
[ Revision and correction context ]
[ Authorized editorial summary / measurement ]
[ Comparison / chart where authorized ]
[ Exact evidence / provenance / limitations ]

MOBILE
[ Historical banner / revision context ]
[ Authorized summary / measurement ]
[ Comparison / chart where authorized ]
[ Exact evidence / provenance / limitations ]
[ Current link ]
```

FR-006/025; DS-C08/09/19. GET matching revision resource. Clearly historical header, revision and correction context, authorized evidence, link current detail. No active implication or stale values reused as current. Current rights apply even to historical records; generic denial if withheld. Same responsive evidence layout. Acceptance: retracted or superseded history cannot enter active feed; revoked rights block direct URL.


### WF-R04 — `/explore`

Trace: PS-R04, IA-R04.

```text
DESKTOP
[ Heading ]
[ authorized discovery directory / contextual filters ]
[ scope ]
[ semantic results table ]
[ cursor ]

MOBILE
[ Heading ]
[ discovery directory / contextual filters ]
[ scope ]
[ result rows ]
[ cursor ]
```

FR-007; DS-C04/06/13/16. GET /instruments; authorized discovery directory, qualified identity and supported scope. Global ticker/name search exclusively in navbar; results link canonical instrument detail. No arbitrary provider search or unsupported market inference. Mobile stacked results; desktop semantic table. Distinguish unsupported, no match and service failure. Acceptance: duplicate ticker across markets remains unambiguous; no upstream fanout.


### WF-R05 — `/instruments/{instrument_id}`

Trace: PS-R05, IA-R05.

```text
DESKTOP
[ Identity / bookmark ]
[ Quote / own observation time / source ]
[ Range / series controls / expand ]
[ Wide daily chart / neutral markers / gaps ]
[ Accessible exact table ]
[ Neutral events / source / methodology ]

MOBILE
[ Identity / bookmark ]
[ Quote / own time / source ]
[ Range controls / expand ]
[ Responsive chart / markers / gaps ]
[ Accessible exact table ]
[ Events / source / methodology ]
```

FR-007–010; DS-C09/11/12/13/16/19. GET instrument, candles, events; conditional indicators only when activated. Order identity, quote with own time/source, daily chart and accessible table, relevant neutral events, source/methodology. Select compatible series/range within bounds; crosshair and keyboard-accessible range controls; show gaps versus market closure, no synthetic fill or incompatible splice. Quote observation time unknown remains unknown. Exact strings in table, chart coordinates display-only. Neutral markers link authorized event, not buy/sell arrows. Desktop wide embedded chart; mobile responsive chart and labeled table scroll. DS-C24 expanded contextual workspace (no new route), explicit exit, Escape where appropriate, portrait/landscape without forced rotation, accessible values and restored focus/range/scroll only after authority check. Candidate default three months if available, disclose actual range. DS-C26 bookmark opens own-list selector; confirmed membership only. B1 provider RSI/EMA/MACD only verified values; missing unavailable, no local formula. Acceptance: chart failure isolated from other authorized sections; no stale marker or fabricated quote.


### WF-R06 — `/pulse`

Trace: PS-R06, IA-R06.

```text
DESKTOP
[ Heading / supported subset / basis ]
[ Freshness / separate quote and evaluation coverage ]
[ Factual up / down / unchanged / missing counts ]
[ Limitations ]
[ Authorized instrument directory ]
[ Recent neutral events ]
[ Conditional provider context only if enabled ]

MOBILE
[ Heading / supported subset / basis ]
[ Freshness / separate coverage ]
[ Stacked factual counts incl missing ]
[ Limitations ]
[ Instrument directory ]
[ Recent neutral events ]
[ Conditional context if enabled ]
```

FR-011–013/024; DS-C06/09/10/11/13. GET /pulse, conditional /pulse/breadth and /pulse/movers. Scope/version, eligible instruments, valid comparable quote count, positive/negative/unchanged and missing/incomparable counts, basis/time, limitations. Label supported subset, not full IDX; missing not unchanged. Optional provider breadth/movers only approved factual contract, no local reconstruction or desirability ranking. Continuous editorial sections on desktop and mobile: scope, freshness, coverage, factual counts and limitations, then authorized instrument directory and recent event links using existing Explorer/Radar resources where available. Quote and evaluation coverage are separate denominators; no new provider calls or formulas. No heatmap, index chart or news requirement. Acceptance: optional failure does not break basic Pulse; no invented full-market coverage.


### WF-R07 — `/watchlists`

Trace: PS-R07, IA-R07.

```text
DESKTOP
[ Editorial title ⟷ own list count if known ]
[ Create action ]
[ Numbered directory rows / open / rename / delete ]
[ Empty guidance when applicable ]

MOBILE
[ Title / create ]
[ Numbered stacked directory rows ]
[ Contextual actions ]
[ Empty guidance ]
```

FR-014; DS-C02/03/06/13/14/15. GET/POST /watchlists; own lists, create, open, rename/delete via approved resource actions. All mutations blocked until verified protective limits are approved; use server capabilities, no invented limits. Confirm deletion names list; no instrument deletion. Empty guidance to create list. DS-C21 numbered editorial directory, sharp separators, prominent create action; mobile stacked rows. Acceptance: repeated create intent one effect, cross-account access denied, conflict reload.


### WF-R08 — `/watchlists/{id}`

Trace: PS-R08, IA-R08.

```text
DESKTOP
[ Back / title / rename / delete ]
[ Instrumen / Kejadian teknikal tabs ]
[ Selected tab: member table / add / remove OR neutral event feed ]
[ Cursor where applicable ]

MOBILE
[ Back / title / actions ]
[ Nonsticky tabs ]
[ Selected tab: member rows / add / remove OR event cards ]
[ Cursor ]
```

FR-014/015; DS-C04/06/07/09/14/16. GET list and /events; PATCH rename, DELETE list, PUT/DELETE members/{instrument_id}. List title, members, contextual membership selection (not global search), remove, neutral events scoped to current membership. No portfolio/holdings/trade controls. Membership mutation idempotent; cursor invalidated when membership changes. DS-C23 contextual Instrumen / Kejadian teknikal tabs, desktop member table or rows and neutral event list; mobile member rows and event cards. DS-C26 selector with explicit pending/committed state; optional authorized stored quote requires own time/source disclosure. Acceptance: concurrent capacity enforced server-side, no optimistic success or stale membership events.


### WF-R09 — `/account`

Trace: PS-R09, IA-R09.

```text
DESKTOP
[ Account heading / verification status ]
[ Profil / Keamanan / Privasi route tabs ]
[ Profile description ⟷ minimal profile controls ]
[ Appearance description ⟷ theme controls ]
[ Logout POST ]

MOBILE
[ Heading / status ]
[ Route tabs ]
[ Profile fields / save ]
[ Theme controls ]
[ Logout ]
```

FR-017/028; DS-C03/09/15/17/20. GET/PATCH /account; own minimal profile, verification state, theme, security/privacy links and logout POST. Email change requires recent authentication, new-address verification, uniqueness and old-address notice where safe; exact action mapping pending. No plaintext shared props. Horizontal Profil / Keamanan / Privasi route tabs across PS-R09–11; asymmetric description/control columns, stacked mobile. Theme preference non-sensitive local state, no account synchronization requirement. Mobile single column. Acceptance: current session/ownership checked, no false completion.


### WF-R10 — `/account/security`

Trace: PS-R10, IA-R10.

```text
DESKTOP
[ Account heading / route tabs ]
[ Password description ⟷ controls ]
[ Email replacement description ⟷ pending / confirm / cancel state ]
[ Sessions description ⟷ authorized session list ]
[ Recent auth / revoke confirmation when needed ]

MOBILE
[ Heading / route tabs ]
[ Password controls ]
[ Email replacement / pending state ]
[ Session rows ]
[ Recent auth / confirmation ]
```

FR-017/028; DS-C03/14/15/17. Password and session controls within SECURITY, recent authentication for sensitive action, revoke sessions as authorized. Exact password/session action contracts not enumerated in API_DESIGN; resolve before implementation, no invented endpoint. No persistent remember-me. Acceptance: expired reauthentication blocks action, revoked session cannot read cached protected data.


### WF-R11 — `/account/privacy`

Trace: PS-R11, IA-R11.

```text
DESKTOP
[ Account heading / route tabs ]
[ Reviewed privacy scope ⟷ request form ]
[ Confirmation / own request status ]

MOBILE
[ Heading / route tabs ]
[ Reviewed scope / form ]
[ Confirmation / status ]
```

FR-017/028; DS-C03/09/14/15. POST /account/privacy-requests and GET /account/privacy-requests/{id}. Explain reviewed request types, scope, confirmation, status submitted/pending/completed/failed. No claim deletion on enqueue; reconcile backups and current authority. No unrestricted market data export. Acceptance: own request only, actual verified completion, no sensitive telemetry.


### WF-R12 — `/feedback`

Trace: PS-R12, IA-R12.

```text
DESKTOP
[ Heading ]
[ category ]
[ optional event reference ]
[ privacy guidance ]
[ text ]
[ submit/result ]

MOBILE
[ Heading ]
[ stacked fields ]
[ guidance ]
[ submit/result ]
```

FR-018; DS-C03/13/15. POST /feedback; category, optional authorized event reference, minimal text, privacy guidance, submit result. No automatic raw provider payload, PII or screenshot attachment. Generic safe failure, idempotent submit. Verified active accounts only; no guest or unverified submission. Acceptance: one logical submission, no raw text in analytics, feedback not investment advice request workflow.


### WF-D01 — `/admin/login`

Trace: PS-D01, IA-D01.

```text
DESKTOP
[ Separate admin centered login form ]
[ generic errors ]

MOBILE
[ Separate admin single-column login ]
```

Separate identity/password, generic errors, MFA transition — Approved admin auth flow; no public registration, user cookie insufficient.


### WF-D02 — `/admin/mfa`

Trace: PS-D02, IA-D02.

```text
DESKTOP
[ Separate MFA challenge ]
[ authorized enrollment/recovery ]
[ errors ]

MOBILE
[ Challenge ]
[ authorized recovery ]
[ errors ]
```

TOTP challenge/enrollment/recovery as authorized — Approved MFA flow; no protected props before completion, no bypass.


### WF-D03 — `/admin`

Trace: PS-D03, IA-D03.

```text
DESKTOP
[ Admin heading ]
[ health/coverage summaries ]
[ incidents ]
[ permitted links ]

MOBILE
[ Health ]
[ coverage ]
[ incidents ]
[ permitted links ]
```

Operational health, coverage, incidents, links — GET /health, /coverage, /incidents; no fabricated uptime; permission-filtered.


### WF-D04 — `/admin/users`

Trace: PS-D04, IA-D04.

```text
DESKTOP
[ Masked users table ]
[ selected detail ]
[ permitted suspension/revocation dialog ]

MOBILE
[ Masked rows ]
[ detail ]
[ permitted action dialog ]
```

Masked list/detail, scoped suspension and session revocation — GET /users, /users/{id}; POST suspension-requests/session-revocations; reason/audit, sensitive reveal separately authorized; reconciliation pending.


### WF-D05 — `/admin/content`

Trace: PS-D05, IA-D05.

```text
DESKTOP
[ Content list ]
[ revision editor ]
[ review/publication status ]

MOBILE
[ Content list ]
[ selected revision ]
[ review/status ]
```

Current public content, draft revision, review/publish status — GET /content; POST /content/revisions; no legal approval bypass or advisory copy.


### WF-D06 — `/admin/configuration`

Trace: PS-D06, IA-D06.

```text
DESKTOP
[ Allowlisted settings ]
[ current version ]
[ proposed diff ]
[ reason ]
[ confirm ]

MOBILE
[ Settings ]
[ version ]
[ diff ]
[ reason ]
[ confirm ]
```

Allowlisted settings, current version, proposed diff, reason — GET /configuration; POST /configuration/revisions; version precondition, atomic authority invalidation, no arbitrary overrides.


### WF-D07 — `/admin/data`

Trace: PS-D07, IA-D07.

```text
DESKTOP
[ Coverage/freshness ]
[ ingestion/evaluation tables ]
[ correction scope ]
[ replay dialog ]

MOBILE
[ Coverage ]
[ diagnostic summaries ]
[ labeled tables ]
[ replay dialog ]
```

Ingestion, evaluation coverage, freshness, validation, correction scope — GET /ingestion-attempts, /evaluations, /coverage; POST /corrections/{id}/replay-requests; bounded intent, no force match.


### WF-D08 — `/admin/quota`

Trace: PS-D08, IA-D08.

```text
DESKTOP
[ Verified windows ]
[ reservations/remaining/uncertainty ]
[ budget status ]

MOBILE
[ Window cards ]
[ reservations ]
[ uncertainty ]
[ budget ]
```

Verified windows, remaining observations, reservations, uncertainty, budget status — GET /quota; unknown caps not zero/unlimited; no override or inferred reset.


### WF-D09 — `/admin/jobs`

Trace: PS-D09, IA-D09.

```text
DESKTOP
[ Job table ]
[ selected sanitized attempt/generation ]
[ operation status ]

MOBILE
[ Job rows ]
[ attempt detail ]
[ operation status ]
```

Sanitized job states, attempts, generation, operation status — GET /jobs, /operations/{id}; recovery only approved bounded workflows, no arbitrary retry endpoint assumed.


### WF-D10 — `/admin/mail-attempts`

Trace: PS-D10, IA-D10.

```text
DESKTOP
[ Restricted delivery table ]
[ selected safe diagnostics ]

MOBILE
[ Delivery rows ]
[ safe diagnostics ]
```

Restricted delivery state, attempts, safe diagnostics — GET /mail-attempts; no recipient plaintext/token/body; SMTP accepted not delivered.


### WF-D11 — `/admin/incidents`

Trace: PS-D11, IA-D11.

```text
DESKTOP
[ Incident list ]
[ scope/status/holds ]
[ containment/restoration dialog ]

MOBILE
[ Incident rows ]
[ scope/status/holds ]
[ authorized dialog ]
```

Scope, status, holds, containment/restoration requests — GET/POST /incidents; POST /incidents/{id}/containment-requests or restoration-requests; hold before acknowledgement when required; restoration not automatic.


### WF-D12 — `/admin/audit`

Trace: PS-D12, IA-D12.

```text
DESKTOP
[ Restricted audit table ]
[ selected immutable record ]

MOBILE
[ Audit rows ]
[ labeled scroll ]
[ immutable detail ]
```

Restricted actor/action/target/reason/version/outcome/time — GET /audit; no raw PII/secrets, no editing audit records.


### WF-D13 — `/admin/permissions`

Trace: PS-D13, IA-D13.

```text
DESKTOP
[ Permission list ]
[ scoped change diff ]
[ recent auth/MFA ]
[ independent review / confirmation / actual outcome ]

MOBILE
[ Permission rows ]
[ change diff ]
[ reauth/MFA ]
[ independent review / confirmation / actual outcome ]
```

Authorized administrator permissions, scoped changes, recent auth/MFA — SECURITY policy; exact API action mapping pending; no self-escalation or unreviewed emergency access.


## 4. Core interaction sequences

Radar → apply filters → authorized neutral feed → detail → instrument or methodology → return to safe filter context. On mobile, open filter sheet, edit draft, apply or cancel; applied chips remain visible. Invalid filters never broaden results. Cursor invalidation restarts with explanation. Session descending, qualified symbol ordinal ascending, event type and stable ID ascending. No magnitude sorting.

Event detail evidence is free. Show identity/status before measurements. Volume example (synthetic): V=2,100,000, S=20,000,000, count=20, mean=1,000,000, ratio=2.10; exact comparison 20V > 2S. Units must be verified in production. Prior window excludes current session; 21 compatible completed eligible bars required. Zero baseline unavailable. High/low show current close, prior extrema and all tied sessions chronologically. Exact operands, rule version, revisions, units, finality and adjustment basis remain accessible. No score or future direction. Corrections disclose newer revision; never mix versions. Suspended/withheld layouts remove suspect/restricted evidence, not merely blur it.

Instrument chart: range controls → authorized compatible series → chart and exact table → neutral event marker → authorized detail. Show gaps and distinguish market closure; no synthetic fill, indicator calculation or buy/sell arrows. Unknown quote time remains unknown. Optional provider indicators absent when disabled; enabled missing data is unavailable. Basic Pulse counts only supported subset; missing/incomparable is separate from unchanged. Optional breadth/movers isolated.

Watchlist create/add/remove/rename/delete: explicit user intent → pending → committed result or safe error. Confirm destructive actions with named resource. No optimistic success, holdings or trading controls. Account registration → durable account and verification intent → pending verification → explicit confirmation POST → committed verification and one logical welcome intent; research requires a valid current authorized session, no automatic session. No token consumption on GET. SMTP acceptance not delivery. Admin login → MFA → authorized shell; action → reason/diff/precondition → confirmation → committed result or accepted operation status. No arbitrary SQL, secret reveal, force match or bypass.

### 4.1 Contextual interaction wireframes (not new routes)

```text
MOBILE MENU                 GLOBAL SEARCH
[ Navbar / close ]          [ Navbar / close ]
[ Authorized destinations ] [ Focused search input ]
[ Account / help ]           [ Authorized results / empty / error ]
[ Return focus ]             [ Select → instrument / return focus ]

RADAR FILTER SHEET           WATCHLIST SELECTOR
[ Title / close ]            [ Instrument / own lists ]
[ Date / symbol / type ]     [ Current confirmed membership ]
[ Applied count / reset ]    [ Select / apply / cancel ]
[ Cancel | Apply ]           [ Pending → committed or error ]
```

Desktop filters inline; mobile sheet temporary, keyboard and safe-area aware. Guest, unverified and suspended search entry shows access guidance only; no actual lookup or protected results. Safe return restores authorized filters, scroll and focus; cursor invalidation restarts with explanation. Watchlist deletion names list; member removal and sensitive actions use appropriate confirmation. No optimistic success.

### 4.2 Expanded chart states

```text
DESKTOP EXPANDED
[ Instrument / daily series / actual range / Exit ]
[ Source / basis / freshness / gap notice ]
[ Range controls | wide chart / crosshair / neutral markers ]
[ Exact accessible table / authorized event links ]
MOBILE PORTRAIT
[ Instrument / Exit ]
[ Range / source / basis / freshness ]
[ Chart / gap notice / neutral markers ]
[ Exact table / event links ]
MOBILE LANDSCAPE
[ Instrument / range / Exit ]
[ Chart across available width ]
[ Source / gap notice / reachable exact table ]
```

Embedded → expand → authorized workspace → exit/Escape → revalidate → restore range, scroll and focus. No forced rotation or new route. Loading skeleton; unavailable chart replaces chart region only; rights loss removes affected data immediately and prevents stale restoration. Actual range disclosed; three months candidate only if available. No hidden indicators or gap fill. Exact strings remain authoritative; chart coordinates display-only.

### 4.3 Editorial evidence and motion

Volume graphic: synthetic example V=2,100,000; prior mean=1,000,000; threshold=2,000,000; common zero-based scale. Price graphics: labeled price axis, current close and prior high/low, all tied sessions in exact evidence. Annotated chart and comparison share authorized revision; unavailable chart does not remove otherwise authorized exact evidence. Progressive disclosure never gates essential evidence. No projection or score.

Use DS motion tokens: headline 300–500ms desktop / 300–400ms mobile; sheet 220–280ms; chart expansion 250–350ms desktop / 250–300ms mobile; row stagger 40–60ms, first visible group only. Reduced motion removes decoration. Critical notices and rights/hold changes immediate; no crossfade of restricted values, artificial urgency or animated price counting. Stable security confirmations.

## 5. State overlays and replacement layouts

| State | Placement / replacement |
|---|---|
| Loading | Skeleton in affected region; no invented values |
| Complete empty | Contextual empty message only when relevant evaluation complete |
| Partial empty | Coverage and explicit incomplete message before empty results |
| Unavailable / pending / failed | Distinct text and safe next action, never nonmatch |
| Stale | Actual known observation time near affected data |
| Corrected | Notice above current authorized evidence |
| Retracted | Notice and permitted history; absent active feeds |
| Suspended | Replace suspect evidence with notice |
| Withheld | Generic non-disclosing response |
| Expired session | Clear protected state; safe login return |
| Mutation conflict | Distinguish 409 conflict, 412 stale supplied version and 428 missing required version; see §10; no silent retry |
| Accepted work | Operation status, not completion |

Coverage valid/expected from frozen manifest, zero expected N/A; enabled missing/pending/failed remain denominator. Freshness, coverage, lifecycle and publication independent. Current rights/holds override cached history. Critical notices persistent and not color-only. No future-feature clutter or paid gate.

## 6. Acceptance fixtures (not executed)


- WF-T01: 39 unique WF IDs map to PS/IA.

- WF-T02: Desktop and mobile for each entry.

- WF-T03: Four labeled research destinations.

- WF-T04: No duplicate dashboard.

- WF-T05: Public CTA reflects release authority.

- WF-T06: Reviewed legal content only.

- WF-T07: 320px reflow without page overflow.

- WF-T08: Keyboard and focus order.

- WF-T09: Dialog escape and focus return.

- WF-T10: Theme preserves filters.

- WF-T11: Unverified direct route blocked.

- WF-T12: Admin MFA and separate guard.

- WF-T13: GET verification does not consume token.

- WF-T14: Generic recovery response.

- WF-T15: Coverage before feed.

- WF-T16: Partial empty distinct.

- WF-T17: Zero expected N/A.

- WF-T18: Neutral ordinal event order.

- WF-T19: Exact threshold evidence.

- WF-T20: All tied extrema shown.

- WF-T21: Suspended evidence removed.

- WF-T22: Historical rights checked.

- WF-T23: Unknown quote time explicit.

- WF-T24: Chart gap and accessible table.

- WF-T25: Disabled B1 absent.

- WF-T26: Missing quote not unchanged.

- WF-T27: Watchlist ownership and committed result.

- WF-T28: Mutation precondition conflict.

- WF-T29: Admin masked PII and audit.

- WF-T30: Accepted replay not completed.

- WF-T31: No hidden indicators or scores.

- WF-T32: No future feature clutter.

- WF-T33: Current authority overrides cache.

- WF-T34: M00/M01 and release gates preserved.


- WF-T35: Homepage default or safe return; no forced Radar.

- WF-T36: Synthetic guest preview isolated from actual observations.

- WF-T37: Guest search no protected match leakage.

- WF-T38: Only main navbar sticky; no customer sidebar or bottom navigation.

- WF-T39: Menu/search mutually exclusive and restore focus.

- WF-T40: Desktop inline filters and table; mobile sheet/cards.

- WF-T41: Event opens dedicated page.

- WF-T42: Expanded chart exit restores only authorized context.

- WF-T43: Portrait/landscape without forced rotation.

- WF-T44: Chart failure isolated; exact authorized evidence remains.

- WF-T45: Comparison graphic uses correct scale and same revision.

- WF-T46: Progressive evidence free and keyboard accessible.

- WF-T47: Pulse coverage denominators separate and precede counts.

- WF-T48: Watchlist directory and selected contextual tab.

- WF-T49: Bookmark pending then committed result.

- WF-T50: Account route tabs and mobile stacked controls.

- WF-T51: Split auth with mobile form priority.

- WF-T52: Reduced motion and immediate restriction removal.

- WF-T53: Font fallback and zoom preserve evidence.

- WF-T54: No new routes or provider calls from contextual workspaces.

## 7. Reconciliation and approval

Preserve all PS-RC01–10, IA-RC01–07 and DS-RC01–08 obligations. Canonical route, accepted J0–J2 policy and API precondition mappings now propagated; exact additional action schemas, grants and restricted privacy identity proof remain open. Brand v0.4.0 approved concept controls; production assets, fonts and browser evidence remain open. PS-RC07 revision awaits owner review, not formal audit closure. Runtime, rights, legal, capacity, retention, recovery, accessibility and performance evidence remain outstanding.

Layout details remain schematic proposals. All original fixtures remain NOT_RUN. No code, provider calls, production assets or tests. M00/M01 open; both acceptance and explicit implementation authorization required; external release independently gated.

## 8. Controlling customer layout states (proposed refinements)

The 39 original page pairs remain the baseline; these annotations apply to both desktop and mobile, not new pages or routes. Desktop places status adjacent to the affected controls; mobile stacks status before controls. Use existing DS components only. Accepted policies control; exact additional interfaces remain unresolved. The following page mapping is adapted from the accepted PS v0.3.0 §12; PS/API/SECURITY govern actions, not these sketches.

| Pages | Controlling state and action mapping | Existing components |
|---|---|---|
| WF-P01 | Guest/unverified/suspended public shell, labeled isolated synthetic previews only; verified active authorized stored context separately labeled; actual release CTA only if permitted. | DS-C01/22/28 |
| WF-P02–04 | Approved public methodology/version/glossary only; no restricted evidence; glossary filtering is not global instrument search. | DS-C04/08/19 |
| WF-P05–08 | Approved public status/legal content; safe privacy guidance even without general session; no invented legal or retention text. | DS-C09/15/19 |
| WF-A01 | POST /login; rotate session, generic failure, unverified restricted verification, suspended denied general login. Verified active homepage or normalized safe currently authorized internal return. | DS-C03/17/27 |
| WF-A02 | POST /register; atomic unverified account plus durable verification intent, duplicate safe; no delivery guarantee or research access. | DS-C03/15/17/27 |
| WF-A03 | POST /email/verification/resend; generic throttled acceptance, pending verification distinct from mail delivery; no enumeration. | DS-C03/15/17 |
| WF-A04 | Existing GET /verify-email/confirm non-consuming; explicit POST /email/verification/confirm single-use atomic verification plus one logical welcome intent; no automatic session; homepage or safe authorized return only with current authority. | DS-C02/03/15/17 |
| WF-A05–06 | POST /forgot-password and POST /reset-password; generic recovery, atomic single-use reset and affected-session revocation; no automatic login; inherited expiry candidates unchanged. | DS-C03/15/17/27 |
| WF-R01–03 | Existing events and revision reads; current authorized exact evidence, neutral order, separate coverage/lifecycle/publication; 409 invalid snapshot restarts, no suspect values during suspension. | DS-C05/07/08/09/10/16/25 |
| WF-R04–05 | Existing instrument reads; navbar-only global search, canonical detail route; Explorer discovery not second global search. Chart gaps and exact table, current revision and rights; bookmark uses gated own membership selector. | DS-C04/06/12/22/24/26 |
| WF-R06 | Existing Pulse reads, conditional B1 only; separate quote and evaluation coverage, missing not unchanged, no fallback formulas. | DS-C09/10/11/13 |
| WF-R07–08 | Existing GET/POST /watchlists, PATCH/DELETE list and PUT/DELETE members; block all mutations until verified approved protective limits; transactional ownership, uniqueness, capacity and membership checks; no optimistic success. Contextual membership selection does not add a global search. | DS-C02/03/06/14/16/23/26 |
| WF-R09 | GET/PATCH /account minimal own profile, allowlisted non-sensitive fields; POST /logout. No direct email/password replacement via profile PATCH. Link security and privacy only as authorized. | DS-C03/17/20/23 |
| WF-R10 | Proposed password change, email request/confirm/cancel and own-session list/revoke (URLs unresolved); see below. | DS-C03/09/14/15/17/23 |
| WF-R11 | Existing POST /account/privacy-requests and GET /account/privacy-requests/{id}; identity-verified own durable status; suspended restricted channel proposed, no route selected. | DS-C03/09/14/15/23 |
| WF-R12 | POST /feedback only verified active; one logical committed submission; optional authorized reference, no raw text telemetry. | DS-C03/13/15 |

Account security state details: password change requires recent auth, current credential and atomic affected-session revocation, recheck credential generation. Email replacement retains old verified address until single-use new-address confirmation and atomic uniqueness/replacement, affected-session revocation and safe old-address notice intent. One pending change proposed; cancel/new request fences old token; GET non-consuming; expiry unresolved. Show masked pending destination only to authorized owner. Own-session list uses opaque references, current-device marker and minimal activity metadata; revoke other devices or current session, no token/raw IP disclosure; repeated revocation safe, bulk semantics and exact metadata unresolved. On current-session revocation clear protected context and require authentication. Do not enable proposed actions until exact contracts and evidence accepted.

Privacy state details: submitted/pending/completed/failed reflect durable authoritative records, not delivery or queue success. 202 only durable acceptance with authorized status reference. Identity proof, restricted suspended entry and recovery procedure unresolved; fail closed, public guidance remains. Reviewed fulfillment, lawful retention and backup/current deletion authority required; no deletion claim on enqueue, no unrestricted export. Exact periods deferred to legal review, not indefinite storage authorization.


### 8.1 Layout annotations for existing regions

| Existing layouts | Desktop region | Mobile region |
|---|---|---|
| WF-P01–08 | Public status and labeled synthetic preview separated from any authorized actual context; privacy guidance | Same order, stacked; no protected search payload |
| WF-A01–04 | Form/status then explicit confirmation and safe destination guidance | Form first; status before action; no automatic login |
| WF-A05–06 | Generic recovery and reset result | Stacked form, safe error, reauthentication |
| WF-R01–06 | Access notice replaces protected table/chart on loss; authorized exact evidence otherwise | Same replacement before cards/chart; no stale restoration |
| WF-R07–08 | Capacity/ownership notice above directory and selector; pending then committed result | Notice before create/add/remove controls; disabled mutation until approved |
| WF-R09–10 | Profile separate from password, email and own-session regions; recent auth dialog | Stacked security controls; current device marker; masked pending email; revoke confirmation |
| WF-R11 | Identity proof before request/status; restricted suspended entry not a general account shell | Public guidance or restricted proof, then authorized durable status; no general tabs for suspended actor |
| WF-R12 | Verified-active form only; safe denial otherwise | Same eligibility before form; no raw text telemetry |

## 9. Controlling administrator layout states (proposed refinements)

Both desktop sidebar and mobile temporary drawer are permission-filtered; no protected preloaded props. Use DS-C18 with DS-C02/03/06/09/13/14/15. Existing page mappings below are adapted from PS §13; no new routes or grants.

| Page | Existing action or unresolved proposal | Required page state |
|---|---|---|
| WF-D01 | Existing admin authentication flow | Generic failure; no customer cookie or public registration |
| WF-D02 | Existing MFA challenge; recovery proposal unresolved | No protected props before MFA; independent recovery review, no bypass |
| WF-D03 | GET /health, /coverage, /incidents | Separate operational/incident read grants, sanitized partial availability |
| WF-D04 | GET /users, /users/{id}; POST /users/{id}/suspension-requests, /users/{id}/session-revocations; reveal proposal unresolved | Masked default, separate reveal, reason/recent auth; suspension fences sessions; reversal independent |
| WF-D05 | GET /content; POST /content/revisions | Separate read/revision grants, reviewed rights, expected version; high-risk publication approval |
| WF-D06 | GET /configuration; POST /configuration/revisions | Allowlisted diff, reason, expected version, high-risk approval; no quota/rights bypass |
| WF-D07 | GET /ingestion-attempts, /evaluations, /coverage; POST /corrections/{id}/replay-requests | Bounded generation-fenced correction, no force match; high-risk/reopening independent |
| WF-D08 | GET /quota | Separate operational grant, uncertainty visible, no arbitrary override |
| WF-D09 | GET /jobs, /operations/{id} | Scoped status read, accepted distinct from complete; no arbitrary retry |
| WF-D10 | GET /mail-attempts | Separate diagnostic grant; redacted, SMTP accepted not delivered |
| WF-D11 | GET/POST /incidents; POST /incidents/{id}/containment-requests, /incidents/{id}/restoration-requests | Separate grants; immediate protective hold and fencing, restoration independently reviewed |
| WF-D12 | GET /audit | Separate audit read, bounded redacted immutable history |
| WF-D13 | Proposed permission/MFA recovery and approve/reject actions; routes unresolved | Separate request/approval grants; no self-escalation, no single-operator exception |

Use DS-C18 with DS-C02/03/06/09/13/14/15. Sensitive reveal separately authorized by field and purpose, recent auth, reason, minimal projection, restricted audit; never secrets or hidden preloaded plaintext. High-risk reveal independently approved. Clear disclosure on scope loss immediately. Proposed high-risk minimum: privilege escalation, MFA recovery, hold release/restoration, suspension reversal, rights/quota/rule activation and protected publication changes. Ambiguous classification blocks. Reviewer distinct from requester and beneficiary where applicable, current grant/MFA/recent auth/reason; bind approval to immutable intent, target, version/generation and evidence. Material change invalidates approval; recheck requester/reviewer authority at execution and commit. UI distinguishes requested, reviewed, approved, rejected, pending execution and confirmed outcome; approval not execution. No reviewer means blocked. Immediate authorized protective containment with mandatory audit and generation fencing does not wait for reopening approval. Mandatory audit failure blocks affected action; remain contained. Independent current recovery authority required before reopening, including rights, deletions, permissions, quota, configuration, revisions and holds.


| Existing layouts | Desktop annotation | Mobile annotation |
|---|---|---|
| WF-D01–03 | Separate login/MFA then scoped overview | No admin drawer or protected props before MFA |
| WF-D04 | Masked table; separate reveal dialog and action reason; clear field on scope loss | Masked rows; same separate reveal, no hidden plaintext |
| WF-D05–08 | Versioned diff, scope and evidence before confirmation; uncertainty explicit | Stacked diff/evidence before action; no override |
| WF-D09–10 | Scoped operation status and redacted diagnostics | Stacked status; accepted not completed/delivered |
| WF-D11 | Separate immediate containment and restoration review panels | Hold status first; distinct restoration request; no automatic reopening |
| WF-D12 | Restricted immutable audit detail | Redacted rows and accessible detail |
| WF-D13 | Request, independent review, approved intent, execution and confirmed outcome distinct | Same ordered states; unavailable reviewer blocks action |

## 10. Shared response, evidence and measurement states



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


Desktop inline notices and mobile stacked notices precede affected actions. Dialog focus returns only to an authorized target; otherwise safe heading or public destination. No animation delays revocation. These are annotations to existing layouts, not new layout IDs. Existing candidate dimensions and tokens remain unchanged.

## 11. Owner policy traceability and proposed fixtures



| ID | Exact owner policy | Page propagation |
|---|---|---|
| J0-P01 | Canonical instrument web route `/instruments/{instrument_id}` | WF-R04–05; §8 |
| J0-P02 | Require email verification before research | WF-A01–04, R01–08; §8 |
| J0-P03 | Guest access limited to public information and synthetic previews | WF-P01–08; §8 |
| J0-P04 | Guest feedback: registered users only | WF-R12; §8 |
| J0-P05 | Defer numeric watchlist limits until capacity evidence | WF-R07–08; §8 |
| J0-P06 | Defer exact privacy and retention periods to legal review | WF-P07/R11; §8 |
| J0-P07 | Feedback eligible only for verified accounts | WF-R12; §8 |
| J0-P08 | Post-login and post-verification homepage or safe authorized return | WF-A01/A04; §8 |
| J0-P09 | One logical welcome email after verification | WF-A04; §8 |
| J0-P10 | Recent authentication; verify new email before replacing old address | WF-R09–10; §8 |
| J0-P11 | View and revoke own sessions; support logout from other devices | WF-R10; §8 |
| J0-P12 | Suspended accounts blocked from research; safe restricted privacy request channel retained | WF-P07/R11; §8 |
| J0-P13 | Granular administrator permissions, deny by default | WF-D01–13; §9 |
| J0-P14 | Masked by default; separately authorized, justified and audited sensitive reveal | WF-D04/D12; §9 |
| J0-P15 | Independent approval for high-risk privileged changes; no self-escalation | WF-D02/D04–07/D11/D13; §9 |
| J0-P16 | Activation 168 hours from account creation; measure verification separately | §10 |
| J0-P17 | Durable privacy request, status tracking and reviewed fulfillment | WF-R11; §8 |
| J0-P18 | Require verified protective watchlist limits before activation | WF-R07–08; §8 |

All original WF-T01–54 remain NOT_RUN. Proposed additions (NOT_RUN), each exercised on desktop and mobile where applicable:

| ID | Scenario | Expected |
|---|---|---|
| WF-T55 | Guest/unverified/suspended direct or prefetched research | No protected data; public synthetic only |
| WF-T56 | Navbar selection and Explorer | Canonical route; no second global search or alias |
| WF-T57 | Registration race and mail outage | Atomic account/intent; no delivery claim |
| WF-T58 | Confirmation replay and unsafe return | GET non-consuming; POST once; safe homepage fallback; no automatic session |
| WF-T59 | Password change race | Recent auth and generation check; affected sessions revoked |
| WF-T60 | Email cancel/replacement race | Old address retained until verified atomic replacement; stale token denied |
| WF-T61 | Own-session list/revoke | Opaque own references; no raw IP/token; current session cleared |
| WF-T62 | Suspended privacy entry | Restricted identity proof only; no general login |
| WF-T63 | Privacy status and recovery | Durable status; no false deletion or resurrection |
| WF-T64 | Watchlist unknown limits/concurrent overflow | Block mutation; transactional ownership and capacity |
| WF-T65 | Feedback unverified or suspended | Denied; no committed success event |
| WF-T66 | Admin scoped read and reveal | Masked default; separate grant/reason/recent auth/audit; clear on revocation |
| WF-T67 | Independent approval stale or self-issued | Blocked; current reviewer and intent binding |
| WF-T68 | Protective containment and restore | Immediate authorized audited hold; no automatic reopening |
| WF-T69 | 409/412/428 and ambiguous commit | Distinct safe recovery; no blind retry or disclosure |
| WF-T70 | Revocation during chart or dialog motion | Immediate clear; safe focus; no stale context |
| WF-T71 | Verification and activation cohorts | Separate first verification; no clock reset; mature denominators |
| WF-T72 | Responsive critical states | Keyboard, screen reader, zoom, reflow and reduced motion; no hidden warnings |


## 12. Reconciliation and validation boundary

R01 canonical route aligned; R02 account and verification states propagated; R03 granular admin and approval states propagated; R04 action/precondition states propagated but exact interfaces pending; R05 traceability and metrics retained; R06 guest/feedback policy propagated, capacity and retention evidence open. R10 production brand assets and R13 browser/accessibility/performance evidence open. IA-RC01–07, DS-RC01–08 and PS-RC01–10 remain tracked; no formal audit closure. ADR-001–010 and A01–04 unchanged. No J3 closure or J4 authorization. M00/M01 open; production implementation blocked; external release independently gated.

Validation: exact page/route pairs, original fixture lines, per-page desktop/mobile layout presence, explicit component reference ranges, policy text, dependency metadata and file integrity checked. Targeted layout edits are intentional; no exhaustive semantic or rendered-layout verification. Nine available approval hashes matched; remaining source approval hashes unavailable in current context. No tests executed. Await explicit owner approval.
