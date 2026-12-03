# S0651 coding test: report of coder C1

*Coder C1 (opus), commissioned by the Governance Engineer under `CODER-COMMISSION.md`. I worked alone and did not see the other coder's sheet or report.*

## 1. Result

- Sheet: `03-methodology/coding-test-s0651/CODING-C1.tsv`. It is tab-separated, with the header `item	field	code	reason` and **1,080 data rows**: 135 items × 8 fields, items 1, 39 and 95 excluded. I checked it with a script: every item has all 8 fields, every row has a reason, and every code is from the commission's lists.
- `unavailable`: **1** code, in `reconstruction-miss class` (item 103: "Six omissions … See §3", so the item text does not show which miss class they belong to). No other field has an `unavailable` code.
- ITEMS.tsv sha256 checked before coding: `77be68c95894ca01efa1e382b2caa9dc4204d04365bfa14949bcd5789e7107e7`. It matches.

## 2. Starting context

- I was given the commission path, the lane root, a summary of the commission's key points, and the instruction to reply only with the row count, the `unavailable` counts by field, and the files I opened.
- My session also loaded the repository's CLAUDE.md files automatically (the project overview and the engineering-process rules) and a git status and recent-commit summary. I did not use any of these for coding. The commit summary mentions this coding test (the C1/C2 commission) but gives no codes. I ran no git command.

## 3. Files opened, and every search

**Read (in part or in full):**
1. `03-methodology/coding-test-s0651/CODER-COMMISSION.md` (in full).
2. `03-methodology/RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md`, L205–L239 only. This covers §10 "coded measurements" and "Codes for findings" (L221–L231). It also includes a few lines on either side (the end of §9, the start of §10, and §12's first lines), which the read window took in.
3. `03-methodology/RULEBOOK-v1.6-S0651-TEST-BASELINE-AMENDMENTS.md`, read in full with `cat`. It holds A6 and A7.
4. `03-methodology/RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md`: I opened no part of it except through `grep -n "A6"`. The output showed L5, L9, L11, L13 and L23, all in the A6 heading and A6 text, which matches the baseline amendments file.
5. `03-methodology/REVIEWER-INSTRUCTIONS.md`: `grep -n "Severity"`, then L159–L170. That is the Severity bullet and its three sub-bullets, plus the five lines that follow ("The Professor may keep reading…", "Running measure…", "Never:" and its first items), which the read window took in.
6. `03-methodology/coding-test-s0651/ITEMS.tsv`: every line was printed in ranges with `awk`. This printed the texts of the excluded items 1, 39 and 95 as well. I did not code them.
7. `03-methodology/coding-test-s0651/CODING-SHEET-TEMPLATE.tsv`: `head`/`wc` (the header line only).

**Granted records (§3 source 4), searched with grep or `sed -n` on single lines:**
- `06-theory/manuscript/chapter_08/08.99-change-log.md`: grep for `CON-0261`; `W-09` (filtered for §8.29/C37); `L488\|L501\|L503`; `T4-07`; `settlement C190\|8.184` (I read the matching rows 300–302 and the first part of row 316); `nine cases\|ten cases\|re-tall`; `8.29`; `A-12`; `H2`; `C20`; `F22`; `CON-0057`; `W-05`; `L237\|unscoped`; `W-07`; `CON-0133`; `CON-0106\|three kinds`; `all accepted\|findings, [0-9] high`; and `sed -n 211p` (consolidation S0478–S0502 row) and `sed -n 302p`.
- `06-theory/manuscript/chapter_06/06.99-change-log.md`: grep for `A-01`, `re-read under`, and the patterns above that were run over all granted files.
- `review/C186-S0651-S0653/SETTLEMENT.md`, `review/C187-S0654-S0656/SETTLEMENT.md`, `review/C188-S0659/SETTLEMENT.md`, `review/C189-S0662-S0663/SETTLEMENT.md`, `review/C190-S0666-S0672/SETTLEMENT.md`, `review/C191-S0673-S0677/SETTLEMENT.md`, `review/C192-S0678-S0682/SETTLEMENT.md`, `review/C193-S0683-S0684/SETTLEMENT.md`: grep for the disposition rows (`^| W-`, `^| X-`, `^| W2-`). I also grepped C188 for `8\.183\|X-2`; C186 for `THEORY-MAP\|map L4\|map line`, `8\.183` and `T4-07`; C189 for `Added at settlement\|header note\|header`; C190 for `Lineage`, `folder\|lineage` and `14 findings\|header`; C191 for `W-09`, `8.185` and `sed -n 19p`; C187 for `^| W-02 `; and C192 for `L488`.
- The `SETTLEMENT.md` of these folders under `review/`: CONSOLIDATION-20261019, S0036-S0065, S0101-S0130, S0131-S0150, S0151-S0181, S0182-S0200, S0201-S0225, S0253-S0277, S0328-S0352, S0378-S0402, S0403-S0427, S0478-S0502, S0503-S0527, S0571-S0596, S0597-S0621 and S0622-S0647. I searched them with the same grep patterns (`CON-0261`, `nine cases…`, `8.29`, `A-12`, `H2`, `C20`, `F22`, `CON-0057`, `CON-0202`, `W-05`, `L237\|unscoped`, `W-07`, `CON-0133`, `third authority`, `A-01`, `re-read under`, `CON-0106\|three kinds`).

**Deviations:**
- I ran one `ls review/CONSOLIDATION-*/SETTLEMENT.md`. Its listing shows that ungranted consolidation folders exist, among them the path `CONSOLIDATION-S0651-S0684/SETTLEMENT.md`. Only the file name was printed. I opened no ungranted file and searched none.
- One grep over `review/C18*/SETTLEMENT.md review/C19*/SETTLEMENT.md` used a glob, but the glob covers only the 8 granted window settlements.
- 08.99 is granted, but its row 316 (2026-12-03) records the present consolidation's edits. A grep match printed its first ~700 characters. That text names edited sites and reviewer IDs (D-nn, E-nn, G-1). I did not use it for any code.
- I tried to create a helper grep script in the scratchpad. The permission system refused it, so I ran the greps directly.

## 4. How I applied the rules, and items I found hard

- **Responsibility, S and O.** I coded S where a granted record shows that a settlement's edit wrote the defective text: for example, a window settlement's disposition naming the edited header, index or map line, the .6 entry or the [Ded]. I also coded S where a record shows that a settlement changed the governing text and left the site stale, reading the boundary "S whenever an earlier settlement's edit introduced the defect, even in draft text" that way (items 6, 20, 24, 25, 40, 58, 101). This reading is the main judgement call in my sheet. Items 25 and 101 (status tags left stale after a consolidation validated the concept) fit O's "right when written" but not its "while the window was drafted", so I gave S. I gave O only to item 67 (map pointers shifted +8 by the later window lines of the same span). I gave P only to item 86 (anchors follow an extraction process's paragraph count). Where the records do not show the origin, the reason says "origin not shown".
- **Locus codes.** The commission's locus list ("missing from both", "present but split or narrowed") differs from the baseline's four loci. The baseline's "in the claims, missing from the reconstruction" has no code in the commission. I mapped them as follows: missing from the reconstruction → missing from both; misapplied home or narrowed source → present but split or narrowed; mechanism misread or content misstated → stated wrongly.
- **Dropped qualifier against other, and against missed home.** The closed qualifier set of §4 is not in my allowed reading. I treated scope words and conditions ("in form", "in part", "only for", "not shown", "relative to", conditions "where/if …", status labels) as closed-set qualifiers. I treated divergences and other qualifications carried from a home as missed home, and premises of a [Ded] as other. Coders may divide differently here.
- **Consequence order.** "Restoring at a restatement a qualifier its claim already carries is fidelity only" decided most index, map and summary items. Where a statement was corrected because it was false, or withdrawn to "not shown", I coded false statement corrected or withdrawn even when a label changed too (items 64, 106, 126, 129, 136). The definition lists "a conclusion withdrawn to 'not shown'" under that code, but the order puts scope or qualifier first, so these items are hard. I coded verdict changed only where the verdict word itself changed (is / in form / in part / in direction / divergence in method: items 72, 81, 94, 132). I coded adding a home's divergences as scope or qualifier.
- **Severity under A6.** Literally, A6's normal test ("settling changes no claim's verdict, scope, status or home") makes any scope, home or verdict change in a claim high. I applied it so, including to claim headers whose body carried the qualifier. Exceptions: changes of citation form only, where the home's content is unchanged (items 2, 27, 125), I graded normal. Restatements, tail entries, anchors, records and tags I graded normal, except where a restatement contradicts the body or shows an INVALID concept as current (items 6, 11, 101, 113, 117, 131, 134), which I graded high as a contradiction or wrong status. I gave no critical codes: no item shows dependent results resting on a defect.
- **Shared settlements.** Items 8, 43 and 91; 16 and 116; 17, 22, 55, 67 and 136; and 46 and 98 share one settlement text. I coded the consequence from the part of the settlement that answers each finding (for example item 46: "the tension recorded").
- **Location of administration items** (34, 82, 90): I coded claims where the evidence names a line inside a claim (a Lineage bullet, or a claim body), and restatements only (header lines) where it does not.
- **Register meanings and the BOOK-OUTLINE.** I coded a register meaning as restatements only, and a register role as role tags. I coded a BOOK-OUTLINE row as records with responsibility R. The definitions do not name these places.

## 5. What I could not follow

- I followed the commission in full except for the deviations in §3. In two places the reading went beyond the exact allowed span: lines around §10 in the rulebook, and the lines after the Severity bullet in REVIEWER-INSTRUCTIONS. No other forbidden file was opened. Nothing was committed, and no material was sent to any outside service.
- The locus list in the commission does not match the baseline's loci (§4 above). I mapped them and did not invent a code.
