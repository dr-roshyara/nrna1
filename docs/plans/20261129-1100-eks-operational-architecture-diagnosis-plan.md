# EKS operational architecture and functionability diagnosis: plan (EKS-103)

| Field | Value |
|---|---|
| **Status** | **CANDIDATE: awaiting the Principal's review** |
| **Story** | `docs/knowledgeos/backlog/EKS-103-eks-operational-architecture-functionability-diagnosis.md` |
| **Risk tier** | read-only investigation and documents → R0 |
| **Baseline** | HEAD at commit of this plan |

Engineering briefing: skipped — not a product change (a read-only EKS diagnosis)

## 1. Senior DDD Architect review of the Principal analysis

**Agreement:**
- **The thesis is right and is already evidenced.** "Operational integration, not capability, is the gap" matches EKS-76's measured root cause ("none is connected to the moment an agent decides") and R0191's "implemented is not operating".
- **The role / capability / executor separation is sound.** It also avoids tying EKS to Claude, which is the product-independence requirement.
- **"Vertical slice, not a tool"** corrects my earlier Step 1. A cited-decision pack nobody receives would repeat the LCOM4 pattern.
- **Eight failure classes along the chain** is the right grain for measurement.
- **No platform building** fits the freeze and R-37/R-38.

**Disagreements and corrections (stated first):**

| # | Point | Position |
|---|---|---|
| D-1 | **"The six roles"** | **The repository defines four role skills**: `role-governance-engineer`, `role-implementation-engineer`, `role-lead-ddd-architect`, `role-verification-auditor` (`.claude/skills/`). It also has three reviewer agents (`kos-lane-reviewer`, `kos-theory-reviewer`, `kos-verification-auditor`). "Knowledge" and "Communication" appear in the research (R0098: Governance Communication, "a coordination capability, not authority") but **not as operating role definitions**. The audit uses the roles **as defined**, and lists the two others as documented-only |
| D-2 | **A capability registry** | Canonical discovery first. A **capability architecture already exists in KnowledgeOS** (ADR-AIP-04 discovery; KOS-AIP04-* proposals), and **R-42** limits the Platform Registry to AI-platform assets, explicitly not project-side artefacts. Any registry idea must be checked against both before it is proposed (ES-005.4: extend, never copy). The illustrative YAML is treated as a hypothesis, not a design input |
| D-3 | **Measuring through EKS-100** | EKS-100 is mid-cohort with approved columns (E-12 already covers received / needed / mechanism / queried / traceable / manual / impact). Adding the eight failure classes would **change an approved observation mid-cohort** (the CL-5 / CR-5 lesson). **Proposal:** the vertical slice carries **its own** observation record of the eight classes; EKS-100 stays as approved. Any EKS-100 amendment is a separate Principal act |
| D-4 | **"Delivery to the reviewer"** | In PublicDigit the reviewer is a **subagent commissioned by the product session** (EKS-102 §2.1). Delivery therefore runs through the **review commission text** (L1), or a hook, or the workflow engine. Each has a cost: the first needs no binding change; the others are binding changes needing approval. The slice design must compare them; it must not assume a mechanism |
| D-5 | **"Lane difference"** | Much is already measured: the KnowledgeOS lane uses the workflow engine and grants (144); the product lane uses plans, decision rows and review (EKS-76: workflow engine 0 product executions). The diagnosis **adds only** what is missing: **why** each lane operates the way it does (activation, ownership, delivery), not counts again |

## 2. Questions the diagnosis answers (the Principal's seven, made testable)

| # | Question | Evidence |
|---|---|---|
| 1 | How are EKS capabilities actually activated in PublicDigit development? | instructions (CLAUDE.md, A′), hooks (`.claude/settings.json`), npm scripts, commissions; EKS-76/102 counts |
| 2 | Why don't the roles operate as functional participants? | each role skill graded against the 11 operational elements (activation … authority) |
| 3 | Where is the gap: definition / capability / runtime / context / invocation / delivery / feedback? | a capability × chain-stage matrix; each cell existence / run / frequency / delivered / consumed / outcome (R0191 grading) |
| 4 | Research lane vs product lane | activation and delivery paths per lane; who owns each stage |
| 5 | Minimal operational architecture | the smallest set of elements (task context, applicability, capability contract, evidence/delivery, observation) that existing pieces cannot already provide, after canonical discovery (D-2) |
| 6 | First vertical slice | "Decision evidence delivered to the independent review": full chain, delivery options (D-4), RED tests, its own eight-class observation (D-3) |
| 7 | Measurable path to usefulness | slice success criteria, then the gate for generalising to other capabilities (test presence, LCOM4 after D-S3-4) |

## 3. Method (read-only)
- **Read:** role skills and agents; CLAUDE.md files; `.claude/settings.json` hooks; npm scripts; the KnowledgeOS capability-architecture documents (AIP-04); R-42; the workflow engine (`.claude/scripts/workflow-state.php`, read only); recent PublicDigit review commissions (in plans and reviews); EKS-76, 100, 101 and 102 evidence.
- **Measure:** for each capability, whether and how often it was invoked in product work since activation, using `briefing.jsonl`, the observation streams, plan lines and git. **Transcripts are used only if the Principal approves (Q-2), under the EKS-102 boundaries.**
- **No execution** of any EKS mechanism beyond read-only CLI probes with scratch outputs.

## 4. Deliverables
1. **Diagnosis report:** `docs/eks/architecture/brainstorming/…-eks-operational-architecture-diagnosis.md`. It contains:
   - the role audit (4 defined roles plus 2 documented-only) against the 11 operational elements;
   - the capability chain inventory (each EKS capability graded per chain stage, with the 8 failure classes);
   - the lane comparison;
   - the minimal operational architecture (proposal);
   - the vertical-slice 1 design (trigger, input, capability contract, output, delivery options, consumer, feedback, failure handling, its own observation, RED test list);
   - risks and open questions. [V]/[I]/[H]/[P]/[R] labels throughout.
2. **Independent read-only review**, recorded verbatim.
3. Story, CONTEXT and session log updates; a commit per step; **stop** at the Principal.

## 5. Task checklist (after approval)
- [ ] T-1 Role audit.
- [ ] T-2 Capability chain inventory.
- [ ] T-3 Lane comparison.
- [ ] T-4 Canonical discovery for a capability contract or registry (AIP-04, R-42) and the minimal operational architecture.
- [ ] T-5 Vertical-slice 1 design.
- [ ] T-6 Report; commit.
- [ ] T-7 Independent review; record it; commit; stop.

## 6. Risks
| Risk | Mitigation |
|---|---|
| Becoming another research round | every finding must end in a chain stage and a slice consequence; no new theory |
| Proposing a registry or platform by enthusiasm | D-2 canonical discovery; R-37 evidence; the slice proves need first |
| Changing EKS-100 mid-cohort | D-3 |
| Reviewing PublicDigit's architecture | out of scope; PublicDigit is the environment only |

## 7. Open questions (Principal)
- **Q-1:** approve the plan with disagreements D-1 … D-5?
- **Q-2:** approve read-only transcript use (EKS-102 boundaries) to measure role and capability activation?
- **Q-3:** order relative to the open EKS-101 items (LV fixes; P-1 … P-6). Proposed: EKS-103 now; EKS-101 decisions in parallel (they touch different files).

## Traceability
- EKS-103.
- The Principal's analysis of 2026-11-29.
- EKS-76, EKS-100, EKS-101, EKS-102.
- `20261129-1000-eks-usefulness-for-publicdigit-analysis.md`.
- R0098, R0186–R0191.
- ADR-AIP-04 discovery; R-42.
