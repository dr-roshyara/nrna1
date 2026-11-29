"""DB-safety PreToolUse decision (EKS-104). Called by db-safety-check.sh.

Input contract (Claude Code hooks, documented): a JSON object on stdin; the
shell command is ``tool_input.command``. No argument and no environment
variable is consulted.

Decision protocol (Gate 1.6, PD-104-2). Dedicated exit codes that no Python
interpreter failure produces, so a failure can never be read as a decision:
  10  allow
  11  block (the shell exits 2; stderr is shown to the model)
  12  input could not be understood and carries no protected pattern
      (the shell exits 1: a non-blocking warning shown to the user;
      this case is FAIL-OPEN by design and an open Principal question)
Anything else — including Python's own 0, 1 (exception) and 2 (cannot open
file) — makes the shell block: the decision mechanism failed (fail-closed).

There is NO testing exemption (PD-104-1, PD-104-3): no text in the command
(``--env=testing``, ``APP_ENV=testing``, a database name, a comment …) can
unlock a protected segment. Test-database safety is not inferred from text.

The detector never executes the command. It matches text, conservatively:
a pattern anywhere in a segment (quoted, echoed or wrapped) counts.
"""
from __future__ import annotations

import json
import re
import sys

ALLOW, BLOCK, WARN = 10, 11, 12

_SUBSTRINGS = ("migrate:fresh", "migrate:refresh", "db:wipe", "db:seed")
_MIGRATE_SEED = re.compile(r"\bmigrate\S*\b.*?--seed(?:er)?\b", re.IGNORECASE)
_SEGMENT_SPLIT = re.compile(r"&&|\|\||[;|&\n]")
_NAMESPACED_TOKEN = re.compile(r"(?<![\w-])([a-z]+):([a-z]+)(?![\w:-])", re.IGNORECASE)
_ABBREVIABLE = {"migrate": ("fresh", "refresh"), "db": ("wipe", "seed")}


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
    """Return (segment, pattern) of the first protected segment. No exemption."""
    for segment in _SEGMENT_SPLIT.split(command):
        pattern = protected_pattern(segment)
        if pattern:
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


def _block(segment: str, pattern: str, note: str = "") -> int:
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
        "   Destructive database commands are blocked. This hook has no testing",
        "   exemption: no flag, variable or database name in the command unlocks it.",
        "   Use 'php artisan test' (RefreshDatabase manages the test database).",
        "   Any other reset needs a human decision outside the agent session.",
        "   If the command only MENTIONS a pattern (grep, commit message, echo),",
        "   pass the text through a file instead.",
        "",
    ]
    print("\n".join(lines), file=sys.stderr)
    return BLOCK


def decide(raw: str) -> int:
    command = extract_command(raw)
    if command is not None:
        hit = find_violation(command)
        return _block(*hit) if hit else ALLOW
    # Unexpected input: scan the raw text so a protected command never slips
    # through a contract change; otherwise warn visibly without blocking.
    hit = find_violation(raw)
    if hit:
        return _block(*hit, note="hook input was not the documented JSON; raw text scanned")
    print(
        "db-safety-check: hook input was not the documented JSON "
        "(stdin object with tool_input.command); no protected pattern found, "
        "command NOT blocked (fail-open). Check the hook configuration.",
        file=sys.stderr,
    )
    return WARN


def main() -> int:
    raw = sys.stdin.buffer.read().decode("utf-8", errors="replace")
    return decide(raw)


if __name__ == "__main__":
    try:
        sys.exit(main())
    except Exception as exc:  # not a decision: the shell blocks (fail-closed)
        print(f"db-safety-check: decision script error: {exc!r}", file=sys.stderr)
        sys.exit(1)
