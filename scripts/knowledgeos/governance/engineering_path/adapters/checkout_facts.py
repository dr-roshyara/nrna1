"""K-2 fix-effect check (EKS-122): read-only facts about the checkouts of one repository.

CLAIM BOUNDARY (do not weaken):
- READ ONLY. Every git call runs with GIT_OPTIONAL_LOCKS=0 and none of them writes
  (no status, no -w, no config change); files are only read.
- A checkout's identity is read from ITS OWN git directory (`git rev-parse --git-path`),
  never from the shared common directory: a linked worktree never inherits main's identity.
- The identity file is provisioned by a separate, authorised act; nothing here creates it.

S3 RED: stubs.
"""
from __future__ import annotations

from pathlib import Path
from typing import Iterable

IDENTITY_FILE = "eks-checkout-id"


def list_worktrees(repo: Path) -> list:
    return []  # S3 RED stub


def observe_checkouts(repo: Path) -> list:
    return []  # S3 RED stub


def content_facts(worktree: Path, paths: Iterable[str]) -> dict:
    return {}  # S3 RED stub


def fingerprint(worktree: Path) -> dict:
    return {}  # S3 RED stub
