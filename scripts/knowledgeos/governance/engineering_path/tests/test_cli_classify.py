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


# --- EKS-75: the same file must get the same tier however its path is written -------------
#
# Before EKS-75 an absolute path, or a path with `..`, matched no rule (or a
# weaker one) and fell to the default tier: the classifier failed OPEN.
# Stage 1 committed these tests as strict xfail (RED); Stage 2 removed the
# markers with the fix. Plan:
# docs/plans/20261127-1540-eks-75-classifier-absolute-paths-plan.md


class TestRepositoryPathBoundary:
    """`classify` resolves each path against the repository root (default: the
    current directory): inside → classified as its repository-relative path;
    outside → refused, failing closed (exit 1, no tier)."""

    @pytest.fixture
    def repo(self, tmp_path, monkeypatch):
        root = tmp_path / "repo"
        (root / "src" / "Payments").mkdir(parents=True)
        (root / "src" / "Payments" / "Pay.php").write_text("x")
        (root / "docs").mkdir()
        (root / "docs" / "a.md").write_text("x")
        rules = tmp_path / "rules.yaml"
        rules.write_text(yaml.safe_dump(RULES))
        monkeypatch.chdir(root)          # the default repository root is the current directory
        return root, rules

    def tier(self, capsys, rules, path):
        rc, out = run(capsys, "classify", "--rules", str(rules), "--json", path)
        return rc, (json.loads(out) if rc == 0 else out)

    # -- regression guards: these behave correctly today and must keep doing so --

    def test_relative_path_is_classified_by_its_rule(self, capsys, repo):
        _, rules = repo
        rc, data = self.tier(capsys, rules, "src/Payments/Pay.php")
        assert rc == 0 and data["tier"] == "R3"

    def test_dot_slash_and_backslash_forms_are_equivalent(self, capsys, repo):
        _, rules = repo
        for form in ("./src/Payments/Pay.php", "src\\Payments\\Pay.php"):
            rc, data = self.tier(capsys, rules, form)
            assert rc == 0 and data["tier"] == "R3", form

    # -- RED: the defect --

    def test_absolute_path_inside_the_repository_gets_the_same_tier(self, capsys, repo):
        root, rules = repo
        rc, data = self.tier(capsys, rules, str(root / "src" / "Payments" / "Pay.php"))
        assert rc == 0
        assert data["tier"] == "R3"          # today: R1 "default (no rule matched)"

    def test_relative_and_absolute_forms_give_identical_results(self, capsys, repo):
        root, rules = repo
        _, rel = self.tier(capsys, rules, "src/Payments/Pay.php")
        _, absolute = self.tier(capsys, rules, str(root / "src" / "Payments" / "Pay.php"))
        assert absolute == rel               # same tier, reason, pattern and repository-relative path

    def test_absolute_path_through_an_alias_of_the_root_is_inside(self, capsys, repo, tmp_path):
        root, rules = repo
        alias = tmp_path / "alias"
        alias.symlink_to(root, target_is_directory=True)   # one directory, two names (as on this host)
        rc, data = self.tier(capsys, rules, str(alias / "src" / "Payments" / "Pay.php"))
        assert rc == 0 and data["tier"] == "R3"

    def test_deleted_file_inside_the_repository_is_still_classified(self, capsys, repo):
        root, rules = repo
        gone = root / "src" / "Payments" / "Refund.php"    # a deletion in a diff: the file no longer exists
        rc, data = self.tier(capsys, rules, str(gone))
        assert rc == 0 and data["tier"] == "R3"

    def test_internal_traversal_is_normalised_not_lowered(self, capsys, repo):
        _, rules = repo
        rc, data = self.tier(capsys, rules, "docs/../src/Payments/Pay.php")
        assert rc == 0
        assert data["tier"] == "R3"          # today: R0, because `docs/**` matches across `..`

    def test_absolute_path_outside_the_repository_is_refused(self, capsys, repo, tmp_path):
        _, rules = repo
        outside = tmp_path / "elsewhere" / "src" / "Payments" / "Pay.php"
        rc, out = run(capsys, "classify", "--rules", str(rules), str(outside))
        assert rc == 1
        assert "refused" in out.lower() and str(outside) in out
        assert "Risk tier" not in out        # fail closed: no tier for an unresolvable request

    def test_relative_path_escaping_the_repository_is_refused(self, capsys, repo):
        _, rules = repo
        rc, out = run(capsys, "classify", "--rules", str(rules), "../elsewhere/src/Payments/Pay.php")
        assert rc == 1
        assert "refused" in out.lower()
        assert "Risk tier" not in out

    def test_one_refused_path_refuses_the_whole_request_in_json_too(self, capsys, repo):
        _, rules = repo
        rc, out = run(capsys, "classify", "--rules", str(rules), "--json", "docs/a.md", "/etc/passwd")
        assert rc == 1
        assert '"tier"' not in out           # no partial (and therefore understated) decision

    def test_an_explicit_repository_root_is_accepted(self, capsys, repo, tmp_path, monkeypatch):
        root, rules = repo
        monkeypatch.chdir(tmp_path)          # run from elsewhere, name the root explicitly
        rc, out = run(capsys, "classify", "--rules", str(rules), "--repo-root", str(root), "--json",
                      str(root / "src" / "Payments" / "Pay.php"))
        assert rc == 0 and json.loads(out)["tier"] == "R3"


# --- EKS-113 (audit RC-A): a directory argument is refused, never under-tiered ----------------
#
# A directory matched no rule written for the files under it and fell to the
# default tier (e.g. `src/Payments` -> R1 while `src/Payments/Pay.php` -> R3):
# the classifier failed OPEN, silently. Option A (Principal, 2026-11-30): refuse,
# as EKS-75 does. Plan: docs/plans/20261130-2100-eks-113-classifier-directory-arguments-plan.md
# Stage 1 (RED) marked the defect tests strict xfail; stage 2 removes the markers.

EKS113_RED = pytest.mark.xfail(strict=True, reason="EKS-113 RED: directory arguments not refused yet")


class TestDirectoryArguments:
    @pytest.fixture
    def repo(self, tmp_path, monkeypatch):
        root = tmp_path / "repo"
        (root / "src" / "Payments").mkdir(parents=True)
        (root / "src" / "Payments" / "Pay.php").write_text("x")
        (root / "docs").mkdir()
        (root / "docs" / "a.md").write_text("x")
        rules = tmp_path / "rules.yaml"
        rules.write_text(yaml.safe_dump(RULES))
        monkeypatch.chdir(root)
        return root, rules

    def test_defect_reproduced_with_synthetic_rules(self, capsys, repo):  # documents the motivating shape
        _, rules = repo
        rc, out = run(capsys, "classify", "--rules", str(rules), "--json", "src/Payments/Pay.php")
        assert rc == 0 and json.loads(out)["tier"] == "R3"

    @EKS113_RED
    def test_t1_existing_directory_is_refused_without_a_tier(self, capsys, repo):
        _, rules = repo
        rc, out = run(capsys, "classify", "--rules", str(rules), "src/Payments")
        assert rc == 1
        assert "refused" in out.lower() and "src/Payments" in out and "director" in out.lower()
        assert "Risk tier" not in out

    @EKS113_RED
    @pytest.mark.parametrize("path", ["src/Payments/", "src/NewFolder/", "docs/"])
    def test_t2_trailing_slash_is_refused_whether_or_not_it_exists(self, capsys, repo, path):
        _, rules = repo
        rc, out = run(capsys, "classify", "--rules", str(rules), path)
        assert rc == 1 and "Risk tier" not in out

    @EKS113_RED
    def test_t3_json_refusal_names_path_and_reason(self, capsys, repo):
        _, rules = repo
        rc, out = run(capsys, "classify", "--rules", str(rules), "--json", "src/Payments")
        assert rc == 1
        data = json.loads(out)
        assert [r["path"] for r in data["refused"]] == ["src/Payments"]
        assert "director" in data["refused"][0]["reason"]
        assert "tier" not in data

    @EKS113_RED
    def test_t4_a_directory_among_files_refuses_the_whole_request(self, capsys, repo):
        _, rules = repo
        rc, out = run(capsys, "classify", "--rules", str(rules), "--json", "docs/a.md", "src/Payments")
        assert rc == 1 and '"tier"' not in out

    @EKS113_RED
    def test_t1_absolute_path_to_a_directory_is_refused(self, capsys, repo):
        root, rules = repo
        rc, out = run(capsys, "classify", "--rules", str(rules), str(root / "src" / "Payments"))
        assert rc == 1 and "Risk tier" not in out

    @EKS113_RED
    def test_t1_a_directory_written_with_dot_slash_is_refused(self, capsys, repo):
        _, rules = repo
        rc, out = run(capsys, "classify", "--rules", str(rules), "./src")
        assert rc == 1 and "Risk tier" not in out

    # -- T-5 regressions: files keep their tiers (must stay green) --

    def test_t5_existing_file_keeps_its_tier(self, capsys, repo):
        _, rules = repo
        rc, out = run(capsys, "classify", "--rules", str(rules), "--json", "src/Payments/Pay.php")
        assert rc == 0 and json.loads(out)["tier"] == "R3"

    def test_t5_deleted_or_planned_file_is_still_classified(self, capsys, repo):
        _, rules = repo
        rc, out = run(capsys, "classify", "--rules", str(rules), "--json", "src/Payments/Refund.php")
        assert rc == 0 and json.loads(out)["tier"] == "R3"

    def test_t5_planned_file_in_a_planned_folder_is_still_classified(self, capsys, repo):
        _, rules = repo
        rc, out = run(capsys, "classify", "--rules", str(rules), "--json", "src/Payments/New/Thing.php")
        assert rc == 0 and json.loads(out)["tier"] == "R3"
