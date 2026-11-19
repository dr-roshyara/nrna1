# Governance S3-1c: persistence, DecisionLog and event relay (EP-01 plan)

| | |
|---|---|
| **Status** | **PROPOSED, awaiting Principal approval.** No S3-1c code is authorised. |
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
- **Independent review findings to satisfy here:** F-1 (no real-store concurrency yet; the commit port carries no expected version; check-then-act uniqueness for idempotency key, founding registrar, used ids, exclusive office; handlers mutate loaded objects before they may refuse); F-2 (events produced, not delivered). N-1 (two missing B-1 tests).

## 3. Two findings that need a Principal answer (asked one at a time)

**Q-C1 (first). Loading stored records back into the domain.** The accepted S3-1a classes (`Organ`, `Position`, `Resolution`, `FoundingRegistrar`) can only be *created* (`establish`, `create`, `record`, `recordFromEvidence`); none can be rebuilt from storage. Persistence is impossible without one. This amends the accepted S3-1a domain again.
- **A (recommended):** add one rebuild factory per aggregate from its stored facts (Membership's precedent: `Member::fromLog(…RecordedFact)`), callable only by the persistence decoder, enforced by an architecture guard like Membership's R7. Business rules are not re-run on rebuild; history is restored exactly.
- **B:** rebuild by replaying the original commands through the domain. Rejected by me: it would need Organisation's `UnitsAsAt` answer as it was on each past day, and a rule change would rewrite history.

**Q-C2 (second). "Delivered to Audit".** There is **no Audit consumer in the code** (`app/Contexts` has no Audit context; Membership's C1 relay "completes with no listener"). F-2 as phrased cannot be proven today.
- **A (recommended):** S3-1c proves delivery **to the relay boundary**: events written to the organisation's outbox in the same transaction as the facts; the relay dispatches each one exactly once per `event_id` to a registered hydrator; a test listener receives them; restart and crash re-delivery proven. Building the Audit consumer becomes its own backlog item.
- **B:** build a minimal Audit consumer inside S3-1c (a new bounded context). Larger, and outside the S3-1 plan.

## 4. Scope (if approved)

**In:**
1. **Organisation-database migration** `app/Contexts/Governance/Infrastructure/Database/OrganisationMigrations/…_create_governance_organisational_record.php`: tables for organs, attachments, positions, tenures, resolutions and parts, founding registrar, idempotency keys, the DecisionLog (one ordered sequence per organisation) and its head with `governanceClosedThrough`; forward-only `down()`; immutability triggers for recorded facts (as Identity's bindings).
2. **`PostgresGovernanceStore`** implementing the unit of work and the four repositories, plus **`RoutedGovernanceStore`** over `RoutedOrganisationConnection`.
3. **Concurrency (F-1):** a version per aggregate held by the store (captured at load, compared and advanced at commit, row-locked); a conflicting write → the whole commit rolls back and the command is refused as a concurrent change, nothing recorded, a retry re-evaluated. Uniqueness enforced **by the database** (idempotency key per organisation; one founding registrar; ids; one current holder of an exclusive office). Each command loads fresh objects; nothing is shared between commands.
4. **DecisionLog and `governanceClosedThrough`** (D-216 (1)): every commit appends one entry; a recording at or before the boundary is refused; the close step is NOWAIT with a regression guard.
5. **Events (F-2, per Q-C2):** outbox rows in the same transaction; hydrators registered for every Governance event; relay proof.
6. **Interim `UnitsAsAt` adapter:** the organisation's root unit only, until Organisation S4 (ORG-03, interim, inside S3-1).
7. **N-1:** the two missing B-1 tests.
8. **Rebuild factories per Q-C1** and their guard.

**Out:** S3-1d (AuthorityCheck, `OfficeCoverageAsAt`), S3-1e (Membership wiring), any HTTP route or screen, production migration or manifest approval, the Audit consumer (unless Q-C2 = B), Q-1 … Q-4, the committee-kind rule (D-298).

## 5. Task checklist (strict TDD: RED shown before each GREEN)

1. Rebuild factories (Q-C1): RED unit tests (rebuilt equals original, history and events intact, no rule re-run); GREEN; guard with planted violations.
2. Migration: RED schema tests on the isolated cluster (tables, keys, immutability, forward-only); GREEN.
3. Store round trip per aggregate: RED repository contract tests (the in-memory doubles' behaviour is the contract); GREEN.
4. Atomic commit: RED (failure mid-commit leaves nothing; replay applies once; another organisation's key is separate); GREEN.
5. Concurrency: RED forked races on the isolated cluster (two commands on one committee: one recorded, one refused; two founding registrars; two holders of one exclusive office; same key twice); GREEN.
6. DecisionLog and boundary: RED (append per commit; refuse at or before the boundary; NOWAIT close); GREEN.
7. Outbox and relay: RED (row in the same transaction; dispatched once; re-delivered after a crash; wrong organisation dead-lettered); GREEN.
8. Routed adapter and isolation: RED (another or no organisation refused; nothing central read); GREEN.
9. Interim `UnitsAsAt`; N-1 tests.
10. Regression: Governance unit, Architecture suite, isolated PostgreSQL suite; mutation run on the new code.
11. Guides `developer_guide/governance/10_…` onward (one per step); index; PBDIGIT-389; register; status.
12. One commit per completed step (explicit paths), with your standing commit authorisation for this slice.

## 6. Acceptance criteria
- Every step RED → GREEN with evidence on the isolated cluster; the development database never touched.
- F-1 and F-2 closed with the evidence above (F-2 as defined by Q-C2).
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
- 2026-11-19: plan written (Session A). Awaiting approval and Q-C1, Q-C2.

## 10. Next actions
Principal answers Q-C1, then Q-C2, then approves (or amends) this plan.

## Traceability
D-216, D-233, D-278, D-288, D-295, D-297, D-298, D-328 · independent review F-1, F-2, N-1 · PBDIGIT-345 task 9b / 10 (routing and relay precedent) · Membership `Member::fromLog` (rebuild precedent).
