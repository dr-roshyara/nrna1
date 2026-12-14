#!/usr/bin/env bash
# Stop hook — keeps the AUTOMATIC block of docs/publicdigit/DEVELOPMENT-STATUS.md current (repository facts only) and
# prints a non-blocking reminder when there are commits today but no change-log entry dated today.
#
# PBDIGIT-455 slice 455-1 (AC-9; D-303 (1); plan §12): a failure is never swallowed. The script's own output (stdout
# and stderr) stays visible, and a non-zero exit is reported on stderr in the one warning format, with exit 1: a
# NON-BLOCKING hook error that the user sees (exit 2 would block stopping, so it is never used).
# Logic and tests: development-status-sync.php, tests/Unit/Tooling/DevelopmentStatusSyncTest.php and
# tests/Unit/Tooling/PublicDigitBacklogParserTest.php.
set -u
warn() {
    echo "PBDIGIT-455 WARNING [status-sync-failed] development-status-sync: $1; docs/publicdigit/DEVELOPMENT-STATUS.md may be stale — run: php .claude/scripts/development-status-sync.php" >&2
    exit 1
}
cd "$(dirname "$0")/../.." || warn "cannot change to the repository root"
php .claude/scripts/development-status-sync.php
status=$?
[ "$status" -eq 0 ] || warn "exit $status"
exit 0
