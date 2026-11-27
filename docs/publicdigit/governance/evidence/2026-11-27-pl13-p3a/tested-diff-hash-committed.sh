#!/usr/bin/env bash
# PL-13 P3a evidence (review P3a-6): the tested-code hash, reproducible AFTER the commit.
# Usage (from the repository root): tested-diff-hash-committed.sh <base> <commit> [locale]
#   e.g. tested-diff-hash-committed.sh 4c1044dd7 5cf82b87e   → must print the hash recorded in 08 (f0a640d4…021932)
# The stream is the same as tested-diff-hash.sh produced before the commit, because P3a only ADDS files under app/
# and tests/ (no tracked file there is modified; 08 records "Tracked changes under app/ and tests/: 0"):
#   for every file ADDED between <base> and <commit> under app/ and tests/, sorted with the pinned locale,
#   a header line "=== <repo-relative path>" followed by the file's bytes at <commit>.
# The script refuses to run if a tracked file under app/ or tests/ was modified (the stream would then differ).
set -euo pipefail
BASE="$1"
COMMIT="$2"
LOCALE="${3:-en_US.UTF-8}"
if [ -n "$(git diff --name-only --diff-filter=M "$BASE" "$COMMIT" -- app tests)" ]; then
  echo "refused: tracked files under app/ or tests/ were modified between $BASE and $COMMIT" >&2
  exit 2
fi
{
  for f in $(git diff --name-only --diff-filter=A "$BASE" "$COMMIT" -- app tests | LC_ALL="$LOCALE" sort); do
    echo "=== $f"
    git show "$COMMIT:$f"
  done
} | sha256sum
