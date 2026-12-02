# Rulebook v1.6 draft: unresolved questions, assumptions and drafting limitations

| Field | Value |
|---|---|
| Status | **Updated in the correction round** (decision addendum 2026-12-02T21:06:50Z: D1–D7, correction round and a focused follow-up review). **For the follow-up review, not for approval.** The first version (with the draft, `1875542cf`) was assessed by the two independent reviews; their answers are in `RULEBOOK-v1.6-REVIEW-LANE.md` §4 and `RULEBOOK-v1.6-REVIEW-THEORY.md` §4, and their closure is in `RULEBOOK-v1.6-CORRECTION-REPORT.md` |
| Belongs to | `RULEBOOK-v1.6-DRAFT.md` · `RULEBOOK-v1.6-TRACEABILITY.tsv` (207 rows: all 174 v1.5 rows carried, of which 6 modified and 11 extended; 8 header rows; 20 binding rows; 2 experiments; 3 deferred) · checks `check_rulebook_v16_draft.py` (V1–V26) and `check_rulebook_v16_correction.py` (K1–K33), each written before the text they test |
| Labels | **[V]** checked in the records · **[I]** interpretation · **[U]** not established |

## 1. Unresolved questions (for the follow-up review, then the Principal)

1. **The workload of a verifier per window settlement (D1).** Every window settlement now needs a separately commissioned verifier before it commits. The workload is not measured: RQ-11 is deferred. §10 counts what the verifiers find and what they miss, so their yield will be observed; their cost will be seen only in the existing time records. [U]
2. **The boundary rules of §10 are the Governance Engineer's drafting from the evidence**, mainly the S0597–S0621 coding audit (three location and two consequence disagreements, each in one direction) and the codes as used. Whether they raise agreement is untested; the first two-coder figure under them will show it. They change the definitions, so every coded field's count restarts at v1.6. [I]
3. **The label of linked implementation evidence (RQ-06 (c)).** The draft restricts what such evidence may support (feasibility only, dependence stated, no independent line), but does not give it a label of its own; the review offered that choice to the Principal. [I]
4. **X-3's status at approval (D5).** Its approved run (two consolidations) has ended, and no continuation decision is recorded [V: the decision record searched]. The Principal confirms this at approval; the classes stand in §10 either way.
5. **The severity boundary rule** is proposed text (`RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md`). It enters `REVIEWER-INSTRUCTIONS.md` only at synchronisation, so a v1.6 approval would approve it as text to be synchronised, not as text in force. [V]
6. **D-T2 at a test consolidation.** The matrix names `00-access/` files (as evidence paths, not content). The D-T2 check at the next test consolidation should cover the matrix; the GE did not move the citations (review L-26, disputed in part). [I]
7. **X-4's and X-5's approval lines** must state the sample sizes, seeds or reasons, spans and reviewers before either can run, and neither may start before the second v1.6 span (§13). [V]

## 2. Assumptions

1. **The drafting brief's item 9** (`ASSESSMENT-EXPERT-LED-RESEARCH-DIRECTION-20261202.md` §6: the draft waits for the workload measurement, X-4 and R-INT-01) remains superseded by the fast route (decision addenda 2026-12-02T20:26:58Z and 20:27:58Z).
2. **The ten responsibilities** of "the Principal's text" were not recovered. The Principal decided that §14 stands without them (D6); the role is operationalised from the documented text, and none is inferred.
3. **X-4** keeps the register's name; **X-5** is the name given to the integration check.
4. **"Human review" in refinement RQ-10** means reviewer judgement independent of the tool (D3), not a person.
5. The Professor can read `03-methodology/`; the draft is marked DRAFT, corrected, not in force.

## 3. Drafting limitations

1. **[P5]:** the exception is now recorded (D2; §13): series broken at activation, baselines kept, each finding tagged with the duty or check that detected it. Even so, effects inside v1.6 cannot be separated where several changes act on one figure; the detecting-duty tag reduces that limit and does not remove it. [I]
2. **Thin evidence remains for several requirements:** RQ-04, RQ-05, RQ-06, RQ-07 and RQ-13 are the Principal's directions without failure cases; RQ-02 rests on one plant; RQ-10 on two consolidations; the RQ-09 premise is the reviewer's interpretation. Each matrix row carries its labels, with the sources' own qualifiers (review T-26).
3. **The checks are lexical.** K25–K27 add an anchor check, an order check and content probes for the deferred requirements. They still test presence, not method; the follow-up review judges method.
4. **Verifier placement is untested:** whether a pre-commit verifier catches what X-2's row and its next-window check did not is a hypothesis, measured by §10's settlement-edit fidelity count. [I]
5. **The carried rows' basis** (157 rows) is the v1.5 matrix's, not re-verified for v1.6.
6. **Independence:** the reviewers, the follow-up reviewers, the Governance Engineer and the Professor run on one model family. No other model family is available in this environment. The follow-up review uses two different models of that family (Opus and Sonnet), which is model diversity within one family, not independent model judgement ([P3]).
7. **The draft text names no `00-access/` file;** the evidence is cited in the matrix.

## 4. The follow-up review

Decision §4 orders a focused adversarial re-review of the corrected provisions and of the closure of every major finding. Its commission is `RULEBOOK-v1.6-FOLLOW-UP-REVIEW-COMMISSION.md`. The original reports stay immutable, and the follow-up reports are separate records.
