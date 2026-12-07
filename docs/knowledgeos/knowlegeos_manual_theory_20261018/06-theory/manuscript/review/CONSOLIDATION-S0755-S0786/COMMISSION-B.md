# Consolidation S0755–S0786: reviewer B (commission)

*2026-12-07. Rulebook v1.7 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Rules in force: `03-methodology/RULEBOOK-v1.7.md`.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, `QUALIFIER-PART-A.txt` (after your Part B hand check; REVIEWER-NOTE item 10), and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Ch. 1 `01.13-authority-as-a-recorded-reference.md`, `01.14-state-is-not-authority-roles.md`, `01.15-the-pks-concept-vocabulary-tested.md`, `01.16-consistency-boundaries-time-and-reproducibility.md` and `01.17-who-may-reject-who-may.md`; `01.99-change-log.md` and `chapter_01/TODO.md` in full** (about 1,240 lines; SCOPE §2.7), read in full, section by section: each claim against its cited source lines (allowed list only; SCOPE §2.4: a claim resting only on a background document under `docs/knowledge_tranfer/` is reported as not checked against its source and is checked against the book), against the Principal's decisions the section records, and against the book's later settled results (Ch. 2 to Ch. 10 in the copy, where a claim is now stale; Ch. 1's preamble: §1.13–§1.17 presuppose Ch. 2 §2.8, §2.9 and §2.11, each use with a pointer); its label (Src/Ind/Int/Ded/Hyp/Open); its homes; its role tag where it carries one (W8; the criteria file named in REVIEWER-NOTE item 9); the checks of REVIEWER-INSTRUCTIONS step 3, with the architecture view of the consolidation review for your sections (does the derivation run from the primitives through the laws to the results; are there isolated, circular or unsupported parts?). Defects of fact, attribution, label, derivation, scope, stale text, contradictions between sections.
2. **Concepts homed in your sections** (SCOPE §2.2): CON-0015, CON-0023, CON-0054, CON-0266 (§1.14); CON-0012, CON-0013, CON-0014 (§1.17): a verdict for each PROVISIONAL, a second, independent verdict for each VALIDATED, each INVALID checked as restated (not re-litigated). **CON-0033** (INVALID; first home Ch. 3 §3.5, second Ch. 1 §1.14.4): check its use at §1.14.4 only, and keep it apart from an observation's projection (REVIEWER-NOTE item 11, homonyms). **CON-0012** (decision-readiness, provisional) is cited by §8.197 C4 and §8.199 C1 in this span: does its home at §1.17.1 still say what those citations take from it? Check every other concept your sections cite for correct use, against its register row in the copy.
3. **Coverage:** your sections were last reviewed in full at the consolidation S0571–S0596; no window inventory covers them. Check every pointer from your sections to other chapters, and every row of `chapter_01/TODO.md` and of `01.99-change-log.md`, against the copy: each TODO row still open, resolved elsewhere (where), or stale; each change-log row consistent with the section it names. Report any unhomed entry with its state (homed, out of scope, open question, still open).
4. **SEQ order** of §1.13–§1.17, and of Ch. 1 as a whole with its index: does each section use only what earlier sections, the index, the preamble or the pointers it names introduce?
5. **Carry item 13 (N-2):** list, one line each and not as findings, the lines of your sections that carry three or more consolidation markers; a line whose markers obscure its claim is a finding.
- **Qualifier check (REVIEWER-NOTE item 10):** Part B by hand first, claim by claim, with every index row and theory-map line of your sections that restates a qualified claim, and the lines you checked; then a disposition for each flag of `QUALIFIER-PART-A.txt` that falls in your sections (*confirmed* / *false alarm*, with the reason), and which of your hand-found drops the tool also flagged. Say which of your files the tool parsed (carry item 2: it reads only "**Cn." headers).
- **Checklist (REVIEWER-NOTE item 11)** on every claim: an existing settled home missed or its qualification dropped; a divergence in method missed; "no counterpart in D" turned into an agreement or a divergence; a carried qualifier dropped; a homonym read as agreement or divergence; an inclusion of components read as one of items; the ideal state and its knowledge confused; an evidence class or a kind of empty answer confused; a [Ded] missing a premise, dropping its reading, or concluding beyond its steps; a source's own grade raised; a restatement or copy dropping a modal, a condition or a scope; a "What does not hold" entry stronger than its claim; lineage stated beyond its evidence or placed outside its bullet; an adviser's argument, an analogy, or the Principal's words inside a source, given the standing of an act or a result; anchors and quotations.
- **R2** with `--scope` on your sections: every candidate judged.
- **R3** for each correction you propose, one claim per argument; give each inbound line a disposition.
- **Each finding** gets its **found under** and its **class** (REVIEWER-NOTE item 12); a reconstruction miss and a perspective claim are named as such.

Nothing outside your sections is in scope; note out-of-scope observations as one line each. If you cannot cover something, say so rather than skimming it.

## Additional rules (the Principal, 2026-11-02 and 2026-11-03; beyond the fixed template)
- **Rules in force:** `03-methodology/RULEBOOK-v1.7.md`; the decision record wins where they differ (REVIEWER-NOTE item 2).
- **Files you may copy to scratch:** none. Run every tool directly on the frozen copy with `--root <copy>`; write tool outputs only to your own scratch directory, named in your dispatch.
- **No globs:** every search, listing or read names its files one by one by full path; no wildcard (`*`, `?`, `[...]`), no recursive search (`grep -r`, `find`), and no directory listing over corpus or book folders. No `cd`; no path, value or command output held in or built from a shell variable or a loop variable (REVIEWER-NOTE item 13). A file you may not open, you may not search either.
- **The allowed list** is `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`. Locate sources only through it.

## Starting-context disclosure (D-T1, the Principal)
Open your report with a disclosure of your starting context: the instruction files you were given (for example CLAUDE.md files), the repository state shown to you (git status), any recent commit subjects shown, and any other system prompt or injected text. For each, state whether you used it, and if so where. It changes nothing else in this brief.

## Rules (the Principal)
- A finding is not resolved because code or its checks pass. State what the evidence establishes and what remains unproven.
- Keep verified facts, reported results, interpretations and recommendations apart.
- Edit nothing in the repository. No corpus or book text to any outside service. Do not reproduce any private person's name or any outside author's name; persons named as people in the sources are referred to by role.

## Report
- Tables: findings (ID · section · finding · severity: critical / high / normal · found under · class: missed home / home misapplied or source narrowed / dropped qualifier / overstated lineage / other · evidence · correction · R3 lines · resolved when); concept verdicts (CON · status · verdict · reason); concepts cited (CON · use correct / not · reason); coverage (pointer or TODO row or change-log row · status · home); N-2 lines (file:line · markers); qualifier check (flag · disposition · reason; hand-found drops the tool also flagged; files parsed / not); Part B (claim · body sentence, quoted · inside / outside; the restatement lines checked by hand); checklist (claim · item · evidence); R2 (word · judgement); coverage of sections (read in full / not)
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0755–S0786: REPORT B".
