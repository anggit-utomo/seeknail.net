# M02.5 quota targeted correction evidence

**Owner disposition:** M02.5 accepted within the authorized synthetic-only scope. This does not establish actual provider behavior, authorize production quota activation, promote incomplete fixtures, or close independent governance gates.
**Baseline:** `a5be550e4396f13ec5125e1e79a5659ed9870194`
**Pre-correction feature commit:** `aa4d31b75c6b80b4abc09a646ac7bc0f02096a04`
**Scope:** Targeted correction work on `feat/m02-5-quota-management`; no approved source document edited.

## Verification environment and result

- PostgreSQL image: `sha256:cc9f4143a8d2fa8cf3749d0cb4d26ecf2d53a77a2ac807e9ebd67ae22426221a`
- Server: `18.1 (Debian 18.1-1.pgdg12+2)`
- Database ran on an internal-only Docker network with disposable tmpfs storage. No image pull, dependency installation, live provider request, provider data, or credential was used.
- Additive quota migration: apply, rollback, and reapply completed.
- Full suite: `vendor/bin/pest --no-progress` — **99 passed, 580 assertions**.
- PHP syntax checks passed for changed PHP files; `git diff --check` and `sha256sum -c docs/SHA256SUMS` passed.

These are synthetic development results only. A `PASS` below records the named fixture's local behavior; it is not provider, legal, capacity, production, or release acceptance. `PARTIAL` means only the stated sub-case is evidenced. `NOT_RUN` is deliberately not promoted.

## QTA-T01–32 dispositions

| ID | Disposition | Local evidence / remaining scope |
|---|---|---|
| QTA-T01 | PASS | Period exhaustion denies admission and rolls back partial reservations. |
| QTA-T02 | PASS | `QuotaConcurrentAdmissionTest`: two independent connections compete for the final unit. |
| QTA-T03 | PASS | Failed applicable window leaves no partial reservation. |
| QTA-T04 | PASS | Pre-dispatch release requires evidence; subsequent authorization is fenced. |
| QTA-T05 | PASS | Timeout and ambiguous transport retain potential exposure. |
| QTA-T06 | PASS | Duplicate attempt and active logical-job replay do not create duplicate active dispatch. |
| QTA-T07 | PASS | Out-of-order provider remaining observations do not increase the conservative floor. |
| QTA-T08 | PASS | Absent/malformed observations remain distinct; unknown limits block dispatch. |
| QTA-T09 | PASS | Verified-uncapped synthetic windows remain subject to internal caps. |
| QTA-T10 | PASS | Daily and subscription reset crossings retain all plausible windows; late success stays uncertain pending authorized attribution evidence. |
| QTA-T11 | PARTIAL | Synthetic 429 is accounted and deferred without retry; valid `Retry-After` bounded wait/re-admission is not exercised. |
| QTA-T12 | NOT_RUN | Invalid `Retry-After`, deadline expiry, and bounded fallback are not verified. |
| QTA-T13 | NOT_RUN | Permanent provider plan/key error and retry-storm prevention are not verified. |
| QTA-T14 | PARTIAL | Protected reserve is unavailable to ordinary work; optional-work pressure suspension is not independently exercised. |
| QTA-T15 | NOT_RUN | Cohort pacing across both windows is not implemented/verified here. |
| QTA-T16 | NOT_RUN | User-read fan-out behavior is outside the targeted fixtures. |
| QTA-T17 | NOT_RUN | Rights/correction-driven cache invalidation is outside this quota correction. |
| QTA-T18 | PARTIAL | Synthetic storage outage fails closed before dispatch; restore/reconciliation reopening is not verified. |
| QTA-T19 | PARTIAL | External-consumption accounting exists; a full reconcile-or-block lifecycle is not verified by these targeted tests. |
| QTA-T20 | NOT_RUN | Cash ceiling forecasting and commitment escalation are not implemented/verified. |
| QTA-T21 | PASS | Existing ingestion fixtures verify partial coverage and unavailable labeling. |
| QTA-T22 | PARTIAL | All provider transport fixtures are mock-only; a synthetic load test is not run. |
| QTA-T23 | PARTIAL | Conservative remaining-floor behavior is tested; no inferred total/reset is asserted, but the complete observed-counter scenario is not separately exercised. |
| QTA-T24 | NOT_RUN | Unauthenticated quote response / authentication-bypass scenario is not exercised. |
| QTA-T25 | NOT_RUN | Disabled stats failure independence is outside the targeted fixtures. |
| QTA-T26 | NOT_RUN | B1 daily forecast and activation are disabled and not exercised. |
| QTA-T27 | NOT_RUN | Additional indicator-parameter forecasting/reapproval is not exercised. |
| QTA-T28 | NOT_RUN | Frozen-manifest behavior after optional-work suspension is not exercised. |
| QTA-T29 | NOT_RUN | Provider-indicator absence and prohibited fallback are outside this quota change. |
| QTA-T30 | NOT_RUN | Partial quote batches and per-symbol repair behavior are not exercised. |
| QTA-T31 | NOT_RUN | The approved 21-bar feasibility escalation scenario is not exercised. |
| QTA-T32 | NOT_RUN | Cash exposure and future AI-transfer authorization are outside the targeted scope. |

## ING-T10, ING-T11, ING-T27 dispositions

| ID | Disposition | Local evidence / remaining scope |
|---|---|---|
| ING-T10 | PASS | Independent-connection admission test proves no admission beyond the configured synthetic budget. |
| ING-T11 | PARTIAL | 429 deferral and ambiguous-timeout conservative accounting are tested; bounded retries/deadlines are not implemented or verified. |
| ING-T27 | PARTIAL | Unknown configured daily/period/rate limits block dispatch without a transport call; the exact observed-remaining-with-unknown-capacity sequence is not separately exercised. |

## Residual acceptance gates

- Owner acceptance covers the recorded synthetic implementation and migration evidence; this evidence does not establish production recovery or provider reconciliation behavior beyond the listed fixtures.
- `NOT_RUN` and `PARTIAL` obligations above remain open; no incomplete fixture is promoted.
- Provider limits, charge weights, reset semantics, rights, legal review, budget, and live-provider behavior remain unverified. No production quota activation or external release is authorized.
- Preserve H-J3-01–04 unresolved; PV-01–14 OPEN; DL-01–26 UNKNOWN; actual-data DP gates HOLD; M01 closure is limited to synthetic development; M01.3 remains paused at 4/50; provider completeness UNKNOWN; DQ-T17 qualification and durable quarantine obligations remain open.
- Owner authorized Git integration for the accepted M02.5 correction set. No deployment or M02.6 work is authorized by this acceptance.
