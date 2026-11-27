"""EKS-59: `classify` command. RED first."""
from __future__ import annotations

import json
from pathlib import Path

from knowledgeos.governance.engineering_path.adapters.cli import main

REPO_ROOT = Path(__file__).resolve().parents[5]


def test_classify_prints_tier_and_reasons(capsys):
    rc = main(["classify", "docs/a.md", "app/Models/Vote.php"], repo_root=REPO_ROOT)
    out = capsys.readouterr().out
    assert rc == 0
    assert "Risk tier: R3" in out
    assert "change contract REQUIRED" in out
    assert "app/Models/Vote.php" in out and "vote anonymity" in out


def test_classify_r1_says_contract_not_required(capsys):
    main(["classify", "app/Http/Controllers/X.php"], repo_root=REPO_ROOT)
    out = capsys.readouterr().out
    assert "Risk tier: R1" in out and "not required" in out


def test_classify_json_output(capsys):
    main(["classify", "--json", "routes/web.php"], repo_root=REPO_ROOT)
    data = json.loads(capsys.readouterr().out)
    assert data["tier"] == "R2"
    assert data["requires_contract"] is True
    assert data["paths"][0] == {
        "path": "routes/web.php", "tier": "R2",
        "reason": "routes, configuration and dependency manifests", "pattern": "routes/**",
    }


def test_classify_with_invalid_rules_file_exits_one(tmp_path, capsys):
    bad = tmp_path / "r.yaml"
    bad.write_text("default_tier: R9\nrules: []\n")
    assert main(["classify", "--rules", str(bad), "x"], repo_root=REPO_ROOT) == 1
