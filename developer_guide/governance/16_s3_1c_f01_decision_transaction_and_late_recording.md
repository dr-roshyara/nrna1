# 16. S3-1c F-01: the decision transaction (A2) and no late office or term (Option A)

**Purpose (business).** Two officers of one party recording at the same moment ("create the office of Treasurer" and "end the Finance Committee") must never leave an office alive in a committee that has ended. And once a committee's end is on record, nobody may add an office or appointment to it afterwards, not even with an earlier date. The independent review found the first problem (F-01); verifying the fix found the second. The Principal decided both (D-337).

## Two protections, two causes
| Cause | Protection | Where |
|---|---|---|
| a decision based on state that changes before the commit (a race) | **A2:** decide and commit in ONE transaction that first locks the organisation's DecisionLog head | `GovernanceUnitOfWork::decide`, `RecordingPipeline::run`, `PostgresGovernanceStore::decide` |
| a late act recorded after the committee's end (no race) | **Option A:** refused with `organ_ended`, whatever its date | `Organ::requireNoRecordedEnd()`, called by `Position::create` and `StartTenureHandler` |

## The order of a Governance command (A2)
```
recall(key)               outside: a known key answers at once (replay / key reused)
authority check           outside: no lock is held while another context answers
decide(organisation, …)   ONE transaction:
   lock the organisation's DecisionLog head (INSERT … ON CONFLICT DO NOTHING; SELECT … FOR UPDATE)
   recall(key) again      a same-key command may have won meanwhile → replay / key reused
   the handler's reads and the domain decision   (they see the latest committed state)
   commit(...)            joins the transaction; the head is read, not locked again
commit or roll back       commit only after a successful commit(); a refusal, a violation or an exception rolls back
```
- **Isolation:** `SET TRANSACTION ISOLATION LEVEL READ COMMITTED` for this transaction only. Each statement after the lock sees everything committed before it. Nothing global changed.
- **Lock order:** the head first, always. The closer locks only the head (NOWAIT); the relay locks only outbox rows (SKIP LOCKED). No inversion.
- **Defence in depth:** version compare-and-set and the unique keys (guide `12`) stay. A lost race still answers `concurrent_change`, and a retry re-runs the whole decision under the lock.
- **Trade-off:** while one Governance command of an organisation decides and commits, that organisation's other Governance commands **wait** (different committees included). Other organisations never wait (`test_the_lock_does_not_cross_organisations`).
- **Inside the lock:** only Governance reads, the domain decision and Governance writes. The interim root-unit `UnitsAsAt` (Establish, Attach) reads **no registry** (D-339, F-R4 option 3): it compares the asked organisation with Platform's `RoutedOrganisation::current()` and derives the root unit in process. Eligibility was checked when the request or job was routed (§8.2). `FiledDocuments` has no production adapter yet; when it gets one, it must not do I/O inside the lock either.
- **Future S3-1d risk (not built):** when the authority port is answered from Governance's own terms, an answer given outside the lock could race with a concurrent change of that term. It must be designed in S3-1d.

## The port
```php
/** @template T @param \Closure(): T $work @return T */
public function decide(TenantId $organisation, \Closure $work): mixed;
```
Never nested, and **never inside a caller's open transaction** (F-R2: `LogicException`; it would otherwise become a savepoint, a "recorded" the caller could still roll back). The in-memory double runs `$work` directly (no lock: it is not evidence of PostgreSQL behaviour).

## Option A in the domain
```php
// Organ
public function requireNoRecordedEnd(): void {
    if ($this->endedOn !== null) { throw new GovernanceRuleViolation(Violation::OrganEnded); }
}
// Position::create: after "active on the date" AND "unit scope of this organisation" (F-R1: organ_not_active and
// other_organisation keep precedence)
$organ->requireNoRecordedEnd();
// StartTenureHandler: after Position::startTenure (position_abolished stays for an abolished office)
$organ->requireNoRecordedEnd();
```
Refused acts record nothing: no aggregate, no recording, no DecisionLog entry, no event. Nothing already recorded is changed, and there is no automatic correction.

## Testing
```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Application/Organisational/LateRecordingAfterOrganEndTest.php
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Application/Organisational/DecisionTransactionPipelineTest.php
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance/Organisational/PostgresDecisionTransactionRaceTest.php
```
**How the race tests work:**
- Command 1 runs through its real handler and pauses at the store seam `before-writes`, after its decision reads.
- Meanwhile command 2 runs through its real handler in a **forked process** with **its own connection** and store.
- The test records whether command 2 waited on a lock (`pg_stat_activity.wait_event_type = 'Lock'`) and had not finished during the 1-second pause.
- Then both complete, and the final state is reloaded through a fresh store.

The child never touches the parent's inherited connection and ends with SIGKILL.

| Race | Old code (RED) | Now (GREEN) |
|---|---|---|
| T1 office (day 20) vs end (30) | both recorded, office left open | end waits, then abolishes the office (D-145) |
| T1p office (40) vs end (30), probe P1 | both recorded: office in an ended committee | end waits, refused `later_fact_recorded` (D-304) |
| T2 end (30) vs office (20), probe P2 | both recorded, office left open | office waits, refused `organ_ended` (Option A) |
| T3 end vs term (25) | end lost with `concurrent_change` (version check) | term waits, refused; no holder after the end |
| T4 end (30) vs resolution (40) | both recorded: D-12 broken | resolution waits, refused `organ_not_active` |
| T5 last-unit detach vs office (20) | both recorded | office waits, refused `organ_ended` |
| other organisation | never waits | never waits |

Evidence (2026-11-20):
- **BR-A:** RED 4 → GREEN 6 (BR-A1 and BR-A6 hold existing behaviour).
- **Pipeline:** RED 4 → GREEN 5.
- **Races:** RED 6 of 7 → GREEN 7 of 7, in 3 runs.
- **Regression:**
  - Governance unit 224;
  - Governance PostgreSQL 42;
  - full isolated cluster 671;
  - Architecture 395 (4 known Election failures);
  - deptrac 0;
  - verify.sh passed;
  - mutation 826 / 799 killed, no new survivor.

Evidence is in `docs/publicdigit/governance/evidence/2026-11-20-pbdigit389-f01/`.

## Re-review follow-ups (2026-11-20, Principal decisions on F-R1 … F-R7)
- **F-R1** fixed: the D-337 check moved after the other-organisation check (`PositionTest::test_f_r1_…`, RED → GREEN).
- **F-R2** fixed: `decide()` refuses inside an open transaction (`test_f_r2_…`, RED → GREEN).
- **F-R6** covered: `test_f_r6_the_decision_transaction_is_read_committed_even_under_a_repeatable_read_session_default` (runtime `SHOW transaction_isolation` inside `decide`) and `test_f_r6_a_waiting_command_with_a_repeatable_read_session_default_still_sees_the_winners_commit`. They passed at once (the setting existed). **Both fail when the setting is removed** (mutant, reverted).
- **F-R7** covered: T3 asserts `position_abolished`. It passed at once; it fails when the term path checks the end first (mutant, reverted).
- **F-R3** as designed (A1.9); **F-R5** a recorded follow-up (`commit()` outside `decide()` is used only by tests).
- **F-R4 fixed (D-339, option 3):** `InterimRootUnitsAsAt` uses `current()` only. `InterimRootUnitsAsAtTest`'s routing double **throws if the registry is asked** (RED 9 of 11 → GREEN). The contract test answers each organisation as in an operation routed to it (every real operation has one routed organisation). The id comparison stays exact, as in `ContainerRoutedOrganisation`.

```php
// InterimRootUnitsAsAt::asAt
if ($this->routed->current()?->value() !== $organisation->value()) {
    throw new NotTheRoutedOrganisation('Units are answered only for the organisation this operation is routed to.');
}
```
**Administrator note:** none. No configuration, migration or deployment step; a registry status change (e.g. `migration-failed`) still stops the next request or job at routing.

## When COMMIT itself fails (PBDIGIT-399, D-350)
**Why it needs handling.** Laravel 12's manual `commit()` lowers its transaction count only after `PDO::commit()` succeeds. Without cleanup, a failed COMMIT leaves the count at 1. For the rest of that request or job attempt, the F-R2 guard refuses every later `decide()`, and Laravel stops reconnecting after a lost connection. The connection is purged when the attempt ends, so this never outlives the attempt.

```php
// PostgresGovernanceStore::decide, after $work
if (!$committed) { $this->db->rollBack(); return $result; }
try {
    $this->db->commit();
} catch (\Throwable $commitFailure) {
    $this->forgetFailedCommit();   // rollBack(); its own failure is swallowed
    throw $commitFailure;          // the caller sees the real COMMIT failure
}
```
- **The database rejected the COMMIT** (for example a deferred constraint): the server has already rolled back, so `rollBack()` makes no PDO call and only resets Laravel's count. The outcome is known: nothing recorded.
- **The connection was lost:** `rollBack()` throws. Laravel resets the count to 0 **only when it recognises that error as a lost connection** (`LostConnectionDetector`, `ManagesTransactions::handleRollBackException`). An unrecognised message (for example a translated server message) leaves the count at 1 until the connection is purged at the end of the request or job attempt. That residual case is not fixed by D-350. The rollback's exception is swallowed so it cannot replace the COMMIT failure. Whether a COMMIT that was already sent reached the database is **unknown**, and nothing here assumes either answer.
- **Laravel's own reconnect works again** once the count is 0: a later query or `beginTransaction()` on the same connection reconnects automatically (framework default, `Connection::handleQueryException`, `handleBeginTransactionException`). That is not a retry of the decision.
- **No automatic retry of the decision.** The caller (request or job) fails; a retry with the **same request key** on a fresh connection either replays the recorded decision or records it once (primary key `(organisation_id, idempotency_key)`).

**Tests** (`PostgresCommitFailureTest`):
- **G1** proves the rejected-COMMIT case.
- **G2** proves a connection lost **before** COMMIT is sent (a known rollback; it asserts the killed backend is gone before COMMIT), and a single recording on replay.
- **Not proven:** a successful COMMIT whose answer is lost.

```bash
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance/Organisational/PostgresCommitFailureTest.php
```
Membership is not affected: its writes use Laravel's `transaction()` helper, which already handles a failed commit.

## Pitfalls
- Never read Governance state for a decision outside `decide()`; never call another context inside it.
- Never take a Governance row lock before the head.
- Don't "repair" a late office by recording and closing it: D-337 refuses it.

**Traceability:** independent review F-01 · Amendment 1, D-337 · D-145, D-304, D-12, G-I1, D-216 · guides `12`, `13` · PBDIGIT-389.
