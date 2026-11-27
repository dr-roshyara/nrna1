# Plan — PBDIGIT-384: Member geography screen fails with a TypeError (EP-01)

| Field | Value |
|---|---|
| **Status** | APPROVED under the Principal's one-approval mandate for EKS pilot 2 (2026-11-27): bounded scope and stop conditions given in advance |
| **Story** | `docs/publicdigit/backlog/PBDIGIT-384-member-geography-show-typeerror.md` |
| **Engineering path** | EKS advisory pilot #2: `npm run engineering-path:classify` → **R2** (the guarding Security test; the controller is R1) |

## Objective

Restore the member geography screen for an admin of the URL's organisation, without changing Membership rules, tenancy or authority.

## Verified defect and root cause

- **The repository contract:** `MemberRepositoryInterface::find(MemberId $id, TenantId $tenantId)` uses `App\Contexts\Membership\Domain\Member\MemberId` (interface line 8). That class has a private constructor, `fromString()` and `value()`, and the repository calls `$id->value()`.
- **The controller:** `MemberGeographyController` imports a **different** class, `App\Contexts\Membership\Domain\ValueObjects\MemberId` (one of four `MemberId` classes in Membership), and passes it to `find()`. That is a PHP `TypeError`, so every caller gets a 500.
- **Wider than reported:** the same wrong type is used in **all three** actions (`show`, `update`, `nearbyCommittees`; lines 43, 78, 102). It is one root cause in one file, so this is not a material deviation.
- **D-284:** "harden now; **retire when** Governance S3 / Organisation S4 replace them". No replacement exists, so **repair is the authorised path**; retirement is not in scope.

## Scope

**Allowed:**
- `app/Http/Controllers/Committee/MemberGeographyController.php`: the import only, using the canonical contract type.
- `tests/Feature/Security/LegacyCommitteeManagementHardenedTest.php`: add RED tests, and update the comment that names the pre-existing TypeError.

**Prohibited:**
- the other `MemberId` classes; the repository or interface; Membership rules;
- authorisation (`manageCommittee`), the route middleware (`ensure.organisation`, `organisation.bound`), tenancy;
- Geography; schema; other controllers; refactoring; retiring routes.

## Test strategy (RED first)

New tests in the existing S-13 Security test (same fixtures; an admin of the URL's organisation):
1. `GET …/members/{member}/geography` → **200** (today: 500).
2. `PUT …/geography` with a geo unit → the member's `residence_geo_unit_id` is stored (today: 500, unchanged).
3. `GET …/nearby-committees` → **200** JSON with a `committees` key (today: 500).

Existing assertions stay unchanged; the dual-admin, stranger and soft-delete tests must stay green.

## Acceptance

All three new tests pass; the whole Security test file stays green; relevant Membership suites show no new failures; the diff is limited to the 2 files (+ records).

## Results

**Stopped once, at a stop condition (as designed).** After the `MemberId` fix, the RED tests exposed a **second root cause**: legacy members (no `personal_info`, no membership type) cannot be reconstituted as domain Members. Recorded as **PBDIGIT-415**.

**Principal decision (2026-11-27): the read/write split (Rule 5).**
- **Reads** (`show`, `nearbyCommittees`) use the bound, organisation-checked record's `residence_geo_unit_id` (helper `residenceGeoUnitId()`, the same truthiness the repository uses).
- **The write** (`update`) stays on the repository with the corrected `MemberId`.
- **Not changed:** the domain, the repository, the interface, other `MemberId` classes, authorisation, middleware, schema.

| Evidence | Result |
|---|---|
| RED #1 (before the import fix) | 3 failed with the exact production TypeError (`…Domain\ValueObjects\MemberId given`) |
| RED #2 (after the import fix) | `json_decode(null)` in `reconstitute()`; with a stronger write assertion, `MembershipTypeId::fromString(null)`. This is the second root cause |
| GREEN | Security test file 20/20 (3 new). Reads work for a legacy member; the save works for a domain-valid member |
| Test strength | Two weak assertions of mine were found and strengthened: `assertSessionHasNoErrors()` alone passes on a 500 (now `assertRedirect()` first); a mere `committees` key passes on an empty list (now asserts B's committee on the unit) |
| Deliberate breakages | 3/3 caught (read ignores the stored geography · wrong `MemberId` · `show()` back on the domain path); file restored identical |
| Regression | Security suite 23 failures before **and** after (same set; none geography-related). Committee 9 → 8 (difference: the duplicate-code test, which depends on the session organisation, guide `http/06`; not attributed to this change). Architecture: the 4 known failures, none mentioning this controller |
| Scope | 2 code/test files + records; risk tier R2 throughout |

**Remaining:** legacy members' geography **save** still fails until PBDIGIT-415 is decided.
