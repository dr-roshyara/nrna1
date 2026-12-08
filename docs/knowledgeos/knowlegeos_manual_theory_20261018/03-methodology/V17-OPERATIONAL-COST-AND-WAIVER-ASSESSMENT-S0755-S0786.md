# Rulebook v1.7: operational cost and waiver assessment, consolidation S0755–S0786

| Field | Value |
|---|---|
| Status | **Recommendations for the Principal's decision** (instruction 2026-12-08T20:29:54Z). Nothing here waives a requirement or amends the Rulebook. |
| Prepared by | the Governance Engineer (session nrna1-ba), 2026-12-08, from the M7 evidence (`03-methodology/MEASUREMENT-SHEET-X7-S0755-S0786-20261208.md`) |
| Check | `03-methodology/checks/check_v17_waiver_assessment_s0755_s0786.py` (form only), committed before this file |
| Labels | **[V]** recomputed from the records by the M7 check · **[I]** interpretation (the GE's; the GE is a party to the process) · **[U]** not established |

**The question.** Why did the consolidation take so long under v1.7, and what can be stopped, simplified or redesigned without losing completeness, correctness or intellectual quality?

**The short answer [I]** *(updated after the decision of 2026-12-08T21:07:01Z)*. Three causes: necessary intellectual work (protect); process overhead in a serial chain (reduce); and **misclassified work**: a book-wide relabelling of one term, "A1", which reached 73 book files outside the reviewed scope, run through the full conceptual cycle (redesign, W11). Of 109 changed book files, 94 are claim sections and 15 copies or records; 73 were touched only in Parts 5–6 (`03-methodology/M7-PER-FILE-EFFORT-S0755-S0786.tsv`). Most of the elapsed time was waiting in a serial chain, and most of the extra rounds found no new research defect. The research itself (reading and integration) and the conceptual verification earned their cost. The overhead sits in four places: verification units too large to read whole, followed by send-backs; a full cycle per chapter-sized Part; a hand-written check and record for every step and every decision; and procedural questions routed to the Principal.

## 1. Where the effort went

- **Time [V].** Active time was GE `m7 ge active h = 2.2`, Professor `m7 professor active h = 2.7`, agents `m7 agents active h = 4.2`, in a span of about 28 hours. The Professor waited `m7 professor waiting h = 24.5`, of which `m7 professor waiting night h = 8.0` was at night. The 23 questions to the Principal stood open `m7 principal wait h = 21.6`, of which `m7 principal wait night h = 8.0` was at night.
- **Tokens [V].** Review `m7 tokens M review = 26.8`, integration `m7 tokens M integration = 3.0`, proposal `m7 tokens M proposal = 3.6`; the six Parts about 54 M, of which Part 6 with its fix rounds `m7 tokens M part 6 = 18.0`; total `m7 tokens M total = 87.5`.
- **Activity [V].** `m7 book commits = 14` touched the book (`m7 book lines added = 511`, `m7 book lines removed = 452`) out of `m7 commits = 172`. Checks and gates took `m7 checks commits = 63`; the decision record `m7 decisions commits = 22`; the session log `m7 logs commits = 39`.
- **Rework [I].** M7.4 records 12 extra rounds: 5 for reading not done (R1–R4, R6), 1 for context exhaustion (R7), 4 GE errors (R8–R11), 1 editor error (R12), and 1 that a real defect caused (R5, the A1 lines Part 5 missed). The causes are the GE's readings; the independent review has not yet checked them.

## 2. Necessary work and avoidable overhead

- **Necessary [I].** The review and integration reading (about 30 M tokens), where the corpus is read and the defects of §8.199–§8.204 were found, is the research. So is the conceptual verification: it first caught all 19 documented research findings, including P6-61, a fix that changed a line's meaning. P6-61 shows why a string check alone is not enough.
- **Avoidable [I].** 11 of the 12 extra rounds found no new research defect. Most of the 28 hours was waiting, because each step waited on the previous one: Professor → GE check → Professor → verifier → GE → Principal → GE → Professor. The control apparatus (63 check commits, 22 decision commits, 39 log commits) is larger than the book change it governs (14 commits).
- **The DDD reading [I].** A defect lives in a *claim and its copies* (title, index row, map line, summary). That is the claim's consistency boundary, its aggregate. The process cut the work by *document*: Parts by chapter, verifier scope by file list. So each unit was larger than what was changed, larger than one session can read whole, and its restatement copies were checked again in each Part. Cutting the work at the claim's boundary removes the send-backs at their source.

## 3. Which controls found research defects

| Control | Origin | Documented research defects first caught | Label |
|---|---|---|---|
| Independent conceptual verifier | Rulebook v1.7 §6 | 19 (16 conceptual, 2 wording, 1 citation, by the GE's class) | [V] count, [I] class |
| GE gates and fix checks | Principal decisions 2026-12-08T05:58:31Z, 12:44:47Z | 0; caught 2 defects in themselves (G6, W6) | [V] |
| Send-back for "read everything listed" | Principal decision 2026-12-08T12:44:47Z | of 6 supplements, 1 changed judgements (Part 5's second); 4 state no change; 1 not established | [I]: the GE read only the lines that state the result |
| Mechanical tools, R3, flag dispositions | Rulebook v1.7 §2, §6 | none recorded as first caught | [U]: absence in the records is not proof of no value |
| Hand review of restatements | Rulebook v1.7 §6 | not separable from the verifier's reading | [U] |
| Principal decisions | Principal | 3 substantive readings (06:53:52Z, 15:09:06Z, 18:23:12Z); 7 of the Principal's own authority | [I] |

## 4. Recommendations

Origin: *Rulebook v1.7 §n* (a binding requirement); *Principal decision* (added by a decision); *GE or Professor procedure* (introduced in execution); *redundant* (it repeats another control).

| ID | Activity | Origin | Observed cost | Observed benefit | Recommendation | Risk | Replacement | Label |
|---|---|---|---|---|---|---|---|---|
| W1 | Independent verification of conceptual changes | Rulebook v1.7 §6 | agents' 4.2 active hours; 13 verifier documents | first caught all 19 research findings, P6-61 included | retain | — | — | [V] |
| W2 | Send a report back until the verifier states "read everything listed" | Principal decision 2026-12-08T12:44:47Z | 5 extra rounds, each a decision and a wait | 1 of 6 supplements changed a judgement | redesign | an unread item hides a defect | size each verification unit so one session can read it whole; the verifier names any unread item; only unread items that touch a changed claim go to a second small unit, with no decision needed | [I] |
| W3 | Parts cut by chapter, run one at a time, each with commission, gate, verifier and fix round | Principal decision 2026-12-08T05:58:31Z | 6 full cycles, about 54 M tokens | defects sit in claims, not chapters | redesign | a unit cut wrongly misses a copy | the unit of work and of verification is one changed claim with its copies; units batched to a reading budget and run in parallel | [I] |
| W4 | A hand-written check per gate, fix round, commission and decision | GE or Professor procedure | `m7 checks commits = 63` | 0 research defects first caught; 2 defects in the checks themselves | automate | a generic script misses a Part-specific rule | one reusable gate (fixes applied exactly, nothing else changed, tools run, copies carry the new wording) fed by a small input file per unit | [V] |
| W5 | Questions to the Principal on routing, form and accepting reports | Principal decision 2026-12-08T12:44:47Z | about 13 of 23 decisions; most of the 21.6 h a question stood open | the Principal sees every limit | delegate | an accept-with-limits that matters goes unseen | a standing default: the GE accepts a report that has no not-faithful finding and no change of meaning, and lists every such acceptance in a daily digest; the Principal keeps authority, substantive readings and any limit on a conceptual change | [I] |
| W6 | A separate check commit, record commit and session-log commit per decision and step | GE or Professor procedure | `m7 decisions commits = 22` plus their checks; `m7 logs commits = 39` | timed, verbatim provenance | combine | a verbatim answer lost | one append-only decision-log entry (verbatim, timed), committed with the work it governs; one session-log commit per session | [V] |
| W7 | Saving each report verbatim with its sha256 | Rulebook v1.7 §6 | one commit per report | provenance, which made this assessment possible | retain | — | — | [V] |
| W8 | Triage into conceptual, copy and form items; the verifier for conceptual items only | Principal decision 2026-12-08T13:36:40Z | — | focused the verifier from Part 5 on | retain | — | — | [I] |
| W9 | Restatement copies (index, map, summary, title, change log) edited and checked by hand | Rulebook v1.7 §4 | Part 6's 96-row fix round was mostly copies; `m7 tokens M part 6 = 18.0` | dropped qualifiers in copies are a recurring defect (P1) | redesign | navigation copies lost or stale | generate the copies from the claim (the P2 generator already decided for the next window), so they are never edited or verified by hand | [I] |
| W11 | A book-wide relabelling of one term run as conceptual Parts: commission, gate, verifier, send-back and fix round for every occurrence | Principal decision 2026-12-08T14:13:24Z | 73 files outside the review; Parts 5–6 took 2.37 of 9.81 active hours (an upper reading, M7.11) and `m7 tokens M part 6 = 18.0` | 5 of the 147 judged occurrences needed a reading other than the rule's default or were faithful in part (P6-40, P6-43, P6-45, P6-46, P6-61) | redesign | a meaning change inside a relabelling passes unseen | a terminology pass of its own (approved 21:07:01Z): the term's readings decided once in the model; each occurrence classified by a written rule; a script applies the rule's default cases; non-default and ambiguous occurrences go to manual review and to the verifier; exhaustive mechanical checks; the verifier checks the rule and a sample of default cases; its own change record | [I] |
| W10 | Mechanical tools run per Part, with a disposition per flag | Rulebook v1.7 §2 | dispositions in every Part record | none recorded as first caught | automate | a real flag drowned among false ones | run once per consolidation on the final state; dispose only of flags on changed lines | [U] |

**W11 in DDD terms [I].** "A1" was one overloaded term carrying three concepts (recognized, as-form, de jure). Splitting it is a model decision, taken once. Placing each occurrence under one of the three is a classification by a rule: Part 6's record shows 43 recognized, 2 de jure and 1 as-form among 47 edits. It is not an exact text replacement, so the script handles only what the rule decides by default, and the verifier's effort goes to the rule and to the residue, not to every file.

**Not recommended for waiver [I]:** reading the sources whole in review; independent verification of conceptual changes; provenance (verbatim reports, timed decisions); access limits on protected material; recording open questions instead of closing them silently.

**The model these recommendations point to [I]:** the Professor researches and edits → automated checks → independent verification sized to the changed claims → the Principal decides only authority and substantive questions. One activity, one purpose, one responsible role, one source of evidence.

## 5. A narrow independent review

In place of the paused broad commission (its check `03-methodology/checks/check_m7_verifier_commission_s0755_s0786.py`, `2de3e5123`, stays committed and failing; no commission was written). One fresh session, about 110 KB to read whole: the six verifier supplements and the 23 decision addenda in the window. It validates only the evidence behind the three most consequential recommendations:

1. **W2:** for each supplement, did it change a judgement, a fix or a disposition? (yes, no, not established)
2. **W5:** for each decision, was it authority, substantive, acceptance or procedural, and would W5's default have settled it? (or not established)
3. **W3 and W2:** for each extra round R1–R12, do the records show that it found a new research defect? (yes, no, not established)

It receives no GE reading. Its answers stand beside the GE's and are not merged. The commission and its check are shown to the Principal before anything is sent.

## 6. Limits

- One consolidation. The causes, classes and benefits are the GE's [I], and the GE is a party to all of them (R8–R11 are its own errors).
- The supplement results in §3 rest on the lines that state each supplement's result, not on a whole reading. The narrow review checks them.
- Absence of a documented catch is not proof that a control has no value (§3: R3, mechanical tools, hand review).
- This assessment covers the operational window to the hold. Why the making of v1.7 itself took so long is a separate question.
- The S0755–S0786 hold stands; S0787 stays closed.

No waiver and no Rulebook amendment is made by this assessment.
