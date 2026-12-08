"""Test double for the briefing's source snapshot (EKS-118 G-3 slice 1).

The command tests written before slice 1 build their schema and packages as plain files
in a temporary directory. This double serves those files as if they were committed at a
fixed commit, so those tests keep testing what they test (request, refusals, output,
observation). Pinning itself, against real git, is tested in test_pinned_sources.py.
"""
from __future__ import annotations

from pathlib import Path
from typing import Optional


class WorkingTreeSnapshot:
    def __init__(self, root: Path, commit: str, head_state: str = "branch", head_branch: Optional[str] = "main"):
        self.repo_root = Path(root)
        self.commit = commit
        self.head_state = head_state
        self.head_branch = head_branch

    def read(self, path: str) -> Optional[bytes]:
        f = self.repo_root / path
        return f.read_bytes() if f.is_file() else None

    def change(self, path: str) -> Optional[str]:
        return None
