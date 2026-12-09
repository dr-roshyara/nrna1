# 57: S-5 Step 9 — the review's conditions (records and one regression run)

## Scope and authority
- **D-530** (Step 9, review only). The review is `docs/publicdigit/architecture/reviews/2026-12-09-pbdigit433-s5-step9-independent-review.md` (main tree `12fb5fc29`, `0b86e03a1`): ACCEPT WITH CONDITIONS for development and test.
- **This file** records the review's conditions 1–4.
- **Records and one test run only:** no code, test, migration or plan change. The acceptance of S-5 is **not** decided here; it is the Principal's (D-531, pending).
- **Worktree HEAD:** `ed39d5212`.

## A. Condition 1: the full isolated suite, completed (S9-7)
- **The reviewer's run** (`step9/pg-full`) was cut off: its `suite.txt` stopped at 07:04 with no `suite.exit`, and no harness process remained. The block of `E` near test 715 was never completed. **Its cause is not established**; the re-run below does not show it.
- **Session A's re-run:**
  - **Command:** `bash scripts/testing/membership-pg.sh`, with no path, on the pinned image. It ran **alone**; at the check, `pgrep` showed a single harness.
  - **When:** 2026-12-09, at `ed39d5212`.
  - **Result:** `Tests: 815, Assertions: 20302, Failures: 15, Deprecations: 1`, `suite.exit` 1. **No `E` (error) anywhere** in the progress lines.
  - **Failing names** (`57-step9-conditions/fullpg-step9-rerun-failing.txt`): sha256 `1063e62a…412a`, **byte-identical** to evidence 56 `fullpg-now.txt` and to the PBDIGIT-429 B0 baseline (= PBDIGIT-432).
- **R8-4, new fact:** three runs over the same test files give three assertion totals:
  - 20206 (B0, main tree);
  - 20202 (evidence 53);
  - 20302 (this run).

  So the total **varies from run to run**. That supports run-dependent behaviour (PBDIGIT-432's order-dependent failures, and one timing budget) over a code difference. **The cause is still not established.** R8-4 remains open, and the count must not be used as a regression signal.
- **The suite has no Organisation directory.** Organisation's PostgreSQL tests: 249/1120, reproduced independently by the reviewer at `ed39d5212`.

## B. Condition 2: PBDIGIT-444, demonstrated (S9-1), and its scope (S9-2)
- **The reviewer's probe:** kept here as `57-step9-conditions/pbdigit444-probe-test.php.txt` (a `.txt` copy, so it is never picked up as a test; synthetic `.test` addresses only) and `pbdigit444-probe-suite.txt`.
  - **Staging:** a test-only Identity override returns a person reference already held.
  - **Chain:** `PersonRecordIntegrityFailure → Illuminate\Database\UniqueConstraintViolationException → PDOException`.
  - **Result:** the chain contains the **e-mail: YES**; the **name: no** (the UPDATE path in `ReferenceCompletion`). The run is `failed / unexpected-exception`. The output prints class names only.
  - **Not re-run by Session A.**
- **Scope extension (S9-2, by the reviewer's reading; not run):** the same mechanism exists in:
  - `RecordPersonHandler.php:78`: an unexplained `PersonRecordConflict` re-thrown; the INSERT path carries name and e-mail;
  - **S-5's own `PostgresImportStore::save`**: a database error during the row INSERTs is wrapped with the `QueryException` as previous, and the handler does not catch it.
- **Recorded in** `docs/publicdigit/backlog/PBDIGIT-444-…md` (main tree), with: **"no production entry point, logger or exception reporter before resolution"**.

## C. Condition 3: S9-3, S9-4, S9-5 recorded as limits
- **S9-3:** the parent plan §6.5 promised a test guard refusing non-`.test` addresses in the S-5 tests. **It does not exist.** Every e-mail in the Organisation tests ends in `.test` today, but nothing enforces it. A deviation; later work only under its own GO.
- **S9-4:** disclosed in guide 13 part 9. External S-3 and S-4 calls are not lock-proven; a silent reconnect lets them continue until the next protected write raises `ImportLockLost`; safety rests on idempotency.
- **S9-5** (extends R8-9): a stricter People value-object rule can permanently fail every run of a package whose rows have kept intents. Hypothetical (it needs a People change); an input to the versioning rule.

## D. Condition 4: the production gates, restated as acceptance limits
1. **Synthetic data only.** The stored package keeps names and e-mails, and triggers forbid erasure (S5P-15, caveat E). Real data needs the **retention/erasure decision**.
2. **PBDIGIT-444, including S9-2,** resolved before any production entry point, logger or exception reporter.
3. **Entry-point authorisation (S9-6):** the handler does not authorise whoever triggers the import (D-387, D-455). Any entry point needs an authorisation design first.
4. **The connection-pooling premise:** the run lock needs a direct or session-pooled connection, never transaction pooling. Not verified for any deployment.

## E. The complete limits list for the acceptance decision
- **From D-529 (3):**
  - PBDIGIT-443 (with S9-8: `runs()` reads on the default PDO);
  - the evidence 54 deviations, as corrected by evidence 55 (read order: evidence 56);
  - R5X-6;
  - the two reason spellings;
  - R8-9.
- **From Step 9:** S9-1/S9-2 (PBDIGIT-444); S9-3; S9-4; S9-5; S9-6; the §D gates.
- **R8-4:** open (§A).
- **D-495:** the `MembershipLedgerIsolationTest` file-level allowance for the recorder (pending PBDIGIT-398).
