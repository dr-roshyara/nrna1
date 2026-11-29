# C139 (S0484–S0488): stage times (K5 / C2) and dependency record (W10)

| Stage | Start (UTC) | End (UTC) |
|---|---|---|
| Reading (S0484's start to S0488's close; `close_source.py` events; during C138's review, W9) | 2026-11-28T22:43:18Z | 2026-11-28T22:44:02Z (READ-LOG) |
| Drafting (during C138's review, W9) | 2026-11-28 | 2026-11-28 |
| Rework (W9, after C138's settlement `d834d70c9`) | 2026-11-29 | 2026-11-29 (the draft's commit `1e126fd55`) |
| Reviewer step 1 | 2026-11-29T00:42Z (BRIEF-W-STEP1.md) | 2026-11-29T02:39:53Z (the second hand-back's save; the first save's time was overwritten) |
| Reviewer step 2 | 2026-11-29T02:40Z (BRIEF-W-STEP2.md) | 2026-11-29T02:50Z (REVIEW-REPORT.md) |
| Settlement | 2026-11-29T02:50Z | 2026-11-29T03:08Z (SETTLEMENT.md) |
| Gate wait | – | – |

## Notes
- *End times completed to the minute on 2026-11-29 from file times (the Principal's instruction); file times are the save times of the named files, in UTC.* **Reviewer run time (logged by the harness, not a lane measure):** Logged for the reviewer agent (cumulative): 6,890,497 ms after step 1 (10 tool calls); 6,970,117 ms after the resume caused by the Principal's "continue" (the same inventory handed back again); 7,618,253 ms after step 2. Step 2's share by difference: about 648,136 ms (10.8 min). Step 1's logged time (about 115 min for 10 tool calls) is not explained by the tool work; the log does not say what filled it.
- W's step-1 disclosure: recent commit subjects named §8.133 as the draft for this window; W did not open it (STEP1-INVENTORY, disclosure).
- The user's "continue" reached W after its first hand-back; W handed back the same inventory with a status note and one disclosure line. The saved inventory is the second hand-back (sha256 in SHA256-STEP1.txt).
- *Each of S0484–S0488 was read whole between its start and close events.*
- W9: C140's sources (S0490, S0492–S0496) were read during this review, and §8.134 drafted (not committed); it is out of this review's scope and not on the step-2 copy list.

## Open questions (W10 / C1)
- **Item 3 (ii), enforcement (§9.23.6):** independent.
- **D-05:** no field tested; validity periods for evidence touched as the recorded gap (C3). **T10-11:** not reached.
- **T9-14, T9-08:** not reached.
- **Consolidation:** the second window of S0478–S0502; `close_source.py` reported 9 of 25 after C139's sources.

## Source similarity (K9)
- S0484 0.6% (S0471); S0485 0.5% (S1375); S0486 0.6% (S0303); S0488 0.4% (S0397). Recorded in `tmp/corpus-reading/SOURCE-SIMILARITY.tsv`.
