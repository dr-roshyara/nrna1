# C148 (S0521–S0525): stage times (K5 / C2) and dependency record (W10)

*In prose.*

| Stage | Start (UTC) | End (UTC) |
|---|---|---|
| W10 dependency record, open forks included, before the window | 2026-11-29T09:14Z | 2026-11-29T09:14Z (`W10-DEPENDENCY.md`; committed at 20:59Z, `e85497a5c`, after a path error left it uncommitted) |
| Reading (S0521's start to S0525's close; `close_source.py` events; while C147 awaited its review, W9) | 2026-11-29T20:59:27Z | 2026-11-29T21:00Z (READ-LOG) |
| Drafting (W9) | 2026-11-29T21:00Z | 2026-11-29T21:04Z |
| Rework (W9, after C147's settlement `d1863902b`) | 2026-11-29T21:13Z (after the C147 settlement commit) | 2026-11-29T21:15Z |
| Reviewer step 1 | 2026-11-29T21:16Z (dispatch; BRIEF-W-STEP1.md, `6fbfdb814`) | 2026-11-29T21:19Z (the inventory's save; harness: 163,292 ms, 11 tool calls) |
| Reviewer step 2 | 2026-11-29T21:20Z (BRIEF-W-STEP2.md) | 2026-11-30T00:41Z (REVIEW-REPORT.md; harness: 12,117,911 ms, 35 tool calls, for steps 1–2 together; not decomposed into review work and idle time) |
| Settlement | 2026-11-30T00:41Z | 2026-11-30T00:44Z (SETTLEMENT.md and the settlement commit) |
| Gate wait | – | – |

## Notes
- *Each of S0521–S0525 was read whole between its start and close events; the five fall within about 50 seconds of tool time (S0521 and S0523 in two consecutive reads each).*
- **Between the W10 record (09:14Z) and the reading (20:59Z)** the session was idle; no source was opened in between (START-TIMES).
- **S0524** is a partial terminal capture of the review that S0525 writes up (K9 8.7%); counted with S0525.
- **Quotations:** 47, checked by script against the five sources (±2 lines); one bracketed alteration was restored to the source's words before commit.
- **Section length:** 142 lines (`wc -l`). Prose claims C1–C3.
- **K9 rows** appended to `tmp/corpus-reading/SOURCE-SIMILARITY.tsv`, stamped with the tool runs' minute (21:00Z).

## Open questions and forks (W10 / C1)
- Recorded before the window with the open forks; every item is independent. Checked against the draft in its header:
  - **Reached as input, in prose:** D-05 (I2's recording time, and the field minimality of Req's core; the time clause waits on D-05), T9-03, T9-15, F22 with T10-11, F9, F12, F15; F36 by "what no regime overrides".
  - **Not reached:** item 3 (ii), F13 beyond lists, F37, T9-14, F23, F24, F19, F6, T0-07, T9-21, G7, T9-08.
- **Consolidation:** `close_source.py` reports 23 of 25 read in order since S0502.

## Source similarity (K9)
- S0521 0.6% (S0513); S0522 0.6% (S0436); S0523 0.4% (S0521); S0524 0.4% (S0523); S0525 8.7% (S0524).

## Rework (after C147's settlement)
- C147 W-01 (hedges; kernel homonym), W-02 (§8.89 C5, §2.8), W-21 ((v) by analogy; D's kinds), W-14 (one tag per object) and W-16 (arrow sites as sites) applied. Quotations 50 by script, all match. Section length 144 lines.

*Correction at settlement (W-22 (b)): the notes' "47 quotations" and "142 lines" were taken at draft; at the brief they were 50 and 144 (rework section).*
