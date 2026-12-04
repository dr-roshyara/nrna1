# Rulebook v1.7: agenda for the S0723 consolidation (preparation)

| Field | Value |
|---|---|
| Status | **The Governance Engineer's preparation**, on the Principal's instruction of 2026-12-04T10:38:37Z ("yes prepare the v1.7 agenda"). It is **not rule text**, opens no v1.7 work and **decides nothing**. The freeze stands (decision 2026-12-03T11:33:15Z point 5: "No v1.7 work is opened unless a defect blocks the research or threatens source fidelity or traceability; measurement refinements wait for evidence from at least two spans."). v1.7 is on the S0723 consolidation's agenda (decision 2026-12-04T07:29:14Z, `d5b8dff37`). Rulebook v1.6 stays in force until v1.7 is approved, synchronised and activated |
| Prepared by | the Governance Engineer (session nrna1-b0), 2026-12-04, after C200's settlement (`e2a8edcf1`) |
| Source | the candidate register `RULEBOOK-v1.7-CANDIDATES.md` (V17-01 to V17-18) and the evidence named in each row |
| Check | `03-methodology/checks/check_v17_agenda.py` (G1–G4), committed before this agenda (`ef39df3af`) |

**Labels.** **[V]** from the records · **[I]** interpretation · **[U]** not established.

## 1. Classes

- **A. Decided for the S0723 agenda:** the Principal has already put these on the agenda; the consolidation drafts their text.
- **B. Admissible under the freeze:** evidence that a defect threatens source fidelity or traceability; the Principal decides whether each enters v1.7.
- **C. Measurement refinements:** wait for evidence from a second span (freeze point 5).
- **D. Not ripe:** no case yet, or a proposal that changes the method's direction.
- **E. Done without rule text.**
- **F. Kept for the Principal before drafting:** none at present; A6, kept apart below, is decided.

## 2. Classification

| ID | Class | Candidate | Evidence | GE's proposal [I] |
|---|---|---|---|---|
| V17-08 | A | One authoritative home per claim; other appearances generated or checked against it | on the agenda by decision 07:29:14Z; V17-04's five windows; **C200 [V]:** V1 found 22 of 67 rows faithful in part, mostly restatements dropping a qualifier, and 6 more restatement places; V2 found 6 more (`6381bb0b7`, `719f6c046`) | **The main lever for verification time** (see §3). Draft: each claim has one home (its claim body); the title, .1, index row, map line, change-log row and SETTLEMENT §1/§3 carry only a pointer or a generated copy, and a check compares each copy with the home |
| V17-12 | A | Short rulebook extract for agents | decision 07:29:14Z; time and tokens note `5c1016940`; C200: V1 2.0 M and V2 1.0 M weighted tokens, each reading the method files whole | An extract per role (reviewer, verifier) with the rules each applies, the full rulebook still allowed; trial on one window |
| V17-13 | A | More mechanical checks in place of reading | decision 07:29:14Z; correction rounds after V1 in every window C194–C200 | Fold V17-09 and V17-10 into it: line references and verifier wordings checked by tool before they are applied |
| V17-14 | A | Cheaper model for bounded tasks, after a trial | decision 07:29:14Z; no prices or quality measured [U] | Trial on settled windows first (for example V2 on corrected rows); no rule text until the trial reports |
| V17-15 | A | Bigger windows | decision 07:29:14Z; the Principal's instruction 08:10:52Z (`5c47bd540`); evidence note `6dcb6ed49` | Trial at 8 sources within about 6,000 lines, with the baseline's stop rule; measure tokens per source |
| V17-17 | A | Direct line GE–Professor as rule text | decisions 07:15:22Z (`16d68bae1`) and 08:16:57Z (`1384ec8a5`) | State it once, as decided; add: **a pending question to the Principal never blocks routine steps** (see §3) |
| V17-04 | B | Record restatements outside the qualifier checks | 5 windows C194–C198 (register); C200 again (V1's restatement list, `6381bb0b7`) | Absorbed by V17-08 if V17-08 is adopted; otherwise extend qualifier check Part A to SETTLEMENT §1 and the change log |
| V17-05 | B | Verifier starting context without outcomes | 2 cases (C194 V2; C195); C200 V2 disclosed seeing commit subjects naming the string check's result (`719f6c046`) | Rule text: commit subjects of reports and checks carry no outcomes; verifier commissions state what the starting context may show |
| V17-07 | B | A derived status for each window | 2 cases (C194; C197); C200: the scope check's S3 found index and map status missing (`e7a04d0a7`) | Tooling, not rule text: one tool writes every status place from the settlement's head |
| V17-09 | B | A verifier's stated fix is not itself verified | 1 in the register; C200: 3 of V2's 4 in-part rows carried V1's wording (`719f6c046`); **Phase A [V] (`51c73bf1f`), C197–C200:** V2 found 8 of 94 rows carrying V1's wording in part and 5 of 12 carrying the Professor's own wording (Fisher p 0.0062), so C200's figure is a base rate, not evidence against V1's fixes *(Note after review T-12, response matrix `8a60d5102`, added after verification `6b206a2c0`: the Fisher figure treats rows as independent although they cluster by window and claim, and the wording's origin is confounded with the kind of row; it overstates certainty.)* | Merge into V17-13 and widen: a string check of **every** wording against its source line before it is applied, with priority on wording no verifier gave |
| V17-10 | B | Line references checked mechanically | 1 in the register; C200: X-26's lines (S0721 L20–21, L32; S0723 L8, L18) blank or markup (`719f6c046`) | Merge into V17-13 |
| V17-11 | B | Text similarity measured before step 1 | 1 (C198, `5841d1e96`); now done at the draft by practice | Rule text fixing the time (at the draft), as practised |
| V17-18 | B | Minor access deviations: lane files outside book and corpus | 1 (C200); decision 10:33:02Z (`ed81e7c01`) | Extend §6 item 6 to lane files that are neither book, corpus nor stop-listed, if no content is seen and it is disclosed |
| V17-03 | C | Separate count of computational finds | not yet measured | Wait for a second span |
| V17-01 | D | Reproducibility of each computational use | 0 cases | Not ripe |
| V17-02 | D | Never-embed rule | 0 breaches | Not ripe (access rules already forbid reading) |
| V17-06 | D | Question-driven reading spans (P3) | proposal only | A change of direction from index order; the Principal's strategic choice, not a v1.7 repair |
| V17-16 | E | `window_checks.py --sources` | fixed `a64183595` | No rule text needed |

**Kept apart, not a candidate row:** **A6**, the severity boundary (high/normal) for the reviewer instructions, was **decided by the Principal on 2026-12-04T10:55:30Z: option B** of the GE's brief (`b45bf36e3`), for v1.7's reviewer text, with the added line "A finding in the reconstruction (.2), in the tail or in a record is normal unless settling it changes a claim's verdict, scope, status or home." v1.6 is unchanged until v1.7 is activated. *(Updated after the decision; this paragraph first read that A6 was still open.)*

## 3. Why C200's verification took so long [V, then I]

C199 settled at 07:54:27Z and C200 at 10:39:05Z: **2 h 45 min**. From the stage log and the commit times:

| Stage | Time | Minutes |
|---|---|---|
| Recheck against the settled §8.193 (W9) | 07:54–08:04 | 10 |
| Review W1, steps 1 and 2 | 08:04–08:19 | 15 |
| Settlement and status fix | 08:19–08:35 | 16 |
| V1 commission and run | 08:36–08:51 | 15 |
| Corrections, string check, V2 commission | 08:51–09:00 | 9 |
| **Waiting for the Principal's answer on the 02-FILES.jsonl question** | **09:00:46–10:33:02** | **92** |
| V2 report saved, decision recorded, V2 fixes, status check, settlement | 10:33–10:39 | 6 |

1. **[V] The largest part, 92 minutes, was waiting.** V2 itself ran about 8 minutes inside that time. Its report could not be saved or sent until the GE's turn resumed, because the GE (nrna1-b0) asked the access question in the same turn, before saving V2. **[I] This is the GE's sequencing error, not the method's.** The question did not block V2's fixes. Practice from now on: a question to the Principal is asked **after** the routine steps already possible (save, send, check) are done, and never blocks them. Proposed for V17-17.
2. **[V] The verification work itself took about 45 minutes (V1, corrections, V2, fixes) for 67 + 28 rows.**
3. **[I] Why so many rows:** each claim appears in about ten places (title, .1 items, claim header and body, .2, .4, .5, .6, index row, map line, change-log row, SETTLEMENT §1 and §3). One correction must be carried to all of them by hand, and each place a verifier finds not carried becomes a row in the next round. That is V17-08's case.
4. **[I, corrected by Phase A] The second round's findings are not mainly V1's wording failing.** In C200, 3 of V2's 4 in-part rows carried V1's wording, but across C197–C200 V1's wording failed in 8 of 94 rows and the Professor's own wording in 5 of 12 (`51c73bf1f`): most rows carry V1's wording, so most failures do too. A string check of **every** wording against its source line before it is applied (V17-13, with V17-09 merged) would catch these without a verifier. *(This point first read the C200 figure as evidence about V1's fixes alone.)* *(Note after review T-12, response matrix `8a60d5102`: "would catch these" overstates it. A string check catches a wording transcribed wrongly or a wrong line reference; it does not catch a correctly transcribed wording that is unfaithful, which is what V2's in-part rows are. The Fisher figure also treats rows as independent although they cluster by window and claim, so it overstates certainty. C-02 is transcription and reference hygiene, not a fidelity remedy.)*
5. **[V] Phase A (`51c73bf1f`) across C194–C200:** verifier runs take about 11 % of elapsed settlement time; the corrections stage and waits take most of it; 67 of 113 correction rows in C197–C200 change a restatement or a record, not a claim.

## 4. Proposed order at the consolidation [I]

1. A6 is decided (option B, 2026-12-04T10:55:30Z); the reviewer text is drafted with it.
2. Class A, in the order V17-08 (largest saving and fidelity gain), V17-13 with V17-09/V17-10 merged, V17-12, V17-15, V17-17, then V17-14 after its trial.
3. Class B: the Principal decides each (enter v1.7, tooling only, or wait).
4. Draft v1.7, then the same path as v1.6: approval, synchronisation of the reviewer instructions and tools, activation. Reading resumes at the next span under v1.7.

## 5. Limits

- Evidence comes from one span (C194–C200) under v1.6; the freeze's two-span rule applies to measurement refinements (class C).
- The times in §3 come from the stage log and commit times; the minutes are rounded.
- The token figures are weighted, not prices, and the GE's own session is not separated by task.
