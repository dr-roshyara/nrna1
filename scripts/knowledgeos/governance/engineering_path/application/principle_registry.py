"""Use case: check the principle registry (EKS-58).

Application layer: sequences ports, holds no I/O itself. The loader and the
home resolver are injected (adapters/yaml_files.py supplies the real ones).
"""
from __future__ import annotations

from dataclasses import dataclass
from typing import Any, Callable

from ..domain.principles import HomeResolver, Registry, Violation, parse_registry, validate_registry


@dataclass(frozen=True)
class RegistryCheck:
    violations: list[Violation]
    registry: Registry | None

    @property
    def valid(self) -> bool:
        return not self.violations


def check_registry(load: Callable[[], Any], home_exists: HomeResolver) -> RegistryCheck:
    raw = load()
    if not isinstance(raw, dict):
        return RegistryCheck([Violation("R-SHAPE", "registry file is not a mapping")], None)
    violations = validate_registry(raw, home_exists)
    registry = None if violations else parse_registry(raw, home_exists)
    return RegistryCheck(violations, registry)
