# 14: Step 3.4: member-number holdings from Organisation's own person records (D-465)

## Scope and authority
- **D-465:** plan `docs/plans/20261201-2042-s5-step3-4-organisation-number-holdings-plan.md` approved as written; class in the Application layer.
- **D-464:** Step 3.3 closed; carry-over S5S3G-1 … S5S3G-3.
- **Branch:** `organisation/s5-thin-import-coordinator`, base `1b8601344`.
- **Ran on:** the isolated harness only (the PBDIGIT-324 guard line was printed); synthetic data.
- **Not authorised:** Step 3.5 (Step 3's close-out), plan Steps 4 to 9, merge, push, production entry point.

## EKS
- **Briefing `5ddae63eec8d4e34af8223a0e085ad9b`: REFUSED** (`MISSING_PACKAGE`: no knowledge package for the Organisation context). Nothing was supplied. Its contribution record is copied unedited into the plan.
- **One EKS hook reminder** (L1, non-blocking) fired when the plan was written: "the plan must report the refusal and must not invent architectural answers". The plan complies.
- **No other EKS input.**

## Phase A: Step 3.3 carry-over (`53a666a8c`, committed separately)
- **S5S3G-1:** the `ImportLock` port and `PostgresSessionImportLock` docblocks state the rule: leave only your own proven transaction open; never manage transactions; only the proven transaction is committed. The code diff is comments only.
- **S5S3G-2:** the guide 09 snippet shows the proof capture (`pid`, `txid_current()`) and the pre-COMMIT identity check.
- **S5S3G-3:**
  - a new test, `test_an_operation_that_commits_by_itself_is_refused_but_its_own_commit_stays_committed`: `LogicException`; 1 row stays committed; level 0;
  - the reconnect test also asserts `transactionLevel() === 0`.
- **GREEN at once** (`Tests: 29, Assertions: 108`). These tests pin existing behaviour; no RED was fabricated.

## Phase B: the holdings
**New:** `app/Contexts/Organisation/Application/Import/PersonRecordNumberHoldings.php`. Not in parent-plan §10's list; disclosed in the Step 3.4 plan.

**Changed:** `OrganisationServiceProvider` (the `NumberHoldings` binding).

**Contract:**
- distinct valid numbers, looked up once each, by the raw string, through Organisation's own `PersonRecordRepository::findByMemberNumber`;
- **OwnRecord** = import origin (P, a row of P carrying that number);
- **OtherRecord** = any other holder;
- **absent** = nobody;
- `PersonStoreUnavailable` and `NotTheRoutedOrganisation` propagate;
- a record not carrying the number → `PersonRecordIntegrityFailure`.

### RED (tests written first)
- **Unit** `PersonRecordNumberHoldingsTest`: `Tests: 13, Assertions: 4, Errors: 9, Failures: 4, Warnings: 1`. Every reason is `Class "…\PersonRecordNumberHoldings" not found`; the 4 failures are the `expectException` tests receiving that `Error`, and T14 finding no source.
- **PostgreSQL** `PostgresNumberHoldingsTest`: `Tests: 4, Errors: 4`. 3 are `Target [...\Ports\NumberHoldings] is not instantiable`; 1 is the missing class.
- **A test correction before GREEN (disclosed):** T14 first scanned the whole file text, so the class's own docblock words ("no Membership or Identity") would have tripped it. It now scans the **code**, with comments stripped by `token_get_all`. `Connection` was also added to the forbidden list.

### GREEN
- **Unit:** `OK (13 tests, 33 assertions)`.
- **PostgreSQL:** `OK, but there were issues! Tests: 4, Assertions: 8, Deprecations: 1`.

### Test matrix (plan §3)
| Test | Where |
|---|---|
| T1 no valid numbers, nothing asked · T2 nobody → absent · T3 own row → OwnRecord · T4 another row of P → OtherRecord · T5 another package → OtherRecord · T6 no origin → OtherRecord · T7 invalid and empty numbers never asked · T8 duplicates asked once · T9 store failure propagates · T10/T10b non-carrying record or no number → integrity failure · T11 raw keys `"0042"` ≠ `"42"` · T14 dependency scan | unit |
| T3/T5 through the binding on the real routed S-3 store · T9 an unreachable store · T12 isolation (B invisible to A; B while routed to A → `NotTheRoutedOrganisation`) · T13 the real `SubmitRegisterPackageHandler`: another record's number → Held `number-already-held`, own → Importable, free → Importable | PostgreSQL |

### Planted faults (each reverted by copying back the GREEN file; final hash `62a6fd0a81a450a7…`; `grep PLANTED app/` → 0)
| Fault | Caught by |
|---|---|
| H1: own record ignores the row | unit T4 (the PostgreSQL tests have no "another row of P" case and stayed green; T4 is the intended test) |
| H2: store failure swallowed as "nobody" | unit T9 and PostgreSQL T9 |
| H3: integrity check removed | unit T10 and T10b |
| H4: invalid numbers looked up (the validity filter removed) | unit T1 and T7 (errors: an invalid number cannot even become a `MemberNumber`) |
| H5: the origin's package ignored | unit T5; PostgreSQL T3/T5 and **T13** (the end-to-end submission) |

## Regression
- **Organisation unit:** `OK (424 tests, 844 assertions)` (411 + 13).
- **Organisation PostgreSQL directory:** `OK, but there were issues! Tests: 144, Assertions: 483, Deprecations: 1` (139 + 1 carry-over + 4). 0 failures, 0 errors, 0 skips.
- **Architecture suite:** `Tests: 469, Assertions: 2863, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`. **0 failures.** 72 of 72 errors are SQLSTATE[08006] (no PostgreSQL outside the harness).
- **Full default PostgreSQL suite** (one run): `FAILURES! Tests: 815, Assertions: 20212, Failures: 15, Deprecations: 1`. **0 errors, 0 skips.**
  - **The 15 failure names are identical, by sorted-name diff, to evidence 12 §8** (the PBDIGIT-432 baseline).
  - **S5S3-13 did not occur.** Its cause is not established; it stays under observation (D-463).

## Limitations
- **One lookup per distinct number (N queries).** Acceptable for the thin, synthetic scope; no batch read was added (no new persistence, per the plan).
- **The holdings are read at submission time and are not frozen.** Re-validation at execution (Step 5) reads them again, by design (parent plan §6.1 "changed since attestation").
- **The PostgreSQL tests cover own versus other through package and origin, not "another row of P".** That case is covered by unit T4.
