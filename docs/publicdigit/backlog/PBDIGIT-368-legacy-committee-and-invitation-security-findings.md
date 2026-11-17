# PBDIGIT-368: Legacy committee and invitation backend: security and data findings

**Status:** OPEN · **S-1, S-2 FIXED** (PBDIGIT-371, `52b80c089`) · **S-3 … S-8 CONFIRMED in code 2026-11-17** (assessment `docs/publicdigit/membership/reviews/2026-11-17-pbdigit368-security-assessment.md`: S-3, S-4, S-5 HIGH; S-6, S-8 MEDIUM; S-7 LOW–MEDIUM); exploit tests to come as each fix's RED; **DECIDED 2026-11-17 (D-279): S-8 (+S-9) remove now; S-3, S-4, S-5 retire (with Session B); S-6, S-7 later slices** · **S-8 and S-9 FIXED 2026-11-17** (test-first; guide `http/04`); **S-3, S-4, S-5 RETIRED on the backend 2026-11-17** (dashboard; committee-member API on both route sets; web assign / remove; `LegacyCommitteeRetiredTest`); **frontend retirement PENDING with Session B**; S-3 / S-5 re-rated MEDIUM (assessment correction); further findings in **PBDIGIT-383** · *history:* OPEN (2026-11-16), handed over to Session A; the backend owner assesses and the Principal prioritises. · **Context:** Membership (legacy committee code, frozen by D-144), Organisation invitations (legacy) · **Kind:** security / data integrity · **Found by:** Session B, PBDIGIT-367 discovery (read-only)

## Findings (verified in code at `c3ce3053d`)
1. **S-1 (high):** any verified user can approve or reject committee membership applications. `ReviewMembershipApplicationRequest::authorize()` = `auth()->check() && hasVerifiedEmail()` (`app/Contexts/Membership/Infrastructure/Http/Requests/Desktop/ReviewMembershipApplicationRequest.php:11-14`). Against D-149.
2. **S-2 (high):** invitation acceptance doesn't match the signed-in user's e-mail with the invited e-mail. The link holder becomes an active legacy Member, also for admin and commission roles (`OrganisationMemberInvitationController.php:110-237`; already in PBDIGIT-266).
3. **S-3:** `committee.dashboard` has no authorisation check.
4. **S-4:** `api/v1/governance/committees/{id}/members` store has no authorisation (the D-144 gap).
5. **S-5:** the committee slug is bound globally (unique only per organisation); the route group lacks `ensure.organisation`.
6. **S-6:** jurisdiction and residence data written and read from different columns (`operational_geo` vs `geo_unit_id`; `members.` vs `users.residence_geo_unit_id`); `update` uses unimported classes.
7. **S-7:** synchronous invitation mail after the row is saved; `expired` never written; cancel also hits participant invitations.

8. **S-8 (added 2026-11-16, re-check):** a `test-membership` route exists in production route files (`routes/api/governance.php:29`, `routes/governance-api.php:30`). The frontend calls it: `Components/CommitteeMemberManager.vue:541-542`, used on `Committee/Dashboard`.

**Frontend exposure (re-checked at `89190bfdb`):**
- S-1 has no frontend caller;
- S-2 is reached through invitations sent from `Organisations/Members/Invite.vue`;
- S-3 and S-4 are exposed by `Committee/Dashboard`, through `CommitteeMemberManager`.

No frontend-only guard was added: that would not be a security control.

Details and evidence: `.claude/20261116-session-b-to-session-a-address-committee-invitation-handover.md` §3.

## Not Session B's
Backend code. Session B changes no backend file. The frontend screens for these flows are frozen legacy (D-144, D-160).

## Acceptance
Session A confirms or refutes each finding with a test. The Principal decides fix or retire per finding.
