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
