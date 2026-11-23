# PBDIGIT-399: a failed database COMMIT leaves Governance's transaction level open for the rest of that request or job attempt

**Status:** **DONE: ACCEPTED by the Principal 2026-11-23 for development and test** (with the limitations below), committed together with this text. Implemented and tested 2026-11-22 (D-350); independent review `PBDIGIT399_READY_WITH_NON_BLOCKING_NOTES` (`docs/publicdigit/architecture/reviews/2026-11-23-pbdigit399-independent-review.md`); review corrections 2026-11-23; final review `PBDIGIT399_FINAL_READY_WITH_NON_BLOCKING_NOTES` (`docs/publicdigit/architecture/reviews/2026-11-23-pbdigit399-final-independent-review.md`). Not production readiness. Follow-up PBDIGIT-409 (not authorised).
**Found by:** independent re-review of the S3-1c F-01 follow-ups, finding 1 (`docs/publicdigit/architecture/reviews/2026-11-21-governance-s3-1c-f01-follow-ups-independent-re-review.md`); narrowed by Session A's read-only investigation (2026-11-21/22).

## What happens
- `PostgresGovernanceStore::decide()` manages its transaction by hand, with `commit()` outside its try/catch.
- **Laravel 12.72.0** lowers its transaction counter only after `PDO::commit()` succeeds (`vendor/laravel/framework/src/Illuminate/Database/Concerns/ManagesTransactions.php:203-220`). After a failed COMMIT the counter stays at 1. **Demonstrated** by the RED runs of G1 and G2 (below).
- For the rest of that request or job attempt, every later `decide()` is refused by the F-R2 guard, and Laravel stops reconnecting automatically after a lost connection (`Connection::handleQueryException`).
- The organisation connection is purged when the attempt ends (`OrganisationConnectionFactory::establish` and `release`), so the next request or job starts clean. **No worker stays stuck until a restart.**
- **Membership is not exposed:** every Membership write path uses Laravel's `transaction()` helper, which resets the counter on a failed commit (`ManagesTransactions.php:232-251`). This is a code-reading finding; no Membership test was run.

## Business consequence
- **Integrity: no evidence of an effect.** A rejected or lost-before-COMMIT decision records nothing (G1, G2), and the primary key prevents a second recording of one request key. The request key and fingerprint (`gov_recordings`, primary key `(organisation_id, idempotency_key)`) are stored in the same transaction as the decision facts, the DecisionLog entry and the outbox rows. A replay with the same key settles an uncertain outcome.
- **Availability:** affected only within the failing attempt.
- The correction is a **reliability improvement**, not the repair of a demonstrated wrong record.

## The correction (D-350)
- After a failed COMMIT, `decide()` calls `forgetFailedCommit()` (a `rollBack()` whose own failure is swallowed) and **rethrows the original COMMIT failure**. **Limit (review finding 1):** after a lost connection Laravel resets the count only when it recognises the error as a lost connection; otherwise it can stay at 1 until the purge at the end of the attempt (unchanged by D-350). No retry. Atomicity, idempotency, F-R2, locking and D-337 are unchanged. Governance only; no Membership, Platform or schema change.

## Tests (`tests/Feature/Contexts/Governance/Organisational/PostgresCommitFailureTest.php`, isolated PostgreSQL cluster)
| Test | What it does | What it proves | RED → GREEN |
|---|---|---|---|
| G1 | a test-only deferred constraint trigger makes the database **reject** the COMMIT | the original failure is rethrown; transaction level 0; nothing of the rejected decision remains; the key is not recorded; the same connection decides again | RED (level 1) → GREEN |
| G2 | the backend is terminated at the store's last write seam (`outbox`), **before COMMIT is sent** | the killed backend is gone before COMMIT (asserted since 2026-11-23, review finding 3); the lost-connection failure is rethrown; the old connection's level is 0; a replay with the same key on a fresh connection records once, and a further retry replays | RED (level 1) → GREEN; stable in 3 runs |
| G3 | — | a successful commit followed by a replay: already covered by `PostgresGovernanceStoreTest::test_a_replay_is_recognised_and_writes_nothing` and `PostgresGovernanceConcurrencyTest:191` | no new test |

**Not proven by any test:** the genuinely ambiguous case, where PostgreSQL commits and the answer is lost. **G2 does not reproduce it:** its backend dies before COMMIT is sent, so its outcome is a known rollback. In the ambiguous case the request-key replay is still the designed answer, but that is not demonstrated here.

## Acceptance criteria
- G1 and G2 RED, then GREEN: **met** (evidence `docs/publicdigit/governance/evidence/2026-11-22-pbdigit399/`).
- No regression in Governance unit (227), Governance PostgreSQL (47) and deptrac (0 violations): **met**. **Architecture:** 395 tests on the final working tree with **4 failures**, classified as pre-existing from historical committed evidence (2026-10-14, 2026-11-17); **no baseline run on current HEAD**; the runs also included another session's uncommitted change to `tests/Architecture/MembershipDecisionCreationTest.php`.
- Guide `developer_guide/governance/16_…` updated: **met**.
- Independent review: **done** (verdict `PBDIGIT399_READY_WITH_NON_BLOCKING_NOTES`); findings 1, 3, 4, 6 addressed in wording, test or evidence; findings 2, 5 → **PBDIGIT-409** (not authorised).
- Final independent review of the corrected tree: **done** (`PBDIGIT399_FINAL_READY_WITH_NON_BLOCKING_NOTES`; documentary notes applied 2026-11-23).
- Principal acceptance: **given 2026-11-23** (for development and test, limitations recorded).

## Accepted limitations
- Not proven by any test: a COMMIT that succeeds in the database whose answer is lost (G2 covers only a connection lost **before** COMMIT is sent).
- Residual: after a lost connection whose error Laravel does not recognise, the transaction count can stay at 1 until the connection is purged at the end of the request or job attempt.
- The four Architecture failures are classified from historical evidence; no current-HEAD baseline.
- Both reviews were by the same model family as the implementer (not human or external review).

**Traceability:** D-340 (2) · **D-350** · D-337 · F-R2 · PBDIGIT-389 · PBDIGIT-409 · evidence files 01–13.
