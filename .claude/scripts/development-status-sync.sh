#!/usr/bin/env bash
# Stop hook — keeps the AUTOMATIC block of docs/publicdigit/DEVELOPMENT-STATUS.md current (repository facts only) and
# prints a non-blocking reminder when there are commits today but no change-log entry dated today. Never fails the
# session: any error is swallowed. Logic and tests: development-status-sync.php, tests/Unit/Tooling/DevelopmentStatusSyncTest.php.
set -u
cd "$(dirname "$0")/../.." || exit 0
php .claude/scripts/development-status-sync.php 2>/dev/null || true
exit 0
