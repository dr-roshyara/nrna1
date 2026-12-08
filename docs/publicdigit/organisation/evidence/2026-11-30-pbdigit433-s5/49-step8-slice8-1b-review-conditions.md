# 49: Step 8, slice 8.1b — the slice 8.1 review conditions (D-523)

## Scope and authority
- **D-523** (the Principal, 2026-12-08, "Fix-up slice 8.1b"; main tree `241d1160b`): test-only, after the slice 8.1 review (`docs/publicdigit/architecture/reviews/2026-12-08-pbdigit433-s5-step8-slice8-1-independent-review.md`, `518ac38a4`, ACCEPT WITH CONDITIONS). It covers R81-1 … R81-5.
- **Baseline:** worktree `0620853af`. **No production file changed.** The executor's hash stays `015fc340e5b14e080dc04805b649af0fbdfdfed91c5c93319a4efaedb3f21261`.

## A. Files
| File | Change | sha256 |
|---|---|---|
| `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php` | `ExecRunStore::$attempts`; the R5X-6 pin asserts the attempts; R53-5 as a helper with three tests; a new R81-2 test; the R6-4 docblock names its call | `46a6a40d220d8e9555ab3d334963a116ef270d8a4906e42d396e92bf90508707` |
| `developer_guide/organisation/13_…md` part 6 | rows for R53-5, R5X-6, R6-4 and R81-2; the double; two pitfalls; R81-4 wording; traceability | — |

## B. The conditions
| Finding | Change |
|---|---|
| **R81-1** (the condition) | `ExecRunStore::$attempts` records every attempted end, including those that throw. The R5X-6 pin asserts `attempts === [[run-1, failed, idempotency-key-conflict], [run-1, failed, own-store-failure]]`. |
| **R81-2** | New test `test_a_transient_exception_at_the_pre_send_fingerprint_check_fails_the_run_unexpected_exception_r81_2`:<br>• run 1 keeps r-001's intent (a transient at S-4);<br>• in run 2 the first `fingerprintOf` is the pre-send one, and it throws a transient 40001.<br>Asserted: run 2 ends `[run-2, failed, unexpected-exception]`, the same instance propagates, nothing is sent, and `redundantFreezes === 0` (no new intent built, so the pre-send call was the one that threw). The R6-4 docblock now says its call is `newIntent`'s. |
| **R81-3** | R53-5 is now one helper run by three tests: part and importer differ (the original); only the part differs; only the importer differs. |
| **R81-4** | Guide part 6: "every protect of the lifecycle, that is, on every `end`". |
| **R81-5** | The mutant texts are recorded in §D, for evidence 48 §C and for this slice. |

**RED:** declared GREEN-at-once (test-only, over correct behaviour). All pass on the unchanged executor; §C is the proof.

## C. Planted faults (scratch copies loaded through a scratch bootstrap; every run executed **80** tests; the repository file unchanged afterwards)
| # | Fault | Mutated hash | Result |
|---|---|---|---|
| R1 (the review's) | in `executeRow`, a table `fail:` decision returns `null` | `28451ffa7e44877dd32565c0426fb374085d2b15348865a622e4345cc054dc8f` (= the review's) | **killed:** now also by the R5X-6 pin (with 2 older tests). It survived the pin before 8.1b |
| R2 (my text) | a table failure finished as `CompletedWithWaiting` with no reason | `0eff44f192ac449bbd42a323d8de09562c79da41fe6dad0ac325361258ac0a14` (the review's hash differs; its text was not recorded) | **killed:** now also by the R5X-6 pin (with 5 older tests) |
| R5 (the review's) | the pre-send `fingerprintOf` called through `external()` | `2d0cb72fd5c84cd7daaa9a8afb39d5bece510bfc1e985237cdc56520aa6c8df0` (= the review's) | **killed:** the R81-2 test only. It survived all 77 before |
| R3p | rebuild when the kept intent's part differs | `1e3c38cb2a58246b2a2de7e68dfb37afbcfd1ae44653af10df2940c2c3e88c92` | **killed:** the combined and the part-only test |
| R3i (= the review's R3) | rebuild when the kept intent's importer differs | `a82bd39645e4b70cecf28204a40748fbd1fc5a49ee3588a2e536b0c7e91dd1c5` (= the review's) | **killed:** the combined and the importer-only test |
| R3x | rebuild when **exactly one** of part and importer differs | `d2b8432507f6354683ca4e34188cdd9e97caf8b3656899e9afe5081b64af063c` | **killed:** both single-case tests. **The combined test passes**, which is why the split was needed |

## D. Mutant texts (R81-5): `old` → `new` in `ImportRowExecutor.php`
| # | Old | New |
|---|---|---|
| F81-1 (ev. 48) | in `finish()`, after `} catch (\Throwable $e) {`: `if ($this->classifier->classify($e) === FailureClass::LockLost) { throw $e; }` | (removed) |
| F81-2 (ev. 48) | `$kept = $this->own(fn (): array => self::keptByRow($this->rows->keptIntents($o, $p)), $fail);` | `$kept = self::keptByRow($this->rows->keptIntents($o, $p));` |
| F81-3 (ev. 48) | `$holdings = $this->own(fn (): array => $this->holdings->of($o, $stored->package), $fail);` | `$holdings = $this->holdings->of($o, $stored->package);` |
| F81-4 (ev. 48) | `$intent = $this->write($lease, fn (): StoredRowIntent => $this->rows->freeze($o, $p, $id, $run, $fresh), $fail);` | `$intent = $this->lock->protect($lease, fn (): StoredRowIntent => $this->rows->freeze($o, $p, $id, $run, $fresh));` |
| F81-5 (ev. 48) | `if ($kept !== null) {` | `if (false) {` |
| F81-6 (ev. 48) | in `finish()`: `$fail(RunFailureReason::OwnStoreFailure, $e);` | `$fail($reason !== null ? RunFailureReason::from($reason) : RunFailureReason::OwnStoreFailure, $e);` |
| X2 (ev. 48) | `if ($e === $handled \|\| $this->classifier->classify($e) === FailureClass::LockLost) {` | `if ($e === $handled \|\| in_array($this->classifier->classify($e), [FailureClass::LockLost, FailureClass::Transient], true)) {` |
| X4 (ev. 48) | the same line | `if ($e === $handled \|\| $this->classifier->classify($e) !== FailureClass::Fatal) {` |
| R1 | `return RunFailureReason::from($value);` (after `if ($kind === 'fail') {`) | `return null;` |
| R2 | `return $this->finish($lease, $run, RunState::Failed, $stop->value, $fail);` | `return $this->finish($lease, $run, RunState::CompletedWithWaiting, null, $fail);` |
| R5 | `if ($this->recorder->fingerprintOf($o, $intent->intent) !== $intent->intent->recorderFingerprint) {` | `if ($this->external(fn (): string => $this->recorder->fingerprintOf($o, $intent->intent), $lease, $needsProof, $fail) !== $intent->intent->recorderFingerprint) {` |
| R3p | `if ($kept !== null) {` | `if ($kept !== null && $kept->intent->partRef === $cited->partRef) {` |
| R3i | `if ($kept !== null) {` | `if ($kept !== null && $kept->intent->importer === $importer->value()) {` |
| R3x | `if ($kept !== null) {` | `if ($kept !== null && (($kept->intent->partRef !== $cited->partRef) === ($kept->intent->importer !== $importer->value()))) {` |

**Note:** F81-1 … F81-5 and X2/X4 were reproduced by the reviewer with matching hashes. F81-6's text is recorded here; the reviewer's own wording differed.

## E. Regression
- **`ImportRowExecutorTest`:** `OK (80 tests, 2787 assertions)` (77 before).
- **Organisation unit directory:** `OK (720 tests, 4309 assertions)`.
- **Not run:** PostgreSQL and Architecture (no such test or production file changed).
- **`bootstrap/cache/services.php`:** restored; not committed.

## F. Next
A short independent check of 8.1b, then the Principal closes slice 8.1. Slices 8.2 and 8.3 need their own GO.
