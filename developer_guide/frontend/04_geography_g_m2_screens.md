# 04 Reference Geography G-M2 screens: search, publication history, approval status (F4)

**Origin:** PBDIGIT-370 (frontend F4), consuming PBDIGIT-369 (Session A, `2ca91c381`).
**Backend contract:** `developer_guide/reference_geography/38_g_m2_read_routes_and_frontend_contract.md`; tests `tests/Feature/Contexts/ReferenceGeography/GeographyPublicationsHttpTest.php`.
**Status:** all four slices **implemented**: F4.1 search, F4.2 history, F4.3 publication with approval status, F4.4 a place's publications. Implementation is complete; Principal acceptance is separate.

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

## F4.2 Publication history
**Backend contract (verified at `2ca91c381`, unchanged since):**
- **Route:** `GET /geography/k/{position}/publications`, route name `geography.publications`.
- **Page component:** `ReferenceGeography/Publications`.
- **Parameters:**
  - `after` ≥ 0 (default 0);
  - `limit` 1–100 (default 50);
  - `date`.
- **Errors:** an invalid parameter gives a validation error; a position beyond the knowledge gives 404 (`test_history_validation_and_position_beyond_the_knowledge`).
- **Props:** the common props plus `entries[]` (ascending, `after < p ≤ position`) and `nextAfter`. `nextAfter` is the last position when the page is full, otherwise `null`.
- **Entry fields, in order:** `position, recordedAt, kind (revision | notice), noticeKind (finding | confirmation | closure | null), concernsPosition, correctsPosition, claimKinds[], subjects[{unitId, label, placeUrl}], merges[{identity, canonical|null}], detailUrl` (`ExplorerPageData::entry`; asserted in `test_history_pages_by_position_and_never_shows_a_later_publication`).

**Types:** `PublicationKind`, `NoticeKind`, `PublicationSubject`, `PublicationEntry`, `PublicationsPageProps`.

**Components:**
| File | Role |
|---|---|
| `Components/ReferenceGeography/PublicationEntryCard.vue` | One publication. The title links to `detailUrl` (`linked`, `headingLevel` props, so the F4.3 detail page can reuse it unlinked). Codes become words: kind, notice kind and the 21 `claimKind` codes. **An unknown code is shown as received.** It shows "concerns" / "corrects" lines, the recorded time **as received**, and a merge count; the places are links (`PlaceLabelText link`). |
| `Pages/ReferenceGeography/Publications.vue` | One `h1`, a back link, the intro, `KnownAtBanner`, an `<ol>` of cards in the backend's order, `EmptyState` (`h2`), and a `<nav>` with "from the first publication" (`after=0`) and "next publications" (`after=nextAfter`, **only when the backend gives one**). |

**Paging:** `route('geography.publications', {position: knownAt.position, after, date: validDate})`. The position and date stay pinned, so a later publication can never appear. `nextAfter` is the backend's, never computed. The page has no "previous" link (the contract pages forward only).

**Texts:** `publications.*` and `claimKind.*` in en/de/np.

**Merges:** the history shows only a count. The merged places are already among the named `subjects` (guide 38 §4: "a merge concerns the merged identity"); `merges` itself carries ids only.

## F4.3 Publication and D-90 approval status
**Backend contract (verified at `2ca91c381`, unchanged since):**
- **Route:** `GET /geography/k/{position}/publications/{publication}`, route name `geography.publication`.
- **Page component:** `ReferenceGeography/Publication`.
- **404:** when `publication` < 1, `publication` > `{position}`, or nothing was published at that position (`test_publication_detail_shows_its_approval_status_as_known_at_the_position`).
- **Props:** the common props plus:
  - `entry` (as in F4.2);
  - `approval`: `{status, knownAt, correctedAt, events[{position, event}]}`, **or `null` for a notice**.
- **Values:**
  - `status`: `approved | approval-defective | confirmed | corrected | finding-closed`;
  - `event`: `finding | confirmation | closure | correction`.
- **As known at the pinned position:** a later finding is invisible at an earlier position.

**Types:** `ApprovalStatus`, `ApprovalEvent`, `PublicationApproval`, `PublicationPageProps`.

**Page `Pages/ReferenceGeography/Publication.vue`:**
- one `h1` ("Publication N");
- a back link to the history (`route('geography.publications', {position, date})`; this page receives no history URL);
- `KnownAtBanner`;
- the shared `PublicationEntryCard`, **untitled** (`:titled="false"`, so the `h1` is not repeated) and unlinked.

**The approval section:**
- a labelled section with its `h2`;
- the status **as text**, then "As known at publication N";
- "Corrected by publication N" when `correctedAt` is set;
- the events as an `<ol>` in the backend's order, each linking to that publication at the same position and date (`route('geography.publication', …)`);
- "No findings recorded." when there are no events;
- for a notice (`approval: null`), "A notice has no approval status of its own".

**An unknown status or event code is shown as received.**

**Texts:** `publication.*` in en/de/np. The card gained the `titled` prop (default `true`).

## F4.4 A place's publications (Place page)
**Backend contract (verified at `2ca91c381`, unchanged since):** `geography.place` (`ReferenceGeography/Place`) gains three props.
- **`publications[]`:** `{position, kind (revision | notice), approvalStatus (a D-90 status | null for a notice), detailUrl}`, **newest first, at most 20** (`ExplorerPageData::placePublications`).
- **`publicationsMore`:** true when there are more.
- **`publicationsUrl`:** the full history at the same position and date.
- **What "concerns" means:** the place is a **subject** of the publication (D-264; read via `publicationsConcerning`, never by scanning the feed).
- **Tests:** `test_a_place_lists_its_publications_newest_first_with_their_approval_status`, `test_a_place_with_more_than_twenty_publications_shows_twenty_and_says_there_are_more`.

**Types:** `PlacePublication`; `PlacePageProps` gained the three props.

**`Pages/ReferenceGeography/Place.vue`:** a new card `data-place-publications` after "Contains".
- **The heading:** an `h2` "Publications".
- **The list:** an `<ol>` in the backend's order. Each item is a link "Publication N" (to `detailUrl`), then the kind, then, for a revision only, the approval status as words (shared `publication.status.*`; unknown codes as received).
- **When empty:** "No publications concern this place."
- **`publicationsMore`:** shows "Only the most recent publications are shown." **The number 20 is the backend's, so it is not repeated in the text.**
- **The history link** ("Full publication history") always appears.
- **Defaults:** the three props have empty defaults, so the M1 page still renders without them. The backend always sends them since `2ca91c381`.

**Texts:** `place.publications*` and `publications.kindNotice` in en/de/np.

## Navigation across the explorer (after F4)
Explorer → (search form) → Search → place. Place → its publications → publication → (events) → other publications, or → (back) → history → (next or first page). **Every link stays at the pinned position and valid date.**

## Tests
```bash
npx vitest run resources/js/Pages/ReferenceGeography/          # Search (17), Publications (11), Publication (9), PlacePublications (8), ReferenceGeography (14)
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
