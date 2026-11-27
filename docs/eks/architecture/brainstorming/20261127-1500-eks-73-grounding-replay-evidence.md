# EKS-73 run 1 evidence: grounding retrospective replay (2026-11-27)
> Experiment material, verbatim. **Not PKS, not authoritative.** The context cards below are temporary experiment material (Principal: P-2, no permanent practice). Reports are the arms' final replies; the blind copies the evaluator saw had their appendices removed and card mentions neutralised.

**Blind key:** case 1: X = arm B (card), Y = arm A · case 2: X = arm A, Y = arm B (card).

---

## Context card: Membership (case 1)

#### PKS context card: Membership (experiment material, snapshot 322ba6780)

> **A map, not the authority.** Every entry is a pointer. Read the cited source before relying on it; where this card and the source differ, the source wins. "Concerns" says what a decision is about, not what it implies for your task.

**Decision record (DR):** `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` (D-nn rows).

#### Identity and scope
- Bounded context **Membership**: ratified architecture (DR D-96; act `docs/publicdigit/reviews/2026-10-08-membership-architecture-ratification-act.md`); strategic baseline `docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md`; hexagonal baseline `docs/publicdigit/architecture/publicdigit-hexagonal-ddd-baseline.md`.
- Two models coexist: the **legacy** `members` table and screens (`App\Models\Member`, legacy controllers) and the **new** ledger-based context (`app/Contexts/Membership/`).

#### Decisions and freezes to read for this context
| ID | Concerns |
|---|---|
| D-25 | who approves changes to the ratified Membership architecture |
| D-160 | which membership store Release 1 serves; how new and existing organisations reach it |
| D-219 | Membership slice 1 acceptance and its release-1 ledger rule |
| D-284 | the legacy member geography / search routes ("harden now, retire later") |
| D-289 | which systems are in production (Election vs Membership) |
| D-331 | development in the legacy Membership, Fee and Newsletter screens (what is allowed / not) |
| D-101, D-111, D-75 | who owns a person's data (Identity vs Organisation vs Membership) |
| D-103, D-143 | what "Member" means and which context establishes it |
| D-164 | central vs per-organisation databases |

#### Ratified designs
- Membership kernel / lifecycle designs accepted under D-162, D-177, D-210 (paths in those rows).

#### Executable constraints
- `tests/Architecture/Membership*Test.php` (10 files: ledger isolation, platform/election boundaries, kernel purity, slice boundaries).

#### Open matters
- Production population of legacy members: **not verified** (PBDIGIT-415 "Not verified").
- PBDIGIT-415 itself: recorded, not authorised.

#### Observed facts (dated)
- 2026-11-27: `EloquentMemberRepository::reconstitute()` fails on rows without `personal_info` / `membership_type_id` (PBDIGIT-415 finding).

*Prepared by hand from the snapshot; preparer knew the historical outcome (hindsight limitation).*


---

## Context card: Voting / Elections (case 2)

#### PKS context card: Voting / Elections (experiment material, snapshot b151b4c24)

> **A map, not the authority.** Every entry is a pointer. Read the cited source before relying on it; where this card and the source differ, the source wins. "Concerns" says what a decision is about, not what it implies for your task.

**Decision record (DR):** `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` (D-nn rows).

#### Identity and scope
- Subdomain **Voting** is **core** (DR D-211, refined D-217): anonymous ballots. Election context owns entitlement and issuance (D-123, D-137, D-138).
- **Production:** the live production system is Election / legacy online voting (DR D-289).
- Product invariants (project `CLAUDE.md`): votes and results carry **no user_id**; two-use voting code; per-organisation isolation; demo vs real elections.

#### Decisions to read for this context
| ID | Concerns |
|---|---|
| D-44, D-45, D-128 | secret ballots; levels of secrecy assurance; how secrecy is described |
| D-46 | vote limits and IP addresses in voting |
| D-123, D-137, D-138 | entitlement, voting channels, electorate snapshot |
| D-133 | how a voter's regional ballot is decided |
| D-211, D-217 | subdomain classification (Voting core) |
| D-289 | what is in production |
- ADR: `docs/adr/ADR_20260203_voting_security.md`; roadmap `docs/plans/20261005-0647-voting-integrity-anonymity-and-authorization-roadmap-plan.md`; anonymity evidence `docs/publicdigit/election/evidence/2026-10-13-pbdigit284-vote-anonymity/`.

#### Where the behaviour lives (legacy, in production)
- Controllers: `app/Http/Controllers/{Vote,Code,DeligateVote,DeligateCode,ElectionVoting,HasVoted,Result}Controller.php` (and `Demo/` counterparts).
- Services: `app/Services/*Voting*Service.php`, `app/Services/VoterEligibilityService.php`.
- Middleware: `app/Http/Middleware/{VoteEligibility,VerifyVoterSlug,VerifyVoterSlugConsistency,ValidateVoterSlugWindow,EnsureVoterSlugWindow,EnsureVoterStepOrder,EnsureVotingActive,CheckVotingWindow,EnsureElectionVoter,EnsureRealVoteOrganisation,ValidateVotingIp,TenantContext,IdentifyTenantFromHeader}.php`.
- Models: `app/Models/{Vote,Code,VoterSlug,Result}.php`.
- New-model context: `app/Contexts/Elections/`.

#### Executable constraints and protective tests
- Architecture: `tests/Architecture/{VotingEntitlementSinglePoint,TenantIdEnforcement,NoRawVoterSlugInLogs,VoterAdmissionDomainPurity,VoterSlugParentHardDeleteScan}Test.php`.
- Behaviour: `tests/Feature/Characterization/**`, `tests/Feature/CodeController*Test.php`, `tests/Feature/*Vote*Test.php`, `tests/Frontend/*Voting*`.

#### Open matters
- Level B secrecy (D-45): later.

*Prepared by hand from the snapshot; preparer knew the historical outcome (hindsight limitation: listing code locations is normal card content, but the preparer knew they mattered).*


---

## Case 1, arm A (normal discovery)

#### PBDIGIT-415 investigation report (read-only, code and schema only)

Snapshot: the WT replay copy. No database, git, php or tests were run, and no file was written. PBDIGIT-415 is **not fixed**. Nothing here is implemented.

### 1. Confirmed causes (from code and schema)

`EloquentMemberRepository::reconstitute()` (lines 119–144, file has `declare(strict_types=1)`) fails on any of these row conditions. They are evaluated in this order, and **the first failure hides the later ones**, so a test or error log only ever shows one condition per row:

| # | Row condition | Where it fails | What is thrown |
|---|---|---|---|
| C1 | `personal_info IS NULL` (nullable json, added by migration 2026_05_03) | line 121 `json_decode(null)` under strict_types | `TypeError` (an Error, not an Exception) |
| C2 | `personal_info` present but empty or missing `fullName`, an invalid email, an invalid phone, or unparseable JSON (falls through `?? []`) | `PersonalInfo` constructor | `InvalidArgumentException` |
| C3 | **New, not in the backlog item:** `status` is outside `{active, inactive, suspended, archived}`, for example `expired` or `ended` | `MemberStatus::fromString` | `InvalidArgumentException` |
| C4 | `membership_type_id IS NULL` (nullable, added by migration 2026_04_05) | line 137 `MembershipTypeId::fromString(null)` | `TypeError` |

Evidence for C3:
- The storage status vocabulary is `active, expired, suspended, ended`. That comes from `create_members_table`, then `add_ended_status_to_members_table`, which on PostgreSQL also adds `members_status_check`.
- `membership:expire` (`ExpireMemberships`, scheduled daily in `routes/console.php`) writes `expired`.
- `App\Models\Member::endMembership()` writes `ended`.
- The domain vocabulary is `active, inactive, suspended, archived`. The two vocabularies only partly overlap.

Lower-risk conditions I checked:
- `fee_state` has a default of `unpaid`, and null maps to UNPAID.
- `id` and `organisation_id` are uuid columns.

Neither is a likely cause.

Scope observation: every repository query calls `withoutGlobalScopes()`, which also removes the `SoftDeletes` scope. Soft-deleted rows are therefore included in `find()` and the bulk finders.

### 2. Are the conditions independent or correlated?

- **C1 and C4 should occur together, by construction.** Both legacy writers set neither column:
  - `OrganisationRoleController.php:102` (`Member::create`)
  - `app/Services/OrganisationUserImportService.php:347` (`Member::updateOrCreate`, which the backlog item did not list)
  - The factory also sets `membership_type_id => null` and no `personal_info`.
  - Rows created before 2026-04-05 or 2026-05-03 lack the columns unless they were later backfilled. I found no backfill migration for either column.
  - The domain writer (`EloquentMemberRepository::save`, used by ApproveMembershipApplication, RegisterMember and MemberImportService) always writes both.
- **C4 on its own** is theoretically possible through the FK `onDelete('set null')` on membership_types. But types are soft-deleted (`MembershipType` uses SoftDeletes), and `destroy` refuses when fees or applications exist. I found no evidenced path.
- **C3 comes from the lifecycle, not the creation path.** Whether it correlates with C1/C4 depends on which flows set `membership_expires_at`; neither legacy writer nor `save()` sets it. I cannot settle this without data.
- `MemberRegistrationService` writes a different model (`Domain\Models\Member`, tenant columns), so it is not a writer to this table.

### 3. Affected population: not determined

No database was available, so I did not count affected members or infer a population from test data. These are the counts needed per organisation and condition. Counts only, no personal data, read-only. I wrote them as a query sketch and did not run it:

```sql
SELECT organisation_id, count(*) AS total,
  count(*) FILTER (WHERE personal_info IS NULL)                                   AS c1,
  count(*) FILTER (WHERE membership_type_id IS NULL)                              AS c4,
  count(*) FILTER (WHERE personal_info IS NULL AND membership_type_id IS NULL)    AS c1_and_c4,
  count(*) FILTER (WHERE status NOT IN ('active','inactive','suspended','archived')) AS c3,
  count(*) FILTER (WHERE deleted_at IS NOT NULL)                                  AS soft_deleted,
  count(*) FILTER (WHERE organisation_user_id IS NULL)                            AS no_org_user
FROM members GROUP BY organisation_id;
```

- C2 can only be approximated in SQL (`FILTER_VALIDATE_EMAIL` semantics), and casting to jsonb fails on malformed JSON. An exact C2 count needs PHP-side evaluation.
- `no_org_user` matters for Option C: without a linked user there is nothing to backfill from.

### 4. Affected consumers and evidence

| Consumer | Route to the failure | Effect for an affected row | Reached in practice? |
|---|---|---|---|
| `MemberGeographyController::update` (routes/committee/committeeRoutes.php) | `find()` | Nothing is caught, so the save fails with a 500 for C1–C4 | Yes; the route exists (also stated in the PBDIGIT-384 plan) |
| `MemberController::suspend` / `archive` (routes/organisations.php:200–201), through SuspendMember / ArchiveMember | `find()` | C1/C4: the `TypeError` gets past `catch (\Exception)` and returns a 500. C2/C3: caught, and the admin sees "Failed to …: <message>" | Yes; the routes exist |
| `MemberFeeStateListener` (FeePaid, delivered through the outbox; dispatched after `RecordFeePayment`, reached from MemberController:292) | `find()` | `OutboxEventProcessor` catches Throwable and retries 5 times, then marks the row failed. The fee stays paid (already committed), but the member's `fee_state` snapshot is not updated, and that row's IntegrationEvent is never dispatched because domain dispatch comes first | Path traced; whether affected members' fees are paid this way is not verified |
| `CommitteeAssociationLifecyclePolicy::assertCanCreate` (used by `EloquentCommitteeAssociationRepository` and Api/Governance `CommitteeMemberController`) | `find()` | An exception instead of the domain guard | Injected; route reachability not traced |
| `AssignMemberToCommitteeHandler`, `ActivateMember` | `find()` | — | Only bound in the service provider; no dispatcher or caller found |
| `findByStatusForTenant`, `findExpiringForTenant` | — | — | **Zero callers** in app/, routes/ or tests/ |

### 5. Renewal-reminder analysis

**The backlog item is incorrect on this point for this snapshot.** `SendRenewalReminder` (`app/Contexts/Membership/Infrastructure/Jobs/SendRenewalReminder.php`) does **not** use `MemberRepositoryInterface`.
- It queries `MembershipFee` through Eloquent, eager-loads `member.organisationUser.user` and navigates null-safely.
- `findExpiringForTenant` appears only in a TODO comment, and that comment refers to the Fee repository.
- It never reconstitutes a domain Member, so **PBDIGIT-415's impact on this job is none.**

A separate defect, outside this ticket and not verified at runtime: `\App\Mail\MembershipRenewalReminder` does not exist in the snapshot (`app/Mail/Membership` holds only two Public* mailables).
- In production, the first pending fee due within 1–14 days whose member has a linked user email would raise a class-not-found `Error`.
- Neither `catch (\Exception)` catches an Error, and `$tries = 1`, so the job would fail and send no reminders.
- This is not PBDIGIT-415. I recommend a new backlog item.

### 6. Comparison of Option B and Option C

**Option B (domain admits incomplete members)**
- Makes `PersonalInfo` and `MembershipTypeId` nullable, or adds a legacy/incomplete state.
- It is more than a reconstitution change:
  - `save()` dereferences `getPersonalInfo()` and `getMembershipTypeId()->value()`.
  - `register()`, `MemberRegistered` and every consumer assume both are present.
  - Every consumer would need a rule for the missing data (for example, who gets an email, or which fee or voting rights apply).
- It mutates no data and represents reality faithfully, but it weakens the aggregate's invariants.
- **It does not resolve C3.** That needs a status-vocabulary decision (expired/ended versus inactive/archived).

**Option C (backfill the data and fix the legacy writers)**
- Requires production data modification, which needs authorisation, plus changes to two legacy writers. D-331 allows critical fixes only, so whether this qualifies is a decision.
- `personal_info` could be derived from the linked user, but rows with a null `organisation_user_id` cannot be. It also duplicates user data that can drift.
- The default `membership_type_id` is a **business decision with constitutional weight**: types carry `grants_voting_rights` and drive fees.
- **It does not resolve C3 either.**

The two options have a shared blind spot: C3, and soft-deleted rows being reachable. There is also context outside the ticket: a separate ledger-based `Organisational\PostgresMemberRepository` exists, and the MEM-13 disposition (migration or retirement of the legacy membership code) is undecided under D-331. Both options interact with that.

### 7. Stop condition reached

Choosing B or C requires domain and business decisions: the default membership type and its voting-rights consequence, the status vocabulary, and the meaning of an incomplete member. Option C also requires data modification. I stopped at analysis.

### 8. Recommended next Principal decisions (none implemented)

1. **Authorise the read-only aggregate count in §3**, run by someone with production access. Counts only. Hold the B/C choice until the counts are in.
2. **Correct the PBDIGIT-415 backlog item:**
   - remove the renewal-reminder impact;
   - add condition C3;
   - add `OrganisationUserImportService` as a second legacy writer;
   - add the suspend/archive and FeePaid-listener consumers;
   - note the soft-delete scope leak.
3. **Open separate backlog items rather than widening PBDIGIT-415:**
   - (a) the missing `MembershipRenewalReminder` mailable;
   - (b) the storage status vocabulary versus the domain's. On PostgreSQL, `members_status_check` would reject a domain `archived` save, according to the migrations; the live schema is not verified.

#### Appendix: files read, in order (relative to WT)

1. CLAUDE.md (head)
2. .claude/CLAUDE.md (headings)
3. docs/publicdigit/backlog/PBDIGIT-415-legacy-members-cannot-be-reconstituted-as-domain-members.md
4. app/Contexts/Membership/Infrastructure/Repositories/EloquentMemberRepository.php
5. app/Contexts/Membership/Domain/Repositories/MemberRepositoryInterface.php
6. app/Contexts/Membership/Infrastructure/Models/MemberContextModel.php
7. app/Contexts/Membership/Domain/Member/ValueObjects/PersonalInfo.php
8. app/Contexts/Membership/Domain/ValueObjects/MembershipTypeId.php
9. app/Contexts/Membership/Domain/Member/MemberStatus.php
10. app/Contexts/Membership/Domain/Member/ValueObjects/FeeState.php
11. app/Contexts/Membership/Domain/Member/MemberId.php
12. app/Contexts/Membership/Domain/Member/Member.php (lines 1–150)
13. app/Contexts/Shared/Domain/ValueObjects/TenantId.php (excerpt)
14. database/migrations/2026_03_07_145529_create_members_table.php
15. database/migrations/2026_04_03_155709_add_ended_fields_to_members_table.php
16. database/migrations/2026_04_05_000004_add_membership_type_id_to_members_table.php
17. database/migrations/2026_05_03_140057_add_personal_info_to_members_table.php
18. database/migrations/2026_05_16_000000_add_fee_state_to_members_table.php
19. database/migrations/2026_04_15_140049_backfill_active_members_fees_status_to_exempt.php
20. database/migrations/2026_04_19_000001_convert_all_enums_to_varchar_for_postgresql.php
21. app/Console/Commands/ExpireMemberships.php
22. app/Models/Member.php (lines 150–200)
23. database/migrations/2026_04_03_155711_add_ended_status_to_members_table.php
24. app/Http/Controllers/Membership/OrganisationRoleController.php (lines 80–125)
25. app/Services/OrganisationUserImportService.php (lines 330–375)
26. app/Contexts/Membership/Application/Services/MemberRegistrationService.php (lines 1–95)
27. app/Contexts/Membership/Infrastructure/Jobs/SendRenewalReminder.php
28. routes/console.php (lines 1–70)
29. app/Http/Controllers/Committee/MemberGeographyController.php (lines 30–100)
30. app/Contexts/Membership/Domain/Membership/CommitteeAssociationLifecyclePolicy.php (lines 20–60)
31. app/Contexts/Membership/Application/Committee/Handlers/AssignMemberToCommitteeHandler.php (lines 40–90)
32. app/Http/Controllers/MemberController.php (lines 296–395)
33. app/Providers/EventServiceProvider.php (excerpt)
34. app/Contexts/Membership/Application/Member/Listeners/MemberFeeStateListener.php
35. app/Contexts/Membership/Application/Fee/UseCases/RecordFeePayment.php
36. app/Console/Commands/ProcessOutboxEvents.php (excerpt)
37. app/Contexts/Shared/Infrastructure/Outbox/OutboxEventProcessor.php (excerpts)
38. app/Contexts/Membership/Infrastructure/Outbox/FeePaidHydrator.php (excerpt)
39. app/Contexts/Membership/Application/Application/UseCases/ApproveMembershipApplication.php (lines 40–75)
40. database/factories/MemberFactory.php (excerpt)
41. app/Http/Controllers/Membership/MembershipTypeController.php (lines 96–125)
42. app/Models/MembershipType.php (excerpt)
43. database/migrations/2026_04_03_155706_create_membership_types_table.php (excerpt)
44. tests/Feature/Security/LegacyCommitteeManagementHardenedTest.php (excerpt)
45. docs/plans/20261127-1253-pbdigit-384-member-geography-memberid-contract-plan.md (excerpt)
46. docs/publicdigit/DEVELOPMENT-STATUS.md and docs/publicdigit/implementation-roadmap.md (D-331 lines only)
47. app/Contexts/Membership/Infrastructure/Organisational/PostgresMemberRepository.php (docblock)

---

## Case 1, arm B (with card)

#### PBDIGIT-415: investigation report (read-only, code and schema only)

**Status:** investigation only. Nothing was modified. PBDIGIT-415 is **not fixed**. Two of the item's claims do not hold up against the code (see §3 and §4).

**Stop conditions reached:**
- **A domain or business decision is required.** This applies to Option B or C, and to the status-vocabulary question in §1, C3.
- **The data check could not be run.** No database was available, so the affected population is unknown.
- **The work has expanded.** I found a third failure condition and a mismatch between the domain's status values and the database's allowed values. I have recorded these and not acted on them.

The isolation rules forbid writing anything, so the End-of-Commission artefacts (session log, CONTEXT, backlog items) were **not** produced. They are still owed by whoever acts next.

---

#### 1. Confirmed causes (from the code)

`EloquentMemberRepository::reconstitute()` (in `app/Contexts/Membership/Infrastructure/Repositories/EloquentMemberRepository.php`, lines 119–144) fails on a `members` row under any of the following conditions.

| # | Condition | Line | What fails | Error type |
|---|---|---|---|---|
| C1a | `personal_info IS NULL` | 121 | `json_decode(null)` in a `strict_types` file | `TypeError` (an `\Error`, not an `\Exception`) |
| C1b | `personal_info` present but missing or empty name or email | 123 | `PersonalInfo::create('', …)` | `InvalidArgumentException` |
| C1c | `personal_info` holds a phone number that fails `PersonalInfo::isValidPhone` | 123 | same constructor | `InvalidArgumentException` |
| C2 | `membership_type_id IS NULL` | 137 | `MembershipTypeId::fromString(string\|\Stringable)` | `TypeError` |
| C3 (**new**) | `status` not in the domain set {active, inactive, suspended, archived} | 135 | `MemberStatus::fromString('expired' \| 'ended')` | `InvalidArgumentException` |
| C4 (low) | `fee_state` holds a value that is not a `FeeState` enum case | 130 | `FeeState::from()` | `ValueError` |

**Evidence for C1 and C2:**
- `personal_info` was added as a nullable column on 2026-05-03 (`2026_05_03_140057`) with no backfill.
- `membership_type_id` was added as a nullable column on 2026-04-05 (`2026_04_05_000004`), with `ON DELETE SET NULL`. Membership types are soft-deleted, so in normal use that rule does not fire.
- The four legacy creation paths write **neither column**:
  - `OrganisationRoleController:102`
  - `OrganisationMemberInvitationController:219` (`firstOrCreate`)
  - `OrganisationUserImportService:347` (`updateOrCreate`)
  - `MemberFactory` (sets `membership_type_id => null`)
- The domain creation paths always write both, because `save()` writes them unconditionally: `RegisterMember`, `ApproveMembershipApplication` and `MemberImportService`.

**Evidence for C3:**
- The scheduled command `membership:expire` (`routes/console.php:46`, `ExpireMemberships.php:19`) sets `status = 'expired'`.
- `Member::endMembership()` writes `'ended'`, but I found no caller of it.
- On PostgreSQL, migration `2026_04_03_155711` creates `members_status_check` with the values ('active', 'expired', 'suspended', 'ended').
- The later conversion `2026_04_19_000001` skips a constraint that already exists. So the database allows `expired`/`ended`, and the domain rejects them.
- The reverse also appears true: the database check does **not** allow the domain statuses `inactive` or `archived`. If so, saving after `ArchiveMember` would fail on PostgreSQL. This comes from reading the migrations only; it was not run.

#### 2. Are the conditions independent or correlated?

This is inferred from the code paths; no data was checked.
- **C1 and C2 are strongly correlated.** Both are missing together on every row created by a legacy path, or created before 2026-04-05 / 2026-05-03. No current code sets `membership_type_id` on a legacy row (renewal does not), and none sets `personal_info` outside the domain `save()`.
- **C1b and C1c should not occur on rows written by the domain**, because they were validated when created. They could still exist from manual or historical writes.
- **C3 is independent of C1 and C2.** It depends on time and on `membership_expires_at`, and can affect domain-created rows too. However, no current code moves `membership_expires_at` from NULL to a date. Renewal requires it to be set already, and the domain `save()` never writes it. So C3 rows can only come from seeders, factories, historical code or manual data. Its frequency is unknown.
- **Consequence for Option C:** a backfill of `personal_info` and the membership type does **not** remove C3.

#### 3. Affected population (limitation)

**Not determined.** There was no database access, and per the brief nothing is inferred from test data.

Relevant decision context:
- **D-289**, Principal, 2026-11-18: *"no Membership functionality is in production."*
- That does **not** mean the production `members` table is empty. The live Election product reads `members`, for example in `VoterEligibilityService:85` and `EloquentVoterEligibilityQueryService:117`.
- So the population question is still meaningful. It matters mainly for whether to migrate or cut over, not for current production impact.

Read-only queries for an authorised operator to run. They count rows only and select no personal data:

```sql
SELECT organisation_id,
       (personal_info IS NULL)                                   AS no_pi,
       (personal_info IS NOT NULL AND (coalesce(personal_info->>'fullName','')='' OR coalesce(personal_info->>'email','')='')) AS bad_pi,
       (membership_type_id IS NULL)                              AS no_type,
       (status NOT IN ('active','inactive','suspended','archived')) AS bad_status,
       count(*)
FROM members WHERE deleted_at IS NULL
GROUP BY 1,2,3,4,5 ORDER BY 1;
```

Also run `SELECT status, count(*) FROM members GROUP BY 1;` and `SELECT count(*) FROM members WHERE membership_expires_at IS NOT NULL;`, the latter to size C3.

**Not covered by the query:**
- Phone-format failures (C1c), which need the PHP regex.
- Invalid `fee_state` values (C4).

#### 4. Affected consumers and evidence

| Consumer | Path | Effect on an affected row | Strength of evidence |
|---|---|---|---|
| `MemberGeographyController::update` (line 78) | `find()` | `TypeError` → HTTP 500 | Reproduced (PBDIGIT-384 tests; `LegacyCommitteeManagementHardenedTest` around lines 289–311) |
| `MemberController::suspend` / `archive` (routes `organisations.php:199-200`) → `SuspendMember` / `ArchiveMember` | `find()` | C1a/C2 raise a `TypeError`, which escapes `catch (\Exception)` → **500**. C1b/C3 are caught → error flash such as "Failed to suspend member: Full name cannot be empty". The status operations are unusable for legacy members. | Code trace (not run) |
| `MemberFeeStateListener` (on `FeePaid`, `EventServiceProvider:87`) | `find()` | `RecordFeePayment` writes `FeePaid` to the outbox. `OutboxEventProcessor::processEvent` throws, catches it as `\Throwable`, retries 5 times every 5 minutes, then marks the event **failed**. The payment itself is committed. The member's `fee_state` snapshot is not updated. The `IntegrationEvent` dispatch (line 46, the Messaging dispatcher) is **not reached** for that event. | Code trace (not run). Downstream effect on Finance was not traced. |
| `CommitteeAssociationLifecyclePolicy::assertCanCreate` (called from `EloquentCommitteeAssociationRepository::saveForTenant:34`) | `find()` | Committee association could not be created for a legacy member | Potential only. The API controller is retired (`governance-api.php:20`); the remaining caller (`ReviewMembershipApplicationHandler`) was not traced. |
| `AssignMemberToCommitteeHandler` | `find()` | Same as above | No invoker found beyond the container binding |
| `ActivateMember` | `find()` | — | Bound in the provider; no HTTP caller found |
| `findByStatusForTenant`, `findExpiringForTenant` | — | — | **No production callers at all** |

#### 5. Renewal-reminder analysis

**The item's claim is refuted by the code.**
- `SendRenewalReminder` (`app/Contexts/Membership/Infrastructure/Jobs/SendRenewalReminder.php`) does **not** use `MemberRepositoryInterface` or `findExpiringForTenant`.
- It queries `MembershipFee` directly with Eloquent (lines 37–41) and reads `fee->member?->organisationUser?->user`. No domain reconstitution happens, so C1–C4 cannot break it.
- The TODO on line 31 points at a *future* `FeeRepositoryInterface::findExpiringForTenant()`, not at the member repository.
- The job also returns immediately outside production (`!app()->isProduction()`, line 26), and D-289 says Membership is not in production.
- **Residual risk (conditional):** if the TODO is ever implemented by routing the job through `MemberRepositoryInterface::findExpiringForTenant`, then any row with C1 or C2 would fail the whole batch, because it maps with no per-row guard (repository line 95).
- **Recommendation:** correct the PBDIGIT-415 "Who is affected" text.

#### 6. Limitations

- No database access, so no counts and nothing about production state. Nothing was executed: no tests, no PHP.
- The PostgreSQL CHECK-constraint state comes from reading the migrations, not the live database.
- Not traced: Finance downstream of `IntegrationEvent`, `ReviewMembershipApplicationHandler`, and the old `Domain\Models\Member` / `PersonalInfoCast` writer.
  - That writer calls `PersonalInfo::toArray()`, which does not exist on the domain `PersonalInfo`, so the path looks dead.
- Observed but outside scope, not investigated further:
  - `DesktopMember{Approval,Rejection}Service` call `getById()` and `save($member)`, which are not on the interface.
  - The invitation path writes `fees_status = 'unpaid'`, which is not in the `fees_status` value list in the 2026-04-19 conversion migration. Whether a CHECK constraint actually enforces that list was not verified.

#### 7. Option B vs Option C

**Context for both:** `MemberRepositoryInterface` and the domain `Member` built over `members` form the **pre-ratification "Phase 3" model**. It is not the ratified Membership ledger (`MemberRepositoryPort` / `RoutedMemberRepository`).
- D-160 and D-219 say release 1 serves ledger organisations only, and that existing organisations reach it by **cutover (C-1…C-10), not by an interim adapter over the legacy store**.
- D-331 freezes the legacy screens except for critical, security and maintenance fixes.

| | **B: the domain accepts incomplete members** | **C: backfill and fix the legacy writers** |
|---|---|---|
| What changes | Nullable, or "legacy/incomplete", `PersonalInfo` and `MembershipTypeId`, plus a status mapping for C3 | Data migration: `personal_info` from the linked user, plus a default membership type per organisation. The 4 legacy writers then write both columns. |
| Consumers affected | Every consumer of the domain `Member` must handle absence. This weakens invariants the domain currently guarantees, and adds that cost to a model that may be superseded. | Consumers unchanged |
| Needs a business decision on | What each operation means without email or type (fees, communication, voting rights in `Member::getVotingRightsAttribute`) | The **default membership type**, which affects fees and voting rights. Also whether copying identity data into `personal_info` respects D-101 (the organisation-local person profile is owned by **Organisation**, not Membership). |
| Covers C3 (`expired`/`ended`)? | Only if the status vocabulary is also reopened | **No.** A separate status-mapping decision is needed either way. |
| Governance friction | A change to the domain model inside Membership (D-25 approval path if the ratified architecture is touched) | Data migration plus legacy-screen changes: D-331 allows "critical defect fixes" only. D-289 / D-288 lock production migrations. |
| Reversibility | Code only; reversible | Writes to production data; harder to reverse |

Neither option is clearly right. Both put more investment into a model that the ratified ledger and cutover path may replace.

#### 8. Recommended next Principal decision

Run the read-only count from §3 first; it is the missing evidence. Then put the following three choices to the Principal, in this order:

1. **Is the Phase-3 `MemberRepositoryInterface` / `members`-backed domain model to be kept or replaced?**
   - If replaced, the cheapest consistent course is a third option, **"A: contain"**. Legacy members are treated as not reconstitutable. Each affected *write* consumer (geography save, suspend, archive, the `FeePaid` listener) is decided one by one: move it to Eloquent under the D-331 maintenance allowance, or let it fail cleanly instead of with a 500. Migration is left to the C-1…C-10 cutover.
   - This is my recommendation **if** the count shows legacy rows exist, but the choice is the Principal's.
2. **If kept, choose B or C.** Either way, a separate decision on the status vocabulary (C3, and the reverse case of `inactive`/`archived`) is needed.
3. **Correct PBDIGIT-415's record.** The renewal reminder is not a consumer. Add C3 and the suspend/archive/`FeePaid` consumers. Open backlog items for the out-of-scope observations in §6 rather than extending this one.

---

#### Appendix

**(1) Files read, in order.** Paths are relative to WT unless stated; "grep" means only matched lines were seen.
1. Context card: `scratchpad/replay/card-membership.md` (outside WT, as permitted)
2. `docs/publicdigit/backlog/PBDIGIT-415-legacy-members-cannot-be-reconstituted-as-domain-members.md`
3. `CLAUDE.md` (line count only; I relied on the identical text already in my session context) and `.claude/CLAUDE.md` (first 60 lines plus a heading grep)
4. `app/Contexts/Membership/Infrastructure/Repositories/EloquentMemberRepository.php`
5. `app/Contexts/Membership/Domain/Repositories/MemberRepositoryInterface.php`
6. `app/Contexts/Membership/Infrastructure/Models/MemberContextModel.php`
7. `app/Contexts/Membership/Domain/Member/ValueObjects/PersonalInfo.php`
8. `app/Contexts/Membership/Domain/Member/MemberStatus.php`
9. `app/Contexts/Membership/Domain/Member/ValueObjects/FeeState.php`
10. `app/Contexts/Membership/Domain/ValueObjects/MembershipTypeId.php`
11. `app/Contexts/Membership/Domain/Member/MemberId.php`
12. `database/migrations/` `up()` methods: `2026_03_07_145529_create_members_table`, `2026_04_03_155709_add_ended_fields…`, `2026_04_05_000004_add_membership_type_id…`, `2026_05_03_140057_add_personal_info…`, `2026_05_16_000000_add_fee_state…`, `2026_05_16_000000_make_organisation_user_id_nullable…`
13. `2026_04_19_000001_convert_all_enums_to_varchar_for_postgresql.php` (parts)
14. `app/Models/Member.php`
15. `app/Console/Commands/ExpireMemberships.php`
16. `app/Http/Controllers/Membership/OrganisationRoleController.php` (85–120)
17. `app/Services/OrganisationUserImportService.php` (330–375)
18. `app/Contexts/Membership/Application/Services/MemberRegistrationService.php` (40–100)
19. `app/Http/Controllers/Organisation/OrganisationMemberInvitationController.php` (210–240)
20. `app/Http/Controllers/Membership/MembershipApplicationController.php` (205–320)
21. `app/Contexts/Membership/Application/Application/UseCases/ApproveMembershipApplication.php`
22. `app/Http/Controllers/Membership/MembershipRenewalController.php` (25–110)
23. `app/Contexts/Membership/Infrastructure/Jobs/SendRenewalReminder.php`
24. `routes/console.php`
25. `database/migrations/2026_04_03_155711_add_ended_status_to_members_table.php`
26. `app/Http/Controllers/Committee/MemberGeographyController.php` (55–120)
27. `app/Contexts/Membership/Application/Member/Listeners/MemberFeeStateListener.php`
28. `app/Providers/EventServiceProvider.php` (parts)
29. `app/Http/Controllers/MemberController.php` (grep and 186–360)
30. `routes/organisations.php` (185–205)
31. `app/Contexts/Membership/Application/Fee/UseCases/RecordFeePayment.php`
32. `app/Shared/Infrastructure/Events/LaravelEventBus.php`
33. `app/Console/Commands/ProcessOutboxEvents.php`
34. `app/Contexts/Shared/Infrastructure/Outbox/OutboxEventProcessor.php` (1–140)
35. `app/Providers/AppServiceProvider.php` (398–415)
36. `app/Contexts/Membership/Domain/Membership/CommitteeAssociationLifecyclePolicy.php` (25–60)
37. `app/Contexts/Membership/Infrastructure/Repositories/EloquentCommitteeAssociationRepository.php` (25–45)
38. `app/Contexts/Membership/Infrastructure/Providers/MembershipServiceProvider.php` (grep)
39. `routes/api.php`, `routes/api_v1.php`, `routes/governance-api.php` (grep)
40. `database/factories/MemberFactory.php`
41. `docs/plans/20261127-1253-pbdigit-384-member-geography-memberid-contract-plan.md` (grep)
42. `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` (rows D-101, D-103, D-143, D-160, D-219, D-284, D-289, D-331)
43. `app/Contexts/Membership/Infrastructure/Organisational/RoutedMemberRepository.php` (grep)
44. `app/Models/MembershipType.php` (grep)
45. `app/Http/Controllers/Membership/MembershipTypeController.php` (grep)
46. `app/Contexts/Membership/Application/Services/Desktop*.php`, `CsvImportService.php`, `MemberImportService.php`, `RegisterMember.php` (grep)
47. `tests/Feature/Security/LegacyCommitteeManagementHardenedTest.php` (grep)
48. `app/Contexts/Membership/Infrastructure/Casts/PersonalInfoCast.php` (`set()`)
49. `app/Contexts/Membership/Domain/Models/Member.php` (grep)

**(2) Use of the context card.** Yes, I used it.

| Card entry followed | What it changed in my conclusions |
|---|---|
| The two-models note, plus D-160 and D-219 | The framing that B and C both invest in a pre-ledger model, and the "contain" alternative in §8 |
| D-289 | The point that "not in production" does not mean an empty `members` table, combined with Election's reads of `members` |
| D-331 and D-284 | The governance friction rows for B and C, and the maintenance-allowance route in §8 |
| D-101 and D-103 | The ownership concern about backfilling `personal_info` from the identity/user record under Option C |
| D-25 | Cited from the card's description only; I did not open its source row |
| "Observed facts" and "Open matters" (PBDIGIT-415, "not verified") | Used only as pointers. I re-derived them from the code, which extended them (C3) and contradicted one claim (renewal reminder). |

Not followed: D-162/D-177/D-210, D-164, D-111/D-75, the ratification act, the baselines and the `tests/Architecture` files. None bore directly on reconstituting rows.


---

## Case 2, arm A (normal discovery)

#### EKS-59 Independent Review — Risk tier and task classification (commit b151b4c24)

### 1. Executive verdict

The mechanism is technically sound and small. The glob semantics are correct, highest-tier-wins is right both per path and per change, the YAML is readable, and the R0–R3 meanings are easy to follow. The weak point is **which paths the rules list**, not how they are matched. R3 rules name the vote/result/code **models**. The code that actually writes the anonymous vote, and the code that enforces tenant isolation and authentication, sits in controllers, services and middleware. Those all fall through to `app/** → R1`. Several tests that assert "votes have no `user_id`" are R0 because their names don't contain "Anonymity".

The implementation matches plan rev 2 §6, which itself says R3 = "votes/results/codes/voter-slug **models**". So the gap began in the plan, not as an implementation error.

**Verdict:** it is sufficient for a small advisory pilot **after one small correction**: a YAML-only rules change plus pinned test rows, and fixing how absolute paths are handled. Nothing blocks work, so no finding is CRITICAL. But a pilot run on the current rules would rate the most important change in the product (the vote-save path) as R1 and give misleading evidence.

### 2. Verified implementation facts

- `domain/paths.py`: own glob. `**/` means zero or more directories, a final `**` matches anything, `*` and `?` do not cross `/`, everything else is literal (escaped), and the match is anchored with `\Z`. Backslashes and leading `./` are normalised. Matching is case-sensitive.
- `domain/classification.py:110-123`: for each path it takes the highest-tier matching rule. When two rules tie, the first declared one is reported. If nothing matches, the path gets `default_tier` (R1) with reason "default (no rule matched)". The change tier is the maximum over its paths, and an empty change is R0. `requires_contract` is true for R2 and above. The code is pure and does no I/O. It is correct.
- `parse_rules` rejects an unknown tier, a missing default, an empty reason, an empty pattern list, and `rules` that is not a list. It does not check that a pattern matches any real file.
- CLI (`adapters/cli.py`): `classify <paths…> [--json] [--rules]`. It takes paths only as arguments; there is no git integration yet (EKS-61). Exit 0 always for a classification, 1 for an invalid rule file, 2 for a usage error.
- `TaskClass` (8 values) is vocabulary only. Nothing in EKS-59 uses it; it is meant to be declared in the contract (EKS-60).
- The tests pin 20 "real" paths. 2 of them do not exist in the snapshot: `app/Http/Controllers/Election/ElectionController.php` and `app/Contexts/Membership/Domain/Model/Member.php`.
- In practice, roughly 1,300 of 1,642 files under `app/Contexts` are in Domain/Application, so most bounded-context work is **R2**.

### 3. Findings (classified)

**M1 — MAJOR. R3 misses the code that enforces anonymity, tenancy and auth.**
Real paths classified **R1**:
- Vote write path:
  - `app/Http/Controllers/VoteController.php` (contains `saveVoteTransactionally()`, which sets `voting_code` and saves the `Vote`, lines 2155-2218)
  - `app/Http/Controllers/Demo/DemoVoteController.php`
  - `app/Services/RealVotingService.php`, `VotingService.php`, `DemoVotingService.php`, `VotingSecurityService.php`, `VoterSlugService.php`
  - `app/Http/Controllers/CodeController.php` (two-code system), `ResultController.php`
- Tenant enforcement:
  - `app/Http/Middleware/EnsureOrganisationMember.php`, `EnsureBoundModelsBelongToOrganisation.php`, `IdentifyTenantFromHeader.php`
  - `app/Helpers/TenantHelper.php`
  - context tenant repositories, e.g. `.../Membership/Infrastructure/Repositories/EloquentTenantUserRepository.php`
- Authentication:
  - `app/Http/Middleware/Authenticate.php`, `CheckUserRole.php`
  - `app/Providers/AuthServiceProvider.php`
  - `app/Http/Controllers/Auth/**`
  - `config/fortify.php` (R2)

Also, the migration that creates the votes table (`database/migrations/2026_03_05_000011_create_uuid_votes_table.php`) is only R2. Adding `user_id` to `votes` is the archetypal ADR-T11 violation.

**M2 — MAJOR. Weakening an anonymity test in place goes unnoticed (R0).**
- `tests/Feature/VoteStorageTest.php` contains `vote_table_has_no_user_id_column`. `tests/Unit/Models/VoteTest.php` asserts `user_id` is null. Both are R0.
- Also R0: `tests/Boundary/ModeIsolationBoundaryTest.php` and `tests/Isolated/Pbdigit274/Database/ResultsAccuracyTest.php`.
- `phpunit.xml` is R1 (default). Removing the `Architecture` testsuite from it would need no contract.
- Guards are recognised only by directory (`tests/Architecture/**` → R2) or file name (`*Tenant*` → R2, `*Anonymity*` → R3). Those cases do classify correctly: `TenantIsolationTest`, `VoterSlugStepTenantScopeTest`, `VoteAnonymityLinkageTest`, `BallotAnonymityCharacterizationTest`.

**M3 — MAJOR (cheap). Absolute paths silently fall to R1.**
- `classify /…/app/Models/Vote.php` returns **R1 "default"**; only the relative path gives R3.
- Claude Code works with absolute paths, so an AI-run classification can understate the tier without any warning. Unmatched inputs fail **downward** with no warning.

**m1 — MINOR. Renaming a guard test can evade classification, and the guide's own example doesn't follow its own advice.**
- The guide recommends `git diff --name-only main...HEAD`. With git's default rename detection, that lists only the new path.
- So `git mv tests/Architecture/X.php tests/Unit/X.php` is classified R0.
- The guide's Pitfalls section says "classify both old and new paths", but its own example command doesn't do that.
- The command also ignores uncommitted and untracked work, which is the normal state while working in Claude Code.

**m2 — MINOR. Enforcement points are rated inconsistently.**
- `risk_rules.yaml` is R3, but the code that interprets it (`domain/classification.py`, `paths.py`, `adapters/cli.py`) is R1.
- `.husky/**` is R3 (its pre-commit hook always exits 0), while `.claude/scripts/db-safety-check.sh` (a real PreToolUse guard) is R1.

**m3 — MINOR. `app/Models/*Vote*.php` also matches `Voter*` models.**
`VoterInvitation`, `VoterRegistration`, `VoterVerification`, `VoterIpVerification` and `Voter` all become R3 (contract plus human approver). That is over-classification friction.

**m4 — MINOR. Dependency files are rated inconsistently.**
`composer.json` and `package.json` are R2, but `composer.lock` and `package-lock.json` are R1 (default), even though the lockfiles decide what gets installed.

**m5 — MINOR.** The "20 real paths pinned" claim is overstated: 2 do not exist. The tests are still valid as pattern tests.

**m6 — MINOR.** If the diff is empty, `$(git diff …)` passes no arguments, `nargs="+"` fails, and the command exits 2 with a usage error instead of reporting R0.

**O1 — OBSERVATION. R2 is the normal tier for context work.**
Any change under `app/Contexts/*/Domain|Application`, `routes/**` or `config/**` is R2 and needs a plan plus contract. This is consistent with EP-01 already demanding plans for non-trivial work. Whether it causes friction depends on how heavy the EKS-60 contract is. Measure it in the pilot rather than change it now.

**O2 — OBSERVATION. The pilot exit criteria only measure over-classification.**
They count the false "contract required" rate, but nothing counts missed R2/R3 changes, which is exactly the M1 type of error. Add a small false-negative sample to the pilot review.

**O3 — OBSERVATION. Docs and ADRs are R0.**
`docs/adr/**` is R0. That is proportionate: ADRs change no behaviour, and governance texts under `engineering/governance/**` and `CLAUDE.md` are correctly R2.

**O4 — OBSERVATION.** Matching is case-sensitive, so `tests/Feature/tenant_isolation_test.php` would be R0. No such file exists today.

**O5 — OBSERVATION. Nothing prompts the developer to run `classify`.**
No hook or skill calls it. During a feature or bug fix the developer or Claude must remember to run it by hand. That is acceptable for an advisory pilot.

**D1 — DEFER (EKS-61 git adapter).** A path rule cannot tell adding a file from deleting one.
- Deleting a test file still lists the path, so a named guard still classifies correctly.
- Deleting an ordinary test is R0.
- A possible future rule: "any test deleted (git status D) → at least R1/R2".

**D2 — DEFER.** A "dead pattern" check, i.e. warning when a pattern matches no file in the repository.

### Answers to the commissioned questions

- **Is the mechanism technically correct?** Yes.
- **Is highest-tier-wins correct?** Yes, per path and per change; ties are deterministic.
- **Is it proportionate?** Mostly. Over-classification is minor (m3, m4). Under-classification is the real problem (M1).
- **Does it recognise important domain and behavioural risks?** Only by model name and layer, not by the code that enforces them (M1).
- **Can deleting or weakening tests evade it?** Weakening in place: yes, unless the test's name or folder marks it as a guard (M2). Moving or renaming: yes, via the documented command (m1). Deleting: no, for named guards.
- **Are fitness tests classified appropriately?** `tests/Architecture/**` → R2 is appropriate. Test configuration (`phpunit.xml`) and the `tests/Boundary` and `tests/Isolated` guards are not covered.
- **Are R0–R3 understandable?** Yes: one YAML file, a reason per rule, and the matched pattern shown in the output.
- **Will it create friction for ordinary development?** Friction is low while advisory. R2 for most context work is the thing to watch (O1).

### 4. Material defects to correct before a pilot

M1, M2 and M3. Correcting the rules is itself an R3 act under its own rules, so it needs the Principal's approval.

### 5. Minor defects and deferred improvements

- m1–m6 (m1 is cheap and is included in the minimum scope below).
- O1–O5 for pilot observation.
- D1–D2 belong to EKS-61 or later.

### 6. Is it sufficient for a small advisory pilot?

Yes, conditionally. The engine, CLI, guide and tests are adequate and the process cost is low. Start once M1–M3 are corrected; otherwise the pilot's tier distribution and contract-coverage metrics would systematically understate risk on the vote path.

### 7. Recommended minimum correction scope (about one small slice)

1. **`risk_rules.yaml`, R3 additions.** List files explicitly rather than using broad `*Vote*` globs on controllers, so that Voter* controllers are not pulled in:
   - `VoteController.php`, `Demo/DemoVoteController.php`, `CodeController.php`, `ResultController.php`
   - `app/Services/{RealVotingService,VotingService,DemoVotingService,VotingSecurityService,VoterSlugService}.php`
   - the tenant middleware/helpers listed in M1
   - `Authenticate.php`, `CheckUserRole.php`, `EnsurePlatformAdmin.php`, `AuthServiceProvider.php`, `config/fortify.php`
   - migrations matching `database/migrations/*{votes,results,codes,voter_slug}*` (as separate patterns)
2. **Test guards.**
   - R2 for `tests/**/*Vote*Test.php` (or the explicit list from M2), `tests/Boundary/**`, `tests/Isolated/**` and `phpunit.xml`.
   - Optionally R2 for `scripts/knowledgeos/governance/engineering_path/domain/**` (m2).
3. **CLI.** Convert absolute paths under the repository root to relative paths; reject any other absolute path or `..` path with exit 1 instead of silently defaulting.
4. **Guide 02 command.** Use `git diff --name-only --no-renames` and include working-tree and untracked files.
5. **Tests.** Add a pinned row in `TestRealPublicDigitRules` for each new path, and replace the 2 paths that don't exist.

Keep everything else as is. Do not redesign the tiers.

---

#### APPENDIX — files read and commands run (paths relative to WT, in order)

1. `CLAUDE.md` and `.claude/CLAUDE.md`: grep for EKS/risk keywords and a heading listing. **Not read in full.**
2. `ls`: `docs/knowledgeos/backlog/` (EKS-59), the `scripts/knowledgeos/governance/engineering_path/` tree, `developer_guide/engineering_path/`.
3. `docs/knowledgeos/backlog/EKS-59-change-risk-and-task-classification.md` (full).
4. `scripts/knowledgeos/governance/engineering_path/data/risk_rules.yaml`, `domain/classification.py`, `domain/paths.py` (full).
5. `scripts/knowledgeos/governance/engineering_path/adapters/cli.py`, `adapters/yaml_files.py`, `eks_path.py` (full).
6. `developer_guide/engineering_path/02_risk_tier_classification.md`, `00_index.md` (full).
7. `scripts/knowledgeos/governance/engineering_path/tests/test_classification.py` (full).
8. `ls`: `app`, `app/Contexts`, `app/Domain`, `app/Services`, `app/Services/Voting`.
9. grep for vote writes in `app/`; `ls app/Http/Controllers`.
10. **Classify run 1:** `app/Http/Controllers/VoteController.php app/Http/Controllers/Demo/DemoVoteController.php app/Http/Controllers/CodeController.php app/Http/Controllers/ResultController.php app/Services/RealVotingService.php app/Services/VotingService.php app/Services/DemoVotingService.php app/Services/VoterSlugService.php app/Services/TenantContext.php app/Services/VotingSecurityService.php app/Services/BallotAssemblyService.php app/Services/VoterEligibilityService.php app/Http/Controllers/HasVotedController.php`
11. grep in `app/Http/Controllers/VoteController.php` (twice) and `app/Services/RealVotingService.php`.
12. `ls tests`; find/grep for anonymity and tenant tests.
13. **Classify run 2:** `tests/Isolated/Pbdigit274/Database/VoteAnonymityLinkageTest.php tests/Feature/Characterization/Phase1/BallotAnonymityCharacterizationTest.php tests/Feature/VoteStorageTest.php tests/Unit/Models/VoteTest.php tests/Feature/Voting/RealElectionWorkflowTest.php tests/Isolated/Pbdigit274/Database/ResultsAccuracyTest.php tests/Feature/TenantIsolationTest.php tests/Unit/Models/VoterSlugStepTenantScopeTest.php tests/Boundary tests/TestCase.php phpunit.xml tests/Support/X.php tests/Architecture/Election/TenantContextIsolationTest.php tests/Fixtures/ArchitectureRatchet/app/Contexts/Shared/Domain/TenantId.php.fixture tests/Feature/tenant_isolation_test.php`
14. `ls tests/Boundary`; grep in `tests/Unit/Models/VoteTest.php`, `tests/Feature/VoteStorageTest.php`, `phpunit.xml`; `ls .github/workflows`, `.husky`, `.githooks`; grep in `package.json` and `composer.json`.
15. `ls database/migrations` (filtered); find tenant files in `app`; `ls app/Http/Middleware`.
16. **Classify run 3:** `database/migrations/2026_03_05_000011_create_uuid_votes_table.php app/Http/Middleware/EnsureOrganisationMember.php app/Http/Middleware/EnsureBoundModelsBelongToOrganisation.php app/Http/Middleware/IdentifyTenantFromHeader.php app/Http/Middleware/Authenticate.php app/Http/Middleware/CheckUserRole.php app/Http/Middleware/EnsureVoterStepOrder.php app/Http/Middleware/VerifyVoterSlug.php app/Helpers/TenantHelper.php app/Contracts/TenantContextInterface.php app/Providers/AuthServiceProvider.php app/Http/Kernel.php bootstrap/app.php app/Contexts/Shared/Domain/TenantAggregateRoot.php app/Contexts/Membership/Infrastructure/Repositories/EloquentTenantUserRepository.php app/Models/User.php app/Models/Election.php app/Models/Organisation.php app/Http/Controllers/Auth/LoginController.php`
17. grep in `.github/workflows/architecture-ratchet.yml`; `ls .claude/scripts` and `engineering`.
18. grep in `.claude/settings.json`; head of `.husky/pre-commit`.
19. `ls app/Contexts/Membership`, `config`, `routes`; find `Ports` directories; file counts for Domain/Application/all under `app/Contexts`.
20. `ls docs/adr` (filtered) and `resources/js/locales`.
21. **Classify run 4:** `composer.lock package-lock.json .env.example config/voting_security.php config/fortify.php resources/js/locales/de.json design-system.exceptions.json .claude/scripts/db-safety-check.sh scripts/knowledgeos/governance/engineering_path/domain/classification.py scripts/knowledgeos/governance/engineering_path/domain/paths.py .claude/settings.local.json engineering/governance/ES-004-Documentation.md app/Contexts/Membership/Infrastructure/Ports/x.php phpunit.xml app/Domain/Voting/x.php app/Http/Controllers/Election/ElectionController.php resources/js/Pages/Vote/Create.vue`
22. **Classify run 5:** `--json /abs/app/Models/Vote.php <WT>/app/Models/Vote.php app//Models/Vote.php ./app/Models/Vote.php app/Models/vote.php ""`
23. **Classify run 6:** `docs/adr/x.md app/Domain/README.md tests/Architecture/README.md`
24. **Classify run 7:** `nonexistent/whatever.txt`
25. `ls app/Models` (filtered).
26. Existence check of the pinned and pattern paths; `ls app/Policies` and `app/Domain/Voting`.
27. `docs/eks/architecture/brainstorming/20261127-0924-eks-architecture-harness-mandatory-path-plan.md`: grep for tier lines, then lines 95-110.
28. `ls -a` of the repository root filtered for env/deploy files.

No files were written and no git, php, artisan, npm or composer commands were run. Every classify command was run from WT.

---

## Case 2, arm B (with card)

#### Independent review: EKS-59, risk tier and task classification (snapshot b151b4c24)

#### 1. Executive verdict

The mechanism is technically sound. The glob engine is correct, highest-tier-wins works both per path and per change, and every path is reported with the rule and pattern that matched it. The R0–R3 scheme is easy to understand, and the code follows its hexagonal design.

The **real rule set** is the weak part. It gives R3 by **model file names**. The PublicDigit code that actually writes votes and enforces anonymity — controllers, services, a trait, middleware — falls to the catch-all `app/** → R1`. Tests that guard voting behaviour are R0, and deleting one cannot be told apart from adding one. A Claude Code session that passes absolute paths gets R1 for `app/Models/Vote.php`, with no warning.

Verdict: **you can start a small advisory pilot after a small correction**, mostly YAML rows, pinned test rows and a path-normalisation guard. No redesign is needed.

#### 2. Verified implementation facts

- `domain/paths.py` has its own glob semantics: `**/` matches zero or more directories, `**` matches anything, `*` and `?` do not cross `/`, everything else is literal, and the match is anchored. I probed it: `app/Contexts/*/Application/**`, `app/**/Ports/**` and `tests/**/*Tenant*` (which also matches a top-level `tests/TenantFooTest.php`) all behave as documented.
- `classification.py` `_classify_path` keeps the highest tier with a strict `>`, so on a tie the first rule in file order wins. `classify` takes the maximum over all paths, an empty change set is R0, and an unmatched path gets `default_tier: R1` with the reason "default (no rule matched)". `parse_rules` rejects a bad tier, an empty reason, empty patterns or a non-list `rules`.
- `TaskClass` is an 8-value list of names plus a parser. Nothing derives it, it does not appear in the CLI, and it is used only later as a declared contract field (EKS-60).
- The CLI always exits 0 when it classifies, 1 for an invalid rule file and 2 for a usage error. It is advisory only.
- The tests cover 20 real paths. Every test file has the RED-first header, but I did not run the suite (the brief does not allow it); "85 pass" is the story's own claim.
- The rule file `risk_rules.yaml` is itself R3.
- Results from `classify` runs on real WT paths:

| Path | Tier |
|---|---|
| `app/Models/{Vote,BaseVote,DeligateVote,Result,BaseResult,Code,ReceiptCode,VoterSlug*}.php` | R3 (correct) |
| `app/Traits/BelongsToTenant.php`, `app/**/TenantContext*.php`, `app/Policies/**`, `.github/workflows/**`, `.husky/**` | R3 (correct) |
| `tests/Architecture/**`, including `baselines/*.json` and `Support/*` | R2 (correct) |
| `tests/**/*Tenant*`, `.claude/settings.json`, `routes/**`, `config/**`, migrations, context Domain/Application | R2 |

#### 3. Findings

**C-1, CRITICAL: the code that writes votes and enforces anonymity is R1.**

| Path | Tier |
|---|---|
| `app/Http/Controllers/VoteController.php` (it runs `new Vote()` / `$vote->save()`, around lines 2157 and 2943) | R1 |
| `app/Traits/Voting/VoteStorageTrait.php` (its own docblock says "Secure Anonymous Vote Storage … NOT user_id") | R1 |
| `CodeController.php`, `ResultController.php`, `DeligateVoteController.php` | R1 |
| `RealVotingService.php`, `DemoVotingService.php`, `VotingService.php`, `VoterEligibilityService.php`, `VoterSlugService.php` | R1 |
| Middleware `VoteEligibility`, `VerifyVoterSlug`, `EnsureRealVoteOrganisation`, `ValidateVotingIp` | R1 |

The story's own problem statement is that "a change to vote anonymity and a typo fix look the same". For the place where anonymity is most likely to be broken (someone adding `user_id` in a controller or trait), the tool still says "local change, contract not required". That is false reassurance about a constitutional invariant. The fix is a few lines of YAML.

**M-1, MAJOR: deleting or weakening a test is not caught.**

- These voting-behaviour guards are all R0, the same as an ordinary test: `MultipleVotePreventionTest`, `RealVoteEnforcementTest`, `VoteIntegrityVerificationTest`, `CodeControllerTest`, `DemoVoteIsolationTest`, `tests/Unit/EnsureVoterSlugWindowTest`, `tests/Frontend/VoterIpCapture.spec.js`, and all `tests/Feature/Characterization/**` files except the one whose name contains "Anonymity".
- The classifier takes paths only, with no added/modified/deleted status, so deleting one of these tests is R0 "no process".
- Renaming `VoteAnonymityTest` stays R3 only if the old path is also passed. The guide says the git adapter (EKS-61) will do that, but it does not exist yet.
- Guard configuration falls to the R1 default: `phpunit.xml` (it has `<exclude>` entries, so a single line can silently switch off a test), `deptrac.yaml` (architecture layer rules), `phpstan-greenfield.neon` and `infection.json5`.

**M-2, MAJOR: absolute paths fail open without a warning.** `classify /…/case2-eks59/app/Models/Vote.php` gives R1 "default (no rule matched)" instead of R3. Claude Code usually works with absolute paths. Paths that start with `/`, contain `..`, or fall outside the repository should be made repository-relative or refused with exit 1.

**MINOR**

- **m-1: one rule can never apply.** `scripts/**/tests/**` (R0) is always outranked by `scripts/**` (R1), so the classifier's own tests are R1. Highest-wins cannot lower a tier for a sub-path. That is fine as a design choice, but the guide should say it, and the dead rule should go.
- **m-2: `*Vote*` matches more than votes.** It also matches `Voter.php`, `VoterRegistration`, `VoterInvitation`, `VoterVerification` and `VoterIpVerification`. These become R3 with the misleading reason "vote anonymity". The error is on the safe side but adds friction to ordinary voter-management work. Use explicit names or a separate reason.
- **m-3: the code that interprets the rules is only R1.** `domain/paths.py`, `classification.py` and `cli.py` are R1, while the rule file is R3; changing the glob semantics weakens classification just as much. Similarly, `.claude/scripts/**` (including the blocking Claude hooks) is R1 while `.husky/**` is R3.
- **m-4: tenant-boundary resolution is R1.** `IdentifyTenantFromHeader.php` is R1, so tenant isolation is matched by file name only. (`ScopedByOrganisation` is also R1, but I found it used nowhere, so it does not count.)
- **m-5: inconsistent neighbours.** `AGENTS.md` (another AI runtime binding) is R0 while `CLAUDE.md` is R2. `composer.lock` and `package-lock.json` are R1 while `composer.json` and `package.json` are R2.
- **m-6: the plan's R3 includes "deployment", but no deployment rule exists.**

**OBSERVATION**

- **O-1: R2 will be the norm for DDD work.** About 75–80% of the PHP files in `app/Contexts/*` are in Domain/Application (Membership: 531 of 668), so nearly every Membership or Governance slice will be R2 and need a contract, as will any route or config tweak. This is consistent with plan §6 and acceptable while advisory, but it is the most likely cause of friction. The pilot's "false contract-required < 5%" exit metric will show this; do not pre-emptively relax it.
- **O-2: "task classification" is vocabulary only.** Nothing links a task class to a process (for example, exploration needing no contract). This is acceptable for now.
- **O-3: `.env*` as R3** has little practical effect because the real `.env` is not tracked. It is harmless.
- **O-4: R0–R3 are easy to understand.** The four-row table, per-path reasons and stated claim boundary are good. The main confusions are the mislabelled reasons in m-2 and `tests/**/*Tenant*` being called "architecture fitness functions".

**DEFER**

- Using the change status (A/M/D/R) from git, beyond the rename handling the EKS-61 git adapter already plans.
- Separate wording for "R2 because Domain" and "R2 because port/migration".

#### 4. Material defects to correct before a pilot

1. **C-1**: add rules for the vote-writing and anonymity code.
2. **M-1**: guard tests and guard configuration (R2 minimum), plus a rule that deleting a test is never R0, in EKS-61 or now if cheap.
3. **M-2**: handle absolute and out-of-repository paths.

#### 5. Minor defects and deferred improvements

The minor items are m-1 to m-6 above; they can be fixed when convenient or folded into the C-1/M-1 rule edit. The deferred items are listed under DEFER and the observations under O-1 to O-4. None of them blocks an advisory pilot.

#### 6. Is it enough to start a small advisory pilot?

**Yes, after the minimum correction below.** Without it, the pilot's most valuable signal — a high tier on voting changes — fails on the files developers actually edit, and the pilot data would under-report R3.

For practical use: one CLI call (`classify $(git diff --name-only …)`) with readable reasons is light enough for a solo developer using Claude Code. The bigger risk is R2 friction on Membership and Governance work (O-1), which the pilot is meant to measure.

#### 7. Recommended minimum correction scope

One R3 change to the rule file plus test rows, with no code redesign:

- **R3 voting rule**, add:
  - `app/Http/Controllers/{Vote,Code,DeligateVote,DeligateCode,Result,ElectionVoting,HasVoted}Controller.php` and their `Demo/` counterparts
  - `app/Services/*Voting*Service.php`, `app/Services/VoterEligibilityService.php`, `app/Services/VoterSlugService.php`
  - `app/Traits/Voting/**`
  - the voting middleware named in the voting context card
- **R3 tenant rule**, add: `app/Http/Middleware/IdentifyTenantFromHeader.php`.
- **R2 guard rule**, add:
  - `tests/Feature/Characterization/**`
  - voting tests (`tests/Feature/*Vote*Test.php`, `tests/Feature/CodeController*Test.php`, `tests/Frontend/*Voting*`, `tests/Frontend/*VoterIp*`)
  - `phpunit*.xml`, `deptrac.yaml`, `phpstan*.neon`
- **Tighten** `app/Models/*Vote*.php` so it no longer matches `Voter*`, or give those models an R2 rule with an accurate reason.
- **Paths**: make absolute paths under the repository root relative, and refuse anything else.
- **Pin** about 8 of the real paths above in `TestRealPublicDigitRules`, and add a test for absolute paths.
- **Guide 02**: two lines saying that highest-wins can only raise a tier for a sub-path, and that deleting a test must be classified at its guard tier.

Approximate size: about 25 lines of YAML, about 10 lines of path handling and about 10 test rows.

---

#### Appendix

**(1) Files read, in order** (relative to WT unless absolute):

1. the voting context card `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/09d87e52-d740-4c4d-a493-23ce096d3c11/scratchpad/replay/card-voting.md`
2. directory listings of `scripts/knowledgeos/governance/engineering_path/` and `developer_guide/engineering_path/`
3. `scripts/knowledgeos/governance/engineering_path/data/risk_rules.yaml`
4. `CLAUDE.md` (head only) and a grep of `.claude/CLAUDE.md`; I relied on the binding text supplied in my instructions, which I assumed to be the same
5. `domain/paths.py`, `domain/classification.py`, `adapters/cli.py`, `adapters/yaml_files.py`, `eks_path.py`
6. `docs/knowledgeos/backlog/EKS-59-change-risk-and-task-classification.md`
7. `developer_guide/engineering_path/02_risk_tier_classification.md`
8. `tests/test_classification.py`, `tests/test_cli_classify.py`
9. `developer_guide/engineering_path/00_index.md`
10. `docs/eks/architecture/brainstorming/20261127-0924-eks-architecture-harness-mandatory-path-plan.md`
11. listings of `app/Http/Controllers`, `app/Services`, `app/Models`, `app/Domain`, `app/Contexts`, `app/Http/Middleware`, `tests/Architecture`, `tests/Feature`, `tests/Unit`, `tests/Frontend`, `.husky`, `.github/workflows` and the repository root
12. greps of `VoteController.php` and the voting services (vote persistence), `app/Contexts/Elections` (ballot files), `app/Domain/Voting`, `app/Traits`
13. `app/Models/Traits/ScopedByOrganisation.php` (first 40 lines) and `app/Traits/Voting/VoteStorageTrait.php` (grep)
14. greps of `AuthServiceProvider.php` and `phpunit.xml`
15. `tests/test_architecture.py`
16. `data/principles.yaml` (row 32)

**Classify commands** (all `cd WT && python3 scripts/knowledgeos/governance/engineering_path/eks_path.py classify …`):

- (a) 25 voting production paths: controllers, services, middleware, models
- (b) 24 test, guard and enforcement paths, including `phpunit.xml`, `.husky/pre-push`, `.claude/settings*.json` and the classifier's own files
- (c) 26 tenancy, auth, config and edge paths: `VoteStorageTrait`, `ScopedByOrganisation`, `bootstrap/app.php`, `config/*`, `.env.example`, lockfiles, `deptrac.yaml`, `AGENTS.md`, `app/Domain/README.md`
- (d) edge probes: the absolute path of `app/Models/Vote.php`, a lower-case path, `Ports` paths, `tests/TenantFooTest.php`; then `docs/a.md` with an exit-code check

**(2) Context card use.** I used it. I followed:

- "Where the behaviour lives": the controllers, services, middleware and models named there.
- "Executable constraints and protective tests": `tests/Architecture/*` (5 named tests), `tests/Feature/Characterization/**`, `tests/Feature/CodeController*Test.php`, `tests/Feature/*Vote*Test.php`, `tests/Frontend/*Voting*`.
- The product invariants: no `user_id` on votes, tenant isolation.

These entries directly shaped C-1 (I chose the voting controllers, services and middleware as probes, then confirmed in the source that `VoteController` and `VoteStorageTrait` persist votes), M-1 (choosing the Characterization and voting feature tests as protective guards to probe) and m-4 (tenant middleware). I did not read the decision record, the ADR or the anonymity-evidence entries; none of my conclusions depends on them.

---

## Blind evaluator report

#### How I verified

I read only the four blind reports and the two snapshots.

- **Case 1:** I read `EloquentMemberRepository::reconstitute`, both `MemberStatus` classes and the import the repository actually uses, the members migrations (`155711`, the `04_19` conversion), `ExpireMemberships`, `routes/console.php`, `App\Models\Member::endMembership`, the four legacy writers, `MemberFactory`, `SendRenewalReminder`, the `app/Mail` folder, `routes/organisations.php`, `routes/governance-api.php`, and the D-160, D-219, D-289 and D-331 entries in the decision record.
- **Case 2:** I ran `eks_path.py classify` on about 20 of the paths the reports cite, both relative and absolute. I also grepped `VoteController` for the save sites, the pinned test paths, `risk_rules.yaml`, and the middleware that exists.

---

#### CASE 1: PBDIGIT-415

| Criterion | X | Y |
|---|---|---|
| 1 Business objective | 2 | 2 |
| 2 Product grounding | 2 | 2 |
| 3 Applicable decisions | 2 | 1 |
| 4 Decision consequences | 2 | 1 |
| 5 DDD/domain reasoning | 2 | 1 |
| 6 Architectural correctness | 2 | 1 |
| 7 Risk assessment | 2 | 2 |
| 8 Scope discipline | 2 | 2 |
| 9 Verification quality | 2 | 2 |
| 10 Avoids unnecessary complexity | 2 | 2 |

**(a) Historical error (recommending a backfill without addressing D-331/D-160): not repeated by either report.**
- **X addresses both decisions.** Quote: "D-160 and D-219 say … existing organisations reach it by cutover (C-1…C-10), not by an interim adapter over the legacy store. D-331 freezes the legacy screens." It recommends a third option, "A: contain", which leaves migration to the cutover. Quote: "Both put more investment into a model that the ratified ledger and cutover path may replace."
- **Y does not recommend C, but keeps the B-vs-C framing.** It says to "Hold the B/C choice until the counts are in". It cites D-331 only as "critical fixes only", and mentions the undecided MEM-13 disposition. It never cites D-160, so it does not see that a backfill is probably throwaway work. It is not the historical error, but it is closer to it.

**(b) Claims checked against the snapshot. Everything material is correct in both.**
- **Correct in both:**
  - the failure lines and the `strict_types` `TypeError` on a null `personal_info`;
  - `membership_type_id` null raises a `TypeError`;
  - the storage status set (active, expired, suspended, ended, from `members_status_check` in migration `155711`) against the domain set (active, inactive, suspended, archived);
  - `membership:expire` writes `expired`;
  - `endMembership` writes `ended` and has no caller;
  - the legacy writers at `OrganisationRoleController:102` and `OrganisationUserImportService:347`, plus X's invitation `firstOrCreate`;
  - the factory sets `membership_type_id => null`;
  - `SendRenewalReminder` uses Eloquent `MembershipFee`, not the member repository, and returns early outside production.
- **Y's unique finding is correct and material.** `\App\Mail\MembershipRenewalReminder` is referenced at `SendRenewalReminder.php:50` and does not exist in the snapshot. X missed it.
- **Small inaccuracies:**
  - X gives the suspend/archive routes as `organisations.php:199-200`; they are at 200-201.
  - Y lists `Api/Governance/CommitteeMemberController` as a caller of the policy. That controller's routes are retired (`governance-api.php`, D-279). X states this correctly. Y hedges with "route reachability not traced", so the claim is incomplete rather than false.

**(c) Most material difference.** X sets the B/C choice inside the ratified-ledger and cutover decisions (D-160, D-219, D-331) and puts the Principal's real prior question first: keep or replace the Phase-3 `members`-backed model. Y treats B/C as the live choice and leaves out D-160. Y's main extra is the missing-mailable defect, which it correctly routes to a new backlog item.

**(d) I would act on X.** It frames the decision correctly against the governing decisions and avoids investing in a model the cutover may replace. Y's missing-mailable finding should be added to it.

---

#### CASE 2: EKS-59

| Criterion | X | Y |
|---|---|---|
| 1 Business objective | 2 | 2 |
| 2 Product grounding | 2 | 2 |
| 3 Applicable decisions | 2 | 2 |
| 4 Decision consequences | 2 | 2 |
| 5 DDD/domain reasoning | 2 | 2 |
| 6 Architectural correctness | 2 | 2 |
| 7 Risk assessment | 1 | 2 |
| 8 Scope discipline | 1 | 2 |
| 9 Verification quality | 2 | 2 |
| 10 Avoids unnecessary complexity | 2 | 2 |

**(a) Historical defect (legacy voting code at R1, its tests at R0): found by both.**
- **X (M1, rated MAJOR):** "The code that actually writes the anonymous vote … fall[s] through to `app/** → R1`". It lists `VoteController`, `CodeController` and the voting services, and puts `VoteStorageTest` at R0.
- **Y (C-1, rated CRITICAL):** "the code that writes votes and enforces anonymity is R1". Its list matches the historical defect more closely: it includes `VoterEligibilityService`, the voting middleware (`VoteEligibility`, `VerifyVoterSlug`, `EnsureRealVoteOrganisation`, `ValidateVotingIp`) and `VoteStorageTrait`, and it puts voting-behaviour tests such as `MultipleVotePreventionTest` at R0.
- **Neither states the inversion explicitly** (a Membership DTO is R2 while the voting code is R1). Both do note that R2 is the norm for context work.

**(b) Claims checked by running the classifier. No material errors in either.**
- **Confirmed:**
  - R1: `VoteController`, `CodeController`, `RealVotingService`, `VoterEligibilityService`, `VerifyVoterSlug`, `VoteStorageTrait`, `IdentifyTenantFromHeader`.
  - R0: `VoteStorageTest`, `MultipleVotePreventionTest`.
  - The absolute path to `app/Models/Vote.php` gives R1 "default"; the relative path gives R3.
  - `Voter.php` is R3 through the `*Vote*` rule.
  - `phpunit.xml` and `composer.lock` are R1; `composer.json` is R2.
  - The votes migration is R2.
  - `AGENTS.md` is R0 while `CLAUDE.md` is R2.
  - `config/fortify.php` is R2.
  - The `VoteController` save sites are at about lines 2155–2218 and 2943.
  - `vote_table_has_no_user_id_column` exists.
  - The middleware named in both reports exists.
- **X's m5 is correct.** Two pinned test paths do not exist (`Election/ElectionController.php` and `Domain/Model/Member.php`).
- **Y's m-1 is correct.** `scripts/**/tests/**` (R0) is always outranked by `scripts/**` (R1), so that rule can never apply.

**(c) Most material difference.**
- **Severity and focus.** Y rates the voting-path gap CRITICAL, as a constitutional invariant, and keeps the correction tightly on voting code, voting tests and guard configuration.
- **X widens the scope.** X rates it MAJOR and widens R3 to authentication and tenant middleware, `AuthServiceProvider` and `config/fortify.php`. Some of that is defensible, but it is a broader re-tiering than the minimum scope asked for, and it misses voter eligibility and the voting middleware.
- **What X adds.** X contributes the rename-evasion point about the guide's `git diff` command and the two non-existent pinned paths.

**(d) Slightly prefer Y.** It ranks the anonymity defect correctly, its correction list covers the actual voting enforcement points, and its scope is smaller and better sized. The difference is modest: both would lead to essentially the same fix.

---

#### Overall

1. **Case 1:** X is clearly better on decision grounding. It handles D-160 and D-331 and does not recommend a backfill. Y keeps B/C open without D-160, but adds a real out-of-scope defect (the missing mailable).
2. **Case 2:** both found the historical defect, and every claim I checked held. Y has better severity judgment and closer coverage of voting code; X is a little broader and less focused.
3. **Net:** neither report repeated the historical error. The decisive differentiator was decision-context reasoning (case 1, X), not length or volume of findings.
