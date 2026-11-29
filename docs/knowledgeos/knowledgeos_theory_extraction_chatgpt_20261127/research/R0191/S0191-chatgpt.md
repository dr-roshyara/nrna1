# S0191 — Principal DDD Architect Source Study

## Source identity
- Source: `docs/knowledgeos/brainstorming/20260821-2108-how-to-integrate-current-eks-into-knowledgeos-kernel.md`
- SHA-256: `bb0616bfa8909a095648657dae65e32d1bd862ef978aa0b075eac748bf92df18`
- Verified against uploaded original: MATCH
- Length: 671 lines
- Disposition: ACCEPT AS RESEARCH DIRECTION; NOT ARCHITECTURAL RATIFICATION

## 1. Thesis
Do not extract the KnowledgeOS kernel from EKS alone. Independently reconstruct EKS, PKS, the AI Engineering Platform (AIP), and the proposed KnowledgeOS target, then perform an evidence-based convergence analysis to identify mechanisms, contracts and invariants genuinely common across systems.

The foundational question is: What is the actual relationship between the existing EKS runtime, AIP, PKS and the proposed KnowledgeOS kernel?

## 2. EKS reconstruction hypothesis
The source portrays EKS as an engineering knowledge and assurance ecosystem with three major architectural dimensions:
- Engineering Knowledge
- Observation Runtime
- Engineering Governance

It describes a feedback loop:
Engineering Activity -> Evidence/Observation -> Assessment/Recommendation -> Human Decision -> Engineering Outcome -> Effectiveness Evidence -> Knowledge -> Future Engineering Activity.

This is source-reported architecture, not independently verified current implementation.

## 3. ObservationRuntime and ChangeSet
The source's runtime pipeline:
ObservationTrigger -> ChangeSet -> ObservationRuntime -> Collectors -> Observations -> Recommendation Engine -> Presentation.

It proposes separating triggering/event detection from observation execution, with adapters or triggers such as Git, file-save, Claude Code and VS Code.

**Principal assessment:** This is the strongest candidate area in the source for investigation, especially the ChangeSet boundary. Candidate status is not acceptance into the kernel.

Questions requiring evidence:
- What exactly is ChangeSet: value object, command, event, execution context or request?
- What identity and lifecycle does it have?
- Is it immutable? How are duplicate requests handled?
- Does it represent source change, system state or observation request?
- What consistency/integrity constraints apply?
- Is the semantics genuinely shared by PKS?
- Is it domain, orchestration, or adapter mechanism?

Investigate semantics before designing a kernel contract.

## 4. Measurement is not recommendation
The source distinguishes Metric -> Observation -> Rule -> Recommendation.

Potential separation:
- Measurement/collection: domain-specific collectors.
- Observation: recorded result/fact, possible shared mechanism.
- Rule: must be semantically disambiguated; it may be deterministic predicate, policy, invariant, quality criterion, governance condition or heuristic.
- Recommendation: domain-specific interpretation or suggested action.
- Presentation: adapter/capability.

**Assessment:** Investigate this separation, but do not prematurely design a universal rule engine.

## 5. Recommendation, Decision, Outcome, Assessment and Evidence
The source proposes a conceptual chain and possible EKS/PKS specializations.

**Accepted as a research question, not universal lifecycle law.** Recommendation is not decision; decision is not outcome; outcome is not assessment; assessment is not necessarily effectiveness evidence. Domains may have multiple decisions, no recommendation stage, non-measurable outcomes, or different temporal and evidentiary relationships. Do not impose one universal process or aggregate lifecycle.

## 6. AI Engineering Platform
Named components in the source: Composition Root, Session Manager, Knowledge Manager, Workflow Engine, Verification Engine, Review Engine, Drafting Studio and Platform Registry.

**Boundary/topology UNKNOWN.** Do not assume AIP is inside the kernel, a bounded context, independent application, adapter, or implemented in these named components. Reconstruct actual implementation, dependencies and responsibility allocation.

Question: Does AIP orchestrate domain capabilities, consume common platform mechanisms, or implement some of those mechanisms?

## 7. Agent infrastructure and authoritative knowledge
Source hypothesis: agent infrastructure consumes knowledge; it does not own the authoritative knowledge model.

Refine this into an authority/ownership question, not a simplistic prohibition on knowledge in `.claude`. Determine where authority is declared, how conflicts are reconciled, lifecycle/versioning is owned, and whether agent infrastructure can alter authority independently.

## 8. PKS dependency
PKS must be independently reconstructed before kernel design. Do not assume capabilities or implementation based on proposed KnowledgeOS architecture or EKS terminology.

Reconstruct PKS knowledge model, domain boundaries, mechanisms, persistence, authority, lifecycle, verification/assessment, EKS relationship and KnowledgeOS relationship.

Key question: Which mechanisms and invariants are genuinely common between EKS and PKS, rather than merely sharing names?

## 9. Defer EP-01/DC-1
Principal recommendation: defer bounded-context and aggregate validation until convergence evidence is sufficient.

Recommended sequence:
1. Research governance and dependency controls.
2. EKS reconstruction.
3. PKS reconstruction.
4. AIP reconstruction.
5. Proposed KnowledgeOS target reconstruction.
6. Architectural convergence.
7. Kernel extraction research.
8. Candidate kernel architecture and alternatives.
9. EP-01/DC-1 bounded-context and aggregate validation.

This is a recommendation, not ratified decision.

## 10. Four research maps
A. EKS current state: distinguish documented, implemented, operational, partial, implicit, boundary candidate, unknown and proposed.
B. PKS current state: independent reconstruction.
C. KnowledgeOS target: proposals, decisions, hypotheses and unresolved constraints; not current implementation.
D. Convergence matrix: capability/mechanism, evidence in EKS and PKS, KOS target, semantic similarity, ownership, dependencies, invariants, variability, and candidate disposition.

A simple checkmark matrix is insufficient. Each conclusion must cite evidence and distinguish implementation status from architectural interpretation.

## 11. Three loops as hypotheses
Observation loop: Trigger -> ChangeSet -> Runtime -> Collector -> Recommendation -> Presentation.
Knowledge loop: Engineering Activity -> Observation -> Recommendation -> Decision -> Outcome -> Assessment -> Evidence -> Knowledge.
Governance loop: Proposal -> Activation Criterion -> Evidence -> Decision -> Architecture.

These may be separate bounded contexts, capabilities, processes or cross-cutting dimensions. Do not ratify boundaries from the diagrams alone.

## 12. Principal challenge
Do not turn the source's candidate list (Observation, Evidence, Governance, Lifecycle, Verification) into a premature kernel architecture. A kernel is not a collection of important nouns.

First discover mechanisms, invariants, contracts, responsibilities, ownership and variation. Only then decide whether they are modules, protocols, libraries, services, domain capabilities, adapters or bounded contexts.

## 13. Convergence matrix — research template
| Capability/mechanism | EKS evidence | PKS evidence | KOS target | Semantic similarity | Disposition |
|---|---|---|---|---|---|
| Identity | Evidence needed | Evidence needed | Proposal | UNKNOWN | Investigate |
| Knowledge | Evidence needed | Evidence needed | Proposal | UNKNOWN | Investigate |
| Evidence | Evidence needed | Evidence needed | Proposal | UNKNOWN | Investigate |
| Provenance | Evidence needed | Evidence needed | Proposal | UNKNOWN | Investigate |
| Authority | Evidence needed | Evidence needed | Proposal | UNKNOWN | Investigate |
| Lifecycle | Evidence needed | Evidence needed | Proposal | UNKNOWN | Investigate |
| Observation | Evidence needed | Evidence needed | Proposal | UNKNOWN | Investigate |
| ChangeSet | Evidence needed | Evidence needed | Proposal | UNKNOWN | Investigate |
| Verification | Evidence needed | Evidence needed | Proposal | UNKNOWN | Investigate |
| Recommendation | Evidence needed | Evidence needed | Proposal | UNKNOWN | Investigate |
| Decision | Evidence needed | Evidence needed | Proposal | UNKNOWN | Investigate |
| Outcome | Evidence needed | Evidence needed | Proposal | UNKNOWN | Investigate |
| Assessment | Evidence needed | Evidence needed | Proposal | UNKNOWN | Investigate |
| Session | Evidence needed | Evidence needed | Proposal | UNKNOWN | Investigate |
| Persistence | Evidence needed | Evidence needed | Proposal | UNKNOWN | Investigate |

## 14. Disposition
**ACCEPT AS RESEARCH DIRECTION.**

Accepted:
- EKS alone is insufficient for kernel extraction.
- Independently reconstruct EKS, PKS, AIP and KOS target.
- Convergence analysis must precede kernel design.
- ChangeSet and observation mechanisms warrant priority investigation.
- Measurement and recommendation must not be casually conflated.
- AIP topology is unresolved.
- PKS study is a critical dependency.
- Defer EP-01/DC-1 until evidence is sufficient.
- Preserve current-state, proposed-state, inference and unknown distinctions.

Not accepted/ratified:
- Any specific kernel module or BC topology.
- ChangeSet as a kernel primitive.
- Universal Rule Engine.
- Universal Recommendation -> Decision -> Outcome -> Assessment -> Evidence process.
- Any AIP topology.
- Any kernel freeze, implementation, migration or BC/aggregate ratification.

## 15. Research independence and evidence caveat
This study is a direct reading and architectural critique of S0191. It does not independently verify S0191's claims about EKS, PKS, AIP, adapters or runtime implementation. Those claims require separate repository/system reconstruction. No implementation or architecture authority is granted by this study.

## 16. Recommended next research assignment
**EKS + PKS + AIP + KnowledgeOS Architectural Convergence & Kernel Extraction Study**

Foundational question:
Given what EKS and PKS actually implement, and the actual relationship of AIP and the proposed KnowledgeOS architecture, what is the smallest stable, technology-neutral set of mechanisms/contracts that can support these systems without rewriting or absorbing their domain semantics?

Proceed only under research governance and commit-before-next controls.

#
