# Consolidation S0528–S0570: reviewer D2 (commission)

*2026-11-30. Rulebook v1.4 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.*

*L-3 (b) (the Principal): the sections in this commission are read by two reviewers on different models, independently. You are **reviewer D2**; reviewer D has the same commission on another model. Neither sees the other's report; read the sections yourself, from the copy.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, `../C154-S0563-S0564/STEP1-INVENTORY.md`, `../C155-S0565-S0567/STEP1-INVENTORY.md`, `../C156-S0568-S0570/STEP1-INVENTORY.md` (the inventories, in their own folders; nothing else in those folders), and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Ch. 8 `08.148-…` to `08.150-…`, their index rows (`08.00-index.md` L163–165) and the change-log rows naming them (within `08.99-change-log.md` L238–244)** (SCOPE §2.7), read in full: each claim against its cited source lines (allowed list only; S0563–S0570) and against the settled book in the copy; its label; its homes (does each home say what is claimed for it, in its own words?); its role tag (W8; the criteria file named in REVIEWER-NOTE item 9); the checks of REVIEWER-INSTRUCTIONS step 3. Defects of fact, attribution, label, derivation, scope, stale text, contradictions between sections.
2. **Coverage against the window inventories** (SCOPE §2.3) for your sections: what did each section leave out, and is any omission a loss of theory?
3. **The provisional form of §8.148–§8.150** (SCOPE §2.1): is each reconstruction subsection (§8.148.2–§8.150.2) faithful to each source on its own terms and free of book homes? Does any section hold window administration beyond its sources, date, claims and R3 notes? Is anything of theory lost by the form?
4. **THEORY-MAP L322–324 and L499; the BOOK-OUTLINE rotation row L217; `SUMMARIES/08.SUMMARY.md` row L20 and block 10 (K3):** does each restate its settled section, without adding a result? Block 10 covers §8.144–§8.150: check every statement in it.
5. **SEQ order** of §8.148–§8.150, and of §8.144–§8.150 as one span.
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
- Tables: findings (ID · section · finding · severity: critical / high / normal · evidence · correction · R3 lines · window · source · settlement or draft text · provisional form and subsection, or not · role, tag right); coverage against the inventories (inventory item · covered / missing / distorted / justifiably excluded · loss of theory); R2 (word · judgement); coverage of sections (read in full / not); map, outline and summary lines (line · verdict · text)
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0528–S0570: REPORT D2".
