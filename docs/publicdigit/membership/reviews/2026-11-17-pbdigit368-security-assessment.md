# PBDIGIT-368 S-3 … S-8: security assessment (2026-11-17)

**By:** Claude (Session A), read-only code verification at `33fa7b8f3`. **No code changed.** The Principal decides **fix or retire** per finding (D-144 froze this legacy committee code as a behavioural reference).

**Method and limit:**
- Each finding is **confirmed by reading the live code path** (route registration → middleware → controller → repository).
- The story asks for confirmation *with a test*. **No exploit tests are written yet:** they belong to each fix slice as its RED test. This is stated, not hidden.

**Route facts established:**
- `routes/governance-api.php` is **loaded twice**: `RouteServiceProvider` (`web, auth, verified, ensure.organisation`) and `routes/organisations.php:417` (`json.api, auth, verified, ensure.organisation`).
- `routes/api/governance.php` is **not loaded anywhere** (dead file; its S-8 copy is unreachable).
- `ensure.organisation` = `EnsureOrganisationMember`: the user belongs to the organisation. **It is not a role or office check.**
- `routes/committee/committeeRoutes.php` (dashboard group) has **only** `auth, verified`.

| # | Finding | Code evidence | Actor / trust boundary | Realistic abuse | Severity / exploitability | Tenant isolation | Current mitigation | Required correction | Release impact |
|---|---|---|---|---|---|---|---|---|---|
| **S-3** | committee dashboard without authorisation | `CommitteeDashboardController::show` renders `GetCommitteeDashboard`; no policy, no membership check; route group `auth, verified` only | **any verified account**, from outside the organisation | open `/organisations/{any}/committees/{slug}/dashboard` and read committee members' display names, roles, joined dates | **HIGH** (personal data); easy (slugs guessable) | **broken** (see S-5) | none | membership guard + read authorisation; tenant-scoped lookup | **blocks any release exposing the legacy committee screens** |
| **S-4** | committee member store / destroy without authority | `Api\Governance\CommitteeMemberController::store` / `destroy`: tenant-scoped member and committee lookup, **no role, office or appointment check** | any member of the organisation | a plain member adds anyone (or themselves) to any committee with **any role, including chair**, or removes members | **HIGH** (privilege escalation inside the organisation); trivial | within the organisation only (`ensure.organisation` + tenant-scoped repository) | `ensure.organisation` | authority per D-144 / D-157 (Governance S3): appointments by a competent organ, **not** an owner/admin shortcut; until then fail closed or retire the endpoint | **blocks** (D-149 / D-167) |
| **S-5** | committee slug bound globally; no `ensure.organisation` | `CommitteeModel::getRouteKeyName() = 'slug'` (unique per organisation only); `GetCommitteeDashboard::execute($id, $tenantId)` **ignores `$tenantId`** (`findById($id)`) | any verified account | `/organisations/A/committees/{slug-of-B}/dashboard` resolves B's committee under A's URL | **HIGH** (cross-tenant read); needs a slug | **broken** | none | scoped binding (`{committee}` within `{organisation}`), tenant-filtered repository, `ensure.organisation` | blocks, with S-3 |
| **S-6** | jurisdiction / residence columns written and read differently | create writes `operational_geo` (`CommitteeManagementController.php:110`); the repository reads `operational_geo_reference` / `geo_unit_id` (`EloquentCommitteeAggregateRepository.php:42–94`); residence on both `members.` and `users.residence_geo_unit_id` | staff creating committees | a committee shows the wrong or no area; placement-by-area decisions read stale data | **MEDIUM** (integrity, not access); occurs in normal use | no | none | one column per fact; residence stays organisation-local (D-101), **never placement** (D-79, D-80) | blocks area-dependent features; **not** S2 |
| **S-7** | invitation mail synchronous; `expired` never written; cancel scope | `OrganisationMemberInvitationController.php:94` `Mail::to(...)->send(...)` after the row is saved; no write of `'expired'` found in the controllers / models searched | inviting admins | a mail failure leaves a saved but unsent invitation; old links stay "pending" until checked on use | **LOW–MEDIUM** (reliability; S-2 already closes the takeover) | no | PBDIGIT-371 S-2 (only the invited verified address may accept) | queue the mail after commit; record expiry; scope cancel | not blocking; fix before invitations are promoted |
| **S-8** | debug routes in production | **live** in `governance-api.php`: `test-auth` (**returns the session id in JSON**), `test-membership` (the user's e-mail and **all** their organisations and roles), `test-post-debug` (logs); called by `CommitteeMemberManager.vue` | any member of the organisation (for themselves) | session id readable by script: if any XSS exists, it defeats the HttpOnly cookie; information disclosure of the user's own memberships | **MEDIUM** (amplifies other bugs) | no | `auth`, `ensure.organisation` | remove the routes (and the frontend call, Session B); delete the dead `routes/api/governance.php` | **should be removed before any production release** |

## Recommended order (for the Principal; not decided)

1. **S-8 removal:** smallest; no business rule.
2. **S-3 + S-5 together:** close the cross-tenant read. A read rule (who may see a committee's members) is needed; **if the legacy committee screens are retired (D-144), retiring them closes both.**
3. **S-4:** **do not fix with an owner/admin check** (that would make a role the authority model, against D-167). Either retire the endpoint now, or fail closed until Governance S3-1 supplies appointment authority.
4. **S-6, S-7:** with the Organisation S4 / invitation work.

## Decisions the Principal must make

**Per finding: fix or retire.**
- **S-3 / S-4 / S-5:** recommendation **retire the legacy committee screens and API** (frozen under D-144; Governance S3 replaces them).
- **S-8:** recommendation **remove now**.

Every fix starts with a RED test proving the finding.


## Correction (2026-11-17, later; the table above is history and is not edited)

**S-3 / S-5 were rated HIGH by code reading. A test then showed the cross-organisation read is blocked in practice:**
- `CommitteeModel` uses `BelongsToTenant`, whose global scope limits every committee query to the session's current organisation.
- Organisation selection refuses organisations the account is not bound to (PBDIGIT-345, D-235).
- An outsider's request for another organisation's dashboard therefore answers 404 (the binding finds nothing).

**Corrected rating:** S-3 / S-5 **MEDIUM, a defence-in-depth gap.** The protection rests on a session-scoped global scope, not on a route guard; the route group still lacks `ensure.organisation`.

**S-4 stays HIGH by code reading.** An HTTP exploit was **not reproduced** (my fixtures lacked a real member and committee aggregate).

**Both were retired anyway (D-279):** see PBDIGIT-368's status.
