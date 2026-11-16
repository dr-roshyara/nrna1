# 01. The frontend architecture baseline in practice

**Status:** the baseline is **ACCEPTED** (Principal, 2026-11-16; `docs/publicdigit/architecture/publicdigit-frontend-architecture-baseline.md`). This guide is the how-to, and it is never ahead of what's implemented.

## Purpose
How to add or change a screen so that it fits the shared shell, the design system and the language rules, and stays a pure presentation of what the backend decides.

## Where things go (no folder reorganisation, ADR-002)
| Concern | Folder |
|---|---|
| Inertia page (entry point) | `resources/js/Pages/<Context>/` |
| Context components | `resources/js/Components/<Context>/` |
| Texts in en, de, np | `resources/js/locales/pages/<context>/` (registered in `resources/js/i18n.js`) |
| Page-data contract | `resources/js/types/<context>.ts` |
| Page frame | `Layouts/PublicDigitLayout.vue`, the target shell |
| Base components | `resources/js/Components/` (`Card`, `EmptyState`, …) |

**Copy the M1 module.** `Pages/ReferenceGeography/{Explorer,Place}.vue`, `Components/ReferenceGeography/*`, `types/referenceGeography.ts` and `ReferenceGeography.spec.js` show every rule in use.

## Building a screen, step by step
1. **The contract first.**
   - Read the backend context's accepted read model and the Inertia props its controller sends.
   - Mirror it in `types/<context>.ts`.
   - **Never add a field the backend doesn't send.** If you need one, record a backend dependency.
2. **RED.** Write `<Page>.spec.js` next to the page. Mount it with synthetic props, `createI18n` with all three languages, and stubbed Inertia `Link`/`Head`, as in `ReferenceGeography.spec.js`. Run it and watch it fail.
3. **GREEN.** Build the page with base components inside `PublicDigitLayout`. Keep the page presentational: grouping or sorting for display is fine, deciding is not.
4. **Texts.**
   - Add the keys to `en`, `de` and `np`, and register the folder in `i18n.js`.
   - Add a test that the three key sets are identical.
5. **Accessibility checklist:**
   - one `h1` (yours);
   - icons and emoji with `aria-hidden="true"`;
   - every control named;
   - targets at least 24 px;
   - foreign names with `lang`.
6. **Checks:**
   - `npx vitest run resources/js/Pages/<Context>`;
   - `npm run design-check` (≤ 91);
   - `npx vite build --outDir <scratch>` (`public/build` is tracked in git);
   - a browser check at 375 / 768 / 1280 px. Without real data, use a scratch preview with synthetic props, as guide 36 describes.
7. **Finish:**
   - a developer guide in the context's area;
   - a backlog update;
   - a commit with explicit paths.

## Rules you will hit most
- **Don't use `v-html`** for anything that comes from the server or a user (rule S-1). The header's old breadcrumb JSON-LD is the warning example (assessment H1).
- **Don't decide business questions in Vue.** If a screen needs "may this person …?", the backend answers it in the props.
- **Writes on Inertia pages** go through `router.post` / `useForm`, never `fetch`.
- **Don't import another context's components.** Shared needs go to `Components/` (base) after checking for reuse (ADR-001).

## Implemented so far (PBDIGIT-361)
### Step 1a: H1, no client-side JSON-LD in the header (2026-11-16)
- **What changed:** `PublicDigitHeader.vue` no longer builds a `BreadcrumbList` JSON-LD string. It used to `JSON.stringify` it and insert it with `v-html`. The server builds that schema already (`SeoService::buildBreadcrumbSchema`). Breadcrumb labels reach the page only through `{{ item.label }}`, which Vue escapes.
- **Why:** `JSON.stringify` leaves a closing script tag intact. A label such as `Org </script><img src=x onerror=…>` produced a real `<img onerror>` inside the header: the RED test proved it in the component itself.
- **Test:** `PublicDigitHeader.spec.js`, block "PublicDigitHeader breadcrumbs": `renders a hostile label as plain text: no injected element, no client-side JSON-LD (H1)`.
- **Checked as well:**
  - the unused `Components/Header/ElectionHeader.vue` (same old code) is imported only by `.vue.txt` snapshots and is **not in the production build**;
  - the other JSON-LD writers (`MetaTags.vue`, `Guide.vue`, `VotingSecurity.vue`: `textContent`; `EventSchema.vue`: `innerHTML` on a `<script>` element) keep hostile text as text, which a test showed.
- **Not frontend:** the server's own JSON-LD (`meta-info.blade.php`) lacks `JSON_HEX_TAG`. That's B1, handed to Session A.
- **Pitfall found on the way:** a comment containing the literal closing script tag inside `<script setup>` ends the block early, and the component then fails to compile. Don't write that tag in `.vue` scripts, not even in comments.

### Step 1b: H2, the server's breadcrumb trail (2026-11-16, Principal: option B)
- **What changed:**
  - **The property:** `PublicDigitHeader`'s `breadcrumbs` prop now defaults to `null`. Before, it defaulted to `[]`, which is truthy, so `page.props.breadcrumbs` was never reached.
  - **One source of truth:** the page's own trail if it passes one, otherwise the server's (`HandleInertiaRequests` → `BreadcrumbHelper`).
  - **Display rules:**
    - the trail is shown only with **at least two items**, because most routes send just the site title "Public Digit";
    - an item **with a URL is a link**, one **without a URL is text**;
    - only a URL-less **last** item gets `aria-current="page"`.
- **How a page uses it:**
  - **Server trail:** pass nothing.
  - **No trail:** `:breadcrumbs="[]"`.
  - **Its own trail:** `:breadcrumbs="[{ label, url }, …]"` with `url: null` for plain labels and the current page.
- **What users see:**
  - organisation pages show "Public Digit › Organisations › *name*", all links;
  - election pages likewise;
  - most other pages show no trail;
  - tutorial pages are unchanged, except that "Help & Guides" without a URL is now plain text, not a dead link.
- **Security:** the labels are text only (H1). The test uses an organisation name containing a closing script tag and an `<img onerror>`.
- **Tests:** four more in the "PublicDigitHeader breadcrumbs" block: the server trail, a single item hidden, an explicit `[]` switching it off, plain labels and `aria-current`. Weakening the two-item rule to one (a deliberate mutant) is caught.
- **Not yet checked in a browser:** the Chrome extension was disconnected. A live check of `/organisations` (expect the trail) and `/geography` (expect none) is still open.

## Testing
```bash
npx vitest run resources/js/Pages/<Context>
npx vitest run --exclude '.claude/**' --exclude '**/node_modules/**'   # whole suite; baseline: 4 Election failures
npm run design-check
```

## Pitfalls
- **Running Vitest from the repository root also collects nested worktrees** under `.claude/worktrees/`, so exclude them.
- **Tailwind 4 reads colours from `@theme` in `resources/css/app.css`.** Older guideline text still names `tailwind.config.js` (assessment A6).
- **Four shells exist** (`PublicDigitLayout`, `ElectionLayout`, `NrnaLayout`, `AppLayout`). New screens use `PublicDigitLayout`; move an old page only when you're changing it anyway.

## Traceability
Baseline (PROPOSED) · assessment 2026-11-16 · ADR-001/002/003 · guide 36 · PBDIGIT-361.
