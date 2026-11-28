# Consolidation S0453–S0477: reviewer E (commission)

*2026-11-28. Rulebook v1.4 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, `C3-TERMS-FOLLOWUP.tsv`, and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

The report has three parts: what was searched; what was confirmed (each use marked); what was found outside the list.

## Tasks, in this order
1. **Generate the concordance on the copy:** `python3 -I <copy>/tmp/tools/term_concordance.py C3-TERMS-FOLLOWUP.tsv --out <your scratch>/c3-followup-list.md` (the copy's tool searches the copy; it reads the copy's `tmp/tools/book_synonyms.tsv`). Report the count per term. If the copy does not hold the tool, say so and stop; do not run the lane's tool, which searches the working book.
2. **Concordance, outside the area judged before.** The uses in Ch. 8 §8.112–§8.120, Ch. 9 and `BOOK-OUTLINE.md` were judged at the consolidation S0428–S0452 and are **not** in your task; every other listed use is, including uses in Ch. 8 §8.121–§8.131. For each such use, read it in its context in the copy and mark it against the term's recorded definition (`C3-TERMS-FOLLOWUP.tsv`, column 4, as the copy states it): **consistent** · **ambiguous** · **inconsistent** · **qualified** (the use states its own sense and that sense is coherent). For inconsistent uses, propose a correction and give the note text. Report false positives (a listed line where the term is not used in the defined sense at all, for example a word inside a quotation about something else) separately.
3. **Homonyms recorded as such:** where a section records a term as a homonym (for example "not built", "withdrawal", "provenance", "authority"), check that the use follows the recorded sense; a use that follows its section's recorded homonym sense is **qualified**.
4. **Drift found outside the lists.** Any use of a listed term's concept in other words, met while reading the contexts, that conflicts with its definition. Do not search for these beyond the contexts you read; report what you meet.
5. **R3** for each correction you propose: the inbound lines, each with a disposition.

Judge **every** use in your task; do not sample. If the budget does not allow it, stop at a stated point, give the count judged and the lines not judged, by term and file, and do not guess at the rest.

Nothing outside your sections is in scope; note out-of-scope observations as one line each. If you cannot cover something, say so rather than skimming it.

## Additional rules (the Principal, 2026-11-02 and 2026-11-03; beyond the fixed template)
- **Working instructions in force:** `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`; the decision record wins where they differ (REVIEWER-NOTE item 2).
- **Files you may copy to scratch:** none. Run every tool directly on the frozen copy with `--root <copy>` (and the copy's `term_concordance.py` from the copy); write tool outputs only to your own scratch directory, named in your dispatch.
- **No globs:** every search, listing or read names its files one by one by full path; no wildcard (`*`, `?`, `[...]`), no recursive search (`grep -r`, `find`), and no directory listing over corpus or book folders. A file you may not open, you may not search either.
- **The allowed list** is `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`. Locate sources only through it.

## Starting-context disclosure (D-T1, the Principal)
Open your report with a disclosure of your starting context: the instruction files you were given (for example CLAUDE.md files), the repository state shown to you (git status), any recent commit subjects shown, and any other system prompt or injected text. For each, state whether you used it, and if so where. It changes nothing else in this brief.

## Rules (the Principal)
- A finding is not resolved because code or its checks pass. State what the evidence establishes and what remains unproven.
- Keep verified facts, reported results, interpretations and recommendations apart.
- Edit nothing in the repository. No corpus or book text to any outside service. Do not reproduce any private person's name or any outside author's name; persons named as people in the sources are referred to by role.

## Report
- Tables: terms (term · count · consistent · ambiguous · inconsistent · qualified · false positives); inconsistent uses (file:line · use · correction · note text · R3 lines); drift outside the lists (file:line · what · why); coverage (lines judged / not judged).
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0453–S0477: REPORT E".
