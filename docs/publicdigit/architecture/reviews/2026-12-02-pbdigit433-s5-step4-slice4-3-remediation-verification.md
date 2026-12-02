> Fresh, independent, read-only verification of the Slice 4.3 remediation (D-480), commissioned by the Principal on 2026-12-02; returned as text and saved by Session A without changes below this note. It accepts and authorises nothing.

# Independent verification: PBDIGIT-433 S-5 Step 4, Slice 4.3 remediation (D-480)

## 1. Executive verdict
**ACCEPT.** The remediation `3b30d0fdf..14d905870` changes only what D-480 authorised. The production change is the text of one exception message. The migration is byte-identical. The new tests and guides are correct, the evidence corrections are accurate, and every authorised rerun passed on my run. I found no BLOCKER, MAJOR or MINOR finding; there are three OBSERVATIONS (§9). This verdict covers the remediation verification only. Acceptance of 4.3 and closure of R43-1…R43-3 (D-481) are the Principal's decisions.

## 2. Scope, branch, commits, worktree and index state
- **Worktree, before:** branch `organisation/s5-thin-import-coordinator`; HEAD `14d905870`, whose parent is `3b30d0fdf`; working tree clean; index empty. VERIFIED
- **Worktree, after:** ` M bootstrap/cache/services.php`, rewritten by the test runs as expected. **Not restored.** Index empty; HEAD unchanged. VERIFIED
- **Main tree, before:** HEAD `68df5ac6b`; 50 status lines of other sessions' changes; index empty.
- **Main tree, after:** HEAD `66314efc9`. Another session committed concurrently and changed knowledgeos files during my run. I did not cause these changes and did not touch them. Index empty.
- **Records commits (main tree):**
  - `67c13969a` adds the original review verbatim and D-480 (§11.277). VERIFIED
  - `c5c42abe2` adds the remediation records (plan, story, status, CONTEXT, session log). Stat VERIFIED; content only skimmed.
- **Changed files in the diff (7):**
  - `RunInputs.php` (M)
  - `developer_guide/organisation/09_…` (M) and `11_…` (M)
  - evidence `23-…` (A) and `SHA256SUMS` (M, +1 line)
  - `PostgresImportRunInputsTest.php` (M, +20)
  - `RunInputsTest.php` (M, +15)

  VERIFIED

## 3. Changed-file verification (Review A)
- **RunInputs.php:**
  - Only the `throw` line changed: one line out, one in.
  - The exception class (`\InvalidArgumentException`), `isRunInputValue` (`preg_match('/[^ \t\n\x0B\f\r]/u',…) === 1 && !str_contains(…,"\0")`) and the loop are unchanged.
  - Hashes: old file `abcb05f7a878172e…`, new file `061bdf00c143fe1e…`. Both match evidence 23.

  VERIFIED
- **Migration 500500:**
  - `git diff 3b30d0fdf 14d905870 -- <file>` is empty.
  - The sha256 of the committed blob at `3b30d0fdf` and of the working file are both `4894439e5c3bbf87e6def9a73bfb184b36eada8572872612a9152b5f39ae1b02`.

  VERIFIED
- **Evidence 22:**
  - It is not in the diff; its last commit is `3b30d0fdf`.
  - `sha256sum -c SHA256SUMS` gives OK for all 23 entries, including 22 and the new 23.

  VERIFIED
- **No Slice 4.4 code:** the only file changed under `app/routes/config/database` is `RunInputs.php`. There is no command, handler or orchestration code. VERIFIED
- **No Membership or other-context implementation.** VERIFIED
- **Traceability:** the commit subject carries D-480 and PBDIGIT-433. Evidence 23 cites the review, D-480 and `67c13969a`. VERIFIED

## 4. R43-1, R43-2, R43-3
**R43-1: the M2 mechanism (Review B).** VERIFIED, by reasoning from the committed code and tests. I did not repeat the mutation.
- **Trigger timing:** the trigger `org_import_runs_rules` is a `BEFORE INSERT OR UPDATE … FOR EACH ROW` trigger (500400:70), so the CHECK is evaluated only after the trigger returns NEW.
- **Run with inputs:** in `test_update_never_changes_the_inputs_of_a_run_with_inputs` the first case is `importer = NULL` paired with a valid running→interrupted transition. With M2, the identity rule passes and the transition rule passes. The CHECK then sees a mix of NULL and non-NULL values and refuses with **23514**. The test pins **P0001** "identity never changes", so it fails at the first assertion.
- **Legacy run:** the first case is `importer = ''` on an all-NULL row. Again the CHECK refuses with 23514 (mixed NULL). So nothing was "accepted" in the first failing cases.
- **Without F1's pairing:** if the state stayed `running`, the mutated trigger would raise P0001 "leaves only the running state …". The message pin would still fail. So "caught only because of F1" was an overstatement, as evidence 23 says.
- **What F1 guarantees:** with a correct trigger, the identity rule raises before the transition rule or the CHECK is reached. F1 makes this independent of rule order.
- **Honesty:** evidence 23 §B.1 quotes evidence 22's wording ("is then accepted"; "caught only because F1") and corrects it. It does not claim evidence 22 was accurate, and it keeps the correct count (Failures: 2).
- **Scope of "accepted":** later cases in the same tests (value → `other-value`; legacy → all VALID) *would* be accepted under M2, but they are never reached. Evidence 23's "nothing was accepted in those cases" refers to the first failing cases, so it is correct.

**R43-2: the exception message (Review C).** VERIFIED
- **New text:** "A run's {field} must not be empty or consist only of ASCII whitespace, must be valid UTF-8, and must not contain NUL."
- **The wording states the rule correctly:**
  - "at least one character outside the six ASCII whitespace characters" is the same as "not empty and not only ASCII whitespace";
  - the `/u` flag means valid UTF-8;
  - there is an explicit NUL clause.
- **The new test:**
  - It pins the exact message for `importer` (`"\f"`, which `ActorId` accepts), `resolutionRef` (`' '`) and `partRef` (`"a\0b"`).
  - It does this by catching `\InvalidArgumentException` specifically, so it also pins the exception class.
- **Matrix:** the data providers are unchanged.
- **My run:** `RunInputsTest` OK (54 tests, 84 assertions); with `--filter` on the new test, OK (1 test, 3 assertions).
- **Guide 11:** quotes the new message verbatim. Consistent.

**R43-3: guide 09 (Review D).** VERIFIED
- `$inputs = new RunInputs(ActorId::fromString($importer), $resolutionRef, $partRef)` is built before `underLock`.
- The closure is `use ($lifecycle, $inputs)`.
- `open($lease, RunState::Running, null, $inputs)` matches `ImportLifecycle::open(ImportLease, RunState, ?string, RunInputs): string` (`ImportRunLifecycle.php:59`).
- `underLock(TenantId, string, \Closure)` matches line 41.
- No variable inside the closure is undefined. `$importer`, `$resolutionRef`, `$partRef`, `$o` and `$package` are free context variables of the snippet, in the guide's existing style.
- No 4.4 behaviour is introduced; the comment still says "Step 5 executes rows here".
- Guide 11 matches the current `RunInputs` contract.

## 5. O-1, O-3, O-4, O-5
**O-1: `ActorId` refuses `"0"`.** VERIFIED by a read-only `php -r` with the vendor autoloader:
- `ActorId::fromString("0")` throws `DomainException: ActorId cannot be empty`;
- `RunInputs::isRunInputValue("0")` returns `true`.

The responsibility is correctly given to `ActorId` (`empty(trim())`, Shared, unchanged since `c5c7f1ed8`), not to the run-input rule.

**O-3: per-column CHECK tests (central).**
- **Isolation:** each data set (`importer only`, `resolution_ref only`, `part_ref only`) starts from `self::VALID` and replaces one column with `' '`, `"\x0B"` and `" \t\r\n"`, one after another. VERIFIED (code)
- **F2 discipline:** each value goes through `assertCheckRefuses` → `belowTheTrigger`:
  - `beginTransaction`;
  - `SET LOCAL session_replication_role = replica`, which bypasses the trigger;
  - one bound INSERT through `assertRefusedByDatabase`;
  - `rollBack()` in `finally`;
  - no `$db->transaction(closure)`.

  Within each transaction nothing follows the refused statement; the next value opens a new transaction. VERIFIED (code)
- **SQLSTATE and constraint:** each case asserts SQLSTATE `23514` against `errorInfo[0]`, and `org_import_runs_inputs` as a substring of the message (see OBS-2). VERIFIED (code)
- **Inserted rows:** they are `refused` with a reason and `ended_at`, so no other CHECK applies. The column under test is the only one that can fail.
- **Planted faults Q1–Q3, by inference:**
  - Removing the term `AND <col> ~ '…'` leaves the other two regex terms and all three `IS NOT NULL` terms.
  - For Q1 (importer term removed), the `importer only` data set (importer = `' '`, others valid) is then accepted by the CHECK. The helper reaches `self::fail("the database accepted …")`, and the data set fails.
  - The other two data sets keep a whitespace value in a column whose term is intact, so they still get 23514.
  - So each fault is caught by exactly its own data set. Q2 and Q3 follow by symmetry.
  - The pre-existing matrix puts the same value in all three columns, so it would still be refused by the two remaining terms and would miss each Q fault. Evidence 23 correctly marks this as reasoning, not a run.
- **From committed evidence only (NOT observed by me):** Q1–Q3 each gave exit 1 with `Failures: 1` in its own data set. Restoration was checked with `sha256sum -c`, and `git diff` was empty after Q3. These are consistent with my inference and with the current hash and git state, which I verified.
- **I did not repeat any mutation.**
- **My run:** the class passed with 27 tests: the 24 earlier tests plus 3 data sets.

**O-4: P1 kept the NUL clause.** VERIFIED by reasoning:
- PHP `trim` strips `" \t\n\r\0\x0B"` but not `\f`.
- Under `trim($v) !== '' && !str_contains($v,"\0")`, `"\f"` and `"\xFF"` become accepted when they should be refused. `"\0"` and `"a\0b"` are still refused.
- That gives 2 divergent values × 3 tests that use the matrix or importer-layer values (`matrix` ×2 and `importerLayers`) = **6**. Replacing the whole expression would add `"a\0b"`, giving 9.
- The historical run output is recorded only, not observed.

**O-5: errors and failures.** The RED output is not available to me; I did not reconstruct it. By reasoning over the original 24 tests against a schema without the columns:
- **Failures (12)**, every one an `assertRefusedByDatabase` that got 42703:
  - 1 partial-NULL case;
  - 8 refused matrix cases;
  - 1 trigger-INSERT test;
  - 1 state-first test;
  - 1 legacy UPDATE test.
- **Errors (12):**
  - 11 uncaught 42703: the accepts test, 8 accepted matrix cases, the update-with-inputs test, and the pre-500500 test;
  - 1 `RunInputs not found` (the lifecycle test).
- This matches evidence 23 §B.4: 12 errors (11 + 1) and 12 failures. "Mostly" in "mostly assertRefusedByDatabase" understates: by my inference all 12 are of that kind (OBS-3). The lock-test RED (10 errors, 1 failure) is recorded only.

## 6. Test and PostgreSQL rerun results (my runs, at `14d905870`)
| Run | Result | Passed / failed / errors / skipped |
|---|---|---|
| Unit `RunInputsTest` | OK (54, 84) | 54 / 0 / 0 / 0 |
| Unit `ImportRunLifecycleTest` | OK (9, 22) | 9 / 0 / 0 / 0 |
| Unit `tests/Unit/Contexts/Organisation` | OK (532, 1086) | 532 / 0 / 0 / 0 |
| Arch `ArchitectureRatchetTest` | OK (20, 1370) | 20 / 0 / 0 / 0 |
| Arch `OrganisationImportBoundaryTest` | OK (5, 12) | 5 / 0 / 0 / 0 |
| Arch `OrganisationImportCallerTest` | OK (13, 13) | 13 / 0 / 0 / 0 |
| Arch `OrganisationMigrationSetTest` | OK (4, 29) | 4 / 0 / 0 / 0 |
| Arch full suite (optional) | **NOT RUN** | not run (see below) |
| PG `PostgresImportRunInputsTest` | exit 0, Tests 27, Assertions 108, Deprecations 1 | 27 / 0 / 0 / 0 |
| PG `PostgresImportRunLockTest` | exit 0, 29 / 108 (baseline held) | 29 / 0 / 0 / 0 |
| PG `tests/Feature/Contexts/Organisation` | exit 0, 185 / 667 | 185 / 0 / 0 / 0 |
| PG F3 `OrganisationMigrationsTest` | exit 0, 6 / 63 | 6 / 0 / 0 / 0 |
| PG F3 `MigrationApprovalPostgresTest` | exit 0, 17 / 117 | 17 / 0 / 0 / 0 |
| PG F3 `Governance/Organisational` | exit 0, 105 / 462 | 105 / 0 / 0 / 0 |

- **Harness:** `scripts/testing/membership-pg.sh`, image `docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822`. Server `15.19 (Debian 15.19-1.pgdg13+2)`, taken from `run.txt`.
- **Exit codes:** all six `suite.exit` files are 0. No run printed a "skipped" line.
- **Where the output is:** the scratchpad, `verify43r/pg1…pg6`.
- **Matches evidence 23 §F:** every count.
- **The one deprecation per run:** the output does not show where it comes from. Its attribution to `config/database.php:66` is recorded, not observed.
- **Full Architecture suite:** not run. It targets `127.0.0.1:5432`, and I chose not to risk it connecting to a local or harness database. The four named architecture files passed. Evidence 23's recorded result for the full suite (0 failures, 72 × 08006) is recorded only, not observed.

## 7. DDD and bounded-context assessment (Review H)
VERIFIED: the remediation makes no architecture change.
- Organisation still owns the import workflow.
- There is no Membership code.
- Governance and Identity are reached only as before: the published C-1 types as plain strings, and the Shared `ActorId`.
- No new context, aggregate, domain service, port or dependency direction.
- No duplicated authoritative facts; attestation semantics are untouched.
- Migration 500500 is untouched; forward-only and add-only hold.
- 4.3 still ends before the 4.4 command and handler.

I have no architecture concerns.

## 8. Evidence accuracy and traceability
- **Evidence 23** matches the code, the hashes, the diff and my reruns in every point I could check.
- It separates what was measured from what was reasoned (Q1–Q3 against the old matrix is marked "Not measured").
- It preserves evidence 22, and its checksum entry is correct.
- It states that no EKS input was received.
- Commit traceability is intact. The `14d905870` subject names D-480, R43-1…3, O-1 and O-3…5, and PBDIGIT-433.

## 9. Findings
- **OBS-1 (OBSERVATION).**
  - **Where:** the main tree's HEAD and working tree moved during this verification (`68df5ac6b` → `66314efc9`; knowledgeos files only).
  - **Why it matters:** none for 4.3. It is concurrent work by another session.
  - **Disposition:** none. **Principal action:** no.
- **OBS-2 (OBSERVATION).**
  - **Where:** `OrganisationCalendarPostgresTestCase.php:145`. The constraint name is asserted as a substring of the message, not from a structured field.
  - **Why it matters:** it is adequate, because a PostgreSQL 23514 message names the violated constraint. It would also accept a constraint whose name has `org_import_runs_inputs` as a prefix (none exists).
  - **Disposition:** none; at most a note for later. **Principal action:** no.
- **OBS-3 (OBSERVATION).**
  - **Where:** evidence 23 §B.4, "Failures (12): mostly `assertRefusedByDatabase` …".
  - **What:** by my inference all 12 failures are of that kind. This understates the case; it is not wrong.
  - **Disposition:** none. **Principal action:** no.

No BLOCKER, MAJOR or MINOR finding. Claims recorded but not observed by me: the RED outputs, Q1–Q3 RED and restoration, the P1/M2 historical runs, and the full Architecture suite result.

## 10. Decisions remaining with the Principal
- **D-481:** acceptance of slice 4.3 and closure of R43-1, R43-2 and R43-3. Nothing is delegated to me. My recommendation is that the evidence supports closure.
- **D-482:** any authorisation of slice 4.4. Nothing is delegated to me, and I started no 4.4 work.
- O-2 remains an observation; O-6 (the full default suite) is deferred to 4.5, as D-480 records.

**EKS:** no EKS instruction or hook input was received during this verification.
**Boundary:** I made no edits, staged nothing and committed nothing. I left no probe files in the repository and used no development database. The only tracked change is `bootstrap/cache/services.php` in the worktree, rewritten by the test runs and left unrestored as instructed. Temporary files are only under the `verify43r` scratchpad.
