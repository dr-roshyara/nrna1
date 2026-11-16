# PublicDigit frontend architecture assessment (2026-11-16)

**Status:** ASSESSMENT, prepared for the Principal's review. **It decides nothing.** The target it recommends is `docs/publicdigit/architecture/publicdigit-frontend-architecture-baseline.md` (PROPOSED).
**Author:** Session B (frontend only), on the Principal's directive of 2026-11-16.
**Scope:** the Vue 3 / Inertia 2 / Tailwind 4 frontend in `resources/js`, `resources/css` and the Blade shell `resources/views/app.blade.php`. Backend contexts are read only to trace data paths.
**Code state:** `election-flow-updated` @ `53a0b7762`.

## 0. Summary for the Principal (business language)
- **The frontend works, but it grew in four separate shells.** There are four page frames (layouts), each with its own header, plus backup copies committed next to them. Every shared fix therefore has to be made up to four times, and some copies have already drifted apart.
- **M1 (Geography) is a good model** for how new screens should be built. It shows only what the backend publishes, keeps texts in three languages, works on phones, and is tested.
- **One security flaw was confirmed in the shared header (H1).** The way it embeds breadcrumb data for search engines lets a page name containing `</script>` inject HTML that runs script. Today only fixed tutorial texts reach it, because of a second bug (H2) that hides the server's breadcrumbs. **Fixing H2 first would expose organisation names to this flaw, so H1 must be fixed first.**
- **The same weakness exists once on the server side** (the SEO data in `meta-info.blade.php`). It isn't fed with organisation names today; it's a backend item and is reported, not fixed here.
- **Accessibility is good inside M1 but weaker in the shared frame:** focus and announcements after page changes, the page language after switching, duplicate headings, and unlabelled or decorative elements read aloud.
- **For the four domains:**
  - **Geography** has its first screens.
  - **Membership** and **Newsletter** have older screens built on the legacy model; their new backend contracts aren't ready for a frontend yet.
  - **Forum (Deliberation)** is at discovery stage only.

  A shared frontend baseline now prevents four inconsistent frontends later.

## 1. How this was verified
| Evidence | Used for |
|---|---|
| Reading the code: `PublicDigitHeader.vue`, the layouts, `app.js`, `i18n.js`, the design tokens, `HandleInertiaRequests`, `BreadcrumbHelper`, `SeoService`, `InjectPageMeta`, `meta-info.blade.php` | data paths and patterns |
| Inventory commands over `resources/js` (counts below) | structure |
| **A proof in a scratch folder outside the repository:** the header's breadcrumb serialisation (lines 423–440, copied exactly) written into jsdom's `innerHTML` with a hostile label | H1 |
| Chrome (Claude in Chrome) on the live app at desktop and 375 px, plus the M1 audit in guide 36 | header behaviour, accessibility |
| Existing tests: header 12/12, M1 15/15; full suite 299 pass / 4 fail (existing Election baseline) / 3 skipped | regression baseline |

**Not verified:** a real screen-reader listening session; Safari; real published geography (none exists yet); H11 at runtime (no org-less test user).

## 2. Current state
| Area | Fact |
|---|---|
| Bootstrap | `app.js` (135 lines): `createInertiaApp` with `import.meta.glob('./Pages/**/*.vue')`, Pinia, ZiggyVue, vue-i18n, a title template "… - Public Digit", Inertia 2 progress, client geo-detection of the language. |
| Pages | 235 Vue pages under `Pages/`. The largest groups are `Organisations` 54, `Vote` 32, `Election` 22 and `Auth` 10. `ReferenceGeography` has 2. |
| Shells | `PublicDigitLayout` (61 pages), `ElectionLayout` (44), `NrnaLayout` (30), `AppLayout` (22), `AdminLayout` (3), plus `Profile`/`Social`/`Timeline` layouts. Headers: `PublicDigitHeader`, `ElectionHeader` (**imported nowhere**), `NrnaHeader`, Jetstream navigation. `PublicDigitFooter` exists **twice** (`Components/Header/` and `Components/Jetstream/`). |
| Leftovers | **15 committed backup or copy files** in `resources/js` (`*.backup`, `*_backup`, `* copy.vue`, `*.bak`). **3 versions** of `geographyStore` (only v1 is imported) for the legacy geography model. |
| DDD folders (ADR-002) | `Domain/Election` only; no `Application/` folder yet. |
| Composables | 12, including near-duplicates `useOrganisationCreation` / `useOrganizationCreation`. |
| HTTP | Inertia `router.post` in 40 files and `useForm` in 36; `fetch(` in 25 files, which project rules allow only for standalone JSON APIs (not audited file by file); no axios. |
| Localisation | `i18n.js` (443 lines) **imports all 55 page translation folders by hand, eagerly**. Language state lives in four places: `localStorage.preferred_locale`, a `locale` cookie, the server (`SetLocale`, `page.props.locale`) and vue-i18n. |
| Design system | Tailwind 4 `@theme` in `resources/css/app.css` (34 colour tokens) plus `tokens.css` and `design-tokens/tokens.json`. `UI_GUIDELINES.md` (965 lines) names `tokens.json` and `tailwind.config.js` as sources of truth, **but `app.css` doesn't load `tailwind.config.js`** (Tailwind 4 CSS-first), so the guideline text has drifted. `npm run design-check` baseline: 91 violations; `design-system.exceptions.json` exists. |
| Tests | Vitest, 30 files across `tests/Frontend` (20), `tests/js`, `resources/js/__tests__` and co-located specs (M1, header). 4 existing Election failures. |
| Governance scripts | `check-domain-purity.sh`, `structure-check.sh`, `design-check.sh` (ADR-002: advisory). |

**Existing accepted frontend decisions (consumed, not replaced):**
- **ADR-001, "Reuse before create":** discover and reuse before adding any asset.
- **ADR-002, "Incremental frontend DDD":**
  - no big-bang rewrite and **no folder reorganisation**;
  - new logic in `Application/<Context>/`, domain concepts in `Domain/`;
  - pages refactored only when they're already being changed.
- **ADR-003, "Shell visual identity":** the deep-blue platform shell (`primary-800/900/950`); content pages neutral.

## 3. Strengths
1. **A working Inertia setup:** one page resolver, a title template, progress, and server-shared props.
2. **Semantic design tokens** with an executable `design-check`, an exceptions register, and documented MUST/SHOULD/MAY rules.
3. **The M1 pattern is a clean reference module** (guide 36):
   - presentation-only pages; a typed page-data contract (`types/referenceGeography.ts`);
   - per-context translations with a key-completeness test;
   - a reusable `PlaceLabelText`; co-located specs; a11y-checked.
4. **The header's member navigation** derives the organisation from the URL only (D-75); mobile menu with Escape, close on navigation and 44 px targets; 12 tests.
5. **Accepted frontend ADRs** that already set a sensible, incremental direction.

## 4. Findings
**Classes:**
- **D** = defect in the current code;
- **A** = architectural weakness;
- **F** = future design requirement;
- **P** = product decision;
- **B** = backend dependency.

**Verification status:**
- **Confirmed** = proven in code or a run;
- **Risk** = a real weakness with no live path today;
- **Needs evidence** = not settled yet.

### 4.1 Header findings H1–H13 (re-verified)
| # | Finding | Status | Class | Evidence |
|---|---|---|---|---|
| **H1** | The breadcrumb JSON-LD is built with `JSON.stringify` and inserted with `v-html` (`PublicDigitHeader.vue:237, 423–440`). `JSON.stringify` leaves `</script>` intact. | **Confirmed defect; latent** | D, security | **Scratch proof:** the label `Org </script><img src=x onerror=window.__pwned=1>` produced a real `<img>` element with a live `onerror` handler. **No user data reaches it today:** the only caller passing breadcrumbs (`TutorialHub`) uses fixed translated strings, and H2 blocks server breadcrumbs. The **server breadcrumbs include `$organisation->name`** (`BreadcrumbHelper.php:70`), so once H2 is fixed this becomes **stored XSS**. The same code is in the unused `ElectionHeader.vue` and in `ElectionLayout_backup.backup.vue`. |
| **H2** | `props.breadcrumbs \|\| page.props.breadcrumbs`: the property defaults to `[]`, which is truthy, so the server's breadcrumbs are never used. | **Confirmed defect** | D | `PublicDigitHeader.vue:420`; `ElectionHeader.vue:291` has the same logic. |
| **H3** | Switching language changes vue-i18n, `localStorage` and a cookie, but **not `<html lang>`**. Blade sets `lang` only on full page loads. | **Confirmed defect** | D, a11y (WCAG 3.1.1) | Nothing in `resources/js` writes `documentElement.lang`; `switchLanguage()` (lines 457–463). |
| **H4** | The brand name is an `h1`, so every page has two `h1`s. | **Confirmed** | D, a11y | Line 22; the live app lists "H1: PUBLIC DIGIT" and the page `h1`. **= L1.** |
| **H5** | The logo's alt text "PUBLIC DIGIT Logo" sits next to the visible "PUBLIC DIGIT". | **Confirmed** | D, a11y | Line 15. The logo is decorative here and should have `alt=""`. |
| **H6** | The mobile menu's emoji are announced by screen readers. | **Confirmed** | D, a11y | Live app: 0 `aria-hidden` elements in the open menu. |
| **H7** | "Architecture" shows in English on German pages; hard-coded English: the reset button label and title, "🔑 Platform Admin", "Breadcrumb", the logout error, `alt`. | **Confirmed** | D, l10n | Live app (de): "Architecture". The code falls back to `$t('…', 'Architecture')`. |
| **H8** | The language options are "DE / EN / NP" with no language names or `lang`. | **Confirmed** | D, a11y | Live app: the options have no `lang`. |
| **H9** | A failed logout shows a blocking English `alert()`. | **Confirmed** | D, UX | Line 495. |
| **H10** | The reset button writes `console.log` debug lines. | **Confirmed** | D, hygiene | Lines 471–472. |
| **H11** | The "Demo result" and "Try demo" links build their address from `$page.props.user.organisation?.slug`. That contradicts the header's own D-75 rule, and Ziggy 2.6.1 throws when a required parameter is missing. | **Needs evidence** (the crash for users without an organisation isn't reproduced) | D or P | Lines 172–173, 202, 293, 313. The demo destination for users without an organisation is a **product decision**. |
| **H12** | "Platform Admin" uses `purple-*`, not semantic tokens. | **Confirmed** | D, design system | Line 194. |
| **H13** | `aria-controls` points to a menu that only exists while open (`v-if`). | **Confirmed, low** | D, a11y | Lines 120, 241. |

### 4.2 Application-wide and shared-frame findings
| # | Finding | Status | Class | Notes |
|---|---|---|---|---|
| **K1** | After an Inertia visit, focus falls to `<body>` and nothing announces the new page. | **Confirmed** (live app, guide 36) | A, a11y | One shell-level solution: on `router.on('navigate')`, move focus to the page's `h1` or `<main>` and announce the title through a polite live region. |
| **S1** | `EmptyState` hard-codes `h3`, used by 10 pages. | **Confirmed** | A, a11y (best practice) | An optional heading-level property, defaulting to 3, keeps every existing caller working. |
| L1 | Two `h1`s | **= H4** | n/a | Merged into H4. |
| L2 | The footer's newsletter field has no accessible name. | **Confirmed** | D, a11y (4.1.2) | `PublicDigitFooter` |
| L3 | The social links point to `#`. | **Confirmed** | D, P | Real addresses or removal is a product decision. |
| L4 | No skip link. | **Confirmed** | A, a11y | The landmarks exist, so WCAG 2.4.1 is met, but a skip link belongs in the shell. |
| L5 | An invisible focus stop. | **Needs evidence** | D? | Probably a scrollable container that Chrome makes focusable; the source isn't identified. |

### 4.3 Architectural findings (new)
| # | Finding | Class | Impact |
|---|---|---|---|
| **A1** | **Four parallel shells and headers**, with a duplicated footer and an unused `ElectionHeader` carrying the H1 flaw. | A | Every shell fix (H1, H3, K1, L4) has to be made several times, and the copies drift. |
| **A2** | 15 committed backup or copy files; 2 unused `geographyStore` versions; duplicate composables (`Organisation`/`Organization`). | A, hygiene | Searches and reviews find the wrong file, as this review did with the `ElectionHeader` H1 copy. |
| **A3** | **Language state in four places**, and the header prefers `localStorage` over the server. | A | The page language and the server's language can disagree. Together with H3 this leaves mixed-language screens and a wrong `lang`. |
| **A4** | `i18n.js` hand-imports every page translation, eagerly. | A | Every page loads every context's texts, and a forgotten import fails quietly (H7). No app-wide check that keys are complete; only M1 has one. |
| **A5** | `fetch(` in 25 files. | F (audit) | The project rule allows it for standalone JSON APIs only. Each file needs checking before new domains copy the pattern. |
| **A6** | The guidelines name `tailwind.config.js`/`tokens.json` as sources of truth, while Tailwind 4 actually reads `@theme` in `app.css`. | A, documentation | New colours could be added in the wrong place. |
| **A7** | Tests are spread over four locations, with no architecture test for import boundaries between frontend contexts. | F | Domain modules can start depending on each other unnoticed. |
| **B1** | **Server SEO data** (`meta-info.blade.php:91`) is printed with `{!! json_encode(…) !!}` **without `JSON_HEX_TAG`**. It's fed today by Vereinswahlen and **article** metadata (`InjectPageMeta`). `SeoService` can also take breadcrumbs (with organisation names) and elections. | **B (backend dependency, security)** | It's the same `</script>` breakout, rendered by the server. **Not exposed to organisation names today.** It needs the backend owner: `JSON_HEX_TAG \| JSON_HEX_AMP` (or an equivalent safe encoder), and a check of where article metadata comes from. |

## 5. The four domains (frontend readiness)
| Domain | Frontend today | Backend contract for a new frontend | Consequence |
|---|---|---|---|
| **Reference Geography** | M1 explorer and place pages (guide 36), the reference module | Published read contract (G-5a), accepted | Continue: M1 acceptance; real-data re-check; next screens only from accepted contracts. |
| **Membership** | 27 older pages under `Pages/Organisations/Membership` on the **legacy** model | The new Membership context (S2 lifecycle, Session A) has **no published read model for a self-view yet** (PBDIGIT-339). Organisation selection (M2) needs Identity I-4, which isn't authorised. | **Wait.** Don't extend the legacy pages into the new model. Build the self-view when its read contract is accepted. |
| **Membership Forum (Deliberation)** | none | Discovery brief only (`2026-11-13-deliberation-discovery-brief.md`); no tactical design | **No frontend** until the tactical design is accepted. |
| **Newsletter** | 6 older pages (`Organisations/Membership/Newsletter/*`, `Newsletter/Unsubscribed`, a guide) on the **legacy** model | M-TDD-01 rev 4 (D-210) covers release-1 integration; D-213 defines the audience. The frontend-facing contracts aren't built yet. | **Wait.** The new newsletter screens follow the accepted contracts. Consent and audience are decided by the backend, never computed in Vue. |

**What the frontend must never decide**, in all four domains: membership legitimacy, governance authority, voter eligibility, election outcomes, official geography identity, membership rights, newsletter consent. Vue shows the backend's decisions and states.

## 6. Recommended target (summary)
The full text is the PROPOSED baseline document.
- **Keep the folder structure (ADR-002).**
- **Build each domain module like M1:**
  - `Pages/<Context>/`, `Components/<Context>/`;
  - `locales/pages/<context>/`, `types/<context>.ts`;
  - `Application/<Context>/` only for real frontend coordination;
  - co-located specs.
- **One target shell:** `PublicDigitLayout` + `PublicDigitHeader` + `PublicDigitFooter`. It owns the skip link, navigation, safe breadcrumbs, title, `lang` sync, navigation focus and announcement (K1), and flash messages. The other shells move to it page by page, when touched (ADR-002 Boy Scout rule).
- **Security rule:** no `v-html` with server or user data. Remove the client-side JSON-LD, because the server already builds the breadcrumb schema.
- **Accessibility rules:**
  - one `h1` per page (the page's own);
  - heading levels set by the caller;
  - decorative icons hidden from screen readers;
  - visible focus;
  - targets of at least 24 px (44 px in mobile menus);
  - every control labelled.
- **Localisation:** the server's `page.props.locale` as the single source of truth (decision L-1), `lang` kept in sync, and a key-completeness test for every context.

## 7. Prioritised roadmap (each step only after the Principal's approval; test-first; one commit per step)
| # | Step | Findings | Size |
|---|---|---|---|
| 1 | **Security:** remove the client JSON-LD (or serialise it safely); fix breadcrumb selection; render breadcrumbs as text only. Same treatment for the unused `ElectionHeader`, or delete it (see 7). | H1, then H2 | S |
| 1b | **Backend (not Session B):** `JSON_HEX_TAG` in `meta-info.blade.php`; check where article metadata comes from. | B1 | S, backend |
| 2 | **Shell accessibility core:** navigation focus and announcement; `lang` sync on switch; skip link. | K1, H3, L4 | M |
| 3 | **Header semantics:** one `h1`; decorative logo; silent emoji; language names with `lang`; `aria-controls` with `v-show`. | H4, H5, H6, H8, H13 | S |
| 4 | **Shared components:** `EmptyState` heading level; footer field label. | S1, L2 | S |
| 5 | **Localisation and hygiene:** missing keys; no `alert`/`console.log`; semantic token for Platform Admin. | H7, H9, H10, H12 | S |
| 6 | **Demo links for users without an organisation,** after the product decision. | H11 (P) | S |
| 7 | **Cleanup:** remove the 15 backup files, the 2 unused stores and the unused `ElectionHeader`; one footer. | A1, A2 | S |
| 8 | **Baseline guards:** a key-completeness test for every context; a frontend import-boundary test; guidelines text aligned with Tailwind 4. | A4, A6, A7 | M |
| 9 | **Audit of the 25 `fetch(` files.** | A5 | M |

Steps 1–5 and 7 are frontend-only. Step 1b is a backend dependency.

## 8. Decisions for the Principal
1. **Accept the baseline** (PROPOSED), including **keeping ADR-002's "no folder reorganisation"**, rather than a new `resources/js/domains/…` tree.
2. **H1 approach:**
   - **(a) remove the client JSON-LD, since the server already builds the breadcrumb schema (recommended);** or
   - (b) keep it and serialise it safely.
3. **K1:** make focus moving and page announcement part of the shared shell (recommended), affecting every page.
4. **Language source of truth (L-1):** the server's `page.props.locale` (recommended) or the browser's `localStorage`.
5. **Target shell:** `PublicDigitLayout`, with migration page by page (recommended).
6. **H11:** where the demo leads for a signed-in user without an organisation.
7. **L3:** real social addresses, or remove the links.
8. **Cleanup (step 7):** approve deleting the backup files and the unused code.
9. **B1:** hand the server-side JSON-LD escaping to Session A (backend), or keep it open in the backlog.
10. Separately: **M1 acceptance**, and **pushing** the local commits.

## Traceability
Principal directive 2026-11-16 (frontend architecture review) · ADR-001, ADR-002, ADR-003 (`architecture_legacy/frontend/decisions/`) · `.claude/UI_GUIDELINES.md` · guide 36 (M1 and audit) · D-75 · D-210 (M-TDD-01 rev 4) · D-213 · PBDIGIT-339, PBDIGIT-355 · backlog PBDIGIT-361 (this remediation track).
