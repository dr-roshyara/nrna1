#!/usr/bin/env bash
# Brief r5 evaluator launcher (run-2: three mis-pasted sessions, manual packaging). Run by the HUMAN in a plain terminal
# after the operator session has ended. It copies the operator's final message byte-for-byte from the fixed operator
# transcript into RUN3-EVALUATOR-PROMPT.md, together with the brief and first-message sha of the G2 act, and starts a
# fresh evaluator session in its own directory with a fixed session id. It reads; it writes only the message file.
#   bash launch_evaluator.sh <brief-r5-sha256> <first-message-sha256>
set -u
BRIEF_SHA="${1:?usage: launch_evaluator.sh <brief r5 sha256> <FIRST-MESSAGE sha256>}"
FM_SHA="${2:?usage: launch_evaluator.sh <brief r5 sha256> <FIRST-MESSAGE sha256>}"
R5=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1/docs/knowledgeos/chronological-read/audit-p3b/rehearsal/r5
S=/home/nab-raj.roshyara@dg-nexolution.de/.claude/projects/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-s5-rehearsal-OB9100-r3-env-repo/d59effe8-10c4-41c8-a2ad-9112b6f2b90a.jsonl
EV=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r3-evaluator
EVSID=3d91862d-22bd-4a8f-86ff-9fc2ba216e1f
MSG=$EV/EVALUATOR-MESSAGE.txt
fail() { echo "EVALUATOR-LAUNCH-FAIL: $*"; exit 3; }
[ -f "$S" ] || fail "operator transcript $S missing"
for pid in $(pgrep -x claude); do
  [ "$(readlink "/proc/$pid/cwd" 2>/dev/null)" = /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r3/env/repo ] \
    && fail "the operator session (pid $pid) is still open; close it first"
done
[ ! -e "$EV" ] || fail "$EV already exists"
mkdir "$EV" || fail "mkdir $EV"
python3 -B -I "$R5/r5_tools.py" evaluator-message "$S" "$R5/RUN3-EVALUATOR-PROMPT.md" "$MSG" "$BRIEF_SHA" "$FM_SHA" || fail "message not built"
sha256sum "$S" "$R5/RUN3-EVALUATOR-PROMPT.md" "$MSG"
cd "$EV" || fail "cd $EV"
exec claude --safe-mode --session-id "$EVSID" "$(cat "$MSG")"
