# Consolidation S0755–S0786: reviewer S (commission; supplementary read)

*2026-12-07. Rulebook v1.7 §12. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` (consolidation review). Rules in force: `03-methodology/RULEBOOK-v1.7.md`. This read follows the Principal's decision of 2026-12-07 ("Supplementary read"). Three rows of `C3-TERMS.tsv` (T09, T16, T17) each lacked one tab, so that one form in each row was never searched. The rows were repaired in a separate commit, and you read the uses of those three forms only.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, `C3-TERMS.tsv` (the repaired list), and this file. Open no other file in this folder, and nothing in `00-access/`. Other reviewers' reports are not given to you, so that your verdicts are independent. The locations below are all you need from them.

## The object
The frozen copy `BOOK-UNDER-REVIEW/` only. You may read any part of the copy that the lines in your commission cite.

## Your forms (three only)
| Term | Form (case-insensitive) | Definition home |
|---|---|---|
| T09 preserved history; supersession | `\bpreserved history\b` | column 4 of row T09 |
| T16 projection (observation; CON-0033) | `\ba projection of\b` | column 4 of row T16; CON-0033's projection is a homonym to be kept apart |
| T17 acceptance / standing by an act | `\bnothing but an act confers\b` | column 4 of row T17 |

The other forms of these rows, and all other terms, were read by other reviewers. They are not in your scope.

## Tasks, in this order
1. **Generate the concordance on the copy:** `python3 -I <copy>/tmp/tools/term_concordance.py C3-TERMS.tsv --out <your scratch>/c3-list.md`. The copy's tool searches the copy and reads the copy's `tmp/tools/book_synonyms.tsv`. If the copy does not hold the tool, say so and stop; do not run the lane's tool, which searches the working book. From the output, take the lines under T09, T16 and T17 whose text matches one of your three forms. Do this by fixed-string search on the output file in your scratch directory (`grep -n -i -F "preserved history"`, `"a projection of"`, `"nothing but an act confers"`). Report the count for each form. A line that also matches another form of its row is still yours if it matches one of your three forms.
2. **Every use, judged.** For each of your hits, read it in its context in the copy and mark it against the term's recorded definition (column 4): **consistent** · **ambiguous** · **inconsistent** · **qualified** (the use states its own sense and that sense is coherent). For inconsistent uses, propose a correction and give the note text. Report false positives (a form that matches another word or sense). For example, "a projection of" may mean something other than an observation's projection or CON-0033's. **Do not sample:** judge every hit; if you cannot, stop at a form boundary and list the hits not judged.
3. **Homonyms and senses recorded as such:** where a section records "projection" as a homonym (an observation's coordinate projection against CON-0033's projection, INVALID), or fixes the sense of "acceptance" (a grade or a status against acceptance by an act, Ch. 1 §1.6), check that the use follows the recorded sense. A use that follows its section's recorded sense is **qualified**.
4. **Qualifier step, adapted (REVIEWER-NOTE item 10, Part B):** where a hit restates a claim whose header carries a restrictive qualifier or a stated reading, mark whether the restatement keeps it (*inside* / *outside*). Examples of such qualifiers: "in direction", "in form", "for identity and D's fields", "under the reading of a state as values on dimensions", "given A1, stipulated", "recognized". "Outside" is a finding. The Part A flags belong to the section reviewers; you are not given them.
5. **Checklist (REVIEWER-NOTE item 11):** for every hit, note any of the following:
   - a homonym read as agreement or divergence;
   - a carried qualifier dropped;
   - acceptance or a status stated as conferring standing without an act;
   - A1 stated without its reading;
   - a result stated without the premise or reading it holds under.
6. **Locations listed earlier as missed by the list.** Earlier readers found the uses below with `book_search.py`, which searches chapter sections, the register and the map only. For each location, say which of your hits it is, or that it is not among them, and why. Then list any of your hits that are not on this list.
   - "preserved history": §8.144 L46, L63, L86; §8.161 L37; §8.171 L20, L33; §8.185 L58.
   - "a projection of": 08.99 L422; 08.153 L38; 08.181 L20, L23; 08.22 L125; 08.62 L12; 08.131 L51; 08.159 L37; 08.194 L21, L54; 08.196 L20; plus one line in 08.133 and one in §8.153.2 of 08.153, whose line numbers were not recorded.
   - "nothing but an act confers": 01.00 L44; 01.06 L1; 08.107 L50.
7. **R3** for each correction you propose, one claim per argument.
8. **Each finding** gets its **found under** and its **class** (REVIEWER-NOTE item 12).

Nothing outside your three forms is in scope; note out-of-scope observations as one line each. If you cannot cover something, say so rather than skimming it.

## Additional rules (the Principal, 2026-11-02 and 2026-11-03; beyond the fixed template)
- **Rules in force:** `03-methodology/RULEBOOK-v1.7.md`; the decision record wins where they differ (REVIEWER-NOTE item 2).
- **Files you may copy to scratch:** none. Run every tool directly on the frozen copy with `--root <copy>`; write tool outputs only to your own scratch directory, named in your dispatch.
- **No globs:** every search, listing or read names its files one by one by full path.
  - No wildcard (`*`, `?`, `[...]`), no recursive search (`grep -r`, `find`), and no directory listing over corpus or book folders.
  - No `cd`; no loops, even empty ones; no path, value or command output held in or built from a shell variable or a loop variable.
  - Find filenames by fixed-string search (`grep -F`), never by a regex (REVIEWER-NOTE item 13).
  - A file you may not open, you may not search either.
- **The allowed list** is `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`. Locate sources only through it.

## Starting-context disclosure (D-T1, the Principal)
Open your report with a disclosure of your starting context. Cover the instruction files you were given (for example CLAUDE.md files), the repository state shown to you (git status), any recent commit subjects shown, and any other system prompt or injected text. For each, state whether you used it, and if so where. It changes nothing else in this brief.

## Rules (the Principal)
- A finding is not resolved because code or its checks pass. State what the evidence establishes and what remains unproven.
- Keep verified facts, reported results, interpretations and recommendations apart.
- Edit nothing in the repository. No corpus or book text to any outside service. Do not reproduce any private person's name or any outside author's name; persons named as people in the sources are referred to by role.

## Report
- Tables:
  - concordance: form · hits · judged · consistent / ambiguous / inconsistent / qualified · false positives;
  - inconsistent uses: file:line · form · correction · note text · found under · class · R3 lines;
  - qualifier restatements: file:line · claim · inside / outside;
  - the locations of task 6: location · your hit, or not a hit and why;
  - drift outside your forms.
- A summary of at most 15 lines, and one line on process independence.
- End with every file you opened and every command and search you ran (REVIEWER-NOTE item 8).
- Deliver it once, beginning "CONSOLIDATION S0755–S0786: REPORT S".
