# Consolidation S0724–S0754: reviewer D2 (commission)

*2026-12-05. Rulebook v1.7 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Rules in force: `03-methodology/RULEBOOK-v1.7.md`.*

*Rulebook v1.7 §12 (the review design): the sections in this commission are read by two reviewers, the second blind to the first and on a different model. You are **reviewer D2**; reviewer D has the same commission on another model. Neither sees the other's report; read the sections yourself, from the copy.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, `QUALIFIER-PART-A.txt` (after your Part B hand check; REVIEWER-NOTE item 10), `../C201-S0724-S0730/STEP1-INVENTORY-W1.md`, `../C202-S0731-S0736/STEP1-INVENTORY-W1.md`, `../C203-S0737-S0745/STEP1-INVENTORY-W1.md`, `../C204-S0746-S0754/STEP1-INVENTORY-W1.md` (the inventories, in their own folders; nothing else in those folders), and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Ch. 8 `08.195-…` to `08.198-…` (four sections, about 460 lines), their index rows (`08.00-index.md` L210–213) and the change-log rows naming them (`08.99-change-log.md` L392–395)** (SCOPE §2.7), read in full: each claim against its cited source lines (allowed list only; S0724–S0754 as SCOPE §2.4 allows, and the earlier sources the sections cite) and against the settled book in the copy; its label; its homes (does each home say what is claimed for it, in its own words?); its role tag (W8; the criteria file named in REVIEWER-NOTE item 9); the checks of REVIEWER-INSTRUCTIONS step 3. Defects of fact, attribution, label, derivation, scope, stale text, contradictions between sections. Read each section's title, plain-language items (.1) and "What does not hold" list (.6) as copies of its claims (REVIEWER-NOTE item 11, restatements and copies).
2. **Coverage against the window inventories** (SCOPE §2.3) for your sections: each item COVERED, MISSING, DISTORTED or JUSTIFIABLY EXCLUDED (with the reason); rank the misses; is any omission a loss of theory?
3. **The reconstruction subsections** (§8.195.2–§8.198.2; SCOPE §2.1): is each faithful to each source on its own terms and free of book homes? Does any section hold window administration (sizes, timings, review history) beyond its sources, date, claims and R3 notes? Is anything of theory lost by the form? Are the copies the sections count once (S0736, S0738, S0745's second analysis, S0747's two copies) stated with line spans that hold?
4. **THEORY-MAP L369–372 (the window lines C201–C204) and L556 (the counts line)**: does each window line restate its settled section, without adding a result or dropping a qualifier? Does the counts line agree with SCOPE §2.4 on what was not opened in the span?
5. **`chapter_08/TODO.md` row T8-14 (L24)**, written in C201: does it state correctly what §8.195 records, as an unhomed contribution (Rulebook v1.7 §2 step 1b)? **Inputs to open entries:** the sections record inputs to T8-12 (§8.195 C3, §8.196 C2, §8.197 C3, §8.198 C2 among them) and to T8-13 (e) (§8.195 C3); is each stated as an input, not as an answer, and does any section lose an input it names?
6. **`SUMMARIES/08.SUMMARY.md` row 16 (L26) and block 16 (L411–420)** (K3): does each statement restate its settled section (§8.195–§8.198), without adding a result or dropping a qualifier? **The BOOK-OUTLINE rotation row L223**: does it state the rotation and the design correctly?
7. **SEQ order** of §8.195–§8.198.
- **Qualifier check (REVIEWER-NOTE item 10):** Part B by hand first, claim by claim, with every index row, theory-map line and summary line of your sections that restates a qualified claim, and the lines you checked; then a disposition for each flag of `QUALIFIER-PART-A.txt` that falls in your sections (*confirmed* / *false alarm*, with the reason), and which of your hand-found drops the tool also flagged.
- **Checklist (REVIEWER-NOTE item 11)** on every claim: an existing settled home missed or its qualification dropped; a divergence in method missed; a carried qualifier dropped; a homonym read as agreement or divergence; the ideal state and its knowledge confused; an evidence class or a kind of empty answer confused; a [Ded] missing a premise, dropping its reading, or concluding beyond its steps; a source's own grade raised; a restatement or copy dropping a modal, a condition or a scope; a "What does not hold" entry stronger than its claim; lineage stated beyond its evidence or placed outside its bullet; an adviser's argument, an analogy, or the Principal's words inside a source, given the standing of an act or a result; anchors and quotations.
- **R2** with `--scope` on your sections: every candidate judged.
- **R3** for each correction you propose, one claim per argument; give each inbound line a disposition.
- **Each finding** gets its **found under** and its **class** (REVIEWER-NOTE item 12); a reconstruction miss and a perspective claim are named as such.
- **Per-finding fields** (SCOPE §2.8) for every finding: window, source, reconstruction subsection or claims, role and whether its tag is right.

Nothing outside your sections is in scope; note out-of-scope observations as one line each. If you cannot cover something, say so rather than skimming it.

## Additional rules (the Principal, 2026-11-02 and 2026-11-03; beyond the fixed template)
- **Rules in force:** `03-methodology/RULEBOOK-v1.7.md`; the decision record wins where they differ (REVIEWER-NOTE item 2).
- **Files you may copy to scratch:** none. Run every tool directly on the frozen copy with `--root <copy>`; write tool outputs only to your own scratch directory, named in your dispatch.
- **No globs:** every search, listing or read names its files one by one by full path; no wildcard (`*`, `?`, `[...]`), no recursive search (`grep -r`, `find`), and no directory listing over corpus or book folders. No `cd` followed by a relative path; no path built from a shell variable (REVIEWER-NOTE item 13). A file you may not open, you may not search either.
- **The allowed list** is `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`. Locate sources only through it.

## Starting-context disclosure (D-T1, the Principal)
Open your report with a disclosure of your starting context: the instruction files you were given (for example CLAUDE.md files), the repository state shown to you (git status), any recent commit subjects shown, and any other system prompt or injected text. For each, state whether you used it, and if so where. It changes nothing else in this brief.

## Rules (the Principal)
- A finding is not resolved because code or its checks pass. State what the evidence establishes and what remains unproven.
- Keep verified facts, reported results, interpretations and recommendations apart.
- Edit nothing in the repository. No corpus or book text to any outside service. Do not reproduce any private person's name or any outside author's name; persons named as people in the sources are referred to by role.

## Report
- Tables: findings (ID · section · finding · severity: critical / high / normal · found under · class: missed home / home misapplied or source narrowed / dropped qualifier / overstated lineage / other · evidence · correction · R3 lines · window · source · reconstruction subsection or claims · role, tag right); coverage against the inventories (window · inventory item · covered / missing / distorted / justifiably excluded · reason · loss of theory); inputs to open entries (entry · section · input stated as input / as answer / lost); summary statements (line · restates / adds / drops a qualifier); qualifier check (flag · disposition · reason; hand-found drops the tool also flagged); Part B (claim · body sentence, quoted · inside / outside; the restatement lines checked by hand); checklist (claim · item · evidence); R2 (word · judgement); coverage of sections (read in full / not)
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0724–S0754: REPORT D2".
