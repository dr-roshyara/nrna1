# C147 (S0518–S0520): stage times (K5 / C2) and dependency record (W10)

*In prose (O-2 rejected before C146's brief; the Principal, 2026-11-29).*

| Stage | Start (UTC) | End (UTC) |
|---|---|---|
| W10 dependency record, open forks included, before the window | 2026-11-29T08:53Z | 2026-11-29T08:53Z (`W10-DEPENDENCY.md`, `559b0d355`) |
| Reading (S0518's start to S0520's close; `close_source.py` events; during C146's step 1, W9) | 2026-11-29T08:53:21Z | 2026-11-29T08:54Z (READ-LOG) |
| Drafting (during C146's review, W9) | 2026-11-29T08:57Z | 2026-11-29T08:59Z |
| Rework (W9, after C146's settlement `1fe7b37e7`) | 2026-11-29T09:12Z | 2026-11-29T09:14Z |
| Reviewer step 1 | 2026-11-29T09:14Z (dispatch; BRIEF-W-STEP1.md, `ccd7dde13`) | 2026-11-29T21:02Z (the inventory's save; the first run stopped on an API usage limit after S0518 L1–560; resumed at 20:59Z; harness for the resumed run: 152,568 ms, 4 tool calls) |
| Reviewer step 2 | 2026-11-29T21:03Z (BRIEF-W-STEP2.md) | 2026-11-29T21:12Z (REVIEW-REPORT.md; harness: 523,114 ms, 38 tool calls) |
| Settlement | 2026-11-29T21:12Z | 2026-11-29T21:14Z (SETTLEMENT.md and the settlement commit) |
| Gate wait | – | – |

## Notes
- *Each of S0518–S0520 was read whole between its start and close events; the three fall within about 41 seconds of tool time (S0518 L1–1,107 and S0520 L1–579 in one read each; S0519 in two consecutive reads, L1–730 and L731–1,446).*
- **Duplicate:** `diff` of S0518 L702–1107 against S0516 reports no difference; S0518's second part is counted once (§8.22 C1).
- **Quotations:** 59, checked by script against the sources (±2 lines). Two mismatches were corrected before commit (a quotation joined across a fence; a line-split formula given without its breaks); one quotation repeated in an Int bullet was matched by hand against the record quotation of the same lines. One quotation containing an outside author's name was shortened before commit.
- **Section length:** 150 lines (`wc -l`). Prose claims C1–C3.

## Open questions and forks (W10 / C1)
- Recorded before the window with the open forks; every item is independent. Checked against the draft in its header:
  - **Reached as input, in prose:** D-05 (the field minimality of Req's core), T9-03, F13, F37, T9-14, T9-15, T9-21 with I-7; F15 and F22 marginally.
  - **Not reached:** item 3 (ii), F36, F9, F12, F23, F24, F19, F6, T0-07, G7, T9-08, T10-11.
- **Consolidation:** `close_source.py` reports 18 of 25 read in order since S0502.

## Source similarity (K9)
- S0518 43.1% (S0516); S0519 0.5% (S0517); S0520 0.3% (S0399).
- **K9 rows** appended to `tmp/corpus-reading/SOURCE-SIMILARITY.tsv` at drafting, stamped with the tool runs' minute (08:54Z).

## Rework (after C146's settlement)
- C146 W-01 (identity for every entry), W-02 (divergence grounded in D's fields), W-19 (§9.20 Th3 dropped), W-09 (trivial case for must-nevers) and W-15 (▼ counted; modality and anchors routed) applied. Quotations 63 by script, 61 match and two by hand. Section length 154 lines.

*Correction at settlement (W-16): the notes' "59 quotations" and "150 lines" were taken at draft; at the brief they were 63 and 154 (rework section).*
