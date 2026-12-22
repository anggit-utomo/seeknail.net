# M03 deterministic condition-engine development plan

**Plan status:** Owner-approved planning baseline. Approval of this plan does not authorize implementation of every package or any production use.

**Accepted repository baseline:** `6dc29d41b6a34603a241c58028579d2f89f9223e`

## 1. Authority and scope

The owner approved the five M03 packages below and separately authorized **M03.1 implementation and synthetic verification only**. M03.2–M03.5 remain unauthorized for implementation. M03.4 is conditional planning scope; its exact correction, persistence, orchestration, and downstream-consumer boundaries require separate owner approval before implementation.

M03 is the deterministic B0 condition engine for EVT-001–003 only. It preserves ADR-001 and NUM-BASIC-v1: exact finite decimals, exact predicates, strict boundaries, current bar excluded from the prior-20 baseline, no gap compression or synthetic fills, and no local financial-indicator fallback, scoring, prediction, recommendation, or AI. A rule result is not lifecycle state or publication authorization.

Production implementation remains subject to the applicable M00/M01 and explicit owner-authorization gates. M03.1 authorization is limited to synthetic internal foundations and verification; it does not establish actual-data feasibility, rights, legal clearance, production readiness, or release approval.

## 2. Approved packages and authorization

| Package | Approved planning scope | Dependency | Implementation authorization |
|---|---|---|---|
| **M03.1 — Pure Exact Arithmetic and Value Contracts** | Framework-independent finite-decimal and rational values; immutable logical input, comparison-evidence, and mathematical-outcome contracts. No rules, window resolution, persistence, or orchestration. | M02 synthetic foundations; ADR-001 / NUM-BASIC-v1 and approved event contracts. | **Explicitly authorized**, synthetic verification only. |
| **M03.2 — B0 Rule Predicates** | Implement exact EVT-001–003 predicates over explicitly supplied ready inputs. | M03.1; independent rule fixtures. | **Not authorized.** |
| **M03.3 — Input and Observation Window Resolution** | Resolve compatible eligible input revisions and complete current-plus-20-prior windows outside the evaluator. | M03.1/M03.2 and separately approved logical read contracts. | **Not authorized.** Physical storage and cross-module read interfaces need separate approval. |
| **M03.4 — Bounded Orchestration and Correction Handoff** | Coordinate authorized evaluation work and bounded correction handoff, retaining generation and evidence boundaries. | Earlier M03 packages and separately approved persistence/orchestration design. | **Not authorized.** Planning only; exact correction, persistence, orchestration, and downstream boundaries require separate owner approval. |
| **M03.5 — Independent Evidence and Integration Testing** | Execute independent reference fixtures and authorized integration evidence; preserve fixture dispositions and owner acceptance. | Implemented and separately authorized packages and test-environment approval. | **Not authorized.** |

## 3. Architecture and module boundary

The approved pure module location is `app/condition-engine/`, following the repository’s Marko module manifest and PSR-4 conventions. The pure engine may accept explicitly supplied immutable values/configuration only. It must not depend on Marko services, ORM/database connections, provider adapters or transport, queue/scheduler, system clocks, cache, HTTP, or UI.

Observation resolution, calendar/eligibility decisions, application orchestration, persistence, lifecycle, publication, and other consumers remain outside the pure evaluator. This plan approves logical contracts only; it does not approve physical tables, migrations, persistent evidence layout, or cross-module read interfaces.

## 4. Controlling rule contract

- All three B0 rules require a current completed eligible daily bar plus the previous **20 compatible completed eligible sessions**, with no missing expected session skipped or filled.
- EVT-001: `20V > 2S` for exact current volume `V` and exact prior-20 volume sum `S`; `S` must be positive. Equality is `not_matched`; zero baseline is `unavailable`.
- EVT-002: current close strictly greater than the prior-20 maximum high.
- EVT-003: current close strictly less than the prior-20 minimum low.
- Equality for EVT-002/003 is `not_matched`. All tied extrema and their ordered revision references must be retained in evidence.
- Predicates use exact lexical finite-decimal values, exact sums/products/extrema/comparisons, and rational operands where a derived ratio is nonterminating. The 34-significant-digit, half-even representation is for derived evidence/display only and cannot determine a predicate.
- Mathematical outcomes (`matched`, `not_matched`, `unavailable`) remain separate from operational work states (`pending`, `failed`). Unavailable is not a valid negative.

## 5. Residual obligations

Nothing in this plan waives or promotes an existing disposition. Preserve all M02 closure obligations and source dispositions, including QTA-T19 and ING-T27; all remaining PARTIAL/NOT_RUN fixtures and the M02.6 60-row register; H-J3-01–04; M01 HOLD; PV-01–14; DP-001–009; DL-01–26; restore and authorized reopening; standard image-build reproducibility; capacity and soak; downstream correction/lifecycle/publication; and independent governance, rights, legal, security, privacy, accessibility, budget, and release gates.

No M02 audit is reopened by this plan. Revisit prior evidence only if a concrete M03 dependency or regression requires it.

## 6. Change control

Any implementation package beyond M03.1 requires explicit owner authorization. M03.4 additionally requires a separate owner decision on its exact boundaries before implementation. No milestone acceptance follows automatically from code or test execution; owner review remains required. This plan creates no schedule, production authorization, external-use authorization, schema, API, dependency, or physical persistence commitment.
