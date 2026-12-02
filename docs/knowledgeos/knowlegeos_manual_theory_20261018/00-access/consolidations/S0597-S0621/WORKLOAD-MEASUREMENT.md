# Workload and X-1 measurement, consolidation S0597–S0621: phase A (timestamps and usage only)

| Field | Value |
|---|---|
| Date | 2026-12-02 (computed 2026-12-02T12:55:43Z) |
| Plan | `03-methodology/MEASUREMENT-PLAN-S0597-S0621.md` (`26d28d98d`, fixed before any figure): **classification unchanged** |
| Decision | the Principal's instructions of 2026-12-02T11:38:52Z §3; the next step confirmed by "yes" (addendum 2026-12-02T12:50:36Z) |
| Script | `measure_workload.py` sha256 `46ffd41932e362e18f20817575f4b95c7bdd4e7eef596998124ad7d951442c04`; command `python3 measure_workload.py` (prints JSON). It reads from the session records only each entry's timestamp, message id and usage, and its record type (to count compactions); **no message text, no tool input** |
| Check | `check_workload_measurement.py` (W1–W13, written first; tests structure, labels and limits, not the figures' truth) |
| Labels | **measured** (from records) · **estimated** (method stated) · **unavailable** (the allowed sources cannot give it) · [I] interpretation |

## 1. Identification of the sessions [V]

| Span | Professor's main record | Evidence |
|---|---|---|
| A: C157–C161 (v1.4 with the pilot practices), S0571–S0596 | `b0d250d8…` (first entry 2026-12-01T17:50:20Z) | starts 92 s before the first window event (17:51:52Z); every step dispatch of C157–C161 has at least one reviewer record in its folder starting within 180 s |
| B: C162–C168 (v1.5), S0597–S0621 | `71a8c7a9…` (last entry 2026-12-02T09:12:55Z) | ends 13 s after the settlement commit `cf8d2853a` (09:12:42Z); every step dispatch of C162–C168 has at least one reviewer record starting within 180 s |

`c3186289…` (2026-12-01T22:04–22:10, 52 usage messages, no reviewer records) overlaps neither window interval and is **unidentified**: excluded. Matching is by timestamps alone. A reviewer record is matched to the step dispatch nearest its first entry (within 180 s), and split only at a later dispatch of the same window (a reviewer resumed for step 2).

## 2. The windows overlap in time [V]

The **windows overlap**. C157–C161 run interleaved between 17:51 and 19:06; C162–C168 between 23:03 and 05:51. The Professor reads and drafts the next window while reviewers work on earlier ones. A minute of main-session activity therefore cannot be assigned to one window or one stage from timestamps. Stage-event times record order, and wall-clock includes pauses (C166's step 2 ran from 00:11 to 05:14). The window interval excludes the one consolidation annotation (stage `settle-cons`, 21:07:14Z).

## 3. Per span [measured unless labelled]

| | Span A (v1.4 + pilot) | Span B (v1.5) |
|---|---|---|
| Sources, lines (read log, full depth) | 25; 12,264 (491 per source) | 25; 4,696 (188 per source) |
| Window interval, wall-clock minutes | 75 | 408 |
| Professor main session, active minutes (a minute with any recorded entry) | 52 | 94 |
| Compactions in the window interval | 0 | 4 |
| Main-session tokens: uncached input · cache creation · cache read · output | 282 · 572,820 · 54,602,358 · 203,315 | 850 · 1,764,236 · 88,980,335 · 516,395 |
| Reviewer runs (step 1 and 2), active minutes | 83 | 115 |
| Reviewer tokens: uncached input · cache creation · cache read · output | 522 · 2,122,623 · 35,027,285 · 415,440 | 678 · 3,146,321 · 49,666,505 · 619,761 |
| Check runs (`window_checks.py`, stage events) | 14 | 31 |
| Outside the window interval, main session active minutes (consolidation and the rest) | 58 | 94 |
| Reviewer records not matched to a window step (after the windows; [I] consolidation reviewers, not verified) | 15 | 15 |

Token kinds are reported apart: input, cache creation, cache read and output are not added, since they differ in cost and meaning. Tokens are taken per message id once, from its last usage entry; cumulative session totals are not allocated to stages.

**These are an indication only, not a measure of workload** (the spans differ in source length, 491 against 188 lines per source; a normalised figure does not show equivalent workloads):
- main session: span A 2.1 per source; 4.2 per 1,000 lines; span B 3.8 per source; 20.0 per 1,000 lines;
- reviewers: span A 3.3 per source; 6.8 per 1,000 lines; span B 4.6 per source; 24.5 per 1,000 lines.

## 4. Per window, reviewer runs [measured]

| Window | Step 1 active minutes | Step 2 active minutes | Output tokens | Records | Label |
|---|---|---|---|---|---|
| C157 | 3 | 9 | 63,196 | 2 | measured |
| C158 | 3 | 11 | 73,798 | 2 | measured |
| C159 | 3 | 10 | 77,196 | 2 | measured |
| C160 | 7 | 13 | 90,014 | 3 | measured |
| C161 | 6 | 18 | 111,236 | 4 | measured |
| C162 | 3 | 7 | 57,087 | 2 | measured |
| C163 | 2 | 10 | 72,602 | 2 | measured |
| C164 | 6 | 19 | 145,063 | 4 | measured |
| C165 | 3 | 10 | 61,996 | 2 | measured |
| C166 | 5 | 11 | 87,058 | 3 | measured |
| C167 | 8 | 19 | 141,201 | 4 | measured |
| C168 | 3 | 9 | 54,754 | 2 | measured |

Two records for one step where a window had two inventories or reviews (C161, C164, C167), C160 (inventory A and a second blind inventory B; B's author then reviewed), and C166 (a repeated dispatch on record).

## 5. The plan's three classes, and the adopted question

| Class | Span A | Span B | Label |
|---|---|---|---|
| Intellectual: reconstruction and reasoning | inside the main session's 52 min | inside the main session's 94 min | **unavailable** in phase A: reading, drafting and the reasoning part of settlement share minutes with checks, briefs and records in one interleaved session |
| Verification | reviewers 83 min; checks 14 runs | reviewers 115 min; checks 31 runs | **measured** for the reviewers; check minutes **unavailable** (runs counted) |
| Procedural: documenting and administering | inside the main session | inside the main session | **unavailable** in phase A |

**The adopted question** (how the extra work divides between intellectual and procedural effort): span B used +42 main-session active minutes and +32 reviewer minutes against span A [measured]. The reviewer part is verification; how the main-session difference divides between intellectual and procedural work is **unavailable** in phase A. The two axes are kept apart: what the review stages produced (discoveries against corrections) comes from established findings only, and the unverified spot-check cases are not used. The settlement approximation (report saved → first book edit = reasoning) needs the first book edit's time, which timestamps alone do not give: **unavailable**.

**Every difference here is not attributed to v1.5** without more: the spans differ in source length (491 against 188 lines per source), kind, execution (a usage-limit pause, four compactions in B), and tools. No difference above is attributed to v1.5 without ruling these out.

## 6. Avoidable overhead (direction item 7) [measured counts; minutes unavailable]

- Compactions in the window interval: A 0, B 4 (re-reading after compaction is procedural; its minutes are unavailable in phase A).
- Briefs written by hand (stage events): A 0, B 6. Recorded corrections of records: A 5, B 4. Recorded deviations: A 0, B 1.
- Check runs: A 14, B 31; several regenerate the same report within minutes (C166: three runs in 44 s).
- Which of these the approved method requires, and which tooling or context loss caused, is for H with the per-item evidence; here they are counts.

## 7. X-1 (a fresh session per span) [V/I]

[V] Each span ran in its own session: A from 17:50, B from 23:00, and S0622 onward in a third (from 09:23 on 2026-12-02). [V] A fresh session did not prevent **compaction** within a 25-source span: B had four in its window interval, A none. [I] The cost of re-reading after compaction, which X-1 is meant to reduce, is unavailable in phase A. X-1's second span is measured at its own consolidation; this phase does not judge X-1.

## 8. Phase B: a proposal, not made

The plan's sources are *timestamps and usage fields only*. With interleaved windows they cannot split the main session's minutes by window and stage, which is what the adopted question needs. **Proposal (for the Principal; not made):** read, in addition, the **tool names and file paths** of the Professor's main-session tool calls, with no text and no tool output. A Read of a corpus path is reading; a Write or Edit of a chapter file is drafting or settlement editing (the first one after a report's save fixes the settlement split); a brief file is a brief; stage events, window notes and commits are records; reads after a compaction boundary are re-reading. *Consequence:* the classification stays unchanged; the plan's sources row widens, which is why it is the Principal's decision; the figures computed so far stand.
