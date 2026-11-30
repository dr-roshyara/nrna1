# EKS-112 — Product context map: apply the four unambiguous contexts, with a completeness check

- **Raised:** 2026-11-30.
- **Source:** EKS improvement B readiness note `docs/eks/architecture/brainstorming/20261130-1900-eks-improvement-b-context-map-readiness.md`; Principal direction (B-1, B-3, Q-2, Q-5, Q-6 proposed).
- **Decision basis:** EKS-102 proposal `20261128-1500-pks-context-map-correction-proposal.md`, rev 3.1 §2 (accepted as a decision basis; not applied).
- **Class:** knowledge-registry correction plus a product architecture fitness test. Risk tier **R2** (classifier). Plan: `docs/plans/20261130-2000-eks-112-context-map-four-contexts-plan.md`.
- **Status:** **RECLASSIFIED → [PBDIGIT-434](../../publicdigit/backlog/PBDIGIT-434-context-map-four-contexts-and-completeness-test.md)** (Principal, 2026-11-30). Kept as a traceability record. Nothing was implemented under this id.
- **Reclassification (EKS/PKS boundary assessment, accepted; verdict "COMPLIANT WITH BOUNDED CORRECTIONS"):**
  - Every artefact this story changes is product knowledge (PKS) or a product test:
    - the map: `docs/knowledge` is a PKS location named by R-101;
    - the four entries;
    - `OWNERS`;
    - the completeness test;
    - Election's PENDING entry.
  - EKS only **consumes** the map, supplied by the product's npm script (`briefing_cli.py:11–12`).
  - The work therefore belongs to the PublicDigit backlog.
  - **The technical design is unchanged:** the plan below is reused by PBDIGIT-434.
  - **EKS-100's observation records stay where they are.** They are evidence about EKS, not product knowledge; no relocation.
  - **The EKS-side remainder** (guide 04 no longer enumerates product folders) was done with this reclassification.
- *Superseded status:* PLAN AWAITING PRINCIPAL APPROVAL (decisions proposed).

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
