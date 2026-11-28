# Consolidation S0403–S0427: term-usage concordance, supplementary pass (commission)

*2026-11-28. The Principal's decision C3 (a): a fresh reviewer on the **working book**, for the terms listed below, including the section-only lines that cite the W-01 claims; a separate report in this folder in three parts; the settlement is amended only by notes. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md` (K6); the decision record wins where they differ.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first; **items 1, 3 and 4 do not apply here**: your object is the working book, not `BOOK-UNDER-REVIEW/`; run `book_search.py` from `tmp/tools/` without `--root`. **Item 5 applies, except** that you may open the working chapter files, `THEORY-MAP.md`, `CONCEPT-REGISTER.tsv`, `BOOK-OUTLINE.md`, `RESEARCH-PURPOSE.md` and `SUMMARIES/` files that the lists below name, and nothing else of the working book), `SETTLEMENT.md` (what the consolidation already corrected), `C3-TERMS.tsv`, `C3-CONCORDANCE-LIST.md`, `C3-SECTION-ONLY-LIST.md`, and this file. Open no other file in this folder, and nothing in `00-access/`.

## The object
The working book under `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/`. Open only:
- each file named in a line of `C3-CONCORDANCE-LIST.md` or `C3-SECTION-ONLY-LIST.md` (paths there are relative to `06-theory/`);
- each definition home named in `C3-TERMS.tsv` (the section file that holds it; locate it through `06-theory/manuscript/chapter_NN/NN.00-index.md` for its chapter, by name);
- the sources a line cites, only through the allowed list, and only where a judgement needs the source.

The lists were generated on 2026-11-28 before reading resumed. Reading continues in other sections while you work, so a line number may have moved: locate the line by its quoted text, and report the move.

## Tasks, in this order
1. **Concordance (`C3-CONCORDANCE-LIST.md`, 732 lines, 13 terms).** For each listed use, read it in its context and mark it against the term's recorded definition (`C3-TERMS.tsv`, column 4, as the book now states it after the settlement): **consistent** · **ambiguous** · **inconsistent** · **qualified** (the use states its own sense and that sense is coherent). For inconsistent uses, propose a correction and give the note text. Report false positives (a listed line where the term is not used in the defined sense at all, e.g. "warrant" in a quotation about something else) separately.
2. **Section-only lines (`C3-SECTION-ONLY-LIST.md`, 190 lines).** For each: does the line rely on the sense of the cited claim that W-01 repaired (the identity link read as meaning-identity; §8.104 C3's withdrawn class "moved to an unrecorded input")? Mark **not affected** · **affected** (with a correction) · **cannot tell** (with the reason).
3. **Drift found outside the lists.** Any use of a listed term's concept in other words, met while reading the contexts, that conflicts with its definition. Do not search for these beyond the contexts you read; report what you meet.
4. **R3** for each correction you propose: the inbound lines, each with a disposition.

If you cannot cover a part, say which lines are not covered rather than skimming them.

## Additional rules (the Principal, 2026-11-02 and 2026-11-03)
- **Files you may copy to scratch:** none. Write tool outputs only to your own scratch directory, named in your dispatch.
- **No globs:** every search, listing or read names its files one by one by full path; no wildcard, no recursive search, no directory listing over corpus or book folders. A file you may not open, you may not search either.
- **The allowed list** is `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`. Locate sources only through it.
- No git history, diffs, blame or commit listings.

## Rules (the Principal)
- Keep verified facts, reported results, interpretations and recommendations apart.
- Edit nothing in the repository. No corpus or book text to any outside service. Do not reproduce any private person's name or any outside author's name; persons named as people in the sources are referred to by role.

## Report: three parts, kept separate
1. **Search coverage:** the terms, forms and synonyms the tool searched (from `C3-TERMS.tsv` and the list header), the files covered, and the lines you marked.
2. **Confirmed concordance findings:** per term, counts (consistent / ambiguous / inconsistent / qualified / false positive) and a table of every ambiguous or inconsistent use (ID · file:line · term · mark · evidence · correction and note text · R3 lines · severity: critical / high / normal); then the section-only results (counts and a table of affected and cannot-tell lines).
3. **Review-discovered drift:** problems found outside the tool's list.

Then a summary of at most 10 lines, one line on process independence, and every file you opened and every command and search you ran (REVIEWER-NOTE item 8). Deliver it once, beginning "CONSOLIDATION S0403–S0427: C3 CONCORDANCE REPORT".
