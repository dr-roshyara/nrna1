#!/usr/bin/env bash
# S-2a-2 evidence (IR-4): the exact, deterministic tested-code hash.
# Run from the worktree root (the repository root of the S-2a-2 branch), with the slice UNCOMMITTED on base 7413de5f7.
#
# Input, in this order:
#   1. `git diff -- app tests`: tracked changes under app/ and tests/, against the index (nothing is staged);
#   2. every UNTRACKED file under app/ and tests/ (`git ls-files --others --exclude-standard app tests`), sorted
#      with the locale pinned below. Each file is emitted as a header line "=== <repo-relative path>" followed
#      by its raw bytes (cat).
# Output: the sha256 of that concatenated stream (sha256sum's "<hex>  -" line).
#
# The locale matters: the original hash (28-tested-code-diff.sha256) was produced under LANG=en_US.UTF-8, whose
# collation orders the untracked paths differently from LC_ALL=C. It is pinned here so that the result is reproducible.
set -euo pipefail
LOCALE="${1:-en_US.UTF-8}"
{
  git diff -- app tests
  for f in $(git ls-files --others --exclude-standard app tests | LC_ALL="$LOCALE" sort); do
    echo "=== $f"
    cat "$f"
  done
} | sha256sum
