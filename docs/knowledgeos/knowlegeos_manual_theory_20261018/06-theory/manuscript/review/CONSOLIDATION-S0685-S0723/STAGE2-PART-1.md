# Consolidation S0685–S0723: stage 2, Part 1: change record

*2026-12-04. The Professor (session nrna1-e6), under Rulebook v1.6 §6.5. The work is on the working book, not on the frozen copy `BOOK-UNDER-REVIEW/`. **Not committed.** It waits for the independent fidelity verifier the GE commissions.*

*Revision 1 (same day, after the first Part 1 verifier, VERIFIER-REPORT-PART-1.md, sha256 2805fbac…8587, commit `a547dc555`): corrections of #7, #25 and #30; new edits #45–#58 for the verifier's §3 restatements inside Part 1; 09.99 rows added; four R3 dispositions revised; #5's origin corrected; out-of-Part lines routed. See §1.4 and §3. Still not committed; for the second verifier.*

*Revision 2 (same day): the second verifier (VERIFIER-REPORT-PART-1-V2.md, sha256 b97a9db4…de0b, commit `0c4fb54a5`) found #54 and #56 faithful in part; the Principal, 2026-12-04T14:38:05Z (record `3988a1253`): "#54 and #56: apply the second verifier's exact fixes". Applied as #59 and #60; 09.99 L142 and L144 regenerated. Not committed until the GE's go.*

**Authority.** The Principal decided Q1–Q5 at 2026-12-04T13:49:20Z (record `d9e72d487`): "Q1 yes. Q2 option (ii). Q3 keep PROVISIONAL for CON-0183 and CON-0270, recording A's verdicts. Q4 mark [Int], keep PROVISIONAL. Q5 X-1 continues". The GE relayed it and authorised Part 1 as in the settlement proposal §11: §9.00–§9.09 and their records.

**Scope of Part 1.** The Part covers these traceability rows, findings and checks:
- traceability rows T34 (A-01), T35 (A-02), T36 (A-07, A-08, A-09, A-10, A-14), T37 (A-03, A-04, A-05, A-06, A-11, A-12, A-13, A-15, A-16, A-18, A-19; VERIFY-FIRST), T38 (A-17), T50 (A's concept verdicts) and T51 (Q3);
- R3 on every corrected claim or concept;
- the mechanical checks.

## 0. Files changed (working book, uncommitted)

| File | What |
|---|---|
| `06-theory/manuscript/chapter_09/09.00-index.md` | L3, L11, L15, L17, L18, L19, L40, L41, L42 (the inserted line, corrected #46); **one line inserted after L41** ("Further forward terms"). The index had 42 lines, so only its last line moves: old L42 is now L43. |
| `06-theory/manuscript/chapter_09/09.01-kernel-scaffold.md` | L40, L92, L113 |
| `06-theory/manuscript/chapter_09/09.04-invariants-that-cannot-fail.md` | L54 |
| `06-theory/manuscript/chapter_09/09.05-a-recorded-rule-must-reach-the-actor.md` | L51 |
| `06-theory/manuscript/chapter_09/09.06-boundary-test-authority-recording.md` | L41, L133, L188, L215 |
| `06-theory/manuscript/chapter_09/09.07-boundary-test-the-evaluator.md` | L15, L32, L94, L111, L120 (heading), L133 |
| `06-theory/manuscript/chapter_09/09.08-is-history-a-primitive.md` | L15, L16, L22, L50 |
| `06-theory/manuscript/chapter_09/09.09-is-trust-a-primitive.md` | L22, L40, L42, L118, L123 |
| `06-theory/manuscript/SUMMARIES/09.SUMMARY.md` | L8, L16, L18, L19 |
| `06-theory/THEORY-MAP.md` | L141, L180, L431, L432, L433 |
| `06-theory/CONCEPT-REGISTER.tsv` | 47 cells in 30 rows: 5 meanings, 1 term (CON-0270, #57), 1 sources cell, 7 history entries, 3 roles and 30 reviewed entries (§1.3, §1.4) |
| `06-theory/manuscript/chapter_09/09.99-change-log.md` | the Part 1 summary row (L124, revised in revision 1) and 24 verbatim rows, one per section-text edit (L125–L148; #58) |
| this file | the change record |

No other file was changed. Everything else in the working tree that git shows as modified belongs to other sessions or predates Part 1.

## 1. The edits

Column key:
- **Origin of wording:** A = reader A's proposed text, used as A wrote it or with marker words only; A, adapted = A's text with the Professor's changes, which are named; P = the Professor's text.
- **Read:** the home or source lines read before the edit.
- **Copy = working:** each Part 1 file was byte-identical to the frozen copy before editing (`cmp`).

### 1.1 Section text (§9.1–§9.9)

| # | Finding | Site | Change | Origin of wording | Read | Qualifier carried | Consistency note |
|---|---|---|---|---|---|---|---|
| 1 | A-03 (VERIFY-FIRST) | §9.1 L92 | Tuple becomes (𝒮, X, M, G, I_S, I_T, I_R, out, Req), "with out the reply map of result 8", plus a marker | A (first of A's two options) | §9.1 L98, L120 (result 8 lists replies); index row 9.11 "replies added to the type" | — | §9.20 L24 restates the old tuple. That file is in Part 3, so the line is **deferred to Part 3** (§3). Register CON-0183 is aligned (§1.3). |
| 2 | A-04 (VERIFY-FIRST) | §9.1 L113 | "Condition (ii) is necessary" becomes "Condition (ii) cannot be dropped from these conditions", with a restated-note: clear_used shows non-redundancy, not that every restoration needs (ii) | A ("cannot be dropped from these conditions (clear_used)"); the note is P | §9.1 L113 (the clear_used countermodel in the same paragraph) | non-redundancy only | Whole-book search for "(ii) is necessary" and its variants: no other occurrence. |
| 3 | A-16 (VERIFY-FIRST) | §9.4 L54 | Adds the verified present holding [S0049 L121]. Separates the two channels: the Governance pen [S0049 L126] and storage co-location [S0049 L127]. "The input set holds today (verified by the source) and is declared closed against change; neither channel is enforced (CON-0102)." | A, adapted: A's sentence is split into the quotations of S0049 L121, L126 and L127, and "placement" becomes the quoted L127 text | S0049 L119–127. The file's hash is on the allowed list. Quotes checked by `corpus_quote_check.py` (0 not found). | "declared, not enforced" is kept | CON-0269 meaning and sources are aligned (§1.3). The §8.05 L54 and BOOK-OUTLINE L33 citers are consistent (§4). |
| 4 | A-19 (VERIFY-FIRST) | §9.5 L51 | "(E1–E8; E9 and E10 candidates, provisional, CON-0082, CON-0083; Ch. 2 §2.8.8)" | A, adapted (adds the CON-IDs and the home) | §2.8 L261–262, L282 (E9 and E10 "candidate, provisional"); register CON-0082 and CON-0083, both PROVISIONAL | candidates, provisional | — |
| 5 | A-15 (VERIFY-FIRST) | §9.6 L188 | Row (C) adds "given an injective content-derived act identity (K2; Analysis 2 step 1)", plus a marker | A, adapted (the step pointer is P; "injective" is A's own text, REPORT-A L34; **corrected in revision 1**, verifier #5) | §9.6 L117 (K2), L122 (step 1), L126, L216 ("given a content-derived global act identity … unless K4 holds") | given K2 | The map's "unless K4" is at L432 (row 26). |
| 6 | A-11 (VERIFY-FIRST) | §9.7 L15 | "Counted as one further line of support" becomes "*A further line, not shown independent of §1.14.1's* (shared origin not excluded; … §8.6 C3, CON-0127)", with the old text kept in the marker | A, adapted (adds the §8.6 C3 and CON-0127 citation) | §8.6 C3, L62 (S0091 L715). **A cited "§8.6 C3 L68", which is wrong:** the quote is at L62. The edit cites §8.6 C3 and CON-0127 without a line number. | not shown independent | Same wording at §9.8 L15–16 (#12) and at the §9.7 L120 heading (#10). |
| 7 | A-01 (APPLY, high) | §9.7 L32 | "what is shown" now carries step 4's premise and its fallback ("only that the applications compute the same function on the records held") | A, adapted: plain-language form of A's premise text | §9.7 L86 (step 4 "a sketch under that unstated premise; without that premise only extensional equality follows"); §10.5 L246, L318; §9.20 L65 | under step 4's premise | Same premise at L94, L111, L133, index L17, map L433, CON-0173, CON-0138 and summary L16. |
| 8 | A-01 | §9.7 L94 | Adds "and under step 4's premise (… L86)" and "without that premise only extensional equality follows, the same evaluator function on the records held", plus a marker | A | as #7 | as #7 | — |
| 9 | A-01 | §9.7 L111 | "step 4" becomes "step 4 (under that step's premise, L86)" | P (short form) | as #7 | as #7 | — |
| 10 | A-11 | §9.7 L120 (heading §9.7.6) | "(Src; Int; a second line)" becomes "(Src; Int; a line not shown independent of §1.14.1's)" | A, adapted: A proposed dropping "a second line"; P keeps the parenthesis with the corrected qualifier | as #6 | as #6 | `mechanical_checks` dups: 0. The heading number is unchanged. |
| 11 | A-01 | §9.7 L133 (result 4) | "Under K3 and K5" becomes "Under K3, K5 and step 4's premise (L86)", with the fallback and a marker | A | as #7 | as #7 | — |
| 12 | A-11 | §9.8 L15, L16 | "a further line not shown independent", citing §8.6 C3 and CON-0127 | A, adapted (as #6) | as #6 | as #6 | — |
| 13 | A-06 (VERIFY-FIRST) | §9.8 L50 (Lemma D) | Adds the premise "θ(u) is fixed by a stated meta-evaluator or root for policy items (F31, L68)" | A, adapted ("for policy items" and the L68 pointer are P) | §9.8 L58–59 (proof step 3), L68, L98 (result 1 names F31); CON-0177 meaning ("regress F31") | — | Register CON-0177, map L418 and result 1 already carry F31 (§4). |
| 14 | A-05 (VERIFY-FIRST) | §9.9 L40 (iv) | "a versioned policy f_u" becomes "a versioned policy f_{x,u} of the relying party x" | A | §9.9 L36–46 (T1's formula uses f_{x,u} and "accepted by x") | — | CON-0160 meaning aligned (§1.3) |
| 15 | A-05 | §9.9 L42 (vi) | Adds "or outcomes be **accepted by x** under f_{x,u} (a premise)", plus a marker | A (A's first option, not "drop accepted") | as #14 | a premise | as #14 |
| 16 | A-12 (VERIFY-FIRST) | §9.9 L118 | "S0630 is beyond the reading position" becomes "S0630 has since been read too, at §8.166 C2–C3 (window C172); the comparison with its list is open likewise" | A, adapted (window number added) | §8.166 header (window C172; S0630); C2, C3 | comparison open | The TODO T9-01 half of A-12 is **deferred to Part 3** (§3). |

### 1.2 Index, summary and map (restatements)

| # | Finding | Site | Change | Origin | Read | Qualifier carried |
|---|---|---|---|---|---|---|
| 17 | A-12 | 09.00 L3 | S0630 read at §8.166 C2–C3 | A, adapted | as #16 | comparison open |
| 18 | A-10 (APPLY) | 09.00 L11 | "(closed reading)", twice | A | §9.1 C1, C6 heads | closed reading |
| 19 | A-09 (APPLY) | 09.00 L15 | "a two-valued response cannot fire on an undecidable condition, and a rule with an 'unknown' clause acts there (CON-0270, provisional)", plus a marker giving the old text | A, adapted (adds the "unknown" clause from §9.5.4) | §9.5 L32–34, L57 | two-valued only |
| 20 | A-01, A-02 (APPLY, high) | 09.00 L17 | Row 9.7: necessary (definitional); execution delegable only for a defined CE (CE* on D, Θ_f) under §9.7.5's four conditions; uninformative, not uncomputable; result 4 under K3, K5 and step 4's premise | A (A-02's text; A-01's premise) | §9.7.5 L98; §9.7.9 L152, L158; §9.13 (CE*) | as #7; "only for a defined CE" |
| 21 | A-07 (APPLY) | 09.00 L18 | "state history decomposes … conditional (CE*, F26, F31), for cuts crossing no recorded loss that drops identities"; act history not derived | A | §9.8 L98 (result 1) | conditional; the cut restriction |
| 22 | A-08 (APPLY) | 09.00 L19 | "trust in a source (T-a) as an assessment" | A | §9.9.3 | T-a only |
| 23 | A-14 (APPLY) | 09.00 L40 | The K5 pointer becomes §9.7.4 | A | §9.7.4 at L72 (K5, CON-0143) | — |
| 24 | A-13 (VERIFY-FIRST) | 09.00 L41 | Homonym "kernel candidate": §9.1 C6, an instance of the type tested by Kernel′; §9.6.2, a capability that is necessary and not delegable | A, adapted ("tested by Kernel′" is P) | §9.1 C6 (L88 onward); §9.6.2 L46–79, L75 ("a kernel candidate only if it is necessary and not delegable") | — |
| 25 | A-14 | 09.00, **new line after L41** | "Further forward terms": EF (§9.19; used at §9.5 L44); A1 recognized (§9.12; used at §9.8 L46); P-loss (§9.11 L77; derived at §9.16 R5; used at §9.8 L118) | A, adapted (homes and use lines are P) | EF: §9.19 L80, L394 (U5 (a) decided), used at §9.5 L44. A1 recognized: §9.12 L62, used at §9.8 L46. P-loss: §9.11 L77, L82, L109; §9.16 R5 L343, L353; used at §9.8 L118. | — |
| 26 | A-10 | 09.SUMMARY L8 | closed reading; CON-0100 INVALID as the kernel type; C6 (CON-0183) provisional | A | as #18 | closed reading; provisional |
| 27 | A-01, A-02 | 09.SUMMARY L16 | as #20 | A | as #20 | as #20 |
| 28 | A-07 | 09.SUMMARY L18 | as #21 | A | as #21 | as #21 |
| 29 | A-08 | 09.SUMMARY L19 | as #22 | A | as #22 | as #22 |
| 30 | A-10 | THEORY-MAP L180 | "(closed reading)" | A | as #18 | closed reading |
| 31 | A-18 (VERIFY-FIRST) | THEORY-MAP L431 | "restricted at turn 4: CE* on D for Θ_f is a function" | A, adapted (word order) | §9.7 L131 (result 2's restriction); §9.13 R1 | restricted |
| 32 | A-15 | THEORY-MAP L432 | adds K2, "unless K4" | A | as #5 | given K2; unless K4 |
| 33 | A-01 | THEORY-MAP L433 | step 4's premise | A | as #7 | as #7 |

### 1.3 Register (`CONCEPT-REGISTER.tsv`)

| # | Finding | Row · column | Change | Origin | Note |
|---|---|---|---|---|---|
| 34 | A-01 | CON-0173 · meaning | "under K3 and K5" becomes "under K3, K5 and §9.7 step 4's premise (…)"; adds the fallback "(without that premise, only the same evaluator function on the records held)" | A | — |
| 35 | A-01 | CON-0138 · meaning | "its definition and parameters need a common, versioned value (home open)" becomes "its definition, coverage relation, root and the policy values shown to change answers need a common, versioned value under K3, K5 and §9.7 step 4's premise (without it, only the same function on the records held; home open)" | A ("the policy values shown to change answers"); the premise clause is P, for consistency with #34 | — |
| 36 | A-03 | CON-0183 · meaning | tuple with out: "(𝒮, X, M, G, I_S, I_T, I_R, out, Req), out the reply map of result 8" | A | **status PROVISIONAL kept (Q3)** |
| 37 | A-05 | CON-0160 · meaning | f_u becomes f_{x,u}; "adjudicated outcomes" becomes "outcomes … adjudicated or accepted by x"; "a versioned policy f_{x,u} of the relying party x (H3)"; adds "or acceptance by x under f_{x,u} (a premise)" | A | role "core" unchanged; A-17c carried (§3) |
| 38 | A-16 | CON-0269 · meaning, sources | meaning as #3. Sources "S0049 L126-127" become "S0049 L119-127". | A, adapted, as #3 | — |
| 39 | A-17a (VERIFY-FIRST) | CON-0269 · role | (empty) becomes "application (…, A-17a)" | A | Checked against the role criteria (ROLE-CLASSIFICATION-PROPOSAL §2). Criterion 1, removal: R3 finds no settled result citing CON-0269; its citers are its own section, its INVALID parent row and the index. Criterion 2, object: one named engine. |
| 40 | A-17a | CON-0270 · role | (empty) becomes "supporting/example (…, A-17a)" | A | Criterion 1: no settled result cites it (R3: its own section, its parent row and the index). Criterion 3: an instance of §2.8.3. |
| 41 | A-17b (VERIFY-FIRST) | CON-0117 · role | "record of the estate" becomes "record of the estate (the report) + supporting/example (the mapping to §0.7, §1.16.6) (split)" | A | Tie rule: a claim that records the estate *and* maps it to D is split. This follows the precedent of CON-0105. |
| 42 | — | history column of CON-0117, CON-0138, CON-0160, CON-0173, CON-0183, CON-0269, CON-0270 | one dated entry each: "2026-12-04 consolidation S0685–S0723 settlement, Part 1: …" | P | — |
| 43 | T50 | reviewed column, A's 30 verdicts | Each row gets "consolidation S0685–S0723: \<A's verdict\> (reviewer A; one reviewer; not re-adjudicated by the integration)", in the pattern used at S0597–S0647. The 11 INVALID rows get "INVALID, checked as restated". CON-0160 gets "(core doubtful, A-17c, carried)". | P (fixed pattern) | Verdicts are copied from REPORT-A §2 |
| 44 | T51 / Q3 | reviewed column, CON-0183 and CON-0270 | "…: VALIDATED (…) (reviewer A; one reviewer; not re-adjudicated by the integration); register PROVISIONAL kept (the Principal, Q3, 2026-12-04)" | the Principal's decision | **status column unchanged (PROVISIONAL)** for both |

The register was edited by a script. Each cell edit asserted that its target text occurs exactly once. The script ran on a copy first. A cell-by-cell comparison found 46 changed cells and no others (47 after revision 1, #57). All 279 rows still parse with 14 columns.

### 1.4 Revision 1: corrections and new edits after the first Part 1 verifier

Origin "V" = the verifier's exact fix (VERIFIER-REPORT-PART-1.md §1 or §3), used as written. Markers added by the Professor are named. Every site was read in the working book and checked against the home the verifier cites before editing.

| # | Corrects / source | Site | Change | Origin | Home checked |
|---|---|---|---|---|---|
| 45 | #7 (faithful in part) | §9.7 L32 | adds "under K3 and the stipulation K5 and" before "under step 4's premise" | V (§1 #7) | §9.7 L94, L133 ("under K3, K5"); K5 a stipulation at §9.7.4 (index L40) |
| 46 | #25 (faithful in part) | 09.00 L42 | "derived at §9.16 R5" becomes "derived at §9.16 R5 for kinds whose required fields carry what they consumed, once such a kind is admitted, L353" | V (§1 #25) | §9.16 L353 |
| 47 | #30 (faithful in part) and §3 item 3 (A-04) | THEORY-MAP L180 | second occurrence: "holds, under the closed reading, for state and transition invariants, fails for trace invariants in general, and holds again when a history variable carries them … (sufficient conditions; …)" | V (§1 #30 combined with §3 item 3); marker P | §9.1 L112 (result 4), L113 (result 5) |
| 48 | §3 item 1 (A-04) | 09.00 L11 | "only through an append-only history variable" becomes "when carried by an append-only history variable (C6 result 5, sufficient conditions)" | V; marker P | as #47 |
| 49 | §3 item 2 (A-04) | §9.1 L40 | "fails for trace invariants unless they are carried by …" becomes "fails for trace invariants in general (result 4), and holds again for trace invariants carried by … (result 5: sufficient conditions, of which (ii) cannot be dropped)" | V; marker P | as #47 |
| 50 | §3 item 6 (A-01) | §9.6 L41 | appends "(under §9.7 step 4's premise; without it, only the same evaluator function on the records held)" | V; marker P | §9.7 L86 |
| 51 | §3 item 7 (A-01) | §9.6 L133 | inserts "(under §9.7 step 4's premise, L86; without it, only the same evaluator function on the records held)" after "rule and value set" | V; marker P | §9.7 L86 |
| 52 | §3 item 8 (A-01) | §9.6 L215 | "What follows is" becomes "What follows, under §9.7 step 4's premise, is … (without it, only the same evaluator function on the records held; …)" | V; marker P (inside the parenthesis) | §9.7 L86 |
| 53 | §3 item 9 (A-01) | THEORY-MAP L141 (F22) | inserts "(under §9.7 step 4's premise; …)" after "versioned rule" | V; marker P | §9.7 L86 |
| 54 | §3 item 10 (A-06) | §9.8 L22 | appends to "the rules used to evaluate it are pinned": "given a defined evaluator (CE* on D, for Θ_f), the order at ties (F26) and a root fixing the policy in force (F31)" | V; marker P | §9.8 L50 (Lemma D's premises) |
| 55 | §3 item 11 (A-05) | §9.9 L123 | "(vi) is adjudication, whose regress" becomes "(vi) is adjudication or acceptance by x under f_{x,u}, whose adjudication regress" | V; marker P | §9.9 L42 (#15) |
| 56 | §3 item 12 (A-05) | §9.9 L22 | appends "or the relying party accepts them under its own policy (a premise)" | V; marker P | §9.9 L42 |
| 57 | §3 item 14 (A-09) | register CON-0270 · term; history | term "a response needs a detectable, owned state (restricted)" becomes "a two-valued response cannot fire on an undecidable condition (restricted form of CON-0118)"; the Part 1 history entry gets "; term restated (A-09, Part 1 verifier §3)" | V (term); P (history) | §9.5 C4 head (L32); no other file cites the old term except CON-0118's own row (as stated, kept) |
| 58 | verifier §4 (09.99 DOES NOT MEET) | 09.99 L124 and L125–L148 | L124's last two cells now point to the rows below for section text and to §2a here for the index, summary, map and register; 24 rows added, one per section-text line, columns "Note removed from the prose (verbatim)" = the frozen copy's line and "Now reads" = the working line, with "\|" escaping table bars | V (§4 fix); rows generated by line comparison, not retyped | 4 columns in every row (checked) |

| 59 | #54 (second verifier: faithful in part); the Principal 14:38:05Z | §9.8 L22 | "the order at ties (F26) and a root fixing the policy in force (F31)" becomes "the order at ties (F26), a root fixing the policy in force (F31), and a cut that crosses no recorded loss which drops identities" | V2 (second verifier §1 #54), verbatim | §9.8 L50, L98 |
| 60 | #56 (second verifier: faithful in part); the Principal 14:38:05Z | §9.9 L22 | ", and that regress ends at a root set by an act, or the relying party" becomes " (and that regress ends at a root set by an act), or the relying party": (A∧R)∨B, acceptance an alternative to adjudication as in (vi) | V2 (second verifier §1 #56), verbatim | §9.9 L42 |

09.99 L142 and L144 ("Now reads") were regenerated from the working lines after #59 and #60 (checked equal by script).

The verifier's observation on the CON-0173 term (no premise in a short label) is **not edited**: the meaning cell carries the premise, and the verifier gives it as an observation, not a defect.

## 2. Before and after, verbatim

Before is taken from `BOOK-UNDER-REVIEW/` (the frozen copy). After is the working book. The text was generated by `difflib` line comparison, and register cells by `csv` comparison. Nothing was retyped.

*(See §2a below. It is long and comes after the dispositions, so the record reads first.)*

## 3. Non-edit dispositions

| Item | Disposition | Reason |
|---|---|---|
| A-17c: CON-0160 "core doubtful" | **CARRIED** (T38), not edited | The integration marked it CARRY: role kept "core"; recorded in the reviewed column. It goes to the carry list (item 5) for the next consolidation reading Ch. 9. A's confidence was medium, and R3 counts explicit citations only. |
| A-12, second half: add S0630 to TODO T9-01's next action | **DEFERRED to Part 3** | `chapter_09/TODO.md` is a Part 3 file (proposal §11). It will be done there and recorded in STAGE2-PART-3. |
| A-03 at §9.20 L24: the tuple restated without out | **DEFERRED to Part 3** | §9.20 is a Part 3 file. R3 found it (§4, rows 1–2 of the restating lines). |
| A's anchor "§8.6 C3 L68" (A-11) | **CORRECTED in use** | The quote is at §8.6 L62 (S0091 L715). The edits cite §8.6 C3 and CON-0127 without a line number. |
| A's R3 note "register L143 to correct" (A-01) | **NOT EDITED** | L143 is CON-0142's INVALID **as-stated** meaning. It records the claim as it was stated. Its restated form, CON-0173, is the row that was corrected (#34). Editing an as-stated row would falsify the record. |
| THEORY-MAP L379: "a two-valued response cannot fire on an undecidable condition `[CON-0118 ✗ as "inert"]`" | **NOT EDITED; noted** | The text states the restricted form correctly. The line lacks a CON-0270 tag. It is outside A's sites and the approved Part 1 lines, and is noted for the verifier and the carry list. |
| Map L141 (A-13's list) | **NOT EDITED** | A-13's correction is the index homonym entry (#24). Line 141 is the F22 row of the fork table, and A-13 lists it as an occurrence, not a defect. |
| Index line shift | **RECORDED** | One line inserted after L41 (#25). The index had 42 lines, so only the old L42 (now L43) moves. A search of the book, the map, the register, the outline and the TODO for citations of index lines from L42 onward found none in Ch. 9's index. The two hits are Ch. 8 index lines. |
| 09.99 change-log form | **REVISED in revision 1** (#58) | The verifier found the first form did not meet v1.6 §6.5 item 1: Ch. 9's change log is open, so section-text before and after belong in 09.99. 24 verbatim rows added; the index, summary, map and register stay in this record (§2a), under the rule's second clause. |
| §9.11 L27, L43: "only inside (C6) result 5's class" (A-04) | **ROUTED to Part 2** | §9.11 is a Part 2 file. The verifier's fix (§3 item 4: delete "only", giving "inside C6 result 5's class (sufficient)") goes to Part 2 with its own change-record line. |
| THEORY-MAP L396: acceptance disjunct missing (A-05) | **CARRY** | Not an approved Part 1 line (verifier §3 item 13; GE routing). |
| THEORY-MAP L161 (F17) and BOOK-OUTLINE L169: "only for state and transition invariants" (deny result 5; pre-existing) | **CARRY** | Pre-existing; not approved Part 1 lines (verifier §3 item 5; GE routing). |
| CON-0173 term without the premise | **NOT EDITED** | A short label; the meaning carries the premise (verifier: observation only). |

## 4. R3 (`inbound_citations.py`, default root = working book)

**Runs:**
- `python3 -I tmp/tools/inbound_citations.py "§9.1 C6" CON-0183 CON-0173 CON-0138 CON-0160 CON-0177 CON-0269 CON-0270 CON-0117`: 238 lines.
- `… "§9.4 C4"`: 77 lines.
- Together: **315 output lines, each given a disposition below.**
- Revision 1 rerun (same targets, one per argument as the verifier ran them): **327 lines**, the 315 plus 12 at 09.99 L124–L128 (this settlement's own rows; table rows 316–327). Rows 50, 51, 65, 66, 69, 178, 179 and 209 are revised after the verifier's §5 (the verifier numbered its rerun differently: its #180 and #214 are this table's rows 178 and 209, by file and line).

**Edits made because of R3:** none beyond the approved sites. Every line that restates a corrected wording is either one of the sites edited above or §9.20 L24, which is deferred to Part 3.

**Method:**
- The concept lines of CON-0183, CON-0173, CON-0138, CON-0160, CON-0177, CON-0269, CON-0270 and CON-0117 (table rows 162–238) were read by hand.
- The 161 lines of **§9.1 C6** (69 claim, 9 concept, 83 section-only; rows 1–161) were checked by pattern against the full line, not read whole. The patterns are the old tuple `I_R, Req)` and "(ii) … necessary". Its 9 concept lines (rows 70–78; §8.103 L3, L15, L78; register L106, L111, L112, L184, L189; BOOK-OUTLINE L168) were read in R3's excerpt and checked by pattern on the full line. None restates the tuple or condition (ii). L184 is CON-0183 itself, edited (#36).
- A whole-book search for both old forms found only §9.20 L24.
- The **§9.4 C4** section-only lines (70) cite §9.4 or its other claims. Their disposition is by kind.
- The two claim lines and five concept lines were read by hand.

### 4a. Disposition table

(Appended below, after §2a.)

## 5. Mechanical checks (working book, after the edits; copy, before)

| Check | Before (copy) | After (working) |
|---|---|---|
| `register_home_check.py` | 254 rows with a section home; flags 0 (H1–H4 0); untagged 5 | the same (first run and revision 1) |
| `mechanical_checks.py --files` (the 8 section files and 09.SUMMARY; revision 1 adds 09.99) | refs resolved 571, unresolved 0; dups 0 | revision 1, with 09.99: refs resolved 906, unresolved 0; dups 0 (first run without 09.99: refs resolved 591, unresolved 0; dups 0) |
| `corpus_quote_check.py` (the 8 section files) | — | 09.04: 20 found; 09.05: 12; 09.06: 14; 09.07: 15; 09.08: 20; 09.09: 13; **0 not found** (first run and revision 1) |

## 6. For the verifier (revision 1: for the second verifier, #45–#58, the revised R3 rows 50, 51, 65, 66, 69, 178, 179, 209 and 316–327, and the corrected #5 origin; and #39–#41 against the role criteria file)

**Edits where the Professor's wording goes beyond A's proposal:**
- #3 (A-16): the S0049 quotations;
- #5 (the step pointer only; "injective" is A's, corrected in revision 1);
- #9 (short form);
- #10 (heading kept, qualifier changed);
- #13 ("for policy items", L68);
- #24 ("tested by Kernel′");
- #25 (the homes);
- #35 (the premise clause in CON-0138).

**Carry candidates found in Part 1:** THEORY-MAP L379 (no CON-0270 tag); THEORY-MAP L396 (acceptance disjunct); THEORY-MAP L161 and BOOK-OUTLINE L169 (deny result 5, pre-existing). **Routed to Part 2:** §9.11 L27, L43.

**Not done in Part 1, by design:** the A-12 TODO half and §9.20 L24 (Part 3).

*Traceability:*
- SETTLEMENT-PROPOSAL.md §11 (Part 1); TRACEABILITY.tsv T34–T38, T50, T51;
- REPORT-A.md (sha256 in SHA256-REPORT-A.txt);
- the Principal's decision 2026-12-04T13:49:20Z (`d9e72d487`).

---

## 2a. Before and after, verbatim

*(Regenerated in revision 2 from the frozen copy and the working book.)*

### `manuscript/chapter_09/09.00-index.md`

**replace: copy L3–3 → working L3–3**
- before L3:

  > *RESEARCH-PURPOSE deliverable 5: what kind of object the kernel is, and whether a kernel that meets the requirements exists. Opened 2026-10-19. The chapter starts from the Principal's direction (EXT-008, EXT-010, EXT-011, EXT-015; external, not corpus) and the extraction review's finding that its scaffold, as written, is degenerate. Corpus sources on the kernel: S0167 read at §8.24 C8 (its five verbs tested at §9.10.5 R3), S0357 at §8.83 C3, C5; others (S0630 among them) enter when read (consolidation S0353–S0377 A-07).*
- after L3:

  > *RESEARCH-PURPOSE deliverable 5: what kind of object the kernel is, and whether a kernel that meets the requirements exists. Opened 2026-10-19. The chapter starts from the Principal's direction (EXT-008, EXT-010, EXT-011, EXT-015; external, not corpus) and the extraction review's finding that its scaffold, as written, is degenerate. Corpus sources on the kernel: S0167 read at §8.24 C8 (its five verbs tested at §9.10.5 R3), S0357 at §8.83 C3, C5, S0630 at §8.166 C2–C3; others enter when read (consolidation S0353–S0377 A-07; S0630 updated at the consolidation S0685–S0723, A-12).*

**replace: copy L11–11 → working L11–11**
- before L11:

  > | 9.1 | `09.01-kernel-scaffold.md` | the kernel scaffold: preservation with refusal, required capabilities; existence decided by one check; a finite test (∅, refuse, noop fail; minimal kernels depend on the pool); **C6, the kernel type**: input origin, guards, transition and trace invariants; existence by one check for state and transition invariants, and for trace invariants only through an append-only history variable |
- after L11:

  > | 9.1 | `09.01-kernel-scaffold.md` | the kernel scaffold: preservation with refusal, required capabilities; existence decided by one check (closed reading); a finite test (∅, refuse, noop fail; minimal kernels depend on the pool); **C6, the kernel type**: input origin, guards, transition and trace invariants; existence by one check (closed reading) for state and transition invariants, and for trace invariants when carried by an append-only history variable (C6 result 5, sufficient conditions) *(closed reading carried at the consolidation S0685–S0723, A-10; "only through" restated as sufficient, A-04, Part 1 verifier §3)* |

**replace: copy L15–15 → working L15–15**
- before L15:

  > | 9.5 | `09.05-a-recorded-rule-must-reach-the-actor.md` | a recorded rule must reach the session that acts; responses need a detectable state (provisional) |
- after L15:

  > | 9.5 | `09.05-a-recorded-rule-must-reach-the-actor.md` | a recorded rule must reach the session that acts; a two-valued response cannot fire on an undecidable condition, and a rule with an "unknown" clause acts there (CON-0270, provisional) *(restated at the consolidation S0685–S0723, A-09: was "responses need a detectable state", CON-0118's INVALID form)* |

**replace: copy L17–19 → working L17–19**
- before L17:

  > | 9.7 | `09.07-boundary-test-the-evaluator.md` | boundary test of the evaluator of standing (theory turn 2): necessary; definition and policy parameters kernel, execution delegable; not computable from the present record (provisional) *(consolidation S0201–S0225: "definition and policy parameters kernel" is CON-0142's form, INVALID; result 4: a common, versioned value of the values shown to change answers, a kernel home not shown, CON-0173; N7, A-04)* |
- before L18:

  > | 9.8 | `09.08-is-history-a-primitive.md` | theory turn 3: history derived from record properties H1′, H2, H3 (their independence refuted, CON-0148 INVALID); Lemma D (CON-0177), for cuts that cross no recorded loss which drops identities; the record a missing candidate primitive (provisional; superseded in frame by deliverable 1 (ii), §9.22 L161 (consolidation S0503–S0527, A-07)) *(row restated at the consolidation S0353–S0377, A-01, A-04)* |
- before L19:

  > | 9.9 | `09.09-is-trust-a-primitive.md` | theory turn 4: trust as assessment, a conditional reduction (CON-0160), five laws; the residual trust assumption *(consolidation S0201–S0225: restated as CON-0182, and occurrence is a world assumption under §9.16 R7, provisional; N8)* *(row restated at the consolidation S0353–S0377, A-01, A-03: "derivable" was refuted at §9.9.11; CON-0161's INVALID form is "does not reduce, dischargeable"; "a candidate axiom" was §9.9.5's own wording, classified a world assumption under the provisional R7)* |
- after L17:

  > | 9.7 | `09.07-boundary-test-the-evaluator.md` | boundary test of the evaluator of standing (theory turn 2): necessary (given the Principal's act; definitional); execution delegable only for a defined CE (CE* on D, for Θ_f, §9.13) under §9.7.5's four conditions; on the present record uninformative, not uncomputable; result 4 under K3, K5 and step 4's premise (provisional) *(restated at the consolidation S0685–S0723, A-01, A-02: "execution delegable" and "not computable" were forms §9.7.9 lists as not holding)* *(consolidation S0201–S0225: "definition and policy parameters kernel" is CON-0142's form, INVALID; result 4: a common, versioned value of the values shown to change answers, a kernel home not shown, CON-0173; N7, A-04)* |
- after L18:

  > | 9.8 | `09.08-is-history-a-primitive.md` | theory turn 3: state history decomposes into the record properties H1′, H2, H3 and the evaluator, conditional on CE (CE* on D, Θ_f), F26 and F31, act history not derived *(restated at the consolidation S0685–S0723, A-07: was "history derived from record properties")* (their independence refuted, CON-0148 INVALID); Lemma D (CON-0177), for cuts that cross no recorded loss which drops identities; the record a missing candidate primitive (provisional; superseded in frame by deliverable 1 (ii), §9.22 L161 (consolidation S0503–S0527, A-07)) *(row restated at the consolidation S0353–S0377, A-01, A-04)* |
- after L19:

  > | 9.9 | `09.09-is-trust-a-primitive.md` | theory turn 4: trust in a source (T-a) as an assessment *(scope carried at the consolidation S0685–S0723, A-08)*, a conditional reduction (CON-0160), five laws; the residual trust assumption *(consolidation S0201–S0225: restated as CON-0182, and occurrence is a world assumption under §9.16 R7, provisional; N8)* *(row restated at the consolidation S0353–S0377, A-01, A-03: "derivable" was refuted at §9.9.11; CON-0161's INVALID form is "does not reduce, dischargeable"; "a candidate axiom" was §9.9.5's own wording, classified a world assumption under the provisional R7)* |

**replace: copy L40–41 → working L40–42**
- before L40:

  > - **K1–K5** in §9.6–§9.7 belong to the boundary tests (K1 and K2 are assumptions, K5 a stipulation, §9.6.4, CON-0143); **S0357's K1–K8** (§8.83 C3) are a third list, a source's. **Delegation** has two senses: relocating a capability (§9.6.4) and delegating authority (§9.7; §1.13.3 (d)) *(consolidation S0353–S0377 A-10)*; **K1–K7** in §9.15 are kernel assumptions (§9.16 L57 tells them apart). **L1–L5** in §9.9 are trust laws; **L1a–L11** in §9.15 are legitimacy assumptions. "§9.15 L10" names an assumption; "§9.16 L79" names a line. **R1–R5** in §9.10.5 are rivals; **R1–R4** in §9.11 are results.
- before L41:

  > - **Homonyms:** "soundness" and "completeness" (§9.7 L113–114, an implementation's conformance to CE; §9.8 H4, H5, the record–world relation; "completeness up to the cut", a third sense) (consolidation S0503–S0527, A-13); "coupling" (§9.14.2, a constraint on the outcome space; §9.18, a dependence of standing on evidence entries); "safe" (§9.6, safe delegation; §9.13 v5 and §9.17 R4, a "safe direction"); "attestation" (§9.17, the kernel's attestation of acceptance; §9.15, the authentication status; §9.18, the class "not attested"); "owner" (§9.13 and §9.16, a grant's owner application; §9.17, a store's owner application); "recorder" (§9.15, §9.16 R2) against the recording application (§9.16 L319; N1, T9-18).
- after L40:

  > - **K1–K5** in §9.6–§9.7 belong to the boundary tests (K1 and K2 are assumptions, §9.6.4; K5 a stipulation, §9.7.4, CON-0143 *(pointer corrected at the consolidation S0685–S0723, A-14)*); **S0357's K1–K8** (§8.83 C3) are a third list, a source's. **Delegation** has two senses: relocating a capability (§9.6.4) and delegating authority (§9.7; §1.13.3 (d)) *(consolidation S0353–S0377 A-10)*; **K1–K7** in §9.15 are kernel assumptions (§9.16 L57 tells them apart). **L1–L5** in §9.9 are trust laws; **L1a–L11** in §9.15 are legitimacy assumptions. "§9.15 L10" names an assumption; "§9.16 L79" names a line. **R1–R5** in §9.10.5 are rivals; **R1–R4** in §9.11 are results.
- after L41:

  > - **Homonyms:** "soundness" and "completeness" (§9.7 L113–114, an implementation's conformance to CE; §9.8 H4, H5, the record–world relation; "completeness up to the cut", a third sense) (consolidation S0503–S0527, A-13); "coupling" (§9.14.2, a constraint on the outcome space; §9.18, a dependence of standing on evidence entries); "safe" (§9.6, safe delegation; §9.13 v5 and §9.17 R4, a "safe direction"); "attestation" (§9.17, the kernel's attestation of acceptance; §9.15, the authentication status; §9.18, the class "not attested"); "owner" (§9.13 and §9.16, a grant's owner application; §9.17, a store's owner application); "recorder" (§9.15, §9.16 R2) against the recording application (§9.16 L319; N1, T9-18); "kernel candidate" (§9.1 C6, an instance of the type tested by Kernel′; §9.6.2, a capability that is necessary and not delegable) *(consolidation S0685–S0723, A-13)*.
- after L42:

  > - **Further forward terms** *(consolidation S0685–S0723, A-14)*: **EF** (§9.19; used at §9.5 L44); **A1 recognized** (§9.12; used at §9.8 L46); **P-loss**, a loss entry keeps the identities of the acts the removed entries consumed (§9.11 L77; derived at §9.16 R5 for kinds whose required fields carry what they consumed, once such a kind is admitted, L353; used at §9.8 L118).

### `manuscript/chapter_09/09.01-kernel-scaffold.md`

**replace: copy L40–40 → working L40–40**
- before L40:

  > - *Scope:* the closed reading (C1), where mechanisms only add transitions. Under the guard reading, step 2 fails, because a guard removes transitions. For transition and trace invariants, see C6 results 3–5: C3 holds for transition invariants and fails for trace invariants unless they are carried by a history variable that is empty at s₀, never shrinks, and is read and written by every mechanism that consumes acts.
- after L40:

  > - *Scope:* the closed reading (C1), where mechanisms only add transitions. Under the guard reading, step 2 fails, because a guard removes transitions. For transition and trace invariants, see C6 results 3–5: C3 holds for transition invariants, fails for trace invariants in general (result 4), and holds again for trace invariants carried by a history variable that is empty at s₀, never shrinks, and is read and written by every mechanism that consumes acts (result 5: sufficient conditions, of which (ii) cannot be dropped) *(restated at the consolidation S0685–S0723, A-04, Part 1 verifier §3: was "fails … unless")*.

**replace: copy L92–92 → working L92–92**
- before L92:

  > - **The type.** A kernel candidate is (𝒮, X, M, G, I_S, I_T, I_R, Req):
- after L92:

  > - **The type.** A kernel candidate is (𝒮, X, M, G, I_S, I_T, I_R, out, Req), with out the reply map of result 8 *(out added to the tuple at the consolidation S0685–S0723, A-03: the list below already names replies)*:

**replace: copy L113–113 → working L113–113**
- before L113:

  >   5. **What restores it (general, with three conditions; a reduction to result 3).** A trace invariant that is a safety property can be stated as a transition invariant over a state that carries the needed history (a **history variable** H; here, the set of consumed acts). Uniqueness then becomes the transition rule T3: a step that consumes an act needs it outside H and adds it to H. C3 holds again for the class of mechanisms that satisfy T3, provided (i) **H is empty at s₀**, (ii) **H never shrinks**: no step of any mechanism removes from it, and (iii) every mechanism that consumes acts reads and writes H. *Proof:* once consumed, an act stays in H by (ii), and a consuming step needs it outside H, so no run consumes it twice; with (i) this holds from the first step. Then P_R follows from P_T, and result 3 applies. **Condition (ii) is necessary:** clear_used, which empties H and consumes nothing, satisfies (iii) and uniqueness alone, yet with record, grant and revoke it lets a run consume one act twice (checked). In the model, the class satisfying T3 is derived (record, grant, revoke, refuse, noop), every union in it keeps uniqueness, and existence in it is decided by the one check. *Ext:* history variables are the established device of Abadi and Lamport (1991) for refinement mappings; the reduction of a safety trace property to an invariant over an augmented state is **established**. What is the book's own is only the application to sets of mechanisms and the three conditions as a premise of C3. Uniqueness, append-only and origin are safety properties. I-1(GKC) is one if "silently" means "without a recorded act". Whether every trace invariant the kernel needs is a safety property is open.
- after L113:

  >   5. **What restores it (general, with three conditions; a reduction to result 3).** A trace invariant that is a safety property can be stated as a transition invariant over a state that carries the needed history (a **history variable** H; here, the set of consumed acts). Uniqueness then becomes the transition rule T3: a step that consumes an act needs it outside H and adds it to H. C3 holds again for the class of mechanisms that satisfy T3, provided (i) **H is empty at s₀**, (ii) **H never shrinks**: no step of any mechanism removes from it, and (iii) every mechanism that consumes acts reads and writes H. *Proof:* once consumed, an act stays in H by (ii), and a consuming step needs it outside H, so no run consumes it twice; with (i) this holds from the first step. Then P_R follows from P_T, and result 3 applies. **Condition (ii) cannot be dropped from these conditions:** clear_used, which empties H and consumes nothing, satisfies (iii) and uniqueness alone, yet with record, grant and revoke it lets a run consume one act twice (checked). *(Restated at the consolidation S0685–S0723, A-04: was "necessary"; clear_used shows that (ii) is not redundant among (i)–(iii) and T3, not that every restoration of C3 needs it.)* In the model, the class satisfying T3 is derived (record, grant, revoke, refuse, noop), every union in it keeps uniqueness, and existence in it is decided by the one check. *Ext:* history variables are the established device of Abadi and Lamport (1991) for refinement mappings; the reduction of a safety trace property to an invariant over an augmented state is **established**. What is the book's own is only the application to sets of mechanisms and the three conditions as a premise of C3. Uniqueness, append-only and origin are safety properties. I-1(GKC) is one if "silently" means "without a recorded act". Whether every trace invariant the kernel needs is a safety property is open.

### `manuscript/chapter_09/09.04-invariants-that-cannot-fail.md`

**replace: copy L54–54 → working L54–54**
- before L54:

  > - **What it does not do:** the role co-location channel is a governance practice, a refusal "implemented in role behavior, invisible to the dependency structure", held "**by policy only**" [S0049 L126]. No rule about an input set can close a practice. Both channels are declared closed; neither is enforced (CON-0102).
- after L54:

  > - **What it does not do:** the source verified that the input set holds in today's engine: the gate check and the grant writer "read **only** `transitions[]` and `grants[]`" [S0049 L121]. It names two latent channels, kept apart: the Governance pen, a practice of the role that owns Governance Assurance state and is the sole Authority-State writer, a refusal "implemented in role behavior, invisible to the dependency structure", held "**by policy only**" [S0049 L126]; and storage co-location, assurance state placed in the document the engine folds, "dischargeable by one stated constraint" [S0049 L127]. No rule about an input set can close a practice. The input set holds today (verified by the source) and is declared closed against change; neither channel is enforced (CON-0102). *(Restated at the consolidation S0685–S0723, A-16: the source's verified present holding carried; the two channels, merged before as "the role co-location channel", kept apart.)*

### `manuscript/chapter_09/09.05-a-recorded-rule-must-reach-the-actor.md`

**replace: copy L51–51 → working L51–51**
- before L51:

  > - How do S0113's five conditions map onto the kinds of nothing (E1–E10, Ch. 2 §2.8.8)?
- after L51:

  > - How do S0113's five conditions map onto the kinds of nothing (E1–E8; E9 and E10 candidates, provisional, CON-0082, CON-0083; Ch. 2 §2.8.8)? *(Status carried at the consolidation S0685–S0723, A-19.)*

### `manuscript/chapter_09/09.06-boundary-test-authority-recording.md`

**replace: copy L41–41 → working L41–41**
- before L41:

  > - the **evaluator** that computes standing from the records is needed as well; it can be left to applications only if they share one versioned evaluation rule and value set, and where that rule lives is open (it is not shown to be a stronger kernel candidate than the recorder);
- after L41:

  > - the **evaluator** that computes standing from the records is needed as well; it can be left to applications only if they share one versioned evaluation rule and value set (under §9.7 step 4's premise; without it, only the same evaluator function on the records held *(consolidation S0685–S0723, A-01, Part 1 verifier §3)*), and where that rule lives is open (it is not shown to be a stronger kernel candidate than the recorder);

**replace: copy L133–133 → working L133–133**
- before L133:

  > 6. If several applications each evaluate, they agree only if they share the evaluation rule **and** the inputs. Shared inputs need the merged record (step 1). A shared rule is a **contract**. So CE is delegable only under a **common, versioned rule and value set** over a shared or mergeable record (§9.7, Analysis 2 step 4). That the rule's home is the kernel does **not** follow (§9.7.9), so this step does not make CE a stronger kernel candidate than CR-a. The order of acts is a uniqueness only where act times are absent, tied or untrusted (F26).
- after L133:

  > 6. If several applications each evaluate, they agree only if they share the evaluation rule **and** the inputs. Shared inputs need the merged record (step 1). A shared rule is a **contract**. So CE is delegable only under a **common, versioned rule and value set** (under §9.7 step 4's premise, L86; without it, only the same evaluator function on the records held) over a shared or mergeable record (§9.7, Analysis 2 step 4) *(premise carried at the consolidation S0685–S0723, A-01, Part 1 verifier §3)*. That the rule's home is the kernel does **not** follow (§9.7.9), so this step does not make CE a stronger kernel candidate than CR-a. The order of acts is a uniqueness only where act times are absent, tied or untrusted (F26).

**replace: copy L188–188 → working L188–188**
- before L188:

  > | **(C) delegated** | applications record (CR-a) and evaluate under a kernel-defined contract and evaluation rule; the kernel holds the contract only *(an option; "kernel-defined" not shown, §9.7 step 4)* | one application (K3), **or** several with no uniqueness across them (K4) |
- after L188:

  > | **(C) delegated** | applications record (CR-a) and evaluate under a kernel-defined contract and evaluation rule; the kernel holds the contract only *(an option; "kernel-defined" not shown, §9.7 step 4)* | one application (K3), **or** several with no uniqueness across them (K4), given an injective content-derived act identity (K2; Analysis 2 step 1) *(premise carried at the consolidation S0685–S0723, A-15)* |

**replace: copy L215–215 → working L215–215**
- before L215:

  > 2. **CE is not delegable as a free choice of each application.** By Analysis 2 step 6, several independent applications agree on standing only under a shared evaluation rule over a shared or mergeable record. What follows is a common, versioned rule, with its home open ("the kernel must own" does not follow, §9.7.9). Where that function runs is not yet decided.
- after L215:

  > 2. **CE is not delegable as a free choice of each application.** By Analysis 2 step 6, several independent applications agree on standing only under a shared evaluation rule over a shared or mergeable record. What follows, under §9.7 step 4's premise, is a common, versioned rule (without it, only the same evaluator function on the records held; consolidation S0685–S0723, A-01, Part 1 verifier §3), with its home open ("the kernel must own" does not follow, §9.7.9). Where that function runs is not yet decided.

### `manuscript/chapter_09/09.07-boundary-test-the-evaluator.md`

**replace: copy L15–15 → working L15–15**
- before L15:

  > - **S0916, S1414 and S2775** are three steps of the Principal's brainstorm series (AI replies), on three dates. They do not cite the knowledge-transfer set from which §1.14.1 was built. Whether they share its origin, one programme and one owner, is **not excluded**. *Counted as one further line of support*, beside §1.14.1's.
- after L15:

  > - **S0916, S1414 and S2775** are three steps of the Principal's brainstorm series (AI replies), on three dates. They do not cite the knowledge-transfer set from which §1.14.1 was built. Whether they share its origin, one programme and one owner, is **not excluded**. *A further line, not shown independent of §1.14.1's* (shared origin not excluded; a convergence whose independence cannot be established is not counted as independent corroboration, §8.6 C3, CON-0127) *(restated at the consolidation S0685–S0723, A-11: was "counted as one further line of support")*.

**replace: copy L32–32 → working L32–32**
- before L32:

  > - **Must the kernel provide it?** Several applications agree on standing if they use the same rule, the same values for the policy choices that matter, and the same order of acts. With different values for some choices (the ending policy, scope comparison, conditional acts, unevidenced acts) they disagree on some records, not on all. The book's model orders acts by when they happened, and uses one global sequence only to break ties; where act times are missing, as in this estate, that sequence is a uniqueness someone must keep. Where the rule, the choices and the order are kept is not shown; what is shown is that each needs a common, versioned value.
- after L32:

  > - **Must the kernel provide it?** Several applications agree on standing if they use the same rule, the same values for the policy choices that matter, and the same order of acts. With different values for some choices (the ending policy, scope comparison, conditional acts, unevidenced acts) they disagree on some records, not on all. The book's model orders acts by when they happened, and uses one global sequence only to break ties; where act times are missing, as in this estate, that sequence is a uniqueness someone must keep. Where the rule, the choices and the order are kept is not shown; what is shown, under K3 and the stipulation K5 and under step 4's premise (each choice's disagreements persist whatever the other choices are), is that each needs a common, versioned value; without that premise, only that the applications compute the same function on the records held *(premise carried at the consolidation S0685–S0723, A-01)*.

**replace: copy L94–94 → working L94–94**
- before L94:

  > What is shown is narrower. Under K3 and K5, the definition, the coverage relation, the root and the policy values shown to change answers (A-04) each need **a common, versioned value**; with §1.10's premise, one authoritative, versioned home.
- after L94:

  > What is shown is narrower. Under K3 and K5, and under step 4's premise (each parameter's disagreement cases stay disagreements for every value of the others, L86), the definition, the coverage relation, the root and the policy values shown to change answers (A-04) each need **a common, versioned value**; without that premise only extensional equality follows, the same evaluator function on the records held; with §1.10's premise, one authoritative, versioned home. *(Premise carried at the consolidation S0685–S0723, A-01.)*

**replace: copy L111–111 → working L111–111**
- before L111:

  > 1. its definition, coverage relation, root and policy values are the common, versioned values of Analysis 2, step 4;
- after L111:

  > 1. its definition, coverage relation, root and policy values are the common, versioned values of Analysis 2, step 4 (under that step's premise, L86);

**replace: copy L120–120 → working L120–120**
- before L120:

  > ## 9.7.6 Agreement with the brainstorm line (Src; Int; a second line)
- after L120:

  > ## 9.7.6 Agreement with the brainstorm line (Src; Int; a line not shown independent of §1.14.1's)

**replace: copy L133–133 → working L133–133**
- before L133:

  > 4. **Under K3 and K5,** the definition, coverage relation, root and the policy values shown to change answers (A-04) each need a common, versioned value; one authoritative home follows only with §1.10's premise. That any home is the kernel is **not** shown.
- after L133:

  > 4. **Under K3, K5 and step 4's premise (L86),** the definition, coverage relation, root and the policy values shown to change answers (A-04) each need a common, versioned value; without that premise, only the same evaluator function on the records held; one authoritative home follows only with §1.10's premise *(premise carried at the consolidation S0685–S0723, A-01)*. That any home is the kernel is **not** shown.

### `manuscript/chapter_09/09.08-is-history-a-primitive.md`

**replace: copy L15–16 → working L15–16**
- before L15:

  > - **S2775, S2782 and S1609** are AI replies in the Principal's brainstorm series (parts XII and XIX of one theory series; step 247 of another). **One further line**, conceptual: it draws on database and process theory and contains no observations of the estate. Whether it shares an origin with the estate's records is not excluded.
- before L16:

  > - **So the evidence base is two lines of support, with instances and arguments, not a population.** Neither line argues that history is or is not a primitive; S2782 calls event sourcing "a candidate implementation strategy, not a theorem" [S2782 L923, in meaning], and S1609 leaves both "state-only" and "history-essential" "NOT YET PROVEN" [S1609 L839–849, in meaning].
- after L15:

  > - **S2775, S2782 and S1609** are AI replies in the Principal's brainstorm series (parts XII and XIX of one theory series; step 247 of another). **A further line, not shown independent** of the estate's records, conceptual: it draws on database and process theory and contains no observations of the estate. Whether it shares an origin with the estate's records is not excluded.
- after L16:

  > - **So the evidence base is the estate's records and a further line not shown independent of them, with instances and arguments, not a population** (§8.6 C3, CON-0127) *(restated at the consolidation S0685–S0723, A-11: was "two lines of support")*. Neither line argues that history is or is not a primitive; S2782 calls event sourcing "a candidate implementation strategy, not a theorem" [S2782 L923, in meaning], and S1609 leaves both "state-only" and "history-essential" "NOT YET PROVEN" [S1609 L839–849, in meaning].

**replace: copy L22–22 → working L22–22**
- before L22:

  > "History" is on the list of the kernel's candidate primitives. This turn asks whether it is one. It separates two things the word covers: **state history**, "what standing did item c have at time t, as the record stood at time s?", and **act history**, "what happened, and who authorized it?". State history can be computed from the record if the record has some properties: every change to it is itself an entry, it carries two orders (when an act happened and when it was recorded), and the rules used to evaluate it are pinned. A truthful history needs more: every entry reports an act that really happened and was performed by someone entitled to it, and every act has an entry or a recorded absence. Those two conditions cannot be checked from inside the record. Whether this makes history a primitive depends on how the book's own "authority" and "policy" are read: as the book defines them, they already include parts of it. So "history" is a bundle of record properties, not an atom; whether it is a separate primitive, or part of authority and policy, is open.
- after L22:

  > "History" is on the list of the kernel's candidate primitives. This turn asks whether it is one. It separates two things the word covers: **state history**, "what standing did item c have at time t, as the record stood at time s?", and **act history**, "what happened, and who authorized it?". State history can be computed from the record if the record has some properties: every change to it is itself an entry, it carries two orders (when an act happened and when it was recorded), and the rules used to evaluate it are pinned, given a defined evaluator (CE* on D, for Θ_f), the order at ties (F26), a root fixing the policy in force (F31), and a cut that crosses no recorded loss which drops identities *(Lemma D's premises carried at the consolidation S0685–S0723, A-06, Part 1 verifier §3)*. A truthful history needs more: every entry reports an act that really happened and was performed by someone entitled to it, and every act has an entry or a recorded absence. Those two conditions cannot be checked from inside the record. Whether this makes history a primitive depends on how the book's own "authority" and "policy" are read: as the book defines them, they already include parts of it. So "history" is a bundle of record properties, not an atom; whether it is a separate primitive, or part of authority and policy, is open.

**replace: copy L50–50 → working L50–50**
- before L50:

  > **Lemma D.** If H1′, H2 and H3 hold, F26 is settled for the cut across records, and CE is defined and deterministic for the chosen θ on every cut (met by CE* for every cut inside one well-formed record in D, which admits citations of earlier entries only, for the parameter values Θ_f, under C1 = constitute, §9.13.6; for a cut across records only if the merged cut is in D, a condition on F26 (c), *now (b) at ties, so the condition is that the merged record is in D, §9.16 R2 (a); consolidation S0353–S0377 N-1, C-F2*; not met for other values, nor for the present record, which is not in D), **and the cut crosses no recorded loss that drops identities** *(premise added at the consolidation S0353–S0377, A-04: proof step 1 uses it; after tombstones the conclusion holds for values only, under §9.16 R5's reading, which is returned)*, then
- after L50:

  > **Lemma D.** If H1′, H2 and H3 hold, F26 is settled for the cut across records, and CE is defined and deterministic for the chosen θ on every cut (met by CE* for every cut inside one well-formed record in D, which admits citations of earlier entries only, for the parameter values Θ_f, under C1 = constitute, §9.13.6; for a cut across records only if the merged cut is in D, a condition on F26 (c), *now (b) at ties, so the condition is that the merged record is in D, §9.16 R2 (a); consolidation S0353–S0377 N-1, C-F2*; not met for other values, nor for the present record, which is not in D), **θ(u) is fixed by a stated meta-evaluator or root for policy items (F31, L68)** *(premise added at the consolidation S0685–S0723, A-06: proof step 3 uses it)*, **and the cut crosses no recorded loss that drops identities** *(premise added at the consolidation S0353–S0377, A-04: proof step 1 uses it; after tombstones the conclusion holds for values only, under §9.16 R5's reading, which is returned)*, then

### `manuscript/chapter_09/09.09-is-trust-a-primitive.md`

**replace: copy L22–22 → working L22–22**
- before L22:

  > "How can knowledge be trusted?" is half of the central question. The sources and the book use "trust" in at least three senses. **Trust in a source** is an assessment of how much weight to give it, for a domain, in a context, at a time. It can be computed from evidence about the source's past outcomes, its identity and a policy, but only if someone the system accepts says which past outcomes were correct, and that regress ends at a root set by an act. **Trust in a knowledge item** is what the central question asks about; it plausibly combines the item's evidence, its standing and the authenticity of its provenance. **Trust in the record**, that the records report acts faithfully, splits into three parts: that an entry is unchanged and that it came from its claimed author can be reduced to trust in keys and timestamps; that the act it reports really happened cannot be established from inside the record at all, though its failure can sometimes be detected. The first two are built from other things under stated premises. If A1 is read as a claim about what happened, occurrence is the premise that links A1 to the record. If A1 is read as a rule about the record's form, occurrence passes the book's test for a primitive candidate, but so does every other assumption that ties the record to the world (that a key belongs to the person it names, that a recorded time is true, that no act went unrecorded). So the test does not show that occurrence is a primitive; it shows that the record rests on a small set of assumptions about the world.
- after L22:

  > "How can knowledge be trusted?" is half of the central question. The sources and the book use "trust" in at least three senses. **Trust in a source** is an assessment of how much weight to give it, for a domain, in a context, at a time. It can be computed from evidence about the source's past outcomes, its identity and a policy, but only if someone the system accepts says which past outcomes were correct (and that regress ends at a root set by an act), or the relying party accepts them under its own policy (a premise) *(consolidation S0685–S0723, A-05, Part 1 verifier §3)*. **Trust in a knowledge item** is what the central question asks about; it plausibly combines the item's evidence, its standing and the authenticity of its provenance. **Trust in the record**, that the records report acts faithfully, splits into three parts: that an entry is unchanged and that it came from its claimed author can be reduced to trust in keys and timestamps; that the act it reports really happened cannot be established from inside the record at all, though its failure can sometimes be detected. The first two are built from other things under stated premises. If A1 is read as a claim about what happened, occurrence is the premise that links A1 to the record. If A1 is read as a rule about the record's form, occurrence passes the book's test for a primitive candidate, but so does every other assumption that ties the record to the world (that a key belongs to the person it names, that a recorded time is true, that no act went unrecorded). So the test does not show that occurrence is a primitive; it shows that the record rests on a small set of assumptions about the world.

**replace: copy L40–40 → working L40–40**
- before L40:

  > - (iv) a versioned policy f_u map that evidence to a weight (§9.8 H3);
- after L40:

  > - (iv) a versioned policy f_{x,u} of the relying party x map that evidence to a weight (§9.8 H3);

**replace: copy L42–42 → working L42–42**
- before L42:

  > - (vi) outcomes be **adjudicated**: labelled correct or incorrect either by an act under A1 that says what counts as correct, or by observation graded under §1.3 without using T-a.
- after L42:

  > - (vi) outcomes be **adjudicated**: labelled correct or incorrect either by an act under A1 that says what counts as correct, or by observation graded under §1.3 without using T-a; or outcomes be **accepted by x** under f_{x,u} (a premise) *(premises (iv) and (vi) aligned with the formula at the consolidation S0685–S0723, A-05)*.

**replace: copy L118–118 → working L118–118**
- before L118:

  > The lists agree on identity and policy and differ on the rest. S0167, S0357 and S0630 have further kernel lists; they are compared when read in order. *(S0167 and S0357 have since been read, §8.24 C8 and §8.83 C3, C5; the comparison with these lists is **not yet done** and stays open, routed to TODO T9-01; S0630 is beyond the reading position; consolidation S0353–S0377 A-07.)*
- after L118:

  > The lists agree on identity and policy and differ on the rest. S0167, S0357 and S0630 have further kernel lists; they are compared when read in order. *(S0167 and S0357 have since been read, §8.24 C8 and §8.83 C3, C5; the comparison with these lists is **not yet done** and stays open, routed to TODO T9-01; consolidation S0353–S0377 A-07. S0630 has since been read too, at §8.166 C2–C3 (window C172); the comparison with its list is open likewise; consolidation S0685–S0723, A-12.)*

**replace: copy L123–123 → working L123–123**
- before L123:

  > 2. **T-a reduces conditionally and by definition** (T1): its content is six premises, of which (v) is T-b and (vi) is adjudication, whose regress ends at a root set by an act (F34).
- after L123:

  > 2. **T-a reduces conditionally and by definition** (T1): its content is six premises, of which (v) is T-b and (vi) is adjudication or acceptance by x under f_{x,u}, whose adjudication regress ends at a root set by an act (F34) *(consolidation S0685–S0723, A-05, Part 1 verifier §3)*.

### `manuscript/SUMMARIES/09.SUMMARY.md`

**replace: copy L8–8 → working L8–8**
- before L8:

  > - **§9.1:** the kernel scaffold has preservation with refusal, plus required capabilities. ∅, refuse-all and noop fail the finite test, and minimal kernels depend on the pool. C6 gives the kernel type: input origin, guards, and transition and trace invariants.
- after L8:

  > - **§9.1:** the kernel scaffold has preservation with refusal, plus required capabilities. ∅, refuse-all and noop fail the finite test, existence is decided by one check under the closed reading, and minimal kernels depend on the pool. C2's type of state invariants only is INVALID as the kernel type (CON-0100). C6 proposes the kernel type: input origin, guards, and transition and trace invariants (CON-0183, provisional). *(consolidation S0685–S0723, A-10)*

**replace: copy L16–16 → working L16–16**
- before L16:

  >   - The evaluator of standing is necessary, and its execution can be delegated. Result 4 is a common, versioned value for the values shown to change answers.
- after L16:

  >   - The evaluator of standing is necessary (given the Principal's act). Its execution can be delegated only once CE is defined (CE* on D, for Θ_f, §9.13), under §9.7.5's four conditions. Result 4: under K3, K5 and step 4's premise, the values shown to change answers need a common, versioned value; without that premise, only the same evaluator function on the records held. *(consolidation S0685–S0723, A-01, A-02)*

**replace: copy L18–19 → working L18–19**
- before L18:

  >   - History is derived from record properties, with Lemma D for cuts that cross no recorded loss. The independence of those properties is refuted (CON-0148).
- before L19:

  >   - Trust is an assessment, under a conditional reduction (CON-0160); its occurrence part is restated as CON-0182. *(consolidation S0503–S0527, C-12)*
- after L18:

  >   - State history decomposes into the record properties H1′, H2, H3 and the evaluator, conditionally (CE* on D, Θ_f; F26; F31), with Lemma D for cuts that cross no recorded loss which drops identities; act history is not derived. The independence of those properties is refuted (CON-0148). *(consolidation S0685–S0723, A-07)*
- after L19:

  >   - Trust in a source (T-a) is an assessment, under a conditional reduction (CON-0160); *(consolidation S0685–S0723, A-08)* its occurrence part is restated as CON-0182. *(consolidation S0503–S0527, C-12)*

### `THEORY-MAP.md`

**replace: copy L141–141 → working L141–141**
- before L141:

  > | F22 | **Plane or context:** is the authority-record machinery (assignments, grants, handoffs, STARTs, transitions) a cross-cutting plane under every context (ARB ruling, §1.14.3) or one application context, BC-7 (ADR-AIP-03, S0063, S0065)? A plane is a kernel candidate; a context is an application | definitional / boundary | Ch. 6 §6.5 C0 (review C11/T3, critical finding); **prepared in theory turn 1, Ch. 9 §9.6, revised after review TT1:** decided by the relocation test (does the kernel serve several independent applications? K3) together with whether the record must keep a uniqueness across them (K4), given R_s ∈ Req; the evaluator CE is necessary; options (C) delegated / (P) plane; for the Principal. **Narrowed by the Principal's act of 2026-10-19: K3 = several independent applications; R_s ∈ Req. Open: K4 (uniqueness across applications), a research question.** Consequences (Ded, §9.6.6): CR-a and the evaluator CE are necessary; CE is delegable only under a common, versioned rule over a shared or mergeable record, its home open (§9.7.9); whether the kernel must also provide serialization points depends on K4 (prevention K4-p or detection K4-d, DB-3) and on the identity mechanism K2; **Theory turn 7, settled (§9.16 v2, R3–R4):** recording, and evaluation at a given cut, need no coordination for merge-safe laws (records in D, identity and merge rule, F26 (c) with ties by content). Laws whose invariant merging can violate (invariant confluence: single use, §9.4 C2, role exclusivity, once-only handling, acting under ended authority; law 21 only at a given cut) need coordination under prevention; K4 belongs to their guards in Req. A sufficient condition: such a kernel law under K4-p forces a kernel coordination point (a shared point or ownership); with ties by position (now) the order itself needs one; not an iff with §9.6's (P), which includes CE. Returned to the Principal (DB-3 restated). **After turn 7, the Principal:** prevent single use and once-only handling of held acts, detect role exclusivity, law 26 and acting under ended authority (§9.16 R3a, with reasons); ties unordered. **Consequence (§9.16 R4 v4, as settled at C19):** coordination per grant is needed (derived); who provides it is **the Principal's choice between two options**: (C + K) the kernel provides the coordination points and holds the contract; (C + O) the contract assigns an owner application per grant; the order needs no shared point; CE's placement open. **Decided by the Principal, 2026-10-21: (C + O).** The kernel holds the contract, which names one owner application per grant, fixed at issuance; a change of owner is a recorded, authorized act (a transfer, at the kernel); the kernel refuses a use not recorded by its owner. Cost: no use while the owner is unavailable, unless ownership is moved; and (Ded) a kernel check on every use. Applied in §9.16 R4a, §9.13 v10, §9.15 K4 v7; model v11 check 24; settled at C20 (§9.16 v6, §9.13 v11, §9.15 v8, model v12): the owner fold past a U transfer, a transfer's scope tied to its grant, the owner check evaluates CE* for transfers, L10 (authenticated recording application). **Decided after C20:** transfer only by the issuer or an authority above the issuer's scope, never the holder, carrying the record of earlier uses (a use chain); every act under a single-use grant is a use and owner-checked (§9.16 R4a v7, model v13; for C21's review); **closed for now as a design sketch (the Principal, 2026-10-21; §9.16 R4d):** for single-use grants the kernel is in effect the coordination point; (C + O) differs from (C + K) only in whose record carries the uses and who may move ownership; assumptions L9, L10. **Open protocol questions (Ch. 9 T9-07):** uses in flight during a transfer; carrying use records to a new owner; several records; **the Principal, 2026-10-23:** the work act is the single use (a consumption only for a use without work); R4d unchanged, its cost extended (a use needs owner and kernel available); further questions in T9-07 |
- after L141:

  > | F22 | **Plane or context:** is the authority-record machinery (assignments, grants, handoffs, STARTs, transitions) a cross-cutting plane under every context (ARB ruling, §1.14.3) or one application context, BC-7 (ADR-AIP-03, S0063, S0065)? A plane is a kernel candidate; a context is an application | definitional / boundary | Ch. 6 §6.5 C0 (review C11/T3, critical finding); **prepared in theory turn 1, Ch. 9 §9.6, revised after review TT1:** decided by the relocation test (does the kernel serve several independent applications? K3) together with whether the record must keep a uniqueness across them (K4), given R_s ∈ Req; the evaluator CE is necessary; options (C) delegated / (P) plane; for the Principal. **Narrowed by the Principal's act of 2026-10-19: K3 = several independent applications; R_s ∈ Req. Open: K4 (uniqueness across applications), a research question.** Consequences (Ded, §9.6.6): CR-a and the evaluator CE are necessary; CE is delegable only under a common, versioned rule (under §9.7 step 4's premise; consolidation S0685–S0723, A-01, Part 1 verifier §3) over a shared or mergeable record, its home open (§9.7.9); whether the kernel must also provide serialization points depends on K4 (prevention K4-p or detection K4-d, DB-3) and on the identity mechanism K2; **Theory turn 7, settled (§9.16 v2, R3–R4):** recording, and evaluation at a given cut, need no coordination for merge-safe laws (records in D, identity and merge rule, F26 (c) with ties by content). Laws whose invariant merging can violate (invariant confluence: single use, §9.4 C2, role exclusivity, once-only handling, acting under ended authority; law 21 only at a given cut) need coordination under prevention; K4 belongs to their guards in Req. A sufficient condition: such a kernel law under K4-p forces a kernel coordination point (a shared point or ownership); with ties by position (now) the order itself needs one; not an iff with §9.6's (P), which includes CE. Returned to the Principal (DB-3 restated). **After turn 7, the Principal:** prevent single use and once-only handling of held acts, detect role exclusivity, law 26 and acting under ended authority (§9.16 R3a, with reasons); ties unordered. **Consequence (§9.16 R4 v4, as settled at C19):** coordination per grant is needed (derived); who provides it is **the Principal's choice between two options**: (C + K) the kernel provides the coordination points and holds the contract; (C + O) the contract assigns an owner application per grant; the order needs no shared point; CE's placement open. **Decided by the Principal, 2026-10-21: (C + O).** The kernel holds the contract, which names one owner application per grant, fixed at issuance; a change of owner is a recorded, authorized act (a transfer, at the kernel); the kernel refuses a use not recorded by its owner. Cost: no use while the owner is unavailable, unless ownership is moved; and (Ded) a kernel check on every use. Applied in §9.16 R4a, §9.13 v10, §9.15 K4 v7; model v11 check 24; settled at C20 (§9.16 v6, §9.13 v11, §9.15 v8, model v12): the owner fold past a U transfer, a transfer's scope tied to its grant, the owner check evaluates CE* for transfers, L10 (authenticated recording application). **Decided after C20:** transfer only by the issuer or an authority above the issuer's scope, never the holder, carrying the record of earlier uses (a use chain); every act under a single-use grant is a use and owner-checked (§9.16 R4a v7, model v13; for C21's review); **closed for now as a design sketch (the Principal, 2026-10-21; §9.16 R4d):** for single-use grants the kernel is in effect the coordination point; (C + O) differs from (C + K) only in whose record carries the uses and who may move ownership; assumptions L9, L10. **Open protocol questions (Ch. 9 T9-07):** uses in flight during a transfer; carrying use records to a new owner; several records; **the Principal, 2026-10-23:** the work act is the single use (a consumption only for a use without work); R4d unchanged, its cost extended (a use needs owner and kernel available); further questions in T9-07 |

**replace: copy L180–180 → working L180–180**
- before L180:

  > - **Kernel:** Ch. 9 opened. §9.1: preservation alone admits the trivial kernel `[CON-0099 ✓, closed reading]`; with required capabilities, ∅, refuse and noop fail; existence is decided by one check; which kernels are minimal depends on the pool (one toy model; form only) `[CON-0100 ✗ as the kernel type: state invariants only]`. **The kernel type (§9.1 C6):** inputs carry an outside act; transition and trace invariants; guards; existence by one check holds for state and transition invariants and fails for trace invariants unless a history variable carries them that is empty at s₀, never shrinks, and is read and written by every act-consuming mechanism (established device: Abadi and Lamport 1991; one toy model) `[CON-0183 ~]`; F36 (which laws are kernel invariants). *An earlier claim of non-uniqueness came from a duplicated mechanism and was withdrawn (review C7).* §9.2: the corpus's own statement that portability of parts is not sufficiency of the whole (S0039) `[CON-0105 ✓, as a non-implication]`.
- after L180:

  > - **Kernel:** Ch. 9 opened. §9.1: preservation alone admits the trivial kernel `[CON-0099 ✓, closed reading]`; with required capabilities, ∅, refuse and noop fail; existence is decided by one check (closed reading; consolidation S0685–S0723, A-10); which kernels are minimal depends on the pool (one toy model; form only) `[CON-0100 ✗ as the kernel type: state invariants only]`. **The kernel type (§9.1 C6):** inputs carry an outside act; transition and trace invariants; guards; existence by one check holds, under the closed reading, for state and transition invariants, fails for trace invariants in general, and holds again when a history variable carries them that is empty at s₀, never shrinks, and is read and written by every act-consuming mechanism (sufficient conditions; consolidation S0685–S0723, A-04, A-10, Part 1 verifier) (established device: Abadi and Lamport 1991; one toy model) `[CON-0183 ~]`; F36 (which laws are kernel invariants). *An earlier claim of non-uniqueness came from a duplicated mechanism and was withdrawn (review C7).* §9.2: the corpus's own statement that portability of parts is not sufficiency of the whole (S0039) `[CON-0105 ✓, as a non-implication]`.

**replace: copy L431–433 → working L431–433**
- before L431:

  > - an evaluator of standing is necessary (Principal's act); §1.14.1's CE is **not yet a function** for any θ (covers, actor–holder link, non-monotone υ, recursive σ);
- before L432:

  > - CE's order is a uniqueness only where act times are absent, tied or untrusted (F26, three options; scoped at the C15 settlement; decided since, (b) at ties, §9.13 v8; consolidation S0353–S0377 A-05); recording by set union (§9.6.6a items 3–4) holds under F26(b) and F26(c);
- before L433:

  > - K5 restated with a time axis `[CON-0143 ~]`; under K3 and K5 the definition, coverage relation, root and the policy values shown to change answers need a common, versioned value (A-04) (one home only with §1.10's premise; C15 settlement), not shown to be the kernel `[CON-0142 ✗ as stated; CON-0173 ~]`;
- after L431:

  > - an evaluator of standing is necessary (Principal's act); §1.14.1's CE is **not yet a function** for any θ (covers, actor–holder link, non-monotone υ, recursive σ); restricted at turn 4: CE* on D for Θ_f is a function (§9.7.7 result 2; §9.13) *(consolidation S0685–S0723, A-18)*;
- after L432:

  > - CE's order is a uniqueness only where act times are absent, tied or untrusted (F26, three options; scoped at the C15 settlement; decided since, (b) at ties, §9.13 v8; consolidation S0353–S0377 A-05); recording by set union (§9.6.6a items 3–4) holds under F26(b) and F26(c), given an injective content-derived act identity (K2), unless a uniqueness across applications must be kept (K4; §9.6.6a item 3) *(consolidation S0685–S0723, A-15)*;
- after L433:

  > - K5 restated with a time axis `[CON-0143 ~]`; under K3, K5 and §9.7 step 4's premise the definition, coverage relation, root and the policy values shown to change answers need a common, versioned value (A-04; without the premise only the same evaluator function on the records held; consolidation S0685–S0723, A-01) (one home only with §1.10's premise; C15 settlement), not shown to be the kernel `[CON-0142 ✗ as stated; CON-0173 ~]`;

### `CONCEPT-REGISTER.tsv` (cells changed)

**CON-0099 · column 11 `reviewed`**

- before:

  > C7; CONS-S0036-S0065; CONS-S0201-S0225
- after:

  > C7; CONS-S0036-S0065; CONS-S0201-S0225 · consolidation S0685–S0723: VALIDATED (2nd) (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0100 · column 11 `reviewed`**

- before:

  > C7; CONS-S0036-S0065; S0100; CONS-S0201-S0225
- after:

  > C7; CONS-S0036-S0065; S0100; CONS-S0201-S0225 · consolidation S0685–S0723: INVALID, checked as restated (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0105 · column 11 `reviewed`**

- before:

  > C7; CONS-S0036-S0065; CONS-S0201-S0225
- after:

  > C7; CONS-S0036-S0065; CONS-S0201-S0225 · consolidation S0685–S0723: VALIDATED (2nd) (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0110 · column 11 `reviewed`**

- before:

  > C8; CONS-S0036-S0065; CONS-S0201-S0225
- after:

  > C8; CONS-S0036-S0065; CONS-S0201-S0225 · consolidation S0685–S0723: INVALID, checked as restated (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0111 · column 11 `reviewed`**

- before:

  > C8; CONS-S0036-S0065; CONS-S0201-S0225
- after:

  > C8; CONS-S0036-S0065; CONS-S0201-S0225 · consolidation S0685–S0723: VALIDATED (2nd) (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0114 · column 11 `reviewed`**

- before:

  > C9; CONS-S0036-S0065; CONS-S0201-S0225
- after:

  > C9; CONS-S0036-S0065; CONS-S0201-S0225 · consolidation S0685–S0723: INVALID, checked as restated (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0115 · column 11 `reviewed`**

- before:

  > C9; CONS-S0036-S0065; CONS-S0201-S0225
- after:

  > C9; CONS-S0036-S0065; CONS-S0201-S0225 · consolidation S0685–S0723: VALIDATED (2nd) (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0116 · column 11 `reviewed`**

- before:

  > C9; CONS-S0036-S0065; CONS-S0201-S0225
- after:

  > C9; CONS-S0036-S0065; CONS-S0201-S0225 · consolidation S0685–S0723: INVALID, checked as restated (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0117 · column 11 `reviewed`**

- before:

  > C9; CONS-S0036-S0065; CONS-S0201-S0225 · consolidation S0503–S0527 (A, B, integration)
- after:

  > C9; CONS-S0036-S0065; CONS-S0201-S0225 · consolidation S0503–S0527 (A, B, integration) · consolidation S0685–S0723: VALIDATED (2nd) (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0117 · column 13 `history`**

- before:

  > 2026-10-19 review C9: PROVISIONAL→PROVISIONAL (core from one line (n = 2, one day); order clause INVALID (enforcement does not presuppose distribution); degenerate without a Req; homes §0.7, §1.16.6) · 2026-10-19 consolidation S0036–S0065 (two reviewers, Opus and Sonnet): PROVISIONAL confirmed by both · 2026-10-29 consolidation S0201–S0225 (reviewer A: one instance, one line: PROVISIONAL kept) · 2026-11-30 consolidation S0503–S0527: VALIDATED (A)
- after:

  > 2026-10-19 review C9: PROVISIONAL→PROVISIONAL (core from one line (n = 2, one day); order clause INVALID (enforcement does not presuppose distribution); degenerate without a Req; homes §0.7, §1.16.6) · 2026-10-19 consolidation S0036–S0065 (two reviewers, Opus and Sonnet): PROVISIONAL confirmed by both · 2026-10-29 consolidation S0201–S0225 (reviewer A: one instance, one line: PROVISIONAL kept) · 2026-11-30 consolidation S0503–S0527: VALIDATED (A) · 2026-12-04 consolidation S0685–S0723 settlement, Part 1: role split: record plus supporting/example (A-17b)

**CON-0117 · column 14 `role`**

- before:

  > record of the estate (consolidation S0503–S0527, A/B, integration)
- after:

  > record of the estate (the report) + supporting/example (the mapping to §0.7, §1.16.6) (split) (consolidation S0685–S0723, A-17b)

**CON-0118 · column 11 `reviewed`**

- before:

  > C9; CONS-S0036-S0065; CONS-S0201-S0225
- after:

  > C9; CONS-S0036-S0065; CONS-S0201-S0225 · consolidation S0685–S0723: INVALID, checked as restated (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0135 · column 11 `reviewed`**

- before:

  > TT1; CONS-S0201-S0225
- after:

  > TT1; CONS-S0201-S0225 · consolidation S0685–S0723: INVALID, checked as restated (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0136 · column 11 `reviewed`**

- before:

  > TT1; CONS-S0201-S0225
- after:

  > TT1; CONS-S0201-S0225 · consolidation S0685–S0723: INVALID, checked as restated (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0137 · column 11 `reviewed`**

- before:

  > TT1; CONS-S0201-S0225
- after:

  > TT1; CONS-S0201-S0225 · consolidation S0685–S0723: INVALID, checked as restated (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0138 · column 3 `meaning`**

- before:

  > the function answering whether item k has standing in scope x at time t from the records; needs act times, validity, endings, comparable scope, recording times and the root; the recorder may not evaluate (ARCH-INV-1); its definition and parameters need a common, versioned value (home open); not yet a total function (§9.7, as of turn 2; CE* on D is total since turn 4, §9.13) · standing read as current authority (§9.10 Q1 naming; consolidation S0503–S0527, A-11)
- after:

  > the function answering whether item k has standing in scope x at time t from the records; needs act times, validity, endings, comparable scope, recording times and the root; the recorder may not evaluate (ARCH-INV-1); its definition, coverage relation, root and the policy values shown to change answers need a common, versioned value under K3, K5 and §9.7 step 4's premise (without it, only the same function on the records held; home open); not yet a total function (§9.7, as of turn 2; CE* on D is total since turn 4, §9.13) · standing read as current authority (§9.10 Q1 naming; consolidation S0503–S0527, A-11)

**CON-0138 · column 11 `reviewed`**

- before:

  > CONS-S0201-S0225
- after:

  > CONS-S0201-S0225 · consolidation S0685–S0723: PROVISIONAL (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0138 · column 13 `history`**

- before:

  > 2026-10-19 added at the TT1 settlement · 2026-10-19 TT2 settlement: kept PROVISIONAL, delegation clause restated · 2026-10-19 C15 settlement: "delegable only as a kernel-defined function" removed from the meaning (review C15 finding 2) · 2026-10-29 consolidation S0201–S0225 (reviewer A: PROVISIONAL kept; meaning annotated (A-05))
- after:

  > 2026-10-19 added at the TT1 settlement · 2026-10-19 TT2 settlement: kept PROVISIONAL, delegation clause restated · 2026-10-19 C15 settlement: "delegable only as a kernel-defined function" removed from the meaning (review C15 finding 2) · 2026-10-29 consolidation S0201–S0225 (reviewer A: PROVISIONAL kept; meaning annotated (A-05)) · 2026-12-04 consolidation S0685–S0723 settlement, Part 1: meaning: the policy values shown to change answers, under step 4's premise (A-01)

**CON-0142 · column 11 `reviewed`**

- before:

  > CONS-S0201-S0225
- after:

  > CONS-S0201-S0225 · consolidation S0685–S0723: INVALID, checked as restated (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0143 · column 11 `reviewed`**

- before:

  > CONS-S0201-S0225
- after:

  > CONS-S0201-S0225 · consolidation S0685–S0723: PROVISIONAL (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0148 · column 11 `reviewed`**

- before:

  > CONS-S0201-S0225
- after:

  > CONS-S0201-S0225 · consolidation S0685–S0723: INVALID, checked as restated (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0149 · column 11 `reviewed`**

- before:

  > CONS-S0201-S0225
- after:

  > CONS-S0201-S0225 · consolidation S0685–S0723: PROVISIONAL (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0160 · column 3 `meaning`**

- before:

  > Trust_x(a, d, c, t) = f_u(adjudicated outcomes of a in d up to t, identity status at t, c), given recorded outcomes with provenance, identities with a lifecycle, the record (H1′, H2), a versioned policy (H3), faithful outcome records (T-b) and adjudication by an A1 act or by observation without T-a; the adjudication regress needs a root (F34); f unconstrained in the sources; bound by L1–L5 (rescoped); all must-never
- after:

  > Trust_x(a, d, c, t) = f_{x,u}(outcomes of a in d adjudicated or accepted by x up to t, identity status at t, c), given recorded outcomes with provenance, identities with a lifecycle, the record (H1′, H2), a versioned policy f_{x,u} of the relying party x (H3), faithful outcome records (T-b) and adjudication by an A1 act or by observation without T-a, or acceptance by x under f_{x,u} (a premise); the adjudication regress needs a root (F34); f unconstrained in the sources; bound by L1–L5 (rescoped); all must-never

**CON-0160 · column 11 `reviewed`**

- before:

  > CONS-S0201-S0225
- after:

  > CONS-S0201-S0225 · consolidation S0685–S0723: PROVISIONAL (core doubtful, A-17c, carried) (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0160 · column 13 `history`**

- before:

  > 2026-10-19 written in theory turn 4 · 2026-10-19 TT4: restated, PROVISIONAL · 2026-10-20 S0100 stage 2 (P4-7): conditional on CE · 2026-10-29 consolidation S0201–S0225 (reviewer A: L3–L5 Hyp: PROVISIONAL kept)
- after:

  > 2026-10-19 written in theory turn 4 · 2026-10-19 TT4: restated, PROVISIONAL · 2026-10-20 S0100 stage 2 (P4-7): conditional on CE · 2026-10-29 consolidation S0201–S0225 (reviewer A: L3–L5 Hyp: PROVISIONAL kept) · 2026-12-04 consolidation S0685–S0723 settlement, Part 1: meaning aligned with T1's formula: f_{x,u} and accepted by x (A-05)

**CON-0161 · column 11 `reviewed`**

- before:

  > CONS-S0201-S0225
- after:

  > CONS-S0201-S0225 · consolidation S0685–S0723: INVALID, checked as restated (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0167 · column 11 `reviewed`**

- before:

  > C9; CONS-S0036-S0065; CONS-S0201-S0225
- after:

  > C9; CONS-S0036-S0065; CONS-S0201-S0225 · consolidation S0685–S0723: VALIDATED (2nd) (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0169 · column 11 `reviewed`**

- before:

  > TT1; CONS-S0201-S0225
- after:

  > TT1; CONS-S0201-S0225 · consolidation S0685–S0723: VALIDATED (2nd) (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0170 · column 11 `reviewed`**

- before:

  > TT1; CONS-S0201-S0225
- after:

  > TT1; CONS-S0201-S0225 · consolidation S0685–S0723: PROVISIONAL (2nd, carry item 4) (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0171 · column 11 `reviewed`**

- before:

  > TT1; CONS-S0201-S0225
- after:

  > TT1; CONS-S0201-S0225 · consolidation S0685–S0723: PROVISIONAL (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0173 · column 3 `meaning`**

- before:

  > under K3 and K5, CE's definition, coverage relation, root and the policy values shown to change answers (P, κ, υ; σ and ρ as F27 decides) each need a common, versioned value; one authoritative home only with §1.10's premise; delegated computation needs a declared cut and a must-do (soundness and completeness on each of T, F and U)
- after:

  > under K3, K5 and §9.7 step 4's premise (each parameter's disagreement cases persist for every value of the others), CE's definition, coverage relation, root and the policy values shown to change answers (P, κ, υ; σ and ρ as F27 decides) each need a common, versioned value (without that premise, only the same evaluator function on the records held); one authoritative home only with §1.10's premise; delegated computation needs a declared cut and a must-do (soundness and completeness on each of T, F and U)

**CON-0173 · column 11 `reviewed`**

- before:

  > CONS-S0201-S0225
- after:

  > CONS-S0201-S0225 · consolidation S0685–S0723: PROVISIONAL (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0173 · column 13 `history`**

- before:

  > 2026-10-19 S0100 stage 2: split from CON-0142 (restated form, own ID) · 2026-10-20 S0100 stage 2 (P4-5): two-sided condition on T, F and U · 2026-10-29 consolidation S0201–S0225 (reviewer A: PROVISIONAL kept; policy values scoped (A-04))
- after:

  > 2026-10-19 S0100 stage 2: split from CON-0142 (restated form, own ID) · 2026-10-20 S0100 stage 2 (P4-5): two-sided condition on T, F and U · 2026-10-29 consolidation S0201–S0225 (reviewer A: PROVISIONAL kept; policy values scoped (A-04)) · 2026-12-04 consolidation S0685–S0723 settlement, Part 1: meaning carries §9.7 step 4's premise (A-01)

**CON-0177 · column 11 `reviewed`**

- before:

  > CONS-S0201-S0225
- after:

  > CONS-S0201-S0225 · consolidation S0685–S0723: VALIDATED (2nd) (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0182 · column 11 `reviewed`**

- before:

  > CONS-S0201-S0225
- after:

  > CONS-S0201-S0225 · consolidation S0685–S0723: PROVISIONAL (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0183 · column 3 `meaning`**

- before:

  > (𝒮, X, M, G, I_S, I_T, I_R, Req): inputs carry an outside act or none (input origin, a trusted label: A1-as-form); mechanisms and guards; Kernel′ = P_S ∧ P_T ∧ P_R ∧ Req over the steps of (M, G), application mechanisms bound by the same invariants; existence by one check holds for state and transition invariants (closed reading; established, Lamport 1977), fails for trace invariants unless carried; one shared history variable, empty at s₀, never shrinking, and read and written by every act-consuming mechanism (the device of Abadi and Lamport 1991; consume: a step that uses an act, §9.1's toy sense), suffices for uniqueness across applications, and a split of the act space with one history per part also suffices (A-01); not with guards; questions of Req are observers whose correctness on every valid state is a state invariant (result 7), so C3 applies to the inputs to accept
- after:

  > (𝒮, X, M, G, I_S, I_T, I_R, out, Req), out the reply map of result 8: inputs carry an outside act or none (input origin, a trusted label: A1-as-form); mechanisms and guards; Kernel′ = P_S ∧ P_T ∧ P_R ∧ Req over the steps of (M, G), application mechanisms bound by the same invariants; existence by one check holds for state and transition invariants (closed reading; established, Lamport 1977), fails for trace invariants unless carried; one shared history variable, empty at s₀, never shrinking, and read and written by every act-consuming mechanism (the device of Abadi and Lamport 1991; consume: a step that uses an act, §9.1's toy sense), suffices for uniqueness across applications, and a split of the act space with one history per part also suffices (A-01); not with guards; questions of Req are observers whose correctness on every valid state is a state invariant (result 7), so C3 applies to the inputs to accept

**CON-0183 · column 11 `reviewed`**

- before:

  > CONS-S0201-S0225
- after:

  > CONS-S0201-S0225 · consolidation S0685–S0723: VALIDATED (2nd, carry item 4) (reviewer A; one reviewer; not re-adjudicated by the integration); register PROVISIONAL kept (the Principal, Q3, 2026-12-04)

**CON-0183 · column 13 `history`**

- before:

  > 2026-10-20 S0100 stage 2 (P4-1): restated form of CON-0100 as the kernel type, own ID · 2026-10-20 turn 0 settlement (A-1, A-2, A-3, B-6, B-7): history variable append-only and empty at s₀; model v2; origin as a trusted label; prior work cited (EXT-030–032) · 2026-10-20 turn 1 settlement: observers added (result 7) · 2026-10-29 consolidation S0201–S0225 (reviewer A: PROVISIONAL kept; condition (iii) is sufficient, not necessary (A-01)) · 2026-11-03 consolidation S0353–S0377: meaning reordered to parse; "consume" glossed (A-13); PROVISIONAL kept
- after:

  > 2026-10-20 S0100 stage 2 (P4-1): restated form of CON-0100 as the kernel type, own ID · 2026-10-20 turn 0 settlement (A-1, A-2, A-3, B-6, B-7): history variable append-only and empty at s₀; model v2; origin as a trusted label; prior work cited (EXT-030–032) · 2026-10-20 turn 1 settlement: observers added (result 7) · 2026-10-29 consolidation S0201–S0225 (reviewer A: PROVISIONAL kept; condition (iii) is sufficient, not necessary (A-01)) · 2026-11-03 consolidation S0353–S0377: meaning reordered to parse; "consume" glossed (A-13); PROVISIONAL kept · 2026-12-04 consolidation S0685–S0723 settlement, Part 1: reply map out added to the tuple (A-03); A's verdict VALIDATED recorded, PROVISIONAL kept (the Principal, Q3)

**CON-0269 · column 3 `meaning`**

- before:

  > a declared, not enforced, constraint of one engine: its gate input set is declared closed ({transitions, grants}); the role channel is a practice no input-set rule closes
- after:

  > a declared, not enforced, constraint of one engine: its gate input set ({transitions, grants}) holds in today's code (verified by the source, S0049 L121) and is declared closed against change, not enforced; its two latent channels are the Governance pen (a role practice no input-set rule closes) and storage co-location (placement)

**CON-0269 · column 4 `sources`**

- before:

  > S0050 L106-108; S0049 L126-127
- after:

  > S0050 L106-108; S0049 L119-127

**CON-0269 · column 11 `reviewed`**

- before:

  > consolidation S0503–S0527 (integration)
- after:

  > consolidation S0503–S0527 (integration) · consolidation S0685–S0723: PROVISIONAL (reviewer A; one reviewer; not re-adjudicated by the integration)

**CON-0269 · column 13 `history`**

- before:

  > 2026-11-30 written at the consolidation S0503–S0527 settlement (the Principal's approval of 43fc27b24)
- after:

  > 2026-11-30 written at the consolidation S0503–S0527 settlement (the Principal's approval of 43fc27b24) · 2026-12-04 consolidation S0685–S0723 settlement, Part 1: meaning carries the verified present holding and the two channels kept apart (A-16); role set (A-17a)

**CON-0269 · column 14 `role`**

- before:

  > (empty)
- after:

  > application (consolidation S0685–S0723, A-17a)

**CON-0270 · column 2 `term`**

- before:

  > a response needs a detectable, owned state (restricted)
- after:

  > a two-valued response cannot fire on an undecidable condition (restricted form of CON-0118)

**CON-0270 · column 11 `reviewed`**

- before:

  > consolidation S0503–S0527 (integration)
- after:

  > consolidation S0503–S0527 (integration) · consolidation S0685–S0723: VALIDATED (reviewer A; one reviewer; not re-adjudicated by the integration); register PROVISIONAL kept (the Principal, Q3, 2026-12-04)

**CON-0270 · column 13 `history`**

- before:

  > 2026-11-30 written at the consolidation S0503–S0527 settlement (the Principal's approval of 43fc27b24)
- after:

  > 2026-11-30 written at the consolidation S0503–S0527 settlement (the Principal's approval of 43fc27b24) · 2026-12-04 consolidation S0685–S0723 settlement, Part 1: role set (A-17a); A's verdict VALIDATED recorded, PROVISIONAL kept (the Principal, Q3); term restated (A-09, Part 1 verifier §3)

**CON-0270 · column 14 `role`**

- before:

  > (empty)
- after:

  > supporting/example (consolidation S0685–S0723, A-17a)

### `manuscript/chapter_09/09.99-change-log.md`

L124 (the Part 1 row, revised) and L125–L148 (24 verbatim rows; L142 and L144 regenerated in revision 2) were appended; the file had 123 lines in the copy. Their text is the file itself.

---

## 4a. R3 disposition table (327 lines: 315 at first; 12 more on the rerun after the corrections, rows 316–327)

| # | target | kind | file:line | disposition |
|---|---|---|---|---|
| 1 | §9.1 C6 | claim | `chapter_08/08.00-index.md:138` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 2 | §9.1 C6 | claim | `chapter_08/08.00-index.md:139` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 3 | §9.1 C6 | claim | `chapter_08/08.91-a-consistency-boundary-left-open-statuses-the-record-derives-and-a-lens-for-what-is-absent.md:3` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 4 | §9.1 C6 | claim | `chapter_08/08.91-a-consistency-boundary-left-open-statuses-the-record-derives-and-a-lens-for-what-is-absent.md:20` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 5 | §9.1 C6 | claim | `chapter_08/08.91-a-consistency-boundary-left-open-statuses-the-record-derives-and-a-lens-for-what-is-absent.md:92` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 6 | §9.1 C6 | claim | `chapter_08/08.99-change-log.md:185` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 7 | §9.1 C6 | claim | `chapter_08/08.103-ten-more-lenses-a-proposed-kernel-scope-adr-and-an-adversarial-report-read-through-its-critic.md:43` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 8 | §9.1 C6 | claim | `chapter_08/08.115-a-research-direction-the-book-already-follows-a-nyaya-extraction-restated-and-a-verified-repair-whose-appointment-is-not-atomic.md:13` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 9 | §9.1 C6 | claim | `chapter_08/08.115-a-research-direction-the-book-already-follows-a-nyaya-extraction-restated-and-a-verified-repair-whose-appointment-is-not-atomic.md:19` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 10 | §9.1 C6 | claim | `chapter_08/08.115-a-research-direction-the-book-already-follows-a-nyaya-extraction-restated-and-a-verified-repair-whose-appointment-is-not-atomic.md:35` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 11 | §9.1 C6 | claim | `chapter_08/08.116-a-pattern-extraction-whose-transactional-core-the-book-holds-ingestion-read-as-not-acceptance-and-relational-lenses-that-map-to-the-grant-the-tombstone-and-no-kind.md:106` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 12 | §9.1 C6 | claim | `chapter_08/08.123-a-small-constitutional-boundary-agreed-standing-derived-from-determinations-and-admission-as-authority-diverge-and-relational-identity-prescribed.md:4` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 13 | §9.1 C6 | claim | `chapter_08/08.123-a-small-constitutional-boundary-agreed-standing-derived-from-determinations-and-admission-as-authority-diverge-and-relational-identity-prescribed.md:31` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 14 | §9.1 C6 | claim | `chapter_08/08.123-a-small-constitutional-boundary-agreed-standing-derived-from-determinations-and-admission-as-authority-diverge-and-relational-identity-prescribed.md:54` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 15 | §9.1 C6 | claim | `chapter_08/08.124-standing-kept-apart-from-the-evidential-class-agreed-input-and-transition-rules-against-the-kernel-type-and-a-basing-claim-the-record-cannot-tell-from-a-verification.md:30` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 16 | §9.1 C6 | claim | `chapter_08/08.124-standing-kept-apart-from-the-evidential-class-agreed-input-and-transition-rules-against-the-kernel-type-and-a-basing-claim-the-record-cannot-tell-from-a-verification.md:31` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 17 | §9.1 C6 | claim | `chapter_08/08.124-standing-kept-apart-from-the-evidential-class-agreed-input-and-transition-rules-against-the-kernel-type-and-a-basing-claim-the-record-cannot-tell-from-a-verification.md:68` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 18 | §9.1 C6 | claim | `chapter_08/08.124-standing-kept-apart-from-the-evidential-class-agreed-input-and-transition-rules-against-the-kernel-type-and-a-basing-claim-the-record-cannot-tell-from-a-verification.md:85` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 19 | §9.1 C6 | claim | `chapter_08/08.124-standing-kept-apart-from-the-evidential-class-agreed-input-and-transition-rules-against-the-kernel-type-and-a-basing-claim-the-record-cannot-tell-from-a-verification.md:108` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 20 | §9.1 C6 | claim | `chapter_08/08.124-standing-kept-apart-from-the-evidential-class-agreed-input-and-transition-rules-against-the-kernel-type-and-a-basing-claim-the-record-cannot-tell-from-a-verification.md:123` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 21 | §9.1 C6 | claim | `chapter_08/08.125-an-epistemic-state-object-against-a-record-that-stores-no-state-transitions-recomputed-not-persisted-and-a-quantity-tied-to-what-it-is-about.md:23` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 22 | §9.1 C6 | claim | `chapter_08/08.125-an-epistemic-state-object-against-a-record-that-stores-no-state-transitions-recomputed-not-persisted-and-a-quantity-tied-to-what-it-is-about.md:35` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 23 | §9.1 C6 | claim | `chapter_08/08.125-an-epistemic-state-object-against-a-record-that-stores-no-state-transitions-recomputed-not-persisted-and-a-quantity-tied-to-what-it-is-about.md:36` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 24 | §9.1 C6 | claim | `chapter_08/08.125-an-epistemic-state-object-against-a-record-that-stores-no-state-transitions-recomputed-not-persisted-and-a-quantity-tied-to-what-it-is-about.md:74` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 25 | §9.1 C6 | claim | `chapter_08/08.125-an-epistemic-state-object-against-a-record-that-stores-no-state-transitions-recomputed-not-persisted-and-a-quantity-tied-to-what-it-is-about.md:93` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 26 | §9.1 C6 | claim | `chapter_08/08.126-a-typed-epistemic-state-vector-against-a-record-that-stores-no-state-governance-kept-non-probabilistic-agreed-and-models-as-entities-with-no-kind.md:22` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 27 | §9.1 C6 | claim | `chapter_08/08.126-a-typed-epistemic-state-vector-against-a-record-that-stores-no-state-governance-kept-non-probabilistic-agreed-and-models-as-entities-with-no-kind.md:33` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 28 | §9.1 C6 | claim | `chapter_08/08.126-a-typed-epistemic-state-vector-against-a-record-that-stores-no-state-governance-kept-non-probabilistic-agreed-and-models-as-entities-with-no-kind.md:34` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 29 | §9.1 C6 | claim | `chapter_08/08.126-a-typed-epistemic-state-vector-against-a-record-that-stores-no-state-governance-kept-non-probabilistic-agreed-and-models-as-entities-with-no-kind.md:58` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 30 | §9.1 C6 | claim | `chapter_08/08.126-a-typed-epistemic-state-vector-against-a-record-that-stores-no-state-governance-kept-non-probabilistic-agreed-and-models-as-entities-with-no-kind.md:59` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 31 | §9.1 C6 | claim | `chapter_08/08.126-a-typed-epistemic-state-vector-against-a-record-that-stores-no-state-governance-kept-non-probabilistic-agreed-and-models-as-entities-with-no-kind.md:73` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 32 | §9.1 C6 | claim | `chapter_09/09.00-index.md:21` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 33 | §9.1 C6 | claim | `chapter_09/09.00-index.md:41` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 34 | §9.1 C6 | claim | `chapter_09/09.02-parts-and-whole.md:18` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 35 | §9.1 C6 | claim | `chapter_09/09.03-say-no-and-learn.md:3` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 36 | §9.1 C6 | claim | `chapter_09/09.03-say-no-and-learn.md:23` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 37 | §9.1 C6 | claim | `chapter_09/09.06-boundary-test-authority-recording.md:9` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 38 | §9.1 C6 | claim | `chapter_09/09.06-boundary-test-authority-recording.md:74` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 39 | §9.1 C6 | claim | `chapter_09/09.06-boundary-test-authority-recording.md:127` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 40 | §9.1 C6 | claim | `chapter_09/09.07-boundary-test-the-evaluator.md:11` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 41 | §9.1 C6 | claim | `chapter_09/09.08-is-history-a-primitive.md:11` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 42 | §9.1 C6 | claim | `chapter_09/09.09-is-trust-a-primitive.md:10` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 43 | §9.1 C6 | claim | `chapter_09/09.10-required-capabilities.md:21` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 44 | §9.1 C6 | claim | `chapter_09/09.10-required-capabilities.md:108` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 45 | §9.1 C6 | claim | `chapter_09/09.10-required-capabilities.md:111` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 46 | §9.1 C6 | claim | `chapter_09/09.10-required-capabilities.md:141` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 47 | §9.1 C6 | claim | `chapter_09/09.10-required-capabilities.md:207` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 48 | §9.1 C6 | claim | `chapter_09/09.11-kernel-type-from-req.md:3` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 49 | §9.1 C6 | claim | `chapter_09/09.11-kernel-type-from-req.md:7` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 50 | §9.1 C6 | claim | `chapter_09/09.11-kernel-type-from-req.md:27` | **REVISED after the Part 1 verifier (§5):** not "no change": "only inside C6 result 5's class" states sufficient conditions as necessary (A-04). §9.11 is a Part 2 file: **ROUTED to Part 2** with the verifier's fix (§3 item 4) |
| 51 | §9.1 C6 | claim | `chapter_09/09.11-kernel-type-from-req.md:43` | **REVISED after the Part 1 verifier (§5):** as row 50: "only inside result 5's class"; **ROUTED to Part 2** |
| 52 | §9.1 C6 | claim | `chapter_09/09.19-req-and-a-when-a-minimal-kernel-is-well-posed.md:180` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 53 | §9.1 C6 | claim | `chapter_09/09.20-the-state-space.md:24` | DEFERRED to Part 3 (A-03): restates the tuple without out; §9.20 is a Part 3 file |
| 54 | §9.1 C6 | claim | `chapter_09/09.20-the-state-space.md:80` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 55 | §9.1 C6 | claim | `chapter_09/09.21-the-interface-granularity-batching-and-output-forms.md:44` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 56 | §9.1 C6 | claim | `chapter_09/09.21-the-interface-granularity-batching-and-output-forms.md:70` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 57 | §9.1 C6 | claim | `chapter_09/09.21-the-interface-granularity-batching-and-output-forms.md:141` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 58 | §9.1 C6 | claim | `chapter_09/09.21-the-interface-granularity-batching-and-output-forms.md:151` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 59 | §9.1 C6 | claim | `chapter_09/09.22-the-derivation-chain-unit-of-derivation-and-the-laws.md:25` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 60 | §9.1 C6 | claim | `chapter_09/09.23-the-independence-of-a-t.md:112` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 61 | §9.1 C6 | claim | `chapter_09/TODO.md:15` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 62 | §9.1 C6 | claim | `CONCEPT-REGISTER.tsv:101` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 63 | §9.1 C6 | claim | `CONCEPT-REGISTER.tsv:190` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 64 | §9.1 C6 | claim | `THEORY-MAP.md:155` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 65 | §9.1 C6 | claim | `THEORY-MAP.md:161` | no change in Part 1; the verifier (§3 item 5) finds it denies result 5 ("only for state and transition invariants"), pre-existing: **CARRY candidate**, not an approved Part 1 line |
| 66 | §9.1 C6 | claim | `THEORY-MAP.md:180` | **REVISED after the Part 1 verifier (§5):** "unless" stated result 5's conditions as necessary; **EDITED** (#47, with #30's closed reading) |
| 67 | §9.1 C6 | claim | `THEORY-MAP.md:297` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 68 | §9.1 C6 | claim | `THEORY-MAP.md:298` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 69 | §9.1 C6 | claim | `BOOK-OUTLINE.md:169` | no change in Part 1; pre-existing opposite error (verifier §3 item 5): **CARRY candidate** |
| 70 | §9.1 C6 | concept | `chapter_08/08.103-ten-more-lenses-a-proposed-kernel-scope-adr-and-an-adversarial-report-read-through-its-critic.md:3` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 71 | §9.1 C6 | concept | `chapter_08/08.103-ten-more-lenses-a-proposed-kernel-scope-adr-and-an-adversarial-report-read-through-its-critic.md:15` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 72 | §9.1 C6 | concept | `chapter_08/08.103-ten-more-lenses-a-proposed-kernel-scope-adr-and-an-adversarial-report-read-through-its-critic.md:78` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 73 | §9.1 C6 | concept | `CONCEPT-REGISTER.tsv:106` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 74 | §9.1 C6 | concept | `CONCEPT-REGISTER.tsv:111` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 75 | §9.1 C6 | concept | `CONCEPT-REGISTER.tsv:112` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 76 | §9.1 C6 | concept | `CONCEPT-REGISTER.tsv:184` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 77 | §9.1 C6 | concept | `CONCEPT-REGISTER.tsv:189` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 78 | §9.1 C6 | concept | `BOOK-OUTLINE.md:168` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 79 | §9.1 C6 | section-only | `chapter_05/05.04-gap-operator.md:45` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 80 | §9.1 C6 | section-only | `chapter_06/06.06-agent-harnesses-linked-not-copied.md:78` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 81 | §9.1 C6 | section-only | `chapter_08/08.00-index.md:118` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 82 | §9.1 C6 | section-only | `chapter_08/08.32-what-the-estate-cannot-evaluate-the-book-takes-as-input.md:140` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 83 | §9.1 C6 | section-only | `chapter_08/08.33-a-new-item-is-not-unknown-and-lenses-from-one-line-are-one-voice.md:99` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 84 | §9.1 C6 | section-only | `chapter_08/08.42-eleven-negations-have-no-floor-and-a-verification-law-would-make-justification-a-condition-of-standing.md:43` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 85 | §9.1 C6 | section-only | `chapter_08/08.103-ten-more-lenses-a-proposed-kernel-scope-adr-and-an-adversarial-report-read-through-its-critic.md:16` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 86 | §9.1 C6 | section-only | `chapter_08/08.103-ten-more-lenses-a-proposed-kernel-scope-adr-and-an-adversarial-report-read-through-its-critic.md:60` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 87 | §9.1 C6 | section-only | `chapter_08/08.103-ten-more-lenses-a-proposed-kernel-scope-adr-and-an-adversarial-report-read-through-its-critic.md:81` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 88 | §9.1 C6 | section-only | `chapter_08/08.175-a-three-altitude-adr-defined-by-a-question-that-names-only-preservation-a-decision-layer-misnumbered-and-removal-read-as-retraction-where-d-keeps-it-record-keeping.md:25` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 89 | §9.1 C6 | section-only | `chapter_08/08.175-a-three-altitude-adr-defined-by-a-question-that-names-only-preservation-a-decision-layer-misnumbered-and-removal-read-as-retraction-where-d-keeps-it-record-keeping.md:27` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 90 | §9.1 C6 | section-only | `chapter_08/08.175-a-three-altitude-adr-defined-by-a-question-that-names-only-preservation-a-decision-layer-misnumbered-and-removal-read-as-retraction-where-d-keeps-it-record-keeping.md:74` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 91 | §9.1 C6 | section-only | `chapter_08/08.179-a-tarka-instrument-whose-absence-kinds-the-book-already-holds-and-an-anti-reasoner-constraint-met-vacuously-a-must-never-not-a-kernel.md:1` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 92 | §9.1 C6 | section-only | `chapter_08/08.179-a-tarka-instrument-whose-absence-kinds-the-book-already-holds-and-an-anti-reasoner-constraint-met-vacuously-a-must-never-not-a-kernel.md:33` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 93 | §9.1 C6 | section-only | `chapter_08/08.179-a-tarka-instrument-whose-absence-kinds-the-book-already-holds-and-an-anti-reasoner-constraint-met-vacuously-a-must-never-not-a-kernel.md:34` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 94 | §9.1 C6 | section-only | `chapter_08/08.179-a-tarka-instrument-whose-absence-kinds-the-book-already-holds-and-an-anti-reasoner-constraint-met-vacuously-a-must-never-not-a-kernel.md:69` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 95 | §9.1 C6 | section-only | `chapter_09/09.00-index.md:31` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 96 | §9.1 C6 | section-only | `chapter_09/09.02-parts-and-whole.md:7` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 97 | §9.1 C6 | section-only | `chapter_09/09.02-parts-and-whole.md:19` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 98 | §9.1 C6 | section-only | `chapter_09/09.03-say-no-and-learn.md:9` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 99 | §9.1 C6 | section-only | `chapter_09/09.03-say-no-and-learn.md:18` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 100 | §9.1 C6 | section-only | `chapter_09/09.03-say-no-and-learn.md:19` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 101 | §9.1 C6 | section-only | `chapter_09/09.03-say-no-and-learn.md:21` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 102 | §9.1 C6 | section-only | `chapter_09/09.03-say-no-and-learn.md:22` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 103 | §9.1 C6 | section-only | `chapter_09/09.03-say-no-and-learn.md:25` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 104 | §9.1 C6 | section-only | `chapter_09/09.03-say-no-and-learn.md:35` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 105 | §9.1 C6 | section-only | `chapter_09/09.03-say-no-and-learn.md:36` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 106 | §9.1 C6 | section-only | `chapter_09/09.04-invariants-that-cannot-fail.md:68` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 107 | §9.1 C6 | section-only | `chapter_09/09.04-invariants-that-cannot-fail.md:87` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 108 | §9.1 C6 | section-only | `chapter_09/09.05-a-recorded-rule-must-reach-the-actor.md:19` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 109 | §9.1 C6 | section-only | `chapter_09/09.05-a-recorded-rule-must-reach-the-actor.md:44` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 110 | §9.1 C6 | section-only | `chapter_09/09.06-boundary-test-authority-recording.md:17` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 111 | §9.1 C6 | section-only | `chapter_09/09.06-boundary-test-authority-recording.md:73` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 112 | §9.1 C6 | section-only | `chapter_09/09.06-boundary-test-authority-recording.md:271` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 113 | §9.1 C6 | section-only | `chapter_09/09.10-required-capabilities.md:18` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 114 | §9.1 C6 | section-only | `chapter_09/09.10-required-capabilities.md:20` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 115 | §9.1 C6 | section-only | `chapter_09/09.10-required-capabilities.md:204` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 116 | §9.1 C6 | section-only | `chapter_09/09.10-required-capabilities.md:205` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 117 | §9.1 C6 | section-only | `chapter_09/09.10-required-capabilities.md:245` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 118 | §9.1 C6 | section-only | `chapter_09/09.11-kernel-type-from-req.md:11` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 119 | §9.1 C6 | section-only | `chapter_09/09.11-kernel-type-from-req.md:33` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 120 | §9.1 C6 | section-only | `chapter_09/09.19-req-and-a-when-a-minimal-kernel-is-well-posed.md:163` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 121 | §9.1 C6 | section-only | `chapter_09/09.19-req-and-a-when-a-minimal-kernel-is-well-posed.md:164` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 122 | §9.1 C6 | section-only | `chapter_09/09.19-req-and-a-when-a-minimal-kernel-is-well-posed.md:240` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 123 | §9.1 C6 | section-only | `chapter_09/09.19-req-and-a-when-a-minimal-kernel-is-well-posed.md:428` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 124 | §9.1 C6 | section-only | `chapter_09/09.20-the-state-space.md:25` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 125 | §9.1 C6 | section-only | `chapter_09/09.20-the-state-space.md:26` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 126 | §9.1 C6 | section-only | `chapter_09/09.20-the-state-space.md:90` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 127 | §9.1 C6 | section-only | `chapter_09/09.20-the-state-space.md:155` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 128 | §9.1 C6 | section-only | `chapter_09/09.20-the-state-space.md:158` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 129 | §9.1 C6 | section-only | `chapter_09/09.20-the-state-space.md:165` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 130 | §9.1 C6 | section-only | `chapter_09/09.21-the-interface-granularity-batching-and-output-forms.md:40` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 131 | §9.1 C6 | section-only | `chapter_09/09.21-the-interface-granularity-batching-and-output-forms.md:51` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 132 | §9.1 C6 | section-only | `chapter_09/09.21-the-interface-granularity-batching-and-output-forms.md:52` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 133 | §9.1 C6 | section-only | `chapter_09/09.21-the-interface-granularity-batching-and-output-forms.md:53` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 134 | §9.1 C6 | section-only | `chapter_09/09.22-the-derivation-chain-unit-of-derivation-and-the-laws.md:4` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 135 | §9.1 C6 | section-only | `chapter_09/09.22-the-derivation-chain-unit-of-derivation-and-the-laws.md:42` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 136 | §9.1 C6 | section-only | `chapter_09/09.22-the-derivation-chain-unit-of-derivation-and-the-laws.md:44` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 137 | §9.1 C6 | section-only | `chapter_09/09.22-the-derivation-chain-unit-of-derivation-and-the-laws.md:48` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 138 | §9.1 C6 | section-only | `chapter_09/09.22-the-derivation-chain-unit-of-derivation-and-the-laws.md:58` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 139 | §9.1 C6 | section-only | `chapter_09/09.22-the-derivation-chain-unit-of-derivation-and-the-laws.md:69` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 140 | §9.1 C6 | section-only | `chapter_09/09.22-the-derivation-chain-unit-of-derivation-and-the-laws.md:91` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 141 | §9.1 C6 | section-only | `chapter_09/09.22-the-derivation-chain-unit-of-derivation-and-the-laws.md:114` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 142 | §9.1 C6 | section-only | `chapter_09/09.22-the-derivation-chain-unit-of-derivation-and-the-laws.md:185` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 143 | §9.1 C6 | section-only | `chapter_09/09.23-the-independence-of-a-t.md:23` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 144 | §9.1 C6 | section-only | `chapter_09/09.23-the-independence-of-a-t.md:46` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 145 | §9.1 C6 | section-only | `chapter_09/09.99-change-log.md:7` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 146 | §9.1 C6 | section-only | `chapter_09/09.99-change-log.md:8` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 147 | §9.1 C6 | section-only | `chapter_09/09.99-change-log.md:10` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 148 | §9.1 C6 | section-only | `chapter_09/09.99-change-log.md:99` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 149 | §9.1 C6 | section-only | `chapter_09/TODO.md:11` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 150 | §9.1 C6 | section-only | `chapter_09/TODO.md:12` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 151 | §9.1 C6 | section-only | `chapter_09/TODO.md:13` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 152 | §9.1 C6 | section-only | `chapter_09/TODO.md:14` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 153 | §9.1 C6 | section-only | `CONCEPT-REGISTER.tsv:100` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 154 | §9.1 C6 | section-only | `THEORY-MAP.md:160` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 155 | §9.1 C6 | section-only | `THEORY-MAP.md:372` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 156 | §9.1 C6 | section-only | `THEORY-MAP.md:471` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 157 | §9.1 C6 | section-only | `THEORY-MAP.md:568` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 158 | §9.1 C6 | section-only | `THEORY-MAP.md:571` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 159 | §9.1 C6 | section-only | `BOOK-OUTLINE.md:22` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 160 | §9.1 C6 | section-only | `BOOK-OUTLINE.md:71` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 161 | §9.1 C6 | section-only | `BOOK-OUTLINE.md:162` | no change: cites §9.1 C6 or §9.1; does not restate the tuple or condition (ii)'s necessity (pattern check of the full line, and a whole-book search for both old forms: only §9.20 L24 found) |
| 162 | CON-0183 | concept | `chapter_08/08.103-ten-more-lenses-a-proposed-kernel-scope-adr-and-an-adversarial-report-read-through-its-critic.md:3` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 163 | CON-0183 | concept | `chapter_08/08.103-ten-more-lenses-a-proposed-kernel-scope-adr-and-an-adversarial-report-read-through-its-critic.md:15` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 164 | CON-0183 | concept | `chapter_08/08.103-ten-more-lenses-a-proposed-kernel-scope-adr-and-an-adversarial-report-read-through-its-critic.md:43` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 165 | CON-0183 | concept | `chapter_08/08.123-a-small-constitutional-boundary-agreed-standing-derived-from-determinations-and-admission-as-authority-diverge-and-relational-identity-prescribed.md:31` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 166 | CON-0183 | concept | `chapter_08/08.123-a-small-constitutional-boundary-agreed-standing-derived-from-determinations-and-admission-as-authority-diverge-and-relational-identity-prescribed.md:54` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 167 | CON-0183 | concept | `chapter_08/08.124-standing-kept-apart-from-the-evidential-class-agreed-input-and-transition-rules-against-the-kernel-type-and-a-basing-claim-the-record-cannot-tell-from-a-verification.md:30` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 168 | CON-0183 | concept | `chapter_08/08.124-standing-kept-apart-from-the-evidential-class-agreed-input-and-transition-rules-against-the-kernel-type-and-a-basing-claim-the-record-cannot-tell-from-a-verification.md:68` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 169 | CON-0183 | concept | `chapter_09/09.01-kernel-scaffold.md:25` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 170 | CON-0183 | concept | `chapter_09/09.01-kernel-scaffold.md:88` | no change: C6 head; L92 edited (A-03) |
| 171 | CON-0183 | concept | `chapter_09/09.03-say-no-and-learn.md:3` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 172 | CON-0183 | concept | `chapter_09/09.11-kernel-type-from-req.md:3` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 173 | CON-0183 | concept | `chapter_09/09.20-the-state-space.md:24` | DEFERRED to Part 3 (A-03), as above |
| 174 | CON-0183 | concept | `CONCEPT-REGISTER.tsv:101` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 175 | CON-0183 | concept | `CONCEPT-REGISTER.tsv:184` | EDITED in Part 1 (A-03; Q3 record) |
| 176 | CON-0183 | concept | `CONCEPT-REGISTER.tsv:189` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 177 | CON-0183 | concept | `CONCEPT-REGISTER.tsv:190` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 178 | CON-0183 | concept | `THEORY-MAP.md:180` | **REVISED after the Part 1 verifier (§5):** **EDITED** (#30 corrected and #47: closed reading at the second occurrence; "unless" restated as sufficient) |
| 179 | CON-0183 | concept | `BOOK-OUTLINE.md:169` | no change in Part 1; pre-existing opposite error, as row 69: **CARRY candidate** |
| 180 | CON-0173 | concept | `chapter_08/08.104-one-commission-and-three-replies-a-convergence-the-prompt-set-and-hidden-reasoners-with-no-place-in-d.md:3` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 181 | CON-0173 | concept | `chapter_08/08.104-one-commission-and-three-replies-a-convergence-the-prompt-set-and-hidden-reasoners-with-no-place-in-d.md:20` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 182 | CON-0173 | concept | `chapter_08/08.104-one-commission-and-three-replies-a-convergence-the-prompt-set-and-hidden-reasoners-with-no-place-in-d.md:64` | no change: history text; cites CON-0173 for the common, versioned value only (D-07 marker); does not state the result as shown |
| 183 | CON-0173 | concept | `chapter_08/08.128-a-kernel-that-answers-before-inference-agreed-in-form-the-grant-as-authority-agreed-and-assessment-kept-apart-from-construction-and-decision.md:36` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 184 | CON-0173 | concept | `chapter_08/08.128-a-kernel-that-answers-before-inference-agreed-in-form-the-grant-as-authority-agreed-and-assessment-kept-apart-from-construction-and-decision.md:68` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 185 | CON-0173 | concept | `chapter_09/09.00-index.md:17` | EDITED in Part 1 (A-01, A-02) |
| 186 | CON-0173 | concept | `chapter_09/09.06-boundary-test-authority-recording.md:255` | no change: history entry (TT2 / review C15); states what follows, not "shown" under no premise |
| 187 | CON-0173 | concept | `chapter_09/09.07-boundary-test-the-evaluator.md:165` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 188 | CON-0173 | concept | `chapter_09/09.18-evidence-in-the-record.md:273` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 189 | CON-0173 | concept | `chapter_09/09.20-the-state-space.md:65` | no change: already qualified by §9.07 L86 (B-06 at S0378–S0402) |
| 190 | CON-0173 | concept | `chapter_10/10.02-bounded-contexts.md:88` | no change: names the concept only |
| 191 | CON-0173 | concept | `chapter_10/10.04-context-map.md:65` | no change: a gloss citing §9.07 L86 itself; does not state the result as shown |
| 192 | CON-0173 | concept | `chapter_10/10.05-published-language.md:246` | no change: already qualified (B-06 at S0378–S0402) |
| 193 | CON-0173 | concept | `chapter_10/10.05-published-language.md:318` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 194 | CON-0173 | concept | `chapter_10/10.05-published-language.md:326` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 195 | CON-0173 | concept | `CONCEPT-REGISTER.tsv:143` | no change: CON-0142's INVALID as-stated meaning, a record of the claim as stated; its restated form CON-0173 is corrected (the Professor's disposition; A listed L143 "to correct") |
| 196 | CON-0173 | concept | `CONCEPT-REGISTER.tsv:174` | EDITED in Part 1 (A-01) |
| 197 | CON-0173 | concept | `THEORY-MAP.md:433` | EDITED in Part 1 (A-01) |
| 198 | CON-0138 | concept | `chapter_09/09.06-boundary-test-authority-recording.md:55` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 199 | CON-0138 | concept | `chapter_09/09.07-boundary-test-the-evaluator.md:24` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 200 | CON-0138 | concept | `CONCEPT-REGISTER.tsv:139` | EDITED in Part 1 (A-01) |
| 201 | CON-0138 | concept | `CONCEPT-REGISTER.tsv:143` | no change: CON-0142 as stated (INVALID), as above |
| 202 | CON-0138 | concept | `CONCEPT-REGISTER.tsv:144` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 203 | CON-0138 | concept | `CONCEPT-REGISTER.tsv:149` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 204 | CON-0138 | concept | `CONCEPT-REGISTER.tsv:191` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 205 | CON-0138 | concept | `CONCEPT-REGISTER.tsv:192` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 206 | CON-0160 | concept | `chapter_09/09.00-index.md:19` | EDITED in Part 1 (A-08); does not restate the formula |
| 207 | CON-0160 | concept | `chapter_09/09.09-is-trust-a-primitive.md:36` | EDITED in Part 1 at L40, L42 (A-05); L36 is the claim head |
| 208 | CON-0160 | concept | `CONCEPT-REGISTER.tsv:161` | EDITED in Part 1 (A-05) |
| 209 | CON-0160 | concept | `THEORY-MAP.md:396` | **REVISED after the Part 1 verifier (§5):** supported in part: the acceptance disjunct is missing (verifier §3 item 13). Not an approved Part 1 line: **CARRY candidate** |
| 210 | CON-0177 | concept | `chapter_08/08.00-index.md:146` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 211 | CON-0177 | concept | `chapter_08/08.131-the-record-as-sufficient-state-against-a-present-state-summary-transitions-as-appends-agreed-and-one-estimated-knowledge-state-against-standing-and-class-kept-apart.md:42` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 212 | CON-0177 | concept | `chapter_08/08.131-the-record-as-sufficient-state-against-a-present-state-summary-transitions-as-appends-agreed-and-one-estimated-knowledge-state-against-standing-and-class-kept-apart.md:67` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 213 | CON-0177 | concept | `chapter_08/08.166-a-programme-that-asks-what-the-kernel-must-keep-and-a-reply-that-moves-the-object-from-knowledge-to-history-a-kernel-test-that-keeps-the-names-it-is-given-and-a-state-indexed-by-the-theory-it-is-to-be-independent-of.md:60` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 214 | CON-0177 | concept | `chapter_08/08.166-a-programme-that-asks-what-the-kernel-must-keep-and-a-reply-that-moves-the-object-from-knowledge-to-history-a-kernel-test-that-keeps-the-names-it-is-given-and-a-state-indexed-by-the-theory-it-is-to-be-independent-of.md:97` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 215 | CON-0177 | concept | `chapter_08/08.168-a-refusal-to-freeze-a-candidate-kernel-a-counterexample-requirement-that-keeps-two-tests-and-a-countermodel-apart-and-a-guarantee-over-what-is-admissible-that-an-empty-admission-meets.md:36` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 216 | CON-0177 | concept | `chapter_08/08.168-a-refusal-to-freeze-a-candidate-kernel-a-counterexample-requirement-that-keeps-two-tests-and-a-countermodel-apart-and-a-guarantee-over-what-is-admissible-that-an-empty-admission-meets.md:77` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 217 | CON-0177 | concept | `chapter_09/09.00-index.md:18` | EDITED in Part 1 (A-07); F31 already named |
| 218 | CON-0177 | concept | `chapter_09/09.08-is-history-a-primitive.md:98` | no change: result 1 already names F31 |
| 219 | CON-0177 | concept | `CONCEPT-REGISTER.tsv:149` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 220 | CON-0177 | concept | `CONCEPT-REGISTER.tsv:178` | no change: meaning already has "regress F31" |
| 221 | CON-0177 | concept | `THEORY-MAP.md:418` | no change: does not restate the Lemma's premise list |
| 222 | CON-0177 | concept | `THEORY-MAP.md:563` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 223 | CON-0177 | concept | `THEORY-MAP.md:564` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 224 | CON-0269 | concept | `chapter_09/09.04-invariants-that-cannot-fail.md:51` | no change: C4 head; L54 edited (A-16) |
| 225 | CON-0269 | concept | `CONCEPT-REGISTER.tsv:117` | no change: CON-0116's INVALID as-stated meaning; its "restated form" pointer stays valid |
| 226 | CON-0269 | concept | `CONCEPT-REGISTER.tsv:270` | EDITED in Part 1 (A-16, A-17a) |
| 227 | CON-0270 | concept | `chapter_09/09.00-index.md:15` | EDITED in Part 1 (A-09) |
| 228 | CON-0270 | concept | `chapter_09/09.05-a-recorded-rule-must-reach-the-actor.md:32` | no change: C4 header already states the restricted form |
| 229 | CON-0270 | concept | `CONCEPT-REGISTER.tsv:119` | no change: CON-0118 as stated (INVALID) |
| 230 | CON-0270 | concept | `CONCEPT-REGISTER.tsv:271` | EDITED in Part 1: role and reviewed columns only; meaning unchanged |
| 231 | CON-0117 | concept | `chapter_08/08.12-provenance-settles-what-identity-could-not.md:32` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 232 | CON-0117 | concept | `chapter_08/08.12-provenance-settles-what-identity-could-not.md:175` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 233 | CON-0117 | concept | `chapter_09/09.05-a-recorded-rule-must-reach-the-actor.md:15` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 234 | CON-0117 | concept | `chapter_09/09.05-a-recorded-rule-must-reach-the-actor.md:56` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 235 | CON-0117 | concept | `CONCEPT-REGISTER.tsv:118` | EDITED in Part 1: role, history and reviewed columns; meaning unchanged |
| 236 | CON-0117 | concept | `CONCEPT-REGISTER.tsv:140` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 237 | CON-0117 | concept | `THEORY-MAP.md:379` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 238 | CON-0117 | concept | `BOOK-OUTLINE.md:173` | no change: cites the concept; restates no corrected wording (read by hand at settlement) |
| 239 | §9.4 C4 | claim | `chapter_08/08.05-verifying-a-reconstruction.md:54` | no change: "a governance practice, cannot be closed by any rule on an input set" agrees with the corrected text (the Governance pen, S0049 L126) |
| 240 | §9.4 C4 | claim | `BOOK-OUTLINE.md:33` | no change: "gate inputs are closed" with ~; consistent with the verified present holding (S0049 L121); the row names no enforcement |
| 241 | §9.4 C4 | concept | `chapter_09/09.00-index.md:14` | no change: the §9.4 row does not restate C4's channels |
| 242 | §9.4 C4 | concept | `chapter_09/09.99-change-log.md:124` | this settlement's own change-log row |
| 243 | §9.4 C4 | concept | `CONCEPT-REGISTER.tsv:117` | no change: CON-0116 as stated (INVALID) |
| 244 | §9.4 C4 | concept | `CONCEPT-REGISTER.tsv:270` | EDITED in Part 1 (A-16, A-17a) |
| 245 | §9.4 C4 | concept | `THEORY-MAP.md:378` | no change: the §9.4 map line does not restate C4's channels |
| 246 | §9.4 C4 | section-only | `chapter_05/05.06-what-an-act-covers.md:18` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 247 | §9.4 C4 | section-only | `chapter_05/05.06-what-an-act-covers.md:70` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 248 | §9.4 C4 | section-only | `chapter_05/05.06-what-an-act-covers.md:98` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 249 | §9.4 C4 | section-only | `chapter_06/06.00-index.md:23` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 250 | §9.4 C4 | section-only | `chapter_06/06.05-recording-authority-without-holding-it.md:20` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 251 | §9.4 C4 | section-only | `chapter_06/06.05-recording-authority-without-holding-it.md:85` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 252 | §9.4 C4 | section-only | `chapter_06/06.05-recording-authority-without-holding-it.md:136` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 253 | §9.4 C4 | section-only | `chapter_08/08.00-index.md:109` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 254 | §9.4 C4 | section-only | `chapter_08/08.00-index.md:211` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 255 | §9.4 C4 | section-only | `chapter_08/08.05-verifying-a-reconstruction.md:95` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 256 | §9.4 C4 | section-only | `chapter_08/08.06-independence-of-a-check.md:14` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 257 | §9.4 C4 | section-only | `chapter_08/08.06-independence-of-a-check.md:83` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 258 | §9.4 C4 | section-only | `chapter_08/08.06-independence-of-a-check.md:114` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 259 | §9.4 C4 | section-only | `chapter_08/08.12-provenance-settles-what-identity-could-not.md:127` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 260 | §9.4 C4 | section-only | `chapter_08/08.12-provenance-settles-what-identity-could-not.md:215` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 261 | §9.4 C4 | section-only | `chapter_08/08.17-adopted-is-not-verified-and-the-record-must-outlast-prose.md:74` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 262 | §9.4 C4 | section-only | `chapter_08/08.51-incompleteness-cited-as-a-justification-and-the-regress-that-ends-at-root-acts.md:42` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 263 | §9.4 C4 | section-only | `chapter_08/08.67-two-records-disagree-on-who-verified-and-a-state-read-as-an-act.md:16` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 264 | §9.4 C4 | section-only | `chapter_08/08.67-two-records-disagree-on-who-verified-and-a-state-read-as-an-act.md:52` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 265 | §9.4 C4 | section-only | `chapter_08/08.67-two-records-disagree-on-who-verified-and-a-state-read-as-an-act.md:145` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 266 | §9.4 C4 | section-only | `chapter_08/08.69-a-circularity-closed-by-an-act-outside-the-record-and-an-appointment-without-an-identity.md:21` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 267 | §9.4 C4 | section-only | `chapter_08/08.71-a-registrar-appointed-past-a-bar-by-session-and-registering-its-own-appointment.md:21` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 268 | §9.4 C4 | section-only | `chapter_08/08.93-twelve-questions-answered-twice-a-kernel-said-to-admit-and-lenses-that-cannot-converge.md:3` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 269 | §9.4 C4 | section-only | `chapter_08/08.93-twelve-questions-answered-twice-a-kernel-said-to-admit-and-lenses-that-cannot-converge.md:42` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 270 | §9.4 C4 | section-only | `chapter_08/08.93-twelve-questions-answered-twice-a-kernel-said-to-admit-and-lenses-that-cannot-converge.md:60` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 271 | §9.4 C4 | section-only | `chapter_09/09.01-kernel-scaffold.md:101` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 272 | §9.4 C4 | section-only | `chapter_09/09.05-a-recorded-rule-must-reach-the-actor.md:21` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 273 | §9.4 C4 | section-only | `chapter_09/09.06-boundary-test-authority-recording.md:122` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 274 | §9.4 C4 | section-only | `chapter_09/09.06-boundary-test-authority-recording.md:217` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 275 | §9.4 C4 | section-only | `chapter_09/09.10-required-capabilities.md:105` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 276 | §9.4 C4 | section-only | `chapter_09/09.10-required-capabilities.md:232` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 277 | §9.4 C4 | section-only | `chapter_09/09.10-required-capabilities.md:251` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 278 | §9.4 C4 | section-only | `chapter_09/09.11-kernel-type-from-req.md:11` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 279 | §9.4 C4 | section-only | `chapter_09/09.11-kernel-type-from-req.md:63` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 280 | §9.4 C4 | section-only | `chapter_09/09.16-reassessment.md:81` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 281 | §9.4 C4 | section-only | `chapter_09/09.16-reassessment.md:172` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 282 | §9.4 C4 | section-only | `chapter_09/09.16-reassessment.md:185` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 283 | §9.4 C4 | section-only | `chapter_09/09.16-reassessment.md:365` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 284 | §9.4 C4 | section-only | `chapter_09/09.16-reassessment.md:478` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 285 | §9.4 C4 | section-only | `chapter_09/09.18-evidence-in-the-record.md:206` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 286 | §9.4 C4 | section-only | `chapter_09/09.19-req-and-a-when-a-minimal-kernel-is-well-posed.md:40` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 287 | §9.4 C4 | section-only | `chapter_09/09.19-req-and-a-when-a-minimal-kernel-is-well-posed.md:59` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 288 | §9.4 C4 | section-only | `chapter_09/09.19-req-and-a-when-a-minimal-kernel-is-well-posed.md:71` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 289 | §9.4 C4 | section-only | `chapter_09/09.19-req-and-a-when-a-minimal-kernel-is-well-posed.md:78` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 290 | §9.4 C4 | section-only | `chapter_09/09.19-req-and-a-when-a-minimal-kernel-is-well-posed.md:428` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 291 | §9.4 C4 | section-only | `chapter_09/09.20-the-state-space.md:5` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 292 | §9.4 C4 | section-only | `chapter_09/09.99-change-log.md:12` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 293 | §9.4 C4 | section-only | `chapter_09/09.99-change-log.md:13` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 294 | §9.4 C4 | section-only | `chapter_09/09.99-change-log.md:14` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 295 | §9.4 C4 | section-only | `chapter_09/09.99-change-log.md:15` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 296 | §9.4 C4 | section-only | `chapter_09/09.99-change-log.md:16` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 297 | §9.4 C4 | section-only | `chapter_09/09.99-change-log.md:55` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 298 | §9.4 C4 | section-only | `chapter_09/09.99-change-log.md:56` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 299 | §9.4 C4 | section-only | `chapter_09/09.99-change-log.md:122` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 300 | §9.4 C4 | section-only | `chapter_09/TODO.md:31` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 301 | §9.4 C4 | section-only | `chapter_10/10.02-bounded-contexts.md:111` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 302 | §9.4 C4 | section-only | `chapter_10/10.02-bounded-contexts.md:215` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 303 | §9.4 C4 | section-only | `chapter_10/10.03-ownership-of-invariants.md:113` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 304 | §9.4 C4 | section-only | `CONCEPT-REGISTER.tsv:195` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 305 | §9.4 C4 | section-only | `THEORY-MAP.md:138` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 306 | §9.4 C4 | section-only | `THEORY-MAP.md:139` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 307 | §9.4 C4 | section-only | `THEORY-MAP.md:141` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 308 | §9.4 C4 | section-only | `THEORY-MAP.md:143` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 309 | §9.4 C4 | section-only | `THEORY-MAP.md:158` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 310 | §9.4 C4 | section-only | `THEORY-MAP.md:386` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 311 | §9.4 C4 | section-only | `BOOK-OUTLINE.md:21` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 312 | §9.4 C4 | section-only | `BOOK-OUTLINE.md:30` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 313 | §9.4 C4 | section-only | `BOOK-OUTLINE.md:32` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 314 | §9.4 C4 | section-only | `BOOK-OUTLINE.md:172` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 315 | §9.4 C4 | section-only | `BOOK-OUTLINE.md:181` | no change: cites §9.4 or another of its claims or lines, not C4's channels |
| 316 | §9.1 C6 | (rerun) | `chapter_09/09.99-change-log.md:124` | this settlement's own change-log row(s) (Part 1 summary row and the verbatim section-text rows); records the change, restates nothing |
| 317 | §9.1 C6 | (rerun) | `chapter_09/09.99-change-log.md:125` | this settlement's own change-log row(s) (Part 1 summary row and the verbatim section-text rows); records the change, restates nothing |
| 318 | §9.1 C6 | (rerun) | `chapter_09/09.99-change-log.md:126` | this settlement's own change-log row(s) (Part 1 summary row and the verbatim section-text rows); records the change, restates nothing |
| 319 | §9.1 C6 | (rerun) | `chapter_09/09.99-change-log.md:127` | this settlement's own change-log row(s) (Part 1 summary row and the verbatim section-text rows); records the change, restates nothing |
| 320 | §9.4 C4 | (rerun) | `chapter_09/09.99-change-log.md:128` | this settlement's own change-log row(s) (Part 1 summary row and the verbatim section-text rows); records the change, restates nothing |
| 321 | CON-0117 | (rerun) | `chapter_09/09.99-change-log.md:124` | this settlement's own change-log row(s) (Part 1 summary row and the verbatim section-text rows); records the change, restates nothing |
| 322 | CON-0138 | (rerun) | `chapter_09/09.99-change-log.md:124` | this settlement's own change-log row(s) (Part 1 summary row and the verbatim section-text rows); records the change, restates nothing |
| 323 | CON-0160 | (rerun) | `chapter_09/09.99-change-log.md:124` | this settlement's own change-log row(s) (Part 1 summary row and the verbatim section-text rows); records the change, restates nothing |
| 324 | CON-0173 | (rerun) | `chapter_09/09.99-change-log.md:124` | this settlement's own change-log row(s) (Part 1 summary row and the verbatim section-text rows); records the change, restates nothing |
| 325 | CON-0183 | (rerun) | `chapter_09/09.99-change-log.md:124` | this settlement's own change-log row(s) (Part 1 summary row and the verbatim section-text rows); records the change, restates nothing |
| 326 | CON-0269 | (rerun) | `chapter_09/09.99-change-log.md:124` | this settlement's own change-log row(s) (Part 1 summary row and the verbatim section-text rows); records the change, restates nothing |
| 327 | CON-0270 | (rerun) | `chapter_09/09.99-change-log.md:124` | this settlement's own change-log row(s) (Part 1 summary row and the verbatim section-text rows); records the change, restates nothing |
