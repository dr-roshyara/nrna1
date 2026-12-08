# 41: Step 6, slice 6.2 — R53-7: a lost lock is recognised anywhere in the exception chain (D-515)

## Scope and authority
- **D-515** (the Principal, 2026-12-08): GO for slice 6.2 only, test-first, under plan Rev 2.1 (D-513), §C.1 item 5, §D 6.2, J-1 (a).
- **Baseline:** worktree `88fafd2ff` (slice 6.1).
- **Engineering briefing:** the plan's `ff4529f06f4544918696dab4e96e3b6b` (no new EKS input).
- **Risk tier:** R2 (`ImportRowExecutor.php`), as plan §E.

## A. Files (full SHA-256)
| File | Change | sha256 |
|---|---|---|
| `app/Contexts/Organisation/Application/Import/ImportRowExecutor.php` | `execute()`'s generic catch: `if ($e === $handled)` → `if ($e === $handled \|\| $this->classifier->classify($e) === FailureClass::LockLost)`, plus one comment line (+2/−1). Nothing else changed | before `550e5949623dd7860b3f44ffcd051609e72dd0dff61d9a9e18ce9f3e3aa4ae29` → after `015fc340e5b14e080dc04805b649af0fbdfdfed91c5c93319a4efaedb3f21261` |
| `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php` | + `test_a_wrapped_lost_lock_propagates_unchanged_and_attempts_no_end_r53_7` | `7282dbcd96751c1d8f7a3e3065455737e85f5941ef6ec332acdac39f25526698` |
| `developer_guide/organisation/13_…md` (part 2), `00_index.md` | guide | — |

## B. RED, then GREEN
- **The test:**
  - the S-4 double throws `new \RuntimeException('a driver wrapped the lost lock', 0, new ImportLockLost(…))` for r-001;
  - it asserts that the same instance propagates, and that `runStore->ends === []`.
- **RED** (production unchanged, `550e5949…`): `Tests: 1, Assertions: 2, Failures: 1`. The actual ends were `[['run-1', 'failed', 'unexpected-exception']]`: an `end` attempted after a lost lock, which is exactly R53-7. The propagation assertion already held, because `$fail` rethrows the original.
- **GREEN:**
  - `ImportRowExecutorTest` `OK (70 tests, 2750 assertions)`;
  - Organisation unit `OK (710 tests, 4272 assertions)`.
- **Fault proof:** the fault is the pre-fix code itself, `550e5949…` (S5G-8 before/after hashes above), and it fails the new test.

## C. Regression
- **Architecture:** `Tests: 521, Assertions: 2940, Errors: 72, Skipped: 1`, **0 failures**. The slice 6.1 guards, including G-PR and G-CTX, pass on the changed executor. The 72 are SQLSTATE 08006: **not run, never "passed"**.
- **Organisation PostgreSQL directory** (the isolated harness, the pinned image `postgres:15@sha256:7da5d534…`): `Tests: 234, Assertions: 981, Deprecations: 1`, `suite.exit` 0 (unchanged against evidence 38).
- **`bootstrap/cache/services.php`:** restored after the runs; not committed.

## D. Next
The independent review of Step 6 (slices 6.1 and 6.2; J-6), then the Principal's decision. Slices 7.1 and later need their own GO.
