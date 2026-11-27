#!/usr/bin/env bash
# PL-13 P3a evidence: the exact, deterministic tested-code hash (the S-2a-2 IR-4 pattern).
# Run from the worktree root of branch governance/pl13-p3a-governance-days, with the slice UNCOMMITTED on base 4c1044dd7.
# Input, in this order:
#   1. `git diff -- app tests`: tracked changes under app/ and tests/ against the index (P3a has none);
#   2. every UNTRACKED file under app/ and tests/, sorted with the pinned locale; each emitted as a header line
#      "=== <repo-relative path>" followed by its raw bytes.
# Output: the sha256 of that stream (sha256sum's "<hex>  -" line).
set -euo pipefail
LOCALE="${1:-en_US.UTF-8}"
{
  git diff -- app tests
  for f in $(git ls-files --others --exclude-standard app tests | LC_ALL="$LOCALE" sort); do
    echo "=== $f"
    cat "$f"
  done
} | sha256sum
