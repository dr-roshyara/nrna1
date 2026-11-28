# Consolidation S0428–S0452: reviewer D (commission)

*2026-11-28. Rulebook v1.4 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Ch. 8 `08.117`–`08.120` and their index rows L132–135 (SCOPE §2.7, reviewer D)**, read in full, section by section: each claim and each one-line item against its cited source lines (allowed list only), its label, its role tag (W8; REVIEWER-NOTE item 9), its homes, and the checks of REVIEWER-INSTRUCTIONS step 3. Include §8.118's two R3 notes (SCOPE §2.1).
2. **Change log** `08.99` L170–176: does each row match the text it describes?
3. **The decision passages** (SCOPE §2.1): the Principal's decision on AoT's reading as recorded in §9.23 (L66, L71, L83, L86, L93), §9.20 L78, §9.22 L58, `09.00-index.md` L33 and `09.99` L116. Quote the decision as the copy records it; does each passage record the decision as made, and nothing beyond it?
4. **Recorded before the freeze** (SCOPE §2.1): the "not built" convention (BOOK-OUTLINE L55) and D-05's progress note (`09.22` L161; `09.99` L117). Does each apply what it cites, and nothing beyond it?
5. **THEORY-MAP** L286–294 (the window lines C118–C126), L469–470 (position and counts) and L479 (the turn-3 line): each against the sections and records it summarises.
6. **Chapter summary** `SUMMARIES/08.SUMMARY.md` block 6 (L95–133): each summary line against the settled section it cites. Defects: a claim no section makes, a wrong section number or label, a result stated more strongly or more widely than its section, a settled change missing. The section wins; a summary is never evidence.
7. **Coverage against the window inventories** (SCOPE §2.3: C123, C124, C125, C126): for each inventory item, covered / distorted / missing / justifiably excluded, with the home.
8. **Per-finding fields** (SCOPE §2.8): window, source, settlement or draft text, role and whether the tag is right.
9. **Concepts cited** in your sections: ID, status and meaning as in the copy's register.
10. **R2** with `--scope` on your sections: every candidate judged.
11. **R3** for each correction you propose; give each inbound line a disposition.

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
- Tables: findings (ID · section · finding · severity: critical / high / normal · evidence · correction · R3 lines · resolved when · window · source · settlement or draft text); decision passages (passage · records the decision as made / goes beyond it · evidence); summary lines (line · holds / defect); coverage (item · status · home); R2 (word · judgement); coverage of sections (read in full / not).
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0428–S0452: REPORT D".
