# Evidence note: window size, cost and verifier quality, C194–C200 (Rulebook v1.6)

| Field | Value |
|---|---|
| Status | **The Governance Engineer's evidence note**, on the Principal's instruction of 2026-12-04T08:10:52Z ("yes prepare the evidence note now and if possible encrease in next span."). Input to V17-15 (bigger windows) at the S0723 consolidation. It changes no rule and decides nothing: Rulebook v1.6 §3 (at most 5 sources within about 4,000 lines) stays in force until v1.7 is approved, synchronised and activated |
| Prepared by | the Governance Engineer (session nrna1-b0), 2026-12-04 |
| Check | `03-methodology/checks/check_window_size_evidence.py` (N1–N5), committed before this note (`20804d171`). N2 recomputes sources and lines from the read log; N3 ties V1 figures to the baseline note; N4 recomputes every statistic from the table below; N5 recomputes the tokens from the local session records |

**Labels.** **[V]** from the records · **[I]** interpretation · **[U]** not established.

## Method

- **Window size:** the sources each window read and their lines, from `tmp/corpus-reading/READ-LOG-CHRONO-20261018.tsv` (rows logged from 2026-12-03, the v1.6 span).
- **Cost:** the weighted tokens of each settlement cycle, by the baseline note's method (`BASELINE-COST-QUALITY-C194-C198-20261204.md`; weights assumed: input x1, cache writes x1.25, cache reads x0.1, output x5). C199's cycle is added: 2026-12-04T06:40:19Z (C198 settled) to 07:54:27Z (C199 settled, `8a8842408`), the last cycle in the long sessions.
- **Quality:** the first verifier's (V1's) rows and rows faithful in part, from the baseline note.
- **Statistics:** Pearson correlations, and a least-squares fit of tokens on lines, cost = fixed part + per-line part. Six windows; descriptive only.

## The data

| Window | Sources | Lines | Tokens (cycle) | V1 rows | V1 in part |
|---|---|---|---|---|---|
| C194 | 5 | 1,793 | 7.8 M | 24 | 4 |
| C195 | 5 | 3,529 | 9.8 M | 38 | 12 |
| C196 | 1 | 5,677 | 9.1 M | 49 | 15 |
| C197 | 5 | 2,719 | 9.2 M | 84 | 21 |
| C198 | 5 | 2,686 | 10.1 M | 63 | 16 |
| C199 | 2 | 2,899 | 10.2 M | 70 | 19 |
| C200 | 2 | 3,059 | — | — | — |

C200 is not settled; its cycle is the first in fresh sessions (decision 07:29:14Z) and is judged against the baseline, not used here.

## Findings

1. **[V] Cost hardly moves with size.** Lines per window vary widely (`cv(lines) = 0.41`; 1,793 to 5,677) while cycle tokens barely vary (`cv(tokens) = 0.10`; 7.8 to 10.2 M). `r(tokens, lines) = 0.19`; `r(tokens, sources) = -0.18`. C196, one source of 5,677 lines, cost less than C198, five sources of 2,686.
2. **[V] The fit puts almost all cost in the fixed part.** Least squares: `fit intercept (M) = 8.95` per window, plus about 0.13 M per 1,000 lines; the `fixed share at mean lines = 0.96`. [I] The cost is paid per window (briefs, two review steps, two verifiers, string checks, settlement), not per line read.
3. **[V] The number of V1 rows does not grow with size:** `r(V1 rows, lines) = 0.00`. C197 (2,719 lines) had the most rows (84).
4. **[V] But the share of rows in part rises with size:** `r(V1 share in part, lines) = 0.76` (0.71 without C194, the smallest window). **[I]** A warning sign that bigger windows reach the verifier in worse shape, not proof: with six windows a correlation of 0.76 is not significant at the usual 5% level (two-sided critical value about 0.81), and C194 was v1.6's first window.

## What a larger window would save [I]

- The v1.6 span read 25 sources in 7 windows (C194–C200), about 22,400 lines. If cost per window stays at about 9.4 M (the mean), the span costs about 66 M.
- With a cap of **6,000 lines and up to 8 sources**, the same span would fit in about 4–5 windows: about 38–47 M, a saving of roughly 30–40%.
- The saving holds only if cost per window stays flat at the larger size. If bigger windows bring more correction rounds (finding 4), part of it is lost; this note cannot say how much **[U]**.

## The GE's recommendation for V17-15 (the Principal decides at S0723)

1. **Raise the window, as a trial:** at most **8 sources within about 6,000 lines** (from 5 and 4,000). Everything else in §3 stays: the same conversation and siblings first, the order of the limits (the first limit reached ends the window), up to 3 added sources.
2. **Keep the baseline's quality rule as the stop condition:** after each of the first three larger windows, V1's share in part at most 32% and V2's at most 40%, and no row not faithful. If two of three windows exceed this, or any row is not faithful, the GE reports to the Principal, who may return to the v1.6 limits.
3. **Measure tokens per source and per 1,000 lines, not per cycle,** so windows of different sizes can be compared.
4. **[I] Disagreement to note before acting:** the fresh-session practice is judged on three cycles from C200 on, and C200 is this span's only window. If larger windows start in the next span, the two changes overlap and their effects cannot be told apart. The GE recommends accepting this (the saving per window is far larger than any likely fresh-session effect), but the comparison will then judge **the combination**, and the record should say so.

## Limits

- Six settled windows: a small sample; the windows differ in difficulty, and the correlations are descriptive.
- **Cycles overlap windows:** from C195 on, the Professor read and drafted the next window inside the current cycle (for example, C197's sources were logged at 17:49Z, inside C196's cycle). A cycle's tokens are therefore not one window's own cost; over a span they add up correctly.
- No window was larger than about 5,700 lines; a fit beyond that size is an extrapolation.
- The weights are assumed, not prices. The GE's own session is not counted.
- Verifiers count rows differently; the share in part compares only roughly.

**Traceability:** the Principal's instruction 2026-12-04T08:10:52Z (`5c47bd540`); V17-15 (`03-methodology/RULEBOOK-v1.7-CANDIDATES.md`); decision 07:29:14Z (`d5b8dff37`); baseline note (`780a4b184`); check `20804d171`.
