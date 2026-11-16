# PublicDigit frontend architecture baseline

**Status:** **ACCEPTED by the Principal, 2026-11-16, subject to ADR-001, ADR-002 and ADR-003.** The Principal said "I accept the recommendations written in the document" for the review's ten recommended decisions. The previous status was PROPOSED.

**The ten decisions (2026-11-16):**
1. The baseline is accepted, with no folder reorganisation.
2. H1: remove the client-side JSON-LD; render breadcrumbs as text.
3. K1 approved: the shell moves focus and announces the page after navigation.
4. L-1: the server's `page.props.locale` is the language source of truth.
5. `PublicDigitLayout` is the target shell, migrated incrementally.
6. H11: hide organisation-dependent demo links when there is no organisation; use a generic destination only via an existing, verified route.
7. L3: remove the placeholder `#` social links.
8. Clean-up only after a per-file dependency check.
9. B1 is assigned to Session A (backend).
10. M1 acceptance and push remain separate decisions.

**Each implementation step still has its own scope, tests and evidence (PBDIGIT-361).**
**Builds on (doesn't replace):**
- ADR-001 *Reuse before create*;
- ADR-002 *Incremental frontend DDD* (no folder reorganisation, no big-bang rewrite);
- ADR-003 *Shell visual identity*;
- `.claude/UI_GUIDELINES.md`.

**Reference implementation:** Reference Geography M1 (guide 36).
**Stack:** Vue 3 (Composition API), Inertia 2, Tailwind 4 (CSS-first `@theme`), vue-i18n, Ziggy, Pinia, Vitest.

## 1. Principle
The frontend is an **adapter and presentation layer** (Hexagonal: a driving adapter).
- **It shows** what the backend contexts decide and publish.
- **It coordinates** user interaction.
- **It decides no business rule:** membership legitimacy, governance authority, eligibility, election outcomes, geography identity, membership rights, newsletter consent.

Frontend "domain" folders hold presentation concepts, never authority.

## 2. Layers (within the existing folders)
| Layer | Lives in | Owns | May depend on | Must not depend on |
|---|---|---|---|---|
| **Shell** | `Layouts/PublicDigitLayout.vue`, `Components/Jetstream/PublicDigitHeader.vue`, `PublicDigitFooter.vue` | page frame, skip link, header and footer navigation, breadcrumbs (as text), title, `<html lang>` sync, focus and announcement after navigation, flash messages | design system, shared props (`page.props`), i18n | any domain module |
| **Design system** | `resources/css/app.css` (`@theme`, the source of truth for colours), `tokens.css`, base components in `Components/` (`Card`, `Button`, `EmptyState`, `BadgeStatus` …) | tokens, typography, spacing, focus style, base controls, empty, loading and error presentation | nothing domain-specific | shell, domain modules |
| **Domain presentation module** (one per context) | `Pages/<Context>/`, `Components/<Context>/`, `locales/pages/<context>/{en,de,np}.json`, `types/<context>.ts` | the context's screens, presentational components and texts, and its **page-data contract** (a TypeScript mirror of the backend read model) | design system, shell (as layout), Inertia, i18n | **another domain module** |
| **Frontend application coordination** (only when needed) | `Application/<Context>/` (ADR-002) or `composables/` for cross-cutting UI behaviour | multi-step UI state, form orchestration, optimistic UI | its own context's types, Inertia | business rules, another context |
| **Integration** | Inertia props (reads); `router.post` / `useForm` (writes on Inertia pages); `fetch` only for standalone JSON APIs; `services/` for those clients | transport | backend routes (Ziggy) | invented endpoints or fields |

**Where to start each domain:**
| Context | `Pages/` | `Components/` | `locales/pages/` | `types/` |
|---|---|---|---|---|
| Geography (today) | `ReferenceGeography/` | `ReferenceGeography/` | `reference-geography/` | `referenceGeography.ts` |
| Membership | `Membership/` | `Membership/` | `membership/` | `membership.ts` |
| Forum | `Deliberation/` | `Deliberation/` | `deliberation/` | `deliberation.ts` |
| Newsletter | `Newsletter/` | `Newsletter/` | `newsletter/` | `newsletter.ts` |

The older pages under `Pages/Organisations/Membership/*` stay where they are until they're changed (ADR-002).

## 3. Rules
**Security**
- **S-1.** Never `v-html` with server- or user-provided data. Use text interpolation. If HTML really is required, it is sanitised by the backend owner and named as such.
- **S-2.** Structured data (JSON-LD) is produced by the server, safely encoded. The frontend doesn't build `<script>` strings.
- **S-3.** Showing a link grants nothing: every destination checks access on the server.

**Accessibility (target: WCAG 2.2 AA; claimed only per audited page)**
- **A-1.** Exactly one `h1` per page, the page's own; the shell uses no `h1`. Shared components take a heading level from the caller.
- **A-2.** Decorative symbols, emoji and icons get `aria-hidden="true"`; decorative images `alt=""`.
- **A-3.** Every control has an accessible name in the page language; visible focus on every interactive element.
- **A-4.** Touch targets are at least 24 px (44 px in mobile menus and primary actions); nothing overflows sideways at 375 px.
- **A-5.** After an Inertia navigation, the shell moves focus to the page's `h1` (or `<main>`) and announces the title politely.
- **A-6.** `<html lang>` matches the displayed language; foreign-language names carry their own `lang`.

**Localisation**
- **L-1.** One source of truth for the language: the server's `page.props.locale` (*proposed; Principal decision*). The browser only asks the server to switch.
- **L-2.** Every context has `en`, `de` and `np` with identical keys, guarded by a key-completeness test (the M1 pattern). No English fallback strings in templates.

**Design system**
- **D-1.** Semantic tokens only (`primary`, `neutral`, `success`, `warning`, `danger`, `accent`). Raw palette colours only through `design-system.exceptions.json`.
- **D-2.** The design check stays at or below the current baseline (91), and new code adds no violation.
- **D-3.** Link style on content pages: `text-primary-700 underline underline-offset-2`. Shell: ADR-003.

**Testing**
- **T-1.** Each page module has a co-located Vitest spec: rendering of the contract, empty and error states, languages, accessibility semantics (headings, names, `aria-hidden`).
- **T-2.** Fixes are test-first, RED then GREEN. Layout claims are proven in a real browser: Chrome, plus a Firefox check; Safari only when available.
- **T-3.** *(Proposed)* An import-boundary test: no domain module imports another, and the shell imports no domain module.

## 4. How a new domain screen is built (summary; the developer guide has the steps)
1. The backend context publishes an **accepted read contract**. No contract, no screen.
2. Mirror it as `types/<context>.ts`.
3. Write the spec first (RED), with synthetic page data.
4. Build the page from base components, in the shell layout.
5. Add the texts in `en`, `de` and `np`, plus the key-completeness test.
6. Run the design check, the build, and a browser check at 375 / 768 / 1280 px.
7. Write the developer guide, update the backlog, commit.

## 5. Out of scope here
- A folder reorganisation.
- A component library rewrite.
- New frontend dependencies, which would need the Principal's approval with a stated benefit.
- Building Membership, Forum or Newsletter screens before their contracts are accepted.

## Traceability
Assessment 2026-11-16 · ADR-001/002/003 · UI_GUIDELINES · guide 36 · `developer_guide/frontend/01_frontend_architecture_baseline.md`.
