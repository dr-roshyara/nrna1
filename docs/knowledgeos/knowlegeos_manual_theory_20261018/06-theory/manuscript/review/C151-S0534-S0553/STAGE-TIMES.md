# C151 (S0534–S0553): stage times (K5 / C2) and dependency record (W10)

*The last window of this session; C152 starts the efficiency pilot in a new session (the Principal, 2026-11-30). In prose.*

| Stage | Start (UTC) | End (UTC) |
|---|---|---|
| W10 dependency record, open forks included, before the window | 2026-11-30T13:53Z | 2026-11-30T13:53Z (`W10-DEPENDENCY.md`, `c6727bd63`) |
| Reading (S0534's start to S0553's close; `close_source.py` events) | 2026-11-30T13:53Z | 2026-11-30T13:54Z (READ-LOG) |
| Drafting | 2026-11-30T13:54Z | 2026-11-30T13:57Z |
| Reviewer step 1 | 2026-11-30T13:58Z (dispatch; BRIEF-W-STEP1.md) | 2026-11-30T14:00Z (the inventory's save; harness: 155,508 ms, 13 tool calls) |
| Reviewer step 2 | 2026-11-30T14:00Z (BRIEF-W-STEP2.md) | 2026-11-30T14:10Z (REVIEW-REPORT.md; harness for steps 1–2 together: 759,508 ms, 51 tool calls) |
| Settlement | 2026-11-30T14:10Z | 2026-11-30T14:13Z (SETTLEMENT.md and the settlement commit `8af8f03fe`) |

*W-15 (review): the reading and drafting intervals are the tool's event times and commit times. About a minute for 1,801 lines (most of it one 1,480-line file read in two tool calls) and a few minutes of drafting are what the clock shows; the durations are reported, not otherwise verifiable. The W10 record was written and committed at 13:53Z, before S0534's start event; its header first said 13:56Z in error.*

## Notes
- *Each source was started when opened and closed after it was read whole. S0536 is an empty file (0 bytes), closed as a skim. The W10 record's time was first written 13:56Z and corrected to 13:53Z before reading began.*
- **Quotations:** 48 checked by script (±2 lines); one wording slip corrected ("X counts as Y in context C", S0534 L162); four flags were the script's source attribution, confirmed by hand.
- **Own contributions:** C1 [Int] persistence by record replacing continued recognition; C2 [Int] standing an institutional fact, the class not. Each labelled, to be reviewed.

## Open questions and forks (W10 / C1)
- Recorded before the window; every item is independent. Reached as input, in prose: A1 and C1 = constitute (settled homes), F9, F12, F22's open part, F13, F36, T9-21 with I-7, F15, T0-07, D-05. Not reached: item 3 (ii), T9-26, F37, T9-03, T9-04, T9-14, T9-13, T9-15, T10-11, G7, F6, F24, T9-08.
- **Consolidation:** `close_source.py` reports 8 of 25 read in order since S0527.

## Source similarity (K9)
- S0534 0.2% (S2221; compared with the 147 sources read before it, 2026-10-20); S0535 2.3% (S0530); S0552 0.3% (S0493); S0553 0.8% (S0168); S0536 empty.
