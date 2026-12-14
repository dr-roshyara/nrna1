#!/usr/bin/env bash
# PBDIGIT-456 F-4/F-5: which commits appended to the main tree's local copy of the tracked log, and why the others did not.
# usage: bash f4-f5-accounting.sh   (run from the repository root, read-only)
set -u; T=$(mktemp); L=engineering/verification/observations/test-presence.jsonl; B=7823b93ac
git diff -U0 -- $L | grep '^+{' | python3 -I -c "import sys,json; [print(json.loads(l[1:])['commit']) for l in sys.stdin]" > "$T"
echo "lines appended in this worktree since $B: $(wc -l < "$T") ($(grep -c "^$B" "$T") of them for $B itself)"
echo "run: $(date -u +%Y-%m-%dT%H:%MZ) at $(git rev-parse --short HEAD)"
W=$(mktemp); git worktree list --porcelain | awk '/^worktree /{print $2}' | while read w; do [ -d "$w" ] || continue; git -C "$w" reflog --format='%H %gs' HEAD 2>/dev/null | grep -E ' commit' | awk -v w="$(basename "$w")" '{print $1, w}'; done > "$W"
n=0; m=0; o=0
for s in $(git rev-list $B..HEAD); do sh=$(git rev-parse --short $s)
  if grep -q "^$sh" "$T"; then n=$((n+1)); elif [ $(git log -1 --format=%P $s | wc -w) -gt 1 ]; then m=$((m+1)); else o=$((o+1)); fi; done
echo "commits on HEAD after $B: $(git rev-list --count $B..HEAD) = $n made here (one line each) + $m merge commits (git merge runs post-merge, not post-commit) + $o made in other worktrees (they wrote their own copies)"
echo "non-merge commits not made here, attributed by the HEAD reflog of the worktree that made them (a 'commit' entry):"
for s in $(git rev-list --no-merges $B..HEAD); do sh=$(git rev-parse --short $s); grep -q "^$sh" "$T" && continue; w=$(grep "^$s " "$W" | head -1 | cut -d' ' -f2-); echo "${w:-NOT FOUND in any worktree reflog}"; done | sort | uniq -c | sed 's/^/  /'
rm -f "$T" "$W"
echo "other worktrees: local lines / contains $B"
git worktree list --porcelain | awk '/^worktree /{print $2}' | while read w; do [ -d "$w" ] || { echo "  (missing on disk)"; continue; }; [ "$(realpath "$w")" = "$(realpath "$(pwd)")" ] && continue
  echo "  $(git -C "$w" diff --numstat -- $L | awk '{print $1}' | grep . || echo 0) / $(git -C "$w" merge-base --is-ancestor $B HEAD 2>/dev/null && echo yes || echo no)"; done | sort | uniq -c
