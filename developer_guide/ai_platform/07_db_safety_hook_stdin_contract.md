# 07 — The DB-safety hook (EKS-104): stdin contract, no testing exemption, fail-closed decision mechanism

**Purpose.** The PreToolUse hook `db-safety-check.sh` stops destructive database commands before they run against the development database: *"the user's development database is sacred."* This guide describes the behaviour after the Gate 1.6 corrective round:
- the input contract it follows;
- what it blocks, and what it does not;
- what happens when its own decision mechanism fails;
- how to test and extend it.

**Status.** Gate 1.6 corrective implementation, awaiting independent verification (Gate 1.7). **Not accepted.**

**Where it fits.** It is AI-runtime tooling (`.claude/scripts/`), not product code, and lies under no bounded context. It is one of two layers:
- **Layer 1, `permissions.deny`** in `.claude/settings.json`. Claude Code matches it with prefix patterns such as `Bash(php artisan db:wipe*)`. Its matching is Claude Code–internal and **not tested here [D]**.
- **Layer 2, this hook.** A conservative text check over the whole command, covering wrappers, compound commands and abbreviations.

## Key files
| File | Role |
|---|---|
| `.claude/settings.json` (PreToolUse, matcher `Bash\|PowerShell`) | `bash "$CLAUDE_PROJECT_DIR"/.claude/scripts/db-safety-check.sh` (no argument) |
| `.claude/settings.json` `permissions.deny` | `migrate:fresh*`, `migrate:refresh*`, `db:wipe*`, `migrate --seed*`, `db:seed*` |
| `.claude/scripts/db-safety-check.sh` | Entry point. Reads stdin, checks that the decision mechanism is present, maps decisions to hook exit codes, and blocks on any failure. |
| `.claude/scripts/db_safety_check.py` | The decision logic (stdlib only) |
| `.claude/scripts/tests/test_db_safety_check.py` | 97 tests (see Testing) |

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
| anything else (0, 1, 2, other codes, a signal), or the script not run | 2 | **decision mechanism failed: block (fail-closed)**, with a repair message |
| python3 not on PATH | 2 | as above |
| `db_safety_check.py` missing or unreadable | 2 | as above, naming the file |

**Consequence [R].** If python3 or the decision script breaks, every Bash call is blocked until the fault is repaired. A human repairs it from a terminal: restore the file, put python3 on PATH, and run the tests.

## Testing
```bash
python3 -m pytest .claude/scripts/tests -q
```

| Group | Tests | Interface |
|---|---|---|
| Configuration and deny-list presence | 6 | reads `settings.json` only. The presence of the deny strings is tested, not Claude Code's matching. |
| Protected forms, PowerShell, block message, wrappers and compounds, abbreviations, testing-text leaks (13), allowed commands, documented over-blocking, documented coverage gaps, unreadable input | 71 | **the configured hook command** from `settings.json`, with stdin JSON |
| Legacy argument ignored | 1 | the script, invoked directly |
| Decision-mechanism failures and code mapping | 15 | a **copy** of both scripts in a temporary directory, with a modified PATH or file. The configured command cannot be broken safely. |
| Documentation matches the code | 4 | reads the guides and the README |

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
- **Trust in PATH.** A program named `python3` that exits 10 would allow everything. The hook trusts the PATH it is given.
- **Regex cost.** About 10 seconds for a 128 KB command [V, Gate 1.5]. Unrealistic for normal use.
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
4. **"decision mechanism unavailable" on every call** means python3 or the decision script is broken. Repair it from a terminal, then run `python3 -m pytest .claude/scripts/tests -q`.
5. **Exit-1 warnings on every Bash call** mean the hook input contract has changed. Investigate; do not silence them.

## Evidence
- First round: RED `973fda8e2`, GREEN `9530854c8`.
- Gate 1.5 independent verification: `docs/eks/architecture/brainstorming/20261129-1900-eks-104-independent-verification.md`, ACCEPT WITH CHANGES.
- Gate 1.6 (the implementer's evidence; independent verification is pending):
  - RED `4f17bb935`: 29 failed, 68 passed.
  - GREEN `d3219f77d`: 95 of 97; the 2 documentation checks pass with this guide's commit.
  - Live block in the EKS session: `echo "php artisan migrate:fresh # --env=testing"` was blocked.
- [D] Deny-list matching is Claude Code–internal and documented only.

**Traceability:** EKS-104; EKS-103 RC-7; Gate 1 PD-2; Gate 1.5 F-1 … F-12; Gate 1.6 PD-104-1 … PD-104-6; plan `docs/plans/20261129-1700-db-safety-hook-stdin-contract-plan.md`.
