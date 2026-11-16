# PBDIGIT-371: Legacy security: invitation acceptance without e-mail ownership (S-2); committee application review without authority (S-1)

**Status:** **DONE 2026-11-16** (fix authorised by the Principal 2026-11-16; both fixed test-first; guide `developer_guide/membership/39_…`; evidence `docs/publicdigit/membership/evidence/2026-11-16-pbdigit371/`). Not independently reviewed; S-3 … S-8 stay in PBDIGIT-368 · *history: OPEN, verified by Session A* · **Severity: HIGH** (privilege escalation in code reachable from the current UI) · **Context:** legacy Organisation invitation; legacy committee applications · **Source:** Session B's PBDIGIT-368 findings, handover `.claude/20261116-session-b-to-session-a-address-committee-invitation-handover.md` §3

## Verified findings (Session A, code read at `79a81fd66`)

**S-2, invitation acceptance:** `app/Http/Controllers/Organisation/OrganisationMemberInvitationController.php`, `accept()`.
- **What it does:** it finds the pending invitation by token, takes `auth()->user()`, and in one transaction writes an **active** organisation membership with `$invitation->role`. It also writes an active legacy member and marks the invitation accepted.
- **What it never checks:** that the signed-in user's e-mail equals `$invitation->email`.
- **Impact:** **anyone who obtains the link** (a forwarded mail, a shared screen, a log) can sign in with their own account and take the invited role, **including admin**.

**S-1, committee application review:** `routes/committee/committeeRoutes.php:80` (`committee.membership.review`) → `CommitteeMembershipApplicationController::review` → `ReviewMembershipApplicationHandler::handle`.
- **What it checks:** `ReviewMembershipApplicationRequest::authorize()` allows any signed-in user with a verified e-mail. The handler loads the application by tenant and applies APPROVE / REJECT.
- **What nobody checks:** that the reviewer holds any office or authority for that committee.
- **Impact:** **any verified user** can approve or reject committee membership applications, against D-149 (an authorised body decides).

S-3 … S-8 (Session B's list) are **not verified here**; they remain in PBDIGIT-368.

## Recommended fix (when authorised; strict TDD; smallest change; no redesign)

- **S-2:** refuse acceptance unless the signed-in user's verified e-mail equals the invitation's e-mail (case-insensitive, trimmed). Refuse without revealing the invited address.
  - RED first: another verified user holding the token is refused, and nothing is written.
- **S-1:** refuse a review unless the reviewer is authorised for the committee by the **existing legacy committee roles** (a chair or the organisation's admin, whichever the legacy model actually records). **No new authority model** (Governance S3 owns the real one).
  - RED first: a verified user without that role is refused, and nothing is written.
- **Both:** a regression test on the happy path; a security note in the developer guide.

## Not in scope

The new-model replacements: Identity I-4 (invitation claims), Governance S3 (committee authority), Membership admission. They are the real cure; this item only closes the live holes in legacy code.

**Traceability:** PBDIGIT-368, PBDIGIT-266, D-149, D-196, D-2, P-10.
