CONSOLIDATION S0685–S0723: REPORT G

## 0. Starting context disclosed (D-T1)

- **Instruction files given to me**
  - The user's global `CLAUDE.md` (notes on the Anthropic SDK and models): not used.
  - The project `CLAUDE.md` (PublicDigit platform overview): not used.
  - The project `.claude/CLAUDE.md` (engineering process, editing policy, session logs): not used. Its session-log and commit duties do not apply to a read-only reviewer.
- **Repository state shown (git status):** branch `election-flow-updated`, with many modified and untracked files, among them the lane's `tmp/corpus-reading/START-TIMES.tsv`. Not used.
- **Recent commit subjects shown:** five, including "consolidation S0685-S0723 frozen copy (339 files…)" and "GE check of the consolidation…". I read them but drew no inference from them, and I ran no git command.
- **Other injected text**
  - The agent role prompt (independent reviewer, read-only): used as binding.
  - A commit-attribution reminder: not used.
  - Instructions from the MCP servers (artifacts, docs, meetings, easel): not used.
  - The dispatch message: used, for my scratch path and the reading order.

## 1. Assessment

- My terms T01–T08 are used coherently across the copy. Every recorded homonym, determination above all, is kept wherever the term appears.
- **No inconsistent use reverses a result.** The six defects are restatements or index text that drop a qualifier or a scope: E10's provisional status, "in direction", and "as a ratio of counts". One of them is the stale §5.4 C4 L97.
- **Largest risk:** §8.189 C1's scope is cut down to "a percentage" on THEORY-MAP L366. Read that way, the map line contradicts §8.189 C1's own statement that a weighted coverage has a value even for an infinite relevant set.

## 2. Concordance

The copy holds `tmp/tools/term_concordance.py`; its root resolves to the copy (`parents[2]`), so it searched the copy. It wrote 664 lines, of which T01–T08 are **330**, equal to the count at preparation.

| term | lines listed | judged | consistent | ambiguous | inconsistent | qualified | false positives |
|---|---|---|---|---|---|---|---|
| T01 ideal state | 74 | 74 | 49 | 0 | 0 | 25 | 0 |
| T02 determination (homonym) | 45 | 45 | 3 | 0 | 0 | 42 | 0 |
| T03 unknown dimension/value | 46 | 46 | 33 | 0 | 1 | 10 | 2 |
| T04 no known gap | 30 | 30 | 27 | 0 | 3 | 0 | 0 |
| T05 finite relevant set / coverage % | 57 | 57 | 27 | 1 | 1 | 5 | 23 |
| T06 decision sufficiency / knowledge completeness | 22 | 22 | 15 | 0 | 0 | 7 | 0 |
| T07 defined / contract universe | 28 | 28 | 24 | 0 | 0 | 4 | 0 |
| T08 a lens, not an identity or a dimension | 28 | 28 | 27 | 0 | 0 | 1 | 0 |

**How I marked**
- *Qualified* covers two kinds of use: a use inside a source reconstruction (.2) or a quotation, where the source's sense is stated; and, for T02, every use that follows its section's recorded homonym (commission task 3).
- §8.188 L12 is counted under both T03 and T04. It is one finding (G-03).

**False positives** (24 lines: T03 2, T05 23; the T05 list also covers T05's 22 other false-positive lines)
- **T03:** 02.03 L17 and 02.08 L87. Both are RM's UNKNOWN as a three-valued result value, not an unknown value of a dimension.
- **T05:** "95%" used for accuracy, throughput, a confidence interval or case-law share:
  - 01.08 L45; ch06 TODO L19; 08.00 L81; 08.05 L82; 08.36 L109;
  - 08.58 L53, L58; 08.63 L34, L89, L93, L94; 08.64 L92, L112;
  - 08.65 L7, L27, L54, L59, L65, L68; 08.66 L68; 08.68 L74; 08.131 L139;
  - register L123.

## 3. Inconsistent and ambiguous uses (each severity normal; none is a reconstruction miss)

**G-01: chapter_05/05.04 L97, T04**
- **What is wrong:** L97 lists "no known gap ≠ complete" among "Further distinctions in S0721 not yet in the book". L93 of the same claim already states it as E10's licence, citing ZI-10. §8.194 C1 found the listing stale.
- **Correction:** remove it from L97's list. Note text: *"(consolidation S0685–S0723: "no known gap ≠ complete" is ZI-10, the source of E10's licence, limit 2 above, found as cited when S0721 was read in order, §8.194 C1; not a further distinction.)"*
- **Found under:** the concordance check, and the existing-homes check (item 11).
- **Class:** missed home. The book's own home, limit 2, is not recognised; this is also an internal contradiction ("other").
- **R3 "§5.4 C4":** 82 lines cite the claim. Those restating L97's listing are §8.194 L1, L27, L64, index L209, summary L408 and map L368. All of them already call it stale, so none needs changing. §8.189 L28 and §8.190 L50/L55 cite L97 only for "previously unknown ≠ previously absent" and are unaffected.

**G-02: THEORY-MAP L366, T05**
- **What is wrong:** the line says "a percentage has a value only for a finite relevant set (§8.189 C1 [Ded])". It drops "coverage" and "as a ratio of counts". §8.189 C1 itself holds that a weighted coverage has a value for an infinite D_t^* (L34, L74, L87).
- **Correction:** "a coverage percentage, as a ratio of counts, has a value only for a finite relevant set (§8.189 C1 [Ded])". Note text: *"(consolidation S0685–S0723, G-02: §8.189 C1's scope carried.)"*
- **Found under:** the concordance check, and carried qualifiers (item 11).
- **Class:** missed home, because the home's qualification is dropped and that qualification is not one of the closed set.
- **R3 "§8.189 C1":** 45 lines cite the claim. All the others I read carry the scope (index L204–L208, map L363, summary L403/L406, and the §8.190–§8.194 bodies). **R3 "§8.192 C3":** map L366 appears only in the section-only group.

**G-03: §8.188 L12 (.1 item 4), T03 and T04**
- **What is wrong:** "The book has this distinction already, as an unknown dimension…" C3 holds the distinction "agreed in direction" with E10, which is a candidate and provisional (CON-0083), and makes S0691 "input to" limit 1 (which set of dimensions). The plain-language item drops "in direction", the candidate/provisional status and the limit.
- **Correction:** "The book has a close form, in direction: a candidate kind, still provisional, the unknown dimension, found only by search and licensing only "no known gap", never "complete"; which set of dimensions it means is not yet said."
- **Found under:** the concordance check and the Part B qualifier step, adapted.
- **Class:** dropped qualifier (in direction; the status word). The dropped limit is named here.
- **R3 "§8.188 C3":** 34 lines cite the claim. None restates .1 item 4, so the correction is local.

**G-04: SUMMARIES/08.SUMMARY L405, T04**
- **What is wrong:** "parsing cannot establish completeness, in direction with E10's "no known gap" within §5.4 C4's limits" leaves out E10's status. §8.191 C3 (L49, L56) and index L206 carry "(CON-0083, provisional)".
- **Correction:** insert "(CON-0083, provisional)" after "no known gap".
- **Found under:** Part B (summary line) and carried qualifiers.
- **Class:** dropped qualifier (status word).
- **R3 "§8.191 C3":** 18 lines cite the claim. All carry the status or do not cite E10.

**G-05: §8.190 L11 (.1 item 3), not a listed line; drift found while reading C2's context**
- **What is wrong:** "On a reading offered for review, the book agrees that completeness is relative to the domain". C2 (L39, L41) holds this "in direction". Index L205, map L364 and summary L404 keep "in direction"; the plain-language item drops it.
- **Correction:** "…the book agrees in direction that completeness is relative to the domain…".
- **Found under:** checklist item 11 (restatements).
- **Class:** dropped qualifier.
- **R3 "§8.190 C2":** 28 lines cite the claim. None restates .1, so the correction is unaffected elsewhere.

**G-06 (ambiguous): index L209, T05**
- **What is wrong:** "|D_t| / |D*| for |D*| = ∞ a restatement within the line of a coverage percentage (§8.189 C1 [Ded])" cites the result without its scope. It does not misstate it.
- **Optional correction:** add ", as a ratio of counts, with a value only for a finite relevant set".
- **Found under:** carried qualifiers.
- **Class, if confirmed:** missed home.
- **R3 "§8.194 C2":** no line cites the claim; section-only citers are 08.99 L323, map L368 and outline L222.

## 4. Qualifier restatements (listed uses that restate a qualified claim)

| file:line | claim | inside / outside |
|---|---|---|
| 08.00 L203; map L362; summary L402 | §8.188 C3 (in direction; CON-0083 provisional; input to limit 1) | inside |
| §8.188 L12 (.1) | §8.188 C3 | **outside** (G-03) |
| §8.189 L28; §8.192 L29, L33, L51; §8.193 L32; §8.194 L38 | §8.188 C3 / E10 | inside |
| §8.189 L11 (.1); index L204; map L363; summary L403 | §8.189 C1 [Ded] (ratio of counts; finite relevant set; weighted coverage not treated) | inside |
| §8.190 L41; §8.192 L48, L54; §8.193 L37, L40; §8.194 L36, L43, L51, L55; index L207, L208; summary L406 | §8.189 C1 | inside |
| map L366 | §8.189 C1 | **outside** (G-02) |
| index L209 | §8.189 C1 | ambiguous (G-06) |
| §8.190 L1; index L205; map L364; summary L404; change-log L319 | §8.190 C2 (in direction; no contract universe; [Int]) | inside |
| §8.190 L11 (.1) | §8.190 C2 | **outside** (G-05) |
| index L206 | §8.191 C3 (E10 licence, provisional) | inside |
| summary L405 | §8.191 C3 | **outside** (G-04) |
| §8.192 L10 (.1); index L207 | §8.192 C2 (E10 licence) | inside |
| §8.193 L9 (.1); index L208; map L367; summary L407 | §8.193 C1 (lens not identity; defined universe in direction; S0721 not shown independent) | inside |
| §8.194 L10, L12, L14 (.1); index L209; map L368; summary L408 | §8.194 C1–C3 (found as cited; lenses in part; three senses a tension) | inside |
| 05.04 L97 | §5.4 C4, limit 2 | **outside** (G-01) |

## 5. Checklist (item 11) over my terms

- **Homonyms:** none read as agreement or divergence. "Determination" (T02) follows the recorded homonym in all 42 uses outside §8.93. The senses of "completeness" (coverage of the state, Coverage(K, U), effort) are kept apart at §8.194 C2/C3 and their restatements. The research lens and the absence lens Z2 are kept distinct.
- **Premises:** the §8.189 C1 scope is dropped only at map L366 (G-02). The D* infinite premise is carried wherever my terms meet it (§8.190 L12, L44; §8.193 L13).
- **Lineage and standing:** S0721 is stated "not shown independent" wherever it is cited as E10's or limit 3's source (§8.193 L26, L33; §8.194 L31, L45). No overstatement found.

## 6. Drift outside the list (one line each, not reviewed further)

- `chapter_08/TODO.md` L22 (T8-12) still says it "needs… replies later in this span (S0715, S0716, S0719, S0721)", which have now been read. The row lists five ideals and not K* (§8.193 C3), the complete actual state (§8.190 C3) or the three completeness senses (§8.194 C2/C3), all routed to T8-12. This is in readers D/D2's and the integration's scope.
- §8.190 L50 and L54 cite E10's licence in C3's header and body without CON-0083's status. The status is carried within the claim at L55; I judged them consistent.

## 7. Summary

- 330 lines listed for T01–T08, 330 judged; none was sampled.
- 24 false positives (T03 2, T05 23), almost all "95%" used for accuracy or a confidence interval.
- T02's homonym is held in every use. T01 always keeps the ideal state as the line's, with the book defining none (T8-12 open).
- Five inconsistent uses (G-01 to G-05; G-05 is not a listed line) and one ambiguous (G-06). All are normal. Three are dropped qualifiers (in direction, status) and two are missed homes or scopes (G-01, G-02).
- G-01 confirms §8.194 C1's own finding that §5.4 C4 L97 is stale, which was left to this consolidation.
- None of these is a reconstruction miss.
- Part A flags belong to the section reviewers; I did not dispose of them, and I did not open `QUALIFIER-PART-A.txt`.
- **Process independence:** I am a separate session; I wrote none of the reviewed text, saw no other reviewer's report, and worked only on the frozen copy. This is independence of process, not of model family.

## 8. Limits

- The concordance is lexical. Uses in other words are not found.
- I did not read corpus sources: my terms needed no anchor check, and no quotation was ruled on.
- R2, R1, the quote check and the mechanical checks were not run; they are not in my commission's tasks.

## 9. Files opened, commands and searches run

**Files opened (Read):**
- `<lane>/06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/REVIEWER-NOTE.md`, `SCOPE.md`, `COMMISSION-G.md` and `C3-TERMS.tsv`.
- `<lane>/03-methodology/REVIEWER-INSTRUCTIONS.md`.
- In the copy `<copy>/06-theory/manuscript/chapter_08/`: `08.188-…md`, `08.189-…md`, `08.190-…md`, `08.191-…md`, `08.192-…md`, `08.193-…md` and `08.194-…md` (the last in two parts), all whole.
- My scratch file `/tmp/claude-1891886374/s/115116713397/scratchpad/readers/G/c3-list.md` (the read was refused as too large and the content was not shown).

**Files read in part by command, all in the copy (`<copy>` = `…/CONSOLIDATION-S0685-S0723/BOOK-UNDER-REVIEW`):**
- Every listed line of T01–T08, shown with context by my scratch script `ctx.py`. This covers the 08.00 index; 08.99; 08.SUMMARY (including L396–L399 and L407–L408); THEORY-MAP; CONCEPT-REGISTER; RESEARCH-PURPOSE; ch06 and ch08 TODO; 01.08; 02.03; 02.08; 05.04; and 08.05, 08.36, 08.58, 08.63–08.66, 08.68, 08.93, 08.131 and 08.183–08.187.
- `<copy>/tmp/tools/term_concordance.py`, searched with grep for how it sets its root.
- `<lane>/03-methodology/RULEBOOK-v1.6.md`, searched with grep for the class codes; lines 105, 184, 219, 226, 227, 231, 233, 303, 307 and 308 were printed.

**Commands run:**
- `ls` of the reviewers' folder, which showed the names of other files there (COMMISSION-A to H, INTEGRATION-COMMISSION, COPY-MANIFEST, QUALIFIER-PART-A); none of them was opened. `mkdir -p` of my scratch directory.
- `ls` of three named files in `<copy>/tmp/tools`.
- `python3 -I <copy>/tmp/tools/term_concordance.py --help`.
- `python3 -I <copy>/tmp/tools/term_concordance.py <folder>/C3-TERMS.tsv --count`, and the same with `--out <scratch>/c3-list.md`, both run from the reviewers' folder.
- `wc`, `grep -n "^#"`, `sed` and `awk` over the scratch list, to build `g-index.txt` and a compact index.
- A mistaken `sed -i … /dev/null`, which failed and changed nothing.
- `python3 -I <scratch>/ctx.py …`, run 9 times, plus one inline `python3 -I -` script for the map, register, purpose and TODO lines.
- `sed -n` on 08.SUMMARY L396–L399 and L407–L408.
- `python3 -I <lane>/tmp/tools/inbound_citations.py --root <copy> "<claim>"` for "§5.4 C4", "§8.189 C1", "§8.192 C3", "§8.188 C3", "§8.190 C2", "§8.191 C3" and "§8.194 C2", with output to scratch files `r3-*.txt`, then compacted with `awk`.

**What I did not do:**
- I did not run git and did not use globs or recursive searches over book or corpus folders.
- I opened nothing in `00-access/`, no working chapter file, map, register or summary, no corpus file, and no other reviewer's report.
- I wrote only in the scratch directory.

Scratch outputs: `/tmp/claude-1891886374/s/115116713397/scratchpad/readers/G/c3-list.md`, `/tmp/claude-1891886374/s/115116713397/scratchpad/readers/G/g-index.txt` and `/tmp/claude-1891886374/s/115116713397/scratchpad/readers/G/r3-*.txt`.
