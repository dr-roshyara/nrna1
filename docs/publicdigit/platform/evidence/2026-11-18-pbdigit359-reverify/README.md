# PBDIGIT-359 re-verification, 2026-11-18 (G1-4 preparation)

Branch `election-flow-updated`, HEAD `be41faa5b`. Commands from `developer_guide/platform/14_migration_approval_control_design.md` §Testing.

| File | Suite | Result |
|---|---|---|
| `unit.txt` | unit: policy, manifest, signatures, classifier, builder | OK (65 tests, 116 assertions) |
| `wiring.txt` | `MigrationApprovalWiringTest`, `MigrationApprovalCommandsTest` (database-free) | OK, 9 tests, 44 assertions, 1 deprecation |
| `postgres-suite.txt` | isolated PostgreSQL 15 (pinned digest), `PlatformPostgres --filter MigrationApprovalPostgresTest` | OK, 17 tests, 117 assertions, 1 deprecation |

Not repeated: the 20-mutant run (evidence 2026-11-16). Secret sweep: no match.
