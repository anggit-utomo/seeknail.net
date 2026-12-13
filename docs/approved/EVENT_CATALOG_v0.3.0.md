---
project: Seeknail
document: EVENT_CATALOG
version: 0.3.0
status: draft
last_updated: '2026-12-13'
depends_on:
- ADR-001.md@1.0.0
- ADR-001_RECONCILIATION_AUDIT.md@0.1.0
- ADR-002.md@0.1.0
- ADR-003.md@0.1.0
- ADR-004.md@0.1.0
- ADR-005.md@0.1.0
- ADR-006.md@0.1.0
- ADR-007.md@0.1.0
- ADR-008.md@0.1.0
- ADR-009.md@0.1.0
- ADR-010.md@0.1.0
- API_DESIGN.md@0.3.0
- API_QUOTA_STRATEGY.md@0.2.0
- BACKGROUND_JOBS.md@0.2.0
- BRAND_GUIDELINES.md@0.4.0
- COMPLIANCE_POLICY.md@0.1.0
- DATABASE_DESIGN.md@0.2.0
- DATA_DICTIONARY.md@0.2.0
- DATA_INGESTION.md@0.2.0
- DATA_LICENSING.md@0.1.0
- DATA_PROVIDER.md@0.2.0
- DATA_QUALITY.md@0.2.0
- DESIGN_SYSTEM.md@0.3.0
- EQUTICKS_API_REFERENCE.md@0.2.0
- EVENT_CATALOG.md@0.2.0
- EVENT_ENGINE_SPEC.md@0.3.0
- EVENT_LIFECYCLE.md@0.1.0
- EVENT_SCORING.md@0.2.0
- FEATURE_MATRIX.md@0.3.0
- FUNCTIONAL_REQUIREMENTS.md@0.3.0
- HISTORICAL_EVENT_STUDIES.md@0.1.0
- INDICATOR_SPEC.md@0.2.0
- INFORMATION_ARCHITECTURE.md@0.3.0
- J0_OWNER_POLICY_DECISIONS.md@0.1.0
- M00_FINAL_DOCUMENTATION_AUDIT.md@0.1.0
- NON_FUNCTIONAL_REQUIREMENTS.md@0.2.0
- PAGE_SPECIFICATIONS.md@0.3.0
- PRD.md@0.3.0
- PRODUCT_GLOSSARY.md@0.2.0
- PRODUCT_SCOPE.md@0.2.0
- SECURITY.md@0.3.0
- SUCCESS_METRICS.md@0.3.0
- TESTING_STRATEGY.md@0.2.0
- USER_JOURNEYS.md@0.3.0
- WIREFRAMES.md@0.3.0
---

# Seeknail — Technical Event Catalog

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and scope

This catalog defines proposed normative predicates, evidence and acceptance fixtures for the three required B0 technical events. It resolves comparison equality and repeat-detection behavior left open by EVENT_ENGINE_SPEC. B1 entries are conditional specifications, not release commitments. Future entries are placeholders only. Approval of this document does not activate a rule, establish provider feasibility or authorize public release. All examples are synthetic.

Technical events describe completed market observations, not recommendations, forecasts, investment suitability, entry/exit levels or expected profits. No universal score, combined trading signal, predictive confidence or AI dependency in B0. All B0 events and essential evidence are free in public beta. Initial coverage is verified supported IDX equities, daily completed bars only. Pro/Plus entitlements remain provisional.

## 2. Registry

| Feature ID | Event code | Category | Scope |
|---|---|---|---|
| EVT-001 | VOLUME_SPIKE | Volume | B0 |
| EVT-002 | PRICE_HIGH_BREAKOUT | Price | B0 |
| EVT-003 | PRICE_LOW_BREAKDOWN | Price | B0 |
| EVT-004 | RSI_LOWER_THRESHOLD_CROSSING | Momentum | B1 conditional |
| EVT-005 | RSI_UPPER_THRESHOLD_CROSSING | Momentum | B1 conditional |
| EVT-006 | EMA_UPWARD_CROSSOVER | Trend | B1 conditional |
| EVT-007 | EMA_DOWNWARD_CROSSOVER | Trend | B1 conditional |
| EVT-008 | MACD_UPWARD_CROSSOVER | Momentum | B1 conditional |
| EVT-009 | MACD_DOWNWARD_CROSSOVER | Momentum | B1 conditional |
| EVT-010 | BOLLINGER_BANDWIDTH_CONTRACTION | Volatility | F |
| EVT-011 | ATR_EXPANSION | Volatility | F |
| EVT-012 | Relative outperformance (code TBD) | Relative performance | F |
| EVT-013 | Relative underperformance (code TBD) | Relative performance | F |

Feature IDs and established codes are preserved. Each activated rule has DD-11 identity, immutable parameters, methodology and input specification references, effective session boundary and status. No draft rule may publish. Candidate parameter sets below are proposed v1 defaults, not active versions. B0 has no user-editable thresholds. B1 remains disabled until separately approved and tested.

## 3. Shared mathematical contract

Let t be the target eligible completed session; t-1 is its immediately preceding eligible session in the verified calendar/eligibility sequence, not the preceding calendar date or arbitrary returned row. H, L, C, V are canonical high, low, close and volume. W20(t) is the ordered set t-20 through t-1. Require all 20 observations for rolling rules plus a validated current candle. Holidays and verified ineligible sessions are excluded; missing expected bars or unknown eligibility cannot be skipped. No synthetic fills, zero substitution, interpolation or future observations.

Require verified instrument identity, completed daily candles, compatible currency/units, adjustment basis, authorized inputs and exact revision lineage. A split or other corporate action is not inferred from price changes; unresolved compatibility makes affected rules unavailable. Zero volume is valid only if verified as such. Missing volume is not zero. All comparisons use methodology-defined computational values, not display-rounded values. Exact logical decimal operands govern comparisons; display rounding is separate. Physical precision and provider contract representation belong to the revised INDICATOR_SPEC. No local indicator seed, smoothing, warm-up or recursive calculation is authorized. No arbitrary epsilon or tolerance may change a predicate. Invalid, undefined or nonfinite required inputs yield unavailable; a valid false predicate yields not_matched. Pending or failed work is operationally distinct.

Proposed crossing convention: upward crossing of A relative to B means A_prev <= B_prev AND A_now > B_now; downward means A_prev >= B_prev AND A_now < B_now. Arrival at equality is not a crossing. Departure from equality into the strict target side counts, including after multiple equal sessions. This is a two-session convention, not a requirement to have visited the opposite strict side earlier. Both previous and current values must be valid, comparable and consecutive eligible observations. A return to equality followed by another departure can create a new crossing. No persistent-side repeat events. Rolling price/volume rules instead evaluate each session independently; consecutive matches are distinct observations, not necessarily first breakouts or fresh crossings.

## 4. B0 — Volume Spike (EVT-001)

Public label: Lonjakan Volume. Parameters: lookback_sessions=20; multiplier=2; timeframe=D. Compute S=sum(V_i for i in W20), M=S/20, R=V_t/M. Require S>0 and all volumes nonnegative, verified and comparable. Match iff V_t > 2*M (equivalently 20*V_t > 2*S using mandatory exact arithmetic). Exactly 2 is not matched. If M=0, outcome unavailable even if current volume is positive; do not show infinity or an invented ratio. Current zero with positive baseline is not matched. Repeated matches on distinct sessions are allowed.

Evidence: current_volume, baseline_volume_sum, baseline_mean_volume, relative_volume, multiplier, lookback_sessions, window start/end session, volume unit, exact operands and result. Canonical IDX shares only after provider unit mapping verified; no assumed lot conversion. Retain exact inputs or approved reproducibility mechanism. Display ratio and mean with documented rounding; near-threshold display must not imply a contradictory comparison.

Synthetic Ringkasan: “Volume perdagangan pada sesi ini mencapai 3,4 kali rata-rata volume selama 20 sesi perdagangan sebelumnya.” Detail teknikal: 3.400.000 saham; rata-rata 1.000.000 saham; ambang lebih dari 2 kali. Do not infer accumulation, institutional buying or future price direction. Minimum logical history: 21 eligible candles.

## 5. B0 — 20-session High Breakout (EVT-002)

Public label: Penembusan Tertinggi 20 Sesi. Parameters: lookback_sessions=20; timeframe=D. Compute U=max(H_i for i in W20). Match iff C_t > U. Equality is not matched. Intraday high above U with close at/below U is not matched. No previous-close crossing prerequisite: a second consecutive qualifying close is a distinct session event. The rolling maximum excludes the current candle and is not an all-time high or forecast resistance.

Evidence: current_close, prior_high, lookback_sessions, window start/end, prior high occurrence sessions (all tied sessions in chronological order, with exact revision lineage and reproducible window), currency, adjustment basis, comparison result. Optional derived difference C_t-U and percentage 100*(C_t/U-1) only if U>0 and calculation version specified. Minimum logical history: 21 eligible candles.

Synthetic Ringkasan: “Harga penutupan sesi ini adalah Rp1.050, lebih tinggi dari harga tertinggi Rp1.020 selama 20 sesi perdagangan sebelumnya.” Do not claim continuation, confirmed trend, entry opportunity or target price.

## 6. B0 — 20-session Low Breakdown (EVT-003)

Public label: Penembusan Terendah 20 Sesi. Parameters: lookback_sessions=20; timeframe=D. Compute L20=min(L_i for i in W20). Match iff C_t < L20. Equality is not matched. Intraday low below L20 with close at/above L20 is not matched. No previous-close prerequisite; consecutive qualifying sessions may each match. Minimum logical history: 21 eligible candles.

Evidence: current_close, prior_low, lookback_sessions, window start/end, all tied prior low occurrence sessions in chronological order, with exact revision lineage, currency, adjustment basis, comparison result. Optional signed difference and percentage only with valid positive denominator and versioned calculation. Synthetic Ringkasan: “Harga penutupan sesi ini adalah Rp950, lebih rendah dari harga terendah Rp980 selama 20 sesi perdagangan sebelumnya.” Do not claim impending losses, sell urgency or a stop-loss level.

## 7. Conditional B1 — RSI threshold crossings (EVT-004/005)

Public labels: RSI Menembus Ambang Bawah / RSI Menembus Ambang Atas. Parameters: period=14; lower_threshold=30; upper_threshold=70; timeframe=D. RSI is a dimensionless indicator on a 0–100 scale, not a probability or a percentage return. Use two consecutive valid provider-supplied RSI values under the same verified DD-10 contract, methodology, parameter set and compatible series. Provider history requirements are unverified; no local candle-to-RSI computation is permitted. Invalid or unavailable RSI blocks evaluation.

EVT-004 matches iff RSI_prev >= 30 AND RSI_now < 30. EVT-005 matches iff RSI_prev <= 70 AND RSI_now > 70. Current equality does not match either crossing. Previous equality followed by strict departure counts. Staying below 30 or above 70 does not create another event. A jump from below 30 to above 70 matches the upper event only; the reverse matches the lower event only. No additional recovery-crossing rules are authorized.

Evidence: previous_rsi, current_rsi, previous_session_id, current session, period, threshold, both comparison operands/results, indicator methodology/version and exact lineage including provider contract and observation revision IDs. Explain the two values and threshold, not a buy/sell interpretation.

Synthetic Ringkasan lower: “RSI turun dari 32 menjadi 28 dan melewati batas 30. RSI adalah indikator yang membantu menggambarkan perubahan kekuatan pergerakan harga.” Upper: “RSI naik dari 68 menjadi 72 dan melewati batas 70.” Both detail layers disclose period 14 and methodology. Do not use oversold/overbought as event labels or imply reversal. Conventional terms may be explained neutrally in the glossary.

## 8. Optional B1 — crossover events

| ID | Proposed predicate | Parameters and dependencies |
|---|---|---|
| EVT-006 | EMA20_prev <= EMA50_prev AND EMA20_now > EMA50_now | EMA fast 20, slow 50, close series |
| EVT-007 | EMA20_prev >= EMA50_prev AND EMA20_now < EMA50_now | Same |
| EVT-008 | MACD_prev <= signal_prev AND MACD_now > signal_now | Candidate MACD 12/26/9, close series |
| EVT-009 | MACD_prev >= signal_prev AND MACD_now < signal_now | Same |

MACD 12/26/9 is a new proposed conventional default, not inherited approval. Provider methodology, parameters, component units, finality and revision behavior must be verified in the revised INDICATOR_SPEC. MACD 12/26/9 remains a candidate contract, not a verified provider default. No local initialization, smoothing or warm-up. Require both lines at both consecutive sessions with compatible methodology and complete dependencies. Equality convention follows section 3. Evidence includes all four values, units, parameters, previous/current session, both comparisons and lineage. MACD signal line is a mathematical term, not a transaction instruction. Labels: Persilangan EMA ke Atas/ke Bawah; Persilangan MACD ke Atas/ke Bawah. Example: “EMA 20 sesi bergerak dari posisi di bawah atau sama dengan EMA 50 sesi menjadi lebih tinggi.” For MACD use “garis MACD” and “garis sinyal MACD” with glossary explanation. Do not call these golden buy signals or bearish sell signals. B1 may be released free during beta only after separate scope, feasibility, testing and owner approval; it must not delay B0.

## 9. Future research entries

EVT-010 bandwidth contraction requires verified provider bandwidth measurements and separately approved reference distribution, threshold and zero-denominator policy. EVT-011 ATR expansion requires verified provider ATR measurements and separately approved comparison baseline. Neither authorizes local financial indicator calculation. EVT-012/013 require a licensed benchmark, aligned sessions, comparable return/adjustment basis, horizon and missing-data policy. No predicates, parameters, production codes for relative events, entitlement or release dates are committed here. Do not implement these placeholders. Additional events, intraday, custom rules and historical event studies require separate approval. No universal intensity score in B0.

## 10. Evidence, identity and publication

Apply DD-10–15 and EVENT_ENGINE_SPEC: exact input revision set, rule/parameter/manifest versions, named typed measured values and units, condition operands/operators/results, lookback/methodology, provenance and limitations. Common public fields include instrument, session, timeframe, source, observation/detection timestamps, freshness and correction state. Templates use Indonesian locale formatting and glossary labels; preserve precise comparison near thresholds, with more digits or explicit comparison if rounding obscures it. All copy is proposed and requires beginner comprehension and legal review. Include neutral context: “Kejadian teknikal ini menjelaskan kondisi yang telah terjadi, bukan prediksi harga atau rekomendasi transaksi.” No fabricated cause, urgency or trade action. No essential evidence paywall.

Logical identity is instrument + timeframe + session + event type + rule version. Multiple distinct event types on one session may coexist; no combined score or suppression based on direction. Replays do not duplicate events. Corrections re-evaluate the corrected session and next 20 eligible sessions as applicable for B0, and adjacent B1 crossings plus any broader provider revisions. A match with changed evidence produces corrected revision; verified non-match retracts; unavailable correction suspends affected publication, not a false negative. Full transitions governed by accepted EVENT_LIFECYCLE and ADR-005; see §17. Rule version changes are not data corrections. Neutral session-descending, canonical qualified symbol ordinal-ascending, event type and stable ID ascending ordering; disclose partial coverage. Do not use quote snapshots or provider aggregate ratings to confirm events.

## 11. Acceptance fixtures

All fixtures are synthetic specifications, NOT RUN. M=matched, N=not_matched, U=unavailable. Assume valid eligible inputs and separately enabled B1 rules unless specified. For rolling fixtures, unspecified prior values are constructed to satisfy the stated baseline, with consistent OHLC and verified units. For RSI/crossover fixtures, supplied indicator values test predicates only; independent provider-contract and supplied-value comparison fixtures are required in revised INDICATOR_SPEC; no candle-to-indicator oracle is authorized. No actual stock data implied.

| ID | Rule | Fixture | Expected |
|---|---|---|---|
| CAT-T01 | 001 | 20 prior volumes each 1m; current 3.4m | M, ratio 3.4 |
| CAT-T02 | 001 | same baseline; current 2m | N |
| CAT-T03 | 001 | same baseline; current 2,000,001 | M even if display rounds to 2.00 |
| CAT-T04 | 001 | same baseline; current 0 verified | N |
| CAT-T05 | 001 | all 20 prior volumes zero; current 100 | U |
| CAT-T06 | 001 | missing prior volume | U |
| CAT-T07 | 002 | prior max 1020; close 1050 | M |
| CAT-T08 | 002 | prior max 1020; close 1020 | N |
| CAT-T09 | 002 | prior max 1020; current high 1050, close 1010 | N |
| CAT-T10 | 003 | prior min 980; close 950 | M |
| CAT-T11 | 003 | prior min 980; close 980 | N |
| CAT-T12 | 003 | prior min 980; current low 950, close 990 | N |
| CAT-T13 | 002/003 | only 19 eligible prior candles | U |
| CAT-T14 | 004 | 32→28 | M |
| CAT-T15 | 004 | 30→29 | M |
| CAT-T16 | 004 | 32→30 | N |
| CAT-T17 | 004 | 28→27 | N |
| CAT-T18 | 005 | 68→72 | M |
| CAT-T19 | 005 | 70→71 | M |
| CAT-T20 | 005 | 68→70 | N |
| CAT-T21 | 005 | 72→74 | N |
| CAT-T22 | 004/005 | previous RSI unavailable | U |
| CAT-T23 | 004/005 | RSI outside 0–100 or nonfinite | U |
| CAT-T24 | 004/005 | 29→71 | N/M respectively |
| CAT-T25 | 004/005 | 71→29 | M/N respectively |
| CAT-T26 | 001–003 | missing expected session inside window | U |
| CAT-T27 | 001–003 / 004–009 | required current candle or provider indicator incomplete | U |
| CAT-T28 | all | incompatible adjustment or unresolved split | U |
| CAT-T29 | 001–003 | two distinct consecutive sessions each satisfy own window | two distinct events |
| CAT-T30 | all | replay identical inputs | no duplicate |
| CAT-T31 | 001 | corrected ratio 3.4→1.8 | N; retract prior event |
| CAT-T32 | all | future candle appended | prior as-of result unchanged |
| CAT-T33 | 006/008 | lines equal previously; A_now>B_now | M if activated |
| CAT-T34 | 007/009 | lines equal previously; A_now<B_now | M if activated |
| CAT-T35 | 006–009 | current lines equal | N if activated |
| CAT-T36 | 006–009 | prior/current same strict target side | N if activated |
| CAT-T37 | 006–009 | one line unavailable | U if activated |
| CAT-T38 | all | evidence comparison contradicts outcome | block publication |
| CAT-T39 | all | explanation implies buy/sell or predicted return | block output |
| CAT-T40 | 001–003 | verified holiday inside calendar interval, 20 eligible prior observations intact | evaluate normally |

Additional integration checks: all tied extrema chronological and reproducible; current bar excluded from baseline; missing history not silently compressed; equality after multiple equal sessions; multiple event types on one session; stale worker rejection; rights revocation; partial coverage copy; display rounding and Indonesian comprehension. Use independent basic arithmetic and supplied-value comparisons, not production code as its own oracle or independent financial indicator formulas. Record fixture version, rule/manifest version, expected and actual outcome/evidence, environment and reviewer. CAT tests supplement ENG-T01–40, FR-023/025, DQ-12/16/18 and NFR-006–010/035/037; they do not replace them.

## 12. Activation, provenance and coverage contract

B0 requires all 21 compatible completed eligible daily bars for each rule, even if a subset of fields could suffice mathematically. Validate required values, calendar, identity, finality, units, adjustment, rights and revision lineage under DQ-01–22. The volume comparison uses exact 20 × current volume > 2 × prior sum; the ratio is evidence, never a ranking. Record DD-20 source/method version, operands and window. Prefer a provider equivalent only when its definition, exact window, lineage and rights are verified and an approved method version permits it; never silently switch sources. Optional signed price differences are native measurements, not scores, and require approved representation and evidence.

B1 is disabled by default. Each activation requires verified DD-10 provider contract, compatible previous/current eligible sessions, all required components, methodology, parameters, units, source/receipt times, finality, revisions, rights, quota and cash capacity (QTA-007), independent fixtures and owner approval. A current-only snapshot, aggregate rating, stale value or mismatched parameters cannot establish a crossing. The supplied API report observed HTTP 502 for stats and only two daily candles; neither proves permanent endpoint failure or production readiness. No local formula, chart plugin, SQL, library or AI fallback. Optional failures do not block unrelated B0.

Freeze DD-21 expected instrument/session/rule/version combinations before evaluation. Disabled/deferred rules are excluded prospectively; enabled missing inputs remain unavailable in the denominator. Pending and failed are distinct DD-22 operational outcomes. Report matched plus not_matched divided by expected, with unavailable/pending/failed separately; zero denominator is N/A. Never shrink a frozen manifest after an incident. No-match copy must disclose partial coverage. Rule activation and retirement are versioned prospective changes, not historical data corrections.

Evidence must identify provider observations versus derived observations, exact input revisions, rule and manifest versions, method, units, session, source, receipt and detection timestamps as available, comparison and limitations. Unknown timestamps remain unknown; required missing semantics block affected evaluation. Evidence is free. Neutral order: observation session descending, canonical qualified symbol ordinal ascending, event type code ascending, stable event ID ascending. No composite, cross-type attractiveness ranking, advisory rating, profit probability or predictive confidence. Future AI is outside beta and cannot supply missing values. Indonesian templates are factual and deterministic; legal and comprehension review remain pending.

Correction processing includes previous nonmatches, fences stale workers and publication generations, and suspends affected active output when evidence is unresolved. Reconcile corrected/retracted events across Radar, Explorer and direct links; no recursive local indicator replay. Detailed lifecycle transitions are governed by accepted EVENT_LIFECYCLE (artifact 026) and ADR-005; see §17.

## 13. Additional acceptance fixtures

| ID | Scenario | Expected |
|---|---|---|
| CAT-T41 | B1 disabled, stats returns 502 | Excluded from manifest; B0 independent |
| CAT-T42 | Enabled B1 current-only provider RSI | U; no fallback |
| CAT-T43 | Provider EMA parameters or units differ across sessions | U |
| CAT-T44 | MACD aggregate rating instead of line and signal | U; rating not published |
| CAT-T45 | Provider observations not adjacent eligible sessions | U |
| CAT-T46 | B1 activation without rights or verified quota | Remain disabled |
| CAT-T47 | 21 returned bars but unknown finality or adjustment | U |
| CAT-T48 | Provider equivalent changes source without approved version | Block substitution |
| CAT-T49 | Frozen manifest 300 expected, 240 valid, 40 unavailable, 10 pending, 10 failed | 80% coverage; denominator preserved |
| CAT-T50 | Corrected prior nonmatch becomes match | Re-evaluate; publish only with valid evidence |
| CAT-T51 | Provider revision races stale publication | Reject stale generation; suspend affected output if unresolved |
| CAT-T52 | Hidden RSI calculation, AI fallback or score | Reject prohibited processing |

All 52 fixtures are proposed specifications, not executed tests. Trace DQ-19–22, DD-10/20–22, QTA-007, ENG-T29–40, FR-023–025 and NFR-037.

## 14. Decisions and release gates

Proposed for approval: strict rolling comparisons; zero baseline unavailable; inclusive previous-side/strict current-side crossing convention; repeated rolling matches allowed per distinct session; fixed B0 parameters; glossary labels; evidence fields; conditional B1 MACD 12/26/9; 52 acceptance fixtures. No changes to previous artifacts. Provider indicator contracts, exact physical numerical representation, physical schemas, rule activation, retention and lifecycle details remain open. Provider schemas, volume units, history, finality, adjustments, commercial rights, quotas and cost remain unverified. No live API calls, application implementation or executed tests. Indonesian counsel must review actual product and copy before external use; this catalog is not legal clearance.

M03 requires approved provider indicator contract specification and scoring boundary, independent basic arithmetic/provider-comparison and integration fixtures, alongside M01/M02 dependencies. M06/M07 external release gates remain separate. M00 reconciliation, M01 acceptance and owner authorization precede production implementation. Next artifact: INDICATOR_SPEC.md v0.2.0; then EVENT_SCORING.md v0.2.0. Artifact 026 remains paused until Wave D2 is approved.

## 15. Revision record

Preserved EVT-001–013 and CAT-T01–40 identifiers; moved EVT-004/005 to conditional B1 under approved scope; retained strict rolling and crossing predicates, replaced local indicator dependencies with provider contracts, added CAT-T41–52 and explicit activation/coverage contract. Original v0.1.0 unchanged. Draft pending owner approval.


## 16. J4.3 — controlling rule and numerical reconciliation

Sections 16–20 control conflicting historical proposal and workflow language; original registry, thresholds, exclusions, synthetic examples and fixture rows remain intact. ADR-001 D01–05, ADR-005, A01–04, EVENT_ENGINE_SPEC v0.3.0 and DATABASE_DESIGN v0.2.0 govern. No new methodology or rule activation. NUM-BASIC-v1 parses finite decimals exactly, without binary floating-point conversion; sums, products, extrema and predicates are exact. Nonterminating ratios retain exact numerator and positive denominator. Derived decimal representation uses 34 significant digits, round-half-even only; no epsilon, tolerance or rounded comparison exception. Reject invalid, nonfinite or unrepresentable required inputs; do not silently truncate. Physical bounds, library and round-trip verification remain open. Display additional precision or explicit comparison when rounding obscures a boundary.

EVT-001–003 require current plus previous 20 compatible completed eligible daily bars, with current excluded from baseline. Missing expected sessions cannot be skipped; no synthetic fills or future inputs. EVT-001: exact 20V > 2S, S the prior volume sum, S > 0; zero sum unavailable, verified current zero with positive sum nonmatch. EVT-002: current close strictly above prior maximum high; EVT-003: current close strictly below prior minimum low. Equality nonmatch; intraday extremes alone insufficient. All tied prior extrema retained in chronological session order with exact revisions, not a single representative. Distinct qualifying sessions may match independently. Optional native differences/ratios retain exact operands and valid denominators, not scores. DD-14/20 evidence preserves ordered input revisions, exact operands/operator/result, typed units, method, rule/parameter/manifest versions, provenance, limitations and authorized reproducibility; block publication on contradiction or unavailable required evidence.

EVT-004–009 remain disabled B1; the existing inclusive previous-side and strict current-side predicates in §§7–8 are unchanged. Require two adjacent eligible completed observations with verified provider contract, matching methodology, parameters, units, finality, lineage and rights. Missing or incompatible required component unavailable if enabled; disabled rules excluded prospectively. RSI 14/30/70 and EMA 20/50 remain conditional parameter contracts; MACD 12/26/9 candidate only, not verified provider default. No local financial indicator formulas, warm-up, recursive replay, chart/SQL/library/AI fallback, composite score, prediction or recommendation. EVT-010–013 deferred, no implementation or new codes. A04 historical progress and candidate language retained for J5 precedence index; earlier next-artifact and pause instructions in §14 are historical, not current authorization.

## 17. Frozen scope, lifecycle and neutral publication

Freeze DD-21 expected instrument/session/rule/version entries before evaluation, pin calendar, eligibility, input contract, normalization, precision and methodology. Each expected entry has exactly one current reporting bucket: matched, not_matched, unavailable, pending (including running/retry wait), failed. Disabled/deferred and verified ineligible entries excluded prospectively; unknown eligibility reconciled, not silently excluded. Missing inputs remain expected. Coverage = (matched + not_matched)/expected; zero denominator N/A. Preserve as-of reports and versioned corrections; invalidated success cannot remain current. Publication availability and freshness independent. No-match copy must not conceal incomplete evaluation or publication limits.

Stable identity: instrument_id + timeframe + session_id + event_type + rule_version. Stable event_id and original detected_at; observed_at verified market instant, never invented from receipt time. Immutable revisions subject to lawful retention/deletion, one authoritative head per identity; active selection slot excludes rule_version, at most one active publishable revision. Prospective rule activation at explicit session boundary; historical migration separately approved and fenced, no denominator rewrite. Retirement alone not retraction.

| Prior head | Accepted outcome | Required effect |
|---|---|---|
| None | matched with valid evidence | Confirmed revision; publication separately gated |
| None | nonmatch/unavailable/pending/failed | No event; retain outcome/work |
| confirmed/corrected | equivalent match | No duplicate revision; resolve only validated hold |
| confirmed/corrected | changed match or lineage | Append corrected revision |
| confirmed/corrected | valid nonmatch | Append retracted revision with reason |
| confirmed/corrected | unavailable/pending/failed during invalidation | Retain head; suspend affected publication |
| retracted | valid match | Corrected reinstatement, same ID and detection time |
| retracted | nonmatch | Remain retracted |
| retracted | unavailable/pending/failed | Remain retracted; no resurrection |
| Any | stale or unauthorized | Reject effect |

Equivalence requires exact material evidence and lineage, not equal display. Credible invalidation immediately contains affected output and advances generation. B0 own and next 20 eligible sessions as applicable, including prior nonmatches; B1 own and next eligible crossing plus dependencies of additional provider-revised observations. Calendar, identity or basis changes may require wider reconciliation; unknown impact conservatively contained. Reevaluate target approved version, not latest by default. Rights revocation withholds independently, not mathematical retraction; clearing one hold never clears others. Neutral order: observation session descending, canonical qualified symbol ordinal ascending, event type code ascending, stable event ID ascending. Corrections retain original observation session, not new first detections. No magnitude, paid boost or suitability ordering.

## 18. Orchestration, audience and evidence gates

Pure runtime-neutral PHP evaluator receives immutable inputs and approved configuration; no network, ORM, framework, cache, queue, UI or AI dependencies. PostgreSQL durable authority; bounded lease/token and generation, compute outside long transactions, atomically commit outcome/evidence/revision/head and recoverable publication intent. Atomic enqueue only when verified, otherwise transactional outbox. Ambiguous commit authoritative lookup before retry; at-least-once delivery, idempotent effects. Current worker ownership, input/rule/head/slot generation, rights and holds checked at commit and output, including cache/history/cursors. No operator forced match. Durable quota admission U + R + k <= C - S in every applicable window; ambiguous dispatched charges retained. Independent current rights/deletion/quota/configuration/correction/security authority required before reopening after restore; missing authority blocks.

J0-P02/03: guests public information and synthetic previews only, verified active research subject to current authority and rights; suspended research denied. Essential authorized evidence free, not public unrestricted. J0-P05/18 watchlist mutations blocked pending approved verified limits; P07 feedback verified active. P13–15 granular deny-default administrator grants, masked defaults, separately authorized justified audited reveal with recent authentication, independent high-risk approval bound to immutable intent and current requester/reviewer authority; no self-escalation or single operator exception. Immediate audited protective containment under explicit grant without waiting for reopening reviewer. Account/privacy/interface contracts remain outside catalog per accepted J3 and DB; no new routes, permission keys or schema. J0-P16 WMR qualifying authorized research only; ACT-001 168h from registration, eligible unverified remain denominator; ACT-002 unchanged; VER-001/002 separate first committed verification; mature D7/D30 WIB cohorts. Synthetic previews and unsuccessful renders earn no research credit; missing telemetry not zero.

R07 NFR-015: independent candidate synthetic 1.5x approved peak user request rate without provider quota overrun; separately sustain approved peak for 60 minutes. Record workload, throughput, latency, errors, resources, pool wait, backlog and graceful degradation/recovery, including HTTP/CLI/scheduler and overlap/recovery budgets. No selected peak, worker count or executed test. Evaluation readiness-to-commit and publication lag separate. Provider methodology, calendar, finality, units, adjustment, rights, quota/cost, legal and comprehension evidence remain open.

## 19. Proposed additional acceptance specifications

All NOT_RUN; supplement CAT-T01–52 without replacing original fixtures.

| ID | Scenario | Expected |
|---|---|---|
| CAT-T53 | Exact equality and just-above/below threshold with identical display | Exact predicate only; no epsilon or rounded exception |
| CAT-T54 | Nonterminating mean or ratio | Exact rational retained; 34-digit half-even representation only |
| CAT-T55 | Multiple tied highs and lows | Every tied session chronological with revision lineage |
| CAT-T56 | Qualified symbols with locale-sensitive ordering | Session descending, ordinal symbol, type and ID ascending |
| CAT-T57 | Missing expected bar among 21 returned rows | Unavailable; no compressed window |
| CAT-T58 | Provider crossing with equal prior and strict current | Match only if enabled and verified; incompatible/missing unavailable |
| CAT-T59 | Frozen manifest invalidation and zero scope | Five exclusive buckets; no stale success or shrink; zero N/A |
| CAT-T60 | Equivalent replay versus changed lineage | No duplicate versus corrected revision |
| CAT-T61 | Retracted event matches again | Corrected reinstatement with same ID and detection time |
| CAT-T62 | Rights revoked during invalidation | Independent withholding; no false retraction or hold bypass |
| CAT-T63 | Concurrent rule versions and stale worker | One active slot; stale effect rejected |
| CAT-T64 | Correction of prior nonmatch | Own and next 20 eligible B0; B1 adjacent plus provider revisions |
| CAT-T65 | Unauthorized or synthetic research render | No real evidence disclosure or research credit |
| CAT-T66 | Ambiguous commit or missing recovery authority | Lookup durable result; hold remains if authority missing |
| CAT-T67 | Separate capacity scenarios | 1.5x headroom and 60-minute approved peak measured independently |

## 20. Reconciliation and evidence boundary

R08/A01–03 catalog wording aligned with accepted engine and database contracts; A04 historical context and candidate parameters retained for J5. R07 separate capacity scenarios propagated, evidence open. Original EVT-001–013 scope and CAT-T01–52 preserved; CAT-T53–67 proposed. No formal finding closed. R01–14, ADR-001–010, A01–04, conditional J3 closure and H-J3-01–04 precedence obligations preserved. Unresolved provider, numeric implementation, schema/interface, legal, rights, security, accessibility, capacity, runtime and recovery evidence remain open. M00/M01 acceptance and explicit owner authorization precede production implementation; external release independently gated. No code, provider requests, provisioning or application tests performed. J4.4 and J4 closure require separate authorization.
