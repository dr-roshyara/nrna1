CONSOLIDATION S0622–S0647: REPORT H

**Reviewer H: term concordance for T07–T13 on the frozen copy (2026-12-02)**

## 0. Starting context

| Item given to me | Used? |
|---|---|
| The user's global CLAUDE.md (model IDs, SDK notes) | No |
| Project CLAUDE.md and `.claude/CLAUDE.md` (PublicDigit platform, engineering process, session-log rules) | No. They are product-phase rules. I wrote no file in the repository and kept no session log. |
| The git status snapshot (branch `election-flow-updated`, modified and untracked files) | No |
| Recent commit subjects (`b601e575f` "consolidation S0622–S0647 frozen copy", and others) | No. I read them only as confirmation that a frozen copy exists. I ran no git command. |
| The agent system prompt (independent reviewer role, read-only, fixed limits) | Yes, throughout |
| MCP server instructions (artifacts, docs, meetings, data) and the commit-attribution reminder | No |
| The dispatch message (commission path, terms T07–T13, scratch directory) | Yes |

## 1. Concordance

**Generation (verified).** I ran `python3 -I <copy>/tmp/tools/term_concordance.py C3-TERMS.tsv --out <scratch>/c3-list.md` from the consolidation folder. It searched 313 files and listed 1,058 lines for all thirteen terms.
- Counts for my terms: T07 165, T08 22, T09 167, T10 50, T11 39, T12 38, T13 54.
- Total for T07–T13: **535**, the same as the preparation figure.

**Every line was judged; none was sampled.** A scratch script printed each listed line in the copy with a window of 170–300 characters around each match. Where context was needed I read further in the section, and I read every definition home in column 4 that the judgements relied on.

| Term | Listed | Judged | Consistent | Ambiguous | Inconsistent | Qualified | False positives (other sense) |
|---|---|---|---|---|---|---|---|
| T07 stale | 165 | 165 | 163 | 2 | 0 | 0 | 0 |
| T08 evidence material | 22 | 22 | 20 | 2 | 0 | 0 | 0 |
| T09 not shown independent | 167 | 167 | 160 | 6 | 0 | 1 | 0 |
| T10 for standing only / authority axis | 50 | 50 | 33 | 0 | 17 | 0 | 0 |
| T11 regime neutrality | 39 | 39 | 11 | 4 | 0 | 0 | 24 |
| T12 time-indexed | 38 | 38 | 14 | 0 | 4 | 15 | 5 |
| T13 refuse-all | 54 | 54 | 50 | 0 | 3 | 1 | 0 |
| **Total** | **535** | **535** | **351** | **14** | **24** | **17** | **29** |

**Notes on the classes:**
- **T07:** many uses are the ordinary relational sense applied to the book's own maintenance. I counted these as consistent. They include the 47 register rows "stale note removed" (CONCEPT-REGISTER L11–L265) and 9 THEORY-MAP counts lines (L529–L537, "stale as before").
- **T07, source values:** "Stale" as a value of a status set (§5.04 L40 and L70, CON-0081) and as STALE (§8.14 L59, §9.05 L33) is the sources' term, kept apart from "superseded". Consistent.
- **T11 false positives (24):**
  - contract neutrality (§6.07 L3, L69, L115; §8.23 L35, L125; §8.128 L22; BOOK-OUTLINE L43; THEORY-MAP L441);
  - subject-matter neutrality (§8.09 L34, L41);
  - the "Zero / Neutrality" lens (§8.45 L7, L8, L34, L35, L69, L70);
  - likelihood neutrality, P(gap | need) = P(gap | no need) (§8.158 L1, L41, L45; 08.00 L173; 08.99 L262, L272; SUMMARY 08 L339; THEORY-MAP L332). This one states its own sense coherently.
- **T12 qualified (15):** "knowledge as a time-indexed state", in the sense of S0488, S0490 and S0503, stated and mapped in its own sections (§8.133 L5, L34, L104, L109; §8.134 L1, L47, L60, L71, L180; §8.135 L24; §8.136 L34; 08.00 L149; 08.99 L207; SUMMARY 08 L218; THEORY-MAP L308).
- **T12 false positives (5):** "a time-indexed version" of an item, an identity question (§8.39 L73; §8.90 L60; §8.93 L53; §8.121 L108; §8.129 L97). This is a general adjective, not §8.170's sense, and it does not conflict with it.
- **T09 qualified (1):** §8.162 L37 separates independence in process from independence in information.
- **T13 qualified (1):** §8.103 L43 states T7's scope in full.

## 2. Inconsistent and ambiguous uses

All are normal severity. Corrections are proposals.

| file:line | Term | What is wrong | Correction and note text | R3 (inbound claim citations, on the copy) |
|---|---|---|---|---|
| **(I-1)** §8.144 index row 08.00 L159 | T10 | The row says "times on the authority axis". §8.144 C2's header (L85) says "the source's times **in form** on the authority axis", and the body (L97) says "In form for standing". The row drops "in form". | "times **in form** on the authority axis, for standing only, D-05 input" | §8.144 C2: 35 lines (below) |
| **(I-2)** §8.170 L1, L27, L31; §8.171 L1, L27, L30; §8.176 L1, L29, L33; 08.00 L185, L186, L191; THEORY-MAP L344, L345, L350; SUMMARY 08 L369 (16 lines) | T10 | Each cites §8.144 C2 as its home, or restates a claim that does. Each writes "in part, on the authority axis, for standing only" and drops the home's "in form". C3-TERMS column 4 also records the sense as "the times in form on the authority axis, for standing only". "In part" (some times have no field) is a different restriction from "in form" (agreement in structure only). Without "in form", the mapped part reads as agreement in substance. This is a home qualifier not carried (K12; X-2's "carries the home's qualifier"). | "… in part and in form, on the authority axis, for standing only (§8.144 C2)". *Note:* "Restated at consolidation S0622–S0647 (H): the home's 'in form' carried (§8.144 C2, L85, L97)." | §8.144 C2 claim citations: 08.00 L176, L191; 08.99 L265; §8.145 L11, L24, L58, L110; §8.147 L50; §8.148 L43; §8.149 L38, L44, L46–L48; §8.152 L50; §8.161 L37, L39; §8.166 L42, L48, L49, L54, L59; §8.170 L27, L30, L31, L33; §8.171 L27, L30, L35; §8.176 L1, L29, L33, L35; THEORY-MAP L335, L350. I did not check the uses outside T10's lines (§8.145–§8.166) for the same drop. |
| **(I-3)** §8.171 L1 ("complete (time-indexed)"), §8.171 L27 ("completeness typed and time-indexed"), 08.00 L186 and THEORY-MAP L345 ("complete (typed, time-indexed)") | T12 | The home, §8.170 C1 (L27, L30), gives completeness relative to a reference X. The non-implication from t₁ to t₂ holds *where the reference is time-indexed*; for a reference fixed at t₁ it does not vary, "trivially" (L30). The four lines call completeness itself time-indexed, so the condition is dropped (conditional qualifier). §8.171 L31 keeps it ("holds where the reference is time-indexed"). | "completeness typed and relative to a reference, its non-implication across times holding where the reference is time-indexed (§8.170 C1 [Ded])" | §8.170 C1 claim citations: 08.00 L186; 08.99 L291; §8.171 L1, L27, L31; §8.173 L26–L28; §8.176 L29, L33, L35; §8.178 L34, L40; THEORY-MAP L345. The tool's "concept" list is long and generic. |
| **(I-4)** §8.175 L25 (C1 header), L59 ("What does not hold"), SUMMARY 08 L373 | T13 | The body's [Ded] (L27) concludes "as written, **and on premise (iv)** [the ADR's kernel is the whole system's], refuse-all meets it". The title (L1), index row L190 and THEORY-MAP L349 carry the premise ("if the ADR's kernel is the whole system's"). The header, the "What does not hold" entry and the summary state the conclusion without it. This is a conclusion beyond its steps, and the "What does not hold" entry is stronger than its claim's body (REVIEWER-NOTE item 11). | Header: "… refuse-all meeting it as written, on premise (iv), the ADR's kernel being the whole system's [Ded] …". L59: "as written, and on premise (iv), refuse-all meets it [Ded] (C1)". Summary: "… met by refuse-all as written, if the ADR's kernel is the whole system's [Ded]". | §8.175 C1: 08.99 L293; §8.176 L35; §8.178 L31. §8.178 L31 already carries "on premise (iv)". |
| **(A-1)** §8.171 L30; §8.176 L32 | T07 | "t_superseded, 'When the state ceased to be current', is CON-0156's sense of superseded, 'stale' in the book (§8.14 C3)". A time at which a state ceased is objective. "Stale" is relational and is said of a claim or copy relative to a later time of use (§8.14 L43; CON-0214). §8.14 C3 keeps "superseded" (objective) and "stale" (relational) apart, so the sentence reads as collapsing its own cut. Its intent (CON-0156's sense, not I-7's link) is right. | "… is CON-0156's sense of superseded (a later change of the world, neither I-7's link nor §8.14 C3's objective supersession of a version); a claim of that state is 'stale' (relational, §8.14 C3) at any later time of use …". §8.176 L32 follows. | §8.171 C1: 12 claim citations (08.00 L193; §8.173 L26, L31, L33; §8.176 L32–L34; §8.178 L1, L34, L36, L42; THEORY-MAP L352). Only §8.176 L32 restates this item. |
| **(A-2)** §8.126 L62 | T08 | "EvidenceReference in the core (L2526) agrees with the evidence material being outside D (§8.95 C4)". The material being outside D agrees. A reference held in the core has no field in D: S0403's ContentReference has "no field" (§8.106 L32), and the evid entry "cites no evidence material" (§8.124 L84). The agreement is stated without "in part". | "… agrees in part: the material outside D (§8.95 C4); a reference to it has no field (§8.106 L32; §8.124 L84)" | §8.126 C1 has 87 claim citations. A book search for "EvidenceReference" finds no restatement of this item (§8.96 L73 is S0372's support relation, mapped separately at §8.96 C5). |
| **(A-3)** §8.179 L38 | T08 | "the entry an assertion about it": "it" refers back to the material. But the evid entry's `about` field names one item (§9.18 L111; §8.106 L32), and the book does not say whether the entry refers to the material (§8.91 L70). | "the material outside D, the entry a producer's assertion about an item (§9.18 L111)" | §8.179 C2: no inbound citations |
| **(A-4)** 08.00 L177; 08.99 L266; §8.162 L1, L30; SUMMARY 08 L352; THEORY-MAP L336 | T09 | "disagreement among answers not shown independent of no fixed weight". This parses as a lineage relation "independent of" a weight. The body (§8.162 L33) says "disagreement among answers not shown independent carries no fixed weight". | "…; disagreement among answers not shown independent: no fixed weight, …" | §8.162 C1: 08.00 L178; §8.163 L50, L57; §8.164 L40, L45, L47, L52; THEORY-MAP L337. §8.164 L52 already uses the clear form. |
| **(A-5)** §8.173 L1, L26 (header); 08.00 L188; THEORY-MAP L347 | T11 | "a/the regime-neutral substrate in direction". The body (L31) agrees in direction only with the *question* (S0525's minimal record, §8.142 C1). It finds the substrate "compatible with those two, not neutral [Int]" and "the minimum not shown unique (T9-04)". The header, index and map omit both, and "the" in the index and map presupposes the substrate. §8.178 L43 relies on "as §8.173 C1 holds ('… not neutral')", which the header does not show. | "a regime-neutral substrate as a question, in direction (§8.142 C1); two regimes show compatibility, not neutrality [Int]; the minimum not shown unique" | §8.173 C1: 08.00 L191, L193; 08.99 L291, L293; §8.176 L1, L29, L35; §8.178 L1, L34, L36, L43, L44, L65; THEORY-MAP L350, L352 |

## 3. Qualifier restatements (adapted Part B)

| file:line | Claim (home) | Inside / outside |
|---|---|---|
| 08.00 L159 | §8.144 C2, "in form on the authority axis" | outside (I-1) |
| §8.170 L1, L27, L31; 08.00 L185; THEORY-MAP L344 | §8.144 C2, "in form" | outside (I-2) |
| §8.171 L1, L27, L30; 08.00 L186; THEORY-MAP L345; SUMMARY 08 L369 | §8.144 C2, "in form" | outside (I-2) |
| §8.176 L1, L29, L33; 08.00 L191; THEORY-MAP L350 | §8.144 C2, "in form" | outside (I-2) |
| §8.136 L42, L94, L106; §8.137 L89, L125, L127; §8.140 L108, L120; §8.141 L66, L82 | "agreed in form / for standing only" | inside |
| SUMMARY 08 L273 | §8.144 C2 | inside ("in form on the authority axis, for standing") |
| §8.171 L1, L27; 08.00 L186; THEORY-MAP L345 | §8.170 C1, "where the reference is time-indexed" | outside (I-3) |
| §8.171 L31; §8.176 L33; 08.00 L185; SUMMARY 08 L368; THEORY-MAP L344 | §8.170 C1 | inside |
| §8.175 L25, L59; SUMMARY 08 L373 | §8.175 C1, premise (iv) | outside (I-4) |
| §8.175 L1; 08.00 L190; THEORY-MAP L349; §8.178 L31 | §8.175 C1 | inside |
| §8.173 L1, L26; 08.00 L188; THEORY-MAP L347 | §8.173 C1, "in direction" | inside for "in direction"; the "not neutral [Int]" result omitted (A-5) |
| §8.178 L34, L43, L55, L65; 08.00 L193; THEORY-MAP L352 | §8.173 C1, "compatible, not neutral [Int]" | inside |
| §8.178 L1; SUMMARY 08 L376 | §8.173 C1 | "neutrality not shown" kept, [Int] dropped. Minor: the label is in the K12 extension "with an Int step". |
| §8.103 L43; §8.87 L59; §8.89 L50; §8.175 L27 | §9.19.6 T7, its scope (B, K1, one record; s₀ outside Req_O) | inside |
| All T09 uses | §8.06 C1, C3 form | inside, apart from the parse issue in A-4 |

## 4. Checklist (REVIEWER-NOTE item 11), for my terms
- **Homonyms read as agreement or divergence:** none found beyond A-1 (stale against superseded) and A-2 (a reference to the material against the evid entry).
- **The span's homonym rulings are followed where they apply:** §8.179 C2 on evidence material, §8.171 C1 that "superseded" is not I-7's link, and §8.173 and §8.178 that compatible is not neutral.
- **Lineage:** every T09 use states the settled form, or a stronger form backed by its evidence:
  - §8.166 L37 cites S0630's own "our earlier decision";
  - §8.158 L52 and §8.164 L38 say "one file removes independence, not the oppositions", which is §8.158 C3's [Int].

  I found no overstatement.
- **Adviser's standing:** none of the uses I read gives an adviser's reply the standing of an act.

## 5. Drift outside the list (one line each, not searched further)
- §8.171 L35 ends with the same sentence twice: "The source leaves the regime under which E_t is compared unstated (.2)." This is a mechanical duplicate.
- §8.109 L32 and §8.179 L12 describe the evid entry as asserting that E (the material) supports the item. This stands against §8.124 L84 ("cites no evidence material") and §8.91 L70 ("not stated in the book"). The tension is mild.
- §8.175 C2's header says "'boring' one voice with S0383 and S0395", while index L190 and THEORY-MAP L349 say "'boring' not shown independent". The body (L37) holds both, for different objects. The index states less than the header.
- §8.170 L27 and L29 cite CON-0214 (b) without its PROVISIONAL status, which §8.171 L31 does mark.

## 6. Summary (15 lines)
1. I generated the concordance on the copy with the copy's own tool: 535 lines for T07–T13, matching preparation.
2. All 535 were judged: 351 consistent, 17 qualified, 14 ambiguous, 24 inconsistent, 29 false positives in another sense.
3. The main finding (I-1, I-2) concerns §8.144 C2's "in form" for the source's times. The span's sections §8.170, §8.171 and §8.176, and their index, map and summary rows, restate the times "in part, on the authority axis, for standing only" without it. §8.144's own index row also drops it.
4. I-3: §8.171 and its index and map rows call completeness "time-indexed" and drop §8.170 C1's condition, "where the reference is time-indexed".
5. I-4: §8.175 C1's header, its "What does not hold" entry and its summary line state "refuse-all meets it" without premise (iv), which the body, title, index and map carry.
6. Ambiguous uses:
   - A-1: t_superseded called "stale", which blurs §8.14 C3's cut;
   - A-2: an EvidenceReference agreement without "in part";
   - A-3: "the entry an assertion about it";
   - A-4: the "not shown independent of no fixed weight" parse, in six restatements of §8.162 C1;
   - A-5: the regime-neutral substrate header and index omit "not neutral [Int]".
7. "Not shown independent" (T09) is used in the settled form throughout; no lineage overstatement was found.
8. T11 is mostly other senses (contract, subject-matter and likelihood neutrality; the Zero / Neutrality lens). The regime-neutral uses follow §8.173 and §8.178.
9. Verified facts: the line texts and the cited home texts quoted above, and the R3 output.
10. Interpretations: whether "in part" was meant to replace "in form" (I-2); I judge it does not, because the home and C3-TERMS both record "in form".
11. Not shown: that any result depends on the dropped qualifiers. I checked no dependents beyond R3.
12. No corpus source was opened; none was needed for term judgements.

**Process independence:** I worked from the commission, the copy and the tools only. I saw no other reviewer's report. My independence is in process, not personal: I am of the same model family as other reviewers in this lane.

## 7. Limits and deviations
- **Not run:** R1, R2, the quotation check, `mechanical_checks.py` and `qualifier_check.py` (Part A). Commission H assigns me no sections (Part A "need not run"), and REVIEWER-NOTE item 4 scopes these tools to a commission's sections. Only R3 was run, for each correction.
- **R3 limit:** in I-2, I did not check whether the 35 inbound citations of §8.144 C2 outside T10's lines also drop "in form".
- **Directory listings (a deviation from the "no directory listing over book folders" rule):** I listed the consolidation folder (`ls -la`; this showed the file names COMMISSION-A to D2, G, INTEGRATION-COMMISSION.md, none opened), the copy root (`06-theory`, `tmp`) and the copy's `tmp/tools`. No file was opened from these listings except the copy's tools.
- **Wrong first R3 target:** my first R3 run used "§8.126 C2" by mistake; I re-ran it for "§8.126 C1".
- **Not reached:** nothing in REVIEWER-NOTE item 5, nothing in `00-access/`, no git command, no corpus source.

## 8. Files opened, commands and searches run
**Files opened (read whole or in part):**
- In the consolidation folder: `REVIEWER-NOTE.md`, `SCOPE.md`, `C3-TERMS.tsv`, `COMMISSION-H.md`.
- In `03-methodology/`: `REVIEWER-INSTRUCTIONS.md` (whole) and `RULEBOOK-v1.5.md` (grep for K6, concordance, qualifier, K12 only).
- Tool sources: the copy's `tmp/tools/book_search.py` (header) and `term_concordance.py` (grep for root); the lane's `tmp/tools/inbound_citations.py` (header).
- Copy files, in part:
  - `CONCEPT-REGISTER.tsv` (rows CON-0156, CON-0214, header);
  - §8.14 (grep);
  - §8.171 (L20–L40);
  - §8.169 (grep, L20–L34);
  - §8.109 (grep W-07);
  - §8.126 (L55–L62; grep);
  - §8.158 (grep C3 and "one file");
  - §8.175 (grep "boring"; L25, L55–L62);
  - §8.166 (grep S0629);
  - §8.144 (L85);
  - §8.170 (L27, L31);
  - §8.173 (L26–L34; grep);
  - §9.19 (grep T7);
  - §8.96 (L73; grep);
  - §8.94 (L36; grep);
  - §8.124 (grep).
- Every line of the copy listed for T07–T13 (535 lines in 178 files, the paths taken from the concordance), read through the scratch script.

**Commands and searches:**
1. `ls -la <consolidation folder>`; `cat REVIEWER-NOTE.md`; `cat SCOPE.md C3-TERMS.tsv COMMISSION-H.md`.
2. `wc -l` and `cat` of REVIEWER-INSTRUCTIONS; `wc -l` of RULEBOOK; `grep -n -i -E "K6|concordance|qualifier|K12"` on RULEBOOK-v1.5.md.
3. `ls <copy>`; `ls <copy>/tmp/tools`; `python3 -I <copy>/tmp/tools/term_concordance.py C3-TERMS.tsv --out <scratch>/c3-list.md`; `grep` for headings and forms in c3-list.md.
4. The scratch path list was extracted from c3-list.md with `grep -o`, `sed` and `sort -u`.
5. `grep` and `awk` on 08.14, CONCEPT-REGISTER (CON-0156, CON-0214).
6. `<scratch>/ctx.py` (written to scratch), run for T07 (`\bstale\b`), T08, T09, T10, T11, T12 (`\btime[- ]indexed\b`) and T13 (`\brefuse-all\b`), with the forms of C3-TERMS.
7. `grep` and `awk` on 08.169 and 08.109; `sed` on 08.171, 08.126, 08.144, 08.170, 08.173 and 08.175; `grep` on 08.158, 08.166, 08.175, 09.19, 08.96, 08.94 and 08.124.
8. `python3 -I <lane>/tmp/tools/inbound_citations.py --root <copy> "§8.171 C1" "§8.126 C2" "§8.179 C2" "§8.162 C1" "§8.144 C2" "§8.173 C1" "§8.170 C1" "§8.175 C1"`, then again with `"§8.126 C1"`.
9. `python3 -I <copy>/tmp/tools/book_search.py "EvidenceReference" "complete \(typed, time-indexed\)|completeness typed and time-indexed" "not shown independent of no fixed weight" "regime-neutral substrate in direction" --max 20`.

**Scratch outputs:**
- `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/52b12e1f-879d-4d05-a010-cbb3cc50a6c7/scratchpad/consH/c3-list.md`
- `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/52b12e1f-879d-4d05-a010-cbb3cc50a6c7/scratchpad/consH/T07.txt`
- `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/52b12e1f-879d-4d05-a010-cbb3cc50a6c7/scratchpad/consH/T09.txt`
- `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/52b12e1f-879d-4d05-a010-cbb3cc50a6c7/scratchpad/consH/r3.txt`
- `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/52b12e1f-879d-4d05-a010-cbb3cc50a6c7/scratchpad/consH/files.txt`
- `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/52b12e1f-879d-4d05-a010-cbb3cc50a6c7/scratchpad/consH/ctx.py`

Nothing in the repository was changed.
