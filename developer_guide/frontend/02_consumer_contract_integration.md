# 02 Integrating a screen with an accepted backend contract

**Origin:** PBDIGIT-365 (F0), 2026-11-16 · **Status:** guide for upcoming work. No screen described here exists yet.

## Purpose
This guide covers how the frontend consumes a backend context's **accepted** read contract and routes, from the consumer request to a shipped screen. It applies to Membership (M-S1 to M-S3) and the Reference Geography additions (G-M2). Its reference model is M1 (`developer_guide/reference_geography/36_m1_explorer_pages.md`).

## Where it fits
```
Backend context (Session A)                 Frontend (Session B)
Published read model / use cases  --->  HTTP adapter (controller, Inertia::render, props)
                                                     |
                                         resources/js/types/<context>.ts   (mirror of the accepted props)
                                         resources/js/Pages/<Context>/*.vue (one page per route)
                                         resources/js/Components/<Context>/ (presentational parts)
                                         resources/js/locales/pages/<context>/{en,de,np}.json
```
The frontend is a **driving adapter**: it renders what the props say and submits forms. It decides no standing, no authority and no dates.

## The sequence (never reversed)
1. **Consumer request.** What the screen must answer and offer, labelled **[EXISTS] / [MISSING-HTTP] / [NEED] / [SESSION-A] / [PRINCIPAL]**. For Membership and Geography this is `docs/publicdigit/architecture/reviews/2026-11-16-frontend-consumer-requirements-membership-geography.md`.
2. **Contract accepted.** Session A proposes and the Principal accepts. **Until then: no type file, no page.** A guessed shape becomes a second, unofficial contract.
3. **Routes merged.** The GET page route and the action routes exist (`php artisan route:list --name=…`, read-only).
4. **Types:** `types/<context>.ts` mirrors the accepted props field by field. Runtime props use `PropType<…>`; `defineProps<ImportedType>()` can't be resolved in this build (guide 36).
5. **Spec first (RED):**
   - use the M1 harness pattern from `Pages/ReferenceGeography/ReferenceGeography.spec.js`: stub `Link` and `Head`, use `createI18n` with the real en/de/np JSON, synthetic data, and `data-*` hooks;
   - cover every refusal code the contract lists.
6. **Page (GREEN):**
   - `PublicDigitLayout`, one `h1`;
   - shared components only (`Button`, `Card`, `EmptyState` with `headingLevel`, `Modal`, `Input`, `StatusBadge` with a translated `label`).
7. **Texts:** `locales/pages/<context>/{en,de,np}.json`, registered in `i18n.js` like `reference-geography`. `tests/js/Architecture/LocaleKeyCompleteness.spec.js` checks the keys automatically.
8. **Checks and closing:**
   - full suite, `npm run design-check` (≤ 91), `vite build --outDir <scratch>`, browser at 375 / 768 / 1280 px;
   - a guide, the backlog, one commit.

## How it works (patterns to use)
**Reads:** props only. No `fetch` or `axios` on an Inertia page. Filters and dates are GET navigations:
```js
import { router } from '@inertiajs/vue3'
router.get(props.urls.self, { date }, { preserveState: true, preserveScroll: true })
```

**Writes:** `useForm`, so the errors bag and processing state come for free:
```js
import { useForm } from '@inertiajs/vue3'
const form = useForm({ effective_date: '' })
form.post(props.urls.resign, { preserveScroll: true })   // success: flash; refusal: form.errors
```
The URLs come **from the props** (as M1 passes `url`/`latestUrl`). A page then needs no Ziggy name, and can't build a link the backend didn't offer.

**Refusals:** the backend sends existing code strings (e.g. `not_authorised`, `scheduled_resignation_already_pending`, `BOUNDARY_NOT_CLOSED`). The page maps each code to a translated sentence in one place (`RefusalNotice`, planned for F2), with `role="alert"`. **An unknown code falls back to a generic "could not be completed" text and is never hidden.** The page never re-implements the rule behind a code.

**"Not shown" is not "not a member":** a coverage refusal (`BOUNDARY_NOT_CLOSED`, `SOURCE_NOT_LEDGER`, `CROSS_ORGANISATION`) renders "can't be shown at the moment", never a negative answer (K-5).

**Acts shown only when offered:** a button for resign, renew, … appears only when the props say the act is available. Never derive it from roles or dates in Vue.

## Testing
- **The spec per page** covers rendering of the contract, empty and refusal states, all three languages, heading outline and `aria-hidden` icons.
- **Guards** in `tests/js/Architecture/`:
  - locale key completeness;
  - import boundaries (`Pages/Membership` may not import `Pages/Organisations`);
  - theme colours (only shades defined in `@theme`; see PBDIGIT-363).
- **Browser:** until real data exists, use a scratch Vite preview with synthetic props (guide 36 recipe). Never use the development database.

## Address, committee, invitation: boundaries for screens (PBDIGIT-367)
The full assessment is `docs/publicdigit/architecture/reviews/2026-11-16-frontend-integration-assessment-address-committee-invitation.md`. Rules a screen must follow:

| Concept | Owner (decision) | The frontend must never… |
|---|---|---|
| Address of a person | Organisation, the organisation-local person profile (D-101) | store it on the platform user, or treat it as Identity data (D-102) |
| Official place | Reference Geography (lookup is "a suggestion only") | treat a lookup result as a placement (D-79, D-80) |
| Unit and belonging | Organisation, by individual act (D-79, D-114) | move a member because of an address |
| Committee, offices | Governance (D-144) | compute eligibility or jurisdiction (legacy path-prefix logic is non-conforming) |
| Invitation | Identity claim, which grants nothing (D-196) | show an invitation, binding or acceptance as membership |
| Admission | Membership, by an authorised body (D-2, D-149) | infer who may admit |

**Outcome states stay distinct on screen:** invited · bound · applied · admitted · in force. Only the backend moves a person from one to the next.

**Decided by the Principal (2026-11-16):**
- **P-10:** accepting an invitation is the person's declaration or binding, never admission. An invitation screen must therefore end at "bound", and the admission is shown only when Membership reports it.
- **P-14:** no screen for these flows before its contract exists.

## Pitfalls
- **Building on the legacy membership pages.** `Pages/Organisations/Membership/*` use the legacy `Member` model (statuses such as `expired`, `archived`). The new ledger has no such states; standing is intervals. Keep them apart (assessment: "don't extend legacy pages into the new model").
- **Personal data in shared props or a store.** Self-view data is per-request page props only (PBDIGIT-339).
- **Exclusion and annulment buttons.** Never: they arrive from Governance by push (D-257).
- **Colour-only status.** Every badge carries text.
- **Undefined colour shades** (`danger-700`, `success-50`, …) produce no CSS until PBDIGIT-363 is decided.

## Traceability
PBDIGIT-365 · frontend baseline §4 · guide 36 (M1) · consumer requirements 2026-11-16 · plan `docs/plans/20261116-1012-frontend-membership-geography-plan.md`.
