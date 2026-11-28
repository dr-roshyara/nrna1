# Consolidation S0453–S0477: reviewer C (commission)

*2026-11-28. Rulebook v1.4 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Ch. 8 `08.127`–`08.131` and their index rows L142–146 (SCOPE §2.7, reviewer C)**, read in full, section by section: each claim and each one-line item against its cited source lines (allowed list only), its label, its role tag (W8; REVIEWER-NOTE item 9), its homes, and the checks of REVIEWER-INSTRUCTIONS step 3.
2. **Change log:** the rows of `08.99` L179–200 that name §8.127–§8.131: does each row match the text it describes?
3. **Carried items** (SCOPE §2.1). For each, confirm or dispute it on the copy, propose the correction where one is due, and run R3:
   - **item 4:** D-05's per-window dispositions in the headers of §8.121–§8.131 against the D-05 note of §9.22 (about L161); and whether §9.20.3 lists every field of Req's core;
   - **item 10, for §8.128:** §8.128 (about L149) cites §8.95 C5 as the home of a cache. Does §8.95 C5 hold that rule?
   - **item 11:** §8.127 C2 disposes of S0467's "model selection from historical outcomes" as a divergence, while §8.130 C2 states that a selection among mechanisms that confers no standing is outside D, not a divergence. Propose how to align the two;
   - **item 12:** §8.129 C1 grounds "rejected has no act kind" on §1.6 L51. Is §1.6 L51 a result of the book or a source's proposal? Propose the grounding;
   - **item 13:** the Principal's fact on S0577 in §8.131's header (SCOPE §2.1, "Recorded before the freeze"): does the text record the fact as given, and nothing beyond it?
4. **THEORY-MAP** L295–305 (the window lines C127–C137) and the reading position and counts: does each line restate its section's settled claims, and do the position and counts match the window records? **BOOK-OUTLINE:** the rotation row for this consolidation. **`SUMMARIES/08.SUMMARY.md` block 7** (§8.121–§8.131): does each statement restate a settled section, without adding a result?
5. **SEQ order** of §8.121–§8.131 and their index rows.
6. **Coverage against the window inventories** (SCOPE §2.3: C133, C134, C135, C136, C137): for each inventory item, covered / distorted / missing / justifiably excluded, with the home.
7. **Per-finding fields** (SCOPE §2.8): window, source, settlement or draft text, role and whether the tag is right.
8. **Concepts cited** in your sections: ID, status and meaning as in the copy's register.
9. **R2** with `--scope` on your sections: every candidate judged.
10. **R3** for each correction you propose; give each inbound line a disposition.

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
- Deliver it once, beginning "CONSOLIDATION S0453–S0477: REPORT C".
