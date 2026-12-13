---
project: Seeknail
document: DATA_LICENSING
artifact: 040
version: 0.1.0
status: draft
last_updated: 2026-12-13
dependencies:
  ADR-001: 1.0.0
  COMPLIANCE_POLICY: 0.1.0
  LEGAL_REVIEW_CHECKLIST: 0.1.0
  DATA_PROVIDER: 0.2.0
  EQUTICKS_API_REFERENCE: 0.2.0
  SYSTEM_ARCHITECTURE: 0.2.0
  PRODUCT_ROADMAP: 0.2.0
---
# Data Licensing and Rights Enforcement

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and authority

Internal proposed controls implementing CP-06, CP-07, CP-11 and CP-12 and legal review area LR-05. This is not a licence, legal opinion, contract or grant of rights. Owner approval authorizes documentation only. Equticks is the intended provider, not an accepted licensor. Confirm the actual contracting entity and chain of authority for IDX and any intermediaries; do not assume direct IDX sourcing or that an additional direct exchange agreement is or is not required. B0 remains supported IDX equities, daily observations, neutral market intelligence. No new capabilities or commercial commitments.

## 2. Evidence baseline

| Evidence | Established | Not established |
|---|---|---|
| equticks-market-data-api.json, OpenAPI 3.0.3 / API 1.0 | Technical API description, plan-dependent history/timeframes/requests, possible delay, information-only language | Contractual permission for any intended use |
| equticks-api-test-results(1).md, reported 2026-12-12 | Quotes, candles, search, symbol returned 200; two daily bars; unauthenticated quote also returned 200 | Authentication policy, sufficient history, rights, SLA, quota caps |
| Same report | Movers, breadth, stats, analysis returned 502; empty screen returned 400 | Permanent unavailability or usable indicator contracts |
| ADR-001 | Accepted internal provider-first direction | Regulatory or contractual clearance |
| COMPLIANCE_POLICY and LEGAL_REVIEW_CHECKLIST | Internal controls and review questions | Counsel determination or signed licence |

No executed provider agreement, upstream permission, approved tariff or retention schedule was inspected. No new web research, API calls or provider correspondence performed. All rights below are UNKNOWN, not a finding that the provider prohibits them. Prior reported tests are not retroactive authorization. Restrict existing samples to authorized internal evidence handling; verify retention and purge if required. Do not publish them as demo data.

## 3. Rights matrix

Each row is an independent permission question. A grant must identify data, field, source, purpose, audience, territory, environment, channel, delay, retention, attribution and applicable limits. All rows start UNKNOWN/HOLD. Conditional and future rows do not expand scope.

| ID | Intended use | Stage | Evidence required | Status |
|---|---|---|---|---|
| DL-01 | Internal feasibility calls | M01 | Written test permission, endpoints, quota, sample handling | UNKNOWN |
| DL-02 | Development and staging | M01/M02 | Environment and personnel limits; synthetic default | UNKNOWN |
| DL-03 | Production collection | B0 | Authorized endpoints, instruments, frequency, delay | UNKNOWN |
| DL-04 | Raw payload retention | B0 | Permitted fields, purpose and maximum duration | UNKNOWN |
| DL-05 | Normalized database storage | B0 | History and retention limits, transformations | UNKNOWN |
| DL-06 | Transient cache | B0 | TTL, audience isolation, purge obligations | UNKNOWN |
| DL-07 | Historical OHLCV chart | B0 | History depth, delay, display rights | UNKNOWN |
| DL-08 | Quotes and instrument metadata | B0 | Field-level display, names and attribution | UNKNOWN |
| DL-09 | Basic Pulse subset aggregates | B0 | Counts, denominator and derived distribution | UNKNOWN |
| DL-10 | Derived technical event computation | B0 | Explicit treatment of basic comparisons and outputs | UNKNOWN |
| DL-11 | Event evidence and revision display | B0 | Operands, historical windows, corrections and derived rights | UNKNOWN |
| DL-12 | Invited external alpha/beta | M05/M06 | Named audience and external distribution permission | UNKNOWN |
| DL-13 | Public free beta | M07 | Public audience, registration limits, territory | UNKNOWN |
| DL-14 | Stable Free | M08 | Continuing free distribution and term | UNKNOWN |
| DL-15 | Paid Pro/Plus | M09/M10 | Commercial use, fees, metering and reporting | UNKNOWN |
| DL-16 | Provider indicators/breadth/movers | B1 | Field-specific rights and validated contracts | UNKNOWN |
| DL-17 | In-app condition notifications | B1 | Delivery and content permissions | UNKNOWN |
| DL-18 | Telegram notifications | B1 | Third-party channel and onward distribution | UNKNOWN |
| DL-19 | Market email notifications | Future | Channel-specific rights; not account mail | UNKNOWN |
| DL-20 | Exports and downloads | Future | Machine-readable redistribution and recipient restrictions | UNKNOWN |
| DL-21 | AI inference transfer | Future | Named processor, fields, geography and purpose | UNKNOWN |
| DL-22 | AI retention/training/outputs | Future | Separate retention, training prohibition/permission, output distribution | UNKNOWN |
| DL-23 | Backups and disaster recovery | B0 | Copies, locations, expiry and restoration restrictions | UNKNOWN |
| DL-24 | Operational logs and audit | B0 | Minimal authorized metadata and evidence retention | UNKNOWN |
| DL-25 | Termination and post-term handling | All | Return/deletion, backup expiry, permitted surviving rights | UNKNOWN |
| DL-26 | Marketing screenshots and previews | All | Public promotional use; synthetic default | UNKNOWN |

## 4. Contract and evidence register

Maintain a durable, versioned rights register in the relational authority. Proposed logical fields (not a new database schema): grant ID/version, contracting entity, provider and upstream chain, signed agreement/order/addendum references and hashes, authorized signer, dataset/field identifiers, operation, environment, audience, territory, channel, purpose, delay, history depth, storage/cache/backup durations, derivation and output terms, attribution text and placement, quota/reporting obligations, fees/currency/tax, effective/expiry dates, revocation/notice provisions, termination obligations, reviewer and review date. Store contracts in restricted document storage; no secrets in register or logs. Link every decision to applicable evidence and policy generation. Record explicit exclusions and unresolved ambiguities.

Proposed states: UNKNOWN, UNDER_REVIEW, GRANTED, DENIED, EXPIRED, REVOKED, SUSPENDED. Only a current GRANTED decision covering the complete requested operation is eligible; all others deny. A grant is not feature activation. Overlapping or contradictory terms require counsel resolution; do not choose the most permissive. Provider sales assurances or public marketing are leads, not sufficient evidence of upstream authority. Record amendments and precedence; never overwrite historical decisions. No admin override. Internal reviewer and counsel validate scope, owner approves cost and scope, engineering verifies enforcement. Roles may be combined internally but legal authority and evidence cannot be replaced by owner approval.

## 5. Dataset and derived-data boundaries

Map quotes, candles, search and symbol metadata to individual field grants; conditional stats/breadth/movers require separate review. Analysis remains restricted and screen future. Calendar/universe sources require their own rights. No scraping or alternative provider without separate approval. Preserve provenance and rights lineage for normalized and derived records; transformation does not erase restrictions. Derived events, counts, ratios, evidence windows, revisions and summaries may remain subject to contractual restrictions. Obtain explicit permission for computation AND each output channel, including exact operands and source attribution. If essential evidence cannot be displayed lawfully, hold affected B0 release and request owner-approved scope resolution; do not silently paywall or hide required evidence.

ADR-001 permits ordinary parsing, validation, verified unit conversion, counts, sums, means, ratios, extrema and condition matching; no independent RSI/EMA/MACD or hidden formula fallback. EVT-001 uses exact 20V > 2S with positive prior mean; EVT-002/003 compare close strictly against prior 20 highs/lows. All require 21 compatible completed eligible daily bars, all tied extrema, NUM-BASIC-v1 and provenance. No scores, recommendations or predictions. Rights do not validate methodology or data quality. B1 provider crossings disabled until comparable provider values and separate approval.

## 6. Enforcement architecture

Use existing PostgreSQL durable authority, provider gateway, work generations, publication holds and shared application services. Proposed enforcement points:

| Boundary | Required check and failure behavior |
|---|---|
| Scheduler/gateway | Before dispatch, verify collection purpose, scope, environment and current grant plus quota; unknown blocks normal dispatch |
| Response intake | Recheck current grant before persistence; discard or quarantine only where permitted; no unauthorized raw error logging |
| Canonical commit | Validate fields, lineage, retention and current generation atomically with commit |
| Evaluation | Check every input and derived processing grant; fence stale workers before committing |
| Publication | Check output grant, audience, channel, delay, attribution, current holds and revision |
| Inertia/API/chart/history | Resolve current authorization and rights before response, including counts, search, cursors and revisions |
| Cache | Bind scope and rights generation; TTL no longer than permitted expiry; deny if authority unavailable; invalidate on change |
| Notifications/AI/export | Separate purpose and recipient checks at enqueue and dispatch; disabled by default |
| Backup/restore | Verify backup permission and independent current rights/deletion authority before serving |

Rights checks must be enforced server-side, not by hiding UI. Use current authority and generation fencing at durable commit and response construction; prevent stale workers from republishing. In-flight external responses cannot be recalled; minimize exposure, record race incidents and follow contractual remedies. No shared private response cache by default. Invalidate affected cursor snapshots (existing 409 contract), avoid leaking withheld records through totals or errors. Generic withheld notice where permitted. No new endpoint or schema authorized by this document.

## 7. Audience, channel and commercial restrictions

Internal testing is not external alpha. Invited users are external even if free or under NDA. Public free beta and stable Free require distinct applicable grants; verified-account research remains baseline pending guest reconciliation. Guest/public marketing preview synthetic, clearly labelled, no real provider samples. Territory restrictions must be enforceable and reviewed; do not assume geolocation alone is sufficient. Do not expose raw provider proxy or credentials. User watchlists reuse authorized stored observations; no per-user provider fanout. Transactional verification/reset/welcome/security email is separate from market notifications and must not embed licensed data without rights.

Paid Pro/Plus requires explicit commercial terms, redistribution scope, fees, reporting, entitlement controls, tax/consumer review and owner-approved pricing. No automatic beta conversion. Essential evidence remains free to authorized researchers. No billing, exports or product AI in B0. Future notification channels require consent, factual content, source/session and limitations, no urgency or advice. No third-party onward transfer merely because user requests it.

## 8. AI and third-party processors

No product AI in beta. Future transfer requires named model vendor and subprocessors, authorized datasets/fields, purpose, processing locations, retention, deletion, training and human review terms, output rights, privacy/legal/security review and budget. Default no licensed data or PII in model prompts until explicitly permitted; prefer synthetic development fixtures. Verify whether no-training and retention settings are contractually enforceable. Embeddings, vector stores, traces, prompt caches, fine-tuning and generated summaries are separate processing/storage paths. No training on licensed data without separate scope decision and grant. No missing indicator fallback, advice, prediction or fabricated facts. Development agents receive no production secrets, PII or unauthorized licensed data. Artifact 041 elaborates safety; does not activate AI.

## 9. Retention, expiry and termination

No numeric retention duration is approved. Obtain maximum and minimum obligations by data class, including raw responses, normalized bars, derived events, revisions, caches, logs, backups and AI artifacts. Set effective retention to the strictest applicable compatible constraint; conflicts require legal review. Ensure required 21-session evidence is permitted before accepting B0. Track expiry and deletion jobs, replicas and processor copies. Keep only authorized minimal audit evidence; hashes and identifiers may themselves be restricted. Do not assume immutable history overrides deletion duties.

On expiry, revocation, suspected breach or uncertain rights: suspend affected collection/processing/publication, advance generation, cancel or fence queued work, invalidate caches and cursors, disable downstream delivery, inventory affected data and recipients, assess return/deletion and notification obligations with counsel. Rights withholding is independent of event lifecycle; do not mark valid events retracted solely because rights end. Do not silently shrink frozen evaluation manifests. Record unavailable/withheld state without disclosing restricted counts. Delete or return as required, including backups and third parties; if immediate backup deletion is technically impossible, obtain approved isolation/expiry arrangement, not an assumed exception. Legal hold conflicts require counsel. Record deletion verification and residual copies. Restore only after current independent authority, deletion ledger, rights, holds and security reconciled; old backup cannot resurrect permission. No fixed contractual notice deadline assumed.

## 10. Provider correspondence templates (unsent)

### A. Initial request (English)

Subject: Written market data usage and redistribution permissions — Seeknail

Hello Equticks team,

We are developing Seeknail (seeknail.net), an Indonesian market intelligence website for independent research, initially covering supported IDX equities and daily observations. We plan a free public beta, with possible paid research software later. We do not provide buy/sell/hold recommendations or trade execution.

Before proceeding, could you identify the contracting entity, applicable agreement and upstream data licensors, and confirm whether your licence authorizes each of the following? Please distinguish permitted, prohibited, conditional and separately priced uses, and identify the relevant contractual clauses or required addenda.

- DL-01: Internal feasibility calls — Written test permission, endpoints, quota, sample handling.
- DL-02: Development and staging — Environment and personnel limits; synthetic default.
- DL-03: Production collection — Authorized endpoints, instruments, frequency, delay.
- DL-04: Raw payload retention — Permitted fields, purpose and maximum duration.
- DL-05: Normalized database storage — History and retention limits, transformations.
- DL-06: Transient cache — TTL, audience isolation, purge obligations.
- DL-07: Historical OHLCV chart — History depth, delay, display rights.
- DL-08: Quotes and instrument metadata — Field-level display, names and attribution.
- DL-09: Basic Pulse subset aggregates — Counts, denominator and derived distribution.
- DL-10: Derived technical event computation — Explicit treatment of basic comparisons and outputs.
- DL-11: Event evidence and revision display — Operands, historical windows, corrections and derived rights.
- DL-12: Invited external alpha/beta — Named audience and external distribution permission.
- DL-13: Public free beta — Public audience, registration limits, territory.
- DL-14: Stable Free — Continuing free distribution and term.
- DL-15: Paid Pro/Plus — Commercial use, fees, metering and reporting.
- DL-16: Provider indicators/breadth/movers — Field-specific rights and validated contracts.
- DL-17: In-app condition notifications — Delivery and content permissions.
- DL-18: Telegram notifications — Third-party channel and onward distribution.
- DL-19: Market email notifications — Channel-specific rights; not account mail.
- DL-20: Exports and downloads — Machine-readable redistribution and recipient restrictions.
- DL-21: AI inference transfer — Named processor, fields, geography and purpose.
- DL-22: AI retention/training/outputs — Separate retention, training prohibition/permission, output distribution.
- DL-23: Backups and disaster recovery — Copies, locations, expiry and restoration restrictions.
- DL-24: Operational logs and audit — Minimal authorized metadata and evidence retention.
- DL-25: Termination and post-term handling — Return/deletion, backup expiry, permitted surviving rights.
- DL-26: Marketing screenshots and previews — Public promotional use; synthetic default.

For derived events we compare completed daily observations against the preceding 20 eligible sessions (volume mean, maximum high, minimum low). We intend to show exact supporting evidence, charts and source attribution. Please clarify whether derived outputs and underlying operands can be distributed, and whether IDX or another upstream party requires a separate agreement, approval or reporting. Please also confirm delayed-data requirements, user/territory limits, fees, quota terms, audit requirements and termination procedures. We would appreciate written terms before any production use or external release.

Thank you,
Seeknail team

### B. Initial request (Indonesian)

Subjek: Konfirmasi tertulis hak penggunaan dan distribusi data pasar — Seeknail

Yth. Tim Equticks,

Kami sedang merencanakan Seeknail (seeknail.net), situs informasi dan riset pasar saham IDX berbasis pengamatan harian, tanpa rekomendasi beli/jual/tahan atau eksekusi transaksi. Tahap awal berupa beta gratis, dengan kemungkinan layanan riset berbayar di masa depan.

Mohon konfirmasi tertulis mengenai badan hukum penyedia, perjanjian yang berlaku, sumber data dan kewenangan lisensi dari IDX maupun pihak hulu lainnya. Mohon jelaskan izin pengujian internal, penyimpanan dan cache, grafik historis, pengolahan data dasar, kejadian teknikal beserta bukti pengamatan, beta terbatas dan publik gratis, layanan berbayar, notifikasi, ekspor, pemrosesan AI pihak ketiga, pencadangan, retensi dan penghapusan setelah kontrak berakhir. Mohon jawaban per butir DL-01 sampai DL-26 pada matriks terlampir, termasuk batasan, biaya, atribusi, keterlambatan data, wilayah, jumlah pengguna, pelaporan dan pasal perjanjian terkait.

Apakah diperlukan izin atau perjanjian terpisah dengan IDX atau pemegang hak lain? Kami belum menganggap akses API sebagai izin distribusi. Kami akan menunggu kejelasan tertulis sebelum penggunaan produksi atau distribusi eksternal.

Terima kasih,
Tim Seeknail

### C. Follow-up and amendment request

Subject: Clarification of outstanding data rights — Seeknail

Thank you for your response. For each unresolved DL item, please confirm the exact permitted operation, dataset, audience, environment, channel, retention, effective dates, upstream authority and contractual clause. Where the current agreement does not cover the use, please provide a proposed addendum or identify the required licensor. We will keep the affected use disabled pending resolution. Please confirm whether the response is binding and who is authorized to execute the agreement.

### D. Expiry/termination confirmation

Subject: Data handling obligations on expiry or termination — Seeknail

Please confirm the effective cutoff, affected datasets and derived outputs, permitted surviving uses, required return/deletion, backup and audit evidence treatment, processor obligations, reporting and certification requirements. Please identify the governing clauses and any required deadlines. We will not assume continuing rights after termination.

Templates are drafts; no messages sent. Attach only sanitized scope/matrix, not credentials, real customer data or unauthorized samples. Verify recipient and authority before sending.

## 11. Gate and reconciliation register

M00 documentation in progress; M01 open. Bounded feasibility requires separate owner authorization and applicable test rights. M01 acceptance requires verified B0 technical contracts, sufficient history/coverage, quota/cost, written rights for intended B0 uses, counsel review and resolved blockers. M00 + M01 acceptance and explicit owner authorization precede production implementation. External release independently requires audience-specific rights, legal, security, acceptance, recovery and capacity evidence. Future paid/AI/channel releases separately gated. No owner override of rights holds.

| ID | Outstanding obligation |
|---|---|
| DL-RC01 | Reconcile rights register and generation enforcement with database, gateway, jobs and API contracts; no silent schema changes |
| DL-RC02 | Resolve FR/PRD016/017/026/027, feature matrix, journeys and metrics targeted requirements |
| DL-RC03 | Resolve guest access, feedback access, watchlist capacity and privacy; verified baseline remains |
| DL-RC04 | Resolve canonical instrument route and mutation/security/admin action contract gaps |
| DL-RC05 | Obtain provider/upstream written rights, fees, retention and counsel determination |
| DL-RC06 | Reconcile future AI, disclaimer and notification documents with this matrix |
| DL-RC07 | Final M00 dependency audit, production brand assets, compatibility and acceptance verification |

## 12. Acceptance fixtures (not executed)

| ID | Scenario | Expected outcome |
|---|---|---|
| DL-T01 | API returns 200 without agreement | No rights inferred |
| DL-T02 | Paid API subscription only | No distribution grant inferred |
| DL-T03 | Internal test grant only | External access denied |
| DL-T04 | Invited free beta without external grant | Release blocked |
| DL-T05 | Free public grant only | Paid service denied |
| DL-T06 | Quote display granted, storage unknown | Persistence denied |
| DL-T07 | Candles storage granted, chart display unknown | Chart withheld |
| DL-T08 | Derived computation granted, output unknown | No event publication |
| DL-T09 | Evidence operands prohibited | Hold affected B0 release |
| DL-T10 | Upstream authority ambiguous | Hold and seek clarification |
| DL-T11 | Conflicting amendments | Hold pending counsel resolution |
| DL-T12 | Grant not yet effective | Deny |
| DL-T13 | Grant expires during queued job | Fence before commit |
| DL-T14 | Revocation during cached read | Invalidate and deny stale response |
| DL-T15 | Rights authority unavailable | Fail closed |
| DL-T16 | Cursor predates rights change | Invalidate under existing 409 contract |
| DL-T17 | Historical revision withheld | No restricted evidence returned |
| DL-T18 | Rights revoked on valid event | Withhold, not retract |
| DL-T19 | Frozen manifest loses input rights | Do not silently shrink denominator |
| DL-T20 | Telegram grant absent | No dispatch |
| DL-T21 | Account verification email | No licensed market payload |
| DL-T22 | AI inference grant but retention unclear | No transfer |
| DL-T23 | Development agent requests production data | Deny unauthorized transfer |
| DL-T24 | Training not granted | No training or fine-tuning |
| DL-T25 | Backup restored with old grant | Reconcile independent current authority before serving |
| DL-T26 | Termination requires deletion | Track all copies and verify deletion |
| DL-T27 | Legal hold conflicts with deletion | Escalate to counsel, isolate |
| DL-T28 | Attribution missing | Block affected publication |
| DL-T29 | Provider requests unsupported fee | Hold pending owner budget approval |
| DL-T30 | M00 accepted but M01 open | No production implementation |
| DL-T31 | Both milestones accepted without owner authorization | No production implementation |
| DL-T32 | Production authorized but external rights missing | No external release |

## 13. Review and approval

Draft for owner approval. All 26 rights questions UNKNOWN; all 32 fixtures unexecuted; seven reconciliation obligations open. Proposed register fields, states, enforcement checkpoints and correspondence wording require review. No new contract, permission, cost, retention duration, provider contact, legal clearance or implementation established. Architecture v0.2.0 was present and inspected for relevant rights controls. Previous artifacts unchanged. Next artifact 041 AI_GUARDRAILS.md only after approval.
