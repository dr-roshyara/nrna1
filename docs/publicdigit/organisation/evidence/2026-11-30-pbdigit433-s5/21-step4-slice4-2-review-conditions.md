# 21: Step 4, slice 4.2 — review conditions R42-1, R42-2, R42-3 corrected (D-477)

## Scope and authority
- **Review:** `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-2-independent-review.md` (independent, read-only; ACCEPT WITH CONDITIONS; no BLOCKER/MAJOR). It was committed verbatim with D-477 (main tree `b869cd2bd`).
- **D-477** (the Principal, 2026-12-02): slice 4.2 accepted with conditions R42-1, R42-2 and R42-3, which were open when it was recorded; R42-5 is carried into 4.4.
- **This record evidences the corrections.** Closing the conditions is the Principal's decision.
- **Not authorised and not started:** slice 4.3 and later. Evidence 20 is not rewritten. `8ca004a28` is not amended.
- **EKS:** no EKS input was received.

## A. Disposition
| Item | Correction | Where |
|---|---|---|
| **R42-1** guide snippet with unbound `$cited`, `$stored`, … | Rewritten with every variable bound, and the R42-5 invariant stated; labelled as an illustration of the call sequence for 4.4 | guide 11, "How to use it" |
| **R42-2** GB-4 exact equality unpinned | New test, GREEN against the correct code, proven by two planted faults confined to the GB-4 comparison (RED), with hashes before and after | §B |
| **R42-3** `AttestationAnswerUnexpected` docblock narrower than its use | Docblock now names both sources (Governance via the adapter; the organisation calendar via `ImportPreChecks::dates`). **Documentation only** | §C |
| R42-4 process incident | Practice adopted: a hash before every planted fault (used in §B) | — |
| R42-5 cited-part identity across C-1 and GB-4 | Carried into slice 4.4 as an explicit test invariant (plan clarification, main tree); stated in guide 11 | — |
| R42-6, R42-7 | No action (D-477) | — |

## B. R42-2 — GB-4 near-equality test
**The test:** `ImportPreChecksTest::test_gb4_equality_is_exact_never_trimmed_or_case_folded`.
- It uses the same six-field data provider as the other comparison tests.
- For each field, a second listed item differs from the cited part only by a **trailing space**, or **by case** where changing case actually alters the value.
- It asserts `conflicting-attestations`.

**First run, a test defect found and fixed.** Against the unchanged code, the `referenceDate` data set failed. The cause: `strtoupper('2026-11-01')` is identical to the original, because a date has no letters, so that listed item really agreed and passing was correct. The code was not at fault. The test now uses only variants that differ from the original and asserts there is at least one. After the fix: `OK (6 tests, 17 assertions)` against the correct code.

**Planted faults** (each a deliberate edit of `ImportPreChecks.php`, confined to the GB-4 comparison and reverted by an edit):

| # | Fault | Result |
|---|---|---|
| — | **pre-fault** sha256 of `ImportPreChecks.php` | `aee894084d67666962728414ea73dc3d2f40bbed9c5db3e0d0e37c6aa4d373e6`; `git diff` empty against `8ca004a28` |
| H1 | `array_map('trim', self::sixFields($attestation)) !== self::sixFields($cited)` | the new test fails for **all 6** data sets (`Tests: 6, Failures: 6`). C-1's exact-equality test alone stays `OK (1 test, 2 assertions)`, so C-1 is untouched. Whole file `Tests: 35, Failures: 6`: **only the new test caught it**, which confirms the R42-2 gap |
| H2 | `array_map('strtolower', …) !== array_map('strtolower', …)` on both sides | the new test fails for 5 data sets (`Failures: 5`). `referenceDate` correctly does not fail, because its only variant is the trailing space, which a case fold does not hide. Whole file `Tests: 35, Failures: 5` |
| — | **post-restoration** sha256 | `aee894084d67666962728414ea73dc3d2f40bbed9c5db3e0d0e37c6aa4d373e6`, identical to the pre-fault hash; `git diff` empty against `8ca004a28`; `OK (35 tests, 60 assertions)` |

## C. R42-3 — documentation only
- The docblock of `app/Contexts/Organisation/Application/Import/Ports/AttestationAnswerUnexpected.php` was rewritten.
- **The code is identical with comments stripped**: `php_strip_whitespace` of the `8ca004a28` version equals the current file's.
- New file sha256 prefix: `d32fd6f52931e82a…`.

## D. Regression (worktree with the corrections, on `8ca004a28`)
| Run | Result |
|---|---|
| `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation/Import/ImportPreChecksTest.php` | `OK (35 tests, 60 assertions)` (29 + 6): **passed** |
| … `PreCheckRefusalTest.php` | `OK (3 tests, 13 assertions)`: **passed** |
| … `GovernanceAttestationReadsMappingTest.php` | `OK (9 tests, 62 assertions)`: **passed** |
| … `tests/Unit/Contexts/Organisation` | `OK (478 tests, 1002 assertions)` (472 + 6): **passed** |
| `php vendor/bin/phpunit tests/Architecture/{ArchitectureRatchetTest,OrganisationImportBoundaryTest,OrganisationImportCallerTest}.php` | `OK (20, 1370)`, `OK (5, 12)`, `OK (13, 13)`: **passed** |
| Architecture suite, PostgreSQL harness, full default suite | **not run**: no production behaviour, database code or architecture-relevant import changed (one test, one docblock, one guide). The last Architecture suite run is in evidence 20 (487 tests, 0 failures, 72 could not execute). |

**Production hashes now:** `ImportPreChecks` `aee894084d676669…` (unchanged); `PreCheckRefusal` `e49437f6343bc3a4…` (unchanged); `AttestationAnswerUnexpected` `d32fd6f52931e82a…` (docblock only).

**Slice 4.3 has not started.**
