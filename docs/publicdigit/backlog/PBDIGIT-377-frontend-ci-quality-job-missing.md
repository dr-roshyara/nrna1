# PBDIGIT-377: No CI job runs any frontend check (tests, ratchet, build)

**Status:** **DONE (2026-11-16)**: implemented and locally validated, approved by the Principal (option A). **A first GitHub Actions run is still to be observed** (nothing pushed). Making it merge-blocking needs a GitHub branch-protection setting (guide, administrator instructions). · **Context:** frontend toolchain / CI · **Found by:** Session B, PBDIGIT-376 verification

## Finding (verified)
- **All seven workflows are PHP-only:** `architecture-ratchet`, `greenfield-merge-gate`, `greenfield-quality-tier`, `knowledge-lint`, `membership-architecture`, `regression-detector`, `role-permission-verification`. None sets up Node or runs `npm`, Vitest, the design check, the type/lint ratchet or `vite build`.
- **So no frontend regression is blocked by CI.** The local Git hooks were inactive at the time (no `core.hooksPath`).
  - *Update 2026-11-16:* the `npm ci` run during this story's local validation executed `prepare` → `husky` and **switched them on** (`core.hooksPath=.husky/_`).
  - **Effects:** the pre-commit `lint-staged` (it left this story's committed file byte-identical) and a post-commit line appended to `engineering/verification/observations/test-presence.jsonl`.
  - **Whether the hooks stay on is a Principal decision.**
- **No Node version is pinned** (no `.nvmrc`, no `engines`). The local verification used Node 24.16.0 and npm 11.13.0.

## Proposal (smallest change; not implemented)
One new workflow, `.github/workflows/frontend-quality.yml`, on pull requests and pushes to the branches the merge gate already uses (`main`, `postgressql`):
1. `actions/setup-node` with a pinned version (Node 24 is proposed, matching local), npm cache.
2. `npm ci --legacy-peer-deps` (the lockfile; the flag is needed while the Vite peer conflict stands, see PBDIGIT-376 "Found").
3. `npm run quality:ratchet`, which **fails the job on any new type or lint error**.
4. **Optional:** `npm run design-check` and `npx vite build --outDir <tmp>`.
5. **Vitest is NOT included** until the 4 known Election failures are fixed or quarantined; otherwise the job would always be red.

## Resolution (2026-11-16)
- **The workflow:** `.github/workflows/frontend-quality.yml`.
  - **Triggers:** push and pull request to `main` and `postgressql`.
  - **Settings:** `contents: read`; timeout 20 min.
  - **Steps:** PHP 8.3 and `composer install --no-scripts` (the build imports Ziggy from `vendor/`); Node 24.16.0 and `npm ci --legacy-peer-deps`; `npm run quality:ratchet`; `npm run design-check -- --strict`; `npm run build`; a `git diff --exit-code` on the baseline and the lockfile.
- **TDD:** `tests/js/Tooling/frontendQualityWorkflow.spec.js`, RED 10/10 → GREEN 10/10; a deliberate bug was caught (2 tests).
- **Validation:** yamllint and PyYAML pass; **actionlint not available**.
- **Local run:** npm ci, ratchet (35 / 1,582), strict design check (91), build and integrity all pass.
- **Suite:** 435 pass / 4 known Election fails / 3 skipped.
- **Found:**
  - **Without `--strict` the design check never fails** (`exit_on_fail: false`), and its threshold is 150 against 91 today. Recorded, not changed.
  - **The build needs Composer** (Ziggy).
- **Guide:** `developer_guide/frontend-quality/01_frontend_quality_ci.md`.

## Decision for the Principal (taken: A)
**Add the workflow** (A, recommended) · **pin the Node version first** (B) · **leave CI unchanged** (C: the ratchet stays a local, manual gate).

## Traceability
PBDIGIT-376 · `.github/workflows/*` · guide `developer_guide/frontend/01` §"Type check, lint and the quality ratchet".
