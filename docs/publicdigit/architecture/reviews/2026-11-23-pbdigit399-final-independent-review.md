# Final independent review: PBDIGIT-399 after the review corrections (D-350)

> **Record note (Session A, 2026-11-23).**
> - **Reviewer:** a fresh Claude subagent, the same model family as the implementer (not a human or external review), commissioned under the Principal's instruction of 2026-11-23 ("Commission a fresh read-only reviewer to inspect the final corrected working tree"). It was read-only and returned this report as a message.
> - **Text:** everything between the two rules below is the reviewer's report **verbatim**, recovered from the session's subagent hand-back. Nothing is edited, added or removed, except one redaction: in Facts item 6 the reviewer's list of search terms included personal identifiers (a name and a domain), replaced by "[personal identifiers redacted]".
> - **Subject:** the uncommitted working tree at HEAD `25fa09330`, after the corrections authorised on 2026-11-23. The earlier review is `2026-11-23-pbdigit399-independent-review.md`.
> - **Saved at the Principal's authorisation of 2026-11-23** ("fix and save"). The addendum after the second rule is Session A's, not the reviewer's.

---

PBDIGIT399_FINAL_READY_WITH_NON_BLOCKING_NOTES

I am an AI reviewer from the same model family as the implementer, so this is not a human or external review. I worked read-only: I modified, staged, restored or committed nothing. The `git status --short` line count was 33 before and after my runs. Harness output went only to the scratchpad. Acceptance is the Principal's decision, not mine.

## What I inspected
- **Store:** `git diff` of `app/Contexts/Governance/Infrastructure/Organisational/PostgresGovernanceStore.php`, plus the full `decide()`, `commit()`, `write()` and `written()` (lines 95-240).
- **Pipeline:** `RecordingPipeline.php:50-78`, to confirm nothing runs after `commit()` inside the work closure.
- **Test:** `tests/Feature/Contexts/Governance/Organisational/PostgresCommitFailureTest.php` (untracked), read in full.
- **Guide 16 and the 2026-11-08 discovery record:** `git diff` of both (the D-350 entry and the "13 bounded contexts" correction).
- **Backlog items:** PBDIGIT-399 and PBDIGIT-409, read in full.
- **Earlier review:** the saved review and its addendum (`docs/publicdigit/architecture/reviews/2026-11-23-pbdigit399-independent-review.md`).
- **Evidence folder** `docs/publicdigit/governance/evidence/2026-11-22-pbdigit399/`: all 15 files, the README and `SHA256SUMS`.
- **The two committed baselines the README cites** (`docs/publicdigit/membership/evidence/2026-11-17-pbdigit383-s13-identity/07-architecture.txt` and `docs/publicdigit/election/evidence/2026-10-14-pbdigit283-r6-positive/stage-3-architecture.txt`).
- **Framework:** `ManagesTransactions.php` lines 185-334, `Connection.php` lines 972-1026, `LostConnectionDetector.php`, and `Application::VERSION = '12.72.0'`.

## What I did not inspect or run
- **The code exactly as the first reviewer saw it.** There is no snapshot, so "code unchanged by the final edit" is an inference (see A).
- **The Architecture suite and deptrac.** I judged them from evidence files 11 and 12 only.
- **The RED run.** It is evidence file 01 only; it cannot be reproduced without changing code.
- **Membership tests, and every other working-tree change** (the other sessions' files) beyond noting them.

## Facts (commands and results)
1. **Governance unit tests:** `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/{Domain,Application,Infrastructure}/Organisational` gives **OK (227 tests, 847 assertions)**.
2. **Syntax check:** `php -l` is clean on the store and on the test.
3. **G1/G2 on the harness:** `membership-pg.sh` with the pinned postgres:15 digest on `PostgresCommitFailureTest.php` gives suite exit 0: **Tests: 2, Assertions: 13, Deprecations: 1.** That is the expected count.
4. **GovernancePostgres on the harness:** `membership-pg.sh --testsuite GovernancePostgres` gives suite exit 0: **Tests: 47, Assertions: 253, Deprecations: 1.** Evidence file 10 says the same.
5. **Checksums:** `sha256sum -c SHA256SUMS` gives OK for all 16 listed files (01-13 and README). Every file in the folder except `SHA256SUMS` is listed.
6. **Personal data:** a grep for `/home`, `/tmp/claude`, [personal identifiers redacted], `password` and `secret` in the evidence finds nothing. The same grep over the backlog items, guide 16 and the test finds nothing either.
7. **Evidence files compared:**
   - Files 06 and 11 differ only in the Time/Memory line.
   - Files 07 and 12 are byte-identical.
8. **The committed baselines** are tracked, and both contain all four named failures:
   - 2026-11-17 file (commit ed9f04b12): 369 tests, 4 failures.
   - 2026-10-14 file (commit 764d9ea2f): 246 tests, 5 failures. All four are there, plus a since-fixed `MembershipDecisionCreationTest` failure.

## Answers

**A. Failed-COMMIT cleanup: correct.**
- **The original COMMIT failure stays the reported exception.** `PostgresGovernanceStore.php:133-138`: `commit()` sits in try/catch, `forgetFailedCommit()` is called, then `throw $commitFailure`.
- **The cleanup cannot replace it.** `forgetFailedCommit()` (`:152-159`) catches `\Throwable` from `rollBack()`. This matters because `handleRollBackException` always rethrows (`ManagesTransactions.php:323-334`).
- **The counter behaviour is described accurately, including the residual case.**
  - `commit()` lowers the count only after `getPdo()->commit()` (`ManagesTransactions.php:205-213`).
  - When the server rejected the COMMIT, `inTransaction()` is false, so `performRollBack` (`:300-306`) makes no PDO call and the level becomes 0 (`:283`).
  - When the connection is lost, the level is reset to 0 only if `causedByLostConnection` (`:325-330`). Otherwise the `throw` skips `:283` and the level stays at 1.
  - The docblock (`:147-149`) now states exactly this.
- **A throwing 'committing' listener:** the transaction is still open, so `rollBack()` really rolls it back. That is correct.
- **No automatic retry** anywhere in the store.
- **Unchanged:** atomicity, idempotency, locking (`:113-117`), the F-R2 guard (`:109-111`) and the refusal path (`:128-132`). D-337 is untouched because `write()` and the pipeline are not in the diff.
- **Did the final edit change any code?** The diff against HEAD has exactly these code lines: the replaced ternary, the if/return, the try/catch/rethrow, and the private method with its empty catch. The earlier review cites lines 127, 128-132 and 137, which still match the current code. The `forgetFailedCommit` lines it cites (150-157) now sit 2 lines lower, consistent with only the docblock having grown. **Inference, not proof: only the comment changed.**

**B. G2: correct, and the closure-capture design is right.**
- **It terminates the intended backend.** `$pid` is `pg_backend_pid()` of `$old` (test `:82`), the connection passed to the store (`:101`). The kill goes through a separate `_killer` connection (`:84`, `:92`).
- **The kill happens in the right place.** The 'outbox' seam fires once, after all events (store `:228-230`), and nothing touches the database after `commit()` inside the work closure (`RecordingPipeline.php:69-77`).
- **RED file 01 shows level 1 on the old code, so the failure really came from COMMIT.** Had the kill surfaced in the catch branch, `handleRollBackException` would have produced level 0.
- **It proves the backend is gone before COMMIT.** It polls `pg_stat_activity` (`:93-97`) and asserts `$remaining === 0` (`:106`). If the seam never fired, `$remaining` stays `null` and `assertSame(0, null)` fails, so this also proves the seam ran.
- **The asserted exception is the lost-connection failure (`:103-104`).** `getPdo()->commit()` throws a raw PDOException, which `LostConnectionDetector` checks.
- **The counter assertion (`:107`) is meaningful:** it failed RED (level 1) and passes GREEN.
- **Same-key replay records at most once.** The test asserts Recorded and 1 row, then Replayed and still 1 row (`:114-117`).
- **It does not claim a successful COMMIT whose answer was lost.** The test docblock `:22-26`, guide 16 and PBDIGIT-399 all disclaim it.
- **Capturing `$remaining` in the closure and asserting after the call is correct, and necessary.**
  - An assertion inside the closure would throw `AssertionFailedError` inside `$work`.
  - `decide()`'s catch branch (`:122-125`) would then call an unguarded `rollBack()` on the killed connection. That throws a lost-connection PDOException which *replaces* the assertion error (the pre-existing defect, review finding 5 / PBDIGIT-409).
  - The test's `catch (\PDOException)` would then swallow it and pass the detector check, so the failed assertion would be lost.
- **New weaknesses:** none material. Polling up to 5 s adds runtime only. If the kill lands but the poll times out, the test fails loudly, which is the intended behaviour.

**C. Consistency: consistent, with minor documentary notes (Findings 1-4).**
- **The same behaviour everywhere.** The code docblock, guide 16 (the "connection was lost" bullet and the "Laravel's own reconnect" bullet), PBDIGIT-399 "The correction" and the addendum all describe the same thing: rethrow the original, swallow the rollback error, conditional reset with the residual case, no retry, and the ambiguous case not proven.
- **The reconnect claim checks out.** Guide 16 says "Laravel stops reconnecting" while the count is 1 and "reconnect works again" at 0. This matches `Connection.php:972-981` and `handleBeginTransactionException` (`ManagesTransactions.php:185-193`).
- **README rows match the files**, but a blank line splits the table (Finding 2).
- **Checksums verify**, and there are no personal paths or secrets.
- **The four Architecture failures** are referenced to historical committed evidence. The README and the addendum explicitly say no current-HEAD baseline is attached. PBDIGIT-399's acceptance line "No regression in … Architecture …: **met**" does not carry that qualification (Finding 1).

**D. Earlier findings.**
- **Finding 1:** addressed in wording (docblock `:147-149`, guide 16, PBDIGIT-399). The residual path itself is not changed, which is correct under D-350.
- **Finding 3:** addressed (`$remaining` assertion).
- **Finding 4:** addressed. Unit output is file 08, the deprecation is identified in file 13, and the baselines are cited. The HEAD-baseline gap is disclosed, not closed.
- **Finding 6:** addressed (guide 16 reconnect bullet).
- **Findings 2 and 5:** correctly left to PBDIGIT-409, which is marked `PLANNED_NOT_AUTHORISED`. Neither is implemented: there is no logging in `forgetFailedCommit`, and the catch-branch `rollBack()` at `:124` is still unguarded.

**E. Re-runs.** See Facts 1-4. All match the evidence (227/847; 2/13; 47/253). Not run: Architecture, deptrac, RED, Membership.

## Findings
1. **Low (documentation).** `docs/publicdigit/backlog/PBDIGIT-399-failed-commit-leaves-transaction-level-open.md`, "Acceptance criteria", second bullet.
   - **Evidence:** it says "No regression in … Architecture … : **met**" without the qualification the README carries. That qualification is that the "unchanged 4 failures" rests on historical committed evidence (2026-11-17 and 2026-10-14), with no current-HEAD baseline.
   - **Also:** the Architecture runs (files 06 and 11) ran on a working tree with an unrelated modification to `tests/Architecture/MembershipDecisionCreationTest.php` from another session.
   - **Recommendation:** add "(against historical committed baselines; no current-HEAD run)" to that line.
2. **Low (presentation).** `docs/publicdigit/governance/evidence/2026-11-22-pbdigit399/README.md`, the blank line between the `07-deptrac` row and the `08-…` row.
   - **Evidence:** the blank line ends the Markdown table, so rows 08-13 render as loose pipe text, not as a table.
   - **Recommendation:** remove the blank line, then regenerate `SHA256SUMS`.
3. **Info.** README, Architecture paragraph.
   - **Evidence:** it says "the first three already in" the 2026-10-14 file, but all four named failures appear there (`Phase_C25` is #5 of 5). This understates; nothing is false.
   - **Also:** the header date "2026-11-22" is that of files 01-07; files 08-13 are from 2026-11-23 (file 08's row says so).
4. **Info.** PBDIGIT-399 cites `ManagesTransactions.php:203-219`; `commit()` actually ends at line 220. The first reviewer already noted this as trivial, and it is unchanged.
5. **Info.** Evidence file 01 (RED) points at test lines 68 and 103. The G2 counter assertion is now at line 107, because the test grew after RED.
   - **Evidence:** RED predates the finding-3 assertion; the RED run counted 4 assertions.
   - **Recommendation:** none required, since it is expected for a RED taken before a test-only hardening. A README note could say RED was taken on the pre-review test.

## Remaining limitations
- **Not proven by any test:** the genuinely ambiguous case, where COMMIT succeeds on the server and the answer is lost. This is disclosed consistently.
- **The residual stuck-counter path still exists** when the rollback error is not recognised as a lost connection. It is documented and bounded to the attempt by the purge.
- **"Code unchanged by the final edit"** is inferred from line-number alignment with the first review, not from a snapshot.
- **No current-HEAD Architecture baseline exists.** I did not run Architecture or deptrac myself.

## Conclusions
- **Facts:** the fix is a minimal, Governance-Infrastructure-only change. It rethrows the original COMMIT failure, cannot be masked by the cleanup, adds no retry, and leaves F-R2, locking, atomicity and idempotency untouched. G1 and G2 pass (2/13), as do GovernancePostgres (47/253) and the Governance unit tests (227/847).
- **Conclusion:** the authorised corrections address findings 1, 3, 4 and 6 as described. Findings 2 and 5 are correctly deferred to PBDIGIT-409 and not implemented. G2's capture-then-assert design is correct, and in fact necessary given finding 5.
- **Recommendation:** the remaining notes are documentary (Findings 1-5) and none blocks acceptance. The Principal may consider acceptance. Fixing Finding 1's wording first is optional.

---

## Addendum (Session A, not the reviewer): disposition, 2026-11-23
| Finding | Disposition (authorised by the Principal 2026-11-23, "fix and save") |
|---|---|
| 1 | PBDIGIT-399's acceptance criteria now state: 4 Architecture failures on the final tree, classified from historical evidence, no current-HEAD baseline, the other session's uncommitted test change included |
| 2 | README blank line removed; `SHA256SUMS` regenerated |
| 3 | README now says all four appear in the 2026-10-14 file too, and gives the dates of files 01–07 and 08–13 |
| 4 | PBDIGIT-399 reference corrected to `ManagesTransactions.php:203-220` |
| 5 | README notes that RED (file 01) was taken on the test before G2's backend check was added |

**Principal decision, 2026-11-23:** PBDIGIT-399 **accepted** for development and test, with its limitations recorded; commits A (this package), B (the "13 contexts" note) and C (PBDIGIT-409 record) authorised; the accidental one-word change to the F-01 review restored to its committed text.
