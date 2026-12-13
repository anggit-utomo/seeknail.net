---
project: Seeknail
document: PUBLIC_BETA_STRATEGY
version: 0.3.0
status: draft
last_updated: '2026-12-13'
depends_on:
- ADR-001.md@1.0.0
- PRODUCT_VISION.md@0.1.0
- PRODUCT_PRINCIPLES_v0.2.0.md@0.2.0
- PRODUCT_SCOPE_v0.2.0.md@0.2.0
- PRODUCT_GLOSSARY_v0.2.0.md@0.2.0
- BUSINESS_MODEL_v0.2.0.md@0.2.0
- BRAND_GUIDELINES_v0.4.0.md@0.4.0
- J0_OWNER_POLICY_DECISIONS.md@0.1.0
- PRD_v0.3.0.md@0.3.0
- FUNCTIONAL_REQUIREMENTS_v0.3.0.md@0.3.0
- FEATURE_MATRIX_v0.3.0.md@0.3.0
- USER_JOURNEYS_v0.3.0.md@0.3.0
- SUCCESS_METRICS_v0.3.0.md@0.3.0
- API_DESIGN_v0.3.0.md@0.3.0
- SECURITY_v0.3.0.md@0.3.0
- EVENT_ENGINE_SPEC_v0.3.0.md@0.3.0
- EVENT_CATALOG_v0.3.0.md@0.3.0
- DATABASE_DESIGN_v0.2.0.md@0.2.0
- BACKGROUND_JOBS_v0.3.0.md@0.3.0
- TESTING_STRATEGY_v0.3.0.md@0.3.0
- NON_FUNCTIONAL_REQUIREMENTS_v0.2.0.md@0.2.0
- OBSERVABILITY.md@0.1.0
- COMPLIANCE_POLICY.md@0.1.0
- DATA_LICENSING.md@0.1.0
- LEGAL_REVIEW_CHECKLIST.md@0.1.0
- API_QUOTA_STRATEGY_v0.2.0.md@0.2.0
- EVENT_LIFECYCLE.md@0.1.0
supersedes: 0.2.0
---

# Seeknail — Public Beta Strategy

**Find patterns, not predictions.**

Domain: seeknail.net

## 1. Purpose and authority

Define recruitment, onboarding, feedback, operational controls and evidence-based progression for the free public beta. All seven dependencies have been approved in conversation; their original metadata remains unchanged. This draft proposes operating practices, not a launch authorization, legal opinion, final PRD or commitment to dates. Approved principles P01–P14 and B0/B1/F/X scope govern all activities.

## 2. Objectives and hypotheses

| ID | Hypothesis | Evidence to collect |
|---|---|---|
| H01 | Radar reduces manual discovery effort | Interviews and first-event exploration |
| H02 | Event evidence is understandable | Task completion and usefulness feedback |
| H03 | Daily completed-bar observations support recurring research | Weekly engagement and 7/30-day retention |
| H04 | Watchlists support user-controlled monitoring | Repeat watchlist usage and interviews |
| H05 | Shared ingestion is sustainable | Quota headroom, freshness, coverage and cost |
| H06 | Some users need advanced research or monitoring | Voluntary feature interest and interviews |

These are unvalidated hypotheses. Revenue, trading frequency and user investment returns are not beta success criteria. Do not claim causality from observational telemetry alone.

## 3. Scope and access

Initial coverage is supported IDX equities with daily completed candles. B0 includes B01 Market Radar, B02 Event Details, B03 Stock Explorer, B04 Market Pulse, B05 Watchlists, B06 Accounts and Feedback, B07 Data Operations, B08 Public Information and B09 Operational Administration. B07/B09 are internal capabilities, not customer entitlements. Initial events: EVT-001 volume spike, EVT-002 previous 20-session high breakout and EVT-003 previous 20-session low breakdown. These are the three approved B0 events. Each requires at least 21 compatible completed eligible daily bars, including the current bar; this is a logical requirement, not verified provider capacity. Use approved basic arithmetic and comparisons, with source, operands, window and units disclosed. Exact numerical contracts belong to the revised event catalog. No independent financial indicators, composite scoring or AI dependency. Basic Pulse shows verified observations for the disclosed supported subset; breadth and movers are not mandatory.

B1 may include verified provider breadth/movers, non-advisory provider indicators, EVT-004–009 (RSI, EMA and MACD crossings), factual daily brief, saved filters and basic user-defined notifications subject to individual activation approval. Crossings require comparable previous and current provider observations; no local, library, SQL, chart or AI fallback. Missing optional capabilities stay disabled; enabled rules with invalid inputs yield unavailable. No advisory provider ratings may be exposed. B1 does not block release. F features, including billing, AI, advanced analytics, custom screeners and intraday data, are deferred. X functionality is prohibited. All released beta capabilities are free within disclosed limits; no payment card, automatic paid conversion or artificial degradation. Essential evidence and corrections remain accessible. Guest access, limits and exact coverage remain undecided.

## 4. Rollout stages

| Stage | Activity | Gate to progress |
|---|---|---|
| Internal alpha | Synthetic fixtures, authorized data validation, B0 testing | M01 feasibility and authorization for implementation; technical and operational acceptance before external access |
| Limited beta | Invite a small diverse cohort after public-use legal and data-rights gates | Stable operation, understood onboarding issues, capacity headroom |
| Public beta | Open registration within approved capacity | All B0 release gates and owner approval |
| Refinement | Improve core experience based on evidence | Reviewed retention, feedback and operational baselines |
| Beta exit | Decide whether to establish stable Free release | Exit review and owner approval; monetization separate |

Limited beta is a proposed intermediate step, not a fixed-duration phase. External testers must not receive unlicensed data. Cohort size, recruitment pace and dates depend on capacity and owner approval. Pause expansion when gates fail; do not bypass legal review for free or invited access.

## 5. Recruitment and acquisition

Organic first: educational articles on technical events and methodology, search-friendly documentation, founder-led demos with authorized or labeled synthetic data, relevant Indonesian research communities with permission, and voluntary referrals. Recruit independent investors, technical analysis learners, researchers and active market monitors; include varying experience levels rather than only enthusiastic early adopters. Record acquisition channel only where appropriate and disclosed. Avoid unsolicited messaging, profit claims, fake scarcity, fabricated testimonials, implied regulatory endorsement and incentives tied to trading. Paid advertising is deferred.

## 6. Onboarding and activation

Proposed journey: landing page → understand beta limitations and non-advisory purpose → explore Market Pulse or Radar → inspect event evidence → explore instrument → optionally create account/watchlist → return for new observations → provide feedback. Guest access remains open for decision; personal features require appropriate authentication. Show data source, observation time, coverage, delay and methodology at relevant points. Use plain language and approved terminology. Do not require watchlist creation, premium interest or trading activity to complete onboarding.

Primary activation candidate: first successful event-detail exploration within seven days of registration. Define successful as evidence rendered for a valid event, not a click alone. Guest activation, if supported, is measured separately. This window is proposed; SUCCESS_METRICS.md will finalize definitions. Provide an honest empty state when no events match and a distinct unavailable state when evaluation cannot be performed. Explain the difference between provider observations and Seeknail-derived comparisons. Never require AI or an optional indicator to complete onboarding.

## 7. Feedback and research operations

| Channel | Purpose |
|---|---|
| Event-level usefulness feedback | Understand clarity and relevance, not trade outcomes |
| In-app feedback | Report bugs, data issues and feature requests |
| Voluntary interviews | Understand workflows, confusion and unmet needs |
| Optional exit survey | Understand reasons for discontinuing use |
| Future feature interest | Validate demand without promising delivery or charging |

Capture category, description, optional contact consent, relevant event ID/rule version and observation timestamp when applicable. Avoid collecting brokerage credentials, holdings, financial circumstances or sensitive data unnecessarily. Redact secrets and personal data from diagnostic logs. Publish privacy disclosures, define access/retention/deletion controls before collection, and separate contact consent from product access. Do not solicit investment returns as proof of usefulness.

Suggested interview prompts: What were you trying to research? How did you discover the event? What evidence was unclear? What would make you return? What did you expect but could not find? Avoid leading questions about profitable signals.

## 8. Feedback triage and development loop

| Priority | Example | Response |
|---|---|---|
| Critical | Security breach, unauthorized data display, recommendation leakage | Suspend affected capability, investigate and escalate immediately |
| High | Incorrect confirmed event, misleading freshness, widespread outage | Prioritize correction, notify affected users where appropriate |
| Normal | Confusing navigation, incomplete explanations | Review evidence and prioritize usability improvement |
| Exploratory | New indicators, premium requests | Record hypothesis; assess scope, demand and feasibility |

Proposed cadence: review critical incidents as they arise; weekly feedback and operational review while beta is active; monthly product learning review if sufficient evidence exists. These are operating defaults, not development deadlines. Maintain a backlog with issue ID, source, impact, evidence, scope class, owner, decision and acceptance criteria. Merge duplicates without losing distinct user perspectives. Close the loop with factual release notes and corrections. Owner approval required for scope changes. Do not implement features solely because a request is popular.

## 9. Measurement and privacy

| Measure | Candidate definition |
|---|---|
| Acquisition | Unique valid registrations by cohort |
| Activation | Registered cohort exploring first valid event within proposed window |
| Weekly engagement | Unique users performing meaningful research actions in seven days |
| D7/D30 retention | Cohort members returning for meaningful research on defined day/window; finalize window later |
| Event usefulness | Useful responses / valid responses; report response count and selection bias |
| Watchlist engagement | Users returning to inspect watchlist-associated observations |
| Data quality | Valid completed bars and evaluation coverage relative to eligible instrument/session/enabled-rule combinations; report unavailable separately |
| Freshness | Observations within approved market-aware freshness policy |
| Reliability | Successful scheduled ingestion/evaluation jobs; report retries separately |
| Sustainability | API requests, quota headroom, monthly cash burn and cost per active user |
| Premium interest | Voluntary interest by capability, not a paid conversion |

Use minimal telemetry and pseudonymous identifiers where appropriate; exclude test/bot traffic and define denominators, timezones and missing-data treatment. Candidate events: registration_completed, event_detail_viewed, instrument_viewed, watchlist_updated, feedback_submitted, feature_interest_submitted. Do not record raw personal text in analytics events. SUCCESS_METRICS.md will finalize instrumentation and targets after baseline observation. No numeric user, retention or conversion target is approved here.

Provider availability is a separate diagnostic: track required endpoint success, compatible history availability, optional endpoint failures and disabled rules. Disabled B1 rules are excluded from expected evaluation coverage; missing inputs for enabled B0 rules remain in the denominator. Report partial coverage and avoid counting an unavailable evaluation as a nonmatch. Track event correctness and correction latency alongside engagement. Detailed definitions and targets remain for the revised SUCCESS_METRICS.

## 10. Capacity and operating controls

Before external access, approve a monthly cash budget, provider quota limits, coverage policy, registration capacity, freshness policy and escalation owners. Centralized ingestion/reuse is conditional on licensing. Track endpoint usage, retries, backlog, storage and cost. Apply transparent rate limits and registration pacing when needed. Do not assume upstream batch size or unlimited storage rights. If quota or provider failure prevents evaluation, show affected coverage and last valid timestamp; never present stale data as fresh or unavailable as no event. Pause affected scans, new registrations or optional features as necessary. Preserve essential event evidence where authorized. Restore only after validation and owner/incident lead approval. Exact thresholds and runbooks belong to later operational artifacts.

Use an approved cash budget in IDR covering provider subscriptions/licensing, hosting, storage, backups, support and contingency. AI inference is outside the beta budget and feature scope. Estimate shared ingestion, retries, backfill and optional endpoint consumption against verified quota windows; reserve headroom for recovery. Monitor actual spend and forecast remaining monthly cash needs. No budget, quota cap, cohort size or price is inferred from illustrative models or observed remaining-quota headers.

| Operating condition | Proposed response |
|---|---|
| Normal, within approved capacity | Continue core scheduled processing and controlled recruitment |
| Approaching approved budget or quota threshold | Stop optional work first; review recruitment pace and recovery headroom |
| Optional endpoint failure | Disable or suspend affected B1 capability; retain B0 if independent |
| Mandatory history, rights or data-quality failure | Suspend affected output; disclose coverage; escalate; no silent B0 reduction |
| Budget exhausted or critical incident | Pause expansion and affected operations; resume only after documented approval |

Thresholds, authority and recovery procedures must be approved before external access. No automatic paid upgrade or hidden financial calculation is a recovery mechanism.

## 11. Trust, compliance and incident handling

Before any external beta, verify commercial display, storage and derived-data rights and relevant distribution permissions in writing; complete Indonesian capital-market legal review of actual functionality and communications. Free access is not an exemption. Verify privacy, security, trademark/asset rights and required disclosures. No buy/sell/hold advice, implied recommendations, personalized allocation, suggested trade levels or predictions. Use neutral sorting and approved brand vocabulary. No provider advisory ratings exposed. Future AI requires separate legal, data-transfer rights, privacy, evaluation and budget review; no beta data transfer to an AI service is authorized here.

For incidents: detect → contain affected output → preserve authorized audit evidence → assess impact → correct or retract events → communicate factual status → validate recovery → document prevention. Handle security/privacy notifications according to applicable obligations. Do not silently overwrite event history. Provide a visible support route and methodology/coverage page. Support commitments and escalation contacts must be defined before release; no unverified SLA promises.

## 12. Public beta release gates

- Approved detailed B0 requirements and acceptance tests; validated three approved B0 event types (EVT-001–003); no dependency on B1 or AI.
- Verified provider schemas, eligible universe, calendar, at least 21 compatible completed eligible bars per evaluation, volume units, adjustment basis, finality, quotas and costs. M01 provider/legal gate remains separate and must precede implementation authorization.
- Written applicable data rights and completed legal review; blocking findings resolved.
- Reproducible permitted arithmetic and condition matching, deduplication, corrections, freshness and missing-data handling tested; verify absence of hidden financial indicator fallback and advisory ratings.
- Privacy disclosures, account security, authorization, backup/recovery and incident procedures validated.
- Methodology, coverage, beta limitations and non-advisory positioning published; brand review complete.
- Feedback/support channel and minimal telemetry tested; budget and capacity approved.
- Product owner explicitly authorizes release.

Checklist completion in a planning interface is not evidence that these gates have been satisfied.

## 13. Beta exit and monetization separation

Review whether core B0 is reliable, users understand event evidence, recurring usefulness is supported by cohort data and interviews, critical issues are resolved, costs and capacity are sustainable, and legal/data rights remain valid. Establish metric targets after baseline observation; do not exit solely because of elapsed time or registration count. Record evidence, limitations and owner decision: continue beta, refine, restrict/pause, or transition to stable Free. Stable Free may launch without Pro or Plus. Paid launch requires separate BUSINESS_MODEL.md monetization gates, validated demand/pricing, paid-use rights, billing/cancellation/refund readiness and explicit owner approval. Give clear notice of entitlement changes; no automatic conversion.

## 14. Risks and decisions

| Risk | Mitigation |
|---|---|
| Low or biased participation | Recruit diverse cohorts and report selection bias |
| Users mistake events for advice | Test comprehension, improve neutral wording, suspend misleading outputs |
| Incorrect or delayed data | Validation, freshness labels, correction/retraction workflow |
| Unexpected demand or costs | Capacity gates, budget monitoring, paced registration |
| Privacy or licensing violation | Minimal data collection, written rights, access controls and incident response |
| Optional provider indicator unavailable | Keep disabled; no independent formula fallback; never block B0 solely for optional capability |
| Core provider dependency fails | Suspend affected coverage and seek owner decision; no silent scope reduction |
| Feature creep | B0/B1/F/X governance and evidence-based backlog |
| Premature paid launch | Separate monetization approval |

Confirmed: free public beta, useful enduring Free tier, IDX daily three-event B0, conditional B1 provider indicators, no beta AI, non-advisory positioning, organic-first model, incremental development. Proposed: limited beta before open registration, activation candidate, feedback channels, review cadence, capacity controls and exit review. Deferred: dates, cohort sizes, numeric targets, guest access, exact limits, budget, support SLA, pricing and final entitlements. Unverified: market demand, legal classification, provider feasibility, costs and rights. No live API testing, user research or legal verification performed.

## 15. Approval and next artifact

Draft v0.2.0 awaiting product-owner approval. Upon approval, use this strategy as a baseline for FEATURE_MATRIX.md, SUCCESS_METRICS.md and PRODUCT_ROADMAP.md. Next: FEATURE_MATRIX.md, defining B0/B1/F/X and provisional Free/Pro/Plus entitlements without implementing billing. Approval does not authorize application development or public launch. Prior artifact files remain unchanged; record approvals in the future decision log.


## 16. Acceptance scenarios (specification only)

| ID | Scenario | Expected outcome |
|---|---|---|
| PB-T01 | Stats endpoint fails | Core beta remains independent; optional indicators disabled or suspended |
| PB-T02 | Only two compatible candles available | Core event evaluation unavailable; release gate not met for affected coverage |
| PB-T03 | No events match valid inputs | Honest empty state, not unavailable |
| PB-T04 | Disabled B1 rule | Excluded from expected evaluation coverage |
| PB-T05 | Enabled rule missing inputs | Unavailable included in expected coverage |
| PB-T06 | Breadth/movers unavailable | Basic Pulse remains useful with disclosed supported subset |
| PB-T07 | Quota pressure | Preserve approved recovery headroom; pause optional work and review capacity |
| PB-T08 | Invited tester before rights approval | External access blocked |
| PB-T09 | User requests missing RSI or AI advice | No local or AI fallback; no advisory output |
| PB-T10 | Historical correction affects event | Correct/retract with traceability and factual communication |
| PB-T11 | User opens visible event without payment | Essential evidence accessible |
| PB-T12 | Strong demand for paid features | Record evidence; separate monetization approval required |

No acceptance tests have been executed.

## 17. Revision record

v0.1.0 remains preserved. v0.2.0 reconciles the original 15 sections with ADR-001 and the approved Wave A foundation and BUSINESS_MODEL v0.2.0. H01–H06 and existing rollout, feedback and privacy policies are retained. New proposed details: provider availability diagnostics, capacity response table and acceptance scenarios. The approved three-event scope is not reopened. No launch date, budget, user cap, numerical KPI, subscription price or entitlement is established. No live API calls, user research, legal verification or implementation performed. Provider feasibility and rights remain open. Artifact 026 remains paused. Approval is recorded in conversation; this file remains draft until approved.


## 18. Controlling beta reconciliation (v0.3.0)

Sections 18–22 control where historical candidate wording in §§1–17 conflicts with accepted J0 decisions or current specifications. The historical hypotheses, acceptance rows and release gates remain intact. References to undecided guest access, guest activation, proposed activation windows and future initial metrics/feature-matrix revisions are historical, not current policy. This revision does not reopen approved scope or authorize implementation, data collection, external testing or launch. J0-P01–18, ADR-001–010, A01–04, R01–14, conditional J3 closure, J5 precedence/index obligations and M00/M01 gates remain in force.

### Access and onboarding

Public information and clearly labeled synthetic previews are available to guests and unverified accounts; actual market search, Radar, Pulse, Explorer, charts, event evidence and watchlists require a verified active account, current authorization, audience rights and released coverage. No guest research or anonymous feedback. Registration creates an unverified account and durable verification intent atomically; verification and one logical welcome intent are committed atomically and deduplicated. SMTP delivery is not verification, activation or proof of exactly-once delivery. After login or verification use homepage or a currently authorized safe return; canonical instrument web route is `/instruments/{instrument_id}`. No new endpoint or redirect is authorized. Email replacement requires recent authentication and verified new address before transactional replacement, uniqueness enforcement, affected session revocation and safe old-address notice. Users may inspect and revoke their own sessions under SECURITY/API contracts. Suspended accounts cannot research; retain a safe identity-verified restricted privacy request channel without restoring general access. Current authorization applies across all transports, queued work and cached/partial responses.

Watchlist mutations remain blocked until protective capacity limits are verified and approved; enforce limits transactionally under concurrency. No unlimited entitlement or numeric limit is implied. Watchlist research remains subject to current authority and applicable rights. An unavailable required B0 capability blocks the affected release scope; do not silently reduce B0 to bypass a gate.

### Feedback and privacy

Only verified active accounts with current authority may submit in-app or event-level feedback. Voluntary interviews and public support guidance do not create anonymous in-app submission rights. Contact consent is separate and optional; do not copy raw feedback, addresses, tokens or private watchlist content into analytics. Privacy requests require identity verification, durable status (submitted/pending/completed/failed), reviewed lawful fulfillment and truthful communication; enqueue is not completion. Exact retention periods, lawful basis, processors and deletion/backup handling remain subject to legal review. No indefinite retention or unauthorized collection is permitted. Administrative access is granular and deny-by-default; sensitive reveal is masked by default, separately authorized, justified and audited. High-risk changes require independent approval and current execution authority; no self-escalation or single-operator exception. Immediate protective containment is not delayed for restoration approval; recovery requires independent current authority and validated evidence.

## 19. Measurement and research evidence

SUCCESS_METRICS v0.3.0 controls definitions, cohorts, eligibility, missingness and instrumentation. H01–H06 remain hypotheses, not validated outcomes. ACT-001 uses first successful authorized valid event-detail render within 168 hours of committed account creation, with mature eligible registration denominator; verification is separately measured (VER-001/002 candidate diagnostics), not a reset of the activation clock. Retain eligible unverified registrations in mature denominators. NS-001 counts distinct eligible meaningful researchers in Monday–Sunday WIB weeks; valid event detail or validated instrument chart qualifies, not synthetic previews, failed requests or public views. D7/D30 use exact local calendar days, complete cohorts and documented exclusions. Report counts, denominators, metric versions, missingness and selection bias; zero denominator is N/A, missing telemetry is not zero. No numerical KPI target or new instrumentation approval is established. Use authorized pseudonymous analytics only, separate restricted audit and operational evidence, and approved retention. No investment returns or trading activity as success criteria.

Freeze expected evaluation manifests per completed session using approved universe, calendar, rule version and eligibility. Report matched, not_matched, unavailable, pending and failed as five mutually exclusive buckets at cutoff. Coverage counts matched plus not_matched over expected combinations; missing expected inputs remain in denominator, disabled B1 excluded, B0/B1 separate, zero denominator N/A. Do not retrospectively shrink manifests. Use exact NUM-BASIC-v1 arithmetic, strict predicates, all tied extrema and canonical ordinal ordering under EVENT_CATALOG/EVENT_ENGINE_SPEC; current plus prior 20 compatible eligible completed daily bars, no skipped expected sessions. Preserve immutable evidence and bounded correction propagation; unavailable is not a negative, correction/retraction/suspension follow lifecycle contracts. No local financial-indicator fallback or AI. Report correction latency, freshness and rights limitations separately; no inferred SLA.

## 20. Capacity, incident and release evidence

Before external access require approved budget, quota reservations/recovery headroom, supported coverage, registration pacing and verified protective watchlist limits. R07 requires two separate evidence scenarios: 1.5x approved peak headroom and 60-minute approved-peak soak. Neither substitutes for the other; workload and peak must be approved, not invented here. TESTING_STRATEGY v0.3.0 controls acceptance; BACKGROUND_JOBS v0.3.0 controls durable handoff, lease/generation fencing, ambiguous commit reconciliation, separate CLI supervision and graceful drain. No queue acceptance, mail send or dashboard status is proof of completed work. Stop optional work first under quota pressure; contain affected output immediately when rights, safety or mandatory quality fail. Preserve authorized evidence, communicate factual coverage and last valid timestamps, and restore only after validated recovery and independent current authority where required. No quota, rights or authorization bypass.

All §12 gates remain mandatory. M00 documentation closure and M01 provider feasibility/rights/legal evidence precede implementation authorization under existing governance; implementation acceptance, security/privacy, capacity, accessibility, recovery, operational and owner release approvals precede external beta. Internal synthetic documentation fixtures do not establish provider feasibility. Limited beta is optional and never exempts rights or legal gates. No payment card, automatic conversion, billing or AI in beta; paid launch remains separately approved. Exact dates, budget, cohort size, support commitments and pricing remain open.

## 21. Acceptance traceability refinements (specification only)

The original PB-T01–12 expected outcomes are retained. Apply these supplemental checks without renumbering or weakening them; cross-domain checks use existing TESTING_STRATEGY, SUCCESS_METRICS and BACKGROUND_JOBS acceptance specifications rather than new PB identifiers.

| Existing scenario | Supplemental evidence |
|---|---|
| PB-T01, PB-T04–06, PB-T09 | Verify disabled B1 exclusion, five-bucket reporting, B0 independence and no unauthorized fallback or advisory output. |
| PB-T02–03 | Verify compatible completed-bar eligibility, exact predicates, honest empty vs unavailable, frozen denominator. |
| PB-T07 (supplement) | Verify quota reservation, approved recovery headroom, fail-closed watchlist limits and both separate R07 scenarios. |
| PB-T08 (supplement) | Verify rights/legal gates and guest/unverified/suspended denial, verified feedback, privacy and current authority across surfaces. |
| PB-T10 (supplement) | Verify immutable evidence, bounded corrections, lifecycle transitions, durable handoff and truthful incident status. |
| PB-T11 (supplement) | Verify free essential evidence for authorized released research; no payment requirement, no guest rights bypass. |
| PB-T12 (supplement) | Verify demand recorded without billing, automatic conversion or launch promises. |

For onboarding, measurement, email replacement, privacy fulfillment and independent privileged approval, apply the controlling existing acceptance suites in the dependencies. No test execution is claimed.

## 22. Revision disposition

v0.3.0 draft for owner review, J4.6. Original v0.2.0 and earlier versions remain unchanged. H01–H06 and PB-T01–12 preserved verbatim. Updated direct dependencies identify current reconciliation inputs; older dependencies in other artifacts remain historical and are subject to J5 precedence/index review, not automatically amended. No new hypotheses, acceptance identifiers, numerical targets, routes or launch commitments. Documentation validation only; implementation tests, provider requests, legal verification, user research and launch readiness remain unexecuted/unverified. Await owner acceptance before advancing. J4 closure is a separate decision.
