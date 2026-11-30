# Consolidation S0503–S0527: reviewer C (commission)

*2026-11-30. Rulebook v1.4 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Ch. 9 `09.18-…` to `09.23-…` (about 1,390 lines; SCOPE §2.7, reviewer C)**, read in full, section by section: each claim against its cited source lines (allowed list only), against the Principal's decisions the section records, and against the book's later settled results (Ch. 8 §8.82 on, Ch. 10 and the later sections of Ch. 9 in the copy, where a claim is now stale); its label; its homes; the checks of REVIEWER-INSTRUCTIONS step 3. Defects of fact, attribution, label, derivation, scope, stale text, contradictions between sections, SEQ order.
2. **Concepts homed in §9.18–§9.23 (none are homed there; say whether any should be)** (SCOPE §2.2): a verdict for each, with evidence, and a proposed role (W8). **For each INVALID row, the verdict-status rule** of SCOPE §2.2: is the recorded fault a demonstrated defect, or a fault of support only? Propose a status per row, with the reason.
3. **Coverage:** Ch. 9 was last reviewed in full at the consolidation S0353–S0377; no window inventory covers it. Instead, check every pointer from your sections to other chapters, and every TODO row your sections own, against the copy: still open, resolved elsewhere (where), or stale.
4. **R2** with `--scope` on your sections: every candidate judged.
5. **Every use of §9.18 L151** (SCOPE §2.1): the line reads "The rule is **W's** (version g)" and predates the Principal's U2 of 2026-11-01, recorded at §9.18 L273 ("placed in the kernel as Q4's reference"). Search the whole copy for every use: the line number, its words, and statements of its content (that g1 or the class rule is W's, or that its placement is open). For each use: stays true (what it says holds after U2) / stale (give the correction) / a different sense (say which). Report the search terms you used. Then say whether §9.18 L151 itself needs a note pointing to L273.
6. **`SUMMARIES/09.SUMMARY.md`** (K3): does each statement restate a settled section of Ch. 9, without adding a result?
7. **SEQ order of Ch. 9**, as a whole: does it follow a reading order in which nothing is used before it is introduced?
8. **Carry item 9, as context only:** §9.22 L164 and §9.20 L47 record D-05 (I2: recording time and reason) as in progress; the Principal's D-5 of 2026-11-29 decided its kind (no change, no general exception). Check that §9.20 and §9.22 state this as recorded; do not re-decide it.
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
- Tables: findings (ID · section · finding · severity: critical / high / normal · evidence · correction · R3 lines · resolved when); concept verdicts (ID · verdict · proposed status for INVALID rows · reason · role); coverage (pointer or TODO row · status · home); R2 (word · judgement); coverage of sections (read in full / not). Add: §9.18 L151 uses (file:line · words · disposition · correction).
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0503–S0527: REPORT C".
