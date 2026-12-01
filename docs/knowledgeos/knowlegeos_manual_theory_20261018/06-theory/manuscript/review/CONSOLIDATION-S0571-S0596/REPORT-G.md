CONSOLIDATION S0571–S0596: REPORT G

**Starting-context disclosure (D-T1)**
- Instruction files given to me: the user's global CLAUDE.md (notes on the Anthropic SDK and models), the project CLAUDE.md and .claude/CLAUDE.md (PublicDigit product, engineering process, DDD rules, session logs, commit rules). None was used for content. Their only effect was general: I edited nothing and wrote no file in the repository, which the role requires anyway.
- Repository state shown to me: a git status of branch election-flow-updated, with modified session logs, the working START-TIMES.tsv and other files, and untracked files. Not used.
- Recent commit subjects shown to me, among them "consolidation S0571–S0596 frozen copy", "briefs prepared" and "access record entry". Not used. I ran no git command.
- Other injected text: the reviewer system prompt (read-only, independent reviewer), which I followed; a commit-attribution reminder and MCP server instructions, neither used; the Professor's dispatch message, which I followed.

**Verified facts and process notes**
- The copy holds its own `tmp/tools/term_concordance.py`, and that tool's ROOT is the copy. I ran it from the consolidation folder: 289 files searched, **713 lines** listed. This matches the figure at preparation.
- Counts per term: T01 205 · T02 183 · T03 121 · T04 38 · T05 62 · T06 2 · T07 4 · T08 14 · T09 24 · T10 17 · T11 36 · T12 7.
- **Every one of the 713 lines was judged. No line is left unjudged.**
- How I judged: a scratch script printed each hit with the text around the match (±170–260 characters) and the nearest claim or heading above it. Where that context did not settle the sense, I read the line in the copy itself.
- Definitions used: column 4 of C3-TERMS.tsv. I read the homes themselves where needed: §8.150 in full; the claim headers of §8.06, §8.28, §8.31, §8.105, §8.143 and §8.151–§8.155; §8.31 C5; §8.06 C1 and C3; §8.84 L101; §2.7 L19; §9.13 L29–30, L104, L122; §9.20 L65; §8.155 L14–60.
- **Access deviation, disclosed:** one early command used a wildcard (`08.143-*.md`), which the commission forbids. It matched only the copy's §8.143 file, which is the T02 definition home and which I was allowed to read. All later commands named files by full path.
- I listed the consolidation folder once. That showed the names of the other COMMISSION files; I opened none of them.

**Concordance**

| Term | Lines listed | Judged | Consistent | Ambiguous | Inconsistent | Qualified | False positives |
|---|---|---|---|---|---|---|---|
| T01 measure | 205 | 205 | 165 | 3 | 0 | 3 | 34 |
| T02 regime | 183 | 183 | 168 | 4 | 1 | 6 | 4 |
| T03 determinism | 121 | 121 | 112 | 0 | 1 | 7 | 1 |
| T04 factive | 38 | 38 | 34 | 0 | 0 | 4 | 0 |
| T05 read visibility / read rule | 62 | 62 | 45 | 3 | 0 | 4 | 10 |
| T06 architectural standing | 2 | 2 | 1 | 0 | 0 | 1 | 0 |
| T07 mechanism / policy | 4 | 4 | 2 | 0 | 0 | 2 | 0 |
| T08 not shown independent | 14 | 14 | 12 | 0 | 0 | 2 | 0 |
| T09 conditional expectation | 24 | 24 | 22 | 0 | 0 | 2 | 0 |
| T10 scale type | 17 | 17 | 15 | 0 | 0 | 2 | 0 |
| T11 validity window | 36 | 36 | 27 | 1 | 1 | 7 | 0 |
| T12 Int step | 7 | 7 | 7 | 0 | 0 | 0 | 0 |
| **Total** | **713** | **713** | **610** | **11** | **3** | **40** | **49** |

How the columns were applied:
- A reconstruction line (§8.1nn.2) that uses a source's own word in the source's own sense is counted as consistent.
- A line that states its own sense, or follows a recorded homonym, is counted as qualified. That is task 3.

**False positives**
- **T01, 34 lines.**
  - 31 use the verb "to measure" (to quantify or to reflect), not either noun sense: §1.6 L23; §1.9 L25; §4.1 L65; §5.1 L61; §6.6 L73; 08.00 L75; §8.1 L21, L38; §8.18 L206; §8.21 L81; §8.42 L30, L61; §8.44 L32, L55; §8.59 L1, L18, L28, L44, L65; §8.61 L29; §8.63 L117; §8.64 L106; §8.68 L29, L59; §8.141 L73; §8.142 L39; §8.149 L11, L75; THEORY-MAP L234; CONCEPT-REGISTER L59, L61.
  - 3 are file names in reference tables: §8.150 L80, L81; §8.151 L120.
- **T02, 4 lines.**
  - §1.11 L42: "enforcement regimes", ordinary English.
  - §8.126 L111: "regime change", a modelling term.
  - §8.143 L126 and §8.153 L99: file names.
- **T03, 1 line:** §8.155 L88, a file name.
- **T05, 10 lines.**
  - §2.02 L49: "to read rule contracts".
  - §8.19 L95: "atomicity of visibility" in the file-system sense.
  - 8 lines use "read rule" for an invariant discharged at read or derivation time (CON-0114/0167), not the access rule of OQ-25: §8.96 L37; 09.00 L14; §9.4 L29, L31; 09.SUMMARY L12; THEORY-MAP L339; CONCEPT-REGISTER L115, L168. **This is a homonym the book does not record** (see Ambiguous uses).

**Inconsistent uses**

| file:line | Term | Correction | Note text | R3 (inbound) |
|---|---|---|---|---|
| §8.112 L8 (homonym line) | T11 | Replace "is not D's validity (a grant's period, I3, §9.13 L104)" with "is a homonym of D's validity only in part (Validity row, W-01): D's I3 is the adoption's validity, 'the validity of c as set by the act' (§9.12 L21; §9.13 L30), distinct from a grant's period [start, end) (§9.13 L29, L122)". The section's own Validity row (L33) and §8.112.6 (L105) already reject "D's validity is a grant's period (I3)", so L8 contradicts its own settlement | *(R3, consolidation S0571–S0596, G: homonym line restated to agree with the Validity row and §8.112.6.)* | The tool finds no inbound citation at claim or concept level (claim 0, concept 0). Section-level citations of §8.112 C1, C2 and C3 sit in §8.113–§8.137, THEORY-MAP L286, BOOK-OUTLINE L213 and 08.99 L158, L161, L178. book_search finds "grant's period, I3" only at §8.112 L8, so no inbound line restates the sentence |
| §8.130 L81 | T03 | "Q1 is a deterministic function of the record given covers, the identity link and the cut as inputs, and g1 of the record given its call (§9.13; §9.20 Th1, L65; §8.155 C3)". As written it cites Th1 without Th1's own condition (§9.20 L65: "Th1 holds with covers and the link as given inputs") | *(R3, consolidation S0571–S0596, G: Th1's condition restored; decision-level determinism holds on condition, §8.155 C3.)* | §8.130 C2 has one claim-level inbound line (§8.127 L83, as the tool reports it). Section-level lines: 08.99 L196, L199; §8.131; §8.132 L47, L92 (both cite §8.130 C3); THEORY-MAP L304. The phrase occurs only at L81 |
| §8.149 L37 | T02 | "…so that its authority evaluation, CE*, is a well-defined total function". "Its authority regime" calls D's fixed rules a "regime", which is the homonym recorded at §8.143 C1 (W-07: "against the book's fixed, versioned rules CE* and g1") and §8.152 C1 | *(R3, consolidation S0571–S0596, G: "regime" removed for D's own fixed rules, the recorded homonym, §8.143 C1 (W-07).)* | §8.149 C1: claim 0, concept 0; no literal "§8.149 C1" among the 33 section-level lines. The phrase "authority regime" occurs only here |

All three are of normal severity. In each case the meaning elsewhere in the book is right and the local wording contradicts it.

**Ambiguous uses (suggested notes, no correction required)**
- **T01, §8.152 L1, L43, L84.** "Participants … under one measure" should say "one probability measure", given that the same span uses "measure" in two senses.
- **T02, §0.4 L20, L22 and §3.2 L29.** A lifecycle or evolution sense of "regime" ("regime function", "lifecycle regime"). It is not recorded among the senses of "regime".
- **T02, §8.148 L39.** "Regime reference maps **only** to the version u" excludes g, but §8.144 C3 (L111) maps regime to g for Q4, and §8.138 L54 maps it to g. Suggested: "to u for Q1 and to g for Q4".
- **T05, §0.5 L32, L37.** "The visibility part of I-2" is a display sense (I-2: "visible where knowledge is found"). There is no note separating it from §1.7's read visibility.
- **T05, §6.06 L48.** A write prohibition is attributed to "the visibility … boundary of §1.7". §1.7 governs reading; the prohibition belongs to ownership (§6.4).
- **T05, homonym (high-value).** "Read rule" in §9.4 C1 (CON-0114/0167) is a different concept from "read rule" in §9.10 Q2 L44 and OQ-25. A sense note at §9.4 C1 is suggested. The R3 run on §9.4 C1 lists 13 concept-level lines (CON-0114/0167): §8.96 L37 and L107, 09.00 L14, THEORY-MAP L271, L339 and L512, the register rows, and BOOK-OUTLINE L172.
- **T11, §8.149 L64.** "valid-at" is mapped to "a validity window" without saying whose: the grant's, or the adoption's (I3).

**Qualifier restatements (task 4, Part B adapted)**

| file:line | Claim | Inside / outside |
|---|---|---|
| 08.00 L167; §8.152 L1, L12, L56, L58; §8.153 L67; §8.154 L45; §8.155 L40, L45; 08.SUMMARY L310, L319; THEORY-MAP L326, L329; 08.99 L255 | T08 "not shown independent" (§8.152 C2, §8.155 C2) | all inside |
| 08.00 L159; §8.144 L57, L102, L111, L139; 08.SUMMARY L272; THEORY-MAP L318 | T12 §8.144 C3 "[Ded, with an Int step]" | all inside (L57 follows the header's "spread across Q2–Q4"; the others carry "in part") |
| 08.00 L170; §8.155 L1, L48, L52, L58; 08.SUMMARY L320; THEORY-MAP L329 | determinism "on condition" (§8.155 C3) | inside |
| §8.130 L81 | Th1 as "functions of the record" (§9.20 L65's condition) | **outside** (see Inconsistent uses) |
| 08.00 L167; §8.152 L1, L11, L43, L50, L70, L83; 08.SUMMARY L309; THEORY-MAP L326 | read visibility "conditional on a read rule / OQ-25" | inside |
| 08.00 L166; THEORY-MAP L325; 08.SUMMARY L306 | "incomparable" true "for the ≪ preorder only" | inside |
| THEORY-MAP L328; §8.154 L79 | ratio-scale claim "too strong for comparisons of means" | inside |
| 08.00 L151; §8.136 L42, L94, L106; §8.137 L74, L89; §8.140 L108; §8.144 L97 | validity intervals "agreed in form for standing only" | inside |
| 08.00 L168 | factivity "where adopted" (§8.153 C1) | inside for the condition. The [Ded] tag is dropped here, and also for the removal test, while 08.SUMMARY L312 and THEORY-MAP L327 keep it. A tag, not a restrictive qualifier; noted only |

**Lineage checklist (task 5, T08)**
- All 14 T08 uses rest on the evidence they cite: one programme, one day or "within a day or two", five different times, and §8.06 C1 and C3. None says "not independent" or "one working context" without evidence.
- §8.155 C2's "one line" for the two kernel lists cites S0593's own "self-declared revision" and §8.28 L6. It is supported.

**Drift outside the list (task 6, one line each; reported, not searched for)**
- §8.152.2 L39: "S0575 and S0576 are one voice with S0572–S0573", with only a 7.7% text overlap given as evidence. It is restated at THEORY-MAP L326 and relied on at §8.154 L44 ("one adviser voice", tagged [Int]). I did not verify it against the sources. Whether the replies come from one conversation decides the point.
- §8.150 L38, L71; §8.151 L65; §8.153 L48: "D's answers are … functions of the record (§9.20 Th1)" without "with covers and the link as given inputs" (§9.20 L65). This is harmless where it serves as a premise in §8.151 C2's [Ded]; listed so the integration reviewer can decide.
- 08.99 L246: the draft row "met vacuously by D" against the settled §8.151 C2 "not vacuously". This is history in the change log, superseded at settlement; no finding.

**Out of scope (one line each)**
- THEORY-MAP L324 (C156): "S0568–S0569 are one voice with S0565–S0567". This calls a critique and the document it critiques "one voice"; to check at §8.150's rotation.

**Summary**
1. All 713 lines were judged: 610 consistent, 40 qualified, 11 ambiguous, 3 inconsistent, 49 false positives.
2. Three corrections are proposed: §8.112 L8 (T11), §8.130 L81 (T03) and §8.149 L37 (T02). Each is local; R3 finds no inbound line that restates the wording.
3. The most consequential gap is an unrecorded homonym: "read rule" (CON-0114/0167) against "read rule" (OQ-25).
4. The T08 and T12 qualifiers are kept in every listed restatement.
5. One restatement drops a qualifier: §8.130 L81 cites Th1 without §9.20 L65's condition.
6. Recorded homonyms ("measure", "regime", "standing", "mechanism", "projection") are followed wherever a section records them. The exceptions are §8.149 L37 and §8.148 L39.
7. One lineage statement, "one voice" at §8.152.2 L39, rests on thin cited evidence. I did not verify it.
8. What remains unproven: I did not open any corpus source, so the corrections are checked against the book's own homes only, not against the sources. A finding is not resolved because a tool passes.

Process independence: this review is independent in process only. I did not see the other reviewers' reports and did not write the work reviewed; I am one Claude session, not personally independent.

**Files opened**
- Commission and method files:
  - /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0571-S0596/COMMISSION-G.md, REVIEWER-NOTE.md, SCOPE.md, C3-TERMS.tsv
  - …/03-methodology/REVIEWER-INSTRUCTIONS.md and …/03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md
- In the copy (…/CONSOLIDATION-S0571-S0596/BOOK-UNDER-REVIEW/):
  - tmp/tools/term_concordance.py (L1–40), tmp/tools/book_search.py (L1–25), and an `ls -la` of tmp/tools/book_synonyms.tsv
  - 06-theory/manuscript/chapter_08: 08.150 (whole); 08.155 (L14–60); 08.06 (L32–40, L55–64); 08.31 (L96–107); 08.84 (L101); 08.112 (L8, L33, L105, via grep); 08.130 (L81); 08.149 (L33, L37); 08.99 (L246–255)
  - Claim-header greps of 08.105, 08.143, 08.151, 08.152, 08.153, 08.154, 08.155, 08.28, 08.31 and 08.06; pattern greps of 08.152 and 08.154 ("one voice", "one line", "Across the")
  - chapter_09/09.13 (L29–30, L104, L122) and 09.20 (grep "Th1", L65); chapter_02/02.07 (L19) and 02.02 (L49); chapter_00/00.04 (L18–24) and 00.05 (grep "I-2")
  - Every hit line in the 138 files the concordance lists (THEORY-MAP, CONCEPT-REGISTER, BOOK-OUTLINE, RESEARCH-PURPOSE and the SUMMARIES among them), read through the context extracts
- Scratch files I wrote (outside the repository), in /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/b0d250d8-6877-4324-94c1-505e1b63cf08/scratchpad/cons-G/: c3-list.md, files.txt, homes.txt, T01–T12.txt, w160/*.txt, r3-*.txt, scripts/ctx.py
- No file in REVIEWER-NOTE item 5 was opened: no working chapter, map, register, outline, SUMMARIES or BASELINE-REVISIONS, no 02-FILES.jsonl, nothing in 00-access/, no git command. No corpus file and not CORPUS-ALLOWED.tsv. No other reviewer's report. The ROLE-CLASSIFICATION file was not opened.

**Commands run**
1. `cat` of COMMISSION-G.md; `ls` of the consolidation folder; `mkdir` of the scratch directory.
2. `cat` of REVIEWER-NOTE.md, SCOPE.md and C3-TERMS.tsv; `wc` and `cat` of REVIEWER-INSTRUCTIONS.md and WORKING-INSTRUCTIONS-IN-FORCE.md.
3. `python3 -I <copy>/tmp/tools/term_concordance.py C3-TERMS.tsv --out <scratch>/c3-list.md`, run from the consolidation folder.
4. `grep` and `awk` over c3-list.md for counts and file lists.
5. A failed `cat` at the wrong path for §8.150; `sed` of term_concordance.py L1–40; then `cat` of 08.150 at the correct path.
6. `sed` and `grep` of the definition homes listed under Files opened. This step includes the one wildcard command, `grep … 08.143-*.md`.
7. `python3 -I scripts/ctx.py` twice (window 260, then window 170) to build the context extracts; `head`, `tail` and `sed` over them; small in-line Python compressors for T01 and T02.
8. In-line Python matching on 02.02 L49, and on 08.152 and 08.154 for "one voice", "one line" and "Across the"; one ugrep attempt on 02.02 that failed on regex complexity.
9. `python3 -I …/tmp/tools/inbound_citations.py --root <copy>` with "§8.112", "§8.130 C2", "§8.149 C1", "§9.4 C1" and "§8.152 C1". The first call printed to the console; the rerun saved outputs to scratch; then Python filters of those outputs.
10. `python3 -I <copy>/tmp/tools/book_search.py "grant's period, I3" "validity is a grant's period" "authority regime" "deterministic functions of the record" "under one measure" --max 20`.
11. `sed -n 1,25p` of the copy's book_search.py; `sed -n 246,255p` of 08.99.

No lane tool was run without `--root <copy>`, and no `--help` call was made. qualifier_check.py was not run; its Part A belongs to the section reviewers.
