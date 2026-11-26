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

## Corrective follow-up (F-1/F-2, F-3), after the independent review
**Authority:** the Principal accepted S-2a-1 on 2026-11-26, subject to this follow-up.
- **F-1 = printable ASCII:** `package` and `snapshot` must match `[\x21-\x7E]{1,128}`; `validationVersion` must match `[\x21-\x7E]+`, with no maximum length.
- **F-3:** assert the reason for the refusal.
- **F-4:** not done (optional).

**Base:** `11627a4ed`.

| File | Command | Result |
|---|---|---|
| `09-followup-red-before-change.txt` | `RegisterAttestationTest`, `ResolutionTest` and `RecordResolutionTest` with the new cases, **before the production change** | **RED:** 107 tests, **27 failures** (NUL, invalid UTF-8, NBSP, EM SPACE, NEL, 0x01, DEL and a non-ASCII letter in each of the three fields; 64 × `é`; NUL through the handler). <br>**1 error:** invalid UTF-8 through the handler throws `JsonException` in `Recording::fingerprint` **before any domain rule**. That is pre-existing, applies to all 8 commands and is outside this slice, so it is **recorded as PBDIGIT-413**. That handler case was then replaced by NUL in the snapshot id; invalid UTF-8 stays covered at the domain level. The F-3 assertions passed at once: they strengthen the test but show no defect |
| `10-followup-green.txt` | the three tests plus `RecordingPipelineTest` and the G-1 adapter test | **GREEN:** 136 tests, 314 assertions, OK |
| `11-followup-governance-organisational-unit.txt` | all Governance Organisational unit tests | **361 tests, 1114 assertions, OK** |
| `12-followup-architecture-guards.txt` | the four guards | **35 tests, 1304 assertions, OK** |
| `13-followup-postgresql-harness.txt`, `14-followup-postgresql-harness-run.txt` | the isolated harness, `tests/Feature/Contexts/Governance/Organisational` | **70 tests, 346 assertions, OK** (the same 1 deprecation as before) |
| `16-followup-full-architecture-in-worktree.txt` | the full Architecture suite in the worktree | 391 tests: **72 errors, all `SQLSTATE[08006]` connection errors** (no `.env`, by design); **0 assertion failures** |
| `15-tested-code-diff.sha256` | `git diff 11627a4ed -- app tests \| sha256sum` on the tested tree | equals the same hash over the committed diff; **F-7 traceability for this follow-up** |

**Honest note on 13, 14 and 16:** those runs were made before one comment line in `RecordResolutionTest` named PBDIGIT-413. Files 10, 11 and 12 were re-run after that edit. **No code changed in between.**

**Domain purity (shown, not claimed):** `RegisterAttestation.php` has **no `use` imports**. Its only function call is PHP's `checkdate`, and it holds no clock or framework reference. `GovernanceOrganisationalPurityTest` passes.

**No migration, no decoder change, no binding:** the diff touches no migration, provider or decoder.

**Not run:** the database-backed Architecture tests in the worktree (no `.env`; do not copy it in).

## Post-merge verification (main tree, `election-flow-updated` at merge `18da41b08`, `--no-ff`)
**Authority:** D-402; the Principal chose "Merge now; PBDIGIT-413 separate".

| File | Command | Result |
|---|---|---|
| `17-post-merge-full-architecture-main-tree.txt` | `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | **403 tests, 2740 assertions, 4 failures, 0 errors.** The 4 are exactly the known PBDIGIT-358 baseline: ElectionLifecycleStateConsistency, ElectionStateMachineConsistency, GovernanceRuntime ConstitutionalBoundary and Phase_C25. **No new failure; no connection error** (a real database-backed run). **This closes F-7.** |
| `18-post-merge-governance-organisational-unit.txt` | all Governance Organisational unit tests | **361 tests, 1114 assertions, OK** |
| `19-post-merge-postgresql-harness.txt`, `20-post-merge-postgresql-harness-run.txt` | the isolated harness, `tests/Feature/Contexts/Governance/Organisational`, at commit `18da41b08` | **70 tests, 346 assertions, OK** (exit 0; the same 1 deprecation as before) |

**Limitation:** the main tree holds other sessions' uncommitted changes, including `tests/Architecture/MembershipDecisionCreationTest.php`, and the Architecture run included them as they stand. None of them is Governance code, and the result equals the known baseline.

`SHA256SUMS` covers every file here except itself.
