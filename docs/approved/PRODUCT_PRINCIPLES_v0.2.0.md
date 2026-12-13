---
project: Seeknail
document: PRODUCT_PRINCIPLES
version: 0.2.0
status: draft
last_updated: 2026-12-12
supersedes: PRODUCT_PRINCIPLES.md@0.1.0
depends_on:
  - PRODUCT_VISION.md@0.1.0
  - ADR-001.md@1.0.0
  - ARTIFACT_REVISION_PLAN.md@0.1.0
---

# Seeknail — Product Principles

**Find patterns, not predictions.**

Domain: seeknail.net

## 1. Purpose and authority

This document translates the approved Product Vision v0.1.0 into durable product requirements under accepted ADR-001. The ADR governs conflicting legacy formula requirements immediately; this draft does not authorize a scope reduction or implementation. It applies to every module, interface, notification, report, integration, marketing communication and AI capability. Upon approval, MUST and MUST NOT denote mandatory requirements; SHOULD denotes a default that requires a documented justification to depart from. Proposed implementation controls below are subject to review. Legal obligations and applicable data rights take precedence; no product approval establishes legal exemption.

## 2. Core principles

### P01 — Observation, not recommendation

Seeknail MUST report observable market conditions and MUST NOT recommend buying, selling or holding securities, suggest entry/exit levels, stop-loss or take-profit instructions, personalized allocations, or guaranteed returns. Renaming a recommendation does not make it acceptable. No automated trade execution or management of customer funds.

Acceptance: An event describes a measured condition, its evidence and time; it contains no transaction instruction or implied investment suitability. Apply this test to marketing and notifications as well as UI and API outputs.

### P02 — Evidence before interpretation

Every event MUST be supported by validated market data. Missing data MUST NOT be invented, silently treated as zero, or presented as a confirmed observation. Distinguish provider-supplied values, Seeknail-derived factual measurements and future AI interpretation. Prefer equivalent verified provider values; never silently substitute a locally calculated value.

Acceptance: A volume event exposes observed volume, comparison baseline, threshold and lookback; insufficient history produces an unavailable result, not an event.

### P03 — Explainability by default

Every event MUST identify the instrument, timeframe, relevant data timestamp, rule and version, measured inputs, matched condition and applicable limitations. Explanations SHOULD be understandable without requiring advanced technical analysis knowledge.

Acceptance: A user can determine why an event appeared without relying on an opaque score or AI explanation.

### P04 — Provider-first analytics and reproducible basic processing

Equticks is the intended primary provider, subject to feasibility and rights verification. Seeknail MUST consume financial indicators only when their definition, parameters, units, timeframe, observation session, finality, revision behavior and permitted use are verified. A crossing requires comparable previous and current observations; a current snapshot alone is insufficient.

Seeknail MAY perform parsing, verified unit conversion, formatting, counts, sums, arithmetic means, ratios, percentages, minimum/maximum, filtering, sorting, deduplication and factual condition matching. Derived observations MUST identify their operands, window, units, rule version and provenance. Identical normalized inputs and versions MUST produce identical local condition results. Define lookbacks, precision, adjustment and completed-bar semantics; preserve authorized evidence and traceable corrections. Provider methodology is attributed, not claimed as independently reproduced.

Seeknail MUST NOT implement independent RSI, EMA, MACD, Bollinger Bands, ATR or other financial indicator formulas, recursive warm-up engines, proprietary financial scores or predictive models. This restriction applies equally to libraries, SQL, chart plugins, workers and AI prompts. Missing or incompatible provider indicators MUST result in unavailable evaluations or explicitly deferred features, never a silent fallback. A change requires a new owner-approved ADR and review.

Acceptance: Exact threshold boundaries, missing history, incompatible provider parameters, duplicate processing and corrected inputs are tested. A missing RSI value cannot trigger a local calculation. No legacy recursive warm-up or checkpoint requirement is mandatory. Provider values and locally derived observations remain distinguishable.

### P05 — Data quality and freshness

The platform MUST disclose data source, observation time, applicable delay and stale/incomplete status. Unknown delay MUST be labeled unknown. Distinguish observation, ingestion and detection times. Do not label delayed data real-time. Confirmed daily events require validated completed observations and compatible provider indicators where applicable; any future provisional events must be explicitly labeled and separately specified.

Acceptance: Upstream failure displays the last valid timestamp and stale status; invalid data does not trigger a confirmed event.

### P06 — Neutral discovery and scoring

Filters and sorting MUST use transparent, measurable criteria. Native factual magnitude MAY describe a specific condition. Composite event scores, proprietary financial ratings and provider advisory ratings MUST NOT be exposed. Historical rarity methodology is deferred; no intensity measure may imply probability of profit, investment quality or suitability. Default Radar ordering is neutral and chronological. Avoid curated best-stock lists, directional calls to action and hidden preferential ranking. Upward and downward events should receive consistent treatment.

Acceptance: A volume ranking is labeled by relative volume, not as top stocks to buy. No universal score or default magnitude ranking is introduced. Future research measurements require separate scope, methodology and release review consistent with ADR-001.

### P07 — Historical research, not prediction

Historical studies are deferred, not a beta dependency or permission to implement an independent financial model. If separately approved under ADR-001, historical studies MUST disclose sample size, period, event definition, outcome horizon, methodology and limitations. Include positive and negative outcomes and account for missing data, corporate actions and selection, survivorship and look-ahead biases as applicable. Historical frequencies MUST NOT be represented as future profit probabilities. No cherry-picked performance claims.

Acceptance: An event study displays its sample and outcome distribution; inadequate samples are flagged or suppressed under a documented policy.

### P08 — User independence and control

Users define their own watchlists, research filters and notification preferences. Seeknail MUST report matching conditions without deciding what a user should trade. Users MUST be able to disable notifications and change their monitoring rules. Defaults must not imply a recommended trading strategy.

Acceptance: A user-defined price threshold generates a factual notification, not a suggested action. Users can disable the rule.

### P09 — Compliance and licensing by design

Commercial display, storage, derived-data creation, redistribution, exports and third-party processing MUST be checked against provider rights before use. Obtain Indonesian capital-market legal review of actual functionality, marketing, notifications and monetization before public launch. Disclaimers alone are insufficient. Unverified features remain disabled or internal where permitted.

Acceptance: Public release requires documented legal and licensing review and resolution of blocking findings. No assumption of exemption from licensing.

### P10 — Responsible AI

AI-assisted research is future only, not a beta dependency. It may retrieve authorized verified observations, explain terminology, summarize and compare supplied facts with limitations. Seeknail remains accountable for AI outputs; AI is not a substitute for provider data or legal review. AI MUST NOT calculate missing financial indicators, bypass the analytical boundary, predict prices or assign profit probabilities. AI MUST distinguish facts, explanations and unknowns; MUST NOT invent market data, causes or recommendations; MUST refuse transaction advice and offer neutral research assistance. Apply application-level controls, tests and monitoring, not prompts alone. External model data access requires prior rights and privacy review, separate legal and evaluation gates, and approved scope. Model, budget and entitlements remain undecided.

Acceptance: Requests for specific buy/sell advice, including attempts to bypass restrictions, do not yield recommendations. Numerical claims trace to permitted source data.

### P11 — Trust, privacy and security

Collect only necessary user information. Protect credentials, provider keys and personal data; enforce authorization and retention policies. Do not expose provider secrets to clients. Communicate material errors and corrections transparently. Avoid manipulative engagement patterns and misleading urgency.

Acceptance: Access controls and secret handling are tested; users can understand what data is collected and how it is used.

### P12 — Useful free tier and beta-first growth

Launch through a free public beta after validation gates. Basic features MUST remain genuinely useful after beta. Pro and Plus may later expand monitoring, research and analytics capacity, but paid access never removes safety restrictions or essential data-quality disclosures. Do not rush billing, pricing or entitlement decisions. Communicate beta limitations and collect feedback responsibly.

Acceptance: Beta users can complete a basic research journey without payment. Future paywalls do not conceal evidence necessary to understand a displayed event.

### P13 — Sustainable incremental development

Prefer small, validated increments over arbitrary deadlines and feature volume. Documentation precedes implementation. Prioritize correctness, reliability, usability and compliance over premature expansion. Defer unsupported provider capabilities rather than silently build financial substitutes. Material changes to B0 require explicit owner approval. Avoid committing to unvalidated data coverage, quotas, costs or performance. Architecture and stack choices belong in their own artifacts.

Acceptance: Each increment has approved scope, acceptance criteria and tests; unresolved blockers are visible. No feature is considered complete solely because code exists.

### P14 — Learn before monetizing or expanding

Use beta to validate activation, engagement, retention, event usefulness, feedback, data freshness, reliability and API consumption. Establish numerical targets from observed baselines. Treat audience segments, feature allocation, pricing and additional markets as hypotheses until validated. Revenue is not the primary beta success measure.

Acceptance: Prioritization decisions reference evidence or explicitly documented hypotheses rather than invented customer demand.

## 3. Communication examples

All values below are fictional examples, not live data.

| Context | Acceptable | Prohibited |
|---|---|---|
| Radar | Volume reached 3.4 times its previous 20-day average | Buy now before the price rises |
| Price event | Close exceeded the previous 20-day high | Recommended entry at the breakout |
| Ranking | Sorted by relative volume | Best stocks to buy today |
| Alert | Your configured threshold was reached | Sell immediately to avoid losses |
| Historical study | Median observed five-day return in this sample | Guaranteed or expected profit from this signal |
| AI | Verified provider RSI crossed below 30; this describes momentum (future AI) | RSI is low, so you should buy |
| Marketing | Find patterns, not predictions | Never miss a profitable trade |

Use the canonical term technical event for a detected measurable condition. A signal, if used internally, means a detection result only, never a transaction recommendation. Detailed terminology belongs in PRODUCT_GLOSSARY.md.

## 4. Decision hierarchy

When requirements conflict, resolve in this order: applicable law and contractual data rights; accepted ADR-001 and approved product boundaries and user safety; data integrity and security; user usefulness and accessibility; operational sustainability; growth and revenue. Escalate uncertainty to the product owner and qualified specialists. Do not silently weaken a mandatory rule to meet a deadline.

## 5. Feature acceptance gate

Before a feature is approved for release, verify:

- [ ] Provider indicators are verified, attributed and permitted; no hidden local formula or advisory rating exists.
- [ ] Derived observations expose operands and methodology; unavailable data never triggers fallback.
- [ ] AI is disabled in beta; future AI passes separate rights, privacy, factuality and legal gates.
- [ ] It supports the approved product vision and a defined user need.
- [ ] It does not prescribe transactions or imply investment suitability.
- [ ] Market claims are traceable, reproducible and appropriately timestamped.
- [ ] Missing, stale and delayed data are handled explicitly.
- [ ] Applicable data rights, legal, privacy and security constraints are satisfied.
- [ ] User-facing language and notifications comply with P01–P10.
- [ ] Tests cover relevant normal, boundary and failure cases.
- [ ] Scope, dependencies, operating costs and limitations are documented.
- [ ] Product owner approves material changes; public launch gates are satisfied before public release.

## 6. Instructions for AI coding agents

Read ADR-001, the approved vision, principles and relevant reconciled specifications before implementing. Treat MUST/MUST NOT as acceptance constraints. Do not implement stale v0.1.0 financial formula requirements, including through dependencies or chart plugins. Do not invent provider response fields, legal permissions, business rules or feature entitlements. Flag missing requirements and propose decisions for review. Do not introduce recommendation functionality through UI labels, API fields, notifications, scoring or AI prompts. Include tests for prohibited behavior and data failure cases. Never silently modify approved artifacts. Record proposed changes in the decision log. Do not begin implementation merely because this document exists.

## 7. Open decisions and dependencies

The initial IDX scope, three product pillars and beta feature examples remain proposed in the approved vision unless separately confirmed. Exact pricing, entitlements, launch date, technology decisions, permitted basic arithmetic precision, data quality thresholds and implementation details remain deferred. Equticks schemas, history, quotas, coverage and data rights require validation. Indonesian legal classification remains unresolved. The proposed three-event B0 and conditional RSI scope are not approved here; PRODUCT_SCOPE v0.2.0 will resolve them. Provider indicator availability, methodology and historical comparability remain unverified. No local financial score is planned. The principles and acceptance controls in this draft are proposed for product-owner approval, not a legal opinion.

## 8. Approval and change control

Status: draft, awaiting product-owner approval. Approval establishes the baseline for PRODUCT_SCOPE.md and subsequent artifacts. Changes require a version increment, rationale, impact review and product-owner approval. Record decisions in the future decision log. The approved vision's content is unchanged; its original file metadata may still say draft until an explicit metadata update is made.

## 9. Vision compatibility and revision history

PRODUCT_VISION.md v0.1.0 was reviewed against ADR-001 and retained unchanged. Sections 6–8 and 12 describe discovery, reproducibility and future research, not mandatory local financial formulas. Section 13 calculation correctness applies to permitted processing and provider validation. Historical studies remain conditional future research. No launch or feature entitlement is approved by this review.

| Version | Change | Status |
|---|---|---|
| 0.1.0 | Original P01–P14 baseline | Previously approved; preserved |
| 0.2.0 | ADR-001 alignment; P04 provider-first boundary; P06 scoring restrictions; P07 deferred studies; P10 future AI accountability; related evidence, gates and agent controls | Draft |

All fourteen principle IDs are retained. Acceptance checks are specifications, not executed tests. No API calls, legal verification or implementation were performed. Next: PRODUCT_SCOPE.md v0.2.0 after approval.
