# 24: Step 4, slice 4.4 — the command and handler (`ExecuteAttestedImport`, its handler, `PreCheckResult`)

## Scope and authority
- **D-482** (the Principal, 2026-12-02): slice 4.4 **only**, test-first under plan Rev 2.3 and D-478's controls (record `c400c472c`, main tree).
  - **R42-5 is a mandatory test invariant for BOTH hand-offs:** the GB-4 check and the date check receive the exact part the C-1 read returned.
  - **Built:** `ExecuteAttestedImport`, `ExecuteAttestedImportHandler`, `PreCheckResult`, `RegisterPackage::isPackageId`, tests.
  - **Not built (not authorised):** slice 4.5, Step 5 (execution, intents, mapping tables). No merge, no push, no production use.
- **Baseline:** worktree `organisation/s5-thin-import-coordinator` at `14d905870` (slice 4.3 closed, D-481); clean; index empty.
- **Harness:** `scripts/testing/membership-pg.sh`, image `postgres:15@sha256:7da5d534…a822`, server 15.19 (Debian 15.19-1.pgdg13+2). Synthetic data only.
- **EKS:** no EKS input was received.

## A. Files
| File | Kind | sha256 prefix |
|---|---|---|
| `app/Contexts/Organisation/Application/Import/ExecuteAttestedImport.php` | new (named in parent §10) | `f2bdfa9f8fbb47a0` |
| `app/Contexts/Organisation/Application/Import/ExecuteAttestedImportHandler.php` | new (named in parent §10) | `f534dfdebfdc2dd4` |
| `app/Contexts/Organisation/Application/Import/PreCheckResult.php` | new (G7 list) | `dcce37abdf008982` |
| `app/Contexts/Organisation/Domain/Import/RegisterPackage.php` | edited: + `isPackageId` (10 lines, same constant; `submit` unchanged) | `fb4488e9a6e24c47` |
| `tests/Unit/Contexts/Organisation/Import/ExecuteAttestedImportTest.php` | new (18 tests) | — |
| `tests/Unit/Contexts/Organisation/Import/ExecuteAttestedImportHandlerTest.php` | new (19 tests, own fakes `Step4*`) | — |
| `tests/Feature/Contexts/Organisation/Import/ExecuteAttestedImportPostgresTest.php` | new (10 tests, G6 fixture) | — |
| `developer_guide/organisation/11_…md` | the slice 4.4 section and status | — |

- **No other production file.** No provider change: the handler and `OrganisationCalendarQuery` are autowired.
- **No migration, no published-language change, no Governance/Membership/Identity file.**
- **Not changed:** the slices 4.1–4.3 classes, the lock, the lifecycle and the run store.

## B. Design as built (plan §C, §E, §F)
- **The command validates itself** (S4P-8, S4R-6), so a malformed command never exists and never reaches the lock.
  - The package id goes through `RegisterPackage::isPackageId`; otherwise `\InvalidArgumentException`.
  - The citation and importer value go through `RunInputs`, built in the constructor; the command carries it as `inputs`.
  - A well-formed, never-submitted id is a valid command (G5).
- **The handler, inside `underLock`.** No lock → `run-in-progress`, nothing read or recorded; stale `running` runs are marked first.
  1. `find`: null → `package-unknown`, nothing recorded. An `ImportStoreIntegrityFailure` from `find` **only** → refused `package-integrity`, recorded.
  2. `IsoDate::parse` of the stored reference date: null → refused `package-integrity`, recorded, before any Governance read.
  3. C-1 → `citedPart`.
  4. GB-4 → `packageAttestations($list, $cited)`.
  5. `today` read once → `dates($today, $referenceDate, $cited)`.
  6. A refusal → `ImportRunLifecycle::open($lease, Refused, $reason->value, $command->inputs)`, inside `protect`.
  7. A pass → `PreCheckResult::passed($cited, today)`; no run is opened (G3).
- **R42-5:** `$cited = $answer->part` straight after a passing C-1 stage. The same variable goes to stages 2 and 3 and into the passed result.
  - The `?? throw AttestationAnswerUnexpected` on it is unreachable (stage 1 passes only on a found part) and is not claimed tested.
- **`PreCheckResult`:**
  - holds `outcome`, `refusal`, `run`, `attested`, `today` and `interrupted`;
  - `retryable()` is derived: `run-in-progress` → true; `refused` → `PreCheckRefusal::retryable()`; otherwise false;
  - an interim, non-published result. Step 5 is to continue inside the same lock body (plan §C "Handover").
- **No automatic retry. Lock ordering, transactions and release are unchanged.**

## C. RED (before any production code)
| Run | Result |
|---|---|
| `ExecuteAttestedImportTest` (unit) | `Tests: 18, Assertions: 8, Errors: 10, Failures: 8`. **Errors:** `Call to undefined method RegisterPackage::isPackageId()` (8) and `Class "…\ExecuteAttestedImport" not found` (2). **Failures:** 8 `expectException`/`fail` assertions that did not hold. |
| `ExecuteAttestedImportHandlerTest` (unit) | `Tests: 19, Assertions: 2, Errors: 17, Failures: 2`. **Errors:** `Class "…\ExecuteAttestedImportHandler" not found` (17). **Failures:** 2 tests whose assertions ran first. |
| `ExecuteAttestedImportPostgresTest` (harness) | exit 2, `Tests: 10, Assertions: 30, Errors: 10`. Every error is `BindingResolutionException: Target class […\ExecuteAttestedImportHandler] does not exist`. The 30 assertions that passed are the G6 fixture's real-C-1 seed confirmations. |

## D. GREEN
| Run | Result |
|---|---|
| `ExecuteAttestedImportTest` | `OK (18 tests, 36 assertions)` |
| `ExecuteAttestedImportHandlerTest` | `OK (19 tests, 103 assertions)` |
| `ExecuteAttestedImportPostgresTest` (harness) | exit 0, `Tests: 10, Assertions: 66, Deprecations: 1` |

**What the unit tests pin (plan §G handler list):**
- the malformed command never reaches the lock (`acquire` count 0, nothing written);
- `run-in-progress` (nothing read or written; retryable);
- `package-unknown` (after the lock; unrecorded);
- `package-integrity` from `find` and from an unparseable reference date (recorded; C-1 never read);
- the early stop after C-1 and after GB-4 (later inputs never read);
- the order across stages:
  - integrity before C-1 unknown;
  - C-1 before GB-4;
  - calendar before failing dates;
- the date refusals, and no time zone → `no-organisation-today`;
- **`today` read exactly once**, on a pass and on a date refusal;
- every propagating exception, each with no run and the lock released: store unavailable; `NotTheRoutedOrganisation` from C-1, GB-4 and today; Governance's own `\InvalidArgumentException`; `AttestationAnswerUnexpected`; an out-of-range day;
- a rejected refused-run write (`ImportStoreUnavailable` and `ImportStoreIntegrityFailure`) propagates **unchanged** (test 7);
- a lock lost before the refused-run write → `ImportLockLost`, nothing recorded;
- reads outside `protect`, with only `interrupt` and `open` protected;
- the stale count reported.

**R42-5, two dedicated tests**, each a scenario where a substitute part changes the outcome:
- **The GB-4 hand-off:** GB-4 lists a part with the **same citation** but another snapshot fingerprint. Given the C-1 part it must refuse (`conflicting-attestations`); a handler using the listed part would pass.
- **The date hand-off:** GB-4 lists a part with the same citation and six fields but an effective day in 2099. Given the C-1 part the dates pass; a substitute would refuse. The passed result carries **the very instance** C-1 returned (`assertSame`).

**PostgreSQL end to end** (production wiring; G6 fixture, each seed confirmed through the real C-1; the calendar on the database clock):
- a pass with **no run row** and the six attested fields equal to the stored package's own;
- a recorded `attestation-mismatch` (another snapshot), with the row's `state`, `reason`, `importer`, `resolution_ref`, `part_ref` and `ended_at` checked;
- a recorded `attestation-mismatch` for a citation that does not exist;
- a recorded `conflicting-attestations` (a second attestation with another fingerprint);
- a recorded, retryable `attestation-not-yet-in-effect` (effective 2099-01-01);
- `no-organisation-today` (no time zone);
- a tampered stored fingerprint → recorded `package-integrity`;
- a well-formed unknown package → `package-unknown`, no row;
- a concurrent attempt (the same package already locked by `underLock` on the same session) → `run-in-progress`, no row;
- a stale `running` row → `interrupted` = 1, and the pass still opens no run.

**Test refinement made during GREEN, before the faults.** The fake run store's rejection was made one-shot. With a repeating rejection, a handler that wrongly caught a run-store integrity failure and wrote again as `package-integrity` would rethrow the same object, so the test could not see the difference. Fault K7 below depends on this. The production code was not changed for it.

## E. Planted faults (hash before every fault; reverted by an edit; checked with `sha256sum -c`)
**Reference hashes:** `ExecuteAttestedImport.php` `f2bdfa9f…`, `ExecuteAttestedImportHandler.php` `f534dfde…`. After K1, K2, K3–K4, K5, K6–K7 and K8–K10, `sha256sum -c` gave **OK** for both files.

| # | Fault | Caught by | Result |
|---|---|---|---|
| K1 | the package-id check skipped in the command | 7 malformed-id data sets, and `…_never_reaches_the_lock` | `Failures: 7` and `Failures: 1` |
| K2 | the package-id validation moved **after the lock** (into the handler) | `test_a_malformed_command_never_reaches_the_lock` (acquired 1) | `Failures: 1` |
| K3 | eager reads: GB-4 read before the C-1 decision | the C-1 early-stop, GB-4 early-stop, pass and outside-`protect` tests | `Failures: 4` |
| K4 | **R42-5 GB-4 hand-off:** the listed part passed instead of the C-1 part | `test_r42_5_gb4_is_given_the_c1_part…` | `Failures: 1` |
| K5 | **R42-5 date hand-off:** the listed part given to the date check | `test_r42_5_the_date_check_is_given_the_c1_part…` | `Failures: 1` |
| K6 | `today` read a second time (for the passed result) | `test_a_pass_reads_today_exactly_once…` | `Failures: 1` |
| K7 | the integrity catch widened: a run-store integrity failure turned into `package-integrity` | `test_a_rejected_refused_run_write_propagates_unchanged…` | `Failures: 1` |
| K8 | a pass opens a `running` run (G3) | `test_a_pass_reads_today_exactly_once_and_opens_no_run` | `Failures: 1` |
| K9 | `package-unknown` recorded as a refused run (G5) | `test_a_well_formed_package_never_submitted…` | `Failures: 1` |
| K10 | an unparseable stored reference date replaced by a default date | `test_an_unparseable_stored_reference_date…` | `Failures: 1` |

**Not planted, with the reason:**
- **"A Governance read inside `protect`":** the handler has no access to `protect` other than `ImportRunLifecycle::open`. The reads-outside-`protect` test pins it structurally.
- **"A refused run without inputs":** unrepresentable, because `open(…, RunInputs)` makes the inputs mandatory (slice 4.3). The PostgreSQL row checks pin the values.

## F. Regression
| Run | Command | Result |
|---|---|---|
| Unit: the two new files, `ImportPreChecksTest`, `RunInputsTest`, `ImportRunLifecycleTest` | `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation/Import/<file>` | `OK (18, 36)`, `OK (19, 103)`, `OK (35, 60)`, `OK (54, 84)`, `OK (9, 22)`: **passed** |
| Organisation unit | `… tests/Unit/Contexts/Organisation` | `OK (569 tests, 1225 assertions)` (532 + 37): **passed** |
| Architecture files | `php vendor/bin/phpunit tests/Architecture/<file>`: ratchet, `OrganisationImportBoundaryTest`, `OrganisationImportCallerTest`, `OrganisationMigrationSetTest`, `GovernanceDayConversionGuardTest`, `OrganisationCalendarConversionGuardTest` | `OK (20, 1370)`, `OK (5, 12)`, `OK (13, 13)`, `OK (4, 29)`, `OK (10, 36)`, `OK (17, 17)`: **passed** |
| Architecture suite | `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | exit 2: `Tests: 487, Assertions: 2896, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`. **0 failures. All 72 errors carry SQLSTATE[08006]: could not execute** (not passed) |
| Organisation PostgreSQL | harness `tests/Feature/Contexts/Organisation` | exit 0, `Tests: 195, Assertions: 733, Deprecations: 1` (185 + 10): **passed**, 0 skipped, 0 failure blocks |
| F3 suites (`OrganisationMigrationsTest`, `MigrationApprovalPostgresTest`, Governance organisational) | — | **not run**: slice 4.4 adds no migration and changes no Governance code. Last run (evidence 23): all passed |
| Full default suite | — | **not run**: a slice 4.5 requirement (O-6) |

- **The deprecation in each harness run** is the pre-existing `config/database.php:66` (evidence 18; attribution recorded, not re-observed).
- **The caller test** (`OrganisationImportCallerTest`) passes: the handler sits inside Organisation, and nothing outside names it (D-455: no production caller).

## G. Observations and limitations
- **`isPackageId` and `submit` share the constant, but `submit` still calls `preg_match(self::ID, …)` directly.** This is unchanged by design ("no change to `RegisterPackage`'s behaviour"). The agreement test pins that both refuse the same malformed ids.
- **The unparseable-reference-date test builds an impossible `RegisterPackage`** through reflection (`newInstanceWithoutConstructor`, initialised inside the class scope), because `submit` refuses such dates. It exercises a fail-closed branch that is unreachable through the real store.
- **The PostgreSQL date outcomes depend on the database clock.** The passing case needs today ≥ 2026-11-21, which holds for the current date. The not-yet-in-effect case uses 2099.
- **The concurrent case** uses same-session re-acquisition, which Step 3.3 refuses, rather than a second process. Cross-process exclusion is proven in `PostgresImportRunLockTest`.
- Observations carried unchanged: S5S3-13, S5S3-11, S5S3F-4, S5S4-3 … 5, PBDIGIT-439, the assertion-count variance, the repeated id pattern, OBS-S41-IDX, O-1, O-2 (slice 4.1), F11 (no input-length limit), OBS-2 (constraint name matched as a substring).

**Slice 4.5 has not started. Stopped after 4.4 for an independent review (D-482).**
