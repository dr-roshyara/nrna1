# TRIAL-8196 delta-verification plan, revision 3 (preparation only)

*Governance Engineer (nrna1-ba), 2026-12-09, under the Principal Reviewer's R3 instruction pasted by the Principal and recorded at 2026-12-09T04:51:32Z (`1654801c6`). Immediate predecessor: **R2** (`821adfe43`), made under the instruction recorded at 2026-12-08T23:40:04Z (`27a58f462`); before it R1 (`214a452f8`) and the first plan (`8e0b3eec7`). **Preparation of R3 only:** nothing has been sent, created or run.*

**This revision supersedes R2 for the purpose of authorisation.** R2, R1 and the first plan are not edited. Everything in R2 is kept except the corrections listed in §11, the correction log of R3. §0 is new; R2's analysis is carried as §0a and R1's as §1. The 59 matrix rows are byte-identical to R2's.

Labels:
- **[V]** verified by the GE against a file or commit;
- **[I]** the GE's interpretation;
- **[U]** an unresolved question;
- **[R]** the GE's recommendation.

"F L…" means a line of the final `TRIAL-ENTRIES.md`.

**Baselines (immutable evidence) [V]:**

| Record | Commit |
|---|---|
| Final trial entries | `dc3360b0d` |
| V-01–V-45 | `63997aa88` |
| Verifier inventory | `4ab095ee2`, sha256 89b285aa… |
| Trial report | `df8d23f07` |
| First plan | `8e0b3eec7` |
| R1 | `214a452f8` |
| R2 (predecessor) | `821adfe43` |

The plan's check confirms that all seven are unchanged.

## 0. Analysis of the reviewer's R2 assessment

**I agree, and follow it, on:**
- **AC7, the blocking issue [V].** R2's closure rule overreached, and that was my error. It said AC7's evidence would be complete when the prefix evidence stood and the verifier met no untraced change in the 59 items, while admitting that the 106 revision lines were not audited. A check of two errata and of what the verifier happens to meet cannot establish "100% of changes after verification traceable; 0 silent changes". R3 states what the prefix evidence establishes and what it does not, keeps AC7 **open / not fully verified** after the delta, forbids the verifier to declare it satisfied, and proposes a separate exhaustive audit (§5a), not commissioned.
- **The commission package (A).** R2 promised to commit the commission "exactly as sent" but called the evidence tables attachments. R3 defines one sent file containing the commission and both attachments verbatim, a manifest with sha256 values, and a byte check before sending (§7a).
- **AC8 (B).** The verifier cannot see the GE's residual list. R3 splits the responsibility: verifier, GE, Principal (§5).
- **AC9 (C).** R3 adds a measurement procedure (§5). I choose the second option: the GE derives active time from the verifier's tool record by M7.2, as in the trial report. The verifier is not asked to estimate its own time, which it cannot observe reliably.
- **Access and independence (D):** wording kept.
- **Operational safeguards.** The session-log incident is mine; the procedure for any future commit is in §7b.

**Where I qualify or disagree:**
1. **The audit unit for AC7 should be every appended line, not only the 106 revision lines [I].** The prefix evidence shows every post-verification change lies in the 264 appended lines. A silent change would be an appended object with no revision line, which a reconciliation starting from the revision lines would not find. §5a therefore reconciles in both directions over all 264 lines. This is wider than the reviewer's wording, not narrower.
2. **On confidentiality.** The reviewer writes that the upload "appears to have crossed that handling boundary". The standing rule, as given to me, binds the GE: "Nothing from the corpus or the book goes to an outside service." Sharing by the Principal is the Principal's own decision. I record only the facts (§7c) and make no finding of a breach. I follow the rest: no further unredacted excerpts from me, and a redacted copy for the external review.
3. **The redacted copy is prepared now,** not left conditional, because the next step named by the reviewer is its own review of R3.


## 0a. Analysis of the reviewer's R1 assessment (carried from R2 unchanged; its qualification 3 on AC7 is superseded by §0, §5 and §5a)

**I agree with all four findings and follow them:**
- **R1-01 is right [V].** R1 put M-54 under AC7 but said AC7 was affected only by a future Professor response. Both cannot hold. AC7's measure in the package (`b382eb27a`, line 94) is "100% of changes after verification traceable; 0 silent changes", and it applies to the changes that already exist. R-105 corrects a cross-reference between revision lines (R-023 and R-042 pointed to R-052 for E153; it is at R-059), so it is a traceability correction and belongs under AC7 now. M-55 (R-106) also bears on AC7: it records a tag removal (RI-S0731-9) that R-030 had not listed. The AC7 row is corrected (§5).
- **R1-02 is right.** A concept tag is an assignment of an entry to a register meaning, not a directed edge with type and destination, so the relation protocol did not fit. A dedicated protocol is added (§3b).
- **R1-03 is right.** For all five new entries, comparison is relevant, and §3a requires it. The four levels of "new" are separated.
- **R1-04 is right.** The M-57 limitation is kept, stated more strongly, and repeated in the commission and the AC8 row.

**Where I qualify or disagree:**
1. **The reviewer's table answers the open questions** (new file, M-57, Opus). I carry them into R2 as the proposed baseline, but they are the reviewer's recommendations: **the Principal confirms them** when deciding on authorisation (§9).
2. **On M-59:** R1 already asked "consistent or inconsistent, with reason" and presumed nothing. I add the reviewer's explicit no-presumption rule anyway.
3. **AC7's existing evidence is not redone.** The byte-identical prefix of the initial state inside the final state was established mechanically in the trial report. The verifier is not asked to repeat it; it checks M-54 and M-55 and reports any silent change it meets. A full independent traceability audit of all 106 revision lines is not commissioned; I record that as a limit, not a closure.

## 1. Analysis of the earlier assessment (carried from R1 unchanged)

**I agree with all six findings and follow them:**
1. The commission was narrower than the inventory.
2. Relation changes need two judgements each.
3. V-02 needs separate questions and must not be forced into a category.
4. AC6 needs a closed list of inferential claims.
5. The verifier must disclose its own access.
6. R-040, R-041 and R-047 are included.

I also agree that the commission must be one complete text, and that it should be committed as an immutable record before it is sent. I already did that for the trial's earlier commissions.

**My own correction, found while building the matrix [V]:** the prior plan said "concept-tag edits on 9 entries". That repeated the Professor's closing figure without checking it.
- By the initial Concepts fields, tags were removed on **10** entries:
  - CON-0237 on RI-S0731-8, RI-S0731-9 (the erratum R-106), RI-S0733-15 and RI-S0733-16;
  - CON-0241 on RI-S0734-9;
  - CON-0064 on RI-S0734-11 and RI-S0734-12;
  - CON-0001 on RI-S0733-5;
  - CON-0086 on RI-S0734-13;
  - CON-0228 on RI-S0734-24.
- One annotation: CON-0109 on RI-S0734-4.
- **RI-S0733-4 still carries CON-0064** after the tag was removed elsewhere as unsupported. This is not a change, but it is a consistency question, so it gets a row (M-59).
- **"C1" duplicated an item:** it was the same object as revised item RI-S0734-5r1. It is counted once (M-37).

**Where I disagree, or qualify:**
1. **Transcript concern on Sonnet.** I did not describe Sonnet as strong validation: the prior plan said "some model diversity (still one family)". I adopt the reviewer's wording anyway, *limited model variation within the same model family*, because it is more exact.
2. **The instruction names the current plan as immutable and also asks for a "revised" plan.** I read the two together as: a new file, with the old one kept. If the Principal meant an in-place edit with git history as the preserved version, that is a one-line change. **The Principal decides.**
3. **One substantive check cannot be done inside the permitted files.** In M-57 (R-019), whether S0735 is the first occurrence "in index order" needs the corpus index, which is outside any reasonable delta permission list. The plan excludes that part explicitly instead of widening access (§2, exclusions).

## 2. Master verification matrix (every post-verification change) [V]

**Column key:**
- **Type:** add · repl · narrow · withdr · rev (content revision) · tag · annot · count · errat.
- **Status** is "not independently verified" for every row.
- **Incl.:** whether the row is in the proposed commission.
- **Original** names the entry in the initial file (`0788f3bc9`) that held the original object.
- **Required evidence** is a starting pointer: source lines the register itself cites for the item. The verifier reads what each revision line cites, not only this column.

| ID | Revised object (F L…) | Original object | Finding / item | Type | AC | Required evidence | Method | Incl. |
|---|---|---|---|---|---|---|---|---|
| M-01 | RI-S0731-18 (L1865) | none; RI-S0731-5 | I-S0731-20 | add | AC3, AC4 | S0731 L115–133 | adequacy vs item; SF; label; comparison (§3a) | yes |
| M-02 | RI-S0731-19 (L1876) | none; E017 | I-S0731-22 | add | AC3, AC4 | S0731 L124, L180, L192 | adequacy; SF; label; comparison (§3a) | yes |
| M-03 | RI-S0731-20 (L1887) | none | I-S0731-23 | add | AC3, AC4 | S0731 L53–71 | adequacy; SF; label; comparison (§3a) | yes |
| M-04 | RI-S0733-39 (L1918) | none | I-S0733-38; V-02 | add | AC3, AC4 | S0733 L381, L1596–1606, L1626–1636 | adequacy; SF; label; comparison (§3a) | yes |
| M-05 | RI-S0733-40 (L1928) | none | I-S0733-43; V-02 | add | AC3, AC4 | S0733 L1675–1689, L1933 | adequacy; SF; label; comparison (§3a) | yes |
| M-06 | E151 (L2037) | none | I-S0734-27; V-32 | add (edge) | AC3, AC4 | S0733 L869–911; S0734 L1077–1125 | relation protocol (§3) | yes |
| M-07 | E152 (L2041) | none | I-S0735-15; V-32 | add (edge) | AC3, AC4 | S0731 L424–435; S0735 L63–75 | relation protocol | yes |
| M-08 | E153 (L2045) | none | V-23; V-32 | add (edge) | AC4 | frozen §8.195 C1; S0731 L14, L32, L426 | relation protocol | yes |
| M-09 | E154 (L1903) | E095 kept | I-S0734-33 | add (edge) | AC4 | S0733 L1241; S0734 L595 | relation protocol | yes |
| M-10 | E155 (L1869) | none | with M-01 | add (edge) | AC4 | S0731 L118, L124 | relation protocol | yes |
| M-11 | E156 (L1880) | none | with M-02 | add (edge) | AC4 | S0731 L124, L192 | relation protocol | yes |
| M-12 | E157 (L1892) | none | with M-03 | add (edge) | AC4 | S0731 L71; S0733 L40, L915–953 | relation protocol | yes |
| M-13 | E158 (L1893) | none | with M-03 | add (edge) | AC4 | S0731 L71; S0735 L63–75 | relation protocol | yes |
| M-14 | E159 (L1922) | none | with M-04 | add (edge) | AC4 | S0733 L381, L383, L1598 | relation protocol | yes |
| M-15 | E160 (L1933) | none | with M-05 | add (edge) | AC4 | S0733 L1686, L1933 | relation protocol | yes |
| M-16 | E161 (L1934) | none | with M-05 | add (edge) | AC4 | frozen target as cited at F L1934; S0733 L1686 | relation protocol | yes |
| M-17 | E062r2 (L1980) | none | V-17 | add (edge) | AC4 | CON-0156 register row; S0733 L1058–1092 | relation protocol | yes |
| M-18 | E026r1 (L2002) | E026, RI-S0731-14 | V-22; R-040 | repl | AC4 | frozen §8.193 L20, L37, L43; S0731 L323–350 | relation protocol, both edges | yes |
| M-19 | E047r1 (L2012) | E047, RI-S0733-13 | V-25 | repl | AC4 | CON-0217 row; S0733 L576–626 | relation protocol, both | yes |
| M-20 | E055r1 (L1984) | E055, RI-S0733-20 | V-18 | repl | AC4, AC6 | frozen §8.195 C2 (L47) | relation protocol, both; the quoted [Ded] | yes |
| M-21 | E062r1 (L1979) | E062, RI-S0733-26 | V-17 | repl | AC4 | frozen §8.190 C3 (L50); CON-0156 row | relation protocol, both | yes |
| M-22 | E076r1 (L2016) | E076, RI-S0733-38 | V-26 | repl | AC4 | frozen §8.190 C4, §1.1; S0733 L1693–1701 | relation protocol, both | yes |
| M-23 | E091r1 (L1992) | E091 §2.4 part, RI-S0734-9 | V-19 | repl | AC4 | frozen §2.4; S0734 L449–501 | relation protocol, both | yes |
| M-24 | E092r1 (L2020) | E092, RI-S0734-10 | V-27 | repl | AC4 | frozen §8.192 C1; S0734 L537–551 | relation protocol, both | yes |
| M-25 | E094r1 (L1988) | E094, RI-S0734-11 | V-18 | repl | AC4 | frozen §8.195 C2 | relation protocol, both | yes |
| M-26 | E119r1 (L2025) | E119, RI-S0734-27 | V-29 | repl (reason) | AC4 | S0733 L98, L1279–1317; S0734 L1215–1311 | relation protocol, both | yes |
| M-27 | E124r1 (L2006) | E124, RI-S0735-1 | V-22; R-041 | repl | AC4 | frozen §8.193 L20, L37, L43; S0735 L1–15, L212 | relation protocol, both | yes |
| M-28 | E014r1 (R-031, L1975) | E014, RI-S0731-8 | V-16 | narrow | AC4 | frozen §8.189 C4; CON-0237 row | narrowing justified? | yes |
| M-29 | E049r1 (R-032, L1976) | E049, RI-S0733-15 | V-16 | narrow | AC4 | frozen §8.189 C4; CON-0237 row | narrowing justified? | yes |
| M-30 | E091, CON-0241 part removed (R-037, L1994) | E091, RI-S0734-9 | V-19 | narrow | AC4 | CON-0241 row | narrowing justified? | yes |
| M-31 | E050 withdrawn (E050r1, L1973) | E050, RI-S0733-16 | V-15 | withdr | AC4 | CON-0237 row; S0733 L737–779; frozen §8.189 C4, §9.18 L67 | was a genuine relation lost? | yes |
| M-32 | E096 withdrawn (R-038, L1995) | E096, RI-S0734-12 | V-20 | withdr | AC4 | CON-0064 row; S0734 L595–646 | was a genuine relation lost? | yes |
| M-33 | E145 withdrawn (E145r1, L1998) | E145, RI-S0735-12 | V-21 | withdr | AC4 | frozen §8.153 L82, §8.135 L9; S0735 L641–657 | was a genuine relation lost? | yes |
| M-34 | RI-S0731-2r1 (L1951) | RI-S0731-2 own words, assessment | V-08 | rev | AC5 | S0731 L14, L32, L426 | SF; fixes the finding; no new error | yes |
| M-35 | RI-S0731-3r1 (L1955) | RI-S0731-3 assessment | V-09 | rev | AC5 | S0731 L53–71, L191, L408, L443 | SF; fixes the finding | yes |
| M-36 | RI-S0733-3r1 (L2056) | RI-S0733-3 assessment sentence | V-35 | rev | AC6 | S0733 L94–110 | LOG on the [Ded, under that premise] | yes |
| M-37 | RI-S0734-5r1 (L1960) (was "C1") | RI-S0734-5 quotation | V-11 | rev | AC5 | S0734 L296 | quotation exact | yes |
| M-38 | RI-S0734-9r1 (L1964) | RI-S0734-9 claim | V-12 | rev | AC5 | S0734 L449–501 | SF | yes |
| M-39 | RI-S0734-20r1 (L2052) | RI-S0734-20 assessment | V-34 | rev | AC6 | S0734 L933–972 | LOG | yes |
| M-40 | RI-S0734-28r1 (L2060) | RI-S0734-28 assessment | V-36 | rev | AC6 | S0734 L1315–1323 | LOG | yes |
| M-41 | B1r1 (L1914) | S0733 part map B1 (F L377) | V-02 | rev (part map) | AC2 | S0733 L1513–1965, whole | boundary and rationale | yes |
| M-42 | CON-0237 off RI-S0731-8 (R-030) | Concepts field | V-15 | tag | AC4 | CON-0237 row | concept-tag protocol (§3b) | yes |
| M-43 | CON-0237 off RI-S0731-9 (R-106) | Concepts field | V-15 | tag | AC4 | CON-0237 row | concept-tag protocol (§3b) | yes |
| M-44 | CON-0237 off RI-S0733-15 (R-030) | Concepts field | V-15 | tag | AC4 | CON-0237 row | concept-tag protocol (§3b) | yes |
| M-45 | CON-0237 off RI-S0733-16 (R-030) | Concepts field | V-15 | tag | AC4 | CON-0237 row | concept-tag protocol (§3b) | yes |
| M-46 | CON-0241 off RI-S0734-9 (R-037) | Concepts field | V-19 | tag | AC4 | CON-0241 row | concept-tag protocol (§3b) | yes |
| M-47 | CON-0064 off RI-S0734-11 (R-038) | Concepts field | V-20 | tag | AC4 | CON-0064 row | concept-tag protocol (§3b) | yes |
| M-48 | CON-0064 off RI-S0734-12 (R-038) | Concepts field | V-20 | tag | AC4 | CON-0064 row | concept-tag protocol (§3b) | yes |
| M-49 | CON-0001 off RI-S0733-5 (R-053) | Concepts field | V-31 | tag | AC4 | CON-0001 row | concept-tag protocol (§3b) | yes |
| M-50 | CON-0086 off RI-S0734-13 (R-054) | Concepts field | V-31 | tag | AC4 | CON-0086 row | concept-tag protocol (§3b) | yes |
| M-51 | CON-0228 off RI-S0734-24 (R-055) | Concepts field | V-31 | tag | AC4 | CON-0228 row | concept-tag protocol (§3b) | yes |
| M-52 | CON-0109 annotated on RI-S0734-4 (R-056) | Concepts field | V-31 | annot | AC4 | CON-0109, CON-0165 rows | concept-tag protocol (§3b) | yes |
| M-53 | R-016, count to five (L1939) | F L352, F L948 | V-02 | count | AC5 | §4 bundle | V-02 questions 1–6 | yes |
| M-54 | R-105 erratum (L2112) | R-023, R-042 pointers | — | errat | AC7 | F L1949, L2008, L2043, R-059 (F L2043 context) | pointer correct; traceability: the corrected pointer resolves to the line that records E153 | yes |
| M-55 | R-106 erratum (L2113) | R-030 | V-15 | errat | AC4, AC7 | with M-43; R-030 (F L1971) | completes R-030 correctly; the RI-S0731-9 removal is now traceable | yes |
| M-56 | R-025, note withdrawn in RI-S0733-11 (L1957) | RI-S0733-11 assessment note | V-10 | rev (withdrawal of a note) | AC5 | S0733 L548–572 | withdrawal justified | yes |
| M-57 | R-019, premise stated (L1942) | S0735 lineage remark | V-04 | rev | AC8 | S0735 record | premise accurately stated; index-order fact excluded (§2) | yes, **in part** (see exclusions) |
| M-58 | F-T1 line (a) now cites RI-S0731-20 (R-003) | F-T1 (F L1778) | I-S0731-23 | rev (fork) | AC3, AC4 | with M-03 | citation consistent with the entry | yes |
| M-59 | RI-S0733-4 still tagged CON-0064 (not a change) | Concepts field | consistency with M-47/M-48 | — | AC4 | CON-0064 row; RI-S0733-4 | concept-tag protocol (§3b); no presumption of inconsistency | yes |

**Totals [V]:**
- 5 new entries;
- 12 new edges;
- 10 replacements;
- 3 narrowings (the 2 recorded, plus E091's CON-0241 part, which the prior plan grouped with B3);
- 3 withdrawals;
- 9 content revisions (the 8 recorded, plus the R-025 note);
- 10 tag removals and 1 annotation;
- 1 count change;
- 2 errata;
- 1 fork citation;
- 1 consistency question.

That is **59 rows**.

**Explicit exclusions:**
- **M-57, in part.** The fact "first occurrence in index order" is excluded.
  - Reason: it needs the corpus index, which is not on the permitted list, and widening access for one remark is disproportionate.
  - Criteria: it affects no criterion except AC8, under which it stays listed as unresolved.
  - Evidence: R-019 itself marks it "unresolved, until checked against the index".
  - Who accepts the exclusion: **the Principal decides** (the reviewer recommends acceptance with the limitation retained).
  - **Retained limitation:** the corpus index is outside the permitted files, and no wider access is authorised for this single check. The verifier may check whether R-019 accurately states the premise found in S0735; it must not claim to have independently established the index-order fact. That fact remains unresolved, AC8 reports it as unresolved, and the delta verification does not close it.
- **Nothing else is excluded.**

## 3. Protocol for relation edges (M-06 to M-33)

Every relation item receives **two judgements**:
1. Is the new or revised object supported by the source (SF) and by the frozen copy (CMP)?
2. Did the change keep the right type, direction, scope, qualification and destination?

**By change type:**
- **Replacement:** assess both the removed and the replacing edge.
- **Narrowing:** is the narrower scope justified?
- **Withdrawal:** was a genuine relation lost, not merely "was it deleted"?

Tag changes are not edges; they follow §3b.

**On every relation item**, the reviewer instruction's Step 2 check applies:
- a settled home missed or its qualification dropped;
- a home misapplied or a source narrowed.

**"A search miss is not absence":** a search that finds nothing is reported as such, never as evidence that no relation exists.

## 3a. Comparison scope for M-01 to M-05 (the five new entries)

Each new entry is checked for adequacy against its inventory item, source fidelity, its classification and label, and whether it represents the source's argument or meaning. **Comparison is relevant to all five** [I], so it is required:

| Row and entry | Frozen book | Existing register claims | Recorded alternatives or contradictions |
|---|---|---|---|
| M-01: RI-S0731-18 (ideal state = the Knower, against the Knower's perspective) | required: a settled home on the Knower and the ideal state, missed or its qualification dropped | required: RI-S0731-5 and E155 | required: fork F-T1 |
| M-02: RI-S0731-19 (Ω equated with the Knower's perspective) | required, as for M-01 | required: RI-S0731-5, E156, E017 | required: F-T1 |
| M-03: RI-S0731-20 (system = Knower) | required, as for M-01 | required: RI-S0733-22, RI-S0735-2, E157, E158 | required: F-T1 line (a) (M-58) |
| M-04: RI-S0733-39 (Fact and Reason "Newly defined") | required: settled definitions of fact and reason | required: RI-S0733-8, E159 | required: any recorded on RI-S0733-8 |
| M-05: RI-S0733-40 (Truth = correspondence with reality) | required: E161's target, §8.195 C3, and any other settled home on truth | required: RI-S0733-31, E160 | required: any recorded on RI-S0733-31 |

The frozen-book comparison uses `book_search.py` on the frozen copy and the Step 2 home check; a search miss is reported as a miss, not as absence.

**Four levels of "new", kept apart:**
- **new to this trial register:** true of all five by construction (they were absent from the initial state); **this alone is not a contribution**;
- **new relative to the frozen book:** checkable, within the frozen copy and the search's limits;
- **new relative to the examined source set:** checkable against S0731, S0733–S0736 only;
- **potentially novel beyond the KnowledgeOS corpus:** not checkable here. The verifier must not claim it, and must not claim universal or academic originality from this limited delta check.

## 3b. Concept-tag protocol (M-42 to M-52, M-59)

A concept tag assigns an entry to a meaning in the concept register (`BOOK-FROZEN-B/06-theory/CONCEPT-REGISTER.tsv`). For each affected entry the verifier establishes:
1. what the concept-register row means;
2. whether the source claim or the register entry actually expresses that concept;
3. whether the removal (or, for M-52, the annotation) is justified;
4. whether the entry's remaining concept assignments are semantically consistent;
5. whether the register definition and the entry's meaning support the final assignment.

**M-59 specifically:** is RI-S0733-4 keeping CON-0064 consistent with its removal from RI-S0734-11 and RI-S0734-12? Assess each entry's meaning and context independently. **Do not presume inconsistency merely because the tag was removed elsewhere.**

**Outcomes for tag items:** supported assignment · unsupported assignment · justified removal · unjustified removal · inconsistent application · inconclusive evidence.

Every tag row (M-42–M-52, M-59) stays in the matrix.

## 4. V-02 evidence bundle [V] (unchanged in substance from the prior plan §3)

| Element | Exact text and location |
|---|---|
| Source record of S0733 (F L352) | "It differs from Part A in three places (RI-S0733-37, RI-S0733-38)." |
| RI-S0733-37 claim (F L948) | "Part B departs from Part A twice: (i) its revised knowledge … (L1716–1721), and its insight at L1622 … (ii) it presents the Knower lens as a third lens … (L1880–1881, L1911–1917) …" |
| RI-S0733-38 claim (F L964) | "Knowledge ≠ Action: … Action requires **decision** and **will**" (L1693–1701); "Part B only; 'will' is not in Part A" |
| Original part-map row B1 (F L377) | "RI-S0733-37, -38 for its departures; otherwise **no claim** …" |
| V-02 (`VERIFIER-REPORT.md` L226–232) | "… The register is inconsistent with itself." · "Classification: confirmed source-fidelity error in the rationale and the count." |
| R-012 (F L1912) | rationale accepted; B1r1 |
| R-016 (F L1939) | "I disagree that the two are inconsistent. … RI-S0733-37's 'twice' covers its own (i) and (ii), and RI-S0733-38 is the third. … with RI-S0733-39 and RI-S0733-40, Part B departs in five places." · "disagreement open on the inconsistency (both positions kept); count corrected to five." |
| Source passages | S0733 L1513 separator. Part B departures: L1598 and L1628 (Fact and Reason "Newly defined"); L1622 and L1716–1721 (knowledge); L1664–1669 (short definitions); L1686 (Truth); L1693–1701 ("will"); L1854, L1880–1881 and L1911–1917 (the Knower lens). Part A comparators: L381, L921–953, L1227, L1365–1367. |
| Counting rule | [V] none in the schema extract (D1, D2), the package or the commissions |

**[U] The six questions** (the reviewer's, adopted):
1. What does L352 mean in its local context?
2. What does RI-S0733-37's "twice" mean in its local context?
3. Is there a genuine inconsistency, or can both be correct under a defensible counting reading?
4. Is there an identifiable counting rule in the governing schema or commission?
5. Does R-016's count to five resolve the substantive issue?
6. Does an ambiguity remain because L352 and L948 stand under append-only?

**Classification:**
- The categories are: confirmed source-fidelity error · confirmed comparison error · difference of interpretation · insufficient evidence to decide · unresolved disagreement · *none of these fits*, with explicit reasons.
- Both positions are tested.
- **The Principal decides** what the result means for AC5.

## 5. AC1–AC9 evidence coverage

| AC | Affected by the delta? | Rows | Evidence that would close it | Who decides |
|---|---|---|---|---|
| AC1 | no | — | unchanged: attestations and access audit | — |
| AC2 | yes | M-41 | B1r1's boundary and rationale supported against S0733 L1513–1965 | Principal |
| AC3 | yes | M-01–M-07, M-58 | each of the seven items adequately represented, one outcome each | Principal |
| AC4 | yes | M-06–M-33, M-42–M-52, M-55, M-58, M-59; R-040, R-041, R-047 | both judgements on every relation item; withdrawals tested for loss. [U] The GE's §8.196 comparison stays unverified: the verifier does not read §8.196 | Principal |
| AC5 | yes | M-34, M-35, M-37, M-38, M-53, M-56; the V-02 bundle | each content correction supported; V-02's six answers and classification | **The Principal decides** whether AC5 is satisfied |
| AC6 | yes | M-20, M-36, M-39, M-40, and any inferential claim the verifier identifies in M-01–M-59 | premise-to-conclusion analysis, with a step table where multi-step; descriptive statements excluded | Principal |
| AC7 | yes, now; **open / not fully verified** after this delta verification | M-54, M-55 | **What the existing evidence establishes [V]:** the initial state (`0788f3bc9`, 1,853 lines) is a byte-identical prefix of the final state (`dc3360b0d`, 2,117 lines): 264 lines added, 0 deleted. So no initial entry, edge or field was rewritten or deleted in place, and every post-verification change lies in F L1854–L2117. **What it does not establish:** that every appended object is authorised by a revision line; that every change a revision line states is actually recorded; that the pointers between them are right; that the round's closing count is right. **The delta verifier** checks M-54 and M-55 and reports any traceability issue it meets within its commissioned items; it must not declare AC7 satisfied. **Closure:** only by the separate exhaustive audit of §5a, completed and accepted; otherwise AC7 stays open. A future Professor response would need a new prefix check against `dc3360b0d`. | The Principal decides AC7 |
| AC8 | yes, as a listing | M-57 (excluded part) | **The verifier** checks only whether R-019 accurately states the premise found in S0735. It does not establish the index-order fact, is not given the GE's post-run evidence file, and does not assess AC8 as a whole. **The GE** prepares the residual-items listing in its post-run evidence file: every residual route of the package's §10, every open disposition, every item the verifier reports as unchecked, AC7's open status, and the M-57 fact, listed as: the index-order fact remains unresolved. **The Principal** assesses that listing; the Principal decides AC8. No wider verifier access is granted. | Principal |
| AC9 | yes, as a report | — | **Measurement (GE):** from the verifier's tool record (the subagent transcript's event timestamps), by M7.2: consecutive events 300 s or less apart count as active; reported under M7.11 category 3, conceptual verification. Elapsed session duration is reported separately; active time is not inferred from elapsed duration. The verifier is not asked to estimate its time. The method is the trial report's. **Limitation:** timestamps mark messages and tool calls only, so reasoning inside a gap over 300 s is not counted and an idle gap of 300 s or less is; this limitation is stated with the figure. The GE's own active time is reported the same way. Not a pass condition. | — |

## 5a. Proposed separate exhaustive AC7 audit (not commissioned; requires the Principal's explicit approval)

**Scope [R], the smallest defensible:** all 264 appended lines of the final register, F L1854–L2117. The prefix evidence confines every post-verification change to them, so nothing outside needs auditing.

**Method:**
1. **Segmentation (GE, mechanical).** A script, committed before it runs, classifies every appended line: revision line (R-001–R-106), new entry block, new or superseding edge, supersession block (r1, r2), the round's closing line, other. Its output is committed.
2. **Reconciliation table, both directions.** (a) Every appended object → the revision line or lines that authorise it. (b) Every revision line whose disposition records a change → the object or objects it says changed, located; a change recorded only in the revision text itself (tag removals, withdrawals without a replacement edge) is marked as such, since there the revision line is the record.
3. **Pointers.** Every cross-reference between revision lines, and between revision lines and objects, resolves to the line it names (the R-105 kind of error).
4. **Count.** The round's closing line is checked against the table.
5. **Independent review.** A fresh read-only verifier reviews the table against the register, every unmapped, ambiguous or multiply-mapped item in full, and reports untraced changes and misleading revision records. It does not reopen the content checks of §7.

**Output:** AC7 evidence for the Principal. **Not part of the current commission;** it may run with the delta verification or after it, only on the Principal's explicit approval. Without it, AC7 stays open.

## 6. Reviewer-instruction impact assessment (carried from the prior plan §4, unchanged) [V], [I]

**Facts [V]:**
- The agent definition binds, in this order: the commission; `03-methodology/REVIEWER-INSTRUCTIONS.md`; a REVIEWER-NOTE.
- The Stage 1 commission (`caf1fbc67`) permitted only the five sources, and the package's Stage 2 list omitted the instructions file. The verifier said so and did not open it. No compliance is claimed for either stage.

**Possible effect [I]:**
- **Stage 1:** small. The commission set the categories. "Invariants" and "knowledge carried by a table or count" were not asked, and the ~10–15-line ranked format was not used.
- **Stage 2:** material. The check for "a settled home missed or its qualification dropped" was not applied, and that is the class of loss later found against §8.196. Proof-step tables were not produced.
- Homonym reporting and "search miss is not absence" were applied anyway.

**For the delta:** the file is read in full. The commission governs where the two differ. The Step 2 home check, the search-miss rule and the proof-depth rule are stated explicitly (§7). The file holds no §8.196 content.

## 7. Proposed verifier commission (NOT SENT; requires the Principal's separate authorisation)

**Before sending, if authorised, the GE will:**
1. report the working-tree and index state and follow §7b;
2. create the empty working directory `/tmp/claude-1891886374/delta-verifier-8196/`;
3. build and commit the commission package of §7a, through §7b's private index;
4. check that the text to be sent has the committed file's sha256;
5. send exactly that text to a fresh `kos-lane-reviewer` session, and nothing else.

**Model:** Opus, proposed (the agent definition's default; the reviewer recommends it; the Principal confirms). Sonnet would be only **limited model variation within the same model family**, not independent validation; neither choice is independent model-family validation.

**After the run, the GE will:**
- write the report unchanged to `06-theory/manuscript/review/TRIAL-8196/DELTA-VERIFIER-REPORT.md`;
- record its sha256;
- audit the tool record.

> **TRIAL-8196 delta verification: commission**
>
> You are an independent verifier. You did not write the work you check and took no part in TRIAL-8196. This is a **delta verification**: check only the 59 items listed below and the three disagreement checks. Do not repeat the trial, re-read the sources for new claims, or review any other part of the book.
>
> **Read first, in full:** `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`. Where it differs from this commission, **this commission's checks and outcome scale govern**. From it, three rules apply to every relation item:
> - its Step 2 check, "an existing settled home missed or its qualification dropped; home misapplied or source narrowed";
> - "never treat a search miss as absence";
> - proof checking at the depth the claim needs.
>
> **Permitted files.** Let L = `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018`, and S = `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/phase_measure_theory`. You may open only:
> - S0731 `S/20260826-121829_strategic-analysis-bhagavad-gita-as-lens-for-research-questions.md`;
> - S0733 `S/20260826-122156_most-important-discovery-of-the-round.md`;
> - S0734 `S/20260826-122435_remaining-undefined-things-in-the-model.md`;
> - S0735 `S/20260826-123719_cleaner-formulation-for-knowledgeos.md`;
> - S0736 `S/20260826-134120_using-the-gita-differently-from-an-ordinary-research-source.md`;
> - `L/06-theory/manuscript/review/TRIAL-8196/TRIAL-ENTRIES.md` (state `dc3360b0d`);
> - `L/06-theory/manuscript/review/TRIAL-8196/VERIFIER-REPORT.md` (`63997aa88`);
> - `L/06-theory/manuscript/review/TRIAL-8196/INVENTORY.md` (`4ab095ee2`), only for items I-S0731-20, -22, -23, I-S0733-38, -43, I-S0734-27, -33, I-S0735-15;
> - `L/06-theory/manuscript/review/TRIAL-8196/SCHEMA-D1-D2.md`;
> - `L/06-theory/manuscript/review/TRIAL-8196/BOOK-FROZEN-B/` (base `6a8a08ff6`), including `06-theory/CONCEPT-REGISTER.tsv` and the tool `tmp/tools/book_search.py`;
> - the instructions file above.
>
> Open nothing else: not the live book, the trial report, any plan, record, log or `00-access` file, any other corpus file, or git history. Write scratch files only in `/tmp/claude-1891886374/delta-verifier-8196/`. You are read-only: change nothing in the repository.
>
> **Do not:** settle disagreements for the Principal; write theory; reconcile differences; set out to find an error or to defend the Professor. Test both positions.
>
> **Items.** Line numbers are of `TRIAL-ENTRIES.md`. For each item, the type tells you the check:
> - **add:** adequacy against its inventory item, SF, classification and label, and the comparison scope below;
> - **add (edge), repl, narrow, withdr:** the relation protocol below;
> - **rev:** SF; does it fix its finding; does it introduce a new error;
> - **tag or annot:** the concept-tag protocol below;
> - **count:** the V-02 questions;
> - **errat:** is the pointer or completion correct, and is the corrected change now traceable (AC7).
>
> M-01 RI-S0731-18 (L1865) add, I-S0731-20 · M-02 RI-S0731-19 (L1876) add, I-S0731-22 · M-03 RI-S0731-20 (L1887) add, I-S0731-23 · M-04 RI-S0733-39 (L1918) add, I-S0733-38 · M-05 RI-S0733-40 (L1928) add, I-S0733-43 · M-06 E151 (L2037) add (edge), I-S0734-27 · M-07 E152 (L2041) add (edge), I-S0735-15 · M-08 E153 (L2045) add (edge) · M-09 E154 (L1903) add (edge), I-S0734-33 · M-10 E155 (L1869) · M-11 E156 (L1880) · M-12 E157 (L1892) · M-13 E158 (L1893) · M-14 E159 (L1922) · M-15 E160 (L1933) · M-16 E161 (L1934) · M-17 E062r2 (L1980) (M-10–M-17 add (edge)) · M-18 E026r1 (L2002) repl · M-19 E047r1 (L2012) repl · M-20 E055r1 (L1984) repl, with its quoted [Ded] · M-21 E062r1 (L1979) repl · M-22 E076r1 (L2016) repl · M-23 E091r1 (L1992) repl · M-24 E092r1 (L2020) repl · M-25 E094r1 (L1988) repl · M-26 E119r1 (L2025) repl · M-27 E124r1 (L2006) repl · M-28 E014r1 (L1975) narrow · M-29 E049r1 (L1976) narrow · M-30 E091's CON-0241 part removed (L1994) narrow · M-31 E050 withdrawn (L1973) · M-32 E096 withdrawn (L1995) · M-33 E145 withdrawn (L1998) · M-34 RI-S0731-2r1 (L1951) rev · M-35 RI-S0731-3r1 (L1955) rev · M-36 RI-S0733-3r1 (L2056) rev, LOG · M-37 RI-S0734-5r1 (L1960) rev, quotation exact · M-38 RI-S0734-9r1 (L1964) rev · M-39 RI-S0734-20r1 (L2052) rev, LOG · M-40 RI-S0734-28r1 (L2060) rev, LOG · M-41 B1r1 (L1914) rev, the S0733 part map: boundary and rationale against S0733 L1513–1965 read whole · M-42–M-45 CON-0237 removed from RI-S0731-8, RI-S0731-9, RI-S0733-15, RI-S0733-16 (tag) · M-46 CON-0241 removed from RI-S0734-9 (tag) · M-47, M-48 CON-0064 removed from RI-S0734-11, RI-S0734-12 (tag) · M-49 CON-0001 removed from RI-S0733-5 (tag) · M-50 CON-0086 removed from RI-S0734-13 (tag) · M-51 CON-0228 removed from RI-S0734-24 (tag) · M-52 CON-0109 annotated on RI-S0734-4 (annot) · M-53 R-016, count to five (L1939) (count) · M-54 R-105 (L2112) errat · M-55 R-106 (L2113) errat · M-56 R-025, note withdrawn in RI-S0733-11 (L1957) rev · M-57 R-019 (L1942) rev, **only whether the premise found in S0735 is accurately stated**; the index-order fact is out of scope: you have no access to the corpus index, you must not claim to have independently established that fact, and it remains unresolved · M-58 F-T1 line (a) citing RI-S0731-20 rev · M-59 RI-S0733-4 still tagged CON-0064 (not a change): the concept-tag protocol; assess its meaning independently and do not presume inconsistency because the tag was removed elsewhere.
>
> **Comparison scope for M-01–M-05.** For each new entry, compare with (a) the frozen book: is there a settled home it misses or whose qualification it drops; (b) the register's existing claims named in its row of the plan's §3a table (attached); (c) recorded alternatives, contradictions and the fork F-T1 where named. Keep apart: new to this trial register (true of all five, and not by itself a contribution) · new relative to the frozen book · new relative to the examined source set · potentially novel beyond the KnowledgeOS corpus (not checkable here: do not claim it, and claim no universal or academic originality).
>
> **Concept-tag protocol (M-42–M-52, M-59).** For each entry establish: 1 what the concept-register row means; 2 whether the claim or entry expresses that concept; 3 whether the removal or annotation is justified; 4 whether the remaining assignments are semantically consistent; 5 whether the register definition and the entry's meaning support the final assignment. For M-59, judge RI-S0733-4 on its own meaning; do not presume inconsistency. The result for a tag item is one of: supported assignment · unsupported assignment · justified removal · unjustified removal · inconsistent application · inconclusive evidence.
>
> **Relation protocol (edges only).** Give two judgements for each relation item:
> 1. Is the new or revised object supported by the source (SF) and by the frozen copy (CMP)?
> 2. Did the change keep the right type, direction, scope, qualification and destination?
>
> By change type:
> - **Replacement:** assess both the removed and the new edge.
> - **Narrowing:** is the narrower scope justified?
> - **Withdrawal:** was a genuine relation lost?
>
> Apply the Step 2 home check to each.
>
> **V-02.** Use the evidence bundle at the end of this commission. Answer separately:
> 1. What does L352 mean in its local context?
> 2. What does RI-S0733-37's "twice" (L948) mean in its local context?
> 3. Is there a genuine inconsistency, or can both be correct under a defensible counting reading?
> 4. Is there an identifiable counting rule in the schema or the commissions?
> 5. Does R-016's count to five resolve the substantive issue?
> 6. Does an ambiguity remain because L352 and L948 stand under append-only?
>
> Then classify the matter as one of: confirmed source-fidelity error · confirmed comparison error · difference of interpretation · insufficient evidence to decide · unresolved disagreement · or say that none of these fits, with your reasons. State the counting reading you use. Do not choose the nearest category without saying why.
>
> **Deductions (AC6).** In M-01–M-59, identify every genuinely inferential claim that was introduced or materially changed; M-20, M-36, M-39 and M-40 at least. Distinguish it from:
> - a direct source statement;
> - an interpretation;
> - a comparison;
> - a relation label;
> - a recommendation.
>
> For each deduction give a premise-to-conclusion analysis, with a step table where it has several steps. Do not turn descriptive statements into proof exercises.
>
> **The three disagreement checks, each a separate finding and narrowly scoped:**
> - **R-040:** frozen §8.193, lines 20, 37 and 43. Is S0720's witness in §8.193 Ω only, or also a Knower-witness of the knowledge state?
> - **R-041:** the same lines, for E124r1.
> - **R-047:** frozen `08.155` line 1. Does the heading line contain "three things in D"?
>
> Read only those lines and what is needed to understand them.
>
> **Outcomes and findings.** For each check, state its object, evidence, scope, result and limitations. Tag items use the tag outcomes above; any other result is one of: supported within the stated scope · unsupported by the presented evidence · reasoning or derivation invalid · contradicted by identified evidence · inconclusive · partially verified.
> - Number findings DV-01, DV-02, ….
> - If the volume exceeds what you can check with care, say so and list exactly which items you did not check. Never sample silently.
>
> **Disclosure.** End your reply with:
> - counts by item type and outcome;
> - one line on independence: process independence, not model independence;
> - every file opened and every command and search run;
> - **every blocked access attempt and any unexpected access**;
> - any reliance on material outside the permitted list.
>
> **AC7.** Report any traceability issue you meet within these items: an object with no revision line, a revision line whose change you cannot find, a pointer to the wrong line. You must not declare AC7 satisfied: your scope cannot establish it.
>
> **AC8.** You are not given the GE's residual-items listing. Do not assess AC8 as a whole.
>
> **Time.** Do not estimate your time. The GE measures it from the tool record.
>
> **Return.** Begin your reply with "# DELTA-VERIFIER-REPORT". The GE writes it unchanged to file and records its sha256.
>
> **Attachments.** A1, the V-02 evidence table, and A2, the comparison table for M-01–M-05, follow this commission in the same text, verbatim. Nothing else is attached.

## 7a. Commission package manifest (built only after authorisation)

**One sent file** is the whole package: `00-access/trials/TRIAL-8196/COMMISSION-DELTA-VERIFIER-SENT.md`. It contains, in order:
1. **the commission:** the §7 block of R3, with the quotation markers removed and every "…" replaced by the full path;
2. **A1:** the V-02 evidence table, §4 of R3, verbatim, headed "A1 (from R3 `<commit>` §4)";
3. **A2:** the comparison table, §3a of R3, verbatim, headed "A2 (from R3 `<commit>` §3a)".

**The manifest** `00-access/trials/TRIAL-8196/COMMISSION-DELTA-VERIFIER-MANIFEST.md`, committed in the same commit, records:

| Item | Recorded |
|---|---|
| Sent file | path; sha256 of its bytes |
| Commission part | source: R3 commit, §7; sha256 of the part |
| A1 | source: R3 commit, §4; sha256 of the part |
| A2 | source: R3 commit, §3a; sha256 of the part |
| Commit | the commit that records both files |
| Permitted files | each with its version as named in the commission (they are opened by the verifier, not attached) |

**Before sending,** the GE computes the sha256 of the exact prompt text and compares it with `git show <commit>:<sent file> | sha256sum`; any difference stops the send. The verifier receives that text and nothing else. A text-only record is never claimed to hold anything it does not contain.

## 7b. Operational safeguards (apply at execution; nothing is committed under them now)

The repository is shared: other sessions have staged and unstaged changes. On 2026-12-08 two of the GE's session-log commits used `git commit -- <path>`, which takes the working-tree file, and so committed 57 lines of other sessions; the GE restored the file (`eab9dc13a`) and has since committed through a private index (`dc9da32cc`). For every commit at execution:
1. **Inspect and report:** `git status --porcelain` and `git diff --cached --name-only`, before and after.
2. **Private index:** `GIT_INDEX_FILE=<scratch>/idx git read-tree HEAD`; `git update-index --add --cacheinfo` for exactly the intended paths, from blobs written with `git hash-object -w`; `git write-tree`; `git commit-tree -p <old HEAD>`; `git update-ref HEAD <new> <old>`, which refuses if HEAD has moved.
3. **Never** `git commit -- <path>` on a file other sessions also write, and never a plain `git commit` while the shared index holds others' staged changes.
4. **Verify:** `git show --stat` lists only the intended paths; `git show <commit>:<path> | sha256sum` matches the manifest.
5. **Tidy:** `git reset -q -- <path>` for any shared path, so the shared index matches HEAD for it.
6. **Stop** and report if unrelated changes could be captured or disturbed, or if `update-ref` refuses.

## 7c. Confidentiality (recorded factually)

**[V] Facts:**
- R1 and R2 contain short quotations from S0733 (in the V-02 evidence) and wording from the trial register.
- The Principal Reviewer's reviews of R1 and R2 quote and cite those plans as attachments, so their text reached that external conversation.
- The lane's standing rule given to the GE: "Nothing from the corpus or the book goes to an outside service." The GE first raised this after R2 (session line `dc9da32cc`).
- The GE makes no claim about the extent or consequences of that sharing.

**[U]** The GE knows no lane information-handling procedure beyond the standing rule. How to handle the earlier sharing is the Principal's decision.

**For the external review of R3:** `03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN-R3-REDACTED.md`, in the same commit as R3. It keeps the structure, the IDs, the line references, the protocols, the criteria and the commission's checks. It withholds quotations and paraphrases of source, register and book content, marking each place. Its check confirms mechanically that it shares no run of six words with the five sources or the register. The unredacted R3 is the authoritative plan; the local verifier's permitted access is unchanged.

## 8. Independence and access controls

**Kept:**
- a fresh verifier session, read-only;
- its own working directory, outside the GE's scratch folder, shared with no other session;
- a strict list of permitted files;
- the original inventory and findings unchanged;
- the report saved unchanged and fingerprinted (sha256);
- the verifier's own access disclosure, plus the GE's audit of the tool record afterwards.

**Not provided [V]:** technical isolation.
- The verifier shares the file system and permission layer with the GE and other sessions.
- The working directory is a **procedural separation, not technical isolation**.
- The permission layer did deny two of the Professor's attempts in the trial, which is the only technical boundary available.
- There is no model-family independence; see §7 on Sonnet.

## 9. Decisions reserved for the Principal

1. Authorise the delta verification on this plan (R3), or return it.
2. Confirm the M-57 exclusion with its retained limitation (the reviewer recommends acceptance).
3. Confirm the verifier's model: Opus is proposed (the reviewer recommends it); Sonnet would be limited model variation within the same model family.
4. Confirm the new-file approach (the reviewer recommends it): R1 and the first plan stay unchanged.
5. After the run:
   - whether any delta finding needs a Professor response, which needs separate approval;
   - whether AC5 is satisfied;
   - AC7 (open unless the §5a audit is completed and accepted) and AC8 (on the GE's listing);
   - the Stage B decision on the trial.
6. Whether to commission the exhaustive AC7 audit of §5a, and whether with or after the delta verification.
7. How to handle the earlier external sharing (§7c), and whether the redacted copy is the one to use for external review.

**Stop.** Nothing has been sent, created or run.
- The trial entries, report, inventory, findings, the first plan, R1 and R2 are unchanged.
- No AC7 audit has been run.
- The working directory is not created; the commission is not committed as sent, and is NOT SENT.
- No criterion or outcome is declared, and the register has no authority.
- No Rulebook, canonical theory or retrieval system has been changed.
- The hold on S0755–S0786 stands, and S0787 is closed.

## 10. Correction log of R2 against R1 `214a452f8` (carried from R2 unchanged)

| # | Where | Change | Reason |
|---|---|---|---|
| C-01 | title, header, baselines | revision 2; R1 added as an unchanged baseline | new file; R1 preserved |
| C-02 | §0 (new) | analysis of the R1 assessment, agreements and qualifications | instruction §9 |
| C-03 | §1 heading | marked as carried from R1 unchanged | traceability |
| C-04 | matrix M-01–M-05 | method adds "label; comparison (§3a)" (M-04 and M-05 also gain "label") | R1-03 |
| C-05 | matrix M-42–M-52 | method now "concept-tag protocol (§3b)" | R1-02 |
| C-06 | matrix M-54 | evidence and method state the AC7 traceability check; criterion stays AC7 | R1-01 |
| C-07 | matrix M-55 | criterion AC4 → AC4, AC7; traceability of the RI-S0731-9 removal | R1-01 (found while resolving it) |
| C-08 | matrix M-57 | method names the excluded fact | R1-04 |
| C-09 | matrix M-59 | method: concept-tag protocol; no presumption of inconsistency | R1-02 |
| C-10 | §2 exclusions | retained limitation stated in full | R1-04 |
| C-11 | §3 | renamed to relation edges (M-06–M-33); the tag bullet replaced by a pointer to §3b | R1-02 |
| C-12 | §3a (new) | comparison scope for M-01–M-05 and the four levels of "new" | R1-03 |
| C-13 | §3b (new) | concept-tag protocol and its six outcomes | R1-02 |
| C-14 | §5 AC7 row | "only if a Professor response" → affected now; evidence, closure rule, limit, future response | R1-01 |
| C-15 | §5 AC8 row | M-57 fact unresolved and not closed by the delta | R1-04 |
| C-16 | §7 model line | Opus proposed, reviewer's recommendation, Principal confirms | reviewer's table |
| C-17 | §7 commission | add, tag and errat check rules; M-57 and M-59 item texts; comparison scope and concept-tag protocol paragraphs; tag outcomes; bundle now cites R2 and the §3a table | R1-01 to R1-04 |
| C-18 | §9 | decisions restated as confirmations of the reviewer's recommendations | §0 qualification 1 |
| C-19 | §9 stop | R1 named as unchanged; working directory and commission state | instruction §8 |
| C-20 | §10 (new) | this log | instruction §7 item 8 |

**Unchanged from R1:** all 59 matrix rows and their order; the permitted files and versions; the two-judgement relation protocol with its replacement, narrowing and withdrawal checks; the settled-home check; the search-miss rule; the V-02 bundle, six questions and "none of these fits"; the AC6 analysis; R-040, R-041 and R-047; the access and blocked-access disclosure; the fresh read-only session; the separate working directory; the report preservation and sha256; procedural separation, not technical isolation; §6.

## 11. Correction log of R3 against R2 `821adfe43`

| # | Where | Change | Reason |
|---|---|---|---|
| D-01 | title, header, baselines | revision 3; R2 named as predecessor and as an unchanged baseline | new file; R2 preserved |
| D-02 | §0 (new) | analysis of the R2 assessment, agreements and qualifications | instruction §8 |
| D-03 | §0a heading | R2's §0 carried; its AC7 qualification marked superseded | traceability |
| D-04 | §5 AC7 row | open / not fully verified; what the evidence establishes and does not; verifier must not declare it; closure only by §5a | AC7 instruction (§1) |
| D-05 | §5a (new) | proposed exhaustive AC7 audit over all 264 appended lines, not commissioned | AC7 instruction (§1); §0 disagreement 1 |
| D-06 | §5 AC8 row | responsibility split: verifier, GE, Principal | instruction §3 |
| D-07 | §5 AC9 row | measurement by the GE from the tool record, M7.2, limitation stated | instruction §4 |
| D-08 | §7 pre-send steps | state report, §7a package, §7b procedure, byte check | instructions §2, §6 |
| D-09 | §7 commission | AC7, AC8 and time paragraphs; attachments paragraph replaces the R2 bundle line | instructions §1–§4 |
| D-10 | §7a (new) | package manifest | instruction §2 |
| D-11 | §7b (new) | operational safeguards | instruction §6 |
| D-12 | §7c (new) | confidentiality facts; redacted copy | instruction §7 |
| D-13 | §9 | R3 named; AC7, AC8, the §5a audit and the sharing question added | instruction §8 |
| D-14 | §9 stop | R2 named as unchanged; no AC7 audit run | instruction §6 |
| D-15 | §10 heading | marked as R2's log, carried | traceability |
| D-16 | §11 (new) | this log | instruction §8 |
| D-17 | new file | `TRIAL-8196-DELTA-VERIFICATION-PLAN-R3-REDACTED.md` | instruction §7 |

**Unchanged from R2:** all 59 matrix rows, byte for byte, and their order; §1–§4 apart from the headings named above; the relation-edge and concept-tag protocols; the M-01–M-05 comparison requirements; the V-02 bundle, six questions and "none of these fits"; the M-57 exclusion and its limitation; R-040, R-041 and R-047; the permitted files and the read-only restrictions; the disclosure of files, commands, searches, blocked and unexpected access and outside reliance; the fresh session, procedural separation, report preservation and sha256; §6 and §8.
