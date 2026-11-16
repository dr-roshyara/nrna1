# PBDIGIT-366: The participants pagination rendered server labels as HTML (F1-2)

**Status:** **DONE (2026-11-16)**: implemented and verified. Acceptance is the Principal's. · **Context:** frontend (legacy membership page) · **Kind:** security (baseline rule S-1) · **Session:** B · **Plan:** `docs/plans/20261116-1012-frontend-membership-geography-plan.md`, F1-2

## Finding (proven)
- **Where:** `resources/js/Pages/Organisations/Membership/Participants/Index.vue` rendered each pagination label with `v-html="link.label"`.
- **Why it was used:** Laravel's paginator sends `&laquo; Previous` / `Next &raquo;` (`resources/lang/en/pagination.php`; `LengthAwarePaginator::linkCollection`).
- **The risk:** any HTML in a label became live DOM.
- **RED proof:** a label `<img src=x onerror=…>` created an `<img>` element in the page.
- **Second defect:** there is no de/np `pagination.php`, so German and Nepali users saw the English "&laquo; Previous".

## Resolution
- The pagination is a `<nav data-pagination aria-label="…">`.
- **First and last links are mapped by position** (Laravel always sends previous first and next last) to the page's own words: `pagination_previous` / `pagination_next` / `pagination_label` in `locales/pages/Organisations/Membership/Participants/Index/{en,de,np}.json`. The `«` `»` are `aria-hidden`.
- All other labels (numbers, `...`) are text interpolation.
- The current page has `aria-current="page"`.
- Keys are by index (`...` can repeat).
- **No entity decoding and no other HTML path.** URLs, the active style and the disabled style are unchanged.

## Verification
- **Spec** `Participants/Index.spec.js`: 6 tests; RED 6/6, GREEN 6/6.
  - **Hostile label:** no `<img>`, the text is shown literally, no handler runs.
  - **Previous/next** in en/de/np with no raw entities.
  - **Numbers, gap, href, aria-current.**
  - **Labelled `<nav>`.**
  - **No `v-html`/`innerHTML` in the page.**
- **Deliberate bug** ("next" not mapped): caught by 3 tests, then reverted.
- **Full suite:** 358 pass / 4 fail / 3 skipped. The 4 failures are the known baseline in 6 Election files, so there are no new failures.
- **Other checks:** design check 91 (baseline 91); build succeeds.
- **Headless Firefox, synthetic preview** (11 links): 768 px (de) and 1280 px (np) are correct.

## Found, not changed (scope: F1-2 only)
1. **At 375 px the pagination row is wider than the screen** (11 links, `flex` without wrap). This existed before: same classes, and the old labels were longer. Recommendation: `flex-wrap` on the `<nav>`, as a separate change.
2. **The same `v-html="link.label"` pattern in 3 more pages:** `Pages/Admin/Elections/All.vue:133`, `Pages/Elections/Voters/Index.vue:399,401`, `Pages/Contributions/Index.vue:108,111`. The project has no shared pagination component. **Recommendation (Principal decision):** one shared, safe `Components/Pagination.vue` (this mapping plus `flex-wrap`), used by all four pages.
3. **Other `v-html`:**
   - icons: `Components/Input.vue:19,91`, `Pages/Organisations/Settings/Index.vue:26`;
   - static content: `Pages/Articles/*`, `PrivacyPolicy`, `TermsOfService`, `Election/Show`, `Components/Discussion/Openions.vue`.

   They need an audit of where their HTML comes from.
4. **The same page, unrelated to pagination:**
   - its type tabs filter only the current page of results in the browser;
   - removal uses a blocking `confirm()`;
   - raw `emerald`/`violet` colours;
   - `ElectionLayout`.

## Traceability
Frontend baseline S-1 · PBDIGIT-365 plan F1-2 · guide `developer_guide/frontend/03_rendering_server_labels_safely.md`.
