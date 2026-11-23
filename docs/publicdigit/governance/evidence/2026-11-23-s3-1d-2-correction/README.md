# Evidence: S3-1d-2 correction (D-360), root-unit newsletter editor only; F1 and F2 (2026-11-23, Session A)

A separate correction of commit `90bc00b43` (kept unchanged in history). Isolated PostgreSQL cluster (`postgres:15@sha256:7da5d534…`). Paths redacted.

| File | Content |
|---|---|
| `01-unit-red.txt` | RED on the code before the correction: 4 of 16 fail (F1 another unit, Forum moderator, F2 part type, F2 effective date) |
| `02-unit-green.txt` | GREEN: 16 tests |
| `03-pg-green.txt` | PostgreSQL authority test: 6 (the new district-editor test was written after the code change; its rule was RED in the unit test) |
| `04-governance-unit.txt` | Governance unit: 254 OK |
| `05-guards.txt` | Governance architecture guards (purity, reconstitution): 13 OK |
| `06-architecture.txt` | 395 tests; the same 4 pre-existing failures |
| `07-governance-postgres.txt` | Governance PostgreSQL: 64 OK |

**D-361 (designate-editor part names person, series, unit), same correction:**

| File | Content |
|---|---|
| `08-d361-domain-red.txt` | RED: `EditorDesignation` and the violation missing (3 tests) |
| `09-d361-domain-green.txt` | GREEN: 3 tests |
| `10-d361-check-red.txt` | RED: 2 of 19 fail (another person/series/unit; a part without fields); the cross-organisation test passed at once (structurally safe, as the review said) |
| `11-d361-check-green.txt` | GREEN: 19 tests |
| `12-d361-governance-unit-260.txt` | Governance unit: 260 OK |
| `13-d361-guards.txt` | Governance guards: 13 OK |
| `14-d361-architecture.txt` | 395 tests; the same 4 pre-existing failures |
| `15-d361-governance-postgres-65.txt` | Governance PostgreSQL: 65 OK |
| `16-d361-mutant-a.txt` | mutant: designation comparison dropped → the D-361 test fails (reverted) |
| `17-d361-mutant-b-pg.txt` | mutant: the Application's unit re-check dropped → only the PostgreSQL district test fails (reverted; checksum identical) |

deptrac is not run as evidence here: it does not analyse Governance (review F5). Deprecation in PostgreSQL runs: `config/database.php:66`, unrelated.
