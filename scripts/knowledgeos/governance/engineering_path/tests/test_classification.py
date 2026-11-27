"""EKS-59: risk tier + task classification. RED first."""
from __future__ import annotations

from pathlib import Path

import pytest

from knowledgeos.governance.engineering_path.domain.classification import (
    RiskTier,
    TaskClass,
    classify,
    parse_rules,
    parse_task_class,
)
from knowledgeos.governance.engineering_path.domain.paths import glob_matches

def _rules(**over):
    raw = {
        "default_tier": "R1",
        "rules": [
            {"tier": "R0", "reason": "documentation", "patterns": ["docs/**", "**/*.md"]},
            {"tier": "R2", "reason": "domain layer", "patterns": ["app/Domain/**"]},
            {"tier": "R3", "reason": "vote model", "patterns": ["app/Models/*Vote*.php"]},
        ],
    }
    raw.update(over)
    return parse_rules(raw)


class TestGlob:
    @pytest.mark.parametrize("pattern,path,expected", [
        ("docs/**", "docs/a/b.md", True),
        ("docs/**", "docs", False),
        ("docs/**", "documents/x", False),
        ("**/*.md", "README.md", True),
        ("**/*.md", "a/b/c.md", True),
        ("app/Models/*Vote*.php", "app/Models/DemoVote.php", True),
        ("app/Models/*Vote*.php", "app/Models/Sub/Vote.php", False),
        ("app/Contexts/*/Domain/**", "app/Contexts/Membership/Domain/X.php", True),
        ("app/Contexts/*/Domain/**", "app/Contexts/Membership/Application/X.php", False),
        ("config/auth.php", "config/auth.php", True),
        ("config/auth.php", "config/auth.php.bak", False),
        ("app/?.php", "app/a.php", True),
        ("a.b", "aXb", False),  # dots are literal
    ])
    def test_glob_semantics(self, pattern, path, expected):
        assert glob_matches(pattern, path) is expected


class TestTierOrder:
    def test_tiers_are_ordered(self):
        assert RiskTier.R0 < RiskTier.R1 < RiskTier.R2 < RiskTier.R3

    def test_contract_required_from_r2(self):
        assert not RiskTier.R1.requires_contract
        assert RiskTier.R2.requires_contract and RiskTier.R3.requires_contract


class TestClassify:
    def test_empty_change_is_r0(self):
        d = classify([], _rules())
        assert d.tier is RiskTier.R0 and d.paths == ()

    def test_highest_tier_wins(self):
        d = classify(["docs/x.md", "app/Domain/Election/E.php", "app/Http/C.php"], _rules())
        assert d.tier is RiskTier.R2

    def test_overlapping_rules_take_the_higher_tier_for_one_path(self):
        # app/Domain/README.md matches R0 (**/*.md) and R2 (app/Domain/**)
        d = classify(["app/Domain/README.md"], _rules())
        assert d.tier is RiskTier.R2
        assert d.paths[0].reason == "domain layer"

    def test_unmatched_path_gets_default_with_reason(self):
        d = classify(["app/Http/C.php"], _rules())
        assert d.tier is RiskTier.R1
        assert d.paths[0].reason == "default (no rule matched)"

    def test_reasons_and_pattern_reported_per_path(self):
        d = classify(["app/Models/Vote.php", "docs/a.md"], _rules())
        assert d.tier is RiskTier.R3
        by_path = {p.path: p for p in d.paths}
        assert by_path["app/Models/Vote.php"].pattern == "app/Models/*Vote*.php"
        assert by_path["docs/a.md"].tier is RiskTier.R0

    def test_windows_separators_are_normalised(self):
        assert classify(["app\\Models\\Vote.php"], _rules()).tier is RiskTier.R3


class TestRuleValidation:
    @pytest.mark.parametrize("raw", [
        {"default_tier": "R9", "rules": []},
        {"rules": []},
        {"default_tier": "R1", "rules": [{"tier": "RX", "reason": "x", "patterns": ["a"]}]},
        {"default_tier": "R1", "rules": [{"tier": "R1", "reason": "", "patterns": ["a"]}]},
        {"default_tier": "R1", "rules": [{"tier": "R1", "reason": "x", "patterns": []}]},
        {"default_tier": "R1", "rules": "nope"},
    ])
    def test_invalid_rules_are_refused(self, raw):
        with pytest.raises(ValueError):
            parse_rules(raw)


class TestTaskClass:
    def test_eight_task_classes(self):
        assert {t.value for t in TaskClass} == {
            "exploration", "domain-discovery", "architecture", "change-impact",
            "implementation", "refactoring", "defect", "operations",
        }

    def test_parse_unknown_task_class_refused(self):
        assert parse_task_class("defect") is TaskClass.DEFECT
        with pytest.raises(ValueError):
            parse_task_class("vibe-coding")


class TestCalibration:
    """EKS-71 boundary correction: a PRODUCT supplies calibration evidence (real
    paths and the tier they must get) inside its own rules file; EKS only checks
    it. Synthetic data only: EKS tests must not know any product's paths."""

    def _raw(self, calibration):
        return {
            "default_tier": "R1",
            "rules": [
                {"tier": "R0", "reason": "docs", "patterns": ["docs/**"]},
                {"tier": "R3", "reason": "payments", "patterns": ["src/Payments/**"]},
            ],
            "calibration": calibration,
        }

    def _check(self, calibration, exists=lambda p: True):
        from knowledgeos.governance.engineering_path.domain.classification import (
            check_calibration, parse_calibration,
        )
        raw = self._raw(calibration)
        return check_calibration(parse_calibration(raw), parse_rules(raw), exists)

    def test_exact_and_minimum_expectations_pass(self):
        assert self._check([
            {"path": "docs/a.md", "tier": "R0"},
            {"path": "src/Payments/Pay.php", "min_tier": "R2"},
        ]) == []

    def test_exact_mismatch_is_reported(self):
        failures = self._check([{"path": "src/Payments/Pay.php", "tier": "R1"}])
        assert [(f.path, f.expected, f.actual) for f in failures] == [
            ("src/Payments/Pay.php", "R1", "R3")]

    def test_below_minimum_is_reported(self):
        failures = self._check([{"path": "src/Other.php", "min_tier": "R2"}])
        assert failures[0].expected == ">=R2" and failures[0].actual == "R1"

    def test_missing_path_is_reported(self):
        failures = self._check([{"path": "src/Ghost.php", "tier": "R1"}], exists=lambda p: False)
        assert failures[0].reason == "path does not exist"

    def test_no_calibration_section_is_allowed(self):
        from knowledgeos.governance.engineering_path.domain.classification import parse_calibration
        assert parse_calibration({"default_tier": "R1", "rules": []}) == ()

    @pytest.mark.parametrize("bad", [
        [{"path": "x", "tier": "R1", "min_tier": "R1"}],   # both
        [{"path": "x"}],                                  # neither
        [{"path": "", "tier": "R1"}],                     # empty path
        [{"path": "x", "tier": "R7"}],                    # unknown tier
        "nope",                                           # not a list
    ])
    def test_invalid_calibration_is_refused(self, bad):
        from knowledgeos.governance.engineering_path.domain.classification import parse_calibration
        with pytest.raises(ValueError):
            parse_calibration(self._raw(bad))
