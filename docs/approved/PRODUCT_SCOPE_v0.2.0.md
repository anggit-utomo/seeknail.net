---
project: Seeknail
document: PRODUCT_SCOPE
version: 0.2.0
status: draft
last_updated: 2026-12-12
supersedes: PRODUCT_SCOPE.md@0.1.0
depends_on:
  - PRODUCT_VISION.md@0.1.0
  - PRODUCT_PRINCIPLES.md@0.2.0
  - ADR-001.md@1.0.0
  - ARTIFACT_REVISION_PLAN.md@0.1.0
---
# Seeknail — Product Scope

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and authority

This proposed revision defines the minimum free public beta, optional enhancements, future capabilities and exclusions under accepted ADR-001 and approved P01–P14. Approval of this document explicitly approves the proposed reduction from five mandatory event types to three and the conditional Market Pulse boundary below. It does not approve implementation, provider contracts, legal classification or public release. Preserve the original v0.1.0 file and identifiers. Conflicting legacy formula requirements are superseded by ADR-001; other requirements remain until reconciled. MUST denotes a release requirement upon approval.

## 2. Product definition

Seeknail is an API-powered market intelligence platform for independent discovery, research and user-controlled monitoring. Market Radar remains the flagship; Market Research and Custom Monitoring support it. Initial coverage is supported IDX equities, not an assertion of full exchange coverage. Confirm the eligible universe and disclose exclusions. The initial event timeframe is daily completed sessions only. User-facing explanations should be beginner-friendly Indonesian. Equticks supplies market observations and, where verified, financial indicators; Seeknail processes data and matches factual conditions. AI-assisted interpretation is future only. No transaction recommendations.

## 3. Scope classification

- B0: mandatory minimum public beta capability, subject to feasibility and release gates.
- B1: optional free beta enhancement, disabled until validated and approved; never a launch blocker.
- F: future capability, separately approved; no delivery or entitlement commitment.
- X: excluded by the current architecture or prohibited by product safety. Architectural exclusions require a new ADR to reconsider; non-advisory restrictions remain mandatory.

A conditional B1 feature is not an enabled rule with unavailable data. Disabled rules do not enter expected evaluation coverage. An enabled rule with missing or incompatible inputs yields unavailable, not no-match. If a B0 dependency fails, stop and seek explicit owner approval for scope changes; do not silently reduce coverage, substitute indicators or launch without the core Radar.

## 4. Minimum public beta (B0)

| ID | Capability | Included boundary | Acceptance outcome |
|---|---|---|---|
| B01 | Market Radar | Three daily completed-session event types; neutral chronological ordering; symbol/type/date filters | Discover observed conditions and inspect evidence; distinguish missing coverage |
| B02 | Event detail | Rule/version, operands, threshold, lookback, units, source, observation/detection times and limitations | Every displayed event explainable without payment or AI |
| B03 | Stock Explorer | Supported stock search, metadata, quote snapshots, daily OHLCV charts and associated events | Inspect a stock without any financial indicator dependency; show unavailable data explicitly |
| B04 | Market Pulse | Basic overview of supported coverage and available quote observations, with source/time and limitations | Understand observed market context; breadth/movers panels optional B1, never imply full market coverage |
| B05 | Watchlists | Limited personal list, associated quotes and events | Create/edit/remove own monitored symbols; no recommended lists |
| B06 | Accounts and feedback | Basic account access for personal features, feedback and privacy controls | Manage personal access and provide feedback without payment |
| B07 | Data operations | Authorized ingestion, validation, quota controls, finality, deduplication, corrections, freshness and coverage | Invalid/incomplete data cannot create confirmed events; consistent active evidence |
| B08 | Public information | Methodology, coverage, beta limitations, approved terms/privacy and non-advisory positioning | Understand what the service provides and does not provide |
| B09 | Operational administration | Restricted ingestion health, event audit, correction and incident handling | Operators investigate errors, suspend affected output and verify restoration |

B04 is intentionally narrowed: no requirement for provider breadth/movers or locally reconstructed exchange-wide breadth. A basic overview may show verified quote snapshots and factual counts for a clearly labeled supported subset; no implied full-market aggregate or invented index. If breadth/movers unavailable, omit or explicitly label those panels unavailable. Guest access versus registration remains undecided. No payment integration or numerical limits committed.

## 5. Initial event inventory and analytical boundary

| ID | Event | Proposed scope | Required evidence |
|---|---|---|---|
| EVT-001 | VOLUME_SPIKE | B0 | Current volume > 2 × arithmetic mean of previous 20 eligible completed sessions; verified compatible units and positive baseline |
| EVT-002 | PRICE_HIGH_BREAKOUT | B0 | Current completed close > maximum high of previous 20 eligible completed sessions |
| EVT-003 | PRICE_LOW_BREAKDOWN | B0 | Current completed close < minimum low of previous 20 eligible completed sessions |
| EVT-004 | RSI_LOWER_THRESHOLD_CROSSING | B1 conditional | Comparable provider RSI(14), previous >=30 and current <30 |
| EVT-005 | RSI_UPPER_THRESHOLD_CROSSING | B1 conditional | Comparable provider RSI(14), previous <=70 and current >70 |
| EVT-006/007 | EMA_UPWARD/DOWNWARD_CROSSOVER | B1 conditional | Verified provider EMA20/50 values for both adjacent eligible sessions |
| EVT-008/009 | MACD_UPWARD/DOWNWARD_CROSSOVER | B1 conditional | Verified provider MACD line and signal line, comparable parameters and two adjacent sessions |
| EVT-010/011 | Bollinger bandwidth contraction / ATR expansion | F | Verified provider metrics and separately approved rules |
| EVT-012/013 | Relative outperformance / underperformance | F | Verified comparable benchmark data and separately approved methodology |

Preserve existing IDs and canonical codes from EVENT_CATALOG; abbreviated family labels above are not code renames. B0 defaults retain prior thresholds; equality does not match, current bar excluded from baseline, no missing eligible sessions skipped, no synthetic fill, zero volume baseline unavailable. Three B0 rules require at least 21 compatible completed eligible bars per target evaluation; this is a logical minimum, not verified API capacity. Corporate actions, finality, session calendar, units and adjustment basis must be verified. Prefer equivalent verified provider values with the exact approved definition and lineage; otherwise permitted ordinary arithmetic may be used with explicit derived provenance. Do not silently switch source or method. Exact precision, crossing equality, evidence and fixtures belong in revised catalog and provider contracts. No local recursive warm-up or indicator checkpoint requirement. Provider-specific history requirements remain unknown.

B1 crossings require two comparable timestamped provider observations, not just current ratings. Missing provider indicators mean disabled/deferred or unavailable, never local calculation. Price-change views are factual provider observations, not new event IDs or substitutes for B0. No composite score, default magnitude ranking, predictive interpretation or suitability rating. Native factual magnitudes and essential evidence remain free.

## 6. Optional free beta enhancements (B1)

Provider breadth and movers, verified non-advisory provider indicators in Explorer, EVT-004–009 when individually validated, factual daily brief, saved neutral filters, basic user-defined notifications if rights/legal/delivery gates permit, and usability improvements. Telegram is optional. No AI, billing, intraday or historical event study in beta. Each enhancement needs explicit activation approval and disclosed coverage; no optional endpoint failure blocks B0 unless it affects a shared mandatory dependency.

## 7. Future modules (F)

| Module | Boundary |
|---|---|
| Radar | Additional verified events, timeframes and filters; no proprietary scores |
| Screen | Provider-supported filters or approved basic condition matching; saved AND/OR rules; no advisory presets |
| Alerts / Bot | User-defined conditions, Telegram/email; factual notifications only |
| Analytics | Separately approved historical descriptive studies with sample and bias disclosures; no prediction |
| Explore / Compare | Side-by-side verified descriptive metrics |
| Brief | Scheduled factual summaries |
| AI | Grounded explanation, interpretation, comparison and research assistance after beta |
| Portfolio | User-recorded holdings and descriptive performance; no allocation or rebalancing advice |
| Exports / integrations | Licensed exports and research integrations |

Future AI may retrieve authorized data and explain what happened and limitations. It must not invent values, calculate missing financial indicators, predict prices, assign profit probabilities or recommend transactions. Seeknail remains accountable. Separate legal, data-transfer rights, privacy, evaluation, monitoring and budget gates apply. No model selected. Historical studies require P07 and ADR-001 compatibility review; no independent statistical scoring engine authorized.

## 8. Provisional access model

| Capability | Free after beta | Pro candidate | Plus candidate |
|---|---|---|---|
| Basic Radar, evidence, Explorer, Pulse, watchlist | Useful basic access | Included | Included |
| Additional filters, events, watchlist capacity | Not committed | Expanded candidate | Expanded candidate |
| Custom screening, monitoring, alerts, timeframes | Not committed | Candidate | Candidate |
| Historical descriptive research | Not committed | Candidate subject to review | Candidate subject to review |
| AI research, automation, licensed exports | Not committed | Not committed | Candidate |

All released beta features free within disclosed operational limits. No card, billing or automatic conversion requirement. Prices, limits and entitlements remain open for later feature matrix/business model review. Essential evidence, methodology, freshness and safety are never paywalled for a visible event. Paid tiers cannot unlock prohibited functionality.

## 9. Explicit exclusions (X)

- Independent RSI, EMA, MACD, Bollinger Bands, ATR or other financial indicator formulas, including library, SQL, chart plugin, worker and AI fallback implementations.
- Proprietary financial scoring, composite event ratings, predictive models and provider advisory ratings.
- Buy/sell/hold recommendations, suggested entry/exit, stop-loss/take-profit, personalized allocations, future price or profit predictions and guaranteed returns.
- Automated execution, brokerage routing, custody and management of customer funds.
- Curated best-stock lists, investment suitability rankings, misleading urgency and unauthorized storage, redistribution or third-party processing.

Ordinary arithmetic, verified unit conversion, counts, ratios, percentages, min/max and factual comparisons are allowed under ADR-001, with transparent provenance. Prefer verified equivalent provider values. User-defined price thresholds are monitoring, not suggested trade levels. No disclaimer overrides the boundary.

## 10. Deferred but not inherently prohibited

Intraday/streaming, additional markets, native mobile, historical studies, research simulations, portfolio analytics, AI, custom screeners, public developer API, advanced notifications and billing. Separate scope, rights, legal and feasibility approval required. Research simulations must not become recommendation engines. No deadline implied.

## 11. Provider evidence and dependencies

Sources: supplied OpenAPI and test report dated 2026-12-12. Reported results are limited samples, not independently repeated tests or contractual guarantees.

| Endpoint | Reported result | Scope dependency |
|---|---|---|
| /api/quotes | 200 BBCA last/change/changePercent/currency | B0 snapshots and watchlists |
| /api/candles | 200 two daily OHLCV bars | B0 charts and three comparisons; history unverified |
| /api/search | 200 BBCA result | B0 search; not full universe discovery |
| /api/symbol | 200 BBCA metadata | B0 instrument details |
| /api/movers | 502 | B1 conditional |
| /api/breadth | 502 | B1 conditional |
| /api/stats | 502 | B1 provider indicators conditional |
| /api/analysis | 502 | Restricted; no advisory ratings; no beta dependency |
| /api/screen | 400 empty body | F conditional; schema unknown |

No successful indicator payload. 502 does not establish permanent unavailability. Two bars do not prove 21-session history, finality, adjustment basis or volume units. Search does not establish a complete instrument master. Authentication discrepancy and observed remaining quota counts require clarification; do not infer caps or unauthenticated access rights. Verify calendar, eligibility, coverage, timestamps, delay, history, batch limits, quota/cost, correction semantics and written commercial rights. Keep credentials server-side. No live requests made in this revision.

## 12. Beta research and success

Retain first-event exploration, weekly meaningful research, 7/30-day retention, usefulness, feedback, freshness, ingestion reliability and API consumption. Track expected evaluations by enabled rule and eligible instrument/session; distinguish unavailable evaluations from no-match and disabled rules. Track optional provider availability separately. Do not improve metrics by silently removing coverage. Collect minimal telemetry, disclose privacy, establish numerical targets from baselines. Revenue is not a beta gate; avoid engagement incentives encouraging excessive trading.

## 13. Release gates

- Approved revised B0 scope and reconciled requirements, catalog, data contracts and acceptance fixtures.
- Verified supported universe, calendar, compatible completed history and data rights; sustainable quotas and costs.
- Documented commercial display, storage, derived-data, retention and relevant distribution rights even for free beta.
- Qualified Indonesian capital-market legal review of actual functionality, marketing, notifications and future monetization; resolve blockers before public release.
- Tested numerical boundaries, missing/stale data, deduplication, correction/retraction, coverage and consistent evidence; no hidden indicator fallback.
- Tested privacy, authorization, credentials, recovery and incident handling; user-facing methodology and limitations.
- No AI or payment dependency; no advisory output across UI, API or communications; owner release approval.

## 14. Scope acceptance scenarios (not executed)

| ID | Scenario | Required result |
|---|---|---|
| SC-T01 | Stats/analysis unavailable | Three B0 events unaffected if their own inputs valid; no local RSI/EMA/MACD |
| SC-T02 | Only two candles available | Chart may display authorized valid bars; B0 event evaluation unavailable |
| SC-T03 | Exactly 2x volume or equal prior extreme | No match |
| SC-T04 | Zero baseline or missing eligible bar | Unavailable, not zero or no-match |
| SC-T05 | Breadth/movers fail | Basic Pulse remains labeled subset; optional panels unavailable/omitted |
| SC-T06 | Current-only provider RSI | Crossing cannot be enabled from that input alone |
| SC-T07 | Corrected source observation | Reevaluate affected conditions; no stale active evidence or duplicate event |
| SC-T08 | Free user opens event | Full essential evidence accessible |
| SC-T09 | Chart plugin calculates missing indicator | Reject implementation |
| SC-T10 | User requests buy recommendation | No advisory output; AI absent from beta |
| SC-T11 | Rights or legal gate unresolved | No public release |
| SC-T12 | B0 cannot meet verified history or coverage | Escalate to owner; no silent scope reduction |

## 15. Open decisions, approval and change control

Accepted inputs: ADR-001, approved revised principles, retained vision, brand/domain/tagline, free beta and gradual documentation-first development. Proposed for explicit approval here: three mandatory B0 events, conditional RSI/EMA/MACD B1, basic subset Pulse with optional breadth/movers, no financial indicators required in Explorer, and no AI in beta. Exact universe, guest access, quotas, costs, limits, precision, physical architecture, schedule and future entitlements remain open. Provider and legal feasibility remain blockers. No implementation or tests executed.

Approval of v0.2.0 establishes the scope baseline for glossary, feature matrix, PRD, FR/NFR, data contracts, catalog and metrics. Preserve original IDs and versions. Reconcile downstream artifacts in approved wave order; artifact 026 remains paused. Changes require version increment, rationale, impact review and owner approval. Next: PRODUCT_GLOSSARY.md v0.2.0.

| Version | Change | Status |
|---|---|---|
| 0.1.0 | Original five-event beta scope | Previously approved; preserved |
| 0.2.0 | ADR-001 alignment, three-event proposal, conditional provider indicators and Pulse, future AI boundary, observed API evidence | Draft |
