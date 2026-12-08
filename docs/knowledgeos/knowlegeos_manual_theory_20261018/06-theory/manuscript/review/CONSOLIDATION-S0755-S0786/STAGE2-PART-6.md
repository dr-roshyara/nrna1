# Consolidation S0755–S0786: stage 2, Part 6

*2026-12-08. The Professor, session nrna1-0d, under Rulebook v1.7 §6.5 as amended for this consolidation (the Principal, 13:36:40Z, record `4f1b82dca`: P1–P3). The edits are made on the working book, never on the frozen copy `BOOK-UNDER-REVIEW/`.*

*This file is written in two stages: first, before any edit, as **Part 6's commission** (§0–§5), sent to the Governance Engineer with the before-copies; then, as the edits are made, as **its change record** (§6 onward).*

**Authority:**
- *The Principal's decision 2026-12-08T14:13:24Z (record `0ae733f07`): "Part 6, K-C", the A1 sites found by Part 5's search (`STAGE2-PART-5.md` §6.5, `cb8a42f5b`).*
- *The GE's instruction: before-copies; the site list with its search; for each site the reading chosen (recognized, as-form or de jure) and the reason. No edit before the GE's go; the GE checks the list first.*

## 0. Scope

All items are **K-C** (P1): each line states A1 without its reading, so it reads as a stronger claim than A1 as the book now holds it (Ch. 1 §1.6, as corrected in Part 1, A-03; the readings named at §9.12 L59; the Principal's DB-1, 2026-10-20: "A norm (a stipulated definition of recognized standing), with named readings; the empirical claim kept apart as a hypothesis"). Ch. 1 is outside Part 6 (its A1 lines were Part 1's).

## 1. The search

Run on `cb8a42f5b`, in Python over `06-theory` (`.md` and `.tsv`), skipping `review/` folders, `BOOK-UNDER-REVIEW/`, change logs and Ch. 1, for the patterns (case ignored): "only an act confers standing", "standing changes only", "standing comes only", "standing enters only", "valid iff", "only acts change standing", "only acts by authorized humans change standing", "nothing but an act confers". Hits on lines Part 5's §1.1 edited, and hits whose 150-character window names "recognized", "as-form", "as-fact" or "de jure", were left out. The result is the 50 sites of Part 5 §6.5; they are the 50 rows below. **§9.12 L59** is a false hit (the definition of A1-as-fact itself; its window did not reach "recognized"): a non-edit.

## 2. How the reading is chosen

- **recognized** (A1-recognized): the default. The line applies the book's rule to a source's proposal or to a system: what the book holds is that only a recorded act effects a *recognized* standing change, and the kernel's CE evaluates A1-recognized from the record (§9.12 L59, DB-1). This is the reading Part 1 gave §1.6 L35, L46 and Part 5 gave the R3 copies (P5-02–P5-22).
- **as-form** (A1-as-form): the line states a property of D's record ("for D", "in D"): every standing change in the record is labelled by a recorded act.
- **de jure** (A1-de-jure): the line treats A1 as a norm, one that can be violated or set against another norm.
- **A-07's wording**: the line quotes §1.2's replaced "valid iff".
- **non-edit**: a statement within D that Part 1 already judged not a restatement of A1 (STAGE2-PART-1 L220), or a false hit.

## 3. Sites, the reading chosen and the reason

| # | Section | Line | Now | Intended | Reading | Reason |
|---|---|---|---|---|---|---|
| P6-01 | §5.05 | L44 | under A1, standing comes only from an act. If whether an act occurred depends on reading its text, the reading that creates no standing is the one that cannot violate A1. | under A1-de-jure, standing ought to come only from an act. If whether an act occurred depends on reading its text, the reading that creates no standing is the one that cannot violate A1-de-jure. | de jure | the line speaks of violating A1, which a norm admits and a stipulated definition does not |
| P6-02 | §5.07 | L55 | A1 says only an act confers standing; it requires no reason. | A1-de-jure says only an act ought to confer standing; it requires no reason. | de jure | the line compares A1 with another norm about practice ("its source states it as a norm") |
| P6-03 | index | L120 | only acts change standing (C2) | — (non-edit) | non-edit | a statement within D, where acts are the kernel's recorded acts (§9.13.2); Part 1 judged it not a restatement of A1 (STAGE2-PART-1 L220) |
| P6-04 | §8.04 | L43 | under A1 (Ch. 1), only an act confers standing. | under A1-recognized (Ch. 1), only an act confers recognized standing. | recognized | the book's rule applied to a source's question ("is X architecture?") |
| P6-05 | §8.105 | L43 | in D only acts change standing. | — (non-edit) | non-edit | as index L120: within D; Part 1's judgement (STAGE2-PART-1 L220) |
| P6-06 | §8.106 | L20 | standing changes only at recorded acts; | recognized standing changes only at recorded acts (A1-recognized); | recognized | the book's position set against the source's questions |
| P6-07 | §8.106 | L96 | *disagree for D on change*: standing changes only at recorded acts. | *disagree for D on change*: in D every standing change is labelled by a recorded act (A1-as-form). | as-form | a statement about D's record ("for D"), the property A1-as-form names |
| P6-08 | §8.116 | L48 | In D, standing comes only from an authorized recorded act (Q1; §1.2), | In D, recognized standing comes only from an authorized recorded act (Q1; §1.2; A1-recognized), | recognized | the divergence on what confers acceptance is about recognized standing; CE evaluates A1-recognized from the record (§9.12 L59, DB-1) |
| P6-09 | §8.117 | L42 | standing enters only from human acts. | recognized standing enters only from human acts (A1-recognized). | recognized | paraphrases §1.14 L362, which now reads "recognized standing enters only at the top" |
| P6-10 | §8.117 | L79 | standing comes only from a recorded act. | recognized standing comes only from a recorded act (A1-recognized). | recognized | agreement with a source on AI output; the book's rule |
| P6-11 | §8.119 | L54 | Standing comes only from a recorded act (Q1; §1.2). | Recognized standing comes only from a recorded act (Q1; §1.2; A1-recognized). | recognized | the book's rule against a source's discovery |
| P6-12 | §8.119 | L55 | In the book, standing comes only from an authorised act (A1); | In the book, recognized standing comes only from an authorised act (A1-recognized); | recognized | divergence on who accepts |
| P6-13 | §8.120 | L54 | In the book, standing comes only from an authorised act (A1; Q1; §1.6); | In the book, recognized standing comes only from an authorised act (A1-recognized; Q1; §1.6); | recognized | divergence on pipelines that reach knowledge without an act |
| P6-14 | §8.121 | L65 | In the book, standing comes only from an authorised act (A1; Q1; §1.6); | In the book, recognized standing comes only from an authorised act (A1-recognized; Q1; §1.6); | recognized | as §8.120 L54 |
| P6-15 | §8.121 | L72 | standing comes only from an authorised act (Q1). | recognized standing comes only from an authorised act (Q1; A1-recognized). | recognized | as §8.120 C1 |
| P6-16 | §8.122 | L71 | standing comes only from acts (Q1). | recognized standing comes only from acts (Q1; A1-recognized). | recognized | the agent's ownership against the book's rule |
| P6-17 | §8.123 | L39 | In the book, standing comes only from an authorised, recorded act, | In the book, recognized standing comes only from an authorised, recorded act (A1-recognized), | recognized | standing derived from assessments against the book's rule |
| P6-18 | §8.123 | L73 | In the book, standing comes only from a recorded, authorised act (Q1; A1; | In the book, recognized standing comes only from a recorded, authorised act (Q1; A1-recognized; | recognized | as L39 |
| P6-19 | §8.124 | L53 | In the book, standing comes only from an authorised act (Q1), | In the book, recognized standing comes only from an authorised act (Q1; A1-recognized), | recognized | the two-answer split; standing beside g1's class |
| P6-20 | §8.125 | L60 | In the book, standing comes only from an authorised act (A1; Q1). | In the book, recognized standing comes only from an authorised act (A1-recognized; Q1). | recognized | divergence, pipelines without an act |
| P6-21 | §8.126 | L61 | in the book, standing comes only from an authorised act (A1; Q1). | in the book, recognized standing comes only from an authorised act (A1-recognized; Q1). | recognized | as §8.125 C1 |
| P6-22 | §8.127 | L54 | In the book, standing comes only from an authorised act (Q1; A1); | In the book, recognized standing comes only from an authorised act (Q1; A1-recognized); | recognized | inference against authority |
| P6-23 | §8.127 | L73 | it diverges: standing comes only from an authorised act (A1; Q1), | it diverges: recognized standing comes only from an authorised act (A1-recognized; Q1), | recognized | a conditional divergence on "accept" |
| P6-24 | §8.128 | L100 | standing comes only from a recorded act, and a verdict | recognized standing comes only from a recorded act (A1-recognized), and a verdict | recognized | assessment apart from decision |
| P6-25 | §8.128 | L81 | standing comes only from a recorded, authorised act (A1). | recognized standing comes only from a recorded, authorised act (A1-recognized). | recognized | the grant as authority |
| P6-26 | §8.129 | L115 | it diverges: standing comes only from an authorised act (A1; Q1), | it diverges: recognized standing comes only from an authorised act (A1-recognized; Q1), | recognized | as §8.127 L73 |
| P6-27 | §8.129 | L73 | In sense (b), standing comes only from an authorised act (A1); | In sense (b), recognized standing comes only from an authorised act (A1-recognized); | recognized | admission to standing |
| P6-28 | §8.130 | L28 | in the book, standing comes only from recorded acts (A1), | in the book, recognized standing comes only from recorded acts (A1-recognized), | recognized | "authoritative" against the book's rule |
| P6-29 | §8.130 | L94 | in sense (b) standing comes only from an act (A1) | in sense (b) recognized standing comes only from an act (A1-recognized) | recognized | as §8.129 L73 |
| P6-30 | §8.141 | L120 | Standing comes only from a recorded act under a grant (A1; §9.10 Q1): | Recognized standing comes only from a recorded act under a grant (A1-recognized; §9.10 Q1): | recognized | institutional facts: standing as a stipulated, recognized status |
| P6-31 | §8.142 | L83 | and standing comes only from recorded acts (A1). | and recognized standing comes only from recorded acts (A1-recognized). | recognized | as §8.142 L98, corrected in Part 5 (P5-12) |
| P6-32 | §8.143 | L75 | and standing comes only from recorded acts (A1); | and recognized standing comes only from recorded acts (A1-recognized); | recognized | as §8.142 C1 |
| P6-33 | §8.143 | L86 | Standing comes only from recorded acts of grant holders (A1); | Recognized standing comes only from recorded acts of grant holders (A1-recognized); | recognized | as §8.142 L98 (P5-12) |
| P6-34 | §8.146 | L44 | and standing comes only from a recorded act (§8.120 C1); | and recognized standing comes only from a recorded act (§8.120 C1; A1-recognized); | recognized | as §8.146 C1, corrected in Part 5 (P5-22) |
| P6-35 | §8.159 | L29 | standing comes only from an act (A1, §1.6). | recognized standing comes only from an act (A1-recognized, §1.6). | recognized | an adviser's "settled" against the book's rule |
| P6-36 | §8.161 | L50 | standing comes only from an act (A1, §1.6). | recognized standing comes only from an act (A1-recognized, §1.6). | recognized | as §8.159 L29 |
| P6-37 | §8.161 | L55 | standing comes only from an act (A1, §1.6). | recognized standing comes only from an act (A1-recognized, §1.6). | recognized | as §8.159 L29 |
| P6-38 | §8.162 | L38 | and standing comes only from an act (A1, §1.6). | and recognized standing comes only from an act (A1-recognized, §1.6). | recognized | as §8.159 L29 |
| P6-39 | §8.162 | L44 | standing comes only from an act (A1, §1.6). | recognized standing comes only from an act (A1-recognized, §1.6). | recognized | as §8.159 L29 |
| P6-40 | §8.24 | L45 | That breaks the rule that standing comes only from recorded acts (ARCH-INV-1). | That breaks the rule that recognized standing comes only from recorded acts (A1-recognized; ARCH-INV-1). | recognized | a session's self-assigned role against the book's rule |
| P6-41 | §8.36 | L29 | In the book, standing comes only from a recorded act by an authorised actor. | In the book, recognized standing comes only from a recorded act by an authorised actor (A1-recognized). | recognized | as §8.36 L44 (P5-04) |
| P6-42 | §8.40 | L63 | Only an act confers standing (A1). | Only an act confers recognized standing (A1-recognized). | recognized | as §8.36 L44 (P5-04) |
| P6-43 | §8.43 | L62 | it breaks A1 (only an act confers standing) | it breaks A1-recognized (only an act confers recognized standing) | recognized | reading (i) of §8.42 C2, corrected in Part 5 (P5-07) |
| P6-44 | §8.48 | L79 | standing comes only from recorded acts of people holding grants (Int, from A1). | recognized standing comes only from recorded acts of people holding grants (Int, from A1-recognized). | recognized | "system becomes final knower" against the book's rule |
| P6-45 | §8.56 | L27 | (which breaks the rule that only an act confers standing) | (which breaks the rule that only an act confers recognized standing, A1-recognized) | recognized | as §8.37 L42 (P5-05) |
| P6-46 | §8.56 | L62 | breaks A1, only an act confers standing; | breaks A1-recognized, only an act confers recognized standing; | recognized | as §8.37 L42 (P5-05) |
| P6-47 | §9.07 | L104 | \| A1 (only an act confers standing) \| yes \| | \| A1-recognized (only an act confers recognized standing) \| yes \| | recognized | CE evaluates A1-recognized from the record (§9.12 L59, DB-1) |
| P6-48 | §9.08 | L75 | ("a claim's history is valid iff it starts in a non-authoritative state and every change is labelled by a recorded act", §1.2) | ("has checkable form only if it starts in a non-authoritative state and every change is labelled by a recorded act", §1.2 L53, necessary, not sufficient) | A-07 | quotes §1.2's replaced wording; §1.2 L53 now reads "has checkable form only if …" (Part 1, A-07), as §9.08 L18 (P5-10) |
| P6-49 | §9.09 | L57 | *Ded (from A1):* only an act confers standing (§1.6), and an assessment is not an act. | *Ded (from A1-recognized):* only an act confers recognized standing (§1.6), and an assessment is not an act. | recognized | as §8.06 L82 (P5-03) |
| P6-50 | §9.12 | L59 | (standing changes only by acts that occurred) | — (non-edit) | non-edit | the definition of A1-as-fact itself; a false hit of the search |

**Counts:** recognized 43; de jure 2 (P6-01, P6-02); as-form 1 (P6-07); A-07 1 (P6-48); non-edit 3 (P6-03, P6-05, P6-50). Edits: 47 sites in 34 files.

**Two choices for the GE's check:**
1. **P6-01, P6-02 (de jure).** The verb changes with the reading ("ought to come", "ought to confer"), following §9.12 L59's statement of the de jure reading ("standing *ought* to change only by recorded acts"). If the GE prefers the noun alone ("A1-de-jure"), the verbs stay.
2. **P6-03, P6-05 (non-edit).** Part 1 judged "in D only acts change standing" a statement within D, not A1 (STAGE2-PART-1 L220). P6-07 (§8.106 L96, "for D") is of the same kind but names as-form, since it is set against a source's view of change. If the GE wants the three treated alike, P6-03 and P6-05 can take as-form too.

## 4. Files Part 6 may edit, and their before-copies

The 34 files of the edited rows; `chapter_05/05.99-change-log.md`, `chapter_08/08.99-change-log.md`, `chapter_09/09.99-change-log.md` (rows appended only). Every edit replaces text within one line, with an in-place "was" annotation after the intended string; line counts are kept, except the appended change-log rows. Before-copies with sha256 are taken in the scratchpad before the go.

## 5. After the edits

1. Change record §6: the rows applied, deviations, the five tools, the copies-check flags on changed lines.
2. `SETTLEMENT-DIFF-PART-6.txt` = `git diff` of the §4 files against this commission's commit.
3. Commit after the GE's gate passes; the GE confirms against HEAD; the verifier on the K-C rows (P3).

## 6. Change record

*Written as the edits were made, after the GE's go (nrna1-ba, 2026-12-08: the site list rerun on `cb8a42f5b` and matched; the 37 before-copies equal HEAD; the gate `00-access/consolidations/S0755-S0786/check_part6_gate.py`, committed RED at `5e2c2709a`). Lines 1–96 above are the commission as committed at `006a98284`, unchanged.*

### 6.1 Items applied (K-C)

- **recognized (43):** P6-04, P6-06, P6-08, P6-09, P6-10, P6-11, P6-12, P6-13, P6-14, P6-15, P6-16, P6-17, P6-18, P6-19, P6-20, P6-21, P6-22, P6-23, P6-24, P6-25, P6-26, P6-27, P6-28, P6-29, P6-30, P6-31, P6-32, P6-33, P6-34, P6-35, P6-36, P6-37, P6-38, P6-39, P6-40, P6-41, P6-42, P6-43, P6-44, P6-45, P6-46, P6-47, P6-49. Each line's "Now" string replaced by its "Intended" string as §3 gives it, the old wording kept in place after it, annotated *(consolidation S0755–S0786, P6-nn: was "…")*.
- **de jure (2):** P6-01, P6-02, with the verbs "ought to come" and "ought to confer", as §3 gives them.
- **as-form (1):** P6-07.
- **A-07's wording (1):** P6-48.
- **non-edits (3):** P6-03, P6-05, P6-50: the lines are unchanged.
- 47 edits in 34 files; line counts of every file kept. Rows appended to `05.99-change-log.md` (L42: P6-01, P6-02), `08.99-change-log.md` (L519: P6-04, P6-06–P6-46) and `09.99-change-log.md` (L231: P6-47–P6-49), each naming "S0755–S0786". Applied with a script that asserts each old string occurs once on its line and that line counts are kept.
- Every row, by ID: P6-01, P6-02, P6-03, P6-04, P6-05, P6-06, P6-07, P6-08, P6-09, P6-10, P6-11, P6-12, P6-13, P6-14, P6-15, P6-16, P6-17, P6-18, P6-19, P6-20, P6-21, P6-22, P6-23, P6-24, P6-25, P6-26, P6-27, P6-28, P6-29, P6-30, P6-31, P6-32, P6-33, P6-34, P6-35, P6-36, P6-37, P6-38, P6-39, P6-40, P6-41, P6-42, P6-43, P6-44, P6-45, P6-46, P6-47, P6-48, P6-49, P6-50.

### 6.2 Not applied here

- None of Part 5's edited lines (its verifier is running); the Part 5 fix round and its Q2 add-on are not touched.
- K-P and K-F items stay for the batch pass (P1).

### 6.3 Deviations of my own

1. **P6-47, §9.07 L104 (a table row):** the annotation sits in the row's last cell ("CE reads acts; it performs none *(…)*"), not directly after the Intended string, since the Intended string ends with the "yes" cell and text after the row's closing bar would break the table. The Intended string stands whole on the line. Recorded in `09.99-change-log.md` L231.
2. **The before-copies** (reported with the commission): my first copy loop missed the list's last file, which had no trailing newline; caught by count and copied before any checksum was computed.
3. **Inbound citations:** I ran the tool but did not read each citing line. No edit changes a claim header, a verdict word or a label, so no citing line can come to disagree with its claim through Part 6.

### 6.4 Checks (the five tools, `python3 -I`, from the lane root)

| Tool | Result |
|---|---|
| `mechanical_checks.py --root . --files` (the 34 files and the three change logs) | refs: 37 files; resolved 7527; unresolved 0; section numbers shared by files 0; subsection numbers occurring twice 0 |
| `corpus_quote_check.py` (the 34 files) | 134 found, 0 not found |
| `register_home_check.py --root .` | rows with a section home 254; flags 0 (H1 0, H2 0, H3 0, H4 0); untagged homes (information) 5 |
| `claim_copies_check.py --root .` (the 34 sections, §5.5–§9.9 as §4 lists them) | 1006 flags in all, candidates not findings; 14 on lines Part 6 changed, disposed in §6.5 |
| `inbound_citations.py --root .` (the 35 claims whose bodies hold an edited line, §5.5 C3 to §8.56 C4) | claim-citing lines 913, concept-citing 0, section-only 1893; not read line by line (§6.3 item 3) |

### 6.5 Copies-check flags on changed lines

| Claim | Site | File | Lacks | Disposition |
|---|---|---|---|---|
| C2 | .1 L42 | 08.117-retrieval-as-access-not-authority-human-authority-as-a-content-of-grants-and-one-utterance-recorded-as-two-acts.md | in part | carried: the flagged qualifiers were already absent from this line at `006a98284`; Part 6 changed only its A1 words (P6-09); for the batch pass (K-P) |
| C1 | .1 L39 | 08.123-a-small-constitutional-boundary-agreed-standing-derived-from-determinations-and-admission-as-authority-diverge-and-relational-identity-prescribed.md | in form; in direction | carried: the flagged qualifiers were already absent from this line at `006a98284`; Part 6 changed only its A1 words (P6-17); for the batch pass (K-P) |
| C2 | change-log L519 | 08.99-change-log.md | in form; in direction | false alarm: a change-log row records the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C2 | change-log L519 | 08.99-change-log.md | in direction; in part | false alarm: a change-log row records the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C3 | change-log L519 | 08.99-change-log.md | in part | false alarm: a change-log row records the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C2 | change-log L519 | 08.99-change-log.md | in direction; in part; for standing; for the class | false alarm: a change-log row records the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C1 | change-log L519 | 08.99-change-log.md | in form; in direction; in part; for content | false alarm: a change-log row records the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C2 | change-log L519 | 08.99-change-log.md | in direction; for evidence entries; for items | false alarm: a change-log row records the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C1 | change-log L519 | 08.99-change-log.md | in form; in direction; conditionally; for identity and | false alarm: a change-log row records the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C3 | change-log L519 | 08.99-change-log.md | in direction; in part | false alarm: a change-log row records the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C1 | change-log L519 | 08.99-change-log.md | in form; in direction; in part; conditionally; for the class | false alarm: a change-log row records the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C1 | change-log L519 | 08.99-change-log.md | in part | false alarm: a change-log row records the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C2 | change-log L519 | 08.99-change-log.md | in direction | false alarm: a change-log row records the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C1 | change-log L519 | 08.99-change-log.md | in direction; in part; not shown; for agreement in | false alarm: a change-log row records the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |

### 6.6 State

- The gate `check_part6_gate.py` (`5e2c2709a`) passed G0–G7 on the working tree before the commit. This record is committed in the same commit as the edits; the commit id and the gate's output at HEAD are in my report to the GE, since a file cannot name the commit that contains it.
- `SETTLEMENT-DIFF-PART-6.txt` = `git diff 006a98284` of the §4 files.
- Next: the GE confirms against HEAD; the verifier on the K-C rows (P3), among them the two choices §3 names (the de jure verbs; P6-03 and P6-05 as non-edits).

## 7. Fix round (after the verifier)

*Written after the GE's go (nrna1-ba, 2026-12-08; gate `00-access/consolidations/S0755-S0786/check_part6_fix_gate.py`, committed RED at `4422f6561`, base `7ae51926d`). Lines 1–156 above are the record as committed at `e6c9253f1`, unchanged.*

**Sources:**
- `VERIFIER-REPORT-PART-6.md` (`2a6f0288e`, sha256 d56373d8) and `VERIFIER-SUPPLEMENT-PART-6.md` (`2e3567efe`, sha256 050f1df8): after the supplement, 47 edits faithful, 0 in part, 0 not faithful; the 3 non-edits supported.
- `STAGE2-PART-6-RERUN-LIST.md` (`7ae51926d`, sha256 660485a4): the rerun search and rows P6-51 to P6-146, checked by the GE.
- The Principal's decisions 2026-12-08T14:46:21Z ("Correct the cite"), 2026-12-08T15:04:53Z (Part 5 accepted with limits), 2026-12-08T15:09:06Z (Part 6: "breaks A1" keeps A1-recognized; P6-03 and P6-05 as-form; the rerun), 2026-12-08T17:48:30Z (Part 6's report and supplement accepted) and 2026-12-08T17:49:32Z ("List only; rest carried": the 96 rows only; a bare "A1" used as a citation stays; the verdict-shaped remainder carried to the batch pass; P6-143 to P6-146 included; §1.13 L48 carried).

### 7.1 Items applied

- **The list, A1-recognized (90 rows):** P6-51, P6-52, P6-53, P6-54, P6-55, P6-56, P6-57, P6-58, P6-59, P6-60, P6-62, P6-63, P6-64, P6-65, P6-66, P6-67, P6-68, P6-69, P6-70, P6-71, P6-72, P6-73, P6-74, P6-75, P6-76, P6-77, P6-78, P6-79, P6-80, P6-81, P6-83, P6-84, P6-85, P6-86, P6-87, P6-88, P6-89, P6-92, P6-93, P6-94, P6-95, P6-96, P6-97, P6-98, P6-99, P6-100, P6-101, P6-102, P6-103, P6-104, P6-105, P6-106, P6-107, P6-108, P6-109, P6-111, P6-112, P6-113, P6-114, P6-115, P6-116, P6-117, P6-118, P6-120, P6-121, P6-122, P6-123, P6-124, P6-125, P6-126, P6-127, P6-128, P6-129, P6-130, P6-131, P6-132, P6-133, P6-134, P6-135, P6-136, P6-137, P6-138, P6-139, P6-140, P6-141, P6-142, P6-143, P6-144, P6-145, P6-146.
- **The list, A1-as-form (1 row):** P6-61 (§8.106 L93).
- **The list, non-edits (5 rows), unchanged:** P6-82, P6-90, P6-91, P6-110, P6-119.
- Each row's "Now" string replaced by its "Intended" string as the list's §3 gives it, the old wording kept in place after it, annotated *(consolidation S0755–S0786, P6-nn: was "…")*. 91 replacements on 82 lines.
- **The verifier's fixes:** F5 applied (P6-05, §8.105 L43, A1-as-form); F6 applied (P6-03, index L120, A1-as-form); F7 applied at both sites (the inner asterisks removed from the "was" words of P6-07, §8.106 L96, and of P6-49, §9.09 L57). F1, F2, F3 and F4 not applied (decision 15:09:06Z): the "breaks A1" lines keep A1-recognized.
- **The narrower de jure ground.** The commission's §2 is read, from this round on, as the decision of 15:09:06Z states it: A1-de-jure is the reading only for lines that weigh A1 as a norm against another norm, or that say what ought to be. A line that says a proposal "breaks" or "violates" A1 keeps A1-recognized. P6-01 and P6-02 meet the narrower ground and stand.
- 95 replacements in 41 files in all; line counts kept. Rows appended to `08.99-change-log.md` (L521), `03.99-change-log.md` (L9, P6-143) and `09.99-change-log.md` (L232, F7 at §9.09), each naming "S0755–S0786".

### 7.2 Correction of a cite (the Principal, 2026-12-08T14:46:21Z, "Correct the cite")

§6.5 disposes of the 12 change-log flags with "(Rulebook §4, entry 52a)". That cite is wrong: entry 52a is the METHOD-VERSIONS entry on the two-step rewrite (the verifier's F8 found it not in Rulebook v1.7). The ground is **Rulebook §4 L159**, "a change log's "before" text is not a copy", for each row's "before" text, together with a hand check of its "after" cells. §6.5's lines stay as written; this correction governs them. No rule text changes.

**Hand check of the "after" cells** (the Professor, not verified):
- 05.99 L42, 08.99 L519, 09.99 L231 (Part 6): each names the reading applied (A1-de-jure; A1-recognized, A1-as-form at §8.106 L96; A1-recognized, "has checkable form only if …") and the non-edits. None restates a flagged claim's verdict; the verifier reached the same result by hand for 08.99 L519.
- 08.99 L521, 03.99 L9, 09.99 L232 (this round): each names the readings applied, or the layout fix F7. None restates a claim's verdict.

### 7.3 Deviations

1. **Shared files with Part 5.** Part 6 (`e6c9253f1`) edited 12 files that Part 5 had also changed, while Part 5's verifier was reading the working tree. My commission excluded Part 5's edited lines but did not check for shared files. Reported to the GE; Part 5's verifier states that no judgement of its rests on a Part 6 line.
2. **The rerun list's first search** used an annotation pattern that missed annotations containing asterisks (51 hits); corrected before the list was written (49 hits). Stated in my message with the list.
3. **Rows P6-143 to P6-146** came from a pattern I added ("breaks A1" / "contradicts A1"); included by the decision of 17:49:32Z.
4. **Two tool findings not on changed lines, carried:** `corpus_quote_check.py` reports one quote not found at §3.9 **L118** ("knows what repositories actually exist." [S1052 L836]); `mechanical_checks.py` reports one unresolved reference, "§4.4" at §8.42 **L38**. Both lines are unchanged in this round and read the same at `7ae51926d`; neither is Part 6's.

### 7.4 Checks (the five tools, `python3 -I`, from the lane root)

| Tool | Result |
|---|---|
| `mechanical_checks.py --root . --files` (the 41 files and the three change logs) | refs: 44 files; resolved 10073; unresolved 1 (§8.42 L38 "§4.4", carried, §7.3 item 4); section numbers shared 0; subsection numbers occurring twice 0 |
| `corpus_quote_check.py` (the 41 files) | 89 found, 1 not found (§3.9 L118, carried, §7.3 item 4) |
| `register_home_check.py --root .` | rows with a section home 254; flags 0 |
| `claim_copies_check.py --root .` (the 38 sections of the touched files) | 1055 flags, candidates; 21 on changed lines, disposed in §7.5. On a scratch copy with the before-copies: 1041 |
| `inbound_citations.py --root .` (the 21 claims whose header changed: §8.134 C2, §8.141 C3, §8.145 C1, §8.145 C3, §8.146 C1, §8.146 C2, §8.36 C1, §8.37 C1, §8.38 C1, §8.38 C8, §8.40 C3, §8.42 C2, §8.43 C3, §8.44 C3, §8.45 C3, §8.49 C1, §8.50 C1, §8.6 C6, §8.63 C4, §8.64 C4, §8.65 C3) | claim-citing lines 328, concept-citing 0, section-only 1302; not read line by line. Each header gains only the reading's label; a citing line that names A1 without a reading falls under the decision of 17:49:32Z (a citation stays; a verdict shape is carried) |

### 7.5 Copies-check flags on changed lines

| Claim | Site | File | Lacks | Disposition |
|---|---|---|---|---|
| C1 | .1 L41 | 08.117-retrieval-as-access-not-authority-human-authority-as-a-content-of-grants-and-one-utterance-recorded-as-two-acts.md | in part | carried: flagged already before this round (the same lacks, or more); this round changed only the reading's label on the line; for the batch pass, where P1's promotion test applies |
| C1 | change-log L521 | 08.99-change-log.md | in part; for decisions | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |
| C1 | change-log L521 | 08.99-change-log.md | only | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |
| C2 | change-log L521 | 08.99-change-log.md | in direction; in part; only | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |
| C2 | change-log L521 | 08.99-change-log.md | in form; in part; only; for content; for content | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |
| C3 | status L48 | 08.134-knowledge-as-a-time-indexed-state-agreed-in-form-content-kept-from-authority-agreed-and-a-system-that-represents-its-own-boundary-agreed-in-direction-with-u.md | in direction | carried: flagged already before this round (the same lacks, or more); this round changed only the reading's label on the line; for the batch pass, where P1's promotion test applies |
| C1 | change-log L521 | 08.99-change-log.md | in form; in direction; in part; only; for content | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |
| C2 | change-log L521 | 08.99-change-log.md | in direction; for evidence entries; for items | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |
| C3 | change-log L521 | 08.99-change-log.md | in direction | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |
| C1 | change-log L521 | 08.99-change-log.md | in form; in direction; conditionally; for identity and | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |
| C3 | change-log L521 | 08.99-change-log.md | in direction; in part | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |
| C1 | change-log L521 | 08.99-change-log.md | in form; in direction; in part; conditionally; for the class | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |
| C2 | change-log L521 | 08.99-change-log.md | in form; in direction; for standing | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |
| C1 | status L58 | 08.145-status-functions-against-acts-under-grants-constitutive-speech-agreed-with-c1-constitute-knowledge-as-capacity-with-no-counterpart-and-a-corpus-that-records-no-links.md | only | carried: flagged already before this round (the same lacks, or more); this round changed only the reading's label on the line; for the batch pass, where P1's promotion test applies |
| C1 | change-log L521 | 08.99-change-log.md | in form; in part; only | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |
| C3 | change-log L521 | 08.99-change-log.md | in form; in direction; in part | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |
| C1 | change-log L521 | 08.99-change-log.md | in part; only | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |
| C2 | change-log L521 | 08.99-change-log.md | in direction | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |
| C1 | change-log L521 | 08.99-change-log.md | in direction; in part | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |
| C2 | change-log L521 | 08.99-change-log.md | in direction; only; conditionally; for the class | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |
| C2 | change-log L521 | 08.99-change-log.md | in form; in direction; in part; conditionally; not shown; for the class; for the class; for Req's core; for storage | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell checked by hand (§7.2) |

### 7.6 State

- The gate `check_part6_fix_gate.py` (`4422f6561`) passed G0–G8 on the working tree before the commit. This record is committed with the edits; the commit id and the gate's output at HEAD are in my report to the GE.
- `SETTLEMENT-DIFF-PART-6-FIXES.txt` = `git diff 7ae51926d` of the touched book files and change logs.
- Carried (decision 17:49:32Z): the verdict-shaped remainder of bare "A1" ("with A1", "under A1" and the like) to the batch pass; §1.13 L48; §8.37 L99 with P6-90.

## 8. The fix round's verifier fixes

*Written after the GE's go (nrna1-ba, 2026-12-08; check `00-access/consolidations/S0755-S0786/check_part6_fixround_verifier_fixes.py`, committed RED at `441ea4811`, base `4034ed62c`). Lines 1–232 above are the record as committed at `4034ed62c`, unchanged.*

**Sources:**
- `VERIFIER-REPORT-PART-6-FIXES.md` (`7e563cfbf`, sha256 f2e59ccd): 96 rows judged; 90 edits faithful, 1 in part (P6-61), 0 not faithful; 5 non-edits supported; all dispositions supported; fixes F1 (optional, P6-61) and F2–F11 (optional, layout).
- `VERIFIER-SUPPLEMENT-PART-6-FIXES.md` (`920a7853d`, sha256 17c50cc2): no judgement, disposition or fix changed; new bare-"A1" candidates (a) 1–11.
- The Principal's decisions 2026-12-08T18:23:12Z (the report sent back once; P6-61 takes the verifier's F1) and 2026-12-08T18:26:35Z (the report and its supplement accepted with limits).

### 8.1 The gate correction (stated here, since §7 was silent on it)

§7's header and §7.6 name the gate `check_part6_fix_gate.py` as committed RED at `4422f6561`. Before my fix-round commit `4034ed62c`, the GE corrected it at **`dbf11c926`**: G6 had failed on a quotation not found at §3.9 L118, which predates this round (since `8f0422ffa`) and lies on an unchanged line; the corrected G6 fails only on a quotation not found on a changed line. The correction is documented in the gate's docstring. The corrected gate passed G0–G8 on the working tree before the commit and at HEAD after it.

### 8.2 Fixes

| Fix | Site | Status |
|---|---|---|
| F1 | §8.106 L93 | applied: P6-61 takes A1-recognized, §9.12 L59 ("within D standing reads only recorded acts"), by decision 18:23:12Z; a second in-place note records the as-form wording it replaces |
| F2 | §8.120 L56 | applied: the "was" words shortened to the replaced words, with no asterisks (layout) |
| F3 | §8.127 L74 | applied: the "was" words shortened to the replaced words, with no asterisks (layout) |
| F4 | §8.128 L83 | applied: the "was" words shortened to the replaced words, with no asterisks (layout) |
| F5 | §8.128 L102 | applied: the "was" words shortened to the replaced words, with no asterisks (layout) |
| F6 | §8.134 L99 | applied: the "was" words shortened to the replaced words, with no asterisks (layout) |
| F7 | §8.141 L113 | applied: the "was" words shortened to the replaced words, with no asterisks (layout) |
| F8 | §8.145 L112 | applied: the "was" words shortened to the replaced words, with no asterisks (layout) |
| F9 | §8.42 L51 | applied: the "was" words shortened to the replaced words, with no asterisks (layout) |
| F10 | §8.52 L58 | applied: the "was" words shortened to the replaced words, with no asterisks (layout) |
| F11 | §8.84 L21 | applied: the "was" words shortened to the replaced words, with no asterisks (layout) |

The 14 other "was" annotations that carry only inner "*" pairs (the report's layout list less F2–F11) are not edited here; they join the carry list (§8.4). One row appended to `08.99-change-log.md` (L522), naming "S0755–S0786". Line counts kept.

### 8.3 Checks (the five tools, `python3 -I`, from the lane root)

| Tool | Result |
|---|---|
| `mechanical_checks.py --root . --files` (the 10 files and 08.99) | refs: 11 files; resolved 4828; unresolved 1, §8.42 L38 "§4.4", carried (§7.3 item 4); section numbers shared 0; subsection numbers occurring twice 0 |
| `corpus_quote_check.py` (the 10 files) | 0 found, 0 not found (no quotation of the checked form in these files) |
| `register_home_check.py --root .` | rows with a section home 254; flags 0 |
| `claim_copies_check.py --root .` (§8.106, §8.120, §8.127, §8.128, §8.134, §8.141, §8.145, §8.42, §8.52, §8.84) | 478 flags, candidates (462 on the before-copies); 6 on changed lines, all on 08.99 L522, disposed in §8.5 |
| `inbound_citations.py --root .` (§8.141 C3, whose header line carries F7's annotation) | claim-citing lines 5, concept-citing 0, section-only 36; the header's text is unchanged, only its annotation |

### 8.4 Added to the carry list (decision 2026-12-08T17:49:32Z: the verdict-shaped remainder goes to the batch pass)

**From the report, "Promotion candidates":** §8.145 L4 ("agreed in direction with A1", restating §8.141 C3); §8.146 L57 ("consistent with A1"); §8.146 L38 ("A1 needs a recorded act") and L44 ("agrees with A1:"); §8.37 L43 ("so A1 holds"); §8.49, the bullet after L36 ("then the text agrees with A1"); §8.43, C5 line ("*Agreement* with A1, §1.13 and decision C1"); §8.63 L118 ("Under A1 its standing needs an act"); §8.66 L55 ("which comes from a recorded act (A1)"); §8.134 L183 ("it is §8.40 C3 and A1", a citation, not a verdict).

**From the supplement, (a) items 1–11:**
1. §8.128 C2 header, L75: "agreed through Q1 and A1".
2. §8.128 L67: "agrees with A1 where the ARB's adoption is a recorded act".
3. §8.134 C1, L75 ("confers nothing (A1), a divergence") and L79 ("(A1; §8.120 C1)").
4. §8.142 C2 header, L87: "agreed in direction with A1 for standing".
5. §8.141 L120: "(agreement in direction with A1)" at the bullet head.
6. §8.37 C1, L43: "so A1 holds".
7. §8.44 C3, L62: "(A1; decision C1)".
8. §8.45 C3, L56 and L57: "(A1; g1)", "(A1; decision C1)".
9. §8.50 C1, L40: "reads, with A1,".
10. §8.63 C4, L116 and L118 ("(A1)", "Under A1 its standing needs an act") and L81.
11. §3.9 C5a, L129: "consistent with A1".

**Also carried:** the 14 "was" annotations with inner "*" pairs that F2–F11 did not reach (P6-55, P6-73, P6-79, P6-80, P6-81, P6-84, P6-85, P6-94, P6-100, P6-102, P6-103, P6-106, P6-107, P6-122), same cure as F2–F11.

### 8.5 Copies-check flags on changed lines

| Claim | Site | File | Lacks | Disposition |
|---|---|---|---|---|
| C2 | change-log L522 | 08.99-change-log.md | in form; in part; for content; for content | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell, checked by hand, names F1's reading and the layout fix, and restates no claim |
| C1 | change-log L522 | 08.99-change-log.md | in form; in direction; in part; for content | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell, checked by hand, names F1's reading and the layout fix, and restates no claim |
| C2 | change-log L522 | 08.99-change-log.md | in direction; for evidence entries; for items | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell, checked by hand, names F1's reading and the layout fix, and restates no claim |
| C3 | change-log L522 | 08.99-change-log.md | in form; in direction | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell, checked by hand, names F1's reading and the layout fix, and restates no claim |
| C1 | change-log L522 | 08.99-change-log.md | in form; in part | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell, checked by hand, names F1's reading and the layout fix, and restates no claim |
| C3 | change-log L522 | 08.99-change-log.md | in form; in direction; in part | false alarm: a change log's "before" text is not a copy (Rulebook §4 L159); its "after" cell, checked by hand, names F1's reading and the layout fix, and restates no claim |

### 8.6 Limits (the Principal, 2026-12-08T18:26:35Z: accepted with limits)

- The verifier did not read every row's claim whole. In the report, rows were judged on their diff hunks with three lines of context, the homes §1.6 and §9.12 L59, and a mechanical identity check; claim bodies were opened only at §8.37 L34–54 and L94–101, §8.42 L36–53, §8.130 L86–91, §8.145 L1–12, §8.138 L54–57 and the A1 lines of §8.146. `line_ref_check.py` was not run.
- The supplement read whole the claims listed in its (a), and states that it did not read everything listed. Rows not covered by a claim read whole: P6-51 to P6-55, P6-57, P6-59 to P6-61 (outside the decided P6-61), P6-76 to P6-91, P6-94 to P6-107, P6-114 to P6-117, P6-121, P6-122, P6-127, P6-129 to P6-131, P6-136, P6-142, and P6-144 for the index row part. Seen only as lines inside the diff: §8.130 C2 Int L80–95; §8.134 C2 and C3 L81–101; §8.40 C3 L59–66; §8.47 L55–62; §8.49 C1 and C2 L29–52; §8.84 item 3 L21; §8.6 C6 L80–88; §8.106 .3 L88–97; §8.143 C1 L58–75; §8.145 C1 and C3 L55–112; §8.146 C1 and C2 L33–45; §8.154 C1 L38–46; §8.178 C2 L30–39.
- For those rows, faithfulness rests on the diff and the sibling lines read, not on the claim read whole. The evidence is of that strength and no stronger.

### 8.7 State

- The check `check_part6_fixround_verifier_fixes.py` (`441ea4811`) passed on the working tree before the commit; the commit id is in my report to the GE.
- Next: the GE confirms against HEAD; Part 6 is then closed. The batch pass and settlement wait for the Principal's decisions.
