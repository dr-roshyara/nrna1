# Rulebook v1.6: commission for the independent verification of the fourth correction round

| Field | Value |
|---|---|
| Authority | The Principal's decision 2026-12-02T23:07:18Z (Decision 1 §4 with the GE's three-point addition): "Commission exactly one fresh independent verifier for this correction round." Commissioned by the Governance Engineer (GE), who authored the corrections and therefore does not verify them |
| Reviewer | one fresh `kos-lane-reviewer`, Opus, in a **fresh context** (no conversation history), loading only the files on this copy list. No `00-access/` file is needed, none is on the copy list, and none is to be opened |
| Independence | the reviewer did not author the corrections, is not the editor, and has not reviewed the scope whose findings drive them (the third-round verifier was a different context; Decision 1 §4.5). It runs in **one model family** (Claude) with the GE, the Professor and every earlier reviewer, so its independence is in process, not in model judgement ([P3]) |
| What follows | a correction you reject, or a finding you leave open or only partly resolved, goes **to the Principal**; there is **no second verifier** for this round, and the GE closes nothing |
| Output | `RULEBOOK-v1.6-VERIFICATION-4.md`, a separate record that the GE saves verbatim with its sha256. All earlier reports stay **immutable** |

## Mandate

Verify adversarially, against the decision text (decision record from L2694) and the documents, not against the GE's reports alone:
1. **The decision has been implemented:** Decision 1 §§2–4 and §6 and the addition (a)–(c), item by item, read with the GE's clarifications 1–6 in the record (its §5 and §2's last sentence obsolete). Confirm that the S0651 test baseline (`RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md`) is the third-round text and was not altered by this round (check P2 tests its sha256).
2. **Each finding NEW-4, NEW-6, NEW-7, NEW-13 and V3-1 to V3-9:** state **resolved**, **resolved in part** or **not resolved**, with reasons. For each, state whether the checks the closure matrix names test that **exact claim**, and whether the strength it gives (exact / consistent) is right.
3. **The [consistent] claims:** P3 rests on the GE's **authority table** of owners (in the check script); the order claims rest on P5, which tests completeness, not rightness. Confirm or reject each owner and the six-stage process order against the rules' own text (§6.5, §7, §10, §12, §13, §14). A claim you do not confirm stays **unverified**.
4. **The corrected controls work as written:** whether a reader could apply them, unambiguously, without the GE: the revised-reason path (§6.5 control 2); the first detector and the unavailable rule (§10 detected by); the per-window class duty (§6.5) and its use (§10); the reconstruction-miss locus; reconciliation (who commissions, what each coder sees, the first coder's codes, the headline figure). Do not code any finding set; judge the rule text.
5. **The strengthened checks:** whether P3, P5, P6, P8 and P10 test more than N3, N6, N8 and N12 did, and what each still cannot show.
6. **The earlier safeguards remain intact:** v1.5's text verbatim except the declared lines; the critical grade, F1–F4 and `REVIEWER-INSTRUCTIONS.md` unchanged; X-4 and X-5 untouched (NEW-1, NEW-2, NEW-14 wait for their approval lines); A6 unchanged and untested; earlier reports unchanged; the superseded round-3 checks (N5, N6, N14), U9 and C2 pinned with stated reasons rather than weakened.
7. **Defects introduced by this round.**

## Restrictions

You must not edit any file, and you make no Principal decision. Open only the files on the copy list. Where a line range is given, read only that range, using offset and limit. No `00-access/` file, no book or corpus text, no review report of any consolidation, no glob, recursive search or folder listing, no git history. You may run the lane's check scripts read-only (`python3 checks/<name>.py` from the methodology folder).

## Copy list

- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-VERIFICATION-4-COMMISSION.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-DRAFT.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-TRACEABILITY.tsv`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.5.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CORRECTION-REPORT-4.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CORRECTION-4-CLOSURE-MATRIX.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-VERIFICATION-3.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-THIRD-ROUND-SUBMISSION-1.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CORRECTION-3-CLOSURE-MATRIX.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/checks/check_rulebook_v16_correction4.py`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/checks/check_rulebook_v16_correction3.py`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md#L2694-L2836`

## Report format

1. Disclosure: your starting context and access.
2. Mandate items 1–7, each with verdicts and reasons.
3. New defects: ID (V4-n), location, finding, severity (critical, high or normal, by `REVIEWER-INSTRUCTIONS.md`), evidence, recommended correction.
4. For the Principal: what remains open, unverified or only partly resolved.
5. Limitations of this verification.
6. Every file opened, and every command and search run.
