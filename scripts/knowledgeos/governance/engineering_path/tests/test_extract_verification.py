"""EKS-110: the briefing delivers the operative rule, with per-clause provenance.

Behaviour under test (plan docs/plans/20261130-1000-eks-110-briefing-operative-rule-plan.md, T-1 … T-11):
- an extract clause may carry its OWN source {file, line, commit}; without one it is
  the item's provenance (backward compatible);
- a malformed clause source is a malformed package;
- every critical clause is checked VERBATIM against the line it cites, at the commit it
  cites. The only normalisation is the package's documented one: Markdown bold (`**`)
  removed from the source line. Never fuzzy;
- a mismatch refuses the briefing (EXTRACT_NOT_VERBATIM); a source absent at its commit
  refuses it (SOURCE_UNAVAILABLE). Fail closed: never a briefing with an unverified quote;
- output shows a clause's own provenance (JSON always, Markdown where it differs from
  the item's);
- the motivating case (EKS-108): the Membership pilot's D-210 delivers the direction
  rule from the text D-210 accepts, and it verifies against git.

The tool checks THAT a text is quoted exactly, never WHAT it means (records, never decides).
"""
from __future__ import annotations

import copy
import json
import subprocess
from pathlib import Path

import pytest

from .snapshot_double import WorkingTreeSnapshot
from .test_briefing import CONTEXTS, PILOT, SCHEMA, REPO, _item, _package, _req

# Stage A (RED) marked the tests that need EKS-110 code strict xfail; stage B removed the marker.
RED = pytest.mark.xfail(strict=True, reason="EKS-110 RED: not implemented yet")


def _domain():
    from ..domain import briefing
    return briefing


def _application():
    from ..application import briefing
    return briefing


class FakeLines:
    """A SourceLines double: {(file, commit, line): text}; anything else is absent."""

    def __init__(self, lines):
        self.lines = dict(lines)
        self.calls = []

    def __call__(self, file, commit, line):
        self.calls.append((file, commit, line))
        return self.lines.get((file, commit, line))


def _item_with_sourced_clause(text="Operative rule.", source=None):
    item = _item("D-1")
    item["extract"] = [
        {"text": "Clause of D-1."},
        {"label": "Accepted text :77", "text": text,
         "source": source if source is not None else {"file": "docs/accepted.md", "line": 77, "commit": "def5678"}},
    ]
    return item


def _lines_for(item_line="Clause of D-1. Not implied: anything else.", accepted_line="- **Operative rule.** more"):
    return FakeLines({("docs/record.md", "abc1234", 1): item_line,
                      ("docs/record.md", "abc1234", 2): "Clause of D-2.",
                      ("docs/accepted.md", "def5678", 77): accepted_line})


def _prepare(items, lines):
    app = _application()
    pkg = _package(items=items)
    return app.prepare_briefing(_req(contexts=("alpha",)), lambda: copy.deepcopy(CONTEXTS),
                                lambda: [copy.deepcopy(pkg)], source_lines=lines)


# --- T-1, T-2, T-3: the model and the parser -----------------------------------------------

def test_t1_clause_without_source_still_parses_as_before():  # regression (never RED)
    item = _domain().parse_package(_package()).items[0]
    assert [(c.label, c.text) for c in item.extract] == [(None, "Clause of D-1."), ("Not implied:", "Not implied: anything else.")]


def test_t1_clause_without_source_has_no_own_provenance_and_parses_as_before():
    d = _domain()
    item = d.parse_package(_package()).items[0]
    assert [(c.label, c.text) for c in item.extract] == [(None, "Clause of D-1."), ("Not implied:", "Not implied: anything else.")]
    assert all(c.provenance is None for c in item.extract)
    assert [d.clause_provenance(item, c) for c in item.extract] == [item.provenance, item.provenance]


def test_t2_clause_with_a_source_carries_its_own_provenance():
    d = _domain()
    item = d.parse_package(_package(items=[_item_with_sourced_clause()])).items[0]
    own = item.extract[1].provenance
    assert (own.file, own.line, own.commit) == ("docs/accepted.md", 77, "def5678")
    assert d.clause_provenance(item, item.extract[1]) == own
    assert d.clause_provenance(item, item.extract[0]) == item.provenance


@pytest.mark.parametrize("source", [
    {"file": "docs/accepted.md", "line": 0, "commit": "def5678"},
    {"file": "docs/accepted.md", "line": True, "commit": "def5678"},
    {"file": "docs/accepted.md", "line": "77", "commit": "def5678"},
    {"file": "", "line": 77, "commit": "def5678"},
    {"file": "docs/accepted.md", "line": 77},
    {"file": "docs/accepted.md", "line": 77, "commit": 1234567},
    "docs/accepted.md:77",
])
def test_t3_malformed_clause_source_is_a_malformed_package(source):
    d = _domain()
    with pytest.raises(d.MalformedPackage):
        d.parse_package(_package(items=[_item_with_sourced_clause(source=source)]))


def test_t3_malformed_clause_source_refuses_the_briefing():
    r = _prepare([_item_with_sourced_clause(source={"file": "x.md", "line": 0, "commit": "def5678"})], _lines_for())
    assert r.reason.value == "MALFORMED_PACKAGE"


# --- T-4, T-5, T-6: the verbatim check -----------------------------------------------------

@pytest.mark.parametrize("line", ["Operative rule.", "- **Operative rule.** more", "x **Operative** rule. y"])
def test_t4_text_at_the_cited_line_is_verbatim(line):
    d = _domain()
    assert d.check_clause("Operative rule.", line) is d.ExtractStatus.VERBATIM


@pytest.mark.parametrize("line", [
    "Operative rules.",            # one word altered
    "operative rule.",             # case is not normalised
    "Operative  rule.",            # whitespace is not normalised
    "*Operative* rule.",           # single * (italics) is NOT removed: only ** is (F-8)
    "__Operative__ rule.",         # other Markdown emphasis is not removed
])
def test_t5_altered_text_is_a_mismatch_never_fuzzy(line):
    d = _domain()
    assert d.check_clause("Operative rule.", line) is d.ExtractStatus.MISMATCH


def test_t5_mismatch_refuses_the_briefing_naming_item_clause_and_source():
    r = _prepare([_item_with_sourced_clause(text="Operative rules.")], _lines_for())
    assert r.reason.value == "EXTRACT_NOT_VERBATIM"
    assert "D-1" in r.message and "docs/accepted.md:77" in r.message and "def5678" in r.message


def test_t5_mismatch_in_an_item_clause_without_own_source_also_refuses():
    r = _prepare([_item("D-1")], _lines_for(item_line="Clause of D-1. Not implied: something else."))
    assert r.reason.value == "EXTRACT_NOT_VERBATIM"


def test_t6_source_absent_at_its_commit_refuses_as_source_unavailable():
    d = _domain()
    assert d.check_clause("Operative rule.", None) is d.ExtractStatus.SOURCE_UNAVAILABLE
    lines = _lines_for()
    del lines.lines[("docs/accepted.md", "def5678", 77)]
    r = _prepare([_item_with_sourced_clause()], lines)
    assert r.reason.value == "SOURCE_UNAVAILABLE" and "docs/accepted.md:77" in r.message


def test_verification_failure_of_git_itself_is_not_a_refusal():
    d = _domain()

    def broken(file, commit, line):
        raise d.VerificationUnavailable("git is not runnable")
    with pytest.raises(d.VerificationUnavailable):
        _prepare([_item("D-1")], broken)


def test_only_critical_items_of_the_resolved_package_are_checked():
    lines = _lines_for()
    _prepare([_item("D-1"), _item("D-2", critical=False)], lines)
    assert {c[:2] for c in lines.calls} == {("docs/record.md", "abc1234")}
    assert all(c[2] == 1 for c in lines.calls)


def test_verification_is_required_never_silently_skipped():
    app = _application()
    with pytest.raises(TypeError):
        app.prepare_briefing(_req(contexts=("alpha",)), lambda: copy.deepcopy(CONTEXTS), lambda: [_package()])


def test_verify_extracts_reports_every_clause_in_order():
    d, app = _domain(), _application()
    pkg = d.parse_package(_package(items=[_item_with_sourced_clause(text="Operative rules.")]))
    checks = app.verify_extracts(pkg, _lines_for())
    assert [(c.item_id, c.index, c.status) for c in checks] == [
        ("D-1", 1, d.ExtractStatus.VERBATIM), ("D-1", 2, d.ExtractStatus.MISMATCH)]


# --- T-7: output ----------------------------------------------------------------------------

def test_t7_json_carries_the_clauses_own_provenance_only_where_it_has_one():
    b = _prepare([_item_with_sourced_clause()], _lines_for())
    extract = b.to_dict()["critical"][0]["extract"]
    assert extract[0] == {"label": None, "text": "Clause of D-1."}
    assert extract[1]["provenance"] == {"file": "docs/accepted.md", "line": 77, "commit": "def5678"}


def test_t7_markdown_shows_the_clause_source_where_it_differs_from_the_item():
    from ..adapters.briefing_output import render_markdown, to_strict_json_value
    b = _prepare([_item_with_sourced_clause()], _lines_for())
    doc = to_strict_json_value({"briefing_id": "x", "head_commit": "h", "package_sources": [],
                                "outcome": "briefing", "result": b.to_dict()})
    md = render_markdown(doc)
    assert "`docs/accepted.md:77` at `def5678`" in md
    assert md.count("`docs/record.md:1` at `abc1234`") == 1   # the item line only, not repeated per clause


# --- T-8, T-9: the real package against the real repository (integration) ------------------

def _git_lines():
    from ..adapters.git_source_lines import git_source_lines
    return git_source_lines(REPO)


def _pilot(path="app/Contexts/Membership/Application"):
    from ..adapters.package_files import context_map_loader, package_loader
    return _application().prepare_briefing(_req(paths=(path,)), context_map_loader(SCHEMA),
                                           package_loader([PILOT]), source_lines=_git_lines())


def test_t8_d210_delivers_the_direction_rule_from_the_accepted_text():
    b = _pilot()
    assert not hasattr(b, "reason"), f"refused: {getattr(b, 'message', '')}"
    d210 = next(i for i in b.critical_items if i.id == "D-210")
    operative = [c for c in d210.extract
                 if "never read Membership" in c.text or "never from Membership directly" in c.text]
    assert operative, [c.text for c in d210.extract]
    for c in operative:
        assert c.provenance is not None and c.provenance.file != d210.provenance.file


def test_t9_every_clause_in_the_pilot_package_is_verbatim_in_git():
    from ..adapters.package_files import read_package_file
    d, app = _domain(), _application()
    pkg = d.parse_package(read_package_file(PILOT))
    checks = app.verify_extracts(pkg, _git_lines())
    bad = [(c.item_id, c.index, c.status.value) for c in checks if c.status is not d.ExtractStatus.VERBATIM]
    assert checks and bad == []


def _git(root, *a):
    return subprocess.run(["git", "-C", str(root), "-c", "user.name=t", "-c", "user.email=t@example.invalid",
                           "-c", "core.hooksPath=/dev/null", "-c", "commit.gpgsign=false", "-c", "tag.gpgsign=false",
                           *a], capture_output=True, text=True, check=True).stdout.strip()


@pytest.fixture
def repo(tmp_path):
    """A throwaway repository (F-8: deterministic, never skipped): a.md with three lines
    and a final newline; CRLF file; a branch named like a hex id; an annotated tag."""
    root = tmp_path / "repo"
    root.mkdir()
    _git(root, "init", "-q")
    (root / "a.md").write_text("line one\nline **two**\nline three\n", encoding="utf-8")
    (root / "crlf.md").write_bytes(b"first\r\nsecond\r\n")
    _git(root, "add", "a.md", "crlf.md")
    _git(root, "commit", "-q", "-m", "one")
    head = _git(root, "rev-parse", "HEAD")
    _git(root, "branch", "beef")
    _git(root, "tag", "-a", "-m", "t", "v1")
    return root, head


def _lines_in(root):
    from ..adapters.git_source_lines import git_source_lines
    return git_source_lines(root)


def test_git_adapter_reads_lines_by_full_and_short_commit_id(repo):
    root, head = repo
    lines = _lines_in(root)
    assert [lines("a.md", head, n) for n in (1, 2, 3)] == ["line one", "line **two**", "line three"]
    assert lines("a.md", head[:9], 1) == "line one"
    assert lines("a.md", head.upper(), 1) == "line one"
    assert lines("crlf.md", head, 2) == "second"


def test_git_adapter_refuses_what_is_not_there(repo):
    root, head = repo
    lines = _lines_in(root)
    assert lines("a.md", head, 0) is None
    assert lines("a.md", head, 100) is None
    assert lines("no/such.md", head, 1) is None
    assert lines("a.md", "0" * 40, 1) is None
    assert lines("a.md", "--output=/tmp/x", 1) is None
    assert lines("a.md", "HEAD", 1) is None
    assert lines("-a.md", head, 1) is None


def test_f4_a_final_newline_is_not_an_extra_empty_line(repo):
    root, head = repo
    assert _lines_in(root)("a.md", head, 4) is None


def test_f3_a_branch_named_like_a_hex_id_is_not_a_commit(repo):
    root, head = repo
    assert not head.startswith("beef")          # the branch points at a commit with another id
    assert _lines_in(root)("a.md", "beef", 1) is None


def test_f3_an_annotated_tag_id_is_not_a_commit(repo):
    root, _ = repo
    tag = _git(root, "rev-parse", "v1")
    assert _lines_in(root)("a.md", tag, 1) is None


def test_f3_a_tree_id_is_not_a_commit(repo):
    root, _ = repo
    tree = _git(root, "rev-parse", "HEAD^{tree}")
    assert _lines_in(root)("a.md", tree, 1) is None


def test_f1_nul_in_a_cited_file_is_absent_not_a_crash(repo):
    root, head = repo
    assert _lines_in(root)("docs/rec\0ord.md", head, 1) is None


def test_f1_nul_in_a_cited_commit_is_absent(repo):  # regression: the hex check already refuses it
    root, _ = repo
    assert _lines_in(root)("a.md", "\0", 1) is None


def test_f4_a_root_outside_any_git_work_tree_is_verification_unavailable(tmp_path):
    d = _domain()
    lines = _lines_in(tmp_path)
    with pytest.raises(d.VerificationUnavailable):
        lines("a.md", "abc1234", 1)


# --- T-10, T-11 -----------------------------------------------------------------------------

def test_t10_git_access_lives_only_in_an_adapter():
    pkg = Path(__file__).resolve().parents[1]
    for layer in ("domain", "application"):
        for f in (pkg / layer).glob("*.py"):
            text = f.read_text(encoding="utf-8")
            assert "subprocess" not in text and '"git"' not in text, f"{layer}/{f.name}"
    assert (pkg / "adapters" / "git_source_lines.py").exists()


def test_t11_same_package_and_commit_give_an_identical_briefing():
    a = json.dumps(_pilot().to_dict(), sort_keys=True, default=str)
    b = json.dumps(_pilot().to_dict(), sort_keys=True, default=str)
    assert a == b


# --- the CLI: exit codes and the observation (convention of EKS-83) --------------------------

def _cli(tmp_path, monkeypatch, capsys, source_lines):
    from ..adapters import briefing_cli
    from ..adapters.cli import main
    from .test_cli_briefing import PACKAGE, SCHEMA as CLI_SCHEMA
    monkeypatch.setattr(briefing_cli, "_source_lines", lambda root: source_lines)
    monkeypatch.setattr(briefing_cli, "_snapshot", lambda root: WorkingTreeSnapshot(root, "h" * 40))  # G-3 slice 1
    (tmp_path / "contexts.yaml").write_text(CLI_SCHEMA, encoding="utf-8")
    (tmp_path / "package.yaml").write_text(PACKAGE, encoding="utf-8")
    obs = tmp_path / "obs.jsonl"
    rc = main(["briefing", "--schema", str(tmp_path / "contexts.yaml"), "--repo-root", str(tmp_path),
               "--package", str(tmp_path / "package.yaml"), "--observations", str(obs), "--context", "alpha"])
    out = capsys.readouterr()
    lines = obs.read_text(encoding="utf-8").splitlines() if obs.exists() else []
    return rc, out.out, out.err, [json.loads(x) for x in lines]


def test_cli_mismatch_is_a_recorded_refusal_exit_1(tmp_path, monkeypatch, capsys):
    rc, out, err, obs = _cli(tmp_path, monkeypatch, capsys,
                             FakeLines({("docs/record.md", "abc1234", 1): "Clause of D-one."}))
    assert rc == 1 and json.loads(out)["result"]["reason"] == "EXTRACT_NOT_VERBATIM"
    assert [o["reason"] for o in obs] == ["EXTRACT_NOT_VERBATIM"]


def test_cli_verbatim_clause_gives_the_briefing_exit_0(tmp_path, monkeypatch, capsys):
    rc, out, err, obs = _cli(tmp_path, monkeypatch, capsys,
                             FakeLines({("docs/record.md", "abc1234", 1): "- **Clause of D-1.**"}))
    assert rc == 0, err


def test_cli_git_not_runnable_is_a_boundary_error_exit_2_without_observation(tmp_path, monkeypatch, capsys):
    d = _domain()

    def broken(file, commit, line):
        raise d.VerificationUnavailable("git is not runnable")
    rc, out, err, obs = _cli(tmp_path, monkeypatch, capsys, broken)
    assert rc == 2 and out == "" and obs == [] and "verif" in err


# --- correction round 1: the CLI with the REAL git adapter (no seam patched) -----------------

def _cli_real(tmp_path, monkeypatch, capsys, package_text, root):
    from ..adapters import briefing_cli
    from ..adapters.cli import main
    from .test_cli_briefing import SCHEMA as CLI_SCHEMA
    # G-3 slice 1: schema and package are served by a snapshot double from the root's working
    # tree; the verbatim check below still runs the REAL git adapter against `root`
    monkeypatch.setattr(briefing_cli, "_snapshot", lambda r: WorkingTreeSnapshot(r, "h" * 40))
    (root / "contexts.yaml").write_text(CLI_SCHEMA, encoding="utf-8")
    (root / "package.yaml").write_text(package_text, encoding="utf-8")
    obs = tmp_path / "obs.jsonl"
    rc = main(["briefing", "--schema", str(root / "contexts.yaml"), "--repo-root", str(root),
               "--package", str(root / "package.yaml"), "--observations", str(obs), "--context", "alpha"])
    out = capsys.readouterr()
    lines = obs.read_text(encoding="utf-8").splitlines() if obs.exists() else []
    return rc, out.out, out.err, [json.loads(x) for x in lines]


def _cli_package(head, file="a.md", line=1, text="line one"):
    from .test_cli_briefing import PACKAGE
    pkg = PACKAGE.replace("text: Clause of D-1.", f"text: {text}")
    return pkg.replace("provenance: {file: docs/record.md, line: 1, commit: 'abc1234', capacity_date: direct}",
                       f'provenance: {{file: "{file}", line: {line}, commit: \'{head}\', capacity_date: direct}}')


def test_cli_real_git_verbatim_clause_is_briefed(tmp_path, monkeypatch, capsys, repo):
    root, head = repo
    rc, out, err, obs = _cli_real(tmp_path, monkeypatch, capsys, _cli_package(head), root)
    assert rc == 0, err


def test_cli_absent_cited_line_is_a_recorded_source_unavailable_exit_1(tmp_path, monkeypatch, capsys, repo):
    root, head = repo
    rc, out, err, obs = _cli_real(tmp_path, monkeypatch, capsys, _cli_package(head, line=99), root)
    assert rc == 1 and json.loads(out)["result"]["reason"] == "SOURCE_UNAVAILABLE"
    assert [o["reason"] for o in obs] == ["SOURCE_UNAVAILABLE"]


def test_f1_cli_nul_in_a_cited_file_is_a_recorded_refusal_not_exit_3(tmp_path, monkeypatch, capsys, repo):
    root, head = repo
    rc, out, err, obs = _cli_real(tmp_path, monkeypatch, capsys, _cli_package(head, file="a\\0.md"), root)
    assert rc == 1 and "internal error" not in err, err
    assert [o["reason"] for o in obs] == ["SOURCE_UNAVAILABLE"]


def test_f4_cli_root_outside_a_git_work_tree_is_exit_2_without_observation(tmp_path, monkeypatch, capsys):
    plain = tmp_path / "plain"
    plain.mkdir()
    rc, out, err, obs = _cli_real(tmp_path, monkeypatch, capsys, _cli_package("abc1234"), plain)
    assert rc == 2 and out == "" and obs == [] and "verif" in err
