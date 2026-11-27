# Developer Guide — EKS Engineering Path

This area covers the **EKS engineering path**: the tooling that makes the PublicDigit engineering process (Operating Loop, EP-01/02/03) **checkable** for every change, by any contributor, human or AI.

- **Authority:** plan rev 2, `docs/eks/architecture/brainstorming/20261127-0924-eks-architecture-harness-mandatory-path-plan.md`, and its independent review (EKS-57).
- **Backlog:** `docs/knowledgeos/backlog/EKS-57…65`.
- **Code:** `scripts/knowledgeos/governance/engineering_path/` (Python, hexagonal).

> **Pilot status: ADVISORY.** Nothing here blocks work yet. Blocking is EKS-64, and it stays blocked until the trusted-approval channel (EKS-62) and the pilot evidence exist.

| # | Guide | Covers | Story |
|---|-------|--------|-------|
| 01 | [Principle registry](01_principle_registry.md) | The 97 architecture lessons mapped **once** to EKS controls. Control classes INV/GATE/HEUR/REV/NONE; coverage covered/planned/none; the validator; how to change a mapping. The hexagonal package layout used by every later step. | EKS-58 |
| 02 | [Risk tier and task classification](02_risk_tier_classification.md) | R0–R3 derived from changed paths by config rules (`data/risk_rules.yaml`); highest tier wins; glob semantics; the 8 task classes; `classify` command; how to change the rules (an R3 act). | EKS-59 |

**Reading order:** this index → 01 → the following steps in number order.
**Guide obligation:** each implementation step adds or updates one numbered guide here (Definition of Done).
