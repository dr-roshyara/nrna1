# Window C200 (S0721, S0723): settlement verifier V1, window settlement (commission)

*2026-12-04. Rulebook v1.6 §6.5 control 2 (`03-methodology/RULEBOOK-v1.6.md`, in force since 2026-12-03T11:46:11Z). Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification**. Fixed form: `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` §7. Commissioned by the Governance Engineer, who confirms your access and evidence and does not verify. The GE's mechanical scope check (`03-methodology/checks/check_settlement_scope.py C200-S0721-S0723 8.194 18`, S1–S3, S5 and S6) passed before this commission, after the status fix I-6/M-4. All paths are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`.*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professor and reviewer W1), and not a reviewer of the scope being settled (reviewer W1, window C200). You are a fresh session and have verified no other window. If any of these is not true, say so and stop. Disclose any outcome of this settlement that your starting context showed you (for example a commit subject), and say whether you used it.

## Files you may open: only these
1. **Method:** `03-methodology/RULEBOOK-v1.6.md`, `03-methodology/REVIEWER-INSTRUCTIONS.md` (whole) and `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` §7.
2. **The change record:** `06-theory/manuscript/review/C200-S0721-S0723/SETTLEMENT.md` (§1–§8), and `SETTLEMENT-DIFF.txt` in the same folder.
3. **For each change-record row (E-01a to E-26, the index and map edits I-1 to I-6 and M-1 to M-4, and N-1 to N-3), its source passage and its home claim, whole:**
   - the sources named in the change record's "Read" column, located **only** through `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (open the path its row gives): S0721 and S0723; another source (for example S0709, S0710, S0711, S0719, S0720) only where a row or a home cites its lines, and only if `CORPUS-ALLOWED.tsv` lists it;
   - the book sections, concept-register rows (`06-theory/CONCEPT-REGISTER.tsv`, the CON-IDs named) and TODO rows (T8-12, T9-15 and any other named) in that column, each by its own path. Find a section's filename through the chapter's index (`06-theory/manuscript/chapter_02/02.00-index.md`, `chapter_05/05.00-index.md`, `chapter_06/06.00-index.md`, `chapter_08/08.00-index.md`, `chapter_09/09.00-index.md`) by fixed-string search. Expected among them: §2.8.8; §5.4 (whole); §8.6 C2; §8.65 C4; §8.134 C1; §8.143 C1; §8.147 C1; §8.184 C2; §8.189 C1 and C4; §8.190 C2 and .6; §8.191 C3 and C4; §8.192 C3 and .4; §8.193 C1–C3 and .4; the register rows CON-0081 to CON-0083;
   - the settled files as they now stand: `06-theory/manuscript/chapter_08/08.194-the-absence-lens-read-in-order-its-branch-citations-checked-ten-non-collapses-mapped-and-a-decreasing-distance-not-convergence.md` (whole); `06-theory/manuscript/chapter_08/08.00-index.md`, the row beginning "| 8.194 |"; `06-theory/THEORY-MAP.md`, the line beginning "- **Window C200**"; `06-theory/manuscript/chapter_08/08.99-change-log.md`, the rows containing "C200"; and `W10-DEPENDENCY.md`, `WINDOW-NOTES.md` and `STAGE-EVENTS.tsv` in the C200 folder.
4. **The non-edit dispositions:** SETTLEMENT.md §3, with `REVIEW-REPORT-W1.md` and `CHECK-REPORT-SETTLEMENT.md`, both in the C200 folder; `06-theory/manuscript/SUMMARIES/08.SUMMARY.md` by fixed-string search for "8.194" only.
5. **R3:** `R3-SETTLEMENT.txt` in the C200 folder (149 lines), and each file:line it lists, by its own path. You may rerun `tmp/tools/inbound_citations.py` with one claim per argument, writing only to your session scratchpad.

Never: `00-access/`; `02-FILES.jsonl`; any other review folder or any file in one (C199 included); `STEP1-INVENTORY-W1.md`, `CHECK-REPORT.md` (the draft's report) or the C200 briefs; any corpus file not reached through `CORPUS-ALLOWED.tsv`, and in particular any source listed in `EXCLUDED-CORPUS.tsv`, and S0689, S0690, S0701, S0702, S0705, S0714, S0717 and S0722 (duplicates or excluded by the Principal's decisions of 2026-12-04T07:36:55Z and 07:39:38Z, or on no access list); git history of any kind. **No globs, no recursive search, no directory listing** over corpus or book folders: every read and search names its file. **A file you may not open, you may not search.** Edit nothing. No corpus text to any outside service. Persons by role, never by name.

## Task
- **Each change-record row:** **faithful** / **faithful in part** / **not faithful**, quoting the phrase you read, with a counter-evidence search (the terms or lines you searched, what you found) whose limit you state. Ask whether it represents the source or home accurately and keeps its qualifications, scope, labels, conditions, modals and relationships. Read each passage **whole** (the paragraph or block, and every other passage of the same source the edit restates). Check every quotation a row adds or changes against its source line, and every line number a row adds or changes.
- **Two of the Professor's own reversals (SETTLEMENT §1); judge them as any row:**
  - (a) **W1-16:** the phrase is restored to S0723 **L83** (the W9 recheck had moved it to L82). Check the line.
  - (b) **W1-01:** the reading "D* infinite, a reading" is not carried to S0721 and S0723, because, as the record states, they state the premise for D* themselves (S0721 L93; S0723 L101 and L103–109; §8.192 .4 routing E10's limit 1 and §3.10.4). Check that the sources state it, and that the settled §8.193 C3 and §8.189 C1 are cited with their own qualifications.
- **The Professor's own additions** (any row whose origin is the Professor): judge them as any row.
- **Every restatement of each edited claim:** the title, the .1 plain-language items, the claim headers and bodies, .2, .4, .6, index row 209, map line 368, the change-log rows containing "C200", and SETTLEMENT §1 and §3. Check that each carries the same wording, conditions, modals and qualifiers as the claim it restates, and that none still carries replaced wording. Name every restatement that does not.
- **Each non-edit disposition of §3, and every routing to T8-12 or T9-15:** **supported** / **not supported**, with the phrase you read.
- **SETTLEMENT §7 (deviations):** check that the record's account of W1's disclosed access deviation (one shell line with a glob over `chapter_08/`, output discarded) meets Rulebook v1.6 §6 item 6 (working instruction A6) as the rulebook states it: disclosed, touching only lane book files or allowed corpus already read, relied on by no finding. Say **supported** / **not supported**.
- **R3:** read, or disposed of with a reason; check the record's account.
- You judge **fidelity, never the finding**, and never severity. For any row not faithful or faithful in part, give the **exact wording** that would make it faithful, so that it can be applied in one round.

## Report
Begin "C200 V1 SETTLEMENT VERIFIER REPORT". Open with your starting context and whether you used any of it.
- **Edits table:** row · source or home read · judgement · phrase · counter-evidence search · reason / exact fix.
- **Restatements:** each place that does not carry its claim's wording, with the exact fix.
- **Dispositions table:** item · judgement · phrase · reason (including §7).
- **R3:** its disposition.
- **Summary:** counts.
- End with **every file you opened and every search you ran**. Deliver it once, as text; the Governance Engineer saves it verbatim as `VERIFIER-REPORT-V1.md` with its sha256.

*GE's note on the inputs (stated before the commission): SETTLEMENT §8 (vii) offers the verifier W1's step-1 inventory. As in C199's commission (`c55d85100`), the inventory is not opened: the verifier judges the edits against sources and homes, and the reviewer's blind step is not an input to fidelity. W1's review report is opened, for what the edits answer.*
