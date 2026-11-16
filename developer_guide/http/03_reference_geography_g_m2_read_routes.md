# 03: Reference Geography G-M2 read routes (PBDIGIT-369)

**Change:** `app/Http/Controllers/ReferenceGeography/GeographyExplorerController.php` and `ExplorerPageData.php` serve the G-M2 Inertia GET pages:
- search;
- publication history;
- publication detail with D-90 approval status;
- a place's publications.

They are pinned to a knowledge position, read-only, and behind `auth` (D-263 … D-265). **The controller never scans the feed:** it calls the published `GeographyReadModel` (D-264).

**Feature guide:** [`reference_geography/38_g_m2_read_routes_and_frontend_contract.md`](../reference_geography/38_g_m2_read_routes_and_frontend_contract.md). It covers the routes, props, refusals, tests and the frontend contract.

**Traceability:** PBDIGIT-369 · `333dc509f`, `2ca91c381`.
