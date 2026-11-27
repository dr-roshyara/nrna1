"""Executable architecture for the engineering-path package (hexagonal rule).

domain/      pure: stdlib value types only; no I/O, no YAML, no subprocess.
application/ may import domain only (plus stdlib typing helpers).
adapters/    may import anything.
Verified by parsing imports, so it holds for files added later too.
"""
from __future__ import annotations

import ast
from pathlib import Path

import pytest

PKG = Path(__file__).resolve().parents[1]

DOMAIN_ALLOWED = {"__future__", "collections", "dataclasses", "enum", "functools", "typing", "re", "pathlib"}
APPLICATION_ALLOWED = DOMAIN_ALLOWED | {"json"}
FORBIDDEN_CALLS = {"open"}


def _imports(path: Path) -> list[tuple[str, int]]:
    tree = ast.parse(path.read_text(encoding="utf-8"))
    found = []
    for node in ast.walk(tree):
        if isinstance(node, ast.Import):
            found += [(a.name.split(".")[0], 0) for a in node.names]
        elif isinstance(node, ast.ImportFrom):
            found.append(((node.module or "").split(".")[0], node.level))
    return found


def _calls(path: Path) -> set[str]:
    tree = ast.parse(path.read_text(encoding="utf-8"))
    return {n.func.id for n in ast.walk(tree) if isinstance(n, ast.Call) and isinstance(n.func, ast.Name)}


def _files(layer: str) -> list[Path]:
    return sorted(p for p in (PKG / layer).glob("*.py") if p.name != "__init__.py")


@pytest.mark.parametrize("path", _files("domain"), ids=lambda p: p.name)
def test_domain_is_pure(path):
    for module, level in _imports(path):
        if level == 1:  # sibling domain module
            continue
        assert level == 0 and module in DOMAIN_ALLOWED, f"{path.name} imports {module!r} (level {level})"
    assert not (_calls(path) & FORBIDDEN_CALLS), f"{path.name} performs I/O"


@pytest.mark.parametrize("path", _files("application"), ids=lambda p: p.name)
def test_application_depends_only_on_domain(path):
    tree = ast.parse(path.read_text(encoding="utf-8"))
    for node in ast.walk(tree):
        if isinstance(node, ast.ImportFrom) and node.level:
            assert node.level == 2 and (node.module or "").startswith("domain"), (
                f"{path.name} imports ..{node.module} (application may import domain only)")
        elif isinstance(node, (ast.Import, ast.ImportFrom)):
            mod = (node.names[0].name if isinstance(node, ast.Import) else node.module or "").split(".")[0]
            assert mod in APPLICATION_ALLOWED, f"{path.name} imports {mod!r}"
    assert not (_calls(path) & FORBIDDEN_CALLS), f"{path.name} performs I/O"
