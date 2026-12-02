# Evaluation of Rulebook v1.5 as a knowledge-reconstruction methodology: report

| Field | Value |
|---|---|
| Status | **Phase 1, documentary, provisional** (the Governance Engineer, 2026-12-02). Sections A, B (documentary column) and H (inventory) state what the **text** of v1.5 requires, enables or leaves to judgement. They say nothing about how the research performed. C–G are pending their evidence |
| Plan | `V15-METHODOLOGY-EVALUATION-PLAN.md` (accepted, addendum 2026-12-02T10:54:46Z); phase 1 authorised (addendum 2026-12-02T11:01:36Z) |
| Basis | `RULEBOOK-v1.5.md` read whole (326 lines); `REVIEWER-INSTRUCTIONS.md` read whole; STAGE-EVENTS of C162–C174 for counts only |
| Check | `checks/check_v15_evaluation_mandate.py` M36–M45 test this report's **structure, not correctness**. Correctness needs substantive review |
| Labels | [V] checked in the text · [I] interpretation · [U] not established · [P] proposed. Every finding here is documentary, provisional |

## A. v1.5 methodology assessment (documentary, provisional)

### A1. Explicit methodology, by area (mandate §3A)

| Area | What v1.5 requires | Where | Documentary observation |
|---|---|---|---|
| Source reading | read in index order; `full` for any source carrying theory, read whole; `skim` only for purely operational sources; window limits; the order read → draft and commit → step 1 | §2 step 1, §3 | [V] The rule says what to read and in which order, not how to read for understanding. [V] Reading itself leaves no record beyond start and close stamps, which record order (window notes, C167, C168). Reading is checked only through its outputs |
| Knowledge extraction | reconstruct the source's knowledge on its own terms, before mapping; no homes or lineage readings in the reconstruction | §2 step 1a | [V] The rule is explicit and puts reconstruction before integration. [V] v1.5 itself marks it "possible deficiency, evidence thin": not shown to improve extraction (OQ-1) |
| Categories of knowledge | the step 1a list (concepts and definitions … knowledge no existing home can take), the "one home" of what extraction covers | §2 step 1a | [V] A list of kinds, not a procedure for finding them. [V] "Distinctions" is not on the list, though the reviewer's step-1 categories include it (REVIEWER-INSTRUCTIONS, step 1). [V] The author's central problem or purpose is not named either |
| Provenance and evidence | labels Src / Ded / Int / Hyp / Ext; quotes with anchors; references; the allowed list; support counted by lineage ("not shown independent") | §4, §2 step 3a.3, §2 step 5–6, §7 | [V] Dense and explicit; much of it is mechanically checked (quote check, `close_source.py`). [V] The quote check tests quotation accuracy, "never support" (§2 step 8) |
| Qualifications and uncertainty | [P1]; qualifiers travel with the claim (a closed set); scope before recording; four kinds of generalisation; "limitations and uncertainties" in step 1a | §0, §4, §2 step 1a, §2 step 8, §6 step 2 | [V] The most heavily instrumented area: Part A (a tool) plus Part B (the reviewer, by hand). [V] v1.5 calls Part A "an aid, not a safeguard" (4 of 59 flags confirmed) |
| Reconstruction of reasoning | "arguments and reasoning, kept connected as the source connects them"; "derivations"; "mechanisms and explanations" | §2 step 1a | [V] Required as a kind, with no instrument aimed at it before the consolidation. X-3's "argument fragmented" and "mechanism misread" count misses afterwards. [I] Stated, not structured |
| Relationships and dependencies | "relationships and dependencies among its parts" (within a source); "Across" (between the window's sources); dependencies of sections (in the book); the dependency graph (explicit references only) | §2 step 1a, §2 step 8, §12d | [V] Three levels are named. [V] Within a source, nothing checks it before review. The extraction plan §3 notes that blind inventories rarely list relations (a verification gap). OQ-4: cross-source contradictions may be lost in the per-source form |
| Contradictions | "contradictions and tensions, including the source against itself"; Across; forks with their types | §2 step 1a, §5 | [V] Explicit. The fork rule (§5) is strong: factual, definitional and normative are kept apart, and undecided forks stay open |
| Source-to-theory mapping | search the book by script, top 5 hits marked same / extends / different; extend an existing home; repeated material handled by lineage; verdict words against homes | §2 step 3, §2 step 3a, §0 OQ-2 | [V] Explicit, with a defined defect in both directions (a missed home; a home misapplied or a source narrowed). [V] v1.5 notes that the 16 missed homes at S0571–S0596 have no established cause |
| Theory development and integration | challenge by type (countermodel, contradicting observation, boundary cases, decision-maker); falsifiers; prior work corpus-first; theory turns; forks; generalisation rules | §2 step 2, §2 step 4, §4, §5, §12b | [V] The derivation side is well structured. [V] Integration has no check of its own: OQ-2 is open, and "citation is not shown to be integration" (§0). This is register RQ-08 |
| Review and verification | a blind inventory first; completeness; validity; window reviews; consolidations with paired readers, integration review, concordance, planted gaps; whole-book reviews | §6, §12, §12b, §12c; REVIEWER-INSTRUCTIONS | [V] The largest part of the method. [V] Its own limits are stated: inventories are samples (OQ-1); "different model adds" is untested; conformance of the model pairs is unverified (§12) |
| Correction and self-correction | challenge attempts recorded, **"not used to rewrite claims before review"**; corrections in the settlement, made against the source, with R3; reopening a settled section only by a finding, a fork or a changed dependency; re-reading on reaching an out-of-order source | §2 step 2, §6 step 5, §2 step 3, §3 | [V] Correction is **review-triggered by design**: before review, the Professor records doubts but does not rewrite. See A3 |
| Settlement and consolidation | every finding disposed of, with "resolved when"; R3 on every correction; X-2 rows for citation edits; consolidation every 25 sources, enforced by the tool; carry list | §6 step 5, §12, §13 | [V] Explicit and tool-enforced (the gate). [V] X-2's record is an experiment; its evidence is pending the X-2 case analysis |

### A2. Implicit intellectual work (mandate §3B)

| Capability | What the text gives | Documentary reading |
|---|---|---|
| Recognising the **central problem** the author addresses | §4 "plain language" first; step 1a "what is new in it"; the reviewer's ranked inventory | [V] Not named in step 1a. [I] Enabled, not structured |
| Reconstructing the **argument, not isolated statements** | step 1a "kept connected as the source connects them" | [V] Explicit as a kind; no instrument before the consolidation. [I] Stated, not structured |
| **Assumptions and implicit knowledge** | step 1a "assumptions and conditions"; "knowledge carried by a table, schema, count or omission" | [V] Explicit; the second item reaches implicit knowledge carried by form |
| **Concept dependencies** | step 1a "relationships and dependencies among its parts"; §2 step 8 dependencies in the book | [V] Explicit at both levels; verification weak within a source (A1) |
| Recognising **unformulated distinctions** | the reviewer's step 1 "distinctions"; step 3 "two meanings merged into one?" | [V] Absent from the rulebook's list; present in the reviewer's instructions. [I] Left to judgement on the Professor's side |
| Separating the author's **claim, evidence, interpretation, speculation** | labels Src / Ded / Int / Hyp classify **the book's** claims; step 1a "limitations and uncertainties" | [V] No rule asks the reconstruction to mark the epistemic status of the author's own statements. [I] Enabled, not structured |
| Discovering **relations among parts** | as concept dependencies | [V] Explicit; [V] the inventories rarely list relations (extraction plan §3) |
| Recognising **contradictions and tensions** | step 1a; §5 | [V] Explicit, including the source against itself |
| Identifying **consequences** | step 1a "implications and justified inferences, marked Int or Ded"; §2 step 2 | [V] Explicit, with labels |
| Determining **placement** of new knowledge | §2 step 3; 3a; 1b unhomed | [V] Explicit, tool-supported search; the effectiveness of the search is unestablished (§2 step 3 guidance) |
| **Reconsidering existing theory** | §2 step 3 (reopen only by a finding, a fork or a changed dependency); §2 step 8 claim-by-claim reassessment; §5; §12b | [V] Explicit routes exist. [U] Whether the Professor may raise a finding against settled text on its own initiative is not stated; the text names review findings |

### A3. Self-correction against the mandate's seven-step cycle (§8)

| Step | In v1.5 | Where |
|---|---|---|
| 1 Initial reconstruction | present | §2 step 1a |
| 2 Recognition of uncertainty or omission | present: labels, challenge records, open items, unhomed entries | §4, §2 step 2, §2 step 7, §2 step 1b |
| 3 Return to the source | present after review ("corrections are made against the source"); before review only through the challenge attempts | §6 step 5, §2 step 2 |
| 4 Reconsideration | present, in the settlement | §6 step 5 |
| 5 Revision | present, in the settlement; **not before review** ("not used to rewrite claims before review") | §2 step 2, §6 step 5 |
| 6 Re-evaluation of the revision | present: the next brief lists the previous settlement's changes in full; X-2 rows checked by the next reviewer | §2 step 9, §13 X-2 |
| 7 Correction history | present: change log, provenance annotations, settlement records | §4, §6 step 5 |

[I] The cycle is complete on paper, but its trigger is external: the review. A self-initiated return to the source before review is limited by design. That protects the reviewer's object from moving, and it puts the burden of finding errors on the reviewer. Whether this costs quality is a phase-2 question (self-found defects such as C166's anchor offsets show it happens in practice and is recorded, not edited).

### A4. Documentary observations carried to phases 2 and 3 (none is a finding yet)

1. [V] The text names **what** to extract in detail, **how** to verify it in detail, and **how** to read and reconstruct very little. Whether the second is a gap is a question for evidence: one case does not establish it (plan §5b).
2. [V] Two kinds are missing from step 1a's list: the author's central problem and unformulated distinctions; plus the epistemic status of the author's statements. Each is a candidate for evidence, not a recommendation.
3. [V] The verification weight lies on fidelity and qualifiers (P1), the best-instrumented area. Relations within a source and integration (OQ-2) are the least instrumented.
4. [V] v1.5 is candid about its own limits: OQ-1–OQ-5, "possible deficiency", "untested", "not verified". The evaluation builds on these rather than restating them.

## B. Research capability matrix (documentary column; evidence column after C)

| Dimension | Support in the text | Verification in the text | Where | Note |
|---|---|---|---|---|
| Discovery | explicit rule | partly verified | §2 step 1a, §3; blind inventory, coverage (§12), X-3 | inventories are samples of about 10–15 items (OQ-1); X-3 is a lower bound |
| Understanding | explicit rule | partly verified | §2 step 1a, §1 ("the meaning must"), [P4]; step 2 DISTORTED, step 3 Evidence | argument structure required as a kind, not instrumented before the consolidation |
| Connection | explicit rule | unverified | §2 step 1a, Across, §2 step 8, §12d | within a source, nothing checks relations before review; OQ-4 open |
| Analysis and derivation | explicit rule | verified | §2 step 2, §2 step 4, §4 labels and generalisation; reviewer step 3 (proof-step tables) | strongest on validity; overlooked derivations are counted only by X-3 |
| Integration | explicit rule | unverified | §2 step 3, 3a, 1b; OQ-2 | placement has a rule and a search; integration completeness has no check (RQ-08) |
| Self-correction | enabled, not structured | partly verified | §2 step 2, §6 step 5, §2 step 9, X-2 | review-triggered by design (A3) |

*Evidence column:* pending (P2: spot-check, X-2 case analysis, X-3 evaluation, workload).

## C. Evidence and defect analysis

**Pending** (P2). Inputs: the spot-check (stage 1 dispatched 2026-12-02, report pending), the X-2 case analysis, the X-3 evaluation, the planted-gap result, the GE audits. Each failure case will get a cause under plan §5b.

## D. Throughput and quality

**Pending** (P2). Inputs: `MEASUREMENT-PLAN-S0597-S0621.md`, STAGE-EVENTS, the usage fields (access [U]).

## E. Gap ranking over the v1.6 register

**Pending** (P3).

## F. Recommendations for the v1.6 register

**Pending** (P3).

## G. Principal decision package

**Pending** (P3).

## H. Administrative efficiency (inventory: documentary, provisional)

Value classes are the GE's **provisional** reading of each requirement's protection, from its text and origin. Costs come in P2, and simplifications in P3 with the eight fields (plan §5a). "Performer" is the performer axis (a hypothesis under RQ-11): who does the work now → who could. Counts [V] are from STAGE-EVENTS of C162–C174 and from the decision record.

| ID | Requirement | Where | Protects | Value class [P] | Performer now → could | Note |
|---|---|---|---|---|---|---|
| H-01 | Draft committed with a draft event before step 1 | §3, §10 | blindness of the inventory (proves order) | essential control | AI → machine (event written by the commit tool) | already partly scripted (S-2) |
| H-02 | STAGE-EVENTS.tsv per window | §2 step 8, §3 | order of work; stage times | essential control | AI and machine → machine | stamps prove order, not duration; their value as time data is limited |
| H-03 | WINDOW-NOTES.md (sizes, similarity, searches, deviations) | §4 | traceability of the window's administration | useful administration | AI → machine for sizes, similarity and gate; AI for judgements | mixed record: a candidate for splitting the generated part from the judged part |
| H-04 | W10-DEPENDENCY.md per window | §3 | which open questions a window relies on | useful administration | AI | short; value depends on open questions reached |
| H-05 | CHECK-REPORT generated (R1, R2, quote, mechanical, QC) | §2 step 8 | mechanical defects | automatable administration | machine (runs) + AI (dispositions) | [V] regenerated 3–8 times per window, C162–C174 |
| H-06 | Qualifier check Part A and the disposition of every flag | §2 step 8 | dropped qualifiers (aid) | pending evidence | machine + AI | [V] 4 of 59 flags confirmed (§2 step 8); the cost of disposing of false alarms falls on AI (plan §1 item 11) |
| H-07 | Qualifier check Part B, by hand | §6 step 2 | fidelity ([P1]) | essential control | AI (reviewer) | the safeguard Part A is not |
| H-08 | R2 dispositions (tier A–D candidates) | §2 step 8; REVIEWER-INSTRUCTIONS step 3 | undefined terms | useful administration | machine + AI | [V] tier D counted per window (for example 23 at C162, 27 at C167); cost per disposition not measured |
| H-09 | Step-2 briefs | §6 step 1 | the reviewer's inputs | automatable administration | machine (`window_briefs.py`) + AI hand-correcting → machine | [V] every window C162–C174 records a brief written or corrected by hand |
| H-10 | Settlement: disposition and "resolved when" for every finding | §6 step 5 | correction discipline; traceability | essential control | AI | |
| H-11 | R3 on every correction, every output line disposed of | §6 step 5 | knock-on effects of a correction | essential control | machine + AI | |
| H-12 | X-2 settlement-edit rows | §6 step 5, §13 | fidelity of settlement edits | pending evidence | AI | [V] at S0597–S0621, 8 defects in settlement-edited text, none caught by the rows (register RQ-01); the X-2 case analysis decides |
| H-13 | Per-window measures (harness time by category, findings by class, per-1,000-line rates, similarity, restatement counts) | §10 | measurement of the method | useful administration | AI → machine for counts | time categories rest on stamps that record order only (H-02) |
| H-14 | Two commits per window; a session-log line per review; CONTEXT only when the state changes | §10 | history; working state | useful administration | AI → machine for routine commits | |
| H-15 | Chapter summaries, themes, index rows, map lines restating claims | §4 | navigation | useful administration | AI | OQ-3: restatements are where qualifiers drop; the cost includes the checks they need (H-06, H-07) |
| H-16 | Handover per span (X-1) | §13 | continuity across sessions | useful administration | AI | the clarification of 2026-12-02 lives in the handover (§8 there): one home, referenced |
| H-17 | Carry list per consolidation | §12 | coverage continuity | essential control | AI | |
| H-18 | Term-usage concordance (10–20 terms) per consolidation | §12 | term consistency | useful administration | AI → machine for retrieval, AI for judgement | |
| H-19 | Planted-gap test every second consolidation | §12 | measures detection | essential control | AI (GE) + human (custody) | |
| H-20 | Report opens with its starting context | §6 step 3 | influence of project rules (K10) | useful administration | AI | |
| H-21 | The decision record: each decision verbatim with the real time | §14 (record); GE role | decision traceability | essential control | AI (GE) | [V] 202 addenda; the standard instruction is repeated verbatim in 27 of them. Verbatim recording is the control; the restated adviser summaries are useful administration and could be referenced |
| H-22 | `.claude/CONTEXT.md` lane entries | §10; CLAUDE.md | current working state | pending evidence | AI (GE, Professor) | [V] 645 KB file; the session hook injects a short preview only. Superseded entries are kept in the file; how much of it reaches a session, or is used, is not known [U] |
| H-23 | Session logs | CLAUDE.md (repository rule) | history of work | useful administration | AI | overlaps CONTEXT and the decision record for decisions; a candidate for "reference, not restate" |
| H-24 | The GE's check scripts for its own documents (RED, then GREEN) | the Principal's TDD instruction | structure of governance documents | useful administration | AI (GE) → machine | they test structure, not correctness (adviser, 2026-12-02); the cost is the GE's tokens |
| H-25 | Adviser relays: the Principal pastes advice, the GE answers with disagreements, records and commits | the lane's working practice | the Principal's authority; challenge of the method | essential control (the decision); useful administration (the form of each answer) | human + AI | the Principal's attention per relay is not recorded (plan §5a, proxies) |

[I] At this stage the inventory shows three patterns, each for P2 to measure: (1) **mixed records** (H-03, H-13) that combine generated facts with judgements; (2) **tools whose output AI must correct** (H-05, H-06, H-09), where net benefit depends on precision; (3) **restatement** (H-15, H-21's summaries, H-22, H-23), where one home plus reference may cost less than repeated text. None of these is yet a recommendation.
