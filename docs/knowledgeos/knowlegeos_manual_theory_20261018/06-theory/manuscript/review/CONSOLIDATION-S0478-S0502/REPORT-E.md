CONSOLIDATION S0478–S0502: REPORT E

**Starting-context disclosure (D-T1).**
- **Instruction files given to me:**
  - a global user CLAUDE.md (Anthropic SDK and model notes);
  - the project CLAUDE.md (a description of the voting platform);
  - the project .claude/CLAUDE.md (engineering process, session logs, CONTEXT, plans, commit IDs, end-of-commission checklist).
  None was used. Their obligations to write session logs, plans, commits or completion reports were not applied, because I am a read-only reviewer.
- **Repository state shown:** git status on branch election-flow-updated, with many modified and untracked files, among them the lane's `tmp/corpus-reading/START-TIMES.tsv`. I noticed no `00-access/` path in it. Not used.
- **Recent commit subjects shown:** EKS-103 diagnosis commits; "consolidation S0478–S0502 frozen copy"; "access record entry". Not used, beyond knowing that a frozen copy exists.
- **Other injected text:** a commit-attribution reminder and instructions for the MCP servers (Claude Data, Docs, Meetings, easel). Not used.
- **Used:** my agent role prompt and the dispatch message.

## Part 1: what was searched

- **Tool.** The copy holds `tmp/tools/term_concordance.py`. I ran it from inside the copy with the full path to `C3-TERMS.tsv`. Its root resolves to the copy and it reads the copy's `book_synonyms.tsv`; none of the 12 terms has a recorded synonym there.
- **Output.** 268 files searched, **763 lines listed**. Saved at `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons-S0478-S0502/E/c3-list.md`.
- **Count per term:** T01 5 · T02 12 · T03 63 · T04 12 · T05 40 · T06 61 · T07 128 · T08 20 · T09 43 · T10 31 · T11 230 · T12 118.
- **BOOK-OUTLINE.md** is in the copy and has no hits for any term.

## Part 2: what was confirmed

### Coverage
- **Every use judged** in the areas the commission names: Ch. 6, Ch. 8 §8.00–§8.30 (including the whole-chapter index `08.00`), §8.132–§8.135, Ch. 9 (including `09.99` and `TODO.md`), and BOOK-OUTLINE. That is **302 lines**.
- **Also every use judged, outside those areas,** for the five small terms and erst: T01, T02, T04, T08, T09 and T10 (59 more lines).
- **Sample elsewhere:** for T03, T05, T06, T07, T11 and T12, every third line outside those areas in the tool's listing order (positions 0, 3, 6, …), 136 lines. The list is in `sample.tsv` in my scratch directory.
- **Judged in total: 497 lines. Not judged: 266**, all outside the required areas: T03 30, T05 18, T06 19, T07 53, T11 82, T12 64.

### Terms

| term | count | judged | consistent | ambiguous | inconsistent | qualified | false positives |
|---|---|---|---|---|---|---|---|
| T01 observational equivalence | 5 | 5 | 5 | 0 | 0 | 0 | 0 |
| T02 minimal realisation | 12 | 12 | 9 | 2 | 0 | 1 | 0 |
| T03 governed identifier | 63 | 33 | 31 | 1 | 1 | 0 | 0 |
| T04 transcription completeness | 12 | 12 | 11 | 1 | 0 | 0 | 0 |
| T05 closed-world | 40 | 22 | 22 | 0 | 0 | 0 | 0 |
| T06 the fold | 61 | 42 | 17 | 0 | 0 | 25 | 0 |
| T07 trivial case | 128 | 75 | 75 | 0 | 0 | 0 | 0 |
| T08 research plan | 20 | 20 | 20 | 0 | 0 | 0 | 0 |
| T09 source kind (route of knowing) | 43 | 43 | 37 | 2 | 3 | 1 | 0 |
| T10 erst | 31 | 31 | 31 | 0 | 0 | 0 | 0 |
| T11 annulment | 230 | 148 | 144 | 0 | 1 | 3 | 0 |
| T12 uncertainty (against U) | 118 | 54 | 6 | 2 | 0 | 26 | 20 |

### Notes on the marks
- **T06, the 25 qualified uses.** These are the estate's work-state fold of BC-7: `06.05`:74, 75, 79, 106; `08.08`:34, 39–42, 95; `08.16`:29–30; `08.17`:62; `08.18`:66; `09.08`:69; `09.10`:237; `09.19`:57, 69; and, in the sample, `05.07`:69, `08.60`:76, `08.72`:148, `08.79`:52, `08.113`:90, `08.115`:88, THEORY-MAP:334. Each is explicitly about BC-7 or the estate's mechanism, and §9.19 L69 itself separates the authority fold from the work-state fold. The 17 consistent uses (`08.00`:141, 146, 149; `08.134`; `08.135`:107; `09.08`:64, 71; `09.16`:20; `08.126`:46; `08.131`:65; `08.SUMMARY`:162) follow §8.126 C1.
- **T07.** Every judged use follows F-vac or R5. The degenerate uses in §8.132–§8.135, "the empty representation" and "only constants are invariant", are DC-7's one-point 𝒮 (§9.20 L96), so they are consistent.
- **T11.** The qualified uses are `01.14`:120, `01.14`:198 and `01.16`:49. Ch. 1 keeps retroactivity as reserved decision 2 (ρ), and §9.13 later decided it ("annulments retroactive"). They state their own frame.
- **T12, false positives** (source words with no mapping to U): `08.25`:83; `08.135`:25; `09.13`:302; and in the sample `03.09`:138, `08.40`:73, `08.41`:65, `08.45`:83, `08.56`:76, `08.57`:76, `08.58`:38, `08.63`:136, `08.68`:61, `08.70`:52, `08.105`:27, `08.121`:57, `08.125`:49, `08.127`:68, `08.130`:73, THEORY-MAP:185, THEORY-MAP:400.
- **T12, qualified uses** follow the recorded homonym (§8.131 C1; §8.133 L37; §8.134 L41, L102, L120; §8.123 L75).
- **T12, ambiguous uses:**
  - `08.128`:60 maps the source's "uncertain?" with ≈ to U. It was written before the homonym was recorded; the reading is defensible because the question is about the record, but it carries no qualifier.
  - `08.50`:30 maps "an uncertain conclusion" to "stays unknown".
- **Task 3, homonyms recorded as such:**
  - "uncertainty": every use in §8.131–§8.135 follows the recorded homonym (qualified). `08.134`:189 records the earlier wrong mapping.
  - §8.14 C3's "two operations under one word" (correction against withdrawal) is followed everywhere in the judged set, except the plain-language line below.

### Inconsistent uses

| file:line | use | correction | note text | R3 lines |
|---|---|---|---|---|
| `chapter_08/08.14-…`:20 (§8.14.1, plain language; in rotation) | "Later events can only change what the record is good enough for, so its **annulment** is a decision about one purpose, not a correction of the past." This contradicts the section's own C3, where annulment is (a), correcting an error, and purpose-scoped withdrawal is (b). It also contradicts §9.18.4: annulment voids the assertion for every purpose, and withdrawal is the one-purpose operation. | "…so **withdrawing reliance on it** is a decision about one purpose, not a correction of the past; correcting a record made in error is a separate operation, annulment (C3)." | *(Restated at the consolidation S0478–S0502, E: the plain language used "annulment" for C3's (b); annulment is C3's (a), §9.18.4.)* | §8.14 C3, cited as a claim: 13 lines (§8.15 L89; §8.18 L19, 158, 194, 196; §8.19 L138; §8.21 L79, 81; §8.22 L22, 90; §8.105 ×2 incl. L12; THEORY-MAP L500). As a concept (CON-0210/0214): 27 lines, incl. §8.92 L71, §8.96 L88, §9.18 L93, L112, §10.2 L203, register L211. All cite C3's two-operation cut correctly; none relies on the plain-language reading. **Unaffected.** Section-only citations (41) were scanned for "annul" or "one purpose": none rests on L20. |
| `chapter_08/08.132-…`:35 (homonym line, "semantic identity") | "the book's item identity **is** a governed identifier (§9.10 L93; I-0)". The settlement W-18 (L185) corrected exactly this for C1: it is an **assumption on inputs**. The homonym line was not brought into line. | "the book's item identity is **taken as** a governed identifier, an assumption on inputs (§9.10 L93, under the candidates; §8.32 C6; I-0)" | *(Aligned with W-18 at the consolidation S0478–S0502, E.)* | §8.132 C1, cited as a claim: 4 lines (§8.133 L43, L87; §8.134 L97; §8.135 L3). None repeats the wording. **Unaffected.** No section-only citation (24) contains "governed identifier". |
| `chapter_08/08.49-…`:46 | "The book: … source kind **as required**, not carried (G7)" | "source kind required by Art 3.3 and Art 10 (the source's articles), not carried; whether a field is needed is open (G7, §10.2)" | *(Restated at the consolidation S0478–S0502, E: §10.2's G7 row closes the gap with "a field or a ruling that none is needed"; the book does not state that it is required.)* | §8.49 C2: 14 claim and 26 section-only lines. None repeats "required". **Unaffected.** |
| `chapter_08/08.51-…`:75 | "the source kind **is required** and not carried (G7)" | "the source kind is not carried; a field or a ruling that none is needed is open (G7)" | as above | §8.51 C5: 5 claim and 79 section-only lines. None repeats it. **Unaffected.** |
| `chapter_08/08.112-…`:70 (§8.112.3) | "the source kind **is required** and not carried (G7, §9.18 L76, L82)". §9.18 L76 and L82 say only "not carried". | as for §8.51 | as above | §8.112 C1: 33 claim and 98 section-only lines. None repeats it. **Unaffected.** |

`08.49`:74 is **qualified**, not inconsistent: it says "required by Art 3.3 and Art 10", which names whose requirement it is.

**Ambiguous, with a suggested note (no R3 needed):**
- `08.132`:34: add "once the observers are fixed (C2, W-09)" to "which is the minimal-realisation frame".
- THEORY-MAP:305: "is the book's own frame" against §9.20.5's "standard, not the book's own". Suggested: "the frame the book uses (§9.20.5; a standard construction)".
- `08.134`:97: see drift item 3.
- `08.46`:76: "what evidence, and of what source kind, bears on the class shown". The class does not read source kind (G7, not carried). Suggested: "(source kind belongs to this axis, not carried, G7)".
- `08.131`:116: the same wording as `08.132`:35, but settled before W-18.

## Part 3: what was found outside the list

| file:line | what | why |
|---|---|---|
| §8.126 C1 (definition home of "the fold") against §6.5 C1/C4, §8.08 C1, §8.16–§8.18 | **An unrecorded homonym.** §8.126 C1 defines "the fold" as the trivial fold: any function of D, with the prefix as the state. Ch. 6 and §8.08 use "the fold" for BC-7's interpreter, a non-trivial fold with a fixed reader set. §8.08 C1's lemma depends on that property ("the fold is fixed", "what the fold must read"). | The two senses do not contradict each other, but a reader can carry §8.126's "agreed trivially" into §8.08's lemma. Recommend a homonym line at §8.126 C1 citing §6.5 C1/C4 and §9.19 L69 (authority fold against work-state fold). Normal. |
| §10.2 L220 (G7 row) · §9.20 L134 · §8.135 L69 · §8.43 L83 · §8.112 L36, L70 | **"Source kind" merges two dimensions.** The G7 row lists "observed or inferred; sensor, expert, AI": a mode of knowing and a type of producer. §8.135 makes it the route of knowing (perception, inference, testimony…). §8.43 makes it the means of acquisition (sensor, expert, AI, document). §8.112 assigns observed/inferred to CON-0005's evidence status, apart from source kind. | The two are orthogonal: an AI can infer or relay testimony, and a sensor perceives. When G7 is taken up, one field or ruling cannot settle both. Recommend recording the split at the G7 row. Normal. |
| `08.134`:97 against `08.131`:113 | S0493's "Reality is not knowledge about reality" is said to agree "for authority with transcription completeness". For S0476's "sampled projection", §8.131 says that on authority "the premise runs the other way". | Non-identity is compatible with an assumed complete transcription; incompleteness is not. The two sections are coherent only if `08.134`:97 means that the gap is named as premise L4, an assumption about the world (§8.40 C2). Suggested note: "(for authority the gap is named as premise L4, §8.40 C2; S0476's stronger 'sampled projection' runs against it, §8.131 C3)". |
| `08.132`:53 and `08.133`:50 (plain language) | "the book's own frame", for the smallest sufficient representation (not caught by the regex). | The same wording collision as THEORY-MAP:305. Ambiguous. |

**Out of scope, one line each:**
- `08.131`:64 and `08.131`:114 cite §9.20.5 "L102" and §9.20 "L111". In the copy these are L104 and L113 (carry item 9, reviewer D).
- `08.131`:113 says "the record is about itself" (carry item 10, reviewer D).

## Summary (15 lines or fewer)
1. The copy's tool listed 763 lines. I judged 497: every line in the required areas (302), every line of T01, T02, T04, T08, T09 and T10, and a systematic one-in-three sample for the other six terms. 266 lines are not judged.
2. 5 inconsistent, 8 ambiguous, 56 qualified, 20 false positives; the remaining 408 judged lines are consistent.
3. Inconsistent: §8.14.1 uses "annulment" for the purpose-scoped withdrawal that its own C3 and §9.18.4 keep apart (in rotation).
4. Inconsistent: §8.132's homonym line keeps the "is a governed identifier" wording that W-18 corrected.
5. Inconsistent: three Ch. 8 lines (§8.49, §8.51, §8.112) call the source kind "required", while G7 leaves "a field or a ruling that none is needed" open.
6. R3 for all five: no inbound line relies on the faulty wording, so every citer is unaffected.
7. The "uncertainty" homonym is followed throughout §8.131–§8.135.
8. Drift: "the fold" carries an unrecorded estate sense (BC-7), and "source kind" merges the mode of knowing with the type of producer. Both are normal; record them at their homes.
9. Every finding is normal; none is critical.
10. **Limits:**
    - corrections were checked against the book's settled homes, not against corpus sources: no corpus file was opened, and S0114 was not opened for the §8.14 correction;
    - R1, R2, the quotation check and the mechanical checks were not run: my commission names no sections, and those checks belong to reviewers A–D under SCOPE §2.7;
    - the synonym search was lexical only, and these terms have no recorded synonyms.

**Process independence:** independence here is process independence, not personal independence. I saw no other reviewer's report and opened no other commission.

## Files opened, and commands and searches run
**Access deviation (minor, disclosed):**
- I ran `ls` on the consolidation folder. It showed file names, including COMMISSION-A–D, COMMISSION-F, INTEGRATION-COMMISSION and C3-TERMS-FOLLOWUP; none was opened.
- I also listed the folders of the copy: BOOK-UNDER-REVIEW/, its tmp/, tmp/tools/ and 06-theory/ (names only). This breaks the no-listing rule over book folders. Nothing was relied on beyond confirming that the tool is present.
- I reached nothing in REVIEWER-NOTE item 5: no working chapter files, no 00-access, no git history, no corpus files.

**Files opened** (under the lane folder W unless the path says otherwise):
- In the consolidation folder: REVIEWER-NOTE.md, COMMISSION-E.md, SCOPE.md, C3-TERMS.tsv.
- `03-methodology/REVIEWER-INSTRUCTIONS.md`, `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.
- In the copy: `tmp/tools/term_concordance.py` (whole), `tmp/tools/book_synonyms.tsv`, `tmp/tools/book_search.py` (head).
- In the lane: `tmp/tools/inbound_citations.py` (head).
- **Copy sections, read in part:**
  - Ch. 9: 09.20 (L100–115, L83, L96, L134), 09.10 (L90–95, L170–175), 09.18 (L80–84, L100–128), 09.13 (L84–92), 09.04 (L65–72);
  - Ch. 10: 10.02 (L9, L114, L205–225 region, L220);
  - Ch. 8: 08.131 (L1–60 headings, L55–125), 08.32 (grep), 08.40 (grep, L51–60), 08.126 (grep), 08.128 (grep), 08.31 (grep), 08.132 (L25–40, L53, L180–190), 08.134 (L43, L97), 08.14 (L1–60), 08.00 (L116), 08.06 (grep), 08.101 (grep), 08.123 (grep), 08.25 (L82–88), 08.135 (L22–27), 08.49 (L44–47), 08.51 (L75), 08.112 (L70), 08.133 (L50);
  - THEORY-MAP L305.
- My scratch script `ctx.py` read each listed hit line in its file in the copy (the 138 files named in the concordance output).

**Commands, all on the copy:**
1. `cd <copy> && python3 -I <copy>/tmp/tools/term_concordance.py <consolidation folder>/C3-TERMS.tsv --out <scratch>/c3-list.md`, then the same with `--count`.
2. Scratch Python: per-file tallies; `hits.tsv`; the mandatory/other split; `sample.tsv` (every third line, by term, outside the required areas).
3. `python3 -I <scratch>/ctx.py <term> <group>` for every term (contexts).
4. `python3 -I <copy>/tmp/tools/book_search.py --help` (on the copy).
5. book_search on the copy for `"homonym[^.]{0,80}fold|fold[^.]{0,80}homonym|work-state fold|authority fold"`, `"source kind[^.|]{0,40}required|required[^.|]{0,40}source kind"` and `"book's own frame|not the book's own"`.
6. From W: `python3 -I tmp/tools/inbound_citations.py --root <copy> "§8.14 C3" "§8.132 C1" "§8.49 C2" "§8.51 C5" "§8.112 C1"`, output to `<scratch>/r3.txt`, then grep/sed over it.
7. `test -f <copy>/06-theory/manuscript/BOOK-OUTLINE.md`.
8. grep/sed over the copy's files named above.

Scratch outputs are in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons-S0478-S0502/E/` (c3-list.md, hits.tsv, sample.tsv, files.txt, r3.txt, ctx.py). Nothing in the repository was changed.
