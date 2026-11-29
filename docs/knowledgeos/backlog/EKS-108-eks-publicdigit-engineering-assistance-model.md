# EKS-108 — The EKS–PublicDigit engineering assistance model and its first pilot (DESIGN ONLY)

- **Raised:** 2026-11-29.
- **Source:** the Principal's analysis "EKS should become an Engineering Knowledge and Architecture Guidance System" (2026-11-29). In its words: "design the EKS–PublicDigit engineering assistance model and its first pilot, before commissioning any implementation".
- **Class:** architecture design (documents only). R0 by the classifier. Plan: `docs/plans/20261129-2359-eks-publicdigit-engineering-assistance-model-plan.md`.
- **Status:** **PLAN AWAITING PRINCIPAL APPROVAL.** Nothing is designed or built yet.

## Business need
EKS should help PublicDigit engineers implement under PublicDigit's own architectural authority, answering five questions before and during implementation:
1. what are we building;
2. where does it belong;
3. which accepted rules and decisions apply;
4. how should it be implemented and verified;
5. what evidence shows it is correct.

EKS guides, constrains, reviews and verifies. It never invents or changes PublicDigit's architecture.

## Boundary (from the Principal's analysis)
| Owner | Owns |
|---|---|
| PublicDigit (the Principal / Product Owner) | the domain, business rules, product decisions, product architecture, scope and exceptions |
| EKS | engineering practice, architectural guidance, verification, and the engineering learning loop |
| PublicDigit engineer (agent) | the authorised implementation, tests, reporting, and raising architecture questions |

## Non-goals
- no implementation and no new EKS capability built;
- no new protocol (the methodology freeze);
- no change to EKS-100's cohort or observation;
- no review of PublicDigit's architecture;
- no reopening of EKS-104.

## Deliverables (after plan approval)
1. The assistance model: roles, the knowledge sources and their authority status, and the per-phase interaction (intake → … → knowledge capture), with governance proportional to risk.
2. A canonical-discovery map: which parts exist (briefing, the Membership package draft, EKS-99 Q1, the Slice 1 design, the classifier, A′ plan lines), and which parts are missing.
3. The design of the first pilot: one bounded Membership task; the brief contents; the delivery channel; the review; what is measured; how EKS-100 is kept clean.
4. Principal decisions required.
5. An independent review, recorded verbatim. Then stop.
