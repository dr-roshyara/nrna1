# 01 Frontend quality CI workflow (PBDIGIT-377)

**Origin:** PBDIGIT-377, approved by the Principal (option A), 2026-11-16 · **File:** `.github/workflows/frontend-quality.yml` · **Test:** `tests/js/Tooling/frontendQualityWorkflow.spec.js`

## What it checks
| Step | Command | Fails when |
|---|---|---|
| PHP packages | `composer install --no-interaction --no-progress --prefer-dist --no-scripts` | Composer fails. **Needed because the build imports Ziggy from `vendor/tightenco/ziggy`** (`resources/js/app.js`) |
| npm packages | `npm ci --legacy-peer-deps` | `package-lock.json` and `package.json` disagree |
| Type-check + lint | `npm run quality:ratchet` | **any diagnostic fingerprint is above** `scripts/frontend-quality/baseline.json`, the baseline is missing or of another version, or a tool crashed (exit 2) |
| Design system | `npm run design-check -- --strict` | violations exceed the threshold in `scripts/design-rules.json` (`current_threshold`: 150; today 91). **Without `--strict` the script never fails** |
| Build | `npm run build` | `vite build` fails |
| Integrity | `git diff --exit-code -- scripts/frontend-quality/baseline.json package-lock.json` | a step changed the baseline or the lockfile |

## When it runs
- On a **push** or **pull request** to `main` or `postgressql`, the same branches as the merge gate.
- Work branches (for example `election-flow-updated`) are checked when a pull request to those branches is opened.
- **Permissions:** `contents: read` only. No secrets, no external service.

## Versions
- **Node `24.16.0`** (pinned in the workflow; the version verified locally), npm from that Node (11.13.0), npm cache via `actions/setup-node`.
- **PHP `8.3`** via `shivammathur/setup-php@v2`, as the other workflows.
- The repository has no `.nvmrc` or `engines`. **The workflow is the only place Node is pinned.**

## Run the same checks locally
```bash
npm ci --legacy-peer-deps                    # rebuilds node_modules from the lockfile
npm run quality:ratchet                      # expect: "OK: no fingerprint is above its baseline"
npm run design-check -- --strict             # expect: "All checks passed! (N violations, threshold: 150)"
npx vite build --outDir /tmp/build-check     # locally, NOT `npm run build`: it rewrites the tracked public/build
git diff --exit-code -- scripts/frontend-quality/baseline.json package-lock.json
npx vitest run tests/js/Tooling/             # the workflow and ratchet tests
```

## Investigating a failure
- **Ratchet "FAILED: errors added":** the lines name tool, file, `[rule or TS code + message]` and `before -> after`. Fix the new error. **Never raise the baseline.** If you fixed errors, `node scripts/frontend-quality/ratchet.mjs --shrink` locally, then commit the smaller baseline.
- **Ratchet exit 2:** a missing or foreign baseline, or a tool that did not run. Read the message; never re-create the baseline (`--init` refuses).
- **Design check FAIL:** the listed rules; use the design-system components and tokens (`.claude/UI_GUIDELINES.md`).
- **`npm ci` fails:** `package.json` changed without `package-lock.json`. Reinstall locally and commit both.
- **Integrity step fails:** a script wrote to the baseline or the lockfile. Find the step; CI must never change them.

## What it deliberately does NOT check yet
- **The Vitest suite:** 4 known Election failures (6 files) would make every run red. They are tracked separately; add `npx vitest run` when they're fixed or quarantined.
- **Design check below 150:** the threshold is existing policy (`scripts/design-rules.json`); lowering it is a separate decision.
- **The Vite peer conflict** (`laravel-vite-plugin` 2.1.0 wants Vite 7): worked around with `--legacy-peer-deps`, not solved.

## Administrator instructions (GitHub)
1. **Actions must be enabled** for the repository (*Settings → Actions → General*). Nothing else is needed for the job to run.
2. **To make a failing check BLOCK merging:** add the status check **`Frontend Quality / frontend-quality`** as *required* in the branch protection rule for `main` (and `postgressql`), under *Settings → Branches*. Without that, a red run is visible but does not block.
3. No secrets or variables are needed.

## Evidence (2026-11-16)
- **TDD:** the workflow spec, RED 10/10 (no file) → GREEN 10/10; a deliberate `continue-on-error` and a non-strict design check were caught (2 tests), then reverted.
- **Syntax:** `yamllint` and PyYAML pass. **`actionlint` is not installed** (fetching its binary needs approval), so action inputs were checked by the spec, not by actionlint.
- **Local run of the steps:** `npm ci` OK (lockfile unchanged); ratchet OK (35 / 1,582, equal to the baseline); design check strict OK (91 ≤ 150); build OK (to a scratch folder); integrity OK.
- **No GitHub Actions run yet:** nothing has been pushed. The first real run happens on the first push or pull request to `main` / `postgressql`.
