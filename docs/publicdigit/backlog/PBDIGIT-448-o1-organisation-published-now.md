# PBDIGIT-448: O-1 — Organisation's published "now"

**Status:** IN PROGRESS · O-1 accepted for development and test (D-554), not merged (waits for PBDIGIT-452) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

- **Status:** **IMPLEMENTED test-first (2026-12-11) on branch `organisation/pbdigit448-o1`** (base `e7eff1cae`) under GO-2 (D-552); plan Rev 1.5.2 ruled by D-551 (Q-O1-1 YES, Q-O1-2 (b)). Evidence `docs/publicdigit/organisation/evidence/2026-12-11-pbdigit448-o1/`; guide `developer_guide/organisation/15_pbdigit448_o1_organisation_now.md`. **Awaiting independent review and the Principal's acceptance; not merged.** Earlier: PLAN PROPOSED (Rev 1.2).
- **Owner:** Session A (Organisation context). **Consumer:** PBDIGIT-446 (Communication, C-2). **On the critical path to C-2.**
- **Business:** Newsletter R1 journey step 2 — one instant τ per send from the organisation database's clock (D-418; S-7 Q-1 (d)), as an additive published `OrganisationCalendarQuery::now()`.
