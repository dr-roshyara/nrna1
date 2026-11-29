CONSOLIDATION S0478–S0502: REPORT F

**Starting-context disclosure (D-T1).**
- **Instruction files I was given:** the user's global CLAUDE.md, the project CLAUDE.md and .claude/CLAUDE.md. These cover the PublicDigit product rules, EP-01, plans, session logs and similar. I did not use them for any judgement. No session log, plan or CONTEXT file was written, because I am read-only.
- **Repository state shown to me:** a git-status snapshot (branch election-flow-updated, many modified and untracked files) and five recent commit subjects, one of them "consolidation S0478–S0502 frozen copy". I did not use them. I ran no git command.
- **Other prompts:** the reviewer agent's system prompt (role, read-only limits), the Professor's dispatch message (paths, scratch directory, "judge every selected use") and a commit-attribution reminder, which does not apply because I made no commit. I used the system prompt and the dispatch to set my scope and procedure. Nothing else was injected.

## Part 1: what was searched

- **Tool:** I ran the copy's own tool, `BOOK-UNDER-REVIEW/tmp/tools/term_concordance.py`, from the copy, on `C3-TERMS-FOLLOWUP.tsv`. Output: `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons-S0478-S0502/F/c3-list.md`. It searched 268 files and listed 874 lines.
- **Counts per term (whole copy):**
  - T04 "supersession": 508 lines, all exact forms.
  - T12 "one voice": 366 lines, exact form plus the recorded synonyms.
- **Selection:** I excluded Ch. 4, Ch. 5, Ch. 9, §8.121–§8.131, BOOK-OUTLINE.md and CONCEPT-REGISTER.tsv. Excluded: T04 114, T12 84.
  - **Selected: 676 lines.** T04: 394. T12: 282 (150 exact form, 132 synonym).
  - The list is in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons-S0478-S0502/F/selected.tsv`.
  - The verdict for every line is in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons-S0478-S0502/F/v.txt`.
  - S0453–S0477 recorded 455 unjudged lines. The difference from 676 is not explained by the new sections §8.132–§8.135 alone. Its cause (for example synonym-list growth) is **not established**.
- **Definitions used, as the copy states them:**
  - **T04:** I-7 (§0.5 L13: "Supersession is a link, never an edit"). §9.10 L105: a supersession link is a kind of act under O1, with the D clauses for kinds outside D still to follow (T9-21), so it is required and not admitted.
  - **T12:** §8.06 C1, the factors of independence: process lineage, information lineage and working context. §8.130 L22's forward note: a source made from a shared working context and lineage counts as one voice.
- **How every use was read:** each match was printed with about 150–220 characters of context. Where the snippet did not settle the verdict, I read the full line or the surrounding lines: §1.14 L463, §1.2 L96–98, §2.9 L73–84, §8.10 L31–45, §8.11 L50–60, §8.14 L30–60, §8.15 L5–10, §8.16 L3–9, §8.86 L1–5. I checked one correction against its source, S0114 (on the allowed list).

## Part 2: what was confirmed

### Terms table

| term | count selected | consistent | ambiguous | inconsistent | qualified | false positives |
|---|---|---|---|---|---|---|
| T04 supersession | 394 | 340 | 4 | 1 | 6 | 43 |
| T12 one voice (form + synonyms) | 282 | 280 | 2 | 0 | 0 | 0 |
| **total** | **676** | **620** | **6** | **1** | **6** | **43** |

**False positives (43, all T04).** In every case "superseded" is used for revising the book's own text, not for a knowledge item.
- **42 are editorial**, for example "Superseded by §9.13", "(Superseded by the line above:)", "R6 superseded for W-clause breaches", "draft deduction, superseded in part at review". Selected item numbers: 11, 32, 34, 35, 38, 39, 41, 47, 61, 62, 71, 74, 150, 151, 152, 240, 304, 335, 339–342, 344, 345, 347, 349–351, 353–355, 357, 359, 387–394.
- **Ordinary sense, 2:** #16 (§1.9 L41, "TR's reading supersedes it") and #328 (§8.134 L25, "neither superseding the other").
- The editorial uses generally keep the old text beside the new one, which follows I-7 in practice. Each such case was not checked.

**Qualified (6, T04).** These use CON-0156's own stated sense of "superseded, not disproven": a finding true of its time, overtaken by a later act that changes the world, and not edited. The sense is coherent within its premises (§8.10 C2).
- §8.10 L21, L31, L33, L35 (L35 also records the homonym "FALSE");
- THEORY-MAP L344;
- §8.17 L125: CON-0231's clause, "body over summary within one artifact", states its own scope.

**Ambiguous (6).**

| # | file:line | use | why ambiguous |
|---|---|---|---|
| 83 | chapter_06/06.05:84 | "The second premise is superseded" | A source premise is replaced by later evidence, with no act. The book's rule is that supersession requires an explicit act, never inference (TODO Ch. 2 L24, R-77; §8.13 C5). "Overtaken by" would remove the doubt. |
| 84 | chapter_06/06.05:106 | "S0071's definition is superseded by the later measurement" | Same as #83. |
| 125 | chapter_08/08.11:57 | "overtaken … when Correction #3 was committed … Superseded, not disproven (§8.10 C2)" | CON-0156 is applied to a commit, which is neither an act nor a link. CON-0156's premise (ii) speaks of acts. |
| 221 | chapter_08/08.70:130 | "B and C supersede them" (of layer A's definitions) | The book reads one layer of a source as replaced by later layers, with no act. |
| 395 | chapter_01/01.02:98 | "one line of evidence, not two" | The only ground given is "same date, order not established". Neither shared working context nor information lineage (§8.06 C1) is stated. |
| 416 | chapter_02/02.09:84 | "S0008's definition … and S0021's finding are one line of evidence" | No ground is stated anywhere in §2.9. |

**Task 3, homonyms recorded as such.** No section in the selection records "supersession" or "one voice" as a homonym. The only nearby record is §8.10 L35, which records "FALSE" against "superseded, not disproven". There was therefore nothing to check against a recorded homonym sense. The qualified uses above state their own sense instead.

### Inconsistent uses (1)

| file:line | use | correction | note text | R3 lines |
|---|---|---|---|---|
| chapter_08/08.14-a-historical-claim-is-not-falsified-by-later-acts.md:43 (C3, CON-0214) | "Superseded is a fact about the version, 'act-independent'" | Replace with: "Superseded is a fact about the knowledge version the receipt names, 'act-independent' in that it needs no act on the receipt: the version is replaced 'through a governed publication act' of its owner, whose record names predecessor and successor (S0114 L55–61); stale is 'relational'; invalidated is 'an authority act' on the receipt (S0114 L64–69, in meaning). In the book that supersession is a link made by an act (I-7; §1.6), required and not admitted to D (§9.10 L105; T9-21)." | "(Restated at the consolidation S0478–S0502, F-01: 'act-independent' is S0114's 'independent of an act on the receipt'; S0114 L55 defines supersession by a governed publication act, consistent with I-7.)" | Below |

- **Source check (verified fact):**
  - S0114 L55: "PROPOSED definition: *the specific knowledge version the receipt names has been replaced by a later version through a governed publication act*."
  - L59–61: the "supersession act" belongs to the owner, and the record names predecessor and successor.
  - L67: the "Whose act" column names that owner.
  - As the book currently words it, the line drops the act and so contradicts I-7, §1.6 ("a further act") and §8.13 C5.
- **Severity:** normal. Nothing found rests on the wrong reading. The register row CON-0214 says "superseded objective", which is weaker but carries the same risk.
- **Quote check:** the quote tool found all 15 quotations in §8.14 in their sources (15 found, 0 not found).

**R3 for §8.14 C3:** 13 claim lines, 27 concept lines, 41 section-only lines. File: `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons-S0478-S0502/F/r3-814C3.txt`.
- **Claim lines, all "no change":** §8.15 L89; §8.18 L19, L158, L194, L196; §8.19 L138; §8.21 L79, L81; §8.22 L22, L90; §8.105 L12, L31; THEORY-MAP L500. Each cites the history-not-falsified point or the partition by claim, never "act-independent".
- **Concept lines:**
  - CONCEPT-REGISTER L215 (CON-0214, "superseded objective"): **recommend adding** "(declared by a governed publication act, S0114 L55)".
  - CONCEPT-REGISTER L211 (CON-0210, INVALID): record, no change.
  - All other concept lines, no change: §8.00 L30; §8.17 L97; §8.19 L18, L203, L205; §8.88 L3, L15, L70; §8.92 L3, L15, L71; §8.95 L3, L71; §8.96 L3, L88; §8.105 L3; §9.18 L93, L112, L321; §10.2 L108, L203, L218; CON-0220 L221; THEORY-MAP L267; BOOK-OUTLINE L239.
- **Section-only lines (41), no change:** they cite other claims of §8.14 (C1, C4–C7) or the whole section as a home, so the correction does not affect them.

## Part 3: found outside the list (task 4, met in the contexts read)

| file:line | what | why |
|---|---|---|
| chapter_08/08.10:31–35; 08.11:57; THEORY-MAP L344 | "Superseded" in CON-0156's sense: overtaken by a later act or event, a finding of its time; §8.11 also uses "overtaken" | This is a second sense beside I-7's link-by-act. It is not recorded as a homonym; §8.10 records only "FALSE". **Recommendation:** a one-line homonym note at §8.10 C2: "superseded (CON-0156): the world changed after the finding; not I-7's link between a claim and its successor." R3 for §8.10 C2 (3 claim lines, 2 concept lines, 76 section-only lines): index L164, no change; §8.11 L57 is covered by the note; BOOK-OUTLINE L155, no change; register CON-0156 L157 and THEORY-MAP L344, optionally add "(homonym of I-7)"; section-only lines not affected. |
| chapter_08/08.86:1 (title "One file, three voices") vs 08.86:5 ("one line of support"; "rests on voice alone"); 08.65:10 and 08.70:10 ("the voices") | "Voice" has three senses: the lineage unit ("one voice", §8.06 C1), a single reply or provider ("three voices"), and writing style ("by voice and stance") | One section counts three "voices" that its own lineage line treats as one line. In each place the context resolves it, so I mark this as an unrecorded homonym, not an inconsistency. **Recommendation:** a homonym note at §8.06 C1 or THEMES row 18. No text correction proposed. |
| chapter_06/06.05:84, 106; 08.70:130 | The book's own voice calls a source claim "superseded" when it is replaced by later evidence | This contradicts in wording the rule "supersession requires an explicit act, never inference" (Ch. 2 TODO L24, R-77) and §8.13 C5. Low risk. Recommend "overtaken by". |

**Out of scope, one line each (not reviewed):**
- I did not check whether every editorial "superseded" keeps the old text (I-7 practice in the book's own text).
- The register, BOOK-OUTLINE, Ch. 4, Ch. 5, Ch. 9 and §8.121–§8.131 uses (198 lines) were judged at S0453–S0477, not here.

## Coverage

| lines selected | judged | not judged |
|---|---|---|
| 676 | 676 (every line, no sampling) | 0 |

**Not run, with reasons:**
- R1 (register_home_check), R2 (undefined_terms) and mechanical_checks: my commission holds no sections, only the concordance.
- For the one correction I ran R3 and the quote check.

## Summary

1. The copy's tool lists 874 lines. 676 lie outside the areas judged at S0453–S0477, and all 676 were judged.
2. T04 "supersession" (394 lines): 340 consistent, 6 qualified, 4 ambiguous, 1 inconsistent, 43 false positives (42 editorial, 2 ordinary).
3. T12 "one voice" with synonyms (282 lines): 280 consistent, 2 ambiguous (§1.2 L98 and §2.9 L84: no lineage ground stated).
4. The one inconsistency is §8.14 L43 (CON-0214). "Act-independent" drops S0114's governed publication act (L55–61), so on its face it contradicts I-7 and §1.6. A correction and note are proposed above. Normal severity.
5. "Superseded" has an unrecorded second sense, CON-0156's "overtaken by a later act or event". §8.11 L57 applies it to a commit. A homonym note at §8.10 C2 is recommended.
6. "Voice" carries three senses (lineage unit, reply, style). §8.86's title counts three voices in one line. A homonym note is recommended.
7. No section records either term as a homonym, so task 3 found no recorded sense to test.
8. No critical or high finding. What remains unproven:
   - whether the editorial supersessions keep the old text;
   - the cause of the rise from 455 to 676 lines.

**Independence (one line):** this is process independence. I did not write or settle the work I reviewed, I saw no other reviewer's report, and I am the same model family as the author, which is a shared factor under §8.06 C1.

## Files opened

- Instructions: `.../CONSOLIDATION-S0478-S0502/REVIEWER-NOTE.md`, `COMMISSION-F.md`, `SCOPE.md`, `C3-TERMS-FOLLOWUP.tsv`; `03-methodology/REVIEWER-INSTRUCTIONS.md`, `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.
- In the copy (`BOOK-UNDER-REVIEW/06-theory/`), whole or in part:
  - `manuscript/chapter_09/09.10-required-capabilities.md` (L95–115);
  - `manuscript/chapter_00/00.05-the-invariants.md` (L1–30);
  - `manuscript/chapter_08/08.06-independence-of-a-check.md` (L28–52 and a grep);
  - `manuscript/chapter_08/08.130-….md` (grep);
  - `chapter_01/01.14-…md` L463; `chapter_01/01.02-…md` L96–98; `chapter_02/02.09-…md` L82–84 and a grep;
  - `chapter_08/08.10-…md` L31–45 and a grep; `08.11-…md` L50–60; `08.14-…md` L30–60 and L85–90; `08.15-…md` L5–10; `08.16-…md` L3–9; `08.86-…md` L1–5;
  - `CONCEPT-REGISTER.tsv` L211 and L215, plus a grep for "act-independent" over the register, THEORY-MAP, §8.14, §9.18, §8.00 and §8.99 (named files).
- Line contexts printed by my script: all 152 distinct files named in `selected.tsv` (THEORY-MAP, SUMMARIES 02/05/08/THEMES, and chapter 00, 01, 02, 03, 06, 08 and 10 files). Each was read only at the listed lines.
- Copy listings (named directories, no recursion): `BOOK-UNDER-REVIEW/`, `tmp`, `tmp/tools`, `06-theory`, `06-theory/manuscript`, `chapter_09`, `chapter_08` (filtered).
- Corpus: `CORPUS-ALLOWED.tsv` (head and a grep for S0114); S0114 = `docs/knowledgeos/reviews/2026-08-19-KOS-AIP04-DISCOVERY-001-c10-d4-2-condition-semantics.md` (L53–72 and a grep for "supersed").
- `ls -la` of the consolidation folder: it lists COMMISSION-A–E, INTEGRATION-COMMISSION and C3-TERMS.tsv by name. I did not open them.
- **Item-5 files reached:** BOOK-OUTLINE, the working chapters and the working summaries were not opened. The copy's `CONCEPT-REGISTER.tsv` and `BOOK-OUTLINE.md` appear only inside tool output and in the two register lines named above, which are copies, not working files. No `00-access/` file, no git command, no diff.

## Commands run

1. `cat` of REVIEWER-NOTE, COMMISSION-F, SCOPE, C3-TERMS-FOLLOWUP, the two methodology files; `wc -l`.
2. From the copy: `python3 -I BOOK-UNDER-REVIEW/tmp/tools/term_concordance.py ../C3-TERMS-FOLLOWUP.tsv --out <scratch>/c3-list.md`.
3. Python (`-I`) parsing and selection into `selected.tsv`; `grep -v` and `grep -c` on c3-list.md.
4. `<scratch>/ctx.py` (context printer over `selected.tsv`), items 1–676 in batches.
5. `sed -n` reads as listed above; greps on named copy files (§8.06, §8.130, §2.9, §8.10).
6. `grep` for S0114 in CORPUS-ALLOWED.tsv; `sed` and `grep` on S0114.
7. A loop over the 152 named files (from `files.txt`) grepping "homonym" together with the two terms.
8. From W: `python3 -I tmp/tools/inbound_citations.py --root <copy> "§8.14 C3"` and `"§8.10 C2"`; `python3 -I tmp/tools/corpus_quote_check.py <copy>/…/08.14-….md`.
9. A Python tally of `v.txt`.

Scratch outputs: c3-list.md, selected.tsv, files.txt, v.txt, ctx.py, r3-814C3.txt, r3-810C2.txt, all in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons-S0478-S0502/F/`. Nothing in the repository was edited.
