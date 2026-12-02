CONSOLIDATION S0597–S0621: REPORT C2

Reviewer C2, commission COMMISSION-C2.md, frozen copy BOOK-UNDER-REVIEW. Scope: Ch. 8 §8.156–§8.159, index rows L171–174, change-log rows L260–263, TODO T8-06/T8-07, THEORY-MAP L330–333.

## 0. Starting-context disclosure (D-T1)
- **Global CLAUDE.md** (Anthropic SDK notes): given, not used.
- **Project CLAUDE.md** (voting platform) and **.claude/CLAUDE.md** (EP-01, EKS, DDD, session and plan rules): given, not used. I wrote no plan, session log or commit because I am read-only.
- **Reviewer system prompt**: used for the access limits, read-only status and report format.
- **MCP server instructions** (artifacts, docs, meetings, data): given, not used. Nothing was published.
- **git status snapshot**: it lists `.../00-access/consolidations/S0597-S0621/TIME-TABLE.tsv` and `tmp/corpus-reading/START-TIMES.tsv` among modified files. I opened neither and used none of it.
- **Recent commit subjects** (consolidation S0597–S0621 preparation and access-record entries): not used.
- **Attribution reminder**: not used.
- **Commission and dispatch message**: used. The scratch path is `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/71a8c7a9-1fb5-468e-a645-129958bf1c39/scratchpad/cons0597-c2`.

**Deviations from the no-listing and no-glob rules (disclosed, not hidden):**
1. My first Bash call ran `ls` on the copy root and `ls chapter_08 | grep` on a path that did not exist. The root listing showed only `06-theory` and `tmp`.
2. To find file names I used a few shell globs and `ls` on named section-number patterns inside the copy's chapter_08: `$C/08.153-*.md`, `08.154-*.md`, `08.150-*.md`, `08.151-*.md`, `08.91-*.md`, `08.112-*.md`. This output showed file names of sections outside my commission.
3. My read of `08.00-index.md` L165–178 (wider than L171–174) incidentally showed rows 8.160–8.162. I used only row 175's "settled" status, for finding C2-14.
4. The R3 tool printed lines from §8.160–§8.162 and the SUMMARIES. I judged none of them, except as noted in the flag table.
No file outside my list was opened, and nothing in `00-access/`.

## 1. Findings
All findings are in the frozen copy. Window and settlement status are given per finding. "Settlement text" means the text carries a "restated/added at review" or "W-nn" marker. Critical: 0. High: 2. Normal: 28.

| ID | Section | Finding | Sev. | Evidence | Correction | R3 lines | Window | Source | Settlement or draft | Recon. subsection or claims | Class | Role tag right? |
|---|---|---|---|---|---|---|---|---|---|---|---|---|
| C2-01 | §8.156 title, .1 item 3, C2 (L38, L39, L41), .6, index 171, THEORY-MAP L330, change-log L260 | "Deterministic assurance" (S0202 L624) is called "in its core" and "High in every column of its core table". L624 is a row of §27 "Evidence Matrix" (L611–628), a table of principles that also lists Knowledge Graphs, DDD and AI/RAG. The core is §25 "Smallest Trustworthy Core" (L510–589). Its candidates are Identity, Provenance, Temporal History, Authority Representation, Evidence Linking, Decision & Rationale, Lineage and "Integrity Constraints" (L581–589). "Deterministic assurance" is not a core candidate. The row's first column is "Validation literature", not a rating. The "assurance" sense also has an uncited estate home: the §8.22 heading on S0152, "integrating deterministic assurance". | high | S0202 L510–589 (core), L611–628 (matrix), L624 | Say "an evidence-matrix row (§27) with implication 'Integrity'; core candidate 8 is 'Integrity Constraints'". Drop "in its core" from the title, index and map. The independent support (S0202 L37 against L443–452) stands. | Bearing L624: 08.156 L1, L11, L38, L39, L41; index L171; change-log L260; THEORY-MAP L330. Citing C2 for other content (no edit needed): §8.157 L38 and L71, index 172, change-log 261/264, §8.160 (two lines). | C162 | S0202 | settlement text (W-03, added at review) | claims | home misapplied or source narrowed | n/a |
| C2-02 | §8.158 C1 (S0609 bullet L35), .4 L60, TODO T8-07 (L17), index 173, THEORY-MAP L332 | "History ≠ Provenance ≠ Audit Log" is ruled unhomed from S0609's truncated quotation ("different ow…", S0609 L53). The cell was not read whole (REVIEWER-NOTE item 11). S0361 L74 reads: "Domain history, provenance, audit log, event sourcing, version control—these are different concepts with different owners. The Kernel should preserve domain history and provenance. The rest are mechanisms." So S0361's body does not separate history from provenance as to kernel scope. It puts both with the kernel and treats the audit log, event sourcing and version control as mechanisms. T8-07's "three-way distinction … no section keeps the three apart" describes the heading, not the body. Partial homes are uncited: §8.112.3 L79 ("History beyond an audit trail", mapped to Q2), §1.16 L41 (audit trail reconstructable), and §8.28 C1 / §8.31 C5 (mechanism against domain meaning). | high | S0361 L70–74; S0609 L53 | Read S0361 whole at L70–74. Restate T8-07 and the §8.158 bullet on what S0361's body says. Name the partial homes. Decide "unhomed" afterwards. | T8-07 L17 (edit); §8.158 L35, L60 (edit); index 173 and THEORY-MAP L332 "unhomed (T8-07)" (edit); §8.160 C1 and §8.161 C2 lines citing T8-07 (check, not examined). | C164 | S0361 | settlement text (W1) | claims and TODO | missed home / source narrowed | n/a |
| C2-03 | §8.156.2 "Across the five" (L24) | "S0598 and S0601 agree that the A/B clash is not dissolved by scope or altitude." S0598 holds the opposite on classification: the clash weakens from TRUE CONTRADICTION to a tension (L44). S0598 says nothing on altitude, and S0601 cites it. S0598 L38–40 only argues that the modal reading needs no inference, unlike S1-F004's declined scope reconciliation. | normal | S0598 L38–48; S0601 L25 | "S0601 finds no relief from altitude and leaves S0598's modal objection standing (L25); S0598 weakens the classification (L44)." | §8.156 L24 only (no inbound citations found) | C162 | S0598, S0601 | draft text | reconstruction | other (attribution in the reconstruction) | n/a |
| C2-04 | §8.156 C2 "Mood" [Ded]; header, index 171, THEORY-MAP L330, §8.157 L38 and L71 | "A and B are not contradictory" is tagged [Ded]. It needs two premises. (i) A is a proposal and not an assertion of a property. S0602 L260 classes A as "DEFINITION — a Phase 1 Kernel definition", and S0597 L21 calls it "a project definition". (ii) The kernel lies outside B's population. S0602 L278–279 quotes S0187 that the kernel "should probably grow out of the existing EKS governance/evidence mechanisms", so it is not plainly outside "knowledge systems". §8.156.6 limits only the general rule about moods. | normal | S0602 L260, L278–279; S0597 L21 | Tag the two premises [Int], or state them, and keep [Ded] for "given those premises". | index 171; THEORY-MAP L330; §8.157 L38, L71; §8.160 (two lines citing §8.156 C2, not examined). | C162 | S0598, S0602 | settlement text | claims | other (derivation, hidden premise) | n/a |
| C2-05 | §8.156 C1 "Framing inheritance" | "A recorded shared factor refutes independence" is stated without a sense. §8.06.2 keeps four senses apart. Only sense (iii), factor-independence, is refuted. The bridge from a shared factor to evidential dependence or blind-set overlap is a hypothesis (§8.06.2; T8-02). S0599's independence is "different observer, method, date or data". | normal | §8.06 L26–27 | Add "(factor-independence, §8.06.2 (iii))". | §8.156 L31 and header; index 171; THEORY-MAP L330 (the "[Int]" is already there). | C162 | S0599 | settlement text (W-02 reversal) | claims | dropped qualifier | n/a |
| C2-06 | §8.156 C1 | Missed home §8.31 C4: "Independence asserted for one pair and denied for another, neither examined; agreement within one programme is one voice"; "independence of support needs a stated difference in lineage" (L85–93). This is S0599's remedy (a stated basis) and Extension 1 (the test applied where descent is declared and omitted where it is plausible). The section cites §8.06, §8.155 C2 and §8.31 L14 only. | normal | §8.31 L85–93; S0599 L39, L55–65 | Cite §8.31 C4 in C1 for the remedy and for the explicit/plausible asymmetry. | none needed beyond the claim itself | C162 | S0599 | draft text | claims | missed home | n/a |
| C2-07 | §8.156 C2 L39, .5/References, THEORY-MAP L330 | The anchor "S0202 L501–505" for the quotation "No universal winner exists." is wrong. The row "Consistency … Deterministic … Probabilistic" is L501, "Assessment" is L504, and the sentence is L506. | normal | S0202 L497–508 | Anchor L501–506. | §8.156 L39, References; THEORY-MAP L330; change-log L260 (L501–505). | C162 | S0202 | settlement text (W-03) | claims | other (anchor) | n/a |
| C2-08 | §8.157.1 item 2; THEORY-MAP L331 ("Session 2 reads it") | The map says Session 2 reads the ledger. The body says the arrivals were "as the second session later objected". S0599 L45 states that KCON-013/017/018 were not read (outside its read scope). Session 2's objection is to S1-F002's table (S0599 L19–21), not to the ledger's counts (KCON-012's four, KCON-020's "3rd arrival", KCON-001's five). | normal | S0599 L19–21, L45; S0602 L314, L395, L406 | Map: "Session 2 does not read it (S0599 L45)". Body: say that the second session's objection concerns S1-F002's table. | THEORY-MAP L331; §8.157 L10. | C163 | S0599, S0602 | draft text | reconstruction and map | overstated lineage / attribution | n/a |
| C2-09 | §8.157 C1 "The documents" bullet (L32) and .1 item 1 | Part B outside. The header says "as far as its documents are identified". The body states unqualified "The ledger adds no evidence about the domain". DOC-13 and DOC-14 are not on the allowed list and "not used". DOC-3, 4, 7, 9, 18 and 19 are "not mapped". The ledger's claims on those documents (S0602 L172–178 for DOC-13/14) are a source the book cannot check. | normal | S0602 L170–178 | "adds no new line of evidence, for the documents the book identified". | index 172 and THEORY-MAP L331 carry the qualifier ("as far as…" / "sources the book read"). | C163 | S0602 | settlement text (W-11, W-15) | claims | dropped qualifier | n/a |
| C2-10 | §8.157 C1 "Two senses of UNKNOWN" | "The claim sense has no counterpart in D" is stated flat. §8.91 C6 holds U ≠ F, "U never shown as not attested", "no claim" outside both scopes (Q1/Q2) against a claim without standing (current authority F, entries from Q2). That is a partial home for v1.1's unknown ≠ absent ≠ false. REVIEWER-NOTE item 11 names §8.31 C2 with §8.91 C6. The section cites §8.31 C2 only. | normal | §8.91 L86–95; S0602 L335–337 | Cite §8.91 C6 and state the partial counterpart. | index 172; THEORY-MAP L331. | C163 | S0602 | settlement text (W-03) | claims | missed home | n/a |
| C2-11 | §8.157.6 L69 | Part B outside. The header and body say a "medium" timestamp confidence corroborates "no particular inversion" (consistent with inversions in general). .6 says it does not hold "that a medium confidence corroborates the chronology inversions". The qualifier is dropped and the scope widened. The tool did not flag this. | normal | S0602 L48–50 | "corroborates any particular inversion". | none | C163 | S0602 | settlement text | claims | dropped qualifier | n/a |
| C2-12 | §8.157 C1 closing verdict (L38), .6 L71, index row 172 | "C-K3 not a contradiction" drops "logical" and [Ded]. The settled form (§8.156.6) is "not a logical contradiction". The Part A tool flagged L71 as a citation to check, and I confirm the drop. | normal | §8.156 L64, L68; S0602 L376–388 | "not a logical contradiction [Ded], given the premises of C2-04". | index 172 (edit); §8.157 L38, L71 (edit). | C163 | S0602 | settlement text (W-14) | claims | dropped qualifier | n/a |
| C2-13 | Index row 171 | The row says "a foregrounding brief refuting independence and an empty record not establishing it [Int]". The header says "would refute", and the brief was not read ("the third arrival's commission not read"). The row reads as if the brief did refute. THEORY-MAP L330 keeps "would". Part A missed this. | normal | §8.156 header, C1 | "a foregrounding brief would refute…; the brief not read". | index L171 only | C162 | S0599 | settlement text | index row | dropped qualifier | n/a |
| C2-14 | §8.158 L3, C3 L52, References row L100 | Stale text. "§8.160 is cited as a draft in review" and "to be reconciled at C166's settlement". §8.160 is settled (index row 175; change-log L264 says reconciled with §8.158 C3). | normal | index L175; change-log L264 | Update to "settled (C166); a refinement within one line (§8.160 C2)". | §8.158 L3, L52, L100 | C164 | none | settlement text (W9 pointer) | claims | other (stale) | n/a |
| C2-15 | §8.158.2 L17 and "Across the ten" L28 | The read scope of Session 2 is misstated. "Reads no corpus document (… S0604 L73 …)" is contradicted by the quoted S0604 L73: "plus verification of v1.1's invariant identifiers". "Session 2's four read only S1-F004 and S1-F005" is contradicted by S0606 L3 (cross-checked against S1-F003 and S1-F002) and S0604 L15, L73 (v1.1). | normal | S0604 L15, L73; S0606 L3 | Restate the read scopes per finding. | §8.158 L17, L28 only | C164 | S0604, S0606 | draft text | reconstruction | other (attribution) | n/a |
| C2-16 | §8.158 C2 "No measure" | "S0604's point is that no measure exists (L47)". S0604 says no quantity "was defined", and it states what a symmetric measure would need. "Defined" is not "exists". | normal | S0604 L47 | "no measure is defined". | §8.158 L42 only | C164 | S0604 | draft text | claims | home misapplied or source narrowed | n/a |
| C2-17 | §8.158 C2 "A measured absence"; header, index 173, THEORY-MAP L332 | "The derivable bound is that the gap is at most neutral … LR ≤ 1" restates its own antecedent: "If a gap is no more probable when X is needed, LR ≤ 1". Nothing is derived. S0607's "no better than" holds only given P(gap\|need) ≤ P(gap\|no need). The sign is open: if a needed X tends to be built, the gap is less probable under need, so LR < 1. "Neutrality an assumption" is stated, but "the bound" and "derivable" read as established. | normal | S0607 L22–24; §8.06 C4 | "S0607's 'neutral' is the assumption P(gap\|need) = P(gap\|no need); in the frame the sign is not fixed." | index 173; THEORY-MAP L332 ("the bound LR ≤ 1"). | C164 | S0607 | settlement text | claims | other (derivation) | n/a |
| C2-18 | §8.158 C2 "Persistence of a position" | "the book's record shows different advisers, linked through one principal's prompts, not one author [Int]". The book has two chat lines or conversations. "Adviser" is an unattributed role (THEORY-MAP L7), and sameness or difference of author is shown neither way. The settled form is "not shown independent; a presumption of shared lineage". "Different advisers" is a positive lineage claim beyond the evidence. | normal | THEORY-MAP L7; §8.32; §8.150–§8.153 | "one author not shown; difference not shown". | §8.158 L43 only | C164 | S0605 | draft text | claims | overstated lineage | n/a |
| C2-19 | §8.158 C1 S0608 bullet (L34) | The bullet carries S0608's step "relative to a knowledge base ⇒ no absolute epistemic weight" to layer B as "holds for layer B's quantity as well". Relative to a context C does not by itself remove weight inside a fixed, shared C. The step needs the premise that C varies between the parties concerned (inventory W2 item 13). The book treats this only as S0608's open question (L93–94). | normal | S0608 L44–50, L93–94 | Add the premise as [Int] and mark the consequence conditional on it. | index 173; THEORY-MAP L332 ("context-relativity holding for … layer B"). | C164 | S0608 | draft text | claims | other (derivation) | n/a |
| C2-20 | §8.158 C3 last bullet and C2 | "Two occurrences make it a property of the extraction method" (S0605 L39; S0607 L83) is "agreed in direction". It is an n = 2 generalisation, both occurrences from one Session-1 author line. The "second" is counted twice: S0605 counts S1-F005's class, S0607 counts S1-F005's "fourth arrival", the same artifact under two labels. The section does not assess the sample (REVIEWER-INSTRUCTIONS step 3). | normal | S0605 L39; S0607 L83 | Add that the generalisation rests on one artifact counted twice and is not shown. | none beyond the claim | C164 | S0605, S0607 | draft text | claims | other (sample size) | n/a |
| C2-21 | §8.158 C1 S0611 bullet and .5 | S0611's INCLUDES/EXCLUDES "projection excluded without argument" (L85–87) is not mapped. The book's own sense, a projection never a source and defined by regeneration (CON-0260; §8.17 as cited in the §8.31 home table), is an existing home. | normal | S0611 L76–87 | One line: the exclusion agrees in direction with CON-0260. | none | C164 | S0611 | draft text | claims | missed home | n/a |
| C2-22 | Status lines §8.156 L5, §8.157 L5, §8.158 L5, §8.159 L5; §8.156 L3; §8.158 L3 | Window administration beyond sources, date, claims and R3 notes: draft commit hashes, "committed before step 1", settlement file paths. §8.158 L5 also carries review history: "the draft's line numbers … were offset by whole files (a concatenated read); all are restated". | normal | the lines named | Move to the review folder or settlement; keep one pointer. | n/a | C162–C165 | none | settlement text | n/a | other | n/a |
| C2-23 | §8.159 C1 "Lineage" (L30) | "the same conversation holds S0585" is stated as a fact. §8.154 C2 says whether S0585 is that critique saved later "or a parallel one is not shown". The source files differ: S0585 is in `kernel/` and S0613 in `phase_measure_theory/`. THEORY-MAP L333 says "its relation to S0585's critique not shown". | normal | §8.154 L52; THEORY-MAP L333 | "a critique S0585, whose relation to this conversation is not shown (§8.154 C2)". | §8.159 L30 only | C165 | S0613 | settlement text (lineage) | claims | overstated lineage | n/a |
| C2-24 | §8.159.1 item 3 (L11) and C2 "Factivity" closing verdict (L35) | Part B outside. "[Ded] … where adopted" is dropped to "cannot be enforced by any operation of the book's model" and "Not enforceable in D". The header, index 174 and .6 keep "where adopted". | normal | §8.153 C1 | restore "where adopted [Ded]". | §8.159 L11, L35 | C165 | S0613 | settlement text | claims | dropped qualifier | n/a |
| C2-25 | §8.159 C1/C2 | S0613's "knowledge projection" precondition for measure theory (L23, L64–70, L167) is not mapped to the book's projection homonym (CON-0260; §8.150 C1; §8.151 C1). The nearest sense is S0581 L660: a regime "operates on a projection of the core's preserved relational state" (§8.153.2). The "can only be applied to" quantifier (L64) is not tested. | normal | S0613 L23, L64–70, L167; §8.153 L38 | Add one line mapping the sense and say that "only" is the source's. | none | C165 | S0613 | draft text | claims | missed home | n/a |
| C2-26 | §8.158 C1 S0603 bullet (L33) | "validated at the C39 review (§8.32 C5)". §8.159 L27 writes "not a register verdict" for the same home. §8.32 C5 is tagged "Ded against Ch. 9; Int", not a register verdict. The qualification is dropped in one of the two sections. | normal | §8.32 L91; §8.159 L27 | Add "not a register verdict". | §8.158 L33 | C164 | none | draft text | claims | dropped qualifier (home status) | n/a |
| C2-27 | §8.158.2 L28 last sentence | "neither states how many voices a file holds beyond S0609's two" uses the book's lineage unit ("voice", §8.06 C1 sense note) inside a reconstruction subsection that must use no book home. | normal | §8.06 L32 | Delete or move to .3. | §8.158 L28 | C164 | none | draft text | reconstruction | other | n/a |
| C2-28 | Role tags: §8.158 C3; §8.156 C3 | (a) §8.158 C3 tags "[Ded], supporting, no sub-type fits". W8 allows four sub-types (lens, viewpoint, notation, example). (b) §8.156 C3 tags "the question-type field, record of the estate (the estate's method proposal)" while the section judges that proposal (type set not closed). Under W8's tie rule, a judgement about a proposal for one estate component is application, not record. | normal | ROLE-CLASSIFICATION §2, tie rule | (a) name "example" or record the gap; (b) tag application for the judgement, record for the report. | n/a | C162, C164 | none | settlement text (W-12) | claims | other | tag questionable |
| C2-29 | §8.156.2 S0600 bullet; §8.158.2 S0609 and S0610 bullets | Reconstruction omissions that lose theory. (a) S0600's classification of S1-F004's F1 as SEMANTICS, F2 as MECHANISM and F4 as BOUNDARY+MECHANISM (L35–40) is not reconstructed, only F3. (b) S0610's nine capabilities (L31–43) are not listed. (c) S0602's candidate decomposition "Decision · Method · Binding · Rule · EvidenceRecord · GovernanceCase" (L152–153) is not reconstructed. | normal | S0600 L35–40; S0610 L31–43; S0602 L152–153 | Add the lists to .2. | none | C162–C164 | as named | draft text | reconstruction | other (omission) | n/a |

**Checks run on the copy** (all with `--root` where the tool takes it):
- R1: 254 rows with a home, 0 flags, 5 untagged (information).
- mechanical_checks on the four section files: 427 references resolved, 0 unresolved, 22 other address forms counted not checked, no duplicate section or subsection numbers. No unresolved reference needed a reason.
- corpus_quote_check: §8.156 4 found, 0 not found. §8.157–§8.159 0 found, 0 not found, because the tool found no checkable quotations there. This check is weak.
- Manual anchor checks, against the full source or its exact lines:
  - S0597–S0601 whole, and S0603–S0607 whole.
  - S0602 whole, and S0613 whole.
  - S0608–S0612 spot-checked by grep on the book's quoted phrases. I did not read S0609–S0612 whole.
  - S0202 L1–50, 436–452, 496–629, 1040–1054, 1400–1419.
  - S0321 L13, 325, 606–622. S0363 L244, 367, 1011, 1013. S0361 L70–74.
  - All other anchors were consistent with the sources, apart from C2-01, -07, -15 and -16.
- Arithmetic: §8.156 C1's LR 0.667/1.5 = 0.444 is correct. The second-given-first ratio equals joint/first = 0.444.

## 2. Coverage against the inventories
Each row groups inventory items for one source. Items not named were covered, or justifiably excluded as source slips and administration (titles, slugs, filename-order notes). "Loss" means loss of theory.

| Inventory item | Status | Loss of theory |
|---|---|---|
| W1 S0597 #1–5, 7–12, 13 (unstated premise, answered via "ground is different") | covered | none |
| W1 S0597 #6 (the "metaphor, prototype vocabulary" description, L27–28) | missing | none (context for L23) |
| W1 S0597/S0598/S0601 non-claims (not about whether determinism is good) | missing | none (scope notes) |
| W1 S0598 #1–7, 9, 12 | covered (#12 via .6) | none |
| W1 S0598 #5 [I] ("no inference" is itself interpretive; B present tense) | missing | small: see C2-04 |
| W1 S0599 #1–14 | covered | none |
| W1 S0599 #11 (L69: was the Verification Port formulated with the Rule Port in view?) | partly covered (§8.157 W-13) | small |
| W1 S0600 #1–3, 5–11 | covered | none |
| W1 S0600 #4 (F1/F2/F4 types) | missing | small (C2-29a) |
| W1 S0600 #12 (S0597 and S0600 give different diagnoses of F1 against F2) | missing | small |
| W1 S0601 #1–12 | covered | none |
| W1 S0601 #13 (relation of mood, altitude and question-type axes) | partly: C2 separates S0598's route as "logically separate", the relation is not stated | small |
| W1 lineage: S0600's unification is a synthesis | covered (C3) | none |
| C163 S0602 #1, 2, 4–14 | covered | none |
| C163 S0602 #3 (decomposition Decision·Method·Binding·Rule·EvidenceRecord·GovernanceCase) | missing | small (C2-29c) |
| C163 S0602 #14 (DOC-11…14 distinctions: boundary protects invariants; DI ≠ Authority Resolution; History matters ≠ event sourced) | recorded in .2, not mapped | small: homes exist (§8.31 C3 "Lineage ≠ Event sourcing", §8.28 C1) |
| C163 S0602 #15 (slips) | covered (three listed) | none |
| C163 S0602 slip C-K1 "all P1" against position B P6; DOC-6 "P6+P2" | missing | none (source defect) |
| W1 S0603 #1–13, 15 | covered | none |
| W1 S0603 #11 (open question: structures that preserve the invariants) | in .2 only, not in .4 or mapped | small: close to the book's own programme (§8.143 C1, §8.153) |
| W1 S0603 #14 (interval "four" against "three" days) | missing | none (source slip) |
| W1 S0604 #1–12, 14 | covered | none |
| W1 S0604 #13 (8/8 is a hypothetical ceiling; Evidence and Time not mapped) | missing | none |
| W1 S0605 #1–12 | covered | none |
| W1 S0605 #13 ("held throughout" rests on one phrase of S1-F005's own gloss) | missing | small |
| W1 S0606 #1–15 | covered | none |
| W1 S0607 #1–13, 15 | covered | none |
| W1 S0607 #14 (double count of "second"; n = 2 generalisation) | missing | C2-20 |
| W2 S0608 #1, 2, 4–10, 12 | covered | none |
| W2 S0608 #13 (relative to 𝒦 does not imply no absolute weight) | missing | C2-19 |
| W2 S0608 #3, 11, 14 (stability formula; W:OQ-2; "Strong" is a self-rating) | missing | none |
| W2 S0609 #1–12 | covered | none |
| W2 S0609 #13 ("accepted the diagnosis" beyond the quoted Part B) | missing | small |
| W2 S0609 #14 (truncated quotation) | missing | C2-02 |
| W2 S0609 #2 (the seven-function list in the diagnosis) | missing | small |
| W2 S0610 #1–12 | covered | none |
| W2 S0610 #2 (the nine items) | not listed or mapped, sent to T0-03b | C2-29b |
| W2 S0610 #13 [I] (sufficiency evaluation against "preserve, do not weight") | covered by C1's "evidence admission and sufficiency" opposition (§8.86 C5) | none |
| W2 S0610 #14 ("same week" understated) | missing | none |
| W2 S0611 #1–10, 12–15 | covered | none |
| W2 S0611 #11 (projection excluded) | recorded, not mapped | C2-21 |
| W2 S0611 #16 (tensions: boundary that "owns"; KnowledgeCreated against v1.1's UNKNOWN start) | missing | small |
| W2 S0612 #1–11, 13–15 | covered | none |
| W2 S0612 (Contested ≈ CONFLICTED; Superseded and Reconciled states against D's supersession gap) | partly (F6 and T0-07 only) | small |
| C165 S0613 #1–10, 14 and within-source tensions (a)–(d) | covered | none |
| C165 S0613 #2 ("can only be applied to" quantifier) | recorded, not tested | C2-25 |
| C165 S0613 #11–13 (Rudin "complete" is not a validated regime; ordinal value table is not evidence; rhetorical authority claim) | recorded, not judged (value table "a plan, a record") | small |

## 3. Reconstruction subsections (§8.1nn.2)
- **§8.156.2:** faithful on its own terms apart from C2-03. It is free of book homes. It carries no window administration beyond "Window administration is in …".
- **§8.157.2:** faithful. All anchors checked against S0602, no book home, slips listed as source defects. "L112 … 24 = 19 + 5" holds. The 19 are the 14 log rows plus DOC-15…19.
- **§8.158.2:** misstates the read scope of Session 2 (C2-15). It uses a book concept in the last sentence of the "Across the ten" bullet (C2-27). Other anchors checked as true.
- **§8.159.2:** faithful. No book home. I confirmed 20 anchors. The source tensions are recorded.
- **Window administration** appears in the status lines (C2-22).
- **Theory lost by form:** only the omissions listed in C2-29 and the coverage table.

## 4. TODO and THEORY-MAP
- **TODO T8-06 (L16):** it states what §8.156 C3 and §8.158 C2 settled, adds no result, and keeps "open". The type-set facts (S0600 L11, L39–40, L62) are correct. Its two §8.160 instances (S0619 L33, S0618 L17–19) are outside my sections and not verified.
- **TODO T8-07 (L17):** see C2-02. It also records S0615 and S0620 instances, which are not in my sections and were not checked.
- **THEORY-MAP L330:** carries all the qualifiers of §8.156 except the L624 error (C2-01) and the L501–505 anchor (C2-07).
- **L331:** "Session 2 reads it" is unsupported (C2-08). The other qualifiers are carried.
- **L332:** carries the qualifiers, except C2-02, -17 and -19 where it restates the claims.
- **L333:** carries the qualifiers, and it is inconsistent with §8.159 L30 (C2-23). Index rows 173 and 174 and change-log rows 262 and 263 are consistent with their sections. Rows 260 and 261 carry C2-01 and C2-07.

## 5. Qualifier check
**Part A, the 33 tool flags.** 18 were raised against §8.156, 1 against §8.157, 13 against §8.158, 1 against §8.159. Lines in §8.160, §8.161 and SUMMARIES/08.SUMMARY.md are outside my commission or my file list, so I did not judge them.

| Flag | Disposition | Reason |
|---|---|---|
| §8.156 V C1 "for the mechanism" L31 | false alarm | The verdict narrows to the header's "agreed with §8.06's factors; commission not read". |
| R C1 in direction: SUMMARY L325 | not examined | Outside my file list. |
| R C1 §8.157 L34, L50 | false alarm | They restate "not shown independent" and the §8.156 C1 verdict, not the remedy "in direction". |
| R C1 §8.158 L43, L46 | false alarm | They carry "not shown independent" and "copy model". |
| R C1 "not shown" §8.158 L80 | false alarm | It carries "in the copy model only". |
| R C2 "on condition" THEORY-MAP L332 | false alarm | L332 restates the C164 measured-absence claim, which carries "in a likelihood frame only". |
| R C2 §8.157 L38 (only; on condition) | false alarm | Lexical overlap. L38's own drop is C2-12. |
| C C2 §8.157 L71 (only, on condition) | **confirmed** | L71 says "is a contradiction" without "logical" or [Ded]. See C2-12. |
| C C2 §8.160 L43 | not examined | Outside scope. |
| R C3 SUMMARY L325 (in direction; in part) | not examined | Outside my file list. |
| R C3 §8.158 L42 (in part) | false alarm | The sentence keeps "states in separate places and nowhere as one rule". |
| R C3 §8.158 L47 (not adopted) | false alarm | It carries "in direction … in part … not shown". |
| R C3 §8.160 L43 (in direction; in part) | not examined | Outside scope. |
| §8.157 H C2 "only" | false alarm | "only" belongs to the quoted rule ("only the formal architecture can produce that status"). The verdict carries "agreed in direction". |
| §8.158 V C1 "for layer B's" L34 | false alarm | It is in the header. See C2-19 for the separate derivation point. |
| V C1 "for the two" L38 | false alarm | It adds a narrowing, not a drop. |
| R C1 §8.160 L31 | not examined | Outside scope. |
| C C1 §8.160 L44 | not examined | Outside scope. |
| R C2 "only" THEORY-MAP L333, L334 | false alarm for L333 | L333 restates the C165 line, which carries "not shown independent". L334 is outside scope. |
| R C2 SUMMARY L325 | not examined | Outside my file list. |
| R C2 §8.159 L30 | false alarm | It carries "not shown independent; a presumption of shared lineage". The tool did not catch C2-23. |
| R C2 §8.161 L57 | not examined | Outside scope. |
| V C3 "only" and "not shown" L52 | false alarm | The qualifiers are in the header ("within one line [Int]"). |
| C C3 §8.160 L34, L87 | not examined | Outside scope. |
| §8.159 C C1 §8.161 L55 | not examined | Outside scope. |

**Result:** 1 confirmed in my sections (L71), 14 false alarms, the rest outside my files. **Hand-found drops the tool also found:** one (C2-12, via L71). **Hand-found drops the tool missed:** C2-05, -09, -11, -13, -24 and -26.

**Part B, claim by claim.** Rows marked **OUTSIDE** are findings.

| Claim · header qualifier(s) | Body sentence, quoted | Inside / Outside |
|---|---|---|
| **§8.156 C1** · "agreed with §8.06's factors"; "in direction"; "[Ded, in the copy model]"; "[Int]"; "commission not read" | "*Agreed* (§8.06 C4 is CON-0128, provisional; the copy case valid)" | inside |
| | "*Agreed.*" (undeclared descent, §8.06 C3 VALIDATED within R ⊆ F) | inside |
| | "a recorded shared factor **refutes** independence (§8.06 C3, under R ⊆ F)" | **OUTSIDE** (C2-05: sense not named) |
| | "*Agreed for the mechanism; the commission not read.*" | inside |
| | "*In direction; L29 states more than L21 and L45 support.*" | inside |
| | "*In the copy model, no weight; under partial dependence the sign is not fixed …; 'opposite' not shown, not refuted.*" | inside |
| | "*Not shown independent.*" (lineage of the window) | inside |
| **§8.156 C2** · "[Ded]"; "likelihood frame only, on condition"; "two altitudes (S0601's sense)"; "bounded by T10-11"; "nothing here rules on W:C-2" | "So A and B are not contradictory, as S0598 holds." | **OUTSIDE** (C2-04: the [Ded] needs two premises) |
| | "*Agreed; the burden on execution only.*" | inside |
| | "*Senses kept apart …; the last two not mapped.*" | inside |
| | "*Agreed in a likelihood frame, on condition.*" | inside |
| | "*Agreed; the conditional reading not holding.*" | inside (but see C2-01 for one support) |
| | "agreed in form with CON-0229 (provisional), a review citable only for what it checked" | inside (body qualifier "in form"; this component is absent from the header and index) |
| **§8.156 C3** · "in direction, in part"; "no single rule"; "not adopted"; "not shown" | "*In direction, in part; no single rule.*" | inside |
| | "*A reading, S0596's typing not adopted; one cause not shown.*" | inside |
| | "*A homonym, recorded; membership coarser.*" | inside |
| | "*Recorded; input to T8-06.*" | inside |
| **§8.157 C1** · "as far as its documents are identified"; "not shown independent"; "applicability only"; "no counterpart in D yet"; "in direction" | "*A record, as far as its documents are identified.*" | inside |
| | "The ledger adds no evidence about the domain" (L32) | **OUTSIDE** (C2-09) |
| | "*Source defects shown; R_K input; PS-1 agreed in direction.*" | inside |
| | "*Not shown independent; KCON-013 and KCON-018 agreed with §8.06 C3.*" | inside |
| | "*Agreed in form for applicability only … the claim sense with no counterpart in D.*" | inside (but see C2-10) |
| | "*As §8.25 C5; supersession agreed with §2.2, no counterpart in D yet.*" | inside |
| | "*Agreed in direction.*" (PS-2) | inside |
| | "*Homes; C-K3 not a contradiction; KCON-023 in direction; KCON-024 input.*" | **OUTSIDE** (C2-12: "logical" and [Ded] dropped) |
| **§8.157 C2** · "agreed in direction"; "[Int]"; "in form"; "not of the book" | "*Agreed in direction.*" ×2 | inside |
| | "*Consistent, not corroboration.*" | inside |
| | "*In form with the C23 rule; the default a gloss.*" | inside |
| | "The exclusion is a limit of the estate's extraction, not of the book's coverage. *A record.*" | inside (checked: S0167 is on the allowed list and was read at §8.24) |
| | .6 "That a 'medium' timestamp confidence corroborates the chronology inversions" | **OUTSIDE** (C2-11) |
| **§8.157 C3** · "decide neither"; "shared upstream record likely, not excluded"; "independence not shown"; "pointer" | "So 'same day' is not shown for S0168 and not refuted." | inside |
| | "*Neither 'same day' nor 'same inspection' decided; … independence not shown; a pointer to §8.156 C1; §8.156 is not changed here.*" | inside |
| **§8.158 C1** · "agreed in direction, in part"; "in part"; "only by default"; "disputed … by a test the book finds insufficient alone"; "agreed in direction [Int]" | "validated at the C39 review (§8.32 C5)" | **OUTSIDE** (C2-26: "not a register verdict" dropped) |
| | "*A record; agreed in direction, in part.*" | inside |
| | "*Agreed in direction; the knowledge-base dependence layer A's by default only.*" | inside |
| | "So S0608's consequence … holds for layer B's quantity as well" | inside the header, but the derivation is not examined (C2-19) |
| | "*Records; Adjudication ≠ Execution agreed in part; History ≠ Provenance ≠ Audit Log unhomed.*" | inside the header, but the "unhomed" ruling is C2-02 |
| | "*Source narrowed; the homes as settled.*" | inside |
| | "*A record; WITHDRAWN a homonym; … the evidential de-admission diverges.*" | inside |
| | "…holds for the two (A) texts; the (B) voice links them" | inside (narrowing) |
| **§8.158 C2** · "agreed"; "[Ded]"; "likelihood frame only"; "not shown"; "in part" | "*Agreed; the type audit in direction with T8-06; … the v1.1 facts not checked.*" | inside |
| | "the book's record shows different advisers … not one author [Int]" | **OUTSIDE** (C2-18) |
| | "*The [Ded] agreed; S0606's empirical claim not shown; the typing a reading, not adopted.*" | inside |
| | "the derivable bound is that the gap is at most neutral" | **OUTSIDE** (C2-17: not derived) |
| | "*Agreed in a likelihood frame only: the bound LR ≤ 1, neutrality an assumption.*" | inside |
| | "*Not shown independent; one measured zero not an arrival.*" | inside |
| | "*One common cause … remains not shown; S0607 supports the type reading for S2-F012 in part.*" | inside |
| **§8.158 C3** · "[Int]"; "themselves standing"; "[Ded, assuming no hash collision]"; "in direction" | "*S0610's check could not find the duplicate; its 'content treated as unique' does not hold*" | inside |
| | "*Disagreement and instability within one line, not two lines of support; the tensions themselves stand.*" | inside |
| | "*Agreed in direction; an observation of the estate's method, one review programme; no rule drawn.*" | inside, but the n = 2 generalisation is untested (C2-20) |
| **§8.159 C1** · "agreed in direction … [Int]"; "for a discrete record and relational answers [Int]"; "no act shown"; "not shown independent" | "*Agreed in direction.*"; "*Agreed in direction, for a discrete record and relational answers [Int] (§8.153 C1) and for measures outside D (§8.151 C2).*" | inside (the §8.151 C2 extension is absent from the header and index, not a drop) |
| | "*An argument; no act shown.*" | inside |
| | "the same conversation holds S0585 …" | **OUTSIDE** (C2-23) |
| | "*Not shown independent; a presumption of shared lineage.*" | inside |
| **§8.159 C2** · "no counterpart in D"; "where adopted [Ded]"; "sense not fixed" | "*As §8.153, with three refinements recorded.*"; "*As §8.153; open.*" | inside |
| | "*Not enforceable in D.*" and .1 item 3 "cannot be enforced by any operation" | **OUTSIDE** (C2-24) |
| | "*Which sense S0613 means is not fixed by the source.*"; "*Records.*" | inside |

**Hand-check of index rows 171–174 and map lines 330–333:** see section 4 and C2-08, -13, -23. Rows 173 and 174 and map lines 332 and 333 carry every qualifier of their claims, apart from the points named in the findings.

## 6. Checklist (REVIEWER-NOTE item 11)

| Claim | Missed home / overstated lineage / standing / anchors | Evidence |
|---|---|---|
| §8.156 C1 | missed home §8.31 C4 | C2-06 |
| §8.156 C1 | lineage "one reviewer's readings" (.2 Across) rests on one register and cross-citation, and S0605 L53 confirms. The settled form is used, so no finding. | n/a |
| §8.156 C2 | anchors: L624 (C2-01); L501–505 (C2-07). The four other S0202 anchors (L10, L37, L443–452, L1049, L1410, L1419) checked. | S0202 |
| §8.157 C1 | missed home §8.91 C6 | C2-10 |
| §8.157 C1 | "one programme" for KCON-013: the ledger L120 gives DOC-5 as external research (P2) applied by the project. The section uses "not shown independent", so no finding. | S0602 L120 |
| §8.158 C1 | truncated quotation not read whole (C2-02) | S0361 L74 |
| §8.158 C2/C3 | lineage "different advisers" (C2-18) | n/a |
| §8.159 C1 | standing: "settled" is correctly an argument (THEORY-MAP L7 quoted verbatim); lineage overstated (C2-23) | n/a |
| §8.159 C2 | home missed: projection homonym (C2-25) | n/a |
| Standing in all four sections | no adviser reply is given the standing of an act | n/a |
| Replay, check of independence, planned signature (the cases REVIEWER-NOTE names) | not re-derived in §8.156–§8.159 | n/a |

## 7. R2 (judged one by one, with the tool's own `--scope`)
The tool takes one `--scope` per call. I ran it separately for each of 08.156, 08.157, 08.158 and 08.159.

| Section | Word | Judgement |
|---|---|---|
| 08.156 | intersected, contrasted, combined | ordinary sense, tied to set intersection by C3 and §8.158 C2 |
| 08.156 | irrelevance, neighbouring, likelihood, neutrality | defined in the text (LR = 1; S0597's wording) |
| 08.156 | inheritance, undeclared, restatement, framing | S0599's terms, defined by quotation and mapped to §8.06's factors |
| 08.156 | descent | the section says it is "not a defined term of the book" and defines it by cases (copy, partial dependence), acceptable |
| 08.156 | arrival, overstated, stating, holding, weak, together, something, plain, device | ordinary words, or a role name (W8) |
| 08.156 | contradictory, contradict, deterministic | senses kept apart in C2 (see C2-04 on the derivation) |
| 08.157 | arrivalstranslation, provenanceby | tokenisation artefacts of a line break at L21, false positives |
| 08.157 | kernel-platform, simplification, audience, triple, emit | the source's terms, defined by the quotations |
| 08.157 | mislabelled, corroborating, appearing, earliest, early, stamp, timestamp, closer, prove, local, filename, keep, ledger | ordinary words used in their ordinary sense |
| 08.157 | checker, manufacture | the source's terms, quoted (G-4); the book's own words are "detector" and "automation" (§8.06 C3, C6), acceptable |
| 08.158 | part-copied, whole-file, unable | defined in place (part copy; hash of the whole file) |
| 08.158 | closeness | S0604's term, defined by "maps … more closely"; no measure (the section's own point) |
| 08.158 | opposition, intersection, empirical, themselves, arrival, agree | ordinary words, or stem artefacts |
| 08.159 | functor | the source's word, reported ("regimes called functors"); the section records the tension with deferred category theory, acceptable as reported |
| 08.159 | factivity | defined at §8.153 C1 |
| 08.159 | election, ubiquitou[s], geometry, mathematic, formalise, defining, called | the source's plan terms or ordinary words |
| 08.159 | wasted, urgency, unjustified, effort, advanced, week, rank, instead, want, estimate, recommend, warning, judgement, plain | ordinary words from quotations |
| All | A-tier: none for my sections. Background list: "VC-1" is used first at 08.00 L172 and is defined in the section. | n/a |

## 8. Coverage of sections

| File or passage | Read |
|---|---|
| §8.156, §8.157, §8.158, §8.159 | read in full |
| 08.00-index L165–178 | read (my rows are L171–174) |
| 08.99-change-log L259–264 | read |
| TODO L12–19 | read |
| THEORY-MAP L5–8, L328–333 | read |
| ROLE-CLASSIFICATION-PROPOSAL | read in full |
| §8.06 | read in full |
| §8.31 | L1–60 and L85–97 read |
| §8.155 | L28–67 read |
| §8.91 | L86–99 read |
| §8.153, §8.154 | targeted lines only |
| §2.3 | targeted lines only |
| Not read | RULEBOOK-v1.5 (so I report no difference between it and the decision record); §8.160–§8.162; SUMMARIES; Ch. 2 and Ch. 3 |

## 9. Summary (15 lines)
1. I read all four sections in full and checked the sources, mostly against the full text.
2. Two high findings. C2-01: S0202 L624 is an evidence-matrix row, not a core candidate, so "in its core" is wrong in the title, index and map. C2-02: T8-07 and the §8.158 bullet rest on a truncated quotation. S0361 L74 puts history and provenance together as the kernel's.
3. A pattern of dropped qualifiers in restatements: index L171 (C2-13), index L172 and §8.157 L38/L71 (C2-12), §8.157.6 (C2-11), §8.159 L11/L35 (C2-24).
4. Lineage and attribution: "Session 2 reads it" (map L331), "the same conversation holds S0585", and "different advisers".
5. Derivation: the [Ded] on mood needs two premises (C2-04). The "derivable bound LR ≤ 1" restates its own antecedent (C2-17). The n = 2 "property of the method" is not tested (C2-20).
6. Missed homes: §8.31 C4 (§8.156), §8.91 C6 (§8.157), the projection homonym (§8.158 S0611, §8.159 S0613).
7. Stale text: §8.158 cites §8.160 as an unsettled draft (C2-14).
8. Reconstruction subsections are largely faithful and free of book homes, apart from C2-03, C2-15 and C2-27.
9. Tool results: R1 and the reference and duplicate checks are clean. The qualifier tool raised 33 flags: 1 confirmed in my sections, 14 false alarms, the rest outside my files. It found 1 of the 7 hand-found drops.
10. T8-06 states only what the sections settled. T8-07 inherits C2-02.
11. The commission's stated procedure was breached in the small ways listed in section 0.

**Process independence:** process independence only, not personal: I saw no other reviewer's report, and my reading is from the copy and the allowed list.

## 10. Files opened (full paths; the repository root is `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1`)
**Book and review files**
- `.../docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0597-S0621/COMMISSION-C2.md`, `REVIEWER-NOTE.md`, `SCOPE.md`.
- `.../review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.
- `.../03-methodology/REVIEWER-INSTRUCTIONS.md`.
- The inventories: `.../review/C162-S0597-S0601/STEP1-INVENTORY-W1.md`; `.../review/C163-S0602/STEP1-INVENTORY-W1.md`; `.../review/C164-S0603-S0612/STEP1-INVENTORY-W1.md` and `STEP1-INVENTORY-W2.md`; `.../review/C165-S0613/STEP1-INVENTORY-W1.md`.

**Frozen copy** (`.../review/CONSOLIDATION-S0597-S0621/BOOK-UNDER-REVIEW/06-theory/...`)
- `manuscript/chapter_08/`: the four section files 08.156, 08.157, 08.158 and 08.159 (full names in the index); 08.00-index.md (L165–178); 08.99-change-log.md (L259–264); TODO.md (L12–19).
- `manuscript/chapter_08/`: 08.06-independence-of-a-check.md (full); 08.31-authority-… (L1–60, L85–97); 08.155-two-review-sessions-… (L28–67); 08.91-a-consistency-boundary-… (L86–99); 08.22 (L49–52); 08.112 (L79); 08.154 (selected lines); 08.153 (selected lines); 08.150 and 08.151 (claim headings only).
- `manuscript/chapter_09/09.15-the-trust-boundary.md` (L239–243).
- `manuscript/chapter_02/02.03-what-a-conflict-is.md` (selected lines).
- `manuscript/chapter_01/01.16-consistency-boundaries-time-and-reproducibility.md` (L41).
- `THEORY-MAP.md` (L5–8, L328–333).

**Corpus sources** (allowed list; all under `.../docs/knowledgeos/`)
- Read whole: S0597–S0601, S0602 (`brainstorming/synthesis/EXTRACTION-LEDGER.md`), S0603–S0607, S0613 (`brainstorming/phase_measure_theory/20260825-204244_…`).
- Read in part: S0202 (`brainstorming/20260821-2351-independent-external-research-review-…`, the line ranges in §8), S0608–S0612 (`reviews/kernel/session1/S1-F006…F010`, grep lines only), S0321, S0363, S0361 (L70–74), S0149 and S0162 (grep).
- `corpus-access/CORPUS-ALLOWED.tsv`: not read, searched only by fixed-string grep.

## 11. Commands and searches run
1. `ls` of the copy root and `ls chapter_08 | grep` (the deviation in section 0). `wc -l` on `08.156…08.159`.
2. `python3 -I <copy>/tmp/tools/qualifier_check.py --root <copy> --section 08.156 --section 08.157 --section 08.158 --section 08.159` (output in `scratchpad/cons0597-c2/qual.txt`).
3. `python3 -I <lane>/tmp/tools/undefined_terms.py --root <copy> --no-corpus --scope <each of 08.156, 08.157, 08.158, 08.159>` (once for all four, then separately for each).
4. `python3 -I <lane>/tmp/tools/register_home_check.py --root <copy>`.
5. `python3 -I <lane>/tmp/tools/mechanical_checks.py --root <copy> --files <the four section files>` (the first call with relative paths failed; the second with absolute paths succeeded).
6. `python3 -I <lane>/tmp/tools/corpus_quote_check.py <the four section files>`.
7. `python3 -I <lane>/tmp/tools/inbound_citations.py --root <copy> "§8.156 C2" "§8.156 C1" "§8.158 C1" "§8.158 C3" "§8.159 C1" "§8.157 C1" "T8-07"` (output in `scratchpad/cons0597-c2/r3.txt`).
8. `python3 -I <copy>/tmp/tools/book_search.py --root <copy>` with: `--meaning "measure theory applies only to a well-defined projection …"`; `"audit log" "audit trail"`; `"L624" "deterministic assurance"`; `"Session 2 reads it" "S0585"`.
9. `grep` and `sed` on named copy files: index rows, `grep -oE '^\| 8\.(06|31|…) \|'` on `08.00-index.md`, `grep -n "^\*\*C"` on `08.31`, `08.91`, `08.150`, `08.151` and `08.153`, `ls` + `sed` on `08.154-*.md` and `08.153-*.md` (globs disclosed in section 0), `grep` on `02.03`.
10. `grep -P` and `grep -F` on `CORPUS-ALLOWED.tsv` for S0597–S0613, S0149, S0160, S0162, S0165–S0167, S0171–S0173, S0188–S0191, S0202, S0205, S0321, S0363, S0459, S0510, and the file stamps `20260823-111730`, `20260825-113243` and `224159`.
11. `grep -n` and `sed -n` on the S0608–S0612 and S0149/S0162/S0361/S0363/S0321 source files for the book's quoted phrases (targeted, not whole reads).
12. `mkdir -p` of the scratch directory.
I reached no file listed in REVIEWER-NOTE item 5.
