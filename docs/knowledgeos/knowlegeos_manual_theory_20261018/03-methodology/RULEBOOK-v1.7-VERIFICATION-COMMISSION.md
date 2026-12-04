# Rulebook v1.7 candidate: independent verification of the corrections (commission)

| Field | Value |
|---|---|
| Authority | The Principal's decisions 2026-12-04T11:43:59Z ("GE is authorised to apply the accepted corrections … and commission independent verification. The corrected candidate must pass independent verification before being submitted for my approval."). Issued by the Governance Engineer. **Verification only:** it does not authorise correction, approval, synchronisation or activation |
| Under verification | `RULEBOOK-v1.7.md` as corrected in `5fe98c4c5`, against the response matrix (`8a60d5102`) and the two reviews it answers |
| Verifier | A fresh session: **not Reviewer L**, **not Reviewer T**, **not the Governance Engineer** (the author of the candidate and its corrections). If any of these is not true, say so and stop. Independence is in process only |
| Rulebook in force | `RULEBOOK-v1.6.md`. The candidate binds no one |

## Copy list

Open these files only. Line ranges bind where given.
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.7.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.7-DRAFT.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.7-REVIEW-LANE.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.7-REVIEW-THEORY.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.7-REVIEW-RESPONSE-MATRIX.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.7-AGENDA-20261204.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md#L3188-L3330` (only these lines: the decisions of 2026-12-04 from 07:15:22Z to 11:43:59Z; read them with an offset and limit)
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/checks/check_rulebook_v17_correction1.py`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/checks/check_rulebook_v17_text.py`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/checks/check_rulebook_v17_draft.py`

You may run the three checks (`python3 -I <path>`); they read only listed files.

## Task

1. **Each of the 46 matrix rows** (L-1 to L-23, T-1 to T-23): judge whether its disposition was carried out in the candidate: **made** / **made in part** / **not made**, or, for rows marked *to the Principal*, whether the Principal's decision of 11:43:59Z is **left to the Principal** correctly or now applied as decided. Quote the candidate's phrase you read. For *made in part* or *not made*, give the exact wording that would complete it.
2. **The decisions of 11:43:59Z** (Q1 the amended A6 line and the S0651 test as an activation condition; Q2 the four standing practices in §13; Q3 X-7 from S0724 with the limitation; X-6 not live; planted-gap withdrawn does not touch the rulebook): each represented as decided.
3. **New defects:** any **new defect** the corrections introduced (a contradiction, a safeguard weakened, a rule made binding before approval, a stale cross-reference), with severity critical / major / minor.
4. **v1.6 otherwise kept:** confirm by comparison that v1.6 lines outside the corrected sites are unchanged (the text check's T4 lists the rewritten ones).
5. You judge whether the corrections do what the matrix says, not whether the matrix's dispositions were right; where you think a disposition itself is wrong, say so separately as an observation.

## Restrictions

- You must not edit any file; write nothing to the repository; commit nothing.
- You do not communicate with the reviewers or the Professor and do not see any session other than your own.
- Access: only the copy list; a file you may not open you may not search; no glob, recursive search or directory listing over corpus or book folders; no git history (log, diff, show, blame).
- You make no Principal decision; you recommend only.

## Report

Begin "RULEBOOK v1.7 VERIFICATION REPORT". Open with your starting context and whether you used any of it.
- **Rows table:** row · disposition · judgement · phrase read · exact wording to complete (if any).
- **Decisions:** Q1, Q2, Q3, X-6, each represented or not.
- **New defects:** table with severity.
- **Summary:** "Rows judged: n", "Made: n", "Made in part: n", "Not made: n", "Left to the Principal / applied as decided: n", "New defects: n (critical c, major m, minor k)".
- **Limitations**, labelled [V] checked, [I] interpretation, [U] unknown; and every file you opened and every command you ran.
