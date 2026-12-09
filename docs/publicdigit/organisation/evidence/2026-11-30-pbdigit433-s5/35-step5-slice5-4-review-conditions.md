# 35: Step 5, slice 5.4 — the review conditions C1–C3 (D-505)

## Scope and authority
- **D-505** (the Principal, 2026-12-07): slice 5.4 accepted with conditions C1–C3. One test-only follow-up inside slice 5.4's own test files is authorised; no production change.
  - **C1:** kill M4.
  - **C2:** kill M2.
  - **C3:** kill M10.
  - **Also:** kill M9; rename the R42-5 test; this evidence.
- **Review:** `docs/publicdigit/architecture/reviews/2026-12-07-pbdigit433-s5-step5-slice5-4-independent-review.md` (main tree, `4796cb8d8`), ACCEPT WITH CONDITIONS.
- **Baseline:** worktree `337cbb7f9`. Slices 5.5–5.6 NOT authorised. **EKS:** no new EKS input (the slice's briefing is in evidence 34).

## A. Files (full SHA-256)
| File | Change | sha256 |
|---|---|---|
| `app/Contexts/Organisation/Application/Import/ExecuteAttestedImportHandler.php` | **unchanged** | `483e823db77a0ad49d22f5e67f8d97fb626fd839014a7cc978a663bc27ea3af2` |
| `app/Contexts/Organisation/Application/Import/ImportExecutionResult.php` | **unchanged** | `37a992fe16542fe372b7a25128abf750f60711abdbfc52624468de38865bbca2` |
| `tests/Unit/Contexts/Organisation/Import/ExecuteAttestedImportHandlerTest.php` | + 4 tests; one renamed; the double `Step4RunStore` gains `runId` and `endWins` | `8a17b816e7719d852252e5fcdd7ef91e29d3aec88fba136b493542153305e3e9` |
| `developer_guide/organisation/12_…md`, `00_index.md` | part 4 updated | — |

## B. The tests
- **C1 (R54-1, M4):** `test_a_lost_end_compare_and_set_is_reported_as_not_ended`. `Step4RunStore::endWins = false` → `executed`, `[Completed, false]`.
- **C2 (R54-2, M2):** `test_the_recording_date_follows_the_pass_today_on_another_day`. The organisation's clock says 2026-11-27 → the intent's recording date is 2026-11-27, with one clock read.
- **C3 (R54-3, M10):** `test_a_refused_result_carries_the_release_and_interrupted`. A C-1 `not-found` refusal, with `stale = 2` and the release answering `NotHeld` → `[NotHeld, 2]`.
- **R54-5 (M9):** `test_the_run_open_returned_is_the_one_executed_and_ended`. `open` returns `run-7` → the result's run, the end and the row result all carry `run-7`. The double's `end` now refuses any run other than the one `open` returned.
- **R54-4:** `test_r42_5_the_date_check_is_given_the_c1_part_and_the_pass_carries_that_very_instance` is renamed `test_r42_5_the_date_check_is_given_the_c1_part_and_the_intent_cites_it`. Its body is unchanged.
- **RED:** the new tests pass on the unchanged, correct production code, by design; this follow-up adds no behaviour. Their proof is §C.

## C. Faults, replayed on scratch copies (no repository file edited)
| # | Exact change (old → new) | Hash of the mutated file (the reviewer's, where marked) | Result |
|---|---|---|---|
| M2 | handler: `$today = $pre->today ?? throw new \LogicException('A pass carries today (unreachable).');` → `$today = CalendarDate::of(2026, 11, 25); $unused = $pre->today ?? throw …;` | `29d65ab10f3ccebb4ab845d1b4c75cc592ace607eb65ce77a34fedb8f7a4a98a` (reviewer's) | killed: `…follows_the_pass_today_on_another_day` |
| M4 | handler: `executed($run, $ended['state'], $ended['ended'])` → `executed($run, $ended['state'], true)` | `f97d983e2cc8a9538723ceb6a52fc5d38df590820c4a7ef79beca102c778f312` (reviewer's) | killed: `…lost_end_compare_and_set…` |
| M9 | handler: `$run = $this->lifecycle->open(…);` → `$this->lifecycle->open(…); $run = "run-1";` | `4e15dbb1e704b54ff834f036a2f3556b77c0aba6fa2213045b2ed420d705aa49` (reviewer's) | killed: `…run_open_returned_is_the_one_executed_and_ended` (1 error) |
| M10 | result: `withLock` keeps `$release` → `$this->outcome === self::EXECUTED ? $release : null` | `d51f9f603cb2806af4dcf0dc5464653a859c1b7e228e16477e57a878ec4b367a` (reviewer's) | killed: `…refused_result_carries_the_release_and_interrupted` |
| H1–H4 | evidence 34 §D, unchanged scratch copies | as evidence 34 §D | still killed (2, 3, 3 and 3 failing tests) |

**Still surviving, disclosed (R54-4, M5):** a rebuilt `AttestedPart` with the same citation and fingerprints cannot be told from C-1's part through the real executor. The renamed test no longer claims it.

## D. Corrections to evidence 34 (evidence 34 is not rewritten)
1. **§E and the commit subject of `337cbb7f9`:** "690 tests, 4219 assertions". That run predates the two NotHeld assertions in the release test. The committed tree gives **690 / 4221**, as the reviewer found.
2. **§B item 3 (`Step4Lock::releaseAnswer`) does not follow from D-504 G-2.** It is a test-strength edit that makes S5G-3 testable and kills H1. It lies outside the §B list and is disclosed here.
3. **Also outside the §B list, and not disclosed in evidence 34:**
   - the 16 added `use` imports in the unit file;
   - in the PostgreSQL file, 6 added imports and the new private helpers and constant `latestResults`, `submitAndAttestTheE2ePackage`, `e2eRecords` and `E2E`.

   They support the new end-to-end and waiting tests that §H 5.4 authorises.
4. **§B "the executor uses the pass's `today`":** at `337cbb7f9` the tests showed only that `today` equals the clock's value, with no second read (M2 survived). It is proven now (§C, M2).

## E. Regression
- **`ExecuteAttestedImportHandlerTest`:** `OK (27 tests, 131 assertions)`.
- **Organisation unit suite:** `OK (694 tests, 4230 assertions)`.
- **Not run (test-only change to a unit test file):**
  - Architecture suite;
  - PostgreSQL. Their last results are in evidence 34 §E.
- **`bootstrap/cache/services.php`:** not modified by these runs (`git status` clean apart from the test file).

## F. Not acted on
R54-7 (`PreCheckResult`'s dead members), R54-8 and R54-9 stay on record (D-505 (3)).

## G. Closing
Slice 5.4 closes after a short independent verification of this follow-up, by the Principal (D-505 (3)).
