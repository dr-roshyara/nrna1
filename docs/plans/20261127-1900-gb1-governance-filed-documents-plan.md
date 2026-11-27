# Plan: GB-1 — Governance's filed documents (the `FiledDocuments` adapter and its development/test binding)

**Status:** Rev 1 **APPROVED (D-431, 2026-11-27)**. G-1, G-2 and G-3 are approved as recommended. G-4 is approved on condition: the sufficiency of the D-288 production lock is verified as an acceptance criterion. **Implementation AUTHORISED** for dev/test, test-first, synthetic data only. Not started yet.
**Story:** PBDIGIT-420 (created with this plan) · **Parent:** PBDIGIT-419 (S-6c needs GB-1) · **Master plan:** rev 4 (D-411) gate GB-1, §4

## 1. Objective
Let the founding registrar's records be made **outside tests**, in development and test, for the synthetic pilot organisation (D-427, D-428):
- Governance must be able to answer "is this document filed for this organisation?" from the organisation's own database;
- founding step 6b (S-6c) must have a way to **file** the statutes and the founding decision there.

## 2. Background: discovery (read-only, 2026-11-27, at `2417ce763` / main `c4ea5611d`)
| Area | Found |
|---|---|
| **The port** | `Governance/Application/Organisational/Ports/FiledDocuments.php`: one method, `isFiled(TenantId, string $documentRef): bool` (D-148, "the platform only checks that the documents exist"). There is **no write method** and no value object; the ref is a free string |
| **Callers (all inside the Governance decision lock)** | `BootstrapFoundingRegistrarHandler` (statutes, naming decision → `DocumentNotFiled`); `RecordResolutionHandler` (asserted competence: the statute version); `FoundingRegistrarRecordingAuthority` (S-1, unbound; an unfiled document → `undetermined`) |
| **Implementations** | only the test double `InMemoryFiledDocuments`, which has a test-only `file()`. It is also used by the Governance PostgreSQL tests |
| **Storage** | **no document table anywhere.** Governance organisation-database migrations sit in `Infrastructure/Database/OrganisationMigrations/` (400100 … 400400) and follow these conventions: `organisation_id` references `organisation_identity`, rows are recorded once (triggers), migrations are forward-only, and the database is routed per organisation (`RoutedGovernanceStore`, `RoutedOrganisationConnection`) |
| **Binding** | `GovernanceOrganisationalServiceProvider:22`: "`RecordingAuthorityPort` and `FiledDocuments` are not bound here". The convention elsewhere is "development and test only (D-288)", backed by the production migration lock, **not** by an environment check |
| **Accepted constraints** | **D-340:** a production `FiledDocuments` adapter does **no external I/O inside the Governance decision lock**. **D-101 / D-148:** the organisation's records stay in its own database. **D-166:** provisioning is a technical operation. **DD-3 (D-429):** the platform keeps no document |
| **Design (I-TDD-02 §9.4)** | provisioning **streams the bytes into O's database** as founding records, computing the fingerprint during the write; a mismatch rolls back. This depends on **PI-16 (not executed)**. **No accepted decision fixes the fingerprint format for founding documents** |

## 3. Scope
**In scope:**
- the filed-documents store in the organisation database;
- the `isFiled` adapter (routed, reading only O's database);
- a **write port** for filing, used later by S-6c;
- the development/test provider binding of `FiledDocuments`, and of `RecordingAuthorityPort` → the S-1 `FoundingRegistrarRecordingAuthority`. That second binding is the master plan's literal GB-1 ("so the founding registrar can record outside tests").

**Not in scope:**
- the upload path and PI-16;
- provisioning's call (S-6c);
- any HTTP or UI;
- resolution documents for S-2 (D-391), which consume the same store later;
- production.

## 4. Risk tier
`npm run engineering-path:classify` on the intended paths gives **R2**. Paths assessed:
- `app/Contexts/Governance/Application/Organisational/{Ports/FiledDocuments.php, Ports/FiledDocumentsRecorder.php, FileFoundingDocument.php}` (R2);
- `app/Contexts/Governance/Infrastructure/{Organisational/PostgresFiledDocuments.php, Organisational/RoutedFiledDocuments.php, Database/OrganisationMigrations/…_create_governance_filed_documents.php, …ServiceProvider.php}` (R1);
- `tests/Architecture/GovernanceFiledDocumentsBoundaryTest.php` (R2).

## 5. Design
### Derived (no new decision)
- **The store lives in O's database** (D-101, D-148). It is append-only: a document, once filed, is never changed or deleted (the 400100 convention).
- **`isFiled` reads only O's routed database**, on the same connection the decision lock uses, so there is no external I/O (D-340).
- **"Filed" stays existence-only** for authority purposes (D-148). It **creates no authority**.
- **One store, consumed and extended:** no second document concept (ES-005.4). The existing port is kept; a separate write port is added (interface segregation), so the readers inside the lock never gain a write method.

### Recommended (the Principal decides with the plan)
- **G-1: what a filed document holds in GB-1.** I recommend the reference, the fingerprint, the media type, the byte length and the filing time, **plus the bytes** (`bytea`) in O's database:
  - **why:** the I-TDD-02 design says "filed" means the bytes are in O's database. Storing only metadata would make "filed" a claim nobody can check;
  - **limit:** synthetic documents up to 5 MB;
  - **for the synthetic pilot:** documents are in-process fixtures. The real upload and streaming path (PI-16) stays out of scope.
- **G-2: the fingerprint format.** Reuse D-398 TD-1, `sha256:` followed by 64 lowercase hex characters, computed by the store **from the stored bytes**. This consumes an existing decision rather than inventing one.
- **G-3: who files.** A Governance application command, `FileFoundingDocument(O, documentRef, mediaType, bytes, expectedFingerprint)`:
  - it is called by provisioning in S-6c, acting for O (a technical operation, D-166);
  - it refuses a fingerprint mismatch (I-TDD-02 §9.4, stage 3) and a second filing of the same ref with different bytes;
  - a repeat with identical bytes is idempotent.
- **G-4: the binding.** Follow the repository's existing convention: unconditional binding in the organisational provider, "development and test only (D-288)", production locked by the unsigned manifest. **Do not invent an environment check here.** The S-6a bootstrap lock exists because D-244 (4) forbids production bootstrap claims explicitly; no such rule exists for filed documents.

## 6. Test strategy (RED first, in a worktree)
1. **Unit:** the command validates the ref, the media type, the size and the fingerprint shape, and refuses a mismatch.
2. **PostgreSQL** (isolated harness, organisation database):
   - file, then `isFiled`;
   - another organisation's document never counts;
   - an identical re-file is idempotent; different bytes under the same ref are refused;
   - UPDATE, DELETE and TRUNCATE are refused (trigger);
   - the fingerprint is computed from the stored bytes.
3. **Wiring:**
   - `BootstrapFoundingRegistrar` through the container with a filed statutes and naming decision → recorded;
   - with an unfiled one → `DocumentNotFiled`;
   - `RecordingAuthorityPort` resolves to the S-1 adapter.
4. **Architecture:** `FiledDocuments` adapters import only Governance and Shared, and do no HTTP, file-system or central-database I/O (D-340). A planted fault proves the test bites.
5. **Regression:** the Governance unit and PostgreSQL suites; Architecture with only the 4 known failures.

**Guide:** `developer_guide/governance/25_gb1_filed_documents.md`, plus administrator notes.

## 7. Open questions for the Principal
- **Q-G1:** store the bytes, as recommended (G-1)? Or only reference and fingerprint?
- **Q-G2:** reuse D-398 TD-1 for the fingerprint (G-2)?
- **Q-G3:** include the `RecordingAuthorityPort` binding in GB-1, as the master plan's text says (§3)?

## 8. Task checklist
- [x] Discovery (§2); risk tier R2 (§4)
- [x] Principal: Q-G1 = store the bytes, Q-G2 = TD-1, Q-G3 = include the binding; plan approved; GB-1 go (**D-431**)
- [ ] Acceptance criterion added by D-431 (G-4): verify, with evidence, that the existing D-288 production lock prevents GB-1 from being enabled in production
- [x] RED → GREEN (`333d6ac15`, branch `governance/gb1-filed-documents`); G-4 verified (the D-288 manifest refuses `400500`; the store fails without the table)
- [x] Independent review (ACCEPT WITH CHANGES, `eea2db49f`) → follow-up (`26c0f717a`) → **accepted (D-432)** → **merged (`ff7adc131`)** → main-tree verified. **Plan COMPLETE.**
- **Design notes within the plan:**
  - the database CHECKs that the fingerprint equals the sha256 of the stored bytes (G-2 at the persistence boundary);
  - no domain event, because nothing consumes one;
  - media type checked for shape only, with no allow-list (none decided);
  - filing does not run in the decision log, because it is not a decision.
- [ ] S-6 plan Rev 2 (S-6c, S-6e) can then be written in detail

## 9. Progress
- 2026-11-27: Rev 1 written; awaiting approval.

## 10. Risks
- **Large bytes inside the lock:** `isFiled` reads metadata only, never bytes.
- **Scope creep into the upload path (PI-16):** stated out of scope.
- **Binding `RecordingAuthorityPort`** makes recording possible outside tests. That is intended, for development and test only (D-288 lock).

**Traceability:** D-101, D-148, D-166, D-288, D-340, D-391, D-393, D-395, D-398, D-411, D-427 … D-429 · I-TDD-02 rev 12 §9.1, §9.4 · first-working-journey technical contract F-12, TC-7 · plan `20261127-1730-s6-…-plan.md` · PBDIGIT-419, PBDIGIT-420.
