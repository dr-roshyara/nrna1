# Rulebook v1.7 candidate: second verification, corrected sites only (commission)

| Field | Value |
|---|---|
| Authority | The Principal's decision 2026-12-04T11:43:59Z ("GE is authorised to apply the accepted corrections … and commission independent verification. The corrected candidate must pass independent verification before being submitted for my approval."); the first verifier's recommendation ("a second verifier should check the corrected sites only", `RULEBOOK-v1.7-VERIFICATION.md`, `6b206a2c0`). Issued by the Governance Engineer. **Verification only:** it does not authorise correction, approval, synchronisation or activation |
| Under verification | `RULEBOOK-v1.7.md` as corrected in `f731c6406`, against `RULEBOOK-v1.7-CORRECTION-REPORT-2.md` and the first verifier's report it answers |
| Verifier | A fresh session: **not Reviewer L**, **not Reviewer T**, **not the Governance Engineer** (the author of the candidate and its corrections), and **not the first verifier**. If any of these is not true, say so and stop. Independence is in process only |
| Rulebook in force | `RULEBOOK-v1.6.md`. The candidate binds no one |

## Copy list

Open these files only. Line ranges bind where given.
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.7.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.7-VERIFICATION.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.7-CORRECTION-REPORT-2.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.7-REVIEW-RESPONSE-MATRIX.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.7-AGENDA-20261204.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.7-DRAFT.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md#L3188-L3330` (only these lines: the decisions of 2026-12-04 from 07:15:22Z to 11:43:59Z; read them with an offset and limit)
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/checks/check_rulebook_v17_correction2.py`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/checks/check_rulebook_v17_correction1.py`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/checks/check_rulebook_v17_text.py`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/checks/check_rulebook_v17_draft.py`

You may run the four checks (`python3 -I <path>`); they read only listed files (the text check runs the correction1 check).

## Task

1. **Judge every item of correction report 2** (its table: the in-part rows, N1–N10, O2, and the no-change O4): was the stated correction carried out in the candidate (or, for T-12, in the agenda and the draft; for L-2 and N10, in the text check)? **made** / **made in part** / **not made**, with the phrase you read. For *made in part* or *not made*, give the exact wording that would complete it.
2. **Check the corrections against the decision record**, in particular N1 (07:36:55Z), N2 (10:55:30Z and 11:43:59Z, the S0651 test as an activation condition) and N5 (07:29:14Z, 10:33:02Z): the text must state what the decision says and no more.
3. **The two new entries under Departures** (L-14/T-18 and L-23): is each reason stated and true by the files on your copy list?
4. **New defects:** report any **new defect** at a corrected site, or caused elsewhere by a corrected site (a contradiction, a safeguard weakened, a rule made binding before activation, a stale cross-reference, a mark not defined), with severity critical / major / minor. Do not re-verify sites the corrections did not touch.
5. Run the four checks and report their results; a pass is evidence of strings, not of fidelity.
6. Where you think a disposition in correction report 2 is itself wrong (O4 included), say so separately as an observation.

## Restrictions

- You must not edit any file; write nothing to the repository; commit nothing.
- You do not communicate with the reviewers, the first verifier or the Professor and do not see any session other than your own.
- Access: only the copy list; a file you may not open you may not search; no glob, recursive search or directory listing over corpus or book folders; no git history (log, diff, show, blame).
- You make no Principal decision; you recommend only.

## Report

Begin "RULEBOOK v1.7 VERIFICATION 2 REPORT". Open with your starting context and whether you used any of it.
- **Items table:** item · judgement · phrase read · exact wording to complete (if any).
- **Decisions and departures:** as tasks 2 and 3.
- **New defects:** table with severity.
- **Checks:** each check and its result.
- **Summary:** "Items judged: n", "Made: n", "Made in part: n", "Not made: n", "New defects: n (critical c, major m, minor k)", and whether the candidate is ready to go to the Principal for approval.
- **Limitations**, labelled [V] checked, [I] interpretation, [U] unknown; and every file you opened and every command you ran.
