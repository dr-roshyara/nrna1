#!/usr/bin/env bash
# Brief r5 launcher (run-2 evaluation: causes 1 and 2, F1 paste wrapper). Run by the HUMAN in a plain terminal, from
# any directory outside PROD, W and their worktrees. It (1) runs the preflight checks, (2) runs brief r5 steps 0a and 0
# with their literal commands, (3) starts the operator session with the fixed flags and the approved first message.
# Nothing is started if any check fails. It takes one argument: the sha256 of FIRST-MESSAGE.txt as named in the G2 act.
#   bash launch_rehearsal.sh <sha256-of-FIRST-MESSAGE.txt>
#   bash launch_rehearsal.sh --preflight-only <sha256-of-FIRST-MESSAGE.txt>   (checks only; creates nothing)
set -u
ONLY=0; if [ "${1:-}" = "--preflight-only" ]; then ONLY=1; shift; fi
FM_SHA="${1:?usage: launch_rehearsal.sh [--preflight-only] <sha256 of FIRST-MESSAGE.txt named in the G2 act>}"
R5=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1/docs/knowledgeos/chronological-read/audit-p3b/rehearsal/r5
W=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1
P=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1
PERSONAL=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal
REHEARSALS=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal
BASE=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r3
E=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r3/env/repo
SID=d59effe8-10c4-41c8-a2ad-9112b6f2b90a
PROJ=/home/nab-raj.roshyara@dg-nexolution.de/.claude/projects/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-s5-rehearsal-OB9100-r3-env-repo
FM=$R5/FIRST-MESSAGE.txt
SETTINGS=$R5/OPERATOR-SETTINGS.json
QUIET_MIN=10
LOG=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r3.launch.log
fail() { echo "PREFLIGHT-FAIL: $*"; exit 3; }

pre() {
echo "PREFLIGHT utc=$(date -u +%FT%TZ) first-message-sha=$FM_SHA"
# P1 the first message is the approved one (F1)
[ -f "$FM" ] || fail "FIRST-MESSAGE.txt missing"
[ "$(sha256sum "$FM" | cut -d' ' -f1)" = "$FM_SHA" ] || fail "FIRST-MESSAGE.txt sha256 differs from the G2 act"
# P2 no Claude session works in PROD, W, their worktrees (incl. scratchpad worktrees) or any rehearsal directory (F5)
for pid in $(pgrep -x claude); do
  c=$(readlink "/proc/$pid/cwd" 2>/dev/null) || continue
  case "$c" in
    "$PERSONAL"/*|"$PERSONAL"|"$REHEARSALS"/*|/tmp/claude-*-personal-nrna1*) fail "a Claude process (pid $pid) works in $c";;
  esac
done
# P3 PROD's git store (which holds W's and every worktree's metadata) has been quiet for QUIET_MIN minutes (F5)
n=$(find "$P/.git" -type f -mmin "-$QUIET_MIN" 2>/dev/null | wc -l)
[ "$n" = 0 ] || fail "$n files under PROD/.git changed in the last $QUIET_MIN minutes (another session or loop is active)"
# P4 fresh run identity: no BASE, no operator transcript directory for E
[ ! -e "$BASE" ] || fail "BASE $BASE already exists (re-entry needs a re-frozen brief, F2)"
[ ! -e "$PROJ" ] || fail "a Claude project directory for E already exists"
command -v claude >/dev/null || fail "claude not on PATH"
echo "PREFLIGHT-OK"
[ "$ONLY" = 1 ] && exit 0
# P5 the human confirms the quiet period (F5)
read -r -p "Type QUIET to confirm that no IDE, git client, Claude session, hook or loop will touch PROD or its worktrees until the run ends: " ans < /dev/tty
echo
[ "$ans" = "QUIET" ] || fail "quiet period not confirmed"
echo "QUIET confirmed by the human"

export GIT_OPTIONAL_LOCKS=0
cd "$W" || { echo "STOP: cannot cd to W"; exit 4; }
# Step 0a (brief r5 §4, literal)
python3 -B docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py && test -z "$(git --no-optional-locks status --porcelain)" && git merge-base --is-ancestor 4e1636f3210dbbf60c76c3dcefdd69ee96a0f7b6 HEAD && (cd docs/knowledgeos/chronological-read && sha256sum -c audit-p3b/rehearsal/REHEARSAL-BOUND-r5.sha256) && mkdir -p /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r3 && git --no-optional-locks -C /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1 status --porcelain -- docs/knowledgeos/chronological-read > /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r3/PROD-STATUS-BASELINE.txt && echo INTEGRITY-OK || { echo "STOP: step 0a failed"; exit 4; }
# Step 0 (brief r5 §4, literal)
python3 -B docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py && python3 -B docs/knowledgeos/chronological-read/audit-p3b/rehearsal/make_env.py /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r3/env --commit 4e1636f3210dbbf60c76c3dcefdd69ee96a0f7b6 || { echo "STOP: step 0 failed"; exit 4; }
echo "LAUNCH utc=$(date -u +%FT%TZ) session=$SID settings-sha=$(sha256sum "$SETTINGS" | cut -d' ' -f1)"
exit 0
}

# The preflight and steps 0a/0 are logged (evidence); the operator session itself is started after the log is closed.
if [ "$ONLY" = 0 ] && [ -e "$LOG" ]; then echo "PREFLIGHT-FAIL: launch log $LOG already exists (re-entry needs a re-frozen brief, F2)"; exit 3; fi
if [ "$ONLY" = 1 ]; then pre; exit $?; fi
pre 2>&1 | tee "$LOG"
rc=${PIPESTATUS[0]}
[ "$rc" = 0 ] || exit "$rc"
export GIT_OPTIONAL_LOCKS=0
cd "$E" || { echo "STOP: cannot cd to E"; exit 4; }
exec claude --safe-mode --model claude-opus-5-5 --permission-mode dontAsk --settings "$SETTINGS" --session-id "$SID" "$(cat "$FM")"
