# 14: The migration-approval control (PBDIGIT-359): how it will be built (DESIGN, not implemented)

**Status:** design APPROVED 2026-11-16 (D-251 … D-256). Implementation in steps:

| Step | What | Status |
|---|---|---|
| P2-a | policy, manifest, gate (`Application/MigrationApproval/`); `ManifestSigner`, `SignedJsonManifestSource`, `EnvironmentAndMarkerClassifier` (`Infrastructure/MigrationApproval/`) | implemented 2026-11-16; 59 unit tests |
| P2-b | `ApprovedMigrator`, provider wiring, command guards | next |
| P2-c | execution records (D-255), organisation path, PostgreSQL proofs | after P2-b |
| P2-d | key, manifest and sign commands; administrator notes | after P2-c |
Design: `docs/publicdigit/architecture/reviews/2026-11-16-platform-migration-approval-control-design.md`.

## What it does

On a protected database, Laravel runs a migration only if three things hold:
- it is listed in the signed approval manifest;
- its bytes match the approved SHA-256;
- the manifest's signature verifies.

Otherwise **nothing runs**, not even the approved migrations before it in the batch.

## Where things will live (owner: Platform)

| Piece | Path (planned) |
|---|---|
| manifest and signature | `database/migration-approvals/manifest.json`, `manifest.json.sig` |
| policy and value objects (pure PHP) | `app/Contexts/Platform/Application/MigrationApproval/` |
| ports | `ApprovalManifestSource`, `ProtectedDatabaseClassifier` |
| Laravel adapters | `app/Contexts/Platform/Infrastructure/MigrationApproval/`: `ApprovedMigrator` (extends `Migrator`), `SignedJsonManifestSource`, `EnvironmentAndMarkerClassifier`, `MigrationApprovalServiceProvider` |

**Wiring:**
- `extend('migrator')` returns `ApprovedMigrator`, and `alias('migrator', Migrator::class)`;
- `DB::prohibitDestructiveCommands()` when protected;
- a `CommandStarting` listener blocks schema-dump loads.

## Why the migrator, not an event

`MigrationsStarted` does not carry the file list, and it is dispatched only if a dispatcher exists, so a guard built on it would fail open. Every route uses the `migrator` singleton:
- `migrate` with `--path`, `--database` or `Artisan::call`;
- organisation provisioning (`OrganisationMigrations::apply`).

So the singleton is the one place to guard.

## Central and organisation paths

- **Central:** `migrate` → `ApprovedMigrator::runPending` checks the whole pending set against `scope: central`.
- **Organisation:** `OrganisationMigrations::apply` first applies its own guard (never the central database), then the approval guard checks against `scope: organisation`. A refusal means `ProvisioningFailed`, and the organisation stays unroutable.

## What counts as protected

Either signal makes a database protected:
- `APP_ENV` is not `local` or `testing` (unset means production, which is protected);
- the target database carries `publicdigit.migration_approval = 'required'`.

Your local and test databases behave exactly as today.

## Before adding a production migration (once implemented)

1. Write the migration test-first, as usual.
2. Add a manifest entry: name, scope, `sha256sum <file>`, and the approval ref. **Leave it unsigned.**
3. The Principal reviews the migration and signs the manifest. **Never sign or self-approve as a developer or an AI session.**
4. **Any later edit to the file needs a new hash and a new signature.**

## Testing (planned)

The tests M-01 … M-21 are in design §16:
- **Unit:** the policy, the manifest validation, sodium signatures.
- **Feature:** the container, the commands and the prohibitions.
- **PostgreSQL:** the isolated harness, a real marker, a real organisation connection, "three pending, the third unlisted: none applied".

## Pitfalls

- **Don't check one migration at a time.** A batch would then be half-applied.
- **Don't normalise line endings before hashing.** The bytes are the approval.
- **Don't add a rollback path for production.** A correction is a new forward migration.
- **The guard does not stop `psql` as superuser.** Separate database roles are an infrastructure measure (design §19).

## For administrators

**Today, until this control is implemented and accepted: do not run `php artisan migrate` against any production database.** After implementation, the setup steps are:
- the public key;
- the database marker;
- two database roles.

They will be written in `90_administrator_notes.md`; there is nothing to configure now.

**Traceability:** PBDIGIT-359 · G-4 acceptance condition · design 2026-11-16 · PBDIGIT-345 (`OrganisationMigrations`) · PBDIGIT-352.
