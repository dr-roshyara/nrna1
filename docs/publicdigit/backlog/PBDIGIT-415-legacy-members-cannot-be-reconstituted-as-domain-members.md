# PBDIGIT-415: Legacy members cannot be loaded as domain Members (no `personal_info`, no membership type)

**Status:** NEW (created 2026-11-27 during PBDIGIT-384, EKS pilot 2) · `PLANNED_NOT_AUTHORISED` · **Recorded only; not authorised.** Doing it needs a Principal business/domain decision. · **Context:** Membership (domain model, repository, legacy member data) · **Kind:** defect (pre-existing, domain/data integrity)

## Finding (reproduced in tests; production data not queried)

`EloquentMemberRepository::reconstitute()` cannot rebuild a domain `Member` from a legacy `members` row. It fails on:

1. **No `personal_info`** (a nullable JSON column, added 2026-05-03):
   - `json_decode(null)` raises a `TypeError` (line 121);
   - even when decoded safely, `PersonalInfo::create('', '', '')` throws *"Full name cannot be empty"* or *"Invalid email format"*.
2. **No `membership_type_id`** (nullable): `MembershipTypeId::fromString(null)` raises a `TypeError` (line 137).

**Why real members likely have this:**
- The legacy creation path (`OrganisationRoleController:102`, `Member::create`) writes neither column.
- `App\Models\Member::factory()` sets neither.
- `MemberSearchController` already defends with `json_decode(...) ?? []`.

**Not verified:** how many production members are affected; this needs a read-only data check.

## Who is affected

Every caller of `MemberRepositoryInterface::find()`, `findByStatusForTenant()` or `findExpiringForTenant()` for such a member. Found so far:

- **The member geography *save*** (`MemberGeographyController::update`). After PBDIGIT-384 it works for domain-valid members only; for legacy members it still returns 500.
- **The renewal-reminder job** `SendRenewalReminder` (uses `findExpiringForTenant`). One legacy row in the result set fails the whole batch. **Not reproduced; inferred from the code.**
- The **reads** of the geography screen were moved off this path by PBDIGIT-384 (Rule 5: Eloquent for reads).

## Options (Principal decides)

- **B.** The domain admits a member with incomplete personal information or no membership type (nullable value objects, or a distinct "legacy/incomplete" state). This is a domain-model change affecting every consumer, e.g. what a renewal reminder does without an email.
- **C.** Backfill the data (`personal_info` from the linked user; a default membership type?) and make the legacy path write both columns. This is a data migration plus a legacy fix; it needs a decision on the defaults.
- **Investigate first** (recommended): count the affected rows per organisation (read-only), then choose B or C.

## Acceptance (when authorised)

A legacy member can be found and saved through the repository (or is migrated so it can be), with RED tests first. The renewal-reminder job is checked against such rows.

**Traceability:** found by PBDIGIT-384 (plan `docs/plans/20261127-1253-pbdigit-384-member-geography-memberid-contract-plan.md`) · related D-284, D-331 (legacy freeze: correctness fixes need a decision).
