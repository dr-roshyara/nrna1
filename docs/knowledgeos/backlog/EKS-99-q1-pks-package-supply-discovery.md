# EKS-99 — Q1: PKS package-supply architecture discovery and decision proposal

- **Raised:** 2026-11-27.
- **Source:**
  - S2 contract v1 §4 Q1 ("Location: OPEN"), `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-pks-assessment-and-knowledge-package-contract-v1.md`;
  - the EKS-85 and EKS-97 reviews (refusals everywhere outside the non-authoritative Membership pilot);
  - "Principal DDD Architect Commission — Q1 PKS Package-Supply Architecture Discovery" (2026-11-27).
- **Class:** strategic architecture discovery (PKS supply for EKS).
- **Status:** **REVISION 2 DELIVERED (2026-11-28); fresh independent review pending.** Commission "Principal DDD Architect Commission — EKS-99 Q1 Narrow Revision": proposal revision only; no implementation, no promotion. *Superseded:* PROPOSAL DELIVERED; independent review: RETURN FOR REVISION (`20261127-2359-eks-99-q1-independent-review.md`; narrow revision, not new discovery). Awaiting the Principal's decision; **nothing ratified.** *Superseded:* IN PROGRESS: AUTHORISED 2026-11-27: **discovery and decision proposal only.** No implementation, no package promotion, no change to the briefing engine, the classifier, the bindings or the hook. No ratification. *Same decision:* EKS-97 ACCEPTED; EKS-98 DEFERRED.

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

## Outcome (2026-11-27)

**Proposal:** `docs/eks/architecture/brainstorming/20261127-2345-eks-q1-pks-package-supply-proposal.md` (`3d14ccce1`).

**Review: RETURN FOR REVISION.** 10 MAJOR, 5 MINOR, 1 NIT. No BLOCKER.

**Accepted in principle by the reviewer:**
- packages are not a source of authority;
- the EKP lifecycle and OWNERS are reused;
- the product supplies packages to a product-independent EKS;
- a deterministic validator;
- Membership is a separate commission.

**Revision conditions** (QF-1 … QF-9, QF-11):
- **QF-1 … QF-3:** PD-4's location analysis omitted the Constitution's own `portal/packages/` placement, overstated the portal's lint cost (M-7) and misread R-101 as a placement rule. *The author confirmed all three against the sources.*
- **QF-4:** PD-7 would refuse the pilot.
- **QF-5:** PD-6's freshness signal is imprecise (one 446 KB source), incomplete (`external_dependencies` changed) and has unspecified history edge cases.
- **QF-6:** PD-1's reasoning; the generated → derived transition after human review is missing.
- **QF-7:** supersession and revision drafts collide with the one-package-per-context engine, whose first malformed package refuses every request.
- **QF-8:** `approved` is self-declared, with no approval reference.
- **QF-9:** EKP vocabularies must be product inputs, not EKS constants.
- **QF-11:** the Membership re-scan must cover the full record (now D-439, including the Membership decisions D-438/D-439), and the performer must be named.

**EKS-86:** stays blocked on the **canonical LCOM4 decision** (D-S3-4), not on Q1. Q1 gates only EKS-86's use outside Membership. *The proposal's §12 overstated this* (QF-13).

**The author's disagreements with the review:** none. The findings are accepted as stated.

## Stop
After the proposal and the independent review are recorded. The Principal ratifies or rejects.
