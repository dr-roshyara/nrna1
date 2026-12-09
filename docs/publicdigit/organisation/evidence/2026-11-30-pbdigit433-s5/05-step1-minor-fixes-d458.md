# 05 — Step 1 minor fixes S5S1-1 … S5S1-3 (D-458), test-first

## RED (new tests before the fixes)
JcsTest: Tests 73, Failures 8, Warnings 2 — the six non-strict-caller cases (S5S1-1), and malformed members (S5S1-3: two failures, two PHP warnings). The escaped-name test (S5S1-2) and the two 'safeguard alone' tests passed at once: they pin existing behaviour; their sensitivity is shown by faults M1–M3 below.

## GREEN
- Import tests: OK (104 tests, 129 assertions)
- Organisation unit: OK (266 tests, 593 assertions)
- Changed: JcsString::of(mixed) with a run-time is_string check; JcsObject::of refuses anything but a [name, node] list pair; PackageRowFields / SnapshotOutcomeFields take mixed and check via the new FieldValues; ImportFingerprints::package()/snapshot() scalar parameters are mixed (checked by JcsString::of). The earlier test expecting a strict_types TypeError now expects JcsRefused (stronger). Golden values unchanged.

## Planted faults (the three the review found would pass; each now caught, reverted, re-run green)
## Fault M1 — JSON_THROW_ON_ERROR removed (the serialiser's own UTF-8 safeguard)
1) Tests\Unit\Contexts\Organisation\Import\JcsTest::test_serialisation_alone_refuses_invalid_utf8_that_bypassed_construction
Tests: 73, Assertions: 83, Failures: 1.

## Fault M2 — construction's UTF-8 check removed (mb_check_encoding)
1) Tests\Unit\Contexts\Organisation\Import\JcsTest::test_construction_alone_refuses_invalid_utf8
Tests: 73, Assertions: 83, Failures: 1.

## Fault M3 — member names written without escaping
1) Tests\Unit\Contexts\Organisation\Import\JcsTest::test_member_names_with_quote_and_backslash_are_escaped_and_sorted_by_raw_bytes
Tests: 73, Assertions: 83, Failures: 1.
