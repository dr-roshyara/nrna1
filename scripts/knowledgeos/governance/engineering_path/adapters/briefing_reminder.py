"""The `briefing-reminder` command: a NON-BLOCKING plan-time hook (EKS-85, S3.4; L1).

    eks_path.py briefing-reminder --observations <briefing.jsonl> [--repo-root <dir>]
                                  [--plan-glob <glob> ...]

It reads a Claude Code PreToolUse hook payload (JSON) on stdin and looks at:
- `ExitPlanMode`: the submitted plan text (`tool_input.plan`);
- `Write` of a file whose repository-relative path matches a `--plan-glob`: its content.
Everything else is ignored (an `Edit` carries no whole plan, so it is not checked).

When the plan needs a reminder (see application/plan_briefing.py), it prints the hook's
JSON with `additionalContext` and a `systemMessage`; otherwise it prints nothing.

NEVER BLOCKS. It always exits 0 — Claude Code treats exit 2 from a PreToolUse hook as a
block — also for unexpected input, a missing log, internal errors and bad arguments (the CLI
entry point maps this command's argument errors to 0). It never emits a permission decision.
It READS the observation log and never writes it. `EKS_BRIEFING_HOOK=off` switches it off.

Which plan files and which log are used is the product's choice: nothing here names a product.
"""
from __future__ import annotations

import argparse
import fnmatch
import json
import os
import sys
from pathlib import Path
from typing import Any, Mapping

from ..application.plan_briefing import CONSUMPTION_NOTE, RecordedBriefing, plan_briefing_reminders

COMMAND = "briefing-reminder"
DISABLE_VARIABLE = "EKS_BRIEFING_HOOK"


def add_parser(sub: Any) -> None:
    r = sub.add_parser(COMMAND, help="non-blocking plan-time reminder hook (reads a hook payload on stdin)")
    r.add_argument("--observations", type=Path, required=True, help="the briefing observation log (read only)")
    r.add_argument("--repo-root", type=Path, default=Path.cwd(), help="root for matching plan-file paths")
    r.add_argument("--plan-glob", action="append", default=[],
                   help="repository-relative glob of plan files to check on Write (repeatable)")


def run(args: argparse.Namespace) -> int:
    if os.environ.get(DISABLE_VARIABLE, "").strip().lower() == "off":
        return 0
    try:
        text = _plan_text(json.loads(sys.stdin.read() or "null"), args.repo_root, args.plan_glob)
        if text is None:
            return 0
        reminders = plan_briefing_reminders(text, lambda: _recorded_briefings(args.observations))
        if reminders:
            message = "\n".join(["EKS Engineering Briefing (L1 reminder, non-blocking):",
                                 *[f"- {r.message}" for r in reminders],
                                 CONSUMPTION_NOTE, f"Switch off: {DISABLE_VARIABLE}=off."])
            print(json.dumps({"systemMessage": message,
                              "hookSpecificOutput": {"hookEventName": "PreToolUse", "additionalContext": message}}))
    except Exception:  # noqa: BLE001 — a reminder must never break or block the agent's work
        return 0
    return 0


def _plan_text(payload: Any, repo_root: Path, globs: list[str]) -> str | None:
    if not isinstance(payload, Mapping) or not isinstance(payload.get("tool_input"), Mapping):
        return None
    tool, tool_input = payload.get("tool_name"), payload["tool_input"]
    if tool == "ExitPlanMode":
        plan = tool_input.get("plan")
        return plan if isinstance(plan, str) else None
    if tool == "Write" and globs:
        path, content = tool_input.get("file_path"), tool_input.get("content")
        if not isinstance(path, str) or not isinstance(content, str):
            return None
        relative = _relative(Path(path), repo_root)
        if relative is not None and any(fnmatch.fnmatch(relative, g) for g in globs):
            return content
    return None


def _relative(path: Path, repo_root: Path) -> str | None:
    if not path.is_absolute():
        return path.as_posix()
    try:
        return path.resolve().relative_to(repo_root.resolve()).as_posix()
    except ValueError:
        return None


def _recorded_briefings(log: Path) -> dict[str, RecordedBriefing]:
    recorded: dict[str, RecordedBriefing] = {}
    try:
        with log.open(encoding="utf-8", errors="replace") as fh:
            for line in fh:
                try:
                    record = json.loads(line)
                except ValueError:
                    continue
                if (isinstance(record, dict) and record.get("event") == "prepared"
                        and isinstance(record.get("briefing_id"), str)):
                    bid = record["briefing_id"].lower()
                    recorded[bid] = RecordedBriefing(bid, str(record.get("outcome")), record.get("reason"))
    except OSError:
        return {}
    return recorded
