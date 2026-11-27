"""EKS-58: CLI for the principle registry. RED first."""
from __future__ import annotations

import subprocess
import sys
from pathlib import Path

import yaml

from knowledgeos.governance.engineering_path.adapters.cli import main

PKG = Path(__file__).resolve().parents[1]
REPO_ROOT = Path(__file__).resolve().parents[5]
LAUNCHER = PKG / "eks_path.py"


def test_validate_real_registry_exits_zero(capsys):
    assert main(["principles", "validate"], repo_root=REPO_ROOT) == 0
    assert "VALID" in capsys.readouterr().out


def test_validate_reports_violations_and_exits_one(tmp_path, capsys):
    bad = tmp_path / "p.yaml"
    bad.write_text(yaml.safe_dump({"class_definitions": {}, "review_dimensions": {}, "principles": []}))
    assert main(["principles", "validate", "--registry", str(bad)], repo_root=REPO_ROOT) == 1
    out = capsys.readouterr().out
    assert "INVALID" in out and "R-COUNT" in out


def test_summary_prints_totals_by_class_and_coverage(capsys):
    assert main(["principles", "summary"], repo_root=REPO_ROOT) == 0
    out = capsys.readouterr().out
    for token in ("INV 7", "GATE 31", "HEUR 20", "REV 27", "NONE 12", "covered", "planned"):
        assert token in out


def test_unknown_command_exits_two(capsys):
    assert main(["nonsense"], repo_root=REPO_ROOT) == 2


def test_launcher_runs_from_any_directory(tmp_path):
    proc = subprocess.run(
        [sys.executable, str(LAUNCHER), "principles", "validate"],
        cwd=tmp_path, capture_output=True, text=True,
    )
    assert proc.returncode == 0, proc.stderr
    assert "VALID" in proc.stdout
