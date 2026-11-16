# PBDIGIT-359 evidence: the migration-approval control (P2-a, P2-b, P2-d), 2026-11-16

**Status: implemented and tested in development only. NOT accepted by the Principal, NOT production-authorised.** The D-254 baseline has not been signed. No production database has been migrated, marked or configured.

| File | What | Result |
|---|---|---|
| `01-pg-migration-approval-17.txt` | `MigrationApprovalPostgresTest` on the isolated cluster (pinned `postgres:15@sha256:7da5d534…`) | **OK, 17 tests**, first run after GREEN |
| `02-full-cluster-before-commands-571.txt` | full isolated cluster after P2-b | **OK, 571** (554 before + 17) |
| `03-mutation-run.txt`, `mutation-check-p2.php` | 20 copy-load mutants: unit, wiring, PostgreSQL | **19 killed; P19 equivalent** (below) |
| `04-full-cluster-final-571.txt` | full isolated cluster on the final code (commands registered, alias removed) | **OK, 571** |

## Not in files (from the session; commands in guide 14)

- **Unit** (policy, manifest, gate, signature, classifier, builder): **65 OK**.
  - RED observed first: 39 errors (P2-a policy), 19 errors + 1 failure (adapters), 4 errors + 2 failures (builder).
- **Wiring:** `MigrationApprovalWiringTest` **5 OK**; RED observed first (2 errors).
- **Commands:** `MigrationApprovalCommandsTest` **4 OK**. **Written before the commands, but no RED run was recorded.**
- **Database-free set:** **1163 OK** (1098 + 65).
- **Architecture suite:** 369 tests, **4 failures, the known Election ones (PBDIGIT-358), unchanged; not passes.**
  - `OrganisationMigrationSetTest`: the keyword `on` was added to its ignore list (design §22; no detection lost).
- **One `RefreshDatabase` feature test** on the default test database: OK (the guarded `db:wipe` / `migrate:fresh` in the testing environment).

## Mutation classification

- **P08, P09: KILLED+ERRORS.** The error is the control's own post-run safety net (`RuntimeException`: records could not be written) firing because the precondition was removed. This is a real kill by a guard, not a test crash.
- **P14: KILLED+ERRORS.** The unit fake's probe throws when the environment rule is removed; the dedicated tests also fail on assertions.
- **P18: KILLED+ERRORS.** A `TypeError` from `hash_equals(null)`; the test `an_unreadable_file_is_refused` fails.
- **P19 SURVIVED, equivalent.**
  - Removing the `Migrator::class` alias changes nothing, because Laravel 12 already binds `Migrator::class` to `$app['migrator']` (`vendor/laravel/framework/src/Illuminate/Database/MigrationServiceProvider.php:86`).
  - The design's T12 claim was wrong and is corrected (design §22). The redundant alias was removed; the wiring test proves the property.
- **Timing:** mutants P01–P10 ran while `ManifestBuilderTest` was briefly RED. The PostgreSQL mode runs only `MigrationApprovalPostgresTest`, so they were unaffected. The unit mutants (P11–P18) ran after it was GREEN.

**Secret sweep:** the only match is `password=hunter2` in `03-mutation-run.txt` (P14). It is the fake value of `EnvironmentAndMarkerClassifierTest`, used to prove that probe errors never reach operator messages; it is not a credential. No key material is in this folder.
