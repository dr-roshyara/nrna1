# 53: Step 8, slice 8.3 — planted faults, R82-6, regression, close-out (D-527, D-528)

## Scope and authority
- **D-527** (the Principal, 2026-12-09, "GO for S-5 slice 8.3"; main tree `fed0b80b1`): plan Rev 2.1 §C.3 items 4–7, plus R82-6 (D-526 (3)).
- **D-528** (the Principal; main tree `3337c6263`): after Session A's stop-and-report on F83-P1, one S-3 People test was added.
- **No production file changed.** The executor stays `154a0d33…cbf0`.
- **Baseline:** worktree `626033fb7`.

## A. Files
| File | Change | sha256 |
|---|---|---|
| `tests/Feature/Contexts/Organisation/Import/ImportRecoveryPostgresTest.php` | the R82-6 test (+ imports `OutcomeKind`, `RowOutcome`) | `404ada070f34c94961347b3b6690de5260ce5bc5fceb71b3e8cabaebf932dedb` |
| `tests/Unit/Contexts/Organisation/People/Application/RecordPersonHandlerTest.php` | D-528: `test_a_replay_with_another_contact_leaves_the_stored_contact_unchanged` (2 data sets) | `3f076071ba768a61541e657c8edc3a02d17f3d6c8178fc3a0d6cfd249b3f132c` |
| `developer_guide/organisation/13_…md` part 8, `00_index.md` | the guide | — |
| evidence 54 | the Step 9 readiness matrix | — |

## B. R82-6 (D-526 (3)): a mapped reason through the real CHECK
- **The test:** `test_a_shape_refusal_at_re_validation_is_stored_through_the_real_check_with_the_mapped_reason_r82_6`.
  - A coherent snapshot (`ImportStore::save` checks fingerprint coherence, not validation) declares r-001 Importable. `RegisterValidation` refuses r-001 with `invalid-shape:startDate`.
  - The attestation is seeded, and the import executes through the container-resolved handler.
  - **Asserted:**
    - `executed` / `Completed`;
    - the stored row is `changed-since-attestation` / `invalid-shape-start-date`;
    - no intent;
    - the constraint `org_import_row_results_reason` reads `^[a-z][a-z0-9_-]{0,63}$`.
- **Run** (the harness, the pinned image): `ImportRecoveryPostgresTest` `Tests: 11, Assertions: 99`, `suite.exit` 0.
- **Proof by fault:** none was planted in this slice for R82-6's production path. The mapping's faults are F82-1 … F82-6 (evidence 51), on the unit double's copy of the CHECK.
- **Observation (not a defect), recorded for Step 9:**
  - The submission handler builds V with `RegisterValidation::validate(P, holdings)`.
  - Every shape reason depends only on the row, so a shape refusal cannot newly appear at re-validation through the submission path.
  - Of the 11 reasons, only `number-already-held` depends on holdings.
  - So R5X-5 is reachable through the store port (as staged here), or through a validation change under the same `validation_version`. The fix is defensive.

## C. Planted faults (every run executed more than zero tests; files restored and hash-checked)
**Unit** (scratch copies, scratch bootstrap):

| # | Fault | File (before) | Mutated hash | Result |
|---|---|---|---|---|
| F83-J1 | `JcsObject::of`: the `usort` removed (insertion-order members: the associative-array hazard) | `JcsObject.php` (`7a1727ab…`) | `20e7aad515a11c16eeb4278e0bc91f2c04d5f8dc6189a0108625dfdaeeca8a5a` | **killed:** `JcsTest` 73 tests / 6 failures; `ImportFingerprintsTest` 15 / 3 (the golden fp(P), fp(V)) |
| F83-J2 | an associative member array accepted (`array_is_list` check replaced by `array_values`) | `JcsObject.php` | `084190c63b1991cdaabdbcd0ea3d476902f84dcea404abe7232b1151964d2547` | **killed:** `JcsTest::test_a_malformed_member_entry_is_refused` |
| F83-P1 | `RecordPersonHandler`: on an existing record, `setContactEmail` + `save` | `RecordPersonHandler.php` (`9d29c36d…`) | `7bc8d2cb73f79be016022281bd13a017cd19fe8151085c3460133a8391757851` | **SURVIVED** all 725 Organisation unit tests (People 57, executor 85) and all 248 Organisation PostgreSQL tests (temporary worktree at `626033fb7`). **Stop-and-report → D-528.** With the new People test: **killed**, both data sets, `Tests: 13, Failures: 2` |

**PostgreSQL** (one temporary worktree at `626033fb7` plus the new test files; one fault at a time; the worktree removed):

| # | Fault | File (before) | Mutated hash | Command | Result |
|---|---|---|---|---|---|
| F83-S | `PostgresImportStore::find`: both recompute checks (fp(P), fp(V)) removed | `PostgresImportStore.php` (`d1ba24f8…`) | `e78ef4e790d30ee97323b9ba9f5f157eee38ec255016e7ee614ed283dbbd268d` | `PostgresImportStoreTest.php` | **killed:** 42 tests, 11 failures (`test_reading_recomputes_both_fingerprints_and_fails_closed_on_any_tampering`, every data set) |
| F83-T | the kept branch sends an intent rebuilt with the NEW today (same intent id) | `ImportRowExecutor.php` (`154a0d33…`) | `e4f64251be11825719526dfa19085afb2d1479edc4ee5e1de1eaa7e8efeab8e1` | `--filter later_day` recovery | **killed:** 1 test, `test_window_c_on_a_later_day_records_with_the_original_recording_date` |
| F83-U | `ImportRunLifecycle::underLock`: the `release` in `finally` removed | `ImportRunLifecycle.php` (`53f04f3e…`) | `3140fb6ea86aab21c4a90f0fde9109eea0a0127ae6a346b393eccfe6754099ac` | `--filter released_after_a_run_that_throws` lock test | **killed:** 1 test |
| F83-X | S-4 wrapped in `connectionFor($o)->transaction(…)` on the routed connection (P678-18) | `ImportRowExecutor.php` | `ed6cb60aee8ebd24a8f10b74aedbd6e02957aecc0ee4fa4a7df41b8741d86a68` | the recovery file | **killed:** 11 tests, 9 errors, `LogicException: The Governance knowledge boundary is read outside any open transaction.` (the S-4 path refuses). The 2 tests that never reach S-4 pass |
| F83-W (test-side, Step 7) | window c's decorator does not append (`$send()` removed) | the recovery test (`404ada07…`) | `3fae6974e7dc0adbbe03ccb7a51a338cf08e0d08e44d583d8150494db42fa601` | `--filter window_c` | **killed:** `test_window_c_s4_appended_then_failed_and_a_rerun_resends_the_kept_intent` |
| F83-I (test-side, Step 7) | the isolation check's `before` taken of A | the concurrency test (`ef412e0e…`) | `1223adb5705ac7ad35b193896f88be405064fc9d55c9bf32bda1817ed8739e69` | `--filter leaves_every_table_of_b_unchanged` | **killed**, at the non-vacuity assertion ("0 is greater than 0"), before the equality is reached |
| F83-C (test-side, Step 7) | C2 asked for organisation B (both calls) | the recovery test | `28fec1843b8e0a5a339258fb56e84eb1cea7f8f9135fa2613d05c05f79c359c3` | `--filter c2` | **killed:** "false is true" (`isComplete`) |

## D. Corrections to plan Rev 2.1 §C.3 item 4 (found by the readiness-matrix draft; verified by Session A)
- **"Skip the fp recompute: no planting record found"** is wrong. Evidence 10 F1/F2 ("fp(P)/fp(V) not compared on read", 4 tamper cases each). F83-S re-plants it.
- **"The unlock removed; a guard never released: no planting record found"** is wrong. Evidence 11 O4/O5. F83-U re-plants it.
- **"Ignore a GB-4 conflict → evidence 21 R42-2":** the exact fault is evidence 20 G4. R42-2 is a near-equality fault.

## E. Regression (no production file changed in 8.3)
| Suite | Result | Compared with |
|---|---|---|
| Unit Organisation | `OK (727 tests, 4359 assertions)` | — |
| Unit Identity | `OK (41, 137)` | — |
| Unit Platform | `OK (202, 518)` | — |
| Unit Governance | `Tests: 809, Errors: 13` | **identical failing set** at the S-5 branch point `331270ee6` (from `election-flow-updated`). The 13 are the PBDIGIT-283 guard refusing to boot Laravel under `--no-configuration` |
| Unit Membership | `Tests: 921, Errors: 69` | **identical failing set** at the `main` merge-base `e698cfdbb` |
| Architecture (`--testsuite Architecture`) | `Tests: 541, Errors: 72` (all 08006), `Skipped: 1` | **identical 72 by name** at the branch point (`Tests: 469`). The 72 tests added since all pass. **Not done:** the main-tree comparison with PBDIGIT-358's 4 |
| Full isolated PostgreSQL suite (no argument; every context's PostgreSQL tests) | `Tests: 815, Assertions: 20202, Failures: 15` | **identical failing set, test by test,** to the recorded baseline `docs/publicdigit/membership/evidence/2026-11-30-pbdigit429-b0-main-tree/suite.txt` (`815 / 20206 / 15`) = PBDIGIT-432 |
| Organisation PostgreSQL (the recovery file with R82-6) | `Tests: 11, Assertions: 99` | — |

**Limits:**
- The full suite ran **before** the D-528 People test was added (a unit file; not in the PostgreSQL suite).
- The Governance baseline at `main`'s merge-base is not comparable (323 tests); the branch point is used instead.

## F. The Step 9 readiness matrix: evidence 54
87 rows:
- 71 covered;
- 15 covered with deviation;
- **1 GAP:** P7c, personal data in production exception chains (PBDIGIT-444, OPEN).

## G. Step 8 closing conditions
- R82-6 is met (§B).
- Every parent §8 planted fault is accounted for (§C, §D, and evidence 54 Part 1).
- The regression is done, with the deviation stated (§E).
- **Next:** the independent reviews of Step 8, then of Steps 6–8 as a whole.
