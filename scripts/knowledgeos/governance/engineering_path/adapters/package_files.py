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
from typing import Any, Callable, Iterable

import yaml

from ..domain.briefing import SourceError

_YAML_BLOCK = re.compile(r"^```yaml\n(.*?)^```", flags=re.S | re.M)


def read_package_file(path: Path) -> Any:
    p = Path(path)
    try:
        text = p.read_text(encoding="utf-8")
    except UnicodeDecodeError as exc:  # a ValueError, not an OSError (EKS-88, RV-3)
        raise SourceError(f"{p}: not valid UTF-8 text ({exc.reason} at byte {exc.start})") from exc
    except OSError as exc:
        raise SourceError(f"cannot read package file {p}: {exc.strerror or exc}") from exc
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
