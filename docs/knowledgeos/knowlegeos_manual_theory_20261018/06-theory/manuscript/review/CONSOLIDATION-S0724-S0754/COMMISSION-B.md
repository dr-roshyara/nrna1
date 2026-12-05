# Consolidation S0724–S0754: reviewer B (commission)

*2026-12-05. Rulebook v1.7 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Rules in force: `03-methodology/RULEBOOK-v1.7.md`.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, `QUALIFIER-PART-A.txt` (after your Part B hand check; REVIEWER-NOTE item 10), and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Ch. 10 `10.04-context-map.md` and `10.05-published-language.md`, with their rows in `10.00-index.md`** (about 545 lines) (SCOPE §2.7), read in full, section by section: each claim against its cited source lines (allowed list only; SCOPE §2.4), against the Principal's decisions the section records, and against the book's settled results (Ch. 9, §10.01–§10.03, and Ch. 8 where it settles a result your sections use, in the copy, where a claim is now stale); its label (Src/Int/Ded/Hyp); its homes; its role tag (W8; the criteria file named in REVIEWER-NOTE item 9); the checks of REVIEWER-INSTRUCTIONS step 3, with the architecture view of the consolidation review for your sections (does the derivation run from the primitives through the laws to the results; are there isolated, circular or unsupported parts?). Defects of fact, attribution, label, derivation, scope, stale text, contradictions between sections.
2. **Concepts** (SCOPE §2.2): none is homed in Ch. 10; check every concept your sections cite for correct use, against its register row in the copy. **Role dependent:** CON-0147's role names §10.4 L21 as its dependent; does the line still depend on the concept as the role column says? **Carry item 8:** `10.05` L306 and L311 state "CON-0261 … PROVISIONAL"; check each against CON-0261's register row in the copy and against §9.17 in the copy: does the line hold, or is it stale?
3. **Coverage:** your sections were last reviewed in full at the consolidation S0528–S0570; no window inventory covers them. Check every pointer from your sections to other chapters, and every row of Ch. 10's `TODO.md` that your sections name, against the copy: still open, resolved elsewhere (where), or stale.
4. **Chapter summary** (K3; SCOPE §2.1): **`SUMMARIES/10.SUMMARY.md` in full** (48 lines): each line against the settled sections it cites (all of Ch. 10; for §10.01–§10.03 read the cited lines in the copy). Defects: a claim no section makes, a wrong section number or label, a result stated more strongly or more widely than its section, a settled change missing. The section wins; a summary is never evidence.
5. **SEQ order** of §10.04–§10.05, and of the chapter as a whole (does any section of Ch. 10 use, before its introduction, what a later section introduces?).
- **Qualifier check (REVIEWER-NOTE item 10):** Part B by hand first, claim by claim, with every index row, theory-map line and summary line of your sections that restates a qualified claim, and the lines you checked; then a disposition for each flag of `QUALIFIER-PART-A.txt` that falls in your sections (*confirmed* / *false alarm*, with the reason), and which of your hand-found drops the tool also flagged.
- **Checklist (REVIEWER-NOTE item 11)** on every claim: an existing settled home missed or its qualification dropped; a divergence in method missed; a carried qualifier dropped; a homonym read as agreement or divergence; the ideal state and its knowledge confused; an evidence class or a kind of empty answer confused; a [Ded] missing a premise, dropping its reading, or concluding beyond its steps; a source's own grade raised; a restatement or copy dropping a modal, a condition or a scope; a "What does not hold" entry stronger than its claim; lineage stated beyond its evidence or placed outside its bullet; an adviser's argument, an analogy, or the Principal's words inside a source, given the standing of an act or a result; anchors and quotations.
- **R2** with `--scope` on your sections: every candidate judged.
- **R3** for each correction you propose, one claim per argument; give each inbound line a disposition.
- **Each finding** gets its **found under** and its **class** (REVIEWER-NOTE item 12); a reconstruction miss and a perspective claim are named as such.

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
- Tables: findings (ID · section · finding · severity: critical / high / normal · found under · class: missed home / home misapplied or source narrowed / dropped qualifier / overstated lineage / other · evidence · correction · R3 lines · resolved when); concepts cited (CON · use correct / not · reason); role dependent and carry item 8 (CON or line · holds / stale · reason); coverage (pointer or TODO row · status · home); summary statements (line · restates / adds / drops a qualifier); qualifier check (flag · disposition · reason; hand-found drops the tool also flagged); Part B (claim · body sentence, quoted · inside / outside; the restatement lines checked by hand); checklist (claim · item · evidence); R2 (word · judgement); coverage of sections (read in full / not)
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0724–S0754: REPORT B".
