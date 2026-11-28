# Consolidation S0453–S0477: reviewer B (commission)

*2026-11-28. Rulebook v1.4 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Ch. 8 `08.121`–`08.126` and their index rows L136–141 (SCOPE §2.7, reviewer B)**, read in full, section by section: each claim and each one-line item against its cited source lines (allowed list only), its label, its role tag (W8; REVIEWER-NOTE item 9), its homes, and the checks of REVIEWER-INSTRUCTIONS step 3.
2. **Change log:** the rows of `08.99` L179–200 that name §8.121–§8.126: does each row match the text it describes?
3. **Carried items** (SCOPE §2.1). For each, confirm or dispute it on the copy, propose the correction where one is due, and run R3:
   - **item 8:** §8.121 C3 cites S0455 L227 for contextual identity; is it at L228?
   - **item 9:** §8.123, §8.124, §8.125 and §8.126 say the book excludes a refuse-all core "through Q1 (F-vac, §9.10.5)". Check each against §9.10's F-vac table row (the copy's §9.10, about L173), §9.13 R5, and §8.35 C7's corrected wording (about L109).
   - **item 10, for §8.123:** §8.123 (about L76, second citation, and L137) cites §8.95 C5 as the home of a cache outside the claim. Does §8.95 C5 hold that rule, or is the home §9.20 Th3 (R + C) or §8.127 C3?
   - **item 2:** the "not built" convention (`BOOK-OUTLINE.md` §3, about L55, with D-4's two senses): is a third sense needed, as a reviewer of the consolidation S0428–S0452 proposed? Recommend; do not decide.
   - **item 3:** §9.16 (about L84, a tombstone changing regions) against §9.18.7 ("removal changes no value"): a contradiction, a difference of scope, or neither? State the evidence; propose no edit unless a contradiction is shown.
4. **Coverage against the window inventories** (SCOPE §2.3: C127, C128, C129, C130, C131, C132): for each inventory item, covered / distorted / missing / justifiably excluded, with the home.
5. **Per-finding fields** (SCOPE §2.8): window, source, settlement or draft text, role and whether the tag is right.
6. **Concepts cited** in your sections: ID, status and meaning as in the copy's register.
7. **R2** with `--scope` on your sections: every candidate judged.
8. **R3** for each correction you propose; give each inbound line a disposition.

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
- Tables: findings (ID · section · finding · severity: critical / high / normal · evidence · correction · R3 lines · resolved when · window · source · settlement or draft text); carried items (item · confirmed or disputed · correction · R3 lines); coverage (item · status · home); R2 (word · judgement); coverage of sections (read in full / not).
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0453–S0477: REPORT B".
