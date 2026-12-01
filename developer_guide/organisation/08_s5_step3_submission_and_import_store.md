# 08: S-5 Step 3.0 to 3.2: lock premise, package submission and Organisation's import store

> **Status:** Steps 3.0, 3.1 and 3.2 of S-5 (PBDIGIT-433), implemented test-first on branch `organisation/s5-thin-import-coordinator` under D-459 (plan Rev 2.1). Development and test only.
> - **Awaiting the Principal's review of Step 3.2.**
> - Steps 3.3 (the run lock), 3.4 (the holdings adapter) and 3.5 are **not authorised by this step**.
> - Steps 3.0 and 3.1 shipped with evidence but without a guide. This guide covers them too.
>
> **Current status (2026-12-01, Step 3.5 close-out audit, D-468):** Steps 3.0 to 3.2 **accepted** (Step 3.2: D-460). The status lines above are kept as written at the time. Step 3 as a whole awaits its close-out review; Steps 4 to 9 are not authorised.

## Purpose
An organisation submits one register package P. Organisation does the following:
- computes fp(P) itself;
- validates every row against its own records;
- builds the ONE validation snapshot V;
- computes fp(V);
- keeps all of it in **its own database**, immutable.

The competent organ later attests (P, fp(P), V, fp(V), reference date, version) through Governance. Execution (Steps 4 and later) will read P and V back. It will trust them only after recomputing both fingerprints.

## Where it fits
| Piece | Layer |
|---|---|
| `SubmitRegisterPackage`, `SubmitRegisterPackageHandler`, `SubmissionReceipt`, `SubmissionOutcome` | `App\Contexts\Organisation\Application\Import` |
| Ports `ImportStore`, `StoredSubmission`, `NumberHoldings`, `PackageFingerprint`; exceptions `ImportStoreConflict`, `ImportStoreIntegrityFailure`, `ImportStoreUnavailable` | `App\Contexts\Organisation\Application\Import\Ports` |
| `PostgresImportStore`, `RoutedImportStore` (and Step 2's `JcsPackageFingerprint`) | `App\Contexts\Organisation\Infrastructure\Import` |
| Migration `2026_11_30_500300_create_organisation_import.php` | Organisation's **organisation-database** migration set (applied by Platform's `OrganisationMigrations`; never central) |
| Bindings `PackageFingerprint → JcsPackageFingerprint`, `ImportStore → RoutedImportStore` | `OrganisationServiceProvider` |

## Design decisions
| Decision | Source |
|---|---|
| **Step 3.0:** the run lock is a **session** advisory lock. Laravel **silently reconnects** after a lost backend, and the lock is lost with it. The only way to detect that is "held by `pg_backend_pid()`" in `pg_locks`. Step 3.3 must check it on the same connection immediately before each protected write. | caveat A, D-459; evidence 08 |
| The command has **no fingerprint field**. Organisation computes fp(P); a supplied value is never trusted. | S5S2-8, D-398 |
| **One snapshot per package.** Re-submitting the same content returns the stored P and V unchanged and never re-validates. The same id with other content is refused (`package-content-differs`). | D-455, D-388 |
| The **snapshot id is an identifier only**. The submitter names it (like the package id). It is inside fp(V), stored, returned, never interpreted, and never replaced by a re-submission. | plan §6.1; Principal review of Step 3 |
| **Immutable and append-only at database level**: UPDATE, DELETE and TRUNCATE are refused on both tables. | D-388; S-3's trigger precedent |
| **Complete at commit**: a deferred constraint trigger refuses any package whose rows are not exactly positions 0..row_count-1. A package, its rows and its snapshot are stored together or not at all, and no row is ever added later. | Step 3.2 (atomicity) |
| **Reading recomputes both fingerprints** and fails closed on any difference. | plan §6.1 step 2; D-459 |
| **Isolation:** the organisation's own database, an FK to `organisation_identity`, and the routed connection asked on every call. | D-233, D-339; S-3 pattern |
| Holdings come from Organisation's own person records (`NumberHoldings`; adapter in 3.4). A failure propagates and is never read as "nobody holds it". | D-392, S-3 |

## How it works

### Submission (3.1)
`SubmitRegisterPackageHandler::handle` runs these steps in order:
1. build P (refused → `package-refused`, nothing read or stored);
2. compute fp(P);
3. look up a stored P by id: the same fp(P) gives `AlreadySubmitted` with the stored values; another fp(P) gives a refusal;
4. read the holdings;
5. validate;
6. build V (refused → `snapshot-refused`);
7. compute fp(V);
8. save. If a concurrent save conflicts, re-read and continue as in step 3.

### The tables (3.2)
```text
org_import_packages      (organisation_id, package) PK · FK organisation_identity
                         reference_date, package_fingerprint, row_count, snapshot, validation_version, snapshot_fingerprint
org_import_package_rows  (organisation_id, package, position) PK · UNIQUE (…, row_id) · FK → org_import_packages
                         row_id, member_number, name, start_date, term_end, contact_email   (exactly as submitted)
                         outcome ∈ {importable, importable-projected-lapsed, held, refused}, reason
```
- **Triggers:**
  - `*_kept` and `*_no_truncate` both run `org_import_recorded_once()`, which raises "… is recorded once and never changed or removed (D-388)".
  - `*_complete` is a `CONSTRAINT TRIGGER … DEFERRABLE INITIALLY DEFERRED` that runs `org_import_package_complete()` at commit.
- **Row identifier:** the column is `row_id`, not `row`, because `ROW` is an SQL keyword.

### Saving
`PostgresImportStore::save` does three things in order.

1. **It refuses before writing** (`ImportStoreIntegrityFailure`) when any of these holds:
   - V is not bound to this P and fp(P);
   - a supplied fingerprint is not the one the content gives;
   - a row value contains a NUL character.

     PostgreSQL text cannot hold NUL. libpq passes text parameters NUL-terminated, so the save would succeed with a cut value. This was observed in this step's first GREEN run.
2. **It writes P and its rows in ONE transaction:**
   - a duplicate key on `org_import_packages_pk` becomes `ImportStoreConflict`. The constraint is read from the server's first message line, never by searching the whole message (S-3's S3I-1).
   - any other unique rule becomes an integrity failure;
   - any other database error becomes `ImportStoreUnavailable`, with the database error kept as `previous`.

### Reading
`PostgresImportStore::find` checks, in order:
```php
// row count, positions 0..n-1, validation version == RegisterValidation::VERSION  → else ImportStoreIntegrityFailure
$package  = RegisterPackage::submit($head->package, $head->reference_date, ...rows as PackageRow);
$snapshot = ValidationSnapshot::of($head->snapshot, $package, $head->package_fingerprint, $outcomes);
// Domain refusal (RegisterPackageRefused / ValidationSnapshotRefused) or unknown outcome → integrity failure
// fp(P) recomputed !== stored → integrity failure; fp(V) recomputed !== stored → integrity failure
```
**The explicit validation-version check matters.** `ValidationSnapshot::of` always stamps this code's version. A stored `organisation-import/v2` would otherwise be rebuilt as v1, and fp(V) would still match. Planted fault F3 proves that only this check catches it.

## How to use or extend
- **In production code,** take the port `ImportStore`; it resolves to `RoutedImportStore`. Call it only inside a routed operation (`EstablishOrganisationContext`). Any other organisation, or a call outside routing, raises `NotTheRoutedOrganisation`, and nothing is read or written.
- **In tests:** use `ImportPostgresTestCase`. It gives two real migrated organisation databases on the throwaway harness, `route($organisation)`, and the golden package and snapshot.
- **A new field or rule** means a new validation version and a new migration. Never update stored rows: they are append-only by design.

## Testing
Run on the isolated harness only:
```bash
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534… MEMBERSHIP_PG_EVIDENCE_DIR=<dir> \
  bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Organisation/Import
```
- **`PostgresImportStoreTest`** covers:
  - the schema;
  - the golden round trip through the routed store;
  - row order;
  - the conflict;
  - isolation in both directions;
  - the routed refusal;
  - the foreign-organisation FK;
  - nine forbidden changes;
  - an added row and a package without rows;
  - atomicity (a planted database fault on the second row);
  - NUL;
  - three incoherent saves and a snapshot of another package;
  - sixteen tamper cases below the triggers;
  - an unreachable store.
- **`PostgresSubmitRegisterPackageTest`** runs Step 3.1's handler over the real store.
- **The tamper helper** writes with `SET LOCAL session_replication_role = replica`. Only the harness superuser can do that, and the application cannot.

## Pitfalls
- **Never add `row` as a column name,** and never send several SQL commands in one prepared statement (the tamper helper takes a list instead).
- **The deferred completeness trigger fires at commit.** An autocommit insert of a package alone is refused at once.
- **A consistent forgery is not detected here.** Someone who rewrites content and both stored fingerprints together passes the recompute. Detecting it is the attestation's job: C-1 compares the attested fingerprints at execution (Step 4 and later).
- **Personal data:** names and e-mails stay in P permanently (S5P-15). Synthetic `.test` data only, until the retention and erasure decision.

**Traceability:** PBDIGIT-433 · D-388, D-392, D-398, D-446, D-455, D-457, D-458, D-459 · plan `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md` §6.1, §6.2 · evidence `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/08…10`.
