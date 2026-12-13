---
project: Seeknail
document: ARTIFACT_REVISION_PLAN
version: 0.1.0
status: draft
last_updated: 2026-12-12
depends_on:
  - ADR-001.md@1.0.0
---
# Seeknail — ADR-001 Artifact Revision Plan

**Find patterns, not predictions.**

## 1. Migration policy

25 previously approved v0.1.0 artifacts remain preserved. ADR-001 is accepted; this plan proposes the review sequence and is not approval of detailed changes. Artifact 026 EVENT_LIFECYCLE is paused and has not been completed. No implementation work. For every changed document propose v0.2.0, status draft until owner approval, record ADR-001 dependency and changelog, preserve identifiers and old version, update dependency versions after approval. Retained documents remain v0.1.0 unless review reveals a conflict. Review one artifact at a time. No dates, prices or release commitments.

## 2. Complete inventory and dependency order

| Wave | Artifact | Action | Required review/change |
|---|---|---|---|
| A | PRODUCT_VISION.md | Retain/check | Preserve objective discovery and non-advisory mission |
| A | PRODUCT_PRINCIPLES.md | Revise | P04 provider methodology and reproducible basic processing; P10 future AI accountability |
| A | PRODUCT_SCOPE.md | Major revision | B01–B09, five-event baseline, proposed three core comparisons, conditional RSI, explicit owner scope decision |
| A | PRODUCT_GLOSSARY.md | Revise | Provider indicator vs derived observation, condition engine, AI research |
| A | BRAND_GUIDELINES.md | Retain/check | Remove any implication of proprietary financial analytics if present |
| B | BUSINESS_MODEL.md | Review | Provider analytics cost dependency, no new pricing or entitlement promises |
| B | PUBLIC_BETA_STRATEGY.md | Revise | No AI dependency; revised scope and availability gates |
| B | FEATURE_MATRIX.md | Major revision | EVT-001–013, provider-dependent indicators, deferred local formulas, free evidence |
| B | SUCCESS_METRICS.md | Revise | Evaluation denominator by enabled rules, provider availability, retain correctness and WMR |
| B | PRODUCT_ROADMAP.md | Revise | M01 provider validation; M03 condition engine; AI later; no formula implementation |
| C | PRD.md | Major revision | PRD-009 and event requirements, provider-first contracts and unavailable states |
| C | USER_PERSONAS.md | Retain/check | Preserve user needs, no promises of unavailable indicators |
| C | USER_JOURNEYS.md | Review | Explorer and Radar conditional indicator states, beginner explanations |
| C | FUNCTIONAL_REQUIREMENTS.md | Major revision | FR-009/022/023/025, provider indicators, factual comparisons and corrections |
| C | NON_FUNCTIONAL_REQUIREMENTS.md | Revise | NFR-006–010/018/033/035/037, provider provenance and no hidden formula fallback |
| D1 | DATA_PROVIDER.md | Major revision | Incorporate supplied report, DP/PV tests for indicator snapshots and rights |
| D1 | EQUTICKS_API_REFERENCE.md | Revise | Observed response envelopes, 502 plain text, auth discrepancy, screener error, mapping evidence |
| D1 | DATA_DICTIONARY.md | Major revision | DD-10–15 provider indicator lineage vs derived values, no mandatory recursive state |
| D1 | DATA_INGESTION.md | Major revision | Provider indicator jobs only if validated, remove local warm-up assumptions, retain durable handoff |
| D1 | API_QUOTA_STRATEGY.md | Revise | Re-estimate indicator request load, preserve atomic admission; observed remaining counts not caps |
| D1 | DATA_QUALITY.md | Revise | Validate provider parameters, timestamps, comparability, corrections and unknown methodology |
| D2 | EVENT_ENGINE_SPEC.md | Major revision | Replace indicator calculator with provider inputs/basic processing, preserve outcome/evidence contracts |
| D2 | EVENT_CATALOG.md | Major revision | Retain IDs; scope changes per approved PRODUCT_SCOPE; remove local indicator dependency |
| D2 | INDICATOR_SPEC.md | Superseding revision | Provider indicator contract and basic processing only; retire local RSI/EMA/MACD formulas, seeds, warm-up and checkpoints |
| D2 | EVENT_SCORING.md | Superseding revision | Retain native evidence and neutral ordering; no composite scoring; defer rarity methodology |

Review order within each wave follows table order. Before finalizing each wave, reconcile cross-references and downstream dependencies; where circular references exist, use stable IDs and jointly verify the final versions rather than claiming a not-yet-approved dependency is accepted. Retain/check and review items may close without new versions if no change is needed; record that outcome.

## 3. Provider feasibility workstream (not authorized live execution)

Use the supplied OpenAPI and test report as evidence. First record observed payloads and limitations, then obtain provider documentation and authorized bounded tests. Prioritize candles history, units, finality and adjustment; instrument universe/calendar; stats fields and previous/current indicator values; movers/breadth availability; screen request schema; analysis response separation from advisory ratings. Confirm authentication discrepancy, quota windows and plan terms. Do not assume the 502s are permanent or caused by symbol format. Test candidate qualified/unqualified symbols only within approved budget. Screen market idx is a candidate, not a verified successful payload. Obtain written rights for free/paid display, storage, derived observations, retention, corrections, notifications and future AI transfer. No deliberate quota exhaustion. No live calls performed in this revision planning task.

## 4. Cross-document acceptance checklist

- Every active requirement traces to ADR-001 and approved scope; no local RSI/EMA/MACD implementation, hidden library calculation or AI fallback remains mandatory.
- Original event IDs and prior approvals preserved; disabled/deferred rules explicitly distinguished from unavailable evaluations.
- Core event count and beta gates consistent across scope, feature matrix, PRD, FR, catalog and metrics.
- No old 116/301/157 history minimum or recursive checkpoint requirement survives as a mandatory local-indicator dependency.
- Basic arithmetic definitions, evidence, precision, finality, correction and freshness remain reproducible.
- Provider report observations separated from documented contract and unverified assumptions.
- Quota and cost models revised without inventing caps, prices, coverage or savings.
- No recommendations, proprietary scores, forecasts or advisory ratings; AI future only and accountable to Seeknail.
- Essential evidence remains free; no pricing, billing or new tier entitlement approved.
- All revised documents approved or explicitly retained; dependency register and decision history reconciled.

## 5. Resume gate

After waves A–D2 are reviewed and approved, resume EVENT_LIFECYCLE.md as artifact 026 with simplified provider revision and factual condition lifecycle. HISTORICAL_EVENT_STUDIES.md follows only as a deferred research boundary or separately approved scope, not a commitment to statistical analysis. Then proceed to system architecture, design, compliance and engineering documentation. M01 provider/legal feasibility remains a separate gate before implementation authorization; public beta requires its own release approval.

## 6. Next review

Review this plan and ADR record first. Then begin wave A with PRODUCT_PRINCIPLES.md v0.2.0 after confirming PRODUCT_VISION remains compatible. PRODUCT_SCOPE.md v0.2.0 is the next substantive scope decision. The proposed three-event B0 is not yet approved as a scope reduction. No existing artifact has been edited by this plan.
