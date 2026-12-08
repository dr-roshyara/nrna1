# PBDIGIT-433 S-5 slice 8.1 (the executor's unit gaps): independent review (D-522)

- **Commissioned by:** Session A, 2026-12-08.
- **Reviewer:** an independent, read-only subagent that did not write the slice.
- **Object:** commit `0620853af`; baseline `4950ff6f0`; evidence 48; main-tree commits `319d4674f` and `9bb30e63b`.
- **Report:** saved below in substance. Session A added only this header.
- **The Principal decides.**

## Verdict: ACCEPT WITH CONDITIONS (one condition: R81-1, test-only)
- The slice is in scope.
- All seven tests pass on the unchanged executor.
- The four required faults reproduce exactly (same mutated hashes, same failing tests). F81-2, F81-3 and F81-4 reproduce too.
- **But:** one pin is weaker than its docblock and evidence 48 say (R81-1), and one fingerprint path is not pinned (R81-2).

## Scope check
- **Commit contents:** five files: the test file, guide 13, `00_index.md`, evidence 48, `SHA256SUMS`. No `app/` change; the executor hash is `015fc340…3261`.
- **Removed lines:** the test file has none, so no assertion was weakened and no test removed. The only removed line in the diff is the replaced index row 13.
- **New double switches:** they default to null, and `$sent` only collects. All 70 earlier tests still pass.
- **Main-tree commits:** they change only what they say they change.
- **`services.php`:** not modified; the worktree is clean.
- **Hashes:** the test file matches evidence 48 §A; `SHA256SUMS` gives 48 OK.

## Each test
- **R5X-1: correct.**
  - The real path is used: `ImportRunLifecycle::end` → `ExecLock::protect` → `ExecRunStore::end`.
  - The test asserts the same instance; `endCalls === 1` and `ends === []` both discriminate.
  - The older test still passes under F81-1 (confirmed).
- **R5X-2: correct.** Wording point: "no row was executed" is checked only through `recorder->calls`, so it shows that S-4 was not called, not that S-3 was not called.
- **R53-5: correct for "the kept intent governs".**
  - **Object identity:** the sent intent is the kept object.
  - **The discriminating assertion:** `redundantFreezes`, because under F81-5 the double's `freeze` returns the kept intent.
  - **The other part really differs:** it shares the package, fingerprints and snapshot.
  - **The re-run reaches S-4** once, and r-001 ends `recorded`.
- **R5X-6:** matches plan §C.3 item 3. It does not check the arguments of the end call that threw (R81-1). The plan note is present.
- **R6-4: correct for the finding's wording.** The call that throws is `newIntent`'s `fingerprintOf` (line 353), not the pre-send check (line 316). X2 and X4 are killed.

## Fault table (scratch copies; every run executed 77 tests; the repository file unchanged afterwards)
| # | Fault | Mutated sha256 | Same hash as the record? | Result |
|---|---|---|---|---|
| X2 | outer catch: `LockLost` or `Transient` skips the end | `e874ff2f…f1ddf831` | yes | killed: R6-4 only |
| X4 | outer catch: anything not `Fatal` skips the end | `2cdd4092…cd206baa` | yes | killed: R6-4 only |
| F81-1 | `finish()`: the `LockLost` rethrow removed | `2dd7afcb…1ede2eed53` | yes | killed: R5X-1 and the property test; the older final-end lock test passes |
| F81-5 | `if (false)` | `72ebaff8…4e18e501` | yes | killed: R53-5 and the property test |
| F81-2 / 3 / 4 | the reads and `freeze` outside `own()` | as evidence 48 | yes | killed: each by its own test only |
| F81-6 (the reviewer's text) | the second end carries the reason | `f8ef3df6…589cdad4` | no (the text differs) | killed: the R5X-6 pin only |
| R3 | rebuild the intent when the importer differs | `a82bd396…e91dd1c5` | — | killed: R53-5 |
| R4 | send a clone of the intent | `33a2e289…0b6a5d` | — | killed: R53-5 |
| R6 | `newIntent`'s fingerprint call wrapped | `90ad87df…f9ba06` | — | killed: R6-4 |
| R7 | `finish` wraps the end exception | `e7eb5bff…94b689` | — | killed: the R5X-6 pin and 4 older tests |
| **R1** | a table `fail:` decision returns null | `28451ffa…c054dc8f` | — | killed by 2 older tests; **the R5X-6 pin SURVIVES** |
| **R2** | a table failure finished as `CompletedWithWaiting` | `0eff44f1…0ac425361` | — | killed by 5 older tests; **the R5X-6 pin SURVIVES** |
| **R5** | the pre-send `fingerprintOf` (line 316) moved inside `external()` | `2d0cb72f…6520aa6c8df0` | — | **SURVIVES all 77** |

## Findings
| Id | Severity | Finding | Recommendation |
|---|---|---|---|
| R81-1 | MINOR | The R5X-6 pin does not show that the end that threw was `end(failed, idempotency-key-conflict)`: the double records only successful ends. R1 and R2 survive the pin (older tests kill them). The docblock and evidence 48 §B say more than the test checks. | **Condition, test-only:** record every attempted end, including those that throw; assert the first is `[run-1, failed, idempotency-key-conflict]`; re-plant R1 or R2. |
| R81-2 | MINOR / OBSERVATION | R6-4 is met only through line 353. Line 316 also reaches the outer catch unwrapped, and no test pins it: R5 survives (a transient would make the run fail `integrity`, not `unexpected-exception`). | Add a test with a kept intent, so the pre-send call throws first. Put it in this fix-up or in 8.3, or open a backlog item. State which call R6-4 exercises. |
| R81-3 | OBSERVATION | D-522 says "another part **or** another importer"; the test changes both at once. | Optional: split it into two tests, or record the combined form as a deliberate reading. |
| R81-4 | OBSERVATION (wording) | Guide part 6: the older R5X-1 test "loses the lock on every protect". In fact, it does so on every protect of the lifecycle, that is, every `end`. | Correct the guide. |
| R81-5 | OBSERVATION | Evidence 48 §C gives no replacement text for the F81 mutants. | Optional: record each mutant's text next to its hash. |

No other overclaims.

## What was run
- **Unit:** the executor file, `OK (77, 2774)`; the Organisation unit directory, `OK (717, 4296)`.
- **Faults:** 15, through a script, each loaded with a scratch bootstrap.
- **Hashes:** the executor, the test file, `services.php`; `sha256sum -c`.
- **Not run:** PostgreSQL, Docker, artisan, Architecture. Nothing was edited, staged or committed; no `.env` was read.

## Matters for the Principal
1. **R81-1:** accept as it is, or require the small test-only fix.
2. **R81-2:** where the pre-send fingerprint test goes: this fix-up, 8.3, or the backlog.
3. **R81-3:** does one combined test satisfy "or"?
4. **No production defect surfaced;** D-522's scope was kept.
