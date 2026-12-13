---
project: Seeknail
document: BUSINESS_MODEL
version: 0.2.0
status: draft
last_updated: 2026-12-12
depends_on:
  - ADR-001.md@1.0.0
  - PRODUCT_VISION.md@0.1.0
  - PRODUCT_PRINCIPLES.md@0.2.0
  - PRODUCT_SCOPE.md@0.2.0
  - PRODUCT_GLOSSARY.md@0.2.0
  - BRAND_GUIDELINES.md@0.2.0
---

# Seeknail — Business Model

**Find patterns, not predictions.**

Domain: seeknail.net

## 1. Purpose and authority

Define how Seeknail creates, delivers and eventually captures value while protecting user independence and maintaining sustainable operations. All five Stage A artifacts were approved by the product owner in conversation. Their original metadata remains unchanged. This document proposes a business model, not a financial forecast, final pricing schedule, legal opinion or implementation authorization. Approved product principles and scope take precedence.

## 2. Business model thesis

Seeknail is a product-led freemium market intelligence SaaS. Its flagship Market Radar helps users discover observable technical events, inspect evidence and conduct independent research. A useful free experience builds trust and validates demand. Paid subscriptions may later expand research and monitoring capabilities. Revenue comes from software access, not transaction recommendations, predicted returns or customer trading activity.

Public beta is a release stage, not a subscription tier. No payment integration is required for beta. There is no fixed monetization or launch date.

## 3. Customer segments and hypotheses

| Segment | Hypothesized need | Validation method |
|---|---|---|
| Self-directed IDX market participants | Reduce manual chart scanning | Interviews, repeat radar use |
| Technical analysis learners | Understand why conditions occur | Event detail usage, comprehension feedback |
| Independent researchers | Reproducible market observations | Methodology usage, research interviews |
| Active market monitors | Track user-selected instruments and conditions | Watchlist retention, future alert interest |

Initial coverage is supported IDX equities only, subject to provider verification. These segments and needs are hypotheses, not validated market research. Do not assume trading frequency, income or willingness to pay.

## 4. Value proposition and business model canvas

| Element | Proposed model |
|---|---|
| Value | Discover measurable events; inspect evidence; monitor independently |
| Customers | Self-directed researchers, learners and market monitors |
| Channels | Website, educational content, organic search, community feedback |
| Relationships | Self-service research, documentation, feedback and support |
| Revenue | Future recurring Pro and Plus subscriptions |
| Key resources | Licensed market data, condition engine, software, product knowledge |
| Key activities | Data validation, basic processing and condition matching, research UX, support, compliance |
| Key partners | Data provider, infrastructure providers, legal advisers; payment provider later |
| Costs | Data rights and quotas, hosting, storage, support, legal review, development |

Seeknail's differentiator is transparent evidence and reproducible methodology. Competitive advantage and demand must be validated rather than claimed as established facts.

## 5. Lifecycle and decision gates

| Stage | Objective | Gate to proceed |
|---|---|---|
| Documentation | Establish product and business baseline | Required artifacts approved |
| Internal alpha | Validate data and deterministic condition engine | B0 acceptance tests and feasibility evidence |
| Free public beta | Acquire users and learn | All approved public release gates satisfied |
| Refinement | Improve reliability and repeat usefulness | Retention, feedback and cost baselines reviewed |
| Pro | Offer validated advanced capabilities | Demand, incremental costs, legal rights and billing readiness verified |
| Plus | Expand advanced research | Demonstrated need, verified inputs, separate AI or historical methodology gates as applicable, and operational capacity |

The stages are sequential decision points, not calendar commitments. A failed gate pauses progression. A material scope change requires owner approval. Public beta must not bypass licensing or legal review because it is free.

## 6. Free public beta and enduring Free tier

B0 capabilities remain free during beta, subject to transparent sustainable usage limits: Market Radar with three approved daily event types (EVT-001–003), Event Details, Stock Explorer, Market Pulse, Watchlists, Accounts and Feedback, Market Data Operations, Public Information and Internal Administration. The last two operational capabilities are not necessarily user-facing entitlements. B1 enhancements are optional and do not block release. Breadth, movers and verified provider indicators (including EVT-004–009) are conditional; basic Pulse discloses its supported subset. No AI, historical event studies or billing in beta. Guest access and exact limits remain open.

After beta, maintain useful basic discovery and research access. Every displayed event must retain the evidence necessary to understand it, including rule, relevant inputs, timestamp and limitations. Do not monetize basic correctness, security, corrections or required disclosures. No artificial degradation of data accuracy to encourage upgrades. Differences in licensed coverage or update frequency must be clearly disclosed and approved.

## 7. Future subscription strategy

| Plan | Value proposition | Candidate capabilities |
|---|---|---|
| Seeknail Free | Discover | Basic daily radar, event explanations, market overview, charts, limited watchlists |
| Seeknail Pro | Monitor | Expanded event library, filters, custom screeners and alerts, more timeframes, stock comparison |
| Seeknail Plus | Research | Separately approved descriptive historical research, AI-assisted research, automation, licensed exports |

Allocation is provisional; FEATURE_MATRIX.md will define exact entitlements. All features remain subject to approved scope, licensing, feasibility and legal review. Pro and Plus never unlock advice, predictions, proprietary financial scoring or hidden investment rankings. No local financial indicator fallback, including via libraries or AI. Historical descriptive research may also be a Pro candidate; exact allocation remains open. Do not promise availability before implementation. No pricing is approved. Earlier illustrative prices are not commitments.

## 8. Acquisition and retention strategy

Proposed initial channels: educational articles explaining indicators and event methodology; search-friendly product documentation; founder-led demonstrations using licensed or clearly labeled synthetic data; relevant Indonesian research communities where promotion is permitted; voluntary referrals and feedback. Start with organic acquisition; defer paid advertising until activation and retention are understood.

Journey: discover Seeknail → explore market → inspect first event → understand evidence → optionally save a watchlist → return for new observations → provide feedback → optionally express interest in advanced capabilities.

Measure usefulness rather than trading frequency. Avoid fake scarcity, FOMO, unverified performance claims, unsolicited messages, fabricated testimonials and implied OJK/IDX endorsement. Collect minimal necessary analytics with privacy disclosures. Do not sell personal data or use trading behavior for manipulative targeting. Proposed future interest forms must be voluntary and must not imply a launch commitment.

## 9. Revenue boundaries and monetization readiness

Primary proposed revenue is recurring subscription access to analytical software. Monthly billing is a candidate; annual billing, trials, discounts and payment provider selection are deferred. No beta payment collection, card requirement or automatic conversion to paid access. Existing users must receive clear notice of any future entitlement changes and retain useful Free access.

Excluded revenue models: paid buy/sell/hold tips, performance fees tied to trading returns, execution commissions, customer fund management, unauthorized market data resale. Broker affiliate arrangements, advertising and B2B licensing are not part of the current model; any future proposal requires separate conflict-of-interest, legal and data-rights review.

Before monetization: validate recurring demand, identify features users value, establish cost per cohort, verify commercial rights for paid use, complete legal review, test billing/security/cancellation/refunds and obtain owner approval. No numerical conversion target is set before beta baselines.

## 10. Cost model and quota sustainability

Track fixed monthly costs (provider subscription and rights, baseline infrastructure, tools, support/legal allocation) and variable costs (incremental data requests, compute, storage, notifications, AI if introduced, payment fees). Include founder time separately to distinguish cash burn from full economic cost. One-time costs include legal review, initial setup and launch preparation. Currency: IDR for business reporting; record exchange rates for foreign invoices.

Proposed shared ingestion: collect once per instrument/timeframe and reuse validated observations across users only where provider rights permit. This reduces duplicate calls but does not eliminate user-dependent infrastructure costs. Do not assume batch size, quotas, history, retention rights or real-time availability. Track request count by endpoint, retries, quota headroom, coverage and data age. Provider indicator access may introduce additional plan fees, request volume and storage costs; validate these before enabling B1 or paid capabilities. No savings from removing local indicator computation are assumed. Future AI costs must include model input/output usage, retrieval, evaluation, monitoring and safeguards; verify authorized data transfer and privacy before activation. Set a separate approved AI budget and usage limits; no model or price selected. Define budget ceilings and degraded-service behavior before beta; never silently show stale data as fresh. DATA_PROVIDER.md and API_QUOTA_STRATEGY.md will specify verified limits.

## 11. Unit economics and illustrative scenarios

Definitions (monthly): A = active free/beta users; P and Q = active paying Pro and Plus accounts (mutually exclusive); p and q = net subscription prices excluding collected taxes and refunds; F = fixed operating cost; vA, vP, vQ = incremental per-account costs including payment fees where applicable. MRR = P*p + Q*q. Contribution = MRR - A*vA - P*vP - Q*vQ. Operating result = contribution - F. Break-even paid accounts at a fixed plan mix = ceiling((F + A*vA) / weighted paid contribution per account), provided contribution per paid account is positive. Recalculate as costs or usage change. CAC = attributable acquisition spend / newly acquired customers in the defined cohort; distinguish free-user acquisition from paid-customer acquisition. Do not estimate lifetime value before retention evidence.

Illustration only, not forecast or approved budget: F = Rp1,500,000; A = 1,000; vA = Rp500; p = Rp50,000; vP = Rp5,000; Q = 0. Required Pro accounts = ceiling(2,000,000/45,000) = 45. With 25 Pro accounts, MRR = Rp1,250,000 and operating result = -Rp875,000. With 50 Pro accounts, MRR = Rp2,500,000 and operating result = Rp250,000. These arbitrary inputs demonstrate sensitivity only; actual provider fees, taxes, support, development and licensing may differ materially. No claim of profitability or conversion rate is made. During beta, revenue is zero and the owner must approve an affordable operating budget before release.

## 12. Success measures and learning loop

Track first event explored, weekly active users, 7-day and 30-day retention, event usefulness feedback, watchlist engagement, data freshness, ingestion reliability, API consumption and operating cost. Define cohort denominators, measurement windows, privacy controls and targets in SUCCESS_METRICS.md after baseline observation. Track premium interest separately from actual willingness to pay. Review feedback and operational evidence before selecting the next increment. Revenue is not a beta success gate.

## 13. Risk register

| Risk | Mitigation / decision gate |
|---|---|
| Regulatory classification | Indonesian capital-market legal review of actual product and paid model before release; no reliance on disclaimers alone |
| Data rights or redistribution restrictions | Written commercial display, storage, derived-data and relevant distribution rights before use |
| Provider quota or historical coverage insufficient | Validate responses, coverage and costs; seek owner-approved scope change if B0 infeasible |
| Provider analytics unavailable or costly | Defer optional features; no local financial indicator fallback; verify plan rights and incremental costs |
| Future AI cost or misleading output | Separate budget, rights, privacy, legal and evaluation gates; grounded non-advisory output; Seeknail remains accountable |
| Weak retention | Interview users and refine core radar before expanding or monetizing |
| Costs exceed budget | Usage ceilings, monitoring, approved capacity changes and transparent limitations |
| Misleading event interpretation | Neutral language, evidence, versioning and consistent treatment of upward/downward events |
| Privacy/security incidents | Minimal telemetry, access controls, credential protection and incident procedures |
| Premature scope expansion | B0/B1/F/X classification, incremental release gates and decision log |
| Paid feature demand unproven | Voluntary interest and user research; no forced upgrades |

## 14. Decision status and governance

Confirmed: five Stage A artifacts approved; brand, domain, tagline, non-advisory positioning, free public beta, useful enduring Free tier, future Pro/Plus, IDX daily three-event B0 scope, conditional B1 indicators, future AI only and incremental development. Retained from the previously approved business model: product-led freemium model, organic-first acquisition, recurring software subscriptions, cost and unit-economics framework, monetization gates and excluded current revenue channels. Proposed revision: explicit provider analytics and future AI cost and release controls. Deferred: prices, exact limits, billing cadence/provider, budget, acquisition spend, numerical targets, final feature allocation, launch dates and any B2B model. Unverified: market demand, provider costs and rights, API feasibility, legal classification, trademark and asset rights. No live API tests or market research were performed for this document.

Changes to approved business requirements require a versioned decision with rationale, impact and owner approval. Coding agents must not implement billing, paywalls or premium features solely because this document is approved.

## 15. Approval and next artifact

Draft v0.2.0 awaiting product-owner approval. Upon approval, use as the business baseline for PUBLIC_BETA_STRATEGY.md, FEATURE_MATRIX.md, SUCCESS_METRICS.md and PRODUCT_ROADMAP.md. Next: PUBLIC_BETA_STRATEGY.md, defining recruitment, onboarding, feedback, operating controls and beta exit criteria. Wave A is complete; the approved foundation versions are listed in the dependencies. Original v0.1.0 is preserved. Artifact 026 remains paused.

## 16. Compatibility review and change record

Reviewed original BUSINESS_MODEL.md v0.1.0, ADR-001 and approved PRODUCT_SCOPE.md v0.2.0, and the revision plan. The freemium thesis, customer hypotheses, acquisition, revenue boundaries and illustrative unit economics remain compatible. Section 6 contained an explicit obsolete five-event commitment; sections 4–5, 7, 10 and 13–15 needed terminology, dependency, cost and governance alignment. No new pricing, budget, entitlement, launch date or revenue channel is approved. The existing numerical illustration is retained solely as an arbitrary sensitivity example. No live API, market research, legal or cost validation performed.

| Version | Status | Change |
|---|---|---|
| 0.1.0 | Previously approved; preserved | Original business model |
| 0.2.0 | Draft | ADR-001 and approved Wave A alignment |

