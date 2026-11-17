# PBDIGIT-383 S-13 evidence (2026-11-17)

| File | Result |
|---|---|
| `01-red.txt` | **RED 2:** the guards are missing; **the dual admin (session A, URL B) was served A's committee: the exploit is reproduced over HTTP.** The committee-rename and member read / write tests **already passed** (characterisation: the write paths are repository-scoped to the URL's organisation) |
| `02-green.txt` | **GREEN 7** |
| `03` / `04` | the route-touching suites at `29aa48220` vs after: **no new failure**; one previously failing test now passes (`CommitteeCreationWithGeoSelectionsTest::test_create_committee_with_duplicate_code`: `ensure.organisation` aligns the session organisation) |
| `05-security-all-16.txt` | all security route tests: **16 OK** (the S-12 guard is narrowed to the five actions) |
| `06-architecture.txt` | 369, the 4 known Election failures only |
| `07-…` | legacy files after the test retirement: the remaining failures were all failing before (baseline) |

**Obsolete tests retired** (each asserted a deliberately retired route; replacements named in the files):
- `tests/Feature/Committee/CommitteeDashboardHttpTest.php` (whole file: every method used `committee.dashboard`, D-279);
- `CommitteeManagementHttpTest::test_assign_member_route_exists` (already failing before) and `test_remove_member_route_exists` (D-279);
- `VoterSlugFeatureTest::unauthenticated_user_cannot_generate_slug` (D-281).
