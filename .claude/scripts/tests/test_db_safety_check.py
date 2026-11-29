"""EKS-104 — DB-safety PreToolUse hook, tested through its real interface.

Every test runs the hook command exactly as `.claude/settings.json` configures
it (CLAUDE_PROJECT_DIR set, JSON on stdin, no CLAUDE_TOOL_INPUT). Commands are
strings only: the hook never executes them, and neither do these tests.

Run:  python3 -m pytest .claude/scripts/tests -q
"""
from __future__ import annotations

import json
import os
import subprocess
from pathlib import Path

import pytest

REPO = Path(__file__).resolve().parents[3]
SETTINGS = REPO / ".claude" / "settings.json"
SCRIPT_SH = REPO / ".claude" / "scripts" / "db-safety-check.sh"


def _settings() -> dict:
    return json.loads(SETTINGS.read_text(encoding="utf-8"))


def _configured_hook_command() -> str:
    for group in _settings()["hooks"]["PreToolUse"]:
        if "Bash" in group.get("matcher", ""):
            for hook in group["hooks"]:
                if "db-safety-check" in hook["command"]:
                    return hook["command"]
    raise AssertionError("db-safety-check hook is not configured for Bash")


def run_hook(stdin: str) -> subprocess.CompletedProcess:
    env = {k: v for k, v in os.environ.items() if k != "CLAUDE_TOOL_INPUT"}
    env["CLAUDE_PROJECT_DIR"] = str(REPO)
    return subprocess.run(
        ["bash", "-c", _configured_hook_command()],
        input=stdin, capture_output=True, text=True, env=env, timeout=30, cwd=REPO,
    )


def payload(command, tool="Bash") -> str:
    return json.dumps({
        "session_id": "test", "hook_event_name": "PreToolUse",
        "tool_name": tool, "tool_input": {"command": command},
    })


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


# --- testing exemption (preserved, now per segment) --------------------------

@pytest.mark.parametrize("command", [
    "php artisan migrate:fresh --env=testing",
    "APP_ENV=testing php artisan migrate:fresh",
    "DB_DATABASE=nrna_test php artisan db:seed",
])
def test_testing_scoped_segment_is_allowed(command):
    assert run_hook(payload(command)).returncode == 0


@pytest.mark.parametrize("command", [
    "php artisan test --env=testing && php artisan migrate:fresh",
    "export APP_ENV=testing; php artisan migrate:fresh",
    "DB_DATABASE=main php artisan migrate:fresh --path=tests/x",
])
def test_exemption_in_another_segment_does_not_unlock(command):
    assert run_hook(payload(command)).returncode == 2


# --- allowed commands ---------------------------------------------------------

@pytest.mark.parametrize("command", [
    "php artisan test",
    "php artisan migrate:status",
    "php artisan db:show",
    "git status",
    "ls -la",
    "php artisan migrate",
])
def test_allowed_command_passes(command):
    r = run_hook(payload(command))
    assert r.returncode == 0, r.stderr


# --- malformed / unexpected input --------------------------------------------

def test_empty_input_warns_without_blocking():
    r = run_hook("")
    assert r.returncode == 1
    assert "db-safety-check" in r.stderr


def test_malformed_json_without_pattern_warns():
    r = run_hook("{not json")
    assert r.returncode == 1


def test_malformed_json_with_pattern_is_blocked():
    assert run_hook('{"tool_input": {"command": "php artisan migrate:fresh"').returncode == 2


def test_missing_command_field_warns():
    r = run_hook(json.dumps({"tool_name": "Bash", "tool_input": {}}))
    assert r.returncode == 1


def test_non_string_command_with_pattern_is_blocked():
    assert run_hook(json.dumps({"tool_input": {"command": ["php", "artisan", "db:wipe"]}})).returncode == 2


def test_non_object_json_warns():
    assert run_hook("[1, 2, 3]").returncode == 1


def test_legacy_argument_is_ignored():
    """An argument naming a protected command must not decide; stdin does."""
    env = {k: v for k, v in os.environ.items() if k != "CLAUDE_TOOL_INPUT"}
    r = subprocess.run(
        ["bash", str(SCRIPT_SH), "php artisan migrate:fresh"],
        input=payload("git status"), capture_output=True, text=True, env=env, timeout=30,
    )
    assert r.returncode == 0


def test_python_unavailable_falls_back_to_raw_scan(tmp_path):
    """With no python3 on PATH the shell entry point still blocks."""
    bindir = tmp_path / "bin"
    bindir.mkdir()
    for tool in ("cat", "grep", "dirname", "printf"):
        src = subprocess.run(["bash", "-c", f"command -v {tool}"], capture_output=True, text=True).stdout.strip()
        if src.startswith("/"):
            (bindir / tool).symlink_to(src)
    env = {"PATH": str(bindir), "CLAUDE_PROJECT_DIR": str(REPO)}
    bash = subprocess.run(["bash", "-c", "command -v bash"], capture_output=True, text=True).stdout.strip()
    r = subprocess.run([bash, str(SCRIPT_SH)], input=payload("php artisan db:wipe"),
                       capture_output=True, text=True, env=env, timeout=30)
    assert r.returncode == 2
    r = subprocess.run([bash, str(SCRIPT_SH)], input=payload("git status"),
                       capture_output=True, text=True, env=env, timeout=30)
    assert r.returncode == 1
