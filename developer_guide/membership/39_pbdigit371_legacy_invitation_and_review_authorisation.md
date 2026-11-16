# 39: Legacy security fixes: invitation ownership (S-2) and committee review authority (S-1), PBDIGIT-371

**Status:** fixed test-first 2026-11-16. Legacy code, smallest change; **not a new authority model.** The real replacements are Identity I-4 (invitation claims, D-196), Governance S3 (authority, D-144) and Membership admission (D-2, D-149).

## S-2: only the invited address's owner may accept an organisation invitation

- **Where:** `app/Http/Controllers/Organisation/OrganisationMemberInvitationController.php`, `accept()`.
- **Rule:** after the invitation's validity checks and **before** anything is written, the signed-in user must have a **verified** e-mail equal to the invitation's.
  - The comparison follows the established rule (trimmed, case-insensitive), as `Membership\Domain\ValueObjects\Email`.
  - Otherwise **403**: nothing is written, the user's organisation is not switched, the invitation stays `pending` for its owner, and the invited address is not revealed.
- **Why:** before this, anyone holding the link (forwarded, shared, logged) took the invited role, **including admin**.

## S-1: reviewing a committee membership application needs authority

- **Where:** `app/Contexts/Membership/Infrastructure/Http/Requests/Desktop/ReviewMembershipApplicationRequest.php`, `authorize()` (route `committee.membership.review`).
- **Rule:** a verified e-mail **and** the `owner` or `admin` role (`UserOrganisationRole`) **in this request's organisation**, which is the request's `organisation` attribute or else the bound `{organisation}` route parameter.
  - **Fail closed:** no organisation, no role, or an unverified e-mail → **403**, and the application is unchanged.
  - This is the authority the legacy code already applies to membership-application decisions (`PublicMembershipApplicationController`).
  - The committee-level "role" in `CommitteeMemberProjection` is a projection and was **not** used as authority.
- **Why:** before this, **any verified user** could approve or reject (against D-149).

## Testing

```bash
php -d memory_limit=-1 vendor/bin/phpunit tests/Feature/Organisation/InvitationAcceptanceTest.php
php -d memory_limit=-1 vendor/bin/phpunit tests/Feature/Membership/CommitteeApplicationReviewAuthorisationTest.php
```

Both use `RefreshDatabase` on the test database (never the development database).

## Pitfalls

- **Don't move these checks into the frontend.** The 403 is the security.
- **Don't widen S-1 to committee chairs** until Governance S3 provides real office holders. The projection is not authority.
- **Known, not fixed here:**
  - `test_expired_invitation_cannot_be_accepted` expects 404, but the code redirects back with an error (302), as before;
  - the old `tests/Feature/Contexts/Membership/CommitteeMembershipApplicationTest.php` builds the handlers with stale constructor arguments and fails.
- **PBDIGIT-368's S-3 … S-8 are still open.** S-5 (`ensure.organisation` missing on the committee group) does not weaken S-1: the authority check uses the bound organisation.

## For administrators

**Nothing to configure, no migration.** After deployment:
- an invitation link opened by the wrong account answers 403;
- the invited person must sign in with the invited, verified address.

**Traceability:** PBDIGIT-371 · PBDIGIT-368 · PBDIGIT-266 · D-149, D-196, D-2, P-10.
