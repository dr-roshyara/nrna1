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
    assert obs["package_sources"] == [str(env / "package.yaml")]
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
