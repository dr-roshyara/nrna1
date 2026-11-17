# 05: Legacy committee dashboard and member endpoints retired (PBDIGIT-368 S-3, S-4, S-5)

**Decision:** D-279 (2026-11-17). **Backend retired; frontend retirement is Session B's** (handover below).

## What was removed (routes only; controllers, models and tables untouched)

| Retired route | Action | Why |
|---|---|---|
| `GET organisations/{org}/committees/{committee}/dashboard` (`committee.dashboard`) | `Committee\CommitteeDashboardController@show` | S-3 / S-5: no membership guard; protection rested only on the session tenant scope |
| `GET / POST / DELETE organisations/{org}/api/governance/committees/{id}/members[/{memberId}]` | `Api\Governance\CommitteeMemberController@index / store / destroy` | S-4: any member assigned any role |
| `GET / POST / DELETE api/v1/governance/committees/{id}/members[/{memberId}]` | the same controller | S-4, second route set |
| `POST / DELETE organisations/{org}/committees/{committee}/members[/{assignmentId}]` (`committees.members.assign` / `.remove`) | `Committee\CommitteeMemberController@assign / remove` | S-4 alternate path; authorised by owner/admin (`manageCommittee`), the role shortcut D-167 rejects |

**After this,** no route uses `tenant.api` any more. `routes/governance-api.php` and `routes/api_v1.php` hold no routes. Their groups remain registered and harmless.

**Also retired, PBDIGIT-383 S-12 (D-283):**
- **What went:** the unauthenticated Governance API v1. `routes/api/governance_v1.php` and its registration in `RouteServiceProvider` are removed.
- **Paths:** `api/v1/governance/hierarchy`, `…/committees/{id}`, `…/children`, `…/governance`, `…/health/projections`.
- **State before removal:** they answered 500 with no data (`CacheInterface` unbound), but would have become unauthenticated reads once wired.
- **The controllers stay** (`GovernanceHierarchyControllerTest` uses them directly). Governance S3 publishes accepted read contracts instead (P-14).

## Guard

`tests/Feature/Security/LegacyCommitteeRetiredTest.php` fails if **any** loaded route (including duplicates) reaches one of the six retired controller actions.
- **It does not assert 404:** unknown paths answer 500 today (PBDIGIT-382).
- **The two HTTP tests in it are characterisation, not RED evidence.** They already passed before the retirement:
  - the outsider's dashboard read was blocked by the `BelongsToTenant` session scope;
  - the S-4 write fixture lacked a real member.

## Legacy tests that tested the retired capability (to retire or replace; not edited)

- `Feature/Committee/CommitteeDashboardHttpTest`: `test_auth_user_can_view_own_committee_dashboard`, `test_cannot_view_other_tenants_committee_returns_404`.
- `Feature/Membership/CommitteeManagementHttpTest::test_remove_member_route_exists`.
- `Feature/Governance/Api/CommitteeMemberApiTest` and `Feature/Governance/Ui/CommitteeMemberManagerTest` **already failed before** (baseline).

## Pitfalls

- **Ziggy:** `route('committee.dashboard')` (`Pages/Committee/Edit.vue`) and `route('committees.members.assign')` (`Components/Committee/AssignMemberModal.vue`) **throw** in the browser now that the names are gone. Session B must remove those callers; until then those screens error.
- **Don't re-add these endpoints with an owner/admin check.** Governance S3 (D-278) provides appointments by office.

**Traceability:** PBDIGIT-368 · D-144, D-167, D-279 · guide `http/04`.
