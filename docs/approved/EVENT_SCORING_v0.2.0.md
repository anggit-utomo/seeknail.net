---
project: Seeknail
document: EVENT_SCORING
version: 0.2.0
status: draft
last_updated: 2026-12-13
depends_on:
  - ADR-001.md@1.0.0
  - PRODUCT_PRINCIPLES.md@0.2.0
  - PRODUCT_SCOPE.md@0.2.0
  - FEATURE_MATRIX.md@0.2.0
  - FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - DATA_DICTIONARY.md@0.2.0
  - EVENT_ENGINE_SPEC.md@0.2.0
  - EVENT_CATALOG.md@0.2.0
  - INDICATOR_SPEC.md@0.2.0
  - DATA_QUALITY.md@0.2.0
  - BRAND_GUIDELINES.md@0.2.0
  - SUCCESS_METRICS.md@0.2.0
  - BUSINESS_MODEL.md@0.2.0
  - PRODUCT_ROADMAP.md@0.2.0
---

# Seeknail — Native Measurements and Neutral Event Ordering

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and authority

Supersede EVENT_SCORING v0.1.0 while retaining its logical filename and fixture identifiers. ADR-001-D02/D03/D05 govern: ordinary arithmetic and factual comparisons are permitted; proprietary financial scoring, advisory ratings and predictive models are excluded. ANA-003 remains retired, not renamed into another score. Native evidence belongs to DET-001 and FR-004/023. No new event predicate, service, entitlement, provider request or budget is authorized. This document is a draft for owner approval, not a legal determination or implementation authorization.

| Capability | Scope | Policy |
|---|---|---|
| Native event evidence | B0 | Required and free |
| Chronological Radar and approved filters | B0 | Required |
| Basic subset Pulse | B0 | Verified quote observations and factual counts |
| Provider movers | B1 | FR-013, disabled pending approval |
| Signed descriptive distances | Candidate evidence extension | Optional, proposed here; no detection dependency |
| User-selected magnitude ordering | Future | Deferred, no implementation |
| Historical rarity | Future research boundary | Methodology not approved |
| Composite, intensity, confidence or suitability score | Excluded | Prohibited |

## 2. Measurement principles

Separate detection outcome, native measurement, data quality, operational work state and publication lifecycle. A ratio or distance describes an observation against a named reference, not the strength of an investment opportunity. No weighting by freshness, popularity, commercial preference, event count or subsequent returns. Do not convert unlike units to a common scale. Preserve direction and source precision. Missing is not zero. No magnitude can change eligibility, hide a valid event, prioritize a notification or substitute for required evidence. Required evidence missing blocks publication; optional descriptive evidence missing does not erase a valid event. Rights restrictions override display and retention.

## 3. Mandatory B0 evidence

All three rules require 21 compatible completed eligible daily candles, including current and previous 20. No skipped expected gaps, synthetic candles or incompatible series. Current bar excluded from baseline. Use approved IND-001–004 and exact catalog predicates; this document does not modify thresholds.

| Event | Required native evidence | Predicate |
|---|---|---|
| EVT-001 VOLUME_SPIKE | Current volume, prior sum/mean, relative volume, window and units | Positive prior sum S and 20 × V > 2 × S |
| EVT-002 PRICE_HIGH_BREAKOUT | Current close C, prior maximum high U, window and units | C > U |
| EVT-003 PRICE_LOW_BREAKDOWN | Current close C, prior minimum low L, window and units | C < L |

Zero prior mean makes EVT-001 unavailable; equality is not matched. Relative volume is 20 × V / S, in multiples. Prefer a verified equivalent provider observation only through approved source/method change control; never silently substitute. Preserve exact operands and revision lineage. No assumption that provider volume units are shares.

## 4. Optional descriptive measurements

Proposed for owner approval as optional evidence, not new mandatory B0 dependencies or ranking metrics. All examples synthetic. Use only compatible verified observations and positive price denominators. If optional arithmetic cannot be represented safely, disclose unavailable while retaining valid required evidence.

| Event | Measurement | Unit | Example |
|---|---|---|---|
| EVT-001 | Relative volume | Multiple | 3,400,000 / 1,000,000 = 3.4× |
| EVT-002 | 100 × (C − U) / U | Signed percent | 1050 vs 1020 = +2.941176…% |
| EVT-003 | 100 × (C − L) / L | Signed percent | 950 vs 980 = −3.061224…% |
| EVT-004 | 30 − current RSI | RSI points | 32 → 28: 2 points below |
| EVT-005 | Current RSI − 70 | RSI points | 68 → 72: 2 points above |

RSI distances apply only to enabled verified B1 matches. They are not the change from the previous observation, percentages, percentiles or price returns. Keep breakdown distance negative; no absolute-value ranking. Historical boundaries are not targets or suggested transaction levels. Label locally computed distances Seeknail-derived. No clipping, normalization or common 0–100 scale.

## 5. Conditional B1 and deferred families

EVT-004–009 remain disabled until individual activation, verified provider contracts, rights, quota and cost approval. RSI(14), EMA20/50 and candidate MACD 12/26/9 are required contract parameters, not confirmed provider defaults. Require comparable adjacent eligible sessions, all required components, verified units, methodology, finality and revision lineage. Use provider values as supplied. EMA and MACD evidence contains previous/current paired components and crossing comparisons; no additional histogram dependency, normalized spread or score. Missing components make enabled evaluation unavailable; no local or AI fallback. B0 independent of stats failure. EVT-010–013 remain deferred; no Bollinger, ATR or relative performance methodology approved here.

## 6. Numerical policy

Apply approved NUM-BASIC-v1 from INDICATOR_SPEC v0.2.0. Preserve exact decimal inputs; exact sums, products, differences and comparisons. Retain numerator/denominator for nonterminating divisions; 34 significant digits, half-even, for derived decimal representation only. Physical bounds and libraries remain for architecture validation. Reject nonfinite or unrepresentable values, overflow and silent underflow. No epsilon. Display rounding never controls evaluation or ordering. Show additional digits or exact comparison explanation if rounding obscures a strict threshold. Example 2.000001 may display 2.00× but remains matched; exactly 2 is not matched. Provider precision is not reconstructed.

## 7. Neutral discovery and pagination

Radar default total order: observation session descending, canonical qualified symbol ascending, event type code ascending, stable event ID ascending. Use deterministic ordinal comparison of normalized keys, not locale-dependent collation. Use the verified session ordering, not receipt, detection or publication time. Filters by symbol, event type and date preserve ordering. Historical corrections discovered today retain historical observation session. No paid boost, personalization, popularity, magnitude, urgency or event-count ranking. Multiple event types are independent observations, not votes to transact. No duplicate active revisions or competing rule variants.

Pagination uses a consistent authorized snapshot/revision and filter set. If correction or rights changes invalidate it, restart with disclosure rather than mixing revisions or exposing invalidated evidence. A snapshot cannot override current rights or suspension. Only active publishable confirmed/corrected revisions appear in ordinary Radar. Historical visibility and reinstatement detail deferred to EVENT_LIFECYCLE. Synthetic same-session order: IDX:ANTM PRICE_HIGH_BREAKOUT, IDX:BBCA VOLUME_SPIKE, IDX:TLKM PRICE_LOW_BREAKDOWN. This is symbol order, not investment ranking.

## 8. Pulse and future ordering boundary

FR-011 basic Pulse presents compatible verified quote observations and factual counts for disclosed supported subset; missing observations are not unchanged. FR-012 breadth and FR-013 movers remain conditional. Verified movers may use disclosed observed metric and period with deterministic ties, coverage and limits; never infer provider sort semantics or describe as best stocks. Do not turn Pulse into Radar ranking. No new mover entitlement or dependency. Future same-type user-selected magnitude ordering is deferred; any reconsideration requires separate scope, comparability, missing-value, UX, rights and legal approval. No cross-type leaderboard or automatic notification priority.

## 9. Historical rarity research boundary

The old RARITY-v1 252-session midrank methodology, reference distribution, 273-candle and 367-candle minima and percentile presentation are superseded as active requirements. Preserve original v0.1.0 for historical traceability only. No percentile computation, reference distribution schema, backfill, retention extension, worker, API field or entitlement authorized. Historical descriptive research may be reconsidered through HISTORICAL_EVENT_STUDIES with explicit owner approval, verified rights, methodology and user comprehension review, and legal/capacity gates. No proprietary score even in paid tiers; any change to ADR-001 requires a new approved ADR. A percentile is not a future outcome probability. No optimization against future returns. Historical studies are not a prerequisite for B0 or B1.

## 10. Logical evidence and provenance

Reuse DD-14 event evidence, DD-20 derived observation, DD-10 provider indicator value and DD-15 provenance. No new score record or physical schema. Each displayed measurement must resolve to the active event revision, evaluation, instrument/series/session/timeframe, method or provider contract, parameter set, exact operands, ordered input revision set, units, window, source, timing, rights and limitations. Use existing canonical field names and outcome conventions. Optional measurement unavailable retains reason and known lineage; no invented references. Evidence and public representation must agree. No generic score, confidence, rank_of_stock, predicted_return or recommendation fields in public or internal analytical contracts. Operational quality metrics remain separate. No credentials or unauthorized raw payloads in evidence.

## 11. Corrections and publication

DD-19 corrections invalidate affected evidence and derived measurements. B0: own session and up to next 20 eligible sessions according to actual field dependencies. B1: corrected session and next eligible crossing plus additional provider-revised observations and their dependencies. No local recursive replay. Re-evaluate matches and nonmatches; suspend suspect publication, fence stale workers and caches, validate current authoritative revisions before commit/publication. A corrected event may receive updated evidence; a retracted or suspended event cannot retain active published magnitude. Equivalent replay is idempotent. Rule/method changes are not ordinary corrections. Preserve authorized lineage; rights revocation blocks affected publication and applies retention policy. No silent mixing of versions. Full reinstatement rules deferred.

## 12. UX, free evidence and AI

Use beginner-friendly Indonesian labels: Nilai Pengamatan, Volume relatif, Jarak dari tertinggi 20 sesi, Jarak dari terendah 20 sesi, Jarak RSI dari ambang. Show observation date, reference period, units, provenance, freshness, coverage and limitations. Deterministic templates; no causal speculation. Example: “Volume perdagangan mencapai 3,4 kali rata-rata 20 sesi sebelumnya.” Optional signed distance: “Harga penutupan 3,06% di bawah terendah 20 sesi sebelumnya.” Explain direction with text; no stars, medals, score gauges, traffic-light ratings or urgency badges. No best-stock or strong-buy labels. Both summary and technical evidence remain free across future tiers. No paid marketing promising returns. Future AI may explain authorized verified observations after separate rights/privacy/legal/safety/budget gates; no missing indicator fallback, forecasts, recommendations or scores. No AI in beta. Disclaimer alone is not legal clearance.

## 13. Operational validation and release gates

Keep EVT-M01–08, DAT metrics and TRU-006/007 separate from native measurements. Precision/recall measure correct condition detection, not profitable trades. Frozen expected manifest includes unavailable, pending and failed entries; disabled/deferred excluded. Optional measurement absence does not alter denominator. Test deterministic ordering, boundary precision, revision consistency, evidence access and beginner comprehension. M00 documentation reconciliation and M01 provider/legal feasibility plus explicit owner implementation approval remain prerequisites. M03 requires engine correctness, not scoring. External release requires separate approval and written rights. No new costs, capacity, dates or entitlements committed.

## 14. Acceptance fixtures

All synthetic, NOT RUN. Preserve SCR-T01–32; obsolete rarity arithmetic fixtures explicitly superseded by boundary tests, not active methodology. Independent reference and integration tests required before relevant activation.

| ID | Scenario | Expected |
|---|---|---|
| SCR-T01 | 3.4m / 1m volume | 3.4×, matched |
| SCR-T02 | Exactly 2× | Not matched; no event |
| SCR-T03 | Zero baseline | Unavailable, no infinity |
| SCR-T04 | 1050 vs 1020 | +2.941176…%, matched |
| SCR-T05 | 950 vs 980 | -3.061224…%, matched |
| SCR-T06 | Verified enabled B1 RSI 32→28 | Lower distance 2 points, not return |
| SCR-T07 | Verified enabled B1 RSI 68→72 | Upper distance 2 points |
| SCR-T08 | Verified enabled B1 RSI 28→27 | No new crossing |
| SCR-T09 | Rounded ratio 2.00 from 2.000001 | Matched; disclose boundary |
| SCR-T10 | Missing required input | Unavailable, not zero |
| SCR-T11 | Incompatible adjustment | Block affected measurement |
| SCR-T12 | Three event types same session | Three independent events, no composite |
| SCR-T13 | Same event replay | No duplicate |
| SCR-T14 | Older observation discovered today | Ordered by observation session |
| SCR-T15 | Equal session and symbol | Deterministic event-code/ID order |
| SCR-T16 | Pagination revision invalidated | Restart/disclose; no mixed revisions |
| SCR-T17 | Future rarity disabled | No score fields or dependency in B0 |
| SCR-T18 | Old midrank arithmetic requested | Superseded; no rarity computation |
| SCR-T19 | Old equal-reference percentile requested | Superseded; no percentile output |
| SCR-T20 | Old extreme percentile requested | Superseded; no percentile output |
| SCR-T21 | 252-session reference backfill requested | Superseded; no new backfill |
| SCR-T22 | Old reference distribution schema requested | Superseded; no schema |
| SCR-T23 | Future candle added | Earlier native measurement unchanged absent correction |
| SCR-T24 | Historical nonmatches requested for rarity | Deferred; no rarity job |
| SCR-T25 | Mixed methodology or units | Block incompatible measurement |
| SCR-T26 | Historical correction | Invalidate dependent native evidence; no recursive replay |
| SCR-T27 | Event retracted | No active measurement |
| SCR-T28 | Rights revoked | Block affected publication/retention per policy |
| SCR-T29 | Copy calls percentile profit probability | Reject |
| SCR-T30 | Paid feature hides essential evidence | Reject |
| SCR-T31 | Direction shown only by color | Reject |
| SCR-T32 | Default feed ordered by magnitude | Reject |
| SCR-T33 | Disabled B1 and stats failure | B0 independent |
| SCR-T34 | Enabled B1 missing previous value | Unavailable; denominator retained |
| SCR-T35 | Provider rating offered as substitute | Reject |
| SCR-T36 | Optional distance unavailable | Retain valid required evidence |
| SCR-T37 | Rounded distance obscures boundary | Disclose exact comparison |
| SCR-T38 | Stale worker after correction | Reject stale publication |
| SCR-T39 | Provider equivalent lacks lineage | No silent substitution |
| SCR-T40 | Paid boost or personalized ordering | Reject |
| SCR-T41 | Pulse movers not activated | No mover dependency |
| SCR-T42 | Hidden score in SQL/library/AI | Reject |
| SCR-T43 | Rights change during pagination | Invalidate snapshot and block affected evidence |
| SCR-T44 | M01 unresolved | No production implementation authorization |

## 15. Decisions and changelog

Proposed for approval: retain native evidence, optional signed price and RSI threshold distances, deterministic neutral ordering and snapshot invalidation; adopt approved NUM-BASIC-v1; retire active rarity methodology and defer future ordering; preserve 32 fixture IDs with explicit supersession and add SCR-T33–44. No new B0 predicate or financial scoring. Original v0.1.0 unchanged. Approval recorded in conversation. No live API calls, application code, acceptance execution, legal verification or measured savings. Provider history, finality, rights, quotas, costs and legal classification remain unresolved. After approval, reconcile all 25 artifacts and dependency references before closing Wave D2 and resuming artifact 026 EVENT_LIFECYCLE. M01 remains separate.
