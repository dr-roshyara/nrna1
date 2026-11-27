# 25. GB-1: the filed founding documents (`FiledDocuments`, `FiledDocumentsRecorder`) and the recording-authority binding

**Story:** `PBDIGIT-420` (gate GB-1 of the first working journey) · **Status:** implemented and tested in worktree branch `governance/gb1-filed-documents`; **awaiting independent review and the Principal's acceptance** (not accepted, not merged) · **Plan:** `docs/plans/20261127-1900-gb1-governance-filed-documents-plan.md` (approved, **D-431**) · **Decisions:** D-101, D-148, D-288, D-340, D-393, D-395, D-398 TD-1, D-427, D-428, D-431.

## Purpose (business)
A party or association is founded on two documents: its **statutes**, and the **decision of its competent body naming the founding registrar** (D-148).
- Before Governance accepts the registrar, it checks that both are **on file in the organisation's own records**.
- Until GB-1, that check existed only in tests, so no founding could be recorded in development or test.

GB-1 adds:
- **the store:** founding documents in each organisation's own database;
- **the filing command:** how they are filed;
- **the bindings:** the read check and the founding-registrar recording authority are now wired outside tests.

**Filing a document records that it exists. It creates no authority** (D-148).

## What works now and what doesn't
| | Status |
|---|---|
| Filing a founding document (bytes, reference, media type, length, fingerprint, time) in the organisation's own database; `isFiled`; identical re-filing; conflict refusal; append-only | **implemented and tested** on PostgreSQL 15 (isolated harness, two real organisation databases) |
| `BootstrapFoundingRegistrar` and `FoundingRegistrarRecordingAuthority` through the container, outside test doubles | **implemented and tested** (the founding registrar is recorded once both documents are filed, and is then recognised) |
| **Production** | **locked by the existing D-288 mechanism:** the migration is not in the signed manifest, so a protected database refuses it (G-4; see below) |
| Who files | **nobody yet.** Founding step 6b (S-6c, plan Rev 2) will call `FileFoundingDocument` from provisioning |
| Uploading documents (HTTP, UI, streaming, PI-16), S-2 resolution documents, reading a document's bytes back | **not built** (out of scope, D-431) |

## Where it fits (Governance, hexagonal)
| Layer | Element | Role |
|---|---|---|
| Domain | `Domain/Organisational/FoundingDocument` | the filed document: `ref` (1–128 non-space characters), `mediaType` (lowercase `type/subtype`), `bytes` (1 byte – 5 MB), `fingerprint` computed from the bytes |
| Domain | `Domain/Organisational/DocumentFingerprint` | D-398 TD-1, `sha256:` + 64 lowercase hex. `ofBytes` computes; `fromString` parses a value that is only ever **compared** |
| Application | `FileFoundingDocument` + `FileFoundingDocumentHandler` | the command. Order: shape and expected-fingerprint format → computed = expected → the store |
| Application | `Ports/FiledDocuments` (**read**, unchanged: `isFiled`) | used inside the decision lock by `BootstrapFoundingRegistrarHandler`, `RecordResolutionHandler` and `FoundingRegistrarRecordingAuthority` |
| Application | `Ports/FiledDocumentsRecorder` (**write**) + `Ports/FilingResult` | kept apart from the read port, so readers in the lock never gain a write method |
| Application | `ApplicationRefusal`: `InvalidDocument`, `FingerprintMismatch`, `DocumentConflict` | the new named refusals |
| Infrastructure | `Organisational/PostgresFiledDocuments` | both ports on ONE organisation database |
| Infrastructure | `Organisational/RoutedFiledDocuments` | the production adapter: asks Platform's published `RoutedOrganisationConnection` on every call |
| Infrastructure | `Database/OrganisationMigrations/2026_11_27_400500_create_governance_filed_documents.php` | `gov_filed_documents`, in the **organisation** migration set. Forward-only |
| Infrastructure | `GovernanceOrganisationalServiceProvider` | binds `FiledDocuments` and `FiledDocumentsRecorder` → `RoutedFiledDocuments`, and `RecordingAuthorityPort` → `FoundingRegistrarRecordingAuthority` |

## How it works
**Filing** (`FileFoundingDocumentHandler::handle`):
1. Build `FoundingDocument` and parse the expected fingerprint. A malformed reference, media type, size or fingerprint → `refused(InvalidDocument)`.
2. The fingerprint **computed from the bytes** must equal the expected one, else `refused(FingerprintMismatch)`. Nothing reaches the store in either case.
3. `FiledDocumentsRecorder::file` returns one of:
   - `Filed` → `recorded([])`. No event is published, because nothing consumes one;
   - `AlreadyFiled` (same reference, same bytes, same media type) → `replayed()`;
   - `ConflictingContent` → `refused(DocumentConflict, ref)`.

**The store** (`PostgresFiledDocuments::file`, one transaction, one statement):
```sql
INSERT INTO gov_filed_documents (organisation_id, document_ref, media_type, content, byte_length, fingerprint)
SELECT ?, ?, ?, doc.content, octet_length(doc.content), 'sha256:' || encode(sha256(doc.content), 'hex')
  FROM (SELECT decode(?, 'hex') AS content) AS doc
ON CONFLICT (organisation_id, document_ref) DO NOTHING
RETURNING fingerprint
```
- **The database computes** the length and the fingerprint from the stored bytes.
- **The table checks both:** `byte_length = octet_length(content)` and `fingerprint = 'sha256:' || encode(sha256(content), 'hex')`.
- If the database's fingerprint differs from PHP's, the transaction is rolled back. A conflicting row is compared (fingerprint and media type) to tell `AlreadyFiled` from `ConflictingContent`.

**Append-only:** `gov_recorded_once()` (from migration 400100) refuses UPDATE and DELETE per row and TRUNCATE per statement.

**Isolation:**
- `organisation_id` references `organisation_identity` (the database's one organisation).
- `RoutedFiledDocuments` refuses any organisation but the routed one (`NotTheRoutedOrganisation`). There is no central copy (D-101).

**No external I/O in the decision lock (D-340):**
- `isFiled` reads metadata only, on the routed connection, which is the same session as the Governance store.
- The PostgreSQL test proves it sees an uncommitted filing in the open transaction.

## The production lock (D-431 G-4): the existing D-288 mechanism, verified
`tests/Architecture/GovernanceFiledDocumentsProductionLockTest.php` checks each link against the real code:
1. **Only through the guarded migrator:** the migration is in the organisation set (`config/organisation_routing.php`), applied only by `OrganisationMigrations` through the approval-guarded `ApprovedMigrator`.
2. **Every non-dev environment is protected:** any environment except exactly `local` or `testing`, including an unset `APP_ENV`, is protected, without even probing the database (`EnvironmentAndMarkerClassifier`).
3. **The manifest refuses it:** the **real** signed manifest (`database/migration-approvals/manifest.json`) does not list the migration, so the policy refuses it (`MA-UNLISTED`). A counter-case shows the same migration, listed with its true hash for organisations, would pass, so the refusal comes from the missing entry.
4. **No table, no answer:** where the set never ran, the store fails (`42P01`) and never answers "filed" (PostgreSQL test).

**No new security mechanism was added.** Listing the migration in the manifest is the Human Arb Chief's signing act alone. The existing story for signing Governance organisation migrations is **PBDIGIT-414**; GB-1's migration belongs to it.

## Administrator notes (development and test only)
- **No new configuration** and no new environment variable.
- **New organisations** get `gov_filed_documents` when their database is prepared (founding step 3, `php artisan platform:prepare-organisation-database <organisation-uuid>`), like every organisation migration.
- **Organisation databases prepared before this migration** do not have the table. This repository has no "apply pending organisation migrations" command for an operational organisation; `--repair` is only for a migration-failed one. **Re-prepare such a development organisation** rather than altering its database by hand.
- **Never in production:** the migration is unsigned, and protected targets refuse it by design (above).
- **Only synthetic documents** (D-428): no real statutes or real people.

## How to use it (for S-6c, the provisioning caller)
```php
$outcome = app(FileFoundingDocumentHandler::class)->handle(new FileFoundingDocument(
    $organisationId,        // the routed organisation (provisioning runs in its OrganisationContext)
    'doc:statutes',         // the reference the founding registrar record will cite
    'application/pdf',
    $bytes,                 // synthetic, 1 byte to 5 MB
    $fingerprintFromApplication,   // I-TDD-02 §9.4: what the application was made with; checked, never trusted
));
// recorded → filed · replayed → already filed with the same content · refused → $outcome->refusal / ->detail
```
Then `BootstrapFoundingRegistrar(…, statutesRef: 'doc:statutes', namingDecisionRef: 'doc:naming', …)` records the registrar, and `RecordingAuthorityPort` recognises them.

## Testing
- **Unit:**
  - `tests/Unit/Contexts/Governance/Domain/Organisational/FoundingDocumentTest.php`: fingerprint, sizes, shapes;
  - `tests/Unit/Contexts/Governance/Application/Organisational/FileFoundingDocumentTest.php`: the order of checks, outcome mapping, nothing filed on refusal.
- **Architecture:**
  - `tests/Architecture/GovernanceFiledDocumentsGuardTest.php`: the read port stays read-only; the adapters do no external I/O; the new Domain and Application files are framework-free; each port is bound exactly once;
  - `tests/Architecture/GovernanceFiledDocumentsProductionLockTest.php`: G-4.
- **PostgreSQL** (isolated harness): `tests/Feature/Contexts/Governance/Organisational/FiledDocumentsPostgresTest.php`, 12 tests:
  ```
  MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534… MEMBERSHIP_PG_EVIDENCE_DIR=<dir> bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance
  ```
- **Results:**
  - Governance PostgreSQL: 88 OK;
  - Platform + Organisation + Membership PostgreSQL: 453, of which **17 legacy committee tests fail identically on the untouched main tree** (pre-existing; PBDIGIT-421);
  - Governance + Platform unit: 942, of which 13 legacy tests error identically on the main tree (they need a booted Laravel).
- **Evidence:** `docs/publicdigit/governance/evidence/2026-11-27-pbdigit420-gb1/` (RED, GREEN, planted faults F1 … F4, regression with the baseline comparison `11b`, Architecture, `SHA256SUMS`, tested-code hash).

## Pitfalls
- **Never trust a supplied fingerprint.** Compare it with `DocumentFingerprint::ofBytes`.
- **Do not add a write method to `FiledDocuments`.** Its callers run inside the decision lock. Use `FiledDocumentsRecorder`.
- **Do not bind the ports anywhere else.** The guard fails on purpose.
- **Do not read the bytes inside the decision lock;** `isFiled` reads metadata only.
- **Filing is not a decision:** it does not run in the decision log. The founding registrar is recorded afterwards.

**Traceability:** PBDIGIT-420 · D-101, D-148, D-288, D-340, D-393, D-395, D-398, D-427, D-428, D-431 · I-TDD-02 rev 12 §9.1, §9.4 · technical contract F-12, TC-7 · plan `20261127-1900-gb1-…-plan.md`.
