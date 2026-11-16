# PBDIGIT-372: Softrew workflow: Invitation → Membership → Geographic committee → Member association (frontend)

**Status:** **Discovery DONE (2026-11-16); implementation BLOCKED** on Principal decisions S-1 … S-3 and Session A slices (S4, S3, I-4, admission). The capability is NOT built. · **Context:** frontend consumer of Identity, Membership, Organisation, Governance · **Session:** B

## Discovery (done)
- **Report:** `docs/publicdigit/architecture/reviews/2026-11-16-softrew-workflow-frontend-discovery.md` (data read-only; page read from code because the browser extension was not connected).
- **Findings:**
  - Softrew is empty: 0 members, invitations, committees and geo units; 2 member types (`general`, `active`, both priced offers); you are the owner.
  - Everything that works today is legacy, and conflicts with D-196 / D-2 / P-10 (invitation = member), D-80 (residence eligibility), D-144 / D-160.
  - Nothing in the new model is reachable.
- **Session A handover:** `.claude/20261116-session-b-to-session-a-address-committee-invitation-handover.md` §8.

## Decisions needed (Principal)
- **S-1:** run on legacy now (A) / wait for the new model (B) / **legacy apply → approve only, new model for the rest (C, recommended)**.
- **S-2:** where General / Active live in the new model (recommended: a Finance offer for fee and term; a Membership classification only if they carry rights).
- **S-3:** "associate member with committee" = unit placement and/or office (recommended: both, as separate acts).

## Principal decisions (2026-11-16)
"I accept the recommendations written in the document":
- **S-1 B:** wait for the new model; no legacy exception.
- **S-3 C:** placement and office appointment are separate acts.
- **S-2 open:** separate the concepts; Session A examines it in Membership discovery.

**Consequence:** no legacy screen is modernised or extended for Softrew. Readiness matrix: PBDIGIT-375.

## Next (after S-1)
- **If C:** modernise the legacy apply → approve screens test-first (an explicit legacy-model exception).
- **Otherwise:** wait for the S4 → S3 → I-4 / admission handovers.

## Traceability
PBDIGIT-365, 367, 368, 371 · D-2, D-79, D-80, D-114, D-142, D-144, D-149, D-160, D-196 · P-10, P-14.
