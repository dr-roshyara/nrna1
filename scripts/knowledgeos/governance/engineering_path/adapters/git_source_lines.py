"""Git adapter for the SourceLines port (EKS-110): one line of a file at a commit.

Read-only: `git -C <repo> cat-file blob <commit>:<file>`. Nothing is written and no
working-tree state is consulted: a quote is checked against the commit it cites.

    returns the line's text          the file exists at the commit and has that line
    returns None                     no such commit, file or line; a commit that is not a
                                     hexadecimal object id (so it can never be read as a git
                                     option or a moving ref); content that is not UTF-8
    raises VerificationUnavailable   git itself cannot run (missing, times out)

Infrastructure only: the domain and application never see subprocess or git.
"""
from __future__ import annotations

import re
import subprocess
from pathlib import Path
from typing import Callable

from ..domain.briefing import SourceLines, VerificationUnavailable

_HEX_ID = re.compile(r"[0-9a-fA-F]{4,64}")


def git_source_lines(repo_root: Path, run: Callable[..., subprocess.CompletedProcess] = subprocess.run
                     ) -> SourceLines:
    root = str(repo_root)
    cache: dict[tuple[str, str], list[str] | None] = {}

    def lines_of(file: str, commit: str) -> list[str] | None:
        key = (file, commit)
        if key not in cache:
            try:
                out = run(["git", "-C", root, "cat-file", "blob", f"{commit}:{file}"],
                          capture_output=True, timeout=30)
            except (OSError, subprocess.SubprocessError) as exc:
                raise VerificationUnavailable(f"git could not be run to verify extracts: {exc}") from exc
            if out.returncode != 0:
                cache[key] = None
            else:
                try:
                    cache[key] = [ln.removesuffix("\r") for ln in out.stdout.decode("utf-8").split("\n")]
                except UnicodeDecodeError:
                    cache[key] = None
        return cache[key]

    def line(file: str, commit: str, number: int) -> str | None:
        if not _HEX_ID.fullmatch(commit) or not file or file.startswith("-"):
            return None
        content = lines_of(file, commit)
        if content is None or not 1 <= number <= len(content):
            return None
        return content[number - 1]

    return line
