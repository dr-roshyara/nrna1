# Window C198 (S0712–S0718): settlement verifier V1, window settlement (commission)

*2026-12-03. Rulebook v1.6 §6.5 control 2 (`03-methodology/RULEBOOK-v1.6.md`, in force since 2026-12-03T11:46:11Z). Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification** (L116–L120). Fixed form: `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` §7. Commissioned by the Governance Engineer, who confirms your access and evidence and does not verify; the GE's mechanical scope check (`03-methodology/checks/check_settlement_scope.py C198-S0712-S0718 8.192 19`, S1–S3, S5, S6) passed before this commission. All paths are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`.*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professor and reviewer W1), and not a reviewer of the scope being settled (reviewer W1, window C198). You are a fresh session and have verified no other window. If any of these is not true, say so and stop. Disclose any outcome of this settlement that your starting context showed you (for example a commit subject), and say whether you used it.

## Files you may open: only these
1. **Method:** `03-methodology/RULEBOOK-v1.6.md`, `03-methodology/REVIEWER-INSTRUCTIONS.md` (whole) and `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` §7.
2. **The change record:** `06-theory/manuscript/review/C198-S0712-S0718/SETTLEMENT.md` (§1–§8), and `SETTLEMENT-DIFF.txt` in the same folder.
3. **For each change-record row (E-01a to E-16b, the index edits I-1 to I-5, the map edits M-1 to M-3, N-1 to N-4) and for P-01, its source passage and its home claim, whole:**
   - the sources named in the change record's "Read" column, located **only** through `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (open the path its row gives): S0712, S0713, S0715, S0716, S0718, and **S0408 for P-01**; another source (for example S0692, S0707, S0709, S0710, S0711, S0721) only where a row or a home cites its lines, and only if `CORPUS-ALLOWED.tsv` lists it;
   - the book sections, concept-register rows (`06-theory/CONCEPT-REGISTER.tsv`, the CON-IDs named) and TODO rows named in that column, each by its own path; find a section's filename through the chapter's index (`06-theory/manuscript/chapter_02/02.00-index.md`, `chapter_05/05.00-index.md`, `chapter_08/08.00-index.md`, `chapter_09/09.00-index.md`) by fixed-string search. Expected among them: §2.8.8, §5.4 C4, §8.107 (for P-01), §8.128.3, §8.134 C3, §8.147 C1, §8.151 C2, §8.180 C3, §8.189 C1, §8.190 C2, §8.191 C1 and C3, §9.20 Th1 and Th3;
   - **for P-01 and W1-17:** `tmp/corpus-reading/SOURCE-SIMILARITY.tsv`, the rows containing "C198" (fixed-string search; the file has no row for C113), and `tmp/tools/source_similarity.py` (read only; you may run it on S0718 against S0408 and on S0716 against S0715 to confirm the figures, writing nothing to the repository);
   - the settled files as they now stand: `06-theory/manuscript/chapter_08/08.192-twelve-open-points-restated-a-dimension-not-a-statement-kinds-of-absence-zero-a-lens-not-a-dimension-and-underdetermination-kept.md` (whole); `06-theory/manuscript/chapter_08/08.00-index.md`, the row beginning "| 8.192 |"; `06-theory/THEORY-MAP.md`, the line beginning "- **Window C198**"; `06-theory/manuscript/chapter_08/08.99-change-log.md`, the rows containing "C198"; and `W10-DEPENDENCY.md`, `WINDOW-NOTES.md` and `STAGE-EVENTS.tsv` in the C198 folder.
4. **The non-edit dispositions:** SETTLEMENT.md §3, with `REVIEW-REPORT-W1.md` and `CHECK-REPORT-SETTLEMENT.md`, both in the C198 folder; `06-theory/manuscript/SUMMARIES/08.SUMMARY.md` by fixed-string search for "8.192" only.
5. **R3:** `R3-SETTLEMENT.txt` in the C198 folder (4 lines), and any file:line it lists.

Never: `00-access/`; `02-FILES.jsonl`; any other review folder or any file in one (C197 and C113 included); `STEP1-INVENTORY-W1.md`, `CHECK-REPORT-RECHECK.md` or the C198 briefs; any corpus file not reached through `CORPUS-ALLOWED.tsv`, and in particular any source listed in `EXCLUDED-CORPUS.tsv`, and S0689, S0690, S0701, S0702, S0705, S0714, S0717 (on no access list); S0719, S0720 and S0723; git history of any kind. **No globs, no recursive search, no directory listing** over corpus or book folders: every read and search names its file. **A file you may not open, you may not search.** Edit nothing. No corpus text to any outside service. Persons by role, never by name.

## Task
- **Each change-record row:** **faithful** / **faithful in part** / **not faithful**, quoting the phrase you read, with a counter-evidence search (the terms or lines you searched, what you found) whose limit you state. Does it represent the source or home accurately and keep its qualifications, scope, labels, conditions, modals and relationships? Read each passage **whole** (the paragraph or block, and every other passage of the same source the edit restates). Where the record corrects a reviewer's line reference (S0716 L341, S0715 L398), check the corrected line.
- **P-01**, the Professor's own addition with no reviewer behind it: judge it as any row, including the similarity figures it states, the two qualifications it carries from §8.107, and every place it changes (title, C4, index, map, measures).
- **Every restatement of each edited claim:** the title, the .1 plain-language items, the claim headers and bodies, .2 tensions, .4, .6, index row 207, map line 366, change-log row 321, and SETTLEMENT §1 and §3. Check that each carries the same wording, conditions, modals and qualifiers as the claim it restates, and that none still carries replaced wording. Name every restatement that does not.
- **Each non-edit disposition of §3:** **supported** / **not supported**, with the phrase you read.
- **R3:** read, or disposed of with a reason; check the record's account.
- You judge **fidelity, never the finding**, and never severity. For any row not faithful or faithful in part, give the **exact wording** that would make it faithful, so that it can be applied in one round.

## Report
Begin "C198 V1 SETTLEMENT VERIFIER REPORT". Open with your starting context and whether you used any of it.
- **Edits table:** row · source or home read · judgement · phrase · counter-evidence search · reason / exact fix.
- **Restatements:** each place that does not carry its claim's wording, with the exact fix.
- **Dispositions table:** item · judgement · phrase · reason.
- **R3:** its disposition.
- **Summary:** counts.
- End with **every file you opened and every search you ran**. Deliver it once, as text; the Governance Engineer saves it verbatim as `VERIFIER-REPORT-V1.md` with its sha256.
