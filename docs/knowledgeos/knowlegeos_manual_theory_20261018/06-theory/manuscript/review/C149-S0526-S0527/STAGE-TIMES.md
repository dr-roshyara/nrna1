# C149 (S0526–S0527): stage times (K5 / C2) and dependency record (W10)

*In prose. With this window the gate reaches 25 of 25 since S0502; the consolidation S0503–S0527 follows.*

| Stage | Start (UTC) | End (UTC) |
|---|---|---|
| W10 dependency record, open forks included, before the window | 2026-11-29T21:16Z | 2026-11-29T21:16Z (`W10-DEPENDENCY.md`, `99ccc495c`) |
| Reading (S0526's start to S0527's close; `close_source.py` events; during C148's step 1, W9) | see START-TIMES (S0526, S0527) | 2026-11-29T21:16Z (READ-LOG) |
| Drafting (W9) | 2026-11-29T21:17Z | 2026-11-29T21:19Z |
| Rework (W9, after C148's settlement `b2d3bb010`) | after the C148 settlement commit `b2d3bb010` (minute not recorded) | 2026-11-30T00:46Z |
| Reviewer step 1 | 2026-11-30T00:46Z (dispatch; BRIEF-W-STEP1.md, `71abb590c`) | 2026-11-30T00:49Z (the inventory's save; harness: 139,078 ms, 7 tool calls) |
| Reviewer step 2 | 2026-11-30T00:50Z (BRIEF-W-STEP2.md) | 2026-11-30T07:42Z (REVIEW-REPORT.md; harness: 24,779,094 ms, 37 tool calls, for steps 1–2 together; how much of it was review work is not known from the records) |
| Settlement | 2026-11-30T07:42Z | 2026-11-30T07:46Z (SETTLEMENT.md and the settlement commit; one command ran in the wrong folder and wrote two record files at the repository root, moved into this folder before commit) |
| Gate wait | – | – |

## Notes
- *Each of S0526 and S0527 was read whole between its start and close events.*
- **Quotations:** 29, checked by script against the two sources (±2 lines); 26 match and three were matched by hand (S0526 L302, L327, L613: the script took the first anchor of a pair or another source's ID on the line). One quotation joined across two lines was split before commit.
- **Section length:** 121 lines (`wc -l`). Prose claims C1–C3.
- **K9 rows** appended at drafting, stamped with the tool runs' minute.

## Open questions and forks (W10 / C1)
- Recorded before the window with the open forks; every item is independent. Checked against the draft in its header:
  - **Reached as input, in prose:** D-05 (lists of what the record must hold), T10-11, F36, F13, T9-03, T9-21 with I-7, T9-15, F9, F12; F15 marginally.
  - **Not reached:** item 3 (ii), F22, F24, F19, F6, T0-07, G7, T9-08, F37, T9-14, F23.
- **Consolidation:** `close_source.py` reports 25 of 25 read in order since S0502; DUE. No further source is read before the consolidation S0503–S0527.

## Source similarity (K9)
- S0526 0.9% (S0524); S0527 0.7% (S0523).

## Rework (after C148's settlement)
- C148 W-01, W-02, W-03, W-04, W-07, W-08 and W-22 (c) applied; S0527 L247–265 and S0526 L409 routed. Quotations 31 by script, 28 match and three by hand. Section length 123 lines.
- *Correction:* the drafting notes' "29 quotations" and "121 lines" were taken at draft.
