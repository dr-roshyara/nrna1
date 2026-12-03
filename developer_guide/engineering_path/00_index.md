# Developer Guide — EKS Engineering Path

This area covers the **EKS engineering path**: the tooling that makes the PublicDigit engineering process (Operating Loop, EP-01/02/03) **checkable** for every change, by any contributor, human or AI.

- **Authority:** plan rev 2, `docs/eks/architecture/brainstorming/20261127-0924-eks-architecture-harness-mandatory-path-plan.md`, and its independent review (EKS-57).
- **Backlog:** `docs/knowledgeos/backlog/EKS-57…65`.
- **Code:** `scripts/knowledgeos/governance/engineering_path/` (Python, hexagonal, **product-independent**).
- **PublicDigit's data (PKS-owned):** `pks/engineering-path/` (risk rules with calibration evidence, principle registry).

> **Pilot status: ADVISORY.** Nothing here blocks work yet. Blocking is EKS-64, and it stays blocked until the trusted-approval channel (EKS-62) and the pilot evidence exist.

| # | Guide | Covers | Story |
|---|-------|--------|-------|
| 01 | [Principle registry](01_principle_registry.md) | The 97 architecture lessons mapped **once** to EKS controls. Control classes INV/GATE/HEUR/REV/NONE; coverage covered/planned/none; the validator; how to change a mapping. The hexagonal package layout used by every later step. | EKS-58 |
| 02 | [Risk tier and task classification](02_risk_tier_classification.md) | R0–R3 derived from changed paths by product-supplied rules (`--rules`); highest tier wins; glob semantics; the 8 task classes; `classify` command; how to change the rules (an R3 act). | EKS-59 |
| 03 | [The EKS/PKS boundary and pilot corrections](03_product_boundary_and_pilot_corrections.md) | **EKS is product-independent; PublicDigit's rules, calibration and registry live in PKS** (`pks/engineering-path/`) and are passed with `--rules`/`--registry`. The `rules check` calibration command; truthful output; resolver tests; the rename-safe `--no-renames` example. | EKS-71 |
| 04 | [One-approval model and pilot calibration](04_one_approval_model_and_pilot_calibration.md) | **How a change runs through the path** (working practice after two pilots): one Principal approval with stop conditions; shorter R2/R3 guidance; the live frontend ballot at R2 (classification only); testing tips from the pilots. | EKS-72 |
| 05 | [The repository path boundary of `classify`](05_repository_path_boundary.md) | **The same file gets the same tier however its path is written**: absolute, aliased, `./`, `..` and deleted paths are made repository-relative in the adapter; paths outside the repository are refused (exit 1, no tier; fail closed). `--repo-root`. Domain and rules unchanged. **EKS-113: directory arguments are refused too** (they under-tiered silently: `app/Services/Voting` R1 vs R3); pass files. | EKS-75, EKS-113 |
| 06 | [The fix-effect model](06_fix_effect_model.md) | **Is an accepted EKS fix in effect in the checkouts that must carry it?** Effect (qualified witnesses), provenance (accepted content) and the Principal's carrier policy kept apart; identity provisioned and only read; declarations rejected, never repaired. S1–S3 only: no witness runs and no command yet. | EKS-122 |

**Reading order:** this index → 01 → the following steps in number order.
**Guide obligation:** each implementation step adds or updates one numbered guide here (Definition of Done).
