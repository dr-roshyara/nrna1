# 04. S-3: the Organisation person record, member number and contact

**Story:** PBDIGIT-427 · **Status:** implemented and tested on branch `organisation/s3-person-record`; independent implementation review **ACCEPT WITH CHANGES** (`docs/publicdigit/architecture/reviews/2026-11-28-pbdigit427-s3-independent-implementation-review.md`), findings S3I-1 … S3I-7 fixed test-first under **D-447**; **accepted for development and test (D-448)**; **merged (`509256d3b`) and verified in the main tree**; development and test only (D-288) · **Plan:** `docs/plans/20261128-1124-s3-organisation-person-record-tactical-design-plan.md` (Rev 2, approved **D-446**) · **Decisions:** D-75, D-101, D-102, D-113, D-179, D-354, D-387 … D-389, D-392, D-413, D-414, D-433 Q-5, D-446, D-447.

## Purpose (business)
A party joins with its member register. Before the import (S-5) can bring those members in, the Organisation needs **its own record of each person** (D-101):
- an **organisation-local member number**, used to correspond a register row to a person and never reused (D-392, D-413);
- a **contact e-mail**, which is the address the newsletter (S-7) will use, never the login address (D-354, D-179);
- the name and the import origin.

Each record is linked to the reference **R** that Identity alone issues for it.

## Where it fits (Organisation, hexagonal)
| Layer | Element | Role |
|---|---|---|
| Domain (pure PHP) | `Domain/People/PersonRecord` | the aggregate: the per-record rules (one number, assigned once; R set once; registrar adopted, no contact) |
| Domain | `MemberNumber`, `PersonEntry`, `PersonName`, `ContactEmail`, `ImportOrigin`, `IssuedPersonRef`, `RecordingKey`, `ContactSource` | value objects |
| Application | `RecordPerson`, `IssuePersonReference`, `SetContactEmail`, `AssignMemberNumber`, `AdoptFoundingRegistrarEntry` (+ `…Handler`) | the commands (DTOs) and their handlers; outcomes `PersonCommandOutcome`, result `PersonCommandResult` |
| Application (internal) | `ReferenceCompletion` | asks Identity for R **after** the record's commit, and stores it |
| Application (ports) | `PersonRecordRepository`, `PersonReferences`, `PersonEntryGenerator` | Organisation's own ports |
| Application (published) | `Published/PersonContactQuery` → `ContactAnswer` (`ContactStatus`) | "the contact for R", for the newsletter |
| Infrastructure | `People/PostgresPersonRecordRepository`, `RoutedPersonRecordRepository` | the store in the routed organisation's own database |
| Infrastructure | `People/IdentityPersonReferences` | `PersonReferences` answered by Identity's `IssueReference` (consumer-owned port) |
| Infrastructure | `People/UuidPersonEntryGenerator` | opaque `person:<uuid>` entries |
| Infrastructure | migration `OrganisationMigrations/2026_11_28_500200_create_organisation_person_records.php` | `org_person_records`, `org_member_numbers` |
| Wiring | `OrganisationServiceProvider` | three bindings added beside P2's |

## The rules, and where each is enforced
| Rule | Decision | Enforced by |
|---|---|---|
| A member number belongs to at most one record **for all time** | D-413 | `org_member_numbers` primary key (append-only: no UPDATE, DELETE or TRUNCATE) and the handlers' check |
| At most one number per record; assigned once to a record without one; never changes | D-446 Q-S3-10 | `PersonRecord::assignMemberNumber`; `org_member_numbers_one_per_record` + foreign key |
| Number shape: 1–64 printable ASCII, exact equality (`007` ≠ `7`) | Q-S3-1 | `MemberNumber`; CHECK `org_member_numbers_shape` |
| A record may have no number, no name, no contact, no origin | Q-S3-2, Q-S3-3 | the aggregate; nullable columns; origin both-or-neither CHECK |
| Every create carries the caller's idempotency key; the same key or origin returns the same record | S3P-5 | `RecordingKey`; unique `recording_key`, unique origin |
| R is requested **after** the commit, outside the transaction; Identity down → the record waits; no R invented | D-389; Q-S3-4 | `ReferenceCompletion`; `recorded-reference-pending`; retry with `IssuePersonReference` |
| R is set once; one R per record | Q-S3-4 | `attachPersonRef`; trigger `org_people_record_update`; unique `person_ref` (a collision fails closed: `PersonRecordIntegrityFailure`) |
| Records are never deleted; identity (entry, key, origin) never changes | S3P-7 | triggers (row DELETE and statement TRUNCATE refused; update trigger) |
| The contact is replaced in place; only the change marker (`contact_set_by`, `contact_set_at`) is kept | Q-S3-7a | `setContactEmail`; repository `UPDATE … contact_set_at` |
| The registrar's entry `founding:registrar` is **adopted** (same R Identity already issued), never recorded; it carries no contact | D-433 Q-5; Q-S3-6, Q-S3-11 | `PersonRecord::adoptFoundingRegistrar`; CHECK `org_person_records_registrar_no_contact` |
| The registrar's recording key `adopt:founding:registrar` is **reserved**: RecordPerson refuses it before any lookup; an adoption conflict that leaves no registrar record fails closed | D-447 (S3I-2) | `RecordPersonHandler`; `PersonRecord::record`; `AdoptFoundingRegistrarEntryHandler` |
| The registrar's record may be given a member number, **assigned once** like any record (for S-5's correspondence decision, D-414 (ii)) | D-447 (1) | `AssignMemberNumber` (unchanged rules) |
| A database refusal is mapped from the **server's** constraint name (its first error line), matched exactly; an unknown unique rule fails closed — payload text can never steer it | D-447 (S3I-1) | `PostgresPersonRecordRepository::violatedConstraint` |
| E is opaque (`person:<uuid>`), never the number, name or origin (Identity stores E centrally) | S3P-13, D-101 | `UuidPersonEntryGenerator`; PostgreSQL test |
| No lookup by name or contact | D-75, D-388, D-392 (10) | the port has none; architecture guard |
| Nothing calls the commands until S-5 | Q-S3-9 | `tests/Architecture/OrganisationPersonRecordCallerTest.php` (scans `app/` and `routes/`) |
| Organisation reaches Identity only through the adapter | Q-S3-5 | `OrganisationPersonRecordBoundaryTest`; ratchet entries under D-446 |

## How it works
```php
// S-5 (later) records a register row:
$result = $handler->handle(new RecordPerson($organisation, 's5:run-7:row-17', 'Synthetic Person', '007', 'person@example.test', 'pkg-001', 'row-17'));
// $result->outcome: Recorded (with $result->entry and $result->personRef)
//                   | RecordedReferencePending (committed; retry IssuePersonReference later)
//                   | AlreadyRecorded (same key or origin: the same record) | MemberNumberHeldByAnotherRecord (D-413)
//                   | InvalidInput | StoreUnavailable (nothing written)
```
`RecordPersonHandler` takes these steps:
1. Validate the shape.
2. Look the record up by its key, then by its origin.
3. Refuse a number already held by another record.
4. Insert with a fresh E.
5. Map a concurrent writer's win to the decided outcome.
6. **Then** call `ReferenceCompletion`, which asks Identity for R and stores it with an optimistic version. If that save loses to a concurrent change, it re-reads and **retries once**. If it loses again, the outcome is `concurrent-change` (S3I-3).

**The published read (S-7, later):**
```php
$answer = app(PersonContactQuery::class)->contactFor($organisation, $personRef);
// ContactStatus::Contact ($answer->address) | NoContact | UnknownPerson | Unavailable (never read as "no contact")
```
- It returns the address only.
- It is listed in `published-language.json` by its first consumer (D-408).
- The consumer keeps no master copy (D-354).

## Outcomes beyond the plan's lists (implementation choices, disclosed — S3I-4)
- **The published read** has a fourth answer, `unavailable`, following P2's precedent: a store that cannot answer is never "no contact". This widens the published contract that S-7 will consume.
- **The commands** add `store-unavailable` (Set, Assign, Issue, Adopt) and `concurrent-change` (Set, Assign, Issue).
- **Adoption** returns `adopted-reference-pending` whenever R is still missing, including on a replay.
- **`already-recorded`** keeps its meaning, "nothing new written". When the existing record still waits for R, its `personRef` is null, and the caller retries with `IssuePersonReference`.

## Organisation isolation
- The routed store answers only for the routed organisation (`NotTheRoutedOrganisation` otherwise).
- The schema refuses another organisation's rows: the `organisation_identity` foreign key.

## Administrator instructions
**None for development and test.** There is no new runtime setting. The migration runs through the existing organisation migration runner (Platform's `OrganisationMigrations`), as P2's did. Production stays locked (D-288). A production migration would also need PBDIGIT-414's approval-manifest work.

**Before any real personal data:** a retention and erasure decision is required (D-446 Q-S3-7b). It must account for the append-only tables (S3P-8).

## Testing
- **Unit** (`tests/Unit/Contexts/Organisation/People/`), 46 tests:
  - the value objects and the aggregate (18);
  - the commands, against in-memory doubles that enforce the store's rules and can stage a concurrent writer (24);
  - the published read (4).
- **PostgreSQL** (`tests/Feature/Contexts/Organisation/People/`), 19 tests:
  - the store's round trip and the mapping of each refusal;
  - every database rule against direct SQL, asserted by SQLSTATE and constraint name;
  - the production wiring, with Identity's real `IssueReference`;
  - adoption returning the same R Identity already issued;
  - a **staged** race on one number: a rival commits between the handler's check and its insert, in sequence. It is not two truly concurrent sessions (S3I-6);
  - routing;
  - the contact read.
- **Architecture:** the caller tripwire; the boundary guards (6); the ratchet (+3, 219 / 286).
- **Planted faults F1–F9, each caught and restored** (evidence 05). F1, F3 and F4 were caught only by the PostgreSQL suite.
- **Review follow-up (D-447)** (evidence 08–12):
  - **Unit, +11 (57):** the reserved key (3 + a Domain test), the raced R save (retry, then `concurrent-change`), a pending replay, "unchanged" writes nothing, the store failing after Identity issued R, adoption while the store is down, and the registrar's number (D-447 (1)).
  - **PostgreSQL, +3 (22):** payload text cannot steer the mapping (S3I-1), a staged key race through the handler, and an R-only save keeps the contact marker.
  - **RED first** for S3I-1, S3I-2, S3I-3, S3I-4 and S3I-5. The tripwire gap was shown with a probe coordinator inside `People/`. The other new tests pinned paths that were already correct.
  - **Planted faults F10 and F11** were caught.

```
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation/People
php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Architecture/OrganisationPersonRecordCallerTest.php tests/Architecture/OrganisationPersonRecordBoundaryTest.php tests/Architecture/ArchitectureRatchetTest.php
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534… MEMBERSHIP_PG_EVIDENCE_DIR=<dir> bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Organisation/People
```

## Pitfalls
- **Never add a lookup by name or contact address** to the port. That would be a matching mechanism (D-392 (10)).
- **Never ask Identity for R inside a store transaction.** Identity's store is central, so no transaction spans both.
- **Never treat `Unavailable` from the contact read as "no contact".**
- **Never derive E from personal data.** Identity keeps E centrally.
- **The S-3 commands have no caller yet.** S-5's coordinator is added to the tripwire deliberately when it is authorised.

## Disclosed limits
- **A reused recording key with a different payload** returns the existing record. The key is the caller's identity for "this create", so a mismatch is the caller's error. It is not detected.
- **The test doubles** mirror the database rules. The PostgreSQL tests prove the real ones.
- **The single harness deprecation** is the pre-existing one seen in every harness run.
- **S3I-9 (an observation, not changed):** `contact_set_at` is not tied to `contact_email` by a CHECK. Raw SQL could change the name or `contact_set_by` (the version moves on). No decision makes them immutable.
- **The constraint mapping relies on PostgreSQL's message format** (`ERROR:  duplicate key value violates unique constraint "…"`). If the format ever changes, every unique refusal fails closed as an integrity failure; none is silently mis-mapped.

**Traceability:** PBDIGIT-427 · D-75, D-101, D-102, D-113, D-179, D-354, D-387 … D-389, D-392, D-413, D-414, D-433 Q-5, D-446, D-447 · plan Rev 2 §5, §7 · reviews S3P-1 … S3P-14, S3I-1 … S3I-9.
