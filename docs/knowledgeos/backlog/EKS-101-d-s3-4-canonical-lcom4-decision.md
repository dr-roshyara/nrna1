# EKS-101 — D-S3-4: the canonical LCOM4 implementation decision (decision commission; no implementation)

- **Raised:** 2026-11-28.
- **Authority:** the Principal Review — EKS-100 (2026-11-28), Q-4: "I authorise a separate, narrowly scoped commission to resolve the canonical LCOM4 implementation decision. This is the one bounded exception to the EKS expansion freeze. The commission must not authorise EKS-84, EKS-86, implementation, methodology changes or unrelated EKS expansion."
- **Class:** architecture decision (SC-2; DEC-1 §11 "Duplicate implementations: investigate and consolidate").
- **Status:** **PROPOSAL DELIVERED; independent verification ACCEPT WITH CHANGES** (`20261129-0900-eks-101-independent-verification.md`; 3 MAJOR LV-1 … LV-3, text only; measurements reproduced exactly). Awaiting the Principal: authorise the LV fixes, then decide P-1 … P-6. *Superseded:* IN PROGRESS · APPROVED

## The gap, in the Principal's words
"I have implemented LCOM4, but it is not usable. The system does not provide the measurement."
- EKS-86 (delivering LCOM4 in the briefing) is blocked on this decision, and on EKS-84.
- EKS-74 (persistence and delivery of the computed value) is DEFERRED.

## Purpose
Produce the evidence and a decision proposal so that the Principal can decide:
1. which LCOM4 implementation, or which split of responsibilities, is canonical;
2. what the other implementations become (retained as evidence, test oracle or retired), **without migrating or retiring anything now**.

## Known facts (to be verified in the commission)
- **Contract:** KOS-LCOM4-CONTRACT-001 (PO/ARB decisions D-1 … D-4, 2026-08-16). Its conformance fixtures and pinned decisions are in `scripts/observations/examples/lcom4/` (`expected.json` plus fixtures).
- **Three implementations, with different roles:**
  - `scripts/observations/Lcom4Collector.php`: the PHP reference. A full AST parser (nikic/php-parser); PHPUnit conformance tests; used by the observation runtime.
  - `scripts/observations/lcom4_collector.py`: an **independent Python implementation from the contract**, with its own scanner and no AST. An evidence experiment of KOS-CONTRACT-NEUTRALITY-001 that "decides nothing".
  - `scripts/lib/EngineeringKnowledge/Capabilities/Cohesion/Domain/Lcom4.php`: a **pure graph algorithm** (components over given nodes and edges; no parsing).

## Non-goals
- No code change, migration, retirement or consolidation. No EKS-84, EKS-86 or EKS-74.
- No threshold decision.
- No methodology change.
- No CLAUDE.md, hook, npm-script or settings change.

## Deliverables (once the plan is approved)
1. A discovery report: roles, callers, tests, contract conformance of each implementation, and agreement on real code.
2. A decision proposal: options, a recommendation, and the exact decision text for the Principal.
3. An independent read-only review.
4. Recorded in the repository conventions; then stop at the Principal's decision.

## Acceptance
The Principal has the evidence and a decision text, and can decide D-S3-4 without further discovery.

## Outcome (2026-11-28/29)
- **Decision study and proposal:** `docs/eks/architecture/brainstorming/20261128-1900-eks-d-s3-4-canonical-lcom4-decision-proposal.md` (`878c36dc3`).
- **Independent verification:** ACCEPT WITH CHANGES.
  - LV-1: the authority comes from the conformance-method ruling, not OQ-4.
  - LV-2: the artifact-update grant already exists.
  - LV-3: "C target" means the design only; the engine language is still open.
  - LV-4 … LV-15: minor and nits.
- **Nothing implemented.**
