# EKS-104 independent verification (Gate 1.5), recorded verbatim

- **Commissioned by:** the Principal review "Principal review: Claude Developer + EKS Engineer execution" (2026-11-29), §9 "Gate 1.5 — Independent verification of EKS-104" (V-1 … V-7). The EKS session issued it unchanged.
- **Verifier:** an independent subagent. It worked read-only on the repository, kept scratch files under `/tmp/eks104-verify/`, and was given the files and commits but not the implementer's conclusions.
- **Verdict:** **ACCEPT WITH CHANGES.** 1 MAJOR (F-1), 6 MINOR (F-2 … F-7), 5 NIT (F-8 … F-12). No BLOCKER.
- **Recorded by:** the EKS session. The text below the line is the verifier's report, unedited apart from removing the harness indentation.

---

# EKS-104: independent verification report (DB-safety PreToolUse hook stdin contract, EKS-103 Slice 0)

**Recommendation: ACCEPT WITH CHANGES.** The core defect is fixed. The configured hook now reads the documented stdin JSON, and I saw it block a command live in this session. The exit-code mapping is correct, and the RED-then-GREEN sequence is real: I reproduced 44 failing and 13 passing tests against the old script. Before acceptance, one MAJOR finding needs at least documentation and tests: the testing exemption can be unlocked by text that does not scope the command. Several documentation inaccuracies also need correcting.

Labels: [V] I ran or read it · [I] inference · [H] hypothesis · [D] documented only (Claude Code hooks docs, https://code.claude.com/docs/en/hooks, fetched 2026-11-29) · [R] recommendation.

---

## V-1 Input contract
- [V] `.claude/settings.json` PreToolUse, matcher `Bash|PowerShell`, runs `bash "$CLAUDE_PROJECT_DIR"/.claude/scripts/db-safety-check.sh`. It passes no argument, and `$CLAUDE_TOOL_INPUT` was removed (diff in 9530854c8).
- [V] `db-safety-check.sh:22` reads stdin with `INPUT="$(cat)"`. `db_safety_check.py:68-79` extracts `tool_input.command` and checks that it is a dict holding a string.
- [V] No argument or environment variable is consulted:
  - Setting `CLAUDE_TOOL_INPUT` to a protected command while stdin holds `git status` gives exit 0.
  - A legacy argument naming a protected command is ignored (tested).
- [V] Live in this session, `echo "php artisan db:wipe …"` was blocked with `PreToolUse:Bash hook error: [bash "$CLAUDE_PROJECT_DIR"/.claude/scripts/db-safety-check.sh]: BLOCKED … Pattern: db:wipe`. The running configuration matches the implementation.
- [D] What I rely on from the docs:
  - Command hooks receive JSON on stdin, and the Bash command is `tool_input.command`. The PowerShell field is the same, but only shown in a docs example.
  - `CLAUDE_TOOL_INPUT` does not appear in the part of the docs I read.
  - `CLAUDE_PROJECT_DIR` is exported to the hook.
- [V] If `CLAUDE_PROJECT_DIR` is unset, the hook exits 127, which is a non-blocking failure (fail-open). The docs say Claude Code always sets it, so this is information only.

## V-2 Exit codes
- [V] The shell uses `set -u` only: no `-e`, no `pipefail`. `rc=$?` after `printf | python3` is python's exit code, so the pipeline cannot mask it.
- [V] Mapping: 0→0, 2→2, 3→1. Any other code falls through to the grep fallback, which blocks on a match (2) and otherwise warns (1).
- [D] Exit 2 blocks and its stderr is shown. Any other code is a non-blocking error. Default hook timeout is 600 s, and a timed-out hook does not block.
- Fallback probes (PATH shims under /tmp, real script):

  | Condition | Protected input | Safe input |
  |---|---|---|
  | shim exits 1 / SIGSEGV / 127 | 2 (fallback) | 1 |
  | shim exits 3 | 1 | 1 |
  | shim exits 2 | 2 | 2 |
  | shim exits 0 | **0** (inherent trust in PATH python3) | 0 |
  | no python3 | 2 | 1 |
  | no python3 and no grep | **1** (fail-open; message wrongly says "raw scan found no protected pattern") | 1 |
  | `.py` has a syntax error | 2 (fallback) | 1 |
  | **`.py` missing next to the `.sh`** | **2** | **2** — python's "can't open file" exits 2, so *every* Bash call is blocked (F-2) |
  | invalid UTF-8 on stdin | 2 | 1 — traceback raised before the `try` (`main()` line 123), shell fallback works |
  | trailing NUL byte | 2 (bash warns "ignored null byte") | — |

- [V] The fallback has no abbreviation coverage: `php artisan db:w` gives 1. It also has no testing exemption: `… --env=testing` gives 2.

## V-3 Protection coverage (synthetic strings through the configured command; `/tmp/eks104-verify/probe.py`)
- **Blocked as intended [V]:**
  - the 57 test cases;
  - `sail art migrate:fresh`;
  - `migrate:fre""sh` (caught as an abbreviation);
  - `--env=testing2` (not exempt);
  - `migrate --seed --force`, `m:f`, `d:w`;
  - `tinker --execute="Artisan::call('db:wipe')"`;
  - here-doc `bash <<'EOF'\n…migrate:fresh\nEOF`;
  - `( … ) ; ( … db:wipe )` and `{ php artisan db:wipe; }`;
  - JSON-escaped `db:wipe`.
- **Exemption leaks: allowed but would act on the main DB (F-1) [V]:**
  - `php artisan migrate:fresh # --env=testing` (also confirmed live in this session with a harmless echo);
  - `echo --env=testing $(php artisan migrate:fresh)`;
  - ``echo APP_ENV=testing `php artisan db:wipe` ``;
  - `bash -c "php artisan migrate:fresh" APP_ENV=testing` (the trailing word only becomes `$0`);
  - `DB_DATABASE=latest_prod php artisan migrate:fresh` (`\S*test` matches "latest");
  - `--env=testing-x`.
- **Name-splitting and alias false negatives (F-4) [V]; whether bash or Laravel would actually execute them is [I]:**
  - `php artisan db:"wipe"`, `migrate:'fresh'`, `migrate\:fresh`, `mi''grate:fresh`;
  - `X=fresh; php artisan migrate:$X` and `C=db:w; php artisan $C`;
  - `php art\isan db:w`;
  - **`./vendor/bin/sail art db:w`** — sail's `art` alias contains no "artisan", so abbreviations are skipped; `vendor/bin/sail` exists in the repo;
  - `eval "php artisan db:""wipe"`, `base64 | sh`, `composer run …`.
  - The guide's pitfalls list covers some of these, but not the `sail art` and quoted-name forms.
- **Not protected at all (F-6):**
  - `migrate:reset` and `migrate:rollback --step=999` [V allowed]; both are destructive [I].
  - `php artisan test --seed` [V allowed]; listed in CLAUDE.md:396 and recorded as open question Q-1.
  - `php artisan migr --seed` [V allowed]; that Symfony would resolve `migr` to `migrate` is [H].
- **Over-blocking [V]:**
  - `grep -rn 'db:seed' docs/` and `git commit -m '… migrate:fresh …'` (documented);
  - `php artisan route:list --path=d:w`;
  - `migrate:r`, which is ambiguous in Laravel anyway (harmless).
- **Allowed correctly [V]:** `db:show`, `db:table`, `migrate:status`, `migrate:install`, `make:migration`, `queue:work`, `tinker DB::select`, and `d:w` in a segment without "artisan".
- **Regex cost [V]:** grows roughly quadratically. A 64 KB command takes 2.9 s and 128 KB takes 9.8 s; reaching the 600 s non-blocking timeout would take roughly 1 MB or more (F-10).
- Permission-deny behaviour was **not verified**. I found no safe way to exercise it, so all statements about it are [D] or [H].

## V-4 Policy consistency
- [V] `permissions.deny` holds `php artisan migrate:fresh*`, `migrate:refresh*`, `db:wipe*`, `migrate --seed*` and `db:seed*`.
- [V] `.claude/settings.local.json` (uncommitted, another session's) allows `Bash(php artisan:*)`. That deny beats allow is [D].
- **Contradiction (F-5):**
  - CLAUDE.md:432 recommends `php artisan migrate:refresh --env=testing`, and the hook's own block message (`db_safety_check.py:93-95`) advises `php artisan migrate:fresh --env=testing`.
  - Both start with a denied prefix, so the deny layer would refuse them [H/D].
  - Guide 07 line 94 acknowledges this only for `db:seed --env=testing`.
- The exemption is effectively reachable only through a leading `APP_ENV=testing …` or `DB_DATABASE=…`, and that depends on how Claude Code matches prefixes on env-prefixed commands [H].
- `.env.testing` exists and no config cache exists today (existence checked only, not read). The safety of `APP_ENV=testing` / `DB_DATABASE=*test*` therefore depends on runtime state the hook does not check [I].
- CLAUDE.md lists `test --seed` as forbidden; it is not enforced (Q-1).

## V-5 Test quality
- [V] `python3 -m pytest .claude/scripts/tests -q -p no:cacheprovider` → **57 passed**.
- [V] RED reproduced: the test file, the `.sh` and `settings.json` from 973fda8e2, extracted to `/tmp/eks104-verify/red`, give **44 failed, 13 passed**. This matches the claim.
  - The protected-command tests failed with rc 0, which demonstrates RC-7.
  - The 13 that passed are the 4 old deny entries, the 6 allowed-command tests and the 3 exemption tests (they pass vacuously because the old hook allowed everything).
- [V] The test file did not change between RED and GREEN: `git diff 973fda8e2 9530854c8 -- .claude/scripts/tests/` is empty.
- Strengths:
  - The hook command is read from `settings.json` and run via `bash -c` with stdin JSON.
  - Each case runs in its own subprocess, so cases are independent.
  - Assertions test behaviour (exit codes), not internals.
- Gaps:
  - No test for the python-crash path, the exit-2 collision, the missing-grep path, or the fallback's lack of abbreviation coverage.
  - No test for exemption leaks (comment, `$(…)`, backticks, `$0`, `latest`).
  - No tests for `sail art` or the quoted-name forms.
  - The deny tests check only that the strings are present, not Claude Code's matching.
  - "57 tests through the configured hook command" overstates it (F-8): 6 tests read the configuration only and 2 invoke the script directly, so 49 go through the configured command.

## V-6 Documentation accuracy
- **Accurate [V]:**
  - the input contract;
  - the exit-code table for decisions 0, 2 and 3;
  - the per-segment split (code also splits on a single `&`; guide 07 says so);
  - the false positives;
  - the deny-wins note for db:seed;
  - the administrator activation and verification steps (the live block reproduced).
- **Inaccurate or incomplete:**
  - Fail-safe semantics, stated precisely:
    - Unparseable or contract-violating JSON: the raw text is scanned. A pattern blocks (2); otherwise a warning (1, non-blocking, so **fail-open**).
    - Python interpreter failure (codes other than 0, 2, 3): grep fallback. A pattern blocks; otherwise a warning (1).
    - **Missing decision script: python exits 2, so everything is blocked (fail-closed lockout, undocumented).** The table at guide 07:60 ("other (crash) → fallback") does not cover this.
    - **python3 and grep both missing: fail-open** with a misleading message.
    - The "fail-safe" label therefore holds only for raw-pattern matches (F-2, F-3).
  - Guide 07:110 says "the grep fallback still blocks the protected patterns". It does not block abbreviations (F-3).
  - The fallback message (`db-safety-check.sh:37,40`) says "python3 unavailable" even when python crashed (NIT).
  - `developer_guide/ai_platform/03_runtime_mechanics.md` §3 mermaid still says "match against DANGEROUS_PATTERNS" (that array no longer exists) and shows no exit-1 or fallback path (F-7).
  - `.claude/scripts/README.md` preamble lines 6-8 (pre-existing, not touched) still name `test --seed` as protected and cite an argv-based "live-fire" verification that EKS-104 showed was invalid (F-7).
  - The pitfalls list leaves out the exemption leaks (F-1) and `sail art` (F-4).
  - The story status reads "IMPLEMENTED AND VERIFIED" before independent verification (NIT; it does say acceptance is pending).

## V-7 Scope and Git
- [V] The two commits are identifiable and carry the EKS-104 ID:
  - 973fda8e2 changes 3 files: tests, story, plan.
  - 9530854c8 changes 10 files: `.sh`, `.py`, `settings.json` (two hunks only: the hook command and the `db:seed` deny entry), README (the db-safety row only), guide index/03/07, backlog index, story status, plan checklist.
- [V] None of these paths has uncommitted changes in the working tree. No other session's dirty files were included.
- [V] Scope matches PD-2 and the plan's non-goals; no other hook was changed. Information only: the sibling blocking hook `project-knowledge-guard.sh:33` already reads stdin.

---

## Findings register

| ID | Sev | Location | Finding / failure scenario |
|---|---|---|---|
| F-1 | **MAJOR** | `db_safety_check.py:30-32,63` | Exemption tokens unlock a segment wherever they appear: comment, echo argument, `$(…)`, backticks, `bash -c … $0`, `DB_DATABASE=latest…`, `--env=testing-x`. Scenario: `php artisan migrate:fresh # --env=testing` passes the hook and runs on the main DB. Whether deny catches it is [H]; deny does not catch the echo/subshell forms [I]. Live-verified with a harmless echo. Undocumented. |
| F-2 | MINOR | `db-safety-check.sh:25-28` | Python's own exit 2 (e.g. missing or unreadable `db_safety_check.py`) is read as a block decision, so every Bash call is blocked with "can't open file". This is fail-closed lockout, and the guide's exit table misstates it. |
| F-3 | MINOR | `db-safety-check.sh:36-41`; guide 07:60,110 | The fallback has no abbreviation coverage. With no grep it fails open with a misleading message. Its message says "python3 unavailable" even on a crash. The guide overstates fallback coverage. |
| F-4 | MINOR | `db_safety_check.py:37,28` | Undocumented false negatives: `sail art db:w`, `db:"wipe"`, `migrate:'fresh'`, `migrate\:fresh`, `migrate:$X`, `art\isan`. |
| F-5 | MINOR | `settings.json` deny; CLAUDE.md:432; `db_safety_check.py:93-95`; guide 07:94 | The deny prefixes would refuse the `--env=testing` remediation that CLAUDE.md and the block message recommend. The guide acknowledges only `db:seed`. Policy inconsistency (deny matching [D]). |
| F-6 | MINOR | `db_safety_check.py:25-29` | `migrate:reset`, `migrate:rollback`, `test --seed` (Q-1) and `migr --seed` [H] are not protected. Policy gap, outside the commission's pattern list. |
| F-7 | MINOR | `03_runtime_mechanics.md` §3 mermaid; `.claude/scripts/README.md:6-8` | Stale `DANGEROUS_PATTERNS`, a diagram missing the exit-1 path, a stale `test --seed` claim and a stale argv-based verification claim. |
| F-8 | NIT | guide 07:16, commit message, plan | "57 tests through the configured hook command": 49 do. |
| F-9 | NIT | story status line | "VERIFIED" before independent verification. |
| F-10 | NIT | `db_safety_check.py:26` | Quadratic regex: about 10 s at 128 KB. A timeout at 600 s is non-blocking [D]. Unrealistic input size. |
| F-11 | NIT | `db_safety_check.py:123` | `stdin.read()` sits outside the `try`. Invalid UTF-8 gives a traceback on stderr, though the fallback still works. |
| F-12 | NIT | `db-safety-check.sh:24` | A python3 on PATH that exits 0 allows everything. Inherent trust in PATH; information only. |

## Corrective actions required before acceptance
1. **F-1:** At minimum, document the exemption-leak false negatives in guide 07's pitfalls and add tests that pin the current behaviour. Whether to narrow the exemption (e.g. ignore text after `#`, inside `$(…)` or backticks, or anchor `DB_DATABASE` values) is a policy decision for the Principal [R].
2. **F-2/F-3:** Correct guide 07's exit-code table and its fail-safe and fallback statements so they match the behaviour measured above. Choose and document the behaviour when the decision script is missing; distinguishing python's exit 2 from a decision would need a different decision code [R]. Fix the "python3 unavailable" wording.
3. **F-5:** Record the conflict between the deny list and the `--env=testing` exemption, the block message and CLAUDE.md:432 as a Principal question. No policy change by engineering.
4. **F-7/F-8:** Update the §3 mermaid in guide 03, the stale lines in the README preamble, and the "57 through the configured command" wording.
5. **F-4/F-6:** Add them to the pitfalls list. Raise backlog items for `migrate:reset`/`rollback`, `sail art` and `test --seed` (Q-1) rather than extending EKS-104.

## Independence declaration
- **Read:** commits 973fda8e2 and 9530854c8 (stat and full diffs); `db-safety-check.sh`, `db_safety_check.py`, the hooks and permissions of `settings.json`; the artisan entries of `settings.local.json` (grep only); the test file; guide 07; guide 03 §3; README lines 1-17; the story; the plan; the backlog index diff; database-policy lines in CLAUDE.md; `project-knowledge-guard.sh` (grep only); the Claude Code hooks docs (first 100 k characters).
- **Existence checked only, not read:** `.env.testing`, `bootstrap/cache/config.php`, `vendor/bin/sail`.
- **Executed:** git log/show/diff/status; the pytest suite (in the repo and against the RED copy in `/tmp/eks104-verify/red`). My probe scripts are all in `/tmp/eks104-verify/`:
  - `probe.py` — synthetic payloads through the configured command;
  - `shims.py` — PATH shims, missing/broken `.py` copies under `/tmp`, `CLAUDE_PROJECT_DIR` unset;
  - `redos.py` — timing.
- **Two live probes in this session**, both a harmless `echo`: one was blocked, the comment-exemption one passed.
- No artisan, database, destructive, reset, clean or checkout command was run. The hook never executes the commands it inspects.
- **I created, modified, staged and committed nothing in the repository**, and pushed nothing. The suite was run with `-p no:cacheprovider`. The working-tree status of all EKS-104 paths is clean.
