"""Architecture principle registry (EKS-58), the domain model.

CLAIM BOUNDARY (do not weaken):
A valid registry establishes only that each of the 97 lessons is mapped once
to a control class and to an EKS *home* that exists. It records where a
lesson is HANDLED. It never establishes that a lesson is FOLLOWED, and a
`covered` row is not evidence that any particular change obeyed it.

Pure domain: no file system, no YAML, no Laravel, no network. Whether a home
exists is asked through the `HomeResolver` port, supplied by an adapter.
"""
from __future__ import annotations

from collections import Counter
from dataclasses import dataclass
from enum import Enum
from typing import Any, Callable, Mapping

EXPECTED_COUNT = 97

# The precise meaning of NONE (Principal DDD Architect Review §8.B, adopted by
# the Principal 2026-11-27). Stated once, here; the registry must repeat it
# verbatim in `class_definitions.NONE` so the data file is self-describing.
NONE_DEFINITION = (
    "Not assigned a formal enforcement mechanism in the current EKS control "
    "model; remains part of architectural practice and professional judgment. "
    "NONE never means unimportant."
)

HomeResolver = Callable[[str], bool]


class ControlClass(Enum):
    INV = "INV"    # hard invariant: enforced by a machine or a human gate
    GATE = "GATE"  # workflow gate: a process step that must happen
    HEUR = "HEUR"  # decision heuristic: guides choice between options
    REV = "REV"    # review question: asked when evaluating work
    NONE = "NONE"  # see NONE_DEFINITION


class Coverage(Enum):
    COVERED = "covered"  # the home exists and performs the control today
    PLANNED = "planned"  # the home is a backlog story; control not yet built
    NONE = "none"        # deliberately not controlled (NONE rows only)


@dataclass(frozen=True)
class Violation:
    code: str
    message: str


@dataclass(frozen=True)
class Principle:
    id: int
    title: str
    primary: ControlClass
    secondary: tuple[ControlClass, ...]
    home: str
    coverage: Coverage
    rationale: str
    dimension: str | None = None


@dataclass(frozen=True)
class Registry:
    class_definitions: Mapping[str, str]
    review_dimensions: Mapping[str, str]
    principles: tuple[Principle, ...]

    def count_by_primary(self) -> dict[ControlClass, int]:
        counts = Counter(p.primary for p in self.principles)
        return {c: counts.get(c, 0) for c in ControlClass}

    def count_by_coverage(self) -> dict[Coverage, int]:
        counts = Counter(p.coverage for p in self.principles)
        return {c: counts.get(c, 0) for c in Coverage}


_CLASS_VALUES = {c.value for c in ControlClass}
_COVERAGE_VALUES = {c.value for c in Coverage}


def _blank(value: Any) -> bool:
    return not isinstance(value, str) or not value.strip()


def validate_registry(raw: Mapping[str, Any], home_exists: HomeResolver) -> list[Violation]:
    """Return every structural violation; an empty list means valid."""
    out: list[Violation] = []

    defs = raw.get("class_definitions")
    if not isinstance(defs, Mapping):
        out.append(Violation("R-CLASSDEF", "class_definitions must be a mapping"))
        defs = {}
    for c in ControlClass:
        if _blank(defs.get(c.value)):
            out.append(Violation("R-CLASSDEF", f"class_definitions.{c.value} missing or empty"))
    if defs.get("NONE") is not None and defs.get("NONE") != NONE_DEFINITION:
        out.append(Violation("R-NONE-DEF", "class_definitions.NONE must equal the canonical NONE definition"))

    dims = raw.get("review_dimensions")
    if not isinstance(dims, Mapping):
        out.append(Violation("R-SHAPE", "review_dimensions must be a mapping"))
        dims = {}

    rows = raw.get("principles")
    if not isinstance(rows, list):
        out.append(Violation("R-SHAPE", "principles must be a list"))
        return out

    if len(rows) != EXPECTED_COUNT:
        out.append(Violation("R-COUNT", f"expected {EXPECTED_COUNT} principles, found {len(rows)}"))

    ids: list[int] = []
    for idx, row in enumerate(rows):
        where = f"principles[{idx}]"
        if not isinstance(row, Mapping):
            out.append(Violation("R-SHAPE", f"{where} is not a mapping"))
            continue
        pid = row.get("id")
        if not isinstance(pid, int) or isinstance(pid, bool):
            out.append(Violation("R-ID-RANGE", f"{where}.id must be an integer"))
        else:
            where = f"principle #{pid}"
            ids.append(pid)
            if not 1 <= pid <= EXPECTED_COUNT:
                out.append(Violation("R-ID-RANGE", f"{where}: id outside 1..{EXPECTED_COUNT}"))
        if _blank(row.get("title")):
            out.append(Violation("R-TITLE", f"{where}: title is empty"))

        primary = row.get("primary")
        if primary not in _CLASS_VALUES:
            out.append(Violation("R-CLASS", f"{where}: unknown primary class {primary!r}"))
        secondary = row.get("secondary", [])
        if not isinstance(secondary, list):
            out.append(Violation("R-SECONDARY-CLASS", f"{where}: secondary must be a list"))
            secondary = []
        for s in secondary:
            if s not in _CLASS_VALUES:
                out.append(Violation("R-SECONDARY-CLASS", f"{where}: unknown secondary class {s!r}"))
            elif s == primary:
                out.append(Violation("R-SECONDARY-DUP", f"{where}: secondary repeats primary {s}"))

        home = row.get("home")
        if _blank(home):
            out.append(Violation("R-HOME", f"{where}: home is empty"))
        elif not home_exists(home):
            out.append(Violation("R-HOME-UNRESOLVED", f"{where}: home does not resolve: {home}"))

        if _blank(row.get("rationale")):
            out.append(Violation("R-RATIONALE", f"{where}: rationale is empty"))

        coverage = row.get("coverage")
        if coverage not in _COVERAGE_VALUES:
            out.append(Violation("R-COVERAGE", f"{where}: unknown coverage {coverage!r}"))
        elif (primary == "NONE") != (coverage == "none"):
            out.append(Violation(
                "R-COVERAGE",
                f"{where}: coverage 'none' is reserved for, and required by, NONE rows",
            ))

        if primary == "REV":
            dim = row.get("dimension")
            if _blank(dim) or dim not in dims:
                out.append(Violation("R-DIMENSION", f"{where}: REV row needs a known review dimension, got {dim!r}"))

    dupes = sorted(i for i, n in Counter(ids).items() if n > 1)
    for d in dupes:
        out.append(Violation("R-ID-DUP", f"principle #{d} appears more than once"))
    missing = sorted(set(range(1, EXPECTED_COUNT + 1)) - set(ids))
    if missing:
        out.append(Violation("R-ID-GAP", f"missing ids: {missing}"))
    return out


def parse_registry(raw: Mapping[str, Any], home_exists: HomeResolver = lambda _h: True) -> Registry:
    """Typed view of a registry. Refuses (ValueError) anything invalid."""
    violations = validate_registry(raw, home_exists)
    if violations:
        raise ValueError("invalid principle registry:\n" + "\n".join(
            f"  [{v.code}] {v.message}" for v in violations))
    principles = tuple(
        Principle(
            id=row["id"],
            title=row["title"].strip(),
            primary=ControlClass(row["primary"]),
            secondary=tuple(ControlClass(s) for s in row.get("secondary", [])),
            home=row["home"],
            coverage=Coverage(row["coverage"]),
            rationale=row["rationale"].strip(),
            dimension=row.get("dimension"),
        )
        for row in sorted(raw["principles"], key=lambda r: r["id"])
    )
    return Registry(
        class_definitions=dict(raw["class_definitions"]),
        review_dimensions=dict(raw["review_dimensions"]),
        principles=principles,
    )
