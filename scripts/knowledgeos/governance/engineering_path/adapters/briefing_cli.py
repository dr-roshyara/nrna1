"""The `briefing` command and its observation record (EKS-83, S3.2).

CALLABLE. Builds a ScopeRequest from repeatable arguments (lists of text,
never bare strings) and calls the existing use case `prepare_briefing`. No
resolution, reference or package logic lives here (hexagonal: adapter only).

    eks_path.py briefing --schema <contexts.yaml> --observations <file.jsonl>
        [--package <file>]... [--context K]... [--path P]... [--ref D-n]...
        [--task TEXT] [--format json|markdown] [--repo-root DIR]

PRODUCT-INDEPENDENT. EKS ships no schema, package or observation location; a
product passes its own (its npm script does). No default package exists.

EXIT CODES (the engineering-path convention): 0 briefing · 1 refusal ·
2 usage or boundary error (bad or non-UTF-8 arguments, pathological input,
observation not writable) · 3 unexpected internal error (a bug: traceback on
stderr, never presented as a refusal; EKS-91).

OBSERVATION. Every briefing or refusal appends exactly ONE complete JSON line
(schema eks.briefing.observation/v1) BEFORE anything is printed. If the line
cannot be written, the invocation fails with exit 2 and prints no briefing:
there is never an unrecorded success. Usage and boundary errors write nothing.

CLAIM BOUNDARY (do not weaken). The record proves that a briefing was
requested at a given commit, from given package files, and what was returned.
It does NOT prove that any agent read, understood or applied it:
`agent_use` is always "not observed" (agent use is EKS-85/EKS-87's question).
The task text is recorded only as SHA-256 and length; recorded paths are
repository-relative, and absolute paths outside the repository are masked
(EKS-91, HF-5), so the log holds no raw local filesystem locations.
"""
from __future__ import annotations

import argparse
import datetime as _dt
import hashlib
import json
import subprocess
import sys
import traceback
import uuid
from pathlib import Path
from typing import Any

from ..application.briefing import prepare_briefing
from ..domain.briefing import Briefing, Refusal, ScopeRequest
from .briefing_output import dumps_strict, render_markdown, to_strict_json_value
from .package_files import context_map_loader, package_loader
from .repository_paths import PathRefused, to_repository_relative

OBSERVATION_SCHEMA = "eks.briefing.observation/v1"
AGENT_USE = "not observed"


# --- seams (replaced in tests) ------------------------------------------------------

def _new_id() -> str:
    return uuid.uuid4().hex


def _now() -> str:
    return _dt.datetime.now(_dt.timezone.utc).replace(microsecond=0).isoformat().replace("+00:00", "Z")


def _head_commit(repo_root: Path) -> str:
    try:
        out = subprocess.run(["git", "-C", str(repo_root), "rev-parse", "HEAD"],
                             capture_output=True, text=True, timeout=10, check=True)
        return out.stdout.strip() or "unknown"
    except (OSError, subprocess.SubprocessError):
        return "unknown"


# --- parser -------------------------------------------------------------------------

def add_parser(sub: argparse._SubParsersAction) -> None:
    b = sub.add_parser("briefing", help="prepare an Engineering Briefing for a scope (EKS-83)")
    b.add_argument("--schema", type=Path, required=True, help="the product's bounded-context schema YAML")
    b.add_argument("--observations", type=Path, required=True, help="the JSONL file observations are appended to")
    b.add_argument("--package", action="append", default=[], help="a knowledge package file (repeatable)")
    b.add_argument("--context", action="append", default=[], help="a bounded-context key (repeatable)")
    b.add_argument("--path", action="append", default=[], help="a repository path (repeatable)")
    b.add_argument("--ref", action="append", default=[], help="a decision reference, e.g. D-160 (repeatable)")
    b.add_argument("--task", default="", help="the task description (carried, never interpreted)")
    b.add_argument("--format", choices=("json", "markdown"), default="json")
    b.add_argument("--repo-root", type=Path, default=Path.cwd(),
                   help="absolute paths are made relative to this root (default: the current directory)")


# --- request -----------------------------------------------------------------------

def _request_path(raw: str, repo_root: Path) -> str:
    """Absolute paths inside the repository become repository-relative (agents pass
    absolute paths; EKS-75). Relative paths are passed unchanged: the domain refuses
    unnormalised forms itself (RV-11), the CLI never normalises them. An absolute path
    outside the repository is passed unchanged, so the domain refuses it."""
    if not raw.startswith("/"):
        return raw
    try:
        return to_repository_relative(raw, repo_root)
    except PathRefused:
        return raw


def _build_request(args: argparse.Namespace) -> ScopeRequest:
    return ScopeRequest(
        task_text=str(args.task),
        contexts=tuple(str(c) for c in args.context),
        paths=tuple(_request_path(str(p), args.repo_root) for p in args.path),
        refs=tuple(str(r) for r in args.ref),
    )


# --- observation ---------------------------------------------------------------------

def _observed_path(raw: str, repo_root: Path) -> str:
    """How a path is RECORDED (EKS-91, HF-5): data minimisation for the persistent log.
    Relative paths as given; absolute paths inside the repository as repository-relative;
    absolute paths outside it as a non-reversible marker, never raw (home directories
    carry account names)."""
    if not raw.startswith("/"):
        return raw
    try:
        return to_repository_relative(raw, repo_root)
    except PathRefused:
        return "outside-repository:" + hashlib.sha256(raw.encode("utf-8")).hexdigest()[:16]


def _observation(briefing_id: str, observed_at: str, head: str, request: ScopeRequest,
                 sources: list[str], result: Briefing | Refusal, repo_root: Path) -> dict[str, Any]:
    text = request.task_text
    record: dict[str, Any] = {
        "schema": OBSERVATION_SCHEMA,
        "briefing_id": briefing_id,
        "observed_at": observed_at,
        "head_commit": head,
        "request": {
            "task_text_sha256": hashlib.sha256(text.encode("utf-8")).hexdigest(),
            "task_text_length": len(text),
            "contexts": list(request.contexts),
            "paths": [_observed_path(p, repo_root) for p in request.paths],
            "refs": list(request.refs),
        },
        "package_sources": [_observed_path(s, repo_root) for s in sources],
        "agent_use": AGENT_USE,
    }
    if isinstance(result, Refusal):
        refusal = result.to_dict()
        record.update(outcome="refusal", reason=result.reason.value, context=None, package=None,
                      delivered=None, candidates=refusal["candidates"])
    else:
        fields = result.package.fields
        record.update(
            outcome="briefing", reason=None, context=result.context,
            package={"package": fields.get("package"), "knowledge_id": fields.get("knowledge_id"),
                     "reviewed_at_commit": fields.get("reviewed_at_commit")},
            delivered={"critical": [i.id for i in result.critical_items],
                       "by_reference": [i.id for i in result.by_reference_items]},
            candidates=None)
    return record


def _append_line(path: Path, record: dict[str, Any]) -> None:
    # The line is fully serialised and ENCODED before the file is opened (EKS-91, HF-3):
    # an encoding failure can never leave an empty or partial log file behind.
    line = (json.dumps(to_strict_json_value(record), ensure_ascii=False, sort_keys=True, allow_nan=False)
            + "\n").encode("utf-8")
    path.parent.mkdir(parents=True, exist_ok=True)
    with path.open("ab") as fh:
        fh.write(line)   # one complete line per invocation


def _undecodable(args: argparse.Namespace) -> list[str]:
    """Options whose value is not valid text (EKS-91, HF-3). Bytes that are not UTF-8
    arrive from argv as lone surrogates; they would fail later when hashed or logged."""
    def bad(value: Any) -> bool:
        try:
            str(value).encode("utf-8")
            return False
        except UnicodeEncodeError:
            return True
    found = [f"--{name}" for name in ("task", "schema", "observations", "repo_root")
             if bad(getattr(args, name))]
    found += [f"--{name}" for name in ("context", "path", "ref", "package")
              if any(bad(v) for v in getattr(args, name))]
    return [f.replace("_", "-") for f in found]


# --- command -----------------------------------------------------------------------

def run(args: argparse.Namespace) -> int:
    bad = _undecodable(args)
    if bad:
        print(f"usage error: {', '.join(bad)} contains bytes that are not valid UTF-8 text "
              "(no briefing, no observation)", file=sys.stderr)
        return 2
    try:
        request = _build_request(args)
        sources = [str(p) for p in args.package]
        try:
            result = prepare_briefing(request, context_map_loader(args.schema),
                                      package_loader([Path(p) for p in sources]))
        except RecursionError:  # EKS-91, HF-9: only loading and the use case mean "input too deep"
            print("error: input is too deeply nested to process (boundary error; no briefing, no observation)",
                  file=sys.stderr)
            return 2
        briefing_id, head, now = _new_id(), _head_commit(args.repo_root), _now()
        envelope = {
            "briefing_id": briefing_id,
            "head_commit": head,
            "generated_at": now,
            "outcome": "refusal" if isinstance(result, Refusal) else "briefing",
            "package_sources": sources,
            "agent_use": AGENT_USE,
            "result": result.to_dict(),
        }
        output = dumps_strict(envelope) if args.format == "json" else render_markdown(
            to_strict_json_value(envelope))
        record = _observation(briefing_id, now, head, request, sources, result, args.repo_root)
    except Exception:  # noqa: BLE001 — reported, not swallowed (EKS-91, HF-2/HF-9)
        # An UNEXPECTED failure is a bug, not a refusal: its own exit code (3), the full
        # traceback on stderr for diagnosis, and no observation (nothing was delivered).
        print("internal error: the briefing command failed unexpectedly (exit 3; no briefing, "
              "no observation). Traceback follows:", file=sys.stderr)
        traceback.print_exc(file=sys.stderr)
        return 3
    try:
        _append_line(args.observations, record)
    except OSError as exc:
        print(f"error: the observation record could not be written to {args.observations}: "
              f"{exc.strerror or exc}. No briefing is issued without its observation.", file=sys.stderr)
        return 2
    sys.stdout.write(output if output.endswith("\n") else output + "\n")
    return 1 if isinstance(result, Refusal) else 0
