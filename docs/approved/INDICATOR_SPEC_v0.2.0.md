---
project: Seeknail
document: INDICATOR_SPEC
version: 0.2.0
status: draft
last_updated: 2026-12-12
depends_on:
  - ADR-001.md@1.0.0
  - PRODUCT_SCOPE.md@0.2.0
  - FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - DATA_PROVIDER.md@0.2.0
  - EQUTICKS_API_REFERENCE.md@0.2.0
  - DATA_DICTIONARY.md@0.2.0
  - DATA_INGESTION.md@0.2.0
  - API_QUOTA_STRATEGY.md@0.2.0
  - DATA_QUALITY.md@0.2.0
  - EVENT_ENGINE_SPEC.md@0.2.0
  - EVENT_CATALOG.md@0.2.0
  - SUCCESS_METRICS.md@0.2.0
---

# Seeknail — Indicator Specification

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and supersession

This draft supersedes the independent financial calculation design in v0.1.0 upon approval. ADR-001 already prohibits that design. Preserve the ten IND identifiers for traceability, but distinguish basic derived observations (DD-20) from provider indicator values (DD-10). The condition engine consumes validated observations, not raw provider responses. No independent RSI, EMA, MACD, Bollinger Bands, ATR, recursive smoothing, seeds, warm-up, checkpoints, predictive models or proprietary scoring may be implemented, including through SQL, chart libraries, workers or AI. Future AI is not a beta dependency. This specification does not establish provider availability, certification, legal clearance or a trading strategy.

## 2. Registry and scope

| ID | Internal code | Source / parameters | Unit | Consumer / scope |
|---|---|---|---|---|
| IND-001 | PRIOR_MEAN_VOLUME | DD-20 prior 20 eligible sessions | Verified volume unit | EVT-001 B0 |
| IND-002 | RELATIVE_VOLUME | DD-20 current / prior mean | Multiple | EVT-001 B0 |
| IND-003 | PRIOR_HIGHEST_HIGH | DD-20 prior 20 highs | Verified price unit | EVT-002 B0 |
| IND-004 | PRIOR_LOWEST_LOW | DD-20 prior 20 lows | Verified price unit | EVT-003 B0 |
| IND-005 | RSI | DD-10 provider period 14 | Dimensionless 0–100 | EVT-004/005 B1 |
| IND-006 | EMA | DD-10 provider periods 20, 50, close basis | Verified price unit | EVT-006/007 B1 |
| IND-007 | MACD | DD-10 provider line and signal; candidate 12/26/9, close basis | Verified compatible units | EVT-008/009 B1 |
| IND-008 | BOLLINGER_BANDS | Future provider bandwidth contract | TBD | EVT-010 deferred |
| IND-009 | ATR | Future provider ATR contract | TBD | EVT-011 deferred |
| IND-010 | RELATIVE_PERFORMANCE | Future licensed benchmark and comparison contract | TBD | EVT-012/013 deferred |

Codes are internal, not observed Equticks fields. IND-001–004 are not independently developed financial indicators. Prefer a verified equivalent provider measurement only if exact window, semantics, lineage and rights are established and the approved method permits it. B0 still requires all 21 compatible completed eligible candles. No silent source substitution. B1 is disabled by default; deferred entries have no implementation commitment. MACD histogram is not required for crossings; do not reconstruct missing components.

## 3. Source evidence and unknowns

The supplied OpenAPI describes GET /api/stats as indicators and key statistics, with required symbol and market parameters and generic object success schema. It does not specify RSI, EMA, MACD fields, parameters, history or calculation methodology. The supplied 2026-12-12 report observed HTTP 502 plain text for stats with symbol=BBCA&market=idx, and the same failure for analysis. This does not prove permanent failure or a symbol-format cause. Candles returned two daily OHLCV observations for IDX:BBCA; neither history sufficiency nor units, adjustment and finality are established. No successful indicator payload is available. Do not invent field names, timeframe parameters, history routes, quota limits or provider defaults. Analysis ratings are not a substitute for indicator components. M01 must establish the actual contract through provider documentation and separately authorized bounded probes.

## 4. B0 input and basic processing contract

Use DD-04/05 validated daily candles with stable instrument identity, verified eligible calendar, completed sessions, compatible price/volume units, adjustment and session basis, rights and exact revision lineage. Index by eligible session, not returned row or calendar day. Require current and all preceding 20 eligible candles; verified holidays and ineligible sessions are excluded, unknown eligibility blocks evaluation. Never fill gaps, interpolate, assume zero, splice incompatible series or use future observations. Verified zero volume is valid; positive prices and OHLC consistency required.

Let W20(t) be the preceding 20 eligible sessions, excluding t, and S their exact volume sum. IND-001 = S/20. IND-002 = 20*V(t)/S when S>0; otherwise unavailable. IND-001 can validly equal zero. EVT-001 matches only when S>0 and 20*V(t)>2*S. Equality is not matched; current zero with positive baseline is not matched. Preserve S, current volume, ordered input revisions, window and units. The ratio is evidence, not a score. IND-003 is maximum prior high; IND-004 minimum prior low. Preserve all tied occurrence sessions in chronological order. EVT-002 matches current close strictly above IND-003; EVT-003 strictly below IND-004. Intraday extremes alone do not match. Repeated rolling matches on different sessions are permitted. Optional signed distance or percentage distance is a native measurement only, subject to approved representation and EVENT_SCORING revision; not a forecast.

## 5. Provider indicator contract (DD-10 / DQ-19)

Proposed logical contract checklist; not an external API schema. Each contract version must be immutable and approved before activation.

| Contract element | Required evidence |
|---|---|
| Identity | Provider, endpoint, documented response mapping, indicator and named component |
| Methodology | Provider documentation/version, input price basis, calculation definition and initialization/finality semantics sufficient to interpret supplied values |
| Parameters | Explicit period(s), component definitions and verified defaults if omitted by provider |
| Scope | Instrument mapping, market, daily timeframe, calendar and eligible session association |
| Units | Scale, unit, precision, permitted conversion, valid range where applicable |
| Timing | Observation session, source time if supplied, receipt time, delay and completion policy |
| History | Availability of both adjacent eligible sessions; authorized collection and retention |
| Revisions | Provider correction precedence, methodology changes, duplicate/conflict handling |
| Rights | Permitted retrieval, storage, display, derived comparisons, evidence and retention |
| Operations | Verified quota/cost capacity, retry and optional isolation policy |
| Approval | Evidence references, mapping/version, reviewer, owner decision and effective session |

Unknown required semantics block activation. Provider methodology is documented, not reproduced by Seeknail. A vendor change requires a new reviewed contract/mapping and explicit activation boundary; no silent historical splice. Provider-specific history requirements remain unknown; no local minimum of 116/301/157 candles survives. A current-only endpoint may support future display if separately approved, but not crossing detection without an authorized comparable previous snapshot. Never infer previous values from current values or receipt order. If lawful retention is insufficient to preserve evidence, do not publish the affected event.

## 6. RSI provider values (conditional B1)

IND-005 requires provider RSI period 14, dimensionless range 0–100, verified methodology and daily session basis. Reject nonfinite or out-of-range values; do not clamp. Require previous and current adjacent eligible observations under the same approved compatible contract and parameters. EVT-004: previous >=30 and current <30. EVT-005: previous <=70 and current >70. Arrival at equality is not a crossing; departure from equality qualifies. Remaining beyond the threshold does not repeat a crossing. A jump across both boundaries matches only the corresponding destination-side event. No local gain/loss smoothing, flat-series convention, seed or warm-up. Provider zero and 100 are valid if contract and quality checks pass. RSI is not a probability or percentage return.

## 7. EMA and MACD provider values (conditional B1)

IND-006 requires both EMA20 and EMA50 at both adjacent eligible sessions, compatible close basis, verified methodology and units. IND-007 requires MACD line and signal line at both sessions; candidate 12/26/9 is not a confirmed Equticks default. Verify component definitions and units; do not assume a histogram is the line, infer missing components, or replace values with an advisory rating. Negative and zero MACD values are not automatically invalid; apply verified contract constraints. For each pair A/B, upward crossing is A_prev <= B_prev AND A_now > B_now; downward is A_prev >= B_prev AND A_now < B_now. Apply to EMA20/EMA50 for EVT-006/007 and MACD line/signal for EVT-008/009. Current equality is not matched. Require all four exact values, compatible methodology and parameter versions, same instrument and series, adjacent sessions and valid finality. No local EMA or MACD computation. The term MACD signal line is conventional terminology, not transaction advice.

## 8. Numerical and display policy

Proposed basic-processing numeric policy NUM-BASIC-v1 replaces the recursive portions of NUM-v1. Parse verified decimal observations exactly without binary float conversion; preserve supplied precision and distinguish missing, null and zero. Use exact integer/decimal sums, extrema, products and comparisons; compare ratios by cross multiplication with verified positive denominator. For nonterminating evidence divisions retain exact numerator and denominator, and propose 34 significant digits round-half-even for derived decimal representation only. This precision choice is a draft engineering decision, not a provider requirement. No epsilon, rounding-based threshold or fabricated zero. Reject unrepresentable/nonfinite values and overflow; underflow must not silently erase nonzero observations. Physical storage precision, numeric library and bounds require architecture and integration validation. Provider values are compared as supplied, not reconstructed to a presumed higher precision. Display proposals: RSI and ratios two decimals, percentages two decimals, price and volume according to verified units/precision; Indonesian locale. Increase digits or disclose exact comparison when rounding obscures a boundary. Example 2.000001 may display as 2.00 but exact evidence must explain why it exceeds 2. Display never drives evaluation.

## 9. Storage, lineage and evaluation readiness

DD-10 records immutable indicator observation/revision, instrument, series, session, timeframe, indicator/component, provider contract and parameter references, exact value/unit, source and receipt times, provenance, finality, validation and rights policy. DD-20 stores derived observation method, operands, ordered revision set, window, units, outcome and provenance. Preserve provider versus Seeknail-derived labels. Missing observations retain known references and missing slots, not invented revision IDs. Cache keys include identity, session, series, contract/method, parameters and revision lineage; never symbol alone. No recursive checkpoint schema. Engine receives immutable input snapshot and manifest; reject stale, unauthorized or incompatible dependencies. Disabled B1 excluded from expected coverage; enabled missing data unavailable and included. Pending/failed operational work separate from mathematical outcome. B0 remains independent of stats failure. Essential evidence remains free.

## 10. Corrections and change control

A corrected B0 candle may affect its own session and next 20 eligible sessions according to field dependencies. A corrected B1 provider value may affect its own crossing and next eligible crossing; reconcile all additional provider-revised values and their dependent crossings. Do not independently propagate a recursive suffix or assume provider corrections are limited to one session. Re-evaluate prior matches and nonmatches; suspend suspect publication, validate authoritative revision precedence, fence stale commits and publication, then correct/retract or restore according to approved engine policy and future lifecycle specification. Method/contract changes are not ordinary data corrections. Retain authorized lineage and prevent mixed-version evidence. If rights or reproducibility fail, block affected publication. Full reinstatement policy deferred.

## 11. Future entries and AI boundary

IND-008 requires verified provider bandwidth, separately approved reference distribution and denominator policy. IND-009 requires verified provider ATR and approved comparison baseline. IND-010 requires licensed benchmark, aligned sessions, comparable adjustment/return basis, horizon and missing-data policy. No formula, threshold, entitlement or implementation authorized for these entries. Future AI may explain verified supplied values and terminology, summarize and compare facts after separate rights/privacy/legal/safety/budget gates; cannot calculate missing financial indicators, invent observations, recommend transactions or predict returns. No external AI transfer in beta.

## 12. Independent synthetic reference examples

Prior 20 volumes each 1,000,000 and current 3,400,000: S=20,000,000, mean=1,000,000, ratio=3.4, EVT-001 matched. Prior high 1020 and low 980: close 1050 matches EVT-002; close 950 matches EVT-003 (separate fixtures). Provider RSI 30 then 29 matches EVT-004; 70 then 71 matches EVT-005. Provider EMA20/50 previous 98/100 and current 104/101 matches EVT-006. Provider MACD line/signal previous -2/-1 and current 0/-1 matches EVT-008. These are supplied synthetic values, not calculated financial indicators or actual market data. Independent reference tests verify basic arithmetic and predicates, never reconstruct provider formulas as an oracle.

## 13. Acceptance fixtures

All fixtures specified, NOT RUN. Preserve original 38 identifiers; replace obsolete local-calculation fixtures explicitly. Assume verified rights, valid observations and approved activation unless the fixture tests those gates. Record fixture version, contract/method, input revisions, expected/actual outcome, environment and reviewer. No local long-series golden vectors or sensitivity tests required for financial formulas.

| ID | Fixture | Expected |
|---|---|---|
| IND-T01 | 20 prior volumes 1m | Mean 1m |
| IND-T02 | Current 3.4m, mean 1m | Ratio 3.4, matched |
| IND-T03 | Current exactly 2m | Not matched |
| IND-T04 | Current 2,000,001 | Matched despite rounding |
| IND-T05 | All prior volumes zero | Mean zero, ratio unavailable |
| IND-T06 | Verified current zero, positive mean | Ratio zero, not matched |
| IND-T07 | Missing expected prior bar | Unavailable |
| IND-T08 | Verified holiday | Exclude; still require 20 eligible prior bars |
| IND-T09 | Current high exceeds prior max | Current excluded from baseline |
| IND-T10 | Tied extrema | All occurrence sessions ordered |
| IND-T11 | Close equals prior extreme | Not matched |
| IND-T12 | Supersedes RSI seed: provider RSI 50 | Preserve supplied value, no seed |
| IND-T13 | Supersedes smoothing: provider RSI 56.6667 | Preserve exact supplied decimal |
| IND-T14 | Supersedes flat convention: constant candles, no RSI | Unavailable; no invented 50 |
| IND-T15 | Supersedes rising series: provider RSI 100 | Valid if contract passes |
| IND-T16 | Supersedes falling series: provider RSI 0 | Valid if contract passes |
| IND-T17 | Supersedes 114-bar warm-up: history but no RSI | Unavailable |
| IND-T18 | Supersedes 115-bar warm-up: current-only RSI | Crossing unavailable |
| IND-T19 | Supersedes 116-bar warm-up: two compatible RSI values | Crossing evaluable without local warm-up |
| IND-T20 | RSI 30→29 / 70→71 | Respective crossing matched |
| IND-T21 | RSI arrives at equality | Not matched |
| IND-T22 | RSI remains beyond threshold | No repeated crossing |
| IND-T23 | Supersedes reseed: missing previous eligible RSI | Unavailable; no fallback |
| IND-T24 | Supersedes EMA3 seed: mismatched provider period | Reject for EMA20/50 rule |
| IND-T25 | Supersedes 300-bar warm-up: current-only EMA pair | Crossing unavailable |
| IND-T26 | Supersedes constant MACD calculation: supplied zero components | Valid if contract passes |
| IND-T27 | Supersedes 155/156/157 warm-up: missing MACD signal | Unavailable |
| IND-T28 | Supersedes checkpoint replay: identical snapshot replay | Equivalent outcome/evidence; no duplicate |
| IND-T29 | Supersedes recursive suffix: provider correction | Re-evaluate affected adjacent crossings and all additional revisions |
| IND-T30 | Supersedes checkpoint invalidation: stale snapshot | Reject stale commit/publication |
| IND-T31 | Incompatible adjustment or unknown unit | Unavailable |
| IND-T32 | Future candle added | Earlier as-of result unchanged absent correction |
| IND-T33 | Decimal tie rounding | Half-even for derived representation only |
| IND-T34 | Overflow or nonzero underflow | Fail closed |
| IND-T35 | Near-threshold UI rounding | Predicate unchanged, disclose exact comparison |
| IND-T36 | Supersedes sensitivity: undocumented provider methodology | Block activation |
| IND-T37 | Unauthorized history retention | Block affected publication |
| IND-T38 | Provider advisory rating instead of indicator | Reject substitution |
| IND-T39 | RSI outside 0–100 | Reject, no clamp |
| IND-T40 | Nonadjacent provider sessions | Unavailable |
| IND-T41 | EMA upward from equality / current equality | Match / not matched |
| IND-T42 | Negative MACD line crosses above signal | Match if valid contract |
| IND-T43 | Provider methodology version changes | Block incompatible comparison |
| IND-T44 | Stats 502 while B1 disabled | B0 independent; B1 excluded |
| IND-T45 | Enabled B1 missing provider data | Unavailable, denominator retained |
| IND-T46 | Hidden chart/SQL/library/AI calculation | Reject prohibited processing |
| IND-T47 | Equivalent provider baseline lacks lineage | No silent substitution |
| IND-T48 | Unknown rights, quota or cost capacity | B1 remains disabled |
| IND-T49 | Provider revises multiple sessions | Reconcile all affected crossings |
| IND-T50 | Unauthorized AI transfer or beta AI fallback | Block |

## 14. Activation and remaining decisions

M01 remains open: obtain provider schemas, verified methodology, parameters, units, finality, revisions, compatible history, calendar, rights, quotas and costs; qualified Indonesian legal review of actual product remains required. B1 activation additionally requires M02/M03 dependencies as applicable, verified contract, approved quota/cash capacity, independent fixtures, owner approval and prospective manifest activation. Do not delay or silently reduce B0 because optional stats fails. Track DAT-005/006/007/008 and EVT-M01/04/07/08 under approved metrics; disabled B1 availability N/A, enabled missing observations counted. No release, implementation, pricing or AI authorization here. M00 reconciliation and M01 acceptance plus owner authorization precede production implementation. External beta gates separate.

## 15. Revision record

v0.2.0 draft: retain IND-001–010 and IND-T01–38; explicitly supersede obsolete recursive fixtures; add IND-T39–50. Replace local financial methodology with provider contract, preserve basic arithmetic and propose NUM-BASIC-v1 representation policy. Remove local warm-up, seeds, recursive state, checkpoints and financial formula golden vectors. Original v0.1.0 unchanged. No live API calls, code, legal verification, benchmarks or executed acceptance tests. Next EVENT_SCORING.md v0.2.0; artifact 026 remains paused until Wave D2 approval and reconciliation.
