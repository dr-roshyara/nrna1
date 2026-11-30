# EKS-112 — Product context map: apply the four unambiguous contexts, with a completeness check

- **Raised:** 2026-11-30.
- **Source:** EKS improvement B readiness note `docs/eks/architecture/brainstorming/20261130-1900-eks-improvement-b-context-map-readiness.md`; Principal direction (B-1, B-3, Q-2, Q-5, Q-6 proposed).
- **Decision basis:** EKS-102 proposal `20261128-1500-pks-context-map-correction-proposal.md`, rev 3.1 §2 (accepted as a decision basis; not applied).
- **Class:** knowledge-registry correction plus a product architecture fitness test. Risk tier **R2** (classifier). Plan: `docs/plans/20261130-2000-eks-112-context-map-four-contexts-plan.md`.
- **Status:** **PLAN AWAITING PRINCIPAL APPROVAL.** The Principal decisions are recorded as *proposed* until confirmed. Nothing is implemented.

## Business need
EKS resolves every task path through the product context map (`docs/knowledge/schema/bounded-contexts.yaml`). Four ratified contexts are missing from it, so work there is mis-scoped: `UNRESOLVED_PATH` instead of the real context.
- **What this fixes: routing.** Work in these contexts resolves to its real key.
- **What it does not fix: knowledge.** A routed Organisation path still ends `MISSING_PACKAGE` until a package exists.

## Scope
1. Four entries in the existing schema, as specified in proposal §2.1. Schema header corrected.
2. Four OWNERS rows, "(to assign)", the file's existing practice.
3. A completeness check (tests first): every `app/Contexts/*` folder is mapped, or listed as a recorded pending exception that cites its open decision.
4. Guide 04 updated (the unmapped list at l.100).
5. A method change point in EKS-100's observation record.

## Non-goals
- Election and Voting (ARB §3.7).
- Geography's governance status (Q-3). It is already mapped and is left as is.
- `app/Domain/*` coverage (Q-8).
- Knowledge packages.
- Briefing code (the parser supports the format unchanged).
- A second registry; a schema-format change.
- Hooks, settings, PublicDigit production code.
- Push, merge.
