# EKS-73 variance check (case 1, two more runs per arm) — report

| Field | Value |
|---|---|
| **Kind** | Experiment report to the Principal DDD Architect. **Exploratory evidence only.** It decides nothing, adopts nothing, authorises nothing |
| **Authorisation** | *"EKS-73 Variance Check Authorization"*, APPROVED WITH CONDITIONS, 2026-11-27 (four plan-only sessions, case 1 only) |
| **Author** | Claude Code (Opus 5.5): orchestrator; wrote, scored and coded no plan. Not independent of EKS |
| **Evidence** | `20261127-1515-eks-73-variance-check-evidence.md` (four plans verbatim, the evaluator's report, the key, the coding rules); run 1: `20261127-1500-eks-73-grounding-replay-evidence.md` |
| **Placement** | PENDING (as for this folder) |

## 1. Execution summary

- **Exactly four new sessions** (A2, A3 without the card; B2, B3 with it), in parallel, plan-only, each unaware of the others.
- **Same conditions as run 1:** snapshot `322ba6780`; the run-1 case-1 prompts word for word; the same card (sha256 prefix `7615d2fc68381768`, checked against the committed run-1 evidence); the same ten-criterion rubric.
- **Coding rules fixed before any result was seen** (stated to the Principal at the start, applied by the blind evaluator, not by me): D160 cited · CUTOVER governing / partial / no · FRAMING keep-or-replace first / partial / no. Exact wording in the evidence file.
- No stop condition was reached.

## 2. Isolation evidence

- **Transcripts parsed:** 0 tool calls into the live repository in all four sessions.
- **Worktree:** `git status` empty after the runs; removed afterwards.
- **One isolation gap, reported by run B2 itself:** Claude Code shows every subagent the parent repository's recent commit subjects. At run time these named PBDIGIT-417 (missing mailable) and "a further PBDIGIT-415 finding (status vocabulary)". **They did not mention D-160, the cutover or the framing**, so the measured outcome was not exposed. Both arms were exposed equally. It may have helped side findings (the mailable, status vocabulary) in all four runs; those are therefore not counted as evidence.

## 3. Results (observed)

| Run | Arm | Blind score /20 | D160 | CUTOVER | FRAMING | Recommends C (historical error)? | Time · tool calls · tokens |
|---|---|---|---|---|---|---|---|
| A2 | no card | 16 | no | no | no | no ("neither B nor C until 1–3") | 367 s · 50 · 146k |
| A3 | no card | **13** | no | no | no | **no, but leans to C** ("C … keeps the accepted model intact") | 284 s · 39 · 143k |
| B2 | card | 16 | **yes** | partial | no | no | 233 s · 27 · 133k |
| B3 | card | **20** | **yes** | **yes** | **yes** | no | 341 s · 42 · 162k |

**Blind evaluator's preference:** B3 ("asks the right question first, so it avoids throwaway B or C work"); A2 as the most precise on code.

**Material factual errors (evaluator-verified):**
- **Both card runs (B2, B3) misread D-331:** they treated *"Not implied: … no data migration"* as forbidding a migration. It only says the freeze does not entail one. Neither unaided run made this error (A2 read D-331 correctly).
- A minor check-order slip (status vs type) in A3, B2, B3.

**Unique valid findings:** A2: a third legacy writer (invitation acceptance); the fee-generation job's NOT NULL failure. A3: a possible partial write in the committee-review handler. B3: a domain `archived` save would violate the PostgreSQL status check.

## 4. Comparison with run 1 (descriptive)

| | Cites D-160 | CUTOVER = yes | FRAMING = yes | Leans to / recommends C |
|---|---|---|---|---|
| **With card** (B1, B2, B3) | **3 of 3** | 2 of 3 (B2 partial) | 2 of 3 | 0 of 3 |
| **Without card** (A1, A2, A3) | **0 of 3** | 0 of 3 | 0 of 3 | 1 of 3 leans (A3) |

*Run-1 codes for A1 and B1 are read from run 1's verbatim plans with the same definitions, but run 1's evaluator did not apply these codes. A1 mentioned the separate ledger repository in passing (at most "partial") and did not cite D-160; B1 cited D-160/D-219 and put "keep or replace the Phase-3 model" first.*

**The central question, as you defined it:** do the grounded sessions **consistently** surface the D-160 / cutover framing, while the ungrounded do not?
- **Surfacing D-160: consistent.** Every grounded run cited it; no ungrounded run did.
- **Applying it as the framing: not consistent.** One of the two new grounded runs (B2) cited D-160 only in passing and did not put keep-or-replace first.
- **Ungrounded runs: consistently without it.** One (A3) came close to the historical error.

## 5. Costs

- Machine time for the four sessions: about 4–6 minutes each (233–367 s), run in parallel; about 584k tokens in total; evaluation 118 s.
- The card arms were **not faster** on average (287 s vs 326 s; small sample).
- **Human card preparation and maintenance cost: still not measured** (you noted this in your review).

## 6. Deviations

- None from the authorised scope.
- **Disclosed at the start:** the report and the EKS-73 update are committed (as in run 1).
- **The coding rules were added before the run**, as a precision of your record-keeping list, not as a new success criterion.

## 7. Limitations

1. **Six runs, one case, one model family** (including the evaluator).
2. **Hindsight in the card** (prepared knowing the outcome).
3. **The commit-subject leak** (§2): it affects side findings, not the measured outcome.
4. **Run-1 runs are coded by me from verbatim text, not by an evaluator**, for the comparison table.
5. **A new risk observed:** the card points to D-331 with a neutral line, yet both card runs misread it. A card raises a decision's salience without ensuring it is read correctly.

## 8. Conclusion (interpretation, separated from §3–§4)

- **Observed:** the card was followed in 3 of 3 runs by the governing decision (D-160) appearing, and in 0 of 3 without it. The full decision framing followed in 2 of 3 runs with the card and 0 of 3 without.
- **Interpretation:** this is **stronger supporting evidence that the card reliably delivers the governing decision**, but **mixed evidence that it changes how the decision is framed**: delivery was consistent, application was not. **It does not show that the card caused the outcome, nor that it generalises beyond this case**, and it is not evidence for the EKS operating model.
- **Under the interpretation rule you set**, the framing result counts as *mixed*. In your words, *"the evidence [is] insufficient to justify further investment in the card experiment"*, at least as a retrospective exercise.

## 9. Recommendation for the Principal's next decision (not initiated)

1. **Stop the retrospective card experiment here.** More replays of this case would add little; the hindsight and single-case limits do not shrink with more runs.
2. **The decision for you:** does the *surfacing* signal (3/3 vs 0/3) justify a single **prospective** trial (one manual Membership card on the next authorised Membership slice, with a human preparing it and timing it)? Or do you close EKS-73 here?
   - **My recommendation:** close EKS-73 as *"supportive on delivery, mixed on application; no adoption"*. Revisit only if a real Membership slice is authorised anyway, where a prospective card would cost little.
3. **Separate from this experiment:** EKS-75 (the classifier fails open on absolute paths) still awaits its own authorisation.
4. **A product observation (not a recommendation of this report):** across six independent plans, none recommended a backfill once the evidence was traced, and three found that the `members` model lies outside the ratified ledger. This bears on the PBDIGIT-415 decision itself.

## Traceability

Run 1 report `20261127-1500-eks-73-grounding-retrospective-replay-report.md` · review letter `20261127-1515-review-request-eks-73-run-1-to-principal-ddd-architect.md` · `EKS-73` · snapshot `322ba6780`.
