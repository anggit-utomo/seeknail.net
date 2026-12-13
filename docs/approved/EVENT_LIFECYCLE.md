---
project: Seeknail
document: EVENT_LIFECYCLE
version: 0.1.0
artifact: 026
status: draft
last_updated: 2026-12-13
depends_on:
  - ADR-001.md@1.0.0
  - ADR-001_RECONCILIATION_AUDIT.md@0.1.0
  - PRODUCT_SCOPE.md@0.2.0
  - PRODUCT_ROADMAP.md@0.2.0
  - FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - NON_FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - USER_JOURNEYS.md@0.2.0
  - DATA_DICTIONARY.md@0.2.0
  - DATA_INGESTION.md@0.2.0
  - DATA_QUALITY.md@0.2.0
  - API_QUOTA_STRATEGY.md@0.2.0
  - EVENT_ENGINE_SPEC.md@0.2.0
  - EVENT_CATALOG.md@0.2.0
  - INDICATOR_SPEC.md@0.2.0
  - EVENT_SCORING.md@0.2.0
  - SUCCESS_METRICS.md@0.2.0
---
# Event Lifecycle

**Seeknail — Find patterns, not predictions.** | seeknail.net

## 1. Purpose and authority

Artifact 026 resumes the original documentation program after owner acceptance of all 25 reconciled artifacts and audit clarifications A01–A04. Wave D2 and the ADR-001 revision program are closed; M00 documentation remains in progress and M01 provider/legal feasibility remains open. This draft specifies logical behavior, not application code, physical schemas, endpoints or release authorization. Approval of this artifact does not close either gate.

Define how an eligible evaluation becomes an event, how immutable revisions are maintained, how affected publication is contained, and how corrections, retractions and reinstatements propagate. FR-023–025, BR-04/09/14/15, DD-11–15/19–22, ENG sections 7–10 and SCR sections 7/11 govern. Proposed lifecycle decisions below require owner approval.

## 2. Scope and invariants

B0 EVT-001–003 use 21 compatible completed eligible daily candles, strict comparisons, positive historical volume baseline for EVT-001, exact NUM-BASIC-v1 operands and all tied extrema occurrence sessions in chronological order (audit A01/A02). No missing expected session is skipped or filled. B1 EVT-004–009 remain disabled until verified provider contracts, rights, quota, cost and explicit activation; use comparable adjacent eligible provider observations. MACD 12/26/9 remains candidate contract, not verified default. EVT-010–013 deferred. No local financial indicator calculation, scoring, rarity, prediction, advice or beta AI. No lifecycle operation may silently reduce B0 scope or substitute a different measurement source.

## 3. Independent state axes

| Axis | Values / interpretation |
|---|---|
| Evaluation (DD-12) | matched, not_matched, unavailable |
| Operational work (DD-22) | pending (including running), failed, completed; completion references outcome |
| Event revision (DD-13) | confirmed, corrected, retracted |
| Publication control | proposed logical dispositions eligible, suspended, withheld; actual visibility requires all current gates |
| Freshness / coverage | DD-16 and DD-07 independently assessed |

No event exists merely because work is pending or a condition is unavailable. No provisional event in B0. Suspension is not a DD-13 status, and retraction is not a synonym for unavailable. Withheld means not authorized or not selected for active publication; suspended means an integrity/reconciliation hold. These proposed dispositions refine DD-22 controls, not a new physical enum commitment. Multiple holds may coexist; clearing one cannot clear another. Actual publication is a separate durable effect, not inferred from eligibility.

## 4. Identity and active revision uniqueness

Preserve logical event key instrument_id + timeframe + session_id + event_type + rule_version. event_id stable within that key; event_revision_id immutable and unique. Original detected_at remains fixed for that identity; observed_at refers to verified market time, never receipt or processing time. Every correction/retraction references superseded revision, reason and revised_at. Reinstatement uses corrected status, same event_id and new revision referencing the retraction. No new lifecycle enum.

Proposed active selection slot: instrument_id + timeframe + session_id + event_type, excluding rule version only for selection, not identity. At most one active publishable revision per slot, and one authoritative head per event identity. Pin rule version and series by approved effective-session manifest. Prospective version changes do not replace historical rules. Competing variants remain prohibited; historical research under another version cannot enter ordinary Radar. Explicit owner-approved historical migration must define affected scope, preserve original manifest accounting, fence old publication and atomically switch selection within affected slot; no silent migration or duplicate active variants. Series correction within same approved methodology retains identity; incompatible series change requires approved reconciliation, never splice. A rule retirement does not itself retract a historical factual event; rights and integrity still govern historical visibility.

## 5. Transition matrix (proposed normative policy)

| Prior authoritative event head | Current accepted result | Required durable effect |
|---|---|---|
| None | matched + valid evidence | Create confirmed revision; eligible only after gates |
| None | not_matched | Record evaluation; no event |
| None | unavailable / pending / failed | No event; disclose incomplete coverage |
| confirmed/corrected | matched, equivalent evidence | No new revision; release integrity hold only after current-generation validation |
| confirmed/corrected | matched, changed evidence or lineage | Append corrected revision; preserve identity and original detection time |
| confirmed/corrected | not_matched | Append retracted revision with valid negative evaluation and reason |
| confirmed/corrected | unavailable / pending / failed during invalidation | Keep head; suspend publication; no fabricated negative |
| retracted | matched + valid evidence | Append corrected revision (reinstatement); preserve identity and history |
| retracted | not_matched | Remain retracted; record current evaluation, no redundant event revision |
| retracted | unavailable / pending / failed | Remain retracted; disclose uncertainty, no resurrection |
| Any | stale generation / unauthorized operation | Reject effect; retain current authoritative state |

Equivalent replay means same approved methodology, exact inputs, lineage and material evidence, not merely same displayed value. A changed input revision requires updated lineage even when rounded measurements are unchanged. Invalid evidence cannot support matched publication. A rights hold blocks publication independently of result; if processing or retention is prohibited, stop those operations too. No operator may manually force a matched outcome. Reinstatement is not a new market observation and does not count as a new first detection.

## 6. Creation and publication protocol

1. Freeze DD-21 expected manifest before evaluation; pin approved rule, source, series, calendar, precision, methodology and template versions.
2. Resolve current authorized input revisions; claim DD-22 work with bounded ownership and generation fencing.
3. Evaluate exact predicates and validate DD-14 evidence independently. Missing required input yields unavailable; unexpected worker failure remains operational failure.
4. Commit accepted evaluation, evidence, event revision/head and recoverable publication intent atomically or with equivalent recoverable consistency. No acknowledgement before durable commit.
5. Publication consumer rechecks current head, selection slot, input/activation/publication generation, evidence, rights, holds and authorized audience. Publish only confirmed/corrected eligible head; no direct worker bypass.
6. Reconcile missing handoffs, duplicate delivery and failed cache updates. An old publication intent cannot reactivate superseded content. Reads must enforce current authoritative visibility even while invalidation propagates.

Publication time is actual successful publication, not observed_at, detected_at or evaluated_at. Store instants UTC, present IDX session context in WIB. If verified observation instant required by DD-13 is unavailable, block event creation/publication until resolved; never invent midnight or substitute receipt time. No new provider request from evaluator; repairs go through ingestion and quota admission.

## 7. Corrections and dependency impact

On credible invalidation, contain suspect affected output immediately; verify DD-19 correction and identify exact dependent evaluations including prior nonmatches. B0 correction may affect own session and next 20 eligible sessions according to changed fields; B1 corrected provider observation affects own and next eligible crossing plus dependencies of all additionally revised provider values. Calendar/identity/adjustment changes may require wider reconciliation or compatible series rebuild. No recursive indicator replay. Unknown impact requires conservative containment until bounded. Do not suspend unrelated valid scope if isolation is demonstrated.

Advance authoritative generation and record hold before stale work can commit or publish. Recompute using current approved versions for target session, not latest rule by default. Repair missing data under quota controls. If unavailable, retain suspension and reason; do not retract until a valid nonmatch exists. If equivalent, release only the resolved hold after validation; if changed matched, append corrected; if valid negative, retract; if formerly retracted and now matched, reinstate. Preserve authorized history and correction audit. Rights revocation is not a market correction: immediately withhold affected data, stop prohibited processing and apply authorized deletion/retention policy.

## 8. Concurrency, recovery and fencing

Proposed logical fencing token covers target scope, current input revision set, manifest/activation generation, publication generation and worker ownership. Token implementation deferred. Every authoritative write and publication effect checks current token; invalidation and head/visibility updates must be serialized or equivalently protected. A lease expiry alone is insufficient. Duplicate jobs and repeated provider revisions must not inflate counts. Out-of-order corrections resolve through verified canonical revision authority, not arrival time alone. If revision ordering is unknown, hold affected publication pending reconciliation.

Crash before commit: retry bounded work. Crash after commit before acknowledgement: recover durable result and intent without duplicate revision. Crash after publication: reconcile idempotently against current head. On restore, reconcile current rights, deletions, manifests, input revisions, holds and generations before serving; do not trust restored cache or queued intent. If authority unavailable, fail closed for affected output. No global market-wide atomic publication requirement; each independently consistent scope can publish with explicit coverage.

## 9. Visibility and user experience

| State | Radar / Watchlist event feed | Direct detail / authorized history |
|---|---|---|
| Active confirmed | Visible | Current evidence, free |
| Active corrected or reinstated | Visible with correction notice | Current evidence and permitted revision history |
| Suspended | Excluded from active results | Neutral hold notice; no suspect active magnitude |
| Retracted | Excluded | Retraction notice and permitted historical context, clearly not active |
| Withheld for rights/access | Excluded | Generic authorized response; no restricted facts or existence leak |
| No event | No event item | Coverage context, not fabricated event |

Explorer, Radar, Watchlists, counts, exports if later authorized and direct detail must agree on active revision. Historical evidence may be shown only where rights permit and not misleading; no unconditional promise of permanent retention. Essential valid evidence remains free. A prior link resolves to current authorized status rather than silently showing stale evidence. Historical revision links are explicitly historical and subject to current access/rights. Do not show invalidated magnitudes as active. No buy/sell or investment ranking.

Proposed Indonesian templates: confirmed: “Kondisi teknikal terdeteksi pada sesi [tanggal].” Corrected: “Data pendukung telah diperbarui. Kondisi tetap terpenuhi.” Suspended: “Kejadian sementara tidak ditampilkan karena data pendukung sedang diperiksa.” Retracted: “Setelah pemeriksaan ulang, kondisi tidak lagi terpenuhi untuk sesi tersebut.” Reinstated: “Setelah pemeriksaan ulang, kondisi kembali dinyatakan terpenuhi untuk sesi tersebut.” These describe historical evaluation, not a new price movement. Rights-related responses must avoid disclosing restricted details. Templates require usability review.

## 10. Ordering, pagination and coverage

Audit A03 controls: observation session descending, canonical qualified symbol ordinal ascending, event type code ascending, stable event ID ascending. Corrections and reinstatements retain observation session; no paid boost or magnitude sorting. Snapshot pagination pins authorized filter/revision set but cannot override current holds or rights; invalidate and restart with disclosure when inconsistent. Counts must reflect active authorized revisions and disclose scope.

Frozen expected manifest remains denominator. Disabled/deferred excluded prospectively; expected missing/unavailable/pending/failed retained. At cutoff each expected entry counted once as matched, not_matched, unavailable, pending or failed for current accepted generation. On invalidation unresolved work is pending/failed or unavailable as applicable, not a stale successful result. Historical reporting snapshots retain as-of context; corrected reports versioned, never silently rewrite denominator. Evaluation coverage is distinct from publication availability: valid matched evaluation may be withheld; disclose publication limitations independently. No matches only when selected scope completely evaluated and publication limitations do not make claim misleading. No new event count from duplicate revision or reinstatement; track revision activity separately.

## 11. Operator controls and audit

Restricted authorized operators may investigate, contain, request bounded replay and reconcile; activation, methodology changes and material scope changes require owner approval. No direct manual evidence edits or forced match/reinstatement. Record actor/service, action, reason, scope, prior/new generation, input and event revision references, timestamps, outcome and correlation ID, subject to rights/privacy. Audit hold creation/release, retraction, reinstatement, migration and restore. Use sanitized diagnostic codes; do not log credentials, private watchlists or unauthorized raw payloads. Proposed reasons: INPUT_REVISION_SUPERSEDED, EVIDENCE_INCONSISTENT, PUBLICATION_SUSPENDED (reuse existing vocabulary), plus proposed CONDITION_NO_LONGER_MET and CONDITION_REINSTATED for event revision reasons. Final reason registry and permission matrix deferred. Critical rights/integrity incidents follow FR-027 and DATA_QUALITY; contain first, investigate and reconcile before reopening.

## 12. Metrics and future consumers

Use EVT-M01 coverage, M02/M03 correctness precision/recall, M04 evidence completeness, M05 correction rate, M06 correction latency, M07 outcome counts and M08 validated-input-ready to committed evaluation latency per SUCCESS_METRICS. Track publication lag separately, hold age, rejected stale effects, duplicate suppression and correction backlog as proposed operational diagnostics. No new numerical SLA. Candidate p95 15-minute processing/publication target remains conditional on validated inputs and approved capacity. Missing telemetry unknown, zero denominator N/A. Future notifications consume authorized published revisions only; delivery deduplication, correction/retraction notices and user consent require separate specification and approval. No beta AI, billing or notification dependency. No automatic historical rarity studies.

## 13. Synthetic walkthrough

For one eligible session, assume verified prior mean 1,000,000 synthetic volume units. Initial current volume 3,400,000: matched, event E1 revision R1 confirmed. A credible correction suspends R1 before repair. Corrected volume 2,600,000: matched, R2 corrected and eligible after gates. Later verified correction to 2,000,000: strict equality not matched, R3 retracted. A subsequent verified correction to 2,100,000: matched, R4 corrected (reinstated), same E1 and original detection time. A stale R2 publication message cannot restore R2. If instead required history disappears, suspend rather than retract. All values fictional; no provider semantics or actual market observation inferred.

## 14. Acceptance fixtures

All proposed, not executed. Record fixture version, manifest, exact input revisions, expected/actual outcome, reviewer and evidence. Synthetic fixtures only until authorized provider testing.

| ID | Scenario | Expected result |
|---|---|---|
| LIFE-T01 | First valid match | One confirmed event |
| LIFE-T02 | First valid nonmatch | Evaluation only |
| LIFE-T03 | Missing required input | Unavailable, no event |
| LIFE-T04 | Worker failure | Failed work, no negative |
| LIFE-T05 | Duplicate delivery | No duplicate revision or count |
| LIFE-T06 | Matched without evidence | Block publication |
| LIFE-T07 | Unknown observation instant | No invented timestamp; block |
| LIFE-T08 | Corrected matched evidence | Corrected revision, same identity |
| LIFE-T09 | Corrected exact equality | Valid negative, retract |
| LIFE-T10 | Correction leaves unavailable | Suspend, no retraction |
| LIFE-T11 | Equivalent replay after hold | No new revision; validate before release |
| LIFE-T12 | Retracted becomes matched | Corrected reinstatement, same identity |
| LIFE-T13 | Retracted remains negative | No redundant event revision |
| LIFE-T14 | Retracted becomes unavailable | No resurrection |
| LIFE-T15 | Changed lineage, same rounded value | New corrected evidence |
| LIFE-T16 | Correction of prior nonmatch | Evaluate and create if matched |
| LIFE-T17 | Rolling dependency correction | Own and next 20 eligible sessions as applicable |
| LIFE-T18 | Provider crossing correction | Own/next plus additional revised dependencies |
| LIFE-T19 | Incompatible adjustment | Hold and reconcile; no splice |
| LIFE-T20 | Old worker after invalidation | Reject commit |
| LIFE-T21 | Old publication intent | Reject visibility effect |
| LIFE-T22 | Crash before commit | Bounded replay |
| LIFE-T23 | Crash after commit | Recover without duplicate |
| LIFE-T24 | Restore stale cache | Reconcile before serving |
| LIFE-T25 | Rights revoked | Withhold; enforce retention policy |
| LIFE-T26 | Multiple holds, one resolved | Other holds remain |
| LIFE-T27 | Competing rule versions | At most one selected active revision |
| LIFE-T28 | Prospective rule retirement | Preserve authorized historical facts |
| LIFE-T29 | Historical migration | Explicit approval, fenced switch, preserved denominator |
| LIFE-T30 | Historical event detected today | Original session ordering |
| LIFE-T31 | Correction during pagination | Invalidate/restart snapshot |
| LIFE-T32 | Suspended direct link | Hold notice, no suspect magnitude |
| LIFE-T33 | Retracted event in Watchlist | Excluded from active count/feed |
| LIFE-T34 | Expected pending/failed/unavailable | Retained in frozen denominator |
| LIFE-T35 | Disabled B1 | No expected entries; B0 independent |
| LIFE-T36 | Valid match withheld | Evaluation and publication coverage distinct |
| LIFE-T37 | Tied extrema | All tied sessions chronological |
| LIFE-T38 | Rounded ratio equals threshold | Exact operands control |
| LIFE-T39 | Unauthorized operator override | Reject and audit |
| LIFE-T40 | Hidden score/indicator/AI fallback | Reject |
| LIFE-T41 | M00 or M01 open | No production implementation authorization |
| LIFE-T42 | Unknown revision order | Contain until authority resolved |

## 15. Approval and unresolved dependencies

Proposed decisions: three logical publication dispositions with independent holds; full transition matrix; reinstatement as corrected revision; active selection slot without changing event identity; prospective rule version policy and separately approved migration; current-generation read/write fencing; historical visibility and Indonesian templates; 42 acceptance fixtures. Physical schemas, transaction mechanism, reason registry, retention durations, correction deadlines, public routes, operator permissions and future notification policy remain deferred. No existing approved artifact modified. No live API requests, acceptance execution, legal review or application development performed. Provider history, finality, timestamps, revisions, rights, quota, cost and Indonesian regulatory classification remain unresolved. M00 and M01 plus explicit owner implementation approval remain required; external release separately gated. Next artifact to be selected from the approved documentation roadmap after owner review; no automatic implementation.
