# Consolidation S0622–S0647: stage 2, Part 3

*2026-12-02. The stage-2 writer for Part 3 (the last), under the Principal's approval of SETTLEMENT-PROPOSAL.md (`0567d6547`) with Q1–Q9. Read before starting: STAGE2-PART-1.md (`c2885029c`) and STAGE2-PART-2.md (`3f86bb2e8`), their Deviations and Hand-on sections. Working book only; BOOK-UNDER-REVIEW/ untouched. Lines located by text.*

## 1. Findings applied

Each finding was verified against its source lines and its home on the working book before editing. None failed verification.

| ID | Site(s) | Verified against | Edit |
|---|---|---|---|
| I23 | §8.169–§8.179 status lines; headers of §8.170–§8.178; .2 of §8.169, §8.170, §8.171, §8.174, §8.176, §8.178 | Rulebook §4 (provenance one-line W-tags kept) | 11 status lines to `Status: **settled** (review C1nn, W-ranges; review/C1nn-…/SETTLEMENT.md).`; drafting history ("a draft at drafting … not cited then", "a deviation from the W10 record", "settled since drafting") removed from 8 headers, the citation state kept ("cited as settled"); "withdrawn at review" notes (5) and "moved at review, W appendix" and "(W, appendix A1)" removed from .2. Each removed text appended verbatim to its window's WINDOW-NOTES.md as "Annotations at consolidation S0622–S0647 (I23)". §8.169 L3 skipped (done by Part 2, I18); §8.174's "Title restated at review (filename kept)" moved from the status line into its header |
| I32 | §8.173 C1 L30; §8.176 L35 | S0638 L391 ("Then provenance becomes a strong Kernel candidate."), L404 (Θ ∉ Kernel), L846 ("If reconstruction fails, it belongs in the Kernel", (B)'s); RESEARCH-PURPOSE L49, L54 | (A) reads failure as candidacy (not yet adopted), in direction with placement, and success as exclusion, a placement; "belongs in the Kernel" is (B)'s. §8.176 L35 restated to match |
| I33 | §8.173 .1 item 4, .2 Across, (B) bullet L33 | S0638 L436–441 ("truth at time t", "obsolete vs false knowledge", "completeness"); L752–756 (B)'s "Valid vs. Current vs. Complete", ValidAt/CurrentAt/CompleteRelativeTo | (A) names no such predicates; its nearest are L436–441 / L440–441 |
| I34 | Idx 188; map L347 | §8.173 C1 header and L30, L33 | restored "circular for E", "nor joint exclusion", "(A) not shown independent of the S0613–S0636 line [Int]", "no act shown" |
| I35 | 08.SUMMARY §8.173 line | §8.173 C1 L30 | "ill-posed over D" |
| I36 | §8.173 L1, C1 header L26; Idx 188; map L347 | §8.173 L31 ("compatible with those two, not neutral [Int]"; "the minimum not shown unique (T9-04)") | "a regime-neutral substrate as a question in direction …, two regimes showing it compatible, not neutral [Int], the minimum not shown unique" |
| I37 | §8.174 L1, C1 header, L21; Idx 189; map L348; 08.SUMMARY §8.174; §8.178 L9, L26, L28; Idx 193; map L352 | **Recount without `cmp`** (Python, read-only, over the allowed-list paths): S0640 158 lines, 12 "-duplicate", **146** distinct; S0639 144 lines, 11 "-duplicate", **133** distinct. Q4's figures confirmed | one rule throughout: "-duplicate" set aside, 146 and 133; §8.178's "exceeding its 133 distinct" holds (140 > 133) |
| I38 | §8.174 L20, L27, refs L39; §8.176 L39, refs L65; Idx L196 | forward-reference scan of §8.163–§8.179 (only §8.174 → §8.175 and §8.176 → §8.178) | "(draft)" removed; Idx L196 gains "Forward uses in §8.163–§8.179" naming both |
| I39 | §8.175 C1 header L25, .6 L59, challenge L48; 08.SUMMARY §8.175 | §8.175 L27 premise (iv) and its verdict "as written, and on premise (iv)" | "on premise (iv)" in header, .6, summary; L48: the [Ded] holds on premise (iv) only; under the rival not shown either way |
| I40 | §8.175 title L1, C2 header L33, L37 | §8.97 L76 ("the trivial case does not apply to S0373's programme, since it names commands") | §8.97 C1 → §8.97.3 (L76) |
| I41 | §8.175 .2 Tensions | S0642 L60–62 ("fifth formulation"), L86–87 ("CANDIDATE lifecycle operation, distinct from withdrawal, supersession and retraction"), L111 | tension added to .2 |
| I42 | §8.175 C1 header role tag | role criteria (criterion order; §8.103 C2 as the criteria's example of application) | [Ded] → application (rule (A)). C2's identical tag ("[Ded], supporting, no sub-type fits") was not named by any finding and is left (for the settlement record) |
| I43 | §8.176 L33 | **S0916 L85–87 read by me** (path from CORPUS-ALLOWED.tsv): L85 "### Knowledge time"; L87 "When did the system become justified in accepting it?" | `"Knowledge time" [S0916 L85]`; `corpus_quote_check.py` now finds it (1 found, 0 not found) |
| I44 | Idx 191; map L350 | §8.176 L1, L32 ("expansion in form an append") | "expansion in form the append" (the rows already carried Part 2's I26) |
| I45 | 08.SUMMARY §8.176, §8.178 | RESEARCH-PURPOSE L49, L54 | "(RESEARCH-PURPOSE, not yet adopted)" restored |
| I46 | 08.SUMMARY §8.177 | §8.177 C1 header L31 ("two record states in form [Ded, in D_S]") | label moved to "never adopted" and "adoption revoked", two record states in form |
| I47 | §8.177 refs row (S0397) | §8.177 L3 consulted passages (L945–1017) | L945–1017 added |
| **I48 (high)** | §8.178 title L1, C1 header L34, C2 L44 (step and verdict), .6 L66; Idx 193; map L352; 08.SUMMARY §8.178 | §8.178 L44 premises (i) only-if (RESEARCH-PURPOSE L54), (i′), (ii), (iii); no premise places an element outside the intersection | "not sufficient for placement [Ded]; whether it is necessary is not shown either way; relative to the regimes listed". The step "an element outside the intersection could still be necessary …" now ends "but necessity is not placement (i), and no premise places such an element, so it is not shown that membership of the intersection is unnecessary for placement". R3: §8.176 L39 restated (I38) |
| I49 | §8.179 title L1, C1 header L25, L28, .6 L57, .1 item 2 L10; Idx 194; map L353 | §8.40 C1 L36–37 (caveat W-07: S0231's lists disagree; only "never existed" and "destroyed" stable) | "every other document … one thing" not holding (S0231 types absence); "most precise" a ranking not shown either way |
| I50 | §8.179 L38 | §9.18 L111 (evid: "a recorded claim that an item's content is supported or refuted, by a named producer") | "the entry an assertion about an item (§9.18 L111)" |
| D2-09 | §8.172, §8.175 filenames | Q2 | **no rename**; recorded here and for the settlement record |
| G (08.106:96) | §8.106 L96 (.3) | §8.88 C5 (homonym: a claim's retraction against `ewdr`); §8.177 C1 (gradual withdrawal with no counterpart) | "partly met" restated: S0405's "process", a claim's retraction, has no counterpart; the earlier annotation kept as history inside the new note |
| G (08.105:32) | §8.105 L32 | §8.102 C2; §8.88 C5 | "a claim's withdrawal has no kind in D, a homonym of the withdrawal of reliance, `ewdr`" |
| G (Idx 108 / map L267) | Idx 108; map L267 | §8.92 L71 ("*Only (a) and (c) act on a purpose-free question.*"; (b) `ewdr` for a purpose) | purpose-free invalidation: annulment or a refuting entry; `ewdr`/`erst` only for a named purpose |
| H A-2 | §8.126 L62 | §8.95 C4; §8.106 L32 (ContentReference "no field"); §8.124 L84 ("cites no evidence material") | "agrees in part: the material outside D; a reference to it has no field in D" |
| H A-4 | §8.162 L1, L30; Idx 177; map L336; 08.SUMMARY L352 | §8.162 L33 ("disagreement among answers not shown independent carries no fixed weight") | "not shown independent: no fixed weight" at all five; 08.99 L266 is history, not rewritten |
| G (08.88:102) | §8.88 L102 | §9.18 L120 ("S0888: retraction does not delete") | pointer note added: the phrase stands at §9.18 L120 |
| Coverage (D, D2) | Ch. 8 TODO, new row **T8-10** beside T8-09; T8-09's pointer updated | line checks: S0641 L104–105 (KnowledgeCore against S1-F007's Knowledge Context); S0642 L72 (procedural knowledge outside scope); S0643 L3 ("if anything", the empty-kernel case), L35, L317; S0644 L74–75; S0638 L815–822 ((B)'s substrate lists no provenance) | unhomed row; D2's "circular unless invariants are fixed independently" **not located** in S0641 by search, recorded as a reviewer's paraphrase, not verified |

**Counts:** applied 19 span findings (I32–I50) + I23 + 6 outside rows (G ×4, H ×2) + the TODO row = 27 items; D2-09 recorded, no edit. Not applied: none.

## 2. Deviations

- **D-1 (method):** edits were made by a guarded script (scratch `ged.py`): each old string asserted to occur exactly once, all edits of a batch applied or none. 70 replacements in 9 batches; one batch failed its guard (§8.175, a string occurring twice, title and C2 header) and was split into two guarded edits; nothing was written by the failed run. The T8-10 row was inserted by a script that checked its cell count against T8-09. The 08.99 row was appended in the shell (6 cells, as its neighbours).
- **D-2:** I23 removed "drafting history" only as the integration named it (header citation history, draft hashes, "withdrawn at review"/"moved at review"/"appendix A1" notes in .2). "*Withdrawn at review (W-nn)*" markers in claims and .6 (e.g. §8.170 L59, §8.175 L62) are settlement markers listed in SCOPE §2.8 and were kept. "Title restated at review (filename kept)" was kept in every header (it explains the filenames; D2-09).
- **D-3:** I42 changed C1's tag only; §8.175 C2 carries the same "[Ded], supporting, no sub-type fits" for "met by refuse-all as C1" and was not named by any finding. Left; for the carry list.
- **D-4:** I49 also restated §8.179 .1 item 2 (plain language), which said S0231 "names more kinds": an R3 consequence of the same finding.
- **D-5:** I37 also updated §8.178 L9 (plain language, "132 distinct files") and Idx 193 / map L352 ("exceeding its 132 distinct"), which the integration judged "stays true under either rule"; changed to 133 for one rule throughout.
- **D-6:** H A-4's sixth line, 08.99 L266, is a change-log row (history) and was not rewritten; the Part 3 change-log row says so.
- **D-7:** D2's coverage item "circular unless invariants fixed independently" was not found in S0641 by search; entered in T8-10 as unverified.
- **D-8:** S0916 was read by me at L85–87 only (allowed source, the Principal's correction); `corpus_quote_check.py` read S0916 L85 internally.
- **Sources opened (cited lines only):** S0638 (L388–392, L402–405, L436–441, L752–768, L815–828, L845–847); S0639 and S0640 (whole, for the recount); S0641 (searches; L104–105 via grep); S0642 (L58–62, L72, L86–87); S0643 (L3, L35, L317 and a search); S0644 (L74–75); S0916 (L85–87). Book homes: RESEARCH-PURPOSE L48–54; §8.40 L36–37; §8.92 L71; §8.97 L76; §8.106 L32; §8.124 L84; §9.18 L111, L120; §8.162 L33.

## 3. R3

`inbound_citations.py` on §8.173 C1, §8.174 C1, §8.175 C1, §8.175 C2, §8.176 C1, §8.178 C1, §8.178 C2, §8.179 C1, §8.105 C1, §8.126 C1, §8.162 C1, §8.92 C5, §8.106 C1, §8.177 C1 (637 output lines).

| Target | Claim | Concept | Section-only | Disposition |
|---|---|---|---|---|
| §8.173 C1 | 15 | 0 | 9 | edited here: Idx 188/191/193, §8.176 L35 (I32), map L347; stays true: §8.176 L1, L29, §8.178 L1, L34, L36, L43 ("not neutral" now in the header), L44, L65; 08.99 rows history |
| §8.174 C1 | 5 | 0 | 5 | all edited (I37) or stay true (§8.178 L26 "exceeding" holds) |
| §8.175 C1 | 3 | 0 | 20 | §8.176 L35 and §8.178 L31 stay true (only-if reading; "on premise (iv)" carried); change-log history |
| §8.175 C2 | 5 | 0 | 18 | not affected (removal mapping unchanged; I40/I41 local) |
| §8.176 C1 | 2 | 16 | 7 | not affected (concept lines CON-0098 cite the senses, unchanged) |
| §8.178 C1, C2 | 5 | 0 | 15 | Idx 193, map L352, .6 edited (I48); §8.176 L39 restated; §8.179 L1, L33, L40 not affected ("known by the system") |
| §8.179 C1 | 0 | 0 | 4 | not affected |
| §8.105 C1 | 32 | 0 | 36 | not affected: none restates L32 (as the integration found) |
| §8.126 C1 | 85 | 0 | 50 | not affected: no restatement of the EvidenceReference item |
| §8.162 C1 | 8 | 0 | 14 | the parse phrase gone everywhere outside 08.99 history; §8.163–§8.164 lines use their own form, stay true |
| §8.92 C5 | 10 | 0 | 104 | 08.94:61 keeps "for a purpose" (consistent); others cite other parts of C5; not affected |
| §8.106 C1 | 44 | 0 | 57 | L96 is in .3, not C1; no claim line restates "partly met" |
| §8.177 C1 | 7 | 0 | 5 | not affected (I46 is a summary label) |
| **Total** | **226** | **16** | **344** | 0 left at "reassess" |

**Phrase searches** for the replaced wordings over Ch. 0–10, the summaries and the map (08.99 excluded as history): "reads as placement" 0; "neither necessary nor" 0; "132 distinct" 0; "independent of no fixed weight" 0; "ewdr/erst or a refuting" 0; `"knowledge time" [S0916` 0; "§8.175, draft" 0; "(draft)" 0 in §8.163–§8.179 (16 remain in §8.57–§8.77, outside scope); "partly met" 1 (inside the new note, as history); "withdrawal has no kind in D" 1 (inside the new "a claim's withdrawal …"); "most precise" only in quotations of the source and in the restated verdicts.

## 4. X-2 rows

Item · cited home or source line · phrase read · judgement.

1. I32 · S0638 L391 · "Then provenance becomes a strong Kernel candidate." · consistent
2. I32 · S0638 L404 · "Θ ∉ Kernel" · consistent
3. I32 · S0638 L846 · "If reconstruction fails, it belongs in the Kernel" ((B)) · consistent
4. I32 · RESEARCH-PURPOSE L49, L54 · "not yet adopted"; "a kernel candidate only if it is necessary (1) and not delegable (3)" · consistent
5. I32 (§8.176 L35) · §8.173 C1 L30 as now restated · "reads failure as candidacy … in direction with placement" · consistent
6. I33 · S0638 L436–441 · "truth at time t", "obsolete vs false knowledge", "completeness" · consistent
7. I33 · S0638 L752–756 · "Valid vs. Current vs. Complete"; "Test ValidAt, CurrentAt, CompleteRelativeTo" · consistent
8. I34 · §8.173 C1 header, L30, L33 · "circular for E"; "nor joint exclusion"; "(A) not shown independent of the S0613–S0636 line [Int]"; "no act shown" · consistent
9. I35 · §8.173 C1 L30 · "ill-posed over D" · consistent
10. I36 · §8.173 L31 · "compatible with those two, not neutral [Int]"; "the minimum not shown unique (T9-04)" · consistent
11. I36 · §8.142 C1 (via §8.173 L31) · "agreed in direction at §8.142 C1" · consistent
12. I37 · S0640 (whole) · 158 lines, 12 "-duplicate", 146 distinct · consistent
13. I37 · S0639 (whole) · 144 lines, 11 "-duplicate", 133 distinct · consistent
14. I38 · §8.175 (settled) · S1-F020/F021 on S0393–S0395 after the boundary · consistent
15. I38 · §8.178 C2 (as restated) · "relative to the regimes listed" · consistent
16. I39 · §8.175 L27 · "as written, and on premise (iv), refuse-all meets it" · consistent
17. I40 · §8.97 L76 · "the trivial case does not apply to S0373's programme, since it names commands" · consistent
18. I41 · S0642 L60–62, L86–87, L111 · "fifth formulation"; "CANDIDATE lifecycle operation, distinct from withdrawal, supersession and retraction" · consistent
19. I42 · ROLE-CLASSIFICATION criteria; §8.103 C2 · application, rule (A) · consistent
20. I43 · S0916 L85 · "### Knowledge time" · consistent
21. I44 · §8.176 L1, L32 · "expansion in form an append" · consistent
22. I45 · RESEARCH-PURPOSE L49 · "not yet adopted" · consistent
23. I46 · §8.177 L31 · "two record states in form [Ded, in D_S]" · consistent
24. I47 · §8.177 L3 · "L945–1017" · consistent
25. I48 · §8.178 L44 premises (i)–(iii); RESEARCH-PURPOSE L54 · only-if; "necessity is not placement" · consistent
26. I49 · §8.40 L37 · "the source's own lists disagree …; Only 'never existed' and 'destroyed' are stable" · consistent
27. I50 · §9.18 L111 · "a recorded claim that an item's content is supported or refuted, by a named producer" · consistent
28. G 08.106:96 · §8.88 C5; §8.177 C1 · homonym; "gradual withdrawal with no counterpart" · consistent
29. G 08.105:32 · §8.102 C2; §8.88 C5 · "a claim's withdrawal has no kind"; `ewdr` · consistent
30. G Idx 108 / map L267 · §8.92 L71 · "Only (a) and (c) act on a purpose-free question" · consistent
31. H A-2 · §8.95 C4; §8.106 L32; §8.124 L84 · material outside D; "no field"; "cites no evidence material" · consistent
32. H A-4 · §8.162 L33 · "not shown independent carries no fixed weight" · consistent
33. G 08.88:102 · §9.18 L120 · "(S0888: retraction does not delete)" · consistent
34. T8-10 · S0641 L104–105; S0642 L72; S0643 L3, L35, L317; S0644 L74–75; S0638 L815–822 · as quoted in the row · consistent (item (f) not located: recorded as unverified)

**34 rows, all consistent.** *What they show:* that each home was read and judged by the writer of the edit, the same check that caught none of the defects at the windows; evidence for the Governance Engineer's X-2 evaluation, not a verification.

## 5. Checks

- `register_home_check.py`: 254 rows with a section home; **0 flags** (register not edited by this Part).
- `mechanical_checks.py --files` on the 19 changed chapter files (§8.88, §8.105, §8.106, §8.126, §8.162, §8.169–§8.179, index, 08.99, TODO): **3,825 references resolved, 0 unresolved**; duplicate section and subsection numbers: 0.
- `corpus_quote_check.py`: §8.176 1 found, 0 not found (I43); §8.172–§8.175, §8.177–§8.179, §8.88, §8.105, §8.106, §8.126, §8.162: 0/0 (no anchor-form quotes). *Limit:* house-form quotes are not checked by the tool; the new house-form quotes (S0638, S0642, S0643, S0644, §8.40, §8.92, §9.18) were checked by hand against the lines above.
- 08.99 Part 3 row: 6 cells. T8-10: 11 cells, as T8-09.

## 6. For the settlement record

- **Q2 (D2-09):** filenames of §8.172 and §8.175 kept; the restated titles inside the sections carry the claims.
- **I37, Q4:** recounted without `cmp`: 146 (S0640) and 133 (S0639), "-duplicate" set aside; one rule applied throughout.
- **I43:** settled from the source, S0916 L85 (the Principal's correction on SCOPE §2.4).
- **For the carry list:** §8.175 C2's role tag (D-3); D2's unlocated "circular" item (T8-10 (f)); "(draft)" pointers in §8.57–§8.77 (16, outside scope, seen by phrase search, not examined); T8-10 open.
- **BOOK-OUTLINE L220:** not touched (the Professor marks it done).
