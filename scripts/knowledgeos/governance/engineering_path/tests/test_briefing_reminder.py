"""EKS-85 (S3.4): the plan-time briefing reminder (L1, non-blocking).

Behaviour under test (EKS-85 story; Principal commission §2, §4, §6):
- a plan names its Engineering Briefing on a line `Engineering briefing: <briefing_id> ...`
  or records `Engineering briefing: skipped — <reason>`;
- the reminder reports a MISSING reference, an INCOMPLETE line (no id, or a skip without a
  reason), a briefing id that the observation log has never recorded (UNKNOWN_ID), and a
  referenced REFUSAL; it is silent when the reference is in order;
- the hook adapter NEVER blocks: it always exits 0 (Claude Code treats exit 2 from a
  PreToolUse hook as a block), also for garbage input and bad arguments; it is switched off
  by EKS_BRIEFING_HOOK=off; it never writes the observation log;
- every reminder says that a reference shows a briefing was PREPARED, not that it was read.

Synthetic data only; no product names (product independence).
"""
from __future__ import annotations

import json
import os
import subprocess
import sys
from pathlib import Path

import pytest

# Stage B (RED, c816ed2f0) marked 22 tests (37 cases) strict xfail; stage C (GREEN) removed the marker.

ID_A = "0123456789abcdef0123456789abcdef"
ID_B = "fedcba9876543210fedcba9876543210"
ID_UNKNOWN = "11111111111111111111111111111111"
LAUNCHER = Path(__file__).resolve().parents[1] / "eks_path.py"


def _domain():
    from knowledgeos.governance.engineering_path.domain import plan_briefing
    return plan_briefing


def _application():
    from knowledgeos.governance.engineering_path.application import plan_briefing
    return plan_briefing


def _recorded(**entries):
    app = _application()
    return lambda: {bid: app.RecordedBriefing(bid, outcome, reason) for bid, (outcome, reason) in entries.items()}


# --- domain: reading the plan's briefing line --------------------------------------------

@pytest.mark.parametrize("line", [
    f"Engineering briefing: {ID_A} (briefing; scope: --path src/Alpha/X.py)",
    f"- Engineering briefing: {ID_A}",
    f"**Engineering briefing:** `{ID_A}`",
    f"engineering briefing: {ID_A}",
])
def test_a_briefing_reference_is_read_in_its_common_forms(line):
    ref = _domain().read_plan_briefing(f"# Plan\n\n{line}\n\nMore text.\n")
    assert ref.status is _domain().PlanBriefingStatus.REFERENCED and ref.briefing_ids == (ID_A,)


def test_several_references_are_all_read_in_order():
    ref = _domain().read_plan_briefing(f"Engineering briefing: {ID_A}\nEngineering briefing: {ID_B}\n")
    assert ref.briefing_ids == (ID_A, ID_B)


@pytest.mark.parametrize("line", ["Engineering briefing: skipped — no package covers this scope",
                                  "Engineering briefing: skipped: trivial typo fix",
                                  "- **Engineering briefing:** Skipped - documentation only"])
def test_a_skip_with_a_reason_is_read(line):
    ref = _domain().read_plan_briefing(line + "\n")
    assert ref.status is _domain().PlanBriefingStatus.SKIPPED and ref.skip_reason


@pytest.mark.parametrize("line", ["Engineering briefing: skipped","Engineering briefing: skipped —",
                                  "Engineering briefing: done", "Engineering briefing: b-0001",
                                  "Engineering briefing:"])
def test_a_line_with_neither_an_id_nor_a_skip_reason_is_incomplete(line):
    assert _domain().read_plan_briefing(line + "\n").status is _domain().PlanBriefingStatus.INCOMPLETE


def test_a_plan_without_the_line_is_missing():
    ref = _domain().read_plan_briefing(f"# Plan\nWe considered the briefing {ID_A} informally.\n")
    assert ref.status is _domain().PlanBriefingStatus.MISSING and ref.briefing_ids == ()


# --- application: reminders ---------------------------------------------------------------

def test_a_missing_reference_gives_one_reminder_naming_the_expected_line():
    app = _application()
    reminders = app.plan_briefing_reminders("# Plan\n", _recorded())
    assert [r.kind for r in reminders] == [app.ReminderKind.MISSING]
    assert "Engineering briefing:" in reminders[0].message


def test_an_incomplete_line_gives_a_reminder():
    app = _application()
    assert [r.kind for r in app.plan_briefing_reminders("Engineering briefing: skipped\n", _recorded())] == [
        app.ReminderKind.INCOMPLETE]


def test_a_recorded_briefing_reference_is_silent():
    app = _application()
    assert app.plan_briefing_reminders(f"Engineering briefing: {ID_A}\n", _recorded(**{ID_A: ("briefing", None)})) == []


def test_a_skip_with_a_reason_is_silent():
    app = _application()
    assert app.plan_briefing_reminders("Engineering briefing: skipped — docs only\n", _recorded()) == []


def test_an_id_the_log_has_never_recorded_is_reported():
    app = _application()
    reminders = app.plan_briefing_reminders(f"Engineering briefing: {ID_UNKNOWN}\n", _recorded(**{ID_A: ("briefing", None)}))
    assert [r.kind for r in reminders] == [app.ReminderKind.UNKNOWN_ID] and ID_UNKNOWN in reminders[0].message


def test_a_referenced_refusal_is_reported_with_its_reason():
    app = _application()
    reminders = app.plan_briefing_reminders(
        f"Engineering briefing: {ID_A}\n", _recorded(**{ID_A: ("refusal", "UNRESOLVED_PATH")}))
    assert [r.kind for r in reminders] == [app.ReminderKind.REFUSAL_RECORDED]
    assert "UNRESOLVED_PATH" in reminders[0].message and "invent" in reminders[0].message


def test_each_reference_is_checked():
    app = _application()
    text = f"Engineering briefing: {ID_A}\nEngineering briefing: {ID_UNKNOWN}\n"
    kinds = [r.kind for r in app.plan_briefing_reminders(text, _recorded(**{ID_A: ("briefing", None)}))]
    assert kinds == [app.ReminderKind.UNKNOWN_ID]


# --- adapter: the hook (real subprocesses) ------------------------------------------------

@pytest.fixture
def repo(tmp_path):
    (tmp_path / "plans").mkdir()
    log = tmp_path / "obs" / "briefing.jsonl"
    log.parent.mkdir()
    log.write_text(
        json.dumps({"schema": "eks.briefing.observation/v2", "event": "prepared", "briefing_id": ID_A,
                    "outcome": "briefing", "reason": None}) + "\n"
        + json.dumps({"schema": "eks.briefing.observation/v2", "event": "prepared", "briefing_id": ID_B,
                      "outcome": "refusal", "reason": "MISSING_PACKAGE"}) + "\n"
        + "not json\n", encoding="utf-8")
    return tmp_path


def _hook(repo, payload, *extra, env_extra=None, args=None):
    argv = [sys.executable, str(LAUNCHER), "briefing-reminder"] + (args if args is not None else [
        "--observations", str(repo / "obs" / "briefing.jsonl"), "--repo-root", str(repo),
        "--plan-glob", "plans/*-plan.md", *extra])
    env = {k: v for k, v in os.environ.items() if k != "EKS_BRIEFING_HOOK"}  # the caller's switch never leaks in
    env.update(env_extra or {})
    data = payload if isinstance(payload, str) else json.dumps(payload)
    return subprocess.run(argv, input=data, capture_output=True, text=True, env=env)


def _plan_exit(text):
    return {"hook_event_name": "PreToolUse", "tool_name": "ExitPlanMode", "tool_input": {"plan": text}}


def test_hook_reminds_on_a_plan_without_a_reference_and_exits_0(repo):
    proc = _hook(repo, _plan_exit("# Plan\nDo things.\n"))
    assert proc.returncode == 0, proc.stderr
    out = json.loads(proc.stdout)
    context = out["hookSpecificOutput"]["additionalContext"]
    assert out["hookSpecificOutput"]["hookEventName"] == "PreToolUse"
    assert "Engineering briefing:" in context
    assert "prepared, not that it was read" in context        # never claims consumption
    assert "decision" not in out and "permissionDecision" not in out["hookSpecificOutput"]  # never blocks


def test_hook_is_silent_for_a_recorded_reference(repo):
    proc = _hook(repo, _plan_exit(f"Engineering briefing: {ID_A}\n"))
    assert proc.returncode == 0 and proc.stdout == ""


def test_hook_reports_an_invented_reference(repo):
    proc = _hook(repo, _plan_exit(f"Engineering briefing: {ID_UNKNOWN}\n"))
    assert proc.returncode == 0 and ID_UNKNOWN in json.loads(proc.stdout)["hookSpecificOutput"]["additionalContext"]


def test_hook_reports_a_referenced_refusal(repo):
    proc = _hook(repo, _plan_exit(f"Engineering briefing: {ID_B}\n"))
    assert proc.returncode == 0 and "MISSING_PACKAGE" in json.loads(proc.stdout)["hookSpecificOutput"]["additionalContext"]


def test_hook_checks_a_written_plan_file_matching_the_glob(repo):
    payload = {"tool_name": "Write", "tool_input": {"file_path": str(repo / "plans" / "20261128-x-plan.md"),
                                                    "content": "# Plan\n"}}
    proc = _hook(repo, payload)
    assert proc.returncode == 0 and "Engineering briefing:" in proc.stdout


def test_hook_ignores_other_files_and_tools(repo):
    for payload in ({"tool_name": "Write", "tool_input": {"file_path": str(repo / "src" / "x.py"), "content": "x"}},
                    {"tool_name": "Edit", "tool_input": {"file_path": str(repo / "plans" / "a-plan.md")}},
                    {"tool_name": "Bash", "tool_input": {"command": "ls"}}):
        proc = _hook(repo, payload)
        assert proc.returncode == 0 and proc.stdout == "", payload


def test_hook_is_switched_off_by_the_environment(repo):
    proc = _hook(repo, _plan_exit("# Plan\n"), env_extra={"EKS_BRIEFING_HOOK": "off"})
    assert proc.returncode == 0 and proc.stdout == ""


@pytest.mark.parametrize("payload", ["", "not json", "[]", '{"tool_name": "ExitPlanMode"}',
                                     '{"tool_name": "ExitPlanMode", "tool_input": {"plan": 5}}'])
def test_hook_never_fails_on_unexpected_input(repo, payload):
    proc = _hook(repo, payload)
    assert proc.returncode == 0 and "Traceback" not in proc.stderr


@pytest.mark.parametrize("args", [[], ["--no-such-option"], ["--observations"]])
def test_hook_never_exits_2_on_bad_arguments(repo, args):
    proc = _hook(repo, _plan_exit("# Plan\n"), args=args)
    assert proc.returncode == 0 and "Traceback" not in proc.stderr


def test_hook_with_a_missing_log_reports_every_reference_as_unknown(repo):
    proc = _hook(repo, _plan_exit(f"Engineering briefing: {ID_A}\n"), args=[
        "--observations", str(repo / "obs" / "absent.jsonl"), "--repo-root", str(repo)])
    assert proc.returncode == 0 and ID_A in proc.stdout


def test_hook_never_writes_the_observation_log(repo):  # unmarked: already true at RED (nothing runs); a property
    log = repo / "obs" / "briefing.jsonl"
    before = log.read_bytes()
    for text in ("# Plan\n", f"Engineering briefing: {ID_A}\n", f"Engineering briefing: {ID_UNKNOWN}\n"):
        _hook(repo, _plan_exit(text))
    assert log.read_bytes() == before


def test_existing_cli_usage_errors_still_exit_2():  # regression: only the reminder is exempt
    proc = subprocess.run([sys.executable, str(LAUNCHER), "briefing", "--no-such-option"],
                          capture_output=True, text=True)
    assert proc.returncode == 2


# =====================================================================================
# EKS-97: guide 04 matches the ACTIVE A′ instruction and gives a safe rollback
# (docs/eks/architecture/brainstorming/20261127-2300-eks-85-activation-independent-review.md, AF-1 … AF-4).
# Doc guards in the convention of test_guide_index_does_not_claim_every_call_is_recorded: they check
# the guide's WORDING, not behaviour. Stage B (RED) marks them strict xfail; stage C removes the marker.
# =====================================================================================

RED97 = pytest.mark.xfail(strict=True, reason="EKS-97 RED: guide 04 not yet aligned")
GUIDE_04 = Path(__file__).resolve().parents[5] / "developer_guide/eks_briefing/04_agent_integration.md"


def _guide_04() -> str:
    return GUIDE_04.read_text(encoding="utf-8")


@RED97
def test_guide_04_how_to_follows_the_active_instruction():  # AF-1
    text = _guide_04()
    assert "Obtain a briefing for the files you will change" not in text   # the wording that caused NF85-1
    assert "production-code paths" in text and "`--package` is required" in text
    assert "tests, docs and scripts" in text and "`.claude/plans/*.md`" in text.split("## Design decisions")[0]


@RED97
def test_guide_04_rollback_protects_the_local_log():  # AF-2
    text = _guide_04()
    assert "or revert the activation commit" not in text                     # the unsafe advice
    assert "Back up" in text and "briefing.jsonl" in text and "git revert" in text


@RED97
def test_guide_04_explains_refusals_for_paths_outside_every_code_path():  # AF-3
    text = _guide_04()
    assert "outside every context's `code_path`" in text and "invent" in text


@RED97
def test_guide_04_separates_live_evidence_from_command_tests():  # AF-4
    status = _guide_04().split("## Purpose")[0]
    assert "not been executed in a live session" in status and "ExitPlanMode" in status
