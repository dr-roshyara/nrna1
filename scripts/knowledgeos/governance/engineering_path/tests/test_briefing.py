"""EKS-82 (S3.1): Engineering Briefing core.

Behaviour under test (DEC-1 §7; S2 contract v1 §2.2–§2.5; S3 commission D-S3-2, D-S3-3):
- a scope request (context keys, repository paths, decision references; the
  task text is carried, never interpreted) resolves to exactly one bounded
  context, or the request is REFUSED with a reason and candidates (fail closed);
- the briefing carries the package's content unchanged: verbatim extracts with
  provenance, by-reference items, conflicts (K-1 unresolved), gaps, residual
  note, dependencies, and the package's own status;
- it states that absence from the extract is not inapplicability and that
  criticality is not authority;
- the same input gives the same output.

The Membership pilot (rev 3.5) is used as a NON-AUTHORITATIVE fixture (D-S3-3).
Refusal cases use small in-memory packages, so they do not depend on it.
"""
from __future__ import annotations

import copy
import json
import re
from pathlib import Path

import pytest
import yaml

REPO = Path(__file__).resolve().parents[5]
PILOT = REPO / "docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md"
SCHEMA = REPO / "docs/knowledge/schema/bounded-contexts.yaml"


# --- lazy access to the modules under test (RED: they do not exist yet) -------------

def _domain():
    from ..domain import briefing
    return briefing


def _application():
    from ..application import briefing
    return briefing


def _adapter():
    from ..adapters import package_files
    return package_files


# --- in-memory sources ---------------------------------------------------------------

CONTEXTS = {
    "contexts": {
        "global": {"code_path": None, "description": "Platform-wide knowledge."},
        "alpha": {"code_path": "src/Alpha", "description": "Alpha things."},
        "alphabet": {"code_path": "src/AlphaBet", "description": "Alphabet things."},
        "beta": {"code_path": "src/Beta", "description": "Beta things."},
    }
}
ALL_CONTEXTS = ("alpha", "alphabet", "beta", "global")

# EKS-88 (review follow-up): stage A (RED, 70396784c) marked the tests for the reviewed
# DEFECTS (RV-1 … RV-11) strict xfail; stage B removed the marker once all passed.
# Regression tests that protect behaviour already correct (RV-7) were never marked.


def _item(did, critical=True):
    item = {
        "id": did,
        "source": f"docs/record.md#L{did[2:]}",
        "kind": "invariant",
        "applicability": "applies",
        "authority": f"as the source states it ({did})",
        "status_basis": "stated",
        "superseded_by": "not recorded",
        "provenance": {"file": "docs/record.md", "line": int(did[2:]), "commit": "abc1234", "capacity_date": "direct"},
        "critical": critical,
    }
    if critical:
        item.update({
            "criticality_justification": "omission risks a defect",
            "extract": [{"text": f"Clause of {did}."}, {"label": "Not implied:", "text": "Not implied: anything else."}],
            "selection_basis": "the binding clause and its qualification",
        })
    else:
        item.update({"exclusion_basis": "conveyed elsewhere", "extract": None})
    return item


def _package(context="alpha", items=None):
    return {
        "package": f"{context}-knowledge",
        "knowledge_id": f"PKG-{context.upper()}",
        "status": "draft-validation-instance (NOT authoritative)",
        "scope": {"context": context, "paths": [f"src/{context.capitalize()}/**"]},
        "reviewed_at_commit": "abc1234",
        "consumer_contract": "do not assume completeness",
        "decisions": items if items is not None else [_item("D-1"), _item("D-2", critical=False)],
        "conflicts": [{"id": "K-1", "status": "UNRESOLVED", "evidence_header": ["h"], "evidence_rows": ["r"]}],
        "gaps": [{"id": "G-1", "type": "missing", "text": "a gap"}],
        "criticality_depends_on": {"K-1": "depends"},
        "external_dependencies": [{"text": "L1", "assessed_at_commit": "abc1234"}],
        "residuals_note": "residuals are listed elsewhere; non-exhaustive",
        "test_refs": ["tests/AlphaTest.php"],
    }


def _matching_lines(packages):
    """EKS-110: a SourceLines double in which every cited line holds exactly the clauses
    quoted from it, so these tests exercise resolution, not the verbatim check
    (tests/test_extract_verification.py covers that)."""
    lines = {}
    for pkg in packages:
        for item in (pkg.get("decisions") or []) if isinstance(pkg, dict) else []:
            if not isinstance(item, dict) or not isinstance(item.get("extract"), list):
                continue
            for clause in item["extract"]:
                if isinstance(clause, dict) and isinstance(clause.get("text"), str):
                    p = clause.get("source") or item.get("provenance") or {}
                    key = (p.get("file"), p.get("commit"), p.get("line"))
                    lines[key] = (lines.get(key, "") + " " + clause["text"]).strip()
    return lambda file, commit, line: lines.get((file, commit, line))


def _prepare(request, contexts=CONTEXTS, packages=None):
    app = _application()
    pkgs = [_package()] if packages is None else packages
    return app.prepare_briefing(request, lambda: copy.deepcopy(contexts), lambda: copy.deepcopy(pkgs),
                                source_lines=_matching_lines(pkgs))


def _req(**kw):
    return _domain().ScopeRequest(**kw)


def _refusal(result, reason):
    d = _domain()
    assert isinstance(result, d.Refusal), f"expected a refusal, got {type(result).__name__}"
    assert result.reason is getattr(d.RefusalReason, reason)
    return result


# Stage 1 committed these tests under a module-wide strict xfail (RED, ee9bd7d02);
# Stage 2 removed the marker once the implementation made all of them pass.


# --- refusals: fail closed, never guess ---------------------------------------------

# RV-6: the catalogue is every context (DEC-1 §7.3), not only those with code
def test_nothing_supplied_is_refused_with_candidate_contexts():
    r = _refusal(_prepare(_req(task_text="do something")), "NOTHING_SUPPLIED")
    assert r.candidates == ALL_CONTEXTS


def test_unknown_context_is_refused():
    r = _refusal(_prepare(_req(contexts=("gamma",))), "UNKNOWN_CONTEXT")
    assert "gamma" in r.message and "alpha" in r.candidates


@pytest.mark.parametrize("path", ["/etc/passwd", "../outside/x.py", "src/Alpha/../../x.py", ""])
def test_absolute_traversal_or_empty_path_is_refused(path):
    _refusal(_prepare(_req(paths=(path,))), "INVALID_PATH")


# RV-6
def test_path_outside_every_code_path_is_refused():
    r = _refusal(_prepare(_req(paths=("src/Gamma/X.php",))), "UNRESOLVED_PATH")
    assert r.candidates == ALL_CONTEXTS


def test_prefix_lookalike_does_not_widen_scope():
    # src/AlphaBet/... belongs to 'alphabet', never to 'alpha'
    r = _refusal(_prepare(_req(contexts=("alpha",), paths=("src/AlphaBet/Y.php",))), "CONFLICTING_SCOPE")
    assert set(r.candidates) == {"alpha", "alphabet"}


def test_prefix_lookalike_without_its_own_context_is_unresolved_not_widened():
    # src/AlphaX/... shares the text prefix 'src/Alpha' but is not under it
    # (found by the EKS-82 mutation spot-check: a plain startswith survived)
    _refusal(_prepare(_req(paths=("src/AlphaX/Y.php",))), "UNRESOLVED_PATH")


def test_context_and_path_that_disagree_are_refused():
    r = _refusal(_prepare(_req(contexts=("alpha",), paths=("src/Beta/Z.php",))), "CONFLICTING_SCOPE")
    assert set(r.candidates) == {"alpha", "beta"}


def test_two_contexts_are_refused_one_context_per_briefing():
    _refusal(_prepare(_req(contexts=("alpha", "beta"))), "CONFLICTING_SCOPE")


def test_unresolved_reference_is_refused():
    r = _refusal(_prepare(_req(contexts=("alpha",), refs=("D-99",))), "UNRESOLVED_REFERENCE")
    assert "D-99" in r.message


def test_reference_alone_that_no_package_holds_is_refused():
    _refusal(_prepare(_req(refs=("D-99",))), "UNRESOLVED_REFERENCE")


def test_reference_in_two_packages_is_refused():
    pkgs = [_package("alpha"), _package("beta")]  # both hold D-1
    r = _refusal(_prepare(_req(refs=("D-1",)), packages=pkgs), "CONFLICTING_SCOPE")
    assert set(r.candidates) == {"alpha", "beta"}


def test_resolved_context_without_package_is_refused():
    r = _refusal(_prepare(_req(contexts=("beta",))), "MISSING_PACKAGE")
    assert "beta" in r.message


def test_malformed_package_is_refused():
    bad = _package()
    del bad["decisions"]
    _refusal(_prepare(_req(contexts=("alpha",)), packages=[bad]), "MALFORMED_PACKAGE")


def test_critical_item_without_extract_is_malformed():
    bad = _package(items=[{**_item("D-1"), "extract": None}])
    _refusal(_prepare(_req(contexts=("alpha",)), packages=[bad]), "MALFORMED_PACKAGE")


def test_more_than_three_clauses_is_malformed():
    item = _item("D-1")
    item["extract"] = [{"text": f"c{i}"} for i in range(4)]
    _refusal(_prepare(_req(contexts=("alpha",)), packages=[_package(items=[item])]), "MALFORMED_PACKAGE")


def test_two_packages_for_one_context_are_refused():
    _refusal(_prepare(_req(contexts=("alpha",)), packages=[_package(), _package()]), "MALFORMED_PACKAGE")


def test_source_error_from_a_loader_is_refused_not_raised():
    d, app = _domain(), _application()

    def broken():
        raise d.SourceError("cannot read")

    r = app.prepare_briefing(_req(contexts=("alpha",)), broken, lambda: [_package()],
                             source_lines=_matching_lines([_package()]))
    _refusal(r, "SOURCE_UNAVAILABLE")


def test_a_refusal_carries_the_request_unchanged():
    req = _req(task_text="T", contexts=("gamma",))
    assert _prepare(req).request == req


# --- resolution ----------------------------------------------------------------------

def test_path_resolves_to_its_context():
    b = _prepare(_req(paths=("src/Alpha/Domain/X.php",)))
    assert b.context == "alpha"


def test_reference_alone_resolves_to_the_package_that_holds_it():
    b = _prepare(_req(refs=("D-2",)))
    assert b.context == "alpha" and b.requested_refs == ("D-2",)


def test_resolution_trace_names_how_each_input_resolved():
    b = _prepare(_req(contexts=("alpha",), paths=("src/Alpha/X.php",), refs=("D-1",)))
    trace = " | ".join(b.resolution)
    assert "context alpha" in trace and "src/Alpha/X.php -> alpha" in trace and "D-1" in trace


# --- briefing content: carried unchanged ---------------------------------------------

def test_critical_and_by_reference_items_are_separated():
    b = _prepare(_req(contexts=("alpha",)))
    assert [i.id for i in b.critical_items] == ["D-1"]
    assert [i.id for i in b.by_reference_items] == ["D-2"]
    assert b.by_reference_items[0].basis == "conveyed elsewhere"


def test_extract_clauses_and_labels_are_carried_verbatim():
    b = _prepare(_req(contexts=("alpha",)))
    clauses = b.critical_items[0].extract
    assert [(c.label, c.text) for c in clauses] == [(None, "Clause of D-1."), ("Not implied:", "Not implied: anything else.")]


def test_conflicts_gaps_and_dependencies_are_carried_unchanged():
    raw = _package()
    b = _prepare(_req(contexts=("alpha",)), packages=[raw])
    d = b.to_dict()
    assert d["conflicts"] == raw["conflicts"]
    assert d["gaps"] == raw["gaps"]
    assert d["criticality_depends_on"] == raw["criticality_depends_on"]
    assert d["external_dependencies"] == raw["external_dependencies"]
    assert d["residuals_note"] == raw["residuals_note"]
    assert d["package"]["status"] == raw["status"]


def test_briefing_states_the_consumer_notices():
    dom = _domain()
    b = _prepare(_req(contexts=("alpha",)))
    assert dom.ABSENT_IS_NOT_INAPPLICABLE in b.notices
    assert dom.CRITICAL_IS_NOT_AUTHORITY in b.notices
    assert dom.EXTRACT_IS_NOT_COMPLETE in b.notices
    assert dom.CONFLICTS_ARE_NOT_RESOLVED in b.notices
    assert dom.ABSENT_IS_NOT_INAPPLICABLE == "Absent from the extract does not mean inapplicable."


def test_authority_text_is_never_replaced_by_criticality():
    b = _prepare(_req(contexts=("alpha",)))
    for item in b.critical_items + b.by_reference_items:
        assert item.authority == f"as the source states it ({item.id})"


def test_task_text_is_carried_but_never_changes_the_briefing():
    a = _prepare(_req(task_text="fix the ledger", contexts=("alpha",))).to_dict()
    b = _prepare(_req(task_text="something entirely different", contexts=("alpha",))).to_dict()
    assert a["request"]["task_text"] == "fix the ledger"
    a.pop("request"), b.pop("request")
    assert a == b


def test_same_input_gives_the_same_output():
    req = _req(task_text="t", paths=("src/Alpha/X.php",), refs=("D-1",))
    first = json.dumps(_prepare(req).to_dict(), sort_keys=True)
    assert first == json.dumps(_prepare(req).to_dict(), sort_keys=True)


# --- adapter: package files -----------------------------------------------------------

def test_markdown_with_one_yaml_block_is_read(tmp_path):
    f = tmp_path / "p.md"
    f.write_text("# Title\n\ntext\n\n```yaml\npackage: x\n```\n\nmore\n", encoding="utf-8")
    assert _adapter().read_package_file(f) == {"package": "x"}


@pytest.mark.parametrize("body", ["# none\n", "```yaml\na: 1\n```\n```yaml\nb: 2\n```\n"])
def test_markdown_without_exactly_one_yaml_block_is_a_source_error(tmp_path, body):
    f = tmp_path / "p.md"
    f.write_text(body, encoding="utf-8")
    with pytest.raises(_domain().SourceError):
        _adapter().read_package_file(f)


def test_missing_file_is_a_source_error(tmp_path):
    with pytest.raises(_domain().SourceError):
        _adapter().read_package_file(tmp_path / "absent.yaml")


# --- the Membership pilot as a non-authoritative fixture (D-S3-3) -------------------

def _pilot_raw():
    text = PILOT.read_text(encoding="utf-8")
    blocks = re.findall(r"^```yaml\n(.*?)^```", text, flags=re.S | re.M)
    assert len(blocks) == 1
    return yaml.safe_load(blocks[0])


def _pilot_briefing(**kw):
    ad, app = _adapter(), _application()
    return app.prepare_briefing(
        _req(**kw), ad.context_map_loader(SCHEMA), ad.package_loader([PILOT]),
        source_lines=_git_lines())   # EKS-110: the pilot is verified against the real repository


def _git_lines():
    from ..adapters.git_source_lines import git_source_lines
    return git_source_lines(REPO)


def test_pilot_briefing_by_path_resolves_to_its_context():
    b = _pilot_briefing(paths=("app/Contexts/Membership/Domain/Organisational/Member.php",))
    assert b.context == _pilot_raw()["scope"]["context"]


def test_pilot_briefing_carries_every_item_and_clause_unchanged():
    raw = _pilot_raw()
    b = _pilot_briefing(contexts=(raw["scope"]["context"],))
    by_id = {i.id: i for i in b.critical_items + b.by_reference_items}
    assert sorted(by_id) == sorted(d["id"] for d in raw["decisions"])
    for d in raw["decisions"]:
        item = by_id[d["id"]]
        assert item.critical is d["critical"]
        assert item.authority == d["authority"]
        assert (item.provenance.file, item.provenance.line, item.provenance.commit) == (
            d["provenance"]["file"], d["provenance"]["line"], d["provenance"]["commit"])
        expected = [(c.get("label"), c["text"]) for c in (d["extract"] or [])]
        assert [(c.label, c.text) for c in item.extract] == expected


def test_pilot_briefing_keeps_k1_unresolved_and_the_non_authoritative_status():
    raw = _pilot_raw()
    d = _pilot_briefing(contexts=(raw["scope"]["context"],)).to_dict()
    assert d["conflicts"] == raw["conflicts"]           # K-1, both sides of evidence, unchanged
    assert "UNRESOLVED" in d["conflicts"][0]["status"]
    assert "NOT authoritative" in d["package"]["status"]
    assert d["criticality_depends_on"] == raw["criticality_depends_on"]


def test_pilot_reference_outside_the_package_is_refused():
    _refusal(_pilot_briefing(refs=("D-427",)), "UNRESOLVED_REFERENCE")


def test_legacy_code_outside_the_code_path_is_refused_not_guessed():
    # pilot gap G-5: legacy Membership code lies outside code_path
    _refusal(_pilot_briefing(paths=("app/Models/Member.php",)), "UNRESOLVED_PATH")


# =====================================================================================
# EKS-88: review follow-up (docs/eks/architecture/brainstorming/20261127-2359-eks-s3-1-independent-review.md)
# =====================================================================================

def _rich_package():
    """A package carrying fields beyond the modelled ones, as the S2 pilot does."""
    pkg = _package()
    pkg.update({
        "product": "some-product", "revision": "3.5", "owner": "the product",
        "maintenance": "EP-02 item (6)", "critical_rule": "R-c, R-a, R-b",
        "comparison_basis": "other items and L1 where adequate",
        "authoritative_sources": {"decision_record": "docs/record.md"},
        "conflicts_note": "found by inspection only", "gaps_note": "G-3 closed",
    })
    pkg["scope"]["legacy_note"] = "legacy code lies outside code_path"
    pkg["decisions"][0]["extract_note"] = "verbatim selected clauses (markdown bold removed)"
    return pkg


# --- RV-1: nothing in the package is silently dropped -------------------------------

def test_every_package_key_is_carried():
    raw = _rich_package()
    d = _prepare(_req(contexts=("alpha",)), packages=[raw]).to_dict()
    for key, value in raw.items():
        if key == "decisions":
            continue
        assert d["package"].get(key) == value, f"package key {key!r} not carried unchanged"


def test_every_item_key_is_carried():
    raw = _rich_package()
    d = _prepare(_req(contexts=("alpha",)), packages=[raw]).to_dict()
    items = {i["id"]: i for i in d["critical"] + d["by_reference"]}
    for raw_item in raw["decisions"]:
        out = items[raw_item["id"]]
        for key, value in raw_item.items():
            if key == "extract":
                continue  # clauses are normalised to {label, text}; checked separately
            assert out.get(key) == value, f"{raw_item['id']}: key {key!r} not carried unchanged"


def test_pilot_every_key_is_carried():
    raw = _pilot_raw()
    d = _pilot_briefing(contexts=(raw["scope"]["context"],)).to_dict()
    missing = [k for k in raw if k != "decisions" and d["package"].get(k) != raw[k]]
    assert missing == []
    items = {i["id"]: i for i in d["critical"] + d["by_reference"]}
    for raw_item in raw["decisions"]:
        lost = [k for k in raw_item if k != "extract" and items[raw_item["id"]].get(k) != raw_item[k]]
        assert lost == [], f"{raw_item['id']}: {lost}"


# --- RV-2: no aliasing ----------------------------------------------------------------

def test_output_does_not_alias_package_or_loader_data():
    raw = _rich_package()
    app = _application()
    b = app.prepare_briefing(_req(contexts=("alpha",)), lambda: CONTEXTS, lambda: [raw],
                             source_lines=_matching_lines([raw]))
    d = b.to_dict()
    d["conflicts"].append("INJECTED")
    d["package"]["authoritative_sources"]["x"] = "INJECTED"
    d["critical"][0]["provenance"]["file"] = "INJECTED"
    again = b.to_dict()
    assert "INJECTED" not in json.dumps(again)
    assert "INJECTED" not in json.dumps(raw)


# --- RV-3: unreadable sources become refusals ----------------------------------------

@pytest.mark.parametrize("suffix", [".yaml", ".md"])
def test_non_utf8_package_file_is_a_source_error(tmp_path, suffix):
    f = tmp_path / f"p{suffix}"
    f.write_bytes(b"\xff\xfe\x00not utf-8")
    with pytest.raises(_domain().SourceError):
        _adapter().read_package_file(f)


def test_non_utf8_context_schema_is_a_source_error(tmp_path):
    f = tmp_path / "contexts.yaml"
    f.write_bytes(b"\xff\xfe\x00")
    with pytest.raises(_domain().SourceError):
        _adapter().context_map_loader(f)()


def test_source_error_from_the_package_loader_is_refused():  # RV-7 regression
    d, app = _domain(), _application()

    def broken():
        raise d.SourceError("cannot read packages")

    _refusal(app.prepare_briefing(_req(contexts=("alpha",)), lambda: CONTEXTS, broken,
                                  source_lines=_matching_lines([])), "SOURCE_UNAVAILABLE")


# --- RV-4: malformed requests are refused, not crashed or mis-iterated --------------

@pytest.mark.parametrize("kwargs", [
    {"contexts": "alpha"},                 # bare string, would iterate letter by letter
    {"paths": "src/Alpha/X.php"},
    {"refs": "D-1"},
    {"paths": (5,)},                        # non-string element
    {"contexts": (["alpha"],)},
    {"task_text": 42, "contexts": ("alpha",)},
])
def test_malformed_request_is_refused_as_invalid_request(kwargs):
    r = _refusal(_prepare(_req(**kwargs)), "INVALID_REQUEST")
    json.dumps(r.to_dict())  # the refusal itself stays serialisable


# --- RV-5: a reference held by another context's package is a scope disagreement ----

def test_reference_held_by_another_package_is_conflicting_scope_naming_both():
    pkgs = [_package("alpha"), _package("beta", items=[_item("D-3")])]
    r = _refusal(_prepare(_req(contexts=("alpha",), refs=("D-3",)), packages=pkgs), "CONFLICTING_SCOPE")
    assert set(r.candidates) == {"alpha", "beta"}


# --- RV-6: the refusal returns the catalogue: name plus one-line scope (DEC-1 §7.3) -

def test_refusal_catalogue_gives_name_and_scope_for_every_candidate():
    r = _refusal(_prepare(_req(task_text="anything")), "NOTHING_SUPPLIED")
    d = r.to_dict()
    assert d["candidates"] == [
        {"context": "alpha", "scope": "Alpha things."},
        {"context": "alphabet", "scope": "Alphabet things."},
        {"context": "beta", "scope": "Beta things."},
        {"context": "global", "scope": "Platform-wide knowledge."},
    ]


# --- RV-7: regression protection for behaviour that is already correct -------------

def test_references_spread_over_two_packages_are_conflicting_scope():
    # mutant M1 (union replaced by assignment) would silently brief one package
    pkgs = [_package("alpha"), _package("beta", items=[_item("D-3")])]
    r = _refusal(_prepare(_req(refs=("D-1", "D-3")), packages=pkgs), "CONFLICTING_SCOPE")
    assert set(r.candidates) == {"alpha", "beta"}


def test_nested_code_paths_resolve_to_the_longest_prefix():
    nested = {"contexts": {"alpha": {"code_path": "src/Alpha", "description": "a"},
                           "sub": {"code_path": "src/Alpha/Sub", "description": "s"}}}
    b = _prepare(_req(paths=("src/Alpha/Sub/X.php",)), contexts=nested, packages=[_package("sub")])
    assert b.context == "sub"


def test_duplicate_decision_ids_are_malformed():
    bad = _package(items=[_item("D-1"), _item("D-1")])
    _refusal(_prepare(_req(contexts=("alpha",)), packages=[bad]), "MALFORMED_PACKAGE")


def test_package_naming_an_unknown_context_is_malformed():
    _refusal(_prepare(_req(contexts=("alpha",)), packages=[_package(), _package("zeta")]), "MALFORMED_PACKAGE")


def test_backslash_path_is_invalid():
    _refusal(_prepare(_req(paths=("src\\Alpha\\X.php",))), "INVALID_PATH")


def test_trailing_slash_directory_path_resolves():
    assert _prepare(_req(paths=("src/Alpha/",))).context == "alpha"


def test_duplicate_inputs_resolve_deterministically():
    a = _prepare(_req(contexts=("alpha", "alpha"), refs=("D-1", "D-1"))).to_dict()
    b = _prepare(_req(contexts=("alpha", "alpha"), refs=("D-1", "D-1"))).to_dict()
    assert a["context"] == "alpha" and a == b


# --- RV-9: provenance is never silently transformed ----------------------------------

def test_numeric_reviewed_at_commit_is_malformed():
    bad = _package()
    bad["reviewed_at_commit"] = 123456  # e.g. YAML reading an unquoted all-digit (or octal) hash
    _refusal(_prepare(_req(contexts=("alpha",)), packages=[bad]), "MALFORMED_PACKAGE")


def test_boolean_line_number_is_malformed():
    item = _item("D-1")
    item["provenance"]["line"] = True
    _refusal(_prepare(_req(contexts=("alpha",)), packages=[_package(items=[item])]), "MALFORMED_PACKAGE")


# --- RV-11: unsupported path forms are refused, never normalised permissively -------

def test_dot_slash_request_path_is_invalid():
    _refusal(_prepare(_req(paths=("./src/Alpha/X.php",))), "INVALID_PATH")


@pytest.mark.parametrize("code_path", ["./src/Alpha", "/src/Alpha", "src/../Alpha", "src\\Alpha"])
def test_unnormalised_schema_code_path_is_a_source_error(code_path):
    schema = {"contexts": {"alpha": {"code_path": code_path, "description": "a"}}}
    _refusal(_prepare(_req(contexts=("alpha",)), contexts=schema), "SOURCE_UNAVAILABLE")


# =====================================================================================
# EKS-89: EKS-88 review follow-up (docs/eks/architecture/brainstorming/20261128-0010-eks-88-independent-review.md)
# Stage A (RED, 9ae3d750e) marked the defect tests strict xfail; stage B removed the
# marker once all passed. Regression tests for correct behaviour were never marked.
# =====================================================================================


def _two_packages():
    return [_package("alpha"), _package("beta", items=[_item("D-3")])]  # alpha holds D-1, D-2; beta holds D-3


# --- NF-1: the refusal echo is always serialisable, deterministic and never aliases ---

@pytest.mark.parametrize("kwargs", [
    {"contexts": {"beta", "alpha"}},             # a set: unordered and not JSON
    {"paths": frozenset({"src/Alpha/X.php"})},
    {"refs": ({"D-1"},)},                         # a set inside a list
    {"contexts": ("alpha", object())},            # an arbitrary object
])
def test_invalid_request_echo_is_serialisable_and_deterministic(kwargs):
    first = _refusal(_prepare(_req(**kwargs)), "INVALID_REQUEST")
    text = json.dumps(first.to_dict(), sort_keys=True)          # must not raise
    again = json.dumps(_refusal(_prepare(_req(**kwargs)), "INVALID_REQUEST").to_dict(), sort_keys=True)
    assert text == again


def test_invalid_request_echo_does_not_alias_the_caller_object():
    caller = {"alpha"}
    echoed = _refusal(_prepare(_req(contexts=caller)), "INVALID_REQUEST").to_dict()["request"]["contexts"]
    assert echoed is not caller
    assert echoed == {"type": "set", "items": ["alpha"]}


def test_valid_request_echo_is_unchanged():  # regression: valid lists echo as plain lists
    d = _prepare(_req(task_text="t", contexts=("alpha",), refs=("D-1",))).to_dict()["request"]
    assert d == {"task_text": "t", "contexts": ["alpha"], "paths": [], "refs": ["D-1"]}


# --- NF-2: "held by another package" and "held by no package" are never conflated ----
# Precedence (both branches): a reference held by NO package wins -> UNRESOLVED_REFERENCE,
# because it cannot be resolved by choosing any context (DEC-1 §7.3); the message still
# names every reference with its true state.

def test_with_context_a_reference_held_nowhere_wins_and_both_states_are_named():
    r = _refusal(_prepare(_req(contexts=("alpha",), refs=("D-3", "D-99")), packages=_two_packages()),
                 "UNRESOLVED_REFERENCE")
    assert "D-99" in r.message and "no package" in r.message
    assert "D-3" in r.message and "beta" in r.message
    assert set(r.candidates) == {"alpha", "beta"}


def test_refs_only_a_reference_held_nowhere_wins_and_both_states_are_named():
    r = _refusal(_prepare(_req(refs=("D-3", "D-99")), packages=_two_packages()), "UNRESOLVED_REFERENCE")
    assert "D-99" in r.message and "no package" in r.message
    assert "D-3" in r.message and "beta" in r.message


def test_every_reference_held_nowhere_is_named_not_only_the_first():
    r = _refusal(_prepare(_req(refs=("D-98", "D-99")), packages=_two_packages()), "UNRESOLVED_REFERENCE")
    assert "D-98" in r.message and "D-99" in r.message


def test_reference_held_only_elsewhere_stays_conflicting_scope():  # regression (RV-5)
    r = _refusal(_prepare(_req(contexts=("alpha",), refs=("D-1", "D-3")), packages=_two_packages()),
                 "CONFLICTING_SCOPE")
    assert set(r.candidates) == {"alpha", "beta"} and "D-3" in r.message and "D-1" not in r.message.split("(")[0]


# --- NF-8: regression tests for paths the review's probes showed untested -------------

def test_schema_code_path_with_trailing_slash_resolves():  # P2
    schema = {"contexts": {"alpha": {"code_path": "src/Alpha/", "description": "a"}}}
    b = _prepare(_req(paths=("src/Alpha/X.php",)), contexts=schema)
    assert b.context == "alpha" and "code_path src/Alpha)" in b.resolution[0]


def test_item_commit_must_be_text():  # P3
    item = _item("D-1")
    item["provenance"]["commit"] = 1234567
    _refusal(_prepare(_req(contexts=("alpha",)), packages=[_package(items=[item])]), "MALFORMED_PACKAGE")


def test_scope_line_prefers_description_over_label():  # P7
    schema = {"contexts": {"alpha": {"code_path": "src/Alpha", "label": "Alpha", "description": "Alpha things."}}}
    r = _refusal(_prepare(_req(task_text="x"), contexts=schema), "NOTHING_SUPPLIED")
    assert r.to_dict()["candidates"] == [{"context": "alpha", "scope": "Alpha things."}]


def test_refs_only_unresolved_reference_offers_the_contexts_that_have_packages():  # P9
    r = _refusal(_prepare(_req(refs=("D-99",)), packages=_two_packages()), "UNRESOLVED_REFERENCE")
    assert r.candidates == ("alpha", "beta")


# --- NF-7: provenance line numbers start at 1 ---------------------------------------

@pytest.mark.parametrize("line", [0, -5])
def test_provenance_line_below_one_is_malformed(line):
    item = _item("D-1")
    item["provenance"]["line"] = line
    _refusal(_prepare(_req(contexts=("alpha",)), packages=[_package(items=[item])]), "MALFORMED_PACKAGE")


# =====================================================================================
# EKS-90: EKS-89 review follow-up (docs/eks/architecture/brainstorming/20261128-0100-eks-89-independent-review.md)
# EF-1, EF-3 and EF-7 protect behaviour that is already correct (regression tests, unmarked).
# EF-2 was a defect: its tests were strict xfail at RED (4783ae728); the marker was removed at GREEN.
# =====================================================================================


def _three_packages():
    # alpha holds D-1, D-2; beta holds D-3, D-5; alphabet holds D-3, D-4 (D-3 has two holders)
    return [_package("alpha"),
            _package("beta", items=[_item("D-3"), _item("D-5")]),
            _package("alphabet", items=[_item("D-3"), _item("D-4")])]


# --- EF-1: a reference held by more than one OTHER package never yields a briefing ---

def test_with_context_a_reference_held_by_two_other_packages_is_conflicting_scope():
    # fault R6 (only single-holder references counted as "elsewhere") would brief 'alpha' here
    r = _refusal(_prepare(_req(contexts=("alpha",), refs=("D-3",)), packages=_three_packages()), "CONFLICTING_SCOPE")
    assert r.candidates == ("alpha", "alphabet", "beta")


def test_with_context_references_held_by_different_other_packages_name_every_holder():
    # P4 analogues: the candidate set must be the UNION of all holders, never one or the intersection
    r = _refusal(_prepare(_req(contexts=("alpha",), refs=("D-5", "D-4")), packages=_three_packages()),
                 "CONFLICTING_SCOPE")
    assert r.candidates == ("alpha", "alphabet", "beta")
    assert "D-5 held by beta" in r.message and "D-4 held by alphabet" in r.message


def test_refs_only_a_reference_held_by_two_packages_is_conflicting_scope():
    r = _refusal(_prepare(_req(refs=("D-3",)), packages=_three_packages()), "CONFLICTING_SCOPE")
    assert r.candidates == ("alphabet", "beta")


def test_path_with_a_reference_held_by_two_other_packages_is_conflicting_scope():
    r = _refusal(_prepare(_req(paths=("src/Alpha/X.php",), refs=("D-3",)), packages=_three_packages()),
                 "CONFLICTING_SCOPE")
    assert r.candidates == ("alpha", "alphabet", "beta")


# --- EF-3: the set echo is sorted, asserted directly ----------------------------------

def test_set_echo_is_exactly_sorted():
    r = _refusal(_prepare(_req(contexts={"beta", "alpha", "alphabet"})), "INVALID_REQUEST")
    assert r.to_dict()["request"]["contexts"] == {"type": "set", "items": ["alpha", "alphabet", "beta"]}


# --- EF-7: the context-naming wording ------------------------------------------------

def test_reference_held_elsewhere_names_the_context_it_is_not_held_by():
    r = _refusal(_prepare(_req(contexts=("alpha",), refs=("D-3",)), packages=_two_packages()), "CONFLICTING_SCOPE")
    assert r.message == "D-3 held by beta, not by 'alpha'"


# --- EF-2: non-finite floats are described, so strict JSON succeeds ------------------

@pytest.mark.parametrize("bad", [float("nan"), float("inf"), float("-inf")])
def test_non_finite_float_echo_is_strict_json(bad):
    r = _refusal(_prepare(_req(contexts=("alpha", bad))), "INVALID_REQUEST")
    json.dumps(r.to_dict(), allow_nan=False)   # raises on NaN / Infinity
    assert r.to_dict()["request"]["contexts"][1]["type"] == "float"


def test_non_finite_task_text_echo_is_strict_json():
    r = _refusal(_prepare(_req(task_text=float("nan"), contexts=("alpha",))), "INVALID_REQUEST")
    json.dumps(r.to_dict(), allow_nan=False)


def test_finite_float_echo_is_unchanged():  # regression: only non-finite values are described
    r = _refusal(_prepare(_req(contexts=("alpha", 1.5))), "INVALID_REQUEST")
    assert r.to_dict()["request"]["contexts"] == ["alpha", 1.5]


# =====================================================================================
# EKS-83 carry-overs from the EKS-90 review (docs/eks/architecture/brainstorming/20261128-0200-eks-90-independent-review.md).
# Both pin behaviour that is already correct, so they are regression tests (unmarked).
# =====================================================================================

@pytest.mark.parametrize("bad, label", [(float("nan"), "nan"), (float("inf"), "inf"), (float("-inf"), "-inf")])
def test_non_finite_float_echo_labels_are_exact(bad, label):  # GF-1
    r = _refusal(_prepare(_req(contexts=("alpha", bad))), "INVALID_REQUEST")
    assert r.to_dict()["request"]["contexts"][1] == {"type": "float", "value": label}


def test_multi_holder_message_names_holders_in_sorted_order():  # GF-2
    r = _refusal(_prepare(_req(contexts=("alpha",), refs=("D-3",)), packages=_three_packages()), "CONFLICTING_SCOPE")
    assert r.message == "D-3 held by alphabet, beta, not by 'alpha'"
