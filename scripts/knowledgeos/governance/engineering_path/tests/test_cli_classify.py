"""`classify` and `rules check` commands.

EKS-59 originally; rewritten in EKS-71 (boundary correction): EKS ships no
product rules, so every test supplies its own synthetic rules file. No test
here may read a product's rules or depend on a product's source tree.
"""
from __future__ import annotations

import json

import pytest
import yaml

from knowledgeos.governance.engineering_path.adapters.cli import main

RULES = {
    "default_tier": "R1",
    "rules": [
        {"tier": "R0", "reason": "documentation", "patterns": ["docs/**"]},
        {"tier": "R2", "reason": "routes", "patterns": ["routes/**"]},
        {"tier": "R3", "reason": "payments core", "patterns": ["src/Payments/**"]},
    ],
}


@pytest.fixture
def rules_file(tmp_path):
    p = tmp_path / "rules.yaml"
    p.write_text(yaml.safe_dump(RULES))
    return p


def run(capsys, *argv):
    rc = main(list(argv))
    return rc, capsys.readouterr().out


class TestNoBundledProductRules:
    def test_classify_without_rules_is_a_usage_error(self, capsys):
        rc, out = run(capsys, "classify", "docs/a.md")
        assert rc == 2
        assert "no product rules supplied" in out


class TestTruthfulOutput:
    def test_r3_states_what_is_actually_required(self, capsys, rules_file):
        rc, out = run(capsys, "classify", "--rules", str(rules_file), "docs/a.md", "src/Payments/Pay.php")
        assert rc == 0
        # EKS-72: short guidance, substance kept (plan + human approval for R3); never claims a contract is required
        assert "Risk tier: R3 (plan required (EP-01); human approval required)" in out
        assert "contract" not in out
        assert "src/Payments/Pay.php" in out and "payments core" in out

    def test_r2_states_what_is_actually_required(self, capsys, rules_file):
        _, out = run(capsys, "classify", "--rules", str(rules_file), "routes/web.php")
        assert "Risk tier: R2 (plan required (EP-01))" in out
        assert "contract" not in out   # EKS-72: the repeated EKS-60 text was noise (pilots 1 and 2)

    def test_r1_points_to_ep01_light(self, capsys, rules_file):
        _, out = run(capsys, "classify", "--rules", str(rules_file), "src/Other.php")
        assert "Risk tier: R1 (EP-01-Light)" in out
        assert "contract" not in out

    def test_r0_is_routine(self, capsys, rules_file):
        _, out = run(capsys, "classify", "--rules", str(rules_file), "docs/a.md")
        assert "Risk tier: R0 (routine; no plan required)" in out

    def test_json_does_not_imply_the_contract_mechanism_exists(self, capsys, rules_file):
        _, out = run(capsys, "classify", "--rules", str(rules_file), "--json", "routes/web.php")
        data = json.loads(out)
        assert data["tier"] == "R2"
        assert data["requires_contract"] is True
        assert data["contract_mechanism_available"] is False
        assert data["paths"][0] == {
            "path": "routes/web.php", "tier": "R2", "reason": "routes", "pattern": "routes/**",
        }

    def test_invalid_rules_file_exits_one(self, capsys, tmp_path):
        bad = tmp_path / "r.yaml"
        bad.write_text("default_tier: R9\nrules: []\n")
        rc, _ = run(capsys, "classify", "--rules", str(bad), "x")
        assert rc == 1


class TestRulesCheck:
    """A product checks its own rules and calibration evidence."""

    def _repo(self, tmp_path, calibration):
        (tmp_path / "docs").mkdir()
        (tmp_path / "docs" / "a.md").write_text("x")
        (tmp_path / "src" / "Payments").mkdir(parents=True)
        (tmp_path / "src" / "Payments" / "Pay.php").write_text("x")
        rules = dict(RULES, calibration=calibration)
        p = tmp_path / "rules.yaml"
        p.write_text(yaml.safe_dump(rules))
        return p

    def test_passing_calibration(self, capsys, tmp_path):
        p = self._repo(tmp_path, [
            {"path": "docs/a.md", "tier": "R0"},
            {"path": "src/Payments/Pay.php", "min_tier": "R2"},
        ])
        rc, out = run(capsys, "rules", "check", "--rules", str(p), "--repo-root", str(tmp_path))
        assert rc == 0
        assert "Rules STRUCTURALLY VALID" in out and "calibration: 2/2 as expected" in out

    def test_failing_calibration_exits_one_and_names_the_path(self, capsys, tmp_path):
        p = self._repo(tmp_path, [
            {"path": "src/Payments/Pay.php", "tier": "R1"},
            {"path": "src/Ghost.php", "tier": "R1"},
        ])
        rc, out = run(capsys, "rules", "check", "--rules", str(p), "--repo-root", str(tmp_path))
        assert rc == 1
        assert "src/Payments/Pay.php: expected R1, got R3" in out
        assert "src/Ghost.php: path does not exist" in out

    def test_rules_without_calibration_say_so(self, capsys, rules_file, tmp_path):
        rc, out = run(capsys, "rules", "check", "--rules", str(rules_file), "--repo-root", str(tmp_path))
        assert rc == 0 and "no calibration evidence supplied" in out
