# MEM-07 — recommendations for the seven essential questions

**Status: RECOMMENDATIONS ONLY — the Principal decides. Nothing here is decided, designed or authorised.**
Companion to `2026-12-13-mem07-application-journey-strategic-discovery-draft.md`, whose gate outcome remains `BLOCKED` until the Principal rules.

**How to read each one.** Every recommendation is labelled:
- **DERIVED** — the record, the tenancy model or an ownership rule leaves no real choice. The recommendation follows; if you disagree, the disagreement is with the record, not with me.
- **JUDGEMENT** — genuinely a business decision. I recommend, but the record does not compel it.

---

## E1 · Who may apply?

| Option | Trade-off |
|---|---|
| **A · Any person with an Identity `PersonRef`, applying to a named organisation** | fits the tenancy model and the `ID-04` dependency; no invitation machinery needed |
| B · By invitation only | adds an invitation mechanism that exists nowhere in the record, and a second way to become known to an organisation |
| C · Anyone, without an identity record | contradicts `ID-04`: the ledger records a person, so the person must exist first |

**Recommendation: A.** *(DERIVED)* — Membership is organisation-scoped by the platform's tenancy design, and `S-4 RecordAttestedMembership` needs a person to attest. An application is therefore always **to an organisation**, from **a person Identity already knows**. Invitation-only is not wrong, it is simply a capability the record has not asked for.

**What you are deciding:** whether every application names an organisation (strongly implied) and whether invitations are required (not implied anywhere).

---

## E2 · Self-service or assisted?

| Option | Trade-off |
|---|---|
| **A · Self-service — the applicant submits it** | matches the story's own words; no impersonation surface |
| B · Assisted — an administrator enters it for them | creates an act "administrator applies on behalf of a person", which needs its own authority and leaves a weaker trail of the applicant's own intent |
| C · Both | the union of both risks, and needs a rule for which trail governs |

**Recommendation: A.** *(DERIVED)* — `DEVELOPMENT-STATUS.md:150` says *"a person applies"*, and the tracker's success criterion is *"a person applies, the organisation decides"*. **B is not forbidden, but it is a second journey with its own authority question, and it should not arrive by accident inside R1.**

---

## E3 · What makes an application complete?

| Option | Trade-off |
|---|---|
| **A · The minimum the ledger and the decision need** — person reference, organisation, requested scope (unit/region, **unconfirmed**), and the applicant's declaration | small, testable, and sufficient for `S-4` to record and for a decider to decide |
| B · A rich dossier (documents, references, evidence) | more review burden, storage, and retention rules — none of which the record asks for |
| C · Whatever the organisation configures | that is **MEM-08** (procedure configuration), which *depends on* MEM-07 — so it cannot be MEM-07's rule |

**Recommendation: A.** *(JUDGEMENT, bounded by the record)* — the floor is set by what `S-4` needs and what a decider can act on. **A named unit is recorded as unconfirmed information, never a placement**, on the MEM-16 precedent, until Organisation S4 exists. **Configuration belongs to MEM-08; do not let it leak into R1.**

---

## E4 · Who recommends, and is a recommendation required?

| Option | Trade-off |
|---|---|
| **A · Required — a nominated office records a recommendation, then the decision follows** | matches the record's own state list, which includes *recommendation* between *completeness* and *decision* |
| B · Optional — the decider may decide directly | makes the *recommendation* state skippable, and the state list says it is not |
| C · No recommendation stage | contradicts the recorded states |

**Recommendation: A.** *(DERIVED)* — *recommendation* is a recorded state. **What is JUDGEMENT is *who*:** for R1, one nominated office per organisation; a configurable recommendation chain is **MEM-08's** business, not this slice's. Recording *who* recommended, and when, is part of the audit trail.

---

## E5 · Who holds the decision authority?

| Option | Trade-off |
|---|---|
| **A · The competent office as Governance determines, via `AuthorityCheck` (K-5)** | honours the ownership line: Governance owns authority, Membership does not |
| B · Membership decides | crosses the line the whole context model rests on — Membership would be judging its own admission |
| C · The platform Owner decides | mixing the platform's service-provider authority with an organisation's internal decision; D-311/D-313 keep them apart |

**Recommendation: A.** *(DERIVED, with one JUDGEMENT inside it)* — authority belongs to Governance; this is not negotiable. **The judgement is which competence R1 requires:** I recommend **a single named competence** (the organisation's admission authority) for R1, because a configurable multi-step approval chain is MEM-08 territory and would multiply the Governance surface before the journey exists at all.

---

## E6 · What is the effective date anchored to?

| Option | Trade-off |
|---|---|
| **A · Set at decision time — the decision date, or a **later** date the decider names. Never earlier** | a decision cannot create a past that did not happen |
| B · The applicant's requested date | lets an applicant choose when their membership "began", which is a claim the organisation has not made |
| C · Backdating allowed within a window | convenient for imported history — but **imported history is S-5's job**, and S-5 already exists precisely so that acquisition by application does not have to backdate |

**Recommendation: A.** *(DERIVED)* — the estate's rule is that history is **never invented**: MEM-16 records that no-term history *"starts lapsed, D-177 §3"* rather than being given a term it never had. **A future-dated effective date is not invention — it is a decision about when a decided membership begins. A past-dated one is.**

---

## E7 · Where does MEM-07 sit in the delivery order?

**D-351 does not mention MEM-07 at all.** Current order: `Governance S3-1d ∥ Identity I-4 → Governance S3-1e + Membership completion → Newsletter R1 → Organisation S4 → …`

| Option | Trade-off |
|---|---|
| **A · After Governance S3-1e and Membership completion, before Newsletter R1** | Newsletter's audience is membership; without an acquisition path the member list grows only by import. Governance S3 (the decision authority) is already sequenced ahead |
| B · After Newsletter R1 | Newsletter ships sooner, but its audience is limited to attested and imported members |
| C · In parallel with Newsletter R1 | splits attention; and MEM-07 depends on Governance S3, which D-351 already places before it |

**Recommendation: A.** *(JUDGEMENT)* — the minimum capability is *Membership → Newsletter → Forum*, and a membership capability that can only be populated by import and attestation is not the capability the journey describes. **A also costs least in sequencing**, because the decision authority MEM-07 needs is already built by Governance S3.

**One condition attached:** if A is chosen, the **unconfirmed-unit** question (MEM-16 precedent) must be accepted explicitly, because R1 would run before Organisation S4.

---

## What your answers would change

| If you accept the recommendations | Consequence |
|---|---|
| E1–E6 as recommended | the tactical design has every business rule it needs; **no essential question remains open** |
| E7 = A | MEM-07 slots into D-351 as a **new, dated amendment** — the order is a recorded decision and I may not edit it myself |
| E3 or E5 as **B/C** | the tactical design changes materially (a richer dossier, or a multi-step approval chain), and **MEM-08 moves ahead of MEM-07** — which reverses a recorded dependency |

## What I will not do

I will not treat this document as an answer. **The gate remains `BLOCKED` until the Principal rules**, and the tactical design does not begin on "the architect recommended it".

---

## This document's own review requirement

A reviewer should challenge, in particular:

1. **Are any of the seven recommendations actually inventions** dressed as derivations? The labels are there to be tested.
2. **Does E5's "single named competence" quietly decide a Governance question** that belongs to GOV-*?
3. **Does E6's "future-dated is allowed" create a membership that exists before it is decided**, which is a different question from backdating?
4. **Is E7's reasoning about Newsletter's audience supported**, or is it an assumption about who R1 addresses?
