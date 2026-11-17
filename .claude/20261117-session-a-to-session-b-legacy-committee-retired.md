# Session A → Session B: legacy committee screens to retire (PBDIGIT-368 S-3, S-4, S-5; D-279), 2026-11-17

**Backend routes removed (gone now):**
- `committee.dashboard`;
- `committees.members.assign`, `committees.members.remove`;
- `…/api/governance/committees/{id}/members` (GET / POST / DELETE);
- `api/v1/governance/committees/{id}/members` (GET / POST / DELETE);
- the debug routes (`test-auth`, `test-membership`, `test-post-debug`).

**Frontend callers to retire (they break now):**

| File | Caller |
|---|---|
| `resources/js/Pages/Committee/Dashboard.vue` | the page itself (its route is gone) |
| `resources/js/Components/CommitteeMemberManager.vue` | the member API and the three diagnostic buttons (`testAuthentication`, `testMembership`, `testPostDebug`) |
| `resources/js/Components/Committee/AssignMemberModal.vue:219` | `route('committees.members.assign')`: **Ziggy throws** |
| `resources/js/Pages/Committee/Edit.vue:131` | `route('committee.dashboard')`: **Ziggy throws on render** |
| `resources/js/Components/Committee/CommitteeList.vue` | links to `/committees/{slug}/dashboard` |
| `resources/js/ziggy.js` | generated; regenerate after the change |

**Not retired (still live, out of D-279's scope):** committee index / create / store / edit / update, member search, member geography (PBDIGIT-383 S-13 records their guard gap).

**No replacement contract is authorised yet.** Governance S3 will deliver one; P-14 applies, so build no screen on these.
