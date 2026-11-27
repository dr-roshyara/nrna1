# 45. S-4: recording the members of an attested register (`RecordAttestedMembership`)

**Story:** PBDIGIT-401 / FWJ S-4 · **Status:** implemented and tested on branch `membership/s4-record-attested-membership`; **awaiting independent review and the Principal's acceptance** (not accepted, not merged); development and test only · **Plan:** `docs/plans/20261127-2254-s4-record-attested-membership-tactical-design-plan.md` (approved **D-439**) · **Gate:** D-438 · **Decisions:** D-205, D-345, D-384, D-388 … D-390, D-396 … D-398, D-405, D-406, D-408, D-412, D-439.

## Purpose (business)
A party or association joins PublicDigit **with the members it already has**. Their register is first **attested** by a resolution part in Governance (S-2a). S-4 then records each attested row as a **membership fact with attested provenance**. It is **not an admission** (D-384): nobody applies and nobody decides on each person again; the attestation is the basis.

This is the first step of the minimum journey **Membership → Newsletter → root Forum**: later, S-2b and MEM-12 read who is in good standing, and the newsletter (S-7) reaches them.

**Nothing in production calls S-4 yet.** Its caller is the Organisation import coordinator S-5 (D-389), which is not built. There are no administrator instructions for this step.

## Where it fits (Membership, hexagonal)
| Layer | Element | Role |
|---|---|---|
| Domain | `AttestedCitation` | the ONE attested part a membership rests on: resolution, part, package + `sha256` fingerprint, snapshot + `sha256` fingerprint (D-397, D-398). Opaque references; form checks only |
| Domain | `Provenance::attestedByPart(citation, importer, evidence, note)` | the provenance kept on the fact: the cited part, the importer and the authority evidence. **It is S-4's import record** (T-6). `Provenance::attested()` (older history, no citation) is unchanged |
| Domain | `RefusalReason::{OpenEndedTermNeedsDetermination, EffectiveDateAfterRegisterReferenceDate, MembershipAlreadyRecorded}` | S-4's three new refusals |
| Domain | `Member::decideAdmit` (unchanged) | records the Admit; with the recording date as its decision date it enforces **D-205 (1)** |
| Application | `RecordAttestedMembership` (command), `RecordAttestedMembershipHandler` | Membership's published command, over the shared `DecideAndAppend` loop |
| Application | `MembershipAct::RecordAttested` = `record-attested-membership`; `AuthorityRequest::$citation` | the act, named as Governance names it (D-396); only this act carries a citation, and it always does |
| Infrastructure | `Adapters/Governance/GovernanceAttestedMembershipAuthority` | the anti-corruption adapter over Governance's published `AttestedMembershipAuthorityCheck`; answers this act only |
| Infrastructure | `ProvenanceJson` | stores and reads the citation (a `citation` key, only when present) |
| Infrastructure | `InterimRoleAuthority` | the new act is **never** granted by an interim role |
| Wiring | `MembershipServiceProvider` | a **contextual** binding: only `RecordAttestedMembershipHandler` gets the Governance adapter; `AuthorityCheckPort` stays unbound (MEM-05 untouched) |

## How it works
**The command** carries Membership day ordinals (days since 1970-01-01):
```php
new RecordAttestedMembership(
    tenantId, personRef, memberIdIfNew, factId,
    effectiveAt,            // when the membership began, as attested
    recordingDate,          // supplied by the caller (D-439 T-1); the authority is evaluated for it (T-2)
    initialTermUntil,       // the term's end, or null = "no term recorded" (lapsed; never open-ended, D-390)
    initialTermUnlimited,   // refused until S-2b exists (T-5)
    registerReferenceDate,  // the day the register was declared true as of (TD-2)
    citation,               // AttestedCitation::of(resolution, part, package, sha256:…, snapshot, sha256:…)
    importer, note, idempotencyKey,
);
```
**The order** (`RecordAttestedMembershipHandler`):
1. **Refused before anyone is asked and before a Member exists:**
   - an open-ended term → `open_ended_term_needs_determination` (T-5);
   - `effectiveAt` after the recording date → `effective_date_after_decision_date` (**D-205 (1)**: nothing is future-dated);
   - `effectiveAt` after the register's reference date → `effective_date_after_register_reference_date` (T-3);
   - a holder who already has a **recorded fact** → `membership_already_recorded` (T-4, add-only; nothing overwritten; recognised by PersonRef only, never by names or contacts, D-388).
2. **Authority:** `record-attested-membership`, for the recording date, citing the one part. In production the Governance adapter asks Governance's published check.
3. **The Admit** with `Provenance::attestedByPart(...)`, through `Member::decideAdmit` (which checks D-205 (1) again and every other ledger invariant).

**The Governance adapter** (`GovernanceAttestedMembershipAuthority`):
- converts the recording date to Governance's day with Governance's own published `GovernanceDays` (`dayOf(1970, 1, 1) + membership day`; D-412);
- passes the citation's fingerprints unchanged (the caller recomputed them, D-398);
- maps the verdict: Authorised → Authorised, NotAuthorised → NotAuthorised, Unknown → Undetermined, **with Governance's reason unchanged** (D-405); a competence kind Membership does not know becomes Undetermined, never Authorised;
- keeps on the evidence: `sitting:…`, `decision-day:…`, `effective-day:…`, `closed-through:…`, and the rules-document fingerprint when there is one; `decisionRef` = `resolution/part`;
- refuses every other act with `not-record-attested-membership`, without asking Governance.

## Design decisions
- **The recording date is supplied by the caller (D-439 T-1),** as in every existing Membership act (`RecordDeath`, `decideAdmit`). The organisation's "today" (S-6e) is therefore not a prerequisite. **Disclosed limit:** until S-6e exists, nothing proves the supplied recording date is not itself in the future. When S-6e lands, the caller S-5 adds "recording date ≤ the organisation's today".
- **"Already recorded" means a recorded fact, not a Member row.** The shared loop creates the Member after the authorisation and before the domain decides, so a run refused at that point can leave a Member without facts. That must never block a later, correct import (a defect found and fixed while writing S-4; it has its own test).
- **The date checks run before anyone is asked**, so a refused row creates nothing; the domain checks D-205 (1) again.
- **Only S-4's handler gets the Governance adapter.** Binding `AuthorityCheckPort` globally would silently change every other act (MEM-05 is a separate decision).
- **Published language (D-408).** `AttestedMembershipAuthorityCheck`, `AuthorityAnswer`, `AuthorityVerdict` and `GovernanceDays` are listed in `tests/Architecture/baselines/published-language.json`. As a consequence Platform's S-6c-1 baseline entry for `GovernanceDays` became stale and was removed: the ratchet ceilings fell to 216 entries and 283 occurrences.

## How to use / extend
- **S-5 (the coordinator)** will call `RecordAttestedMembershipHandler` once per attested row, with the fingerprints it recomputed from the package it holds, and report each row's outcome (`membership_already_recorded` is a normal per-row result, not an error).
- **Open-ended memberships** wait for S-2b's determination; then `Provenance` gains the determination reference (D-390) and T-5's refusal is relaxed for covered rows.
- **Never** read Governance from Membership Application or Domain code; the boundary guards refuse it. Add Governance types only to the adapter, and list them in the published-language baseline.

## Testing
- **Unit** (`tests/Unit/Contexts/Membership/Application/Organisational/RecordAttestedMembershipTest.php`, 13): the recorded fact with its citation and evidence; the authority request (act name, recording date, citation); D-205 (1); T-3; T-5; "no term recorded"; T-4 already-recorded; a Member without facts is not already recorded; idempotent replay; NotAuthorised and Undetermined record nothing; only the attested act carries a citation; the citation survives storage; citation format.
- **Unit:** `InterimRoleAuthorityTest` (the attested act is never granted by a role); `AuthorityContractTest` (the act list includes `record-attested-membership`).
- **PostgreSQL** (`tests/Feature/Contexts/Membership/Organisational/GovernanceAttestedMembershipAuthorityTest.php`, 5), against Governance's real check and an attestation in the organisation's own database: authorised with evidence for a recording date after the part takes effect; `part-not-yet-in-effect` before it; `attestation-does-not-match` for another fingerprint; other acts refused without asking; only S-4's handler is given the adapter, and `AuthorityCheckPort` is unbound.
- **Architecture:** `ArchitectureRatchetTest` (A-3: the adapter's Governance imports are published language), `MembershipSlice1aBoundaryTest`, `MembershipSemanticKernelPurityTest` (Application and Domain stay Governance-free).
- **Planted faults, each caught and restored:** U1 the add-only check removed; F1 Governance's reason replaced; F2 the day conversion off by one (also caught alone); F3 `AuthorityCheckPort` bound globally.
- **Evidence:** `docs/publicdigit/membership/evidence/2026-11-27-pbdigit401-s4/`.

## Pitfalls
- **The fingerprints must be recomputed by the caller** from the package it holds, never copied from Governance's lookup (D-398).
- **Do not compare the recording date with Governance's decision day here;** Governance checks d ≥ the decision and effective days (D-406); Membership's only upper bound is D-205 (1).
- **`membership_already_recorded` is not a failure of the import,** it is add-only working as designed.
- **Membership days vs Governance days:** always convert through `GovernanceDays`; never hard-code the offset.

**Traceability:** PBDIGIT-401 / FWJ S-4 · D-205, D-345, D-384, D-388 … D-390, D-396 … D-398, D-405, D-406, D-408, D-412, D-438, D-439 · plan `docs/plans/20261127-2254-s4-record-attested-membership-tactical-design-plan.md`.
