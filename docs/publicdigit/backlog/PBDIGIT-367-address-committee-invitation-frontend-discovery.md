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
P-0 (pause F1-1) · P-1 · P-2 · P-10 · P-12 · P-13 · P-14. See the assessment §5.

## Traceability
Principal priority 2026-11-16 · D-79, D-80, D-101, D-144, D-147, D-149, D-196 · PBDIGIT-365 (F0) · PBDIGIT-368.
