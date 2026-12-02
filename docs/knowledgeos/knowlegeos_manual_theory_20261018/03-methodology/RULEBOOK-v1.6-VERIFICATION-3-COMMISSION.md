# Rulebook v1.6: commission for the independent verification of the third correction round

| Field | Value |
|---|---|
| Authority | The Principal's decision 2026-12-02T22:19:11Z, §4: "One fresh independent verifier is authorised for this correction round", and its addendum, §2. Commissioned by the Governance Engineer (GE), who authored the corrections and therefore does not verify them |
| Reviewer | one fresh `kos-lane-reviewer`, Opus, in a **fresh context** (no conversation history), loading the current definition (its D7 permission verified by probe and by the second verifier) and only the files on this copy list. No `00-access/` file is needed, none is on the copy list, and none is to be opened |
| Independence | the reviewer did not author the corrections, and is not the verifier whose findings are settled (a new context). It runs in **one model family** (Claude) with the GE, the Professor, the coders and every earlier reviewer, so its independence is in process, not in model judgement ([P3]) |
| What follows | a correction you reject, or a finding you leave open, goes **to the Principal**; there is **no second verifier** for this round, and the GE closes nothing (addendum §2) |
| Output | `RULEBOOK-v1.6-VERIFICATION-3.md`, a separate record that the GE saves verbatim with its sha256. All earlier reports stay **immutable** |

## Mandate

Verify adversarially, against the decision text (decision record from L2463) and the documents, not against the GE's reports alone:
1. **The decision has been implemented:** §§1–6 and the addendum, item by item, in the draft or the named record. The §10 coding test on the S0651 consolidation's findings is **pending** by design (its set does not exist); check that the records say so and that nothing claims it ran.
2. **Each finding NEW-3 to NEW-13 and the A6 basis line:** state **resolved**, **resolved in part** or **not resolved**, with reasons. For each, also state whether the check the closure matrix names tests that **exact claim** or a weaker one (decision §4: "A weaker check does not establish closure").
3. **The corrected controls work as written:** whether a reader could apply them, unambiguously, without the GE: the reconciliation rule and unresolved codes (NEW-3); the route for a "not supported" non-edit disposition (NEW-6); the first detector (NEW-7); the verifier's inputs and counter-evidence search (NEW-12); the fifth count's owner and the provisional per-window figures (NEW-13); and the §10 codes as corrected for the gaps both coders found (`RULEBOOK-v1.6-CODING-VALIDATION.md` §4). Do not code any finding set; judge the rule text.
4. **The owners added under NEW-4:** whether each overlap item's owner follows from the rules' own role statements (§14 roles; the sections cited), and whether any role was invented.
5. **The earlier safeguards remain intact:** v1.5's text verbatim except the declared lines; the critical grade, F1–F4 and `REVIEWER-INSTRUCTIONS.md` unchanged; X-4 and X-5 **untouched** (NEW-1, NEW-2, NEW-14 are due at their approval lines); earlier reports unchanged; no deferred requirement entered as a rule.
6. **Defects introduced by this round.**

## Restrictions

You must not edit any file, and you make no Principal decision. Open only the files on the copy list. Where a line range is given, read only that range, using offset and limit. No `00-access/` file, no book or corpus text, no glob, recursive search or folder listing, no git history. You may run the lane's check scripts read-only (`python3 checks/<name>.py` from the methodology folder).

## Copy list

- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-VERIFICATION-3-COMMISSION.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-DRAFT.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-TRACEABILITY.tsv`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.5.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CORRECTION-REPORT-3.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CORRECTION-3-CLOSURE-MATRIX.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-VERIFICATION-2.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-FINAL-APPROVAL-PACKAGE.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CORRECTION-REPORT.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CORRECTION-REPORT-2.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-FOLLOW-UP-CLOSURE-MATRIX.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CODING-VALIDATION.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/checks/check_rulebook_v16_correction3.py`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md#L2196-L2585`

## Report format

1. Disclosure: your starting context and access.
2. Mandate items 1–6, each with verdicts and reasons.
3. New defects: ID (V3-n), location, finding, severity (critical, high or normal, by `REVIEWER-INSTRUCTIONS.md`), evidence, recommended correction.
4. For the Principal: what remains open.
5. Limitations of this verification.
6. Every file opened, and every command and search run.
