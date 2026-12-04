# Window C201 (S0724–S0730): settlement verifier V1, window settlement (commission)

*2026-12-04. Rulebook v1.7 §6.5 control 2 (`03-methodology/RULEBOOK-v1.7.md`, in force since 2026-12-04T17:23:59Z): **one verifier, on Sonnet**; no second verifier; what you do not accept goes to the Principal. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification**. Fixed form: `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` §7. Commissioned by the Governance Engineer, who confirms your access and evidence and does not verify. The GE's mechanical scope check (`03-methodology/checks/check_settlement_scope.py C201-S0724-S0730 8.195 19`, S1–S3, S5 and S6) passed before this commission, after the Professor's fixes (change-log row; SHA256 file names). All paths are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`.*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professor and reviewer W1), and not a reviewer of the scope being settled (reviewer W1, window C201). You are a fresh session and have verified no other window. If any of these is not true, say so and stop. Disclose any outcome of this settlement that your starting context showed you (for example a commit subject), and say whether you used it.

## Files you may open: only these
1. **Method:** `03-methodology/RULEBOOK-v1.7.md`, `03-methodology/REVIEWER-INSTRUCTIONS.md` (whole) and `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` §7.
2. **The change record:** `06-theory/manuscript/review/C201-S0724-S0730/SETTLEMENT.md` (§1–§8), and `SETTLEMENT-DIFF.txt` in the same folder.
3. **For each change-record row (E-01 to E-42, I-1 and I-2, M-1 and M-2, N-1 and N-2), its source passage and its home claim, whole:**
   - the sources named in the change record's "Read" column and in the rows' text, located **only** through `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (open the path its row gives): S0724, S0725, S0726, S0727, S0728, S0729 and S0730; another source only where a row or a home cites its lines, and only if `CORPUS-ALLOWED.tsv` lists it;
   - the book sections, concept-register rows (`06-theory/CONCEPT-REGISTER.tsv`, the CON-IDs named) and TODO rows (T8-12, T8-13, T8-14 and any other named) in that column, each by its own path. Find a section's filename through the chapter's index (`06-theory/manuscript/chapter_02/02.00-index.md`, `chapter_08/08.00-index.md`, and any other chapter index a row names) by fixed-string search. Expected among them: §2.8.8; §8.128.3; §8.189 C1; §8.192 (L19, L29 and .4); §8.193 C3; §8.194 C1–C3; the register rows CON-0080, CON-0083 and CON-0098;
   - the settled files as they now stand: `06-theory/manuscript/chapter_08/08.195-lord-as-omega-withdrawn-within-the-line-omega-untyped-a-third-incompleteness-reduced-and-the-ideal-state-split-from-its-knowledge.md` (whole); `06-theory/manuscript/chapter_08/08.00-index.md`, the row beginning "| 8.195 |"; `06-theory/THEORY-MAP.md`, the line beginning "- **Window C201**"; `06-theory/manuscript/chapter_08/08.99-change-log.md`, the rows containing "C201"; and `W10-DEPENDENCY.md`, `WINDOW-NOTES.md` and `STAGE-EVENTS.tsv` in the C201 folder.
4. **The non-edit dispositions:** SETTLEMENT.md §3, with `REVIEW-REPORT-W1.md` and `CHECK-REPORT-SETTLEMENT.md`, both in the C201 folder; `06-theory/manuscript/SUMMARIES/08.SUMMARY.md` by fixed-string search for "8.195" only.
5. **R3:** `R3-SETTLEMENT.txt` in the C201 folder (130 lines), and each file:line it lists, by its own path. You may rerun `tmp/tools/inbound_citations.py` with one claim per argument, writing only to your session scratchpad.

Never: `00-access/`; `02-FILES.jsonl`; any other review folder or any file in one (C200 included); `STEP1-INVENTORY-W1.md`, `CHECK-REPORT.md` (the draft's report), the C201 briefs and `EXTRA-QUESTIONS-STEP2.txt`; S0725's duplicate file F0422 (the `…-duplicate.md` copy); any corpus file not reached through `CORPUS-ALLOWED.tsv`, and in particular any source listed in `EXCLUDED-CORPUS.tsv`; the decision record; **git history of any kind** (`git log`, `show`, `diff`, `blame`, commit listings). **No globs, no recursive search, no directory listing** over corpus or book folders: every read and search names its file. **A file you may not open, you may not search.** Edit nothing. No corpus text to any outside service. Persons by role, never by name.

## Task
- **Each change-record row:** **faithful** / **faithful in part** / **not faithful**, quoting the phrase you read, with a counter-evidence search (the terms or lines you searched, what you found) whose limit you state. Ask whether it represents the source or home accurately and keeps its qualifications, scope, labels, conditions, modals and relationships. Read each passage **whole** (the paragraph or block, and every other passage of the same source the edit restates). Check every quotation a row adds or changes against its source line, and every line number a row adds or changes.
- **The Professor's own wording** (rows whose origin names the Professor: E-03, E-04, E-08, E-13, E-32b, E-37, E-42, I-2, M-2): judge them as any row.
- **Every restatement of each edited claim:** the title, the .1 plain-language items, the claim headers and bodies, .2, .4, .6, index row 210, map line 369, the change-log rows containing "C201", and SETTLEMENT §1 and §3. Check that each carries the same wording, conditions, modals and qualifiers as the claim it restates, and that none still carries replaced wording. Name every restatement that does not.
- **The diff against the record:** the edits were applied by one scripted run of exact-match pairs (SETTLEMENT "How the edits were made"). Check that every hunk of `SETTLEMENT-DIFF.txt` belongs to a change-record row, and that no row is missing from the diff. Name any hunk with no row, and any row with no hunk.
- **Each non-edit disposition of §3, and every routing to T8-12, T8-13 or T8-14:** **supported** / **not supported**, with the phrase you read.
- **SETTLEMENT §7 (deviations):** check that the record states the Professor's git-history deviation as accepted by the Principal (2026-12-04T18:03:40Z) and W1's confirmation that §8.195 relies on nothing from git (REVIEW-REPORT-W1, Appendix D). Check that confirmation against the section as it now stands: does any claim of §8.195 cite a commit, a commit subject or a historical version? Say **supported** / **not supported**.
- **R3:** read, or disposed of with a reason; check the record's account.
- You judge **fidelity, never the finding**, and never severity. For any row not faithful or faithful in part, give the **exact wording** that would make it faithful, so that it can be applied in one round. Exact wording must pass `line_ref_check.py` and the quote check (C-02).

## Report
Begin "C201 V1 SETTLEMENT VERIFIER REPORT". Open with your starting context and whether you used any of it.
- **Edits table:** row · source or home read · judgement · phrase · counter-evidence search · reason / exact fix.
- **Diff:** hunks without a row; rows without a hunk.
- **Restatements:** each place that does not carry its claim's wording, with the exact fix.
- **Dispositions table:** item · judgement · phrase · reason (including §7).
- **R3:** its disposition.
- **Summary:** counts.
- End with **every file you opened and every search you ran**. Deliver it once, as text; the Governance Engineer saves it verbatim as `VERIFIER-REPORT-V1.md` with its sha256.

*GE's note on the inputs (stated before the commission): as in C199 and C200, W1's step-1 inventory is not opened. The verifier judges the edits against sources and homes, and the reviewer's blind step is not an input to fidelity. W1's review report is opened, for what the edits answer. The diff task is added because the edits were applied by a scripted run, not by single editor edits (the GE's reading reported to the Principal; not a rule).*
