# X-7 measurement sheet: consolidation S0724–S0754 (Rulebook v1.7, windows C201–C204)

| Field | Value |
|---|---|
| Status | **The Governance Engineer's measurement sheet**, as the commission requires (`06-theory/manuscript/review/CONSOLIDATION-S0724-S0754-PROPOSED-COMMISSION.md` §5, `b8e7a4c1d`; authorised by the Principal 2026-12-05T07:39:54Z, Q2 and Q4). Input to **Q3** (X-1; X-7 continue or stop; reading at S0755 under v1.7), which the Principal decides. It decides nothing and recommends nothing |
| Prepared by | the Governance Engineer (session nrna1-bf), 2026-12-05, after the settlement `eaad144c9` |
| Check | `03-methodology/checks/check_measurement_sheet_x7.py`, committed before this sheet (`b4e4ed0d7`). Every figure written as `name = value` is recomputed by the check from the records, by the rules in its header; the v1.7 token figures only with `--transcripts` (the local session records, never committed) |

**Labels.** **[V]** from the records, by the check's rule · **[I]** interpretation · **[U]** not established.

**Read every comparison as crossing the v1.7 series break.** Each one shows a changed method and a changed instrument together, never a change in quality alone (v1.7 §13; X-7's own limitation: it began with X-1, the fresh session per window and the V2 standing default, so its measures judge the combination). v1.6 figures are references, not a baseline: they are not like for like.

## M1. Tokens per source and per 1,000 lines

Weights as the baseline: input ×1, cache writes ×1.25, cache reads ×0.1, output ×5. Not prices.

**v1.6 comparator [V]** (C194–C199; C200 not measured). Cycle figures from the baseline note (C194–C198) and the evidence note (C199), each recomputed from the session records by its own check. Sources and lines as each settlement's §6 states them, copies counted once:
- `v16 tokens M = 56.2` weighted tokens over `v16 sources = 23` and `v16 lines = 17152`;
- `v16 M per source = 2.44` M per source; `v16 M per 1000 lines = 3.28` M per 1,000 lines.

**v1.7 [V].** Cycle = previous settlement commit to the window's settlement commit. C201 starts at the S0685–S0723 settlement `20f32a948`.

| Cycle | Ends with | Comparable set (Professor sessions and agents; GE's verifier agents) | GE's own sessions and other agents (apart) |
|---|---|---|---|
| C201 | `6a8a08ff6` 18:46:10Z | `C201 tokens M = 8.6` | `C201 GE apart M = 5.1` |
| C202 | `f5a795896` 19:48:12Z | `C202 tokens M = 8.6` | `C202 GE apart M = 1.2` |
| C203 | `1d9c90d16` 23:37:21Z | `C203 tokens M = 7.2` | `C203 GE apart M = 1.1` |
| C204 | `d848edbe3` 2026-12-05T07:08:09Z | `C204 tokens M = 7.1` | `C204 GE apart M = 1.4` |
| **Span** | | `v17 tokens M = 31.6` | `v17 GE apart M = 8.9` |

- Comparable set: `v17 M per source = 1.27` M per source and `v17 M per 1000 lines = 1.97` M per 1,000 lines, over `v17 sources = 25` and `v17 lines = 16075` (each settlement §6, copies counted once).
- With the GE's own sessions: `v17 M per source with GE = 1.62` M per source; `v17 M per 1000 lines with GE = 2.52` M per 1,000 lines.

**The set of records [V].** Professor sessions `2b8b5f9f` (C201), `33567bef` (C202), `1569e38a` (C203), `e43dc984` (C204), each with its agents (the window reviewer W1). GE sessions `4553745d`, `826565a6`, `16eedba2`, `4b587fae`; their four settlement-verifier agents go in the comparable set, as v1.6 counted its verifiers, and two coder agents (17:19Z, the S0651 coding test) go apart. Excluded, with their reason: `6a6962d0` (v1.6's long Professor session; in this period it worked on another research topic), `25b0a06e` (the S0685–S0723 consolidation's Professor), `58b4e740` and `790b3451` (other work).

**Not like for like [I].**
- v1.6 cycles overlap windows (the Professor drafted the next window inside the current cycle); v1.7 runs one fresh session per window. Only span totals compare.
- C201's cycle starts at the previous settlement, as the commission defines it; v1.6's C194 started when v1.6 came into force. C201's GE figure carries the S0685–S0723 settlement's tail and the v1.7 synchronisation and activation (16:30Z–17:24Z).
- v1.6 had two verifiers per window, v1.7 one. The GE's own session was not counted at v1.6 and is reported apart here.
- The consolidation's own K11 table (harness usage per run, SETTLEMENT §7) is a separate series and is not added in.

## M2. V1 rows faithful in part and not faithful

**(a) All rows [V]**, as each report's summary gives them (v1.6 from the baseline note; v1.7 from each VERIFIER-REPORT-V1.md summary).

| Window | Rows | In part | Not faithful |
|---|---|---|---|
| C194 | `C194 V1 rows = 24` | `C194 V1 in part = 4` | `C194 V1 not faithful = 0` |
| C195 | `C195 V1 rows = 38` | `C195 V1 in part = 12` | `C195 V1 not faithful = 0` |
| C196 | `C196 V1 rows = 49` | `C196 V1 in part = 15` | `C196 V1 not faithful = 0` |
| C197 | `C197 V1 rows = 84` | `C197 V1 in part = 21` | `C197 V1 not faithful = 0` |
| C198 | `C198 V1 rows = 63` | `C198 V1 in part = 16` | `C198 V1 not faithful = 0` |
| C199 | `C199 V1 rows = 70` | `C199 V1 in part = 19` | `C199 V1 not faithful = 0` |
| C201 | `C201 V1 rows = 50` | `C201 V1 in part = 4` | `C201 V1 not faithful = 0` |
| C202 | `C202 V1 rows = 50` | `C202 V1 in part = 13` | `C202 V1 not faithful = 0` |
| C203 | `C203 V1 rows = 42` | `C203 V1 in part = 14` | `C203 V1 not faithful = 0` |
| C204 | `C204 V1 rows = 24` | `C204 V1 in part = 7` | `C204 V1 not faithful = 0` |
| **v1.6** | `v16 V1 rows = 328` | `v16 V1 in part = 87` | `v16 V1 not faithful = 0` |
| **v1.7** | `v17 V1 rows = 166` | `v17 V1 in part = 38` | `v17 V1 not faithful = 0` |

Share in part: v1.6 `v16 V1 share in part % = 26.5`; v1.7 `v17 V1 share in part % = 22.9`.

**(b) Claim rows [V]**, the X-7 measure, with the v1.6 recount by the same rule first (Decision 07:39:54Z item 4). A V1 edit row E-nn is joined to its settlement row and classified by Retrospective Phase A's place rule unchanged (claim, claim+copies, restatement, record, unclassified). Claim rows = claim + claim+copies.

| Window | E rows judged | Claim rows | Claim in part | Claim not faithful | Unclassified | Unclassified in part |
|---|---|---|---|---|---|---|
| C194 | `C194 E rows = 24` | `C194 claim rows = 17` | `C194 claim in part = 4` | `C194 claim not faithful = 0` | `C194 unclassified rows = 2` | `C194 unclassified in part = 0` |
| C195 | `C195 E rows = 23` | `C195 claim rows = 17` | `C195 claim in part = 4` | `C195 claim not faithful = 0` | `C195 unclassified rows = 1` | `C195 unclassified in part = 0` |
| C196 | `C196 E rows = 25` | `C196 claim rows = 21` | `C196 claim in part = 6` | `C196 claim not faithful = 0` | `C196 unclassified rows = 0` | `C196 unclassified in part = 0` |
| C197 | `C197 E rows = 48` | `C197 claim rows = 33` | `C197 claim in part = 8` | `C197 claim not faithful = 0` | `C197 unclassified rows = 1` | `C197 unclassified in part = 0` |
| C198 | `C198 E rows = 51` | `C198 claim rows = 39` | `C198 claim in part = 7` | `C198 claim not faithful = 0` | `C198 unclassified rows = 1` | `C198 unclassified in part = 0` |
| C199 | `C199 E rows = 25` | `C199 claim rows = 20` | `C199 claim in part = 8` | `C199 claim not faithful = 0` | `C199 unclassified rows = 3` | `C199 unclassified in part = 1` |
| C201 | `C201 E rows = 44` | `C201 claim rows = 21` | `C201 claim in part = 1` | `C201 claim not faithful = 0` | `C201 unclassified rows = 10` | `C201 unclassified in part = 0` |
| C202 | `C202 E rows = 41` | `C202 claim rows = 30` | `C202 claim in part = 9` | `C202 claim not faithful = 0` | `C202 unclassified rows = 2` | `C202 unclassified in part = 0` |
| C203 | `C203 E rows = 33` | `C203 claim rows = 24` | `C203 claim in part = 7` | `C203 claim not faithful = 0` | `C203 unclassified rows = 1` | `C203 unclassified in part = 0` |
| C204 | `C204 E rows = 16` | `C204 claim rows = 10` | `C204 claim in part = 4` | `C204 claim not faithful = 0` | `C204 unclassified rows = 1` | `C204 unclassified in part = 0` |
| **v1.6** | | `v16 claim rows = 147` | `v16 claim in part = 37` | `v16 claim not faithful = 0` | `v16 unclassified rows = 8` | `v16 unclassified in part = 1` |
| **v1.7** | | `v17 claim rows = 85` | `v17 claim in part = 21` | `v17 claim not faithful = 0` | `v17 unclassified rows = 14` | `v17 unclassified in part = 0` |

Claim share in part: v1.6 `v16 claim share in part % = 25.2`; v1.7 `v17 claim share in part % = 24.7`. With unclassified rows counted as claim rows: v1.6 `v16 claim share in part with unclassified % = 24.5`; v1.7 `v17 claim share in part with unclassified % = 21.2`.

**Against the X-7 stop rule [V]** (v1.7 §13: V1's share of claim rows in part at most 32 % after each of the first three larger windows, and no row not faithful): C201 1 of 21 (5 %), C202 9 of 30 (30 %), C203 7 of 24 (29 %), C204 4 of 10 (40 %). None of the first three windows exceeds 32 %; C204, the fourth, does. No row was judged not faithful in any window. The rule asks the GE to report if two of the first three exceed, or any row is not faithful; neither occurred.

**[I] / [U].** The place rule was written for SETTLEMENT §10 correction rows; here it reads the change-record place column, a use Phase A did not test. C201 has 10 unclassified rows (body bullets named by their italic headings, and status lines), so its claim share is the least certain. v1.7 has no V2, so V2's share is not measured. The rule (C-02's checks) is expected to lower the in-part share.

## M3. Step-2 findings per 1,000 lines, by class

Classes: MH missed home · HM home misapplied or source narrowed · DQ dropped qualifier · OL overstated lineage · OT other. v1.6 from each settlement's §6 (the raising reviewer's class); v1.7 from the class column of §1's W1 rows, every "other …" and "source defect …" value as OT. Lines as §6 states them, copies counted once.

| Window | Findings | MH | HM | DQ | OL | OT |
|---|---|---|---|---|---|---|
| C194 | `C194 findings = 11` | `C194 MH = 3` | `C194 HM = 2` | `C194 DQ = 0` | `C194 OL = 1` | `C194 OT = 5` |
| C195 | `C195 findings = 16` | `C195 MH = 4` | `C195 HM = 5` | `C195 DQ = 2` | `C195 OL = 0` | `C195 OT = 5` |
| C196 | `C196 findings = 17` | `C196 MH = 2` | `C196 HM = 4` | `C196 DQ = 1` | `C196 OL = 0` | `C196 OT = 10` |
| C197 | `C197 findings = 18` | `C197 MH = 1` | `C197 HM = 7` | `C197 DQ = 4` | `C197 OL = 1` | `C197 OT = 5` |
| C198 | `C198 findings = 19` | `C198 MH = 3` | `C198 HM = 2` | `C198 DQ = 3` | `C198 OL = 1` | `C198 OT = 10` |
| C199 | `C199 findings = 16` | `C199 MH = 3` | `C199 HM = 4` | `C199 DQ = 2` | `C199 OL = 0` | `C199 OT = 7` |
| C200 | `C200 findings = 18` | `C200 MH = 4` | `C200 HM = 3` | `C200 DQ = 2` | `C200 OL = 2` | `C200 OT = 7` |
| C201 | `C201 findings = 19` | `C201 MH = 0` | `C201 HM = 2` | `C201 DQ = 1` | `C201 OL = 0` | `C201 OT = 16` |
| C202 | `C202 findings = 14` | `C202 MH = 2` | `C202 HM = 2` | `C202 DQ = 1` | `C202 OL = 0` | `C202 OT = 9` |
| C203 | `C203 findings = 15` | `C203 MH = 0` | `C203 HM = 2` | `C203 DQ = 3` | `C203 OL = 1` | `C203 OT = 9` |
| C204 | `C204 findings = 12` | `C204 MH = 1` | `C204 HM = 1` | `C204 DQ = 3` | `C204 OL = 1` | `C204 OT = 6` |

- **v1.6 (C194–C200):** `v16 findings = 115` over `v16 M3 lines = 20211`; `v16 findings per 1000 lines = 5.69` per 1,000 lines. By class per 1,000 lines: MH `v16 MH per 1000 lines = 0.99`, HM `v16 HM per 1000 lines = 1.34`, DQ `v16 DQ per 1000 lines = 0.69`, OL `v16 OL per 1000 lines = 0.25`, OT `v16 OT per 1000 lines = 2.42`. Counts: `v16 MH = 20`, `v16 HM = 27`, `v16 DQ = 14`, `v16 OL = 5`, `v16 OT = 49`.
- **v1.7 (C201–C204):** `v17 findings = 60` over `v17 M3 lines = 16075`; `v17 findings per 1000 lines = 3.73` per 1,000 lines. By class per 1,000 lines: MH `v17 MH per 1000 lines = 0.19`, HM `v17 HM per 1000 lines = 0.44`, DQ `v17 DQ per 1000 lines = 0.5`, OL `v17 OL per 1000 lines = 0.12`, OT `v17 OT per 1000 lines = 2.49`. Counts: `v17 MH = 3`, `v17 HM = 7`, `v17 DQ = 8`, `v17 OL = 2`, `v17 OT = 40`.

**Not like for like [I].** A6 changed the severity boundary. The classes are the window reviewer's and stay provisional until coded. v1.7's "other" values carry sub-types the v1.6 §6 counts did not (role tags, reconstruction, records, source defects); mapping them all to OT is the GE's rule and is the main reason OT dominates C201.

## M4. Reconstruction-miss codes

- **v1.6 [V]:** `v16 RM coded = 10` span findings with a reconstruction-miss code (CONSOLIDATION-S0685-S0723 INTEGRATION-REPORT §10; the row "I-28 to I-32" counted once per finding). This equals the commission's figure.
- **v1.7 [V]:** `v17 RM coded = 3` span findings coded (this consolidation's INTEGRATION-REPORT §11): relationship missed 1, content misstated 1, home misapplied or source narrowed 1. One further row reads "— (not a miss: Q19–Q20 in the claims)" and is not a code. Plant-site findings excluded (S-33; PLANTED-GAP-RESULT item 6).

**[U].** The commission asks for a blind second coder for any figure reported. None was run for this consolidation, so both figures are first-coder counts. One count per consolidation.

## M5. MISSING and DISTORTED coverage rows

Rows per reader, by each mark as written and by disposition.

| Series | Rows | MISSING | DISTORTED | MISSING/DISTORTED | D/M | partly | As findings | JE |
|---|---|---|---|---|---|---|---|---|
| v1.6 (§9) | `v16 coverage rows = 14` | `v16 mark MISSING = 11` | `v16 mark DISTORTED = 3` | `v16 mark MISSING-DISTORTED = 0` | `v16 mark D-M = 0` | `v16 mark partly = 0` | `v16 as findings = 7` | `v16 JE = 7` |
| v1.7 (§10) | `v17 coverage rows = 17` | `v17 mark MISSING = 12` | `v17 mark DISTORTED = 1` | `v17 mark MISSING-DISTORTED = 1` | `v17 mark D-M = 1` | `v17 mark partly = 2` | `v17 as findings = 5` | `v17 JE = 12` |
| v1.7 less the plant row | `v17 less plant coverage rows = 16` | `v17 less plant mark MISSING = 11` | `v17 less plant mark DISTORTED = 1` | `v17 less plant mark MISSING-DISTORTED = 1` | `v17 less plant mark D-M = 1` | `v17 less plant mark partly = 2` | — | — |

- **v1.7 less the plant row:** D2's row on S0737 #10 and #14 removed (PLANTED-GAP-RESULT item 6); as findings `v17 less plant as findings = 5`, JE `v17 less plant JE = 11`.
- **[V] A discrepancy in the record:** the integration's own count table (§10) totals JE at 11, but its rows give 12 (9 + 2 + 0 + 1 + 0). The figures here are counted from the rows.
- **[I]:** four inventories here against seven there; counts, not rates. The proposal (§5) corrected the support of two JE rows; their dispositions stand.

## M6. Residual defects in X-7 windows' sections

- **v1.6 [V]:** `v16 span findings = 32` confirmed span findings (§1), less I-21 (rejected, T22): `v16 residual = 31`, over `v16 section lines = 672` section lines (§8.188–§8.194 at `e716e66f0`): `v16 residual per 1000 section lines = 46.1` per 1,000.
- **v1.7 [V]:** `v17 span findings = 37` confirmed span findings (S-01–S-37 with S-02b; S-32 and S-38 unused), less S-33 (a plant site): `v17 residual = 36`, over `v17 section lines = 458` section lines (§8.195–§8.198 at `f7e338ac8`): `v17 residual per 1000 section lines = 78.6` per 1,000.
- **Verifier lower bound [V]:** defects confirmed in text a verifier judged faithful: v1.6 `v16 lower bound = 4` (or 5 with I-04); v1.7 `v17 lower bound = 8` (INTEGRATION-REPORT §12).

**Not like for like [I].** v1.7 has fewer, larger windows, fewer section lines and records counted in the numerator. With one verifier per window, its lower bound is not comparable with v1.6's V1 + V2. Both counts include record defects (change-log rows, map lines) located with the span.

## Side by side, for Q3 [V]

| Measure | v1.6 | v1.7 |
|---|---|---|
| M1 M tokens per source (comparable set) | 2.44 | 1.27 (1.62 with the GE) |
| M1 M tokens per 1,000 lines | 3.28 | 1.97 (2.52 with the GE) |
| M2 (a) V1 share in part, all rows | 26.5 % | 22.9 % |
| M2 (b) V1 share in part, claim rows | 25.2 % | 24.7 % |
| M2 rows not faithful | 0 | 0 |
| M3 step-2 findings per 1,000 lines | 5.69 | 3.73 |
| M4 reconstruction-miss codes (first coder) | 10 | 3 |
| M5 coverage rows marked | 14 | 17 |
| M6 residual defects per 1,000 section lines | 46.1 | 78.6 |
| M6 verifier lower bound | 4 | 8 |

**[I] What the table can and cannot carry.** Cost per source fell by about half and per 1,000 lines by about 40 %, and the step-2 rate fell. The verifier's in-part shares are close to v1.6's. Residual defects per section line rose, and the lower bound doubled. Every one of these crosses the series break and judges the combination of changes, not window size alone. Four windows, one consolidation: descriptive only.

## Limits

- The v1.7 token figures depend on which session records are counted; the set is named above and fixed in the check.
- The claim-row rule is Phase A's, applied to a column it was not written for.
- No blind second coder (M4).
- The weights are assumed. Tool time and human time are not tokens.

**Traceability:** commission `b8e7a4c1d` §5; decision 2026-12-05T07:39:54Z (`03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md`); check `b4e4ed0d7`; settlement `eaad144c9`; baseline note `780a4b184`; evidence note (check `20804d171`); Phase A rule `03-methodology/checks/check_retro_phase_a.py`.
