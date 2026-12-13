---
project: Seeknail
document: PRD
version: 0.3.0
status: draft
last_updated: '2026-12-13'
dependencies:
  M00_FINAL_DOCUMENTATION_AUDIT: 0.1.0
  PRD: 0.2.0
  FUNCTIONAL_REQUIREMENTS: 0.2.0
  FEATURE_MATRIX: 0.2.0
  USER_JOURNEYS: 0.2.0
  SUCCESS_METRICS: 0.2.0
  API_DESIGN: 0.2.0
  SECURITY: 0.2.0
  INFORMATION_ARCHITECTURE: 0.2.0
  DESIGN_SYSTEM: 0.2.0
  PAGE_SPECIFICATIONS: 0.2.0
  WIREFRAMES: 0.2.0
  COMPLIANCE_POLICY: 0.1.0
  DATA_LICENSING: 0.1.0
  LEGAL_REVIEW_CHECKLIST: 0.1.0
  PUBLIC_BETA_STRATEGY: 0.2.0
  AGENTS: 0.1.0
  DECISION_LOG: 0.1.0
  ADR-001_RECONCILIATION_AUDIT: 0.1.0
  ADR-001: 1.0.0
  ADR-002: 0.1.0
  ADR-003: 0.1.0
  ADR-004: 0.1.0
  ADR-005: 0.1.0
  ADR-006: 0.1.0
  ADR-007: 0.1.0
  ADR-008: 0.1.0
  ADR-009: 0.1.0
  ADR-010: 0.1.0
  J0_OWNER_POLICY_DECISIONS: 0.1.0
  BRAND_GUIDELINES: 0.4.0
  NON_FUNCTIONAL_REQUIREMENTS: 0.2.0
  EVENT_LIFECYCLE: 0.1.0
  PRODUCT_VISION: 0.1.0
  PRODUCT_PRINCIPLES: 0.2.0
  PRODUCT_SCOPE: 0.2.0
  PRODUCT_GLOSSARY: 0.2.0
  BUSINESS_MODEL: 0.2.0
  PRODUCT_ROADMAP: 0.2.0
  ARTIFACT_REVISION_PLAN: 0.1.0
---

# Seeknail — Product Requirements Document

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and authority

Master product requirements for the minimum free public beta. This J1 revision incorporates owner-accepted J0_OWNER_POLICY_DECISIONS v0.1.0 and M00_FINAL_DOCUMENTATION_AUDIT v0.1.0 (2026-12-13 conversation). Stage A–I and J0 are accepted at documentation level; this PRD revision awaits review. ADR-001–010 and P01–P14 remain controlling within their scope. Legal, rights and safety restrictions are mandatory. Conflicting downstream contracts must be reconciled explicitly, not silently selected. No implementation or release authorization; no calendar deadline.

## 2. Problem, goals and non-goals

Hypothesis: self-directed market participants spend unnecessary effort discovering technical conditions and interpreting fragmented data. Seeknail helps them discover, understand and investigate observable conditions using reproducible evidence. Initial audience: independent IDX investors and traders, technical analysis learners (including Indonesian beginners), researchers and market monitors. These are hypotheses, not validated personas.

Goals: reduce manual discovery effort (H01); make events understandable (H02); support recurring daily research (H03); enable user-controlled watchlists (H04); validate sustainable shared ingestion (H05); learn demand for future capabilities (H06). No goal relates to trading frequency, investment returns or predicted prices.

Non-goals: trading execution, custody, advice, personalized allocations, forecasts, entry/exit/stop-loss/targets, investment attractiveness rankings, profit guarantees or disguised recommendations (X-001–009), including independent financial indicator formulas, hidden fallbacks and proprietary scoring. No AI, billing, advanced screeners, intraday or streaming, historical event studies, portfolio analytics, native mobile or other markets in B0. Optional B1 never blocks beta. Pro/Plus are future separate decisions.

## 3. Release scope and actors

Supported IDX equities only, not a promise of complete exchange coverage. Completed validated daily candles only for confirmed technical events. All released beta capabilities free within disclosed limits; no payment card or automatic conversion. Stable Free retains useful core functionality; future entitlements follow FEATURE_MATRIX, not this PRD.

Actors: guest, unverified account, verified active researcher, suspended account, restricted administrator and background system. Separate admin guard and MFA, granular deny-by-default permissions and current authority apply. No cross-account access. Verification is necessary but not sufficient for protected research: current session, account status, audience rights, release scope, feature availability and publication holds apply to every read, mutation and output (including REST, Inertia partial reload and history).

| Surface | Guest | Unverified | Verified active | Suspended |
|---|---|---|---|---|
| Public information and labeled synthetic previews | Allow | Allow | Allow | Public only |
| Actual search, Radar, Explorer, Pulse and event evidence | Deny | Deny | Conditional | Deny |
| Own watchlists | Deny | Deny | Conditional; mutations gated by verified limits | Deny |
| Feedback | Deny | Deny | Conditional | Deny |
| Own account security | N/A | Restricted own controls | Authorized own controls | No general access assumed |
| Privacy requests | Public guidance/contact | Identity-verified own request | Identity-verified own request | Safe restricted channel; contract pending |

Public methodology, glossary, status and legal content remain subject to publication rights. Synthetic previews must never imply actual market observations. J0-P02–04/07/12/17/18.

## 4. Core user journeys

| Journey | Expected outcome | Feature references |
|---|---|---|
| Discover | Find daily events by type, symbol and date | RAD-001–003 |
| Understand | Read plain Indonesian summary and inspect full evidence | DET-001–003, UX-001 |
| Investigate | Search supported symbol, view daily chart and events; provider indicators only if B1 activated | EXP-001–004 |
| Context | Understand basic supported-subset overview; breadth and movers conditional B1 | PUL-001–003 |
| Monitor | Create or edit own watchlist and see matching events | WAT-001/002, ACC-001 |
| Trust and feedback | Read methodology, report issue, manage privacy | PUB-001–003, FBK-001, ACC-002 |
| Operate | Detect data failures, investigate and correct affected output | OPS-001–004, ADM-001/002 |

Onboarding should lead to a first valid event detail, not require watchlist creation or premium interest. Registration creates an unverified account; verification precedes research. After login or verification use homepage or safe currently authorized return, otherwise homepage. Verification and welcome mail are distinct from activation. Guest journeys stop at public information and synthetic previews. Suspended users retain a safe restricted privacy channel, not research access. If no events exist, offer neutral navigation to Explorer or methodology; never fabricate examples as actual data.

## 5. Functional requirements and acceptance

All rows B0 unless noted. PRD-009, PRD-012 and PRD-013 are conditional B1 and disabled by default; they are not B0 acceptance dependencies. IDs below are proposed PRD identifiers; feature IDs remain canonical from FEATURE_MATRIX. Acceptance outcomes are minimum product-level tests; detailed fixtures and thresholds follow later. Each test must cover applicable normal, boundary, failure and unauthorized cases.

| Requirement | Feature | Required behavior / acceptance |
|---|---|---|
| PRD-001 | RAD-001 | Show confirmed daily events for supported universe with symbol, type, observation date and evidence link. Retracted events excluded from active feed; correction history remains traceable. |
| PRD-002 | RAD-002 | Filter by type, symbol and date; combined filters return matching records only; reset restores default view. Default to neutral chronology with stable tie-breakers; disclose sort; no recommended ranking or composite score. |
| PRD-003 | RAD-003 | Browse available event history within disclosed coverage; distinguish no matches from unavailable history. |
| PRD-004 | DET-001 | Show instrument, timeframe, rule ID/version, measured inputs, threshold, lookback, source, provider versus derived provenance, units, observation/detection timestamps and limitations; evidence reproducible against reference fixture. |
| PRD-005 | DET-002, UX-001 | Render deterministic beginner-friendly Indonesian summary and technical detail; both available for every visible event; no AI dependency. |
| PRD-006 | DET-003 | Display relevant freshness, correction and retraction information; never present stale or invalid evidence as current. |
| PRD-007 | EXP-001 | Verified active researchers search supported ticker/name using navbar-only global instrument search; display verified metadata and qualified symbol. Unsupported and unavailable results distinct. Canonical instrument web route `/instruments/{instrument_id}`; REST endpoints unchanged. No legacy alias approved. |
| PRD-008 | EXP-002 | Display licensed validated daily history with time and price units, gaps and adjustment disclosure; no invented bars. |
| PRD-009 | EXP-003 | B1 only: display verified non-advisory provider indicators with documented methodology, parameters, units, session, finality, revision semantics and rights. Missing or incompatible values are unavailable; no local calculation or warm-up. Exact display set TBD. |
| PRD-010 | EXP-004 | Show instrument event history linked to complete evidence; apply correction and coverage policy. |
| PRD-011 | PUL-001 | Display authorized quote observations and factual counts for the supported subset, with denominator, missing observations, source, coverage and observation time. No dependency on breadth or movers; do not reconstruct or claim full-market breadth. |
| PRD-012 | PUL-002 | B1 only: show verified provider breadth counts; missing values distinct from zero; explain denominator and scope. |
| PRD-013 | PUL-003 | B1 only: show verified provider movers sorted by disclosed observed metric, with period and coverage; no best-stock framing. |
| PRD-014 | WAT-001 | Verified active researchers manage own watchlists and supported membership; prevent cross-account access and duplicates. Numeric limits deferred until capacity evidence; require approved verified protective per-user/per-list limits and atomic enforcement before mutation activation. Reject safely when limits absent or reached. |
| PRD-015 | WAT-002 | Show authorized events matching own selected instruments; no recommendations. Empty and unavailable states distinct; current account and membership authority required. |
| PRD-016 | ACC-001 | Secure registration creates unverified account and durable verification intent atomically. Research requires verification; GET confirmation does not consume token, POST consumes valid single-use token and commits verification with one deduplicated logical welcome intent. Delivery failure does not undo verification; no exactly-once SMTP claim. Login/verification returns to homepage or safe currently authorized destination. Generic throttled recovery/resend; view and revoke own sessions including other devices. Recent authentication and verified new address before replacing old address; transactional uniqueness, affected session revocation and safe old-address notice. Exact action contracts deferred to J3. |
| PRD-017 | ACC-002 | Provide own account/privacy controls, identity-verified durable privacy requests, status tracking and reviewed fulfillment. Suspended accounts denied research but retain safe restricted privacy request channel; no general login implied. No deletion claim on enqueue; reconcile backups/current authority to prevent resurrection. Exact retention periods deferred to legal review; no indefinite storage or unapproved processing. |
| PRD-018 | FBK-001 | Only verified active accounts submit usefulness, clarity, suspected data error and feature feedback; no anonymous or unverified submissions. Optional text, minimal data, acknowledgment, restricted triage, separate optional contact consent; exclude raw text from analytics. |
| PRD-019 | PUB-001 | Public homepage states actual release status, free beta, coverage and limitations; only public information and clearly labeled synthetic previews for guests/unverified accounts. No actual protected market search or research data. Homepage is default post-login/verification entry unless safe authorized return. |
| PRD-020 | PUB-002 | Publish accessible methodology and glossary consistent with rule versions and actual data. |
| PRD-021 | PUB-003 | Publish reviewed terms, privacy and non-advisory disclosures before external access. |
| PRD-022 | OPS-001 | Ingest authorized provider data with verified schema, universe, quotas, retry and idempotency controls; no exposed credentials. |
| PRD-023 | OPS-002 | Validate compatible completed bars, evaluate the three approved B0 rules using permitted arithmetic, distinguish matched/not matched/unavailable from pending/failed, and deduplicate events. Freeze expected evaluation manifest before evaluation. |
| PRD-024 | OPS-003 | Monitor coverage, freshness and provider errors; expose truthful status to affected journeys. |
| PRD-025 | OPS-004 | Reprocess affected observations on corrections; retain traceable history and update/retract dependent events without silent overwrite. |
| PRD-026 | ADM-001 | Restricted admin console with separate guard/MFA and granular deny-by-default action permissions: sanitized health, ingestion, quota, jobs, correction review/replay, masked account support, session revocation, content/configuration, audit and mail diagnostics. Separate read, mutation, reveal and approval grants; sensitive reveal separately authorized, justified, recently authenticated and audited. No generic CRUD, direct canonical price edit, forced match, arbitrary SQL/PHP, secrets or rights/quota override. |
| PRD-027 | ADM-002 | Authorized operators contain incidents and suspend affected output immediately; restoration/hold release and other high-risk changes require independent authorized approval and verification, no self-escalation or single-operator exception. Record incidents and material corrections; mandatory audit failure blocks affected privileged mutation. Current permissions/generation checked at execution. Exact high-risk classification and approval workflow pending J3. |
| PRD-028 | SEC-001 | Enforce current session/account/rights/holds at protected boundaries; least privilege, separate admin guard/MFA, CSRF, persistent-worker isolation, secrets, restricted audit, safe recovery and privacy. No UI-only authorization or stale protected output. Verify applicable security and recovery requirements before release. |
| PRD-029 | MET-001 | Minimal disclosed approved telemetry; exclude test/bot/operator traffic and deduplicate. Preserve WMR, ACT-001 registration-based 168-hour window and existing retention definitions. Measure verification separately; exact event, denominator and observation window pending J2 and privacy approval. No raw email/token/feedback/watchlist content. |
| PRD-030 | UX-001 | Test Indonesian beginner comprehension, evidence location and non-advisory understanding; resolve material misunderstandings before release. |

## 6. Technical event requirements

| Feature | Canonical identifier | Phase | Detection condition |
|---|---|---|---|
| EVT-001 | VOLUME_SPIKE | B0 | Current volume > 2 × arithmetic mean of previous 20 eligible sessions |
| EVT-002 | PRICE_HIGH_BREAKOUT | B0 | Current close > maximum high of previous 20 eligible sessions |
| EVT-003 | PRICE_LOW_BREAKDOWN | B0 | Current close < minimum low of previous 20 eligible sessions |
| EVT-004 | RSI_LOWER_THRESHOLD_CROSSING | B1 | Provider RSI14 previous >=30 and current <30 |
| EVT-005 | RSI_UPPER_THRESHOLD_CROSSING | B1 | Provider RSI14 previous <=70 and current >70 |
| EVT-006 | EMA_UPWARD_CROSSOVER | B1 | Provider EMA20 previous <= EMA50 and current > EMA50 |
| EVT-007 | EMA_DOWNWARD_CROSSOVER | B1 | Provider EMA20 previous >= EMA50 and current < EMA50 |
| EVT-008 | MACD_UPWARD_CROSSOVER | B1 | Provider MACD previous <= signal line and current > signal line |
| EVT-009 | MACD_DOWNWARD_CROSSOVER | B1 | Provider MACD previous >= signal line and current < signal line |
| EVT-010–013 | Existing deferred identifiers | F | Separate feasibility, methodology and scope approval |

B0 requires 21 compatible completed eligible daily bars, including current; exclude current from baseline. Strict equality is a valid nonmatch. Missing or incompatible bars, unverified finality or zero volume baseline yield unavailable; do not skip gaps or synthesize bars. Use exact operands for comparison, not rounded display values. Preserve evidence, window, units, rule version and source lineage. Repeated qualifying sessions may produce distinct events; deduplicate the same instrument/session/rule identity. Corrections must re-evaluate affected windows and correct or retract published evidence. ADR-005, NUM-BASIC-v1 and EVENT_LIFECYCLE control: exact predicates, all tied extrema chronologically, stable identity and generation-fenced revision publication. Unavailable after invalidation suspends publication; valid nonmatch retracts; reinstatement is corrected. Neutral session-descending order then canonical qualified symbol ordinal, event type and ID ascending. A01–04 remain preserved; source reconciliation R08 remains open.

B1 is disabled by default. Both previous and current eligible provider observations must be comparable in identity, timeframe, parameters, methodology, units and finality. A single snapshot cannot establish a crossing. Missing provider values are unavailable for enabled rules; no independent RSI, EMA, MACD or other financial formula, recursive warm-up, hidden library, SQL, chart or AI fallback. No composite intensity score (ANA-003 retired). Independent reference fixtures test condition correctness, not prediction accuracy. Activation requires verified contracts, rights, cost/capacity, tests and owner approval.

## 7. Data and provider boundary

Equticks is the intended primary provider subject to M01. The supplied OpenAPI and reported test results are limited evidence, not production contracts.

| Endpoint | Reported sample | Dependency |
|---|---|---|
| /api/quotes | 200 | B0 quote observations |
| /api/candles | 200, two daily bars | B0 charts and conditions; 21-bar history unverified |
| /api/search | 200 | B0 discovery; full universe unverified |
| /api/symbol | 200 | B0 metadata |
| /api/breadth | 502 | B1 only |
| /api/movers | 502 | B1 only |
| /api/stats | 502 | B1 provider indicators, payload unknown |
| /api/analysis | 502 | Restricted; no advisory ratings exposed |
| /api/screen | 400 empty object | Future candidate; filter schema unknown |

Use supplied quote change and changePercent where suitable; label provider observations separately from derived observations. Permitted local processing includes parsing, validation, verified unit conversion, counts, sums, arithmetic means, ratios, percentages, min/max, sorting, filtering and comparisons. Derived measurements disclose operands, window, units and provenance. No independent financial methodologies or predictive scoring. Verify actual schema, volume units, adjustments, calendar, finality, delays, historical depth, coverage, batching, quotas, reset/charging semantics, revisions and costs. Reported unauthenticated quote success does not establish auth policy; use documented server-side authentication pending verification. Remaining quota headers do not establish caps. Handle non-JSON errors safely. Verify applicable written storage, caching, retention, display, derived-event and notification rights. No unauthorized sharing. If B0 dependency fails, hold affected output and seek owner-approved scope change; no silent substitution.

## 8. Conceptual information model and states

Instrument identity, qualified symbol, market, validated candle, source and timestamps, rule/version, event, evidence, evaluation status, correction history, watchlist, account, feedback, operational audit and telemetry are conceptual entities, not database schema. Store only authorized necessary data. Distinguish observation, receipt, durable ingestion, detection and publication time; report timezone explicitly. Confirmed events require completed validated bars; provisional events are future. Corrected/retracted records must be traceable. Evaluation outcomes distinguish matched, not matched and unavailable; operational pending/failed are separate, as are publication suspension and event lifecycle. Disabled/deferred rules are not expected evaluations. Exact enums deferred.

| State | Required presentation |
|---|---|
| Loading | Honest progress; no invented numbers |
| Valid results | Evidence, source, timestamp and coverage |
| No matching events | Explain filters/period; only if evaluation coverage supports statement |
| Disabled optional feature | Do not imply a failed evaluation; disclose conditional availability where relevant |
| Pending/failed processing | Distinguish operational state from a valid nonmatch |
| Suspended publication | Hide affected active output and disclose suspension; retain authorized audit evidence |
| Partial coverage | Identify limitations; do not imply complete market scan |
| Insufficient/missing/invalid data | Explain inability to evaluate; never substitute zero |
| Delayed/stale data | Show status and last available observation; avoid current claims |
| Provider failure/quota exhaustion | Explain unavailable updates; show last valid data only if licensed and clearly labeled |
| Correction/retraction | Mark affected evidence and provide revised status/history |
| Unauthorized/limit reached | Explain access or disclosed limit without leaking private data |

## 9. User experience and language

Website-first navigation per ADR-008 and Brand Guidelines v0.4.0: homepage, Radar, Explorer, Pulse, Watchlists, Methodology and Account/Feedback; navbar-only global instrument search for eligible researchers, no customer sidebar or persistent mobile bottom navigation; restricted admin sidebar. Canonical instrument route as PRD-007. Kinetic Market Intelligence, responsive evidence-first layouts and reduced motion; detailed IA/DS/PS/WF reconciliation remains open. English canonical engineering vocabulary, beginner-friendly Indonesian user explanations, final language strategy TBD. Use two layers: Ringkasan (what happened) and Detail teknikal (how detected). Explain acronyms and trading sessions; no urgency or advice. Example simulated copy: “Volume perdagangan mencapai 3,4 kali rata-rata 20 sesi perdagangan sebelumnya. Ini menunjukkan aktivitas perdagangan lebih tinggi dari biasanya, bukan kepastian arah harga.” Missing data: “Data belum cukup untuk memeriksa kondisi ini.” Avoid implying RSI means cheap/expensive or reversal. Both layers and corrections remain accessible without payment. Follow brand guidelines and proposed WCAG 2.2 AA target; verify accessibility rather than claiming conformance.

## 10. Non-functional requirements baseline

Security: least privilege, authenticated private actions, protected credentials, secure transport, restricted audit access, no sensitive telemetry. Reliability: idempotent processing, explicit failure states, bounded retry/quota controls, tested recovery. Integrity: independent reference tests, versioned evidence, correction traceability, no silent missing-data substitution. Performance: measure core journey latency, ingestion lag, availability and capacity; numeric targets after validation. Accessibility: keyboard navigation, readable contrast, non-color-only market states, understandable errors. Privacy: minimal collection, reviewed retention/deletion, disclosed analytics. Maintainability: feature IDs, versioned requirements, test evidence and change control. Accepted ADRs and NFR v0.2.0 control; targets remain candidates pending evidence. NFR-015 requires separate 1.5× approved peak headroom and 60-minute approved-peak soak; R07 source wording reconciliation remains open.

## 11. Measurement and beta learning

NS-001 Weekly Meaningful Researchers: distinct eligible registered users completing valid event-detail or instrument-chart research in Monday–Sunday WIB week. ACT-001: eligible registered cohort members with first successful valid event-detail exploration within 168 hours of account creation divided by eligible cohort members with full observation. Do not restart at verification or exclude unverified eligible registrations to improve conversion. registration_completed means successful account creation. Verification conversion/time measured separately; exact contract pending J2. ACT-002 unchanged. RET-001/002: exact-day D7/D30 registration-cohort retention per SUCCESS_METRICS; trading-session context reported separately. VAL and UX-001-M1/M2/M3 measure usefulness, clarity, comprehension and research task completion. DAT/EVT measure coverage, freshness, precision, recall, evidence and corrections, including DAT-005–008 and EVT-M07–08. Freeze expected manifest by eligible instrument/session/active rule; valid matched and not matched count as completed, unavailable/pending/failed remain in denominator. Disabled optional rules excluded; no retrospective denominator shrinkage. Report B0 and B1 separately; missing telemetry is not zero. OPS/CST measure reliability, quotas and spend. TRU guardrails prohibit recommendation, unauthorized data incidents, prohibited processing and evidence access violations; zero detected incidents is not proof of compliance. No numeric growth targets before baseline. Weekly feedback and monthly learning review; no trading or profit telemetry. User research hypotheses remain unvalidated.

## 12. Release and acceptance gates

M00 documentation and M01 feasibility must both pass before explicit owner authorization of production implementation. Separately authorized bounded feasibility work may overlap documentation. M01 verifies provider, rights, cost and legal classification. M02–M03: data foundation and three core event rules independently verified. M04–M05: B0 journeys, security, privacy, accessibility, failure and recovery tests accepted in internal alpha. M06 limited beta and M07 public beta require written applicable data rights, Indonesian legal review with blockers resolved, approved B0 acceptance, published disclosures/methodology, tested operations, approved budget/capacity and owner authorization. Invited users are not exempt. Pause affected output or registration if capacity, rights or safety fail. M08 stable Free requires reviewed usefulness, comprehension, retention and sustainability evidence. M09/M10 monetization separate. No release gate passes on checklist clicks alone; retain evidence and owner decision.

## 13. Optional and future scope

B1 candidates: EVT-004–009 verified provider RSI/EMA/MACD crossings, EXP-003 provider indicators, PUL-002/003 provider breadth/movers, BRF-001 daily brief, RAD-004 saved filters, ALT-001 basic notifications; ALT-002 Telegram optional subject to demand, rights and review. All released beta features free. F features follow FEATURE_MATRIX and separate requirements/approval. Pro monitoring and Plus research are conditional; no billing or entitlement implementation in B0. Never paywall evidence for a displayed event or introduce prohibited advice. No automatic beta-to-paid conversion. Future AI research may explain terminology, summarize and compare authorized verified facts; no fabricated indicators, missing-data substitution, predictions, recommendations or personalized decisions. Separate rights, privacy, safety evaluation and budget approval precede any AI integration; Seeknail remains accountable. Historical studies require separate methodology approval.

## 14. Open decisions and risks

Open: provider semantics, coverage, quotas, cost and written rights; legal classification, purpose-specific retention/deletion, processors and regions; exact B1 provider contracts (MACD 12/26/9 candidate only); watchlist protective limits, account/admin action mappings, suspended privacy channel, high-risk classification and independent reviewer workflow; runtime compatibility, recovery authority, budget, staffing, accessibility and production brand assets. Guest access, verification policy, canonical route and granular permission direction are no longer undecided. No numeric limits or retention periods selected. No new endpoints, role schema or telemetry identifiers approved. Preserve R01–14, A01–04, RR-R01–07 accepted documentation, RR-C01–08 open, CV01 partial/CV02–14 open, SCV01–15, OBS-C01–06, PV01–14 open, DL01–26 unverified, LR01–06 open, CP-RC01–07, IA-RC01–07, DS-RC01–08, PS-RC01–10 and WF §7. Policy propagation is not closure.

## 15. Traceability and next steps

Each future task references PRD, feature, phase, principles, milestone, exact source versions and actual acceptance evidence. Agents must not invent provider fields, thresholds, permissions or limits. J1 next FUNCTIONAL_REQUIREMENTS v0.3.0; J2 features/journeys/metrics; J3 API and affected security/UI; J4 domain/capacity; J5 current index; J6 closure audit. Only affected artifacts revised, one at a time. M00 and M01 remain open; production implementation requires both accepted plus explicit authorization; external release independently gated.

| J0 policy | PRD trace | Audit |
|---|---|---|
| J0-P01 | 007, §9 | R01 |
| J0-P02 | 016/028, §3 | R02 |
| J0-P03 | 019, §3 | R06 |
| J0-P04 | 018 | R06 |
| J0-P05 | 014 | R06 |
| J0-P06 | 017 | R06/R11 |
| J0-P07 | 018 | R06 |
| J0-P08 | 016/019 | R02/R05 |
| J0-P09 | 016 | R02 |
| J0-P10 | 016 | R04 |
| J0-P11 | 016/028 | R04 |
| J0-P12 | 017/027 | R02/R03 |
| J0-P13 | 026/028 | R03 |
| J0-P14 | 026 | R03/R04 |
| J0-P15 | 027 | R03 |
| J0-P16 | 029, §11 | R05 |
| J0-P17 | 017 | R02/R04 |
| J0-P18 | 014 | R06 |

## 16. Cross-cutting acceptance scenarios (specification only)

| ID | Scenario | Expected result | Traceability |
|---|---|---|---|
| PRD-T01 | Current volume 201, prior mean 100 | Match; evidence records exact inputs | PRD-004/023, EVT-001 |
| PRD-T02 | Current volume 200, prior mean 100 | Valid nonmatch | PRD-023, EVT-001 |
| PRD-T03 | Prior mean zero or missing bar | Unavailable, not zero or nonmatch | PRD-023/024 |
| PRD-T04 | Close equals prior highest high or lowest low | Valid nonmatch for corresponding rule | EVT-002/003 |
| PRD-T05 | Only two candles or incompatible adjustment | No confirmed event; coverage disclosed | PRD-008/023 |
| PRD-T06 | Stats unavailable | B0 unaffected; B1 disabled or unavailable as applicable | PRD-009 |
| PRD-T07 | Single provider RSI snapshot | No crossing inferred | EVT-004/005 |
| PRD-T08 | Breadth and movers fail | Basic supported-subset Pulse remains independent | PRD-011–013 |
| PRD-T09 | Core expected input missing | Manifest denominator unchanged; unavailable counted | PRD-024, EVT-M01 |
| PRD-T10 | Optional rule disabled | Excluded from expected manifest | PRD-023, EVT-M01 |
| PRD-T11 | Provider corrects prior bar | Re-evaluate dependent windows, trace correction/retraction | PRD-025 |
| PRD-T12 | Free user views published event | Complete evidence, methodology and correction information accessible | PRD-004–006 |
| PRD-T13 | Chart plugin computes missing EMA | Reject implementation | X-008 |
| PRD-T14 | Provider supplies strong-buy rating | Do not expose | X-009 |
| PRD-T15 | User accesses another user's watchlist | Deny without leaking private information | PRD-014/028 |
| PRD-T16 | AI requested during beta | Not available; no external AI transfer | ADR-001-D04 |
| PRD-T17 | Telemetry unavailable | Report missing measurement, not zero activity | PRD-029 |
| PRD-T18 | M01 unresolved despite approved PRD | No production implementation or external release | M00/M01 |

| PRD-T19 | Guest or unverified requests protected search or evidence | Deny across web/REST/history; public synthetic preview remains | PRD-007/016/019/028 |
| PRD-T20 | Verification GET or repeated POST | GET non-consuming; one successful verification and logical welcome intent; delivery failure does not undo | PRD-016 |
| PRD-T21 | Unsafe or no longer authorized return | Homepage fallback | PRD-016/019 |
| PRD-T22 | Email change pending or conflicting | Old address retained until verified unique replacement; recent authentication required | PRD-016 |
| PRD-T23 | Revoke another own session | Revoked session cannot access protected output; deny cross-account revocation | PRD-016/028 |
| PRD-T24 | Suspended account requests privacy fulfillment | Research denied; safe identity-verified restricted channel; no general login | PRD-017/027 |
| PRD-T25 | Unverified or guest feedback | Deny; verified active submission conditional | PRD-018 |
| PRD-T26 | Watchlist mutation without verified limits or concurrent excess | Block or safely reject; no unlimited entitlement | PRD-014 |
| PRD-T27 | Admin reveal without separate grant or justification | Deny; mandatory audit and recent authentication required | PRD-026 |
| PRD-T28 | High-risk action without independent approval | Block; no self-escalation; immediate protective containment remains distinct | PRD-027 |
| PRD-T29 | Privacy request queued | Truthful pending status, not completed deletion; reviewed fulfillment | PRD-017 |
| PRD-T30 | Verification delayed beyond registration window | ACT-001 clock unchanged; separate verification measurement | PRD-029 |
| PRD-T31 | Instrument detail navigation | Canonical web path; REST unchanged; no implicit alias | PRD-007 |

All values in fixtures are synthetic. These scenarios supplement the 30 product-level requirements, not replace detailed FR/NFR or event fixtures. None executed.

## 17. Revision record

v0.3.0 incorporates J0-P01–18, retains all 30 requirement IDs (27 B0, three conditional B1), all existing event IDs and original 18 acceptance scenarios; adds proposed PRD-T19–31 for policy acceptance. v0.2.0 and v0.1.0 remain historical, unchanged. Existing source references are exact versions in metadata; downstream conflicts remain tracked rather than silently amended. No application tests executed (NOT_RUN), legal review, live provider calls, provisioning or implementation. This draft awaits owner review. Next: FUNCTIONAL_REQUIREMENTS v0.3.0 only after acceptance.
