# Consolidation S0428–S0452: reviewer C (commission)

*2026-11-28. Rulebook v1.4 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Ch. 8 `08.112`–`08.116` and their index rows L127–131 (SCOPE §2.7, reviewer C)**, read in full, section by section: each claim and each one-line item against its cited source lines (allowed list only), its label, its role tag (W8; REVIEWER-NOTE item 9), its homes, and the checks of REVIEWER-INSTRUCTIONS step 3.
2. **Change log** `08.99` L158–169: does each row match the text it describes?
3. **The Ch. 0–1 re-grade** (SCOPE §2.1, "Recorded before the freeze"): for each of the eighteen register rows, read its basis and history in the copy's register and the section that homes it; is its recorded fault a demonstrated defect (INVALID) or a fault of support only (PROVISIONAL), under the rule of SCOPE §2.2? Confirm or dispute each row's status and note. Check the tags, TODO rows and change-log rows listed there against the register.
4. **C97 W-04's completion** (SCOPE §2.1): `08.90` L77's R3 note and `08.99` L177. Does the note state what §9.18 L120 and L122 say, and complete the line without adding a result?
5. **Coverage against the window inventories** (SCOPE §2.3: C118, C119, C120, C121, C122): for each inventory item, covered / distorted / missing / justifiably excluded, with the home.
6. **Per-finding fields** (SCOPE §2.8): window, source, settlement or draft text, role and whether the tag is right.
7. **Concepts cited** in your sections: ID, status and meaning as in the copy's register.
8. **R2** with `--scope` on your sections: every candidate judged.
9. **R3** for each correction you propose; give each inbound line a disposition.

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
- Tables: findings (ID · section · finding · severity: critical / high / normal · evidence · correction · R3 lines · resolved when · window · source · settlement or draft text); re-grade (row · status in the copy · confirmed or disputed · reason); coverage (item · status · home); R2 (word · judgement); coverage of sections (read in full / not).
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0428–S0452: REPORT C".
