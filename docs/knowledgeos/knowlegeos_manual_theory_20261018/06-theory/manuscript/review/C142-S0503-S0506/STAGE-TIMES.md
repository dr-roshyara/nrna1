# C142 (S0503–S0506): stage times (K5 / C2) and dependency record (W10)

| Stage | Start (UTC) | End (UTC) |
|---|---|---|
| W10 dependency record, before the window | 2026-11-29T06:06Z | 2026-11-29T06:07Z (`W10-DEPENDENCY.md`, commit `bb513eafc`) |
| Reading (S0503's start to S0506's close; `close_source.py` events) | 2026-11-29T06:07:31Z | 2026-11-29T06:08:11Z (READ-LOG) |
| Drafting (to the draft's commit; the consolidation S0478–S0502 settled, no window under review) | 2026-11-29T06:08Z | 2026-11-29T06:12Z (the draft's file time) |
| Rework before step 2 (pipelines enumerated; STEP8) | 2026-11-29T06:58Z | 2026-11-29T07:00Z (`b7bd48d81`) |
| Reviewer step 1 | 2026-11-29T06:57Z (dispatch; BRIEF-W-STEP1.md) | 2026-11-29T07:01Z (the inventory's save; harness: 162,741 ms, 10 tool calls) |
| Reviewer step 2 | 2026-11-29T07:01Z (BRIEF-W-STEP2.md) | 2026-11-29T07:13Z (REVIEW-REPORT.md; harness: 721,755 ms, 59 tool calls) |
| Settlement | 2026-11-29T07:13Z | 2026-11-29T07:18Z (SETTLEMENT.md and the settlement commit) |
| Gate wait | – | – |

## Notes
- *`close_source.py` events record when each source was opened and closed. Each of S0503–S0506 was read whole between its start and close events. The four fall within 40 seconds of tool time.*
- After drafting I checked the quotations by script against the source lines (59 quotations, ±2 lines). Five formatting mismatches were corrected: LaTeX spacing, markdown bold, and a code-block line break; two are now marked "in meaning". One home was corrected before commit: the draft first said that a non-admitted kind is "refused at append"; §9.13 L52 says such a record "is outside D until its clause is defined".
- No read-ahead before the draft's commit.

## Open questions (W10 / C1)
- Recorded before the window in `W10-DEPENDENCY.md`. Every item there is **independent**, and the draft confirms it:
  - **Item 3 (ii):** independent; no claim rests on who covers evidence entries.
  - **D-05:** S0503's transition reasons are input to I2 only.
  - **T9-21 and I-7:** reached by S0503 L533–537; recorded as required and not admitted, not decided.
  - **G7:** S0505 L777–783 is input to the mode of knowing.
  - **T9-14, T9-08 and T10-11:** not reached.
- **Consolidation:** `close_source.py` reports 4 of 25 read in order since S0502.

## Source similarity (K9)
- S0503 0.6% (S0500); S0504 0.9% (S0503); S0505 0.7% (S0409); S0506 0.4% (S0463). Values are the tool's highest containment. Recorded in `tmp/corpus-reading/SOURCE-SIMILARITY.tsv`.
