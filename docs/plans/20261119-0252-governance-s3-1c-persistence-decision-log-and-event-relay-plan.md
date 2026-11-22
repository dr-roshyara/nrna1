# Governance S3-1c: persistence, DecisionLog and event relay (EP-01 plan)

| | |
|---|---|
| **Status** | **APPROVED — revision 3, with revision 4 clarifications (technical only, no change of scope) — for development and test only (D-335, 2026-11-19).** Design: D-332, D-333. Production, S3-1d, S3-1e, PBDIGIT-391, PBDIGIT-395 not authorised. |
| **Story** | PBDIGIT-389, step S3-1c |
| **Preconditions** | S3-1a accepted (D-295); S3-1b accepted for development and test (D-328) |
| **Parent plan** | `docs/plans/20261117-1544-governance-s3-1-offices-appointments-tenure-plan.md` (approved D-278), task S3-1c |
| **Scope of authority requested** | development and test only. Production migrations stay locked (D-288, PL-06). |

## 1. Objective (business)

Today an organisation's committees, offices, office holders and resolutions exist only in memory during a test. S3-1c makes them **a durable, ordered record per organisation**: what was recorded, when, on which basis, and up to which point the record is complete. It is the record that S3-1d (who may act) will answer from, and that Forum moderators and Newsletter editors will later depend on.

## 2. Background (verified 2026-11-19)

- **The one write path exists:** `GovernanceUnitOfWork::commit(organisation, key, fingerprint, Changes, recordingEvidence)` must store the changed aggregates, their events, the idempotency key with its fingerprint and the authority evidence **atomically**; `recall(organisation, key)` returns a stored fingerprint. Readers: `OrganRepository`, `PositionRepository`, `ResolutionRepository`, `FoundingRegistrarRepository`, `FiledDocuments`, `UnitsAsAt`.
- **The routing pattern exists** (Membership, PBDIGIT-345 task 10, D-233): a `Postgres…` adapter built per call on Platform's published `RoutedOrganisationConnection`, wrapped by a `Routed…` adapter. Another organisation, or none, is refused; nothing central or legacy is read.
- **The relay exists:** `Shared\Infrastructure\Outbox\ConnectionOutboxProcessor` relays one organisation database's `outbox_events` (claim with `FOR UPDATE SKIP LOCKED`, ISO-9 dead-letter for a wrong organisation, at-least-once, idempotent by `event_id`). Membership's C1 events use it.
- **Organisation-database migrations** live per context (Membership: `app/Contexts/Membership/Infrastructure/Database/OrganisationMigrations/`). The approval manifest (`database/migration-approvals/manifest.json`, D-288) gates production only.
- **D-216 (1):** `governanceClosedThrough` on the DecisionLog head: refuse a recording at or before the boundary; a NOWAIT closing step with a regression guard; beyond it S3-1d answers `Unknown`.
- **Not to be confused (clarification only, no scope change):** S3-1c's **DecisionLog** is D-216 / GD-12, the ordered log of every Governance recording with `governanceClosedThrough`. The Principal's brainstorming on configurable governance (PBDIGIT-395, not ratified) uses "Governance Decision Log" for formal decisions about a governance profile; that is a different, undecided concept and is **not** built here.
- **Independent review findings to satisfy here:** F-1 (no real-store concurrency yet; the commit port carries no expected version; check-then-act uniqueness for idempotency key, founding registrar, used ids, exclusive office; handlers mutate loaded objects before they may refuse); F-2 (events produced, not delivered). N-1 (two missing B-1 tests).

## 3. Decided design questions (D-332, D-333)

**Q-C1 (first). Loading stored records back into the domain.** The accepted S3-1a classes (`Organ`, `Position`, `Resolution`, `FoundingRegistrar`) can only be *created* (`establish`, `create`, `record`, `recordFromEvidence`); none can be rebuilt from storage. Persistence is impossible without one. This amends the accepted S3-1a domain again.
- **DECIDED, D-332 (option A):** one rebuild factory per aggregate from its stored facts (Membership's precedent: `Member::fromLog(…RecordedFact)`), callable only by the persistence decoder, enforced by an architecture guard like Membership's R7. Business rules are not re-run on rebuild; history is restored exactly.
- *Not chosen:* replaying the original commands (it would need past `UnitsAsAt` answers, and a rule change would rewrite history).

**Q-C2 (second). "Delivered to Audit".** There is **no Audit consumer in the code** (`app/Contexts` has no Audit context; Membership's C1 relay "completes with no listener"). F-2 as phrased cannot be proven today.
- **DECIDED, D-333 (option A):** S3-1c proves delivery **to the relay boundary**: events written to the organisation's outbox in the same transaction as the facts; the relay makes **at-least-once** delivery attempts to a registered hydrator and test receiver; the receiver processes **idempotently by `event_id`**, so a repeated delivery has no second effect; retry after a failure or restart is proven (§4 item 6). Building the Audit consumer is **PBDIGIT-391**. **S3-1c never claims delivery to Audit.**

## 4. Scope (if approved)

**In:**
1. **Organisation-database migration** `app/Contexts/Governance/Infrastructure/Database/OrganisationMigrations/…_create_governance_organisational_record.php`: tables for organs, attachments, positions, tenures, resolutions and parts, founding registrar, idempotency keys, the DecisionLog (one ordered sequence per organisation) and its head with `governanceClosedThrough`; forward-only `down()`; immutability triggers for recorded facts (as Identity's bindings).
2. **`PostgresGovernanceStore`** implementing the unit of work and the four repositories, plus **`RoutedGovernanceStore`** over `RoutedOrganisationConnection`.
3. **One transaction per command (whole operation):** every write of a command (aggregate rows, the DecisionLog entry, the outbox rows, the idempotency key with its fingerprint, the authority evidence) is in **one** database transaction; a failure at any point leaves **nothing** recorded.
4. **Concurrency (F-1):** a version per aggregate held by the store (captured at load, compared and advanced at commit, row-locked); a conflicting write → the whole commit rolls back and the command is refused as a concurrent change, nothing recorded, a retry re-evaluated. Uniqueness enforced **by the database** (idempotency key per organisation; one founding registrar; ids; one current holder of an exclusive office). Each command loads fresh objects; nothing is shared between commands.
5. **DecisionLog and `governanceClosedThrough`** (D-216 (1)): every commit appends one entry; a recording at or before the boundary is refused; the close step is NOWAIT with a regression guard.
6. **Events (F-2, D-333): the delivery model.**
   - **Persistence:** a command's outbox rows are written in the **same transaction** as its Governance changes (item 3): both or neither.
   - **Transport guarantee: at-least-once.** The relay (`ConnectionOutboxProcessor`) may attempt a delivery more than once, e.g. when the receiver processed an event but the relay crashed before marking it completed (the lease then runs out and the row is claimed again).
   - **Receiver acknowledgement:** a row is marked `completed` only after the receiver returned without error; a failure leaves it for retry (existing rules: retry after 5 minutes, dead-letter after 5 attempts, row kept).
   - **Processing guarantee: idempotent by `event_id`.** The receiver records each `event_id` it has processed and ignores a repeat, so a business effect is applied **at most once**.
   - **No exactly-once transport is claimed.**
   - **Boundary:** delivery is proven only to the registered relay receiver / test harness. **Not to Audit:** the Audit context and consumer are PBDIGIT-391 (D-333 (5)).
   - Hydrators are registered for every Governance event type (an unregistered type is dead-lettered).
7. **Interim `UnitsAsAt` adapter:** the organisation's root unit only, until Organisation S4 (ORG-03, interim, inside S3-1). **Explicit limitation:** attaching any other unit is impossible until S4; this is **not** Organisation integration.
8. **N-1:** the two missing B-1 tests.
9. **Rebuild factories (D-332)** and their guard.

**Out:** S3-1d (AuthorityCheck, `OfficeCoverageAsAt`), S3-1e (Membership wiring), any HTTP route or screen, production migration or manifest approval, the Audit consumer (PBDIGIT-391, D-333), Q-1 … Q-4, the committee-kind rule (D-298).

## 5. Task checklist (strict TDD: RED shown before each GREEN)

1. Rebuild factories (D-332): RED unit tests (rebuilt equals original, history and events intact, no rule re-run); GREEN; guard with planted violations.
2. Migration: RED schema tests on the isolated cluster (tables, keys, immutability, forward-only); GREEN.
3. Store round trip per aggregate: RED repository contract tests (the in-memory doubles' behaviour is the contract); GREEN.
4. Atomic commit: RED (failure mid-commit leaves nothing; replay applies once; another organisation's key is separate); GREEN.
5. Concurrency and the whole-operation transaction: RED forked races on the isolated cluster (two commands on one committee: one recorded, one refused; two founding registrars; two holders of one exclusive office; same key twice), and a failure injected after each write (aggregate, DecisionLog, outbox, key) leaves nothing; GREEN.
6. DecisionLog and boundary: RED (append per commit; refuse at or before the boundary; NOWAIT close); GREEN.
7. Outbox and relay (D-333): RED, then GREEN, for each of:
   1. outbox rows are written atomically with the Governance changes (a failed commit leaves neither);
   2. a successful relay attempt reaches the registered receiver;
   3. processing the same `event_id` again repeats no effect;
   4. a failure **before** the receiver processes allows a safe retry, nothing lost;
   5. a failure **after** processing but **before** the acknowledgement leads to redelivery with no duplicate effect;
   6. a relay restart loses no pending event;
   7. an event for another organisation is dead-lettered (ISO-9), never dispatched;
   8. every delivered event still carries its originating organisation.
8. Routed adapter and isolation: RED (another or no organisation refused; nothing central read); GREEN.
9. Interim `UnitsAsAt`; N-1 tests.
10. Regression: Governance unit, Architecture suite, isolated PostgreSQL suite; mutation run on the new code.
11. Guides `developer_guide/governance/10_…` onward (one per step); index; PBDIGIT-389; register; status.
12. **Git:** at the end of each completed step, Session A reports the exact staging and commit commands (explicit paths). **No commit without the Principal's explicit authorisation** for that step, unless a clearly bounded standing authorisation is granted later.

## 6. Acceptance criteria
- Every step RED → GREEN with evidence on the isolated cluster; the development database never touched.
- F-1 closed with the evidence above, including the whole-operation transaction.
- F-2 closed **as defined by D-333**: at-least-once delivery to the relay's registered receiver with idempotent processing by `event_id` (task 7, cases 1–8). **Not** delivery to Audit; **not** exactly-once transport.
- Two organisations isolated in every test that writes.
- No Laravel in the Governance Domain or Application layers (purity guards green).
- An independent re-review (fresh subagent) before you are asked to accept.

## 7. Administrator instructions
None for development and test. **For production (later, separately authorised):** the migration needs your approval entry in the manifest (D-288) and the signed baseline (PL-06); the relay must run per organisation (the existing scheduler entry used by Membership's C1 relay). These will be written when production is authorised, not before.

## 8. Risks
- Rebuild factories widen the domain's surface; mitigated by the guard.
- Version checks surface conflicts that in-memory tests never showed; that is the point of F-1.
- The interim `UnitsAsAt` (root only) means attaching other units is impossible until S4: consistent with the S3-1 plan.

## 9. Progress
- 2026-11-19: plan written (Session A); commit `1bd6fa9d5`.
- 2026-11-19: revision 2: Q-C1 = D-332, Q-C2 = D-333; whole-operation transaction; interim root-unit limitation explicit; no inferred commit authority; Audit consumer split out (PBDIGIT-391).
- 2026-11-19: **revision 4 label** (documentation only): the two implementation notes recorded at approval are named revision 4 at the Principal's request; content unchanged.
- 2026-11-19: **revision 3** (documentation only, Principal: plan not yet approved): "exactly once per `event_id`" replaced by the at-least-once transport / idempotent-processing model; relay acceptance cases 1–8. D-333 unchanged.

**Revision 4 — two technical clarifications (within D-332, D-333 and the Principal's safeguards; no change of scope, no new business rule):**
- **Durable receiver-side deduplication:** the receiver's processed-`event_id` record and the effect it protects commit in **one transaction on one connection**: both or neither; a repeated `event_id` has no second effect; this survives a crash and a restart. For organisation-scoped effects the record lives in the **organisation database**. The Shared inbox (ADR-T4) is central-only, so it is not used where it would break that atomicity. S3-1c's receiver is a test harness (proven, cases 3–5); the production receiver is PBDIGIT-391, which must follow this rule;
- **Fresh store per command:** the store is isolated to one command execution (bound `scoped`: one per request or job, never a shared singleton); versions are captured at load, checked and advanced at commit under database protection; no loaded aggregate or version survives into the next command;
- "preserve invariants on rebuild" means **structural** consistency of the stored history (well-formed, ordered, one organisation, existing references); a rebuild never re-runs business rules or asks other contexts (D-332).

- 2026-11-19: **task 1 done** (rebuild factories, D-332; guide `10`). RED 12 → GREEN; reconstitution 29 tests; guard 8 (no initial RED, recorded); Governance 183; Architecture 395 (4 known).
- 2026-11-19: **tasks 2–4 done** (migration, store round trips, atomic commit; guide `11`). RED 9 → GREEN 9; Platform + Governance PostgreSQL 143 OK; Architecture 395 (4 known). No central copy of the tables (D-160, D-233), so no parity migration.
- 2026-11-19: **tasks 5 and 8 done** (concurrency and uniqueness on the database, routed store, scoped wiring; guide `12`). RED 2: 5/6 real failures (an outdated write accepted, 4 holders of one exclusive office, 4 committees of one id, two crashes) → GREEN 6/6 in 3 runs; Governance PostgreSQL 19; Architecture 395 (4 known).
- 2026-11-19: **task 6 done** (DecisionLog, head first in every commit, governanceClosedThrough with NOWAIT and regression guard; guide `13`). RED 9 → GREEN 9; Governance PostgreSQL 28; Architecture 395 (4 known). The closer is not wired to a consumer (S3-1d).
- 2026-11-19: **task 7 done** (hydrators registered, published GovernanceFactRecorded, relay cases 1–8; guide `14`). RED (rows set aside as unregistered) → GREEN; Governance PostgreSQL 35.
- 2026-11-19: **items 7–8 done** (interim root-unit UnitsAsAt with Organisation's published RootUnitIdentity, D-280; N-1 tests; guide `15`). **Deviation, recorded:** D-280's "refuse days before registration" is not implemented: no Day ↔ calendar mapping exists (PL-13, blocked by S4); Principal decision requested. **Decided 2026-11-19: D-336 (PL-13, option A): deferred to Organisation S4, which must implement and verify it; not a waiver.**
- 2026-11-19: **tasks 9–10 done** (verification). Full isolated cluster 664 OK; Governance unit 213 OK; Architecture 395 (only the 4 known Election failures); deptrac 0 violations; PHPStan greenfield scope 28 errors, all in untouched Election/Adjudication files (Governance is outside that scope; level max on the new decoder reported, not gated); mutation Domain + Application 818 / 790 killed, new survivors: 1 killed after (ConcurrentChange message), 2 equivalent (`Resolution` null-safe on asserted parts); `scripts/verify.sh` all gates passed. Evidence folder `docs/publicdigit/governance/evidence/2026-11-19-pbdigit389-s3-1c/`. **S3-1c implemented and tested; awaiting independent review and Principal acceptance.**

## 10. Next actions
Principal approves (or amends) this plan **revision 3** and authorises S3-1c for development and test.

## Traceability
D-216, D-233, D-278, D-288, D-295, D-297, D-298, D-328, D-332, D-333 · PBDIGIT-391 · independent review F-1, F-2, N-1 · PBDIGIT-345 task 9b / 10 (routing and relay precedent) · Membership `Member::fromLog` (rebuild precedent).

---

## Amendment 1 (F-01): decisions taken under the organisation's lock — ~~PROPOSED — NOT APPROVED BY THE PRINCIPAL~~ **APPROVED by the Principal (D-337): option A2, plus the business rule Option A (A1.9)**

*(Written 2026-11-19 by Session A from the independent review `docs/publicdigit/architecture/reviews/2026-11-19-governance-s3-1c-independent-review.md`, finding F-01. The approved plan above is unchanged. Nothing below is authorised until the Principal approves it.)*

### A1.1 Finding and business consequence
F-01 (MAJOR): a command that only **reads** a committee to decide is not protected against a concurrent change to that committee. Reproduced on the throwaway cluster: an office recorded on day 40 in a committee ended on day 30; a committee ended while a concurrently created office stays open (**D-145 broken**), and a holder appointed to it later. Same shape by inspection for StartTenure and RecordResolution (D-12: the deciding organ is active on the decision date). S3-1d's AuthorityCheck would answer from such records.

### A1.2 Root cause (from the source)
- `RecordingPipeline::run` (`app/Contexts/Governance/Application/Organisational/RecordingPipeline.php`, `run`: `$decide()` at line 19 of the method body, `commit()` at line 30) runs **every read of the decision outside any database transaction**: `recall` → authority check → `$decide()` (all `findOrgan` / `findPosition` / `positionsOfOrgan` / `findResolution` calls of the handlers happen here) → `commit()`.
- `PostgresGovernanceStore::write` (`:110`) opens the transaction only at commit and locks the DecisionLog head there (`:115–119`); `claim` (`:180`) version-checks only the aggregates **written**.
- Affected decision paths (derived from the handlers): `CreatePositionHandler` (reads the organ, writes the position); `StartTenureHandler` (reads the position and its organ, writes the position); `RecordResolutionHandler` (reads the organ, writes the resolution); `EndOrganHandler` and `DetachUnitHandler` (both via `OrganEndEffect::changes` → `positionsOfOrgan`: the office set is read, a newly created office is missed). **`DetachUnitHandler` is a fifth path found by inspection** (detaching the last unit ends the committee through the same effect).
- Therefore **no lock taken inside `commit()` can protect the reads**: the decision was already made on a snapshot. A `SELECT … FOR UPDATE` added at commit would not fix F-01.

### A1.3 Options
| | A1: lock each read committee row | **A2: lock the organisation's DecisionLog head before deciding** | B: track read dependencies |
|---|---|---|---|
| What | the decision runs inside the transaction; every `findOrgan` (and the organ behind a position) takes `FOR UPDATE` | the decision runs inside the transaction; the **head row is locked first**, then the decision reads and writes | the store records the version of every aggregate read; commit compare-and-sets them all |
| Port change | yes: a "decide inside a transaction" operation on `GovernanceUnitOfWork` | **yes, the same, and nothing else** | yes: read sets carried to commit for every repository call |
| Lock order | new rules needed (StartTenure reads position → organ, EndOrgan organ → positions: a deadlock unless "organ first" is enforced everywhere) | **unchanged: head first, as today**; one lock per organisation | head at commit as today |
| Covers missed new rows (Race 2) | only if the office set is also locked (predicate/gap): row locks alone do not stop an INSERT of a new office | **yes**: every Governance command of the organisation, including CreatePosition, waits for the head | **no** without predicate tracking: a newly inserted office is not in any read set |
| Concurrency | per committee | **per organisation** (Governance acts are rare officer acts; commits are already serialised by the head today) | per aggregate |
| Size | medium, error-prone ordering | **smallest** | largest |

**Recommendation: A2** (a form of the Principal's Option A, targeted at the one lock every command already takes). A1 does not close Race 2 without locking the office *set*, and needs a new lock-order rule; B cannot see newly inserted rows. A2 closes all five paths with one rule and keeps the existing lock order.

### A1.4 Proposed semantics (A2)
1. **Port** (`Ports/GovernanceUnitOfWork`): add `decide(TenantId $organisation, \Closure $work): mixed`: runs `$work` inside ONE database transaction on the organisation's connection, **after** locking that organisation's DecisionLog head (`INSERT … ON CONFLICT DO NOTHING` + `SELECT … FOR UPDATE`); `commit()` called inside it joins that transaction and does not lock the head again. The in-memory double runs `$work` directly.
2. **Pipeline** (`RecordingPipeline::run`): `recall` and the **authority check stay outside** (no lock is held while another context answers); then `decide(organisation, fn () => [$decide(), commit])`: the decision's reads happen **under the lock**, the commit in the same transaction. Inside, `recall` is checked again (a concurrent same-key commit is then a replay, not a race).
3. **Store** (`PostgresGovernanceStore`, `RoutedGovernanceStore`): implement `decide`; `write` uses the already-held head when called inside it. Version compare-and-set and the unique keys **stay** (defence in depth; they still catch any path outside `decide`).
4. **Failure, rollback, retry:** a refusal or rule violation inside `decide` rolls the transaction back (nothing written); `ConcurrentChange` still maps to `concurrent_change`; a retry re-runs the whole decision under the lock. No external call happens while the lock is held.
5. **Lock ordering:** head first, then rows (unchanged); one head per organisation; no command takes two heads (routing is per organisation) → no new deadlock path.
6. **Organisation routing and isolation:** unchanged (the routed store still asks `RoutedOrganisationConnection` on every call; the head row is the routed organisation's).

### A1.5 RED → GREEN → REFACTOR
1. **RED (PostgreSQL, deterministic interleaving, two full handler executions, two independent stores):** the reviewer's probes become permanent tests, plus the missing pairs. A test seam on the store (as `$afterWrite`) pauses command 1 **after its decision reads and before commit** while command 2 runs; with A2, command 2 must **wait** (proven with a second connection and `lock_timeout`, or a forked child), so each test also has a forked variant:
   - T1 CreatePosition vs EndOrgan (CreatePosition first): no office in an ended committee;
   - T2 EndOrgan vs CreatePosition (EndOrgan first): every office of an ended committee is abolished (D-145);
   - T3 StartTenure vs EndOrgan: no holder in an ended committee's office after its end;
   - T4 RecordResolution vs EndOrgan: no resolution by an organ not active on its decision date (D-12);
   - T5 DetachUnit (last unit) vs CreatePosition: as T2.
   Each asserts: the invalid outcome is not committed; the other command gets the correct outcome (recorded, or refused with the domain reason such as `organ_not_active` / `organ_ended`, never an error); nothing partial remains (row counts); the final state satisfies D-145 / G-I1 / D-12 (reloaded through a fresh store). Expected RED: today T1–T5 commit the invalid outcome.
2. **Unit RED:** `RecordingPipelineTest`: the decision runs inside `decide`; recall is re-checked inside; the authority port is asked outside; a refusal inside writes nothing.
3. **GREEN:** port method, pipeline, store, in-memory double, routed store.
4. **REFACTOR:** remove the duplicate head lock path; keep CAS.
5. **Regression:** all Governance unit, Governance PostgreSQL (incl. the existing race tests), Architecture, full isolated cluster; mutation on Domain + Application.

### A1.6 Acceptance criteria
T1–T5 fail before and pass after, forked variants included; existing tests unchanged and green; no change to any business rule or decision; guide `governance/16` (the decision transaction) and an update to guide `12`; PBDIGIT-389 updated; **a fresh independent re-review** reproduces T1–T5 and the reviewer's original probes on the throwaway cluster before acceptance is requested.

### A1.7 Non-goals (stay visible, not in this amendment)
F-02, F-03, F-04, F-05, EG-1, EG-2 of the review; PBDIGIT-397; S3-1d; S3-1e; PBDIGIT-391; Organisation S4; D-336 (the deferred date refusal). No new product or constitutional rule.

### A1.8 Open question for the Principal
**A2 (lock the organisation's head before deciding) versus A1 (lock only the committee rows read).** A2 serialises all Governance commands of one organisation while one decides (Governance acts are officer acts; commits are already serialised today). A1 allows parallel work on different committees but does not stop a concurrently *inserted* office without extra locking, and needs a new lock-order rule. Recommended: **A2**.

### A1.9 Approval and the added business rule (2026-11-19/20, D-337)
- **A2 approved** as proposed in A1.4 (text above unchanged).
- **Found while verifying (before any code):** without any race, an office could be created in a committee whose end was already recorded, dated before the end; it was never abolished (D-145) and could get a holder. A2 cannot decide that; **the Principal decided Option A:** once the end is recorded, no new office or term in that committee, whatever its date; refused, never recorded-and-closed.
- Option A is enforced in the domain: `Organ::requireNoRecordedEnd()` (refusal `organ_ended`), called by `Position::create` and on the term path in `StartTenureHandler`, after the existing checks (so `organ_not_active` and `position_abolished` keep their meaning).

### A1.10 Implementation progress (2026-11-20)
- Tests first: BR-A1 … BR-A6 (`LateRecordingAfterOrganEndTest`) RED 4 → GREEN; pipeline order (`DecisionTransactionPipelineTest`) RED 4 → GREEN; races T1, T1p (probe P1), T2 (probe P2), T3, T4, T5 and the cross-organisation case (`PostgresDecisionTransactionRaceTest`, forked processes) **RED 6/7** (command 2 never waited; both commands recorded) → GREEN 7/7, three runs.
- Test seam added before the RED: the store's `before-writes` stage (a hook only).
- Regression: Governance unit 224, Governance PostgreSQL 42, full isolated cluster 671, Architecture 395 (4 known Election failures), deptrac 0, verify.sh passed; mutation Domain + Application 826 / 799 killed, **no new survivor**. Evidence `docs/publicdigit/governance/evidence/2026-11-20-pbdigit389-f01/`; guide `governance/16`.
- **Not committed** (Principal: no commit without separate approval). **Independent re-review pending.** S3-1c not accepted.

### A1.11 Re-review follow-ups (2026-11-20/21; F-01 re-review F-R1 … F-R7)
- **F-R1** (other_organisation keeps precedence over D-337) and **F-R2** (`decide()` refuses inside an open transaction): RED → GREEN.
- **F-R6** (READ COMMITTED applied per decision transaction) and **F-R7** (T3 asserts `position_abolished`): tests passed at once (behaviour existed); both shown sensitive by temporary mutants, reverted (checksums identical).
- **F-R4: D-339, option 3.** `InterimRootUnitsAsAt` uses Platform's `current()` only, no registry read inside the lock: RED 9 of 11 → GREEN 10 (one older refusal test replaced by its stricter F-R4 form). A1.4(4) "no external call inside the lock" now holds without exception.
- **F-R3** as designed (A1.9); **F-R5** recorded follow-up (`commit()` outside `decide()` is used only by tests).
- Regression (2026-11-21): Governance unit 227, Governance PostgreSQL 45, Architecture 395 (4 known Election failures), deptrac 0.
- **Not committed.** A fresh read-only independent re-review is authorised (D-339). S3-1c not accepted.

### A1.12 Acceptance (2026-11-21, D-340)
- **S3-1c ACCEPTED for development and test** (D-340). Implementation commit `cad0a001c`. Independent re-review `F01_FOLLOWUPS_CLOSED_WITH_NON_BLOCKING_NOTES` (`docs/publicdigit/architecture/reviews/2026-11-21-governance-s3-1c-f01-follow-ups-independent-re-review.md`).
- **Not:** production readiness, migrations or deployment; S3-1d and S3-1e stay unauthorised.
- **Follow-ups:** PBDIGIT-399 (failed COMMIT leaves the transaction level open); `FiledDocuments` production adapter must do no I/O inside the lock.
