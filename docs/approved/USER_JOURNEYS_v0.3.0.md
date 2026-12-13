---
project: Seeknail
document: USER_JOURNEYS
version: 0.3.0
status: draft
last_updated: '2026-12-13'
dependencies:
  M00_FINAL_DOCUMENTATION_AUDIT: 0.1.0
  PRD: 0.3.0
  FUNCTIONAL_REQUIREMENTS: 0.3.0
  FEATURE_MATRIX: 0.3.0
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
  J0_OWNER_POLICY_DECISIONS: 0.1.0
  BRAND_GUIDELINES: 0.4.0
  NON_FUNCTIONAL_REQUIREMENTS: 0.2.0
  EVENT_LIFECYCLE: 0.1.0
  PRODUCT_VISION: 0.1.0
  PRODUCT_PRINCIPLES: 0.2.0
  PRODUCT_SCOPE: 0.2.0
  PRODUCT_GLOSSARY: 0.2.0
  BUSINESS_MODEL: 0.2.0
  PRODUCT_ROADMAP.md: 0.2.0
  ARTIFACT_REVISION_PLAN: 0.1.0
  USER_PERSONAS: 0.2.0
---

# Seeknail — User Journeys

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and boundaries

Define observable end-to-end workflows for the free beta, including alternative paths, failure recovery, internal operations and acceptance evidence. ADR-001–010, J0 and J1, and corrected FEATURE_MATRIX v0.3.0 are accepted in conversation. This J2 draft reconciles the approved PRD and FUNCTIONAL_REQUIREMENTS v0.3.0; persona hypotheses remain unchanged. This revision preserves the original journey IDs and files. This draft elaborates approved requirements rather than authorizing implementation. Personas remain hypotheses. Supported IDX equities and validated completed daily candles are the initial scope. All released beta capabilities are free within disclosed limits. No payment, investment advice, trade execution, personalized recommendations or predicted returns. B0 uses EVT-001–003 only. B1 provider indicators, breadth and movers are disabled by default and require verified contracts, rights, capacity, tests and owner approval. No independent financial indicators, hidden library fallbacks, proprietary scores or AI research in beta. Future functionality requires separate approval. External access requires verified provider feasibility, written data rights, legal review and operational release gates.

## 2. Journey inventory

| ID | Journey | Actor / persona | Scope | PRD references |
|---|---|---|---|---|
| JRN-001 | Discover and register | Visitor / all | B0 | 016, 019–021 |
| JRN-002 | First meaningful event | Researcher / PER-001 | B0 | 001–006, 030 |
| JRN-003 | Scan and filter events | Researcher / PER-002 | B0 | 001–003 |
| JRN-004 | Verify event evidence | Researcher / PER-004, all | B0 | 004–006, 020 |
| JRN-005 | Investigate an instrument | Researcher / all | B0 | 007–008, 010; 009 conditional B1 |
| JRN-006 | Understand market context | Researcher / PER-001/002/004 | B0 | 011; 012–013 conditional B1 |
| JRN-007 | Manage and review watchlist | Researcher / PER-003/005 | B0 | 014–016 |
| JRN-008 | Return for recurring research | Researcher / all | B0 | 001–003, 010, 015, 029 |
| JRN-009 | Submit feedback | Researcher / all | B0 | 018, 029 |
| JRN-010 | Manage account and privacy | Researcher | B0 | 016–017, 028 |
| JRN-011 | Collect and evaluate data | Background system | B0 | 022–024 |
| JRN-012 | Investigate and correct incidents | Restricted operator | B0 | 025–028 |
| JRN-013 | Express future feature interest | Researcher / PER-005 | Optional research activity | 018, 029 |

PRD numbers in the table use the PRD- prefix. JRN IDs are proposed permanent journey identifiers. SEC-001, MET-001 and UX-001 apply wherever relevant.

## 3. Shared navigation and access

Public entry points include homepage, methodology, glossary, status and reviewed legal information. Guests may see clearly labeled synthetic previews only; no actual market search, charts or evidence. Unverified accounts retain restricted own security controls, verification and recovery, not research or feedback. Verified active accounts may use released research and feedback only under current session, account, rights, availability and hold checks. Suspended accounts retain public information and a safe identity-verified restricted privacy channel (design pending), not general account or research access. Guests receive public privacy guidance only. Apply these checks to direct links, REST, Inertia partial reloads, browser history, cached output and queued work. Administrator identity, guard, session and MFA are separate.

Website-first navigation uses navbar-only global instrument search and canonical `/instruments/{instrument_id}`; existing REST paths unchanged. No legacy alias or redirect approved. Event Details remains contextual from Radar, Explorer or Watchlists. After login or verification use homepage or a safe currently authorized return; unsafe or revoked destinations fall back to homepage. Preserve filter context only when still authorized. Support keyboard navigation, readable mobile layouts and non-color-only status. No forced questionnaire, watchlist, premium survey or payment. Exact action mappings remain J3; approved IA/DS/PS/WF obligations remain tracked.

## 4. Customer journeys

### JRN-001 — Discover and register

**Trigger:** User arrives via search, community, referral or direct visit. **Preconditions:** Actual release status and reviewed public disclosures available. **Features:** PUB-001–003, ACC-001.

1. Read the landing page and understand that Seeknail observes market conditions, not future prices.
2. Inspect coverage, methodology, beta limits and privacy information without registering.
3. Choose to register; complete the approved authentication flow and required disclosures.
4. Commit unverified account and durable verification intent atomically; acknowledge account creation separately from mail delivery. Public information and restricted own controls remain available.
5. Open verification confirmation GET without consuming the token; explicitly confirm by POST. Valid single-use token consumption, verification and one deduplicated logical welcome intent commit durably. Repeated/concurrent confirmation cannot create another logical welcome intent; failed SMTP delivery does not undo verification, and exactly-once delivery is not promised.
6. Enter homepage or safe currently authorized return after login or verification. If not authenticated, follow approved sign-in flow; verification alone does not imply a new session. Research requires verified active authority.

**Alternatives:** Visitor leaves or reads educational material without registering; limited beta invitation or capacity restriction explains availability without fake scarcity. Invalid or duplicate credentials receive safe actionable feedback without account enumeration. Expired verification or interrupted registration can be retried according to the later authentication specification. Generic throttled resend/recovery avoids enumeration; expired, superseded or wrong-purpose tokens cannot verify. Do not count incomplete registrations. registration_completed counts committed account creation once, not verification or mail delivery. Verification measurement is separate, with event name, denominator and window pending J2/privacy approval. **Acceptance:** public information accessible, registration secure, no payment required, no unauthorized personal access. **Measurement:** ACQ-001/002; registration_started and registration_completed, deduplicated per approved metric definitions.

### JRN-002 — First meaningful event

**Actor:** Beginner Learner. **Features:** RAD-001–003, DET-001–003, UX-001. **Precondition:** verified active account and current research authority. Navigate from homepage or safe return; no forced Radar.

1. Open Radar and see the observation date, coverage and daily timeframe.
2. Browse or filter the confirmed event feed (EVT-001–003 in B0); choose any event independently. Optional event types appear only after approved activation.
3. Read Ringkasan in plain Indonesian, including what happened and the non-predictive limitation.
4. Open Detail teknikal to inspect measured inputs, comparison period, rule version, source, provider versus derived provenance and timestamps.
5. Optionally explore the instrument, glossary or methodology; no forced next step.

**Alternatives:** No matching events offers reset filters, another available date or Explorer. Missing or incomplete evaluation shows unavailable/partial status, not an empty-success claim. A retracted event link shows its status and authorized correction history, not active evidence. **Acceptance:** user can identify the condition, comparison period and date, and distinguish it from advice. Essential evidence available without payment. **Measurement:** ACT-001 (first successful valid event detail within 168 hours of account creation, eligible registration cohort with full observation; verification never restarts the clock and eligible unverified members are not excluded merely to improve conversion), ACT-002, UX-001-M1/M2/M3. Rendering evidence is a behavioral proxy, not proof of comprehension.

### JRN-003 — Scan and filter events

**Actor:** Independent Market Scanner. **Features:** RAD-001–003. Open Radar, inspect scope/date, choose type/symbol/date filters, review matching records with neutral disclosed ordering, open details, return to results or reset. History only within authorized coverage. **Alternatives:** unsupported symbol, invalid date, no matches, partial results and provider outage each receive distinct states; retry preserves valid selections where feasible. **Acceptance:** combined filters return only matching records; no recommended ranking or retracted active records; missing history not presented as no events. **Measurement:** ENG-001/002 through qualifying research, VAL-004 via paired discovery task. Filter clicks alone are not meaningful research.

### JRN-004 — Verify event evidence

**Actor:** Evidence-Oriented Researcher; accessible to all. **Features:** DET-001–003, PUB-002, UX-001. Open event from any supported entry; inspect summary, measured values and units, threshold, lookback, rule ID/version, timeframe, source, provider versus derived provenance, observation/detection times and limitations; follow methodology and relevant chart; compare evidence against the documented rule. **Alternatives:** corrected event displays revised evidence and correction notice; retracted event is not a valid active observation; unavailable evidence must not masquerade as confirmed. **Acceptance:** independently reproduce the approved basic comparison against a reference fixture; for enabled B1, verify the comparison of compatible provider values, not an independently calculated indicator; no essential evidence paywall; no unsupported causal claims. **Measurement:** EVT-M04, UX-001-M3, VAL-001/002. No assumption that viewing details proves understanding.

### JRN-005 — Investigate an instrument

**Features:** EXP-001/002/004 (B0); EXP-003 (conditional B1). Use navbar-only global search for supported ticker/name or follow an event/watchlist link (mover link only if enabled); select verified qualified symbol and navigate to `/instruments/{instrument_id}`; inspect authorized quotes and daily historical chart, price/time units, gaps, adjustment and freshness; browse instrument events and open evidence. If EXP-003 is separately activated, inspect verified non-advisory provider indicators with parameters, units, timestamps, methodology and limitations. Optionally add the instrument to own watchlist. **Alternatives:** no search match distinct from provider failure; insufficient chart history is disclosed; disabled indicators are not expected; enabled missing or incompatible provider indicators are unavailable without local or AI fallback; unsupported instrument is not substituted silently; chart gaps not filled with invented bars. **Acceptance:** verified identity, authorized history, clear coverage and units, traceable provider observations and no independent indicator calculation; chart is accessible via an appropriate textual alternative. **Measurement:** instrument_viewed only when valid chart successfully rendered; ENG-001, OPS-M01. Exact display indicator set remains TBD.

### JRN-006 — Understand market context

**Features:** PUL-001 (B0); PUL-002/003 (conditional B1). Open Pulse; inspect supported-subset scope, source and observation time; review authorized quote observations and factual counts of positive, negative and unchanged observations, denominator and missing observations. Do not represent subset counts as full IDX breadth. If separately enabled, inspect verified provider breadth and movers with disclosed scope, metric and period; optionally open instrument. **Alternatives:** disabled breadth or movers do not block Basic Pulse; enabled unavailable breadth or movers are disclosed independently; unknown counts are not zero; partial coverage clearly labeled; no assumption of full IDX coverage. **Acceptance:** Basic Pulse works without breadth/movers; counts and ordering match verified source/approved basic processing; no best-stock or opportunity ranking. **Measurement:** synthetic core journey availability; qualifying Explorer or event detail activity counts toward WMR, Pulse opening alone does not.

### JRN-007 — Manage and review watchlist

**Actor:** Watchlist Monitor. **Features:** WAT-001/002, ACC-001. Verify active account and ownership; require verified and approved protective per-user/per-list limits before any watchlist mutation activation; create/manage own watchlist; search and add a supported symbol; view associated confirmed events; open details; remove symbol or manage list. **Alternatives:** empty list offers search, no matching events distinct from unavailable evaluation; duplicate membership prevented; applicable approved capacity explained before mutation; missing limits block mutations, concurrent writes check capacity and uniqueness atomically; no numeric entitlement selected; expired session prompts authentication; failed save preserves last confirmed state and offers retry. Unauthorized cross-account access denied. Recheck current membership before output, including cached or paginated results; removing membership does not delete shared events. **Acceptance:** changes persist only on successful authorized write; user chooses symbols; no auto-added recommendations; no notification promise in B0. **Measurement:** watchlist_updated/viewed, ENG-003/004; watchlist view alone does not qualify for WMR unless a qualifying detail/chart is explored.

### JRN-008 — Return for recurring research

**Features:** RAD-001–003, EXP-004, WAT-002. User signs in if needed and returns via homepage or safe authorized destination; current verification and session required. User returns independently after a trading session or later; sees latest available completed-session date and freshness; reviews new or historical observations and chosen instruments; inspects evidence as needed. **Alternatives:** weekends/holidays show last available session without implying outage; expected data missing or delayed shows status and last valid timestamp; no fabricated new events or urgency. **Acceptance:** truthful market-aware freshness and no forced engagement. **Measurement:** NS-001/ENG-001, RET-001/002/003 under approved cohort definitions (Asia/Jakarta reporting, exact D7/D30, calendar week); trading-session retention separate if studied.

### JRN-009 — Submit feedback

**Features:** FBK-001, MET-001. Require verified active account at submission; guests, unverified and suspended accounts denied (P07 narrows P04). Choose usefulness, unclear explanation, suspected error or feature feedback; optionally add text; attach minimal relevant event context when applicable; submit; acknowledge only after accepted. **Alternatives:** failed submission offers retry without duplicate records; contact consent optional; no request for brokerage credentials or investment returns. Suspected error is not a confirmed error. **Acceptance:** restricted triage, minimal collection, no raw private text in telemetry; feedback is not a promise of resolution time. **Measurement:** VAL-001–003, feedback_submitted; latest valid user-event pair per reporting window as specified.

### JRN-010 — Manage account and privacy

**Features:** ACC-001/002, SEC-001. Verified active users access own account controls; unverified users use restricted own controls. Suspended users cannot regain general access through privacy or recovery.

1. Authenticate and inspect own safe account information. For email change, require recent authentication, initiate verification of new address, retain old verified address until successful verification and transactional uniqueness commit. Revoke affected sessions and notify old address where safe. Pending, expired or conflicting changes leave old address intact.
2. View own sessions using necessary safe metadata; revoke own sessions including other devices. Cross-account requests denied. Subsequent protected actions/output require current durable authority. Sign-out invalidates applicable session; password reset revokes existing sessions without automatic sign-in. Generic throttled recovery avoids enumeration.
3. Read privacy information and verify identity for own request. Suspended requester uses approved restricted channel once designed, without restoring research or general login. Guest receives public guidance only.
4. Submit durable request; distinguish submitted, pending, completed and failed. Acknowledgment means accepted, not fulfilled. Authorized requester and reviewed fulfillment staff alone see permitted status. Completion requires verified fulfillment, lawful retention handling and backup/current-authority reconciliation; no deletion claim on enqueue or resurrection on restore.

**Alternatives:** expired session, failed verification, unauthorized request, pending change, conflict and failed fulfillment receive truthful distinct states; no cross-account disclosure. Exact pending-change expiry/cancellation/concurrency, session representation/bulk action and restricted privacy channel remain J3. Exact retention periods, processors, region, lawful basis and timelines require legal/privacy review; deferral is not indefinite retention permission. **Acceptance:** old email preserved until verified replacement; own revocation effective; suspended privacy access restricted; queued deletion not completed; recovery cannot resurrect obsolete authority. Existing security settings remain candidates.

## 5. Internal journeys

### JRN-011 — Collect and evaluate data

**Actor:** Background system. **Features:** OPS-001–003. Preconditions: authorized provider access, verified schema, universe, session calendar, quotas and rules. Schedule ingestion; fetch and validate data; persist authorized observations; freeze the expected instrument/session/enabled-rule manifest; check completed bars and required lookback; evaluate versioned rules; record matched/not matched/unavailable separately from operational pending/failed; deduplicate; publish only valid confirmed events with evidence; update coverage and freshness. **Core evaluation:** EVT-001 compares current volume strictly against twice the prior 20-session mean; EVT-002 compares current close strictly above the prior 20-session highest high; EVT-003 compares current close strictly below the prior 20-session lowest low. Require 21 compatible completed eligible daily bars, exclude current from baseline, do not skip missing sessions or synthesize bars. Equality is not matched; zero volume baseline is unavailable. NUM-BASIC-v1 exact predicates, no rounded comparison or epsilon; retain all tied extrema chronologically. Neutral ordering by session descending then canonical qualified symbol, event type and ID ordinal ascending. Prefer verified equivalent provider values only with matching definitions and lineage; label permitted derived arithmetic. B1 crossings require comparable previous/current provider observations for adjacent eligible sessions. No local indicator warm-up, scoring or fallback. Disabled rules are excluded from expected coverage; unavailable/pending/failed expected evaluations remain in the denominator. Report B0 and B1 separately. **Alternatives:** quota exhaustion, timeout, missing/invalid bars or unknown completion block affected evaluation; bounded retry according to future policy; retain last valid authorized data with truthful status. No silent zero filling or duplicate publication. **Acceptance:** independent reference tests, repeat execution idempotent, no incomplete-bar confirmed event, unavailable distinct from not matched. **Measurement:** DAT-001–008, EVT-M01–04, EVT-M07/08, OPS-M04–06, CST-004.

### JRN-012 — Investigate and correct incidents

**Actor:** Restricted operator. **Features:** OPS-004, ADM-001/002, SEC-001. Detect via monitoring or user report; authenticate with separate admin guard/session and MFA; check granular deny-default read/mutation/reveal/approval permissions; inspect source, affected observations, rules, timestamps and audit evidence; contain affected output; assess scope and severity; correct authorized data and re-evaluate affected dependent windows and provider observations; preserve original evidence and revision lineage; mark corrected/retracted events and dependent views; suspend invalidated publication while evidence unavailable, not retraction; valid reinstatement is corrected under existing identity; generation-fence stale work; communicate material changes; independently verify recovery; restore only with appropriate approval; document incident and prevention. **Alternatives:** unresolved rights/security/data issue keeps affected capability suspended; no silent overwrite, no public sensitive logs, no unverified restoration. **Acceptance:** traceable correction history, retracted events absent from active feed, consistent downstream state, restricted actions audited. **Measurement:** EVT-M05/06, OPS-M01 and TRU guardrails including TRU-006/007. Masked user lookup by default; sensitive reveal requires separate grant, recorded purpose, recent authentication and restricted mandatory audit; never reveal secrets. Scoped suspension/session revocation, sanitized mail diagnostics, versioned allowlisted configuration/content and controlled correction replay only. No generic CRUD, canonical price edit, forced match, arbitrary SQL/PHP or rights/quota override. Immediate authorized protective containment is distinct from reopening/escalation. High-risk changes including privilege escalation and hold release require independent authorized approval, evidence and current authority/generation at execution; no self-escalation or single-operator exception. Missing reviewer blocks high-risk change; mandatory audit failure blocks affected privileged mutation; do not claim containment until effective. Recovery remains closed without independently current rights/deletion/security authority. Exact action classification, reviewer eligibility, runbooks and roles remain J3 or later evidence obligations.

## 6. Future discovery journey

### JRN-013 — Express future feature interest

Verified active PER-005 may use current basic filters/watchlists and voluntarily describe unmet needs or answer a feature-interest survey. Clearly label advanced screeners, alerts, historical studies, AI and automation as future candidates, not available features or commitments. Historical studies require separate methodology approval. Future AI is limited to grounded authorized research, with no advice, predictions or invented indicators; rights, privacy, safety and budget gates apply. No checkout, prepayment or mandatory survey. Acknowledge accepted feedback; separate stated interest from actual use and willingness to pay. Guests, unverified and suspended accounts cannot submit feature feedback. Use feature_interest_submitted only for accepted voluntary responses. This optional research activity does not expand B0; actual future journeys require separate approval.

## 7. Shared state and Indonesian copy examples

All copy below is proposed, subject to comprehension and legal review. Show actual dates, units and scope when available; do not use placeholders as live values.

| State | Suggested copy | Recovery |
|---|---|---|
| Loading | Sedang memuat data. | Wait; bounded timeout |
| Valid no match | Belum ada kejadian yang sesuai dengan filter Anda. | Reset filters or choose available date |
| Optional feature disabled | Fitur ini belum tersedia. | No implied evaluation or launch promise |
| Evaluation pending | Pemeriksaan kondisi belum selesai. | Show status and last verified time |
| Evaluation failed | Pemeriksaan kondisi mengalami gangguan. | Retry when appropriate; disclose affected coverage |
| Publication suspended | Informasi ini sementara tidak ditampilkan. | Explain verified status without sensitive logs |
| Insufficient data | Data belum cukup untuk memeriksa kondisi ini. | View available history or methodology |
| Partial coverage | Sebagian saham belum dapat diperiksa. | Show affected coverage and time |
| Known delay | Data belum mengikuti perubahan pasar terbaru. | Show observation/update time and known delay |
| Unknown delay | Waktu keterlambatan data belum diketahui. | Show last verified observation |
| Provider unavailable | Pembaruan data sedang mengalami gangguan. | Retry when available; label last valid data |
| Corrected | Informasi kejadian ini telah diperbarui setelah koreksi data. | Show revision and reason where authorized |
| Retracted | Kejadian ini tidak lagi berlaku karena data atau perhitungannya telah dikoreksi. | Explain status; exclude active feed |
| Empty watchlist | Belum ada saham dalam daftar pantauan Anda. | Search supported symbols |
| Session expired | Sesi Anda telah berakhir. Silakan masuk kembali. | Authenticate securely |
| Feedback accepted | Masukan Anda telah diterima. | Return to research |

Never imply that unavailable data means no event. Freshness and correction notices must remain visible in both explanation layers. Do not use urgency, price forecasts or transaction CTAs. The exact status taxonomy and thresholds follow data/event specifications.

## 8. Acceptance and research plan

| Test | Journeys | Evidence |
|---|---|---|
| JT-001 | 001, 010 | Registration, recovery, privacy and cross-account denial tests |
| JT-002 | 002, 004 | Beginner explains event and non-advisory meaning; locates evidence/date unassisted |
| JT-003 | 003 | Combined filters, reset, valid empty and unavailable fixtures |
| JT-004 | 005, 006 | Verified chart and Basic Pulse fixtures with optional endpoints disabled; conditional provider indicator fixtures only if enabled; accessibility checks |
| JT-005 | 007 | Authorized add/remove, duplicate, limit and failure tests |
| JT-006 | 008 | Holiday, delay and missing-session fixtures; correct cohort telemetry |
| JT-007 | 009, 013 | Feedback acknowledgment, privacy, deduplication and voluntary consent |
| JT-008 | 011 | Completed-bar, invalid input, quota, retry and independent rule fixtures |
| JT-009 | 012 | Correction/retraction propagation, audit and recovery drill |

Additional proposed acceptance scenarios:

| Test | Journeys | Evidence |
|---|---|---|
| JT-010 | 005, 006 | Stats, breadth and movers unavailable or disabled; core chart and Basic Pulse remain usable; no local fallback |
| JT-011 | 011 | 21 compatible completed bars; strict threshold equality; zero volume baseline and missing session unavailable |
| JT-012 | 011 | Disabled B1 excluded; expected unavailable/pending/failed retained; no denominator shrinkage |
| JT-013 | 004, 012 | Historical correction affects dependent windows; revised evidence or retraction and suspension independently visible |
| JT-014 | 005, 013 | Single provider indicator snapshot cannot establish crossing; AI request during beta recorded only as voluntary interest |
| JT-015 | 002, 004 | Essential evidence remains free; distinguish provider and derived observations; no score or advisory rating |

Use synthetic or authorized fixtures before external access. Observe unassisted, assisted and unsuccessful task completion; record sample size, confusion and limitations. Initial qualitative recruitment proposal remains 3–5 participants per primary persona, not a representative sample. Resolve material misunderstanding before release. Numeric performance and comprehension targets are deferred; no fabricated baseline. Telemetry follows SUCCESS_METRICS, excludes test/bot/operator traffic from product metrics, uses minimal pseudonymous data and does not collect trading outcomes.

Additional proposed journey acceptance specifications (all NOT_RUN; existing JT-001–015 preserved):

| Test | Journeys | Evidence |
|---|---|---|
| JT-016 | 001,002,005 | Guest/unverified direct research denied; synthetic previews labeled; canonical navbar search for eligible users |
| JT-017 | 001 | Atomic registration and verification intent; non-consuming GET; repeated POST one logical welcome; mail failure preserves verification |
| JT-018 | 001,008 | Unsafe or revoked return falls back to homepage |
| JT-019 | 010 | Recent authentication, pending/conflicting email retains old address; verified replacement revokes affected sessions |
| JT-020 | 010 | Own other-device revocation effective; cross-account denied; reset revokes sessions |
| JT-021 | 010 | Suspended restricted privacy channel; durable status, no premature deletion or resurrection |
| JT-022 | 009,013 | Guest/unverified/suspended feedback denied; consent optional |
| JT-023 | 007 | Missing limits block mutations; concurrent boundary enforcement and confirmed-state preservation |
| JT-024 | 012 | Read cannot mutate/reveal/approve; masked default; reveal requires grant, purpose, recent auth and audit |
| JT-025 | 012 | Missing independent reviewer/self-approval blocks high-risk action; protective containment distinct; stale generation denied |
| JT-026 | 001,002,008 | Late verification does not reset ACT-001; mature denominator retained; WMR valid detail/chart only |

All original and additional JT specifications are NOT_RUN. No new feature or requirement IDs. WMR is distinct eligible registered users with successfully rendered valid event detail or validated chart Monday–Sunday WIB; synthetic previews, failed renders and registration alone do not qualify. Preserve ACT-002 and mature exact-day D7/D30. Missing telemetry is not zero. No raw email, token, feedback or private watchlist content in telemetry.

## 9. Decisions and open questions

Confirmed: J0-P01–18, accepted PRD/FR and corrected Feature Matrix; original journey and feature mappings preserved. Proposed: JT-016–026, journey-level sequencing and acceptance elaboration. Exact account/admin action mappings, session representation, pending email change concurrency, restricted privacy channel, approval classifications, capacity evidence, retention, provider rights and legal review remain open. Existing API 409 conflict, 412 stale supplied precondition, 428 missing precondition, 422 validation and 202 durable acceptance not completion remain distinct; no new endpoint or action mapping selected.

Preserve R01–14, A01–04, RR-R01–07 documentation accepted, RR-C01–08 open, CV01 partial/CV02–14 open, SCV01–15, OBS-C01–06, PV01–14 open, DL01–26 unverified, LR01–06 open, CP-RC01–07, IA-RC01–07, DS-RC01–08, PS-RC01–10 and WF §7. R07 separate 1.5x approved peak headroom and 60-minute approved-peak soak; R08 exact predicates/all ties/ordinal ordering; R09 historical index and candidate MACD; R10 brand assets/rights/accessibility; R11–13 evidence; R14 historical dependency mapping. Policy propagation does not close findings. No application tests, live provider calls, legal review or implementation performed. M00/M01 open; both accepted plus explicit task authorization required before production implementation; external release separately gated.

## 10. Revision record

v0.3.0 preserves JRN-001–013, original inventory rows and JT-001–015, reconciles observable journeys with J0 and J1, and proposes JT-016–026. Original files remain historical. B0/B1/F/X boundaries unchanged; free essential evidence, no local indicator fallback, no product AI in beta and no advisory output. Draft pending owner acceptance.

## 11. Next artifact

SUCCESS_METRICS v0.3.0 only after explicit owner acceptance and authorization. J3 interface contracts, J4 domain consistency, J5 index and J6 audit remain pending. No automatic downstream amendments.

## 12. J0 policy traceability

| Policy | Exact confirmed direction | Journey | Acceptance |
|---|---|---|---|
| J0-P01 | Canonical instrument web route `/instruments/{instrument_id}` | JRN-005 | JT-016 |
| J0-P02 | Require email verification before research | JRN-001,002,005 | JT-016 |
| J0-P03 | Guest access limited to public information and synthetic previews | JRN-001 | JT-016 |
| J0-P04 | Guest feedback: registered users only | JRN-009,013 | JT-022 |
| J0-P05 | Defer numeric watchlist limits until capacity evidence | JRN-007 | JT-023 |
| J0-P06 | Defer exact privacy and retention periods to legal review | JRN-010 | JT-021 |
| J0-P07 | Feedback eligible only for verified accounts | JRN-009,013 | JT-022 |
| J0-P08 | Post-login and post-verification homepage or safe authorized return | JRN-001,008 | JT-018 |
| J0-P09 | One logical welcome email after verification | JRN-001 | JT-017 |
| J0-P10 | Recent authentication; verify new email before replacing old address | JRN-010 | JT-019 |
| J0-P11 | View and revoke own sessions; support logout from other devices | JRN-010 | JT-020 |
| J0-P12 | Suspended accounts blocked from research; safe restricted privacy request channel retained | JRN-010,012 | JT-021,025 |
| J0-P13 | Granular administrator permissions, deny by default | JRN-012 | JT-024 |
| J0-P14 | Masked by default; separately authorized, justified and audited sensitive reveal | JRN-012 | JT-024 |
| J0-P15 | Independent approval for high-risk privileged changes; no self-escalation | JRN-012 | JT-025 |
| J0-P16 | Activation 168 hours from account creation; measure verification separately | JRN-001,002,008 | JT-026 |
| J0-P17 | Durable privacy request, status tracking and reviewed fulfillment | JRN-010 | JT-021 |
| J0-P18 | Require verified protective watchlist limits before activation | JRN-007 | JT-023 |

P07 narrows P04. All directions above are copied from J0; mappings are proposed journey traceability, not new approval.
