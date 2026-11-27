"""Change risk tier and task classification (EKS-59), pure domain.

CLAIM BOUNDARY (do not weaken):
A tier is derived from WHERE a change happened (its paths), by rules held in
configuration. It never establishes WHAT the change does (functional scope)
or whether it is correct. A human may always raise a tier; lowering a derived
tier is a recorded act (contract field `downgrade_reason`, EKS-60).
"""
from __future__ import annotations

from dataclasses import dataclass
from enum import Enum, IntEnum
from typing import Any, Iterable, Mapping

from .paths import glob_matches, normalise


class RiskTier(IntEnum):
    R0 = 0  # routine: docs, ordinary tests
    R1 = 1  # local engineering change (EP-01-Light)
    R2 = 2  # architectural: domain, ports, data structures, boundaries
    R3 = 3  # governance-sensitive: anonymity, tenancy, auth, enforcement points

    @property
    def requires_contract(self) -> bool:
        return self >= RiskTier.R2

    @classmethod
    def parse(cls, value: Any) -> "RiskTier":
        if isinstance(value, str) and value in cls.__members__:
            return cls[value]
        raise ValueError(f"unknown risk tier {value!r} (expected R0..R3)")


class TaskClass(Enum):
    EXPLORATION = "exploration"
    DOMAIN_DISCOVERY = "domain-discovery"
    ARCHITECTURE = "architecture"
    CHANGE_IMPACT = "change-impact"
    IMPLEMENTATION = "implementation"
    REFACTORING = "refactoring"
    DEFECT = "defect"
    OPERATIONS = "operations"


def parse_task_class(value: Any) -> TaskClass:
    try:
        return TaskClass(value)
    except ValueError:
        raise ValueError(
            f"unknown task class {value!r}; expected one of {[t.value for t in TaskClass]}"
        ) from None


@dataclass(frozen=True)
class TierRule:
    tier: RiskTier
    reason: str
    patterns: tuple[str, ...]


@dataclass(frozen=True)
class RuleSet:
    default_tier: RiskTier
    rules: tuple[TierRule, ...]


@dataclass(frozen=True)
class PathTier:
    path: str
    tier: RiskTier
    reason: str
    pattern: str | None


@dataclass(frozen=True)
class TierDecision:
    tier: RiskTier
    paths: tuple[PathTier, ...]

    @property
    def requires_contract(self) -> bool:
        return self.tier.requires_contract


DEFAULT_REASON = "default (no rule matched)"


def parse_rules(raw: Mapping[str, Any]) -> RuleSet:
    if not isinstance(raw, Mapping):
        raise ValueError("risk rules must be a mapping")
    default = RiskTier.parse(raw.get("default_tier"))
    rows = raw.get("rules")
    if not isinstance(rows, list):
        raise ValueError("risk rules: 'rules' must be a list")
    rules = []
    for i, r in enumerate(rows):
        if not isinstance(r, Mapping):
            raise ValueError(f"rules[{i}] is not a mapping")
        reason = r.get("reason")
        if not isinstance(reason, str) or not reason.strip():
            raise ValueError(f"rules[{i}]: reason is required")
        patterns = r.get("patterns")
        if not isinstance(patterns, list) or not patterns or not all(isinstance(p, str) and p for p in patterns):
            raise ValueError(f"rules[{i}]: patterns must be a non-empty list of strings")
        rules.append(TierRule(RiskTier.parse(r.get("tier")), reason.strip(), tuple(patterns)))
    return RuleSet(default, tuple(rules))


def _classify_path(path: str, rules: RuleSet) -> PathTier:
    best: PathTier | None = None
    for rule in rules.rules:
        for pattern in rule.patterns:
            if glob_matches(pattern, path) and (best is None or rule.tier > best.tier):
                best = PathTier(path, rule.tier, rule.reason, pattern)
    return best or PathTier(path, rules.default_tier, DEFAULT_REASON, None)


def classify(paths: Iterable[str], rules: RuleSet) -> TierDecision:
    """Highest tier across all paths wins; each path reports why."""
    per_path = tuple(_classify_path(normalise(p), rules) for p in paths if normalise(p))
    tier = max((p.tier for p in per_path), default=RiskTier.R0)
    return TierDecision(tier, per_path)
