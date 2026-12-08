# 51: Step 8, slice 8.2 — a CHECK-safe `changed-since-attestation` reason (R5X-5, D-525)

## Scope and authority
- **D-525** (the Principal, 2026-12-09, "GO for S-5 slice 8.2"; main tree `2d0e357a6`): plan Rev 2.1 §C.3 item 2, J-4 (a) (D-513). Production and test-first.
- **Baseline:** worktree `210269442`.

## A. Files
| File | Change | sha256 |
|---|---|---|
| `app/Contexts/Organisation/Application/Import/ImportRowExecutor.php` | the `changed-since-attestation` write passes the reason through the new pure `storableReason()` | before `015fc340e5b14e080dc04805b649af0fbdfdfed91c5c93319a4efaedb3f21261`, after `60089629389473efa730c47fee9333200ca2a5f9171e48981cdeeac694f0397e` |
| `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php` | `ExecRowStore::REASON_CHECK` enforced in `appendResult`; the RED test (4 data sets); the guard test | `d515350a7fb5ad4cedd8c2f175e9bfb1f561a906a4ac3ca0f50d6ddee41509d9` |
| `developer_guide/organisation/13_…md` part 7, `00_index.md` | the guide | — |

**Unchanged:** `RegisterValidation` and the fingerprints. The Step 5 pins `number-already-held` (`test_a_row_no_longer_importable_…`) and `member-number-held-by-another-record` (`test_a_number_taken_mid_run_…`) are unchanged, and pass.

## B. RED (before the production change)
- **Command:** `php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php`.
- **Result:** `Tests: 85, Assertions: 2793, Errors: 5`.
  - **4 errors:** `test_a_shape_refusal_on_re_validation_is_stored_with_a_check_safe_reason_r5x_5`, one per data set: `LogicException: org_import_row_results_reason CHECK refuses 'invalid-shape:startDate'` (likewise `termEnd`, `name`, `contactEmail`).
  - **1 error:** the guard test, `Call to undefined method ImportRowExecutor::storableReason()`.
- **The other 80 tests passed under the stricter double.** No other reason written in these tests violates the CHECK.

## C. GREEN
- **`ImportRowExecutorTest`:** `OK (85 tests, 2825 assertions)`. After the alphabet samples (§D, F82-6), `OK (85 tests, 2829 assertions)`.
- **Organisation unit directory:** `OK (725 tests, 4347 assertions)`. This ran before the alphabet samples (+4 assertions), which touch only the guard test.
- **Architecture, the import guards** (`--testsuite Architecture --filter OrganisationImport`): `Tests: 72, Assertions: 87`, OK. So G-INT, G-CTX, G-SQL and G-PR still hold for the changed executor.
- **Organisation PostgreSQL directory** (the isolated harness, the pinned image, run after the production change): `Tests: 248, Assertions: 1112, Deprecations: 1`, `suite.exit` 0.

## D. Planted faults (scratch copies of the changed executor, scratch bootstrap; every run executed **85** tests; the repository file unchanged afterwards)
| # | Fault (`old` → `new`) | Mutated hash | Result |
|---|---|---|---|
| F82-1 | the call site: `self::storableReason($now[$row]?->reason)` → `$now[$row]?->reason` | `f7283a16be9e49add28bdfc71fcf60aa6e5c19cbbe96d3a073fb49b9ae9cc240` | **killed:** the RED test (4 data sets) |
| F82-2 | `storableReason`: `strtolower(...)` removed | `57bd2845545c24777b73abf98c87cf3edbdef89bd1a2870dbad5a20c82944dcf` | **killed:** the RED test and the guard |
| F82-3 | no camel split: `return strtolower(str_replace(':', '-', $reason));` (CHECK-safe, but not the plan's table) | `06c85cd31a06e25b75960cb20c2ff623b1af86960a17f4c59545b7082b6e876f` | **killed:** the RED test and the guard |
| F82-4 | the colon kept: `str_replace(':', '-', …)` removed | `5fb272c5e1bfda53e4bba10554601c07305f155c401d75324d1dd89c8281ce65` | **killed:** the RED test and the guard |
| F82-5 | `return null;` (the reason dropped) | `090061272d78a0dc1d0584a78b67bc85df96d754b32638aad2e4a948ca944b65` | **killed:** the RED test, the guard, and the Step 5 pin `test_a_row_no_longer_importable_…` |
| F82-6 | every reason rewritten: `str_replace('_', '-', …)` around the mapping | `1cf63e86d1038450e7de4b20c089dd53966c754b98d1d37e4bbf68f068416859` | **at first SURVIVED all 85** (no validation reason contains `_`). The guard then gained samples from the CHECK's whole alphabet for the rule "a CHECK-safe reason passes unchanged". Re-run: **killed** (the guard) |

## E. Limits
- **The unit proof runs on the double's copy of the CHECK** (`ExecRowStore::REASON_CHECK`, copied from migration 500600:92).
- **No PostgreSQL test writes an `invalid-shape` row result.** The PostgreSQL regression shows nothing broke; it does not exercise the real constraint with a mapped reason. Slice 8.3 may add this; it is not part of D-525.
- **The guard reads `RegisterValidation`'s source literals.** A dynamically built reason would escape it.

## F. Next
An independent review of slice 8.2, then the Principal's decision and the GO, or not, for slice 8.3.
