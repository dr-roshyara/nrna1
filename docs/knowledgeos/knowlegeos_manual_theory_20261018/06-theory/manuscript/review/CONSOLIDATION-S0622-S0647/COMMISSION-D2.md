# Consolidation S0622–S0647: reviewer D2 (commission)

*2026-12-02. Rulebook v1.5 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Rules in force: `03-methodology/RULEBOOK-v1.5.md` (K12, the qualifier check, among them).*

*Rulebook v1.5 §12 (the review design): the sections in this commission are read by two reviewers on different models, independently. You are **reviewer D2**; reviewer D has the same commission on another model. Neither sees the other's report; read the sections yourself, from the copy.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, `../C178-S0637/STEP1-INVENTORY-W1.md`, `../C179-S0638/STEP1-INVENTORY-W1.md`, `../C180-S0639-S0640/STEP1-INVENTORY-W1.md`, `../C181-S0641-S0642/STEP1-INVENTORY-W1.md`, `../C182-S0643/STEP1-INVENTORY-W1.md`, `../C183-S0644/STEP1-INVENTORY-W1.md`, `../C184-S0645/STEP1-INVENTORY-W1.md`, `../C185-S0646-S0647/STEP1-INVENTORY-W1.md` (the inventories, in their own folders; nothing else in those folders), and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Ch. 8 `08.172-…` to `08.179-…` (eight sections), their index rows (`08.00-index.md` L187–194) and the change-log rows naming them (`08.99-change-log.md` L287–294)** (SCOPE §2.7), read in full: each claim against its cited source lines (allowed list only; S0637–S0647, and the earlier sources the sections cite) and against the settled book in the copy; its label; its homes (does each home say what is claimed for it, in its own words?); its role tag (W8; the criteria file named in REVIEWER-NOTE item 9); the checks of REVIEWER-INSTRUCTIONS step 3. Defects of fact, attribution, label, derivation, scope, stale text, contradictions between sections.
2. **Coverage against the window inventories** (SCOPE §2.3) for your sections: what did each section leave out, and is any omission a loss of theory?
3. **The reconstruction subsections** (§8.1nn.2; SCOPE §2.1): is each faithful to each source on its own terms and free of book homes? Does any section hold window administration (sizes, timings, review history) beyond its sources, date, claims and R3 notes? Is anything of theory lost by the form?
4. **THEORY-MAP L346–353 (the window lines C178–C185) and L529 (the counts line)**: does each line restate its settled section, without adding a result or dropping a qualifier?
5. **`SUMMARIES/08.SUMMARY.md` row 13 (L23) and block 13 (from L355)** (K3): does each statement restate its settled section (§8.163–§8.179), without adding a result or dropping a qualifier? **The BOOK-OUTLINE rotation row L220**: does it state the rotation and design correctly?
6. **SEQ order** of §8.163–§8.179.
- **Qualifier check, Parts A and B (REVIEWER-NOTE item 10)** on every section of your commission: a disposition for each tool flag (*confirmed* / *false alarm*, with the reason), every index row and theory-map line of your sections checked by hand, and the Part B table, claim by claim.
- **Checklist (REVIEWER-NOTE item 11)** on every claim: an existing settled home missed or its qualification dropped; a homonym read as agreement or divergence; a [Ded] missing a premise or concluding beyond its steps; a "What does not hold" entry stronger than its claim; lineage stated beyond its evidence; an adviser's argument given the standing of an act; anchors and quotations.
- **R2** with `--scope` on your sections: every candidate judged.
- **R3** for each correction you propose; give each inbound line a disposition.
- **Per-finding fields** (SCOPE §2.8) for every finding.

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
- Tables: findings (ID · section · finding · severity: critical / high / normal · evidence · correction · R3 lines · window · source · settlement or draft text · reconstruction subsection or claims · class: missed home / overstated lineage / dropped qualifier / home misapplied or source narrowed / other · role, tag right); coverage against the inventories (inventory item · covered / missing / distorted / justifiably excluded · loss of theory); qualifier check (flag · disposition · reason); Part B (claim · body sentence, quoted · inside / outside); checklist (claim · missed home or overstated lineage · evidence); R2 (word · judgement); coverage of sections (read in full / not)
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0622–S0647: REPORT D2".
