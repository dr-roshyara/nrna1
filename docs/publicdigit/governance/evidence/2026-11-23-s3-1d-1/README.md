# Evidence: Governance S3-1d-1, the knowledge boundary for queries (2026-11-23, Session A)

Isolated PostgreSQL cluster (`scripts/testing/membership-pg.sh`, `postgres:15@sha256:7da5d534…`). Paths redacted to `<repo>`, `<home>`, `<scratch>`.

| File | Content |
|---|---|
| `01-unit-red.txt` | RED: `KnowledgeBoundaryQueryTest` before any code (classes not found) |
| `02-pg-red.txt` | RED: `PostgresGovernanceKnowledgeTest` before any code (7 errors) |
| `03-unit-green.txt` | GREEN: 8 tests |
| `04-pg-green.txt` | GREEN: 7 tests, 19 assertions |
| `05-mutant-unit.txt`, `06-mutant-pg.txt` | mutant "closed whenever a boundary exists" (the ≥-request-moment rule removed; reverted, checksum identical): 2 unit tests and the busy-head test fail. The clock-regression test does not detect this mutant (its boundary is null); it proves "no advance" |
| `07-governance-unit.txt` | Governance unit: 235 OK |
| `08-governance-postgres.txt` | Governance PostgreSQL: 54 OK |
| `09-architecture.txt` | 395 tests; the 4 pre-existing failures (classified from committed evidence 2026-10-14 and 2026-11-17) |
| `10-deptrac.txt` | 0 violations, 0 errors |

RED here is "class not found" (new code), so the mutant run is what shows the tests check the logic.
