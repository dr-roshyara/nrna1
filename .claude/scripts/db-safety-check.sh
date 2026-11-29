#!/usr/bin/env bash
# Database Safety Check Hook (PreToolUse, matcher Bash|PowerShell)
# Blocks destructive database commands. There is NO testing exemption
# (EKS-104 Gate 1.6, PD-104-1): no text in the command unlocks a block.
#
# Input contract (Claude Code hooks documentation): the tool call arrives as
# JSON on STDIN; the command is tool_input.command. Arguments and environment
# variables are NOT read.
#
# Protected: migrate:fresh, migrate:refresh, db:wipe, db:seed, migrate … --seed,
# and abbreviated artisan names (migrate:f, db:w …). Decision logic lives in
# db_safety_check.py; tests: .claude/scripts/tests/test_db_safety_check.py;
# guide: developer_guide/ai_platform/07_db_safety_hook_stdin_contract.md.
#
# Hook exit codes (Claude Code semantics):
#   0  allow                                   (decision 10)
#   2  block; stderr is shown to the model     (decision 11, or ANY failure of
#      the decision mechanism: fail-closed, PD-104-2)
#   1  non-blocking warning shown to the user  (decision 12: unreadable input
#      without a protected pattern; fail-open)
set -u

HERE="$(dirname "${BASH_SOURCE[0]}")"
DECIDER="$HERE/db_safety_check.py"
# stdin is NOT read here: the decider reads the hook JSON itself, so a read
# error raises inside Python and is not a decision → blocked below
# (Gate 1.8, Gate 1.7 F-1; the former unchecked INPUT="$(cat)" fell open).

fail_closed() {
  {
    echo ""
    echo "BLOCKED: db-safety-check decision mechanism failed ($1)."
    echo "   This call is blocked (fail-closed, PD-104-2)."
    echo "   If the cause is persistent (python3 or $DECIDER broken),"
    echo "   every Bash call will be blocked until it is repaired. Check from a"
    echo "   terminal: python3 -m pytest .claude/scripts/tests -q"
    echo ""
  } 1>&2
  exit 2
}

command -v python3 >/dev/null 2>&1 || fail_closed "python3 not found on PATH"
[ -f "$DECIDER" ] || fail_closed "decision script missing: $DECIDER"
[ -r "$DECIDER" ] || fail_closed "decision script unreadable: $DECIDER"

python3 -I "$DECIDER"
rc=$?
case "$rc" in
  10) exit 0 ;;
  11) exit 2 ;;
  12) exit 1 ;;
esac
fail_closed "decision script returned $rc, which is not a decision"
