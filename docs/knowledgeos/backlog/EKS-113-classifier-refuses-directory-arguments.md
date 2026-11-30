# EKS-113 — The risk classifier refuses directory arguments instead of under-tiering them (RC-A)

- **Raised:** 2026-11-30.
- **Source:** EKS operational effectiveness review (`docs/eks/evaluation/20261130-eks-operational-effectiveness-review.md`, RC-A, CONFIRMED). The EKS session reproduced it.
- **Principal:** the audit was accepted as the basis for a bounded repair phase. RC-A comes first; story and plan only.
- **Class:** EKS implementation, Python, TDD. Risk tier **R1** (classifier). Plan: `docs/plans/20261130-2100-eks-113-classifier-directory-arguments-plan.md`.
- **Status:** **APPROVED (Principal, 2026-11-30): option A; retrospective authorised (read-only, historical rules where reconstructable). **FINAL STATUS: ACCEPTED BY THE PRINCIPAL AND CLOSED (2026-11-30); retrospective accepted.** IMPLEMENTED (RED `b0575f719`, GREEN `8aef98b0a`, guide `98eef7c24`); **review ACCEPT; retrospective: no missing approval; awaiting Principal acceptance.** Follow-up: EKS-114 (backlog).

## Problem (evidence)
- `npm run engineering-path:classify` matches each argument as a literal path. A **directory** argument therefore misses every rule written for the files inside it (`app/Services/Voting/**`, `app/Contexts/*/Domain/**`) and falls to the catch-all `app/**` (R1), **with no warning**. Reproduced 2026-11-30:

  | Argument | Tier |
  |---|---|
  | `app/Services/Voting` | **R1** |
  | `app/Services/Voting/X.php` | **R3** (vote anonymity; Principal approval) |
  | `app/Contexts/Membership/Domain` | **R1** |
  | `app/Contexts/Membership/Domain/X.php` | **R2** |

- **Consequence:** an R3 change, which needs the Principal's approval, can be presented as routine. Known occurrence: the EKS-108 Track B output classified directories and stated "Membership paths come out R1". The GB-5 plan had to correct this (plan l.266).
- **Same defect class as EKS-75** (absolute paths fell to the default tier). EKS-75's principle applies: *refuse, never guess*.

## Business need
The risk tier is EKS's one demonstrably consumed capability, and it guards the Principal's approval boundary (R3). It must never understate risk silently.

## Scope
The `classify` command refuses a path that names a directory, so no tier is derived from it. The refusal tells the caller to name the files. Tests first. A developer guide. A separately defined read-only retrospective assessment.

## Non-goals
- No change to the rules or calibration data in `pks/` (product data).
- No change to the domain matching semantics.
- No change to the briefing.
- No other audit finding (RC-B … RC-I).

## Recorded for the Principal (from the commission; not decided here)
- **Evidence limits of the audit:** the auditor is the same model family that built EKS; the real sessions are n = 1; the pilot's percentages are exploratory. The audit is **strong evidence for the technical defects**, and **weak evidence for general effectiveness**.
- **Open: channel 2.** Do EKS-sourced CLAUDE.md instruction texts (the EKS-77 risk tier, the EKS-85 briefing step) count as EKS delivery for EKS-100 measurement? The audit reads DEC-1 §10 as yes. **Not changed silently; needs an explicit Principal decision.**
- **Architecture qualification:** the accepted architecture within DEC-1's scope is not shown to be deficient. Other boundaries (ADR-C4; code metrics, BG-2) and the draft baseline documents remain unresolved and are not treated as settled.
