"""Plan-time briefing reminders (EKS-85, S3.4; L1 instruction, not enforcement).

Given a plan's text and the briefings the observation log has recorded, derive what an
agent should be reminded of before it submits the plan:

    MISSING           the plan names no Engineering Briefing
    INCOMPLETE        the line names neither a briefing id nor a skip reason
    UNKNOWN_ID        a named id was never recorded as prepared (possibly invented)
    REFUSAL_RECORDED  a named briefing was a refusal: report it, invent no architecture

A plan in order (a recorded briefing, or a skip with a reason) yields no reminder.
The recorded briefings are loaded only when the plan names an id.
"""
from __future__ import annotations

from dataclasses import dataclass
from enum import Enum
from typing import Callable, Mapping, Optional

from ..domain.plan_briefing import PlanBriefingStatus, read_plan_briefing

EXPECTED_LINE = ("`Engineering briefing: <briefing_id> (<outcome>; scope: <the scope requested>)` "
                 "or `Engineering briefing: skipped — <reason>`")
CONSUMPTION_NOTE = ("A recorded reference shows that a briefing was prepared, not that it was read or applied "
                    "(L1: an instruction, not enforcement).")


@dataclass(frozen=True)
class RecordedBriefing:
    briefing_id: str
    outcome: str
    reason: Optional[str]


class ReminderKind(Enum):
    MISSING = "missing"
    INCOMPLETE = "incomplete"
    UNKNOWN_ID = "unknown_id"
    REFUSAL_RECORDED = "refusal_recorded"


@dataclass(frozen=True)
class Reminder:
    kind: ReminderKind
    message: str


def plan_briefing_reminders(text: str,
                            recorded: Callable[[], Mapping[str, RecordedBriefing]]) -> list[Reminder]:
    ref = read_plan_briefing(text)
    if ref.status is PlanBriefingStatus.MISSING:
        return [Reminder(ReminderKind.MISSING,
                         "This plan names no Engineering Briefing. Obtain a briefing for the planned scope "
                         f"and record it as {EXPECTED_LINE}.")]
    if ref.status is PlanBriefingStatus.INCOMPLETE:
        return [Reminder(ReminderKind.INCOMPLETE,
                         "The plan's `Engineering briefing:` line names neither a briefing id nor a skip reason. "
                         f"Use {EXPECTED_LINE}.")]
    if ref.status is PlanBriefingStatus.SKIPPED:
        return []
    known = recorded()
    reminders = []
    for briefing_id in ref.briefing_ids:
        entry = known.get(briefing_id)
        if entry is None:
            reminders.append(Reminder(
                ReminderKind.UNKNOWN_ID,
                f"Briefing id {briefing_id} is not recorded as prepared in the observation log: "
                "it was not produced by the briefing command here. Name a briefing you obtained, or record a skip."))
        elif entry.outcome == "refusal":
            reminders.append(Reminder(
                ReminderKind.REFUSAL_RECORDED,
                f"Briefing {briefing_id} was a refusal ({entry.reason}). The plan must report the refusal and "
                "must not invent architectural answers for that scope."))
    return reminders
