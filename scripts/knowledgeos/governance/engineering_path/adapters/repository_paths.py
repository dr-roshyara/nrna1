"""Repository path boundary for the `classify` command (EKS-75).

The domain function `classify()` expects repository-relative, normalised paths
(it is pure and never touches the filesystem). Producing them is this adapter's
job, so that the same file gets the same tier however its path is written, and
a path outside the repository is refused instead of falling to the default
tier (which would fail OPEN, i.e. understate risk).

Contract of `to_repository_relative(raw, repo_root)`:
- relative input  -> lexically normalised (`a/../b` -> `b`, `./`, `\\`);
                     refused if it then leaves the repository (`..`).
- absolute input  -> compared with the root after resolving both (realpath),
                     so an alias of the repository (a symlinked or second
                     mount path) is inside; refused if outside.
- existence is never required: a deleted file in a diff is still classified.
"""
from __future__ import annotations

import os
import posixpath
from pathlib import Path


class PathRefused(ValueError):
    """The path does not name a file inside the repository root."""


def to_repository_relative(raw: str, repo_root: Path) -> str:
    text = raw.replace("\\", "/").strip()
    if not text:
        raise PathRefused("empty path")

    if os.path.isabs(text):
        # Outside the root, relpath starts with "..", which the check below refuses.
        root = os.path.realpath(repo_root)
        relative = os.path.relpath(os.path.realpath(text), root).replace(os.sep, "/")
    else:
        relative = posixpath.normpath(text)

    if relative in (".", "..") or relative.startswith("../"):
        raise PathRefused("outside the repository root" if relative != "." else "names the repository root, not a file")
    return relative
