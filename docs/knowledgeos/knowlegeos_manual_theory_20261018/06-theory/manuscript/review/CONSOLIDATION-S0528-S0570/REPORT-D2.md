CONSOLIDATION S0528–S0570: REPORT D2

Reviewer D2, sections §8.148–§8.150 and their map, outline and summary lines. All paths are in the frozen copy unless stated. Short forms used below: "the copy" = `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0528-S0570/BOOK-UNDER-REVIEW/`. "ch8" = `<copy>06-theory/manuscript/chapter_08/`. "kernel dir" = `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/kernel/`.

## 0. Starting-context disclosure (D-T1)

| Item shown to me | Used? |
|---|---|
| User-private global CLAUDE.md (model IDs, SDK, caching) | Not used |
| Project CLAUDE.md (voting platform) and `.claude/CLAUDE.md` (engineering process, DDD rules, freeze notice, session and plan duties) | Not used for content. Their session-log, plan and commit duties were not followed because I am read-only. |
| git status snapshot (branch `election-flow-updated`, many modified and untracked files) | Not used |
| Recent commit subjects (`48493ac4c`, `8f5c5e334` PBDIGIT-433, `ca9b369ce` EKS-119, `413af4f29`, `b13c32c51`) | Seen, not used. No commit or file named in them was opened. |
| MCP server instructions (Claude Data, Docs, Meetings, easel); commit-attribution reminder; environment block | Not used (the environment block only for paths and scratch) |
| Dispatch message, `COMMISSION-D2.md`, `REVIEWER-NOTE.md`, `SCOPE.md`, `REVIEWER-INSTRUCTIONS.md`, `WORKING-INSTRUCTIONS-IN-FORCE.md` | Used as the binding frame |

**Access deviations (minor, in the sense of index A6). None touched a restricted file.**
- My first command ran an `ls` on a book folder; the folder name was wrong, so it returned nothing.
- A later `ls chapter_09 | head -0` also listed a directory, and its output was discarded.
- Three commands used wildcards on book files: a `for f in 08.148-kinds*` loop, an `ls …/09.13-*`, and a `sed 09.22-*`. Only book files in the copy were hit.
- I ran `undefined_terms.py --help` once without `--root` (a call on the working book, read-only help).
- Everything else ran with `--root <copy>` or on absolute paths in the copy.
- I opened nothing in `00-access/`, no sealed, hold-out or quarantine file, and no git history. `THEORY-MAP.md` L499 names a `00-access/` file; I did not open it (see D2-11).

## 1. Findings

Counts: 1 high, 13 normal, 0 critical. All in window C154–C156. Role-tag finding: D2-06 only.

| ID | Section | Finding | Sev | Evidence | Correction | R3 lines | Window · source | Settlement or draft · provisional form | Role, tag right? |
|---|---|---|---|---|---|---|---|---|---|
| D2-01 | §8.148 C3, bullet "Who may retract" (L52) | The body says "which act kinds a grant authorises **is decided** (grants carry no act kind; §9.18 L79, G4)". The source row says the opposite: §9.18 L79 reads "Which act kinds a grant authorises **stays open** (grants carry no act kind)". §8.137 L93 also says open. The C3 heading (L48) says "open for revocation in its act-kind part", and block 10 and index L163 follow the heading. The body contradicts its own heading and the settled home. | high | Read §9.18 L79 and L292, §8.137 L93, §8.148 L48 and L52 in the copy. | Change "is decided" to "stays open". The label "Decided in part" stays right. | `inbound_citations "§8.148 C3"`: claim-level only `08.150` L38 (the homonym, unaffected); section-only lines (index L163, change-log L238/L241/L244, §8.149 L3/L34–45, THEORY-MAP L322) already say "open" or do not touch the sentence. No inbound line needs changing. | C154 · none (settled book §9.18 L79; the source's own question is S0564 L657) | Settlement text (W-10), in the claims | C3 tags (reports record, mappings supporting/viewpoint): right |
| D2-02 | §8.148.2, "Across" bullet (L27) | "S0563 keeps the Knowledge Space fixed (L1647, L1673)" is not what those lines say. L1647 reads "without implying that there are different underlying realities". L1673 reads "the unbounded conceptual object". Neither says fixed. S0563 itself lets the possibility set Ω_t change (L271–289). The "tension" with S0564 L33 is an interpretation, and the Step-1 inventory also marks it as the reviewer's own [I]. It sits in the reconstruction as source fact. | normal | Read S0563 L271–289, L1640–1650, L1670–1676 and S0564 L33. | Reword as "does not say the space evolves", or mark it [I]. | `inbound_citations` on `§8.148.2`: no claim-level citation of this sentence. | C154 · S0563, S0564 | Settlement text (W-17) · in §8.148.2 | no tag |
| D2-03 | §8.148.2 L27; §8.149.2 L29 | The reconstruction subsections say "No book home is used in this subsection" (L16 in each). §8.148.2 L27 cites §8.142 C1, §8.134, §8.144 and §8.147. §8.149.2 L29 cites §8.147 C1. §8.150.2 is clean of `§` homes. Settlement markers "(W-nn)" also sit inside the subsections. | normal | Read all three subsections; `refs.py` (scratch) over the files. | Move the homes to the claims, or drop them. | §8.150 L50 cites "§8.148.2" itself (see D2-12); no other inbound citation. | C154, C155 · S0525, S0490/S0492/S0496, S0529, S0561 | Settlement text · reconstruction subsection | no tag |
| D2-04 | L3, L5 and L16 of each of the three sections; §8.150 C2 | Window administration beyond sources, date, claims and R3 notes: the review folder path, "Rulebook v1.4 §4; the efficiency pilot, S-1", "(pilot E-2)", "Drafted during C153's review (W9); citations corrected after settlement, before this window's brief" (§8.148 and §8.149), "the consolidation gate reaches 25 of 25" (§8.150), and the Status line with the SETTLEMENT.md path and "W-01–W-nn; n high". §8.150 C2 uses "Rulebook v1.4 §4" as a home for temptation T-7, and the references row lists it. A lane rule is not a theory home. | normal | Read L3, L5 and L16 of each section, §8.150 L51 and L82. | Keep the date and sources. Move the rest to the window notes. Replace the Rulebook "home" with the source line. | none (no claim cites these lines) | C154–C156 · none | Draft text, plus settlement marker · header, not the reconstruction | no tag |
| D2-05 | §8.149.2 S0567 bullet (L28); §8.149 C3 (L51) | S0567 gives two definitions. L59: "Knowledge is a capacity for epistemic discrimination … within a bounded projection", not factive. L120: "a factive epistemic capacity/state …". The reconstruction gives only L120. C3 cites "[S0567 L5, L120]" as the definition, but L5 states what knowledge enables, not a definition. C3 says it "combines S0561's factive state with S0535's capacity". S0567 names neither source (grep on S0567 found no S0561 or S0535). That is the book's derivation. The Step-1 inventory also flagged that "capacity/state" leaves the genus open and that a "factive capacity" needs a definition. | normal | Read S0567 L5, L57–59, L120, L124 and the C155 inventory item 5. | Add L59. Cite L59 and L120. Mark the "combining" reading [Int]/[I]. | `inbound_citations "§8.149 C3"`: claim-level §8.150 L42 (about the coverage gap, unaffected). | C155 · S0567 | Settlement text (W-05) · reconstruction subsection and claims | C3 "the definitions, supporting/viewpoint": right |
| D2-06 | §8.150 C1 role list | S0568's measure theory and S0569's revised framework are tagged supporting/viewpoint (retagged at review, W-09). §8.150.2 itself reports that S0570 L62 classes S0568 as an "architecture proposal" (S0570 L55: "highest leakage risk"). §8.149 C2 tags S0565's measurement schema and "store the substrate" rule as application (rule (A)). Criterion 2 of the role file covers a design candidate. A proposed model of what a projection is, by an adviser, is a design candidate, not "a reading of a source that produced no new result" (criterion 3, viewpoint). | normal | Role criteria (ROLE-CLASSIFICATION-PROPOSAL.md §2); §8.150 L37 and L30; S0570 L55 and L62. | Retag S0568 (not S0569's critique) as application under rule (A), or state why a measure-theoretic proposal is not a design candidate. | none (role marks are cited only by block 10) | C156 · S0568, S0569, S0570 | Settlement text (W-09) · claims | **Tag doubtful (probably wrong)** |
| D2-07 | §8.150.1 item 1; §8.150 C1 (b) | The [Int] "g1 is not a measure" is supported by "the class is an existential rule, so one live refutation changes it and more evidence is not summed". S0569's point (L93–127) is that numeric quantities such as confidence and relevance do not satisfy countable additivity. g1 is class-valued (a finite set of classes), not a numeric set function, so additivity does not apply to it. The "agreement in form" rests on a loose analogy. The conclusion stays true; the stated reason does not establish non-additivity. | normal | §8.150 L9 and L39; S0569 L93–127; S0568 L56–65. | State the reason as: g1 is not a set function. Keep "in form" only for "no summing". | `inbound_citations "§8.150 C1"` shows only section-only lines (index L165, change-log L242/L244, THEORY-MAP L324, BOOK-OUTLINE L217). Those state the conclusion only. | C156 · S0569 | Settlement text (W-04), [Int] · claims | C1 tag: right |
| D2-08 | References rows of §8.148 and §8.149 | §8.148 cites §8.145, §9.13, §9.15, §9.22 and §2.8 but does not list them. It lists §8.35 "(added at review)", which the body never cites (stale). §8.149 cites §8.136 (L48, L51) but does not list it. | normal | `refs.py` (scratch): §8.148: cited not listed [2.8, 8.145, 9.13, 9.15, 9.22], listed not cited [8.35]; §8.149: cited not listed [8.136]; §8.150 clean. | Fix the rows. | none | C154, C155 · none | Settlement text · reference row | no tag |
| D2-09 | §8.148–§8.150, omissions of theory (details in §2) | Omitted without a "no counterpart" line: S0563's causal hypothesis/rule/observation/intervention separation (L878–922); S0564's "forward-only lifecycle ≠ a lifecycle state model" and its state-explosion test of a lifecycle axis (L563–583, L797–823); S0566's explicitness principle and ExpansionRatio (L401–482); S0563 K-INV-14 and K-INV-15. | normal | Counts of search words in the three sections (scratch), and the inventories. | Add one line each ("no counterpart") or justify the exclusion. | n/a | C154, C155 · S0563, S0564, S0566 | n/a | n/a |
| D2-10 | `SUMMARIES/08.SUMMARY.md`, block 10 "Lineage" | "One adviser line runs through S0528–S0535 and S0561–S0569". S0531–S0533 are inside that span and are not on the allowed list (SCOPE §2.4). The line is asserted over unread sources. | normal | `CORPUS-ALLOWED.tsv` rows checked; SCOPE §2.4. | Reword as "S0528–S0530, S0534–S0535". | block 10 is cited by nothing (K3 metadata) | C150–C156 · S0531–S0533 | Draft text | n/a |
| D2-11 | `THEORY-MAP.md` L499 | The reading-position line restates window administration, not theory: "all five settled, the last at `aa31741ce`" and a pilot report path under `00-access/`. A reviewer may not open that file, so the line cannot be checked. | normal | Read L499. | Drop the commit id and the `00-access/` path from a book line; keep the position and the gate count. | THEORY-MAP L499 is cited by nothing else I could find. | C156 · none | Draft text | n/a |
| D2-12 | §8.150 C2, "three questions" bullet (L50) | Cites "§8.148.2" as a home for S0564 L198–212. §8.148.2 is a reconstruction subsection, which by its own rule holds no home and is not a claim. | normal | §8.150 L50. | Cite §8.148 C3 ("Absence from a projection") instead. | n/a | C156 · S0564 | Settlement text (W-02) · claims | C2 tag: right |
| D2-13 | Section headers and change-log L241/L243/L244 | Traceability of the W-numbers. §8.148 says W-01–W-20 but nothing in the text or change-log carries W-18 or W-19. §8.149 says W-01–W-19 but nothing carries W-17 to W-19. §8.150 states W-13 "in part (administration)", which is explicit. | normal | Searched the markers in the three sections and change-log L241–244. | State what W-18, W-19 (§8.148) and W-17–W-19 (§8.149) were, or reduce the counts. | n/a | C154, C155 · none | Settlement text | n/a |
| D2-14 | §8.148 C2, snapshot bullet (L42) | Cites S0563 L581 (K_t^A = Project(H_{≤t}, D, R, A)) without noting that S0563 uses K_t^A at L497 for the agent's epistemic state. The source itself breaks its own separation of "state" and "projection". The book maps the formula "in form" without recording this source defect. | normal | S0563 L497 and L581. | Add a note, or cite the projection symbol only. | n/a | C154 · S0563 | Settlement text (W-03) | C2 tag: right |

**What the evidence establishes.** Every `L` citation I opened is accurate (see the files below). The quotation check found all quotes (20 + 15 + 14, 0 not found). R1 and the references check (205 resolved, 0 unresolved) pass. These do not show that the claims are right; the findings above are the ones I found by reading. **Not proven:** the book's own unchecked reports of outside books (S0563/S0566 "the book's theses as reported") and §8.149's O(n²)/n+1 bounds. I only confirmed that §9.13 R1 states an "at most n + 1 applications" bound; I did not check the O(n²) bound.

**Verified, no finding.** The following checked out:
- §8.148 C1: the cautious-consequence statement and the "sound approximation" [Int] against §9.18 L70 and L201.
- The code's `K-ELEMENT` claim (§8.149 C2): S0565 L1466–1478 holds no σ, as stated.
- The count arithmetic in §8.150.2: 50+37+27+12+6+4+3+2 = 141, 6+4 = 10, 13+128 = 141.
- S0570 L58–65 and L74–89.
- The three-questions claim (S0570 L112–113; the matrix row L89).
- The homonym cite (§8.144 L46).
- F13a at THEORY-MAP L136 and CE*'s open placement at L141 (F22).
- My own boundary check on §8.149 L45: in either ASP convention (no answer set, or the all-literals set) L(p) is vacuously both 1 and 0, so the book's statement holds.

## 2. Coverage against the window inventories

Covered items are not listed individually. Where I say "covered" for a block, I compared the inventory items against the section text. Gaps and partials:

| Inventory item | Status | Loss of theory? |
|---|---|---|
| C154 S0563 item 3 (KEEP-OUT regimes list L1510–1535) | Partly: .2 quotes "not the reasoning engine"; .5 treats "regime machinery" | None (covered in substance by §8.148 C2 and §8.143 C1) |
| C154 S0563 item 6 (K-INV-14 probabilities regime-specific; K-INV-15 assumptions exposed) | Missing as individual mappings (K-INV-08–15 listed only) | Small: K-INV-15 has an obvious counterpart (assumptions K1–K7) left unstated |
| C154 S0563 item 14 (causal hypothesis/rule/observed transition/intervention, L878–922) | Missing | Small: "no counterpart" is the answer, unrecorded (D2-09) |
| C154 S0563 item 16 (projection as a region of model space, L1137–1169) | Missing | Small |
| C154 S0563 source defects ([I]: K_t^A homonym, "R", "Ω") | Missing (K_t^A only) | Small (D2-14) |
| C154 S0564 items 6, 8 (forward-only lifecycle ≠ lifecycle model; state-explosion test, L563–583, L797–823) | Missing | Material for the "lifecycle axis, no field" line; normal |
| C154 S0564 item 3 (finding / hypothesis / architecture, only the finding accepted) | Partly: "Premature architecture" quoted, the three-level method rule not | Small |
| C154 S0564 item 9 (retraction as a time/projection-dependent relation) | Partly: via "reliance" and "change carried by the cut" | None |
| C155 S0565 item 4 (set-form state cannot drop a retracted element, [I]) | Missing | Small |
| C155 S0565 item 9 (five-type unknownness L378–389) | Listed in .2, not mapped | Small, partly covered by §8.148 C1 |
| C155 S0565 item 15 ("do not assume embeddings measure distance") | Missing | Negligible |
| C155 S0565 item 12 (w_authority absent from the vectors, [I]) | Missing | Negligible |
| C155 S0566 item 8 (Explicitness Principle E ⊆ I, ExpansionRatio, DerivationDepth) | Partly (explicit vs implicit); ratio and depth missing | Small |
| C155 S0566 item 11 (boundary B = B_semantic ∩ B_context ∩ B_resource) | Missing (only "outside declared boundary") | Small |
| C155 S0566 items 12 and 17 (uncertainty/vagueness/probability, Zero Lens residue) | Missing | Negligible |
| C155 S0567 item 4 (the L57–59 definition, no "factive"), item 5 ("capacity/state" genus unresolved, [I]), item 8 ("reject") | Distorted/missing (D2-05) | Material for the rival-definition line; normal |
| C156 S0568 item 4 (semantics → measurable structure → measurement order, L879–916) | Partly (only L881's limit) | Small |
| C156 S0568 item 6 (invented example values, "not arbitrary scores anymore" overclaim) | Missing | Negligible |
| C156 S0569 items 6, 7 (renaming ∫k; hierarchy order measurable → metric → topological → geometric) | Item 6 missing. Item 7: §8.150.5 says the hierarchy "applies" without noting the order is odd (a metric induces a topology; inventory [I]) | Small |
| C156 S0569 item 11 (coverage-gap bound conditions 0 < λ(Q) < ∞, c_A ≤ 1) | Missing | Small |
| C156 S0569 item 13 (a) prose direction reversed, (c) heterogeneous tuple restriction undefined | Missing; (b), (d), (e) covered | Small |
| C156 S0569 items 14, 17 (ranking; "directly measurable" list inconsistent) | Missing | Negligible |
| C156 S0570 item 3 (weights column: adversarial critique "most Kernel-useful", architecture proposal "highest leakage risk (census T-7)") | Partly: counts given, those two weights not | Small (relevant to positive weighting) |
| C156 S0570 item 10 (internal inconsistency L100 vs L107, source defect), item 14 (undefined terms) | Missing | Negligible |

No omission defeats a settled claim. The material ones are the S0564 lifecycle logic and state-explosion test and the S0567 second definition.

## 3. R2 (undefined words), `undefined_terms.py --root <copy> --no-corpus --scope 08.148-08.150`

Tier A in scope: 0. Tier B: none listed. All in-scope rows are tier D, 44 words. Every one is judged below.

| Word(s) | Judgement |
|---|---|
| possibilitie, spread, unlimited, treating, sort, lets, choose, produced, replie, until, plain, keep, beyond, know, relevant, protect, select, evolve, confirmed, conceptual, cluster, numeric, restriction, refusing, finite, unbounded, discriminate | Ordinary English or a source's own word, glossed at first use (§8.149.1, §8.150.1). Not a defect. |
| polar | Used in the §8.149 title before the gloss. §8.149.1 item 2 ("yes-or-no assessment") and §9.18 L111 ("polarity") give it. Acceptable. |
| definability, expressiveness | Defined by use in §8.149 C1 [Int] ("restrictions limit what D expresses so that the authority regime is a well-defined total function"). Acceptable. |
| reconstructible, snapshot, rewriting | Glossed by the formula K_t^A = Project(…) and §8.148.1 item 3. Acceptable. |
| implicit | A source term (explicit/implicit belief), glossed in §8.149.1 item 1. Acceptable. |
| retraction, withdraw, blocked, preferred, measurable, coherence, schema | Source terms; distinguished in the book (retraction, withdrawal (ewdr), revocation, removal, tombstone). Acceptable. |
| adjudication | The estate's formal adjudication; used only in source reconstruction (§8.148.2). Acceptable, with a one-clause gloss recommended. |
| device | Defined by W8 and the role file. Acceptable. |
| agree | The book's mapping vocabulary ("agreed", "in form", "in direction"); defined per claim by its qualifier. Acceptable. |

## 4. Coverage of sections

| Item | Read in full? |
|---|---|
| `08.148`, `08.149`, `08.150` (full text) | Read in full |
| Index rows L163–165 | Read in full |
| Change-log rows L238–244 | Read in full (7 rows, including §8.147's settled row L239, which belongs to C/C2) |
| THEORY-MAP L322–324 and L499; BOOK-OUTLINE L217; SUMMARY L20 and block 10 | Read in full; block 10 every statement |
| Sources S0563–S0570 | Not read whole by me. I checked the cited line numbers, every quoted passage the quote tool found, and the passages for D2-01, D2-02, D2-05, D2-06 and the S0570 table. The rest I checked against the C154–C156 inventories, not by rereading the sources. |
| Earlier sources S0525, S0529, S0530, S0535, S0561, S0562 | Only S0530 (grep) and S0561 L189 |

## 5. Task 3, provisional form

- **Faithfulness.** §8.148.2–§8.150.2 are faithful to their sources except D2-02 (S0563 "fixed") and D2-05 (S0567's second definition).
- **No book home.** The statement "no book home" fails in two of the three (D2-03).
- **Administration.** All three sections hold more than the permitted administration (D2-04).
- **Loss from the form.** I found none; the reconstruction subsections kept the sources' own tensions (S0565's changing vector, S0566's overclaim).

## 6. Map, outline and summary lines

| Line | Verdict | Text |
|---|---|---|
| THEORY-MAP L322 (C154) | Restates §8.148; no added result | "…absence policy …resting on transcription completeness …; withdrawn without rewriting inputs …; change is carried by the cut." |
| THEORY-MAP L323 (C155) | Restates §8.149; no added result | "…D's restrictions read as expressiveness against definability …[Int]; …knowledge as discrimination capacity is another rival." |
| THEORY-MAP L324 (C156) | Restates §8.150; "the gate reaches 25 of 25" is administration | "…no single score agreed, …g1, which is not a measure [Int]; …namespace warning confirms the estate's C-15 …" |
| THEORY-MAP L499 | Reading position; carries a commit id and a `00-access/` path (D2-11) | "Last source read in order: S0570 …; the consolidation gate is 25 of 25 …; next after it: S0571." |
| BOOK-OUTLINE L217 | Restates scope; adds no result; key label follows the earlier pattern | "S0550 (held at S0570: …) | Ch. 10 …; with Ch. 8 §8.144–§8.150 …| in progress" |
| `08.SUMMARY.md` L20 | Restates; marks "unchecked until reviewed" | "10 | §8.144–§8.150 (windows C150–C156, S0528–S0570) | written below …" |
| `08.SUMMARY.md` block 10, intro and §8.144–§8.147 bullets | Not part of D2's sections. I checked the §8.144–§8.147 bullets only for consistency with the span; no check against their sections | — |
| Block 10, §8.148 bullets 1–3 | Restate the settled claims. Bullet 3 ("open for revocation's act-kind part") agrees with the heading and the source but not with body L52 (D2-01) | — |
| Block 10, §8.149 bullets 1–3 | Restate | — |
| Block 10, §8.150 bullets 1–2 | Restate | — |
| Block 10, "Lineage" | Over-reaches over S0531–S0533 (D2-10) | "one adviser line runs through S0528–S0535 …" |

## 7. SEQ order

- **§8.148–§8.150.** Each cites only earlier sections (§8.147, §8.145 in §8.148; §8.148, §8.145 in §8.149; §8.149, §8.148 in §8.150). No forward use.
- **§8.144–§8.150 as one span.** A search of the §8.144–§8.147 files (named via the index) found no citation of §8.148–§8.150. Order is sound.
- **One smell.** §8.150 L50 cites a reconstruction subsection (D2-12).

## Summary (≤15 lines)

1. §8.148–§8.150 are reliable within their scope: the `L` citations and quotations I opened are accurate, R1 and the references check pass, and the settled homes I opened (§9.13, §9.18, §9.20, §8.144 L46, THEORY-MAP L136/L141) say what is claimed.
2. One high finding: §8.148 C3 L52 says which act kinds a grant authorises "is decided". §9.18 L79, §8.137 L93, its own heading and block 10 all say it stays open (D2-01).
3. In the provisional form, the reconstruction subsections of §8.148 and §8.149 still contain book homes, and S0563's "fixed" Knowledge Space is read into lines that do not say it (D2-02, D2-03).
4. All three headers hold window administration beyond the permitted set, and §8.150 uses a lane rule as a theory home (D2-04).
5. S0567 is reconstructed from its second definition only; the "combining S0561 with S0535" derivation is the book's own (D2-05).
6. One role tag looks wrong (S0568's measure theory, D2-06). The g1 "not a measure" argument is loose (D2-07).
7. Coverage: no omission defeats a settled claim. The material gaps are S0564's lifecycle logic and state-explosion test, and S0567's L59 definition (§2).
8. The map, outline and summary lines add no result. THEORY-MAP L499 carries administration and a `00-access/` path, and block 10 over-reaches over unread S0531–S0533 (D2-10, D2-11).
9. R2: all 44 candidates judged acceptable; none needs a definition. R3: each proposed correction has its inbound lines dispositioned (D2-01 row and §1 table).
10. SEQ order of §8.148–§8.150 and of §8.144–§8.150 is sound.

**Process independence.** This is process independence, not personal independence. I did not see reviewer D's report or any other reviewer's, and I read the sections myself from the frozen copy.

## 8. Files opened and commands run (REVIEWER-NOTE item 8)

I did not reach any file in item 5 of the note, except as follows. I listed `chapter_08` (a failed `ls`) and `chapter_09` (`ls … | head -0`, output discarded). I read none of the working chapter files, the working map, `CONCEPT-REGISTER.tsv`, `BOOK-OUTLINE.md`, `SUMMARIES/` or `02-FILES.jsonl`. A large tool-output spill file in the harness's own tool-results folder was not read.

**Files opened.**
- `…/06-theory/manuscript/review/CONSOLIDATION-S0528-S0570/COMMISSION-D2.md`, `REVIEWER-NOTE.md` and `SCOPE.md`.
- `…/03-methodology/REVIEWER-INSTRUCTIONS.md` and `…/03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.
- `…/06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.
- Window inventories: `…/review/C154-S0563-S0564/STEP1-INVENTORY.md`, `…/review/C155-S0565-S0567/STEP1-INVENTORY.md` and `…/review/C156-S0568-S0570/STEP1-INVENTORY.md`.
- Copy files:
  - `<copy>06-theory/manuscript/chapter_08/08.148-kinds-of-unknown-…md`, `08.149-finite-record-…md` and `08.150-projection-as-measure-…md` (full names are in the index L163–165).
  - `<copy>…/chapter_08/08.00-index.md` and `08.99-change-log.md`.
  - `<copy>…/chapter_08/08.137-…md` (L93) and `08.144-…md` (L46, via the index row).
  - `<copy>…/chapter_09/09.13-the-evaluator.md` and `09.18-evidence-in-the-record.md` (cited lines).
  - `<copy>06-theory/THEORY-MAP.md`, `<copy>06-theory/manuscript/BOOK-OUTLINE.md` and `<copy>06-theory/manuscript/SUMMARIES/08.SUMMARY.md` (cited lines and block 10, L255–294).
- Allowed list: `…/corpus-access/CORPUS-ALLOWED.tsv` (grep for rows only).
- Corpus sources on the allowed list (kernel dir), by line: S0563, S0564, S0565, S0566, S0567, S0568, S0569, S0570 (`classification/cluster-map.md`), S0530 (grep), S0561 (L189).
- Scratch: `…/scratchpad/cons570-D2/` (`r2.txt`, `r1.txt`, `quote.txt`, `mech.txt`, `r3.txt`, `r3b.txt`, `refs.py`, `files.txt`).

**Commands and searches.**
- Tools run from the lane's `tmp/tools/`, with `--root <copy>` (except the quote check, which takes file paths, and the one `--help` noted in §0):
  - `register_home_check.py` (254 home rows, 0 flags).
  - `undefined_terms.py --no-corpus --scope 08.148-08.150`.
  - `corpus_quote_check.py` on the three section files (20/15/14 found, 0 not found).
  - `mechanical_checks.py --files <the three sections>` (205 resolved, 0 unresolved, 0 duplicates).
  - `inbound_citations.py` for "§8.148 C3", "§8.148 C2", "§8.149 C3", "§8.149 C2", "§8.150 C1", "§8.150 C2" and four phrase queries (0 hits for the phrase queries).
  - `book_search.py --root <copy>` for "act kind", "grants carry no act kind", "revocation.*act.kind", "homonym of the book's projection".
- `sed -n`, `grep` and `wc` on the files above, by explicit path or loop over the three section files. A small Python script over the three sections (references cited versus listed) and over the index-named §8.144–§8.147 files (forward references to §8.148–§8.150: none).
- `grep` on `CORPUS-ALLOWED.tsv` for S0525, S0528–S0536, S0552–S0570.
- Search-word counts in the three sections: "explosion", "forward-only", "causal", "intervention", "Pareto", "region of", "ExpansionRatio", "Explicitness", "vagueness", "Dempster", "reject", "K-INV-14", "K-INV-15", "Zero Lens", "topolog", "model counting", "boundary B", "B_semantic", "openness", "Wasserstein", "mass", "w_authority".
- No git command, no `diff` or `cmp`, nothing written to the repository, nothing sent to an outside service.
