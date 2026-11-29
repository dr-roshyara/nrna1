# C145 (S0509–S0513): stage times (K5 / C2) and dependency record (W10)

*The third O-2 trial window.*

| Stage | Start (UTC) | End (UTC) |
|---|---|---|
| W10 dependency record, open forks included, before the window | 2026-11-29T07:55Z | 2026-11-29T07:56Z (`W10-DEPENDENCY.md`, `b4bed749f`) |
| Reading (S0509's start to S0513's close; `close_source.py` events; during C144's review, W9) | 2026-11-29T07:56:17Z | 2026-11-29T07:57:44Z (READ-LOG) |
| Drafting (during C144's review, W9) | 2026-11-29T07:58Z | 2026-11-29T08:00Z |
| Rework (W9, after C144's settlement `6d57e6403`) | 2026-11-29T08:10Z | 2026-11-29T08:11Z |
| Reviewer step 1 | 2026-11-29T08:11Z (dispatch; BRIEF-W-STEP1.md) | 2026-11-29T08:15Z (the inventory's save; harness: 188,869 ms, 9 tool calls) |
| Reviewer step 2 | 2026-11-29T08:16Z (BRIEF-W-STEP2.md) | 2026-11-29T08:29Z (REVIEW-REPORT.md; harness: 826,984 ms, 49 tool calls) |
| Settlement | 2026-11-29T08:29Z | 2026-11-29T08:32Z (SETTLEMENT.md and the settlement commit) |
| Gate wait | – | – |

## Notes
- *Each of S0509–S0513 was read whole between its start and close events; the five fall within 87 seconds of tool time.*
- **Quotations:** 39, checked by script against the five sources (±2 lines). Five formatting mismatches were corrected before commit: case, a diagram label split across columns, a hyphen, and one anchor pairing.
- **Ledger:** the description of §8.123 C1 in row L8 was corrected to the claim's own heading ("a small constitutional boundary with cognition outside"), and the row's form changed to "agreed in direction only".

## O-2 measures (TRIAL-DESIGN §4), at draft
- Section length: 158 lines at draft, 159 after rework (`wc -l`). Prose claims: C1–C3. Agreement-ledger rows: 8 (L1–L8).

## Open questions and forks (W10 / C1)
- Recorded before the window with the open forks; every item is independent. Checked against the draft in its header:
  - **Reached as input, in prose:** F13, F36, F37, T9-14, F6, F24, T9-21 with I-7, D-05's I2, and F15 (marginally).
  - **Not reached:** item 3 (ii) beyond a decided rule, T9-08, T10-11, F9 and F22.
- **Consolidation:** `close_source.py` reports 11 of 25 read in order since S0502.

## Source similarity (K9)
- S0509 1.0% (S0508); S0510 0.9% (S0509); S0511 0.6% (S0505); S0512 0.4% (S0507); S0513 0.8% (S0397). Recorded in `tmp/corpus-reading/SOURCE-SIMILARITY.tsv`.
