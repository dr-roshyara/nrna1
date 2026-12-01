# 12: Step 3.3 review follow-up: conditions S5S3-1 to S5S3-3 and observations S5S3-4 to S5S3-8 (D-461, D-462)

## 1. Scope and authority
- **D-461** (the Principal, 2026-12-01: "accept with conditions, fix S5S3-1 to S5S3-3 test-first now").
- **D-462** (the follow-up is extended to S5S3-4 to S5S3-8 and S5S3-10; S5S3-13 is kept documented).
- **Closes the findings of** `docs/publicdigit/architecture/reviews/2026-11-30-pbdigit433-s5-step3-3-independent-review.md` (`887bfe139`).
- **Branch:** `organisation/s5-thin-import-coordinator`, base `494fd4fcd`.
- **Ran on:** the isolated harness only (the PBDIGIT-324 guard line was printed on every run); synthetic data.
- **Not authorised:** Step 3.4, 3.5 and Steps 4 to 9; merge; push; deployment; production migration.
- **EKS:** no EKS input was received; no briefing was requested; no hook reminder.

## 2. Findings closed
| Finding | Change |
|---|---|
| S5S3-1 | `ImportRunStore::end(TenantId, string $package, string $run, …)`. The UPDATE is bound to `organisation_id`, **`package`**, `run_id` and `state = 'running'`. `ImportRunLifecycle::end` passes the lease's package. A mismatch changes nothing and answers `false` (the compare-and-set contract). |
| S5S3-2 | After the operation, `protect` requires `transactionLevel() === 1`. Otherwise it raises a `LogicException` ("must leave exactly its own transaction open") and `abandon` rolls back **every** level (`rollBack(0)`). |
| S5S3-3 | New PostgreSQL tests for an ownership proof that **throws** (a `beforeExecuting` hook) and for a **failed BEGIN** (a PDO whose `beginTransaction` throws). |
| S5S3-4 | `acquire` and `release` call `selectOne(…, false)`: the WRITE connection. |
| S5S3-5 | The proof requires `l.mode = 'ExclusiveLock'`. |
| S5S3-6, S5S3-7 | Guide 09 corrected: a live-server COMMIT refusal, a broken connection, an unknown COMMIT outcome and lock loss by session termination are now distinguished; the release outcome on the throwing path and the shared-session scope of `SessionEnded` are stated. Evidence 11's overstated "a failed commit … ends the session" is **corrected here, not rewritten there** (evidence is history). |
| S5S3-8 | The exact baseline failure names are in §8 below. |
| S5S3-10 | The file additions are in §9. |

## 3. RED (tests written first, against `494fd4fcd`'s code)
- **Command:** harness, `tests/Feature/Contexts/Organisation/Import/PostgresImportRunLockTest.php`.
- **Result:** `Tests: 26, Assertions: 88, Failures: 5`.
  1. `test_a_lease_of_one_package_cannot_end_a_running_run_of_another_package`: "pkg-1's lock ended pkg-2's run — Failed asserting that true is false".
  2. `test_an_operation_that_ends_the_protected_transaction_itself_is_refused`: "an operation that called commit() was reported as a protected success".
  3. `test_an_operation_that_leaves_a_nested_transaction_open_is_rolled_back_and_refused`: "… reported as a protected success".
  4. `test_the_lock_uses_the_write_connection_when_a_read_connection_exists`: "held by the WRITE backend — two arrays are not identical" (the lock sat on the reader).
  5. `test_a_shared_lock_on_the_key_is_not_ownership`: "a shared lock authorised a protected operation".
- **The two S5S3-3 tests passed at RED.** They add coverage of correct existing behaviour, so no RED was fabricated for them; they are proven by the planted faults P3a and P3b.
- **The S5S3-3 "check returns an invalid result" case is not testable on real PostgreSQL.** The proof is one `SELECT EXISTS(…)`, which always yields one boolean row. This limit is disclosed rather than faked.

## 4. GREEN
- **Import PostgreSQL directory:** `OK, but there were issues! Tests: 72, Assertions: 224, Deprecations: 1`.
- **Organisation unit:** `OK (411 tests, 811 assertions)`.

## 5. Planted faults (each reverted by copying back the GREEN file; final hashes: lock `768f705c17c3422e…`, run store `f76f1f74e2c8fd53…`; `grep PLANTED app/` → 0)
| Fault | Caught by (PostgreSQL unless stated; unit tests stayed green, as these faults are in adapters) |
|---|---|
| P1: `end` without the package condition | `test_a_lease_of_one_package_cannot_end_a_running_run_of_another_package` (1 failure) |
| P2: no transaction-level check | the "ends the transaction itself" and "nested left open" tests (2) |
| P2b: abandon rolls back one level only | the "nested left open" test (1) |
| P3a: an errored proof is assumed held | `test_an_errored_ownership_proof_is_lock_lost_and_nothing_runs` (1) |
| P3b: a failed BEGIN is ignored, the operation runs | `test_a_failed_begin_is_lock_lost_and_nothing_runs` (1) |
| P4: `acquire` on the read connection | `test_the_lock_uses_the_write_connection_when_a_read_connection_exists` (1) |
| P5: no `mode = 'ExclusiveLock'` | `test_a_shared_lock_on_the_key_is_not_ownership` (1) |

## 6. Regression
- **Organisation unit:** `OK (411 tests, 811 assertions)`. 0 failures, 0 errors, 0 skips.
- **Organisation PostgreSQL directory** (not in the default suite): `OK, but there were issues! Tests: 137, Assertions: 465, Deprecations: 1`. 0 failures, 0 errors, 0 skips.
- **Architecture suite (worktree):** `Tests: 469, Assertions: 2863, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`. **0 failures.** Classified per error block: **72 of 72 carry SQLSTATE[08006]** (no PostgreSQL outside the harness), 0 other.
- **Full default PostgreSQL suite** (harness, no path; one run): `FAILURES! Tests: 815, Assertions: 20199, Failures: 15, Deprecations: 1`. **0 errors, 0 skips.**

## 7. Baseline comparison (by name, not by count)
- **The 15 failure names of this run are identical to those of the Step 3.3 full run** (`494fd4fcd`, evidence 11) and to the 15 names the independent reviewer recorded in its own run (review §16). The comparison is a sorted-name diff: none added, none gone.
- **They match PBDIGIT-432's description and per-file counts:** 14 Platform routing tests that depend on test order, plus 1 timing test.
- **Evidence 11 showed, with the 3.3 code, that the 6 affected files run alone fail only the timing test** (`Tests: 43, Failures: 1`).
- **S5S3-13** (the reviewer's one Governance isolation-connection error) **did not occur in this run**: 0 errors. Its cause is still **not established**; this run's absence of it is not proof of a cause.

## 8. The PBDIGIT-432 baseline, by name (S5S3-8)
1. `Tests\Feature\Contexts\Membership\Organisational\PostgresGroupSizeBoundTest::test_c3_a_group_at_the_bound_applies_within_the_budget_and_one_more_is_refused` (timing budget)
2. `Tests\Feature\Contexts\Platform\MembershipThroughRoutingTest::test_t12_the_bound_slice1_behaviours_on_a_real_organisation_database`
3. `Tests\Feature\Contexts\Platform\MembershipThroughRoutingTest::test_t7_c2_is_complete_for_the_routed_organisation_inside_a_real_e2_job`
4. `Tests\Feature\Contexts\Platform\OrganisationEntryHttpTest::test_identity_unavailable_refuses_with_service_unavailable_and_keeps_the_selection`
5. `Tests\Feature\Contexts\Platform\OrganisationEntryHttpTest::test_t15_a_binding_revoked_after_selection_refuses_the_next_request_and_clears_the_selection`
6. `Tests\Feature\Contexts\Platform\OrganisationEntryHttpTest::test_t15_a_forged_session_value_is_refused`
7. `Tests\Feature\Contexts\Platform\OrganisationEntryHttpTest::test_t15_a_selection_of_an_organisation_not_bound_to_the_account_is_refused`
8. `Tests\Feature\Contexts\Platform\OrganisationEntryHttpTest::test_t1_each_request_sees_only_the_selected_organisation_and_switching_the_id_is_refused`
9. `Tests\Feature\Contexts\Platform\OrganisationEntryRealBindingsTest::test_t15_with_real_bindings_another_accounts_selection_and_a_forged_value_are_refused`
10. `Tests\Feature\Contexts\Platform\OrganisationEntryRealBindingsTest::test_t1_with_real_bindings_each_request_sees_only_the_selected_organisation`
11. `Tests\Feature\Contexts\Platform\OrganisationOutboxRelayTest::test_t6_central_and_organisation_relays_never_see_each_others_events`
12. `Tests\Feature\Contexts\Platform\OutageAndRecoveryTest::test_t11_a_raw_connection_refusal_during_entry_answers_service_unavailable_and_keeps_the_selection`
13. `Tests\Feature\Contexts\Platform\OutageAndRecoveryTest::test_t11_one_organisation_database_down_refuses_it_only_and_it_resumes`
14. `Tests\Feature\Contexts\Platform\OutageAndRecoveryTest::test_t11_with_the_registry_down_requests_and_jobs_are_refused_then_both_resume`
15. `Tests\Feature\Contexts\Platform\OutageAndRecoveryTest::test_t18_with_the_cluster_unreachable_every_organisation_is_refused_then_all_resume_freshly`

Anything outside this list is a new failure, not baseline.

## 9. File additions beyond plan §10's list (S5S3-10)
**Plan §10 names, for Step 3:** `Ports/{…, ImportLock}`, `PostgresSessionImportLock`, `RunState`, the store and the migration.

**Step 3.3 added the following,** all inside Organisation, in the plan's directories and tiers (Application R2, Infrastructure R1):
- **`ImportRunLifecycle`, `LockedRun`:** the §6.2 run guard and history in one place, so that every run write goes through `protect`.
- **`ImportLease`, `ImportLockLost`, `LockRelease`:** the `ImportLock` port's value, error and outcome types.
- **`ImportRunStore`, `ImportRunRecord`, `PostgresImportRunStore`, `RoutedImportRunStore`:** the §6.2 run history with compare-and-set (the routed wrapper follows S-3's pattern).
- **`FailureClassifier`, `FailureClass`, `SqlStateFailureClassifier`:** the §6.2 exception policy (D-460 F4). The SQLSTATE stays in Infrastructure.

**Status:** D-461 records them as within the plan's intent. This follow-up added **no new files**; it changed five existing ones and extended one test file.

## 10. Files changed by this follow-up
- `app/Contexts/Organisation/Application/Import/Ports/ImportRunStore.php`
- `app/Contexts/Organisation/Application/Import/ImportRunLifecycle.php`
- `app/Contexts/Organisation/Infrastructure/Import/PostgresImportRunStore.php`
- `app/Contexts/Organisation/Infrastructure/Import/RoutedImportRunStore.php`
- `app/Contexts/Organisation/Infrastructure/Import/PostgresSessionImportLock.php`
- `tests/Feature/Contexts/Organisation/Import/PostgresImportRunLockTest.php` (+7 tests)
- `tests/Unit/Contexts/Organisation/Import/ImportRunLifecycleTest.php` (the fake follows the port's new signature)
- `developer_guide/organisation/09_s5_step3_3_run_lock_and_lifecycle.md`, `00_index.md`
- this evidence and `SHA256SUMS`

## 11. Remaining limitations
- **Live-server COMMIT refusal:** the claim that "a COMMIT refused by a live server leaves the session and its lock alive" rests on the Laravel 12 source (the reviewer's reading); no test exercises it.
- **Not done here (not in D-462):** S5S3-11 (a looser classification pin) is optional and unchanged.
- **Not applicable:** S5S3-12 (the generated `bootstrap/cache/services.php`) is restored before the commit and never committed. S5S3-9 was already accepted under D-460 (a).
- **S5S3-13:** cause not established (§7).
- **Unchanged from evidence 11:**
  - the lock protects Organisation-database writes only; Membership's transaction is separate, and Step 5's frozen intent reconciles it;
  - the importer and the cited part are added in Step 4.
