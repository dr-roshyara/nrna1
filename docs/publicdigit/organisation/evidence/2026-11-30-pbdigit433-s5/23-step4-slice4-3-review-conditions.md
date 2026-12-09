# 23: Step 4, slice 4.3 — remediation of review conditions R43-1 … R43-3, O-3 coverage, and evidence corrections (D-480)

## Scope and authority
- **Review:** `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-3-independent-review.md` (independent, read-only; ACCEPT WITH CONDITIONS; no BLOCKER/MAJOR; no code, migration or test defect). It was committed verbatim with D-480 (main tree `67c13969a`).
- **D-480** (the Principal, 2026-12-02): slice 4.3 accepted with conditions R43-1 … R43-3, **open**. It authorises:
  - the R43-2 message-text change;
  - the O-3 per-column CHECK tests with planted-fault proof;
  - the O-1, O-4 and O-5 evidence corrections;
  - a regression rerun that includes the three F3 suites.
- **Closure of the conditions is the Principal's**, after a fresh independent verification (D-481 envisaged).
- **Not authorised:** slice 4.4, no change to migration 500500's predicate, merge, push, production use.
- **Evidence 22 is preserved unchanged;** this record corrects it where it was wrong.
- **EKS:** no EKS input was received.
- **Start state, as checked:**
  - worktree `organisation/s5-thin-import-coordinator`, HEAD `3b30d0fdf`, clean, index empty;
  - main tree index empty;
  - reference hashes: `RunInputs.php` `abcb05f7a878172e`, migration 500500 `4894439e5c3bbf87`.

## A. Disposition
| Item | Disposition | Where |
|---|---|---|
| **R43-1** M2's mechanism misstated in evidence 22 §E | **Corrected** | §B.1 |
| **R43-2** `RunInputs`' exception message read as if the rule was met | **Corrected test-first**; only the message text changed | §C |
| **R43-3** guide 09's closure used uncaptured variables | **Corrected**: `$inputs` is built before the lock and captured | §D |
| **O-1** `ActorId` also refuses `"0"` | **Corrected** in this record and in guide 11 | §B.2 |
| **O-3 / G-1** no single-column regex coverage | **Closed by three tests**, each proven by its own planted fault | §E |
| **O-4** P1's expression ambiguous | **Corrected** | §B.3 |
| **O-5** RED explanation mixed errors and failures | **Corrected** | §B.4 |
| O-2 | observation (the private helper meets F2) | — |
| O-6 | deferred: the full default suite is a slice 4.5 requirement | — |

## B. Corrections to evidence 22
1. **R43-1, planted fault M2** (the input columns left out of the UPDATE identity rule).
   - **What evidence 22 §E said:** M2 was caught because "the paired transition is then accepted", and "M2 is caught only because F1 pairs a valid transition".
   - **Correct:** in both UPDATE tests the *first* failing case is value → NULL (run with inputs) or NULL → `''` (legacy run).
   - With the identity rule missing, the trigger lets that row through. It is then refused by the **CHECK** `org_import_runs_inputs` with **SQLSTATE 23514**. The test pins **P0001** "identity never changes", so it fails on the SQLSTATE.
   - Nothing was "accepted" in those cases. F1 is **not** the only reason M2 is caught: **the pinned P0001 expectation and message detect it.** Without F1's pairing, the transition rule would raise P0001 "leaves only the running state", and the message pin would still catch M2.
   - What F1 does guarantee is that, with a correct trigger, only the identity rule can refuse these cases.
   - **The counts in evidence 22 (Failures: 2) are correct.** Only the mechanism is corrected.
2. **O-1, `ActorId` and `"0"`.**
   - `ActorId`'s rule is `empty(trim($value))`, and PHP's `empty("0")` is true. So **`ActorId::fromString("0")` throws `\DomainException`** ("ActorId cannot be empty"), confirmed by running it.
   - This is `ActorId`'s responsibility, not the run-input rule's. `RunInputs::isRunInputValue("0")` is true; `"0"` simply never reaches `RunInputs` as an importer.
   - Evidence 22 §B's F4 table omitted it. Guide 11 now states it.
3. **O-4, planted fault P1.**
   - **The planted expression** was `trim($value) !== '' && !str_contains($value, "\0")`. Only the `preg_match` part was replaced; **the NUL clause was kept.**
   - The six failures ("form feed" and "invalid UTF-8", × 3 providers) are consistent with that. Had the whole expression been replaced, "a\0b" would also have failed, giving 9.
4. **O-5, the RED explanation in evidence 22 §C.** The counts stand; the classification is corrected.
   - **`PostgresImportRunInputsTest` RED, `Tests: 24, Errors: 12, Failures: 12`.**
     - **Errors (12):** an uncaught exception ended the test, either `SQLSTATE[42703] Undefined column` raised outside the helper (11) or `RunInputs not found` (1).
     - **Failures (12):** an assertion failed, mostly `assertRefusedByDatabase` expecting 23514 or P0001 but getting 42703.
     - Evidence 22's parenthesis "(11 errors; expected 23514 or P0001, got 42703)" mixed the two.
   - **`PostgresImportRunLockTest` RED, `Errors: 10, Failures: 1`.** The 10 errors are `RunInputs not found`; the 1 failure is the raw INSERT expecting P0001 and getting 42703.

## C. R43-2 — the exception message (test-first; text only)
- **Test:** `RunInputsTest::test_a_refusal_names_the_field_and_states_the_rule`. For a refused importer (`"\f"`), resolutionRef (`' '`) and partRef (`"a\0b"`), it asserts the exact message: `A run's {field} must not be empty or consist only of ASCII whitespace, must be valid UTF-8, and must not contain NUL.`
- **RED** against the old text: `-'… must not be empty …' +'A run's importer has a character other than ASCII whitespace, is valid UTF-8 and has no NUL.'`, `Tests: 1, Failures: 1`.
- **Fix:** `git diff --numstat` gives `1 1` for `RunInputs.php`; the one line is the `throw` line, the message text only.
- **What is unchanged:**
  - the rule (`preg_match('/[^ \t\n\x0B\f\r]/u', $value) === 1 && !str_contains($value, "\0")`);
  - the exception class (`\InvalidArgumentException`);
  - the value matrix.
- **GREEN:** `RunInputsTest` `OK (54 tests, 84 assertions)`, 53 earlier plus 1; every matrix data set unchanged.
- **The wording matches the rule:** at least one character outside the six ASCII whitespace characters, which means not empty and not whitespace-only; valid UTF-8 (`/u`); no NUL.
- **New `RunInputs.php` sha256:** `061bdf00c143fe1e…`.

## D. R43-3 and guide consistency
- **Guide 09 (the run lifecycle snippet):**
  - `$inputs = new RunInputs(ActorId::fromString($importer), $resolutionRef, $partRef);` is built **before** `underLock`;
  - the closure is `use ($lifecycle, $inputs)`, and `open(…, $inputs)`.
  - The lifecycle contract is unchanged, and nothing of 4.4 is introduced.
- **Guide 11 ("Exceptions"):** the corrected message, and `"0"` refused by `ActorId` (O-1).

## E. O-3 — per-column CHECK coverage (tests only; migration 500500 unchanged)
- **The test:** `PostgresImportRunInputsTest::test_check_refuses_whitespace_only_in_any_single_column`, data sets `importer only`, `resolution_ref only` and `part_ref only`.
  - In each, one column carries `' '`, then `"\x0B"`, then `" \t\r\n"`, while the other two carry valid values.
  - It uses the existing F2 helper (`assertCheckRefuses`: explicit transaction, `SET LOCAL session_replication_role = replica`, one bound INSERT, `rollBack()` in `finally`).
  - Each case asserts **23514 + `org_import_runs_inputs`**.
- **GREEN** against the unchanged migration: harness `--filter single_column`, exit 0, `Tests: 3, Assertions: 18`.

**Planted faults.** Migration 500500's reference hash before any fault was `4894439e5c3bbf87e6def9a73bfb184b36eada8572872612a9152b5f39ae1b02`. Each fault was a deliberate edit, reverted by an edit, then checked with `sha256sum -c`.

| # | Mutation (the CHECK's regex line) | Targeted run | Result | After restoration |
|---|---|---|---|---|
| Q1 | removed `AND importer ~ '[^ \t\n\v\f\r]'` | harness `--filter single_column` | exit 1, `Tests: 3, Failures: 1`: data set **"importer only"** | `sha256sum -c`: OK |
| Q2 | removed `AND resolution_ref ~ '[^ \t\n\v\f\r]'` | same | exit 1, `Failures: 1`: **"resolution_ref only"** | OK |
| Q3 | removed `AND part_ref ~ '[^ \t\n\v\f\r]'` | same | exit 1, `Failures: 1`: **"part_ref only"** | OK; `git diff` on the migration is empty (identical to `3b30d0fdf`) |

- **Each fault is caught by exactly its own column's data set.** The whole test class was then GREEN (§F: `Tests: 27, Assertions: 108`).
- **Not measured:** that the old all-columns matrix would have missed Q1–Q3. That is the reviewer's reasoning (G-1), not a run.

## F. Regression (worktree with the remediation, on `3b30d0fdf`)
| Run | Command | Result |
|---|---|---|
| `RunInputsTest` | `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation/Import/RunInputsTest.php` | `OK (54 tests, 84 assertions)`: **passed** |
| `ImportRunLifecycleTest` | same, `…/ImportRunLifecycleTest.php` | `OK (9 tests, 22 assertions)`: **passed** |
| Organisation unit | same, `tests/Unit/Contexts/Organisation` | `OK (532 tests, 1086 assertions)`: **passed** |
| Ratchet, boundary, caller, migration guard | `php vendor/bin/phpunit tests/Architecture/<file>` | `OK (20, 1370)`, `OK (5, 12)`, `OK (13, 13)`, `OK (4, 29)`: **passed** |
| Architecture suite | `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | exit 2, `Tests: 487, Assertions: 2896, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`. **0 failures.** **All 72 errors carry SQLSTATE[08006]: could not execute** (not passed). 1 skipped. |
| `PostgresImportRunInputsTest` | harness | exit 0, `Tests: 27, Assertions: 108, Deprecations: 1`: **passed**, 0 skipped |
| `PostgresImportRunLockTest` | harness | exit 0, `Tests: 29, Assertions: 108, Deprecations: 1`: **passed** (Step 3 baseline unchanged) |
| Organisation PostgreSQL | harness `tests/Feature/Contexts/Organisation` | exit 0, `Tests: 185, Assertions: 667, Deprecations: 1`: **passed**, 0 skipped |
| **F3** `OrganisationMigrationsTest` | harness | exit 0, `Tests: 6, Assertions: 63`: **passed**, rerun now |
| **F3** `MigrationApprovalPostgresTest` | harness | exit 0, `Tests: 17, Assertions: 117`: **passed**, rerun now |
| **F3** Governance organisational | harness `tests/Feature/Contexts/Governance/Organisational` | exit 0, `Tests: 105, Assertions: 462`: **passed**, rerun now |
| Full default suite | — | **not run**: a slice 4.5 requirement (O-6) |

- **Harness:** `scripts/testing/membership-pg.sh`, image `postgres:15@sha256:7da5d534…a822`, server 15.19 (Debian 15.19-1.pgdg13+2).
- **The deprecation in each harness run** is the pre-existing `config/database.php:66` (evidence 18).
- **No harness run had a failure or a skip** (failure blocks counted: 0 in each).

## G. Changed files (this remediation)
| File | Change |
|---|---|
| `app/Contexts/Organisation/Application/Import/Ports/RunInputs.php` | the exception message text (R43-2), one line |
| `tests/Unit/Contexts/Organisation/Import/RunInputsTest.php` | + `test_a_refusal_names_the_field_and_states_the_rule` |
| `tests/Feature/Contexts/Organisation/Import/PostgresImportRunInputsTest.php` | + `singleColumn` provider and `test_check_refuses_whitespace_only_in_any_single_column` (O-3) |
| `developer_guide/organisation/09_s5_step3_3_run_lock_and_lifecycle.md` | R43-3 |
| `developer_guide/organisation/11_s5_step4_attestation_prechecks.md` | O-1, R43-2 wording |
| this evidence 23 and `SHA256SUMS` | — |

**Unchanged:** migration 500500 (hash `4894439e…`, `git diff` empty), every other production file, the Step 3 tests, evidence 22.

**Commit identifiers:** see the commit that adds this file (worktree) and the records commit (main tree).

**Slice 4.4 has not started.** The remediation package is ready for a **fresh, independent, read-only verification**. The implementer does not declare its own work accepted.
