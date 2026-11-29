# C146 (S0514–S0517): stage times (K5 / C2) and dependency record (W10)

*The fourth O-2 trial window, unless the trial is stopped (C144's settlement reports a possible rejection condition).*

| Stage | Start (UTC) | End (UTC) |
|---|---|---|
| W10 dependency record, open forks included, before the window | 2026-11-29T08:16Z | 2026-11-29T08:16Z (`W10-DEPENDENCY.md`, `d0fef22af`) |
| Reading (S0514's start to S0517's close; `close_source.py` events; during C145's review, W9) | 2026-11-29T08:16:25Z | 2026-11-29T08:17:16Z (READ-LOG) |
| Drafting (during C145's review, W9) | 2026-11-29T08:17Z | 2026-11-29T08:19Z |
| Rework (W9, after C145's settlement) | – | – |
| Reviewer step 1 | – | – |
| Reviewer step 2 | – | – |
| Settlement | – | – |
| Gate wait | – | – |

## Notes
- *Each of S0514–S0517 was read whole between its start and close events; the four fall within 51 seconds of tool time.*
- **Quotations:** 40 checked by script against the four sources (±2 lines); one mismatch corrected before commit.
- **Ledger:** row L6's home was first §8.126 C2, the error C144 W-01 had just found (it concerns authorization, not confidence); replaced by §8.51 C5 before commit.

## O-2 measures (TRIAL-DESIGN §4), at draft
- Section length: 139 lines (`wc -l`). Prose claims: C1–C3. Agreement-ledger rows: 8 (L1–L8).

## Open questions and forks (W10 / C1)
- Recorded before the window with the open forks; every item is independent. Checked against the draft in its header:
  - **Reached as input, in prose:** T9-14, F37, F13, F6, T9-21 with I-7, T9-15; F12, F9, F15 and F23 marginally.
  - **Not reached:** item 3 (ii), T9-08, T10-11, F22, F24, F19.
- **Consolidation:** `close_source.py` reports 15 of 25 read in order since S0502.

## Source similarity (K9)
- S0514 0.1% (S0402); S0515 0.6% (S0514); S0516 0.4% (S0383); S0517 0.8% (S0430). Recorded in `tmp/corpus-reading/SOURCE-SIMILARITY.tsv`.
