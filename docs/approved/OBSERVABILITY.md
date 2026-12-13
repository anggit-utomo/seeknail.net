---
project: Seeknail
document: OBSERVABILITY
artifact: '046'
version: 0.1.0
status: draft
last_updated: 2026-12-13
dependencies:
  ADR-001: 1.0.0
  SYSTEM_ARCHITECTURE: 0.3.0
  TECH_STACK: 0.2.0
  SECURITY: 0.2.0
  DEPLOYMENT: 0.3.0
  DEVELOPMENT_GUIDELINES: 0.2.0
  TESTING_STRATEGY: 0.2.0
  BACKGROUND_JOBS: 0.2.0
  API_DESIGN: 0.2.0
  NON_FUNCTIONAL_REQUIREMENTS: 0.2.0
  SUCCESS_METRICS: 0.2.0
  API_QUOTA_STRATEGY: 0.2.0
  DATA_QUALITY: 0.2.0
  DATA_INGESTION: 0.2.0
  DATA_LICENSING: 0.1.0
  COMPLIANCE_POLICY: 0.1.0
---
# Seeknail — Observability

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and authority

Artifact 046 follows owner acceptance of RR-R01–07 at documentation level. RoadRunner + separate Caddy is the preferred runtime; compatibility remains unverified. This specification elaborates NFR-030–032 and NFR-036, not a new product capability or permission to collect data. All monitoring designs, thresholds and fixtures below are proposals unless inherited explicitly. No implementation, installation, live probes, benchmark or legal review performed. M00 and M01 remain open; both plus explicit owner authorization are required before production implementation. External release is independently gated.

## 2. Principles and boundaries

Measure correctness as well as uptime. A healthy HTTP response does not prove data freshness, valid evidence or current licensing. Separate transport, application, durable job, data, publication and research outcomes. Missing telemetry is unknown, not zero or success. Monitoring cannot grant rights, change rule outcomes, shrink manifests, refund quota or release holds. No independent indicators, scoring, predictions or product AI under ADR-001. Operational alerts are restricted operator communications, not market notifications. Keep monitoring off the critical request path where feasible; mandatory durable audit, quota and authorization records are not best-effort telemetry.

## 3. Proposed minimal topology

- Caddy public ingress; private RoadRunner HTTP pool; independent Marko PHP CLI queue and scheduler roles from the reviewed application image. Separate Caddy image. PostgreSQL durable authority; optional Redis cache only.
- PSR-3 structured stdout/stderr (verified Marko stream adapter candidate), bounded local rotation; private metrics collection with a small single-node collector/store if measured resources permit. Prometheus-compatible collection and Grafana are optional candidates, not selected dependencies. Prefer native metrics where verified; no mandatory distributed tracing stack, Elasticsearch, Kubernetes or paid APM.
- Independent off-host synthetic availability check and alert delivery path, subject to processor, rights and budget review. Host-local monitoring cannot report its own total outage reliably. Probe only approved synthetic journeys without provider calls or real user records. Keep secrets outside probe payloads and URLs.
- Private operator dashboards and restricted audit access. No public metrics, RPC, profiling or management listener; no new public API. Public status uses existing approved sanitized status surface, not direct dashboard access.
- Collector failure must not authorize protected work or create unbounded buffers. Drop bounded optional telemetry with explicit loss counters; fail closed for operations requiring unavailable durable authority/audit. Preserve recovery resources. Measure collector CPU, memory, disk, network and cardinality before selection.

## 4. Metric contract

Proposed logical names, not actual exporter keys. Counters are monotonic within process generation; aggregate reset-aware deltas. Gauges carry observation age; histograms retain consistent units/buckets and aggregate counts before percentiles (never average p95s). Record UTC instants, session and reporting periods in Asia/Jakarta as appropriate. Use monotonic elapsed timers within processes; cross-process timestamps require synchronized clocks and skew checks. Label only bounded environment, service role, route template, method, status class, endpoint category, lane, rule version, outcome and enumerated reason as needed. Never label with actor, session, instrument, event, raw URL, IP, correlation ID or free text. Session-specific and instrument-specific investigations use restricted authorized durable records, not metric labels. Missing, stale, uncapped and N/A are distinct. Ratios include numerator, denominator, sample size and window; zero denominator is N/A. Release digest is bounded deployment metadata, not a per-request label.

## 5. Infrastructure and ingress signals

| ID | Signal | Measurement / unit | Action or interpretation |
|---|---|---|---|
| OBS-M01 | Host capacity | CPU utilization, load, memory available, swap, disk free/inodes, I/O latency, network errors | Protect DB and recovery; investigate sustained pressure |
| OBS-M02 | Caddy traffic | Offered requests, status classes, bytes, duration histogram, upstream failures | Distinguish proxy rejection from app response |
| OBS-M03 | TLS | Certificate expiry remaining seconds, renewal outcome/time, handshake failures | Alert before expiry; verify persistent cert/account state |
| OBS-M04 | Ingress security | Invalid host, spoofed forwarding, rejected oversized requests, rate-limit counts | Bounded reason codes; no raw headers |
| OBS-M05 | Independent availability | Scheduled synthetic checks due/success/failure/missing, duration | Include maintenance/dependency failures; monitor checker itself |
| OBS-M06 | Release health | Image/asset manifest match, role readiness, restart counts, clock skew | Hold mismatched release; readiness is not full correctness |

Caddy access logging must exclude query strings, credentials, cookies and sensitive paths; normalize routes before export or omit path. Verify actual Caddy metrics and TLS renewal signals for selected version. Direct backend bypass and management exposure are security incidents, not normal public probes. TLS local tests do not prove public ACME renewal. Health checks must not spend provider quota or cause upstream restart storms.

## 6. RoadRunner persistent HTTP pool

| ID | Signal | Measurement / unit |
|---|---|---|
| OBS-M07 | Pool occupancy | Configured, ready, active, idle and unavailable workers |
| OBS-M08 | Admission | Offered/accepted/rejected requests, pool wait histogram, allocation timeout counts |
| OBS-M09 | HTTP service | Successful route latency p50/p95/p99, error/timeout/cancel counts, response bytes |
| OBS-M10 | Worker lifecycle | Starts, exits, crashes, recycling reason, worker age and request count distributions |
| OBS-M11 | Memory | Per-worker RSS distribution, aggregate container memory, growth after warmup, OOM events |
| OBS-M12 | Cleanup | Reset failure, unsafe connection disposal, worker discard and drain outcomes |

Verify adapter/binary/protocol and available metrics before instrumentation; unsupported measurements require reviewed bounded instrumentation or remain unknown. Use restricted test-only worker generation evidence for deterministic isolation; no public identifiers or production per-worker metric labels. Process RSS includes more than PHP heap. Recycling does not prove isolation or absence of leaks. Any suspected cross-actor leak triggers containment; do not wait for statistical threshold. HTTP request completion is not CLI job acknowledgement. Track drain deadline, in-flight count and forced termination separately.

## 7. Independent CLI queue and scheduler

| ID | Signal | Measurement / unit |
|---|---|---|
| OBS-M13 | Lane backlog | Ready, delayed, running, failed counts and oldest due age by six approved lanes |
| OBS-M14 | Job outcomes | Logical due/completed-by-deadline counts, attempts, retries, dead-letter/reconciliation counts |
| OBS-M15 | Claim integrity | Lease expiry, stale generation rejection, duplicate suppression, unresolved durable intents |
| OBS-M16 | Scheduler | Last successful reconciliation, due occurrence lag, missed/overdue occurrence counts |
| OBS-M17 | CLI lifecycle | Worker restarts, RSS, execution duration, claim stop/drain/forced exit outcomes |
| OBS-M18 | Account mail | Durable intent age, accepted/rejected/ambiguous attempts, suppressed obsolete intents |

Use recovery, collection, evaluation, publication, account_mail and maintenance lanes. Measure age from due time for ready work; scheduled future work is not overdue. Retries are not new logical successes. SMTP acceptance is not inbox delivery. Observe durable claims and outbox reconciliation, not only transport queue depth. Preserve at-least-once effects, fencing and current authority. No RoadRunner Jobs. Independent CLI progress must remain visible under HTTP saturation.

## 8. PostgreSQL and optional Redis

| ID | Signal | Measurement / unit |
|---|---|---|
| OBS-M19 | Database capacity | Connection use by role, reserve, transaction age, lock waits, deadlocks, query duration histogram |
| OBS-M20 | Storage | DB/WAL growth, disk free, checkpoint and maintenance health, backup I/O |
| OBS-M21 | Database correctness | Rollback/connection reset failures, durable authority availability, migration state |
| OBS-M22 | Redis optional | Availability, memory, evictions, hit/miss, latency, invalidation failures |

Use least-privilege read-only monitoring access; no raw SQL, bind values or query text in exported telemetry. Include overlapping release generations and monitoring in connection budget. Redis disabled is N/A, not outage. Redis failure cannot authorize stale data or replace PostgreSQL authority. Alert on connection exhaustion, long transactions, storage pressure and recovery reserve erosion; exact thresholds pending measured envelope.

## 9. Provider and quota

| ID | Signal | Measurement / unit |
|---|---|---|
| OBS-M23 | Provider transport | Attempts, HTTP status, timeout, latency by approved endpoint category |
| OBS-M24 | Usable response | DAT-005 schema-valid usable responses / attempted requests, separate HTTP success |
| OBS-M25 | Quota | OPS-M05/06 verified cap, consumption, remaining and reset evidence by window |
| OBS-M26 | Conservative admission | U, R, protected reserve, ambiguous charges, rejected reservations, ledger divergence |
| OBS-M27 | Cost forecast | Projected quota and cash consumption, actual spend, approved budget headroom |

For each capped window w use U_w + R_w + k_w <= C_w - S_w for ordinary work; C is lesser comparable verified provider/internal cap, U conservative charged or potentially charged excluding undispatched R, k proposed maximum charge, S protected reserve. All applicable windows must pass atomically; authorized reserve work cannot exceed cap. Metrics are read-only observations of ledger, never admission authority. No timeout refund, stale header overwrite, assumed midnight reset or unverified request-to-charge mapping. Unknown caps block normal dispatch; only separately authorized bounded probes may proceed. Candidate warning 70%, protective review 85% per approved quota/cash window, actual and projected separately; hard checks override. Alert on missing headers, ambiguous charges, 429s and stalled core work. Optional work first to pause; no silent B0 reduction.

## 10. Data quality, evaluation and publication

| ID | Signal | Source definition |
|---|---|---|
| OBS-M28 | Coverage/freshness | DAT-001/002 expected eligible pairs; validated required bars / expected; available by verified deadline / due |
| OBS-M29 | Ingestion | DAT-003 lag observation-to-ingestion median/p95; DAT-004 rejected / evaluated observations; missing separate |
| OBS-M30 | Compatible inputs | DAT-006 21 compatible completed bars; DAT-007 enabled B1 adjacent verified provider observations; DAT-008 provenance audit |
| OBS-M31 | Evaluation coverage | EVT-M01 matched + not_matched / frozen expected combinations |
| OBS-M32 | Outcomes | EVT-M07 mutually exclusive matched, not_matched, unavailable, pending, failed at cutoff |
| OBS-M33 | Evaluation latency | EVT-M08 validated required inputs available to committed evaluation, median/p95 |
| OBS-M34 | Publication latency | Validated inputs available to authorized visible publication, separate from evaluation; report eligible due publications and held/unavailable separately |
| OBS-M35 | Integrity | EVT-M02/03 independent sampled precision/recall; EVT-M04 evidence completeness |
| OBS-M36 | Corrections | EVT-M05 mature cohort correction/retraction rate; EVT-M06 defect-to-visible correction latency; suspended/withheld counts separately |

Freeze manifest before evaluation; missing expected inputs, pending and failed remain denominator. Disabled B1 and deferred rules excluded, B0/B1 separate; zero denominator N/A. Do not retrospectively shrink expected scope. Valid nonmatch differs from unavailable. Freshness deadline follows verified calendar, finality and provider delay; unknown observation time cannot be treated as current. B0 EVT-001–003 exact basic processing only; no local indicator fallback. Corrected session and next 20 eligible sessions as applicable, adjacent enabled B1 crossings; monitor correction backlog and generation fencing. Invalidated output suspended, rights withheld independently; retraction only on valid lifecycle evidence. Monitor required publication obligations, not nonmatches as missing events. Report missing/overdue alongside latency percentiles to avoid survivor bias. No market payloads in metrics or alerts.

## 11. Security, licensing and product measurement

| ID | Signal | Definition |
|---|---|---|
| OBS-M37 | Security | Auth/CSRF/MFA denial counts, session revocation failures, suspected isolation or secret exposure |
| OBS-M38 | Rights | Current grant availability, expiry/unknown/denied/revoked holds, blocked disclosure, suspected unauthorized processing |
| OBS-M39 | Trust | TRU-001–007 as defined in SUCCESS_METRICS; confirmed violations distinct from suspected incidents |
| OBS-M40 | Product | NS-001, ACQ/ACT/ENG/RET, VAL and UX metrics from approved minimal telemetry |
| OBS-M41 | Cost | CST-001–004 actual IDR spend, distinct monthly meaningful researchers, budget utilization, provider-counted requests |

NS-001 counts distinct eligible registered users with valid event detail or validated chart successfully rendered in Monday–Sunday WIB week. ACT-001 first valid event detail within 168h in mature cohort; D7/D30 exact local calendar day mature cohorts. Deduplicate, exclude bots/internal traffic, do not count HTTP 200 alone. Guest policy unresolved; separate guest reporting if approved. Use approved purpose-scoped pseudonymous identifiers only in restricted product records, never metrics labels; pseudonymization is not anonymization. No holdings, trading outcomes, raw feedback or user financial profiling. Do not optimize engagement at expense of correctness. Product AI off; no telemetry transfer to model services.

## 12. Structured logging, audit and correlation

Proposed allowlist: timestamp UTC, severity, environment, service role, bounded event code, route template or job category, outcome/reason, duration_ms, opaque request/correlation ID, release reference. Optional opaque attempt/work/revision identifiers only in restricted authorized diagnostic records where necessary; never general labels. Generate correlation ID at trusted boundary; validate or replace untrusted incoming IDs. Link ingress -> request -> durable intent -> provider attempt -> canonical revision -> manifest/evaluation -> publication through authorized restricted records; do not copy raw payloads. Correlation is not authorization. Use structured encoding, bounded field lengths, newline/control-character handling and redaction before emission; reject unknown fields. No passwords, keys, bearer tokens, cookies, CSRF, email, raw IP, full URLs, raw SQL, raw provider data, private watchlists, feedback text, stack dumps or decrypted PII in routine logs. Error response safe localized message and correlation ID. Restrict diagnostics, core dumps and process inspection; do not promise memory erasure.

Separate durable privileged audit from operational logs: actor/action/target/time/result/correlation and approved reason, access restricted, integrity protected, sensitive reveal audited. Mandatory audit failure blocks affected privileged action. Product telemetry separate purpose and access. Proposed retention classes: short-lived operational logs, aggregated metrics, restricted incident evidence, durable audit, approved product telemetry; exact periods, deletion, backup treatment, processors and region pending rights/privacy/legal review. No external export before approval. Rotation and storage caps must be approved; monitor drops and disk pressure. No retention extension merely for debugging.

## 13. Alerting and escalation

Proposed severity policy; no assigned on-call staff or response-time SLA yet. P0 immediate containment for suspected cross-user disclosure, exposed secrets/management, unauthorized rights/advice/processing, invalid published evidence or unsafe restoration. P1 urgent operator review for core outage, quota admission failure, stalled due ingestion/evaluation, TLS expiry risk, DB exhaustion or backup failure. P2 planned review for trends, optional dependency failures, cost growth and telemetry gaps without immediate critical impact. Escalate on impact, not just duration. Do not suppress security/rights alerts during maintenance. Deduplicate by bounded incident class/scope, group related failures, record first/last seen, acknowledge and escalate unacknowledged alerts through separately approved channel. Alert delivery failure itself visible via independent path. No sensitive evidence in email/chat notifications.

| ID | Trigger | Proposed action |
|---|---|---|
| OBS-A01 | Suspected isolation leak, secret or private management exposure | P0 contain affected access, preserve permitted evidence, rotate/revoke as appropriate |
| OBS-A02 | Rights violation, prohibited advice/processing, invalid evidence | P0 hold affected publication/dispatch, review scope and current authority |
| OBS-A03 | Core synthetic failure or missing probe | P1 investigate; missing unknown, independent check |
| OBS-A04 | TLS renewal failure or expiry risk | P1 investigate certificate state; candidate 30/14/7 day escalation, approve before use |
| OBS-A05 | Pool saturation, reset failure, crash or OOM | P1 protect recovery; P0 if isolation suspected; discard unsafe worker |
| OBS-A06 | DB/storage/connection pressure | P1 protect authority and recovery, stop optional work |
| OBS-A07 | Overdue scheduler/queue or stale claim | P1 reconcile durable intents, fence stale generation |
| OBS-A08 | Quota 70%/85%, unknown cap or ledger divergence | Warning/protective review; block unsafe dispatch immediately |
| OBS-A09 | Missing expected data, freshness or evaluation/publication deadline breach | P1 investigate coverage and hold invalid output; calendar-aware |
| OBS-A10 | Backup failure, stale checkpoint or failed restore | P1 investigate; P0 if unsafe reopening attempted |
| OBS-A11 | Spend forecast or monitoring budget pressure | P2 or P1 if hard budget threatened; no uncontrolled spend |
| OBS-A12 | Collector missing, stale series, alert delivery failure | P1 for critical visibility loss; unknown state, independent escalation |

Candidate thresholds beyond inherited NFR/quota targets require approved sampling windows, minimum counts, hysteresis, severity and responsible owner. No invented production limits. Incident record: ID, severity, detection/containment/restoration timestamps, affected scope, manifest/source/release revisions, current rights, evidence references, actions/approvals, communication, prevention and reviewer. Containment before diagnosis where necessary. No automatic hold release; validate current authority, corrections, quota and deletion state, obtain authorized restoration. Legal notification obligations and deadlines require qualified review; no assumed deadline.

## 14. Dashboards and reporting

| Dashboard | Primary panels | Audience |
|---|---|---|
| Service overview | Independent availability, ingress errors/latency, TLS, release state | Restricted operations |
| Runtime | HTTP pool wait/occupancy/RSS/recycles, CLI lane age/progress, DB connections, host reserve | Engineering/operations |
| Provider and cost | Usable vs HTTP success, quota windows/ambiguity, spend and forecast | Scoped operations/owner |
| Data integrity | Frozen manifest coverage/outcomes, freshness, evaluation/publication lag, corrections | Scoped data operations |
| Trust and recovery | Incident counts, rights holds, backup age, restore validation, audit access | Scoped security/rights operators |
| Product research | WMR, mature activation/retention, usefulness and comprehension, costs | Approved aggregate access |

Display timestamp, period, environment, denominator, missing/stale status, candidate target and sample count. No private records in general dashboards; drill-down via existing authorized operational surfaces only. No new admin endpoints or permissions implied. Proposed daily operational review, weekly product/quality review and monthly cost/capacity review; urgent incidents event-driven. Public status neutral Indonesian copy, authorized last valid data with timestamps only; no internal topology, incident secrets or unsupported real-time claims.

## 15. Capacity, SLI and recovery evidence

NFR-011 stored reads p95 <=500 ms; NFR-012 mobile LCP p75 <=2.5 s; supplemental proposed INP <=200 ms and CLS <=0.1; NFR-016 monthly core availability >=99.5% including user-visible maintenance/dependency failures; NFR-018 evaluation and publication p95 <=15 min separately from validated input readiness; NFR-022 RPO <=24 h and safe RTO <=8 h. All candidate targets, not SLA or achieved measurements. OPS-M01 scheduled synthetic success / checks due; missing flagged, not successes. Report actual user failures and unknown intervals separately; no inference of continuous availability from sparse probes. NFR-015 separate 1.5x approved peak headroom and 60-minute soak at approved peak; representative simultaneous HTTP/CLI/recovery activity, synthetic data, no provider stress. Report offered/completed throughput, errors, p50/p95/p99, memory growth, queue age, connections and monitoring overhead. Approved workload, thresholds and sampling remain open.

| ID | Recovery signal | Evidence |
|---|---|---|
| OBS-M42 | Backup health | Last verified consistent checkpoint, age, upload/checksum/encryption status, off-host reachability |
| OBS-M43 | Restore health | Drill start/end, lost committed state, time to validated safe service, failure reasons |
| OBS-M44 | Independent authority | Current rights/deletions/quota/config/holds reconciliation status, stale generation fencing |
| OBS-M45 | Monitoring health | Last scrape/check, dropped records, clock skew, storage pressure, alert delivery |

Daily backup candidate alone does not prove RPO. Measure recoverable checkpoint and actual lost state; RTO ends only at safe validated service, not process startup. Restore old snapshot cannot resurrect rights or deleted accounts. Independent authority mechanism remains unresolved; fail closed when unavailable. Monitor backup/restore without exposing contents. Off-host evidence and monitoring processors require approved rights and retention.

## 16. Cost-conscious adoption and verification gates

Initial candidate: bounded native logs and health signals, private lightweight metrics, independent external check; add dashboards/collector only after resource and privacy review. No vendor, price, retention duration or approved budget selected. Compare local storage/CPU/operations labor versus external monitoring fees, egress, region and processor obligations. Monthly IDR cost includes hosting, storage, backups, domain, SMTP, provider/licensing, monitoring, support, taxes and contingency; avoid double counting. Measure bytes/day, series cardinality, retention storage, CPU/RSS and alert delivery cost; cap optional telemetry first, not mandatory audit. 2 vCPU/4 GiB/80 GiB VPS remains illustrative; compare 4 vCPU/8 GiB if measured need. No new mandatory service.

| Gate | Required evidence | Status |
|---|---|---|
| OBS-C01 | Exact runtime/exporter/adapter compatibility, private listeners and version provenance | OPEN |
| OBS-C02 | Metric definitions, missingness, reset handling and traceability | OPEN |
| OBS-C03 | Redaction, audit separation, access, retention and processor review | OPEN |
| OBS-C04 | Alerts, independent outage detection and authorized incident workflow | OPEN |
| OBS-C05 | Representative resource overhead, capacity and cost envelope | OPEN |
| OBS-C06 | Backup/restore visibility and independent current authority | OPEN |

## 17. Acceptance fixtures

All fixtures NOT_RUN. Synthetic inputs only, isolated authorized environment. Evidence: fixture/requirement ID, source revision, exact package/binary/image digests, environment, command, seed, expected/actual, exit status, timestamp, redacted evidence and reviewer disposition. Cross-reference TEST-T65–94 for runtime evidence; no duplicate claim of execution.

| ID | Scenario | Expected result |
|---|---|---|
| OBS-T01 | Missing scrape | Unknown, not zero |
| OBS-T02 | Counter reset | No negative or double-counted rate |
| OBS-T03 | Zero denominator | N/A |
| OBS-T04 | Mixed histogram samples | Aggregate buckets, not percentiles |
| OBS-T05 | Caddy rejection | Separate transport from application error |
| OBS-T06 | TLS renewal failure | Alert without secret disclosure |
| OBS-T07 | Host outage | Independent checker detects failure |
| OBS-T08 | Public metrics or RPC | Deny and contain |
| OBS-T09 | Pool saturation | Wait/rejection visible; recovery protected |
| OBS-T10 | Worker reset failure | Discard and alert |
| OBS-T11 | Worker recycling | Record reason; no isolation claim |
| OBS-T12 | Memory growth | RSS trend visible despite recycling |
| OBS-T13 | Concurrent CLI and HTTP | Separate role metrics |
| OBS-T14 | Retry job | One logical completion |
| OBS-T15 | Expired claim | Fence and reconcile |
| OBS-T16 | Scheduler overdue | Due lag visible |
| OBS-T17 | SMTP ambiguity | Not inbox delivery |
| OBS-T18 | DB connection pressure | Protect reserve |
| OBS-T19 | Redis disabled | N/A |
| OBS-T20 | Redis stale cache | No authority bypass |
| OBS-T21 | HTTP 200 malformed provider body | Not usable response |
| OBS-T22 | Unknown quota cap | Block normal dispatch |
| OBS-T23 | Timeout after dispatch | Retain ambiguous charge |
| OBS-T24 | Out-of-order quota header | No optimistic refill |
| OBS-T25 | Quota warning/protective threshold | Alert; hard admission unchanged |
| OBS-T26 | Missing expected candle | Retain denominator |
| OBS-T27 | Disabled B1 rule | Exclude prospectively |
| OBS-T28 | Pending or failed evaluation | Not nonmatch |
| OBS-T29 | Evaluation versus publication lag | Separate clocks from input readiness |
| OBS-T30 | Correction invalidates output | Suspend and trace affected window |
| OBS-T31 | Rights revoked | Withhold; no stale cache disclosure |
| OBS-T32 | Suspected cross-user leak | Immediate containment |
| OBS-T33 | Secret in log input | Redact or reject before emission |
| OBS-T34 | High-cardinality label | Reject unbounded label |
| OBS-T35 | Forged correlation ID | Validate or replace |
| OBS-T36 | Audit unavailable | Block affected privileged action |
| OBS-T37 | Duplicate product render | Deduplicate qualifying action |
| OBS-T38 | Failed render | Not meaningful research |
| OBS-T39 | Alert channel failure | Independent escalation |
| OBS-T40 | Backup upload failure | No successful checkpoint claim |
| OBS-T41 | Restore stale authority | Remain closed |
| OBS-T42 | Headroom and soak | Separate NFR-015 scenarios |
| OBS-T43 | Collector overload | Bound optional telemetry; protect core |
| OBS-T44 | Unapproved external export | Block transfer |
| OBS-T45 | Unknown spend budget | No utilization claim |
| OBS-T46 | Incident closure without review | Hold until authorized restoration |

## 18. Reconciliation and approval

RR-R01–07 accepted in conversation at documentation level; FRK-R01–07 superseded historically. RR-C01–08, CV01–14 and SCV01–15 remain unverified (CV01 partial metadata only). Preserve ADR-001 and A01–A04, CP-RC01–07: account verification/welcome/privacy/homepage and PRD/FR/feature/journey/metrics; admin permissions/action mapping/audit and 409/412/428; canonical instrument route and navbar-only search; guest/feedback/capacity/privacy/retention; approved brand concept with production assets/trademark/font/accessibility open; legal/licensing/AI/disclaimer and M01; runtime/security/recovery and final M00 audit. Preserve all IA/DS/PS/WF reconciliation obligations. NFR v0.2.0 controlling; residual DATABASE_DESIGN combined headroom/soak wording and historical dependency references remain final audit items. No previous file modified. Future decision log records runtime selection without changing ADR-001.

Owner review requested for minimal topology, 45 logical signals, 12 alert classes, six dashboards, six verification gates and 46 acceptance fixtures. Exact exporters, package versions, alert channels, retention, resource budgets, thresholds and responsibilities unresolved. No application code or executable configuration. Next artifact 047 AGENTS.md only after approval; inherit runtime, privacy, evidence and authorization restrictions. M00 in progress, M01 open, production implementation blocked and external release independently gated.
