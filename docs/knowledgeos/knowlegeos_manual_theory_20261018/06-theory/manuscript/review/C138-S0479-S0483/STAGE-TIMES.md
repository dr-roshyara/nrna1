# C138 (S0479–S0483): stage times (K5 / C2) and dependency record (W10)

| Stage | Start (UTC) | End (UTC) |
|---|---|---|
| Reading (S0479's start to S0483's close; `close_source.py` events) | 2026-11-28T22:35:09Z | 2026-11-28T22:36:42Z (READ-LOG) |
| Drafting (to the draft's commit `d93d12ba1`; after the consolidation S0453–S0477 settled, no window under review) | 2026-11-28T22:36:42Z | about 2026-11-28T22:42:53Z (the step-1 brief's file time) |
| Reviewer step 1 | about 2026-11-28T22:42:53Z | 2026-11-28T22:46:18Z |
| Reviewer step 2 | 2026-11-28T22:46:43Z | 2026-11-29 (the report's save) |
| Settlement | 2026-11-29 | 2026-11-29 |
| Gate wait | – | – |

## Notes
- W's step-1 disclosure: recent commit subjects named §8.132 as the section for these sources; W did not open it (STEP1-INVENTORY §0).
- *`close_source.py` events record when each source was opened and closed. Each of S0479–S0483 was read whole between its start and its close event; the five fall within 93 seconds of tool time.*
- W9: C139's sources (S0484, S0485, S0486, S0488) were read during this review, and §8.133 drafted (not committed); it is out of this review's scope and not on the step-2 copy list.

## Open questions (W10 / C1)
- **Item 3 (ii), enforcement (§9.23.6):** independent.
- **D-05:** no field tested; carry item 4 touched in direction only (C1). **T10-11:** not reached.
- **T9-14, T9-08:** checked, not decided (C1).
- **Consolidation:** the first window of S0478–S0502; `close_source.py` reports 5 of 25 read in order.

## Source similarity (K9)
- S0479 0.3% (S0416); S0480 0.3% (S0534); S0481 0.3% (S0187); S0482 0.4% (S0369); S0483 0.5% (S0469). Recorded in `tmp/corpus-reading/SOURCE-SIMILARITY.tsv`.
