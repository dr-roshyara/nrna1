# Consolidation S0755–S0786: reviewer H (commission)

*2026-12-07. Rulebook v1.7 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Rules in force: `03-methodology/RULEBOOK-v1.7.md`.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, `C3-TERMS.tsv`, and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the lines in your commission cite.

## Tasks, in this order
1. **Generate the concordance on the copy:** `python3 -I <copy>/tmp/tools/term_concordance.py C3-TERMS.tsv --out <your scratch>/c3-list.md` (the copy's tool searches the copy; it reads the copy's `tmp/tools/book_synonyms.tsv`). Report the count per term (T11–T20: 576 lines on the working book at preparation). Your terms are **T11–T20 only**; T01–T10 are reviewer G's. T18 ("Kernel preserves; regimes reason") is carry item 14: at every use, check that §8.143 C1's divergences travel with it. T19 (E10 and "no known gap") is carry item 17: at every use, check that E10's status (candidate, provisional; CON-0083) and its licence ("no known gap", never "complete", within §5.4 C4's limits) travel with it, and list every use that cites E10 bare, by file and line, whether or not you judge it inconsistent. If the copy does not hold the tool, say so and stop; do not run the lane's tool, which searches the working book.
2. **Concordance, every use.** For **each** use listed, read it in its context in the copy and mark it against the term's recorded definition (`C3-TERMS.tsv`, column 4, as the copy states it): **consistent** · **ambiguous** · **inconsistent** · **qualified** (the use states its own sense and that sense is coherent). For inconsistent uses, propose a correction and give the note text. Report false positives (a form that matches another word or sense). **Do not sample:** judge every listed line; if you cannot, stop at a term boundary and list the lines not judged, by term.
3. **Homonyms and senses recorded as such:** where a section records a term as a homonym or fixes its sense (for example "projection" of an observation against CON-0033's projection, "accepted" as a grade against acceptance by an act, "capability" against a lens, "candidate" as a candidate dimension, a candidate proposition and a design candidate, "Zero" as a lens, a capability and a source of candidates), check that the use follows the recorded sense; a use that follows its section's recorded sense is **qualified**.
4. **Qualifier step, adapted (REVIEWER-NOTE item 10, Part B):** where a listed use restates a claim whose header carries a restrictive qualifier or a stated reading ("under the reading of a state as values on dimensions", "from the file's own terms", "asserted, not derived", "in form", "in part", "within the line", "where it confers standing"), mark whether the restatement keeps it (*inside* / *outside*); "outside" is a finding. The Part A flags belong to the section reviewers; you are not given them.
5. **Checklist (REVIEWER-NOTE item 11):** for every use of your terms, note a homonym read as agreement or divergence (the senses recorded in column 4), a carried qualifier dropped (CON-0080's, CON-0083's and CON-0012's provisional statuses; §8.143 C1's divergences), acceptance or a status stated as conferring standing without an act (Ch. 1 §1.6), a result stated without the premise or reading it holds under, and a use that states lineage, an analogy's force or an adviser's standing beyond the evidence it cites (a design candidate stated as adopted; the open fork stated as settled).
6. **Drift outside the list:** while reading, note any other defined term used against its definition (one line each, with file and line); do not search for more.
7. **R3** for each correction you propose, one claim per argument.
8. **Each finding** gets its **found under** and its **class** (REVIEWER-NOTE item 12).

Nothing outside your terms is in scope; note out-of-scope observations as one line each. If you cannot cover something, say so rather than skimming it.

## Additional rules (the Principal, 2026-11-02 and 2026-11-03; beyond the fixed template)
- **Rules in force:** `03-methodology/RULEBOOK-v1.7.md`; the decision record wins where they differ (REVIEWER-NOTE item 2).
- **Files you may copy to scratch:** none. Run every tool directly on the frozen copy with `--root <copy>`; write tool outputs only to your own scratch directory, named in your dispatch.
- **No globs:** every search, listing or read names its files one by one by full path; no wildcard (`*`, `?`, `[...]`), no recursive search (`grep -r`, `find`), and no directory listing over corpus or book folders. No `cd`; no path, value or command output held in or built from a shell variable or a loop variable (REVIEWER-NOTE item 13). A file you may not open, you may not search either.
- **The allowed list** is `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`. Locate sources only through it.

## Starting-context disclosure (D-T1, the Principal)
Open your report with a disclosure of your starting context: the instruction files you were given (for example CLAUDE.md files), the repository state shown to you (git status), any recent commit subjects shown, and any other system prompt or injected text. For each, state whether you used it, and if so where. It changes nothing else in this brief.

## Rules (the Principal)
- A finding is not resolved because code or its checks pass. State what the evidence establishes and what remains unproven.
- Keep verified facts, reported results, interpretations and recommendations apart.
- Edit nothing in the repository. No corpus or book text to any outside service. Do not reproduce any private person's name or any outside author's name; persons named as people in the sources are referred to by role.

## Report
- Tables: concordance (term · lines listed · judged · consistent / ambiguous / inconsistent / qualified · false positives); inconsistent uses (file:line · term · correction · note text · found under · class · R3 lines); bare citations of E10 (file:line · as cited · judgement); qualifier restatements (file:line · claim · inside / outside); drift outside the list
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0755–S0786: REPORT H".
