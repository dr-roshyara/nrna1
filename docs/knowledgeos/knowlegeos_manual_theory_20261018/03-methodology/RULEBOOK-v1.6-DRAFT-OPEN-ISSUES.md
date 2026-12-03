# Rulebook v1.6 draft: unresolved questions, assumptions and drafting limitations

| Field | Value |
|---|---|
| Status | **Updated in the fifth correction round** (decision 2026-12-03T08:04:21Z: V4-1 to V4-8 and three verification-3 residues; §1 items 2 and 4 corrected in place; §8 added). Earlier: **updated in the fourth correction round** (decision 2026-12-02T23:07:18Z, Decision 1: V3-5 and V3-9; §1 items 2 and 4, §3 item 5 and the counts corrected in place; §7 added). Earlier: **updated in the third correction round** (decision 2026-12-02T22:19:11Z with its addendum; §6 added; the matrix now has 12 extended rows, X-1 included). Earlier: **updated again in the second correction round** (decision addendum 2026-12-02T21:33:47Z; §1 and §3 revised, §5 added). Earlier: **updated in the correction round** (decision addendum 2026-12-02T21:06:50Z: D1–D7, correction round and a focused follow-up review). **For the fifth-round verification and then the Principal, not for approval.** The first version (with the draft, `1875542cf`) was assessed by the two independent reviews; their answers are in `RULEBOOK-v1.6-REVIEW-LANE.md` §4 and `RULEBOOK-v1.6-REVIEW-THEORY.md` §4, and their closure is in `RULEBOOK-v1.6-CORRECTION-REPORT.md` |
| Belongs to | `RULEBOOK-v1.6-DRAFT.md` · `RULEBOOK-v1.6-TRACEABILITY.tsv` (207 rows: all 174 v1.5 rows carried, of which 156 carried, 6 modified and 12 extended *(corrected 2026-12-02T23:07:18Z, V3-5)*; 8 header rows; 20 binding rows; 2 experiments; 3 deferred) · checks `check_rulebook_v16_draft.py` (V1–V26) and `check_rulebook_v16_correction.py` (K1–K33), each written before the text they test |
| Labels | **[V]** checked in the records · **[I]** interpretation · **[U]** not established |

## 1. Unresolved questions (for the fifth-round verification, then the Principal) *(corrected 2026-12-03T09:39:13Z, V5-9)*

1. **The workload of the new controls is unmeasured** (accepted as a limitation, decision 2026-12-02T21:33:47Z §10). It covers a verifier per window settlement, which the GE commissions, a second verifier on every correction, a second coder for every coded figure, confirming reviewers for X-4 and X-5, and a disposition for every coverage row. RQ-11 is deferred. The verifier's time is recorded as its own category, so its cost becomes visible. **No claim is made that this workload is efficient or sustainable.** [U]
2. **The boundary rules of §10 are the Governance Engineer's drafting from the evidence** (revised in the second round; tested blind on the S0622–S0647 findings, results in `RULEBOOK-v1.6-CODING-VALIDATION.md`), mainly the S0597–S0621 coding audit (three location and two consequence disagreements, each in one direction) and the codes as used. Whether they raise agreement is untested; the first two-coder figure under them will show it. *(corrected 2026-12-02T23:07:18Z, V3-5)* **The §10 rules as revised in the third and fourth rounds are untested**: the S0651 coding test tests the frozen third-round text, and the fourth and fifth rounds' revisions are untested; any later test of them needs a decision *(corrected 2026-12-03T08:04:21Z, V4-8)*. They change the definitions, so every coded field's count restarts at v1.6. [I]
3. **The label of linked implementation evidence (RQ-06 (c)): decided** 2026-12-02T21:33:47Z: Int, "feasibility". Closed.
4. **The status of X-1, X-2 and X-3: decided** 2026-12-02T22:19:11Z (`RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md` §6): X-1 running under v1.5; X-2 ended as an experiment (its operational column continues as v1.5 working practice until any separately authorised v1.6 transition *(corrected 2026-12-03T08:04:21Z, V4-8)*); X-3 ended. Closed. *(corrected 2026-12-02T23:07:18Z, V3-5: the earlier proposal "X-2 running in form" is superseded)*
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
5. **The carried rows' basis** (156 rows *(corrected 2026-12-02T23:07:18Z, V3-5)*) is the v1.5 matrix's, not re-verified for v1.6.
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

## 7. The fourth correction round (decision 2026-12-02T23:07:18Z)

- **The S0651 coding test** (decision 2026-12-02T23:07:18Z; Decision 1 §3; V3-9): its findings are raised under v1.5, which records no detecting duty. **The fields detected by, Part B and first detector are untestable on the S0651 set** and are reported as untestable there, not as agreement. **S and O are tested only with change-log records the Principal grants**, separately and by name; if a granted record carries recorded codes, the GE reports this before the test and does not edit the evidence (addition (b)).
- **The test baseline is frozen:** `RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md` and `-AMENDMENTS.md` hold the third-round text; the fourth round does not alter them. The fourth round's §10 revisions are untested; any later test of them needs a decision *(corrected 2026-12-03T08:04:21Z, V4-8)*.
- **Check strength** (addition (a)): each round-4 check is labelled [exact] or [consistent]. A [consistent] check tests only consistency with cited rule text (for example, that an owner agrees with the rule's own role statement); such a claim is closed only when the verifier confirms it, otherwise it is reported as unverified.
- **The revised-reason failure path** (NEW-6, V3-7) ends with the Principal; a disposition is never withdrawn and no further reason is offered.
- **Unchanged:** A6 proposed and untested; NEW-1, NEW-2 and NEW-14 wait for the X-4 and X-5 approval lines; the accepted limitations stay limits.
- **Verification:** one fresh verifier, not the editor; whatever it rejects or leaves open goes to the Principal; the GE closes nothing.

## 8. The fifth correction round (decision 2026-12-03T08:04:21Z)

- **Scope:** V4-1 to V4-8 and the three verification-3 residues only; checks first (`checks/check_rulebook_v16_correction5.py`, R1–R20); one fresh verifier, neither verifier 3 nor verifier 4 nor the editor; whatever it rejects, leaves open or resolves in part goes to the Principal; no further round.
- **The class duty (item 2):** the Professor's provisional coding does not satisfy the reviewer classification obligations. The raising reviewer gives the class of each finding (§6.4); the Professor's class is supplementary. The duty enters `REVIEWER-INSTRUCTIONS.md` only at synchronisation (A7); until then the per-window figure is **unavailable**.
- **The S0651 coding test (item 4):** the baseline is unchanged (`RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md`, `-AMENDMENTS.md`). The test commission discloses the **known defects** in the tested text: V3-2 and V3-8, and V4-3 and V4-4 as they apply to that text (the locus labels; the reconciliation's reasons, headline agreement figure and who computes). Problems that result from these defects are not attributed to the coders.
- **Synchronisation preparation (item 3):** follows the completion and verification of this round, on the corrected text, as separate proposal files, checks first; nothing is applied before the Principal's approval.
- **Unchanged:** v1.5 remains authoritative; the consolidation continues under v1.5; A6 proposed and untested; NEW-1, NEW-2 and NEW-14 wait for the X-4 and X-5 approval lines.

## 9. The fifth-round submission decided (decision 2026-12-03T09:39:13Z)

- **Record corrections only** (item 1), checks first (`checks/check_v16_record_corrections.py`), no verification: V5-1 (R3's label), V5-8 (the round-4 script's docstring and the P3 and P10 labels), V5-9 (the §1 heading), V5-10 (below). No rule text changed.
- **V5-10:** the owner wording of the row `v1.4 §10.1` was changed in the fifth round so that check R16 would pass, not under V4-7, and **correction report 5 §3's sentence "No owner text was changed to make it pass" is false**. The wording is kept (item 3: the same owner, named as a defined role); the row's change note now says what the change answered. The report stays as written.
- **V5-7:** the Principal decided that the change-log grant is for the S0651 test only (item 2). That changes the rule text of §10 *responsibility*, so it is **carried to the approval decision** as a stated change; the draft is not edited now.
- **Carried to the approval decision as open issues:** V5-2 to V5-7; V4-1, V4-3, V4-6 and RES-3 as resolved in part; the unverified owner claims (theory-turn and milestone placement; N6-02); the synchronisation drafts, unverified.

