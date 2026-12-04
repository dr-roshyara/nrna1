# A6 decision brief: the high/normal severity boundary (for the Principal)

| Field | Value |
|---|---|
| Status | **The Governance Engineer's brief**, prepared 2026-12-04 at the Principal Reviewer's request for "the current A6 wording or the relevant excerpt from `REVIEWER-INSTRUCTIONS.md`". It **decides nothing**. A6 is open with the Principal; severity follows `REVIEWER-INSTRUCTIONS.md` as it stands (decision 2026-12-03T12:20:59Z). The v1.7 agenda (`5b009323d`) puts A6 first, so that v1.7's reviewer text is written once |
| Out of scope | the critical grade, its conditions F1–F4 and the critical stop: A6 does not touch them, and this brief proposes nothing about them |
| Check | `03-methodology/checks/check_a6_decision_brief.py` (B1–B4), committed before this brief (`01d6f4ac0`): A6 and the definitions quoted verbatim; every figure tied to its source |

**Labels.** **[V]** from the records · **[I]** interpretation · **[U]** not established.

## 1. The severity definitions in force (`REVIEWER-INSTRUCTIONS.md`, "Severity:", verbatim)

The critical bullet (F1–F4, the critical stop) is left out here; it is unchanged by A6. The other two:

- **high:** a material omission, a contradiction, a wrong concept status or an unsupported generalisation. It is resolved before the topic is finalised;
- **normal:** a local issue. It goes to the next consolidation turn.

## 2. A6 as proposed (`RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md` §A6, verbatim)

It would be added under **Severity**, after the three definitions, which stay as they are. The first draft of A6 was rejected on 2026-12-02T21:33:47Z (it narrowed the critical grade against F3, defaulted to the lower grade, and tied severity to settlement outcomes); this is the redraft.

> **Between high and normal.**
> - A finding is **high** when, left unsettled, it would leave in the book one of the things the definition of high names: a material omission, a contradiction, a wrong concept status, or an unsupported generalisation. A qualifier or label dropped from a claim whose scope it restricts leaves an unsupported generalisation, so it is high.
> - A finding is **normal** when it is a local issue: settling it changes no claim's verdict, scope, status or home anywhere the text is used. Examples: a qualifier missing at a restatement whose claim carries it; a wrong anchor; a record, a tag or wording alone.
> - **Where both seem to fit,** the reviewer gives the reason for each and states the one it chooses. There is no default to either grade. The integration review confirms or corrects the grade, with its reason.
> - **Coding:** the reviewer who raises the finding codes its severity. Where severity enters a reported figure, a second coder codes it blind, as Rulebook §10 sets out for every coded field.

## 3. Evidence

| Evidence | Rule | Items | Raw agreement | Kappa | High share (coder 1 / coder 2) |
|---|---|---|---|---|---|
| S0651 coding test (`coding-test-s0651/RESULTS-REPORT.md`) | **with A6** | 135 | 122/135 (90.4%) | 0.808 | 61 and 70 of 135 (45% / 52%) |
| Second correction round's validation (`RULEBOOK-v1.6-CODING-VALIDATION.md`) | without A6 | 50 | 48 of 50 (96%) | 0.48 | 3 / 1 of 50 (6% / 2%) |
| The span C194–C200, reviewers' grades (the settlements) | without A6 | 115 | — (one coder) | — | high 24, normal 91 (21%) |

1. **[V] Under A6 no coder used critical,** and after one reconciliation round 7 items stayed unresolved.
2. **[I] The rise in kappa (0.48 → 0.808) is weak evidence that A6 makes grading clearer.** Raw agreement was *lower* with A6 (90.4% against 96%). The low kappa without A6 comes largely from prevalence: with "normal" at 94–98%, kappa is depressed even at high agreement (the kappa paradox; the validation report says so: "kappa 0.48, because 'normal' dominates"). The two tests also used different items. So the evidence does not show that A6 raises agreement.
3. **[V] What A6 clearly does is shift grades toward high:** about half of the findings were high under A6, against 2–21% without it. Different item sets, so the size of the shift is not measured [I].
4. **[V] The 13 initial disagreements under A6 (`CODING-C1.tsv`, `CODING-C2.tsv`):** in 11, coder 2 graded high where coder 1 graded normal. By location:
   - **4 at restatements, consequence "fidelity only"** (items 15, 47, 50, 68): A6's own normal example ("a qualifier missing at a restatement whose claim carries it") covers them. [I] Coder 2 did not apply the example; a calibration difference, not a gap in the rule.
   - **5 in the reconstruction or coverage (.2) or the tail** (items 22, 46, 69, 105, 136): A6 does not name these places. [I] A gap in the rule.
   - **4 in claims** (items 45, 48, 79, 114): disagreement on whether the change altered a claim's scope or home.
5. **[V] C194** (the register's note): two findings sat on the boundary; 3 high as the instructions stand, 1 under the other reading.

## 4. What the choice changes in practice [I]

- A high finding "is resolved before the topic is finalised"; a normal one "goes to the next consolidation turn". In the span C194–C200 every finding was settled inside its window, whatever its grade. So in current practice severity mainly changes **reported figures** (high per 1,000 lines) and **what may wait**, not the work done.
- Adopting A6 would raise the reported high counts by a large factor. Figures before and after adoption would not be comparable without a note.

## 5. Options

- **A. Adopt A6 as drafted** in v1.7.
- **B. Adopt A6 with one clarifying line** for the places it does not name, derived from A6's own normal test, so it adds no new criterion. Candidate wording (the GE's, untested): "A finding in the reconstruction (.2), in the tail or in a record is normal unless settling it changes a claim's verdict, scope, status or home."
- **C. Do not adopt A6.** Keep the three definitions; for a boundary case the reviewer states the reason for each grade and its choice (A6's third bullet alone).

**The GE's recommendation [I]: B**, with the first v1.7 span reporting severity under the new rule beside the old figures. Option B closes the gap that 5 of the 13 disagreements show. The 4 restatement disagreements need calibration (the example applied), not new text. Two limits: the clarifying line is untested, and the evidence comes from one test of 135 items with two coders on different models.

**Copy-ready decision text (if B is chosen):**

> A6 is adopted for Rulebook v1.7 as drafted in `RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md` §A6, with one added line: "A finding in the reconstruction (.2), in the tail or in a record is normal unless settling it changes a claim's verdict, scope, status or home." The critical grade, F1–F4 and the critical stop are unchanged. Until v1.7 is activated, severity follows `REVIEWER-INSTRUCTIONS.md` as it stands. The first v1.7 span reports severity under v1.7 beside the v1.6 figures.
