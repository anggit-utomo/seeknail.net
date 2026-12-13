---
project: Seeknail
document: SUCCESS_METRICS
version: 0.3.0
status: draft
last_updated: '2026-12-13'
dependencies:
  M00_FINAL_DOCUMENTATION_AUDIT: 0.1.0
  PRD: 0.3.0
  FUNCTIONAL_REQUIREMENTS: 0.3.0
  FEATURE_MATRIX: 0.3.0
  USER_JOURNEYS: 0.3.0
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
  OBSERVABILITY: 0.1.0
---

# Seeknail — Success Metrics

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and authority

Define measurable product outcomes, operational guardrails and evidence for release decisions. The previous metrics version, J0, PRD/FR v0.3.0, corrected Feature Matrix and User Journeys v0.3.0 are accepted in conversation; metadata remains unchanged. ADR-001–010 and A01–04 govern within their accepted scopes. This revision is draft; M00/M01 remain open and production implementation requires both accepted plus explicit owner authorization. External release is separately gated. The approved B0 scope is EVT-001–003; EVT-004–009 are conditional B1, disabled until verified and approved. AI is future only. This draft elaborates MET-001 and UX-001 and the beta hypotheses H01–H06. It does not authorize implementation, external access or monetization. All new metric definitions and review defaults require approval. No observed baselines or numerical growth targets exist yet.

## 2. Measurement principles

Measure independent research usefulness, not trading frequency, transactions, portfolio returns or investment outcomes. Never optimize engagement at the expense of data quality, privacy, compliance or user independence. Do not use misleading urgency, recommendations or compulsive engagement mechanisms. Report negative results and uncertainty. Metrics inform decisions; they do not override P01–P14 or release gates.

## 3. North Star metric

**NS-001 — Weekly meaningful researchers (WMR).** Count distinct eligible registered users completing at least one meaningful research action in a Monday–Sunday WIB calendar week. A qualifying action is a successfully rendered valid event detail with essential evidence, or a successfully rendered instrument chart with validated market data. Repeated actions by the same user count once. Registration, landing page views, failed requests, empty results and notification opens alone do not qualify. A view is a behavioral proxy, not proof of comprehension. Pair WMR with comprehension, usefulness and reliability guardrails. Research requires a verified active account and current authority at the qualifying action. Guests and unverified or suspended accounts cannot qualify through public information or synthetic previews. Do not merge unidentified visitors into registered cohorts.

## 4. Metric dictionary — acquisition and engagement

| ID | Metric | Definition / calculation | Review |
|---|---|---|---|
| ACQ-001 | New registrations | Distinct eligible accounts successfully registered in period | Weekly |
| ACQ-002 | Registration completion | Completed registration attempts / started attempts in same attempt cohort; report abandoned and pending separately | Weekly |
| ACT-001 | Seven-day activation | Registered cohort members with first successful valid event-detail exploration within 168 hours of registration / eligible cohort members with full 168-hour observation | Weekly |
| ACT-002 | Time to first event | Median elapsed time from registration to first qualifying event detail among activated users; report activation rate alongside | Weekly |
| ENG-001 | Weekly meaningful researchers | NS-001 | Weekly |
| ENG-002 | Research depth | Median distinct valid event IDs explored per meaningful researcher per week | Weekly |
| ENG-003 | Watchlist adoption | Distinct meaningful researchers with a nonempty watchlist at week end / WMR | Weekly |
| ENG-004 | Repeat watchlist usage | Prior-week watchlist researchers who successfully view watchlist research again this week / prior-week watchlist researchers | Weekly |
| RET-001 | D7 retention | Registration cohort members with qualifying research on local calendar day 7 after registration / eligible cohort with full day 7 observed | Weekly |
| RET-002 | D30 retention | Same definition for local calendar day 30 | Monthly |
| RET-003 | Weekly return | Prior-week WMR who qualify again in current week / prior-week WMR | Weekly |

Day 0 is registration date in Asia/Jakarta. D7/D30 are exact-day measures, not rolling retention. Report optional trading-session-aligned retention separately because weekends and holidays affect daily event availability. Do not silently change definitions. Report only complete cohorts; partial periods are labeled. Guest research is prohibited; public activity is not research attribution. Eligibility exclusions must be documented and versioned, never based merely on nonverification, inactivity or failure to activate. Retain eligible unverified registrations in mature ACT-001 and retention denominators; do not retrospectively remove suspended accounts merely to improve results. Lawful deletion or missing observation must be disclosed, not silently treated as inactivity or used to improve conversion. ACT-002 remains conditional on activated users.

### 4.1 Separate verification measurement (proposed)

| ID | Metric | Definition / calculation | Review |
|---|---|---|---|
| VER-001 | Seven-day email verification | Distinct eligible registration cohort accounts first successfully verified within 168 hours of committed account creation / eligible registration cohort accounts with full 168-hour observation | Weekly |
| VER-002 | Time to first verification | Median elapsed time from committed account creation to first successful verification among VER-001 qualifying accounts; report VER-001 and sample size alongside | Weekly |

These are proposed diagnostic IDs and a proposed observation window, not approved targets or a token expiry policy. Use the same registration cohort eligibility and maturity as ACT-001. Let r be committed account creation, v first committed verification and e first successful authorized valid event detail, all UTC instants. VER-001 numerator requires 0 ≤ v−r ≤ 168h; ACT-001 numerator requires 0 ≤ e−r ≤ 168h and valid verification/current authority at the action. At identical timestamp resolution, require causal commit ordering rather than infer authorization from equality. Verification after the deadline does not restart either clock. VER-002 is median(v−r) among VER-001 successes; ACT-002 remains median(e−r) among ACT-001 activated users. Empty denominators or empty median samples are N/A. Report pending immature cohorts separately; missing instrumentation makes affected results incomplete, not zero. Do not count resend, GET, mail delivery, email replacement or repeated confirmation as first verification. No automatic authentication inferred from verification.

Illustration only: 100 eligible mature registrations, 60 verified within 168h, 30 activated within 168h, with complete measurement: VER-001 = 60/100 = 60%; ACT-001 = 30/100 = 30%, not 30/60. A first verification at hour 169 and first event at hour 170 contribute to neither numerator; subsequent valid research can qualify for WMR in its WIB week. These are synthetic arithmetic examples, not observed baselines.

## 5. Usefulness and beginner comprehension

| ID | Metric | Definition |
|---|---|---|
| VAL-001 | Event usefulness | Unique valid user-event feedback pairs rated useful / all answered usefulness pairs; latest response per pair in reporting window |
| VAL-002 | Explanation clarity | Pairs reporting unclear explanation / all answered usefulness pairs |
| VAL-003 | Suspected data error | Pairs reporting incorrect data / all answered usefulness pairs; not verified error rate |
| VAL-004 | Discovery effort | Median time to complete the same defined research task with and without Seeknail in a voluntary paired usability study; report both medians and sample size |
| UX-001-M1 | Beginner comprehension | Participants correctly answering all predefined comprehension questions / participants completing the task |
| UX-001-M2 | Non-advisory understanding | Participants correctly identifying that the event is not a buy/sell recommendation / participants answering that question |
| UX-001-M3 | Task completion | Participants independently finding event evidence and data date / participants attempting the task |

Recruit self-described Indonesian beginners voluntarily; do not infer expertise from holdings or income. Use neutral tasks, record language version, event type and assistance. Example prompts: “Apa yang terjadi pada volume perdagangan?”, “Data ini dibandingkan dengan periode apa?”, “Apakah informasi ini berarti harga pasti naik atau turun?” Expected answers for a simulated volume spike: volume exceeds the stated historical baseline; previous 20 trading sessions; no prediction or recommendation. Test simple and technical layers, freshness and missing-data states. Both layers remain free for displayed events. Report question-level results, sample size, response rate and qualitative themes; do not generalize opt-in feedback to all users. No approved pass percentage yet. Misinterpretation as advice requires investigation before expanding affected copy.

## 6. Market data and event integrity

| ID | Metric | Definition |
|---|---|---|
| DAT-001 | Coverage | Eligible instrument-session pairs with validated required daily bars / expected eligible pairs in disclosed universe |
| DAT-002 | Freshness compliance | Expected instrument-session pairs with validated data available by configured freshness deadline / all expected pairs due |
| DAT-003 | Ingestion lag | Distribution (median, p95) of ingestion timestamp minus observation timestamp for valid records; report missing separately |
| DAT-004 | Validation rejection | Rejected incoming observations / evaluated incoming observations; separate duplicates and missing records |
| EVT-M01 | Evaluation coverage | Valid matched or not_matched eligible instrument-session-rule combinations / expected combinations; distinguish insufficient history and failures |
| EVT-M02 | Event precision | Independently verified correct detected events / sampled detected events |
| EVT-M03 | Event recall | Correctly detected reference events / all reference events in independently evaluated sample |
| EVT-M04 | Evidence completeness | Displayed events with all required evidence, source, timestamps and rule version / audited displayed events |
| EVT-M05 | Correction rate | Distinct events corrected or retracted / distinct confirmed events in the same mature publication cohort |
| EVT-M06 | Correction latency | Median and p95 time from verified defect to correction/retraction visible to affected users |

Use exchange calendar, disclosed coverage, versioned eligibility and rule-specific verified input requirements (not local financial-indicator warm-up). Exclude genuinely ineligible combinations only with reason codes; missing expected data remains in denominator. Never count unavailable evaluation as no event. Freshness deadline depends on verified provider delay and exchange calendar; no assumed real-time SLA. Validate the three B0 rules using independent fixtures and sampled instrument-session evaluations including non-events, threshold boundaries, missing bars and corrections. Precision/recall measure rule correctness, not profitable trades. Report sample design, rule version and confidence limitations. Required evidence and no recommendation are hard product constraints, not acceptable error budgets.

### 6.1 API-first evaluation and provider diagnostics

Freeze a versioned expected manifest before each completed session evaluation, using the approved supported universe, calendar, active rules and eligibility policy. B0 includes EVT-001–003; B1 includes only explicitly activated rules with verified provider dependencies. Disabled and deferred rules are outside the expected manifest; missing expected inputs, pending jobs, failures and unavailable evaluations remain in it. Do not shrink the denominator retrospectively to improve coverage. A prospective suspension or material B0 scope reduction requires documented governance and disclosure; retain historical denominators. Report B0 and B1 separately and by rule, session and reason. Zero denominator is N/A. Pending periods are provisional.

| ID | Metric | Definition |
|---|---|---|
| DAT-005 | Provider response success | Schema-valid usable responses / attempted upstream requests by endpoint; report HTTP success separately, retries, timeouts and missing telemetry |
| DAT-006 | Compatible history availability | Expected B0 instrument-session pairs with 21 eligible compatible completed daily candles / expected B0 pairs |
| DAT-007 | Provider indicator availability | Expected enabled B1 instrument-session-rule combinations with verified comparable provider values for both required sessions / expected enabled B1 combinations |
| DAT-008 | Provider provenance completeness | Audited consumed provider observations with required source, identity, units, observation and receipt times, revision and applicable parameter metadata / audited consumed observations |
| EVT-M07 | Evaluation outcome breakdown | Counts of matched, not_matched, unavailable, pending and failed expected combinations, mutually exclusive at reporting cutoff |
| EVT-M08 | Evaluation latency | Median and p95 elapsed time from validated required inputs being available to committed evaluation; report missing/failed separately and end-to-end freshness via DAT-002 |

DAT-005 is not an SLA or a measure of market accuracy. DAT-007 is N/A when no B1 rule is enabled; report optional dependency verification status separately, even when disabled. Never calculate missing RSI, EMA or MACD locally to improve a metric. Verify provider methodology, parameters, units, session, finality, revisions and rights before consumption. Independent reference fixtures for B1 test condition matching on verified supplied values, not recreation of provider financial formulas. For B0 use independently checked arithmetic and historical comparisons, strict thresholds, prior 20 sessions excluding current, zero baseline unavailable, and correction cases. Precision and recall must use independent labeled samples including nonmatches; unavailable reference cases are reported separately, not silently treated as negatives. Report sample size and sampling design; no performance target is approved.

Illustration only: 100 eligible instruments × 3 enabled B0 rules = 300 expected evaluations. If 240 match or do not match, 40 are unavailable, 10 pending and 10 failed, coverage is 80%; disabled B1 contributes zero expected evaluations. A matched event is not a successful investment outcome. Report coverage of each rule separately to avoid masking failures.

## 7. Reliability and operating sustainability

| ID | Metric | Definition |
|---|---|---|
| OPS-M01 | Core journey availability | Successful scheduled synthetic core journey checks / scheduled checks due; missing checks separately flagged and not successes |
| OPS-M02 | Request failure rate | Failed eligible service requests / eligible requests; separate client errors and server errors |
| OPS-M03 | Response latency | p50/p95/p99 successful core API latency by route; failures and timeouts separately |
| OPS-M04 | Job completion | Required scheduled jobs completed by deadline / required jobs due; retry attempts not separate successes |
| OPS-M05 | Quota utilization | Provider-counted consumption / verified quota for each applicable window; uncapped or unknown shown separately |
| OPS-M06 | Quota headroom | Verified quota minus consumption, by window; report reset time if known |
| CST-001 | Monthly operating spend | Actual IDR operating expenses, separated into provider, licensing, infrastructure, support and other categories |
| CST-002 | Cost per meaningful researcher | Monthly operating spend / distinct monthly meaningful researchers; not sum of weekly counts |
| CST-003 | Budget utilization | Actual spend / approved monthly budget; unavailable until budget approved |
| CST-004 | Upstream request volume | Provider-counted requests by endpoint and quota window; retries tracked |

Report quota utilization and headroom per verified applicable window; unknown quota is N/A, not unlimited. Distinguish provider-counted requests from local attempts; track retries and ambiguous outcomes without assuming refunds. Report endpoint-level B0/B1 usage, approved reservations and capacity pressure. A 502 is an observed failure, not proof of permanent endpoint unavailability. Optional requests may be paused under approved controls; do not silently reduce B0 coverage. Track provider and licensing spend separately from infrastructure and support; no savings from ADR-001 are assumed.

Track cash spend separately from founder time and noncash costs. Include taxes and exchange-rate assumptions when applicable. Shared ingestion is conditional on rights and provider feasibility. Set capacity and budget thresholds only after actual validation. Pause expansion if safe capacity is exceeded. Zero denominators yield N/A, not zero or infinity.

## 8. Trust, compliance and feedback

| ID | Metric | Definition |
|---|---|---|
| TRU-001 | Recommendation leakage | Count confirmed incidents of explicit or implied prohibited advice across audited surfaces; target zero |
| TRU-002 | Data rights violations | Count confirmed unauthorized display, storage or distribution incidents; target zero |
| TRU-003 | Critical unresolved incidents | Count open critical security, privacy, compliance or data integrity incidents |
| TRU-004 | Feedback resolution | Resolved actionable issues / actionable issues in a defined mature intake cohort; report open backlog and severity |
| TRU-005 | Incident containment time | Elapsed time from detection to containment, by severity |

Zero observed incidents does not establish compliance. Report audit coverage and unresolved findings. Confirmed prohibited output or unauthorized data requires containment, investigation and owner review; growth cannot compensate. Legal and licensing evidence is a separate release gate. Feedback must not solicit trading returns.

Additional trust diagnostics:

| ID | Metric | Definition |
|---|---|---|
| TRU-006 | Prohibited processing incidents | Confirmed independent financial indicator, proprietary scoring, prediction or hidden fallback incidents; target zero |
| TRU-007 | Essential evidence access violations | Confirmed cases of required evidence or disclosures blocked by entitlement for visible events; target zero |

Audit provider advisory ratings, chart plugins, workers, SQL and output templates as applicable. A zero count without audit coverage is not proof of safety. Contain affected output and investigate confirmed violations.

## 9. Future monetization metrics (deferred)

During free beta, measure voluntary feature interest (distinct respondents selecting feature / respondents to that survey), interviews and willingness-to-pay research separately. Interest is not conversion. No payment collection or automatic conversion. After separately approved paid launch: track paid conversion (eligible free cohort upgrading within defined window / eligible cohort), MRR (normalized recurring subscription revenue net of discounts, excluding one-off fees and taxes), paid churn (starting paid accounts lost / starting paid accounts), and contribution margin (revenue less attributable variable costs). Define billing cohorts, refunds and accounting rules before use. No pricing or conversion target approved.

### 9.1 Future AI research measurement (not beta)

Candidate metrics, disabled until separately approved AI research launch: AI-M01 grounded factual claim rate (supported audited claims / audited factual claims); AI-M02 prohibited output incidents (confirmed advice, predictions, invented indicators or personalized decisions; target zero); AI-M03 unauthorized transfer incidents (target zero); AI-M04 actual AI cost per completed research request (include failed attempts in spend, report separately); AI-M05 AI budget utilization (actual spend / approved AI budget); AI-M06 refusal correctness (appropriate refusals / independently labeled requests requiring refusal). Report audit sampling, uncertainty, missing telemetry and model/prompt versions. No AI provider, model, budget, target or transfer permission is approved. No AI metrics enter beta success denominators. Seeknail remains accountable; legal, privacy, licensing and evaluation gates precede activation.

## 10. Instrumentation contract — conceptual

| Event | Trigger | Minimal attributes |
|---|---|---|
| registration_started | Registration attempt begins | attempt_id |
| registration_completed | Account successfully created | pseudonymous_user_id, attempt_id |
| event_detail_viewed | Valid evidence rendered successfully | event_id, rule_version, language, evidence_rendered |
| instrument_viewed | Valid chart rendered successfully | instrument_id, timeframe, data_valid |
| watchlist_updated | Successful user change | action, item_count |
| watchlist_viewed | Valid watchlist research rendered | item_count, research_rendered |
| feedback_submitted | Accepted feedback | category, optional event_id |
| feature_interest_submitted | Voluntary survey accepted | survey_version, selected_feature_ids |

Operational telemetry is separate from user analytics. Proposed records: provider_request_attempt (endpoint, outcome, latency, quota window, attempt ID); observation_validation (source, instrument/session, reason, revision); evaluation_completed (manifest ID, rule/version, instrument/session, outcome, reason, input lineage); publication_changed (event ID, revision, state, timestamps). Store operational evidence only within authorized retention and access boundaries; do not log raw provider payloads or secrets in telemetry. Pending and failed evaluations must be observable even without a completion event. Exact schemas remain for engineering specifications.

Common fields: unique telemetry_event_id, schema_version, occurred_at UTC, received_at UTC, environment, pseudonymous_user_id where permitted. Server confirms successful actions where possible; client rendering evidence is not proof of reading. Deduplicate by event ID; handle late arrivals with versioned reporting and documented cutoff. Exclude internal, test, bot and duplicate traffic via documented rules. Never log API keys, raw feedback text, brokerage credentials, holdings or unnecessary personal information in analytics. Separate feedback storage, consent and access. Define lawful basis, retention, deletion, access and security before collection. No fingerprinting or cross-site tracking. Telemetry outage must be visible as missing measurement, not zero activity.

### 10.1 Verification and current authority

Proposed event `email_verification_completed`: emitted from first committed verification transition only, with approved pseudonymous_user_id and common event fields; occurred_at is commit time, not email send, click or receipt time. Deduplicate logically by account and first verification transition, including replay after ambiguous commit; no raw address, token, link, session ID or mail content. Registration completion remains account creation. Correlate only through approved pseudonymous identity, with no fingerprinting or cross-site tracking. Durable verification and welcome intent are atomic; SMTP delivery is operational, not verification or activation evidence. Telemetry cannot authorize research or substitute for durable state. Capture valid rendering only when current authority permits; suppress synthetic previews, failed renders, revoked sessions and unauthorized outputs. Feedback telemetry only for accepted verified-active submissions; optional contact consent separate. Watchlist telemetry only after authorized committed mutation or valid research render; no private list content. No new endpoint or schema selected.

Use restricted durable audit for administrator reveal, approval, containment, privacy fulfillment and session revocation; do not copy sensitive records into product analytics. Mask by default; separate permission, recent authentication, justification and audit for reveal. No high-risk action without independent approval; protective containment remains distinct. No telemetry labels containing actor, instrument, session or event IDs in routine operational metrics; bounded labels per OBSERVABILITY and ADR-010. Restricted evidence and approved pseudonymous product analytics are separate. Privacy requests require identity verification and truthful durable status; enqueue is not fulfillment. Apply lawful purpose, access, deletion, backup and independent current recovery authority; exact retention periods and processor approvals remain open. No collection until applicable privacy, rights and release gates are satisfied.

## 11. Reporting and target setting

Use WIB calendar periods and UTC storage. Publish numerator, denominator, period, cohort, metric version, exclusions, missingness and source for each rate. For small samples report counts and avoid overinterpretation; suppress privacy-sensitive breakdowns. Do not compare incomplete periods to complete ones. Establish baselines during authorized limited/public beta, review representative trading sessions and cohort maturity, then propose numeric targets with rationale, owner and review date. No arbitrary registration, retention or revenue target. Hard constraints remain mandatory regardless of baselines.

Proposed cadence: operational checks continuously while running; critical incidents immediately; weekly product and feedback review; monthly learning and cost review when evidence exists. Dashboard sections: acquisition, WMR and cohorts, usefulness/comprehension, data/event integrity, reliability/quota/cost, trust and open issues. Display actuals, baseline, approved target or TBD, trend, sample size and status. No fabricated dashboard data in production.

## 12. Hypothesis traceability and decisions

| Hypothesis | Evidence | Possible decision |
|---|---|---|
| H01 discovery effort | ACT-001, VAL-004, interviews | Improve Radar discovery |
| H02 understandable evidence | VAL-001/002, UX-001-M1/M2/M3 | Rewrite explanations or improve evidence |
| H03 recurring value | NS-001, RET-001/002/003 | Refine daily research experience |
| H04 watchlist usefulness | ENG-003/004, interviews | Improve monitoring workflow |
| H05 sustainability | DAT, OPS, CST metrics | Adjust capacity, coverage or budget |
| H06 advanced demand | Voluntary interest and interviews | Prioritize future features, not automatic paid launch |

Record each review with evidence period, metric versions, findings, uncertainty, decision, owner and follow-up. Feature changes require scope governance. Do not optimize isolated metrics or infer causation from correlations.

## 13. Release decision gates

Internal alpha: independent rule fixtures, data validation, failure handling and authorized test data; no external access implied. Limited/public beta: approved B0 acceptance, verified provider rights and legal review, security/privacy, capacity, functioning measurement and incident handling, owner approval. Beta exit: mature cohort evidence, beginner comprehension, recurring usefulness, sustainable costs, reliable data and no unresolved blocking issues; owner decision to continue, refine, pause or transition to stable Free. Monetization: separate BUSINESS_MODEL gates and paid-use rights, validated demand/pricing, billing readiness and owner approval. No metric alone authorizes any release.

## 14. Acceptance scenarios (specification only)

| ID | Scenario | Expected outcome |
|---|---|---|
| SM-T01 | Same user views several valid events in a week | One WMR |
| SM-T02 | Failed or empty event detail | No activation credit |
| SM-T03 | Registration cohort has not matured | Exclude from mature denominator; disclose pending |
| SM-T04 | Six optional rules disabled | No B1 expected evaluations; DAT-007 N/A |
| SM-T05 | Core history missing | Expected combination retained; unavailable |
| SM-T06 | Pending or failed evaluation | Not a valid evaluation or negative match |
| SM-T07 | Valid strict threshold equality | not_matched, counts as valid evaluation |
| SM-T08 | Provider indicator missing | No local fallback; enabled rule unavailable |
| SM-T09 | Provider quota unknown | N/A; no assumption of unlimited capacity |
| SM-T10 | Telemetry outage | Missing measurement disclosed, not zero activity |
| SM-T11 | Essential evidence blocked for free user | Trust violation investigated |
| SM-T12 | AI not released | AI metrics excluded from beta |
| SM-T13 | No observed incidents but no audit | No claim of compliance |
| SM-T14 | Growth strong but licensing unresolved | Release remains blocked |

| SM-T15 | Eligible mature cohort includes unverified accounts | Retain denominator; no verification or activation credit without qualifying action |
| SM-T16 | First verification at hour 169; first event at hour 170 | Neither seven-day numerator; later valid WMR possible |
| SM-T17 | First verification at hour 168; repeated confirmation | One verification; no clock reset or duplicate welcome intent |
| SM-T18 | Guest synthetic preview or revoked session render | No qualifying research credit |
| SM-T19 | Verification telemetry missing or duplicate | Disclose missingness; deduplicate first transition; no invented zero |
| SM-T20 | Unapproved watchlist limits or ineligible feedback | No successful mutation/submission telemetry |
| SM-T21 | Privacy request queued or admin approval absent | No fulfillment claim or high-risk action success; restricted audit |
| SM-T22 | Mature D7/D30 cohort includes eligible unverified accounts | Preserve exact-day denominators and qualifying research definition |
| SM-T23 | Email replacement or welcome mail delivery | No new registration or first-verification credit |

All SM-T01–23 are NOT_RUN; document checks are not application tests.

## 15. Decisions and approval

Accepted baseline definitions remain unchanged. Proposed additions: VER-001/002, first-verification event, explicit missingness and authority handling, SM-T15–23. No new approved targets, endpoints, pricing, capacity limits or retention periods. Guest research is resolved by J0; public analytics attribution remains subject to privacy approval. All R01–14, RR-R01–07, CP-RC01–07, IA/DS/PS/WF obligations and A01–04 remain tracked; no downstream document amended. J3 interface contracts, J4 domain reconciliation, J5 index and J6 closure audit remain pending. M01 provider/legal/licensing, runtime compatibility, security, recovery, capacity and accessibility evidence remain open. No application implementation, provisioning, live API calls, legal review or executed tests. Await owner approval; do not start J3 automatically.

## 16. Revision history

v0.2.0 preserves all original metric identifiers and definitions except explicit API-first clarifications; updates dependencies and three-event B0 scope; adds DAT-005–008, EVT-M07–08, TRU-006–007 and deferred AI-M01–06; specifies manifest denominators, operational telemetry and 14 acceptance scenarios. New metrics and definitions are proposed for owner approval. No observed baselines, numerical growth targets, budget, legal clearance, live API verification or executed acceptance tests. Original v0.1.0 preserved. Artifact 026 remains paused. Approval recorded in conversation; draft metadata is retained.


v0.3.0: preserves prior metric and acceptance rows, adds separate verification diagnostics and policy traceability; draft pending owner approval. Historical v0.2.0 and v0.1.0 unchanged.

## 17. J0 policy traceability

| Policy | Exact approved direction | Measurement consequence | Audit references |
|---|---|---|---|
| J0-P01 | Canonical instrument web route `/instruments/{instrument_id}` | Canonical route template only; no raw URL labels; SM-T18 | API_DESIGN §15 older `/explore/{instrument_id}`; IA-RC03, PS-RC01; R01 |
| J0-P02 | Require email verification before research | WMR and activation require authorized verified research; SM-T15/18 | SECURITY §4; API §11; IA § access policy; PRD/FR-016; R02 |
| J0-P03 | Guest access limited to public information and synthetic previews | Synthetic previews excluded; SM-T18 | IA-RC06; CP-RC04; R06 |
| J0-P04 | Guest feedback: registered users only | No anonymous feedback; P07 narrows P04; SM-T20 | FR-018; PUBLIC_BETA_STRATEGY §7; R06 |
| J0-P05 | Defer numeric watchlist limits until capacity evidence | ENG-003/004 not capacity entitlement; SM-T20 | FR-014; API §13; R06 |
| J0-P06 | Defer exact privacy and retention periods to legal review | No indefinite analytics retention; SM-T21 | FR-017; SECURITY §12; LEGAL_REVIEW_CHECKLIST; R06/R11 |
| J0-P07 | Feedback eligible only for verified accounts | VAL and feedback only accepted verified-active submissions; SM-T20 | FR-018; CP-RC04; R06 |
| J0-P08 | Post-login and post-verification homepage or safe authorized return | Homepage/safe return not qualifying research; SM-T18 | FR-016; ADR-008; API §11; R02/R05 |
| J0-P09 | One logical welcome email after verification | Welcome intent/delivery distinct from verification; SM-T17/23 | API §11; SECURITY §4; R02 |
| J0-P10 | Recent authentication; verify new email before replacing old address | Replacement not first verification; SM-T23 | SECURITY §§4–5; PS-R09; R04 |
| J0-P11 | View and revoke own sessions; support logout from other devices | Revoked sessions cannot qualify; SM-T18 | SECURITY §5; PS-R10; PS-RC03; R04 |
| J0-P12 | Suspended accounts blocked from research; safe restricted privacy request channel retained | Restricted privacy channel not research; SM-T18/21 | SECURITY §§4–6; FR-017; R02/R03 |
| J0-P13 | Granular administrator permissions, deny by default | Restricted audit separate from product metrics; SM-T21 | SECURITY §6; API §12; PRD/FR-026/027; R03 |
| J0-P14 | Masked by default; separately authorized, justified and audited sensitive reveal | No sensitive reveal content in analytics; SM-T21 | SECURITY §6; API §12; PS-RC04; R03/R04 |
| J0-P15 | Independent approval for high-risk privileged changes; no self-escalation | No success credit for unauthorized high-risk change; SM-T21 | SECURITY §6; API §12; ADR-007; R03 |
| J0-P16 | Activation 168 hours from account creation; measure verification separately | VER-001/002 separate; ACT-001/002 and mature retention preserved; SM-T15–17/22 | SUCCESS_METRICS §4 ACT-001 and registration_completed; R02/R05 |
| J0-P17 | Durable privacy request, status tracking and reviewed fulfillment | Pending request not completed; SM-T21 | API §11; FR-017; PS-R11; R02/R04 |
| J0-P18 | Require verified protective watchlist limits before activation | No successful mutation before verified limits; SM-T20 | FR-014; API §13; R06 |
