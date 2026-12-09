# 19: Step 4, slice 4.1 — review conditions C1–C3 closed; correction to evidence 18

## Scope and authority
- **Review:** `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-1-independent-review.md` (independent, read-only; ACCEPT WITH CONDITIONS; F41-1 … F41-7 MINOR). Saved verbatim; committed with D-474.
- **D-474** (the Principal, 2026-12-02): slice 4.1 accepted with conditions C1–C3, all to close before 4.2; dispositions for F41-3 … F41-6 and the port representation. **Slice 4.2 is not authorised.**
- **Evidence 18 is not rewritten.** Where it was wrong, this record corrects it (§C).
- **Original commit `4ebb12341` is not amended.** Corrections are a new commit on top of it.
- **No production code changed.** The C1 fault was planted and then restored byte-identical (§B).
- **EKS:** no EKS input was received.

## A. Disposition of every finding
| Finding | Disposition | Where |
|---|---|---|
| **F41-1** GB-4 item fields mostly unpinned | **Corrected (C1).** New test asserts all ten values with distinct inputs; a planted swap turns it RED | §B |
| **F41-2** "all 14 PostgreSQL tests passed through" the C-1 confirmation | **Corrected (C2):** 12 of 14 | §C.1 |
| **F41-3** range ends not on PostgreSQL | **Accepted deviation (D-474):** unit-only, PostgreSQL range-end verification not claimed | §C.2 |
| **F41-4** damaged-row insert and boundary lock beside the G6 helper | **Disclosed and accepted as test-only (D-474)** | §C.3 |
| **F41-5** architecture test path outside parent §10 | **Corrected:** checks moved (`git mv`) into `OrganisationImportBoundaryTest.php`, the §10 name; the extra file no longer exists | §D |
| **F41-6** no "no S-5 caller outside Organisation" test | **Corrected:** `OrganisationImportCallerTest.php` (the §10 name) added, proven by a planted caller | §D |
| **F41-7** stale records | **Corrected (C3):** story, DEVELOPMENT-STATUS, roadmap and TODO view updated (main tree) | §E |
| Planted-fault restoration statement (my own overstatement, reported before the review) | **Corrected (C2)** | §C.4 |

## B. C1 — GB-4 ten-value test (F41-1)
- **Test:** `tests/Unit/Contexts/Organisation/Import/GovernanceAttestationReadsMappingTest.php::test_gb4_every_one_of_the_ten_item_values_is_carried_to_its_own_field`.
  - Eight distinct strings (`res-F41`, `part-F41`, `pkg-F41`, `sha256:a…`, `snap-F41`, `sha256:b…`, `2025-01-02`, `validation-v7`) and two distinct days (2026-03-04, 2027-05-06).
  - The test itself asserts the eight strings are mutually distinct, then asserts each of the ten output values separately.
- **Against the unchanged adapter:** `OK (1 test, 12 assertions)`. As expected: the adapter was correct by inspection (review §3); the gap was the test.
- **Planted fault C1-S** (deliberate edit of `GovernanceAttestationReads.php`, the GB-4 item mapping):
  ```
  -            $a->packageFingerprint, $a->snapshot, $a->snapshotFingerprint, $a->referenceDate, $a->validationVersion,
  +            $a->packageFingerprint, $a->snapshot, $a->snapshotFingerprint, $a->validationVersion, $a->referenceDate,
  ```
  - New test: `Failed asserting that two strings are identical. -'2025-01-02' +'validation-v7'` → `Tests: 1, Assertions: 9, Failures: 1`.
  - **Whole file:** `Tests: 9, Assertions: 59, Failures: 1`. Only the new test caught it, which confirms F41-1: the eight earlier tests passed with the swap.
- **Restored** from a byte copy taken before the edit. Verified twice:
  - `cmp` with the copy: identical;
  - `git diff --quiet` on the adapter: no difference from `4ebb12341`.
- Then `OK (9 tests, 62 assertions)`.

## C. C2 — corrections to evidence 18
1. **F41-2.** Evidence 18 §G said "all 14 PostgreSQL tests passed through it" (the real-C-1 confirmation).
   - **Correct: 12 of 14** tests seed through `seedAttestation` and so through `confirmThroughC1`.
   - The two that seed nothing: `test_the_port_is_bound_to_the_governance_adapter` and `test_c1_a_malformed_citation_is_refused_by_governance_and_propagates`.
2. **F41-3.** Plan §G ("PostgreSQL, adapter", test 10) lists the ordinal-range ends. They are tested **in unit tests only**: ordinals 0 and 3 652 058 convert, and −1 and 3 652 059 raise `GovernanceDays`'s own refusal.
   - **The Principal accepted this as an explicit deviation (D-474)**, for two reasons:
     - the conversion is pure arithmetic through `GovernanceDays`;
     - the fixture's organ is established at day 10, so ordinal 0 cannot be seeded.
   - **PostgreSQL range-end verification is not claimed.** The four dates of test 10 are round-tripped on PostgreSQL.
   - Evidence 18 §C stated "Not exercised on PostgreSQL" but did not call it a deviation.
3. **F41-4.** Two PostgreSQL techniques sit **beside** the G6 helper and are not confirmed through C-1:
   - **`damagedCopyOf`:** a raw INSERT of a copy of a stored resolution with `snapshotFingerprint` removed. It reaches `basis-not-established` for C-1 and GB-4.
   - **`whileTheBoundaryIsBusy`:** a second connection locks `gov_decision_log_heads`. It reaches `boundary-not-closed`.
   - Both are Governance's own test techniques (`PostgresPackageAttestationsTest`) and stay in `tests/`. D-474 accepts them as test-only.
   - **"Every seed is confirmed through C-1" holds for `seedAttestation` only.**
4. **Planted-fault restoration (evidence 18 §D).** Evidence 18 said each fault was "restored from a byte copy; restoration checked with `cmp`". **Correct:**
   - F1–F5 restored the adapter by copying; F6 restored `published-language.json` by copying;
   - **`cmp` was run once**, on the adapter after F7;
   - no separate `cmp` ran after F1–F6.
   - What indirectly supports their restoration: each next fault's diff was taken against the same original copy and showed only that fault's lines, and the GREEN regression of evidence 18 §E ran after F7.
   - **Restoration of F1–F6 was therefore not individually verified with `cmp`.** The committed adapter is the one reviewed independently (review §3).

## D. F41-5 and F41-6 — architecture tests (the two names parent §10 lists)
- **F41-5:** `git mv tests/Architecture/OrganisationImportAttestationReadsBoundaryTest.php tests/Architecture/OrganisationImportBoundaryTest.php`.
  - The class is renamed and its five checks are unchanged.
  - The docblock now also states the blind spots the review found (group `use`, raw SQL on Governance tables; review O1).
  - Result: `OK (5 tests, 12 assertions)`.
  - A search finds no other reference to the old name except evidence 18 (historical, not rewritten).
- **F41-6:** `tests/Architecture/OrganisationImportCallerTest.php`. No file in `app/`, `routes/` or `config/` outside `app/Contexts/Organisation` names a type in Organisation's `Domain\Import`, `Application\Import` or `Infrastructure\Import` namespaces.
  - It covers fully qualified names, `use`, and both forms of group `use`; comments are stripped.
  - **It is narrow on purpose:** it does not police callers inside Organisation, and it adds no rule for other contexts.
  - It has a pattern self-test of 12 samples: 7 flagged, 5 not, including `Application\Published`, `Application\People`, `Membership\…\Import` and `Importer`.
  - **GREEN at once on the real tree** (no such caller exists today): `OK (13 tests, 13 assertions)`.
  - **Planted fault K:** a temporary file `app/Http/Controllers/PlantedS5CallerFault.php` with `use App\Contexts\Organisation\{Application\Import\SubmitRegisterPackageHandler};` gave `Failures: 1`, naming that file. The file was removed (checked), and the test was GREEN again.
- **No other unapproved file remains.** The S-5 test files in `tests/Architecture` are now exactly `OrganisationImportBoundaryTest.php` and `OrganisationImportCallerTest.php`, both in parent §10. No production file was added.

## E. C3 — records (main tree)
- **Story** `PBDIGIT-433`: the status line no longer says "Step 4 not yet authorised". It now states:
  - plan Rev 2.3 approved (D-473);
  - slice 4.1 implemented, reviewed, accepted with conditions (D-474), corrections evidenced;
  - closure awaits the Principal;
  - slice 4.2 NOT authorised.

  Its checklist gains the Step 4 lines.
- **DEVELOPMENT-STATUS:** the S-5 row, the Phase 2 Step 4 line and the remaining-slices S-5 row are updated.
  - The S-5 row in the remaining-slices table still said "Step 3.3 in progress", which was stale since D-464.
  - **Only these three edits are committed.** The uncommitted §0 block in the same file is hook-generated, not part of this work, and stays uncommitted.
- **Roadmap** FWJ-S5 row: Step 4 approval and the slice 4.1 state; next is the closure of 4.1, with 4.2 only on separate authorisation.
- **TODO view:** regenerated by `.claude/scripts/publicdigit-todo-sync.php`; only the PBDIGIT-433 row changed.
- **Plan:**
  - a dated "Clarifications after approval" section (D-474: port representation, range ends, G6 techniques, the two architecture test names, records per slice);
  - Progress lines.
  - The Rev 2.3 text and its approval history are unchanged.
- **Deferred to 4.5:** nothing beyond the plan's own consolidation at the close-out.

## F. Verification (worktree with the corrections, on `4ebb12341`)
| Run | Command | Result |
|---|---|---|
| New unit files | `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation/Import/{AttestedPartTest,AttestationReadsAnswersTest,GovernanceAttestationReadsMappingTest}.php` | `OK (2 tests, 5 assertions)`, `OK (4 tests, 13 assertions)`, `OK (9 tests, 62 assertions)`: **PASSED** |
| Organisation unit | `… tests/Unit/Contexts/Organisation` | `OK (440 tests, 929 assertions)` (439 + 1): **PASSED** |
| Ratchet | `php vendor/bin/phpunit tests/Architecture/ArchitectureRatchetTest.php` | `OK (20 tests, 1370 assertions)`; ceilings 219/286 unchanged: **PASSED** |
| Boundary / caller / guards | `php vendor/bin/phpunit tests/Architecture/<file>` for `OrganisationImportBoundaryTest`, `OrganisationImportCallerTest`, `GovernanceDayConversionGuardTest`, `OrganisationCalendarConversionGuardTest`, `OrganisationPersonRecordCallerTest` | `OK (5, 12)`, `OK (13, 13)`, `OK (10, 36)`, `OK (17, 17)`, `OK (1, 1)`: **PASSED** |
| Architecture suite | `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | `Tests: 487, Assertions: 2895, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`. **0 failures.** **72 of 72 error blocks carry SQLSTATE[08006]**: database-backed tests that **could not execute** outside the harness (not passed). 474 + 13 new |
| PostgreSQL adapter | harness (`postgres:15@sha256:7da5d534…a822`, server 15.19) `tests/Feature/Contexts/Organisation/Import/GovernanceAttestationReadsPostgresTest.php` | exit 0, `Tests: 14, Assertions: 76, Deprecations: 1`: **PASSED** (code unchanged since `4ebb12341`) |
| Organisation PostgreSQL | harness `tests/Feature/Contexts/Organisation` | exit 0, `OK, but there were issues! Tests: 158, Assertions: 559, Deprecations: 1`: **PASSED** (0 failures, 0 errors, 0 skips; unchanged from evidence 18, as no production or PostgreSQL test changed) |
| Full default suite | — | **NOT RUN** (planned at the Step 4 close-out, 4.5; the default suite excludes the Organisation directory) |

The deprecation in the harness runs is the pre-existing environmental `config/database.php:66` (`PDO::MYSQL_ATTR_SSL_CA`, PHP 8.5; evidence 18 §E).

## G. Remaining limitations
- C1–C3 are evidenced by the implementation author, **not independently re-verified**. Formal closure of slice 4.1 is the Principal's (D-474).
- Review observations O1–O6 remain observations:
  - O1 is now disclosed in the boundary test's docblock; the caller test covers group `use`.
  - The ratchet's own group-`use` blind spot is unchanged.
- The two default arms and the Found-without-field guard stay untested by construction.
- The full default suite has not run since evidence 16.
- **Slice 4.2 has not started.**
