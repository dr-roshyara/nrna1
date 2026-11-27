# PBDIGIT-384: Member geography screen fails with a TypeError (pre-existing)

**Status:** **DONE** 2026-11-27 (EKS pilot 2, one-approval model; see *Resolution* below) · found 2026-11-17 by Session A during the S-13 verification · **Kind:** defect (legacy) · **Severity:** low (the screen fails closed with 500; no data exposed)

## Finding (reproduced)

- `MemberGeographyController::show` passes `App\Contexts\Membership\Domain\ValueObjects\MemberId` to `EloquentMemberRepository::find()`, which requires `App\Contexts\Membership\Domain\Member\MemberId`.
- **Every caller gets 500 once the member is bound,** same organisation included.
- **Not caused by S-13:** `LegacyCommitteeManagementHardenedTest` shows the same status from a session on A and from a session on B.

## Acceptance

The screen renders for an admin of the URL's organisation, with a RED test first. **Or** it is retired with the S-13 routes (D-284), when Organisation S4 replaces it.

## Resolution (2026-11-27)

Plan: `docs/plans/20261127-1253-pbdigit-384-member-geography-memberid-contract-plan.md`. Repaired, not retired: the D-284 retirement condition (Governance S3 / Organisation S4 replace the screens) is not met.

- **Two root causes, found in sequence by the RED tests:**
  1. **The wrong `MemberId` class.** The controller imported `Domain\ValueObjects\MemberId`; the repository contract requires `Domain\Member\MemberId`. This affected all three actions.
  2. **A hidden second defect:** a legacy member (no `personal_info`, no membership type) cannot be reconstituted as a domain `Member` at all. Recorded as **PBDIGIT-415**; not fixed here.
- **The fix, split by read and write (Rule 5, Principal-approved):**
  - **Reads** (`show`, `nearbyCommittees`) use the bound, organisation-checked record's `residence_geo_unit_id`, the same truthiness the repository uses. They now work for every member.
  - **The write** (`update`) stays on the repository with the corrected `MemberId`. It works for domain-valid members; **legacy members still fail until PBDIGIT-415.**
- **Tests:** 3 new tests in `tests/Feature/Security/LegacyCommitteeManagementHardenedTest.php`:
  - the legacy member's screen exposes its geography;
  - nearby committees returns B's committee on that unit;
  - a domain-valid member's geography is saved, asserting the redirect, not only the absence of errors.

  The whole file passes (20 tests); 3 deliberate breakages were all caught.
