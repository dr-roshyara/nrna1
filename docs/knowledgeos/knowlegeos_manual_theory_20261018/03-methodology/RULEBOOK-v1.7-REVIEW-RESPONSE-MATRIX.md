# Rulebook v1.7 candidate: response to reviews L and T

| Field | Value |
|---|---|
| Status | **The Governance Engineer's response**, after both reports were saved verbatim: `RULEBOOK-v1.7-REVIEW-LANE.md` (sha256 `1f939d2bb7509996539ec8db02b6edc3b0b79150b6dad28544de062b814c8488`, `56d4881b0`) and `RULEBOOK-v1.7-REVIEW-THEORY.md` (sha256 `c5d20dee2de230d47f704d3bbfa68fe204b93ff13835b4df26e0cf9dc5e22f68`, `2700bbf55`). It **decides nothing**: it states how each finding will be corrected in the candidate, under the decision of 2026-12-04T11:30:19Z ("corrections and an independent verification follow, as for v1.6"); rows marked *to the Principal* wait for the Principal's answer |
| Check | `03-methodology/checks/check_v17_response_matrix.py` (M1–M3), committed before this matrix (`3ce0b560b`) |

**Overlap [V].** The two reports, written blind to each other, agree on the two highest-rated findings (C-01's change-record sentence; the role-extract gate) and on most majors. Pairs are cross-referenced below.

## Findings and dispositions

| ID | Same as | Finding (short) | Disposition and correction |
|---|---|---|---|
| L-1 | T-1 | C-01 removes copy edits from the change record and the verifier's inventory (critical) | **accept**: delete the sentence; the change record keeps one line per copy edited (compact form: copy of X-nn · site · before · after); every copy edit is a settlement edit, in the verifier's inventory whatever the tool lists; the tool's output is never the inventory |
| L-2 | T-16 | Status-mark definitions replaced by a pointer to v1.6 | **accept**: carry v1.6's status-marks row verbatim, add the v1.7 marks with "in force once this rulebook is"; drop the undefined "experiment until its trial reports"; extend the text check (T4) to the header table |
| L-3 | T-2 | Role extracts: §6's one-window condition bypasses the approval line | **accept**: "used in a live window only by the Principal's decision on X-6's measures (§13)"; the rulebook governs and stays available |
| L-4 | T-6, T-7 | X-6 confounds two factors, lacks a control and frozen inputs; extracts can omit rules and go stale | **accept**: arms (same model + full text as replication control, run twice; cheaper model + full text; same model + extract); GE-built frozen copies of the pre-settlement state; arm labels blinded; extract carries its sources' sha256, a stale extract refused; a completeness test; the marking approved by the Principal before the trial |
| L-5 | T-4, T-5, T-21 | X-7: no end, stale "as amended", series cap unclear, no reading-quality measure | **accept**: runs until the first v1.7 consolidation, continued or stopped there; "while X-7 runs (§3)"; the coherent-series cap 6,000 while X-7 runs; add findings per 1,000 lines by class, reconstruction-miss codes, MISSING/DISTORTED coverage rows; a decision question with tokens and quality side by side |
| L-6 | T-3 | X-7 stop thresholds from a broken series; C-01 and C-02 bias toward passing | **accept**: thresholds stated as v1.6 references that trigger a report, not a baseline; V1's share computed on claim rows (Phase A's claim class), which C-01 does not change; the expected direction of the biases recorded |
| L-7 | T-13 | [P5] omits the fresh session per window (07:29:14Z) and the V2 standing default | **accept**: name both in the [P5] paragraph and X-7's limitation; token figures across the boundary not attributable to window size |
| L-8 | T-13 | X-1, X-4, X-5 conditions stale after v1.7 | **accept**: X-1 compared only within v1.7 spans from the first v1.7 consolidation; X-4 and X-5 not before the second v1.7 span, at different consolidations, each by its own approval line |
| L-9 | T-9 | §6.4, §10 and §14 still call A6/A7 proposed or not applied | **accept**: §6.4's transitional sentence updated (applied at v1.6 synchronisation); §10's severity code rewritten to A6 as decided 10:55:30Z with the added line, in force from v1.7 synchronisation; §14 row updated; a check that no "proposed A6" or "not yet there" survives |
| L-10 | T-8 | A6's added line sets a default by location and narrows "material omission" / "wrong concept status" | **to the Principal**: decided text; Q1 below |
| L-11 | T-8 | The added line not limited to non-critical findings; conflicts with §6.5's F4 rule | **to the Principal**: part of Q1 (scope it "among findings not critical, subject to §6.5's F4 rule") |
| L-12 | T-8 | "Tail" and "record" defined inconsistently across §10, C-01, Phase A | **to the Principal**: part of Q1 (define both by the §10 location codes); the §10 coding of a change-log row and a .5/.6 copy is stated in any case |
| L-13 | T-14 | Direct line: "never blocks" unbounded against the stops; "routine" undefined; log unnamed | **accept**: except where §3 stops (c), (d), §6 item 6 or §7 stop the work, and except a step the question could change (§3's test); routine is a closed list (report saved or sent, check run, commission sent, session name, status relayed); the day's session log; the GE lists the line's items at each consolidation |
| L-14 | T-10, T-18 | Copies check: acceptance condition vague; open qualifying set; flag duty unstated; .2/.4 and status lines not placed | **accept**: "its use changes only by an amendment (§13) after an acceptance test with planted drops (sites, kinds and thresholds stated in the amendment)"; the word set defined in the tool's documentation and the amendment; flags get a disposition; a change log's "before" text excluded; .2 and .4 stated as part of the claim's home; status and header lines added to the copies |
| L-15 | — | Change-log rows covered by no hand check after B-01 | **accept**: the targeted hand review (§6.4) extends to the change-log rows of corrected claims until the copies check passes its acceptance test; OQ-3 annotated with C-01 |
| L-16 | T-12 | C-02 (c) a GE gate per wording; "passes" could read as acceptance; "names" vague | **accept in part**: reason: the GE string check is already practice and cheap; the expected wording is taken from the change record (tool-generated where the tool exists), the GE confirms it; add "a pass is a precondition, never acceptance"; define "names" as "states the line's words as its content" |
| L-17 | — | Synchronisation content not carried; A6 final text has no home | **accept**: §14 cites the draft's Synchronisation section, corrected for the departure, as the list of targets; the A6 final text's home before synchronisation named (the decision record 10:55:30Z) |
| L-18 | T-22 | Interpretations and standing practices not listed in §13 | **to the Principal**: Q2 below |
| L-19 | — | B-02: "outcomes or counts" and "same scope" undefined; messages not covered | **accept**: outcome = any check status, verdict, judgement or count; scope = the window, consolidation or rulebook under the blind role's review; extended to messages and records the role can see |
| L-20 | T-17 | §14 rows stale or inconsistent | **accept**: v1.5 row marked history; DRAFT-OPEN-ISSUES row worded from v1.7's standpoint; `window_status.py` described as implementing §4's status lines; rows added for `RULEBOOK-v1.7-TRACEABILITY.tsv`, the extracts, the A6 brief, the window-size note |
| L-21 | T-13 | [P5] consequences not carried; series not named; token series not addressed; §0 silent | **accept**: v1.6's consequences restated (earlier baselines kept; never a change in quality alone); series named (settlement-verification counts, severity, reconstruction-miss counts); token, time and cost series across the boundary indications of the combination only; a §0 [P5] sub-bullet |
| L-22 | T-23 | C-06 rule text after one span | **accept**: the direct-line audit at the first v1.7 consolidation (items, reclassified items, any decision without the Principal), recorded in the traceability file |
| L-23 | — | A pointer resolves to current wording, not wording at settlement | **accept**: a SETTLEMENT pointer names the claim ID and the settlement commit; SETTLEMENT sections named by function, with `CONSOLIDATION-BRIEF-TEMPLATE.md` / the settlement template as their home |
| T-1 | L-1 | (as L-1) | **accept**: as L-1 |
| T-2 | L-3 | (as L-3) | **accept**: as L-3 |
| T-3 | L-6 | X-7 thresholds; also a concurrent comparison suggested | **accept in part**: as L-6; reason: a concurrent comparison (alternating sizes) is a design choice for the Principal, offered in Q3 |
| T-4 | L-5 | (as L-5; also a cost criterion) | **accept**: as L-5, with the decision question stating tokens per source beside the quality measures; after X-7 ends, §3's v1.6 limits apply unless an amendment adopts others |
| T-5 | L-5 | X-7 blind to lower review recall | **accept**: as L-5 (findings per 1,000 lines, coverage rows, residual defects in X-7 windows' sections, within v1.7 only) |
| T-6 | L-4 | (as L-4; also the alike/unlike judgement unblinded; added findings' route) | **accept**: as L-4; confirmed added findings go to the carry list with detected-by "X-6" and are counted apart; X-6 added to §10's detected-by list |
| T-7 | L-4 | (as L-4) | **accept**: as L-4 |
| T-8 | L-10 | (as L-10/11/12; also test the line on the 5 S0651 items) | **to the Principal**: Q1 below |
| T-9 | L-9 | (as L-9) | **accept**: as L-9 |
| T-10 | L-14 | (as L-14) | **accept**: as L-14 |
| T-11 | — | Copies-check output seen before the Part B hand check | **accept**: reviewers read the copies-check output only after their Part B hand check, as for Part A |
| T-12 | L-16 | C-02's evidence does not support it as a fidelity remedy; Fisher overstated; wording from the last verifier stands unverified | **accept**: C-02 presented as transcription and reference hygiene; add "wording adopted from the last verifier stands unverified for fidelity; a string check does not change that"; the agenda's §3 point 4 sentence corrected by a note; the Fisher caveat (clustering, confounding) added where cited |
| T-13 | L-7, L-8, L-21 | (as L-7/8/21; also no reason for not staggering X-7) | **to the Principal**: the corrections of L-7, L-8, L-21 are accepted; staggering X-7 by one span is Q3 below |
| T-14 | L-13 | (as L-13) | **accept**: as L-13 |
| T-15 | — | The departure reverses the default after X-7; "meaning otherwise unchanged" inaccurate; T2 accepts any listed departure | **accept**: the departure note states the reversed default; the Principal confirms each departure at approval; the departures section moves to the correction record at approval |
| T-16 | L-2 | (as L-2) | **accept**: as L-2 |
| T-17 | L-20 | (as L-20) | **accept**: as L-20 |
| T-18 | L-14 | (as L-14) | **accept**: as L-14 |
| T-19 | — | C-01's benefit overstated ("67 of 113" includes non-copy records) | **no change**: reason: the figure is in the draft and Phase A (records), not in the rule text; the traceability file will state "up to 67 rows; the share that are claim copies is not established [U]" |
| T-20 | — | "Beside the v1.6 figures" ambiguous | **accept**: the first v1.7 span's findings are coded under both rules (second coder blind) and the difference reported |
| T-21 | L-5 | (as L-5) | **accept**: as L-5 |
| T-22 | L-18 | (as L-18) | **to the Principal**: Q2 below |
| T-23 | L-22 | (as L-22; B-04's basis) | **accept**: as L-22; B-04's single-case basis noted in the traceability file |

## Questions for the Principal

- **Q1 (L-10, L-11, L-12, T-8): A6's added line.** Both reviewers find that the line, as decided, makes a material omission or a wrong concept status *normal* when it sits in the reconstruction (.2), the tail or a record, and that "tail" and "record" have competing meanings. Options: (a) keep the line as decided, stated as the one exception to A6's "no default"; (b) **amend it** (GE recommends): "Among findings not critical, and subject to Rulebook §6.5's F4 rule, a finding in the reconstruction (.2), in the tail (§10: .4–.6) or in a record (§10 location *records*) is normal unless it is a material omission or a wrong concept status, or settling it changes a claim's verdict, scope, status or home."; and in either case test it on the 5 S0651 disagreements before activation.
- **Q2 (L-18, T-22): standing practices.** List in §13 the interpretation of 10:33:02Z (minor deviation by analogy) and the standing operational decisions (V2 standing default 07:15:22Z; fresh session per window 07:29:14Z; "excluded lists are not banned" 07:36:55Z), and state for each whether it continues under v1.7. GE recommends: list all four and continue all four.
- **Q3 (T-3, T-13): X-7's design.** Start X-7 with v1.7 at S0724 (GE recommends, as decided at 08:10:52Z: "if possible encrease in next span"), or stagger it by one span so the other v1.7 changes are measured first, or alternate window sizes within the span.
