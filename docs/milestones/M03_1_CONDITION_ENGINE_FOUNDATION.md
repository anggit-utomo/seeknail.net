# M03.1 condition-engine foundation — implementation evidence

**Disposition:** Pending final verification below. This report records synthetic M03.1 implementation only and recommends owner acceptance only if every AC-01–AC-08 row is supported by the recorded execution evidence.

**Branch/base:** `feat/m03-1-condition-engine-foundation` / `6dc29d41b6a34603a241c58028579d2f89f9223e`.

## 1. Scope and exclusions

The owner approved M03.1 and authorized its implementation and synthetic verification. The implementation establishes a framework-independent exact-arithmetic foundation and immutable logical value contracts under `app/condition-engine/`.

No EVT rule predicates, history queries, calendar or eligibility resolution, window validation, database tables/migrations, evaluation persistence, queue/scheduler integration, correction consumers, lifecycle, publication, public API, UI, B1 fallback, indicators, scoring, prediction, recommendation, or AI were implemented. M03.2–M03.5 remain unauthorized. M03.4 remains conditional planning scope and requires separate owner approval before implementation.

This is not evidence of actual provider behavior, rights, M01 feasibility, production readiness, or release authorization. No approved historical artifact was modified.

## 2. Architecture and arithmetic approach

The Marko module manifest is `app/condition-engine/composer.json`; `module.php` declares an empty binding set. Domain types have no framework, database, transport, queue, clock, cache, or UI imports.

`ExactDecimal` parses finite base-10 values directly from strings, retains the original source lexeme, and creates a canonical decimal without binary floating-point conversion. It uses bounded digit-string operations for addition/summation, multiplication by integer operands, comparison, sign/zero checks, and extrema. The bounds match the existing accepted PostgreSQL NUMERIC adapter envelope: 131072 integer digits and 16383 fractional digits. Unsupported/malformed values and results beyond those bounds fail explicitly.

`ExactRational` retains integer numerator and nonzero denominator. Denominator sign is normalized to positive; decimal-to-rational conversion adjusts integer coefficients by powers of ten without decimal division or premature rounding. No general financial-mathematics library or dependency was added.

`toDerivedRepresentation()` applies 34-significant-digit round-half-even only to derived representation. Comparison and arithmetic use exact canonical values, not the rounded representation.

Logical contracts are:

- `ObservationRevisionReference`: immutable observation/revision/session/series and compatibility/provenance/authority references.
- `EvaluationContext`: instrument/series identity, ordered revision references, rule/numeric-policy versions, provenance, and authority. It does not validate or resolve a 21-session window.
- `ComparisonEvidence`: named measurement, exact decimal or rational operands, units, operator, and result.
- `EvaluationOutcome` and `MathematicalOutcome`: typed `matched`, `not_matched`, or `unavailable`, with optional ordered comparisons/tied extrema and no operational pending/failed state.
- `UnavailableReasonCode`: reuses established quality codes and labels engine-specific codes as proposed pending registry review; it does not claim a finalized global registry.

## 3. AC-01–AC-08 acceptance matrix

| AC | Requirement | Evidence | Result |
|---|---|---|---|
| AC-01 | Framework-independent module and minimum domain contracts | Module manifest, empty bindings, no forbidden dependencies; Marko module discovery and CLI module listing | PASS |
| AC-02 | Exact finite-decimal parsing, source lexeme, canonical value, invalid-input rejection | `ExactDecimal` tests for lexical form, scientific notation, negative zero, malformed and bounds | PASS |
| AC-03 | Exact sum/add, integer multiply, compare, extrema, zero/sign | Independent vectors in `ConditionEngineFoundationTest.php`; no float arithmetic | PASS |
| AC-04 | Immutable exact rational operands and invalid denominator handling | `ExactRational` tests for `1/3`, decimal scaling, sign normalization, zero denominator | PASS |
| AC-05 | 34-digit half-even representation including ties/carry; predicates use exact values | Independent even/odd ties, carry and rounded-display boundary vectors | PASS |
| AC-06 | Immutable logical input/evidence references and 21-window representability | Contract tests preserve ordered references; the context deliberately does not resolve/validate window length | PASS |
| AC-07 | Distinct typed outcomes; unavailable has a reason and is not a negative | Outcome contract tests and reason-code enum | PASS |
| AC-08 | Independent synthetic verification, fixture traceability, full regression | Focused suite and full-suite execution below; applicable future rule fixture dispositions remain unchanged | PASS |

## 4. Independent synthetic vectors and traceability

Expected outputs below are hand-calculated and asserted as literals; they are not generated by the implementation under test.

| Synthetic vector | Expected | Executed reference |
|---|---|---|
| `999999999999999999999999999999.99 + 0.01 - 1000000000000000000000000000000` | Exact `0` | Focused arithmetic test |
| `200.000001 × 20` | Exact `4000.00002` | Focused multiplication test; analogous exact above-boundary evidence in TEST-T11 and CAT-T03 |
| `999999999999999999999999999999 × 20` | Exact `19999999999999999999999999999980` | Focused arbitrary-precision multiplication test |
| `1 / 3` | Rational numerator `1`, positive denominator `3`; no premature decimal division | Focused rational test; analogous contract in TEST-T14 |
| `1.2 / 0.3` | Exact rational `120/30` | Focused rational scale test |
| 34-digit retained value ending in even `2`, discarded exact tie `5` | Retain even digit | Focused half-even test |
| 34-digit retained value ending in odd `3`, discarded exact tie `5` | Increment to `4` | Focused half-even test |
| 34 nines followed by exact tie `5` | Carry to `1` followed by 35 zeros | Focused carry test |
| `2.000…0001` (below 34-place derived resolution) versus exact `2` | Derived text rounds to `2`; exact comparison remains greater | Focused predicate-independence test; ENG-T35 and TEST-T10–12 trace |
| Ordered synthetic observation refs and tied-extrema refs | Order and references retained; no window resolution | Contract test; ENG-T43 / TEST-T17 trace only |
| Available exact comparison vs unavailable history | `not_matched` remains distinct from `unavailable` with reason | Outcome test; ENG-T03 / CAT-T13 trace only |

Fixture boundary: these executions verify arithmetic/value-contract portions only. They do **not** execute EVT-001–003 or promote complete rule fixtures. ENG-T06–08, ENG-T13, ENG-T35, CAT-T01–13, CAT-T26–28, TEST-T09–19, and CAT-T30/T32 remain rule/window/replay cases to be executed in their authorized later packages. The M03.1 analog checks do not change their fixture dispositions.

## 5. Verification evidence

### Environment

| Check | Result |
|---|---|
| Baseline refs and tree before work | HEAD, local `main`, and `origin/main` matched `6dc29d41b6a34603a241c58028579d2f89f9223e`; working tree clean |
| Branch | `feat/m03-1-condition-engine-foundation` created from the accepted baseline |
| Candidate app image | `seeknailnet-m026-pcntl-candidate:local` resolved to `sha256:e8c19d54ad68c4c442c2f37880e743f4f2ca065ea7e78afc6a63890654b80b50`, linux/arm64 |
| Runtime | PHP 8.5.13; PCNTL available |
| PostgreSQL image | Pinned image resolved to `sha256:cc9f4143a8d2fa8cf3749d0cb4d26ecf2d53a77a2ac807e9ebd67ae22426221a`, linux/arm64 |
| Regression isolation | Internal-only Docker network, no published database port, disposable PostgreSQL tmpfs, source mounted read-only, scoped `/workspace/storage` tmpfs and `/tmp`; fictional test data and empty default workload |

### Executed checks

| Check | Executed result |
|---|---|
| Focused M03.1 Pest suite | **11 passed / 47 assertions** |
| Full Pest regression | **142 passed / 846 assertions; 1 pre-existing opt-in skip** on a clean disposable PostgreSQL run |
| Module discovery and binding check | Condition-engine manifest discovered as `seeknail/condition-engine`; namespace mapping resolved; empty bindings asserted in the focused suite |
| Marko CLI module listing | PASS — `seeknail/condition-engine` listed enabled; `vendor/bin/marko list` and `module:list` completed without database/network access |
| Full regression impacts | Existing M02 and repository suites passed in the final run; no M02 implementation or fixture disposition was changed |
| Initial environment attempts | First full run used an incompatible PostgreSQL 18 tmpfs mount and failed to connect; next run on an already-used disposable DB had two state-sensitive failures. Both environments were discarded. Final full run used a fresh PostgreSQL tmpfs at `/var/lib/postgresql` and passed as reported above. |

| PHP syntax | PASS — `php -l` on all 11 PHP files under `app/condition-engine` and `tests/ConditionEngineFoundationTest.php` |
| Diff/whitespace checks | PASS — `git diff --check`; independent trailing-whitespace/final-newline check across all 14 changed files |
| Secret-pattern scan | PASS — no AWS access-key, private-key, GitHub token, or Slack token patterns matched in changed source, test, or milestone files |
| Approved-document checksums | PASS — `shasum -a 256 -c docs/SHA256SUMS`; all listed approved/historical documents verified |
| Disposable-resource cleanup | PASS — PostgreSQL container and internal-only Docker network removed; no matching resource remained |

No image pull, image rebuild, dependency installation, development-database access, provider call, commit, push, or deployment was performed.

## 6. Remaining limitations and preserved obligations

M03.1 supplies contracts and exact operations only. It does not establish comparison compatibility, completed/eligible session resolution, a 21-observation window, tied-extrema computation, event evidence validation, rule correctness, or durable behavior. Engine-specific unavailable reason identifiers remain proposed for registry review.

All obligations recorded in `M02_FINAL_CLOSURE.md` remain at their original dispositions, including QTA-T19, ING-T27, every remaining PARTIAL/NOT_RUN fixture, the M02.6 60-row register, H-J3-01–04, M01 HOLD, PV-01–14, DP-001–009, DL-01–26, restore/reopening, build reproducibility, capacity/soak, downstream correction/lifecycle/publication, and independent governance/release gates. No residual obligation is waived or promoted.

## 7. Git status and recommendation

**Git status:** `feat/m03-1-condition-engine-foundation`; the four changed top-level paths are untracked and all changes remain unstaged and uncommitted.

**Final recommendation:** `READY_FOR_OWNER_ACCEPTANCE`. AC-01–AC-08 have executed evidence above. This recommendation concerns M03.1 synthetic foundation only. It does not authorize M03.2–M03.5, actual-provider use, production behavior, external release, or any M02 residual closure.

## 8. Targeted acceptance revision addendum

This addendum preserves §§1–7 and their prior execution results as historical evidence. It records the owner-authorized targeted revision after the focused acceptance review's `REVISION_REQUIRED` disposition. The revised AC dispositions and run counts below supersede earlier pending/recommendation text for the current M03.1 assessment; the original 11/47 and 142/846 results remain historical, not the final revised run.

### 8.1 Revision inventory and changes

Revision-edited files:

- `app/condition-engine/src/Value/ExactDecimal.php` — corrected the scale used after retaining 34 significant digits.
- `app/condition-engine/src/Contract/EvaluationOutcome.php` — requires `EvaluationContext` for `matched()` and `notMatched()`; `unavailable()` still accepts absent context.
- `tests/ConditionEngineFoundationTest.php` — added literal rounding, envelope, 21-reference, ordered ties and outcome-context fixtures. Existing assertions were retained; none were removed or weakened.
- `docs/milestones/M03_1_CONDITION_ENGINE_FOUNDATION.md` — this append-only evidence addendum.

The other 10 original M03.1 additions and `M03_DEVELOPMENT_PLAN_v0.1.0.md` were preserved. No approved historical artifact was edited.

### 8.2 AC-05: independent rounding fixtures and corrected defect

Fixtures use literal expected values derived from decimal place/value reasoning, not from `toDerivedRepresentation()`.

| Fixture | Input construction | Independent expected value |
|---|---|---|
| ROUND-01, below five | Retained `1.` + 32 zeroes + `2`; discarded digit `4` | `1.` + 32 zeroes + `2` |
| ROUND-02, above five | Same retained coefficient; discarded digit `6` | `1.` + 32 zeroes + `3` |
| ROUND-03, five followed by nonzero | Same retained coefficient; discarded suffix `5001` | `1.` + 32 zeroes + `3`; above midpoint |
| ROUND-04, even midpoint | Retained last digit `2`, discarded suffix `5` | Retain last digit `2` |
| ROUND-05, odd midpoint | Retained last digit `3`, discarded suffix `5` | Increment last digit to `4` |
| ROUND-06, all-nine carry | 34 nines followed by `5` | Expanded `1` followed by 35 zeroes, exactly `10^35` |
| ROUND-07, signed symmetry | Negative of ROUND-02 | `-1.` + 32 zeroes + `3` |
| ROUND-08, zero and negative zero | `0`; `-0.000e+1000` | `0` for both; source lexeme remains separately retained |
| ROUND-09, small magnitude | `0.` + 9 zeroes + 33 ones + `24` | `0.` + 9 zeroes + 33 ones + `2` |
| ROUND-10, large magnitude | `1` + 100 zeroes + `.` + 33 zeroes + `6` | `1` + 100 zeroes |
| ROUND-11, predicate independence | `2.` + 33 zeroes + `1`, compared to exact `2` | Derived representation `2`; exact comparison remains greater |

**ROUND-06 derivation:** the input contains 34 nines plus a final `5`: 35 coefficient digits total. Retain the first 34 nines; the discarded suffix is exactly `5`, a midpoint. The retained final digit is `9` (odd), so half-even rounds upward. Incrementing the 34-digit retained coefficient of all nines carries to coefficient `1` followed by 34 zeroes. One decimal place was discarded from an integer input, so expanding the coefficient at the original decimal scale appends one more zero. The final expanded value is `1` followed by **35 zeroes**, which equals `10^35`. The coefficient after carry has 35 digits (`1` plus 34 zeroes); the expanded decimal has 36 digits (`1` plus 35 zeroes). This distinction is intentional.

**ROUND-10 defect and correction:** before revision, scale was computed as `fractionLength - discardedLength`. That does not account for discarded significant positions to the left of the decimal point and placed a rounded large-magnitude value one power of ten too low. The corrected scale is `34 - integerLength + firstSignificantDigitOffset`, which positions the retained coefficient at its original magnitude for integer, fractional and leading-zero inputs. No predicate or exact arithmetic operation changed.

### 8.3 AC-06: context, evidence, and outcome contracts

Fixture CONTRACT-21 constructs 20 references named as prior observations followed by one explicitly named current observation. It asserts count 21, retained caller order, prior/current positions, and exact object identity. It does not validate eligibility, calendar, chronology, or rule semantics. Three tied-extrema references are retained in supplied order. The fixture verifies exact decimal and rational operands, units, compatibility, provenance and authority references, readonly array behavior, and repeated JSON evidence serialization equality.

**Nullable context decision:** `EVENT_ENGINE_SPEC_v0.3.0.md` §4 (input/evaluation contract and deterministic repeatability), §4 outcome definitions, and DD-14 evidence requirements require reproducible evidence for completed mathematical outcomes. The spec defines `unavailable` when required data/computation/verification cannot be established, requires a reason, and says it is not a valid negative. It does not explicitly say whether unavailable outcomes may omit a complete input context; it does require retaining known lineage without invented operands when a dependency is unavailable (§12, item 3).

Accordingly, the constructor contract now requires context for `matched` and `notMatched` so those determinate results cannot be detached from reproducibility context. `unavailable` may retain null context when a complete context cannot be constructed, while still requiring its typed reason. This follows the distinction in the approved spec without adding a new mathematical outcome or requiring unavailable inputs to be fabricated. The value contract still does not validate that a supplied context contains a valid 21-session window; that remains outside M03.1.

### 8.4 AC-02 envelope boundary fixtures

Fixture DECIMAL-BOUNDARY covers accepted and rejected edges of the existing 131072 integer-digit / 16383 fractional-digit envelope:

- Accept a 131072-digit integer and `1e131071` (expanded to 131072 integer digits).
- Reject a 131073-digit integer and `1e131072`.
- Accept `1e-16383` with 16383 fractional places; reject `1e-16384` with 16384 places.

The values are generated with bounded strings and are computationally small for these tests. No bound was expanded.

### 8.5 Final verification evidence

The final revised focused run occurred before the final full regression:

```text
PASS Tests\ConditionEngineFoundationTest
Tests: 14 passed (77 assertions)
Duration: 0.09s
```

The final full regression used a newly created PostgreSQL database and completed with:

```text
PASS: BackgroundJobsTest, CandleConcurrentWriteTest, CandleQualityValidatorTest,
CanonicalDecimalTest, ConditionEngineFoundationTest, DatabaseFoundationTest,
HealthEndpointTest, ProviderAdapterTest, QuotaConcurrentAdmissionTest,
QuotaManagementTest, WorkerRuntimeCapabilityTest
WARN: MarketDataIngestionTest (its test cases passed; one existing opt-in case skipped)
Tests: 1 skipped, 145 passed (876 assertions)
Duration: 7.46s
```

The single skip is the pre-existing opt-in synthetic scheduled-work test. No failure was suppressed, and no existing fixture/assertion was removed or weakened.

Final environment: local app image ID `sha256:e8c19d54ad68c4c442c2f37880e743f4f2ca065ea7e78afc6a63890654b80b50`; pinned PostgreSQL image ID `sha256:cc9f4143a8d2fa8cf3749d0cb4d26ecf2d53a77a2ac807e9ebd67ae22426221a`; internal-only Docker network; no published DB port; fresh PostgreSQL tmpfs at `/var/lib/postgresql`; repository mounted read-only; only scoped disposable `/workspace/storage` and `/tmp` writable overlays. The PostgreSQL container and network were removed after the run. Credentials are intentionally omitted from this evidence.

Additional final checks:

| Check | Final revised result |
|---|---|
| PHP syntax | PASS — `php -l` for all 11 M03.1 PHP implementation/test files |
| Module discovery | PASS — focused test discovers `seeknail/condition-engine`, expected PSR-4 mapping and empty bindings |
| Marko CLI listing | PASS — `module:list` lists `seeknail/condition-engine` enabled |
| Whitespace | PASS — `git diff --check` plus trailing-whitespace/final-newline scan |
| Secret patterns | PASS — no AWS-key, private-key, GitHub-token or Slack-token pattern matched |
| Approved document checksums | PASS — `shasum -a 256 -c docs/SHA256SUMS`; all listed entries OK |
| Resource cleanup | PASS — disposable PostgreSQL container and internal Docker network removed; no matching resource remained |

No image pull, external download, dependency installation, provider call, development-database access, deployment, commit or push occurred.

### 8.6 Revised acceptance dispositions

| AC | Requirement and evidence | Disposition | Remaining limitation |
|---|---|---|---|
| AC-01 | Framework-independent module manifest, empty bindings, discovery and CLI listing | **PASS** | None for this milestone. |
| AC-02 | Exact lexical parsing, canonicalization, invalid values and accepted/rejected integer/fraction/exponent bounds (DECIMAL-BOUNDARY) | **PASS** | Physical adapter/JSON round-trip remains a separate integration concern. |
| AC-03 | Exact add/sum, integer multiply, compare, sign and extrema literal fixtures | **PASS** | No property-test campaign claimed. |
| AC-04 | Rational numerator/denominator representation, sign normalization and zero-denominator rejection | **PASS** | General rational arithmetic/reduction is not part of this foundation. |
| AC-05 | ROUND-01–11; exact comparison is independent of derived rounding; large-magnitude scale defect corrected | **PASS** | Derived representation is not a predicate and does not establish UI formatting policy. |
| AC-06 | CONTRACT-21; immutable ordered 20-prior-plus-current references, multiple ordered ties, operands/units/lineage and deterministic serialization; required context for determinate outcomes | **PASS** | Context does not resolve/validate window eligibility. |
| AC-07 | Typed matched/not-matched/unavailable outcomes; unavailable reason and permitted absent context | **PASS** | Engine-specific unavailable codes remain proposed pending registry review. |
| AC-08 | Independent literal synthetic vectors, final focused/full regression and preserved fixture scope | **PASS** | Complete EVT rule/window fixtures remain for separately authorized work. |

### 8.7 Preservation and final status

All M02 residual obligations and fixture dispositions remain unchanged, including QTA-T19, ING-T27, remaining PARTIAL/NOT_RUN cases, M02.6's 60-row register and all closure/reopening, reproducibility, capacity, soak, downstream and governance obligations. M01 actual-data feasibility remains **HOLD**. M03.2–M03.5 remain unauthorized; M03.4 boundaries still require separate owner approval. No rule predicates, persistence, history queries, queue integration, correction consumers, lifecycle or publication functionality was introduced.

Current Git state remains on `feat/m03-1-condition-engine-foundation`, based at `6dc29d41b6a34603a241c58028579d2f89f9223e`. The 14 M03.1 additions remain untracked; no files are staged or committed. The authorized revision changed only the decimal derived-scale implementation, outcome-context signatures, focused test file, and this evidence document.

**Revised recommendation:** `READY_FOR_M03_1_ACCEPTANCE_AND_GIT_INTEGRATION`. This is a recommendation only; owner acceptance and separate Git integration authorization remain pending. No integration action has been taken.

## 9. Formal owner acceptance and integration authorization

**Owner disposition:** Accepted. The owner explicitly accepted M03.1 — Pure Exact Arithmetic and Value Contracts, the targeted revision, and PASS for AC-01 through AC-08. The revised five-package development plan in `M03_DEVELOPMENT_PLAN_v0.1.0.md` is also approved.

**Accepted verification baseline:** focused M03.1 suite **14 passed / 77 assertions**; full Pest regression **145 passed / 876 assertions / 1 pre-existing expected opt-in skip**. PHP syntax, module discovery and CLI listing, whitespace, secret-pattern, approved-document checksum, and disposable-resource cleanup checks all passed. The regression was run against a fresh isolated disposable PostgreSQL instance using the approved local synthetic app and pinned PostgreSQL image. These accepted results are preserved; no rerun is required absent an unexpected implementation change.

**Accepted targeted revision:** the owner accepts the large-magnitude derived-rounding scale correction, its independent ROUND-01–11 literal fixtures, the 20-prior-plus-current immutable reference fixture and ordered tied-extrema evidence, and the evaluation context contract: `matched` and `notMatched` require reproducible context; `unavailable` may have no context when it cannot be constructed and retains its reason.

**Limitations and boundaries retained:** the module performs exact arithmetic and represents immutable logical contracts only. It does not resolve/validate a session window, determine eligibility, implement event rules, or provide persistence, history queries, queues, correction processing, lifecycle, or publication. It does not establish actual-data feasibility, production readiness, or external release authorization. M03.2–M03.5 remain unauthorized; M03.4 requires separate approval of its precise correction, persistence, and downstream boundaries.

**Inherited obligations preserved:** all M02 residual obligations and fixture dispositions remain unchanged, including QTA-T19 and ING-T27 PARTIAL, remaining PARTIAL/NOT_RUN fixtures, the M02.6 60-row register, H-J3-01–04, PV-01–14, DP-001–009, DL-01–26, restore and authorized reopening, standard image-build reproducibility, capacity/soak, downstream correction/lifecycle/publication, and independent governance, rights, legal, security, privacy, accessibility, budget, and release gates. J0-P01–18, ADR-001–010, A01–04, R01–14, and applicable approved specifications remain in force. No inherited obligation or fixture is waived, promoted, or closed by M03.1 acceptance.

**M01 actual-data status:** **HOLD remains active.** No actual-data execution or provider use is accepted or authorized.

**Git integration authorization:** the owner authorized staging and integration of only the reviewed 14 M03.1 files, the specified feature commit, fast-forward integration to `main` following M02 convention, and pushing the feature branch and integrated `main` to `origin`. This record documents authorization and acceptance; commit and integration hashes are reported after those operations. No other changes are within scope.

**Final acceptance status:** `M03_1_ACCEPTED_AND_INTEGRATED` is contingent on successful authorized Git integration and final ref/clean-tree verification. Acceptance does not authorize actual-data execution, production use, downstream event processing, customer onboarding, deployment, or public release.
