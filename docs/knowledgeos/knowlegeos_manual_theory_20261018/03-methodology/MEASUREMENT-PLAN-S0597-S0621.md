# Measurement plan, consolidation S0597–S0621 (fixed before measuring)

| Field | Value |
|---|---|
| Status | **Fixed by the Governance Engineer, 2026-12-02, before any figure is computed** (the Principal's direction for this consolidation, items 1, 3, 7; the adviser's question adopted by the Principal: "Of the additional work introduced by v1.5, how much increased AI intellectual effort directed at understanding and reconstructing source knowledge, and how much increased procedural effort directed at documenting, checking and administering that work?") |
| Rule | The classification below is set **before** measurement; changing it restarts the count (as for X-3). Measured figures and classified figures are reported apart |
| Sources | The Professor's session and its reviewer sub-sessions (timestamps and usage fields only), `STAGE-EVENTS.tsv` of C157–C168, the read log, commit times. Idle time (no recorded activity in a minute) is excluded |

## 1. What is measured [measured]

Active minutes and tokens per window and per stage, for both spans (C157–C161 under v1.4 with the pilot practices; C162–C168 under v1.5), from stage boundaries in `STAGE-EVENTS.tsv` and activity in the transcripts: reading; reconstruction and drafting (to the draft commit); checks (`window_checks.py` runs); step-1 inventory (reviewer sub-sessions); step-2 review (reviewer sub-sessions); settlement (report saved to settlement commit); briefs (generation or hand-writing); records and commits; re-reading after a context compaction; correction work (errata to settled text). Where a stage boundary is missing, the figure is marked **estimated** with the method.

## 2. How stages are classified [interpretation, fixed now]

| Class | Stages | Note |
|---|---|---|
| **Intellectual: reconstruction and reasoning** | reading; reconstruction and drafting; the reasoning part of a settlement (deciding a finding against the source and the book) | the work the mission is about |
| **Verification** | step-1 inventory; step-2 review; checks; Part B and the hand check; the concordance; the integration | supports correctness |
| **Procedural: documenting and administering** | briefs; records (stage events, window notes, X-2 rows, carry entries); commits; handovers; re-reading after compaction; hand-rewriting briefs to v1.5 | enables the other two |

**Two axes, not one** (revised 2026-12-02, before any figure was computed): the table classes **stages**; it does not say what kind of work happened inside a stage. An integration reviewer may discover a new theoretical relationship, which is intellectual discovery during verification. So the report gives (a) minutes by **stage** [measured], and (b) the **nature** of what each stage produced [classified from its outputs]: for the review stages, the share of confirmed findings that are discoveries (a relationship, derivation, contribution or contradiction the draft lacked) against corrections of fidelity, placement or procedure, taken from the findings analysis. Reviewer work is not forced into "verification" because a reviewer did it.

A settlement is split by a rule fixed now: the minutes from a report's save to the first book edit count as reasoning; the minutes from the first book edit to the commit count as procedural (editing and recording). This is an approximation and is reported as such.

## 3. What will be reported

1. Per span and per class: active minutes, tokens, per source and per 1,000 lines (indications only; the spans differ in source length, 490 against 180 lines per source on average).
2. **The answer to the adopted question:** of the extra active minutes in C162–C168 over C157–C161, how many fall in each class, with the measured and classified parts apart.
3. **Avoidable overhead** (direction item 7): procedural work the approved method does not require (for example, hand-rewriting briefs because the generator lagged; re-reading after compaction).
4. What the figures cannot show: the quality of the reconstruction. That comes from the consolidation (findings, X-3, the verification protocol), not from time.

## 4. Phase B: tool names and file paths (fixed 2026-12-02T13:02:12Z, before any phase B figure)

**Authority:** the Principal's decision 1 at the S0622–S0647 gate (decision record, addendum 2026-12-02T13:01:12Z). The §2 classes stay as fixed (classification unchanged); only the sources widen.

**What is read, and nothing else:** for each tool call in the Professor's main session, the **tool name**, and for Read, Write and Edit calls the **`file_path`** argument; no other argument (no command text, no edit strings, no prompts, no messages) and **no tool output**. The usage and timestamp fields of phase A stay as they were.

**Sessions and periods:** span A `b0d250d8…`, span B `71a8c7a9…` (their window intervals, as in phase A), and span C (S0622–S0647) `52b12e1f…` with its window interval, once its windows' STAGE-EVENTS are read. No other session.

**Mapping, fixed now** (a minute's class is shared equally among the classes of the tool calls in it):

| Tool call | Stage | Class (§2) |
|---|---|---|
| Read of a corpus source (outside the lane's folders) | reading | Intellectual |
| Read of a book file (`06-theory/manuscript/chapter_*`) | reconstruction and drafting (reading homes) | Intellectual |
| Write/Edit of a book file before the window's step-2 report is saved | reconstruction and drafting | Intellectual |
| Write/Edit of a book file after that report is saved | settlement editing (§2's approximation: report save → first book edit = reasoning, then editing = procedural) | Procedural for the edit minutes; the minutes from the report's save to the first book edit count as Intellectual |
| Write/Edit of a brief (`BRIEF-*`) | briefs | Procedural |
| Write/Edit of records (STAGE-EVENTS, WINDOW-NOTES, SETTLEMENT, TODO, CONTEXT, session logs, handovers, the register, the theory map) | records | Procedural |
| Read of a path already read before a compaction boundary, after that boundary | re-reading after compaction | Procedural |
| Agent, SendMessage | step-1/step-2 dispatch | Verification |
| **Bash**, and every other tool | **name only**: not allocated | reported as unallocated minutes |

**Expected yield, stated before measuring:** in span B, 778 of 1,007 tool calls are Bash (tool names and argument-key names counted, no values read; addendum 13:01:12Z, GE item 2). Phase B will therefore leave a large share of minutes unallocated; the report states that share. Reading Bash command text by script would close it, but it reads arguments and is **not** authorised.

**Reported apart:** phase A figures stand; phase B adds the allocated shares and the unallocated share for each span; the settlement split is an approximation.
