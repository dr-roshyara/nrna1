# Rulebook v1.5: KnowledgeOS theory research (CANDIDATE)

| Field | Value |
|---|---|
| Status | **CANDIDATE by the Governance Engineer for the Principal's decision**, revised 2026-12-01 in the improvement round (decision record 2026-12-01T21:52:57Z) corrected after the independent review (`RULEBOOK-v1.5-INDEPENDENT-REVIEW.md`, F-01 to F-23), and corrected again after the re-review and the semantic review (`RULEBOOK-v1.5-RE-REVIEW.md`, N-1 to N-8; `RULEBOOK-v1.5-SEMANTIC-REVIEW.md`, S-01 to S-20), as directed 2026-12-01T22:43:23Z. **Not in force.** Rulebook v1.4 and `WORKING-INSTRUCTIONS-IN-FORCE.md` stay in force until the Principal approves this text |
| Replaces, once approved | `RULEBOOK-v1.4.md` and `WORKING-INSTRUCTIONS-IN-FORCE.md`, which stay as history. This text is complete: it carries v1.4's rules verbatim where they are retained |
| One rulebook | **This rulebook is the one home of the rules.** `REVIEWER-INSTRUCTIONS.md` is the one home of how a review is done, and the approved role criteria are the one home of the role tags; both are normative documents this rulebook names (§14). Everything else it names is procedure, tooling, a template or a record. Where a step is stated both here and in `REVIEWER-INSTRUCTIONS.md`, this rulebook says **what** is required and that document **how**; the overlaps are listed in the matrix's overlaps column |
| Status marks | Text without a mark is **in force today** (v1.4 or a working instruction). **(decided …)** cites a decision of the Principal that this text records. **[proposed]** marks a rule that becomes binding only when the Principal approves v1.5; **[experiment]** a bounded trial listed in §13, never a standing rule; **[open]** a question not decided; **in force provisionally** a practice in force until v1.5 decides. A mark covers its own sentence or bullet only; unmarked parts of the same block keep their in-force status. The traceability matrix `RULEBOOK-v1.5-TRACEABILITY.tsv` gives every rule's origin, status, basis and primary concern |
| Structure | v1.4's section numbers are kept, so that citations in the book and the records stay valid; within §6, items shift (§6 items shift: the settlement, v1.4 §6.4, is now §6.5). §0 (principles and concerns), §13 (amendments) and §14 (dependencies) are new |
| Applies | from the first window after approval; rules apply forward only |

## 0. Principles and concerns [proposed]

**The primary mission** (direction, not a rule; adopted 2026-12-01T21:52:57Z from the adviser's text the Principal follows): use AI intelligence to **extract, reconstruct, understand, challenge, verify and systematically integrate the knowledge of each permitted corpus file into the right chapters of the KnowledgeOS theory.** The rules exist to enable that work. Efficiency is subordinate to completeness, depth, correctness and fidelity. The rulebook is not optimised for fewer rules. **Design aim** (not yet fully met, see the matrix): each rule has one primary responsibility, a bounded scope and explicit dependencies; where two rules share a subject, the matrix names the overlap and which rule owns which responsibility.

**Five principles.** Each rule serves one of them.

- **[P1] Never state more than the evidence.** Labels, scope, qualifiers, generalisation and verdict statuses serve this. A qualifier dropped in a restatement is a defect of this kind.
- **[P2] One fact, one home.** A concept, definition, rule or decision has one canonical home; other places cite it.
- **[P3] Checks are worth what their independence is worth.** Blind inventories, frozen copies, access limits and separate review sessions make checks independent **in process**. A reviewer on a different model adds diversity; independence of judgement between models of one family is **not shown**, and is never claimed.
- **[P4] Faithful to the source, judged by the theory.** What the book attributes to a source is what the source says; whether it holds is decided by the theory's reasoning and evidence, not by the source.
- **[P5] Change by evidence, at fixed points.** The method changes at consolidations, on measured evidence, reversibly, one change at a time where it can be isolated; never silently between them.

**Open research questions about the method** [open] (named, not solved; no rule answers them yet):
- **OQ-1, reconstruction completeness** [open] (the Principal's priority, called R1 in the decision record 2026-12-01T22:00:01Z). No check here shows that all the knowledge of a source was extracted. The blind inventory is a ranked list of about 10–15 items per source (`REVIEWER-INSTRUCTIONS.md`), and the consolidation's coverage table checks the book against those items: they sample a source's knowledge, they do not show it was understood. A source can be covered item by item and still have its central mechanism misread, a relationship or a valid derivation missed, an argument fragmented, a limitation omitted, or a contribution placed wrongly or left unintegrated. *Evidence:* the O-16 probe found 3 clear misses in 12 passages, on early sources, its first batch not blind; its own reading was that "genuine material misses are few" and no rule change followed (efficiency proposal §14). Sections became 45% shorter under the pilot practices, and their knowledge content per source was **not measured** (§15); the S0571–S0596 integration found each reconstruction faithful and no theory lost by the form. Reconstruct-first (§2 step 1a) has **no evidence yet** that it improves extraction. A measurement-only classification of misses is proposed in §13 (X-3).
- **OQ-2, integration completeness** [open] (semantic review S-02): whether a source's knowledge reaches every chapter it bears on, unnarrowed, with its relationships, contradictions and refinements. **Integrated** currently means, operationally: each contribution of the source is recorded in a claim of the window's section with a verdict against its homes (agreed, in form, in direction, in part, divergence, no counterpart), cited from those homes' chapters only through the theory map, the TODO entries and the carry list; settled homes elsewhere are changed only through a finding at a review (§2 step 3). Citation is not shown to be integration; no check measures it.
- **OQ-3, restatement duplication** [open] (S-15): the same claim is restated in index rows, map lines, summaries and titles, which is where qualifiers are dropped; whether fewer restatements would serve [P2] better than checking them is not decided.
- **OQ-4, the per-source form** [open] (decision record 2026-12-01T21:31:41Z, item (4)): cross-source contradictions are left to the "Across" part of a section; whether that loses them is not known.
- **OQ-5, review designations in index rows and status lines** [open] (same entry, item (5)): house style until decided; §4's theory-only rule would move them to the review folder [proposed].

**Ten concerns.** Each rule has one primary concern; a rule may touch others through a named dependency.

| Concern | Responsibility | Sections |
|---|---|---|
| Source reconstruction | extract each source's knowledge accurately and deeply | §2.1–§2.1a, §3 |
| Coverage | no corpus knowledge silently omitted | §3, §12 (coverage against inventories) |
| Integration | find the right home and integrate the contribution | §2.3, §2.3a, §4 |
| Fidelity | keep the source's meaning, qualifiers and boundaries | §4 (labels, quotes, qualifiers), §6 (Part B) |
| Derivation | develop and label legitimate deductions, interpretations, hypotheses | §2.2, §2.4, §4 |
| Verification | challenge, test and independently examine the work | §6, §12, §12b, §12c |
| Research governance | access, blindness, authority | §7; §12 (test custody and blinding) |
| Operational coordination | windows, order of work, commissions, handovers | §3, §12 (sessions) |
| Measurement | quality signals, workload, method performance | §10 |
| Theory architecture | the book's organisation and coherence | §4, §5, §12d |

## 1. Purpose

> **What matters for the theory** (Principal, 2026-10-19):
> 1. Is the concept precisely defined?
> 2. Does the mathematical derivation follow logically?
> 3. Are the assumptions explicit?
> 4. Can an independent reviewer reproduce or challenge the result?
> 5. Is the decision and its responsible authority recorded?
>
> **AI authorship does not automatically make a result wrong, and human authorship does not automatically make it correct.** What matters is the evidence, the reasoning, the verification process, and the authority behind the decision. **Record authorship only when it affects provenance, accountability, independence, or the interpretation of evidence.**

> **Theory first, evidence driven, continuously challenged** (Principal, 2026-10-19; recorded verbatim):
>
> I agree that AI intelligence is good enough to support our final goal. Our main challenge is not simply to make AI more intelligent, but to establish the right governance rules so that its intelligence is used rigorously, consistently, and efficiently.
>
> We need to govern the AI to work as a **senior researcher, professor, mathematician, statistician, Domain-Driven Design (DDD) architect, and expert in computer logic and mathematical logic**. It must combine these perspectives rather than operate as a general-purpose assistant.
>
> We should also use computational methods, formal techniques from computer science, machine learning, statistical methods, and automated analysis wherever they genuinely improve the quality of our research. I expect the AI to apply its expertise in these methods critically, selecting techniques according to the problem rather than using them merely because they are available.
>
> Our governing principle must be **theory first, evidence driven, and continuously challenged**.
>
> The researcher's responsibility is to treat the existing corpus as research and brainstorming material. The corpus is our starting point, not automatically the final truth. The researcher must observe its ideas, identify patterns and contradictions, formulate concepts, expose assumptions, derive relationships and laws, test boundaries, consider rival explanations, and attempt to refute emerging theories. The objective is to derive a robust, coherent, and defensible theory—not merely summarize documents or reproduce existing statements.
>
> The Professor must not repeat its own work unnecessarily. It should build on established findings, revisit earlier work when new evidence or contradictions justify doing so, and avoid rediscovering or restating the same concepts without adding value. Each concept, identity, definition, rule, and authoritative decision must have **one canonical home**. Other documents should reference that home rather than maintain competing copies. Repetition is acceptable only when it serves a clear purpose and does not create multiple sources of authority.
>
> We must continuously optimize the final goal, the architecture, the research methods, and the outstanding TODOs. Optimization must improve theoretical quality, traceability, completeness, and efficiency without weakening research integrity. We should distinguish genuine theoretical progress from simply reading more sources, running more computations, or rewriting chapters.
>
> Governance rules should support intelligent research, not turn research into procedural administration. When a rule obstructs a necessary theoretical investigation, the AI must identify and record the conflict and bring it to the Principal for a decision. It must not silently bypass the rule or compromise the theory.
>
> The final objective is to build a robust theory from the available evidence, supported by clear definitions, explicit assumptions, defensible derivations, computational or statistical validation where appropriate, independent criticism, and traceable decisions.
>
> **AI intelligence is the capability. Research methodology, theory, and governance determine whether that capability produces reliable knowledge.**

> **The measure of success is a complete and correct theory** (direction, not a rule, as recorded 2026-11-30T13:07:26Z; the Principal: "here we focus on extracting the theory and ideas than in administrative work. if professor finds better suggetion form his ai intelligence,that is also accatable. main thing is the theory is complete and correct."). Administration is kept to what correctness, traceability and independence need. The Professor's own ideas are welcome and reviewed like any claim; *labelled Ded, Int or Hyp* (the Governance Engineer's reading of how such ideas enter the book under §4).

Build the theory of KnowledgeOS from the corpus. **The work is the theory.** The wording need not match a source, but **the meaning must**: what the book attributes to a source is what the source says, no more and no less. The corpus is reported faithfully **and judged by the theory**: a statement reported faithfully as Src may still be INVALID.

**Priority when time or attention is short:** a critical foundational problem; then the validity of new and changed theory; then coverage in index order; then book form. A lower priority may wait; it is never dropped. **Optimisation happens at fixed points**, with each consolidation evaluation, on evidence; not by rule changes between them.

## 2. The core loop, per source

1. **Read** in index order (§3), with `06-theory/THEORY-MAP.md` in mind.
   - **1a. Reconstruct first** [proposed]: before mapping, reconstruct the source's knowledge **on its own terms**, in the section's reconstruction subsection. This list is the **one home** of what extraction covers (the reviewer's blind inventory checks against it): its concepts and definitions; claims and propositions; mechanisms and explanations; models and frameworks; arguments and reasoning, kept connected as the source connects them; relationships and dependencies among its parts; derivations; assumptions and conditions; qualifiers, exceptions and boundaries; contradictions and tensions, including the source against itself; refinements and alternatives it offers; implications and justified inferences, marked Int or Ded; what is new in it; its limitations and uncertainties; knowledge carried by a table, schema, count or omission rather than by an assertion; and knowledge that no existing home can take without narrowing it. **No book homes and no lineage readings in the reconstruction.** No template may stop the Professor from recording a contribution that fits no existing structure. *(Reconstruct-first is in force provisionally as pilot practice E-2, decision record 2026-12-01T14:59:40Z; the list above is the proposed part. Possible deficiency, evidence thin: neither the practice nor the list is shown to improve extraction, §0 OQ-1.)*
   - **Across** [proposed]: **Across** is the reconstruction's closing paragraph, recording what the window's sources say about each other on their own terms (agreements, contradictions, one building on another); lineage readings (one voice, not shown independent) and book homes go in the claims, not here.
   - **1b. Unhomed contributions** [proposed]: a contribution that fits no existing home is not forced into one, not dropped, and not treated as accepted theory. The Professor records it in the reconstruction and as an entry in the chapter's `TODO.md` marked *unhomed* (source and lines, what it contributes, why no home fits). **Owner:** the Professor. **Reconsidered** at the next consolidation, whose integration reviewer lists every open unhomed entry. **Closed when** it is homed in a section (cited there), or judged outside the theory's scope with a reason, or turned into an open question of the book. "No counterpart in D" is different: it is a claim's verdict on the book's design and stays in the claims; a contribution is unhomed only when it has no place in the book at all.
2. **Validate** each concept by reasoning, and **challenge it by its type** before review:
   - **mathematical result:** a countermodel, or an invalid step;
   - **empirical claim about the corpus:** the strongest contradicting observation, and how the evidence was sampled; the lineage of its sources;
   - **definition:** boundary cases, coherence, consequences, a rival definition. **No falsifier is required**;
   - **normative question:** the decision-maker and the consequences of each option.

   For mathematical and empirical claims, record in the brief the strongest counterexample, the boundary where the claim should stop holding, a materially different rival explanation, and the **falsifier** (the result that would force it to be narrowed or rejected). "Not testable as stated" applies only to claims that should be testable. "None found" is a valid answer, with the attempt shown. **The attempts are recorded, not used to rewrite claims before review**; amendments come in the settlement, after the reviewer's judgement.
   - **For registration sources** (a source that records a decision or an act): a second pass on lineage before closing (who supplied what, in which act; the authority's words first, every gloss labelled with its author). **Attacks aim at the source's own claim first.** Quote the rule relied on, not only its definition.
   - **Computation and machine learning** where they decide something; each use states why this method fits the question. **Method record**, only where a method materially shapes a conclusion: question · why this method · assumptions · input data · limits · validation or reproducibility check · effect on the conclusion. Limits by type: similarity finds candidates, never sameness; statistics needs a justified sampling and inference design; a simulation holds only under its model; a proof or model check covers only what was formalised.
3. **Is it already in the book?** Search the book and the register by script (`book_search.py`, lexical and `--meaning`), read the top 5 hits and mark each *same / extends / different*. Extend an existing home rather than writing a second one, and cite it. [proposed] Marks map to §2.3a: *same* = restatement; *extends* or *different* = refinement. **[proposed]** **Settled** means that the claim's window review has been settled and committed (§6.5), and, once its span is consolidated, that the consolidation's settlement has passed it; settled is not VALIDATED, which is a concept verdict in the register (§12). A claim that re-derives a settled result without citing its home, or drops the home's qualification, is a defect; so is the reverse, **home misapplied or source narrowed**: a source's contribution forced into a home that does not fit it, or cut down to what the home already says. A substantiated defect of either kind is a finding at the next review; it is corrected in that review's settlement with R3, and a settled section is reopened only by such a finding, a fork (§5) or a changed dependency (§2 step 8). *Guidance (its effect not shown):* search also by the idea's role in D (what it records, what it computes, who may change it), using `book_search.py --meaning` with those terms; the 16 missed homes at S0571–S0596 are counted, their cause is not established.
   - **3a. Repeated material** [proposed; accepted in principle as a candidate for this revision, decided 2026-11-30T13:15:05Z]:
     1. a repetition is read in full, never skimmed (as §3);
     2. for each idea the book already holds, the draft states what the source adds or changes (a condition, a scope, a mechanism, a counterexample, a status, a strength, an open question). A difference is a refinement and gets a full claim; only an idea with no difference is a restatement, recorded briefly with its home;
     3. support is counted by lineage, not by copies (§4's rule "sources with a shared origin count as one line", extended to all support): repetitions from one lineage (one author or adviser line, one shared working context, a copy or derivative of one text) are **one voice**. Independence is counted only where shown. **Without evidence either way, the form is "not shown independent", never "not independent"**;
     4. near-copies form one family (a near-duplicate measurement above about 20%, §10, or a plain variant such as a second candidate answer): the draft records the family and reports only what differs; an exact copy is counted once and the comparison recorded;
     5. the step-2 reviewer checks each restatement call against the blind inventory: an item the inventory shows as different, recorded as a restatement, is a finding.
4. **Prior work, corpus first, for every new concept and every result that claims a new theorem, mechanism or generalisation, before its settlement:**
   1. a logged corpus search (`branch_search.py --log`; terms from the register and the book, and the known names of the idea); relevant hits read whole as `topic-full` (at most 8 per turn), never moving the reading position;
   2. what the corpus says is cited as **Src**, with its own assumptions, even when a textbook says the same;
   3. then outside literature, as benchmark or gap-filler (§4, Ext), each work checked against its text before it enters the book; a work cited from memory is marked "not opened" until checked;
   4. the idea is stated as **established, adapted, extended, contradicted, or possibly new**, qualified by both searches; not finding prior work does not prove novelty;
   5. no corpus text goes into any outside search.
5. **References** at the end of the file: source, S-ID, lines.
6. **Mark it read** with `close_source.py` (in `tmp/tools/`; allowed list, fingerprint, depth, quotes, concept tags, read log). Closing a source checks the allowed list's disk status; S2444 needs a ruling before it is opened.
7. **Open items:** a concept that might not be valid is said so in the text and added to the chapter's `TODO.md`. **Update the theory map.**
8. **Before every review and every settlement:**
   - **Dependencies:** for each new or changed section, the earlier chapters, concepts and results it relies on, each checked for definitions preserved, results not silently changed, nothing necessary missing. A dependency on a concept without an independent VALIDATED verdict is marked **unverified**. When a definition or law that others rest on changes, the check runs **claim by claim** along "rests on" and § citations; it is done when every materially affected conclusion is reassessed.
   - **R1, register home** (`register_home_check.py`): every flag disposed of (corrected or explained). A row missing from its home section is a missing claim until shown otherwise.
   - **R2, undefined terms** (`undefined_terms.py`): a candidate list, not a finding; every tier-A candidate (book-wide) and every tier-B/C candidate of a changed section gets a disposition (defined, deleted, explained). **R2 also lists ordinary words used in a claim heading or a definition and defined nowhere in the book.**
   - **Quote check** (`corpus_quote_check.py`) on every changed section, against `tmp/tools/QUOTE-BASELINE.txt`: a failure not in the baseline is new and is fixed or justified before the settlement; inherited failures are worked through with the chapter rotation; the baseline is regenerated only when an inherited failure is fixed, with the reason recorded. It tests quotation accuracy, never support.
   - **Mechanical checks** (`mechanical_checks.py`): § references resolve or are listed with a reason; no duplicate section identifiers; every reviewed window settled with a disposition for every finding.
   - **Qualifier check, Part A** (`qualifier_check.py`, decided 2026-12-01T19:10:25Z): lists the claims whose header carries a restrictive qualifier (the closed set of §4) and flags restatements that may lack it. **[proposed]** It is an **aid, not a safeguard**: on §8.151–§8.155 it confirmed 4 of 59 unique flags, and found about 4 of about 25 drops the reviewers found by hand (the Professor's estimate, approximate). The safeguard is Part B (§6).
   - The checks of a window are generated into one report (`window_checks.py` → `CHECK-REPORT.md`), each check keeping its own result *(in force provisionally as pilot practice A-1)*; process records such as `STAGE-EVENTS.tsv` are written by the tools where scripted and by the Professor otherwise *(in force provisionally as pilot practice S-2)*.
9. **The previous settlement's changes are reviewed:** every review brief lists them as changed theory, **in full**, not "where used".

## 3. Reading depth and the window

- **Index order is the coverage line.** Every allowed source is opened and scanned whole; the index only suggests a depth. When index order reaches a source read earlier out of order, it is re-read against the source, not only against the book.
- **full:** the source carries theory; the whole loop applies.
- **skim, restricted:** only for a source that is **purely operational** (a diagram, a log, a listing, a form). A source that "repeats earlier material" is read full. One line on what it adds. **Safeguard:** the reviewer reads one skimmed source of the window blind.
- **The window** (in force: v1.4 §3, working instructions W2 and W3, stated here as one rule): the next sources in index order, **from one conversation, siblings first**, at most **5**, within **about 4,000 lines**; up to **10** for a **coherent series of short documents** within the same cap, reviewed in two commissions; plus **at most 3 added sources**, each found by logged search, read whole as `topic-full`, with one line on why, included in the reviewer's blind step; where several candidates are found, the earliest and the latest relevant one. Where the limits conflict, this order decides [proposed]:
  1. the window ends when either the source count or the line cap is reached, whichever comes first [proposed];
  2. a **coherent series** is stated by the Professor in `WINDOW-NOTES.md` with its reason; a reviewer who disputes it raises a finding, settled like any finding [proposed];
  3. whether added sources count toward the line cap is [open]; until decided their lines are reported in `WINDOW-NOTES.md`.
- **Order of work in a window** (in force: working instruction K8, the draft committed before step 1): read the sources; write the draft and commit it; only then dispatch the step-1 blind inventory. [proposed] The commit carries a draft event in `STAGE-EVENTS.tsv`; an inventory that reaches the Professor before the draft is committed is a deviation, recorded with what it could have primed; where the draft may have been primed, a second blind inventory, by a fresh reviewer and unopened by the Professor, is the inventory for step 2 (as instructed for C160).
- **Overlapping windows** (working instruction W9): the Professor may read and draft the next window while reviewers check the current one; the next brief only after the current window settles and lists its changes; drafts relying on changed text are corrected before their brief; rework minutes are reported per window.
- **Continuous reading** (working instructions W1, W10): the Professor reads window after window without a go-ahead. **Stop and report** for: (a) the consolidation gate (`close_source.py` refuses the next source); (b) a question that needs the Principal's ruling; (c) a critical finding; (d) an access or allowed-list problem (sealed, hold-out, quarantine, `00-access/`, git history); (e) a usage limit or tool failure. **After a consolidation settles** with no critical finding and no question for the Principal, report and continue (W10); [proposed] except where §13's fresh-session experiment ends the span with a handover. While a question is pending, reading continues, and a window waits only if its draft would rely on a definition, method rule, theory or architecture decision, or reading the question could change; before each window, record "independent of" or "waits on" each open question, with the reason.
- **A window's main work is its sources.** Kernel sections change only when a source changes the theory.
- A run of sources that adds nothing is information, not a reason to stop.

## 4. Writing

- **Section order:** plain language → definitions → claims and derivations → open questions → **What does not hold** (each refuted claim with its ID and reason) → references (corpus, then "External references"). [proposed] A reconstruction subsection, per source and ending with Across (§2 step 1a), follows the plain language.
- **Every chapter is a folder of section files** (`NN.MM-<name>.md`) with `NN.00-index.md`, `TODO.md` and, once revised, `NN.99-change-log.md`. Revision history lives only in the change log; no revision tags or correction notes in the theory text. **Section numbers are stable identifiers**; `TARGET-TOC.md` gives the reading order. Ch. 8 continues §8.100 onward; tools parse two and three digits.
- **Sections hold theory only** [proposed; pilot practice S-1, in force provisionally; enforces the line above]: sources, date, claims, open questions, What does not hold, R3 notes and theory-relevant qualifications. **Window administration** (sizes, similarity, dependency notes, timings, gate counts, method labels, drafting history, review history beyond R3 notes) lives in the window's review folder (`WINDOW-NOTES.md`, `W10-DEPENDENCY.md`, `STAGE-EVENTS.tsv`, `SETTLEMENT.md`). Sections cite sections, never window IDs, as homes. **Provenance annotations** [proposed]: a claim whose wording was changed at a settlement, or which is contested, may carry one short annotation naming the settlement and finding, e.g. *(consolidation S0571–S0596, D-04)*, so that a reader can verify the change; no other review or drafting history; the full history stays in `NN.99-change-log.md` and the settlement records. Existing text is brought into line at its chapter's rotation, not in a sweep.
- **Labels:** **Src** (a source states it), **Ded** (follows from cited premises), **Int** (an interpretation of cited evidence), **Hyp** (a conjecture), **Ext** (an outside work states it). No claim is stronger than its evidence.
- **Scope before recording:** every derived result states its scope and assumptions; a source's proposal is not written as an established definition.
- **Qualifiers travel with the claim** [proposed]: a body sentence, index row, map line or summary line that restates a qualified claim carries the qualifier. The qualifier set is the decided one (K12): only · in form · in direction · in part · conditionally · for X, with "for X" only directly after an agreement word (agreed, in form, in direction, in part, divergence, holds); [proposed extension, as the built tool already uses:] on condition · not shown · not adopted · with an Int step. A reviewer who finds another restricting phrase reports it as a finding with the reason; it joins the set only by an amendment (§13).
- **Generalisation:** a claim beyond its case is one of four kinds: restricted (the case named); empirical generalisation (Hyp or Int, its support counted in independent lines); derivation (Ded from stated premises, as general as its premises); conjecture (Hyp). Sources with a shared origin count as one line. **No rate or interval without a random sample;** for a purposive sample, the count only.
- **Quotes** in quotation marks immediately before a full anchor `"…" [S0031 L49–52]`; a paraphrase has none.
- **Outside concepts (Ext):** one role each (tool, benchmark, gap-filler); mapped to the corpus (same idea under another name → Int; absent → Hyp; contradicting → a fork the outside concept does not win automatically); the *fit* validated (a credible source, the assumptions under which it applies, a corpus case where it applies and one where it does not); registered PROVISIONAL with origin `external`; listed in `06-theory/EXTERNAL-SOURCES.md`; never replacing what the corpus says.
- **Outside authors** (working instruction A7): no private person's or outside author's name is reproduced; eponymous terms and citations are allowed.
- **Formal models are tested on their trivial cases** (the empty mechanism set, a refuse-all mechanism, the unchanged state); a model a trivial case satisfies lacks its "must-do" requirements.
- **Rewriting a section of Ch. 0–2** has two steps, one section per window: scaffolding (`form_rewrite.py`), then integration, claim by claim, each claim keeping its number, meaning, assumptions, limits and status. Three kinds of change: editorial and evidence integration allowed; a substantive change only as a marked theory change, reviewed as new theory.
- **The canonical home of a concept:** the register (`CONCEPT-REGISTER.tsv`) owns identity, status, review and links, with at most a one-line gloss; **the defining section owns the definition and the argument, and governs when the two disagree** (the gloss is then corrected). A restated form of a concept INVALID as stated gets its own CON-ID, linked by `same_subject_as`.
- **Roles** (working instruction W8): items are tagged by role under the approved criteria (`ROLE-CLASSIFICATION-PROPOSAL.md`, in `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/`; approved 2026-11-11 and applied with the refinements of later settlements); supporting devices and estate records get one line with their home; summaries mark roles; the register's role column is filled at the next review; a wrong tag is a finding. **Known gap** [open]: an object that fits no sub-type of the criteria (for example a [Ded] result about D, or about a source's own table) is tagged "supporting (no sub-type fits)" and listed for the criteria's next revision; it is not a finding.
- **Chapter summaries and themes** (working instructions K3, K4): `SUMMARIES/NN.SUMMARY.md` (with block summaries for Ch. 8 and Ch. 9) and `SUMMARIES/THEMES.md` are metadata, never cited; summaries and themes mark roles; checked only for the chapters in scope.
- **`BOOK-OUTLINE.md`** arranges the sections by the RESEARCH-PURPOSE deliverables, shows what is missing, carries the kernel/application marks and the chapter rotation, and is updated at every consolidation.
- **Read before claiming:** text written by a helper or forked session counts as the Professor's only after the Professor has read it; until then it is listed in the brief as "not read by the author".
- **Implementation ideas** (working instruction W7) may be noted in `07-implementation-ideas/IDEAS-LOG.md`, outside the book; never cited, not reviewed.

## 5. Parallel lines (forks)

- Name both lines and the premise where they part. Classify: **factual** (decided by evidence: logic, then a deciding observation, then explanatory reach); **definitional** (both meanings kept, each under its own ID; the Professor decides definitional and technical choices with a stated reason, marked for review); **normative** (the Principal or the ARB).
- If nothing decides, both lines stay open, listed in the theory map.
- **A fork closed as a design sketch** (for example F22) gathers new questions in its TODO item and is reopened **only** by a critical finding or a new corpus source. Questions go to the Principal only if they are normative.

## 6. Review, after every window

The reviewer works under **`REVIEWER-INSTRUCTIONS.md`** (in `03-methodology/`), which is the one home of how a review is done (the blind inventory first, completeness, validity, verdicts, severity, the report). This section says what the Professor supplies and how findings are settled.

1. **The brief** (after the reviewer's blind inventory is saved): before and new; the whole theory map; the previous settlement's changes in full (§2 step 9); the dependency list (structure only); the falsification and challenge records (§2 step 2); the outputs of R1, R2 and the quote check, [proposed] and of the other checks of §2 step 8.
2. **Effort by risk:** an editorial change gets the mechanical checks only; a change of substance the window review; a foundational change two reviewers on different models. *(Whether reviewers in fact ran on different models is not verified anywhere; see §12, review design.)*
3. **Reports** are saved verbatim, with their **sha256 recorded at receipt**. A finding stands unless disproved with evidence. Independence is process independence, not personal. Every report opens with its starting context (instruction files, repository state, commit subjects, other prompts) and whether any was used; the Professor marks project-rule influence in drafts and settlements (working instruction K10).
4. **Step 2 includes:**
   - **the qualifier step, Part B** (decided 2026-12-01T19:10:25Z): for every claim in scope whose header carries a restrictive qualifier, the reviewer quotes every body sentence that states an agreement, an existence, a decision or a scope, and marks it inside or outside; outside is a finding. **[proposed]** The reviewer checks every index row and theory-map line of the section by hand **before** reading the Part A flags, then disposes of each flag (confirmed or false alarm) and records which hand-found drops the tool also found;
   - **[proposed] the checklist of recurring defects:** an existing settled home missed or its qualification dropped; **home misapplied or source narrowed** (§2 step 3); lineage stated beyond its evidence; an extraction item of §2 step 1a missing from the reconstruction; an unhomed entry (§2 step 1b) not recorded.
   - [proposed] Until `REVIEWER-INSTRUCTIONS.md` is amended (`REVIEWER-INSTRUCTIONS-v1.5-AMENDMENTS.md`, for the Principal's approval with v1.5), the commissions carry these reviewer duties.
5. **The settlement** (one per review):
   - every finding has a disposition and a **"resolved when"** condition, observable in the book, the register or the map; an open item names its role, reason and next action;
   - **corrections are made against the source**, not only for internal consistency: where a heading and its body disagree, the source decides which is right. [proposed] Read as: the source decides what the source says, so that it governs fidelity, not validity ([P4]);
   - **R3** (`inbound_citations.py`) is run on every accepted correction and **every line of its output gets a disposition**: unaffected, corrected, or reassess;
   - **read before citing** [proposed] (the Principal's instruction for the S0571–S0596 stage 2, "as care, not as a rule"): a settlement correction that adds or re-homes a citation is made only after the cited home has been read, and carries the home's qualifier. The recorded form of this check is an **[experiment]** (§13, X-2);
   - severity: critical, high, normal, as `REVIEWER-INSTRUCTIONS.md` defines; **a missing premise that only F4 makes critical, with nothing depending on it, is high**;
   - the dependency graph (§12d) where it discriminates;
   - **verdict statuses follow their definitions** (with working instruction W11): INVALID means a demonstrated defect, and refuted readings stay INVALID; a concept whose only fault is missing support is PROVISIONAL; "unverifiable" counts as missing support only where the row's basis shows no support was found; applied chapter by chapter, with the rotation; each regrade carries a note;
   - a commit with the settlement (only the Professor's own paths; staged changes checked before, the commit shown after).
6. **Minor access deviations** (working instruction A6): a deviation that is disclosed, touches only lane book files or allowed corpus already read, is not relied on by any finding, and whose checks were rerun or are not needed is recorded, and the window settles without a stop. Sealed, hold-out, quarantine, `00-access/` material or git history stops the work (§3).

## 7. Limits and access

- **Only files on the corpus allowed list are read** (D-C1); every commission names its full path (working instruction A4). In `docs/knowledgeos/`, a file not on the list is never opened (it may be hold-out material). A file elsewhere in the repository is read only with the Principal's grant for that file. Outside literature as §2 step 4 allows. Sealed and hold-out material never; no corpus text to any outside service.
- **No git history** (working instruction A1; ruling of 2026-11-02): neither the Professor nor any reviewer inspects or uses the history of any file (`git log`, `diff`, `show`, `blame`, commit listings, historical versions); repository output that names files outside the permitted list is not used to inspect, search or infer them.
- **A file a reviewer may not open, it may not search** (working instruction A2); no globs, no recursive search and no directory listing over corpus or book folders; files are copied to scratch only from the commission's copy list (working instruction A3).
- **`02-FILES.jsonl`** is not opened by reviewers; tools may read it (working instruction A5).
- **`00-access/`** is closed to the Professor and every reviewer, except files the Principal or the Governance Engineer names to them.
- The Principal decides the rules and every normative question. Rules apply forward only.
- A rule that obstructs a necessary theoretical investigation is recorded in the settlement and brought to the Principal, never bypassed.

## 10. Each turn ends with

- **The theory deliverable first:** its status (met / not met / obstacle documented), then what the theory gained, then everything else.
- **For each significant theory change** (a definition, a law, or a claim's status or scope): before · new evidence or derivation · after · still unproven · review needed. If the theory did not change, say so.
- **Measures per window:** the Professor's harness time and the reviewer's, recorded in non-overlapping categories (Reading, Drafting, Settlement, Rework) with **waiting** kept apart from active time (working instruction W6); sources and lines; the depth of each source (the Professor's and the reviewer's blind judgement); findings by severity; [proposed] findings also by class (missed home, home misapplied or source narrowed, dropped qualifier, overstated lineage, other) and rates **per 1,000 lines**, replacing v1.4's "per-source timing is not used", which contradicted working instructions K5 and K9. **Comparability:** windows are purposive, not random samples (§4); rates compare periods **as indications only**; sources differ in type, difficulty and form, and no rate shows quality equivalence. Also:
  - a **per-window report** of findings and misses, and restatement counts (working instruction K2);
  - per source, its highest **text similarity** to an earlier-read source, measurement only, input to §2 step 3a (working instruction K9);
  - at each consolidation, the Governance Engineer's **token measurement** from usage fields only (calls; fresh input; cached read; cache creation; output), per 1,000 lines and per finding; per-window figures approximate; no money figures without an official price list (working instruction K11).
- **A closing checklist:** every part of the instruction done, or not done with the reason.
- **Records:** normally two commits per window (the draft with its draft event before step 1; the settlement) (working instruction K8); one session-log line per review, pointing to its settlement and commit; `CONTEXT.md` only when the state changes. The access entry before a review stays (it proves the order).

## 12. The mixed method

- **Chronological reading for coverage** (§3) and **theory turns** for questions (§12b).
- **A consolidation every 25 sources read in index order**, **enforced by the reading tool** [proposed: v1.4's clause "until the tool carries the check" removed as dead text, L-7]: `close_source.py` refuses the next `full` or `skim` source once 25 have been read since the last settled consolidation or milestone review, until that consolidation is settled. Each consolidation:
  - verdicts on the concepts without an independent consolidation verdict, and the SEQ order of the chapters touched;
  - **one or two older chapters in full, in the rotation recorded in `BOOK-OUTLINE.md`**;
  - **coverage against the saved window inventories** of its sources: each item COVERED, MISSING, DISTORTED or JUSTIFIABLY EXCLUDED;
  - **the review design** (decided 2026-11-30T13:20:29Z "until Rulebook v1.5 decides"; **[proposed]** kept as the rule, replacing v1.4's "two reviewers on different models", which practice never followed): **every part of the scope has one full reader; the sections written in the span are read by a second reader, blind to the first, on a different model**; then a cross-chapter **integration review** that verifies every report on the copy and the sources, resolves conflicts between reviewers, records each pair's overlap (both / first only / second only), and dispositions every R3 line. *Evidence and its limit: at S0528–S0570 and S0571–S0596 the second reader found confirmed defects the first missed in every paired section, and the first found defects the second missed (S0571–S0596: 21 both, 27 first only, 20 second only); this supports **a second blind reader**; whether the **different model** adds anything beyond a second reader is untested (reader and model changed together), and stays a hypothesis; whether the pairs in fact ran on different models is not verified (conformance unverified); two consolidations do not show the design is reliable in general;*
  - a **term-usage concordance** of 10–20 high-risk defined terms, every line judged consistent, ambiguous, inconsistent or qualified (working instruction K6);
  - the qualifier check over the scope: Part A run, Part B by every reviewer, the flags' dispositions tallied by the integration;
  - the briefs follow `CONSOLIDATION-BRIEF-TEMPLATE.md`; when the Governance Engineer checks them (G1–G8) is set by the template (before reviewers start at a test consolidation; afterwards otherwise) unless the Principal decides otherwise for a consolidation (an operational decision, §13);
  - records its harness time, its settlement time and the defects found in the rotated chapters;
  - **the carry list** [proposed: recorded practice]: the settlement writes `CARRY-TO-<next span>.md` in `review/`, listing what was found but not settled (coverage gaps, out-of-scope pointers, single-reviewer verdicts, open unhomed entries), each with its owner and resolved-when; the next consolidation's briefs include it, and its integration reviewer reports each item's state.
- **A fresh Professor session for each reading span** is an **[experiment]** (§13, X-1), not a standing rule.
- **A planted-gap test at every second consolidation**, small (3–4 plants), aimed first at the classes missed so far. **[proposed: roles as practised since S0428–S0452 under working instruction K1; v1.4 named the Principal or the Rule Reviewer.]**
  1. **Plants** are made by the Governance Engineer, never the Professor, in a **frozen copy of the whole book**; the copy's build is checked independently (only the planted lines differ, one line each; no signal added);
  2. **custody:** the key and the copy's file list are sealed (sha256 in the access record) before the review; [proposed, as practised since S0478–S0502] they are kept outside the repository and the Principal keeps a custody copy;
  3. **blinding:** the preparation's commit subjects are neutral; the protocol, scope and safeguards go to the Principal before anything is commissioned, and the Principal hears the result of the independent check before reviewers start (working instruction K1); [proposed, as practised since S0452, where it was decided for that test] before reviewers start, the Governance Engineer verifies and records that nothing visible to them names a `00-access/` file or signals the test (D-T2);
  4. **review:** the reviewers run the checks on the copy themselves and list every file they open;
  5. **scoring:** after all reports are saved and their hashes verified, the Governance Engineer scores each plant (found by whom; tool or judgement), the Principal hears the score before stage 2 (decided for the S0452 protocol, 2026-11-28T06:09:58Z; [proposed] as a standing step), and the key is released unedited into the review folder;
  6. **settlement in two stages:** stage 1 on the copy, **choosing each remedy from the copy and the sources only**; stage 2 on the working book, where every plant site is no change;
  7. results as counts, not rates.
- **At a consolidation without a test**, the frozen copy equals the working book [proposed: built and verified file by file by the Governance Engineer, as practised at S0571–S0596].

### 12b. Theory turns

- **When a question is ready:** a "missing" entry of `BOOK-OUTLINE.md`, an open fork, or collected kernel questions, with enough evidence in the book or a logged search showing the sources to read; or when a critical finding blocks dependent work.
- **A research question first:** what must be explained, what is necessary or derivable, what would disprove the proposed answer. The deliverable follows from the question (a primitive with its independence model; a step of the derivation chain; a boundary test as three separate analyses: necessary? must the kernel provide it? can an application provide it without breaking kernel invariants?).
- **How:** up to 8 sources by logged search, read `topic-full` (whole), or passages consulted as `branch-consult` with a theory-map snapshot taken first (`close_source.py --open-branch`) and predictions recorded before index order reaches them; the reading position never moves; **two reviewers on different models**, or as each turn's commission sets (practice per commission, working instruction A8: three reviewers, two lane reviewers and one theory reviewer, blind-first); the result goes into the book and `BOOK-OUTLINE.md`.
- **A chain of critical-path turns** when critical findings block dependent work: consecutive turns, one deliverable each, each settled before the next builds on it; reading resumes when the chain is settled or the Principal decides.
- Questions reserved for the Principal are prepared, not decided.

### 12c. Whole-book review

- **At milestones only:** a RESEARCH-PURPOSE deliverable changes status; the book is declared ready for readers; at the latest every 500 sources in index order. The S0100 review is the template (parts by chapter, two reviewers per part, a frozen copy, an isolation audit, an integration review, a two-stage settlement), so a milestone review needs one approval.
- With it: `TARGET-TOC.md` updated, and the research-level to-do triage (each major item: importance · why now · what it blocks · next action · resolved when). Changes to the final goal and reserved decisions are the Principal's.

### 12d. Dependency graph

- `dependency_graph.py` lists explicit dependants transitively; no automatic invalidation; it runs where it discriminates. Its limit (explicit references only, one large cluster in this book) is stated; implicit dependencies are §2 step 8's and the reviewers'.

## 13. Changes after approval [proposed]

The Principal's later decisions are of five kinds. Only the first two touch the rulebook, so that rules never scatter again:

| Kind | What it is | Where it lives |
|---|---|---|
| **Amendment** | a change to a rule's text | listed here, with date and decision-record entry, until the next revision folds it in |
| **Interpretation** | the Principal's ruling on what a rule means in a case | listed here, as for an amendment |
| **Experiment** | a bounded trial of a method change, with design, measures and stop rules | its design document; listed here while it runs, with its end |
| **Operational decision** | a one-time instruction (this window, this consolidation) | the decision record only |
| **Proposal** | not yet decided | its own document; nothing here until decided |

| Date | Kind | Change | Decision record |
|---|---|---|---|
| — | — | *(none yet)* | — |

**Experiments proposed with this revision** [proposed]. None is a standing rule, and none starts by inclusion in an approved v1.5: each starts only by its own approval line in the decision record.

- **X-1, a fresh Professor session for each reading span** [experiment]. *Design:* at each consolidation's settlement the Professor writes a handover (position; working form; tools; the span's lessons; open items and forks; access rules) and stops; the next span runs in a new session started **from the repository root**, which reads the handover, this rulebook and the reviewer instructions and loads only the book files a window needs. *Evidence so far:* **one span** (C157–C161): −27% tokens and −8% active time per 1,000 lines against the pilot; residual defects 5.5 against 5.0 per 1,000 lines at the consolidation, and findings 8.2 against 7.8 per 1,000 lines at the windows, **slightly worse**; 16 missed homes, read by the Governance Engineer as a possible cost of a fresh context [I]; the order of work broken in all five windows (handover wording, since corrected). Indications from purposive windows, not a controlled comparison; quality equivalence is not shown. *Measures:* the same, per span. *Runs:* the next two spans. *Continued or stopped* by the Principal at each consolidation, from these measures; no numeric threshold (two data points give none).
- **X-2, the settlement-edit record** [experiment]. *Design:* for every settlement item that adds or re-homes a citation, `SETTLEMENT.md` carries one row: item · cited home or source line · the phrase read there · the home's qualifier or label, carried or why not · consistent / not. A row marked *not consistent* means the item is corrected or withdrawn before the settlement commits. A reviewer's proposed wording is a proposal, checked against the home like draft text. The next window's step-2 reviewer checks the rows with the previous settlement's changes (§2 step 9), so the check is not only self-attested. *Evidence:* four defects introduced by settlement edits in §8.155 (C161: 4 of 16 citation edits, approximate; one window). *Measure:* settlement-introduced defects among citation edits at the next consolidation. *Runs:* until the next consolidation. *Stop or reconsider:* at that consolidation.
- **X-3, reconstruction-miss classification (measurement only)** [experiment]. *Design:* the integration reviewer tags each confirmed finding that is a reconstruction miss with one class: **mechanism misread** (the source's central mechanism stated wrongly); **relationship missed** (a link between the source's parts absent); **derivation overlooked** (a valid inference the source supports, not drawn); **argument fragmented** (connected reasoning split into unconnected claims); **limitation omitted** (a stated limit or condition absent); **home misapplied or source narrowed** (§2 step 3; the §10 class of the same name); **contribution not integrated** (recorded in the reconstruction, absent from the claims). The other §10 classes (missed home, dropped qualifier, overstated lineage) are not reconstruction misses and are not tagged here. No new review step. The classes are a fixed taxonomy, set before measurement; any change restarts the count (standing condition 3 of the efficiency strategy, index X1). *Purpose:* first evidence for §0 OQ-1. *Limit:* it counts only misses that reviewers of one model family found; it is a lower bound and cannot show completeness. Whether the planted-gap test should plant omissions is an open question. *Runs:* the next two consolidations.

## 14. What this rulebook depends on [proposed]

| Artifact | Class | Role |
|---|---|---|
| `REVIEWER-INSTRUCTIONS.md` | normative | how a review is done; changed only by the Principal's decision |
| `ROLE-CLASSIFICATION-PROPOSAL.md` | normative | the approved role criteria (2026-11-11); its open gap in §4 |
| `RULEBOOK-v1.4.md` | record | history: the rulebook this one replaces |
| `WORKING-INSTRUCTIONS-IN-FORCE.md` | record | history: the index this one replaces |
| `RULEBOOK-v1.5-TRACEABILITY.tsv` | informational | each rule's origin, status, basis and concern |
| `NN.00-index.md` | record | a chapter's index of sections |
| `NN.99-change-log.md` | record | a chapter's revision history (§4) |
| `SUMMARIES/NN.SUMMARY.md` | record | chapter summaries, metadata (§4) |
| `SUMMARIES/THEMES.md` | record | the themes list, metadata (§4) |
| `RULEBOOK-v1.5-INDEPENDENT-REVIEW.md` | record | the independent review this candidate was corrected against |
| `PRINCIPAL-DECISION-RECORD-RULES-20261018.md` | record | the Principal's decisions; authoritative for what was decided |
| `CORPUS-ALLOWED.tsv` | record | the allowed list; authoritative for access (§7) |
| `REVIEWER-INSTRUCTIONS-v1.5-AMENDMENTS.md` | normative | [proposed] amendments to the reviewer instructions, for approval with v1.5 |
| `CARRY-TO-<next span>.md` | record | a consolidation's carry list (§12) |
| `RULEBOOK-v1.5-RE-REVIEW.md` | record | the re-review this candidate was corrected against |
| `RULEBOOK-v1.5-SEMANTIC-REVIEW.md` | record | the semantic review this candidate was corrected against |
| `CONSOLIDATION-BRIEF-TEMPLATE.md` | template | consolidation briefs and the G1–G8 checklist |
| `HANDOVER-S0597.md` | procedural | the current handover (§12); its successors likewise |
| `WINDOW-NOTES.md` | record | a window's administration (§4) |
| `W10-DEPENDENCY.md` | record | a window's open-question dependencies (§3) |
| `STAGE-EVENTS.tsv` | record | a window's stage events, including the draft event (§3) |
| `SETTLEMENT.md` | record | a window's or consolidation's settlement, with the settlement-edit rows (§6) |
| `CHECK-REPORT.md` | record | a window's generated checks (§2 step 8) |
| `06-theory/THEORY-MAP.md` | record | the theory map |
| `CONCEPT-REGISTER.tsv` | record | concept identity, status, review, links (§4) |
| `BOOK-OUTLINE.md` | record | deliverables, gaps, rotation (§4, §12) |
| `TARGET-TOC.md` | record | the reading order of sections |
| `TODO.md` | record | a chapter's open items |
| `06-theory/EXTERNAL-SOURCES.md` | record | outside works (§4) |
| `07-implementation-ideas/IDEAS-LOG.md` | informational | implementation ideas, never cited |
| `CONTEXT.md` | informational | the current working state |
| `close_source.py` | tooling | `tmp/tools/`: reading, gate, read log (§2, §12) |
| `book_search.py` | tooling | book search (§2 step 3) |
| `branch_search.py` | tooling | logged corpus search (§2 step 4) |
| `register_home_check.py` | tooling | R1 |
| `undefined_terms.py` | tooling | R2 |
| `corpus_quote_check.py` | tooling | the quote check |
| `tmp/tools/QUOTE-BASELINE.txt` | tooling | the quote check's baseline |
| `mechanical_checks.py` | tooling | references and duplicates |
| `qualifier_check.py` | tooling | Part A |
| `window_checks.py` | tooling | the generated check report |
| `inbound_citations.py` | tooling | R3 |
| `dependency_graph.py` | tooling | §12d |
| `form_rewrite.py` | tooling | Ch. 0–2 rewriting (§4) |

**Roles** [proposed] (as used in this rulebook): **the Principal** decides the rules and every normative question; **the Governance Engineer** prepares, checks and records decisions, keeps the decision record and builds the test copies, and makes no normative decision; **the Professor** reads, reconstructs, drafts and settles the theory; **a reviewer** reviews under `REVIEWER-INSTRUCTIONS.md`, blind where required; **the integration reviewer** verifies and merges a consolidation's reports; **an adviser** gives advice, with no role in the lane; the Principal may adopt its text as a direction or decision. **R2 tiers:** A, an undefined identifier or word absent from every allowed corpus source; B, an undefined identifier present in the corpus; C, an undefined word the corpus marks as a term, frequent in the book; D, an ordinary word in a claim heading or definition defined nowhere.

[proposed] Tools implement rules; they never define them. Where a tool and this rulebook differ, the rulebook governs and the tool is corrected.
