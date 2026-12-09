# EKS-128 — Commission: records-only investigation of the engineering-path classifier on S-5 (2026-12-09)

| | |
|---|---|
| **Authority** | the Principal, 2026-12-09, in the EKS session: "record the review position and commission the classifier investigation". Decision: G-3 decision record §13. |
| **Status** | **COMMISSIONED, not started.** The investigator is to be designated by the Principal. |
| **Kind** | records-only. Read records and run read-only commands (`npm run engineering-path:classify`, `npm run engineering-path:rules-check`). |
| **Not authorised** | any change to code, configuration (including `pks/engineering-path/*.yaml`), plans, product decisions or Session A's work; deciding classifier ownership (D1, D20 stay open); any EKS design or implementation; push or deployment. |
| **Placement** | `docs/eks/evaluation/` under the narrow G-3 Q-7 interim ruling; does not resolve ADR:OQ-2. |
| **Architecture context** | `docs/eks/evaluation/20261209-1332-eks-128-architecture-review-position.md` |

## 1. Question

Has the engineering-path classifier, the only EKS capability in Session A's working loop, made a demonstrable contribution to PublicDigit engineering on S-5? The EKS value evaluation (G-3 §11; EKS-127) assessed only the briefing.

## 2. Scope: the plans that record a classifier tier

Plans under `docs/plans/` for S-5 (PBDIGIT-433) that record `engineering-path:classify` output:

- `20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md`
- `20261201-2042-s5-step3-4-organisation-number-holdings-plan.md`
- `20261202-0011-s5-step4-attestation-reads-prechecks-plan.md`
- `20261203-1217-s5-step5-attested-import-execution-plan.md`
- `20261208-0707-s5-steps6-8-guards-recovery-faults-plan.md`

With their independent reviews and the decisions that closed them. The investigator confirms this list is complete before starting, and records any addition or exclusion with a reason.

## 3. Record for every path the plans classified

1. The assigned tier.
2. The specific rule responsible, or the default R1.
3. Whether an exact or documented comparable calibration case exists among the 74 in `pks/engineering-path/risk_rules.yaml` (74/74 pass, verified 2026-12-09).
4. Whether an independent reviewer challenged or corrected the tier (cite the finding).
5. Whether the tier affected the required engineering process (plan requirements against the recorded process).
6. What contribution can actually be demonstrated (a traceable effect on an engineering decision or the process).

## 4. Yardstick: what counts as evidence

- **Calibration is coverage evidence, not proof of appropriateness.** Passing all 74 cases shows the rules conform to their authors' expected results, not that a tier fitted real work.
- A **default R1 with no relevant calibration case** is classified **weakly evidenced**, not incorrect.
- A **calibrated path** is not thereby an appropriately classified real-world path.
- **The investigator does not judge tiers on their own opinion.** Appropriateness is evidenced only by an independent reviewer's challenge or correction, or its absence on record.

## 5. Report

- Three conclusions, kept separate: **demonstrated contribution** · **no demonstrated contribution** · **inconclusive evidence**.
- Facts about the implementation, rule semantics and current usage may be listed as **inputs** to D1 and D20. They do not settle ownership.
- Strength of statements never exceeds the evidence.
- The report goes to the Principal; the investigator does not accept its own work. The Principal decides what follows.

## 6. Boundaries

Session A continues independently and is not consulted or interrupted. MEM-12 needs its own GO from the Principal. G-3 stays paused (§11); T4 stays a hypothesis (§12).

## 7. Amendment (2026-12-09): methodological safeguards and investigator

On the Principal Reviewer's assessment of EKS-128 (relayed by the Principal), applied before the investigator finalised. Sections 1–6 stand, except where this section tightens them.

- **S1 — Historical version integrity.** For each plan's classification point, the commit (or hash) of the classifier engine and of `pks/engineering-path/risk_rules.yaml` then in effect; the calibration cases that existed then; any change up to 2026-12-09. Coverage is judged against the historical set, not today's 74. If a historical version cannot be established, that plan's historical coverage is **unverified**.
- **S2 — Reviewer coverage, three states.** (a) the reviewer explicitly assessed the tier; (b) reviewed the plan without discussing the tier; (c) the record does not establish it. Only (a) is review evidence about the tier, and it is review acceptance, not proof of correctness. "No recorded challenge" is reported separately from "reviewed and accepted". This replaces the words "or its absence on record" in §4.
- **S3 — Causal attribution.** Each process effect is **direct**, **corroborating** (citing the competing source), **no traceable contribution** or **inconclusive**.
- **S4 — Command side effects.** The investigator verifies that the permitted commands leave the working tree unchanged (`git status --porcelain` before and after). If they do not, recorded outputs are used instead.
- **Terminology:** "the engineering-path classifier", not "an EKS capability" (ownership open under D1, D20).
- **Investigator (designated by the Principal, 2026-12-09):** an independent Claude subagent launched by the EKS session. It did not design the classifier, its rules or the yardstick, and started without the session's conversation. **Limits:** it applies criteria written by the EKS session; same model family; not an institutional reviewer.
