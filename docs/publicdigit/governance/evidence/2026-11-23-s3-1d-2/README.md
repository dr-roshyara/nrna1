# Evidence: Governance S3-1d-2, AuthorityCheck for the functional offices (2026-11-23, Session A)

Isolated PostgreSQL cluster (`scripts/testing/membership-pg.sh`, `postgres:15@sha256:7da5d534…`). Paths redacted.

| File | Content |
|---|---|
| `01-domain-red.txt` | RED: the term keeps no basis; `Basis::resolutionId()` and `Position::termHeldBy()` missing (3 tests) |
| `02-domain-green.txt` | GREEN: 3 tests |
| `03-pg-red.txt` | RED: `PostgresTenureBasisTest`, no basis columns (3 of 4 fail; the 4th, the CHECK test, passed for the wrong reason before the columns existed: it is only a real test after the migration) |
| `04-pg-green.txt` | GREEN: 4 tests |
| `05-authority-unit-red.txt` | RED: `FunctionalOfficeAuthorityCheckTest`, classes missing (12 errors) |
| `06-authority-unit-green.txt` | GREEN: 12 tests |
| `07-authority-pg-red.txt` | RED: `PostgresFunctionalOfficeAuthorityTest`, `FunctionalOffices` not bound (5 fail) |
| `08-authority-pg-green.txt` | GREEN: 5 tests |
| `09-mutant-m1.txt` | mutant: competence check removed (D-300): the gap test fails |
| `10-mutant-m2.txt` | mutant: committee-active check removed (D-145): the ended-committee test fails |
| `11-mutant-m3.txt` | mutant: a missing basis authorises (D-357): the Q-S3D-4 test fails. All mutants reverted, checksum identical |
| `12-governance-unit.txt` | Governance unit: 250 OK |
| `13-governance-postgres.txt` | Governance PostgreSQL: 63 OK |
| `14-architecture.txt` | 395 tests; the same 4 pre-existing failures (Election ×2, legacy GovernanceRuntime, Phase_C25) |
| `15-deptrac.txt` | 0 violations, 0 errors |

The one deprecation in PostgreSQL runs is `config/database.php:66` (`PDO::MYSQL_ATTR_SSL_CA`, PHP 8.5), unrelated.
