"""Repository-path globbing (pure).

Semantics (documented because fnmatch's differ: its `*` crosses `/`):
    **/   zero or more whole directories
    **    anything, including `/` (at the end of a pattern)
    *     anything except `/`
    ?     one character except `/`
Everything else is literal. Paths are repository-relative, `/`-separated.
"""
from __future__ import annotations

import re
from functools import lru_cache


def normalise(path: str) -> str:
    p = path.replace("\\", "/").strip()
    while p.startswith("./"):
        p = p[2:]
    return p


@lru_cache(maxsize=512)
def _compile(pattern: str) -> re.Pattern[str]:
    out, i, n = [], 0, len(pattern)
    while i < n:
        if pattern.startswith("**/", i):
            out.append("(?:.*/)?")
            i += 3
        elif pattern.startswith("**", i):
            out.append(".*")
            i += 2
        elif pattern[i] == "*":
            out.append("[^/]*")
            i += 1
        elif pattern[i] == "?":
            out.append("[^/]")
            i += 1
        else:
            out.append(re.escape(pattern[i]))
            i += 1
    return re.compile("".join(out) + r"\Z")


def glob_matches(pattern: str, path: str) -> bool:
    return _compile(pattern).match(normalise(path)) is not None
