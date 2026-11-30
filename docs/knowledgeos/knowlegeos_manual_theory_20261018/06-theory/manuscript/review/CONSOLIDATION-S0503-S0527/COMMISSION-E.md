# Consolidation S0503–S0527: reviewer E (commission)

*2026-11-30. Rulebook v1.4 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, `../C146-S0514-S0517/STEP1-INVENTORY.md`, `../C147-S0518-S0520/STEP1-INVENTORY.md`, `../C148-S0521-S0525/STEP1-INVENTORY.md`, `../C149-S0526-S0527/STEP1-INVENTORY.md` (the inventories, in their own folders; nothing else in those folders), and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Ch. 8 `08.140-…` to `08.143-…`, their index rows (`08.00-index.md` L155–158) and the change-log rows naming them (within `08.99-change-log.md` L213–229)** (SCOPE §2.7, reviewer E), read in full: each claim against its cited source lines (allowed list only; S0503–S0527) and against the settled book in the copy; its label; its homes (does each home say what is claimed for it, in its own words?); its role tag (W8; the criteria file named in REVIEWER-NOTE item 9); the checks of REVIEWER-INSTRUCTIONS step 3. Defects of fact, attribution, label, derivation, scope, stale text, contradictions between sections.
2. **Coverage against the window inventories** (SCOPE §2.3) for your sections: what did each section leave out, and is any omission a loss of theory?
3. **The passages changed outside §8.140–§8.143 by these settlements** (SCOPE §2.1): §8.142 as corrected at C149's settlement (C1 on OQ-2: g1 placed in the kernel, U2, §9.18 L273; C2 on A1's home), and §8.141's title and C1 and C2 headings aligned before the freeze (`08.99` L227): is each correction right, and does it change any claim?
4. **THEORY-MAP L314–317 and L492; the BOOK-OUTLINE rotation row L216; `SUMMARIES/08.SUMMARY.md` row L19 and block 9 (K3):** does each restate its settled section, without adding a result?
5. **SEQ order** of §8.140–§8.143, and of §8.136–§8.143 as one span.
- **R2** with `--scope` on your sections: every candidate judged.
- **R3** for each correction you propose; give each inbound line a disposition.
- **Per-finding fields** (SCOPE §2.8) for every finding.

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
- Tables: findings (ID · section · finding · severity: critical / high / normal · evidence · correction · R3 lines · window · source · settlement or draft text · role, tag right); coverage against the inventories (inventory item · covered / missing / distorted · loss of theory); summary and map statements (line · restates / adds / wrong); R2 (word · judgement); coverage of sections (read in full / not).
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0503–S0527: REPORT E".
