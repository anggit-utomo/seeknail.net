---
artifact: 027
document: HISTORICAL_EVENT_STUDIES.md
version: 0.1.0
status: draft
project: Seeknail
dependencies:
  ADR-001: 1.0.0
  ADR-001_RECONCILIATION_AUDIT: 0.1.0
  PRODUCT_PRINCIPLES: 0.2.0
  PRODUCT_SCOPE: 0.2.0
  FEATURE_MATRIX: 0.2.0
  PRODUCT_ROADMAP: 0.2.0
  DATA_PROVIDER: 0.2.0
  DATA_DICTIONARY: 0.2.0
  DATA_QUALITY: 0.2.0
  API_QUOTA_STRATEGY: 0.2.0
  EVENT_ENGINE_SPEC: 0.2.0
  EVENT_CATALOG: 0.2.0
  INDICATOR_SPEC: 0.2.0
  EVENT_SCORING: 0.2.0
  EVENT_LIFECYCLE: 0.1.0
---
# Seeknail — Historical Event Studies

Find patterns, not predictions.

## 1. Purpose and status

Artifact 027 completes the planned Stage D document inventory upon owner acceptance. It is a deferred research boundary, not a statistical methodology, implementation specification or release commitment. Artifact 026 and the 25-artifact ADR-001 reconciliation program, including audit clarifications A01–A04, are approved in conversation. M00 remains in progress; M01 remains open. No new production work is authorized.

Historical research means describing authorized past observations and recorded factual conditions. It is distinct from predicting future prices, recommending transactions or evaluating investment suitability. Existing daily historical charts and event evidence are not historical event studies and remain in their approved scope.

## 2. Scope and traceability

| Feature | Disposition | Boundary |
|---|---|---|
| EXP-002 | Existing B0 | Validated daily charts, gaps disclosed |
| DET-001 | Existing evidence | Essential evidence remains free |
| ANA-001 | Future candidate | Basic descriptive historical event analytics; Pro candidate, not entitlement |
| ANA-002 | Future candidate | Advanced descriptive studies; Plus candidate, not entitlement |
| ANA-003 | Retired | No intensity metric or replacement score |
| SIM-001 | Future separate review | No simulation or backtest authorized here |
| AI-001 | Future separate review | No beta AI or unauthorized data transfer |

No study is required for B0 or B1, alpha, limited beta or public beta. No study-specific collection, backfill, retention extension, database table, endpoint, scheduled job, UI, subscription entitlement or price is authorized. Existing operational metrics and reference fixtures continue unchanged.

## 3. Controlling architecture

ADR-001 D01–D05 and P07 control all future proposals. Provider financial indicators require verified contracts; ordinary arithmetic on authorized observations is permitted only within approved scope. No independent RSI, EMA, MACD, Bollinger or ATR computation, recursive warm-up, proprietary scoring, hidden library/SQL/chart/AI fallback or prediction. A change to these boundaries requires a new approved ADR, not a research label.

The former RARITY-v1 percentile methodology, 252-session reference distribution and 273/367-candle history requirements remain superseded. Do not restore them through a research worker, API field or paid tier. No return optimization, profit probability, strategy ranking, buy/sell/hold, entry/exit or target price. A disclaimer does not cure advisory functionality.

## 4. Candidate questions, not approved methods

A future proposal may ask how many validated events of a specified type occurred in a defined historical universe and interval, how complete the evaluations were, or what native measurements were recorded. It may describe missing observations and correction history. These examples do not authorize aggregate calculation, sampling, statistical distributions or publication. Any outcome-based study, paper simulation or post-event price analysis is outside this artifact and requires separate scope and methodology review; no predictive or advisory interpretation is permitted.

Distinguish operational correctness metrics (precision/recall against reference fixtures, coverage, correction latency) from research claims. A mathematically correct event is not evidence of future profitability.

## 5. Evidence and feasibility prerequisites

Before any real-data study proposal can proceed, document the permitted purpose, provider and dataset, stable instrument identities, eligible universe and calendar, timeframe, adjustment/session basis, units, finality, observation and receipt timestamps, revision semantics, history availability and missingness. Verify storage, retention, internal research, derived aggregate, external display, paid use, export and termination rights separately as applicable. AI transfer requires its own permission. Rights to display a candle do not establish rights to publish a historical aggregate.

The supplied Equticks report contains two daily BBCA candles; it does not establish long history, point-in-time universe membership, delisted coverage or corporate action semantics. The API reference does not document date-range retrieval or historical pagination. Stats returned 502 in the supplied report; this neither establishes indicator availability nor permanent failure. No new API requests made. Do not assume additional endpoints or use scraping as a fallback.

## 6. Proposed study protocol review checklist

A future owner-approved protocol must specify a research question, permitted use, inclusion/exclusion rules, eligible instrument/session/rule scope, observation cutoff, data and rule versions, exact measurement definitions, source lineage, sample adequacy criteria, missingness policy, correction policy, limitations, review owner and publication decision. Freeze the protocol before inspecting results; record changes and reasons. No sample size, window, distribution estimator, significance threshold or methodology is selected here.

Use NUM-BASIC-v1 for existing approved operands and exact comparisons. Preserve native units; no cross-type normalization. Any new arithmetic or statistical method must be reviewed against ADR-001 and explicitly approved before use. No silent provider substitution.

## 7. Coverage and bias safeguards

Keep the original DD-21 expected evaluation manifest immutable. A future study cohort is a separate versioned selection and cannot rewrite operational coverage. Distinguish eligible combinations, matched, not_matched, unavailable, pending and failed; report excluded scope separately with reasons. Disabled B1 and deferred rules are not expected evaluations. Missing is not zero or nonmatch. Do not claim full market coverage from a supported subset.

A future protocol must address survivorship bias (including missing delisted instruments), selection bias, look-ahead bias, changing universe membership, incompatible adjustments, missing sessions, overlapping observations, dependence and multiple comparisons where relevant. If point-in-time evidence is unavailable, disclose that limitation and withhold claims requiring it. Do not manufacture historical availability from current revised data. No statistical correction technique is approved here.

## 8. Event evidence and lifecycle

B0 EVT-001–003 retain the approved 21 compatible completed eligible daily candles, strict predicates, positive volume baseline and exact operands. Preserve all tied extrema occurrence sessions per A02. B1 EVT-004–009 remain disabled unless verified and explicitly activated; comparable adjacent provider values only. MACD 12/26/9 is a candidate contract, not a verified default. EVT-010–013 remain deferred.

A future study must identify the event and evidence revisions used, rule version, observation cutoff and whether it describes current corrected history or a demonstrably available historical snapshot. Never mix these silently. Apply artifact 026: confirmed/corrected/retracted lifecycle separate from publication holds; stale generations cannot commit. Retracted events are not active matches; suspended or rights-withheld evidence cannot be presented as valid active observations. Historical audit access remains rights-dependent.

When corrections affect a future approved study, invalidate affected results, suspend publication as needed and reconcile actual dependencies, including previous nonmatches. B0 own session and next 20 eligible sessions; B1 adjacent crossings and additional provider revisions. No local recursive replay. Study versions and corrections must remain traceable subject to retention rights; no silent replacement or resurrection after restore.

## 9. Presentation and safety

Any future approved output must identify the historical period, eligible scope, sample count, missingness, source, measurement units, rule versions, cutoff, correction status and material limitations. Use plain Indonesian explanations for public users. Proposed wording: “Ringkasan ini menggambarkan pengamatan historis dalam cakupan data yang tersedia, bukan prediksi harga atau rekomendasi transaksi.” This wording is not legal clearance.

No score, confidence rating, probability of profit, leaderboard of attractive stocks, personalized suitability, paid placement or implied recommendation. Keep active Radar ordering by session descending, canonical qualified symbol ordinal ascending, event type and stable ID ascending (A03). Study output must not influence that order. Essential evidence, correction notices and limitations remain free. No new paid entitlement approved.

## 10. Operational isolation and cost

No additional upstream requests or background jobs are authorized by this document. Any later feasibility proposal must quantify history, request weights and all applicable quota windows, retry and correction demand, storage, compute, retention and cash costs. Unknown limits or costs are not zero. Use central atomic admission and approved budget controls; no per-user upstream fan-out. Protect mandatory B0 capacity; no silent scope reduction. Optional research failure must not block B0 unless a shared mandatory dependency is affected. No capacity, pricing or budget target established.

## 11. Future approval gates

| Gate | Required evidence | Current status |
|---|---|---|
| Research scope | Owner-approved question and permitted method, ADR compatibility | Not approved |
| M00 | Remaining documentation baseline and owner acceptance | In progress |
| M01 | Provider feasibility, applicable rights, costs and qualified Indonesian legal review | Open |
| Study feasibility | Authorized representative data, bias/coverage assessment, bounded capacity | Not verified |
| Implementation | M00 and M01 accepted, explicit owner authorization and separate research scope | Not authorized |
| External publication | Validated methodology, rights, legal, security/privacy, user comprehension and owner release approval | Not authorized |
| Paid or AI use | Separate applicable commercial, transfer, privacy, safety and budget gates | Not authorized |

M01 bounded feasibility can overlap documentation only with separate authorization, permitted use, credentials, budget and stop conditions. Synthetic examples do not establish real-data feasibility. Approval of this boundary does not authorize experiments or release.

## 12. Proposed acceptance fixtures

These are specification-level boundary checks, not executed research tests.

| ID | Scenario | Expected behavior |
|---|---|---|
| HIST-T01 | Public beta requests historical study | No study capability |
| HIST-T02 | User opens authorized daily chart | Existing B0 scope unchanged |
| HIST-T03 | Request to restore ANA-003 | Reject |
| HIST-T04 | RARITY-v1 requested | No computation or backfill |
| HIST-T05 | Missing RSI supplied by local library | Reject |
| HIST-T06 | Two candle sample treated as sufficient study history | Reject inference |
| HIST-T07 | Unknown historical pagination | No invented retrieval contract |
| HIST-T08 | Missing eligible observation | Disclose missing; not zero/nonmatch |
| HIST-T09 | Disabled B1 included as expected | Exclude from operational manifest |
| HIST-T10 | Study filters remove failed evaluations | Original manifest unchanged |
| HIST-T11 | Current universe used as historical universe | Disclose limitation; withhold unsupported claims |
| HIST-T12 | Revised data presented as point-in-time | Reject unsupported claim |
| HIST-T13 | Mixed adjustment bases | Reject incompatible comparison |
| HIST-T14 | Rule version changes | Separate scope/version; no silent merge |
| HIST-T15 | Correction affects prior nonmatch | Reconcile dependencies if study later authorized |
| HIST-T16 | Stale worker publishes old evidence | Reject |
| HIST-T17 | Suspended evidence included as valid | Withhold affected output |
| HIST-T18 | Rights revoked | Contain and apply retention/deletion policy |
| HIST-T19 | Display rights assumed to allow aggregates | Block pending applicable rights |
| HIST-T20 | Research quota unknown | No normal dispatch |
| HIST-T21 | Optional research threatens B0 | Protect B0; suspend optional work |
| HIST-T22 | Study score changes Radar order | Reject |
| HIST-T23 | Historical frequency called profit probability | Reject |
| HIST-T24 | Essential evidence paywalled | Reject |
| HIST-T25 | AI receives unauthorized observations | Block |
| HIST-T26 | M00 or M01 unresolved | No production implementation |
| HIST-T27 | Owner approves boundary only | No study activation or release |
| HIST-T28 | Proposed protocol lacks bias or sample adequacy review | Return for review |

## 13. Change control and next stage

Proposed additions: future protocol checklist, bias and point-in-time safeguards, study cohort separation, correction/publication requirements, and 28 boundary fixtures. These require owner acceptance and do not amend existing approved artifacts. No statistical methodology, sample size, retention period, provider contract, research implementation, legal conclusion, pricing or budget established. No live API calls, legal review or acceptance testing performed.

Upon acceptance, Stage D documentation inventory is complete, not M00 or M01. Continue Stage E system architecture in the order defined by PRODUCT_ROADMAP. Keep implementation and release gates intact. Approval is recorded in conversation; draft metadata remains unchanged.
