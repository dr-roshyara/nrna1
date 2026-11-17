# PBDIGIT-383 S-13 verification evidence: D-285 (URL decides), D-286 (store → list), 2026-11-17

| File | Result |
|---|---|
| `01-…before-this-step` | the route-touching suites: 9 errors and 8 failures, **identical to the `29aa48220` baseline** apart from the two obsolete tests retired in `ea3d50d20` |
| `02-red-d285-d286.txt` | **RED 3:** B's committee and B's member through B's URL from a session on A answered 404; the D-286 test failed (its first payload failed validation, so see 03) |
| `03-d286-red-against-old-redirect.txt` | **RED:** with the old redirect, `RouteNotFoundException: committee.dashboard` |
| `04-green-11.txt` | **GREEN 11** (the member scenario asserts binding equivalence; PBDIGIT-384 is the pre-existing controller TypeError) |
| `05-security-20.txt` | all security route tests: **20 OK** |
| `06-route-suites-after.txt` | **8 tests that failed before now pass** (four create via D-286; four edit / update via D-285); **no new failure** |
| `07-…` | `CommitteeManagementTest` after retiring its 3 remove-member tests (D-279): 1 remaining, a stale expectation (see PBDIGIT-383) |

**Classification of the remaining failures** (all pre-existing):
- 2 × `CreateCommitteeWithGovernanceTest` (record not found);
- 2 × `CommitteeManagementHttpTest` create flash null (same message before);
- 1 × member search count;
- 1 × stale 403 expectation.

**Architecture:** 369, the 4 known Election failures only.
