# S-3 independent implementation review (PBDIGIT-427)

> Saved verbatim from an independent, read-only reviewer subagent (2026-11-28; it did not write the code); worktree path redacted. Evidence and a recommendation, **not** acceptance (EP-02). Reviewed: branch `organisation/s3-person-record` at `c325faef5` against plan Rev 2 and D-446.


**Verdict: ACCEPT WITH CHANGES.** The slice follows plan Rev 2 and D-446 closely, and S3P-1 … S3P-14 are all honoured in the code. Two defects should be fixed before acceptance: S3I-1 and S3I-2. Neither can produce an invented R, a duplicate record or a number on two records, because the database still enforces those. Both produce wrong outcomes on paths the plan says are decided.

## Findings

| ID | Sev | file:line | Finding | Evidence | Recommendation |
|---|---|---|---|---|---|
| S3I-1 | major | `Infrastructure/People/PostgresPersonRecordRepository.php:114-121` | Unique violations are mapped with `str_contains` over `$e->getMessage()`. Laravel's message contains the SQL with every binding filled in (`QueryException::formatMessage`, vendor `QueryException.php:87`), plus PostgreSQL's DETAIL line with the key values. So caller data such as the name, recording key, member number or origin can contain a constraint name and steer the mapping. Example: a key race where the name is `x org_member_numbers_number_pk` returns `member-number-held-by-another-record` instead of `already-recorded`. Any 23505 error whose data contains `org_person_records_ref_unique` throws `PersonRecordIntegrityFailure`. The `default => AlreadyRecorded` branch also catches any unique constraint added later. | code above; P2's precedent maps one constraint by SQLSTATE only (`PostgresOrganisationTimeZoneRepository.php:102`) | Take the constraint name from the server's first message line, e.g. `/unique constraint "([^"]+)"/` over `errorInfo[2]`. Match names exactly. Send an unknown constraint to the store-unavailable or integrity path, not to `AlreadyRecorded`. Add a PostgreSQL test whose payload contains a constraint name. |
| S3I-2 | major | `Domain/People/PersonRecord.php:25,52`; `RecordPersonHandler.php:57-60`; `AdoptFoundingRegistrarEntryHandler.php:36-47` | The registrar's recording key `adopt:founding:registrar` sits in the same per-organisation unique space as caller keys, and `RecordingKey` accepts it. (a) After adoption, `RecordPerson` with that key returns `already-recorded` with E = `founding:registrar`, which breaks the plan §7 invariant "RecordPerson never yields founding:registrar". (b) Before adoption, `RecordPerson` with that key creates `person:<uuid>`. Every later adoption then hits a key conflict, which is swallowed. `find(registrar)` stays null and the result is `store-unavailable`, permanently and with the wrong label. | traced through the code; no test | Refuse the reserved key in `RecordPerson`, or give the registrar a key outside the caller key space. In Adopt, treat "conflict, and the registrar record still absent" as a fail-closed integrity error. Add tests for both. |
| S3I-3 | minor | `Application/People/ReferenceCompletion.php:54-62` | Any conflict on the R save that leaves R absent is reported as `STORE_UNAVAILABLE`. A stale version caused by a concurrent `SetContactEmail` is therefore reported as store-unavailable by `IssuePersonReference` (`IssuePersonReferenceHandler.php:44`). This is safe and retryable, but mislabelled. | code | Retry once on a stale version, or return `concurrent-change`. |
| S3I-4 | minor | `Published/ContactStatus.php:13`; `PersonCommandOutcome.php:23`; `AdoptFoundingRegistrarEntryHandler.php:49-51` | The closed sets are wider than plan §5.3 and §5.4, and this is not disclosed. The published read gains `unavailable`; it has a sound P2 precedent, but it changes the published contract. `concurrent-change` and `store-unavailable` are added to Set/Assign/Issue/Adopt. `already-adopted` is returned even when R is still pending, so the caller cannot tell the record is waiting. The same holds for `already-recorded`, whose `personRef` is null. | plan:131-144 | Record these as implementation choices in the guide and plan. Consider returning `adopted-reference-pending` whenever R is absent. |
| S3I-5 | minor | `tests/Architecture/OrganisationPersonRecordCallerTest.php:18,31` | The tripwire exempts the whole `Application/People/` directory. S-4's allow-list names exact files (`MembershipAttestedRecordingCallerTest.php:18-21`). A coordinator or any new file placed in `People/`, where S-5 is likely to put one, would escape. Coverage of `app/` and `routes/` is real: planted fault F9 showed it. | code | Allow-list only the five handler files. |
| S3I-6 | minor | tests / guide:91 | Test gaps against plan §7 and the reviewer's list. (1) The "real race" (`PostgresPeopleWiringTest.php:88`) is a staged interleaving in sequence, not two concurrent creates, yet the guide calls it "a real race". (2) No PostgreSQL test of the handler-level key race giving `already-recorded`; it is covered only at store level (`PostgresPersonRecordStoreTest.php:80`) and with doubles. (3) Not tested that `contact_set_at` stays unchanged on a save that only attaches R. (4) `unchanged` is not asserted to save nothing or keep the version. (5) No test for the store failing after Identity has issued R (`ReferenceCompletion.php:63-65`). (6) No test for adopt while the store is down. (7) None for S3I-1 or S3I-2. | test list | Add the tests. Change the guide wording to "a staged race between check and insert". |
| S3I-7 | nit | `Infrastructure/People/IdentityPersonReferences.php:20` | Cites `OrganisationIdentityBoundaryTest`, which does not exist. | grep | Change it to `OrganisationPersonRecordBoundaryTest`. |
| S3I-8 | observation | `PersonRecord.php:63-74` | `AssignMemberNumber` accepts `founding:registrar`. Q-S3-6 fixes only the state at adoption (no number). No decision forbids or allows a number later. | D-446 | Take this to the Principal, or record it as undecided; do not settle it silently. |
| S3I-9 | observation | migration :29-57 | `contact_set_at` is not tied to `contact_email` by a CHECK. Name and `contact_set_by` can be changed by raw SQL (version +1). No decision makes them immutable. The Domain purity guard reads only `use` lines (`BoundaryTest.php:90`). | — | Optional hardening. |

## Checked and found sound
- **Domain:** pure and final. Value objects match Q-S3-1 (`MemberNumber.php:17`), Q-S3-3 ii and Q-S3-4. `record()` refuses the registrar entry. Number set once, R set once, contact refused on the registrar.
- **Application:** DTO commands, no facades or Eloquent, ports only. Exceptions follow the P2 style (`\RuntimeException`, as `CalendarStoreUnavailable`).
- **Migration:**
  - D-413 is enforced by the primary key (org, number). One number per record: unique (org, entry) plus a foreign key.
  - Append-only triggers on both tables, with statement-level TRUNCATE refusal. `TRUNCATE … CASCADE` fires both triggers, and the evidence tests it.
  - The update trigger blocks changes to identity (org, entry, key, origin), makes R set-once (setting R from NULL to a value already used is caught by `org_person_records_ref_unique`), and forces the version up by exactly one, consistent with the repository's `version + 1`.
  - CHECKs cover the origin pair and "registrar has no contact".
  - `contact_set_at` logic is correct: the right-hand side of `SET` reads the old row, so the timestamp moves only when the address changes (`PostgresPersonRecordRepository.php:97`).
- **Concurrency:**
  - Two assignments of different numbers to one record: the second is stale through the version.
  - One number on two records: the primary key refuses it, mapped to number-taken.
  - Create races are mapped or rethrown as `PersonRecordConflict`, never a raw `QueryException`. Reads map `QueryException`/`PDOException` to store-unavailable.
- **RecordPerson ordering:** commit first, then R outside the transaction. Identity down gives `recorded-reference-pending` with no R invented. Identity's own `QueryException`s become `IdentityUnavailable` (`PostgresIssuedReferences.php:53-77`).
- **Identity adapter:** imports only IssueReference, LocalEntryRef and IdentityUnavailable. Ratchet +3 recorded with ceilings 219/286; the inventory rows and totals (105/61) are updated. Composition differs from the plan's expectation (IdentityUnavailable instead of OrganisationPersonRef), and this is disclosed.
- **Bindings:** three bindings, routed store.
- **Published read:** exposes only status and address. No lookup by name or contact. Registrar constant pinned equal to Platform's. E is `person:<uuid>`.
- **Scope:** no changes under Identity, Membership, Platform or `routes/`. Synthetic `.test`/`example.test` data only. The `.test` registrar address is never stored (CHECK plus Domain rule).

## Answers
1. **Plan fidelity.** Q-S3-1 … Q-S3-11 are implemented as decided (Q-S3-8 withdrawn and not touched).
   - `wasMemberNumberEverHeldByAnother` is folded into `findByMemberNumber`; this is justified because the tables are append-only (port :23-24).
   - The extra outcomes are listed in S3I-4.
   - No new business rule, except the open registrar-number question (S3I-8).
   - Planned tests missing: the PostgreSQL handler key race, and a truly concurrent race (S3I-6). The planned faults F1–F9 match the plan's eight, plus F8.
2. **Correctness and failure.** No path invents an R, creates a duplicate record or puts a number on two records. No raw `QueryException` leaks. The defects are S3I-1 (mapping can be steered by data), S3I-2 (reserved key) and S3I-3 (mislabel). Store failure after Identity has issued R returns `recorded-reference-pending`, and the retry is idempotent. An integrity failure fails closed after the commit, as planned.
3. **Database.** All required rules are enforced, and no bypass was found beyond S3I-9. Setting R from NULL to a value already used is refused by the unique constraint.
4. **Hexagonal / DDD.** Sound. The tripwire covers `app/` and `routes/`, but its allow-list is too broad (S3I-5).
5. **Privacy and scope.** Sound: data minimisation, E opaque, no lookup by name or contact, no changes outside Organisation.
6. **Tests.** The RED claims are plausible: 01 shows class-not-found for 18 + 28 tests, 03 shows 19 failing before the Infrastructure existed. The planted faults show what they claim: F1, F3 and F4 were caught only on PostgreSQL, as stated. Gaps are listed in S3I-6.
7. **Guide and evidence.** Accurate apart from "a real race" and the undisclosed outcome additions. The hash claim reproduces: `git diff 95bfc46a4 c325faef5 -- app tests config database resources routes | sha256sum` gives `88359cb4…feb0`, the same as for b7d2efb76, so the docs commit changed no code. `sha256sum -c SHA256SUMS`: all 7 OK.

## What I ran (in `<worktree>`)
- Unit People: **OK (46 tests, 149 assertions)**.
- Architecture (Caller, Boundary, Ratchet): **OK (27 tests, 1559 assertions)**.
- `sha256sum -c` in the evidence folder: 7/7 OK.
- The hash recomputation above.
- Read-only git diff/grep.
- I did not run the PostgreSQL harness or any migration; for those I relied on evidence 03 and 06.
