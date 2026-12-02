# Consolidation S0651–S0684: reviewer C (commission)

*2026-12-03. Rulebook v1.5 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Rules in force: `03-methodology/RULEBOOK-v1.5.md` (K12, the qualifier check, among them).*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Ch. 8 `08.20-…` to `08.30-…` (eleven sections, about 1,660 lines), with their rows in `08.00-index.md`; `08.99-change-log.md` in full (about 305 lines); `chapter_08/TODO.md` (21 lines)** (SCOPE §2.7), read in full, section by section: each claim against its cited source lines (allowed list only), against the Principal's decisions the section records, and against the book's later settled results (Ch. 8 from §8.31 on, Ch. 9 and Ch. 10 in the copy, where a claim is now stale); its label; its homes; its role tag (W8; the criteria file named in REVIEWER-NOTE item 9); the checks of REVIEWER-INSTRUCTIONS step 3. Defects of fact, attribution, label, derivation, scope, stale text, contradictions between sections.
2. **Concepts homed in your sections** (SCOPE §2.2, §8.20–§8.30): a verdict for each PROVISIONAL, a second, independent verdict for each VALIDATED, each INVALID checked as restated (not re-litigated), and the register's role column checked for each; check every other concept your sections cite for correct use, against its register row in the copy.
3. **Coverage:** your sections were last reviewed in full at the consolidation S0478–S0502; no window inventory covers them. Check every pointer from your sections to other chapters, and every row of the TODO and change-log files in your commission, against the copy: still open, resolved elsewhere (where), or stale.
4. **`SUMMARIES/08.SUMMARY.md` block 1** (§8.1–§8.30; K3): does each statement restate a settled section of §8.1–§8.30, without adding a result or dropping a qualifier?
5. **§8.28 C1 against S0361** (carried item 7): §8.28 says the kernel owns the mechanism; S0361 (on the allowed list) puts mechanisms outside the kernel; a later settlement cited §8.28 C1 as a partial home, consistent only in part. Read §8.28 C1 and S0361 at the lines §8.28 cites or that bear on the point, and say whether §8.28 C1 needs a correction, a qualifier, or neither, with the evidence.
6. **The open rows T8-06–T8-10 of `chapter_08/TODO.md`** (carried item 6): for each, its state in the copy (homed: where · open question · still open), and whether §8.180–§8.187 in the copy home it or only bear on it (read the rows of `08.00-index.md` L195–202 and the sections' "Open items" subsections for this; you need not review those sections). S0602's Evidence-as-context, version-by-evidence and DOC-11–14 were carried "to be mapped at their rotation" against §8.28 C1: say whether §8.28 C1 in the copy bears on them.
7. **SEQ order** of §8.20–§8.30.
- **Qualifier check, Parts A and B (REVIEWER-NOTE item 10)** on every section of your commission: a disposition for each tool flag (*confirmed* / *false alarm*, with the reason), every index row and theory-map line of your sections checked by hand, and the Part B table, claim by claim.
- **Checklist (REVIEWER-NOTE item 11)** on every claim: an existing settled home missed or its qualification dropped; a divergence in method missed; a carried qualifier dropped; a homonym read as agreement or divergence; an evidence class confused; a [Ded] missing a premise or concluding beyond its steps; a source's own grade raised; a "What does not hold" entry stronger than its claim; lineage stated beyond its evidence or placed outside its bullet; an adviser's argument given the standing of an act; anchors and quotations.
- **R2** with `--scope` on your sections: every candidate judged.
- **R3** for each correction you propose; give each inbound line a disposition.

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
- Tables: findings (ID · section · finding · severity: critical / high / normal · evidence · correction · R3 lines · class: missed home / overstated lineage / dropped qualifier / home misapplied or source narrowed / other · resolved when); concept verdicts (CON · verdict · reason · scope · role); coverage (pointer or TODO row · status · home); summary statements (statement · restates / adds / drops a qualifier); qualifier check (flag · disposition · reason); Part B (claim · body sentence, quoted · inside / outside); checklist (claim · missed home or overstated lineage · evidence); R2 (word · judgement); coverage of sections (read in full / not)
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0651–S0684: REPORT C".
