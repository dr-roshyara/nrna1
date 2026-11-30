# C150 (S0528–S0530): stage times (K5 / C2) and dependency record (W10)

*The first window after the consolidation S0503–S0527. In prose.*

| Stage | Start (UTC) | End (UTC) |
|---|---|---|
| W10 dependency record, open forks included, before the window | 2026-11-30T13:26Z | 2026-11-30T13:26Z (`W10-DEPENDENCY.md`, `ab0f49e04`) |
| Reading (S0528's start to S0530's close; `close_source.py` events) | 2026-11-30T13:26Z | 2026-11-30T13:28Z (READ-LOG) |
| Post-settlement correction (S0528's close refused; tags and idea_ids, `cf728c134`) | 2026-11-30T13:27Z | 2026-11-30T13:28Z |
| Drafting | 2026-11-30T13:28Z | 2026-11-30T13:32Z (commit `477ba85da`) |
| Reviewer step 1 | – | – |
| Reviewer step 2 | – | – |
| Settlement | – | – |

## Notes
- *Each of S0528–S0530 was read whole between its start and close events. S0528's first close did not run (a failed directory change), while S0529's start ran; S0528's close was then refused by the tool's tag check (a settlement defect, corrected at `cf728c134`) and logged after S0529's start event. S0529 was opened only after S0528's close.*
- **Quotations:** 43 checked by script against the three sources (±2 lines; `scratchpad/q150.py`); one case mismatch corrected; three flagged by the script's source attribution and confirmed by hand.
- **Own contributions (direction of 2026-11-30):** C1 [Ded] state references from record order; C1 [Int] a recovery property for withdrawal; C3 [Ded, with an Int step] orientation from Q1's call; C3 [Int] AoT as a trivial minimal change. Each labelled and to be reviewed.

## Open questions and forks (W10 / C1)
- Recorded before the window; every item is independent. Checked against the draft in its header: reached as input, in prose: CE's placement, D-05, T10-11, T9-21 with I-7 and F24, T9-15, T9-14, F15, F13/F36/F37/T9-03. Not reached: item 3 (ii), T9-26, T10-21, G7, F6, T0-07, F9, T9-08.
- **Consolidation:** `close_source.py` reports 3 of 25 read in order since S0527.

## Source similarity (K9)
- S0528 0.6% (S0469); S0529 0.7% (S0577); S0530 0.7% (S0534).
