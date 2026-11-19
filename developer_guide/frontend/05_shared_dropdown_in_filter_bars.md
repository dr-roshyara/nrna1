# 05. Using the shared `Dropdown` in filter bars (PBDIGIT-380)

**Purpose:** replace a raw `<select>` in a filter bar with the design-system `Dropdown` without losing its accessible name or its behaviour.

**Where it fits:** the frontend design system (`resources/js/Components/`, exported from `Components/index.js`). The rule comes from `.claude/UI_GUIDELINES.md`: canonical components, no raw `<select>`. It is guarded by `scripts/component-audit.sh --strict` (pre-push gate 3), whose raw-tag baselines may only fall.

## Key files

| File | Role |
|---|---|
| `resources/js/Components/Dropdown.vue` | the listbox select (keyboard, search, clear); **new prop `ariaLabel`** |
| `resources/js/Components/Dropdown.spec.js` | the accessible-name contract |
| `resources/js/Pages/Elections/Voters/Index.vue` | first use: the "Voted" filter |
| `tests/Frontend/VoterManagementVotedFilter.spec.js` | the page's filter behaviour (PBDIGIT-253 + PBDIGIT-380) |

## How it works
`Dropdown` takes `v-model` and `items` (`{ value, label, disabled? }`). It emits `update:modelValue` and **then** `change`, so a `@change` handler already sees the new `v-model` value.

Its accessible name is computed as follows:
- the visible `label`, if given: a `<label>` is rendered, and the listbox uses `aria-labelledby`;
- otherwise **`ariaLabel`**: no visible label; the trigger gets `aria-label="<ariaLabel>: <current choice>"` (or `Select <ariaLabel>`), and the listbox gets `aria-label="<ariaLabel>"`.

```vue
<Dropdown
  v-model="votedFilter"
  :items="votedFilterItems"
  aria-label="Filter by voted"
  size="sm"
  data-testid="voted-filter"
  class="filter-dropdown"
  @change="applyFilters"
/>
```
**Keyboard (fixed 2026-11-19):**
- ↓ / ↑ on the trigger, or Enter or Space (a button click), opens the list and **moves focus into the listbox** (`tabindex="-1"`).
- ↓ / ↑ move the active option. It is announced through `aria-activedescendant`, which points at the option's `id` (`<listboxId>-option-<index>`).
- Enter or Space chooses; Escape closes. **Focus returns to the trigger.**
- Any change to these handlers must keep the two keyboard tests in `Dropdown.spec.js` green.

**Size (fixed 2026-11-19):** `size="sm" | "md" | "lg"` sets `dropdown-trigger--sm` / `--lg` (md is the base rule). Use `sm` in compact filter bars beside native selects: 39 px against their 40 px.

```js
const votedFilterItems = [
  { value: '', label: 'All' },
  { value: 'voted', label: 'Voted' },
  { value: 'not_voted', label: 'Not voted' },
]
```
- `data-testid` and `class` fall through to the wrapper `div`, because the component has a single root.
- An empty-string value (`''` = "All") is a normal option; it is selected when `v-model` is `''`.

## How to replace another raw `<select>`
1. **RED:** change the page's spec to find the component (`findAllComponents(Dropdown)`). Then open it (`button.dropdown-trigger` → click) and click the `[role="option"]` with the wanted text. Assert the request or emitted value as before.
2. Replace the markup; move the `<option>` list into an `items` array. Keep the old `aria-label` as `aria-label` on the `Dropdown`, or give it a visible `label`.
3. Keep `@change` if the page reloads on change (as `router.get` filters do).
4. **GREEN**, then check that the change is really tested: remove `@change` and the reload test must fail.
5. Run `bash scripts/component-audit.sh --strict`: the raw `<select>` count must fall. **Lower the baseline in `scripts/ui-components.json` only with approval.**

## Testing
- `npx vitest run --cache=false resources/js/Components/Dropdown.spec.js tests/Frontend/VoterManagementVotedFilter.spec.js` → 11 tests (6 component, 5 page).
- **Visual and keyboard check** (recipe in `docs/publicdigit/frontend/evidence/2026-11-19-pbdigit380/README.md`):
  1. Build a Vite preview **outside the repository**, with `node_modules` symlinked from the project and the real page and `app.css`. Stub only `@inertiajs/vue3` and the outer layout. Provide `$page` and `route` as globals.
  2. Drive Chrome headless with `cdp-driver.mjs`: viewport 375 / 768 / 1280, keyboard events (Enter needs `text: '\r'` to act as a real key), `scrollWidth` against `innerWidth`.
  3. **Keep the browser profile outside the Vite root**, or the watcher reloads the page on every profile write.
  4. Use Firefox headless (`--screenshot`) as the second engine.
- The full suite, `npm run quality:ratchet`, `npm run design-check` and `bash scripts/component-audit.sh --strict`, as in `01_frontend_architecture_baseline.md`.

## Pitfalls
- **Do not assert `element.value` on a `Dropdown`** (it is not a form control). Assert `props('modelValue')` or the trigger text.
- **The listbox only exists while open:** click the trigger first, and use `attachTo: document.body` if focus matters.
- **Width:** the trigger is `width: 100%` of its wrapper. Inside a flex filter bar, give the wrapper a `min-width` (here `.filter-dropdown { min-width: 9rem }`).
- **The pre-push audit is flaky** until PBDIGIT-381 is fixed. An exit 141 is SIGPIPE, not a regression; re-run it.
- **A design-system component is not automatically accessible.** `Dropdown` existed for six months with no working keyboard selection, because nothing used it. Before the first live use of any shared component, test it with the keyboard in a real browser.
- **Don't run `pkill -f <pattern>`** in the same shell command as the driver: it can match and kill that very shell.

**Traceability:** PBDIGIT-380 · PBDIGIT-253 · `.claude/UI_GUIDELINES.md` · plan `docs/publicdigit/frontend/frontend-readiness-and-safe-work-plan.md`.
