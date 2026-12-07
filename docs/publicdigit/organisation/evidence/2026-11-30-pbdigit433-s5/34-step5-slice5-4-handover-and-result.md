# 34: Step 5, slice 5.4 — the handover and the result (D-504)

## Scope and authority
- **D-504** (the Principal, 2026-12-07): GO for slice 5.4 only, within plan Rev 1.4.1 §C.1, §C.5, §G and §H 5.4.
  - **G-1:** `executed` carries no counts.
  - **G-2:** the handler unit test uses the real executor over fakes.
- **Baseline:** worktree `6e2fcaa1a` (slice 5.3 closed, D-503).
- **Risk tier:** `npm run engineering-path:classify` over the five paths printed **R2 (plan required (EP-01))**:
  - R2: the three Application files;
  - R0: the two tests.

  This is the same as the plan. No R3 path.
- **Engineering briefing:** `86cd8417aabc4083aff9ab7515619bcc` (outcome: briefing, exit 0; scope: `--package docs/knowledge/portal/packages/organisation.yaml`, the handler, `PreCheckResult`, `ImportExecutionResult` and the provider paths).
  - It supplied 30 critical Organisation items. None is an S-5 Step 5 decision; D-489 and D-491 govern.
  - EKS contribution record, unedited:
    > - **Contribution:** briefing `86cd8417aabc4083aff9ab7515619bcc` at repository commit `a8968210b824a38818f5b0f12db98eb74fc9fc2c`
    > - **Delivery status:** briefing (prepared and printed)
    > - **Scope:** context `organisation`; the four paths above
    > - **Supplied:** 30 critical item(s); 10 by reference; 11 verification reference(s)
    > - **Limitations:** 0 conflict(s) and 4 gap(s). Absent from the extract does not mean inapplicable.
    >
    > This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.
- Slices 5.5–5.6 NOT authorised.

## A. Files (full SHA-256)
| File | Change | sha256 |
|---|---|---|
| `app/Contexts/Organisation/Application/Import/ImportExecutionResult.php` | **new**: the Step 4 outcomes with `PreCheckResult`'s accessors, or `executed(run, state, ended)`; plus `interrupted` and `release` (S5G-3); no counts (G-1) | `37a992fe16542fe372b7a25128abf750f60711abdbfc52624468de38865bbca2` |
| `app/Contexts/Organisation/Application/Import/ExecuteAttestedImportHandler.php` | after a pass, `open(Running)` and `ImportRowExecutor::execute` in the same `underLock` closure; returns `ImportExecutionResult`; gains the executor as a constructor dependency | `483e823db77a0ad49d22f5e67f8d97fb626fd839014a7cc978a663bc27ea3af2` |
| `app/Contexts/Organisation/Application/Import/PreCheckResult.php` | a pass carries `stored`; the docblock's pass line (`:19-20` at baseline) corrected as §C.1 states; `passed()` gains the `StoredSubmission` | `d11682f9435377f8f8785742f2fe4ac50f427964cca22065ddfe499459f14deb` |
| `app/Contexts/Organisation/Application/Import/ImportRowExecutor.php` | **unchanged** | `550e5949623dd7860b3f44ffcd051609e72dd0dff61d9a9e18ce9f3e3aa4ae29` |
| `app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php` | **unchanged**: the container autowires the executor from the existing bindings | — |
| `tests/Unit/Contexts/Organisation/Import/ExecuteAttestedImportHandlerTest.php` | see §B | `5bb0d0f22b92ba7519c4a81b70d88b674fdd6326060891f92cf25be9d6409fe3` |
| `tests/Feature/Contexts/Organisation/Import/ExecuteAttestedImportPostgresTest.php` | see §B | `29a75480c036a7eeaeefcd25ad580c07491299a02d6b9f37cfd472b3ff3d16a1` |
| `developer_guide/organisation/12_…md` (part 4), `00_index.md` | guide | — |

## B. The test changes, against the plan's lists (§B, §C.1)
**Unit `ExecuteAttestedImportHandlerTest`:**
- **As listed:**
  - the import (`PreCheckResult` → `ImportExecutionResult`);
  - `handler()` builds the executor;
  - `assertRefusedAndRecorded(ImportExecutionResult …)`.
- **The two rewritten tests:**
  - `test_a_pass_reads_today_exactly_once_and_opens_one_running_run_before_the_executor` (was `…_opens_no_run`). It asserts `today` is read once and one `running` run is opened through `protect` with the command's inputs. One shared write log shows `interrupt → open:running → row:freeze → row:result → end:completed`, all protected.
  - `test_r42_5_the_date_check_is_given_the_c1_part_and_the_pass_carries_that_very_instance`. See the disclosure below.
- **Body unchanged:** `test_stale_runs_are_marked_first_and_reported`.
- **The other 16 Step 4 test bodies:** unchanged.
- **New tests (§G "Handler"):**
  - a lost lock at `open` → no run, no row, no S-3 or S-4 call; the lock is released;
  - the result carries the verified `release` (`Released`, and `NotHeld` passed on as it is, with the run state unchanged) and `interrupted`;
  - the executor uses the pass's `today` (the intent's recording date is 2026-11-25; one clock read) and C-1's citation;
  - a waiting row → `completed-with-waiting`.

**Disclosed, beyond the §B list (consequences of D-504 G-2):**
1. `setUp` gains three fields (the row store, the recorder, the People repository).
2. The double `Step4RunStore::end`, which threw "Step 4 never ends a run", now records the end and wins its compare-and-set. The real executor ends the run.
3. The double `Step4Lock` gains `releaseAnswer` (default `Released`), so that a hard-coded release is caught (fault H1).
4. New doubles in the file: `Step5RowStore`, `Step5Recorder` and `Step5NoHoldings`.
5. **R42-5 "that very instance" is no longer observable.**
   - With the real executor, the `AttestedPart` instance is not visible; what it sends is.
   - The rewritten test asserts that the run executed (the dates were checked against C-1's part, not the listed part's future day) and that the intent cites C-1's citation.
   - The handler passes `$pre->attested` directly (by reading, `ExecuteAttestedImportHandler.php`, `preCheckThenExecute`).

**PostgreSQL `ExecuteAttestedImportPostgresTest`:**
- **As listed:**
  - the import;
  - `execute(): ImportExecutionResult`;
  - `assertOneRefusedRun(ImportExecutionResult …)`;
  - the closure return types at `:159` and `:233`.
- **The two named tests:**
  - `test_an_attested_package_in_effect_passes_and_runs_to_completion` (renamed). It asserts one run, `completed`, with its inputs, and the rows' results: r-001 `recorded`, while the Held r-002 is not executed.
  - `test_a_stale_running_run_is_interrupted_first`. It keeps `interrupted = 1` and now expects `['interrupted', 'completed']`.
- **The other 11 test bodies:** unchanged.
- **New (§G "One end-to-end pass", "One waiting path"):**
  - **`test_end_to_end_an_attested_package_records_exactly_its_importable_rows_and_a_rerun_changes_nothing`:**
    - a package `synthetic-e2e-2026-11` of five rows, validated by the real `RegisterValidation`: Importable, Importable with a term already ended (S5V-12), projected-lapsed, Held (no number) and Refused (start after the reference date);
    - the result is `completed`;
    - exactly r-001…r-003 are `recorded`, have E, have R and have one membership each (3 and 3); the one given contact is on r-001;
    - a re-run is `completed`, and the person, reference, membership, fact and result counts are unchanged.
  - **`test_identity_unavailable_ends_completed_with_waiting_and_a_rerun_completes_it`:**
    - with `PersonReferences` bound to an unavailable `FakePersonReferences`, all three rows are `reference-pending`, with no R and no membership, and the run is `completed-with-waiting`;
    - after `forgetInstance`, so the production binding is back, a re-run completes them: three R, three memberships, runs `['completed-with-waiting', 'completed']`.
- **The report assertion is not here:** it belongs to slice 5.5 (S5R-9).

## C. RED, then GREEN
**Unit RED** (production code unchanged): `Tests: 23, Assertions: 41, Errors: 10, Failures: 3, Warnings: 2`.
- The 10 errors are `TypeError`s (`assertRefusedAndRecorded` was given a `PreCheckResult`) and `isExecuted()` undefined.
- The 3 failures:
  - no `ImportLockLost` at `open`, because no run was opened;
  - no intent sent;
  - state/ended `null`.
- All are for the right reason: no handover existed.

**PostgreSQL RED:** a temporary worktree at `6e2fcaa1a` with the new test file copied in, on the isolated harness: `Tests: 15, Assertions: 45, Errors: 15`.
- All 15 are the same `TypeError`: `execute()` must return `ImportExecutionResult`; `PreCheckResult` was returned.
- **Disclosed:** the return-type change masks the two new tests' own assertions, so their behavioural RED was not observed.
- The temporary worktree was removed.

**GREEN:**
- unit `OK (23 tests, 122 assertions)`;
- PostgreSQL file `Tests: 15, Assertions: 113, Deprecations: 1` (`suite.exit` 0).

## D. Planted faults (scratch copies of the handler, loaded through a scratch bootstrap; no repository file edited)
The unmodified scratch copy (`483e823d…`, the same as §A): `OK (23 tests, 122 assertions)`.

| # | Exact change (old → new) in `ExecuteAttestedImportHandler.php` | Hash of the mutated file | Killed by |
|---|---|---|---|
| H1 | `withLock($locked->interrupted, $locked->release)` → `withLock($locked->interrupted, \…\LockRelease::Released)` | `8738f9e4cfe6322d822faf14736d95be8a63b9417178d8314b1df3455ed596f1` | `test_the_executed_result_carries_the_verified_release_and_interrupted` |
| H2 | `$run = $this->lifecycle->open($lease, RunState::Running, null, $command->inputs);` → `$run = 'run-1';` | `83b8f818384db49ce4a81d27f75eb6cae79e35bdbc4f5af8f3d0b08de26f0ef0` | `…opens_one_running_run_before_the_executor`, `…lost_lock_at_open…` |
| H3 | `$today = $pre->today ?? throw …;` → `$t = $this->calendar->today($command->organisation); $today = CalendarDate::of((int) $t->year(), (int) $t->month(), (int) $t->day());` | `0bb99b19f30d3e77972f5d9b790dbdcbda928c2e509b8e04a53d66bdb0ebae33` | `…opens_one_running_run_before_the_executor`, `…given_the_pre_checks_today…` |
| H4 | `withLock($locked->interrupted, $locked->release)` → `withLock(0, $locked->release)` | `9878ee8e51a888af1170bfdd5fd674fb8ebe34bb8af7aadb806812b1a0f2c8ff` | `…carries_the_verified_release_and_interrupted`, `test_stale_runs_are_marked_first_and_reported` |

The production file before and after every fault: `483e823db77a0ad49d22f5e67f8d97fb626fd839014a7cc978a663bc27ea3af2` (S5G-8).

## E. Regression
- **Organisation unit suite:** `OK (690 tests, 4219 assertions)`. That is 686 before, plus 4 new handler tests.
- **Architecture:** `Tests: 489, Assertions: 2905, Errors: 72, Skipped: 1`, **0 failures**. The 72 are SQLSTATE 08006 (no connection): **not run, never "passed"**.
- **Organisation PostgreSQL directory** (`tests/Feature/Contexts/Organisation`, the pinned image `postgres:15@sha256:7da5d534…`): `Tests: 231, Assertions: 949, Deprecations: 1`, `suite.exit` 0. That is 229 before, plus 2.
  - **Order of events:** this run started before the extra release assertion was added to the unit test. That test file is not part of this directory.
- **`bootstrap/cache/services.php`:** rewritten by the test runs, restored with `git checkout` after them; not committed.

## F. Deviations and open points
- **D-504 G-1:** no counts in `executed` (§C.5's wording).
- **D-504 G-2:** the real executor in the handler test, with the consequences in §B, items 1–5.
- **Not run in this slice:** `MembershipAttestedRecordingCallerTest` and the other S5G-6 guards were not changed. The Architecture suite (0 failures) includes them.
- **The production lock wiring:** the handler's lifecycle and the executor's lifecycle are two autowired instances over the same session lock. The PostgreSQL runs exercise this.
- **Next:** the independent review of slice 5.4, then the Principal's decision. Slice 5.5 is not authorised.
