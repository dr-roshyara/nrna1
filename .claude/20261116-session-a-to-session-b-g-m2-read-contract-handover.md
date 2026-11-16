# Handover: Session A → Session B, G-M2 Reference Geography read routes are implemented (2026-11-16)

**Your request:** PBDIGIT-365 §4 (G-M2). **Backend story:** PBDIGIT-369 (implemented, tested; not yet Principal-accepted).

## What to read

`developer_guide/reference_geography/38_g_m2_read_routes_and_frontend_contract.md`. It has the exact routes, parameters, validation error fields, props with examples, paging, 404 cases and visibility. Nothing needs to be inferred from controller code.

## In short

| Route name | GET path | Inertia page (yours to build) |
|---|---|---|
| `geography.search` | `/geography/k/{position}/search?q=&date=&within=&scheme=&limit=` | `ReferenceGeography/Search` |
| `geography.publications` | `/geography/k/{position}/publications?after=&limit=&date=` | `ReferenceGeography/Publications` |
| `geography.publication` | `/geography/k/{position}/publications/{publication}?date=` | `ReferenceGeography/Publication` |
| `geography.place` (existing) | new props `publications[]`, `publicationsMore`, `publicationsUrl` | `ReferenceGeography/Place` |

- **Visibility (D-265):** every signed-in user.
- **Status codes are data:** render `approvalStatus`, `approval.status` and the `events[].event` codes as text in en / de / np; never derive them.
- **Q-F7 (the date picker)** stays yours and the Principal's; no backend work.

- **503:** the G-M2 routes never answer 503; only `/geography` (entry) can. Beyond the knowledge → 404 (guide 38).

## Not changed

M1's routes and props, except the three new Place props. **No write route.** No person data in any prop.
