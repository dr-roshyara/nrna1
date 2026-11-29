#!/usr/bin/env bash
# Database Safety Check Hook (PreToolUse, matcher Bash|PowerShell)
# Blocks destructive database commands unless the same command segment is
# scoped to the testing database.
#
# Input contract (EKS-104, Claude Code hooks documentation): the tool call
# arrives as JSON on STDIN; the command is tool_input.command. Arguments and
# environment variables are NOT read. (Until 2026-11-29 this script read "$1",
# filled from the undocumented $CLAUDE_TOOL_INPUT, which is empty: the hook
# allowed everything — EKS-103 RC-7.)
#
# Protected: migrate:fresh, migrate:refresh, db:wipe, db:seed, migrate … --seed,
# and abbreviated artisan names (migrate:f, db:w …). Decision logic lives in
# db_safety_check.py; tests: .claude/scripts/tests/test_db_safety_check.py.
#
# Exit codes (Claude Code semantics): 2 blocks (stderr shown to the model);
# 1 is a non-blocking warning shown to the user (unreadable input, no pattern);
# 0 allows.
set -u

HERE="$(dirname "${BASH_SOURCE[0]}")"
INPUT="$(cat)"

if command -v python3 >/dev/null 2>&1; then
  printf '%s' "$INPUT" | python3 -I "$HERE/db_safety_check.py"
  rc=$?
  case "$rc" in
    0|2) exit "$rc" ;;
    3)   exit 1 ;;
  esac
  # Any other code means the decision script itself failed: fall through.
fi

# Fallback (python3 missing or crashed): conservative raw-text scan, no
# testing exemption.
if printf '%s' "$INPUT" | grep -qiE 'migrate:fresh|migrate:refresh|db:wipe|db:seed|migrate[^;&|]*--seed'; then
  echo "BLOCKED: destructive database command detected (db-safety-check fallback; python3 unavailable)" 1>&2
  exit 2
fi
echo "db-safety-check: python3 unavailable; raw scan found no protected pattern (command not blocked)" 1>&2
exit 1
