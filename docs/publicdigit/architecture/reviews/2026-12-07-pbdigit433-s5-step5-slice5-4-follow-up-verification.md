# PBDIGIT-433 S-5, step 5, slice 5.4: independent verification of the follow-up (D-505 (3))

- **Commissioned by:** Session A, 2026-12-07.
- **Verifier:** an independent, read-only subagent that did not write the code.
- **Object:** commit `e9e4a687b` on `organisation/s5-thin-import-coordinator`; baseline `337cbb7f9`; evidence 35.
- **Report:** saved below in substance. Session A added only this header.
- **The Principal decides.**

## Verdict: VERIFIED WITH OBSERVATIONS
Commit `e9e4a687b` meets all of D-505's conditions (C1, C2, C3, M9, the rename and evidence 35) and changes no production file. Every mutant hash matches the review's and every mutant is killed. Every re-run count matches the claim. The observations are minor; none is a defect in the conditions.

## Scope
- **5 files touched:**
  - the handler unit test;
  - guide 12 and `00_index.md`;
  - evidence 35 (new);
  - `SHA256SUMS` (+1 line).
- **`app/`:** `git diff --stat 337cbb7f9 e9e4a687b -- app` is empty. The handler (`483e823d…3af2`) and the result (`37a992fe…bca2`) are unchanged.
- **Existing test bodies:** exactly 5 code lines were removed:
  - the old R42-5 signature (the rename);
  - in `Step4RunStore`: `return 'run-1';`, the old `end` docblock, `if ($run !== 'run-1')` and `return true;`.

  No other existing test body changed.
- **Double defaults:** `runId = 'run-1'` (`:626`) and `endWins = true` (`:628`) reproduce the old behaviour. `Step4RunStore` is used only in this file.

## Per condition
- **C1 (M4):** `test_a_lost_end_compare_and_set_is_reported_as_not_ended` (`:370-378`). It asserts `[Completed, false]`. Met.
- **C2 (M2):** `test_the_recording_date_follows_the_pass_today_on_another_day` (`:381-390`). The clock is set to 2026-11-27; the setUp default is 2026-11-25. It asserts a recording date of 2026-11-27 and one clock read. Met.
- **C3 (M10):** `test_a_refused_result_carries_the_release_and_interrupted` (`:393-404`). It asserts `[NotHeld, 2]` on a refused result. Met.
- **M9 (R54-5):** `test_the_run_open_returned_is_the_one_executed_and_ended` (`:406-415`). With `run-7`, the result and the row results carry `run-7`. Met.
- **Rename (R54-4):** done (`:455-456`), with the body unchanged. M5 is still disclosed as surviving.

## Mutation results (scratch copies, scratch bootstrap)
| Id | SHA-256 of the mutated file (matches the review and evidence 35) | Result |
|---|---|---|
| H0 | `483e823db77a0ad49d22f5e67f8d97fb626fd839014a7cc978a663bc27ea3af2` | OK 27/131 |
| R0 | `37a992fe16542fe372b7a25128abf750f60711abdbfc52624468de38865bbca2` | OK 27/131 |
| M2 | `29d65ab10f3ccebb4ab845d1b4c75cc592ace607eb65ce77a34fedb8f7a4a98a` | KILLED (C2 test) |
| M4 | `f97d983e2cc8a9538723ceb6a52fc5d38df590820c4a7ef79beca102c778f312` | KILLED (C1 test) |
| M9 | `4e15dbb1e704b54ff834f036a2f3556b77c0aba6fa2213045b2ed420d705aa49` | KILLED, 1 error (the M9 test; the observed kill comes from the double's `end` guard) |
| M10 | `d51f9f603cb2806af4dcf0dc5464653a859c1b7e228e16477e57a878ec4b367a` | KILLED (C3 test) |
| H1 (replay) | `8738f9e4cfe6322d822faf14736d95be8a63b9417178d8314b1df3455ed596f1` | KILLED, 2 failures, as evidence 35 states |

H2, H3 and H4: not checked by the verifier.

## Test counts and hashes (the verifier's runs)
- **Handler test:** `OK (27 tests, 131 assertions)`. The +9 assertions add up: C1 2 + C2 3 + C3 2 + M9 2.
- **`tests/Unit/Contexts/Organisation`:** `OK (694 tests, 4230 assertions)`.
- **Hashes:** the §A hashes match, and the `35-` line of `SHA256SUMS` verifies.
- **Worktree:** `git status` was clean before and after; `bootstrap/cache/services.php` was not modified.

## Evidence 35: corrections and claims
1. **4219 → 4221:** corrected. The verifier did not re-run the `337cbb7f9` tree; the figure is consistent (4230 − 9 = 4221).
2. **§B item 3 attribution:** corrected; accurate.
3. **"The pass's `today`":** corrected; accurate.
4. **Undisclosed edits:** the PostgreSQL disclosure is accurate (6 `+use` lines and the helpers).
   - **OBSERVATION:** the unit file has 17 `+use` lines and 1 `-use`, so "16 added" is a net figure, while the PostgreSQL "6" counts a replacement as an addition. A counting inconsistency, not a hidden edit.
5. **"Architecture and PostgreSQL not run":** an honest disclosure.

## Overclaims
None of substance. Two wording points:
- the import count above;
- "the double's `end` now refuses any run other than the one `open` returned" implies a new guard. The guard existed before, hard-coded to `'run-1'`; it now follows the configurable id.

## Matters for the Principal
- **Scope:** besides the test file, the commit edits guide 12, the index, evidence 35 and `SHA256SUMS`. These are documentation under the standing Definition of Done, and evidence 35 is named by D-505. Not a scope breach.
- **Still open:**
  - M5 survives, as a disclosed limit.
  - Nobody has checked whether M9 and M2 are killed on PostgreSQL.
  - R54-7, R54-8 and R54-9 remain on record (D-505 (3)).
- **The D-505 (3) precondition for closing slice 5.4 is satisfied.** The closing decision rests with the Principal.
