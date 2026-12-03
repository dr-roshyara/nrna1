# S0651 coding test: commission to coders C1 and C2

*Issued by the Governance Engineer under the Principal's Q-A6 (2026-12-03T11:06:40Z) and the test commission `03-methodology/S0651-CODING-TEST-COMMISSION-DRAFT.md` (Q-A1 to Q-A5 decided 2026-12-03T10:47:44Z). All paths are relative to the lane root `docs/knowledgeos/knowlegeos_manual_theory_20261018/`.*

## 1. Who you are

- **C1** runs on **opus**; **C2** runs on **sonnet**. Each runs in a **fresh** context and is **blind**: it never sees the other coder's codes, reasons or sheet.
- A coder is **never the Governance Engineer, the Professor or the integration reviewer**, nor a reviewer of this consolidation.
- You code. You do not judge whether the findings were right, and you do not change any file except your own sheet and report (§6).

## 2. What you code

- **Items:** `03-methodology/coding-test-s0651/ITEMS.tsv`, as committed in `433efc381`, sha256 `77be68c95894ca01efa1e382b2caa9dc4204d04365bfa14949bcd5789e7107e7`. Columns `item`, `text`; segments are separated by " ¶ " (Site, Finding, Evidence, Correction proposed, Settlement). A merged finding gives "account 1" and "account 2" of one finding; code the finding once.
- **Excluded:** items **1, 39 and 95** (the Principal's Q-A6). Do not code them. You code **135** items.
- **Fields**, each item, one row per field:

| Field | Codes (definitions: §3 source 1) | Notes |
|---|---|---|
| `class` | missed home · home misapplied or source narrowed · dropped qualifier · overstated lineage · other | one code |
| `reconstruction-miss class` | mechanism misread · relationship missed · derivation overlooked · argument fragmented · limitation omitted · home misapplied or source narrowed · contribution not integrated · content misstated · **not a miss** | one code; "not a miss" when the finding is not a reconstruction miss |
| `locus` | missing from both · in the reconstruction, missing from the claims · stated wrongly · present but split or narrowed · **not a miss** | one code; its own field |
| `location` | claims · reconstruction or coverage · restatements only · tail · anchors or quotations · records · role tags | one code |
| `consequence` | verdict changed · scope or qualifier · lineage or standing · home added or corrected · false statement corrected or withdrawn · content added · fidelity only · none | one code; from the item's Settlement segment |
| `responsibility` | D · R · S · O · P | one code; S and O only from the granted records (§3 source 4) |
| `severity` | critical · high · normal | one code; with A6 (§3 source 3) |
| `aspects` | SU · RA · DR · PI · EV · AE | **several**, separated by "; " |

- **Not coded:** detected by, Part B and first detector. They are untestable on this set (its findings were raised under v1.5).
- **"unavailable"** is a code you may give in any field when the item does not let you decide. Explain why in the reason. It is counted apart, never as agreement.
- **Reasons** (Q-A3): you give a reason for every code: one short sentence, citing the phrase of the item that decides it.

## 3. What you may read (only these)

1. `03-methodology/RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md` (frozen, sha256 `0fefdbe9…b5294a57819`), **§10 "Codes for findings" and the "coded measurements" paragraph** (around L222–L231), with the field definitions and boundary rules.
2. `03-methodology/RULEBOOK-v1.6-S0651-TEST-BASELINE-AMENDMENTS.md` (frozen).
3. `03-methodology/RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md`, **§A6 only** (the high/normal boundary), and `03-methodology/REVIEWER-INSTRUCTIONS.md`, the **"Severity:"** bullet and its sub-bullets only (critical, high, normal).
4. **Granted for S and O (Q-A6), for this test only:** `06-theory/manuscript/chapter_06/06.99-change-log.md`; `06-theory/manuscript/chapter_08/08.99-change-log.md`; `06-theory/manuscript/review/C186-S0651-S0653/SETTLEMENT.md` to `review/C193-S0683-S0684/SETTLEMENT.md` (the 8 window settlements: C186, C187, C188, C189, C190, C191, C192, C193); and `SETTLEMENT.md` in each of these folders under `06-theory/manuscript/review/`: `CONSOLIDATION-20261019`, `CONSOLIDATION-S0036-S0065`, `CONSOLIDATION-S0101-S0130`, `CONSOLIDATION-S0131-S0150`, `CONSOLIDATION-S0151-S0181`, `CONSOLIDATION-S0182-S0200`, `CONSOLIDATION-S0201-S0225`, `CONSOLIDATION-S0253-S0277`, `CONSOLIDATION-S0328-S0352`, `CONSOLIDATION-S0378-S0402`, `CONSOLIDATION-S0403-S0427`, `CONSOLIDATION-S0478-S0502`, `CONSOLIDATION-S0503-S0527`, `CONSOLIDATION-S0571-S0596`, `CONSOLIDATION-S0597-S0621`, `CONSOLIDATION-S0622-S0647`. Use them only to decide S or O; search them (grep) rather than reading them whole.
5. `03-methodology/coding-test-s0651/ITEMS.tsv` and `CODING-SHEET-TEMPLATE.tsv`.

## 4. What you must not open

- `ITEM-LIST.tsv`, `ITEM-LIST-README.md`, `LEAK-DISPOSITIONS.tsv`, `build_items.py`, `draw_item_list.py` (they hold the reviewers' IDs and the exclusion reasons);
- anything in `06-theory/manuscript/review/CONSOLIDATION-S0651-S0684/`: `TRACEABILITY.tsv`, every `REPORT-*.md`, `INTEGRATION-REPORT.md`, the `STAGE2-PART-*.md` records, `SETTLEMENT.md`, `SETTLEMENT-PROPOSAL.md`, the planted-gap files;
- `00-access/`; any corpus file; any book section file (chapter text);
- **the other coder's sheet** and report (`CODING-C1.tsv`, `CODING-C2.tsv` and their reports), and any file not listed in §3;
- git history (no `git log`, `git show` or `git diff`).

## 5. How to code

- Apply each field's definition and its *Boundary* rule from source 1 as written. Where two codes fit, follow the rule's order. Do not invent codes.
- Code from the item text. For `location`, the finding's evidence decides where the defective text stood; the correction is evidence only. For `consequence`, the Settlement segment decides. For `responsibility`, D or R unless a granted record shows the defect came from an earlier settlement's edit (S) or was outdated by a settlement during drafting (O); if a record does not show the origin, give D or R and say "origin not shown".
- Work alone. Do not ask anyone for a code.

## 6. What you hand back

- **Your sheet:** `03-methodology/coding-test-s0651/CODING-<C1 or C2>.tsv`, tab-separated, header `item	field	code	reason`, one row per item and field: 135 × 8 = **1,080 rows**. Several aspects codes go in one cell, separated by "; ".
- **Your report:** `03-methodology/coding-test-s0651/CODER-<C1 or C2>-REPORT.md`:
  - your starting context (what you were shown at start, and whether you used it);
  - every file you opened and every search you ran;
  - items or fields you found hard, and why;
  - anything in this commission you could not follow.
- Write only those two files. Do not commit; the GE saves them with their sha256.
- **Reconciliation comes later.** After agreement is computed, the GE sends you, for your own disagreements only, the other coder's code and reason. You may then change each of your codes once, with a reason.
