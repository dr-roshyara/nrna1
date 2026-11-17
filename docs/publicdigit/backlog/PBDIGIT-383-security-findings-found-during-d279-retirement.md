# PBDIGIT-383: Security findings found during the D-279 retirement (outside D-279's scope)

**Status (current, 2026-11-17):** OPEN · S-10, S-11 **removed** (D-281) · `v/{vslug}/test` and S-11b `elections/{slug}/auth-test` **removed, ratified** (D-282) · S-12 **retired** (D-283) · S-13 **hardened and verified, with binding IDENTITY proven for committees and members** (`LegacyCommitteeManagementHardenedTest`, 17 tests; mutants killed) (D-284; **D-285 URL decides:** `scopeBindings()` within the URL's organisation + `organisation.bound` + `ensure.organisation`; **D-286** store redirects to the list; retirement deferred to Governance S3 / Organisation S4) · open follow-ups: PBDIGIT-384 (member geography TypeError, pre-existing); stale expectation `CommitteeManagementTest::test_non_admin_cannot_update_committee` (expects 403; `ensure.organisation` now refuses non-members by redirect, the established convention; was failing before with 404); replace the `VoterSlugFeatureTest` cases that use the removed test routes as a vehicle (7, all failing before) · decision paper `docs/publicdigit/architecture/reviews/2026-11-17-pbdigit383-s11b-s12-s13-decision-paper.md`

**Status history (kept as written):** OPEN · **S-10, S-11 REMOVED 2026-11-17 (D-281)**; **`v/{vslug}/test` and S-11b `elections/{slug}/auth-test` also removed: AWAITING PRINCIPAL RATIFICATION** (not named in D-281); **D-282 ratified both extra removals** · **S-12 RETIRED 2026-11-17 (D-283)** · **S-13: harden now, retire later (D-284), pending**; decision paper `docs/publicdigit/architecture/reviews/2026-11-17-pbdigit383-s11b-s12-s13-decision-paper.md` · *history:* OPEN (found 2026-11-17 by Session A, by reading the loaded route list and code) · **Kind:** security · **Needs:** a Principal fix / retire decision per finding · **Not changed:** none of these was touched

| # | Finding | Evidence | Severity (by reading; not exploited) | Context |
|---|---|---|---|---|
| **S-10** | **any signed-in account can create a VOTER SLUG for itself** outside the code and eligibility flow | `GET /test/generate-slug` (`routes/election/electionRoutes.php:386`, `auth` only), calls `VoterSlugService::generateSlugForUser` | **HIGH (voting integrity)** if a slug grants voting access; to be verified | Election |
| **S-11** | election and organisation diagnostics | `GET /elections/{slug}/debug-tenant` (`electionRoutes.php:719`, `auth, verified, tenant`) returns ids, state and `can_manage` | LOW–MEDIUM | Election |
| **S-12** | **unauthenticated** committee governance reads | `GET api/v1/governance/committees/{id}`, `…/children`, `…/governance` (`routes/api/governance_v1.php`, middleware `api` + throttle only) return committee state flags (no personal data) | MEDIUM | Governance (legacy) |
| **S-13** | committee create / edit / update, member search and member geography without `ensure.organisation` | `routes/committee/committeeRoutes.php` group: `auth, verified` only. Committee binding is tenant-scoped by `BelongsToTenant` (session organisation), so the cross-organisation risk depends on each controller | MEDIUM (defence in depth) | Membership legacy / Organisation |

**Acceptance:** per finding, the Principal decides fix or retire; each fix starts with a RED test reproducing it.

**S-10 exploitability (verified by reading `VoterSlugService::generateSlugForUser`):**
- **What it did:** created a voter slug for the session's selected election or a demo election, the election being found **without the tenant scope**, and deactivated the account's other active slugs.
- **What it did not do:** cast a vote. Voting still requires the election codes.
- **Removed:** with `v/{vslug}/test`.
- **Legacy test of the retired endpoint, to retire (not edited):** `Tests\Feature\VoterSlugFeatureTest::unauthenticated_user_cannot_generate_slug`. The rest of `VoterSlugFeatureTest` / `VoterSlugServiceTest` **already failed before** (19, baseline).
