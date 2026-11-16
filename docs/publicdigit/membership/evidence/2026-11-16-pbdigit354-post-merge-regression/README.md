# Evidence: regression on the merged code after Identity I-3 (2026-11-16)

**Code:** `election-flow-updated` at `b34b3e888` (I-3 merged at `b5d74762e`, Session B handover `15bbdb2e6`). **No code change in this step.**
**Author:** Claude (Session A), implementation-agent testing, not an independent review. **Throwaway PostgreSQL 15 cluster only.**
**Compared:** test counts and failures, not assertion totals (Session B handover item 6: PBDIGIT-343's race test varies the total by design).

| File | Result |
|---|---|
| `full-cluster/`, `cluster-junit.xml` | **551 OK**, exit 0: S2-5b's 531, plus 20 Identity I-3 tests. Session B reported 551 on the same merge |
| `db-free.txt` | **1097 OK**, unchanged from S2-5b |
| `architecture-full.*` | 369 tests (2 more than S2-5b: from the merge); **the same 4 failures**, all in the legacy Election context, recorded since 2026-11-13 (PBDIGIT-358). **They are failures, not passes.** `MembershipLedgerIsolationTest`, `OrganisationMigrationSet` and the S2-4d wiring guard pass |
| `membership-unit-full.*`, `membership-unit-vs-s25b.txt` | legacy Membership unit: 799 tests, 55 errors, 1 failure. The only differences from S2-5b are inside the known unstable `CommitteeSlugAvailabilityServiceTest` (Session B saw 56 errors on another run, for the same reason) |

**Conclusion:** the Identity merge introduced no regression in Membership, Platform, Identity or the architecture guards.
