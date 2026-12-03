# Window C197 (S0707–S0711): settlement verifier V1, window settlement (commission)

*2026-12-03. Rulebook v1.6 §6.5 control 2 (`03-methodology/RULEBOOK-v1.6.md`, in force since 2026-12-03T11:46:11Z). Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification** (L116–L120). Fixed form: `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` §7. Commissioned by the Governance Engineer, who confirms your access and evidence and does not verify; the GE's mechanical scope check (`03-methodology/checks/check_c197_settlement_scope.py`, S1–S5) passed before this commission. All paths are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`.*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professor and reviewer W1), and not a reviewer of the scope being settled (reviewer W1, window C197). You are a fresh session and have verified no other window. If any of these is not true, say so and stop. Disclose any outcome of this settlement that your starting context showed you (for example a commit subject), and say whether you used it.

## Files you may open: only these
1. **The change record:** `06-theory/manuscript/review/C197-S0707-S0711/SETTLEMENT.md` (§1–§8), and `SETTLEMENT-DIFF.txt` in the same folder.
2. **For each change-record row (E-01a to E-18, the index edits I-1 to I-13, the map edits M-1 to M-8, and N-1 to N-3), its source passage and its home claim, whole:**
   - the sources named in the change record's "Read" column, located **only** through `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (open the path its row gives): S0707, S0708, S0709, S0710 and S0711; another source (for example S0293, S0310, S0367, S0562, S0645, S0653, S0670) only where a row or a home cites its lines, and only if `CORPUS-ALLOWED.tsv` lists it;
   - the book sections, concept-register rows (`06-theory/CONCEPT-REGISTER.tsv`, the CON-IDs named) and TODO rows named in that column, each by its own path; find a section's filename through the chapter's index (`06-theory/manuscript/chapter_08/08.00-index.md`, `chapter_01/01.00-index.md`, `chapter_02/02.00-index.md`, `chapter_05/05.00-index.md`, `chapter_09/09.00-index.md`) by fixed-string search;
   - the settled files as they now stand: `06-theory/manuscript/chapter_08/08.191-a-correct-determination-not-yet-knowledge-legitimation-by-act-a-sentence-an-expression-not-a-dimension-and-parsing-not-validation.md` (whole); `06-theory/manuscript/chapter_08/08.00-index.md`, the row beginning "| 8.191 |"; `06-theory/THEORY-MAP.md`, the line beginning "- **Window C197**", and line 141 (for N-1); `06-theory/manuscript/chapter_08/08.99-change-log.md`, the rows containing "C197"; `06-theory/manuscript/chapter_09/TODO.md`, the F22 row (for N-1); and `W10-DEPENDENCY.md`, `WINDOW-NOTES.md` and `STAGE-EVENTS.tsv` in the C197 folder (for N-1 and N-2).
3. **The non-edit dispositions:** SETTLEMENT.md §3 and the two narrowed acceptances in §1 and §2 (W1-03, W1-09), with `REVIEW-REPORT-W1.md` and `CHECK-REPORT-SETTLEMENT.md`, both in the C197 folder; `06-theory/manuscript/SUMMARIES/08.SUMMARY.md` by fixed-string search for "8.191" only.
4. **Every R3 location:** `R3-SETTLEMENT.txt` in the C197 folder (186 lines), and each file:line it lists, by its own path. Lines it lists in `chapter_08/08.192-*.md`, index row "| 8.192 |" or the map line "- **Window C198**" belong to window C198's uncommitted draft: read **only those lines**, to judge the disposition the record gives them (§4: left to C198 under W9); C198 itself is not under verification.

Never: `00-access/`; `02-FILES.jsonl`; any other review folder or any file in one (C196 and C198 included); `STEP1-INVENTORY-W1.md` or the C197 briefs; any corpus file not reached through `CORPUS-ALLOWED.tsv`, and in particular any source listed in `EXCLUDED-CORPUS.tsv`, and S0689, S0690, S0701, S0702, S0705 (on no access list); S0712 to S0718 (window C198's sources); git history of any kind. **No globs, no recursive search, no directory listing** over corpus or book folders: every read and search names its file. **A file you may not open, you may not search.** Edit nothing. No corpus text to any outside service. Persons by role, never by name.

## Task
- **Each change-record row:** **faithful** / **faithful in part** / **not faithful**, quoting the phrase you read, with a counter-evidence search (the terms or lines you searched, what you found) whose limit you state. Does it represent the source or home accurately and keep its qualifications, scope, labels, conditions, modals and relationships? Read each passage **whole** (the paragraph or block, and every other passage of the same source the edit restates).
- **Every restatement of each edited claim:** the title, the .1 plain-language items, the claim headers and bodies, .4, .6, index row 206, map line 365, change-log row 320, and SETTLEMENT §1 and §3. Check that each carries the same wording, conditions, modals and qualifiers as the claim it restates, and that none still carries replaced wording. Name every restatement that does not.
- **Each non-edit disposition of §3, and the two narrowings (W1-03, W1-09):** **supported** / **not supported**, with the phrase you read; for a narrowing, judge both the part accepted and the reason given for the narrowing.
- **Each R3 location:** read, or disposed of with a reason; check the record's account of its dispositions.
- You judge **fidelity, never the finding**, and never severity. For any row not faithful, say plainly what would make it faithful, in exact wording where you can.

## Report
Begin "C197 V1 SETTLEMENT VERIFIER REPORT". Open with your starting context and whether you used any of it.
- **Edits table:** row · source or home read · judgement · phrase · counter-evidence search · reason.
- **Restatements:** each place that does not carry its claim's wording, with the exact fix.
- **Dispositions table:** item · judgement · phrase · reason.
- **R3:** a line per location group, with its disposition.
- **Summary:** counts.
- End with **every file you opened and every search you ran**. Deliver it once, as text; the Governance Engineer saves it verbatim as `VERIFIER-REPORT-V1.md` with its sha256.
