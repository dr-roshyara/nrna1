# C150 (S0528–S0530): stage times (K5 / C2) and dependency record (W10)

*The first window after the consolidation S0503–S0527. In prose.*

| Stage | Start (UTC) | End (UTC) |
|---|---|---|
| W10 dependency record, open forks included, before the window | 2026-11-30T13:26Z | 2026-11-30T13:26Z (`W10-DEPENDENCY.md`, `ab0f49e04`) |
| Reading (S0528's start to S0530's close; `close_source.py` events), **including** the post-settlement correction below, which ran inside it | 2026-11-30T13:26Z | 2026-11-30T13:28Z (READ-LOG) |
| — of which: post-settlement correction (S0528's close refused; tags and idea_ids, `cf728c134`) | 2026-11-30T13:27Z | 2026-11-30T13:28Z |
| Drafting | 2026-11-30T13:28Z | 2026-11-30T13:32Z (commit `477ba85da`) |
| Reviewer step 1 | 2026-11-30T13:33Z (dispatch; BRIEF-W-STEP1.md) | 2026-11-30T13:35Z (the inventory's save; harness: 130,179 ms, 8 tool calls) |
| Reviewer step 2 | 2026-11-30T13:37Z (BRIEF-W-STEP2.md) | 2026-11-30T13:46Z (REVIEW-REPORT.md; harness for steps 1–2 together: 561,368 ms, 34 tool calls) |
| Settlement | 2026-11-30T13:46Z | 2026-11-30T13:50Z (SETTLEMENT.md and the settlement commit) |

*W-26 (review): the reading and the correction were first shown as two overlapping rows against W6; the correction is now shown as part of the reading interval. Reading 2,792 lines in about two minutes is the tool's event times; the reading itself is reported, not verifiable from the log.*

## Notes
- *Each of S0528–S0530 was read whole between its start and close events. S0528's first close did not run (a failed directory change), while S0529's start ran; S0528's close was then refused by the tool's tag check (a settlement defect, corrected at `cf728c134`) and logged after S0529's start event. S0529 was opened only after S0528's close.*
- **Quotations:** 43 checked by script against the three sources (±2 lines; `scratchpad/q150.py`); one case mismatch corrected; three flagged by the script's source attribution and confirmed by hand.
- **Own contributions (direction of 2026-11-30):** C1 [Ded] state references from record order; C1 [Int] a recovery property for withdrawal; C3 [Ded, with an Int step] orientation from Q1's call; C3 [Int] AoT as a trivial minimal change. Each labelled and to be reviewed.

## Open questions and forks (W10 / C1)
- Recorded before the window; every item is independent. Checked against the draft in its header: reached as input, in prose: CE's placement, D-05, T10-11, T9-21 with I-7 and F24, T9-15, T9-14, F15, F13/F36/F37/T9-03. Not reached: item 3 (ii), T9-26, T10-21, G7, F6, T0-07, F9, T9-08.
- **Consolidation:** `close_source.py` reports 3 of 25 read in order since S0527.

## Source similarity (K9)
- S0528 0.6% (S0469); S0529 0.7% (S0577); S0530 0.7% (S0534), as `source_similarity.py` reports them. **W-27:** S0577 and S0534 are not earlier-read sources (S0534 opens the next window), so the tool compares against sources not yet read, against K9's "earlier-read" wording. The figures stand as the tool's output; the tool's comparison set is an observation for the Governance Engineer (no rule change). *(Corrected, the Principal, 2026-11-30: S0534 and S0577 were read earlier in time, on 2026-10-20 and 2026-10-19; the figures are correct and the observation is withdrawn.)*
