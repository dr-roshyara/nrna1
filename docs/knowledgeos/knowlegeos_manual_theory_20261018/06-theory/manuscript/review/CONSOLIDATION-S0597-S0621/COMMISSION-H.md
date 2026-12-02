# Consolidation S0597–S0621: reviewer H (commission)

*2026-12-02. Rulebook v1.5 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Rules in force: `03-methodology/RULEBOOK-v1.5.md` (K12, the qualifier check, among them).*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, `../CARRY-TO-S0597-S0621.md` (item 8 only is yours), and this file. Open no other file in this folder or in other review folders, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the lines in your commission cite.

## Tasks, in this order (carry item 8, the coverage gaps left by the consolidation S0571–S0596)
1. **Homes cited in §8.151–§8.155 that no reviewer verified:** §8.89 C4, §8.94 C1, §8.126 C1, §8.131 C1, §8.135 C1, §8.136 C3, §8.137 C3, §8.145 C1, §8.149 C2, §8.149 C3, §9.20 Th3 and §9.20 Th4. For each, find every line of `chapter_08/08.151-…` to `chapter_08/08.155-…` in the copy that cites it (`book_search.py` on the copy), and check, by reading the home in the copy: does the home say what is claimed for it, in its own words, and does the citing line carry the home's qualifier and label? Report each citing line.
2. **`SUMMARIES/08.SUMMARY.md` block 9 (L225–263), the bullets for §8.136–§8.143**: each statement against the settled section it restates, in the copy (not only against its headings): does it restate, without adding a result or dropping a qualifier?
3. **Qualifier check, adapted (REVIEWER-NOTE item 10):** apply Part B to the citing lines of task 1 and to the summary statements of task 2 (each statement of an agreement, existence, decision or scope, *inside* or *outside* the qualifier of the claim it restates). Part A is run by the section reviewers; you need not run it.
4. **Checklist (REVIEWER-NOTE item 11)** on the lines you check.
5. **R3** for each correction you propose.

Nothing outside your sections is in scope; note out-of-scope observations as one line each. If you cannot cover something, say so rather than skimming it.

## Additional rules (the Principal, 2026-11-02 and 2026-11-03; beyond the fixed template)
- **Rules in force:** `03-methodology/RULEBOOK-v1.5.md`; the decision record wins where they differ (REVIEWER-NOTE item 2).
- **Files you may copy to scratch:** none. Run every tool directly on the frozen copy with `--root <copy>`; write tool outputs only to your own scratch directory, named in your dispatch.
- **No globs:** every search, listing or read names its files one by one by full path; no wildcard (`*`, `?`, `[...]`), no recursive search (`grep -r`, `find`), and no directory listing over corpus or book folders. A file you may not open, you may not search either.
- **The allowed list** is `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`. Locate sources only through it.

## Starting-context disclosure (D-T1, the Principal)
Open your report with a disclosure of your starting context: the instruction files you were given (for example CLAUDE.md files), the repository state shown to you (git status), any recent commit subjects shown, and any other system prompt or injected text. For each, state whether you used it, and if so where. It changes nothing else in this brief.

## Rules (the Principal)
- A finding is not resolved because code or its checks pass. State what the evidence establishes and what remains unproven.
- Keep verified facts, reported results, interpretations and recommendations apart.
- Edit nothing in the repository. No corpus or book text to any outside service. Do not reproduce any private person's name or any outside author's name; persons named as people in the sources are referred to by role.

## Report
- Tables: findings (ID · file:line · finding · severity: critical / high / normal · evidence · correction · R3 lines · class: missed home / overstated lineage / dropped qualifier / home misapplied or source narrowed / other); homes (home · citing line · says what is claimed / does not · qualifier carried / not); summary statements (statement · restates / adds / drops a qualifier); Part B (statement · inside / outside); coverage (task · done / not, with what was not covered)
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0597–S0621: REPORT H".
