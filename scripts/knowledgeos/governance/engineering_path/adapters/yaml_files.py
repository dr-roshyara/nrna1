"""File-system adapters: YAML loading and resolution of registry homes.

Infrastructure: I/O lives here so the domain stays pure.
"""
from __future__ import annotations

from pathlib import Path
from typing import Any

import yaml

from ..domain.principles import HomeResolver


def load_yaml(path: Path) -> Any:
    with Path(path).open(encoding="utf-8") as fh:
        return yaml.safe_load(fh)


def filesystem_home_resolver(repo_root: Path) -> HomeResolver:
    """A home is `relative/path` or `relative/path#anchor`. It resolves when
    the path exists (file or directory) under the repository root. The anchor
    is human navigation only and is not checked (Markdown anchors are not
    stable identifiers in this repository)."""
    root = Path(repo_root).resolve()

    def exists(home: str) -> bool:
        rel = home.split("#", 1)[0].strip()
        if not rel or rel.startswith("/") or ".." in Path(rel).parts:
            return False
        return (root / rel).exists()

    return exists
