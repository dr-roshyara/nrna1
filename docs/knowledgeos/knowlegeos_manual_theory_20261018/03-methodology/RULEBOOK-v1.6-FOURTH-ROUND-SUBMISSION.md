# Rulebook v1.6: fourth correction round, submission

| Field | Value |
|---|---|
| Authority | The Principal's decision 2026-12-02T23:07:18Z (Decision 1 with the GE's three-point addition), §7: the round ends with submission of the complete report and the independent verification evidence; the GE then stops. This package **does not approve** v1.6, synchronise it or activate it. **v1.5 remains authoritative**; the Professor's consolidation of S0651–S0684 runs under v1.5 |
| Prepared by | the Governance Engineer, who recommends; the Principal decides |
| Verified state | `8f346e6e5`; nothing the verifier read has been changed since (check S8) |

## 1. What was delivered

| Item | File | State |
|---|---|---|
| Decision recorded verbatim, with GE clarifications 1–6 | `PRINCIPAL-DECISION-RECORD-RULES-20261018.md` from L2694 | done |
| S0651 test baseline, frozen as files | `RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md`, `-AMENDMENTS.md` | unaltered by this round (P2; the verifier confirmed) |
| Checks written first | `checks/check_rulebook_v16_correction4.py` P1–P18, committed RED (14 of 18) in `6e5dc6289` | 18/18 pass |
| Corrections | draft, matrix, open issues; `RULEBOOK-v1.6-CORRECTION-REPORT-4.md` | done |
| Closure matrix with check and strength | `RULEBOOK-v1.6-CORRECTION-4-CLOSURE-MATRIX.md` | "corrected, pending verification"; the GE closes nothing |
| One fresh independent verification | `RULEBOOK-v1.6-VERIFICATION-4.md`, sha256 `75923e0a69b2fbe9bd2b840dab79e44be6c3c4159124742515714c17547f2d7a` (recorded at receipt) | done; no second verifier for this round |
| Earlier checks | every earlier v1.6 script passes; round-3 N5, N6, N14, submission U9 and decision C2 pinned with reasons | done |
| Synchronisation preparation | — | **not prepared** (§5) |

## 2. The verifier's verdicts

| Finding | Verdict | Check |
|---|---|---|
| NEW-4, V3-6 (owners) | resolved in part: three owners confirmed; X-1 measures confirmed in part (V4-7) | P3, P15: consistent, right; P3 weaker than its label |
| NEW-6 | resolved in part: the revised-to-edit branch can still end "withdrawn" (V4-2) | P4 exact for the text |
| V3-7 | resolved | P4 |
| NEW-7, V3-1 (first detector) | resolved in part: right for stages 1–5 at the window and consolidation; wrong for detectors that act at several points (V4-1) | P5, P6: consistent, right |
| NEW-13, V3-3 (per-window class) | resolved | P8 exact; P14 weaker than its label |
| V3-2 | resolved as reported; wider locus gap V4-3 | P7 |
| V3-4 | resolved | P11 |
| V3-5 | resolved, with a residue (V4-8) | P12 |
| V3-8 (reconciliation) | resolved in part (V4-4) | P9 |
| V3-9 | resolved as a record | P13, P6, P2 |

**The [consistent] claims (addition (a)):** confirmed: §7 access, the status record, the development agenda, order stages 2–5. Confirmed in part: X-1 measures; the Professor's own check at stage 1. **Rejected:** stage 6 (a spot-check or "other" ranked after the integration review; "by the date of their report" against "no order within a stage"). Stipulated, not derived: the planted-gap test, X-4 and X-5 at stage 3. Unplaced: theory-turn and milestone settlement verifiers. These claims stay **unverified** where not confirmed or rejected.

**Safeguards [V by the verifier]:** v1.5 verbatim except the 18 declared lines; F1–F4 and `REVIEWER-INSTRUCTIONS.md` unchanged; X-4 and X-5 untouched; A6 unchanged and untested; earlier reports unchanged. No critical or high finding.

## 3. New defects, all normal, with the GE's check

| ID | Finding (short) | GE check | GE position |
|---|---|---|---|
| V4-1 | first-detector stages by type; the own check, spot-checks, "other" and theory-turn verifiers act at other points; stage 6 conflicts with "no order within a stage" | [V] §2 step 8: "Before every review and every settlement" | agree |
| V4-2 | a not-supported disposition revised to an edit, found not faithful, may be "withdrawn" under the general edit rule | [V] §6.5 control 2 holds both sentences | agree |
| V4-3 | *argument fragmented* and *home misapplied or source narrowed* fit no locus; the label "missing from the reconstruction" means "missing from both" | [V] reading | agree |
| V4-4 | reconciliation: the first coder's reasons have no source; "headline figure" is not the headline agreement figure; who computes is unstated; one-sided reconciliation | [V] reading against Decision 1 §2.7 | agree; my error: I named a measure figure, not the agreement figure |
| V4-5 | header and §14 lack the fourth-round records; new §6.4 and §6.5 lines traced at other sections | [V] none of the round-4 records is named in the draft | agree; the defect type of NEW-5 and NEW-8, repeated by me |
| V4-6 | check labels overstate: P14 passes on a second condition; P3's role test; P10's pattern; P16 admits P19, P20; P5's printed label | [V] in the script | agree |
| V4-7 | "the coders, findings" omits the Professor's per-window class and the raising reviewer's window severity | [V] §6.5 new line; §10 | agree |
| V4-8 | open issues: "tested on a later consolidation" states an undecided test; the v1.5-practice clause omitted; Status wording | [V] item 2 and Status line | agree; my record |

**Also returned by the verifier:** three residues from verification 3's item 3 that this round neither corrected nor mentioned (the "consolidation that finds the defect" wording; S and O single-coder unless change logs are supplied; the counter-evidence search limited to the same sources). And one interpretation for you: Decision 1 §2.4 says "reviewer classification obligations", and the class duty went to the Professor, as verification 3 offered.

## 4. Open for the Principal (Decision 1 §4: everything unresolved or partly resolved goes to the Principal; no second verifier; the GE closes nothing)

1. **V4-1 to V4-8 and the three residues.** None is critical or high. None touches the S0651 test, which reads the frozen baseline. **GE recommendation:** a fifth, narrow correction for these only, checks first, with one fresh verifier; or carry them to the approval decision as open issues. A fifth round costs about the same as this one; the defects are of drafting, not of the method.
2. **The class duty:** confirm that the Professor's provisional coding at the window settlement satisfies "reviewer classification obligations", or direct that reviewers give the class.
3. **The S0651 test commission** must carry the untestable declarations (Decision 1 §3) and the exclusion of findings on test sites recorded at the consolidation's protocol; the GE will put that commission to you after the consolidation settles.

## 5. Synchronisation preparation: not prepared, and why (a deviation from my clarification 5)

My clarification 5 said the synchronisation drafts follow the fourth round and are submitted with this package. **I have not prepared them.** The verification left eight defects open in the very text the drafts would copy (A7's duties for the settlement verifier, the detecting duty and the coders: V4-1, V4-2, V4-4). Drafting reviewer-instruction text now would encode wording that your decision on §4 item 1 may change, and the drafts would then need redrafting. This is a change of sequence, not of scope; I return it to you rather than decide it (Decision 1 §7).

## 6. Copy-ready decision text

> Principal decision on the fourth-round submission (decision 2026-12-02T23:07:18Z). v1.6 is not approved; v1.5 remains authoritative; the Professor's consolidation continues under v1.5.
> 1. V4-1 to V4-8 and the three verification-3 residues: a fifth narrow correction is [authorised, checks first, with one fresh verifier; everything it rejects or leaves open comes to me / not authorised; they are carried to the approval decision as open issues].
> 2. The class duty: the Professor's provisional coding at the window settlement [satisfies / does not satisfy] "reviewer classification obligations".
> 3. Synchronisation preparation [follows the fifth round / follows my approval decision / proceeds now on the present text, marked unverified].
> This decision does not approve, synchronise or activate v1.6.
