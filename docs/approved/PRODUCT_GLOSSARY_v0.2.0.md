---
project: Seeknail
document: PRODUCT_GLOSSARY
version: 0.2.0
status: draft
last_updated: 2026-12-12
supersedes: PRODUCT_GLOSSARY.md@0.1.0
depends_on:
  - PRODUCT_VISION.md@0.1.0
  - PRODUCT_PRINCIPLES.md@0.2.0
  - PRODUCT_SCOPE.md@0.2.0
  - ADR-001.md@1.0.0
  - ARTIFACT_REVISION_PLAN.md@0.1.0
---

# Seeknail — Product Glossary

**Find patterns, not predictions.**

Domain: seeknail.net

## 1. Purpose and authority

Establish a shared vocabulary for product specifications, UI, APIs, engineering, marketing, notifications and future AI outputs. Accepted ADR-001 and approved principles P01–P14 and scope v0.2.0 govern this glossary. Conflicting legacy financial calculation terminology is superseded; no new feature is authorized by a definition. Definitions do not authorize future features, establish provider capabilities or constitute legal advice. MUST/MUST NOT indicate mandatory constraints inherited from approved documents or proposed here for approval. English is the proposed canonical engineering language; Indonesian labels are proposed translations for review.

## 2. Product and module vocabulary

| Canonical term | Indonesian label | Definition | Scope |
|---|---|---|---|
| Seeknail | Seeknail | Market intelligence platform; not an advisory service | Product |
| Market intelligence | Intelijen pasar | Collection, organization and discovery of observable market data for independent research; AI-assisted interpretation is future only | Product |
| Market Radar | Radar Pasar | Discovery of automatically detected technical events | B0 |
| Event Details | Detail Kejadian | Evidence, rule version, timestamps and limitations of an event | B0 |
| Stock Explorer | Eksplorasi Saham | Search, metadata, quotes and charts; verified provider indicators optional B1 | B0 |
| Market Pulse | Ringkasan Pasar | Basic overview of supported coverage and quote observations; provider breadth and movers optional B1 | B0 |
| Watchlist | Daftar Pantauan | User-selected instruments, not a recommended list | B0 |
| Market Research | Riset Pasar | Independent investigation using descriptive data | Pillar |
| Custom Monitoring | Pemantauan Kustom | User-controlled observation conditions | Pillar |
| Screener | Penyaring Saham | Instruments matching user-defined filters | F |
| Alert | Notifikasi Kondisi | Notification that a configured condition occurred | B1/F |
| Market Brief | Ringkasan Pasar Berkala | Factual periodic market summary | B1/F |
| Event Analytics | Analitik Kejadian | Deferred descriptive historical studies subject to separate methodology approval | F |
| AI Research Assistant | Asisten Riset AI | Future grounded explanation, interpretation and comparison of verified permitted data, not advice | F |
| Portfolio Analytics | Analitik Portofolio | Descriptive analysis of user-recorded holdings | F |

## 3. Market data vocabulary

| Term | Definition |
|---|---|
| Market / exchange | Trading venue or market grouping; IDX is the initial approved scope, subject to coverage validation. |
| Instrument | Identifiable financial security; initial scope is supported IDX equities. |
| Ticker | Exchange-local instrument code, e.g. BBCA. |
| Qualified symbol | Exchange plus ticker, e.g. IDX:BBCA; proposed normalized identifier, not a guarantee of every provider endpoint's format. |
| Universe | Set of instruments eligible for scanning; disclose exclusions and coverage. |
| Quote | Observed price snapshot, not necessarily live or executable. |
| Candle / bar | Aggregated observations over a defined timeframe. |
| OHLCV | Open, high, low, close and volume; actual provider fields and units require verification. |
| Timeframe | Bar aggregation interval; daily is B0. |
| Trading session | Exchange-defined trading period, not a calendar day. |
| Completed bar | Bar whose defined interval/session has ended and whose completeness is validated. |
| Incomplete bar | Bar not yet eligible for confirmed event calculation. |
| Corporate action | Event such as a split or dividend that may affect historical comparability. |
| Adjusted price | Price transformed under a documented corporate-action policy. |
| Benchmark | Reference series for descriptive relative performance; availability unverified. |
| Market breadth | Counts or proportions of advancing, declining and unchanged instruments under a defined universe and comparison basis. |
| Market movers | Instruments sorted by a disclosed observed metric, not investment attractiveness. |
| Liquidity | Ability to transact with limited price impact; volume alone is not a complete liquidity measure. |

## 4. Technical event model

| Term | Definition |
|---|---|
| Technical indicator | Financial metric calculated under a defined methodology; Seeknail consumes verified provider values only, not local implementations. |
| Condition | Boolean comparison or relationship evaluated against eligible data. |
| Detection rule | Versioned definition of conditions, inputs, thresholds and evaluation semantics. |
| Event type | Named category of measurable condition, e.g. Volume Spike. |
| Technical event | Recorded occurrence of a matched detection rule with evidence and timestamps. Canonical public term. |
| Signal | Internal synonym for a detection result only; never a buy/sell/hold recommendation. Avoid as a standalone public label. |
| Evidence | Input values, derived metrics, thresholds, lookback, rule version and provenance supporting an event. |
| Detection price | Observed reference price associated with an event, not an entry or executable price. |
| Lookback | Defined preceding observations used for a calculation or baseline. |
| Warm-up | Provider methodology concept describing initialization history; no local indicator warm-up engine or checkpoint requirement. |
| Threshold | Defined numerical boundary; not a suggested transaction level. |
| Crossing | Transition from one side of a boundary to the other across eligible observations; equality semantics belong in the rule spec. |
| Crossover | Crossing between two series. |
| Match | A rule or user filter evaluates true on eligible data. |
| No match | Valid evaluation that does not meet the rule. Distinct from unavailable. |
| Unavailable | Evaluation cannot be completed because required data or permissions are absent. |
| Event intensity | Legacy term; avoid in public outputs. Use native factual measurement with units. Rarity research deferred; composite scores excluded. |
| Direction | Descriptive upward/downward movement or relationship; neutral where no direction is inherent. Not a recommendation. |
| Rule version | Identifier of the exact condition definition used, including input contract and comparison semantics. |
| Deduplication | Prevention of duplicate records for the same logical event; identity semantics deferred. |

## 5. Initial event names

These names preserve existing event identities under approved scope v0.2.0. Revised EVENT_CATALOG.md and INDICATOR_SPEC.md will specify comparison semantics and provider contracts, not local financial formulas. Prior comparison baselines exclude the current bar. B0 requires 21 compatible completed eligible bars; missing eligible bars cannot be skipped. Equality does not match the three B0 rules; zero volume baseline is unavailable.

| English label | Indonesian label | Descriptive condition | Scope |
|---|---|---|---|
| Volume Spike | Lonjakan Volume | Volume exceeds proposed 2× preceding 20-session mean | B0 |
| 20-session High Breakout | Penembusan Tertinggi 20 Sesi | Close exceeds preceding 20-session high | B0 |
| 20-session Low Breakdown | Penembusan Terendah 20 Sesi | Close falls below preceding 20-session low | B0 |
| RSI Lower Threshold Crossing | RSI Menembus Ambang Bawah | Comparable provider RSI(14): previous >=30 and current <30 | B1 conditional |
| RSI Upper Threshold Crossing | RSI Menembus Ambang Atas | Comparable provider RSI(14): previous <=70 and current >70 | B1 conditional |
| EMA Upward Crossover | Persilangan EMA ke Atas | Provider EMA20 crosses above provider EMA50 | B1 |
| EMA Downward Crossover | Persilangan EMA ke Bawah | Provider EMA20 crosses below provider EMA50 | B1 |
| MACD Upward Crossover | Persilangan MACD ke Atas | Provider MACD crosses above its provider signal line | B1 |
| MACD Downward Crossover | Persilangan MACD ke Bawah | Provider MACD crosses below its provider signal line | B1 |
| Bollinger Bandwidth Contraction | Penyempitan Bollinger Band | Verified provider bandwidth contracts under separately approved rule | F |
| ATR Expansion | Peningkatan ATR | Verified provider ATR increases under separately approved rule | F |
| Relative Outperformance / Underperformance | Kinerja Relatif Lebih Tinggi / Rendah | Descriptive comparison with verified benchmark under separately approved methodology | F |

Preserve EVT-001–013 and canonical event codes from the catalog; combined relative-performance row represents EVT-012 and EVT-013 separately. No code renames. Use trading sessions rather than calendar days for daily-bar lookbacks. The terms overbought and oversold may appear in educational definitions of conventional RSI terminology, but not as advice or as the preferred event labels. MACD signal line is a mathematical term and is not prohibited.

## 6. Indicator abbreviations

| Term | Meaning |
|---|---|
| SMA | Simple moving average: arithmetic mean over a defined window. |
| EMA | Exponential moving average: recursively weighted average with specified initialization. |
| RSI | Relative strength index: momentum oscillator on a 0–100 scale. |
| MACD | Moving average convergence/divergence: difference between specified moving averages; signal line is a smoothed MACD series. |
| ATR | Average true range: measure of price-range volatility. |
| Bollinger Bands | Moving-average-based bands using a specified dispersion calculation. |
| Relative volume | Observed volume divided by a defined historical volume baseline; undefined if baseline is invalid or zero. |
| Return | Percentage change over a specified period and price-adjustment basis. |
| Volatility | Magnitude of price variation under a stated measure; not direction or suitability. |

Definitions are conceptual, not implementation formulas or evidence of provider support. SMA as an indicator is provider-supplied; an ordinary arithmetic mean of prior volume is permitted basic processing. No local RSI, EMA, MACD, Bollinger Bands or ATR calculation, including through libraries, SQL, chart plugins or AI. Conditional crossings require comparable provider values for both adjacent eligible sessions, not just a current snapshot.

## 7. Data quality and time vocabulary

| Term | Definition |
|---|---|
| Source | Origin of market data, e.g. Equticks, the accepted primary provider subject to feasibility and rights. |
| Provenance | Traceable source and transformation history, retained only as permitted. |
| Observation time | Time represented by the market observation. |
| Ingestion time | Time Seeknail durably stores the data; distinguish receipt time from ingestion time. |
| Detection time | Time the engine evaluates and records a matched rule. |
| Delay | Lag between market observation and availability; label unknown if unverified. |
| Freshness | Age of the latest eligible data relative to expected availability. |
| Stale | Data older than the documented freshness policy; thresholds deferred. |
| Missing | Required value or bar absent; never silently zero-filled. |
| Invalid | Data fails validation and is not eligible for confirmed detection. |
| Confirmed event | Event supported by validated completed-session inputs and evidence; not a confirmed future outcome. |
| Provisional event | Deferred concept for explicitly labeled incomplete-bar observation; not authorized in beta. |
| Corrected event | Traceable revision following corrected inputs or identified error. |
| Retracted event | Proposed label for an event no longer supported by valid evidence; preserve audit trail where permitted. |
| Coverage | Supported instruments, dates, timeframes and known gaps. |

Proposed convention: persist timestamps as unambiguous instants, display timezone explicitly (WIB for IDX market context). Exact storage format and lifecycle state machine belong in architecture and event lifecycle artifacts. A confirmed event can later be corrected or retracted; confirmation is not a prediction or guarantee.

## 8. Historical research vocabulary (future)

| Term | Definition |
|---|---|
| Event study | Descriptive examination of observations around historical event occurrences. |
| Sample | Eligible historical occurrences under stated inclusion criteria. |
| Sample size | Number of eligible observations; disclose exclusions and missing outcomes. |
| Outcome horizon | Defined number of sessions after the event reference point. |
| Forward observed return | Historical price change from a defined event reference to a later observed price; not a forecast. |
| Outcome distribution | Spread of observed results including positive, negative and unchanged outcomes. |
| Median / percentile | Descriptive sample statistics, not future probabilities. |
| Drawdown | Decline from a defined reference peak; methodology must be stated. |
| Look-ahead bias | Use of information not available at the historical evaluation time. |
| Survivorship bias | Distortion from excluding instruments that ceased to exist or trade. |
| Selection bias | Distortion from nonrepresentative sample selection. |

P07 and ADR-001 apply to all historical research. These definitions do not authorize an independent statistical scoring engine, backtesting or a beta feature. Avoid win rate, profit probability, expected trade return and strategy accuracy as public labels for descriptive event studies.

## 9. Monitoring and access vocabulary

| Term | Definition |
|---|---|
| Filter | Criterion used to narrow displayed observations. |
| Sort | Ordering by a disclosed measurable field. |
| Screener run | Evaluation of configured screening conditions over an eligible universe. |
| Alert rule | User-defined notification condition, not a platform-recommended action. |
| Notification | Delivery of a factual event or threshold observation. |
| Public beta | Free public validation phase after release gates are satisfied. |
| Free | Basic research access intended to remain useful after beta. |
| Pro / Plus | Future paid capability tiers; exact entitlements, prices and limits deferred. |
| Entitlement | Permission to access a feature or capacity; never permission to receive prohibited advice. |
| B0 / B1 / F / X | Required beta / optional beta / future / prohibited, as defined in PRODUCT_SCOPE.md. |

## 10. Communication policy

| Avoid in product outputs | Prefer |
|---|---|
| Buy / sell / hold signal | Technical event detected; name the condition |
| Strong buy / strong sell | State the measured values and matched conditions |
| Best stocks to buy | Instruments sorted by a disclosed metric |
| Entry price | Observed price at detection (when that is the actual value) |
| Stop loss / take profit instruction | User-defined price threshold, only if actually configured by the user |
| Bullish/bearish recommendation | Upward/downward observed movement |
| Buy confidence / investment score | Native factual measurement with units and source |
| Profit probability | Historical outcome distribution, only in separately approved descriptive research |
| Real-time data | Latest available observation, unless real-time access is verified |
| AI investment advisor | AI Research Assistant |
| Never miss a profitable trade | Find patterns, not predictions. |

These are semantic rules, not a word blacklist. Educational definitions, refusal messages and compliance documentation may mention restricted terms without prescribing transactions. Renaming advice does not make it acceptable. Do not relabel an actual suggested entry as an observed price or a suggested stop as a user-defined threshold. Do not infer causes from price/volume alone. No urgency or action-oriented trade prompts.

## 11. Localization and example messages

Proposed Indonesian UI copy (fictional data):

- Event: “Lonjakan volume terdeteksi. Volume mencapai 3,4 kali rata-rata 20 sesi sebelumnya.”
- Price: “Harga penutupan melampaui harga tertinggi 20 sesi sebelumnya.”
- Missing data: “Data belum mencukupi untuk mengevaluasi kondisi ini.”
- Stale data: “Data terakhir tersedia pada [waktu]. Pembaruan terbaru belum tersedia.”
- User alert: “Ambang harga yang Anda atur telah tercapai.”
- AI refusal: “Seeknail tidak memberikan rekomendasi membeli, menjual, atau menahan efek. Saya dapat menjelaskan data dan kondisi teknikal yang tersedia.”

Use localized numeric formatting and explicit units; preserve ticker identifiers. Translation must preserve meaning, uncertainty and non-advisory boundaries. Indonesian wording is subject to native-language and legal review.

## 12. Proposed engineering naming conventions

Use English snake_case for JSON fields and database columns, stable uppercase snake_case for event-type codes, and human-readable localized labels separate from identifiers. Examples: `VOLUME_SPIKE`, `PRICE_HIGH_BREAKOUT`, `PRICE_LOW_BREAKDOWN`, `RSI_LOWER_THRESHOLD_CROSSING`, `RSI_UPPER_THRESHOLD_CROSSING`; `event_type`, `rule_version`, `observed_at`, `ingested_at`, `detected_at`, `observed_price`, `volume_ratio`. These are proposed internal conventions, not provider response fields or final schema. Do not introduce recommendation, target price, buy confidence or suggested trade fields. Do not encode display language in stable identifiers. Actual enum values, units, nullability and identity rules require later specifications.

## 13. Acceptance and governance

- Every public event uses a canonical descriptive label and provides its evidence.
- UI, API, notifications, marketing and AI use consistent semantics; localization preserves them.
- Tests distinguish no match from unavailable, observed from predicted, and confirmed from provisional.
- No prohibited recommendation is introduced through a synonym, score, ranking or translation.
- Provider terminology is mapped only after actual response inspection; do not expose advisory ratings.
- New terms require a definition, scope classification, examples and review for conflicts with P01–P14.
- Approved glossary changes require version increment, rationale, impact review and product-owner approval.

## 14. API-first vocabulary and provenance

| Canonical term | Indonesian display label | Meaning / boundary |
|---|---|---|
| Provider observation | Data dari penyedia | Value returned by Equticks; preserve source, observation time, unit and limitations. |
| Provider indicator | Indikator dari penyedia | Verified financial indicator supplied by Equticks; methodology, parameters, basis, timestamps and rights must be known before use. |
| Provider statistic | Statistik dari penyedia | Descriptive metric supplied by provider; not an advisory rating. |
| Derived observation | Hasil perbandingan data | Factual value from permitted basic processing of verified inputs; label Seeknail as processor and retain lineage. |
| Basic data processing | Pengolahan data dasar | Counts, sums, means, ratios, percentages, min/max, unit conversion and comparisons; not a license to recreate financial indicators. |
| Condition Engine | Mesin pencocokan kondisi (internal) | Deterministic evaluation of approved factual conditions; replaces the independent financial indicator engine. |
| Provider indicator contract | Kontrak data indikator (internal) | Verified field meaning, parameters, units, series identity, session alignment, revision and rights requirements. |
| Advisory rating | Peringkat rekomendasi | Buy/sell/hold or equivalent investment suitability rating; excluded even if provider supplied. |
| Native measurement | Nilai pengamatan | Event-specific observed or derived quantity, e.g. volume ratio; not a universal score. |
| Disabled | Belum diaktifkan | Rule not activated; outside expected evaluation coverage. |
| Deferred | Belum tersedia dalam cakupan saat ini | Capability not committed for current release; no fallback implied. |
| Conditional | Menunggu verifikasi | Optional feature requiring provider validation and explicit activation approval. |
| Unavailable | Data tidak tersedia atau belum mencukupi | Enabled evaluation lacks required compatible data or permission; not a negative result. |
| AI-assisted research | Riset berbantuan AI | Future explanation and interpretation of verified facts; no fabricated values, missing-indicator calculation or recommendations. |
| Data adapter | Adaptor data (internal) | Maps verified provider fields into internal contracts; no silent changes in source or methodology. |
| Receipt time | Waktu penerimaan | Instant Seeknail receives provider response; not market observation or publication time. |
| Publication time | Waktu publikasi | Verified time source or Seeknail publishes a record; identify which publisher. |
| Evaluation coverage | Cakupan evaluasi | Eligible instrument/session/enabled-rule evaluations accounted for under a stated policy; separate from market data coverage. |
| Suspended publication | Publikasi ditangguhkan | Affected output withheld while evidence is unresolved; not a no-match or final retraction. Exact lifecycle deferred. |

Prefer verified equivalent provider metrics where definition and lineage match. Never silently substitute a locally calculated indicator. A source change requires documented compatibility and approval. Distinguish reported provider data, derived observations and future AI explanations in every interface; an AI explanation is not a source observation. Provider availability, rights and legal classification remain unverified.

### Scope and state distinctions

B0: required beta; B1: optional free beta, disabled until verified and approved; F: future, separately approved; X: excluded or prohibited. Architectural exclusions require a new ADR to reconsider; non-advisory restrictions remain mandatory. Matched, not matched and unavailable are evaluation outcomes, not event lifecycle states. Pending/failed jobs are operational states. Confirmed/corrected/retracted describe event records; publication suspension is a separate concept pending lifecycle specification. Freshness and coverage are independent. A disabled rule is not an unavailable evaluation. Never count unavailable as zero or no-match. No new schema enums are authorized here.

### Localization examples (fictional)

| Context | Indonesian copy |
|---|---|
| Provider value | Sumber: Equticks. Waktu pengamatan: [waktu WIB]. |
| Derived observation | Perbandingan oleh Seeknail berdasarkan data Equticks: volume 3,4 kali rata-rata 20 sesi sebelumnya. |
| No match | Kondisi tidak terpenuhi berdasarkan data yang tersedia dan valid. |
| Unavailable | Data belum mencukupi untuk mengevaluasi kondisi ini. |
| Deferred indicator | Indikator ini belum tersedia dari penyedia data yang telah diverifikasi. |
| Subset Pulse | Ringkasan saham dalam cakupan Seeknail, bukan seluruh pasar IDX. |
| Correction | Data pendukung telah diperbarui. Lihat rincian perubahan. |
| Future AI | Penjelasan berbantuan AI berdasarkan data yang tersedia; bukan rekomendasi investasi. |

Use beginner-friendly Indonesian; avoid suggesting urgency, causality or future direction. Do not claim real-time, full-market coverage or certified analysis without evidence. Exact UI wording remains subject to usability and legal review.

## 15. Open decisions and approval

Draft awaiting approval. Proposed decisions: English canonical engineering vocabulary, Indonesian display translations, stable event code convention, explicit timestamp labels and avoidance of standalone public “signal” terminology. Final UI language strategy, detailed condition specifications, provider contracts, status enums, API schema and data freshness policies remain deferred. Legal classification, market data rights and actual provider responses remain unverified. No implementation or release authorization is implied. Prior approved artifact files retain their original metadata; this document does not modify them.

### Acceptance fixtures (not executed)

| ID | Scenario | Expected result |
|---|---|---|
| GL-T01 | B0 volume average | Derived observation, not proprietary indicator or score |
| GL-T02 | Provider RSI missing | Conditional feature remains disabled or enabled evaluation unavailable; no local fallback |
| GL-T03 | Provider advisory rating | Not displayed or relabeled as neutral analysis |
| GL-T04 | Valid nonmatching comparison | No match, distinct from unavailable |
| GL-T05 | Missing eligible bar | Unavailable, never zero-filled |
| GL-T06 | Disabled B1 rule | Excluded from expected evaluation coverage |
| GL-T07 | Basic Pulse subset | Explicit subset label, no full IDX claim |
| GL-T08 | Event correction | Distinguish observation, detection and revision times |
| GL-T09 | AI explanation | Future only; separate from source facts; no invented indicator |
| GL-T10 | Translation of event | No transaction recommendation or urgency |
| GL-T11 | MACD signal line | Conventional indicator term permitted; not a trade signal |
| GL-T12 | Free event detail | Essential evidence and limitations accessible |

### Change history

| Version | Status | Change |
|---|---|---|
| 0.1.0 | Previously approved; preserved | Original vocabulary |
| 0.2.0 | Draft | ADR-001 alignment, three core events, conditional provider indicators, provenance and state distinctions |

No live API requests, implementation, legal review or acceptance tests performed. Proposed translations and naming conventions require approval; existing event IDs and codes remain unchanged. Next: review BRAND_GUIDELINES.md v0.1.0 for compatibility; artifact 026 remains paused.
