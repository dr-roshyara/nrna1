"""Engineering Briefing core (EKS-82, S3.1): the domain model.

WHAT IT DOES
    Turns a scope request (bounded-context keys, repository paths, decision
    references) into a briefing drawn from ONE product knowledge package, or
    into a refusal. Deterministic: no NLP, no search, no inference from prose
    (DEC-1 §7.2). The task text is carried and returned, never interpreted.

CLAIM BOUNDARY (do not weaken)
    - A briefing carries the package's content UNCHANGED. It never decides
      authority: each item's authority is "as the source states it", and being
      marked critical is NOT authority (S2 contract §2.4, §2.5).
    - Conflicts are surfaced, never resolved (S2 contract §2.4; K-1 stays
      unresolved, S3 decision D-S3-2).
    - Absent from the extract does not mean inapplicable.
    - A briefing is not evidence that knowledge was read, understood or applied.

FAIL CLOSED
    Nothing supplied, an unknown context, an invalid or unresolved path,
    contexts and paths that disagree, more than one context, an unresolved or
    ambiguous reference, a missing or malformed package, or an unreadable
    source: each gives a Refusal with a reason and candidates. Never a partial
    briefing presented as complete, never a silently wider scope.

Pure domain: stdlib value types only. Reading files is an adapter's job.
"""
from __future__ import annotations

from dataclasses import dataclass, field
from enum import Enum
from pathlib import PurePosixPath
from typing import Any, Mapping

MAX_CLAUSES = 3  # S2 contract §2.5, R-b

ABSENT_IS_NOT_INAPPLICABLE = "Absent from the extract does not mean inapplicable."
CRITICAL_IS_NOT_AUTHORITY = (
    "Being marked critical does not make a decision authoritative; "
    "each item's authority is as its source states it.")
EXTRACT_IS_NOT_COMPLETE = (
    "An extract is a verbatim selection, not the complete decision; read the source for every critical item.")
CONFLICTS_ARE_NOT_RESOLVED = "Conflicts are surfaced, never resolved; their resolution is not this briefing's."
NOTICES = (ABSENT_IS_NOT_INAPPLICABLE, CRITICAL_IS_NOT_AUTHORITY, EXTRACT_IS_NOT_COMPLETE, CONFLICTS_ARE_NOT_RESOLVED)


class SourceError(Exception):
    """A knowledge source could not be read or is not in the expected form.
    Raised by adapters; turned into a SOURCE_UNAVAILABLE refusal."""


class MalformedPackage(ValueError):
    """A package does not satisfy the contract's required shape."""


class RefusalReason(Enum):
    NOTHING_SUPPLIED = "NOTHING_SUPPLIED"
    UNKNOWN_CONTEXT = "UNKNOWN_CONTEXT"
    INVALID_PATH = "INVALID_PATH"
    UNRESOLVED_PATH = "UNRESOLVED_PATH"
    CONFLICTING_SCOPE = "CONFLICTING_SCOPE"
    UNRESOLVED_REFERENCE = "UNRESOLVED_REFERENCE"
    MISSING_PACKAGE = "MISSING_PACKAGE"
    MALFORMED_PACKAGE = "MALFORMED_PACKAGE"
    SOURCE_UNAVAILABLE = "SOURCE_UNAVAILABLE"


@dataclass(frozen=True)
class ScopeRequest:
    task_text: str = ""
    contexts: tuple[str, ...] = ()
    paths: tuple[str, ...] = ()
    refs: tuple[str, ...] = ()

    def to_dict(self) -> dict[str, Any]:
        return {"task_text": self.task_text, "contexts": list(self.contexts),
                "paths": list(self.paths), "refs": list(self.refs)}


@dataclass(frozen=True)
class Refusal:
    reason: RefusalReason
    message: str
    candidates: tuple[str, ...]
    request: ScopeRequest

    def to_dict(self) -> dict[str, Any]:
        return {"refused": True, "reason": self.reason.value, "message": self.message,
                "candidates": list(self.candidates), "request": self.request.to_dict()}


@dataclass(frozen=True)
class Clause:
    text: str
    label: str | None = None


@dataclass(frozen=True)
class Provenance:
    file: str
    line: int
    commit: str
    capacity_date: str | None = None


@dataclass(frozen=True)
class Item:
    id: str
    critical: bool
    kind: str
    applicability: str | None
    authority: str
    status_basis: str
    superseded_by: str
    source: str
    provenance: Provenance
    extract: tuple[Clause, ...]
    basis: str            # criticality_justification when critical, exclusion_basis otherwise
    selection_basis: str | None

    def to_dict(self) -> dict[str, Any]:
        return {
            "id": self.id, "critical": self.critical, "kind": self.kind,
            "applicability": self.applicability, "authority": self.authority,
            "status_basis": self.status_basis, "superseded_by": self.superseded_by,
            "source": self.source,
            "provenance": {"file": self.provenance.file, "line": self.provenance.line,
                           "commit": self.provenance.commit, "capacity_date": self.provenance.capacity_date},
            "extract": [{"label": c.label, "text": c.text} for c in self.extract],
            ("criticality_justification" if self.critical else "exclusion_basis"): self.basis,
            "selection_basis": self.selection_basis,
        }


@dataclass(frozen=True)
class Package:
    package: str
    knowledge_id: str
    status: str
    context: str
    reviewed_at_commit: str
    consumer_contract: str | None
    items: tuple[Item, ...]
    conflicts: Any = field(default_factory=list)
    gaps: Any = field(default_factory=list)
    criticality_depends_on: Any = None
    external_dependencies: Any = None
    residuals_note: str | None = None
    test_refs: Any = field(default_factory=list)

    def holds(self, ref: str) -> bool:
        return any(i.id == ref for i in self.items)


@dataclass(frozen=True)
class Briefing:
    request: ScopeRequest
    context: str
    resolution: tuple[str, ...]
    requested_refs: tuple[str, ...]
    package: Package
    notices: tuple[str, ...] = NOTICES

    @property
    def critical_items(self) -> list[Item]:
        return [i for i in self.package.items if i.critical]

    @property
    def by_reference_items(self) -> list[Item]:
        return [i for i in self.package.items if not i.critical]

    def to_dict(self) -> dict[str, Any]:
        p = self.package
        return {
            "request": self.request.to_dict(),
            "context": self.context,
            "resolution": list(self.resolution),
            "requested_refs": list(self.requested_refs),
            "notices": list(self.notices),
            "package": {"package": p.package, "knowledge_id": p.knowledge_id, "status": p.status,
                        "context": p.context, "reviewed_at_commit": p.reviewed_at_commit,
                        "consumer_contract": p.consumer_contract, "test_refs": p.test_refs},
            "critical": [i.to_dict() for i in self.critical_items],
            "by_reference": [i.to_dict() for i in self.by_reference_items],
            "conflicts": p.conflicts,
            "gaps": p.gaps,
            "criticality_depends_on": p.criticality_depends_on,
            "external_dependencies": p.external_dependencies,
            "residuals_note": p.residuals_note,
        }


# --- parsing (raw mappings from adapters -> value types) -----------------------------

def parse_context_map(raw: Any) -> dict[str, str | None]:
    """`contexts: {key: {code_path: str | null}}` (the bounded-context schema)."""
    contexts = raw.get("contexts") if isinstance(raw, Mapping) else None
    if not isinstance(contexts, Mapping) or not contexts:
        raise SourceError("context schema has no 'contexts' mapping")
    result: dict[str, str | None] = {}
    for key, spec in contexts.items():
        code_path = spec.get("code_path") if isinstance(spec, Mapping) else None
        if code_path is not None and (not isinstance(code_path, str) or not code_path.strip()):
            raise SourceError(f"context {key!r} has an invalid code_path")
        result[str(key)] = code_path.strip().rstrip("/") if code_path else None
    return result


def _text(raw: Mapping, key: str, where: str) -> str:
    value = raw.get(key)
    if not isinstance(value, str) or not value.strip():
        raise MalformedPackage(f"{where}: '{key}' is missing or empty")
    return value


def _parse_item(raw: Any, index: int) -> Item:
    if not isinstance(raw, Mapping):
        raise MalformedPackage(f"decision #{index} is not a mapping")
    did = _text(raw, "id", f"decision #{index}")
    where = f"decision {did}"
    critical = raw.get("critical")
    if not isinstance(critical, bool):
        raise MalformedPackage(f"{where}: 'critical' must be true or false")
    prov = raw.get("provenance")
    if not isinstance(prov, Mapping) or not isinstance(prov.get("line"), int):
        raise MalformedPackage(f"{where}: provenance needs file, line and commit")
    provenance = Provenance(_text(prov, "file", where), prov["line"], _text(prov, "commit", where),
                            prov.get("capacity_date"))
    extract_raw = raw.get("extract")
    if critical:
        if not isinstance(extract_raw, list) or not 1 <= len(extract_raw) <= MAX_CLAUSES:
            raise MalformedPackage(f"{where}: a critical item needs 1 to {MAX_CLAUSES} extract clauses")
        clauses = []
        for c in extract_raw:
            if not isinstance(c, Mapping):
                raise MalformedPackage(f"{where}: an extract clause is not a mapping")
            label = c.get("label")
            if label is not None and not isinstance(label, str):
                raise MalformedPackage(f"{where}: a clause label must be text")
            clauses.append(Clause(_text(c, "text", where), label))
        extract, basis = tuple(clauses), _text(raw, "criticality_justification", where)
    else:
        if extract_raw not in (None, []):
            raise MalformedPackage(f"{where}: an item delivered by reference carries no extract")
        extract, basis = (), _text(raw, "exclusion_basis", where)
    return Item(
        id=did, critical=critical, kind=_text(raw, "kind", where), applicability=raw.get("applicability"),
        authority=_text(raw, "authority", where), status_basis=_text(raw, "status_basis", where),
        superseded_by=_text(raw, "superseded_by", where), source=_text(raw, "source", where),
        provenance=provenance, extract=extract, basis=basis, selection_basis=raw.get("selection_basis"))


def parse_package(raw: Any) -> Package:
    if not isinstance(raw, Mapping):
        raise MalformedPackage("package is not a mapping")
    scope = raw.get("scope")
    if not isinstance(scope, Mapping):
        raise MalformedPackage("package: 'scope' is missing")
    decisions = raw.get("decisions")
    if not isinstance(decisions, list) or not decisions:
        raise MalformedPackage("package: 'decisions' is missing or empty")
    items = tuple(_parse_item(d, n) for n, d in enumerate(decisions, start=1))
    ids = [i.id for i in items]
    if len(ids) != len(set(ids)):
        raise MalformedPackage("package: a decision id occurs twice")
    commit = raw.get("reviewed_at_commit")
    if commit is None or not str(commit).strip():  # an all-digit hash parses as int: accept, keep as text
        raise MalformedPackage("package: 'reviewed_at_commit' is missing")
    return Package(
        package=_text(raw, "package", "package"), knowledge_id=_text(raw, "knowledge_id", "package"),
        status=_text(raw, "status", "package"), context=_text(scope, "context", "package scope"),
        reviewed_at_commit=str(commit),
        consumer_contract=raw.get("consumer_contract"), items=items,
        conflicts=raw.get("conflicts") or [], gaps=raw.get("gaps") or [],
        criticality_depends_on=raw.get("criticality_depends_on"),
        external_dependencies=raw.get("external_dependencies"),
        residuals_note=raw.get("residuals_note"), test_refs=raw.get("test_refs") or [])


# --- scope resolution --------------------------------------------------------------

def _valid_path(path: str) -> bool:
    if not path or path.startswith("/") or "\\" in path:
        return False
    return ".." not in PurePosixPath(path).parts


def _context_of(path: str, context_map: Mapping[str, str | None]) -> str | None:
    """The context whose code_path is the longest whole-segment prefix of path."""
    best: tuple[int, str] | None = None
    for key, code_path in context_map.items():
        if code_path and (path == code_path or path.startswith(code_path + "/")):
            if best is None or len(code_path) > best[0]:
                best = (len(code_path), key)
    return best[1] if best else None


def resolve_scope(request: ScopeRequest, context_map: Mapping[str, str | None],
                  packages: Mapping[str, Package]) -> tuple[str, tuple[str, ...]] | Refusal:
    """Exactly one context, with a trace of how each input resolved, or a Refusal."""
    with_code = tuple(sorted(k for k, v in context_map.items() if v))

    def refuse(reason: RefusalReason, message: str, candidates: tuple[str, ...] = with_code) -> Refusal:
        return Refusal(reason, message, tuple(candidates), request)

    if not (request.contexts or request.paths or request.refs):
        return refuse(RefusalReason.NOTHING_SUPPLIED,
                      "no context, path or reference was supplied; the task text is not interpreted")

    found: set[str] = set()
    trace: list[str] = []
    for key in request.contexts:
        if key not in context_map:
            return refuse(RefusalReason.UNKNOWN_CONTEXT, f"unknown context {key!r}")
        found.add(key)
        trace.append(f"context {key} (supplied)")
    for path in request.paths:
        if not _valid_path(path):
            return refuse(RefusalReason.INVALID_PATH,
                          f"path {path!r} is not a repository-relative path inside the repository")
        key = _context_of(path, context_map)
        if key is None:
            return refuse(RefusalReason.UNRESOLVED_PATH, f"path {path!r} lies under no context's code_path")
        found.add(key)
        trace.append(f"{path} -> {key} (code_path {context_map[key]})")
    if len(found) > 1:
        return refuse(RefusalReason.CONFLICTING_SCOPE,
                      f"the inputs resolve to more than one context: {', '.join(sorted(found))}; "
                      "one context per briefing", tuple(sorted(found)))

    if request.refs:
        if found:
            key = next(iter(found))
            package = packages.get(key)
            if package is None:
                return refuse(RefusalReason.MISSING_PACKAGE, f"no knowledge package for context {key!r}")
            missing = [r for r in request.refs if not package.holds(r)]
            if missing:
                return refuse(RefusalReason.UNRESOLVED_REFERENCE,
                              f"reference(s) {', '.join(missing)} not in the package for {key!r}", (key,))
        else:
            holders: set[str] = set()
            for ref in request.refs:
                held_by = {k for k, p in packages.items() if p.holds(ref)}
                if not held_by:
                    return refuse(RefusalReason.UNRESOLVED_REFERENCE, f"reference {ref} is held by no package",
                                  tuple(sorted(packages)))
                holders |= held_by
            if len(holders) > 1:
                return refuse(RefusalReason.CONFLICTING_SCOPE,
                              f"the references are held by more than one package: {', '.join(sorted(holders))}",
                              tuple(sorted(holders)))
            found = holders
        key = next(iter(found))
        trace += [f"reference {r} -> {key} (package decision list)" for r in request.refs]

    key = next(iter(found))
    if key not in packages:
        return refuse(RefusalReason.MISSING_PACKAGE, f"no knowledge package for context {key!r}")
    return key, tuple(trace)


def build_briefing(request: ScopeRequest, context: str, resolution: tuple[str, ...], package: Package) -> Briefing:
    return Briefing(request=request, context=context, resolution=resolution,
                    requested_refs=tuple(request.refs), package=package)
