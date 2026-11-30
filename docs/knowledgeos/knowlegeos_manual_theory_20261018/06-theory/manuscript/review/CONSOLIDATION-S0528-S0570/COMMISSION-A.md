# Consolidation S0528–S0570: reviewer A (commission)

*2026-11-30. Rulebook v1.4 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Ch. 10 `10.00-index.md` to `10.03-…`, with `TODO.md` and `10.99-change-log.md` (about 790 lines; SCOPE §2.7, reviewer A)**, read in full, section by section: each claim against its cited source lines (allowed list only), against the Principal's decisions the section records, and against the book's later settled results (Ch. 9 and Ch. 8 in the copy, where a claim is now stale); its label; its homes; its role tag where it carries one (W8; the criteria file named in REVIEWER-NOTE item 9); the checks of REVIEWER-INSTRUCTIONS step 3. Defects of fact, attribution, label, derivation, scope, stale text, contradictions between sections.
2. **Carry item 7:** §10.2 L206 and L219 cite "§9.15 L280" for premise (v) and G6 (a completeness rule for evidence). §9.18.5 (v) in the copy now answers that question conditionally. Should premise (v) and G6 cite §9.18.5 (v), and does anything in G6's row change? Give the text.
3. **Concepts:** none is homed in Ch. 10 (SCOPE §2.2); check every concept your sections cite for correct use, against its register row in the copy.
4. **Coverage:** Ch. 10 was last reviewed in full at the consolidation S0378–S0402; no window inventory covers it. Instead, check every pointer from your sections to other chapters, every row of `chapter_10/TODO.md`, and the rows of `10.99-change-log.md`, against the copy: still open, resolved elsewhere (where), or stale.
5. **R2** with `--scope` on your sections: every candidate judged.
6. **R3** for each correction you propose; give each inbound line a disposition.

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
- Tables: findings (ID · section · finding · severity: critical / high / normal · evidence · correction · R3 lines · resolved when); coverage (pointer or TODO row · status · home); R2 (word · judgement); coverage of sections (read in full / not); carry item 7 (line · verdict · text)
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0528–S0570: REPORT A".
