# 07 — The DB-safety hook (EKS-104): stdin contract, no testing exemption, fail-closed decision mechanism

**Purpose.** The PreToolUse hook `db-safety-check.sh` stops destructive database commands before they run against the development database: *"the user's development database is sacred."* This guide describes the behaviour after the Gate 1.6 corrective round:
- the input contract it follows;
- what it blocks, and what it does not;
- what happens when its own decision mechanism fails;
- how to test and extend it.

**Status.** The Gate 1.8 corrective implementation is complete (Gate 1.7 F-1, F-2a, F-3, F-4, F-5, F-6). It awaits the Gate 1.9 independent verification. **Not accepted.**

**Where it fits.** It is AI-runtime tooling (`.claude/scripts/`), not product code, and lies under no bounded context. It is one of two layers:
- **Layer 1, `permissions.deny`** in `.claude/settings.json`. Claude Code matches it with prefix patterns such as `Bash(php artisan db:wipe*)`. Its matching is Claude Code–internal and **not tested here [D]**.
- **Layer 2, this hook.** A conservative text check over the whole command, covering wrappers, compound commands and abbreviations.

## Key files
| File | Role |
|---|---|
| `.claude/settings.json` (PreToolUse, matcher `Bash\|PowerShell`) | `bash "$CLAUDE_PROJECT_DIR"/.claude/scripts/db-safety-check.sh` (no argument) |
| `.claude/settings.json` `permissions.deny` | `migrate:fresh*`, `migrate:refresh*`, `db:wipe*`, `migrate --seed*`, `db:seed*` |
| `.claude/scripts/db-safety-check.sh` | Entry point. Checks that the decision mechanism is present, runs it **with the hook's stdin** (the shell does not read stdin itself), maps decisions to hook exit codes, and blocks on any failure of the decision mechanism. It cannot block its own failures (see the failure layers). |
| `.claude/scripts/db_safety_check.py` | The decision logic (stdlib only); reads stdin |
| `.claude/scripts/tests/test_db_safety_check.py` | 101 tests (see Testing) |

## Design decisions
- **The defect (EKS-103 RC-7, review OD-1).** Until 2026-11-29 the hook read `"$1"`, filled from the undocumented `$CLAUDE_TOOL_INPUT`. The argument was empty, so the hook allowed every command.
- **Input contract.** The input is a stdin JSON object, and the command is `tool_input.command`. Nothing else is read: no argument, no environment variable. Stdin is read as bytes and decoded as UTF-8 with replacement, so invalid bytes cannot crash the decision.
- **No testing exemption (PD-104-1, PD-104-3; Gate 1.5 F-1).**
  - The first round let `--env=testing`, `APP_ENV=testing` or `DB_DATABASE=…test…` unlock a segment. The independent verification showed that this text can sit in a comment, an `echo` argument, `$(…)`, backticks or a trailing `$0` word, and that `latest_prod` contains "test".
  - Text cannot prove that a command is confined to a test database, so **the exemption is removed, not patched.** Every protected segment is blocked, whatever accompanies it.
  - Test-database isolation is an unresolved policy question (PD-104-6; backlog EKS-107).
- **The decision mechanism fails closed (PD-104-2; F-2, F-3, F-12).**
  - The Python script answers with dedicated codes that no interpreter failure produces.
  - The shell blocks on anything that is not one of them: python3 absent, the script missing or unreadable, a crash, a syntax error, an unexpected code, or a signal.
  - The grep fallback of the first round is **removed**. It could not implement the policy: it had no abbreviations, and it failed open without grep.
- **Unreadable hook input is fail-open when it carries no pattern.**
  - If the JSON is unparseable or not the documented shape, the raw text is scanned.
  - A pattern blocks. Otherwise the hook gives a non-blocking warning, so that one contract drift cannot block every Bash call.
  - This is **fail-open** for that case. It is an open Principal question (plan Q-2).
- **A conservative text match.** A pattern anywhere in a segment counts, including inside quotes, `echo` or a commit message. That is why `echo "php artisan migrate:fresh"` is the safe way to verify the hook: it is blocked, and nothing could run anyway.

## How it works
```python
ALLOW, BLOCK, WARN = 10, 11, 12

_SUBSTRINGS = ("migrate:fresh", "migrate:refresh", "db:wipe", "db:seed")
_MIGRATE_SEED = re.compile(r"\bmigrate\S*\b.*?--seed(?:er)?\b", re.IGNORECASE)
_ABBREVIABLE = {"migrate": ("fresh", "refresh"), "db": ("wipe", "seed")}

def find_violation(command):
    for segment in _SEGMENT_SPLIT.split(command):     # ; && || | & newline
        pattern = protected_pattern(segment)
        if pattern:
            return segment.strip(), pattern          # no exemption
```

**Abbreviations.** Symfony console accepts unambiguous prefixes (`php artisan migrate:f`). `X:Y` tokens are blocked where X is a prefix of `migrate` or `db` and Y is a prefix of a protected name. This applies only in segments that contain the word `artisan`.

**Exit-code contract.**

| Decision script | Hook exit | Meaning |
|---|---|---|
| 10 | 0 | allow |
| 11 | 2 | block; stderr is shown to the model |
| 12 | 1 | unreadable input without a pattern; non-blocking warning to the user (**fail-open**) |
| anything else (0, 1, 2, other codes, a signal) | 2 | **decision mechanism failed: block (fail-closed)**, with a repair message |
| python3 not on PATH | 2 | as above |
| `db_safety_check.py` missing or unreadable | 2 | as above, naming the file |
| stdin cannot be read (a read error inside the decider) | 2 | as above. Since Gate 1.8 the shell no longer reads stdin itself. The former unchecked `$(cat)` let a read failure fall into the fail-open warning (Gate 1.7 F-1). |

**Consequence [R].** If the cause is persistent (python3 or the decision script broken), every Bash call is blocked until the fault is repaired. If the cause is input-specific, only that call is blocked. A human repairs a persistent fault from a terminal: restore the file, put python3 on PATH, and run the tests.

**Failure layers (Gate 1.7 F-2): what fails closed, and what does not.** Fail-closed holds only where this hook's own code runs.

| Layer | Failure | Result | Blocks? |
|---|---|---|---|
| 1. Decision script (`db_safety_check.py`) | python3 absent; script missing, unreadable, crashing or with a syntax error; an invalid code; a signal; a stdin read error | the shell exits 2 | **yes**. Evidence differs by item: everything except the stdin read error is [V, Gate 1.7]. **Stdin read error:** Gate 1.7 found that it did *not* block (exit 1, F-1); Gate 1.8 implemented the correction (implementer evidence); Gate 1.9 independently verified that it blocks [V, Gate 1.9]. |
| 2. Shell entry script (`db-safety-check.sh`) | **entry script missing** (exit 127); unreadable (126); empty (0); truncated (for example 11); the shell process killed | the hook exits with a non-decision code | **no: non-blocking, the command runs** [V exits, Gate 1.7; D semantics] |
| 3. Claude Code runtime | `CLAUDE_PROJECT_DIR` unset (127); hook **timeout** (default 600 s, none configured); the hook not executed at all | non-blocking by Claude Code's documented semantics | **no** [D] |

- Layers 2 and 3 are **not** closed by this hook. The `permissions.deny` prefixes remain the only other layer.
- Claude Code documents an `"onFailure": "block"` hook option. Adopting it is a `settings.json` (R2) change and **a Principal decision (F-2b), not taken**. Support in the installed version must be checked first.

## Testing
```bash
python3 -m pytest .claude/scripts/tests -q
```

| Group | Tests | Interface |
|---|---|---|
| Configuration and deny-list presence | 6 | reads `settings.json` only. The presence of the deny strings is tested, not Claude Code's matching. |
| Protected forms, PowerShell, block message, wrappers and compounds, abbreviations, testing-text leaks (13), allowed commands, documented over-blocking, documented coverage gaps, unreadable input | 71 | **the configured hook command** from `settings.json`, with stdin JSON |
| Stdin read failure (Gate 1.8, F-1): stdin is a directory (read error); `cat` absent from PATH | 2 | **the configured hook command**, with a controlled stdin or PATH |
| Legacy argument ignored | 1 | the script, invoked directly |
| Decision-mechanism failures and code mapping; input-specific crash message (Gate 1.8, F-3) | 16 | a **copy** of both scripts in a temporary directory, with a modified PATH or file. The configured command cannot be broken safely. |
| Documentation matches the code (including the failure layers, Gate 1.8 F-2a) | 5 | reads the guides and the README |

**Total: 101 tests** (Gate 1.8): 6 + 71 + 2 + 1 + 16 + 5. The configured-hook tests run the command with `bash -c`, while Claude Code uses `sh -c` [D]. Gate 1.7 found the results agree (F-9, NIT; not changed).

Every command is a synthetic string. The hook never executes it, and neither do the tests.

## Extending
To protect another command:
1. Add a test first.
2. Add it to `_SUBSTRINGS` (and to `_ABBREVIABLE` for an artisan name).
3. Add a deny entry in `settings.json` if a prefix rule applies.
4. Update the "Coverage gaps" list below and backlog EKS-106.

The tests that pin the documented gaps fail when a gap is closed. That is deliberate: it forces this guide to be updated in the same change.

**Do not reintroduce a textual exemption.** Test-database operations need an explicitly isolated execution mechanism (EKS-107), not a token in the command.

## Pitfalls
- **Over-blocking (accepted).**
  - Any Bash command whose text mentions a pattern is blocked:
    - `grep -rn 'db:seed' docs/`;
    - a `git commit -m` that names one;
    - `echo`;
    - heredocs that write documentation.
  - `migrate … --seed` matches across a whole segment. So prose such as "migrate:reset and test --seed" is blocked too.
  - `php artisan route:list --path=d:w` is blocked as an abbreviation.
  - Workaround: write the text to a file (`git commit -F msg.txt`), or use the Edit/Write/Grep tools rather than Bash.
- **Coverage gaps (NOT protected; pinned by tests; backlog EKS-106).**
  - `migrate:reset`, `migrate:rollback`, `php artisan test --seed`.
  - Sail's `art` alias with abbreviations (`sail art db:w`).
  - Quoted or split names: `db:"wipe"`, `migrate:'fresh'`, `migrate\:fresh`, `mi''grate:fresh`, `art\isan`.
  - Names built from variables (`migrate:$X`), `eval`, base64.
  - Scripts or `composer run` targets that call artisan.
  - Laravel's own internal calls.
  - Non-Bash tools.
- **This is a guard rail, not a sandbox.** It cannot interpret arbitrary shell. Making it a shell parser is explicitly out of scope (PD-104-5).
- **Fail-open on unreadable input without a pattern.** See the design decisions.
- **Trust in the hook's process environment (Gate 1.7 F-7; recorded, not hardened).**
  - A program named `python3` on PATH that exits 10 would allow everything.
  - So would a `BASH_ENV` file defining a `python3` function that returns 10.
  - The hook trusts the environment Claude Code starts it with. An agent's own Bash calls do not normally control that environment [I].
  - Hardening, such as `env -i` or an absolute interpreter path, is a Principal decision.
- **Regex cost.** About 10–15 seconds for a command of roughly 125 KB [V, Gate 1.5 and Gate 1.7].
  - A hook timeout is **non-blocking** (see the failure layers), so roughly 780 KB or more of crafted single-segment text would fail open [I, Gate 1.7].
  - Unrealistic for a single tool call today.
- **Not only artisan.** The hook only recognises the artisan command names above. These are not covered (EKS-106):
  - non-artisan database clients and raw SQL (`psql … DROP DATABASE`, `mysql`, `dropdb`);
  - tinker statements;
  - glob (`artis?n`) and brace expansion;
  - names constructed with `$(printf …)`.
- **Policy conflicts still open (EKS-107).**
  - CLAUDE.md recommends `php artisan migrate:refresh --env=testing`, but both the deny list and this hook refuse it.
  - The sanctioned path today is `php artisan test`.
- **Anonymity (ADR-T11).** Untouched. The hook sees only the command text.

## Administrator instructions
1. **Activation.**
   - Claude Code picks up script changes on the next tool call. The settings did not change in Gate 1.6.
   - If a session still shows the old command (`… "$CLAUDE_TOOL_INPUT"`), restart it or review it in `/hooks`.
2. **Verify safely.** Never run a real destructive command.
   - In a Claude Code session, ask for `echo "php artisan migrate:fresh # --env=testing"`. The expected result is `BLOCKED … Pattern: migrate:fresh`.
   - From a terminal (a human; an agent's own command would be blocked):
     ```bash
     printf '%s' '{"tool_input":{"command":"echo php artisan db:wipe"}}' \
       | bash .claude/scripts/db-safety-check.sh; echo "exit=$?"   # expect exit=2
     ```
3. **Requirement.** python3 on PATH, and `db_safety_check.py` next to the shell script. Without either, **all Bash calls are blocked**: that is fail-closed by design.
4. **"decision mechanism failed" on every call** means python3 or the decision script is broken. Repair it from a terminal, then run `python3 -m pytest .claude/scripts/tests -q`. On a single call it is more likely an input-specific failure.
5. **Silent allow, not lockout.** If `db-safety-check.sh` itself is missing, unreadable, empty or truncated, if `CLAUDE_PROJECT_DIR` is lost, or if the hook times out, Claude Code treats the hook failure as **non-blocking**, and commands run unchecked by this hook (failure layers 2 and 3).
   - Check that the entry script exists, and re-run the safe verification in step 2 after any change to `.claude/`.
6. **Exit-1 warnings on every Bash call** mean the hook input contract has changed. Investigate; do not silence them.

## Evidence
- First round: RED `973fda8e2`, GREEN `9530854c8`.
- Gate 1.5 independent verification: `docs/eks/architecture/brainstorming/20261129-1900-eks-104-independent-verification.md`, ACCEPT WITH CHANGES.
- Gate 1.6: RED `4f17bb935` (29 failed, 68 passed); GREEN `d3219f77d`; documentation `7f0025b91`. All three were reproduced independently at Gate 1.7: `docs/eks/architecture/brainstorming/20261129-2100-eks-104-gate-1-7-independent-verification.md`, ACCEPT WITH CHANGES.
- Gate 1.8 (the implementer's evidence; Gate 1.9 independent verification pending):
  - RED `3b5245b4d`: 4 failed, 97 passed. The F-1 tests exited 1, fail-open.
  - GREEN `44c5a4ba2`: 100 of 101; the guide check passes with this guide's commit.
- [D] Deny-list matching is Claude Code–internal and documented only.

**Traceability:** EKS-104; EKS-103 RC-7; Gate 1 PD-2; Gate 1.5 F-1 … F-12; Gate 1.6 PD-104-1 … PD-104-6; Gate 1.7 F-1 … F-11; Gate 1.8 commission; plan `docs/plans/20261129-1700-db-safety-hook-stdin-contract-plan.md`.
