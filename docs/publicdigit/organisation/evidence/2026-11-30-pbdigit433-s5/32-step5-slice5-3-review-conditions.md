# 32: Step 5, slice 5.3 — the review conditions C1–C3 (D-501)

## Scope and authority
- **D-501** (the Principal, 2026-12-04): slice 5.3 **accepted with conditions C1–C3**; one follow-up inside slice 5.3's own files is authorised.
  - **C1:** the c0 build is moved outside the protected write.
  - **C2:** tests that kill the reviewer's mutants M1, M2, M3, M6, M9, M10, M12 and M13. **For M2/M10 only**, a behaviour-preserving extraction of the person-answer check into a public static function is allowed.
  - **C3:** a property test that really exercises its invariants, and the real adapter's fingerprint pin.
- **Review:** `docs/publicdigit/architecture/reviews/2026-12-04-pbdigit433-s5-step5-slice5-3-independent-review.md` (main tree, `6a5f439ad`), ACCEPT WITH CONDITIONS.
- **Baseline:** worktree `fb9854db1`. Slices 5.4–5.6 NOT authorised. **EKS:** no EKS input.

## A. Files (full SHA-256)
| File | Change | sha256 |
|---|---|---|
| `app/Contexts/Organisation/Application/Import/ImportRowExecutor.php` | **C1:** the new intent and its fingerprint are built before, and outside, the protected freeze. **D-501 extraction:** `personDecision(table, PersonCommandResult, needsEntry)` holds the person-answer checks; the executor's behaviour is otherwise unchanged | `550e5949623dd7860b3f44ffcd051609e72dd0dff61d9a9e18ce9f3e3aa4ae29` |
| `app/Contexts/Organisation/Application/Import/ImportRunEndFailed.php` | unchanged | `68226929560855be2169ad485b40cc3ea84edcdbaa8c4f66edaf1cdfe91c7496` |
| `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php` | + 10 tests; the doubles refuse S-3, Identity and S-4 inside `protect`; the property test is rewritten (C3) | `d325309156a9e1d107a42dc6f7a30a59e0976a6892d8653c475fe9a82620a2bc` |
| `developer_guide/organisation/12_…md`, `00_index.md` | part 3 updated | — |

## B. Corrections to evidence 31 (evidence 31 is not rewritten)
1. **Evidence 31 §B said** "anything else, including the executor's own code → `unexpected-exception`". **That was false for c0:** the intent was built inside the protected write, so a `RowIntent` refusal or a `fingerprintOf` exception was recorded as `own-store-failure` (R53-1). It is **now** correct: C1 builds the intent outside `protect`, as two tests and fault F7 prove (§D).
2. **Evidence 31 §C presented all six property invariants as checked.** That overstated them (R53-3):
   - a lost lock occurred in 0 of 120 runs;
   - no `fail:` answers and no store faults were generated;
   - "at most one kept intent" and "at most one append" are guaranteed **by the doubles**, not by the executor.

   §C below states what each invariant proves now.

## C. The tests
- **C1:**
  - `test_a_failure_building_the_intent_is_unexpected_not_own_store_c1`: a padded citation makes `RowIntent` refuse → `failed, unexpected-exception`, nothing frozen;
  - the crash-window (b) test now asserts `unexpected-exception` for a `fingerprintOf` crash.
- **C2:**
  - M1: an S-3 `invalid-input` at step a → `integrity`. A kept intent bypasses re-validation, and a tampered row carries a member number S-3 refuses.
  - M2/M10: `personDecision` with `PersonCommandResult::of(...)`, covering no E, `issued` and `already-issued` with no R, and unlisted.
  - M3: a lost release CAS → `integrity`, nothing written.
  - M6/M12: every test's doubles refuse S-3, Identity or S-4 inside `protect`.
  - M9: a step-a result carries no intent even with a kept intent (F12-1).
  - M13: `end(failed)` losing its CAS → the original.
  - F11-6 (F14-1), the second attempt after a failed final end: lost CAS → the original; lost lock → a new `ImportLockLost` with the original as previous; otherwise → `ImportRunEndFailed`.
- **C3, R53-4:** `test_the_real_adapters_fingerprint_ignores_the_recorder_fingerprint_r53_4` pins, with the **real** `MembershipAttestedMembershipRecorder`, that the provisional and frozen intents give the same fingerprint.
- **C3, R53-3:** the property test runs 20 seeds × 8 runs, plus a final fault-free run.
  - **Forced faults:** run 1 is a store fault (S-4's own behaviour, so a result write is reached), run 2 is `fail:` answers (`idempotency_key_conflict`), run 3 loses the lock on the first `protect`.
  - **Random runs:** runs 4–8 are random. They add the `fail:` answer to the S-4 answers, a 5 % store fault, and a 10 % lock loss on the 1st–4th `protect`.
  - **Every seed asserts each fault family was exercised at least once.**
  - **Invariants that test the executor:**
    - it never freezes over a kept intent (catches M11, below);
    - a kept intent from before the run is never replaced;
    - a final row is never re-judged, and S-4 is not called for it;
    - only a row-result S-4 refusal **of this run** releases: never an exception, never a `fail:` answer;
    - a lost lock → no end; otherwise exactly one end, in an allowed state;
    - results are append-only.
  - **Structural sanity only, disclosed:** "at most one kept intent per row" and "at most one append per row" are kept, but the doubles guarantee them.
  - **Convergence:** the final run completes with one fact per row.
- **RED:** 68 tests; 1 error and 6 failures, all for the right reasons:
  - the C1 test and the crash-window (b) assertion (`own-store-failure` recorded);
  - `personDecision()` missing;
  - 4 seeds where my forced store-fault run never reached a result write. That was a test-design defect: the run used a random S-4 answer and was fixed to use S-4's own behaviour. The run was discarded and is not counted as RED.
- **The mutant-killing tests pass on the unchanged correct code** (declared). Their proof is §D.
- **GREEN:** `OK (68 tests, 2744 assertions)`.

## D. Mutants and faults, replayed on scratch copies (no repository file edited)
Each mutant was written to a scratch copy of the final executor and loaded through a scratch bootstrap, ahead of the autoloader. The unmodified scratch run: `OK (68 tests, 2744 assertions)`.

| # | Exact change (old → new) | Hash of the mutated file | Result |
|---|---|---|---|
| M1 | `default => RunFailureReason::from($value),` → `default => null,` (in `tableResult`) | `6f74c4bdac9f3afe5473a0b34405621d844e3fd0b0ed01be22f60ec2d045ec91` | killed: `…invalid_input_at_step_a…_m1` |
| M2 | `&& $needsEntry && $result->entry === null) {` → `&& false) {` | `294d7395ec1163054c35df6dbfb436bf219c6fe307e740de1d664bc6bb865b56` | killed: `…without_e_or_r…_m2_m10` |
| M3 | `return $released ? null : RunFailureReason::Integrity;` → `return null;` | `856fee12c3db10b6e10ecb343c619823148506f08f62145e514385ad71a814a3` | killed: `…lost_release_cas…_m3` |
| M6 | `fn (): RecorderAnswer => $this->recorder->record($o, $intent->intent)` → `fn (): RecorderAnswer => $this->lock->protect($lease, fn () => $this->recorder->record($o, $intent->intent))` | `a4a30e039b0a967d60eb7d9b6b0a08ca1bb221536d12c8540884f102db8a2611` | killed: 31 errors, 25 failures |
| M9 | in step a's `tableResult(...)` call, the intent argument `null` → `$kept?->intentId` | `a9412a4fb912f6c1dd1b259df338033e32196b25e6777becabf7f5a7c384b556` | killed: `…step_a_result_carries_no_intent…_m9` |
| M10 | `if ($decision === 'continue' && $result->personRef === null) {` → `if (false) {` | `97c1d8c71f866381b798d91f2594aa031e93593ce1847e9daa2aae616c0b6acd` | killed: `…without_e_or_r…_m2_m10` |
| M11 | `if ($kept !== null) {` (c0) → `if (false) {` | `d55aa5bcbca4fe51abb940657f74b342bc446ea7f29cf17b3a3f580ce5a9d04c` | killed: all 20 seeded runs ("froze over a kept intent") |
| M12 | in `external()`, `return $call();` → `return $this->lock->protect($lease, $call);` | `4ecb583b76ac085c6dc17f8fe092ccc027dd5befdd28a6dd2c5abb080d8ef8a9` | killed: 32 errors, 25 failures |
| M13 | in `$fail`, `$this->lifecycle->end(…Failed…); $toThrow = $original;` → `$toThrow = $this->lifecycle->end(…Failed…) ? $original : new \RuntimeException('not the original');` | `cbd8308e503e0bd6c9a57602ed905548c6c41bb12446ce866b8cbbc192a6696a` | killed: `…end_failed_losing_its_cas…_m13`, `…second_end_losing_its_cas…` |
| F7 (C1 regression) | `$fresh = $this->newIntent(…); $intent = $this->write(… freeze(…, $fresh) …);` → `$intent = $this->write(… freeze(…, $this->newIntent(…)) …);` | `5aae681c5cd2590742cdaeffec415929612af7fb42e06563892ec11b90d580f8` | killed: the C1 test and the crash-window (b) test |

- The exact old and new texts are kept in the scratch `mutants.py`. The table abridges only the long M13 and F7 arguments, which are shown with `…`; the hashes are of the full files.
- **F1–F6 of evidence 31 were not re-run** against the changed executor.

## E. Regression
- **Organisation unit suite:** `OK (685 tests, 4198 assertions)`.
- **Architecture:** `Tests: 489, Assertions: 2905, Errors: 72, Skipped: 1`, **0 failures**. The 72 are SQLSTATE 08006 (no connection): **not run, never "passed"**.
- **Organisation PostgreSQL directory:** see §F.
- **`bootstrap/cache/services.php`:** restored after the runs; not committed.

## F. PostgreSQL
- **Organisation PostgreSQL directory:** `Tests: 229, Assertions: 926, Deprecations: 1` (`suite.exit` 0; the pinned image; unchanged, because the follow-up adds no PostgreSQL test).
- The run outlived a 10-minute command limit and finished in the background; the result above is from its own `suite.txt` and `suite.exit`.

## G. Records
- **Plan (main tree):** the stale Progress line "Slices 5.3–5.6: NOT authorised" (the review's S-2) is corrected with these records.
- **Not acted on:** the observations R53-5 … R53-9 and the plan tension S-1.
- **Closing slice 5.3:** after a short independent verification (D-501 (3)), by the Principal.
