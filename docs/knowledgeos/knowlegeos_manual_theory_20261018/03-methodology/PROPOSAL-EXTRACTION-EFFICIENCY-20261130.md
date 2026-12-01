# Extraction efficiency: where the time goes and a pilot (proposal)

| Field | Value |
|---|---|
| Status | **Proposed by the Governance Engineer for the Principal's decision**, on the Principal's adoption (2026-11-30) of the adviser's mandate "KnowledgeOS Extraction Efficiency Investigation". **Nothing is changed.** Rulebook v1.4 stays authoritative; the S0503–S0527 consolidation proceeds as instructed |
| Aim | equal or deeper reconstructed knowledge, in less elapsed time, with less process overhead |
| Labels | **[V]** measured in the records · **[I]** interpretation · **[U]** not established |

## 1. Current workflow and observed overhead

Per window: read → draft the section → W's blind step-1 inventory → step-2 review → settlement; windows overlap (W9). Every 25 sources a consolidation (six reviewers plus integration).

| Measure | Value | Source |
|---|---|---|
| Reading | ~1% of window time (C138: 5 sources in 93 s) | stage times [V] |
| Active window time | ~17–18 min per 6 sources (C140, C141); C142–C146: 15 sources in ~3 h, including a 3,217-line source | stage times, commits [V] |
| Review artefacts per window | 11 files, 880–1,140 lines, against a section of 128–181 lines; largest: the step-2 copy list (~300 lines), the step-1 inventory (~270), the review report (~130) | `review/C142…C149` [V] |
| Administration inside the book | header paragraph plus review-history annotations ≈ **34%** of the bytes of §8.136–§8.143 (heuristic count) | [V] count, [I] what is removable |
| Findings per window | 14–26, 1–6 high, almost none rejected | review reports [V] |
| Professor context per call | ~470–480k tokens re-read per call (K11 baseline) | usage fields [V] |
| **Elapsed time lost** | **machine suspend**: 27 h over 26–28 Nov; on 29–30 Nov the machine slept about 16 of 24 h; plus **waiting for Principal decisions** (e.g. the O-2 question held C146) | system journal, commits [V] |
| Project tooling noise | Stop reminders for session logs, CONTEXT and developer guides on every research turn; test-presence and design gates on every commit | session output [V] |

## 2. Inefficiencies and their evidence

1. **Elapsed time is lost mostly outside the method** [V]: sleep and decision waits, not review work (O-1).
2. **Context size** [V/I]: every Professor call re-reads ~470k tokens; cost and latency grow with session length (D-T3).
3. **Administration in the theory text** [V/I]: about a third of new sections is header or review history; reviewers must check it, and some findings fall on it (e.g. the S0577 note, a lens-label list).
4. **Hand-written process records** [U]: stage times, checks, copy lists and hashes may be written by hand; how much is scripted is not yet measured.
5. **Recall per source** [V, ten early sources]: the book is precise but captures fewer of each source's ideas than an independent broad reading (O-8).
6. **Not an inefficiency** [V]: full review. It still finds 14–26 issues per window, and planted-gap tests show misses even under full review. Reducing review scope has no evidence behind it.

## 3. Proposed simplifications (administration)

- **S-1** Window administration (window size, similarity, dependency notes, timing, review history beyond R3 notes) moves from the section into the window's review folder; the section keeps its sources, the date and its R3 notes. *Risk:* traceability; mitigated because every item already has, or gets, a home in the folder.
- **S-2** Process records generated, not written: stage times from tool events and file times; the copy list, hashes and check outputs by script. *First measure what is hand-written.*
- **S-3** Project-level tooling: research-lane commits and turns exempt from PublicDigit reminders (session log, CONTEXT, developer guide, test-presence). **A project rule, outside this lane's rulebook**: the Principal's decision at project level.

## 4. Proposed extraction improvements

- **E-1** The O-16 recall probe (named source lines only, no alternative text).
- **E-2** Reconstruction before mapping, in drafting: for each source, first state its contribution on its own terms (mechanism, reasoning, constraints), then map to book homes. It addresses recall and the qualifier class together. *Cost:* drafting time; measured in the pilot.
- **E-3** Repeat the O-8 comparison on recent sources (C142 onward) when the alternative workspace reaches them, to see whether the current method (blind inventory, W10) already closes the recall gap seen in the early sources.

## 5. Assurance coordination

- **A-1** One check report per window, generated (R1, R2, quote check, mechanical checks, R3 lines) instead of several outputs; reviewers read one file.
- **A-2** Measure duplicate findings across controls (O-10) at the S0503–S0527 consolidation before any change.
- Controls themselves unchanged.

## 6. Automation and parallelization

- **P-1 (largest elapsed gain, no method change):** keep the machine awake while the Professor works unattended (`systemd-inhibit --what=sleep` or power settings); the Principal's choice.
- **P-2** Questions to the Principal do not hold independent windows: the Professor records the dependency (W10) and continues; only dependent windows wait. *Already the rule; the O-2 question showed it is not always applied.*
- **P-3** Lean context: start a fresh Professor session at each consolidation settlement, from the index, handover and decision record (D-T3/O-5).
- **Not proposed:** parallel drafting of consecutive windows. Each window maps onto the book as settled by the previous one; W9 overlap already gives the safe part of this.

## 7. Pilot design and metrics

- **Scope:** the five windows after the S0503–S0527 settlement.
- **Applied together:** S-1, S-2 (where scripted), A-1, P-1, P-2, P-3; E-2 in drafting.
- **Baseline:** C140, C141, C142–C149 (stage times with suspend removed, tokens per source from usage fields, findings by severity, lines per section and per review folder).
- **Metrics:** active minutes per source; elapsed hours per source; tokens per source; section length; review-folder lines; findings (all, high, on administration); recall via E-1 on two pilot sources; qualifier findings.
- **Success:** at least 25% less active time and tokens per source, no rise in high findings or qualifier findings, recall not worse. **Fail:** any critical finding caused by a pilot change, or a rise in high findings.
- **Reversal:** each change is a working-practice change; stopping returns the next window to the current form.

## 8. Risks and safeguards

Risks: lost traceability (S-1), tool errors in generated records (S-2), lost context continuity (P-3), slower drafting (E-2). Safeguards kept unchanged: blind inventory, full step-2 review, consolidations, planted-gap tests, settlement by the Principal's rules, access rules.

## 9. Expected benefits and uncertainty

- **Elapsed time:** large and certain where sleep and waits dominate (P-1, P-2).
- **Cost:** likely large from P-3 [I]; the size is [U] until measured.
- **Active time:** moderate from S-1, S-2, A-1 [I].
- **Knowledge:** E-1 and E-2 may raise recall; [U].

## 10. Recommendations for the Principal

1. **Now, no method change:** P-1 (keep awake) and P-2 (questions don't hold independent windows).
2. **Approve the pilot** (§7) to start after the S0503–S0527 settlement.
3. **E-1** (the O-16 probe) and **E-3** as measurements.
4. **S-3** as a separate project-level decision.

## 11. Principal's disposition and evaluation safeguards (2026-11-30)

**Disposition** (adopted by reference; decision record of the same date): P-1 accepted now; P-2 reinforced under W10, no rule change; the five-window pilot accepted, to start after the S0503–S0527 settlement (S-1, S-2, A-1, P-3, E-2, with P-1 and P-2); O-16 accepted; E-3 accepted as a measurement, on the alternative's own schedule; S-3 a separate project-level decision; Rulebook v1.4 authoritative; the consolidation continues.

**Pilot conditions added:**
- **S-1:** the section keeps its sources, date, R3 notes and theory-related qualifications; window administration moves to the window's review folder, which stays the one canonical home.
- **S-2:** measure what is hand-written first; generated records stay inspectable and reproducible.
- **A-1:** one reviewer-facing report that keeps each control's identity, result and traceability; no control is replaced.
- **P-3:** the fresh session is rebuilt from the authoritative essentials (Rulebook v1.4, index and position, the settled book, handover, decisions, the window's instructions), not from a compressed summary; what it actually loads is measured.
- **E-2:** reconstruct first (contribution, mechanism, reasoning, conditions, limits, open questions), then map.

**Evaluation safeguards:**
- Each pilot window records which changes were applied and any deviation (one line), so that the **combined outcome** is judged and **attribution** to single changes is stated only as far as the evidence allows.
- Five windows are a pilot, not proof; findings are judged by severity and significance, not count; a two-source recall probe is a limited measure; tokens measure cost, not quality; the 25% threshold is a pilot target, not a standard.
- A successful pilot is a **candidate for the Principal's ratification**, never an automatic amendment of v1.4.

## 12. Correction (2026-11-30, on the Principal's objection)

**The Principal (verbatim):** "but that is night time. you must ignore this period while evaluating . i cant work day and night."

**Corrected:** machine sleep while the Principal is away (nights, breaks) is **not a loss**; it is the working day's boundary. §1's "elapsed time lost" row, §2 item 1 and §9's "large and certain" elapsed gain overstated it. From now on:
- **Measures use active time only:** time while the machine is awake and the Professor is working; suspend periods are excluded, and elapsed time per day is not used as a measure of efficiency.
- **P-1 is optional:** useful only when the Principal wants work to continue during an absence; it is not an efficiency gain of the method.
- **What remains of the time levers:** the active work itself (context size, P-3; administration, S-1, S-2, A-1; drafting order, E-2) and decision waits during working hours (P-2).

## 13. Baseline for the pilot (the Governance Engineer, 2026-11-30)

**Period:** C142–C149 (S0503–S0527, 25 sources; 2026-11-29T06:00Z to 2026-11-30T07:47Z). It includes the three O-2 trial windows (C143–C145). **Source:** the Professor's session and its reviewer sub-sessions, timestamps and usage fields only (K11); no content read.

| Measure | Total | Per source |
|---|---|---|
| **Active minutes** (minutes with any recorded activity, main session and reviewers together; sleep and idle excluded) | 182 | **7.3** |
| Model calls | 1,768 | 71 |
| Tokens, all kinds | 561 M | **22.4 M** |
| of which cached context re-read | 548 M (98%) | 21.9 M |
| Output tokens | 2.57 M | 103 k |

**Reading [V]:** 98% of all tokens are the context re-read on every call. That is the cost P-3 (a fresh, lean session) targets. Active time is about 7 minutes per source, all stages included.

**Pilot measures, the same way:** active minutes and tokens per source for the five pilot windows; findings by severity and kind from their review reports; one line per window on the changes applied and any deviation.

## 14. O-16 recall probe: result (2026-11-30)

- **First batch (5 passages, not blind: the GE had named what to look for, see the decision record):** 2 missed, 1 partly missed, 2 held from other sources.
- **Second batch (7 passages, blind, line ranges only):** 1 missed and material (S0066: two unreconciled placements of KnowledgeOS), 5 held, 1 not relevant.
- **Reading [I]:** most of what the O-8 comparison counted as book misses is held from other sources (attribution, not loss); **genuine material misses are few** (3 clear in 12 passages) and change no settled result. Recall is the weaker side, but the gap is small. No rule change follows; the missing one-line mappings are added at the next rotation of their sections (carry items).

## 15. Pilot result, C152–C156 (the Governance Engineer, 2026-11-30)

Measured as the baseline (§13): the Professor's session and reviewer sub-sessions, timestamps and usage fields only; 2026-11-30T14:20Z to C156's settlement (15:34Z). The pilot ran **in the old session**, so **P-3 was not applied**; the Professor's report is `00-access/PILOT-C152-C156-REPORT-20261130.md`.

| Measure | Baseline C142–C149 | Pilot C152–C156 | Change |
|---|---|---|---|
| Sources / lines | 25 / 24,447 (978 per source) | 17 / 10,959 (645 per source) | pilot sources shorter |
| Active minutes per source | 7.3 | 4.2 | −42% |
| **Active minutes per 1,000 lines** | 7.4 | **6.5** | **−12%** |
| Tokens per source | 22.4 M | 14.4 M | −36% |
| **Tokens per 1,000 lines** | 22.9 M | **22.3 M** | **−3%** |
| Context re-read share | 98% | 98% | none (P-3 not applied) |
| Findings per window (high) | 22.6 (5.2) | 17.0 (3.4) | not worse; causation not shown |
| Section length | ~5,230 words | ~2,890 words | −45% |
| Critical findings | 0 | 0 | — |

**Verdict against §7 [V/I]:** no observed deterioration in the measured review outcomes (no rise in high findings; no critical), which does not establish equivalent quality (different sources; recall not compared); the book's sections are much leaner (S-1), a structural result: knowledge content per source was not measured; time improved modestly per line (−12%), more per source (−42%, flattered by short sources); **tokens did not fall per line**, because the context re-read (98%) is untouched without P-3. The 25% target is met per source, not per line. **The bundle is a partial success; the main cost lever is untested.**

**Recommendations (for the Principal):** (1) continue E-2, S-1, A-1 and S-2 as provisional practice until v1.5 (reversible; no quality loss seen), fixing the generated-brief defect (previous window's numbers); (2) test P-3 on its own: a fresh session from a handover after the next consolidation settles, measured the same way; (3) ratification of any of them only at v1.5.

## 16. P-3 result, fresh session C157–C161 (the Governance Engineer, 2026-12-01)

Measured as §13 and §15: the fresh Professor session (`b0d250d8…`, started 2026-12-01T17:50Z from HANDOVER-S0571.md) and its reviewer sub-sessions, timestamps and usage fields only, to C161's settlement (`0865aad60`, 19:06Z). Two earlier starts were blocked by a hook path (session started in a subfolder) and are excluded (about two minutes each, reading only).

| Measure | Baseline C142–C149 | Pilot C152–C156 | Fresh session C157–C161 |
|---|---|---|---|
| Sources / lines | 25 / 24,447 | 17 / 10,959 | 25 / 12,264 |
| **Active minutes per 1,000 lines** | 7.4 | 6.5 | **6.0** (−8% on the pilot) |
| **Tokens per 1,000 lines** | 22.9 M | 22.3 M | **16.2 M** (−27% on the pilot) |
| Context re-read share | 98% | 98% | 97% |
| Main-session context per call | ~550 k (end) | — | 70 k at start; median 426 k; max 702 k |
| Findings per 1,000 lines (high) | 7.4 (1.7) | 7.8 (1.55) | 8.2 (1.9) |
| Findings per window (high) | 22.6 (5.2) | 17.0 (3.4) | 20.0 (4.6) |
| Critical | 0 | 0 | 0 |

*Baseline: 8 windows × 22.6 findings (5.2 high) over 24,447 lines. Sources and section form differ between the periods, so these rates are indications, not a controlled comparison.*

**Reading [V/I]:**
- **Cost fell** by about a quarter per line, the first real reduction. It came from the small start; but the session's context grew back to the old level within the span (median 426 k), so the re-read share stayed at 97%. The saving is limited by how long a session runs, not by the handover's size.
- **Time fell** a little (−8% per line).
- **Quality signals are slightly worse, not better:** more findings and more high findings per line than the pilot; the Professor's own summary names a recurring weakness, homes the book already had were missed and lineage was overstated; and the step-1 order (K8) was broken in all five windows, because the handover was ambiguous (corrected `330eb9611`). C160 was repaired with a second blind inventory. This is the risk named for P-3 (lost context continuity) [I]; one span is not enough to show it.
- **What decides quality:** the consolidation S0571–S0596, which reviews §8.151–§8.155 with two independent reviewers each (L-3 (b)).

**Recommendation [P]:** keep the fresh session at each consolidation (cost −27%, the handover now correct); do not restart more often until the consolidation shows whether recall suffered; strengthen the handover with the two lessons (search the book for existing homes before mapping, `book_search.py`; lineage as "not shown independent" unless refuted). Decision at Rulebook v1.5.

**Consolidation evidence (S0571–S0596, integration `06deaa0b9`) [V/I]:** confirmed residual findings in the fresh-session sections §8.151–§8.155: 68 (one high, D-01, introduced at window settlement, not at drafting), **5.5 per 1,000 lines**, against about 55 in the pilot sections §8.144–§8.150 at S0528–S0570 (**5.0 per 1,000 lines**, one real high). By class: missed existing home 16, dropped qualifier 14, overstated lineage 4. No critical finding; no theory lost that the consolidation did not catch. **Reading:** residual defects are about level with the pilot (+10% per line, within the noise of different sources); the missed-home class is the visible cost of a fresh context [I]. **Verdict on P-3:** cost −27% per line, time −8%, residual quality about level. **Recommended for Rulebook v1.5:** a fresh session at each consolidation, with the handover's lessons (search existing homes first; lineage as "not shown independent"); not more often. Also seen: four defects introduced by window-settlement re-homings in §8.155, a v1.5 point for how settlement edits are checked.
