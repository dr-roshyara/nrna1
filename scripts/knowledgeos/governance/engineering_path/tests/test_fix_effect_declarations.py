"""EKS-122 K-2 S2: declaration validation. RED first.

Invalid declarations are rejected with every problem listed, never repaired.
Tests named `test_guard_*` already hold against the stubs.
"""
from __future__ import annotations

import copy

import pytest

from knowledgeos.governance.engineering_path.application.fix_effect import (
    check_policy_against,
    verify_witness_sources,
)
from knowledgeos.governance.engineering_path.domain.fix_declarations import (
    DeclarationError,
    parse_carrier_policy,
    parse_fix_declarations,
)
from knowledgeos.governance.engineering_path.domain.fix_effect import (
    DependencyRole,
    Requirement,
    WitnessOutcome,
    requirement_for,
)

C_PARENT, C_ACC, C_LATER, C_LATER_PARENT = ("1" * 40, "2" * 40, "3" * 40, "4" * 40)
B1, B2 = "a" * 40, "b" * 40
H1, H2, H3, H4 = "c" * 64, "d" * 64, "e" * 64, "f" * 64
TFILE = "tests/test_fix.py"


def witness_v1():
    return {
        "id": "W-1", "version": 1, "kind": "behavioural",
        "commit": C_ACC, "file": TFILE, "sha256": H1,
        "tests": [f"{TFILE}::test_a", f"{TFILE}::test_b[x]"],
        "qualification": {
            "before": {"commit": C_PARENT, "outcome": "FAIL", "evidence_sha256": H2},
            "after": {"commit": C_ACC, "outcome": "PASS", "evidence_sha256": H3},
        },
    }


def valid():
    return {
        "version": 1,
        "fixes": [{
            "id": "EKS-113",
            "record": "docs/knowledgeos/backlog/EKS-113-x.md",
            "acceptance_commit": C_ACC,
            "parent_commit": C_PARENT,
            "components": [
                {"path": "src/fix.py", "role": "REQUIRED_OWNED"},
                {"path": "src/lib.py", "role": "REQUIRED_DEPENDENCY"},
                {"path": "python3", "role": "ENVIRONMENT"},
                {"path": "src/opt.py", "role": "OPTIONAL"},
            ],
            "accepted_content": {"src/fix.py": [B1, B2], "src/lib.py": [B1]},
            "witnesses": [witness_v1()],
        }],
    }


def problems_of(raw):
    with pytest.raises(DeclarationError) as exc:
        parse_fix_declarations(raw)
    return " | ".join(exc.value.problems)


# --- the valid declaration parses into the domain types -------------------------------------

def test_a_valid_declaration_parses():
    d = parse_fix_declarations(valid())
    fix = d.fix("EKS-113")
    assert (fix.acceptance_commit, fix.parent_commit) == (C_ACC, C_PARENT)
    assert {c.path: c.role for c in fix.components}["src/lib.py"] is DependencyRole.REQUIRED_DEPENDENCY
    assert fix.accepted_content["src/fix.py"] == frozenset({B1, B2})
    (w,) = fix.active_witnesses()
    assert (w.id, w.version, w.kind, w.fix_id) == ("W-1", 1, "behavioural", "EKS-113")
    assert w.tests == (f"{TFILE}::test_a", f"{TFILE}::test_b[x]")
    assert w.before.outcome is WitnessOutcome.FAIL and w.after.outcome is WitnessOutcome.PASS


# --- rejections (each names its problem) ----------------------------------------------------

def mutate(fn):
    raw = valid()
    fn(raw)
    return raw


F = lambda raw: raw["fixes"][0]          # noqa: E731
W0 = lambda raw: raw["fixes"][0]["witnesses"][0]  # noqa: E731


@pytest.mark.parametrize("change,expected", [
    (lambda r: r.update(version=2), "version"),
    (lambda r: r.update(fixes=[]), "no fixes"),
    (lambda r: r.update(version=True), "version must be 1"),  # follow-up: True == 1 in Python
    (lambda r: r.update(version=1.0), "version must be 1"),
    (lambda r: F(r).update(acceptance_commit="2abc"), "acceptance_commit"),
    (lambda r: F(r).update(parent_commit=C_ACC), "parent_commit"),
    (lambda r: F(r).update(record="/abs/x.md"), "record"),
    (lambda r: F(r).update(components=[{"path": "src/lib.py", "role": "REQUIRED_DEPENDENCY"}]),
     "REQUIRED_OWNED"),
    (lambda r: F(r)["components"].append({"path": "../x.py", "role": "OPTIONAL"}), "path"),
    (lambda r: F(r)["components"].append({"path": "src/fix.py", "role": "OPTIONAL"}), "duplicate component"),
    (lambda r: F(r)["components"][0].update(role="MAYBE"), "role"),
    (lambda r: F(r)["accepted_content"].pop("src/lib.py"), "accepted_content"),
    (lambda r: F(r)["accepted_content"].update({"src/opt.py": [B1]}), "accepted_content"),
    (lambda r: F(r)["accepted_content"].update({"src/fix.py": ["short"]}), "blob"),
    (lambda r: F(r).update(witnesses=[]), "no witnesses"),
    (lambda r: W0(r).update(kind="probably"), "kind"),
    (lambda r: W0(r).update(sha256="xyz"), "sha256"),
    (lambda r: W0(r).update(tests=[]), "tests"),
    (lambda r: W0(r).update(tests=[TFILE]), "node id"),
    (lambda r: W0(r).update(tests=["other.py::test_a"]), "node id"),
    (lambda r: W0(r).update(tests=[f"{TFILE}::test_*"]), "node id"),
    (lambda r: W0(r).update(commit=C_LATER), "acceptance commit"),
    (lambda r: W0(r)["qualification"]["before"].update(outcome="PASS"), "before"),
    (lambda r: W0(r)["qualification"]["before"].update(outcome="ENVIRONMENT_FAILURE"), "before"),
    (lambda r: W0(r)["qualification"]["after"].update(outcome="FAIL"), "after"),
    (lambda r: W0(r)["qualification"]["before"].update(commit=C_LATER), "parent commit"),
    (lambda r: W0(r)["qualification"]["after"].update(commit=C_PARENT), "after"),
    (lambda r: W0(r)["qualification"]["after"].pop("evidence_sha256"), "evidence"),
    (lambda r: W0(r).pop("qualification"), "qualification"),
    (lambda r: W0(r).update(supersedes={"version": 0, "reason": "r", "decision_ref": "d"}), "supersede"),
])
def test_an_invalid_declaration_is_rejected_with_its_problem(change, expected):
    assert expected in problems_of(mutate(change))


@pytest.mark.parametrize("change,where", [
    # review F2: a misspelled or unknown key is rejected with its location, never ignored
    (lambda r: r.update(fixs=[]), "top level: unknown key 'fixs'"),
    (lambda r: F(r).update(acceptance_comit=C_ACC), "fixes[0]: unknown key 'acceptance_comit'"),
    (lambda r: F(r)["components"][0].update(rol="OPTIONAL"), "fixes[0].components[0]: unknown key 'rol'"),
    (lambda r: W0(r).update(test=[f"{TFILE}::test_a"]), "fixes[0].witnesses[0]: unknown key 'test'"),
    (lambda r: W0(r)["qualification"].update(during={}), "fixes[0].witnesses[0].qualification: unknown key 'during'"),
    (lambda r: W0(r)["qualification"]["after"].update(evidence="x"),
     "fixes[0].witnesses[0].qualification.after: unknown key 'evidence'"),
])
def test_an_unknown_key_is_rejected_with_its_location(change, where):
    assert where in problems_of(mutate(change))


def test_an_unknown_key_in_supersedes_is_rejected():
    w2 = witness_v2(supersedes={"version": 1, "reason": "r", "decision_ref": "d", "aproved": True})
    assert "unknown key 'aproved'" in problems_of(mutate(lambda r: F(r)["witnesses"].append(w2)))


@pytest.mark.parametrize("change", [
    # review F6: full-string matching; a trailing newline is not a valid identifier
    lambda r: (F(r).update(acceptance_commit=C_ACC + "\n"), W0(r).update(commit=C_ACC + "\n"),
               W0(r)["qualification"]["after"].update(commit=C_ACC + "\n")),  # consistent everywhere
    lambda r: F(r).update(id="EKS-113\n"),
    lambda r: W0(r).update(sha256=H1 + "\n"),
    lambda r: F(r)["accepted_content"].update({"src/fix.py": [B1 + "\n"]}),
])
def test_a_trailing_newline_is_rejected(change):
    with pytest.raises(DeclarationError):
        parse_fix_declarations(mutate(change))


def test_every_problem_is_listed_not_only_the_first():
    raw = mutate(lambda r: (F(r).update(acceptance_commit="bad"), W0(r).update(sha256="bad")))
    text = problems_of(raw)
    assert "acceptance_commit" in text and "sha256" in text


def test_duplicate_fix_ids_are_rejected():
    raw = valid()
    raw["fixes"].append(copy.deepcopy(raw["fixes"][0]))
    assert "duplicate fix" in problems_of(raw)


def test_guard_parsing_never_modifies_its_input():
    raw = valid()
    before = copy.deepcopy(raw)
    try:
        parse_fix_declarations(raw)
    except DeclarationError:
        pass
    assert raw == before


# --- static witnesses -----------------------------------------------------------------------

def static_witness():
    return {
        "id": "W-S", "version": 1, "kind": "static", "commit": C_ACC,
        "file": ".claude/CLAUDE.md", "text": "Copy the briefing's EKS contribution record",
        "qualification": {
            "before": {"commit": C_PARENT, "outcome": "FAIL", "evidence_sha256": H2},
            "after": {"commit": C_ACC, "outcome": "PASS", "evidence_sha256": H3},
        },
    }


def test_a_static_witness_needs_exact_text_and_no_tests():
    raw = mutate(lambda r: F(r)["witnesses"].append(static_witness()))
    w = [w for w in parse_fix_declarations(raw).fix("EKS-113").active_witnesses() if w.id == "W-S"][0]
    assert (w.kind, w.text, w.tests, w.sha256) == ("static", static_witness()["text"], (), None)
    bad = static_witness()
    bad["text"] = ""
    assert "text" in problems_of(mutate(lambda r: F(r)["witnesses"].append(bad)))
    bad = static_witness()
    bad["tests"] = [f"{TFILE}::test_a"]
    assert "static" in problems_of(mutate(lambda r: F(r)["witnesses"].append(bad)))


# --- versioning and replacement -------------------------------------------------------------

def witness_v2(**over):
    w = witness_v1()
    w.update(version=2, commit=C_LATER, sha256=H4,
             supersedes={"version": 1, "reason": "EKS-120 changed the behaviour", "decision_ref": "EKS-120"})
    w["qualification"] = {
        "before": {"commit": C_LATER_PARENT, "outcome": "FAIL", "evidence_sha256": H2},
        "after": {"commit": C_LATER, "outcome": "PASS", "evidence_sha256": H3},
    }
    w.update(over)
    return w


def test_a_replacement_is_a_new_version_and_the_old_one_is_kept():
    raw = mutate(lambda r: F(r)["witnesses"].append(witness_v2()))
    fix = parse_fix_declarations(raw).fix("EKS-113")
    assert [w.version for w in fix.witnesses] == [1, 2]
    (active,) = fix.active_witnesses()
    assert (active.version, active.commit, active.supersedes.decision_ref) == (2, C_LATER, "EKS-120")


@pytest.mark.parametrize("over,expected", [
    ({"supersedes": None}, "supersede"),
    ({"supersedes": {"version": 1, "reason": "", "decision_ref": "EKS-120"}}, "reason"),
    ({"supersedes": {"version": 1, "reason": "r", "decision_ref": ""}}, "decision_ref"),
    ({"version": 3, "supersedes": {"version": 2, "reason": "r", "decision_ref": "d"}}, "version"),
])
def test_a_replacement_must_be_explicit_and_contiguous(over, expected):
    assert expected in problems_of(mutate(lambda r: F(r)["witnesses"].append(witness_v2(**over))))


def test_the_same_version_twice_is_rejected():
    assert "duplicate witness" in problems_of(mutate(lambda r: F(r)["witnesses"].append(witness_v1())))


# --- witness source hashes, verified against git --------------------------------------------

def test_witness_source_must_hash_as_declared_at_its_pinned_commit():
    d = parse_fix_declarations(valid())
    blobs = {(C_ACC, TFILE): b"content"}
    read = lambda commit, path: blobs.get((commit, path))  # noqa: E731
    assert verify_witness_sources(d, read, lambda b: H1) == ()
    assert "sha256" in " ".join(verify_witness_sources(d, read, lambda b: H2))
    assert "not found" in " ".join(verify_witness_sources(d, lambda c, p: None, lambda b: H1))


# --- carrier policy -------------------------------------------------------------------------

UUID0, UUID5 = "00000000-0000-4000-8000-000000000000", "55555555-5555-4555-8555-555555555555"


def policy_raw():
    return {
        "version": 1, "approved_by": "Principal", "approved_on": "2026-12-03",
        "checkouts": {"main": {"instance_uuid": UUID0, "class": "main"},
                      "pd-s5": {"instance_uuid": UUID5, "class": "publicdigit-product"}},
        "fixes": {"EKS-113": {"required": ["main", "pd-s5"], "excluded": []}},
    }


def test_a_valid_policy_parses():
    p = parse_carrier_policy(policy_raw())
    assert p.checkouts == {"main": UUID0, "pd-s5": UUID5}
    assert requirement_for(p, "pd-s5", "EKS-113") is Requirement.REQUIRED


@pytest.mark.parametrize("change,expected", [
    (lambda p: p.update(approved_by=""), "approved_by"),
    (lambda p: p["fixes"]["EKS-113"].update(excluded=["main"]), "both required and excluded"),
    (lambda p: p["fixes"]["EKS-113"].update(required=["nobody"]), "undeclared checkout"),
    (lambda p: p["checkouts"]["pd-s5"].update(instance_uuid=UUID0), "duplicate instance_uuid"),
    (lambda p: p["checkouts"]["pd-s5"].update(instance_uuid="not-a-uuid"), "instance_uuid"),
    (lambda p: p["checkouts"]["pd-s5"].update(instance_uuid=UUID5 + "\n"), "instance_uuid"),  # F6
    # review F2: a typo must not silently drop an obligation
    (lambda p: p["fixes"]["EKS-113"].update(requried=["main"]), "fixes.EKS-113: unknown key 'requried'"),
    (lambda p: p.update(aproved_by="x"), "top level: unknown key 'aproved_by'"),
    (lambda p: p["checkouts"]["pd-s5"].update(clas="x"), "checkouts.pd-s5: unknown key 'clas'"),
    # focused verification (follow-up): a boolean is not a version, although True == 1 in Python
    (lambda p: p.update(version=True), "version must be 1"),
    # focused verification (follow-up): an entry naming a fix but no checkout states nothing
    (lambda p: p["fixes"].update({"EKS-2": {}}), "fixes.EKS-2 must name at least one required or excluded checkout"),
    (lambda p: p["fixes"]["EKS-113"].update(required=[], excluded=[]),
     "fixes.EKS-113 must name at least one required or excluded checkout"),
])
def test_an_invalid_policy_is_rejected(change, expected):
    raw = policy_raw()
    change(raw)
    with pytest.raises(DeclarationError) as exc:
        parse_carrier_policy(raw)
    assert expected in " | ".join(exc.value.problems)


def test_a_policy_naming_an_undeclared_fix_is_reported():
    raw = policy_raw()
    raw["fixes"]["EKS-999"] = {"required": ["main"], "excluded": []}
    assert "EKS-999" in " ".join(check_policy_against(parse_fix_declarations(valid()),
                                                      parse_carrier_policy(raw)))
