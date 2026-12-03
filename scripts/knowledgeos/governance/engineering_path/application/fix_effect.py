"""K-2 fix-effect check (EKS-122), application layer.

Orchestrates the pure domain over facts supplied by adapters (git reads, file reads,
hashing are passed in as callables or plain data). Never writes anything.
"""
from __future__ import annotations

from dataclasses import dataclass
from typing import Callable, Mapping, Optional, Sequence

from ..domain.fix_declarations import Declarations
from ..domain.fix_effect import (
    CarrierPolicy,
    Effect,
    IdentityRecord,
    IdentityState,
    ObservedCheckout,
    Provenance,
    Requirement,
    Verdict,
)


@dataclass(frozen=True)
class Assessment:
    """One checkout × one fix: the observed facts and the judgement, kept apart."""

    worktree_path: str
    checkout_id: Optional[str]
    identity: IdentityState
    identity_reason: str
    branch: Optional[str]
    head: Optional[str]
    fix_id: str
    requirement: Requirement
    effect: Effect
    provenance: Provenance
    verdict: Verdict


def parse_identity_record(text: str) -> Optional[IdentityRecord]:
    """The provisioned identity file's content, or None when it is malformed."""
    return None  # S3 RED stub


def assess(decls: Declarations, policy: CarrierPolicy, observed: Sequence[ObservedCheckout],
           content: Mapping[str, Mapping[str, tuple]],
           effects: Optional[Mapping[tuple, Effect]] = None) -> tuple:
    """Assess every observed checkout against every declared fix (S1–S3: no witness runs)."""
    return ()  # S3 RED stub


def verify_witness_sources(decls: Declarations,
                           read_blob: Callable[[str, str], Optional[bytes]],
                           digest: Callable[[bytes], str]) -> tuple:
    """Every witness source, read from git at its pinned commit, must match its declaration:
    a behavioural file must hash as declared; a static file must contain its exact text."""
    problems = []
    for fix in decls.fixes:
        for w in fix.witnesses:
            label = f"{fix.id} {w.id} v{w.version}"
            data = read_blob(w.commit, w.file)
            if data is None:
                problems.append(f"{label}: {w.file} not found at {w.commit[:12]}")
            elif w.kind == "behavioural" and digest(data) != w.sha256:
                problems.append(f"{label}: {w.file} at {w.commit[:12]} differs from the declared sha256")
            elif w.kind == "static" and w.text.encode("utf-8") not in data:
                problems.append(f"{label}: {w.file} at {w.commit[:12]} lacks the declared text")
    return tuple(problems)


def check_policy_against(decls: Declarations, policy: CarrierPolicy) -> tuple:
    """Every fix the policy names must be declared."""
    declared = {f.id for f in decls.fixes}
    named = set(policy.required) | set(policy.excluded)
    return tuple(f"the carrier policy names undeclared fix {fid}" for fid in sorted(named - declared))
