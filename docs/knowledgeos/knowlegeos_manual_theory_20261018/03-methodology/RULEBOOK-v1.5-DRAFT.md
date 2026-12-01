# Rulebook v1.5: KnowledgeOS theory research (DRAFT)

| Field | Value |
|---|---|
| Status | **DRAFT by the Governance Engineer, 2026-12-01, for the Principal's decision** (the Principal, 2026-12-01: "draft the rulebook v1.5"). **Not in force.** Rulebook v1.4 and the index of working instructions stay in force until the Principal approves this text |
| Replaces, once approved | `RULEBOOK-v1.4.md` and `WORKING-INSTRUCTIONS-IN-FORCE.md` (both stay as history). **This is the one rulebook**: nothing outside it and `REVIEWER-INSTRUCTIONS.md` carries a rule. Decisions taken after approval are added to §13 (amendments) until the next revision |
| Structure | v1.4's section numbers are kept, so that citations in the book and the records stay valid. §0 is new (principles); §13 is new (amendments). Each rule names the principle it applies, in brackets: [P1]–[P5] |
| Evidence | `RULE-ANALYSIS-20261130.md` (L-1 to L-8); `PROPOSAL-EXTRACTION-EFFICIENCY-20261130.md` §11–§16; `PROPOSAL-REPEATED-MATERIAL-RULE-20261130.md` (W12); `PROPOSAL-QUALIFIER-CHECK-20261201.md`; the consolidations S0528–S0570 and S0571–S0596 (integration reports, settlements) |
| Applies | from the first window after approval; rules apply forward only |
| How to read this draft | It shows **only what changes**. Where a section says "as v1.4" or "unchanged", the approved version carries v1.4's text verbatim, so that the rulebook stands alone once v1.4 is history |

## 0. Principles

Every rule below applies one of five principles. Where a rule and its principle seem to conflict, the conflict is brought to the Principal (§7).

- **[P1] Never state more than the evidence.** Labels, scope, qualifiers, generalisation and verdict statuses all serve this. A qualifier dropped in a restatement is a defect of this kind.
- **[P2] One fact, one home.** A concept, definition, rule or decision has one canonical home; other places cite it. This applies to the rules too: this rulebook is their one home.
- **[P3] Independence makes a check worth something.** Blind inventories, frozen copies, access limits and reviewers on different models exist to keep checks independent of the work checked.
- **[P4] The source decides.** Report the source faithfully first; then judge it by the theory. Corrections are made against the source.
- **[P5] Change by evidence, at fixed points.** The method changes at consolidations, on measured evidence, reversibly, one change at a time where it can be isolated; never silently between them.

## 1. Purpose

*(Unchanged from v1.4 §1: the five questions that matter for the theory, and the Principal's statement "Theory first, evidence driven, continuously challenged", 2026-10-19, verbatim.)*

> **The measure of success is a complete and correct theory** (the Principal, 2026-11-30: "here we focus on extracting the theory and ideas than in administrative work. if professor finds better suggetion form his ai intelligence,that is also accatable. main thing is the theory is complete and correct."). Administration is kept to what correctness, traceability and independence need. The Professor's own ideas are welcome, labelled Ded, Int or Hyp, and reviewed like any claim.

Build the theory of KnowledgeOS from the corpus. **The work is the theory.** The wording need not match a source, but **the meaning must** [P4]. The corpus is reported faithfully **and judged by the theory**: a statement reported faithfully as Src may still be INVALID.

**Priority when time or attention is short:** a critical foundational problem; then the validity of new and changed theory; then coverage in index order; then book form. A lower priority may wait; it is never dropped. **Optimisation happens at consolidations, on evidence** [P5]: a method change is proposed with its evidence, tried reversibly where possible, measured, and decided by the Principal.

## 2. The core loop, per source

Steps 1–2 and 4–9 as in v1.4 §2, with these changes:

- **Step 1a, reconstruct first** [P4] *(from the pilot practice E-2)*: for each source, state its contribution on its own terms (mechanism, reasoning, conditions, limits, open questions) in the section's reconstruction subsection, **without book homes or lineage readings**; then map it to the book.
- **Step 3, "Is it already in the book?"** is strengthened [P2] *(evidence: 16 missed existing homes at S0571–S0596)*: search by the idea's role in D (what it records, what it computes, who may change it), not only by the source's words (`book_search.py`, lexical and `--meaning`); read the top hits; mark each *same / extends / different*. A claim that re-derives a settled result without citing its home is a defect.
- **Step 3a, repeated material** [P1, P4] *(W12, decided in principle 2026-11-30, option (b))*:
  1. a repetition is read in full, never skimmed;
  2. for each idea the book already holds, the draft states what the source adds or changes (a condition, a scope, a mechanism, a counterexample, a status, a strength, an open question); a difference is a refinement, in a full claim; only an idea with no difference is a restatement, recorded briefly with its home;
  3. support is counted by lineage, not by copies (extends v1.4 §4's rule for generalisations to all support): repetitions from one lineage are **one voice**; independence is counted only where shown; **without evidence either way, the form is "not shown independent", never "not independent"**;
  4. near-copies form one family (near-duplicate measurement, §10, or a plain variant); the draft records the family and reports only what differs; an exact copy is counted once;
  5. review checks the restatement and refinement calls against the blind inventory.
- **Step 8, before every review and every settlement,** adds two checks to R1, R2, the quote check and the dependencies:
  - **mechanical checks** (`mechanical_checks.py`): § references resolve or are listed with a reason; no duplicate section identifiers; every reviewed window settled with a disposition for every finding;
  - **the qualifier check** (`qualifier_check.py`, Part A): it lists the claims with restrictive qualifiers and flags restatements that may lack them. **It is an aid, not a safeguard** (at S0571–S0596: 93% false alarms, recall about 15–20%); the safeguard is the reviewer's Part B (§6).
- **One generated check report per window** (`window_checks.py`, `CHECK-REPORT.md`), each control keeping its own result *(from A-1)*.

## 3. Reading depth and the window

- **Index order is the coverage line**; full and skim as v1.4 §3 (skim only for a purely operational source; a source that repeats earlier material is read full, §2 step 3a).
- **The window** *(one rule, in place of v1.4 §3, W2 and W3)*: the next **5 sources** in index order, at most **about 4,000 lines**, plus **at most 3 added sources** found by logged search and read whole as `topic-full`. For a **coherent series of short documents**, up to **10 sources** within the same line cap, with the review split into two commissions.
- **Order of work in a window** [P3] *(K8, sharpened after the deviations at C157–C161)*: read the sources; write the draft and **commit it, recording a draft event**; only then dispatch the step-1 blind inventory. A step-1 inventory that reaches the Professor before the draft is committed is a deviation; where the draft may have been primed, a second blind inventory from a fresh reviewer, unopened by the Professor, is used for step 2.
- **Overlapping windows** *(W9)*: the next window may be read and drafted while the current one is reviewed; its step-2 brief goes out only after the current window settles and lists its changes; drafts relying on changed text are corrected before their brief.
- **Continuous reading** *(W1, W10)*: the Professor reads window after window without a go-ahead. **Stop and report** for: a critical finding; a question that needs the Principal's ruling; an access problem (sealed, hold-out, quarantine, `00-access/`, git history); the consolidation gate. While a question is pending, a window waits only if its draft would rely on what the question could change; before each window, record "independent of" or "waits on" each open question, with the reason.
- **Changed sources** *(W5)*: closing a source checks the allowed list's disk status; S2444 needs a ruling before it is opened.
- A window's main work is its sources; a run of sources that adds nothing is information, not a reason to stop.

## 4. Writing

As v1.4 §4, with these changes:

- **Sections hold theory only** [P2] *(L88 enforced; pilot practice S-1)*: sources, date, claims, open questions, What does not hold, R3 notes and theory-relevant qualifications. **Window administration** (sizes, similarity, dependency notes, timings, gate counts, pilot labels, drafting history, review history beyond R3 notes) lives in the window's review folder (`WINDOW-NOTES.md`, `W10-DEPENDENCY.md`, `STAGE-EVENTS.tsv`, `SETTLEMENT.md`). Cite sections, never window IDs, as homes.
- **Keep each claim inside its header qualifier** [P1]: a body sentence, index row, map line or summary line that restates a qualified claim carries the qualifier.
- **Roles** *(W8)*: items are tagged by role under the approved criteria (`ROLE-CLASSIFICATION-PROPOSAL.md`); supporting devices and estate records get one line with their home; summaries mark roles; a wrong tag is a finding.
- **Section numbers** *(W4)*: Ch. 8 continues §8.100 onward; 08.99 stays the change log; section numbers are stable identifiers.
- **Chapter summaries and themes** *(K3, K4)*: `SUMMARIES/NN.SUMMARY.md` and `THEMES.md` are metadata, never cited; checked for the chapters in scope.
- **Outside authors** *(A7)*: no private person's or outside author's name reproduced; eponymous terms and citations allowed.
- **Implementation ideas** *(W7)* may be noted in `07-implementation-ideas/IDEAS-LOG.md`, outside the book; never cited, not reviewed.

## 5. Parallel lines (forks)

*(Unchanged from v1.4 §5.)*

## 6. Review, after every window

The reviewer works under `REVIEWER-INSTRUCTIONS.md` (the one home of how a review is done). As v1.4 §6, with these changes:

- **Step 2 adds the qualifier step (Part B)** [P1] *(K12)*: for every claim in scope whose header carries a restrictive qualifier (only, in form, in direction, in part, conditionally, on condition, for X), the reviewer quotes every body sentence that states an agreement, an existence, a decision or a scope, and marks it inside or outside; outside is a finding. The reviewer also checks every index row and theory-map line of the section by hand, and disposes of each Part A flag (confirmed or false alarm).
- **Step 2 adds the checklist** of recurring defects: an existing settled home missed or its qualification dropped; lineage stated beyond its evidence.
- **Effort by risk** unchanged: an editorial change gets the mechanical checks; a change of substance the window review; a foundational change two reviewers on different models.
- **Context disclosure** *(K10)*: every review report opens with its starting context (instruction files, repository state, commit subjects, other prompts) and whether any was used.
- **The settlement**, as v1.4 §6.4, plus **the settlement-edit check** [P1, P4] *(evidence: four defects introduced by settlement edits in §8.155, found at S0571–S0596)*:
  1. **read before citing:** for every settlement item that adds or re-homes a citation, record the home's or source's line as read (one quoted phrase is enough); an item without a recorded read is not accepted;
  2. **carry the home's qualification** (Int, Hyp, "in part", "on condition", "not verified"), or say why it does not apply;
  3. **outbound R3:** one line per new outbound citation: "home says X; the new text says Y; consistent / not";
  4. **a reviewer's proposed wording is a proposal, not a quotation**: it is checked against the home like draft text.
- **Verdict statuses** *(W11)*: INVALID means a demonstrated defect, and refuted readings stay INVALID; a concept whose only fault is missing support is PROVISIONAL; "unverifiable" counts as missing support only where the row's basis shows no support was found; each regrade carries a note.
- **Minor access deviations** *(A6)*: disclosed, touching only lane book files or allowed corpus already read, not relied on, checks rerun or not needed: recorded, no stop.

## 7. Limits and access

As v1.4 §7, with the access rules folded in [P3]:

- Only files on the corpus allowed list are read; its full path is named in every commission *(A4)*. Sealed, hold-out and quarantine material never; no corpus or book text to any outside service.
- **No git history** *(A1)*: no `git log`, diff, show, blame, historical versions or commit listings, for the Professor and every reviewer; repository output naming files outside the permitted list is not used to inspect, search or infer them.
- **A file a reviewer may not open, it may not search** *(A2)*; no globs, no recursive search, no directory listing over corpus or book folders; files copied to scratch only from the commission's copy list *(A3)*.
- `02-FILES.jsonl` is not opened by reviewers; tools may read it *(A5)*.
- `00-access/` is closed to the Professor and every reviewer, except the files the Principal or the Governance Engineer names.
- The Principal decides the rules and every normative question. A rule that obstructs a necessary theoretical investigation is recorded in the settlement and brought to the Principal, never bypassed.

## 10. Each turn ends with

As v1.4 §10, with this change *(L-5 resolved)*:

- **Measures** are reported per window and per consolidation, **per 1,000 lines**, not per source (sources differ too much in length): harness time, sources and lines, depth, findings by severity. **Near-duplicate measurement** *(K9)* per source, as input to §2 step 3a. **Token measurement** *(K11)* by the Governance Engineer at each consolidation, from usage fields only. A **per-window report** of findings and misses *(K2)*. Stage timing *(K5)* is retired (its ten-window study is done).
- **Records:** normally two commits per window (the draft with its draft event before step 1; the settlement) *(K8)*; one session-log line per review; `CONTEXT.md` only when the state changes.

## 12. The mixed method

- **Chronological reading for coverage** (§3) and **theory turns** for questions (§12b).
- **A consolidation every 25 sources read in index order**, enforced by `close_source.py` *(v1.4's clause "until the tool carries the check" deleted: the tool carries it, L-7)*. Each consolidation:
  - verdicts on the concepts without an independent consolidation verdict, and the SEQ order of the chapters touched;
  - one or two older chapters in full, in the rotation of `BOOK-OUTLINE.md`;
  - coverage against the saved window inventories: each item COVERED, MISSING, DISTORTED or JUSTIFIABLY EXCLUDED;
  - **review design** [P3] *(in place of v1.4's "two reviewers on different models", which practice never followed, L-3; decided (b) 2026-11-30 and supported at S0528–S0570 and S0571–S0596)*: **every part of the scope has one full reader; the sections written in the span are read by two reviewers on different models, blind to each other**; then a cross-chapter integration review that verifies every report, records the pairs' overlap, and dispositions every R3 line;
  - a **term concordance** *(K6)* of 10–20 high-risk terms, every line judged;
  - the qualifier check (Part A over the scope; Part B by every reviewer), with the flags' dispositions tallied;
  - the briefs pass the Governance Engineer's checklist (`CONSOLIDATION-BRIEF-TEMPLATE.md`, G1–G8) before the Principal authorises the start;
  - records its harness time, its settlement time and the defects found in the rotated chapters.
- **A fresh Professor session for each reading span** [P5] *(P-3; evidence: tokens −27% per 1,000 lines, residual defects about level, at S0571–S0596)*: at each consolidation's settlement the Professor writes a handover (position; working form; tools; the span's lessons; open items and forks; access rules) and stops; the next span starts in a new session, **from the repository root**, which reads the handover, this rulebook and the reviewer instructions, and loads only the book files a window needs. A session is not restarted more often until evidence shows it helps.
- **A planted-gap test at every second consolidation** [P3] *(roles as practised, L-4)*: small (3–4 plants), aimed first at the classes missed so far. The **Governance Engineer** makes the plants in a **frozen copy of the whole book**, seals the key and the copy's file list outside the repository (sha256 in the access record), and the Principal keeps a custody copy; the preparation's commit subjects are neutral; before reviewers start, the Governance Engineer verifies and records that nothing visible to them names `00-access/` or signals the test; the reviewers run the checks on the copy and list every file they open; the Governance Engineer scores after all reports are saved and releases the key; the Professor settles in **two stages**: stage 1 on the copy, choosing each remedy from the copy and the sources only; stage 2 on the working book, where the plant sites are no change. Results as counts, not rates.
- **At a consolidation without a test**, the Governance Engineer builds the frozen copy equal to the working book.

### 12b. Theory turns

As v1.4 §12b, with the reviewers stated *(A8)*: **three reviewers**, two lane reviewers on different models and one theory reviewer, blind-first.

### 12c. Whole-book review

*(Unchanged from v1.4 §12c.)*

### 12d. Dependency graph

*(Unchanged from v1.4 §12d.)*

## 13. Amendments since v1.5

*(Empty at approval. Each later decision of the Principal that changes a rule is added here with its date and decision-record entry, until the next revision folds it in. This replaces the separate index, L-1.)*

---

# Part 2: what changes, and why (for the decision; not part of the rulebook)

## A. Where each working instruction goes

| Index row | In v1.5 | Note |
|---|---|---|
| W1, W10 | §3 continuous reading, stop conditions | merged |
| W2, W3 | §3 the window | one rule (L-6) |
| W4 | §4 | |
| W5 | §3 | |
| W6 | — | retired: time categories replaced by §10's measures per 1,000 lines |
| W7 | §4 | |
| W8 | §4 roles | |
| W9 | §3 | |
| W11 | §6 verdict statuses | |
| W12 | §2 step 3a | **adopted** (was decided in principle, option (b)) |
| A1–A5, A7 | §7, §4 | |
| A6 | §6 | |
| A8 | §12b | |
| K1, D-T2 | §12 planted-gap test | roles as practised (L-4) |
| K2, K9, K11 | §10 | |
| K3, K4 | §4 | |
| K5 | — | retired (study done) |
| K6 | §12 | |
| K7 | §2 step 8 | |
| K8 | §3 order of work; §10 records | sharpened |
| K10 | §6 | |
| K12 | §2 step 8 (Part A, aid); §6 and §12 (Part B, safeguard) | Part A demoted to an aid on the evidence |
| X1 | §1 and [P5] | the standing conditions become principle 5 |
| E-P (E-2, S-1, A-1, S-2) | §2 step 1a, §4, §2 | **adopted** (were provisional) |
| D-30 | §1 | |
| O-2 | — | history (rejected) |
| T1–T3 | — | history (Ch. 10 and turn schedule; the decision record keeps them) |

## B. New or changed rules, with their evidence

| Change | Evidence | Reversible? |
|---|---|---|
| Principles [P1]–[P5] first | RULE-ANALYSIS §4 | yes |
| One rulebook; index retired; §13 for amendments | L-1 | yes |
| Review design: one reader per part, pairs on new sections | L-3; two consolidations: the second reviewer found real defects in every section, with little overlap | yes |
| Fresh session per span | P-3: tokens −27%, time −8% per 1,000 lines; residual defects 5.5 against 5.0 per 1,000 lines (about level) | yes |
| Pilot practices E-2, S-1, A-1, S-2 adopted | pilot C152–C156: no observed deterioration; sections −45% shorter | yes |
| Repeated material (W12) | qualifier losses in repeated material; one-voice counting | yes |
| Qualifier: Part B mandatory, Part A an aid | 14 dropped qualifiers found by hand; tool 93% false alarms, recall ~15–20% | yes |
| Existing-home search by role; checklist | 16 missed homes at S0571–S0596 | yes |
| Settlement-edit check | 4 defects from settlement edits in §8.155 (C161: 4 of 16 citation edits) | yes |
| Order of work (draft committed before step 1) | K8 broken in all five windows C157–C161 | — (clarification) |
| Measures per 1,000 lines | L-5; per-source rates misled (pilot −42% per source, −12% per line) | yes |
| Planted-gap roles as practised | L-4 | — (description) |
| Dead clause removed | L-7 | — |

## C. Not changed (on purpose)

- The core loop's falsification step, labels, generalisation rule, forks, theory turns, whole-book review, dependency graph.
- The planted-gap cadence and the two-stage settlement.
- `REVIEWER-INSTRUCTIONS.md` stays a separate document; once v1.5 is approved, its consequential edits (Part B, the checklist, the pairs, the disclosure) are made and listed in the decision record.

## D. Open, for later evidence

- Whether the qualifier tool can be made useful (the Professor's proposal at S0571–S0596 §5); the first planted test of the qualifier class with Part B is the next test consolidation.
- Whether the settlement-edit check works: the count of settlement-introduced defects at the next consolidation, against C161's 4 of 16.
- Review designations in index rows and status lines (house style; decided at S0571–S0596 to wait for this revision): **proposed here:** they follow §4 (administration in the review folder); existing rows change at their chapter's rotation, not in a sweep.
- Role criteria for [Ded] results about D or a source's table (C-14).

## E. Decision

- **(a)** Approve v1.5 as drafted, in force from the first window after approval; the Governance Engineer retires the index into history and records the decision; the Professor makes the consequential edits to `REVIEWER-INSTRUCTIONS.md` and the brief templates, checked by the Governance Engineer.
- **(b)** Approve with changes (named).
- **(c)** Not now; v1.4 and the index stay.

**Recommendation: (a).** Every change is either already decided, already practised, or backed by two consolidations of evidence; each is reversible at the next consolidation.
