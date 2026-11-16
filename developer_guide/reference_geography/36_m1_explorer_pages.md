# 36. Frontend M1, step 2: the explorer pages

**Story:** `PBDIGIT-355` · **Builds on:** guide 34 (the web adapter), guide 35 (the hierarchy queries) · **Design system:** `.claude/UI_GUIDELINES.md` (semantic tokens, standard components).

## Purpose
Two read-only pages in the responsive `PublicDigitLayout`:
- **Explorer** (`/geography/k/{position}`): the officially published top-level places, or the empty state "No official geography has been published yet."
- **Place** (`/geography/k/{position}/places/{unitId}`):
  - names (the CLDR display name with its release, and attributed source names);
  - classifications and identifiers;
  - "contained in" and "contains", grouped by scheme;
  - warnings for disputed facts or a place that doesn't exist on the date;
  - a link to the place it was merged into;
  - a link back to the same pinned explorer.

**Every page shows "as officially known at publication N · valid on D"** and a link to the latest publication.

## Files
| File | Role |
|---|---|
| `resources/js/types/referenceGeography.ts` | the typed page-data contract (mirrors guide 34's page data) |
| `resources/js/Pages/ReferenceGeography/Explorer.vue` | the top-level list, or the empty state |
| `resources/js/Pages/ReferenceGeography/Place.vue` | one place |
| `resources/js/Components/ReferenceGeography/KnownAtBanner.vue` | the "as officially known at" banner |
| `resources/js/Components/ReferenceGeography/PlaceLabelText.vue` | a label exactly as the backend chose it, with the fallback or source note |
| `resources/js/locales/pages/reference-geography/{en,de,np}.json` | texts, registered in `resources/js/i18n.js` under `pages['reference-geography']` |
| `resources/js/Pages/ReferenceGeography/ReferenceGeography.spec.js` | Vitest (10 tests) |

**Reused, not duplicated:** `PublicDigitLayout`, `Card` (variants `warning` and `primary`), `EmptyState`, Inertia `Link` and `Head`.

## Design decisions
1. **The page decides nothing.**
   - Labels, the label kind, the top level, the children and their order (scheme, then label: `ExplorerPageData::byScheme`) all come from the backend.
   - Vue only groups children by scheme for display.
2. **A fallback is never a translation.** `PlaceLabelText` adds "Platform default language (en)" to a `display_fallback` label and "Source name (ne)" to a source name, and sets `lang` on every name.
3. **The back link stays pinned:** `knownAt.explorerUrl` (new in this step) points to the same publication position, so a visit never mixes publications.
4. **Props are declared at runtime with `PropType<…>` from the typed contract.** `defineProps<ImportedType>()` can't be resolved by the SFC compiler in this build (no TypeScript type resolution is configured). Declaring the props at runtime keeps the types and builds in Vite and in Vitest.
5. **Design-system compliance:**
   - semantic tokens only (`neutral-*`, `primary-*`, `warning-*`);
   - `font-bold` only, no shadows;
   - the design check stays at **91** (the baseline). No new violation and no exception.
6. **Responsive by construction:**
   - the layout uses `min-h-dvh` (PBDIGIT-338);
   - content sits in `max-w-4xl` with `px-4` side gutters;
   - lists are one column on phones and two from `sm`/`md`;
   - the banner wraps (`flex-wrap`).

   **This wasn't measured in a browser** (jsdom has no layout, and the worktree has no running app), so it remains an acceptance check for the Principal.
7. **Decorative symbols are hidden from assistive technology** (2026-11-16, review finding F3; WCAG 1.1.1). The back link's "←" is wrapped in `<span aria-hidden="true">`, so a screen reader announces only the translated label, not "left arrow". Use the same pattern for any purely decorative arrow, bullet or icon placed next to text.
8. **Long values wrap inside their card** (F1, confirmed in Chrome 2026-11-16).
   - Cards in a CSS grid keep `min-width: auto`, so one unbreakable identifier or URL widened the whole page. At 375 px the page was 667 px wide.
   - Fix:
     - the two grid cards get `min-w-0`;
     - every `dt`/`dd` gets `min-w-0 break-words`;
     - the source-name items get `break-words`;
     - the `dl` rows are `flex flex-wrap gap-x-2`, so a long value moves under its label instead of crushing it.
9. **Parent and child links are at least 24 px tall** (F2, WCAG 2.5.8). They were 17 px with 4 px gaps; `inline-block py-1` makes them 28 px.
10. **Parent and child place names look like links** (F4, fixed 2026-11-16 on the Principal's go-ahead).
    - **Before:** they had no underline and used the normal text colour, so they didn't look like links.
    - **Cause:**
      - `PlaceLabelText`'s root is `inline-flex`, an atomic inline box, so `underline` on the surrounding `<a>` never reaches the name;
      - its name `<span>` also hard-coded `text-neutral-900`.
    - **Fix:** `PlaceLabelText` has a `link` prop (default `false`). When it is set, the name, or the "no name" text, carries the pages' existing link style: `text-primary-700 underline underline-offset-2`, the same as the back link and the banner link. The note ("Source name (en)") stays plain.
    - **Who sets it:** only the parent and child links pass `link`. The page heading and the explorer cards (where the whole card is the link) stay plain, and a test guards that.
    - **Checked in Chrome:** all 16 names underlined, `rgb(29, 78, 216)`, contrast **6.7:1** on white (the minimum is 4.5:1), links still 28 px tall.
    - **Extending:** to use a place name as link text elsewhere, write `<PlaceLabelText :label="…" link />`. Never put link styling on the `<a>` alone.

## Testing
```bash
npx vitest run resources/js/Pages/ReferenceGeography
```

**What the tests cover:**
- the empty state;
- the list, with pinned links;
- the fallback note;
- Nepali texts;
- the banner;
- the profile (names, classifications, identifiers);
- parents;
- children by scheme;
- the back link;
- disputed facts and merged places;
- a place that doesn't exist, and one with no children;
- the CLDR release;
- **identical locale keys in en, de and np.**

**Mutants:** H (the fallback note never shown) and I (the empty state never shown), both killed.

**F3 (2026-11-16):** the test `keeps the back arrow decorative, so screen readers read only the words` failed on the unchanged page (RED: no `aria-hidden` arrow) and passes with the fix (11 of 11). Removing `aria-hidden` makes it fail again.

**F1 / F2 (2026-11-16):**
- **Vitest:** two tests pin the rules, because jsdom has no layout. Both were RED on the unchanged page, and the M1 spec now passes 13 of 13.
- **Layout proof in a real browser (Chrome):** a scratch-only preview served by Vite renders the real `Place.vue` and `Explorer.vue` with the real `app.css`. It uses synthetic data with deliberately long values; Inertia's `Link`/`Head` and the outer layout are stubbed. Each page was then measured inside a 375 px frame.

| Check at 375 px | Before | After |
|---|---|---|
| Page width | 667 px (sideways scrolling) | 357 px (none) |
| Elements past the screen edge | 8 | 0 |
| Smallest parent or child link | 17 px | 28 px |

The same results hold in en, de and np and on both pages, and at desktop width no value runs past its card.

**Why a preview and not the app:** the development database has no published geography (position 0), so its place pages can't be opened, and publishing data isn't frontend work. How to rebuild such a preview:
1. Create a folder outside the repository and symlink `node_modules` from the project into it.
2. Add a Vite config with `@tailwindcss/vite` and `@vitejs/plugin-vue`. Alias `@` to `resources/js`, and alias `@inertiajs/vue3` and `@/Layouts/PublicDigitLayout.vue` to stubs.
3. Add a CSS file that imports `resources/css/app.css` and declares `@source` for the page and component folders.
4. Add a `main.js` that mounts the page with synthetic props and `vue-i18n`.

**Backend:** `GeographyExplorerHttpTest` now also requires the pages to exist (Inertia's page check) and checks `knownAt.explorerUrl`.

**Full Vitest suite:** 6 files and 4 tests fail. They are Election tests and fail **identically without this step**, as shown by a run of the committed baseline (`vitest-full-summary.txt`).

Evidence: `docs/publicdigit/reference-geography/evidence/2026-11-15-pbdigit355-step2/`.

## Administrator notes (deployment)
No configuration is needed. After deploying:
1. **Rebuild the frontend assets** (`npm run build`).
2. **Refresh Laravel's caches:** `php artisan optimize`. The new routes are in `routes/reference-geography.php`.

Production shows the empty state until officially approved data is published through the accepted process (G-8 data, D-84's owner). **Never load test fixtures into production.**

## Accessibility and browser acceptance audit (2026-11-16)
**Scope:** the M1 pages only. **Not a full WCAG conformance claim.**

**Evidence classes:**
- **live app:** `127.0.0.1:8000`, explorer only, because the development database has no published geography;
- **preview:** the scratch Vite preview with synthetic data (real `Place.vue` / `Explorer.vue` and `app.css`; the outer layout and Inertia stubbed);
- **automated:** Vitest, design check, build.

| Area | Result | Evidence |
|---|---|---|
| Keyboard: reach, order, activation | All interactive elements are reachable in visual order (explorer: the banner link; place page: back link → banner → 2 parents → 14 children). Enter activates. No keyboard trap. | live app (explorer), preview (place) |
| Focus indicator | Visible on every M1 link (2 px solid outline) | live app, preview |
| Headings | Place page: `h1` → `h2` sections → `h3` per scheme | preview |
| Landmarks, title, `lang` | Content in `<main>`, labelled navigation, title "Referenzgeografie - Public Digit", `<html lang="de">`; every place name has `lang` (e.g. `ne`) | live app, preview |
| Link names | Descriptive: the name plus its source note, e.g. "Nepal Source name (en)". The back arrow is silent (F3). | preview |
| Contrast | No failures. Explorer: 7 elements, lowest 6.16:1. Place page: 70 elements, lowest 4.83:1 (AA: 4.5). | live app, preview |
| Responsive | 375 / 768 / 1280 px × en, de, np × both pages: no sideways scrolling, nothing past the edge, links 28 px, no untranslated keys | preview (Chrome) |
| Second engine | Firefox 157 headless at 375 and 1280 px: same layout, Nepali renders | preview |

**Not tested:**
- **Place pages with real published data** in the real application frame. This is blocked until geography is published.
- **A real screen-reader listening session.** Orca is installed, but this session can't hear or drive it, so the screen-reader review is semantic and automated only.
- **Safari.** Not available; Epiphany (WebKit) exists but wasn't automated.
- **Language switching in the live app.** It would change the user's stored preference; the three languages were checked in the preview.

**Findings outside M1 (reported, not fixed; they need a decision):**
| # | Finding | Where | Impact |
|---|---|---|---|
| K1 | After an Inertia page change, focus falls back to `<body>`, and nothing announces the new page (no live region). | app-wide Inertia setup | A keyboard user starts from the top again, and a screen-reader user isn't told the page changed. |
| S1 | The empty state's title is an `h3` directly under the page `h1` (a skipped level). | shared `EmptyState.vue` (10 pages) | Heading navigation shows a gap. Best practice, not a WCAG failure. |
| L1 | The logo in the header is also an `h1`, so pages have two `h1`s. | shared header | Heading navigation |
| L2 | The newsletter e-mail field has no accessible name (placeholder only). | shared footer | Screen readers announce an unnamed field (WCAG 4.1.2). |
| L3 | GitHub, Twitter and LinkedIn link to `#`. | shared footer | Dead links |
| L4 | No skip link. Landmarks exist, which satisfies WCAG 2.4.1, but keyboard users tab through the header on every page. | shared layout | Efficiency |
| L5 | One focus stop that shows nothing: a `div`, probably a scrollable container that Chrome makes focusable (source not confirmed). | shared layout | A lost focus position |

**How to re-run:**
1. `npx vitest run resources/js/Pages/ReferenceGeography`
2. Rebuild the preview as described under F1/F2 above.
3. In Chrome, record `focusin` events while pressing Tab.
4. Load the page in iframes of 375 / 768 / 1280 px and compare `scrollWidth` with `innerWidth`.
5. Firefox: `firefox --headless --screenshot --window-size=375,1700 <preview-url>`.

## Pitfalls
- `public/build` is **tracked in git**. A local `vite build` changes tracked files, so for verification build to another directory (`--outDir`).
- Don't add a fact in Vue (for example "type" or a guessed name). If a page needs something new, it belongs in the published contract (guide 35).
- Don't run `pkill -f <pattern>` in the same shell command as other work: it can match and kill that very command.
- Vitest run from the repository root also collects tests in nested worktrees under `.claude/worktrees/`. Use `--exclude '.claude/**'` to measure this codebase only.

## Traceability
PBDIGIT-355 step 2 · guides 34 and 35 · UI guidelines (MUST: semantic tokens, design check) · D-87, D-231, D-232 (names and languages).
