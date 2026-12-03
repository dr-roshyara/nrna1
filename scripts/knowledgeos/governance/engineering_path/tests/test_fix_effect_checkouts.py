"""EKS-122 K-2 S3: read-only checkout facts (identity, provenance, integrity). RED first.

Everything runs against throwaway git repositories under tmp_path; the fixture itself
provisions identity files by hand (provisioning is NOT part of the tool).
Tests named `test_guard_*` already hold against the stubs.
"""
from __future__ import annotations

import json
import os
import shutil
import subprocess
from pathlib import Path

import pytest

from knowledgeos.governance.engineering_path.adapters.checkout_facts import (
    IDENTITY_FILE,
    content_facts,
    fingerprint,
    list_worktrees,
    observe_checkouts,
)
from knowledgeos.governance.engineering_path.application.fix_effect import (
    assess,
    parse_identity_record,
)
from knowledgeos.governance.engineering_path.domain.fix_declarations import parse_fix_declarations
from knowledgeos.governance.engineering_path.domain.fix_effect import (
    CarrierPolicy,
    Effect,
    IdentityState as I,
    Provenance as P,
    Requirement,
    Verdict as V,
    resolve_identities,
)

GIT_ENV = {**os.environ, "GIT_AUTHOR_NAME": "t", "GIT_AUTHOR_EMAIL": "t@example.invalid",
           "GIT_COMMITTER_NAME": "t", "GIT_COMMITTER_EMAIL": "t@example.invalid",
           "GIT_CONFIG_GLOBAL": os.devnull, "GIT_CONFIG_NOSYSTEM": "1"}


def git(cwd, *args):
    return subprocess.run(["git", "-C", str(cwd), *args], check=True, capture_output=True,
                          text=True, env=GIT_ENV).stdout.strip()


@pytest.fixture
def repo(tmp_path):
    main = tmp_path / "main"
    main.mkdir()
    git(main, "init", "-q", "-b", "trunk")
    (main / "src").mkdir()
    (main / "src" / "fix.py").write_text("FIXED = True\n")
    git(main, "add", ".")
    git(main, "commit", "-q", "-m", "fix")
    git(main, "worktree", "add", "-q", "-b", "feature", str(tmp_path / "wt1"))
    git(main, "worktree", "add", "-q", "--detach", str(tmp_path / "wt2"))
    return main


def real(p):
    return str(Path(p).resolve())


def git_dir(wt):
    return real(git(wt, "rev-parse", "--path-format=absolute", "--git-dir"))


def provision(wt, cid, uuid):
    """Test-only stand-in for the separate, authorised provisioning act."""
    record = {"checkout_id": cid, "instance_uuid": uuid, "git_dir": git_dir(wt), "worktree_path": real(wt)}
    Path(git(wt, "rev-parse", "--path-format=absolute", "--git-path", IDENTITY_FILE)).write_text(
        json.dumps(record))
    return record


U0, U1, U2 = ("00000000-0000-4000-8000-00000000000%d" % i for i in range(3))


def by_path(observed):
    return {o.worktree_path: o for o in observed}


def resolved(repo, uuids=None):
    observed = observe_checkouts(repo)
    return {o.worktree_path: r for o, r in zip(observed, resolve_identities(observed, uuids or {}))}


# --- listing ------------------------------------------------------------------------------

def test_main_and_linked_worktrees_are_listed_with_their_metadata(repo):
    wts = {real(w["path"]): w for w in list_worktrees(repo)}
    t = repo.parent
    assert set(wts) == {real(repo), real(t / "wt1"), real(t / "wt2")}
    assert wts[real(t / "wt1")]["branch"] == "refs/heads/feature"
    assert wts[real(t / "wt2")]["detached"] is True
    assert all(len(w["head"]) == 40 for w in wts.values())


# --- identity -----------------------------------------------------------------------------

def test_each_checkout_reads_its_own_git_directory(repo):
    t = repo.parent
    provision(t / "wt1", "pd-wt1", U1)
    obs = by_path(observe_checkouts(repo))
    assert obs[real(t / "wt1")].record.checkout_id == "pd-wt1"
    assert obs[real(t / "wt1")].git_dir == git_dir(t / "wt1") != git_dir(repo)
    assert obs[real(repo)].record is None and obs[real(repo)].record_problem == "missing"


def test_a_linked_worktree_never_inherits_the_main_identity(repo):
    t = repo.parent
    provision(repo, "main", U0)  # lands in the shared common directory, by git's design
    r = resolved(repo)
    assert r[real(repo)].state is I.OK and r[real(repo)].checkout_id == "main"
    for wt in ("wt1", "wt2"):
        assert r[real(t / wt)].state is I.UNIDENTIFIED and r[real(t / wt)].reason == "missing"


def test_malformed_identity_is_unidentified(repo):
    t = repo.parent
    Path(git(t / "wt1", "rev-parse", "--path-format=absolute", "--git-path", IDENTITY_FILE)).write_text("{not json")
    r = resolved(repo)[real(t / "wt1")]
    assert (r.state, r.reason) == (I.UNIDENTIFIED, "malformed")


@pytest.mark.skipif(os.geteuid() == 0, reason="root can read a mode-000 file")
def test_unreadable_identity_is_unidentified(repo):
    t = repo.parent
    f = Path(git(t / "wt1", "rev-parse", "--path-format=absolute", "--git-path", IDENTITY_FILE))
    f.write_text("{}")
    f.chmod(0)
    try:
        r = resolved(repo)[real(t / "wt1")]
        assert (r.state, r.reason) == (I.UNIDENTIFIED, "unreadable")
    finally:
        f.chmod(0o600)


def test_branch_rename_and_detached_head_keep_the_identity(repo):
    t = repo.parent
    provision(t / "wt1", "pd-wt1", U1)
    provision(t / "wt2", "pd-wt2", U2)
    git(t / "wt1", "branch", "-m", "feature", "renamed")
    obs = by_path(observe_checkouts(repo))
    assert obs[real(t / "wt1")].branch == "refs/heads/renamed"
    assert obs[real(t / "wt2")].branch is None
    r = resolved(repo)
    assert (r[real(t / "wt1")].state, r[real(t / "wt2")].state) == (I.OK, I.OK)


def test_a_moved_worktree_drifts(repo):
    t = repo.parent
    provision(t / "wt1", "pd-wt1", U1)
    git(repo, "worktree", "move", str(t / "wt1"), str(t / "wt1-moved"))
    r = resolved(repo)[real(t / "wt1-moved")]
    assert (r.state, r.checkout_id) == (I.DRIFT, "pd-wt1")


def test_a_deleted_worktree_is_stale(repo):
    t = repo.parent
    shutil.rmtree(t / "wt2")
    r = resolved(repo)[real(t / "wt2")]
    assert (r.state, r.reason) == (I.UNIDENTIFIED, "stale")


def test_a_copied_identity_file_is_a_conflict(repo):
    t = repo.parent
    provision(t / "wt1", "pd-wt1", U1)
    src = Path(git(t / "wt1", "rev-parse", "--path-format=absolute", "--git-path", IDENTITY_FILE))
    shutil.copy(src, git(t / "wt2", "rev-parse", "--path-format=absolute", "--git-path", IDENTITY_FILE))
    r = resolved(repo)
    assert r[real(t / "wt1")].state is I.CONFLICT and r[real(t / "wt2")].state is I.CONFLICT


def test_one_broken_checkout_does_not_abort_the_scan(repo):
    """Review F1: a damaged worktree is reported as uninspectable; the others are still assessed."""
    t = repo.parent
    provision(repo, "main", U0)
    provision(t / "wt2", "pd-wt2", U2)
    (t / "wt1" / ".git").write_text("gitdir: /nonexistent/eks-122-broken\n")
    r = resolved(repo)
    assert (r[real(t / "wt1")].state, r[real(t / "wt1")].reason) == (I.UNIDENTIFIED, "uninspectable")
    assert (r[real(repo)].state, r[real(t / "wt2")].state) == (I.OK, I.OK)


def test_an_inspected_checkout_without_identity_stays_missing_not_uninspectable(repo):
    r = resolved(repo)[real(repo.parent / "wt1")]
    assert (r.state, r.reason) == (I.UNIDENTIFIED, "missing")


@pytest.mark.parametrize("var", ["GIT_DIR", "GIT_WORK_TREE", "GIT_INDEX_FILE", "GIT_COMMON_DIR"])
def test_inherited_git_variables_cannot_redirect_inspection(repo, monkeypatch, var):
    """Review F5: e.g. inside a git hook GIT_DIR is set; each checkout must still be inspected as itself."""
    t = repo.parent
    provision(repo, "main", U0)
    provision(t / "wt1", "pd-wt1", U1)
    provision(t / "wt2", "pd-wt2", U2)
    clean = {str(w): fingerprint(w) for w in (repo, t / "wt1")}
    value = {"GIT_DIR": str(repo / ".git"), "GIT_WORK_TREE": str(repo),
             "GIT_INDEX_FILE": str(t / "elsewhere-index"), "GIT_COMMON_DIR": str(t / "nowhere")}[var]
    monkeypatch.setenv(var, value)
    snapshot = dict(os.environ)
    states = {p: (x.state, x.checkout_id) for p, x in resolved(repo).items()}
    assert states == {real(repo): (I.OK, "main"), real(t / "wt1"): (I.OK, "pd-wt1"),
                      real(t / "wt2"): (I.OK, "pd-wt2")}
    assert {str(w): fingerprint(w) for w in (repo, t / "wt1")} == clean
    assert dict(os.environ) == snapshot  # the caller's environment is not mutated


def test_an_unidentified_checkout_has_an_unknown_requirement(repo):
    """Review F4: without a resolved identity the requirement is unknown, not 'no requirement'."""
    t = repo.parent
    provision(repo, "main", U0)
    provision(t / "wt1", "pd-wt1", U1)
    git(repo, "worktree", "move", str(t / "wt1"), str(t / "wt1-moved"))   # drift
    blob = git(repo, "rev-parse", "HEAD:src/fix.py")
    policy = CarrierPolicy(checkouts={"main": U0, "pd-wt1": U1},
                           required={"EKS-1": frozenset({"main", "pd-wt1"})}, excluded={})
    observed = observe_checkouts(repo)
    rows = {a.worktree_path: a for a in assess(decls_for(blob), policy, observed, {})}
    assert rows[real(t / "wt2")].requirement.name == "UNKNOWN"        # unidentified
    assert rows[real(t / "wt1-moved")].requirement.name == "UNKNOWN"  # drifted
    assert rows[real(repo)].requirement is Requirement.REQUIRED
    assert all(rows[p].verdict is V.UNKNOWN for p in rows)


@pytest.mark.parametrize("text", [
    # review F6: a trailing newline after the uuid is not a valid identity
    '{"checkout_id": "x", "instance_uuid": "%s\\n", "git_dir": "/g", "worktree_path": "/w"}' % U1,
    "", "{}", "[]", '{"checkout_id": "x"}',
                                  '{"checkout_id": "", "instance_uuid": "%s", "git_dir": "/g", "worktree_path": "/w"}' % U1,
                                  '{"checkout_id": "x", "instance_uuid": "nope", "git_dir": "/g", "worktree_path": "/w"}',
                                  '{"checkout_id": "x", "instance_uuid": "%s", "git_dir": "rel", "worktree_path": "/w"}' % U1])
def test_malformed_identity_text_is_rejected(text):
    assert parse_identity_record(text) is None


def test_well_formed_identity_text_is_accepted():
    r = parse_identity_record(json.dumps({"checkout_id": "pd-s5", "instance_uuid": U1,
                                          "git_dir": "/r/.git/worktrees/s5", "worktree_path": "/s5"}))
    assert (r.checkout_id, r.instance_uuid, r.git_dir, r.worktree_path) == ("pd-s5", U1, "/r/.git/worktrees/s5", "/s5")


# --- provenance facts ---------------------------------------------------------------------

def test_content_facts_for_clean_modified_new_and_deleted_files(repo):
    blob = git(repo, "rev-parse", "HEAD:src/fix.py")
    assert content_facts(repo, ["src/fix.py"]) == {"src/fix.py": (blob, blob)}
    (repo / "src" / "fix.py").write_text("FIXED = False\n")
    working, committed = content_facts(repo, ["src/fix.py"])["src/fix.py"]
    assert committed == blob and working not in (None, blob)
    (repo / "src" / "new.py").write_text("x\n")
    assert content_facts(repo, ["src/new.py"])["src/new.py"][1] is None
    (repo / "src" / "fix.py").unlink()
    assert content_facts(repo, ["src/fix.py"])["src/fix.py"] == (None, blob)
    assert content_facts(repo, ["src/none.py"])["src/none.py"] == (None, None)


# --- assessment (S1–S3: no witnesses run) --------------------------------------------------

def decls_for(blob):
    c = "1" * 40
    return parse_fix_declarations({"version": 1, "fixes": [{
        "id": "EKS-1", "record": "r.md", "acceptance_commit": "2" * 40, "parent_commit": c,
        "components": [{"path": "src/fix.py", "role": "REQUIRED_OWNED"}],
        "accepted_content": {"src/fix.py": [blob]},
        "witnesses": [{"id": "W-1", "version": 1, "kind": "behavioural", "commit": "2" * 40,
                       "file": "t.py", "sha256": "c" * 64, "tests": ["t.py::test_a"],
                       "qualification": {"before": {"commit": c, "outcome": "FAIL", "evidence_sha256": "d" * 64},
                                         "after": {"commit": "2" * 40, "outcome": "PASS",
                                                   "evidence_sha256": "e" * 64}}}]}]})


def test_assessment_separates_facts_from_judgement(repo):
    t = repo.parent
    provision(repo, "main", U0)
    provision(t / "wt1", "pd-wt1", U1)
    provision(t / "wt2", "pd-wt2", U2)
    blob = git(repo, "rev-parse", "HEAD:src/fix.py")
    decls = decls_for(blob)
    policy = CarrierPolicy(checkouts={"main": U0, "pd-wt1": U1, "pd-wt2": U2},
                           required={"EKS-1": frozenset({"main", "pd-wt1"})},
                           excluded={"EKS-1": frozenset({"pd-wt2"})})
    observed = observe_checkouts(repo)
    content = {o.worktree_path: content_facts(Path(o.worktree_path), ["src/fix.py"]) for o in observed}
    rows = {(a.checkout_id, a.fix_id): a for a in assess(decls, policy, observed, content)}
    main = rows[("main", "EKS-1")]
    assert (main.requirement, main.effect, main.provenance, main.verdict) == (
        Requirement.REQUIRED, Effect.UNDETERMINED, P.ACCEPTED_IMPLEMENTATION, V.UNKNOWN)
    excl = rows[("pd-wt2", "EKS-1")]
    assert (excl.effect, excl.verdict) == (Effect.NOT_EVALUATED, V.EXCLUDED)
    # with a (future S4) witness result, the same facts become a judgement
    effects = {(real(repo), "EKS-1"): Effect.IN_EFFECT, (real(t / "wt1"), "EKS-1"): Effect.NOT_IN_EFFECT,
               (real(t / "wt2"), "EKS-1"): Effect.IN_EFFECT}
    rows = {(a.checkout_id, a.fix_id): a for a in assess(decls, policy, observed, content, effects)}
    assert rows[("main", "EKS-1")].verdict is V.COMPLIANT
    assert rows[("pd-wt1", "EKS-1")].verdict is V.VIOLATION
    assert rows[("pd-wt2", "EKS-1")].effect is Effect.NOT_EVALUATED  # excluded: never evaluated


def test_uncommitted_content_is_never_compliant(repo):
    provision(repo, "main", U0)
    blob = git(repo, "rev-parse", "HEAD:src/fix.py")
    (repo / "src" / "fix.py").write_text("FIXED = 'locally'\n")
    observed = [o for o in observe_checkouts(repo) if o.worktree_path == real(repo)]
    content = {real(repo): content_facts(repo, ["src/fix.py"])}
    policy = CarrierPolicy(checkouts={"main": U0}, required={"EKS-1": frozenset({"main"})}, excluded={})
    (row,) = assess(decls_for(blob), policy, observed, content, {(real(repo), "EKS-1"): Effect.IN_EFFECT})
    assert (row.provenance, row.verdict) == (P.UNCOMMITTED_IMPLEMENTATION, V.UNKNOWN)


# --- read-only integrity ------------------------------------------------------------------

def test_reading_changes_nothing_in_any_checkout(repo):
    t = repo.parent
    provision(t / "wt1", "pd-wt1", U1)
    (t / "wt1" / "src" / "fix.py").write_text("dirty\n")       # a dirty, stat-stale checkout
    (t / "wt2" / "untracked.txt").write_text("u\n")
    wts = [repo, t / "wt1", t / "wt2"]
    before = {str(w): fingerprint(w) for w in wts}
    index_mtimes = {str(w): Path(git(w, "rev-parse", "--path-format=absolute", "--git-path", "index")).stat().st_mtime_ns
                    for w in wts}
    observed = observe_checkouts(repo)
    for o in observed:
        content_facts(Path(o.worktree_path), ["src/fix.py", "untracked.txt"])
    after = {str(w): fingerprint(w) for w in wts}
    assert before == after and all(before.values())
    assert index_mtimes == {str(w): Path(git(w, "rev-parse", "--path-format=absolute", "--git-path", "index")).stat().st_mtime_ns
                            for w in wts}


def test_the_fingerprint_notices_a_change(repo):
    before = fingerprint(repo)
    (repo / "src" / "fix.py").write_text("changed\n")
    assert fingerprint(repo) != before
    before = fingerprint(repo)
    (repo / "new-untracked.txt").write_text("n\n")
    assert fingerprint(repo) != before
