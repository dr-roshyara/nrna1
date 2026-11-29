#!/usr/bin/env bash
# Brief r5 §9 evidence commit (G-LOG-0115 F4, carried; run by the HUMAN after the evaluator session has ended).
# Copies the files the operator staged in T/scratch/run-3, the launch log and the evaluator's final report (byte copy
# from the fixed evaluator transcript) into W audit-p3b/rehearsal/run-3/, verifies the copies by sha256 and commits them
# by name. It never runs during the rehearsal, so it cannot trip gitnew.
#   bash commit_evidence.sh
set -u
W=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1
R5=$W/docs/knowledgeos/chronological-read/audit-p3b/rehearsal/r5
S=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r3/env/scratch/run-3
LOG=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r3.launch.log
EVT=/home/nab-raj.roshyara@dg-nexolution.de/.claude/projects/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-s5-rehearsal-OB9100-r3-evaluator/3d91862d-22bd-4a8f-86ff-9fc2ba216e1f.jsonl
D=docs/knowledgeos/chronological-read/audit-p3b/rehearsal/run-3
fail() { echo "COMMIT-FAIL: $*"; exit 3; }
[ -d "$S" ] || fail "no staged evidence at $S"
[ -f "$LOG" ] || fail "no launch log"
[ -f "$EVT" ] || fail "no evaluator transcript (run launch_evaluator.sh first)"
cd "$W" || fail "cd W"
[ ! -e "$D" ] || fail "$D already exists"
mkdir "$D" && cp -p "$S"/* "$D"/ && cp -p "$LOG" "$D/LAUNCH.log" || fail "copy"
python3 -B -I "$R5/r5_tools.py" evaluation "$EVT" "$D/REHEARSAL-EVALUATION.md" || fail "evaluation not extracted"
for f in "$S"/*; do
  [ "$(sha256sum < "$f")" = "$(sha256sum < "$D/$(basename "$f")")" ] || fail "copy of $(basename "$f") differs"
done
[ "$(sha256sum < "$LOG")" = "$(sha256sum < "$D/LAUNCH.log")" ] || fail "copy of the launch log differs"
(cd "$D" && sha256sum *)
git add -- "$D"/* && git commit -m "exec(knowledgeos): R5 rehearsal run-3 evidence (OB9100)" && git --no-optional-locks log --oneline -1
