# PBDIGIT-433 S-5, step 5, slice 5.3: independent verification of the follow-up (D-501 (3))

- **Commissioned by:** Session A, at the Principal's instruction (2026-12-07).
- **Verifier:** an independent, read-only subagent that did not write the code.
- **Object:** commit `4464c1678` on `organisation/s5-thin-import-coordinator`; baseline `fb9854db1`.
- **Scope of the check:** conditions C1–C3 of D-501, and the commit's file scope.
- **Report:** saved below unchanged in substance. Session A added only this header.
- **The Principal decides.**

## Verdict: VERIFIED WITH OBSERVATIONS

Commit `4464c1678` meets C1, C2 (for each mutant as evidence 32 defines it) and C3, and stays inside slice 5.3's files. Three things qualify that:
- two sibling variants of the review's M9 survive;
- the `personDecision` extraction is not behaviour-preserving for every executor input;
- one "tests the executor" invariant is guaranteed by the port and the double.

## Facts

### Scope
`git show --stat --name-only 4464c1678` lists six files:
- `app/Contexts/Organisation/Application/Import/ImportRowExecutor.php`
- `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php`
- `developer_guide/organisation/00_index.md`
- `developer_guide/organisation/12_s5_step5_attested_import_execution.md`
- evidence `32-step5-slice5-3-review-conditions.md`
- evidence `SHA256SUMS`

What the commit does not touch:
- No Membership, Governance or Identity production file.
- No slice 5.4–5.6 file.
- Not the adapter: `git diff fb9854db1 4464c1678 -- app/Contexts/Organisation/Infrastructure` is empty.
- Not evidence 31 or `ImportRunEndFailed.php`.

The doubles' new hooks (`beforeSave`, `onCall`) already existed in `tests/Unit/Contexts/Organisation/People/Application/Doubles/`, which this commit does not touch.

### C1: met
- In `ImportRowExecutor.php:307-312`, `$fresh = $this->newIntent(...)` is built before `write()`, and only `freeze(..., $fresh)` runs inside `protect`. Inside `newIntent`, `fingerprintOf` runs at `:352`, so it is outside too.
- `test_a_failure_building_the_intent_is_unexpected_not_own_store_c1` uses a padded citation (`'res-a '`). It asserts ends `[[run, failed, unexpected-exception]]` and that nothing was frozen.
- `test_crash_window_b_…` (`:668-677`) asserts `unexpected-exception` when `failFingerprint` throws.
- The verifier's replay of F7, which moves `newIntent` back inside the closure, makes both of these tests fail. Mutated-file hash: `5aae681c…f8`, the same as evidence 32.

### C2: per mutant
All mutants were replayed on scratch copies outside the repository, loaded through a scratch bootstrap ahead of `vendor/autoload.php`. Each mutated file's SHA-256 matches evidence 32 §D.

| Mutant | Killed by the verifier's replay? | Result |
|---|---|---|
| M1 | yes | `…invalid_input_at_step_a…_m1` fails |
| M2 | yes | `…without_e_or_r…_m2_m10` fails |
| M3 | yes | `…lost_release_cas…_m3` fails |
| M6 | yes | 31 errors, 25 failures |
| M9 (evidence 32's definition) | yes | `…step_a_result_carries_no_intent…_m9` fails |
| M10 | yes | `…_m2_m10` fails |
| M11 | yes | 20 failures, all 20 seeds ("froze over a kept intent") |
| M12 | yes | 32 errors, 25 failures ("S-3 was called inside ImportLock::protect") |
| M13 | yes | `…end_failed_losing_its_cas…_m13` and `…second_end_losing_its_cas…` fail |

Two variants the verifier added survive, each `OK (68 tests, 2744 assertions)`:
- **M9b**, at `:282`: the step-a wait after a transient S-3 error carries `$kept?->intentId`. Hash `17ec1ea4…`.
- **M9c**, at `:300`: the step-b `tableResult` carries `$kept?->intentId`. Hash `1683fb25…`.

The review defines M9 as "Step-a/b waiting results carry the kept `intent_id`". Evidence 32 kills only the step-a `tableResult` site (`:286`).
- **M9c:** whether its path can be reached while a row has a kept intent is not checked.
- **M9b:** its path is reachable in principle, by a transient S-3 error on a row that has a kept intent.

The F11-6 second-attempt cases (lost CAS, lost lock, `ImportRunEndFailed`) and F12-6 (a) are each covered by a named test.
- The lost-CAS and F12-6 (a) tests fail under the M13 replay.
- The lost-lock and `ImportRunEndFailed` tests were checked by reading only.

### `personDecision` extraction, compared with `fb9854db1`
Equivalent for:
- the entry-null check: `self::entry` returns null exactly when `entry` is null;
- the malformed-E path: `self::entry` still throws, now inside the `tableResult` arguments;
- every step-b case;
- the `fail:integrity` route: `tableResult` returns `RunFailureReason::Integrity`, the same as the old direct return.

**One divergence, at `:289`:**
- Old code: `$personRef = $a->personRef` (always).
- New code: `$personRef = $decision === 'continue' ? $a->personRef : null`.
- So for S-3 `recorded-reference-pending` with a non-null R, the old code skipped step b; the new code calls Identity.

The real `RecordPersonHandler` cannot produce that answer: `:91` builds it from a freshly recorded `PersonRecord`, whose R is null (`PersonRecord.php:50`). Evidence 32 nonetheless says "the executor's behaviour is otherwise unchanged" without stating this. The line is outside the extracted function, in `executeRow`.

### C3
**Fault families are forced and checked per seed.**
- Run 1 is a store fault: S-4's own behaviour, then `failAppend`.
- Run 2 is `fail:` answers (`idempotency_key_conflict`).
- Run 3 sets `loseOnNthProtect = 1`.
- Runs 4–8 are random.
- After the loop, each seed asserts that all three counters are > 0.
- The guarantee is that per-seed assertion. Run 3 is configured to lose the lock but is not certain to.

**Invariants that depend on executor behaviour (by reading):**
- no freeze over a kept intent (confirmed by the M11 replay);
- a final row is not re-judged and S-4 is not called for it;
- released rows are a subset of this run's row-result refusals;
- a lost lock gives no end; otherwise exactly one end.

"A kept intent is never replaced" depends on the executor only weakly: no single-line mutant tried trips it, and M11 is caught by the freeze counter first.

**Labelling:**
- "One kept intent" and "one append" are honestly labelled structural.
- "Results are append-only" is listed under "test the executor", but `ImportRowStore` has no removal method. It is guaranteed by the port and the double.

**The fingerprint pin uses the real adapter.**
- It builds `new MembershipAttestedMembershipRecorder(new Container())`, whose `fingerprintOf` is `command(...)->fingerprint()` (`:43-46`).
- It compares a provisional intent with a frozen one carrying a different field value. It would fail if the adapter included that field (by reading; not mutation-tested).

### Test counts (the verifier's runs)
- Unmodified run: `OK (68 tests, 2744 assertions)`, as claimed.
- 49 test methods (39 at baseline, +10 as claimed) plus 20 seeds gives 68.

### Evidence 32 claims checked
- The SHA-256 of the executor (`550e5949…`), `ImportRunEndFailed.php` (`68226929…`) and the test file (`d3253091…`) match §A.
- Evidence 32 (`58e29b1a…`) matches `SHA256SUMS`.
- All nine §D mutant hashes match.
- **Not checked:**
  - unit suite 685/4198;
  - Architecture 489 tests with 72 × 08006 errors;
  - PostgreSQL 229/926;
  - the RED run;
  - that F1–F6 were not re-run.

### Worktree
`git status` is empty, HEAD is `4464c1678`, and `bootstrap/cache/services.php` was unchanged across all runs.

## Overclaims in evidence 32
1. **§A:** "the executor's behaviour is otherwise unchanged". It is not, for (`recorded-reference-pending`, R ≠ null) at `:289`. That case cannot be reached through the real S-3.
2. **§C:** "results are append-only" is listed as an invariant that tests the executor. It is guaranteed by the port and the double.
3. **§D:** "M9 killed" is true only for evidence 32's narrow definition. Two siblings (M9b `:282`, M9c `:300`) survive.

## Observations (not conditions)
- The M12 guard fires on S-3 `save` only (`people->beforeSave`), not on every S-3 call. It is still enough to kill M12.
- The pin tests one non-placeholder value of `recorderFingerprint` (the double's).
- Evidence 32 §G says the plan was corrected. The main-tree plan carries D-501 lines (`docs/plans/20261203-1217-…-plan.md:694-696, 779`). The specific S-2 Progress-line edit was not checked.

## Matters for the Principal
- **M9b/M9c:** does the review's M9 mean all step-a/b sites, or only the one evidence 32 chose? A one-test addition (a transient S-3 error with a kept intent) would cover M9b.
- **The `:289` divergence:** accept it as within "behaviour-preserving", given that the real handler cannot reach it, or require evidence 32 to disclose it?
- **Labelling:** should evidence 32 re-label "results are append-only" as structural?

In the verifier's reading, none of the three makes a failure fail open.
