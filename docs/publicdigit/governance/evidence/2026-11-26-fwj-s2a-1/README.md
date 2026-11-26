# First working journey S-2a-1 (G-4 recording): verification evidence

- **Go:** D-400.
- **Branch:** `governance/fwj-s2a-1-register-attestation`. **Worktree:** `<worktree>`. **Base:** `base-commit.txt` (`01fbd8511`).
- **Paths:** personal paths are redacted as `<worktree>`, `<home>` and `<scratch>`.

| File | Command | Result |
|---|---|---|
| `01-red-before-implementation.txt` | `RegisterAttestationTest`, `ResolutionTest` and `RecordResolutionTest` **before any production change** | **RED:** 73 tests, 42 errors (the class `RegisterAttestation`, `PartType::AttestRegisterPackage` and `Violation::RegisterAttestationIncomplete` are missing) |
| `02-red-trailing-newline-cases.txt` | four added cases after the first implementation draft | **RED:** 4 failures. PHP's `$` matched before a trailing newline. **Fixed** with the `D` pattern modifier |
| `03-green-after-implementation.txt` | the three tests plus `RecordingPipelineTest` and the G-1 adapter test | **GREEN:** 106 tests, 275 assertions, OK |
| `04-planted-fault-caught.txt` | the recording check in `Resolution::record` disabled by hand, then reverted by hand | **2 failures**, the matching tests; `03` was re-run after the revert |
| `05a-postgresql-first-run-key-order.txt` | `bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance/Organisational` (pinned PostgreSQL 15 image) | 70 tests, **1 failure in the new test only**: the stored content's **keys came back in another order** (`jsonb` reorders object keys, as for every part). The values were identical, and the existing exact-rebuild check passed. **The test's expectation was corrected** to compare by key |
| `05b-postgresql-green.txt`, `05c-postgresql-harness-run.txt` | the same harness run, after the test correction | **70 tests, 346 assertions, OK** (1 deprecation, also present in the first run, not from S-2a-1). Image digest, server version and commit are in `05c` |
| `06-governance-organisational-unit.txt` | all Governance Organisational unit tests (Application, Domain, Infrastructure) | **331 tests, 1075 assertions, OK** |
| `07-architecture-guards.txt` | `ArchitectureRatchetTest`, `GovernanceOrganisationalPurityTest`, `GovernanceRecordingAuthorityBoundaryTest`, `GovernanceReconstitutionGuardTest` | **35 tests, 1304 assertions, OK** |
| `08-full-architecture-suite-in-worktree.txt` | `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | 391 tests: **72 errors, all database-connection errors** (no `.env` in the worktree, by design); **0 assertion failures**. The database-backed tests (with the 4 known PBDIGIT-358 failures) run in the main tree after a merge |

**Domain purity (shown, not claimed):** `RegisterAttestation.php` has **no `use` imports**. Its only function call is PHP's `checkdate`, and it holds no clock or framework reference. `GovernanceOrganisationalPurityTest` passes.

**No migration, no decoder change, no binding:** the diff touches no migration, provider or decoder.

**Not run:** the database-backed Architecture tests in the worktree (no `.env`; do not copy it in).

`SHA256SUMS` covers every file here except itself.
