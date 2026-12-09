# 33: Step 5, slice 5.3 — the follow-up after the independent verification (D-503)

## Scope and authority
- **The verification:** `docs/publicdigit/architecture/reviews/2026-12-07-pbdigit433-s5-step5-slice5-3-follow-up-verification.md` (main tree, `b1590aa05`). Verdict: VERIFIED WITH OBSERVATIONS.
- **The Principal (2026-12-07), "Small fix, then close":** one more follow-up inside slice 5.3's own files.
  - a test that kills M9b;
  - a check whether M9c can be reached, with a test if it can;
  - this evidence, correcting the three overclaims in evidence 32.
  - No production change. Slice 5.3 then closes as D-503, without another review.
- **Baseline:** worktree `4464c1678`. Slices 5.4–5.6 NOT authorised. **EKS:** no EKS input.

## A. Files (full SHA-256)
| File | Change | sha256 |
|---|---|---|
| `app/Contexts/Organisation/Application/Import/ImportRowExecutor.php` | **unchanged** | `550e5949623dd7860b3f44ffcd051609e72dd0dff61d9a9e18ce9f3e3aa4ae29` |
| `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php` | + 1 test (M9b); + the test double `ExecThrowingPeople`; `executor()` lets S-3 read through it | `49f07e788df054ad884ed0c8def55dbcb84aa71af2fabb63918b22c7cc388a72` |
| `developer_guide/organisation/12_…md`, `00_index.md` | part 3: test count, two pitfalls, traceability | — |

## B. M9b: killed
- **The test:** `test_a_transient_error_at_step_a_waits_with_no_intent_even_with_a_kept_intent_m9b`.
  - The first run keeps an intent for `r-001`. Its result is then forgotten.
  - On the second run, the first `findByRecordingKey` inside the real `RecordPersonHandler` throws a transient `PDOException` (40001). The exception escapes S-3, and `external()` classifies it as transient.
  - The test asserts `[person-store-unavailable, null]`: the reason is null, so this is the transient-error wait, not S-3's `store-unavailable` answer. It also asserts no intent on the result, and that the kept intent stays.
- **Replay on a scratch copy** (no repository file edited), loaded through a scratch bootstrap ahead of the autoloader:

| # | Exact change (old → new), `ImportRowExecutor.php` step a, the `$a === null` branch | Hash of the mutated file | Result |
|---|---|---|---|
| — | unmodified copy | — | `OK (69 tests, 2748 assertions)` |
| M9b | `RowWaitingReason::PersonStoreUnavailable, null, null, null, $fail);` → `…, null, null, $kept?->intentId, $fail);` | `17ec1ea41d73925e9e1ff6811914f9bccdf58af45c041b96bd1a9fba5e1f3f50` (the verifier's hash) | killed: `…_m9b` (1 failure) |

- **RED:** the test passes on the unchanged, correct code, by design; it adds no production behaviour. Its proof is the replay above.

## C. M9c (and its sibling M9d): not reachable, so no test
| # | Exact change, step b | Hash | Result |
|---|---|---|---|
| M9c | the step-b `tableResult(…, $b->outcome->value, $entry, null, $fail)` → `…, $entry, $kept?->intentId, $fail)` | `1683fb2595c9b291a1f25cb8210c10a3ad797d819b926fee5854d959236443f7` (the verifier's hash) | survives, `OK (69, 2748)` |
| M9d (added here) | the step-b `$b === null` wait `…, null, $entry, null, $fail)` → `…, null, $entry, $kept?->intentId, $fail)` | `d3d17d553bdd77d181f21fac9cf915ee57f1a822d0c80f53ec3df5f9494c23db` | survives, `OK (69, 2748)` |

**Why step b cannot run while a row has a kept intent (by reading):**
1. An intent is frozen only after step a or step b has produced R (`ImportRowExecutor` c0 takes `(string) $personRef`).
2. R comes from S-3 in one of two ways:
   - step a `recorded`, built from the record after `ReferenceCompletion` attached R and saved it (`ReferenceCompletion.php:57-61`);
   - step b `issued`/`already-issued`, built from the saved record (`IssuePersonReferenceHandler.php:36-42`).

   Either way, the person record holds R before the intent exists.
3. A record's R is set once and never replaced or cleared (`PersonRecord::attachPersonRef`, `PersonRecord.php:95-103`, D-446 Q-S3-4). `PersonRecord` has no method that clears it.
4. On any later run, step a finds the same record by its recording key and answers `already-recorded` carrying R (`RecordPersonHandler.php:63`). `personDecision` gives `continue` with R (`ImportRowExecutor.php:163`), so step b is skipped.

So M9c and M9d can be reached only if the person store is inconsistent: a person record that lost R. A test double could stage that, but it would test an impossible state. Following the Principal's instruction ("a test if it can"), no test was added. **Disclosed:** the step-b sites are not mutation-protected for this property.

## D. Corrections to evidence 32 (evidence 32 is not rewritten)
1. **§A "the executor's behaviour is otherwise unchanged":** not exactly. `executeRow` now sets `$personRef = $decision === 'continue' ? $a->personRef : null` (`:289`); before, it was always `$a->personRef`.
   - For an S-3 answer `recorded-reference-pending` that carries a non-null R, the old code skipped step b; the new code calls Identity.
   - The real `RecordPersonHandler` cannot produce that answer: it builds `recorded-reference-pending` from a freshly recorded `PersonRecord`, whose R is null (`RecordPersonHandler.php:91`, `PersonRecord.php:50`).
   - The divergence is accepted as unreachable; it was not disclosed in evidence 32.
2. **§C listed "results are append-only" as an invariant that tests the executor.** It does not: `ImportRowStore` has no removal method, so the port and the double guarantee it. It belongs with "one kept intent" and "one append" as **structural sanity only**.
3. **§D "M9 killed":** true only for the one site evidence 32 chose (the step-a `tableResult`). The review's M9 covers every step-a/b waiting result.
   - M9b is now killed (§B).
   - M9c and M9d survive and are unreachable (§C).

## E. Regression
- **`ImportRowExecutorTest`:** `OK (69 tests, 2748 assertions)`.
- **Organisation unit suite:** `OK (686 tests, 4202 assertions)`.
- **Not run (test-only change, no production or PostgreSQL code changed):**
  - Architecture suite;
  - Organisation PostgreSQL directory. Its last result is evidence 32 §F.
- **`bootstrap/cache/services.php`:** unchanged across all runs (checked with `sha256sum -c`); not committed.

## F. Closing
Slice 5.3 closes as D-503, recorded in the decision register after this commit. The verifier's observations (M12 guard on save only; one non-placeholder fingerprint value in the pin) are not acted on.
