"""DB-safety PreToolUse decision (EKS-104). Called by db-safety-check.sh.

Input contract (Claude Code hooks, documented): a JSON object on stdin; the
shell command is ``tool_input.command``. No argument and no environment
variable is consulted.

Exit codes returned to the shell entry point:
  0  allow
  2  block (stderr is shown to the model by Claude Code)
  3  input could not be understood and carries no protected pattern;
     the shell maps this to exit 1 (non-blocking, shown to the user)
Any other code (an interpreter crash) makes the shell fall back to a raw scan.

The detector never executes the command. It matches text, conservatively:
a pattern anywhere in a segment (quoted, echoed or wrapped) counts.
"""
from __future__ import annotations

import json
import re
import sys

ALLOW, BLOCK, UNREADABLE = 0, 2, 3

_SUBSTRINGS = ("migrate:fresh", "migrate:refresh", "db:wipe", "db:seed")
_MIGRATE_SEED = re.compile(r"\bmigrate\S*\b.*?--seed(?:er)?\b", re.IGNORECASE)
_SEGMENT_SPLIT = re.compile(r"&&|\|\||[;|&\n]")
_NAMESPACED_TOKEN = re.compile(r"(?<![\w-])([a-z]+):([a-z]+)(?![\w:-])", re.IGNORECASE)
_ABBREVIABLE = {"migrate": ("fresh", "refresh"), "db": ("wipe", "seed")}
_TESTING_SCOPE = re.compile(
    r"--env[= ]testing\b|\bAPP_ENV=testing\b|\bDB_DATABASE=\S*test", re.IGNORECASE
)


def _abbreviated(segment: str) -> str | None:
    """Symfony console accepts unambiguous prefixes (``migrate:f``, ``db:w``)."""
    if "artisan" not in segment.lower():
        return None
    for ns, name in _NAMESPACED_TOKEN.findall(segment):
        ns, name = ns.lower(), name.lower()
        for full_ns, names in _ABBREVIABLE.items():
            if full_ns.startswith(ns):
                for full_name in names:
                    if full_name.startswith(name):
                        return f"{full_ns}:{full_name} (abbreviated as {ns}:{name})"
    return None


def protected_pattern(segment: str) -> str | None:
    lowered = segment.lower()
    for pattern in _SUBSTRINGS:
        if pattern in lowered:
            return pattern
    if _MIGRATE_SEED.search(segment):
        return "migrate --seed"
    return _abbreviated(segment)


def find_violation(command: str) -> tuple[str, str] | None:
    """Return (segment, pattern) of the first unexempted protected segment."""
    for segment in _SEGMENT_SPLIT.split(command):
        pattern = protected_pattern(segment)
        if pattern and not _TESTING_SCOPE.search(segment):
            return segment.strip(), pattern
    return None


def extract_command(raw: str) -> str | None:
    try:
        data = json.loads(raw)
    except (ValueError, TypeError):
        return None
    if not isinstance(data, dict):
        return None
    tool_input = data.get("tool_input")
    if not isinstance(tool_input, dict):
        return None
    command = tool_input.get("command")
    return command if isinstance(command, str) else None


def _block(command: str, segment: str, pattern: str, note: str = "") -> int:
    lines = [
        "",
        "BLOCKED: destructive database command detected (db-safety-check)",
        f"   Pattern: {pattern}",
        f"   Segment: {segment[:300]}",
    ]
    if note:
        lines.append(f"   Note:    {note}")
    lines += [
        "",
        "   This targets the MAIN database. To proceed in the SAME command segment:",
        "     add --env=testing  (php artisan migrate:fresh --env=testing)",
        "     or APP_ENV=testing (APP_ENV=testing php artisan migrate:fresh)",
        "   Prefer 'php artisan test' (RefreshDatabase handles the test DB).",
        "",
    ]
    print("\n".join(lines), file=sys.stderr)
    return BLOCK


def decide(raw: str) -> int:
    command = extract_command(raw)
    if command is not None:
        hit = find_violation(command)
        return _block(command, *hit) if hit else ALLOW
    # Unexpected input: scan the raw text so a protected command never slips
    # through a contract change; otherwise warn visibly without blocking.
    hit = find_violation(raw)
    if hit:
        return _block(raw, *hit, note="hook input was not the documented JSON; raw text scanned")
    print(
        "db-safety-check: hook input was not the documented JSON "
        "(stdin object with tool_input.command); no protected pattern found, "
        "command not blocked. Check the hook configuration.",
        file=sys.stderr,
    )
    return UNREADABLE


def main() -> int:
    raw = sys.stdin.read()
    try:
        return decide(raw)
    except Exception:  # never let a bug become an allow
        hit = find_violation(raw) if isinstance(raw, str) else None
        if hit:
            return _block(raw, *hit, note="internal error; raw text scanned")
        print("db-safety-check: internal error; no protected pattern in raw input.", file=sys.stderr)
        return UNREADABLE


if __name__ == "__main__":
    sys.exit(main())
