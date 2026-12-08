# **DDD Principal Architect Review: nrna1 vs. dgx-claude-plugins**

**Assessment perspective:** Domain-Driven Design, Enterprise Architecture, Engineering Governance and AI Engineering Systems.

**Assessment status:** Read-only analytical review. No repository changes or implementation authorisation.

## **1. Executive assessment**

The corrections materially improve the quality of the original comparison. More importantly, they expose a deeper architectural question:

**How should project-specific engineering governance and reusable AI engineering capabilities coexist without weakening each other?**

The two systems represent different strategies for solving this problem.

- **nrna1 follows a governance-first strategy:** establish project rules, architectural boundaries, engineering discipline and controls before allowing AI-assisted development to proceed.
- **dgx-claude-plugins follows a capability-first strategy:** develop reusable agents, skills, workflows and quality-control templates that can be adopted by different projects.

Neither strategy is inherently superior. Each optimises for a different set of risks.

From a DDD perspective, the most valuable opportunity is to understand their different bounded responsibilities and establish a clear contract between them.

My central recommendation is:

**nrna1 should learn how to package and reuse engineering capabilities from the plugin strategy. The plugin strategy should learn how to respect and enforce project-specific domain governance from nrna1.**

This is more valuable than simply transferring scripts, agents or hooks from one repository to another.

## **2. First, correct the architectural interpretation**

The corrections establish six important distinctions.

| Area                   | Correct interpretation                                                                                                                                            |
| ---------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| CI and attestation     | The plugin repository provides templates and playbooks for consuming repositories. Their presence does not establish operational execution.                       |
| Platform compatibility | GitLab-oriented workflows are not directly compatible with nrna1's GitHub environment. Azure DevOps support is limited to the identified CI detection capability. |
| Secret protection      | `permissions.deny` is a real but partial technical control. Shell-based access is not covered by that control.                                                    |
| Database protection    | nrna1 has runtime protection, but historical bypasses, unprotected `test --seed` and fail-open conditions must be documented.                                     |
| Hook governance        | The zero-new-hooks position needs to be traced to an authoritative decision record, including the subsequent exceptions.                                          |
| Agent restrictions     | The read-only designation cannot be generalised to every KnowledgeOS agent.                                                                                       |

There is an important distinction here between three states:

1. **Capability exists:** A script, template, agent or workflow has been implemented.
2. **Capability is available:** The consuming repository has adopted and configured it.
3. **Capability is operationally verified:** It has actually executed successfully under the intended conditions.

These states must not be conflated.

For example, the presence of a Gitleaks template in a plugin repository does not establish that nrna1 is protected by Gitleaks.

This distinction should become a fundamental principle of the engineering architecture.

## **3. The two underlying architectural philosophies**

Strategy A

**nrna1 — Governance-driven engineering**

# **Governance → Control → Execution → Verification**

The project establishes what is permitted, how work must be conducted and which rules cannot be violated.

- Project-specific engineering rules.
- Architectural and DDD governance.
- Runtime controls and safety restrictions.
- Persistent knowledge and decision continuity.
- Project-specific quality requirements.

Strategy B

**dgx-claude-plugins — Capability-driven engineering**

# **Capability → Workflow → Adoption → Verification**

Reusable engineering capabilities are developed centrally and adopted by consuming projects.

- Reusable AI agents and skills.
- Standardised development workflows.
- Reusable security and quality templates.
- Delivery automation and worktree isolation.
- Cross-project capability distribution.

### **3.1 The nrna1 philosophy**

The fundamental assumption is that AI-assisted development requires a controlled engineering environment.

The project cannot simply delegate implementation to an AI agent and rely on the final code review.

The agent must operate within an established environment that defines:

- What constitutes an architectural violation.
- Which project documents are authoritative.
- Which development actions are prohibited.
- How architectural decisions are made.
- How changes are planned and approved.
- How project knowledge survives session boundaries.

This is a governance-oriented approach.

Its main risk is that project-specific governance can become expensive to maintain, overly procedural or tightly coupled to one AI development environment.

### **3.2 The plugin philosophy**

The fundamental assumption is that many engineering activities are repeatable across projects.

For example:

- Reviewing code.
- Finding security vulnerabilities.
- Creating isolated worktrees.
- Preparing merge requests.
- Applying Definition of Done checks.
- Identifying technical debt.
- Running quality verification.

Instead of implementing these capabilities separately in every project, the plugin strategy packages them for reuse.

Its main risk is that a generic capability may not understand the consuming project's domain rules, architectural decisions or organisational approval requirements.

A generic reviewer might identify a technically valid implementation that nevertheless violates the project's domain model.

That is a particularly important risk in DDD-heavy systems.

## **4. What nrna1 should learn from the plugin strategy**

I identify five significant learning opportunities.

### **4.1 Capability modularisation**

nrna1 has accumulated many scripts, agents, skills, hooks and project-specific procedures.

The plugin repository demonstrates the value of treating engineering capabilities as independently packaged units.

For example, consider the following capabilities:

| Capability          | Possible architectural treatment                |
| ------------------- | ----------------------------------------------- |
| Security scanning   | Reusable security capability                    |
| Worktree management | Reusable development-isolation capability       |
| Code review         | Reusable review capability                      |
| Delivery workflow   | Reusable delivery capability                    |
| DDD governance      | Project-specific governance capability          |
| Database protection | Project-specific safety capability              |
| KnowledgeOS review  | Project-specific research governance capability |

The important lesson is not that everything should become a plugin.

It is that each capability should have a clearly defined responsibility, interface, dependencies and lifecycle.

This reduces accidental coupling.

### **4.2 Separation of reviewer and implementer**

The plugin repository has a useful separation:

**Reviewer → Findings → Fixer → Independent verification**

nrna1 has specialised read-only KnowledgeOS reviewers, but the comparison does not identify an equivalent dedicated product-code review and remediation workflow.

There is an opportunity to introduce a similar responsibility separation for product engineering.

For example:

1. An implementation agent completes a planned change.
2. An independent reviewer assesses the implementation against acceptance criteria.
3. A fixer addresses approved findings.
4. An independent verification step checks the corrections.
5. Human approval remains mandatory where required by project governance.

This separation reduces the risk of an agent approving its own implementation without meaningful independent challenge.

However, the plugin workflow should not automatically acquire authority to approve DDD decisions or alter ratified architecture.

### **4.3 Explicit delivery contracts**

The plugin repository's Definition of Done and attestation approach offers an important lesson.

nrna1 has extensive completion procedures, including development guides, session logs, context maintenance and completion reports.

The opportunity is to distinguish between:

- Evidence that development activities were performed.
- Evidence that acceptance criteria were satisfied.
- Evidence that quality gates executed.
- Evidence that architectural constraints were preserved.
- Evidence that the authorised human approved the result.

These are different forms of evidence.

A session completion report alone should not be treated as proof of software quality.

Likewise, an attestation template alone should not be treated as proof that the consuming repository executed the associated controls.

### **4.4 Capability versioning and distribution**

The marketplace approach offers a useful model for versioning reusable engineering capabilities.

A project should be able to identify:

- Which capability version it adopted.
- Which dependencies it requires.
- Which configuration it uses.
- Which platform it supports.
- Which validation was performed.
- Which local modifications exist.

This would help nrna1 avoid uncontrolled copies of old commands and scripts.

The current installation drift is an example of why capability provenance matters.

### **4.5 Lightweight context management**

The plugin repository's short orientation files offer a useful alternative to loading increasingly large context files.

nrna1 should consider separating:

- Authoritative decisions.
- Current project state.
- Historical session information.
- Repository navigation.
- Active engineering instructions.

The goal is not to discard accumulated knowledge.

It is to make the retrieval of relevant knowledge more selective and predictable.

**What nrna1 should take away:** modularity, independent review, explicit delivery evidence, capability versioning and lightweight context orientation.

## **5. What dgx-claude-plugins should learn from nrna1**

In my assessment, this direction is equally important, and potentially more fundamental.

The plugin strategy is good at packaging engineering activities. However, reusable activities require a reliable understanding of the environment in which they operate.

### **5.1 Project governance must be authoritative**

A generic plugin should not independently decide:

- Which architectural patterns a project must follow.
- Which bounded contexts are authoritative.
- Whether an aggregate boundary may be changed.
- Whether an ADR requires approval.
- Which business invariants must be preserved.
- Whether a database operation is permissible.
- Who has authority to approve a delivery.

These responsibilities belong to the consuming project's governance model.

The plugin should consume project-specific rules rather than invent its own.

For example, a generic code reviewer should receive an authoritative project architecture description and applicable acceptance criteria.

It should not replace them with generic coding preferences.

### **5.2 Runtime safety is different from delivery verification**

The plugin approach should learn from nrna1 that some operations must be prevented before they happen.

A database operation that destroys development data cannot necessarily be corrected by detecting it during CI.

A secret file that an agent reads through an unrestricted shell command cannot be protected by a later merge-request scan.

The control model should therefore distinguish:

| Control type | Objective                     | Example                        |
| ------------ | ----------------------------- | ------------------------------ |
| Preventive   | Prevent prohibited activity   | Path access restrictions       |
| Detective    | Identify violations           | Secret scanning                |
| Corrective   | Resolve identified violations | Credential rotation            |
| Assurance    | Demonstrate compliance        | Verified quality-gate evidence |

These categories should be applied throughout the engineering lifecycle.

An important qualification: nrna1's `permissions.deny` is preventive for the protected Read operation, but it does not prevent shell-based file access. Similarly, its database protection is stronger than instruction-only guidance, but its documented fail-open and bypass conditions limit the guarantee.

Neither framework should claim complete protection without testing the actual execution paths.

### **5.3 Domain knowledge must influence engineering automation**

This is where DDD becomes particularly important.

A reusable engineering agent operates in a technical environment, but the correctness of its work depends on the consuming project's business domain.

Consider a project with these domain concepts:

- Membership.
- Governance.
- Elections.
- Jurisdiction.
- Constitutional legitimacy.
- Adjudication.

A generic implementation agent may understand Laravel, PHP, testing and database design.

That does not mean it understands the project's membership authority, governance invariants or constitutional decision process.

The plugin architecture should therefore provide a mechanism to consume:

1. Domain vocabulary.
2. Bounded-context descriptions.
3. Authoritative business rules.
4. Architectural constraints.
5. Approved decisions.
6. Relevant acceptance criteria.

This is not a request to embed PublicDigit or another project's domain into the marketplace.

It is a request to make reusable capabilities context-aware through explicit project interfaces.

### **5.4 Human authority should be represented as a control boundary**

The plugin repository already recognises human approval as a hard stop in its delivery workflow.

nrna1 demonstrates a broader governance principle: approval authority depends on the type and risk of the decision.

For example, a human developer may approve a routine implementation, while a Principal may need to approve a higher-risk architectural change.

A generic plugin should support these project-defined authority levels rather than assuming that every approval is equivalent.

### **5.5 Platform compatibility must be explicit**

The plugin repository should not equate portability with the ability to detect multiple CI systems.

The comparison identifies a significant compatibility gap:

- nrna1 uses GitHub.
- git-secure is GitLab-oriented and uses `glab`.
- Azure DevOps appears in the identified app-harness CI detection.
- The existence of CI detection does not establish complete Azure DevOps delivery support.

The reusable capability should therefore separate its core engineering logic from platform-specific integration.

For example:

- Generic task orchestration.
- Generic review instructions.
- GitHub-specific delivery adapter.
- GitLab-specific delivery adapter.
- Azure DevOps-specific delivery adapter.

The adapter should be considered supported only after its complete workflow has been validated.

**What the plugin repository should take away:** project governance contracts, domain awareness, preventive controls, explicit authority boundaries and genuine platform abstraction.

## **6. The DDD interpretation: Define the boundaries before integration**

I would not recommend merging the two repositories or making nrna1 dependent directly on the plugin repository's internal implementation.

Instead, I would define separate bounded responsibilities.

## **Proposed conceptual architecture**

**Project Governance Context**

## **nrna1**

Domain rules · Architecture · Approval authority · Project safety · Knowledge

Explicit capability contract

Project rules, permissions, acceptance criteria, platform requirements and verification expectations

**Reusable Engineering Capability Context**

## **dgx-claude-plugins**

Agents · Skills · Review workflows · Security templates · Delivery automation

Platform-specific integration adapters

**GitHub**

nrna1 platform

**GitLab**

glab workflows

**Azure DevOps**

Adapter to validate

This is a conceptual target, not a description of currently implemented integration.

### **6.1 Bounded-context responsibilities**

I would define the responsibilities as follows.

| Context                | Responsibility                              | Authority                                   |
| ---------------------- | ------------------------------------------- | ------------------------------------------- |
| Engineering Governance | Project-specific rules and decisions        | Consuming project                           |
| Knowledge Management   | Authoritative project knowledge and context | Consuming project                           |
| Engineering Capability | Generic AI engineering workflows            | Plugin repository                           |
| Delivery Orchestration | Task execution and workflow coordination    | Capability framework, within project policy |
| Platform Integration   | Git and CI/CD platform-specific operations  | Platform adapter                            |
| Quality Assurance      | Evidence collection and verification        | Project-defined quality policy              |

These are proposed conceptual boundaries, not claims that the repositories already implement these contexts.

### **6.2 The most important DDD principle: The plugin must not own the project's domain**

This is a critical distinction.

Suppose a reusable agent performs a code review.

It needs to understand two categories of information:

**Generic engineering knowledge**

- Clean Code.
- Testing principles.
- Security practices.
- Dependency management.
- Code-review methodology.

**Project-specific knowledge**

- Domain invariants.
- Aggregate boundaries.
- Approved architecture.
- Business vocabulary.
- Security restrictions.
- Acceptance criteria.

The plugin owns the first category.

The consuming project owns the second.

The plugin should access project knowledge through an explicit contract.

This resembles an Open Host Service and Published Language relationship in DDD: the project provides a documented interface through which external capabilities can understand the information they need.

An Anti-Corruption Layer can also be useful when adapting a generic plugin workflow to a project's specific terminology or approval model.

The objective is to prevent generic engineering assumptions from contaminating the project's domain model.

### **6.3 Avoid a shared kernel that becomes a dependency trap**

A shared kernel may appear attractive because both repositories use Claude agents, skills and workflows.

However, I would be cautious.

If every project-specific governance rule becomes part of the shared plugin framework, the marketplace will become increasingly difficult to maintain.

If every generic engineering capability is copied into each project, duplication and version drift will increase.

The better design is:

- Shared generic capabilities.
- Project-owned governance.
- Explicit integration contracts.
- Platform-specific adapters.
- Independent versioning and validation.

## **7. A particularly important lesson: Reliability is part of governance**

The corrections concerning database protection reveal a deeper issue.

A governance rule is only as strong as its actual enforcement path.

The three documented database-protection caveats must be incorporated into the assessment:

| Issue                                                                     | Architectural implication                                         |
| ------------------------------------------------------------------------- | ----------------------------------------------------------------- |
| Before EKS-104, the database safety check allowed every real call through | Historical implementation did not provide the intended protection |
| `test --seed` remains unprotected under EKS-106                           | Coverage is incomplete                                            |
| Entry-script failure or hook timeout does not block                       | The enforcement path can fail open                                |

This means nrna1 should distinguish between:

- Intended protection.
- Implemented protection.
- Tested protection.
- Verified protection under failure conditions.

The same applies to the plugin repository.

A template is not an active security control. A CI workflow is not an executed quality gate merely because it exists in a template directory.

### **Proposed control assurance model**

## **Control maturity lifecycle**

1. **Specified**

   The rule and intended behaviour are documented.
2. **Implemented**

   The corresponding technical mechanism exists.
3. **Adopted**

   The consuming repository has configured the mechanism.
4. **Executed**

   The control has actually run.
5. **Verified**

   Evidence demonstrates that it works, including relevant failure scenarios.

This lifecycle could become a shared architectural standard across both strategies.

It would also make future architecture reviews more evidence-based.

## **8. Hook governance: A decision-provenance problem**

The correction about zero new hooks is especially important from an enterprise governance perspective.

The phrase was taken from auto-mode environment text, not from an established governing decision record.

Subsequently:

- `session-write-guard.py` was added on 28 November.
- The EKS briefing reminder was added as an EKS-77 exception.

We therefore cannot confidently conclude that an absolute prohibition exists.

There are at least three possible interpretations:

1. Zero new hooks was a temporary direction that was subsequently superseded.
2. New hooks are permitted through explicitly approved exceptions.
3. The additions occurred without a formally updated governing decision.

These interpretations have different governance consequences.

My recommendation is to establish the authoritative decision before defining future implementation constraints.

The governing record should specify:

- Whether new hooks are prohibited, restricted or permitted.
- Who can authorise an exception.
- What evidence is required.
- Whether existing hooks are subject to review.
- Whether hook failures must fail open or fail closed.
- How changes to enforcement are recorded.

This is not simply a tooling question.

It is an engineering governance decision.

## **9. What each strategy can learn: Summary**

| Learning dimension | nrna1 should learn                             | Plugins should learn                                |
| ------------------ | ---------------------------------------------- | --------------------------------------------------- |
| Architecture       | Modular capability boundaries                  | Domain-governed integration                         |
| Governance         | Reusable governance packaging                  | Project authority and decision provenance           |
| AI agents          | Independent review/fixer separation            | Project-specific domain context                     |
| Security           | Reusable security capabilities                 | Runtime preventive enforcement                      |
| Quality            | Standardised evidence and attestation patterns | Verified adoption rather than template availability |
| Knowledge          | Lightweight orientation                        | Authoritative knowledge management                  |
| Delivery           | Reusable workflows                             | Project-specific approval lifecycle                 |
| Distribution       | Versioned capability packaging                 | Platform-independent core with validated adapters   |
| Reliability        | Capability-level validation                    | Failure-mode and bypass testing                     |

The most important insight is that the learning should be reciprocal.

If nrna1 merely imports the plugins, it risks losing project-specific governance.

If the plugin repository merely imports nrna1's governance scripts, it risks becoming project-specific and losing its reusable nature.

The objective is not convergence into one framework.

It is complementary evolution.

## **10. My recommended strategic development sequence**

I would not begin with integration. I would begin by improving the conceptual and operational maturity of both strategies.

The following sequence is my recommendation.

### **Priority 1 — Security assurance (nrna1)**

Highest priority

Investigate the two `.env.back*` files that remain in HEAD and public `origin/main`.

The investigation should establish:

1. What sensitive information they contained.
2. Whether credentials were valid or exposed.
3. Whether credential rotation is required.
4. Whether repository history needs remediation.
5. Whether other sensitive files have similar exposure.

This is a real security exposure requiring assessment, not merely a tooling enhancement.

### **Priority 2 — Establish authoritative governance**

Resolve the actual status of the zero-new-hooks position.

Document the relationship between the original position, EKS-77 and the subsequent session-write guard.

Also document the actual enforcement limitations of the database safety controls.

### **Priority 3 — Define the reusable capability contract**

Before connecting the plugin marketplace to nrna1, define:

- Capability responsibilities.
- Required project context.
- Permission boundaries.
- Approval requirements.
- Supported platform interfaces.
- Verification evidence.

This prevents architectural coupling.

### **Priority 4 — Improve capability portability**

Separate generic engineering logic from GitHub, GitLab and Azure DevOps integrations.

Do not declare a platform supported until its complete workflow has been tested.

### **Priority 5 — Introduce independent product-code review**

Evaluate the reviewer/fixer model against nrna1's existing development governance.

Keep architectural approval authority with the project's designated decision-makers.

### **Priority 6 — Improve context efficiency**

Evaluate the lightweight orientation model without compromising authoritative project knowledge.

This should be an architectural improvement, not simply a reduction in the size of context files.

## **11. Evidence limitations and review confidence**

The original comparison was a survey, not a complete implementation audit.

That distinction should remain explicit.

| Assessment area      | Evidence available                               | Further verification                   |
| -------------------- | ------------------------------------------------ | -------------------------------------- |
| Repository structure | Surveyed                                         | Full inventory if needed               |
| Agent configuration  | Frontmatter and selected files                   | Read all agent bodies                  |
| Skills               | Selected inspection                              | Full skill review                      |
| CI capabilities      | Manifest and selected configuration              | Inspect and execute relevant workflows |
| Security scanning    | Template and configuration observations          | Execute in consuming repository        |
| Database protection  | README and documented caveats                    | Test all execution paths               |
| Secret exposure      | Current working-tree and Git references reported | Inspect history and assess credentials |
| Local installation   | Marketplace and legacy command observations      | Verify complete installation state     |

Accordingly, the appropriate language is:

- The comparison **indicates**.
- The evidence **suggests**.
- The repository **provides a template for**.
- The consuming repository **has adopted**, where verified.
- The control **has been demonstrated**, where execution evidence exists.

We should avoid claiming that a control is operational merely because its implementation or template exists.

## **12. Final Principal Architect judgement**

I see an opportunity here that goes beyond these two repositories.

The two strategies represent two essential dimensions of a mature AI engineering organisation:

**Governance of intelligence and reuse of intelligence.**

nrna1 is attempting to ensure that AI works within a controlled, domain-aware engineering environment.

The plugin repository is attempting to make engineering intelligence reusable, distributable and repeatable.

A mature engineering platform needs both.

I would express the architectural principle as follows:

## **Proposed architectural principle**

**Reusable capabilities must operate within project-authoritative governance boundaries.**

1. Projects own their domain, architecture and approval authority.
2. Shared capabilities own reusable engineering methods and automation.
3. Integration occurs through explicit, versioned contracts.
4. Security and quality controls require evidence of actual execution.
5. No reusable capability may silently override project governance.

### **What I would ultimately like both strategies to achieve**

| nrna1's future direction         | Plugin repository's future direction |
| -------------------------------- | ------------------------------------ |
| Less duplicated tooling          | Greater domain awareness             |
| Better capability modularisation | Stronger governance integration      |
| Independent code-review agents   | Stronger runtime safety              |
| More efficient context retrieval | Verifiable capability adoption       |
| Explicit security assurance      | Explicit project authority           |

### **One final DDD observation**

There is a useful distinction between *engineering process* and *engineering policy*.

A plugin can provide the process for conducting a code review.

But the project determines what constitutes an acceptable architectural change.

A plugin can provide the mechanism for preparing a merge request.

But the project determines who is authorised to approve it.

A plugin can provide a security-scanning template.

But the project must establish which security requirements are mandatory and demonstrate that they are being met.

This separation is the key to preserving both reuse and governance.

**My final recommendation:** Keep the two architectures separate, learn from each other's strongest characteristics, and establish an explicit integration contract as a future architectural proposal. Do not merge implementations prematurely.

The current comparison can be closed as a read-only assessment. The security investigation should be the first follow-up, with the other three opportunities retained as proposals.

The Stop message about `CONTEXT.md` is a non-blocking synchronisation reminder. It does not change this assessment or authorise a context update.

**One question I would leave open for the next architecture discussion:**

Should the long-term objective be a reusable AI engineering platform in which every consuming project supplies its own authoritative governance contract, while the shared platform provides the execution capabilities?

I believe that is the most promising architectural direction, but it deserves a separate design decision rather than being assumed as an implementation mandate.