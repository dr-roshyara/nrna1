#!/usr/bin/env bash
# PBDIGIT-419 S-6d evidence: the exact, deterministic tested-code hash (the P2 / P3a pattern, extended to database/ and resources/).
# Before the commit: run from the worktree root of branch identity/s6d-redeem-claim-page, with the slice UNCOMMITTED
# on base f4abb8171:  tested-diff-hash.sh
# After the commit:   tested-diff-hash.sh <base> <commit>   (the same stream, built from the committed blobs)
# Stream, in this order:
#   1. the tracked changes under app/, tests/, config/ and database/ (`git diff` against the index before the commit;
#      `git diff --diff-filter=M <base> <commit>` after it);
#   2. every ADDED file under those roots, sorted with the pinned locale, each as a header line
#      "=== <repo-relative path>" followed by its bytes.
# Output: the sha256 of that stream (sha256sum's "<hex>  -" line).
set -euo pipefail
LOCALE=en_US.UTF-8
ROOTS=(app tests config database resources)
if [ $# -eq 0 ]; then
  {
    git diff -- "${ROOTS[@]}"
    for f in $(git ls-files --others --exclude-standard "${ROOTS[@]}" | LC_ALL="$LOCALE" sort); do
      echo "=== $f"
      cat "$f"
    done
  } | sha256sum
else
  BASE="$1"
  COMMIT="$2"
  {
    git diff --diff-filter=M "$BASE" "$COMMIT" -- "${ROOTS[@]}"
    for f in $(git diff --name-only --diff-filter=A "$BASE" "$COMMIT" -- "${ROOTS[@]}" | LC_ALL="$LOCALE" sort); do
      echo "=== $f"
      git show "$COMMIT:$f"
    done
  } | sha256sum
fi
