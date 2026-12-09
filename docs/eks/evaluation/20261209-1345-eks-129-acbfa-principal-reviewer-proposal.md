# EKS-129 — Principal Reviewer proposal: Architecture Conformance, Behaviour and Fitness Assessment (ACBFA-01) (input, not a record)

| | |
|---|---|
| **Status** | **PROPOSAL** by the Principal Reviewer (ChatGPT), saved by the Principal on 2026-12-09 13:45 as `20261209_1345_eks_evaluation.md` (untracked; sha256 `48bfe6e6d6c99f173a24dd6b3244b5dec2cb2c68f15cc439517f21be8746cb9b`). Renamed and given this header on the Principal's instruction. **Not a decision record.** |
| **Disposition** | Reviewed by the EKS session on 2026-12-09; the Principal commissioned **Phase 0 only**, in the narrowed form (G-3 decision record §14; commission `20261209-1404-eks-129-acbfa-phase0-commission.md`). The review's corrections apply: the §4 line "Classifier contribution has not yet been assessed" is superseded by EKS-128; R-101/R-102 form the approved EKS/PKS baseline; experiments 2, 4, 5 are not runnable now; Phase 1 must not do the harness plan's Phase 1A work without D19; the §4 EKS tests reuse T4 (G-3 §12). |
| **Body** | unchanged below the line, except one trailing HTML entity `&#x20;` removed from the last line. sha256 of the body: `8f73eee8edd91ac41f6e4dc90db59bcb05a154623798cb84c802212efc9160bf`. |

---

Your question identifies the next important step in the EKS and harness programme. I would go further: **we should stop evaluating EKS only through its reports and start evaluating the implemented architecture as an engineered system.**

We need to establish two things independently:

1. **Architecture conformance:** Has the architecture we defined actually been implemented?
2. **Architecture effectiveness:** Does the implemented architecture produce the outcomes we expected?

A system can pass the first test and fail the second. It can also appear to work while violating the architecture we agreed upon.

I recommend a formal **Architecture Conformance and Fitness Audit** across the six components.

# **1. Establish what we are testing**

We should first freeze the architecture baseline against which implementation will be assessed.

Our six components are:

**PKS**

Product truth, product decisions and product-specific knowledge

**EKS**

Reusable engineering knowledge, subject to demonstrated product independence

**KnowledgeOS**

Knowledge legitimacy, provenance, lifecycle and authority

**Central Engineering Harness**

Policy, integration and controlled execution

**AI agents — Claude / Codex**

Consume capabilities and perform engineering work

**Product Development**

Produces and evolves actual software products

This is our conceptual baseline, not a statement that all six components have already been implemented as designed.

For each component, we need to establish:

- Its defined responsibility.
- Its actual implementation.
- Its authoritative data and interfaces.
- Its dependencies on other components.
- Its actual behaviour.
- Its measurable contribution.

The harness plan revision 7.13 is proposed, not approved. Therefore, we must not use every proposed harness feature as an implementation compliance requirement. First identify the approved architecture and decisions; separately evaluate proposed capabilities as design hypotheses.

# **2. Two separate investigations**

## **A. Conformance audit — did we build what we defined?**

This is a technical and architectural investigation.

For every component and interface, compare the architecture definition with repository and runtime evidence.

| Audit dimension | Question                                                                          |
| --------------- | --------------------------------------------------------------------------------- |
| Responsibility  | Does the implemented component perform the responsibility assigned to it?         |
| Ownership       | Is knowledge or functionality owned by the correct component?                     |
| Boundaries      | Are component boundaries respected?                                               |
| Dependencies    | Does the implementation follow the defined dependency direction?                  |
| Contracts       | Are actual interfaces consistent with their specifications?                       |
| Authority       | Are decisions and knowledge consumed according to their authority?                |
| Feedback        | Do changes travel through the defined governance process?                         |
| Isolation       | Can components operate independently where required?                              |
| Traceability    | Can we trace an architectural rule to code, configuration and execution evidence? |

For example, consider EKS.

The intended distinction is:

- EKS tells us *how* to engineer.
- PKS tells us *what* is true about the product.

But the reported implementation shows that the EKS briefing package carries product decisions.

That is a potential architectural conformance problem, not simply a question of whether the briefing was useful.

We must investigate whether this is an isolated implementation error, an incorrect ownership boundary, or a more fundamental design problem.

## **B. Fitness audit — does the architecture work as expected?**

Passing conformance does not demonstrate value.

We need to test actual engineering scenarios and measure outcomes.

For example:

| Expected outcome                          | Evidence of success                                                                                    |
| ----------------------------------------- | ------------------------------------------------------------------------------------------------------ |
| AI selects relevant engineering knowledge | Relevant knowledge is selected for the task; irrelevant or conflicting material is identified          |
| PKS supplies product truth                | Agents use the correct product decisions and respect their authority                                   |
| EKS supplies reusable methods             | Engineering guidance transfers across independent products without carrying hidden product assumptions |
| KnowledgeOS protects legitimacy           | Provenance, authority and lifecycle can be verified                                                    |
| Harness controls execution                | Policies and constraints are actually enforced, not merely documented                                  |
| Product Development benefits              | Less rework, fewer missed requirements, better reviews or demonstrably improved delivery               |

We should measure actual outcomes against a baseline, not ask the component's author whether it works.

# **3. Use end-to-end experiments, not just document reviews**

This is probably the most important part.

I would establish five controlled experiments.

**Experiment 1 — Product truth**

PKS

Give Claude or Codex a product-specific task.

Test whether it:

- Retrieves the correct product decisions.
- Distinguishes approved decisions from proposals.
- Identifies missing or conflicting authority.
- Avoids inventing product requirements.

**Experiment 2 — Reusable engineering knowledge**

EKS

Give the agent the same engineering problem in two genuinely different products.

Test whether EKS:

- Supplies reusable engineering principles.
- Avoids leaking product-specific assumptions.
- Identifies when product context is necessary.
- Improves the engineering result compared with the baseline.

**Experiment 3 — Knowledge legitimacy**

KnowledgeOS

Introduce approved, proposed, obsolete and unverified knowledge.

Test whether the system distinguishes them correctly and preserves provenance and authority.

**Experiment 4 — Harness enforcement**

CEH

Test normal execution, missing dependencies, invalid configurations and attempts to bypass controls.

Test whether the harness actually enforces its policies and records evidence.

**Experiment 5 — Complete engineering journey**

All six

Start with a real product task and follow it through knowledge retrieval, engineering execution, independent review and feedback.

Establish whether each component contributes its intended responsibility and whether the complete system produces a better result.

For every experiment, use a baseline without the capability being evaluated and a treatment with it enabled. Keep the task, acceptance criteria and available product information equivalent.

Where possible, have an independent reviewer assess outputs without knowing which treatment produced them. This helps reduce confirmation bias.

# **4. Investigate EKS first — but do not assume the answer**

Your concern about EKS is justified by the evidence already reported.

We have several distinct observations:

| Observation                                            | What it tells us                                                                     |
| ------------------------------------------------------ | ------------------------------------------------------------------------------------ |
| EKS briefing suspended for Session A                   | The briefing has not demonstrated sufficient value in that workflow                  |
| Briefing package carries PKS product decisions         | Possible boundary and ownership mismatch                                             |
| Classifier is active                                   | An EKS-related engineering-path mechanism is operating                               |
| Classifier contribution has not yet been assessed      | We cannot conclude that EKS provides no value                                        |
| Static engineering instructions also reach agents      | EKS must demonstrate additional value beyond simply delivering existing instructions |
| Engineering findings feed PKS                          | The product-side feedback path is operating                                          |
| Reusable lessons returning to EKS are not demonstrated | The engineering knowledge feedback loop remains unproven                             |

The commissioned EKS-128 investigation addresses the classifier on S-5. That is a useful first investigation, but it is not a complete EKS architecture audit.

I would add four tests:

1. **Selection test:** Does EKS select more relevant engineering knowledge than an agent using the existing static instructions?
2. **Gap-detection test:** Does EKS identify missing engineering controls that the agent or independent reviewer would otherwise miss?
3. **Conflict-detection test:** Does EKS identify contradictory or obsolete engineering guidance?
4. **Transferability test:** Does EKS provide the same useful engineering method in a second independent product without importing the first product's assumptions?

If EKS cannot demonstrate additional value under these tests, we must consider whether its current responsibilities, implementation or even its proposed architecture need redesign.

That is a legitimate possible outcome of the audit.

# **5. Evidence must be stronger than documentation**

I would establish an evidence hierarchy:

| Level | Evidence                             | What it establishes                   |
| ----- | ------------------------------------ | ------------------------------------- |
| E0    | Architecture documentation           | Intended design                       |
| E1    | Source code and configuration        | Implemented structure                 |
| E2    | Interface and dependency inspection  | Actual boundaries and contracts       |
| E3    | Automated tests and execution traces | Actual behaviour                      |
| E4    | Controlled experiments               | Capability effectiveness              |
| E5    | Independent product outcomes         | Demonstrated engineering contribution |

A component should not be declared successful merely because its documentation describes the right responsibility.

For example, a rule saying that EKS knowledge must be product-independent is not evidence that the actual EKS knowledge is product-independent.

We need to inspect real knowledge items, their provenance, their usage and their effect.

# **6. The audit should produce one central deliverable**

I recommend a single evidence-based matrix, with one row per architectural requirement or invariant.

| Field                    | Description                                         |
| ------------------------ | --------------------------------------------------- |
| Architecture requirement | What was defined?                                   |
| Authority                | Which approved decision or proposal establishes it? |
| Component                | Which of the six components is responsible?         |
| Implementation location  | Where is it implemented?                            |
| Runtime evidence         | What demonstrates actual behaviour?                 |
| Expected outcome         | What should happen?                                 |
| Observed outcome         | What actually happens?                              |
| Conformance              | Pass / Partial / Fail / Unknown                     |
| Fitness                  | Demonstrated / Not demonstrated / Inconclusive      |
| Finding                  | Gap, deviation or success                           |
| Recommendation           | Retain, correct, redesign or investigate            |

Use these four classifications:

- **PASS:** implemented and verified against the applicable approved requirement.
- **PARTIAL:** some requirements are implemented, but material gaps remain.
- **FAIL:** implementation contradicts an applicable approved requirement.
- **UNKNOWN:** evidence is insufficient.

For proposed architecture, use a separate design-validation result. Do not label an unimplemented proposed feature a conformance failure.

# **7. Recommended sequence**

I would not commission six independent investigations immediately. Start with a controlled, cross-component assessment.

1. **Phase 0 — Establish the baseline**

   Collect approved decisions, architecture definitions, contracts and proposed design separately. Freeze the audit scope.
2. **Phase 1 — Repository and implementation mapping**

   Locate actual code, configuration, interfaces, knowledge stores, dependencies and execution paths for all six components.
3. **Phase 2 — Conformance assessment**

   Compare implementation with approved architecture. Record deviations and missing evidence.
4. **Phase 3 — Behaviour and fitness experiments**

   Test whether each component performs its intended responsibility and whether the combined system delivers the expected outcomes.
5. **Phase 4 — Independent Principal review**

   Decide which components are sound, which need correction, which need redesign and which lack sufficient evidence.

Each phase should produce a report before the next phase is authorised. The first two phases should be read-only and should not interrupt Session A.

## **My recommendation as Principal Reviewer**

I would name this programme:

**Architecture Conformance, Behaviour and Fitness Assessment (ACBFA-01).**

Its central research question should be:

> Does the implemented six-component engineering architecture conform to its approved architectural definitions, and does its actual behaviour demonstrably deliver the engineering outcomes for which it was designed?

I would make one further distinction: **do not start by asking whether EKS is useful. Start by asking whether the architecture's responsibilities are correctly defined, correctly implemented, correctly connected and independently verifiable.** Then measure EKS against its own expected outcomes.

That prevents us from protecting an existing design merely because we invested time in it.

The result could be that EKS is implemented incorrectly, that its architecture is inadequate, that it works but provides little additional value, or that its value has never been measured properly. Those are different findings and require different decisions.

**My proposed next step:** commission Phase 0 and Phase 1 as a read-only audit, with an independent reviewer. Do not change implementation until the evidence identifies the actual gaps.

This would give us something more valuable than another architecture description: a verifiable account of whether our engineering system is actually the system we intended to build.
