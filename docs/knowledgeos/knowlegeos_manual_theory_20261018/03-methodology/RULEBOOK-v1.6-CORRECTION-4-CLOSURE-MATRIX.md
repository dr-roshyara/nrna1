# Rulebook v1.6: fourth correction round, closure matrix

| Field | Value |
|---|---|
| Authority | The Principal's decision 2026-12-02T23:07:18Z (Decision 1 with the GE's three-point addition). Addition (a): "a check that can test only consistency with cited rule text is reported as such; a claim is closed only when the verifier also confirms it, otherwise it is reported as unverified." |
| Source of the findings | `RULEBOOK-v1.6-VERIFICATION-3.md` (sha256 1b6fc006…), unchanged |
| Status words | **corrected, pending verification**: the GE has made the correction and its check passes; closure is for the one fresh verifier of this round; anything it rejects or leaves open goes to the Principal. The GE closes nothing |
| Checks | `checks/check_rulebook_v16_correction4.py` P1–P18, committed RED first (`6e5dc6289`, 14 failing) |
| Strength | **exact**: the claim is a property of the text the check reads (a phrase present or absent, a list complete, a file byte-identical). **consistent**: the text agrees with a rule line the GE's authority table cites; whether the table is right is for the verifier, so the claim stays **unverified** until the verifier confirms it. Neither kind shows that a rule works in use; the coding test and the verifier judge that |

## 1. Findings

| Finding | Verifier's position (short) | GE response | Status | Where | Check | Strength |
|---|---|---|---|---|---|---|
| NEW-4 | four owners not the right ones (see V3-6) | agree; the four corrected; every named owner a defined role | corrected, pending verification; **unverified** until the verifier confirms the table | matrix overlaps | P3, P15 | consistent |
| NEW-6 | a revised reason has no fitting judgement or failure path (see V3-7) | agree: the second verifier judges it *supported* or *not supported*; if not supported, to the Principal; never withdrawn; no further reason | corrected, pending verification | §6.5 control 2 | P4 | exact |
| NEW-7 | process order incomplete; duty recorded only once A7 applies (V3-1, V3-9) | agree: six stages placing all 13 detector values; findings without a recorded duty are reported unavailable, not inferred | corrected, pending verification; **the order's correctness is unverified** (P5 tests completeness, not rightness) | §10 detected by | P5, P6 | consistent |
| NEW-13 | per-window class has no source (see V3-3) | agree: the Professor codes the class of each confirmed finding at the window settlement (§6.5), in `SETTLEMENT.md`; where absent, the figure is unavailable | corrected, pending verification | §6.5 settlement; §10 class | P8, P14 | exact |
| V3-1 | first-detector order incomplete and partly wrong | agree: own check, planted-gap test, X-4, X-5 and other placed; consolidation verifiers after the integration review; Part B at the window and at each reader; "several codes" | corrected, pending verification; **the order's correctness is unverified** | §10 detected by, first detector | P5 | consistent |
| V3-2 | unpaired locus; "missing from the reconstruction" ambiguous | agree: the locus removed; "missing from both"; an item in the claims only is not a reconstruction miss | corrected, pending verification | §10 reconstruction-miss class | P7 | exact |
| V3-3 | per-window class has no duty | agree, as NEW-13 | corrected, pending verification | §6.5; §10 | P8, P14 | exact |
| V3-4 | the §6.4 item is followed by a line saying its duties are already in the reviewer instructions | agree: the item marked `(v1.6: RQ-07)`; a new line states the two marked items enter the reviewer instructions only at synchronisation (A7) | corrected, pending verification | §6.4 | P11 | exact |
| V3-5 | open issues stale | agree: counts 156 and 12; X-1 to X-3 decided; the revised §10 stated untested; §7 added | corrected, pending verification | `RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md` | P12 | exact |
| V3-6 | four owners wrong | agree: X-1 measures shared; §7 access the Principal granting; development agenda the Professor and the integration review; status record kept by the GE, the statuses decided by the Principal | corrected, pending verification; **unverified** until the verifier confirms the table | matrix rows N-47, N6-07, N6-09, N6-21, W7, X-1 | P3, P15 | consistent |
| V3-7 | revised reason: no judgement, no failure path | agree, as NEW-6 | corrected, pending verification | §6.5 control 2 | P4 | exact |
| V3-8 | reconciliation under-specified | agree: the GE commissions the second coder; each coder sees only its own disagreements; the first coder's codes stand where it is the integration review; the headline figure named | corrected, pending verification | §10 coded measurements | P9 | exact |
| V3-9 | S0651 findings will not record the duty and carry no change logs | agree: detected by, Part B and first detector untestable on the S0651 set; S and O only with change-log records the Principal grants; the frozen baseline | corrected, pending verification | open issues §7; §10 detected by | P13, P6, P2 | exact |

## 2. Weaker round-3 checks strengthened (Decision 1)

| Round-3 check | What it tested | Replaced by | Strength now |
|---|---|---|---|
| N3 | that every overlap item names an owner | P3: every named owner is a defined role, and the four corrected owners match the rule lines cited | consistent |
| N6 | presence of "by duty" and "parallel" | P5: every detector value placed in the order; P6: the unavailable rule | consistent (P5), exact (P6) |
| N8 | that one old mark form is gone | P10: every status mark in the draft is of a defined form (72 marks) | exact |
| N12 | presence of "provisional" | P8: a §6.5 duty gives the per-window class, §10 uses it, otherwise unavailable | exact |

## 3. Not corrected now

NEW-1, NEW-2 and NEW-14 wait for the X-4 and X-5 approval lines (P17 tests that X-4 and X-5 are unchanged). A6 stays proposed and untested.
