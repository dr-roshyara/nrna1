# 01: `Organisation::committees()` and `Organisation::members()`: URL-scoped relations (D-285, PBDIGIT-383 S-13)

## Why Organisation has them

**D-285: on the S-13 legacy screens, the URL decides the organisation.**
- Laravel's `scopeBindings()` binds a child parameter **through a relation on its parent**: `{committee}` via `$organisation->committees()`, `{member}` via `$organisation->members()`.
- The relations exist **for that binding**. Nothing else in `app/` or `routes/` calls them (checked 2026-11-17).

## What they do

```php
public function committees(): HasMany  // CommitteeModel, foreign key organisation_id
{
    return $this->hasMany(CommitteeModel::class, 'organisation_id')->withoutGlobalScope('tenant');
}
public function members(): HasMany     // MemberContextModel (table members), foreign key organisation_id
{
    return $this->hasMany(MemberContextModel::class, 'organisation_id')->withoutGlobalScope('tenant');
}
```

**Global scopes on both models:**
- **`tenant`** (`BelongsToTenant`: filters by the **session's** organisation). **Removed here, and only here,** because the relation already filters by **this** organisation's key. Keeping it would demand session = URL, which is the inconsistency D-285 removes.
- **`SoftDeletes`** is **kept**: a deleted committee or member is never bound (tested).

**Why this is not a cross-organisation bypass:** every query from these relations carries `organisation_id = <this organisation's id>`. A record of another organisation cannot be returned (tested: session A, URL B, A's record → 404).

## Where it is used, and where not

- **Used:** `routes/committee/committeeRoutes.php`, the S-13 group `middleware(['organisation.bound', 'ensure.organisation'])->scopeBindings()`.
- **Not used:** the 13 other legacy routes with `{member}` (fees, finance, archive, …). No global `Route::bind`, so their binding is unchanged.

## Tests: `tests/Feature/Security/LegacyCommitteeManagementHardenedTest.php`

**Identity is read from the bound route parameter** (`$this->app['router']->current()->parameter('member')`), independent of the screen. That screen fails afterwards with the pre-existing PBDIGIT-384 TypeError.

| Scenario | Proof |
|---|---|
| A: session A, URL B, B's member | the bound model is B's member; the session switches to B |
| B: session A, URL B, A's member | 404 at binding; nothing bound; the session stays A |
| C: stranger | no data; refused; no switch |
| D: session B, URL B | the same model as A |

**Committees:** the bound committee is B's, and the route enforces scoped bindings. A soft-deleted committee or member is not bound.

**Mutants (evidence):**
- without `scopeBindings()`: 4 tests fail;
- with the `tenant` scope left on `members()`: scenario A fails.

## Authority boundary

**These relations decide WHICH organisation's record a URL addresses, never WHO may act.**
- The owner/admin policy on these screens stays legacy screen access (D-284).
- Governance authority comes from offices and appointments (D-167, D-278).

**Traceability:** PBDIGIT-383 · D-284, D-285 · guides `http/05`, `http/06`.
