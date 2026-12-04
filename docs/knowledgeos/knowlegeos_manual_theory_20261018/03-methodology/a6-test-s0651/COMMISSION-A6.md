# A6 test on S0651 items: commission to coders C1 and C2

*Issued by the Governance Engineer under the Principal's decision 2026-12-04T11:43:59Z (Q1: A6 is tested before activation; the results are reported). All paths are relative to the lane root `docs/knowledgeos/knowlegeos_manual_theory_20261018/`.*

## 1. Who you are

- **C1** runs on **opus**; **C2** runs on **sonnet**. Each runs in a **fresh** context and is **blind**: it never sees the other coder's codes, reasons or sheet.
- A coder is **never the Governance Engineer, the Professor or a reviewer** of the consolidation the items come from.
- You code. You do not judge whether the findings were right, and you change no file except your own sheet and report (§6).

## 2. What you code

- **Items:** `03-methodology/a6-test-s0651/ITEMS-A6.tsv`, five items (22, 46, 69, 105, 136). Columns `item`, `text`; segments are separated by " ¶ " (Site, Finding, Evidence, Correction proposed, Settlement). A merged finding gives "account 1" and "account 2" of one finding; code the finding once.
- **Fields**, each item, one row per field:

| Field | Codes | Notes |
|---|---|---|
| `location` | claims · reconstruction or coverage · restatements only · tail · anchors or quotations · records · role tags | one code; its definition and *Boundary* rule are in §3 source 2 |
| `severity` | critical · high · normal | one code; with the boundary rule "Between high and normal" (A6), §3 source 1 |

- **For this test, apply A6 as if it were in force.** Its parenthetical says it is in force only from v1.7's activation; the test is what precedes that activation.
- **"unavailable"** is a code you may give when the item does not let you decide. Explain why in the reason. It is counted apart, never as agreement.
- **Reasons:** a reason for every code, one or two sentences, citing the phrase of the item that decides it. For `severity`, also name the A6 sub-bullet you applied. **Where both high and normal seem to fit**, give the reason for each and state the one you choose (as A6 requires); there is no default to either grade.

## 3. What you may read (only these)

1. `03-methodology/REVIEWER-INSTRUCTIONS.md`, the **"Severity:"** bullet and its sub-bullets only (critical, high, normal, and "Between high and normal" with its five sub-bullets).
2. `03-methodology/RULEBOOK-v1.7.md`, **§10, the "Codes for findings" bullets for `location` and `severity`** only (around L236 and L241), and §6 item 5 (§6.5) only where you need its rule on a missing premise (F4).
3. `03-methodology/a6-test-s0651/ITEMS-A6.tsv` and `CODING-SHEET-TEMPLATE-A6.tsv`.

## 4. What you must not open

- anything in `03-methodology/coding-test-s0651/` (every earlier code, sheet, reconciliation, report and item list);
- `03-methodology/A6-DECISION-BRIEF-20261204.md`; the decision record `03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md`; `03-methodology/RULEBOOK-v1.7-REVIEW-RESPONSE-MATRIX.md`, `RULEBOOK-v1.7-TRACEABILITY.tsv`, the v1.7 draft, agenda, candidates, reviews, verifications and correction reports; `RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md`;
- anything in `06-theory/manuscript/review/`; `00-access/`; any corpus file; any book section file;
- **the other coder's sheet** and report, and any file not listed in §3;
- git history (no `git log`, `git show`, `git diff` or `git blame`).

## 5. How to code

- Apply the definitions and *Boundary* rules as written. Do not invent codes.
- Code from the item text. For `location`, the finding's evidence decides where the defective text stood; the correction is evidence only. For `severity`, judge what the finding would leave in the book if left unsettled; the Settlement segment is evidence of what settling it changed.
- Work alone. Do not ask anyone for a code.

## 6. What you hand back

- **Your sheet:** `03-methodology/a6-test-s0651/CODING-A6-<C1 or C2>.tsv`, tab-separated, header `item	field	code	reason`, one row per item and field: 5 × 2 = **10 rows** (start from the template).
- **Your report:** `03-methodology/a6-test-s0651/CODER-A6-<C1 or C2>-REPORT.md`: your starting context; every file you opened and every search you ran; items you found hard, and why; anything in this commission you could not follow.
- Write only those two files. Do not commit; the GE saves them with their sha256.
