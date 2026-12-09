# 38: Step 5, slice 5.6 — the Step 5 close-out (D-510)

## Scope and authority
- **D-510** (the Principal, 2026-12-07): GO for slice 5.6 only, within plan Rev 1.4.1 §H 5.6 and §I:
  - regression by name;
  - the fault audit with full hashes;
  - the closing evidence, guide 12 and the records.
- **No production or test file changed in this slice.** The worktree code is that of `55b792777` (slice 5.5 closed, D-509).
- Then the independent review of Step 5 as a whole (S5G-9).
- **EKS:** no new EKS input. Briefings per slice are in evidence 34 and 36; slices 5.1–5.3 were refused (`MISSING_PACKAGE`) at their time.
- **Test-first (the Principal's reminder, 2026-12-07):** this slice writes no production or test code, so it has no RED. A defect found here would be a stop-and-report, and its fix would start with a failing test under its own authorisation. None was found.

**This evidence implies nothing about S-5 Steps 6–9, S-5's acceptance, merge, push, deployment or production use.**

## A. Regression by name (worktree commit `55b792777`)
**The Step 5 unit test files** (`php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php <file>`):

| File | Result |
|---|---|
| `tests/Unit/Contexts/Organisation/Import/ExecuteAttestedImportHandlerTest.php` | OK (27 tests, 131 assertions) |
| `tests/Unit/Contexts/Organisation/Import/ImportReportTest.php` | OK (15 tests, 40 assertions) |
| `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php` | OK (69 tests, 2748 assertions) |
| `tests/Unit/Contexts/Organisation/Import/MembershipAttestedMembershipRecorderTest.php` | OK (12 tests, 180 assertions) |
| `tests/Unit/Contexts/Organisation/Import/RowIntentTest.php` | OK (31 tests, 38 assertions) |
| `tests/Unit/Contexts/Organisation/Import/RowReasonSetsTest.php` | OK (5 tests, 11 assertions) |

**The Step 5 architecture tests, each run alone:**

| File | Result |
|---|---|
| `MembershipAttestedRecordingCallerTest` | OK (1 test, 1 assertion) |
| `MembershipLedgerIsolationTest` | OK (2 tests, 3 assertions) |
| `OrganisationImportBoundaryTest` | OK (6 tests, 14 assertions) |
| `OrganisationImportCallerTest` | OK (14 tests, 14 assertions) |
| `OrganisationPersonRecordCallerTest` | OK (1 test, 1 assertion) |

**The suites:**
- **Organisation unit directory:** `OK (709 tests, 4270 assertions)`.
- **Organisation Import unit directory:** `OK (547 tests, 3806 assertions)`, the base of the fault audit in §B.
- **Architecture suite:** `Tests: 489, Assertions: 2905, Errors: 72, Skipped: 1`, **0 failures**. The 72 errors are SQLSTATE 08006 (no connection; 144 mentions, 2 per error): **not run, never "passed"**.
- **Organisation PostgreSQL directory** (the isolated harness, `tests/Feature/Contexts/Organisation`, the pinned image `postgres:15@sha256:7da5d534…`, commit `55b792777`): `Tests: 234, Assertions: 981, Deprecations: 1`, `suite.exit` 0.
  - It includes the Step 5 PostgreSQL files:
    - `PostgresImportRowStoreTest`;
    - `MembershipAttestedMembershipRecorderPostgresTest`;
    - `ExecuteAttestedImportPostgresTest`;
    - `ImportReportPostgresTest`;
    - `PostgresImportRunLockTest`;
    - `PostgresImportStoreTest`.
- **The full isolated PostgreSQL suite** (the harness default, `phpunit.membership-pg.xml`; §I "the full default suite once"), the same image and commit: `Tests: 815, Assertions: 20225, Failures: 15, Deprecations: 1`, `suite.exit` 1.
  - **The 15 failures are, by class, exactly the PBDIGIT-432 baseline:**
    - `PostgresGroupSizeBoundTest` 1 (the timing budget);
    - `MembershipThroughRoutingTest` 2;
    - `OrganisationEntryHttpTest` 5;
    - `OrganisationEntryRealBindingsTest` 2;
    - `OrganisationOutboxRelayTest` 1;
    - `OutageAndRecoveryTest` 4.
  - **No new failure.** This suite does not contain `tests/Feature/Contexts/Organisation` (PBDIGIT-432 and S-6e evidence 08), hence the separate Organisation run above.
- **`bootstrap/cache/services.php`:** rewritten by the runs, restored with `git checkout` afterwards; not committed.

## B. The fault audit across Step 5
### B.1 Faults planted in slices 5.1–5.5 (recorded in their evidence; full hashes there)
| Evidence | Faults | Status at the time |
|---|---|---|
| 28 (5.1, row store) | F1–F4 (trigger, the transaction guard, `seq` per package, the release CAS) | killed |
| 29 (5.1 follow-up) | F5, F6 (the trigger's composite comparison) | killed |
| 30 (5.2, recorder) | F1–F4 (the authority reason, the day off by one, the organisation left out of the fingerprint, swallowing) | killed |
| 31 (5.3, executor) | F1–F6 (the fingerprint assertion removed, own-store → unexpected, reclassifying a kept intent, the lock proof removed, a `fail:` answer releasing, the final end's catch) | killed |
| 32 (5.3 follow-up) | M1, M2, M3, M6, M9, M10, M11, M12, M13, F7 | killed |
| 33 (5.3 second follow-up) | M9b killed; M9c, M9d **survive, unreachable** (D-503) | as stated |
| 34 (5.4, handover) | H1–H4 | killed |
| 35 (5.4 follow-up) | M2, M4, M9, M10 | killed; M5 **survives, disclosed** (D-506) |
| 36 (5.5, report) | R1–R5 | killed |
| 37 (5.5 follow-up) | M1, M2, M5, M6 | killed |

### B.2 The plan's list (§G "Planted faults", 20 items) against what was planted
Eight items had not been planted exactly as listed. They are planted **now**, on scratch copies loaded through a scratch bootstrap, against `tests/Unit/Contexts/Organisation/Import` (unmodified: `OK (547, 3806)`). No repository file was edited. The production files before and after:
- `ImportRowExecutor.php` `550e5949623dd7860b3f44ffcd051609e72dd0dff61d9a9e18ce9f3e3aa4ae29`;
- `ImportIdentifiers.php` `aad8c236a71a80015ae15b3019646056c753a5283c7e41ded1f840478f2a1684`.

| Plan item | Planted change | Hash of the mutated file | Result (first killing tests) |
|---|---|---|---|
| an exception releases the intent | the S-4 transient wait (`$answer === null`) writes `releaseWithResult` instead of a result citing the kept intent | `afd319e4637f2bcfaaf1208d6350e11a6aef41b1f28f9dc0698adf98c687c974` | killed, 6: `test_a_transient_error_at_s4_waits_keeps_the_intent_reproves_the_lock_and_continues`, the property seeds |
| a `\RuntimeException` mapped to waiting | `external()`: `if ($class === FailureClass::Transient) {` → `… \|\| $e instanceof \RuntimeException) {` | `f67dbbb82f094d144de6b0577bda0c6403a70274fd63d945bbb076373e6f3a15` | killed, 1 error + 4: `test_a_non_transient_exception_fails_the_run_keeps_the_intent_and_propagates` and others |
| `idempotency_key_conflict` mapped to a row refusal | `'fail:idempotency-key-conflict'` → `'final:held'` | `30da036495685ede3f65f05306cea87718aabe1f2c4d191f4733195b0b5f373b` | killed, 22: `test_the_s4_application_table_is_exactly_the_parent_table` and others |
| `member-number-held-by-another-record` unmapped | the `STEP_A` line removed | `79827603369c77b55a4df2f4344d8ea3109928960877114aabca9b82ab38db38` | killed, 3: `test_the_step_a_table_is_exactly_the_parent_table`, `test_a_number_taken_mid_run_is_changed_since_attestation` |
| all rows iterated (not only Importable) | `foreach ($stored->snapshot->importableRows() as $row)` → `foreach (array_keys($packageRows) as $row)` | `d2926cf4f4418e6065e69ffc9c6a23f4903f9cde1074740f3c5e8b87678105bb` | killed, 5: `test_every_importable_row_is_recorded_once_and_the_run_completes` and others |
| an own-store failure mapped to waiting | `own()`: `$fail(RunFailureReason::OwnStoreFailure, $e);` → `return null;` | `070415f0db7032ab3e1ba255ed8555ae2720bf6b351c588a3dc0e9119880527c` | killed, 2: `test_an_own_store_write_failure_fails_the_run_even_when_transient`, `test_an_own_store_read_failure_fails_the_run` |
| an `end` attempt after `ImportLockLost` | `finish()`: the `LockLost → throw $e` branch removed (the end failure always goes to `$fail`) | `01bd6b67a31b6649eea3303ef22ebf65129d46e4eba41f61c0ae684689cbc0fe` | killed, 2: **only** by `test_random_runs_keep_every_invariant` seeds 23 and 701 (see the observation below) |
| random S-4 ids | `ImportIdentifiers::membershipIdempotencyKey`: `'s5:' . $this->uuid('s4-key')` → `'s5:' . bin2hex(random_bytes(16))` | `6907469dadae2d0a650d07ffc971524a58e9ee490059accc720652bfd94d40d0` | killed, 2: `ImportIdentifiersTest::test_the_derived_identifiers_equal_the_golden_values` and one other |

**The plan's other items:**

| Plan item | Covered by |
|---|---|
| a new `today()` per retry | 5.4 H3 and M2 (evidence 34, 35) |
| a waiting row counted as recorded | 5.5 R3 and M1 |
| a step wrapped in a transaction | 5.3 M6 and M12 (S-3 and S-4 inside `protect`) |
| the fingerprint assertion removed | 5.3 F1 |
| a kept intent reclassified | 5.3 F3 |
| the lock proof after a transient error removed | 5.3 F4 |
| the report citing the kept intent | 5.5 R1 |
| release and result in two transactions | 5.1 F2 (the transaction guard) and F4 (the CAS), on PostgreSQL; not re-planted here (the store is PostgreSQL-only) |
| step b keyed on the outcome name instead of R = null | **equivalent mutant, not planted**: `personDecision` guarantees that `continue` carries R (the D-501 extraction), so `$personRef === null` and "decision is `issue-reference`" select the same rows (cf. M10) |
| a contact written on an existing record | S-3's `RecordPersonHandler`, a Step 3 file, not changed in Step 5: **not planted in Step 5** |
| the run end without CAS | `ImportRunLifecycle` and the run store, Step 3 files (closed D-464): **not planted in Step 5**. The executor's handling of a lost CAS is covered by 5.4 M4 and 5.3 M13 |
| the executor naming an Identity type | `OrganisationImportBoundaryTest` (§A, OK). **Not planted**: an architecture test reads repository files, and planting would need a repository edit |

### B.3 Observation (not a defect)
**The lock-loss rule in `finish()` is caught only by the property test** (two seeds of twenty). No dedicated unit test plants a lost lock on the final `end` and asserts that no `end(failed)` follows.
- The behaviour is correct: the replayed fault is killed.
- Its protection rests on the seeded random runs.
- A dedicated test would need a test-file change, which is outside slice 5.6. It is a candidate for the Step 5 review's judgement.

## C. Known limits carried forward (on record, not acted on)
- **PBDIGIT-443:** the report's snapshot consistency (open).
- **PBDIGIT-432:** the 15 pre-existing failures of the full isolated suite (open).
- **Surviving or disclosed mutants:**
  - M5 (5.4, an identical rebuilt attested part);
  - M9c and M9d (5.3, unreachable step-b sites).
- **Other observations on record:**
  - R54-7 (`PreCheckResult`'s dead members);
  - R55-7, R55-8;
  - the single not-yet-attempted counting guard (D-509).
- **Step 4's run-level inputs:** not readable through the port (S4R-12), unchanged by design.

## D. Files of this slice
| File | Change |
|---|---|
| `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/38-step5-slice5-6-close-out.md` | new (this file) |
| `…/SHA256SUMS` | one line |
| `developer_guide/organisation/12_s5_step5_attested_import_execution.md` | part 6 (the Step 5 summary) |
| `developer_guide/organisation/00_index.md` | row 12 |

## E. Next
The independent review of Step 5 as a whole (S5G-9), then the Principal's decision. S-5 Steps 6–9 are NOT authorised.
