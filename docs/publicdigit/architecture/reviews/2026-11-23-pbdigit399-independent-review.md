# Independent review: PBDIGIT-399, Governance cleanup after a failed COMMIT (D-350)

> **Record note (Session A, 2026-11-23).**
> - **Reviewer:** a fresh Claude subagent, the same model family as the implementer (not a human or external review), commissioned at the Principal's request ("start a fresh subagent as independent reviewer for PBDIGIT-399"). It was read-only and returned this report as a message.
> - **Text:** everything between the two rules below is the reviewer's report **verbatim**, recovered from the session's subagent hand-back. Nothing is edited, added or removed. It contains no personal paths. The `/tmp/tmp.*` directories it names are the test harness's own temporary folders.
> - **Subject:** the uncommitted working tree at HEAD `991d878f8` (2026-11-22), before the review corrections.
> - **Saved at the Principal's authorisation of 2026-11-23** ("Save the independent review in the established review directory"). Session A's addendum after the second rule is not the reviewer's.

---

PBDIGIT399_READY_WITH_NON_BLOCKING_NOTES

Reviewer: an AI reviewer from the same model family as the implementer. This is not a human or external review. It was read-only: I modified, staged or committed nothing. I do not accept the work; acceptance is the Principal's.

## Facts (what I ran and saw)
- **Governance unit tests** (`php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php` on `tests/Unit/Contexts/Governance/{Domain,Application,Infrastructure}/Organisational`): **OK, 227 tests, 847 assertions.**
- **Isolated harness, `PostgresCommitFailureTest`** (postgres:15@sha256:7da5d534…): suite exit 0, **2 tests, 12 assertions, 1 deprecation.** The harness wrote its output to /tmp/tmp.Uk49Ly8QsW/suite.txt.
- **Isolated harness, `--testsuite GovernancePostgres`**: suite exit 0, **47 tests, 252 assertions, 1 deprecation.** Output in /tmp/tmp.sXcw0hvsDX/suite.txt.
- **Evidence checksums:** `sha256sum -c SHA256SUMS` in `docs/publicdigit/governance/evidence/2026-11-22-pbdigit399/` gives OK for all 8 files. A grep for `/home`, `password`, `secret` and the user's name in the evidence found nothing, so the paths really are redacted.
- **Not re-run by me:**
  - the Architecture suite (395 tests) and deptrac. I judged these from evidence files 06 and 07 only.
  - the RED run. I could not reproduce it without changing code; I judged it from evidence file 01 and the code.
  - any Membership test.
- **Installed framework:** `Application::VERSION = '12.72.0'` (`vendor/laravel/framework/src/Illuminate/Foundation/Application.php:48`).

## Answers

**Q1: Root cause.** Correctly stated.
- `ManagesTransactions::commit()` (lines 203-220) calls `getPdo()->commit()` at line 207. The counter is lowered only afterwards, at lines 210-213, so a throwing PDO commit leaves `transactions` at 1.
- The `transaction()` helper is different. It wraps the commit in try/catch (lines 51-64), and `handleCommitTransactionException` (lines 232-251) always decrements, and sets 0 on a lost connection (lines 246-247).
- `rollBack()` (lines 261-290) sets the level only after `performRollBack()` succeeds. On failure, `handleRollBackException` (lines 323-334) resets to 0 only when `causedByLostConnection`, and always rethrows.
- `Connection::handleQueryException` (`Connection.php:972-981`) rethrows without the lost-connection retry while `transactions >= 1`. So the backlog's remark that "Laravel stops reconnecting" is accurate.
- Before the fix, `decide()` committed outside any try/catch (diff: old line 128), so the F-R2 guard at `PostgresGovernanceStore.php:109` would refuse later decisions.

**Q2: Fix.** Correct and minimal (`PostgresGovernanceStore.php:127-157`).
- **(a) Server-rejected COMMIT.** PostgreSQL ends the transaction, so pdo_pgsql `inTransaction()` (driven by the libpq transaction status) is false. `performRollBack` (lines 303-306) then makes no PDO call, and `rollBack` sets the level to 0 and tells the transactions manager, which discards pending afterCommit callbacks. G1 confirms this.
- **(b) Lost connection.** `inTransaction()` reports true (status unknown), so `pdo->rollBack()` throws. `handleRollBackException` sets 0 only if `LostConnectionDetector` recognises the message, and rethrows; the store swallows that rethrow at lines 152-156. G2 confirms this for the messages produced in this environment.
- **The original exception is never replaced on the COMMIT path.** `forgetFailedCommit` catches `\Throwable`, and `$commitFailure` is rethrown at line 137.
- **Remaining path where the counter stays above 0:** a rollback failure the detector does not recognise (see Finding 1).
- **A 'committing' listener that throws:** the transaction is still open, so `rollBack` really rolls it back. Nothing is committed, which is correct.
- **What swallowing the rollback failure hides:** only diagnostics of the second failure (see Finding 2). That is acceptable under D-350.
- **Unchanged:**
  - The refusal path still rolls back and returns (lines 128-132).
  - `deciding` is still reset before both branches (line 127).
  - F-R2 (line 109), the head lock order (lines 116-117), atomicity (one transaction) and key/fingerprint idempotency are untouched.
- **No retry is introduced in the store.** Note that once the level is 0, Laravel's own automatic reconnect works again: a later query on the same Connection object reconnects through `handleQueryException`, and a later `beginTransaction` reconnects through `handleBeginTransactionException` (lines 185-193). That is framework default behaviour, not a retry of the decision.

**Q3: Do G1 and G2 prove what they claim?** Yes, within the stated limits.
- **G1:**
  - The deferred constraint trigger fires only at COMMIT. The test checks the message text, level 0, unchanged row counts, the key not recorded, and that the same connection can decide again (the F-R2 check).
  - The trigger and function are dropped in `finally`.
  - The first establish runs on a fresh connection created by the harness.
- **G2:**
  - It terminates the backend at the 'outbox' seam, which is the store's last statement (`PostgresGovernanceStore.php:228`). `RecordingPipeline` runs nothing after `commit()` inside the work closure (`RecordingPipeline.php:70-76`), so the failure surfaces at COMMIT.
  - The RED evidence (level 1, file 01) confirms it was the COMMIT path. The catch-branch path would have reset the level to 0 through `handleRollBackException`.
  - It waits up to 5 s for the pid to leave `pg_stat_activity`, but does not assert that it did (see Finding 3). The wait cannot cause a false pass: if COMMIT reached a live backend and committed, the replay would return Replayed instead of Recorded and the test would fail.
  - The docblock, the backlog, guide 16 and D-350 all say explicitly that the ambiguous case (COMMIT succeeds, answer lost) is not proven. They correctly avoid that claim.
- **Without the fix,** both tests fail at the transaction-level assertion. This matches RED file 01 (lines 68 and 103: "1 is identical to 0").
- **Assertions:** catching `\PDOException` is broad (QueryException is a subclass), but each test narrows it: G1 by message, G2 with `LostConnectionDetector`. Adequate.

**Q4: G3 (successful commit, then replay).** Covered.
- `PostgresGovernanceStoreTest.php:106-113`: record, then replay gives Replayed with no new rows. This exercises the recall outside the lock.
- `PostgresGovernanceConcurrencyTest.php:191-202`: one key sent concurrently is recorded once, and a retry replays. This exercises the recall inside the lock.
- Neither simulates a commit whose answer was lost, which is correctly disclosed.

**Q5: Membership exposure and connection lifecycle.**
- **Membership:** a grep finds no `beginTransaction`, `->commit()` or `->rollBack(` in `app/Contexts/Membership`. Every write uses `transaction()` (for example `PostgresMemberRepository.php:178`, `PostgresGroupAppend.php:45`, `LedgerClockCloser.php:54`). So the claim is accurate for Membership's own transaction handling.
  - Nuance: Membership has its own level guards (`PostgresMemberRepository.php:170`, `LedgerClockCloser.php:45`). If one attempt shared the organisation connection with Governance, a stuck Governance counter would also make those refuse. That cannot happen after the fix, except in the residual case of Finding 1.
- **Lifecycle:** `OrganisationConnectionFactory` purges at establish (line 48) and at release (lines 94-103). `OrganisationEntry.php:68-70` and `EstablishOrganisationContext.php:51-53` release in `finally`. `RoutedGovernanceStore.php:44-46` builds the store on the routed organisation connection only, and it is the only production construction site. So "never outlives the request/job attempt" is accurate.

**Q6: Architecture.**
- The change is confined to Governance Infrastructure: one class, a private method.
- No change to Domain, Application, Platform, shared components or the schema. The trigger exists only inside the test, on the throwaway cluster.
- deptrac evidence (file 07): 0 violations, 0 errors.

**Q7: Documents and evidence.**
- PBDIGIT-399 is honest: it says "IMPLEMENTED AND TESTED … not committed … review pending … NOT DONE". Its line references are accurate; `commit()` actually ends at line 220, not 219, which is trivial.
- Guide 16 matches the code. It overstates slightly in one place (Finding 1).
- The D-350 entry matches the stated scope and qualification.
- The "13 bounded contexts" correction is right: there are 13 rows in `publicdigit-strategic-ddd-baseline.md` §3, lines 81-93.
- The evidence README is accurate, with minor gaps (Finding 4). Checksums verify, and I found no secrets or personal paths.

**Q8:** see Facts.

## Findings
1. **Non-blocking. A residual path can still leave the counter stuck** (`PostgresGovernanceStore.php:150-157`, together with `ManagesTransactions.php:323-334`).
   - **Evidence:** the level is reset only if `LostConnectionDetector` recognises the rollback error. An unrecognised message, for example libpq messages translated under a non-English process locale, leaves `transactions` at 1, and the swallow hides this.
   - **Impact:** the same as before the fix, but bounded to the attempt by the purge.
   - **Wording:** the docblock and guide 16 say "Laravel resets the count itself" without stating that condition.
   - **Recommendation:** qualify the wording, or in a later authorised slice disconnect or purge the connection when the level is still above 0 after cleanup.
2. **Non-blocking (observation). Diagnostics of the rollback failure are lost.**
   - **Evidence:** lines 154-156 swallow the error without logging, which is consistent with D-350's "a cleanup failure never hides the original".
   - **Recommendation:** consider attaching or logging it in Infrastructure in a later slice. This is optional.
3. **Non-blocking. G2 does not assert that the backend is gone** (`PostgresCommitFailureTest.php:84-87`).
   - **Evidence:** the wait loop ends silently after 100 × 50 ms. This cannot produce a false pass (see Q3), but a slow cluster could make the failure confusing.
   - **Recommendation:** assert that the count is 0 after the loop.
4. **Observation. Evidence gaps.**
   - There is no output file for the 227 Governance unit tests; the README only states the result. I reproduced it: 227 OK.
   - The 4 Architecture failures are called "pre-existing", but no baseline run on HEAD is attached.
   - The README's "3 Election, 1 GovernanceRuntime" counts Phase_C25 (it concerns ElectionController) as Election. That is defensible.
   - Every run shows 1 unexplained deprecation.
   - **Recommendation:** attach a HEAD baseline for the Architecture suite if the Principal wants the "unchanged" claim evidenced.
5. **Observation (pre-existing, outside D-350 scope).** In the catch branch at `PostgresGovernanceStore.php:122-125`, `rollBack()` is not guarded. On a lost connection during `$work`, the rollback exception replaces the original exception. Not introduced by this change. A backlog item is recommended if it is considered relevant.
6. **Observation.** After the fix, Laravel's automatic reconnect works again on that Connection object for the rest of the attempt (see Q2). This is expected framework behaviour, and the guide's "no automatic retry" applies to the decision only. It may be worth saying explicitly in guide 16.

## Conclusions
- The root cause is correctly diagnosed against Laravel 12.72.0.
- The fix is minimal, keeps the original COMMIT exception, introduces no retry, and leaves refusal, F-R2, locking, atomicity and idempotency semantics unchanged.
- G1 and G2 fail without the fix and pass with it (I reproduced the pass). Their claims are properly limited: the ambiguous COMMIT case is explicitly not claimed.
- The documents are accurate and the backlog status is honest.
- The remaining issues are a narrow residual stuck-counter path that depends on the error message (Finding 1) and minor test and evidence hardening. None blocks acceptance.
- **Recommendation:** the Principal may consider acceptance, with Finding 1's wording qualified or recorded as a follow-up.

This is a recommendation only; the decision is the Principal's.

---

## Addendum (Session A, not the reviewer): disposition after the Principal's authorisation of 2026-11-23
| Finding | Disposition |
|---|---|
| 1 | **Wording qualified** in the `forgetFailedCommit()` docblock and guide 16: Laravel resets the count only when it recognises a lost connection; otherwise the count can stay at 1 until the purge at the end of the attempt. The residual path itself is not changed (D-350 scope). |
| 2 | Recorded as follow-up **PBDIGIT-409** (not authorised). |
| 3 | **Fixed:** G2 now asserts that the killed backend is gone before COMMIT (`$remaining === 0`). It passed at once; it adds a check, not a fix. |
| 4 | **Evidence completed:** unit output (file 08); the 4 Architecture failures referenced to committed pre-S3-1c evidence (README); the deprecation identified (file 13: `config/database.php:66`, `PDO::MYSQL_ATTR_SSL_CA`, PHP 8.5; unrelated). No HEAD baseline run attached (an exported-HEAD run was discarded earlier as invalid). |
| 5 | Recorded in **PBDIGIT-409** (not authorised). |
| 6 | **Documented** in guide 16 (Laravel's own reconnect works again; not a retry of the decision). |
