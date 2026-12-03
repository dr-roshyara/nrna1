"""K-2 fix-effect check (EKS-122), application layer.

Orchestrates the pure domain over facts supplied by adapters (git reads, file reads,
hashing are passed in as callables or plain data). Never writes anything.

S2 RED: source verification and the policy cross-check are stubs.
"""
from __future__ import annotations

from typing import Callable, Optional

from ..domain.fix_declarations import Declarations
from ..domain.fix_effect import CarrierPolicy


def verify_witness_sources(decls: Declarations,
                           read_blob: Callable[[str, str], Optional[bytes]],
                           digest: Callable[[bytes], str]) -> tuple:
    """Every behavioural witness file, read from git at its pinned commit, must hash as declared."""
    return ()  # S2 RED stub


def check_policy_against(decls: Declarations, policy: CarrierPolicy) -> tuple:
    """Every fix the policy names must be declared."""
    return ()  # S2 RED stub
