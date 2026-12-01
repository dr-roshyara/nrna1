# EKS-118 — CAP-03 Knowledge curation: the Organisation pilot

- **Raised:** 2026-12-01.
- **Source:**
  - EKS-99 Q1 decision document revision 3.1 (`fe6188003`), §15 (the pilot) and §23 (AC-1 … AC-7);
  - the Principal's Group A decisions recorded in EKS-99 (`a307bf5c6`);
  - **D-Q1-8:** "Authorise D-Q1-8 — preparation of the CAP-03 pilot story and plan" (Principal, 2026-12-01).
- **Class:** pilot (knowledge curation; documents and one product-owned knowledge package). Risk tier **R0** for the intended paths (classifier output in the plan).
- **Plan:** `docs/plans/20261201-0654-cap03-organisation-curation-pilot-plan.md`.
- **Status:** **STORY AND PLAN PREPARED; ON HOLD: O-2 is OPEN** (Principal, 2026-12-01: "O-2 open · start Group B"). The plan awaits approval. **Not authorised to run.**
  - The plan cannot be approved until **O-2** names a person who has agreed to take on the role.
  - D-Q1-8 authorised preparation only. The earlier gate ("D-Q1-8 blocked until O-2") still applies to approval and execution.

## Problem (evidence)
- **[V]** A briefing for Organisation code is refused, so no product knowledge reaches Organisation work.
  - Briefing `65779c2fe5044e3e88c51c94df92c9f4`, path `app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php`, at commit `a307bf5c6`.
  - Exit 1: `MISSING_PACKAGE` — "no knowledge package for context 'organisation'".
- **[V]** The supply side of the existing capability CAP-03 has never operated (BASELINE-002: "not built"). Audit root cause RC-D.

## Business need
Show, once and bounded, that the adopted CAP-03 operating model (D-Q1-3) can supply reviewed product knowledge for one bounded context. Then judge, on evidence, whether it is worth extending. Content belongs to the product (PKS, R-101). EKS supplies the method and the checks (R-102).

## Acceptance (revision 3.1 §23, unchanged)
AC-1 … AC-7, as written in revision 3.1 §23. They are restated in the plan's checklist.

## Exclusions
- package promotion to `approved`;
- package-level authority;
- contract, lifecycle, OWNERS or software changes;
- migration of the Membership pilot;
- other contexts;
- trigger automation;
- product implementation. The Organisation task comes from a **separate PublicDigit product story**.

## Ownership
| Role | Who |
|---|---|
| Package content | the product (PKS) |
| Responsible person | **O-2, not yet named** |
| Act | ARB / Chief Architect, recorded in the ARB rulings log (D-Q1-6) |
| Method, checks, delivery | EKS |
