"""EKS-58: principle registry. RED first: written before domain/principles.py.

The registry maps the 97 lessons of *97 Things Every Software Architect
Should Know* once, to the EKS control that handles each one. These tests pin
the structural rules; the real registry is checked at the end."""
from __future__ import annotations

import copy
from pathlib import Path

import pytest

from knowledgeos.governance.engineering_path.domain.principles import (
    EXPECTED_COUNT,
    NONE_DEFINITION,
    ControlClass,
    Coverage,
    parse_registry,
    validate_registry,
)

REPO_ROOT = Path(__file__).resolve().parents[5]
REAL_REGISTRY = Path(__file__).resolve().parents[1] / "data" / "principles.yaml"


def _always(_home: str) -> bool:
    return True


def _row(i: int, primary: str = "GATE", **over) -> dict:
    row = {
        "id": i,
        "title": f"Lesson {i}",
        "primary": primary,
        "secondary": [],
        "home": "some/file.md",
        "coverage": "none" if primary == "NONE" else "covered",
        "rationale": f"why lesson {i} is {primary}",
    }
    if primary == "REV":
        row["dimension"] = "Simplicity"
    row.update(over)
    return row


def _registry(rows=None) -> dict:
    return {
        "class_definitions": {
            "INV": "hard invariant",
            "GATE": "workflow gate",
            "HEUR": "decision heuristic",
            "REV": "review question",
            "NONE": NONE_DEFINITION,
        },
        "review_dimensions": {"Simplicity": "Is it unnecessarily complex?"},
        "principles": rows if rows is not None else [_row(i) for i in range(1, EXPECTED_COUNT + 1)],
    }


def _codes(raw) -> set[str]:
    return {v.code for v in validate_registry(raw, _always)}


class TestValidRegistry:
    def test_minimal_valid_registry_has_no_violations(self):
        assert validate_registry(_registry(), _always) == []

    def test_expected_count_is_97(self):
        assert EXPECTED_COUNT == 97

    def test_parse_returns_typed_principles(self):
        reg = parse_registry(_registry())
        assert len(reg.principles) == 97
        assert reg.principles[0].primary is ControlClass.GATE
        assert reg.principles[0].coverage is Coverage.COVERED


class TestCountAndIdentity:
    def test_missing_id_is_a_gap(self):
        rows = [_row(i) for i in range(1, 97)]  # 1..96
        assert "R-COUNT" in _codes(_registry(rows))
        assert "R-ID-GAP" in _codes(_registry(rows))

    def test_duplicate_id(self):
        rows = [_row(i) for i in range(1, 97)] + [_row(5)]
        assert "R-ID-DUP" in _codes(_registry(rows))

    def test_id_out_of_range(self):
        rows = [_row(i) for i in range(1, 97)] + [_row(98)]
        assert "R-ID-RANGE" in _codes(_registry(rows))

    def test_empty_title(self):
        rows = [_row(i) for i in range(1, 98)]
        rows[0]["title"] = " "
        assert "R-TITLE" in _codes(_registry(rows))


class TestClasses:
    def test_unknown_primary_class(self):
        rows = [_row(i) for i in range(1, 98)]
        rows[3]["primary"] = "MUST"
        assert "R-CLASS" in _codes(_registry(rows))

    def test_secondary_must_be_known_and_differ_from_primary(self):
        rows = [_row(i) for i in range(1, 98)]
        rows[1]["secondary"] = ["GATE"]  # same as primary
        rows[2]["secondary"] = ["BOGUS"]
        codes = _codes(_registry(rows))
        assert "R-SECONDARY-DUP" in codes
        assert "R-SECONDARY-CLASS" in codes

    def test_all_five_class_definitions_required(self):
        raw = _registry()
        del raw["class_definitions"]["HEUR"]
        assert "R-CLASSDEF" in _codes(raw)

    def test_none_definition_must_be_the_canonical_statement(self):
        """NONE must never silently mean 'unimportant' (review §5)."""
        raw = _registry()
        raw["class_definitions"]["NONE"] = "not important"
        assert "R-NONE-DEF" in _codes(raw)


class TestHomeCoverageRationale:
    def test_empty_home(self):
        rows = [_row(i) for i in range(1, 98)]
        rows[4]["home"] = ""
        assert "R-HOME" in _codes(_registry(rows))

    def test_unresolvable_home(self):
        codes = {v.code for v in validate_registry(_registry(), lambda h: False)}
        assert "R-HOME-UNRESOLVED" in codes

    def test_empty_rationale(self):
        rows = [_row(i) for i in range(1, 98)]
        rows[6]["rationale"] = ""
        assert "R-RATIONALE" in _codes(_registry(rows))

    def test_none_rows_have_coverage_none(self):
        rows = [_row(i) for i in range(1, 98)]
        rows[7] = _row(8, "NONE", coverage="covered")
        assert "R-COVERAGE" in _codes(_registry(rows))

    def test_controlled_rows_cannot_claim_coverage_none(self):
        rows = [_row(i) for i in range(1, 98)]
        rows[8]["coverage"] = "none"
        assert "R-COVERAGE" in _codes(_registry(rows))

    def test_unknown_coverage_value(self):
        rows = [_row(i) for i in range(1, 98)]
        rows[9]["coverage"] = "maybe"
        assert "R-COVERAGE" in _codes(_registry(rows))


class TestReviewDimensions:
    def test_rev_rows_need_a_known_dimension(self):
        rows = [_row(i) for i in range(1, 98)]
        rows[10] = _row(11, "REV", dimension="Vibes")
        assert "R-DIMENSION" in _codes(_registry(rows))

    def test_rev_row_without_dimension(self):
        rows = [_row(i) for i in range(1, 98)]
        rows[10] = _row(11, "REV")
        del rows[10]["dimension"]
        assert "R-DIMENSION" in _codes(_registry(rows))


class TestMalformedInput:
    def test_principles_not_a_list(self):
        raw = _registry()
        raw["principles"] = "nope"
        assert "R-SHAPE" in _codes(raw)

    def test_parse_refuses_invalid_registry(self):
        raw = copy.deepcopy(_registry())
        raw["principles"] = raw["principles"][:3]
        with pytest.raises(ValueError):
            parse_registry(raw)


class TestRealRegistry:
    """The committed registry: 97 rows, totals per review §5, homes resolve."""

    def test_real_registry_is_valid_and_homes_resolve(self):
        from knowledgeos.governance.engineering_path.adapters.yaml_files import (
            filesystem_home_resolver,
            load_yaml,
        )

        raw = load_yaml(REAL_REGISTRY)
        violations = validate_registry(raw, filesystem_home_resolver(REPO_ROOT))
        assert violations == [], "\n".join(f"{v.code}: {v.message}" for v in violations)

    def test_real_registry_totals_match_review(self):
        from knowledgeos.governance.engineering_path.adapters.yaml_files import load_yaml

        reg = parse_registry(load_yaml(REAL_REGISTRY))
        assert reg.count_by_primary() == {
            ControlClass.INV: 7,
            ControlClass.GATE: 31,
            ControlClass.HEUR: 20,
            ControlClass.REV: 27,
            ControlClass.NONE: 12,
        }
