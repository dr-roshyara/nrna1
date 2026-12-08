# 48: Step 8, slice 8.1 — the executor's unit gaps (D-522)

## Scope and authority
- **D-522** (the Principal, 2026-12-08, "GO for S-5 slice 8.1"; main tree `319d4674f`): test-only, in `ImportRowExecutorTest.php` and its doubles. R5X-1, R5X-2, R53-5, R5X-6 (J-5 (a)), R6-4.
- **Baseline:** worktree `4950ff6f0`. **No production file changed.** The executor's hash stays `015fc340e5b14e080dc04805b649af0fbdfdfed91c5c93319a4efaedb3f21261`.

## A. Files
| File | Change | sha256 |
|---|---|---|
| `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php` | 7 new tests; switches `ExecRowStore::$failKeptIntents`, `$failFreeze`, `ExecHoldings::$failOf`; `ExecRecorder::$sent` | `bf676154b014a76af3f282ab255a280c4ede4777cb9479bdd42e20497fdb4388` |
| `developer_guide/organisation/13_…md` (part 6), `00_index.md` | the guide | — |
| main tree: the plan §C.3 item 3 | the R5X-6 plan note (J-5 (a)) | — |

## B. The tests
| Finding | Test | Assertion |
|---|---|---|
| R5X-1 | `test_a_once_only_lock_loss_on_the_final_end_makes_exactly_one_end_call_and_propagates_that_loss_r5x_1` | the store's once-only `ImportLockLost` on the final `end`: `endCalls === 1`, the same instance propagates, no end recorded |
| R5X-2 | `test_a_kept_intents_read_failure_fails_the_run_own_store_failure_r5x_2` | `[[run-1, failed, own-store-failure]]`, the same instance, no S-4 call |
| R5X-2 | `test_a_holdings_read_failure_fails_the_run_own_store_failure_r5x_2` | as above |
| R5X-2 | `test_a_freeze_failure_fails_the_run_own_store_failure_even_when_transient_r5x_2` | a transient (40001) `freeze` failure: as above |
| R53-5 | `test_a_kept_intent_governs_a_re_run_citing_another_part_and_naming_another_importer_r53_5` | run 2 cites `res-b`/`p-att-2` and names `importer-2`; the sent r-001 intent is the kept object (`res-a`, `p-att`, `importer-1`), sent once; `redundantFreezes === 0`; r-001 recorded |
| R5X-6 | `test_a_table_failure_whose_end_throws_loses_the_table_reason_pinned_r5x_6` | **pinned limitation:** `idempotency_key_conflict`, then the first `end` throws: `endCalls === 2`, the run says `own-store-failure`, the first end's exception propagates with no previous and no table reason, the intent is kept |
| R6-4 | `test_a_transient_exception_reaching_the_outer_catch_fails_the_run_unexpected_exception_r6_4` | a transient (40001) `fingerprintOf` failure: `[[run-1, failed, unexpected-exception]]`, the same instance |

**RED:** declared GREEN-at-once (D-522: test-only gaps over behaviour the executor already has). On the unchanged executor, all 7 pass; a RED would have been a production defect and a stop-and-report. Their proof is §C, one planted fault per test.

## C. Planted faults (scratch copies of `ImportRowExecutor.php` loaded through a scratch bootstrap; the repository file's hash checked unchanged afterwards; every run executed all 77 tests)
| # | Fault | Mutated hash | Result |
|---|---|---|---|
| F81-1 | `finish()`: the `LockLost` rethrow removed (a lost lock treated like any end failure) | `2dd7afcb1c28d3e9a7a1a65ad91517d8a4e0c7df7a00ceec3b565b1ede2eed53` | **killed:** R5X-1 "2 is identical to 1" (also the seeded property test). **The older `test_the_final_end_losing_the_lock_…` passes under this fault**, which confirms the gap |
| F81-2 | the kept-intents read outside `own()` | `b1d73c93efb16945bf59b6fda55e7a61ee16d516a4f5b97480f4bc5f38e5bc6d` | **killed:** the kept-intents test only |
| F81-3 | the holdings read outside `own()` | `45903730bcb2fa39cabe192b7461ff50680ba4c39e7f614b41f9badc583ef710` | **killed:** the holdings test only |
| F81-4 | `freeze` through `protect` directly, outside `own()` | `c3873121d30000fdba56157d80723d1612fabffc1cc0a1cb8a029dce70f1d18f` | **killed:** the freeze test only |
| F81-5 | `if ($kept !== null) {` → `if (false) {` (the same mutant as 7.3's X1) | `72ebaff8518e2c6750bdb6171c8de3fe2b9ebd19333b7243d0ca51f54e18e501` | **killed:** R53-5 "1 is identical to 0" (and the property test) |
| F81-6 | `finish()`'s second end carries the table reason (`RunFailureReason::from($reason)`) | `1bbd6cad0e761386ad4ea209ce14df73454da1c23292686eecdd9071ee10a8f8` | **killed:** the R5X-6 pin only |
| X2 (Step 6 review) | outer catch: `LockLost` or `Transient` skips the end | `e874ff2f231dbd4ec4abb49caf1a7c94ca36e8db2cb6f9e7f710d637f1ddf831` (= the review's) | **killed:** R6-4 only. It survived before this slice |
| X4 (Step 6 review) | outer catch: anything not `Fatal` skips the end | `2cdd40926c8986d3b7d4c041098e34c72c7d137813659d01ea249dbbcd206baa` (= the review's) | **killed:** R6-4 only. It survived before this slice |

**Test-count check:** every fault run reports `Tests: 77`, so no run was void.

## D. Regression
- **`ImportRowExecutorTest`:** `OK (77 tests, 2774 assertions)` (70 before).
- **Organisation unit directory:** `OK (717 tests, 4296 assertions)`.
- **Not run:** PostgreSQL (no PostgreSQL test or production file changed) and Architecture (no architecture or production file changed).
- **`bootstrap/cache/services.php`:** restored after the runs; not committed.

## E. Limits
- **R5X-6 pins a limitation, not a requirement.** If (b′) is ever chosen, the test changes with that decision.
- **R53-5 runs on the doubles.** The PostgreSQL proof of "kept intent governs" is 7.3's window c counter (evidence 46).

## F. Next
An independent review of slice 8.1, then the Principal's decision. Slices 8.2 and 8.3 need their own GO.
