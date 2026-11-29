# EKS-104 Gate 1.9 — Independent verification of the Gate 1.8 bounded corrective implementation (DB-safety PreToolUse hook)

- **Role:** Independent Verification Engineer (not the implementer). Date: 2026-11-29.
- **Basis:** the committed repository and my own safe executions. I did not rely on the implementer's report or commit messages.
- **Labels:** [V] independently verified by me · [I] inference · [H] hypothesis · [R] recommendation · [D] documented only (vendor or repo documentation, not executed) · [P] Principal decision.

## 1. Executive conclusion

1. **F-1 is closed for every stdin read error that Python raises** [V]. I ran the configured hook command (`sh -c` and `bash -c`) with stdin set to a directory, a write-only descriptor (EBADF), a closed descriptor 0, and a non-blocking pipe with no data. With no `cat` or no `dirname` on PATH, I sent a protected command. Every case exited **2** (blocked). The shell no longer reads stdin (`db-safety-check.sh:25-27,46`).
2. **Empty stdin is the Q-2 path, as reported** [V]. Input that ends with no bytes exits **1** (warning, fail-open): `/dev/null`, a pipe whose writer died before writing, and a pty whose master is closed. On a pty with a closed master, the kernel returns EOF, not EIO, so that case is empty input and not a read error. A writer that dies mid-payload *before* the pattern also exits 1. *After* the pattern, the raw scan blocks (2). These are behaviours to record, not decisions for me.
3. **One residual read anomaly remains, and it is narrow** [V induced / H realism]. If the hook's stdin is a **non-blocking** pipe and the payload arrives in two writes, `sys.stdin.buffer.read()` stops at EAGAIN and returns the partial bytes without an error. The protected command later in the payload then exits **1** (fail-open). Claude Code is unlikely to give a hook a non-blocking stdin [H]. If Q-2 is decided as "block", this case closes too (G19-1, MINOR).
4. **No regressions** [V]. All 21 testing-text leak forms, 23 protected, wrapped and abbreviated forms and the PowerShell tool exit 2. The 6 allowed commands exit 0. Codes 10/11/12 map to 0/2/1, and 0/1/2/3/7/13/120/255 and a signal map to 2. Every decision-script failure mode blocks. Invalid UTF-8, NUL bytes and deep nesting are handled without a traceback. There is no exemption branch in the code. A live probe in this session was blocked by the installed hook.
5. **Tests** [V]. HEAD: 101 passed. RED reproduced: 4 failed, 97 passed. GREEN reproduced: 1 failed, 100 passed. Final: 101 passed. The 6 + 71 + 2 + 1 + 16 + 5 breakdown matches my count. Both F-1 tests run the configured command. The EISDIR test fails at Python **interpreter start-up** (`init_sys_streams`), not inside the decider's `read()`. No test exercises an exception raised by the read itself (G19-3).
6. **Documentation** is substantially accurate for all three failure layers. One label overstates the evidence: guide 07 line 76 cites "[V, Gate 1.7]" for "a stdin read error blocks", but Gate 1.7 found the opposite (G19-2). Other small items are stale (NITs).
7. **`onFailure`** is supported by the installed Claude Code version according to the vendor documentation [D]: v2.1.332 is installed, and v2.1.295 or later is required. I did not exercise it. Setting it to `block` would also turn exit 1 (the Q-2 warning) into a block [D/I]. That is a policy interaction the Principal should know about.
8. **Scope integrity holds** [V]. `settings.json`, `db_safety_check.py`, CLAUDE.md, EKS-100…103, EKS-105 and PublicDigit files are untouched by the Gate 1.8 commits. The Gate 1.7 report is unchanged (sha256 `bf07a338…4c57b`).

## 2. Outcome

**ACCEPT WITH CHANGES.** 0 BLOCKER · 0 MAJOR · 3 MINOR · 4 NIT.

- **One correction is required:** G19-2, a single evidence label in guide 07.
- **The rest is recommended.**
- **Acceptance of EKS-104 is not mine to give** [P].

## 3. Repository and commit identification

Branch `election-flow-updated`; HEAD `f1c496fc7`. The actual sequence from `git log` [V]:

| Order | Commit | Kind | Changed |
|---|---|---|---|
| 0 | `f8d29f952` | other session (baseline) | n/a |
| 1 | `3b5245b4d` | **RED** (parent `f8d29f952`) | `.claude/scripts/tests/test_db_safety_check.py` only (+55) |
| 2 | `44c5a4ba2` | **GREEN** (parent `3b5245b4d`) | `.claude/scripts/db-safety-check.sh` only (+9/−6) |
| 3 | `5f83693bd`, `c9c5ab56d` | other sessions (knowledgeos) | no EKS-104 path |
| 4 | `e5218ffc6` | **documentation and records** | CONTEXT, README, session log, guide 03, guide 07, backlog index, EKS-104, EKS-106, plan |
| 5 | `fd4f49b12` | other session | no EKS-104 path |
| 6 | `f1c496fc7` | **reporting-only addendum** | EKS-104 story only (+25) |

- `git log 4ad4ef73d..HEAD` over all EKS-104 paths returns exactly commits 1, 2, 4 and 6 [V].
- `git diff e5218ffc6 HEAD` over the EKS-104 files differs only by the addendum in the story [V].
- The working tree has no change in any EKS-104 file [V]. The 39 uncommitted entries belong to other sessions.

## 4. Methodology

- **Reading.** I read the scripts at HEAD and the diffs of all four commits. I read the full text of guide 07, the Gate 1.8 parts of guide 03, the README, the plan, EKS-104, EKS-106, the index, CONTEXT and the session log (EKS sections), and the Gate 1.7 findings and evidence sections.
- **Test runs.**
  - I ran the suite in the repository.
  - I extracted three trees to `/tmp/eks104-g19/{red,green,final}` with `git archive`:
    - **red:** the scripts, settings and guides at `f8d29f952`, plus the test file at `3b5245b4d`;
    - **green:** `44c5a4ba2`;
    - **final:** `f1c496fc7`.
  - I ran pytest in each tree with `PYTHONDONTWRITEBYTECODE=1`.
- **Probes** (my own; synthetic strings, never executed):
  - `/tmp/eks104-g19/probe_f1.py`: stdin conditions through the configured command, read from `settings.json` and run with `/bin/sh -c` and `bash -c`, `CLAUDE_PROJECT_DIR` set to the repository.
  - `/tmp/eks104-g19/probe_read.py`: what Python's read observes on a pty and on a non-blocking pipe.
  - `/tmp/eks104-g19/probe_regress.py`: leak, protected and allowed forms, Q-2 inputs and gaps through the configured command; decision-mechanism failures on a `/tmp` copy of the HEAD scripts.
  - One live Bash call that mentions a protected name (`echo`), to observe the installed hook.
- **Other checks.**
  - The risk classifier (read-only) on the two Gate 1.8 code paths.
  - `claude --version`.
  - The vendor hooks documentation (https://code.claude.com/docs/en/hooks).

## 5. Evidence table

| # | Check | Result | Label · evidence |
|---|---|---|---|
| E-1 | The shell does not read stdin | `INPUT="$(cat)"` and the `printf` pipe are removed; `python3 -I "$DECIDER"` inherits stdin | [V] `db-safety-check.sh:25-27,46`; diff of `44c5a4ba2` |
| E-2 | The decider is unchanged in Gate 1.8 | last change `d3219f77d` (Gate 1.6) | [V] `git log -- db_safety_check.py` |
| E-3 | Read error: directory as stdin | exit 2. Python fails at **start-up** (`init_sys_streams … is a directory`, rc 1), and the shell blocks | [V] probe_f1; `python3 -I -c pass < dir` gives rc=1 |
| E-4 | Read error: write-only fd (EBADF) holding a protected payload | exit 2: `OSError(9)` inside `main()`, then exit 1, then blocked | [V] probe_f1 |
| E-5 | stdin closed (fd 0 closed) | exit 2: `sys.stdin` is None, `AttributeError`, blocked | [V] probe_f1 |
| E-6 | Non-blocking pipe, no data at the first read | exit 2: `read()` returns None, `AttributeError`, blocked | [V] probe_f1 |
| E-7 | Non-blocking pipe, payload split by a 1.5 s delay, pattern in the second part | **exit 1** (fail-open). Python returns 36 partial bytes, with no error | [V] probe_f1, probe_read (G19-1) |
| E-8 | No `cat` on PATH, protected payload | exit 2: decision 11 (pattern found) | [V] probe_f1 |
| E-9 | No `dirname` on PATH | exit 2: the decider path becomes `/db_safety_check.py`, "decision script missing" | [V] probe_f1 (Gate 1.7 had this as [I]) |
| E-10 | **Empty stdin** (`/dev/null`) | **exit 1**: Q-2 warning, fail-open | [V] probe_f1, probe_regress |
| E-11 | Pipe writer SIGKILLed before writing | exit 1 (EOF, empty, so Q-2) | [V] |
| E-12 | pty slave with the master closed | exit 1. The kernel returns **EOF (b'')**, not EIO, so it is empty input | [V] probe_read: `os.read` gives `b''` |
| E-13 | Writer killed mid-payload before the pattern / after it | exit 1 (truncated, Q-2) / exit 2 (raw scan) | [V] |
| E-14 | 21 testing-text leak forms (Gate 1.5/1.7 set plus my own: NBSP, tab, CRLF, upper case, heredoc, `--database=sqlite_testing`, `--seed=1`, `--seeder X`) | all exit 2 | [V] probe_regress |
| E-15 | 23 protected, wrapped and abbreviated forms (sudo, timeout, nohup, sail, docker, `&& \|\| \| &` newline, `bash -c`, `echo`, `migrate:f`, `db:w`, `mig:fr`, `d:w` …); PowerShell tool | all exit 2 | [V] |
| E-16 | Allowed: `git status`, `php artisan test`, `php artisan migrate`, `migrate:status`, `ls -la`, `route:list` | all exit 0 | [V] |
| E-17 | Documented EKS-106 gaps (`migrate:reset`, `rollback`, `test --seed`, `sail art db:w`, `db:"wipe"`, `migrate:$X`, `artis?n`, `psql DROP`) | all exit 0, as documented | [V] |
| E-18 | Q-2 inputs: whitespace, non-JSON, array, missing field → 1; truncated with pattern, non-string command with pattern → 2 | as documented | [V] |
| E-19 | Invalid UTF-8 with / without pattern; raw NUL; deep nesting (RecursionError) | 2 / 0 / 2 / 2; no traceback | [V] |
| E-20 | Legacy `CLAUDE_TOOL_INPUT` carrying a protected command, safe stdin | exit 0 (env ignored) | [V] |
| E-21 | Decision codes on a copy: 10→0, 11→2, 12→1; 0,1,2,3,7,13,120,255→2; signal→2; decider missing, unreadable (mode 0), syntax error, crash, python3 absent → 2 | as specified | [V] probe_regress |
| E-22 | No textual exemption | no allow branch in `protected_pattern`/`find_violation` (`db_safety_check.py:53-69`); file unchanged since Gate 1.6; all leak forms block | [V] |
| E-23 | Live installed hook | my `echo "php artisan db:wipe …"` call was refused with "PreToolUse:Bash hook error: [bash "$CLAUDE_PROJECT_DIR"/.claude/scripts/db-safety-check.sh]: BLOCKED … Pattern: db:wipe" | [V] live |
| E-24 | Configured command | `bash "$CLAUDE_PROJECT_DIR"/.claude/scripts/db-safety-check.sh`, no `timeout`, no `onFailure` | [V] `settings.json:9` |
| E-25 | F-7 environment trust | `BASH_ENV` defining `python3(){ return 10; }` with a protected payload still exits 0: recorded, not hardened (as authorised) | [V] probe_regress; guide 07:132-136 |
| E-26 | Risk tier of the Gate 1.8 code paths | classifier: R1 for both; the plan records R1 | [V] `eks_path.py classify` |

## 6. Test results

| Run | Result | Label |
|---|---|---|
| HEAD: `python3 -m pytest .claude/scripts/tests -q -p no:cacheprovider` | **101 passed** (Python 3.13.2, bash 5.3.9, non-root) | run independently [V] |
| RED: `3b5245b4d` test file on the `f8d29f952` scripts, settings and guides | **4 failed, 97 passed**. The failures are the 2 F-1 tests (both exit **1**, with the fail-open warning in stderr; reasons are `cat: -: Is a directory` and `cat: command not found`), the F-3 message test ("Every Bash call is blocked" present), and the guide 07 failure-layer test ("or the script not run" present) | reproduced [V] |
| GREEN: `44c5a4ba2` tree | **1 failed, 100 passed**. The failure is `test_guide_07_documents_entry_point_failures_as_non_blocking`, closed by `e5218ffc6` | reproduced [V] |
| Final: `f1c496fc7` tree | **101 passed** | reproduced [V] |
| Breakdown 6 + 71 + 2 + 1 + 16 + 5 | Matches my count from `--collect-only`. 6 = 1 + 5. 71 = 9 + 1 + 1 + 15 + 6 + 13 + 9 + 3 + 6 + 8. 2 = F-1. 1 = legacy. 16 = 1 + 1 + 1 + 1 + 1 + 6 + 1 + 3 + 1 (F-3). 5 = 1 + 1 + 3 | [V] |

**Assessment of the new tests.**
- `test_stdin_read_error_blocks_through_configured_hook` and `test_protected_command_blocks_without_cat_on_path` run **the command string read from `settings.json`** through `bash -c`, with `CLAUDE_PROJECT_DIR` set. So they exercise the configured hook path, not an isolated function [V by reading, test file lines 406-438].
- **The EISDIR case does not reach the decider's `read()`.** Python aborts during stream initialisation, with rc 1 [V, E-3]. The test proves that the shell blocks on an interpreter start-up failure. It does not prove that an exception from `sys.stdin.buffer.read()` blocks. My E-4 and E-5 prove the latter independently, but no committed test pins it (G19-3).
- **The no-`cat` test is a regression pin.** After GREEN nothing calls `cat`, so it passes by construction (decision 11). That is appropriate.
- **The F-3 test uses a script copy.** That is appropriate for a message check.
- **Not covered by tests:**
  - EBADF or closed stdin (read errors raised inside `main()`);
  - a partial read from a non-blocking stdin (E-7);
  - an empty stdin from a dead writer (it is the same path as the existing empty-input test);
  - layers 2 and 3 (documented only);
  - `sh -c` fidelity (F-9, left as it was; my probes ran both shells and agree).
- **Inspected, not run:** nothing material. **Inconclusive:** none.

## 7. F-1 entry-point verification

| Condition | Class | Exit (`sh -c` = `bash -c`) | Blocks? |
|---|---|---|---|
| stdin is a directory | read error at interpreter start-up | 2 | yes [V] |
| write-only fd (EBADF) | read error in `read()` | 2 | yes [V] |
| fd 0 closed | stdin absent | 2 | yes [V] |
| non-blocking, no data yet | EAGAIN with no bytes | 2 | yes [V] |
| non-blocking, data in two writes | EAGAIN after partial bytes, **swallowed by Python** | **1** | **no** [V induced] |
| no `cat` on PATH | former F-1 trigger | 2 | yes [V] |
| no `dirname` | path resolution | 2 | yes [V] |
| `/dev/null`, dead writer with no bytes, closed pty master | **EMPTY** (EOF, 0 bytes) | **1** | **no: the Q-2 path** [V] |
| dead writer, truncated before the pattern | EOF, partial | 1 | no: the Q-2 path [V] |
| dead writer, truncated after the pattern | EOF, partial | 2 | yes (raw scan) [V] |

**Conclusion.**
- No read failure that Python **raises** reaches exit 1 or exit 0 for a protected command [V].
- **Empty input** behaves exactly as the addendum reports: it is indistinguishable from empty JSON and takes the Q-2 warning [V]. I record this and decide nothing.
- The one non-raised read anomaly (E-7) is G19-1. Whether Claude Code can deliver a non-blocking or segmented stdin to a hook is [H]; I expect it does not, because a spawner's child end of a pipe is normally blocking [I].

## 8. Regression verification

- **Everything in E-14 … E-23 passed** [V]:
  - all Gate 1.5 and Gate 1.7 leak and exemption attempts;
  - all protected, wrapped and abbreviated forms;
  - the 10/11/12 mapping and every invalid code;
  - every decision-script failure mode;
  - invalid UTF-8;
  - the live installed hook.
- **No textual exemption reappeared** [V, E-22].
- **The F-3 message** (`db-safety-check.sh:29-40`) now reads: "This call is blocked (fail-closed, PD-104-2). If the cause is persistent (python3 or <decider> broken), every Bash call will be blocked until it is repaired." It is accurate for both input-specific and persistent causes [V, E-21 crash output].
  - For a stdin read error, the message reports "decision script returned 1, which is not a decision". The stdin error itself appears only in the preceding stderr line, and the message's "persistent cause" list does not mention the input (NIT, G19-7).

## 9. Documentation assessment

| Item | Assessment |
|---|---|
| **F-2(a), guide 07 failure layers** (lines 72-81) | **Layer 1 (decision script) blocks:** accurate [V, E-3…E-6, E-21]. **Layer 2 (entry script missing 127, unreadable 126, empty 0, truncated 11) and layer 3 (`CLAUDE_PROJECT_DIR` unset, timeout 600 s, not executed) do not block:** consistent with the vendor documentation [D]. The exit codes are Gate 1.7 [V]; I did not re-run them. The wrong row "or the script not run → 2" is removed [V]. Line 72: "Fail-closed holds only where this hook's own code runs." No claim that the entry point fails closed remains in guide 07 [V]. **Overstated label:** line 76 ends with "**yes** [V, Gate 1.7]" for a row that includes "a stdin read error". Gate 1.7 verified the opposite (its E-7). This report now verifies it (E-3 … E-6), with the E-7 caveat (G19-2). |
| Guide 07 exit table, line 68 | "stdin cannot be read (a read error inside the decider) → 2" is true for raised errors, and E-3 is technically an interpreter start-up error. It is silent about the swallowed non-blocking partial read (G19-1, documentation part). |
| Guide 07 administrator note 5, lines 163-164 | Accurate "silent allow, not lockout" [D/V]. |
| Guide 07 `onFailure`, lines 80-81 | "Support in the installed version must be checked first": now answered [D] (§10). It does not mention that `block` would also turn the Q-2 exit 1 into a block (G19-5). |
| Guide 07 line 3, "behaviour after the Gate 1.6 corrective round" | Stale by one gate (NIT, G19-5). |
| Guide 03, lines 86-92 | The qualification is correct (decision script vs entry script, timeout). **Stale:** line 90, "97 tests … 15 … script copies", sits under a "Gate 1.6" heading that now also holds Gate 1.8 bullets. Diagram lines 62 and 77 quote the old message "decision mechanism unavailable"; the code now says "failed". Diagram line 65, "Gate->>Dec: stdin bytes", is loosely right, since the decider inherits stdin (NIT, G19-4). |
| README, line 20 | Accurate: "Any failure of the **decision script** blocks … a stdin read error (Gate 1.8). Failures of the entry script itself, a lost `CLAUDE_PROJECT_DIR`, or a hook timeout do NOT block." [V/D] |
| F-4, plan Risks | Corrected: "There is no testing exemption (removed at Gate 1.6…)". A new row for entry and runtime failures has been added [V, plan lines 115-118]. Accurate. |
| F-5, index | The EKS-104 row now says "no textual testing exemption … decision script fail-closed, including stdin read errors … entry-point and runtime failures documented as non-blocking; 101 tests" [V]. Accurate. |
| F-6, EKS-106 | G-8 … G-12 added, with a "recording only, nothing implemented" note [V]. Guide 07 also lists `mi''grate:fresh` (line 125) and the non-artisan class (lines 140-144) [V]. E-17 confirms that they are not blocked. Accurate. (The EKS-106 row in the index still describes only the Gate 1.5 gaps; that is outside the F-5 scope.) |
| F-7 | Documented as a limitation in guide 07 lines 132-136, explicitly "recorded, not hardened". No hardening in the code [V, E-25]. |
| Stale or overstated search | "any failure", "fail-closed" and old counts searched across the final files. The remaining "Any failure of the decision mechanism" (`db-safety-check.sh:17-18`; story line 97, inside the Gate 1.6 historical section) is scoped to the decision mechanism or is historical. The only live stale count is guide 03 line 90 (G19-4). No exemption is recommended anywhere. |
| Implementer evidence labels | The Gate 1.8 report in the story is correctly titled "implementer's evidence; not independent verification", and items 6-8 say "Implementer-run". The **addendum** (`f1c496fc7`) labels its own items 3, 4, 17, 18 and 19 **[V]** and writes "Correction outcome [V, implementer]". That is the Gate 1.7 F-8 pattern again (NIT, G19-6). Guide 07 line 171 correctly says "the implementer's evidence". |
| Addendum facts | Items 18 and 19 are true [V, §11]. The Q-2 dependency statement is true [V, E-10]. "A read error … blocks" is true except for E-7. Item 4 (35-file baseline) cannot be reconstructed; it is not contradicted. |
| Session log and CONTEXT (EKS sections) | Consistent with the commits. They state "not accepted" and list the open decisions [V]. |

## 10. onFailure support evidence (read-only; no change made)

- **Installed version:** `claude --version` gives **2.1.332 (Claude Code)** [V].
- **Vendor documentation** (code.claude.com/docs/en/hooks) [D]:
  - `onFailure` (`"continue"` or `"block"`) on command hooks "Requires Claude Code v2.1.295 or later".
  - The documented failures are "Can't start", "Exit code other than 0 or 2" and "Timeout". With `block`, "a failure does what exit code 2 does on that event".
  - On PreToolUse, "a timed-out command … hook doesn't block the tool call, except for hooks whose failure blocks the action".
  - The default timeout is 600 s. Command hooks run with `sh -c` on Linux.
- **Status:** **supported by the documentation for the installed version [D]; not exercised [no V].**
- **Interaction [I from D]:**
  - Under `onFailure: "block"`, the hook's exit **1** (decision 12, the Q-2 warning) is an "exit code other than 0 or 2" and would **block**.
  - Adopting `onFailure` therefore also decides Q-2 toward block, and it closes G19-1 and the empty-stdin case.
  - Layer-2 entry-script failures (127, 126, 11) would block. An *empty* entry script exits 0 and would still allow [I].

## 11. Scope integrity

- **Files changed by the Gate 1.8 commits** (`git show --stat`) [V]:
  - `3b5245b4d`: the test file only;
  - `44c5a4ba2`: the `.sh` only;
  - `e5218ffc6`: 9 documentation and record files (listed in §3);
  - `f1c496fc7`: the story only.
- **Not touched by any Gate 1.8 commit** [V]:
  - `.claude/settings.json` (last change `d3219f77d`);
  - `db_safety_check.py` (last change `d3219f77d`);
  - CLAUDE.md, `.claude/CLAUDE.md`;
  - EKS-100…103 and EKS-105 files;
  - PublicDigit or `app/` files.
- **Gate 1.7 report:** sha256 `bf07a3386d872458101778b837b0b1ed8ed6b02d58b06cfda9cd0a5f48b4c57b`, matching the expected value. It has not been modified since `4ad4ef73d` [V].
- **Excluded items not implemented** [V by reading the diffs]: `onFailure`, Q-2, EKS-106, EKS-107, BASH_ENV or PATH hardening.

## 12. Finding register

| ID | Severity | Finding | Evidence | Corrective action | Required? |
|---|---|---|---|---|---|
| G19-1 | MINOR | A **non-raised** read anomaly still reaches fail-open. On a non-blocking stdin, `sys.stdin.buffer.read()` returns the partial bytes at EAGAIN without an error. A protected command in the later part of the payload exits 1. The realism is low [H]. The same truncation from a dead writer is plain Q-2. | E-7; probe_read (36 partial bytes); `db_safety_check.py:129` | Either (a) let Q-2 or `onFailure` decide it (both close it), or (b) a bounded change: read with a loop that treats EAGAIN or a short non-EOF read as an error (or clear `O_NONBLOCK` first), plus a test. Meanwhile, qualify guide 07 line 68: "read errors that Python raises". | Recommended; (a) is a Principal decision |
| G19-2 | MINOR | Guide 07 line 76 labels "a stdin read error … blocks" as **[V, Gate 1.7]**. Gate 1.7 verified the opposite (its E-7, exit 1). The label overstates its source. | guide 07:76; Gate 1.7 report §5 E-7, §8 | Relabel the stdin part as "[implementer, Gate 1.8; V Gate 1.9]" or cite this report. Keep [V, Gate 1.7] for the other items. | **Required** (evidence accuracy) |
| G19-3 | MINOR | The F-1 "read error" test induces EISDIR, which fails at interpreter **start-up**, not inside `main()`'s `read()`. No committed test pins an exception raised by the read itself. The story (item 10) and guide 07 line 92 call it a read error. | E-3 (rc 1 from `init_sys_streams`); test lines 415-424 | Add configured-command tests for a write-only fd (EBADF) and a closed fd 0. Describe EISDIR accurately. | Recommended |
| G19-4 | NIT | Guide 03 is stale: line 90 says "97 tests … 15 copies"; diagram lines 62 and 77 quote "decision mechanism unavailable"; Gate 1.8 bullets sit under the "Gate 1.6" heading. | guide 03:62,77,86-92 | Update the count (101; 16 copies; 2 F-1), the message text, and split out a Gate 1.8 note. | Recommended |
| G19-5 | NIT | Guide 07 line 3 says "after the Gate 1.6 corrective round". Lines 80-81 say support "must be checked first" (now [D] supported in 2.1.332) and omit that `block` also converts the Q-2 exit 1 into a block. | guide 07:3,80-81; §10 | Update the wording; record the interaction for the Principal. | Recommended |
| G19-6 | NIT | The addendum labels implementer evidence [V] and "[V, implementer]" (the Gate 1.7 F-8 pattern again). | `f1c496fc7`, story addendum table | Relabel it as implementer-reported. | Recommended |
| G19-7 | NIT | The fail-closed message for a stdin read error names only python3 or the decider as persistent causes, and the actual cause appears only on the line before. | `db-safety-check.sh:31-36`; E-4 output | Optionally add "or the hook input" to the message. | Optional |

## 13. Required corrections

1. **G19-2:** correct the evidence label on guide 07 line 76. This is a documentation-only change in an authorised file.

Nothing else is required to satisfy the Gate 1.8 scope. G19-1 and G19-3 are recommended. G19-1 can be absorbed by a Q-2 or `onFailure` decision.

## 14. Principal decisions still required [P]

- **Q-2:** empty or unparseable input without a pattern stays fail-open (exit 1). This now covers empty stdin (E-10 … E-13) and the residual G19-1.
- **F-2(b) `onFailure: "block"`:** supported for 2.1.332 per the documentation [D].
  - It would close layers 2 and 3 (except an empty entry script, which exits 0 [I]) and timeouts.
  - It would **also make exit 1 block**, which decides Q-2 by side effect [I].
  - It is an R2 `settings.json` change. Live behaviour must be verified before relying on it.
- **Environment hardening (F-7):** BASH_ENV or PATH trust is still exploitable by whoever controls the hook environment [V, E-25].
- **EKS-106** (coverage gaps; confirmed open, E-17) and **EKS-107** (testing-database policy): unchanged.
- **Acceptance of EKS-104.**

## 15. Recommendation for Gate 2.0

- Apply G19-2. Optionally apply G19-3 … G19-6 in the same small documentation and test slice.
- Then the Principal can consider acceptance of EKS-104's in-scope behaviour. Q-2 and `onFailure` should be decided together, because `onFailure: "block"` changes Q-2's outcome.
- If `onFailure` is adopted, verify it live: an absent entry script, and a decision-12 input, must both be refused.

## 16. Independence declaration

- **Read:**
  - the four target commits and their diffs;
  - `.claude/scripts/db-safety-check.sh`, `db_safety_check.py`, `tests/test_db_safety_check.py`, `README.md`;
  - `.claude/settings.json` (read only);
  - guides 07 and 03;
  - the plan;
  - EKS-104, EKS-106 and the backlog index;
  - the EKS sections of CONTEXT and of the session log diff;
  - the Gate 1.7 report (findings, evidence and failure sections);
  - the vendor hooks documentation.
- **Not opened:** `.env*`, keys, credentials, `storage/`, or the manual-theory tree.
- **Executed:**
  - pytest (HEAD and three `/tmp` trees);
  - my probes `/tmp/eks104-g19/probe_f1.py`, `probe_read.py` and `probe_regress.py`, with synthetic strings only, never executed as commands;
  - read-only `git log`, `show`, `diff`, `archive` and `status`;
  - `sha256sum`;
  - the risk classifier;
  - `claude --version`;
  - one live `echo` probe, which the installed hook blocked.
- **Not executed:** no artisan, database or destructive command.
- **Written:** only this report file in the repository. Scratch files are under `/tmp/eks104-g19/`. I modified, staged and committed nothing else. I changed no setting or hook.
- **Implementer evidence:** cited as implementer evidence only. Every [V] above is my own observation.
