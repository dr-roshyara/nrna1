# Consolidation S0453–S0477: reviewer A (commission)

*2026-11-28. Rulebook v1.4 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Ch. 4 and Ch. 5 (all files: `chapter_04/` and `chapter_05/`, including both `TODO.md` files and `04.99-change-log.md`, `05.99-change-log.md`; SCOPE §2.7, reviewer A)**, read in full, section by section: each claim against its cited source lines (allowed list only) and against the book's later settled results (Ch. 8, Ch. 9 and Ch. 10 of the copy, where a claim of Ch. 4 or Ch. 5 is now stale); its label; its homes; the checks of REVIEWER-INSTRUCTIONS step 3. Defects of fact, attribution, label, derivation, scope, stale text, contradictions between sections, SEQ order (Ch. 4, Ch. 5).
2. **Concepts homed in Ch. 4 and Ch. 5** (SCOPE §2.2): a verdict for each, with evidence, and a proposed role (W8). **For each INVALID row, the verdict-status rule** of SCOPE §2.2: is the recorded fault a demonstrated defect, or a fault of support only? Propose a status per row, with the reason. **The second homes in Ch. 5** (SCOPE §2.2): is each concept used there as its register row and first home state it?
3. **Coverage:** Ch. 4 and Ch. 5 were last reviewed in full at the consolidation S0303–S0327; no window inventory covers them. Instead, check every pointer from Ch. 4 and Ch. 5 to later chapters, and every TODO row in `chapter_04/TODO.md` and `chapter_05/TODO.md`, against the copy: still open, resolved elsewhere (where), or stale.
4. **Chapter summaries (K3):** there is no summary of Ch. 4 or Ch. 5 in the copy. Say whether one is due, and what it would have to restate.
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
- Tables: findings (ID · section · finding · severity: critical / high / normal · evidence · correction · R3 lines · resolved when); concept verdicts (ID · verdict · proposed status for INVALID rows · reason · role); coverage (pointer or TODO row · status · home); R2 (word · judgement); coverage of sections (read in full / not).
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0453–S0477: REPORT A".
