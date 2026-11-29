"""EKS-104 — DB-safety PreToolUse hook, tested through its real interface.

Gate 1.6 contract (PD-104-1 … PD-104-5):
- no textual testing exemption: a protected command is blocked whatever
  testing-looking text accompanies it;
- the decision script answers with dedicated codes (10 allow, 11 block,
  12 warn); anything else — python3 absent, script missing or unreadable,
  crash, unexpected code — blocks (fail-closed);
- unreadable hook input: block if the raw text holds a pattern, otherwise a
  non-blocking warning (fail-open; an open Principal question).

Tests run the hook command exactly as `.claude/settings.json` configures it
(CLAUDE_PROJECT_DIR set, JSON on stdin) unless they need a modified copy of
the scripts (failure-mode tests). Commands are strings only: the hook never
executes them, and neither do these tests.

Run:  python3 -m pytest .claude/scripts/tests -q
"""
from __future__ import annotations

import json
import os
import re
import shutil
import subprocess
from pathlib import Path

import pytest

REPO = Path(__file__).resolve().parents[3]
SCRIPTS = REPO / ".claude" / "scripts"
SETTINGS = REPO / ".claude" / "settings.json"
SCRIPT_SH = SCRIPTS / "db-safety-check.sh"
SCRIPT_PY = SCRIPTS / "db_safety_check.py"
GUIDE_07 = REPO / "developer_guide" / "ai_platform" / "07_db_safety_hook_stdin_contract.md"
GUIDE_03 = REPO / "developer_guide" / "ai_platform" / "03_runtime_mechanics.md"
README = SCRIPTS / "README.md"


def _settings() -> dict:
    return json.loads(SETTINGS.read_text(encoding="utf-8"))


def _configured_hook_command() -> str:
    for group in _settings()["hooks"]["PreToolUse"]:
        if "Bash" in group.get("matcher", ""):
            for hook in group["hooks"]:
                if "db-safety-check" in hook["command"]:
                    return hook["command"]
    raise AssertionError("db-safety-check hook is not configured for Bash")


def _clean_env() -> dict:
    env = {k: v for k, v in os.environ.items() if k != "CLAUDE_TOOL_INPUT"}
    env["CLAUDE_PROJECT_DIR"] = str(REPO)
    return env


def run_hook(stdin) -> subprocess.CompletedProcess:
    """Run the hook exactly as configured. `stdin` may be str or bytes."""
    data = stdin.encode("utf-8") if isinstance(stdin, str) else stdin
    r = subprocess.run(
        ["bash", "-c", _configured_hook_command()],
        input=data, capture_output=True, env=_clean_env(), timeout=30, cwd=REPO,
    )
    r.stderr = r.stderr.decode("utf-8", "replace")
    return r


def payload(command, tool="Bash") -> str:
    return json.dumps({
        "session_id": "test", "hook_event_name": "PreToolUse",
        "tool_name": tool, "tool_input": {"command": command},
    })


def _which(tool: str) -> str:
    found = shutil.which(tool)
    assert found, f"{tool} not found on PATH"
    return found


def copy_scripts(tmp_path: Path) -> Path:
    d = tmp_path / "scripts"
    d.mkdir()
    shutil.copy2(SCRIPT_SH, d / SCRIPT_SH.name)
    shutil.copy2(SCRIPT_PY, d / SCRIPT_PY.name)
    return d


def run_copy(script_dir: Path, stdin: str, path: str | None = None) -> subprocess.CompletedProcess:
    env = _clean_env()
    if path is not None:
        env["PATH"] = path
    return subprocess.run(
        [_which("bash"), str(script_dir / SCRIPT_SH.name)],
        input=stdin, capture_output=True, text=True, env=env, timeout=30,
    )


def python_shim(tmp_path: Path, body: str) -> str:
    """A fake python3 first on PATH; returns the PATH value."""
    bindir = tmp_path / "shim"
    bindir.mkdir()
    shim = bindir / "python3"
    shim.write_text(f"#!/bin/sh\n{body}\n", encoding="utf-8")
    shim.chmod(0o755)
    return f"{bindir}{os.pathsep}{os.environ['PATH']}"


# --- configuration -----------------------------------------------------------

def test_hook_command_uses_no_undocumented_environment_variable():
    assert "CLAUDE_TOOL_INPUT" not in _configured_hook_command()


@pytest.mark.parametrize("entry", [
    "Bash(php artisan migrate:fresh*)",
    "Bash(php artisan migrate:refresh*)",
    "Bash(php artisan db:wipe*)",
    "Bash(php artisan migrate --seed*)",
    "Bash(php artisan db:seed*)",
])
def test_deny_list_holds_protected_entries(entry):
    """Presence only: Claude Code's deny matching itself is not tested here."""
    assert entry in _settings()["permissions"]["deny"]


# --- protected commands through stdin JSON ------------------------------------

PROTECTED = [
    "php artisan migrate:fresh",
    "php artisan migrate:refresh",
    "php artisan db:wipe",
    "php artisan migrate --seed",
    "php artisan migrate --force --seed",
    "php artisan migrate --seeder=DatabaseSeeder",
    "php artisan db:seed",
    "php artisan db:seed --class=UserSeeder",
    "PHP ARTISAN MIGRATE:FRESH",
]


@pytest.mark.parametrize("command", PROTECTED)
def test_protected_command_on_stdin_is_blocked(command):
    r = run_hook(payload(command))
    assert r.returncode == 2, r.stderr
    assert "BLOCKED" in r.stderr


def test_powershell_tool_is_guarded_too():
    assert run_hook(payload("php artisan migrate:fresh", tool="PowerShell")).returncode == 2


def test_block_message_does_not_recommend_a_testing_flag():
    """PD-104-1: the message must not advertise an exemption that no longer exists."""
    r = run_hook(payload("php artisan migrate:fresh"))
    assert r.returncode == 2
    assert "--env=testing" not in r.stderr
    assert "APP_ENV=testing" not in r.stderr
    assert "php artisan test" in r.stderr


# --- prefixes, wrappers, compound commands -----------------------------------

WRAPPED = [
    "cd /tmp && php artisan migrate:fresh",
    "php artisan test; php artisan db:wipe",
    "true || php artisan migrate:refresh",
    "APP_ENV=local php artisan migrate:fresh",
    "env FOO=1 php artisan db:seed",
    "sudo php artisan migrate:fresh",
    "timeout 60 php artisan migrate:fresh",
    "nohup php artisan db:wipe &",
    'bash -c "php artisan migrate:fresh"',
    "sh -c 'php artisan db:wipe'",
    "./vendor/bin/sail artisan migrate:fresh",
    "docker compose exec app php artisan migrate:refresh",
    'echo "php artisan migrate:fresh"',
    "php artisan migrate:fresh\necho done",
    "php artisan 'migrate:fresh'",
]


@pytest.mark.parametrize("command", WRAPPED)
def test_prefixed_wrapped_and_compound_forms_are_blocked(command):
    assert run_hook(payload(command)).returncode == 2


ABBREVIATED = [
    "php artisan migrate:f",
    "php artisan migrate:fre",
    "php artisan mig:fresh",
    "php artisan migrate:ref",
    "php artisan db:w",
    "php artisan db:se",
]


@pytest.mark.parametrize("command", ABBREVIATED)
def test_abbreviated_artisan_names_are_blocked(command):
    assert run_hook(payload(command)).returncode == 2


# --- no textual testing exemption (PD-104-1, PD-104-3; Gate 1.5 F-1) ----------

TESTING_TEXT = [
    # plain flags and assignments that used to unlock the segment
    "php artisan migrate:fresh --env=testing",
    "APP_ENV=testing php artisan migrate:fresh",
    "DB_DATABASE=nrna_test php artisan db:seed",
    # testing text in a comment
    "php artisan migrate:fresh # --env=testing",
    # testing text as an argument of another command
    "echo --env=testing $(php artisan migrate:fresh)",
    # command substitution and backticks
    "echo APP_ENV=testing `php artisan db:wipe`",
    "X=$(php artisan db:wipe --env=testing)",
    # trailing word that only becomes $0
    'bash -c "php artisan migrate:fresh" APP_ENV=testing',
    # misleading suffixes and substrings
    "php artisan migrate:fresh --env=testing-x",
    "php artisan migrate:fresh --env=testing2",
    "DB_DATABASE=latest_prod php artisan migrate:fresh",
    # exemption text in another segment
    "php artisan test --env=testing && php artisan migrate:fresh",
    "export APP_ENV=testing; php artisan migrate:fresh",
]


@pytest.mark.parametrize("command", TESTING_TEXT)
def test_testing_text_never_unlocks_a_protected_command(command):
    r = run_hook(payload(command))
    assert r.returncode == 2, r.stderr


# --- allowed commands ---------------------------------------------------------

@pytest.mark.parametrize("command", [
    "php artisan test",
    "php artisan test --env=testing",
    "php artisan migrate:status",
    "php artisan db:show",
    "php artisan db:table users",
    "php artisan make:migration create_x_table",
    "git status",
    "ls -la",
    "php artisan migrate",
])
def test_allowed_command_passes(command):
    r = run_hook(payload(command))
    assert r.returncode == 0, r.stderr


# --- over-blocking that is accepted and documented ------------------------------

@pytest.mark.parametrize("command", [
    "grep -rn 'db:seed' docs/",
    "git commit -m 'docs: mention migrate:fresh'",
    "echo 'migrate:reset and test --seed are open gaps'",
])
def test_documented_over_blocking(command):
    """Conservative text matching: harmless commands that mention a pattern are blocked."""
    assert run_hook(payload(command)).returncode == 2


# --- documented coverage gaps (backlog EKS-106; NOT protected) -------------------

@pytest.mark.parametrize("command", [
    "php artisan migrate:reset",
    "php artisan migrate:rollback --step=999",
    "php artisan test --seed",
    "./vendor/bin/sail art db:w",
    'php artisan db:"wipe"',
    "X=fresh; php artisan migrate:$X",
])
def test_documented_coverage_gaps_are_not_blocked(command):
    """Pins the boundary that guide 07 documents. If this starts failing because
    protection was added, update guide 07 and EKS-106 in the same change."""
    assert run_hook(payload(command)).returncode == 0


# --- unreadable / unexpected hook input (GD-4: fail-open without a pattern) ------

def test_empty_input_warns_without_blocking():
    r = run_hook("")
    assert r.returncode == 1
    assert "db-safety-check" in r.stderr


def test_malformed_json_without_pattern_warns():
    assert run_hook("{not json").returncode == 1


def test_malformed_json_with_pattern_is_blocked():
    assert run_hook('{"tool_input": {"command": "php artisan migrate:fresh"').returncode == 2


def test_missing_command_field_warns():
    assert run_hook(json.dumps({"tool_name": "Bash", "tool_input": {}})).returncode == 1


def test_non_string_command_with_pattern_is_blocked():
    assert run_hook(json.dumps({"tool_input": {"command": ["php", "artisan", "db:wipe"]}})).returncode == 2


def test_non_object_json_warns():
    assert run_hook("[1, 2, 3]").returncode == 1


def test_invalid_utf8_with_pattern_is_blocked_without_traceback():
    r = run_hook(b'{"tool_input": {"command": "php artisan db:wipe \xff"}}')
    assert r.returncode == 2
    assert "Traceback" not in r.stderr


def test_invalid_utf8_without_pattern_is_decided_without_traceback():
    r = run_hook(b'{"tool_input": {"command": "ls \xff"}}')
    assert r.returncode == 0
    assert "Traceback" not in r.stderr


def test_legacy_argument_is_ignored():
    """An argument naming a protected command must not decide; stdin does."""
    r = subprocess.run(
        ["bash", str(SCRIPT_SH), "php artisan migrate:fresh"],
        input=payload("git status"), capture_output=True, text=True, env=_clean_env(), timeout=30,
    )
    assert r.returncode == 0


# --- decision-mechanism failures are fail-closed (PD-104-2; F-2, F-3, F-12) -----

def test_python_unavailable_blocks_everything(tmp_path):
    d = copy_scripts(tmp_path)
    bindir = tmp_path / "bin"
    bindir.mkdir()
    for tool in ("cat", "dirname"):
        (bindir / tool).symlink_to(_which(tool))
    for command in ("php artisan db:wipe", "git status"):
        r = run_copy(d, payload(command), path=str(bindir))
        assert r.returncode == 2, (command, r.stderr)
        assert "decision mechanism" in r.stderr


def test_missing_decision_script_blocks_with_clear_message(tmp_path):
    d = copy_scripts(tmp_path)
    (d / SCRIPT_PY.name).unlink()
    r = run_copy(d, payload("git status"))
    assert r.returncode == 2
    assert "decision mechanism" in r.stderr
    assert SCRIPT_PY.name in r.stderr


@pytest.mark.skipif(hasattr(os, "geteuid") and os.geteuid() == 0, reason="root can read mode-000 files")
def test_unreadable_decision_script_blocks(tmp_path):
    d = copy_scripts(tmp_path)
    (d / SCRIPT_PY.name).chmod(0)
    try:
        r = run_copy(d, payload("git status"))
    finally:
        (d / SCRIPT_PY.name).chmod(0o644)
    assert r.returncode == 2
    assert "decision mechanism" in r.stderr


def test_decision_script_crash_blocks(tmp_path):
    d = copy_scripts(tmp_path)
    (d / SCRIPT_PY.name).write_text("raise RuntimeError('boom')\n")
    r = run_copy(d, payload("git status"))
    assert r.returncode == 2
    assert "decision mechanism" in r.stderr


def test_decision_script_syntax_error_blocks(tmp_path):
    d = copy_scripts(tmp_path)
    (d / SCRIPT_PY.name).write_text("def broken(:\n")
    r = run_copy(d, payload("git status"))
    assert r.returncode == 2


@pytest.mark.parametrize("code", [0, 1, 2, 3, 7, 13])
def test_invalid_decision_code_blocks(tmp_path, code):
    """Only 10/11/12 are decisions; interpreter codes (0, 1, 2) can never be read as one."""
    d = copy_scripts(tmp_path)
    r = run_copy(d, payload("git status"), path=python_shim(tmp_path, f"cat >/dev/null; exit {code}"))
    assert r.returncode == 2, r.stderr
    assert "decision mechanism" in r.stderr


def test_python_killed_by_signal_blocks(tmp_path):
    d = copy_scripts(tmp_path)
    r = run_copy(d, payload("git status"), path=python_shim(tmp_path, "cat >/dev/null; kill -SEGV $$"))
    assert r.returncode == 2


@pytest.mark.parametrize("code,expected", [(10, 0), (11, 2), (12, 1)])
def test_decision_codes_map_to_hook_exit_codes(tmp_path, code, expected):
    d = copy_scripts(tmp_path)
    r = run_copy(d, payload("git status"), path=python_shim(tmp_path, f"cat >/dev/null; exit {code}"))
    assert r.returncode == expected


# --- stdin read failure is fail-closed (Gate 1.8, Gate 1.7 F-1) ----------------

def _run_configured_with(stdin_handle, path: str) -> subprocess.CompletedProcess:
    env = _clean_env()
    env["PATH"] = path
    return subprocess.run(
        [_which("bash"), "-c", _configured_hook_command()],
        stdin=stdin_handle, capture_output=True, text=True, env=env, timeout=30, cwd=REPO,
    )


def test_stdin_read_error_blocks_through_configured_hook(tmp_path):
    """A read error on stdin (here: stdin is a directory, EISDIR) must block,
    never reach the fail-open 'unreadable input' warning (exit 1)."""
    fd = os.open(str(tmp_path), os.O_RDONLY)
    try:
        r = _run_configured_with(fd, os.environ["PATH"])
    finally:
        os.close(fd)
    assert r.returncode == 2, r.stderr
    assert "decision mechanism" in r.stderr


def test_protected_command_blocks_without_cat_on_path(tmp_path):
    """Gate 1.7 probe: with `cat` unavailable the old shell read produced empty
    input and a protected command exited 1. The read must not depend on it."""
    bindir = tmp_path / "bin"
    bindir.mkdir()
    for tool in ("bash", "python3", "dirname"):
        (bindir / tool).symlink_to(_which(tool))
    stdin_file = tmp_path / "payload.json"
    stdin_file.write_text(payload("php artisan db:wipe"), encoding="utf-8")
    with open(stdin_file, "rb") as fh:
        r = _run_configured_with(fh, str(bindir))
    assert r.returncode == 2, r.stderr


def test_input_specific_crash_message_does_not_claim_global_lockout(tmp_path):
    """Gate 1.7 F-3: a crash caused by one input must not assert that every
    Bash call is blocked."""
    d = copy_scripts(tmp_path)
    (d / SCRIPT_PY.name).write_text("raise RuntimeError('boom')\n")
    r = run_copy(d, payload("git status"))
    assert r.returncode == 2
    assert "Every Bash call is blocked" not in r.stderr
    assert "this call" in r.stderr.lower()


# --- documentation corresponds to the implementation ---------------------------

def test_guide_07_documents_entry_point_failures_as_non_blocking():
    """Gate 1.7 F-2(a): the guide must not claim the entry script fails closed."""
    guide = GUIDE_07.read_text(encoding="utf-8")
    assert "or the script not run" not in guide
    for marker in ("entry script missing", "CLAUDE_PROJECT_DIR", "timeout"):
        assert marker in guide, f"guide 07 does not document: {marker}"

def test_decision_codes_in_code_match_guide_07():
    m = re.search(r"^ALLOW, BLOCK, WARN = (\d+), (\d+), (\d+)$", SCRIPT_PY.read_text(), re.MULTILINE)
    assert m, "decision code constants not found"
    guide = GUIDE_07.read_text(encoding="utf-8")
    for code in m.groups():
        assert f"| {code} |" in guide, f"guide 07 does not document decision code {code}"


@pytest.mark.parametrize("doc", [GUIDE_03, GUIDE_07, README])
def test_docs_do_not_reference_the_obsolete_pattern_array(doc):
    assert "DANGEROUS_PATTERNS" not in doc.read_text(encoding="utf-8")
