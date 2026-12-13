# PROPOSAL — Minimum Principal Decision Evidence Standard

**Status: PROPOSAL ONLY. Not adopted. Not implemented. Nothing created.**
**Source:** the Principal's review of 2026-12-13, which proposes six requirements and one additional rule, and asks for the standard to be settled before more role-governance documents are written.
**Prepared by:** PDGE-to-be (Role 1). **It is a proposal for the Principal to approve, amend or reject; it is not a decision.**

---

## 1 · Why this exists

Two defects recurred across five review rounds, and neither was a writing error:

- a **reviewer's recommendation** was recorded as a **Principal decision** (DR-11, DR-12 at Rev 9);
- an **author's transcription** was read as **proof of a Principal act** (the RV-04 commission approval, and every approval in this work).

Both are the same failure: **the system cannot distinguish what the Principal said from what someone wrote that the Principal said.** A governance role whose purpose is to keep authority traceable cannot rest on that.

---

## 2 · The proposed standard (as stated by the Principal)

| # | Requirement | Purpose |
|---|---|---|
| 1 | **Issuer** — identify the person or authority who decided | who |
| 2 | **Exact instruction** — preserve the actual wording, not an interpretation | what |
| 3 | **Date and time** — record when it was issued | when |
| 4 | **Scope** — identify the decision, artefact or activity governed | where it applies |
| 5 | **Original source** — a **retrievable reference** to the original Principal-authored message or record | how a reviewer can check it |
| 6 | **Lifecycle** — effective, superseded, withdrawn or amended | whether it still holds |

**Additional rule (adopted into this proposal):**
> **A recommendation, a forwarded message, an author transcription or a reviewer's conclusion must never be classified as a Principal decision without evidence of explicit Principal adoption.**

**I support the rule without qualification.** It names exactly the defect, and it is the one sentence in this document that should survive whatever happens to the rest.

---

## 3 · Where I do not agree — requirement 5 is currently unsatisfiable

**Requirement 5 is the load-bearing one, and nothing in this project can satisfy it today.**

A "retrievable reference to the original Principal-authored message" presupposes that the original message exists somewhere a reviewer can go and read. It does not:

- the Principal's messages exist **in this session's conversation**, which is not a repository artefact, has no address, and cannot be retrieved by a later reviewer;
- the **decision register** — the only repository mechanism that records decisions — has **no entry for any act in this work**, because DR-9 forbade creating one;
- an **author transcription** is not retrieval; it is the thing under suspicion.

**Consequence if adopted unchanged:** every decision in this lane would be permanently non-compliant with requirement 5. A standard that no actor can meet is not a control — it is a rule that will be routinely recorded as violated and then ignored, which is worse than no rule, because it trains everyone to treat non-compliance as normal.

**This is not an argument against the standard.** It is an argument that the standard is correct and the estate is currently incapable of complying with it — which makes it a decision about *making the source durable*, not about writing a better requirement.

---

## 4 · Three ways to make requirement 5 satisfiable — for the Principal, not decided here

| Option | What it requires | Cost | Consequence |
|---|---|---|---|
| **A — Lift DR-9 and use the decision register** | A Principal act permitting D-numbers for this lane; each decision gets a register row citing the instruction verbatim | The register is the estate's existing home for decisions; no new mechanism | Highest durability; conflicts with the standing instruction that no D-number be created |
| **B — The Principal authors the record directly** | The Principal types or pastes the instruction **into a repository file themselves** — one line, dated, in their own act | Zero new technology; the "original" is the file | The only option where provenance is genuine rather than asserted; requires the Principal to write in the repository |
| **C — Re-scope requirement 5 honestly** | Requirement 5 becomes: *"the record quotes the instruction verbatim, names the session in which it was given, and states that provenance is author-transcribed and not independently retrievable"* | Nothing | Removes the pretence, keeps the weakness; every decision is stamped *unverifiable* |

**I recommend none of them.** The choice determines whether this lane can have evidenced authority at all, and it is the Principal's act, not mine. **Option B is the only one that produces evidence rather than a statement about evidence** — but it asks the Principal to do something new, so it is a decision about how they wish to work, not a defect in the proposal.

---

## 5 · What is *not* proposed

- No signing mechanism, no cryptographic attestation, no new register, no hook, no schema.
- No change to the frozen methodology.
- No D-number.
- No shared-platform file is touched.

**The minimum viable implementation of the strongest option is one line typed by the Principal into one file.** That is deliberately unimpressive — and it is the only version of this standard that can be met.

---

## 6 · The stop-hook defect (recorded for separate authorisation)

The Principal identified that the message *"no plan file touched today"* is misleading: it checks a **date embedded in a filename**, not whether a file changed, and it cannot see **untracked** files. `.claude/scripts/session-log-reminder.sh:43` is a **shared platform file**.

**Recorded, not repaired.** Correcting it is a separate engineering task needing separate authority (DR-4). The corrected behaviour would distinguish: plan created or named today · plan modified today · tracked modifications · untracked artefacts.

---

## 7 · Status

| Item | Status |
|---|---|
| This standard | **PROPOSAL — not adopted** |
| The additional rule | **Proposed**; supported without qualification |
| Requirement 5 | **Unsatisfiable as drafted** — see §3 |
| Any mechanism | **None created** |
| Stop-hook correction | **Recorded, not authorised** |
