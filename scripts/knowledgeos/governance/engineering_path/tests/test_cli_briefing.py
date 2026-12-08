"""EKS-83 (S3.2): the `briefing` command and its observation record.

Behaviour under test (S3 commission; EKS-83 story; reviews NF-9, NF-12, EF-5, EF-8, GF-3):
- the command builds a validated ScopeRequest from repeatable arguments (lists,
  never bare strings) and calls the existing use case; no resolution logic in the CLI;
- exit 0 = briefing, 1 = refusal, 2 = usage or boundary error;
- the output is STRICT JSON (no NaN/Infinity tokens; dates described) and names
  the briefing id and the repository commit;
- every briefing or refusal appends exactly one complete observation line;
  usage/boundary errors append none; an unwritable observation file fails the
  invocation (no unrecorded success);
- the observation records what was observed: it never claims agent use, and it
  stores the task text only as a hash and length (no personal data).

Synthetic schema and packages only (the classify-test convention): no product data.
"""
from __future__ import annotations

import hashlib
import json

import pytest

from knowledgeos.governance.engineering_path.adapters.cli import main
from knowledgeos.governance.engineering_path.tests.snapshot_double import WorkingTreeSnapshot

# Stage A (RED, c96e117d0) committed these tests under a module-wide strict xfail;
# stage B removed the marker once the command made all of them pass.

SCHEMA = """\
contexts:
  global:
    code_path: null
    description: Platform-wide knowledge.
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
  paths: [src/Alpha/**]
reviewed_at_commit: 'abc1234'
consumer_contract: do not assume completeness
recorded_on: 2026-11-27
recorded_at: 2026-11-27 10:15:00
decisions:
- id: D-1
  source: docs/record.md#L1
  kind: invariant
  applicability: applies
  authority: as the source states it
  status_basis: stated
  superseded_by: not recorded
  provenance: {file: docs/record.md, line: 1, commit: 'abc1234', capacity_date: direct}
  critical: true
  criticality_justification: omission risks a defect
  extract:
  - text: Clause of D-1.
  selection_basis: the binding clause
conflicts: []
gaps:
- id: G-1
  type: missing
  text: a gap
  score: .nan
  upper: .inf
"""

# EKS-92: stage B (RED, bdce5ab81) marked the defect tests strict xfail; stage C (GREEN) removed the marker.

FIXED_ID = "b-0001"
FIXED_HEAD = "0123456789abcdef0123456789abcdef01234567"
FIXED_NOW = "2026-11-28T12:00:00Z"


def _strict_loads(text):
    def no_constants(name):
        raise ValueError(f"non-strict JSON constant {name}")
    return json.loads(text, parse_constant=no_constants)


@pytest.fixture
def env(tmp_path, monkeypatch):
    from knowledgeos.governance.engineering_path.adapters import briefing_cli
    monkeypatch.setattr(briefing_cli, "_new_id", lambda: FIXED_ID)
    # EKS-118 G-3 slice 1: sources come from a snapshot; this double serves env's files at FIXED_HEAD
    monkeypatch.setattr(briefing_cli, "_snapshot", lambda root: WorkingTreeSnapshot(root, FIXED_HEAD))
    monkeypatch.setattr(briefing_cli, "_now", lambda: FIXED_NOW)
    # EKS-110: the synthetic package's one clause is verbatim at its cited line (the check
    # itself is tested in test_extract_verification.py); every other line is absent
    monkeypatch.setattr(briefing_cli, "_source_lines", lambda root: lambda f, c, n: (
        "Clause of D-1." if (f, c, n) == ("docs/record.md", "abc1234", 1) else None))
    (tmp_path / "contexts.yaml").write_text(SCHEMA, encoding="utf-8")
    (tmp_path / "package.yaml").write_text(PACKAGE, encoding="utf-8")
    return tmp_path


def run(capsys, env, *extra, package=True, observations=True):
    argv = ["briefing", "--schema", str(env / "contexts.yaml"), "--repo-root", str(env)]
    if package:
        argv += ["--package", str(env / "package.yaml")]
    if observations:
        argv += ["--observations", str(env / "obs" / "briefing.jsonl")]
    rc = main(argv + list(extra))
    out = capsys.readouterr()
    return rc, out.out, out.err


def observations(env):
    f = env / "obs" / "briefing.jsonl"
    return [_strict_loads(line) for line in f.read_text(encoding="utf-8").splitlines()] if f.exists() else []


# --- result contract -----------------------------------------------------------------

def test_briefing_exits_0_with_strict_json_naming_id_and_commit(capsys, env):
    rc, out, _ = run(capsys, env, "--path", "src/Alpha/X.php")
    assert rc == 0
    doc = _strict_loads(out)
    assert doc["briefing_id"] == FIXED_ID and doc["head_commit"] == FIXED_HEAD
    assert doc["outcome"] == "briefing" and doc["result"]["context"] == "alpha"
    assert doc["package_sources"] == [str(env / "package.yaml")]


def test_refusal_exits_1_with_structured_refusal(capsys, env):
    rc, out, _ = run(capsys, env, "--path", "src/Gamma/X.php")
    assert rc == 1
    doc = _strict_loads(out)
    assert doc["outcome"] == "refusal"
    assert doc["result"]["refused"] is True and doc["result"]["reason"] == "UNRESOLVED_PATH"


def test_nothing_supplied_is_a_refusal_not_a_usage_error(capsys, env):
    rc, out, _ = run(capsys, env, "--task", "do something")
    assert rc == 1 and _strict_loads(out)["result"]["reason"] == "NOTHING_SUPPLIED"


@pytest.mark.parametrize("missing", ["schema", "observations"])
def test_missing_required_source_is_a_usage_error_without_observation(capsys, env, missing):
    argv = ["briefing", "--repo-root", str(env), "--package", str(env / "package.yaml"), "--context", "alpha"]
    if missing != "schema":
        argv += ["--schema", str(env / "contexts.yaml")]
    if missing != "observations":
        argv += ["--observations", str(env / "obs" / "briefing.jsonl")]
    assert main(argv) == 2
    assert observations(env) == []


def test_no_package_supplied_is_a_missing_package_refusal(capsys, env):
    rc, out, _ = run(capsys, env, "--context", "alpha", package=False)
    assert rc == 1 and _strict_loads(out)["result"]["reason"] == "MISSING_PACKAGE"


# --- input contract (lists, never bare strings; fail-closed paths) -------------------

def test_repeatable_arguments_build_lists(capsys, env):
    rc, out, _ = run(capsys, env, "--context", "alpha", "--ref", "D-1", "--path", "src/Alpha/X.php")
    assert rc == 0
    req = _strict_loads(out)["result"]["request"]
    assert req["contexts"] == ["alpha"] and req["refs"] == ["D-1"] and req["paths"] == ["src/Alpha/X.php"]


def test_empty_context_value_is_refused_not_crashed(capsys, env):
    rc, out, _ = run(capsys, env, "--context", "")
    assert rc == 1 and _strict_loads(out)["result"]["reason"] == "UNKNOWN_CONTEXT"


def test_absolute_path_inside_the_repository_is_made_relative(capsys, env):
    rc, out, _ = run(capsys, env, "--path", str(env / "src" / "Alpha" / "X.php"))
    assert rc == 0 and _strict_loads(out)["result"]["context"] == "alpha"


def test_absolute_path_outside_the_repository_is_refused(capsys, env, tmp_path_factory):
    outside = tmp_path_factory.mktemp("elsewhere") / "X.php"
    rc, out, _ = run(capsys, env, "--path", str(outside))
    assert rc == 1 and _strict_loads(out)["result"]["reason"] == "INVALID_PATH"


def test_relative_path_is_not_normalised_by_the_cli(capsys, env):
    rc, out, _ = run(capsys, env, "--path", "./src/Alpha/X.php")
    assert rc == 1 and _strict_loads(out)["result"]["reason"] == "INVALID_PATH"


def test_cli_built_request_is_always_lists_of_text(capsys, env):
    # EF-5: mappings (and their key collisions) cannot reach the echo through the CLI
    run(capsys, env, "--context", "alpha", "--ref", "D-1")
    req = observations(env)[0]["request"]
    for field in ("contexts", "paths", "refs"):
        assert isinstance(req[field], list) and all(isinstance(v, str) for v in req[field])


# --- strict JSON for the whole output (GF-3, NF-9, NF-12) -----------------------------

def test_non_finite_floats_in_package_data_are_described(capsys, env):
    rc, out, _ = run(capsys, env, "--context", "alpha")
    assert rc == 0
    gap = _strict_loads(out)["result"]["gaps"][0]
    assert gap["score"] == {"type": "float", "value": "nan"}
    assert gap["upper"] == {"type": "float", "value": "inf"}


def test_yaml_dates_are_described_deterministically(capsys, env):
    rc, out, _ = run(capsys, env, "--context", "alpha")
    pkg = _strict_loads(out)["result"]["package"]
    assert pkg["recorded_on"] == {"type": "date", "value": "2026-11-27"}
    assert pkg["recorded_at"] == {"type": "datetime", "value": "2026-11-27T10:15:00"}


def test_context_is_the_packages_scope_context(capsys, env):
    result = _strict_loads(run(capsys, env, "--path", "src/Alpha/X.php")[1])["result"]
    assert result["context"] == result["package"]["scope"]["context"] == "alpha"


def test_output_is_identical_for_identical_input(capsys, env):
    a = run(capsys, env, "--context", "alpha", "--ref", "D-1")[1]
    b = run(capsys, env, "--context", "alpha", "--ref", "D-1")[1]
    assert a == b


# --- boundary errors (EF-8) -----------------------------------------------------------

def test_pathologically_nested_package_is_a_controlled_error_without_observation(capsys, env):
    (env / "package.yaml").write_text("deep: " + "[" * 20000 + "]" * 20000 + "\n", encoding="utf-8")
    rc, out, err = run(capsys, env, "--context", "alpha")
    assert rc == 2
    assert "Traceback" not in err and "error" in err.lower()
    assert observations(env) == []


# --- observation record ---------------------------------------------------------------

# EKS-92: schema v2, explicit event, `contained` (not `delivered`): the record never claims receipt
def test_briefing_appends_exactly_one_complete_observation(capsys, env):
    run(capsys, env, "--task", "add a fee rule", "--context", "alpha", "--ref", "D-1")
    [obs] = observations(env)
    assert obs["schema"] == "eks.briefing.observation/v2" and obs["event"] == "prepared"
    assert "delivered" not in obs
    assert obs["briefing_id"] == FIXED_ID and obs["head_commit"] == FIXED_HEAD and obs["observed_at"] == FIXED_NOW
    assert obs["outcome"] == "briefing" and obs["reason"] is None and obs["context"] == "alpha"
    assert obs["package_sources"] == ["package.yaml"]  # repository-relative in the log (EKS-91, HF-5)
    assert obs["package"] == {"package": "alpha-knowledge", "knowledge_id": "PKG-ALPHA", "reviewed_at_commit": "abc1234"}
    assert obs["contained"] == {"critical": ["D-1"], "by_reference": []}
    assert obs["agent_use"] == "not observed"


# EKS-92: `contained`
def test_refusal_appends_an_observation_with_its_reason(capsys, env):
    run(capsys, env, "--path", "src/Gamma/X.php")
    [obs] = observations(env)
    assert obs["outcome"] == "refusal" and obs["reason"] == "UNRESOLVED_PATH" and obs["event"] == "prepared"
    assert obs["context"] is None and obs["contained"] is None
    assert [c["context"] for c in obs["candidates"]] == ["alpha", "beta", "global"]


def test_task_text_is_stored_only_as_hash_and_length(capsys, env):
    run(capsys, env, "--task", "add a fee rule", "--context", "alpha")
    req = observations(env)[0]["request"]
    assert "task_text" not in req
    assert req["task_text_sha256"] == hashlib.sha256(b"add a fee rule").hexdigest()
    assert req["task_text_length"] == len("add a fee rule")


def test_each_invocation_appends_one_line(capsys, env):
    run(capsys, env, "--context", "alpha")
    run(capsys, env, "--path", "src/Gamma/X.php")
    assert [o["outcome"] for o in observations(env)] == ["briefing", "refusal"]


def test_unwritable_observation_file_fails_the_invocation_without_output(capsys, env):
    (env / "obs" / "briefing.jsonl").mkdir(parents=True)   # a directory where the file should be
    rc, out, err = run(capsys, env, "--context", "alpha")
    assert rc == 2 and out == "" and "observation" in err.lower()


# --- human-readable presentation (bounded adapter) ----------------------------------

def test_markdown_briefing_shows_notices_extracts_and_identity(capsys, env):
    rc, out, _ = run(capsys, env, "--context", "alpha", "--format", "markdown")
    assert rc == 0
    assert "Absent from the extract does not mean inapplicable." in out
    assert "Clause of D-1." in out and FIXED_ID in out and FIXED_HEAD in out
    assert "NOT authoritative" in out


def test_markdown_refusal_shows_reason_and_candidates(capsys, env):
    rc, out, _ = run(capsys, env, "--path", "src/Gamma/X.php", "--format", "markdown")
    assert rc == 1 and "UNRESOLVED_PATH" in out and "Alpha things." in out


# =====================================================================================
# EKS-91: EKS-83 review follow-up (docs/eks/architecture/brainstorming/20261128-0300-eks-83-independent-review.md)
# Stage A (RED, ac448b60f) marked the defect tests strict xfail; stage B removed the marker.
# Regression tests for correct behaviour were never marked.
# =====================================================================================

from pathlib import Path  # noqa: E402


def _package_with(extra_yaml: str) -> str:
    return PACKAGE + extra_yaml


# --- HF-1: the output adapter never loses package data silently ---------------------

def test_yaml_set_keeps_its_items(capsys, env):
    (env / "package.yaml").write_text(_package_with("tags: !!set {beta, alpha}\n"), encoding="utf-8")
    rc, out, _ = run(capsys, env, "--context", "alpha")
    assert rc == 0
    assert _strict_loads(out)["result"]["package"]["tags"] == {"type": "set", "items": ["alpha", "beta"]}


def test_colliding_mapping_keys_are_all_kept_with_their_types(capsys, env):
    # (`true` is not used as a third key: in Python True == 1, so PyYAML's safe_load already
    #  merges `1` and `true` into one dict entry before any adapter sees it; residual R-91a)
    (env / "package.yaml").write_text(_package_with('extra: {1: int-one, "1": str-one, null: none-value}\n'),
                                      encoding="utf-8")
    rc, out, _ = run(capsys, env, "--context", "alpha")
    assert rc == 0
    assert _strict_loads(out)["result"]["package"]["extra"] == {"type": "mapping", "entries": [
        {"key": 1, "key_type": "int", "value": "int-one"},
        {"key": "1", "key_type": "str", "value": "str-one"},
        {"key": None, "key_type": "NoneType", "value": "none-value"},
    ]}


def test_output_adapter_never_drops_data_directly():
    from knowledgeos.governance.engineering_path.adapters.briefing_output import to_strict_json_value
    assert to_strict_json_value({"b", "a"}) == {"type": "set", "items": ["a", "b"]}
    assert to_strict_json_value({None: 1, "None": 2})["entries"] == [
        {"key": None, "key_type": "NoneType", "value": 1}, {"key": "None", "key_type": "str", "value": 2}]


def test_string_keyed_mappings_are_unchanged():  # regression: the common case keeps its plain shape
    from knowledgeos.governance.engineering_path.adapters.briefing_output import to_strict_json_value
    assert to_strict_json_value({"a": 1, "b": [1.5, None]}) == {"a": 1, "b": [1.5, None]}


def test_output_adapter_float_and_bytes_descriptions_are_exact():  # review probes P3, P4
    from knowledgeos.governance.engineering_path.adapters.briefing_output import to_strict_json_value
    assert to_strict_json_value(float("-inf")) == {"type": "float", "value": "-inf"}
    assert to_strict_json_value(b"abc") == {"type": "bytes", "length": 3}


# --- HF-2: invalid YAML timestamps are source failures, recorded as refusals ---------

def test_invalid_date_in_a_package_is_a_recorded_source_refusal(capsys, env):
    (env / "package.yaml").write_text(_package_with("broken_on: 2026-13-45\n"), encoding="utf-8")
    rc, out, err = run(capsys, env, "--context", "alpha")
    assert rc == 1 and "Traceback" not in err
    assert _strict_loads(out)["result"]["reason"] == "SOURCE_UNAVAILABLE"
    assert [o["reason"] for o in observations(env)] == ["SOURCE_UNAVAILABLE"]


def test_invalid_date_in_the_schema_is_a_recorded_source_refusal(capsys, env):
    (env / "contexts.yaml").write_text(SCHEMA + "built_on: 2026-02-30\n", encoding="utf-8")
    rc, out, err = run(capsys, env, "--context", "alpha")
    assert rc == 1 and "Traceback" not in err
    assert _strict_loads(out)["result"]["reason"] == "SOURCE_UNAVAILABLE"
    assert len(observations(env)) == 1


def test_unexpected_internal_error_is_exit_3_not_the_refusal_code(capsys, env, monkeypatch):
    from knowledgeos.governance.engineering_path.adapters import briefing_cli

    def boom(*_a, **_k):
        raise RuntimeError("simulated bug")
    monkeypatch.setattr(briefing_cli, "prepare_briefing", boom)
    rc, out, err = run(capsys, env, "--context", "alpha")
    assert rc == 3 and out == "" and "internal error" in err.lower()
    assert observations(env) == []


# --- HF-3: undecodable (surrogate) arguments are usage errors ------------------------

@pytest.mark.parametrize("option, value", [("--task", "fix \udcff"), ("--path", "src/Alpha/\udcff.php"),
                                            ("--context", "al\udcffpha"), ("--ref", "D-\udcff")])
def test_undecodable_argument_is_a_usage_error_without_log_file(capsys, env, option, value):
    rc, out, err = run(capsys, env, option, value)
    assert rc == 2 and out == "" and "Traceback" not in err
    assert not (env / "obs" / "briefing.jsonl").exists()


# --- HF-4: the recorded request is checked by value ----------------------------------

def test_observation_records_the_request_paths_and_refs_exactly(capsys, env):
    run(capsys, env, "--path", "src/Alpha/X.php", "--ref", "D-1")
    req = observations(env)[0]["request"]
    assert req["paths"] == ["src/Alpha/X.php"] and req["refs"] == ["D-1"] and req["contexts"] == []


# --- HF-5: no raw absolute paths in the observation ----------------------------------

def test_package_inside_the_repository_is_recorded_relative(capsys, env):
    run(capsys, env, "--context", "alpha")   # --package is passed as an absolute path inside --repo-root
    assert observations(env)[0]["package_sources"] == ["package.yaml"]


def test_paths_outside_the_repository_are_masked_in_the_observation(capsys, env, tmp_path_factory):
    outside = tmp_path_factory.mktemp("elsewhere")
    (outside / "pkg.yaml").write_text(PACKAGE, encoding="utf-8")
    argv = ["briefing", "--schema", str(env / "contexts.yaml"), "--repo-root", str(env),
            "--observations", str(env / "obs" / "briefing.jsonl"),
            "--package", str(outside / "pkg.yaml"), "--path", str(outside / "X.php")]
    main(argv)
    capsys.readouterr()
    text = (env / "obs" / "briefing.jsonl").read_text(encoding="utf-8")
    assert str(outside) not in text
    obs = _strict_loads(text.splitlines()[0])
    assert obs["package_sources"][0].startswith("outside-repository:")
    assert obs["request"]["paths"][0].startswith("outside-repository:")


# --- HF-9: only the load/use-case boundary maps RecursionError to "too deeply nested" ---

def test_recursion_error_outside_loading_is_an_internal_error(capsys, env, monkeypatch):
    from knowledgeos.governance.engineering_path.adapters import briefing_cli

    def deep(*_a, **_k):
        raise RecursionError("bug in rendering")
    monkeypatch.setattr(briefing_cli, "dumps_strict", deep)
    rc, out, err = run(capsys, env, "--context", "alpha")
    assert rc == 3 and "too deeply nested" not in err


# --- HF-10: the guide does not over-claim what is recorded --------------------------

def test_guide_index_does_not_claim_every_call_is_recorded():
    index = Path(__file__).resolve().parents[5] / "developer_guide/eks_briefing/00_index.md"
    text = index.read_text(encoding="utf-8")
    assert "every call is recorded" not in text
    assert "usage" in text and "not recorded" in text


# =====================================================================================
# EKS-92: EKS-91 review follow-up (docs/eks/architecture/brainstorming/20261128-0400-eks-91-independent-review.md)
# Delivery semantics under test:
#   the observation line ("event": "prepared") is written once the result is prepared,
#   serialised and ENCODED for the actual stdout, immediately before output is attempted;
#   it never claims receipt. A failed output write appends "event": "output_failed" for the
#   same briefing_id (append-only log: the truth is added, never retracted). Not transactional.
# =====================================================================================

import io  # noqa: E402
import sys  # noqa: E402


class _FailingStdout(io.TextIOBase):
    encoding = "utf-8"

    def write(self, s):
        raise OSError(28, "No space left on device")


# --- JF-1 (a): lone surrogates in source content are source failures -----------------

@pytest.mark.parametrize("where, text", [
    ("package", "note: \"a\\udcff\"\n"),
    ("package-knowledge-id", None),
    ("schema-key", None),
])
def test_lone_surrogate_in_source_content_is_a_recorded_source_refusal(capsys, env, where, text):
    if where == "package":
        (env / "package.yaml").write_text(PACKAGE + text, encoding="utf-8")
    elif where == "package-knowledge-id":
        (env / "package.yaml").write_text(PACKAGE.replace("knowledge_id: PKG-ALPHA", 'knowledge_id: "PKG-\\udcff"'),
                                          encoding="utf-8")
    else:
        (env / "contexts.yaml").write_text(SCHEMA + '  "gam\\udcffma":\n    code_path: src/Gamma\n', encoding="utf-8")
    rc, out, err = run(capsys, env, "--context", "alpha")
    assert rc == 1 and "Traceback" not in err
    assert _strict_loads(out)["result"]["reason"] == "SOURCE_UNAVAILABLE"
    assert [(o["event"], o["outcome"], o["reason"]) for o in observations(env)] == [
        ("prepared", "refusal", "SOURCE_UNAVAILABLE")]


def test_lone_surrogate_in_a_decision_id_is_a_source_refusal(capsys, env):
    (env / "package.yaml").write_text(PACKAGE.replace("- id: D-1", '- id: "D-\\udcff"'), encoding="utf-8")
    rc, out, _ = run(capsys, env, "--context", "alpha")
    assert rc == 1 and _strict_loads(out)["result"]["reason"] == "SOURCE_UNAVAILABLE"


# --- JF-1 (b): delivery boundary -------------------------------------------------------

def test_output_not_encodable_for_stdout_is_a_boundary_error_without_observation(capsys, env, monkeypatch):
    (env / "package.yaml").write_text(PACKAGE + "note: café\n", encoding="utf-8")
    fake = io.TextIOWrapper(io.BytesIO(), encoding="ascii")
    monkeypatch.setattr(sys, "stdout", fake)
    rc = main(["briefing", "--schema", str(env / "contexts.yaml"), "--repo-root", str(env),
               "--package", str(env / "package.yaml"), "--observations", str(env / "obs" / "briefing.jsonl"),
               "--context", "alpha"])
    err = capsys.readouterr().err
    assert rc == 2 and "Traceback" not in err and "encod" in err.lower()
    assert observations(env) == []
    fake.flush()
    assert fake.buffer.getvalue() == b""


def test_failed_output_write_is_recorded_as_output_failed_never_as_silent_success(capsys, env, monkeypatch):
    monkeypatch.setattr(sys, "stdout", _FailingStdout())
    rc = main(["briefing", "--schema", str(env / "contexts.yaml"), "--repo-root", str(env),
               "--package", str(env / "package.yaml"), "--observations", str(env / "obs" / "briefing.jsonl"),
               "--context", "alpha"])
    err = capsys.readouterr().err
    assert rc == 2 and "Traceback" not in err and "output" in err.lower()
    events = [(o["event"], o["briefing_id"]) for o in observations(env)]
    assert events == [("prepared", FIXED_ID), ("output_failed", FIXED_ID)]
    assert observations(env)[1]["outcome"] == "briefing"


def test_serialisation_failure_is_an_internal_error_without_observation(capsys, env, monkeypatch):
    # regression: already exit 3 since EKS-91 (found passing at EKS-92 RED, so not marked)
    from knowledgeos.governance.engineering_path.adapters import briefing_cli

    def bad(*_a, **_k):
        raise TypeError("not serialisable")
    monkeypatch.setattr(briefing_cli, "dumps_strict", bad)
    rc, out, err = run(capsys, env, "--context", "alpha")
    assert rc == 3 and out == "" and "Traceback" in err   # JF-8: the traceback is shown
    assert observations(env) == []


def test_non_file_error_while_writing_the_observation_is_an_internal_error(capsys, env, monkeypatch):
    from knowledgeos.governance.engineering_path.adapters import briefing_cli

    def bad(*_a, **_k):
        raise ValueError("unexpected")
    monkeypatch.setattr(briefing_cli, "_append_line", bad)
    rc, out, err = run(capsys, env, "--context", "alpha")
    assert rc == 3 and out == "" and "Traceback" in err


def test_unexpected_internal_error_shows_the_traceback(capsys, env, monkeypatch):  # JF-8 regression
    from knowledgeos.governance.engineering_path.adapters import briefing_cli

    def boom(*_a, **_k):
        raise RuntimeError("simulated bug")
    monkeypatch.setattr(briefing_cli, "prepare_briefing", boom)
    _, _, err = run(capsys, env, "--context", "alpha")
    assert "Traceback" in err and "simulated bug" in err


def test_successful_briefing_still_writes_exactly_one_line(capsys, env):  # regression
    rc, _, _ = run(capsys, env, "--context", "alpha")
    assert rc == 0 and len(observations(env)) == 1


# --- JF-2: relative paths are recorded without traversal --------------------------------

def test_relative_request_path_with_traversal_is_masked(capsys, env):
    run(capsys, env, "--path", "../../home/someone/x.php")
    text = (env / "obs" / "briefing.jsonl").read_text(encoding="utf-8")
    assert "someone" not in text
    assert observations(env)[0]["request"]["paths"][0].startswith("masked-relative:")


def test_relative_package_outside_the_repository_is_masked(capsys, env, monkeypatch, tmp_path_factory):
    outside = tmp_path_factory.mktemp("elsewhere")
    (outside / "pkg.yaml").write_text(PACKAGE, encoding="utf-8")
    monkeypatch.chdir(env)
    rel = __import__("os").path.relpath(outside / "pkg.yaml", env)
    argv = ["briefing", "--schema", str(env / "contexts.yaml"), "--repo-root", str(env),
            "--observations", str(env / "obs" / "briefing.jsonl"), "--package", rel, "--context", "alpha"]
    main(argv)
    capsys.readouterr()
    [obs] = observations(env)
    assert obs["package_sources"][0].startswith("outside-repository:")


def test_relative_package_is_resolved_against_the_working_directory(capsys, env, monkeypatch):
    monkeypatch.chdir(env.parent)
    argv = ["briefing", "--schema", str(env / "contexts.yaml"), "--repo-root", str(env),
            "--observations", str(env / "obs" / "briefing.jsonl"),
            "--package", f"{env.name}/package.yaml", "--context", "alpha"]
    main(argv)
    capsys.readouterr()
    assert observations(env)[0]["package_sources"] == ["package.yaml"]


# --- JF-3: Markdown tolerates non-list presentation values ------------------------------

@pytest.mark.parametrize("field, value", [("gaps", "3"), ("conflicts", "5"), ("gaps", "just a note")])
def test_markdown_tolerates_non_list_gaps_and_conflicts(capsys, env, field, value):
    pkg = PACKAGE.split("conflicts: []")[0] + f"{field}: {value}\n"
    if field == "gaps":
        pkg += "conflicts: []\n"
    (env / "package.yaml").write_text(pkg, encoding="utf-8")
    rc, out, err = run(capsys, env, "--context", "alpha", "--format", "markdown")
    assert rc == 0 and "Traceback" not in err
    assert value in out


# --- JF-4: UTF-8 boundary for the remaining options --------------------------------------

@pytest.mark.parametrize("option", ["--schema", "--observations", "--repo-root", "--package"])
def test_undecodable_path_options_are_usage_errors(capsys, env, option):  # regression (coverage)
    argv = {"--schema": str(env / "contexts.yaml"), "--observations": str(env / "obs" / "briefing.jsonl"),
            "--repo-root": str(env), "--package": str(env / "package.yaml")}
    argv[option] = argv[option] + "\udcff"
    flat = ["briefing", "--context", "alpha"] + [x for k, v in argv.items() for x in (k, v)]
    rc = main(flat)
    out, err = capsys.readouterr()
    assert rc == 2 and out == "" and "Traceback" not in err
    assert not (env / "obs" / "briefing.jsonl").exists()


# =====================================================================================
# EKS-93: EKS-92 review follow-up (docs/eks/architecture/brainstorming/20261128-0500-eks-92-independent-review.md)
# KF-1/KF-2 are verified with REAL SUBPROCESSES (an in-process stdout stand-in cannot model
# Python's buffered stdout and its flush at interpreter shutdown, which is how KF-1 escaped).
# Stage B (RED, 67fbadcb1) marked the defect tests strict xfail; stage C (GREEN) removed it.
# =====================================================================================

import os as _os  # noqa: E402
import subprocess as _subprocess  # noqa: E402
LAUNCHER = Path(__file__).resolve().parents[1] / "eks_path.py"
needs_dev_full = pytest.mark.skipif(not _os.path.exists("/dev/full"), reason="/dev/full is Linux-specific")


def _git_cited(env, package=PACKAGE):
    """EKS-110: a subprocess cannot use the monkeypatched source, so make `env` a real
    throwaway git repository holding the cited line, and cite that commit."""
    def git(*a):
        return _subprocess.run(["git", "-C", str(env), "-c", "user.name=t", "-c", "user.email=t@example.invalid",
                                "-c", "core.hooksPath=/dev/null", "-c", "commit.gpgsign=false", *a],
                               capture_output=True, text=True, check=True).stdout.strip()
    (env / "docs").mkdir(exist_ok=True)
    (env / "docs" / "record.md").write_text("Clause of D-1.\n", encoding="utf-8")
    git("init", "-q")
    git("add", "docs/record.md")
    git("commit", "-q", "-m", "record")
    head = git("rev-parse", "HEAD")
    (env / "package.yaml").write_text(package.replace("commit: 'abc1234'", f"commit: '{head}'"), encoding="utf-8")
    # EKS-118 G-3 slice 1: the command reads schema and package from the resolution commit
    git("add", "contexts.yaml", "package.yaml")
    git("commit", "-q", "-m", "schema and package")


def _subprocess_run(env, *extra, stdout=None, preexec_fn=None):
    argv = [sys.executable, str(LAUNCHER), "briefing", "--schema", str(env / "contexts.yaml"),
            "--repo-root", str(env), "--package", str(env / "package.yaml"),
            "--observations", str(env / "obs" / "briefing.jsonl"), *extra]
    environ = {**_os.environ, "PYTHONIOENCODING": "utf-8"}
    return _subprocess.run(argv, stdout=stdout, stderr=_subprocess.PIPE, text=True, env=environ,
                           preexec_fn=preexec_fn)


# --- KF-1: output failure exits 2, also when the output is small (buffered) ------------

@needs_dev_full
def test_small_refusal_to_a_full_disk_exits_2_and_records_output_failed(env):
    _git_cited(env)   # EKS-118 G-3 slice 1: without a resolution commit the boundary error (exit 2) comes first
    with open("/dev/full", "w") as full:
        proc = _subprocess_run(env, "--path", "src/Gamma/X.php", stdout=full)
    assert proc.returncode == 2, proc.stderr          # not 120 from a second shutdown flush
    assert "Exception ignored" not in proc.stderr and "Traceback" not in proc.stderr
    assert [(o["event"], o["outcome"]) for o in observations(env)] == [
        ("prepared", "refusal"), ("output_failed", "refusal")]


@needs_dev_full
def test_small_briefing_to_a_full_disk_exits_2(env):
    _git_cited(env)
    with open("/dev/full", "w") as full:
        proc = _subprocess_run(env, "--context", "alpha", stdout=full)
    assert proc.returncode == 2, proc.stderr
    assert [(o["event"], o["outcome"]) for o in observations(env)] == [
        ("prepared", "briefing"), ("output_failed", "briefing")]


@needs_dev_full
def test_large_briefing_to_a_full_disk_exits_2(env):  # regression: the write itself fails
    _git_cited(env, PACKAGE + "note: " + "x" * 60000 + "\n")
    with open("/dev/full", "w") as full:
        proc = _subprocess_run(env, "--context", "alpha", stdout=full)
    assert proc.returncode == 2, proc.stderr
    assert [(o["event"], o["outcome"]) for o in observations(env)] == [
        ("prepared", "briefing"), ("output_failed", "briefing")]


def test_successful_subprocess_briefing_exits_0_with_one_line(env):  # regression
    _git_cited(env)
    proc = _subprocess_run(env, "--context", "alpha", stdout=_subprocess.PIPE)
    assert proc.returncode == 0 and _strict_loads(proc.stdout)["outcome"] == "briefing"
    assert [o["event"] for o in observations(env)] == ["prepared"]


# --- KF-2: closed stdout is a boundary error, detected before anything is recorded ------

def test_closed_stdout_is_a_boundary_error_without_observation(env):
    _git_cited(env)   # EKS-110 F-4: outside a git work tree the verification boundary (exit 2) would come first
    proc = _subprocess_run(env, "--context", "alpha", preexec_fn=lambda: _os.close(1))
    assert proc.returncode == 2, proc.stderr
    assert "Traceback" not in proc.stderr and "standard output" in proc.stderr.lower()
    assert observations(env) == []


# --- KF-4: Markdown never drops content of described mappings ------------------------

def test_markdown_renders_a_decision_with_a_non_string_key_faithfully(capsys, env):
    (env / "package.yaml").write_text(PACKAGE.replace("  critical: true\n", "  critical: true\n  1: extra\n"),
                                      encoding="utf-8")
    rc, out, _ = run(capsys, env, "--context", "alpha", "--format", "markdown")
    assert rc == 0
    assert "### D-1 (invariant)" in out and "Clause of D-1." in out
    assert "`docs/record.md:1` at `abc1234`" in out and "None" not in out
    assert "non-text keys (see the JSON output): 1 (int)" in out   # surfaced, not dropped (added at GREEN)


def test_markdown_renders_a_conflict_with_a_non_string_key_faithfully(capsys, env):
    (env / "package.yaml").write_text(
        PACKAGE.replace("conflicts: []", "conflicts:\n- {id: C-1, status: UNRESOLVED, text: two rulings disagree, 2: x}"),
        encoding="utf-8")
    rc, out, _ = run(capsys, env, "--context", "alpha", "--format", "markdown")
    assert rc == 0 and "C-1" in out and "two rulings disagree" in out


def test_json_keeps_the_described_mapping_unchanged(capsys, env):  # regression: JSON stays canonical
    (env / "package.yaml").write_text(PACKAGE.replace("  critical: true\n", "  critical: true\n  1: extra\n"),
                                      encoding="utf-8")
    item = _strict_loads(run(capsys, env, "--context", "alpha")[1])["result"]["critical"][0]
    assert item["type"] == "mapping"
    assert {"key": 1, "key_type": "int", "value": "extra"} in item["entries"]


def test_markdown_shows_ordinary_conflict_text(capsys, env):  # regression (review probe N6)
    (env / "package.yaml").write_text(
        PACKAGE.replace("conflicts: []", "conflicts:\n- {id: C-1, status: UNRESOLVED, text: two rulings disagree}"),
        encoding="utf-8")
    out = run(capsys, env, "--context", "alpha", "--format", "markdown")[1]
    assert "- C-1: UNRESOLVED two rulings disagree" in out


# --- KF-6: stderr never claims a record that could not be written ---------------------

def test_unwritable_output_failed_record_is_not_claimed_on_stderr(capsys, env, monkeypatch):
    from knowledgeos.governance.engineering_path.adapters import briefing_cli
    calls = {"n": 0}
    real = briefing_cli._append_line

    def second_fails(path, line):
        calls["n"] += 1
        if calls["n"] == 2:
            raise OSError(28, "No space left on device")
        real(path, line)
    monkeypatch.setattr(briefing_cli, "_append_line", second_fails)
    monkeypatch.setattr(sys, "stdout", _FailingStdout())
    rc = main(["briefing", "--schema", str(env / "contexts.yaml"), "--repo-root", str(env),
               "--package", str(env / "package.yaml"), "--observations", str(env / "obs" / "briefing.jsonl"),
               "--context", "alpha"])
    err = capsys.readouterr().err
    assert rc == 2
    assert "records event 'output_failed'" not in err and "could not be written either" in err


# --- KF-7: remaining uncovered paths (regression coverage) ----------------------------

def test_lone_surrogate_inside_a_yaml_set_is_a_source_refusal(capsys, env):  # review probe N3
    (env / "package.yaml").write_text(PACKAGE + 'tags: !!set {"a\\udcff"}\n', encoding="utf-8")
    rc, out, _ = run(capsys, env, "--context", "alpha")
    assert rc == 1 and _strict_loads(out)["result"]["reason"] == "SOURCE_UNAVAILABLE"


def test_closed_stream_value_error_on_write_records_output_failed(capsys, env, monkeypatch):  # probe N4
    class _ClosedStdout(io.TextIOBase):
        encoding = "utf-8"

        def write(self, s):
            raise ValueError("I/O operation on closed file.")
    monkeypatch.setattr(sys, "stdout", _ClosedStdout())
    rc = main(["briefing", "--schema", str(env / "contexts.yaml"), "--repo-root", str(env),
               "--package", str(env / "package.yaml"), "--observations", str(env / "obs" / "briefing.jsonl"),
               "--context", "alpha"])
    capsys.readouterr()
    assert rc == 2 and [o["event"] for o in observations(env)] == ["prepared", "output_failed"]


# --- KF-8 (EKS-93) was REVERSED by EKS-94 (LF-2): see the EKS-94 block below ----------


# =====================================================================================
# EKS-94: EKS-93 review follow-up (docs/eks/architecture/brainstorming/20261128-0600-eks-93-independent-review.md)
# LF-1: the Markdown display view reads ONLY a well-formed described mapping (keys exactly
#       {type, entries}; entries exactly {key, key_type, value}); package data that merely
#       contains such keys is shown as itself, never under a spoofed identity.
# LF-2: the output must be representable EXACTLY in the stdout's encoding: the check is
#       always strict, whatever error mode the stream has (reverses EKS-93's KF-8).
# =====================================================================================

# Stage B (RED, 865edea71) marked the 7 defect tests strict xfail; stage C (GREEN) removed the marker.

_SPOOF = "  type: mapping\n  entries: [{key: id, key_type: str, value: D-FAKE}, {key: kind, key_type: str, value: spoofed}]\n"


def _main_with_stdout(env, monkeypatch, stream):
    monkeypatch.setattr(sys, "stdout", stream)
    return main(["briefing", "--schema", str(env / "contexts.yaml"), "--repo-root", str(env),
                 "--package", str(env / "package.yaml"), "--observations", str(env / "obs" / "briefing.jsonl"),
                 "--context", "alpha"])


def test_markdown_decision_with_type_and_entries_keys_keeps_its_identity(capsys, env):  # LF-1
    (env / "package.yaml").write_text(PACKAGE.replace("  critical: true\n", "  critical: true\n" + _SPOOF),
                                      encoding="utf-8")
    rc, out, _ = run(capsys, env, "--context", "alpha", "--format", "markdown")
    assert rc == 0
    assert "### D-1 (invariant)" in out and "D-FAKE" not in out and "spoofed" not in out
    assert "Clause of D-1." in out and "`docs/record.md:1` at `abc1234`" in out
    assert "Authority: as the source states it" in out


def test_markdown_gap_with_type_and_entries_keys_keeps_its_text(capsys, env):  # LF-1
    (env / "package.yaml").write_text(
        PACKAGE.replace("  type: missing\n", "  type: mapping\n  entries: [{key: id, key_type: str, value: G-FAKE}]\n"),
        encoding="utf-8")
    rc, out, _ = run(capsys, env, "--context", "alpha", "--format", "markdown")
    assert rc == 0 and "- G-1: a gap" in out and "G-FAKE" not in out


def test_markdown_does_not_read_malformed_entries_as_a_described_mapping(capsys, env):  # LF-1
    (env / "package.yaml").write_text(PACKAGE.replace(
        "conflicts: []",
        "conflicts:\n- {type: mapping, entries: [{key: id, key_type: str, value: C-FAKE, note: x}]}"), encoding="utf-8")
    rc, out, _ = run(capsys, env, "--context", "alpha", "--format", "markdown")
    assert rc == 0 and "- C-FAKE" not in out


def test_markdown_does_not_read_another_type_as_a_described_mapping(capsys, env):  # LF-1; added at GREEN (mutant Z4)
    (env / "package.yaml").write_text(PACKAGE.replace(
        "conflicts: []",
        "conflicts:\n- {type: list, entries: [{key: id, key_type: str, value: C-FAKE}]}"), encoding="utf-8")
    rc, out, _ = run(capsys, env, "--context", "alpha", "--format", "markdown")
    assert rc == 0 and "- C-FAKE" not in out


def test_markdown_tolerates_a_list_entry_shaped_like_an_entry(capsys, env):  # LF-1; added at GREEN (mutant Z7)
    (env / "package.yaml").write_text(PACKAGE.replace(
        "conflicts: []", "conflicts:\n- {type: mapping, entries: [[key, key_type, value]]}"), encoding="utf-8")
    rc, out, err = run(capsys, env, "--context", "alpha", "--format", "markdown")
    assert rc == 0 and "Traceback" not in err and "## Conflicts (1)" in out


def test_markdown_still_reads_a_well_formed_described_mapping(capsys, env):  # regression (KF-4 stays fixed)
    (env / "package.yaml").write_text(PACKAGE.replace("  critical: true\n", "  critical: true\n  1: extra\n"),
                                      encoding="utf-8")
    out = run(capsys, env, "--context", "alpha", "--format", "markdown")[1]
    assert "### D-1 (invariant)" in out and "non-text keys (see the JSON output): 1 (int)" in out


@pytest.mark.parametrize("errors", ["replace", "backslashreplace", "ignore", "xmlcharrefreplace"])
def test_lossy_stdout_error_mode_is_a_boundary_error_without_observation(capsys, env, monkeypatch, errors):  # LF-2
    (env / "package.yaml").write_text(PACKAGE + "note: Größe ≤ 5\n", encoding="utf-8")
    fake = io.TextIOWrapper(io.BytesIO(), encoding="ascii", errors=errors)
    rc = _main_with_stdout(env, monkeypatch, fake)
    err = capsys.readouterr().err
    assert rc == 2 and "Traceback" not in err and "PYTHONIOENCODING=utf-8" in err
    assert observations(env) == []
    fake.flush()
    assert fake.buffer.getvalue() == b""


@pytest.mark.parametrize("errors", ["replace", "surrogateescape", "strict"])
def test_non_strict_error_mode_with_exactly_encodable_output_succeeds(capsys, env, monkeypatch, errors):  # regression
    (env / "package.yaml").write_text(PACKAGE + "note: Größe ≤ 5\n", encoding="utf-8")
    fake = io.TextIOWrapper(io.BytesIO(), encoding="utf-8", errors=errors)
    rc = _main_with_stdout(env, monkeypatch, fake)
    capsys.readouterr()
    fake.flush()
    assert rc == 0 and [o["event"] for o in observations(env)] == ["prepared"]
    assert _strict_loads(fake.buffer.getvalue().decode("utf-8"))["result"]["package"]["note"] == "Größe ≤ 5"


# =====================================================================================
# EKS-115 (audit RC-C): the instructed Markdown format shows the package's verification
# references (`test_refs`; DEC-1 §7.4 item 9). They always reached the JSON; Markdown
# dropped them. Plan: docs/plans/20261130-2200-eks-115-briefing-markdown-verification-references-plan.md
# Stage 1 (RED, 5b11fc22e) marked the defect tests strict xfail; stage 2 removed the markers.
# =====================================================================================
VERIFICATION_HEADING = "## Verification references"
LISTED_NOT_RUN = "Declared by the package; listed, not run."


def _with_test_refs(env, block):
    (env / "package.yaml").write_text(PACKAGE + block, encoding="utf-8")


def _markdown(capsys, env):
    rc, out, err = run(capsys, env, "--context", "alpha", "--format", "markdown")
    assert rc == 0 and "Traceback" not in err
    return out


def _section(out):
    start = out.index(VERIFICATION_HEADING)
    nxt = out.find("\n## ", start + 1)
    return out[start: nxt if nxt != -1 else len(out)]


def test_t1_one_verification_reference_is_shown(capsys, env):
    _with_test_refs(env, "test_refs:\n- tests/Architecture/AlphaIsolationTest.php\n")
    section = _section(_markdown(capsys, env))
    assert "## Verification references (1)" in section
    assert "`tests/Architecture/AlphaIsolationTest.php`" in section
    assert LISTED_NOT_RUN in section


def test_t2_several_references_in_package_order_unaltered(capsys, env):
    refs = ["tests/Z/LastAlphabeticallyTest.php", "tests/A/FirstTest.php", "tests/M/Ünïcode Test.php"]
    _with_test_refs(env, "test_refs:\n" + "".join(f"- '{r}'\n" for r in refs))
    section = _section(_markdown(capsys, env))
    assert "## Verification references (3)" in section
    positions = [section.index(f"`{r}`") for r in refs]
    assert positions == sorted(positions)          # package order, not re-sorted


def test_t3_no_references_is_stated_not_silent(capsys, env):
    section = _section(_markdown(capsys, env))     # PACKAGE declares no test_refs
    assert "## Verification references (0)" in section
    assert "(none in this package)" in section


def test_t4_a_single_string_value_is_one_entry_not_characters(capsys, env):
    _with_test_refs(env, "test_refs: tests/Architecture/OnlyTest.php\n")
    section = _section(_markdown(capsys, env))
    assert "## Verification references (1)" in section
    assert "tests/Architecture/OnlyTest.php" in section


def test_t5_json_still_carries_test_refs_unchanged(capsys, env):  # regression: JSON was always complete
    _with_test_refs(env, "test_refs:\n- tests/B.php\n- tests/A.php\n")
    rc, out, _ = run(capsys, env, "--context", "alpha")
    assert rc == 0
    assert _strict_loads(out)["result"]["package"]["test_refs"] == ["tests/B.php", "tests/A.php"]


def test_t6_refusal_markdown_has_no_verification_section(capsys, env):  # regression
    rc, out, _ = run(capsys, env, "--path", "src/Gamma/X.php", "--format", "markdown")
    assert rc == 1 and VERIFICATION_HEADING not in out


# =====================================================================================
# EKS-117 (audit RC-H): every briefing and refusal ends with a fixed "EKS contribution
# record", built only from fields the result already holds, so the human can see what EKS
# supplied. It records preparation and printing only, never use (measurement boundary).
# Plan: docs/plans/20261130-2300-eks-117-eks-contribution-record-plan.md
# Stage 1 (RED, 8713b6af9) marked the defect tests strict xfail; stage 2 removed the markers.
# =====================================================================================
RECORD_HEADING = "## EKS contribution record"
BOUNDARY = ("This records what EKS prepared and printed. It is not evidence that it was read, "
            "understood, followed, implemented or effective.")


def _record(out):
    assert out.rstrip().endswith(BOUNDARY), "the record must be the last section"
    return out[out.index(RECORD_HEADING):]


def test_t1_briefing_ends_with_a_faithful_contribution_record(capsys, env):
    _with_test_refs(env, "test_refs:\n- tests/A.php\n- tests/B.php\n")
    rc, out, _ = run(capsys, env, "--context", "alpha", "--format", "markdown")
    assert rc == 0
    rec = _record(out)
    assert f"`{FIXED_ID}`" in rec and f"`{FIXED_HEAD}`" in rec
    assert "**Delivery status:** briefing" in rec
    assert "context `alpha`" in rec
    assert "1 critical item(s): D-1" in rec                    # ids in package order
    assert "2 verification reference(s)" in rec
    assert "0 conflict(s)" in rec and "1 gap(s)" in rec      # PACKAGE: no conflicts, one gap


def test_t2_refusal_record_names_the_reason_and_supplies_nothing(capsys, env):
    rc, out, _ = run(capsys, env, "--path", "src/Gamma/X.php", "--format", "markdown")
    assert rc == 1
    rec = _record(out)
    assert f"`{FIXED_ID}`" in rec
    assert "**Delivery status:** refusal, reason `UNRESOLVED_PATH`" in rec
    assert "nothing was supplied" in rec
    assert "critical item" not in rec


def test_t3_authority_is_the_package_status_verbatim_plus_existing_notices(capsys, env):
    rc, out, _ = run(capsys, env, "--context", "alpha", "--format", "markdown")
    rec = _record(out)
    assert "status: draft (NOT authoritative)" in rec          # PACKAGE's own status, verbatim
    assert ("Being marked critical does not make a decision authoritative; "
            "each item's authority is as its source states it.") in rec
    assert "Absent from the extract does not mean inapplicable." in rec


def test_t4_boundary_sentence_in_briefing_and_refusal(capsys, env):
    for argv in (("--context", "alpha"), ("--path", "src/Gamma/X.php")):
        _, out, _ = run(capsys, env, *argv, "--format", "markdown")
        assert BOUNDARY in _record(out)


def test_t5_task_text_never_appears_in_the_record(capsys, env):
    marker = "SECRET-TASK-MARKER-7f3a"
    for argv in (("--context", "alpha"), ("--path", "src/Gamma/X.php")):
        _, out, _ = run(capsys, env, *argv, "--task", marker, "--format", "markdown")
        assert marker not in _record(out)


def test_t6_json_has_no_contribution_record_and_is_unchanged(capsys, env):  # regression
    rc, out, _ = run(capsys, env, "--context", "alpha")
    assert rc == 0 and RECORD_HEADING not in out and "contribution_record" not in out


# --- EKS-117 correction round 1 (independent review F-1, F-2) ----------------------------
# Stage 1 (RED, 2ebbf82db) marked the F-1 defect test strict xfail; stage 2 removed the marker.

_EXTRA_ITEMS = """\
- id: A-2
  source: docs/record.md#L1
  kind: invariant
  applicability: applies
  authority: as the source states it
  status_basis: stated
  superseded_by: not recorded
  provenance: {file: docs/record.md, line: 1, commit: 'abc1234', capacity_date: direct}
  critical: true
  criticality_justification: omission risks a defect
  extract:
  - text: Clause of D-1.
  selection_basis: the binding clause
- id: B-3
  source: docs/other.md#L7
  kind: invariant
  applicability: applies
  authority: as the source states it
  status_basis: stated
  superseded_by: not recorded
  provenance: {file: docs/other.md, line: 7, commit: 'abc1234', capacity_date: direct}
  critical: false
  exclusion_basis: conveyed elsewhere
"""


def _record_line(rec, label):
    hits = [ln for ln in rec.splitlines() if ln.startswith(f"- **{label}:**")]
    assert len(hits) == 1, (label, rec)
    return hits[0]


def test_f1_post_resolution_refusal_record_does_not_claim_scope_unresolved(capsys, env):
    rc, out, _ = run(capsys, env, "--context", "beta", "--format", "markdown")   # beta has no package
    assert rc == 1 and "MISSING_PACKAGE" in out
    rec = _record(out)
    assert "not resolved" not in rec                       # the scope WAS resolved (to beta)
    assert _record_line(rec, "Delivery status") == (
        "- **Delivery status:** refusal, reason `MISSING_PACKAGE`: nothing was supplied")
    assert _record_line(rec, "Scope") == "- **Scope:** 1 candidate context(s) named"


def test_f2_supplied_line_is_exact_with_order_and_by_reference(capsys, env):
    (env / "package.yaml").write_text(PACKAGE.replace("conflicts: []", _EXTRA_ITEMS + "conflicts: []", 1),
                                      encoding="utf-8")
    rc, out, err = run(capsys, env, "--context", "alpha", "--format", "markdown")
    assert rc == 0, err
    rec = _record(out)
    # package order D-1 then A-2 (deliberately not alphabetical); exact counts, not substrings
    assert _record_line(rec, "Supplied") == ("- **Supplied:** 2 critical item(s): D-1, A-2; "
                                             "1 by reference: B-3; 0 verification reference(s)")
    assert out.index("### D-1") < out.index("### A-2")      # the same order as the item sections
    assert _record_line(rec, "Limitations").startswith("- **Limitations:** 0 conflict(s) and 1 gap(s)")


def test_f2_json_is_byte_identical_to_the_pre_eks117_output(capsys, env):
    # Golden produced by the pre-EKS-117 adapter (c87e59030^) for this exact input.
    # Normalisation, documented: the per-run temporary path of the package file -> <ENV>.
    # EKS-118 G-3 slices 1 and 2 (EKS-ADR-G3-01 §4.7.1) add envelope keys only; with them
    # removed, the output is still byte-identical (the result itself is unchanged).
    from knowledgeos.governance.engineering_path.adapters.briefing_output import dumps_strict
    rc, out, _ = run(capsys, env, "--context", "alpha")
    assert rc == 0
    document = _strict_loads(out)
    added = {k: document.pop(k) for k in ("resolution_commit", "head_state", "head_branch", "dirty_inputs")}
    assert added == {"resolution_commit": FIXED_HEAD, "head_state": "branch", "head_branch": "main",
                     "dirty_inputs": []}
    slice2 = {k: document.pop(k) for k in ("execution_identity", "reproducibility", "package_drift")}
    assert slice2["reproducibility"]["execution"] == "NOT_REPRODUCIBLE"
    rendered = dumps_strict(document)
    assert (rendered if rendered.endswith("\n") else rendered + "\n").replace(str(env), "<ENV>") == _PRE_EKS117_JSON


# Pre-EKS-117 JSON for the synthetic PACKAGE (generated from c87e59030^ by the EKS-117 correction round).
_PRE_EKS117_JSON = '{\n  "briefing_id": "b-0001",\n  "head_commit": "0123456789abcdef0123456789abcdef01234567",\n  "generated_at": "2026-11-28T12:00:00Z",\n  "outcome": "briefing",\n  "package_sources": [\n    "<ENV>/package.yaml"\n  ],\n  "agent_use": "not observed",\n  "result": {\n    "request": {\n      "task_text": "",\n      "contexts": [\n        "alpha"\n      ],\n      "paths": [],\n      "refs": []\n    },\n    "context": "alpha",\n    "resolution": [\n      "context alpha (supplied)"\n    ],\n    "requested_refs": [],\n    "notices": [\n      "Absent from the extract does not mean inapplicable.",\n      "Being marked critical does not make a decision authoritative; each item\'s authority is as its source states it.",\n      "An extract is a verbatim selection, not the complete decision; read the source for every critical item.",\n      "Conflicts are surfaced, never resolved; their resolution is not this briefing\'s."\n    ],\n    "package": {\n      "package": "alpha-knowledge",\n      "knowledge_id": "PKG-ALPHA",\n      "status": "draft (NOT authoritative)",\n      "scope": {\n        "context": "alpha",\n        "paths": [\n          "src/Alpha/**"\n        ]\n      },\n      "reviewed_at_commit": "abc1234",\n      "consumer_contract": "do not assume completeness",\n      "recorded_on": {\n        "type": "date",\n        "value": "2026-11-27"\n      },\n      "recorded_at": {\n        "type": "datetime",\n        "value": "2026-11-27T10:15:00"\n      },\n      "conflicts": [],\n      "gaps": [\n        {\n          "id": "G-1",\n          "type": "missing",\n          "text": "a gap",\n          "score": {\n            "type": "float",\n            "value": "nan"\n          },\n          "upper": {\n            "type": "float",\n            "value": "inf"\n          }\n        }\n      ]\n    },\n    "critical": [\n      {\n        "id": "D-1",\n        "source": "docs/record.md#L1",\n        "kind": "invariant",\n        "applicability": "applies",\n        "authority": "as the source states it",\n        "status_basis": "stated",\n        "superseded_by": "not recorded",\n        "provenance": {\n          "file": "docs/record.md",\n          "line": 1,\n          "commit": "abc1234",\n          "capacity_date": "direct"\n        },\n        "critical": true,\n        "criticality_justification": "omission risks a defect",\n        "selection_basis": "the binding clause",\n        "extract": [\n          {\n            "label": null,\n            "text": "Clause of D-1."\n          }\n        ]\n      }\n    ],\n    "by_reference": [],\n    "conflicts": [],\n    "gaps": [\n      {\n        "id": "G-1",\n        "type": "missing",\n        "text": "a gap",\n        "score": {\n          "type": "float",\n          "value": "nan"\n        },\n        "upper": {\n          "type": "float",\n          "value": "inf"\n        }\n      }\n    ],\n    "criticality_depends_on": null,\n    "external_dependencies": null,\n    "residuals_note": null\n  }\n}\n'
