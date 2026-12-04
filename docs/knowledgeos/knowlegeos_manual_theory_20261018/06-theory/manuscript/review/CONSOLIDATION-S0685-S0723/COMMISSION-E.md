# Consolidation S0685–S0723: reviewer E (commission)

*2026-12-04. Rulebook v1.6 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Rules in force: `03-methodology/RULEBOOK-v1.6.md`.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, `QUALIFIER-PART-A.txt`, and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Ch. 9 `09.19-…` to `09.23-…` (five sections), with their rows in `09.00-index.md`; `09.99-change-log.md` and `TODO.md` in full** (about 1,230 lines) (SCOPE §2.7), read in full, section by section: each claim against its cited source lines (allowed list only; SCOPE §2.4), against the Principal's decisions the section records, and against the book's later settled results (Ch. 10, and Ch. 8 where it settles a result your sections use, among them the uses of §9.19.8 and §9.20 in §8.188–§8.194, in the copy, where a claim is now stale); its label (Src/Int/Ded/Hyp); its homes; its role tag (W8; the criteria file named in REVIEWER-NOTE item 9); the checks of REVIEWER-INSTRUCTIONS step 3, with the architecture view of the consolidation review for your sections (does the derivation run from the primitives through the laws to the results; are there isolated, circular or unsupported parts?). Defects of fact, attribution, label, derivation, scope, stale text, contradictions between sections.
2. **Concepts homed in your sections** (SCOPE §2.2, §9.19–§9.23): a verdict for each PROVISIONAL, a second, independent verdict for each VALIDATED, each INVALID checked as restated (not re-litigated), and the register's role column checked for each; check every other concept your sections cite for correct use, against its register row in the copy.
3. **Coverage:** your sections were last reviewed in full at the consolidation S0503–S0527; no window inventory covers them. Check every pointer from your sections to other chapters, and every row of Ch. 9's `TODO.md` that your sections name, against the copy: still open, resolved elsewhere (where), or stale. Read **every row** of `TODO.md` and of `09.99-change-log.md` against the copy: each TODO row still open, resolved elsewhere (where), or stale; each change-log row consistent with the section it names. Report any unhomed entry with its state (homed, out of scope, open question, still open).
4. **Chapter summary** (K3; SCOPE §2.1): **`SUMMARIES/09.SUMMARY.md` L33–45 (block 3, the lines for §9.19–§9.20; block 4; the open list)**: each line against the settled sections it cites. Defects: a claim no section makes, a wrong section number or label, a result stated more strongly or more widely than its section, a settled change missing. The section wins; a summary is never evidence.
5. **SEQ order** of §9.19–§9.23.
- **Qualifier check (REVIEWER-NOTE item 10):** Part B by hand first, claim by claim, with every index row, theory-map line and summary line of your sections that restates a qualified claim, and the lines you checked; then a disposition for each flag of `QUALIFIER-PART-A.txt` that falls in your sections (*confirmed* / *false alarm*, with the reason), and which of your hand-found drops the tool also flagged.
- **Checklist (REVIEWER-NOTE item 11)** on every claim: an existing settled home missed or its qualification dropped; a divergence in method missed; a carried qualifier dropped; a homonym read as agreement or divergence; an evidence class or a kind of empty answer confused; a [Ded] missing a premise, dropping its reading, or concluding beyond its steps; a source's own grade raised; a restatement dropping a modal or a scope; a "What does not hold" entry stronger than its claim; lineage stated beyond its evidence or placed outside its bullet; an adviser's argument, or the Principal's words inside a source, given the standing of an act; anchors and quotations.
- **R2** with `--scope` on your sections: every candidate judged.
- **R3** for each correction you propose, one claim per argument; give each inbound line a disposition.
- **Each finding** gets its **found under** and its **class** (REVIEWER-NOTE item 12); a reconstruction miss and a perspective claim are named as such.

Nothing outside your sections is in scope; note out-of-scope observations as one line each. If you cannot cover something, say so rather than skimming it.

## Additional rules (the Principal, 2026-11-02 and 2026-11-03; beyond the fixed template)
- **Rules in force:** `03-methodology/RULEBOOK-v1.6.md`; the decision record wins where they differ (REVIEWER-NOTE item 2).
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
- Tables: findings (ID · section · finding · severity: critical / high / normal · found under · class: missed home / home misapplied or source narrowed / dropped qualifier / overstated lineage / other · evidence · correction · R3 lines · resolved when); concept verdicts (CON · verdict · reason · scope · role); coverage (pointer or TODO row · status · home); summary statements (line · restates / adds / drops a qualifier); qualifier check (flag · disposition · reason; hand-found drops the tool also flagged); Part B (claim · body sentence, quoted · inside / outside; the restatement lines checked by hand); checklist (claim · item · evidence); R2 (word · judgement); coverage of sections (read in full / not)
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0685–S0723: REPORT E".
