# 06. Tests that do not load, and specs that go stale (PBDIGIT-392)

**Purpose:** how a frontend test file can fail before running a single test, how the Election cases were corrected, and how to keep it from happening again.

**Where it fits:** Vitest (`vitest.config.js`, jsdom, `@vue/test-utils`) for `resources/js/**` and `tests/**`. A file that fails to load counts as **one failed file with 0 tests**, so its whole content silently stops protecting anything.

## The five load defects and their fixes

| Symptom in Vitest | Cause | Fix |
|---|---|---|
| `ReferenceError: Cannot access 'x' before initialization` | `vi.mock(…)` is hoisted above top-level declarations; its factory used a top-level `const x = vi.fn()` | `const x = vi.hoisted(() => vi.fn())` |
| `Failed to resolve import "@/Composables/…"` / `ENOENT …/Composables/…` | the folder is `resources/js/composables` (lowercase). Linux is case-sensitive; macOS and Windows often are not | use the real case. **Imports and `readFile` paths must match the folder exactly** |
| `Failed to resolve import "@/Shared/ShowCandidate"` (works in `npm run build`) | `vite.config.js` resolves `['.ts', '.tsx', '.js', '.vue', '.json']`; `vitest.config.js` did not | `vitest.config.js` now has the same `resolve.extensions`. **Keep the two lists identical** |
| `RollupError: Parse failure: The left-hand side of an assignment …` | `import.meta.env = {…}` is not valid JavaScript | `vi.stubEnv('NAME', 'value')` in `beforeEach`, `vi.unstubAllEnvs()` in `afterEach` |
| `_ctx.$t is not a function` / `reading 'locale'` | the component uses `$t` / `$i18n`; the mount has no i18n | `global: { plugins: [createI18n({ legacy: false, globalInjection: true, locale: 'en', messages: { en: {} } })] }` (keys render as themselves) |

## A test that loads is not yet a test that works
After a file loads, check that its tests can fail.
- **Mutation probe:** change the production line the test is about (temporarily), run the test, and expect a failure. Then **restore** it, and check that `git diff` on the production folders is empty.
- **The four probes used here:**
  - a wrong URL in `useElectionActions`;
  - `canDo` always true;
  - a hard-coded action string in `useElectionCapabilities`;
  - `v-if="canSuspend"` on the Suspend button.
- **Never make a file green by deleting, skipping or loosening its assertions,** and never change a threshold or baseline.

## Stale specs
A spec that never ran drifts away from its page. The two vote-casting specs (`tests/Frontend/CreateVotingform.spec.js`, `CreateVotingPage.spec.js`) now load but look for markup and props that changed months ago (`name="no_vote_option"` was removed in `7399090f6`). **Rewriting what such a spec asserts is a separate, owned story** (PBDIGIT-393), not part of making it load. Report the drift; don't "fix" the assertions to match whatever the page does now.

## Business behaviour encoded here: the Suspend button (D-330)
In `tests/js/Pages/Election/Management.spec.ts`:
- **Refused by the server:** when `stateMachine.capabilities.suspend.allowed` is false, the button is **visible and disabled**, and the reason is shown. `denial_detail` takes precedence over the generic label from `denial_reason` (e.g. `missing_role` → "Insufficient privileges for this action").
- **Allowed:** the button is enabled and no refusal text appears.
- **The page decides nothing:** `canSuspend` comes from the server-supplied state machine (`useElectionCapabilities`), and the server enforces the permission on `elections.suspend`.
- **Testing note:** with `shallowMount`, `ActionButton` is stubbed as a plain `<button>`, so read `(el as HTMLButtonElement).disabled`; there are no component props to read.

## Running
```bash
npx vitest run --cache=false resources/js/__tests__/composables/useElectionActions.test.ts \
  tests/js/Composables/useElectionCapabilities.spec.ts tests/js/Architecture/ElectionFrontendArchitectureTest.spec.ts \
  tests/js/Pages/Election/Management.spec.ts --exclude '.claude/**'
npx vitest run --cache=false --exclude '.claude/**' --exclude '**/node_modules/**'   # whole suite
```
**Expected today:**
- the four files above: all pass, except the one architecture finding (PBDIGIT-394);
- the two vote specs: 18 failures (PBDIGIT-393).

## Pitfalls
- **The `.claude/worktrees/**` copies** are collected unless excluded, and show duplicate failures.
- **`git diff` after a mutation probe:** a forgotten mutant is a production change. Always check the production folders afterwards.

**Traceability:** PBDIGIT-392 · D-330 · PBDIGIT-393 · PBDIGIT-394.
