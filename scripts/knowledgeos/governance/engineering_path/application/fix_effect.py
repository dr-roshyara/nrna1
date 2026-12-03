"""K-2 fix-effect check (EKS-122), application layer.

Orchestrates the pure domain over facts supplied by adapters (git reads, file reads,
hashing are passed in as callables or plain data). Never writes anything.
"""
from __future__ import annotations

import json
import re
from dataclasses import dataclass
from typing import Callable, Mapping, Optional, Sequence

from ..domain.fix_declarations import Declarations
from ..domain.fix_effect import (
    CarrierPolicy,
    ContentEvidence,
    DependencyRole,
    Effect,
    IdentityRecord,
    IdentityState,
    ObservedCheckout,
    Provenance,
    Requirement,
    Verdict,
    provenance_of,
    requirement_for,
    resolve_identities,
    should_run_witnesses,
    verdict,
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


_UUID = re.compile(r"^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$")
_RECORD_KEYS = {"checkout_id", "instance_uuid", "git_dir", "worktree_path"}
_REQUIRED_ROLES = (DependencyRole.REQUIRED_OWNED, DependencyRole.REQUIRED_DEPENDENCY)


def parse_identity_record(text: str) -> Optional[IdentityRecord]:
    """The provisioned identity file's content, or None when it is malformed.

    Exactly four keys; a non-empty id, a lowercase UUID and two absolute paths."""
    try:
        data = json.loads(text)
    except ValueError:
        return None
    if not isinstance(data, dict) or set(data) != _RECORD_KEYS:
        return None
    cid, uuid, git_dir, worktree = (data[k] for k in ("checkout_id", "instance_uuid", "git_dir", "worktree_path"))
    if not (isinstance(cid, str) and cid.strip()):
        return None
    if not (isinstance(uuid, str) and _UUID.match(uuid)):
        return None
    if not all(isinstance(p, str) and p.startswith("/") for p in (git_dir, worktree)):
        return None
    return IdentityRecord(cid, uuid, git_dir, worktree)


def assess(decls: Declarations, policy: CarrierPolicy, observed: Sequence[ObservedCheckout],
           content: Mapping[str, Mapping[str, tuple]],
           effects: Optional[Mapping[tuple, Effect]] = None) -> tuple:
    """Assess every observed checkout against every declared fix.

    `content` maps a worktree path to its content facts (path -> (working, committed));
    `effects` maps (worktree path, fix id) to a witness-derived Effect (S4; absent until then,
    so a required fix stays UNDETERMINED and its verdict UNKNOWN)."""
    effects = effects or {}
    rows = []
    for o, ident in zip(observed, resolve_identities(observed, policy.checkouts)):
        facts = content.get(o.worktree_path, {})
        for fix in decls.fixes:
            requirement = (requirement_for(policy, ident.checkout_id, fix.id)
                           if ident.checkout_id is not None else Requirement.NO_REQUIREMENT)
            effect = (effects.get((o.worktree_path, fix.id), Effect.UNDETERMINED)
                      if should_run_witnesses(ident.state, requirement) else Effect.NOT_EVALUATED)
            required = [c for c in fix.components if c.role in _REQUIRED_ROLES]
            if all(c.path in facts for c in required):
                provenance = provenance_of(
                    ContentEvidence(c.path, facts[c.path][0], facts[c.path][1],
                                    fix.accepted_content.get(c.path, frozenset()))
                    for c in required)
            else:
                provenance = Provenance.UNKNOWN_PROVENANCE  # incomplete facts never count as accepted
            rows.append(Assessment(o.worktree_path, ident.checkout_id, ident.state, ident.reason,
                                   o.branch, o.head, fix.id, requirement, effect, provenance,
                                   verdict(ident.state, requirement, effect, provenance)))
    return tuple(rows)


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
