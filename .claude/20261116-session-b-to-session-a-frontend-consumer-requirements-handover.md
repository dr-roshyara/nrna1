# Handover: Session B → Session A, frontend consumer requirements for Membership and Reference Geography (2026-11-16)

**From:** Session B (frontend only). **To:** Session A (backend). **Authorised by:** the Principal, F0 ("A — Approved", 2026-11-16).
**Status:** a consumer request. **It creates no authority, assigns no work and decides nothing about the backend design.** Session A proposes contracts; the Principal accepts them.

## What to read
`docs/publicdigit/architecture/reviews/2026-11-16-frontend-consumer-requirements-membership-geography.md` (PBDIGIT-365). Each line is labelled **[EXISTS] / [MISSING-HTTP] / [NEED] / [SESSION-A] / [PRINCIPAL]**.

## In one paragraph
The frontend can't build screens for the S2 Membership ledger or the G-5 read model's lookup, history and approval status, because no route, Inertia page or read contract exposes them (baseline: "No contract, no screen"). The document lists what three Membership screens and three Geography additions need:
- **Membership:** M-S1 "My membership" (self), M-S2 member record (recording authority), M-S3 member register (administrator);
- **Geography (G-M2):** search, publication history, D-90 status.

It quotes only codes that already exist (`ApplicationRefusal`, `RefusalReason`, `CoverageKnownAtRefusal`, `EndKind`, `MembershipAct`).

## Items that are Session A's, when the Principal schedules them
1. **M-S1:** a self-view read contract and GET route; POST routes for resign now, schedule and withdraw; a way to report "act available" that comes from authority, never from a frontend rule (Q-F1, Q-F2).
2. **M-S2:** a member-record read contract, including fact history (none is published today; Q-F3) and GET/POST routes; how form submissions get idempotency keys (Q-F5).
3. **M-S3:** a register read contract and route; how person names reach it, since names belong to Identity (Q-F4).
4. **G-M2:** GET routes over `lookup` and `publicationsSince`; a way for a place page to find the publication(s) whose `approvalStatus` it should show.

## Not requested
- **Exclusion and annulment as UI actions:** push only, D-257.
- **Any Reference Geography write UI:** P-1 to P-3 aren't settled.
- **Any change to legacy membership controllers.**
- **The valid-date picker:** the M1 routes already accept `?date=`, so it needs no backend work.

## Constraint noted
Your uncommitted S2-6a work was not read as a source and is untouched by Session B.
