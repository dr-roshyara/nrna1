# ✅ APPROVED AND ISSUED — `RV-20261213-01`

> **Approval act — the Principal, 2026-12-13, verbatim:** *"approve the commission and answer E8"*
>
> **This approval is the act that issues the commission** (Rule A). It approves the four-artefact manifest (§2) and the eight questions (§3) as drafted.
> **Hashes are frozen from this moment.** PDGE will modify none of the four artefacts until the review returns.
> **Remaining step, which PDGE cannot perform:** the Principal opens a new top-level session and invokes `/role-pd-reviewer` with this commission (RB-17 step 3).
> **The DRAFT status below is superseded and preserved as history.**

---

# DRAFT — AWAITING PRINCIPAL APPROVAL. NOT A COMMISSION. NO REVIEW MAY START.
*(superseded by the approval above; preserved as history)*

**Proposal:** review `RV-20261213-01` — MEM-07 tactical design, part 1 (structure)
**Prepared by:** PDGE, under Rule A — **PDGE may only draft; the Principal approves and issues.**
**Prepared:** 2026-12-13 · **Status:** a proposal. **No reviewer has been appointed and none may start.**

> **Rule A / RB-17.** For a review of PublicDigit work: the **Principal** determines the artefacts, scope and questions, **approves the commission**, and **opens a new top-level session** in which `/role-pd-reviewer` runs. **PDGE cannot do any of those three.** This document is the draft the Principal may accept, amend or replace.

---

## 1 · What is being reviewed, and why

**MEM-07's tactical design, part 1** — the aggregate boundary, the value objects, and the state transitions of the membership application journey.

**Why a review now, rather than after part 2:** part 1 fixes the **shape** of the model. If the aggregate boundary or the value objects are wrong, part 2 designs a boundary crossing between the wrong two things. **A structural error is cheapest to find before the structure has anything built on it.**

**This is the first design artefact the Reviewer will see.** Everything reviewed so far has been governance prose.

---

## 2 · Manifest — full paths and full SHA-256

| # | Full path | sha256 | Class |
|---|---|---|---|
| 1 | `docs/publicdigit/membership/2026-12-13-mem07-tactical-design-structure.md` | `c49dfa74083d7808fac33f67a769c3753d927684a0d020d24498dc03d090ab27` | **Subject** |
| 2 | `docs/publicdigit/membership/2026-12-13-mem07-principal-decisions.md` | `30eb7d3c49c1848e88c1d4fb0168094975375cebe0e6876030d542b2fda22897` | **Authority** — the seven decisions the design must obey |
| 3 | `docs/publicdigit/membership/2026-12-13-mem07-application-journey-strategic-discovery-draft.md` | `a74479d0233f72890aeb0db021dcd0331d95efd2ef4e72565caba34e3da8d453` | **Context** — what the record fixes, and what it does not |
| 4 | `docs/publicdigit/membership/2026-12-13-mem07-essential-questions-recommendations.md` | `4fd06db2579c7b4edd0091a7f2572cebc3a54939e0d26171d2b60ec093389534` | **Context** — which answers were DERIVED and which were JUDGEMENT |

**Artefacts 2–4 are authority and context, not deliverables.** Their findings may not be rewritten by the review; the design is measured against them.

**State, unchanged:** all four are committed (`d6dcab881`). The hashes are taken from the committed files.

---

## 3 · Proposed questions for the reviewer

The design names its own review requirement (§"The review requirement", artefact 1). The Principal may accept, amend or replace these:

1. **Is `MembershipApplication` genuinely a separate aggregate**, or does Decision 1 split an invariant that should be whole?
2. **Is `UnconfirmedScope` enforced as a distinct type**, or only documented? Does anything in the design let it become a placement?
3. **Are the states exactly the five the record names**, or has a sixth been smuggled in — and are `Returned` and `Effective` justified as states rather than transition results?
4. **Does any transition give Membership a decision** that **E5** reserved to Governance?
5. **Does the design obey all seven Principal decisions**, or does it quietly reinterpret one — particularly the four that were **JUDGEMENT** rather than derived (E3's completeness floor, E4's *who*, E5's *competence*, E7's sequencing)?
6. **Is E8 genuinely unanswered by the record**, or is the bound on returns already decided somewhere the design did not look?
7. **Does the design duplicate S-4, S-5 or PBDIGIT-445**, which the record forbids?
8. **Is anything in the design presented as settled that the record does not settle?**

---

## 4 · What the reviewer must be told

- **It is reviewing a draft, not a plan.** Nothing is authorised; no `app/**` file exists.
- **The subject is part 1 only.** Decisions 4–8 are deferred and their absence is **not** a finding.
- **Artefacts 2–4 are the authority.** A design that contradicts them is wrong; a design that improves on them is a **question for the Principal**, not a finding it satisfies itself.
- **It must state its independence honestly** — self-reported, with the agent's structural read-only guarantee and no claim to have verified any hash it was given.
- **It may return `NO VERDICT`** if the commission is inadequate, and it is free to return `REVISE AND RESUBMIT`.

---

## 5 · What the Principal must do to issue it

1. **Accept, amend or replace** the manifest and the eight questions.
2. **Record the approval** — date and exact text. That approval is the issuing act.
3. **Open a new top-level session** and invoke `/role-pd-reviewer` with the approved commission. *(RB-17 step 3 — no session can do this for you.)*
4. The report returns **into that session**, and reaches PDGE only afterwards.

---

## 6 · What this draft does not do

No review started · no reviewer appointed · no approval claimed. **Part 2 (decisions 4–8) does not begin**, per the condition in artefact 1 §"What this document is not", until this review returns and **E8** is answered.

---

## Addendum — 2026-12-13, after approval

**A Principal decision was taken after this commission was issued, and the reviewer must know it.**

> **E8 decided: *"E8 = B, two returns"*.** An application may be returned twice; after the second return it **closes**, and the person may start a new application. **`Closed after returns` is therefore an AUTHORISED sixth state.**

**What this changes for the review, and what it does not:**

- **The subject is unchanged.** Artefact 1 remains the frozen five-state design (`c49dfa74…`). **Review it as it stands.**
- **Question 3 is partially answered by the Principal** — a sixth state is now authorised. The reviewer should **not** flag its *absence* as a defect; it should check that **the five-state model does not conflict with** the addition, and say what the sixth state will change.
- **The design is not amended here.** Decision 3 gains its sixth state **after** this review returns, so the amendment is made against a structure that has been examined rather than one that has not.
- **E8 is now decided, so question 6 is closed.** The reviewer need not look for a bound elsewhere.

*No other question, artefact or hash is altered by this addendum.*
