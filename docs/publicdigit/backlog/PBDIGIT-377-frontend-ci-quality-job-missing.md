# PBDIGIT-377: No CI job runs any frontend check (tests, ratchet, build)

**Status:** OPEN (2026-11-16); **APPROVED by the Principal (option A, 2026-11-16)**: implementation is the next separate step · **Context:** frontend toolchain / CI · **Found by:** Session B, PBDIGIT-376 verification

## Finding (verified)
- **All seven workflows are PHP-only:** `architecture-ratchet`, `greenfield-merge-gate`, `greenfield-quality-tier`, `knowledge-lint`, `membership-architecture`, `regression-detector`, `role-permission-verification`. None sets up Node or runs `npm`, Vitest, the design check, the type/lint ratchet or `vite build`.
- **So no frontend regression is blocked by CI.** The local Git hooks are inactive too (`.husky` is not executable; no `core.hooksPath`).
- **No Node version is pinned** (no `.nvmrc`, no `engines`). The local verification used Node 24.16.0 and npm 11.13.0.

## Proposal (smallest change; not implemented)
One new workflow, `.github/workflows/frontend-quality.yml`, on pull requests and pushes to the branches the merge gate already uses (`main`, `postgressql`):
1. `actions/setup-node` with a pinned version (Node 24 is proposed, matching local), npm cache.
2. `npm ci --legacy-peer-deps` (the lockfile; the flag is needed while the Vite peer conflict stands, see PBDIGIT-376 "Found").
3. `npm run quality:ratchet`, which **fails the job on any new type or lint error**.
4. **Optional:** `npm run design-check` and `npx vite build --outDir <tmp>`.
5. **Vitest is NOT included** until the 4 known Election failures are fixed or quarantined; otherwise the job would always be red.

## Decision for the Principal
**Add the workflow** (A, recommended) · **pin the Node version first** (B) · **leave CI unchanged** (C: the ratchet stays a local, manual gate).

## Traceability
PBDIGIT-376 · `.github/workflows/*` · guide `developer_guide/frontend/01` §"Type check, lint and the quality ratchet".
