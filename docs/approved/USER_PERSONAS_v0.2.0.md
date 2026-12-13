---
project: Seeknail
document: USER_PERSONAS
version: 0.2.0
status: draft
last_updated: 2026-12-12
depends_on:
  - ADR-001.md@1.0.0
  - PRODUCT_PRINCIPLES.md@0.2.0
  - PRODUCT_GLOSSARY.md@0.2.0
  - BRAND_GUIDELINES.md@0.2.0
  - PRODUCT_ROADMAP.md@0.2.0
  - PRODUCT_VISION.md@0.1.0
  - PRODUCT_SCOPE.md@0.2.0
  - BUSINESS_MODEL.md@0.2.0
  - PUBLIC_BETA_STRATEGY.md@0.2.0
  - FEATURE_MATRIX.md@0.2.0
  - SUCCESS_METRICS.md@0.2.0
  - PRD.md@0.2.0
---

# Seeknail — User Personas

**Find patterns, not predictions.**

Domain: seeknail.net

## 1. Purpose and evidence status

Define provisional behavioral personas for the initial supported IDX equity market. Use these to prioritize user journeys, interface language, usability tests and beta recruitment. All personas, scenarios and sample statements are hypotheses, not interview findings or demographic statistics. Names are illustrative archetypes, not real customers. No age, income, gender, portfolio size or willingness to pay is assumed. A user may fit several personas or change over time. Persona labels are internal research tools, not account classifications or investment suitability profiles.

ADR-001 and the approved PRD, scope, principles and feature matrix remain authoritative. B0 comprises EVT-001–003 only; provider indicators and provider breadth/movers are conditional B1. No independent financial indicator calculation, proprietary scoring or AI research is required or permitted in beta. Persona needs are not evidence of provider feasibility. Personas do not expand B0, authorize coding or establish legal exemption.

## 2. Audience and prioritization

| ID | Persona | Primary job | Proposed priority |
|---|---|---|---|
| PER-001 | The Beginner Learner | Understand an observed market condition | Primary design audience |
| PER-002 | The Independent Market Scanner | Discover measurable conditions without manually opening many charts | Primary core-value audience |
| PER-003 | The Watchlist Monitor | Review changes in self-selected instruments | Secondary beta audience |
| PER-004 | The Evidence-Oriented Researcher | Verify measurements, rules and historical context | Secondary beta audience |
| PER-005 | The Advanced Custom Researcher | Define repeatable research and monitoring workflows | Future discovery audience |

Primary means prioritize comprehension and the core Radar journey, not exclude other users. Secondary personas must still be served by approved B0 functionality. PER-005 can use B0 but its advanced needs do not justify accelerating Pro or Plus. No priority is based on assumed wealth or trading frequency.

## 3. PER-001 — The Beginner Learner (Pemula yang sedang belajar)

**Hypothesis:** Knows basic stock terminology but may not understand candles, RSI, volume ratios or the difference between a detected condition and a forecast. May encounter Seeknail through educational content or a community. Device, experience and acquisition channel are to be validated.

**Job to be done:** When I encounter an unfamiliar market condition, help me understand what happened and why it was detected, so I can learn without relying on someone else's transaction recommendation.

**Potential frustrations:** unexplained acronyms, English-heavy interfaces, charts without context, contradictory claims, confusing missing-data states, and interpreting green/red as instructions.

**B0 journey:** Open Market Radar; choose an event; read Ringkasan; inspect Detail teknikal; locate the date, comparison period and source; optionally explore the stock chart or glossary. Account access follows the approved PRD; guest research remains undecided.

**Requirements:** PRD-001–006, PRD-019–021, PRD-030; UX-001. Both explanation layers remain accessible without payment. Explain terms in context, use short Indonesian sentences, show units and dates, and avoid predictions or implied transaction advice. No prerequisite technical knowledge for the summary.

**Success evidence:** ACT-001, VAL-002, UX-001-M1/M2/M3; participant can describe the observed condition, identify its comparison period, locate evidence and explain that it does not recommend a transaction. Observe unassisted task completion before offering help.

**Research questions:** Which words are confusing? Does the summary convey the comparison accurately? Does the participant interpret an event as a buy/sell instruction? Can they distinguish missing data from no matching event?

## 4. PER-002 — The Independent Market Scanner (Peneliti pasar mandiri)

**Hypothesis:** Already reviews charts and indicators, but manually scanning instruments is time-consuming. Wants a consistent way to narrow a research universe without being told which stock to trade.

**Job to be done:** When reviewing the market after a trading session, show me instruments matching transparent technical conditions so I can decide what to investigate independently.

**Potential frustrations:** fragmented information, repeated chart checks, inconsistent indicator calculations, unclear coverage and stale results presented as current.

**B0 journey:** Open Radar; filter by event type, symbol or date; inspect evidence; open Stock Explorer; use Market Pulse for context. A neutral default order and explicit filter criteria are required. No ranked investment picks.

**Requirements:** PRD-001–008, PRD-010–011, PRD-022–025 (B0); PRD-009/012/013 only if separately enabled in B1. Basic Pulse describes the supported subset, not all IDX. Display completed daily events only; show source, timestamp, rule version, coverage and limitations. Upward and downward conditions receive neutral treatment.

**Success evidence:** NS-001, ACT-001, VAL-001/004, RET-001/002/003. Compare time and accuracy of a defined discovery task against the participant's existing workflow; do not infer financial benefit.

**Research questions:** Which of the three B0 events (volume spike, high breakout, low breakdown) are useful? Which filters reduce effort? How does the participant check whether an event is current and correct? Is daily frequency sufficient for research?

## 5. PER-003 — The Watchlist Monitor (Pemantau saham pilihan sendiri)

**Hypothesis:** Has a self-selected list of instruments and wants to review observed conditions without manually searching each symbol every time. May be a beginner or experienced researcher.

**Job to be done:** When I return to Seeknail, help me see which instruments on my own list have new or previously detected conditions, so I can review them efficiently.

**Potential frustrations:** repetitive searches, unclear watchlist status, duplicate events, inability to distinguish no event from unavailable evaluation, and unwanted notifications.

**B0 journey:** Authenticate; search supported instruments; add/remove symbols; return to the watchlist; inspect associated events and freshness. No recommended default stocks. Empty list and unavailable data have distinct explanations.

**Requirements:** PRD-007–008, PRD-010, PRD-014–018, PRD-024–025, PRD-028. Personal data is access-controlled. Limits are transparent and TBD. Watchlist monitoring does not imply push notifications, live data or trade execution.

**Success evidence:** ENG-003/004, NS-001, VAL-001, RET-003. Verify the participant can manage their list and correctly interpret associated event states. Watchlist views alone do not automatically qualify as WMR.

**Future hypothesis:** Saved filters, custom alerts and optional delivery channels may help; validate demand before implementation. Saved filters and basic notifications may be separately approved as free B1 enhancements; advanced alerts remain future. Telegram is optional, not a default requirement.

## 6. PER-004 — The Evidence-Oriented Researcher (Peneliti berbasis data)

**Hypothesis:** Wants to inspect underlying calculations, data provenance and limitations, whether for personal learning or independent research. May already understand technical indicators.

**Job to be done:** When I inspect a technical event, provide enough evidence and methodology to verify why it was detected and understand the limitations of the available data.

**Potential frustrations:** opaque scores, missing timestamps, unspecified lookbacks, inconsistent adjustment conventions, silent corrections and unsupported causal claims.

**B0 journey:** Open event details; inspect rule/version, measured inputs, threshold, lookback, timestamps and source; review validated chart and factual comparison inputs; inspect provider indicators only if separately enabled in B1; consult methodology; report suspected errors. If a record is corrected or retracted, inspect the revised status and explanation.

**Requirements:** PRD-004–008, PRD-010, PRD-019–025 (B0); PRD-009 conditional B1 only. Distinguish provider observations from Seeknail-derived comparisons; disclose operands, units, window and provenance. Essential evidence and corrections are available to all users who can access the event. Historical event studies and bulk exports are future features, not B0 entitlements. Data access is limited by rights and verified availability.

**Success evidence:** VAL-001/003, UX-001-M3, EVT-M04/M05/M06; participant can locate and reproduce a permitted basic comparison using authorized evidence and identify limitations. Technical accuracy is separately validated against independent reference fixtures, not inferred from satisfaction.

## 7. PER-005 — The Advanced Custom Researcher (Peneliti dengan kebutuhan khusus)

**Hypothesis:** Uses repeatable research conditions and may want advanced filters, screeners, monitoring, multiple timeframes or historical event analytics. Willingness to pay is unknown.

**Job to be done:** When I repeat a research workflow, let me define and reuse measurable conditions and investigate historical observations without prescribing transactions.

**B0 journey:** Use the existing Radar filters, event evidence and watchlists; optionally submit a feature request or participate in a voluntary interest survey. Do not promise unavailable features.

**Future candidates:** Pro custom screening, advanced event library, custom alerts, multiple timeframes and comparison; Plus historical studies (separate methodology approval), advanced analytics, future AI-assisted research and automation. AI remains outside beta, grounded in authorized verified facts only; no missing indicator substitution, predictions or advice. Separate rights, privacy, evaluation and budget gates apply. Exact entitlements follow FEATURE_MATRIX and separate approval. No predictive scores, trade instructions, automated execution or unlicensed exports.

**Success evidence during beta:** Qualitative workflow interviews and voluntary feature interest; distinguish stated interest, actual usage of a prototype and willingness to pay. No revenue or conversion targets before baseline. Future implementation requires demand, feasibility, rights, cost and legal review.

## 8. Shared needs and product mapping

| Need | Primary personas | B0 capability |
|---|---|---|
| Discover observable conditions | PER-001/002 | Market Radar |
| Understand what happened | All | Ringkasan and glossary |
| Verify why it was detected | All, especially PER-004 | Detail teknikal and methodology |
| Investigate a symbol | All | Stock Explorer |
| Understand market context | PER-001/002/004 | Market Pulse |
| Monitor chosen symbols | PER-003/005 | Watchlists |
| Report incorrect or unclear information | All | Feedback and corrections |
| Reuse custom conditions | PER-005 | Future; existing basic filters only in B0 |

All personas require truthful freshness and coverage, accessible interfaces, privacy, security and neutral wording. No persona is entitled to better data correctness or essential evidence by paying.

## 9. Language and comprehension design

English remains canonical for engineering. Beginner-friendly Indonesian explanations are mandatory under UX-001; final full-interface language strategy remains open. Prefer two layers without hiding essential caveats. Examples below are simulated, not current market observations.

| Event | Suggested Ringkasan |
|---|---|
| Volume spike (B0) | Volume perdagangan mencapai 3,4 kali rata-rata 20 sesi perdagangan sebelumnya. |
| High breakout (B0) | Harga penutupan melewati harga tertinggi dalam 20 sesi perdagangan sebelumnya. |
| Low breakdown (B0) | Harga penutupan turun di bawah harga terendah dalam 20 sesi perdagangan sebelumnya. |
| RSI lower crossing (conditional B1) | Indikator RSI turun melewati angka 30. RSI mengukur perubahan harga; angka ini tidak memastikan harga akan berbalik naik. |
| RSI upper crossing (conditional B1) | Indikator RSI naik melewati angka 70. Kondisi ini tidak memastikan harga akan berbalik turun. |

RSI examples are conditional educational copy, not B0 availability promises; verify comparable previous/current provider observations before displaying crossings. No local indicator fallback. Use precise units consistent with verified provider data; do not assume shares versus lots. Explain trading sessions versus calendar days. Avoid 'saham murah', 'waktunya beli', 'peluang cuan', 'pasti naik' and equivalent implied advice. Do not use color alone. Missing data: 'Data belum cukup untuk memeriksa kondisi ini.' Partial coverage: 'Sebagian saham belum dapat diperiksa. Hasil ini belum mencakup seluruh daftar saham yang dipantau.' Review translations with native Indonesian participants and legal counsel where applicable.

## 10. Non-target use cases and internal actors

Users seeking stock picks, guaranteed returns, personalized allocation, entry/exit instructions, broker execution or high-frequency real-time trading are not target use cases. Do not shame or exclude people based on identity; redirect unsupported requests to factual research capabilities. Do not collect financial suitability profiles to assign personas.

Administrator and background system are PRD actors, not customer personas. Their operational journeys belong in USER_JOURNEYS and functional requirements. Visitors can read public information; guest research access remains undecided.

## 11. Validation plan

Recruit voluntarily across self-reported experience and research habits, including Indonesian beginners and experienced users. Avoid recruitment based solely on existing technical communities. Proposed initial qualitative round: 3–5 participants per primary persona, with secondary participants as capacity permits; overlap is acceptable and recorded. This is a planning suggestion, not a representative sample or release target. External access requires the approved legal/data/operational gates; before then use synthetic or authorized mockups only.

Ask participants to describe their current research workflow, recent difficulties and terminology in their own words before showing Seeknail. Avoid leading questions about profits or premium features. Observe tasks: locate a volume event; explain its meaning; find the comparison period/source/date; distinguish no match from unavailable data and disabled optional capabilities; identify provider versus derived evidence; add/remove a chosen symbol; report a suspected error. For advanced users, discuss repeatable workflows without promising implementation.

Record task success (unassisted, assisted, unsuccessful), time, confusion points, non-advisory understanding, and voluntary feedback. Use approved ACT, VAL, UX, ENG and RET definitions from SUCCESS_METRICS. Report sample sizes, recruitment bias, missing responses and uncertainty. Do not equate comprehension quiz scores with legal compliance. Material misunderstanding of events as advice requires investigation and correction before release/expansion.

Obtain appropriate consent, minimize identifiers, avoid brokerage credentials, holdings, income and private financial details. Store research notes separately from telemetry, restrict access, redact quotations and follow reviewed retention/deletion policies. No fabricated testimonials. Review feedback weekly and product learning monthly when sufficient evidence exists. Revise or retire personas with evidence and owner approval.

## 12. Decisions and open questions

Proposed: five behavioral personas; beginner learner and independent scanner as primary design audiences; two-layer explanations for all; qualitative recruitment and task testing. Deferred: actual segment sizes, devices, acquisition mix, guest access, numerical targets, pricing, exact limits and willingness to pay. No actual interviews, usability tests, market research, live API validation or legal verification performed. Provider schemas, coverage, rights, costs and regulatory classification remain blockers for external beta. Previous approved artifacts are unchanged.

## 13. Traceability and next steps

USER_JOURNEYS.md should map each persona to B0 journeys, actors, entry points, success outcomes, alternate/error states, PRD/feature IDs and acceptance evidence. FUNCTIONAL_REQUIREMENTS.md specifies behavior; NON_FUNCTIONAL_REQUIREMENTS.md specifies quality constraints. Do not introduce new B0 features from persona hypotheses without versioned scope approval. Approval of this document establishes a research and design baseline, not proof of user demand or authorization to implement or release.

## 14. Compatibility review and revision record

v0.2.0 retains all five persona IDs, jobs, priorities, behavioral hypotheses, research ethics and proposed recruitment size. Corrects five-event reference, B0 journey and PRD mappings, conditional indicator examples, supported-subset Pulse, provenance and future AI boundaries. No new persona, entitlement, user segment or feature is approved by this revision. Source basis: USER_PERSONAS v0.1.0, ADR-001, ARTIFACT_REVISION_PLAN, revised PRODUCT_SCOPE, PRD, BUSINESS_MODEL, PUBLIC_BETA_STRATEGY, FEATURE_MATRIX and SUCCESS_METRICS. Original preserved. No interviews, live API tests, legal review or implementation performed.

### Proposed review fixtures (not executed)

| ID | Scenario | Expected outcome |
|---|---|---|
| PER-T01 | Beginner explores volume event | Can locate summary, evidence, date and non-advisory meaning |
| PER-T02 | Scanner uses B0 with stats/breadth/movers disabled | Core Radar and supported-subset Pulse journey remains independent |
| PER-T03 | Watchlist has missing expected evaluation | Distinguishes unavailable from valid nonmatch |
| PER-T04 | Evidence researcher checks a core event | Identifies provider inputs and reproduces basic comparison, without financial indicator engine |
| PER-T05 | Advanced researcher requests AI during beta | Future interest recorded voluntarily; no AI capability promised |
| PER-T06 | Optional provider indicator absent | No local fallback or implied availability in persona journey |

Draft v0.2.0 — awaiting product-owner approval. Next: USER_JOURNEYS.md compatibility review. Artifact 026 remains paused. Approval does not authorize implementation or external release.
