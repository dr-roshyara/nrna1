# 22: Step 4, slice 4.3 — the run's inputs (`RunInputs`, migration 500500)

## Scope and authority
- **D-479** (the Principal, 2026-12-02): slice 4.3 **only**, test-first, under **D-478's controls F1–F3** (record `377cd0e13`, main tree). Readiness review: READY WITH CONDITIONS (D-478).
- **Built:**
  - migration `2026_12_02_500500_add_run_inputs_to_organisation_import_runs`;
  - `RunInputs` with `isRunInputValue`;
  - `ImportRunStore::open` / `ImportRunLifecycle::open` taking `RunInputs` (the listed production edits);
  - the S5S3F-6 one-argument fix;
  - the permitted Step 3 test edits;
  - guide 09's `open()` example (F8);
  - guide 11's slice 4.3 section.
- **Not built (not authorised):** the command, handler and `PreCheckResult` (4.4), 4.5, Step 5. No merge, no push, no production migration.
- **Harness:** `scripts/testing/membership-pg.sh`, image `postgres:15@sha256:7da5d534…a822`, server 15.19. Synthetic data only.
- **EKS:** no EKS input was received.

## A. Files
| File | Kind | sha256 prefix |
|---|---|---|
| `app/Contexts/Organisation/Application/Import/Ports/RunInputs.php` | new (G7 list) | `abcb05f7a878172e` |
| `app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/2026_12_02_500500_add_run_inputs_to_organisation_import_runs.php` | new (G7 list) | `4894439e5c3bbf87` |
| `app/Contexts/Organisation/Application/Import/Ports/ImportRunStore.php` | edited, `open` (G2b) | `1cec00649f10fdad` |
| `app/Contexts/Organisation/Application/Import/ImportRunLifecycle.php` | edited, `open` and its inner call (G2b) | `53f04f3e3b7829b2` |
| `app/Contexts/Organisation/Infrastructure/Import/RoutedImportRunStore.php` | edited, `open` signature and delegation (G2b) | `5b5bfe55be75feb4` |
| `app/Contexts/Organisation/Infrastructure/Import/PostgresImportRunStore.php` | edited, `open`: three columns and `useReadPdo: false` (G2b, S5S3F-6) | `08a58d19736729ce` |
| `tests/Unit/Contexts/Organisation/Import/RunInputsTest.php` | new test (53) | — |
| `tests/Feature/Contexts/Organisation/Import/PostgresImportRunInputsTest.php` | new test (24) | — |
| `tests/Feature/Contexts/Organisation/Import/PostgresImportRunLockTest.php` | **permitted Step 3 edits** | — |
| `tests/Unit/Contexts/Organisation/Import/ImportRunLifecycleTest.php` | **permitted Step 3 edits** | — |
| `developer_guide/organisation/09_…md`, `11_…md` | guides | — |

- **Not changed:** `protect`, `underLock`, `end`, `interruptStale`, the lock class, `ImportRunRecord` / `runs()` (S4R-12 limitation stands), migration 500400. No other production file.
- **Step 3 test edits, exactly as plan §G "Step 3 regression":**
  - the 21 `open(…)` call sites gain `self::inputs()`: 17 in `PostgresImportRunLockTest`, 4 in `ImportRunLifecycleTest`, counted before and after;
  - the raw `$insert` gains `importer, resolution_ref, part_ref`, and its five parameter lists gain three valid values;
  - `FakeImportRunStore::open` adopts `RunInputs`.
  - **Disclosed beyond the bare call sites:** each file gains a private `inputs()` helper and two `use` lines. No assertion changed.

## B. Design as built (plan §C, §D; readiness F4, F5, F9)
- **`RunInputs`:**
  - `final readonly`; constructor `(ActorId $importer, string $resolutionRef, string $partRef)`;
  - validates all three with `isRunInputValue`, refusing with **`\InvalidArgumentException`** (F4);
  - the rule is `preg_match('/[^ \t\n\x0B\f\r]/u', $v) === 1 && !str_contains($v, "\0")`, single-quoted (F7).
- **Migration 500500:**
  - one `ADD COLUMN` per column (F5), plus `ADD CONSTRAINT org_import_runs_inputs CHECK (…)`, the predicate verbatim from plan §D;
  - a standard string in a nowdoc; **no E-string literal anywhere** (checked: the only `E'` match is the end of `'UPDATE'`);
  - `CREATE OR REPLACE FUNCTION org_import_run_rules()`:
    - INSERT: state first, then `importer/resolution_ref/part_ref IS NULL` → P0001 "a new run names its importer and cited part";
    - UPDATE: the identity rule gains `(NEW.x IS NULL) <> (OLD.x IS NULL) OR NEW.x <> OLD.x` for the three columns, parenthesised (F9);
    - every other line is identical to 500400.
  - Forward-only, `down()` refuses. The migration guard (`OrganisationMigrationSetTest`): `OK (4 tests, 29 assertions)`.
- **F4, which layer refuses each importer value:** the importer is an `ActorId` first.

  | Value | Refused by |
  |---|---|
  | `''`, `' '`, `"\t"`, `"\n"`, `"\x0B"`, `"\r"`, mixed whitespace, `"\0"` | `ActorId` (`\DomainException`) |
  | `"\f"`, `"\xFF"`, `"a\0b"` | `RunInputs` (`\InvalidArgumentException`) |
  | `'v'`, U+0085, `'importer-1'` | accepted |

  This is pinned by `RunInputsTest::test_each_importer_value_is_refused_by_its_layer`.

## C. RED (before any production code)
| Run | Result |
|---|---|
| `RunInputsTest` (unit) | `Tests: 53, Assertions: 14, Errors: 45`: `Class "…\Ports\RunInputs" not found`. The 8 that passed are importer values `ActorId` refuses before `RunInputs` is reached |
| `ImportRunLifecycleTest` (unit) | PHP fatal: `FakeImportRunStore::open(…, RunInputs $inputs)` is not compatible with the port's `open(…)` |
| `PostgresImportRunInputsTest` (harness) | `Tests: 24, Assertions: 12, Errors: 12, Failures: 12`: `SQLSTATE[42703] Undefined column` (11 errors; expected 23514 or P0001, got 42703) and `RunInputs not found` (1) |
| `PostgresImportRunLockTest` (harness) | `Tests: 29, Assertions: 57, Errors: 10, Failures: 1`: `RunInputs not found` (10); the raw INSERT expected P0001 and got 42703 (1) |

## D. GREEN — real PostgreSQL proof (G2a)
| Run | Result |
|---|---|
| `RunInputsTest` | `OK (53 tests, 81 assertions)` |
| `ImportRunLifecycleTest` | `OK (9 tests, 22 assertions)` |
| `PostgresImportRunInputsTest` (harness) | exit 0, `Tests: 24, Assertions: 90, Deprecations: 1` |
| `PostgresImportRunLockTest` (harness) | exit 0, `Tests: 29, Assertions: 108, Deprecations: 1`: **the readiness baseline (29/108) after the permitted edits; every Step 3 SQLSTATE and message unchanged** |

**What real PostgreSQL now proves:**
1. **The trigger fires before the constraints** (plan §H stop condition: not contradicted). Every partial-NULL INSERT on the normal path got **P0001** "names its importer and cited part", **not** 23514 from the CHECK. In the Step 3 test, lines 642–646 keep P0001, 23503, 23505 and 23514 with inputs supplied.
2. **The ARE escape reading** (stop condition: not contradicted). In the standard-string class, the vertical tab is refused (23514) and the letter `v` accepted. All six whitespace characters, `''` and mixed whitespace are refused; `v t n f r`, `' a b '`, U+2003 and U+0085 are accepted and stored byte for byte.
3. **The never-NULL CHECK:** all six partial-NULL combinations, `(NULL, '', v)` and `(NULL, NULL, '')` are refused with **23514 `org_import_runs_inputs`**; all-NULL and all-valid are accepted.
4. **INSERT order:** `completed` without inputs → P0001 "opens only as running or refused" (state first).
5. **UPDATE identity (F1):** on a run with inputs, value → NULL and value → another value, for each column, each paired with running → interrupted, are refused with P0001 "identity never changes"; value → the same value with the transition is accepted. On a legacy NULL run, NULL → `''`, NULL → `' '`, NULL → a value and **NULL → three valid values** (which the CHECK alone would accept) are refused; NULL → NULL with the transition is accepted.
6. **Legacy recovery:** a `running` row with NULL inputs, created by `tamper()` (the legacy shape asserted), is `interruptStale`d through `underLock` (`interrupted` = 1) and keeps NULL inputs.
7. **The store:** a `refused` and a `running` run opened through the lifecycle carry the three inputs.

**F2 discipline (as built):** `belowTheTrigger()` runs `beginTransaction()`, then `SET LOCAL session_replication_role = replica`, then the case closure (one bound INSERT; an accepted case reads back before the rollback; a refused case runs nothing after the INSERT), with `rollBack()` in `finally`. No `transaction(closure)`. Every value is a bound parameter.

**S5S3F-6:** declared GREEN at once and verified by the diff (`useReadPdo: false` on `open`'s `selectOne`). `open` runs only inside `protect`, where Laravel already used the write PDO (readiness §4, `Connection.php:1278–1282`).

## E. Planted faults (F10: the 4.3 set; hash before each fault, verified after)
**Reference hashes (taken before any fault):** `RunInputs.php` `abcb05f7…`; migration 500500 `4894439e…`. After every restoration `sha256sum -c` gave `OK` for the touched file, and at the end for both.

| # | Fault | Caught by | Result |
|---|---|---|---|
| P1 | PHP rule replaced by `trim($v) !== ''` (PHP and SQL diverge) | "form feed" and "invalid UTF-8" in all three `RunInputsTest` providers | `Failures: 6` |
| P2 | PCRE `\v` instead of `\x0B` (single-quoted, F7) | U+0085 and U+2028 now refused | `Errors: 2, Failures: 3` |
| P3 | `/u` omitted | "invalid UTF-8" accepted | `Failures: 3` |
| M1 | the trigger's INSERT input rule omitted | `test_trigger_refuses_a_new_run_without_its_inputs_before_any_constraint` | harness exit 1, `Failures: 1` |
| M2 | input columns left out of the UPDATE identity rule | both UPDATE identity tests (with F1, the paired transition is then **accepted**) | `Failures: 2` |
| M3 | the Rev 2 predicate (no `IS NOT NULL` guard: partial NULL is NULL, so accepted) | `test_check_refuses_every_partial_null_combination…` | `Failures: 1` |
| M4 | `coalesce(NEW.importer, '') <> coalesce(OLD.importer, '')` | the legacy UPDATE test: NULL → `''` slips past the trigger and is refused only by the CHECK (got 23514, expected P0001) | `Failures: 1` |
| M5 | CHECK regex as E-strings (`\v` → the letter v) | the matrix: letter `v` refused and the vertical tab accepted | `Errors: 1, Failures: 1` |

- **M2 and M4 show why the controls matter.** M2 is caught only because F1 pairs a valid transition. M4 is caught only because the trigger-path tests pin SQLSTATE P0001 (R21-2).
- **Faults for slice 4.4** (F10), not planted here: the command validated after the lock; the package-id check skipped; a refused run without inputs.

## F. Regression (D-478 F3)
| Run | Command | Result |
|---|---|---|
| Organisation unit | `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation` | `OK (531 tests, 1083 assertions)` (478 + 53): **passed** |
| Ratchet, boundary, caller, migration guard | `php vendor/bin/phpunit tests/Architecture/<file>` | `OK (20, 1370)`, `OK (5, 12)`, `OK (13, 13)`, `OK (4, 29)`: **passed** |
| Architecture suite | `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | `Tests: 487, Assertions: 2896, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`; **0 failures**; **72 of 72 error blocks carry SQLSTATE[08006]: could not execute** |
| Organisation PostgreSQL | harness `tests/Feature/Contexts/Organisation` | exit 0, `Tests: 182, Assertions: 649, Deprecations: 1` (158 + 24): **passed**, 0 skipped |
| **F3** `OrganisationMigrationsTest` | harness `tests/Feature/Contexts/Platform/OrganisationMigrationsTest.php` | exit 0, `Tests: 6, Assertions: 63, Deprecations: 1`: **passed**, 0 skipped |
| **F3** `MigrationApprovalPostgresTest` | harness `tests/Feature/Contexts/Platform/MigrationApprovalPostgresTest.php` | exit 0, `Tests: 17, Assertions: 117, Deprecations: 1`: **passed**, 0 skipped |
| **F3** Governance organisational | harness `tests/Feature/Contexts/Governance/Organisational` | exit 0, `Tests: 105, Assertions: 462, Deprecations: 1`: **passed**, 0 skipped |
| Full default suite | — | **not run**: planned at the Step 4 close-out (4.5). The default suite skips every PostgreSQL test anyway (readiness F3) |

The harness deprecation is the pre-existing `config/database.php:66` (`PDO::MYSQL_ATTR_SSL_CA`, PHP 8.5).

## G. Observations
- **F11:** run inputs have no length limit. Recorded only (D-478); nothing was introduced.
- **The migration's approval path:** `ApprovedMigrator` enforces approval only for protected targets. 500500 follows 500100–500400, and `MigrationApprovalPostgresTest` passes (above).
- Observations carried unchanged: S5S3-13, S5S3-11, S5S3F-4, S5S4-3 … 5, PBDIGIT-439, the assertion-count variance, the repeated id pattern, OBS-S41-IDX, O-1, O-2, R42-5 (a 4.4 test invariant).

**Slice 4.4 has not started. Stopped after 4.3 for independent review (D-479).**
