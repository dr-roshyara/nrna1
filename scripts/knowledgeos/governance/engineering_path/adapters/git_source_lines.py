"""Git adapter for the SourceLines port (EKS-110): one line of a file at a commit.

Read-only. Nothing is written and no working-tree content is consulted: a quote is
checked against the commit it cites.

COMMIT IDENTITY (correction round 1, F-3). A cited id must be hexadecimal (4–64), and
`git rev-parse --verify --quiet --end-of-options <id>^{commit}` must resolve it to a
COMMIT whose full id STARTS WITH the cited id (case-insensitive). This refuses:
  - a branch or tag NAME that happens to look hexadecimal (it resolves elsewhere);
  - an annotated tag's id (it peels to a commit with another id);
  - a tree or blob id (not a commit);
  - an ambiguous short id (git does not resolve it).
Lines are then read from the resolved full id: `git cat-file blob <full>:<file>`.

    returns the line's text          the commit exists and the file has that line
    returns None                     no such commit (as defined above), file or line;
                                     a file path that is empty, starts with '-' or
                                     contains NUL (F-1); content that is not UTF-8
    raises VerificationUnavailable   git cannot run, or the repository root is not
                                     inside a git work tree (F-4; checked once, first)

LINES (F-4). A file's final newline ends its last line; it does not start an empty
one. CRLF line ends are read as LF. An empty file has no lines.

LIMIT. Once the commit has resolved, a failing `cat-file` is read as "the file is not
at that commit". A corrupt object store would also end there (SOURCE_UNAVAILABLE),
and cannot be told apart reliably.

Infrastructure only: the domain and application never see subprocess or git.
"""
from __future__ import annotations

import re
import subprocess
from pathlib import Path
from typing import Callable

from ..domain.briefing import SourceLines, VerificationUnavailable
from .git_snapshot import git_env

_HEX_ID = re.compile(r"[0-9a-fA-F]{4,64}")


def git_source_lines(repo_root: Path, run: Callable[..., subprocess.CompletedProcess] = subprocess.run
                     ) -> SourceLines:
    root = str(repo_root)
    state: dict[str, bool] = {}
    commits: dict[str, str | None] = {}
    files: dict[tuple[str, str], list[str] | None] = {}

    def git(*args: str) -> subprocess.CompletedProcess:
        try:
            # EKS-118 G-3 slice 1 (EKS-ADR-G3-01 §4.3 item 3): no inherited GIT_*, replacement off
            return run(["git", "-C", root, *args], capture_output=True, timeout=30, env=git_env())
        except (OSError, subprocess.SubprocessError) as exc:
            raise VerificationUnavailable(f"git could not be run to verify extracts: {exc}") from exc

    def ensure_work_tree() -> None:
        if "ok" not in state:
            out = git("rev-parse", "--is-inside-work-tree")
            state["ok"] = out.returncode == 0 and out.stdout.strip() == b"true"
        if not state["ok"]:
            raise VerificationUnavailable(f"{root} is not inside a git work tree; extracts cannot be verified")

    def resolve(commit: str) -> str | None:
        if commit not in commits:
            out = git("rev-parse", "--verify", "--quiet", "--end-of-options", f"{commit}^{{commit}}")
            full = out.stdout.decode("ascii", errors="replace").strip() if out.returncode == 0 else ""
            commits[commit] = full if full.lower().startswith(commit.lower()) and full else None
        return commits[commit]

    def lines_of(file: str, full: str) -> list[str] | None:
        key = (file, full)
        if key not in files:
            out = git("cat-file", "blob", f"{full}:{file}")
            content: list[str] | None = None
            if out.returncode == 0:
                try:
                    text = out.stdout.decode("utf-8")
                except UnicodeDecodeError:
                    text = None
                if text is not None:   # "" has no lines; a final "\n" ends the last line
                    content = [] if text == "" else [
                        ln.removesuffix("\r") for ln in text.removesuffix("\n").split("\n")]
            files[key] = content
        return files[key]

    def line(file: str, commit: str, number: int) -> str | None:
        ensure_work_tree()
        if not _HEX_ID.fullmatch(commit) or not file or file.startswith("-") or "\0" in file:
            return None
        full = resolve(commit)
        if full is None:
            return None
        content = lines_of(file, full)
        if content is None or not 1 <= number <= len(content):
            return None
        return content[number - 1]

    return line
