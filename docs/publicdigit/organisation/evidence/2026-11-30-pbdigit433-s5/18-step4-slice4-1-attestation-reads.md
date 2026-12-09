# 18: Step 4, slice 4.1 — attestation reads (C-1, GB-4) behind Organisation's own port

## Scope and authority
- **D-473** (the Principal, 2026-12-02): plan `docs/plans/20261202-0011-s5-step4-attestation-reads-prechecks-plan.md` **Rev 2.3 approved**, gates G1–G7 decided, **slice 4.1 only** authorised (approval record committed in the main tree, `5e2a21d89`).
- **Slice 4.1 (plan §H):** G1 baseline (+7); `AttestedPart`; the `AttestationReads` port and its answers; `GovernanceAttestationReads` with the day conversion; the binding; tests and the G6 fixture helper.
- **Not done here (not authorised):** `PreCheckRefusal`, `ImportPreChecks` (incl. the `CalendarRefusal` `cases()` test, slice 4.2), migration 500500, `RunInputs`, the command and handler, Step 5. No merge, no push.
- **EKS:** no EKS input was received.
- **Runs:** on the working tree on top of `404eb2dcd`; PostgreSQL on the isolated harness only (`scripts/testing/membership-pg.sh`, image `postgres:15@sha256:7da5d534…a822`, server 15.19). Synthetic data only.

## A. Files
| File | Kind | Note |
|---|---|---|
| `app/Contexts/Organisation/Domain/Import/AttestedPart.php` | new (R2) | citation + six fields as plain strings, decision/effective as `CalendarDate`; carried byte for byte |
| `app/Contexts/Organisation/Application/Import/Ports/AttestationReads.php` | new (R2) | the port: `part(O, resolutionRef, partRef)`, `ofPackage(O, package)` |
| `…/Ports/CitedPartAnswer.php` | new (R2) | found / notFound / unknown(listed reason) |
| `…/Ports/PackageAttestationsList.php` | new (R2) | none / consistent(list) / conflicting(list) / unknown(listed reason) |
| `…/Ports/AttestationAnswerUnexpected.php` | new (R2) | fail-closed exception (`\RuntimeException`) |
| `app/Contexts/Organisation/Infrastructure/Import/GovernanceAttestationReads.php` | new (R1) | the adapter over C-1 and GB-4; `GovernanceDays::dateOf` only |
| `app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php` | edited (R1) | one binding + docblock line |
| `tests/Architecture/baselines/published-language.json` | edited (R2) | +7 entries (G1) |
| `tests/Unit/Contexts/Organisation/Import/{AttestedPartTest, AttestationReadsAnswersTest, GovernanceAttestationReadsMappingTest}.php` | new tests | 14 tests |
| `tests/Feature/Contexts/Organisation/Import/AttestationReadsPostgresTestCase.php` | new test base (G6) | the test-only fixture helper |
| `tests/Feature/Contexts/Organisation/Import/GovernanceAttestationReadsPostgresTest.php` | new tests | 14 tests |
| `tests/Architecture/OrganisationImportAttestationReadsBoundaryTest.php` | new tests | 5 tests |

Every new production type is one of G7's enumerated types for this slice (`AttestedPart`, `CitedPartAnswer`, `PackageAttestationsList`, `AttestationAnswerUnexpected`) or is named in parent §10 (`AttestationReads`, `GovernanceAttestationReads`). No other production file was added or changed.

**Production-file hashes (sha256, prefix):** `AttestedPart` `c7d5486dd2e99099…`; `AttestationReads` `61a48e1d5abc4136…`; `CitedPartAnswer` `950d34db42d338f3…`; `PackageAttestationsList` `26ec0be41f8310a8…`; `AttestationAnswerUnexpected` `4a0480445117d2c4…`; `GovernanceAttestationReads` `21ae2e776d8fb1dd…`; `OrganisationServiceProvider` `fddf31aa44aee11b…`; `published-language.json` `bb21aef88f3c83e8…`.

## B. RED (before any production code)
| Run | Command | Result |
|---|---|---|
| unit | `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation/Import/<file>` (each of the three) | `AttestedPartTest`: `Tests: 2, Errors: 2` (`Class "…\Domain\Import\AttestedPart" not found`); `AttestationReadsAnswersTest`: `Tests: 4, Errors: 3, Failures: 1` (`CitedPartAnswer` not found); `GovernanceAttestationReadsMappingTest`: `Tests: 8, Errors: 8` (`GovernanceAttestationReads` not found) |
| architecture | `php vendor/bin/phpunit tests/Architecture/OrganisationImportAttestationReadsBoundaryTest.php` | `Tests: 5, Failures: 2` (no adapter uses C-1/GB-4; no binding) |
| PostgreSQL | harness `tests/Feature/Contexts/Organisation/Import/GovernanceAttestationReadsPostgresTest.php` | `Tests: 14, Errors: 13, Failures: 1, Deprecations: 1`. Every error and the failure: `Target class […\Ports\AttestationReads] does not exist.` The set-up (organ through `EstablishOrganHandler`) and the G6 seeding with its real-C-1 confirmation raised nothing. |
| ratchet (after the adapter, before the baseline) | `php vendor/bin/phpunit tests/Architecture/ArchitectureRatchetTest.php` | `Tests: 20, Failures: 1`: **exactly seven** new A-3 lines, all in `GovernanceAttestationReads.php`: `PackageAttestation`, `PackageAttestationsAnswer`, `PackageAttestationsOutcome`, `RegisterAttestationAnswer`, `RegisterAttestationOutcome`, `RegisterAttestationLookup`, `RegisterPackageAttestations` |

## C. GREEN
| Run | Result |
|---|---|
| unit (the three files) | `OK (2 tests, 5 assertions)`, `OK (4 tests, 13 assertions)`, `OK (8 tests, 50 assertions)` |
| ratchet, after +7 entries (G1) | `OK (20 tests, 1370 assertions)`; **`BASELINE_CEILING = 219` and `OCCURRENCE_CEILING = 286` unchanged** (`ArchitectureRatchetTest.php:49, 59`); `architecture-ratchet.json` unchanged |
| boundary + day/conversion guards | `OrganisationImportAttestationReadsBoundaryTest`, `GovernanceDayConversionGuardTest`, `OrganisationCalendarConversionGuardTest`, `OrganisationCalendarAuthorityBindingTest`: `OK (38 tests, 81 assertions)` |
| PostgreSQL adapter | harness, same file: `OK, but there were issues! Tests: 14, Assertions: 76, Deprecations: 1` (0 failures, 0 errors, 0 skips) |

**What the 14 PostgreSQL tests prove (real Governance, routed organisation database):**
- the port resolves to `GovernanceAttestationReads` through the production binding;
- **C-1:** Found with the citation, the six fields (non-default snapshot, reference date and version) and both dates (a future-effective part, ordinals derived with `GovernanceDays::dayOf`); NotFound for an unknown part and an unknown resolution; Unknown `boundary-not-closed` (Governance's decision-log head held on a second connection); Unknown `basis-not-established` (a damaged stored row); a malformed citation → Governance's `\InvalidArgumentException` propagates;
- **GB-4:** None; Consistent (two attestations, Governance's order kept, a snapshot difference carried); Conflicting (two package fingerprints); Unknown `boundary-not-closed`; Unknown `basis-not-established`;
- **days round trip** through real Governance: 1969-12-31, 1970-01-01, 2000-02-29, 2026-11-30 (decision and the next day as effective);
- **routing:** B's own database never answers (NotFound / None); with A routed, a read for B raises `NotTheRoutedOrganisation` (C-1 and GB-4);
- **transactions:** inside an open transaction both reads raise Governance's `\LogicException`; the caller's transaction level is unchanged.

**Enum exhaustiveness (D-473 G4, M2), unit:** `RegisterAttestationOutcome::cases()` pinned at **3**, `PackageAttestationsOutcome::cases()` at **4**; every case is mapped and asserted, using Governance's own published factories (no double, no fabricated case). The `default` arms are **not claimed as tested** (unreachable by construction). The `CalendarRefusal` test (3) belongs to slice 4.2 and is **not done yet**; **G4's condition is therefore met for C-1 and GB-4 only.**

**Range ends (unit):** ordinals 0 (0001-01-01) and 3 652 058 (9999-12-31) convert; −1 and 3 652 059 raise `GovernanceDays`'s own `\InvalidArgumentException`, which propagates and is not wrapped. Not exercised on PostgreSQL.

## D. Planted faults (each applied by a deliberate edit, run, then restored from a byte copy; restoration checked with `cmp`)
| # | Fault | Caught by | Result |
|---|---|---|---|
| F1 | decision and effective day swapped in the C-1 mapping | `test_c1_found_carries_the_six_fields_and_the_citation_and_converts_both_days` | `Tests: 8, Failures: 1` |
| F2 | the reason check removed in the adapter | both "only the two listed reasons" tests | `Tests: 8, Errors: 2` — the port's own guard still refused (`\InvalidArgumentException`), but not as `AttestationAnswerUnexpected`; the tests pin the adapter's exception |
| F3 | GB-4 `Conflicting` carried as consistent | `test_every_gb4_outcome_case_is_mapped_and_the_case_count_is_pinned` | `Tests: 8, Failures: 1` |
| F4 | day conversion off by one | 4 tests (C-1 dates, GB-4 dates, range ends, out-of-range) | `Tests: 8, Failures: 4` |
| F5 | GB-4 order not kept (reversed) | `test_gb4_items_keep_their_order_fields_and_converted_days` | `Tests: 8, Failures: 1` |
| F6 | one approved entry removed from `published-language.json` | ratchet: `A-3|…GovernanceAttestationReads.php|…RegisterPackageAttestations` | `Tests: 20, Failures: 1` |
| F7 | (PostgreSQL) Governance's refusals swallowed: any exception → notFound / none | malformed citation; non-routed organisation; open transaction | harness exit 1: `Tests: 14, Failures: 3` |

## E. Regression
| Run | Command | Result |
|---|---|---|
| Organisation unit | `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation` | `OK (439 tests, 917 assertions)` (425 before + 14 new): 0 failures, 0 errors, 0 skips |
| Architecture | `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | `Tests: 474, Assertions: 2882, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`. **0 failures.** **72 of 72 error blocks carry SQLSTATE[08006]** (database-backed architecture tests that could not connect outside the harness): **they did not run**. 469 before + 5 new. |
| Organisation PostgreSQL | harness `tests/Feature/Contexts/Organisation --display-deprecations` | `OK, but there were issues! Tests: 158, Assertions: 559, Deprecations: 1` (144 before + 14 new): 0 failures, 0 errors, 0 skips. **The deprecation:** `config/database.php:66` "Constant PDO::MYSQL_ATTR_SSL_CA is deprecated since 8.5" — environmental, pre-existing, not S-5 |
| Full default suite | **not run in this slice** | the plan runs it at the Step 4 close-out (4.5); the default suite does not include the Organisation directory, which ran above |

## F. Boundary assessment
- **Domain:** `AttestedPart` depends only on Organisation's `CalendarDate`; no framework, no Governance.
- **Application (Ports):** Organisation language only; no Governance import (guarded by the new architecture test, D-376).
- **Infrastructure:** `GovernanceAttestationReads` is the **only** Organisation file using the C-1 / GB-4 types (guarded), and it uses Governance **published language only** (ratchet A-3, +7). No Organisation file imports a Governance Domain or Infrastructure type (guarded).
- **Transactions, routing and the lock are unchanged.** The reads add no transaction; Governance's own refusals propagate.
- **No production caller** (D-455). Binding development/test only (D-288).

## G. G6 fixture (test-only)
- `AttestationReadsPostgresTestCase` (extends `ImportPostgresTestCase`) seeds attestations exactly as `GovernancePostgresTestCase::seedAttestation` (Governance Domain `Resolution::record` + `PostgresGovernanceStore::commit`, worked-out evaluation) and establishes the organ through Governance's `EstablishOrganHandler`, with **only** `InMemoryUnitsAsAt` and `StubRecordingAuthority`.
- **Every seed is confirmed through the real published C-1** (`confirmThroughC1`: Found, six fields and both days equal) before the test continues; all 14 PostgreSQL tests passed through it.
- Confined to `tests/`; production code uses only the published reads. To be decided again at Step 5 (D-473 G6).

## H. Disclosures and observations
- **Port shape (representation only):** plan §C writes `PackageAttestationsList` as `read(outcome None|Consistent|Conflicting, list)`; it is implemented as `none()` / `consistent(list)` / `conflicting(list)` with predicates, so Organisation's port carries no Governance enum. Same outcomes, same semantics.
- **The adapter's two mapping methods are `public static`** so the `cases()` tests can build answers with Governance's own published factories (`final` Governance classes cannot be doubled).
- **Unreachable guards, not claimed tested:** the two `default` arms; the "Found without a field" guard (C-1's `found()` factory requires every field).
- **`history-not-kept`** (a Governance `KnowledgeState` value) is not a listed reason; if C-1 ever returned it, the adapter fails closed (`AttestationAnswerUnexpected`, unit-tested). Not reached on PostgreSQL.
- **GB-4's own package-id rule** is printable ASCII 1–128 (D-401); Organisation's `^[A-Za-z0-9._-]{1,64}$` is a subset, so every Organisation package id is acceptable to GB-4.
- **`bootstrap/cache/services.php`** is rewritten by test runs; restored with `git checkout` and not committed.
- Observations carried unchanged (plan §J): S5S3-13, S5S3-11, S5S3F-4, S5S4-3 … 5, PBDIGIT-439, the assertion-count variance, the repeated id pattern.

**Slice 4.2 has not started.** Completion of 4.1 does not authorise 4.2 (D-473).
