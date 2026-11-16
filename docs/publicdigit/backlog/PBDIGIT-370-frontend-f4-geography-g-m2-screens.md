# PBDIGIT-370: Frontend F4, Reference Geography G-M2 screens

**Status:** **DONE (2026-11-16): implementation scope, all four slices.** Principal acceptance pending; production use is gated by Session A's P-1, P-3 and PBDIGIT-359. · **Context:** Reference Geography (read-only explorer) · **Session:** B (frontend) · **Consumes:** PBDIGIT-369 (Session A, `2ca91c381`; guide 38) · **Request:** PBDIGIT-365 (G-M2)

## Scope (Principal F4 instruction; D-263 … D-265)
| Slice | Contract | Status |
|---|---|---|
| F4.1 Search | `geography.search` → `ReferenceGeography/Search` | **DONE 2026-11-16** |
| F4.2 Publication history | `geography.publications` → `ReferenceGeography/Publications` (`entries[]`, `nextAfter`) | **DONE 2026-11-16** |
| F4.3 Publication and D-90 approval status | `geography.publication` → `ReferenceGeography/Publication` (`entry`, `approval`) | **DONE 2026-11-16** |
| F4.4 A place's publications | `geography.place` new props `publications[]`, `publicationsMore`, `publicationsUrl` | **DONE 2026-11-16** |

**Out of scope:**
- the date picker (Q-F7, open);
- any write UI;
- any link to address, unit or committee (D-79, D-80, D-147).

## Acceptance (per slice)
- RED → GREEN with the contract's real shapes;
- en/de/np;
- one `h1`, labelled controls, text over colour;
- full suite without new failures; design check ≤ 91; build succeeds;
- browser at 375/768/1280 px;
- guide `developer_guide/frontend/04` updated.

The story is Done when all four slices are.

## Progress
- 2026-11-16: **F4.1 search DONE.**
  - **Files:** `Components/ReferenceGeography/PlaceSearchForm.vue` (new), `Pages/ReferenceGeography/Search.vue` (new), the Explorer carries the form, types `MatchQuality`/`SearchMatch`/`SearchPageProps`, `search.*` texts in en/de/np.
  - **Tests:**
    - `Search.spec.js` 17 tests: RED (module missing) → GREEN 16, plus 1 more after the browser check (the name didn't look like a link, so it now uses `PlaceLabelText link`);
    - 2 deliberate bugs caught (raw quality code: 3 tests; wrong position: 2 tests);
    - the M1 spec needed `useForm` and `ziggy-js` mocks (no assertion changed).
  - **Checks:** suite 382 pass / 4 fail (the known Election baseline, 6 files) / 3 skipped; architecture guards green; design check 91; build succeeds. Headless Firefox (synthetic): 375 px np, 768 px de, 1280 px en, and 375 px empty with a backend error.
  - **Contract check:** guide 38 and the code agree. The pinned pages answer **404** for an unavailable position; only `/geography` can give 503 (`GeographyExplorerController::pinned`, `entry`).
  - **Limitation:** validation messages are Laravel's server texts, shown as received.

- 2026-11-16: **F4.2–F4.4 PAUSED** by the Principal's later instruction: "implement a separate Geography Explorer capability only when I explicitly authorise that work". This narrows the earlier authorisation. F4.1 stays done. Resume on explicit authorisation.

- 2026-11-16: **Resumed** on the Principal's explicit authorisation of F4.2–F4.4. Repository at `52b80c089`; the G-M2 code is unchanged since `2ca91c381`.
- 2026-11-16: **F4.2 history DONE.**
  - **Files:** `PublicationEntryCard.vue` (new, reused by F4.3), `Publications.vue` (new), the publication types, `publications.*` and `claimKind.*` texts in en/de/np.
  - **Tests:** spec 11 tests, RED (module missing) → GREEN 11; 2 deliberate bugs caught (next page ignoring `nextAfter`; raw notice code).
  - **Checks:** suite 393 / 4 baseline; design check 91; build succeeds. Firefox (synthetic): 375 px np, 768 px de, 1280 px en.
- 2026-11-16: **F4.3 publication and approval status DONE.**
  - **Files:** `Publication.vue` (new), the card's `titled` prop, approval types, `publication.*` texts in en/de/np.
  - **Tests:** spec 9 tests, RED (module missing) → GREEN 9; 2 deliberate bugs caught (raw status; event link to the wrong publication), failing 5 tests.
  - **Checks:** suite 402 / 4 baseline; design check 91; build succeeds. Firefox (synthetic): 375 px np, 768 px de, 1280 px en, and 1280 px for a notice.
- 2026-11-16: **F4.4 a place's publications DONE.**
  - **Files:** Place page section, types, `place.publications*` / `publications.kindNotice` texts.
  - **Tests:** spec `PlacePublications.spec.js` 8 tests, RED 8/8 (the behaviour was missing; the page existed) → GREEN 8; 1 deliberate bug caught (a status shown for a notice); the 14 M1 tests are unchanged and green.
  - **Checks:** suite 410 / 4 baseline; design check 91; build succeeds. Firefox (synthetic): 375 px np, 768 px de, 1280 px en, and 1280 px empty.
- **Story DONE (implementation):** F4.1–F4.4 are complete. Production data still needs Session A's P-1, P-3 and PBDIGIT-359. The date picker (Q-F7) stays open and outside this story.
- 2026-11-16: **Re-verified** (PBDIGIT-375).
  - **Shapes:** the fixtures equal Session A's asserted shapes; the Place filled and empty cases are already covered (no duplicate test).
  - **Checks:** geography and locale 62/62; suite 410 / 4 baseline; design check 91; build succeeds.
  - **Not runnable:** type check and lint (PBDIGIT-376).
  - **Still pending:** Principal acceptance.

## Traceability
PBDIGIT-369 · PBDIGIT-365 · D-79, D-80, D-147, D-263 … D-265 · guide `developer_guide/frontend/04_geography_g_m2_screens.md`.
