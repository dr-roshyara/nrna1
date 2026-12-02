CONSOLIDATION S0597–S0621: REPORT G

## 0. Starting-context disclosure (D-T1)
- **Instruction files I was given:**
  - the user's global CLAUDE.md (Anthropic SDK and model notes). Not used.
  - the project's CLAUDE.md (a voting-platform overview). Not used.
  - the project's `.claude/CLAUDE.md` (EP-01 planning, session logs, CONTEXT and plan updates, commit rules). Not used. Where it asks for files to be written or commits made, it conflicts with this read-only commission; I followed the commission and wrote nothing in the repository.
- **Repository state shown to me:** a git status snapshot (branch `election-flow-updated`; a list of modified and untracked files, including a file under `00-access/`) and five recent commit subjects (`docs(knowledgeos): …`). Not used. I did not open, search or infer anything from the files named there.
- **Other injected text, none of it used:** a commit-attribution reminder; MCP server instructions (artifacts, docs, meetings, data, easel); the environment and scratchpad notes.
- **Used:** the system-prompt role (independent reviewer, read-only, report by hand-back, list every file and command); the Professor's dispatch, which named the commission, the copy and my scratch directory; and the commission and the files it names.

## 1. Concordance (task 1)
The copy holds the tool. I ran `python3 -I <copy>/tmp/tools/term_concordance.py C3-TERMS.tsv --out <scratch>/c3-list.md`. The tool has no `--root` option; it takes its root from its own location (the copy). It searched 296 files and listed **601 lines**, the same total as at preparation.
- **Per term:** T01 80 · T02 62 · T03 27 · T04 55 · T05 58 · T06 98 · T07 105 · T08 34 · T09 26 · T10 12 · T11 8 · T12 17 · T13 19.

| term | lines | judged | consistent | ambiguous | inconsistent | qualified | false positives |
|---|---|---|---|---|---|---|---|
| T01 not shown independent | 80 | 80 | 77 | 2 | 0 | 1 | 0 |
| T02 independent arrival | 62 | 62 | 40 | 1 | 0 | 14 | 7 (5 filenames in the index or reference tables; 2 at §9.16 L146 and L421, "arrival order", a message-order sense) |
| T03 no act shown | 27 | 27 | 27 | 0 | 0 | 0 | 0 |
| T04 one prompt | 55 | 55 | 41 | 4 | 2 | 8 | 0 |
| T05 composite file | 58 | 58 | 14 | 2 | 0 | 4 | 38 (24 in Ch. 9, map L525 and register L112: §9.19.4's "composite" mechanism; 00.01 L30 composite predicate; 00.03 L35; 01.15 L14; Ch. 4 index and TODO plus register L23, CON-0022; 05.00 L48 and 05.06 L38, L68, the approved composite; 08.68 L71, L112, a composite score; 08.147 L42) |
| T06 UNRESOLVED | 98 | 98 | 27 | 0 | 0 | 70 | 1 (02 TODO L31, an administrative marker) |
| T07 Zero Lens / removal test | 105 | 105 | 63 | 4 | 1 | 37 | 0 |
| T08 likelihood frame | 34 | 34 | 23 | 0 | 1 | 7 | 3 (index L173 filename; 08.19 L108–109, everyday sense) |
| T09 altitude | 26 | 26 | 8 | 1 | 0 | 15 | 2 (filenames) |
| T10 type match | 12 | 12 | 11 | 0 | 0 | 1 | 0 |
| T11 timestamp uniqueness | 8 | 8 | 7 | 0 | 0 | 1 | 0 |
| T12 audit log | 17 | 17 | 14 | 0 | 0 | 3 | 0 |
| T13 descent | 19 | 19 | 16 | 0 | 0 | 3 | 0 |

- **What the marks mean.** "Qualified" covers two kinds of use:
  - a quotation or reconstruction in the source's voice (§8.1nn.2);
  - a use that follows its own section's recorded sense. Examples: the lane resolver's and the bootstrap's UNRESOLVED in §8.69–§8.84, "no lane matched" (§8.74 C3, a homonym recorded at §8.84 L120); the Zero lens senses of §8.91 C6 and §8.148.2; S0601's and S0619's "altitude".
- **Coverage (task 3: homonyms and recorded senses):** every recorded sense listed was followed, except T09 at §8.158 L42 (below).
- **How each line was judged.** Every line has a judgement.
  - **340 lines in their wider context:** §8.156–§8.162 whole; index rows L103–107 and L167–177; THEORY-MAP L7, L265–267 and L326–336; summary lines 42, 69, 206, 245 and 298–352; change-log rows 255 and 260–267; and the targeted lines listed in §8.
  - **261 lines on the tool's snippet only** (about 180 characters around the match). These are mostly source quotations in §8.29–§8.141 (T06, T07, T08) and homonymic uses in Ch. 4, 5 and 9 (T05). A misreading there is possible; this is reported, not ruled out.

## 2. Inconsistent and ambiguous uses, with corrections (tasks 2, 4, 5, 6, 7)

| file:line | term | mark | correction | note text | R3 (claim citations; section-only count) |
|---|---|---|---|---|---|
| 08.158:45 (§8.158 C2) | T08 | **inconsistent** | "where likelihood is the probability that X matters" → "where the likelihood of an observation under a hypothesis is its probability given that hypothesis, here 'X matters' or 'X unnecessary'" | *(corrected at consolidation S0597–S0621, G: likelihood is P(E \| H), as in §8.06 C4; the derivation already uses P(gap \| need) and P(gap \| no need), so the verdict is unchanged)* | §8.158 C2: 08.159:30, 08.161:57, TODO8:16 (none restates the gloss); 25 section-only |
| 01.03:29 (§1.3) | T07 | **inconsistent** | "tested by a removal test of grade against provenance" → "tested by an independence test of grade against provenance (each varied with the other held fixed)" | *(consolidation S0597–S0621, G: the removal test decides necessity relative to a requirement set (RESEARCH-PURPOSE L50; §8.153 C1); orthogonality is a question of independence (§8.139 C2; §8.161 C2, Z8))* | §1.3: no claim citations; 49 section-only |
| 08.160:9 and 08.160:10 (§8.160.1) | T04 | **inconsistent** (qualifier dropped, *outside*) | add "[Int]": "advisers answer one prompt [Int] and then one commission"; "an answer to one prompt [Int] or to one commission" | *(consolidation S0597–S0621, G: the qualifier of C2 carried)* | §8.160 C2: ch00 TODO:28, 08.99:266, 08.162:33, TODO8:16; 12 section-only |
| 08.162:10 (§8.162.1; not a listed form, T01 restated) | T01 | outside | "for answers that are not independent" → "for answers not shown to be independent" | *(consolidation S0597–S0621, G: C1's form, §8.06 C3)* | §8.162 C1: no claim citations; 7 section-only |
| 08.158:1 (title) | T01, T05 | ambiguous | "…so oppositions and a position change inside one conversation are read as separate lines, not shown independent [Int]…" → "…read by Session 1 as single documents in five of six, so oppositions and a position change inside one file or conversation look like separate lines; read as one conversation [Int], they are disagreement and instability within one line, the oppositions themselves standing…" | *(consolidation S0597–S0621, G: title aligned with C3 and with index row 173)* | §8.158 C3: 08.00:175, 08.00:177, 08.99:264, 08.99:266, 08.160:29, 08.160:34, 08.160:41, 08.160:87, 08.162:33, TM:334; 18 section-only |
| 08.158:42 (§8.158 C2) | T09 | ambiguous (an unmarked sense) | "an item at another altitude from its list-mates" → "an item at another level (S0604's sense: a constraint among things; not S0601's altitudes, §8.156 C2)" | *(consolidation S0597–S0621, G: sense marked)* | as §8.158 C2 above |
| 08.158:61 (§8.158.4) | T07 | ambiguous (home misplaced) | "the book's removal test is §8.87 C5" → "the book's removal test is RESEARCH-PURPOSE test 1; (B)'s version, with only its invariant half, is read at §8.87 C5" | *(consolidation S0597–S0621, G)* | §8.158 (section-only, 25 lines listed under §8.158 C2) |
| 08.159:36; 08.161:43; 08.154:48 | T07 | ambiguous (a missed existing home) | "three senses" / "a third sense" → "several senses, among them §8.91 C6 (what is absent), §8.148.2's two operations, §8.154 C1's five-way question and the removal test of §8.153 C1" | *(consolidation S0597–S0621, G: §8.91 C6 (C98), the Zero lens as what is absent, was settled before C160; unless it is ruled the same as §8.148.2's second operation)* | §8.159 C2: 08.00:176, 08.99:265, 08.161:35, 08.161:42, 08.161:43, 08.161:64; §8.161 C2: ch00 TODO:28, 08.159:43, TODO8:17; §8.154 C1: 12 claim citations (among them 08.159:36 and 08.161:43) |
| 08.160:29; 08.00:175; THEORY-MAP 334 | T04 | ambiguous (who did not trace it) | "its source (S0365 (B)) not traced" → "its source (S0365 (B)) not traced by S0617" | *(consolidation S0597–S0621, G: the book traces it, C1 L33)* | §8.160 C1: ch00 TODO:32, 08.158:52, 08.162:31, 08.162:44, TODO8:17; 11 section-only |
| THEORY-MAP 265 | T04 | ambiguous (outside) | "A third answer to one prompt" → "A third answer to one prompt [Int; the prompt not shown]" | *(consolidation S0597–S0621, G: §8.90 lineage, the Professor's reading [Int])* | §8.90: no claim citations; 50 section-only |
| THEORY-MAP 330 | T01 | ambiguous (two lineage levels at once) | "(not shown independent of each other; one voice)" → "(one reviewer's readings, citing one another, one voice, §8.156.2 Across; §8.155 C2)" | *(consolidation S0597–S0621, G)* | §8.156 C1: 16 claim citations (among them 08.00:172–173, 08.157:34 and 08.157:48–50, 08.158:41–46, TM:331–332) |
| 08.157:68 (§8.157.6) | T02 | ambiguous | "That the ledger's arrivals are independent (…) (C1)" → add ": not shown independent" | *(consolidation S0597–S0621, G: the form of §8.156.6 and §8.158.6)* | §8.157 C1: 08.158:33, 08.159:27, TM:446 |
| 08.00:173 (the filename slug "composite-files-read-as-one-voice") | T05 | ambiguous (a stale slug) | keep the filename; add to the row: "slug 'read as one voice' superseded by the title (§8.158 C3: one file removes independence, not the oppositions)" | as stated | no R3 (identifier) |

## 3. Qualifier restatements (task 4, Part B adapted)

| claim (qualifier) | inside | outside |
|---|---|---|
| T01 "not shown independent" (§8.06 C1, C3, C4; §8.158 C2) | all 80 listed uses; plain language at 08.156:9, 08.157:10, 08.162:9 | **08.162:10** ("not independent"; not a listed form) |
| T04 "one prompt [Int]" (§8.160 C2; §8.162 C1) | 08.160:1, 31, 36, 38, 41, 68; 08.162:31, 32; 08.00:175; SUMMARY 345; THEORY-MAP 334; 08.99:264; 08.90:5 and 80 (the Professor's reading, Int, declared there) | **08.160:9, 08.160:10**; **THEORY-MAP 265** |
| T08 "in a likelihood frame only, on condition" (§8.156 C2); "the bound LR ≤ 1, neutrality an assumption" (§8.158 C2) | 08.156:1, 36, 40; 08.00:171, 173; SUMMARY 331, 338; THEORY-MAP 330, 332; 08.158:1, 41; 08.158:10 (says "in a likelihood frame" and keeps the frame) | none (08.158:45 keeps the frame but misdefines likelihood; see §2) |
| T13 "in the copy model" (§8.156 C1; §8.158 C2) | 08.156:1, 9, 33, 66; 08.158:41, 43, 80; 08.00:171; SUMMARY 330; THEORY-MAP 330; 08.99:260; 08.162:33 | none |

**Checklist (task 5):**
- **T01, T02 and T05:** no listed use states lineage beyond the evidence it cites, apart from the ambiguous THEORY-MAP 330 and the stale slug at index 173.
  - 08.160:32 says "Not shown independent" where a recorded shared factor (S0365 (B)'s sentence carried by the commission) would *refute* independence under §8.06 C3: understated, not overstated.
  - 08.116:88, 08.33:30 and SUMMARY 42 state "one voice" or "one line" with cited evidence.
- **T03:** no use gives an adviser's reply the standing of an act. Every "settled", "complete" and "the project's" is denied standing (THEORY-MAP L7; A1).

## 4. Drift outside the list (task 6; one line each)
- 08.160:12: "a refinement within one conversation" drops C2's "[Int]" (one conversation by successive prompts).
- 08.162:9: "answers by advisers in one conversation" drops C1's "[Int; the prompt not shown]".
- 08.19:108: C10's header uses "likelihood" in an everyday sense, an unmarked homonym of §8.06 C4's likelihood frame.
- "Composite" has two defined homes with no homonym note: §9.19.4 L173 (a derivable mechanism) and §8.158 C3 (a file of several voices).
- C3-TERMS T07's definition home omits §8.91 C6, the book's settled Zero lens claim.

## 5. Summary (≤ 15 lines)
1. **Verified facts:**
   - The copy's tool lists 601 lines, the same as at preparation. All were judged: 340 in their wider context, 261 on the snippet only.
   - Most lines are consistent (379) or qualified (161). False positives: 51, mostly the "composite" homonym in Ch. 9 and filenames.
   - Inconsistent: 4 lines. Ambiguous: 14 lines.
2. **Main defect:** §8.158 C2 L45 misdefines likelihood as "the probability that X matters". The bound it derives uses the correct conditional probabilities, so the verdict stands; the gloss should be corrected.
3. **Qualifiers dropped:**
   - "[Int]" on "one prompt" in §8.160.1 items 1–2 and THEORY-MAP 265.
   - "shown" in §8.162.1 item 2.
   - T08 and T13 restatements all stay inside their qualifiers.
4. **A missed home:** §8.154, §8.159 C2 and §8.161 C2 count the book's Zero Lens senses without §8.91 C6.
5. **Others:**
   - §1.3 uses "removal test" for a test of orthogonality.
   - §8.158 L42 uses "altitude" in S0604's sense, unmarked, against §8.156 C2's recorded sense.
6. **No checklist finding** for T03. Lineage findings are limited to ambiguous wording, not overstatement.
7. **Interpretations and recommendations:** the corrections and note texts in §2 are proposals. None is resolved by this report, and R3 lists were produced for each.
8. **Unproven:** the snippet-only judgements; whether §8.91 C6 is the same as §8.148.2's second operation (that decides whether the "three senses" counts are defects).

**Process independence:** this review is process-independent (a separate session reading only the frozen copy and the commission's files, with no other reviewer's report seen); it is not personal independence from the model family that wrote or reviewed the sections.

## 6. Limits
- §8.06, §1.6 and RULEBOOK-v1.5 were not opened. The T01, T03 and T08 definitions were checked against their restatements in §8.156 C1 and C2, §8.158 C2 and THEORY-MAP L7, not against the homes themselves.
- No corpus source was opened. Part A of the qualifier tool was not run (the commission leaves it to the section reviewers).
- No difference noticed between the commission, REVIEWER-NOTE and REVIEWER-INSTRUCTIONS on this task, except that `term_concordance.py` takes no `--root`; its root is the copy by construction.

## 7. Out-of-scope observations
None beyond §4.

## 8. Every file opened and every command run
**Files opened with Read** (all paths under `docs/knowledgeos/knowlegeos_manual_theory_20261018/`):
- `06-theory/manuscript/review/CONSOLIDATION-S0597-S0621/COMMISSION-G.md`
- `…/CONSOLIDATION-S0597-S0621/REVIEWER-NOTE.md`
- `…/CONSOLIDATION-S0597-S0621/SCOPE.md`
- `…/CONSOLIDATION-S0597-S0621/C3-TERMS.tsv`
- `03-methodology/REVIEWER-INSTRUCTIONS.md`
- `<copy>/tmp/tools/term_concordance.py`
- `<copy>/06-theory/manuscript/chapter_08/` 08.156, 08.157, 08.158, 08.159, 08.160, 08.161 and 08.162 (whole)
- scratch `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/71a8c7a9-1fb5-468e-a645-129958bf1c39/scratchpad/cons0597-g/c3-list.md`

**Lines printed with sed or awk, all in the copy:**
- chapter_08/08.00-index.md L107, L167–177
- THEORY-MAP.md L265, L326–336
- SUMMARIES/08.SUMMARY.md L42, 69, 206, 245, 298–352
- chapter_08/08.99-change-log.md L255, L260–267
- 08.90 L5, L80; 08.91 L86–92, L110; 08.33 L28–32; 08.153 L37, 47, 51–52, 68, 89 (and `grep -n -i circular` on that file); 08.148 L27; 08.154 L48; 08.116 L88; 08.19 L108–109
- chapter_01/01.03 L27–30; chapter_09/09.00-index.md L12; chapter_00/00.03 L33–36; chapter_01/01.15 L14; chapter_00/TODO.md L28

**Commands:**
1. `ls -la` of `<copy>/tmp/tools/term_concordance.py` and `book_synonyms.tsv`; `mkdir -p <scratch>`.
2. `python3 -I <copy>/tmp/tools/term_concordance.py C3-TERMS.tsv --out <scratch>/c3-list.md` and the same with `--count`.
3. `ls` of the lane's `tmp/tools/inbound_citations.py`; `python3 -I <lane>/tmp/tools/inbound_citations.py --root <copy> --help`.
4. `python3 -I <lane>/tmp/tools/inbound_citations.py --root <copy> "§8.158 C2" "§8.158 C3" "§8.159 C2" "§8.161 C2" "§8.160 C1" "§8.160 C2" "§8.162 C1" "§8.157 C1" "§8.156 C1" "§8.90" "§1.3" "§8.154 C1" > <scratch>/r3.txt`, summarised with awk and sed. The harness also saved that command's terminal output to its own tool-results file; I did not open that file.
5. `python3 -I <copy>/tmp/tools/book_search.py --help` (the copy's tool, which searches the copy).
6. `python3 -I <copy>/tmp/tools/book_search.py "(three|third|further) senses? of the zero|zero lens.{0,40}sense|sense.{0,40}zero lens"`.
7. `grep -oE` / `grep -cE` on scratch files, to count lines read in context.

**Not opened or run:** no file in item 5 of REVIEWER-NOTE, nothing in `00-access/`, no working chapter, map, register or summary, no git command, no diff, and no corpus file.
