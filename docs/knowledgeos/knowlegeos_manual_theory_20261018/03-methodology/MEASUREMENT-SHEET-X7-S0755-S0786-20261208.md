# X-7 measurement sheet: consolidation S0755–S0786 (Rulebook v1.7, windows C205–C210)

| Field | Value |
|---|---|
| Status | **The Governance Engineer's measurement sheet.** This version holds **M7 only**, for the v1.7 methodology fitness review (hold 2026-12-08T19:52:53Z; spec 20:00:25Z; mapping 20:05:59Z; check approved 20:13:18Z; one M7 20:15:30Z). M1–M6 (decided 2026-12-07T15:32:19Z, Q3) wait with the settlement, which is held; their check (`check_measurement_sheet_x7_s0755_s0786.py`) fails until they are written. |
| Prepared by | the Governance Engineer (session nrna1-ba), 2026-12-08 |
| Check | `03-methodology/checks/check_measurement_sheet_x7_m7_s0755_s0786.py`, committed before this sheet (`56747b9cf`; night split `da3cb56b1`; tokens by phase and the professor-role correction `a93ebfc1d`). Every `name = value` figure is recomputed by the check from git, the records and, with `--transcripts`, the local session records (never committed). |
| Independence | Every [I] column has a GE cell and a verifier cell. The verifier cells read "pending" until one fresh verifier session classifies them from the records alone (decision 20:00:25Z); disagreements stay side by side. `--final` then forbids "pending". |
| Shareable | No book or corpus text: finding IDs, paths, commits and figures only (decision 20:00:25Z; checked by M7.9). |

**Labels.** **[V]** recomputed by the check · **[I]** interpretation · **[U]** not established. **Nothing here judges whether v1.7 is retained, amended or reconsidered; that is the Principal's (20:05:59Z).**

## M7. The cost and the controls of consolidation S0755–S0786, to the hold

Boundary [V]: commits from the consolidation's first commit `ee01991cc` (2026-12-07T15:52:20Z) to the hold's record `bfd9c3da7` (2026-12-08T19:53:11Z); M7.10 from C210's settlement `e307b3ab1`, as decided at 06:18:44Z. Excluded: the batch pass and the settlement, which had not happened.

### M7.1 Activity (not productivity) [V]

Activity only: a commit or a line says nothing about value. No ratio is formed.

- All: `m7 commits = 172`.
- Book (`06-theory/` outside the review folder): `m7 book commits = 14`, `m7 book lines added = 511`, `m7 book lines removed = 452`.
- Review records (`CONSOLIDATION-S0755-S0786/`, including saved copies, diffs and reports): `m7 review commits = 52`, `m7 review lines added = 57032`, `m7 review lines removed = 11`.
- Decision record: `m7 decisions commits = 22`, `m7 decisions lines added = 236`, `m7 decisions lines removed = 0`.
- Checks and gates: `m7 checks commits = 63`, `m7 checks lines added = 2794`, `m7 checks lines removed = 33`.
- Session log (the GE's and the Professor's lines): `m7 logs commits = 39`, `m7 logs lines added = 41`, `m7 logs lines removed = 0`.
- Other lane paths: `m7 other commits = 2`, `m7 other lines added = 23`, `m7 other lines removed = 0`.

### M7.2 Time [V]

Kinds fixed in the check before the data was read: principal wait (a question to the Principal until its answer); tool (a tool call until its result); active (any other gap of 5 minutes or less, directly recorded); waiting (a longer gap ending in a new message); unattributed (any other longer gap). Night = 22:00–06:00 UTC, shown beside its total, nothing reclassified (20:13:18Z).

| Role | Active | Tool | Waiting (of which night) | Unattributed |
|---|---|---|---|---|
| GE | `m7 ge active h = 2.2` | `m7 ge tool h = 0.1` | `m7 ge waiting h = 3.3` (`m7 ge waiting night h = 0.0`) | `m7 ge unattributed h = 0.7` |
| Professor | `m7 professor active h = 2.7` | `m7 professor tool h = 0.3` | `m7 professor waiting h = 24.5` (`m7 professor waiting night h = 8.0`) | `m7 professor unattributed h = 0.5` |
| Agents (verifiers, readers) | `m7 agents active h = 4.2` | `m7 agents tool h = 0.4` | `m7 agents waiting h = 4.2` (`m7 agents waiting night h = 0.0`) | `m7 agents unattributed h = 0.7` |

Questions to the Principal: `m7 principal questions = 23`, open in all `m7 principal wait h = 21.6` hours, of which `m7 principal wait night h = 8.0` at night.

[I] Read: the active hours of all roles sum to about 9 hours in a span of about 28; most of the rest is waiting, of the Professor for the GE and of the GE for the Principal. A gap counts as active only if it is 5 minutes or less, so long thinking turns are undercounted and short idle gaps overcounted.

### M7.3 Decisions

`m7 decisions = 23` addenda in the boundary. Kinds: authority (the Principal's own authority: direction, method, a hold); substantive (a reading or wording of the theory); acceptance (of a report); procedural (order, routing, form); own-error correction. "Default rule existed": whether a rule in force at the time would have settled it without the Principal.

| Decision | Kind (GE [I]) | Kind (verifier [I]) | Default rule existed (GE [I]) | Default rule existed (verifier [I]) | Basis (GE) |
|---|---|---|---|---|---|
| 2026-12-07T16:29:53Z | procedural | pending | no | pending | repair of a term-list defect; no rule named a repair |
| 2026-12-08T05:58:31Z | authority | pending | no | pending | approval of the settlement proposal and the stage-2 form |
| 2026-12-08T06:18:44Z | authority | pending | no | pending | measures and the timing of X-7 |
| 2026-12-08T06:53:52Z | substantive | pending | no | pending | Part 1: register tags and a role wording |
| 2026-12-08T08:16:45Z | procedural | pending | no | pending | Part 2: routing of labels and sites to Parts |
| 2026-12-08T12:07:09Z | procedural | pending | no | pending | Part 3: the same verifier reads what it did not |
| 2026-12-08T12:27:49Z | acceptance | pending | no | pending | Part 3 accepted with limits |
| 2026-12-08T12:44:47Z | authority | pending | no | pending | gate per Part; standing default; narrowed commissions |
| 2026-12-08T12:48:40Z | procedural | pending | no | pending | form of appended body text |
| 2026-12-08T13:33:23Z | authority | pending | no | pending | concepts first in Part 4 |
| 2026-12-08T13:36:40Z | authority | pending | no | pending | triage into conceptual, copy, form; verifier for conceptual only |
| 2026-12-08T13:53:16Z | procedural | pending | no | pending | Part 4 send-back and an add-on |
| 2026-12-08T14:13:24Z | procedural | pending | yes | pending | routing of 50 sites to a Part 6; placement default in force (12:44:47Z) |
| 2026-12-08T14:14:11Z | acceptance | pending | no | pending | Part 4 accepted with limits |
| 2026-12-08T14:46:21Z | procedural | pending | yes | pending | Part 5 send-back under 12:44:47Z item 3; a citation corrected |
| 2026-12-08T15:04:53Z | acceptance | pending | no | pending | Part 5 accepted with limits |
| 2026-12-08T15:09:06Z | substantive | pending | no | pending | Part 6 send-back with readings of A1 lines |
| 2026-12-08T17:48:30Z | acceptance | pending | no | pending | Part 6 accepted |
| 2026-12-08T17:49:32Z | procedural | pending | no | pending | scope of the rerun list |
| 2026-12-08T18:23:12Z | substantive | pending | no | pending | fix-round send-back and the P6-61 wording |
| 2026-12-08T18:26:35Z | acceptance | pending | no | pending | fix round accepted with limits |
| 2026-12-08T19:13:43Z | authority | pending | no | pending | the batch pass and the A1 remainder's route |
| 2026-12-08T19:52:53Z | authority | pending | no | pending | the hold and this review |

### M7.4 Rounds and rework

Verifier documents saved per Part [V] (report plus supplements): `m7 verifier documents part 1 = 1`, `m7 verifier documents part 2 = 1`, `m7 verifier documents part 3 = 2`, `m7 verifier documents part 4 = 2`, `m7 verifier documents part 5 = 3`, `m7 verifier documents part 6 = 2`, `m7 verifier documents part 6 fixes = 2`.

Each extra round or correction, with its cause. Causes: context capacity, time, tool or access failure, unclear commission or scope, deliberate exclusion, GE error, editor error, defect found.

| Round | Part | Record | Cause (GE [I]) | Cause (verifier [I]) | Basis (GE) |
|---|---|---|---|---|---|
| R1 | 3 | 2026-12-08T12:07:09Z; 2026-12-08T12:27:49Z; 2026-12-08T12:44:47Z | unclear commission or scope | pending | the commission listed more than one session read; 12:44:47Z then narrowed commissions |
| R2 | 4 | 2026-12-08T13:53:16Z; 2026-12-08T14:14:11Z | deliberate exclusion | pending | items marked read in part or not read |
| R3 | 5 | 2026-12-08T14:46:21Z; 2026-12-08T15:04:53Z | deliberate exclusion | pending | items read in part or through the record's quotations |
| R4 | 6 | 2026-12-08T15:09:06Z; 2026-12-08T17:48:30Z | deliberate exclusion | pending | claim bodies not read whole |
| R5 | 6 | 2026-12-08T15:04:53Z; 2026-12-08T17:49:32Z | defect found | pending | A1 lines Part 5 missed went to Part 6's fix round (96 rows) |
| R6 | 6 fixes | 2026-12-08T18:23:12Z | deliberate exclusion | pending | judged from diff context, no claim read whole |
| R7 | 6 fixes | 2026-12-08T18:26:35Z | context capacity | pending | the supplement says its context ran out |
| R8 | 6 fixes | `dbf11c926` | GE error | pending | the GE's gate counted a quotation missing before the round |
| R9 | 2 | `503cee512` | GE error | pending | the GE's fix check took a record length from a message |
| R10 | 5, 6 | `e6c9253f1` | GE error | pending | the GE's go for Part 6 missed its overlap with files Part 5's verifier was reading |
| R11 | 4 | 2026-12-08T13:53:16Z | GE error | pending | the GE's add-on named a summary site that does not exist |
| R12 | 5, 6 | 2026-12-08T14:46:21Z | editor error | pending | a citation in the records named the wrong source |

### M7.5 Controls (Rulebook §0 as written)

A Rulebook control maps to the principle §0 states for it, quoted, or "not assigned [U]" where §0 names none; a second principle only by a named dependency. A control from the Principal's decisions names its record and carries no Rulebook principle or concern. **Assignment basis** keeps three cases apart (20:25:35Z): *explicit* (§0's text names the control's mechanism under a principle), *interpretation* (a reading, never entered in the Principle column) and *unassigned* (§0 names nothing). Correction (GE, 20:25:35Z): the first version entered P1 for the hand review of restatements; §0 names the defect, not the review, under P1, so the Principle cell now reads "not assigned [U]" and P1 stands as the GE's reading only.

| Control | Origin | Kind | Principle (Rulebook) | Concern (Rulebook) | Second principle | GE reading [I] | Verifier [I] | First catches | Repeats | Assignment basis (GE [I]) | Assignment basis (verifier [I]) |
|---|---|---|---|---|---|---|---|---|---|---|---|
| Settlement verifier | RB §6 | Rulebook requirement | P3 (§0: separate review sessions) | Verification | — | first caught every in-part finding of M7.6; four of its six reports were sent back for incomplete reading | pending | #11; #16; #28; #2; #8; #10; #18; #21; #22; #21; #32; #11; #27; #34; P6-40; P6-43; P6-45; P6-46; P6-61 | send-backs re-read items the first report had listed | explicit: §0 [P3] names separate review sessions | pending |
| Change record | RB §6 | Rulebook requirement | not assigned [U] | Verification | — | the records the verifiers read; no defect attributed to it | pending | — | — | unassigned | pending |
| Inbound citations (R3) | RB §6 | Rulebook requirement | not assigned [U] | Verification | — | run per Part; flags disposed; no defect recorded as first caught by it | pending | — | — | unassigned | pending |
| Hand review of restatements | RB §6 | Rulebook requirement | not assigned [U] | Fidelity | — | P1 [I]: §0 [P1] names a dropped qualifier in a restatement as its defect; performed inside the verifier's reading, not separable in the records | pending | — | — | interpretation | pending |
| Mechanical checks | RB §2 | Rulebook requirement | not assigned [U] | — | — | run by the gates; flags disposed as false alarms in the records read | pending | — | — | unassigned | pending |
| GE fix check | 2026-12-08T05:58:31Z | Principal-authorised procedural control | — | — | — | confirmed each fix applied; caught its own defect once | pending | W6 | — | — | not applicable |
| GE gate per Part | 2026-12-08T12:44:47Z | Principal-authorised procedural control | — | — | — | blocked commits until tools ran; caught its own defect once | pending | G6 | — | — | not applicable |
| Read everything listed | 2026-12-08T12:44:47Z | Principal-authorised procedural control | — | — | — | produced the send-backs of R2–R4 and R6 | pending | — | — | — | not applicable |
| Standing default | 2026-12-08T12:44:47Z | Principal-authorised procedural control | — | — | — | applied optional fixes and routing without a question | pending | — | — | — | not applicable |
| Triage K-C, K-P, K-F | 2026-12-08T13:36:40Z | Principal-authorised procedural control | — | — | — | narrowed the verifier to conceptual items from Part 5 on | pending | — | — | — | not applicable |

### M7.6 Findings cross-reference (existing IDs only)

Documented findings only: the verifiers' in-part findings and the defects of the GE's own checks. IDs keep their record's numbering; #11 and #21 each occur in two Parts and are told apart by their record. **Count (reconciled 20:25:35Z):** 21 rows = 19 verifier findings (Part 1: 3; Part 2: 6; Part 3: 1; Part 4: 1; Part 5: 3; Part 6: 4; Part 6 fix round: 1) + 2 defects of the GE's own checks (G6, W6). The GE's report to the Principal said "17" verifier findings: it counted the IDs listed once each in M7.5's first-catches cell, where #11 and #21 appeared once for two findings each; the cell now lists all 19. By the GE's [I] classes the 19 are 16 conceptual, 2 wording, 1 citation.

| Finding | Defined in | First control | Later controls | Class | Outcome | Correction | Verifier [I] |
|---|---|---|---|---|---|---|---|
| #11 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-1.md` | Settlement verifier | GE fix check | conceptual | confirmed | 026074889 | pending |
| #16 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-1.md` | Settlement verifier | GE fix check | conceptual | confirmed | 026074889 | pending |
| #28 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-1.md` | Settlement verifier | GE fix check | conceptual | confirmed | 026074889 | pending |
| #2 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-2.md` | Settlement verifier | GE fix check | conceptual | confirmed | 23c1a9472 | pending |
| #8 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-2.md` | Settlement verifier | GE fix check | conceptual | confirmed | 23c1a9472 | pending |
| #10 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-2.md` | Settlement verifier | GE fix check | wording | confirmed | 23c1a9472 | pending |
| #18 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-2.md` | Settlement verifier | GE fix check | conceptual | confirmed | 23c1a9472 | pending |
| #21 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-2.md` | Settlement verifier | GE fix check | wording | confirmed | 23c1a9472 | pending |
| #22 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-2.md` | Settlement verifier | GE fix check | citation | confirmed | 23c1a9472 | pending |
| #21 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-3.md` | Settlement verifier | GE fix check | conceptual | confirmed | b7f9b80dd | pending |
| #32 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-4.md` | Settlement verifier | GE fix check | conceptual | confirmed | 8f9ba5d0f | pending |
| #11 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-5.md` | Settlement verifier | GE fix check | conceptual | confirmed | 8e9414376 | pending |
| #27 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-5.md` | Settlement verifier | GE fix check | conceptual | confirmed | 8e9414376 | pending |
| #34 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-5.md` | Settlement verifier | GE fix check | conceptual | confirmed | 8e9414376 | pending |
| P6-40 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-6.md` | Settlement verifier | GE fix check | conceptual | confirmed | 4034ed62c | pending |
| P6-43 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-6.md` | Settlement verifier | GE fix check | conceptual | confirmed | 4034ed62c | pending |
| P6-45 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-6.md` | Settlement verifier | GE fix check | conceptual | confirmed | 4034ed62c | pending |
| P6-46 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-6.md` | Settlement verifier | GE fix check | conceptual | confirmed | 4034ed62c | pending |
| P6-61 | `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-6-FIXES.md` | Settlement verifier | GE fix check | conceptual | confirmed | 8143f0ba5 | pending |
| G6 | `00-access/consolidations/S0755-S0786/check_part6_fix_gate.py` | GE gate per Part | — | process | confirmed | dbf11c926 | pending |
| W6 | `00-access/consolidations/S0755-S0786/check_part2_verifier_fixes.py` | GE fix check | — | process | confirmed | 503cee512 | pending |

### M7.7 Open items at the hold

- The batch pass (wording, form, carried flags), decided and held: 2026-12-08T19:13:43Z.
- The bare-A1 remainder, an open item for X-7: 2026-12-08T19:13:43Z.
- The settlement, the origin analysis and the X-7 decision: 2026-12-08T06:18:44Z.
- M1–M6 of this sheet, with their check `03-methodology/checks/check_measurement_sheet_x7_s0755_s0786.py`.
- Rulebook §0 states one principle per rule, but most rules carry no principle in the text (M7.5's "not assigned [U]"): `03-methodology/RULEBOOK-v1.7.md`.
- The earlier transcript given to the outside reviewer, a reported deviation not ruled on: 2026-12-08T20:00:25Z.

### M7.8 Limits

- **Only the documented control contribution is measured.** A catch that was never written down is not counted and not denied; it is not established.
- **Time.** "Active" is a gap of 5 minutes or less between recorded events; longer gaps are waiting or unattributed, never assumed to be work. The transcripts show events, not thought; the 21.6 hours a question stood open include 8.0 night hours and the Principal's other work.
- **Coverage of the transcripts.** The lane's sessions only (the Professor sessions and the GE session, with their agents). Phases overlap from Part 4 on; M7.10 assigns tokens by time.
- **Classes and causes** are the GE's [I] until the verifier has classified them; the GE is a party to R8–R11 and to every decision's question.
- **Not traced within the bound:** the origin of the decision-record discipline (check before record); which control first caught the citation of R12; findings of the readers' reports before the integration.
- **The earlier transcript** held excerpts of book text, as its recipient stated (session log, 2026-12-08); not ruled on.
- **Shareable:** the sheet holds no book or corpus text.
- **The bound of 2–3 hours** for this sheet was kept; what it could not cover is named above.

### M7.10 Tokens by phase [V]

Weights as M1; millions of weighted tokens; from C210's settlement to the hold. Review `m7 tokens M review = 26.8`; integration `m7 tokens M integration = 3.0`; proposal `m7 tokens M proposal = 3.6`; Part 1 `m7 tokens M part 1 = 8.4`; Part 2 `m7 tokens M part 2 = 10.0`; Part 3 `m7 tokens M part 3 = 7.4`; Part 4 `m7 tokens M part 4 = 4.9`; Part 5 `m7 tokens M part 5 = 5.2`; Part 6 with its fix rounds `m7 tokens M part 6 = 18.0`; total `m7 tokens M total = 87.5`.

[I] For scale: the GE's unchecked figure of 2026-12-08T06:18:44Z put the reading of windows C205–C210 at 68.4 M.

### M7.11 Role by phase [V, derived] (decision 2026-12-08T21:07:01Z)

Derived from event timestamps by M7.2's rule, not a time sheet: what a role did inside an interval is not recorded. Active and tool hours are disjoint (each gap has exactly one kind), two decimals. Each role's split sums exactly to its M7.2 figure (the check tests it); M7.2 rounds per role to one decimal, which is why 2.2 + 2.7 + 4.2 = 9.1 and 0.1 + 0.3 + 0.4 = 0.8 there, against the exact totals here.

| Role | review | integration | proposal | part 1 | part 2 | part 3 | part 4 | part 5 | part 6 |
|---|---|---|---|---|---|---|---|---|---|
| reader | `m7 split reader review active h = 2.37` · `m7 split reader review tool h = 0.25` | — | — | — | — | — | — | — | — |
| integration | — | `m7 split integration integration active h = 0.26` · `m7 split integration integration tool h = 0.02` | — | — | — | — | — | — | — |
| verifier | — | — | — | `m7 split verifier part 1 active h = 0.25` · `m7 split verifier part 1 tool h = 0.01` | `m7 split verifier part 2 active h = 0.33` · `m7 split verifier part 2 tool h = 0.02` | `m7 split verifier part 3 active h = 0.16` · `m7 split verifier part 3 tool h = 0.02` | `m7 split verifier part 4 active h = 0.08` · `m7 split verifier part 4 tool h = 0.01` | `m7 split verifier part 5 active h = 0.11` | `m7 split verifier part 6 active h = 0.63` · `m7 split verifier part 6 tool h = 0.04` |
| professor | `m7 split professor review active h = 0.41` · `m7 split professor review tool h = 0.02` | `m7 split professor integration active h = 0.02` | `m7 split professor proposal active h = 0.14` · `m7 split professor proposal tool h = 0.01` | `m7 split professor part 1 active h = 0.35` · `m7 split professor part 1 tool h = 0.04` | `m7 split professor part 2 active h = 0.3` · `m7 split professor part 2 tool h = 0.02` | `m7 split professor part 3 active h = 0.4` · `m7 split professor part 3 tool h = 0.02` | `m7 split professor part 4 active h = 0.4` · `m7 split professor part 4 tool h = 0.03` | `m7 split professor part 5 active h = 0.2` · `m7 split professor part 5 tool h = 0.03` | `m7 split professor part 6 active h = 0.47` · `m7 split professor part 6 tool h = 0.08` |
| ge | `m7 split ge review active h = 0.25` · `m7 split ge review tool h = 0.02` | `m7 split ge integration active h = 0.01` | `m7 split ge proposal active h = 0.2` · `m7 split ge proposal tool h = 0.01` | `m7 split ge part 1 active h = 0.3` · `m7 split ge part 1 tool h = 0.01` | `m7 split ge part 2 active h = 0.13` · `m7 split ge part 2 tool h = 0.01` | `m7 split ge part 3 active h = 0.38` · `m7 split ge part 3 tool h = 0.01` | `m7 split ge part 4 active h = 0.15` · `m7 split ge part 4 tool h = 0.02` | `m7 split ge part 5 active h = 0.15` · `m7 split ge part 5 tool h = 0.02` | `m7 split ge part 6 active h = 0.6` · `m7 split ge part 6 tool h = 0.04` |

Totals: active `m7 split active total h = 9.04`, tool `m7 split tool total h = 0.77`; together 9.81 hours.

**Your seven categories, from this split [I]** (role and phase stand in for task, which is not recorded; sums of the cells above, two decimals):

| Category | Hours | Roles and phases summed | What stays unknown |
|---|---|---|---|
| 1–2. Source reading, research and analysis | 3.50 | readers (review) 2.62; integration reviewer 0.28; Professor in review, integration and proposal 0.60 | reading apart from analysis inside a session |
| 3, 4, 6. Editing, copy maintenance, rework | 2.34 | Professor in Parts 1–6 | the split among the three; the Professor's record-keeping inside it |
| 5. Conceptual verification | 1.66 | verifiers in Parts 1–6 | the share of send-back rounds inside each verifier session |
| 7. Checks, administration, decision handling | 2.31 | GE in all phases | the Professor's administrative share (counted in row 3, 4, 6) |
| Total | 9.81 | | |

[I] Parts 5 and 6, where the relabelling across 73 files outside the review lay, took 2.37 hours of the 9.81 (Professor 0.78, verifiers 0.78, GE 0.81); Part 5 also held conceptual items, and the phases overlap from Part 4 on, so this share is an upper reading, not a measure of the relabelling alone.
