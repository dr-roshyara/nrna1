# 37: S2-6, the Governance → Membership push contract: reading guide (approved D-257; S2-6a in guide 38), PBDIGIT-354

**Status:** the contract is **APPROVED** (D-257; Q-15 A = D-258; Q-16 A = D-259). **S2-6a is implemented: see guide 38.** S2-6b (held parts) and S2-6c (renewals) follow; Q-17 and Q-18 are open.
**Proposal:** `docs/publicdigit/membership/reviews/2026-11-16-s2-6-push-message-contract-proposal.md`. **Preflight:** `…/2026-11-16-s2-6-governance-membership-contract-preflight.md`. **Decisions:** D-246 … D-250.

## What S2-6 will do

Apply decisions that Governance **adopted** (exclusion, annulment, renewals by resolution) to the membership ledger, and record each part's outcome:
- `applied`;
- `held` (future-dated, D-246);
- `inapplicable` with a reason;
- `cancelled` (if Q-16 A).

**Membership never re-evaluates authority.** It records Governance's competence evaluation as evidence (`AuthorityEvidence` / `AuthorityBasis`, as for every decision fact).

## What exists already, and is reused, not rebuilt

| Need | Existing code |
|---|---|
| exclusion | `Member::decideEnd(… EndKind exclusion …)`; the pull route refuses it (`ExclusionIsPushOnly`) |
| annulment | `Member::decideAnnul` (decision provenance; live target of decision provenance) |
| renewal | `Member::decideRenew` (D-237) |
| authority evidence | `AuthorityEvidence::of`, `AuthorityBasis` (`decisionRef` = the part) |
| D-240 / D-245 | `PostgresMemberRepository::pendingScheduledResignationRefusal` (every End) |
| held-until-date pattern | `ScheduledResignation`, its store and `ScheduledResignationExecutor` (in the confirming step) |
| transport | the organisation outbox and its per-organisation relay (platform guide 09; ISO-9) |

## What will be new (proposal §5)

- **Value objects:** `PushedPart`, `PushOutcome`.
- **Use cases:** `ApplyPushedPart`, `ApplyHeldParts`.
- **Ports:** `PushOutcomeStore`, `HeldPartStore`, the query port `PushOutcomes`.
- **Tables:** two, at central / organisation parity. Their migrations need **signed approval (PBDIGIT-359)** before any production use.
- **Adapters:** an inbound listener in the organisation context; a test producer for tests only.

## Rules to keep when building it

- **Idempotency by `partId`.** A different payload under the same `partId` is a **conflicting duplicate**, recorded and never applied.
- **No ordering is assumed.** An annulment of a target not yet applied is `inapplicable(target-not-yet-applied)`; Governance resends (D-247).
- **Only business refusals become `inapplicable`.** Technical failures record nothing and are retried by the relay.
- **A group is one message and one transaction:** all or nothing.

## For administrators

**Nothing to do:** no code, no migration, no configuration.

**Traceability:** PBDIGIT-354 S2-6 · D-246 … D-250 · D-177 · D-206 · D-208 · D-240 · ADR-MP · platform guide 09.
