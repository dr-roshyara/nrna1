# 14: The migration-approval control (PBDIGIT-359)

**Status:** design APPROVED 2026-11-16 (D-251 … D-256); implemented test-first 2026-11-16 (P2-a, P2-b, P2-d); **control ACCEPTED 2026-11-18 (D-288).**
- **The baseline is NOT signed;** production migrations stay locked. The draft `database/migration-approvals/manifest.json` is unsigned, and its approval fields are placeholders.
- **Before signing,** read the readiness review `docs/publicdigit/platform/reviews/2026-11-18-g1-4-new-model-migration-readiness-review.md`.
- **Developers:** keep drafting new migrations into the manifest as before (step 2 below). Never create a key or a `.sig` file.

*History:* "awaiting the Principal's acceptance" (until 2026-11-18).
**Design:** `docs/publicdigit/architecture/reviews/2026-11-16-platform-migration-approval-control-design.md` (§22 records the implementation deviations).
**Owner:** Platform (operations). No Geography, Membership or other context code changed.

## What it does

On a **protected** database, the application runs migrations only if **the whole pending set** passes three checks:
- each migration is listed in the **signed** manifest;
- its bytes match the approved SHA-256;
- its scope (`central` or `organisation`) matches the target.

**One failure refuses the set before anything runs.** Not even the `migrations` table is created.

On a protected database the following are also refused:
- rollback, reset, refresh, fresh and wipe;
- schema-dump loads.

## Where the code is

| Layer | Path | Role |
|---|---|---|
| Application (pure PHP) | `app/Contexts/Platform/Application/MigrationApproval/` | `MigrationApprovalPolicy` (the rule over the set); `ApprovalManifest` (validated as a whole); `MigrationApprovalGate` (decides for one connection, **fails closed**); value objects `PendingMigration`, `ManifestEntry`, `Violation`, `Verdict`, `GateDecision`, `MigrationScope` |
| Ports | `…/MigrationApproval/Ports/` | `ApprovalManifestSource` (load **after** verifying the signature), `ProtectedDatabaseClassifier` |
| Adapters | `app/Contexts/Platform/Infrastructure/MigrationApproval/` | `SignedJsonManifestSource` + `ManifestSigner` (Ed25519, sodium); `EnvironmentAndMarkerClassifier`; **`ApprovedMigrator`**; `GuardedMigrateCommand`; `GuardedWipeCommand`; `MigrationInventory`, `ManifestBuilder`; `Console/` operator commands; `MigrationApprovalServiceProvider` |
| Evidence tables (D-255) | `database/migrations/2026_11_16_380000_…`, `database/migrations/organisation/2026_11_16_300500_…` | `platform_migration_executions`, append-only (triggers refuse UPDATE, DELETE, TRUNCATE) |
| Configuration | `config/migration_approval.php` | manifest and signature paths; `MIGRATION_APPROVAL_PUBLIC_KEY` |

## How it is wired (and why so)

- **`migrator` → `ApprovedMigrator`.** Laravel itself binds `Migrator::class` to `$app['migrator']`, so both names resolve to the guarded instance.
  - `MigrationApprovalWiringTest` proves this. If a Laravel upgrade dropped that binding, the test would fail.
  - Every route uses this instance: `migrate` with any `--path` / `--database`, `Artisan::call`, the legacy module installer, and provisioning (`OrganisationMigrations`, now typed `ApprovedMigrator`).
- **`ApprovedMigrator::runPending`** approves the whole set, then calls Laravel's `runPending`. This is the **hard layer**, independent of any event.
  - `rollback()` / `reset()` refuse on a protected database.
- **`migrate` → `GuardedMigrateCommand`.** Before Laravel prepares the database, it:
  - refuses a schema dump;
  - handles `--pretend` (allowed, D-256, unless it would create the history table);
  - runs the **early check**.
- **`db:wipe` → `GuardedWipeCommand`.** `migrate:fresh` wipes through it.
- **In a protected *environment*,** Laravel's own `DB::prohibitDestructiveCommands(true)` applies as well.
- **Not events.**
  - `MigrationsStarted` has no file list.
  - Laravel emits `CommandStarting` only when it reroutes console events, which it skips while running unit tests.
  - A guard on either could be absent. Command subclasses and the migrator subclass cannot.

## What counts as protected (D-253)

A database is protected if **either** signal holds:
- **the environment:** it is not exactly `local` or `testing` (an unset `APP_ENV` is `production`);
- **the marker:** the **target** PostgreSQL database has `publicdigit.migration_approval = 'required'`.

**A classifier error counts as protected.** Development and the test suites are unaffected: there the environment is `testing` or `local` and no marker is set.

## Adding a migration that will reach production

1. Write it test-first, as usual.
2. Run `php artisan platform:migrations:manifest --ref=<story or decision> --by="Human Arb Chief" --at=<date>`. It writes the **unsigned** draft.
   - Unchanged files keep their approvals.
   - New or changed files take the given ones.
3. Commit the draft with the migration. **Do not sign.**
   - Developers and AI sessions never hold the key (D-251, D-252).
4. The Human Arb Chief reviews and signs: `php artisan platform:migrations:sign --key=<secret key file outside the repository>`. Commit the `.sig`.
5. **Editing the migration afterwards** changes its hash: back to step 2.

## Classifying a new migration (architecture-based review, 2026-11-18)

The baseline review classifies every manifest entry by **ownership, not date**:
- the authoritative report: `docs/publicdigit/platform/reviews/2026-11-18-g1-4-architecture-based-migration-readiness-review.md`;
- the full inventory: its `…-appendix-inventory.md`.

| Class | Meaning |
|---|---|
| **A** | persistence of a new bounded context (`org_membership*`, `refgeo*`, `identity_*`, organisation set, Adjudication / Contestation / Election determinations) |
| **B** | legacy application model, including old context-folder migrations |
| **C** | primarily transitional |
| **D** | shared platform / infrastructure |
| **E** | owner unresolved |

**Readiness is separate:**
- READY FOR PRINCIPAL REVIEW;
- REVIEW REQUIRED;
- BLOCKED;
- UNVERIFIED.

None of them is a production approval.

**Class L (D-289):** the live Election product's schema is its own class, separate from retired legacy (B).

**Environments (D-289; reconciliation `docs/publicdigit/platform/reviews/2026-11-18-g1-4-migration-environment-reconciliation.md`):**
- Every central migration runs on **one** central database, the Election production database, through one `migrate`.
- A feature "not in production" can therefore still have its tables there.
- Only the organisation set runs elsewhere, through provisioning.

**When you add a migration:**
1. State its owning context, story and decisions in the header.
2. Never write business data in a schema migration (see F-1, PBDIGIT-386).
3. Guard a destructive `down()`: refuse while rows exist, as the Membership S2 migrations do.
4. Keep PostgreSQL-only SQL explicit.
5. Re-draft the manifest (step 2 above). Never sign.

## Testing

```bash
# unit (pure policy, manifest, signatures, classifier, builder): 65 tests
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Platform/Application/MigrationApproval tests/Unit/Contexts/Platform/Infrastructure/MigrationApproval
# wiring and operator commands (database-free)
php -d memory_limit=-1 vendor/bin/phpunit tests/Feature/Platform/MigrationApprovalWiringTest.php tests/Feature/Platform/MigrationApprovalCommandsTest.php
# PostgreSQL proofs (isolated harness: marker, central and organisation paths, no partial effects): 17 tests
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  MEMBERSHIP_PG_EVIDENCE_DIR=<dir> bash scripts/testing/membership-pg.sh --testsuite PlatformPostgres --filter MigrationApprovalPostgresTest
```

**Two kinds of proof:**
- **Refusals:** each PostgreSQL refusal test asserts that nothing changed: no table, no `migrations` row, no execution record, and **no `up()` called** (a sentinel file).
- **Mutation:** 20 mutants, one per guard condition (evidence folder).

## Pitfalls

- **Never check one migration at a time.** The set is approved before the first runs.
- **Never normalise bytes before hashing.** A CRLF checkout is a different file and is refused. `.gitattributes` pins LF for migrations.
- **No production rollback path.** A correction is a new, approved forward migration.
- **A new `new Migrator(...)` in `app/` fails `MigrationApprovalWiringTest`.**
- **Limits** (design §19): the guard cannot stop SQL typed by a database superuser, or edited code on a server. Use separate database roles and controlled deployment (administrator notes).
- **Execution record:** written after Laravel logs each migration, **not atomically** with the DDL (design §15).

## For administrators

See `90_administrator_notes.md`, section **PBDIGIT-359**: the key pair, the public key, markers, the baseline signing, recovery. **Until the Principal accepts this control, do not run `migrate` against any production database.**

**Traceability:** PBDIGIT-359 · D-251 … D-256 · G-4 acceptance condition · PBDIGIT-345 (`OrganisationMigrations`) · PBDIGIT-352.
