# Rulebook v1.5: KnowledgeOS theory research (CANDIDATE)

| Field | Value |
|---|---|
| Status | **CANDIDATE by the Governance Engineer for the Principal's decision**, revised 2026-12-01 in the improvement round the Principal directed (decision record 2026-12-01T21:52:57Z). **Not in force.** Rulebook v1.4 and `WORKING-INSTRUCTIONS-IN-FORCE.md` stay in force until the Principal approves this text |
| Replaces, once approved | `RULEBOOK-v1.4.md` and `WORKING-INSTRUCTIONS-IN-FORCE.md`, which stay as history. This text is complete: it carries v1.4's rules verbatim where they are retained |
| One rulebook | **This rulebook is the one home of the rules.** `REVIEWER-INSTRUCTIONS.md` is the one home of how a review is done, and the approved role criteria are the one home of the role tags; both are normative documents this rulebook names (§14). Everything else it names is procedure, tooling, a template or a record |
| Status marks | Text without a mark is **in force today** (v1.4 or a working instruction). **(decided …)** cites a decision of the Principal that this text records. **[proposed]** marks a rule that becomes binding only when the Principal approves v1.5. The traceability matrix `RULEBOOK-v1.5-TRACEABILITY.tsv` gives every rule's origin, status, basis and primary concern |
| Structure | v1.4's section numbers are kept, so that citations in the book and the records stay valid. §0 (principles and concerns), §13 (amendments) and §14 (dependencies) are new |
| Applies | from the first window after approval; rules apply forward only |

## 0. Principles and concerns [proposed]

**The primary mission** (decided 2026-12-01T21:52:57Z): use AI intelligence to **extract, reconstruct, understand, challenge, verify and systematically integrate the knowledge of each permitted corpus file into the right chapters of the KnowledgeOS theory.** The rules exist to enable that work. Efficiency is subordinate to completeness, depth, correctness and fidelity. The rulebook is not optimised for fewer rules: each rule has **one primary responsibility**, a bounded scope and explicit dependencies, and no two rules carry the same responsibility.

**Five principles.** Each rule below serves one of them; the matrix names which.

- **[P1] Never state more than the evidence.** Labels, scope, qualifiers, generalisation and verdict statuses serve this. A qualifier dropped in a restatement is a defect of this kind.
- **[P2] One fact, one home.** A concept, definition, rule or decision has one canonical home; other places cite it.
- **[P3] Checks are worth what their independence is worth.** Blind inventories, frozen copies, access limits and separate review sessions make checks independent **in process**. A reviewer on a different model adds diversity; independence of judgement between models of one family is **not shown**, and is never claimed.
- **[P4] Faithful to the source, judged by the theory.** What the book attributes to a source is what the source says; whether it holds is decided by the theory's reasoning and evidence, not by the source.
- **[P5] Change by evidence, at fixed points.** The method changes at consolidations, on measured evidence, reversibly, one change at a time where it can be isolated; never silently between them.

**Ten concerns.** Each rule has one primary concern; a rule may touch others through a named dependency.

| Concern | Responsibility | Sections |
|---|---|---|
| Source reconstruction | extract each source's knowledge accurately and deeply | §2.1–§2.1a, §3 |
| Coverage | no corpus knowledge silently omitted | §3, §12 (coverage against inventories) |
| Integration | find the right home and integrate the contribution | §2.3, §2.3a, §4 |
| Fidelity | keep the source's meaning, qualifiers and boundaries | §4 (labels, quotes, qualifiers), §6 (Part B) |
| Derivation | develop and label legitimate deductions, interpretations, hypotheses | §2.2, §2.4, §4 |
| Verification | challenge, test and independently examine the work | §6, §12, §12b, §12c |
| Research governance | access, blindness, authority | §7, §12 (tests) |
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

> **The measure of success is a complete and correct theory** (decided 2026-11-30T13:07:26Z; the Principal: "here we focus on extracting the theory and ideas than in administrative work. if professor finds better suggetion form his ai intelligence,that is also accatable. main thing is the theory is complete and correct."). Administration is kept to what correctness, traceability and independence need. The Professor's own ideas are welcome, labelled Ded, Int or Hyp, and reviewed like any claim.

Build the theory of KnowledgeOS from the corpus. **The work is the theory.** The wording need not match a source, but **the meaning must**: what the book attributes to a source is what the source says, no more and no less. The corpus is reported faithfully **and judged by the theory**: a statement reported faithfully as Src may still be INVALID.

**Priority when time or attention is short:** a critical foundational problem; then the validity of new and changed theory; then coverage in index order; then book form. A lower priority may wait; it is never dropped. **Optimisation happens at fixed points**, with each consolidation evaluation, on evidence; not by rule changes between them.

## 2. The core loop, per source

1. **Read** in index order (§3), with `06-theory/THEORY-MAP.md` in mind.
   - **1a. Reconstruct first** [proposed]: before mapping, state the source's contribution **on its own terms**, in the section's reconstruction subsection: its arguments, mechanisms, models, concepts, reasoning and conclusions; its assumptions, conditions, qualifiers, limits and open questions; what it leaves implicit but legitimately implies (marked as such). **No book homes and no lineage readings in the reconstruction.** No template may stop the Professor from recording a contribution that fits no existing structure; such a contribution is recorded and flagged for a home.
2. **Validate** each concept by reasoning, and **challenge it by its type** before review:
   - **mathematical result:** a countermodel, or an invalid step;
   - **empirical claim about the corpus:** the strongest contradicting observation, and how the evidence was sampled; the lineage of its sources;
   - **definition:** boundary cases, coherence, consequences, a rival definition. **No falsifier is required**;
   - **normative question:** the decision-maker and the consequences of each option.

   For mathematical and empirical claims, record in the brief the strongest counterexample, the boundary where the claim should stop holding, a materially different rival explanation, and the **falsifier** (the result that would force it to be narrowed or rejected). "Not testable as stated" applies only to claims that should be testable. "None found" is a valid answer, with the attempt shown. **The attempts are recorded, not used to rewrite claims before review**; amendments come in the settlement, after the reviewer's judgement.
   - **For registration sources** (a source that records a decision or an act): a second pass on lineage before closing (who supplied what, in which act; the authority's words first, every gloss labelled with its author). **Attacks aim at the source's own claim first.** Quote the rule relied on, not only its definition.
   - **Computation and machine learning** where they decide something; each use states why this method fits the question. **Method record**, only where a method materially shapes a conclusion: question · why this method · assumptions · input data · limits · validation or reproducibility check · effect on the conclusion. Limits by type: similarity finds candidates, never sameness; statistics needs a justified sampling and inference design; a simulation holds only under its model; a proof or model check covers only what was formalised.
3. **Is it already in the book?** Search the book and the register by script (`book_search.py`, lexical and `--meaning`), read the top 5 hits and mark each *same / extends / different*. Extend an existing home rather than writing a second one, and cite it. **[proposed]** Search also by the idea's **role in D** (what it records, what it computes, who may change it), not only by the source's words; a claim that re-derives a settled result without citing its home, or drops the home's qualification, is a defect.
   - **3a. Repeated material** [proposed; accepted in principle as a candidate for this revision, decided 2026-11-30T13:15:05Z]:
     1. a repetition is read in full, never skimmed (as §3);
     2. for each idea the book already holds, the draft states what the source adds or changes (a condition, a scope, a mechanism, a counterexample, a status, a strength, an open question). A difference is a refinement and gets a full claim; only an idea with no difference is a restatement, recorded briefly with its home;
     3. support is counted by lineage, not by copies (extending §4's rule for generalisations to all support): repetitions from one lineage (one author or adviser line, one shared working context, a copy or derivative of one text) are **one voice**. Independence is counted only where shown. **Without evidence either way, the form is "not shown independent", never "not independent"**;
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
   - **Qualifier check, Part A** (`qualifier_check.py`, decided 2026-12-01T19:10:25Z): lists the claims whose header carries a restrictive qualifier and flags restatements that may lack it. **[proposed]** It is an **aid, not a safeguard**: on §8.151–§8.155 it confirmed 4 of 59 unique flags, and found about 4 of about 25 drops the reviewers found by hand (the Professor's estimate, approximate). The safeguard is Part B (§6).
   - **[proposed]** The checks of a window are generated into one report (`window_checks.py` → `CHECK-REPORT.md`), each check keeping its own result.
9. **The previous settlement's changes are reviewed:** every review brief lists them as changed theory, **in full**, not "where used".

## 3. Reading depth and the window

- **Index order is the coverage line.** Every allowed source is opened and scanned whole; the index only suggests a depth. When index order reaches a source read earlier out of order, it is re-read against the source, not only against the book.
- **full:** the source carries theory; the whole loop applies.
- **skim, restricted:** only for a source that is **purely operational** (a diagram, a log, a listing, a form). A source that "repeats earlier material" is read full. One line on what it adds. **Safeguard:** the reviewer reads one skimmed source of the window blind.
- **The window** [proposed; one rule in place of v1.4 §3's window clause and working instructions W2 and W3]: the next sources in index order, decided in this order of precedence:
  1. **a source is never split**; a single source longer than 4,000 lines is a window of its own;
  2. **the line cap is hard:** the window ends before the next source that would take the in-order sources above **4,000 lines**;
  3. **the source count:** at most **5** sources; up to **10** for a **coherent series**: sibling documents of one conversation or one document family, as the Professor states in `WINDOW-NOTES.md` with the reason; the step-1 reviewer may contest it;
  4. **added sources:** at most **3**, each found by logged search, read whole as `topic-full`, with one line on why; they are not counted in the line cap, and are included in the reviewer's blind step; where several candidates are found, the earliest and the latest relevant one;
  5. **commissions:** a window of more than 5 sources is reviewed in two commissions.
- **Order of work in a window** (in force: working instruction K8; **[proposed]** sharpened after the deviations at C157–C161): read the sources; write the draft and **commit it with a draft event in `STAGE-EVENTS.tsv`**; only then dispatch the step-1 blind inventory. An inventory that reaches the Professor before the draft is committed is a deviation, recorded with what it could have primed; where the draft may have been primed, a second blind inventory, by a fresh reviewer and unopened by the Professor, is the inventory for step 2.
- **Overlapping windows** (working instruction W9): the Professor may read and draft the next window while reviewers check the current one; the next brief only after the current window settles and lists its changes; drafts relying on changed text are corrected before their brief.
- **Continuous reading** (working instructions W1, W10): the Professor reads window after window without a go-ahead. **Stop and report** for: a critical finding; a question that needs the Principal's ruling; an access problem (sealed, hold-out, quarantine, `00-access/`, git history); the consolidation gate. While a question is pending, reading continues, and a window waits only if its draft would rely on a definition, method rule, theory or architecture decision, or reading the question could change; before each window, record "independent of" or "waits on" each open question, with the reason.
- **A window's main work is its sources.** Kernel sections change only when a source changes the theory.
- A run of sources that adds nothing is information, not a reason to stop.

## 4. Writing

- **Section order:** plain language → definitions → claims and derivations → open questions → **What does not hold** (each refuted claim with its ID and reason) → references (corpus, then "External references").
- **Every chapter is a folder of section files** (`NN.MM-<name>.md`) with `NN.00-index.md`, `TODO.md` and, once revised, `NN.99-change-log.md`. Revision history lives only in the change log; no revision tags or correction notes in the theory text. **Section numbers are stable identifiers**; `TARGET-TOC.md` gives the reading order. Ch. 8 continues §8.100 onward; tools parse two and three digits.
- **Sections hold theory only** [proposed; enforces the line above]: sources, date, claims, open questions, What does not hold, R3 notes and theory-relevant qualifications. **Window administration** (sizes, similarity, dependency notes, timings, gate counts, method labels, drafting history, review history beyond R3 notes) lives in the window's review folder (`WINDOW-NOTES.md`, `W10-DEPENDENCY.md`, `STAGE-EVENTS.tsv`, `SETTLEMENT.md`). Sections cite sections, never window IDs, as homes. Existing text is brought into line at its chapter's rotation, not in a sweep.
- **Labels:** **Src** (a source states it), **Ded** (follows from cited premises), **Int** (an interpretation of cited evidence), **Hyp** (a conjecture), **Ext** (an outside work states it). No claim is stronger than its evidence.
- **Scope before recording:** every derived result states its scope and assumptions; a source's proposal is not written as an established definition.
- **Qualifiers travel with the claim** [proposed]: a body sentence, index row, map line or summary line that restates a qualified claim carries the qualifier (only, in form, in direction, in part, conditionally, on condition, for X).
- **Generalisation:** a claim beyond its case is one of four kinds: restricted (the case named); empirical generalisation (Hyp or Int, its support counted in independent lines); derivation (Ded from stated premises, as general as its premises); conjecture (Hyp). Sources with a shared origin count as one line. **No rate or interval without a random sample;** for a purposive sample, the count only.
- **Quotes** in quotation marks immediately before a full anchor `"…" [S0031 L49–52]`; a paraphrase has none.
- **Outside concepts (Ext):** one role each (tool, benchmark, gap-filler); mapped to the corpus (same idea under another name → Int; absent → Hyp; contradicting → a fork the outside concept does not win automatically); the *fit* validated (a credible source, the assumptions under which it applies, a corpus case where it applies and one where it does not); registered PROVISIONAL with origin `external`; listed in `06-theory/EXTERNAL-SOURCES.md`; never replacing what the corpus says.
- **Outside authors** (working instruction A7): no private person's or outside author's name is reproduced; eponymous terms and citations are allowed.
- **Formal models are tested on their trivial cases** (the empty mechanism set, a refuse-all mechanism, the unchanged state); a model a trivial case satisfies lacks its "must-do" requirements.
- **Rewriting a section of Ch. 0–2** has two steps, one section per window: scaffolding (`form_rewrite.py`), then integration, claim by claim, each claim keeping its number, meaning, assumptions, limits and status. Three kinds of change: editorial and evidence integration allowed; a substantive change only as a marked theory change, reviewed as new theory.
- **The canonical home of a concept:** the register (`CONCEPT-REGISTER.tsv`) owns identity, status, review and links, with at most a one-line gloss; **the defining section owns the definition and the argument, and governs when the two disagree** (the gloss is then corrected). A restated form of a concept INVALID as stated gets its own CON-ID, linked by `same_subject_as`.
- **Roles** (working instruction W8): items are tagged by role under the approved criteria (`ROLE-CLASSIFICATION-PROPOSAL.md`); supporting devices and estate records get one line with their home; summaries mark roles; the register's role column is filled at the next review; a wrong tag is a finding. **Known gap (open):** an object that fits no sub-type of the criteria (for example a [Ded] result about D, or about a source's own table) is tagged "supporting (no sub-type fits)" and listed for the criteria's next revision; it is not a finding.
- **Chapter summaries and themes** (working instructions K3, K4): `SUMMARIES/NN.SUMMARY.md` and `SUMMARIES/THEMES.md` are metadata, never cited; checked only for the chapters in scope.
- **`BOOK-OUTLINE.md`** arranges the sections by the RESEARCH-PURPOSE deliverables, shows what is missing, carries the kernel/application marks and the chapter rotation, and is updated at every consolidation.
- **Read before claiming:** text written by a helper or forked session counts as the Professor's only after the Professor has read it; until then it is listed in the brief as "not read by the author".
- **Implementation ideas** (working instruction W7) may be noted in `07-implementation-ideas/IDEAS-LOG.md`, outside the book; never cited, not reviewed.

## 5. Parallel lines (forks)

- Name both lines and the premise where they part. Classify: **factual** (decided by evidence: logic, then a deciding observation, then explanatory reach); **definitional** (both meanings kept, each under its own ID; the Professor decides definitional and technical choices with a stated reason, marked for review); **normative** (the Principal or the ARB).
- If nothing decides, both lines stay open, listed in the theory map.
- **A fork closed as a design sketch** (for example F22) gathers new questions in its TODO item and is reopened **only** by a critical finding or a new corpus source. Questions go to the Principal only if they are normative.

## 6. Review, after every window

The reviewer works under **`REVIEWER-INSTRUCTIONS.md`** (in `03-methodology/`), which is the one home of how a review is done (the blind inventory first, completeness, validity, verdicts, severity, the report). This section says what the Professor supplies and how findings are settled.

1. **The brief** (after the reviewer's blind inventory is saved): before and new; the whole theory map; the previous settlement's changes in full (§2 step 9); the dependency list (structure only); the falsification and challenge records (§2 step 2); the outputs of the checks (§2 step 8).
2. **Effort by risk:** an editorial change gets the mechanical checks only; a change of substance the window review; a foundational change two reviewers on different models.
3. **Reports** are saved verbatim, with their **sha256 recorded at receipt**. A finding stands unless disproved with evidence. Independence is process independence, not personal. Every report opens with its starting context (instruction files, repository state, commit subjects, other prompts) and whether any was used (working instruction K10).
4. **Step 2 includes:**
   - **the qualifier step, Part B** (decided 2026-12-01T19:10:25Z): for every claim in scope whose header carries a restrictive qualifier, the reviewer quotes every body sentence that states an agreement, an existence, a decision or a scope, and marks it inside or outside; outside is a finding. **[proposed]** The reviewer checks every index row and theory-map line of the section by hand **before** reading the Part A flags, then disposes of each flag (confirmed or false alarm) and records which hand-found drops the tool also found;
   - **[proposed] the checklist of recurring defects:** an existing settled home missed or its qualification dropped; lineage stated beyond its evidence.
5. **The settlement** (one per review):
   - every finding has a disposition and a **"resolved when"** condition, observable in the book, the register or the map; an open item names its role, reason and next action;
   - **corrections are made against the source**, not only for internal consistency: where a heading and its body disagree, the source decides what the source says;
   - **R3** (`inbound_citations.py`) is run on every accepted correction and **every line of its output gets a disposition**: unaffected, corrected, or reassess;
   - **the settlement-edit check** [proposed; evidence: four defects introduced by settlement edits in §8.155, 4 of C161's 16 citation edits]. For every settlement item that adds or re-homes a citation, `SETTLEMENT.md` carries one row: *item · cited home or source line · the phrase read there · the home's qualifier or label, carried or why not · consistent / not*. A reviewer's proposed wording is treated as a proposal, checked against the home like draft text. **Pass:** every such item has its row, marked consistent; an item without a row is not applied. The next window's step-2 reviewer checks the rows with the previous settlement's changes (§2 step 9);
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
- **Measures per window** [proposed: per 1,000 lines, replacing v1.4's per-window list and "per-source timing is not used", which contradicted working instructions K5 and K9]: active time of the Professor and the reviewers, sources and lines, the depth of each source (the Professor's and the reviewer's blind judgement), findings by severity and by class (missed home, dropped qualifier, overstated lineage, other); rates **per 1,000 lines**. **Comparability:** rates compare periods only as indications; sources differ in type, difficulty and form, and no rate shows quality equivalence. Also:
  - a **per-window report** of findings and misses, and restatement counts (working instruction K2);
  - per source, its highest **text similarity** to an earlier-read source, measurement only, input to §2 step 3a (working instruction K9);
  - at each consolidation, the Governance Engineer's **token measurement** from usage fields only, per 1,000 lines (working instruction K11).
- **A closing checklist:** every part of the instruction done, or not done with the reason.
- **Records:** normally two commits per window (the draft with its draft event before step 1; the settlement) (working instruction K8); one session-log line per review, pointing to its settlement and commit; `CONTEXT.md` only when the state changes. The access entry before a review stays (it proves the order).

## 12. The mixed method

- **Chronological reading for coverage** (§3) and **theory turns** for questions (§12b).
- **A consolidation every 25 sources read in index order**, **enforced by the reading tool**: `close_source.py` refuses the next `full` or `skim` source once 25 have been read since the last settled consolidation or milestone review, until that consolidation is settled. Each consolidation:
  - verdicts on the concepts without an independent consolidation verdict, and the SEQ order of the chapters touched;
  - **one or two older chapters in full, in the rotation recorded in `BOOK-OUTLINE.md`**;
  - **coverage against the saved window inventories** of its sources: each item COVERED, MISSING, DISTORTED or JUSTIFIABLY EXCLUDED;
  - **the review design** (decided 2026-11-30T13:20:29Z "until Rulebook v1.5 decides"; **[proposed]** kept as the rule, replacing v1.4's "two reviewers on different models", which practice never followed): **every part of the scope has one full reader; the sections written in the span are read by two reviewers on different models, blind to each other**; then a cross-chapter **integration review** that verifies every report on the copy and the sources, resolves conflicts between reviewers, records each pair's overlap (both / first only / second only), and dispositions every R3 line. *Evidence and its limit: at S0528–S0570 and S0571–S0596 the second reviewer found confirmed defects the first missed in every paired section; two consolidations support the design, they do not show it is reliable in general;*
  - a **term-usage concordance** of 10–20 high-risk defined terms, every line judged consistent, ambiguous, inconsistent or qualified (working instruction K6);
  - the qualifier check over the scope: Part A run, Part B by every reviewer, the flags' dispositions tallied by the integration;
  - the briefs pass the Governance Engineer's checklist (`CONSOLIDATION-BRIEF-TEMPLATE.md`, G1–G8) before the Principal authorises the start;
  - records its harness time, its settlement time and the defects found in the rotated chapters.
- **A fresh Professor session for each reading span** [proposed; evidence: −27% tokens and −8% active time per 1,000 lines against the pilot; residual defects 5.5 against 5.0 per 1,000 lines at the consolidation, which is about level and does not show equivalence]: at each consolidation's settlement the Professor writes a handover (position; working form; tools; the span's lessons; open items and forks; access rules) and stops; the next span runs in a new session started **from the repository root**, which reads the handover, this rulebook and the reviewer instructions, and loads only the book files a window needs. Sessions are not restarted more often until evidence shows it helps.
- **A planted-gap test at every second consolidation**, small (3–4 plants), aimed first at the classes missed so far. **[proposed: roles as practised since S0428–S0452 under working instruction K1; v1.4 named the Principal or the Rule Reviewer.]**
  1. **Plants** are made by the Governance Engineer, never the Professor, in a **frozen copy of the whole book**; the copy's build is checked independently (only the planted lines differ, one line each; no signal added);
  2. **custody:** the key and the copy's file list are sealed outside the repository, their sha256 recorded in the access record; the Principal keeps a custody copy;
  3. **blinding:** the preparation's commit subjects are neutral; before reviewers start, the Governance Engineer verifies and records that nothing visible to them names a `00-access/` file or signals the test (D-T2); the protocol, scope and safeguards go to the Principal before anything is commissioned (working instruction K1);
  4. **review:** the reviewers run the checks on the copy themselves and list every file they open;
  5. **scoring:** after all reports are saved and their hashes verified, the Governance Engineer scores each plant (found by whom; tool or judgement) and releases the key unedited into the review folder;
  6. **settlement in two stages:** stage 1 on the copy, **choosing each remedy from the copy and the sources only**; stage 2 on the working book, where every plant site is no change;
  7. results as counts, not rates.
- **At a consolidation without a test**, the Governance Engineer builds the frozen copy equal to the working book and verifies it file by file [proposed: as practised at S0571–S0596].

### 12b. Theory turns

- **When a question is ready:** a "missing" entry of `BOOK-OUTLINE.md`, an open fork, or collected kernel questions, with enough evidence in the book or a logged search showing the sources to read; or when a critical finding blocks dependent work.
- **A research question first:** what must be explained, what is necessary or derivable, what would disprove the proposed answer. The deliverable follows from the question (a primitive with its independence model; a step of the derivation chain; a boundary test as three separate analyses: necessary? must the kernel provide it? can an application provide it without breaking kernel invariants?).
- **How:** up to 8 sources by logged search, read `topic-full` (whole), or passages consulted as `branch-consult` with a theory-map snapshot taken first (`close_source.py --open-branch`) and predictions recorded before index order reaches them; the reading position never moves; **three reviewers** (two lane reviewers on different models, one theory reviewer), blind-first (working instruction A8; v1.4 said "two reviewers on different models"); the result goes into the book and `BOOK-OUTLINE.md`.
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
| `PRINCIPAL-DECISION-RECORD-RULES-20261018.md` | record | the Principal's decisions; authoritative for what was decided |
| `CORPUS-ALLOWED.tsv` | record | the allowed list; authoritative for access (§7) |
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

Tools implement rules; they never define them. Where a tool and this rulebook differ, the rulebook governs and the tool is corrected.
