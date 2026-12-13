---
project: Seeknail
document: DECISION_LOG
version: 0.2.0
status: draft
last_updated: '2026-12-13'
dependencies:
  J0_OWNER_POLICY_DECISIONS: 0.1.0
  PRD: 0.3.0
  FUNCTIONAL_REQUIREMENTS: 0.3.0
  FEATURE_MATRIX: 0.3.0
  USER_JOURNEYS: 0.3.0
  SUCCESS_METRICS: 0.3.0
  API_DESIGN: 0.3.0
  SECURITY: 0.3.0
  INFORMATION_ARCHITECTURE: 0.3.0
  DESIGN_SYSTEM: 0.3.0
  PAGE_SPECIFICATIONS: 0.3.0
  WIREFRAMES: 0.3.0
  DATABASE_DESIGN: 0.2.0
  EVENT_ENGINE_SPEC: 0.3.0
  EVENT_CATALOG: 0.3.0
  BACKGROUND_JOBS: 0.3.0
  TESTING_STRATEGY: 0.3.0
  PUBLIC_BETA_STRATEGY: 0.3.0
  NON_FUNCTIONAL_REQUIREMENTS: 0.2.0
  M00_FINAL_DOCUMENTATION_AUDIT: 0.1.0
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
---
# Seeknail — Architectural Decision Log

Find patterns, not predictions. | seeknail.net

## 1. Authority and scope

Stage H is owner-approved at documentation level in conversation. RR-R01–07 are accepted at documentation level only. This index records existing decisions and proposes identifiers for subsequent ADR records; it neither approves new architecture nor changes any source. ADR-001 remains accepted at 1.0.0. Other ADR identifiers below are proposed, not existing or accepted standalone ADRs. Approval of this log does not automatically approve their future text. Historical draft metadata is preserved; conversation approval is distinct from file metadata. No implementation or release authorization.

## 2. Decision register

| ID | Decision | Record status | Source trace | Alternative / restriction | Outstanding evidence |
|---|---|---|---|---|---|
| ADR-001 | API-first financial processing | Accepted existing ADR | ADR-001.md §§3–8; PRODUCT_SCOPE_v0.2.0.md §§4–6 | Strict provider-only and local financial indicators not selected | PV01–14; DL01–26; M01 |
| ADR-002 | Marko modular monolith | Proposed record of approved direction | SYSTEM_ARCHITECTURE_v0.3.0.md §§3–5,15–16; TECH_STACK_v0.2.0.md §2 | Go/Gin and Next.js outside current baseline; no microservices | CV01–14; exact graph and layout |
| ADR-003 | RoadRunner + separate Caddy | Proposed record of approved direction | DEPLOYMENT_v0.3.0.md §§2–5,12; SYSTEM_ARCHITECTURE_v0.3.0.md §6 | FPM provisional and FrankenPHP preferred historical directions superseded; contingency only | RR-C01–08; SCV01–15 |
| ADR-004 | PostgreSQL authority and independent CLI execution | Proposed record of approved direction | DATABASE_DESIGN.md §§8–12,15; BACKGROUND_JOBS_v0.2.0.md §§2,7–14 | Redis not authoritative; RoadRunner Jobs not selected | Transaction/outbox, fencing, scheduler and recovery evidence |
| ADR-005 | Exact arithmetic and event lifecycle | Proposed record of approved direction | AGENTS.md §§8–9; EVENT_LIFECYCLE.md §§3–8; PRODUCT_SCOPE_v0.2.0.md §5 | Rounded predicates, local indicator fallback and composite scores prohibited | NUM-BASIC evidence; A01–04; provider finality |
| ADR-006 | Same-origin web and REST delivery | Proposed record of approved direction | API_DESIGN_v0.2.0.md §§2–5,13–20; TECH_STACK_v0.2.0.md §2 | No separate public token API or independent policy implementations | Route/action reconciliation; adapter parity |
| ADR-007 | Security, privacy and rights enforcement | Proposed record of approved direction | AGENTS.md §§5–6,10; DATA_LICENSING.md; COMPLIANCE_POLICY.md §§5–12 | No implicit rights from API access; no stale process authority | LR01–06; DL01–26; SCV01–15 |
| ADR-008 | Website-first design and accessible research | Proposed record of approved direction | BRAND_GUIDELINES_v0.4.0.md §§6–9; AGENTS.md §11 | Customer sidebar not selected; admin sidebar retained | Production assets, fonts, trademark, accessibility |
| ADR-009 | Single-host deployment and safe recovery | Proposed record of approved direction | DEPLOYMENT_v0.3.0.md §§2,7–10; NON_FUNCTIONAL_REQUIREMENTS_v0.2.0.md §§5–7 | No HA claim; no automatic production deployment | Host/budget, independent authority, restore and capacity evidence |
| ADR-010 | Bounded observability and engineering governance | Proposed record of approved direction | OBSERVABILITY.md §§3,12–16; AGENTS.md §§1–2,12–17 | No mandatory heavyweight monitoring or autonomous release | OBS-C01–06; tooling, retention, staffing and costs |

## 3. Runtime chronology

- DEPLOYMENT.md v0.1.0: provisional FPM direction.
- DEPLOYMENT_v0.2.0.md: FrankenPHP with embedded Caddy preferred; worker mode disabled by default.
- DEPLOYMENT_v0.3.0.md: owner-selected separate Caddy and RoadRunner persistent HTTP workers; FPM and FrankenPHP contingency only, requiring review. No silent fallback. No Swoole/ReactPHP baseline.
- SYSTEM_ARCHITECTURE v0.3.0, TECH_STACK v0.2.0, SECURITY v0.2.0, DEVELOPMENT_GUIDELINES v0.2.0, TESTING_STRATEGY v0.2.0, BACKGROUND_JOBS v0.2.0 and API_DESIGN v0.2.0 reconcile this direction. NFR v0.2.0 retained. All seven RR-R documentation dispositions accepted in conversation; runtime evidence remains open. Historical FRK reconciliation is superseded only for runtime direction, not unrelated safety obligations.

## 4. Conditional choices and consequences

PHP CLI 8.5.13+ or supported 8.6, Marko 0.16.1 and marko/roadrunner are investigation candidates, not a resolved lock. Verify tagged skeleton, binary/protocol, extensions, architecture and licenses. Shared immutable app image preferred, separate pinned Caddy image; separate web/CLI images need approval. Four lifetimes and SEC-RR01–08 / DEV-RR01–10 apply. Persistent state reduces repeated bootstrap in principle but adds isolation, cleanup and memory risks; no measured savings. PostgreSQL durable authority, optional Redis, independent queue/scheduler and six lanes preserve recovery but require resource budgeting. 2 vCPU/4 GiB candidate, not procurement or capacity guarantee. Prometheus/Grafana optional candidates, no vendor or retention commitment.

## 5. Product and financial invariants

ADR-001 D01–05 unchanged. B0 EVT001–003 require 21 compatible completed eligible bars, strict comparisons, no gaps or synthetic fill, zero volume baseline unavailable. Exact 20V > 2S, all tied extrema, neutral chronology. B1 EVT004–009 disabled until verified and activated; no local financial indicators or scoring. Free essential evidence; supported IDX subset; Basic Pulse not full-market breadth. AI, billing and historical studies deferred. No advisory outputs. No legal exemption inferred from free access, API use or disclaimer.

## 6. Reconciliation obligations


| Register | Required disposition |
|---|---|
| RR-R01–07 | Documentation accepted; RR-C01–08 still open |
| CV01–14 / SCV01–15 / OBS-C01–06 | CV01 partial, remaining open; actual evidence required |
| CP-RC01 | PRD/FR016/017 verification/welcome/privacy/homepage, feature/journey/metrics |
| CP-RC02 | PRD/FR026/027 admin permissions/config/incident/audit and account/admin actions, 409/412/428 |
| CP-RC03 | Canonical instrument web route and navbar-only search |
| CP-RC04 | Guest research/feedback, capacity, privacy/retention |
| CP-RC05 | Brand concept approved; production assets, trademark/fonts, accessibility, final audit open |
| CP-RC06 | Legal/licensing/AI/disclaimer artifacts exist; M01 evidence remains open |
| CP-RC07 | Runtime/security/recovery/release evidence and M00 audit |
| IA-RC01–07 / DS-RC01–08 / PS-RC01–10 / wireframe obligations | Preserve individual source registers; concept revisions approved, unresolved mappings and verification remain |
| A01–04 | Preserve exact arithmetic, ties, ordinal ordering and historical approval traceability |
| Capacity wording | NFR v0.2.0 controls separate scenarios; historical combined wording in database/jobs to final audit |
| Dependency versions | NFR discrepancy resolved by correct physical v0.2.0 file; historical dependency references and remaining cross-document consistency to final audit |

No register is closed by this consolidation. Keep M00/M01 and independent external release gates explicit. Do not invent missing legal or provider evidence.


Retain individual IA/DS/PS/WF registers and ADR audit A01–04. NFR v0.2.0 physical file resolves prior discrepancy. NFR-015 controls separate 1.5x approved peak headroom and 60-minute approved-peak soak; DATABASE_DESIGN §14 combined wording remains an editorial reconciliation item. Do not silently change approved requirements. Historical references are not evidence of current approval or compatibility.

## 7. Evidence and gates

| Register | Disposition |
|---|---|
| RR-R01–07 | Documentation accepted |
| RR-C01–08 | Open |
| CV01–14 | CV01 partial, others open |
| SCV01–15 | Open |
| OBS-C01–06 | Open |
| DL01–26 | Unverified |
| M00 | In progress; final dependency and reconciliation audit outstanding |
| M01 | Open; provider/legal feasibility |
| Production implementation | Blocked until M00/M01 accepted and explicit authorization |
| External release | Independent rights, legal, security, recovery and capacity gates |

## 8. ADR authoring and change control

One record at a time: context, decision, source/version and approval evidence, alternatives actually documented, consequences, unresolved evidence, reconciliation impact, acceptance and change control. Distinguish accepted direction from proposed record and conditional selection. Do not invent dates, approval, rejected alternatives or measured benefits. New decisions require owner review; supersession names the affected scope and preserves original files. Record exact source versions and physical names. Proposed next record ADR-002; remaining IDs subject to owner approval of this index. No tests executed; no code, configuration, live calls, provisioning or legal review performed.


## 9. Controlling decision record — J5.1

Sections 9–13 update the status and precedence of the historical index above; the original body is retained verbatim. ADR-001–010 exist as standalone records and their existing owner dispositions are preserved; the proposed-record wording in §§1–2 and the proposed ADR-002 next step in §8 are historical, not instructions to recreate or reapprove ADRs. No new architecture decision is made. J0-P01–18 remain controlling, including all conditional deferrals; see J0 §2 for individual policy and source mappings.

J1 and J2 accepted; J3 conditionally closed, not unconditional contract or evidence closure. J4 closed at documentation level under the owner's conditional closure authorization after a focused comparison of the six accepted artifacts: exact numerical predicates, separate capacity scenarios, durable effects, access and evidence gates. This is not exhaustive semantic certification. R01–14 remain tracked through J6; no finding or implementation evidence is closed by stage closure. The owner superseded the historical approval-hash hold for J4.4; missing historical approval hashes are not retrospectively certified. Routine workflow is targeted review, revision, structural validation and explicit owner acceptance, with integrity checks on relevant current artifacts. Actual mismatch or material contradiction must be surfaced, not waived silently.

## 10. Accepted revision register

The following hashes are freshly computed from available bytes, not independent historical approval evidence. The six J4 hashes match the recorded approval values. J1–J3 statuses follow existing owner dispositions, including conditional J3 closure. Draft metadata in accepted files does not override conversation acceptance. Physical names and logical versions are distinct.

| Physical source | Logical version | Computed SHA-256 |
|---|---|---|
| PRD_v0.3.0.md | 0.3.0 | 8adc99053870c7aad86f7e598bd1d68bbcf823b4da764108a6b3d9833266e7d4 |
| FUNCTIONAL_REQUIREMENTS_v0.3.0.md | 0.3.0 | 83313205d1cf5b1633f90cda8cce4efbca9ededb7fd71a877fbc1e5c0bc51ba4 |
| FEATURE_MATRIX_v0.3.0.md | 0.3.0 | 9f2abe326e03f6a6c223dd6ed9d8e641a3373536740a482964b615cf0ed910e6 |
| USER_JOURNEYS_v0.3.0.md | 0.3.0 | 2ee3da48d7ec949e116e950fd30c06c30969e8b3fa95c53a7012439b084534f6 |
| SUCCESS_METRICS_v0.3.0.md | 0.3.0 | ece2e78c8903e7ff6bed1508c8661abeb99ebe74d7c6fdbc2daaff720ab13fd2 |
| API_DESIGN_v0.3.0.md | 0.3.0 | 2e967fb6bfc4536e1c3d95faa31ed5fdf064b401699b5b23846a4eb09a971bef |
| SECURITY_v0.3.0.md | 0.3.0 | 8e8620f94c283b36f859ee9bd5063387c6046f5ff710e3a719bf89746b5bacef |
| INFORMATION_ARCHITECTURE_v0.3.0.md | 0.3.0 | 7024c0ab636ad169cebeae510f01a17780dfa7bb77548657ea7b46dfa4d63905 |
| DESIGN_SYSTEM_v0.3.0.md | 0.3.0 | 734f4f41372f71559dd1a718b3dd117c41154fea39c8a5d8f8cf5340688be757 |
| PAGE_SPECIFICATIONS_v0.3.0.md | 0.3.0 | e2e811491a6332b6b243b532535f232a774b19bfa57bea76f92edda054bebacf |
| WIREFRAMES_v0.3.0.md | 0.3.0 | d2ec5f56080ecb1b65f39ba4511f799294def0fc8c97956b3be45a663b5341c7 |
| DATABASE_DESIGN_v0.2.0.md | 0.2.0 | fb363986cba779da35b0bd00a75b9fbc2f68cae7bfce52e768ce8862f947851f |
| EVENT_ENGINE_SPEC_v0.3.0.md | 0.3.0 | db2f4f63fc027d85fc4681dfa77e0ad76d9e2f9be11ffbfc386bf4ab42107113 |
| EVENT_CATALOG_v0.3.0.md | 0.3.0 | f79a349dad55e07e92946821b85a114b37ce0e84353097d29f94ea120fbd1421 |
| BACKGROUND_JOBS_v0.3.0.md | 0.3.0 | 17d65be536a2a3715070a732ab05169b1b4ecceab1f19a088474c4f4cd202d18 |
| TESTING_STRATEGY_v0.3.0.md | 0.3.0 | 1145a6ffa22db6c17b07d303efcaf097d08aea1a77532aae182ff60fa8bb56ee |
| PUBLIC_BETA_STRATEGY_v0.3.0.md | 0.3.0 | 589ede75fa99a99e5fb3544988ea825051b63436ae3fc6a97ae307a75d299e69 |

## 11. Precedence and outstanding reconciliation

- Preserve H-J3-01–04 individually; their exact historical text and source mappings must be recovered for the J5 version index and J6 audit. Do not invent or close those obligations here. Accepted controlling amendments take precedence over conflicting historical proposal wording within their stated scope; no blanket latest-version override of ADRs or unrelated requirements.
- J0 P01 canonical instrument web route; REST unchanged. P02–04/P07 verified active research and feedback, guests public/labeled synthetic only. P08 safe authorized return/homepage. P09 atomic verification and logical welcome intent, no exactly-once SMTP claim. P10–12 email replacement, own sessions and restricted suspended privacy. P13–15 deny-default granular admin, masked/reasoned audited reveal, independent high-risk approval and immediate protective containment. P16 activation 168 hours from committed registration; verification separate. P17 durable reviewed privacy fulfillment; P05/P18 fail-closed watchlist capacity until approved and verified; P06 legal retention decisions deferred, not waived.
- R07 NFR v0.2.0 NFR-015: independent 1.5x approved peak headroom and 60-minute approved-peak soak. DATABASE_DESIGN v0.2.0 and controlling amendments in engine, catalog, jobs, testing and beta strategy reconcile the old wording. BACKGROUND_JOBS v0.3.0 §13 historical NFR v0.1.0 discrepancy is superseded by its §22 and actual NFR v0.2.0 metadata. No measured capacity established.
- R08/A01–03: NUM-BASIC-v1 exact finite decimals and rational operands, 34 significant digits half-even for derived representation only; all ties and canonical ordinal order. B0 three rules, 21 compatible completed bars, no gap compression; B1 disabled pending verified contracts and approval. A04/R09 historical approvals and MACD candidate parameters remain traceable, not activation. Engine §§15–19, catalog §§16–20, jobs §§19–24 and testing §§20–24 control their historical wording.
- Frozen expected scope and five exclusive buckets, immutable evidence, stable identity and active slot, bounded correction, independent holds, atomic durable handoff/outbox fallback, generation fencing and authoritative ambiguous-commit lookup remain mandatory. Recovery requires independent current authority. Beta §§18–22 controls earlier undecided policies. No numeric limits, pricing, launch date or provider contract selected.
- R10–14 and CP/IA/DS/PS/WF obligations remain open as applicable; J5.2 reviews roadmap impact, J5.3 resolves exact version index and historical aliases, J6 performs updated M00 audit. No automatic revision of other accepted documents.

## 12. Evidence and release gates

RR-R01–07 documentation accepted; RR-C01–08 open; CV01 partial/CV02–14 open; SCV01–15, OBS-C01–06, PV01–14 and LR01–06 open; DL01–26 unverified. Preserve CP-RC01–07, IA-RC01–07, DS-RC01–08, PS-RC01–10 and WF §7. M00 and M01 open. Production implementation requires both accepted plus explicit authorization. External release independently requires applicable rights/legal, security/privacy, capacity, recovery, accessibility and owner release evidence. No implementation tests, live provider or SMTP calls, provisioning or legal verification performed; all implementation acceptance remains NOT_RUN.

## 13. Revision disposition

Draft v0.2.0 for explicit owner acceptance. Original DECISION_LOG v0.1.0 and ADRs preserved. Additive reconciliation selected to retain historical decision register and alternatives. J5.2 must not begin before acceptance. No new requirements, ADR IDs or acceptance identifiers. Source register is not the final version index. Focused J4 review is limited to inspected controlling clauses, not exhaustive cross-document audit.
