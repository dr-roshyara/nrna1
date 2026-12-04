# Baseline: cost and quality per window, C194–C198 (Rulebook v1.6, long sessions)

| Field | Value |
|---|---|
| Status | **The Governance Engineer's baseline**, on the Principal's request of 2026-12-04 ("yes, write the baseline"). Purpose: to judge the fresh-session practice decided 2026-12-04T07:29:14Z (`d5b8dff37`) on evidence, cost **and** quality. It changes no rule and decides nothing |
| Prepared by | the Governance Engineer, 2026-12-04 |
| Check | `03-methodology/checks/check_cost_quality_baseline.py` (B1–B3), committed before this note (`5661c0e04`); B2 ties every quality figure to a phrase in the committed verifier report and its sha256; B3 recomputes every token figure from the local session records |

**Labels.** **[V]** from the records · **[I]** interpretation · **[U]** not established.

## Method

- **Quality** is what the verifiers find, per window: the rows a verifier judged, how many it found **faithful in part**, and how many **not faithful**, taken from each report's own summary. A lower share in part means the settlement reached the verifier in better shape. Also counted: the Principal decisions a window needed after its second verifier (decision record addenda).
- **Cost** is the weighted tokens of one **settlement cycle**: everything the lane spent between one settlement commit and the next (the Professor's session, its agents, and the verifiers), from the local session records. The GE's own session is not counted (it mixes lane and other work). Weights, assumed: input x1, cache writes x1.25, cache reads x0.1, output x5. A cycle is measured the same way whatever sessions run in it, so it stays comparable after the change to fresh sessions.

## Quality

| Window | Verifier | Rows | In part | Not faithful | Share in part |
|---|---|---|---|---|---|
| C194 | V1 | 24 | 4 | 0 | 17% |
| C194 | V2 | 5 | 2 | 0 | 40% |
| C195 | V1 | 38 | 12 | 0 | 32% |
| C195 | V2 | 12 | 4 | 0 | 33% |
| C196 | V1 | 49 | 15 | 0 | 31% |
| C196 | V2 | 19 | 4 | 0 | 21% |
| C197 | V1 | 84 | 21 | 0 | 25% |
| C197 | V2 | 33 | 7 | 0 | 21% |
| C198 | V1 | 63 | 16 | 0 | 25% |
| C198 | V2 | 29 | 2 | 0 | 7% |
| C199 | V1 | 70 | 19 | 0 | 27% |

Principal decisions after V2: C194 1 (13:40:00Z), C195 1 (17:35:52Z), C196 2 (18:59:12Z, 19:04:39Z), C197 1 (22:11:42Z), C198 1 (06:30:44Z).

**[V] Baseline quality:** V1 finds 17–32% of rows in part (C194–C199; middle value 26%); V2 7–40%, falling from C196 on; **no row has been judged not faithful** in any window.

## Cost

| Cycle | Ends with | Weighted tokens |
|---|---|---|
| C194 cycle | C194 settled 13:52:29Z (from v1.6 in force, 11:46:11Z) | 7.8 M |
| C195 cycle | C195 settled 17:46:35Z | 9.8 M |
| C196 cycle | C196 settled 19:07:38Z | 9.1 M |
| C197 cycle | C197 settled 22:21:35Z | 9.2 M |
| C198 cycle | C198 settled 2026-12-04T06:40:19Z | 10.1 M |

**[V] Baseline cost:** 7.8–10.1 M per settlement cycle, 9.2 M on average, rising slowly as the Professor's session grew.

## How the comparison is read

- **Compare from the C200 cycle on.** The C199 cycle still runs in the long sessions; fresh sessions begin after C199's settlement commit.
- **Cost saved [I]:** cycles below 7.8 M (the baseline's lowest) for three windows in a row.
- **Quality held [I]:** in each of three windows, V1's share in part at most 32% and V2's at most 40% (the baseline's highest), and no row not faithful.
- **Quality warning:** any row not faithful, or two of three windows above those shares. The GE then reports to the Principal, who may return to long sessions; the GE does not decide.

## Limits

- Five settled windows: a small sample. Windows differ in difficulty and size, so a single window above or below the band means little.
- Verifiers count rows differently (sub-rows, groups); the share in part compares only roughly.
- Other changes fall in the same period and confound the comparison: the V2 standing default (07:15:22Z) cuts decisions; the citation tool's fix (`2ff36d820`); the Professor's growing practice.
- The C194 cycle begins at v1.6's activation and includes start-up work; the weights are assumed, not prices.
- The GE's own session is not measured here; the GE's fresh sessions are judged by the same cycles only indirectly.

**Traceability:** decision 2026-12-04T07:29:14Z (`d5b8dff37`); time and tokens note `ANALYSIS-TIME-PER-STAGE-C194-C199-20261204.md` (`5c1016940`); check `5661c0e04`.
