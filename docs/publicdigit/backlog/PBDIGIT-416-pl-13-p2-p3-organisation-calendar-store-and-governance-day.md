# PBDIGIT-416: PL-13 P2/P3 — the Organisation calendar store, the date ↔ Day conversion and the existence boundary (gate GB-3)

**Status:** OPEN (created 2026-11-27 by Session A) · `READY_FOR_AUTHORISATION` (plan Rev 2.3 **accepted**, D-421; port contract D-420) · **Implementation NOT authorised:** P3a, P2 and P3b each need their own go. · **Contexts:** Organisation (owner of the calendar facts), Governance (consumer) · **Kind:** story (first working journey, gate GB-3 of the master plan rev 4, D-411)

## Business need
- **The organisation's calendar:** an organisation's governance acts happen on the organisation's own calendar days.
  - Governance must know the organisation's "today".
  - Governance must know the date from which the organisation is established to exist.
  - Governance must refuse acts dated before that date (D-336, D-356, D-371, D-419).
- **Membership** later needs the same conversion (S-4). **The newsletter (S-7)** needs "today".

## Scope (from the candidate plan)
- **P3a:** one pure conversion between calendar dates and Governance `Day` (D-412, D-415).
- **P2:** the PostgreSQL store for P1's calendar aggregates, IANA zone rules, the organisation database's clock (D-418), and Organisation's published `today()`.
- **P3b:**
  - Governance's `OrganisationDays` port;
  - the D-336 restriction delivered by `UnitsAsAt` (D-356), through a two-phase port: prepared before the decision lock, answered inside it with no I/O (D-339).

## Plan and evidence
- **Plan:** `docs/plans/20261127-1139-pl-13-p2-p3-organisation-calendar-store-and-governance-day-plan.md` (candidate; NOT ACCEPTED).
- **Discovery report:** `docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-discovery-report.md`.
- **Reviews:**
  - `docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-candidate-plan-independent-review.md` (REVISE);
  - `docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-rev-2-1-second-independent-review.md` (ACCEPT WITH CHANGES).

## Done when
**Each slice:**
- RED → GREEN in a worktree, with evidence to the master plan §7 standard;
- a developer guide (`governance/24`, `organisation/03`, `governance/25`);
- an independent review;
- the Principal's acceptance;
- merged, with post-merge verification showing only the 4 known PBDIGIT-358 failures.

**Then the story is done.**

## Progress
- [x] Discovery; PD-1 … PD-4 → D-415 … D-418; D-419
- [x] Candidate plan Rev 1 → Rev 2 → Rev 2.1 → Rev 2.2 (two independent reviews)
- [x] Focused independent review of Rev 2.2 (ACCEPT WITH CHANGES) → Rev 2.3
- [x] D-420 recorded (the two-phase `UnitsAsAt` contract; register §11.219, 2026-11-27)
- [x] Plan accepted: Rev 2.3, **D-421** (2026-11-27). Implementation NOT authorised
- [x] P3a go (the Principal, 2026-11-27) → **implemented and tested in worktree branch `governance/pl13-p3a-governance-days`** (guide `governance/24`; evidence `docs/publicdigit/governance/evidence/2026-11-27-pl13-p3a/`)
- [x] P3a independent review: ACCEPT WITH CHANGES; P3a-1 … P3a-7 fixed in the worktree (guard widened test-first; production code unchanged)
- [x] P3a **accepted for development and test (D-422**, 2026-11-27, as of `62cf6214e`; the follow-up was self-verified, not re-reviewed)
- [x] P3a **merged** (the Principal's go, 2026-11-27): `git merge --no-ff 1f9dd7291` → `3ef8b165b`, no conflict.
  - **Main tree:** Architecture 413 tests, only the 4 known PBDIGIT-358 failures; P3a set 42 OK; Governance regression 621 OK (evidence `17`).
  - **P3a is DONE**; the story stays open for P2 and P3b.
- [x] P2 go (the Principal, 2026-11-27) → **implemented and tested in worktree branch `organisation/pl13-p2-calendar-store`** (guide `organisation/03`; evidence `docs/publicdigit/organisation/evidence/2026-11-27-pl13-p2/`)
- [x] P2 independent review: ACCEPT WITH CHANGES; P2-1 … P2-10 fixed in the worktree (TRUNCATE refused; exact-rule schema tests; clock planted fault; narrowed error classes)
- [x] P2 **accepted (D-424)** and **merged** (`c18cdf2e1`); main-tree verification: Architecture only the 4 known failures; PostgreSQL P2 + Governance 117, Membership 256 OK (evidence `25`). **P2 is DONE.**
- [ ] **P3b-1** (Governance `OrganisationDays.today`; D-425 splits P3b): go given 2026-11-27 → implemented → accepted → merged
- **P3b-2** (the two-phase `UnitsAsAt` existence boundary, D-420): **DEFERRED by D-425**. Not in the minimum target (D-423); it needs its own later go. The story can close once P3b-1 is done, with P3b-2 moved to its own backlog item

**Not in scope:**
- the manifest update (PBDIGIT-414);
- the calendar-recording authority (D-416; planned with S-6);
- S-3, S-4 and S-7.

**Traceability:** D-336, D-339, D-356, D-371, D-376, D-378, D-411, D-412, D-415 … D-419 · master plan gate GB-3 · register rows PL-13 and FWJ-GB3.
