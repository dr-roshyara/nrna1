# 45. S-4: recording the members of an attested register (`RecordAttestedMembership`)

**Story:** PBDIGIT-401 / FWJ S-4 · **Status:** implemented and tested on branch `membership/s4-record-attested-membership`; independently reviewed (ACCEPT WITH CHANGES) and **the review's findings fixed** (D-440); **awaiting the Principal's acceptance** (not accepted, not merged); development and test only · **Plan:** `docs/plans/20261127-2254-s4-record-attested-membership-tactical-design-plan.md` (approved **D-439**, refined **D-440**) · **Gate:** D-438 · **Decisions:** D-205, D-345, D-384, D-387 … D-390, D-396 … D-398, D-403, D-405, D-406, D-408, D-412, D-439, D-440.

## Purpose (business)
A party or association joins PublicDigit **with the members it already has**. Their register is first **attested** by a resolution part in Governance (S-2a). S-4 then records each attested row as a **membership fact with attested provenance**. It is **not an admission** (D-384): nobody applies and nobody decides on each person again; the attestation is the basis. Downstream readers must therefore use the **provenance kind** (`Attested`), not the fact kind (`Admit`), to keep that distinction.

This is the first step of the minimum journey **Membership → Newsletter → root Forum**: later, S-2b and MEM-12 read who is in good standing, and the newsletter (S-7) reaches them.

**Nothing in production calls S-4 yet** — and an architecture tripwire keeps it that way until its caller, the Organisation import coordinator S-5 (D-389), is authorised. There are no administrator instructions for this step.

## Where it fits (Membership, hexagonal)
| Layer | Element | Role |
|---|---|---|
| Domain | `AttestedCitation` | the ONE attested part a membership rests on: resolution, part, package + `sha256` fingerprint, snapshot + `sha256` fingerprint (D-397, D-398), and the register's **reference date** (TD-2, D-440 (2)). Opaque references; form checks only |
| Domain | `Provenance::attestedByPart(citation, importer, evidence, note)` | the provenance kept on the fact: the cited part, the importer and the authority evidence. **It is S-4's import record** (T-6). It refuses evidence that is not an authorisation. `Provenance::attested()` (older history, no citation) is unchanged |
| Domain | `Member::decideAttestedAdmit(...)`, `Member::attestedCorrespondence(...)` | add-only (D-388, D-440 (1)): a holder with a recorded fact is never overwritten — identical facts → `membership_already_recorded`, different facts → `membership_held_different_facts`; otherwise `decideAdmit` |
| Domain | `RefusalReason::{OpenEndedTermNeedsDetermination, EffectiveDateAfterRegisterReferenceDate, MembershipAlreadyRecorded, MembershipHeldDifferentFacts}` | S-4's refusals |
| Application | `RecordAttestedMembership` (command), `RecordAttestedMembershipHandler` | Membership's published command, over the shared `DecideAndAppend` loop |
| Application | `MembershipAct::RecordAttested` = `record-attested-membership`; `AuthorityRequest::$citation` | the act, named as Governance names it (D-396); only this act carries a citation, and it always does |
| Application | `CommandOutcome::authorityReason()` (additive) | the authority's own reason on an authority refusal, carried unchanged to the caller (D-405; review S4-1) |
| Infrastructure | `Adapters/Governance/GovernanceAttestedMembershipAuthority` | the anti-corruption adapter over Governance's published `AttestedMembershipAuthorityCheck`; answers this act only |
| Infrastructure | `ProvenanceJson` | stores and reads the citation (a `citation` key, only when present); refuses a stored source that does not match its citation |
| Infrastructure | `InterimRoleAuthority` | the new act is **never** granted by an interim role |
| Wiring | `MembershipServiceProvider` | a **contextual** binding: only `RecordAttestedMembershipHandler` gets the Governance adapter; `AuthorityCheckPort` stays unbound (MEM-05 untouched) |

## How it works
**The command** carries Membership day ordinals (days since 1970-01-01):
```php
new RecordAttestedMembership(
    tenantId, personRef, memberIdIfNew, factId,
    effectiveAt,            // when the membership began, as attested
    recordingDate,          // CALLER-SUPPLIED (D-439 T-1); the authority is evaluated for it (T-2)
    initialTermUntil,       // the term's end, or null = "no term recorded" (lapsed; never open-ended, D-390)
    initialTermUnlimited,   // refused until S-2b exists (T-5)
    citation,               // AttestedCitation::of(resolution, part, package, sha256:…, snapshot, sha256:…, referenceDate)
    importer, note, idempotencyKey,
);
```
**The order** (`RecordAttestedMembershipHandler`):
1. **Refused before anyone is asked and before a Member exists:**
   - an open-ended term → `open_ended_term_needs_determination` (T-5);
   - `effectiveAt` after the recording date → `effective_date_after_decision_date` (**D-205 (1)**: nothing is future-dated relative to the recording date);
   - `effectiveAt` after the register's reference date → `effective_date_after_register_reference_date` (T-3);
   - a holder with a recorded fact → `membership_already_recorded` (identical facts) or `membership_held_different_facts` (different facts) — D-388, D-440 (1); never overwritten; recognised by PersonRef only, never by names or contacts.
2. **Authority:** `record-attested-membership`, for the recording date, citing the one part. A refusal returns `ApplicationRefusal::NotAuthorised` / `AuthorityUndetermined` **with Governance's reason** in `authorityReason()` (for example `boundary-not-closed` is transient: retry; `attestation-does-not-match` is permanent).
3. **The Admit** through `Member::decideAttestedAdmit`, which repeats the add-only check on the Member the loop actually loaded (a concurrent import of the same holder is reported as already recorded or held, not as a ledger overlap; review S4-6) and then `decideAdmit` (D-205 (1) again and every ledger invariant).

**The Governance adapter** (`GovernanceAttestedMembershipAuthority`):
- converts the recording date to Governance's day with Governance's own published `GovernanceDays` (`dayOf(1970, 1, 1) + membership day`; D-412);
- passes the citation's fingerprints unchanged (the caller recomputed them, D-398);
- maps the verdict: Authorised → Authorised, NotAuthorised → NotAuthorised, Unknown → Undetermined, **with Governance's reason unchanged** (D-405); a competence kind Membership does not know becomes Undetermined, never Authorised;
- keeps on the evidence, with the unit in the label: `organ:…`, `sitting:…`, `evaluated-gday:…` (Governance's echo of the day, D-406 (2)), `decision-gday:…`, `effective-gday:…`, `basis:organ-part`, `closed-through:…`, and the rules-document fingerprint when there is one (`gday` = Governance ordinal, counted from 0001-01-01); `decisionRef` = `resolution/part`;
- refuses every other act with `not-record-attested-membership` (it returns before its Governance call).

## Design decisions and disclosed limits
- **Two values are supplied by the caller and trusted:**
  - **the recording date (D-439 T-1),** as in every existing Membership act. Until the organisation has a "today" (S-6e), nothing proves it is not itself in the future. Because it is also the day Governance evaluates (T-2) and Governance has no upper bound (D-406 (5)), a future recording date would also **step past Governance's own lower bounds** (`part-not-yet-in-effect`, `before-decision`, D-406 (3), (4)). It survives on the fact as `basis.evaluatedFor`;
  - **the register's reference date (D-440 (2)),** used for T-3 and **stored in the citation** on every fact, so the check can be audited; it is not checked against the attestation here.
- **Containment until S-6e and S-5:** nothing in `app/` may call the handler (`tests/Architecture/MembershipAttestedRecordingCallerTest.php`). When S-5 is authorised, its coordinator is added to that test deliberately, together with the guard "recording date ≤ the organisation's today".
- **"Already recorded" vs "held" follows D-388 (D-440 (1)).** "Already recorded" requires an attested Admit with the same start, term and citation; anything else for a recorded holder is held. A Member row without facts never blocks (the loop creates the Member after the authorisation).
- **Only S-4's handler gets the Governance adapter.** Binding `AuthorityCheckPort` globally would silently change every other act (MEM-05 is a separate decision).
- **Published language (D-408).** `AttestedMembershipAuthorityCheck`, `AuthorityAnswer`, `AuthorityVerdict` and `GovernanceDays` are listed in `tests/Architecture/baselines/published-language.json` — globally, for any context (D-408, D-415). Platform's S-6c-1 baseline entry for `GovernanceDays` became stale and was removed (ceilings 216 entries, 283 occurrences).
- **Deliberate differences from plan §4/§6 (review S4-15):** the fact kind is `Admit` (the provenance says "attested"); D-345 (a start is required) is enforced by the type (`int effectiveAt`), so there is no "missing start" refusal to test.

## How to use / extend — obligations of S-5
- **Call `RecordAttestedMembershipHandler` once per attested row,** with the fingerprints you **recomputed** from the package you hold (D-398) and the register's reference date read from that package.
- **Never wrap the call in a transaction:** Governance's boundary close refuses to run inside one and throws (a `LogicException` escapes the handler — fail closed, but as an exception). Malformed input (for example a day before 0001-01-01) also throws (review S4-7).
- **Check that the row belongs to the attested package** (D-387): the authority covers the package, not the individual row.
- **Conflicts across attestations** (D-403): Governance's Authorised is not a "no conflicting attestation" statement; the by-package conflict read (GB-4) must exist before S-5.
- **Report per row:** `membership_already_recorded` (nothing to do), `membership_held_different_facts` (a row that disagrees with the ledger: report it, never overwrite), authority refusals with `authorityReason()`.
- **Open-ended memberships** wait for S-2b's determination; then `Provenance` gains the determination reference (D-390) and T-5's refusal is relaxed for covered rows.
- **Never** read Governance from Membership Application or Domain code; the boundary guards refuse it.

## Testing
- **Unit** (`tests/Unit/Contexts/Membership/Application/Organisational/RecordAttestedMembershipTest.php`, 20): the recorded fact with its citation and evidence; the authority request; D-205 (1); T-3; T-5; "no term recorded"; already recorded (identical) and held (different start, term, no term, another part); a concurrent import of the same holder; a Member without facts; idempotent replay; NotAuthorised and Undetermined record nothing; the authority's reason reaches the caller; the equality boundaries (start = recording date, start = reference date); the reference date stored; only the attested act carries a citation; the citation survives storage; a refused evidence and a tampered stored source are refused; citation format.
- **Unit:** `InterimRoleAuthorityTest` (the attested act is never granted by a role); `AuthorityContractTest` (the act list includes `record-attested-membership`).
- **PostgreSQL** (`tests/Feature/Contexts/Membership/Organisational/GovernanceAttestedMembershipAuthorityTest.php`, 9), against Governance's real check and an attestation in the organisation's own database: the assembled path (handler + adapter + `PostgresMemberRepository`) records the fact and its citation, read back; a wrong fingerprint appends nothing and carries `attestation-does-not-match` to the caller; authorised on the effective day itself and refused the day before (both sides of the conversion); a declared competence gap is `competence-undetermined`; evidence with organ and unit-labelled days; other acts refused; only S-4's handler is given the adapter.
- **Architecture:** `MembershipAttestedRecordingCallerTest` (no caller in `app/` before S-5), `ArchitectureRatchetTest`, `MembershipSlice1aBoundaryTest`, `MembershipSemanticKernelPurityTest`, `MembershipDecisionCreationTest`.
- **Planted faults, each caught and restored:** U1 the add-only check removed; F1 Governance's reason replaced; F2 the day conversion +1 (also alone); F3 `AuthorityCheckPort` bound globally; after the review: G1 the day conversion −1 (alone); G2 a Governance import in Application; G3 the D-205 (1) pre-check removed; G4 a caller in `app/`; G5 "held" collapsed into "already recorded"; G6 the reason dropped in the loop.
- **Evidence:** `docs/publicdigit/membership/evidence/2026-11-27-pbdigit401-s4/`.

## Pitfalls
- **The fingerprints must be recomputed by the caller** from the package it holds, never copied from Governance's lookup (D-398).
- **Do not compare the recording date with Governance's decision day here;** Governance checks d ≥ the decision and effective days (D-406); Membership's own upper bound is D-205 (1).
- **`membership_held_different_facts` is a disagreement to report,** not something to fix by overwriting; `membership_already_recorded` needs no action.
- **Membership days vs Governance days:** always convert through `GovernanceDays`; never hard-code the offset in production code (the PostgreSQL test hard-codes it on purpose, as an independent oracle).
- **Never use `Decision::refused` outside the Domain** (`MembershipDecisionCreationTest`): add-only refusals are the Member's.

**Traceability:** PBDIGIT-401 / FWJ S-4 · D-205, D-345, D-384, D-387 … D-390, D-396 … D-398, D-403, D-405, D-406, D-408, D-412, D-438, D-439, D-440 · plan `docs/plans/20261127-2254-s4-record-attested-membership-tactical-design-plan.md` · review `docs/publicdigit/architecture/reviews/2026-11-27-pbdigit401-s4-independent-implementation-review.md`.
