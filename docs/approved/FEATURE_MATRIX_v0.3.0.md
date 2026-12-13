---
project: Seeknail
document: FEATURE_MATRIX
version: 0.3.0
status: draft
last_updated: '2026-12-13'
dependencies:
  M00_FINAL_DOCUMENTATION_AUDIT: 0.1.0
  PRD: 0.3.0
  FUNCTIONAL_REQUIREMENTS: 0.3.0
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
  PRODUCT_ROADMAP.md: 0.2.0
  ARTIFACT_REVISION_PLAN: 0.1.0
---

# Seeknail — Feature Matrix

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and authority

Master product feature inventory reconciled to accepted PRD v0.3.0, FUNCTIONAL_REQUIREMENTS v0.3.0 and J0-P01–18. Earlier inventory versions remain historical. The product and business dependencies were approved by the product owner in conversation; their original metadata remains unchanged. This draft elaborates approved scope, not a commitment to deliver future features or an implementation contract. P01–P14 apply to every row. Initial universe: supported IDX equities; daily completed bars. No fixed release date. ADR-001 governs processing; approved scope v0.2.0 governs release phases. M00 and M01 remain open; both require acceptance and explicit owner task authorization before production implementation. External release is separately gated. M01 feasibility, rights and legal review remain blocking gates.

## 2. Matrix conventions

B0 = required minimum beta; B1 = optional free beta enhancement; F = future, separately approved; X = prohibited. Stable identifiers below extend the B01–B09 scope identifiers. Access columns describe proposed stable plans, not current availability. Y = included when released; L = included with limits TBD; E = expanded capacity or capability, limits TBD; C = candidate, allocation not committed; — = not included in proposed plan; I = internal operational capability, never a customer entitlement. Beta Y means free for eligible authorized users when released; O means optional free enhancement; — means deferred. All future allocations require owner approval; no pricing or numeric limits are set. Plus inherits Pro, Pro inherits Free. No subscription implementation is required for beta.

## 3. Core beta inventory
| ID | Feature | Scope | Beta | Free | Pro | Plus | Dependency / acceptance outcome |
|---|---|---|---|---|---|---|---|
| RAD-001 | Daily event feed | B0/B01 | Y | Y | Y | Y | OPS-001/002, EVT-001–003; show valid published events, including corrected versions with disclosure; PRD-001/FR-001: Show confirmed daily events for supported universe with symbol, type, observation date and evidence link. Retracted events excluded from active feed; correction history remains traceable. |
| RAD-002 | Filter by type, symbol, date | B0/B01 | Y | Y | Y | Y | RAD-001; neutral filters, no investment ranking; PRD-002/FR-002: Filter by type, symbol and date; combined filters return matching records only; reset restores default view. Default to neutral chronology with stable tie-breakers; disclose sort; no recommended ranking or composite score. |
| RAD-003 | Event history | B0/B01 | Y | L | E | E | RAD-001; disclose coverage and retention; PRD-003/FR-003: Browse available event history within disclosed coverage; distinguish no matches from unavailable history. |
| DET-001 | Event evidence and rule version | B0/B02 | Y | Y | Y | Y | RAD-001; inputs, threshold, lookback, source and time visible; PRD-004/FR-004: Show instrument, timeframe, rule ID/version, measured inputs, threshold, lookback, source, provider versus derived provenance, units, observation/detection timestamps and limitations; evidence reproducible against reference fixture. |
| DET-002 | Plain-language explanation | B0/B02 | Y | Y | Y | Y | DET-001; deterministic copy, no AI needed; PRD-005/FR-005 (also UX-001): Render deterministic beginner-friendly Indonesian summary and technical detail; both available for every visible event; no AI dependency. |
| DET-003 | Freshness and correction disclosure | B0/B02 | Y | Y | Y | Y | OPS-003/004; no hidden stale or retracted evidence; PRD-006/FR-006: Display relevant freshness, correction and retraction information; never present stale or invalid evidence as current. |
| EXP-001 | Instrument search and metadata | B0/B03 | Y | Y | Y | Y | OPS-001; search, symbol and quote observations; supported universe only; PRD-007/FR-007: Verified active researchers search supported ticker/name using navbar-only global instrument search; display verified metadata and qualified symbol. Unsupported and unavailable results distinct. Canonical instrument web route `/instruments/{instrument_id}`; REST endpoints unchanged. No legacy alias approved. |
| EXP-002 | Daily historical chart | B0/B03 | Y | L | E | E | OPS-001/002; licensed validated bars, gaps visible; PRD-008/FR-008: Display licensed validated daily history with time and price units, gaps and adjustment disclosure; no invented bars. |
| EXP-004 | Instrument event history | B0/B03 | Y | L | E | E | RAD-001; link to complete evidence; PRD-010/FR-010: Show instrument event history linked to complete evidence; apply correction and coverage policy. |
| PUL-001 | Market overview | B0/B04 | Y | Y | Y | Y | OPS-001; basic supported-universe overview from authorized quotes and observations; disclose coverage and time; no breadth/movers dependency; PRD-011/FR-011: Display authorized quote observations and factual counts for the supported subset, with denominator, missing observations, source, coverage and observation time. No dependency on breadth or movers; do not reconstruct or claim full-market breadth. |
| WAT-001 | Personal watchlists | B0/B05 | Y | L | E | E | ACC-001, EXP-001; user selects symbols; PRD-014/FR-014: Verified active researchers manage own watchlists and supported membership; prevent cross-account access and duplicates. Numeric limits deferred until capacity evidence; require approved verified protective per-user/per-list limits and atomic enforcement before mutation activation. Reject safely when limits absent or reached. |
| WAT-002 | Watchlist event view | B0/B05 | Y | Y | Y | Y | WAT-001, RAD-001; no recommended symbols; PRD-015/FR-015: Show authorized events matching own selected instruments; no recommendations. Empty and unavailable states distinct; current account and membership authority required. |
| ACC-001 | Account registration and access | B0/B06 | Y | Y | Y | Y | Secure authentication and authorization; PRD-016/FR-016: Secure registration creates unverified account and durable verification intent atomically. Research requires verification; GET confirmation does not consume token, POST consumes valid single-use token and commits verification with one deduplicated logical welcome intent. Delivery failure does not undo verification; no exactly-once SMTP claim. Login/verification returns to homepage or safe currently authorized destination. Generic throttled recovery/resend; view and revoke own sessions including other devices. Recent authentication and verified new address before replacing old address; transactional uniqueness, affected session revocation and safe old-address notice. Exact action contracts deferred to J3. |
| ACC-002 | Account and privacy controls | B0/B06 | Y | Y | Y | Y | ACC-001; privacy requests and deletion workflow; PRD-017/FR-017: Provide own account/privacy controls, identity-verified durable privacy requests, status tracking and reviewed fulfillment. Suspended accounts denied research but retain safe restricted privacy request channel; no general login implied. No deletion claim on enqueue; reconcile backups/current authority to prevent resurrection. Exact retention periods deferred to legal review; no indefinite storage or unapproved processing. |
| FBK-001 | Feedback and issue reporting | B0/B06 | Y | Y | Y | Y | Minimal data collection; report event correctness; PRD-018/FR-018: Only verified active accounts submit usefulness, clarity, suspected data error and feature feedback; no anonymous or unverified submissions. Optional text, minimal data, acknowledgment, restricted triage, separate optional contact consent; exclude raw text from analytics. |
| PUB-001 | Landing and beta information | B0/B08 | Y | Y | Y | Y | Accurate release status and coverage; PRD-019/FR-019: Public homepage states actual release status, free beta, coverage and limitations; only public information and clearly labeled synthetic previews for guests/unverified accounts. No actual protected market search or research data. Homepage is default post-login/verification entry unless safe authorized return. |
| PUB-002 | Methodology and glossary | B0/B08 | Y | Y | Y | Y | DET-001; accessible beginner explanations; PRD-020/FR-020: Publish accessible methodology and glossary consistent with rule versions and actual data. |
| PUB-003 | Terms, privacy and disclosures | B0/B08 | Y | Y | Y | Y | Legal review before external access; PRD-021/FR-021: Publish reviewed terms, privacy and non-advisory disclosures before external access. |

Guests and unverified accounts may access public information and clearly labeled synthetic previews only; actual search, charts, Radar, Pulse, event evidence and watchlists require verified active accounts and current rights. Feedback requires verified active accounts. Suspended accounts have no research access; a restricted identity-verified privacy channel remains available. Public methodology and disclosures must not leak protected evidence. History limits cannot hide evidence for an event that is displayed. Quote and change fields use verified provider values; exact history windows remain subject to rights and capacity. EXP-003 and PUL-002/003 are optional B1, not core dependencies.

## 4. Technical event inventory
| ID | Canonical event identifier | Scope | Beta | Free | Pro | Plus | Candidate rule |
|---|---|---|---|---|---|---|---|
| EVT-001 | VOLUME_SPIKE | B0 | Y | Y | Y | Y | Volume > 2× preceding 20-session mean |
| EVT-002 | PRICE_HIGH_BREAKOUT | B0 | Y | Y | Y | Y | Close above preceding 20-session high |
| EVT-003 | PRICE_LOW_BREAKDOWN | B0 | Y | Y | Y | Y | Close below preceding 20-session low |
| EVT-004 | RSI_LOWER_THRESHOLD_CROSSING | B1 | O | C | Y | Y | Verified provider RSI(14) crosses below 30 |
| EVT-005 | RSI_UPPER_THRESHOLD_CROSSING | B1 | O | C | Y | Y | Verified provider RSI(14) crosses above 70 |
| EVT-006 | EMA_UPWARD_CROSSOVER | B1 | O | C | Y | Y | Provider EMA20 crosses above EMA50 |
| EVT-007 | EMA_DOWNWARD_CROSSOVER | B1 | O | C | Y | Y | Provider EMA20 crosses below EMA50 |
| EVT-008 | Provider MACD_UPWARD_CROSSOVER | B1 | O | C | Y | Y | Provider MACD crosses above signal line |
| EVT-009 | Provider MACD_DOWNWARD_CROSSOVER | B1 | O | C | Y | Y | Provider MACD crosses below signal line |
| EVT-010 | BOLLINGER_BANDWIDTH_CONTRACTION | F | — | — | C | C | Historical bandwidth contraction |
| EVT-011 | ATR_EXPANSION | F | — | — | C | C | Historical volatility expansion |
| EVT-012 | Relative outperformance | F | — | — | C | C | Benchmark comparison |
| EVT-013 | Relative underperformance | F | — | — | C | C | Benchmark comparison |

The three B0 rules and six conditional B1 events are approved scope, not verified implementation. B0 uses at least 21 compatible completed eligible daily bars, excluding the current bar from the 20-session baseline. Strict inequalities apply; equality does not match. Zero mean volume, missing sessions, unknown units or incompatible adjustment/finality yield unavailable for affected evaluations. Prefer a verified equivalent provider value only when definition and lineage match. B1 crossings require two comparable provider observations for adjacent eligible sessions: previous RSI >=30 and current <30, or previous <=70 and current >70; EMA/MACD crossings similarly depart from equality on the current side. No local warm-up or indicator fallback. NUM-BASIC-v1 exact comparisons govern; display rounding never drives predicates. Preserve all tied extrema chronologically, canonical qualified-symbol ordinal ordering, frozen expected manifest and generation-fenced event revisions under ADR-005. MACD parameters remain candidates. Exact parameters and fixtures belong to EVENT_CATALOG and INDICATOR_SPEC; A01–04 and J4 remain tracked. EVT-010–013 remain deferred, with provider metrics or separately approved comparable benchmark methodology. No composite score or default magnitude ranking.

## 5. Optional and future inventory
| ID | Feature | Scope | Beta | Free | Pro | Plus | Dependencies / boundary |
|---|---|---|---|---|---|---|---|
| EXP-003 | Verified provider indicators | B1/B03 | O | C | C | C | Verified non-advisory provider values, parameters, timestamps and rights; no local fallback; PRD-009/FR-009: B1 only: display verified non-advisory provider indicators with documented methodology, parameters, units, session, finality, revision semantics and rights. Missing or incompatible values are unavailable; no local calculation or warm-up. Exact display set TBD. |
| PUL-002 | Market breadth | B1/B04 | O | C | C | C | Verified breadth data; unavailable distinct from zero; PRD-012/FR-012: B1 only: show verified provider breadth counts; missing values distinct from zero; explain denominator and scope. |
| PUL-003 | Market movers | B1/B04 | O | C | C | C | Verified movers; disclosed sort metric; PRD-013/FR-013: B1 only: show verified provider movers sorted by disclosed observed metric, with period and coverage; no best-stock framing. |
| BRF-001 | Factual daily market brief | B1 | O | C | C | C | RAD/PUL; no stock picks |
| RAD-004 | Saved neutral filters | B1 | O | C | Y | Y | RAD-002, ACC-001 |
| ALT-001 | Basic user-defined notifications | B1 | O | C | Y | Y | WAT, consent, delivery and legal review |
| ALT-002 | Telegram delivery | B1/F | O | C | C | C | ALT-001; optional, not a launch dependency |
| RAD-005 | Advanced event filters | F | — | — | Y | Y | RAD-002; disclosed metrics |
| RAD-006 | Additional timeframes | F | — | — | Y | Y | Validated bars, quotas, licensing |
| SCR-001 | Custom AND/OR screener | F | — | — | Y | Y | Verified provider-supported filters or permitted basic condition matching; user-defined conditions |
| SCR-002 | Saved scans and custom rules | F | — | — | Y | Y | SCR-001; reproducible definitions |
| ALT-003 | Advanced custom alerts | F | — | — | Y | Y | SCR/ALT; deduplication and opt-out |
| ALT-004 | Email notification delivery | F | — | — | C | C | Consent and delivery controls |
| CMP-001 | Stock comparison | F | — | — | Y | Y | EXP; comparable periods and units |
| ANA-001 | Basic historical event analytics | F | — | — | C | Y | Sufficient licensed history; separate methodology approval under P07 and ADR-001 |
| ANA-002 | Advanced historical event studies | F | — | — | — | Y | ANA-001; separate methodology approval, sample size, distributions, bias |
| ANA-003 | Event intensity metric (retired identifier) | X | — | — | — | — | Superseded by ADR-001; native factual measurements remain part of DET-001, not a score |
| AI-001 | AI research explanations | F | — | — | — | Y | DET, authorized verified data, P10, AI evaluation, privacy, transfer rights and budget; no missing indicator calculation or advice |
| AUT-001 | Advanced scheduled research automation | F | — | — | — | Y | SCR/ALT; quota and user controls |
| POR-001 | User-recorded holdings and descriptive analytics | F | — | — | C | C | Privacy, accurate valuation; no allocation advice |
| XPT-001 | Licensed exports | F | — | — | — | Y | Explicit export rights and limits |
| INT-001 | Research integrations / public API | F | — | — | C | C | Distribution rights, authentication and quotas |
| MKT-001 | Additional markets and asset classes | F | — | — | C | C | Separate market validation and approval |
| SIM-001 | Historical paper research simulations | F | — | — | C | C | P07; no strategy recommendations |
| MOB-001 | Native mobile application | F | — | — | C | C | Separate product validation |
| STR-001 | Streaming market data | F | — | — | C | C | Provider support, rights and costs unverified |

B1 release is optional and free during beta; stable Free allocation must be reviewed before any transition. Do not silently remove beta functionality or promise future access. Give clear notice and preserve user data where appropriate. Telegram interest is not assumed; validate channel demand separately. All Y entries in future columns are proposed, not currently available.

## 6. Internal operations and monetization infrastructure
| ID | Feature | Scope | Access | Acceptance outcome |
|---|---|---|---|---|
| OPS-001 | Provider ingestion and instrument universe | B0/B07 | I | Licensed source, verified schemas, quotas, coverage and retry controls; PRD-022/FR-022: Ingest authorized provider data with verified schema, universe, quotas, retry and idempotency controls; no exposed credentials. |
| OPS-002 | Validation and deterministic event processing | B0/B07 | I | Completed compatible bars, basic arithmetic, reproducible fixtures, deduplication; no local indicator engine; PRD-023/FR-023: Validate compatible completed bars, evaluate the three approved B0 rules using permitted arithmetic, distinguish matched/not matched/unavailable from pending/failed, and deduplicate events. Freeze expected evaluation manifest before evaluation. |
| OPS-003 | Freshness and availability monitoring | B0/B07 | I | Distinguish delayed, stale, missing and invalid data; PRD-024/FR-024: Monitor coverage, freshness and provider errors; expose truthful status to affected journeys. |
| OPS-004 | Correction and retraction workflow | B0/B07 | I | Traceable versions, affected event updates; PRD-025/FR-025: Reprocess affected observations on corrections; retain traceable history and update/retract dependent events without silent overwrite. |
| ADM-001 | Internal health and audit console | B0/B09 | I | Restricted access, incident investigation; PRD-026/FR-026: Restricted admin console with separate guard/MFA and granular deny-by-default action permissions: sanitized health, ingestion, quota, jobs, correction review/replay, masked account support, session revocation, content/configuration, audit and mail diagnostics. Separate read, mutation, reveal and approval grants; sensitive reveal separately authorized, justified, recently authenticated and audited. No generic CRUD, direct canonical price edit, forced match, arbitrary SQL/PHP, secrets or rights/quota override. |
| ADM-002 | Incident response and suspension | B0/B09 | I | Stop affected outputs, disclose material corrections; PRD-027/FR-027: Authorized operators contain incidents and suspend affected output immediately; restoration/hold release and other high-risk changes require independent authorized approval and verification, no self-escalation or single-operator exception. Record incidents and material corrections; mandatory audit failure blocks affected privileged mutation. Current permissions/generation checked at execution. Exact high-risk classification and approval workflow pending J3. |
| SEC-001 | Security, backups and recovery | B0 cross-cutting | I | Tested authorization, secrets, recovery and privacy; PRD-028/FR-028: Enforce current session/account/rights/holds at protected boundaries; least privilege, separate admin guard/MFA, CSRF, persistent-worker isolation, secrets, restricted audit, safe recovery and privacy. No UI-only authorization or stale protected output. Verify applicable security and recovery requirements before release. |
| MET-001 | Minimal beta telemetry and feedback review | B0 cross-cutting | I | Privacy-aware activation, retention and data quality measurement; PRD-029/FR-029: Minimal disclosed approved telemetry; exclude test/bot/operator traffic and deduplicate. Preserve WMR, ACT-001 registration-based 168-hour window and existing retention definitions. Measure verification separately; exact event, denominator and observation window pending J2 and privacy approval. No raw email/token/feedback/watchlist content. |
| BIL-001 | Subscription billing and cancellation | F | I | Separate monetization gate, pricing and consumer review |
| BIL-002 | Plan entitlement enforcement | F | I | Server-side checks, transparent limits, no advice unlock |

Internal operations are not paid features. B0 cross-cutting rows elaborate existing release gates rather than expanding customer scope. No payment card or automatic paid conversion in beta.

## 7. Beginner-friendly Indonesian experience

Cross-cutting requirement UX-001 (B0; PRD-005/FR-005 and PRD-030/FR-030): preserve approved glossary labels and provide a short plain-language explanation alongside them. Prefer common Indonesian words, explain acronyms on first use, distinguish trading sessions from calendar days, and show what happened before explaining how it was calculated. Use neutral wording, no urgency or implied action. English remains canonical for engineering. Use approved glossary; specific copy remains subject to comprehension and editorial review.
| Event | Beginner-facing explanation (illustrative copy) |
|---|---|
| Lonjakan Volume | Volume perdagangan lebih dari dua kali rata-rata 20 hari perdagangan sebelumnya. |
| Penembusan Tertinggi 20 Sesi | Harga penutupan melewati harga tertinggi dalam 20 hari perdagangan sebelumnya. |
| Penembusan Terendah 20 Sesi | Harga penutupan turun di bawah harga terendah dalam 20 hari perdagangan sebelumnya. |
| RSI Menembus Ambang Bawah | RSI dari penyedia turun melewati angka 30. RSI adalah indikator yang mengukur kekuatan perubahan harga. |
| RSI Menembus Ambang Atas | RSI dari penyedia naik melewati angka 70. Angka ini menggambarkan kondisi indikator, bukan kepastian arah harga berikutnya. |
| Insufficient data | Data belum cukup untuk memeriksa kondisi ini. |
| Delayed data | Data yang ditampilkan tidak langsung mengikuti perubahan pasar. Lihat waktu pembaruan terakhir. |

Use a two-layer event detail: (1) what happened, in plain language; (2) how it was detected, with values, comparison method, source, timestamps and limitations. Both layers free for any authorized visible event; no plan may paywall essential evidence. Validate comprehension with Indonesian beginners: ask them to paraphrase the event, identify the evidence and distinguish it from a recommendation. Set quantitative acceptance targets in SUCCESS_METRICS.md after baseline research. Do not equate RSI thresholds with cheap/expensive stocks or future reversal.

## 8. Entitlement and limits policy
| Dimension | Beta | Stable Free | Pro | Plus |
|---|---|---|---|---|
| Price | Rp0 | Rp0 | TBD | TBD |
| Watchlist count / symbols | TBD | TBD | Expanded TBD | Expanded TBD |
| Historical browsing window | TBD | TBD | Expanded TBD | Expanded TBD |
| Saved screeners / custom rules | Deferred | Not committed | TBD | TBD |
| Alert count and frequency | Optional TBD | Not committed | TBD | TBD |
| AI and export quotas | Deferred | — | — | TBD |
| Evidence, corrections, disclosures | Always included | Always included | Always included | Always included |

Determine limits from measured cost, provider rights, capacity and user research. Watchlist mutations remain blocked until verified protective limits are approved and enforced atomically; no unlimited entitlement. Exact retention periods require legal review before applicable processing; no indefinite storage permission. Clearly communicate limits; do not artificially degrade accuracy. Access differences in coverage or freshness must be disclosed and approved. No client-only entitlement checks after billing launches. Never expose upstream API keys. Plan changes require documented migration and cancellation behavior. Pricing experiments are not approved prices.

## 9. Prohibited inventory
| ID | Prohibited feature | Scope |
|---|---|---|
| X-001 | Buy/sell/hold recommendations or disguised ratings | X |
| X-002 | Suggested entry, exit, stop-loss or take-profit | X |
| X-003 | Personalized allocation or rebalancing advice | X |
| X-004 | Actionable future price/profit predictions or guarantees | X |
| X-005 | Investment attractiveness rankings and misleading urgency | X |
| X-006 | Automated trading, broker execution, custody or fund management | X |
| X-007 | Unauthorized storage, display, redistribution or third-party processing | X |
| X-008 | Independent financial indicator formulas or hidden library, SQL, chart, worker or AI fallback | X |
| X-009 | Proprietary financial scoring, composite event ratings and provider advisory ratings | X |

Applies to all plans, UI, API, AI, notifications, marketing and exports. A disclaimer or renamed field does not make prohibited functionality acceptable.

## 10. Dependency and delivery order

1. Complete M00 documentation acceptance and verify legal/data rights, provider schema, coverage, quotas and history at M01 before explicit implementation authorization; authorized feasibility probes only under applicable permissions.
2. Establish OPS-001–004, SEC-001 and reproducible EVT-001–003 fixtures.
3. Build RAD/DET, then EXP/PUL, account/watchlist and feedback flows; public methodology and beginner copy are release requirements.
4. Complete ADM, MET, privacy and operational acceptance; limited beta and public beta require owner approval and all applicable gates.
5. Review evidence and selectively release B1; no B1 dependency may block B0.
6. Validate stable Free, then separately evaluate Pro/Plus, billing and future capabilities. No calendar deadline.

See section 13 for endpoint dependencies and evidence. No provider advisory ratings may be exposed.

## 11. Feature acceptance and traceability

Every PRD requirement and implementation task should reference a feature ID, scope classification, applicable P01–P14, dependencies, user outcome, acceptance tests and release gate. IDs remain stable; retire rather than reuse. Test entitlement boundaries, data failure states, correction visibility, prohibited recommendation leakage and beginner comprehension where relevant. Record status separately from scope: proposed, specified, implemented, verified, released, retired. All features are planning-stage; no implementation or validation claimed. Any B0 reduction, new B0 capability, entitlement change or prohibited-boundary change requires explicit owner review and versioned change control. No coding begins solely on approval of this matrix.

## 12. Open decisions and approval

All J0 policies are accepted; this revision awaits owner review. Guest access is no longer undecided. Exact numeric limits, retention periods, prices, B1 activation, notification channels, AI model and budget, historical methodology and dates remain open. Stable paid allocations remain proposals, including Y/E entries; no billing or paid launch authorized. Exact account/admin action mappings, restricted privacy channel, high-risk approval workflow and canonical route reconciliation remain J3 obligations. Verification metric event, denominator and window remain J2 obligations. Provider rights, schemas, quotas, costs, coverage and legal classification remain blockers. Next artifact after acceptance: USER_JOURNEYS v0.3.0.

## 13. Provider and processing dependency matrix

Processing categories: P = verified provider observation; D = permitted basic processing; S = ordinary software functionality; A = future grounded AI; X = excluded. Categories may combine and do not confer release permission.

| Feature family / IDs | Processing | Endpoint or source | Reported evidence / dependency |
|---|---|---|---|
| EXP-001, WAT-001, PUL-001 | P/S/D | quotes, search, symbol | 200 samples for BBCA; universe, batching and freshness unverified |
| EXP-002, EVT-001–003 | P/D | candles | 200 with two daily bars; 21 compatible completed bars not verified |
| RAD-001–003, DET-001–003, EXP-004, WAT-002 | D/S | validated observations and event records | Core evidence, chronology, corrections and coverage; no AI |
| EXP-003, EVT-004–009 | P/D | stats or verified provider source | stats 502; no successful indicator payload; disabled until validated |
| PUL-002 | P/S | breadth | 502; optional, unavailable is not zero |
| PUL-003 | P/S | movers | 502; optional, disclose sort metric |
| BRF-001, RAD-004, ALT-001/002 | D/S | authorized observations, rules and delivery | Optional; no recommendation or AI required |
| SCR-001/002, ALT-003/004, RAD-005/006, CMP-001 | P/D/S | validated observations; screen optional | screen empty body 400; schema unknown; no advisory presets |
| EVT-010–013, ANA-001/002, SIM-001, POR-001 | P/D/S | licensed comparable history | Future separate methodology and feasibility approval; no independent financial scoring |
| AI-001 | A/P/S | authorized verified observations and event evidence | Future only; no AI data transfer until approved |
| AUT-001, XPT-001, INT-001, MKT-001, MOB-001, STR-001 | P/D/S | relevant approved data and software | Future separate rights, feasibility and capacity review |
| ACC, FBK, PUB, OPS, ADM, SEC, MET, BIL | S/D/P as applicable | internal services and approved provider inputs | Operational controls; billing deferred |
| ANA-003, X-001–009 | X | none | Excluded across all tiers |

/api/analysis returned 502 and is restricted; no feature depends on advisory ratings. Source: supplied equticks-api-test-results(1).md, 2026-12-12, and ADR-001. Results are reported samples, not independently repeated tests. The supplied OpenAPI does not establish actual indicator fields, screener filters, contractual quotas or commercial rights. No endpoint is declared production-ready.

## 14. Acceptance scenarios (not executed)

| ID | Scenario | Expected outcome |
|---|---|---|
| FM-T01 | Stats unavailable | B0 independent; optional indicators disabled |
| FM-T02 | Two daily candles only | Core event unavailable; no silent scope reduction |
| FM-T03 | Threshold equality | No match with valid inputs |
| FM-T04 | Missing or incompatible baseline | Unavailable, not zero or nonmatch |
| FM-T05 | Breadth/movers fail | Basic Pulse with disclosed coverage |
| FM-T06 | Single provider RSI snapshot | No crossing inferred |
| FM-T07 | Optional rule disabled | Exclude from expected evaluation denominator |
| FM-T08 | Free user views event | Essential evidence, source and corrections accessible |
| FM-T09 | Chart plugin computes missing EMA | Reject implementation |
| FM-T10 | Provider returns strong-buy rating | Do not expose or use as recommendation |
| FM-T11 | User upgrades in future | No prohibited feature unlocked |
| FM-T12 | AI requests unlicensed data | Block transfer |
| FM-T13 | Beta optional feature later changes entitlement | Owner review, notice and appropriate data preservation |
| FM-T14 | M01 unresolved | No implementation authorization or external release |

## 15. J0 policy and requirement traceability

The following is a feature-level mapping of accepted policies, not new feature IDs or endpoints. PRD and FR numbers correspond one-to-one. The exact approved policy text is retained from J0. J0-P04 is narrowed by P07. All research entitlements require current verified active account authority and applicable rights; public and restricted account surfaces are exceptions only as specified above.

| Policy | Confirmed direction | Feature IDs | PRD/FR numbers | Audit finding |
|---|---|---|---|---|
| J0-P01 | Canonical instrument web route `/instruments/{instrument_id}` | EXP-001 | 007 | R01 |
| J0-P02 | Require email verification before research | ACC-001, SEC-001 | 016/028 | R02 |
| J0-P03 | Guest access limited to public information and synthetic previews | PUB-001, EXP-001 | 007/019 | R06 |
| J0-P04 | Guest feedback: registered users only | FBK-001 | 018 | R06 |
| J0-P05 | Defer numeric watchlist limits until capacity evidence | WAT-001 | 014 | R06 |
| J0-P06 | Defer exact privacy and retention periods to legal review | ACC-002, SEC-001 | 017/028 | R06/R11 |
| J0-P07 | Feedback eligible only for verified accounts | FBK-001 | 018 | R06 |
| J0-P08 | Post-login and post-verification homepage or safe authorized return | ACC-001, PUB-001 | 016/019 | R02/R05 |
| J0-P09 | One logical welcome email after verification | ACC-001 | 016 | R02 |
| J0-P10 | Recent authentication; verify new email before replacing old address | ACC-001 | 016 | R04 |
| J0-P11 | View and revoke own sessions; support logout from other devices | ACC-001, SEC-001 | 016/028 | R04 |
| J0-P12 | Suspended accounts blocked from research; safe restricted privacy request channel retained | ACC-002, ADM-002 | 017/027 | R02/R03 |
| J0-P13 | Granular administrator permissions, deny by default | ADM-001, ADM-002, SEC-001 | 026/027/028 | R03 |
| J0-P14 | Masked by default; separately authorized, justified and audited sensitive reveal | ADM-001 | 026 | R03/R04 |
| J0-P15 | Independent approval for high-risk privileged changes; no self-escalation | ADM-002 | 027 | R03 |
| J0-P16 | Activation 168 hours from account creation; measure verification separately | MET-001 | 029 | R02/R05 |
| J0-P17 | Durable privacy request, status tracking and reviewed fulfillment | ACC-002 | 017 | R02/R04 |
| J0-P18 | Require verified protective watchlist limits before activation | WAT-001 | 014 | R06 |

### Complete PRD/FR feature crosswalk

| PRD | FR | Feature IDs |
|---|---|---|
| PRD-001 | FR-001 | RAD-001 |
| PRD-002 | FR-002 | RAD-002 |
| PRD-003 | FR-003 | RAD-003 |
| PRD-004 | FR-004 | DET-001 |
| PRD-005 | FR-005 | DET-002, UX-001 |
| PRD-006 | FR-006 | DET-003 |
| PRD-007 | FR-007 | EXP-001 |
| PRD-008 | FR-008 | EXP-002 |
| PRD-009 | FR-009 | EXP-003 |
| PRD-010 | FR-010 | EXP-004 |
| PRD-011 | FR-011 | PUL-001 |
| PRD-012 | FR-012 | PUL-002 |
| PRD-013 | FR-013 | PUL-003 |
| PRD-014 | FR-014 | WAT-001 |
| PRD-015 | FR-015 | WAT-002 |
| PRD-016 | FR-016 | ACC-001 |
| PRD-017 | FR-017 | ACC-002 |
| PRD-018 | FR-018 | FBK-001 |
| PRD-019 | FR-019 | PUB-001 |
| PRD-020 | FR-020 | PUB-002 |
| PRD-021 | FR-021 | PUB-003 |
| PRD-022 | FR-022 | OPS-001 |
| PRD-023 | FR-023 | OPS-002 |
| PRD-024 | FR-024 | OPS-003 |
| PRD-025 | FR-025 | OPS-004 |
| PRD-026 | FR-026 | ADM-001 |
| PRD-027 | FR-027 | ADM-002 |
| PRD-028 | FR-028 | SEC-001 |
| PRD-029 | FR-029 | MET-001 |
| PRD-030 | FR-030 | UX-001 |

### Cross-cutting release and reconciliation boundaries

- ACC-001: non-consuming verification GET and explicit consuming POST; durable account/verification intent and one logical welcome intent; failed delivery does not undo verification, no exactly-once SMTP claim. Email change retains old verified address until unique verified replacement, with recent authentication, affected-session revocation and safe old-address notice. Own-session listing and revocation only. Homepage or currently authorized safe return; no forced Radar.
- ACC-002: durable identity-verified privacy request, status tracking and reviewed fulfillment; pending is not completed. Restricted suspended-account channel must not restore general login. Guest privacy guidance is public, not unrestricted account request access.
- ADM-001/002: separate admin guard/MFA, granular read/mutation/reveal/approval, masked default, separate reveal grant, purpose, recent authentication and durable audit. High-risk changes require independent authorized approval, current authority and evidence; no self-escalation or single-operator exception. Immediate protective containment is distinct from restoration. No arbitrary SQL/PHP, canonical price edits, forced matches or rights/quota overrides.
- MET-001: WMR counts distinct eligible registered users with successful valid event detail or validated chart Monday–Sunday WIB. ACT-001 retains eligible mature registration cohort and qualifying valid event detail within 168 hours from committed account creation; verification does not restart clock. ACT-002 and mature exact-day D7/D30 remain unchanged. Separate verification measurement pending J2 and privacy approval; synthetic previews and failed renders do not qualify; missing telemetry not zero.
- All R01–14, A01–04, RR-R01–07, CP-RC01–07 and IA/DS/PS/WF obligations remain tracked in the accepted M00 audit and decision log. R01/02/03/05/06 receive feature-level alignment only; R04 detailed contracts, R07 capacity wording, R08 domain consistency, R09/14 index, R10/13 design evidence, R11 provider/legal and R12 runtime/recovery remain open as applicable. RR-C01–08, CV01–14 (CV01 partial), SCV01–15, OBS-C01–06, PV01–14, DL01–26 and LR01–06 are not closed by this revision. No change to ADR-001–010.

### Additional acceptance specifications (NOT_RUN)

| ID | Scenario | Expected outcome | Trace |
|---|---|---|---|
| FM-T15 | Guest/unverified actual research | Deny; public synthetic preview only | FR-T21 |
| FM-T16 | Verification repeated | One logical welcome intent; GET non-consuming | FR-T22/23 |
| FM-T17 | Unsafe return | Homepage fallback | FR-T24 |
| FM-T18 | Pending email change or revoked session | Old address retained until verified replacement; revoked session denied | FR-T25/26 |
| FM-T19 | Suspended privacy request | Restricted identity-verified channel; no research | FR-T27 |
| FM-T20 | Ineligible feedback | No accepted submission | FR-T28 |
| FM-T21 | Missing or exceeded watchlist limits | Block or safely reject atomically | FR-T29 |
| FM-T22 | Unauthorized reveal | Masked default; deny reveal | FR-T30 |
| FM-T23 | High-risk action lacks approval | Block; containment distinct | FR-T31 |
| FM-T24 | Queued privacy request | Pending not completed | FR-T32 |
| FM-T25 | Late verification | Registration clock unchanged | FR-T33 |
| FM-T26 | Instrument navigation | Canonical web route; REST unchanged | FR-T34 |
| FM-T27 | Stale authority | No protected output or unsafe reopening | FR-T35 |

## 16. Revision record

Preserve v0.1.0 unchanged. v0.2.0 updates dependency versions, moves EXP-003 and PUL-002/003 to B1, moves EVT-004/005 to B1, removes local indicator requirements, retires ANA-003 without reusing its ID, adds X-008/009 and processing/endpoint traceability. All original IDs retained, including UX-001. No new B0 capability, price, budget, launch date or implementation authorized. No live API calls, legal review or acceptance tests performed. Artifact 026 remains paused. Approval recorded in conversation.

v0.3.0 reconciles accepted J0, PRD and FR; retains all feature IDs, scope and entitlement columns, and original FM-T01–14. FM-T15–27 are proposed specifications, all NOT_RUN. No other artifact amended. No implementation, live API calls, legal review or tests performed.

Validation correction (same draft version): section-scoped inventory comparison preserves all 76 tabular inventory rows and UX-001; entitlement dimensions and FM-T01–14 unchanged. Explicit PRD/FR crosswalk and policy finding references corrected; roadmap dependency uses its exact metadata name PRODUCT_ROADMAP.md. No runtime verification.
