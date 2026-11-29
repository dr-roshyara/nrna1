# Consolidation S0478–S0502: reviewer D (commission)

*2026-11-29. Rulebook v1.4 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Ch. 8 `08.132`–`08.135`** (SCOPE §2.7, reviewer D), read in full, with their index rows (L147–150) and change-log rows (`08.99` L203–210): each claim and each one-line item against its cited source lines (allowed list only) and the book's settled results; its label; its homes; its role tag (W8; a wrong tag counts as a finding); the checks of REVIEWER-INSTRUCTIONS step 3. Concepts cited there: correct use only. SEQ order of §8.132–§8.135.
2. **For each finding in §8.132–§8.135, the measures of SCOPE §2.8:** window, source, settlement or draft text, role and whether the tag is right.
3. **The carried items** (SCOPE §2.1), each checked on the copy, with a verdict and the evidence:
   - item 2: for each note it lists, does the passage it names still stand as the note says (stays / needs the change the note proposed / resolved / stale)?
   - item 3: for each one-liner it lists, the same question;
   - item 4: does §9.22's D-05 status (L164) state what the book holds for I2's recording time and reason and for the item's kind, and nothing beyond it?
   - item 9: for each site it lists, does the §9.20 line anchor point to the content it is cited for in the copy (by content, not by offset)? Give the corrected anchor where it does not;
   - item 10: does each citation of "the record is about itself" (or its wording) to §9.18.5 (v) rest on a passage that contains it? Give the home it should cite where it does not.
4. **THEORY-MAP** L306–309 and L484, and the **BOOK-OUTLINE** rotation row (L215): does each restate the settled sections and records it names, and nothing beyond them?
5. **`SUMMARIES/08.SUMMARY.md` block 8** (L186–206): does each statement restate a settled section of §8.132–§8.135, without adding a result? Say whether summaries are due for Ch. 6 and for block 1 (§8.00–§8.30).
6. **R2** with `--scope` on §8.132–§8.135: every candidate judged. **R3** for each correction you propose.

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
- Tables: findings (ID · section · finding · severity: critical / high / normal · evidence · correction · R3 lines · window · source · settlement or draft text · role, tag right?); carried items (item · line or site · verdict · evidence · correction); map, outline and summary lines (line · verdict · reason); R2 (word · judgement); coverage of sections (read in full / not).
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0478–S0502: REPORT D".
