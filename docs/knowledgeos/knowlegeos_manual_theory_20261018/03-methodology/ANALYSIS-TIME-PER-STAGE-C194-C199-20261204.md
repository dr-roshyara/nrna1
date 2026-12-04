# Analysis: time per stage, windows C194–C199 (Rulebook v1.6)

| Field | Value |
|---|---|
| Status | **The Governance Engineer's evidence note**, on the Principal's decision of 2026-12-04T06:17:30Z ("The GE writes an evidence note on time per stage for C194–C199 before S0723, with its method and limits"). It changes no rule; Rulebook v1.6 stays frozen. **It decides nothing** |
| Prepared by | the Governance Engineer, 2026-12-04, for the S0723 consolidation |
| Check | `03-methodology/checks/check_time_per_stage_note.py` (T1–T3), committed before this note; T3 recomputes every figure below |

**Labels.** **[V]** from the records · **[I]** interpretation · **[U]** not established.

## Method

For each window, ten stamps (UTC): from its `STAGE-EVENTS.tsv`, the first row of each kind — `w10` (start), `draft`, `brief1`/`step1` (W1 commissioned), `review`/`step2` received or saved, `settle`/`handoff` (settlement handed to the GE); from git, the commit that **added** `VERIFIER-COMMISSION-V1.md`, `VERIFIER-REPORT-V1.md`, `VERIFIER-COMMISSION-V2.md`, `VERIFIER-REPORT-V2.md` and `SETTLEMENT.md` (the settlement commit). Each column is the minutes between two neighbouring stamps, rounded.

## Minutes per stage

| Window | Read + draft | Waiting for W1 | W1 review | Settlement | GE scope check | V1 | Corrections + GE check | V2 | Decision + status lines + commit | Total |
|---|---|---|---|---|---|---|---|---|---|---|
| C194 | 10 | 0 | 11 | 11 | 2 | 7 | 7 | 4 | 35 | 88 |
| C195 | 11 | 1 | 12 | 9 | 29 | 9 | 30 | 5 | 127 | 233 |
| C196 | 13 | 181 | 13 | 10 | 2 | 10 | 28 | 7 | 9 | 273 |
| C197 | 9 | 72 | 12 | 8 | 12 | 12 | 125 | 10 | 14 | 272 |
| C198 | 10 | 184 | 12 | 8 | 5 | 10 | 437 | 9 | 15 | 690 |
| C199 | 9 | 460 | 15 | 18 | 3 | — | — | — | — | not settled (V1 running) |

## Findings

1. **[V] The working stages are short and steady.** Reading and drafting take 9–13 minutes, W1 11–15, settlement 8–18, V1 7–12, V2 4–10. Together about 60–80 minutes per window.
2. **[V] Most elapsed time is waiting, not work.** "Waiting for W1" (a drafted window held until the window before it is settled, W9) is 72–460 minutes from C196 on; the corrections stage after V1 is 7–437 minutes.
3. **[I] The long corrections stages are not correction work.** C198's 437 minutes span the night (V1 report 22:59Z, V2 commission 06:16Z); C197's 125 minutes include the first correction round under v1.6's two-verifier rule. C195's 127 minutes after V2 are **[U]**: the records do not say why.
4. **[I] Under v1.6 a window costs about 1.5–4.5 hours elapsed** (C194–C197), against 12–20 minutes per window under v1.4 (`ANALYSIS-WINDOW-TIMES-AND-SAVINGS-20261103.md` §1). The added stages (V1, corrections, V2) take about 25–50 minutes of work; the rest is serial waiting, because only one window is settled at a time.
5. **[I] For the v1.7 agenda (not a proposal):** the cost to examine is the serial queue (W9 plus control 2), not the length of any one stage.

## Tokens per span

Added on the Principal's request of 2026-12-04 ("yes, add it to the note"), after the GE first answered "more costly" from elapsed time alone; that answer was wrong for tokens.

**Method.** Token counts from the local session records only (nothing sent anywhere), counted once per model reply. Two spans of 25 sources each, both read to the gate: **v1.5**, S0651–S0684 (C186–C192 settled, C193 interrupted, consolidation and handover included); **v1.6**, S0685–S0723 up to 2026-12-04T07:20:46Z (C194–C198 settled, C199 in verification, C200 drafted; no consolidation yet). One figure per row, in millions of input-token equivalents, with **assumed** weights: plain input x1, output x5, cache writes x1.25, cache reads x0.1. The weights are an assumption about relative price, not a bill; no money figure is given.

| Row | Weighted tokens | |
|---|---|---|
| v1.5 Professor session | 24.9 M | |
| v1.5 Professor agents | 45.8 M | drafting helpers and W1 reviewers (24 agents) |
| v1.6 Professor session | 30.8 M | |
| v1.6 Professor agents | 8.8 M | W1 reviewers (6 agents) |
| v1.6 verifiers V1 and V2 | 12.0 M | commissioned by the GE; C199's V1 counted only up to the cut-off |

**Findings.**
1. **[V] The Professor's cost fell by about 44%** (70.7 M to 39.6 M per 25 sources so far): v1.6's Professor started far fewer agents, which outweighs the session's own growth.
2. **[V] With the verifiers, the v1.6 span so far costs 51.6 M**, against 70.7 M for the whole v1.5 span.
3. **[I] The finished v1.6 span will probably cost about the same as v1.5**: C199's corrections and V2, all of C200 and the S0723 consolidation remain (perhaps 15–25 M more).
4. **[I] v1.6's cost is elapsed time, not tokens.** Its tokens buy verified settlements.

**Limits.** Session records also contain work outside the windows (the v1.5 session includes the consolidation and handover); the GE's own session mixes lane and other work and is not counted (about 14.5 M under v1.6, roughly 28 M in the v1.5 period, most of it drafting v1.6); the weights are assumed; the session-record folder is local and not committed, so T5 runs only where it exists.

## Limits

- Commit times measure **elapsed** time between saved steps, not active work; a verifier's report is committed some minutes after it arrives.
- Stage rows are written by the Professor, some late; most carry seconds, but a row logged late understates the stage before it and overstates the one after.
- Windows overlap under W9: C196's drafting ran while C195 was in verification, so the totals cannot be added up across windows.
- Six windows on two days, one of them across a night; nobody's working hours are recorded. Figures are approximate.
- The GE's own stages (scope check, string check, commission) are folded into the neighbouring columns and are not separated.

**Traceability:** decision 2026-12-04T06:17:30Z (`d29e19933`); check `68bdec844`; settlement commits C197 `38ba42e34`, C198 `80064811b`.
