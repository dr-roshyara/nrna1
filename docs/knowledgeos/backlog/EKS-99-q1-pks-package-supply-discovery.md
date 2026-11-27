# EKS-99 — Q1: PKS package-supply architecture discovery and decision proposal

- **Raised:** 2026-11-27.
- **Source:**
  - S2 contract v1 §4 Q1 ("Location: OPEN"), `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-pks-assessment-and-knowledge-package-contract-v1.md`;
  - the EKS-85 and EKS-97 reviews (refusals everywhere outside the non-authoritative Membership pilot);
  - "Principal DDD Architect Commission — Q1 PKS Package-Supply Architecture Discovery" (2026-11-27).
- **Class:** strategic architecture discovery (PKS supply for EKS).
- **Status:** **IN PROGRESS: AUTHORISED** 2026-11-27: **discovery and decision proposal only.** No implementation, no package promotion, no change to the briefing engine, the classifier, the bindings or the hook. No ratification. *Same decision:* EKS-97 ACCEPTED; EKS-98 DEFERRED.

## Purpose
EKS can consume **authoritative, traceable, maintained and sufficiently fresh** knowledge for bounded-context work. Today it can only consume one non-authoritative pilot, named by hand. This story produces the evidence and an ADR-level proposal for the Principal to ratify or reject.

## Deliverables (the commission's §5)
1. A discovery report.
2. An option analysis.
3. A proposed supply architecture.
4. A proposed governance model.
5. An ADR-level decision proposal, with proposed decisions, rejected options and open questions.
6. A Membership transition proposal.
7. A risk register.
8. An independent read-only review, with its findings recorded by severity and disposition.

## Constraints
- Reuse first; no parallel authority or registry without justification.
- Hexagonal boundaries preserved.
- Fail closed.
- Evidence, inference, recommendation and proposed decision kept separate.
- Open questions preserved.
- The Membership pilot is not authoritative.
- No push.

## Method notes
- **No code is written,** so test-first does not apply, and there is no developer guide: no implementation step happens. The proposal states how each future implementation slice would be test-first.
- **Methodology freeze:** this is not a protocol refinement. PublicDigit implementation exposed a genuine deficiency: the briefings are refused or non-authoritative outside the pilot.
- **Relation to the LCOM4 gap:** EKS-86 needs a governed package supply in which to deliver the measurement. Q1 is upstream of it.

## Stop
After the proposal and the independent review are recorded. The Principal ratifies or rejects.
