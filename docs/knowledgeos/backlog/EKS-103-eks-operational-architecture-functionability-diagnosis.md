# EKS-103 — EKS operational architecture and functionability diagnosis (read-only; nothing is built)

- **Raised:** 2026-11-29.
- **Source:** the Principal DDD Architect analysis "How to make EKS functionable" (2026-11-29). Its thesis: "EKS has knowledge, rules, roles and tools, but lacks a reliable operational path connecting them to the development activity where they are needed." It recommends commissioning "an evidence-based EKS Operational Architecture and Functionability Diagnosis".
- **Class:** investigation (read-only), with a vertical-slice **design** as an output. **Not** an implementation story.
- **Status:** **IN PROGRESS · COMMISSIONED** ("EKS Developer Commission — Operational Architecture and Functionability Diagnosis", 2026-11-29: investigation and proposal only; implementation authority NOT GRANTED). Transcripts are not used (not granted); the traces use recorded repository evidence and the EKS-102 findings. *Superseded:* PLANNED · PLAN AWAITING PRINCIPAL REVIEW (`docs/plans/20261129-1100-eks-operational-architecture-diagnosis-plan.md`).

## Purpose
Diagnose the **operational chain** of each EKS capability and role in PublicDigit development:

activation → applicability → context → execution → output → delivery → consumption → outcome → feedback.

From that, propose the **minimal operational architecture** and a **first vertical slice** ("Decision evidence delivered to the independent review") that proves the chain, not just a tool. PublicDigit is the proving environment only; **its architecture is not reviewed**.

## Builds on (not repeated)
- EKS-76: execution reality; root cause "none is connected to the moment an agent decides".
- EKS-102: the failure taxonomy; discovery subagents as the de facto channel.
- EKS-101: the LCOM4 chain as a diagnostic case.
- EKS-100: the observation.
- The analysis `20261129-1000-eks-usefulness-for-publicdigit-analysis.md`.
- The KnowledgeOS records R0098, R0186–R0191: the workflow engine, roles, and "implemented ≠ operating".
- Existing capability architecture: ADR-AIP-04 discovery (`docs/knowledgeos/architecture/KOS-AIP04-*`) and R-42 (registry scope).

## Non-goals
- No implementation, no registry, no new agent, MCP, API, service or database.
- No CLAUDE.md, hook, A′ or EKS-100 change.
- No review of PublicDigit's architecture.
- No L2 or L3 enforcement.

## Deliverables
1. Role operational audit.
2. Capability chain inventory.
3. Research lane vs product lane comparison.
4. Minimal operational architecture (proposal).
5. Vertical-slice 1 design with RED test list.
6. Independent review.
7. Stop at the Principal's decision.
