"""The `briefing` command and its observation record (EKS-83, S3.2).

CALLABLE. Builds a ScopeRequest from repeatable arguments (lists of text,
never bare strings) and calls the existing use case `prepare_briefing`. No
resolution, reference or package logic lives here (hexagonal: adapter only).

    eks_path.py briefing --schema <contexts.yaml> --observations <file.jsonl>
        [--package <file>]... [--context K]... [--path P]... [--ref D-n]...
        [--task TEXT] [--format json|markdown] [--repo-root DIR]

PRODUCT-INDEPENDENT. EKS ships no schema, package or observation location; a
product passes its own (its npm script does). No default package exists.

EXIT CODES (the engineering-path convention): 0 briefing · 1 refusal (incl. a
recorded SOURCE_UNAVAILABLE for invalid source content, and EKS-110's
EXTRACT_NOT_VERBATIM; a cited line absent at its commit is SOURCE_UNAVAILABLE) ·
2 usage or boundary error (git not runnable for the verbatim check, or --repo-root
not inside a git work tree; bad or non-UTF-8 arguments, pathological input, output not encodable for
stdout, observation or output not writable) · 3 unexpected internal error (a bug:
traceback on stderr, never presented as a refusal; EKS-91, EKS-92).

DELIVERY BOUNDARY AND OBSERVATION (schema eks.briefing.observation/v2; EKS-92):
  1. the result is prepared, serialised and ENCODED for the actual stdout;
     if it cannot be encoded: exit 2, nothing recorded;
  2. ONE line with event "prepared" is appended: "prepared and about to be
     written". It never means "received"; `contained` lists what the result
     contained. If it cannot be written: exit 2 (file error) or 3, nothing printed;
  3. the output is written and flushed. If that fails: a SECOND line with
     event "output_failed" (same briefing_id) is appended, exit 2. The log is
     append-only: the truth is added, never retracted.
  NOT transactional: if the "output_failed" line also cannot be written, stderr
  says so. A successful stdout write does not prove that a consumer received or
  read the result. Usage and boundary errors before step 2 write nothing.

CLAIM BOUNDARY (do not weaken). The record proves that a result was prepared
at a given commit, from given package files, and what it contained. It does
NOT prove that any agent read, understood or applied it: `agent_use` is always
"not observed" (agent use is EKS-85/EKS-87's question). The task text is
recorded only as SHA-256 and length; recorded paths are repository-relative,
and absolute or traversing paths outside the repository are recorded as
PSEUDONYMOUS sha256-prefix markers (EKS-91 HF-5, EKS-92 JF-2/JF-7): no raw
local filesystem locations, but not anonymity either.
"""
from __future__ import annotations

import argparse
import datetime as _dt
import hashlib
import json
import os
import subprocess
import sys
import traceback
import uuid
from pathlib import Path
from typing import Any

from ..application.briefing import prepare_briefing
from ..domain.briefing import Briefing, Refusal, ScopeRequest, SourceLines, VerificationUnavailable
from .briefing_output import dumps_strict, render_markdown, to_strict_json_value
from .git_snapshot import Snapshot, SnapshotUnavailable, resolve_snapshot
from .git_source_lines import git_source_lines
from .package_files import snapshot_context_map_loader, snapshot_package_loader
from .repository_paths import PathRefused, to_repository_relative

OBSERVATION_SCHEMA = "eks.briefing.observation/v2"   # v2 (EKS-92): explicit `event`; `delivered` -> `contained`
AGENT_USE = "not observed"


# --- seams (replaced in tests) ------------------------------------------------------

def _new_id() -> str:
    return uuid.uuid4().hex


def _now() -> str:
    return _dt.datetime.now(_dt.timezone.utc).replace(microsecond=0).isoformat().replace("+00:00", "Z")


def _source_lines(repo_root: Path) -> SourceLines:
    """The verbatim check reads cited lines from git (EKS-110)."""
    return git_source_lines(repo_root)


def _snapshot(repo_root: Path) -> Snapshot:
    """EKS-118 G-3 slice 1: HEAD resolved ONCE, before any source is read (the resolution
    commit); package and schema are read from it, never from the working tree."""
    return resolve_snapshot(repo_root)


def _pinned_source(raw: str, repo_root: Path) -> tuple[str | None, str]:
    """A source path as given (relative to the working directory, or absolute) -> its
    repository-relative path, or None when it lies outside the repository and cannot be
    pinned; plus the name used in messages (outside: a pseudonym, never the local path)."""
    absolute = raw if raw.startswith("/") else os.path.join(os.getcwd(), raw)
    try:
        rel = to_repository_relative(absolute, repo_root)
        return rel, rel
    except PathRefused:
        return None, _pseudonym("outside-repository", absolute)


def _dirty_inputs(snapshot: Snapshot, cited: list[tuple[str | None, str]]) -> list[dict[str, str]]:
    """Uncommitted change of a cited input: REPORTED, never used (ADR §4.11)."""
    found: list[dict[str, str]] = []
    for rel, _ in cited:
        if rel is None or any(d["path"] == rel for d in found):
            continue
        kind = snapshot.change(rel)
        if kind:
            found.append({"path": rel, "kind": kind})
    return found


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
                   help="the repository: its HEAD is the resolution commit the schema and packages are read "
                        "from; absolute paths are made relative to it (default: the current directory)")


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

def _pseudonym(prefix: str, raw: str) -> str:
    # PSEUDONYMOUS, not anonymous (EKS-92, JF-7): an unsalted sha256 prefix of a path can be
    # matched by guessing candidate paths, and it is linkable across records.
    return f"{prefix}:" + hashlib.sha256(raw.encode("utf-8")).hexdigest()[:16]


def _observed_path(raw: str, repo_root: Path) -> str:
    """How a REQUEST path is recorded (EKS-91 HF-5; EKS-92 JF-2): data minimisation for the
    persistent log. Relative paths as given unless they contain a `..` segment (then masked;
    the domain refuses them anyway); absolute paths inside the repository as
    repository-relative; absolute paths outside it masked (home directories carry account names)."""
    if not raw.startswith("/"):
        return _pseudonym("masked-relative", raw) if ".." in raw.split("/") else raw
    try:
        return to_repository_relative(raw, repo_root)
    except PathRefused:
        return _pseudonym("outside-repository", raw)


def _observed_source(raw: str, repo_root: Path) -> str:
    """How a PACKAGE path is recorded (EKS-92, JF-2): it is read relative to the working
    directory, so it is resolved there first, then recorded repository-relative or masked."""
    absolute = raw if raw.startswith("/") else os.path.join(os.getcwd(), raw)
    try:
        return to_repository_relative(absolute, repo_root)
    except PathRefused:
        return _pseudonym("outside-repository", absolute)


def _observation(briefing_id: str, observed_at: str, head: str, request: ScopeRequest,
                 sources: list[str], result: Briefing | Refusal, repo_root: Path) -> dict[str, Any]:
    text = request.task_text
    record: dict[str, Any] = {
        "schema": OBSERVATION_SCHEMA,
        "event": "prepared",   # prepared, serialised and encoded; about to be written. Never "received"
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
        "package_sources": [_observed_source(s, repo_root) for s in sources],
        "agent_use": AGENT_USE,
    }
    if isinstance(result, Refusal):
        refusal = result.to_dict()
        record.update(outcome="refusal", reason=result.reason.value, context=None, package=None,
                      contained=None, candidates=refusal["candidates"])
    else:
        fields = result.package.fields
        record.update(
            outcome="briefing", reason=None, context=result.context,
            package={"package": fields.get("package"), "knowledge_id": fields.get("knowledge_id"),
                     "reviewed_at_commit": fields.get("reviewed_at_commit")},
            contained={"critical": [i.id for i in result.critical_items],   # what the result CONTAINED
                       "by_reference": [i.id for i in result.by_reference_items]},
            candidates=None)
    return record


def _encode_line(record: dict[str, Any]) -> bytes:
    # Fully serialised and ENCODED before any file is opened (EKS-91, HF-3): an encoding
    # failure can never leave an empty or partial log file behind.
    return (json.dumps(to_strict_json_value(record), ensure_ascii=False, sort_keys=True, allow_nan=False)
            + "\n").encode("utf-8")


def _append_line(path: Path, line: bytes) -> None:
    path.parent.mkdir(parents=True, exist_ok=True)
    with path.open("ab") as fh:
        fh.write(line)   # one complete line per call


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
        snapshot = _snapshot(args.repo_root)   # FIRST: no source is read before the commit is fixed
    except SnapshotUnavailable as exc:
        print(f"error: no resolution commit ({exc}); boundary error, no briefing, no observation",
              file=sys.stderr)
        return 2
    try:
        request = _build_request(args)
        sources = [str(p) for p in args.package]
        schema = _pinned_source(str(args.schema), args.repo_root)
        packages = [_pinned_source(s, args.repo_root) for s in sources]
        dirty = _dirty_inputs(snapshot, [schema, *packages])
        try:
            result = prepare_briefing(request,
                                      snapshot_context_map_loader(snapshot.read, snapshot.commit, *schema),
                                      snapshot_package_loader(snapshot.read, snapshot.commit, packages),
                                      source_lines=_source_lines(args.repo_root))
        except VerificationUnavailable as exc:   # EKS-110: never a briefing with an unverified quote
            print(f"error: extracts could not be verified ({exc}); boundary error, no briefing, no observation",
                  file=sys.stderr)
            return 2
        except RecursionError:  # EKS-91, HF-9: only loading and the use case mean "input too deep"
            print("error: input is too deeply nested to process (boundary error; no briefing, no observation)",
                  file=sys.stderr)
            return 2
        briefing_id, head, now = _new_id(), snapshot.commit, _now()
        envelope = {
            "briefing_id": briefing_id,
            "head_commit": head,                 # = resolution_commit (EKS-ADR-G3-01 §4.7.1)
            "resolution_commit": snapshot.commit,
            "head_state": snapshot.head_state,
            "head_branch": snapshot.head_branch,
            "dirty_inputs": dirty,
            "generated_at": now,
            "outcome": "refusal" if isinstance(result, Refusal) else "briefing",
            "package_sources": sources,
            "agent_use": AGENT_USE,
            "result": result.to_dict(),
        }
        output = dumps_strict(envelope) if args.format == "json" else render_markdown(
            to_strict_json_value(envelope))
        output = output if output.endswith("\n") else output + "\n"
        line = _encode_line(_observation(briefing_id, now, head, request, sources, result, args.repo_root))
    except Exception:  # noqa: BLE001 — reported, not swallowed (EKS-91, HF-2/HF-9)
        return _internal_error()

    # DELIVERY BOUNDARY (EKS-92, JF-1; EKS-93). Order: stdout available -> encode for the real
    # stdout -> record "prepared" -> write + flush -> on failure, record "output_failed" and
    # discard the buffered output. Not transactional.
    if sys.stdout is None:   # EKS-93, KF-2: started with fd 1 closed; detected before recording
        print("error: standard output is closed or unavailable (no briefing, no observation)", file=sys.stderr)
        return 2
    encoding = getattr(sys.stdout, "encoding", None) or "utf-8"
    try:
        # EKS-94, LF-2 (reverses EKS-93 KF-8): ALWAYS strict. A lossy error mode on the stream
        # (replace, backslashreplace, ignore, ...) would alter verbatim extracts or break the JSON
        # while "prepared" is recorded; output that is exactly encodable is unaffected by the mode.
        output.encode(encoding, "strict")
    except (UnicodeEncodeError, LookupError):
        print(f"error: the result cannot be represented exactly in this output's encoding ({encoding}); "
              "set PYTHONIOENCODING=utf-8 (no briefing, no observation)", file=sys.stderr)
        return 2
    try:
        _append_line(args.observations, line)
    except OSError as exc:
        print(f"error: the observation record could not be written to {args.observations}: "
              f"{exc.strerror or exc}. No briefing is issued without its observation.", file=sys.stderr)
        return 2
    except Exception:  # noqa: BLE001 — a non-file failure while recording is a bug (exit 3)
        return _internal_error()
    try:
        sys.stdout.write(output)
        sys.stdout.flush()
    except (OSError, ValueError) as exc:   # e.g. disk full, broken pipe, closed stream
        recorded = _record_output_failed(args.observations, briefing_id, head, result, exc)
        _discard_buffered_stdout()   # EKS-93, KF-1: no second failure at interpreter shutdown (exit 120)
        print(f"error: the result could not be written to standard output ({exc})"
              + ("; the observation records event 'output_failed'" if recorded else ""), file=sys.stderr)
        return 2
    return 1 if isinstance(result, Refusal) else 0


def _discard_buffered_stdout() -> None:
    """After a failed write or flush, output may remain in sys.stdout's buffer, and the
    interpreter's own flush at shutdown would fail again and force exit 120 (EKS-93, KF-1).
    Python's documented remedy (the SIGPIPE note in the `signal` docs): point fd 1 at
    os.devnull, so that remaining flush succeeds harmlessly. Streams without a file
    descriptor (test doubles) need nothing; any failure here leaves the earlier exit code."""
    try:
        fd = sys.stdout.fileno()
    except (AttributeError, OSError, ValueError):
        return
    try:
        devnull = os.open(os.devnull, os.O_WRONLY)
        try:
            os.dup2(devnull, fd)
        finally:
            os.close(devnull)
    except OSError:
        return


def _record_output_failed(path: Path, briefing_id: str, head: str, result: Briefing | Refusal,
                          exc: BaseException) -> bool:
    record = {"schema": OBSERVATION_SCHEMA, "event": "output_failed", "briefing_id": briefing_id,
              "observed_at": _now(), "head_commit": head, "agent_use": AGENT_USE,
              "outcome": "refusal" if isinstance(result, Refusal) else "briefing",
              "error": type(exc).__name__}
    try:
        _append_line(path, _encode_line(record))
        return True
    except Exception:  # noqa: BLE001 — best effort; stated on stderr, never silent (EKS-93, KF-6)
        print("error: the 'output_failed' record could not be written either; the log's 'prepared' "
              "line for this briefing_id is NOT followed by a delivery-failure record", file=sys.stderr)
        return False


def _internal_error() -> int:
    # An UNEXPECTED failure is a bug, not a refusal: its own exit code (3), the full
    # traceback on stderr for diagnosis, and no observation (nothing was delivered).
    print("internal error: the briefing command failed unexpectedly (exit 3; no briefing, "
          "no observation). Traceback follows:", file=sys.stderr)
    traceback.print_exc(file=sys.stderr)
    return 3
