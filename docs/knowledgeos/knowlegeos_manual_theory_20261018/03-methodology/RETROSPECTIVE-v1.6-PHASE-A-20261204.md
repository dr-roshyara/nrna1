# Retrospective of the v1.6 span (C194–C200): Phase A, measurement

| Field | Value |
|---|---|
| Status | **The Governance Engineer's analysis**, on the Principal's decision of 2026-12-04T10:55:30Z ("A6 option B, and yes run Phase A"). This is **analysis only**: it **decides nothing**, proposes no rule text and opens no v1.7 work. The freeze stands (decision 2026-12-03T11:33:15Z point 5). Phases B and C of the retrospective are not authorised |
| Prepared by | the Governance Engineer (session nrna1-b0), 2026-12-04, after C200's settlement (`e2a8edcf1`) |
| Check | `03-methodology/checks/check_retro_phase_a.py` (P1–P4), committed before this report (`b8f03e539`). Every figure written below as `name = value` is recomputed by the check from the records |

**Labels.** **[V]** from the records · **[I]** interpretation · **[U]** not established.

## Method

1. **Timing (P2).** For each window, six points in UTC: the handoff to settlement (`settle` row of the window's STAGE-EVENTS.tsv); the commit adding VERIFIER-COMMISSION-V1.md, VERIFIER-REPORT-V1.md, VERIFIER-COMMISSION-V2.md and VERIFIER-REPORT-V2.md; and the oldest commit of SETTLEMENT.md whose subject names the window's settlement. The five intervals are named *scope* (handoff → V1 commission: scope check and commission), *V1 run*, *corrections* (V1 report → V2 commission: the Professor's corrections, the GE's string check and the V2 commission), *V2 run*, and *after V2* (V2 report → settled commit). Minutes, elapsed wall-clock time.
2. **Place (P3).** Every correction row (`| X-nn |`) of SETTLEMENT §10 in C197–C200 is classified by the label of its place column (the text before the first colon or quote): **claim** (claim header or body, .2, .4, citations, premise), **restatement** (title, .1, .5, .6, summary), **record** (index row, map line, change log, SETTLEMENT sections, WINDOW-NOTES, STAGE-EVENTS, W10), or **claim+copies** when one row names a claim and its copies.
3. **Origin (P4).** Each row's last column names whose wording it applied. A row is **V1** when it names only V1's fix, **Professor** when it names only the Professor's own wording, **mixed** otherwise. A row is *in part* when V2 judged it faithful in part (the row lists in the check, taken from each window's VERIFIER-REPORT-V2.md). One-sided Fisher exact test: is the in-part rate higher for the Professor's wording than for V1's?

## 1. Time per stage [V]

| Window | scope | V1 run | corrections | V2 run | after V2 | total |
|---|---|---|---|---|---|---|
| C194 | `C194 scope = 2.2` | `C194 V1 run = 7.1` | `C194 corrections = 6.6` | `C194 V2 run = 4.3` | `C194 after V2 = 35.1` | `C194 total = 55.2` |
| C195 | `C195 scope = 28.8` | `C195 V1 run = 8.7` | `C195 corrections = 29.8` | `C195 V2 run = 5.5` | `C195 after V2 = 127.5` | `C195 total = 200.1` |
| C196 | `C196 scope = 2.1` | `C196 V1 run = 10.3` | `C196 corrections = 28.2` | `C196 V2 run = 6.8` | `C196 after V2 = 9.1` | `C196 total = 56.4` |
| C197 | `C197 scope = 12.1` | `C197 V1 run = 12.3` | `C197 corrections = 125.2` | `C197 V2 run = 9.6` | `C197 after V2 = 13.8` | `C197 total = 172.9` |
| C198 | `C198 scope = 5.2` | `C198 V1 run = 10.1` | `C198 corrections = 436.7` | `C198 V2 run = 8.7` | `C198 after V2 = 15.4` | `C198 total = 476.0` |
| C199 | `C199 scope = 3.2` | `C199 V1 run = 12.7` | `C199 corrections = 8.8` | `C199 V2 run = 10.1` | `C199 after V2 = 5.5` | `C199 total = 40.2` |
| C200 | `C200 scope = 5.0` | `C200 V1 run = 15.2` | `C200 corrections = 8.8` | `C200 V2 run = 93.0` | `C200 after V2 = 5.7` | `C200 total = 127.6` |

Notes [V]: C198's corrections stage spans the night (the V1 report was saved in the evening, the corrections committed in the morning). C200's *V2 run* contains about 92 minutes of waiting: V2 itself ran about 8 minutes, and its report was saved only after the Principal answered the GE's access question (agenda §3, point 1). C195's *after V2* contains a decision wait before the standing default existed.

Totals over the seven windows, from the table: about 1,129 minutes elapsed; V1 runs about 76 minutes; V2 runs about 53 minutes (C200 counted at 8); corrections about 644 minutes, of which 437 in C198's night.

**[I] Reading.**
1. **The verifiers are not where the time goes.** V1 ran 7–15 minutes and V2 4–10 minutes in every window; together about 129 of 1,129 minutes (about 11 %).
2. **The time goes to the corrections stage and to waits.** Excluding C198's night, the corrections stage is still the largest stage in C195–C197 (28–125 minutes): one correction carried by hand to every place its claim appears, then string-checked.
3. **The standing default (decision 2026-12-04T07:15:22Z) shortened the end.** *After V2* was 35 and 127 minutes in C194–C195 and about 6 minutes in C199–C200, the two windows under it. Two windows only: an indication, not a measured effect.

## 2. What the corrections change, C197–C200 [V]

| Place | Rows |
|---|---|
| claim | `rows claim = 44` |
| claim+copies | `rows claim+copies = 2` |
| restatement | `rows restatement = 17` |
| record | `rows record = 50` |
| all | `rows total = 113` |

**[I] Reading.** 67 of 113 rows (59 %) change a restatement or a record, not a claim: they carry an existing correction to another place, or fix a status or a pointer. Under A6 as decided (option B) such findings are *normal* unless settling them changes a claim's verdict, scope, status or home. This is the class V17-08 (one authoritative home per claim, copies generated or checked) would remove from the rounds; V17-07 (one tool writing every status place) would remove part of the record rows.

The 46 claim rows (44 + 2) are the substantive work of verification. Phase A does not judge whether they were found early enough; that would need Phase B's reading of the rows.

## 3. Whose wording V2 found in part, C197–C200 [V]

| Origin of the applied wording | Rows | In part at V2 | Rate |
|---|---|---|---|
| V1's stated fix | `origin V1 rows = 94` | `origin V1 in part = 8` | 9 % (Wilson 95 %: 4–16 %) |
| the Professor's own wording | `origin Professor rows = 12` | `origin Professor in part = 5` | 42 % (Wilson 95 %: 19–68 %) |
| mixed | `origin mixed rows = 7` | `origin mixed in part = 1` | 14 % |

One-sided Fisher exact test, Professor against V1: `fisher p = 0.0062`.

**[I] Reading.**
1. **V1's stated fixes are mostly right.** 86 of 94 passed V2 as faithful.
2. **Wording written outside a verifier fails more often**, about four times as often. The difference is unlikely to be chance at these counts (p below 0.01), though the Professor class has only 12 rows.
3. **Correction to the v1.7 agenda.** Agenda §3 point 4 and the V17-09 row read C200's "3 of V2's 4 in-part rows were V1's own wording" as evidence that verifiers' fixes are unreliable. Across C197–C200 that is a base-rate effect: most rows carry V1's wording, so most in-part rows do too. The evidence supports a string check of **every** wording before it is applied, with priority on wording no verifier gave; it does not single out V1's fixes. The agenda is corrected accordingly.

## 4. What Phase A does not establish [U]

- Whether the claim rows were avoidable (needs Phase B: a reading of the rows, not a count).
- Whether bigger windows (V17-15) change the time per source: no window above seven sources was run under v1.6.
- Token cost per stage: the GE's own session is not separated by task.

## Limits

- **n = 7 windows, one span, one rulebook.** The two-span rule of the freeze applies to every measurement refinement this suggests.
- **Elapsed, not active time.** Intervals include idle time, nights and turn boundaries; they bound the work from above.
- **Commit times as proxies.** A file is committed after it is written; the error is minutes, except where a turn boundary intervenes (C200 V2).
- **The place classifier is a label proxy**, spot-checked by the GE, not a reading of each row; a row naming several places counts once.
- **Origin is unavailable for C194–C196**: their §10 rows do not name the wording's origin in one column.
- **Interpretations [I] are the GE's.** The Principal decides what, if anything, enters v1.7.
