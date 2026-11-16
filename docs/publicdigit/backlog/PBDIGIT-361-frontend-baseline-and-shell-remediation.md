# PBDIGIT-361: Frontend architecture baseline and shared-shell remediation

**Status:** OPEN (created 2026-11-16) · **decisions taken 2026-11-16** (see below); remediation steps in progress · **Context:** frontend (shell, design system, localisation); no business authority · **Kind:** architecture baseline plus a remediation track · **Session:** B (frontend)
**Found by:** the frontend architecture assessment `docs/publicdigit/architecture/reviews/2026-11-16-frontend-architecture-assessment.md`, which builds on the header review of 2026-11-16 and the M1 audit (guide 36).

## Why
The shared header and frame are used by most pages. Their findings affect security (H1), accessibility (K1, H3–H6, H8, H13, S1, L2, L4), localisation (H7) and maintainability (four shells, leftovers). New domain screens (Membership, Forum, Newsletter) must not be built on this inconsistent base.

## Scope (each step needs the Principal's approval; test-first; one commit per step)
1. H1, then H2: safe breadcrumbs. Recommended: remove the client JSON-LD; the server already builds the schema.
2. K1, H3, L4: focus and announcement after navigation, `lang` sync, skip link.
3. H4, H5, H6, H8, H13: header semantics.
4. S1, L2: `EmptyState` heading level, footer field label.
5. H7, H9, H10, H12: translations and hygiene.
6. H11: demo links for users without an organisation, after the product decision.
7. A1, A2: remove leftovers (15 backup files, 2 unused stores, the unused `ElectionHeader`), one footer.
8. A4, A6, A7: key-completeness tests for every context, an import-boundary test, guidelines aligned with Tailwind 4.
9. A5: audit of the 25 `fetch(` files.

## Not in scope (dependencies)
- **B1 (backend):** `meta-info.blade.php` prints its JSON-LD without `JSON_HEX_TAG`. For the backend owner (Session A or the Principal); recorded here so it isn't lost.
- Membership, Forum and Newsletter screens wait for their accepted read contracts.

## Acceptance
- The Principal decides on the baseline (assessment §8).
- Each approved step: RED → GREEN; design check ≤ 91; build succeeds; browser check at 375/768/1280; guide updated.
- The baseline document becomes ACCEPTED only by the Principal's decision.

## Principal decisions (2026-11-16)
The Principal said "I accept the recommendations written in the document":
1. baseline accepted (ADR-001/002/003 kept);
2. remove the client JSON-LD;
3. K1 approved;
4. server locale;
5. `PublicDigitLayout`, incrementally;
6. hide organisation-dependent demo links;
7. remove the placeholder social links;
8. clean-up after a dependency check;
9. B1 to Session A;
10. M1 acceptance and push are separate.

## Progress
- 2026-11-16: assessment and baseline written; developer guide `developer_guide/frontend/01`. No application code changed.
- 2026-11-16: decisions recorded; the baseline is now ACCEPTED. B1 handed over to Session A (`.claude/20261116-session-b-to-session-a-b1-jsonld-handover.md`).
- 2026-11-16: **step 1a, H1, FIXED.** The client JSON-LD is removed from `PublicDigitHeader`.
  - **RED:** the hostile label injected `<img onerror>` in the component itself.
  - **GREEN:** header spec 13/13.
  - **Regression:** full suite 300 pass / 4 fail (the same 6 Election baseline files) / 3 skipped; design check 91; build succeeds.
  - **Checked:** the unused `ElectionHeader` isn't in the build; the other JSON-LD writers are safe.
- 2026-11-16: **step 1b, H2, FIXED** (Principal: option B).
  - **What it does:** the server trail is used when a page passes none; shown only with at least 2 items; URL items are links; only a URL-less last item gets `aria-current`.
  - **RED:** 2 tests failed (the server trail was ignored; a URL-less label was a link). **GREEN:** header spec 17/17. The deliberate mutant (two-item rule weakened to one) was caught.
  - **Regression:** suite 304 pass / 4 fail (the same 6 Election baseline files) / 3 skipped; design check 91; build succeeds.
  - **Open:** a live browser check (the Chrome extension was disconnected).
- **Step 1 (H1 + H2) is implemented.** Next is step 2 (K1, H3, L4).
- 2026-11-16: **step 2, K1 + H3 / L-1 + L4, IMPLEMENTED.**
  - **What:** `Layouts/shellAccessibility.js` (installed in `app.js`) handles focus and announcement after a visit to a new URL, the server locale after every visit, and `<html lang>` sync (`np` → `ne`). The header stops using `localStorage`. `PublicDigitLayout` has a skip link to `<main id="main-content">`; the label is in en, de and np.
  - **RED:** the module was missing, plus 4 failures (skip link, `main` id, label keys, header showing a stale `localStorage` language). **GREEN:** 43/43 focused tests.
  - **Deliberate bugs:** 2 of 2 caught (same-URL rule, first-load rule).
  - **Regression:** suite 315 pass / 4 fail (the same 6 Election baseline files) / 3 skipped; design check 91; build succeeds.
  - **Open:** a live browser check (the extension is disconnected). Follow-ups: finish L-1 (`LanguageSwitcher`, `AdminLayout`, `i18n.js` startup read); the Blade first-paint `lang="np"` (server view).
- 2026-11-16: **step 3, H4 + H5 + H6 + H8 + H13, IMPLEMENTED.**
  - **What:** the brand is not a heading; the logo has `alt=""`; every emoji is `aria-hidden`; languages are named Deutsch / English / नेपाली with `lang` de/en/ne; the select reserves room for its arrow; `aria-controls` is only set while the menu exists.
  - **RED:** 5 (+1 for the arrow room, found in Firefox). **GREEN:** header 24/24. The deliberate mutant (one emoji un-hidden) was caught.
  - **Regression:** suite 321 pass / 4 fail (the same 6 Election baseline files) / 3 skipped; design check 91; build succeeds.
  - **Headless Firefox** (start page, 375 and 1280 px): the header fits and the arrow no longer covers the label.
- **2026-11-16: new finding H2-B (backend data, waiting on the Principal).** `BreadcrumbHelper` gives 55 routes whose name starts with `election` an "Elections" crumb linking to `/elections`, which returns 404. That includes the start page (`electiondashboard`). Since H2, the header shows this trail.
- 2026-11-16: **H2-B, Principal option B: the server trail is PAUSED.**
  - **What:** the header shows only a page's own trail (H1 protection and H2 display rules kept). The helper fix is handed to Session A (`.claude/20261116-session-b-to-session-a-h2b-breadcrumb-handover.md`).
  - **Tests:** RED → GREEN; header 25/25. Headless Firefox: no trail on the start page.
  - **Re-enabling** the server trail is a backlog item for when Session A confirms the data is correct.
- 2026-11-16: **step 4, S1 + L2, IMPLEMENTED.**
  - **What:** `EmptyState` takes `headingLevel` (2–6, default 3; the M1 explorer uses 2). The footer's newsletter field has an `sr-only` `<label for>` (`footer.newsletter_email_label` in en, de and np) and `autocomplete="email"`.
  - **RED:** 5. **GREEN:** 20/20 focused tests.
  - **Regression:** suite 327 pass / 4 fail (the same 6 Election baseline files) / 3 skipped; design check 91; build succeeds.
  - **Found:** the footer's newsletter sign-up records nothing but reports success, so **PBDIGIT-362 was opened** (a Principal decision).
- 2026-11-16: PBDIGIT-362 **DONE** (option A: sign-up removed from both footers; the L2 label went with the field).
- 2026-11-16: **step 5, H7 + H9 + H10 + H12, IMPLEMENTED.**
  - **What:** 11 missing header keys added (en/de/np), no hard-coded English, an inline logout error (`role="alert"`, no `alert()`), no debug logging, semantic tokens for "Platform Admin".
  - **RED:** 4, plus 3 breadcrumb tests moved to a `data-breadcrumb` hook. **GREEN:** header 29/29. One test pattern of mine was too loose (it matched `current('…')`) and was fixed.
  - **Regression:** suite 333 pass / 4 fail (the same 6 Election baseline files) / 3 skipped; design check 91; build succeeds. Firefox shows "Architektur".
  - **Found:**
    - **A9:** `Place.vue` (M1) uses `text-warning-800`, but the theme has only `warning-500/600`, so the class isn't generated;
    - **positioning:** the header tagline still says "Sichere Wahlplattform" / "Secure Voting Platform", against the Principal's positioning (MEMORY); new wording needs the Principal's choice.

- 2026-11-16: **positioning: the header tagline, option B (Principal), DONE.**
  - **New wording:** en "Digitalisation for organisations and political parties" · de "Digitalisierung für Organisationen und Parteien" · np "संस्था र राजनीतिक दलहरूका लागि डिजिटलीकरण".
  - **Tests:** `locales/platformPositioning.spec.js`, RED 2 → GREEN 2.
  - **Regression:** suite 335 pass / 4 fail (the same 6 Election baseline files) / 3 skipped; design check 91; build succeeds. Firefox at 1280 px: the tagline fits.
  - **Open (Principal's decision):** 34 more frontend texts still say "voting platform":
    - `platform.description` and `seo.*` in `locales/{en,de,np}.json`;
    - `pages/Welcome`, `pages/faq`, `pages/voting-start` and `pages/Tutorials/ElectionJourney`.

    Server SEO texts go to Session A. The Nepali tagline wording needs a native-speaker check.

- 2026-11-16: **step 6, H11 + L3, IMPLEMENTED.**
  - **H11, proven:** Ziggy 2.6.1 throws on a missing `organisation_slug`, so the header crashed for a signed-in user without an organisation. Now "Demo result" is hidden and "Try demo" uses the existing `public-demo.start` (no auth or guest middleware).
  - **L3:** the three `#` social links are removed from both footers.
  - **RED:** 10 header tests (7 existing tests crashed once the `route()` mock behaved like Ziggy) and 2 footer tests. **GREEN:** Jetstream 38/38.
  - **Regression:** suite 340 pass / 4 fail (the same 6 Election baseline files) / 3 skipped; design check 91; build succeeds. Firefox at 1280 px: the footer renders without icons.
  - **Found (not changed):**
    - the footer still has a "Newsletter" column ("Bleiben Sie … auf dem Laufenden") with no sign-up since PBDIGIT-362;
    - the footer quick links (Produkte, Lösungen, Entwickler, API, Blog) were not checked for real destinations;
    - the demo links read the organisation from the user record, not the URL (D-75 question).
- **Next:** step 7 (clean-up after a dependency check).

- 2026-11-16: **step 7, A1 + A2, IMPLEMENTED (partly held).**
  - **Dependency check** of 72 candidates (JS, tests, PHP, routes, config).
  - **Removed (0 live references):** 15 backup/copy files, `geographyStore.v2/.v3`, and the unused `ElectionHeader`. Two page backups were built into the bundle through the `Pages/**/*.vue` glob (391 → 388 build assets).
  - **Guard:** `tests/js/Architecture/FrontendLeftovers.spec.js`, RED 2 → GREEN 3.
  - **Regression:** suite 343 pass / 4 fail (the same 6 Election baseline files) / 3 skipped; design check 91; build succeeds.
  - **Kept (in use):** `geographyStore.js`, `NrnaFooter.vue`.
  - **Open for the Principal:**
    - the 52 recovered `Components/*.vue.txt` files (commit `0b9876de0`): remove, or keep?
    - "one footer": move `SocialLayout` and `ProfileLayout` to `PublicDigitFooter`? That is a visible change, not a clean-up.
- **Next:** step 8 (guards: key completeness, import boundary, guidelines aligned with Tailwind 4).

- 2026-11-16: **step 8, A4 + A6 + A7, IMPLEMENTED.**
  - **Three guards** with a debt register that only shrinks (`tests/js/Architecture/known-frontend-gaps.json`):
    - translation key completeness;
    - page import boundaries (4 known edges);
    - colour shades must exist in `@theme`.
  - **UI_GUIDELINES:** aligned with Tailwind 4.
  - **RED 4 → GREEN 9.** The deliberate check (4 entries removed from the register) was caught 4/4.
  - **Found:**
    - **PBDIGIT-363:** 602 uses of 23 undefined colour shades produce no CSS (unstyled error boxes); a Principal decision;
    - **PBDIGIT-364:** 150 missing translation keys in 7 folders, including a real bug on the voter import page.
- **Next:** step 9 (audit of the `fetch(` files).

## Traceability
Assessment 2026-11-16 · baseline (PROPOSED) · ADR-001/002/003 · PBDIGIT-355 (M1) · guide 36.
