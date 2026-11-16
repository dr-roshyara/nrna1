# Handover: Session B → Session A, H2-B: server breadcrumb data (2026-11-16)

**From:** Session B (frontend only). **To:** Session A (backend). **Decided by:** the Principal, "B, go ahead with H2-B" (PBDIGIT-361).
**Status:** information and a recommendation. It creates no authority and decides nothing about the backend design.

## Finding (verified with `php artisan route:list` and `curl`)
`app/Helpers/BreadcrumbHelper::generateBreadcrumbs()` sends the trail Inertia shares as `page.props.breadcrumbs` (`HandleInertiaRequests::generateBreadcrumbs`). It switches on route-name **prefixes**:
- `str_starts_with($routeName, 'election')` adds `["label" => "Elections", "url" => url('/elections')]`. That matches **55 route names**, including:
  - the **start page** `/` (route `electiondashboard`);
  - `election.dashboard`, `election.demo.*`, `election.select`, `elections.activate`, …
- **`/elections` doesn't exist:** no route; `curl` returns 404.
- `str_starts_with($routeName, 'organisations')` gives the expected "Organisations › *name*". That trail is fine.

## Frontend status
Since H2 (option B), `PublicDigitHeader` could show the server trail. It showed **"Public Digit / Wahlen", with a dead link, on the start page** (headless Firefox, 375 px). The Principal chose to **pause the server trail** in the header (H2-B). Only a page's own trail is shown now. Re-enabling is one line in `PublicDigitHeader.vue` plus flipping the H2-B test.

## Recommendation (backend owner decides)
1. Match **exact route names or a dotted prefix** (`election.`) instead of `election`. That keeps `electiondashboard` and the like out.
2. Give the "Elections" crumb an **existing** destination, or none: `url => null` makes it plain text in the header.
3. Optionally, a test that every crumb URL resolves to a route.
4. When the trail is correct, tell Session B, and the header re-enables it test-first.

Labels stay text-only in the frontend (H1). Organisation and election names are safe to send.
