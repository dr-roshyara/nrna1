# PBDIGIT-355: Frontend M1: read-only Reference Geography explorer

**Status:** IMPLEMENTED, FIXED (F1–F4) AND AUDITED, **awaiting the Principal's acceptance (EP-02); not Done** (2026-11-16; this line said "DONE" before the acceptance; corrected) · history: (implementation complete 2026-11-15; **merged into `election-flow-updated` (`fa63f3ad0`) and pushed**, as of 2026-11-16; **the Principal's acceptance (EP-02) pending; the real-browser check at desktop and mobile widths pending**; created 2026-11-15; plan approved by the Principal 2026-11-15, "Approve as planned") · **Context:** Reference Geography (delivery only) · **Kind:** frontend vertical slice · **Session:** B (frontend)

## Why

Reference Geography's published read contract (`GeographyReadModel`, G-5a, accepted) is the only new-architecture capability that is built, accepted and safe to show. It has no web entry point. M1 makes it visible to signed-in users, read-only, and sets the frontend pattern later screens follow:
- typed page data;
- an "as officially known at" banner;
- display names per language;
- backend refusals shown clearly.

## Scope (approved)

- Three read-only routes under `auth`:
  - `GET /geography` closes the publication boundary once and redirects to the current position;
  - `GET /geography/k/{position}` lists the top-level places;
  - `GET /geography/k/{position}/places/{unitId}` shows one place and its children.
  - The optional `?date=` is the valid date and defaults to today.
- **The controller depends only on `GeographyReadModel`** (Application\Published).
- **The pinned pages use `knowledgeAt(position)` only**, so browsing never writes.
- The frontend locale `np` is mapped to the language code `ne`. A platform-fallback name is labelled, never shown as a translation.
- Pages `ReferenceGeography/Explorer.vue` and `Place.vue`, the `KnownAtBanner` component, and typed page data, in `PublicDigitLayout`.
- Empty state: "No official geography has been published yet."

## Not in scope

- write routes;
- legacy geography screens;
- a header link;
- clutter cleanup;
- Membership;
- Identity, Organisation, Governance;
- public (signed-out) access;
- any change to the Geography contract.

**Stop condition:** if the top-level places cannot be derived reasonably through the existing contract, stop and report. Do not change the contract.

## Acceptance criteria

- Only published facts are shown; a draft or unpublished revision never is.
- An empty publication shows the empty state.
- Names appear in en/de/ne, with the fallback marked.
- Parents and children are shown and can be navigated.
- The pinned pages leave the publication clock unchanged.
- The existing architecture guards pass.
- Vitest covers the pages.
- The design check stays at or below the baseline of 91 violations.
- A developer guide is written.

## Progress

- **Step 1 (web adapter) DONE 2026-11-15:**
  - 10 feature tests;
  - 4 mutants, all killed;
  - Geography suite 170 passing;
  - guards pass;
  - guide `developer_guide/reference_geography/34_m1_web_explorer_adapter.md`.
- **Stop condition reached:** 1,250 places took about 6 s per page, growing linearly, because the contract had no top-level query.
- **Step 1b DONE 2026-11-15** (the Principal: "Extend the contract"):
  - the published queries `topLevelAt` and `childrenInAnySchemeOf`, plus a batched `slotsOfKind`;
  - place page 0.06 s, explorer 1.79 s;
  - mutants E, F and G killed;
  - guide 35.

  **The story's scope now includes this additive contract change** (it replaces "any change to the Geography contract" under "Not in scope", by the Principal's decision).
- **Step 2 (pages) DONE 2026-11-15:**
  - Vitest 10 passing; mutants H and I killed;
  - design check 91 (the baseline);
  - the production build is fine;
  - guide 36, which includes the administrator notes.
- **Step 3 (closure) DONE 2026-11-15:**
  - the full isolated cluster passes (455 tests, all PostgreSQL suites);
  - Geography unit tests: 315 passing;
  - full unit run: 0 failures involve Reference Geography (the run had no local test database).
  - Evidence: `…/2026-11-15-pbdigit355-step3/`.
- **Limitation:** responsiveness wasn't measured in a browser. The branch isn't pushed or merged.
- **2026-11-15: merged by the Principal** into `election-flow-updated` (`fa63f3ad0`). **Merging isn't acceptance.**
- **Manual acceptance test: PREPARED, NOT RUN.**
  - Guide: `docs/publicdigit/testing/manual/2026-11-15-m1-geography-explorer-manual-test-guide.md`.
  - **The local database has no published geography** (position 0), so T03–T07 are BLOCKED there; the others can be run.
  - **The stale local route cache must be cleared first** (`php artisan route:clear`).
  - **The Principal's acceptance (EP-02) is still open.**
- **2026-11-16: browser check and fixes.**
  - Done in Chrome via the Claude in Chrome extension.
  - **Live app:** explorer only (no published data).
  - **Place page:** a scratch preview with synthetic data.
  - **Findings:** F1 (long values overflowed on phones: 667 px at 375), F2 (17 px links), F3 (the back arrow was read aloud), F4 (place names didn't look like links).
  - **All four fixed test-first:** commits `99fdd1642`, `4fd091606`, `2ad1a911f`. M1 Vitest 15/15. Guide 36 decisions 7–10.
- **2026-11-16: accessibility and browser acceptance audit** (Principal's directive; guide 36, "Accessibility and browser acceptance audit").
  - **M1 itself: no open accessibility finding.** Keyboard reach, order and visible focus are fine. Headings, landmarks, `lang` and link names are fine. Contrast: no failures (lowest 4.83:1). Responsive at 375 / 768 / 1280 × en/de/np: no overflow. Firefox renders it correctly.
  - **Outside M1, reported for a decision (not fixed):**
    - K1: no focus move or announcement after Inertia navigation (app-wide);
    - S1: `EmptyState` uses `h3` (shared);
    - L1–L5: shared header and footer (two `h1`s, an unnamed newsletter field, `#` links, no skip link, an invisible focus stop).
  - **Regression on `c96b6425f`:**
    - M1 15/15 and header 12/12 pass;
    - the full suite has 299 pass / **4 fail** / 3 skipped; the 6 failing Election files are identical to the recorded baseline, so they existed before M1;
    - design check 91; the production build succeeds.
  - **Not tested:**
    - real place pages: **blocked until geography is published**;
    - a real screen-reader listening session (Orca present but can't be operated or heard by this session);
    - Safari;
    - language switching in the live app.
- **Status:** IMPLEMENTED, FIXED AND AUDITED; **awaiting the Principal's acceptance (EP-02).** M1 is **not** Done before that decision.

## Plan

`docs/plans/20261115-1200-frontend-m1-reference-geography-explorer-plan.md`
