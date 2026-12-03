# Window C195 (S0692, S0693, S0695, S0696, S0703): settlement verifier V1, window settlement (commission)

*2026-12-03. Rulebook v1.6 §6.5 control 2 (`03-methodology/RULEBOOK-v1.6.md`, in force since 2026-12-03T11:46:11Z). Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification** (L116–L120). Fixed form: `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` §7. Commissioned by the Governance Engineer, who confirms your access and evidence and does not verify. All paths are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`.*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professor and reviewer W1), and not a reviewer of the scope being settled (reviewer W1, window C195). You are a fresh session and have verified no other window. If any of these is not true, say so and stop. Disclose any outcome of this settlement that your starting context showed you (for example a commit subject), and say whether you used it.

## Files you may open: only these
1. **The change record:** `06-theory/manuscript/review/C195-S0692-S0703/SETTLEMENT.md` (§1–§8), and `SETTLEMENT-DIFF.txt` in the same folder.
2. **For each change-record row (E-01a to E-18a, N-1 to N-4, and the index and map edits I-1 to I-9, M-1 to M-7 that §4 names), its source passage and its home claim, whole:**
   - the sources named in the change record's "Read" column, located **only** through `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (open the path its row gives). Expected: S0692, S0693, S0695, S0696, S0703; another source (for example S0613, S0679, S0691, S0721) only if a row cites its lines;
   - the book sections, concept-register rows (`06-theory/CONCEPT-REGISTER.tsv`, the CON-IDs named) and TODO rows named in that column, each by its own path; find a section's filename through `06-theory/manuscript/chapter_08/08.00-index.md` (or the chapter's index) by fixed-string search;
   - the settled files as they now stand: `06-theory/manuscript/chapter_08/08.189-a-status-report-counted-with-its-copy-dimensions-that-change-without-the-world-a-coverage-percentage-that-needs-a-finite-relevant-set-and-conflict-kept-for-an-act.md` (whole), `06-theory/manuscript/chapter_08/08.00-index.md` (row 204), `06-theory/THEORY-MAP.md` (line 363), the settlement C195 row of `06-theory/manuscript/chapter_08/08.99-change-log.md`, any `chapter_08/TODO.md` row the record names, and `WINDOW-NOTES.md`, `W10-DEPENDENCY.md` in the C195 folder.
3. **The non-edit dispositions:** SETTLEMENT.md §3 (including the two partial acceptances, W1-03 (iii) and W1-13), with `REVIEW-REPORT-W1.md` and `CHECK-REPORT-SETTLEMENT.md`, both in the C195 folder.
4. **Every R3 location:** `R3-SETTLEMENT.txt` in the C195 folder (239 output lines; 223 location lines: 7 given as corrected, 216 as unaffected), and each file:line it lists, by its own path.

Never: `00-access/`; `02-FILES.jsonl`; any other review folder or any file in one (including C194 and C196); `STEP1-INVENTORY-W1.md` or the C195 briefs; any corpus file not reached through `CORPUS-ALLOWED.tsv`, and in particular S0689, S0690, S0701, S0702, S0705 (on no access list); git history of any kind. **No globs, no recursive search, no directory listing** over corpus or book folders: every read and search names its file. **A file you may not open, you may not search.** Edit nothing. No corpus text to any outside service. Persons by role, never by name.

## Task
- **Each change-record row:** **faithful** / **faithful in part** / **not faithful**, quoting the phrase you read, with a counter-evidence search (the terms or lines you searched, what you found) whose limit you state. Does it represent the source or home accurately and keep its qualifications, scope, labels, conditions and relationships? Read each passage **whole** (the paragraph or block, and every other passage of the same source the edit restates). Check also that each restatement of an edited claim (title, index row 204, map line 363, the change-log row, §1 of the record) carries the same wording and qualifiers as the claim.
- **Each non-edit disposition of §3:** **supported** / **not supported**, with the phrase you read.
- **Each R3 location:** read, or disposed of with a reason; check the record's account of 7 corrected and 216 unaffected.
- You judge **fidelity, never the finding**, and never severity. For any row not faithful, say plainly what would make it faithful.

## Report
Begin "C195 V1 SETTLEMENT VERIFIER REPORT". Open with your starting context and whether you used any of it.
- **Edits table:** row · source or home read · judgement · phrase · counter-evidence search · reason.
- **Dispositions table:** item · judgement · phrase · reason.
- **R3:** a line per location group, with its disposition.
- **Summary:** counts.
- End with **every file you opened and every search you ran**. Deliver it once, as text; the Governance Engineer saves it verbatim as `VERIFIER-REPORT-V1.md` with its sha256.
