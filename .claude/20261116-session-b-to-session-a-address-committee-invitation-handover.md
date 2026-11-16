# Handover: Session B → Session A, Address → Committee → Invitation discovery, and backend security findings (2026-11-16)

**From:** Session B (frontend only). **To:** Session A (backend). **Origin:** the Principal's new priority "Address → Committee → Invite a person as a member", discovery step.
**Status:** information and consumer needs. **It creates no authority, assigns no work and decides nothing.** Line references are at `c3ce3053d`; your uncommitted edits to the discovery record may shift them.

## 1. Read first
`docs/publicdigit/architecture/reviews/2026-11-16-frontend-integration-assessment-address-committee-invitation.md` (PBDIGIT-367).
- **In short:** the accepted decisions separate the three steps. The address belongs to Organisation (D-101), the committee to Governance (D-144), and the invitation to Identity's claim (D-196) followed by a Membership admission (D-2, D-149).
- **Address never decides unit or committee** (D-79, D-80, D-114, D-147).
- **No new-model backend exists for any of them** (S3, S4, I-4).

## 2. Consumer needs, when the Principal schedules them (§4 of the assessment)
1. **Organisation S4:** person profile and address as supplied (D-101, country profile D-81); units; placement by act; unit served.
2. **Governance S3:** committee (organ), offices and holders as of a date; AuthorityCheck answers usable as "act available".
3. **Identity I-4:** HTTP for issuing, revoking and redeeming a claim; claim status; code delivery.
4. **Membership:** an application or Admit naming the declaration, after the Principal decides REC-INV (P-10).

## 3. Legacy backend security findings (PBDIGIT-368), for your assessment, not fixed by Session B
| # | Finding | Evidence |
|---|---|---|
| S-1 | **Any verified user can review (approve or reject) committee membership applications.** `ReviewMembershipApplicationRequest::authorize()` returns `auth()->check() && hasVerifiedEmail()`; the same goes for apply. Against D-149. | `app/Contexts/Membership/Infrastructure/Http/Requests/Desktop/ReviewMembershipApplicationRequest.php:11-14`; route `committee.membership.review` |
| S-2 | **Accepting an organisation invitation never checks that the signed-in user owns the invited e-mail.** Whoever holds the link becomes an **active legacy Member** (for every role, including admin and commission). | `app/Http/Controllers/Organisation/OrganisationMemberInvitationController.php:110-237`; already in PBDIGIT-266 :61 |
| S-3 | `committee.dashboard` has no `authorize`. | `CommitteeDashboardController@show` |
| S-4 | `api/v1/governance/committees/{id}/members` (store) has no authorisation; the D-144 gap. | `routes/api_v1.php:49-56` |
| S-5 | The `{committee}` slug is bound globally, but slugs are unique only per organisation; the committee route group lacks `ensure.organisation`. | `routes/committee/committeeRoutes.php:26` |
| S-6 | Data mismatches: committee `store` writes `operational_geo`, while eligibility reads `geo_unit_id`; `update` ignores `geo_reference` and uses unimported `GeoReferenceBuilder`/`GeoReference`; residence is read from `users.residence_geo_unit_id` via `User::find(memberId)`, but written to `members.residence_geo_unit_id`. | `CommitteeManagementController.php:110,142-194`; `SessionMemberGeoPathProvider.php:25-31` |
| S-7 | Organisation invitation mail is sent synchronously after the row is saved (an SMTP failure leaves a pending row); `expired` is never written; the cancel step also cancels pending **participant** invitations for the same e-mail. | controller :77-94 |

## 3a. Addendum (2026-11-16, re-check at `89190bfdb`)
- **S-8:** a `test-membership` route in `routes/api/governance.php:29` and `routes/governance-api.php:30`, called by `Components/CommitteeMemberManager.vue:541-542` (on `Committee/Dashboard`).
- **Frontend exposure:** S-3 and S-4 are reachable from `Committee/Dashboard`; S-2 is reached by invitations sent from `Organisations/Members/Invite.vue`.
- **Principal decisions recorded:** P-10 A (accepting an invitation is not admission), P-14 A, P-0 A.

## 4. Not requested
- No change to the frozen legacy committee code beyond your own security judgement (D-144).
- No Reference Geography route before a later release uses it (D-147).
