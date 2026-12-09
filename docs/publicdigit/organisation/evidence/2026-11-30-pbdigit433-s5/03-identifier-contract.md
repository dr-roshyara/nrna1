# 03 — Deterministic identifier contract (D-457; plan Rev 2.1 §6.7; S5P-11, S5V-11)

Namespace S5_IMPORT_NS_V1 = 64351aa1-309b-4c26-a2f0-bb6765f38cba — generated once with Python `uuid.uuid4()` on 2026-11-30 and fixed; never to change.

## Independent golden values (Python `uuid.uuid5`, not the implementation)
```
person-key name='s5/v1/person-key/aaaaaaaa-1111-4111-8111-111111111111/23:synthetic-pilot-2026-11/r-001' -> 6b270bfa-bfa4-5754-8905-2b73ec6b2abf
member     name='s5/v1/member/aaaaaaaa-1111-4111-8111-111111111111/23:synthetic-pilot-2026-11/r-001' -> bb3905cf-e00f-50c7-8005-41dfa3ac8681
fact       name='s5/v1/fact/aaaaaaaa-1111-4111-8111-111111111111/23:synthetic-pilot-2026-11/r-001' -> 739ec73e-57fa-55dc-a041-ce414fd8653c
s4-key     name='s5/v1/s4-key/aaaaaaaa-1111-4111-8111-111111111111/23:synthetic-pilot-2026-11/r-001' -> ddc5f8d4-91bc-5a9d-a627-e7622143344a
member P='ab' row='c'  -> 15350d7f-e2f4-5b3e-9d7e-48073d5d5337
member P='a'  row='bc' -> bb008ca7-8ab1-57cc-9d8f-3b5c252d7cad
```

## RED
Before implementation: Tests 16, Errors 8 (Class "…\ImportIdentifiers" not found), Failures 8 (the refusal cases got the missing-class error, not the expected refusal).

## GREEN
................                                                  16 / 16 (100%)
Import Identifiers (Tests\Unit\Contexts\Organisation\Import\ImportIdentifiers)
 ✔ The namespace is the fixed versioned constant
 ✔ The derived identifiers equal the golden values
 ✔ The derivation is deterministic across calls and runs
 ✔ The four identifiers of one row are distinct
 ✔ The organisation is normalised to lower case
 ✔ The length prefix keeps package and row boundaries unambiguous
 ✔ Another organisation package or row gives other identifiers
 ✔ The keys fit the s3 and s4 key limits
 ✔ A package or row id outside the contract is refused with data set "empty package"
 ✔ A package or row id outside the contract is refused with data set "package over 64"
 ✔ A package or row id outside the contract is refused with data set "package with a slash"
 ✔ A package or row id outside the contract is refused with data set "package with a space"
 ✔ A package or row id outside the contract is refused with data set "empty row"
 ✔ A package or row id outside the contract is refused with data set "row over 64"
 ✔ A package or row id outside the contract is refused with data set "row with a colon"
 ✔ A package or row id outside the contract is refused with data set "non-ASCII row"
OK (16 tests, 24 assertions)

## Planted faults (each reverted; re-run green)
## Fault U1 — package and row concatenated without the length prefix
1) Tests\Unit\Contexts\Organisation\Import\ImportIdentifiersTest::test_the_derived_identifiers_equal_the_golden_values
2) Tests\Unit\Contexts\Organisation\Import\ImportIdentifiersTest::test_the_length_prefix_keeps_package_and_row_boundaries_unambiguous
Tests: 16, Assertions: 20, Failures: 2.

## Fault U2 — the organisation id not normalised to lower case
1) Tests\Unit\Contexts\Organisation\Import\ImportIdentifiersTest::test_the_organisation_is_normalised_to_lower_case
Tests: 16, Assertions: 24, Failures: 1.
