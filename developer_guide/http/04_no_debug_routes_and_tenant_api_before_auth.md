# 04: No debug routes; `tenant.api` steps aside when nobody is signed in (PBDIGIT-368 S-8, S-9)

**Decision:** D-279 (2026-11-17), test-first.

## What changed

**S-8: debug routes removed.**
- From `routes/governance-api.php`: `test-auth`, `test-membership`, `test-post-debug`.
- From `routes/api_v1.php`: `test-auth`, `test-post-debug`.
- **Why it mattered:** `test-auth` returned the **session id** to JavaScript. With any XSS, that defeats the HttpOnly session cookie. `test-membership` listed all the user's organisations and roles.
- **Dead file deleted:** `routes/api/governance.php`, an unloaded copy of the same routes.

**S-9: anonymous calls answer 401, not 500.**
- `IdentifyTenantFromHeader` (`tenant.api`) runs **before** `auth` (bootstrap order). It used to call `$request->user()->organisations()` on a null user.
- **Now:** without a user it hands over to `auth`, which answers 401 JSON. With a user, the membership check is unchanged.

**S-10 / S-11 (D-281, PBDIGIT-383):** removed from `routes/election/electionRoutes.php`:
- `test/generate-slug` (self-generated voter slug) and `v/{vslug}/test`;
- `elections/{slug}/debug-tenant` and `elections/{slug}/auth-test`.

The guard now also refuses any route named `test.*`, `*debug*` or `*-test`.

## Rules

- **Never add debug routes** to a route file. `tests/Feature/Security/DebugRoutesRemovedTest.php` scans every registered route for `test-auth`, `test-membership`, `test-post-debug` and `test-debug`.
- **A middleware that runs before `auth` must not assume a user.**

## Testing

```bash
php -d memory_limit=-1 vendor/bin/phpunit tests/Feature/Security/DebugRoutesRemovedTest.php
```

## Known, not fixed here (PBDIGIT-382)

- **Unknown `/api/v1/...` paths answer 500, not 404, for a signed-in member.** The removed `test-auth` now behaves exactly like such a path; the test asserts that equivalence.
- **`OrganisationEntryHttpTest` errors when another test precedes it in the same process.** It skips before `parent::setUp()`.

## Frontend

`CommitteeMemberManager.vue` still shows three diagnostic buttons that call these routes. They now log a failure to the console only; no workflow depends on them. **Session B removes them**, and the legacy committee screens are being retired (D-279).

**Traceability:** PBDIGIT-368 · D-279 · guide `membership/39` (S-1, S-2).
