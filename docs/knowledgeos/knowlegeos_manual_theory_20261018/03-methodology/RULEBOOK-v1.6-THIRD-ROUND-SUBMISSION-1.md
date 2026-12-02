# Rulebook v1.6: third correction round, first submission

| Field | Value |
|---|---|
| Authority | The Principal's decision 2026-12-02T22:19:11Z and its addendum, §1: the **first submission**, after the corrections and their independent verification. This package **does not approve** v1.6, does not authorise X-4 or X-5, synchronisation or activation. **v1.5 remains authoritative**; the Professor continues S0651 under v1.5 |
| The §10 coding test | **pending.** It runs on the S0651 consolidation's findings, which do not exist yet; it is the second submission |
| Prepared by | the Governance Engineer, who recommends; the Principal decides |
| Verified state | the corrections at `2e5189244`; the verifier read `e1de37007`, which differs only in the session log [V: `git diff --stat`]. Nothing it verified has been changed since (check U9) |

## 1. What was delivered

| Item | File | State |
|---|---|---|
| Decision recorded verbatim, with GE clarifications | `PRINCIPAL-DECISION-RECORD-RULES-20261018.md` from L2463 | done |
| Checks written first | `checks/check_rulebook_v16_correction3.py` N1–N21, committed RED (18 of 21) in `a2966d863`, which holds only the decision record and the checks [V: `git show --stat`] | 21/21 pass |
| Corrections | draft, matrix, amendments, records (`RULEBOOK-v1.6-CORRECTION-REPORT-3.md`) | done |
| Closure matrix, each claim with its check | `RULEBOOK-v1.6-CORRECTION-3-CLOSURE-MATRIX.md` | "corrected, pending verification"; the GE closes nothing |
| One fresh independent verification | `RULEBOOK-v1.6-VERIFICATION-3.md`, sha256 `1b6fc006a9498e2a02bf51e9678d96900564290e4b7f72357f074958b3ab5a6d` (recorded at receipt) | done; no second verifier for this round |

## 2. The verifier's verdicts

| Finding | Verdict | Does the named check test the exact claim? |
|---|---|---|
| NEW-3 | resolved | N2 exact for the text |
| NEW-4 | **resolved in part** (owners named, four not the right ones: V3-6) | N3 **weaker**: it tests that an owner is named, not that it is right |
| NEW-5 | resolved | N4 adequate |
| NEW-6 | **resolved in part** (no failure path for a revised reason: V3-7) | N5 exact for the text |
| NEW-7 | **resolved in part** (process order incomplete: V3-1; duty recorded only once A7 applies: V3-9) | N6 **weaker** |
| NEW-8 | resolved | N7 exact |
| NEW-9 | resolved | N8 **weaker** (tests only that the old form is gone) |
| NEW-10 | resolved | N9 exact |
| NEW-11 | resolved (residue V3-4) | N10 exact |
| NEW-12 | resolved | N11 exact for the text |
| NEW-13 | **resolved in part** (per-window class has no source: V3-3) | N12 **weaker** |
| A6 basis | resolved | N13 exact |

Decision §§1–6 implemented; safeguards intact (v1.5 verbatim except the 18 declared lines; critical, F1–F4 and `REVIEWER-INSTRUCTIONS.md` unchanged; X-4 and X-5 untouched; earlier reports unchanged). **No critical or high finding.** The lesson of NEW-4 holds in part: four checks still test presence, not correctness. Under decision §4 a weaker check does not establish closure, so those four items are not closed.

## 3. New defects, all normal, with the GE's check

| ID | Finding (short) | GE check | GE position |
|---|---|---|---|
| V3-1 | First-detector order incomplete (planted-gap, own check, X-4, X-5, other unplaced) and partly wrong (consolidation verifiers come after the integration review; Part B also at consolidations); the field's agreement statistic undefined | [V] §6.5 places those verifiers at the stage-2 Parts; §12 runs Part B by every reviewer | agree; §10 text |
| V3-2 | The locus "in the claims, missing from the reconstruction" has no class; "missing from the reconstruction" ambiguous | [V] reading | agree; §10 text |
| V3-3 | Per-window class figures "use the raising reviewer's class", but no duty makes a reviewer give one | [V] `REVIEWER-INSTRUCTIONS.md` classifies by type only (theory defect, theory omission, source defect) | agree; §10 text and A7 |
| V3-4 | The new §6.4 item is followed by v1.5's line saying these duties are already in the reviewer instructions; its mark | [V] L185–L186 | agree; draft text |
| V3-5 | Open issues stale: §1 item 4 still proposes X-2 "running in form"; counts 157 and 11 are now 156 and 12; §1 item 2 does not say the revised §10 is untested | [V] | agree; **my own record, stale**. Left unchanged so as not to close a verifier's finding without your word |
| V3-6 | Four owners wrong: X-1 measures (not the GE alone); §7 access (the Principal grants); development agenda (the Professor too); status record (the GE keeps it, the Principal decides) | [V] §7 "the Principal's grant"; §10 measures | agree; matrix |
| V3-7 | A revised reason "verified as an edit" has no fitting judgement or failure path | [V] | agree; §6.5 text |
| V3-8 | Reconciliation: who runs it, what each coder sees, how the first coder re-codes, who commissions the second coder, which figure is the headline | [V] | agree; §10 text |
| V3-9 | The S0651 findings are raised under v1.5, so they will not record the detecting duty and carry no change logs: the test may again be unable to test detected by, Part B, the first detector, S and O | [I] follows from A7 not applying before synchronisation | agree; a test-design question |

## 4. Open for the Principal (addendum §2: everything open goes to the Principal; no second verifier; the GE closes nothing)

1. **The four partly resolved findings and V3-1 to V3-9.** None is critical or high. **Timing:** any §10 correction (V3-1, V3-2, V3-3, V3-8) must be made **before the S0651 consolidation's findings exist**; afterwards it would shape the test set (decision §2). The Professor is at the start of the S0651 span (25 sources to the gate), so there is time, but not unlimited time. **GE recommendation:** authorise a fourth, narrow correction for these items only, checks first, with the checks that were weaker (N3, N6, N8, N12) tightened to test the exact claim, and one fresh verifier. The alternative is to carry them as open issues into the coding test, which would test rules known to be incomplete.
2. **The power of the S0651 test (V3-9).** Choose: (a) declare detected by, Part B, the first detector and S/O untestable on this set, and test them later; or (b) give the coders the change logs for S and O, which means opening book records to them by your grant. **GE recommendation: (a)** for detected by, Part B and the first detector, since v1.5 findings cannot carry the duty; and (b) for S and O only if you want them tested now.
3. **V3-5:** authorise the GE to bring the open-issues record up to date (a record, not rule text).
4. **Unchanged:** A6 stays proposed and untested; NEW-1, NEW-2 and NEW-14 wait for the X-4 and X-5 approval lines; the accepted limitations stay limits.

## 5. Copy-ready decision text

> Principal decision on the third-round first submission (decision 2026-12-02T22:19:11Z). v1.6 is not approved; v1.5 remains authoritative; the Professor continues S0651 under v1.5.
> 1. NEW-4, NEW-6, NEW-7, NEW-13 (in part) and V3-1 to V3-9: a fourth narrow correction is [authorised / not authorised], checks first, with N3, N6, N8 and N12 tightened to test the exact claim, and one fresh independent verifier; everything it rejects or leaves open comes to me. All §10 corrections are made before the S0651 consolidation's findings exist.
> 2. The S0651 coding test: detected by, Part B and the first detector are [declared untestable on this set / tested]; S and O are [declared untestable / tested with the change logs, which I grant to the coders].
> 3. The GE brings the open-issues record up to date (V3-5).
> 4. A6 stays proposed; NEW-1, NEW-2 and NEW-14 wait for the X-4 and X-5 approval lines.
> This decision does not approve v1.6, authorise X-4 or X-5, authorise synchronisation or activate v1.6.
