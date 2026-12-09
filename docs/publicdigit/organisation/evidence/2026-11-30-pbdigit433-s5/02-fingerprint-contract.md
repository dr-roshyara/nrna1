# 02 — Fingerprint contract (D-398 TD-1; D-457; plan Rev 2.1 §5.0, §6.1, §6.3; caveat B)

## Independent golden values (computed outside the implementation)
Hand-written canonical P:
```
{"package":"synthetic-pilot-2026-11","referenceDate":"2026-11-01","rows":[{"contactEmail":"ada@synthetic-pilot.test","memberNumber":"M-0001","name":"Ada Example","row":"r-001","startDate":"2020-01-15","termEnd":"2027-01-14"},{"contactEmail":null,"memberNumber":null,"name":null,"row":"r-002","startDate":"2021-06-01","termEnd":null}]}
```
coreutils: `printf '%s' "$P" | sha256sum` → 15a3eb6568c97e2fd2c5d3b8651477dd0a9a4b2a7fd4e52264a2b56baa9d292c
Python hashlib (sha256 of the same bytes) → 15a3eb6568c97e2fd2c5d3b8651477dd0a9a4b2a7fd4e52264a2b56baa9d292c

Hand-written canonical V:
```
{"outcomes":[{"outcome":"importable","reason":null,"row":"r-001"},{"outcome":"held","reason":"member-number-missing","row":"r-002"}],"package":"synthetic-pilot-2026-11","packageFingerprint":"sha256:15a3eb6568c97e2fd2c5d3b8651477dd0a9a4b2a7fd4e52264a2b56baa9d292c","snapshot":"snap-001","validationVersion":"organisation-import/v1"}
```
coreutils sha256sum → a3b65f55a43faa8d8911490c0abe5e17a7ff2d3e872d7f5482a842df0b52a035

## RED
Before implementation: Errors (Class "…\ImportFingerprints" not found; the data-provider rows also errored on the missing PackageRowFields).

## GREEN
...............                                                   15 / 15 (100%)
Import Fingerprints (Tests\Unit\Contexts\Organisation\Import\ImportFingerprints)
 ✔ The package canonical form and fingerprint equal the golden values
 ✔ The snapshot canonical form and fingerprint equal the golden values and name the package
 ✔ Submission and execution constructions give the identical fingerprint
 ✔ Any single change alters the package fingerprint with data set "package id"
 ✔ Any single change alters the package fingerprint with data set "reference date"
 ✔ Any single change alters the package fingerprint with data set "row id"
 ✔ Any single change alters the package fingerprint with data set "member number"
 ✔ Any single change alters the package fingerprint with data set "name"
 ✔ Any single change alters the package fingerprint with data set "start date"
 ✔ Any single change alters the package fingerprint with data set "term end"
 ✔ Any single change alters the package fingerprint with data set "contact e-mail"
 ✔ Any single change alters the package fingerprint with data set "null versus empty string"
 ✔ Any single change alters the package fingerprint with data set "row order"
 ✔ Any single change alters the package fingerprint with data set "one row fewer"
 ✔ The snapshot fingerprint changes with its package fingerprint version and any outcome
OK (15 tests, 22 assertions)

## Planted faults (each reverted; re-run green)
## Fault F1 — a field (contactEmail) left out of the fingerprint
1) Tests\Unit\Contexts\Organisation\Import\ImportFingerprintsTest::test_the_package_canonical_form_and_fingerprint_equal_the_golden_values
Tests: 15, Assertions: 21, Failures: 1.

## Fault F2 — null written as an empty string (null/absence distinction lost)
1) Tests\Unit\Contexts\Organisation\Import\ImportFingerprintsTest::test_the_package_canonical_form_and_fingerprint_equal_the_golden_values
2) Tests\Unit\Contexts\Organisation\Import\ImportFingerprintsTest::test_the_snapshot_canonical_form_and_fingerprint_equal_the_golden_values_and_name_the_package
3) Tests\Unit\Contexts\Organisation\Import\ImportFingerprintsTest::test_the_snapshot_fingerprint_changes_with_its_package_fingerprint_version_and_any_outcome
Tests: 15, Assertions: 17, Failures: 3.
