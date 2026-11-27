# GB-1 (filed founding documents): independent implementation review

| | |
|---|---|
| **Story / slice** | PBDIGIT-420, gate GB-1 (Governance filed founding documents; `RecordingAuthorityPort` binding) |
| **Reviewed** | branch `governance/gb1-filed-documents`, commit `333d6ac15` on base `f5a4975c2` |
| **Specification** | plan `docs/plans/20261127-1900-gb1-governance-filed-documents-plan.md`; D-431 (G-1 … G-4); D-101, D-148, D-288, D-340, D-393, D-395, D-398 TD-1 |
| **Reviewer** | an independent reviewer subagent commissioned by Session A on 2026-11-27 at the Principal's request ("ask a subagent to review GB-1"). It received the code, the specification and the decisions, **not** the author's conclusions. Read-only |
| **Status of this record** | the reviewer's report, saved verbatim below (personal paths were already redacted by the reviewer, except the scratch path, shortened here). **It is evidence and a recommendation, not acceptance.** Acceptance is the Principal's (EP-02) |

---

## Verdict: ACCEPT WITH CHANGES

The slice does what D-431 G-1 to G-4 ask for. It stays in scope: no S-6c, no upload, no S-2 documents, nothing stored centrally. The filing SQL, the schema CHECKs and D-340's same-connection requirement are all correct. Nothing blocks it. Two findings should be fixed before acceptance: GB1-1 (document bytes can end up in exception messages) and GB1-2 (the PHP and SQL checks disagree on some input). The rest are precision fixes to tests and documentation.

## Findings

| ID | Sev | Where | Finding | Evidence | Fix |
|---|---|---|---|---|---|
| GB1-1 | **major** | `<worktree>/app/Contexts/Governance/Infrastructure/Organisational/PostgresFiledDocuments.php:41-48` | Document bytes can reach exceptions and logs. The bytes go in as a `bin2hex` binding, up to 10 MB of hex. If the INSERT fails, Laravel's `QueryException::formatMessage` puts every binding into the message (`Str::replaceArray('?', $bindings, $sql)`, checked in vendor). The exception handler then logs that whole message. | Focus 8 requires no document bytes in exceptions. The failure is reachable through a CHECK violation (see GB1-2), an FK violation, invalid UTF-8 or NUL in the reference, a statement timeout, or a lost connection. | Catch `QueryException` in `file()` and throw a `RuntimeException` that carries only the SQLSTATE and the reference. Do not chain the original exception, because its message holds the bindings. Add a PostgreSQL test that the failure message contains none of the bytes' hex. |
| GB1-2 | **major** | `<worktree>/app/Contexts/Governance/Domain/Organisational/FoundingDocument.php:23-24` against migration 400500 `:31-32` | The PHP and SQL checks do not agree. PHP's `$` without the `D` modifier also matches just before a final `\n`, so the domain accepts `"doc:x\n"` and `"text/plain\n"`. PostgreSQL's `$` matches only at the true end of the string, so the CHECK refuses both. PHP also accepts NUL and invalid UTF-8 in the reference, which PostgreSQL's `text` rejects. Such input passes the domain's invariant ("1 to 128 non-space characters") and then fails with an unhandled 500 that carries GB1-1's payload, instead of `InvalidDocument`. | I ran `php -r`: `preg_match('/^\S{1,128}$/', "doc:x\n")` returns 1, and so does the media-type pattern on `"text/plain\n"`. | Use `\z` or the `D` modifier. Require valid UTF-8 without NUL (for example `mb_check_encoding` plus `/u`) and count characters rather than bytes. Add unit cases for these inputs. |
| GB1-3 | minor | `PostgresFiledDocuments.php:40` (`$this->db->transaction(...)`) | Inside a caller's open transaction, `file()` silently becomes a savepoint. It returns `Filed`, and the command then reports `Recorded`, even though the caller can still roll the filing back. `PostgresGovernanceStore::decide()` refuses exactly this case (F-R2, `transactionLevel() > 0`). The test `test_is_filed_runs_on_the_organisation_connection_and_sees_the_open_transaction` exercises this behaviour and treats it as fine. | Today the outcome can be false. No caller exists until S-6c. | Either refuse when `transactionLevel() > 0`, as the store does, or document in the port's contract that `Filed` holds only when the call is not nested. Recording the choice as a decision is the cleaner route. |
| GB1-4 | minor | `<worktree>/tests/Architecture/GovernanceFiledDocumentsGuardTest.php:75-76` | The D-340 guard can be bypassed. It checks `use` imports, but the forbidden-pattern list has no `DB::`, `new \PDO`, `app(`, `resolve(` or `->connection(`. An inline `\Illuminate\Support\Facades\DB::connection()->...` (a fallback to the central or a second connection) would pass. | The test's docblock claims "no central … storage". | Add `\bDB::`, `\bPDO\b`, `\bapp\(`, `\bresolve\(` and `->connection\(` to the forbidden patterns, and plant a fault (F5) to show the guard catches it. |
| GB1-5 | minor | `<worktree>/tests/Architecture/GovernanceFiledDocumentsProductionLockTest.php:21,63`; guide §"production lock" | The "real **signed** manifest" claim is false. D-288 keeps the manifest unsigned, and `database/migration-approvals/manifest.json.sig` does not exist. On a protected target the gate refuses during manifest load or verification, before the policy that returns MA-UNLISTED. The test calls `MigrationApprovalPolicy` directly, so it does not exercise `MigrationApprovalGate` or `SignedJsonManifestSource`. The lock therefore holds, but by a different link than the one claimed. | `ls database/migration-approvals/` shows only `manifest.json`. See also the D-288 row. | Change the wording to "unsigned draft manifest". Either add a gate-level test (protected classifier plus the real manifest source, expecting a refusal) or state that this test checks the policy only. |
| GB1-6 | minor | Guide table, row "Ports/FiledDocuments"; docblock of `Ports/FiledDocuments.php:11` | "Callers run inside the decision lock" is not true of `FoundingRegistrarRecordingAuthority`. `RecordingPipeline::run` asks the authority before `decide()`, outside the lock. Only `BootstrapFoundingRegistrarHandler` and `RecordResolutionHandler` call `isFiled` inside it. | `RecordingPipeline.php:40-48` and its comment "The authority question above stays outside". | Correct the guide and the docblock. |
| GB1-7 | minor | `FiledDocumentsPostgresTest` | Cases are missing: two sessions filing concurrently (identical bytes, and conflicting bytes); `AlreadyFiled` and `DocumentConflict` through the command on PostgreSQL (covered only with a test double in the unit test); the input that passes PHP but fails SQL (GB1-2); a filing call with no routing context; a check that `isFiled` never reads `content` (verified by reading the code only). | Focus 7. | Add the concurrent test (two connections, the second blocks on the primary key) and the GB1-2 and GB1-1 cases. |
| GB1-8 | nit | Commit message, guide "12 tests", evidence 06 "the 12 new" | There are 11 new PostgreSQL tests, not 12. | 11 `test_` methods. Evidence 03 shows "Tests: 11". Governance feature methods go from 75 to 86. | Correct to 11. |
| GB1-9 | nit | `FileFoundingDocumentHandler.php:31-35` | An empty `tenantId` (an `InvalidArgumentException` from `TenantId`) is reported as `InvalidDocument`. | — | Build the `TenantId` outside the `try`, or use a separate refusal. |
| GB1-10 | nit | Lock test `:57` | The "APP_ENV unset" case is tested with `''`. Unset actually yields `'production'` (`config/app.php:53`, `env('APP_ENV','production')`). The claim is true, but the test does not show it. | — | Rephrase, or assert on the config default. |

## What I verified, and how
- **Filing SQL:** a single `INSERT … SELECT … ON CONFLICT DO NOTHING RETURNING` under the default READ COMMITTED.
  - Concurrent identical filings: the second blocks on the primary key, gets no row back, then its next SELECT sees the committed row and returns `AlreadyFiled`.
  - Concurrent conflicting filings return `ConflictingContent`. If the first filing rolls back, the second inserts.
  - Rows can never be deleted, so `$existing` cannot be null.
  - The `RuntimeException` path is defensive and practically unreachable. It rolls back and its message holds no bytes.
  - This is reasoning from the code. No concurrency test exists.
- **Schema:**
  - Both CHECKs are sound: the fingerprint equals `sha256:` plus the hex of `sha256(content)`, and `byte_length` equals `octet_length` within 1 to 5242880.
  - The FK to `organisation_identity` is in place.
  - The triggers reuse `gov_recorded_once()` from 400100. Its body raises unconditionally, so the statement-level TRUNCATE trigger is valid.
  - `down()` is forward-only, consistent with 400100.
  - `sha256(bytea)` needs PostgreSQL 11 or later. The harness uses 15.
- **D-340:**
  - `ContainerRoutedOrganisation::connectionFor` returns the same `$context->connection` object to `RoutedGovernanceStore` and to `RoutedFiledDocuments`, so there is no second connection.
  - `isFiled` is `SELECT 1 …`, a key lookup that never reads `content`.
- **Bindings:**
  - No controller, route or job in `app/` resolves any Governance handler. Handlers build `RecordingPipeline` with `new`, and Membership has its own `AuthorityCheckPort`. Binding `RecordingAuthorityPort` therefore changes no existing caller.
  - The provider is registered unconditionally (`config/app.php:211`).
- **G-4 chain:**
  - The organisation path appears only in `organisation_routing.migration_paths`; there is no `loadMigrationsFrom`.
  - `OrganisationMigrations` takes `ApprovedMigrator`, and `migrator` and `MigrateCommand` are extended to the guarded versions.
  - The whole pending set is approved before anything runs.
  - Any environment other than `local` or `testing` is protected, and an unset environment defaults to `production`.
  - Weak points are listed in GB1-5 and GB1-10.
- **Tests I ran:**
  - Database-free (the four files): **16 tests, 94 assertions, OK.**
  - PostgreSQL through the isolated harness on commit 333d6ac15, `postgres:15@sha256:7da5d534…`: **88 tests, 409 assertions, OK** (1 deprecation). Evidence is in the scratchpad directory `review-gb1/`.
- **Evidence integrity:**
  - `sha256sum -c SHA256SUMS`: all 16 files OK.
  - `tested-diff-hash.sh f5a4975c2 333d6ac15` gives `3ca4f67a…acd6a`, which matches 14.
  - 11b: 13 errors + 4 failures = 17, consistent with the baseline list.
  - 10: the 72 Architecture errors are honestly labelled as missing-database errors (08006). The "only the 4 known failures" condition is therefore not yet shown before the merge.
  - 09: the 13 legacy errors are claimed to be pre-existing, but no baseline file is attached.
  - RED (03) fails because the classes don't exist yet. That is a valid RED, but a weak one.
  - The planted faults F1 to F4 are meaningful: each breaks a different, specific assertion.
- **Guide claims checked:** `platform:prepare-organisation-database`, `--repair`, PBDIGIT-414 and PBDIGIT-421 all exist. Apart from GB1-5, GB1-6 and GB1-8, I found nothing invented.

## What I could not verify
- The Architecture suite against a real database (the 4 known failures): I did not run it.
- Behaviour under real concurrency (no test exists, and I wrote none).
- Whether PostgreSQL's `\S` treats Unicode spaces such as NBSP differently from PCRE, which depends on locale.
- The baseline for 09's 13 unit errors.
- The production state of any target.

`bootstrap/cache/services.php` shows as modified in the worktree. Its modification time is 18:49, before my run, so I did not cause it. I modified, staged and committed nothing.

Paths above are relative to `<worktree>`.
