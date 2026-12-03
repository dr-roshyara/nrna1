# Rulebook v1.6: commission for the independent verification of the fifth correction round

| Field | Value |
|---|---|
| Authority | The Principal's decision 2026-12-03T08:04:21Z, item 1: "One fresh independent verifier is authorised"; GE clarification 1: the verifier is neither verifier 3 nor verifier 4, nor the editor. Commissioned by the Governance Engineer (GE), who authored the corrections and therefore does not verify them |
| Reviewer | one fresh `kos-lane-reviewer`, Opus, in a **fresh context** (no conversation history), loading only the files on this copy list. No `00-access/` file is needed, none is on the copy list, and none is to be opened |
| Independence | the reviewer did not author the corrections, is not the editor, and is neither verifier 3 nor verifier 4 (each was a different context). It runs in **one model family** (Claude) with the GE, the Professor and every earlier reviewer, so its independence is in process, not in model judgement ([P3]) |
| What follows | a correction you reject, or a finding you leave open or only partly resolved, goes **to the Principal**; there is **no further round**, no second verifier, and the GE closes nothing |
| Output | `RULEBOOK-v1.6-VERIFICATION-5.md`, a separate record that the GE saves verbatim with its sha256. All earlier reports stay **immutable** |

## Mandate

Verify adversarially, against the decision text (decision record from L2838) and the documents, not against the GE's reports alone:
1. **The decision has been implemented:** items 1–5 and GE clarifications 1–4, item by item. **Decision item 2:** the raising reviewer gives the class of each finding; the Professor's coding is supplementary; the duty enters `REVIEWER-INSTRUCTIONS.md` only at synchronisation (A7), and the per-window figure is unavailable until then. **Decision item 4:** the S0651 test baseline (`RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md`) is unchanged (R2 tests its sha256), and the disclosure of V3-2, V3-8, V4-3 and V4-4 is recorded for the test (open issues §8).
2. **Each finding V4-1 (first detector), V4-2 (revised-to-edit path), V4-3 (loci), V4-4 (reconciliation), V4-5 (header, §14, traces), V4-6 (check labels), V4-7 (owners), V4-8 (open issues), and the residues RES-1 (the consolidation "that finds the defect"), RES-2 (S and O single-coder unless change logs are supplied) and RES-3 (the counter-evidence search limited to the same sources)**, as verification 4 stated them: **resolved**, **resolved in part** or **not resolved**, with reasons. For each, state whether the checks the closure matrix names test that **exact claim**, and whether the strength it gives (exact / consistent) is right. The scope is these findings only: a correction that goes beyond them is itself a finding.
3. **The [consistent] claims** (closure matrix rows V4-1, V4-6, V4-7; checks R3, R10, R16): confirm or reject, against the rules' own text (§2, §6.4, §6.5, §7, §10, §12, §13, §14), (a) the placement of every detector by the stage current at the date of its report, the theory-turn and milestone verifiers included, and the rule for a mixed case; (b) the owners of every row changed this round. A claim you do not confirm stays **unverified**.
4. **The corrected controls work as written:** whether a reader could apply them, unambiguously, without the GE: first detector (§10 *detected by*); the revised-to-edit path (§6.5 control 2) and the counter-evidence search; the four reconstruction-miss loci; reconciliation (a reason per code, the headline agreement figure, who computes, the lean toward the first coder); the reviewer's class and the per-window figure (§6.4, §6.5, §10). Do not code any finding set; judge the rule text.
5. **The checks:** whether `check_rulebook_v16_correction4.py`, now pinned to the text verification 4 read, still tests what its labels say (V4-6); and whether **R15** and **R16**, which the GE corrected before GREEN (correction report 5 §3: R15 narrowed to v1.6's own lines, R16's owner parser rewritten), were narrowed so far that they no longer test the claim. State what each still cannot show.
6. **The earlier safeguards remain intact:** v1.5's text verbatim except the 18 declared lines; the critical grade, F1–F4 and `REVIEWER-INSTRUCTIONS.md` unchanged; X-4 and X-5 untouched (NEW-1, NEW-2, NEW-14 wait for their approval lines); A6 unchanged and untested; verifications 2–4 unchanged (R19); the pins of round-3 N7 and submission-4 S8 stated with reasons rather than weakened.
7. **Defects introduced by this round.**

## Restrictions

You must not edit any file, and you make no Principal decision. Open only the files on the copy list. Where a line range is given, read only that range, using offset and limit. No `00-access/` file, no book or corpus text, no review report of any consolidation, no glob, recursive search or folder listing, no git history except as the lane's check scripts run it. You may run the lane's check scripts read-only (`python3 checks/<name>.py` from the methodology folder).

## Copy list

- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-VERIFICATION-5-COMMISSION.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-DRAFT.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-TRACEABILITY.tsv`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.5.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CORRECTION-REPORT-5.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CORRECTION-5-CLOSURE-MATRIX.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-VERIFICATION-4.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-FOURTH-ROUND-SUBMISSION.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CORRECTION-REPORT-4.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/checks/check_rulebook_v16_correction5.py`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/checks/check_rulebook_v16_correction4.py`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/checks/check_rulebook_v16_correction3.py`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/checks/check_v16_submission4.py`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md#L2838-L2857`

## Report format

1. Disclosure: your starting context and access.
2. Mandate items 1–7, each with verdicts and reasons.
3. New defects: ID (V5-n), location, finding, severity (critical, high or normal, by `REVIEWER-INSTRUCTIONS.md`), evidence, recommended correction.
4. For the Principal: what remains open, unverified or only partly resolved.
5. Limitations of this verification.
6. Every file opened, and every command and search run.
