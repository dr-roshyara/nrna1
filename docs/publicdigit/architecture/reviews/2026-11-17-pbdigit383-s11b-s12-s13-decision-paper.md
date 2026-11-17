# PBDIGIT-383: route-change register (Election), S-12 and S-13 evidence: decision paper (2026-11-17)

**By:** Claude (Session A). **No route or controller changed by this paper.** Verified at `92719d747`.

## 1. Election route-change register (`routes/election/electionRoutes.php`, commit `2132c1d65`)

**The diff only removes code:**
- 6 `Route::` registrations (2 groups, 4 routes) are removed;
- **no code line is added** (comments only);
- no other Election file is changed.

**Unchanged:** election lifecycle and state, voter eligibility and admission, legitimate slug issuance (`VoterSlugService` untouched), codes, vote casting, anonymity, officer decisions, every other Election API and page.

| Route | Returned / did | Status |
|---|---|---|
| `GET test/generate-slug` (`test.generate-slug`) | created a voter slug for the account (session-selected or demo election, found without the tenant scope) and deactivated its other active slugs; no vote cast (codes still required) | **S-10: removed, authorised by D-281** |
| `GET elections/{slug}/debug-tenant` (`election.debug-tenant`) | user id and e-mail, organisation ids, election id / state, `can_manage` | **S-11: removed, authorised by D-281** |
| `GET v/{vslug}/test` (`test.voter.page`) | the voter's id and name, slug expiry; **the target link that `test/generate-slug` printed** | **removed as S-10's companion: AWAITS RATIFICATION** (not named in D-281) |
| `GET elections/{slug}/auth-test` (`election.auth-test`) | user id and e-mail, election state, `can_manage`, whether the user is chief officer or organisation owner | **S-11b: removed, found by the widened scan: AWAITS RATIFICATION** (not named in D-281) |

**If not ratified,** restoring either route is a revert of its block; neither was re-pointed or changed.

## 2. S-12: unauthenticated Governance API v1 reads

| # | Evidence |
|---|---|
| 1 Route / middleware | `routes/api/governance_v1.php`, registered by `RouteServiceProvider` with `api` + `throttle:governance` only. **No authentication.** Paths: `api/v1/governance/hierarchy`, `…/committees/{id}`, `…/children`, `…/governance`, `…/health/projections` |
| 2 Controllers | `Contexts\Governance\API\V1\Controllers\*`; they take a `TenantId` parameter **for which no container binding exists** |
| 3 Data | committee state flags (operational, temporal, legitimacy, `canAct`); hierarchy; projection health. No personal data |
| 4 Tenant scoping | none established: the tenant cannot be resolved at all |
| 5 **Reproduced over HTTP** | **every endpoint answers 500** (`BindingResolutionException`: `CacheInterface` is not instantiable). **No data is returned today** |
| 6 Existing control | none intended; the endpoints are broken |
| 7 Impact | **dormant, LOW now.** The day someone binds `CacheInterface` (and `TenantId`), they become **unauthenticated** reads of governance state |

| Option | Meaning | Test |
|---|---|---|
| **A, retire (recommended)** | remove `governance_v1` registration and routes; Governance S3 will publish accepted read contracts (P-14) | a route scan: no `api/v1/governance/*` route |
| B, fix | `auth`, organisation guard, a bound tenant, scoped reads | anonymous → 401; another organisation → refused |
| C, retain | leave broken | a test pinning "500 / no data" (fragile) |

## 3. S-13: committee management and member geography / search without an organisation guard

| # | Evidence |
|---|---|
| 1 Routes | `routes/committee/committeeRoutes.php` group `auth, verified`: `committees` (index), `create`, `store`, `edit`, `update`, `api/committees/check-code`, `check-slug`, `api/geography/cascader-config`, `members/search`, `members/{member}/geography` (show / update), `members/{member}/nearby-committees` |
| 2 Controllers | **every action calls `$this->authorize('manageCommittee', $organisation)`** = owner or admin **of the URL's organisation** |
| 3 Data | committee records; member search (names); **a member's residence geography: read and update** |
| 4 Tenant scoping | `CommitteeModel` and `MemberContextModel` use `BelongsToTenant` (session organisation); `edit` aborts 404 for a foreign committee |
| 5 Reproduced | not attempted over HTTP; by reading, **strangers and plain members are refused by the policy** |
| 6 Existing controls | the policy (owner / admin of that organisation) plus the session tenant scope |
| 7 Impact | **(a) authority model:** committees created and member residence changed on an **owner/admin role**, which D-167 / D-144 reject as authority (legacy, frozen). **(b) edge case, LOW:** an account that is admin of two organisations, with session = A and URL = B, binds A's member under B's authorisation |

| Option | Meaning | Test |
|---|---|---|
| A, retire committee management now | the legacy committee screens go entirely; until S3 / S4, nobody creates committees | route scan |
| **B, harden now, retire with S3 / S4 (recommended)** | add `ensure.organisation`; scope `{committee}` / `{member}` bindings to the URL organisation; keep until Governance S3 (organs) and Organisation S4 (placement) replace them | foreign-organisation binding refused; member of another organisation never updated |
| C, retain | as is; the policy blocks strangers | none |

**Note on B:** hardening keeps the owner/admin role as the gate of a **legacy administrative screen** (D-104 workspace access). It does **not** make it Governance authority; S3 replaces committee establishment by organ decisions.

## 4. Decisions required

1. **Ratify** (or reverse) the removal of `v/{vslug}/test` and `elections/{slug}/auth-test`.
2. **S-12:** A / B / C.
3. **S-13:** A / B / C.

**Status note (2026-11-17, later):** D-282 ratified both extra Election removals; S-12 retired (D-283, `29aa48220`); **S-13 hardened** (D-284): `organisation.bound` + `ensure.organisation`; the dual-admin read was reproduced over HTTP and is now refused (guide `http/06`).

**Verification note (2026-11-17, later):** `organisation.bound` alone was a post-binding assertion, and B's own committee answered 404 from a session on A. D-285 (URL decides) and D-286 (store → list) are implemented: URL-scoped binding via `scopeBindings()`, all four scenarios tested (guide `http/06`).
