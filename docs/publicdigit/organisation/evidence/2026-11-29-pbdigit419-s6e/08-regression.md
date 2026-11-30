# 08 — Regression (D-452; plan Rev 2.1 §7.6)

Branch code at b3b552b54; tested-code hash (sha256 over sha256 of every tracked file under app/ and tests/): a9bf43e8e896b45b

## Unit (no configuration)
- Organisation: OK (160 tests, 461 assertions)
- Governance: Tests: 809, Assertions: 14184, Errors: 13, Deprecations: 4.
- Identity: OK (41 tests, 137 assertions)
- Platform: OK (202 tests, 518 assertions)
  Governance: the 13 errors are the known legacy GeoUnitQueryFilterTest (6) and GovernanceGeoUnitResponseTest (7).

## Architecture (worktree)
- Tests: 453, Errors: 72 (the known worktree baseline, SQLSTATE[08006], no PostgreSQL outside the harness), Failures: 0 — see 06.

## PostgreSQL, full isolated suite
- 08b branch (commit in run.txt): Tests: 809, Assertions: 20102, Failures: 15, Deprecations: 1.
- 08c BASE 8353092e1 (before any S-6e code): Tests: 809, Assertions: 20159, Failures: 15, Deprecations: 1.
- **The two failure sets are identical** (diff of the sorted failing test names: empty). S-6e adds no failure.
- The 15 are pre-existing in today's suite: 1 timing budget (PostgresGroupSizeBoundTest, 5.2 s > 2.0 s; 2.08 s when run alone — load-dependent) and 14 order-dependent Platform routing tests (MembershipThroughRoutingTest 2, OrganisationEntryHttpTest 5, OrganisationEntryRealBindingsTest 2, OrganisationOutboxRelayTest 1, OutageAndRecoveryTest 4).
- 08d: the failing classes ALONE on the branch → only the timing test fails (the 14 pass).
- 08e: S-6e's end-to-end test FOLLOWED BY the 14's classes → all pass (40 tests): the S-6e test does not cause the order dependence.
- NOTE: this differs from the earlier recorded PostgreSQL baseline (PBDIGIT-421's 17 legacy committee failures, ~704 tests); the suite has grown to 809 tests since. The new pre-existing failures are outside S-6e's scope → recommended backlog item, not fixed here.

## Correction (S6EI-1, D-453) — what the "full" PostgreSQL run covered
- **The statement above overclaimed.** The "full isolated suite" is `phpunit.membership-pg.xml`, whose suites are Membership/Organisational, Platform, Identity, ReferenceGeography and Governance/Organisational. It contains **no `tests/Feature/Contexts/Organisation`**. So 08b did not run S-6e's own context's PostgreSQL tests (the calendar and S-3 People classes, incl. `PostgresPeopleWiringTest` which uses the changed `OrganisationServiceProvider`), nor the S-6e end-to-end test (that is why base and branch both report 809).
- **Now run (09c, 09e):** `tests/Feature/Contexts/Organisation` on the harness — branch: **65 tests OK, 0 skipped**; base 8353092e1: **62 tests OK** (65 = 62 + the three S-6e end-to-end tests; `OrganisationServiceProviderTest`'s "not bound" test was replaced one-for-one).
- **Assertion counts (09f, 09g, 09h):** a second pair of full runs with JUnit logs shows the same 809 tests and the identical 15 failures; the assertion difference (20117 vs 20141 this time; 20102 vs 20159 before) comes ONLY from five passing concurrency/race tests whose assertion count varies with the number of rounds. Run-to-run variance, not S-6e.
- A suite for `tests/Feature/Contexts/Organisation` in `phpunit.membership-pg.xml` is outside S-6e: recommended for PBDIGIT-432.
