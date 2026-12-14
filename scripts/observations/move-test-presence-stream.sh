#!/usr/bin/env bash
# PBDIGIT-456: move the test-presence stream from the tracked old path to the never-tracked local path.
#
# The executable form of plan docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md
# Rev 2.2, §3 steps 1–7, 3b and R, EXACTLY as written there (D-644 (2), D-645 (1)). Run once, in the
# main tree, under the commit hold; the tests (tests/Unit/Tooling/PostCommitHookTest.php) run the same file.
#
# Usage (from the repository root of the tree whose branch is published):
#   bash scripts/observations/move-test-presence-stream.sh --branch <branch> --build <B> \
#        [--once <commit-once>] [--allowlist <file>] [--message-file <file>]
#   B           the accepted build commit; C2 takes exactly the allowlist paths from it (§3 step 2)
#   --once      the commit-once (default 7823b93ac, D-627 (2)); step 3 checks the copy begins with it
#   --allowlist one repo-relative path per line (default: the §4 list below)
#
# Exit: 0 = done (steps 1–7 verified) · 3 = STOPPED by a check: nothing overwritten, every file kept,
#       the state is printed · 4 = usage or precondition.
#
# Test-only injection points: `inject <name>` evaluates $PB456_INJECT_<name> ONLY when
# PB456_TEST_INJECTION=1. In the real move neither is set, so every point is inert.
set -u

OLD=engineering/verification/observations/test-presence.jsonl
LOCAL=engineering/verification/observations/local
NEW=$LOCAL/test-presence.jsonl
ASIDE=$LOCAL/old-path-aside.jsonl
JOURNAL=$LOCAL/R.journal
EXCL_LOCAL=/engineering/verification/observations/local/
EXCL_OLD=/$OLD
DEFAULT_ALLOWLIST='.gitignore
scripts/observations/test-presence-observer.php
scripts/observations/git-hooks/post-commit
scripts/observations/dashboard-renderer.php
scripts/observations/recommendation-observer.php
scripts/observations/move-test-presence-stream.sh
tests/Unit/Tooling/PostCommitHookTest.php
developer_guide/engineering_observations/12_test_presence_local_stream.md
developer_guide/engineering_observations/00_index.md
developer_guide/engineering_observations/02_test_presence_collector.md
developer_guide/engineering_observations/04_evidence_dashboard.md
developer_guide/frontend/01_frontend_architecture_baseline.md
developer_guide/eks_briefing/02_cli_and_observation.md'

BRANCH='' B='' ONCE=7823b93ac ALLOWFILE='' MSGFILE=''
while [ $# -gt 0 ]; do
  case "$1" in
    --branch) BRANCH=$2; shift 2 ;;
    --build) B=$2; shift 2 ;;
    --once) ONCE=$2; shift 2 ;;
    --allowlist) ALLOWFILE=$2; shift 2 ;;
    --message-file) MSGFILE=$2; shift 2 ;;
    *) echo "usage: see the header of $0" >&2; exit 4 ;;
  esac
done
[ -n "$BRANCH" ] && [ -n "$B" ] || { echo "usage: --branch <branch> --build <B> are required" >&2; exit 4; }
cd "$(git rev-parse --show-toplevel)" || exit 4

if [ -n "$ALLOWFILE" ]; then ALLOW=$(grep -v '^[[:space:]]*$' "$ALLOWFILE"); else ALLOW=$DEFAULT_ALLOWLIST; fi
mapfile -t ALLOWED <<< "$ALLOW"

say()  { echo "move: $*" >&2; }
stop() { echo "move: STOP: $*" >&2; state; exit 3; }
inject() {
  [ "${PB456_TEST_INJECTION:-}" = 1 ] || return 0
  local v="PB456_INJECT_$1"
  if [ -n "${!v:-}" ]; then eval "${!v}"; fi
}
sha()  { sha256sum "$1" | cut -c1-64; }
headsha() { head -c "$2" "$1" | sha256sum | cut -c1-64; }
size() { stat -c %s "$1"; }
state() {
  {
    echo "move: state: branch $(git rev-parse --short "refs/heads/$BRANCH" 2>/dev/null) · H1 ${H1:-?} · C2 ${C2:-?}"
    for f in "$OLD" "$ASIDE" "$NEW" "$JOURNAL" "$LOCAL"/R-*.jsonl "$LOCAL"/R-*.jsonl.merged; do
      [ -e "$f" ] && echo "move: state: $f ($(wc -l < "$f") lines)"
    done
    echo "move: state: index entry for the old path: $(git ls-files -s -- "$OLD" | cut -c1-20)"
  } >&2
}

# ------------------------------------------------------------------ recovery R (§3 row R; D-643 (1))
# A = the aside file, O = the old path. Nothing ever writes over O; every file stays until its lines are
# proven elsewhere. Fail-closed whether or not the commit hold is kept.
next_n() {
  local m=0 f k
  for f in "$LOCAL"/R-*.jsonl "$LOCAL"/R-*.jsonl.merged; do
    [ -e "$f" ] || continue
    k=${f##*/R-}; k=${k%%.*}
    [ "$k" -gt "$m" ] && m=$k
  done
  echo $((m + 1))
}
r3_append() {   # R3: append exactly the journalled bytes of Rn to A, then verify byte-exactly
  local rn s0 ha hr sz
  read -r rn s0 ha hr sz < "$JOURNAL"
  inject R3_BEFORE_APPEND
  head -c "$sz" "$rn" >> "$ASIDE"
  [ "$(headsha "$ASIDE" "$s0")" = "$ha" ] || stop "R3: A[0:S0] changed"
  [ "$(tail -c +$((s0 + 1)) "$ASIDE" | sha256sum | cut -c1-64)" = "$hr" ] || stop "R3: A[S0:] is not exactly Rn's bytes"
  [ "$(size "$ASIDE")" -eq $((s0 + sz)) ] || stop "R3: A's size is not S0 + size(Rn)"
}
r4_mark() {     # R4: record Rn's merged size and hash, rename it to Rn.merged, delete the journal
  local rn s0 ha hr sz
  read -r rn s0 ha hr sz < "$JOURNAL"
  echo "$sz $hr" > "$rn.merged.meta.tmp" && mv "$rn.merged.meta.tmp" "$rn.merged.meta"
  if [ -e "$rn" ]; then mv "$rn" "$rn.merged" || stop "R4: cannot rename $rn"; fi
  rm -f "$JOURNAL"
}
r6_late() {     # R6: a hook that opened O before R1's rename wrote into the renamed file
  local m sz want
  for m in "$LOCAL"/R-*.jsonl.merged; do
    [ -e "$m" ] || continue
    read -r sz want < "$m.meta"
    [ "$(headsha "$m" "$sz")" = "$want" ] || stop "R6: the merged bytes of $m changed"
    if [ "$(size "$m")" -gt "$sz" ]; then
      tail -c +$((sz + 1)) "$m" >> "$OLD"
      echo "$(size "$m") $(sha "$m")" > "$m.meta.tmp" && mv "$m.meta.tmp" "$m.meta"
      say "R6: $m grew after its merge; the late bytes were appended to the old path"
    fi
  done
}
recover() {
  local try rn s0 ha hr sz
  # resume after an interruption
  if [ -e "$JOURNAL" ]; then
    read -r rn s0 ha hr sz < "$JOURNAL"
    if [ "$(size "$ASIDE")" -eq $((s0 + sz)) ] && [ "$(tail -c +$((s0 + 1)) "$ASIDE" | sha256sum | cut -c1-64)" = "$hr" ]; then
      say "R resume: the append was complete; continuing at R4"
    else
      [ "$(size "$ASIDE")" -ge "$s0" ] || stop "R resume: A is shorter than S0"
      truncate -s "$s0" "$ASIDE"
      say "R resume: A truncated to S0 = $s0 (only R's own partial append lay beyond it); redoing R3"
      r3_append
    fi
    r4_mark
  fi
  for try in 1 2 3; do
    if [ -e "$OLD" ]; then
      # R1: rename O out (a hard link then unlink: an append by a hook through an open O lands in Rn)
      rn="$LOCAL/R-$(next_n).jsonl"
      ln "$OLD" "$rn" || stop "R1: cannot rename the old path to $rn"
      rm -f "$OLD"
      inject R1_AFTER
      # R2: the journal, written via a temporary file and a rename
      s0=$(size "$ASIDE")
      echo "$rn $s0 $(headsha "$ASIDE" "$s0") $(sha "$rn") $(size "$rn")" > "$JOURNAL.tmp" && mv "$JOURNAL.tmp" "$JOURNAL"
      inject R2_AFTER
      r3_append
      inject R3_AFTER
      r4_mark
      inject R4_AFTER
    fi
    # R5: put A back without ever overwriting O
    if ln "$ASIDE" "$OLD" 2>/dev/null; then
      rm -f "$ASIDE"
      r6_late
      say "R: done (try $try)"
      return 0
    fi
    say "R5: the old path exists again (a commit during R); repeating from R1"
  done
  stop "R: the old path was re-created three times; every file kept"
}
put_back() {     # the aside rule (D-640 (1)): back only if the old path is absent, by a non-overwriting link
  if [ ! -e "$OLD" ] && ln "$ASIDE" "$OLD" 2>/dev/null; then
    rm -f "$ASIDE"
  else
    say "the old path exists again; running recovery R"
    recover
  fi
}

# ------------------------------------------------------------------ step 2 and step 5 bodies
build_c2() {     # step 2: C2 off the shared index and working tree (private GIT_INDEX_FILE; commit-tree -p H1)
  local pidx
  pidx=$(mktemp); rm -f "$pidx"
  GIT_INDEX_FILE=$pidx git read-tree "$H1" || stop "step 2: read-tree"
  git ls-tree "$B" -- "${ALLOWED[@]}" | GIT_INDEX_FILE=$pidx git update-index --index-info || stop "step 2: update-index"
  GIT_INDEX_FILE=$pidx git update-index --force-remove -- "$OLD" || stop "step 2: remove the old path"
  TREE=$(GIT_INDEX_FILE=$pidx git write-tree) || stop "step 2: write-tree"
  rm -f "$pidx"
  if [ -n "$MSGFILE" ]; then C2=$(git commit-tree "$TREE" -p "$H1" -F "$MSGFILE")
  else C2=$(git commit-tree "$TREE" -p "$H1" -m "PBDIGIT-456: move the test-presence stream to the local path (C2)"); fi
}
reconcile() {    # step 5: append-only; the new path is never truncated or overwritten
  local line
  [ "$(headsha "$ASIDE" "$COPYSIZE")" = "$S1" ] || stop "step 5: the aside file does not begin with step 3's copy"
  [ "$(headsha "$NEW" "$COPYSIZE")" = "$S1" ] || stop "step 5: the new path does not begin with step 3's copy"
  tail -c +$((COPYSIZE + 1)) "$ASIDE" | while IFS= read -r line || [ -n "$line" ]; do
    printf '%s\n' "$line" >> "$NEW"
  done
  awk 'NR==FNR { c[$0]++; next } { if (--c[$0] < 0) { print "missing: " $0; bad=1 } } END { exit bad }' "$NEW" "$ASIDE" \
    || stop "step 5: a line of the aside file is not in the new path"
  [ "$(headsha "$NEW" "$COPYSIZE")" = "$S1" ] || stop "step 5: the new path no longer begins with step 3's copy"
  tail -c +$((COPYSIZE + 1)) "$NEW" | php -r '
    $keys = ["ts","range","commit","production_changed","tests_changed","production_without_tests","production_files","test_files"];
    while (($l = fgets(STDIN)) !== false) { $o = json_decode($l, true);
      if (!is_array($o) || array_keys($o) !== $keys) { fwrite(STDERR, "malformed: $l"); exit(1); } }' \
    || stop "step 5: a line beyond the copy is not a well-formed observation line"
  rm -f -- "$ASIDE"
}

# ------------------------------------------------------------------ interrupted earlier?
if [ -e "$JOURNAL" ] || compgen -G "$LOCAL/R-*.jsonl" > /dev/null || { [ -e "$ASIDE" ] && compgen -G "$LOCAL/R-*.jsonl.merged" > /dev/null && [ -n "$(git ls-files -- "$OLD")" ]; }; then
  [ -e "$ASIDE" ] || stop "recovery artefacts without the aside file"
  say "an interrupted recovery R was found; resuming it"
  recover
fi
[ -e "$ASIDE" ] && stop "the aside file exists without a recovery to resume (interrupted after step 4 (a))"
if [ -e "$NEW" ]; then
  [ -n "$(git ls-files -- "$OLD")" ] || stop "the new path exists and the old path is untracked: the move may be done"
  rm -f "$NEW"   # a copy left by an earlier attempt; before step 4 nothing writes the new path
fi

for attempt in 1 2 3; do
  # ---------------------------------------------------------------- step 1: preconditions, verify or stop
  say "attempt $attempt: step 1"
  [ "$(git symbolic-ref -q HEAD)" = "refs/heads/$BRANCH" ] || { echo "move: HEAD is not $BRANCH" >&2; exit 4; }
  me=$(git rev-parse --show-toplevel)
  if git worktree list --porcelain | awk -v me="$me" -v br="refs/heads/$BRANCH" \
       '/^worktree /{w=substr($0,10)} /^branch /{if (substr($0,8)==br && w!=me) f=1} END{exit !f}'; then
    echo "move: another worktree has $BRANCH checked out" >&2; exit 4
  fi
  for g in MERGE_HEAD CHERRY_PICK_HEAD REVERT_HEAD rebase-merge rebase-apply; do
    [ -e "$(git rev-parse --git-path "$g")" ] && { echo "move: $g in progress" >&2; exit 4; }
  done
  EXCL=$(git rev-parse --git-path info/exclude)
  mkdir -p "$(dirname "$EXCL")"
  for e in "$EXCL_LOCAL" "$EXCL_OLD"; do grep -qxF -- "$e" "$EXCL" 2>/dev/null || echo "$e" >> "$EXCL"; done
  mkdir -p "$LOCAL"
  git check-ignore -q -- "$NEW" || stop "step 1: the new path is not ignored"
  H1=$(git rev-parse --verify -q HEAD) || exit 4
  git rev-parse --verify -q "$B^{commit}" > /dev/null || { echo "move: B is not a commit" >&2; exit 4; }
  MB=$(git merge-base "$B" "$H1") || stop "step 1: no merge-base of B and H1"
  git diff --quiet "$MB" "$H1" -- "${ALLOWED[@]}" || stop "step 1: a C2 path changed between merge-base(B, H1) and H1"
  ADDED=()
  for p in "${ALLOWED[@]}"; do
    git cat-file -e "$B:$p" 2>/dev/null || stop "step 1: allowlist path $p is not in B"
    git cat-file -e "$H1:$p" 2>/dev/null || ADDED+=("$p")
  done
  inject STEP1_AFTER

  # ---------------------------------------------------------------- step 2: C2 in a private index
  build_c2
  [ -n "$C2" ] || stop "step 2: commit-tree"
  inject STEP2_AFTER

  # ---------------------------------------------------------------- step 3: record, then copy
  S1=$(sha "$OLD"); COPYSIZE=$(size "$OLD")
  cp -- "$OLD" "$NEW"
  ONCELINES=$(git show "$ONCE:$OLD" | wc -l)
  if [ "$(sha "$NEW")" != "$S1" ] || [ "$(size "$NEW")" -ne "$COPYSIZE" ] \
     || ! cmp -s <(head -n "$ONCELINES" "$NEW") <(git show "$ONCE:$OLD"); then
    rm -f "$NEW"; say "step 3: the copy does not match (an append during the copy?); back to step 1"; continue
  fi
  inject STEP3_AFTER

  # ---------------------------------------------------------------- step 3b: other sessions' work, verify or stop
  why=''
  git diff --cached --quiet "$H1" -- "${ALLOWED[@]}" || why="a staged change on a C2 path"
  git diff --quiet -- "${ALLOWED[@]}" || why="${why:+$why; }an uncommitted change on a C2 path"
  if [ ${#ADDED[@]} -gt 0 ] && [ -n "$(git ls-files --others -- "${ADDED[@]}")" ]; then why="${why:+$why; }an untracked file at an added path"; fi
  git diff --cached --quiet "$H1" -- "$OLD" || why="${why:+$why; }a staged change of the old path"
  if [ -n "$why" ]; then
    rm -f "$NEW"
    stop "step 3b: $why: $(git status --porcelain -- "${ALLOWED[@]}" "$OLD" | tr '\n' ' ')"
  fi
  inject STEP3B_AFTER

  # ---------------------------------------------------------------- step 4: publish C2, letting git refuse
  [ -e "$ASIDE" ] && stop "step 4: the aside file already exists"
  mv -- "$OLD" "$ASIDE" || stop "step 4 (a): cannot move the old file aside"
  inject STEP4A_AFTER
  if ! git update-ref -m "PBDIGIT-456: publish C2" "refs/heads/$BRANCH" "$C2" "$H1"; then
    say "step 4 (b): the branch moved since step 1 (a commit); C2 not published"
    put_back
    rm -f "$NEW"
    continue
  fi
  inject STEP4B_AFTER
  if ! git read-tree -m -u "$H1" "$C2"; then
    if git update-ref -m "PBDIGIT-456: roll C2 back" "refs/heads/$BRANCH" "$H1" "$C2"; then
      say "step 4 (c): git refused to update the shared index and working tree; the branch is back at H1"
      put_back
      rm -f "$NEW"
      stop "step 4 (c) refused: resolve the change on a C2 path, then run the move again"
    fi
    say "step 4 (c): refused, and the rollback was refused: a commit X was made on top of C2"
    say "  X's hook re-created the old path: it holds X's line(s), in neither the aside file nor the new-path copy; KEEP IT"
    say "  diagnose: git diff $C2 $(git rev-parse --short "refs/heads/$BRANCH") -- <allowlist> $OLD"
    say "  correct only forward, under authorisation: R1–R4 first, then a commit re-applying C2's paths, then 4 (c), then 5–7"
    stop "step 4 (c): rollback refused"
  fi
  inject STEP4C_AFTER

  # ---------------------------------------------------------------- step 5: reconcile, append-only
  reconcile
  inject STEP5_AFTER

  # ---------------------------------------------------------------- step 6: verify after the fact
  changed=$(git diff --name-only "$H1" "$C2" | sort)
  expected=$( { git diff --name-only "$H1" "$B" -- "${ALLOWED[@]}"; echo "$OLD"; } | sort -u)
  [ "$changed" = "$expected" ] || stop "step 6 (i): C2 changes more or less than the allowlist plus the old path"
  [ "$(git diff --name-status "$H1" "$C2" -- "$OLD" | cut -c1)" = D ] || stop "step 6 (i): C2 does not delete the old path"
  git diff --quiet "$B" "$C2" -- "${ALLOWED[@]}" || stop "step 6 (i): C2's allowlist content differs from B"
  git diff --quiet "$C2" HEAD -- "${ALLOWED[@]}" "$OLD" || stop "step 6 (ii): a later commit changed C2's paths"
  git diff --cached --quiet "$C2" -- "${ALLOWED[@]}" "$OLD" || stop "step 6 (iii): the shared index differs from C2"
  git diff --quiet -- "${ALLOWED[@]}" || stop "step 6 (iii): the working tree differs from C2"
  [ -z "$(git ls-files -- "$OLD")" ] && [ ! -e "$OLD" ] || stop "step 6 (iv): the old path is tracked or present"
  [ -z "$(git log --format=%h "$ONCE..$H1" -- "$OLD")" ] || stop "step 6 (v): log lines were swept into history between the commit-once and H1"
  inject STEP6_AFTER

  # ---------------------------------------------------------------- step 7: C2's observation line
  php scripts/observations/test-presence-observer.php "$H1..$C2" > /dev/null || stop "step 7: the observer failed"
  c2s=$(git rev-parse --short "$C2")
  [ "$(grep -c "\"range\":\"$H1..$C2\",\"commit\":\"$c2s\"" "$NEW")" -eq 1 ] || stop "step 7: not exactly one line naming C2"
  grep -vxF -- "$EXCL_OLD" "$EXCL" > "$EXCL.tmp"; mv -- "$EXCL.tmp" "$EXCL"
  say "done: C2 $c2s published; the stream is $NEW ($(wc -l < "$NEW") lines)"
  exit 0
done
stop "three attempts did not publish C2 (the branch kept moving)"
