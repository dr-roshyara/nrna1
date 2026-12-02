# Rulebook v1.6 draft: unresolved questions, assumptions and drafting limitations

| Field | Value |
|---|---|
| Status | **Updated in the third correction round** (decision 2026-12-02T22:19:11Z with its addendum; §6 added; the matrix now has 12 extended rows, X-1 included). Earlier: **updated again in the second correction round** (decision addendum 2026-12-02T21:33:47Z; §1 and §3 revised, §5 added). Earlier: **updated in the correction round** (decision addendum 2026-12-02T21:06:50Z: D1–D7, correction round and a focused follow-up review). **For the follow-up review, not for approval.** The first version (with the draft, `1875542cf`) was assessed by the two independent reviews; their answers are in `RULEBOOK-v1.6-REVIEW-LANE.md` §4 and `RULEBOOK-v1.6-REVIEW-THEORY.md` §4, and their closure is in `RULEBOOK-v1.6-CORRECTION-REPORT.md` |
| Belongs to | `RULEBOOK-v1.6-DRAFT.md` · `RULEBOOK-v1.6-TRACEABILITY.tsv` (207 rows: all 174 v1.5 rows carried, of which 6 modified and 11 extended; 8 header rows; 20 binding rows; 2 experiments; 3 deferred) · checks `check_rulebook_v16_draft.py` (V1–V26) and `check_rulebook_v16_correction.py` (K1–K33), each written before the text they test |
| Labels | **[V]** checked in the records · **[I]** interpretation · **[U]** not established |

## 1. Unresolved questions (for the follow-up review, then the Principal)

1. **The workload of the new controls is unmeasured** (accepted as a limitation, decision 2026-12-02T21:33:47Z §10). It covers a verifier per window settlement, which the GE commissions, a second verifier on every correction, a second coder for every coded figure, confirming reviewers for X-4 and X-5, and a disposition for every coverage row. RQ-11 is deferred. The verifier's time is recorded as its own category, so its cost becomes visible. **No claim is made that this workload is efficient or sustainable.** [U]
2. **The boundary rules of §10 are the Governance Engineer's drafting from the evidence** (revised in the second round; tested blind on the S0622–S0647 findings, results in `RULEBOOK-v1.6-CODING-VALIDATION.md`), mainly the S0597–S0621 coding audit (three location and two consequence disagreements, each in one direction) and the codes as used. Whether they raise agreement is untested; the first two-coder figure under them will show it. They change the definitions, so every coded field's count restarts at v1.6. [I]
3. **The label of linked implementation evidence (RQ-06 (c)): decided** 2026-12-02T21:33:47Z: Int, "feasibility". Closed.
4. **The status of X-1, X-2 and X-3 at approval.** The run records are in `RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md`. Proposed: X-1 running (Q9); X-2 running in form under v1.5 until activation (not "ended": the GE's disagreement); X-3's approved run has ended. The Principal confirms each.
5. **The severity boundary rule (A6, redrafted: high/normal only)** is proposed text (`RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md`). It enters `REVIEWER-INSTRUCTIONS.md` only at synchronisation, so a v1.6 approval would approve it as text to be synchronised, not as text in force. [V]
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

## 5. The second correction round (decision 2026-12-02T21:33:47Z)

- **Limitations accepted by the Principal, not validated:** workload unmeasured (RQ-11 deferred); B-01 propagation unmeasured (X-5 tests placement at one point in time); the Part A acceptance design open; every reviewer, verifier and coder runs on one model family (Claude), and Opus and Sonnet give model diversity within it, not independent model judgement ([P3]). These are not reported as successful validation.
- **No causal claim for X-4 or X-5:** neither has a comparator; RQ-12 stays deferred.
- **The checks stay lexical:** `check_rulebook_v16_correction2.py` M1–M33 tests that the decided provisions are present. It does not test that they work; the follow-up verifier and the coding validation judge that.
- **Coding validation:** the GE prepared the stripped set but coded nothing; no pass threshold is set by the GE; a rule defect it exposes is reported, not re-fitted to the same set.
- **The verifier positions are untested** in use; §10's settlement-verification measure will show their yield.
- **Coding validation result** (`RULEBOOK-v1.6-CODING-VALIDATION.md`): the rules can be applied, but location, consequence and the reconstruction-miss fields are not yet validated, and three fields could not be tested by this set. Accept as written, or correct and test again on a new set: the Principal's decision. [I]

## 6. The third correction round (decision 2026-12-02T22:19:11Z)

- **Decided limitations stay limits** (decision §6): workload unmeasured; B-01 unmeasured; Part A's acceptance design open; one model family for every reviewer, coder and verifier. None is validation.
- **The §10 coding test is pending.** The codes are corrected by definition (decision §2: NEW-3, NEW-7 and the gaps both coders found). They are tested blind on the findings of the S0651 span's consolidation, which do not exist yet; severity is coded under A6 there. v1.6 is not approved before that test is reported (decision §2; addendum §1, second submission).
- **A6 stays proposed** until that test is reported; it has not been tested (decision §3).
- **Due at the X-4 and X-5 approval lines, not corrected now** (decision §4): **NEW-1** (X-5's groups are not exhaustive, and a claim with different verdicts against several homes has no rule); **NEW-2** (X-4's "material" may exclude newly discovered knowledge); **NEW-14** (X-4's normaliser role and the decider of "incremental yield" unassigned).
- **The owners added under NEW-4 are the GE's reading of the rules' own role statements** [I]: each names who the rule text makes responsible; none creates a role. The verifier is asked to check them.
- **Unresolved coding differences have no decider by design** (NEW-3): the decision requires them to be reported explicitly; a field whose unresolved share the Principal judges too large is revised.
- **Verification:** one fresh independent verifier for this round. Whatever it rejects or leaves open goes to the Principal; the GE commissions no second verifier and closes nothing (addendum §2).
