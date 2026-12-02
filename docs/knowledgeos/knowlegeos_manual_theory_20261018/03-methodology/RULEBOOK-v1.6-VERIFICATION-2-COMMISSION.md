# Rulebook v1.6: commission for the follow-up verification of the second correction round

| Field | Value |
|---|---|
| Authority | The Principal's decision 2026-12-02T21:33:47Z, §12: "After corrections are complete, commission one independent reviewer who did not author the corrections." Commissioned by the Governance Engineer (GE), who authored the corrections and therefore does not verify them |
| Reviewer | one `kos-lane-reviewer`, Opus, in a **fresh context** (no conversation history). Its definition carries the amended D7 permission; a probe after 2026-12-02T21:33:47Z confirmed that the loaded definition has the amended text. No `00-access/` file is needed for this verification, and none is on the copy list, so none is to be opened |
| Independence | the reviewer did not author the corrections. It runs in **one model family** (Claude) with the GE, the Professor, the coders and every earlier reviewer, so its independence is in process, not in model judgement ([P3]) |
| Output | `RULEBOOK-v1.6-VERIFICATION-2.md`, a separate record that the GE saves verbatim with its sha256. All earlier reports stay **immutable** |

## Mandate

Verify adversarially, against the decision text (decision record from L2196) and the documents, not against the GE's reports alone:
1. **The correction decisions have been implemented:** each of decision §§2–10, item by item, in the draft or the named record.
2. **The affected major findings are resolved or explicitly accepted as limitations:** for each of the 22 major findings of the follow-up reviews (T2 N1, N2, N3, N4, N5, N7, N8, N9, N11, N13; L2 N1–N12), state **resolved**, **accepted as a limitation** (cite where), or **not resolved**, with reasons.
3. **The five errata have been applied** (approval package §4; correction report §5).
4. **The revised controls work as written:** whether a reader could apply them, unambiguously, without the GE. This covers §6.5 (both controls; non-edit dispositions), §10 (the verification measure; coded measurements; the codes, with the coding validation's results as evidence), §13 X-4 and X-5, and A6. A provision that is present but cannot be applied counts as not working.
5. **The draft and the traceability matrix are consistent:** every changed provision is traced, and its overlaps name an owner.
6. **The earlier safeguards remain intact:** v1.5's text is kept verbatim except the declared lines, and no safeguard is weakened. Check in particular the critical grade and F1–F4, the reconstruction rules, Part B, and the independence of review.

Also report **defects introduced by this round**, and **any deferred requirement** (workload, reader effect against model effect, cross-part relationship test) that has entered as a rule.

## Restrictions

You must not edit any file, and you make no Principal decision. Open only the files on the copy list. Where a line range is given, read only that range, using offset and limit. No `00-access/` file, no book or corpus text beyond the listed lines, no glob, recursive search or folder listing, no git history. You may run the lane's check scripts read-only (`python3 checks/<name>.py` from the methodology folder).

## Copy list

- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-VERIFICATION-2-COMMISSION.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-DRAFT.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-TRACEABILITY.tsv`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.5.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CORRECTION-REPORT-2.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CORRECTION-REPORT.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-FOLLOW-UP-CLOSURE-MATRIX.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-FOLLOW-UP-REVIEW-LANE.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-FOLLOW-UP-REVIEW-THEORY.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-APPROVAL-PACKAGE.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CODING-VALIDATION.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CODING-VALIDATION-COMMISSION.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CODING-VALIDATION-SET.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CODING-VALIDATION-CODER-1.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CODING-VALIDATION-CODER-2.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-REQUIREMENTS-AND-EVIDENCE.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md#L1536-L2461`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/HANDOVER-S0651.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0597-S0621/INTEGRATION-REPORT.md#L50-L52,L292-L310`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0622-S0647/INTEGRATION-REPORT.md#L28,L41-L44,L331-L347`

## Report format

1. Disclosure: your starting context and access.
2. Mandate items 1–6, each with verdicts and reasons.
3. New defects: ID, location, finding, severity (critical, high or normal, by `REVIEWER-INSTRUCTIONS.md`), evidence, recommended correction.
4. For the Principal: what remains open before approval.
5. Limitations of this verification.
6. Every file opened, and every command and search run.
