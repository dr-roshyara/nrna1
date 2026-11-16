# Evidence: PBDIGIT-354 S2-5, Q-9 → D-245, a superseded scheduled resignation's date is not displaced by a correction (2026-11-16)

**Decision:** D-245 (Q-9 Option A; recorded `d2c0eccc4`). **Guide:** `developer_guide/membership/36_a_superseded_resignation_date_is_not_displaced.md`.
**Author:** Claude (Session A), implementation-agent testing, not an independent review. **Throwaway PostgreSQL 15 cluster only.** No migration.
**Baseline:** the post-merge regression (`e2302a27c`): cluster 551, database-free 1097.

| File | Shows |
|---|---|
| `q9-01-red-domain.txt` | **RED:** `ScheduledResignation::refusesCorrectedEndOn` did not exist |
| `q9-02-red-pg.txt`, `q9-02-red-pg-cluster/` | **RED (PostgreSQL):** the §7f sequence reached supersession, then the new refusal did not exist. The first attempt's setup was wrong: the confirming step's reading was before the ending's record time, so it correctly refused to advance; the test was fixed, the code was not |
| `q9-08-pg-green/` | every correction and scheduled-resignation PostgreSQL test: **76 OK** |
| `q9-09-race/` | race tests with real processes: **8 OK**; D-245 forced order (the correction waits on the clock row, then sees `superseded`) and 8 free rounds (the correction never lands) |
| `q9-04-full-cluster/`, `q9-04-cluster-junit.xml` | **full cluster: 554 OK** (551 + 3) |
| `q9-05-db-free.txt` | **1098 OK** (1097 + 1) |
| `q9-06-architecture-full.*` | 369 tests: **the same 4 Election failures** (PBDIGIT-358); nothing new. **They are failures, not passes.** |
| `q9-07-membership-unit-full.*` | legacy Membership unit: 800 tests; only the known unstable `CommitteeSlugAvailabilityServiceTest` differs |
| `q9-03-mutation-run.txt`, `mutants-run1/`, `mutation-check-q9.php` | **4 mutants, all assertion kills:** G1 (superseded refuses nothing), G2 ("after" instead of "on or after"), G3 (the append judges a Correct like a new End), **G4 (a new End judged like a Correct: the remedy would be blocked)** |
| `q9-10-code.diff` | the code and test change of this step |

**Secret sweep:** no hits.

## S2-5 Definition of Done (verification list from the Principal directive, §2.3 / §4)

| Requirement | Proven by |
|---|---|
| append-only; originals never rewritten; corrections and voids are new facts | `CorrectAndVoidMembershipRecordTest`, `PostgresCorrectAndVoidTest`, `CorrectRenewAndRestoreTest` (log length; originals keep their dates) |
| authority and evidence provenance kept | the same tests (recorder, authority answer, evidence reference) |
| D-237 Renew `until`; open-ended stored unambiguously | `CorrectRenewAndRestoreTest`, `PostgresCorrectRenewAndRestoreTest` (the flag and CHECK) |
| D-177 row 14 + D-205 Restore date | the same |
| D-241 Suspend refused; D-242 Renew start not correctable | the same |
| D-243 Void reported via C1; PBDIGIT-357 the dedicated notice | `PostgresCorrectAndVoidTest` (C1), backlog PBDIGIT-357 |
| D-240 not bypassed by a correction; D-245 | `PostgresCorrectAndVoidTest`, `PostgresScheduledResignationRaceTest` |
| "as known on" answers stable | `CorrectRenewAndRestoreTest`, `PostgresCorrectRenewAndRestoreTest` (`knownAt`) |
| organisation routing, isolation, schema parity | `MembershipThroughRoutingTest`, `OrganisationMigrationsTest`, `MembershipLedgerIsolationTest` |
| production fail-closed (no authority until S3) | the routing test: the handlers cannot be built |
