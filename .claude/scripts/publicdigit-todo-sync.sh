#!/usr/bin/env bash
# Stop hook — regenerates docs/publicdigit/TODO.md (the generated PublicDigit TODO list) from the register and the
# backlog, ONLY when PublicDigit work happened today (the PHP script decides). Never fails the session: any error is
# swallowed. Logic and tests: publicdigit-todo-sync.php, tests/Unit/Tooling/PublicDigitTodoSyncTest.php.
set -u
cd "$(dirname "$0")/../.." || exit 0
php .claude/scripts/publicdigit-todo-sync.php 2>/dev/null || true
exit 0
