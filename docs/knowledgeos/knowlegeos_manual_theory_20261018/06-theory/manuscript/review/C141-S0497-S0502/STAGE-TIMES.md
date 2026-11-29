# C141 (S0497–S0502): stage times (K5 / C2) and dependency record (W10)

| Stage | Start (UTC) | End (UTC) |
|---|---|---|
| Reading (S0497's start to S0502's close; `close_source.py` events; during C140's review, W9) | see READ-LOG | see READ-LOG |
| Drafting (during C140's review, W9) | 2026-11-29 | 2026-11-29 |
| Rework (W9, after C140's settlement `b3db2ec93`) | 2026-11-29 | 2026-11-29 (the draft's commit `bfc2fbdcc`) |
| Reviewer step 1 | 2026-11-29T03:28Z (BRIEF-W-STEP1.md) | 2026-11-29T03:31:41Z (the inventory's save) |
| Reviewer step 2 | 2026-11-29T03:32Z (BRIEF-W-STEP2.md) | 2026-11-29T03:42Z (REVIEW-REPORT.md) |
| Settlement | 2026-11-29T03:42Z | 2026-11-29T03:45Z (SETTLEMENT.md) |
| Gate wait | – | – |

## Notes
- *End times completed to the minute on 2026-11-29 from file times (the Principal's instruction); file times are the save times of the named files, in UTC.* **Reviewer run time (logged by the harness, not a lane measure):** Logged for the reviewer agent (cumulative): 186,634 ms after step 1 (10 tool calls); 576,005 ms after step 2 (34 tool calls). Step 2's share by difference: about 389,371 ms (6.5 min).
- W's step-1 disclosure: the commit subject naming §8.135 was seen; W did not open the draft. W noted the source label "EP-01" against the estate's label in its starting context.
- *Each of S0497–S0502 was read whole between its start and close events.*
- No read-ahead: S0502 closes the range S0478–S0502; the consolidation gate follows C141's settlement.

## Open questions (W10 / C1)
- **Item 3 (ii), enforcement (§9.23.6):** independent.
- **D-05:** no field tested; G7 (the route of knowing) recorded (C1). **T9-15:** input, one voice (C1).
- **T9-14, T9-08:** not reached.
- **Consolidation:** S0502 closes the range S0478–S0502; `close_source.py` reports 21 of 25 (S0478, S0487, S0489, S0491 not on the allowed list).

## Source similarity (K9)
- S0497 0.0% (S0274); S0498 0.4% (S0456); S0499 0.5% (S0494); S0500 0.7% (S0429); S0501 0.3% (S0500); S0502 0.5% (S0499). Recorded in `tmp/corpus-reading/SOURCE-SIMILARITY.tsv`.
