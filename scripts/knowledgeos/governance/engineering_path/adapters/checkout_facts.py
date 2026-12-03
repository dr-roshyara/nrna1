"""K-2 fix-effect check (EKS-122): read-only facts about the checkouts of one repository.

CLAIM BOUNDARY (do not weaken):
- READ ONLY. Every git call runs with GIT_OPTIONAL_LOCKS=0 and none of them writes
  (no status, no diff, no hash-object -w, no config change); files are only read.
- A checkout's identity is read from ITS OWN git directory (`git rev-parse --git-path`),
  never from the shared common directory: a linked worktree never inherits main's identity.
  (For the main checkout its own git directory IS the common directory: by git's design.)
- The identity file is provisioned by a separate, authorised act; nothing here creates it.
"""
from __future__ import annotations

import hashlib
import os
import subprocess
from pathlib import Path
from typing import Iterable, Optional

from ..application.fix_effect import parse_identity_record
from ..domain.fix_effect import ObservedCheckout

IDENTITY_FILE = "eks-checkout-id"


def _git_env() -> dict:
    """A copy of the caller's environment WITHOUT any inherited GIT_* variable (review F5):
    GIT_DIR, GIT_WORK_TREE, GIT_INDEX_FILE, GIT_COMMON_DIR … (set, e.g., inside git hooks) would
    redirect every command to another repository or index. The caller's os.environ is untouched."""
    env = {k: v for k, v in os.environ.items() if not k.startswith("GIT_")}
    env.update({"GIT_OPTIONAL_LOCKS": "0", "LC_ALL": "C"})
    return env


def _git(cwd: Path, *args: str, check: bool = True) -> subprocess.CompletedProcess:
    return subprocess.run(["git", "-C", str(cwd), *args], capture_output=True, env=_git_env(), check=check)


def _out(cwd: Path, *args: str) -> Optional[str]:
    proc = _git(cwd, *args, check=False)
    return proc.stdout.decode("utf-8", "surrogateescape").strip() if proc.returncode == 0 else None


def _abs_git_path(worktree: Path, *args: str) -> str:
    return _git(worktree, "rev-parse", "--path-format=absolute", *args).stdout.decode().strip()


def list_worktrees(repo: Path) -> list:
    """`git worktree list --porcelain -z`, as plain records (paths resolved)."""
    raw = _git(repo, "worktree", "list", "--porcelain", "-z").stdout.decode("utf-8", "surrogateescape")
    records, current = [], None
    for field in raw.split("\0"):
        if field == "":
            if current is not None:
                records.append(current)
            current = None
            continue
        key, _, value = field.partition(" ")
        if key == "worktree":
            current = {"path": str(Path(value).resolve()), "head": None, "branch": None,
                       "detached": False, "prunable": False, "locked": False}
        elif current is not None:
            if key == "HEAD":
                current["head"] = value
            elif key == "branch":
                current["branch"] = value
            elif key in ("detached", "prunable", "locked"):
                current[key] = True
    if current is not None:
        records.append(current)
    return records


def _read_identity(worktree: Path) -> tuple:
    try:
        text = Path(_abs_git_path(worktree, "--git-path", IDENTITY_FILE)).read_text(encoding="utf-8")
    except FileNotFoundError:
        return None, "missing"
    except (OSError, UnicodeDecodeError):
        return None, "unreadable"
    record = parse_identity_record(text)
    return (record, None) if record is not None else (None, "malformed")


def observe_checkouts(repo: Path) -> list:
    """Every worktree of the repository `repo` belongs to, with its identity as read."""
    observed = []
    for w in list_worktrees(repo):
        path = Path(w["path"])
        if w["prunable"] or not path.is_dir():
            observed.append(ObservedCheckout(w["path"], None, w["branch"], w["head"], True, None, "missing"))
            continue
        try:
            git_dir = str(Path(_abs_git_path(path, "--git-dir")).resolve())
            record, problem = _read_identity(path)
        except (subprocess.CalledProcessError, OSError):
            # Review F1: one damaged checkout (e.g. a broken .git pointer) must not abort the scan.
            # It is reported as UNINSPECTABLE, distinct from an inspected checkout with no identity.
            git_dir, record, problem = None, None, "uninspectable"
        observed.append(ObservedCheckout(w["path"], git_dir, w["branch"], w["head"], False, record, problem))
    return observed


def content_facts(worktree: Path, paths: Iterable[str]) -> dict:
    """path -> (working blob id, committed blob id); None where there is no such content.

    The working blob is computed as git would store it (`hash-object --path`, filters
    applied) WITHOUT writing it (no -w).
    """
    facts = {}
    for p in paths:
        committed = _out(worktree, "rev-parse", "-q", "--verify", f"HEAD:{p}")
        f = worktree / p
        working = _out(worktree, "hash-object", f"--path={p}", "--", str(f)) if f.is_file() else None
        facts[p] = (working, committed)
    return facts


def _sha256(data: bytes) -> str:
    return hashlib.sha256(data).hexdigest()


def fingerprint(worktree: Path) -> dict:
    """Before/after evidence that a checkout was not changed: HEAD, branch, refs, the index
    bytes, the staged entries, and every tracked or non-ignored untracked file's bytes."""
    index = Path(_abs_git_path(worktree, "--git-path", "index"))
    files = _git(worktree, "ls-files", "-z", "-c", "-o", "--exclude-standard").stdout.split(b"\0")
    lines = []
    for name in sorted(set(n for n in files if n)):
        p = worktree / os.fsdecode(name)
        if p.is_symlink():
            digest = "link:" + _sha256(os.fsencode(os.readlink(p)))
        elif p.is_file():
            digest = _sha256(p.read_bytes())
        else:
            digest = "absent"
        lines.append(name + b"\0" + digest.encode())
    return {
        "head": _out(worktree, "rev-parse", "HEAD"),
        "branch": _out(worktree, "symbolic-ref", "-q", "HEAD"),
        "refs_sha256": _sha256(_git(worktree, "for-each-ref", "--format=%(refname) %(objectname)").stdout),
        "index_sha256": _sha256(index.read_bytes()) if index.is_file() else None,
        "stage_sha256": _sha256(_git(worktree, "ls-files", "-s", "-z").stdout),
        "files_sha256": _sha256(b"\n".join(lines)),
    }
