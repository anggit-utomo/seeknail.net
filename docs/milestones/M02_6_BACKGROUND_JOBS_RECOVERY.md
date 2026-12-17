# M02.6 background jobs and recovery — implementation evidence

**Status:** `READY_FOR_OWNER_ACCEPTANCE` — M02.6 RC-01 through RC-06 retain their synthetic PostgreSQL/runtime evidence for independent-process crashes before commit and after durable commit/before queue acknowledgment, expiry recovery and stale-worker fencing, independent quota-recovery authority, quarantine revalidation through normal ingestion, optional-work suspension and mandatory reserve, immutable workload scope, and bounded paced cohorts. The authorized CLI runtime correction enables PCNTL, adds a fail-closed worker launcher, and TEST-T88 / RR-C07 now passes with the installed Marko CLI entrypoint under Docker init: supervisor-delivered SIGTERM drained the in-flight item, stopped further claims, preserved one pending item for restart, and the restarted CLI completed the remaining item without duplicate canonical effects. No workload is enabled by default. QTA-T19, ING-T27, restore drills, downstream event-processing obligations, and independent governance/release gates remain open and unchanged. This is owner-acceptance readiness only, not owner acceptance, production approval, or release approval.
**Branch/base:** `feat/m02-6-background-jobs-recovery` / `191b7c321922ac4af4c322eda6c63a100bdc2a3b`.
**Scope:** Additive synthetic-only implementation. Approved specifications and their checksums were not changed.

## Static evidence

| Check | Result |
|---|---|
| PHP syntax check for application, migration, and test PHP files | PASS — `php -l` |
| Whitespace/error check | PASS — `git diff --check` |
| Approved-source checksum verification | PASS — `sha256sum -c docs/SHA256SUMS` |
| Application images | PASS — previous `seeknailnet-m021-stage-app:latest` image ID `sha256:ccf48cd3dfcc0378367f1410b6f609d28d42c5e868233f2e84467b59a32521a6` preserved. Distinct local candidate `seeknailnet-m026-pcntl-candidate:local`, image ID `sha256:e8c19d54ad68c4c442c2f37880e743f4f2ca065ea7e78afc6a63890654b80b50`; PHP CLI 8.5.13, `pdo_pgsql`, `pcntl`, Pest 5.4.0 |
| PHP worker runtime | PASS — PCNTL compiled from PHP source bundled in the exact pinned PHP base; candidate confirms `pcntl_async_signals`, `pcntl_signal`, and `pcntl_alarm`. `bin/require-pcntl.php` refuses a `php -n` process with exit 78; `bin/marko-worker` checks capability then `exec`s `vendor/bin/marko queue:work`. |
| Local image build boundary | PASS — all builds were run with `--network=none`. The checked-in Dockerfile's existing apt layer could not be rebuilt because the pinned base had no Debian apt indexes/packages cached (`libpq-dev`, `libpq5`, `libssl-dev`); no network was enabled. Built the distinct candidate offline by compiling PCNTL from the pinned base's bundled PHP source and layering the resulting ABI-matched extension into the already-built application image, preserving its existing PostgreSQL extension and dependencies. No pull or dependency download. |
| PostgreSQL image | PASS — pinned digest `sha256:cc9f4143a8d2fa8cf3749d0cb4d26ecf2d53a77a2ac807e9ebd67ae22426221a`; PostgreSQL 18.1 on aarch64 |
| Database isolation | PASS — fresh internal-only network, disposable `/var/lib/postgresql` tmpfs, no published port; app source mounted read-only and app storage tmpfs |
| Migrations | PASS — six migrations applied, all six rolled back, and all six reapplied on a fresh disposable PostgreSQL database after the final authority-table edit |
| Targeted correction transaction/containment suite | PASS — 3 tests / 72 assertions; synthetic handoff-trigger failure rolled back canonical heads, stale generation was rejected, unauthorized release was refused, authorized fixture release was idempotent |
| Full Pest suite | PASS — 128 tests / 784 assertions; one separate-database native-runtime fixture is skipped by default and run independently below |
| Marko database queue + worker runtime | PASS — enabled synthetic schedule occurrence traversed the native relay/queue/worker; deleted transport row was reconstructed, injected queue-ack failure left the row recoverable, successful retry and duplicate delivery produced one durable work attempt |
| Marko scheduler runtime | PASS — enabled `schedule:run` materialized the explicitly injected synthetic target; two independent PHP scheduler processes raced one occurrence and only one materialized it |
| Disposable DB/network cleanup | PASS — verification-only PostgreSQL container and internal network removed |
| Independent claim/recovery races and lease renewal | PASS — separate PHP processes/connections proved one claim winner and serialized safe expired-claim recovery; lease renewal is asserted before handler execution |
| Process crash, forced termination, and restart recovery | PASS — separate PHP child processes were SIGKILLed with an open uncommitted PostgreSQL effect transaction and after a durable handler commit but before native queue acknowledgment; PostgreSQL rollback, expired-lease reconciliation, attempt/deadline preservation, stale-token fencing, transport redelivery, and completed-work replay were asserted |
| Supervisor-driven CLI graceful drain (TEST-T88 / RR-C07) | PASS — actual process tree was Docker init supervising `/app/bin/marko-worker`, which `exec`ed `php /app/vendor/bin/marko queue:work --queue=default --sleep=0 --timeout=45`. With the first item held at a deterministic barrier and a second eligible item queued, supervisor `docker kill --signal=SIGTERM` was followed by barrier release; worker exited 0, signal-to-exit 174,921,583 ns (0.175 s), below the existing 45-second development worker timeout. Durable evidence: first item completed/settled, exactly one work and confirmed quota attempt, second remained pending, one transport row remained, 21 canonical revisions/heads and 21 resolved gaps, checkpoint through 2037-03-21, zero correction handoffs (not applicable to this initial ingestion), quota consumed 4/potential 0. Restarted installed CLI with `--max-jobs=1`: remaining item completed once, two total settled work attempts and confirmed quota attempts, quota consumed 8/potential 0, transport rows 0, still 21 revisions/heads and no duplicate canonical effects. |
| Worker/scheduler compatibility | PASS — `vendor/bin/marko list` and worker `--help` ran from the candidate; existing application/module discovery resolved. The opt-in native scheduler/queue-worker integration passed separately below. |
| Runtime capability guard | PASS — `php -n bin/require-pcntl.php` exited 78 with an explicit missing-PCNTL error; normal candidate CLI reported PHP 8.5.13 and all required PCNTL functions. |
| Accounting recovery authority | PASS — storage-only resolution remains uncertain and retains potential quota exposure; only exact independently supplied synthetic evidence can resolve the matching attempt/windows |
| Quarantine revalidation | PASS — invalid input remains noncanonical; resolution without a canonical revision is refused; valid evidence must bind the same instrument/session/provider operation/symbol/timeframe/mapping/normalization/rights scope, pass current rights and hold checks, and reference a normally ingested valid completed revision |
| Workload protection and cohort pacing | PASS — optional scopes suspend/resume durably, yield the configured mandatory reserve, reject frozen-scope mutation, and materialize no more than the configured cohort size at the configured interval |
| Restore scenarios | NOT_RUN — database backup/restore drills remain outside this milestone evidence |
| Live provider requests, image pulls, dependency installs, development DB access | NOT_RUN |

Runtime evidence is synthetic-only. It does not establish live provider behavior, production safety, capacity, legal/rights readiness, or release acceptance. The implementation remains disabled by default; the scheduled target provider and default synthetic work catalog are empty, and unregistered work fails closed. A correction handoff and its ingestion-scope hold/generation advance are atomic with canonical state; authorized fixture evidence demonstrates hold release. No consumer applies event impact, advances dependent event generations, or enforces publication holds. Downstream event recalculation, lifecycle transitions, publication, and full-manifest work remain deferred and are not M02.6 blockers.

### Verification run history

- Initial app launch failed because the nested temporary cache mountpoint did not exist; retried with the app storage directory on tmpfs.
- Initial targeted suite failed before assertions because `app/operations/composer.json` was missing. Added the module manifest and reran successfully.
- A subsequent full-suite attempt exposed an overbroad table-count assertion after the real-worker test committed its fixture. Scoped the assertion to its logical key and reran; final full-suite result is 112 passed. The earlier failures are retained here rather than represented as passing runs.
- The first final-suite wrapper failed before Pest because host-shell redirection targeted container-only `/app/storage`; corrected to capture inside the container. The corrected earlier fresh-database run passed 117 tests / 669 assertions, then `schedule:run` executed both disabled commands.
- Repeated migration lifecycle on a separate fresh disposable PostgreSQL database: six applied, six reset/rolled back, six reapplied.
- After the correction transaction/hold/quarantine authorization changes, the full suite passed 118 tests / 703 assertions on a fresh internal-only PostgreSQL 18.1 disposable database; the container and network were removed by the run trap. PHP syntax checks, `git diff --check`, and approved-source checksum verification also passed. Migration rollback/reapply and enabled native scheduler/worker lifecycle were not rerun.
- The first expanded full-suite attempt failed because the opt-in native-runtime fixture committed its setup rows inside the shared suite database, contaminating later rollback-isolated tests. The runtime fixture is now explicitly opt-in and runs only against its own fresh disposable database; the subsequent full-suite run passed. Initial standalone migration command wrappers also failed on command-line quoting/autoload setup; the corrected isolated migration lifecycle passed.
- Earlier verification on fresh internal-only PostgreSQL 18.1 disposable databases: six migrations applied/reset/reapplied; full Pest passed 123 tests / 723 assertions with one opt-in native-runtime fixture skipped; that fixture separately passed 1 test / 19 assertions with `M026_NATIVE_RUNTIME=1`. Later RC-specific verification is recorded below.
- RC-01–RC-06 verification: targeted crash/recovery, accounting-authority, quarantine-revalidation, and workload-protection tests passed 4 tests / 57 assertions. Full fresh-database Pest passed 127 tests / 780 assertions with one opt-in fixture skipped; the separate enabled native scheduler/worker fixture passed 1 test / 19 assertions. Six migrations applied, rolled back, and reapplied on a fresh disposable PostgreSQL 18.1 database. PHP syntax, `git diff --check`, and approved-source checksum verification passed. A first full run exposed committed crash-fixture rows leaking into later outbox tests; cleanup was added and the full suite rerun successfully. All containers/networks were removed. No provider calls, pulls, installs, development-database access, staging, commits, or deployment.
- Runtime correction: inspected the exact PHP 8.5.13 pinned base and Marko 0.16.1 `PcntlProcessControl`; `isSupported()` requires `pcntl_async_signals`, `pcntl_signal`, and `pcntl_alarm`, and Marko otherwise warns then runs without graceful signal handling/job alarms. The pinned base and bundled `/usr/src/php.tar.xz` plus compiler toolchain were local. A first `docker buildx build --network=none` of the regular Dockerfile stopped at its pre-existing apt layer because apt indexes and exact `libpq-dev`, `libpq5`, and `libssl-dev` packages were not cached; network remained disabled. The distinct candidate was then built offline using the pinned PHP image as the PCNTL build stage and the preserved prior application image as the runtime stage, copying only ABI-matched `pcntl.so`; no pulls, downloads, PHP/Marko/PostgreSQL/Composer upgrades, or unrelated installs. The regular Dockerfile now enables PCNTL from bundled PHP source on normal builds. The candidate ID and previous-image ID are recorded in Static evidence above.
- Initial temporary supervisor harness did not reach the barrier because a lower-priority test-module binding could not override the application module binding; changed only the isolated fixture seam to install synthetic services from its boot callback. No acceptance evidence was attributed to that failed harness attempt.
- TEST-T88 / RR-C07 supervisor-driven graceful-stop verification: fresh internal-only network, pinned PostgreSQL 18.1 disposable tmpfs database, read-only app source, temporary synthetic-only module/catalog and barrier, no published DB port. Two eligible work items traversed durable intents/outbox/native queue. The first actual Marko CLI worker process was supervised by Docker init (`docker top` confirmed the child command `php /app/vendor/marko/marko queue:work ...` via the installed CLI entrypoint); `docker kill --signal=SIGTERM` was issued while the handler was held at the barrier. In one host monotonic-clock measurement, supervisor signal command elapsed 40,422,084 ns; signal-to-worker/container exit was 174,921,583 ns (0.174921583 s), exit status 0. After release, the first intent was completed and transport-acknowledged, while the second stayed pending with its transport row present. Canonical revisions/heads stayed at 21, all 21 expected gaps were resolved, checkpoint high-water was 2037-03-21, no correction handoff was expected for the initial ingestion, and quota exposure was consumed=4/potential=0. The restarted actual CLI completed only the remaining item; final counts were 2 settled work attempts, 2 confirmed quota attempts, consumed=8/potential=0, 21 canonical revisions/heads, 21 resolved gaps, checkpoint unchanged, no correction handoffs, and zero transport rows. This demonstrates no extra claim and no duplicate canonical effects. No application schema changes; migrations were applied to this fresh disposable DB, so rollback/reapply lifecycle was not repeated.
- Candidate CLI/runtime verification: PHP 8.5.13; ext-pcntl loaded; `pcntl_async_signals`, `pcntl_signal`, `pcntl_alarm` available. Installed `vendor/bin/marko list` and `bin/marko-worker --help` succeeded; the application and temporary module discovery resolved in the supervised test. The negative `php -n` guard test returned 78. Existing Marko native scheduler/worker integration passed 1 test / 19 assertions on a separate fresh disposable PostgreSQL database.
- Relevant crash/recovery regression on the candidate: actual before-commit and after-commit/before-ack process-crash test passed 1 test / 21 assertions on a separate fresh disposable PostgreSQL database.
- Final full candidate-image Pest regression: 128 passed / 784 assertions, one opt-in native-runtime test skipped by default. The new capability-guard test passed; DI/module discovery tests passed. All disposable containers and internal networks were removed.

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
| JOB-T11 | PARTIAL | Native runtime reconstructs a deleted queue row and acknowledges after handling; actual post-handler process death before native acknowledgment is now tested, while queue-insertion/outbox-ack process death remains separate. |
| JOB-T12 | PASS | Native worker queue-delete trigger injects ack failure after durable handling; expired transport reservation retries and duplicate delivery leaves one work attempt. Actual worker process death after commit/before ack also recovers and replays without duplicate effects. |
| JOB-T13 | PARTIAL | Separate PHP workers prove one PostgreSQL claim winner; replacement generation fences a stale token, the consumer renews before handler entry, and an actually killed worker's expired lease is reconciled. Real-time expiry under a live independent handler remains untested. |
| JOB-T14 | PARTIAL | Stale queued work generation is rejected at claim; stale ingestion-scope generation is rejected at canonical write. Independent competing-generation race remains untested. |
| JOB-T15 | PASS | Native runtime deletes the referenced transport row, reconstructs and relays a replacement from durable intent/outbox state, then completes the replacement delivery. |
| JOB-T16 | NOT_RUN | Database outage fail-closed behavior needs runtime evidence. |
| JOB-T17 | PARTIAL | Synthetic 429 integration persists `Retry-After`, defers without dispatch, then re-admits a distinct durable/quota attempt; broader shared-cooldown contention remains untested. |
| JOB-T18 | NOT_RUN | Incompatible payload quarantine/reconciliation is not executed. |
| JOB-T19 | PASS | Native worker stops claiming after the current job under both the injected unit seam and actual supervisor-driven installed-CLI SIGTERM; current durable outcome and transport acknowledgment commit before exit. |
| JOB-T20 | PASS | Separate PHP process is SIGKILLed with an open synthetic effect transaction and dispatched attempt; PostgreSQL rolls back uncommitted state, preserves attempt/deadline, routes expiry to reconciliation, and fences stale completion. |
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
| DB-T68 | PASS | Storage-only uncertain-charge resolution is refused and retains potential exposure; exact independent synthetic evidence for the bound account/attempt/windows is required before release. |
| TEST-T31 | PASS | Duplicate logical enqueue and native duplicate transport delivery both leave one durable work attempt/effect. |
| TEST-T32 | PASS | Ack-failure and duplicate-delivery recovery are fault-injected; actual process crash after handler commit/before acknowledgment and restart replay preserve exactly one durable outcome. |
| TEST-T33 | PARTIAL | Lease token fencing passes; stale work-generation commit is not exercised. |
| TEST-T85 | PASS | Actual separate-process crash before commit (including database rollback) and after commit/before native queue acknowledgment; expiry reconciliation, preserved attempt/deadline, stale fencing, redelivery, and completed outcome replay are asserted. |
| TEST-T87 | PARTIAL | Enabled native scheduler command and worker execution pass in the pinned app image; independently supervised long-running process lifecycle is not tested. |
| TEST-T88 | PASS | Actual installed `vendor/bin/marko queue:work` runs under Docker init with PCNTL. SIGTERM at the deterministic in-flight barrier exits 0 after 0.175 s; one item is durably completed/acknowledged, the second remains pending until restart, then completes once. Durable checkpoint, canonical state, quota, queue acknowledgment, and no-duplicate assertions pass. |
| TEST-T89 | PARTIAL | Stale work/lease generation fencing passes; forced process termination and in-flight recovery remain untested. |

Other source fixtures remain at their prior dispositions unless separately recorded; this document does not close QTA-T19 or ING-T27 limitations, M01/provider/legal/rights/security/capacity/release gates, or any prior M02.5 disposition.

## Required next verification

1. Owner review the RC-01–RC-06 and TEST-T88 / RR-C07 evidence and changed implementation. Database restore drills, QTA-T19, ING-T27, downstream event-processing obligations, and independent governance/release gates remain open and are not closed by this runtime evidence.
2. Keep the workload inert by default; the native-runtime fixture injects a bounded synthetic target only and is not an operational activation.
3. Do not promote unexecuted fixtures, alter approved specifications, access the development database, or make provider calls. Downstream correction/event calculation, lifecycle transitions, publication, and full manifests remain explicitly deferred and are not M02.6 blockers by themselves.
