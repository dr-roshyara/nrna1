"""K-2 fix-effect check (EKS-122): fix definitions, witness definitions, carrier policy.

CLAIM BOUNDARY (do not weaken):
- A declaration is REJECTED with every problem listed; it is never repaired.
- A witness is immutable once qualified: a replacement is a new version that names the
  version it replaces, a reason and the accepted record behind it, with its own
  qualification evidence (fails before, passes after).
- The carrier policy is the Principal's; this module only checks its shape.
Pure: the adapter loads YAML and passes plain data.

S2 RED: the types are the contract; parsing is a stub.
"""
from __future__ import annotations

from dataclasses import dataclass
from typing import Any, Mapping, Optional

from .fix_effect import CarrierPolicy, Component, WitnessOutcome


class DeclarationError(ValueError):
    def __init__(self, problems):
        self.problems = tuple(problems)
        super().__init__("invalid declaration:\n- " + "\n- ".join(self.problems))


@dataclass(frozen=True)
class QualificationStep:
    commit: str
    outcome: WitnessOutcome
    evidence_sha256: str


@dataclass(frozen=True)
class Supersession:
    version: int
    reason: str
    decision_ref: str


@dataclass(frozen=True)
class WitnessDefinition:
    id: str
    version: int
    fix_id: str
    kind: str                      # "behavioural" | "static"
    commit: str                    # the commit the witness source is pinned to
    file: str
    sha256: Optional[str]          # behavioural: content hash of `file` at `commit`
    tests: tuple                   # behavioural: explicit pytest node ids
    text: Optional[str]            # static: the exact text that must be present
    before: QualificationStep
    after: QualificationStep
    supersedes: Optional[Supersession]


@dataclass(frozen=True)
class FixDefinition:
    id: str
    record: str
    acceptance_commit: str
    parent_commit: str
    components: tuple              # of Component
    accepted_content: Mapping[str, frozenset]
    witnesses: tuple               # of WitnessDefinition, every version

    def active_witnesses(self) -> tuple:
        latest: dict = {}
        for w in self.witnesses:
            if w.id not in latest or w.version > latest[w.id].version:
                latest[w.id] = w
        return tuple(latest[k] for k in sorted(latest))


@dataclass(frozen=True)
class Declarations:
    fixes: tuple                   # of FixDefinition

    def fix(self, fix_id: str) -> FixDefinition:
        return next(f for f in self.fixes if f.id == fix_id)


def parse_fix_declarations(raw: Any) -> Declarations:
    return Declarations(fixes=())  # S2 RED stub


def parse_carrier_policy(raw: Any) -> CarrierPolicy:
    return CarrierPolicy(checkouts={}, required={}, excluded={})  # S2 RED stub
