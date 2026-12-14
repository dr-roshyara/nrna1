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

### Step 2: K1, H3 / L-1 and L4, shell accessibility (2026-11-16)
**`resources/js/Layouts/shellAccessibility.js`** is installed once in `app.js` (`installShellAccessibility({ router, i18n })`). It works app-wide, because Inertia's router is global.
- **K1 (decision 3):** on Inertia's `navigate` event, when the **URL changed**:
  - **after one tick**, focus goes to `main h1`, then any `h1`, then `<main>`. `tabindex="-1"` is added if the target isn't focusable;
  - **the title is announced** in a polite live region, `#pd-route-announcer` (`role="status"`, visually hidden, created once).
  - **No focus change** on the first page load, or when the URL is unchanged (a form posting back with errors, a partial reload). `navigate` fires only on successful visits, so failed or cancelled visits do nothing.
- **H3 / L-1 (decision 4):**
  - after every visit, the module sets vue-i18n to the server's `page.props.locale`;
  - a watcher keeps `<html lang>` equal to the displayed language, with `np` mapped to `ne`, the valid tag for Nepali.
  - `PublicDigitHeader` no longer reads or writes `localStorage.preferred_locale`. A language switch asks the server through the `locale` cookie, and the selector follows the active language.
- **L4:** `PublicDigitLayout` now starts with a "Skip to main content" link: `common.skip_to_content` in en/de/np, visible only on focus, pointing to `<main id="main-content" tabindex="-1">`.

**How to use it:**
- New pages in `PublicDigitLayout` get all of this automatically.
- **Give every page exactly one `h1`:** that's where focus lands after navigation.
- Pages in other layouts get K1 and H3, but no skip link until they move to the target shell (decision 5).

**Tests:**
- `Layouts/shellAccessibility.spec.js` (7): language tag mapping; `lang` sync; server locale after a visit; no action on first load; focus and announcement on a new URL; fallback to `<main>`; no action on the same URL;
- `Layouts/PublicDigitLayout.spec.js` (3): the skip link is the first focusable element, it targets `<main>`, and its label exists in en, de and np;
- the header spec: the language selector shows the active language, not a stale `localStorage` value.
- **Deliberate-bug checks:** dropping the same-URL rule, or the first-load rule, is each caught.

**Known limits and follow-ups (not in this step):**
- **Other `preferred_locale` writers:** `LanguageSwitcher.vue`, `AdminLayout.vue` and the startup read in `i18n.js` still use it. The server's locale wins after every visit, but finishing L-1 means removing them.
- **First paint:** the Blade shell renders `lang="np"` on a full load until the module corrects it to `ne` right after mount. That's a server view, out of Session B's scope.
- **`common` shadowing:** `i18n.js` spreads `locales/common/*.json` after the root files, so their `common` object **replaces** the root files' `common` keys. Shared texts belong in `locales/common/*`.
- **Not checked in a browser yet:** the Chrome extension was disconnected.

### Step 3: H4, H5, H6, H8, H13, header semantics (2026-11-16)
All of these are in `Components/Jetstream/PublicDigitHeader.vue`:
- **H4:** the brand name is a `<p>`, not an `h1`, so **each page owns its only `h1`**. That's also where the shell puts focus after navigation (step 2).
- **H5:** the logo has `alt=""`, because it's decorative next to the visible name. The name is read once.
- **H6:** every emoji (mobile menu, demo, login/logout, reset, Platform Admin) is wrapped in `<span aria-hidden="true">`, followed by `&nbsp;` to keep the visual gap. **Rule for new navigation items:** an icon or emoji is always `aria-hidden`.
- **H8:** the language options are named in their own language and tagged: `Deutsch` (`lang="de"`), `English` (`lang="en"`), `नेपाली` (`lang="ne"`). The values stay `de`, `en`, `np`. The select reserves room for its arrow (`pr-7`, `md:pr-8`). Headless Firefox at 375 px first showed the arrow covering "Deutsch", which is now fixed and re-screenshotted.
- **H13:** `aria-controls` is set only while the mobile menu exists (`v-if`), so it never points to a missing element.

**Tests:** 7 more in the header spec ("PublicDigitHeader semantics"): no heading in the header; logo `alt=""`; no audible emoji, signed in and out, with the menu open; language names and `lang`; room for the arrow; `aria-controls`. The emoji check strips `aria-hidden` subtrees and searches for `\p{Extended_Pictographic}`. Un-hiding a single emoji (a deliberate mutant) is caught.

**Visual check:** headless Firefox, public start page, 375 and 1280 px. The header fits; "Deutsch" and the arrow sit side by side.

### Found during step 3: the server breadcrumb data is wrong for 55 routes (H2 follow-up, backend)
- **What:** `BreadcrumbHelper` adds "Elections" (link `/elections`) to every route whose **name starts with `election`**. That's 55 routes, **including the start page** (`electiondashboard`). **`/elections` returns 404.**
- **Effect:** since H2, the header shows that trail. On the start page, for example: "Public Digit / Wahlen", with a dead link.
- **Why the frontend doesn't filter it:** the frontend shows what the server sends and doesn't decide which trail is right. The fix belongs in the server helper (backend).
- **Decision (Principal, H2-B option B):** the **server trail is paused** in `PublicDigitHeader`. Only a page's own `:breadcrumbs` is shown, still with the H2 display rules. The server-side fix is handed to Session A (`.claude/20261116-session-b-to-session-a-h2b-breadcrumb-handover.md`).
  - **To re-enable later:** in the `breadcrumbs` computed, use `props.breadcrumbs ?? page.props.breadcrumbs ?? []`, and flip the test `does not show the server trail while it is paused (H2-B)`.
  - **Test-first:** RED (the server trail was shown), then GREEN; header 25/25. Headless Firefox shows the start page without the trail.

### Step 4: S1 and L2, shared components (2026-11-16)
- **S1:** `Components/EmptyState.vue` takes `headingLevel` (2–6, **default 3**). It renders `<component :is="`h${headingLevel}`">` with the same classes.
  - **The rule:** pass the level that continues your page's outline, usually `:heading-level="2"` directly under the page `h1`.
  - **Callers:** the M1 explorer now passes 2. The other 9 callers keep `h3` and change only when they're touched (ADR-002). `1` is rejected, because the page owns its only `h1`.
- **L2:** the footer's newsletter field (`Components/Jetstream/PublicDigitFooter.vue`) has a visually hidden `<label for="pd-footer-newsletter-email">`. The key is `footer.newsletter_email_label`, in the root `en`/`de`/`np.json` (the `footer.*` keys aren't affected by the `common` shadowing). The field also has `autocomplete="email"`.
  - **Pattern for every field:** a visible `<label>` or an `sr-only` one, linked with `for`/`id`. **A placeholder is never the label.**
- **Tests:**
  - `Components/EmptyState.spec.js` (3): default `h3`; caller level; the validator;
  - `Components/Jetstream/PublicDigitFooter.spec.js` (2): the label is linked; the key exists in en, de and np;
  - the M1 spec checks that the explorer's empty state is an `h2` with no `h3`.
- **Found, not fixed (PBDIGIT-362, needs a decision):** the footer's newsletter "sign-up" sends nothing, but shows a success `alert`, in `PublicDigitFooter` and `Jetstream/NrnaFooter`. Consent belongs to the backend (D-213).
- **PBDIGIT-362 resolved (Principal: option A):** both footers no longer have a sign-up form. That also removes the L2 label, because there's no field left to label.
  - **Rule:** **never show a control that pretends to record something** (a subscription, consent, a vote) when no backend contract exists. Leave it out until the owning context publishes one.
  - **Tests:** `Components/Jetstream/PublicDigitFooter.spec.js` covers both footers.

### Step 5: H7, H9, H10, H12, translations and hygiene in the header (2026-11-16)
- **H7, translations:**
  - **Missing keys added:** `navigation.election_architecture`, `logging_out`, `logout_failed` and `platform_admin` in en, de and np; `navigation.demo` and `demo_title` in np; `common.reset_language` and `common.breadcrumb` in en, de and np.
  - **No hard-coded English left:** the reset button's `title` and `aria-label`, "Platform Admin" and the breadcrumb label now use `$t(…)`.
  - **Breadcrumb test hook:** the trail has a `data-breadcrumb` attribute, because its `aria-label` is translated now.
  - The German header shows **"Architektur"** (headless Firefox).
- **H9, logout failure:** no `alert()`. The header shows `navigation.logout_failed` inline as `<p role="alert">` (`danger-600` text on white, about 4.8:1), cleared on the next try. There's no notification framework in the project yet, and none was added.
- **H10:** the reset button no longer writes `console.log` lines.
- **H12:** "Platform Admin" uses the semantic `accent-*` tokens of the shell (ADR-003) instead of raw `purple-*`.
- **Tests** (4 in the header spec, "PublicDigitHeader translations and hygiene"):
  - **every `$t('…')` key the header uses exists in en, de and np.** The keys are read from the component source (`?raw`); the pattern excludes `current('…')`, which my first version wrongly matched;
  - no hard-coded labels;
  - the inline logout error, with no `alert`;
  - no `console.log`/`debug`/`info` and no `purple-*` in the source.
- **Pitfalls:**
  - **Tailwind 4 generates no class for a token that doesn't exist.** The theme defines only `danger-500/600` and `warning-500/600`. Check `resources/css/app.css` before using a shade. `Place.vue` (M1) uses `text-warning-800`, which isn't generated; recorded in PBDIGIT-361.
  - **Root-level keys** (`navigation.*`, `footer.*`) go in `locales/{en,de,np}.json`; **`common.*` keys** go in `locales/common/*.json` (shadowing, step 2).

### Positioning: the header tagline, option B (2026-11-16)
- **Why:** the Principal's positioning (`.claude/MEMORY.md`). PublicDigit is a digitalisation platform for organisations and political parties; online voting is one option. The tagline said "Secure Voting Platform" / "Sichere Wahlplattform".
- **What:** `platform.tagline` in `locales/{en,de,np}.json` is now:
  - en: "Digitalisation for organisations and political parties";
  - de: "Digitalisierung für Organisationen und Parteien";
  - np: "संस्था र राजनीतिक दलहरूका लागि डिजिटलीकरण".

  It appears in the header, the footer and the admin layout.
- **Tests:** `resources/js/locales/platformPositioning.spec.js` checks the exact wording, and that no tagline says "voting platform" / "Wahlplattform" / "मतदान प्लेटफर्म". RED 2 → GREEN 2.
- **Checked:** headless Firefox at 1280 px (the tagline fits); at 375 px the tagline is hidden, as before.
- **Not changed (Principal's decision):** 34 more texts still say "voting platform":
  - `platform.description` and the `seo.*` texts in `locales/{en,de,np}.json`;
  - `pages/Welcome` (subtitle, a quote), `pages/faq` (first answer), `pages/voting-start` (subtitle) and `pages/Tutorials/ElectionJourney` (keywords).

  Server-side SEO texts belong to Session A.
- **Pitfall:** a customer quote (`pages/Welcome`, testimonial) is not product copy. Don't rewrite it as part of a wording sweep.

### Step 6: H11 and L3, demo links and placeholder links (2026-11-16)
- **H11 (Principal decision 6), proven before fixing.** With Ziggy 2.6.1, `route('election.demo.start', { organisation_slug: undefined })` throws "'organisation_slug' parameter is required". So for a signed-in user without an organisation, the header could not render at all.
  - **Fix:** `PublicDigitHeader.vue` has three computeds:
    - `demoOrganisationSlug`: the slug on the user record, as before, or `null`;
    - `demoResultHref`: `null` without an organisation, so "Demo result" is hidden on desktop and phone;
    - `demoStartHref`: `election.demo.start` with an organisation, otherwise `public-demo.start`.
  - **Why `public-demo.start` is allowed:** decision 6 permits a generic destination only through an existing, verified route. `routes/election/electionRoutes.php` declares `public-demo.start` with no `auth` or `guest` middleware, so a signed-in user can open it. No route was invented.
  - **Not changed:** the demo links still read the organisation from the user record, not from the URL as the member links do (D-75). Changing that source is a design question, not part of H11.
- **L3 (Principal decision 7):** the GitHub, Twitter and LinkedIn icons in `PublicDigitFooter` and `NrnaFooter` pointed to `#`. They are removed, together with their now-unused `.social-icon` styles.
- **Tests:**
  - the header spec's `route()` mock now **throws on a missing parameter, like Ziggy**. Seven older tests used a user without an organisation and failed for exactly that reason, which is the H11 crash. RED 10 → GREEN 32/32;
  - footer spec "links (L3)" for both footers: no `a[href="#"]`, no social links. RED 2 → GREEN.
- **Checked:** headless Firefox at 1280 px, the footer without icons. H11 has no runtime check because there is no test user without an organisation; the unit tests use the real Ziggy behaviour.
- **Pitfall:** a test double that is more forgiving than the real library hides crashes. Mock `route()` so it fails the way Ziggy fails.

### Step 7: A1 and A2, leftovers removed after a dependency check (2026-11-16)
- **Decision 8:** clean-up only after a dependency check. For every candidate I searched JS, tests, PHP, routes, config and `package.json`:
  - backups and copies were searched by their exact file name and, for pages, by their Inertia name. The stem alone gives false hits: `NrnaLayout.vue_backup` "matches" every use of the live `NrnaLayout`;
  - other files were searched by their import name.
- **Removed (18 files, 0 live references):**
  - 15 backup or copy files:
    - `Components/Jetstream/`: `AuthenticationCardLogo_backup.vue`, `NrnaFooter.vue_backup`, `NrnaHeader copy.vue`, `NrnaHeader.vue.backup`, `NrnaHeader_backup.vue`;
    - `Components/Profile/MainContent copy.vue`, `Components/Upload/IconUpload copy.vue`, `Components/Upload/ImageUpload copy.vue`;
    - `Layouts/`: `ElectionLayout_backup.backup.vue`, `LoginLayout.vue_backup`, `NrnaLayout.vue_backup`;
    - `Pages/`: `Auth/Register_backup.vue`, `Election/ElectionPage.vue.bak`, `Vote/CreateVotingPage.vue.bak`, `Vote/DemoVote/Create_backup.bak.vue`;
  - `stores/geographyStore.v2.js` and `stores/geographyStore.v3.js`;
  - `Components/Header/ElectionHeader.vue` (it carried the H1 flaw).
- **Kept, because they are in use:**
  - `stores/geographyStore.js` (`GeographyCascader.vue`);
  - `NrnaFooter.vue` (`SocialLayout`, `ProfileLayout`). "One footer" would change what those pages show, so it is not a clean-up. It is open for a decision.
- **Held for the Principal:** the 52 `Components/*.vue.txt` files. They are code recovered from unreachable git objects (commit `0b9876de0`, indexed in `unreachable-blobs.txt`). No code uses them, but removing recovered material is the owner's call.
- **Why the page backups mattered:** `app.js` loads pages with `import.meta.glob('./Pages/**/*.vue')`, so `Register_backup.vue` and `Create_backup.bak.vue` were built and shipped as page chunks. The build has 391 assets before and 388 after.
- **Guard:** `tests/js/Architecture/FrontendLeftovers.spec.js` (node environment) fails on any `_backup` / `.backup` / `.bak` / ` copy` file under `resources/js`, and on the return of the three unused files. It also checks that the two live files remain. RED 2 (it listed exactly the 15 files) → GREEN 3/3.
- **Doc:** `app/developer_guide/TRANSLATIONS.md` now carries a note that `ElectionHeader` is gone.
- **Pitfall:** git history keeps everything removed here (`git show <commit>^:<path>`). Don't keep backup copies in the tree.

### Step 8: A4, A6 and A7, baseline guards (2026-11-16)
- **The approach.** Each guard holds today's state and fails on anything new. Known gaps live in one **debt register**, `tests/js/Architecture/known-frontend-gaps.json`. It **only shrinks**: a fixed gap that is still listed fails too, so the register can't go stale.
- **Shared helper:** `tests/js/Architecture/frontendGuards.helpers.js` (`walk`, `read`, `known`). The specs run in the `node` environment.
- **`LocaleKeyCompleteness.spec.js` (A4, rule L-2):** every folder under `resources/js/locales` with an `en`/`de`/`np` file must have all three, with identical flattened keys. Today 7 of 93 folders miss 150 keys; they're listed in the register and tracked in **PBDIGIT-364**.
- **`FrontendImportBoundaries.spec.js` (A7, rule T-3):**
  - a page context (`Pages/<Context>`, or a top-level page file) imports no other page context;
  - code outside `Pages` imports no page;
  - the shell (Layouts and the Jetstream header and footers) has no page imports.

  Four existing edges are listed: `Welcome.vue` and `Components/Header/Welcome.vue` → `Dashboard.vue`; `User/Index` and `Voter/IndexVoter` → `Message/Sendmessage`.
- **`ThemeTokens.spec.js` (A6):**
  - it reads `@theme` from `resources/css/app.css`, the only colour source Tailwind 4 uses;
  - it fails on any semantic class (`bg-`, `text-`, `border-`, `ring-`, …) whose shade isn't defined there;
  - **it found 602 uses of 23 undefined shades in 110 files** (`danger-50/100/200/700/800`, …). The build confirms those classes produce no CSS; they're tracked in **PBDIGIT-363**.
- **A6 documentation:** `.claude/UI_GUIDELINES.md` now names `@theme` in `app.css` as the colour source. `tailwind.config.js` (not loaded; no `@config`) and `design-tokens/tokens.json` (read by no build step) are marked as unused.
- **Tests:**
  - **RED:** 4 failures, with the register empty;
  - **GREEN:** 9/9 once today's state was recorded;
  - **deliberate check:** dropping one entry of each kind from the register made all 4 "nothing new" tests fail, so the guards see real gaps.
- **Pitfalls:**
  - **don't add to the register to make a test pass;** fix the code. The register's comment says so;
  - **a test that runs `vitest` on a folder also collects `.claude/worktrees`;** pass the `--exclude` flags;
  - `tokens.css` variables (`--color-danger-bg`) are not Tailwind shades, so they create no utility class.

### Fixing a listed translation gap (PBDIGIT-364 step 1, 2026-11-16)
How to close one entry of the debt register `tests/js/Architecture/known-frontend-gaps.json` (locale part):
1. **Find what the page reads.** For example, `Pages/Elections/Voters/Import.vue` reads `t.info_panel.columns_full_membership`. A key that exists only in English renders **empty** in de and np when the page uses a per-page JSON (`pageData[locale] ?? pageData.en`); there is no English fallback per key.
2. **RED:** a spec that mounts the page in en, de and np and checks the visible text, plus "keys the page reads = keys in each file" (read with `?raw`). See `Pages/Elections/Voters/Import.spec.js`.
3. **GREEN:** rename or move the existing translations to the new keys **unchanged**, so their meaning is kept, and translate only what is new. Keep technical tokens such as CSV column headers literal.
4. **Shrink the register:** `LocaleKeyCompleteness.spec.js` now fails with "lists no gap that has already been fixed". Remove exactly that folder's entry; never add one.
5. Ask for a native speaker's check of new Nepali text.

## Testing
```bash
npx vitest run resources/js/Pages/<Context>
npx vitest run --exclude '.claude/**' --exclude '**/node_modules/**'   # whole suite; baseline: 4 Election failures
npm run design-check
```

### Type check, lint and the quality ratchet (PBDIGIT-376, restored 2026-11-16)
**Commands:**
```bash
npm run type-check        # vue-tsc --noEmit (tsconfig.json); exits non-zero while old errors exist
npm run lint              # eslint resources/js (eslint.config.js, flat config)
npm run quality:ratchet   # THE gate: both tools, compared per file with scripts/frontend-quality/baseline.json
```

**What changed:**
- **Dependencies:**
  - `typescript ~5.9.3` is now a direct devDependency (it was an indirect 7.0.2, which vue-tsc 3.2.7 cannot load);
  - `@eslint/js`, `globals` and `typescript-eslint` (the parser only, so `<script lang="ts">` parses);
  - `vue-eslint-parser` is pinned as a direct devDependency, so it isn't dropped again.
- **`tsconfig.json` (new):** `@/*` → `resources/js/*` (as `vite.config.js`); `strict`; `allowJs: true` with `checkJs: false`, so TS files can import the many JavaScript components without TS7016 errors and without type-checking JavaScript.
- **`eslint.config.js` (new) replaces `.eslintrc.json`:** the same rule set, the same env globals, the same custom rules and the same Pages override.

**The ratchet** (`scripts/frontend-quality/ratchet.mjs`; tests in `tests/js/Tooling/qualityRatchet.spec.js`, 15):
- **Baseline version 2 holds fingerprints**, not counts. Per file, each error is `"<TS code or ESLint rule> <message>"` with its multiplicity.
  - **Messages are normalised:** whitespace collapsed; the repository path in a message becomes `<root>`, so the baseline is the same on every machine.
  - **Line numbers are not part of a fingerprint,** so moving code doesn't trip the gate.
- **It fails (exit 1)** when any fingerprint occurs more often than recorded. That includes **a new error replacing an old one with the same count** (proven on `PublicDigitHeader.vue`: one fix plus one new error, count unchanged at 2, failed), a different rule, a higher multiplicity, a new file, and a **renamed file**.
  - **A rename moves its debt:** fix the errors, or record the move in a reviewed baseline edit.
- **Fail-safe (exit 2):**
  - no baseline (restore it from Git; never re-create it);
  - a baseline of another version;
  - a tool that exits non-zero without one diagnostic (a crash is never read as clean);
  - ESLint output that is not JSON.
- **Commands:**
  - `--shrink` lowers the baseline to the current fingerprints after fixes, and refuses while anything is above it;
  - `--migrate-v1` was used once (count baseline → fingerprints) and refuses if any file's total would rise;
  - `--init` refuses whenever a baseline exists **or was ever committed** (`git log`), so delete-and-recreate cannot hide errors.
- **The baseline after migration:** 35 vue-tsc errors (9 files), 1,582 ESLint errors (207 files). **None in Reference Geography.**
- **Configuration verified with `eslint --print-config`:**
  - the custom rules and import restrictions are identical to the removed `.eslintrc.json`;
  - the `<button>` rule applies only under `Pages/`;
  - 119 Vue recommended rules plus the core recommended rules;
  - browser, Node and ES2021 globals.
- **Type-check scope (`vue-tsc --listFilesOnly`):** 479 files under `resources/js`; none from `.claude/worktrees`, `*.vue.txt` or `public/`.
- **CI runs it** in `.github/workflows/frontend-quality.yml` (PBDIGIT-377), on pushes and pull requests to `main` and `postgressql`. See `developer_guide/frontend-quality/01_frontend_quality_ci.md`. No GitHub run has been observed yet.

**Report honestly:** "type-check: N errors (baseline 35)", never "type-check passed", until the baseline is empty.

### Administrator instructions (only for this tooling change)
1. **After pulling, install the new devDependencies:** `npm install --legacy-peer-deps` (or `npm ci --legacy-peer-deps`).
   - **Why the flag:** a peer conflict that already existed, unrelated to this change. `laravel-vite-plugin` 2.1.0 wants Vite 7, the project uses Vite 6.4.3, and npm refuses to resolve without it. That conflict is a separate decision.
2. **No environment variable, server or production change.** These are development tools only; the production build (`vite build`) is unaffected.
3. **Git hooks (`.husky/`) are switched on by any `npm install` / `npm ci`.** The `prepare` script runs `husky`, which sets `core.hooksPath=.husky/_`.
   - *Correction 2026-11-16:* this guide earlier said they were inactive; that was true only until PBDIGIT-377's local `npm ci`.
   - **When active, every commit:**
     - runs `lint-staged` (the raw-`<button>` check on `.vue`; `eslint --fix` on staged JS/TS);
     - appends an observation line to `engineering/verification/observations/local/test-presence.jsonl` (post-commit; a local, never-tracked file since PBDIGIT-456, so the commit leaves the tree clean; a failed write prints `post-commit observation FAILED …` and never blocks the commit; see `developer_guide/engineering_observations/12_test_presence_local_stream.md`).
   - **Every push** runs `scripts/verify.sh` (the design gate).
   - **To switch them off in a clone:** `git config --unset core.hooksPath`. Whether they should be on is the Principal's decision.

## Pitfalls
- **Running Vitest from the repository root also collects nested worktrees** under `.claude/worktrees/`, so exclude them.
- **Tailwind 4 reads colours from `@theme` in `resources/css/app.css`.** Older guideline text still names `tailwind.config.js` (assessment A6).
- **Four shells exist** (`PublicDigitLayout`, `ElectionLayout`, `NrnaLayout`, `AppLayout`). New screens use `PublicDigitLayout`; move an old page only when you're changing it anyway.

## Traceability
Baseline (PROPOSED) · assessment 2026-11-16 · ADR-001/002/003 · guide 36 · PBDIGIT-361.
