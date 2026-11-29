# PBDIGIT-365: Frontend consumer requirements for Membership and Reference Geography (F0)

**Status:** **Request handed over, awaiting Session A / Principal** (2026-11-16). Not Done.
**Update 2026-11-29:** for the Membership screens this request is **superseded by PBDIGIT-431** (`docs/publicdigit/frontend/2026-11-29-frontend-requirements-minimum-capability.md`), written against D-351 … D-451. The Geography part is outside Session B's current scope (the minimum capability, D-423).
**Context:** frontend (consumer of Membership and Reference Geography) · **Kind:** consumer request (documentation only) · **Session:** B (frontend)
**Plan:** `docs/plans/20261116-1012-frontend-membership-geography-plan.md`, phase F0.

## Why
Session A's S2 Membership ledger (PBDIGIT-354) and the Reference Geography read model (G-5) have no route, Inertia page or read contract that a screen could use. The accepted frontend baseline says "No contract, no screen". F0 states what the planned screens need, so the contracts are designed for them.

## Deliverables (F0)
- [x] Consumer requirements: `docs/publicdigit/architecture/reviews/2026-11-16-frontend-consumer-requirements-membership-geography.md`
- [x] Handover: `.claude/20261116-session-b-to-session-a-frontend-consumer-requirements-handover.md`
- [x] Developer guide: `developer_guide/frontend/02_consumer_contract_integration.md` (+ index)
- [x] Plan filed under ES-004.2

## Open (blocks F2–F4; not Session B's to close)
- [ ] Session A proposes the read contracts and routes (M-S1, M-S2, M-S3, G-M2).
- [ ] The Principal accepts them, and answers Q-F1 … Q-F8 (requirements document §6).
- [ ] S3 (Governance authority) for any membership act; S4 (Organisation calendar) for scheduled resignations.

## Acceptance of this item
The Principal accepts the request (or amends it). Session A confirms it has received it. The item is Done only when the requested contracts are accepted, or explicitly declined.

## Progress
- 2026-11-16: F0 written and handed over (documentation only; no application code).

- 2026-11-16: **G-M2 answered by Session A.** PBDIGIT-369, contract approved as D-263 (search, history, detail with D-90 status, a place's publications), D-264 (G-Q1 A: `publicationsConcerning`), D-265 (Q-F6 A: all signed-in users). Implementation in progress; F4 starts when it is committed and handed over. Q-F6 is answered; Q-F7 (the date picker) is still open. The Membership needs (M-S1 … M-S3) are unanswered.
- 2026-11-16: **G-M2 consumed:** Session A committed `2ca91c381`; frontend F4 runs as PBDIGIT-370. F4.1–F4.4 are done (PBDIGIT-370 DONE, implementation). The G-M2 part of this request is fulfilled; the Membership part (M-S1 … M-S3) and Q-F7 remain open.

## Traceability
Frontend baseline §4/§5 · assessment 2026-11-16 · PBDIGIT-354 · PBDIGIT-355 · D-236 (Q-1 A) · D-239 · D-257 · K-5.
