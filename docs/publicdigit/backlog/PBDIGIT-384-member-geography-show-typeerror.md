# PBDIGIT-384: Member geography screen fails with a TypeError (pre-existing)

**Status:** OPEN (found 2026-11-17 by Session A during the S-13 verification) · **Kind:** defect (legacy) · **Severity:** low (the screen fails closed with 500; no data exposed)

## Finding (reproduced)

- `MemberGeographyController::show` passes `App\Contexts\Membership\Domain\ValueObjects\MemberId` to `EloquentMemberRepository::find()`, which requires `App\Contexts\Membership\Domain\Member\MemberId`.
- **Every caller gets 500 once the member is bound,** same organisation included.
- **Not caused by S-13:** `LegacyCommitteeManagementHardenedTest` shows the same status from a session on A and from a session on B.

## Acceptance

The screen renders for an admin of the URL's organisation, with a RED test first. **Or** it is retired with the S-13 routes (D-284), when Organisation S4 replaces it.
