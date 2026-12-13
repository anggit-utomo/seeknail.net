---
project: Seeknail
document: J0_OWNER_POLICY_DECISIONS
version: 0.1.0
status: draft
last_updated: '2026-12-13'
dependencies:
  M00_FINAL_DOCUMENTATION_AUDIT: 0.1.0
  PRD: 0.2.0
  FUNCTIONAL_REQUIREMENTS: 0.2.0
  FEATURE_MATRIX: 0.2.0
  USER_JOURNEYS: 0.2.0
  SUCCESS_METRICS: 0.2.0
  API_DESIGN: 0.2.0
  SECURITY: 0.2.0
  INFORMATION_ARCHITECTURE: 0.2.0
  DESIGN_SYSTEM: 0.2.0
  PAGE_SPECIFICATIONS: 0.2.0
  WIREFRAMES: 0.2.0
  COMPLIANCE_POLICY: 0.1.0
  DATA_LICENSING: 0.1.0
  LEGAL_REVIEW_CHECKLIST: 0.1.0
  PUBLIC_BETA_STRATEGY: 0.2.0
  AGENTS: 0.1.0
  DECISION_LOG: 0.1.0
  ADR-001_RECONCILIATION_AUDIT: 0.1.0
  ADR-001: 1.0.0
  ADR-002: 0.1.0
  ADR-003: 0.1.0
  ADR-004: 0.1.0
  ADR-005: 0.1.0
  ADR-006: 0.1.0
  ADR-007: 0.1.0
  ADR-008: 0.1.0
  ADR-009: 0.1.0
  ADR-010: 0.1.0
---
# J0 — Owner Policy Decisions and Reconciliation Planning

## 1. Authority and scope
The owner explicitly confirmed six initial and twelve additional policy directions in the conversation on 2026-12-13. The decisions below record that confirmation; this artifact itself awaits review. Formal acceptance of M00_FINAL_DOCUMENTATION_AUDIT v0.1.0 and the proposed Stage J sequence is still outstanding. No existing specification is amended by this record. It is a reconciliation input, not an executable API contract or release approval. J0-P01–18 are new traceability labels assigned for this record only; existing requirement identifiers remain unchanged.

## 2. Confirmed owner decisions
All rows are owner-confirmed policy; the implications column is a proposed documentation interpretation to review, not additional owner approval. Source references identify the exact dependency versions in the header and physical file index below.

| ID | Confirmed policy | Source evidence / reconciliation | Proposed contract implications and affected artifacts |
|---|---|---|---|
| J0-P01 | Canonical instrument web route `/instruments/{instrument_id}` | API_DESIGN §15 older `/explore/{instrument_id}`; IA-RC03, PS-RC01; R01 | Amend web mapping only; REST instrument paths unchanged; navbar-only global search; API, IA, DS, PS, WF |
| J0-P02 | Require email verification before research | SECURITY §4; API §11; IA § access policy; PRD/FR-016; R02 | Unverified users cannot access protected research or watchlists through any transport; PRD, FR, journeys, API, security, UI |
| J0-P03 | Guest access limited to public information and synthetic previews | IA-RC06; CP-RC04; R06 | No actual market search, event evidence or chart data for guests; clearly label synthetic examples; PRD, FR, features, journeys, IA/DS/PS/WF, beta strategy |
| J0-P04 | Guest feedback: registered users only | FR-018; PUBLIC_BETA_STRATEGY §7; R06 | P07 further narrows eligibility; no anonymous submission; PRD, FR, feature matrix, API, UI |
| J0-P05 | Defer numeric watchlist limits until capacity evidence | FR-014; API §13; R06 | No unlimited entitlement; P18 gates activation; PRD, FR, API, beta strategy, capacity specifications |
| J0-P06 | Defer exact privacy and retention periods to legal review | FR-017; SECURITY §12; LEGAL_REVIEW_CHECKLIST; R06/R11 | No indefinite storage permission; purpose-specific retention/deletion, rights and processor review before applicable processing; privacy and recovery specs |
| J0-P07 | Feedback eligible only for verified accounts | FR-018; CP-RC04; R06 | Server-side verification and current account checks; optional contact consent distinct; raw text excluded from analytics; PRD, FR, API, UI, beta strategy |
| J0-P08 | Post-login and post-verification homepage or safe authorized return | FR-016; ADR-008; API §11; R02/R05 | Validate destination and current permission; fallback homepage, no open redirect or forced Radar; journeys, API, IA/PS/WF |
| J0-P09 | One logical welcome email after verification | API §11; SECURITY §4; R02 | Atomic durable verification and welcome intent, deduplication; no exactly-once SMTP claim; FR, API, jobs, journeys |
| J0-P10 | Recent authentication; verify new email before replacing old address | SECURITY §§4–5; PS-R09; R04 | Preserve uniqueness, old-address notice where safe, revoke affected sessions; exact action contract pending; FR, API, security, PS/WF |
| J0-P11 | View and revoke own sessions; support logout from other devices | SECURITY §5; PS-R10; PS-RC03; R04 | Own-session scope, current durable revocation, no stale protected props; exact session representation and bulk action mapping pending; FR, API, security, PS/WF |
| J0-P12 | Suspended accounts blocked from research; safe restricted privacy request channel retained | SECURITY §§4–6; FR-017; R02/R03 | Do not restore general login or research access; identity-verified restricted channel design pending; FR, API, security, privacy UI |
| J0-P13 | Granular administrator permissions, deny by default | SECURITY §6; API §12; PRD/FR-026/027; R03 | Separate read, mutation, reveal and approval; existing role bundles remain candidates; PRD, FR, API, security, admin UI |
| J0-P14 | Masked by default; separately authorized, justified and audited sensitive reveal | SECURITY §6; API §12; PS-RC04; R03/R04 | Recent authentication, purpose and restricted audit; no generic reveal or secret access; FR, API, security, admin UI |
| J0-P15 | Independent approval for high-risk privileged changes; no self-escalation | SECURITY §6; API §12; ADR-007; R03 | High-risk action classification and approval workflow must be mapped; no implied single-operator exception; PRD, FR, API, security, admin UI |
| J0-P16 | Activation 168 hours from account creation; measure verification separately | SUCCESS_METRICS §4 ACT-001 and registration_completed; R02/R05 | Preserve mature registration cohort and qualifying valid event detail; separate verification measure subject instrumentation approval; FR, journeys, metrics |
| J0-P17 | Durable privacy request, status tracking and reviewed fulfillment | API §11; FR-017; PS-R11; R02/R04 | Submitted/pending/completed/failed; no deletion claim on enqueue; identity and lawful retention review; FR, API, security, privacy UI |
| J0-P18 | Require verified protective watchlist limits before activation | FR-014; API §13; R06 | Transactional capacity enforcement; block mutations until limits verified and approved; no numeric limit selected; FR, API, database, testing, beta strategy |

## 3. Proposed access and lifecycle contracts
| Surface | Guest | Unverified | Verified active | Suspended |
|---|---|---|---|---|
| Public information and synthetic previews | Allow | Allow | Allow | Public only |
| Actual search, Radar, Explorer, Pulse, event evidence, watchlists | Deny | Deny | Conditional on current authority | Deny |
| Feedback | Deny | Deny | Conditional | Deny |
| Own account security | Not applicable | Restricted own controls | Authorized own controls | No general account access assumed |
| Privacy request | Public information/contact guidance | Identity-verified own request | Identity-verified own request | Safe restricted channel, design pending |

Verified status is necessary, not sufficient. Audience rights, release scope, current session, account status, data availability and holds apply on every protected read, mutation and output, including Inertia partial reload, browser history, REST and queued work. Public methodology, glossary, status and legal content remain public subject to approved publication rights. Synthetic previews must not misrepresent live observations. No new routes are authorized here.

Registration creates an unverified account and durable verification intent atomically. Existing API §11 GET confirmation does not consume a token; POST consumes a valid single-use token. Verification and logical welcome intent are durable and deduplicated; mail delivery failure is not rollback of committed account state. Recovery/reset/resend remain generic and throttled; no enumeration. Existing security token, password, cookie and MFA candidate settings remain candidates, not newly approved numbers. Email change retains the old address until successful new-address verification and transactional uniqueness check; affected session revocation and safe notification follow SECURITY. Exact pending-change expiry, cancellation and concurrent-change handling remain J3 contracts. Safe return is authorized at the time of navigation, not merely when captured.

## 4. Administrator and interface reconciliation
Separate admin guard, session and MFA remain mandatory. Map existing SECURITY §6 permission bundles to explicit action-level read/mutation/reveal/approval grants, including masked lookup, suspension, session revocation, content/configuration revisions, incident containment/restoration, correction replay, audit and mail diagnostics. No generic CRUD, direct canonical price edit, forced match, arbitrary SQL/PHP, secret reveal or rights/quota override. High-risk changes (including permission escalation and restoration/hold release) require independent approval; exact classification, reviewer eligibility, evidence and emergency containment distinction require J3 review. Immediate protective containment must not be delayed by an approval workflow intended for reopening or escalation. If independent approval is unavailable, high-risk changes remain blocked; no single-operator exception is approved. Mandatory audit failure blocks affected privileged mutation. Current permissions and generation must be checked at execution, not just intent creation.

Retain existing API §13 distinctions: 409 snapshot conflict or incompatible idempotency reuse; 412 stale supplied precondition; 428 missing required precondition; 422 validation; 202 durable acceptance not completion. Map these to individual actions in J3, not invent endpoints here. Existing same-origin cookie/CSRF, decimal strings, pagination, idempotency, optimistic concurrency, persistent-worker isolation and current authority invariants remain controlling. No route alias or redirect from the old instrument path is approved by P01; compatibility treatment requires explicit review if needed.

## 5. Measurement and privacy boundaries
ACT-001 remains first successful valid event-detail exploration within 168 hours of account creation divided by eligible registration cohort members with full observation. Do not restart the clock on verification or remove unverified eligible registrations merely to improve conversion. registration_completed remains successful account creation, not mail delivery or verification. Preserve ACT-002, NS-001 WMR (valid event detail or validated chart, Monday–Sunday WIB), mature D7/D30 and other existing metrics. Propose separate verification conversion/time measurement during SUCCESS_METRICS revision; event name, denominator, observation window, eligibility and privacy approval remain to be specified. No raw email, token, feedback or private watchlist content in telemetry.

Privacy requests require verified identity, purpose-limited records, authorized fulfillment and truthful status. Deletion must reconcile backups and independent current authority; no resurrection on restore. Exact retention, processor, region, lawful basis and response timelines remain legal/privacy review items. Deferral is not a waiver. No production data collection or retention without applicable rights and approved policy. Watchlist capacity must be verified before mutation activation, including concurrent checks, per-user and per-list limits and safe rejection; no arbitrary numeric entitlement. Existing provider quota and cost boundaries remain independent.

## 6. Reconciliation register and sequence
| Audit finding | J0 disposition / next work |
|---|---|
| R01 | Policy P01 confirmed; API and UI mapping amendment still open |
| R02 | P02/P08–12/P16/P17 confirmed; PRD/FR, journey and action contracts open |
| R03 | P12–15 confirmed; action permission and approval matrix open |
| R04 | P10–15/P17 guide exact account/admin mappings; preconditions open |
| R05 | P02–04/P07–09/P16 require feature, journey and metric traceability |
| R06 | P03–07/P18 and P17 establish policy and gated deferrals; propagation and evidence open |
| R07 | Separate 1.5x approved peak headroom and 60-minute approved-peak soak; unchanged obligation |
| R08 | A01–03 exact predicates, all ties, canonical ordinal ordering; unchanged obligation |
| R09 | A04 historical approvals and candidate MACD parameters; current index pending |
| R10 | Brand concept accepted; production assets, rights and accessibility open |
| R11 | Provider, licensing and legal evidence open |
| R12 | Runtime, security and independent recovery evidence open |
| R13 | Accessibility/performance evidence open |
| R14 | Historical dependency aliases and exact version mapping retained |

Proposed sequence, subject to explicit owner acceptance: J0 record and audit approval; J1 PRD then FUNCTIONAL_REQUIREMENTS (candidate v0.3.0 each); J2 FEATURE_MATRIX, USER_JOURNEYS, SUCCESS_METRICS; J3 API_DESIGN and affected SECURITY/IA/DS/PS/WF plus other actually affected specifications; J4 DATABASE_DESIGN, EVENT_ENGINE_SPEC, EVENT_CATALOG and necessary related editorial revisions; J5 DECISION_LOG, PRODUCT_ROADMAP review and version index; J6 updated M00 audit and explicit closure decision. Review PUBLIC_BETA_STRATEGY, BACKGROUND_JOBS, TESTING_STRATEGY and other cross-references for actual impact rather than automatically revising every file. One artifact at a time, preserve originals, reopen exact sources, record dependencies and request owner review. No new requirement IDs or acceptance fixture IDs are selected here.

## 7. Deferred evidence and unchanged gates
Preserve ADR-001–010; A01–04; RR-R01–07 documentation accepted; RR-C01–08 open; CV01 partial and CV02–14 open; SCV01–15 and OBS-C01–06 open; PV01–14 open; DL01–26 unverified; LR01–06 open. Preserve CP-RC01–07, IA-RC01–07, DS-RC01–08, PS-RC01–10 and WF §7 inherited obligations. R01–14 remain tracked; policy confirmation is not contract closure. B0 exact arithmetic and API-first restrictions, B1 conditional disabled, AI disabled, no advisory outputs, free essential evidence and neutral presentation unchanged. No provider or legal clearance, budget, staffing, runtime compatibility, retention periods, capacity values or implementation test evidence is established here. M00 open; M01 open; production implementation blocked until both accepted plus explicit task authorization; external release independently gated. No tests executed (NOT_RUN).

## 8. Review and source index
The owner is asked to accept this record and explicitly accept the audit and proposed revision sequence before J1. Remaining detailed action contracts and evidence are not silently approved. This is a targeted source review, not a new exhaustive semantic audit. All existing files preserved; only this new Markdown record created.

| Exact source file | Metadata version |
|---|---|
| `M00_FINAL_DOCUMENTATION_AUDIT.md` | 0.1.0 |
| `PRD_v0.2.0.md` | 0.2.0 |
| `FUNCTIONAL_REQUIREMENTS_v0.2.0.md` | 0.2.0 |
| `FEATURE_MATRIX_v0.2.0.md` | 0.2.0 |
| `USER_JOURNEYS_v0.2.0.md` | 0.2.0 |
| `SUCCESS_METRICS_v0.2.0.md` | 0.2.0 |
| `API_DESIGN_v0.2.0.md` | 0.2.0 |
| `SECURITY_v0.2.0.md` | 0.2.0 |
| `INFORMATION_ARCHITECTURE_v0.2.0.md` | 0.2.0 |
| `DESIGN_SYSTEM_v0.2.0.md` | 0.2.0 |
| `PAGE_SPECIFICATIONS_v0.2.0.md` | 0.2.0 |
| `WIREFRAMES_v0.2.0.md` | 0.2.0 |
| `COMPLIANCE_POLICY.md` | 0.1.0 |
| `DATA_LICENSING.md` | 0.1.0 |
| `LEGAL_REVIEW_CHECKLIST.md` | 0.1.0 |
| `PUBLIC_BETA_STRATEGY_v0.2.0.md` | 0.2.0 |
| `AGENTS.md` | 0.1.0 |
| `DECISION_LOG.md` | 0.1.0 |
| `ADR-001_RECONCILIATION_AUDIT_v0.1.0.md` | 0.1.0 |
| `ADR-001.md` | 1.0.0 |
| `ADR-002.md` | 0.1.0 |
| `ADR-003.md` | 0.1.0 |
| `ADR-004.md` | 0.1.0 |
| `ADR-005.md` | 0.1.0 |
| `ADR-006.md` | 0.1.0 |
| `ADR-007.md` | 0.1.0 |
| `ADR-008.md` | 0.1.0 |
| `ADR-009.md` | 0.1.0 |
| `ADR-010.md` | 0.1.0 |
