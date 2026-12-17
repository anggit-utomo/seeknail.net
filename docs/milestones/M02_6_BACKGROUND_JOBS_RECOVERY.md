# M02.6 background jobs and recovery — implementation evidence

**Status:** `BLOCKED` — canonical ingestion, checkpoint, correction handoff, and work outcome now share a transaction; correction holds advance a durable ingestion-scope generation and fail closed on stale writes. Synthetic native scheduling/worker delivery, transport reconstruction, ack-failure replay, independent claim/scheduler/recovery races, and lease renewal now have runtime evidence. True process crash/forced-stop recovery, complete accounting/quarantine/workload-control evidence, and the out-of-scope downstream correction-impact/publication consumer remain unresolved. No workload is enabled by default. This is not production or release approval.
**Branch/base:** `feat/m02-6-background-jobs-recovery` / `191b7c321922ac4af4c322eda6c63a100bdc2a3b`.
**Scope:** Additive synthetic-only implementation. Approved specifications and their checksums were not changed.

## Static evidence

| Check | Result |
|---|---|
| PHP syntax check for application, migration, and test PHP files | PASS — `php -l` |
| Whitespace/error check | PASS — `git diff --check` |
| Approved-source checksum verification | PASS — `sha256sum -c docs/SHA256SUMS` |
| Application image | PASS — existing `seeknailnet-m021-stage-app:latest`, image ID `sha256:ccf48cd3dfcc0378367f1410b6f609d28d42c5e868233f2e84467b59a32521a6`; PHP 8.5.13, `pdo_pgsql`, Pest 5.4.0 |
| PostgreSQL image | PASS — pinned digest `sha256:cc9f4143a8d2fa8cf3749d0cb4d26ecf2d53a77a2ac807e9ebd67ae22426221a`; PostgreSQL 18.1 on aarch64 |
| Database isolation | PASS — fresh internal-only network, disposable `/var/lib/postgresql` tmpfs, no published port; app source mounted read-only and app storage tmpfs |
| Migrations | PASS — six migrations applied, all six rolled back, and all six reapplied on a fresh disposable PostgreSQL database after the final authority-table edit |
| Targeted correction transaction/containment suite | PASS — 3 tests / 72 assertions; synthetic handoff-trigger failure rolled back canonical heads, stale generation was rejected, unauthorized release was refused, authorized fixture release was idempotent |
| Full Pest suite | PASS — 123 tests / 723 assertions; one separate-database native-runtime fixture is skipped by default and run independently below |
| Marko database queue + worker runtime | PASS — enabled synthetic schedule occurrence traversed the native relay/queue/worker; deleted transport row was reconstructed, injected queue-ack failure left the row recoverable, successful retry and duplicate delivery produced one durable work attempt |
| Marko scheduler runtime | PASS — enabled `schedule:run` materialized the explicitly injected synthetic target; two independent PHP scheduler processes raced one occurrence and only one materialized it |
| Disposable DB/network cleanup | PASS — verification-only PostgreSQL container and internal network removed |
| Independent claim/recovery races and lease renewal | PASS — separate PHP processes/connections proved one claim winner and serialized safe expired-claim recovery; lease renewal is asserted before handler execution |
| Graceful/forced process shutdown and crash-around-commit | PARTIAL — native worker stop-after-current-job behavior is tested with injected process control; real CLI signal delivery, forced termination, and process crash/restart around handler commit remain NOT_RUN |
| Restore scenarios | NOT_RUN |
| Live provider requests, image pulls, dependency installs, development DB access | NOT_RUN |

Runtime evidence is synthetic-only. It does not establish live provider behavior, production safety, capacity, legal/rights readiness, or release acceptance. The implementation remains disabled by default; the scheduled target provider and default synthetic work catalog are empty, and unregistered work fails closed. A correction handoff and its ingestion-scope hold/generation advance are atomic with canonical state; authorized fixture evidence demonstrates hold release. No consumer applies event impact, advances dependent event generations, or enforces publication holds.

### Verification run history

- Initial app launch failed because the nested temporary cache mountpoint did not exist; retried with the app storage directory on tmpfs.
- Initial targeted suite failed before assertions because `app/operations/composer.json` was missing. Added the module manifest and reran successfully.
- A subsequent full-suite attempt exposed an overbroad table-count assertion after the real-worker test committed its fixture. Scoped the assertion to its logical key and reran; final full-suite result is 112 passed. The earlier failures are retained here rather than represented as passing runs.
- The first final-suite wrapper failed before Pest because host-shell redirection targeted container-only `/app/storage`; corrected to capture inside the container. The corrected earlier fresh-database run passed 117 tests / 669 assertions, then `schedule:run` executed both disabled commands.
- Repeated migration lifecycle on a separate fresh disposable PostgreSQL database: six applied, six reset/rolled back, six reapplied.
- After the correction transaction/hold/quarantine authorization changes, the full suite passed 118 tests / 703 assertions on a fresh internal-only PostgreSQL 18.1 disposable database; the container and network were removed by the run trap. PHP syntax checks, `git diff --check`, and approved-source checksum verification also passed. Migration rollback/reapply and enabled native scheduler/worker lifecycle were not rerun.
- The first expanded full-suite attempt failed because the opt-in native-runtime fixture committed its setup rows inside the shared suite database, contaminating later rollback-isolated tests. The runtime fixture is now explicitly opt-in and runs only against its own fresh disposable database; the subsequent full-suite run passed. Initial standalone migration command wrappers also failed on command-line quoting/autoload setup; the corrected isolated migration lifecycle passed.
- Latest verification on fresh internal-only PostgreSQL 18.1 disposable databases: six migrations applied/reset/reapplied; full Pest passed 123 tests / 723 assertions with one opt-in native-runtime fixture skipped; that fixture separately passed 1 test / 19 assertions with `M026_NATIVE_RUNTIME=1`; PHP syntax, `git diff --check`, and approved-source checksum checks passed. Containers and internal networks were removed by run traps. No provider calls, image pulls, dependency installs, development-database access, staging, commits, or deployment.

## Implemented surfaces and remaining limits

- Operations-owned durable work intents, outbox records, schedule occurrence claims, attempt records, claim lease tokens/generations, and bounded retry decisions.
- Consumer claims now revalidate the queued work generation while holding the intent row lock, preventing a stale queue message from claiming a newer generation between the initial read and claim.
- Marko database-queue transport job with one transport attempt; durable intent remains the work authority. Relay and reconciliation use bounded batches.
- Development defaults are represented in policy: three provider attempts, 5-second exponential backoff capped at 60 seconds, 15-second provider timeout, 300-second logical deadline, 60-second claims/ticks, 15-second renewal setting, one worker/dispatch, cohort size 10, and batches capped at 20.
- Market-data-owned checkpoint/gap and metadata-only quarantine persistence. Quarantine resolution and correction-hold release use explicit authorizer seams that reject by default. Canonical writes, checkpoint/gap/quarantine state, correction handoffs, hold/generation advance, and work outcome share one transaction in the synthetic worker path. Downstream event correction orchestration/publication fencing is not implemented or demonstrated.
- No new package dependency. All changes remain unstaged and uncommitted.

## Applicable fixture register

`NOT_RUN` means the fixture was not executed against the required isolated database and application image. Test code and static inspection are not fixture evidence.

| Fixture | Disposition | Evidence / remaining work |
|---|---|---|
| JOB-T01 | PARTIAL | Repeated ticks and a two-process independent scheduler race are runtime-tested; scheduler process crash/restart behavior is not tested. |
| JOB-T02 | PASS | Two separately booted PHP scheduler processes synchronize at a barrier against PostgreSQL; exactly one schedule claim and work intent result. |
| JOB-T04 | PARTIAL | `BackgroundJobsTest` verifies the configured catch-up cap and bounded materialization; broader downtime/reconciliation windows are not tested. |
| JOB-T07 | NOT_RUN | Schedule-version fencing needs runtime evidence. |
| JOB-T09 | PASS | `MarketDataIngestionTest`: correction-handoff trigger fault rolls back canonical heads; successful ingestion, checkpoint/handoff persistence, and work completion share the outer transaction. |
| JOB-T10 | PARTIAL | Atomic commit removes the canonical-without-handoff window; process-crash/restart replay and lost-commit-ack recovery are not fault-injected. |
| JOB-T11 | PARTIAL | Native runtime reconstructs a deleted queue row and acknowledges after handling; process death specifically between queue insertion and outbox acknowledgment remains untested. |
| JOB-T12 | PASS | Native worker queue-delete trigger injects ack failure after durable handling; expired transport reservation retries and duplicate delivery leaves one work attempt. This is not a process crash fixture. |
| JOB-T13 | PARTIAL | Separate PHP workers prove one PostgreSQL claim winner; replacement generation fences a stale token, and the consumer renews before handler entry. Real-time expiry under a live independent handler remains untested. |
| JOB-T14 | PARTIAL | Stale queued work generation is rejected at claim; stale ingestion-scope generation is rejected at canonical write. Independent competing-generation race remains untested. |
| JOB-T15 | PASS | Native runtime deletes the referenced transport row, reconstructs and relays a replacement from durable intent/outbox state, then completes the replacement delivery. |
| JOB-T16 | NOT_RUN | Database outage fail-closed behavior needs runtime evidence. |
| JOB-T17 | PARTIAL | Synthetic 429 integration persists `Retry-After`, defers without dispatch, then re-admits a distinct durable/quota attempt; broader shared-cooldown contention remains untested. |
| JOB-T18 | NOT_RUN | Incompatible payload quarantine/reconciliation is not executed. |
| JOB-T19 | PARTIAL | Native worker with injected termination control stops claiming after the current job; actual supervised CLI signal delivery is not executed. |
| JOB-T20 | NOT_RUN | Forced termination and in-flight attempt reconciliation are not executed. |
| JOB-T21 | NOT_RUN | Unknown quota-cap blocking through `QuotaControlledProvider` is not integrated or executed. |
| JOB-T23 | PARTIAL | Synthetic timeout integration retains quota consumption and routes the durable work/attempt to reconciliation without automatic retry; crash-after-dispatch recovery remains untested. |
| JOB-T25 | PARTIAL | Synthetic 429 integration persists `Retry-After` and proves quota re-admission on the next attempt; cross-work shared-cooldown contention remains untested. |
| JOB-T26 | PARTIAL | Retry policy deadline/`Retry-After` decisions and integrated deferral pass; wall-clock deadline expiry under a running worker remains untested. |
| JOB-T27 | NOT_RUN | Permanent invalid-input classification/retry prevention is not integrated or executed. |
| JOB-T32 | PARTIAL | Durable work-attempt and quota-attempt linkage is exercised across retry and ambiguous timeout; crash/replay across both boundaries remains untested. |
| JOB-T41 | PARTIAL | Ingestion correction scopes persist as bounded pending handoffs; dependent work creation and reevaluation are not implemented/verified. |
| JOB-T42 | PARTIAL | Correction commits atomically advance and hold ingestion-scope generation; no downstream event/publication consumer exists in M02.6, so publication fencing is not implemented/verified. |
| JOB-T43 | NOT_RUN | Invalidation followed by unavailable input is not implemented/verified. |
| JOB-T44 | NOT_RUN | Valid nonmatch/retraction lifecycle is outside this implementation. |
| JOB-T45 | NOT_RUN | Reinstatement lifecycle is outside this implementation. |
| JOB-T47 | NOT_RUN | Independent publication holds are not implemented/verified. |
| ING-T05 | NOT_RUN | Session-order/gap-ledger persistence test is absent. |
| ING-T06 | PARTIAL | Duplicate logical enqueue and repeated schedule ticks yield one work/claim per target; crash/replay across replicas is not tested. |
| ING-T07 | PASS | Correction-path PostgreSQL fault injection proves canonical heads roll back when durable handoff insertion fails; successful work completion commits with ingestion state. |
| ING-T08 | PARTIAL | Native queue relay/worker acknowledgement passes; crash between queue insert and outbox acknowledgement is not injected. |
| ING-T09 | PARTIAL | Canonical ingestion locks/validates current work claim and expected ingestion-scope generation; stale-scope behavior is tested, while an independent-worker stale-claim race at the write boundary remains untested. |
| ING-T11 | PARTIAL | Synthetic 429 retry/re-admission and timeout ambiguity exercise the shared durable work/quota-attempt lifecycle; crash/recovery behavior remains untested. |
| ING-T12 | PARTIAL | Durable metadata-only quarantine record passes; malformed provider-to-ingestion handoff is not connected. |
| ING-T16 | NOT_RUN | Event invalidation/publication consistency is outside this implementation. |
| ING-T19 | NOT_RUN | Restore reconciliation is outside this implementation. |
| ING-T24 | NOT_RUN | Frozen manifest and denominator semantics are outside this implementation. |
| ING-T25 | NOT_RUN | Correction dependency/re-evaluation is outside this implementation. |
| ING-T29 | NOT_RUN | Publication hold under correction is outside this implementation. |
| ING-T35 | NOT_RUN | Provider correction versus stale worker integration is not executed. |
| ING-T36 | NOT_RUN | Unknown quota/rights blocking through the work lifecycle is not integrated or executed. |
| DQ-T09 | PARTIAL | Quarantine metadata persists without payload columns; replay/conflicting-revision behavior remains separate. |
| DQ-T20 | NOT_RUN | Correction impact/evaluation is outside this implementation. |
| DQ-T21 | NOT_RUN | Stale worker plus active publication consistency is not executed. |
| DQ-T22 | PARTIAL | Disposable PostgreSQL test verifies no payload-named quarantine column and stores metadata only; license/security retention policy remains outside scope. |
| DQ-T23 | NOT_RUN | Backup restore and retraction non-resurrection are outside this implementation. |
| DQ-T35 | PARTIAL | Synthetic PostgreSQL test verifies correction handoff advances a held ingestion-scope generation and rejects stale canonical writes; downstream correction processing remains absent. |
| DQ-T36 | NOT_RUN | Unknown quota/rights/transfer blocking is not integrated or executed. |
| DB-T20 | PARTIAL | Native queue delivery is handled and acknowledged; post-commit duplicate replay is not injected. |
| DB-T21 | PARTIAL | Independent PostgreSQL claim race, stale-token fencing, and consumer renewal pass; live wall-clock expiry race remains untested. |
| DB-T49 | PASS | Native runtime reconstructs a missing transport row from durable intent/outbox state and consumes the replacement. |
| DB-T68 | NOT_RUN | Independent recovery authority is outside this implementation. |
| TEST-T31 | PASS | Duplicate logical enqueue and native duplicate transport delivery both leave one durable work attempt/effect. |
| TEST-T32 | PARTIAL | Ack-failure and duplicate-delivery recovery are fault-injected; process crash around handler commit and restart replay remain untested. |
| TEST-T33 | PARTIAL | Lease token fencing passes; stale work-generation commit is not exercised. |
| TEST-T85 | PARTIAL | Queue-ack failure after the durable outcome is fault-injected; process crash before/after commit and restart recovery remain untested. |
| TEST-T87 | PARTIAL | Enabled native scheduler command and worker execution pass in the pinned app image; independently supervised long-running process lifecycle is not tested. |
| TEST-T88 | PARTIAL | Native worker stops claiming after its current job under injected signal control; real CLI graceful drain/stop-claim is not tested. |
| TEST-T89 | PARTIAL | Stale work/lease generation fencing passes; forced process termination and in-flight recovery remain untested. |

Other source fixtures remain at their prior dispositions unless separately recorded; this document does not close QTA-T19 or ING-T27 limitations, M01/provider/legal/rights/security/capacity/release gates, or any prior M02.5 disposition.

## Required next verification

1. Add true process crash/restart fixtures around provider dispatch, handler commit, queue insertion, and acknowledgment; test real CLI graceful and forced shutdown under the supervisor contract.
2. Complete accounting-recovery authority, quarantine revalidation, optional-work suspension, mandatory-work protection, cohort pacing, and immutable-scope evidence before accepting workload-control requirements.
3. Keep the workload inert by default; the native-runtime fixture injects a bounded synthetic target only and is not an operational activation.
4. Do not promote unexecuted fixtures, alter approved specifications, access the development database, or make provider calls. Downstream correction/event calculation, lifecycle transitions, publication, and full manifests remain explicitly deferred and are not M02.6 blockers by themselves.
