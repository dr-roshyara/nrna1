#!/usr/bin/env python3
"""Launcher for the EKS engineering-path CLI. Works from any directory:

    python3 scripts/knowledgeos/governance/engineering_path/eks_path.py <command> ...
"""
from __future__ import annotations

import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parents[3]))  # .../scripts

from knowledgeos.governance.engineering_path.adapters.cli import main  # noqa: E402

if __name__ == "__main__":
    sys.exit(main(sys.argv[1:]))
