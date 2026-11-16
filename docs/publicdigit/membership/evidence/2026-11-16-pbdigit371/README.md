# PBDIGIT-371 evidence: legacy security fixes S-2 and S-1 (2026-11-16)

| File | What | Result |
|---|---|---|
| `01-s2-red.txt` | `InvitationAcceptanceTest` with the S-2 tests, before the fix | **RED: 3 S-2 failures** (a forwarded link answered 302 and was accepted), plus 1 pre-existing failure |
| `02-s2-green.txt` | after the fix | **5 S-2 tests pass**; the same 1 pre-existing failure remains |
| `03-s1-red.txt` | `CommitteeApplicationReviewAuthorisationTest` before the fix | **RED: 3 failures.** A user without a role, a plain member and another organisation's admin all got **200**: S-1 was exploitable |
| `04-s1-green.txt` | after the fix | **GREEN: 5** |
| `05-old-committee-application-test-preexisting.txt` | the older `CommitteeMembershipApplicationTest`, before any change | **pre-existing errors** (stale handler constructor arguments; null fixture) |
| `06-organisation-feature-folder.txt` | `tests/Feature/Organisation` after the fixes | 100 tests, 13 failures: see below |

**Pre-existing failures:**
- **`test_expired_invitation_cannot_be_accepted`** expects 404; the code redirects (302). This was **observed in the RED run before any code change**.
- **The other 12** (organisation creation, geographic scope, settings) **don't reach the changed code** (checked by inspecting those test files). They are pre-existing **by inspection; no baseline run was made**, because stashing was not allowed.

**Architecture suite:** 369 tests, 4 failures = the known Election ones (PBDIGIT-358), unchanged; not passes.
