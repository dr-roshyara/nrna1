CONSOLIDATION S0503–S0527: INTEGRATION REPORT

## 0. Starting context (D-T1)
| What I was shown at the start | Used? |
|---|---|
| My agent definition (independent reviewer, read-only, file limits, report as text, list files and commands) | Yes. It set my access and reporting rules |
| The dispatch (commission path, copy path, repository root, scratch directory, opening line) | Yes, for paths and scope |
| The user's global CLAUDE.md (SDK and model notes); the project CLAUDE.md and .claude/CLAUDE.md (PublicDigit, EP-01, DDD loop, session, plan and commit duties) | No. I wrote no session log, plan or commit because the review is read-only. No project rule shaped any verdict |
| A git status snapshot (branch election-flow-updated, modified and untracked files including lane files) and five recent commit subjects | No. I opened no file because of them and ran no git command |
| MCP server notes, the commit-attribution reminder and the environment block | Only the environment block, for the scratch path |

**Access deviation (A6, minor).** My first command was `ls -la` on the consolidation folder. It showed the names of COMMISSION-A to H and BOOK-UNDER-REVIEW. I opened no file outside my list. I did not open the decision record, `00-access/`, `02-FILES.jsonl` or any working book file, and I ran no git command.

**Labels used below.** [V] means I checked the finding on the copy or at its source. [R] means I accepted it on the reviewer's evidence without re-checking.

## 1. Summary (10 lines)
1. **No critical finding stands.** C-01 is confirmed in substance and graded **high** (§3 gives the reason). The Principal may keep it critical. Under reading (b), M-forge no longer witnesses origin's independence, so "origin independent" is unsupported. The section's own L71–72 suggest that origin's content over R may follow wholly from AoT (I-03).
2. **Confirmed high findings:** A-01, A-02, B-01, C-01 (modified), C-02, C-03, C-04 (in part), E-01. D-01 is lowered to normal.
3. I spot-checked about 75 of the roughly 110 findings on the copy or at source. I rejected none. I modified A-03, C-01, C-11, D-01, D-08, D-09 and F's T10. I added I-01 to I-05.
4. **§9.18 L151.** C's dispositions are confirmed. C's search missed some uses that state the content without the line number (§9.19 L95, L170; BOOK-OUTLINE L181; Ch. 10 TODO L25; 10.SUMMARY L45; 10.99 L28). All of these stay true. The stale uses are still only 09.18 L151, the Enforced-by cell at L273, 08.52 L58 and 08.00 L68.
5. **Ledger rows of C143–C145:** D's 37 verdicts are confirmed (29 stand, 8 restate). I checked the 8 restated rows at source or home.
6. **Role tags:** practice differs across §8.136–§8.143 (E-07). I resolve it by W8 criterion 2: a mapping of a named design candidate is an **application**. D's "(right)" for D-01's tag is therefore corrected.
7. **Carried items:** item 1 (F) is confirmed by sample. Item 3 (H): 450 of 450 lines judged, but up to 21 lines of 08.00 were bucketed as already judged, and at least L151 and L154 were judged by no one. Item 4 (F): six note texts were missing, so F judged them on substance. Item 9 (C): D-5 is not recorded in the copy.
8. **Mechanical checks (re-run on the copy):** R1 has 0 flags. References: 14 files, 1,928 resolved, 1 unresolved (09.00 L42 "§1.14 C4"; the content exists and the pointer is ill-formed). There are no duplicate section numbers.
9. **Coverage gaps:** no reviewer judged C-15's substance. Model results were reported, never re-run. Quotations in §8.132–§8.143 rest on hand samples, because the quotation tool parses none of them. M-late under (b) was not re-checked.
10. No reviewer finding rests on a read outside the copy.

**Process independence:** I am independent of the authors and reviewers in process only: a separate session, with the same model family and the same tools.

## 2. Findings (merged; for §8.136–§8.143 the window, source, text and O-2/role fields are given in §10)

| ID(s) | Verdict | Sev. | Ch. | Evidence | Correction |
|---|---|---|---|---|---|
| A-01 | confirmed [V] | high | 9 | §9.10 L36–37, L47 have no per-state note. §9.22 L160 records the Principal's (b), 2026-11-27 | A's R3 note at L36–37, L47, L214 |
| A-02 | confirmed [V] | high | 9 (register) | register L115, L117, L119: INVALID rows whose meaning states the valid form. Compare CON-0148 and CON-0161 | as A |
| A-03 | **modified** [V] | normal | 9 | L75 already carries the U2 note. L179, L273, §9.11 L51 ("Q4 still absent") and 09.00 L20 do not | notes at those four lines only |
| A-04, A-05, A-06, A-09, A-10, A-11, A-14, A-16, A-17 | confirmed [V] | normal | 9 | checked lines (e.g. §9.9 L44 against L60; §9.4 L63; §9.6 L216 against §9.16 L211; §9.12 L28; §9.6 L55; §9.10 L199; §9.11 L77; S0130 cited in §9.8 but missing from its reference table) | as A |
| A-12 | confirmed [V] for (a)–(c); (d) confirmed as an observation | normal | 9 (register) | §9.4 L52; §9.6 L247; CON-0138 basis says "not yet reviewed". No Ch. 9 row lists CONS-S0353-S0377; the cause cannot be determined from my files | as A |
| A-07, A-08, A-13, A-15 | confirmed ([R]; A-15 [V] in part) | normal | 9 | — | as A |
| A-18 + C-11 (merged) | confirmed [V] | normal | 9 | TODO T9-22's Status reads "Open". T9-03 has **10** cells against a header of 9 (C's "11th cell" is wrong). 09.99 L99 blank line [R]. 09.00 L42 is the one unresolved reference | as A. Add C-11's missing rows (Question G, enforcement of item 3, C-15) |
| B-01 | confirmed [V] | high | 9 | §9.13 L109, L339 (I12 read by the marks) against §9.16 L373 | as B |
| B-03, B-04, B-06, B-07, B-08, B-09, B-10, B-12 | confirmed [V] | normal | 9 | e.g. S0078 L248 holds "START 35/35"; §9.14 L170 lacks "with no common bound"; §9.13 L3 says v23 against L356 v24 | as B |
| B-02, B-05, B-11, B-13, B-14, B-15 | confirmed [R] | normal | 9 | — | as B |
| C-01 | **confirmed, modified** [V] | **high** (C: critical) | 9 | §9.23 L1, L14, L46, L59–62 state origin independent. L66, L70–72 and L93 record (b): M-forge breaks AoT, and over R origin's content is its record half | C's restatement. Split the status: "M-forge witnesses origin's independence" is **INVALID** (refuted under (b)); "origin is independent" is **PROVISIONAL** (unsupported, W11). M-double: under (b) AoT says nothing about how many entries, so M-double breaks AoT only as a fidelity breach; AoT's independence rests on M-late (see I-03) |
| C-02 (+ G and H out-of-scope notes, E task 3) | confirmed [V] | high | 9 | §9.18 L151 against L273. 10.03 L115: "computed by the kernel's step, U2" | as C, at L151 and in L273's Enforced-by cell |
| C-03 | confirmed [V] | high | 9 | §9.18 L248, L258. §9.16 L349: "the output at a past cut therefore changes in its marks". TODO T9-25 states exactly this remedy | scope §9.18.7 to CE*'s values (T9-25's first option) |
| C-04 | confirmed in part [V] | high (conditional) | 9 | (b) 09.00 L32 and TODO L13 say "not yet checked" while §9.22 L161 records the S0453–S0477 check. (c) "the item's kind (open)" is counted as lacking an outcome, against D-05's "recorded as open". (a) That D-5 exists as C quotes it is not verifiable by me (the record is not on my list) | as C |
| C-05, C-07, C-09, C-10, C-12 | confirmed [V] | normal | 9 | §9.21 cites "§9.20.5 L107–110" after a +2 shift; §9.19 L56 quotes §9.16 L81's old status; "store-known" is in neither glossary; §9.18 L24; 09.SUMMARY L29, L33, L34, L40 | as C |
| C-06, C-08 | confirmed [R] | normal | 9 | — | as C |
| D-01 | **modified** [V] | **normal** (D: high) | 8 | S0507 L1236–1238. §1.3's title reads "evidence strength is not standing", so the strength-as-grade reading is available, and since U2 the grade is g1's class. The section's reading is one of two, not a contradiction. It is an unflagged homonym | D's text. Role: **application**, not supporting (conflict 1) |
| D-02, D-03, D-04, D-05, D-06, D-07, D-11, D-14, D-16, D-17 | confirmed [V] | normal | 8 | S0507 L687, L1735, L1998, L2140, L1276–1277; §5.4 L61–62; register (CON-0260, 0080, 0221 PROVISIONAL); RESEARCH-PURPOSE L49–54; THEORY-MAP L310; C143 inventory item 16; C145 S0511 items 9 and 14 | as D |
| D-08 | confirmed, modified [V] | normal | 8 | §8.139 L84 already says the sources "record, not decide" a truth status | D's precision stands; only the attribution of S0509 changes |
| D-09 | confirmed, **text modified** (C-01) | normal | 8 | §8.139 L66 | "…two of its step axioms, AoT and the guard set, are shown independent by small models; origin's independence is not established under the decided reading; the rest are derived" |
| D-10, D-12, D-15, D-18 | confirmed [R] | normal | 8 | — | as D |
| D-13 + E-14 (+ G) | confirmed [V] | normal | 8 | 08.99 L228 and L229 (dated 11-29) follow L225–L227 (dated 11-30) | E's remedy (conflict 5) |
| E-01 | confirmed [V] | high | 8 | §8.141 L25, L137 against THEORY-MAP L141 and §8.142 L21 | as E |
| E-02, E-03, E-04, E-05, E-06, E-09, E-12, E-13 | confirmed [V] | normal | 8 | §8.142 L57–59, L69; §8.143 L50; S0514 L191; S0516 has 406 lines by NR against 405 by wc; S0525 L254; S0521 L1029; S0518 L600–608; THEORY-MAP L492 against BOOK-OUTLINE L216 | as E. E-13's R3 also lists 08.142 L11 (claim level, unaffected) |
| E-07 | confirmed, **extended** [V] | normal | 8 | Role tags across §8.136–§8.143: §8.136 and §8.137 C1 tag "the mapping of [candidate], application"; §8.140 C1, §8.141 C2 and §8.142 C1, C3 tag such mappings supporting/viewpoint; §8.143 tags them application (W-18, W-19) | conflict 1 |
| E-08, E-10 | confirmed [R] | normal | 8 | — | as E |
| E-11 | confirmed [V] (inventory C148 S0525 items 5 and 16) | normal (omission) | 8 | — | as E |
| F-01 | confirmed [V] | normal | 8 | S0500 L154–174. C141 inventory S0500 item 4. Unmapped in §8.135 | as F |
| F-02/A1, F-05/A3, F-06/"security", F-07/T06, A2, A6, "warrant" | confirmed [R] | normal | 8, 10, map | the texts of T06 and "warrant" were not available to F (§9) | as F |
| F-03/A4 + G (§8.131 L44, L100) | confirmed [R] | normal | 8 | — | F's text, with G's references (§9.18 L67; §8.35 C4 (i-a)) |
| A5 + G (§10.2 L60) | confirmed [R] | normal | 10 | — | "? = disputed" |
| F-04/T01 + G (§8.94 L51) | confirmed [R] | normal | 8 | §9.20 L69 | "sufficient state for Req's core (§9.20 Th1, within its premises, L118)" |
| F-08/T10 + G (§8.121 L46, §8.128 L107) | **modified** [V] | normal | 8 | §8.128 L107 repeats §8.130 L116's omission ("one live, authorised support for 'supported'") and also has "one live refutation makes it contested" | apply T10 at **§8.128 L107 as well**, and G's "surely live" note at §8.121 L46 and §8.128 L107 (conflict 4) |
| G (§8.110 L42, inconsistent) | confirmed [V] | normal | 8 | S0421 L864–865 is under "### DDD". §8.91 L40–41 | G's note |
| G ambiguous (11), H ambiguous (9), H 08.70 L60 (outside the list) | confirmed as recommended notes; sample [V] (§8.128 L107, §8.121 L46, 08.70 L60) | normal | 1, 8, 9, 10 | — | as G and H |
| G Part 3, "CE's placement two ways" | **rejected as a drift** [V] | — | 9, 8 | §9.16 L329 and L439: "under R4a it is not; the placement of evaluation for other questions is open". This is consistent with §8.142 and §8.143 ("open") | none |
| **I-01** (new) | — [V] | normal | 9 | 09.00 L23 (row 9.13): "model v23", "for C19's review"; L28 and §9.13 L356 say v24 | restate the row |
| **I-02** (new) | — [V] | normal | 9 | 09.00 row 9.17 lists R1–R4; §9.17 has R5 (L280) | add R5 |
| **I-03** (new, Int) | — | (part of C-01) | 9 | §9.23 L71 (the record half follows from AoT(b)) with L72 (over R origin's content is its record half) | State that origin may be wholly derivable under (b). Whether M-late still meets every other member under (b) has been re-checked by no one, so C's "{AoT, guard set} shown independent under (b)" holds for the guard set (M-reuse is a faithful append, Int) and is not re-checked for AoT |
| **I-04** (new, observation) | — [V] | normal | 8 | "independent" in W10's sense (a window does not wait on a question; §8.116 L3, §8.118 L4) beside §9.23's logical independence. §8.139 L52 already records one homonym of the word | a one-line homonym note at §8.139 L52 |
| **I-05** (recommendation) | — | — | register | A and B tag some INVALID rows "core". By criterion 1 a refuted reading is a premise of no settled result | Tag INVALID rows by the role of their restated form, or "none (refuted)". A convention question, not a finding |

**References to missing claims (REVIEWER-NOTE item 7):** there is one. At 09.00 L42, "§1.14 C4" has no claim heading C4. The content exists: §1.14.1 L175, row ω, "partial scope overlap (C4)". The pointer is ill-formed, and no content is missing [V]. No other reviewer reported an unresolved reference (mechanical checks: 0).

## 3. Severity of C-01 (reason)
- The book states the premise (reading 1) is not in force. That is F4.
- I searched the copy for every line stating origin's independence or the basis (book_search, and R3 on §9.23 with 43 section-level lines read). Every hit restates the outcome (09.23 L1/L14/L46/L59–62, 09.00 L33, 09.22 L58, THEORY-MAP L506, TODO L13, 08.139 L66). None derives a further result from it.
- RESEARCH-PURPOSE L46's "answered in part" stays true with AoT and the guard set.
- So this is F4 with nothing depending on it, which the instructions grade **high**. If the Principal treats the section's headline as a chapter conclusion, critical stands.

## 4. R3 (confirmed corrections; tool re-run where marked)
| Correction | Inbound line | Disposition |
|---|---|---|
| C-01 (tool "§9.23": 0 claim, 43 section-only, all read) | 09.23 L1, L14, L46, L59, L60, L62; 09.00 L33; 09.22 L58 (first R3 note); THEORY-MAP L506; TODO L13 (turn-3 note) | needs the same change |
| | 08.139 L66 | needs the change in D-09's modified text |
| | RESEARCH-PURPOSE L46 | stays true; cite the restated §9.23.4 |
| | 09.20 L80 ("AoT is an independent member"); 09.22 L112, L168; 08.119 L117; 08.115 L35; 08.139 L52 | stay true |
| | 08.114 L48; 09.22 L165 ("open") | not affected (more cautious) |
| | 08.116 L3; 08.118 L4 ("independent" in the W10 sense) | not affected (homonym, I-04) |
| | the others (08.99, 08.136–08.139 tables, 09.11 L44, 09.22 L117) | not affected |
| C-02 | see §6 | — |
| C-03 (tool "§9.18.7": 0; concordance search instead) | 08.117 L112, L176; 10.03 L338 | needs the same change ("CE*'s values") |
| | 10.03 L261, L300; 10.04 L52–53; 10.05 L56, L78; 09.00 L28; THEORY-MAP L291, L491; 08.88–08.92 citations; 09.13 L62; 09.23 L76 | stay true under the scoped test. They need a different change only if the Professor keeps "answers" and the classification returns to the Principal |
| | TODO L35 | needs a different change: L250 → L253, and close T9-25 when it is applied |
| A-01 | §9.22 L18/60/118/122/156/160; §9.20 L78; §8.67 L73; §8.138 L92; §8.66 L153 | stay true (per state) [R] |
| | §8.128 L68; §8.131 L132 | need a different change (base reuse across time on A_T); out of scope, flagged [R] |
| A-02 | register L115, L117, L119 | needs the change |
| | 09.00 L14; §9.4 L29, 50, 76, 77; §9.5 L32, L57; THEORY-MAP L327–328; BOOK-OUTLINE L172 | stay true [R] |
| B-01 | (search "I12 and I14") | no other line; not affected |
| E-01 | §8.142 L21; §8.143 L6, L14, L70 | not affected [V] |
| D-01 (tool "§8.137 C1": 3 claim lines) | §8.139 L48, L58, L146 | not affected [V]; 08.99 L217 history stays |
| D-07 (tool "§8.139 C2": 12 claim lines) | 08.00 L157, L158; 08.142 L35, L81, L84; THEORY-MAP L313, L317; 08.99 L225, L226 | stay true ("placement by removal alone") |
| E-13 (tool "§8.141 C1") | 08.142 L11 | not affected (absence states); index L156 needs the same change |
| D-09, D-14, E-02–E-06, E-09, E-12, F-01, G-§8.110 | as the reviewers list | confirmed as listed [R]; E-02's 08.99 L226 is not rewritten (a new row) |
| F-08 extended | §8.128 L107 | needs the same change (new) |
| A-03, A-04, A-08, A-10, B-03–B-15, C-04–C-12 | as the reviewers list | adopted [R]; B-03's §10.2 L206 and L219 stay, flagged for Ch. 10's rotation |

## 5. Conflicts
| Pair | Resolution | Reason |
|---|---|---|
| 1. D (D-01 and D-07: role tag "right") × E-07 (mappings of design candidates are application) | E-07 holds. D-01's tag is **wrong**: application. D-07's supporting/lens tag stays right | W8 criterion 2 comes before 3. The proposal's own example of application is §8.103 C2, a judgement on a proposed kernel-scope ADR. A mapping whose truth depends on one candidate's contents is application. S0510's removal test is a lens, not a candidate. Recommend one span-wide rule at settlement (the C143 W-18 and C149 W-18/W-19 rulings conflict) |
| 2. C-01 × D-09 | D-09 confirmed with C-01's content | "three … independent" fails under (b) |
| 3. C-01 (critical) × integration | high | §3 |
| 4. F T10 ("no change at §8.128 L107") × G (note at §8.128 L107) | G holds, and T10 extends to L107 | L107 contains T10's support sentence verbatim in substance |
| 5. D-13 (move L229) × E-14 (note, no reorder) | E | the change log is a record; reordering it changes no theory |
| 6. A-18(c) (10th cell) × C-11 (11th cell) | A | a cell count on the copy: 10 against a header of 9 |
| 7. F-03/A4 × G (§8.131) and F-04/T01 × G (§8.94) | compatible; combine the texts | same defect |
| 8. C-02 × E task 3 (owner still W) | agree | L273 lists W as owner, so L151 is stale as placement only |
| 9. A × B on roles of INVALID rows | left open (I-05) | the criteria do not address refuted readings |

## 6. Uses of §9.18 L151 (task 6)
| file:line | Disposition |
|---|---|
| 09.18:151 | stale as a placement answer: C-02 |
| 09.18:273 | placement true; the "Enforced by —" cell is stale: C-02 |
| 09.18:210 | stays (owner sense) |
| 09.19:114 | stays (annotated as stale) |
| 09.19:95, 170, 396 | stay (annotated with D-02 or history); **not listed by C** |
| 08.92:3, 52; 08.00:108; THEORY-MAP:267 | stay. Add "fixed at S0503–S0527" after the fix |
| 08.142:22, 82; 08.143:3, 6, 14, 70 | stay true [V] |
| 08.143:45 (g1 a fixed, versioned rule, not chosen per application) | stays; **not listed by C** |
| **08.52:58** | **stale** [V]: R3 note |
| **08.00:68** | **stale** [V]: restate |
| 08.52:19, 57, 111 | stay (L57 already annotated) |
| 10.03:114 | stays (annotated, A-04 of S0378) |
| 08.90:51; 10.02:115; 10.SUMMARY:22 | stay |
| 10.SUMMARY:45; 10.99:28; Ch. 10 TODO:25; 09.20:32; BOOK-OUTLINE:181 | stay true (U2 decided placement); **not listed by C** |
| 08.00:101; 08.119:71 | different senses |

**Could C's terms miss uses?** Yes, a few, and only paraphrases that cite U2 or Q4 rather than L151's words. I ran two concordances on the copy, terms of my own over 277 files (115 lines, read). They found the extra uses above, all true. The adjacent "Q4 absent" lines in §9.10 are A-03's, not L151's.

## 7. Agreement-ledger rows C143–C145 (task 7)
- **§8.137:**
  - L1, L2, L3, L6, L7, L9, L11, L13–L17: stand (confirmed).
  - L4, L5 (split), L8, L12: restate (confirmed at source: S0507 L687, L1276–1277, L2140, L1735, L1998).
  - L10: moved (confirmed).
- **§8.138:**
  - L1, L3–L6, L8, L10–L14: stand (confirmed).
  - L2, L7, L15: restate (confirmed: register PROVISIONAL; §5.4 L61–62).
  - L9: moved (confirmed).
- **§8.139:**
  - L1–L3, L6–L8: stand (confirmed; the hedges are present in L1–L3).
  - L5: restate (confirmed; draft row, no review marker).
  - L4: moved (confirmed).
- The stand rows were sampled, not all re-read at source.

## 8. Carried items (task 8)
| Item | Verdict |
|---|---|
| 1 (F): §8.132–§8.135 against the C138–C141 inventories | Confirmed by sample: S0500 item 4 exists in C141 (L75) and is unmapped (F-01). F's ~230-item table covers the inventories (704 lines across four files). I did not re-judge every item |
| 3 (H): six terms, 689 lines | Recount on the copy: 689 lines, of which 450 are outside the areas (T03 52, T05 28, T06 30, T07 91, T11 124, T12 125). This matches H. All 450 were judged. **Gap:** H bucketed all 21 lines of 08.00-index as "§8.00, judged", including rows L141–L154 for §8.126–§8.139. At least L151 (T12) and L154 (T07), rows written after S0502, were judged by no one |
| 4 (F): notes not applied | A1–A6 and the four others: verdicts confirmed [R]; T10 modified (conflict 4). F reports that six note texts were not supplied. I cannot check this against COMMISSION-F, which is not on my list |
| 9 (C): D-05/D-5 as context | Confirmed that the copy records no D-5 of 2026-11-29 (C-04). Its wording is unverified by me |

## 9. Concordance (task 8; K6)
| List | Terms | Lines listed | Judged | Confirmed corrections |
|---|---|---|---|---|
| New (G) | 12 | 708 (recount: same per term) | 708: 507 consistent, 97 qualified, 88 false positives, 15 ambiguous, 1 inconsistent | §8.110 L42 (inconsistent) confirmed. Ambiguous notes confirmed as recommendations; three merged with F (§8.94 L51, §8.131 L44/L100, §10.2 L60) and one with T10 (§8.121 L46, §8.128 L107) |
| Follow-up (H) | 6 | 689; 450 outside | 450: 339 consistent, 102 qualified, 9 ambiguous, 0 inconsistent | 9 notes as recommendations. 08.70 L60 (outside the list; "uncertainties") confirmed for a homonym note. Gap: the 08.00 rows above |

## 10. §8.136–§8.143 per-finding fields (task 9; window · source · text · O-2 · role)
- **D-01:** C143 · S0507 · settlement (W-16) · O-2 window, prose · role tag wrong → application (corrected).
- **D-02:** C143 · S0507 · draft · not a ledger row · n/a.
- **D-03, D-04:** C143 · S0507 · settlement (W-01; W-03, W-07, W-12) · ledger rows.
- **D-05:** C144 · S0508 · settlement (W-13, W-14, W-20) · ledger rows.
- **D-06:** C145 · S0513 · **draft** row · ledger row.
- **D-07:** C145 · S0510, S0511 · settlement · prose (from row L4) · supporting/lens, right.
- **D-08:** C145 · S0509, S0513 · settlement · prose.
- **D-09:** C145 · none · draft · prose.
- **D-10:** tag misplaced (confirmed [R]).
- **D-11, D-12, D-14, D-15:** confirmed as given.
- **D-16:** C143 · S0507 · O-2 prose.
- **D-17:** C145 · S0511.
- **D-18:** C145 · S0513 · settlement.
- **E-01 to E-13:** fields confirmed as E gives them. None of C146–C149 was an O-2 window. E-07 is confirmed and extended. E-11's role is supporting/viewpoint for the mapping line.

## 11. Rotated chapter (Ch. 9)
**Confirmed defects:**
- high: A-01, A-02, B-01, C-01 (modified), C-02, C-03, C-04;
- normal: the rest of A, B and C as in §2;
- new: I-01, I-02, I-03, and the 09.00 L42 pointer.

**Concept verdicts, statuses and roles:**
- A's 31 rows and B's 9 are accepted as given. The proofs and models were not re-derived by me.
- Every INVALID row stays INVALID as a refuted reading (W11), with A-02's meaning restatement for CON-0114, 0116 and 0118.
- CON-0117 is proposed VALIDATED (A). CON-0191 and 0261 are VALIDATED within scope (B).
- C's seven proposed homings are recorded as proposals. Modification: for "A_T's basis", the claim "origin independent" is PROVISIONAL and "witnessed by M-forge" is INVALID.
- Roles as proposed, with I-05 open.

## 12. Coverage gaps (not filled)
1. C-15's substance (I2 recording time and reason: "D requires" against "not read" and no field) was judged by no one.
2. Models (ce_model, helly_check, anchor_model, at_models, kernel_type_model) were reported and not re-run by any reviewer.
3. Quotations in §8.132–§8.143: the tool parsed none, and hand samples of 5 + 35 + 120 lines are not all quotations.
4. M-late under (b) was not re-checked (I-03).
5. 08.00 index rows L141–L154 in the follow-up concordance (§8).
6. Six note texts were missing for F, and T07 was "not assessable" against its note.
7. Role tags in §8.132–§8.135 (F did not open the criteria) and Ch. 1/2/5 claims cited by §9.13–§9.17 (B) were not checked.
8. A: the 68 claim citations of §9.1 C6 were not read, and A-12 (d) cannot be checked against the S0353 settlement.
9. C: the section-level R3 lines for §9.18–§9.23 were judged by group.
10. No reviewer, and not I, compared the index of working instructions with the decision record. I noticed no difference.

**Access deviations (weighed, not re-run):**
- A, C, G and H used `ls` of the consolidation folder; H also listed the copy root and `tmp`, and used one glob on §9.4.
- A, D, E and F ran `undefined_terms.py --help`, which started full runs on the copy; their outputs were unused, except E, which read its run on the copy.
- **B's** `--help` ran on the **working book**; it was killed and its output unread.
- A and F made scratch copies, deleted unread.

My checks of B-01, B-04, B-06, B-08 and B-09, and of A's, F's and H's sampled findings, all held on the copy. **No finding rests on an outside read.**

## 13. Files opened
- **Review folder (CONSOLIDATION-S0503-S0527):** INTEGRATION-COMMISSION.md, REVIEWER-NOTE.md, SCOPE.md, C3-TERMS.tsv, C3-TERMS-FOLLOWUP.tsv, REPORT-A.md to REPORT-H.md.
- **Instructions and criteria:** 03-methodology/REVIEWER-INSTRUCTIONS.md; 03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md; review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md.
- **Inventories (grep only):** review/C141-S0497-S0502, C148-S0521-S0525, C143-S0507, C145-S0509-S0513 STEP1-INVENTORY.md; `wc` of C138, C139, C140 and C141.
- **The copy (BOOK-UNDER-REVIEW/06-theory/), by line or grep:**
  - Ch. 9: 09.00 (L3, L13, L20, L23, L28, L32, L33, L42, names); 09.04; 09.06 (L55, L216, L245–248); 09.08; 09.09 L44, L60; 09.10 (named lines); 09.11 L51, L77; 09.12 L28; 09.13 (L3, L109, L137, L162, L232, L265, L284, L339, L356); 09.14 L137, L170; 09.15 (L105, L127, L156–157, L280, grep); 09.16 (L79, L81, L84, L199–212, L329, L346–350, L368–378, L439); 09.17 (L112, R5 grep); 09.18 (L24, L64–70, L140–160, L205–212, L244–276); 09.19 (L29, L56, U2 grep); 09.20 (L48, Th4 grep); 09.21 (grep); 09.22 (L58, L116, L156–164); **09.23 whole**; TODO.md (cell counts; L13, L23, L35).
  - Ch. 8: 08.00 (L68, L108, L154, names); 08.39, 08.52, 08.70, 08.91 L40–41, 08.110 L42, 08.121 L46, 08.128 L107, 08.130 L116, 08.135, 08.137 (L1–12, L50–135), 08.138 (ledger), 08.139 (ledger, L52, L66, L84, L110), 08.141 L25, L137, 08.142 (L11, L21–22, L57–59, L69, L82), 08.143 (g1 lines, L50), 08.99 L225–229; tags of 08.136–08.143.
  - Other chapters: 01.03 L1; 01.14 L175; 05.04 (grep); 10.03 L114–115.
  - Map, outline and summaries: THEORY-MAP (L141, L310, L492, L506); RESEARCH-PURPOSE L44–54; BOOK-OUTLINE L216; SUMMARIES/09.SUMMARY L19–40; CONCEPT-REGISTER.tsv (17 rows).
  - Tool headers: tmp/tools/book_search.py, term_concordance.py.
- **Corpus (allowed list, cited lines only):** CORPUS-ALLOWED.tsv (grep); S0507, S0078, S0514, S0516, S0518, S0521, S0525, S0500, S0421, at the paths the allowed list gives.

## 14. Commands and searches (all copy tools with --root <copy> where they take it)
- `ls -la` of the consolidation folder (deviation); `test -f`; `grep -o` of file names from the 08.00, 09.00, 10.00, 01.00 and 05.00 indexes.
- Lane `register_home_check.py --root <copy>` → r1.txt (0 flags). Lane `mechanical_checks.py --root <copy> --files` (14 files) → mech.txt.
- Lane `inbound_citations.py --root <copy>` for "§9.23", "§9.18.7", "§8.137 C1", "§8.141 C1", "§9.16 R7", "§8.139 C2" → r3.txt and r3_923.txt, plus a Python `-I` reader of the cited lines.
- Copy `book_search.py` for the origin and basis regex and for the L151 regex.
- Copy `term_concordance.py` on scratch TSVs: terms-l151.tsv, terms-l151b.tsv, terms-r3.tsv; on C3-TERMS.tsv (`--count`) and on C3-TERMS-FOLLOWUP.tsv (→ fu.md), with a Python bucket recount.
- `sed`, `grep` and `cut` on the named copy and source lines; `awk 'END{print NR}'` and `wc -l` on S0516; Python `-I` csv reads of the register; a cell-count script on TODO.md.
- No git, no diff, no glob, no recursive search, nothing sent outside, nothing written in the repository.

**Scratch outputs:** /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons0503-i (r1.txt, mech.txt, r3.txt, r3_923.txt, bs_origin.txt, bs_l151.txt, l151.md, l151b.md, r3-9187.md, fu.md, and the TSVs).
