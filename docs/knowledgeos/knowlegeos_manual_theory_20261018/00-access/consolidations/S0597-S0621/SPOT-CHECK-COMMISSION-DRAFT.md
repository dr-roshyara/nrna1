# Spot-check commission, consolidation S0597–S0621: DRAFT for the Principal's review

| Field | Value |
|---|---|
| Status | **Approved by the Principal, A1–A4 (decision record, addendum 2026-12-02T11:01:36Z); option (b) subject to A1's stop condition, put to the Principal before dispatch. Not dispatched.** Drafted and corrected by the Governance Engineer, 2026-12-02 (§D). History: "Not approved, not dispatched" until that addendum |
| Rule | `03-methodology/EXTRACTION-ASSESSMENT-PLAN-S0597-S0621.md` §2a (with its revision of 2026-12-02T09:27:47Z) |
| Draw | `SPOT-CHECK-DRAW.md` (commit `4cfe64918`): S0601, S0613, S0620 |
| Check | `check_spot_check_commission.py` (written before the correction) |
| Labels | [V] checked · [I] interpretation · [U] not established · [P] proposed |

## A. Decision points for the Principal (before dispatch)

| # | Point | GE recommendation | Why |
|---|---|---|---|
| A1 | **Reviewer model, and who starts it.** §2a: "a model other than the one that drafted the sections". [V] All 30 Chapter 8 commits since C162 carry the co-author trailer "Claude Opus 5.5"; [I] the trailer is self-reported | **Sonnet**, in a fresh session. **(a)** The Principal starts it and relays its two replies (handover §3 item 1). **(b)** Alternative: the GE dispatches it as a read-only sub-session on Sonnet, with the commission as its whole prompt, and saves its replies directly. This saves the Principal two relays; the reviewer still has no link to the Professor; it is independent of the GE in process only. Recommend (a) unless you choose (b) | §2a requires a different model. (b) lowers system cost (plan §5a), but the handover named (a) |
| A2 | **Frozen copies.** §2a: the sections "in the working book (after the consolidation's settlement, before any later window)". [V] The three sections are unchanged since `cf8d2853a`. The Professor had reached C174 by 10:22 UTC, and later windows can correct settled sections | **[P]** At dispatch the GE writes the three sections from `git show cf8d2853a:` into `SPOT-CHECK/book/` and checks each against its sha256 in `SPOT-CHECK-DRAW.md` §3. The reviewer reads only these copies | Holds §2a's "before any later window" while the span runs |
| A3 | **Two stages.** §2a does not fix an order | **[P] Stage 1:** the reviewer reads the three sources and hands back its own list of what each carries; it has no book file yet. The GE saves the list verbatim with its sha256 and commits it. **Stage 2:** the GE releases the frozen sections, and the same reviewer compares | A comparison made after reading the reconstruction is anchored on it. Saving the list first makes "source first" a fact on record, not an instruction. Adds one hand-back |
| A4 | **Mode and reading list.** None of REVIEWER-INSTRUCTIONS' four modes fits. Its "What you read" (theory map, register, dependent chapters) is wider than §2a's | **[P]** The mode is "§2a spot-check". **The commission's reading list governs.** The parts of REVIEWER-INSTRUCTIONS that apply and those that do not are listed in the commission | §2a's "Not" list must hold. Instructions written for window reviews (tools, concept verdicts, report form) do not fit a direct comparison |

**A stated limit, not a decision point (formerly A5):** the reviewer reads no home outside the three sections. It reports a home as *wrong* only when the section itself shows it, and as *doubtful* otherwise. The GE records this as a verification limit, not a finding.

## B. Commission text

### B1. Stage 1 (sent at dispatch)

> **Commission: independent spot-check of reconstruction, consolidation S0597–S0621, stage 1 of 2 (EXTRACTION-ASSESSMENT-PLAN §2a)**
>
> **Role.** You are an independent reviewer in a fresh session. In two stages you compare three corpus sources directly with the book's reconstruction of them. In this stage you read only the sources. You do not edit, create or move any file. Independence here is process independence (you are not the author and see none of the author's working records), not personal independence.
>
> **Your agent definition.** It forbids `00-access/` and says the Professor saves your report. For this review the Principal has decided otherwise. You may open the frozen copies under `00-access/consolidations/S0597-S0621/SPOT-CHECK/book/` that stage 2 names, and nothing else under `00-access/`. Your replies are saved by the Governance Engineer. This commission governs on these two points only; every other limit of your definition stands.
>
> **What this is.** A **diagnostic sample**. Three sources can show failures; they cannot show that the other sources are reconstructed correctly. Do not generalise beyond the three.
>
> **What you may open in stage 1 (only these; no listing, search or wildcard outside them):**
> 1. The sources, each whole:
>    - S0601 `docs/knowledgeos/reviews/kernel/session2/S2-F011-altitude-test-on-determinism-two-results.md` (62 lines)
>    - S0613 `docs/knowledgeos/brainstorming/phase_measure_theory/20260825-204244_where-to-concentrate-measure-theory-vs-knowledgeos-definition.md` (278 lines)
>    - S0620 `docs/knowledgeos/brainstorming/phase_measure_theory/20260825-210750_phase-1-redefinition-what-phase-1-should-accomplish.md` (1,776 lines). Read it in consecutive parts of this file alone, never in one listing with another file, so that the line numbers are the file's own.
> 2. `docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.5.md` **L88–89** (§2 step 1a: the list of the kinds of knowledge a reconstruction covers, and "Across").
> 3. `docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`, whole, as limited below.
>
> **Do not open:** any book file (they come in stage 2, as frozen copies); the theory map, concept register, TODO or purpose files; window reviews, settlements, consolidation reports or briefs; the Professor's analyses; the Governance Engineer's records (anything under `00-access/`); git history; any other corpus file. If a source names another document, do not open it.
>
> **REVIEWER-INSTRUCTIONS in this commission (mode: "§2a spot-check", none of its four modes):**
>
> | | Parts |
> |---|---|
> | **Applies** | Role (testing validity and finding what was left out; wording only where it changes meaning) · Step 3's **Logic** and **Evidence** tests, to judge whether a derivation or interpretation is supported · the **Never** list · the working rules on reading each file whole, on evidence for your own claims, and on severity (critical / high / normal) · labels ([I] for your judgments) |
> | **Does not apply** | the review modes · "Always measure against the purpose" · "What you read" (this commission's list governs) · Step 1's ranked 10–15 line limit and its categories (use the step 1a kinds, no fixed length) · Step 2's marks against the theory map and register, the qualifier step (Part B) and the TODO check · the tools (R1, R2, R3, `proof_step_check.py`, the quote check) · concept verdicts · the six-part report and its word limit · the hand-back saved by the Professor |
>
> **Task, stage 1.** For each source, read it whole. Then write your own list of the knowledge it carries, by the kinds named at RULEBOOK L88, one line per item, with its source lines. Mark the items you judge most important. Then write one short paragraph per source on how its parts depend on each other (what supports what, what qualifies what). Hand the list back and **stop**. **The Governance Engineer saves it** verbatim, with its sha256, before you receive anything else.

### B2. Stage 2 (sent to the same reviewer after the stage-1 list is saved)

> **Stage 2 of 2.** Your stage-1 list is saved (sha256 given here at dispatch). You may now also open these frozen copies of the settled book: `docs/knowledgeos/knowlegeos_manual_theory_20261018/00-access/consolidations/S0597-S0621/SPOT-CHECK/book/` — §8.156 (S0601 is one of its five sources), §8.159 (S0613), §8.161 (S0620). In each, read the reconstruction subsection (.2, including its closing "Across" where there is one: §8.156 and §8.161) and the claims (.3), and nothing else. Also `RULEBOOK-v1.5.md` **L100–106** (§2 step 3). Every other rule of stage 1 stands. Do not change your stage-1 list. If the sections show that it was wrong, say so in the report.
>
> **Task.** Compare source and reconstruction directly, not by whether the reconstruction looks plausible. Your stage-1 list is an aid, not the only yardstick: return to the source for every case. Report concrete cases of each:
> - **correctly reconstructed** (the important cases, not every line);
> - **omitted** (a contribution the source carries that the reconstruction and claims lack). Only **source-supported** knowledge counts: stated, implied by the author's own reasoning, or distributed across the source's parts, each with its source lines. An inference you draw yourself beyond the source is **not an omission**. Report it, if at all, as your own [I], apart from the cases;
> - **distorted or narrowed** (stated wrongly, or with a qualifier, condition or scope lost or added);
> - **unsupported** (a derivation or interpretation the source does not support at the cited lines);
> - **wrong home** (a claim's stated home that the section itself shows does not fit; otherwise *home doubtful*, with the reason; you read no home outside these sections);
> - **relationships lost** (a link among the source's parts that the reconstruction breaks or drops).
>
> For §8.156, judge only what concerns S0601: its part of the reconstruction, "Across" where it speaks of S0601, and the claims that cite S0601 or should.
>
> **Report** (tables, not prose; say so if more is needed):
> 1. One table of cases: source · source lines · section and line · category (above) · kind (step 1a) · what the source says against what the book says (in your words; short quotations only where wording decides) · severity · label.
> 2. Per source, one line: the kinds the source carries that the reconstruction does not represent at all.
> 3. Items of your stage-1 list that the sections showed you had wrong or missed.
> 4. What you could not judge, and why.
> 5. Access record: every file opened in either stage, with line ranges; every search run; any deviation from this commission.
>
> **Rules.** No corpus or book text to any outside service. A case counts only with its source lines and section lines. You do not report your own time; it is taken from the session record. **The Governance Engineer saves** the report verbatim with its sha256.

## C. At dispatch and after (GE)

1. **Before stage 1:** the Principal's decisions on A1–A4 recorded verbatim.
2. **Between the stages:** the stage-1 list saved as `SPOT-CHECK/STAGE1-LIST.md` with its sha256 and committed. The frozen copies are written to `SPOT-CHECK/book/`, each checked against `SPOT-CHECK-DRAW.md` §3 (sha256).
3. **After stage 2:** the report saved as `SPOT-CHECK/REPORT.md` with its sha256. The access record is checked against §B. The cases go into the evaluation's Deliverable C and the extraction assessment (plan §2, §2b, §3), each given a cause under `V15-METHODOLOGY-EVALUATION-PLAN.md` §5b and labelled a diagnostic sample. Under §7 option (a), the report does not go to the adviser; counts and the GE's description may.

## D. Corrections to the first draft

| # | First draft | Corrected | Reason |
|---|---|---|---|
| 1 | A1: the Professor's model "not on record" | The trailer evidence; Sonnet recommended; option (b) added | Three files searched only; the commits carry the trailer |
| 2 | "Source first" as an instruction only, with the sections available from the start | Two stages; the list saved before the sections are released | An instruction does not make the order verifiable |
| 3 | "The rest of the section only where a claim points to it" | Removed: the reconstruction (.2) and claims (.3) only | Beyond §2a's reading list, and not flagged to the Principal |
| 4 | The reviewer reports its start and end time | Removed; time comes from the session record | REVIEWER-INSTRUCTIONS: the reviewer does not report its own time |
| 5 | "Verdicts, labels and working rules apply as written" | An applies / does-not-apply table; the GE saves the reports | As written, it imported concept verdicts, tools, the purpose file, a 10–15 line limit and the Professor's saving |
| 6 | Rulebook "L87–89" and a shortened list of kinds ending "the rest of that list" | L88–89 for step 1a, L100–106 for step 3; the reviewer reads the kinds at L88 | L87 is step 1, not 1a; a partial list risks narrowing the kinds |
