# Consolidation S0528–S0570: reviewer H (commission)

*2026-11-30. Rulebook v1.4 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, `C3-TERMS-FOLLOWUP.tsv`, and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the sections in your commission cite.

## Tasks, in this order
1. **Carry item 2: `08.00-index.md` L141–154 against the six terms of `C3-TERMS-FOLLOWUP.tsv`.** Generate the list on the copy (`python3 -I <copy>/tmp/tools/term_concordance.py C3-TERMS-FOLLOWUP.tsv --out <your scratch>/c3-followup.md`) and mark **every** listed use that falls in `chapter_08/08.00-index.md` L141–154 against the term's recorded definition (column 4): consistent · ambiguous · inconsistent · qualified; false positives named. Also judge the content of each of those fourteen index rows against the claim headings of the section it indexes: does the row restate the section, without adding or dropping a qualifier?
2. **Carry item 3, in part.**
   (a) Run the quote control on `08.132-…` to `08.143-…` of the copy (`python3 -I tmp/tools/corpus_quote_check.py <those files>`); report each quote not found, and judge each against its source (allowed list only). The control checks only quotes in the anchor form `"…" [Snnnn Lx]`; report how many quoted strings each section holds outside that form, and hand-check five per section against their sources.
   (b) Role tags in §8.132–§8.135 (W8; the criteria file named in REVIEWER-NOTE item 9): is each right by the criteria, in their order, one tag per object?
3. **Carry item 4: six notes recommended at S0453–S0477 and applied at S0503–S0527.** Their texts are below. For each: locate the passage in the copy by its words (the line numbers are those of S0453–S0477); does the applied wording carry the note's point, and is it right against the settled book in the copy? Verdict: right / restate (give the text) / remove.
   - **T01** (§8.94 L51; §8.129 L34): "add 'for Req's core (Th1's scope)'" to "sufficient state".
   - **T06** (§8.130 L82, L48; THEORY-MAP L304): "the line widens decision policy from 'thresholds on estimated quantities' to loss functions and selection rules. Note: '(widened here from §8.126 C2's thresholds to objectives and selection rules over estimates)'."
   - **T07** (§8.124 L86; §8.130 L62): "a reliability relation over environment is an assessment *of* the producer (§8.119 C2), not the producer's own method" (applied at S0503–S0527 as "no change"; say whether that stands).
   - **T10** (§8.128 L107; §8.130 L116): "these call a read-side filter outside D 'discarding for a purpose'. §8.122 C1 maps that practice to a withdrawal in form, inside D. Note: 'a projection outside D; the sources' discarding for a purpose, which §8.122 C1 maps in form to a withdrawal, here records nothing.'"
   - **"security"** (§8.126 L66, L74): "'security' thresholds counted as decision policy. The section's own record line (L69) gives Security(D) = true, a boolean beside Constitution(D). The split is not explained, and the index, summary and map rows drop 'security'."
   - **"warrant"** (THEORY-MAP, the display fork's home, L505 at S0453–S0477, later L509–510): "'Warrant' covers the adopter's reason (T9-20: 'an adoption cites its warrant') and the producer's premises, context and method behind an evidence entry (§8.112 C2; §8.118 C1 (a)) … Recommendation: one sentence stating the sense at the fork's home."
4. **Carry item 10: §9.23's title against its body.** The title of `chapter_09/09.23-…` states A_T's members independent; the body records origin's independence as open under reading (b) (T9-26). Check the title, `09.00-index.md` row 9.23, `SUMMARIES/09.SUMMARY.md` block 4 (§9.23's line), the THEORY-MAP line on theory turn 3, and CON-0276's meaning in the register: does each state what the body states? Give the text for each that does not.
5. **R3** for each correction you propose; give each inbound line a disposition.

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
- Tables: item 2 (file:line · term · judgement; index row · verdict · text); item 3 (a) (section · quote · found or not · verdict; anchored and other counts), (b) (section · object · tag · right or not); item 4 (note · location in the copy · verdict · text); item 10 (place · verdict · text)
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0528–S0570: REPORT H".
