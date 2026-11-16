# PBDIGIT-367: Address → Committee → Invite a person as a member: frontend discovery and integration assessment

**Status:** **DONE (2026-11-16)** for the discovery deliverable only. **The capability itself is NOT built and NOT Done.** Its implementation is blocked; see below.
**Context:** frontend (consumer of Organisation, Governance, Identity, Membership, Reference Geography) · **Session:** B · **Kind:** discovery (documentation only)

## Deliverable (done)
- Assessment, user journey, missing contracts, decision register: `docs/publicdigit/architecture/reviews/2026-11-16-frontend-integration-assessment-address-committee-invitation.md`
- Handover to Session A: `.claude/20261116-session-b-to-session-a-address-committee-invitation-handover.md`
- Backend security findings: PBDIGIT-368 (OPEN; Session A)
- Guide: `developer_guide/frontend/02_consumer_contract_integration.md` §"Address, committee, invitation"

## Implementation stories (to be opened when their gates are met; none started)
| Step | Gate |
|---|---|
| A Address (person profile, address as supplied) | Organisation S4 contract; P-1, P-2 |
| B Committee (units, committees serving a unit) | Governance S3 and Organisation S4 contracts |
| C Invitation (claim, redemption, admission) | Identity I-4; Governance S3; Principal decision P-10 (REC-INV) |

## Open decisions (Principal)
P-1 · P-2 · P-12 · P-13 (P-0, P-10 and P-14 are decided; see below). See the assessment §5 and §7.

## Principal decisions (2026-11-16)
"I accept the recommendations written in the document":
- **P-0 A:** F1-1 paused;
- **P-10 A:** accepting an invitation is not admission;
- **P-14 A:** no new feature screens for these flows before their contracts.

P-1, P-2, P-12 and P-13 remain OPEN.

## Readiness re-check (2026-11-16, at `89190bfdb`)
All journey capabilities are **Blocked** (S4, S3, I-4, scheduling of G-M2). S2-6a has no frontend consumer. No implementation story opened (assessment §7).

## Readiness check 3 (2026-11-16, at `333dc509f`)
Address, units, committees, invitation and admission are still **blocked** (S4, S3, I-4). G-M2 is approved (D-263 … D-265) and its HTTP layer is in progress at Session A (uncommitted). It becomes the first frontend-ready capability once committed and handed over; the consumer checklist is in the handover §5. Assessment §8.

## Journey steps J0–J5 (Principal instruction 2026-11-16; labelled J to avoid a clash with the plan's F0 and F4)
| Step | Capability (owner) | Status at `79a81fd66` |
|---|---|---|
| J0 | readiness verification | **done** (this check) |
| J1 | person profile and address (Organisation) | **NOT IMPLEMENTED**; request in the handover §7 |
| J2 | units and individual placement (Organisation) | NOT IMPLEMENTED (S4) |
| J3 | committees (Governance) | NOT IMPLEMENTED (S3; stub only) |
| J4 | invitation (Identity) | PARTIALLY READY: use cases exist, no HTTP, production refuses (I-4) |
| J5 | admission (Membership and Governance) | PARTIALLY READY: use case exists, no caller or HTTP, authority unbound (S3) |

## Traceability
Principal priority 2026-11-16 · D-79, D-80, D-101, D-144, D-147, D-149, D-196 · PBDIGIT-365 (F0) · PBDIGIT-368.
