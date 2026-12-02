# Rulebook v1.6: correction and traceability report (correction round)

| Field | Value |
|---|---|
| Authority | The Principal's decision addendum 2026-12-02T21:06:50Z (D1–D7; correction round authorised; a focused follow-up review). **Not approval, not X-4 or X-5, not synchronisation, not activation** |
| Corrected | `RULEBOOK-v1.6-DRAFT.md` (rebuilt from `RULEBOOK-v1.5.md`; 18 v1.5 lines replaced and declared, the rest verbatim in their original order) · `RULEBOOK-v1.6-TRACEABILITY.tsv` (207 rows; the overlaps column restored) · `RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md` |
| New records | this report · `RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md` (severity boundary, proposed for synchronisation) |
| Changed outside the lane | `.claude/agents/kos-lane-reviewer.md`, one line (D7: a file-specific permission for `00-access/` files that an authorised commission names) |
| Unchanged | `RULEBOOK-v1.5.md`; `REVIEWER-INSTRUCTIONS.md`; both review reports (sha256 verified, K31); the Professor's instructions and the running span |
| Checks | `checks/check_rulebook_v16_correction.py` K1–K33, written before the corrections: 30 of 33 failed first (K26, K27 and K31 test what must be preserved). Four checks were corrected before GREEN, each a check defect rather than a draft change: K26 counts unique lines only; K25 splits multi-part anchors; K10 reads both RQ-09 bullets; K12 accepts the label form "*Material:*". K25 found one real loss: the v1.5 safeguard "The classes are a fixed taxonomy" was missing from the moved X-3 codes and has been restored. `check_rulebook_v16_draft.py` V17/V19 were updated for the overlaps column and the kind *extended*. Results at the end of this report |

## 1. Principal decisions, as implemented

| Decision | Where | What the draft now says |
|---|---|---|
| D1 | §6.5 control 2; §10 | Verification happens before the settlement commits, by a verifier other than the editor and other than the author of adopted wording, named for each settlement type: window, consolidation (per stage-2 Part), theory turn, milestone, planted-gap stage 2. The window's step-2 reviewer is excluded. §2 step 9 is "not the verification". A standing measure records what verifiers find and miss |
| D2 | §13 ([P5] exception); §0 [P5] pointer; §10 "detected by" | The exception and its rationale. Every findings series is broken at activation. The S0597–S0621 and S0622–S0647 baselines are kept. Each finding is tagged with the duty or check that detected it. X-4 and X-5 start no earlier than the second v1.6 span, at different consolidations, each by its own approval line |
| D3 | §2 step 8 Part A; §6.4 | "Reviewer judgement independent of the tool is authoritative". The word "human" is not used in §2 or §6. The tool's own output never verifies its own correctness |
| D4 | §10 coded measurements; §10 codes; proposed amendments A6 | Agreement rules: raw counts, kappa where categories allow, blind second coder, census or random sample, one code or several, single coder unreliable, restart on change. A boundary rule for each of the six fields. Severity stays in `REVIEWER-INSTRUCTIONS.md`; its boundary rule is proposed there for synchronisation |
| D5 | §10 reconstruction-miss class; §13 X-3 | The classes are standing codes. X-3's approved run has ended; the Principal confirms; no continuation is authorised |
| D6 | §14 | Observable duties. Three things kept apart: the Professor's perspective and own checks, independent review, and the GE's governance verification. The Professor's work never constitutes either control. The role stands without the ten-item list, none inferred |
| D7 | `.claude/agents/kos-lane-reviewer.md` | A file-specific permission for named `00-access/` files; nothing else in that folder |

## 2. Closure of every reviewer finding

**Status** is one of:
- **closed**: the accepted proposal is implemented as stated in the response matrix;
- **closed in part**: implemented with a stated limit;
- **not implemented**: with the reason.

The original findings stay in their reports.

| ID | Finding (short) | Status | Where, or why not |
|---|---|---|---|
| L-1 | window verifier is X-2's failed position | closed | §6.5 control 2: a separate, pre-commit verifier; §13 X-2 note states that the step-2 checks failed *(erratum, `RULEBOOK-v1.6-VERIFICATION-2.md` NEW-10, confirmed [V]: "failed" overstates the evidence. The note now says the step-2 checks did not stop the defects, from one inferential item; the finding's own wording is the reviewer's and stays)*; §10 measure |
| L-2 | no verifier for most settlement types | closed | §6.5: a verifier named for each of five types; §2 step 9 reconciled ("not the verification") |
| L-3 | change-record fields and pre-commit gate lost | closed | §6.5 control 1: phrase read, qualifier carried or why not, mandatory note, corrected or withdrawn before commit |
| L-4 | independence only "other than the editor" | closed | §6.5: also other than the author of adopted wording; origin-of-wording field; the "reviewer's wording is a proposal" rule carried |
| L-5 | verdicts under fidelity verification | closed | §6.5: a verdict regrade is not a settlement edit |
| L-6 | mark scope, [open] inside rules, [proposed] token | closed | header: nested items covered; [open] covers its own brackets; marked text in force once v1.6 is; [proposed] restored; no [open] left in RQ-01 or RQ-09 |
| L-7 | RQ-09 boundary rules, statistic, blinding | closed | §10 coded measurements and codes (D4) |
| L-8 | X-4 and X-5 categories overlap the codes | closed | §10: views, not codes; the X-4 mapping stated; X-5 codes failures with §10 |
| L-9 | X-4: criteria, materiality, baseline, approval line | closed | §13 X-4: *Material:*, incremental yield, *Decision question:*, approval-line content |
| L-10 | X-5 selects by the Professor's marks; B-01 mismatch | closed | §13 X-5: samples of *same* and of items without a claim, missed-home findings; B-01 out of X-5, propagation left to §2 step 8 and R3 |
| L-11 | integration reviewer overloaded | closed in part | X-4 and X-5 go to separately commissioned reviewers; the agenda is bounded to the span. Integration time per duty is not reported: workload measurement is RQ-11, which is deferred *(erratum 2026-12-02T21:33:47Z: the reason first cited RQ-13, which concerns reporting knowledge developed; the per-duty split was removed in the second round)* |
| L-12 | RQ-02 filter repeats P4's path | closed | §12: every MISSING or DISTORTED row; "no theory content" is a recorded exclusion |
| L-13 | urgent route against the §12b chain | closed | §3 urgent questions; §12b chain sub-bullet; matrix rows marked *extended* |
| L-14 | [P5] broken without a decision | closed | §13 exception (D2) |
| L-15 | overlaps column missing | closed | matrix column `overlaps`, filled for every new rule (K24) |
| L-16 | N-30 marked carried, anchor gone | closed | the anchor is restored in Part A; N-30 is marked modified; anchor check K25 |
| L-17 | "until accepted" clause | closed | Part A: acceptance only by amendment, after recall and precision on planted drops; Part B stays authoritative |
| L-18 | "never reviews its own work"; governance verification | closed | §14 role (D6) |
| L-19 | the ten responsibilities | closed | D6: §14 stands without them; none inferred |
| L-20 | linked evidence unlabelled | closed in part | §4 (c): feasibility only, dependence stated, no independent line. No label of its own was decided in this round: the review offered that choice to the Principal (open issues §1.3). *(Erratum 2026-12-02T21:33:47Z: the Principal decided it then: a claim resting on linked evidence is labelled Int, "feasibility".)* |
| L-21 | candidates recorded in three places | closed | §2 step 2: TODO only; §12: the agenda cites IDs; priorities in the decision record, cited from BOOK-OUTLINE |
| L-22 | "in that order" restricts §12b | closed | §12: §12b's readiness triggers stand |
| L-23 | "review design continues unchanged" untrue | closed | §13: "paired blind readers continue unchanged" |
| L-24 | stale lines | closed | header Structure; §13 experiments line; §14 review rows and handover row |
| L-25 | read-before-citing upgrade untraced | closed | §6.5 control 1; matrix N-18 "raised to a rule" |
| L-26 | matrix names `00-access/` files | closed in part | The citations are not moved (disputed in part: a path discloses no content; v1.5 §7). The D-T2 point is recorded for the next test consolidation (open issues §1.6) |
| L-27 | checks lexical | closed | K25 anchors, K26 order, K27 content probes, K10 boundary-rule count |
| L-28 | binding text depends on X-3 | closed | §10 codes (D5) |
| T-1 | window verifier failed under X-2; reason omitted | closed | as L-1 *(erratum NEW-10: as at L-1; the finding's wording is the reviewer's)* |
| T-2 | consolidation verifier unspecified | closed | as L-2 |
| T-3 | self-check optional; pre-commit duty lost | closed | as L-3 |
| T-4 | no measure once X-2 ends | closed | §10 settlement-edit fidelity |
| T-5 | partial fit; R3 sites unread | closed | §6.5: *faithful in part*; the verifier reads R3 "unaffected" lines |
| T-6 | verdict is validity | closed | as L-5 |
| T-7 | verifier access to cited lines | closed | §6.5: cited lines on the verifier's copy list |
| T-8 | urgent route lowers the halt threshold | closed | as L-13 |
| T-9 | linked evidence: label, independence | closed in part | as L-20: restricted; the label was left to the Principal, not chosen by the Principal *(erratum 2026-12-02T21:33:47Z)* |
| T-10 | RQ-07 not operationalised; governance verification | closed | as L-18 |
| T-11 | "never reviews its own work" overstated | closed | as L-18 |
| T-12 | RQ-09 incomplete, wrong codes | closed | as L-7; aspects, location and consequence now have rules |
| T-13 | severity's home | closed in part | The definition stays in `REVIEWER-INSTRUCTIONS.md`; its boundary rule is proposed text (A6), applied only at synchronisation, which this decision does not authorise |
| T-14 | "human review" | closed | D3 |
| T-15 | acceptance metric | closed | as L-17 |
| T-16 | X-4 yield, materiality, decision, blinding | closed | as L-9 |
| T-17 | X-5 examined set; double coding | closed | as L-10 and L-8 |
| T-18 | detection instrument changes | closed | as L-14 |
| T-19 | "inclusion in v1.5" | closed | as L-24 |
| T-20 | RQ-02 filter | closed | as L-12 |
| T-21 | development: proportionate; where content goes | closed | §2 step 2 |
| T-22 | research task given to a reviewer | closed | §12: the Professor identifies the theory-originated questions |
| T-23 | "expert-led understanding" undefined | closed | §12b: defined by pointer to §2 steps 1a and 2 |
| T-24 | change history in two homes | closed | §6.5 control 1: before and after in the change log only |
| T-25 | marks and nested items | closed | as L-6 |
| T-26 | evidence labels state more than the sources | closed | matrix: X-2 interim and model family; RQ-09 premise [I], 14 superset or subset; D-14 as counted; rows *extended* |
| T-27 | knowledge developed reported only by the Professor | closed | §10: the integration's one line (confirmed, contested or unreviewed) |
| T-28 | checks lexical | closed | as L-27 |

**In total:** 51 closed, 5 closed in part (L-11, L-20, T-9, L-26, T-13), 0 not implemented.

## 3. Reviewer proposals not taken as proposed

- **L-1:** the reviewer offered either a strengthened window reviewer or a dedicated verifier. D1 chose a dedicated pre-commit verifier.
- **T-2:** the reviewer offered the integration reviewer as one option for verifying consolidations. It is not used: the verifier must not be the author of adopted wording, and the integration reviewer often is.
- **L-10:** the reviewer offered either adding a propagation criterion to X-5 or dropping B-01 from its evidence. B-01 was dropped; adding a sixth criterion would go beyond RQ-08's five approved criteria.
- **L-20/T-9:** no label of its own was assigned in this round; the choice was left to the Principal *(erratum 2026-12-02T21:33:47Z: this line first called it "the Principal's choice", which overstated it; the Principal decided Int, "feasibility", at 21:33:47Z)*. **L-26:** the matrix citations were not moved. **T-13:** the amendment text is not applied before synchronisation. **L-11:** integration time per duty is not reported (RQ-11 deferred) *(erratum 2026-12-02T21:33:47Z)*.

## 4. Check results (this commit)

`check_rulebook_v16_correction.py` 33/33 · `check_rulebook_v16_draft.py` 26/26 · `check_v16_requirements.py` all · `check_v16_decision_sheet.py` all · `check_v16_review_commission.py --reports` all · `check_rulebook_v15.py` all. Each was run before the commit; the commit's own record repeats the run.

## 5. Errata (second correction round, decision 2026-12-02T21:33:47Z)

The follow-up reviews found errors in this report and in the round's records. They are corrected in place above, each marked, and listed here:
1. **"The Principal's choice"** (L-20, T-9, §3): the label of linked evidence had been offered to the Principal, not chosen (review T2 N14). The Principal decided it at 21:33:47Z: Int, "feasibility".
2. **L-11's reason:** it cited RQ-13; the right reason is RQ-11's deferral (review L2 N21). The per-duty split of integration time is removed from the draft.
3. **Matrix row N6-03:** "both failed" overstated the X-2 evidence; it now reads "did not stop them", from one inferential item (review T2 N15).
4. **Draft §10:** the reconstruction-miss limit lost "of one model family" when the X-3 classes moved; restored (review L2 N16).
5. **Check V14's label** still read "targeted human review"; corrected (review L2 N25).

The second round's own report is `RULEBOOK-v1.6-CORRECTION-REPORT-2.md`.
