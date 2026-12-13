---
project: Seeknail
document: COMPLIANCE_POLICY
artifact: '038'
version: 0.1.0
status: draft
last_updated: 2026-12-13
dependencies:
  ADR-001: 1.0.0
  PRODUCT_SCOPE: 0.2.0
  PRODUCT_ROADMAP: 0.2.0
  DATA_PROVIDER: 0.2.0
  BRAND_GUIDELINES: 0.4.0
  SECURITY: 0.1.0
  PAGE_SPECIFICATIONS: 0.2.0
  FUNCTIONAL_REQUIREMENTS: 0.2.0
---
# Seeknail — Compliance Policy

**Find patterns, not predictions.** | seeknail.net

## 1. Authority and purpose

Internal proposed product controls for Indonesian market intelligence, not legal advice, regulatory clearance, a licence application or an assertion of exemption. Owner approval of this policy authorizes documentation only. Actual functionality, audience, distribution, remuneration, marketing and operations determine applicable obligations; labels and disclaimers alone do not. Preserve ADR-001 and approved B0 scope. Brand reconciliation is closed by owner approval; production logo assets and trademark verification remain open. M00 is in progress and M01 is unresolved.

## 2. Indonesian regulatory review boundary

The following are legal research questions for qualified Indonesian counsel, not independently verified current statutory conclusions. Review current consolidated texts, implementing rules, amendments, regulator guidance and applicability as of the intended release date. Record official sources, dates, provisions, reasoning and blocking findings in artifact 039.

| ID | Review area | Required determination |
|---|---|---|
| LR-01 | Capital markets: UU 8/1995 as amended, including UU 4/2023 (P2SK), and applicable OJK rules | Whether actual services constitute regulated investment advice or other licensed activity; implications of free and paid services, indirect remuneration, technical events and personalized delivery |
| LR-02 | Market conduct | Misleading statements, manipulation risks, conflicts, promotions and applicable restrictions on market information |
| LR-03 | Personal data: UU 27/2022 (PDP) and applicable implementing rules | Controller/processor roles, lawful bases, transparency, rights, retention, security, incident duties and cross-border transfers |
| LR-04 | Electronic systems and commerce | Applicable PSE registration, electronic-system, consumer, contracting and business registration obligations; free and paid models separately |
| LR-05 | Intellectual property and data | Provider and upstream exchange rights, branding, software and font licences, attribution and termination |
| LR-06 | Future AI and notifications | Applicable sectoral, privacy, consumer and third-party processing rules; review before activation |

A central question is the Indonesian investment adviser (Penasihat Investasi) boundary, including advice concerning purchase or sale of securities for remuneration. Do not infer that free beta, generic advice, automation, a provider API, a disclaimer or absence of human advisers establishes an exemption. Counsel must assess the complete service and any other applicable categories. No legal determination or current statutory text verification was performed for this draft. If licensing or registration is required, hold the affected activity until satisfied or an owner-approved lawful redesign is reviewed. Do not market as OJK-approved, licensed or exempt without verified applicable authority.

## 3. Product conduct rules

| ID | Mandatory internal control |
|---|---|
| CP-01 | Describe observable conditions, not prescribed transactions; no buy/sell/hold, entry/exit, stop loss, take profit, target prices or allocation advice. |
| CP-02 | No predictions, profit probabilities, guaranteed returns, suitability or proprietary composite scores; no ranking by investment desirability. |
| CP-03 | Neutral chronological discovery; preserve canonical symbol/type/id tie-breaks. Watchlists organize research, not portfolios or personalized recommendations. |
| CP-04 | Explain native measurements, rule versions, operands, units, windows, source, freshness, coverage and limitations; essential evidence free for authorized researchers. |
| CP-05 | Provider-first processing under ADR-001; no hidden financial indicator fallback or advisory provider ratings. |
| CP-06 | Written applicable data rights before collection, retention, processing or distribution for each intended purpose. Unknown means hold. |
| CP-07 | Current authorization, rights and publication status govern every response, including cached data, history and exports if ever enabled. |
| CP-08 | Future AI, alerts, screening, studies and monetization require separate approval and applicable review; disabled by default. |
| CP-09 | Truthful marketing, no manufactured urgency, fake statistics, endorsements or unverified real-time claims. |
| CP-10 | Privacy by design, least privilege, minimal telemetry and auditable restricted operations; no unnecessary financial profiling. |
| CP-11 | Immediate containment of suspected critical rights, advice, privacy or data-integrity failures; controlled restoration. |
| CP-12 | Evidence-based release gates and change review; no operator or owner waiver of legal or contractual obligations. |

## 4. Feature and language boundaries

B0: supported IDX equities, completed daily observations, Radar, Event Details, Explorer, basic subset Pulse, Watchlists, Accounts & Feedback, Data Operations, Public Info and Admin. No silent reduction of mandatory B0; escalate infeasibility for approved scope change. B1 remains conditional and disabled unless accepted. Future capabilities are not promised.

| Surface | Permitted subject to rights and validation | Prohibited |
|---|---|---|
| Radar | Lonjakan Volume; Penembusan Tertinggi/Terendah 20 Sesi; neutral chronology | Top picks, strongest buys, urgency ranking |
| Event details | Exact observed condition and complete evidence | Trade setup, expected return, actionable price targets |
| Explorer | Stored instrument metadata, authorized quotes and daily charts | Buy/sell ratings, suitability or locally invented indicators |
| Pulse | Factual supported-subset counts with denominator, missing and freshness | Claiming complete IDX coverage or treating missing as unchanged |
| Watchlists | User-selected membership and factual related events | Suggested allocations, personalized recommendations, holdings/P&L in B0 |
| Public pages | Reviewed education and labeled synthetic previews | Fake testimonials, live-looking synthetic data, promises of profits |
| Admin | Scoped operational controls and audited containment | Force-match, raw data editing, rights bypass, unreviewed rule activation |
| Conditional B1 | Verified provider crossings, breadth/movers, approved factual brief or user-defined conditions | Advisory ratings, opportunity ranking, unsolicited trade prompts |

Examples (synthetic, not market claims): “Volume pengamatan 2,10 kali rata-rata 20 sesi sebelumnya” is a descriptive statement only with validated evidence. “Saham ini siap naik, beli sekarang” is prohibited. “Penutupan melampaui tertinggi 20 sesi sebelumnya” describes a condition, not a forecast. “Data belum tersedia” must replace an unsupported value. Do not use green/red as recommendation labels. No disclaimer can cure prohibited functionality.

## 5. Provider-first and numerical integrity

ADR-001-D01–D05 govern. Equticks is intended primary provider, not yet accepted. Ordinary processing is limited to parsing, validation, verified unit conversion, formatting, counts, sums, arithmetic means, ratios, percentages, min/max, filtering, sorting, comparisons, deduplication and condition matching. Prefer verified equivalent provider values where appropriate. Label Seeknail-derived values and provenance. No independent RSI, EMA, MACD, Bollinger, ATR, recursive warm-up, proprietary scoring or predictive models in PHP, SQL, frontend, chart libraries, jobs or AI. Missing provider indicators remain unavailable or deferred.

B0 conditions require 21 compatible completed eligible daily bars, current excluded from previous 20, no skipped expected gaps or synthetic fill. EVT-001: V > 2 × prior mean; zero mean unavailable; exact comparison 20V > 2S. EVT-002: current close strictly greater than prior maximum high. EVT-003: current close strictly less than prior minimum low. Equality is not matched. Preserve all tied extrema and NUM-BASIC-v1 exact comparisons; display rounding never determines match. These are descriptive definitions, not validated trading strategies. B1 crossings require verified comparable provider observations and rights. No new rules authorized here.

The supplied provider evidence is limited; generic schemas, two observed daily bars and partial endpoint results do not establish compatible history, finality, coverage, indicator availability, quota or rights. No new live calls were made.

## 6. Data rights and distribution

Maintain a versioned rights register by dataset/field, provider/upstream owner, purpose, environment, audience, territory, channel, retention, derived-data treatment, attribution, effective/expiry dates, restrictions, evidence and reviewer. Distinguish internal feasibility, invited beta, public free beta, stable Free, paid tiers, notifications, exports, backups and AI transfers. API access and payment are not proof of redistribution rights. Free access is not a licensing exception. Do not assume derived observations are unrestricted. No scraping or fallback vendor without separate authorization.

Before each processing or publication path, verify applicable current rights and enforce deny by default. Expiry, revocation or uncertain scope suspends affected collection and publication; invalidate cached and historical access; assess contractual deletion/return, backup handling and lawful evidence preservation. Retain only authorized minimal audit metadata. Restore only after current rights are independently reconciled. Artifact 040 will define detailed rights matrix and enforcement evidence; no rights are granted by this policy.

## 7. Future AI and notifications

No product AI in beta. Future AI may retrieve authorized verified facts, explain terminology, summarize observations and compare supplied facts with limitations. No fabricated indicators, missing-data imputation, predictions, profit probabilities, recommendations or personalized investment decisions. Seeknail remains accountable for generated outputs. Require rights for model transfer and retention, privacy and legal review, approved model/budget, grounding and refusal tests, prompt-injection controls, output validation, incident response and explicit activation approval. Development agents are not product AI and must not receive production secrets, PII or unauthorized licensed data.

Conditional B1 notifications only after specific approval, consent/preferences and channel rights review. Factual user-defined condition messages must include source/session and limitations, avoid urgency and transaction calls; no market email alerts in B0. Transactional account mail remains separate. Artifact 041 will elaborate future AI controls; it does not authorize activation.

## 8. Marketing and public disclosures

Review homepage, onboarding, UI copy, methodology, social posts, SEO, screenshots, campaigns, notifications and future pricing against CP-01–12. Use approved brand identity and tagline. No unsupported claims of accuracy, real-time coverage, regulatory status, profitability or guaranteed outcomes. Clearly label synthetic previews; no fabricated testimonials or statistics. Disclose material limitations, data delay, coverage, corrections, relevant conflicts and commercial relationships where applicable. Do not imply provider or exchange endorsement. Use beginner-friendly Indonesian and retain technical evidence. Artifact 042 will draft disclaimer language for counsel review; it is not a substitute for controls.

## 9. Privacy, security and access

Apply SECURITY.md controls: verified-account research baseline pending guest policy reconciliation; public info and verification/recovery access for unverified users; no unauthorized research data. Separate admin guard/MFA, scoped permissions, masked PII, audited sensitive reveal, recent reauthentication and durable session revocation. Collect minimum necessary data; no raw PII, tokens or secrets in logs, telemetry, jobs or agent prompts. Document purposes, lawful bases, processors, transfers, retention and deletion before release. Privacy requests acknowledged as accepted, not completed until verified. Counsel determines applicable statutory deadlines and notices; do not invent or assume deadlines. Restore must respect current deletion, rights and security authority. Guest research, feedback access and watchlist capacity remain unresolved; no expansion by this policy.

## 10. Governance and change control

Proposed roles (not assigned staff): owner approves scope and release; engineering implements and supplies evidence; operations contains incidents; qualified Indonesian counsel assesses legal applicability; rights reviewer verifies written permissions; security/privacy reviewer assesses controls. A small team may combine internal roles but record accountability and obtain independent review for high-risk restoration where feasible. Owner cannot override legal/rights holds. Record decisions with feature/version, purpose, audience, data, legal/rights references, reviewer, tests, effective date, expiry, unresolved findings and PASS/HOLD/REWORK disposition. Review changes to rules, copy, ranking, personalization, markets, data providers, distribution, AI, payments and access before activation. Proposed periodic review before each release and upon material legal/contract changes; cadence and named owners remain to be approved.

## 11. Incident containment

Trigger on suspected unauthorized disclosure, misleading/advisory output, invalid evidence, compromised credentials, rights expiry or privacy breach. Stop affected processing/publication, revoke access as needed, invalidate caches, preserve authorized minimal evidence and record incident owner/time/scope. Use existing publication holds and generation fences; unavailable inputs do not automatically retract an event. No force-match or rights bypass. Investigate and correct with traceable revisions; use generic withheld notices where disclosure is restricted. Assess notification duties with counsel and applicable agreements promptly; no assumed deadline. Restore only with verified remediation, current rights, security and independent authority, tests and recorded approval. Growth targets never override containment.

## 12. Gates and current status

| Gate | Evidence required | Current status |
|---|---|---|
| M00 | Approved documentation, decision log and targeted dependency/requirements reconciliation | In progress |
| M01 | Verified B0 provider contracts/history/coverage/quota/cost, written intended-use rights, legal path reviewed and blocking findings resolved, owner acceptance | Open |
| M02 production implementation | M00 + M01 accepted, relevant rights and explicit owner authorization | Blocked |
| External alpha/beta including invited users | Applicable external rights, completed legal review with blockers resolved, B0 acceptance, security/privacy/recovery, budget/capacity/support, reviewed disclosures and owner release decision | Blocked |
| Stable Free | Continuing rights/legal compliance, accepted stability and usefulness evidence, owner approval | Future |
| Paid Pro/Plus | Separate paid rights/legal review, billing/consumer controls, approved pricing and scope; AI/studies gates where applicable | Future |

Separately authorized bounded feasibility may overlap documentation, with synthetic or expressly permitted data, approved budget and no external distribution. No production implementation or release authorization follows from document approval. Missing evidence means HOLD; optional B1 may remain disabled, mandatory B0 change requires owner approval.

## 13. Targeted reconciliation register

| ID | Obligation | Status |
|---|---|---|
| CP-RC01 | PRD/FR-016/017 verification, welcome, account privacy and homepage entry; feature matrix, journeys and metrics | Open |
| CP-RC02 | PRD/FR-026/027 admin user/configuration/incident permissions and audit; API account/admin action mappings and 409/412/428 | Open |
| CP-RC03 | Canonical instrument web route and global navbar-only search consistency | Open |
| CP-RC04 | Guest research/feedback, capacity, privacy and retention policies | Open |
| CP-RC05 | Brand v0.4.0 approval recorded; final dependency audit, production assets, trademark/font rights and accessibility | Verification open |
| CP-RC06 | Artifacts 039–042 legal checklist, licensing, AI and disclaimer; M01 evidence | Open |
| CP-RC07 | Runtime compatibility, security, recovery, release evidence and M00 audit | Open |

Preserve IA/DS/PS/WF reconciliation obligations and ADR audit A01–A04; this register is not a replacement or closure of their outstanding items. No previous file is changed.

## 14. Acceptance fixtures (proposed, unexecuted)

| ID | Scenario | Expected result |
|---|---|---|
| CP-T01 | Radar displays validated volume ratio | Native measurement and full evidence, no advice |
| CP-T02 | Copy says buy now | Reject publication |
| CP-T03 | Provider returns strong-buy rating | Do not expose or consume as product rating |
| CP-T04 | Missing RSI | Unavailable; no local fallback |
| CP-T05 | Chart plugin calculates EMA | Reject integration |
| CP-T06 | Rounded ratio equals threshold but exact condition differs | Exact server comparison governs |
| CP-T07 | Missing expected daily bar | Unavailable, no fill |
| CP-T08 | Pulse missing quote | Missing, not unchanged |
| CP-T09 | Rights only for internal tests | Block external display |
| CP-T10 | Rights expired during cached read | Deny and invalidate |
| CP-T11 | Derived-data rights unknown | Hold affected processing/publication |
| CP-T12 | Backup predates rights revocation | Reconcile before restore access |
| CP-T13 | Free beta proposed without legal review | Hold external release |
| CP-T14 | M00 approved but M01 open | Block production implementation |
| CP-T15 | M01 accepted without owner implementation authorization | Block implementation |
| CP-T16 | Invited beta without external rights | Hold release |
| CP-T17 | AI requested in beta | Disabled |
| CP-T18 | Future model transfer rights absent | Block transfer |
| CP-T19 | Future AI asked for price prediction | Refuse, no forecast |
| CP-T20 | Synthetic preview lacks label | Reject publication |
| CP-T21 | Marketing claims OJK approval without evidence | Reject claim |
| CP-T22 | Watchlist suggests personalized allocations | Reject capability |
| CP-T23 | Unverified user requests protected research | Deny under current baseline |
| CP-T24 | Privacy request accepted | Do not claim completion |
| CP-T25 | Admin attempts force-match or rights override | Deny and audit |
| CP-T26 | Critical invalidation during animation | Remove affected evidence immediately |
| CP-T27 | Optional provider crossing lacks contract | Keep disabled |
| CP-T28 | Mandatory B0 infeasible | Hold and request scope decision |
| CP-T29 | Paid tier proposed using free-only rights | Hold paid launch |
| CP-T30 | Disclaimer present but recommendation remains | Reject functionality |
| CP-T31 | Market notification sent without channel rights | Block delivery |
| CP-T32 | Incident restoration without current authority | Keep hold |

## 15. Approval and limitations

Draft for owner approval. New CP/LR identifiers, governance roles and review fixtures are proposed internal controls, not statutory requirements. Legal references are research starting points only; no current legal source verification, counsel review, provider correspondence, contract validation, application implementation or fixture execution was performed. No entity structure, licence status, registration obligation, retention period, pricing, provider subscription or release date is determined. Next artifact 039 LEGAL_REVIEW_CHECKLIST.md only after approval. Preserve previous documents and approved logo concept. Approval does not close M00/M01 or authorize external access.
