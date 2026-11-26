# First working journey S-1 (G-1): verification evidence

- **Go:** D-393.
- **Branch:** `governance/fwj-s1-g1-recording-authority`. **Worktree:** `<worktree>`. **Base:** `base-commit.txt` (`cf02f7b22`).
- **Paths:** personal paths are redacted as `<worktree>`, `<home>` and `<scratch>`.

| File | Command | Result |
|---|---|---|
| `01-red-before-implementation.txt` | the new unit test and the new architecture test, **before the adapter existed** | **RED:** 20 tests, 18 errors (the adapter class is missing), 2 failures (the adapter file is missing) |
| `02-green-after-implementation.txt` | the same tests plus `RecordingPipelineTest` | **GREEN:** 30 tests, 70 assertions, OK |
| `03-planted-faults-caught.txt` | the new unit test with two faults planted by hand: the commencement-day check disabled; the naming decision not checked for filing. Both were reverted by hand | **2 failures**, the matching tests. After the revert, `02` was re-run: OK |
| `04-architecture-guards.txt` | `ArchitectureRatchetTest`, `GovernanceOrganisationalPurityTest`, `GovernanceRecordingAuthorityBoundaryTest` | **27 tests, 1295 assertions, OK** (no new ratchet entry) |
| `05-full-architecture-suite-in-worktree.txt` | `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | **389 tests: 72 errors, all database-connection errors** (no `.env` in the worktree, by design); **0 assertion failures** |
| `06-governance-unit-tree.txt` | all of `tests/Unit/Contexts/Governance` | 606 tests. **13 errors, all in two legacy GeoUnit tests that refuse to boot Laravel outside `APP_ENV=testing`** (PBDIGIT-283 guard; existed before S-1, unrelated). Every Organisational test passes |

**One fix during GREEN:** the new unit test first imported `Changes` from the wrong namespace (`Ports\Changes` is correct). It was fixed in the test before the final GREEN run.

**Not run, and why:** as for PL-13 P1 and I-4, the 72 database-backed Architecture tests need the test database, whose password is in `.env`. To run them, copy the env file into the worktree (`cp ../nrna1/.env ../nrna1-gov-s1/.env`) and run the suite. They contain the 4 known failures (PBDIGIT-358) and do not touch the new adapter.

**Test-run artefact:** `bootstrap/cache/services.php` was rewritten by the Laravel boot. It is not committed.

`SHA256SUMS` covers every file here except itself.

**Follow-up (same day):** a test "the registrar of one organisation is refused for another organisation" was added (organisation C has its own registrar; A's registrar is Refused for C, and C's own registrar is Authorised). **It passed at once:** it adds coverage for existing behaviour, so it has no RED phase. `07-green-with-cross-organisation-refusal.txt`: 31 tests, 73 assertions, OK.
