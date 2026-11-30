# 06 — Step 2 (D-458): the Domain package, snapshot and row-outcome rules; the Application fingerprint port

## RED
Before implementation: Errors — Class "…Domain\Import\RegisterPackage" / OutcomeKind / RegisterValidation and "…Infrastructure\Import\JcsPackageFingerprint" not found.

## GREEN
.........................................                         41 / 41 (100%)
Register Validation (Tests\Unit\Contexts\Organisation\Import\RegisterValidation)
 ✔ A package breaking a package level rule is refused with data set "empty package id"
 ✔ A package breaking a package level rule is refused with data set "package id over 64"
 ✔ A package breaking a package level rule is refused with data set "package id with a slash"
 ✔ A package breaking a package level rule is refused with data set "reference date not ISO"
 ✔ A package breaking a package level rule is refused with data set "reference date not a calendar date"
 ✔ A package breaking a package level rule is refused with data set "no rows"
 ✔ A package breaking a package level rule is refused with data set "row id with a space"
 ✔ A package breaking a package level rule is refused with data set "row id over 64"
 ✔ A package breaking a package level rule is refused with data set "duplicate row ids"
 ✔ A valid package keeps its rows in order
 ✔ Each row rule with data set "1 start missing"
 ✔ Each row rule with data set "1 start not ISO"
 ✔ Each row rule with data set "1 start not a calendar date"
 ✔ Each row rule with data set "1 start a period"
 ✔ Each row rule with data set "1 term end not a calendar date"
 ✔ Each row rule with data set "1 name over 200"
 ✔ Each row rule with data set "1 contact invalid (Q-S5-8 a)"
 ✔ Each row rule with data set "1 shape wins over a missing number"
 ✔ Each row rule with data set "2 number missing"
 ✔ Each row rule with data set "2 number empty"
 ✔ Each row rule with data set "2 number invalid"
 ✔ Each row rule with data set "4 start after reference date"
 ✔ Each row rule with data set "4 start on the reference date is fine"
 ✔ Each row rule with data set "5 term end equal to start (Q-S5-11 a)"
 ✔ Each row rule with data set "5 term end before start"
 ✔ Each row rule with data set "8 no term → projected lapsed (D-390)"
 ✔ Each row rule with data set "9 importable"
 ✔ Each row rule with data set "a term already ended is importable as given (S5V-12)"
 ✔ Each row rule with data set "blank name is absent, not invalid"
 ✔ Each row rule with data set "absent name and contact are fine"
 ✔ 3 every row sharing a valid number is held
 ✔ 6 a number held by another record is held q s5 9 b
 ✔ 7 a number held by the record created from this row stays importable
 ✔ Outcomes are one per row in row order
Validation Snapshot And Fingerprint Port (Tests\Unit\Contexts\Organisation\Import\ValidationSnapshotAndFingerprintPort)
 ✔ The domain package through the port gives the golden package fingerprint
 ✔ The validated snapshot through the port gives the golden snapshot fingerprint
 ✔ The importable set is exactly the importable and projected lapsed rows
 ✔ Submission and execution give the same fingerprints
 ✔ A snapshot must cover exactly its packages rows in order
 ✔ A snapshot requires a wellformed id and package fingerprint
 ✔ The application port names no infrastructure type s5s1 7
OK (41 tests, 52 assertions)

## Corrections during GREEN (disclosed)
- The S5S1-7 test first rejected the word 'Infrastructure' anywhere in the port file (its docblock says 'never Infrastructure'); narrowed to the port's `use` imports, which is the actual rule.
- A test for importableRows() (the D-387 executable set) was missing; added before the planted faults.
- The Architecture guard OrganisationCalendarConversionGuardTest (S-6e) flagged RegisterPackage.php: its free-function `date(` pattern matched the text 'date (' inside an exception-message STRING (the guard strips comments, not strings). The accepted guard was NOT changed; the message was reworded. Observation for the reviewer: the guard's pattern also scans string literals (a false-positive source).

## Planted faults (each reverted; re-run green)
## Fault D1 — a number held by another record is reused (Q-S5-9 (b) broken)
1) Tests\Unit\Contexts\Organisation\Import\RegisterValidationTest::test_6_a_number_held_by_another_record_is_held_q_s5_9_b
Tests: 145, Assertions: 181, Failures: 1.

## Fault D2 — a term end equal to the start is accepted (Q-S5-11 boundary)
1) Tests\Unit\Contexts\Organisation\Import\RegisterValidationTest::test_each_row_rule with data set "5 term end equal to start (Q-S5-11 a)" (App\Contexts\Organisation\Domain\Import\PackageRow Object (...), App\Contexts\Organisation\Domain\Import\OutcomeKind Enum (Held, 'held'), 'contradictory-term')
Tests: 145, Assertions: 181, Failures: 1.

## Fault D3 — held rows included in the executable set (D-387 broken)
1) Tests\Unit\Contexts\Organisation\Import\ValidationSnapshotAndFingerprintPortTest::test_the_importable_set_is_exactly_the_importable_and_projected_lapsed_rows
Tests: 145, Assertions: 181, Failures: 1.

## Fault D4 — the snapshot is not bound to exactly its package's rows
1) Tests\Unit\Contexts\Organisation\Import\ValidationSnapshotAndFingerprintPortTest::test_a_snapshot_must_cover_exactly_its_packages_rows_in_order
Tests: 145, Assertions: 179, Failures: 1.

## Regression
- Import tests: OK (145 tests, 181 assertions)
- Organisation unit: OK (307 tests, 645 assertions)
- Architecture (worktree): Tests 469, Errors 72 (known SQLSTATE[08006] baseline), Failures 0 — after the message rewording.
- Golden fp(P) and fp(V) reproduced through the Domain + port path.
