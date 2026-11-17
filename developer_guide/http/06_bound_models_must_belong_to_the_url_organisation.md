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

**Traceability:** PBDIGIT-383 · D-104, D-167, D-284 · guides `http/04`, `http/05`.
