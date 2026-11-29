# EKS-104 — DB-safety hook: read the documented stdin contract (EKS-103 Slice 0)

- **Raised:** 2026-11-29.
- **Source:** "Principal Commission — EKS-103 Gate 1 Actions", decision **PD-2** (Slice 0 authorised, narrowly bounded). Finding: EKS-103 RC-7 and review OD-1 (the deny list partly guards the database; the hook layer is inert).
- **Class:** implementation, R2 (`.claude/settings.json` is the AI runtime binding). Plan: `docs/plans/20261129-1700-db-safety-hook-stdin-contract-plan.md`.
- **Status:** **IMPLEMENTED AND VERIFIED; awaiting the Principal's acceptance.** RED `973fda8e2`, then GREEN: 57/57 tests, plus a live block in the session. Engineering does not accept its own work.

## Problem
`.claude/scripts/db-safety-check.sh` reads the command from `$1`, which `settings.json` fills from `$CLAUDE_TOOL_INPUT`. That variable is not in the documented hook contract; Claude Code delivers the tool call as **JSON on stdin** (`tool_input.command`). Reproduced locally: the documented stdin JSON with an empty `$1` exits 0, so the hook allows everything. Only `permissions.deny` guards the database, and it has no `db:seed` entry.

## Scope (from PD-2, not extended)
1. Read the hook JSON from stdin; extract `tool_input.command`.
2. Missing, malformed, empty or unexpected input is handled safely and visibly.
3. No undocumented environment variables.
4. Keep the deny list; add `Bash(php artisan db:seed*)`.
5. Review prefix, wrapper and compound forms; test them.
6. Tests first, against the real hook interface (the command configured in `settings.json`, fed stdin JSON). Synthetic inputs only; nothing destructive is executed.
7. Developer guide and administrator note.

## Non-goals
No other hook, no hook redesign, no change to the testing-environment exemption policy beyond making it per-segment, no Slice 1 work.

## Acceptance
- The tests in `.claude/scripts/tests/test_db_safety_check.py` pass. They run through the configured hook command.
- The deny list holds the four earlier artisan entries plus `db:seed`.
- The report states the coverage that the tests demonstrate, the limitations, and the false-positive and false-negative risks.
- The Principal accepts. Engineering does not accept its own work.
