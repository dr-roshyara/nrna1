# C140 (S0490–S0496): stage times (K5 / C2) and dependency record (W10)

| Stage | Start (UTC) | End (UTC) |
|---|---|---|
| Reading (S0490's start to S0496's close; `close_source.py` events; during C139's review, W9) | see READ-LOG | see READ-LOG |
| Drafting (during C139's review, W9) | 2026-11-29 | 2026-11-29 |
| Rework (W9, after C139's settlement `ce5a55879`) | 2026-11-29 | 2026-11-29 (the draft's commit `dd33222cc`) |
| Reviewer step 1 | 2026-11-29 (after `dd33222cc`) | 2026-11-29T03:13:21Z (the inventory's save) |
| Reviewer step 2 | 2026-11-29T03:13:21Z | 2026-11-29 (the report's save) |
| Settlement | 2026-11-29 | 2026-11-29 |
| Gate wait | – | – |

## Notes
- W's step-1 disclosure: the commit subject naming §8.134 was seen; W did not open the draft.
- *Each of S0490 and S0492–S0496 was read whole between its start and close events.*

## Open questions (W10 / C1)
- **Item 3 (ii), enforcement (§9.23.6):** independent.
- **D-05:** no field tested; validity periods for evidence touched as the recorded gap (C1). **I-7 / T9-21:** reached, not decided (C1).
- **T9-14, T9-08:** not reached.
- **Consolidation:** the third window of S0478–S0502; `close_source.py` reports 15 of 25.

## Source similarity (K9)
- S0490 2.2% (S0577; later in index order; read 2026-10-19); S0492 0.7% (S0406); S0493 0.5% (S0438); S0494 0.9% (S0493); S0495 0.5% (S0494); S0496 0.6% (S0495). Recorded in `tmp/corpus-reading/SOURCE-SIMILARITY.tsv`.
