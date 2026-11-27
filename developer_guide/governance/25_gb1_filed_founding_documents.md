# 25. GB-1: the filed founding documents (`FiledDocuments`, `FiledDocumentsRecorder`) and the recording-authority binding

**Story:** `PBDIGIT-420` (gate GB-1 of the first working journey) · **Status:** **ACCEPTED for development and test (D-432)**; **merged** into `election-flow-updated` (`ff7adc131`, 2026-11-27).
- **Main-tree verification:**
  - Architecture against the database: only the 4 known failures;
  - Governance + Platform + Organisation + Membership PostgreSQL 547, whose only failures are the 17 pre-existing legacy committee tests (PBDIGIT-421);
  - unit 947, whose only errors are the 13 pre-existing legacy ones (evidence `26`).
- **Production:** locked (D-288).
- **Still disclosed:** Unicode-space equivalence is unverified.

The independent review (ACCEPT WITH CHANGES) was followed up: see "Review follow-up". · **Plan:** `docs/plans/20261127-1900-gb1-governance-filed-documents-plan.md` (approved, **D-431**) · **Decisions:** D-101, D-148, D-288, D-340, D-393, D-395, D-398 TD-1, D-427, D-428, D-431.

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
| **Production** | **locked by the existing D-288 mechanism:** on a protected database the approval gate refuses the migration, because the manifest is unsigned and does not list it (G-4; see below) |
| Who files | **nobody yet.** Founding step 6b (S-6c, plan Rev 2) will call `FileFoundingDocument` from provisioning |
| Uploading documents (HTTP, UI, streaming, PI-16), S-2 resolution documents, reading a document's bytes back | **not built** (out of scope, D-431) |

## Where it fits (Governance, hexagonal)
| Layer | Element | Role |
|---|---|---|
| Domain | `Domain/Organisational/FoundingDocument` | the filed document: `ref` (1–128 non-space characters), `mediaType` (lowercase `type/subtype`), `bytes` (1 byte – 5 MB), `fingerprint` computed from the bytes |
| Domain | `Domain/Organisational/DocumentFingerprint` | D-398 TD-1, `sha256:` + 64 lowercase hex. `ofBytes` computes; `fromString` parses a value that is only ever **compared** |
| Application | `FileFoundingDocument` + `FileFoundingDocumentHandler` | the command. Order: shape and expected-fingerprint format → computed = expected → the store |
| Application | `Ports/FiledDocuments` (**read**, unchanged: `isFiled`) | called **inside** the decision lock by `BootstrapFoundingRegistrarHandler` and `RecordResolutionHandler`, and **before** it by `FoundingRegistrarRecordingAuthority` (`RecordingPipeline` asks the authority outside the lock; review GB1-6) |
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
2. **Every non-dev environment is protected:** any environment except exactly `local` or `testing` is protected, without even probing the database (`EnvironmentAndMarkerClassifier`). An unset `APP_ENV` is `production` by the default in `config/app.php`, which a test checks.
3. **The gate refuses it, at two independent points:**
   - **At loading:** the approval gate as production wires it (`SignedJsonManifestSource` over the repository's paths, a protected classifier) refuses at load time. The repository's manifest is **unsigned** (D-288) and no verification key is deployed (`MA-SIGNATURE`).
   - **In the policy:** even a signed copy of today's manifest would still refuse, because it does not list the migration (`MA-UNLISTED`). A counter-case shows that the same migration, listed with its true hash for organisations, would pass.

   *(Review GB1-5 corrected an earlier "signed manifest" wording.)*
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
- **PostgreSQL** (isolated harness): `tests/Feature/Contexts/Governance/Organisational/FiledDocumentsPostgresTest.php`. **17 tests:** 11 at first (an earlier text said 12; review GB1-8), plus 6 from the review follow-up:
  ```
  MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534… MEMBERSHIP_PG_EVIDENCE_DIR=<dir> bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance
  ```
- **Results** (after the review follow-up):
  - Governance PostgreSQL: 94 OK;
  - unit and the two guards: 21 OK;
  - Platform + Organisation + Membership PostgreSQL: 453, of which **17 legacy committee tests fail identically on the untouched main tree** (pre-existing; PBDIGIT-421);
  - Governance + Platform unit: 947, of which **13 legacy tests error identically on the main tree** (they need a booted Laravel; baseline file `15`).
- **Evidence:** `docs/publicdigit/governance/evidence/2026-11-27-pbdigit420-gb1/`. It holds RED, GREEN, planted faults F1 … F8, regression with the baseline comparisons `11b` and `15`, Architecture, `SHA256SUMS` and the tested-code hashes.

## Review follow-up (2026-11-27)
Report: `docs/publicdigit/architecture/reviews/2026-11-27-pbdigit420-gb1-independent-implementation-review.md`, verdict ACCEPT WITH CHANGES. Every finding was handled test-first:

| Finding | What was done |
|---|---|
| **GB1-1** (major): bytes could reach exception messages and logs | `file()` catches `QueryException` and throws a `RuntimeException` carrying only the reference and the SQLSTATE, **not chained**. A PostgreSQL test (a foreign-key failure) asserts the hex is absent. Planted fault F6 (the exception escaping) is caught |
| **GB1-2** (major): PHP and SQL shape rules disagreed | the rules use the `D` modifier (no final-newline match) and `/u` (UTF-8, character count), and a NUL is refused. Unit cases cover a trailing newline, NUL, invalid UTF-8 and 128 / 129 multibyte characters. A PostgreSQL test shows the command refuses such input before the database |
| **GB1-3:** "Filed" inside a caller's transaction | **refused** (`LogicException`, like `PostgresGovernanceStore::decide`, F-R2), with a test; planted fault F7 is caught. The D-340 test now writes its uncommitted row directly |
| **GB1-4:** the guard could be bypassed | it now forbids `DB::`, `PDO`, `app(`, `resolve(` and `->connection(` in the adapters; planted fault F5 (an inline `DB::connection()`) is caught |
| **GB1-5:** "signed manifest" | wording corrected (unsigned draft); a **gate-level** test added (`MA-SIGNATURE`) |
| **GB1-6:** "all callers inside the lock" | corrected in the port docblock and this guide |
| **GB1-7:** missing tests | added: two sessions filing concurrently (identical → `AlreadyFiled`, other content → `ConflictingContent`, each waiting on the primary key); replay and conflict through the command; no routing context. Planted fault F8 (no `ON CONFLICT`) is caught by 3 tests |
| **GB1-8** (nit): "12 tests" | corrected (11, now 17) |
| **GB1-9** (nit): an empty organisation id reported as `InvalidDocument` | now throws, as in every Governance handler; unit test |
| **GB1-10** (nit): "APP_ENV unset" tested with `''` | a test checks the `config/app.php` default instead |
| reviewer's note: no baseline for the 13 unit errors | baseline file `15`: the identical 13 on the untouched main tree |

**Not verified (stated):** whether PostgreSQL's `\S` and PCRE treat Unicode spaces such as NBSP the same way (it depends on locale). The two rules agree on ASCII whitespace, a trailing newline, NUL and invalid UTF-8.

## Pitfalls
- **Never trust a supplied fingerprint.** Compare it with `DocumentFingerprint::ofBytes`.
- **Do not add a write method to `FiledDocuments`.** Two of its callers run inside the decision lock. Use `FiledDocumentsRecorder`.
- **Never call `file()` inside your own transaction.** It refuses: its "Filed" must be final.
- **Never log a `QueryException` from a filing.** The adapter already turns it into a message without the bytes; do not re-raise the original.
- **Do not bind the ports anywhere else.** The guard fails on purpose.
- **Do not read the bytes inside the decision lock;** `isFiled` reads metadata only.
- **Filing is not a decision:** it does not run in the decision log. The founding registrar is recorded afterwards.

**Traceability:** PBDIGIT-420 · D-101, D-148, D-288, D-340, D-393, D-395, D-398, D-427, D-428, D-431 · I-TDD-02 rev 12 §9.1, §9.4 · technical contract F-12, TC-7 · plan `20261127-1900-gb1-…-plan.md`.
