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
    monkeypatch.setattr(briefing_cli, "_head_commit", lambda root: FIXED_HEAD)
    monkeypatch.setattr(briefing_cli, "_now", lambda: FIXED_NOW)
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

def test_briefing_appends_exactly_one_complete_observation(capsys, env):
    run(capsys, env, "--task", "add a fee rule", "--context", "alpha", "--ref", "D-1")
    [obs] = observations(env)
    assert obs["schema"] == "eks.briefing.observation/v1"
    assert obs["briefing_id"] == FIXED_ID and obs["head_commit"] == FIXED_HEAD and obs["observed_at"] == FIXED_NOW
    assert obs["outcome"] == "briefing" and obs["reason"] is None and obs["context"] == "alpha"
    assert obs["package_sources"] == ["package.yaml"]  # repository-relative in the log (EKS-91, HF-5)
    assert obs["package"] == {"package": "alpha-knowledge", "knowledge_id": "PKG-ALPHA", "reviewed_at_commit": "abc1234"}
    assert obs["delivered"] == {"critical": ["D-1"], "by_reference": []}
    assert obs["agent_use"] == "not observed"


def test_refusal_appends_an_observation_with_its_reason(capsys, env):
    run(capsys, env, "--path", "src/Gamma/X.php")
    [obs] = observations(env)
    assert obs["outcome"] == "refusal" and obs["reason"] == "UNRESOLVED_PATH"
    assert obs["context"] is None and obs["delivered"] is None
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
