# EKS-80 — S2: PKS structure assessment, Knowledge Package contract v1, Membership pilot package (document only)

**Raised:** 2026-11-27 · **Source:** DEC-1 (approved; revisions 3.1/3.2) §8, §14 · **Class:** architecture validation (no code)
**Authorised by:** the Principal, 2026-11-27, accepting the Principal DDD Architect's recommendation: *"accept the S1 baseline, select Option A for EP-02 maintenance, and authorise S2 exactly within the commission"* ("I accept the recommendations written in the document").
**EP-02 maintenance decision for the pilot: Option A** (the EP-02 knowledge-impact item; no named PKS maintainer). This is a validation hypothesis, tested in S3.
**Status:** **DELIVERED, INCOMPLETE** 2026-11-27: all three deliverables written; acceptance criterion 3 needs the Principal's decision on proposed revisions R-a/R-b; pilot revision 2 not yet re-reviewed. **Not accepted** (acceptance is the Principal's)

## Recorded contract decisions and refinements (the Principal's S2 reply, adopting DeepSeek's analysis with three refinements)

*Recorded after drafting had started under the earlier S2 authorisation. The drafts already conformed; this is a sequencing deviation, stated openly.*

- **Effective primary input for v1 scope resolution:** supplied **context keys**, **paths** (resolved through `docs/knowledge/schema/bounded-contexts.yaml` `code_path`) or **decision / story references**.
  - The **task description is secondary**: carried and returned, never interpreted into authoritative scope.
  - Unresolved or contradictory scope **fails closed**, with candidates.
- **The L1 operating instruction is not changed in S2** (refinement 1). Requiring the primary input in `.claude/CLAUDE.md` belongs to a later authorised slice.
- **The Membership pilot package is a draft validation instance:** EKS-produced, explicitly non-authoritative, separate from the product's authoritative PKS.
- **Intended disposition after validation** (defined, **not executed** without authority):
  - **(a)** keep it in EKS brainstorming as evidence of the contract validation;
  - **(b)** if the Principal adopts the contract, the product creates its own authoritative package in the decided location (S2 report §4 Q1). The pilot is **not** promoted and is marked superseded;
  - **(c)** if the contract is rejected, the pilot is marked retired and kept as evidence.

  It is never moved into `pks/` or `docs/knowledge/portal/packages/` as is.
- **The inventory is discovered from evidence, not prescribed** (refinement 2).
- **S1 conclusion wording** (refinement 3) is adopted in the S2 report.

## Deliverables

1. S2.1: assessment of existing PKS structures against the 12 contract elements.
2. S2.2: Knowledge Package contract v1 (implementation-independent).
3. S2.3: Membership pilot package (a **draft validation instance**, not authoritative).

## Acceptance (S2 commission + DEC-1 §14)

- [x] all 12 elements assessed against actual structures, with evidence;
- [x] contract v1 coherent, minimal, sufficient for the briefing;
- [x] pilot package (reviewed: consistent with notes; notes resolved in revision 2, which is not re-reviewed) represents authoritative Membership knowledge without creating authority, limitations stated, reviewed for consistency;
- [ ] the ambiguity policy (confirmed) and the "critical" rule (**R-a/R-b proposed; Principal decision pending**) and the "critical" rule confirmed or revised, with reasons;
- [ ] the Principal can judge S3 readiness. **S2 acceptance is the Principal's**, not claimed here.

## Exclusions

Briefing implementation, S3, Python, CLI or classifier changes, registries, semantic search, CI, L2/L3, LCOM4, push/fetch, other products, S1 re-baselining.

## Deliverables (paths)

- Assessment + contract v1: `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-pks-assessment-and-knowledge-package-contract-v1.md`
- Membership pilot (draft validation instance, revision 2): `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`
