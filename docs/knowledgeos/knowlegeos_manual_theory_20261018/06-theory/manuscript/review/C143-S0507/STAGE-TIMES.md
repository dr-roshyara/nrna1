# C143 (S0507): stage times (K5 / C2) and dependency record (W10)

*The first O-2 trial window (`03-methodology/TRIAL-DESIGN-O2-AGREEMENT-LEDGER-20261129.md`).*

| Stage | Start (UTC) | End (UTC) |
|---|---|---|
| W10 dependency record, before the window | 2026-11-29T07:01Z | 2026-11-29T07:02Z (`W10-DEPENDENCY.md`, `da745f19f`) |
| Reading (S0507's start to its close; `close_source.py` events; during C142's review, W9) | 2026-11-29T07:02:15Z | 2026-11-29T07:02:45Z (READ-LOG) |
| Drafting (during C142's review, W9) | 2026-11-29T07:03Z | 2026-11-29T07:06Z |
| Rework (W9, after C142's settlement `2186e4d2d`) | 2026-11-29T07:18Z | 2026-11-29T07:19Z (the rework commit) |
| Reviewer step 1 | 2026-11-29T07:19Z (dispatch; BRIEF-W-STEP1.md) | 2026-11-29T07:22Z (the inventory's save; harness: 148,490 ms, 9 tool calls) |
| Reviewer step 2 | 2026-11-29T07:23Z (first run; stopped by the user before a report) · 2026-11-29T07:33Z (rerun, same brief) | 2026-11-29T07:46Z (REVIEW-REPORT.md; harness for the rerun: 774,970 ms, 56 tool calls) |
| Settlement | 2026-11-29T07:46Z | 2026-11-29T07:50Z (SETTLEMENT.md and the settlement commit) |
| Gate wait | – | – |

## Notes
- *S0507 was read whole (four parts, 3,217 lines) between its start and close events.*
- After drafting I checked the quotations by script (52 quotations, ±2 lines). One wrong anchor was corrected: the authority questions are at L931–932, not L926–927.

## O-2 measures (TRIAL-DESIGN §4), at draft
- Section length: 149 lines at draft, 151 after rework (`wc -l`). Prose claims: C1–C3. Agreement-ledger rows: 16 (L1–L16).

## Open questions (W10 / C1)
- Recorded before the window in `W10-DEPENDENCY.md`; every item there is independent. Checked against the draft in its header:
  - item 3 (ii), D-05's I2, T9-14, T9-21 with I-7, and G7 are reached as **input only, in prose** (C2), as O-2 §1 requires;
  - T9-08 and T10-11 are not reached.
- **Consolidation:** `close_source.py` reports 5 of 25 read in order since S0502.

## Source similarity (K9)
- S0507 0.2% (S0397). Recorded in `tmp/corpus-reading/SOURCE-SIMILARITY.tsv`.
