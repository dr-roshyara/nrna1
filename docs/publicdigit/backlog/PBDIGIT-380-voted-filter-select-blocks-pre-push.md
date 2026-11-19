# PBDIGIT-380: The Voter Management "Voted" filter is a raw `<select>` and blocks every push

**Status:** **ACCEPTED (2026-11-19, D-329)**

| Stage | Date | Record |
|---|---|---|
| implemented test-first and visually verified | 2026-11-19 | evidence `docs/publicdigit/frontend/evidence/2026-11-19-pbdigit380/` |
| committed | 2026-11-19 | `9bb85c454`, on the Principal's instruction ("commit at end of each step") |
| **formally accepted by the Principal** | 2026-11-19 | **D-329** (decision record §11.179). Acceptance covers the collected evidence only; no screen-reader, Safari or live-frame certification is claimed | · **Context:** frontend (Election screen; shared design-system component) · **Session:** B · **Kind:** defect (quality-gate regression)
**Found by:** Session B, git-hooks impact review (`docs/publicdigit/architecture/reviews/2026-11-16-git-hooks-shared-clone-impact-review.md` §3); plan `docs/publicdigit/frontend/frontend-readiness-and-safe-work-plan.md` §8 step 1.

## Finding (verified)
- **The gate fails:** `scripts/component-audit.sh --strict` (pre-push gate 3 in `scripts/verify.sh`) reported raw `<select>` **16 > baseline 15**.
- **The cause:** the "Voted" filter in `resources/js/Pages/Elections/Voters/Index.vue`, added in `91716639a` (PBDIGIT-253) as a raw `<select>`.
- **The shared `Dropdown` could not replace it as it was:** its accessible name came only from a *visible* `label`, while the filter bar shows no visible labels. With no label it named the trigger ": Voted", a small defect of its own.

## Resolution (test-first)
1. **`Components/Dropdown.vue`:** a new optional `ariaLabel` prop. It supplies the trigger's and the listbox's accessible name when no visible label is shown; it is ignored when `label` is set. Visible-label behaviour is unchanged.
   - **RED:** `resources/js/Components/Dropdown.spec.js` failed 2 of 3: "expected ': Voted' to be 'Filter by voted: Voted'"; the listbox had no `aria-label`.
   - **GREEN:** 3/3.
2. **`Pages/Elections/Voters/Index.vue`:** the Voted filter is now `<Dropdown v-model="votedFilter" :items … aria-label="Filter by voted" size="sm" data-testid="voted-filter" @change="applyFilters">`. Options, request (`elections.voters.index` with `voted`) and server preselection are unchanged.
   - **RED:** `tests/Frontend/VoterManagementVotedFilter.spec.js` rewritten for the component (F-UI1, F-UI1b, F-UI2, F-UI4) failed 4 of 5; F-UI3 (the status filter) stayed green.
   - **GREEN:** 5/5.
   - **Mutant:** removing `@change="applyFilters"` makes F-UI2 fail (killed); restored.

3. **Found by the visual verification (2026-11-19), fixed test-first.** Both defects date from the component's creation (`1219e6413`); this story is its first live use.
   - **Keyboard selection was impossible:** the listbox `div` had no `tabindex`, so `focus()` failed silently, and `aria-activedescendant` named option ids that did not exist.
     - **Chrome:** after ↓ the focus stayed on the trigger; Enter only closed the list.
     - **Fix:** `tabindex="-1"` on the listbox; `id` per option.
     - **RED** 2 keyboard tests → **GREEN**.
   - **`size` was declared but never applied** (`size="sm"` gave 46 px beside 40 px selects).
     - **Fix:** `dropdown-trigger--sm` / `--lg`.
     - **RED** → **GREEN**.
   - **Without these fixes the story would have made the filter worse for keyboard users than the native `<select>`.**

## Visual verification (2026-11-19)
Evidence: `docs/publicdigit/frontend/evidence/2026-11-19-pbdigit380/` (README, screenshots, `report.json`, driver, SHA256SUMS). The real page and component ran in a Vite preview with synthetic data; Chrome headless was driven over the DevTools protocol, plus Firefox headless.
- **Layout at 375 / 768 / 1280 px:**
  - no sideways scroll;
  - the trigger stays in the filter bar, 39 px against 40 px selects;
  - the open list stays inside the viewport.
- **Keyboard:** Enter opens and moves focus into the list; ↓ ↓ Enter chooses "Voted" and reloads with `voted=voted`; the list closes and focus returns to the trigger.
- **Server preselection** "Not voted" in both engines. **No console errors.**
- **Not covered:** the live application frame, a screen reader, Safari.

## Verification (2026-11-17)

| Check | Command | Result |
|---|---|---|
| Full suite | `npx vitest run --cache=false --exclude '.claude/**' --exclude '**/node_modules/**'` | **439 passed**, 4 failed, 3 skipped (before: 435 / 4 / 3). The 4 failures and the 6 failing files are the pre-existing Election ones; none touches these files |
| Type and lint ratchet | `npm run quality:ratchet` | OK (35 / 1,582) |
| Design check | `npm run design-check` | 91 ≤ 150 |
| Component audit | `bash scripts/component-audit.sh --strict` | raw `<select>` **15 ≤ 15**; exit 0 when not hit by PBDIGIT-381 |
| Build | `npx vite build --outDir <scratch>` | built |
| Pre-push | `bash scripts/verify.sh` | gate 3 counts are all within baseline, but the gate is **flaky** (PBDIGIT-381) and failed in the run made |
| Browser | — | done 2026-11-19 (see "Visual verification") |
| **Re-run 2026-11-19** (after fixes 3) | same commands | suite **442 passed**, 4 failed, 3 skipped (the same pre-existing Election failures); ratchet OK; design 91; build OK; audit `<select>` 15 ≤ 15 (exit 141 once in 3 runs: PBDIGIT-381) |

## Acceptance criteria
- [x] raw `<select>` back to the baseline (15);
- [x] the Voted filter behaves as before (options, request, preselection) and keeps its accessible name;
- [x] the shared `Dropdown` has an accessible name without a visible label, with tests;
- [x] a visual check at 375 / 768 / 1280 px (2026-11-19), with keyboard operation;
- [x] committed (2026-11-19, on the Principal's instruction);
- [x] an explicit Principal acceptance act: **D-329** (2026-11-19).

## Found, not in scope
- **PBDIGIT-381:** the component-audit gate fails intermittently with exit 141 (SIGPIPE under `pipefail`).
- The audit's `<Dropdown>` usage counter reports 0. It apparently does not count a tag split over several lines (noted in PBDIGIT-381).

**Developer guide:** `developer_guide/frontend/05_shared_dropdown_in_filter_bars.md`.
**Traceability:** PBDIGIT-253 · `91716639a` · git-hooks review 2026-11-16 · `.claude/UI_GUIDELINES.md` (canonical components).
