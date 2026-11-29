# EKS-104 Gate 1.7 — Independent verification of the Gate 1.6 corrective implementation (DB-safety PreToolUse hook)

- **Date:** 2026-11-29
- **Role:** Independent Verification Engineer (not the implementer)
- **Subject:** EKS-104 Gate 1.6: RED `4f17bb935`, GREEN `d3219f77d`, docs/backlog `7f0025b91`
- **Basis:** the committed repository state and my own safe executions. The implementer's reports, commit messages and test results are not treated as evidence.
- **Labels:** [V] independently verified · [I] inference · [H] hypothesis · [R] recommendation · [D] documented only (Claude Code hooks documentation, https://code.claude.com/docs/en/hooks, read, not verified against the running binary) · [P] Principal decision

---

## 1. Executive conclusion

The Gate 1.6 round delivers its core security change. **No textual exemption remains (PD-104-1, PD-104-3).** All 13 Gate 1.5 leak forms are blocked through the configured hook command, and so are 11 further forms I wrote myself [V]. Dedicated decision codes 10/11/12 work. Every failure of the *Python decision step* that the round names blocks: python3 absent, script missing, unreadable or crashing, invalid code, Python killed by a signal [V]. The test suite reproduces exactly: RED 29 failed / 68 passed, GREEN 95/97, final 97/97, and the reported composition (6/71/1/15/4) matches my own count [V].

**PD-104-2 is not fully met.** I found two classes of fail-open path:

1. **In scope, inside the authorised shell script.** The script reads stdin with `INPUT="$(cat)"` and ignores whether that read succeeded. If the read fails (for example, `cat` is unavailable), the decider receives empty input, takes the Q-2 "unreadable input" path and returns 12. The hook then exits 1, which is non-blocking, **for a protected command** (`php artisan db:wipe`) [V]. The likelihood is low, but this is a failure of the protection mechanism that fails open, contrary to PD-104-2 (F-1, MAJOR).
2. **At the configured entry point, outside the shell's control.** If the entry script is absent, unreadable, empty or truncated, if `CLAUDE_PROJECT_DIR` is unset, if the hook is terminated, or if it times out, the exit code is 127, 126, 0, 11 or a signal [V]. According to Claude Code's documentation none of these blocks, and a timed-out PreToolUse hook does not block "except for hooks whose failure blocks the action" (`onFailure: "block"`) [D]. Guide 07, guide 03 and the README do not mention these paths. Guide 07's exit table says "the script not run → 2", which is wrong for the entry script (F-2, MAJOR: documentation now; configuration needs a Principal decision).

Documentation is otherwise largely accurate and much improved. Several stale or incomplete statements remain (F-3 … F-9). Scope discipline is clean: no settings, CLAUDE.md, product code or other-workstream files were touched [V].

## 2. Outcome

**ACCEPT WITH CHANGES.** Two MAJOR findings, no BLOCKER. The required corrections are small and bounded: a stdin-read fail-closed fix with a test, and documentation of the entry-point fail-open paths. One Principal decision is needed: whether to adopt the documented `onFailure: "block"` on the hook entry, which is a `settings.json` (R2) change. EKS-104 should not be accepted at Gate 1.8 until F-1 and F-2 are closed or the Principal explicitly accepts them as residual risk.

## 3. Repository and commit identification [V]

- Branch `election-flow-updated`, HEAD `e55c1b2d6`.
- Sequence relevant to EKS-104 (`git log`, oldest first; other sessions interleave):

| Commit | Parent | Changed (stat) | Role |
|---|---|---|---|
| `973fda8e2` | `65bd64f24` | tests, EKS-104 story, plan | round-1 RED |
| `9530854c8` | `973fda8e2` | `.sh`, `.py`, `settings.json`, README, guides 00/03/07, index, story, plan | round-1 GREEN |
| `198a0f9e4` | `bb513eafc` | Gate 1.5 verification record, story, index, CONTEXT, session log | Gate 1.5 record |
| `4d0be977f` | | manual-theory lane only | unrelated |
| `4f17bb935` | `4d0be977f` | `tests/test_db_safety_check.py` (+268/−39 incl. plan), plan | Gate 1.6 RED |
| `d3219f77d` | `4f17bb935` | `db-safety-check.sh`, `db_safety_check.py` only | Gate 1.6 GREEN |
| `2e4c0d90b`, `b7bd48d81` | | manual-theory lane only | unrelated |
| `7f0025b91` | `b7bd48d81` | CONTEXT, README, session log, guides 00/03/07, backlog index, EKS-104/106/107, plan | Gate 1.6 docs |
| `24666a44e`, `da745f19f`, `e55c1b2d6` | | manual-theory lane only | unrelated |

- **Final tree.** `git diff --name-only 7f0025b91 HEAD` lists only `docs/knowledgeos/knowlegeos_manual_theory_20261018/**` files. The verified EKS-104 files at HEAD are therefore byte-identical to `7f0025b91`. I did not open the manual-theory files.
- **Uncommitted.** `git status` on every target path is clean, with three exceptions that are not EKS-104 changes: `engineering/verification/observations/test-presence.jsonl` (modified, 666 uncommitted lines from observers across sessions), untracked `.claude/scripts/session-write-guard.py`, and untracked `docs/eks/architecture/brainstorming/20261127_1624_eks_architecture_review.md`.
- **`settings.json`** was last changed in `9530854c8`. Gate 1.6 left it unchanged, as reported.
- **Protected workstreams.** `git diff --name-only 198a0f9e4 HEAD` holds no `app/`, no `CLAUDE.md`, no `settings*`, and no EKS-100/101/102/103 file. No EKS-105 file exists. The backlog index diff changes only the EKS-104 row and adds the EKS-106 and EKS-107 rows.
- **Test-presence observer** (read only, uncommitted lines 717, 718, 721): for `4f17bb935`, `d3219f77d` and `7f0025b91` it recorded `production_changed: 0, tests_changed: 0`. This confirms the known blind spot for `.claude/` tooling, which the story records as an observation. No scope expansion is proposed.
- **Local settings (context only).** The uncommitted, user-local `.claude/settings.local.json` adds a second PreToolUse hook (`session-write-guard.py`, timeout 10) and `allow: Bash(php artisan:*)`. It sets no `disableAllHooks`. Deny is documented to take precedence over allow [D].

## 4. Methodology

1. Read the committed scripts, tests and settings at HEAD, and the full diffs of the three Gate 1.6 commits.
2. Ran the suite at HEAD.
3. Extracted three trees to `/tmp/eks104-g17/{red,green,final}` with `git archive` and ran each commit's test file against them: RED is the `4f17bb935` tests on the parent `4d0be977f` scripts; GREEN is `d3219f77d`; final is `7f0025b91`.
4. Wrote my own probes (`/tmp/eks104-g17/probe.py`, `probe2.py`, `probe3.py`, `probe4.py`). They feed synthetic JSON on stdin to **the hook command read from `settings.json`**, run through `/bin/sh -c`, which is how Claude Code runs a hook on Linux [D]. Failure modes of the entry script itself were probed on copies under `/tmp/eks104-g17/proj/`. Nothing under test was ever executed, and no database was touched.
5. Read the Claude Code hooks documentation for exit-code, timeout, shell and `onFailure` semantics [D].
6. Read every listed documentation file and compared it with the observed behaviour.

## 5. Evidence table

| # | Claim checked | Result | Evidence |
|---|---|---|---|
| E-1 | Input is stdin JSON `tool_input.command`; no argument or env var read | [V] holds | `db_safety_check.py:72-83,128-130`; `db-safety-check.sh:25,43`; test `test_legacy_argument_is_ignored` run |
| E-2 | No textual exemption (all 13 Gate 1.5 forms) | [V] all exit 2 | probe.py rows env-flag … export |
| E-3 | Additional exemption attempts of my own (`--database=sqlite_testing`, phpunit/RefreshDatabase comment, heredoc, newline inside quotes, NBSP before flag, mixed case, tabs, CRLF, pipe, `--seed=1`, `--seeder X`) | [V] all exit 2 | probe.py |
| E-4 | Decision codes 10/11/12 map to 0/2/1; everything else gives 2 | [V] | `db-safety-check.sh:43-50`; tests run; probe: Python child SIGTERM gives 2 |
| E-5 | python3 absent / decider missing / unreadable / crash / syntax error / codes 0,1,2,3,7,13 / signal give 2 | [V] via the test suite on copies (run); [V] by my probes for signal and deep-nesting RecursionError (exit 2) | tests 334-401; probe.py `deep-nesting` |
| E-6 | `python3 -I` ignores a planted `json.py` on PYTHONPATH and PYTHONSTARTUP | [V] still exit 2 | probe.py `PYTHONPATH evil` |
| E-7 | Stdin read failure leads to fail-open for a protected command | [V] **exit 1** for `db:wipe` with `cat` unavailable | probe4.py; `db-safety-check.sh:25` |
| E-8 | Entry script absent / mode 000 / empty / truncated after the Python line; `CLAUDE_PROJECT_DIR` unset or wrong | [V] exits 127 / 126 / 0 / 11 / 127 / 127 | probe3.py, probe.py |
| E-9 | Those exits, a timeout, or a terminated hook do not block | [D] "Any other code … The action goes ahead, except for hooks whose failure blocks the action"; "a timed-out command … hook doesn't block the tool call" | hooks docs |
| E-10 | Entry shell terminated by SIGTERM | [V] caller sees −15 (signal); its handling is [D] as E-9 | probe2.py `sigterm` |
| E-11 | The configured hook has no `timeout` and no `onFailure` | [V] both absent, so the default is 600 s [D] | probe.py header line |
| E-12 | `BASH_ENV` defining a `python3` function that returns 10 | [V] **exit 0 for `db:wipe`** (environment trust) | probe.py `BASH_ENV`, `/tmp/eks104-g17/bashenv.sh` |
| E-13 | Invalid UTF-8, BOM, UTF-16, raw NUL bytes, 8 MB input | [V] protected → 2; safe → 0 or 1; no traceback | probe.py, probe2.py `nul` |
| E-14 | Duplicate JSON key `command` | [V] Python keeps the last value: `{"command":"<protected>","command":"ls"}` gives 0 | probe.py `dup-key-last-wins` |
| E-15 | Regex cost (quadratic) | [V] 15 KB 0.3 s · 31 KB 1.1 s · 62 KB 3.9 s · 125 KB 15.5 s; [I] about 780 KB to reach 600 s | probe2.py `regex` |
| E-16 | Over-blocking happens live | [V] my own `grep` with a protected pattern was blocked by the live hook in this session, with the Gate 1.6 message ("no testing exemption") | session tool error |
| E-17 | Documented coverage gaps are really not blocked | [V] `mig''rate:fresh`, `m\igrate:fresh`, `$(printf 'migrate:%s' fresh)`, `artis?n migrate:f`, `art''isan migrate:f`, `migrate:{fresh,}`, `migrate:reset`, base64, `psql -c 'DROP DATABASE …'` all give 0 | probe.py |

## 6. Test results

| Run | Result | Label |
|---|---|---|
| HEAD suite (`python3 -m pytest .claude/scripts/tests -q -p no:cacheprovider`) | **97 passed** (Python 3.13.2, bash 5.3.9, non-root) | [V] run independently |
| RED: `4f17bb935` tests on the `4d0be977f` scripts | **29 failed, 68 passed** | [V] reproduced |
| RED failures | 10 of the 13 testing-text forms (the other 3 were already blocked by the round-1 per-segment logic), the block message, python unavailable, missing/unreadable/crash/syntax, codes 0/1/2/3/7/13, signal, mapping 10→0 and 11→2, both UTF-8 cases, and 2 doc checks | [V] |
| GREEN: `d3219f77d` | **2 failed, 95 passed**; the failures are `test_decision_codes_in_code_match_guide_07` and `test_docs_do_not_reference_the_obsolete_pattern_array[doc0]`, both closed by `7f0025b91` | [V] reproduced |
| Final: `7f0025b91` tree | **97 passed** | [V] reproduced |
| Count 97 = 6 config + 71 configured hook + 1 direct + 15 copies + 4 docs | Matches by my own count of the parametrisations (6 = 1+5; 71 = 9+1+1+15+6+13+9+3+6+8; 15 = 5+6+1+3; 4 = 1+3) and `--collect-only` = 97 | [V] |
| `test_unreadable_decision_script_blocks` root skip | Not skipped here (uid ≠ 0) | [V] |

**Test-design assessment.**
- **Configured-hook tests** (71) read the command from `settings.json` and run it with `bash -c` and `CLAUDE_PROJECT_DIR` set. Claude Code uses `sh -c` [D]. My probes used `/bin/sh -c` and agreed on every case [V]. Small fidelity gap (F-9, NIT).
- **Copy tests** (15) run `bash <copy>/db-safety-check.sh` directly. The copy is made with `shutil.copy2` from the committed files, and the script locates its decider through `BASH_SOURCE`, so it behaves like the configured script [I]. These tests prove the *shell's* reaction to decider failure. They do **not** prove what Claude Code does with the resulting exit code; that is [D].
- **`test_decision_script_syntax_error_blocks`** replaces the whole decider, so it is a genuine Python syntax-error test [V by reading].
- **Material tests missing:**
  - (a) stdin-read failure: the F-1 path, untested and failing open;
  - (b) the decider exits 10 while printing a block message (trivially allowed; acceptable by design);
  - (c) deep-nesting `RecursionError`, which blocks correctly but is not pinned;
  - (d) entry-point failures, which cannot be fixed inside the script but could be pinned as documented behaviour;
  - (e) environment trust (`BASH_ENV`).

## 7. Security findings (Track B)

- **Exemption removal: complete [V].** `protected_pattern` (`db_safety_check.py:53-60`) and `find_violation` (`:63-69`) contain no allow branch. Neither the diff of `d3219f77d` nor the final file has any exemption token. Every Gate 1.5 leak and every new attempt is blocked (E-2, E-3).
- **Detection within the documented scope [V].** Substrings are matched case-insensitively. Segments split on `&& || ; | & newline`. Abbreviations apply only in segments containing `artisan`. Prefixes, wrappers, `bash -c`, `sudo`, `timeout`, `nohup`, sail and docker forms are all blocked.
- **Gaps [V].** Every listed gap is confirmed not blocked (E-17). Not all of them are recorded; see F-6.
- **Decision-code protocol [V].** Codes 10/11/12 cannot come from the interpreter's own failures (0, 1, 2, 120, 128+n). A crash in `main` goes through `except Exception` to `exit(1)`, and the shell then blocks. A `RecursionError` from deeply nested JSON blocks (exit 2).
- **`set -u`.** The script runs without `set -e` or `pipefail`, so `rc` is Python's status. `set -u` creates no trap, because every variable used is set [V by reading]. A builtin `printf` in a pipeline whose reader dies cannot change `rc` [I].
- **`$(cat)`.** It strips NUL bytes and trailing newlines. This cannot hide a pattern; removing a NUL can only *join* text, which means over-blocking [V] (E-13). **Its failure is not checked** (F-1) [V].
- **Huge input.** 8 MB is handled in about 1 s when the regex is not triggered. The quadratic regex costs 15.5 s at 125 KB [V]. Under the default 600 s timeout, a timeout is non-blocking [D], so roughly 780 KB or more of crafted single-segment text would fail open [I]. A single model tool call of that size is implausible today [I]. Folded into F-2.
- **PATH and environment trust.** A fake `python3` on PATH that exits 10 allows (guide 07 documents this). `BASH_ENV` can do the same through a shell function [V] (E-12), and this is not documented (F-7). Both require control of the Claude Code process environment, which the agent's own Bash calls do not normally have [I].
- **Duplicate JSON keys [V] (E-14).** Not exploitable through Claude Code, which serialises the tool input itself [I] (NIT, F-10).

## 8. Failure-path assessment (PD-104-2)

| Failure | Observed hook exit | Blocks? | Label |
|---|---|---|---|
| python3 not on PATH | 2 | yes | [V] test + reasoning |
| decider missing | 2 | yes | [V] test |
| decider unreadable (mode 000) | 2 | yes | [V] test |
| decider raises / syntax error | 2 | yes | [V] test |
| decider returns 0/1/2/3/7/13 | 2 | yes | [V] test |
| Python child killed by a signal | 2 | yes | [V] test + probe2 |
| decider `RecursionError` (deep JSON) | 2 | yes | [V] probe |
| **stdin read fails (`cat` unavailable)** | **1** | **no (fail-open, protected command)** | [V] probe4 |
| `dirname` unavailable | 2 (decider path resolves to `/db_safety_check.py`, which is missing) | yes | [I] by reading |
| **entry script missing** | **127** | **no** | [V] exit, [D] semantics |
| **entry script unreadable** | **126** | **no** | [V] exit, [D] semantics |
| **entry script empty** | **0** | **no** | [V] |
| **entry script truncated after the Python line** | **11** | **no** | [V] exit, [D] semantics |
| **`CLAUDE_PROJECT_DIR` unset / wrong; `bash` absent** | **127** | **no** | [V] exit, [D] semantics; Gate 1.5 already noted the unset case |
| **entry shell terminated (SIGTERM)** | **signal** | **no** | [V] exit, [D] semantics |
| **hook exceeds the timeout (600 s default)** | n/a | **no** | [D] |
| unreadable input without a pattern (Q-2) | 1 | no, by documented choice | [V] |

**Summary.** Fail-closed holds for the *decider* [V]. It does not hold for the *input read* [V], which is in scope (F-1), or for the *entry point*, timeouts or termination [V]/[D] (F-2). The documentation describes a fail-open path only for Q-2.

## 9. Q-2 assessment (Track D, not decided)

- **Behaviour [V].** Empty input, whitespace, non-JSON, a JSON array, `command: null`, `command: 5`, a missing field, a BOM-prefixed safe payload, and a truncated JSON whose pattern is a `\u` escape all exit **1** with a clear "fail-open" stderr. A raw-text pattern still blocks, including a non-string list command and a truncated JSON with a literal pattern.
- **Documentation [V].** Guide 07 (design decisions, exit table, pitfalls), guide 03 (diagram), the README, the EKS-104 story, the plan (GD-4, Q-2), CONTEXT and the session log all describe this consistently as fail-open and as an open Principal question. Accurate.
- **Security implications [I].**
  - The Q-2 path is not reachable only through "contract drift". F-1 shows that a local failure of the shell's stdin read also lands on it, which widens Q-2's real exposure beyond what the docs describe.
  - A pattern hidden from the raw scan, for example through a JSON `f` escape in a malformed payload, passes as a warning. This needs malformed input from Claude Code itself, so the realistic risk is low.
  - If Q-2 is decided as "block", this path becomes a lockout on contract drift. The trade-off the guide describes is accurately stated.
- **Consistency.** The implementation leaves Q-2 as documented: unresolved and not decided by engineering [V].

## 10. Documentation assessment (Track E; final committed files)

| Topic | Assessment |
|---|---|
| Exemption removal | Accurate in guide 07, guide 03, README, story, plan GD-1, CONTEXT, session log [V]. **Stale:** plan `Risks` table, "False positives" row: "The testing exemption still applies." (F-4). Story `Non-goals` ("beyond making it per-segment") is historical scope text (NIT). |
| Decision codes / exit table | Matches the code (`db_safety_check.py:30`, `.sh:45-50`) [V], except guide 07 exit-table row "or the script not run → 2", which is untrue for the entry script (F-2). |
| Fail-closed claims | "Any failure of the decision mechanism blocks" (README, guide 03, story) is true for the decider only. The stdin-read and entry-point fail-open paths are not documented (F-1, F-2). |
| Grep fallback removal | Accurate [V]: no grep remains in `.sh`. |
| Unreadable input | Accurate (§9). |
| Protected set | Accurate [V]. |
| Coverage limitations | Guide 07 pitfalls are mostly accurate. EKS-106 omits `mi''grate:fresh` (guide 07 lists it). Neither records glob (`artis?n`), brace expansion, or non-artisan database clients and raw SQL (`psql`, `mysql`, `dropdb`, tinker statements) (F-6). |
| Over-blocking | Accurate, and observed live (E-16). |
| Test counts | 97 and the breakdown are accurate [V]. |
| Administrator instructions | Accurate for the decider. Requirement 3 ("Without either, all Bash calls are blocked") is true. No instruction covers the case where the entry script is missing or `CLAUDE_PROJECT_DIR` is lost: the result is a silent allow, not a lockout (F-2). |
| Regex cost | "About 10 seconds for a 128 KB command" cites Gate 1.5. My measurement on this machine is 15.5 s at 125 KB. The guide omits the consequence: a timeout is non-blocking [D] (folded into F-2). |
| Live-verification claims | The story labels the implementer's own RED/GREEN/live evidence **[V]** under a heading that says "not verification" (F-8, NIT). The tests themselves reproduce; the live block of the comment form is consistent with my live observation of the same hook (E-16), but I did not run that exact command. |
| CLAUDE.md contradiction | CLAUDE.md:432 still recommends a `migrate:refresh --env=testing` manual reset, which both layers refuse [V]. EKS-107 records this accurately and leaves it unresolved, as PD-104-6 requires [V]. Not an implementation defect. |
| EKS-106 / EKS-107 status | Both are "OPEN · NOT AUTHORISED", nothing was implemented, and EKS-104 does not expand [V] (PD-104-5 met). |
| EKS-104 acceptance status | Story, CONTEXT, plan and index all say "awaiting Gate 1.7, not accepted" [V]. **Stale:** the backlog index EKS-104 *description* column still says "per-segment testing exemption; fail-safe input handling; 57 tests through the configured hook command" (F-5). |
| Guide 00 index row | Accurate [V]. |

## 11. Scope and experiment-integrity assessment

- The Gate 1.6 code commit touched only the two scripts. The RED commit touched only the test file and the plan. The docs commit touched only documentation and backlog files [V]. Nothing touched `settings.json`, CLAUDE.md, `app/` or other workstreams [V].
- The RED commit precedes GREEN (`4f17bb935` → `d3219f77d`, 54 s apart), and RED fails for the stated reasons [V]. The test file did not change between RED and the final tree (`git diff 4f17bb935 7f0025b91 -- .claude/scripts/tests/` is empty) [V]. GREEN was therefore not achieved by weakening tests.
- Coverage-gap tests assert `returncode == 0`. This pins the boundary deliberately. It is not a protection claim, and it is documented as such [V].
- The plan records risk tier R1 for the round (`settings.json` unchanged). I inspected the classifier claim but did not run the classifier, because it may write observation files. [D]/inspected, not run.

## 12. Finding register

| ID | Severity | Finding | Evidence | Corrective action | Required? |
|---|---|---|---|---|---|
| **F-1** | **MAJOR** | The stdin read is not fail-closed. `INPUT="$(cat)"` ignores read failure, so an empty input reaches the decider and the Q-2 path makes a **protected** command exit 1 (non-blocking). This violates PD-104-2 inside the authorised script. Likelihood is low (it needs `cat` unavailable or a read error), but the defect is structural. | `db-safety-check.sh:25,43`; probe4.py: `db:wipe` gives exit 1 | Let Python read stdin directly (drop `$(cat)` and the `printf` pipe), **or** check the read's status and call `fail_closed` on failure. Add a RED test, e.g. a PATH without `cat`. Update guide 07 and guide 03 if the mechanism changes. | **Required** |
| **F-2** | **MAJOR** | Entry-point failure modes are undocumented, and PD-104-2 is unresolved at the configuration layer. Entry script missing (127), unreadable (126), empty (0), truncated (11); `CLAUDE_PROJECT_DIR` unset (127); entry shell terminated; hook timeout (default 600 s, none configured). None blocks [V exits / D semantics]. Guide 07's exit row "the script not run → 2" is incorrect, and README/03/story "any failure blocks" claims are unqualified. | probe3.py, probe.py, probe2.py; hooks docs on timeout and `onFailure`; `settings.json` hook has no `timeout`/`onFailure` | (a) **Required:** document these paths precisely in guide 07 (exit table and pitfalls), guide 03 and the README, labelled [V]/[D], including the regex-cost-to-timeout consequence. (b) **Principal decision:** whether to add the documented `"onFailure": "block"` (and possibly an explicit `timeout`) to the hook entry. That is a `settings.json` (R2) change, and the running Claude Code version's support for it must first be verified [D]. | (a) required; (b) Principal |
| F-3 | MINOR | The fail-closed message says "Every Bash call is blocked until this is repaired" even for input-specific crashes (e.g. deep-nesting `RecursionError`). It misleads the operator. | probe.py `deep-nesting`; `.sh:31` | Reword it so it does not assert a global lockout when the cause may be the input. | Recommended |
| F-4 | MINOR | Plan `Risks` row: "The testing exemption still applies." Contradicts PD-104-1 and GD-1. | `docs/plans/20261129-1700-db-safety-hook-stdin-contract-plan.md:98` | Correct the row (mutable portion of a runtime artifact, ES-004.3). | Required (doc accuracy, PD-104-4) |
| F-5 | MINOR | Backlog index EKS-104 description is stale: "per-segment testing exemption; fail-safe input handling; 57 tests". | `docs/knowledgeos/backlog/00_index.md` EKS-104 row | Update the description column. | Required (PD-104-4) |
| F-6 | MINOR | EKS-106 is incomplete relative to guide 07 and observed behaviour. It lacks `mi''grate:fresh` and does not record glob (`php artis?n migrate:f`), brace expansion (`migrate:{fresh,}`), `$(printf …)` construction, or non-artisan database clients and raw SQL (`psql … DROP DATABASE`, `mysql`, `dropdb`, tinker statements). Guide 07 also omits the non-artisan class. | probe.py E-17; EKS-106 G-5/G-6 | Record the items in EKS-106 and guide 07 as gaps. **Do not implement** (PD-104-5). | Required (record only) |
| F-7 | MINOR | The "Trust in PATH" pitfall understates environment trust. `BASH_ENV` defining a `python3` function that returns 10 allows a protected command. | probe.py `BASH_ENV` gives 0 | Generalise the pitfall to "trusts the hook process environment (PATH, BASH_ENV, …)". Hardening such as `env -i` or an absolute interpreter is a design choice for the Principal, not required here. | Recommended (doc) |
| F-8 | NIT | The EKS-104 story labels implementer evidence [V] under the heading "the implementer's evidence; not verification". The same issue was F-9 in Gate 1.5. | story lines 69-76 | Relabel it as implementer-reported, or cite this report for what is now independently verified. | Recommended |
| F-9 | NIT | Configured-hook tests run `bash -c`; Claude Code uses `sh -c` [D]. | test file line 63 | Use `sh -c`, or document the choice. | Recommended |
| F-10 | NIT | Duplicate `command` keys: the last value wins. Not reachable through Claude Code's own serialisation [I]. | probe.py | None needed; optionally reject duplicate keys with `object_pairs_hook`, which leads to the Q-2 path. | Optional |
| F-11 | NIT | Missing pinning tests for deep-nesting `RecursionError` (blocks) and environment trust. | §6 | Add tests if F-1 is reworked anyway. | Recommended |

**Counts:** BLOCKER 0 · MAJOR 2 · MINOR 5 · NIT 4.

## 13. Required corrections (before Gate 1.8 acceptance)

1. **F-1.** Make the stdin read fail-closed: RED test first, then the fix, then the guides.
2. **F-2(a).** Document the entry-point, termination and timeout fail-open paths accurately, and correct the guide 07 exit-table row.
3. **F-4, F-5.** Correct the stale plan risk row and the backlog index description.
4. **F-6.** Record the additional coverage gaps in EKS-106 and guide 07 (record only).

## 14. Principal decisions still required [P]

- **PD (new) on F-2(b).** Adopt `"onFailure": "block"`, and possibly an explicit `timeout`, on the DB-safety hook entry in `settings.json` (R2). This would close the entry-point, termination and timeout fail-open paths, subject to verifying support in the installed Claude Code [D]. Alternatively, accept them as residual risk with the deny list as the remaining layer [R].
- **Q-2.** Should unreadable input without a pattern fail open or block? Note that F-1 currently routes local read failures onto this path.
- **EKS-106.** Which gaps to protect, and in which layer.
- **EKS-107.** Testing-database policy and the CLAUDE.md:432 contradiction (a CLAUDE.md binding change needs its own approval).
- Whether F-7 environment hardening is wanted.

## 15. Recommendation for Gate 1.8 [R]

**Do not accept EKS-104 at Gate 1.8 yet.** First, authorise a bounded corrective slice for F-1, F-2(a), F-4, F-5 and F-6, which touches the shell script, its test and the documentation only, with `settings.json` unchanged. The Principal should also decide F-2(b). After that slice, a short focused re-verification of the stdin-read path and the documentation suffices; a full re-verification is not needed. The PD-104-1, PD-104-3 and PD-104-5 outcomes are independently verified and need no rework.

## 16. Independence declaration

- **Read:** `.claude/scripts/db-safety-check.sh`, `db_safety_check.py`, `tests/test_db_safety_check.py`, `README.md`; `.claude/settings.json` (hooks and permissions only); `.claude/settings.local.json` (keys, hooks, and permission entries matching artisan/db patterns only); guides 00/03/07; EKS-104, EKS-106, EKS-107 and the backlog index rows; the plan's Gate 1.6 and Risks sections; the CONTEXT EKS-104 lines; the session log EKS-104 sections; the CLAUDE.md database-testing lines; the Gate 1.5 verification finding lines; the test-presence lines for the three commits; the git log, stats and diffs.
- **Not read:** `.env*`, keys, credentials, `storage/**`, the manual-theory lane, P3B-HOLDOUT.
- **Executed:** read-only git commands (`log`, `show`, `diff`, `status`, `ls-files`, `archive` piped to `tar` into `/tmp`); pytest on HEAD and on the three extracted trees; my probes `/tmp/eks104-g17/probe*.py`, which feed synthetic JSON to the hook and to copies of it under `/tmp`. No command under test was executed. No database access. No artisan command. No `rm -r`, `chmod` or `chown` via Bash (one Python `os.chmod` on a `/tmp` copy). The one long-running process (a hung `cat` caused by my own closed-stdin probe) was ended with `kill` on its PID.
- **Wrote:** only this report file in the repository, plus scratch files under `/tmp/eks104-g17/`. Nothing staged, committed, reset or deleted. No push, merge or acceptance.
- **Independence:** I did not implement any part of EKS-104 and did not rely on the implementer's test results; every [V] above comes from my own reading or execution.
