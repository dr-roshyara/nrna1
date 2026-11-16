# PBDIGIT-376: The frontend type check and lint commands cannot run

**Status:** OPEN (2026-11-16), **needs Principal approval** (a dependency or tooling change) · **Context:** frontend toolchain · **Kind:** quality gate missing · **Found by:** Session B, PBDIGIT-375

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

## Not done
No dependency was changed (that needs approval).

## Traceability
PBDIGIT-375 · frontend baseline (quality gates) · guide `developer_guide/frontend/01` §Testing.
