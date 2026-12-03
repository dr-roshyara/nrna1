"""K-2 fix-effect check (EKS-122), pure domain.

CLAIM BOUNDARY (do not weaken):
- EFFECT is an observation: do the fix's qualified witnesses pass in this checkout?
- PROVENANCE is the identity of the content: is what runs the accepted implementation?
- COMPLIANCE is a judgement against the Principal's carrier policy. The tool never
  invents an obligation, and unknown evidence never becomes COMPLIANT.
Nothing here reads files, runs git or executes tests; adapters supply the facts.

S1 RED: the types are the contract; the decision functions are conservative stubs.
"""
from __future__ import annotations

from dataclasses import dataclass
from enum import Enum
from typing import Iterable, Mapping, Optional, Sequence


class Effect(Enum):
    IN_EFFECT = "IN_EFFECT"
    NOT_IN_EFFECT = "NOT_IN_EFFECT"
    UNDETERMINED = "UNDETERMINED"
    NOT_EVALUATED = "NOT_EVALUATED"  # witnesses deliberately not run (excluded checkout)


class Provenance(Enum):
    ACCEPTED_IMPLEMENTATION = "ACCEPTED_IMPLEMENTATION"
    UNCOMMITTED_IMPLEMENTATION = "UNCOMMITTED_IMPLEMENTATION"
    UNKNOWN_PROVENANCE = "UNKNOWN_PROVENANCE"


class IdentityState(Enum):
    OK = "OK"
    UNIDENTIFIED = "UNIDENTIFIED"  # missing, malformed, unreadable or stale identity
    CONFLICT = "CONFLICT"          # duplicate id or uuid; uuid differs from the policy
    DRIFT = "DRIFT"                # recorded git directory or worktree path differs


class Requirement(Enum):
    REQUIRED = "REQUIRED"
    NO_REQUIREMENT = "NO_REQUIREMENT"
    EXCLUDED = "EXCLUDED"


class Verdict(Enum):
    COMPLIANT = "COMPLIANT"
    VIOLATION = "VIOLATION"
    UNKNOWN = "UNKNOWN"
    NO_REQUIREMENT = "NO_REQUIREMENT"
    EXCLUDED = "EXCLUDED"


class DependencyRole(Enum):
    REQUIRED_OWNED = "REQUIRED_OWNED"            # part of the fix itself
    REQUIRED_DEPENDENCY = "REQUIRED_DEPENDENCY"  # repository content the fix needs
    ENVIRONMENT = "ENVIRONMENT"                  # interpreter, test runner, OS tools
    OPTIONAL = "OPTIONAL"                        # never consulted


class WitnessOutcome(Enum):
    PASS = "PASS"
    FAIL = "FAIL"
    ABSENT_REQUIRED = "ABSENT_REQUIRED"
    BROKEN_REQUIRED = "BROKEN_REQUIRED"
    ENVIRONMENT_FAILURE = "ENVIRONMENT_FAILURE"
    ISOLATION_FAILURE = "ISOLATION_FAILURE"
    LOADED_OUTSIDE_COPY = "LOADED_OUTSIDE_COPY"
    UNDECLARED_DEPENDENCY = "UNDECLARED_DEPENDENCY"
    INVALID_RUN = "INVALID_RUN"          # timeout, internal error, usage error, nothing collected
    INVALID_WITNESS = "INVALID_WITNESS"  # unqualified, or source hash mismatch
    NOT_RUN = "NOT_RUN"


@dataclass(frozen=True)
class Component:
    path: str
    role: DependencyRole


@dataclass(frozen=True)
class WitnessObservation:
    """What one witness run established, stage by stage. None means: not checked."""

    witness_valid: bool = True
    isolation_ok: Optional[bool] = None
    environment_ok: Optional[bool] = None
    absent: frozenset = frozenset()       # component paths absent from the copy
    load_failed: frozenset = frozenset()  # component paths present but not loadable
    loaded_outside_copy: bool = False
    timed_out: bool = False
    exit_code: Optional[int] = None


@dataclass(frozen=True)
class ContentEvidence:
    """Provenance facts for one required component (blob ids; None = no such content)."""

    path: str
    working_blob: Optional[str]
    committed_blob: Optional[str]
    accepted_blobs: frozenset


@dataclass(frozen=True)
class IdentityRecord:
    checkout_id: str
    instance_uuid: str
    git_dir: str
    worktree_path: str


@dataclass(frozen=True)
class ObservedCheckout:
    worktree_path: str
    git_dir: Optional[str]
    branch: Optional[str]          # metadata only
    head: Optional[str]            # metadata only
    stale: bool
    record: Optional[IdentityRecord]
    record_problem: Optional[str]  # "missing" | "malformed" | "unreadable" when record is None


@dataclass(frozen=True)
class IdentityResolution:
    state: IdentityState
    reason: str
    checkout_id: Optional[str]


@dataclass(frozen=True)
class CarrierPolicy:
    """The Principal's obligations: checkout ids (with their uuids) and, per fix, who must carry it."""

    checkouts: Mapping[str, str]                 # checkout_id -> instance_uuid
    required: Mapping[str, frozenset]            # fix_id -> checkout ids
    excluded: Mapping[str, frozenset]            # fix_id -> checkout ids


def classify_witness(obs: WitnessObservation, components: Iterable[Component]) -> WitnessOutcome:
    return WitnessOutcome.NOT_RUN  # S1 RED stub


def effect_of(outcomes: Iterable[WitnessOutcome]) -> Effect:
    return Effect.UNDETERMINED  # S1 RED stub


def provenance_of(evidence: Iterable[ContentEvidence]) -> Provenance:
    return Provenance.UNKNOWN_PROVENANCE  # S1 RED stub


def resolve_identities(observed: Sequence[ObservedCheckout],
                       policy_uuids: Mapping[str, str]) -> tuple:
    return tuple(IdentityResolution(IdentityState.UNIDENTIFIED, "stub", None) for _ in observed)


def requirement_for(policy: CarrierPolicy, checkout_id: str, fix_id: str) -> Requirement:
    return Requirement.NO_REQUIREMENT  # S1 RED stub


def should_run_witnesses(identity: IdentityState, requirement: Requirement) -> bool:
    return True  # S1 RED stub


def verdict(identity: IdentityState, requirement: Requirement, effect: Effect,
            provenance: Provenance) -> Verdict:
    return Verdict.UNKNOWN  # S1 RED stub
