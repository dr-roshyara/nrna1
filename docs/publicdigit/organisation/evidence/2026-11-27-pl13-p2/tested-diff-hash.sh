#!/usr/bin/env bash
# PL-13 P2 evidence: the exact, deterministic tested-code hash (the S-2a-2 IR-4 / P3a pattern).
# Before the commit: run from the worktree root of branch organisation/pl13-p2-calendar-store, with the slice UNCOMMITTED
# on base b64cace64:  tested-diff-hash.sh
# After the commit:   tested-diff-hash.sh <base> <commit>   (the same stream, built from the committed blobs)
# Stream, in this order:
#   1. the tracked changes under app/, tests/ and config/ (`git diff` against the index before the commit;
#      `git diff --diff-filter=M <base> <commit>` after it);
#   2. every ADDED file under app/, tests/ and config/, sorted with the pinned locale, each as a header line
#      "=== <repo-relative path>" followed by its bytes.
# Output: the sha256 of that stream (sha256sum's "<hex>  -" line).
set -euo pipefail
LOCALE=en_US.UTF-8
if [ $# -eq 0 ]; then
  {
    git diff -- app tests config
    for f in $(git ls-files --others --exclude-standard app tests config | LC_ALL="$LOCALE" sort); do
      echo "=== $f"
      cat "$f"
    done
  } | sha256sum
else
  BASE="$1"
  COMMIT="$2"
  {
    git diff --diff-filter=M "$BASE" "$COMMIT" -- app tests config
    for f in $(git diff --name-only --diff-filter=A "$BASE" "$COMMIT" -- app tests config | LC_ALL="$LOCALE" sort); do
      echo "=== $f"
      git show "$COMMIT:$f"
    done
  } | sha256sum
fi
