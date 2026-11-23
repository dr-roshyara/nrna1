# Evidence: PBDIGIT-399 (D-350), Governance cleanup after a failed COMMIT

Isolated PostgreSQL cluster (`scripts/testing/membership-pg.sh`, image `postgres:15@sha256:7da5d534…`), Session A. Files 01–07: 2026-11-22 (RED taken on the test as it stood before the review added G2's backend check, so file 01's line numbers are older); files 08–13: 2026-11-23, after the review corrections. Paths redacted to `<repo>`, `<home>`, `<scratch>`.

| File | Content |
|---|---|
| `01-red-g1-g2.txt` | RED on the code before the fix: G1 and G2 both fail at "transaction level 0" (it was 1); the original exceptions were rethrown |
| `02-green-g1-g2.txt` | GREEN after the fix: 2 tests, 12 assertions |
| `03-green-run2.txt`, `04-green-run3.txt` | repeat runs (G2 terminates a backend): stable |
| `05-governance-postgres-47.txt` | all Governance PostgreSQL tests: 47 OK |
| `06-architecture.txt` | 395 tests; the 4 pre-existing failures (3 Election, 1 legacy GovernanceRuntime), unchanged |
| `07-deptrac.txt` | 0 violations, 0 errors |
| `08-governance-unit-227.txt` | Governance unit tests (no cluster): 227 OK (2026-11-23; review finding 4) |
| `09a`, `09b`, `09c-g1-g2-after-review.txt` | after the review corrections (G2 now asserts the killed backend is gone): 2 tests, 13 assertions, three runs |
| `10-governance-postgres-47-after-review.txt` | all Governance PostgreSQL tests after the corrections: 47 OK |
| `11-architecture-after-review.txt` | 395 tests; the same 4 failures |
| `12-deptrac-after-review.txt` | 0 violations, 0 errors |
| `13-deprecation-identified.txt` | the 1 deprecation in every run: `config/database.php:66`, `PDO::MYSQL_ATTR_SSL_CA` deprecated since PHP 8.5 (MySQL config; pre-existing, unrelated) |

**The 4 Architecture failures against a committed baseline (review finding 4):** the same four test methods fail in committed evidence from before S3-1c and F-01, `docs/publicdigit/membership/evidence/2026-11-17-pbdigit383-s13-identity/07-architecture.txt` (2026-11-17, 369 tests, 4 failures), and all four also in `docs/publicdigit/election/evidence/2026-10-14-pbdigit283-r6-positive/stage-3-architecture.txt` (there with a fifth, since-fixed failure). They are: `ElectionLifecycleStateConsistencyTest`, `ElectionStateMachineConsistencyTest`, `GovernanceRuntime\ConstitutionalBoundaryTest` (legacy GovernanceRuntime, not the new Governance model) and `Phase_C25_SovereigntyLeakagePreventionTest` (a hard-coded denial reason in `ElectionController`). No baseline run on today's HEAD is attached: an exported-HEAD run was discarded earlier as invalid (shared autoloader).

**Independent reviews:** `docs/publicdigit/architecture/reviews/2026-11-23-pbdigit399-independent-review.md` (before the corrections) and `docs/publicdigit/architecture/reviews/2026-11-23-pbdigit399-final-independent-review.md` (the final tree). Neither re-ran Architecture or deptrac; no baseline run on current HEAD.

Governance unit (not on the cluster): `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Domain/Organisational tests/Unit/Contexts/Governance/Application/Organisational tests/Unit/Contexts/Governance/Infrastructure/Organisational` → OK (227 tests).
