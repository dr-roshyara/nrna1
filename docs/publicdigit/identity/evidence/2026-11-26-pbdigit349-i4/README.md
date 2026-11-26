# Evidence: PBDIGIT-349 I-4 (acting reference R-1 and Platform's bindings check)

**Branch:** `identity/pbdigit-349-i4` (separate worktree), base `e7611ef0a` (`base-commit.txt`). **Authority:** D-364 (development and test only); plan corrected by D-363. **Status:** implemented and tested; **not independently reviewed, not accepted, not merged**. Production not authorised (D-244 (4); D-327 C-1 … C-3).

Paths are redacted (`<repo>`, `<worktree>`, `<tmp>`). PostgreSQL runs used the isolated harness `scripts/testing/membership-pg.sh` with `postgres:15@sha256:7da5d534…a822`.

| File | What | Result |
|---|---|---|
| `01-step4-red-pg-organisation-bindings.txt` | step 4 RED: `PostgresOrganisationBindingsTest` before the reader existed | 7 tests: 5 errors (class missing), 2 failures (expected exception not thrown) |
| `02-step6-red-pg-real-bindings-entry.txt` | step 6 RED: `OrganisationEntryRealBindingsTest` before the wiring | 4 tests: 3 failures (placeholders still bound); the 4th ("not bound is refused") passes either way |
| `03-final-identity-pg.txt` | Identity PostgreSQL, final | **61 OK** (1 known deprecation, `config/database.php:66`) |
| `04-final-platform-pg.txt` | Platform PostgreSQL, final (incl. T-1, T-15 with real bindings) | **138 OK** (same deprecation) |
| `05-final-unit-identity-platform.txt` | Identity and Platform unit, final | **215 OK** |
| `06-final-architecture-guards.txt` | `PlatformIdentityBoundaryTest`, `ArchitectureRatchetTest`, `IdentityActingRefGuardTest` | **25 OK** (5 PHPUnit deprecations) |
| `07-full-architecture-suite-in-worktree.txt` | the whole Architecture suite in the worktree | 387 tests: **72 errors, all database connection errors** (the worktree has no `.env`, by design); 0 assertion failures; the other 315 pass. See "Not run" |
| `08-unit-tree-comparison.txt` | full database-free `tests/Unit` in the shared tree and in the worktree | **no test fails only in the worktree**; +25 tests are I-4's |

**RED for the unit steps (1, 2, 3, 5, 7)** was observed in the session and is recorded in the commit messages (4/4, 5/5, 6/6, 5/5, 5/5); those console outputs were not kept as files.

**Guard mutants (step 8):** two faults planted by hand (an `$emailFallback` in `ActingRef`; a `Cache` facade import in `BindingResolution`) were caught by three guard tests, then reverted by hand; the two files' checksums matched the committed versions afterwards.

**Not run, and why:** the 72 database-backed Architecture tests (Election, GovernanceRuntime, `EventRegistryCompletenessTest`, `Phase_C25…`) need the local test database, whose password is in `.env`. The worktree has no `.env` and Session A does not read it. They contain the four pre-existing failures. To run them in the worktree, the Principal can copy `.env` into it (`cp ../nrna1/.env ../nrna1-identity-i4/.env`) and run `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` there.

`SHA256SUMS` covers every file in this folder except itself.
