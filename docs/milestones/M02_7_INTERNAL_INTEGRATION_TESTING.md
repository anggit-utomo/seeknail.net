# M02.7 internal integration testing — implementation evidence

**Status:** `READY_FOR_OWNER_ACCEPTANCE` — AC-01–AC-12 are supported by the executed synthetic integration, focused negative cases, applicable regressions, and runtime checks recorded below. This is owner-acceptance readiness only; it is not owner acceptance, production approval, or release approval.

**Branch/base:** `feat/m02-7-internal-integration-testing` / `71805d4184e9dae187a22fb472d3a9bc5a364e9d`.

**Scope:** Synthetic-only integration verification and one focused fail-closed correction. Historical proposed metadata in `M02_DEVELOPMENT_PLAN_v0.1.0.md` is unchanged. Approved specifications and their checksums are unchanged.

## Acceptance evidence

The contract's AC labels are retained as AC-01–AC-12; no historical test-fixture IDs or dispositions are created or promoted here.

| Requirement | Executed evidence | Result |
|---|---|---|
| AC-01 — safe, empty-by-default workload boundary | Existing module defaults remain empty/inert. Runtime test injected one fictional target through the isolated fixture only; production configuration and catalogs were not enabled. | PASS |
| AC-02 — due scheduled work materializes once | Installed `marko schedule:run` materialized one work item; a repeated run materialized zero additional items. Verifier found one durable schedule claim. | PASS |
| AC-03 — schedule, intent, and generation remain linked | Pre-worker verifier asserted the claim's work ID and generation match the single pending durable intent. | PASS |
| AC-04 — outbox delivery reaches the native database queue | Installed scheduler relay delivered one outbox record and one queue row. Pre-worker state had one pending intent, one delivered outbox record, and one transport row. | PASS |
| AC-05 — unsupported current authority fails before external-attempt creation | Focused PostgreSQL tests rejected unknown identity, incompatible calendar, expired rights, and stale execution authority. A durable unknown-identity work item failed with `SYNTHETIC_SCOPE_NOT_AUTHORIZED` and zero work attempts, quota attempts, or candle revisions. | PASS |
| AC-06 — quota-controlled synthetic execution is accounted | Runtime worker completed one external attempt; one work attempt linked to one confirmed quota attempt. Quota outcome was consumed `4`, potential `0`, response status `200`. | PASS |
| AC-07 — authorized registry, provenance, and source values reach canonical storage | Runtime verifier checked active/supported instrument, verified `synthetic-map-v1` mapping, synthetic-only rights, 21 calendar sessions and eligible sessions, and verified provenance. Persisted decimal lexemes remained exact (`10.00000000000000000001`, `12.00000000000000000002`, `9.00000000000000000001`, `11.00000000000000000001`); zero volume remained `0`. | PASS |
| AC-08 — ingestion state is durable and complete for the fixture | Verifier found 21 canonical revisions and heads, 21 resolved gaps, and checkpoint high-water `2037-03-21`. | PASS |
| AC-09 — queue-ack failure does not erase committed work | A PostgreSQL trigger injected a queue-delete/acknowledgment failure after handling. The installed worker exited `1`; the intent remained completed with one settled work attempt, canonical data and quota accounting intact, and the queue transport row still present. | PASS |
| AC-10 — restart redelivery is idempotent | After removing the fault and expiring the transport reservation, a restarted installed worker acknowledged the duplicate delivery. Final state retained one work attempt, one quota attempt, 21 revisions/heads, 21 resolved gaps, and zero queue rows. | PASS |
| AC-11 — stale observations do not become ready | Focused test persisted the valid synthetic values while classifying stale evidence as `STALE` and readiness as `UNAVAILABLE`. The same stale evidence is rejected by the worker pre-dispatch authorization check. | PASS |
| AC-12 — isolated runtime, cleanup, and scope boundaries | Candidate and pinned PostgreSQL ran on internal-only Docker networks with disposable PostgreSQL tmpfs, no published DB port, read-only app source, and scoped temporary writable storage. No live provider calls, pulls, installs, development-DB access, commits, deployment, or release actions occurred. Containers, networks, and temporary fixture mounts were removed. | PASS |

## Verification environment and results

| Check | Result |
|---|---|
| Baseline identity | PASS — `main`, `origin/main`, and initial `HEAD` matched `71805d4184e9dae187a22fb472d3a9bc5a364e9d`. Work was performed on the requested feature branch. |
| App image | PASS — synthetic candidate `seeknailnet-m026-pcntl-candidate:local`, image `sha256:e8c19d54ad68c4c442c2f37880e743f4f2ca065ea7e78afc6a63890654b80b50`, arm64. Prior app image `sha256:ccf48cd3dfcc0378367f1410b6f609d28d42c5e868233f2e84467b59a32521a` remained present and unchanged. |
| Runtime | PASS — PHP `8.5.13`; `pcntl`, `pcntl_async_signals`, `pcntl_signal`, and `pcntl_alarm` available in the candidate. |
| PostgreSQL | PASS — pinned image `sha256:cc9f4143a8d2fa8cf3749d0cb4d26ecf2d53a77a2ac807e9ebd67ae22426221a`; PostgreSQL `18.1 (Debian 18.1-1.pgdg12+2)`, arm64. |
| Focused authorization and freshness tests | PASS — 3 tests / 15 assertions. |
| Full Pest suite | PASS — 131 passed / 799 assertions; one opt-in native-runtime fixture skipped by default. |
| Native scheduler/worker regression | PASS — isolated `M026_NATIVE_RUNTIME=1` test, 1 test / 19 assertions. |
| Installed-CLI end-to-end scenario | PASS — `marko schedule:run`, durable outbox relay, actual `marko queue:work`, injected post-commit queue-ack failure, verifier before worker / after failure / after restart. One occurrence, one durable work attempt, one quota attempt, and one canonical 21-session result. |
| Migration lifecycle | PASS — all six migrations applied, reset/rolled back, and reapplied on a fresh disposable database. |
| Static checks | PASS — PHP syntax checks across `app`, `database`, `tests`, `bin`, and `config`; `git diff --check`; `shasum -a 256 -c docs/SHA256SUMS`. |
| Command/DI discovery | PASS — installed `vendor/bin/marko list` and queue-worker help resolved the application commands and options. Full Pest DI/module-discovery tests also passed. |
| Secret scan | PASS — no credential-pattern matches in the new verifier fixture; only fictional fixture data and synthetic-only disposable DB credentials were used. |
| Resource cleanup | PASS — M02.7 disposable containers, networks, and temporary fixture directories removed; no `m027-*` Docker resources remained at final check. |

The end-to-end verifier captured exact per-phase state. Before worker execution: one claim, one pending intent, one queue row, and no attempts or canonical rows. After injected acknowledgment failure: completed intent `INGESTION_ACCEPTED`, one settled work attempt, one confirmed quota attempt, consumed `4` / potential `0`, 21 revisions/heads, 21 resolved gaps, checkpoint `2037-03-21`, and one recoverable queue row. After restart: the same durable effects and zero queue rows.

Two initial verifier iterations exposed incorrect column assumptions in the test harness (`http_status` versus `response_status`, then ordering revisions through a session join). The harness queries were corrected; the final isolated run above passed. These were test-harness query errors, not application or migration failures.

## Residual obligations — unchanged

- QTA-T19 and ING-T27 remain open at their previously recorded dispositions; this work does not claim full provider-consumption reconciliation or unknown-capacity sequence coverage.
- Restore drills, standard Docker build reproducibility, capacity/soak evidence, and downstream event processing/publication remain open or deferred as previously recorded.
- Provider behavior, rights/legal review, security/privacy/accessibility review, and independent governance/release gates remain outside this synthetic integration evidence.
- The accepted M02.6 recovery obligations and 60-row register remain unchanged. No downstream event recalculation, lifecycle transition, publication, or M03 work is included.
- The candidate image is synthetic verification evidence only. No default workload activation or production use is authorized.

## Change and execution boundary

During synthetic verification, no live provider request, external release, development-database access, dependency installation, or image pull was performed. Git integration is limited to the owner's explicit authorization for the verified M02.7 change set; no deployment or unrelated Git operation is authorized.
