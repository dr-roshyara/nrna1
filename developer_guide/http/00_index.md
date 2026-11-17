# HTTP layer — Developer Guide (index)

**Area:** `app/Http/` — controllers, middleware, form requests (the thin HTTP boundary).
**Rule:** the HTTP layer authorises the request, validates input, delegates to application commands/queries and shapes **display read-models**. It never decides voting entitlement, admission or security itself — those decisions live in `app/Contexts/Elections` (see `developer_guide/election/voter_admission/`).

This area holds **short, step-scoped notes** for HTTP-layer changes. Where a change belongs to a feature that already has a guide, the note **points** to that guide instead of repeating it.

## Steps

| File | Change | Feature guide |
|---|---|---|
| [01_voter_management_identity_evidence_read_model.md](./01_voter_management_identity_evidence_read_model.md) | `ElectionVoterController::identityVerificationStates()` returns the identity **evidence** state independently of the Voter Admission Policy (PBDIGIT-213 C4 correction) | [`election/voter_admission/04_c4_ui_and_bulk_verification.md`](../election/voter_admission/04_c4_ui_and_bulk_verification.md) |
| [02_invitation_acceptance_requires_the_invited_verified_address.md](./02_invitation_acceptance_requires_the_invited_verified_address.md) | `OrganisationMemberInvitationController::accept()` refuses unless the signed-in user's verified e-mail is the invited one (PBDIGIT-371 S-2) | [`membership/39_…`](../membership/39_pbdigit371_legacy_invitation_and_review_authorisation.md) |
| [03_reference_geography_g_m2_read_routes.md](./03_reference_geography_g_m2_read_routes.md) | the G-M2 read routes in `ReferenceGeography/GeographyExplorerController` (PBDIGIT-369) | [`reference_geography/38_g_m2_…`](../reference_geography/38_g_m2_read_routes_and_frontend_contract.md) |
| [04_no_debug_routes_and_tenant_api_before_auth.md](./04_no_debug_routes_and_tenant_api_before_auth.md) | debug routes removed (S-8); `tenant.api` hands an anonymous request to `auth` (S-9) | [`membership/39_…`](../membership/39_pbdigit371_legacy_invitation_and_review_authorisation.md) (S-1, S-2) |
| [05_legacy_committee_endpoints_retired.md](./05_legacy_committee_endpoints_retired.md) | legacy committee dashboard and member endpoints retired on every route set (S-3, S-4, S-5) | — |
| [06_bound_models_must_belong_to_the_url_organisation.md](./06_bound_models_must_belong_to_the_url_organisation.md) | `organisation.bound` + `ensure.organisation` on the legacy committee-management routes (S-13) | — |
