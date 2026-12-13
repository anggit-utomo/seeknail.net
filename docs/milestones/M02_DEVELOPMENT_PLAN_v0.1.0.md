---
project: Seeknail
document: M02_DEVELOPMENT_PLAN
version: 0.1.0
status: proposed
scope: internal-synthetic-only
implementation_authorized: false
---
# Seeknail — M02 Data Foundation Development Plan

Find patterns, not predictions. | seeknail.net

## 1. Authority and scope
Owner accepted M01_PROVIDER_FEASIBILITY v0.9.0, SHA-256 0b603a308701f608b254a25cc4c9fcf8bcf22c920f2578ddcecb44ff35738748 (verified against local file). M01 conditionally closed; §§46–50 control the limited synthetic entry exception. This plan proposes work packages only; no implementation, commands against project, installation, live API, actual market data persistence, provisioning or release authorized. M02 exit unchanged. No historical audit repeated. Work-package labels are planning labels, not new requirement IDs.

## 2. Sequential work packages

| Package | Work and deliverable | Future acceptance evidence |
|---|---|---|
| M02.1 Project initialization | Inspect existing repository and approved scope; resolve version-matched PHP/Marko/PostgreSQL compatibility, local-only configuration, module skeleton and lockfiles after authorization | Reproducible local bootstrap, compatible dependency graph, no secret or network provider configuration; report actual checks |
| M02.2 Database foundation | Instrument identities/mappings, versioned calendars/universe/eligibility, provenance, observation series and immutable revisions; local migrations and repositories per database design | PostgreSQL integration tests for uniqueness, FK, revision heads, exact NUMERIC round-trip and rollback; no guessed framework-owned tables |
| M02.3 Provider adapter | Search/symbol/candles/quotes interfaces, mock transport with no network, original fictional fixtures, explicit contract errors | Four mock shapes, malformed/partial/timeout fixtures, fail-closed unknowns; no real payloads copied |
| M02.4 Ingestion and quality | Normalize exact lexemes, validate schema/units/session/series, synthetic bootstrap and incremental ingestion, freshness and readiness | Invalid/missing/unknown/incompatible inputs quarantined or unavailable; no gap compression or silent zero; synthetic calendar and finality explicitly labeled |
| M02.5 Quota management | Atomic account-wide daily/period/rate admission, worst-case reservation, in-flight ledger, protected reserve and ambiguous failure reconciliation using simulated clock and limits | Concurrent admission, reset, exhaustion, unknown weight, shared consumption and ambiguous failure tests; no actual dispatch |
| M02.6 Jobs and recovery | PostgreSQL durable queue/scheduler boundaries, idempotency, atomic handoff/outbox, generation fencing, bounded correction and authoritative ambiguous-commit lookup; independent recovery authority | Duplicate, crash, stale worker, correction, rollback and recovery tests with synthetic observations; no M03 rule execution |
| M02.7 Internal integration | End-to-end synthetic pipeline, restricted local diagnostics, applicable integration and negative tests, evidence and residual register | Review actual test results and remaining blockers; synthetic readiness only, not M02 milestone exit |

One package at a time: review scope, authorize separately, implement, validate, review/approve. Stop affected work on unresolved dependencies or conflicts. No automatic next package or merge. No schedule or exact release pins assumed.

## 3. Source baseline
Use PRODUCT_ROADMAP v0.3.0 §§6,20 subject to M01 v0.9.0 §§46–50; TECH_STACK v0.2.0 §§2–5,7–9,15; SYSTEM_ARCHITECTURE v0.3.0 §§5,7–9,16; DEVELOPMENT_GUIDELINES v0.2.0 §§1–3,5–11; DATABASE_DESIGN v0.2.0 §§2–5,9–10,15,19; DATA_DICTIONARY v0.2.0; DATA_INGESTION v0.2.0 §§3–12,14–15; DATA_QUALITY v0.2.0 §§2–9,12; API_QUOTA_STRATEGY v0.2.0 §§3–7,10–11; BACKGROUND_JOBS v0.3.0 §§19–23; TESTING_STRATEGY v0.3.0 §§20–23; SECURITY v0.3.0, DEPLOYMENT v0.3.0, OBSERVABILITY, NFR v0.2.0 and applicable ADRs. Preserve EVENT_ENGINE_SPEC and EVENT_CATALOG v0.3.0 input/handoff constraints without implementing M03. Exact sources for affected work must be inspected by future implementation agent; this plan is not a replacement specification.

Selected stack: PHP/Marko.build modular monolith, PostgreSQL, Marko database queue and scheduler, optional Redis cache (never authority), Docker Compose, RoadRunner/Caddy preferred HTTP topology, Pest candidate. Exact versions and framework APIs pending compatibility; do not assume Laravel APIs or introduce Go/Gin or new stack. No frontend feature work in this plan.

## 4. Non-negotiable boundaries
Original synthetic fixtures only; no provider key, actual payload, network provider transport, external user, production database or release. Preserve NUM-BASIC-v1 exact finite decimal lexemes, exact rational operands, 34 significant digit half-even derived representation only; 21 compatible completed eligible bars, frozen scope, five exclusive outcomes, B0/B1 separation, immutable evidence, active-slot constraints, atomic durable handoff and generation fencing. No event calculation in M02, no B1, AI, billing or fallback provider. Unknowns fail closed. No actual-data rights inferred from access or test attestation.

M01.3 remains paused 4/50; 46 held. PV-01–14 OPEN, DP-001–009 HOLD for affected actual-data operations, DL-01–26 UNKNOWN. Apply M01 §47 dependency gates before each actual-data activity; no automatic dispatch. H-J3-01–04 unresolved; hold affected work until resolved, no invented mapping. Preserve J0-P01–18, ADR-001–010, A01–04, R01–14, CP/IA/DS/PS/WF, RR/CV/SCV/OBS, QTA/ING/JOB and all existing residuals. R07 separate 1.5x approved peak and 60-minute approved-peak soak NOT_RUN. Applicable written rights/upstream authority, legal review, security/privacy, accessibility, recovery, capacity and explicit release approval remain independent gates. M02 actual-data exit, M03 and later milestones not authorized.

## 5. Review and next action
Proposed first authorization: M02.1 only, local synthetic foundation, with repository location and dependency/network installation permissions explicitly established before execution. No repository inspected or changed, no tests run, no API requests. Record source versions, files changed, commands actually executed, individual applicable source fixture assertions, results, rollback and blockers in future task review. Do not claim synthetic evidence satisfies actual-data acceptance. Roadmap, decision log and version index unchanged; M01 §46 records narrow precedence exception pending next authorized revision. Package decomposition and order are proposals for owner review. No new historical audit required.
