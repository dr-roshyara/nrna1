# PBDIGIT-462: Governance lists its three G-1b types and is admitted per accepted slice (K-7 on D-553)

**Status:** PROPOSED · prepared by Session A (PD-Implementation-Engineer) on 2026-12-14 at PDGE's request, from D-628 (1) and (2). Not authorised. Plan: `docs/plans/20261214-1415-pbdigit462-governance-published-language-listing-and-admission-plan.md`. **Carries one design question (Q-462-1) for PD-Architect and the Principal.**

| Field | Value |
|---|---|
| Origin | D-628 (1) (GA-1) and D-628 (2) (GA-2), from PD-Architect's conformance assessment `6567ccf91` |
| Owner when authorised | PD-Implementation-Engineer (Session A), as Governance's implementer |
| Business objective | The newsletter's audience part can ask Governance "who may take part" (K-7, G-1b) through the agreed shared list, while the editor's send check (K-5, G-1a) stays refused until it exists and is accepted |
| Q1 · Minimum-capability step (D-423) | Newsletter: a prerequisite of C-2's audience part (D-628 (3)) |
| Q2 · Authorising decision | D-628 (1), (2) rule that the item exists; **its Build Authorisation is still needed** |
| Q3 · Dependency it satisfies | L1 (listed) and L4 (admitted) for the K-7 types |
| Q4 · Evidence of completion | the three class names listed; Governance admitted **for exactly the K-7 types, on D-553**; every other Governance type still refused under L4; the developer guide (D-621) |

## Scope
- **The three G-1b types:** `App\Contexts\Governance\Application\Organisational\NewsletterParticipationRule`, `…\Organisational\PublishedLanguage\ParticipationRuleAnswer`, `…\Organisational\PublishedLanguage\ParticipationVerdict`.
- **Admission (D-628 (2)):** per accepted slice. K-7 on D-553 now; K-5 later on G-1a's acceptance (not in this item).
- **Finding behind Q-462-1:** today `GOVERNANCE_ADMISSION` is one nullable value, and L4 only tests for null. Setting it to `D-553` would admit **every** listed Governance type (e.g. `AuthorityAnswer`, `GovernanceDays`, the attestation types), wider than D-628 (2). Faithful per-slice admission needs L4 to work per type: a change to C-1a's accepted guard.

**Traceability:** D-553, D-628 (1), (2), (6); PD-Architect `6567ccf91` GA-1, GA-2, GA-5; C-1a guard (L1, L4); PBDIGIT-447 G-1b; PBDIGIT-450 (K-5's prerequisite).
