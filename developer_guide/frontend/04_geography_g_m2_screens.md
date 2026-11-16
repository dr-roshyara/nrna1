# 04 Reference Geography G-M2 screens: search, publication history, approval status (F4)

**Origin:** PBDIGIT-370 (frontend F4), consuming PBDIGIT-369 (Session A, `2ca91c381`).
**Backend contract:** `developer_guide/reference_geography/38_g_m2_read_routes_and_frontend_contract.md`; tests `tests/Feature/Contexts/ReferenceGeography/GeographyPublicationsHttpTest.php`.
**Status:** F4.1 search **implemented**. F4.2 history, F4.3 publication and approval status, and F4.4 a place's publications are **not yet built**; this guide grows with each slice.

## Purpose and boundaries
The G-M2 screens extend the read-only M1 explorer (guide `reference_geography/36`). They show official reference data **as known at one publication position**.

**They are independent of addresses, units and committees.**
- A search result is a suggestion of an official place, never a placement (D-79, D-80).
- Release 1 doesn't use Reference Geography for members (D-147).
- No person data is sent or shown.
- Nothing here is connected to an address form.

## F4.1 Search
**Backend contract (verified in code at `2ca91c381`):**
- **Route:** `GET /geography/k/{position}/search`, route name `geography.search`, middleware `web, auth`.
- **Page component:** `ReferenceGeography/Search`.
- **Parameters, validated by `GeographyExplorerController::search`:**
  - `q`: required, at most 100 characters;
  - `date`: `Y-m-d`;
  - `within` (uuid) and `scheme`: both or neither;
  - `limit`: 1–50, default 20.
- **Errors:** they come back in the Inertia errors bag under the parameter name (test `test_search_validation`).
- **An unavailable position gives 404.** Only the entry `/geography` can give 503.
- **Props:** the common props (`knownAt {position, latestUrl, explorerUrl}`, `validDate`, `language`) plus `query` and `results[]` (best first). A result has `unitId`, `label`, `quality` (`exact | very_high | high | medium | low`), `matchedOn` (`name | identifier`), `matchedValue`, `detail`, `partial`, `mergedInto` (`{unitId, placeUrl}` or `null`) and `placeUrl` (`ExplorerPageData::search`).

**Types** (`resources/js/types/referenceGeography.ts`): `MatchQuality`, `SearchMatch`, `SearchPageProps`. They are added beside the M1 types, not as a second model.

**Components:**
| File | Role |
|---|---|
| `Components/ReferenceGeography/PlaceSearchForm.vue` | A labelled search field and submit button. `useForm({q, date})`, then `form.get(route('geography.search', {position}), {preserveScroll: true})`. It always searches at the **pinned** position and keeps the valid date. It shows `form.errors.q` (`aria-invalid`, `aria-describedby`, `role="alert"`) and any other parameter error, so no rejected request is silent. **It adds no validation of its own.** |
| `Pages/ReferenceGeography/Search.vue` | One `h1`; the "suggestion only" sentence; `KnownAtBanner`; the form; a polite `role="status"` count; `EmptyState` (`h2`) when nothing matches; otherwise an ordered list. Each result shows the name as a link (`PlaceLabelText link`), the quality as text, what matched (`matchedName`/`matchedCode`, without the bracket when `detail` is empty), a partial-match note, and a link to the place it was merged into. |
| `Pages/ReferenceGeography/Explorer.vue` | Now carries `PlaceSearchForm`, the way into search. |

**Why `route()` here:** the explorer receives no search URL in its props. The route name is committed, and Ziggy (`@routes` in `app.blade.php`) resolves it at runtime, the same way the header resolves its links. Result and merge links still come from props (`placeUrl`), as in M1.

**Texts:** `locales/pages/reference-geography/{en,de,np}.json` → `search.*`.
- Quality codes map to `search.quality.<code>`.
- An unknown code is shown as received (`te()` fallback), never hidden or re-ranked.
- The count uses plural forms (`"{n} result | {n} results"`).
- **The validation messages are Laravel's** (server-side language files), shown as received.

**Accessibility:**
- the form has `role="search"` and a visible `<label for>`;
- the count is announced politely;
- results are an `<ol>` (the backend's order means something);
- the "←" in the back link is `aria-hidden`;
- quality is always text, never colour alone;
- long names wrap (`break-words`, `min-w-0`).

## Tests
```bash
npx vitest run resources/js/Pages/ReferenceGeography/          # Search.spec.js (17) + ReferenceGeography.spec.js (14)
npx vitest run tests/js/Architecture/                          # locale keys, import boundaries, theme shades
```
- `Search.spec.js` stubs `useForm` (the backend errors are injected through `nextErrors`) and mocks `ziggy-js`.
- Data shapes are copied from `ExplorerPageData::search`.
- `ReferenceGeography.spec.js` needed `useForm` and `ziggy-js` mocks once the Explorer contained the form.

**Browser preview** (no login, no database): a scratch Vite harness, as guide 36 describes. Alias `@inertiajs/vue3` and `ziggy-js` to stubs and mount `Search.vue` with synthetic props. The F4.1 checks covered 375 px (np), 768 px (de) and 1280 px (en), plus an empty result with a backend error.

## Extending safely
- **Take every new prop from guide 38 and the HTTP test**, then add it to `types/referenceGeography.ts`.
- **Never compute** status, validity, "as known at", ranking or the next page in Vue. Render the props.
- **Keep links from props** where the backend provides them (`placeUrl`, `detailUrl`, `publicationsUrl`).
- **Don't wire search results into address, unit or committee screens** (D-147).

## Traceability
PBDIGIT-370 · PBDIGIT-369 · D-79, D-80, D-147, D-263 … D-265 · guide `reference_geography/36`, `/38`.
