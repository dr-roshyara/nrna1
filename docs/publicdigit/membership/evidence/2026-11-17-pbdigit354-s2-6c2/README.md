# PBDIGIT-354 S2-6c-2 evidence: D-273 atomic annulment of a grouped renewal (2026-11-17)

| File | What | Result |
|---|---|---|
| `01-unit-red-behavioural.txt` | 3 new D-273 unit tests before the change | **RED, behavioural: 3 failures** (the old route answered `target-not-applied`) |
| `02-unit-green.txt` | use case and parser | **GREEN 77** |
| `03-postgres-and-race-green.txt` | `PostgresGroupedRenewal*` (incl. 2 D-273 PostgreSQL + 2 D-273 race tests) | **GREEN 14.** The D-273 PostgreSQL and race tests were written after the code: **no RED run**; see 04, 05 |
| `04-mutant-m3-unit-killed.txt` / `05-mutant-m3-postgres-killed.txt` | mutant M3: a target that cannot be annulled is skipped (partial annulment) | **killed:** 1 unit; 1 PostgreSQL + 2 race tests |
| `06-cluster.txt` | full isolated cluster | **OK 627** |
| `07-database-free.txt` | database-free set | **OK 1250** |
| `08-architecture.txt` | architecture suite | 369, **4 failures = the known Election ones (PBDIGIT-358); not passes** |
| `09-characterisation-d275-and-isolation.txt` | `PostgresGroupedRenewalTest` with 2 characterisation tests added after review (no group-level event, D-275; annulment isolation) | **OK 11**. Characterisation of built behaviour: **no RED run** |
