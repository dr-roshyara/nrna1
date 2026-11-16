# Git hooks in the shared clone: impact review (2026-11-16)

**Status:** REVIEW and decision package by Session B. Read-only investigation; **no Git configuration or hook was changed.**
**Code state:** `election-flow-updated` @ `292947c0e` (Session A's S2-6b-2 is the newest commit).
**Trigger:** PBDIGIT-377's local `npm ci --legacy-peer-deps` ran `prepare` → `husky` and set `core.hooksPath=.husky/_`.

## 1. Business summary
Since 17:19 today, **every commit and push in this clone runs the repository's Git hooks, for every session.**
- **Commits are never blocked.** They may auto-fix staged JS/TS files and always add a line to a tracked observations file.
- **Pushes are blocked right now:** the pre-push design gate fails because of a regression from **2026-10-06** (one raw `<select>` too many in `resources/js/Pages`). The regression predates this session; nobody noticed it because the hooks were off.

## 2. Configuration evidence
- `git config --show-origin --get core.hooksPath` → `file:.git/config  .husky/_` (local to this clone; not committed).
- `package.json`: `"prepare": "husky"`. **husky 9.1.7, lint-staged 15.5.2.** Every `npm install` / `npm ci` re-activates the hooks.
- `.husky/_/<hook>` (generated) → `.husky/_/h` → runs `.husky/<hook>` with `sh -e` if that file exists. **`HUSKY=0` skips all hooks** for one command (husky's documented opt-out).
- **Defined hooks:** `.husky/pre-commit`, `.husky/post-commit`, `.husky/pre-push`. No other hook file exists, so the other `_` wrappers exit 0.

## 3. Hook behaviour (read from the scripts)
| Hook | Trigger | Command | Files it can change | Blocks? |
|---|---|---|---|---|
| pre-commit | `git commit` | `npx lint-staged --allow-empty --no-stash 2>/dev/null \|\| true`; `exit 0` | **staged `*.js`/`*.ts`:** `eslint --fix` rewrites them; lint-staged re-stages fixes on success. `*.vue`: only prints a raw-`<button>` warning | **never** (`\|\| true`, `exit 0`; errors hidden by `2>/dev/null`) |
| post-commit | after a commit | `bash scripts/observations/git-hooks/post-commit`: `php scripts/observations/test-presence-observer.php HEAD~1..HEAD`, and `observe.php --source=commit` for changed `app/*.php` (each `\|\| true`) | **appends one line to `engineering/verification/observations/test-presence.jsonl`** (tracked) | never ("advisory, never blocks") |
| pre-push | `git push` | `bash scripts/verify.sh`: Gates 1–3 strict (design check `--strict`, token count, component audit `--strict`); Gates 5–7 warn only (Gate 4 moved to CI) | none (verified: `git status` identical before and after a full run) | **yes:** exit 1, "PUSH BLOCKED"; bypass `git push --no-verify` |

**Pre-commit details:**
- `--no-stash` means no backup stash and **no revert on error**. If `eslint --fix` fixes part of a file and then fails, the fixed text stays in the working tree, **unstaged**, while the commit proceeds with the staged version. That leaves an unexpected local modification.
- On success, the fixed version is committed: **the committed file can differ from what the author staged.**
- Evidence: my `6a1618e4c` spec file is byte-identical after the hook (MD5 equal). Session A's `292947c0e` staged no JS/TS, so the hook had nothing to do.

**Pre-push today (run without pushing):** `verify.sh` exit **1**.
- **Gate 3, Component Audit:** raw `<select>` **16 > baseline 15** (`scripts/ui-components.json`). The newest `<select>` in Pages came from `91716639a` (2026-10-06, `Pages/Elections/Voters/Index.vue`).
- Gates 1, 2, 5, 6 and 7 passed (the design check: 91 ≤ 150).

## 4. The observations file
- **Purpose** (script header, 2026-08-04): automatic, advisory test-presence observations. One JSON line per commit, describing **that commit** (`range: HEAD~1..HEAD`).
- **Lines added since activation** (uncommitted, in order):
  1. `6a1618e4c` (Session B, PBDIGIT-377);
  2. `9e52a9afa` (Session B);
  3. **`292947c0e` (Session A, 7 production and 4 test files).**

  The documentation commit of this review adds a fourth.
- **Lifecycle:** append-only by design (the stream writer). **The last committed line is from 2026-08-04**, when the hooks were last active. Nothing commits the lines automatically; they wait for a commit. A retried commit adds another line (a new commit hash), so retries create no exact duplicates. Amends or rebases would add lines for the rewritten commits.
- **No line was removed or rewritten** in this review.

## 5. What this means for Session A
- **Commits** keep working and are never blocked.
  - If Session A stages `.js`/`.ts` files, `eslint --fix` may change them **inside the commit**. On a lint failure, fixes may stay as unstaged edits.
  - PHP, Markdown, JSON and migration files are untouched.
- **Every commit leaves `test-presence.jsonl` modified.** Don't discard it, and don't stage it with a story commit until the Principal decides who commits it.
- **The next `git push` will be blocked** by the October `<select>` regression, unless it is fixed, the baseline is decided, or the push uses `--no-verify` (which would bypass all push gates).
- **`HUSKY=0 git commit …`** skips the hooks for one command, if a session must avoid them. That is a deliberate, visible opt-out, not a configuration change.

## 6. Decision package (Principal)
| | **A. Keep the hooks on** | **B. Switch them off in this clone** (`git config --unset core.hooksPath`) |
|---|---|---|
| **Meaning** | The repository's designed local controls run (its own words: "husky owns core.hooksPath") | Back to the state before 17:19 |
| **Benefit** | the push design gate (it found a real, months-old regression); commit observations resume | no surprises for any session |
| **Cost** | pushes blocked until the `<select>` regression is resolved; a dirty observations file after every commit; `eslint --fix` silently rewrites staged JS/TS (and failures are hidden) | no push gate and no observations locally; **the next `npm install`/`npm ci` switches them on again** (permanent only by changing `prepare`, a separate decision) |
| **Needed with it** | (1) resolve the `<select>` regression: replace it with `<Dropdown>` (a frontend story) or decide the baseline; (2) say who commits observation lines, and when; (3) tell Session A (handover written) | nothing immediate |

**Recommendation: A, with the three conditions above.** The evidence supports the provisional preference.
- The hooks are the repository's documented design.
- Commits are never blocked.
- The only blocking effect exposed a real regression rather than inventing one.
- The remaining risk is that `eslint --fix` rewrites staged JS/TS. It is bounded: it applies only to JS/TS, which Session A rarely stages. The CI ratchet (PBDIGIT-377) is the real lint gate.

**The decisions needed:**
1. Keep (A) or switch off (B)?
2. If A: fix the `<select>` regression (I recommend a small frontend story replacing it with the existing `Dropdown`), and who commits the observation lines.

## 7. PBDIGIT-377 state (verified)
- **Commits:** `6a1618e4c` (workflow, spec, guide, backlog) and `9e52a9afa` (the hooks correction), both present.
- **Committed files:** `.github/workflows/frontend-quality.yml`, `tests/js/Tooling/frontendQualityWorkflow.spec.js`, `developer_guide/frontend-quality/{00_index,01_frontend_quality_ci}.md`.
- **Status:** implementation committed and locally validated. **No GitHub run observed** (not pushed). **Branch protection not configured or verified.**
- **No workflow defect found.** Note: the CI workflow does not run the pre-push gate, so the `<select>` regression won't fail CI. CI has no component-audit step; that is outside PBDIGIT-377's approved scope.
