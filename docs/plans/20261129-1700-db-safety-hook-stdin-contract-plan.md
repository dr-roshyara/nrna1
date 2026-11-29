# DB-safety hook stdin contract: plan (EKS-104, EKS-103 Slice 0)

| Field | Value |
|---|---|
| **Status** | **APPROVED BY COMMISSION** (PD-2, 2026-11-29). This plan restates the authorised scope; it adds nothing. Any deviation means stop and ask. |
| **Story** | `docs/knowledgeos/backlog/EKS-104-db-safety-hook-stdin-contract.md` |
| **Starting commit** | `65bd64f24` |
| **Risk tier** | **R2** (classifier output; see below) |

Risk tier (`npm run engineering-path:classify`):

| Tier | Path |
|---|---|
| R2 | `.claude/settings.json` |
| R1 | `.claude/scripts/db-safety-check.sh` |
| R1 | `.claude/scripts/db_safety_check.py` |
| R1 | `.claude/scripts/tests/test_db_safety_check.py` |

The overall tier is R2.

Engineering briefing: skipped — not a product change (an AI-runtime safety hook; no bounded-context production code)

## Objective
Make the PreToolUse DB-safety hook read its documented input, stdin JSON, so that it blocks destructive database commands again. Add `db:seed` to the deny list.

## Design decisions
- **DD-1: entry point stays `db-safety-check.sh`.** It reads stdin and passes it to `db_safety_check.py`, so existing references stay valid. If python3 is missing or crashes, the shell script scans the raw input with grep: a match blocks (exit 2); no match warns (exit 1).
- **DD-2: input contract.** The input is stdin JSON. The command is `tool_input.command`. Arguments and environment variables are ignored.
- **DD-3: fail-safe rule.**
  - If the input cannot be parsed, or the command field is missing or not a string, the raw stdin text is scanned.
  - A protected pattern in the raw text means exit 2 (block).
  - Otherwise the result is exit 1, a non-blocking warning shown to the user, so the broken contract is visible.
  - Blocking every malformed input was rejected: if the contract drifted, every Bash call would be blocked.
- **DD-4: patterns.**
  - Case-insensitive substring patterns: `migrate:fresh`, `migrate:refresh`, `db:wipe`, `db:seed`.
  - `migrate…--seed` / `--seeder` in the same segment.
  - Symfony-style abbreviated artisan names (for example `migrate:f`, `db:w`), only in segments that mention `artisan`.
  - Matching the whole command string makes the check conservative: quoted text, `echo` and wrappers all match.
- **DD-5: the testing exemption is per segment.**
  - The command is split on `;`, `&&`, `||`, `|` and newlines.
  - A segment that carries a pattern is exempt only if that same segment carries `--env=testing`, `APP_ENV=testing`, or `DB_DATABASE=<value containing "test">`.
  - The old rule matched anywhere in the command, and `DB_DATABASE.*test` matched any later "test" text. Both were false negatives.
- **DD-6: settings.**
  - Remove `"$CLAUDE_TOOL_INPUT"` from the hook command.
  - Add `Bash(php artisan db:seed*)` to `permissions.deny`.
  - Edit with the Edit tool only. Settings take effect after a session restart.

## Task checklist
- [x] T-1 Story and plan.
- [x] T-2 RED tests through the configured hook command; committed RED (`973fda8e2`; 44 failed, 13 passed).
- [x] T-3 Implemented `db_safety_check.py` and the shell entry point; updated `settings.json`. GREEN: 57/57. Live block verified in the session.
- [x] T-4 Developer guide 07 with the administrator note; updated the README, guide 03 and the index.
- [x] T-5 Committed; reported to the Principal.

## Risks
| Risk | Mitigation |
|---|---|
| False positives (`echo`, grep, docs text containing a pattern) | Accepted as the conservative choice. The block message names the pattern. The testing exemption still applies. |
| False negatives (obfuscation: `mi''grate:fresh`, variables built from pieces, base64, scripts) | Stated as a limitation. The hook is a guard rail, not a sandbox. |
| A settings edit during a session | Claude Code reads hooks at session start. The new script also works with the old command line, because it ignores `$1` and reads stdin. |

## Open questions
- **Q-1:** CLAUDE.md lists `php artisan test --seed` as forbidden; it is not in the deny list or the hook. Out of PD-2 scope. A Principal decision is needed.

## Traceability
EKS-103 RC-7; review OD-1; Gate 1 PD-2; EKS-104.
