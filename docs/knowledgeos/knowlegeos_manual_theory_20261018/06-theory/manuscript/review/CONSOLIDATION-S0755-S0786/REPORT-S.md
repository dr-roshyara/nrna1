CONSOLIDATION S0755–S0786: REPORT S

**Starting context.** Here is what I was given at the start and whether I used it:
- My agent system prompt, in the reviewer role. Used; it is binding in the order it sets.
- The dispatch message. Used.
- Three CLAUDE.md files: the user's global file, the project file `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/CLAUDE.md`, and `.claude/CLAUDE.md`. Not used. They cover product engineering, plans and session logs, none of which applies to a read-only review.
- A git status snapshot (branch election-flow-updated) and five recent commit subjects. Not used, and nothing was inferred from them.
- A reminder about commit attribution. Not used.
- Instructions from MCP servers (artifacts, docs, data, easel). Not used.

## 1. Concordance

The copy's tool exists. I ran it on the repaired list and it wrote 1,218 lines to `/tmp/claude-1891886374/s/367339677447/scratchpad/reader-S/c3-list.md`.

**Verified fact: the commission's fixed-string search misses one T09 hit.** The tool prints each hit as a snippet of about 90 characters around the first match of the row's combined regex. If a line matches another form of the row before "preserved history", the phrase can fall outside the snippet. That is what happened to THEORY-MAP L377: its snippet is line 636 of the output, and it shows only "Update ≠ Overwrite". So `grep -F "preserved history"` on the output finds 10 lines under T09, not 11.

To check this, I made a second list holding only my three forms and ran the copy's tool on it (`three-forms.tsv` → `three-forms-list.md`, in my scratch folder). It gives 11 / 18 / 3. `book_search.py` on the copy confirms the same lines, apart from the summary, which it does not search. Output line 255 (under T02) also contains "preserved history". It is the same line as 08.203 L1, which is already under T09, so it is not counted twice.

| Form | Hits | Judged | Consistent / ambiguous / inconsistent / qualified | False positives |
|---|---|---|---|---|
| "preserved history" (T09) | 11 lines (13 uses: index L218 and summary L433 each have two) | 11 | 10 / 1 / 0 / 0 | 0 |
| "a projection of" (T16) | 18 | 18 | 7 / 2 / 1 / 6 | 2 (08.62 L12; 08.133 L23: "Language is a projection of meaning", a sense about language, quoted from a source) |
| "nothing but an act confers" (T17) | 3 | 3 | 0 / 1 / 0 / 2 | 0 |

Every hit was judged; nothing was sampled. In the paths below, "08.x" stands for `BOOK-UNDER-REVIEW/06-theory/manuscript/chapter_08/08.x-…md`.

**T09, judged against §8.134 C1, §8.136 C1, §8.203 C2–C4 and §8.204 C1–C2:**
- **08.00-index L218: consistent.** The text is "Update ≠ Overwrite and preserved history in direction…" and "K_t →^{Δ_t} K_{t+1} with a preserved history in form with the fold". I checked the second against S0782 L427 and L451: there H = {K_0,…,K_t} sits outside K_t, so the ill-foundedness of §8.203 C4 does not reach it.
- **08.203 L1: consistent.** It restates C2 ("Update = Create New Version + Preserve History", in direction).
- **SUMMARIES/08.SUMMARY.md L433: consistent.** It is the same text as index L218.
- **THEORY-MAP L377: ambiguous.** See F6.
- **08.144 L46: consistent.** It quotes S0529 inside a homonym note on "projection".
- **08.144 L63: consistent in sense, but the qualifier falls outside.** See F4.
- **08.144 L86: consistent.** It is a record line for S0528 ("LEVEL A — PRESERVED HISTORY").
- **08.161 L37: consistent.** It quotes the source and keeps "in direction; in form for Req's core…".
- **08.171 L20: consistent.** It reports the source on its own terms (.2).
- **08.171 L33: consistent.** It keeps "in direction".
- **08.185 L58: consistent.** It keeps "in form for Req's answers, given inputs accepted by a recorded step".

**T16, judged against the observation's projection (§8.195 C2, §8.200 C2, §8.202 C1) and CON-0033/CON-0260:**
- **08.22 L125: ambiguous.** It uses the CON-0260 sense. See F5.
- **08.62 L12: false positive.**
- **08.99 L422: consistent.** It is a change-log copy of S0731's "K_t as a projection of Ω", the source's word with no home applied.
- **08.99 L461: qualified.** It is a change-log copy of 08.197 L33.
- **08.131 L51: qualified.** It uses the epistemic sense, scoped "holds for evidence", as C3 is.
- **08.133 L23: false positive.**
- **08.153 L38: qualified.** It quotes S0581 L660, and the section records that sense as a homonym of CON-0260 (L58).
- **08.159 L37: inconsistent.** See F1.
- **08.181 L20 and L23: consistent.** Both report the source's "projection/extraction" sense in .2, with "perhaps".
- **08.194 L21: consistent.** It is a source quote in .2.
- **08.194 L54: consistent.** It keeps "in direction".
- **08.196 L20: consistent.** It reports the source in .2.
- **08.197 L20: consistent.** It reports the source in .2.
- **08.197 L33 and L41: qualified.** They follow §8.195 C2 ("subset and projection taken as one, which §8.195 C2 keeps apart").
- **08.200 L10: qualified.** It keeps "where a state is read as values on dimensions".
- **08.202 L33: ambiguous.** See F2 and F2b.

**T17, judged against §1.6:**
- **01.00 L44 and 01.06 L1: qualified.** Both keep "recognized standing (given A1, stipulated)".
- **08.107 L50: ambiguous.** See F3.

## 2. Findings: ambiguous and inconsistent uses, with corrections

Severity follows A6. Where both grades seemed to fit, I give the reason for each and the one I chose.

| ID · file:line | Form | Correction | Note text | Found under | Class | Severity | R3 (run on the copy) |
|---|---|---|---|---|---|---|---|
| **F1** · 08.159 L37 (§8.159 C2 body) | a projection of | Replace "and with the book's projection, defined by regeneration (CON-0260) [Int]" with "S0581's projection being a homonym of CON-0260 (§8.153.3 L58; §8.151 C1), not in direction with the book's projection defined by regeneration [Int]" | §8.153 L58 records S0581's Core → Projection_R (L660–671) as a homonym of CON-0260. The source bears this out: S0581 L660–671 maps CoreState_t to a regime's Model_R, and S0613 L64–70 asks for a "knowledge projection" for measure theory. L37 puts the same text in direction with both senses, so a homonym is read as agreement. | Task 3 (recorded homonym); REVIEWER-NOTE item 11 (Homonyms) | home misapplied or source narrowed | normal (high would fit because it states an agreement with CON-0260's home that does not exist; I chose normal because it sits in a mapping bullet, C2's header does not carry it, and no claim's verdict, status or home changes) | "§8.159 C2": 15 claim-level lines (index L176; change-log L265; §8.161 L35, L42, L43, L64; §8.164 L35, L56, L58; §8.170 L40; §8.171 L29; §8.185 L48, L53, L62; §8.186 L34). From the snippets, they cite C2's core signature, not the projection bullet. I did not read each one in full. |
| **F2** · 08.202 L33 (§8.202 C1 body) | a projection of | After "with S_O indexing 𝒟 (§8.200 C2" add "[Ded, under the reading of a state as values on dimensions]; the reply's Π indexed by P, A, C, τ, not by a selection of dimensions" | §8.200 C2's result holds only under its reading, which this citation drops. S0774 L804 indexes Π by purpose, access, context and time, not by S_O ⊆ 𝒟. | Task 4 (qualifier); task 5 (result without its reading) | dropped qualifier | normal (the citation sits in a body; the header's "in direction with §8.195 C2" stands) | "§8.202 C1": 0 claim-level lines |
| **F2b** · §8.202 C1 header and L33 | a projection of | "a projection/reconstruction O = Π_{P,A,C,τ}(Ω) (L800–808)" | A reconstruction miss in the claims: S0774 L800 says "**projection/reconstruction**", and L808 says Π "selects or reconstructs". The book carries this as "a projection" only, narrowing the source. | Task 2 (source check of a correction) | home misapplied or source narrowed (reconstruction miss) | normal (high would fit because the header is narrower than the source; normal because "in direction" already bounds it, so no verdict changes) | as F2 |
| **F3** · 08.107 L50 (§8.107 C1 body) | nothing but an act confers | "KOS-DP-01 and L336 agree with A1-de-jure (a norm; §1.6, where nothing but an act confers recognized standing, given A1, stipulated), with the companion grant premise (§1.13), and with §1.14…" | A1 is given without its reading, and "recognized standing" and "given A1, stipulated" are dropped. The source is a norm: S0406 L336 "must never be inferred", L1356–1358 "must not infer or grant". It derives decision power "from explicit rights", which is the grant premise; §1.6 L27 says the family "does not rest on A1 alone". | Task 5 (A1 without its reading; a qualifier carried from the header is dropped) | dropped qualifier | normal (a restatement whose home carries the qualifier) | "§8.107 C1": 9 lines (§8.108 L3, L13, L33, L44; §8.109 L3; §8.110 L3; §8.116 L25, L84, L111). They cite the Q3 mapping, not L50. |
| **F4** · 08.144 L63 (.1 item 3) | preserved history | "…is in form what the book already says of its own answers for Req's core, given recorded versions, except after a recorded removal, and open for two inputs that carry no version (covers and the identity link)" | The C2 header reads "agreed in form … given recorded versions … open for covers and the link (T10-11)", and the body L95 says it "holds … only as given at the cut". The .1 item drops "in form" and turns "open" into "except". | Task 4 (qualifier); REVIEWER-NOTE item 11 (Restatements) | dropped qualifier | normal (A6's own example: a qualifier missing where its claim carries it) | "§8.144 C2": 36 lines (§8.145, §8.147–§8.149, §8.152, §8.161, §8.166, §8.170, §8.171, §8.176, §8.190; index L176, L191; change-log L265; THEORY-MAP L335, L350). A change to .1 alone does not touch them. |
| **F5** · 08.22 L125 (§8.22 C9) | a projection of | "…An event stream that is not the designated carrier is not the record; it is a projection of the record only where it is regenerated from it (CON-0260), as §8.17 requires a second representation to be ('must be a projection, never a source')" | §8.17 L73 states a requirement ("must be"); C9 reads it as a classification ("is"). Under CON-0260 a projection is defined by regeneration, and not being the designated carrier does not imply regeneration. | Task 3 (CON-0033/CON-0260 sense) | home misapplied or source narrowed | normal (high would fit because the header states a classification the definition does not support and §8.23 C2 builds on it; I chose normal because §8.23 C2 L50 also rests on its own CE* premise and C9 is marked "No new concept: evidence") | "§8.22 C9": 3 claim lines, §8.23 L19, L48, L50 (C2 "Int for §8.22 C9") |
| **F6** · THEORY-MAP L377 | preserved history | Replace "preserved history agreed in form, for identity and D's fields" with "'never destroys epistemic history' agreed in form, for identity and D's fields", as index L218 has it | The map attaches "preserved history" to §8.203 C3's agreement in form. The title, the index and the summary use the same phrase for C2's agreement "in direction", so one phrase carries two grades. The qualifier itself is kept. | Task 2 (ambiguity); REVIEWER-NOTE item 11 (Restatements) | other | normal (wording) | "§8.203 C3": 9 lines (index L219; change-log L501; §8.204 L28, L34, L38, L42, L45, L69, L77) |

## 3. Qualifier restatements

| file:line | Claim restated | Inside / outside |
|---|---|---|
| index L218 (×2); summary L433 (×2); 08.203 L1 | §8.203 C2 "in direction"; C3 "in form with the fold" | inside |
| THEORY-MAP L377 | §8.203 C3 "in form, for identity and D's fields" | inside (subject ambiguous, F6) |
| 08.144 L63 | §8.144 C2 "agreed in form … given recorded versions … open for covers and the link" | **outside** (F4) |
| 08.161 L37; 08.185 L58 | the reconstruction invariant, "in form, given…" | inside |
| 08.171 L33 | "in direction" | inside |
| 08.131 L51 | §8.131 C3 "agreed for evidence" | inside |
| 08.200 L10 | §8.200 C2 "under the reading of a state as values on dimensions" | inside |
| 08.202 L33 | §8.200 C2's reading | **outside** (F2) |
| 08.197 L33, L41; 08.99 L461 | §8.197 C1 "restatement within the line", subset and projection kept apart | inside |
| 08.194 L54 | "in direction" | inside |
| 01.00 L44 | §1.6 "recognized standing (given A1, stipulated)" | inside |
| 08.107 L50 | §1.6 (A1 and its reading) | **outside** (F3) |

**Checklist (task 5), hit by hit:**
- A homonym read as agreement: 08.159 L37.
- A carried qualifier dropped: 08.144 L63 and 08.202 L33.
- A1 stated without its reading: 08.107 L50.
- A result stated without its premise or reading: 08.202 L33.
- Acceptance or a status conferring standing without an act: none.
- Nothing to note on any other hit.

## 4. Locations of task 6

| Location | Which of my hits, or not a hit and why |
|---|---|
| §8.144 L46, L63, L86; §8.161 L37; §8.171 L20, L33; §8.185 L58 | each is a hit (T09) |
| 08.99 L422; 08.153 L38; 08.181 L20, L23; 08.22 L125; 08.62 L12; 08.131 L51; 08.159 L37; 08.194 L21, L54; 08.196 L20 | each is a hit (T16) |
| "one line in 08.133" | a hit: 08.133 L23 (false positive) |
| "one in §8.153.2 of 08.153" | the same line as 08.153 L38: §8.153.2 runs L14–L44, and the copy has only one T16 hit in 08.153, so the list counts it twice |
| 01.00 L44; 01.06 L1; 08.107 L50 | each is a hit (T17) |

**My hits that are not on the list:**
- "preserved history": 08.00-index L218, 08.203 L1, SUMMARY L433, THEORY-MAP L377. `book_search.py` on the copy finds all of these except the summary, which lies outside what it searches. Why the earlier list left out the others is not shown to me.
- "a projection of": 08.99 L461, 08.197 L20, L33, L41, 08.200 L10, 08.202 L33. `book_search.py` on the copy finds all of these too.

## 5. Drift outside my forms (one line each, not reviewed)

- The title of §8.144 (L1) says "except … for covers and the link", where its C2 header says "open".
- §8.194 L54 cites §8.143 C1 ("regimes that reason over one preserved record") without its divergences for (U2) and for standing (carry item 14; reader H's T18).
- §8.23 C2 ("state is a projection", Int for §8.22 C9) inherits F5.
- Method: the tool's snippet can hide the matched form, so fixed-string searches on its output undercount (§1 above). This is for the Governance Engineer.

## 6. Summary

- I read 32 hits, all judged: 11 "preserved history", 18 "a projection of", 3 "nothing but an act confers".
- There is one inconsistent use. §8.159 C2 (L37) treats S0581's projection as agreeing with CON-0260, although §8.153 records it as a homonym (F1).
- There are four ambiguous uses: THEORY-MAP L377 (F6), §8.22 C9 (F5), §8.202 C1 (F2, F2b) and §8.107 L50 (F3).
- Two hits are false positives: "Language is a projection of meaning".
- Three qualifiers fall outside: §8.144 .1 item 3 drops "in form"; §8.202 L33 drops §8.200 C2's reading; §8.107 L50 gives A1 without its reading.
- F2b is a reconstruction miss: "projection/reconstruction" (S0774 L800) is carried as "projection".
- All seven findings are normal; none is critical or high.
- The span's own uses (index, summary, §8.203, §8.200) are consistent and keep their qualifiers.
- The commission's fixed-string search on the tool output misses THEORY-MAP L377 for T09.
- The earlier list counts §8.153.2 and 08.153 L38 separately; they are one line.
- What the evidence establishes: these are string-level and contextual readings. Corrections F1, F2b and F3 were checked against the sources. The citing lines of the R3 lists were read as snippets only, not in full.

**Independence:** this is process independence only. I saw no other reviewer's report and no Part A output.

## 7. Files opened, commands and searches run

**Folder files:** COMMISSION-S.md, REVIEWER-NOTE.md, SCOPE.md and C3-TERMS.tsv (each whole), plus `03-methodology/REVIEWER-INSTRUCTIONS.md` (whole). I did not open RULEBOOK-v1.7.md; the class codes come from REVIEWER-NOTE item 12.

**Tools read:** the first 80 lines of the copy's `tmp/tools/term_concordance.py` and the first 30 lines of the copy's `tmp/tools/book_search.py`.

**Copy files read** (all under BOOK-UNDER-REVIEW/06-theory/), by numbered `sed -n` or `grep -n`:
- chapter_08/08.00-index.md: L214–219; `grep -F` for the rows "| 8.134 |", "| 8.136 |", "| 8.195 |" and "| 8.17 |".
- 08.203: whole by `cat -n` (the output went to the harness's tool-results file outside the repository, which I did not open); then L39–45, 47, 52–53, 83–96 and 98–104; `grep -F` for "**C" and "preserv"; L1 with `grep -o -E`.
- THEORY-MAP.md L377; SUMMARIES/08.SUMMARY.md L423–434; CONCEPT-REGISTER.tsv (`grep -F` for CON-0033).
- 08.134 and 08.136: `grep -F` for "**C1.".
- 08.144: L1, 40–47, 60–64, 84–87; `grep -o -E` for covers.
- 08.161: L1, L37, and "**C" lines. 08.171: L20, L33, and "**C" lines. 08.185: L58 and "**C" lines.
- 08.195: "**C2.". 08.200: "**C2." and L1–12.
- 08.22: L118–126, L125. 08.17: `grep -F` for "never a source". 08.62: L10–13. 08.133: L23. 08.131: L46–52 and `grep -F` projection.
- 08.153: headings, L38, L58, `grep -F` projection, and the references row "| S0581 |".
- 08.159: L37, "**C" lines, `grep -F` projection, and the references row "| S0613 |".
- 08.181: L20, L23 and headings.
- 08.194: headings, "**C" lines, L54, L21 (`grep -o -E`), and "compress" (`grep -o -E`).
- 08.196: headings and L20. 08.99: L422 and L461. 08.197: L20, L33, L41.
- 08.202: L33, "**C1.", and the references row "| S0774 |".
- chapter_01/01.06: whole. chapter_01/01.00-index.md: L44.
- 08.107: L40–56, "**C1.", "S0406" and "KOS-DP-01".

**Corpus:**
- `CORPUS-ALLOWED.tsv`: `grep -F` for the filenames of S0782, S0613, S0581 and S0774, and for "S0406". All five are on the list.
- S0782 L400–455 and L665–672.
- S0613 L20–24 and L62–72.
- S0581 L655–672.
- S0774 L790–812.
- S0406 L330–340 and L1345–1360.

**Commands:**
- `mkdir -p` for the scratch folder.
- The copy's `term_concordance.py` on C3-TERMS.tsv, with `--out` to c3-list.md.
- `grep -n -i -F` for each of the three forms on c3-list.md; `grep -n -F "## T"` and `grep -n -F "THEORY-MAP.md:377"` on c3-list.md.
- `printf` to write three-forms.tsv, `cat -A` on it, then the copy's tool on it with `--out` to three-forms-list.md.
- The copy's `book_search.py` with the three forms and `--max 40`, output to book-search.txt, plus `wc -l` on that file.
- The lane's `tmp/tools/inbound_citations.py --root <copy>` for "§8.22 C9", then for "§8.159 C2", "§8.202 C1", "§8.107 C1", "§8.144 C2" and "§8.203 C3", output to r3.txt, read with grep and sed.
- Helpers used in pipes: `cut`, `fold`, `cat -n`.

**Deviations I disclose:**
1. I wrote an extra tool input file (three-forms.tsv) in scratch and made a second run of the copy's tool, to check the snippet problem.
2. I used content regexes (`grep -o -E`) on single files named in full. These were never used to find filenames.
3. R1, R2, the quote check, mechanical_checks.py and the Part A file were not run or opened; they are not tasks of this commission.

I reached no file named in REVIEWER-NOTE item 5. I used no git, no glob, no cd, no loops and no shell variables.

All scratch outputs are in `/tmp/claude-1891886374/s/367339677447/scratchpad/reader-S/`: c3-list.md, three-forms.tsv, three-forms-list.md, book-search.txt and r3.txt.
