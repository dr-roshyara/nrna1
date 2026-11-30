# The rules examined: logic, separation of concerns, simplicity

| Field | Value |
|---|---|
| Status | **Analysis by the Governance Engineer** on the Principal's request (2026-11-30: "check the rules again with leonardo da vinci mindset , seperation of concerns , logically"). **Input for the post-pilot rulebook revision; it changes nothing now** |
| Examined | `RULEBOOK-v1.4.md` (170 lines), `WORKING-INSTRUCTIONS-IN-FORCE.md` (33 rows), against current practice |
| Labels | **[V]** checked in the text or the records · **[I]** interpretation · **[U]** not established |

## 1. Method

Three questions, in the spirit asked for: **observe** what the rules say against what is actually done (*saper vedere*); **separate** what each rule is about; **simplify**: find the few principles the many rules apply.

## 2. Logical findings: where the rules contradict themselves or practice

| # | Finding | Evidence | Consequence |
|---|---|---|---|
| L-1 | **The rulebook says it is the only rulebook, but it is not.** "This is the one rulebook: nothing outside it and REVIEWER-INSTRUCTIONS carries a rule" (L6), yet 33 working instructions carry rules in a separate index | L6; the index | The rules violate their own "one canonical home" principle (L33) |
| L-2 | **History is banned from the theory text, yet a third of new sections is history.** "Revision history lives only in the change log; no revision tags or correction notes in the theory text" (L88) | L88; header and review-history notes ≈ 34% of §8.136–§8.143 | The pilot's S-1 does not change a rule; it **enforces an existing one** |
| L-3 | **Consolidations: the rule asks for two independent reviewers, practice gives one reviewer per share.** "two reviewers on different models, independently" (L149); practice since S0428: six to eight reviewers, each on a different part, then one integration | L149; commissions A–H | No part of a consolidation is reviewed twice independently; whether models differ is [U]. Either the rule or the practice should change, knowingly |
| L-4 | **The planted-gap rule names roles and steps that practice replaced.** "Plants are made by the Principal or the Rule Reviewer", "the Professor freezes the working book" (L151); practice: the GE plants and builds the copy (K1, protocol (a)) | L151; K1 | The rule text no longer describes what is done |
| L-5 | **"Per-source timing is not used" (L136), yet K5, K9 and the pilot measure per source** | L136; K5, K9 | Two rules point opposite ways |
| L-6 | **The window size lives in three places:** L81 (5 + 3), W2 (5, ≈4,000 lines), W3 (up to 10 in a series) | L81; W2; W3 | A reader must combine three texts to know one number |
| L-7 | **A stale clause:** "until the tool carries the check, the Professor checks the count" (L145); the tool now enforces it | L145; `close_source.py` | Dead text |
| L-8 | **My own error, corrected here:** the W12 proposal said counting support by lineage was not a rule. It is, for generalisations: "Sources with a shared origin count as one line" (L91). W12's point 3 extends it to all support; it does not create it | L91 | W12 §1 is corrected accordingly |

## 3. Separation of concerns: what the rules are about

Today one document mixes six concerns, and one concern is spread over several documents [V]:

| Concern | What it governs | Where it lives now |
|---|---|---|
| **E. Epistemic** (what makes the theory correct) | labels, scope, generalisation, falsification by type, forks, verdict statuses, canonical homes | §1, §2.2, §4, §5, §6.4 (L119), W11 |
| **W. Workflow** (how the theory is built) | reading order, windows, core loop, theory turns, consolidations, milestones | §2, §3, §12, §12b, §12c, W1–W4, W9, W10, T1–T3 |
| **Q. Assurance** (how it is checked) | review, R1–R3, quote check, dependencies, concordance, mechanical checks, planted-gap tests | §2.8, §6, §12, §12d, K6, K7, K1, REVIEWER-INSTRUCTIONS |
| **S. Access and independence** | allowed list, sealed material, git, outside services, disclosure | §7, A1–A8, K10, D-T2 |
| **R. Records and measurement** | session lines, time records, summaries, metrics | §10, W6, K2–K5, K9, K11 |
| **G. Governance** | authority, decisions, rule changes, optimisation at fixed points | §1 L45, §7, the decision record |

Rules also carry their **history** inside the rule (W3's row is a paragraph of dates and trial names). History belongs to the decision record; the rule should say only what holds now.

## 4. Simplicity: few principles, many applications

Most rules are applications of five principles [I]:

1. **Never state more than the evidence** (L89, L90, L91, §2.2, the verdict statuses). The qualifier blind spot, the rejected ledger and one-voice counting are all this principle. **Assurance should test it directly** (O-3), rather than through many separate checks.
2. **One fact, one home** (L33, L96). Applied to the theory, but not yet to the rules themselves (L-1).
3. **Independence makes a check worth something** (blind inventory, frozen copy, access rules, process independence L112). L-3 is a gap in this principle.
4. **The source decides** (L43, L115). Faithful report first, then judgement.
5. **Change by evidence, at fixed points** (L45). The pilot follows it.

A rulebook organised as **five principles plus their applications by concern** would be shorter, and each rule would show why it exists.

## 5. Proposals for the post-pilot revision (v1.5), not now

1. **One rulebook, by concern** (E, W, Q, S, R, G), with the working instructions folded in; the index retired; history left in the decision record.
2. **The five principles first**, each rule citing the principle it applies.
3. **Resolve L-2 to L-7** in the text: enforce L88 (the pilot tests how); decide L-3 knowingly (two independent reviewers on part of the scope, or the per-share design stated as the rule); L151 matched to K1; L136 matched to K5; one window rule; L145's dead clause removed.
4. **W12** (repeated material) as an application of principles 1 and 4, with L91 as its base.
5. **Reviewer instructions and the brief template** stay separate documents (they are for other readers), each citing the rulebook rather than restating it.

## 6. What needs attention before the revision

Only **L-3**, because it bears on review independence now. Recommendation: no change during the pilot; the GE reports at the next consolidation whether its reviewers ran on different models, and the Principal decides at the revision.

## 7. L-3 compliance, established (2026-11-30, on the Principal's adoption of the adviser's request)

| Question | Answer | Evidence |
|---|---|---|
| Does practice meet "two reviewers on different models, independently" (L149)? | **No, on both counts.** Every v1.4 consolidation checked (S0303–S0327 to S0503–S0527) assigns **one reviewer per part**, plus an integration reviewer; both reviewer agents are defined on the **same model** (`model: opus`); reviewers disclose sharing "the model family of the lane" | SCOPE coverage plans; `.claude/agents/kos-lane-reviewer.md`, `kos-theory-reviewer.md`; REPORT-A S0503–S0527 L37 |
| Is the per-part design an approved interpretation? | **No decision approves it.** The Principal approved each consolidation's briefs, and the GE's G1–G7 checklist never tested L149, so the deviation was approved implicitly, never consciously | decision record (no entry); brief template §1.3 |
| Are the reviewers independent in the rule's sense? | **In process, yes** (blind, separate sessions, no shared reports); **in model, no**; **in the "two looks at the same part" sense, no** | as above |
| Mitigation | The planted-gap series measures detection **under the design actually used** (blind S0402 2/4 · S0452 3/4 · S0502 3/4); single models per run may be overridden at dispatch [U] | PLANTED-GAP-RESULT files |
| Theory turns (A8: "two kos-lane-reviewer on different models") | Same agent definition; whether the model was overridden at dispatch is [U] | agent files |

**Status:** a deviation since at least S0303, now known. The S0503–S0527 audit is already completed and its settlement approved; the clarification is retrospective.
