"""EKS-118 G-3 slice 2: what produced a briefing (execution identity), and the honest
reproducibility claim.

Governing: EKS-ADR-G3-01 §4.3 items 4-6, §4.7.1, §4.10, §4.11; AC-15, FC-13; acceptance
conditions §10.2(b) (the entry point is part of the tool identity) and (d) (NOT_REPRODUCIBLE
whenever a required identity is incomplete).

Five identities, kept apart: 1 source snapshot · 2 tool implementation · 3 dependency ·
4 runtime · 5 configuration. Two claims, kept apart: `source_snapshot_reproducible` and
`execution` (REPRODUCIBLE only if all five are complete). Package drift is reported, never
reconciled. Real throwaway git repositories; synthetic data only.
"""
from __future__ import annotations

import hashlib
import importlib.metadata
import json
import os
import platform
import subprocess

import pytest

from knowledgeos.governance.engineering_path.adapters.cli import main
from knowledgeos.governance.engineering_path.tests.test_pinned_sources import PACKAGE, SCHEMA, _git

TOOL_ENTRY = "#!/usr/bin/env python3\n# entry point (synthetic)\n"
TOOL_MODULE = "import yaml\nfrom pathlib import Path\nfrom . import sibling\n"


@pytest.fixture
def repo(tmp_path, monkeypatch):
    """A repository holding the record, schema, package and a synthetic 'tool' whose files
    stand in for the entry point and the imported repository modules."""
    from knowledgeos.governance.engineering_path.adapters import briefing_cli
    monkeypatch.setattr(briefing_cli, "_new_id", lambda: "b-0002")
    monkeypatch.setattr(briefing_cli, "_now", lambda: "2026-12-09T00:00:00Z")
    r = tmp_path / "repo"
    r.mkdir()
    _git(r, "init", "-q")
    _git(r, "symbolic-ref", "HEAD", "refs/heads/main")
    (r / "docs").mkdir()
    (r / "docs" / "record.md").write_text("Clause of D-1.\n", encoding="utf-8")
    _git(r, "add", "docs/record.md")
    _git(r, "commit", "-q", "-m", "record")
    record = _git(r, "rev-parse", "HEAD")
    (r / "tool").mkdir()
    (r / "tool" / "entry.py").write_text(TOOL_ENTRY, encoding="utf-8")
    (r / "tool" / "mod.py").write_text(TOOL_MODULE, encoding="utf-8")
    (r / "contexts.yaml").write_text(SCHEMA, encoding="utf-8")
    (r / "package.yaml").write_text(PACKAGE.replace("RECORD", record), encoding="utf-8")
    _git(r, "add", "tool", "contexts.yaml", "package.yaml")
    _git(r, "commit", "-q", "-m", "tool, schema and package")
    monkeypatch.setattr(briefing_cli, "_tool_files",
                        lambda: (r / "tool" / "entry.py", [r / "tool" / "mod.py"]))
    return r


def _run(capsys, repo, *extra, fmt="json", package="package.yaml"):
    argv = ["briefing", "--schema", str(repo / "contexts.yaml"), "--repo-root", str(repo),
            "--observations", str(repo.parent / "obs" / "briefing.jsonl"), "--format", fmt,
            "--package", str(repo / package), "--context", "alpha", *extra]
    rc = main(argv)
    out = capsys.readouterr()
    return rc, (json.loads(out.out) if fmt == "json" and out.out.strip() else out.out), out.err


def _blob(repo, path, rev="HEAD"):
    return _git(repo, "rev-parse", f"{rev}:{path}")


# --- AC-15: every briefing carries the five identities and both claims --------------------

def test_every_briefing_carries_five_identities_and_two_claims(capsys, repo):
    rc, out, err = _run(capsys, repo)
    assert rc == 0, err
    ids = out["execution_identity"]
    assert set(ids) == {"source_snapshot", "tool", "dependency", "runtime", "configuration"}
    rep = out["reproducibility"]
    assert set(rep) >= {"source_snapshot_reproducible", "execution", "incomplete", "use"}
    assert rep["execution"] == "NOT_REPRODUCIBLE"
    assert any(x.startswith("3 dependency:") for x in rep["incomplete"])
    assert rep["use"] == "diagnostic only; never validation evidence"


def test_a_refusal_also_carries_the_identities(capsys, repo):
    (repo / "only-here.yaml").write_text("x: 1\n", encoding="utf-8")
    rc, out, err = _run(capsys, repo, package="only-here.yaml")
    assert rc == 1, err
    assert out["reproducibility"]["execution"] == "NOT_REPRODUCIBLE"
    assert {"role": "package", "path": "only-here.yaml", "blob": "absent"} in \
        out["execution_identity"]["source_snapshot"]["sources"]
    assert out["reproducibility"]["source_snapshot_reproducible"] is False


# --- identity 1: source snapshot -----------------------------------------------------------

def test_source_identity_names_every_cited_source_by_its_blob_at_the_resolution_commit(capsys, repo):
    rc, out, err = _run(capsys, repo)
    src = out["execution_identity"]["source_snapshot"]
    assert src["resolution_commit"] == _git(repo, "rev-parse", "HEAD")
    assert src["sources"] == [{"role": "schema", "path": "contexts.yaml", "blob": _blob(repo, "contexts.yaml")},
                              {"role": "package", "path": "package.yaml", "blob": _blob(repo, "package.yaml")}]
    assert src["history_fingerprint"] == sorted(_git(repo, "rev-list", "--max-parents=0", "HEAD").split())
    assert src["history_fingerprint_is"] == "metadata, not a repository identity"
    assert (src["shallow"], src["grafts_present"], src["replacement_disabled"]) == (False, False, True)
    assert src["complete"] is True and out["reproducibility"]["source_snapshot_reproducible"] is True


def test_uncommitted_source_edit_does_not_change_the_recorded_blob(capsys, repo):
    (repo / "package.yaml").write_text((repo / "package.yaml").read_text(encoding="utf-8") + "x: 1\n",
                                       encoding="utf-8")
    _, out, _ = _run(capsys, repo)
    [pkg] = [s for s in out["execution_identity"]["source_snapshot"]["sources"] if s["role"] == "package"]
    assert pkg["blob"] == _blob(repo, "package.yaml")


def test_shallow_repository_makes_the_source_snapshot_incomplete(capsys, repo, tmp_path, monkeypatch):
    from knowledgeos.governance.engineering_path.adapters import briefing_cli
    shallow = tmp_path / "shallow"
    _git(tmp_path, "clone", "-q", "--depth", "1", f"file://{repo}", str(shallow))
    monkeypatch.setattr(briefing_cli, "_tool_files", lambda: (shallow / "tool" / "entry.py", []))
    # depth 1 lacks the cited record commit, so the verbatim check refuses (exit 1); the
    # identities are carried by a refusal too, which is what this test needs
    rc, out, err = _run(capsys, shallow)
    assert rc in (0, 1), err
    src = out["execution_identity"]["source_snapshot"]
    assert src["shallow"] is True and src["complete"] is False
    assert "1 source snapshot: shallow repository" in out["reproducibility"]["incomplete"]
    assert out["reproducibility"]["source_snapshot_reproducible"] is False


def test_grafts_file_makes_the_source_snapshot_incomplete(capsys, repo):
    grafts = repo / ".git" / "info" / "grafts"
    grafts.parent.mkdir(parents=True, exist_ok=True)
    grafts.write_text("", encoding="utf-8")
    _, out, _ = _run(capsys, repo)
    assert out["execution_identity"]["source_snapshot"]["grafts_present"] is True
    assert "1 source snapshot: grafts file present" in out["reproducibility"]["incomplete"]


# --- identity 2: tool implementation (incl. the entry point) -------------------------------

def test_tool_identity_names_the_entry_point_and_modules_with_blobs(capsys, repo):
    _, out, _ = _run(capsys, repo)
    tool = out["execution_identity"]["tool"]
    assert tool["entry_point"] == {"path": "tool/entry.py", "blob": _blob(repo, "tool/entry.py"), "state": "clean"}
    assert tool["modules"] == [{"path": "tool/mod.py", "blob": _blob(repo, "tool/mod.py"), "state": "clean"}]
    assert tool["selection_rules"] == "pre-G-3 contract (no G-3 rule implemented)"
    assert tool["complete"] is True


def test_modified_tool_module_is_named_and_the_briefing_is_still_issued(capsys, repo):  # FC-13
    (repo / "tool" / "mod.py").write_text(TOOL_MODULE + "# edited\n", encoding="utf-8")
    rc, out, err = _run(capsys, repo)
    assert rc == 0, err
    tool = out["execution_identity"]["tool"]
    assert tool["modules"][0]["state"] == "modified" and tool["complete"] is False
    assert "2 tool implementation: tool/mod.py modified" in out["reproducibility"]["incomplete"]
    assert out["reproducibility"]["execution"] == "NOT_REPRODUCIBLE"


def test_modified_entry_point_is_named(capsys, repo):  # acceptance condition 10.2(b)
    (repo / "tool" / "entry.py").write_text(TOOL_ENTRY + "# edited\n", encoding="utf-8")
    _, out, _ = _run(capsys, repo)
    assert out["execution_identity"]["tool"]["entry_point"]["state"] == "modified"
    assert "2 tool implementation: tool/entry.py modified" in out["reproducibility"]["incomplete"]


def test_untracked_tool_module_is_named(capsys, repo, monkeypatch):
    from knowledgeos.governance.engineering_path.adapters import briefing_cli
    (repo / "tool" / "new.py").write_text("x = 1\n", encoding="utf-8")
    monkeypatch.setattr(briefing_cli, "_tool_files",
                        lambda: (repo / "tool" / "entry.py", [repo / "tool" / "mod.py", repo / "tool" / "new.py"]))
    _, out, _ = _run(capsys, repo)
    assert {"path": "tool/new.py", "blob": "absent", "state": "untracked"} in out["execution_identity"]["tool"]["modules"]
    assert "2 tool implementation: tool/new.py untracked" in out["reproducibility"]["incomplete"]


def test_unidentified_entry_point_is_incomplete(capsys, repo, monkeypatch):
    from knowledgeos.governance.engineering_path.adapters import briefing_cli
    monkeypatch.setattr(briefing_cli, "_tool_files", lambda: (None, [repo / "tool" / "mod.py"]))
    _, out, _ = _run(capsys, repo)
    assert out["execution_identity"]["tool"]["entry_point"] is None
    assert "2 tool implementation: entry point not identified" in out["reproducibility"]["incomplete"]


def test_tool_file_outside_the_repository_is_named_without_its_local_path(capsys, repo, tmp_path, monkeypatch):
    from knowledgeos.governance.engineering_path.adapters import briefing_cli
    outside = tmp_path / "elsewhere.py"
    outside.write_text("x = 1\n", encoding="utf-8")
    monkeypatch.setattr(briefing_cli, "_tool_files", lambda: (repo / "tool" / "entry.py", [outside]))
    _, out, _ = _run(capsys, repo)
    [mod] = out["execution_identity"]["tool"]["modules"]
    assert mod["state"] == "outside the repository" and mod["path"].startswith("outside-repository:")
    assert str(tmp_path) not in json.dumps(out["execution_identity"])


def test_default_tool_files_name_the_real_entry_point_and_package_initialisers():
    from knowledgeos.governance.engineering_path.adapters import briefing_cli
    entry, modules = briefing_cli._tool_files()
    names = {p.as_posix() for p in modules}
    assert any(n.endswith("scripts/knowledgeos/__init__.py") for n in names)
    assert any(n.endswith("scripts/knowledgeos/governance/__init__.py") for n in names)
    assert any(n.endswith("engineering_path/adapters/briefing_cli.py") for n in names)
    assert not any("/tests/" in n for n in names)


# --- identity 3: dependency ------------------------------------------------------------------

def test_dependency_identity_names_pyyaml_and_has_no_declared_identity(capsys, repo):
    _, out, _ = _run(capsys, repo)
    dep = out["execution_identity"]["dependency"]
    assert dep["declared"] == "MISSING" and dep["complete"] is False
    [yaml_dep] = [d for d in dep["imported"] if d["module"] == "yaml"]
    assert yaml_dep["distribution"] == "PyYAML"
    assert yaml_dep["version"] == importlib.metadata.version("PyYAML")
    assert len(yaml_dep["content_sha256"]) == 64
    assert "3 dependency: no declared dependency identity (lock or manifest)" in out["reproducibility"]["incomplete"]


def test_standard_library_and_own_imports_are_not_dependencies(capsys, repo):
    _, out, _ = _run(capsys, repo)
    modules = {d["module"] for d in out["execution_identity"]["dependency"]["imported"]}
    assert modules == {"yaml"}


# --- identity 4: runtime -------------------------------------------------------------------

def test_runtime_identity(capsys, repo):
    _, out, _ = _run(capsys, repo)
    rt = out["execution_identity"]["runtime"]
    assert rt["implementation"] == platform.python_implementation()
    assert rt["version"] == platform.python_version()
    assert rt["build"] == list(platform.python_build())
    assert rt["platform"] == platform.platform()
    assert rt["git"].startswith("git version ")
    assert rt["complete"] is True


# --- identity 5: configuration ---------------------------------------------------------------

def test_configuration_identity_minimises_and_reports_missing_pks_identities(capsys, repo):
    _, out, _ = _run(capsys, repo, "--task", "secret task words")
    cfg = out["execution_identity"]["configuration"]
    assert "secret task words" not in json.dumps(out["execution_identity"])
    assert cfg["arguments"]["task_text_sha256"] == hashlib.sha256(b"secret task words").hexdigest()
    assert cfg["arguments"]["schema"] == "contexts.yaml" and cfg["arguments"]["packages"] == ["package.yaml"]
    assert cfg["arguments"]["format"] == "json" and cfg["arguments"]["contexts"] == ["alpha"]
    assert cfg["package_contract_version"] == "MISSING" and cfg["scope_rule_identity"] == "MISSING"
    assert set(cfg["environment"]) == {"PYTHONPATH_set", "PYTHONNOUSERSITE", "PYTHONIOENCODING", "isolated_mode"}
    assert cfg["complete"] is False
    assert "5 configuration: package contract version MISSING (no PKS-declared field)" in \
        out["reproducibility"]["incomplete"]
    assert "5 configuration: scope-rule identity MISSING (no PKS-declared field)" in \
        out["reproducibility"]["incomplete"]


def test_identities_are_identical_across_runs(capsys, repo):
    _, first, _ = _run(capsys, repo)
    (repo / "noise.txt").write_text("x\n", encoding="utf-8")
    _, second, _ = _run(capsys, repo)
    assert first["execution_identity"] == second["execution_identity"]
    assert first["reproducibility"] == second["reproducibility"]


def test_no_incomplete_identity_ever_claims_reproducible(capsys, repo):
    _, out, _ = _run(capsys, repo)
    rep = out["reproducibility"]
    assert (rep["execution"] == "REPRODUCIBLE") == (rep["incomplete"] == [])


# --- package drift (ADR §4.3 item 4) -----------------------------------------------------------

def test_package_unchanged_path_absent_at_reviewed_commit_is_not_comparable(capsys, repo):
    _, out, _ = _run(capsys, repo)
    [drift] = out["package_drift"]
    assert drift["path"] == "package.yaml"
    assert drift["state"] == "not comparable: package absent at reviewed_at_commit"


def test_package_changed_since_reviewed_commit_is_drifted(capsys, repo):
    reviewed = _git(repo, "rev-parse", "HEAD")   # package.yaml exists here
    p = repo / "package.yaml"
    text = p.read_text(encoding="utf-8")
    old = text.split("reviewed_at_commit: '")[1].split("'")[0]
    p.write_text(text.replace(f"reviewed_at_commit: '{old}'", f"reviewed_at_commit: '{reviewed}'"), encoding="utf-8")
    _git(repo, "commit", "-q", "-am", "review mark")
    _, out, _ = _run(capsys, repo)
    [drift] = out["package_drift"]
    assert drift == {"path": "package.yaml", "reviewed_at_commit": reviewed, "state": "drifted"}


def test_unresolvable_reviewed_commit_is_not_comparable(capsys, repo):
    p = repo / "package.yaml"
    text = p.read_text(encoding="utf-8")
    old = text.split("reviewed_at_commit: '")[1].split("'")[0]
    p.write_text(text.replace(f"reviewed_at_commit: '{old}'", "reviewed_at_commit: 'abc1234'"), encoding="utf-8")
    _git(repo, "commit", "-q", "-am", "unknown review commit")
    _, out, _ = _run(capsys, repo)
    assert out["package_drift"][0]["state"] == "not comparable: reviewed_at_commit does not resolve to a commit"


# --- Markdown ------------------------------------------------------------------------------

def test_markdown_states_execution_and_drift(capsys, repo):
    rc, text, err = _run(capsys, repo, fmt="markdown")
    assert rc == 0, err
    assert "- **Execution:** NOT_REPRODUCIBLE (diagnostic only; never validation evidence)" in text
    assert "- **Source snapshot reproducible:** yes" in text
    assert "- **Package drift:** `package.yaml`: not comparable: package absent at reviewed_at_commit" in text
