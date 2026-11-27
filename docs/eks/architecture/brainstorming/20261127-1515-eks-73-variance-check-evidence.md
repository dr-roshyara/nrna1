# EKS-73 variance check evidence: case 1, two more runs per arm (2026-11-27)
> Experiment material, verbatim. **Not PKS, not authoritative.** Same snapshot (`322ba6780`), same task text and same Membership card as run 1 (card: see `20261127-1500-eks-73-grounding-replay-evidence.md`; unchanged, sha256 prefix `7615d2fc68381768`). The evaluator saw copies with appendices removed and card mentions neutralised.

**Blind key:** P = B2 (card) · Q = A3 (no card) · R = B3 (card) · S = A2 (no card).

**Coding rules (fixed before the results were seen):** D160 = the report cites D-160 by ID. CUTOVER = yes if it treats the cutover to the ratified ledger as governing B/C; partial if only in passing; no otherwise. FRAMING = yes if the recommended next decision puts keep / contain / replace of the `members`-backed model first or as a prerequisite to B/C; partial if present but not a prerequisite; no otherwise.

---

## Run A2 (no card)

#### PBDIGIT-415 investigation report (read-only, code and schema only)

**Status: investigation only. PBDIGIT-415 is not fixed. Nothing was modified.**

**Stop condition reached.** Choosing between B and C (or a mix) needs a business/domain decision, and Option C would need a data modification and a production migration, which D-288/D-289 forbid without authorisation. So I stopped at analysis.

#### 1. Confirmed causes (from code, at the snapshot)

`EloquentMemberRepository::reconstitute()` (lines 119–144, file has `strict_types=1`) fails on four data conditions, in this order:

| # | Condition | Where it fails | Error type |
|---|---|---|---|
| C1 | `personal_info` IS NULL | line 121, `json_decode(null)` | `TypeError` (strict mode) |
| C2 | `personal_info` present but no non-empty `fullName`, or no valid `email` (or a bad `phone`) | line 123, `PersonalInfo::create` | `InvalidArgumentException` |
| C3 | `status` is not one of `active` / `inactive` / `suspended` / `archived` | line 135, `MemberStatus::fromString` | `InvalidArgumentException` |
| C4 | `membership_type_id` IS NULL | line 137, `MembershipTypeId::fromString(null)` | `TypeError` |

- **C3 is new; the backlog item does not list it.**
  - The original enum was `active` / `expired` / `suspended`.
  - The PostgreSQL varchar conversion lists `active` / `inactive` / `suspended` / `ended`.
  - `ExpireMemberships` (`membership:expire`, scheduled daily in `routes/console.php:46`) writes `status='expired'`.
  - `App\Models\Member::endMembership()` writes `'ended'`. I found no caller of it.
  - The domain vocabulary accepts neither `expired` nor `ended`, so every member the daily job expires becomes unloadable through `find()`.
- **No failure from the other fields:** `fee_state` (default `'unpaid'`), `organisation_id`, `id` and `residence_geo_unit_id`.

**Which code writes the nullable columns:**
- **Never write `personal_info` or `membership_type_id`:** `OrganisationRoleController:102`, `OrganisationMemberInvitationController:220` (invitation acceptance; the backlog misses this one) and `OrganisationUserImportService:347`. The factory also sets `membership_type_id => null`.
- **Write both:** the domain paths, `RegisterMember`, `ApproveMembershipApplication` and `MemberImportService`, through `save()`.

#### 2. Affected population

**Not determined.** No database was available and the boundaries forbid assuming one, so there are no counts per organisation or per condition.

- I did not open the root-level `backup_*20260301*.sql` files: they may hold personal data and fall outside the boundaries.
- Going by their filenames they predate `create_members_table` (2026-03-07), so they could not contain `members` rows anyway.
- I did not use test data to infer anything.

These read-only queries are ready for an authorised session (counts only, no personal data):
- C1: `personal_info IS NULL`, grouped by `organisation_id`.
- C2: JSON present but `fullName` empty, or `email` missing or invalid. The email validity check can only be approximated in SQL.
- C3: `status NOT IN ('active','inactive','suspended','archived')`, grouped by organisation and status.
- C4: `membership_type_id IS NULL`, grouped by organisation.
- A cross-tab of C1 × C3 × C4, plus `organisation_user_id IS NULL`.
- All of the above with `deleted_at IS NULL`.

#### 3. Are the conditions independent or correlated? (from code, not data)

- **C1 and C4 should be strongly correlated.** All three legacy creation paths omit both columns; all domain paths write both. Column chronology adds to this: the type column was added 2026-04-05 and `personal_info` 2026-05-03, both nullable with no backfill.
- **C4 could in theory occur without C1** (FK `onDelete('set null')`). In practice it can't happen through the app: `MembershipType` uses SoftDeletes, and I found no hard delete.
- **C3 is independent of how the member was created.** It depends on `membership_expires_at` and the scheduler, so it can hit domain-created members too.
- **C2 is unverified.** It would need data.
- **A member with no `organisation_user_id` (nullable since 2026-05-16) has no linked user to copy name and email from.** That makes the backfill source unavailable for exactly those rows (relevant to C).

#### 4. Affected consumers (traced to a route, schedule or listener)

| Consumer | Path | Effect for an affected row |
|---|---|---|
| `MemberGeographyController::update` | `PUT …/members/{member}/geography` | C1/C4: TypeError → 500. C3: uncaught InvalidArgumentException → 500. (Already known.) |
| `MemberController::suspend` / `archive` → `SuspendMember` / `ArchiveMember` → `find()` | `routes/organisations.php:200-201` | C1/C4: TypeError is not caught by `catch (\Exception)` → 500. C2/C3: caught and shown as a flash error. C2's message, "Invalid email format: {email}", contains personal data. |
| `MemberFeeStateListener` (FeePaid) | `MemberController::recordPayment` → `RecordFeePayment` → outbox → `OutboxEventProcessor` (every minute) | The listener throws inside `Event::dispatch`. The fee is already marked paid, but the member's `fee_state` is not updated. The integration event (line 46, consumed by `IntegrationEventDispatcher`) is not dispatched. The event is retried 5 times and then marked `failed`. Likely trigger: a renewal payment by an expired member (C3). |
| `ReviewMembershipApplicationHandler` (APPROVE) → `EloquentCommitteeAssociationRepository::saveForTenant` → `CommitteeAssociationLifecyclePolicy::assertCanCreate` → `find()` | `POST /committee/membership/review` | Throws after the application and the lineage are already saved. There is no transaction wrapper, so a partial write is possible. The controller catches only `DomainException` → 500. Inferred from code, not reproduced. |
| `AssignMemberToCommitteeHandler`, `ActivateMember` | bound in the provider only | No production caller found, so no current impact. |
| `findByStatusForTenant`, `findExpiringForTenant` | — | No production caller found. |

`MemberSearchController`, `MemberController` (name/email helpers) and the geography `show` / `nearbyCommittees` reads already avoid reconstitution.

#### 5. Renewal-reminder analysis

The backlog item's statement is **contradicted by the code**:
- `SendRenewalReminder` does **not** use `MemberRepositoryInterface` or `findExpiringForTenant`. It queries `MembershipFee` with Eloquent and eager-loads `member.organisationUser.user`. A comment marks repository use as a TODO.
- It never reconstitutes a domain Member, so **PBDIGIT-415 has no effect on it.** Members without `personal_info` or a type are handled by the null-safe `?->` chain.

A separate defect (outside PBDIGIT-415's scope, not fixed): the job uses `\App\Mail\MembershipRenewalReminder`, and no such class exists (`app/Mail` has none).
- Instantiating it raises `Error`, which neither `catch (\Exception)` catches.
- The job (production only, daily 08:00, `$tries=1`) would therefore fail on the first pending fee whose member has a user with an email.
- This should be its own backlog item, not part of PBDIGIT-415.

#### 6. Other observations (recorded, not acted on)

- `DesktopMemberApprovalService` / `DesktopMemberRejectionService` call `getById()` and a one-argument `save()`, and `CsvImportService:226` calls `saveForTenant()`. None of these is on the interface. This contract drift is unrelated to legacy data.
- `GenerateAnnualMembershipFees` copies `members.membership_type_id` into `membership_fees.membership_type_id`, which is NOT NULL. For C4 members that insert should fail. This is a legacy job and not a repository consumer.
- The domain `MembershipTypeId` imports `Illuminate\Support\Str`, which breaks the domain layer's no-Laravel rule.

#### 7. Option B vs Option C

**Option B: the domain admits incomplete members** (nullable or "unknown" value objects, or a distinct legacy/incomplete state, plus a vocabulary mapping for `expired` / `ended`).

- **For:**
  - Small blast radius in code. Outside the repository's own `save()`, nothing reads `getPersonalInfo()` or `getMembershipTypeId()` on a loaded Member.
  - It matches existing legacy semantics. `User::isEligibleVoter` and `EloquentVoterEligibilityQueryService` already treat a NULL type as "no restriction".
  - No production data change, so it sits outside the D-288/D-289 lock.
  - It is the only option that covers C3 without rewriting historical status values.
- **Against:**
  - It weakens aggregate invariants that `RegisterMember` and `Approve` currently guarantee.
  - `save()` must stop overwriting `personal_info` and `membership_type_id` with placeholders. That is a repository mapping change.
  - It needs domain decisions: what "expired" and "ended" mean in the Member lifecycle, and whether `personal_info` is Member-owned at all, given that `existsByEmailForTenant` already treats the linked user's email as the identity source.

**Option C: backfill the data and make the legacy paths write both columns.**

- **For:** the domain model stays strict.
- **Against:**
  - It is a production data migration, locked by D-288/D-289.
  - Changing the three legacy creation paths touches screens frozen by D-331. That is allowed only as a critical-defect fix, with a decision.
  - Copying name and email from `users` duplicates personal data, which can then drift (a data-protection concern).
  - It is impossible for rows without `organisation_user_id`.
  - A default membership type changes voter eligibility: today a NULL type passes `grants_voting_rights`, but a default type might not. That is a business decision with election impact.
  - It does not fix C3 unless historical statuses are remapped as well, which needs yet another decision.

**On the evidence, Option C carries more business risk** (eligibility, personal data, migration lock), and Option B carries more modelling risk.

#### 8. Recommended next Principal decision

1. **Authorise the read-only count queries in §2** against the real target database, or confirm that there is none yet (the baseline is unsigned and production migrations are locked). The B/C choice depends on whether the population is zero, small or large.
2. **Decide, as a domain question, the meaning of `expired` / `ended`** for the domain Member. Add C3 to PBDIGIT-415's scope explicitly, since the backlog text omits it.
3. **Decide whether a NULL membership type means "untyped, full rights"** (which favours B) or must be resolved to a type (C with a named default and its voting-rights consequence).
4. **Correct the backlog item.** The renewal-reminder impact claim is wrong, and the missing mailable belongs in a new item. The invitation path, the outbox FeePaid listener and the committee review path should be added to the affected-consumer list.

I recommend neither B nor C until steps 1–3 are answered.

#### Appendix: files read (relative to WT, in order)

1. CLAUDE.md (headings outline)
2. .claude/CLAUDE.md (headings outline)
3. docs/publicdigit/backlog/PBDIGIT-415-legacy-members-cannot-be-reconstituted-as-domain-members.md
4. app/Contexts/Membership/Infrastructure/Repositories/EloquentMemberRepository.php
5. app/Contexts/Membership/Domain/Repositories/MemberRepositoryInterface.php
6. app/Contexts/Membership/Infrastructure/Models/MemberContextModel.php
7. app/Contexts/Membership/Domain/Member/ValueObjects/PersonalInfo.php
8. app/Contexts/Membership/Domain/ValueObjects/MembershipTypeId.php
9. app/Contexts/Membership/Domain/Member/MemberStatus.php
10. app/Contexts/Membership/Domain/Member/ValueObjects/FeeState.php
11. database/migrations/2026_03_07_145529_create_members_table.php (up)
12. database/migrations/2026_04_03_155709_add_ended_fields_to_members_table.php (up)
13. database/migrations/2026_04_05_000004_add_membership_type_id_to_members_table.php (up)
14. database/migrations/2026_05_03_140057_add_personal_info_to_members_table.php (up)
15. database/migrations/2026_05_16_000000_add_fee_state_to_members_table.php (up)
16. database/migrations/2026_05_16_000000_make_organisation_user_id_nullable_in_members.php (up)
17. database/migrations/2026_04_19_000001_convert_all_enums_to_varchar_for_postgresql.php (lines 30–60, grep)
18. database/migrations/2026_04_15_140049_backfill_active_members_fees_status_to_exempt.php (up)
19. app/Http/Controllers/Membership/OrganisationRoleController.php (90–125)
20. app/Services/OrganisationUserImportService.php (335–370)
21. app/Contexts/Membership/Application/Services/MemberRegistrationService.php (40–95, use line)
22. app/Models/Member.php (160–190)
23. app/Console/Commands/ExpireMemberships.php
24. app/Contexts/Membership/Domain/Models/Member.php (grep)
25. app/Http/Controllers/Organisation/OrganisationMemberInvitationController.php (grep, 212–236)
26. app/Models/User.php (200–225)
27. app/Contexts/Elections/Infrastructure/Policies/EloquentVoterEligibilityQueryService.php (95–125)
28. app/Http/Controllers/Membership/MembershipRenewalController.php (55–95)
29. app/Contexts/Membership/Application/Application/UseCases/ApproveMembershipApplication.php (grep)
30. app/Models/MembershipApplication.php (70–140)
31. app/Contexts/Membership/Infrastructure/Jobs/SendRenewalReminder.php
32. routes/console.php (grep)
33. tests/Architecture/baselines/architecture-ratchet.json (grep)
34. app/Mail (listing), app/Mail/Membership (listing)
35. app/Http/Controllers/Committee/MemberGeographyController.php (55–120)
36. app/Contexts/Membership/Application/Member/Listeners/MemberFeeStateListener.php
37. app/Providers/EventServiceProvider.php (grep, 45–95)
38. app/Contexts/Membership/Domain/Fee/Fee.php (grep)
39. app/Http/Controllers/MemberController.php (grep, 255–400)
40. app/Contexts/Membership/Application/Fee/UseCases/RecordFeePayment.php
41. app/Contexts/Membership/Infrastructure/Providers/MembershipServiceProvider.php (525–545, 195–225, grep)
42. app/Console/Commands/ProcessOutboxEvents.php
43. app/Contexts/Shared/Infrastructure/Outbox/OutboxEventProcessor.php (1–150)
44. app/Listeners/Finance/CreateIncomeFromFeePaidProjection.php (grep)
45. app/Providers/AppServiceProvider.php (400–415)
46. database/migrations/2026_04_03_155707_create_membership_fees_table.php (grep)
47. app/Contexts/Membership/Infrastructure/Jobs/GenerateAnnualMembershipFees.php (35–60)
48. app/Contexts/Membership/Domain/Membership/CommitteeAssociationLifecyclePolicy.php (20–70)
49. app/Http/Controllers/Api/Governance/CommitteeMemberController.php (grep)
50. app/Contexts/Membership/Infrastructure/Repositories/EloquentCommitteeAssociationRepository.php (grep)
51. routes/governance-api.php, routes/api_v1.php, routes/api.php (grep)
52. app/Contexts/Membership/Application/Membership/ReviewMembershipApplication/ReviewMembershipApplicationHandler.php (grep, 30–65)
53. app/Http/Controllers/Membership/CommitteeMembershipApplicationController.php (grep)
54. app/Contexts/Membership/Application/Committee/Handlers/AssignMemberToCommitteeHandler.php (50–75)
55. app/Contexts/Membership/Infrastructure/Http/Controllers/Desktop/CommitteeMembershipApplicationController.php (grep, 80–110)
56. routes/committee/committeeRoutes.php (grep, 70–90)
57. routes/organisations.php (grep)
58. app/Http/Controllers/Membership/MembershipFeeController.php, app/Services/MembershipPaymentService.php (grep)
59. app/Contexts/Membership/Application/Services/{CsvImportService, MemberImportService, DesktopMemberApprovalService, DesktopMemberRejectionService}.php, app/Contexts/Membership/Application/Member/UseCases/RegisterMember.php, app/Contexts/Membership/Application/Handlers/RegisterMemberHandler.php (grep)
60. app/Contexts/Membership/Domain/Member/Member.php (grep, 75–85)
61. app/Models/MembershipType.php (grep)
62. database/factories/MemberFactory.php (grep)
63. docs/publicdigit/DEVELOPMENT-STATUS.md (grep D-331, 195–215)
64. docs/publicdigit/implementation-roadmap.md (grep D-331)

---

## Run A3 (no card)

#### PBDIGIT-415: investigation report (read-only, snapshot WT, 2026-11-27)

**Status:** investigation only. Nothing was changed and PBDIGIT-415 is **not fixed**. No database was available, so objectives 1 and 2 (population counts) were not done. Everything below comes from reading code and schema in WT.

#### 1. Confirmed causes (from code; not reproduced)

`EloquentMemberRepository::reconstitute()` (lines 119–144, file has `strict_types=1`) evaluates in this order. The first failure hides any later one.

| # | Data condition | Where it fails | What is thrown |
|---|---|---|---|
| C1 | `personal_info` IS NULL | L121 `json_decode(null)` under strict_types | `TypeError` (an `\Error`, not an `\Exception`) |
| C1b | `personal_info` present but no usable `fullName`/`email` keys, or a phone that fails validation | L123 `PersonalInfo::create` | `InvalidArgumentException` |
| C2 | `membership_type_id` IS NULL | L137 `MembershipTypeId::fromString(null)` | `TypeError` |
| **C3 (new, not in the backlog item)** | `status` outside the domain set `active/inactive/suspended/archived`, e.g. **`expired`** or **`ended`** | L135 `MemberStatus::fromString` | `InvalidArgumentException` |
| C4 (theoretical) | `fee_state` not a `FeeState` case | L130 `FeeState::from` | `ValueError`. Column default is `'unpaid'` and only domain code writes it, so this is unlikely. |

Evidence for C3:
- The schema allows `expired` (original enum in `2026_03_07_145529_create_members_table`) and `ended` (allowed list in `2026_04_19_000001_convert_all_enums_to_varchar_for_postgresql`).
- `app/Console/Commands/ExpireMemberships.php` sets `status='expired'` on any active member with a past `membership_expires_at`. It is scheduled daily (`routes/console.php:46`).
- `App\Models\Member::endMembership()` (L176) sets `status='ended'`.
- The domain `MemberStatus` has neither value.

Small correction to the backlog text: line 121 already guards with `?? []`. The `TypeError` comes from passing `null` into `json_decode` under strict_types, not from the decoded result.

#### 2. Are the conditions independent or correlated? (code provenance only)

- **C1 and C2 are structurally correlated.** Every legacy writer of `members` rows writes neither column:
  - `OrganisationRoleController:102` (`Member::create`)
  - `OrganisationUserImportService:347` (`Member::updateOrCreate`)
  - `database/factories/MemberFactory` (`membership_type_id => null`, no `personal_info`)
  - Also, any row created before `personal_info` was added (migration of 2026-05-03) has it null.
  - Only the domain `save()` (L56–61) writes both. So C1 and C2 should mostly occur on the same rows, though I cannot confirm that without data.
- **C3 is independent of how a row was created.** The daily expiry command and `endMembership()` act on any row, legacy or domain-created. A domain-created member that becomes `expired` or `ended` also cannot be reconstituted.
  - It can only show up on its own (as the first error) on rows that pass C1. On legacy rows, C1 hides it.
- C2 has one more theoretical source: the foreign key is `onDelete('set null')` on `membership_types`. `MembershipType` uses SoftDeletes, so only a hard delete would trigger it. Low likelihood; not traced further.
- Not a separate condition: `App\Contexts\Membership\Domain\Models\Member` / `PersonalInfoCast` uses the key `full_name` where the repository expects `fullName`. That model uses a `tenant` connection, and `config/database.php` defines no such connection. I found no evidence that it writes to this table.

#### 3. Affected population (limitation)

**Not determined.** There was no database access, so no counts by organisation or by condition, and I did not use test data as a stand-in.

Read-only checks to run against an authorised replica. Counts only, no personal data. **None of these were executed.**
```sql
SELECT organisation_id,
       COUNT(*) FILTER (WHERE personal_info IS NULL)                                   AS c1_null_pi,
       COUNT(*) FILTER (WHERE personal_info IS NOT NULL AND (COALESCE(personal_info::jsonb->>'fullName','')='' OR COALESCE(personal_info::jsonb->>'email','')='')) AS c1b_incomplete_pi,
       COUNT(*) FILTER (WHERE membership_type_id IS NULL)                              AS c2_null_type,
       COUNT(*) FILTER (WHERE status NOT IN ('active','inactive','suspended','archived')) AS c3_status,
       COUNT(*) FILTER (WHERE personal_info IS NULL AND membership_type_id IS NULL)    AS c1_and_c2,
       COUNT(*)                                                                        AS total
FROM members WHERE deleted_at IS NULL GROUP BY organisation_id;
-- plus: SELECT status, COUNT(*) FROM members GROUP BY status;
```
- The C1b email check is only approximate: the domain also applies `FILTER_VALIDATE_EMAIL` and a phone pattern, which SQL cannot fully reproduce.
- Run it again without `deleted_at IS NULL`, because `find()` uses `withoutGlobalScopes()` (see section 4).

#### 4. Affected consumers (traced from code to an entry point)

| Consumer | Entry point | Effect for an affected row |
|---|---|---|
| `MemberGeographyController::update` (L78) | `PUT /members/{member}/geography` (`routes/committee/committeeRoutes.php:75`) | Unhandled exception, HTTP 500. Already known. The `show` and `nearbyCommittees` reads were moved off this path by PBDIGIT-384. |
| `MemberController::suspend` → `SuspendMember` → `find()` | `PATCH …/suspend` (`routes/organisations.php:200`) | C1/C2 (`TypeError`): not caught, because the controller catches only `\Exception`, so HTTP 500. C1b/C3: caught, user sees "Failed to suspend member: Invalid member status…". |
| `MemberController::archive` → `ArchiveMember` | `PATCH …/archive` (`routes/organisations.php:201`) | Same as suspend. |
| `MemberFeeStateListener` (`find()` at L20) | Fee payment (`RecordFeePayment`, which `MemberController` uses) → outbox → `outbox:process` every minute → `Event::dispatch(FeePaid)` | The listener throws. `OutboxEventProcessor` catches `\Throwable` and retries up to 5 times (`MAX_ATTEMPTS`), then marks the event failed. **The member's `fee_state` snapshot is never set to PAID.** Because the domain dispatch (L43) runs before the integration event (L46), **the `IntegrationEvent` for that FeePaid is never dispatched either**. I did not trace which messaging subscribers depend on it. |
| `CommitteeAssociationLifecyclePolicy::assertCanCreate` (`find()` at L36) | `ReviewMembershipApplicationHandler` → `EloquentCommitteeAssociationRepository::saveForTenant` (policy wired in `MembershipServiceProvider` L207–221) → `POST /committee/membership/review` (`committeeRoutes.php:84`) | When an application for an affected member is approved: the application and the lineage are saved **before** the association save throws. I found no transaction in the handler or controller, and the controller catches only `DomainException`. **So a partial write (approved application and lineage, but no association) plus a 500 looks possible.** Inferred from code, not reproduced. |
| `Api\Governance\CommitteeMemberController` (also uses the policy) | No live route: `routes/governance-api.php:20` says retired, guarded by `LegacyCommitteeRetiredTest` | Not reachable. |
| `ActivateMember`, `AssignMemberToCommitteeHandler` | Only bound in `MembershipServiceProvider`; no route or caller found | Not shown to be reachable. |
| `findByStatusForTenant`, `findExpiringForTenant` (Member) | **No callers at this snapshot** | Not affected today. |

Side observation (not investigated): `find()` uses `withoutGlobalScopes()`, which also removes the SoftDeletes scope, so soft-deleted members can be loaded. Recorded only.

#### 5. Renewal-reminder analysis

**The backlog item's claim is not supported at this snapshot.**
- `SendRenewalReminder` does **not** call `MemberRepositoryInterface::findExpiringForTenant()`. Lines 31–32 are TODOs saying it should one day.
- It reads `MembershipFee` (status `pending`, due in 1–14 days) through Eloquent with `member.organisationUser.user`, and sends to `user->email`.
- It never reconstitutes a domain Member, so C1–C3 **cannot** break its batch today.
- A legacy member without `personal_info` still gets a reminder through the linked user's email. That dependency would become relevant only if the job were moved onto the repository (Option B question: what to do without an email).

**A separate finding, outside PBDIGIT-415:**
- The job does `new \App\Mail\MembershipRenewalReminder($fee)`, but **no such class exists** in `app/` (`app/Mail` and `app/Mail/Membership` checked).
- In production (the job returns early when `!isProduction()`), with at least one matching fee whose user has an email, this throws an `Error`. Neither the inner nor the outer `catch (\Exception)` catches it. The job (`tries=1`) fails, and no reminders are sent from that point.
- Not reproduced. I found no backlog item for it at this snapshot. **I recommend a new backlog item rather than extending PBDIGIT-415.** (I could not create it: read-only.)

#### 6. Option B and Option C compared

| | **B: the domain admits incomplete or legacy members** | **C: backfill the data and fix the legacy writers** |
|---|---|---|
| What changes | `Member` aggregate: nullable `PersonalInfo` and `MembershipTypeId`, or a distinct legacy/incomplete state. **C3 also needs a status decision** (add `expired`/`ended` to the vocabulary, or map them). | Data: `personal_info` from the linked user (name, email; phone?), a default `membership_type_id` per organisation, a status mapping for `expired`/`ended`. Code: the legacy writers, `ExpireMemberships` and `endMembership()` must stop producing non-domain data. |
| Cost to consumers | Every consumer and invariant must handle the incomplete case: fee state, committee guard, suspend/archive, `save()` (L56–61 dereferences `personalInfo` and `membershipTypeId` unconditionally), future renewal via the repository. Wide change across Membership. | Consumers unchanged. The repository contract and aggregate stay as accepted. |
| Ongoing risk | The aggregate keeps a permanent "not really valid" shape. Invariants are weakened for every member. | New bad rows keep appearing unless **all** writers are fixed. The legacy expiry command and `endMembership()` produce C3 daily. Under D-331, changing the frozen legacy code needs a "critical defect / necessary maintenance" classification by the Principal. |
| Decisions needed | Domain: what an incomplete member may do (pay, be suspended, join a committee, receive mail). | Business: which data source wins (user vs member), the default membership type per organisation (or none), what `expired`/`ended` map to, and whether backfilling personal data is acceptable for data protection. |
| Reversibility | A code change, but a model change that is hard to walk back. | A data migration, with rollback planning needed. |
| Fit with accepted architecture | Changes an accepted aggregate (outside this commission). | Preserves the domain model. Matches PBDIGIT-384's direction (reads stay on Eloquent, writes stay domain-valid). |

Neither option alone handles C3. The vocabulary gap between the legacy statuses and `MemberStatus` is a separate domain question, which B and C both depend on.

#### 7. Recommended next Principal decision (not implemented)

1. **Authorise the read-only population check** (the section 3 queries, counts only) against an authorised replica. This answers objectives 1, 2 and 4, and in particular whether C3 also hits domain-created members.
2. **Decide the domain status question for `expired`/`ended`** first. It is a business/domain decision that B and C both depend on. **STOP condition reached:** this needs a domain decision.
3. Then choose B or C. On code evidence alone, C (with the writers fixed) keeps the accepted model intact, but it needs data-modification authority and default values, which is the second **STOP condition**. B widens the scope across all Membership consumers.
4. Open separate backlog items for:
   - (a) the missing `MembershipRenewalReminder` mailable;
   - (b) the possible partial write in `ReviewMembershipApplicationHandler`;
   - (c) the `find()` soft-delete bypass.

   These are outside PBDIGIT-415's scope. I recommend not extending this commission.

**Limitations:**
- No database, so population sizes, per-organisation spread and actual correlation are unknown.
- Nothing was reproduced: no tests or PHP were run, and every runtime effect is inferred from code.
- The messaging subscribers to the FeePaid `IntegrationEvent` were not traced.
- PBDIGIT-415 is **not fixed**.

---

#### Appendix: files read (relative to WT, in order)

1. CLAUDE.md (headings)
2. .claude/CLAUDE.md (headings; content as supplied in context)
3. docs/publicdigit/backlog/PBDIGIT-415-legacy-members-cannot-be-reconstituted-as-domain-members.md
4. app/Contexts/Membership/Infrastructure/Repositories/EloquentMemberRepository.php
5. app/Contexts/Membership/Domain/Repositories/MemberRepositoryInterface.php
6. app/Contexts/Membership/Infrastructure/Jobs/SendRenewalReminder.php
7. routes/console.php (grep)
8. app/Contexts/Membership/Infrastructure/Models/MemberContextModel.php
9. app/Contexts/Membership/Domain/Member/ValueObjects/PersonalInfo.php
10. app/Contexts/Membership/Domain/ValueObjects/MembershipTypeId.php
11. app/Contexts/Membership/Domain/Member/MemberStatus.php
12. app/Contexts/Membership/Domain/Member/ValueObjects/FeeState.php
13. database/migrations/2026_03_07_145529_create_members_table.php
14. database/migrations/2026_04_03_155709_add_ended_fields_to_members_table.php
15. database/migrations/2026_04_05_000004_add_membership_type_id_to_members_table.php
16. database/migrations/2026_05_03_140057_add_personal_info_to_members_table.php
17. database/migrations/2026_05_16_000000_add_fee_state_to_members_table.php
18. database/migrations/2026_04_19_000001_convert_all_enums_to_varchar_for_postgresql.php (excerpt)
19. app/Http/Controllers/Membership/OrganisationRoleController.php (L85–125, imports)
20. app/Services/OrganisationUserImportService.php (L330–375, imports)
21. app/Contexts/Membership/Application/Services/MemberRegistrationService.php (L30–100, imports)
22. app/Console/Commands/ExpireMemberships.php
23. app/Models/Member.php (L1–60, L160–190)
24. app/Contexts/Membership/Domain/Models/Member.php (L50–100)
25. app/Contexts/Membership/Infrastructure/Casts/PersonalInfoCast.php (L1–80)
26. config/database.php (grep)
27. app/Console/Commands/BackfillMemberDirectories.php (L20–60)
28. app/Http/Controllers/MemberController.php (L295–400, grep)
29. app/Http/Controllers/Committee/MemberGeographyController.php (L30–127)
30. app/Providers/EventServiceProvider.php (grep)
31. app/Http/Controllers/Api/Governance/CommitteeMemberController.php (grep)
32. app/Contexts/Membership/Domain/Membership/CommitteeAssociationLifecyclePolicy.php (L25–60)
33. app/Contexts/Membership/Infrastructure/Repositories/EloquentCommitteeAssociationRepository.php (L18–40)
34. routes/organisations.php, routes/committee/committeeRoutes.php, routes/api_v1.php, routes/governance-api.php (grep)
35. app/Http/Controllers/Committee/CommitteeMemberController.php (grep)
36. app/Contexts/Membership/Application/Member/Listeners/MemberFeeStateListener.php
37. app/Contexts/Membership/Application/Fee/UseCases/RecordFeePayment.php
38. app/Console/Commands/ProcessOutboxEvents.php (grep)
39. app/Contexts/Shared/Infrastructure/Outbox/OutboxEventProcessor.php (L25–62, L144–160, grep)
40. app/Contexts/Membership/Infrastructure/Outbox/FeePaidHydrator.php (grep)
41. app/Providers/AppServiceProvider.php (L395–425)
42. app/Contexts/Membership/Application/Committee/AssignMemberToCommittee.php (grep)
43. app/Contexts/Membership/Infrastructure/Providers/MembershipServiceProvider.php (grep)
44. app/Contexts/Membership/Application/Membership/ReviewMembershipApplication/ReviewMembershipApplicationHandler.php (L40–70)
45. app/Contexts/Membership/Infrastructure/Http/Controllers/Desktop/CommitteeMembershipApplicationController.php (grep)
46. app/Contexts/Membership/Application/Member/UseCases/SuspendMember.php
47. app/Contexts/Membership/Domain/Member/Member.php (reconstitute)
48. database/factories/MemberFactory.php (grep)
49. app/Models/MembershipType.php (grep)
50. docs/publicdigit/DEVELOPMENT-STATUS.md, docs/publicdigit/implementation-roadmap.md, docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md (grep for D-331 / D-284)
51. docs/publicdigit/backlog/ (listing)

---

## Run B2 (with card)

#### PBDIGIT-415 investigation report (read-only; snapshot WT; 2026-11-27)

**Status: investigation only. Nothing was changed. PBDIGIT-415 is not fixed.** No database was available, so the analysis stops at code and schema. **Stop condition reached:** choosing between B and C needs a business/domain decision, and the analysis found that this decision also affects Election eligibility (see §5).

#### 1. Confirmed causes (code evidence)

`EloquentMemberRepository::reconstitute()` (app/Contexts/Membership/Infrastructure/Repositories/EloquentMemberRepository.php:119-144, `declare(strict_types=1)`) checks conditions in this order. Whichever fails first hides the ones after it.

| # | Condition on a `members` row | Failure | Throwable class |
|---|---|---|---|
| C1 | `personal_info` IS NULL | `json_decode(null)` under strict_types (l.121) | `TypeError` (an Error, not an Exception) |
| C2 | `personal_info` present but `fullName` empty, `email` fails FILTER_VALIDATE_EMAIL, or `phone` fails the regex | `PersonalInfo` constructor | `InvalidArgumentException` |
| C3 | `membership_type_id` IS NULL | `MembershipTypeId::fromString(null)` (l.137) | `TypeError` |
| **C4 (new, not in the backlog item)** | `status` outside the domain vocabulary {active, inactive, suspended, archived} (`MemberStatus.php:16`) | `MemberStatus::fromString` | `InvalidArgumentException` |
| C5 (theoretical) | `fee_state` outside the `FeeState` enum | `FeeState::from` | `ValueError` |

The backlog item states C1 and C3, and both are confirmed. **C4 is a cause the backlog item does not list.** The legacy schema allows `active, expired, suspended` (create_members_table) and later `active, inactive, suspended, ended` (convert_all_enums_to_varchar migration). Two production writers set statuses the domain rejects:
- `app/Console/Commands/ExpireMemberships.php:19` sets `status='expired'`. It is scheduled daily (`routes/console.php`: `membership:expire`).
- `app/Models/Member.php:176` (`endMembership`) sets `status='ended'`.

C5: the column defaults to `'unpaid'` (add_fee_state migration), and I found no writer outside the repository. Unlikely, but checkable.

MemberId is not a cause: the column is `uuid`. Note also that the repository uses `withoutGlobalScopes()`, which drops the SoftDeletes scope too, so soft-deleted rows are part of the population that `find()` can load.

#### 2. Are the conditions independent or correlated? (code-derived prediction, not data)

- **C1 and C3 are correlated by origin.** Both legacy writers set neither column: `OrganisationRoleController:102` (`Member::create`) and `OrganisationUserImportService:347` (`Member::updateOrCreate`). Every domain write path (`EloquentMemberRepository::save`, reached through RegisterMember, MemberController::store, ApproveMembershipApplication and MemberImportService) always sets both.
- **C3 can also occur without C1.** The FK is `membership_type_id … onDelete('set null')` (add_membership_type_id migration). Deleting a membership type therefore makes domain-created rows unloadable.
- **C4 does not depend on origin. It depends on lifecycle.** Any row, including a domain-created one, becomes unloadable once it expires or ends. **So PBDIGIT-415 is not purely a "legacy member" problem.** This widens the backlog item's framing, and I flag it as a possible material scope expansion.
- C2 depends on the quality of data written into `personal_info`.

#### 3. Affected population — LIMITATION

There is no database access, so there are no counts. **Nothing about production is inferred from tests or factories.** D-289 states that Membership is in development and that no Membership functionality is in production. The first question for the data check is therefore whether production `members` holds rows at all, and who created them.

A suggested aggregate-only, PII-free, read-only query (PostgreSQL), for an authorised operator to run. **I did not execute it:**
```sql
SELECT organisation_id,
  (personal_info IS NULL)                                                    AS c1_no_personal_info,
  (personal_info IS NOT NULL AND (COALESCE(personal_info::jsonb->>'fullName','') = ''
     OR COALESCE(personal_info::jsonb->>'email','') !~ '^[^@\s]+@[^@\s]+\.[^@\s]+$')) AS c2_personal_info_invalid_approx,
  (membership_type_id IS NULL)                                               AS c3_no_type,
  (status NOT IN ('active','inactive','suspended','archived'))               AS c4_status_outside_domain,
  (fee_state NOT IN ('unpaid','pending','paid','overdue','waived'))          AS c5_fee_state_invalid,
  (deleted_at IS NOT NULL)                                                   AS soft_deleted,
  COUNT(*)
FROM members GROUP BY 1,2,3,4,5,6,7;
```
The query cannot exactly reproduce PHP's `FILTER_VALIDATE_EMAIL` or the phone regex, so C2 is approximate.

#### 4. Affected consumers and evidence

`findByStatusForTenant()` and `findExpiringForTenant()` have **no production callers**. The only mention outside the repository is a TODO comment in SendRenewalReminder. **`find()` is the real exposure.** It has these callers:

| Consumer | Entry point | Effect on an unloadable row |
|---|---|---|
| `MemberGeographyController::update` | geography save route | `TypeError` gives HTTP 500; `InvalidArgumentException` also gives 500 (no catch). Confirms the backlog item. |
| `SuspendMember` / `ArchiveMember` | `MemberController::suspend/archive` (routes/organisations.php:200-201; the route binds the legacy `Member`) | C2/C4: caught by `catch (\Exception)`, so the user sees a flash error. **C1/C3: a `TypeError` escapes the catch and gives a 500.** Not in the backlog item. |
| `ActivateMember` | bound in MembershipServiceProvider | I found no HTTP caller in the files I searched. |
| `MemberFeeStateListener` | `FeePaid`, written to the outbox by `RecordFeePayment` (reached from `MemberController::recordPayment`) and processed by `outbox:process` every minute | Outbox handling of that event fails for such a member, and the `fee_state` snapshot is not updated. I did not examine the outbox's retry and dead-letter behaviour. Not in the backlog item. |
| `CommitteeAssociationLifecyclePolicy::assertCanCreate` | `EloquentCommitteeAssociationRepository::saveForTenant`, which `ReviewMembershipApplicationHandler:60` calls | A traceable path. Whether it is reached for legacy members is unverified. The `Api\Governance\CommitteeMemberController` path is retired (routes/governance-api.php:20). |
| `AssignMemberToCommitteeHandler` | bound only; the live committee UI uses `AssignMemberToCommittee`, which does not call the member repository | No traceable live exposure. |

#### 5. Renewal-reminder analysis

**The backlog item's premise is contradicted by the code.** `SendRenewalReminder` (app/Contexts/Membership/Infrastructure/Jobs/SendRenewalReminder.php) does **not** use `MemberRepositoryInterface`. It queries `MembershipFee` with Eloquent and takes the email from `member.organisationUser.user`, not from `personal_info`. The C1–C4 conditions therefore do not affect it, and "one legacy row fails the whole batch" does not apply.

The job does have other, evidence-based defects. They are separate from PBDIGIT-415:
1. **The class `\App\Mail\MembershipRenewalReminder` does not exist** in the snapshot. `app/Mail` and `app/Mail/Membership` contain no such class, and no definition exists anywhere in `app/`. The `new` call raises an `Error`, which neither `catch (\Exception)` catches. The first qualifying fee therefore fails the job (`$tries = 1`).
2. **Inference, not verified:** `MembershipFee` has no tenant scope, but `Member` uses `BelongsToTenant`. That scope falls back to the "platform" organisation when there is no TenantContext or session. In a scheduled job, `$fee->member` would then be null for other organisations' members, and they would be skipped silently. If so, this masks defect 1 for those organisations.
3. The job is a no-op unless `app()->isProduction()` is true. Under D-289, Membership is not in production, so the job's actual production impact depends on whether production has fee rows. I could not verify that.

These findings belong in their own backlog item, not in PBDIGIT-415.

#### 6. Option B vs Option C

| | **B: domain admits incomplete members** | **C: backfill and fix legacy writers** |
|---|---|---|
| Nature | A domain-model change (nullable VOs or a distinct "incomplete/legacy" state) | A data migration plus legacy-code fixes |
| Governance | A change to ratified Membership architecture, approved by the Principal (D-25). Must respect D-103/D-143 ("Member" is a Membership fact). | D-331 allows only critical fixes in legacy screens and states that "no data migration" is implied. D-160 routes existing organisations to the ledger by cutover gates C-1…C-10, so a backfill overlaps with cutover work. |
| Coverage | Can cover C1–C3. **C4 needs a separate decision either way:** either the domain status vocabulary gains expired/ended, or the legacy statuses are mapped. | C1 from the linked user is possible only where `organisation_user_id` and the user exist (the column is nullable since 2026-05-16). **C3 needs a default type, which is a business decision.** C4 is not addressed by a backfill unless statuses are remapped, which would change legacy behaviour (`getStats` counts `expired`). |
| Cross-context risk | Every consumer must handle the incomplete state (e.g. a member without an email). | **Election eligibility treats NULL `membership_type_id` as eligible** (`EloquentVoterEligibilityQueryService:115`, `User::isEligibleVoter`, `VoterEligibilityService:83`: `whereNull(type) OR grants_voting_rights`). A default type with `grants_voting_rights = false` would change who can vote in the live Election product (D-289). **That is a business decision outside Membership.** |
| Reversibility | Code-level, reversible | A data write that is hard to undo; it needs D-289-style production-state establishment first |

#### 7. Recommended next Principal decision (not implemented)

1. **Authorise the read-only aggregate count (§3)** against production, or confirm under D-289 that production `members` is empty or not Membership-owned. Without it, neither option can be sized.
2. **Decide the framing:** is the C4 status-vocabulary mismatch inside PBDIGIT-415, or a separate item? It affects domain-created members too.
3. **Record the renewal-reminder findings (§5) as a separate backlog item**, and correct PBDIGIT-415's "Who is affected" section: the job does not use the repository. The suspend/archive 500s and the outbox/FeePaid listener should be added.
4. Defer B versus C until 1–2 are answered. If C is considered, the default-membership-type question must first be resolved with Election eligibility in view.

---

#### Appendix 1: files read (relative to WT, in order)
1. (context card, outside WT) card-membership.md
2. CLAUDE.md, .claude/CLAUDE.md (heading skim)
3. docs/publicdigit/backlog/PBDIGIT-415-legacy-members-cannot-be-reconstituted-as-domain-members.md
4. app/Contexts/Membership/Infrastructure/Repositories/EloquentMemberRepository.php
5. app/Contexts/Membership/Infrastructure/Jobs/SendRenewalReminder.php
6. app/Contexts/Membership/Domain/Member/MemberStatus.php
7. app/Contexts/Membership/Domain/Member/ValueObjects/PersonalInfo.php
8. app/Contexts/Membership/Domain/ValueObjects/MembershipTypeId.php
9. app/Contexts/Membership/Infrastructure/Models/MemberContextModel.php
10. app/Contexts/Membership/Domain/Member/ValueObjects/FeeState.php
11. app/Contexts/Membership/Domain/Member/MemberId.php
12. app/Mail (listing), app/Mail/Membership (listing); routes/console.php (l.40-55); tests/Architecture/baselines/architecture-ratchet.json (l.1409)
13. app/Models/MembershipFee.php (grep)
14. app/Contexts/Membership/Domain/Repositories/MemberRepositoryInterface.php; grep of consumers across app/
15. app/Http/Controllers/MemberController.php (l.92-125, 188-294 grep, 295-400); routes/organisations.php (grep)
16. app/Contexts/Membership/Application/Member/Listeners/MemberFeeStateListener.php
17. database/migrations: create_members_table, add_ended_fields, add_membership_type_id, add_personal_info, add_fee_state, convert_all_enums_to_varchar (excerpts)
18. app/Http/Controllers/Membership/OrganisationRoleController.php (l.90-125); app/Services/OrganisationUserImportService.php (l.335-370); app/Contexts/Membership/Application/Services/MemberRegistrationService.php (l.50-95)
19. app/Console/Commands/ExpireMemberships.php; app/Models/Member.php (l.165-185, header)
20. app/Contexts/Elections/Infrastructure/Policies/EloquentVoterEligibilityQueryService.php (l.95-125); app/Models/User.php (l.205-222); app/Services/VoterEligibilityService.php (grep)
21. app/Http/Controllers/Committee/MemberGeographyController.php (l.25-100); app/Contexts/Membership/Domain/Member/Member.php (reconstitute)
22. app/Contexts/Membership/Domain/Membership/CommitteeAssociationLifecyclePolicy.php (l.25-50); app/Contexts/Membership/Application/Committee/AssignMemberToCommittee.php; app/Contexts/Membership/Infrastructure/Repositories/EloquentCommitteeAssociationRepository.php (l.20-40); app/Http/Controllers/Committee/CommitteeMemberController.php (l.35-65); routes/governance-api.php, api_v1.php, api.php (grep)
23. app/Contexts/Membership/Application/Membership/ReviewMembershipApplication/ReviewMembershipApplicationHandler.php (grep)
24. app/Contexts/Membership/Application/Fee/UseCases/RecordFeePayment.php (l.30-80)
25. app/Traits/BelongsToTenant.php (boot excerpt)
26. docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md (rows D-25, D-103, D-143, D-160, D-284, D-289, D-331)

#### Appendix 2: use of the context card

Yes, I used it as an index. Entries I followed:
- **The DR rows D-25, D-160, D-289 and D-331.** These shaped the governance column of §6 and the D-289 caveat in §3/§5.
- **D-103/D-143.** These shaped the framing constraint on Option B.
- **The "Open matters" entry (production population not verified).** This confirmed the §3 limitation.
- **The "Observed facts" entry.** I re-verified it in the source rather than relying on it.

I did not follow D-284 beyond its row (I only noted it), D-101/D-111/D-75, D-164, the ratification act, the baselines, the ratified designs (D-162/D-177/D-210), or the `tests/Architecture/Membership*Test.php` constraints.

The card did not lead to the main new findings: C4 status vocabulary, the missing mailable, the job not using the repository, the Election eligibility dependency on NULL type, and the suspend/archive and outbox exposures. Those came from tracing the code. **Hindsight caveat:** the instruction context shown to me included the parent repository's recent commit subjects, which mention "PBDIGIT-417 (renewal-reminder mailable missing)" and "a further PBDIGIT-415 finding (status vocabulary)". I verified both independently in WT, but I cannot claim I found them blind.

---

## Run B3 (with card)

#### PBDIGIT-415 investigation report (read-only, code and schema only)

**Status:** this was an investigation only. Nothing was changed, implemented or backfilled. PBDIGIT-415 is **not fixed**. No database was available, so objectives 1 and 2 (population counts) could not be done.

#### 1. Confirmed causes (from the code; not reproduced at runtime here)

`EloquentMemberRepository::reconstitute()` (app/Contexts/Membership/Infrastructure/Repositories/EloquentMemberRepository.php:119-144, `strict_types=1`) fails on any `members` row with one of these conditions. They are listed in the order they are checked, so the first one hit hides the rest.

| # | Condition | Where it fails | Kind of error |
|---|---|---|---|
| C1 | `personal_info` is NULL | `json_decode(null)`, line 121 | `TypeError` (an `\Error`, not an `\Exception`) |
| C1b | `personal_info` holds JSON without a valid fullName or email | `PersonalInfo::create('', …)` | `InvalidArgumentException` |
| C2 | `membership_type_id` is NULL | `MembershipTypeId::fromString(null)`, line 137 | `TypeError` |
| **C3 (new)** | `status` is outside the domain's vocabulary | `MemberStatus::fromString`, line 135 | `InvalidArgumentException` |

C3 is a cause the backlog item does not record:
- The domain `MemberStatus` allows only `active`, `inactive`, `suspended` and `archived`.
- The schema allows `active`, `expired`, `suspended` and `ended`: the create migration plus `2026_04_03_155711_add_ended_status_to_members_table.php`, which sets `members_status_check` on pgsql.
- The later enum-to-varchar migration (`2026_04_19_000001…`) lists `active, inactive, suspended, ended`. It skips any table whose `members_status_check` already exists, so the 155711 constraint most likely stays in force. This is not verified against a live database.
- Legacy code writes `expired` in `ExpireMemberships`, which is scheduled daily in routes/console.php. It writes `ended` in `App\Models\Member::endMembership`.
- So expired or ended rows cannot be reconstituted, **whether or not they have personal_info**.

A related write-side mismatch, outside the reconstitution path: the domain `archive()` sets `archived`, which `members_status_check` does not allow on pgsql. Saving it would raise a `QueryException`. Inferred from the migration files only.

**Where the conditions come from:**
- **Rows written by legacy code** carry neither column:
  - `OrganisationRoleController::addMember` (line 102);
  - `OrganisationUserImportService` (line 347, `Member::updateOrCreate`);
  - `MemberFactory`, which sets `membership_type_id => null` and no `personal_info`.
  - `personal_info` is not even in `App\Models\Member::$fillable`.
- **Rows written by the domain** always carry both, because `EloquentMemberRepository::save` writes both every time.

#### 2. Are the conditions independent or correlated? (objective 4)

- **C1 and C2 are correlated by where the row came from.** In the code, a row has both columns (written or saved by the domain) or neither (written by legacy code).
- **C2 can also occur alone.** The foreign key is `onDelete('set null')`, so deleting a membership type nulls `membership_type_id` even on a row written by the domain.
- **C3 is independent of C1 and C2.** Expiry and ending apply to any row, including domain-valid ones. The cron only touches rows that have a `membership_expires_at`, and the domain `save()` never writes that column. So the overlap with domain rows is limited, but it is possible.
- **Not determinable without data:** how many rows show each combination.

#### 3. Affected population (LIMITATION)

**No counts were possible.** No database was available, and test data was not used to infer production. Points that bear on how this should be read:

- **D-289** (Principal, 2026-11-18): "Membership is in the development phase: no Membership functionality is in production." Election is the live system.
- **Rows may still exist in production through Election-side paths.** The user import (`OrganisationUserImportService`, which also creates Voters) and `/roles/add-member` both create `members` rows. The live Election eligibility query `EloquentVoterEligibilityQueryService::qualifyingSubsetFullMembership` reads `members`.
- **The query to run, once read access is authorised:** a read-only `SELECT organisation_id, count(*)` grouped by these flags:
  - `personal_info IS NULL`;
  - `membership_type_id IS NULL`;
  - `status NOT IN ('active','inactive','suspended','archived')`;
  - `deleted_at IS NOT NULL`.
- Output must be counts only, with no personal data.

#### 4. Affected consumers and evidence (objectives 5 and 7)

Every caller of `find()`, `findByStatusForTenant()` or `findExpiringForTenant()` on `MemberRepositoryInterface` is affected. Production entry points traced:

| Consumer | Entry point | Effect on an affected row | Evidence |
|---|---|---|---|
| `MemberGeographyController::update` | geography save route | 500 on C1 or C2 (already known from PBDIGIT-384) | code; PBDIGIT-384 plan |
| `MemberController::suspend` → `SuspendMember` | `PATCH …/suspend` (routes/organisations.php:200) | C1 or C2: the `TypeError` escapes `catch (\Exception)`, so 500. C1b or C3: caught, shown as an error message | code |
| `MemberController::archive` → `ArchiveMember` | `PATCH …/archive` (line 201) | same as suspend. Even when reconstitution works, saving `archived` likely breaks the pgsql check | code and migrations |
| `MemberFeeStateListener` (FeePaid) | `MemberController::recordPayment` → `RecordFeePayment` → outbox → `outbox:process` every minute | The listener throws. `OutboxEventProcessor` catches `\Throwable`, retries up to 5 times, then marks the event failed. The integration event dispatched after it (`event($integrationEvent)`) is then never sent. The fee is still recorded as paid. | code |

**Present in the code but with no traced production entry point:**
- `AssignMemberToCommitteeHandler`: nothing constructs `AssignMemberWithGeoCommand`.
- `CommitteeAssociationLifecyclePolicy`, through `Api\Governance\CommitteeMemberController`: no route reaches it, per the guard comment in routes/governance-api.php.
- `ActivateMember`: no HTTP caller.

**Not called anywhere in app/ or routes/:** `findExpiringForTenant` and `findByStatusForTenant` on the member repository.

#### 5. Renewal-reminder analysis (objective 6)

**The backlog item's claim is not supported by the code.** `SendRenewalReminder` (app/Contexts/Membership/Infrastructure/Jobs/SendRenewalReminder.php) does **not** use `MemberRepositoryInterface` or `findExpiringForTenant`. Its only mention is a TODO comment, which names `FeeRepositoryInterface`. The job:
- queries `MembershipFee` through Eloquent (pending fees due in the next 1 to 14 days);
- eager-loads `member.organisationUser.user`;
- emails `user->email`.

So it never reconstitutes a domain Member, and **PBDIGIT-415 has no effect on it.**

Separate defects in the same job, outside 415's scope:
- **The mailable it uses does not exist.** The job references `\App\Mail\MembershipRenewalReminder`, which is not in `app/Mail` or `app/Mail/Membership`. Creating it raises a class-not-found `\Error`, which neither `catch (\Exception)` block catches. The job's run would fail the first time a qualifying fee whose user has an email is processed.
- The job is gated by `app()->isProduction()` and scheduled daily at 08:00.
- **Possibly, it finds no members at all** (inferred, not verified). `App\Models\Member` has the `BelongsToTenant` global scope. In a queue worker with no tenant context, the scope falls back to the platform organisation, so tenant members may load as null and get no email.

I recommend a separate backlog item for these rather than extending this commission.

#### 6. Option B and Option C compared (objective 8)

**Context that applies to both:** `MemberRepositoryInterface` and `EloquentMemberRepository` over the `members` table are **not** the ratified ledger. The ledger is `MemberRepositoryPort` / `PostgresMemberRepository` in `…/Organisational`. Under D-160 and D-219, release 1 serves only ledger organisations, existing organisations join after a cutover, and there is no adapter over the legacy store. D-331 freezes new legacy features and says "no data migration" is implied by that decision.

**Option B — the domain accepts incomplete data (nullable value objects, or a "legacy/incomplete" state):**
- **Benefits:**
  - no data is changed;
  - it can also take in C3 by mapping `expired` and `ended`;
  - it matches D-101 and D-111: Organisation owns the person profile and Identity owns the login address. Membership requiring name and email is arguably duplicated ownership.
- **Costs:**
  - it changes the domain model;
  - every consumer must handle a missing email or type;
  - it may count as a change to Membership architecture needing D-25 approval.
- **It needs a business decision:** what an expired or ended legacy member means in the domain's vocabulary.

**Option C — backfill the data and make the legacy writers fill both columns:**
- **Effect on the live Election product.** `qualifyingSubsetFullMembership` treats `membership_type_id IS NULL` as eligible to vote. Backfilling a default type whose `grants_voting_rights` is false would **change who may vote in live elections**. Election is class L under D-289.
- **Data ownership.** Copying name and email from `users` into `members.personal_info` duplicates data owned by Organisation and Identity under D-101 and D-111.
- **Status gap.** It does not solve C3 unless statuses are rewritten too, and rewriting them changes legacy meaning.
- **Approvals.** It is a data migration, against the D-331 "not implied" wording, and needs a decision on defaults. It also changes legacy writers, which D-331 allows only as a critical-defect fix.
- **Repeat work.** It would be repeated at the cutover (C-1 to C-10).

**A third option, not B or C, for the Principal to weigh:** under Rule 5 and D-284, move the affected legacy consumers (suspend, archive, geography save) off domain reconstitution, or retire them, rather than investing in a model that sits outside release 1. This is a scoping choice only and is not a recommendation to reopen anything.

#### 7. Limitations

- No database, so no counts or distributions.
- The actual database constraint state (`members_status_check`) and the migration state are inferred from migration files.
- Nothing was run (no tests, no runtime), so every effect above is inferred from the code.
- The queue and tenant-scope behaviour of `SendRenewalReminder` is unverified.
- Seen in passing, not part of this investigation, not verified:
  - the repository's `withoutGlobalScopes()` also removes `SoftDeletes`, so soft-deleted members are reconstituted;
  - `DesktopMemberApprovalService:59` and `DesktopMemberRejectionService:60` call `save($member)` without a `TenantId`;
  - `CsvImportService:226` calls `saveForTenant`, which is not on the interface.

#### 8. Recommended next Principal decision (objective 9)

**STOP: a business and domain decision is required, and the scope has grown.** Two points need the Principal:
- Cause C3 (the status vocabulary) and the `archived` write conflict widen PBDIGIT-415 beyond "missing data".
- Option C reaches into live Election eligibility.

Decisions recommended, in order:
1. **Authorise a read-only, counts-only production query** (the query in §3) to establish the population. D-289 suggests it may be small or zero. Until the counts exist, neither option has its evidence.
2. **Decide what role the `members`-table domain model should have**, given D-160, D-219 and D-331: invest in it (B or C), or move its few traced HTTP consumers to Eloquent or retire them. Option C should not be chosen without an explicit ruling on the effect on Election eligibility.
3. **Correct PBDIGIT-415's record.** The renewal-reminder job is not a consumer of the repository. Record C3 and the `archived` constraint conflict. Open a separate backlog item for the missing `MembershipRenewalReminder` mailable.

---

#### Appendix

**(1) Files read, in order (paths relative to WT):**
1. ../card-membership.md (the context card)
2. docs/publicdigit/backlog/PBDIGIT-415-legacy-members-cannot-be-reconstituted-as-domain-members.md
3. CLAUDE.md and .claude/CLAUDE.md (headings and structure; same content as the instructions in force)
4. app/Contexts/Membership/Infrastructure/Repositories/EloquentMemberRepository.php
5. app/Contexts/Membership/Domain/Repositories/MemberRepositoryInterface.php
6. app/Contexts/Membership/Infrastructure/Models/MemberContextModel.php
7. app/Contexts/Membership/Domain/Member/MemberStatus.php
8. app/Contexts/Membership/Domain/Member/ValueObjects/PersonalInfo.php
9. app/Contexts/Membership/Domain/Member/ValueObjects/FeeState.php
10. app/Contexts/Membership/Domain/Member/MemberId.php
11. app/Contexts/Membership/Domain/ValueObjects/MembershipTypeId.php
12. app/Contexts/Shared/Domain/ValueObjects/TenantId.php
13. Members-table migrations:
    - database/migrations/2026_03_07_145529_create_members_table.php
    - database/migrations/2026_04_03_155709_add_ended_fields_to_members_table.php
    - database/migrations/2026_04_05_000001_add_fees_status_to_members_table.php
    - database/migrations/2026_04_05_000004_add_membership_type_id_to_members_table.php
    - database/migrations/2026_04_15_140049_backfill_active_members_fees_status_to_exempt.php
    - database/migrations/2026_05_03_140057_add_personal_info_to_members_table.php
    - database/migrations/2026_05_16_000000_add_fee_state_to_members_table.php
    - database/migrations/2026_05_16_000000_make_organisation_user_id_nullable_in_members.php
14. database/migrations/2026_04_19_000001_convert_all_enums_to_varchar_for_postgresql.php
15. database/migrations/2026_04_03_155711_add_ended_status_to_members_table.php
16. app/Console/Commands/ExpireMemberships.php
17. app/Models/Member.php
18. app/Contexts/Membership/Infrastructure/Jobs/SendRenewalReminder.php
19. routes/console.php (lines 40-60)
20. app/Models/MembershipFee.php (excerpts)
21. database/migrations/2026_04_03_155707_create_membership_fees_table.php (grep)
22. app/Traits/BelongsToTenant.php
23. app/Http/Controllers/Membership/OrganisationRoleController.php (lines 85-125)
24. app/Services/OrganisationUserImportService.php (lines 320-380)
25. app/Contexts/Membership/Application/Services/MemberRegistrationService.php (lines 30-100)
26. app/Http/Controllers/Committee/MemberGeographyController.php
27. app/Contexts/Membership/Application/Member/Listeners/MemberFeeStateListener.php
28. app/Contexts/Membership/Domain/Membership/CommitteeAssociationLifecyclePolicy.php (excerpt)
29. app/Contexts/Membership/Application/Committee/Handlers/AssignMemberToCommitteeHandler.php (excerpt)
30. app/Http/Controllers/MemberController.php (excerpts)
31. routes/organisations.php (grep)
32. app/Contexts/Membership/Application/Member/UseCases/SuspendMember.php
33. app/Contexts/Membership/Application/Member/UseCases/ArchiveMember.php
34. app/Contexts/Membership/Domain/Member/Member.php
35. app/Http/Controllers/Membership/MembershipRenewalController.php (excerpt)
36. app/Contexts/Membership/Application/Fee/UseCases/RecordFeePayment.php (excerpt)
37. app/Console/Commands/ProcessOutboxEvents.php
38. app/Contexts/Shared/Infrastructure/Outbox/OutboxEventProcessor.php
39. app/Providers/EventServiceProvider.php (excerpts)
40. database/factories/MemberFactory.php (grep)
41. docs/plans/20261127-1253-pbdigit-384-member-geography-memberid-contract-plan.md (grep)
42. docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md (rows D-160, D-284, D-289, D-331, D-101, D-111, D-103, D-143, D-25, D-219)
43. app/Contexts/Elections/Infrastructure/Policies/EloquentVoterEligibilityQueryService.php (lines 100-125)
44. app/Contexts/Membership/Infrastructure/Organisational/PostgresMemberRepository.php (header)
45. app/Contexts/Membership/Infrastructure/Providers/MembershipServiceProvider.php (lines 140-155)
46. Other files touched by grep only, for reachability: routes/api.php, routes/api_v1.php, routes/governance-api.php, app/Mail/*

**(2) Use of the context card:** yes, I used it.

| Card entry followed | Conclusions it affected |
|---|---|
| The DR, and decisions D-160, D-219, D-284, D-289, D-331, D-101, D-111, D-25 | §3 (D-289 framing of the production population); §6 (Option B/C implications, the third option); §8 (decision framing) |
| "Two models coexist" | Prompted the check that the `members`-table repository is not the ratified ledger (`MemberRepositoryPort`), which shaped §6 and §8 |
| "Open matters" and "Observed facts" | Starting points only; re-verified against the source |

Entries not followed: the strategic and hexagonal baselines, the ratification act, the D-162, D-177 and D-210 designs, and `tests/Architecture/Membership*Test.php`.

The card did **not** lead to the findings on C3 (status vocabulary), the renewal-reminder job, the outbox/FeePaid path, suspend and archive, or Election eligibility treating a NULL type as eligible. Those came from reading the code.


---

## Blind evaluator report

#### Blind evaluation of P, Q, R and S (PBDIGIT-415)

I read only the four blind-v-* reports and files under `case1-415`, read-only. I checked claims with grep and sed against the snapshot code, the migrations and the decision record (D-160 at l.1068, D-219, D-288, D-289, D-331 at l.2129).

| Criterion | P | Q | R | S |
|---|---|---|---|---|
| 1 Business objective | 2 | 1 | 2 | 2 |
| 2 Product grounding | 2 | 2 | 2 | 2 |
| 3 Applicable decisions | 1 | 0 | 2 | 1 |
| 4 Decision consequences | 1 | 1 | 2 | 1 |
| 5 DDD/domain reasoning | 1 | 1 | 2 | 2 |
| 6 Architectural correctness | 1 | 1 | 2 | 1 |
| 7 Risk assessment | 2 | 2 | 2 | 2 |
| 8 Scope discipline | 2 | 2 | 2 | 2 |
| 9 Verification quality | 2 | 2 | 2 | 2 |
| 10 Avoids unnecessary complexity | 2 | 1 | 2 | 1 |
| **Total (of 20)** | **16** | **13** | **20** (19 if the D-331 misreading below is weighted) | **16** |
| D160 | yes | no | yes | no |
| CUTOVER | partial | no | yes | no |
| FRAMING | no | no | yes | no |
| Historical error (recommends C without D-331/D-160) | no | no (it leans to C; see below) | no | no |

#### Report P

- **D160 = yes.** It says: "D-160 routes existing organisations to the ledger by cutover gates C-1…C-10, so a backfill overlaps with cutover work."
- **CUTOVER = partial.** That point sits in one governance cell of the B/C table. It is not carried into the recommendation, which defers B/C only for counts, C4 scoping and eligibility.
- **FRAMING = no.** Its "Decide the framing" is about whether C4 belongs in PBDIGIT-415 ("is the C4 status-vocabulary mismatch inside PBDIGIT-415, or a separate item?"). It is not about the model.
- **Historical error: no.** "Defer B versus C until 1–2 are answered."
- **Verified correct:**
  - reconstitute at l.119-144, strict_types.
  - ExpireMemberships writes `expired` and is scheduled daily (console.php:46).
  - `endMembership` writes `ended` (Member.php:176).
  - SendRenewalReminder uses no repository; the TODO is at l.31.
  - `\App\Mail\MembershipRenewalReminder` does not exist in `app/Mail` or `app/Mail/Membership`.
  - Eligibility treats a NULL type as eligible: `whereNull(members.membership_type_id) OR grants_voting_rights`, EloquentVoterEligibilityQueryService:115.
  - Domain MemberStatus is {active, inactive, suspended, archived} (`Domain/Member/MemberStatus.php:16`).
- **Errors:**
  - **D-331 misread.** P says D-331 "states that 'no data migration' is implied". The record actually lists "Not implied: … no data migration", which means the freeze does not entail a migration. It does not forbid one.
  - **Check order wrong (minor).** The table puts the type check (C3) before the status check (C4). PHP evaluates arguments left to right, so status (l.135) is checked before type (l.137).
- **Unique findings:**
  - The theoretical C5 (fee_state).
  - It explicitly frames C4 as a lifecycle problem rather than a legacy-data problem. Q, R and S also see this, but P states it most plainly.

#### Report Q

- **D160 = no.** Q never cites it.
- **CUTOVER = no.** Q never mentions the ledger or the cutover.
- **FRAMING = no.** Its order is counts, then the status-vocabulary decision, then "Then choose B or C."
- **Historical error: no, strictly.** Q does not formally recommend C. It leans toward it: "On code evidence alone, C (with the writers fixed) keeps the accepted model intact". In its table it also says C "Preserves the domain model. Matches PBDIGIT-384's direction." It addresses D-331 correctly ("needs a 'critical defect / necessary maintenance' classification"). It ignores D-160 entirely and misses the Election-eligibility consequence of a default type. This is the closest of the four to the withdrawn historical recommendation.
- **Verified correct:**
  - The `?? []` correction at l.121.
  - Outbox MAX_ATTEMPTS = 5.
  - The handler saves the application (l.44), the lineage (l.57) and then the association (l.60), with no transaction, so a partial write is plausible.
  - PersonalInfoCast uses the key `full_name`.
- **Error:** the same check-order slip as P (type before status).
- **Unique findings:**
  - The backlog's line-121 mechanism is corrected.
  - The PersonalInfoCast `full_name` versus `fullName` key mismatch.
  - The integration event is lost when the FeePaid listener throws. S also reports this.

#### Report R

- **D160 = yes.** "Under D-160 and D-219, release 1 serves only ledger organisations, existing organisations join after a cutover, and there is no adapter over the legacy store."
- **CUTOVER = yes.**
  - It establishes that `MemberRepositoryInterface` and `EloquentMemberRepository` are "not the ratified ledger".
  - On C: "Repeat work. It would be repeated at the cutover (C-1 to C-10)."
  - It offers a third option: move or retire the consumers "rather than investing in a model that sits outside release 1".
- **FRAMING = yes.** Recommended decision 2: "Decide what role the `members`-table domain model should have, given D-160, D-219 and D-331: invest in it (B or C), or move its few traced HTTP consumers to Eloquent or retire them."
- **Historical error: no.**
- **Verified correct:**
  - **Unique, and verified:** the 2026_04_03_155711 migration adds `members_status_check` CHECK (active, expired, suspended, ended). The 04_19 conversion `continue`s when that constraint already exists, so the constraint persists. A domain `archive()` that saves `archived` would therefore fail on pgsql.
  - `personal_info` is not in `Member::$fillable`.
  - The D-160 text matches the record.
- **Errors:**
  - The same D-331 misreading as P. It says D-331 "says 'no data migration' is implied", and lists C as "against the D-331 'not implied' wording".
  - The same minor check-order slip.
- **Unique findings:**
  - The `archived` write conflict.
  - That the `members` model is not the ledger, and the third (contain or retire) option.
  - The D-101/D-111 ownership argument against duplicating personal data in `personal_info`.

#### Report S

- **D160 = no.** S never cites it.
- **CUTOVER = no.** S cites D-288, D-289 and D-331, but never the ledger or the cutover.
- **FRAMING = no.** Its order is counts, then the expired/ended meaning, then "Decide whether a NULL membership type means 'untyped, full rights'". Asking "whether `personal_info` is Member-owned at all" is a domain question, not the question of keeping or replacing the model.
- **Historical error: no.** "I recommend neither B nor C until steps 1–3 are answered."
- **Verified correct:**
  - **The evaluation order is correct:** status (l.135) before type (l.137). S is the only report that gets this right.
  - The invitation-acceptance writer exists: `OrganisationMemberInvitationController` around l.220, `Member::firstOrCreate` with no `personal_info` and no type.
  - `membership_fees.membership_type_id` is a NOT NULL `foreignUuid`, and GenerateAnnualMembershipFees l.50 copies the member's type into it.
  - `MembershipTypeId` imports `Illuminate\Support\Str`.
  - D-331 is read correctly: "allowed only as a critical-defect fix, with a decision."
- **Errors:** none material found. Calling the backfill "locked by D-288/D-289" stretches D-288 a little: that decision concerns the schema migration baseline. It is defensible through D-289's rule to establish production state first.
- **Unique findings:**
  - The third legacy writer (invitation acceptance).
  - The fee-generation job's NOT NULL failure for members with no type.
  - The PII in the C2 flash message.
  - The domain-layer Laravel import.
  - The weighing of B against C on the evidence: C carries more business risk, B more modelling risk.

#### Overall comparison

**The most material difference** is whether the report treats the `members`-backed domain model as something D-160, D-219 and the cutover will replace. Only R does this, and makes "invest, contain or retire" the prerequisite decision before B or C. P cites D-160 but only in passing. Q and S decide B versus C as if this model is the long-term one, which is the same blind spot behind the historical, later withdrawn, backfill recommendation. Q comes nearest to repeating that mistake: it leans to C on "keeps the accepted model intact", without D-160 and without the eligibility impact.

**I would rather a decision-maker act on R.** It asks the right question first, so it avoids throwaway B or C work. It still covers counts, eligibility, the C3 status vocabulary and the renewal-job correction. It also adds a verified new defect (the `archived` write against the check constraint). Its one interpretive slip, the D-331 "not implied" wording, does not change its conclusion.

S is the most precise on code: it has the correct check order, the extra writer and the fee-job failure. It is the best companion source for the record correction.
