"""How a plan names its Engineering Briefing (EKS-85, S3.4; L1). Pure domain: no I/O.

A plan states its briefing on a line of its own:

    Engineering briefing: <briefing_id> (<outcome>; scope: <the scope requested>)
    Engineering briefing: skipped — <reason>

List markers and Markdown bold around the label are tolerated. A briefing id is the
32-hex-digit `briefing_id` that the briefing command prints and records.

Reading a reference says nothing about whether the briefing was read or applied: it is a
statement in the plan, and only that.
"""
from __future__ import annotations

import re
from dataclasses import dataclass
from enum import Enum

_LINE = re.compile(
    r"^\s*(?:[-*+]\s+)?(?:\*\*|__)?\s*engineering\s+briefing\s*(?:\*\*|__)?\s*:\s*(?:\*\*|__)?(?P<value>.*)$",
    flags=re.IGNORECASE | re.MULTILINE)
_BRIEFING_ID = re.compile(r"(?<![0-9a-fA-F])[0-9a-fA-F]{32}(?![0-9a-fA-F])")
_SKIPPED = re.compile(r"^[\s`*_]*skipped\b(?P<rest>.*)$", flags=re.IGNORECASE)
_REASON_LEAD = " \t—–-:;,.*_`"


class PlanBriefingStatus(Enum):
    REFERENCED = "referenced"   # at least one briefing id is named
    SKIPPED = "skipped"         # skipped, with a stated reason
    INCOMPLETE = "incomplete"   # the line exists, but names neither an id nor a skip reason
    MISSING = "missing"         # no briefing line at all


@dataclass(frozen=True)
class PlanBriefingReference:
    status: PlanBriefingStatus
    briefing_ids: tuple[str, ...] = ()
    skip_reason: str = ""


def read_plan_briefing(text: str) -> PlanBriefingReference:
    ids: list[str] = []
    reason = ""
    seen_line = False
    for match in _LINE.finditer(text):
        seen_line = True
        value = match.group("value")
        for found in _BRIEFING_ID.findall(value):
            if found.lower() not in ids:
                ids.append(found.lower())
        skipped = _SKIPPED.match(value)
        if skipped and not reason:
            rest = skipped.group("rest").strip(_REASON_LEAD)
            if rest.lower().startswith("reason"):
                rest = rest[len("reason"):].strip(_REASON_LEAD)
            reason = rest
    if ids:
        return PlanBriefingReference(PlanBriefingStatus.REFERENCED, tuple(ids))
    if reason:
        return PlanBriefingReference(PlanBriefingStatus.SKIPPED, skip_reason=reason)
    if seen_line:
        return PlanBriefingReference(PlanBriefingStatus.INCOMPLETE)
    return PlanBriefingReference(PlanBriefingStatus.MISSING)
