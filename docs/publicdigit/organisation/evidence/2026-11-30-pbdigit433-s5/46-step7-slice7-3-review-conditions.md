# 46: Step 7, slice 7.3 — the Step 7 review conditions (D-520)

## Scope and authority
- **D-520** (the Principal, 2026-12-08): Step 7 is accepted with conditions. Slice 7.3 is authorised, test-only, in the two Step 7 test files: R7-2, R7-3, R7-5, R7-6 and R7-7, with the R7-1 and R7-4 wording narrowed.
- **PBDIGIT-444** is opened for the production observation behind R7-1.
- **Review:** `docs/publicdigit/architecture/reviews/2026-12-08-pbdigit433-s5-step7-independent-review.md` (main tree, `e3a3cafcb`).
- **Baseline:** worktree `9800e255c`. **No production file changed.**

## A. Files
| File | Change | sha256 |
|---|---|---|
| `tests/Feature/Contexts/Organisation/Import/ImportRecoveryPostgresTest.php` | the later day observed; a freeze counter on window c's re-run; the kept intent asserted after window d; the overrides row-targeted or their order dependence disclosed; the personal-data docblock narrowed. New test-only classes: `CountingRowStore`, `RecoveryRecorder::spy`; `FixedOrganisationClock` counts its reads | `4b3c6eef4a376613bc541880149db14450417ab22c12e5191814c46bfe8909b4` |
| `tests/Feature/Contexts/Organisation/Import/ImportConcurrencyIsolationPostgresTest.php` | the two backends' `pg_backend_pid()` asserted different; `InterleaveRecorder` targeted at `pkg-one` r-001's member id | `ef412e0e869dbda33e4aad4b76eb1f641d8ebdc5435009c40c25ef725e314268` |
| `developer_guide/organisation/13_…md`, `00_index.md` | parts 4 and 5 corrected | — |

## B. The conditions
| Finding | Change |
|---|---|
| **R7-2 (MAJOR)**, the later day | `FixedOrganisationClock` counts its reads. The test asserts:<br>• ≥ 1 read in run 2;<br>• the later instant lies after the zone's establishment (2026-01-10, plan §I);<br>• the later instant is another organisation day;<br>• run 2's **sent** intent (`RecoveryRecorder::spy`) carries the **first** day.<br>The stored-intent self-comparison stays only as "one intent". |
| **R7-3**, the kept intent governs | window c's re-run runs over `CountingRowStore`, and **`freezes === 0`** is asserted: the kept intent is used, not merely returned by "first writer wins" |
| **R7-5**, window d | after the failing run, **one kept intent** (`released_at IS NULL`) is asserted |
| **R7-6**, the race | the two connections' `pg_backend_pid()` are asserted **different** |
| **R7-7**, targeting | • `RecoveryRowStore` fires only for its named row (`r-001` by default);<br>• `InterleaveRecorder` fires only for the intent whose member id is `pkg-one` r-001's;<br>• `RecoveryRecorder` (one-row packages) and `RecoveryReferences` (a person entry is not known before S-3 creates it) fire on the first call; this is **disclosed** in their docblocks, not targeted |
| **R7-1 (MAJOR)**, wording | the personal-data test's docblock and guide 13 part 4 now say it proves the **logs** and the **report** legs only. The exception leg sees only the staged exception, and the production S-3 chain is PBDIGIT-444 (open). **Evidence 44 §C's personal-data row overclaimed** ("no name or e-mail in the exception chain"); this evidence corrects it. |
| **R7-4**, wording | window b's "S-3 answers `issued`" is marked as by reading, not asserted (guide 13). **Evidence 44 §C's window-b row overclaimed**; corrected here. |
| **R7-11** | accepted by D-520 (4): the synthetic strings in evidence 44 |

**RED:** the new assertions pass on the unchanged production code, by design. Their proof is §C.

## C. Faults (temporary worktrees at `9800e255c` with the new test files; run in the isolated harness, the pinned image; each file restored and its hash checked; the worktrees removed)
| # | Fault | File (before hash) | Mutated hash | Result |
|---|---|---|---|---|
| X1 (the review's) | `if ($kept !== null) {` → `if (false) {` (the executor ignores the kept intent) | `ImportRowExecutor.php` (`015fc340…`) | `72ebaff8518e2c6750bdb6171c8de3fe2b9ebd19333b7243d0ca51f54e18e501` | **killed:** window c, "Failed asserting that 1 is identical to 0" (one freeze). Before slice 7.3 it survived. |
| X2 (test-side, the review's) | the `instance(OrganisationClock::class, $clock)` line removed | the recovery test (`4b3c6eef…`) | `fcb1b701c8d5c40bcd15ffba84f58565291fe153b88c964e886c35a4bffc2bbd` | **killed:** the later day, "0 is equal to 1 or is greater than 1" (no clock read). Before slice 7.3 it survived. |
| X7 (test-side, the review's) | before the race, `DB::connection(self::SECOND)->setPdo($this->db(self::A)->getPdo())` (the same backend) | the concurrency test (`ef412e0e…`) | `0f82115cc862d7645706798c4399b381330779ca140233067660cdc0f97f48c5` | **killed:** the race, "Failed asserting that 89 is not identical to 89" |

**A slip, disclosed:** the first X7 attempt used another staging (`DB::extend`, mutated hash `7abdee51…`) with the PHPUnit filter `race`, which matches no test name. The harness reported **"No tests executed!"**. It was caught from the empty result and re-run with `--filter another_backend` and the staging above; it is not counted.

**R7-5 is pinned by assertion only:** no single-line production fault was planted for "an exception releases the kept intent" in window d. The related fault F71-2 (release on an S-4 wait) is killed by window c (evidence 44).

## D. Regression
- **The two Step 7 files** (the harness): recovery `Tests: 10, Assertions: 91`; concurrency `Tests: 4, Assertions: 40`; `suite.exit` 0 each.
- **Organisation PostgreSQL directory:** `Tests: 248, Assertions: 1112, Deprecations: 1`, `suite.exit` 0. That is 248 before; the assertions rose from 1104 to 1112.
- **Not run:** unit and Architecture (no unit, architecture or production file changed).
- **`bootstrap/cache/services.php`:** restored after the runs; not committed.

## E. Next
A short independent check of slice 7.3 (D-520 (5)), then the Principal closes Step 7.
