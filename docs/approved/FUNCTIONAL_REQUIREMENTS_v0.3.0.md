---
project: Seeknail
document: FUNCTIONAL_REQUIREMENTS
version: 0.3.0
status: draft
last_updated: 2026-12-13
depends_on:
  - ADR-001.md@1.0.0
  - BUSINESS_MODEL.md@0.2.0
  - PRD.md@0.3.0
  - USER_JOURNEYS.md@0.2.0
  - USER_PERSONAS.md@0.2.0
  - FEATURE_MATRIX.md@0.2.0
  - PRODUCT_SCOPE.md@0.2.0
  - PRODUCT_PRINCIPLES.md@0.2.0
  - PRODUCT_GLOSSARY.md@0.2.0
  - SUCCESS_METRICS.md@0.2.0
  - PUBLIC_BETA_STRATEGY.md@0.2.0
  - PRODUCT_ROADMAP.md@0.2.0
  - FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - J0_OWNER_POLICY_DECISIONS.md@0.1.0
  - M00_FINAL_DOCUMENTATION_AUDIT.md@0.1.0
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
  - API_DESIGN.md@0.2.0
  - SECURITY.md@0.2.0
  - INFORMATION_ARCHITECTURE.md@0.2.0
  - PAGE_SPECIFICATIONS.md@0.2.0
  - DESIGN_SYSTEM.md@0.2.0
  - WIREFRAMES.md@0.2.0
  - COMPLIANCE_POLICY.md@0.1.0
  - EVENT_LIFECYCLE.md@0.1.0
  - NON_FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - DATA_LICENSING.md@0.1.0
  - LEGAL_REVIEW_CHECKLIST.md@0.1.0
  - AGENTS.md@0.1.0
---
# Seeknail — Functional Requirements

**Find patterns, not predictions.** | seeknail.net

## 1. Authority and scope

ADR-001–010, M00 audit v0.1.0, J0 v0.1.0 and PRD v0.3.0 are accepted in conversation; this FR revision remains draft. Downstream conflicts remain explicitly tracked; historical versions are preserved. This draft specifies observable behavior for B0, not implementation authorization. FR-001–030 map one-to-one to PRD-001–030; suffixes identify individual acceptance cases. Feature IDs remain canonical. FR-009, FR-012 and FR-013 are conditional B1; the other 27 requirements are mandatory B0. Optional rules and features are disabled by default and require explicit activation approval. M00 and M01 acceptance and owner authorization precede production implementation. P01–P14 and X-001–009 apply across all surfaces. Initial coverage is supported IDX equities, confirmed events from validated completed daily candles only. All released beta features are free within disclosed limits. No billing, AI, custom screener, intraday or trading execution in B0. No deadline. If a dependency fails, block the affected requirement and seek owner review rather than silently reducing scope.

## 2. Shared business rules

- BR-01 Identity: use verified qualified instrument identity; do not conflate tickers across markets or silently substitute instruments.
- BR-02 Time: distinguish observation/session, ingestion, detection and display times; report explicit timezone. Product reporting uses Asia/Jakarta; telemetry timestamps UTC. Session calendar and completion criteria require verification.
- BR-03 Evidence: every displayed active event has reproducible authorized evidence and rule version. Both Ringkasan and Detail teknikal are accessible without payment.
- BR-04 Evaluation: matched, not matched and unavailable are distinct. Missing, invalid or incomplete data cannot produce a confirmed event or a valid negative result.
- BR-05 Coverage: disclose supported universe, evaluated scope, relevant period and gaps. Never imply full IDX coverage without verification.
- BR-06 Neutrality: sorting and filters describe measured conditions, never suitability or expected profit. No buy/sell/hold, suggested trade levels, personalized advice or urgency.
- BR-07 Authorization: verify current session, verified active account for research and feedback, ownership, rights and holds at every protected read, mutation, execution and output boundary. UI visibility, cached authorization and prior admission are not authorization.
- BR-08 Mutations: acknowledge only committed changes; repeated submissions must not create unintended duplicates. Failed writes preserve last confirmed state.
- BR-09 Corrections: maintain authorized revision history, update dependent views and exclude retracted events from active results. Do not silently overwrite evidence.
- BR-10 Rights: ingest, retain, display and derive only as authorized; unknown rights block affected external use. No exposed upstream credentials.
- BR-11 Limits: disclose approved limits before enforcement; numerical values TBD. Watchlist mutations remain disabled until protective per-user and per-list limits are verified and approved; enforce atomically under concurrency. Never silently truncate results or conceal evidence for visible events.
- BR-12 Privacy: minimize collection, restrict access, enforce approved retention and distinguish requested from completed deletion. Exact retention periods require legal review; no indefinite storage or unauthorized processing. Reconcile restored records against independently current deletion and rights authority.

- BR-13 Processing: prefer verified equivalent provider observations. Local processing is limited to authorized parsing, normalization, verified unit conversion, arithmetic, filtering, sorting and condition matching. Label derived values with operands, units, window and source revisions. No independent financial indicator formulas, warm-up, proprietary scores, predictions or hidden library/SQL/chart/AI fallbacks.
- BR-14 Expected coverage: freeze a versioned instrument/session/enabled-rule manifest before evaluation; retain missing expected inputs and operational failures in its denominator. Disabled optional rules are excluded. Scope changes require approval and traceable effective dates.
- BR-15 Publication: distinguish evaluation outcome, processing state, event lifecycle, freshness and publication suspension. No active output with incomplete evidence, unresolved invalidation or unauthorized data.

## 3. Actors and permissions

| Capability | Guest | Unverified account | Verified active account | Suspended account | Restricted operator / system |
|---|---|---|---|---|---|
| Public information and labeled synthetic previews | Yes | Yes | Yes | Yes | Public only or authorized purpose |
| Actual search, Radar, evidence, Explorer, Pulse | Deny | Deny | Eligible | Deny | Explicit operational purpose; system processing only |
| Own watchlists | Deny | Deny | Eligible; mutations gated | Deny | No default access |
| Feedback submission | Deny | Deny | Own submission | Deny | Restricted triage / authorized processing |
| Own security controls | No | Restricted | Own | No general login | Explicit scoped actions only |
| Privacy requests | Public guidance | Identity-verified own request | Identity-verified own request | Safe restricted channel | Reviewed fulfillment only |
| Operational health/audit | No | No | No | No | Explicit read/write grants |
| Correct/contain/restore | No | No | No | No | Scoped permission; independent approval for high-risk changes |
| Provider ingestion | No | No | No | No | Authorized oversight / service identity |

Eligibility is conditional on current rights, release scope, feature availability and authority. Apply equally to Inertia, REST, partial reloads, history, caches and queued work. No guest actual market data or search; no general suspended-account login. Exact restricted privacy channel and action-level permission mapping remain J3 obligations. Separate administrator guard and MFA; no implicit superuser.

## 4. Market Radar and Event Details

### FR-001 — Confirmed event feed (PRD-001 / RAD-001 / JRN-002,003,008 / JT-002,003,006)
Input: authorized research request, available session and coverage. Return active confirmed events with qualified symbol, event type, observation date, timeframe and evidence link. Corrected events may appear only if still valid and visibly revised. Default ordering per ADR-005: observation session descending, canonical qualified symbol ordinal ascending, event type and stable ID ascending; disclose ordering. Show coverage and freshness. Do not require a new event each day.
Acceptance: A valid fixture appears once; an incomplete or retracted event never appears as active; a corrected valid event links to revised evidence; partial evaluation is disclosed even if results exist.

### FR-002 — Filter and reset (PRD-002 / RAD-002 / JRN-003 / JT-003)
Accept supported event types, qualified symbol and valid date selection within authorized history. Combine different filter dimensions using AND; proposed multiple values within one dimension use OR if multi-select is approved. Reject invalid date ranges and unsupported values with actionable feedback. Preserve valid selections on retry and return from details where feasible. Reset restores documented default. Result count refers to matching records within stated coverage; pagination or bounded browsing must not imply completeness beyond that scope.
Acceptance: combined fixture excludes nonmatching rows; invalid date does not silently broaden query; reset restores defaults; zero matches with complete evaluation differs from partial/unavailable results.

### FR-003 — Event history (PRD-003 / RAD-003 / JRN-003,008 / JT-003,006)
Browse authorized historical events by session. Disclose available range and retention limits; no invented history. Historical observations retain their rule version and correction status. Do not relabel old data as latest. Exact browsing window and pagination TBD.
Acceptance: out-of-coverage request explains limitation; valid empty date is distinct from missing history; visible event evidence remains accessible regardless of browsing limit.

### FR-004 — Complete event evidence (PRD-004 / DET-001 / JRN-002,004 / JT-002)
Resolve event identity from Radar, Explorer or Watchlist. Show instrument, timeframe, rule ID/version, measured inputs and units, threshold, lookback, source, provider versus derived provenance, operand revisions, observation and detection timestamps, limitations and relevant adjustment/completion context. Link methodology and relevant chart where authorized. Evidence must correspond to the same revision as the summary. If required evidence cannot be retrieved, do not render it as confirmed valid evidence.
Acceptance: independently reproduce a reference event; verify same revision across views; missing required input blocks valid evidence rendering; unauthorized history is not exposed.

### FR-005 — Deterministic explanation (PRD-005 / DET-002, UX-001 / JRN-002,004 / JT-002)
Generate Ringkasan from verified event values and approved Indonesian templates; explain what happened, comparison period and what the observation does not establish. Detail teknikal shows full evidence. Explain acronyms and trading sessions; never infer causes or future prices. No LLM dependency. Both layers share freshness and correction notices.
Acceptance: identical inputs/version yield equivalent factual explanation; missing values do not become zero or invented text; beginner can locate evidence; no advice language in either layer.

### FR-006 — Freshness and lifecycle disclosure (PRD-006 / DET-003 / JRN-002,004 / JT-002,009)
Show known delay or unknown delay, last verified observation and relevant stale/missing status. Corrected detail shows revised evidence and authorized reason/history; retracted link shows status and explanation rather than active observation. Historical data can be valid without being current.
Acceptance: stale fixture cannot display current label; retracted direct link is clearly marked; revision propagates to all affected views; unknown delay is not represented as zero delay.

## 5. Stock Explorer

### FR-007 — Instrument discovery (PRD-007 / EXP-001 / JRN-005 / JT-004)
Search supported ticker/name using validated query input. Display verified name and qualified symbol. Normalize input without changing identity. Distinguish no match, unsupported instrument and unavailable search. Do not assume provider search enumerates the full universe.
Acceptance: exact supported ticker resolves correctly; ambiguous matches remain selectable; unsupported and upstream failure have distinct outcomes.

J0-P01–03: Actual global instrument search is navbar-only and requires verified active research eligibility. Select a supported result to navigate to `/instruments/{instrument_id}`. REST paths remain unchanged; no legacy alias or redirect approved. Acceptance: guest/unverified direct requests deny protected data; canonical link resolves the selected identity; no protected results in public preview.

### FR-008 — Historical daily chart (PRD-008 / EXP-002 / JRN-005 / JT-004)
Show authorized validated daily bars in session order with price/time units, adjustment disclosure, available range and gaps. Do not fabricate bars, interpolate missing OHLC values or label incomplete bars as completed. Provide accessible textual data alternative within rights. Exact chart window and fields depend on verified schema.
Acceptance: reference bars match chart and textual alternative; missing session remains a gap; invalid bar excluded and disclosed; unauthorized range not returned.

### FR-009 — Provider indicators (PRD-009 / EXP-003 / JRN-005 / JT-004,010,014) — Conditional B1
Display only individually approved non-advisory provider indicators. Require a verified contract for meaning, methodology, parameters, units, instrument, timeframe, session, finality, revisions and permitted use. Preserve provider values and provenance; formatting must not change condition semantics. Disabled feature is not an expected observation. Enabled but missing/incompatible data is unavailable. No independent formula, recursive warm-up or library fallback; no advisory rating. Core charts and event history remain independent.
Acceptance: verified provider fixture displays the supplied value and metadata; missing or incompatible values show unavailable; a single snapshot cannot establish a crossing; disabled feature does not affect B0; reject any local or AI substitute.

### FR-010 — Instrument event history (PRD-010 / EXP-004 / JRN-005,008 / JT-004,006)
Show events belonging to selected qualified instrument within authorized coverage; link to complete evidence. Apply same lifecycle and filter semantics as Radar. Do not merge different instruments or silently omit coverage limitations.
Acceptance: only selected instrument appears; corrected/retracted state consistent with Radar; unavailable history distinct from no match.

## 6. Market Pulse

### FR-011 — Basic Market Pulse (PRD-011 / PUL-001 / JRN-006 / JT-004,010)
Display authorized quote observations and factual positive, negative and unchanged counts for a disclosed supported subset. Use compatible verified provider change values; unknown, stale beyond approved eligibility, invalid or missing observations must not count as unchanged. Show expected subset size, valid count, unavailable count, source, period and observation time; distinguish partial and unavailable states. Do not reconstruct or claim full IDX breadth. No dependency on movers or breadth. Exact fields and freshness policy follow provider validation.
Acceptance: 100 expected instruments with 38 positive, 32 negative, 20 unchanged and 10 unavailable yield 90 valid and 90% coverage; unknown is not zero; optional endpoint failure leaves valid core context available; stale observations are labeled.

### FR-012 — Provider breadth (PRD-012 / PUL-002 / JRN-006 / JT-004,010) — Conditional B1
Only after activation approval, display verified provider advancing, declining and unchanged counts and explain denominator and period. Show unknown counts as unavailable, not zero. Only calculate percentages when denominator and classification are verified and compatible; do not assume all categories sum to full exchange universe.
Acceptance: counts match reference; zero and unknown distinct; zero/unknown denominator produces unavailable percentage; partial scope disclosed.

### FR-013 — Provider movers (PRD-013 / PUL-003 / JRN-006 / JT-004,010) — Conditional B1
Only after activation approval, show verified provider instruments ordered by disclosed observed metric and period. Explain coverage and any limit. Link supported instruments to Explorer. Use deterministic tie handling; no best-stock labels or investment ranking. Exact provider sort options TBD.
Acceptance: ordering matches fixture including ties; missing metric not treated as zero; unsupported link does not substitute another instrument.

## 7. Watchlists, accounts and feedback

### FR-014 — Personal watchlists (PRD-014 / WAT-001 / JRN-007 / JT-005)
Eligible verified active owner can create/manage own lists and add/remove supported symbols. Proposed operations include rename/delete list; validate names and approved capacity before mutation. Membership unique per list. Repeated add/remove yields consistent final state without duplicates. Failed save preserves confirmed state; expired session requires authentication. No automatic recommendations or notification promise.
Acceptance: own mutations persist; duplicate and concurrent add cannot create duplicate membership; capacity boundary enforced; cross-account read/write denied; failure never displays false success.

J0-P05/P18: Require verified active ownership and approved protective per-user/per-list limits before any watchlist mutation activation. Check limits and uniqueness atomically with writes; concurrent requests cannot exceed limits. Missing limits block mutation; failed or rejected changes retain confirmed state. No arbitrary numerical entitlement or per-user provider dispatch. Acceptance: missing limits deny activation; concurrent boundary additions cannot both exceed capacity; disclose applicable approved limits.

### FR-015 — Watchlist events (PRD-015 / WAT-002 / JRN-007,008 / JT-005,006)
Return active events matching current authorized list membership and selected available period. Empty list offers supported search; populated list with no matches differs from unavailable evaluation. Removing membership does not delete shared market events.
Acceptance: membership change reflected after committed write; no events from another list/account; partial coverage visible; detail links preserve evidence.

Recheck current verified account and membership authority before output, including cached or paginated results; stale membership cannot expose removed or cross-account records.

### FR-016 — Registration and access (PRD-016 / ACC-001 / JRN-001,010 / JT-001)
Allow registration within approved beta capacity/invitation policy, secure sign-in, sign-out and recovery. No payment card or mandatory experience survey. Validate inputs under later authentication specification; avoid account enumeration. Expired/invalid session cannot perform protected actions. Return to permitted destination after authentication where feasible.
Acceptance: successful account creation counted once; incomplete registration not counted; invalid/expired credentials denied safely; sign-out invalidates applicable session; capacity restriction explained without fake scarcity.

J0-P02/P08–11: Registration commits an unverified account and durable verification intent atomically. Generic throttled recovery/resend avoids enumeration; expired, superseded or wrong-purpose tokens cannot verify. Confirmation GET is non-consuming; explicit POST consumes valid single-use token and commits verification plus one deduplicated logical welcome intent. Repeated or concurrent confirmation cannot create another welcome intent. Mail failure does not undo committed account state; queued is not delivered and SMTP exactly-once is not promised. Unverified accounts may use restricted own controls, verification, recovery and public information, not research or feedback. Login and successful verification default to homepage unless a safe currently authorized return exists; unsafe or revoked destinations fall back to homepage.

Own-session listing exposes only necessary safe metadata; users may revoke own sessions including other devices. Revocation denies subsequent protected output and actions; cross-account requests deny safely. Password reset revokes existing sessions and does not automatically sign in. Email change requires recent authentication, retains old verified address until new address verified and uniqueness committed, revokes affected sessions and notifies old address where safe. Pending, expired or conflicting changes cannot replace the old address. Exact session representation, pending-change expiry/cancellation, concurrency and action mappings remain J3; existing security numbers remain candidates.

Acceptance: failed registration cannot leave orphan verification intent; GET scanner does not consume token; repeated POST yields one logical welcome; failed delivery preserves verification; unsafe return falls back; stale session denied; pending/conflicting email change retains old address; cross-account session revocation denied.

### FR-017 — Account and privacy (PRD-017 / ACC-002 / JRN-010 / JT-001)
Expose own account controls, privacy information and documented deletion/request workflow. Verify identity for sensitive actions. Distinguish submitted, pending, completed and failed requests; exact lifecycle, timelines and retention TBD under legal/security review. Do not claim deletion until confirmed; disclose lawful retention limitations.
Acceptance: unauthorized request denied; status truthful; approved deletion/retention policy verified against test records; no other user's data exposed.

J0-P06/P12/P17: Identity-verified requests are durable and status visible only to authorized requester and reviewed fulfillment staff. Acknowledgment means accepted, not fulfilled; submitted/pending/completed/failed remain distinct. Suspended accounts lose research and general account access but retain safe restricted privacy channel; exact design pending J3. Completion requires verified fulfillment, lawful retention handling and backup/current-authority reconciliation to prevent resurrection. No exact periods or timelines selected; legal review gates applicable processing. Acceptance: suspended requester can use approved restricted channel without research access; queued request not reported deleted; unauthorized status lookup denied; restored obsolete data cannot reopen access.

### FR-018 — Feedback (PRD-018 / FBK-001 / JRN-009,013 / JT-007)
Accept usefulness, clarity, suspected data error and feature feedback from verified active accounts only; optional text and minimal relevant event context. Contact consent separate and optional. Acknowledge only accepted submission; retry deduplicates same submission, not distinct feedback. Restricted triage distinguishes suspected from confirmed errors. Future interest survey voluntary and not a purchase commitment.
Acceptance: successful submission acknowledged; failed submission retry safe; raw text excluded from analytics; unauthorized triage denied; no mandatory survey or brokerage data request.

J0-P04/P07: Only verified active accounts may submit; guest, unverified and suspended submissions denied at trusted boundary. Acceptance: direct requests from ineligible actors cannot create feedback or telemetry success; optional contact consent remains separate.

## 8. Public information

### FR-019 — Landing and beta status (PRD-019 / PUB-001 / JRN-001 / JT-001)
Public page states actual release status, scope, limitations and free beta terms when applicable. Prelaunch copy must not imply availability. Demo data visibly labeled. No profit claims, fake endorsements or urgency.
Acceptance: visitor can read without registration; prelaunch/limited/public states accurate; no checkout or misleading promise.

J0-P03/P08: Public homepage exposes only public information and clearly labeled synthetic previews to guests/unverified users; no actual protected data/search. Default entry after login or verification unless safe currently authorized return. Acceptance: public preview cannot be mistaken for live data; unsafe return falls back to homepage.

### FR-020 — Methodology and glossary (PRD-020 / PUB-002 / JRN-001,004 / JT-002)
Publish accessible definitions, event rules, versions, comparison periods, limitations and source/coverage explanations consistent with actual behavior. Preserve authorized historical rule definitions needed to explain visible events. Use plain Indonesian with canonical technical terms.
Acceptance: each active event links to matching methodology; version mismatch detected; beginner can locate definition without payment.

### FR-021 — Terms and disclosures (PRD-021 / PUB-003 / JRN-001 / JT-001)
Publish reviewed terms, privacy and non-advisory disclosures before external access. Present required acknowledgments according to approved legal policy; record applicable version where required. Disclosures do not substitute for functional safeguards.
Acceptance: reviewed versions accessible publicly; required acknowledgment workflow verified; external release blocked if required review absent.

## 9. Market data and event operations

### FR-022 — Authorized ingestion (PRD-022 / OPS-001 / JRN-011 / JT-008)
Use verified provider contract, authorized universe, session calendar and quota policy. Schedule and retrieve data; validate response before publication; persist only authorized observations. Record request outcome, quota information when available and ingestion timestamp without secrets. Bounded retry/backoff and quota exhaustion handling follow API_QUOTA_STRATEGY; never invent quota values or bypass limits. Repeated ingestion must not duplicate observations.
Acceptance: authorized fixture ingested once despite replay; malformed response quarantined or rejected; timeout/rate limit does not publish invalid data; credentials absent from customer output and telemetry.

### FR-023 — Deterministic condition processing (PRD-023 / OPS-002 / JRN-011 / JT-008,011,012,014,015)
Freeze the expected evaluation manifest before processing. For each eligible instrument/session/enabled rule version, validate the required completed compatible observations and evaluate the approved condition in section 11. B0 uses 21 eligible completed daily bars, with the current bar excluded from the preceding 20. Never skip a missing eligible session, synthesize a bar or silently splice incompatible series. Use NUM-BASIC-v1 exact comparisons before display rounding; retain all tied extrema chronologically. No binary float, epsilon or rounded predicate. Representation follows ADR-005. Optional B1 crossings require comparable provider values from both adjacent eligible sessions, never local calculation.
Record matched, not matched or unavailable with reason and evidence lineage; pending and failed are operational states, not valid negative outcomes. Matched produces a confirmed event only with complete authorized evidence. Not matched produces no active event. Unavailable produces no confirmed event and remains in expected coverage. Preserve logical deduplication identity: instrument + timeframe + observation session + event type + rule version. Revision and active-version policy follow reconciled EVENT_ENGINE_SPEC. Repeated or concurrent processing must not duplicate active events or allow stale input revisions to supersede newer validated results.
Acceptance: strict boundary fixtures in section 11; missing/invalid/incompatible inputs unavailable; replay and concurrency preserve one active logical event; evidence matches committed input revision; no local financial indicator, score or AI dependency.

### FR-024 — Coverage and freshness (PRD-024 / OPS-003 / JRN-011,008 / JT-006,008,012)
Track expected versus received valid observations and expected versus valid evaluations using the frozen manifest. Valid evaluation coverage = (matched + not matched) / expected evaluations; report unavailable, pending and failed separately. Disabled optional rules and ineligible sessions are outside the manifest; missing expected inputs remain inside it. Zero denominator yields N/A. Disclose universe, period, rule versions, source and last verified observation. Never assume a holiday, finality or zero delay. Monitor usable provider responses, compatible history, quota headroom and provider indicator availability when enabled. Unknown quota is unknown, not unlimited. Exact thresholds follow NFR and data specifications.
Acceptance: 100 eligible instruments × 3 B0 rules = 300 expected; 240 valid, 40 unavailable, 10 pending, 10 failed = 80% coverage; disabled B1 adds no expected evaluations; missing core data cannot shrink denominator; telemetry outage is unknown.

### FR-025 — Corrections and dependent re-evaluation (PRD-025 / OPS-004 / JRN-012 / JT-009,013)
Preserve authorized immutable revision lineage and identify every affected evaluation. For a corrected daily bar, examine its own session and the next 20 eligible sessions whose comparison windows include it, subject to actual rule dependencies. For enabled provider crossings, re-evaluate the corrected session and adjacent subsequent eligible session, and any additional observations the provider revises. No recursive local indicator replay. Revalidate compatibility, finality and rights. Suspend affected output when integrity cannot be established; atomically publish consistent revised evidence or retract invalid events, update dependent views and coverage, and retain authorized correction history. Restoration requires verified recovery and approval; reinstatement follows ADR-005 and EVENT_LIFECYCLE, retaining identity and corrected revision.
Acceptance: corrected prior high changes dependent breakout results; invalid event removed from active views; direct link shows retraction; repeated correction idempotent; stale concurrent evaluation cannot overwrite newer revision; partial propagation cannot present conflicting evidence as valid.

## 10. Administration and cross-cutting functionality

### FR-026 — Operational console (PRD-026 / ADM-001 / JRN-012 / JT-009)
Authorized operators inspect ingestion/evaluation health, coverage, freshness, quota, correction and incident records. Show actual timestamps and unknown values. Restrict sensitive logs and secrets; audit privileged access/actions. No public exposure of internal console.
Acceptance: unauthorized access denied; operator sees only permitted records; missing telemetry not healthy; secret redaction verified.

J0-P13/P14: Separate administrator identity/guard/session and MFA; granular deny-by-default read, mutation, sensitive reveal and approval grants. Provide sanitized ingestion, evaluation, quota, jobs, coverage, correction, incident and mail diagnostics; masked user lookup, scoped suspension/session revocation, versioned allowlisted content/configuration, controlled correction replay and restricted audit. Sensitive reveal requires separate grant, recorded purpose/justification, recent authentication and mandatory restricted audit; default remains masked. No generic CRUD, canonical price edit, forced match, arbitrary SQL/PHP, secret reveal or rights/quota override. Exact permission/action mapping and reviewer eligibility pending J3; existing role bundles are candidates.
Acceptance: read grant cannot mutate/reveal/approve; reveal without grant/reason/recent authentication/audit denied; masked lookup leaks no hidden fields; correction replay cannot force match; stale authorization denied.

### FR-027 — Incident management (PRD-027 / ADM-002 / JRN-012 / JT-009)
Record incident, affected scope, severity, evidence, containment and status. Authorized operator can suspend affected output or registration when required; communicate material impact. Restore only after verified recovery and appropriate approval. Proposed workflow: open → contained → investigating → corrected → verified → restored/closed; unresolved cases remain blocked. Exact roles and runbooks deferred.
Acceptance: suspension blocks affected output; unauthorized restore denied; verification and approval recorded; incident history traceable; critical rights/security issues remain contained until resolved.

J0-P12/P15: Authorized immediate protective containment is distinct from restoration or escalation. High-risk changes including permission escalation and hold release require independent authorized approval, verified evidence and current authority/generation at execution. No self-escalation or single-operator exception; unavailable reviewer blocks high-risk action. Mandatory audit failure blocks affected privileged mutation; do not represent containment as successful until effective. Exact high-risk classification and approval workflow pending J3. Acceptance: self-approval, missing reviewer, stale generation and missing audit deny high-risk mutation; protective containment is not delayed by restoration approval; restore only after verified recovery and applicable approval.

### FR-028 — Security and recovery behavior (PRD-028 / SEC-001 / JRN-010,012 / JT-001,005,009)
Enforce authorization, protect credentials, validate inputs, avoid sensitive error disclosures and support tested backup/recovery. Restored data must be validated for integrity, rights, privacy/deletion policy and current event revisions before serving. Detailed controls and targets follow NFR and SECURITY.
Acceptance: cross-account and privilege escalation tests denied; secrets absent from logs; recovery drill verifies consistent data and access; no restoration of deleted data contrary to approved policy.

Apply current durable session/account/rights/holds at protected admission, commit and output; revoke affected sessions on suspension and relevant security changes. Separate admin guard/MFA, CSRF and persistent-worker isolation per ADR-003/006/007; no stale protected output or UI-only authorization. Independently current recovery authority required before reopening; no obsolete rights/deletion resurrection. Acceptance: revoked session or rights cannot authorize later protected output; unsafe worker discarded; recovery remains closed if current authority unavailable.

### FR-029 — Product telemetry (PRD-029 / MET-001 / JRN-001,008,009,013 / JT-006,007)
Collect approved minimal events: registration_started/completed, event_detail_viewed, instrument_viewed, watchlist_updated/viewed, feedback_submitted, feature_interest_submitted. Count successful actions only where applicable; valid detail/chart rendering required for meaningful research. Deduplicate by telemetry event ID, exclude test/bot/operator traffic, use approved pseudonymous identity and UTC timestamps; report Asia/Jakarta cohorts. ACT-001 uses first valid event detail within 168 hours and mature cohorts; WMR counts unique registered researchers with qualifying detail/chart activity per calendar week. No raw feedback, secrets, holdings or trading outcomes in analytics. Telemetry outage is missing measurement, not zero activity.
Acceptance: replay counted once; failed render not counted; incomplete cohort excluded; guest traffic separate if approved; privacy and retention policy tested.

J0-P16: registration_completed means committed account creation, not verification or mail delivery. ACT-001 denominator remains eligible registration cohort with full 168-hour observation; do not restart clock or exclude eligible unverified registrations to improve conversion. WMR counts distinct eligible registered users with successful valid event detail or validated chart Monday–Sunday WIB. Preserve ACT-002 and exact-day mature D7/D30 retention. Verification measured separately; event name, denominator and window pending J2 and privacy approval. No raw email, tokens, feedback or private watchlist content. Acceptance: late verification does not reset clock; failed rendering and synthetic previews do not qualify; missing telemetry not zero.

### FR-030 — Beginner comprehension (PRD-030 / UX-001 / JRN-002,004 / JT-002)
Provide understandable Indonesian explanations, clear units/dates, accessible navigation and both evidence layers. Test with Indonesian beginners using approved research protocol: paraphrase event, identify comparison period/date, locate evidence and distinguish observation from advice. Record sample size, assisted/unassisted outcomes and misunderstandings. Resolve material misunderstandings before release; numerical targets deferred until baseline.
Acceptance: documented usability evidence and remediation; no mandatory experience questionnaire; technical evidence accessible to all authorized users; no color-only meaning.

## 11. Approved scope rules and boundary fixtures

B0 rules below are approved in PRODUCT_SCOPE v0.2.0. All require 21 compatible completed eligible daily bars, verified units, session calendar, finality and adjustment basis. The preceding 20 exclude the current bar. No gap skipping or synthetic fill. Fixtures are synthetic; NUM-BASIC-v1 exact predicates apply per ADR-005; no rounded operands, binary floating-point or epsilon tolerance. Physical storage details remain downstream decisions.

| ID / type | Condition | Boundary fixtures |
|---|---|---|
| EVT-001 VOLUME_SPIKE | Current volume > 2 × prior 20-session arithmetic mean; positive baseline | Mean 100/current 201 matched; 200 not matched; zero mean unavailable |
| EVT-002 PRICE_HIGH_BREAKOUT | Current close > maximum prior 20 highs | Prior high 100/current close 101 matched; 100 not matched |
| EVT-003 PRICE_LOW_BREAKDOWN | Current close < minimum prior 20 lows | Prior low 100/current close 99 matched; 100 not matched |
| EVT-004 RSI_LOWER_THRESHOLD_CROSSING (B1) | Provider RSI14 previous >=30 and current <30 | 30→29 matched; 29→28 not matched; 31→30 not matched |
| EVT-005 RSI_UPPER_THRESHOLD_CROSSING (B1) | Provider RSI14 previous <=70 and current >70 | 70→71 matched; 71→72 not matched; 69→70 not matched |
| EVT-006/007 (B1) | Provider EMA20/50 upward/downward crossover | Comparable adjacent sessions required; exact boundary policy in revised catalog |
| EVT-008/009 (B1) | Provider MACD line/signal line upward/downward crossover | Comparable adjacent sessions and parameters required; exact boundary policy in revised catalog |
| EVT-010–013 (F) | Deferred | No implementation authorization |

All B1 rules disabled until individually approved and verified. Missing previous provider value is unavailable for enabled crossings. No composite or proprietary score. Native measurements are evidence, not suitability or prediction. No financial formula fallback. Existing EVENT_CATALOG and INDICATOR_SPEC remain subject to J4 reconciliation; MACD 12/26/9 remains candidate only.

## 12. Shared states and transitions

| State | Required behavior / proposed Indonesian copy |
|---|---|
| Disabled | Fitur ini belum tersedia. Optional capability not activated. |
| Pending | Pemeriksaan kondisi belum selesai. Not a valid nonmatch. |
| Failed | Pemeriksaan kondisi mengalami gangguan. Disclose affected coverage. |
| Publication suspended | Informasi ini sementara tidak ditampilkan. Do not serve affected active output. |
| Loading | Sedang memuat data. Do not show false empty state. |
| Valid empty | Belum ada kejadian yang sesuai dengan filter Anda. Only when relevant evaluation is complete. |
| Partial | Sebagian saham belum dapat diperiksa. Show affected coverage. |
| Insufficient | Data belum cukup untuk memeriksa kondisi ini. |
| Known delay | Show known delay and last observation time. |
| Unknown delay | Waktu keterlambatan data belum diketahui. |
| Unavailable | Pembaruan data sedang mengalami gangguan. Retry or show labeled last valid data. |
| Corrected | Informasi kejadian ini telah diperbarui setelah koreksi data. |
| Retracted | Kejadian ini tidak lagi berlaku karena data atau perhitungannya telah dikoreksi. |
| Unauthorized/expired | Safe denial or reauthentication; no private data disclosure. |
| Mutation failed | Explain failure; preserve confirmed state; retry safely. |

Evaluation outcome and event lifecycle are separate: unavailable/not matched are evaluation outcomes, not active event statuses. Proposed lifecycle: confirmed → corrected (still valid) or retracted (invalid); corrected may be revised again or retracted. Reinstatement follows accepted ADR-005 and EVENT_LIFECYCLE: valid re-evaluation may reinstate as corrected under same identity; unavailable invalidated evidence is suspended, not retracted solely for missing input. Provisional events are outside B0. Freshness is independent of lifecycle. Exact status identifiers and persistence design deferred.

## 13. Acceptance traceability and release evidence

| Test group | Functional requirements | Minimum evidence |
|---|---|---|
| JT-001 | FR-016,017,019,021,028 | Registration, recovery, privacy, denial and public disclosures |
| JT-002 | FR-001,004–006,020,030 | Reproducible evidence, comprehension, non-advisory copy |
| JT-003 | FR-001–003 | Combined filters, reset, empty/partial/unavailable |
| JT-004 | FR-007–013 | Verified identity, chart and Basic Pulse; conditional indicators, breadth and movers tested only when enabled |
| JT-005 | FR-014,015,028 | Ownership, duplicates, capacity, failure |
| JT-006 | FR-001,003,010,015,024,029 | Calendar, freshness, recurring research and cohort telemetry |
| JT-007 | FR-018,029 | Feedback, consent, retry and privacy |
| JT-008 | FR-022–024 | Provider fixtures, quota, completed bars, rule boundaries and replay |
| JT-009 | FR-006,025–028 | Correction propagation, containment, audit and recovery |

| JT-010 | FR-009,011–013 | Optional endpoint failures isolated from core |
| JT-011 | FR-022–024 | Compatible history and strict thresholds |
| JT-012 | FR-023,024 | Frozen denominator and outcome accounting |
| JT-013 | FR-004,006,025,027 | Dependent correction and suspension |
| JT-014 | FR-009,018,023 | Missing provider indicators and deferred AI |
| JT-015 | FR-004–006,020,023 | Free evidence, provenance and no scoring |

Every FR has an acceptance outcome; implementation tasks must expand these into executable or documented manual cases with IDs such as FR-023-A01, fixture version, expected outcome, actual result and evidence. Test normal, boundary, failure, unauthorized and prohibited-content cases as applicable. Cross-cutting requirements apply beyond listed groups. No test is claimed passed. Release requires all B0 acceptance, verified provider feasibility and written rights, Indonesian legal review, approved budget/capacity, security/privacy/recovery, public methodology and owner approval. Limited beta is not exempt.

## 14. Optional and excluded behavior

B1 candidates FR-009/012/013, EVT-004–009, BRF-001, RAD-004, ALT-001 and optional ALT-002 require separate detailed requirements and approval before implementation; none blocks B0. All released beta capabilities free. F features follow FEATURE_MATRIX; no billing or paid entitlement implementation now. X-001–009 prohibited across UI, API, notifications, marketing and future AI. Provider /api/analysis ratings restricted; /api/screen deferred. Do not expose advisory provider output even if verified. ANA-003 retired. Future AI may explain authorized verified facts only after separate rights, privacy, safety and budget approval; no AI in beta, no missing-data fabrication, advice or predictions. Seeknail remains accountable.

## 15. Cross-cutting acceptance fixtures (proposed)

| ID | Fixture | Expected outcome | Trace |
|---|---|---|---|
| FR-T01 | 21 valid bars; volume 201 vs mean 100 | Matched, reproducible evidence | FR-004/023 |
| FR-T02 | Volume exactly twice mean | Not matched | FR-023 |
| FR-T03 | Zero baseline, missing eligible bar or incompatible adjustment | Unavailable | FR-023/024 |
| FR-T04 | Close equals prior high or low | Not matched | FR-023 |
| FR-T05 | Only two daily bars | No confirmed core event | FR-008/023 |
| FR-T06 | Stats 502; B1 disabled | Core Explorer unaffected | FR-009 |
| FR-T07 | Enabled RSI crossing with only current value | Unavailable; no fallback | FR-009/023 |
| FR-T08 | Breadth/movers fail | Basic Pulse remains independent | FR-011–013 |
| FR-T09 | Missing expected quote | Unavailable, not unchanged | FR-011 |
| FR-T10 | Disabled optional rule | Excluded from expected manifest | FR-023/024 |
| FR-T11 | Expected pending/failed/unavailable | Included in denominator, not valid | FR-024 |
| FR-T12 | Historical bar corrected | Re-evaluate dependent windows | FR-025 |
| FR-T13 | Concurrent stale result after correction | Cannot replace newer evidence | FR-023/025 |
| FR-T14 | Publication suspended | No affected active output | FR-006/027 |
| FR-T15 | Free user opens visible event | Complete authorized evidence accessible | FR-004/020 |
| FR-T16 | Local chart library computes EMA | Reject implementation | FR-009 |
| FR-T17 | Provider strong-buy rating | Never expose | FR-009/020 |
| FR-T18 | Cross-account watchlist request | Deny without disclosure | FR-014/028 |
| FR-T19 | Unknown quota or telemetry outage | Unknown, not unlimited or zero | FR-022/024/029 |
| FR-T20 | M01 unresolved | No production implementation authorization | FR-021/022 |

| FR-T21 | Guest/unverified actual search or evidence | Deny protected output; synthetic preview public | FR-007/016/019/028; PRD-T19 |
| FR-T22 | Registration commit fails | No orphan account or verification intent | FR-016; PRD-T20 |
| FR-T23 | Verification GET and repeated/concurrent POST | GET non-consuming; one logical welcome; failed delivery does not undo | FR-016; PRD-T20 |
| FR-T24 | Unsafe or revoked return | Homepage fallback | FR-016/019; PRD-T21 |
| FR-T25 | Pending/conflicting email change | Old address retained; recent authentication required | FR-016; PRD-T22 |
| FR-T26 | Own other-session revocation; cross-account attempt | Own revocation effective; cross-account denied | FR-016/028; PRD-T23 |
| FR-T27 | Suspended privacy request | Research denied; restricted identity-verified channel | FR-017/027; PRD-T24 |
| FR-T28 | Guest/unverified/suspended feedback | No accepted submission | FR-018; PRD-T25 |
| FR-T29 | Absent limits or concurrent capacity excess | Mutation blocked or safely rejected | FR-014; PRD-T26 |
| FR-T30 | Reveal without grant, reason, recent auth or audit | Deny; masked default | FR-026; PRD-T27 |
| FR-T31 | High-risk change without independent approval | Block; no self-escalation; containment distinct | FR-027; PRD-T28 |
| FR-T32 | Queued privacy request | Pending not completed; reviewed fulfillment | FR-017; PRD-T29 |
| FR-T33 | Verification beyond 168h | Registration clock unchanged; separate measurement | FR-029; PRD-T30 |
| FR-T34 | Instrument navigation | Canonical web path; REST unchanged | FR-007; PRD-T31 |
| FR-T35 | Stale session/rights or recovery authority absent | No protected output or reopening | FR-028; PRD-T23/24 |

All fixtures are specifications, not executed tests (NOT_RUN). Existing FR acceptance outcomes and JT traceability remain applicable.

## 16. Decisions, blockers and revision record

Preserves FR-001–030 and their PRD/feature mappings, original permission baseline, mutation safety, feedback, privacy and lifecycle policies. Revised FR-009/012/013 to conditional B1; FR-011 to supported-subset Basic Pulse; FR-023–025 to API-first condition processing, expected manifest and bounded dependency re-evaluation. Added BR-13–15, JT-010–015 traceability and 20 proposed cross-cutting fixtures. Original v0.1.0 unchanged.

Evidence: supplied Equticks test report dated 2026-12-12 records successful samples for quotes, candles (two bars), search and symbol; 502 for movers, breadth, stats and analysis; screen empty request rejected with 400. These are not production readiness evidence. Authentication discrepancy, complete universe, history, volume units, finality, adjustments, revisions, quotas, costs, commercial rights and legal classification remain open under M01. No new API tests performed.

Open decisions: exact account/admin action mappings, restricted privacy channel, high-risk classification and reviewer workflow, numeric watchlist limits, retention/processor/region/legal review, provider contracts, compatibility and recovery authority. Guest access, verification, canonical route and permission direction are confirmed, not open. No new endpoints or role schema selected. Existing API §13 semantics remain: 409 snapshot/idempotency conflict; 412 stale supplied precondition; 428 missing required precondition; 422 validation; 202 durable acceptance not completion. Map actions in J3. Preserve R01–14, A01–04, RR-R01–07 accepted documentation, RR-C01–08 open, CV01 partial/CV02–14 open, SCV01–15, OBS-C01–06, PV01–14 open, DL01–26 unverified, LR01–06 open, CP-RC01–07, IA-RC01–07, DS-RC01–08, PS-RC01–10 and WF §7. R07 retains separate 1.5x approved peak headroom and 60-minute approved-peak soak. J4 retains A01–03 source reconciliation; A04 historical index J5. No closure implied.

### J0 traceability and downstream sequence

| Policy | FR / business rule | Audit | Downstream work |
|---|---|---|---|
| J0-P01 | FR-007 | R01 | API/IA/PS/WF |
| J0-P02 | FR-016/028; BR-07 | R02 | API/security/journeys |
| J0-P03 | FR-007/019 | R06 | features/journeys/UI |
| J0-P04 | FR-018 | R06 | features/journeys |
| J0-P05 | FR-014; BR-11 | R06 | API/database/capacity |
| J0-P06 | FR-017; BR-12 | R06/11 | legal/security |
| J0-P07 | FR-018 | R06 | API/UI |
| J0-P08 | FR-016/019 | R02/05 | journeys/UI |
| J0-P09 | FR-016 | R02 | API/jobs/journeys |
| J0-P10 | FR-016 | R04 | API/security/UI |
| J0-P11 | FR-016/028 | R04 | API/security/UI |
| J0-P12 | FR-017/027 | R02/03 | API/security/privacy UI |
| J0-P13 | FR-026/028 | R03 | API/security/admin UI |
| J0-P14 | FR-026 | R03/04 | API/security/admin UI |
| J0-P15 | FR-027 | R03 | API/security/admin UI |
| J0-P16 | FR-029 | R05 | metrics/journeys |
| J0-P17 | FR-017 | R02/04 | API/privacy UI |
| J0-P18 | FR-014; BR-11 | R06 | API/database/testing |

J1 FR revision only; after owner acceptance J2 FEATURE_MATRIX, USER_JOURNEYS, SUCCESS_METRICS; J3 API and affected security/UI; J4 domain/capacity; J5 current index; J6 closure audit. All existing requirement, feature, journey and JT identifiers retained; downstream mappings remain historical until reconciled. FR-T21–35 are proposed additional fixtures, not executed tests. Original v0.1.0 and v0.2.0 preserved. M00 and M01 remain open; production implementation requires both accepted plus explicit owner authorization; external release separately gated. No implementation, provisioning, live provider calls, legal review or tests performed.
