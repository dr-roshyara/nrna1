# 07 — The DB-safety hook reads stdin (EKS-104)

**Purpose.** The PreToolUse hook `db-safety-check.sh` stops destructive database commands before they run against the development database. *"The user's development database is sacred."* This guide explains the input contract it now follows, which commands it blocks, and how to test and extend it.

**Where it fits.** It is AI-runtime tooling (`.claude/scripts/`), not product code, and lies under no bounded context. It is one of two layers:
- **Layer 1, `permissions.deny`** in `.claude/settings.json`. Claude Code matches it before any hook runs, using prefix patterns such as `Bash(php artisan db:wipe*)`.
- **Layer 2, this hook.** It is a text check over the whole command, including wrappers, compound commands and abbreviations.

## Key files
| File | Role |
|---|---|
| `.claude/settings.json` (PreToolUse, matcher `Bash\|PowerShell`) | `bash "$CLAUDE_PROJECT_DIR"/.claude/scripts/db-safety-check.sh` (no argument) |
| `.claude/settings.json` `permissions.deny` | `migrate:fresh*`, `migrate:refresh*`, `db:wipe*`, `migrate --seed*` and, since EKS-104, `db:seed*` |
| `.claude/scripts/db-safety-check.sh` | Entry point: reads stdin, calls the Python decision, falls back to a grep scan |
| `.claude/scripts/db_safety_check.py` | The decision logic (stdlib only) |
| `.claude/scripts/tests/test_db_safety_check.py` | 57 tests through the **configured** hook command |

## Design decisions
- **The defect (EKS-103 RC-7, review OD-1).**
  - Until 2026-11-29, the hook read `"$1"`, which was filled from `$CLAUDE_TOOL_INPUT`. That variable is not part of the documented hook contract.
  - Claude Code sends the tool call as **JSON on stdin**.
  - `$1` was empty, so every command passed: the hook printed nothing and blocked nothing. Only the deny list protected the database.
- **Input contract.**
  - The input is a stdin JSON object, and the command is `tool_input.command`.
  - Nothing else is read: no argument, no environment variable.
- **Fail-safe rule.**
  - If stdin is not that object, the **raw text** is scanned.
  - A protected pattern blocks (exit 2).
  - Otherwise the hook warns with exit 1, which is non-blocking and shown to the user, so that a broken contract becomes visible.
  - Blocking every unreadable input was rejected: one contract drift would block every Bash call.
- **The testing exemption is now per segment.**
  - `--env=testing`, `APP_ENV=testing` and `DB_DATABASE=…test…` unlock only the segment (split on `; && || | &` and newlines) that contains them.
  - Before, `php artisan test --env=testing && php artisan migrate:fresh` passed.
- **A conservative text match.**
  - A pattern anywhere in a segment counts, including inside quotes or `echo`.
  - That is why `echo "php artisan migrate:fresh"` is the safe way to verify the hook: it is blocked, and nothing destructive could run anyway.

## How it works
```python
_SUBSTRINGS = ("migrate:fresh", "migrate:refresh", "db:wipe", "db:seed")
_MIGRATE_SEED = re.compile(r"\bmigrate\S*\b.*?--seed(?:er)?\b", re.IGNORECASE)
_ABBREVIABLE = {"migrate": ("fresh", "refresh"), "db": ("wipe", "seed")}

def find_violation(command):
    for segment in _SEGMENT_SPLIT.split(command):
        pattern = protected_pattern(segment)
        if pattern and not _TESTING_SCOPE.search(segment):
            return segment.strip(), pattern
```

**Abbreviations.** Symfony console accepts unambiguous prefixes, so `php artisan migrate:f` runs `migrate:fresh`. `_abbreviated()` therefore blocks `X:Y` tokens where X is a prefix of `migrate` or `db` and Y is a prefix of a protected name. It does this only in segments that mention `artisan`.

**Exit codes.**

| Python exit | Shell exit | Meaning |
|---|---|---|
| 0 | 0 | allow |
| 2 | 2 | block; stderr is shown to the model |
| 3 | 1 | unreadable input with no pattern; a warning |
| other (crash) | — | the shell runs the raw grep fallback: block on a match, otherwise exit 1 |

If python3 is missing, the shell uses the same fallback.

## Testing
```bash
python3 -m pytest .claude/scripts/tests -q
```
- The tests read the hook command **from `settings.json`** and run it with `CLAUDE_PROJECT_DIR` set and JSON on stdin. They test the configuration and the script together.
- Every command is a string. The hook never executes it.
- Covered:
  - the five protected forms, uppercase, and the PowerShell tool;
  - 15 prefix, wrapper and compound forms: `cd … &&`, `;`, `||`, an env prefix, `env`, `sudo`, `timeout`, `nohup … &`, `bash -c`, `sh -c`, `sail`, `docker compose exec`, `echo`, newline, quoted;
  - six abbreviations;
  - the testing exemption, both allowed and not crossing segments;
  - allowed commands: `php artisan test`, `migrate:status`, `db:show`, `migrate`;
  - empty, malformed, missing-field, non-string and non-object input;
  - the ignored legacy argument;
  - the fallback when python3 is absent.

## Extending
To protect another command, add it to `_SUBSTRINGS` (and to `_ABBREVIABLE` if it is an artisan name), add the deny entry in `settings.json`, and add a test **first**. Keep the grep fallback regex in `db-safety-check.sh` in step.

## Pitfalls
- **False positives.**
  - Any Bash command whose text contains a pattern is blocked: `grep -r "db:seed" docs`, a `git commit -m` that mentions one, or `echo`.
  - Workaround: pass the text through a file (`git commit -F msg.txt`), or search with the Grep tool rather than Bash.
  - The block message names the pattern and the segment.
- **False negatives (not protected).**
  - Obfuscated text: `mi''grate:fresh`, variables assembled from pieces, base64 or `eval`.
  - A script file that runs artisan, such as `bash reset.sh` or `composer run …`.
  - Laravel calling these commands internally, such as `php artisan test --seed` or `RefreshDatabase` seeding. Note that `php artisan test --seed` is forbidden in CLAUDE.md but is not covered; that is open question Q-1 for the Principal.
  - Non-Bash tools.
  - The hook is a guard rail, not a sandbox.
- **`db:seed --env=testing`.** The hook allows it, but the deny list entry `Bash(php artisan db:seed*)` blocks it before the hook runs. The deny list wins; that is accepted.
- **Anonymity (ADR-T11).** Untouched. The hook sees only the command text.

## Administrator instructions
1. **Activation.**
   - Claude Code picked the settings change up in the running session: the live block below shows the new command line.
   - If a session still shows the old command (`… "$CLAUDE_TOOL_INPUT"`), restart it or review the change in `/hooks`.
   - The new script ignores the argument and reads stdin, so it also works under the old command line.
2. **Verify safely.** Never run a real destructive command.
   - In a Claude Code session, ask for `echo "php artisan db:wipe"`. The expected result is `PreToolUse:Bash hook error … BLOCKED … Pattern: db:wipe`.
   - From a shell:
     ```bash
     printf '%s' '{"tool_input":{"command":"echo php artisan db:wipe"}}' \
       | bash .claude/scripts/db-safety-check.sh; echo "exit=$?"   # expect exit=2
     ```
   - Note that the second command is itself blocked when an agent runs it. A human runs it in a terminal.
3. **Requirement.** python3 3.8 or later on PATH. Without it, the grep fallback still blocks the protected patterns, but it has no testing exemption.
4. **Exit 1 warnings on every Bash call** mean the hook input contract has changed. Investigate; do not silence the warning.

## Evidence
- [V] 57/57 tests pass (2026-11-29).
- [V] Live block in the EKS session on 2026-11-29: `echo "php artisan db:wipe"` was blocked with `PreToolUse:Bash hook error: [bash "$CLAUDE_PROJECT_DIR"/.claude/scripts/db-safety-check.sh]: BLOCKED … Pattern: db:wipe`.
- [D] Deny-list matching of wrapped forms is Claude Code–internal. It is documented, not tested here.

**Traceability:** EKS-104; EKS-103 RC-7; review OD-1; Gate 1 PD-2; plan `docs/plans/20261129-1700-db-safety-hook-stdin-contract-plan.md`.
