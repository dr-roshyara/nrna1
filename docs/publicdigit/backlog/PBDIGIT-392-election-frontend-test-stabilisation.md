# PBDIGIT-392: Election frontend test stabilisation (test-loading defects; Suspend-button test per D-330)

**Status:** **ACCEPTED (2026-11-19, D-334)**

| Stage | Date | Record |
|---|---|---|
| 1. implementation completed (tests and test config only) | 2026-11-19 | this item, "The defects" |
| 2. evidence collected (mutation probes; before/after results) | 2026-11-19 | this item, "Proof" and "Results" |
| 3. committed | 2026-11-19 | `6aa1491ca` |
| 4. **Principal acceptance recorded** | 2026-11-19 | **D-334** (decision record §11.181). **Covers this item's work and evidence only, not the whole Election test suite**; PBDIGIT-393 and PBDIGIT-394 stay open |

**Context:** frontend tests (Election area) · **Session:** B · **Kind:** test and test-configuration defects · **Decisions:** D-330 · **Production code changed:** **none**

## The defects

| # | File | Defect (reproduced) | Correction |
|---|---|---|---|
| 1 | `resources/js/__tests__/composables/useElectionActions.test.ts` | `vi.mock` factory used a top-level `const` → "Cannot access 'routerPostMock' before initialization"; **0 tests ran** | `vi.hoisted(() => vi.fn())` |
| 2 | `tests/js/Composables/useElectionCapabilities.spec.ts` | imported `@/Composables/…`; the folder is `composables` → failed to resolve; **0 tests ran** | lowercase path |
| 3 | `tests/js/Architecture/ElectionFrontendArchitectureTest.spec.ts` | `readFile('Composables/useElectionCapabilities.ts')` → file not found (ENOENT) | lowercase path |
| 4 | `tests/Frontend/CreateVotingform.spec.js` | Vitest could not resolve `@/Shared/ShowCandidate` (no `.vue`); the build can, because `vite.config.js` lists `resolve.extensions` | the same `extensions` in `vitest.config.js`; plus the i18n instance the component needs |
| 5 | `tests/Frontend/CreateVotingPage.spec.js` | `import.meta.env = {…}` → parse failure | `vi.stubEnv` / `vi.unstubAllEnvs`; plus i18n |
| 6 | `tests/js/Pages/Election/Management.spec.ts` | (a) expected the Suspend button **hidden** when refused; **D-330 decides visible, disabled, with the reason.** (b) chose category `investigation`, a server-side legacy alias the page no longer offers, so the form never submitted | (a) three tests: refused → visible, disabled, reason; detail preferred over the generic label; allowed → enabled. (b) `administrative_review` |

## Proof that the corrected tests test something
Each probe was a temporary production edit, reverted afterwards (`git diff` empty for `resources/js/Pages` and `resources/js/composables`).
- **#1:** the mutant URL `complete-phase-MUTANT` → 1 test fails.
- **#2:** `canDo` always true → 8 tests fail.
- **#3:** the mutant `canDo('suspend')` (a hard-coded action string) → the guard fails.
- **#6:** the mutant `v-if="canSuspend"` (hide when refused) → both D-330 tests fail.

## Results

| | before (`46e5bc803`) | after |
|---|---|---|
| test files failing / total | 6 / 49 | **3 / 49** |
| tests passed / failed / skipped | 444 / 4 / 3 | **477 / 19 / 3** |

- **Old failures fixed:** 3 of 4 (architecture path; Management ×2).
- **Old failure remaining:** 1, the architecture guard finding `StateMachinePanel.vue:150` → **PBDIGIT-394**.
- **Newly visible (not newly introduced):** 18 = 9 + 9 in the two vote specs. They now load and run but are **stale against their pages** → **PBDIGIT-393**.
- **No previously passing test fails.**
- **Other checks:** ratchet OK (35 / 1,582); design 91; build OK; `scripts/verify.sh` exit 0.

**Commands:**
- `npx vitest run --cache=false --exclude '.claude/**' --exclude '**/node_modules/**'`
- `npm run quality:ratchet`
- `npm run design-check`
- `npx vite build --outDir <scratch>`
- `bash scripts/verify.sh`

## Acceptance criteria
- [x] the five files load and run their tests (#1–#5);
- [x] the architecture path case reads the intended file and still detects violations (mutant);
- [x] the Suspend tests encode D-330, with a mutant showing they fail if the button is hidden;
- [x] no production code changed; no assertion weakened, deleted or skipped; no threshold or baseline changed;
- [x] the remaining failures are explained and filed (PBDIGIT-393, PBDIGIT-394);
- [x] Principal acceptance: **D-334** (2026-11-19).

**Guide:** `developer_guide/frontend/06_test_loading_and_stale_specs.md`.
**Traceability:** report `docs/publicdigit/frontend/2026-11-19-session-b-frontend-status-report.md` §5 · D-330.
