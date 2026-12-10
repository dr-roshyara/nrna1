# S-7 Newsletter R1 plan Rev 2: short independent re-check

- **Commissioned by:** Session A, 2026-12-10 (the Principal: "Rev 2, then short re-check").
- **Reviewer:** an independent, read-only subagent; it ran only the read-only classifier.
- **Object:** `docs/plans/20261210-0815-s7-newsletter-r1-plan.md` Rev 2 at `1ce39cca0`.
- **Report:** saved in substance; Session A added this header and the "Rev 2.1" column.

## Verdict: VERIFIED WITH OBSERVATIONS
Rev 2 answers the blocker S7P-1 and all four majors; no new blocker. Confirmed: D-408 quoted right (the ban is Governance-specific); `AttestedMembershipAuthorityCheck::check(TenantId, string…, int $day)` is primitive-typed at its published signature; K-5 and K-7 do take `Day`/`PersonRef`, so Q-12 is needed; `ParticipationRuleAnswer` exposes only primitives and `AuthorityAnswer` is listed; Q-1 (a) is allowed under A-3 (`RoutedOrganisationConnection` is listed; `OrganisationDatabaseClock` already reads `clock_timestamp()` through it) and matches D-418; the new `SendIssue` order is feasible (`localDateAt` exists and is listable; `MembersOfScopeAnswer::localDate()` exists); the operational references are real (`GovernanceFiledDocumentsProductionLockTest`, `OrganisationMigrationSetTest`, `OrganisationJob`, `RegistrarCodeDelivery`; ranges 400xxx/500xxx used, 700xxx free); the classifier confirms R2; Q-14's grounding is right.

| Id | Sev | Finding | Rev 2.1 |
|---|---|---|---|
| S7R2-1 | MEDIUM | Delivery states not M-TDD-01's verbatim (`queued` renamed, `failed` missing) | adopted verbatim + T-4's `excluded` |
| S7R2-2 | LOW–MED | C-1's K-7 predicate precedes F6's vocabulary resolution | moved to C-2 |
| S7R2-3 | LOW | "Callable today" overstated (not listed); `RootUnitIdentity` missing from Q-6 | fixed |
| S7R2-4 | LOW | Only `OrganisationDatabaseClock` uses the routed access path; a second reader of the clock | named; deliberate |
| S7R2-5 | LOW | §4 entry-point list vs Q-14 | aligned |
| S7R2-6 | LOW | Q-4 also amends M-TDD-01 delivery rows 3, 9 | named |

Per S7P finding: all answered, except S7P-6 partly (S7R2-1); Q-12, Q-13, Q-14 honest and grounded.
