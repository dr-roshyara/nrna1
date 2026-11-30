"""Engineering Briefing core (EKS-82, S3.1; corrected by EKS-88): the domain model.

WHAT IT DOES
    Turns a scope request (bounded-context keys, repository paths, decision
    references) into a briefing drawn from ONE product knowledge package, or
    into a refusal. Deterministic: no NLP, no search, no inference from prose
    (DEC-1 §7.2). The task text is carried and returned, never interpreted.

CLAIM BOUNDARY (do not weaken)
    - A briefing carries the package's content UNCHANGED: every package field
      and every item field the package holds (EKS-88, RV-1). Extract clauses
      are the only normalisation ({label, text}). It never decides authority:
      each item's authority is "as the source states it", and being marked
      critical is NOT authority (S2 contract §2.4, §2.5).
    - Conflicts are surfaced, never resolved (S2 contract §2.4; K-1 stays
      unresolved, S3 decision D-S3-2).
    - Absent from the extract does not mean inapplicable.
    - A briefing is not evidence that knowledge was read, understood or applied.
    - The output is a copy: changing it never changes the package (RV-2).

FAIL CLOSED
    A malformed request, nothing supplied, an unknown context, an invalid or
    unresolved path, inputs that disagree, an unresolved or ambiguous
    reference, a missing or malformed package, or an unreadable source: each
    gives a Refusal with a reason. Resolution refusals name their candidates
    with a one-line scope (DEC-1 §7.3): the full catalogue where a context must
    be chosen, otherwise the relevant subset. Application-level refusals
    (SOURCE_UNAVAILABLE, MALFORMED_PACKAGE) carry no catalogue (EKS-90, EF-6).
    Never a partial briefing presented as complete, never a silently wider
    scope, never a permissively normalised path.

Pure domain: stdlib value types only. Reading files is an adapter's job.
"""
from __future__ import annotations

from dataclasses import dataclass, field
from enum import Enum
from typing import Any, Mapping, Protocol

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
    Raised by adapters (and by schema parsing); turned into a SOURCE_UNAVAILABLE refusal."""


class MalformedPackage(ValueError):
    """A package does not satisfy the contract's required shape."""


class RefusalReason(Enum):
    INVALID_REQUEST = "INVALID_REQUEST"
    NOTHING_SUPPLIED = "NOTHING_SUPPLIED"
    UNKNOWN_CONTEXT = "UNKNOWN_CONTEXT"
    INVALID_PATH = "INVALID_PATH"
    UNRESOLVED_PATH = "UNRESOLVED_PATH"
    CONFLICTING_SCOPE = "CONFLICTING_SCOPE"
    UNRESOLVED_REFERENCE = "UNRESOLVED_REFERENCE"
    MISSING_PACKAGE = "MISSING_PACKAGE"
    MALFORMED_PACKAGE = "MALFORMED_PACKAGE"
    SOURCE_UNAVAILABLE = "SOURCE_UNAVAILABLE"
    EXTRACT_NOT_VERBATIM = "EXTRACT_NOT_VERBATIM"   # EKS-110


class VerificationUnavailable(Exception):
    """EKS-110: the verbatim check itself could not run (e.g. git is not runnable).
    A boundary error, never a refusal and never a skipped check: the caller fails closed."""


def _copy(value: Any) -> Any:
    """A structural copy of YAML-shaped data (mappings, sequences, scalars), so
    nothing the briefing returns aliases the package or the loader's data."""
    if isinstance(value, Mapping):
        return {k: _copy(v) for k, v in value.items()}
    if isinstance(value, (list, tuple)):
        return [_copy(v) for v in value]
    return value


def _echo(value: Any) -> Any:
    """Echo request input safely (EKS-89, NF-1): JSON-serialisable, deterministic and
    never aliasing the caller's objects. Valid input (text, lists of text) echoes as
    itself; anything else is DESCRIBED, never converted into a valid request."""
    if isinstance(value, float) and (value != value or value in (float("inf"), float("-inf"))):
        # NaN and infinities are not strict JSON (EKS-90, EF-2): describe them
        return {"type": "float", "value": "nan" if value != value else ("inf" if value > 0 else "-inf")}
    if value is None or isinstance(value, (str, int, float, bool)):
        return value
    if isinstance(value, (list, tuple)):
        return [_echo(v) for v in value]
    if isinstance(value, (set, frozenset)):
        return {"type": type(value).__name__, "items": sorted((_echo(v) for v in value), key=repr)}
    if isinstance(value, Mapping):
        return {"type": type(value).__name__, "items": {str(k): _echo(v) for k, v in value.items()}}
    return {"type": type(value).__name__}  # no repr(): it may carry a memory address


@dataclass(frozen=True)
class ScopeRequest:
    task_text: str = ""
    contexts: tuple[str, ...] = ()
    paths: tuple[str, ...] = ()
    refs: tuple[str, ...] = ()

    def problems(self) -> list[str]:
        """What makes this request malformed (empty when it is well-formed)."""
        found = []
        if not isinstance(self.task_text, str):
            found.append("task_text must be text")
        for name in ("contexts", "paths", "refs"):
            value = getattr(self, name)
            if not isinstance(value, (tuple, list)):
                found.append(f"{name} must be a list of text, not {type(value).__name__}")
            elif not all(isinstance(v, str) for v in value):
                found.append(f"{name} must contain text only")
        return found

    def to_dict(self) -> dict[str, Any]:
        return {"task_text": _echo(self.task_text), "contexts": _echo(self.contexts),
                "paths": _echo(self.paths), "refs": _echo(self.refs)}


@dataclass(frozen=True)
class ContextEntry:
    code_path: str | None
    scope: str


ContextMap = Mapping[str, ContextEntry]


@dataclass(frozen=True)
class Refusal:
    reason: RefusalReason
    message: str
    candidates: tuple[str, ...]
    request: ScopeRequest
    scopes: tuple[str, ...] = ()   # one-line scope per candidate, same order (DEC-1 §7.3)

    def to_dict(self) -> dict[str, Any]:
        return {"refused": True, "reason": self.reason.value, "message": self.message,
                "candidates": [{"context": c, "scope": self.scopes[n] if n < len(self.scopes) else None}
                               for n, c in enumerate(self.candidates)],
                "request": self.request.to_dict()}


@dataclass(frozen=True)
class Provenance:
    file: str
    line: int
    commit: str
    capacity_date: str | None = None


@dataclass(frozen=True)
class Clause:
    text: str
    label: str | None = None
    provenance: Provenance | None = None   # EKS-110: its own source; None = the item's provenance


def _clause_dict(c: Clause) -> dict[str, Any]:
    out: dict[str, Any] = {"label": c.label, "text": c.text}
    if c.provenance is not None:   # EKS-110: only where the clause has its own source
        out["provenance"] = {"file": c.provenance.file, "line": c.provenance.line, "commit": c.provenance.commit}
    return out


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
    fields: Mapping[str, Any] = field(default_factory=dict, compare=False)  # every source field except extract

    def to_dict(self) -> dict[str, Any]:
        out = _copy(self.fields)
        out["extract"] = [_clause_dict(c) for c in self.extract]
        return out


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
    fields: Mapping[str, Any] = field(default_factory=dict, compare=False)  # every top-level field except decisions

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
            "package": _copy(p.fields),   # the whole package record except its decision list
            "critical": [i.to_dict() for i in self.critical_items],
            "by_reference": [i.to_dict() for i in self.by_reference_items],
            "conflicts": _copy(p.conflicts),
            "gaps": _copy(p.gaps),
            "criticality_depends_on": _copy(p.criticality_depends_on),
            "external_dependencies": _copy(p.external_dependencies),
            "residuals_note": p.residuals_note,
        }


# --- paths ------------------------------------------------------------------------

def _valid_relative_path(path: Any) -> bool:
    """Repository-relative and already normal: no leading '/', no backslash, and
    no empty, '.' or '..' segment (a single trailing '/' is allowed). Unsupported
    forms are refused, never normalised (EKS-88, RV-11)."""
    if not isinstance(path, str) or not path or path.startswith("/") or "\\" in path:
        return False
    segments = path.split("/")
    if segments[-1] == "" and len(segments) > 1:
        segments = segments[:-1]
    return all(s not in ("", ".", "..") for s in segments)


# --- parsing (raw mappings from adapters -> value types) -----------------------------

def parse_context_map(raw: Any) -> dict[str, ContextEntry]:
    """`contexts: {key: {code_path: str | null, description: str}}` (the bounded-context schema)."""
    contexts = raw.get("contexts") if isinstance(raw, Mapping) else None
    if not isinstance(contexts, Mapping) or not contexts:
        raise SourceError("context schema has no 'contexts' mapping")
    result: dict[str, ContextEntry] = {}
    for key, spec in contexts.items():
        spec = spec if isinstance(spec, Mapping) else {}
        code_path = spec.get("code_path")
        if code_path is not None:
            if not _valid_relative_path(code_path):
                raise SourceError(f"context {key!r} has an invalid code_path {code_path!r} "
                                  "(must be repository-relative and normal)")
            code_path = code_path.rstrip("/")
        scope = spec.get("description") or spec.get("label") or ""
        result[str(key)] = ContextEntry(code_path, str(scope).strip())
    return result


def _text(raw: Mapping, key: str, where: str) -> str:
    value = raw.get(key)
    if not isinstance(value, str) or not value.strip():
        raise MalformedPackage(f"{where}: '{key}' is missing, empty or not text")
    return value


def _parse_provenance(prov: Any, where: str, what: str) -> Provenance:
    line = prov.get("line") if isinstance(prov, Mapping) else None
    if not isinstance(line, int) or isinstance(line, bool) or line < 1:  # bool is an int (RV-9); lines start at 1 (NF-7)
        raise MalformedPackage(f"{where}: {what} needs file, a line number of 1 or more, and commit")
    return Provenance(_text(prov, "file", where), line, _text(prov, "commit", where), prov.get("capacity_date"))


def _parse_item(raw: Any, index: int) -> Item:
    if not isinstance(raw, Mapping):
        raise MalformedPackage(f"decision #{index} is not a mapping")
    did = _text(raw, "id", f"decision #{index}")
    where = f"decision {did}"
    critical = raw.get("critical")
    if not isinstance(critical, bool):
        raise MalformedPackage(f"{where}: 'critical' must be true or false")
    provenance = _parse_provenance(raw.get("provenance"), where, "provenance")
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
            source = c.get("source")   # EKS-110: optional; validated exactly like item provenance
            own = None if source is None else _parse_provenance(source, where, "a clause source")
            clauses.append(Clause(_text(c, "text", where), label, own))
        extract, basis = tuple(clauses), _text(raw, "criticality_justification", where)
    else:
        if extract_raw not in (None, []):
            raise MalformedPackage(f"{where}: an item delivered by reference carries no extract")
        extract, basis = (), _text(raw, "exclusion_basis", where)
    return Item(
        id=did, critical=critical, kind=_text(raw, "kind", where), applicability=raw.get("applicability"),
        authority=_text(raw, "authority", where), status_basis=_text(raw, "status_basis", where),
        superseded_by=_text(raw, "superseded_by", where), source=_text(raw, "source", where),
        provenance=provenance, extract=extract, basis=basis, selection_basis=raw.get("selection_basis"),
        fields={k: _copy(v) for k, v in raw.items() if k != "extract"})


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
    return Package(
        package=_text(raw, "package", "package"), knowledge_id=_text(raw, "knowledge_id", "package"),
        status=_text(raw, "status", "package"), context=_text(scope, "context", "package scope"),
        # text only: an unquoted all-digit or octal-looking hash would arrive as a number (RV-9)
        reviewed_at_commit=_text(raw, "reviewed_at_commit", "package"),
        consumer_contract=raw.get("consumer_contract"), items=items,
        conflicts=_copy(raw.get("conflicts") or []), gaps=_copy(raw.get("gaps") or []),
        criticality_depends_on=_copy(raw.get("criticality_depends_on")),
        external_dependencies=_copy(raw.get("external_dependencies")),
        residuals_note=raw.get("residuals_note"), test_refs=_copy(raw.get("test_refs") or []),
        fields={k: _copy(v) for k, v in raw.items() if k != "decisions"})


# --- verbatim check (EKS-110) --------------------------------------------------------

VERBATIM_NORMALISATION = "Markdown bold markers (**) are removed from the source line; nothing else"


class SourceLines(Protocol):
    """Port: the text of one line of `file` at `commit` (1-based), or None when the
    file, the line or the commit does not exist. Raises VerificationUnavailable when
    it cannot look at all."""

    def __call__(self, file: str, commit: str, line: int) -> str | None: ...


class ExtractStatus(Enum):
    VERBATIM = "VERBATIM"
    MISMATCH = "MISMATCH"
    SOURCE_UNAVAILABLE = "SOURCE_UNAVAILABLE"


@dataclass(frozen=True)
class ClauseCheck:
    item_id: str
    index: int            # 1-based position in the item's extract
    provenance: Provenance
    status: ExtractStatus


def clause_provenance(item: Item, clause: Clause) -> Provenance:
    """Where a clause is quoted from: its own source, else its item's provenance."""
    return clause.provenance if clause.provenance is not None else item.provenance


def check_clause(text: str, source_line: str | None) -> ExtractStatus:
    """Exact substring match after the documented normalisation only. Never fuzzy:
    case, whitespace and punctuation are compared as they are."""
    if source_line is None:
        return ExtractStatus.SOURCE_UNAVAILABLE
    return ExtractStatus.VERBATIM if text in source_line.replace("**", "") else ExtractStatus.MISMATCH


# --- scope resolution --------------------------------------------------------------

def _context_of(path: str, context_map: ContextMap) -> str | None:
    """The context whose code_path is the longest whole-segment prefix of path."""
    best: tuple[int, str] | None = None
    for key, entry in context_map.items():
        cp = entry.code_path
        if cp and (path.rstrip("/") == cp or path.startswith(cp + "/")):
            if best is None or len(cp) > best[0]:
                best = (len(cp), key)
    return best[1] if best else None


def _refs_message(nowhere: list[str], elsewhere: Mapping[str, tuple[str, ...]], key: str | None) -> str:
    """One accurate sentence per reference state (EKS-89, NF-2)."""
    parts = []
    if nowhere:
        parts.append(f"reference(s) {', '.join(nowhere)} held by no package")
    for ref, holders in elsewhere.items():
        where = f"held by {', '.join(holders)}"
        parts.append(f"{ref} {where}, not by {key!r}" if key else f"{ref} {where}")
    return "; ".join(parts)


def resolve_scope(request: ScopeRequest, context_map: ContextMap,
                  packages: Mapping[str, Package]) -> tuple[str, tuple[str, ...]] | Refusal:
    """Exactly one context, with a trace of how each input resolved, or a Refusal."""
    catalogue = tuple(sorted(context_map))

    def refuse(reason: RefusalReason, message: str, candidates: tuple[str, ...] = catalogue) -> Refusal:
        cands = tuple(candidates)
        scopes = tuple(context_map[c].scope if c in context_map else "" for c in cands)
        return Refusal(reason, message, cands, request, scopes)

    problems = request.problems()
    if problems:
        return refuse(RefusalReason.INVALID_REQUEST, "malformed request: " + "; ".join(problems))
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
        if not _valid_relative_path(path):
            return refuse(RefusalReason.INVALID_PATH,
                          f"path {path!r} is not a normal repository-relative path "
                          "(no leading '/', './', '..', empty segment or backslash)")
        key = _context_of(path, context_map)
        if key is None:
            return refuse(RefusalReason.UNRESOLVED_PATH, f"path {path!r} lies under no context's code_path")
        found.add(key)
        trace.append(f"{path} -> {key} (code_path {context_map[key].code_path})")
    if len(found) > 1:
        return refuse(RefusalReason.CONFLICTING_SCOPE,
                      f"the inputs resolve to more than one context: {', '.join(sorted(found))}; "
                      "one context per briefing", tuple(sorted(found)))

    if request.refs:
        # Where each reference is held (deterministic: refs in input order, holders sorted).
        held = {ref: tuple(sorted(k for k, p in packages.items() if p.holds(ref))) for ref in request.refs}
        nowhere = [r for r in dict.fromkeys(request.refs) if not held[r]]
        # Precedence (EKS-89, NF-2; the same in both branches): a reference held by NO package
        # wins, because no choice of context can resolve it (DEC-1 §7.3). The message names
        # every reference with its true state, never conflating "elsewhere" with "nowhere".
        if found:
            key = next(iter(found))
            package = packages.get(key)
            if package is None:
                return refuse(RefusalReason.MISSING_PACKAGE, f"no knowledge package for context {key!r}", (key,))
            elsewhere = {r: held[r] for r in dict.fromkeys(request.refs) if held[r] and not package.holds(r)}
            elsewhere_holders = {k for hs in elsewhere.values() for k in hs}
            if nowhere:
                return refuse(RefusalReason.UNRESOLVED_REFERENCE,
                              _refs_message(nowhere, elsewhere, key), tuple(sorted(elsewhere_holders | {key})))
            if elsewhere:  # DEC-1 §7.3: inputs that disagree are unresolved scope; name both sides
                return refuse(RefusalReason.CONFLICTING_SCOPE, _refs_message([], elsewhere, key),
                              tuple(sorted(elsewhere_holders | {key})))
        else:
            if nowhere:
                resolvable = {r: held[r] for r in dict.fromkeys(request.refs) if held[r]}
                return refuse(RefusalReason.UNRESOLVED_REFERENCE, _refs_message(nowhere, resolvable, None),
                              tuple(sorted(packages)))
            holders: set[str] = set()
            for ref in request.refs:
                holders |= set(held[ref])
            if len(holders) > 1:
                return refuse(RefusalReason.CONFLICTING_SCOPE,
                              f"the references are held by more than one package: {', '.join(sorted(holders))}",
                              tuple(sorted(holders)))
            found = holders
        key = next(iter(found))
        trace += [f"reference {r} -> {key} (package decision list)" for r in request.refs]

    key = next(iter(found))
    if key not in packages:
        return refuse(RefusalReason.MISSING_PACKAGE, f"no knowledge package for context {key!r}", (key,))
    return key, tuple(trace)


def build_briefing(request: ScopeRequest, context: str, resolution: tuple[str, ...], package: Package) -> Briefing:
    return Briefing(request=request, context=context, resolution=resolution,
                    requested_refs=tuple(request.refs), package=package)
