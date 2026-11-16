# PBDIGIT-368: Legacy committee and invitation backend: security and data findings

**Status:** OPEN (2026-11-16), handed over to Session A; the backend owner assesses and the Principal prioritises. · **Context:** Membership (legacy committee code, frozen by D-144), Organisation invitations (legacy) · **Kind:** security / data integrity · **Found by:** Session B, PBDIGIT-367 discovery (read-only)

## Findings (verified in code at `c3ce3053d`)
1. **S-1 (high):** any verified user can approve or reject committee membership applications. `ReviewMembershipApplicationRequest::authorize()` = `auth()->check() && hasVerifiedEmail()` (`app/Contexts/Membership/Infrastructure/Http/Requests/Desktop/ReviewMembershipApplicationRequest.php:11-14`). Against D-149.
2. **S-2 (high):** invitation acceptance doesn't match the signed-in user's e-mail with the invited e-mail. The link holder becomes an active legacy Member, also for admin and commission roles (`OrganisationMemberInvitationController.php:110-237`; already in PBDIGIT-266).
3. **S-3:** `committee.dashboard` has no authorisation check.
4. **S-4:** `api/v1/governance/committees/{id}/members` store has no authorisation (the D-144 gap).
5. **S-5:** the committee slug is bound globally (unique only per organisation); the route group lacks `ensure.organisation`.
6. **S-6:** jurisdiction and residence data written and read from different columns (`operational_geo` vs `geo_unit_id`; `members.` vs `users.residence_geo_unit_id`); `update` uses unimported classes.
7. **S-7:** synchronous invitation mail after the row is saved; `expired` never written; cancel also hits participant invitations.

Details and evidence: `.claude/20261116-session-b-to-session-a-address-committee-invitation-handover.md` §3.

## Not Session B's
Backend code. Session B changes no backend file. The frontend screens for these flows are frozen legacy (D-144, D-160).

## Acceptance
Session A confirms or refutes each finding with a test. The Principal decides fix or retire per finding.
