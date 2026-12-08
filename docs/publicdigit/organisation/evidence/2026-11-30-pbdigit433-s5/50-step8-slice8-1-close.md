# 50: Step 8, slice 8.1 close-out — the R81-2 witness made sound (D-524)

## Scope and authority
- **D-524** (the Principal, 2026-12-08, "Touch-up, then close"; main tree `07803b289`), after the short check of 8.1b (`docs/publicdigit/architecture/reviews/2026-12-08-pbdigit433-s5-step8-slice8-1b-verification.md`, `b07885f9c`, VERIFIED WITH OBSERVATIONS).
- **Test-only.** The executor's hash stays `015fc340e5b14e080dc04805b649af0fbdfdfed91c5c93319a4efaedb3f21261`.
- **Baseline:** worktree `c32c5a4e4`.

## A. Files
| File | Change | sha256 |
|---|---|---|
| `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php` | `ExecRecorder::$fingerprinted` (each `fingerprintOf` input's `recorderFingerprint`, recorded before the one-shot throw); the R81-2 test asserts `fingerprinted === [kept stored fingerprint]` and that it is not `PROVISIONAL_FINGERPRINT`; the unsound `redundantFreezes` witness and its message removed; docblock corrected | `ddab84ba4d7ebd9e673f686cc688c80368b272155879d5def323f9d7e823d82d` |
| `developer_guide/organisation/13_…md` part 6 | the R81-2 row names the sound witness | — |

**Removed assertion, disclosed:** `assertSame(0, redundantFreezes, 'no new intent was built, so the pre-send call was the one that threw')`. The check showed that it could not discriminate. It is replaced by a stronger assertion, not weakened: the new one fails under every fault the old one failed under, plus F81-5.

## B. Faults (scratch copies, scratch bootstrap, `--filter r81_2`; every run executed **1** test, the R81-2 test)
| Fault | Mutated hash | Result |
|---|---|---|
| F81-5 (`if (false)`) | `72ebaff8518e2c6750bdb6171c8de3fe2b9ebd19333b7243d0ca51f54e18e501` | **killed:** "D-524: the one fingerprint call of run 2 … was the pre-send check of the kept intent". It passed this test before (the check) |
| R5 (the pre-send call through `external()`) | `2d0cb72fd5c84cd7daaa9a8afb39d5bece510bfc1e985237cdc56520aa6c8df0` | **killed** (still) |

## C. Corrections to evidence 49 (evidence 49 is not rewritten)
1. **§C, R2: the check's correction is itself wrong; evidence 49 stands, narrowed.**
   - **Our hash, recomputed from the kept scratch copy:** `0eff44f192ac449bbd42a323d8de09562c79da41fe6dad0ac325361258ac0a14`. It equals evidence 49's.
   - **The check said** that `0ac425361` (the review's abbreviation suffix) "occurs inside" our hash. **It does not:** our hash contains `0ac325361`. The check misread one digit.
   - **What is supported:** the review's printed abbreviation (`0eff44f1…0ac425361`) does not match our hash. Whether the review's full hash differs cannot be decided, because the review recorded neither the full hash nor its mutant text.
   - **Evidence 49's "the review's hash differs"** is narrowed to "the review's printed abbreviation does not match".
2. **§A:** the guide part 6 edits listed there are **not** in `e106a63e8`. They failed to apply and were committed separately in `c32c5a4e4`, whose message discloses this. `e106a63e8`'s subject ("guide wording") overclaims for that commit alone.
3. **§B, R81-2:** "no new intent built, so the pre-send call was the one that threw" **overclaimed**, as the check proved with F81-5. Corrected by §A and §B here.

## D. Regression
- **`ImportRowExecutorTest`:** `OK (80 tests, 2788 assertions)`.
- **Organisation unit directory:** `OK (720 tests, 4310 assertions)`.
- **Not run:** PostgreSQL and Architecture (no such file changed).
- **`services.php`:** restored in the worktree; not committed.

## E. Slice 8.1 closes (D-524)
- **Commits:** 8.1 (`0620853af`, evidence 48), 8.1b (`e106a63e8`, `c32c5a4e4`, evidence 49), this touch-up (evidence 50).
- **On record:** R5X-6 is a pinned known limitation (J-5 (a)). R5X-2's "no row executed" shows only that S-4 was not called.
- **Slices 8.2 and 8.3 need their own GO.**
