"""Git adapter: the briefing's pinned source snapshot (EKS-118 G-3 slice 1).

Governing: EKS-ADR-G3-01 §4.3 items 1-3, §4.11 (docs/eks/evaluation/
20261209-0023-eks-118-g3-adr-eks-adr-g3-01-accepted.md).

CONTRACT
- `resolve_snapshot(repo_root)` resolves HEAD ONCE, before any source is read, to a
  full commit id: the RESOLUTION COMMIT. The branch name, or `detached`, is metadata.
- `Snapshot.read(path)` returns the bytes of a repository-relative path AT THAT
  COMMIT, or None when the path is not there. The working tree is never read as content.
- `Snapshot.change(path)` compares the working tree with the commit for a cited
  input: None (clean), "modified", "deleted" or "untracked". It is REPORTED, never used.
- No resolution commit (git not runnable, root outside a work tree, unborn or
  unreadable HEAD) raises SnapshotUnavailable: a boundary error, never a briefing.

GIT HYGIENE. Every call runs without inherited GIT_* variables (GIT_DIR, GIT_INDEX_FILE …
would redirect it), with GIT_OPTIONAL_LOCKS=0 and with object replacement disabled
(GIT_NO_REPLACE_OBJECTS=1): a commit id fixes its content only if `git replace` cannot
alter what git returns. Read-only: nothing here writes to the repository.

IDENTITY FACTS (slice 2): blob ids at a commit, working-tree blob ids (`hash-object`, never
`-w`), the history fingerprint (metadata, NOT a repository identity), shallow and grafts
flags, the Git version, and resolving a cited commit id. Still read-only.
"""
from __future__ import annotations

import os
import re
import subprocess
from dataclasses import dataclass, field
from pathlib import Path
from typing import Callable, Optional

Runner = Callable[..., subprocess.CompletedProcess]


class SnapshotUnavailable(RuntimeError):
    """No resolution commit can be established: a boundary error (exit 2)."""


def git_env() -> dict[str, str]:
    env = {k: v for k, v in os.environ.items() if not k.startswith("GIT_")}
    env.update({"GIT_OPTIONAL_LOCKS": "0", "GIT_NO_REPLACE_OBJECTS": "1", "LC_ALL": "C"})
    return env


@dataclass
class Snapshot:
    repo_root: Path
    commit: str
    head_state: str                # "branch" or "detached"
    head_branch: Optional[str]
    _run: Runner = field(repr=False, default=subprocess.run)
    _blobs: dict = field(default_factory=dict, repr=False)

    def _git(self, *args: str) -> subprocess.CompletedProcess:
        return _call(self._run, self.repo_root, *args)

    def read(self, path: str) -> Optional[bytes]:
        """`path` is relative to `repo_root` (the `./` form keeps it so when the root is a subdirectory)."""
        if path not in self._blobs:
            ok = bool(path) and not path.startswith("-") and "\0" not in path
            out = self._git("cat-file", "blob", f"{self.commit}:./{path}") if ok else None
            self._blobs[path] = out.stdout if out is not None and out.returncode == 0 else None
        return self._blobs[path]

    def change(self, path: str) -> Optional[str]:
        committed = self.read(path)
        file = self.repo_root / path
        if not file.is_file():
            return "deleted" if committed is not None else None
        if committed is None:
            return "untracked"
        try:
            return None if file.read_bytes() == committed else "modified"
        except OSError:
            return "modified"

    # --- identity facts (EKS-118 G-3 slice 2; EKS-ADR-G3-01 §4.3 items 4-6, §4.10) -----------

    def blob(self, path: str, commit: Optional[str] = None) -> Optional[str]:
        """The blob id of `path` (relative to repo_root) at `commit` (default: the resolution
        commit), or None when it is not there."""
        if not path or path.startswith("-") or "\0" in path:
            return None
        out = self._git("rev-parse", "--verify", "--quiet", f"{commit or self.commit}:./{path}")
        if out.returncode != 0:
            return None
        return out.stdout.decode("ascii", "replace").strip() or None

    def working_blobs(self, files: list[Path]) -> list[Optional[str]]:
        """Blob ids the working-tree files WOULD have (`git hash-object`, never `-w`)."""
        present = [f for f in files if f.is_file()]
        ids: dict[Path, str] = {}
        if present:
            out = self._git("hash-object", "--", *[str(f) for f in present])
            if out.returncode == 0:
                ids = dict(zip(present, out.stdout.decode("ascii", "replace").split()))
        return [ids.get(f) for f in files]

    def resolve_commit(self, cited: str) -> Optional[str]:
        """A cited hexadecimal commit id -> its full id, or None (same rule as the verbatim check)."""
        if not re.fullmatch(r"[0-9a-fA-F]{4,64}", cited):
            return None
        out = self._git("rev-parse", "--verify", "--quiet", "--end-of-options", f"{cited}^{{commit}}")
        full = out.stdout.decode("ascii", "replace").strip() if out.returncode == 0 else ""
        return full if full and full.lower().startswith(cited.lower()) else None

    def history_fingerprint(self) -> list[str]:
        out = self._git("rev-list", "--max-parents=0", self.commit)
        return sorted(out.stdout.decode("ascii", "replace").split()) if out.returncode == 0 else []

    def shallow(self) -> bool:
        out = self._git("rev-parse", "--is-shallow-repository")
        return out.returncode != 0 or out.stdout.strip() != b"false"

    def grafts_present(self) -> bool:
        out = self._git("rev-parse", "--path-format=absolute", "--git-path", "info/grafts")
        return out.returncode == 0 and Path(out.stdout.decode("utf-8", "surrogateescape").strip()).exists()

    def git_version(self) -> str:
        out = self._git("--version")
        return out.stdout.decode("utf-8", "replace").strip() if out.returncode == 0 else ""


def _call(run: Runner, root: Path, *args: str) -> subprocess.CompletedProcess:
    try:
        return run(["git", "-C", str(root), *args], capture_output=True, timeout=30, env=git_env())
    except (OSError, subprocess.SubprocessError) as exc:
        raise SnapshotUnavailable(f"git could not be run to resolve the resolution commit: {exc}") from exc


def resolve_snapshot(repo_root: Path, run: Runner = subprocess.run) -> Snapshot:
    root = Path(repo_root)
    inside = _call(run, root, "rev-parse", "--is-inside-work-tree")
    if inside.returncode != 0 or inside.stdout.strip() != b"true":
        raise SnapshotUnavailable(f"{root} is not inside a git work tree; no resolution commit")
    head = _call(run, root, "rev-parse", "--verify", "--quiet", "HEAD^{commit}")
    commit = head.stdout.decode("ascii", "replace").strip() if head.returncode == 0 else ""
    if not commit:
        raise SnapshotUnavailable("HEAD does not resolve to a commit (unborn or unreadable); no resolution commit")
    branch = _call(run, root, "symbolic-ref", "-q", "--short", "HEAD")
    name = branch.stdout.decode("utf-8", "replace").strip() if branch.returncode == 0 else ""
    return Snapshot(root, commit, "branch" if name else "detached", name or None, run)
