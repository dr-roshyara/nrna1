# Review Independence Procedure — RB-17 settled

**Status: SETTLED — 2026-12-13.** Closes **RB-17** and lifts the condition recorded in every PD-Reviewer artefact: *"no report may be RELIED ON until RB-17 is settled."*

**Authority note, stated first because it matters:** the Principal's instruction was *"settle RB-17"* without naming a mechanism. The procedure below is **the concrete proposal tabled in the plan**, applied and recorded as such — **not** a claim that the Principal dictated its wording. If any step is wrong, it is correctable in one edit and nothing else depends on it.

**This document records a procedure. It does not amend Rule A or Rule B** — both are referenced, neither is rewritten.

---

## 1 · The problem, precisely

Rule A requires that a review of PDGE's own work be commissioned by the Principal, and that the reviewer report **directly** to the Principal. Rule A never said **how an approved commission reaches a reviewer that is not a subagent of the author**.

A subagent's report returns to the session that called it. If PD-Reviewer runs as a subagent of the authoring session, it reports to the author — and every formal property of independence collapses while the report still looks independent.

**The gap was never the rule. It was the transfer.**

---

## 2 · The procedure

```
1  PDGE drafts the commission, marked
   DRAFT — AWAITING PRINCIPAL APPROVAL.
   It may not issue it, select the artefacts, or set the scope.
        │
2  THE PRINCIPAL approves the commission: artefacts, exact full hashes,
   scope, questions, author. The approval is recorded.
        │
3  THE PRINCIPAL opens a NEW top-level session and invokes
   /role-pd-reviewer, pasting the approved commission.
   ── Nothing in this repository can perform this step. ──
        │
4  The reviewer checks, in order: activation · the commission ·
   the recorded approval · its own independence declaration.
   Any failure ⇒ NOT ACTIVATED / UNVERIFIABLE / NO VERDICT, and it stops.
        │
5  The reviewer returns its report INTO THAT SESSION — the Principal's
   terminal. It is the first recipient, not PDGE.
        │
6  PDGE preserves the report only after the Principal has it,
   verbatim, and states that it did not filter it.
```

**Step 3 is the load-bearing one.** Everything else already existed; this is the step that had no home.

---

## 3 · What the reviewer may and may not claim

| Claim | Status |
|---|---|
| "This session was started by the Principal" | **self-reported** — the reviewer cannot verify it |
| "I hold no author context" | **self-reported** |
| "My tools cannot write" | **verifiable from the agent frontmatter** — this one is structural |
| "The hashes are correct" | ⚠ **only if the commission's hashes were verified by another actor.** The agent has no shell and must label every hash `source-declared` |
| "The findings are unaltered" | true only if the report reaches the Principal at step 5 without an intermediate |

**A report must open with which of these it can and cannot establish.** That declaration is what makes the difference between a review and a review-shaped document.

---

## 4 · The three residual limits — permanent, not defects to close

1. **The Principal performs the session launch.** There is no mechanism by which any agent or session can create a separate terminal. Step 3 is a human act, and it costs one action per review.
2. **Freshness is self-reported.** A review run inside the author's session would read identically from the inside. The declaration in §3 is the only signal, and it is only as good as the Principal's own act.
3. **For this role the ARB and the product authority are the same person** — sharper than for PDGE, because the reviewer exists to check that person's decisions.

**None of these is closed by this procedure.** They are made visible, which is the most this estate can currently do.

---

## 5 · What changes now

| Item | Before | After |
|---|---|---|
| RB-17 | open — blocking all reliance | **SETTLED** |
| PD-Reviewer reports | "may not be relied on" | **may be relied on** when steps 1–5 were followed and the declaration is present |
| The condition in `2026-12-13-role-activation-act-PD-reviewer.md` §3 | active | **satisfied** — the act is not rewritten; this document records that its condition is met |
| The condition in the registry entries and both installed files | active | **satisfied** |

---

## 6 · What still is not settled

- **RB-26** — the provenance standard. Every Principal act, including this settlement, is conversation-borne with no repository link.
- **PD-Architect** and **PD-Implementation-Engineer** — accepted documents, no plans, no assets, no activation.
- **The product itself** — MEM-07 not designed, Newsletter R1 incomplete, no Forum slice. **The governance programme is now substantially better built than the thing it governs.**
