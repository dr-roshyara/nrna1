#!/usr/bin/env bash
# PBDIGIT-456: re-check the move after the fact (plan §3 step 6 (i)-(v) and step 7), read-only.
# usage (main tree): bash docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-build-evidence/12-post-move-verify.sh
# Extended for D-648 (3) (RV-20261214-17 F-07): the old path absent; step (iii); the interim lines and their limit.
# The first version and its output are at ac156579b.
set -u
OLD=engineering/verification/observations/test-presence.jsonl
NEW=engineering/verification/observations/local/test-presence.jsonl
H1=2628228d7 C2=a7e806b40 B=b2ed7b66b BASE=8fb968dc8 ONCE=7823b93ac
# later commits authorised to change a C2 path, with the paths they may change
LATER_OK="4c442fe07"                                  # D-648 (1): guide 12's residuals text
LATER_PATHS="developer_guide/engineering_observations/12_test_presence_local_stream.md"
mapfile -t A < <(git diff --name-only $BASE $B)
mapfile -t U < <(printf '%s\n' "${A[@]}" | grep -vxF "$LATER_PATHS")   # C2 paths no later commit may change
ok() { if eval "$2"; then echo "PASS $1"; else echo "FAIL $1"; fi; }
echo "allowlist (B vs base): ${#A[@]} paths; untouched since C2 by authorisation: ${#U[@]}"
ok "C2's parent is H1"                        '[ "$(git rev-parse $C2~1)" = "$(git rev-parse $H1)" ]'
ok "(i) C2 = allowlist + old-path deletion"   '[ "$(git diff --name-only $H1 $C2 | sort)" = "$( { printf "%s\n" "${A[@]}"; echo $OLD; } | sort)" ]'
ok "(i) the old path is deleted in C2"        '[ "$(git diff --name-status $H1 $C2 -- $OLD | cut -c1)" = D ]'
ok "(i) C2's allowlist content equals B"      'git diff --quiet $B $C2 -- "${A[@]}"'
echo "     later commits changing a C2 path: $(git log --format=%h $C2..HEAD -- "${A[@]}" $OLD | tr '\n' ' ')"
ok "(ii) only authorised later commits changed C2 paths" '[ "$(git log --format=%h $C2..HEAD -- "${A[@]}" $OLD | sort | tr "\n" " ")" = "$(printf "%s\n" $LATER_OK | sort | tr "\n" " ")" ]'
ok "(ii) and only on their own paths"         'git diff --quiet $C2 HEAD -- "${U[@]}" $OLD'
ok "(iii) index = C2 on the untouched paths"  'git diff --cached --quiet $C2 -- "${U[@]}"'
ok "(iii) work tree = C2 on the untouched paths" 'git diff --quiet $C2 -- "${U[@]}"'
ok "(iii) index and work tree = HEAD on all C2 paths" 'git diff --cached --quiet HEAD -- "${A[@]}" && git diff --quiet HEAD -- "${A[@]}"'
ok "(iv) the old path is untracked"           '[ -z "$(git ls-files -- $OLD)" ]'
ok "(iv) the old path is absent"              '[ ! -e "$OLD" ] && [ ! -L "$OLD" ]'
ok "(iv) no aside, journal or R file is left" '[ -z "$(ls engineering/verification/observations/local | grep -vxF test-presence.jsonl)" ]'
ok "(v) nothing swept into history"           '[ -z "$(git log --format=%h $ONCE..$H1 -- $OLD)" ]'
ok "the new path is ignored"                  'git check-ignore -q -- $NEW'
ok "the new path was never tracked"           '[ -z "$(git log --all --format=%h -- $NEW)" ]'
if [ -e "$NEW" ]; then
  n1=$(git show $ONCE:$OLD | wc -l)
  c2s=$(git rev-parse --short $C2)
  ok "step 7: exactly one line names C2"     '[ "$(grep -c "\"commit\":\"$c2s\"" $NEW)" -eq 1 ]'
  ok "T10: the new path begins with $ONCE"    'cmp -s <(head -n "$n1" $NEW) <(git show $ONCE:$OLD)'
  ok "no duplicate lines"                     '[ -z "$(awk "seen[\$0]++" $NEW)" ]'
  c2line=$(grep -n "\"commit\":\"$c2s\"" $NEW | cut -d: -f1)
  # the interim lines: after the commit-once, before C2's line (written before the move, carried by it)
  mapfile -t I < <(sed -n "$((n1 + 1)),$((c2line - 1))p" $NEW | grep -o '"commit":"[0-9a-f]*"' | cut -d'"' -f4)
  echo "     interim lines: ${#I[@]} (lines $((n1 + 1))..$((c2line - 1)))"
  ok "interim: every line is well-formed and names a commit" '[ "${#I[@]}" -eq $((c2line - 1 - n1)) ]'
  ok "interim: distinct commits"              '[ "$(printf "%s\n" "${I[@]}" | sort -u | wc -l)" -eq "${#I[@]}" ]'
  # the first interim line is the commit-once's own hook line: it was written after that commit, so it is not in the committed file
  ok "interim: the first one is $ONCE itself" '[ "$(git rev-parse "${I[0]}")" = "$(git rev-parse $ONCE)" ]'
  ok "interim: the rest lie in $ONCE..H1"     '( for c in "${I[@]:1}"; do git merge-base --is-ancestor "$c" $H1 && ! git merge-base --is-ancestor "$c" $ONCE || exit 1; done )'
  ok "interim: the last one is H1"            '[ "$(git rev-parse "${I[-1]}")" = "$(git rev-parse $H1)" ]'
  echo "     commits in $ONCE^..H1 on first-parent: $(git rev-list --first-parent --count $ONCE^..$H1) ($(git rev-list --first-parent --merges --count $ONCE^..$H1) merges); all: $(git rev-list --count $ONCE^..$H1)"
  # every first-parent non-merge commit of the branch in that range (the commits made on this branch in this
  # working tree) has its line; merges run post-merge, not post-commit, so they write none
  ok "interim: every first-parent non-merge commit in $ONCE^..H1 has a line" '[ -z "$(comm -23 <(git rev-list --first-parent --no-merges $ONCE^..$H1 | sort) <(for c in "${I[@]}"; do git rev-parse "$c"; done | sort))" ]'
  ok "interim: and no line names any other commit" '[ -z "$(comm -13 <(git rev-list --first-parent --no-merges $ONCE^..$H1 | sort) <(for c in "${I[@]}"; do git rev-parse "$c"; done | sort))" ]'
  echo "     LIMIT: the aside file was removed after step 5 and S1 was not filed, so the bytes of the interim lines"
  echo "     cannot be compared with what the old file held at the move. The checks above show that each first-parent"
  echo "     non-merge commit from the commit-once to H1 has exactly one well-formed line and that no other commit has"
  echo "     one; a line's content (beyond its commit id) is not re-checked. A commit that reached the branch by"
  echo "     fast-forward from another worktree would have no line here (none is in the range: the check passes)."
  echo "new path: $(wc -l < $NEW) lines"
fi
