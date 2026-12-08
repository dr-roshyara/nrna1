"""File adapters for the Engineering Briefing (EKS-82, S3.1).

Infrastructure: reads the bounded-context schema and knowledge-package files,
so the domain stays pure. A package file is either YAML (.yaml/.yml) or a
Markdown document holding exactly ONE fenced ```yaml block (the form of the
S2 pilot). Anything unreadable or ambiguous raises SourceError, which the
application turns into a refusal: never a silent partial read.

Which files to read is the caller's choice (a product supplies its own
schema and packages); nothing here names a product or a default location.
"""
from __future__ import annotations

import re
from pathlib import Path
from typing import Any, Callable, Iterable, Optional

import yaml

from ..domain.briefing import SourceError

_YAML_BLOCK = re.compile(r"^```yaml\n(.*?)^```", flags=re.S | re.M)


def read_package_file(path: Path) -> Any:
    """A package file from the WORKING TREE. The briefing command no longer uses this
    (EKS-118 G-3 slice 1: it reads through `snapshot_package_loader`); kept for callers
    that load a file directly."""
    p = Path(path)
    try:
        raw = p.read_bytes()
    except OSError as exc:
        raise SourceError(f"cannot read package file {p}: {exc.strerror or exc}") from exc
    return parse_package_bytes(raw, str(p))


def parse_package_bytes(raw: bytes, name: str) -> Any:
    """Parse a package's content; `name` gives the format (by suffix) and the messages."""
    p = Path(name)
    try:
        text = raw.decode("utf-8")
    except UnicodeDecodeError as exc:  # a ValueError, not an OSError (EKS-88, RV-3)
        raise SourceError(f"{p}: not valid UTF-8 text ({exc.reason} at byte {exc.start})") from exc
    if p.suffix == ".md":
        blocks = _YAML_BLOCK.findall(text)
        if len(blocks) != 1:
            raise SourceError(f"{p}: expected exactly one ```yaml block, found {len(blocks)}")
        text = blocks[0]
    elif p.suffix not in (".yaml", ".yml"):
        raise SourceError(f"{p}: unsupported package format (use .yaml, .yml or .md)")
    try:
        data = yaml.safe_load(text)
    except yaml.YAMLError as exc:
        raise SourceError(f"{p}: invalid YAML: {exc}") from exc
    except ValueError as exc:  # EKS-91, HF-2: e.g. an invalid timestamp (2026-13-45) raised by the constructor
        raise SourceError(f"{p}: invalid YAML value: {exc}") from exc
    _reject_lone_surrogates(data, str(p))
    return data


def _has_lone_surrogate(value: Any) -> bool:
    if isinstance(value, str):
        return any("\ud800" <= ch <= "\udfff" for ch in value)
    if isinstance(value, dict):
        return any(_has_lone_surrogate(k) or _has_lone_surrogate(v) for k, v in value.items())
    if isinstance(value, (list, tuple, set, frozenset)):
        return any(_has_lone_surrogate(v) for v in value)
    return False


def _reject_lone_surrogates(data: Any, source: str) -> None:
    """EKS-92, JF-1: a YAML escape such as "\\udcff" yields a lone surrogate, which is not
    text: it cannot be encoded as UTF-8 and would fail at the delivery or log boundary.
    It is a defect of the SOURCE, refused here like any other invalid YAML value."""
    if _has_lone_surrogate(data):
        raise SourceError(f"{source}: contains a lone surrogate (e.g. a \\udcff escape), which is not valid text")


def package_loader(paths: Iterable[Path]) -> Callable[[], list[Any]]:
    files = [Path(p) for p in paths]
    return lambda: [read_package_file(f) for f in files]


def context_map_loader(path: Path) -> Callable[[], Any]:
    schema = Path(path)

    def load() -> Any:
        try:
            with schema.open(encoding="utf-8") as fh:
                data = yaml.safe_load(fh)
        except (OSError, yaml.YAMLError, ValueError) as exc:  # RV-3 decoding (a ValueError); HF-2 invalid timestamps
            raise SourceError(f"cannot read context schema {schema}: {exc}") from exc
        _reject_lone_surrogates(data, f"context schema {schema}")
        return data

    return load


# --- pinned sources (EKS-118 G-3 slice 1; EKS-ADR-G3-01 §4.3) -----------------------------

NOT_PINNED = "not at the resolution commit"


def _pinned_bytes(read: Callable[[str], Optional[bytes]], path: Optional[str], shown: str,
                  commit: str, what: str) -> bytes:
    """`path` is repository-relative, or None when the source lies outside the repository
    (it cannot be pinned). `shown` is how the source is named in the refusal message."""
    raw = read(path) if path is not None else None
    if raw is None:
        raise SourceError(f"{what} {shown} is {NOT_PINNED} {commit[:12]}"
                          + ("" if path is not None else " (outside the repository)"))
    return raw


def snapshot_package_loader(read: Callable[[str], Optional[bytes]], commit: str,
                            paths: Iterable[tuple[Optional[str], str]]) -> Callable[[], list[Any]]:
    """Packages read from Git objects at the resolution commit, never from the working tree.
    Each entry is (repository-relative path or None, name shown in messages)."""
    items = list(paths)
    return lambda: [parse_package_bytes(_pinned_bytes(read, rel, shown, commit, "package file"), rel or shown)
                    for rel, shown in items]


def snapshot_context_map_loader(read: Callable[[str], Optional[bytes]], commit: str,
                                path: Optional[str], shown: str) -> Callable[[], Any]:
    def load() -> Any:
        raw = _pinned_bytes(read, path, shown, commit, "context schema")
        try:
            data = yaml.safe_load(raw.decode("utf-8"))
        except (yaml.YAMLError, ValueError) as exc:  # RV-3 decoding (a ValueError); HF-2 invalid timestamps
            raise SourceError(f"cannot read context schema {shown}: {exc}") from exc
        _reject_lone_surrogates(data, f"context schema {shown}")
        return data

    return load
