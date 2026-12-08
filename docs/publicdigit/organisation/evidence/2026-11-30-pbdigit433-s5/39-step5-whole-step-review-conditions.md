# 39: Step 5 as a whole — the review conditions (D-511)

## Scope and authority
- **D-511** (the Principal, 2026-12-08): Step 5 is accepted with conditions.
  - This evidence corrects evidence 38. It is records only; no code is changed.
  - Every carry-over is named for the Step 6–8 plan.
- **Review:** `docs/publicdigit/architecture/reviews/2026-12-07-pbdigit433-s5-step5-whole-step-review.md` (main tree, `7a70a9e1e`), ACCEPT WITH CONDITIONS.
- **Baseline:** worktree `9a7367452`. **No production or test file is changed by this evidence.**
- S-5 Steps 6–9 are NOT authorised. **EKS:** no EKS input.

## A. Corrections to evidence 38 (evidence 38 is not rewritten)
1. **§B.2, "step b keyed on the outcome name instead of R = null" (R5X-3):** evidence 38 called this an equivalent mutant and did not plant it. **That was wrong.**
   - The equivalence holds only for the form `$decision === 'issue-reference'`.
   - In its natural form, `if ($personRef === null)` → `if ($a->outcome === PersonCommandOutcome::RecordedReferencePending)` (the reviewer's scratch file `840ab9ac…`), it is **killed**: 7 errors, among them:
     - `test_identity_unavailable_waits_with_e_and_a_re_run_issues_the_reference`;
     - `test_crash_window_a_after_s3_committed_the_record`;
     - five property seeds.
   - Its status is **killed**, not "equivalent".
2. **§B.3, "No dedicated unit test plants a lost lock on the final `end`" (R5X-1):** inaccurate.
   - A dedicated test exists (`ImportRowExecutorTest.php:572-583`), but it **cannot detect a violation**. Its double (`ExecLock::$loseOnEnd`) makes every later `end` lose the lock too, so a forbidden second `end` is never recorded.
   - The replayed `finish()` mutant (`01bd6b67…`) passes that test and is killed only by property seeds 23 and 701.
   - The conclusion, "protected by the property test only", stands.
3. **§B.2, "a step wrapped in a transaction" → 5.3 M6/M12:** this is a **partial** mapping. M6 and M12 detect S-3 and S-4 calls inside `protect`, not a plain transaction opened around S-4 by the executor. That form was not planted in Step 5.
4. **§C, "Known limits carried forward",** omitted the observations D-501 (3) keeps on record. Their status today:

   | Id | Observation | Status at `9a7367452` |
   |---|---|---|
   | R53-5 | S5V-3 (a kept intent governs) is tested only for the recording date; not with another cited part or another importer | **live**, carried to Step 8 |
   | R53-6 | the adapter's `fingerprintOf` ran inside `protect` | **resolved by D-501 C1**: the intent and its fingerprint are built before and outside `protect` (evidence 32) |
   | R53-7 | `execute()` catches `ImportLockLost` by type, while `own()`, `external()` and `finish()` classify by the exception chain; a wrapped `ImportLockLost` would reach the generic catch, which attempts an `end` | **live, latent** (no producer today), carried to Step 6 |
   | R53-8 | the undisclosed reading (a) in the 5.3 preparation §9, and the plan tensions S-1 and S-2 | S-2 corrected (evidence 32 §G); S-1 and reading (a) **stay on record** |
   | R53-9 | evidence 31 §B stated the c0 path wrongly, and omitted deprecation counts | **corrected** by evidence 32 §B |

## B. Carry-overs for the Step 6–8 plan (D-511)
None is a production change now. Each must be named in the plan for S-5 Steps 6–8, when that plan is prepared under its own authority.

| Id | What | Proposed step |
|---|---|---|
| R53-7 | make the `ImportLockLost` catch in `execute()` chain-based, or guard against wrapping it | Step 6 (guards) |
| R5X-7 | the run-end predicate against the report's `outcome-unknown`: a kept-intent row with a final result at a or b, including a person record removed between runs | Step 7 (crash recovery) |
| R5X-9 | PostgreSQL integration paths:<br>• crash windows c/d resent through the real adapter and S-4;<br>• an S-4 refusal through the handler (authority-date, then a later day → recorded);<br>• a run-failing refusal end to end;<br>• two packages of one organisation;<br>• two-organisation isolation end to end;<br>• the two-connection race (S5R-11) | Step 7 |
| R5X-1 | a dedicated test of the lock-loss rule in `finish()` (one `end` call; the very lock-loss instance propagates) | Step 8 |
| R5X-2 | own-store failure tests for the `keptIntents` read, the holdings read and the `freeze` write and re-read | Step 8 |
| R5X-5 | the re-validation reason against the results' `reason` CHECK (`invalid-shape:<field>` would fail `^[a-z][a-z0-9_-]{0,63}$` and block the package; reachable only after a validation-code change): normalise, or pin the reachable reasons | Step 8 |
| R5X-6 | a table-driven run failure whose `end(failed, <reason>)` itself throws loses the original reason: a test and a plan note | Step 8 |
| R53-5 | S5V-3 with another cited part and another importer | Step 8 |
| — | the plan faults Step 5 did not plant: a plain transaction around S-4, a contact written on an existing record, the run end without CAS, the executor naming an Identity type | Step 8 |
| PBDIGIT-443 | the report's snapshot consistency (open backlog item) | Step 7, if the Principal wants reports taken during a run |

## C. Also on record (not acted on)
- R5X-8: `ImportExecutionResult::$state` is the attempted state, also when `ended` is false; documented.
- M5 (5.4), M9c/M9d (5.3), R54-7, R55-7, R55-8, and the single not-yet-attempted counting guard (D-509).
- PBDIGIT-432 (the 15 pre-existing failures of the full isolated suite).

## D. Check
This file changes no code. The worktree's `app/` and `tests/` are identical to `9a7367452` (`git status` lists only this file and `SHA256SUMS`).

**This evidence implies nothing about Steps 6–9, S-5's acceptance, merge, push or production use.**
