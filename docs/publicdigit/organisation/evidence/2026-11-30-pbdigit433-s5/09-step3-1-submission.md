# 09 — Step 3.1: package submission (D-459; plan Rev 2.1 §6.1; S5S2-4, S5S2-8)

## Design (disclosed)
- In-process, typed submission (D-455): the command carries the Domain's typed rows; the closed schema and type refusals are enforced by PackageRow / RegisterPackage (S5S2-4; PackageRow now also refuses invalid UTF-8). No JSON decoding — which avoids PHP's silent last-wins handling of duplicate JSON keys.
- The command has NO fingerprint field; fp(P) is computed by the handler (S5S2-8).
- One snapshot per package (D-455): a re-submission of the same content returns the stored P and V unchanged (never re-validated); the same id with other content is refused (D-388). The snapshot id is named by the submitter (like the package id; the plan leaves its source open).
- Holdings come from Organisation's own person records (port NumberHoldings; implementation in 3.4); a failure propagates and nothing is stored.

## RED
Before implementation the test file could not load: Interface "…\Application\Import\Ports\ImportStore" not found.

## GREEN
...........                                                       11 / 11 (100%)
Submit Register Package Handler (Tests\Unit\Contexts\Organisation\Import\SubmitRegisterPackageHandler)
 ✔ A package is submitted with fingerprints computed by organisation and stored with its one snapshot
 ✔ The command carries no fingerprint s5s2 8
 ✔ The holdings decide the snapshot
 ✔ A package level refusal stores nothing and reads no holdings
 ✔ An invalid snapshot id stores nothing
 ✔ Resubmitting the same content returns the stored package and snapshot unchanged
 ✔ The same package id with other content is refused and the stored package is unchanged
 ✔ The same package id in another organisation is independent
 ✔ A concurrent submission of the same content is already submitted and of other content refused
 ✔ A holdings failure propagates and nothing is stored
 ✔ Invalid utf8 in a row is refused before anything is submitted s5s2 4
OK (11 tests, 29 assertions)
- Import tests: OK (170 tests, 226 assertions)
- Organisation unit: OK (332 tests, 690 assertions)

## Planted faults (each reverted; re-run green)
## Fault S1 — a resubmission is not compared by fingerprint (changed content would pass as already submitted)
1) Tests\Unit\Contexts\Organisation\Import\SubmitRegisterPackageHandlerTest::test_the_same_package_id_with_other_content_is_refused_and_the_stored_package_is_unchanged
2) Tests\Unit\Contexts\Organisation\Import\SubmitRegisterPackageHandlerTest::test_a_concurrent_submission_of_the_same_content_is_already_submitted_and_of_other_content_refused
Tests: 11, Assertions: 27, Failures: 2.

## Fault S2 — a holdings failure swallowed and read as 'nobody holds it' (fail open)
1) Tests\Unit\Contexts\Organisation\Import\SubmitRegisterPackageHandlerTest::test_a_holdings_failure_propagates_and_nothing_is_stored
Tests: 11, Assertions: 29, Failures: 1.
