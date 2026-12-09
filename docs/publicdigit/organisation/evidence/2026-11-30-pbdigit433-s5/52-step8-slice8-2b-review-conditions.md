# 52: Step 8, slice 8.2b — the slice 8.2 review conditions; slice 8.2 closes (D-526)

## Scope and authority
- **D-526** (the Principal, 2026-12-09, "Fix-up 8.2b, PG in 8.3"; main tree `6eccc22b5`), after the review (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit433-s5-step8-slice8-2-independent-review.md`, `2c013365f`, ACCEPT WITH CONDITIONS).
- **Test and documentation only,** plus a **docblock-only** change to `ImportRowExecutor::storableReason` (R82-5). No executable production line changed.
- **Baseline:** worktree `c7f2b109b`.

## A. Files
| File | Change | sha256 |
|---|---|---|
| `app/Contexts/Organisation/Application/Import/ImportRowExecutor.php` | the `storableReason` docblock only: narrowed to the pinned reasons (R82-5); the two spellings named (R82-1) | before `60089629389473efa730c47fee9333200ca2a5f9171e48981cdeeac694f0397e`, after `154a0d332fe94a354d883266cfef2612d65c3485dee2e397ca77d50b3796cbf0` |
| `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php` | `REASON_CHECK` gains `D` (R82-3); the guard counts call sites and `RowOutcome::of(` reasons (R82-4); multi-capital samples (R82-2) | `ac1f4adf3106d0c8e2ef467e158236f7b7c809bedfb62689b703d2e0e715bd09` |
| `developer_guide/organisation/13_…md` part 7 | pitfalls for R82-1 … R82-5; traceability | — |

**The `git diff` of the executor between `c7f2b109b` and this commit touches only lines inside the docblock.**

## B. The conditions
| Finding | Change |
|---|---|
| **R82-1** (condition) | **Recorded:** a `PackageImportReport` can show the snapshot's raw `validationReason` (`invalid-shape:startDate`, part of fp(V)) beside the stored mapped `reason` (`invalid-shape-start-date`). There is no consumer today, and this is not a regression (the write failed before 8.2). A single vocabulary is **not decided** (D-526 (4)). Recorded in guide part 7 (Pitfalls), the docblock, and here. |
| **R82-2** (condition) | The guard asserts `aBC` → `a-b-c`, `x:yZw` → `x-y-zw`, and `invalid-shape:aBCd` → `invalid-shape-a-b-cd`. |
| **R82-3** (condition) | `REASON_CHECK = '/^[a-z][a-z0-9_-]{0,63}$/D'`. Checked: `preg_match` on `"abc\n"` returns 1 without `D` and 0 with it. **Evidence 51 §E's "copied from migration 500600:92" was too strong before this change.** |
| **R82-4** | The guard asserts:<br>• the number of `$refuse(`/`$hold(` call sites equals the number of single-quoted literals found;<br>• exactly two `RowOutcome::of(…, $reason)` calls (the closures);<br>• every other `RowOutcome::of(` passes `null`. |
| **R82-5** | The docblock says CHECK-safety holds for the pinned reasons, not for arbitrary strings (`Foo` → `-foo`). |

## C. Faults (scratch copies, scratch bootstrap; every run executed **85** tests; the repository files unchanged afterwards)
| # | Fault | File | Mutated hash | Result |
|---|---|---|---|---|
| R1 (the review's) | `preg_replace(…, 1)`: only the first capital | executor (after the docblock change) | `6ef7cde7f735ba510c45c71408679a9955b8d86d9834ef396df40d385bd8b46c` | **killed:** the guard. It survived before 8.2b. The hash differs from the review's because the docblock changed the base |
| R2 (the review's) | `/[A-Z]+/`: a run of capitals as one | executor | `228c45e4e70a6874f3bb33adaa844d3ad5f79e3dd9f7de02c6597955a1bf4847` | **killed:** the guard. It survived before 8.2b |
| G82-1 | `return $hold('contradictory-term');` → `return $hold("contradictory-term");` | `RegisterValidation.php` (before `c4d3a6a4…568d`) | `1942c7505880b9cab2f27a536a53e5b77ab9c93da348697a390ed92f0541f09c` | **killed:** "every reason call site is a literal" |
| G82-2 | the Importable `RowOutcome::of(…, null)` → `…, $end === null ? null : null)` (a non-`null` reason expression) | `RegisterValidation.php` | `62e5c5807900ee81103350aa2dcddf64970018a9ef0121c0a916f2230b226d08` | **killed:** "no other RowOutcome carries a reason" |

## D. Regression
- **`ImportRowExecutorTest`:** `OK (85 tests, 2833 assertions)`.
- **Organisation unit directory:** `OK (725 tests, 4355 assertions)`.
- **Not re-run:** PostgreSQL and Architecture. The production change is a docblock only; the last runs (evidence 51 §C, 248/1112 and 72) stand.
- **`services.php`:** restored; not committed.

## E. Slice 8.2 closes (D-526 (2))
- **Commits:** 8.2 (`c7f2b109b`, evidence 51) and 8.2b (this commit, evidence 52).
- **Carried into slice 8.3 (D-526 (3)):** a PostgreSQL test writing one mapped `invalid-shape-*` result. It is a condition for closing Step 8.
- **Not decided:** a single reason vocabulary.
