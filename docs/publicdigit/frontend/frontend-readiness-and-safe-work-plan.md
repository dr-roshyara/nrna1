# PublicDigit frontend: readiness and safe-work plan (2026-11-17)

**Author:** Session B (frontend). **Status:** working plan. It decides nothing; it authorises nothing beyond the frontend defect work the Principal's instruction of 2026-11-17 allows.
**Verified at:** `election-flow-updated` @ `7684b6c5e`, by listing, reading and running the commands named below (results quoted).
**Placement:** the Principal named this path explicitly. `php scripts/doc-placement.php --scope=product-specific --domain=publicdigit` resolves to `docs/publicdigit` (exit 0); `frontend/` is a new subfolder under it.

## 1. Existing frontend architecture

| Part | Fact |
|---|---|
| Stack | Vue 3, Inertia 2, Tailwind 4 (colours only from `@theme` in `resources/css/app.css`), vue-i18n (en, de, np), Ziggy `route()`; TypeScript ~5.9.3 with `allowJs` (most code is still `.js`/`.vue` without `lang="ts"`) |
| Entry | `resources/js/app.js`; pages resolved by `import.meta.glob('./Pages/**/*.vue')`, so every `.vue` under `Pages/` is built |
| Size | `Pages/` 242 files; `Components/` 207; `Layouts/` 12; `composables/` 12; `types/` 4; `locales/` 283 |
| Layouts | the target shell is `PublicDigitLayout.vue` (skip link and focus via `shellAccessibility.js`, specs present); older `AppLayout`, `AdminLayout`, `ElectionLayout`, `NrnaLayout` … still used |
| Domain folders | `Pages/ReferenceGeography/*` (G-M1/G-M2); legacy `Pages/Organisations/*`, `Pages/Elections/*`, `Pages/Vote/*`, `Pages/Newsletter`, `Pages/Finance`, `Pages/Members` |

## 2. Shared components
- **Canonical design-system components** (`Components/index.js`): `Button`, `Card`, `Modal`, `Input`, `Dropdown`, `ProgressBar`, `StatusBadge`, `VerificationSeal`, `EmptyState`, `ToggleSwitch`.
- **Adoption is low.** `scripts/component-audit.sh` reports 82 component usages against 204 raw tags (28 %): `<Input>` 0 uses, `<Dropdown>` 0 uses; 91 raw `<button>`, 75 raw `<input>`, **16 raw `<select>`**, 22 raw `<textarea>`; 73 inline modal divs.
- **Domain components:** `Components/ReferenceGeography/*` (`PlaceSearchForm`, `PublicationEntryCard`), `Components/Election/*`, `Components/Geography/GeographyCascader.vue`, among others.
- **Debt:** 52 tracked `Components/<sha>.vue.txt` and `.md` copies restored on 2026-06-27 (`0b9876de0`). Not built; to be removed only with approval.

## 3. Tests and quality tooling (run today)

| Check | Command | Result today |
|---|---|---|
| Unit / component | `npx vitest run --cache=false --exclude '.claude/**' --exclude '**/node_modules/**'` | **435 passed, 4 failed, 3 skipped; 6 of 47 files fail** (unchanged from 2026-11-16) |
| Type + lint ratchet | `npm run quality:ratchet` | **OK** (vue-tsc 35 = baseline, eslint 1,582 = baseline) |
| Design check | `npm run design-check` | **91 ≤ 150, passes** |
| Component audit (pre-push gate 3) | `bash scripts/component-audit.sh --strict` | **FAILS: raw `<select>` 16 > baseline 15** → every `git push` is blocked |
| Guards | `tests/js/Architecture/{LocaleKeyCompleteness,FrontendImportBoundaries,ThemeTokens,FrontendLeftovers}.spec.js` + `known-frontend-gaps.json` (locale 6, import edges 4, undefined shades 23 / 602 uses), only shrinks | pass |
| CI | `.github/workflows/frontend-quality.yml` (ratchet, strict design check, build, integrity) | committed; **no GitHub run observed**; does **not** run the component audit or Vitest |

**The six failing files** are all in the **Election** area:

| File | Cause |
|---|---|
| `resources/js/__tests__/composables/useElectionActions.test.ts` | `vi.mock` hoisting error |
| `tests/Frontend/CreateVotingform.spec.js` | `@/Shared/ShowCandidate` not found |
| `tests/Frontend/CreateVotingPage.spec.js` | parse failure |
| `tests/js/Composables/useElectionCapabilities.spec.ts` | imports `@/Composables/…` but the folder is `composables` (**case defect**) |
| `tests/js/Architecture/ElectionFrontendArchitectureTest.spec.ts` | 2 tests |
| `tests/js/Pages/Election/Management.spec.ts` | 2 tests |

## 4. Previous frontend work and its status

| Item | Status | Evidence |
|---|---|---|
| PBDIGIT-370 Geography G-M2 screens (F4.1 … F4.4) | **implemented; backlog "DONE (implementation scope)"; Principal acceptance pending**; production use gated by D-267 P-1, P-3, PBDIGIT-359 | commits `99d70312a`, `d1f7f6778`, `1825a7c94`; specs under `Pages/ReferenceGeography/*.spec.js` pass |
| PBDIGIT-376 type check and lint ratchet | committed (`9478d062f`, `c924d0ad1`) | ratchet OK today |
| PBDIGIT-377 CI workflow | committed (`6a1618e4c`); no run observed; branch protection not set | — |
| PBDIGIT-366 participants pagination `v-html` (F1-2) | fixed | spec passes |
| PBDIGIT-364 translation gaps | **open**: step 1 done; 6 folders remain | debt register `locale: 6` |
| PBDIGIT-362 footer newsletter sign-up | DONE (option A) | backlog |

## 5. Defects and technical debt (frontend only)
1. **Pre-push gate blocked** by the 16th raw `<select>` (`Pages/Elections/Voters/Index.vue`, the "Voted" filter from `91716639a`, PBDIGIT-253). **← first task.**
2. Six failing Election test files (§3). Two are clear frontend defects: the `@/Composables` case and the missing `@/Shared/ShowCandidate`.
3. PBDIGIT-364: 6 locale folders with missing keys.
4. 23 undefined Tailwind shades used 602 times (PBDIGIT-363 debt register); classes for undefined shades produce no CSS.
5. Low component adoption (§2); 73 hand-made modals.
6. 52 stale `.vue.txt` copies in `Components/`.
7. Legacy pages live for the old membership, fee and newsletter models. **They are not to be extended** (decision brief G1-3 recommends a freeze).

## 6. Safe frontend work that can begin now
**Safe** = no business rule decided, no backend contract invented, no new feature screen:
- **S-1** the `<select>` regression (§5.1);
- **S-2** the Election test-load defects that are pure frontend (case-sensitive import; missing shared component, if it is a path error);
- **S-3** PBDIGIT-364 remaining locale folders;
- **S-4** undefined shades → defined semantic tokens, file by file, shrinking the register;
- **S-5** adopting `Dropdown` / `Input` / `Button` / `Modal` in existing screens where behaviour is unchanged, each with a spec;
- **S-6** loading, empty, error and refused states in existing screens. A refusal is never shown as "not a member" (D-73).

## 7. Blocked: missing contracts or Principal decisions

| Feature | Blocked by |
|---|---|
| new Membership application journey | accepted backend contracts; A-1, A-2, B-1, B-2, C-2 (decision brief R1) |
| "My membership" member area | no read contract for the UI (D-236) |
| Organisation screens (units, placement, transfers, directory) | Organisation S4 (not authorised) |
| Forum screens | S5 contracts; N-1, N-2, A-5, PBDIGIT-347 |
| Newsletter management (new model) | S6 contracts; legal basis [LQ] |
| Notification settings and inbox | N-1, N-2, A-5 |
| Finance member and admin screens | Finance not authorised (D-146, D-163) |
| Governance / committee workbench | S3 contracts (S3-1 not started) |

Each is Principal decision P-14: no feature screen before its backend contract.

## 8. Ordered plan
1. **S-1** `<select>` regression → unblocks `git push` (pre-push gate 3). Test-first.
2. **S-2** pure-frontend Election test-load defects (each a separate, small, test-first fix).
3. **S-3** PBDIGIT-364 locale folders.
4. **S-4** undefined shades, page group by page group.
5. **S-5 / S-6** component adoption and states in the screens members use most.
6. **Integration** of each backend contract as Session A delivers it (contract name and version, owning context, types, refusals, tests recorded per integration).
7. **New feature screens** only after their contracts and decisions are accepted.

**No step changes D-266 / D-269.**

---

## Update 2026-11-19 (Principal direction of 2026-11-19: "stabilise first, then develop incrementally against accepted business contracts")

### Test and quality results (run 2026-11-19, working tree with PBDIGIT-380)

| Check | Result |
|---|---|
| Vitest (`npx vitest run --cache=false --exclude '.claude/**' --exclude '**/node_modules/**'`) | **442 passed**, 4 failed, 3 skipped; 6 of 48 files fail. All failures are the pre-existing Election ones (below) |
| `npm run quality:ratchet` | OK (35 / 1,582) |
| `npm run design-check` | 91 ≤ 150 |
| `bash scripts/component-audit.sh --strict` | raw `<select>` 15 ≤ 15; **exit 141 in 1 of 3 runs** (PBDIGIT-381) |
| `npx vite build --outDir <scratch>` | built |

### PBDIGIT-380: visually verified, submitted for acceptance
- **The visual check found two defects in the shared `Dropdown`**, present since it was created, now fixed test-first:
  - no keyboard selection: the listbox could not take focus, and the active-option ids were missing;
  - the `size` prop was ignored.
- **Results at 375 / 768 / 1280 px**, in Chrome plus a Firefox check:
  - no sideways scroll, and the list stays in the viewport;
  - the full keyboard path works;
  - server preselection is correct.
- Evidence: `docs/publicdigit/frontend/evidence/2026-11-19-pbdigit380/`.

### PBDIGIT-381: correction presented, not implemented
`scripts/component-audit.sh:156` (SIGPIPE under `pipefail`, plus wrong per-line counts in the offender list). The exact two-line correction and its test-first plan are in the backlog item. **Waiting for authorisation.**

### Election test-loading defects: investigated, nothing changed
Only one of the six (row 6) needs a decision; the rest are test or config defects.

| # | File | Cause | Kind | Proposed fix |
|---|---|---|---|---|
| 1 | `resources/js/__tests__/composables/useElectionActions.test.ts` | the `vi.mock` factory uses the top-level `routerPostMock` (hoisting) | test defect | `vi.hoisted()` |
| 2 | `tests/js/Composables/useElectionCapabilities.spec.ts` | imports `@/Composables/…`; the folder is `composables` | test path (case) | correct the path |
| 3 | `tests/js/Architecture/ElectionFrontendArchitectureTest.spec.ts` (2 tests) | `readFile('Composables/useElectionCapabilities.ts')` → file not found (ENOENT; same case defect) | test path | correct the path; **whether its architecture rules then pass is unknown until run** |
| 4 | `tests/Frontend/CreateVotingform.spec.js` | the page imports `@/Shared/ShowCandidate` without `.vue`; `vite.config.js` resolves `['.ts','.tsx','.js','.vue','.json']`, `vitest.config.js` does not | test config ≠ build config | add the same `resolve.extensions` to `vitest.config.js` |
| 5 | `tests/Frontend/CreateVotingPage.spec.js:50` | `import.meta.env = {…}` is invalid syntax | test defect | `vi.stubEnv('VITE_SELECT_ALL_REQUIRED', 'no')` |
| 6 | `tests/js/Pages/Election/Management.spec.ts` (2 tests) | the test expects the Suspend button **hidden** when not allowed; the page (`Management.vue:324-334`) shows it **disabled, with the denial reason** | **behaviour disagreement** | **a decision for the Election owner**: which presentation is intended. Not a technical fix |

**Rows 1–5 change only tests or test configuration, never page behaviour.** Each would be a small test-first story. Row 6 must not be "fixed" by changing either side without that decision.

### Unresolved blockers
- **Principal:**
  - accept and commit PBDIGIT-380;
  - authorise PBDIGIT-381;
  - decide Election row 6;
  - remove the 52 stale `.vue.txt` copies? A reviewed removal proposal is still to be written; nothing deleted.
- **Contracts:** every new feature screen in §7 remains blocked (Principal decision P-14).

### Proposed next safe task
**Election test-loading rows 1–5** as one small story (tests and test config only), test-first per file.
- **Expected result:** 4 test files load again.
- **What it shows:** whether the architecture rules of row 3 actually hold.
- **Then:** PBDIGIT-364 (missing translations).
