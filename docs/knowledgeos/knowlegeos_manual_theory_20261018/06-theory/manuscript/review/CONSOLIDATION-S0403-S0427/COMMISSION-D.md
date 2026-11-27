# Consolidation S0403–S0427: reviewer D (commission)

*2026-11-27. Rulebook v1.4 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Ch. 8 `08.109`–`08.111` and their index rows (SCOPE §2.7, reviewer D)**, read in full, section by section: each claim and each one-line item against its cited source lines (allowed list only), its label, its role tag (W8; REVIEWER-NOTE item 9), its homes, and the checks of REVIEWER-INSTRUCTIONS step 3.
2. **Change log** `08.99` L151–156; **the 2026-11-27 decision passages** (SCOPE §2.1: §9.22 L18, L60, L106, L118, L122, L160–170; `09.00` L32; `09.99` L108–109; `TODO.md` T9-03; RESEARCH-PURPOSE L35–36, L46): does each record the decision as made, and nothing beyond it? **THEORY-MAP** L280–285, L460, L468, L476–482; **`SUMMARIES/08.SUMMARY.md` block 5**: does each statement restate a settled section without adding a result?
3. **The W-01 list, rebuilt independently** (SCOPE §2.2): the whole copy searched; each line classified; corrections proposed; compared with W's list. **And CON-0236 and §8.14 C2** (SCOPE §2.2).
4. **Coverage against the window inventories** (SCOPE §2.4: C115, C116, C117): for each inventory item, covered / distorted / missing / justifiably excluded, with the home.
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

## Rules (the Principal)
- A finding is not resolved because code or its checks pass. State what the evidence establishes and what remains unproven.
- Keep verified facts, reported results, interpretations and recommendations apart.
- Edit nothing in the repository. No corpus or book text to any outside service. Do not reproduce any private person's name or any outside author's name; persons named as people in the sources are referred to by role.

## Report
- Tables: findings (ID · section · finding · severity: critical / high / normal · evidence · correction · R3 lines · resolved when · window · source · settlement or draft text); coverage (item · status · home); R2 (word · judgement); coverage of sections (read in full / not).
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0403–S0427: REPORT D".
