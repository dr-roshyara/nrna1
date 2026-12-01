# Working instructions in force under Rulebook v1.4

| Field | Value |
|---|---|
| Status | **History: superseded by Rulebook v1.5** (approved 2026-12-01T22:57:21Z). Every row below is carried into v1.5 with a disposition in `RULEBOOK-v1.5-TRACEABILITY.tsv`. *Previously:* **Index, maintained by the Governance Engineer** (the Principal, 2026-11-03: "approve" — "The Governance Engineer keeps a one-page index of the working instructions in force under Rulebook v1.4 (each with its date and decision-record entry); the Professor and every brief cite it. Folding them into a Rulebook v1.5 is decided after the theory-turn chain.") |
| Authority | **None of its own.** Each instruction's authority is its entry in `PRINCIPAL-DECISION-RECORD-RULES-20261018.md` (cited by addendum time). If this index and the record differ, the record wins and this index is corrected |
| Rulebook | v1.5 in force (`RULEBOOK-v1.5.md`); v1.4 is history |
| Updated | 2026-12-01 (superseded) |

## Reading and windows

| # | Instruction (short form) | In force since | Record |
|---|---|---|---|
| W1 | **Standing instruction:** the Professor reads without a per-window go-ahead, stopping on stop conditions. *Gate stop replaced by W10 from the S0403–S0427 consolidation* | 2026-11-02; amended 2026-11-28 | 2026-11-02T01:21:05Z; 2026-11-28T05:35:44Z |
| W2 | **Window size:** at most 5 sources in index order (v1.4 §3), from one conversation (siblings first), ≈ 4,000 lines max; every source read full | 2026-11-03 (C101, C106) | 2026-11-03T01:32:13Z; 2026-11-03T02:51:10Z |
| W3 | **Window size after the trial (approved 2026-11-11; sent; applies when reading resumes at S0403):** up to ten sources per window within the 4,000-line cap for coherent series, review split into two commissions above five; other windows at most five; re-checked at the S0403–S0427 consolidation. *Supersedes W2's limit of five for coherent series.* Earlier trial: S0383–S0402 windows up to 10 sources S0383–S0402 windows up to 10 sources within the 4,000-line cap, review split into two commissions; trial measures reported at the S0378–S0402 consolidation. *Split as C107 S0383–S0391, C108 S0392, C109 S0393–S0396, C110 S0397, C111 S0398–S0402 (applied); the S0403–S0427 clause (up to ten within the cap) **sent** (reported by the Professor, 2026-11-03)* | 2026-11-03; 2026-11-11 | 2026-11-03T04:10:18Z; 04:11:03Z; 2026-11-11T15:45:26Z |
| W4 | **Section numbers:** Ch. 8 continues §8.100 onward (08.100-…); 08.99 stays the change log; tools parse 2–3 digits, sort numerically; test `tmp/tools/test_section_numbers.py` | 2026-11-03 | 2026-11-03T03:58:14Z |
| W5 | **Changed sources:** source closing checks the allowed list's disk status; S0386 used as on disk; **S2444 needs a ruling before it is opened** (access record) | 2026-11-03 | 2026-11-03T05:40:25Z |
| W6 | **Time records:** Reading · Drafting · Waiting · Settlement · Rework, non-overlapping | 2026-11-01 | 2026-11-01T17:32:50Z |
| W7 | **Implementation ideas** may be noted in `07-implementation-ideas/IDEAS-LOG.md` (outside the book; never cited; not reviewed) | 2026-11-03 | 2026-11-03T02:57:42Z; 03:38:47Z |
| W8 | **Role classification:** approved 2026-11-11 as in `ROLE-CLASSIFICATION-PROPOSAL.md` (sent 2026-11-11; applies when reading resumes at S0403): items tagged by role from the next window; supporting devices and estate records one line with their home; themes and summaries mark roles; register role column filled on next review; reviewers check tags (a wrong tag is a miss); effect reported at S0403–S0427 | 2026-11-11 (sent; applies from S0403) | 2026-11-11T15:46:09Z (approval); 2026-11-03T06:53:59Z (the commission to propose it) |
| W9 | **Overlapping windows (E1):** the Professor may read and draft the next window while reviewers check the current one; the next brief only after the current window settles and lists its changes; drafts relying on changed text corrected before their brief; rework minutes reported per window | 2026-11-27 (sent) | 2026-11-27, E1 addendum |
| W10 | **Continuous reading (C1):** after a consolidation settles with no critical finding and no question for the Principal, report and continue; while a question is pending, reading continues, and a window waits only if its draft would rely on a definition, method rule, theory or architecture decision, or reading of a source or settled text the question could change; before each window, record "independent of" or "waits on" each open question, with the reason; critical findings and other stop conditions still stop | S0403–S0427 consolidation on (sent 2026-11-28) | 2026-11-28T05:35:44Z |
| W11 | **Verdict-status rule as applied (B-05):** Rulebook v1.4 L119 applied chapter by chapter with the rotation; INVALID = a demonstrated defect; a fault of support only = PROVISIONAL; 'unverifiable' counts as missing support only where the row's basis shows no support was found; refuted readings stay INVALID; a note on each re-grade | 2026-11-28 | 2026-11-28T06:16:51Z; 2026-11-28T06:20:19Z |

## Review and access

| # | Instruction | In force since | Record |
|---|---|---|---|
| A1 | **No git history**, diffs, blame, historical versions or commit listings, for the Professor and every reviewer | 2026-11-02 | 2026-11-02T02:56:29Z |
| A2 | **A file a reviewer may not open, it may not search** | 2026-11-01 | 2026-11-01T17:32:50Z (item 3) |
| A3 | **Copy lists:** every commission lists the files that may be copied to scratch; no directory copies or globs | 2026-11-02 (C98) | 2026-11-02T17:38:57Z |
| A4 | **Allowed list path:** every commission names `CORPUS-ALLOWED.tsv`'s full path | 2026-11-03 | the Principal's ruling in `review/CONSOLIDATION-S0353-S0377/ACCESS-DEVIATION.md` |
| A5 | **`02-FILES.jsonl`: do not open** (reviewers); tools may read it | 2026-11-03 | 2026-11-03T04:11:03Z |
| A6 | **Minor access deviations** (disclosed; lane book files or allowed corpus already read; not relied on; rerun or not needed): recorded, no stop. Sealed, hold-out, quarantine, `00-access/` or git history: stop (d) | 2026-11-03 | 2026-11-03T02:42:46Z; 02:52:37Z |
| A7 | **Outside-authors rule:** no private person's or outside author's name reproduced (eponymous terms and citations allowed) | 2026-10-31 | 2026-10-31T17:24:15Z |
| A8 | **Theory turns:** three reviewers (two `kos-lane-reviewer` on different models, one `kos-theory-reviewer`), blind-first | per commission (Req/A, T9-02, the R2→R1 chain) | 2026-11-02T15:46:33Z |

## Consolidations

| # | Instruction | In force since | Record |
|---|---|---|---|
| K1 | **Planted-gap preparation off the critical path:** the GE prepares before the gate, builds and seals at the gate, runs the independent check without a separate go-ahead; the Principal hears the result before reviewers start *Amended 2026-11-28: from S0428–S0452 the protocol, scope, purpose, safeguards and evidentiary value go to the Principal for a decision before anything is commissioned or executed* *D-T2 (2026-11-28): before the S0452 reviewers start, the GE verifies and records that the repository state visible to them names no `00-access/` file and carries no lane signal* | S0378–S0402 | 2026-11-03T02:42:46Z (S2); 2026-11-28T06:02:14Z |
| K2 | **Per-window report** of findings and misses, and restatement counts | S0353–S0377 on | 2026-11-03T01:32:13Z; 02:51:10Z |
| K3 | **Chapter summaries** in `06-theory/manuscript/SUMMARIES/NN.SUMMARY.md` (metadata, never cited); block summaries for Ch. 8 and Ch. 9; checked only for chapters in scope | from S0378–S0402 | 2026-11-03T01:59:49Z |
| K4 | **Themes list** `SUMMARIES/THEMES.md` (metadata; drafts cite sections) | S0353–S0377 on | 2026-11-03T02:51:10Z |
| K5 | **Stage timing (C2):** for 10 windows, start and end times of drafting, step 1, step 2, settlement and gate wait; each finding marked window, consolidation or both; reported at S0428–S0452 | 2026-11-28 (sent) | 2026-11-28T05:35:44Z |
| K6 | **Term-usage concordance (C3):** 10–20 high-risk defined terms (first: "the identity link"); a tool lists exact term, inflections and recorded synonyms with file and line; reviewers mark consistent, ambiguous, inconsistent or qualified; correction notes; three-part report (searched; confirmed; found outside the list) *Follow-up: the 373 lines unjudged at S0428–S0452 are judged at the next consolidation (2026-11-28)* | first run: supplementary pass on S0403–S0427 (2026-11-28); then every consolidation | 2026-11-28T05:35:44Z |
| K7 | **Mechanical checks (C4):** § references resolve or are listed with a reason; no duplicate section identifiers; every reviewed window settled with a disposition for every finding; run before every review and settlement | next window on | 2026-11-28T05:35:44Z |
| K8 | **Housekeeping (C5):** consolidation scope from settled window records; normally two commits per window (draft with step-8 record before step 1; settlement); reconstructable and traceable; correction commits allowed | 2026-11-28 (sent) | 2026-11-28T05:35:44Z |
| K9 | **Near-duplicate measurement:** per source, its highest text similarity to an earlier-read source (tool, percentage, naming that source); measurement only; distribution reported at S0428–S0452 | next window on (sent 2026-11-28) | 2026-11-28T07:10:36Z |
| K10 | **Context disclosure (D-T1):** every lane review report opens with its starting context (instruction files, repository state, commit subjects, other prompts) and whether any was used; the Professor marks project-rule influence in drafts and settlements; measurement only | 2026-11-28 (sent) | 2026-11-28T07:37:38Z |
| K11 | **Token measurement (GE):** at every consolidation, block token use (calls; fresh input; cached read; cache creation; output) for the Professor's session and its reviewer sub-sessions, from usage fields only; per 1,000 lines and per finding; per-window figures approximate; no money figures without an official price list; measurement only | 2026-11-28 | 2026-11-28T09:26:45Z |
| K12 | **Qualifier check (D-4):** Part A, `tmp/tools/qualifier_check.py` lists every claim with a restrictive qualifier (only, in form, in direction, in part, conditionally, for X) and flags restatements (index, map, summary, inbound citations) that lack it, run in `window_checks.py` and at every consolidation; Part B, the reviewer quotes each body sentence of a qualified claim in scope that states agreement, existence, a decision or a scope, and marks it inside or outside the qualifier (outside is a finding) | consolidation S0571–S0596; step-2 briefs from the next window | decision record 2026-12-01 (D-4); `PROPOSAL-QUALIFIER-CHECK-20261201.md` |
| X1 | **Standing conditions R1–R5** for the efficiency initiative (ledger non-authoritative; extraction independence; fixed classification; reversibility; isolation of method changes): `PROPOSAL-RESEARCH-AND-EXTRACTION-STRATEGY-20261128.md` §4a | 2026-11-28 (sent) | 2026-11-28T05:35:44Z |
| O-2 | **Agreement-ledger trial** (`TRIAL-DESIGN-O2-AGREEMENT-LEDGER-20261129.md`): ran C143–C145; **rejected** under its §5 (GE classification §9); windows back to prose from C146. No longer in force | 2026-11-29 (sent) – 2026-11-29 (rejected) | decision record 2026-11-29 (O-2); `7ba674cb7` |
| D-30 | **Direction (not a rule):** the measure of success is a complete and correct theory; administration kept to what correctness, traceability and independence need; the Professor's own ideas welcome under Ded/Int/Hyp, reviewed like any claim | 2026-11-30 | decision record 2026-11-30 (direction) |
| E-P | **Efficiency practices, provisional (pilot C152–C156):** E-2 reconstruct each source on its own terms before mapping to book homes; S-1 window administration in the window's review folder, the section keeps sources, date, R3 notes and theory qualifications; A-1 one generated check report per window; S-2 process records generated where scripted. Reversible; decided at v1.5. P-3 (fresh session) not in force, tested separately | 2026-11-30 (C152 on; continued after the pilot) | decision record 2026-11-30 (pilot disposition, recorded late 2026-12-01); PROPOSAL-EXTRACTION-EFFICIENCY §11, §15 |

## Chapter 10 and theory turns

| # | Instruction | In force since | Record |
|---|---|---|---|
| T1 | **Ch. 10:** consequences 1–6 and plan steps 1–2 applied, reviewed at S0378–S0402; T10-15 prepared, not run; **stage 1 not prepared** | 2026-11-03 | 2026-11-03T03:54:51Z; 2026-10-31T15:16:17Z |
| T2 | **Chain after the S0378–S0402 consolidation:** turn 1 (A and output forms, T9-22), then turn 2 (derivation chain); reading pauses; commissions `COMMISSIONS-CHAIN-R2-R1-THEORY-TURNS-20261103.md` (prepared, not issued). **Turn 1 issued 2026-11-11 (sent), three Claude reviewers, none on an outside service; turn 1 settled 2026-11-11 (`98bf4789a`); Question O (c) decided; turn 2 issued 2026-11-11 (sent) and settled (`18eee3c37`); chain complete; reading resumed at S0403 (2026-11-27)** | after S0402 | 2026-11-03T04:02:46Z |
| T3 | **Theory turn 3 (independence of A_T), alongside reading:** approved (a); a window waits only where a material dependency on the turn's pending result is established and recorded; settled 2026-11-28 with option (c); AoT reading (b) as fidelity; G/U3 and enforcement of item 3 open. *Ch. 10 revision turn (T10-15, T10-17–T10-21) scheduled after the S0428–S0452 consolidation settles (I-017)* | 2026-11-28 | 2026-11-28T06:18:04Z; 2026-11-28T06:20:19Z; 2026-11-28T07:54:52Z |

## Change log of this index

| Date | Change |
|---|---|
| 2026-11-03 | First version |
| 2026-11-03 | W3 clause and W8 marked sent (the Professor's gate report: "You sent both today"); the index citation in force from C111's briefs |
| 2026-11-11 | W3: window size after the trial approved (record 2026-11-11T15:45:26Z) |
| 2026-11-11 | W8: role classification approved |
| 2026-11-11 | T2: turn 1 approved for dispatch |
| 2026-11-11 | W3, W8, T2 marked sent (the Principal: "sent") |
| 2026-11-11 | T2: turn 1 settled; Question O (c); turn 2 approved for dispatch |
| 2026-11-11 | T2: turn 2 issued (the Principal: "sent") |
| 2026-11-27 | W9 overlapping windows added; T2 chain complete, reading resumed |
| 2026-11-28 | W1 amended; W10, K5–K8 and X1 added (efficiency package, sent) |
| 2026-11-28 | K1 amended: the planted-gap test needs the Principal's decision before it is commissioned |
| 2026-11-28 | K9 added: near-duplicate measurement (sent) |
| 2026-11-28 | K10 added (context disclosure, D-T1); K1 carries D-T2 for S0452 |
| 2026-11-28 | K11 added: token measurement (GE) |
| 2026-11-28 | Compared with the decision record (the Principal's item 6): every index row's record timestamp found; added W11 (verdict-status rule as applied) and T3 (turn 3; Ch. 10 turn scheduled); K6 follow-up noted |
| 2026-11-29 | W8 row corrected: in force 2026-11-11 (the approval), not 2026-11-03 (the commission to propose a classification); found at the S0478–S0502 settlement |
| 2026-11-30 | O-2 recorded (started and rejected 2026-11-29); the direction of 2026-11-30 noted. The efficiency pilot is accepted but **not yet in force**; it gets a row when it starts |
| 2026-12-01 | E-P added: the pilot practices, provisional since C152, continued after the pilot; row missing until reviewers C and D noted it at S0528–S0570 (the GE's omission) |
| 2026-12-01 | K12 added (qualifier check, D-4, option (a)) |
| 2026-12-01 | Superseded by Rulebook v1.5 (approved 2026-12-01T22:57:21Z); kept as history |
