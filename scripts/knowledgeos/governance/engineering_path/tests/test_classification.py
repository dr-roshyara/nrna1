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

REAL_RULES = Path(__file__).resolve().parents[1] / "data" / "risk_rules.yaml"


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


@pytest.fixture(scope="module")
def rules():
    from knowledgeos.governance.engineering_path.adapters.yaml_files import load_yaml
    return parse_rules(load_yaml(REAL_RULES))


class TestRealPublicDigitRules:
    """The committed rules, spot-checked against real repository paths."""

    @pytest.mark.parametrize("path,tier", [
        ("docs/publicdigit/DEVELOPMENT-STATUS.md", "R0"),
        ("tests/Feature/ElectionIdPositionOrderTest.php", "R0"),
        ("app/Http/Controllers/Election/ElectionController.php", "R1"),
        ("resources/js/Pages/Welcome.vue", "R1"),
        ("app/Contexts/Membership/Domain/Model/Member.php", "R2"),
        ("app/Contexts/Membership/Application/DTOs/X.php", "R2"),
        ("database/migrations/2026_01_01_000000_x.php", "R2"),
        ("app/Contexts/Geography/Infrastructure/Database/Migrations/Tenant/x.php", "R2"),
        ("routes/web.php", "R2"),
        ("tests/Architecture/TenantIdEnforcementTest.php", "R2"),
        ("tests/Feature/VoteAnonymityTest.php", "R3"),
        ("app/Models/Vote.php", "R3"),
        ("app/Models/DemoResult.php", "R3"),
        ("app/Models/Code.php", "R3"),
        ("app/Models/VoterSlug.php", "R3"),
        ("app/Traits/BelongsToTenant.php", "R3"),
        ("app/Http/Middleware/TenantContext.php", "R3"),
        ("app/Policies/ElectionPolicy.php", "R3"),
        (".github/workflows/architecture-ratchet.yml", "R3"),
        ("scripts/knowledgeos/governance/engineering_path/data/risk_rules.yaml", "R3"),
    ])
    def test_real_rule_tiers(self, rules, path, tier):
        assert classify([path], rules).tier is RiskTier[tier], classify([path], rules).paths
