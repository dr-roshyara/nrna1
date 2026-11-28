# What we can change in the research and knowledge-extraction strategy

| Field | Value |
|---|---|
| Status | **The Governance Engineer's proposal**, on the Principal's request of 2026-11-28 ("now after analysing all prepare a document on what we can change to our current research and knowlege extraction strategy."). **It decides nothing.** Each change reaches the Principal as a separate decision, one at a time, with a copy-ready line. Under Rulebook v1.4 L45 ("Optimisation happens at fixed points, with each consolidation evaluation, on evidence"), the S0403–S0427 gate is the place to decide |
| Inputs | Seven adviser outputs (DeepSeek ×2, ChatGPT ×4, Perplexity ×1) and their assessment, `ASSESSMENT-OF-DEEPSEEK-EFFICIENCY-REVIEW-20261128.md` §1–§9; `PAPER-READING-STRATEGY-AND-EFFICIENCY-20261111.md` (E1–E5); `RULEBOOK-v1.4.md`; `06-theory/RESEARCH-PURPOSE.md`; the read log and START-TIMES; the C112–C117 settlements; C115 W-01 |
| Labels | **[V]** checked in the records · **[I]** interpretation · **[P]** proposal · **[D]** the Principal's decision · **[U]** unknown |
| Revision | **v2 (2026-11-28)**, after an adviser review titled "Principal DDD Architect Review" (ChatGPT, pasted by the Principal; advisory, no lane role). Changed: C3, C5, C6, C7, C8, C9, §6, and the new §4a (conditions R1–R5). The GE's disagreements with that review are recorded first, in §9. **v3 (2026-11-28):** the adviser's review of v2 accepted all four disagreements and asked for three clarifications, all agreed and applied: C1's dependency boundary, C3's three-part report, and C6's non-authority. R1–R5 are proposed as standing conditions for the whole efficiency initiative. The decision package is in §10 |

---

## 1. Where we stand

- **[V] Coverage.** 416 of 2,734 allowed sources have been read whole, in order (S0001–S0427, none skipped), plus 36 out of order. 2,318 remain.
- **[V] Speed.** S0403–S0427 took **1 h 47 min for 23 sources**, about **4.7 min a source**, read, reviewed and settled, with overlapping windows (E1). These sources were about twice the average length.
- **[V] Where the time went.** From 4 to 26 November no reading happened, and the lane has commits on only three of those days. Both theory turns ran and settled on one day (2026-11-11). **[I] The calendar loss was idle days, not reading, review or theory turns.**
- **[V] Yield.** The concept register has held at 265 since 2026-10-26, about 250 sources ago. The last four windows recorded "no new concept".
- **[V] Quality.** The last six windows had 108 findings (15–20 each). The one critical finding (C115 W-01) was a definition **used in the wrong sense across about 20 settled sections**, unchanged in the register. It passed one consolidation and was found while reviewing a window whose only claim was tagged supporting.
- **[V] Detection.** The planted-gap scores were 3 of 4, 3 of 4 and 2 of 4. Stale cross-references were missed 3 times in 4.

## 2. What the seven adviser outputs showed

**Agreed by all (not independent evidence: same prompt, same figures):**
- do not change the coverage rule yet; test first;
- add mechanical checks;
- keep blind-first review, planted-gap tests, access rules and the Principal's authority.

**Corrected by the Governance Engineer against the records:**
1. The 23-day pause was **idle days**, not theory turns (§1). Running theory turns alongside reading would have saved about one day.
2. **A lighter review for supporting-only windows would have missed W-01.**
3. **W-01 was a misuse of an unchanged definition.** Checks that fire on a *change* of definition (register diff, dependency graph) would not have caught it.
4. A saturation sample of 80 bounds the new-concept rate only below about 4.6 % a source; about 370 are needed for 1 %.
5. Under Rulebook §3 (L78), a source read out of order is **read again** when index order reaches it, so a saturation sample is not free.
6. ChatGPT's later answers treat the continuous-reading rule (P2) as adopted. **It is not.**

**What the advisers added that we keep:**
- **separate the three questions of coverage, ordering and review depth;**
- measure the baseline first, then make one change at a time;
- a term-usage concordance (P3);
- a random control group and two clean batches in a row before any reduction;
- "deferred, not excluded";
- report the severity of findings, not only their counts;
- disagreements reported by type;
- **a structured knowledge ledger**, so that two independent extractions can be compared.

## 3. Principles for the changes

1. **Coverage, ordering and review depth are three separate decisions.** None is changed through another.
2. **Measure first, then change one thing at a time.** Changes that alter no output (measurement, additive checks) may run together. Changes that alter output are tested one at a time, in shadow where possible.
3. **Additive before subtractive.** Checks and structure come before any reduction in reading or review.
4. **Reading is also how the book is audited.** Errors in settled text are found when new windows cite it (W-01). Anything that reduces reading or book-writing needs **P3 in force first**, to replace that audit.
5. **The Principal decides every change to the method.** An adviser or a rule of thumb never does.
6. **The goal is the theory** (RESEARCH-PURPOSE's five deliverables). Throughput serves it and is never traded against review quality.

## 4. The changes, in four phases

### Phase 1: run continuously, and measure (decide at this gate)

**C1. Continuous reading (P2).**
- **What:** reading no longer waits at a consolidation that needs no decision, or while an unrelated question to the Principal is pending.
- **Why [V]:** the calendar loss is idle days and waiting.
- **Risk:** a pending answer could change text that later windows rely on. Those windows stop, and the report names them.
- *(v3)* **The dependency boundary.** A window waits only if its draft would rely on something the pending question could change:
  - a definition;
  - a method rule;
  - a theory or architecture decision;
  - a reading of a source or of settled text that the question puts in doubt.

  Before drafting each window, the Professor checks it against every open question and records "independent of Q-n", or "waits on Q-n" with the reason. **A question existing somewhere in the research does not stop unrelated windows.**
- **Measure:** sources per calendar day; hours blocked.
- **Copy-ready (v3):**
  > "From the S0403–S0427 consolidation on: when a consolidation settles with no critical finding and no question for the Principal, report and continue reading without waiting. While a question to the Principal is pending, reading also continues; a window waits only if its draft would rely on a definition, method rule, theory or architecture decision, or reading of a source or settled text that the pending question could change. Before each window, record 'independent of' or 'waits on' each open question, with the reason. Critical findings and the other stop conditions still stop the work. This replaces the gate stop in W1; W1 is otherwise unchanged."

**C2. Stage timing (P4, with E5).**
- **What:** for the next 10 windows, record timestamps for each stage: read/draft, step 1, step 2, settlement, gate wait. Also classify each finding as found at the window review, at the consolidation, or both (E5).
- **Why:** every adviser asked for the stage split, and no record has it [U].
- **Risk:** none; it adds a few lines per window.
- **Copy-ready:**
  > "For the next 10 windows, record start and end times for drafting, reviewer step 1, step 2, settlement and any gate wait, and for each finding whether it was found at the window review, the consolidation, or both. Report at the S0428–S0452 consolidation."

**C3. Term-usage concordance (P3).**
- **What:** at each consolidation, for 10–20 high-risk defined terms (starting with "the identity link"):
  1. a tool lists every use in the working book, **with its file and line**: the exact term, its inflected forms, and the synonyms recorded for it in `tmp/tools/book_synonyms.tsv` (v2). Uses of the concept without any of these words are not searched by the tool; reviewers note them if they meet them;
  2. a reviewer marks each use as consistent, ambiguous, inconsistent or contextually qualified against the recorded definition;
  3. inconsistent uses get correction notes.
- **Why [V]:** this is W-01's failure class, which no existing check covers.
- **Risk:** false positives, which are recorded.
- **Measure:** flags, confirmed drift, misses.
- *(v3)* **Reported in three separate parts**, so that the search is not mistaken for a complete semantic audit:
  1. **search coverage:** the terms, forms and synonyms searched, and the files covered;
  2. **confirmed concordance findings:** what the reviewers verified among the listed uses;
  3. **review-discovered drift:** problems found outside the tool's list.
- **Copy-ready (v3):**
  > "From the S0403–S0427 consolidation, a term-usage concordance: for 10–20 high-risk defined terms, starting with 'the identity link', a tool lists every use of the exact term, its inflections and its recorded synonyms in the working book, with file and line, and the consolidation reviewers mark each as consistent, ambiguous, inconsistent or qualified against its definition; inconsistent uses get correction notes. The report keeps three parts separate: what the tool searched, the findings confirmed among its listed uses, and any drift found outside its list. False positives are reported."

**C4. Mechanical checks (E2, extended).**
- **What:** before every review and settlement, a tool checks:
  - that every § reference resolves to an existing heading (E2);
  - for duplicate section identifiers;
  - that every reviewed window has a settlement giving every finding a disposition.
- **Why [V]:** stale pointers were missed 3 times in 4. The quote, tag and undefined-term checks already exist.
- **Copy-ready:**
  > "The Professor adds to the step-8 tools: every § reference must resolve to an existing heading or be listed with its reason; no duplicate section identifiers; every reviewed window has a settlement with a disposition for every finding. They run before every review and settlement from the next window."

**C5. Housekeeping (E3, E4).** Consolidation scope is built from the window records, and each window normally has two commits. Unchanged from the 2026-11-11 paper; small gain, no risk.
- *(v2)* **Two commits is a convention, not a rule.** What must hold:
  - every window can be reconstructed;
  - the draft is committed before the reviewer's step 1;
  - draft and settlement are traceable;
  - the consolidation scope can be reproduced.
- A correction commit is always allowed.

### Phase 2: structure and self-checks, no reduction (after about 10 windows of the Phase 1 baseline)

**C6. A drift and absorption check from existing records.**
- **What:** compare each window's blind step-1 inventory, written before the reviewer sees the draft, with the draft's dispositions.
  - **Absorption:** list every idea the inventory treats as new that the draft files as a restatement.
  - **Drift:** compare those rates between early windows and late windows.
- Disagreements are reported **by type**: new vs restatement; refinement vs restatement; a missed critical distinction.
- **Why:** this tests whether "no new concept" reflects the corpus or a rising bar. **It needs no re-reading.**
- **Risk:** the inventories differ in format over time, so only a comparable subset is used, and the subset is stated.
- *(v2)* **Reported descriptively.** The report states:
  - the populations compared;
  - the limits of comparability: source kinds, window length, inventory format, role distribution, the theory's maturity and changes in vocabulary;
  - which differences are descriptive only.
- **A change in the absorption rate is not, by itself, evidence of drift or of saturation.**
- *(v3)* **No authority.** The C6 analysis is descriptive and diagnostic. It does not establish saturation, does not certify the reliability of extraction, and does not authorize any reduction in reading, coverage or review depth. Those remain separate decisions for the Principal.
- *(v2)* **Timing:** it changes no output and needs no new reading, so it can run during Phase 1 (see §9, disagreement 3; accepted by the adviser, v3).
- **Copy-ready (v3; for the Governance Engineer, nothing to send to the Professor):**
  > "The Governance Engineer compares the blind step-1 inventories of C89–C117 with each window's dispositions, reporting by type every idea the inventory treats as new and the draft files as restatement, and whether that rate changes over time, with the populations compared and the limits of comparability. The analysis is descriptive: it does not establish saturation, certify extraction reliability, or authorize any reduction in reading, coverage or review. Report before any saturation test is designed."

**C7. Knowledge-ledger shadow pilot.**
- **What:** for 2–3 windows, the Professor also writes a small structured ledger per source: location, unit text, a disposition in the book's existing vocabulary, and concept references. The blind reviewer writes the same format **before** seeing it. **The book, review and settlement are unchanged.**
- **Why:**
  - it makes yield measurable as new, refines, qualifies, contradicts and reinforces per 100 sources;
  - two independent extractions give an agreement rate and **a basis for analysing what both missed**. *(v2)* **A capture–recapture estimate (asked for in `RESEARCH-PURPOSE.md` L80) is exploratory only, not a pilot result.** Its assumptions may fail here:
    - the two readers read the same source with the same vocabulary, so their misses may be correlated;
    - units must be matchable;
    - capture probabilities vary by unit;
    - both may miss the same hard material;
  - it prepares a later choice to write book sections only when theory changes.
- **Risk:**
  - a second record can disagree with the book, so a consistency check is part of the pilot;
  - **the schema is itself a model of knowledge,** so it stays minimal and is never cited as theory.
- **Measure:** extra minutes per source; agreement by type; ledger–book inconsistencies; whether it yields C9's measures.
- *(v2)* **Fields, and nothing more:**
  - source ID;
  - location (file and line);
  - the unit;
  - the unit's type, from a short list **fixed before the pilot**;
  - disposition, in the book's existing vocabulary;
  - concept reference;
  - extractor (Professor or reviewer);
  - reconciliation (agree, disagree, missing on one side).
- The type list and the disposition vocabulary are written down before the first pilot window and not changed during the pilot (R3).
- **Copy-ready:**
  > "Run a shadow knowledge-ledger pilot on 2–3 windows after the Phase 1 baseline: the Professor writes a minimal per-source ledger (location, unit, disposition in the book's vocabulary, concept references) and the blind reviewer writes the same before seeing it; book, review and settlement unchanged. Report extra time, agreement by type, ledger–book inconsistencies and the yield counts."

### Phase 3: the coverage question (after Phase 2 reports)

**C8. What governs coverage? [D]**
- [V] RESEARCH-PURPOSE (L80) treats coverage as **one component of a convergence vector** (coverage, uncertainty, evidence, structure, provenance), with unseen knowledge to be estimated.
- [V] The Rulebook makes reading in index order the coverage line (§3 L78), third in priority after critical problems and new theory (L45).
- **Options:**
  - **(a)** Full coverage remains a requirement of the research. The saturation test then only informs **ordering**.
  - **(b)** Coverage is one measure of sufficiency. A pre-registered test may justify **deferring** (never excluding) parts of the corpus.
- **Recommendation:** decide after C6 and C7 report, because they show whether "no new concept" is trustworthy.
- *(v2)* **(a) is today's rule and stays the default until you decide otherwise.**
- **(b) is a method change, not an optimisation.** It would need a Rulebook change. Before it could be chosen, these questions need written answers:
  - sufficiency relative to which deliverables;
  - what evidence defers a source;
  - how rare, high-severity findings are treated;
  - what happens if a deferred source later contradicts the theory;
  - whether a deferral expires;
  - what reopens deferred material;
  - how deferral changes the claim that the theory was rebuilt from the corpus.
- **A low new-concept rate alone never justifies (b).**

**C9. Saturation test (P1), designed for the answer to C8.**
- **Sample:**
  - **stage A,** about 80 sources from S0428–S2734, stratified by index quartile and folder, plus a random control group;
  - **stage B,** up to about 370, only if stage A is clean.
- **Measures per 100 sources:**
  - new concepts;
  - refinements, qualifications and contradictions (from C7 if adopted);
  - substantive corrections to settled core text;
  - critical findings;
  - severity as well as count.
- **Thresholds are fixed before the draw.** Reduce only after two clean batches in a row, with the control group agreeing.
- **Cost:** one extra read per sampled source under §3 L78, about 6 hours for 80 and 29 hours for 370, unless the Principal waives the re-read for test sources.
- *(v2)* **Not to be commissioned in this form.** The design is completed only after C6, C7 and C8, and must state:
  1. **Primary outcome:** a *material knowledge contribution*, in C7's fixed taxonomy (new, refines, qualifies, contradicts, corrects settled text), with severity. **"New concept" is one category among these, not the outcome.**
  2. **A threshold per category,** written before the draw.
  3. **A "clean batch":** no critical finding; no correction of settled core text; no contradiction of a settled claim; new, refines and qualifies each at or below its pre-set ceiling; the planted-gap score not below its floor.
  4. **The control group's purpose:** a simple random sample from all unread sources, read the same way, to check that the stratification did not bias the result. If its rates differ from the strata's beyond a pre-set margin, the batch is not clean. If no such purpose is needed, it is dropped.
  5. **Population:** unread sources only (S0428–S2734), with the strata and their sizes listed before the draw.
  6. **The re-read:** either the test pays one re-read per sampled source, or a waiver is decided, stating what it loses (a later check of the book against the source).
  7. **Compatibility** with the answer to C8.

### Phase 4: experiments on depth and synthesis (only on Phase 1–3 evidence)

**C10.** Each of these is a **separate shadow trial**, considered only after Phases 1–3:
- **lighter review for some windows:** shadow only, and never decided by tag alone, because of W-01;
- **book sections only for windows that change theory:** needs C3 in force and C7's results;
- **a different reading order:** needs C8's answer;
- **tiered depth with a permanent random audit:** only under C8 (b) and a passed C9.

## 4a. Conditions on every change (v2)

- **R1 Ledger authority.** The ledger is experimental and below the book, review and settlement. It is never cited as theory, and nothing in it binds until the book carries it.
- **R2 Extraction independence.** The blind reviewer writes its extraction before seeing the Professor's ledger or draft, under the existing review access rules.
- **R3 Fixed classification.** Every count over time (new, refines, qualifies, contradicts, corrects) uses a taxonomy fixed before measurement begins. Any change to the taxonomy restarts the count.
- **R4 Reversibility.** Every change can be undone without losing coverage, provenance, review records, book history, settlements or decisions.
- **R5 Isolation.**
  - Additive changes (C2, C3, C4, C6) may run together, because they change no output and their records stay separate.
  - Method changes (C8, C9, C10) are decided and tested **one at a time**.

## 5. What does not change

- Every source is read whole, in index order, until the Principal decides C8 otherwise.
- Blind-first review; no git history for reviewers; review by sessions independent of the drafting process.
- Planted-gap tests at every second consolidation; the next is S0428–S0452, prepared by the GE under K1.
- Access discipline: the allowed list only; never sealed, hold-out or quarantine material; **no corpus or book text to outside services**. Adviser prompts carry process facts only.
- Critical findings and the other stop conditions stop the work.
- One writer of the book (the Professor); the Principal decides.

## 6. What it could mean for time [I]

| | Estimate |
|---|---|
| Reading, review and settlement at 4.7 min a source | about 180 hours for 2,318 sources |
| Consolidations: about 93 more, about 40 min each, plus about 50 min for each of about 46 planted-gap tests | about 100 hours |
| Total running time | **about 280 hours, about 35 working days of 8 hours** (about 100 sources on a reading day) |
| What Phase 1 changes | the idle days and gate waits, which were most of the calendar so far, not the hours |
| What could shorten the hours | C10 changes (Phase 4), and a C8 (b) answer backed by a passed C9 |

**[U]** The stage split, and how the 4.7 minutes holds on average-length sources, are unknown until C2 reports.

*(v2)* **This is a planning estimate, not a forecast.** It leaves out the cost of the ledger pilot, the term audits, experiments, rework, interruptions and decision latency. **No completion date is committed on it.** C2 replaces it with measured figures.

## 7. Decision order (one at a time)

| # | Decision | When |
|---|---|---|
| 1 | **C1** continuous reading | now |
| 2 | **C2** stage timing | now |
| 3 | **C3** term-usage concordance | now, at this consolidation |
| 4 | **C4** mechanical checks, with **C5** housekeeping | now |
| 5 | the A_T axiom-independence theory turn (from the earlier gate list) | at this gate; runs without pausing reading if C1 is in force |
| 6 | **C6** drift and absorption check | now or after this consolidation; it changes no output (v2) |
| 7 | **C7** ledger shadow pilot | after about 10 windows of baseline |
| 8 | **C8** what governs coverage | after C6 and C7 report |
| 9 | **C9** saturation test | design completed after C6, C7 and C8; commissioned only then (v2) |
| 10 | **C10** experiments | on evidence, one at a time |

## 8. The final change points, for review

*Added on the Principal's request ("include the final change points to review"). One row per change: what is done today, what would change, and what it touches. Mark each as approve, change or reject; nothing applies until approved and sent.*

| # | Change point | Today | After the change | Touches | Kind | Phase |
|---|---|---|---|---|---|---|
| C1 | Continuous reading | Reading stops at every consolidation gate until the Principal answers | Reading continues through a gate that needs no decision, and while an unrelated question is pending; affected windows are named and wait | Working instruction W1 (new row) | operation | 1 |
| C2 | Stage timing, and where each finding was found | Only overall start and stop times per source | Times per stage for 10 windows; each finding marked window, consolidation or both | Window records; per-window report (K2) | measurement | 1 |
| C3 | Term-usage concordance | No check of how defined terms are used | 10–20 high-risk terms checked at each consolidation (the exact term, its inflections, recorded synonyms; each use with file and line); inconsistent uses corrected with notes | Consolidation commissions; a new tool | additive check | 1 |
| C4 | Mechanical checks (E2+) | Quotes, tags, undefined terms checked | Also § references, duplicate section numbers, settlement completeness | Step-8 tools | additive check | 1 |
| C5 | Housekeeping (E3, E4) | Consolidation scope rebuilt by hand; 2–3 commits per window | Scope built from window records; two commits per window | Consolidation preparation; commits | administration | 1 |
| C6 | Drift and absorption check | Not done | The GE compares blind inventories with draft dispositions, by type and over time; no re-reading; reported descriptively, with its limits | GE analysis only | measurement | 1–2 |
| C7 | Knowledge-ledger shadow pilot | Knowledge exists only in book prose and inventories | 2–3 windows also produce a minimal structured ledger (fixed fields and taxonomy) by the Professor and the blind reviewer; book unchanged; the ledger is non-authoritative (R1); capture–recapture exploratory only | Window process during the pilot | experiment | 2 |
| C8 | What governs coverage | Rulebook: every source whole, in index order | (a) unchanged, or (b) coverage is one measure of sufficiency; deferral allowed after a passed test | Rulebook §3 reading; RESEARCH-PURPOSE L80 | **method decision [D]** | 3 |
| C9 | Two-stage saturation test | Not done | **Design only, after C6–C8:** 80 sources, then up to 370; primary outcome material knowledge contribution with severity; per-category thresholds and "clean batch" defined; control group's purpose stated; re-read resolved | Reading order during the test | experiment | 3 |
| C10 | Depth and synthesis experiments | Full review of every window; a book section per window | Shadow trials, one at a time: lighter review; sections only when theory changes; reading order; tiered depth | Review and book process | experiments | 4 |

**Not proposed, after review:**
- running theory turns in parallel as a separate stream: about one day of gain;
- lighter review chosen by tag alone, and checks that fire only on a change of definition: either would have missed W-01;
- a bundled multi-change block, and a stop on any disagreement with the book;
- moving the frozen copies out of the repository;
- larger windows beyond W3;
- an active-learning ranking of sources.

**Unchanged, under every change point:** full reading until C8; blind-first review; planted-gap tests; access rules (no corpus or book text to outside services); stop on critical findings; one writer; the Principal decides.

## 9. Disagreements with the adviser review of v1, recorded before the v2 changes

*The review ("Principal DDD Architect Review", ChatGPT, pasted by the Principal 2026-11-28) recommends approving the direction with conditions. The GE agrees with most of it and has applied it in v2. The GE disagrees on four points:*

1. **Option (b) of C8 does not change the research purpose.**
   - The review says (b) "potentially changes what the research program means by completeness" and needs "an explicit revision to the research-purpose and rulebook".
   - [V] `RESEARCH-PURPOSE.md` L80 already treats coverage as one component of a convergence vector, with unseen knowledge to be estimated. Full reading in index order is a **Rulebook** rule (§3 L78), ranked third in priority (L45).
   - [I] So (b) would change the Rulebook to fit the purpose as written, not change the purpose.
   - **The review's caution stands**: (a) remains the default, and (b) needs written answers to its questions (C8, v2).
2. **C3 should not search for "uses of the concept without the exact terminology".**
   - Such uses have no bounded search; a tool cannot list them, and a reviewer cannot be asked to find all of them.
   - [V] W-01 was the exact term ("the identity link") used in the wrong sense.
   - v2 bounds the search to the exact term, its inflections, and synonyms recorded in `book_synonyms.tsv`. Other uses are noted when met, not searched for.
3. **C6 need not wait until after Phase 1.**
   - It reads only existing records and changes no output, so under R5 it may run alongside Phase 1. Its result is needed before C8.
4. **"Confirm the actual existing operating rule" (C1).**
   - [V] The rule in force is W1: reading stops at each consolidation gate and on stop conditions (`WORKING-INSTRUCTIONS-IN-FORCE.md`, 2026-11-02).
   - C1 is not adopted. The review's own text calls it "already implemented" in earlier rounds, which is wrong. C1's effective date is the date it is sent to the Professor.

**Agreed and applied in v2:**
- C3's locations;
- C5's invariant;
- C6's descriptive reporting;
- C7's minimal fields, fixed taxonomy, and capture–recapture as exploratory only;
- C8's default and its questions for (b);
- C9 deferred, with its seven prerequisites;
- the time figure as a planning estimate;
- the conditions R1–R5 (§4a).

## 10. The decision package (v3)

*The adviser recommends "Approve Phase 1 + C6 now". These are the lines, unchanged from the sections above. Each takes effect only when the Principal approves it to the Governance Engineer, and, for the Professor's items, when it is sent.*

| # | Change | To whom | Line |
|---|---|---|---|
| 1 | C1 continuous reading | Professor | C1, copy-ready (v3) |
| 2 | C2 stage timing | Professor | C2, copy-ready |
| 3 | C3 term-usage concordance | Professor (in the S0403–S0427 consolidation commissions) | C3, copy-ready (v3) |
| 4 | C4 mechanical checks | Professor | C4, copy-ready |
| 5 | C5 housekeeping | Professor | "Consolidation scope is built from the settled window records; a window normally has two commits, the draft with its step-8 record before the reviewer's step 1, and the settlement; what must hold is that every window can be reconstructed and traced; correction commits are allowed." |
| 6 | C6 drift and absorption check | Governance Engineer | C6, copy-ready (v3) |
| 7 | R1–R5 as standing conditions | both | "R1–R5 (§4a of the strategy proposal) apply to every change made under this efficiency initiative." |

**Deferred, each a separate later decision:** C7 (after about 10 baseline windows), C8, C9, C10.
