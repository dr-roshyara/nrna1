#!/usr/bin/env bash
# Stop hook — regenerates docs/publicdigit/TODO.md (the generated PublicDigit TODO list) from the register and the
# backlog, ONLY when PublicDigit work happened today (the PHP script decides).
#
# D-303 (1): a failure is never swallowed. The script's own output stays visible, and a non-zero exit is reported on
# stderr with exit 1: a NON-BLOCKING hook error that the user sees (exit 2 would block stopping, so it is never used).
# PUBLICDIGIT_TODO_ROOT points the script at another repository (the hermetic tests use it).
# Logic and tests: publicdigit-todo-sync.php, tests/Unit/Tooling/PublicDigitTodoSyncTest.php.
set -u
here="$(cd "$(dirname "$0")" && pwd)"
root="${PUBLICDIGIT_TODO_ROOT:-$(cd "$here/../.." && pwd)}"
php "$here/publicdigit-todo-sync.php" --root="$root"
status=$?
if [ "$status" -ne 0 ]; then
    echo "publicdigit-todo-sync FAILED (exit $status): docs/publicdigit/TODO.md may be stale. Run: php .claude/scripts/publicdigit-todo-sync.php --force" >&2
    exit 1
fi
exit 0
