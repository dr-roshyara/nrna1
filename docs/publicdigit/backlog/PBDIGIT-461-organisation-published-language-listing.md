# PBDIGIT-461: Organisation lists its twelve C-2 types in the published language (A-3)

**Status:** PROPOSED · prepared by Session A (PD-Implementation-Engineer) on 2026-12-14 at PDGE's request, from D-628 (1). Not authorised. Plan: `docs/plans/20261214-1415-pbdigit461-organisation-published-language-listing-plan.md`.

| Field | Value |
|---|---|
| Origin | D-628 (1) (GA-1), from PD-Architect's conformance assessment `6567ccf91` (V-4, V-5, GA-1) |
| Owner when authorised | PD-Implementation-Engineer (Session A), as Organisation's implementer (the providing context lists, A-3) |
| Business objective | The newsletter (C-2) can use Organisation's date/time, audience and contact answers through the agreed shared list, so its boundary checks accept them |
| Q1 · Minimum-capability step (D-423) | Newsletter: a prerequisite of C-2's audience part (D-628 (3)) |
| Q2 · Authorising decision | D-628 (1) rules that the item exists; **its Build Authorisation is still needed** |
| Q3 · Dependency it satisfies | C-2 cannot put any Organisation type on Communication's `CONSUMER_ALLOWLIST` until it is listed (L1) |
| Q4 · Evidence of completion | the twelve exact class names are in `tests/Architecture/baselines/published-language.json`; the Architecture suite unchanged by name except the new test; the C-1a docblock count says twelve; the developer guide (D-621) |

## Scope
- **The twelve** (V-4/V-5), all in `App\Contexts\Organisation\Application\Published\`: `CalendarRefusal`, `ContactAnswer`, `ContactStatus`, `LocalDateAnswer`, `MemberOfScope`, `MembersOfScopeAnswer`, `MembersOfScopeAsAt`, `MembersOfScopeRefusal`, `OrganisationCalendarQuery`, `OrganisationNowAnswer`, `PersonContactQuery`, `ScopeInterval`.
- **Not in scope:** admission into Communication (`CONSUMER_ALLOWLIST` stays empty: that is C-2's, per adapter); `ExistenceBasis` and `EstablishedExistenceAnswer` (in `Published/` but not named by D-628 (1)); any `app/` file.

**Traceability:** D-628 (1); PD-Architect `6567ccf91` GA-1; C-1a guard (`CommunicationBoundaryTest`, L1); PBDIGIT-446 C-2; PBDIGIT-448 (O-1's `now()`).
