"""EKS-118 G-3 slice 1: the briefing reads its sources from ONE resolution commit.

Governing: EKS-ADR-G3-01 §4.3 items 1-3, §4.7.1, §4.11; AC-09, AC-02 (source part);
FC-01..FC-04 (docs/eks/evaluation/20261209-0023-eks-118-g3-adr-eks-adr-g3-01-accepted.md).

- HEAD is resolved once, before any source is read: the RESOLUTION COMMIT.
- The package and the schema are read from Git objects at that commit, never from
  the working tree; an uncommitted change is REPORTED in `dirty_inputs`, never used.
- A source outside the repository or absent at the commit is SOURCE_UNAVAILABLE
  (exit 1, observation recorded); no resolvable commit is a boundary error (exit 2,
  no observation).
- Git runs without inherited GIT_* variables and with object replacement disabled.

Real throwaway git repositories; synthetic schema and package only (no product data).
"""
from __future__ import annotations

import json
import os
import subprocess

import pytest

from knowledgeos.governance.engineering_path.adapters.cli import main

SCHEMA = """\
contexts:
  alpha:
    code_path: src/Alpha
    description: Alpha things.
  beta:
    code_path: src/Beta
    description: Beta things.
"""

PACKAGE = """\
package: alpha-knowledge
knowledge_id: PKG-ALPHA
status: draft (NOT authoritative)
scope:
  context: alpha
reviewed_at_commit: 'RECORD'
consumer_contract: COMMITTED-CONTRACT
decisions:
- id: D-1
  source: docs/record.md#L1
  kind: invariant
  authority: as the source states it
  status_basis: stated
  superseded_by: not recorded
  provenance: {file: docs/record.md, line: 1, commit: 'RECORD'}
  critical: true
  criticality_justification: omission risks a defect
  extract:
  - text: Clause of D-1.
"""


def _git(repo, *args, check=True):
    return subprocess.run(
        ["git", "-C", str(repo), "-c", "user.name=t", "-c", "user.email=t@example.invalid",
         "-c", "core.hooksPath=/dev/null", "-c", "commit.gpgsign=false", *args],
        capture_output=True, text=True, check=check,
        env={k: v for k, v in os.environ.items() if not k.startswith("GIT_")}).stdout.strip()


@pytest.fixture
def repo(tmp_path, monkeypatch):
    """A repository whose HEAD holds the record, the schema and the package."""
    from knowledgeos.governance.engineering_path.adapters import briefing_cli
    monkeypatch.setattr(briefing_cli, "_new_id", lambda: "b-0001")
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
    (r / "contexts.yaml").write_text(SCHEMA, encoding="utf-8")
    (r / "package.yaml").write_text(PACKAGE.replace("RECORD", record), encoding="utf-8")
    _git(r, "add", "contexts.yaml", "package.yaml")
    _git(r, "commit", "-q", "-m", "schema and package")
    return r


def _run(capsys, repo, *extra, package="package.yaml", schema="contexts.yaml"):
    argv = ["briefing", "--schema", str(repo / schema), "--repo-root", str(repo),
            "--observations", str(repo.parent / "obs" / "briefing.jsonl"), "--format", "json"]
    if package is not None:
        argv += ["--package", package if os.path.isabs(package) else str(repo / package)]
    rc = main(argv + list(extra))
    out = capsys.readouterr()
    return rc, (json.loads(out.out) if out.out.strip() else None), out.err


def _observations(repo):
    f = repo.parent / "obs" / "briefing.jsonl"
    return [json.loads(x) for x in f.read_text(encoding="utf-8").splitlines()] if f.exists() else []


def _head(repo):
    return _git(repo, "rev-parse", "HEAD")


# --- the resolution commit ---------------------------------------------------------------

def test_head_commit_is_the_full_resolution_commit(capsys, repo):
    rc, out, err = _run(capsys, repo, "--context", "alpha")
    assert rc == 0, err
    assert out["resolution_commit"] == _head(repo)
    assert out["head_commit"] == out["resolution_commit"]
    assert out["head_state"] == "branch" and out["head_branch"] == "main"
    assert out["dirty_inputs"] == []
    assert _observations(repo)[0]["head_commit"] == _head(repo)


def test_detached_head_is_reported_not_resolved_silently(capsys, repo):  # FC-04
    _git(repo, "checkout", "-q", "--detach", "HEAD")
    rc, out, err = _run(capsys, repo, "--context", "alpha")
    assert rc == 0, err
    assert out["head_state"] == "detached" and out["head_branch"] is None
    assert out["resolution_commit"] == _head(repo)


# --- sources are read from the commit, never the working tree (AC-09) -----------------

def test_uncommitted_package_edit_is_reported_and_not_used(capsys, repo):
    p = repo / "package.yaml"
    p.write_text(p.read_text(encoding="utf-8").replace("COMMITTED-CONTRACT", "WORKING-TREE-CONTRACT"),
                 encoding="utf-8")
    rc, out, err = _run(capsys, repo, "--context", "alpha")
    assert rc == 0, err
    assert out["result"]["package"]["consumer_contract"] == "COMMITTED-CONTRACT"
    assert "WORKING-TREE-CONTRACT" not in json.dumps(out)
    assert out["dirty_inputs"] == [{"path": "package.yaml", "kind": "modified"}]


def test_uncommitted_schema_edit_is_reported_and_not_used(capsys, repo):
    (repo / "contexts.yaml").write_text(SCHEMA.replace("src/Alpha", "src/Moved"), encoding="utf-8")
    rc, out, err = _run(capsys, repo, "--path", "src/Alpha/X.php")
    assert rc == 0, err
    assert out["result"]["context"] == "alpha"
    assert out["dirty_inputs"] == [{"path": "contexts.yaml", "kind": "modified"}]


def test_package_deleted_from_the_working_tree_is_still_read_from_the_commit(capsys, repo):
    (repo / "package.yaml").unlink()
    rc, out, err = _run(capsys, repo, "--context", "alpha")
    assert rc == 0, err
    assert out["result"]["package"]["knowledge_id"] == "PKG-ALPHA"
    assert out["dirty_inputs"] == [{"path": "package.yaml", "kind": "deleted"}]


def test_result_is_identical_across_working_tree_states(capsys, repo):  # AC-02, source part
    _, first, _ = _run(capsys, repo, "--context", "alpha")
    (repo / "unrelated.txt").write_text("noise\n", encoding="utf-8")
    p = repo / "package.yaml"
    p.write_text(p.read_text(encoding="utf-8") + "extra: working tree only\n", encoding="utf-8")
    _, second, _ = _run(capsys, repo, "--context", "alpha")
    assert first["result"] == second["result"]


# --- sources that cannot be pinned -------------------------------------------------------

def test_package_only_in_the_working_tree_is_source_unavailable(capsys, repo):  # FC-02
    (repo / "new.yaml").write_text((repo / "package.yaml").read_text(encoding="utf-8"), encoding="utf-8")
    rc, out, err = _run(capsys, repo, "--context", "alpha", package="new.yaml")
    assert rc == 1, err
    assert out["result"]["reason"] == "SOURCE_UNAVAILABLE"
    assert "not at the resolution commit" in out["result"]["message"]
    assert out["dirty_inputs"] == [{"path": "new.yaml", "kind": "untracked"}]
    [obs] = _observations(repo)
    assert obs["outcome"] == "refusal" and obs["reason"] == "SOURCE_UNAVAILABLE"


def test_package_outside_the_repository_is_source_unavailable(capsys, repo, tmp_path_factory):  # FC-03
    outside = tmp_path_factory.mktemp("elsewhere") / "pkg.yaml"
    outside.write_text((repo / "package.yaml").read_text(encoding="utf-8"), encoding="utf-8")
    rc, out, err = _run(capsys, repo, "--context", "alpha", package=str(outside))
    assert rc == 1, err
    assert out["result"]["reason"] == "SOURCE_UNAVAILABLE"
    assert str(outside.parent) not in json.dumps(out["result"])
    assert len(_observations(repo)) == 1


def test_schema_only_in_the_working_tree_is_source_unavailable(capsys, repo):
    (repo / "other.yaml").write_text(SCHEMA, encoding="utf-8")
    rc, out, err = _run(capsys, repo, "--context", "alpha", schema="other.yaml")
    assert rc == 1, err
    assert out["result"]["reason"] == "SOURCE_UNAVAILABLE"
    assert "not at the resolution commit" in out["result"]["message"]


# --- no resolution commit: boundary error, nothing recorded -----------------------------

def test_unborn_head_is_a_boundary_error_without_observation(capsys, tmp_path):  # FC-01
    r = tmp_path / "unborn"
    r.mkdir()
    _git(r, "init", "-q")
    (r / "contexts.yaml").write_text(SCHEMA, encoding="utf-8")
    (r / "package.yaml").write_text(PACKAGE, encoding="utf-8")
    rc, out, err = _run(capsys, r, "--context", "alpha")
    assert rc == 2 and out is None
    assert "resolution commit" in err
    assert _observations(r) == []


def test_root_outside_a_work_tree_is_a_boundary_error_without_observation(capsys, tmp_path):
    r = tmp_path / "plain"
    r.mkdir()
    (r / "contexts.yaml").write_text(SCHEMA, encoding="utf-8")
    (r / "package.yaml").write_text(PACKAGE, encoding="utf-8")
    rc, out, err = _run(capsys, r, "--context", "alpha")
    assert rc == 2 and out is None
    assert _observations(r) == []


# --- git hygiene (ADR §4.3 item 3) -------------------------------------------------------

def test_inherited_git_dir_does_not_redirect_the_snapshot(capsys, repo, tmp_path, monkeypatch):
    other = tmp_path / "other"
    other.mkdir()
    _git(other, "init", "-q")
    monkeypatch.setenv("GIT_DIR", str(other / ".git"))
    rc, out, err = _run(capsys, repo, "--context", "alpha")
    assert rc == 0, err
    monkeypatch.delenv("GIT_DIR")
    assert out["resolution_commit"] == _head(repo)


def test_replacement_objects_are_not_used(capsys, repo):
    head = _head(repo)
    original = _git(repo, "rev-parse", f"{head}:package.yaml")
    replacement = subprocess.run(
        ["git", "-C", str(repo), "hash-object", "-w", "--stdin"], check=True, capture_output=True, text=True,
        input=(repo / "package.yaml").read_text(encoding="utf-8").replace("COMMITTED-CONTRACT", "REPLACED"),
    ).stdout.strip()
    _git(repo, "replace", original, replacement)
    rc, out, err = _run(capsys, repo, "--context", "alpha")
    assert rc == 0, err
    assert out["result"]["package"]["consumer_contract"] == "COMMITTED-CONTRACT"


# --- the Markdown briefing states what it reflects (ADR §4.11) --------------------------

def test_markdown_names_the_resolution_commit_and_the_uncommitted_inputs(capsys, repo):
    (repo / "package.yaml").write_text(
        (repo / "package.yaml").read_text(encoding="utf-8") + "extra: x\n", encoding="utf-8")
    argv = ["briefing", "--schema", str(repo / "contexts.yaml"), "--repo-root", str(repo),
            "--observations", str(repo.parent / "obs" / "briefing.jsonl"), "--format", "markdown",
            "--package", str(repo / "package.yaml"), "--context", "alpha"]
    assert main(argv) == 0
    text = capsys.readouterr().out
    assert f"- **Resolution commit:** `{_head(repo)}` (branch `main`); sources are read from this commit" in text
    assert ("- **Uncommitted inputs (reported, not used; the briefing reflects the committed snapshot):** "
            "`package.yaml` (modified)") in text
