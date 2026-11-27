"""`principles` commands.

EKS-58 originally; rewritten in EKS-71 (boundary correction): EKS ships no
registry, so tests build a synthetic one inside a temporary repository.
"""
from __future__ import annotations

import subprocess
import sys
from pathlib import Path

import pytest
import yaml

from knowledgeos.governance.engineering_path.adapters.cli import main
from knowledgeos.governance.engineering_path.domain.principles import EXPECTED_COUNT, NONE_DEFINITION

LAUNCHER = Path(__file__).resolve().parents[1] / "eks_path.py"


def _registry() -> dict:
    rows = []
    for i in range(1, EXPECTED_COUNT + 1):
        if i <= 3:
            rows.append({"id": i, "title": f"L{i}", "primary": "NONE", "secondary": [],
                         "home": "guide.md", "coverage": "none", "rationale": "personal practice"})
        elif i <= 10:
            rows.append({"id": i, "title": f"L{i}", "primary": "GATE", "secondary": [],
                         "home": "backlog.md", "coverage": "planned", "rationale": "planned control"})
        else:
            rows.append({"id": i, "title": f"L{i}", "primary": "GATE", "secondary": [],
                         "home": "guide.md#step", "coverage": "covered", "rationale": "exists"})
    return {
        "class_definitions": {"INV": "i", "GATE": "g", "HEUR": "h", "REV": "r", "NONE": NONE_DEFINITION},
        "review_dimensions": {"Simplicity": "?"},
        "principles": rows,
    }


@pytest.fixture
def repo(tmp_path):
    (tmp_path / "guide.md").write_text("# step\n")
    (tmp_path / "backlog.md").write_text("x")
    reg = tmp_path / "principles.yaml"
    reg.write_text(yaml.safe_dump(_registry()))
    return tmp_path, reg


def run(capsys, *argv):
    rc = main(list(argv))
    return rc, capsys.readouterr().out


def test_no_bundled_registry_is_a_usage_error(capsys):
    rc, out = run(capsys, "principles", "validate")
    assert rc == 2 and "no registry supplied" in out


def test_validate_says_structurally_valid_only(capsys, repo):
    root, reg = repo
    rc, out = run(capsys, "principles", "validate", "--registry", str(reg), "--repo-root", str(root))
    assert rc == 0
    assert "STRUCTURALLY VALID" in out
    assert "registry VALID" not in out
    assert "not show that any principle is implemented, adopted or enforced" in out


def test_validate_reports_violations_and_exits_one(capsys, repo, tmp_path):
    root, _ = repo
    bad = tmp_path / "bad.yaml"
    bad.write_text(yaml.safe_dump({"class_definitions": {}, "review_dimensions": {}, "principles": []}))
    rc, out = run(capsys, "principles", "validate", "--registry", str(bad), "--repo-root", str(root))
    assert rc == 1 and "INVALID" in out and "R-COUNT" in out


def test_summary_says_home_exists_not_covered(capsys, repo):
    root, reg = repo
    rc, out = run(capsys, "principles", "summary", "--registry", str(reg), "--repo-root", str(root))
    assert rc == 0
    assert "GATE 94" in out and "NONE 3" in out
    assert "home exists 87" in out and "planned 7" in out
    assert "covered" not in out
    assert "does not mean the principle is implemented, adopted or enforced" in out
    assert "PROPOSED or DRAFT" in out


def test_homes_resolve_against_repo_root(capsys, repo, tmp_path):
    root, reg = repo
    elsewhere = tmp_path / "empty"
    elsewhere.mkdir()
    rc, out = run(capsys, "principles", "validate", "--registry", str(reg), "--repo-root", str(elsewhere))
    assert rc == 1 and "R-HOME-UNRESOLVED" in out


def test_unknown_command_exits_two(capsys):
    assert run(capsys, "nonsense")[0] == 2


def test_launcher_runs_from_any_directory(repo, tmp_path):
    root, reg = repo
    proc = subprocess.run(
        [sys.executable, str(LAUNCHER), "principles", "validate", "--registry", str(reg), "--repo-root", str(root)],
        cwd=tmp_path, capture_output=True, text=True,
    )
    assert proc.returncode == 0, proc.stderr
    assert "STRUCTURALLY VALID" in proc.stdout
