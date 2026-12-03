# Window C194 (S0685–S0688, S0691): settlement verifier V1, window settlement (commission)

*2026-12-03. Rulebook v1.6 §6.5 control 2 (`03-methodology/RULEBOOK-v1.6.md`, in force since 2026-12-03T11:46:11Z). Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification** (L116–L120). Fixed form: `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` §7. Commissioned by the Governance Engineer, who confirms your access and evidence and does not verify. All paths below are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`.*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professor and reviewer W1), and not a reviewer of the scope being settled (reviewer W1, window C194). You are a fresh session. If any of these is not true, say so and stop.

## Files you may open: only these
1. **The change record:** `06-theory/manuscript/review/C194-S0685-S0691/SETTLEMENT.md` (§1–§8), and its before/after `SETTLEMENT-DIFF.txt` in the same folder.
2. **For each edit E-01 to E-24, its source passage and its home claim, whole:**
   - the sources named in the change record's "Read" column, located **only** through `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (one row per source; open the path that row gives). Expected: S0685, S0686, S0687, S0688, S0691; another source only if an edit's "Read" column cites its lines;
   - the book sections, concept-register rows (`06-theory/CONCEPT-REGISTER.tsv`, the CON-IDs named) and TODO rows named in that column, each by its own path;
   - the settled files as they now stand: `06-theory/manuscript/chapter_08/08.188-an-ideal-state-as-a-reference-for-comparison-an-infinite-ideal-under-three-readings-and-an-unknown-dimension-kept-from-an-unknown-value.md`, `06-theory/manuscript/chapter_08/08.00-index.md` (row 203), `06-theory/THEORY-MAP.md` (line 362), `06-theory/manuscript/chapter_08/TODO.md` (row T8-12), and `WINDOW-NOTES.md`, `W10-DEPENDENCY.md` in the C194 folder.
3. **The non-edit dispositions:** SETTLEMENT.md §3, with `REVIEW-REPORT-W1.md` (the findings and the reviewer's notes the dispositions answer) and `CHECK-REPORT-SETTLEMENT.md`, both in the C194 folder.
4. **Every R3 location:** `R3-SETTLEMENT.txt` in the C194 folder (144 output lines: 4 claim headers, 12 sub-headers, 128 location lines), and each file:line it lists, by its own path.

Never: `00-access/`; `02-FILES.jsonl`; any other review folder or any file in one; `STEP1-INVENTORY-W1.md` or the briefs of C194; any corpus file not reached through `CORPUS-ALLOWED.tsv` for a source an edit cites; git history (`git log`, `git show`, `git diff`, `git blame`, or anything that reads earlier versions). **No globs, no recursive search, no directory listing** over corpus or book folders: every read and search names its file. **A file you may not open, you may not search.** Edit nothing. No corpus text to any outside service. Persons by role, never by name.

## Task
- **Each edit E-01 to E-24:** **faithful** / **faithful in part** / **not faithful**, quoting the phrase you read, with a counter-evidence search (the terms or lines you searched, what you found) whose limit you state. Does it represent the source or home accurately and keep its qualifications, scope, labels, conditions and relationships? Read the passage **whole** (the paragraph or block, and every other passage of the same source the edit restates), not only the cited lines.
- **Each non-edit disposition of §3:** **supported** / **not supported**, with the phrase you read.
- **Each R3 location:** read, or disposed of with a reason. In particular check the record's own account: the 10 location lines given as *corrected* (TODO L22 ×4, THEORY-MAP L362 ×4 including the concept hits, index L203 ×2) and the 118 given as *unaffected* (each cites CON-0080, CON-0156, CON-0214 or CON-0083 at or for its own home and does not cite §8.188 or C194).
- You judge **fidelity, never the finding**, and never the severity.

## Report
Begin "C194 V1 SETTLEMENT VERIFIER REPORT". Open with your starting context (instruction files, repository state, commit subjects or other text shown to you) and whether you used any of it.
- **Edits table:** edit · source or home read · judgement · phrase · counter-evidence search · reason.
- **Dispositions table:** item · judgement · phrase · reason.
- **R3:** a line per location group, with its disposition.
- **Summary:** counts of faithful / faithful in part / not faithful, and of supported / not supported.
- End with **every file you opened and every search you ran**. Deliver it once, as text; the Governance Engineer saves it verbatim as `VERIFIER-REPORT-V1.md` with its sha256.
