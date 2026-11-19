# PBDIGIT-380 visual and keyboard verification (2026-11-19)

**What:** the real `resources/js/Pages/Elections/Voters/Index.vue` and `resources/js/Components/Dropdown.vue` with the project's `app.css`. Only Inertia (`router`, `usePage`) and the outer `PublicDigitLayout` are stubbed. **All data is synthetic** (4 voters, `example.test` addresses). No database, no backend, no real person.

**Why a preview:** the screen needs an election in `voting_active` with an authenticated election officer. Creating that in the development database is not frontend work.

## Files

| File | Content |
|---|---|
| `w{375,768,1280}-closed.png` | filter bar, Dropdown closed (Chrome headless) |
| `w{375,768,1280}-open.png` | Dropdown opened **from the keyboard** (Enter) |
| `w1280-preselected-not-voted.png` | server filter `voted=not_voted` preselected |
| `firefox-375.png` | second engine (Firefox headless), preselected `not_voted` |
| `report.json` | measurements per width (see below) |
| `cdp-driver.mjs` | the Chrome DevTools-protocol driver: viewport, keyboard, measurements |
| `harness-main.js`, `harness-vite.config.mjs` | the preview's entry and config (paths replaced by `<REPO>` / `<HARNESS>`) |

## Results (final run, after the fixes below)

| Check | 375 | 768 | 1280 |
|---|---|---|---|
| sideways scroll (`scrollWidth` = `innerWidth`) | none | none | none |
| trigger inside the filter bar | yes | yes | yes |
| trigger height vs neighbouring selects | 39 / 40 px | 39 / 40 | 39 / 40 |
| accessible name | "Filter by voted: All" | same | same |
| keyboard: Enter opens, focus moves into the listbox | yes | yes | yes |
| keyboard: ↓ ↓ Enter chooses "Voted", reloads with `voted=voted`, list closes | yes | yes | yes |
| open list inside the viewport | yes (x 16, w 144) | yes | yes |
| console errors | none | none | none |

Server preselection (`?voted=not_voted`) shows "Not voted" in Chrome and Firefox.

## Defects found by this verification and fixed test-first (in PBDIGIT-380)
1. **Keyboard selection was impossible.**
   - The listbox `div` could not take focus (no `tabindex`), so `focus()` did nothing.
   - `aria-activedescendant` named option ids that did not exist.
   - **Observed in Chrome:** after ↓ the focus stayed on the trigger; Enter only closed the list.
   - **Fix:** `tabindex="-1"` on the listbox; `id` on each option.
   - **Tests:** `Dropdown.spec.js`, two keyboard tests (RED 2 → GREEN).
2. **`size` prop declared but never applied.** `size="sm"` rendered at the default size: 46 px tall beside 40 px selects, with larger type.
   - **Fix:** `dropdown-trigger--sm` / `--lg` classes.
   - **Test:** size spec (RED → GREEN).

Both defects date from the component's creation (`1219e6413`, 2026-05-30). PBDIGIT-380 is the component's first live use, so without these fixes PBDIGIT-380 would have made the filter **worse for keyboard users** than the native `<select>` it replaced.

## Not covered
- the real application frame (live login, real data);
- a screen-reader listening session;
- Safari.
