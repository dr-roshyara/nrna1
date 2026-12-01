# EKS self-engineering commission — Principal decision record (2026-12-01)

Source record for the decisions cited in `docs/eks/architecture/brainstorming/20261201-2340-eks-self-engineering-commission-draft.md` §7.7 and its status line. Texts are quoted as relayed by the Principal; nothing is paraphrased in the quotes.

## 1. Q1–Q4 (adopted for the §7 revision)
**How adopted:** the Principal relayed the Principal DDD Architect's decision package, whose prompt says "Treat the following as explicit Principal decisions for this revision", with the standing words "I follow the writing" (2026-12-01). The final act (§2) confirms them.

**Text, verbatim (section "Principal decisions for this task" of that package):**

> ### Q1 — Trigger (c)
>
> Adopt the corrected trigger:
>
> Independent review is required when a change alters what an automatically executed hook blocks, writes or injects into context.
>
> The trigger must cover hooks wired through `.claude/settings.json`, `.husky/`, and the scripts they call, while avoiding the indiscriminate inclusion of advisory-only text changes.
>
> Do not expand this into a general review requirement for every automatically executed process. Preserve the actual risk-based scope.
>
> ### Q2 — R0 documents
>
> R0 changes are ordinarily exempt from independent review.
>
> However, triggers (a), (b) and (d) may apply at R0 when a document change affects authority, identity, scope, review rules or the mechanisms determining review of a change.
>
> Preserve proportionality and avoid requiring review for ordinary documentation changes.
>
> ### Q3 — Conflicted authors and review commissions
>
> When the author of the proposed change is also conflicted in defining the review mechanism or review commission, the review commission must originate from the Principal or from text explicitly adopted by the Principal verbatim.
>
> The executing session may add necessary logistical information, such as repository paths, but:
>
> - It must identify all additions.
> - It must distinguish Principal-authored commission text from logistical additions.
> - It must not claim that the commission was relayed unchanged if additions were made.
> - The reviewer must be informed of the launch arrangement and material limitations.
>
> ### Q4 — Explicit review waiver
>
> The Principal may explicitly waive independent review for a specific trivial R2 change.
>
> This is a case-specific Principal decision.
>
> There is no automatic waiver, blanket waiver, developer discretion or implicit waiver based solely on a risk assessment.
>
> The waiver must be recorded with the change or its governance record.

## 2. Closure act (2026-12-01)
**The Principal, verbatim:**
> save re-check · apply fixes 1–4 · D-SE-1..4 accept · close GE-1.

**Relayed with it, the Principal DDD Architect's suggested response (verbatim excerpt):**
> I accept the four precision corrections and the §7.5 correction requiring the commission text to be retained verbatim. Apply these corrections to the commission draft as preparation; no further review round is authorised or required for these bounded corrections.
>
> D-SE-1: Accepted — EKS self-engineering commission.
>
> D-SE-2: Accepted — approval wording as defined by the commission.
>
> D-SE-3: Accepted — adopt §7, incorporating the four re-check corrections and the commission-retention correction.
>
> D-SE-4: Accepted — lanes remain optional.
>
> Record the review history transparently: one delivered independent review, one delivered focused re-check, and one stopped reviewer launch disclosed separately. Record that read-only access was by instruction only and not technically enforced.
>
> Close GE-1 Q5 and synchronise the relevant governance records.
>
> Do not expand the scope or initiate further review. After closure, return to O-2 and the EKS-118 Organisation curation pilot prerequisites.

**"The acceptance must be of the corrected text, not the uncorrected Revision 2"** (the same relay, §3).

## 3. Decisions recorded

| Id | Decision |
|---|---|
| Q1–Q4 | as quoted in §1 |
| Fixes 1–4 + §7.5 "verbatim" | accepted; applied as §7 revision 3, preparation only; no further review round |
| D-SE-1 | the EKS self-engineering commission is **ACCEPTED** |
| D-SE-2 | the approval words (§6) are accepted |
| D-SE-3 | §7 is adopted **as corrected** (revision 3) |
| D-SE-4 | lanes remain optional |
| GE-1 Q5 | lane S-GE-1 (`EKS-SELF-ENG-001`) is to be closed; closure recorded by the EKS session as Governance, on this act |
| Not decided | GE-1 Q2 (missing `--scope` as not authorised, a code item), Q3 (Verification Auditor), Q4 (lane records in git) |
