# EKS-76 — EKS operational-gap investigation (what actually runs during real engineering work)

**Raised:** 2026-11-27 · **Source:** the Principal DDD Architect's redirection: *"continue the EKS operational-gap investigation, using EKS-75 as one documented finding, without fixing anything yet; the objective should be EKS functionality, not EKS activity"* · **Class:** investigation (read-only)
**Status:** **DONE** 2026-11-27 (report delivered; nothing fixed) · corrective actions await the Principal

## Scope

Execution evidence (39 session transcripts since 2026-11-01), agent experience, role activation, context delivery, guidance execution, feedback, and a gap register with corrective actions. It builds on, and does not repeat, the investigations of 13:50, 14:25 and 14:50.

## Acceptance

- [x] Execution reality measured from transcripts (executions and hook deliveries, not documents).
- [x] Gap register: evidence-backed only, with impact and priority (OG-1 … OG-8).
- [x] Corrective actions in sequence, with no new infrastructure; each needs its own go.
- [x] Nothing fixed; EKS-75's prior fix recorded as "found and corrected".

**Report:** `docs/eks/architecture/brainstorming/20261127-1610-eks-operational-gap-investigation.md`
**Key finding (OG-1):** the engineering path is not in the agent's operating instructions; there is no product invocation of the classifier outside the two pilots.
