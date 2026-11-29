# C144 (S0508): stage times (K5 / C2) and dependency record (W10)

*The second O-2 trial window.*

| Stage | Start (UTC) | End (UTC) |
|---|---|---|
| W10 dependency record, before the window | 2026-11-29T07:33Z | 2026-11-29T07:33Z (`W10-DEPENDENCY.md`, `5f83693bd`) |
| Reading (S0508's start to its close; `close_source.py` events; during C143's review, W9) | 2026-11-29T07:33:42Z | 2026-11-29T07:34:23Z (READ-LOG) |
| Drafting (during C143's review, W9) | 2026-11-29T07:34Z | 2026-11-29T07:37Z |
| Rework (W9, after C143's settlement `eec0db16c`) | 2026-11-29T07:50Z | 2026-11-29T07:52Z |
| Reviewer step 1 | 2026-11-29T07:52Z (dispatch; BRIEF-W-STEP1.md) | 2026-11-29T07:55Z (the inventory's save; harness: 145,508 ms, 10 tool calls) |
| Reviewer step 2 | 2026-11-29T07:56Z (BRIEF-W-STEP2.md) | 2026-11-29T08:07Z (REVIEW-REPORT.md; harness: 683,330 ms, 51 tool calls) |
| Settlement | 2026-11-29T08:07Z | 2026-11-29T08:10Z (SETTLEMENT.md and the settlement commit) |
| Gate wait | – | – |

## Notes
- **Reading.** S0508's distinct text was read whole: L1–1588 and L2609–3336. L1589–2608 is a verbatim copy of L566–1585: 1,019 identical lines, the last line differing by a trailing space. It was checked by line comparison, not reread; the section header records this.
- **Depth.** Judged full: the PlantUML blocks sit inside argued prose, so v1.4 §3's skim does not apply to the file.
- **Quotations.** All 38 quotations were checked by script (±2 lines); 0 mismatches. One quotation with nested quote marks was rewritten as a paraphrase.
- **Ledger.** A row (L12) whose home I had not read before writing it was removed before commit (O-2 §1: every home read before the row is written).

## O-2 measures (TRIAL-DESIGN §4), at draft
- Section length 145 lines at draft, 149 after rework (`wc -l`); prose claims C1–C3; agreement-ledger rows 11 at draft (L1–L11), 11 after rework (L9 moved to prose, L12 added).

## Open questions (W10 / C1)
- Recorded before the window in `W10-DEPENDENCY.md`; every item is independent. Checked against the draft in its header:
  - **Input only, in prose (C2, C3):** item 3 (ii), D-05's I2, T9-21 with I-7, and G7.
  - **Not reached:** T9-14, T9-08 and T10-11.
- **Consolidation:** `close_source.py` reports 6 of 25 read in order since S0502.

## Source similarity (K9)
- S0508 0.2% (S0507). Recorded in `tmp/corpus-reading/SOURCE-SIMILARITY.tsv`.
