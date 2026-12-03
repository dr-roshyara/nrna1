# Window C197 (S0707–S0711): second settlement verifier V2, corrections X-01 to X-22 (commission)

*2026-12-03. Rulebook v1.6 §6.5 control 2 (`03-methodology/RULEBOOK-v1.6.md`, in force since 2026-12-03T11:46:11Z). Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification** (L116–L120), its second paragraph: "The same text applies to a second verifier of a corrected edit; there is no third." Fixed form: `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` §7. Commissioned by the Governance Engineer, who confirms your access and evidence and does not verify; the GE's string check (`03-methodology/checks/check_c197_v1_corrections.py`, V1, V2 and V4) passed before this commission. All paths are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`.*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professor, reviewer W1, and the first verifier V1, whose stated fixes most corrections adopt), and not a reviewer of the scope being settled (reviewer W1). You are a fresh session, not V1, and have verified no other window. If any of these is not true, say so and stop. **Do not open V1's report** (`VERIFIER-REPORT-V1.md`): judge the corrected text against its sources and homes, not against V1's view. SETTLEMENT.md §10 states what was corrected and why; read it as the record of what was corrected, not as a view to follow. Disclose anything about this settlement's outcome that your starting context showed you.

## Scope: only these
SETTLEMENT.md **§10**, rows **X-01 to X-22**, including every lettered sub-row (for example X-08a to X-08e, X-15d), and the section's **"Not changed"** paragraph. §1 to §4 are outside your scope except as the text a correction replaces or adds to. The status lines of §8.191, index row 206, map line 365 and change-log row 320, and SETTLEMENT's head, are **not** in your scope.

## Files you may open: only these
1. `03-methodology/RULEBOOK-v1.6.md`, `03-methodology/REVIEWER-INSTRUCTIONS.md` (whole) and `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` §7.
2. In `06-theory/manuscript/review/C197-S0707-S0711/`: `SETTLEMENT.md` (whole; you judge only §10's rows and the cells they change), `CORRECTION-DIFF.txt`, `CHECK-REPORT-CORRECTIONS.md`, `W10-DEPENDENCY.md`, `WINDOW-NOTES.md` and `R3-SETTLEMENT.txt`.
3. **The corrected text:** `06-theory/manuscript/chapter_08/08.191-a-correct-determination-not-yet-knowledge-legitimation-by-act-a-sentence-an-expression-not-a-dimension-and-parsing-not-validation.md` (whole); `06-theory/manuscript/chapter_08/08.00-index.md`, the rows beginning "| 8.191 |" and "| 8.192 |"; `06-theory/THEORY-MAP.md`, the lines beginning "- **Window C197**" and "- **Window C198**", and line 141; `06-theory/manuscript/chapter_08/08.99-change-log.md`, the rows containing "C197"; `06-theory/manuscript/chapter_09/TODO.md`, rows T9-07 and T9-11 (for X-20).
4. **For X-21 only:** `06-theory/manuscript/chapter_08/08.192-*.md` (window C198's uncommitted draft, located through the index row "| 8.192 |"), **only the lines `R3-SETTLEMENT.txt` lists**, to judge §4's account of them; C198 itself is not under verification.
5. **Sources**, located only through `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (open the path its row gives): S0707, S0708, S0709, S0710, S0711, and S0293 where X-10 bears on §8.56 C1; another source only where a §10 row cites its lines, and only if `CORPUS-ALLOWED.tsv` lists it.
6. **Homes** the §10 rows cite, each by its own path, found through the chapter indexes (`chapter_02/02.00-index.md`, `chapter_05/05.00-index.md`, `chapter_08/08.00-index.md`, `chapter_09/09.00-index.md`) by fixed-string search: at least §8.143 C1, §8.190 C4, §8.65 C2 and C5, §8.56 C1, §5.4 C4 (`06-theory/manuscript/chapter_05/05.04-gap-operator.md`), §8.188 C3, §8.151 C2, §8.145 C1, §8.180 C4, §9.20 Th3, and any other a row cites.

Never: `VERIFIER-REPORT-V1.md`; `00-access/`; `02-FILES.jsonl`; `STEP1-INVENTORY-W1.md`, `REVIEW-REPORT-W1.md`, `SETTLEMENT-DIFF.txt`, the C197 briefs; any other review folder or file (C196 and C198 included); S0712 to S0718; S0689, S0690, S0701, S0702, S0705, S0714 and any source listed in `EXCLUDED-CORPUS.tsv`; any corpus file not reached through `CORPUS-ALLOWED.tsv`; git history of any kind. **No globs, no recursive search, no directory listing** over corpus or book folders; every read and search names its file. A file you may not open, you may not search. Edit nothing. No corpus text to any outside service. Persons by role, never by name.

## Task
- **Each row of §10:** **faithful** / **faithful in part** / **not faithful**, quoting the phrase you read, with a counter-evidence search (terms or lines, what you found) whose limit you state. Read each source or home passage **whole**.
- **Every restatement of each corrected claim:** check that each correction is carried everywhere its claim is restated (title, the .1 plain-language items, claim headers and bodies, .4, .6, index row 206, map line 365, change-log row 320, the W10 note, SETTLEMENT §1, §3 and §4) and that no restatement still carries replaced wording or drops a condition, modal, scope or qualifier the claim carries. Name every place that does not, with its exact fix.
- **The rows whose wording is not a verifier's stated fix** (§10's "Origin" column other than "V1": X-14, X-15a–c, X-15d, X-17a–c, X-19, X-22): judge them as you judge any correction.
- **The "Not changed" paragraph:** for each item left unchanged, **supported** / **not supported**, with the phrase you read.
- You judge **fidelity, never the finding**, and never severity. There is no third verifier: for any row not faithful or faithful in part, give the **exact wording** that would make it faithful, so that it can be applied without a further round.

## Report
Begin "C197 V2 SETTLEMENT VERIFIER REPORT". Open with your starting context and whether you used any of it.
- **Rows table:** row · source or home read · judgement · phrase · counter-evidence search · reason / exact fix.
- **Restatements:** each place that does not carry its claim, with the exact fix.
- **Not changed:** item · judgement · phrase · reason.
- **Summary:** counts.
- End with **every file you opened and every search you ran**. Deliver it once, as text; the Governance Engineer saves it verbatim as `VERIFIER-REPORT-V2.md` with its sha256.
