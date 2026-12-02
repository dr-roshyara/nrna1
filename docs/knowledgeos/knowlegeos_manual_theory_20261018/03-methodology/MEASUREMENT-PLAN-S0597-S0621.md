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
