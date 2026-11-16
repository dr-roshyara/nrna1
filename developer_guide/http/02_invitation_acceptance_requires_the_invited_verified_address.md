# 02: Invitation acceptance requires the invited, verified address (PBDIGIT-371 S-2)

**Change:** `app/Http/Controllers/Organisation/OrganisationMemberInvitationController.php`, `accept()`.
- Before anything is written, the signed-in user must have a **verified** e-mail equal to the invitation's (trimmed, case-insensitive).
- Otherwise the answer is **403**: nothing is written, and the invitation stays pending.

**Feature guide:** [`membership/39_pbdigit371_legacy_invitation_and_review_authorisation.md`](../membership/39_pbdigit371_legacy_invitation_and_review_authorisation.md). It covers the reason, the tests, the pitfalls, and the related S-1 review-authority check in `ReviewMembershipApplicationRequest`.

**Traceability:** PBDIGIT-371 · `52b80c089`.
