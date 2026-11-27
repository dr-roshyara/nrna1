# 06: Bound route models must belong to the URL's organisation (`organisation.bound`, PBDIGIT-383 S-13)

**Decision:** D-284 (2026-11-17): harden the legacy committee-management and member geography / search routes now; retire them when Governance S3 / Organisation S4 replace them. Test-first.

## The problem it closes

Route-model binding runs **before** route middleware.
- **Tenant-scoped models** (`BelongsToTenant`: `CommitteeModel`, `MemberContextModel`) are bound under the **session's** organisation.
- **The controller's policy** (`manageCommittee`) authorises the **URL's** organisation.

**The exploit:** an account administering A and B, with session A and URL B, was served **A's committee under B's URL**. Reproduced over HTTP before the fix.

## The fix

**`app/Http/Middleware/EnsureBoundModelsBelongToOrganisation`, alias `organisation.bound`:**
- After binding, every bound Eloquent model except the organisation itself must have `organisation_id` equal to the URL's `{organisation}`.
- **Otherwise 404.**
- **It fails closed** without a bound organisation.
- **It never widens a query and never touches the session.**

**`routes/committee/committeeRoutes.php`:** a nested group `middleware(['organisation.bound', 'ensure.organisation'])` around the S-13 routes:
- committees index / create / store / edit / update;
- code / slug checks; cascader config;
- member search; member geography show / update; nearby committees.

**Order matters:**
- `organisation.bound` runs **first**, so a mismatched request is refused **before** `ensure.organisation` switches the session's current organisation to the URL's;
- `ensure.organisation` then requires membership of the URL's organisation.

**Not in the group:** committee-membership `apply` / `review`, which D-284 does not cover.

## D-285: the URL decides (2026-11-17, later; this supersedes "the user must switch first")

**The verification found an inconsistency inside the group:**
- with the session on A, B's committee **list** switched the session to B (`ensure.organisation`);
- B's committee **edit** answered 404, because `{committee}` was bound under the session's organisation before any middleware.

**`organisation.bound` alone was a post-binding ownership assertion, not URL-scoped binding.**

**Now (D-285):**
- the S-13 group uses **`scopeBindings()`**, so `{committee}` / `{member}` are bound through **`Organisation::committees()` / `Organisation::members()`**;
- those relations filter by the URL organisation's own key and drop only the session-based `tenant` scope, so they are never a cross-organisation query.

**The order is:**
1. bind within the URL's organisation;
2. `organisation.bound` (defence in depth);
3. `ensure.organisation` (membership; switches the session to the URL's organisation, as it does everywhere).

**Scenarios (all tested):**

| # | Situation | Result |
|---|---|---|
| 1 | session A, URL B, **A's** resource | not found within B → 404 at binding; session not switched |
| 2 | session A, URL B, **B's** resource | bound within B, served, session switched to B |
| 3 | session B, URL B | as before |
| 4 | a stranger | binding resolves but `ensure.organisation` refuses before the controller; nothing of the resource is returned |

**Identity proof:** the tests read the bound model itself from the router, not only the status. Scenarios A–D for members, the committee identity, and soft deletion are kept; the relation details are in guide `models/01`.

**`{member}` is scoped only on these routes.** It is shared by 13 other legacy Membership routes (fees, finance, …), which are **unchanged**: no global binding was added.

## Authority boundary

**The owner/admin policy inside these controllers is legacy SCREEN access only (D-104).** It is never Governance authority (D-167): committees, offices and appointments come from Governance S3 (D-278).

## Testing

```bash
php -d memory_limit=-1 vendor/bin/phpunit tests/Feature/Security/LegacyCommitteeManagementHardenedTest.php
```

The tests cover:
- every route of the group carries both guards;
- dual admin, session A, URL B: A's committee is not served or renamed; A's member is not served or changed;
- the session is not switched by a mismatched request;
- a stranger and a plain member are refused; a guest is sent to login;
- the admin still uses the screens of the organisation in the URL.

## Pitfalls

- **Don't use `organisation.bound` on routes without a bound `{organisation}`;** it answers 404 by design.
- **A side effect to know:** `ensure.organisation` sets the session's current organisation to the URL's on these routes, as it does everywhere it is used. This made a previously failing duplicate-code test pass.

## Reading from the bound model (PBDIGIT-384)

On these routes the bound `{member}` is already checked to belong to the URL's organisation (`organisation.bound`). So **reads may use it directly**, per Rule 5 (Eloquent for reads). `MemberGeographyController::show` and `nearbyCommittees` do exactly that: they read `residence_geo_unit_id` from the bound record and do not reconstitute a domain `Member`. A legacy member (no `personal_info`, no membership type) **cannot** be reconstituted (PBDIGIT-415).

**Writes stay on the repository** (`update`, Rule 5). The repository's `find()` takes `App\Contexts\Membership\Domain\Member\MemberId`. Membership has four `MemberId` classes, and importing the wrong one was the original 500. Check the interface's import, not the class name.

**Testing a write:** assert the success path (`assertRedirect()`), not only `assertSessionHasNoErrors()`. A 500 has no session errors either.

**Traceability:** PBDIGIT-383 · PBDIGIT-384 · D-104, D-167, D-284 · guides `http/04`, `http/05`.
