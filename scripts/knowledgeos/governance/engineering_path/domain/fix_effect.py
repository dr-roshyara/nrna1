"""K-2 fix-effect check (EKS-122), pure domain.

CLAIM BOUNDARY (do not weaken):
- EFFECT is an observation: do the fix's qualified witnesses pass in this checkout?
- PROVENANCE is the identity of the content: is what runs the accepted implementation?
- COMPLIANCE is a judgement against the Principal's carrier policy. The tool never
  invents an obligation, and unknown evidence never becomes COMPLIANT.
Nothing here reads files, runs git or executes tests; adapters supply the facts.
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
    UNKNOWN = "UNKNOWN"  # the identity is not resolved, so the policy cannot be applied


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


_REQUIRED_ROLES = (DependencyRole.REQUIRED_OWNED, DependencyRole.REQUIRED_DEPENDENCY)
_NEGATIVE = (WitnessOutcome.FAIL, WitnessOutcome.ABSENT_REQUIRED, WitnessOutcome.BROKEN_REQUIRED)


def classify_witness(obs: WitnessObservation, components: Iterable[Component]) -> WitnessOutcome:
    """Stage order: validity → isolation → environment → presence → load → origin → exit code.

    A stage's failure is attributed by the DECLARED role of the component, never by
    reading an error message. Later stages count only once the earlier ones passed.
    """
    if not obs.witness_valid:
        return WitnessOutcome.INVALID_WITNESS
    if obs.isolation_ok is not True:
        return WitnessOutcome.ISOLATION_FAILURE if obs.isolation_ok is False else WitnessOutcome.NOT_RUN
    if obs.environment_ok is not True:
        return WitnessOutcome.ENVIRONMENT_FAILURE if obs.environment_ok is False else WitnessOutcome.NOT_RUN
    roles = {c.path: c.role for c in components}
    problems = [(path, roles.get(path)) for path in sorted(obs.absent | obs.load_failed)]
    if any(role is DependencyRole.ENVIRONMENT for _, role in problems):
        return WitnessOutcome.ENVIRONMENT_FAILURE
    if any(path in obs.absent and role in _REQUIRED_ROLES for path, role in problems):
        return WitnessOutcome.ABSENT_REQUIRED
    if any(path in obs.load_failed and role in _REQUIRED_ROLES for path, role in problems):
        return WitnessOutcome.BROKEN_REQUIRED
    if any(role is None for _, role in problems):
        return WitnessOutcome.UNDECLARED_DEPENDENCY
    if obs.loaded_outside_copy:
        return WitnessOutcome.LOADED_OUTSIDE_COPY
    if obs.timed_out:
        return WitnessOutcome.INVALID_RUN
    if obs.exit_code is None:
        return WitnessOutcome.NOT_RUN
    # Exit 2 means "interrupted or collection error": inconclusive, not a diagnosis (review F8).
    # An undeclared dependency is established only by the load stage above.
    return {0: WitnessOutcome.PASS, 1: WitnessOutcome.FAIL}.get(obs.exit_code, WitnessOutcome.INVALID_RUN)


def effect_of(outcomes: Iterable[WitnessOutcome]) -> Effect:
    """An isolation failure voids the run; one proven failure suffices; all must pass.

    "One proven failure suffices" (review F9, kept by the Principal): a FAIL, ABSENT_REQUIRED
    or BROKEN_REQUIRED is a valid counterexample even when a sibling witness is inconclusive,
    because `classify_witness` yields those outcomes only for a valid witness whose own
    isolation and environment checks passed. An inconclusive observation is never a failure.
    """
    seen = list(outcomes)
    if not seen or WitnessOutcome.ISOLATION_FAILURE in seen:
        return Effect.UNDETERMINED
    if any(o in _NEGATIVE for o in seen):
        return Effect.NOT_IN_EFFECT
    if all(o is WitnessOutcome.PASS for o in seen):
        return Effect.IN_EFFECT
    return Effect.UNDETERMINED


def provenance_of(evidence: Iterable[ContentEvidence]) -> Provenance:
    """Uncommitted outranks unknown outranks accepted; no evidence is unknown."""
    seen = list(evidence)
    if not seen:
        return Provenance.UNKNOWN_PROVENANCE
    if any(e.working_blob != e.committed_blob for e in seen):
        return Provenance.UNCOMMITTED_IMPLEMENTATION
    if all(e.committed_blob is not None and e.committed_blob in e.accepted_blobs for e in seen):
        return Provenance.ACCEPTED_IMPLEMENTATION
    return Provenance.UNKNOWN_PROVENANCE


def resolve_identities(observed: Sequence[ObservedCheckout],
                       policy_uuids: Mapping[str, str]) -> tuple:
    """Resolve every observed checkout's identity; ambiguity never matches silently."""
    records = [o.record for o in observed if not o.stale and o.record is not None]
    id_count: dict = {}
    uuid_count: dict = {}
    for r in records:
        id_count[r.checkout_id] = id_count.get(r.checkout_id, 0) + 1
        uuid_count[r.instance_uuid] = uuid_count.get(r.instance_uuid, 0) + 1

    def one(o: ObservedCheckout) -> IdentityResolution:
        if o.stale:
            return IdentityResolution(IdentityState.UNIDENTIFIED, "stale", None)
        r = o.record
        if r is None:
            return IdentityResolution(IdentityState.UNIDENTIFIED, o.record_problem or "missing", None)
        if id_count[r.checkout_id] > 1:
            return IdentityResolution(IdentityState.CONFLICT, "duplicate checkout_id", r.checkout_id)
        if uuid_count[r.instance_uuid] > 1:
            return IdentityResolution(IdentityState.CONFLICT, "duplicate instance_uuid", r.checkout_id)
        expected = policy_uuids.get(r.checkout_id)
        if expected is not None and expected != r.instance_uuid:
            return IdentityResolution(IdentityState.CONFLICT, "instance_uuid differs from the policy",
                                      r.checkout_id)
        if r.git_dir != o.git_dir or r.worktree_path != o.worktree_path:
            return IdentityResolution(IdentityState.DRIFT, "recorded path differs from the observed path",
                                      r.checkout_id)
        return IdentityResolution(IdentityState.OK, "ok", r.checkout_id)

    return tuple(one(o) for o in observed)


def requirement_for(policy: CarrierPolicy, checkout_id: str, fix_id: str) -> Requirement:
    if checkout_id in policy.excluded.get(fix_id, frozenset()):
        return Requirement.EXCLUDED
    if checkout_id in policy.required.get(fix_id, frozenset()):
        return Requirement.REQUIRED
    return Requirement.NO_REQUIREMENT


def requirement_of(policy: CarrierPolicy, identity: IdentityResolution, fix_id: str) -> Requirement:
    """The policy applies only to a resolved identity; otherwise the requirement is UNKNOWN (review F4)."""
    if identity.state is not IdentityState.OK or identity.checkout_id is None:
        return Requirement.UNKNOWN
    return requirement_for(policy, identity.checkout_id, fix_id)


def should_run_witnesses(identity: IdentityState, requirement: Requirement) -> bool:
    """Only a confidently identified, excluded checkout is skipped."""
    return not (identity is IdentityState.OK and requirement is Requirement.EXCLUDED)


def verdict(identity: IdentityState, requirement: Requirement, effect: Effect,
            provenance: Provenance) -> Verdict:
    """Precedence: identity → exclusion → no requirement → violation → compliance → unknown."""
    if identity is not IdentityState.OK:
        return Verdict.UNKNOWN
    if requirement is Requirement.EXCLUDED:
        return Verdict.EXCLUDED
    if requirement is Requirement.NO_REQUIREMENT:
        return Verdict.NO_REQUIREMENT
    if requirement is not Requirement.REQUIRED:
        return Verdict.UNKNOWN
    if effect is Effect.NOT_IN_EFFECT:
        return Verdict.VIOLATION
    if effect is Effect.IN_EFFECT and provenance is Provenance.ACCEPTED_IMPLEMENTATION:
        return Verdict.COMPLIANT
    return Verdict.UNKNOWN
