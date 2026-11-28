# Plan: S-3 — the Organisation person record, member number and contact (tactical design)

**ACCEPTED Rev 2; IMPLEMENTATION AUTHORISED (D-446, 2026-11-28):** all recommended answers adopted (Q-S3-1 a, Q-S3-2 a, Q-S3-3 a/ii, Q-S3-4 a, Q-S3-5 a, Q-S3-6 a, Q-S3-7a a, Q-S3-7b, Q-S3-9 a, Q-S3-10 a, Q-S3-11 a). *(Originally: CANDIDATE.)*
**Rev 2 (2026-11-28):** revised after the independent review (`docs/publicdigit/architecture/reviews/2026-11-28-pbdigit427-s3-plan-independent-review.md`, APPROVE WITH CHANGES; S3P-1 … S3P-14 all accepted, see §13). Rev 1: `fb7c70c34`.
**Story:** PBDIGIT-427 · **Inventory:** `docs/publicdigit/architecture/reviews/2026-11-28-pbdigit427-s3-canonical-discovery-inventory.md` · **Order:** step 2 of D-442 (after GB-4, accepted D-444) · **Master plan:** S-3, A-7, A-8 (`docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md`; its S-3 / GB-3 wording is stale, see PBDIGIT-424 item 13).

Engineering briefing: 4a871d5c83344fe88472c360bdd50890 (refused: UNRESOLVED_PATH; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Organisation/Application/PersonRecord.php --task "S-3 person record")

**How the briefing shapes this plan.** The pilot package maps no Organisation code path, so the briefing was refused. **No architectural answer is invented.** Every rule below cites a decision, or the inventory's file:line evidence. Everything the records leave open is a numbered question in §6.

**Risk tier: R2 (EP-01 plan required)**, from `npm run engineering-path:classify` over the intended paths (§8):
- R2: the Organisation Domain and Application files and the architecture guard.
- R1: the migration, the provider, the Infrastructure adapters.
- R0: ordinary tests.

## 1. Objective
Give the Organisation context **its own record of each person** (D-101), holding the minimum S-5 and S-7 need:
- an organisation-local **member number** (D-392, D-413);
- a **contact e-mail** (D-354);
- the person's **name**;
- the **import origin**.

Each record is linked to the Identity reference R that Identity issues for it (`IssueReference(O, E) → R`).

**Business value:**
- **S-5 (the import):** can correspond a register row to a person record by member number, and hold what it cannot correspond (D-392 (4), D-414).
- **S-7 (the newsletter):** can reach a member at the contact address, never the login address (D-354, D-179).

## 2. Background: what is already decided (consumed, never re-decided)
| Rule | Source |
|---|---|
| Organisation owns its record of each person (name, contact details, address as supplied), kept within the organisation | D-101 |
| Identity verifies only the **login** address; contact addresses stay in Organisation's profile; only account-security notices go to the login address | D-102, D-179 |
| The newsletter address is the profile's contact address, read **only through a published Organisation interface**; Communication keeps no master copy | D-354 |
| The member number is an Organisation-local attribute of the person record. It is not a global id, a `PersonRef`, a Membership id, a matching key or merge authority. Safeguards (1)–(10): never auto-merge; Held when missing, ambiguous, conflicting or unreliable; valid syntax ≠ reliable; no other matching mechanism | D-392 |
| A member number belongs to at most one person record **for all time**; never reused; a row whose number was ever held by a different record is Held. *(This decides the number → record direction only. Whether a record may change or add its number is **not** decided: Q-S3-10.)* | D-413 |
| Held rows: data problems only by a new attested package; correspondence by the founding registrar's audited, challengeable decision (format: an S-5 item); no merging | D-414 |
| Organisation coordinates the import and owns person records and contacts; it writes no other context's facts; it uses their published ports (how the Identity call meets this: Q-S3-5) | D-389 |
| `PersonRef` is opaque and per organisation; **only Identity resolves it** (to a Person) | context map `docs/publicdigit/architecture/context-map.md:373` |
| The registrar's correspondence-decision record and its format belong to S-5 (consumed, not asked) | D-414 |
| Identity alone issues `PersonRef` (R); an unregistered person still gets R, without a Person | D-392 (5), D-113 |
| The founding registrar's entry E is the fixed, opaque `founding:registrar`; **S-3 must adopt it**, not create a second. The registrar's `.test` address "is used only to deliver the code and is **never stored**" | D-433 Q-5 |
| No linking by e-mail or name | D-75 |
| Synthetic data only, `.test` addresses, no Art. 9 data, in the pilot | D-427, D-428 |
| Organisation data lives in the organisation's own database (routed) | D-164 pattern; PL-13 P2 (D-424) |

**Existing code to consume** (inventory §B):
- **`IssueReference::issue(TenantId, LocalEntryRef): OrganisationPersonRef`** (`app/Contexts/Identity/Application/IssueReference.php:16-26`):
  - idempotent per (O, E);
  - throws `IdentityUnavailable`;
  - `LocalEntryRef` is 1–128 non-space characters, opaque to Identity;
  - R is 32 lower-case hex;
  - Identity has **no R → E lookup**.
- **Platform's consumer-owned-port precedent:** `Platform/Application/Ports/RegistrarReferences.php`, with adapter `Platform/Infrastructure/IdentityFoundingRegistrar.php`. It is baselined in the architecture ratchet.
- **PL-13 P2's Organisation persistence skeleton** (D-424, merged `c18cdf2e1`):
  - `app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/`;
  - `OrganisationServiceProvider`, which says "S-3 … adds its own bindings here later";
  - routed repositories through Platform's `RoutedOrganisationConnection`;
  - append-only triggers;
  - an `organisation_identity` foreign key.
- **Do not consume:** the legacy `members.membership_number` and `App\Models\Member` (frozen, D-331).

**The PL-13 P2 ordering question is moot:** P2 came first, and S-3 reuses its skeleton (PL-13 plan :73, :449).

## 3. Scope
**In S-3:**
- the person-record aggregate, its value objects and its repository;
- the commands S-5 and the registrar decision will need (§5.3);
- the internal reads S-5 will need;
- **one published read for S-7: "the contact for R"**;
- the Identity reference call through an Organisation-owned port;
- the organisation-database migration;
- the provider bindings;
- tests, a guide and evidence.

**Not in S-3:**
- S-5 (the import, packages, Held-row records, the registrar's correspondence-decision format, D-414);
- S-6e;
- MEM-12;
- S-7;
- the Forum;
- any change to Identity, Membership or Platform code;
- a postal address and profile features beyond TC-8;
- production (D-288) and the migration-approval manifest (PBDIGIT-414).

## 4. Strategic DDD check (the five questions)
1. **Owner:** Organisation (D-101, D-389).
2. **Another context affected:**
   - Identity, read only through `IssueReference` (an existing operation, no change to it);
   - Communication, later, through the new published read.
3. **Published-Language interaction:** yes. One new Organisation published read (for S-7), and the consumption of Identity's `IssueReference` (§6 Q-S3-5).
4. **Ownership change:** no.
5. **Context-map change:** none intended. Identity → all (`PersonRef`, only Identity resolves) is in the context map (:373); the Organisation → Communication contact read is decided by D-354 (its contract is this plan's §5.4). Organisation looking up **its own** record by the R it stored is not resolving R.

## 5. Tactical design (proposed; implementation choices marked **IC**, open rules marked **Q**)

### 5.1 Domain (`app/Contexts/Organisation/Domain/People/`, pure PHP, final classes)
- **`PersonRecord`** (aggregate root), identified by its entry **E** (`PersonEntry`).
  - **IC:** E is generated by Organisation as `person:<uuid>`, within `LocalEntryRef`'s 1–128 non-space shape, **through an injected id generator** (the Domain uses no framework). **Reason (S3P-13):** Identity stores E in its **central** table, so E must never carry the member number, the name or the import origin (D-101 "never disclosed"); a test proves it. The registrar's record uses the fixed `founding:registrar` (Q-S3-6).
  - **Holds:**
    - the name (Q-S3-3);
    - an optional member number (Q-S3-2);
    - an optional contact e-mail;
    - the import origin, optional (package id, row id);
    - the Identity reference R, optional until issued (Q-S3-4).
  - **Invariants:**
    - **at most one member number per record**, and how (or whether) it may change follows **Q-S3-10** (not D-413, which governs only number → record);
    - R, once stored, never changes (Identity's issuance is idempotent);
    - E never changes.
- **`MemberNumber`** (value object): an organisation-supplied, opaque string. It is never interpreted, never parsed as an identity, and never compared except for exact equality (D-392). Its shape rule is Q-S3-1.
- **`ContactEmail`** (value object): a syntactically valid address. Nothing is ever inferred from it (no linking by e-mail, D-75). The pilot uses `.test` addresses only (D-428); this is enforced by the caller's data, not by a Domain rule.
- **`PersonName`** (value object): trimmed, bounded length (**IC:** at most 200 characters). **Whether a name is mandatory is a business rule** (a missing name would be a refusal reason D-388 does not list): asked in Q-S3-3.
- **`ImportOrigin`** (value object): (package id, row id), both opaque.

### 5.2 Ports (`app/Contexts/Organisation/Application/People/Ports/`)
- **`PersonRecordRepository`**, with these operations:
  - `find(O, E)`;
  - `findByMemberNumber(O, n)`;
  - `wasMemberNumberEverHeldByAnother(O, n, E)` (D-413);
  - `findByImportOrigin(O, origin)` (idempotency);
  - `findByReference(O, R)` (for the contact read);
  - `save(record, expectedVersion)`.

  Concurrency is optimistic, as in P2's repositories. **Database violations are mapped, never leaked (S3P-6):** a unique violation on the member number → the number is held by another record; on the idempotency key or import origin → re-read and return the existing record; on `person_ref` → an integrity failure that **fails closed** (an exception, never an outcome). This follows P2's explicit SQLSTATE 23505 mapping (`PostgresOrganisationTimeZoneRepository.php:102-103`).
  - **The "ever held" invariant lives in the repository and the database, not the aggregate** (an aggregate cannot see other records). Because member-number rows are append-only, "ever held" equals "held now".
- **`PersonReferences`** (Organisation-owned port): `referenceFor(O, E): R`. Its adapter calls Identity's `IssueReference` (Q-S3-5). On `IdentityUnavailable` the record waits without R and nothing is invented (the I-TDD-02 rule).

### 5.3 Application (`app/Contexts/Organisation/Application/People/`; DTO commands, no arrays, no facades)
| Command / query | Behaviour | Outcomes (closed set, IC) |
|---|---|---|
| `RecordPerson` (**caller-supplied idempotency key**, name, optional member number, optional contact, optional import origin) | **Idempotent on the caller's key for every create (S3P-5)** — also when there is no import origin (the registrar's "new person", D-414 (ii)), so a retry never creates a second record that no-matching rules could never detect (D-392 (10)). The import origin, when present, is also unique. A member number held by another record (now or ever) → refused, nothing written (D-413). After the commit, R is requested **outside the transaction** (Identity's store is central; no cross-context atomicity, D-389); R is stored when issued | `recorded(E, R)` · `recorded-reference-pending(E)` (committed; Identity unavailable — retry with `IssuePersonReference`) · `already-recorded(E)` · `member-number-held-by-another-record` · `invalid-input` · `store-unavailable` (nothing written) |
| `IssuePersonReference` (E) | Retries the R request for a waiting record (resumable; idempotent) | `issued(R)` · `already-issued(R)` · `no-such-record` · `identity-unavailable` |
| `SetContactEmail` (E, contact) | Sets or replaces the contact (Q-S3-7). **Refused on `founding:registrar`** unless Q-S3-11 decides otherwise (D-433 Q-5: the registrar's `.test` address is never stored) | `set` · `unchanged` · `no-such-record` · `invalid-input` · `not-permitted-for-this-record` |
| `AssignMemberNumber` (E, number) | Only if Q-S3-10 allows assigning a number to a record that has none; refused if the number was ever held by another record | `assigned` · `unchanged` · `record-already-has-a-number` · `member-number-held-by-another-record` · `no-such-record` · `invalid-input` |
| `AdoptFoundingRegistrarEntry` (O) | Creates the registrar's record with E = `founding:registrar`, idempotently, and stores the R Identity returns — **the same R S-6c-1 already issued** for (O, `founding:registrar`), proving "adopt, not a second" (Q-S3-6) | `adopted(R)` · `adopted-reference-pending` · `already-adopted` |
| Internal reads for S-5 | `findByMemberNumber`, `wasMemberNumberEverHeldByAnother`, `findByImportOrigin` | — |

There is **no "chosen-record" command** in S-3: choosing an existing record for a row is S-5's decision path (D-414), which uses the reads above. **Who may call these** is Q-S3-9. The proposal is that no actor reaches them until S-5, guarded by a caller tripwire as S-4 was.

### 5.4 Published read for S-7 (`Application/Published/PersonContactQuery`)
`contactFor(TenantId $organisation, string $personRef): ContactAnswer`:
- `contact(address)`;
- `no-contact` (the record exists but has no contact);
- `unknown-person` (no record carries this R).

It is read-only and returns no other field (no name, no member number). This applies D-354's "only through a published Organisation interface" and data minimisation (D-101). It is listed in `published-language.json` by its first consumer, S-7 (D-408 pattern).

### 5.5 Persistence (Infrastructure; the organisation's own database, routed)
- **Migration** `OrganisationMigrations/2026_11_28_500200_create_organisation_person_records.php` (IC), with two tables:
  - `org_person_records` (organisation_id FK → `organisation_identity`, entry, idempotency_key, name, contact_email, import_package, import_row, person_ref, version):
    - unique (organisation_id, entry); unique (organisation_id, idempotency_key);
    - unique (organisation_id, import_package, import_row), with a CHECK that both are null or both set (S3P-4);
    - unique (organisation_id, person_ref);
    - **no DELETE and no TRUNCATE** (triggers, S3P-7); entry and organisation_id immutable and person_ref set-once, enforced in the database.
  - `org_member_numbers` (organisation_id, member_number, entry, assigned_at):
    - **primary key (organisation_id, member_number)** — a number belongs to one record for all time **in the database itself** (D-413);
    - **unique (organisation_id, entry)** — at most one number per record (S3P-4);
    - **foreign key (organisation_id, entry) → `org_person_records`** (S3P-4);
    - **append-only by trigger: no UPDATE, no DELETE, no TRUNCATE** (S3P-7, as P2's review P2-1 required).
- Routed PostgreSQL repositories, following P2's `Routed*` / `Postgres*` pattern; provider bindings added beside P2's.
- **No record is ever deleted in S-3** (enforced, above). **Disclosed conflict (S3P-8):** append-only rows foreclose a plain delete, so any later erasure design (for example tombstoning) must work with them; it is part of Q-S3-7's precondition, not designed here.
- **Development and test only** (D-288). The migration-approval manifest gap is PBDIGIT-414's, as for P2; this slice does not add a manifest entry.

## 6. Questions for the Principal (human decision gates; each with options and a recommendation)

**Q-S3-1 — The member number's shape, and what counts as "invalid" (D-414 (i)).**
D-392 (9) says only that valid syntax ≠ reliable; no format is decided.
- **(a)** An opaque string of 1–64 printable ASCII characters (0x21–0x7E), stored exactly as supplied. Empty or out-of-shape counts as "missing or invalid" → a data problem (D-414 (i)).
- (b) A per-organisation format pattern (for example, digits only).

- (c) S-3 refuses only the empty string; S-5's validation decides what is "invalid".

**Recommendation: (a).** It interprets nothing; **case and leading zeros are significant** (exact equality: `007` ≠ `7`, `A1` ≠ `a1`). A per-organisation pattern is a later decision, like D-413's options B and C. (c) moves a data rule into S-5 without a shared definition.

**Q-S3-2 — May a person record exist without a member number?**
- **(a) Yes.** The number is optional. Once present it never changes or disappears (D-413). It may be assigned once to a record that has none, if the number was never held by another record.
- (b) No: every record needs a number.

**Recommendation: (a).** A row **missing** its number is a data problem under D-414 (i) (a new package), so records without a number arise only from the registrar's own record (D-433 Q-5) and from D-414 (ii) decisions. (b) would force invented numbers.

*(Rev 2: Q-S3-2 no longer claims that a number "never changes" — that is Q-S3-10.)*

**Q-S3-3 — The minimum fields.**
- **(a) TC-8 exactly:** name (one string), contact e-mail, member number, import origin.
- (b) Also a postal address (D-101 allows one).

**And: is the name mandatory?** (i) mandatory for every record except `founding:registrar`; (ii) optional for all.

**Recommendation: (a) with (ii) optional.** TC-8 says "no profile features beyond these fields", and neither S-5 nor S-7 needs a postal address. A mandatory name would add a refusal reason D-388 does not list; S-5 can decide what a nameless row means. A given/family-name split is not introduced.

**Q-S3-4 — How is "the contact for R" answered, when Identity has no R → E lookup?**
- **(a)** Organisation stores R on the record once Identity issues it.
- (b) Identity gains an R → E query (an Identity change, outside S-3).

**Recommendation: (a).** R is an opaque reference Identity issued to this organisation for this entry. Storing it is a reference, not cross-context persistence of Identity facts. (b) widens S-3 into Identity.

**Q-S3-5 — How Organisation calls `IssueReference`.**
- **(a)** An Organisation-owned port (`PersonReferences`) with an Infrastructure adapter that calls Identity's application service. This is Platform's precedent. It **adds architecture-ratchet baseline entries and raises the ceilings** (currently 216 / 283) by the counted amount.
- (b) Declare `IssueReference` (and its value types) Identity published language in `published-language.json`.

**Recommendation: (a)**, consistent with the existing precedent. **The precedent for raising the ratchet is D-433 Q-4** (S-6c-1, +11); D-441 lowered it. **Expected count: +3** (`IssueReference`, `LocalEntryRef`, `OrganisationPersonRef`), **+4** if the adapter catches `IdentityUnavailable`; the exact count is measured and disclosed at implementation. **On D-389 ("uses their published ports"):** this plan reads D-433 Q-4 as accepting the consumer-owned-port pattern as meeting D-389 for Identity's issuing operation; **the Principal confirms that reading with this answer.** Option (b) would list Identity **Domain** types, against D-408's "no Domain type ever listed".

**Q-S3-6 — Adopting `founding:registrar` (D-433 Q-5).**
- **(a)** S-3 provides `AdoptFoundingRegistrarEntry`. It idempotently creates the registrar's record with E = `founding:registrar`, with no number and no contact, and stores **the same R** Identity already issued in S-6c-1 (tested). **No name** — a design choice (D-433 Q-5's "no name is stored in this slice" was about S-6c, not a rule for the person record; S3P-2). Organisation keeps its **own** constant, pinned equal to Platform's `WriteFoundingRecords::REGISTRAR_ENTRY` by an architecture test; there is no cross-context import. `RecordPerson` never generates that E.
- (b) Move the constant to Organisation and change Platform to use it (a Platform change, outside S-3).

**Recommendation: (a).** Who calls the adoption, and when, is left to the first caller (S-5's run start, or S-6c-2b); S-3 only makes it possible.

**Q-S3-7a — May the contact e-mail change, and is the old value kept?**
- **(a)** The current value is replaced in place, with a change marker (when, by which command); the old address is not kept.
- (b) Append-only versions keep every address.

**Recommendation: (a)**, for data minimisation (D-101).

**Q-S3-7b — Retention and erasure (a precondition, not a design).** No retention or erasure rule is decided, so S-3 is synthetic-data, development and test only (D-427, D-428 (3)). **The plan recommends** (it is not a decided rule; S3P-3) that a retention and erasure decision be taken **before any real personal data**, and that it account for the append-only member-number and record tables (S3P-8). **Decision required:** confirm this precondition.

**~~Q-S3-8~~ — withdrawn (S3P review): already decided.** D-414 places the registrar's correspondence-decision record and its format in S-5. S-3 provides only the reads that path will use. Consumed in §2; not asked.

**Q-S3-9 — Who may call S-3's commands?** (Not in the inventory's eight; raised here because a command must not be callable by anyone.)
- **(a)** No actor-facing entry point in S-3. The commands are called only by Organisation's own application services: S-5's coordinator, and the registrar's decision path in S-5. A **caller tripwire** (architecture test) proves nothing in **`app/` or `routes/`** calls any of them — `RecordPerson`, `IssuePersonReference`, `SetContactEmail`, `AssignMemberNumber`, `AdoptFoundingRegistrarEntry` — until S-5 (S-4's tripwire scanned only `app/`, `tests/Architecture/MembershipAttestedRecordingCallerTest.php:25-27`).
- (b) An Organisation authority port, unbound like `CalendarAuthority`, checked inside each handler.

**Recommendation: (a).** The authority for an import belongs to S-5's run (D-387: the importer gains no authority; the attested package is the basis). (b) would invent an authority model that no decision names.

**Q-S3-10 — May a record's member number change, or be added later?** (New, S3P-1: D-413 decides only number → record.)
- **(a)** A record holds at most one number; it may be **assigned once** to a record that has none (if never held by another record); once assigned it **never changes and is never removed**.
- (b) As (a), but a number may be **replaced** (the old one stays retired for all time under D-413).
- (c) A number only at creation; never added later.

**Recommendation: (a).** A corrected number arrives through D-414 (i) (a new attested package), which would be a correspondence question for S-5, not a silent change; (b) would let a record drift between numbers without an audited decision.

**Q-S3-11 — May the registrar's own record (`founding:registrar`) carry a contact e-mail?** (New, S3P-2.)
- **(a) No** in S-3: `SetContactEmail` refuses it (the registrar's `.test` address is never stored, D-433 Q-5).
- (b) Yes, a contact other than the code-delivery address.

**Recommendation: (a).** Nothing on the minimum journey needs it; it can be decided when the registrar first needs to receive a newsletter.

## 7. Test-first verification matrix (RED first)
**Unit (Domain):**
- `MemberNumber` shape (Q-S3-1);
- `PersonName` and `ContactEmail` validity;
- a number on a record cannot change or be removed;
- R cannot change once set;
- E is fixed.

**Unit (Application, in-memory doubles):**
- `RecordPerson` is idempotent on the import origin;
- a number held by another record now → refused, nothing written;
- a number **ever** held by another record → refused (D-413);
- R is requested after the commit, and `IdentityUnavailable` → the record waits without R, with no invented R;
- `IssuePersonReference` retry is idempotent;
- `SetContactEmail` outcomes;
- `AdoptFoundingRegistrarEntry` is idempotent, and `RecordPerson` never yields `founding:registrar`;
- the outcome sets are closed.

**PostgreSQL (isolated harness):**
- the member-number primary key and the append-only trigger: update and delete are refused, and reuse by another record is refused **by the database**, including under two concurrent creates;
- import-origin uniqueness;
- organisation isolation (the routed store refuses another organisation; the schema refuses foreign rows, as in GB4-4);
- the contact read: found / no contact / unknown;
- no record deleted; **DELETE and TRUNCATE refused on both tables**; entry immutable; person_ref set-once;
- **one number per record in the database** (unique entry, foreign key, CHECK on the origin pair);
- **the races map to the right outcomes** (two concurrent creates with one number → one `recorded`, one `member-number-held-by-another-record`; with one key → one `recorded`, one `already-recorded`);
- **adoption returns the same R S-6c-1 issued**;
- a migration runs only through the organisation migration runner.

**Architecture:**
- Organisation's Domain imports no framework and no other context;
- Organisation reaches Identity only through the `PersonReferences` adapter;
- Organisation never reads Identity accounts or login addresses;
- the published contact answer exposes only the contact;
- the caller tripwire (Q-S3-9);
- the registrar constant equals Platform's (Q-S3-6);
- the ratchet counts updated (Q-S3-5);
- **no port or method finds a record by name or contact** (D-75, D-388, D-392 (10));
- **E never contains the member number, the name or the origin**.

**Planted faults (each caught, each restored):**
- drop the "ever held" check;
- allow a number change (per Q-S3-10);
- remove the trigger;
- drop UNIQUE(entry) on the member-number table;
- add `findByContactEmail`;
- store a contact on `founding:registrar`;
- expose the name in the contact answer;
- call the handler from a controller.

**Regression:**
- Organisation, Identity and Platform unit;
- Organisation, Governance and Membership PostgreSQL;
- Architecture (main tree: only PBDIGIT-358's 4).

## 8. Intended paths (classified R2 above)
- `app/Contexts/Organisation/Domain/People/{PersonRecord,PersonEntry,MemberNumber,PersonName,ContactEmail,ImportOrigin}.php`
- `app/Contexts/Organisation/Application/People/{RecordPerson*,IssuePersonReference*,SetContactEmail*,AdoptFoundingRegistrarEntry*}.php`
- `app/Contexts/Organisation/Application/People/Ports/{PersonRecordRepository,PersonReferences}.php`
- `app/Contexts/Organisation/Application/Published/{PersonContactQuery,ContactAnswer}.php`
- `app/Contexts/Organisation/Infrastructure/People/{Routed,Postgres}PersonRecordRepository.php`, `IdentityPersonReferences.php`
- `app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/2026_11_28_500200_create_organisation_person_records.php`
- `app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php` (bindings added)
- Tests under `tests/Unit/Contexts/Organisation/…`, `tests/Feature/Contexts/Organisation/People/…`, `tests/Architecture/OrganisationPersonRecord*Test.php`; ratchet baseline files if Q-S3-5 = (a).

## 9. Task checklist
- [x] Story PBDIGIT-427; canonical-discovery inventory (`73e3abd81`)
- [x] This plan (CANDIDATE Rev 1 `fb7c70c34`)
- [x] Independent review: APPROVE WITH CHANGES (S3P-1 … S3P-14) → **Rev 2** (all accepted, §13)
- [ ] The Principal answers Q-S3-1 … Q-S3-7b, Q-S3-9 … Q-S3-11 (Q-S3-8 withdrawn) and approves the plan → a D-number (next free D-446); implementation authorised
- [ ] Implementation test-first in worktree `../nrna1-s3` → evidence → guide `developer_guide/organisation/<next>_s3_person_record.md` → independent review → acceptance → merge → main-tree verification

## 10. Risks
- **Over-reach into a person directory or a matching system.** Guarded by D-392 (10), the TC-8 field limit and the architecture tests.
- **Real personal data before a retention decision.** S-3 is synthetic-only; Q-S3-7 records the precondition.
- **R missing when Identity is down.** The record waits and the retry is idempotent; no R is ever invented.
- **The ratchet increase (Q-S3-5 (a))** is disclosed and counted, never silent.

## 11. Administrator instructions
**None for development and test:** the migration runs through the existing organisation migration runner, and there is no new runtime setting. Production remains locked (D-288), and a production migration also needs PBDIGIT-414's manifest work.

## 12. Next actions
1. The Principal reviews this plan, ideally after an independent review.
2. The Principal answers Q-S3-1 … Q-S3-7b and Q-S3-9 … Q-S3-11.
3. On approval: record the D-number and implement test-first in its own worktree.

## 13. Rev 2 — disposition of the independent review
| Finding | Disposition |
|---|---|
| S3P-1 (D-413 overstated) | Accepted: D-413 kept for number → record; record → number is new **Q-S3-10** |
| S3P-2 (D-433 Q-5 misread) | Accepted: "no name" is a design choice; ".test never stored" cited; **Q-S3-11**; `SetContactEmail` refuses the registrar record |
| S3P-3 (D-428 (7) overstated) | Accepted: the retention precondition is the plan's recommendation (Q-S3-7b) |
| S3P-4 (schema allows several numbers) | Accepted: unique entry, foreign key, origin CHECK |
| S3P-5 (duplicate without origin) | Accepted: caller-supplied idempotency key on every create |
| S3P-6 (unmapped failures) | Accepted: violations mapped; `recorded-reference-pending`; `store-unavailable`; person_ref collision fails closed |
| S3P-7 (TRUNCATE, no-delete unenforced) | Accepted: triggers on both tables; immutable entry; set-once R |
| S3P-8 (append-only vs erasure) | Accepted: disclosed in §5.5 and Q-S3-7b |
| S3P-9 (ratchet precedent and count) | Accepted: D-433 Q-4 cited; expected +3 / +4, measured at implementation |
| S3P-10 (D-389 "published ports") | Accepted: the reading is stated for the Principal to confirm in Q-S3-5 |
| S3P-11 (missing commands) | Accepted: `AssignMemberNumber` added (subject to Q-S3-10); no chosen-record command (S-5) |
| S3P-12 (mandatory name) | Accepted: asked in Q-S3-3 |
| S3P-13 (why `person:<uuid>`) | Accepted: reason recorded; injected id generator; test |
| S3P-14 (context map unverified) | Accepted: context map :373 cited for Identity; D-354 for Communication |
| Q-S3-8 | Withdrawn: decided by D-414 |

**Traceability:** D-75, D-101, D-102, D-113, D-164, D-179, D-288, D-331, D-354, D-387 … D-389, D-392, D-408, D-413, D-414, D-424, D-427, D-428, D-433 Q-5, D-441, D-442, D-444 · TC-8 (`docs/publicdigit/architecture/reviews/2026-11-26-first-working-journey-technical-contract.md:173-182`) · PBDIGIT-414, PBDIGIT-424, PBDIGIT-427.
