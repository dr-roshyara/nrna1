# 44: Step 7, slice 7.1 — PostgreSQL recovery, refusals, C2, R5X-7, personal data (D-518)

## Scope and authority
- **D-518** (the Principal, 2026-12-08): GO for slice 7.1 only, test-only, under plan Rev 2.1 (D-513), §C.2 items 1–9 and 13 and the technique notes, §D 7.1.
- **Baseline:** worktree `313b2f6fb` (Step 6 closed, D-517).
- **No production file changed.**
- **Engineering briefing:** the plan's `ff4529f06f4544918696dab4e96e3b6b` (no new EKS input).
- **Risk tier:** R0 (a new test file), as plan §E.

## A. Files
| File | Change | sha256 |
|---|---|---|
| `tests/Feature/Contexts/Organisation/Import/ImportRecoveryPostgresTest.php` | new: 10 tests, plus the test-only overrides `RecoveryReferences`, `RecoveryRecorder`, `RecoveryRowStore`, `FixedOrganisationClock` | `4ea7ddd9a200e343330da51811e3b9ac0ed58fb4a50ce16991ff758e4032c52a` |
| `developer_guide/organisation/13_…md` (part 4), `00_index.md` | guide | — |

## B. Technique (plan §C.2)
- **No production seam.** Each fault is a one-shot, targeted override bound with `$this->app->instance(Port::class, …)`. It wraps the real adapter resolved before the override, and `tearDown` forgets every override.
- **Recovery:** always a plain re-run through the container-resolved `ExecuteAttestedImportHandler`.
- **A staged transient error carries SQLSTATE 08006.**
- **The later day** is a test double of the `OrganisationClock` port, one day ahead of the database clock; the database clock is not moved.
- **The later-day package** has exactly one Importable row, which already has a kept intent (C678-7).
- **C2 is built as its precedent builds it** (`AttestedMembershipStandingThroughC2Test::c2`): the real repository and closer on the organisation's connection, with the precedent's test-only `isLedger` / working-organisation stubs. Through the container it would answer `source-not-ledger`, because this harness seeds no central registry (C678-2).

## C. The tests (isolated harness, the pinned image `postgres:15@sha256:7da5d534…`): `Tests: 10, Assertions: 84, Deprecations: 1`, `suite.exit` 0
| Test | Result proven |
|---|---|
| window a | run 1 `completed-with-waiting`, r-001 `person-store-unavailable`; E recorded, no R; run 2 `completed`, `recorded`; one E, one membership |
| window b | Identity issued R, but S-3 did not save it; run 2 `recorded` with **the same** R (S-3 `issued`, C678-3); one membership |
| window c | S-4 appended, then the call failed: `membership-unavailable`, the intent kept, one membership and one fact; run 2 `recorded`, citing **the kept intent id**; still one membership and one fact |
| window c, later day | run 2 on the next organisation day: `recorded`; exactly one intent, whose recording date is **the first day** (S5P-1); one membership and one fact |
| window d | the first `recorded` result write fails (inside `protect`): the run is `failed` / `own-store-failure`, the original exception propagates, there is no result, S-4 had appended; run 2 `recorded`: one membership, one fact, one result |
| authority boundary | one S-4 call made while `gov_decision_log_heads` is held `FOR UPDATE` on a second connection: `authority-boundary`, `completed-with-waiting`, the intent released, no membership; run 2 `recorded` |
| idempotency conflict | a different command (another importer) pre-recorded under r-001's S-5 key: the run fails `idempotency-key-conflict`; one kept intent, no result; the report says `outcome-unknown` |
| C2 | for the end-to-end package's three Importable rows, by R at the closed boundary:<br>• r-001 coverage `[2020-01-15, open)`, in force `[2020-01-15, 2027-01-14]`;<br>• r-002 coverage `[2019-01-01, open)`, in force `[2019-01-01, 2025-12-31]`;<br>• r-003 coverage `[2021-06-01, open)`, in force **none** (D-390) |
| R5X-7 | `DELETE FROM org_person_records` is refused with the trigger's own message, "org_person_records: a person record is never deleted (S-3)"; the record stays |
| personal data | a waiting run (window a) and a failing run (window d) on the end-to-end package: no "Ada Example", "Bea Example", "Cy Example" or "ada@synthetic-pilot.test" in the exception chain (`getPrevious`), the serialised report, or the logged messages and contexts (`MessageLogged`) |

**GREEN-at-once, declared (plan §F):** the tests prove existing behaviour. Their proof is §D.

**Two corrections during the slice, disclosed:**
1. **The first harness run stopped** on `Cannot override final method PHPUnit\Framework\TestCase::count()`: my helper was named `count()`. It was renamed `rowsIn()`. This is the same class of mistake as `run()` in Step 5.
2. **R5X-7, see §D (F71-7).**

## D. Planted faults (a temporary worktree at `313b2f6fb` with the new test file; each fault applied, the test file run in the harness, the file restored and its hash checked; the worktree removed; no repository file edited)
| # | Fault | File (before hash) | Mutated hash | Result |
|---|---|---|---|---|
| F71-1 | `external()`: `if ($class === FailureClass::Transient) {` → `if (false) {` (a transient external error fails the run) | `ImportRowExecutor.php` (`015fc340…`) | `d2da9d635ed748f1818c76c32058dd36c0aa9b805f3b2f4c70ceb027af4bda4b` | killed, 5 errors: windows a, b, c, c later day, personal data |
| F71-2 | the S-4 transient wait releases the intent (`releaseWithResult` instead of a result citing it) | `ImportRowExecutor.php` | `2cd3ca2f2d8dc53c2a1486b901fd40845b41b63f97eb9562d65373cd0f11334b` | killed, 2: window c, window c later day |
| F71-3 | `own()`: `$fail(RunFailureReason::OwnStoreFailure, $e);` → `return null;` | `ImportRowExecutor.php` | `a19aabc29a76f4fe5dc1c07526afe73460b553c4284e845b3902e4224d679763` | killed, 2: window d, personal data |
| F71-4 | `'boundary-not-closed' => 'wait:authority-boundary'` → `'final:refused-authority-competence-undetermined'` | `ImportRowExecutor.php` | `202228ee7017975e39a33cb350ac475dfd0ddcbd9a4bf9455d2172d07f1287ae` | killed, 1: authority boundary |
| F71-5 | `'idempotency_key_conflict' => 'fail:idempotency-key-conflict'` → `'final:held'` | `ImportRowExecutor.php` | `0137163432871dc02205b47678d85769869db87b77959c9b45a027c4ffe0aa5a` | killed, 1: idempotency conflict |
| F71-6 | the intent drops the term end (`$start, $until,` → `$start, null,`) | `ImportRowExecutor.php` | `8ee38f16cfdca44bf43b2b4c69f99a3333f81e7d33b45e3971cefa2ed3de76bf` | killed, 1: C2 |
| F71-7 | the `org_person_records_no_delete` trigger removed | migration `2026_11_28_500200_…` (`495b942581e772337a2da352cff496ef845f43143f63b3bbcbe3f70261284ee5`) | `6682ba7cebc1ff4d804f0ca38da197114d82926d0caeec7e97b2735b2e777640` | **first SURVIVED** (see below); after the correction, **killed**, 1 failure |
| F71-8 | the handler logs the rows' names (`Log::info('import rows', ['names' => …])` after `$today = …`) | `ExecuteAttestedImportHandler.php` (`483e823d…`) | `6f6d0efdd23615b138492fbe4f0859e663efb25e8e5010ccd4302612f3c378f7` | killed, 1: personal data |

**F71-7: a gap in my own test, found by the planted fault and corrected within the slice.**
- **What happened:** the R5X-7 test first asserted only that the error message names `org_person_records`. With the trigger removed it still passed: `Tests: 10, Assertions: 84`.
- **Why:** the delete is **also** refused by the foreign key `org_member_numbers_record_fk`. Every Importable row has a member number, and a number is never removed (D-413). So the looser assertion could not tell which protection fired.
- **The correction:** the test now asserts the trigger's own message, "org_person_records: a person record is never deleted (S-3)" (migration 500200 :82).
- **The replay:** on a fresh temporary worktree with the corrected test (`--filter r5x7`), `Tests: 1, Assertions: 4, Failures: 1`. The actual error was `SQLSTATE[23503] … violates foreign key constraint "org_member_numbers_record_fk"`, which shows the second protection.
- **Conclusion:** R5X-7 is unreachable on PostgreSQL by **two** mechanisms, the trigger and the FK.
- **What was re-run against the corrected file:** F71-1 … F71-6 and F71-8 ran against the test file before this one-assertion change. Only the R5X-7 test changed, so their results stand. F71-7 was re-run against the corrected file.

## E. Regression
- **Organisation PostgreSQL directory** (the harness, the pinned image): `Tests: 244, Assertions: 1065, Deprecations: 1`, `suite.exit` 0. That is 234 before, plus 10.
- **Not run:** unit and Architecture (no unit, architecture or production file changed).
- **`bootstrap/cache/services.php`:** restored after the runs; not committed.

## F. Next
Slice 7.2 (the race, two packages, isolation) needs its own GO. Then the independent review of Step 7.
