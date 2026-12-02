> Independent, read-only review of Slice 4.3 by a fresh agent, commissioned by the Principal on 2026-12-02; returned as text and saved by Session A without changes below this note. It accepts and authorises nothing.

# PBDIGIT-433 S-5 Step 4 Slice 4.3: independent review report (read-only)

## 1. Executive verdict
**ACCEPT WITH CONDITIONS.** The conditions only correct the evidence and documentation text. I found no code, migration or test defect that blocks acceptance.

- I checked the code, the migration and the tests against plan Rev 2.3 §C, §D, §G and §H, against D-478's controls F1–F3, and against D-479. They match (VERIFIED).
- Real PostgreSQL passed when I reran it myself: 24/90, 29/108 and 182/649, with 0 skipped (VERIFIED).
- The two key claims are demonstrated by sound tests (VERIFIED): the BEFORE trigger fires before the CHECK, and `\v` in a standard string is the vertical tab.
- The conditions are evidence and guide wording: R43-1 to R43-3 below.

This review accepts and authorises nothing. These decisions stay with the Principal:
- whether to accept slice 4.3, and how to handle R43-1 to R43-3;
- any authorisation of slice 4.4. It has not started, and I found nothing of 4.4 in the commit.

## 2. Scope and commits
- **Commit and tree.** The worktree HEAD is `3b30d0fdf`, whose parent is `dff3be8e4`. The tree was clean before the review.
- **Files changed (`git diff --name-status dff3be8e4 3b30d0fdf`):** 14 files, all inside slice 4.3 (VERIFIED).
  - New: `RunInputs`, migration 500500, `PostgresImportRunInputsTest`, `RunInputsTest`, evidence 22.
  - Edited: `ImportRunStore`, `ImportRunLifecycle`, `RoutedImportRunStore`, `PostgresImportRunStore`, guides 09 and 11, `SHA256SUMS`, `PostgresImportRunLockTest`, `ImportRunLifecycleTest`.
- **Nothing of slice 4.4:** no command, handler or `PreCheckResult` (VERIFIED).
- **Unchanged, as required (VERIFIED):** `protect`, `underLock`, `end`, `interruptStale`, the lock class, `ImportRunRecord` / `runs()` and migration 500400. The `ImportRunLifecycle` diff touches only `open`.
- **Step 3 test edits are exactly the permitted ones (VERIFIED from the diff hunks):**
  - 21 call sites gain `self::inputs()`: 17 in the lock test and 4 in the unit test.
  - The raw INSERT gains three columns in its 5 parameter lists.
  - `FakeImportRunStore::open` adopts `RunInputs`.
  - Each file gains an `inputs()` helper and two `use` lines.
  - **No expected SQLSTATE, message or assertion changed.**
- **Production call sites.** `ImportRunLifecycle::open` has no production caller; only tests call it, which is consistent with 4.4 not having started. Every implementation of `ImportRunStore` is updated: Routed, Postgres and the Fake.
- **Main-tree records.** `377cd0e13` records D-479 (§11.276) and authorises 4.3 only. `73a0bc2cf` updates the plan Progress, the story, DEVELOPMENT-STATUS (S-5 lines), the roadmap and TODO. All of them say the same thing: "4.3 implemented, awaiting independent review; 4.4 not authorised". No status contradicts another (VERIFIED).
- **Main-tree side note.** The main tree has an uncommitted DEVELOPMENT-STATUS change from another session. It contains no S-5 lines, and I did not touch it.

## 3. Migration 500500, and DDD / boundary
- **Columns.** One `ADD COLUMN` per column, which handles F5 (VERIFIED).
- **CHECK `org_import_runs_inputs`:**
  - The predicate is character-identical to plan §D (VERIFIED).
  - It is a fully valid constraint, not `NOT VALID`.
  - It can never be NULL. When a regex term is NULL, its column's own `IS NOT NULL` term in the same conjunction is FALSE.
- **The SQL literal.** It is written in a nowdoc `<<<'SQL'` as a standard string. The only `E'` match in the file is the end of `'UPDATE'` (VERIFIED).
- **Trigger, INSERT branch.** The state is checked first, then the three inputs, with the message `org_import_runs: a new run names its importer and cited part` (VERIFIED).
- **Trigger, UPDATE branch.**
  - Each of the three columns uses `(NEW.x IS NULL) <> (OLD.x IS NULL) OR NEW.x <> OLD.x`, parenthesised (F9).
  - The parentheses make the precedence correct.
  - No `coalesce`.
  - NULL → NULL yields NULL in the OR chain, so the IF does not raise, which is intended.
- **Every other rule** is byte-identical to 500400's function body (I compared them) (VERIFIED).
- **Forward-only:** `down()` throws.
- **Wording guard.** `OrganisationMigrationSetTest` passes with 4 tests and 29 assertions, and the guard itself was not changed.
- **DDD / boundary.**
  - `RunInputs` lives in `Application/Import/Ports` and depends only on `Shared\Domain\ValueObjects\ActorId`.
  - The citation is two plain strings, which follows D-460 (c) as the Principal read it.
  - No Governance type is used, and no new dependency direction is introduced. The ratchet, boundary and caller tests pass.

## 4. RunInputs and the ports
- **`RunInputs` is immutable:** `final readonly`, with public readonly properties.
- **The rule is exactly the plan's:** `preg_match('/[^ \t\n\x0B\f\r]/u', $value) === 1 && !str_contains($value, "\0")`.
  - The pattern is single-quoted, so PCRE (not PHP) reads the escapes. This handles F7.
  - It uses `\x0B`, not `\v`, and has `/u`.
- **Refusal** is `\InvalidArgumentException` (F4) (VERIFIED).
- **ActorId layering (checked against `ActorId.php`).**
  - ActorId's rule is `empty(trim($value))`, throwing `\DomainException`.
  - PHP's `trim` strips space, `\t`, `\n`, `\r`, `\0` and `\x0B`, but not `\f`.
  - So `"\f"`, `"\xFF"` and `"a\0b"` reach `RunInputs`, as stated (VERIFIED).
  - Not mentioned in evidence 22 or guide 11: ActorId also refuses `"0"`, because `empty("0")` is true. Plan §C does mention this (see O-1).
- **Contract and storage agree.** The port signature, the lifecycle and the store all write `importer->value()`, `resolutionRef` and `partRef` as bound parameters into the three text columns.
- **S5S3F-6.** `useReadPdo: false` is present on `open`'s `selectOne`. The "no behaviour change" argument is correct: `Connection::getReadPdo()` returns the write PDO when `transactions > 0` (vendor Connection.php around lines 1278–1282), and `open` runs only inside `protect` (VERIFIED).

## 5. Controls F1–F3
- **F1 (VERIFIED).** Every UPDATE identity case uses `TRANSITION`, which is running → interrupted with `ended_at` set, and pins P0001 "identity never changes".
  - This holds for runs with inputs and for legacy runs.
  - The accepted cases (value → same value, NULL → NULL) prove the paired transition is itself valid.
- **F2 (VERIFIED).** `belowTheTrigger()` does the following:
  - explicit `beginTransaction()`;
  - `SET LOCAL session_replication_role = replica`;
  - one bound INSERT;
  - read-back only for accepted rows;
  - nothing after a refused statement (`assertRefusedByDatabase` only catches and asserts);
  - `rollBack()` in `finally`;
  - no `transaction(closure)`; all values are bound.
  - `tamper()`, which uses `transaction(closure)`, is used only to create the legacy rows. F2 does not cover that.
  - Small deviation: the helper is private to the test class rather than in a "Step 4 test base" as plan §G worded it. See O-2.
- **F3 (VERIFIED as stated, NOT re-run).** Evidence §F reports harness runs of `OrganisationMigrationsTest` (6/63), `MigrationApprovalPostgresTest` (17/117) and `Governance/Organisational` (105/462). I did not re-run these three.

## 6. Test sufficiency against the plan
These are covered (VERIFIED):
- **[PHP] matrix:** all 19 values, through the rule itself and through both citation fields. Importer per-layer refusal is covered too.
- **[CHECK] matrix:** 16 values, each in all three columns, and refusals pinned to 23514 plus the constraint name.
- **Partial NULLs at CHECK level:** all six partial-NULL combinations, plus NULL mixed with blank (`(N,'',V)` and `(N,N,'')`).
- **All-NULL and all-valid** are accepted.
- **Trigger INSERT:** all-NULL and the six partial-NULL cases → P0001 with the message, and the table stays empty; the state is checked first.
- **The full UPDATE table:**
  - NULL → `''`, NULL → `' '`, NULL → one value, NULL → three valid values;
  - value → NULL and value → another value, for each column;
  - value → same value, and NULL → NULL.
- **Legacy recovery:** with shape assertions (state, reason, ended_at and the three inputs).
- **The store:** the lifecycle → Routed → Postgres path writes the inputs, for both a refused and a running run.

Gaps:
- **G-1 (OBSERVATION; a limit of the plan's design, not a deviation from it).** The [CHECK] matrix always puts the same value in all three columns, as plan §G specifies. So removing ONE column's regex term (for example `AND part_ref ~ …`) would survive every test. The per-column `IS NOT NULL` terms are pinned by the partial-NULL cases, but the per-column regex terms are not.
- **G-2 (OBSERVATION).** Plan §G regression requires one full default-suite run. Evidence 22 says openly that it was deferred to 4.5.

## 7. Real-PostgreSQL rerun, and the two key claims
**Harness:** image `postgres:15@sha256:7da5d534…a822`, server 15.19, commit `3b30d0fdf` recorded in `run.txt`. The evidence directory's `SHA256SUMS` checks OK.

| Run | Result |
|---|---|
| `PostgresImportRunInputsTest` | exit 0, 24 tests / 90 assertions, 1 deprecation: **passed** |
| `PostgresImportRunLockTest` | exit 0, 29 / 108, 1 deprecation: **passed** (matches the readiness baseline) |
| `tests/Feature/Contexts/Organisation` | exit 0, 182 / 649, 1 deprecation: **passed**, 0 skipped |

I did not check the source of the deprecation. The evidence attributes it to `config/database.php:66`.

**Claim 1: the BEFORE trigger fires before the CHECK.** Sound.
- `test_trigger_refuses_a_new_run_without_its_inputs_before_any_constraint` sends the six partial-NULL rows on the normal path. Each one would fail the CHECK (23514), yet each gets P0001 with the trigger's message.
- The legacy UPDATE NULL → `''` and NULL → `' '` cases also get P0001 where the CHECK would give 23514.
- The all-NULL case alone would not show the ordering, because the CHECK accepts it. The partial cases are what show it.

**Claim 2: ARE `\v` in a standard string is the vertical tab.** Sound.
- The matrix refuses `"\x0B"` (23514) and accepts the letter `v`. The values are bound parameters, so no SQL-literal escaping applies to them.
- If the class had been written as an E-string, or with `standard_conforming_strings` off, `\v` would become the letter `v`: `v` would be refused and vertical tab accepted.
- The letters t/n/f/r accepted, and their control characters refused, pin the other escapes the same way.

## 8. Planted faults, by reasoning only (no mutation)
- **P1: `trim($v) !== ''`.**
  - "form feed" and "\xFF" fail in all three `RunInputsTest` providers: 2 × 3 = 6 failures. **This is consistent only if `&& !str_contains($v,"\0")` was kept.** If the whole expression had been replaced, "a\0b" would also fail and the count would be 9.
  - Evidence 22 does not say which. NOT VERIFIED (ambiguous wording).
- **P2: PCRE `\v`.** U+0085 and U+2028 become refused.
  - Rule test: 2 failures. Citation test: the constructor throws, uncaught, so 2 errors. Importer `U+0085` ('none'): 1 failure.
  - Total: Errors 2, Failures 3. Consistent.
- **P3: no `/u`.** `"\xFF"` is accepted.
  - 1 failure in each of the three providers, so 3. Consistent.
- **M1: the INSERT input rule is omitted.** The all-NULL INSERT is accepted, which fails the trigger test. Failures 1. Consistent.
- **M2: the inputs are left out of the identity rule.** Both UPDATE tests fail, so Failures 2. The count is consistent, **but the mechanism in the evidence is inaccurate:**
  - In both tests the FIRST failing case is value → NULL, or NULL → `''`. The trigger lets it through, the CHECK refuses it with 23514, and the test expected P0001. The paired transition is not "accepted" there.
  - The claim "M2 is caught only because F1 pairs a valid transition" overstates. Without the pairing, the transition rule would raise P0001 "leaves only the running state", and the message pin would still catch M2.
- **M3: the Rev 2 predicate.** The partial NULL `(N,V,V)` makes the CHECK NULL, so the row is accepted. Failures 1. Consistent.
- **M4: `coalesce` on the importer.** The legacy NULL → `''` case gets 23514 instead of P0001. Failures 1. Consistent, and the claim that this is caught only because P0001 is pinned is correct.
- **M5: E-string.** The letter `v` is refused: an uncaught insert error, so Errors 1. Vertical tab is accepted: Failures 1. Consistent.
- **Not verifiable by reasoning:** that each fault was actually planted, and the hash-restoration claim. I did confirm that the current hashes equal the reference hashes (§9).

## 9. Evidence and records accuracy
- **Production-file hashes (VERIFIED).** All six prefixes in evidence 22 §A match the files: `abcb05f7a878172e`, `4894439e5c3bbf87`, `1cec00649f10fdad`, `53f04f3e3b7829b2`, `5b5bfe55be75feb4`, `08a58d19736729ce`.
- **Evidence folder `SHA256SUMS`:** 22 of 22 OK, including evidence 22 (VERIFIED).
- **GREEN counts (VERIFIED by my reruns):** unit 53/81 and 9/22; Organisation unit 531/1083; architecture 20/1370, 5/12, 13/13 and 4/29; Architecture suite 487 tests, 72 errors (all 08006), 0 failures; harness 24/90, 29/108 and 182/649, 0 skipped.
- **RED counts.**
  - `RunInputsTest` 53/14/45: derivable and consistent.
  - `PostgresImportRunInputsTest` 24 / Errors 12 / Failures 12: derivable from the committed test against a pre-500500 schema, so the counts are consistent.
    - Failures: partial NULL 1, matrix refused 8, trigger INSERT 1, state-first 1, legacy UPDATE 1.
    - Errors: accepts 1, matrix accepted 8, UPDATE-with-inputs 1, legacy recovery 1, `RunInputs` not found 1.
    - The explanation in parentheses ("11 errors; expected 23514 or P0001, got 42703") mixes errors with failures.
  - `PostgresImportRunLockTest` RED: NOT VERIFIED.
- **"No assertion changed":** VERIFIED.
- **"0 skipped":** VERIFIED for the Organisation run I repeated.
- **Readiness observations, handled as D-478 says:**
  - F4: evidence §B table and guide 11.
  - F5: one ADD COLUMN per column.
  - F7: P2 single-quoted.
  - F8: guide 09 snippet updated; guide 11 line 3 corrected.
  - F10: evidence §E, with the 4.4 faults listed.
  - F11: §G, recorded only.
- **Guides.**
  - The guide 11 snippets match the code. `PreCheckRefusal::AttestationMismatch` exists, and there are no invented APIs.
  - The guide 09 snippet uses `$importer`, `$resolutionRef` and `$partRef` inside a closure that captures only `use ($lifecycle)`. Copied verbatim, these would be undefined.
  - Guide 11 says "Only `\f`, `\xFF` and `a\0b` reach RunInputs as an importer", which leaves out `"0"`.

## 10. Findings
| ID | Severity | Location | Finding |
|---|---|---|---|
| R43-1 | MINOR | evidence 22 §E, rows M2 and line 105 | M2's mechanism is misstated. The first failing assertions get 23514 from the CHECK, not an "accepted" transition. "Caught only because F1" overstates: the message pin alone would catch it. The counts are correct. |
| R43-2 | MINOR | `app/Contexts/Organisation/Application/Import/Ports/RunInputs.php` (constructor, the `throw` line) | The exception message states the rule as a fact ("has a character other than ASCII whitespace, is valid UTF-8 and has no NUL"). It reads as if the refused value met the rule. No test pins the text. A wording fix needs authorisation. |
| R43-3 | MINOR | `developer_guide/organisation/09_s5_step3_3_run_lock_and_lifecycle.md:80–82` | The snippet's closure does not capture `$importer`, `$resolutionRef` or `$partRef`. |
| O-1 | OBSERVATION | evidence 22 §B (F4 table); guide 11 "Exceptions" | ActorId also refuses `"0"` (`empty()`), which plan §C notes. Not listed. |
| O-2 | OBSERVATION | `PostgresImportRunInputsTest.php:68–95` | The [CHECK] helper is private to the test, not in a "Step 4 test base" as plan §G worded it. The F2 discipline itself is met. |
| O-3 | OBSERVATION | `PostgresImportRunInputsTest.php:113–128` | G-1: no single-column regex fault would be caught. This follows the plan's design ("all three inputs carry the value"). |
| O-4 | OBSERVATION | evidence 22 §E P1 | The fault description is ambiguous about whether the NUL clause was kept. The count implies it was. |
| O-5 | OBSERVATION | evidence 22 §C | The RED explanation in parentheses mixes errors and failures. The totals are consistent. |
| O-6 | OBSERVATION | evidence 22 §F | The full default suite was not run; this is disclosed and deferred to 4.5. |

No BLOCKER and no MAJOR.

**Outstanding conditions, recommended for the Principal:**
- R43-1: correct the evidence wording through a disclosed records edit.
- R43-3: fix guide 09.
- R43-2: either authorise a one-line message fix, or record it as an observation for 4.4 or 4.5.
- O-1 and O-4 can be folded into the same evidence correction.

## 11. Commands run and results
| Command | Result |
|---|---|
| `git status --porcelain` in the worktree, before | empty (clean) |
| `git diff --name-status` / `--stat` / file diffs `dff3be8e4 3b30d0fdf` | inspected |
| `sha256sum` on the 6 production files; `sha256sum -c SHA256SUMS` in the evidence folder | 6 match; 22 OK |
| unit: `RunInputsTest` | passed, OK (53, 81) |
| unit: `ImportRunLifecycleTest` | passed, OK (9, 22) |
| unit: `tests/Unit/Contexts/Organisation` | passed, OK (531, 1083) |
| `ArchitectureRatchetTest` | passed, OK (20, 1370) |
| `OrganisationImportBoundaryTest` | passed, OK (5, 12) |
| `OrganisationImportCallerTest` | passed, OK (13, 13) |
| `OrganisationMigrationSetTest` | passed, OK (4, 29) |
| `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | exit 2: Tests 487, Assertions 2896, Errors 72, Deprecations 4, PHPUnit Deprecations 5, Skipped 1, 0 failures. All 72 errors are SQLSTATE[08006]: those tests **could not execute**; they did not pass. |
| harness `PostgresImportRunInputsTest.php` | passed, exit 0 (24, 90) |
| harness `PostgresImportRunLockTest.php` | passed, exit 0 (29, 108) |
| harness `tests/Feature/Contexts/Organisation` | passed, exit 0 (182, 649), 0 skipped |
| F3 suites (`OrganisationMigrationsTest`, `MigrationApprovalPostgresTest`, `Governance/Organisational`) | **not run** by me |
| Full default suite | **not run** |

Harness output is in the session scratchpad under `review43/pg-inputs`, `review43/pg-lock` and `review43/pg-org`.

**Git status after:** ` M bootstrap/cache/services.php`. The test runs rewrote this tracked file, as expected. I left it untouched and did not restore it. HEAD is still `3b30d0fdf`.

**No mutations:** no fault injection, no edits, no commits, and no report file written.

**EKS:** I received no EKS instruction and no hook input.

**Decisions left to the Principal:** acceptance of slice 4.3, the disposition of R43-1 to R43-3 and O-1 to O-6, and any authorisation of slice 4.4.
