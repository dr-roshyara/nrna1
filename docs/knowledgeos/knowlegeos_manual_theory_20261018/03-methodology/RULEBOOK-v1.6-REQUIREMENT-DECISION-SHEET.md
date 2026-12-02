# Rulebook v1.6: requirement decision sheet (register §3 item 2)

| Field | Value |
|---|---|
| Status | **Decided by the Principal, decision addendum 2026-12-02T20:35:44Z:** all fourteen recommendations adopted, with five mandatory refinements recorded there. The decision is the record; this sheet is its preparation (prepared by the Governance Engineer, 2026-12-02). Drafting authorised; not approval or activation |
| Authority | the fast route (decision addendum 2026-12-02T20:27:58Z): the span from S0651 runs under v1.5; v1.6 is targeted for the first span after that span's consolidation is settled |
| Basis | `RULEBOOK-v1.6-REQUIREMENTS-AND-EVIDENCE.md` (RQ-01–RQ-14, their evidence and standing), plus the new evidence of consolidation S0622–S0647 (§1) |
| Proceeded without (register §3 item 1) | phase B and span C of the workload measurement; the X-3 evaluation; X-4; R-INT-01's first findings; the evaluation's deliverables E–H |
| Rule applied | a binding rule (**ACCEPT**) only for a confirmed problem or the Principal's own direction; a test-only row or an open question at most as a bounded trial (**ACCEPT (experiment)**, Rulebook §13); otherwise **DEFER** (to a later version) or **REJECT** |
| Check | `checks/check_v16_decision_sheet.py` (D1–D8), written before this sheet |

## 1. New evidence since the register (consolidation S0622–S0647) [V]

From `06-theory/manuscript/review/CONSOLIDATION-S0622-S0647/SETTLEMENT-PROPOSAL.md`:
- **L152:** 17 of the 54 findings in the span lie in text that a window settlement had edited and recorded under X-2. This is the second data set for RQ-01: defects were found in material that had passed through the recorded correction process; their cause is not classified (the 17 are not 17 errors caused by X-2 edits).
- **L153:** the qualifier tool's false alarms were 112 of 115 unique flags (97%), against 59 of 63 at S0597–S0621 (RQ-10).
- **L152:** the paired readers found 14 findings together, 17 first reader only, 19 second only (RQ-12: a second reader keeps finding what the first misses; reader and model still change together).
- **L85:** X-3 reconstruction misses 12 (a lower bound), including home misapplied or source narrowed 2 and relationship missed 1 (RQ-03, RQ-08, RQ-14).
- **L81:** B-01 (high): a home settled later (§1.14.1) did not reach the chapter that cites it (RQ-08).
- **§3:** the five spot-check findings from S0597–S0621 were all confirmed against their sources; B4, sent as probable, is a defect (RQ-01).

## 2. Recommendations

| ID | Problem, in short | Register standing | Recommendation | Reason | What v1.6 would change |
|---|---|---|---|---|---|
| RQ-01 | Settlement edits are recorded, but nobody checks that the edited text still says what the source says | confirmed problem | ACCEPT | The strongest evidence we have: 19 cases at S0597–S0621, none caught by X-2; 17 more findings in X-2-recorded text at S0622–S0647; the five spot-check defects confirmed | A fidelity check of every settlement edit: the edited text set against the cited source or home lines, judged by someone other than the editor. It replaces X-2's "consistent" row, which records activity, not fidelity |
| RQ-02 | A "missing" coverage row in a review report is not turned into a finding | confirmed problem | ACCEPT | One planted omission was marked missing by one reader and then dropped; the remedy is small and removes nothing | The integration disposes every "missing with theory content" row: a finding, or a recorded exclusion with its reason |
| RQ-03 | Nothing shows that a source's knowledge was reconstructed completely | open question | ACCEPT (experiment) | Misses are found every consolidation (21, then 12, lower bounds), so the problem is real; the remedy is untested | A bounded trial (X-4): a source-led second reconstruction pass on a sample of sources, misses classified and fed back, with stop rules |
| RQ-04 | Reading does not feed development opportunities into deeper work | direction (Principal) | ACCEPT | Your direction; low cost; no safeguard removed | Reading flags development candidates with a precise trigger; each consolidation produces a development agenda for you to prioritise |
| RQ-05 | Theory turns are not the main research instrument | direction (Principal) | ACCEPT | Your direction; it reuses the existing theory-turn chain and stop rules | Theory turns whose depth follows the question, across disciplines, with an urgent route through the existing chain |
| RQ-06 | Knowledge from implementation work has no route into the book | direction (Principal) | ACCEPT | Your normative choice; no lost case on record, so the rule is preventive | Implementation ideas classified by theoretical relevance: generalisable knowledge enters its home after review; tested solutions only as linked evidence; no code in the lane |
| RQ-07 | The Professor's research role is not operationalised; a specialist view can be mistaken for independent review | direction (Principal) | ACCEPT | Clarifies roles; the review design stays as it is | A role definition that keeps the Professor's own perspective apart from independent review |
| RQ-08 | Nobody checks that new knowledge was integrated into the right place in existing theory | open question | ACCEPT (experiment) | Integration errors recur (home misapplied 6, not integrated 3, then B-01 high); the right check is not yet tested | A bounded trial of an integration check with the five criteria: where new knowledge belongs, differences kept, contradictions recognised, no unsupported generalisation, each change justified |
| RQ-09 | The classification of findings is not reliable enough for the measurements built on it | confirmed problem | ACCEPT | Two coders agreed on only 19 of 40 aspect codes; the remedy concerns measurement only | Code definitions for the overlapping categories; every measurement reports coder agreement beside its figure |
| RQ-10 | The qualifier tool raises mostly false alarms | confirmed problem | ACCEPT | 97% false alarms at S0622–S0647, 94% before; real dropped qualifiers were found by hand | Hand review targeted where restatements sit (index, map, summaries); the tool advisory only until recalibrated |
| RQ-11 | Procedural work may be crowding out research | test only | DEFER | The measurement that would show it (phase B) is not done; a rule now would rest on a guess | No change in v1.6; the measurement continues and informs the next version |
| RQ-12 | Is it the second reader or the different model that finds more? | test only | DEFER | Paired readers keep earning their place (17 and 19 findings found by one reader only); whether the model matters is untested; no rule change is needed to keep pairs | No change: paired blind readers stay as in v1.5 |
| RQ-13 | Success is measured by findings settled, not knowledge developed | direction (Principal) | ACCEPT | Your direction; reporting only, no gate changes | Reports state what knowledge was developed, with indicators and what they cannot show |
| RQ-14 | Nobody tests whether relationships spread across a source's parts are reconstructed | test only | DEFER | It can be tested under v1.5 already: the next planted-gap consolidation can include a broken cross-part relationship | No rule change; the Governance Engineer proposes a relationship plant for the next test consolidation |

**In total:** 9 ACCEPT (5 of them your own directions), 2 ACCEPT (experiment), 3 DEFER, 0 REJECT.

## 3. Decision text for the Principal (copy-ready)

> I decide the v1.6 requirements as the decision sheet recommends: ACCEPT RQ-01, RQ-02, RQ-04, RQ-05, RQ-06, RQ-07, RQ-09, RQ-10 and RQ-13; ACCEPT as experiments RQ-03 and RQ-08; DEFER RQ-11, RQ-12 and RQ-14. Draft v1.6 on that basis.

To decide a row differently, change its ID in the text before sending it.

## Correction

| Date | Change | Reason |
|---|---|---|
| 2026-12-02 | §1 L152 line: "X-2 recorded those edits, and the errors in them were found only at the consolidation" replaced; the 17 findings are evidence of defects in text that passed through the recorded correction process, cause not classified | The adviser's qualification, adopted with the decision (addendum 2026-12-02T20:35:44Z) |
