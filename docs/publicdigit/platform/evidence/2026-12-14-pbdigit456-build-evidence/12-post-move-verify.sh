#!/usr/bin/env bash
# PBDIGIT-456: re-check the move after the fact (plan §3 step 6 (i)-(v) and step 7), read-only.
# usage (main tree): bash docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-build-evidence/12-post-move-verify.sh
set -u
OLD=engineering/verification/observations/test-presence.jsonl
NEW=engineering/verification/observations/local/test-presence.jsonl
H1=2628228d7 C2=a7e806b40 B=b2ed7b66b BASE=8fb968dc8 ONCE=7823b93ac
mapfile -t A < <(git diff --name-only $BASE $B)
ok() { if eval "$2"; then echo "PASS $1"; else echo "FAIL $1"; fi; }
echo "allowlist (B vs base): ${#A[@]} paths"
ok "C2's parent is H1"                        '[ "$(git rev-parse $C2~1)" = "$(git rev-parse $H1)" ]'
ok "(i) C2 = allowlist + old-path deletion"   '[ "$(git diff --name-only $H1 $C2 | sort)" = "$( { printf "%s\n" "${A[@]}"; echo $OLD; } | sort)" ]'
ok "(i) the old path is deleted in C2"        '[ "$(git diff --name-status $H1 $C2 -- $OLD | cut -c1)" = D ]'
ok "(i) C2's allowlist content equals B"      'git diff --quiet $B $C2 -- "${A[@]}"'
ok "(ii) no later commit changed C2 paths"    'git diff --quiet $C2 HEAD -- "${A[@]}" $OLD'
ok "(iv) the old path is untracked"           '[ -z "$(git ls-files -- $OLD)" ]'
ok "(v) nothing swept into history"           '[ -z "$(git log --format=%h $ONCE..$H1 -- $OLD)" ]'
ok "the new path is ignored"                  'git check-ignore -q -- $NEW'
ok "the new path was never tracked"           '[ -z "$(git log --all --format=%h -- $NEW)" ]'
if [ -e "$NEW" ]; then
  ok "step 7: exactly one line names C2"     '[ "$(grep -c "\"commit\":\"$(git rev-parse --short $C2)\"" $NEW)" -eq 1 ]'
  ok "T10: the new path begins with $ONCE"    'cmp -s <(head -n "$(git show $ONCE:$OLD | wc -l)" $NEW) <(git show $ONCE:$OLD)'
  ok "no duplicate lines"                     '[ -z "$(awk "seen[\$0]++" $NEW)" ]'
  echo "new path: $(wc -l < $NEW) lines"
fi
