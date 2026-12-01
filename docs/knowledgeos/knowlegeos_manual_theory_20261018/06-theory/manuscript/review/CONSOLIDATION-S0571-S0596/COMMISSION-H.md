# Consolidation S0571–S0596: reviewer H (commission)

*2026-12-01. Rulebook v1.4 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md` (K12, the qualifier check, among them).*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, `../CARRY-TO-S0571-S0595.md` (item 3 only is yours), and this file. Open no other file in this folder or in other review folders, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the lines in your commission cite.

## Tasks, in this order (carry item 3, the coverage gaps left by the consolidation S0528–S0570)
1. **`SUMMARIES/08.SUMMARY.md` block 10, the bullets for §8.144–§8.147** (from L262): each statement against the settled section it restates, in the copy (not only against its headings): does it restate, without adding a result or dropping a qualifier?
2. **`SUMMARIES/10.SUMMARY.md` L5–L29** (the lines for §10.1–§10.3): the same question against §10.1–§10.3 in the copy.
3. **Quotations in "(Lnn)" form in §8.132–§8.145**, which the quote tool does not read: check a sample of at least 30, spread over the twelve sections, each against its source line (allowed list only); report the sample, the method of choosing it, and every mismatch.
4. **C2-12 (c):** S0528 L947–953 (legal codes as an application): does §8.144 map it, and correctly?
5. **Inferred R3 and concept lines of S0528–S0570:** the integration of that consolidation reported about 600 R3 lines and 43 Ch. 8 lines citing CON-0221 as inferred, not shown. Check a sample of 20 of the CON-0221 lines in the copy (`inbound_citations.py --root <copy> CON-0221`): does each use CON-0221 as its register row states it?
6. **Qualifier check, adapted (REVIEWER-NOTE item 10):** run Part A with `--section 08.144 --section 08.145 --section 08.146 --section 08.147` and dispose of each flag that falls on a summary line of task 1; apply Part B to the summary statements of tasks 1 and 2 (each statement of an agreement, existence, decision or scope, *inside* or *outside* the qualifier of the claim it restates).
7. **Checklist (REVIEWER-NOTE item 11)** on the statements you check.
8. **R3** for each correction you propose.

Nothing outside your sections is in scope; note out-of-scope observations as one line each. If you cannot cover something, say so rather than skimming it.

## Additional rules (the Principal, 2026-11-02 and 2026-11-03; beyond the fixed template)
- **Working instructions in force:** `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`; the decision record wins where they differ (REVIEWER-NOTE item 2).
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
- Tables: findings (ID · file:line · finding · severity: critical / high / normal · evidence · correction · R3 lines · class: missed home / overstated lineage / dropped qualifier / other); quotation sample (section · line · source line · match / mismatch); CON-0221 sample (file:line · consistent / not); qualifier check (flag · disposition · reason); Part B (statement · inside / outside); coverage (task · done / not, with what was not covered)
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0571–S0596: REPORT H".
