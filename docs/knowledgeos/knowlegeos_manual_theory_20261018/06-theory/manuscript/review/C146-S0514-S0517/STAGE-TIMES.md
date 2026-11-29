# C146 (S0514–S0517): stage times (K5 / C2) and dependency record (W10)

*Drafted as the fourth O-2 trial window. O-2 was rejected before the brief (the Governance Engineer's classification under TRIAL-DESIGN-O2 §9; the Principal, 2026-11-29); the ledger rows are rewritten as prose AG1–AG8, with no claim changed.*

| Stage | Start (UTC) | End (UTC) |
|---|---|---|
| W10 dependency record, open forks included, before the window | 2026-11-29T08:16Z | 2026-11-29T08:16Z (`W10-DEPENDENCY.md`, `d0fef22af`) |
| Reading (S0514's start to S0517's close; `close_source.py` events; during C145's review, W9) | 2026-11-29T08:16:25Z | 2026-11-29T08:17:16Z (READ-LOG) |
| Drafting (during C145's review, W9) | 2026-11-29T08:17Z | 2026-11-29T08:19Z |
| Rework (W9, after C145's settlement `0ff1df966` and the Principal's O-2 decision) | 2026-11-29T08:45Z (the first rework script's save) | 2026-11-29T08:52Z |
| Reviewer step 1 | 2026-11-29T08:53Z (dispatch; BRIEF-W-STEP1.md, `1973973da`) | 2026-11-29T08:56Z (the inventory's save; harness: 170,300 ms, 9 tool calls) |
| Reviewer step 2 | 2026-11-29T08:57Z (BRIEF-W-STEP2.md) | 2026-11-29T09:08Z (REVIEW-REPORT.md; harness: 683,712 ms, 46 tool calls) |
| Settlement | 2026-11-29T09:08Z | 2026-11-29T09:11Z (SETTLEMENT.md and the settlement commit) |
| Gate wait (the Principal's decision on O-2, asked at C145's settlement) | 2026-11-29T08:32Z | before 08:45Z (the answer's minute is not recorded) |

## Notes
- *Each of S0514–S0517 was read whole between its start and close events; the four fall within 51 seconds of tool time.*
- **Quotations:** 40 checked by script against the four sources (±2 lines); one mismatch corrected before commit.
- **Ledger:** row L6's home was first §8.126 C2, the error C144 W-01 had just found (it concerns authorization, not confidence); replaced by §8.51 C5 before commit.

## O-2 measures (TRIAL-DESIGN §4), at draft
- Section length: 139 lines (`wc -l`). Prose claims: C1–C3. Agreement-ledger rows: 8 (L1–L8).
- **After the rejection:** no O-2 measures are taken further. At the brief: 143 lines; prose claims C1–C3; prose agreements AG1–AG8 (§8.140.3).

## Open questions and forks (W10 / C1)
- Recorded before the window with the open forks; every item is independent. Checked against the draft in its header:
  - **Reached as input, in prose:** T9-14, F37, F13, F6, T9-21 with I-7, T9-15; F12, F9, F15 and F23 marginally.
  - **Not reached:** item 3 (ii), T9-08, T10-11, F22, F24, F19.
- **Consolidation:** `close_source.py` reports 15 of 25 read in order since S0502.

## Source similarity (K9)
- S0514 0.1% (S0402); S0515 0.6% (S0514); S0516 0.4% (S0383); S0517 0.8% (S0430). Recorded in `tmp/corpus-reading/SOURCE-SIMILARITY.tsv`.

## Rework (after C145's settlement)
- **O-2 rejected:** ledger rows L1–L8 rewritten as prose agreements AG1–AG8; each keeps its source lines, homes and qualification.
- **C145's lessons applied:**
  - identity's divergence restricted to acts, whose identity §9.16 L93 derives from content; an evidence entry's identity is a generic clause (§9.18 L232–234) whose derivation is not stated there;
  - §8.126 C2 removed as a home for uncertainty measures (C144 W-01); §8.136 C3 kept;
  - the falsification lenses (S0514 L184–204) added as placement by subject, against RESEARCH-PURPOSE L49–54's three questions (C145 W-01), with T9-03 recorded as reached;
  - S0517's truth-status slot added, as §8.139 C1;
  - T0-07 mapped;
  - the arrow chains enumerated and each routed to a place that holds it (C145 W-17; STEP8-AND-CHECKS.md).
- **Quotations:** 45 by script (±2 lines); 44 match, and one (S0514 L115–119, a four-item list joined by " / ") was checked by hand.
