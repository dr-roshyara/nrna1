# 40: Step 6, slice 6.1 — the guards (D-514)

## Scope and authority
- **D-514** (the Principal, 2026-12-08): GO for slice 6.1 only, test-only, under the approved plan `docs/plans/20261208-0707-s5-steps6-8-guards-recovery-faults-plan.md` Rev 2.1 (D-513), §C.1 items 1–4 and §D 6.1.
- **Baseline:** worktree `b9fe033bf` (Step 5 closed, D-511).
- **No production file changed.**
- **Engineering briefing:** the plan's briefing `ff4529f06f4544918696dab4e96e3b6b` (no new EKS input; test-only slice).
- **Risk tier:** the two edited files are R2 (`tests/Architecture/**`, plan §E).

## A. Files (full SHA-256)
| File | Change | sha256 |
|---|---|---|
| `tests/Architecture/OrganisationImportCallerTest.php` | + G-INT and its pattern self-test (8 samples) | `3231d3f6cf0407c13a00cae3a99680c689a73336036d9b1a6492e381156e2e11` |
| `tests/Architecture/OrganisationImportBoundaryTest.php` | + G-CTX and its scanner self-test (9 samples); + G-PR; + G-SQL, its scanner self-test (10 samples) and a non-vacuity test | `005e362d96bf9b8ab90effddb89740423af78f4e2cdbfabb782f7f2b5857bfec` |
| `developer_guide/organisation/13_s5_steps6_8_guards_recovery_faults.md` (new), `00_index.md` | guide 13 part 1 | — |

The existing tests in both files are unchanged.

## B. The guards (plan §C.1)
- **G-INT** (`test_no_organisation_file_outside_the_import_application_names_an_import_entry`):
  - **Scope:** no file in `app/Contexts/Organisation/**` outside `Application/Import/` names any of these, with comments stripped:
    - `SubmitRegisterPackage`, `SubmitRegisterPackageHandler`;
    - `ExecuteAttestedImport`, `ExecuteAttestedImportHandler`;
    - `ImportRunLifecycle`, `ImportReport`, `PackageImportReport`.
  - **No exemption,** not even the provider. The `routes/` and `config/` side is the existing `test_nothing_outside_organisation_names_an_s5_import_type`.
- **G-CTX** (`test_organisation_domain_and_application_name_no_other_context`):
  - **Scope:** every PHP file in Organisation `Domain/**` and `Application/**` names no `App\…` type outside `App\Contexts\Organisation`, except `App\Contexts\Shared\Domain\ValueObjects\{TenantId, ActorId}`.
  - **How names are found:** qualified and fully-qualified name tokens, and **group `use` resolved** (`use App\Contexts\{Membership\X}` → `App\Contexts\Membership\X`). Comments are ignored. Vendor names (`Ramsey\Uuid`) are not `App\` and are allowed.
- **G-PR** (`test_the_executor_never_names_person_references`): `ImportRowExecutor.php` (comments stripped) contains no `PersonReferences`.
- **G-SQL** (`test_the_import_infrastructure_names_only_its_own_tables_in_sql`):
  - **Where relations are taken from:**
    - **string literals only** (comments and code are not SQL), after the **upper-case** keywords `FROM`, `JOIN`, `INTO`, `UPDATE`, `TABLE`, `TRUNCATE` (lower-case prose in messages is ignored). `SET`, `NOWAIT`, `SKIP`, `OF`, `ONLY` and `LATERAL` are not tables;
    - plus `->table('…')` and `::table('…')`.
  - **What each relation must be:** an `org_import_*` table, a catalog on the allow-list (`pg_locks`, `pg_database`), or a CTE declared in **any literal of the same file** (C678-5: `PostgresSessionImportLock`'s `WITH k AS` in `KEY` and `FROM k` elsewhere).
  - **Non-vacuity** (`test_the_sql_scanner_sees_the_import_tables_in_the_real_files`): the scanner finds `org_import_runs`, `org_import_row_intents` and `org_import_row_results` in the real files.
- **Self-tests:** each scanner's own data-provider test pins what it must and must not flag:
  - G-INT: 8 samples (5 flagged, 3 look-alikes not flagged);
  - G-CTX: 9 samples, including group `use`, `\App\Models`, Shared, a vendor name and a comment;
  - G-SQL: 10 samples, including a CTE, `DO UPDATE SET`, `->table()`, prose and a comment.

## C. RED, then GREEN
- **GREEN-at-once, declared (plan §F):** today's code already meets every guard, so the new tests pass on the unchanged code.
  - `OrganisationImportCallerTest`: `OK (23 tests, 23 assertions)` (14 before).
  - `OrganisationImportBoundaryTest`: `OK (29 tests, 40 assertions)` (6 before).
  - **G-SQL did not fail on any existing file,** so its stop condition (plan §G) was not reached.
- **Proof:** a planted fault makes each guard fail (§D).

## D. Planted faults (a temporary worktree at `b9fe033bf` plus the two edited test files; each fault applied, the test run, the file restored; the temporary worktree removed afterwards; no repository file edited)
| # | Fault (inserted line) | File | Hash before / mutated / after | Killed by |
|---|---|---|---|---|
| F-INT | `use …\Application\Import\ExecuteAttestedImportHandler;` | `Infrastructure/OrganisationServiceProvider.php` | `5a06f935…1696` / `0cd5c06e7fe248a110ce55d7aea05f5f276950d4ce115f2786564512218de6a6` / `5a06f935…1696` | G-INT |
| F-CTX1 (**parent Boundary:** "an Organisation Domain import of a Membership type") | `use App\Contexts\Membership\Domain\Organisational\MemberId;` | `Domain/Import/RowIntent.php` | `16f9c05a…5e73` / `03d223e3aaa62c53b906c1d4b5d5ad7c3fd8d739ebb3e42bf5f2eb7f275fadf5` / `16f9c05a…5e73` | G-CTX |
| F-CTX2 (group `use`) | `use App\Contexts\{Identity\Application\IssueReference};` | `Application/Import/ImportReport.php` | `a2138b4e…f6` / `d6732776dd08c4cad468c1883875a1b943453b0f68099e20e05e58ab3d5ff52d` / `a2138b4e…f6` | G-CTX |
| F-SQL | `private const LEAK = 'SELECT count(*) FROM org_memberships';` | `Infrastructure/Import/PostgresImportRowStore.php` | `385cf063…f3ee` / `84dd638147f6556a488fdd9d7e84c995bc4b5d096226a34db58cca00e8f19bde` / `385cf063…f3ee` | G-SQL |
| F-PR | `use …\Application\People\Ports\PersonReferences;` | `Application/Import/ImportRowExecutor.php` | `550e5949…ae29` / `ba35603ebb3c420591b4d983f3903b1466f767486a21915f4e5ba94fd8911c78` / `550e5949…ae29` | G-PR |
| F-REC (**parent Boundary:** "a second consumer of the recorder") | `use …\Application\Import\Ports\AttestedMembershipRecorder;` | `Application/Import/ImportReport.php` | `a2138b4e…f6` / `6ebf615c90d2bf9e2e9a3f912318bb5c1fecce9898a8b874b240383a9e307f8e` / `a2138b4e…f6` | `test_the_recorder_port_has_one_consumer_the_executor` (existing, S5G-6) |
| F-ID (**parent Boundary:** "the executor naming Identity") | `use App\Contexts\Identity\Application\IssueReference;` | `Application/Import/ImportRowExecutor.php` | `550e5949…ae29` / `fef665bcd0e62f3f77c6e8f3ca2da97d3ad36e0ec6b631eaca42a541eff001ce` / `550e5949…ae29` | `test_the_executor_names_no_identity_membership_or_governance_type` (existing) **and** G-CTX |

Full before hashes:
- `OrganisationServiceProvider.php` `5a06f9354b891aebffe3f4505a367c81cad1e3e01d552123a6f6be1482e21696`
- `RowIntent.php` `16f9c05a2dac1f0b6e36734123c223af12571ab843ea8672c0e35207161e5e73`
- `ImportReport.php` `a2138b4e39ab966890ed6fb84eb398ecd7aa48a86055f9f2039bcb281642dcf6`
- `PostgresImportRowStore.php` `385cf063b31434f5e89e19379f6d58ba1bd44939d176d716c2af0b355b71f3ee`
- `ImportRowExecutor.php` `550e5949623dd7860b3f44ffcd051609e72dd0dff61d9a9e18ce9f3e3aa4ae29`

**The parent §8 Boundary faults** (plan §C.3 item 4) are now all planted and killed: F-CTX1, F-REC, F-ID.

## E. Regression
- **Architecture suite:** `Tests: 521, Assertions: 2940, Errors: 72, Skipped: 1`, **0 failures**. That is 489 before, plus 32 new. The 72 errors are SQLSTATE 08006 (no connection; 144 mentions): **not run, never "passed"**.
- **Organisation unit suite:** `OK (709 tests, 4270 assertions)` (unchanged; no unit file touched).
- **PostgreSQL:** not run (no production or PostgreSQL test file changed).
- **`bootstrap/cache/services.php`:** restored with `git checkout` after the runs; not committed.

## F. Limits (disclosed in the tests' docblocks)
The guards do not see names built in strings, reflection, container resolution by string id, or SQL assembled at run time from variables.

## G. Next
Slice 6.2 (R53-7, the outer catch; J-1) needs its own GO. Then the independent review of Step 6 (J-6).
