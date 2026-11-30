# PBDIGIT-432: 15 pre-existing failures in the full isolated PostgreSQL suite (order-dependent Platform routing tests and one timing budget)

**Status:** `OPEN — recorded only, not authorised` · created 2026-11-30 by Session A · **Found during:** S-6e regression (PBDIGIT-419), **outside S-6e's scope**.

## Observation (evidence: `docs/publicdigit/organisation/evidence/2026-11-29-pbdigit419-s6e/08-regression.md`, branch `organisation/s6e-calendar-recording-authority`)
- The full isolated PostgreSQL suite now has 809 tests and **15 failures**, **identical on the base commit `8353092e1`** (before any S-6e code) and on the S-6e branch.
- **14 are order-dependent Platform routing tests:** `MembershipThroughRoutingTest` (2), `OrganisationEntryHttpTest` (5), `OrganisationEntryRealBindingsTest` (2), `OrganisationOutboxRelayTest` (1) and `OutageAndRecoveryTest` (4).
  - The symptoms are 403 instead of 204, "nothing written centrally" violated, and an extra relayed event.
  - Run alone, all 14 pass. An earlier test in the full run leaves shared state behind, and it is **not** S-6e's end-to-end test (shown by evidence 08e).
- **1 is a timing budget:** `PostgresGroupSizeBoundTest::test_c3_…` took 5.2 s in the full run and 2.08 s alone, against a 2.0 s budget. It depends on machine load.
- The recorded PostgreSQL baseline (PBDIGIT-421's 17 legacy committee failures, about 704 tests) is out of date for today's suite.

## Next step (when authorised)
1. Find the polluting test by bisection over the suite order.
2. Fix the shared state, either in test isolation or in the polluting test.
3. Decide whether the timing budget belongs in a load-sensitive suite.
4. Re-baseline the recorded PostgreSQL figure.

**Traceability:** PBDIGIT-419 (S-6e regression) · PBDIGIT-421.
