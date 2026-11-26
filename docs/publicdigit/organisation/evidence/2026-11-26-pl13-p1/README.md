# PL-13 EP-01 P1: verification evidence (gate B)

- **Plan:** `docs/publicdigit/architecture/reviews/2026-11-26-pl-13-ep-01-implementation-plan-v4.1-candidate.md`, accepted by **D-382**. That file is in the main tree and not on this branch: the base `9cfd8d857` predates it.
- **Gates:** D-380.
- **Branch:** `organisation/pl-13-p1-calendar`. **Worktree:** `<worktree>` (a dedicated worktree). **Base:** `base-commit.txt`.
- **Paths:** personal paths are redacted as `<worktree>`, `<home>` and `<scratch>`.

| File | Command | Result |
|---|---|---|
| `01-red-before-implementation.txt` | `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation tests/Architecture/OrganisationCalendarAuthorityAbsenceTest.php`, **before any production file existed** | **RED:** 57 tests, 56 errors (missing classes and interfaces) and 1 failure (the authority port file is absent). The one passing test is the absence check, which is trivially true while no code exists |
| `02-green-after-implementation.txt` | the same command, after the implementation | **GREEN:** 65 tests, 201 assertions, OK. Data-provider cases expand the count |
| `03-planted-faults-caught.txt` | the unit tests with two faults planted by hand, then reverted by hand | **5 tests failed**. Fault 1: a second clock read in `EstablishTimeZoneHandler`. Fault 2: an exclusive effective-from boundary in `OrganisationTimeZone::settingAt`. After the revert, `02` was re-run: OK |
| `04-architecture-guards.txt` | `ArchitectureRatchetTest`, `OrganisationCalendarAuthorityAbsenceTest`, `GovernanceOrganisationalPurityTest` | **27 tests, 1288 assertions, OK.** The ratchet's rules A-1 … A-3 cover the new Organisation files: no new violation and no baseline change |
| `05-full-architecture-suite-in-worktree.txt` | `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | 389 tests: **72 errors, all database-connection errors** (`fe_sendauth: no password supplied`; the worktree has no `.env`, by design); **0 assertion failures**; the rest pass. See "Not run" |
| `06-unit-tree-summary.txt` | the whole database-free `tests/Unit` in the worktree | the tree's existing errors (Laravel and database tests run without configuration) are unchanged in kind. **No failing test is in the Organisation namespace, and no output line mentions the new calendar classes** |

**One honest note on RED.** The first RED run exposed a bug in the new architecture test itself: it resolved the project root as `tests/` instead of the repository root. The test was corrected (`dirname(__DIR__, 2)`) and RED was re-run **before any production file was written**. `01` is that re-run. The first output was not kept.

**Not run, and why.**
- The 72 database-backed Architecture tests (Election, GovernanceRuntime, `EventRegistryCompletenessTest`, `Phase_C25…`) need the local test database, whose password is in `.env`. They contain the four known failures (PBDIGIT-358), and they do not touch Organisation.
  - **This is the same limitation as I-4.**
  - To run them here, the Principal can copy the env file into the worktree (`cp ../nrna1/.env ../nrna1-pl13-p1/.env`) and run the suite.
- I did not run a side-by-side unit-tree run in the main tree, because the main tree must not be modified.

**Test-run artefact:** booting Laravel during the Architecture suite rewrote `bootstrap/cache/services.php` in the worktree. It is **not committed**.

`SHA256SUMS` covers every file in this folder except itself.
