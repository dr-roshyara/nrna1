#!/bin/bash
# usage: W=<worktree> S=<scratch> run.sh <outfile relative to followup-g/> <label> -- <command...>
# Runs a command in the C-1a worktree, records header, full output and exit status; sanitises personal paths.
: "${W:?set W to the worktree}" "${S:?set S to a scratch directory}"
E=$W/docs/publicdigit/communication/evidence/2026-12-11-pbdigit446-c1a/followup-g
out="$E/$1"; label="$2"; shift 3
mkdir -p "$(dirname "$out")"
tmp=$(mktemp "$S/out.XXXXXX")
{
  echo "label: $label"
  echo "base: $(git -C "$W" rev-parse HEAD)$( [ -n "$(git -C "$W" status --short -- tests)" ] && echo ' + uncommitted C-1a-g changes to tests/' )"
  echo "command (in the worktree): $*"
  echo "date: $(date -u +%FT%TZ)"
  echo
} > "$tmp"
(cd "$W" && "$@") >> "$tmp" 2>&1
st=$?
{
  echo
  echo "exit status: $st"
  echo "== failing/erroring tests:"
  grep -E '^[0-9]+\) ' "$tmp" | sed 's/^/  /'
} >> "$tmp"
sed -e "s#$S#<scratch>#g" -e "s#$W#<worktree>#g" -e "s#/[h]ome/[^ /:'\"]*#<home>#g" "$tmp" > "$out"
rm -f "$tmp"
git -C "$W" checkout -- bootstrap/cache/services.php 2>/dev/null
grep -E '^(Tests:|OK \(|There w|exit status|FAILURES|ERRORS)|^  [0-9]+\) ' "$out" | head -80
