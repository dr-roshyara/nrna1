#!/bin/bash
# usage: run.sh <dir> <red|green> — runs the scan test in the C-1a worktree and records the result in <scratch>/c1a-r/<dir>/
W=<c1a-worktree>
E=<scratch>
mkdir -p "$E/$1"
out="$E/$1/$2.txt"
cmd="php -d memory_limit=-1 vendor/bin/phpunit --do-not-cache-result tests/Architecture/CommunicationDependencyScanTest.php"
{
  echo "HEAD: $(git -C "$W" rev-parse HEAD) + uncommitted C-1a-r changes"
  echo "command (in the worktree): $cmd"
  echo "date: $(date -u +%FT%TZ)"
  echo
} > "$out"
(cd "$W" && $cmd) >> "$out" 2>&1
st=$?
{
  echo
  echo "exit status: $st"
  echo "== failing/erroring tests:"
  grep -E '^[0-9]+\) ' "$out" | sed 's/^/  /'
} >> "$out.tmp"
cat "$out.tmp" >> "$out"
rm -f "$out.tmp"
git -C "$W" status --short | grep -v -E 'CommunicationDependencyScan(Test)?\.php$' && echo "WARNING: unexpected tree changes"
grep -E '^(Tests:|OK \(|There w|exit status)|^  [0-9]+\) ' "$out"
