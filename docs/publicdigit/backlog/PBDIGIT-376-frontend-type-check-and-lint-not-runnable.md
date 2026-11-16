# PBDIGIT-376: The frontend type check and lint commands cannot run

**Status:** **DONE (2026-11-16)**: option A implemented, on the Principal's approval ("I accept the recommendations": "I recommend approving the repair") · **Context:** frontend toolchain · **Kind:** quality gate missing · **Found by:** Session B, PBDIGIT-375

## Finding (verified)
- **`npm run type-check` (`vue-tsc --noEmit`) crashes before checking anything:**
  - the error is `ERR_PACKAGE_PATH_NOT_EXPORTED`: `./lib/tsc` is not exported by `typescript`;
  - installed: **typescript 7.0.2** (not a direct dependency in `package.json`) and **vue-tsc 3.2.7**.
- **`npm run lint` (`eslint resources/js --ext .js,.vue`) fails:**
  - "ESLint couldn't find an eslint.config.(js|mjs|cjs) file";
  - installed: **eslint 10.2.1**. The repository has only `.eslintrc.json` (the old format, unsupported since ESLint 9).
- **Effect:** no `.vue`/`.ts` file has a type or lint gate. Errors are caught only by Vitest and the Vite build.

## Options (Principal decides)
- **A (recommended): restore both gates.**
  - Add a direct `typescript` devDependency in a version `vue-tsc` 3 supports (5.x).
  - Migrate `.eslintrc.json` to `eslint.config.js` (flat config) with the same rules.
  - Then record the existing error baseline (expected to be large) as a ratchet, like the design check, so new code adds no errors.
- **B:** pin ESLint 8 and TypeScript 5 (fewer changes, older tools).
- **C:** leave as is and rely on tests and the build.

## Resolution (option A)
**TDD:**
- the ratchet's pure functions were written test-first: `tests/js/Tooling/qualityRatchet.spec.js`, RED (module missing) → GREEN 7/7;
- the gate was then proven on real tools: a deliberate type error plus an unused variable in a clean file failed both ("0 -> 1"), exit 1; reverted, exit 0.

**Dependencies** (`npm install --save-dev --legacy-peer-deps`):
- `typescript ~5.9.3` (was an indirect 7.0.2);
- `@eslint/js ^10.0.1`, `globals ^17.14.0`, `typescript-eslint ^8.72.2`;
- `vue-eslint-parser ^10.4.1`: it was an auto-installed peer that `--legacy-peer-deps` dropped; it resolved to 10.4.2, a patch.
- **Lockfile check:** no other existing package changed version. 19 packages were added; the 20 platform binaries of TypeScript 7 were removed.

**Config:**
- `tsconfig.json` (new; `allowJs` on, `checkJs` off, so JavaScript components don't raise TS7016);
- `eslint.config.js` (new; the rules are those of the removed `.eslintrc.json`, unchanged).
- `package.json` script `quality:ratchet`.

**Baseline** (`scripts/frontend-quality/baseline.json`):
- vue-tsc 35 errors in 9 files; ESLint 1,582 errors in 207 files.
- **None in the Reference Geography files.** Four legacy files touched earlier in this session (header, voter import, import tutorial, organisation participants) carry older errors.

**Checks:** suite 417 pass / 4 baseline fails / 3 skipped; design check 91; build succeeds.

## Verification and strengthening (2026-11-16, Principal review)
**The confirmed weakness:** the v1 ratchet compared error **counts** per file, so a new error replacing an old one passed.

**The fix (test-first; spec 7 → 15, RED on the missing functions → GREEN):**
- per-diagnostic **fingerprints** with multiplicity; baseline version 2;
- a fail-safe for a missing baseline, a wrong version, a tool crash and non-JSON ESLint output;
- `--init` refuses whenever a baseline was ever committed;
- `--migrate-v1` refuses any per-file rise.

**On real code:**
- **migration:** totals unchanged at 35 / 1,582;
- **a same-count replacement in `PublicDigitHeader.vue` was caught** (exit 1), then reverted (exit 0).

**Config verified:** ESLint rules carried over unchanged (`--print-config`); the type-check scope is 479 `resources/js` files, no worktrees.

**CI:** no workflow runs any frontend check. That is **PBDIGIT-377** (proposal, needs approval).

**Checks:** suite 425 pass / 4 baseline fails / 3 skipped; design check 91; build succeeds.

## Found, not changed
- **A peer conflict that already existed:** `laravel-vite-plugin` 2.1.0 requires `vite ^7`; the project has `vite ^6.4.3`. Every `npm install` needs `--legacy-peer-deps`. That is a separate decision (upgrade Vite, or pin the plugin).
- **The old errors themselves** (1,582 / 35) are left to pay down per file with `--shrink`.

## Traceability
PBDIGIT-375 · frontend baseline (quality gates) · guide `developer_guide/frontend/01` §Testing.
