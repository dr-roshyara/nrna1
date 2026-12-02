> Independent, read-only readiness review of Slice 4.3 by a fresh agent, commissioned by the Principal on 2026-12-02; returned as text and saved by Session A without changes below this note, except that one local scratchpad path is shortened to `<session scratchpad>/` (personal paths are never recorded). It authorises nothing.

## Readiness review of PBDIGIT-433, S-5 Step 4, Slice 4.3 (run inputs)

I reviewed the readiness of Slice 4.3 only and did not change anything. This report does not authorise Slice 4.3; that decision belongs to the Principal.

### 1. Scope and source versions
- **Worktree:** branch `organisation/s5-thin-import-coordinator`, HEAD `f4930dce3`.
  - Git status before: clean.
  - Git status after: ` M bootstrap/cache/services.php`. The test runs rewrote this file, as expected. I left it untouched.
- **Main tree:** HEAD `c1798cc08` (other sessions committed in the meantime). The three governing documents have no local changes:
  - Step 4 plan Rev 2.3: last commit `4edd62db4`.
  - Decision register: last commit `b869cd2bd`.
  - Parent plan Rev 2.1: last commit `5d1eacd48`.
- **Decisions read in the source:**
  - D-460, especially (c): §11.257, line 2850.
  - D-461: §11.258.
  - D-473 to D-477: §11.270 to §11.274.
  - Plan §A–§L and the dated clarifications 1–7.
- **Code read:** migration 500400, `ImportRunStore`, `ImportRunLifecycle`, `RoutedImportRunStore`, `PostgresImportRunStore`, `PostgresSessionImportLock`, `ImportRunRecord`, `ImportLease`, `RunState`, `ActorId`, and Laravel's `Connection` in vendor (v12.72.0).
- **Tests read:** `OrganisationMigrationSetTest`, `ImportPostgresTestCase`, `OrganisationCalendarPostgresTestCase`, `PostgresImportRunLockTest`, `ImportRunLifecycleTest`, `PlatformPgIsolatedDatabases`, `membership-pg.sh`, and the precedents in `PostgresCalendarSchemaTest` and `PostgresImportStoreTest`.
- **EKS:** I received no EKS instruction and no hook input during this review.

### 2. Design completeness (question A)
Rev 2.3 specifies Slice 4.3 sufficiently:
- migration 500500: columns, the never-NULL CHECK as exact text, the literal form, the INSERT and UPDATE trigger rules, the message wording rule, forward-only;
- `RunInputs` and `isRunInputValue`, with the exact PHP rule;
- `open(…, RunInputs)` at both port levels, with every production edit by file and line;
- the S5S3F-6 one-argument fix;
- legacy-row recovery;
- the Step 3 test edits;
- the run-input limitation S4R-12;
- stop conditions for an ARE-escape contradiction, a trigger/constraint ordering contradiction and a guard change.

I found **no genuine unresolved design question** and reopened none of the D-473 decisions. What remains is test-design precision (findings F1 and F2) and regression scope (F3). These are conditions for authorisation, not plan revisions.

### 3. Findings
- **F1 (MINOR): some UPDATE identity cases can be refused by a different rule.**
  - The plan's table (§G, lines 359–370) and its claim at line 367 that "NULL → three valid values" is "the only case that catches inputs mutable on UPDATE without SQLSTATE pinning" are only true if the UPDATE also makes a valid transition.
  - The trigger's transition rule (`500400…php:61–64`) raises P0001 ("leaves only the running state") for **every** UPDATE that keeps `state = 'running'` or touches a non-running row.
  - So if an identity case changes only an input, a planted "inputs mutable" fault is caught **only** by pinning the message. A test that checks just "refused" or "P0001" would still pass with the fault present.
  - Message pinning is already mandated (R21-2), so the design holds. The precision needed: each identity case on a running row should pair the input change with an otherwise valid transition (for example `state = 'interrupted', ended_at = clock_timestamp()`), and every case should pin "identity never changes". Then only the identity rule can refuse it.
- **F2 (MINOR): the per-case [CHECK] helper's transaction handling is not fully specified.**
  - Plan line 342 says "one transaction per case … then rolls back". It does not say what happens on a failure path. Details in §4.
- **F3 (MINOR): the regression scope leaves out harness suites that apply the full organisation migration set.**
  - Migration 500500 joins the set that these test bases and tests apply:
    - `GovernancePostgresTestCase:80`
    - `OrganisationMigrationsTest:102–103`
    - `MigrationApprovalPostgresTest:445` (m11 applies the whole set)
    - `OrganisationProvisioningTest:284`
    - several other Platform tests
  - Plan §G "Regression" (lines 405–407) names only Organisation unit, Import/Organisation PostgreSQL, Architecture and "one full default suite".
  - In the default suite, every PostgreSQL test **skips** (`OrganisationCalendarPostgresTestCase:47–49`). A default-suite result therefore says nothing about 500500 against those suites.
- **F4 (OBSERVATION): the plan does not fix `RunInputs`'s own refusal exception or its API shape.**
  - §F line 279 covers the command only. `\InvalidArgumentException` would be consistent with `ImportRunLifecycle:60`.
  - VERIFIED empirically: `ActorId`'s `empty(trim())` refuses `' '`, `\t`, `\n`, VT, `\r`, `''`, mixed whitespace and `"\0"` before `RunInputs` is ever reached. Only `"\f"`, `"\xFF"` and `"a\0b"` reach `RunInputs` as an importer value. The [PHP] matrix tests must therefore state, for each value, which layer throws which exception.
- **F5 (OBSERVATION): §D line 237 is shorthand, not valid SQL.** `ADD COLUMN importer text NULL, resolution_ref text NULL, …` must be written with one `ADD [COLUMN]` per column.
- **F6 (OBSERVATION): one stale line reference.** §G item 2 cites `ImportRunLifecycleTest.php:203` as `FakeImportRunStore::open`. Line 203 is the class declaration; the method is at :226. Every other line reference VERIFIED:
  - production: `ImportRunStore.php:20`, `ImportRunLifecycle.php:57/:64`, `RoutedImportRunStore.php:27/:29`, `PostgresImportRunStore.php:40`;
  - `PostgresImportRunLockTest`: 17 call sites (10 direct at 212, 238, 252, 278, 329, 472, 495, 519, 540, 565; 7 through the lifecycle at 360, 380, 396, 400, 420, 423, 439);
  - `ImportRunLifecycleTest`: 4 call sites (112, 123, 136, 150);
  - the raw INSERT at 641–646;
  - no other test, production or route caller (searched `app`, `routes`, `config`, `tests`).
- **F7 (OBSERVATION): the planted fault "PHP `\v` instead of `\x0B`" only works in a single-quoted pattern.**
  - VERIFIED with php 8.5.11: with the single-quoted rule, U+0085 is accepted, and the `\v` variant refuses it (U+2028 likewise).
  - In a double-quoted PHP string, PHP itself turns `\v` into byte 0x0B, so the fault would do nothing.
  - The `/u` omission fault is caught by `"\xFF"` (verified).
- **F8 (OBSERVATION): guide 09 will be stale.** `developer_guide/organisation/09_s5_step3_3_run_lock_and_lifecycle.md:81` shows the pre-4.3 `open($lease, RunState::Running, null)` signature, and plan §L names only guide 11. Separately, outside 4.3: guide 11 line 3 still says Slice 4.2 is "awaiting the Principal's review".
- **F9 (OBSERVATION): the UPDATE comparison needs its parentheses.** `(NEW.x IS NULL) <> (OLD.x IS NULL) OR NEW.x <> OLD.x` is correct (§4). The idiomatic `IS DISTINCT FROM` is presumably avoided because the migration guard reads the word after `FROM` as a table (`OrganisationMigrationSetTest:64`). In PostgreSQL, `IS` binds more loosely than `<>`, so the expression is wrong without its parentheses.
- **F10 (OBSERVATION): §H does not say which planted faults belong to 4.3.** They can be derived:
  - belonging to 4.3: the INSERT input rule omitted; inputs mutable on UPDATE; the Rev 2 NULL predicate; `coalesce`; PHP `trim` divergence; `\v` and missing `/u`; the E-string; the input columns left out of the UPDATE identity rule;
  - belonging to 4.4: the command validated after the lock; the package-id check skipped; a refused run without inputs.
- **F11 (OBSERVATION, beyond 4.3): input length is unbounded.**
  - The inputs have no length limit, and D-460 sets none.
  - A `package-integrity` refusal (from `find`, or from `IsoDate::parse` returning null) is recorded **before** C-1 reads the citation. Governance therefore never validates that stored citation.
  - Recorded for awareness; no action proposed.

### 4. PostgreSQL and transaction safety (questions B and E)
**The CHECK's NULL behaviour.** VERIFIED by three-valued logic:
- The first disjunct is always TRUE or FALSE.
- In the second disjunct, any NULL column makes its own `IS NOT NULL` term FALSE, so the whole conjunction is FALSE (FALSE AND NULL = FALSE).
- With no NULLs, every term is TRUE or FALSE, so the CHECK is never NULL.
- Results:
  - all six partial-NULL combinations: FALSE;
  - NULL mixed with a blank value: FALSE;
  - `''`: FALSE (no match);
  - all NULL: TRUE;
  - all valid: TRUE.

**Character semantics.**
- The ARE escapes `\t \n \v \f \r` inside a bracket expression, in a standard-conforming string: **NOT VERIFIED empirically**; this rests on the PostgreSQL documentation.
- Supporting evidence (VERIFIED): existing nowdoc standard-string CHECKs with `\S` reach the regex engine intact, for example `500200…php:48` and Governance `400500…php:32`.
- The E-string hazard is VERIFIED by reasoning: an E-string has no `\v` escape, so `\v` becomes the letter `v`. The letter `"v"` test and the VT test catch it in both directions.
- The PHP side of the matrix is VERIFIED empirically (php 8.5.11).

**Trigger behaviour.**
- The INSERT branch checks state first, then the inputs. The `TG_OP` checks keep the TRUNCATE statement trigger from touching `NEW`.
- In PL/pgSQL, an IF whose condition is NULL does not raise, so NULL → NULL is accepted, as intended.
- That a BEFORE ROW trigger fires before the CHECK, unique-index and FK checks is **NOT VERIFIED**: it is documented PostgreSQL behaviour, and the existing Step 3 test does not distinguish it. It stays a stop condition (§H) and is proved by 4.3's RED/GREEN.

**SQLSTATE and messages.**
- `RAISE EXCEPTION` gives P0001.
- The five message fragments are distinct: "opens only as running or refused", the proposed "names its importer and cited part", "identity never changes", "leaves only the running state" and "never removed".
- A CHECK failure (23514) names its constraint.
- VERIFIED: the baseline run below pins P0001 with these message fragments.

**Reversibility and the migration guard.**
- Forward-only with a `down()` that refuses matches 500400:74–77.
- `CREATE OR REPLACE` is safe: each test drops the schema (`PlatformPgIsolatedDatabases::reset:75–83`), so 500400 creates the function and 500500 replaces it.
- No test pins the migration list or the function text (searched).
- `OrganisationMigrationSetTest` is GREEN now (4 tests, 28 assertions). `ALTER TABLE org_import_runs` is a table the set creates.

**Transaction safety (E).**
- `assertRefusedByDatabase` (`OrganisationCalendarPostgresTestCase:138–152`) catches the QueryException and returns. It does not roll back.
- Inside a transaction, PostgreSQL then leaves the transaction aborted: every later statement gives 25P02 until a ROLLBACK.
- In autocommit mode this is harmless. VERIFIED by the baseline: `PostgresImportRunLockTest:642–652` runs consecutive refusals with a successful INSERT (644) and UPDATE (648) in between, and passes.
- `tamper()` (`ImportPostgresTestCase:60–68`) commits through `transaction()` and has no bindings. It is fine for creating the legacy row, and not for the matrix (as the plan says).

What each affected test must do:
- **[CHECK] cases:**
  1. Run one case per explicit `beginTransaction()`, then `SET LOCAL session_replication_role = replica`, then exactly one bound INSERT.
  2. For an accepted case, read the row back **before** the rollback. For a refused case, run **no** statement after the INSERT inside that transaction.
  3. `rollBack()` in a `finally` block.
  4. Do **not** use `$db->transaction(closure)`: it would send COMMIT on an aborted transaction.
  5. Any check that nothing was stored runs after the rollback.
  - If `BEGIN` is missing, `SET LOCAL` is a warning-only no-op, so the trigger stays on. Partial-NULL rows then fail with P0001 instead of 23514, so the pinned SQLSTATE exposes the mistake rather than hiding it.
- **Trigger-path cases:** run in autocommit mode with no enclosing transaction, one statement per assertion, as the Step 3 test does.
- **Leakage between tests:** none possible. `tearDown` disconnects every connection (`:66–75`), and each test's schema is dropped.
- **In production code:** a rejected write inside `protect` is rolled back by `abandon` → `rollBack(0)` (`PostgresSessionImportLock.php:109–111, 129–138`). VERIFIED by code read.

**`session_replication_role = replica`.**
- The harness role is the container's `POSTGRES_USER`, its bootstrap superuser (`membership-pg.sh:58`). VERIFIED.
- Accepted tests already use replica mode: `PostgresImportStoreTest:342` (via `tamper`) and `PostgresCalendarSchemaTest:114–121`. I did not re-run those two.
- What still applies under replica: the primary key and unique indexes (calendar precedent, 23505); CHECKs (indirect evidence: `PostgresImportStoreTest:337` has to DROP a CHECK before tampering).
- What does not apply: ordinary triggers and FK (RI) triggers. The plan states this correctly.

**S5S3F-6.** "Declared GREEN at once" is VERIFIED:
- `selectOne($query, $bindings = [], $useReadPdo = true)` is at `Connection.php:355`.
- `getReadPdo()` returns the write PDO whenever `transactions > 0` (`:1278–1282`).
- `open` runs only inside `protect`'s transaction, so no test can tell the two apart.

### 5. Test and evidence readiness (questions D and F)
Baselines I ran at `f4930dce3`:
- **`PostgresImportRunLockTest`**, real PostgreSQL 15.19 through the harness at the given image digest: OK, 29 tests, 108 assertions, 1 deprecation. Evidence is in `<session scratchpad>/ready43/runlock/suite.txt`.
- **`ImportRunLifecycleTest`** (unit): OK, 9 tests, 22 assertions.
- **Organisation unit:** OK, 478 tests, 1002 assertions.
- **`OrganisationMigrationSetTest`:** OK, 4 tests, 28 assertions.
- **Architecture** (default configuration): 487 tests, 0 failures, 72 errors, 1 skipped. All 72 errors are SQLSTATE 08006: those tests **could not execute** and did not pass. That run tried the configured connection, was refused, and reached no database.

Readiness:
- **Test-first RED is achievable before 500500 exists:**
  - the edited Step 3 INSERT and the CHECK cases fail with 42703 (undefined column);
  - the trigger-path INSERT with all inputs NULL is accepted under 500400, which is a genuine "the database accepted" RED.
  - The faults in F10 provide the discriminating RED: the Rev 2 predicate, `coalesce`, the E-string, `trim`, `\v`, missing `/u`, the INSERT rule omitted, and the input columns left out of the identity rule. Each is caught once F1 and F2 are applied.
- **Legacy-row test** (via `tamper`, then `interruptStale` through the lifecycle, NULL → NULL): demonstrable.
- **Step 3 compatibility (D):**
  - with three valid inputs added, lines 642–646 keep 642 → P0001 "opens only…" (state checked first), 643 → 23503 FK, 645 → 23505, 646 → 23514 `org_import_runs_reason`;
  - lines 649–652 are unaffected;
  - the expected baseline after the edits is still 29 tests and 108 assertions, which the evidence should show;
  - the 500400 rules are only extended, not weakened, and the same-lock handover is untouched (`underLock`, `protect` and the lock class are not edited).
- **What cannot be shown outside the harness:**
  - every PostgreSQL test (it skips);
  - the 72 Architecture tests (08006).
  - The evidence must keep "passed", "skipped" and "not executed" apart.

### 6. Genuine unresolved design questions
None. F4 (the exception type of `RunInputs`) is an implementation choice to be disclosed, not a design gap.

### 7. Verdict
**READY WITH CONDITIONS**

### 8. Classification
- **BLOCKER:** none.
- **MAJOR:** none.
- **MINOR:**
  - F1: the UPDATE identity cases must be isolated from the transition rule;
  - F2: the [CHECK] helper's transaction discipline must be specified;
  - F3: the harness suites that apply the organisation migration set are missing from the regression scope.
- **OBSERVATION:** F4–F11.

### 9. Prerequisites for authorisation
1. The Principal states, as conditions of the authorisation, F1 (pair the input change with a valid transition from running and pin "identity never changes") and F2 (the per-case discipline in §4).
2. The Principal decides the extra regression scope for F3, at least the harness runs of `tests/Feature/Contexts/Platform/OrganisationMigrationsTest.php`, `MigrationApprovalPostgresTest.php` and `tests/Feature/Contexts/Governance/Organisational`, with results reported as passed, skipped or not executed.
3. The implementer states the `RunInputs` exception type and the per-layer expected exception for each importer value (F4), and which planted faults belong to 4.3 (F10).
4. The Principal decides whether closing D-477's conditions (open since `f4930dce3`, evidence 21) must come before authorising 4.3. Plan §H makes 4.3 depend only on G2a, G2b and G7, but D-477 holds 4.3 "pending a separate readiness review and Principal decision".
5. The Principal decides whether guide 09:81 (F8) is updated in 4.3 or noted for 4.5.
