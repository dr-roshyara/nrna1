# PBDIGIT-415 investigation: legacy members cannot be loaded as domain Members

| Field | Value |
|---|---|
| **Kind** | Read-only investigation. **Nothing was fixed, migrated or written to any database.** |
| **Authority** | The Principal's GO, 2026-11-27 (*"GO — PBDIGIT-415 INVESTIGATION ONLY"*) |
| **Data access** | `app()->environment()` = **local**; database `publicdigit` on `127.0.0.1` (development). **Aggregate SELECTs only; no personal data printed.** Production was not accessed and is **not** inferred from these counts. |
| **Status** | **Investigation complete; awaiting a Principal decision** |

## 1. Confirmed causes (code evidence)

`EloquentMemberRepository::reconstitute()` and the value objects it calls refuse a `members` row when any of these holds:

| # | Condition | Failure |
|---|---|---|
| C1 | `personal_info` IS NULL | `TypeError` (`json_decode(null)`) |
| C2 | `personal_info` not a JSON object | decodes to `[]`, so the name is empty (see C3) |
| C3 | `fullName` empty | `InvalidArgumentException` (`PersonalInfo`) |
| C4 | email invalid (`FILTER_VALIDATE_EMAIL`) | `InvalidArgumentException` |
| C5 | phone present but invalid | `InvalidArgumentException` |
| C6 | `membership_type_id` IS NULL | `TypeError` (`MembershipTypeId::fromString`) |
| C7 | `status` ∉ {active, inactive, suspended, archived} | `InvalidArgumentException` |
| C8 | `fee_state` set but not a valid `FeeState` | `ValueError` |

**Which code paths create members without the required data:**

| Writer | Sets `personal_info` | Sets `membership_type_id` |
|---|---|---|
| `OrganisationRoleController:102` (assign the member role) | no | no |
| `OrganisationUserImportService:347` (CSV user import, `updateOrCreate`) | no | no |
| `EloquentMemberRepository::save` (the domain path) | yes | yes |

**Conclusion (code evidence):** every member created through **role assignment** or **CSV import** satisfies C1 **and** C6, so it is not loadable by the domain. The two conditions are **correlated by construction**: the same writers omit both.

## 2. Affected population (development data only)

| Measure | Development DB |
|---|---|
| members (total) | **3** (0 soft-deleted; all `active`, all `unpaid`) |
| `personal_info` NULL | 2 |
| `membership_type_id` NULL | 2 |
| both NULL | **2** · only one of the two: **0** |
| organisations | 2 · affected: **1** |
| `reconstitute()` run read-only on every row | **1 loads · 2 fail**, first error `json_decode(null)` (C1 masks C6) |
| C3–C5, C7, C8 in this data | none observed |

**Limitation:** 3 rows describe the development database only. **The production population is UNKNOWN.** It needs a separately authorised, aggregate-only count on production (§6).

## 3. Affected consumers (what fails for such a member)

`find()` is the only loading method with callers. `findByStatusForTenant` and `findExpiringForTenant` have **no callers**.

| Consumer | Reached by | Effect for a legacy member |
|---|---|---|
| `MemberGeographyController::update` | HTTP (save member geography) | 500. The reads were already moved off this path by PBDIGIT-384 |
| `SuspendMember`, `ArchiveMember` (use cases) | HTTP via `MemberController::suspend` / `archive` | the lifecycle action fails |
| `ActivateMember` (use case) | wired in `MembershipServiceProvider` | fails when invoked |
| `AssignMemberToCommitteeHandler` | committee assignment | fails |
| `CommitteeAssociationLifecyclePolicy` | Governance API `CommitteeMemberController`; `EloquentCommitteeAssociationRepository` | fails. **This reaches another context (Governance)** |
| `MemberFeeStateListener` (sync listener on `FeePaid`) | `FeePaid` is recorded by the `Fee` aggregate and delivered via the outbox (`FeePaidHydrator`) | fails during event handling, so the member's fee state is not updated. **Inferred, not reproduced:** likely an outbox processing failure rather than a failed payment request |

## 4. The renewal-reminder job: correction

**An earlier statement (PBDIGIT-384 stop report; PBDIGIT-415 as first written) that `SendRenewalReminder` is "likely affected" was wrong.** The job reads `MembershipFee` with `member.organisationUser.user` directly through Eloquent and never calls the member repository. It is **not affected today**. It would become affected only if its TODO (*"Phase 3C: replace with FeeRepositoryInterface::findExpiringForTenant()"*) routes it through domain reconstitution.

## 5. Option B vs option C

| | **B: the domain admits incomplete members** | **C: backfill the data and fix the writers** |
|---|---|---|
| What changes | `PersonalInfo` / `MembershipTypeId` become optional, or a distinct "incomplete/legacy" member state | the two legacy writers start setting both fields; existing rows are backfilled |
| Domain invariants | **Weakened:** every consumer must handle a member with no name, email or type (reminders, lifecycle, committee rules) | **Kept:** a domain Member stays complete |
| Data work | none | a one-time migration. `personal_info` is likely derivable from the linked user (name, email) via `organisation_user → user`: to verify. `membership_type_id` needs a **business rule**: which type does a legacy member get, and what if the organisation has none? |
| Blast radius | domain model, plus 7 consumers, plus Governance (§3) | 2 writers + 1 migration; consumers unchanged |
| Reversibility | hard: a weakened invariant spreads | the migration is one-off; the writer fixes are small |
| Decisions needed | what an "incomplete member" may or may not do | the default membership-type policy; approval of a production backfill (D-331: legacy correctness fix with a decision) |

## 6. Recommended next Principal decision

1. **Choose C (backfill + writer fix) as the direction**, keeping the domain invariant. Concretely, the decision needed is: *"Which membership type does a member created by role assignment or CSV import receive (per organisation), and what if the organisation has none?"*
2. **Authorise a separate, aggregate-only production count** (C1/C6 per organisation, no personal data) to size the backfill.
3. Then **a bounded implementation story**, in this order (fix the source first):
   - (a) fix the two writers, so no new invalid members are created;
   - (b) backfill migration, with RED tests;
   - (c) re-check the 7 consumers.

**Not done, by instruction:** no fix, no backfill, no repository or domain change, no renewal-job change.

**Traceability:** PBDIGIT-415 · found by PBDIGIT-384 (`61e4de59b`) · D-284, D-331 · Principal GO 2026-11-27.
