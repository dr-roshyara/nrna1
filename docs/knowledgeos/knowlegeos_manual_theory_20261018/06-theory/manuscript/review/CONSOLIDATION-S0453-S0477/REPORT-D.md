CONSOLIDATION S0453–S0477: REPORT D

**Starting context (D-T1).**
- **Instruction files given:** the user's global CLAUDE.md (notes on the Anthropic SDK and model IDs), the project CLAUDE.md (the voting-platform overview) and .claude/CLAUDE.md (EP-01 to EP-03, the operating loop, session logs and plans). None was used for content. Their session-log, plan and commit duties were not carried out, because the commission makes this review read-only.
- **Repository state:** a git status snapshot on branch election-flow-updated, with modified and untracked files, and five recent commit subjects, including "consolidation S0453–S0477 frozen copy". I saw them and did not use them. I inspected no history.
- **Other injected text:** the agent system prompt, which sets the reviewer role and read-only limits and which I followed; MCP server notes (Claude Data, Docs, Meetings, easel), not used; a commit-attribution reminder, not used.
- **Item 5:** I reached no file that REVIEWER-NOTE item 5 lists.

## Part 1: what was searched
- I ran the copy's own tool: `python3 -I BOOK-UNDER-REVIEW/tmp/tools/term_concordance.py C3-TERMS.tsv --out <scratch>/c3-list.md`.
  - The tool's ROOT is `parents[2]` of its own path, which is the copy (I checked its L21–37). It uses the copy's `book_synonyms.tsv`.
  - It searched 262 files and listed 940 lines. Every hit is a direct form match; no recorded synonym exists for any of the twelve terms.
- **Lines per term:** T01 sufficient state 28 · T02 cache 36 · T03 covers 18 · T04 supersession 497 · T05 refuse-everything 39 · T06 decision policy 18 · T07 producer's context 51 · T08 common-mode 13 · T09 credence 29 · T10 discarding for a purpose 8 · T11 minimal state 15 · T12 one voice 188.
- **Ch. 4 has no hit for any term** (0 lines).
- **How I read the contexts:** a scratch script printed each listed line in full from the copy, cut to about 800 characters around the match. Where the line was not enough, I read the definition homes and the surrounding lines in the copy.

## Part 2: what was confirmed

| term | lines | judged | consistent | ambiguous | inconsistent | qualified | false positives |
|---|---|---|---|---|---|---|---|
| T01 | 28 | 28 | 22 | 2 (08.94:51; 08.129:34: scope "Req's core" dropped) | 0 | 4 (08.130:31; 08.131:22, 57, 59) | 0 |
| T02 | 36 | 36 | 32 | 0 | 0 | 3 (08.123:76; 08.131:64, 169) | 1 (08.21:190, the estate's "cache invalidation") |
| T03 | 18 | 18 | 18 | 0 | 0 | 0 | 0 |
| T04 | 497 | 141 | 99 | 2 (08.123:58; 08.129:167) | 0 | 5 (08.121:34; 08.129:36, 119; 09.05:21; 09.10:233) | 35 (Ch. 9 editorial "superseded" ×23; status labels, or "supersedes" in its everyday sense, ×12) |
| T05 | 39 | 39 | 33 | 1 (09.10:132) | 4 | 1 (08.130:120) | 0 |
| T06 | 18 | 18 | 14 | 3 (08.130:48, 82; THEORY-MAP:304: widened from thresholds to loss functions) | 0 | 0 | 1 (08.106:26, the source's "Decision policy / authority") |
| T07 | 51 | 51 | 45 | 6 (08.124:86; 08.130:62; 08.131:44, 100, 118; 08.00:146) | 0 | 0 | 0 |
| T08 | 13 | 13 | 7 | 3 (08.00:145; 08.SUMMARY:179; THEORY-MAP:304, which follow §8.130 C3) | 2 | 1 (08.131:92) | 0 |
| T09 | 29 | 29 | 23 | 0 | 0 | 6 (08.121:24, 25; 08.125:21, 22; 08.128:31; 08.131:34) | 0 |
| T10 | 8 | 8 | 6 | 2 (08.128:107; 08.130:116) | 0 | 0 | 0 |
| T11 | 15 | 15 | 13 | 0 | 0 | 1 (08.131:31) | 1 (08.96:63, the source heading "Minimal State Aggregate") |
| T12 | 188 | 89 | 86 | 2 (08.131:16; 08.129:167) | 1 | 0 | 0 |

**Inconsistent uses**

| file:line | use | correction | note text | R3 lines and disposition |
|---|---|---|---|---|
| 08.123:117; 08.124:102; 08.125:90; 08.126:56 (carry item 9) | "a refuse-all core meets [them], which the book excludes through Q1 (F-vac, §9.10.5)" | "…which the book excludes through O1–O4, 'nothing accepted' (F-vac, §9.10 L173); constant answerers fail Q1 (§9.13 R5)" | *(R3, consolidation S0453–S0477, D: F-vac's row for ∅, refuse-everything and no-op has Q1 "— (no record)" and O1–O4 "fail (nothing accepted)", §9.10 L173; the form of §8.35 C7, §8.39 C4 and §8.128 C3)* | §8.123.3 and §8.124.3: 0 inbound. §8.125 C3: 08.126:98 (the item tie): no change. §8.126 C1: 15 claim-level lines (stored state, fold, pipelines): none cites the trivial-case sentence, no change. 08.00:145 and 08.00:146 already say "through O1–O4 and Q1": no change. 08.99:191: historical, no change |
| 08.130:102 (C3 heading); 08.130:115 | "agreement across paths … never of no common-mode error", citing §8.06 C2 (CON-0126) for bagged, resampled paths (S0473 L1105) | add the scope: "(CON-0126 is proved for common-mode failures of deterministic checks; for paths with random outcomes it is an analogy, as §8.131 C1 states)" | *(R3, consolidation S0453–S0477, D: CON-0126's scope is deterministic checks, §8.06 C2; §8.131 L92 already cites it as analogy only, W-08)* | 08.00:145 (index row): change to follow. THEORY-MAP:304: change. 08.SUMMARY:179 (found by the concordance; R3 does not list it): change. 08.131:95 (trivial case): no change. 08.99:196 and 08.99:199: historical, no change |
| 08.131:118 | "applicability conditions … one-voice evidence on D-05, and this is a further voice of the same line" | "…and this is the same voice again (the adviser's line), not a further one" | *(R3, consolidation S0453–S0477, D: a source of the same line adds no voice, §8.06 C1; §8.130 L22 forward note)* | Inbound lines are only 08.99:198, 199, 200, THEORY-MAP:305 and 480, BOOK-OUTLINE:214. None restates the phrase: no change. Index 08.00:146 ("one voice on D-05"): no change |

**Ambiguous uses: proposed notes (normal severity)**
- **T07, 08.131:118 (also 08.131:44, 08.131:100, 08.00:146):** a transformation's "domain of validity" is mapped both to the producer's context (§8.112 C2) and to the P-field boundary through D-05 (§8.126 C3). §8.125:58 places conditions on a claim's content at the P-field boundary, not in the producer's context. Choose one home, or state both readings.
- **T07, 08.130:62:** "EvidenceSnapshot" is called the producer's context, "no field". But D_W records cited bases (§9.18 L111). Proposed: "in part: the evidence used may be cited as bases; representation, method and parameters have no field."
- **T07, 08.124:86:** a reliability relation over environment is an assessment *of* the producer (§8.119 C2), not the producer's own method.
- **T06, 08.130:82 (and L48, THEORY-MAP:304):** the line widens decision policy from "thresholds on estimated quantities" to loss functions and selection rules. Note: "(widened here from §8.126 C2's thresholds to objectives and selection rules over estimates)".
- **T10, 08.128:107 and 08.130:116:** these call a read-side filter outside D "discarding for a purpose". §8.122 C1 maps that practice to a withdrawal in form, inside D. Note: "a projection outside D; the sources' discarding for a purpose, which §8.122 C1 maps in form to a withdrawal, here records nothing."
- **T05, 09.10:132:** "refuse-everything in effect" here means no authorization answer is T. That is not F-vac's sense, a system that accepts nothing.
- **T04/T12, 08.129:167:** "T9-21 …, one voice (C3, a homonym only)". A homonym is not evidence on the fork. Proposed: "T9-21: none (S0471's 'supersession' is a homonym, C3)".
- **T12, 08.131:16:** "one voice with §8.130 C1 and §8.119 C1" puts claims where the text should name sources.
- **T01, 08.129:34 and 08.94:51:** add "for Req's core (Th1's scope)".

**Recorded homonyms checked (task 3):**
- "credence" (§8.121 L24) is followed at every line I judged.
- S0471's "supersession" (§8.129 L36) is marked as a homonym where it is used.
- "uncertainty" (§8.131 L34) and "confidence" (§8.128 L31) both follow their recorded senses.

## Part 3: drift found outside the lists (met in the contexts I read)

| file:line | what | why |
|---|---|---|
| 09.20:119, 09.20:120; 09.00:30 | "Open: minimality for Req's core (three output forms)"; "open for the core" | §9.20 L111 records "Decided since: Question O (c)", and TODO L32 records "Closed". These lines are stale (T11's concept in other words) |
| 08.123:58 | supersession "required and not yet built" | Breaks the "not built" convention (BOOK-OUTLINE L55: new text writes "not built in D", or "not admitted"). Proposed: "required and not admitted to D". R3 on §8.123 C1: 08.124:31, 08.124:89, 08.126:89, 08.128:106 already say "not admitted", so no change there |
| 08.121:89 against 08.121:14 | "S0454 adds no second voice to S0453 here (lineage)" | The lineage it cites says "Whether they share a voice with S0453 is not established" |
| 08.112:46 against §8.120 onward | "producer's context" | The home lists context *beside* model and method. Later sections use the phrase as an umbrella for method, model, assumptions and parameters. A gloss is needed |
| 08.126:66, 08.126:74 | "security" thresholds counted as decision policy | The section's own record line (L69) gives Security(D) = true, a boolean beside Constitution(D). The split is not explained, and the index, summary and map rows drop "security". Not checked against S0465 |
| 08.33 title; 08.121:14–15; 08.123:13–15 | "one line", "new/second voice" used as synonyms of "one voice" | Not in `book_synonyms.tsv`, so the concordance misses these uses. Recommend recording them before the next run |

**Coverage**
- **Judged: 485 of 940 lines.** That is every line of T01–T03 and T05–T11, plus:
  - T04: all 101 lines in Ch. 4, Ch. 5, §8.121–§8.131, Ch. 9, BOOK-OUTLINE and the register, plus a sample of 40 drawn as every 10th line (1st, 11th, …) of the 396 out-of-area lines in tool order;
  - T12: all 64 lines in §8.121–§8.131, plus a sample of 25 drawn as every 5th line (1st, 6th, …) of the 124 others.
- **Not judged: 455 lines.** T04: 356 out-of-area lines outside the sample. T12: 99 such lines.
- **Not run:** R1, R2, the quote check and `mechanical_checks.py`. Commission D assigns me no sections; those checks belong to the reviewers who own sections.
- **Not verified against corpus sources:** I opened no source.
- **Out of scope (one line):** 08.123:76, 08.123:137 and 08.128:149 cite §8.95 C5 as the home of "cache". §8.95 contains no form of "cache" in the concordance, and 08.129:178 records the same fault (carry item 10).

**Summary**
1. The concordance ran on the copy: 940 lines, 12 terms, no recorded synonyms. Ch. 4 has no hits.
2. Use is mostly consistent. 7 lines are inconsistent, 21 ambiguous, 25 qualified and 38 false positives.
3. Four sections (§8.123–§8.126) misstate F-vac: refuse-all is excluded by O1–O4, not by Q1. This is carry item 9, confirmed lexically.
4. §8.130 C3 applies CON-0126 to random resampling paths without its deterministic scope. §8.131 C1 already holds the right qualifier. This is high: an unsupported generalisation.
5. §8.131 L118 counts a source of the same line as "a further voice".
6. "producer's context" drifts from one item among three to an umbrella. "Decision policy" widens from thresholds to objectives.
7. Statements that minimality is open for Req's core persist in §9.20.6 and in the 09.00 index row, although Question O (c) decided it.
8. "one line" works as an unrecorded synonym of "one voice", so the concordance under-counts T12.
9. 455 lines of T04 and T12 remain unjudged, with the samples stated above.

**Process independence:** independence here is of process, not of person. I saw no other reviewer's report and did not take part in drafting or settling the work I reviewed.

**Files opened**
- **This folder:** COMMISSION-D.md, REVIEWER-NOTE.md, SCOPE.md, C3-TERMS.tsv.
- **03-methodology:** REVIEWER-INSTRUCTIONS.md, WORKING-INSTRUCTIONS-IN-FORCE.md.
- **The copy, read in part:**
  - tools: `tmp/tools/term_concordance.py` (grep of L21–37), `book_synonyms.tsv` (read by the tool), `book_search.py` (run);
  - chapter_09: `09.20` (L55–124), `09.13` (L96–100; grep), `09.10` (L103–107, L160–180; grep), `09.00` (L30), `TODO.md` (L12);
  - chapter_08: `08.06` (grep), `08.112` (grep), `08.121` (L14, L18–30; grep), `08.122` (grep; L54), `08.123` (L10–16; grep), `08.126` (L66–78; grep), `08.130` (L1–12, L102–104, L115; grep), heading greps of `08.124`, `08.125`, `08.128`, `08.129`, `08.131`;
  - `BOOK-OUTLINE.md` (grep "not built");
  - the single listed line of each of the 164 copy files the concordance named (including the copy's THEORY-MAP, CONCEPT-REGISTER, RESEARCH-PURPOSE and SUMMARIES), read by script;
  - the R3-listed lines, by script.
- **Lane tool:** `tmp/tools/inbound_citations.py`, run with `--root <copy>`.
- **Scratch only** (`/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons0453-d/`): c3-list.md, ctx.py, ctx.txt, files.txt, t05.txt, t07.txt, t08.txt, t04p1.txt, t04p2.txt, t04other.txt, t12p.txt, t12other.txt, r3.txt; plus one harness tool-result file of the T01–T03 contexts.

**Commands and searches**
- mkdir of the scratch directory; ls of the three tool files in the copy.
- `term_concordance.py C3-TERMS.tsv --out` (the copy's tool).
- grep of the tool source for its root; grep, sort and uniq over c3-list.md.
- `python3 -I ctx.py` to print each listed line in context; awk and cut extractions from it.
- sed and grep reads of the copy files listed above.
- `inbound_citations.py --root <copy>` for "§8.123 C1", "§8.123.3", "§8.124.3", "§8.125 C3", "§8.126 C1", "§8.130 C3", "§8.131 C3", plus a script that grepped the R3-listed lines for the affected wording.
- `book_search.py` for "further voice", "adds one voice" and "one voice each".
- No git command, no diff or cmp, no glob, no recursive search, no corpus file opened.
