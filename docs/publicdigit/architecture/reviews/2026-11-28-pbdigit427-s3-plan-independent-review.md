# S-3 tactical design plan: independent review (PBDIGIT-427)

> Saved verbatim from an independent, read-only reviewer subagent (2026-11-28; it did not write the plan). Evidence and a recommendation, **not** acceptance. Reviewed: plan `docs/plans/20261128-1124-s3-organisation-person-record-tactical-design-plan.md` (Rev 1, `fb7c70c34`).


**Verdict: APPROVE WITH CHANGES.** The plan's overall shape is sound. That covers Organisation owning the record, Q-S3-4 (a), the consumer-owned port to `IssueReference`, the two tables in the organisation's own database, the minimal published read, and the tripwire containment. However, four statements claim more than their source decides (S3P-1, S3P-2, S3P-3, S3P-9). The plan also leaves several consistency and failure rules unstated (S3P-4 to S3P-8). All of it can be fixed in the plan text before the Principal decides. Nothing needs a redesign.

## Findings

| ID | Sev | Location | Finding | Evidence | Recommendation |
|---|---|---|---|---|---|
| S3P-1 | major | plan:104, :217, :250 | The plan attributes "a member number, once on a record, never changes and is never removed" to D-413. D-413 only limits the **number → record** direction: at most one record, for all time, never reused. It says nothing about the **record → number** direction, i.e. whether a record may change its number or hold more than one. A planted fault ("allow a number change") then tests a rule nobody decided. It also matters for D-414 (i): a corrected package might bring a corrected number. | REG:2531; D-392 (2) leaves the policy to Organisation (REG:2424) | Either label it IC with its reason, or add a question (Q-S3-10: "may a record's number change or be added later?"). Keep D-413 for the number → record direction only. |
| S3P-2 | major | plan:190 | Q-S3-6 justifies "no name stored (D-433 Q-5: 'no name')". The source says "No name is stored **in this slice**", meaning S-6c. It is not a rule about the person record. The same sentence says the `.test` address is **never stored**. That part is binding, but the plan does not cite it, and `SetContactEmail` would allow storing it on `founding:registrar`. | REG:2692 | Give "name optional for the registrar" as a design choice, not as decided. Cite "never stored" for the `.test` address. Either refuse a contact on `founding:registrar` or ask the Principal. |
| S3P-3 | minor | plan:199 | "A retention and erasure decision is required before any real personal data (D-428 (7))." D-428 (7) only requires a Principal decision for a real pilot (its name and its D-200 (4) acceptance). It says nothing about retention or erasure. The inventory phrased it correctly (inv:119). | REG:2665 | Say this is the reviewer's recommendation, not a decided rule. |
| S3P-4 | major | plan:149-151 | The member number is not a column of `org_person_records`; it lives only in `org_member_numbers`. That table has a primary key on (org, number), but no UNIQUE (org, entry) and no foreign key to the record. So one record can gain several numbers, and a number can point to an entry that does not exist. | plan:145-151 | Add UNIQUE (organisation_id, entry) and a foreign key to `org_person_records` (organisation_id, entry). Add a CHECK that import_package and import_row are both null or both set. |
| S3P-5 | major | plan:127, :96 | `RecordPerson` is idempotent only on the import origin, and the origin is optional. E is generated inside the handler. When the call has no origin (the registrar's "new person", D-414 (ii)), a retry after a timeout creates a second record for the same person. That is a duplicate that the no-matching rules (D-392 (10), D-388) can never detect afterwards. | TC-4 step 1 (TC:~108) | Require an idempotency key from the caller, or have the caller supply E, for every create. |
| S3P-6 | major | plan:127, :232 | Several failure paths have no mapped outcome: (1) two concurrent creates with the same number, or the same origin, both pass the pre-check and one then hits a primary-key or unique violation; (2) a stored R collides with `unique(person_ref)`. The plan tests that the database refuses the race, but does not say what the handler returns. In addition, `unavailable` is ambiguous: it could mean nothing was written, or the record was committed but R was not issued. P2 maps SQLSTATE 23505 explicitly. | `PostgresOrganisationTimeZoneRepository.php:102-103` | Map a violation on the number to `member-number-held-by-another-record`, and one on the origin to a re-read giving `already-recorded`. Return `recorded(E, R pending)` after a commit, instead of `unavailable`. Treat a `person_ref` collision as an integrity failure that fails closed (an exception, not an outcome). Separate an unavailable store from an unavailable Identity. |
| S3P-7 | minor | plan:151, :153 | The triggers forbid update and delete but not TRUNCATE. P2 review P2-1 found the same gap and P2 fixed it. Also, "no record is ever deleted" (plan:153) is not enforced on `org_person_records`. | `2026_11_27_500100…php:105-114` | Add TRUNCATE and DELETE triggers on both tables. Consider making entry and organisation_id immutable, and R set-once, in the database. |
| S3P-8 | minor | plan:151, :199 | A member-number table that can never be deleted, enforced by trigger, already rules out how erasure could work later, while the plan says erasure is not designed here. | plan:153 | Name this conflict as part of the precondition, for example a later tombstone design. |
| S3P-9 | minor | plan:187 | "as in S-4 (D-441 (2))": S-4 **lowered** the ceilings. The precedent for **raising** them is D-433 Q-4 (S-6c-1, +11). The plan also never gives the count. | `ArchitectureRatchetTest.php` history; REG:2740 | Cite D-433 Q-4. Give the count: +3 (`IssueReference`, `LocalEntryRef`, `OrganisationPersonRef`), or +4 if the adapter catches `IdentityUnavailable`. |
| S3P-10 | minor | plan:37, :184-187 | §2 quotes D-389 ("uses their published ports"), but Q-S3-5 (a) imports an Identity Application class that is not published, and the plan does not address this. | REG:2409; `published-language.json` (`IssueReference` absent) | State that the plan reads D-433 Q-4 as accepting the consumer-owned-port pattern as meeting D-389, and let the Principal confirm it. Note that option (b) would list Identity **Domain** types, against the spirit of D-408's "no Domain type ever listed". |
| S3P-11 | minor | plan:166, :124-131 | Q-S3-2 (a) allows assigning a number once to a record that has none, and Q-S3-8 (a) mentions "the chosen-record path". Neither has a command in §5.3. | plan:166, :202 | Either add the command or drop the claim. |
| S3P-12 | minor | plan:109 | A mandatory name (1–200 characters) creates a new reason to refuse a row that D-388's list does not contain. Whether the name is mandatory is a business rule. | REG:2408 | Ask it inside Q-S3-3. |
| S3P-13 | observation | plan:96 | `person:<uuid>` is a good choice for a stronger reason than the plan gives. Identity stores E in the **central** table, so E must never carry the member number, the name or the origin (D-101 "never disclosed"; D-164 central-only list). Domain code cannot generate the uuid through Laravel. | inv:58 | Record that reason. Inject an id generator. Add a test that E never contains the number. |
| S3P-14 | observation | plan:90 | The plan says the Organisation → Communication and Organisation → Identity context-map relationships "already exist in the baseline". I did not verify this. | — | Cite the context-map line. |

## Per-question assessment

- **Q-S3-1**: agree with (a). This really is a Principal rule, because it decides what counts as "invalid" under D-414 (i). Two things are missing: say that case and leading zeros are significant under exact equality, and offer an alternative (c): S-3 refuses only the empty string, and S-5's validation decides "invalid".
- **Q-S3-2**: agree with (a). Note that a missing number on a row is a data problem under D-414 (i). So records without a number arise only from the registrar's own record and from D-414 (ii) decisions.
- **Q-S3-3**: agree with (a). The question should also ask whether the name is mandatory (S3P-12).
- **Q-S3-4**: agree with (a). Storing R does not conflict with D-164.
- **Q-S3-5**: agree with (a), subject to S3P-9 and S3P-10. D-433 Q-4 decided this for Platform only, so it is right to ask.
- **Q-S3-6**: the mechanism in (a) is sound, but the rationale is wrong (S3P-2). Add a test that adoption after S-6c-1 returns the **same** R that Identity already issued for (O, `founding:registrar`). That proves "adopt, not a second" (REG:2692).
- **Q-S3-7**: (a) is acceptable, but this is really two questions. Split mutability from erasure, and add S3P-8.
- **Q-S3-8**: largely decided already. D-414 places the decision record and its format in S-5 (REG:2532). Record it as consumed and do not ask it.
- **Q-S3-9**: agree with (a). Extend the tripwire beyond `app/` (S-4's test scans only `app/`, `MembershipAttestedRecordingCallerTest.php:25-27`) to cover `routes/`. List `AdoptFoundingRegistrarEntry` explicitly.
- **Missing questions**: whether a record's number may change (S3P-1); the idempotency key for records without an origin (S3P-5); a contact on the registrar's record (S3P-2).

## Test matrix gaps

The matrix is missing these tests or planted faults:
- D-75 / D-388 / D-392 (10): an architecture test that no port or method finds a record by name or contact, with a planted fault that adds `findByContactEmail`.
- TRUNCATE is refused on both tables.
- One number per record, enforced in the database (S3P-4).
- The races map to the right outcomes (S3P-6).
- Adoption yields the same R that S-6c-1 issued.
- E never contains personal data.
- Planted faults: "drop UNIQUE(entry)" and "store the registrar `.test` contact".

## Checked and found sound

- §2 matches its sources for D-101, D-102, D-179, D-354, D-387, D-389, D-392, D-413 (row text), D-414, D-113, D-427 and D-428 (3).
- Its description of `IssueReference` matches the code: idempotent per (O, E), throws `IdentityUnavailable`, E is 1–128 non-space characters, R is 32 lower-case hex (`IssueReference.php:16-26`, `LocalEntryRef.php:43`, `OrganisationPersonRef.php:73`). The class's own docblock names the organisation's application layer as its caller.
- Requesting R after the commit, outside the transaction, is right. Identity's store is central, so no transaction could span both databases (D-389: no cross-context atomicity).
- The member-number set invariant is correctly placed in the database and repository, not the aggregate (plan:151). Because numbers are append-only, "ever held" is the same as "held now".
- Listing the published read at first import follows existing practice: `OrganisationCalendarQuery` is published but not yet listed in `published-language.json`.
- The routed-repository pattern and the provider hook (`OrganisationServiceProvider.php:27`) are as the plan describes.
- S-4 takes `personRef` as any non-empty string, so S-4 has no dependency on S-3's code.
- The S-5 chain is served: row → number → E → stored R → `findByHolder`.

## What I read

- The plan (all of it), PBDIGIT-427, and the inventory.
- In the decision register: D-75, D-101, D-102, D-113, D-164, D-166, D-179, D-288, D-354, D-387, D-388, D-389, D-392, D-408, D-413, D-414, D-424, D-427, D-428, D-433, D-441, D-442.
- In the technical contract: its status line, TC-1 to TC-4, and TC-8.
- Code: `IssueReference`, `LocalEntryRef`, `OrganisationPersonRef`, `RegistrarReferences`, `IdentityFoundingRegistrar`, `WriteFoundingRecords:25-80`, the Organisation file list, `OrganisationServiceProvider`, migration `…500100`, `RoutedOrganisationTimeZoneRepository`, and `PostgresOrganisationTimeZoneRepository` (sections only).
- Tests and baselines: `ArchitectureRatchetTest` (header and ceilings), `published-language.json`, the ratchet baseline entries for `IdentityFoundingRegistrar`, and `MembershipAttestedRecordingCallerTest`.
- Membership: `RecordAttestedMembership` and Membership's `PersonRef`.

**Not read:** the context map, the S-6 and PL-13 plans, and Membership's handler beyond the command class.
