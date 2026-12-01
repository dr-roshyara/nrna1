C163 REVIEW REPORT

(One reply. It begins here and ends at the end of this message.)

**Starting-context disclosure (D-T1).**
- Instruction files: the global CLAUDE.md (SDK notes), the project CLAUDE.md (PublicDigit platform) and the project `.claude/CLAUDE.md` (engineering process). I did not use them.
- The git status snapshot and the recent commit subjects, including `b061b31f1` "window C163 draft (S0602), committed before step 1". I did not use them beyond knowing that a draft existed.
- The reviewer role prompt, the step-1 commission and the coordinator's step-2 message: used, as the brief's carriers.
- MCP, attribution and environment text: not used.
- I re-read my saved inventory first.
- Independence here is process independence, not personal independence.

## Findings

Rate: 17 findings over 412 lines, which is 41.3 per 1,000 lines.

| W-nn | Sev | R/N | §10 class | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|---|
| W-01 | high | N | missed home | C1 (C-K1 three-way; KCON-010/011/014) | The ledger logs DOC-10, `20260819-204431-kos-ddd-architecture-review-v3`, as "scanned — empty" (S0602 L105). That file is S0149 (§8.21 references, L211). The book read S0149 as making the knowledge product the core aggregate, which is corpus evidence for the R_K topic (§8.21 C13 L150; THEORY-MAP L441). S0162 is "a verification verdict on the DDD model of S0149" (§8.23 L8). So KCON-010's "first appearance" at 205757 (L312), its "challenged in the same document" (L239, L312) and DOC-10 "empty" are contradicted by the book's own readings. The ledger repeats the skim error the book itself made and corrected at §8.21 (W-07 there). C-K1's position B (L353) belongs to R_K, not only to rival definitions (§8.149 C3). KCON-011, PS-1 (L326–329) and KCON-014 (L157–160) get no claim at all. | Add a C1 bullet: KnowledgeProduct originates in S0149 (§8.21 C13); DOC-10 "empty", KCON-010's first appearance and "same document" are source defects shown by the book. Map position B to the R_K direction topic (map L441). Map KCON-014 as an estate definition with no counterpart (R_K). Map PS-1 against the preservation unit (§8.139 C2, to be read before citing). Name R_K in .4. | 08.00 L172; THEORY-MAP L331 |
| W-02 | high | N | home misapplied or source narrowed | C3; .1 item 2; .6 bullet 3; title | (a) "'same inspection' does not hold" is inferred from three documents on two days. Different documents can restate one inspection; the book counts relays as one (§8.31 C3; §8.22 L7, where S0152 "restates its own inputs"). (b) KCON-018's G-4 ("emits CONFLICT DETECTED, never INDEPENDENCE = TRUE", S0602 L291–292) is the wording §8.06 C3 reads from S0164 L384–401 (CON-0127). A shared upstream record is therefore likely for it, not excluded. (c) The dates are filename stamps. The ledger rates its own timestamps "medium" (L48–50), and the book does not order by filename times (§8.23 C10; §8.27 C7; §8.24 L9). (d) S0599 L21 is hedged ("appear", "If so", §8.156 C1 L32), but .6 refutes the outright form. | C3: "The ledger's register places the three in three documents on two days, by filename stamps of medium confidence. 'Same day' is not shown for S0168. Dates do not decide 'same inspection': G-4 restates S0164's wording (§8.06 C3). Independence not shown." Delete .6 bullet 3, or restate it as "that the register's dates fit S0599's 'same day' for all three". Weaken .1 item 2 and the title to match. | 08.00 L172; THEORY-MAP L331 |
| W-03 | high | N | dropped qualifier | C1 "Two senses of UNKNOWN"; .1 item 3; title, index, map | Applicability is held at §2.8 (agreed). The "claim" sense has no counterpart: Q1's scope is "not the truth of k's content" (§8.32 C6), and D validates admissibility, not truth (§8.137). Where CE* is nearest, §8.31 C2 keeps "UNKNOWN ≠ FALSE" only for undecided structure, and "nothing recorded gives F" by decision. So v1.1's "unknown ≠ absent ≠ false" is collapsed for "absent". In .1 item 3, "the book does the same" carries no qualifier. | "Agreed in form for applicability kept apart from an answer value. The claim sense has no counterpart in D. CE*'s U keeps unknown ≠ false only for undecided structure; absent gives F by decision (§8.31 C2)." Carry this into .1 item 3, the title, the index and the map. | 08.00 L172; THEORY-MAP L331 |
| W-04 | normal | N | home misapplied or source narrowed | C1 "Rules": supersession "a divergence from D" | §2.2 L9–25 already holds the same eight dimensions, supersession among them, "not yet formalized" (L49). D's σ = none is defect 5: supersession is "not admitted … until its clause is defined" (§9.13 L52, L85), and the book marks it as a gap (§8.31 C6 L125). | "Agreed with §2.2's rule dimensions. No counterpart in D yet, a recorded gap (defect 5)." | 08.00 L172; THEORY-MAP L331 |
| W-05 | normal | N | missed home | .2 matrix (L248); .5 matrix line | The intersection {Evidence, Provenance} and the ChangeSet and Rule Port rows are settled at §8.155 C2 (two lists of one line; .6, "That {Evidence, Provenance} is evidence for kernel membership … does not hold"). §8.31 C6, cited at .5, reads S0201's candidates, not these. | Cite §8.155 C2, as settled. Keep §8.31 C6 only "in form". | — |
| W-06 | normal | N | missed home | C1/C3: content of KCON-013, 017 and 018 | KCON-013 is §8.24 C10, mapped there to §8.06 C3. G-4 is §8.06 C3's source sentence. §8.22, the book's reading of S0152, holds no G-4 (my searches for "manufactur", "CONFLICT DETECTED" and "G-4" found nothing). So WINDOW-NOTES' "every register row has a home in the book's reading of its first source" fails for KCON-018. KCON-017: §8.27 C5 quotes S0183 L163 first, then S0186. The ledger attributes it to DOC-15, which is S0187 and shares the "2032" stamp with S0186. §8.28 records no such line from S0187. | Add: KCON-013 and KCON-018 agree with §8.06 C3 (CON-0127, VALIDATED within R ⊆ F). KCON-017's attribution to S0187 is not shown; it may be S0186's or S0183's line. | — |
| W-07 | normal | N | home misapplied or source narrowed | C2, "The ambiguous scope" | T8-04 concerns an incumbent's behaviour filling an open specification choice; it is resolved and applied at §8.22 C7. The ledger's case is an act whose wording admits two readings, and it acted on a default (the intersection) pending confirmation, which is not "stays U". A TODO row is cited as the home (§4: sections cite sections). | Re-home to the C23 rule (the authority's words first, every gloss labelled; §8.25 C6; §8.27 C1), "in form", with the default noted. Or cite §8.22 C7, "in form only". | — |
| W-08 | normal | N | missed home | C2, timestamps | §8.27 C7 (filesystem mtime, never a filename), §8.23 C10 and §8.24 L9 (a file time of "medium confidence") are not cited. C3 relies on filename dates without them (see W-02). | Cite the three homes in C2 and carry the qualifier into C3. | — |
| W-09 | normal | N | other (contribution unassessed) | C1: "KCON-023 and KCON-024 … not assessed here beyond §8.32" | §8.32, read whole, holds neither the eight primitives nor "the kernel protects the rules; mathematics describes the behavior". KCON-024 is a kernel member list from S0205, so .4's "T0-03b receives nothing new (the matrix restates S0187 and S0191)" is false for it. | Record KCON-024 as input to T0-03b. Record KCON-023, with its "~4 days" lineage claim, in TODO as unhomed (§2 step 1b), or home it. | — |
| W-10 | normal | N | missed home | C1 C-K2; .2 model state | C-K2's chain A is S0189's. Its direct home is §8.28 C5: S0189's two loop orders, "not settled". The model-change candidate "Observation ≠ Evidence may require a SPLIT" (L408) appears nowhere in .2 or the claims. The book holds an observation as one kind of evidence entry (§9.10 O2, as at §8.155 C3 L51), so the candidate diverges from D in form. | Cite §8.28 C5 for C-K2. Add the split candidate, with its divergence from §9.10 O2. | — |
| W-11 | normal | R | other (fidelity) | .1 item 1; C1 "The documents"; WINDOW-NOTES | ".1: Every document it extracts is one the book read earlier" contradicts C1's own exception (DOC-13 and DOC-14 are not on the allowed list). C1's "every extracted document … earlier in index order" maps 12 S-IDs. DOC-8 (`20260819-104823`, S0165 per §8.24 L149), DOC-10 (S0149, W-01) and DOC-3, 4, 7, 9, 18 and 19 are not mapped. "DOC-15 S0187 and S0191": S0191 is the matrix's list B, not DOC-15. | Restate .1 item 1 with the exception. List the unmapped documents, or scope the claim to those named. | 08.00 L172 |
| W-12 | normal | R | overstated lineage | THEORY-MAP L331; index row | The map's "(one voice with Sessions 1–2)" is stated nowhere in the section. §8.155's Across holds that each session is one voice and that Session 2 reads Session 1. The index says "its register (KCON-006–025)", while the section covers KCON-001 to 025 (001–005 via §8.153 C3). | "(Session 1's voice; Session 2 reads it)". Align the KCON range. | THEORY-MAP L331; 08.00 L172 |
| W-13 | normal | N | overstated lineage | C1 "Arrivals" | "The rejection set's precedence of one day **is** the undeclared-descent case": this asserts descent. §8.156 C1 says undeclared descent *reads as* independent arrival; whether v1.1 descends from S0187 is not shown. | "May be the undeclared-descent case [Int]; not shown independent." | — |
| W-14 | normal | N | missed home (verdict dropped) | C1 determinism; .6 | C-K3's "the project's own commissioned evidence base contradicts the project's own definition" (L385) is mapped to §8.156 C2, but that home's verdict is not carried: "That the A/B determinism pair is a logical contradiction" does not hold (§8.156.6). | Add to .6: C-K3 as a contradiction (L376–388), by §8.156 C2. | — |
| W-15 | normal | N | missed home | C1, "adds no new evidence" | A synthesis of corpus files is one source with its inputs, and what it adds of its own is a separate, unsupported source (§8.25 C7). That is the direct home for the ledger and its ⟦I⟧ additions. | Cite §8.25 C7 beside §8.153 C3. | — |
| W-16 | normal | N | other (W10 record) | W10-DEPENDENCY | T8-05 is reached but not listed: the matrix row "R-CONFLICT as domain invariant" (S0160, L242) touches its item (1). It is a partial hit and closes nothing. The R_K direction topic is reached (W-01) and not listed. No item listed as independent constrains the draft. | Annotate the W10 record at settlement, as C162 did. | — |
| W-17 | normal | R | other (X-2 rows) | C162 settlement rows | (1) Rows W-02 and W-04 cite "§8.155 C2 L47", which is a blank line; the phrase is at L45. (2) Row W-03 gives "S0202 L501–505 … 'No universal winner exists.'", but the phrase is at S0202 L506. §8.156 C2 L39 cites L501–505, and .1 item 3 cites "L499–505", for which there is no row. (3) Rows W-01 (§8.06 C4 L68: "Under dependence the joint ratio is not bounded by these two") and W-02 (§8.06 C3, where "refutes" is CON-0127's gloss, not L55–57) put paraphrases in quotation marks as "the phrase read there". In substance, all 19 rows are consistent. | Correct the line references (L45; L506) and mark paraphrases as paraphrases. | §8.156 L11, L39 |

**Counts.**
- Severity: 3 high, 14 normal.
- R/N: R 3 (W-11, W-12, W-17), N 14.
- Role-tag findings: 0.
- By §10 class: missed home 7; home misapplied or source narrowed 3; dropped qualifier 1; overstated lineage 2; other 4.

## Verdicts

- **C1: PROVISIONAL.** "No new line of evidence" and "not shown independent" hold. The UNKNOWN agreement is overstated (W-03), supersession is misframed (W-04), and the KnowledgeProduct lineage and the R_K topic are missed (W-01).
- **C2: PROVISIONAL.** The front-matter, status and `_misc` items hold. The timestamp [Int] holds but is under-homed (W-08). T8-04 is misapplied (W-07).
- **C3: INVALID as stated.** "'Same inspection' does not hold" is a demonstrated defect: dates cannot decide it, and KCON-018's wording is §8.06 C3's S0164 line (W-02). The restated form in W-02 would be PROVISIONAL. "Independence not shown" holds.
- **C3's pointer.** It stays within W9: §8.156 is not edited, and the C162 settlement's R3 agrees. Its content must be weakened as in W-02.

## Checked and consistent

**X-2.** Each correction in §8.156 v2 matches its row. W-01: copy case, LR 0.444, recomputed (0.667 / 1.5). W-02: the brief-foregrounding reversal. W-03: the senses list. W-05, W-06, W-08, W-10, W-11 and W-14 checked at the cited lines. I found no citation edit without a row except .1 item 3's "L499–505" (W-17).

**Citations of §8.156 as settled.**
- L33 (§8.156 C1, undeclared descent agreed with §8.06 C3): holds.
- L37 (§8.156 C2 homes): holds, but its verdict is not carried (W-14).
- L49 ("not shown independent"; S0599 L29 states more than its evidence): holds.

**Book homes.** These say what §8.157 claims for them, in their own words:
- §8.28 (S0187, S0189, S0191);
- §8.23 C7 (S0162's criterion, L82);
- §8.24 (S0167 is `_misc/…224159`; S0168 is dated 08-19);
- §8.25 C5;
- §8.32 C5 (KCON-025);
- §8.27 C5;
- §8.32 C2;
- §8.31 L14;
- §8.155 C2 and C3;
- §8.153 C3;
- §8.154 C1;
- §8.149 C3;
- §8.152 C2;
- §8.137 C3;
- §1.6;
- §2.8 L52–56.

Exceptions are listed in the table. The S-ID mapping S0361, S0459, S0510 for KCON-012 is not named in its cited homes (§8.23 L82; §8.154 C1). It rests on the Professor's allowed-list lookup, which I did not repeat.

**Reconstruction (8.157.2).** It is faithful and uses no book homes. Its slip arithmetic is right (24 = 19 extracted + 5 excluded), and that corrects my inventory item 15. Omissions: the Observation ≠ Evidence candidate (W-10) and the content of the model-change list.

**Qualifier check, Part B.** Index row and map line checked by hand first.
- Inside the qualifier: all qualifiers in the index row, apart from the range noted in W-12; all of the map line except "one voice with Sessions 1–2" (W-12).
- Outside the qualifier:
  - C1 "is the undeclared-descent case" (W-13);
  - C1 "every extracted document…" (W-11);
  - C3 "'same inspection' does not hold" (W-02);
  - .1 item 2 (no "in part");
  - .1 item 3 (no "in form").
- All other agreement, existence and scope sentences of C1 to C3 are inside their qualifiers.
- Tool flags:
  - The current H C2 "only" is a false alarm: "only" sits inside the ledger's own principle.
  - The hand fix of the earlier four flags (H C3 "only", H C3 "not shown", R C3 index) was right on its face; I could not see the earlier text.
  - The tool found 0 of my 5 hand-found drops.

**Other checks.**
- R2: all 22 tier-D terms are ordinary words or join artefacts ("arrivalstranslation", "provenanceby"); none needs a definition. "Inspection" in C3 is load-bearing and undefined (see W-02).
- Quotes in house form, spot-checked against S0602 (L5, L126, L186, L216, L227, L251, L268, L337, L406): accurate.
- Administration: STAGE-EVENTS shows the draft committed before step 1, and the gate of 6 of 25 (S0597–S0602) is consistent.
- Item 3 (ii), T9-26 and D-05: nothing in §8.157 depends on or contradicts them.
- Project-rule influence: none seen.

## Coverage against my inventory

| # | Item | State |
|---|---|---|
| 1 | C-K1 | covered in C1; position B distorted (W-01) |
| 2 | KCON-012 | covered |
| 3 | KCON-010/011 | missing (W-01) |
| 4 | KCON-015/016 and C-K3 | covered; C-K3 verdict missing (W-14) |
| 5 | matrix and list B's intersection | intersection home missing (W-05); §8.155 C2 (S0593 L35) shows Evidence in B, which resolves my doubt |
| 6 | VC-1 | covered; claim sense distorted (W-03) |
| 7 | Rule | covered; supersession distorted (W-04) |
| 8 | KCON-013/018 | dates only; content missing (W-06) |
| 9 | KCON-017 | covered; attribution not checked (W-06) |
| 10 | C-K2 | covered; home missed (W-10) |
| 11 | KCON-014 against v1.1 §4 | missing (W-01) |
| 12 | KCON-019–025 | covered except 023/024 (W-09) |
| 13 | metadata and method | covered |
| 14 | smaller claims | justifiably covered by the section-level homes |
| 15 | slips | covered |

## Summary

§8.157 is right that the ledger adds no independent evidence and that its "independent arrivals" are not shown. Three conclusions overreach:
- C3's dating argument against S0599 ignores that KCON-018's sentence is §8.06 C3's S0164 line, and it uses medium-confidence filename stamps.
- The UNKNOWN agreement claims a claim-level counterpart that D lacks.
- The book's own reading of S0149 shows that the ledger mislabels the origin of KnowledgeProduct; the draft misses this, together with the R_K topic.

The largest risk is C3 being carried as a pointer into §8.156's settlement.

## Limits

- I opened S0599 only at L61, the line its X-2 row names; L21 is read through §8.156.
- I did not grep the allowed list for DOC-3, 4, 7, 9, 13, 14, 18 or 19, so they are unverified.
- I did not read §8.139 C2 or §8.17.
- No tools were run on a scratch copy.

## Files opened

Under `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless the path says otherwise:
- `06-theory/manuscript/review/C163-S0602/BRIEF-W1-STEP2.md`
- `…/C163-S0602/STEP1-INVENTORY-W1.md`
- `…/C163-S0602/W10-DEPENDENCY.md`
- `…/C163-S0602/WINDOW-NOTES.md`
- `…/C163-S0602/STAGE-EVENTS.tsv`
- `…/C163-S0602/CHECK-REPORT.md`
- `03-methodology/RULEBOOK-v1.5.md`
- `06-theory/manuscript/review/C162-S0597-S0601/SETTLEMENT.md`
- `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`, by grep
- Chapter 8 sections:
  - 08.157 and 08.156, whole
  - 08.31, 08.32, 08.27, 08.28, whole
  - 08.24, whole
  - 08.155 L14–91
  - 08.153 L14–92
  - 08.154 L19–20 and L40–50
  - 08.06 L32–72
  - 08.23 L1–20 and L80–84
  - 08.25 L1–30 and L60–95
  - 08.21 L138–170
  - 08.22, 08.137, 08.149, 08.152 by grep
  - 08.16 L87
  - 08.00-index.md, rows
  - TODO.md
- 01.06, L1–20
- 02.02, whole
- 02.08, L1–60
- 09.13, L50–53 and L84–86
- `06-theory/THEORY-MAP.md`: grep and L430–445
- `06-theory/CONCEPT-REGISTER.tsv`: four rows
- `06-theory/RESEARCH-PURPOSE.md`: L49
- Earlier, in step 1: REVIEWER-INSTRUCTIONS.md and the brief for step 1
- Corpus:
  - S0602, read whole in step 1
  - S0599 L61; S0598 L19, L33; S0600 L11, L39–40, L62; S0601 L25
  - S0202 L10–11, L37, L436–452, L494–510, L620–626, L1047–1050
- `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`: one fixed-string grep

## Commands and searches

All read-only:
- `wc -l` on the files above.
- `grep -n` for the §8.156 and §8.157 rows in 08.00-index.md and THEORY-MAP.md.
- `grep` of index rows for the cited sections, and of the 01, 02 and 09 indexes.
- Fixed-pattern greps of the reference tables in §8.21–§8.32 for S-ID paths.
- `cat -n` / `sed -n` on the line ranges listed.
- `grep` in §8.21, §8.22, §8.25, §8.153 and §8.154 for KnowledgeProduct, front matter, manufacture, CONFLICT DETECTED, G-4 and preservation unit.
- `grep` of THEORY-MAP, the index and the register for 110248, 111730, 113243, S0361, S0459, S0510, R_K, D-05, T9-26 and item 3 (ii).
- `awk` on CONCEPT-REGISTER.tsv for the status of CON-0125, 0127, 0128 and 0229.
- One `grep -F` of CORPUS-ALLOWED.tsv for the S0602 path and the X-2 source paths (S0598, S0599, S0600, S0601, S0202).
- `sed -n` on those corpus files at the lines named.

No globs, no recursive search, no git history, no scratch files, no edits, and no outside services.
