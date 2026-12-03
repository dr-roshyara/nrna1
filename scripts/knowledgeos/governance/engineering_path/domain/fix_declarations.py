"""K-2 fix-effect check (EKS-122): fix definitions, witness definitions, carrier policy.

CLAIM BOUNDARY (do not weaken):
- A declaration is REJECTED with every problem listed; it is never repaired.
- A witness is immutable once qualified: a replacement is a new version that names the
  version it replaces, a reason and the accepted record behind it, with its own
  qualification evidence (fails before, passes after).
- The carrier policy is the Principal's; this module only checks its shape.
Pure: the adapter loads YAML and passes plain data.
"""
from __future__ import annotations

import re
from dataclasses import dataclass
from typing import Any, Mapping, Optional

from .fix_effect import CarrierPolicy, Component, DependencyRole, WitnessOutcome


class DeclarationError(ValueError):
    def __init__(self, problems):
        self.problems = tuple(problems)
        super().__init__("invalid declaration:\n- " + "\n- ".join(self.problems))


@dataclass(frozen=True)
class QualificationStep:
    commit: str
    outcome: WitnessOutcome
    evidence_sha256: str


@dataclass(frozen=True)
class Supersession:
    version: int
    reason: str
    decision_ref: str


@dataclass(frozen=True)
class WitnessDefinition:
    id: str
    version: int
    fix_id: str
    kind: str                      # "behavioural" | "static"
    commit: str                    # the commit the witness source is pinned to
    file: str
    sha256: Optional[str]          # behavioural: content hash of `file` at `commit`
    tests: tuple                   # behavioural: explicit pytest node ids
    text: Optional[str]            # static: the exact text that must be present
    before: QualificationStep
    after: QualificationStep
    supersedes: Optional[Supersession]


@dataclass(frozen=True)
class FixDefinition:
    id: str
    record: str
    acceptance_commit: str
    parent_commit: str
    components: tuple              # of Component
    accepted_content: Mapping[str, frozenset]
    witnesses: tuple               # of WitnessDefinition, every version

    def active_witnesses(self) -> tuple:
        latest: dict = {}
        for w in self.witnesses:
            if w.id not in latest or w.version > latest[w.id].version:
                latest[w.id] = w
        return tuple(latest[k] for k in sorted(latest))


@dataclass(frozen=True)
class Declarations:
    fixes: tuple                   # of FixDefinition

    def fix(self, fix_id: str) -> FixDefinition:
        return next(f for f in self.fixes if f.id == fix_id)


# \A … \Z: the WHOLE string must match; `$` would also accept a trailing newline (review F6).
_HEX40 = re.compile(r"\A[0-9a-f]{40}\Z")
_HEX64 = re.compile(r"\A[0-9a-f]{64}\Z")
_FIX_ID = re.compile(r"\A[A-Z][A-Z0-9]*-[0-9]+\Z")
_WITNESS_ID = re.compile(r"\AW-[A-Za-z0-9-]+\Z")
UUID_PATTERN = re.compile(r"\A[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}\Z")  # lowercase

# The only keys each level may carry; anything else is rejected, never ignored (review F2).
_KEYS_TOP = {"version", "fixes"}
_KEYS_FIX = {"id", "record", "acceptance_commit", "parent_commit", "components", "accepted_content", "witnesses"}
_KEYS_COMPONENT = {"path", "role"}
_KEYS_WITNESS = {"id", "version", "kind", "commit", "file", "sha256", "tests", "text", "qualification", "supersedes"}
_KEYS_QUALIFICATION = {"before", "after"}
_KEYS_STEP = {"commit", "outcome", "evidence_sha256"}
_KEYS_SUPERSEDES = {"version", "reason", "decision_ref"}
_KEYS_POLICY = {"version", "approved_by", "approved_on", "checkouts", "fixes"}
_KEYS_POLICY_CHECKOUT = {"instance_uuid", "class"}
_KEYS_POLICY_FIX = {"required", "excluded"}
_BEFORE_OK = (WitnessOutcome.FAIL, WitnessOutcome.ABSENT_REQUIRED, WitnessOutcome.BROKEN_REQUIRED)
_REQUIRED = (DependencyRole.REQUIRED_OWNED, DependencyRole.REQUIRED_DEPENDENCY)
_KINDS = ("behavioural", "static")


def _relative(path: Any) -> bool:
    return (isinstance(path, str) and path != "" and not path.startswith("/") and "\\" not in path
            and ".." not in path.split("/"))


def _text(value: Any) -> bool:
    return isinstance(value, str) and value.strip() != ""


def _int(value: Any) -> bool:
    return isinstance(value, int) and not isinstance(value, bool)


def _unknown_keys(mapping: Mapping, allowed: set, where: str, problems: list) -> None:
    for key in sorted(set(mapping) - allowed, key=str):
        problems.append(f"{where}: unknown key {key!r}")


def parse_fix_declarations(raw: Any) -> Declarations:
    if not isinstance(raw, Mapping):
        raise DeclarationError(["the declaration must be a mapping"])
    problems: list = []
    _unknown_keys(raw, _KEYS_TOP, "top level", problems)
    if not (_int(raw.get("version")) and raw.get("version") == 1):  # True and 1.0 equal 1 in Python
        problems.append("version must be 1")
    fixes_raw = raw.get("fixes")
    if not isinstance(fixes_raw, list) or not fixes_raw:
        problems.append("no fixes declared")
        fixes_raw = []
    fixes, seen = [], set()
    for i, f in enumerate(fixes_raw):
        fix = _fix(f, f"fixes[{i}]", problems)
        if fix is None:
            continue
        if fix.id in seen:
            problems.append(f"duplicate fix id {fix.id}")
        seen.add(fix.id)
        fixes.append(fix)
    if problems:
        raise DeclarationError(problems)
    return Declarations(fixes=tuple(fixes))


def _fix(f: Any, where: str, problems: list) -> Optional[FixDefinition]:
    start = len(problems)
    if not isinstance(f, Mapping):
        problems.append(f"{where} must be a mapping")
        return None
    _unknown_keys(f, _KEYS_FIX, where, problems)
    fid = f.get("id")
    if not (isinstance(fid, str) and _FIX_ID.match(fid)):
        problems.append(f"{where}.id {fid!r} must look like EKS-113")
    if not (_relative(f.get("record")) and str(f.get("record")).endswith(".md")):
        problems.append(f"{where}.record must be a relative .md path")
    acc, parent = f.get("acceptance_commit"), f.get("parent_commit")
    for name, value in (("acceptance_commit", acc), ("parent_commit", parent)):
        if not (isinstance(value, str) and _HEX40.match(value)):
            problems.append(f"{where}.{name} must be a full 40-hex commit id")
    if acc == parent:
        problems.append(f"{where}.parent_commit must differ from acceptance_commit")

    components, paths = [], set()
    comps_raw = f.get("components")
    if not isinstance(comps_raw, list) or not comps_raw:
        problems.append(f"{where}.components must list the fix's components")
        comps_raw = []
    for j, c in enumerate(comps_raw):
        cw = f"{where}.components[{j}]"
        if not isinstance(c, Mapping):
            problems.append(f"{cw} must be a mapping")
            continue
        _unknown_keys(c, _KEYS_COMPONENT, cw, problems)
        try:
            role = DependencyRole(c.get("role"))
        except ValueError:
            problems.append(f"{cw}.role {c.get('role')!r} is unknown")
            continue
        path = c.get("path")
        if not (_text(path) if role is DependencyRole.ENVIRONMENT else _relative(path)):
            problems.append(f"{cw}.path {path!r} must be a relative repository path")
            continue
        if path in paths:
            problems.append(f"{cw}: duplicate component path {path}")
            continue
        paths.add(path)
        components.append(Component(path, role))
    if comps_raw and not any(c.role is DependencyRole.REQUIRED_OWNED for c in components):
        problems.append(f"{where} declares no REQUIRED_OWNED component")

    required_paths = {c.path for c in components if c.role in _REQUIRED}
    accepted: dict = {}
    ac_raw = f.get("accepted_content")
    if not isinstance(ac_raw, Mapping):
        problems.append(f"{where}.accepted_content must map each required component to its accepted blob ids")
        ac_raw = {}
    for path in sorted(required_paths - set(ac_raw)):
        problems.append(f"{where}.accepted_content lacks the required component {path}")
    for path, blobs in ac_raw.items():
        if path not in required_paths:
            problems.append(f"{where}.accepted_content names {path}, which is not a required component")
        elif not (isinstance(blobs, list) and blobs and all(isinstance(b, str) and _HEX40.match(b) for b in blobs)):
            problems.append(f"{where}.accepted_content[{path}]: blob ids must be full 40-hex")
        else:
            accepted[path] = frozenset(blobs)

    witnesses = []
    w_raw = f.get("witnesses")
    if not isinstance(w_raw, list) or not w_raw:
        problems.append(f"{where}: no witnesses declared")
        w_raw = []
    for k, w in enumerate(w_raw):
        parsed = _witness(w, f"{where}.witnesses[{k}]", fid, acc, parent, problems)
        if parsed is not None:
            witnesses.append(parsed)
    _check_versions(witnesses, where, problems)

    if len(problems) > start:
        return None
    return FixDefinition(id=fid, record=f["record"], acceptance_commit=acc, parent_commit=parent,
                         components=tuple(components), accepted_content=accepted,
                         witnesses=tuple(sorted(witnesses, key=lambda w: (w.id, w.version))))


def _step(raw: Any, where: str, problems: list) -> Optional[QualificationStep]:
    if not isinstance(raw, Mapping):
        problems.append(f"{where} is missing")
        return None
    _unknown_keys(raw, _KEYS_STEP, where, problems)
    ok = True
    if not (isinstance(raw.get("commit"), str) and _HEX40.match(raw["commit"])):
        problems.append(f"{where}.commit must be a full 40-hex commit id")
        ok = False
    try:
        outcome = WitnessOutcome(raw.get("outcome"))
    except ValueError:
        problems.append(f"{where}.outcome {raw.get('outcome')!r} is unknown")
        ok = False
    if not (isinstance(raw.get("evidence_sha256"), str) and _HEX64.match(raw["evidence_sha256"])):
        problems.append(f"{where}.evidence_sha256 must be 64-hex evidence")
        ok = False
    return QualificationStep(raw["commit"], outcome, raw["evidence_sha256"]) if ok else None


def _witness(w: Any, where: str, fix_id: Any, acc: Any, parent: Any,
             problems: list) -> Optional[WitnessDefinition]:
    start = len(problems)
    if not isinstance(w, Mapping):
        problems.append(f"{where} must be a mapping")
        return None
    _unknown_keys(w, _KEYS_WITNESS, where, problems)
    wid, version, kind = w.get("id"), w.get("version"), w.get("kind")
    if not (isinstance(wid, str) and _WITNESS_ID.match(wid)):
        problems.append(f"{where}.id {wid!r} must look like W-1")
    if not (_int(version) and version >= 1):
        problems.append(f"{where}.version must be an integer from 1")
        version = 0
    if kind not in _KINDS:
        problems.append(f"{where}.kind must be behavioural or static")
    commit, file = w.get("commit"), w.get("file")
    if not (isinstance(commit, str) and _HEX40.match(commit)):
        problems.append(f"{where}.commit must be a full 40-hex commit id")
    elif version == 1 and commit != acc:
        problems.append(f"{where}.commit must be the fix's acceptance commit (version 1)")
    if not _relative(file):
        problems.append(f"{where}.file must be a relative repository path")

    tests: tuple = ()
    sha, text = w.get("sha256"), w.get("text")
    if kind == "behavioural":
        if not (isinstance(sha, str) and _HEX64.match(sha)):
            problems.append(f"{where}.sha256 must be the 64-hex content hash of the file at its commit")
        raw_tests = w.get("tests")
        if not isinstance(raw_tests, list) or not raw_tests:
            problems.append(f"{where}.tests must list explicit node ids")
        else:
            for t in raw_tests:
                prefix = f"{file}::"
                if not (isinstance(t, str) and t.startswith(prefix) and len(t) > len(prefix)
                        and not any(ch in t for ch in "*? ")):
                    problems.append(f"{where}.tests: {t!r} is not an explicit node id of {file}")
            tests = tuple(raw_tests)
        if text is not None:
            problems.append(f"{where}: a behavioural witness takes no text")
    elif kind == "static":
        if not _text(text):
            problems.append(f"{where}.text must be the exact non-empty text")
        if "tests" in w or "sha256" in w:
            problems.append(f"{where}: a static witness takes no tests or sha256")
        sha = None

    q = w.get("qualification")
    before = after = None
    if not isinstance(q, Mapping):
        problems.append(f"{where}.qualification is missing")
    else:
        _unknown_keys(q, _KEYS_QUALIFICATION, f"{where}.qualification", problems)
        before = _step(q.get("before"), f"{where}.qualification.before", problems)
        after = _step(q.get("after"), f"{where}.qualification.after", problems)
        if before is not None and before.outcome not in _BEFORE_OK:
            problems.append(f"{where}.qualification.before.outcome must show the fix missing "
                            "(FAIL, ABSENT_REQUIRED or BROKEN_REQUIRED)")
        if after is not None and after.outcome is not WitnessOutcome.PASS:
            problems.append(f"{where}.qualification.after.outcome must be PASS")
        if after is not None and after.commit != commit:
            problems.append(f"{where}.qualification.after.commit must be the witness commit")
        if before is not None and after is not None and before.commit == after.commit:
            problems.append(f"{where}.qualification.before.commit must differ from after.commit")
        if before is not None and version == 1 and before.commit != parent:
            problems.append(f"{where}.qualification.before.commit must be the fix's parent commit (version 1)")

    supersedes = None
    s = w.get("supersedes")
    if s is not None:
        if not (isinstance(s, Mapping) and _int(s.get("version"))):
            problems.append(f"{where}.supersedes must name a version, a reason and a decision_ref")
        else:
            _unknown_keys(s, _KEYS_SUPERSEDES, f"{where}.supersedes", problems)
            supersedes = Supersession(s["version"], s.get("reason") or "", s.get("decision_ref") or "")

    if len(problems) > start:
        return None
    return WitnessDefinition(id=wid, version=version, fix_id=fix_id, kind=kind, commit=commit, file=file,
                             sha256=sha, tests=tests, text=text if kind == "static" else None,
                             before=before, after=after, supersedes=supersedes)


def _check_versions(witnesses: list, where: str, problems: list) -> None:
    by_id: dict = {}
    for w in witnesses:
        by_id.setdefault(w.id, []).append(w)
    for wid, ws in sorted(by_id.items()):
        versions = [w.version for w in ws]
        for v in sorted(set(versions)):
            if versions.count(v) > 1:
                problems.append(f"{where}: duplicate witness {wid} version {v}")
        if sorted(set(versions)) != list(range(1, max(versions) + 1)):
            problems.append(f"{where}: witness {wid} versions {sorted(set(versions))} are not contiguous from 1")
        for w in ws:
            s = w.supersedes
            if w.version == 1:
                if s is not None:
                    problems.append(f"{where}: witness {wid} version 1 must not supersede anything")
                continue
            if s is None or s.version != w.version - 1:
                problems.append(f"{where}: witness {wid} version {w.version} must supersede version {w.version - 1}")
                continue
            if not _text(s.reason):
                problems.append(f"{where}: witness {wid} version {w.version} supersedes.reason is empty")
            if not _text(s.decision_ref):
                problems.append(f"{where}: witness {wid} version {w.version} supersedes.decision_ref is empty")


def parse_carrier_policy(raw: Any) -> CarrierPolicy:
    if not isinstance(raw, Mapping):
        raise DeclarationError(["the carrier policy must be a mapping"])
    problems: list = []
    _unknown_keys(raw, _KEYS_POLICY, "top level", problems)
    if not (_int(raw.get("version")) and raw.get("version") == 1):  # True and 1.0 equal 1 in Python
        problems.append("version must be 1")
    if not _text(raw.get("approved_by")):
        problems.append("approved_by must name the approver")
    if not _text(raw.get("approved_on")):
        problems.append("approved_on must give the approval date")

    checkouts: dict = {}
    c_raw = raw.get("checkouts")
    if not isinstance(c_raw, Mapping) or not c_raw:
        problems.append("checkouts must declare at least one checkout")
        c_raw = {}
    by_uuid: dict = {}
    for cid, entry in c_raw.items():
        if not _text(cid) or not isinstance(entry, Mapping):
            problems.append(f"checkouts.{cid!r} must map an id to its instance_uuid and class")
            continue
        _unknown_keys(entry, _KEYS_POLICY_CHECKOUT, f"checkouts.{cid}", problems)
        uuid = entry.get("instance_uuid")
        if not (isinstance(uuid, str) and UUID_PATTERN.match(uuid)):
            problems.append(f"checkouts.{cid}.instance_uuid must be a lowercase UUID")
            continue
        if not _text(entry.get("class")):
            problems.append(f"checkouts.{cid}.class must be named")
        by_uuid.setdefault(uuid, []).append(cid)
        checkouts[cid] = uuid
    for uuid, ids in sorted(by_uuid.items()):
        if len(ids) > 1:
            problems.append(f"duplicate instance_uuid {uuid} ({', '.join(sorted(ids))})")

    required: dict = {}
    excluded: dict = {}
    f_raw = raw.get("fixes")
    if not isinstance(f_raw, Mapping):
        problems.append("fixes must map each fix to its required and excluded checkouts")
        f_raw = {}
    for fid, entry in f_raw.items():
        if not (isinstance(fid, str) and _FIX_ID.match(fid)) or not isinstance(entry, Mapping):
            problems.append(f"fixes.{fid!r} must look like EKS-113 and map to required/excluded lists")
            continue
        _unknown_keys(entry, _KEYS_POLICY_FIX, f"fixes.{fid}", problems)
        sets = {}
        for key in ("required", "excluded"):
            ids = entry.get(key, [])
            if not (isinstance(ids, list) and all(isinstance(i, str) for i in ids)):
                problems.append(f"fixes.{fid}.{key} must be a list of checkout ids")
                ids = []
            for cid in ids:
                if cid not in c_raw:
                    problems.append(f"fixes.{fid}.{key} names undeclared checkout {cid}")
            sets[key] = frozenset(ids)
        if not (sets["required"] or sets["excluded"]):
            problems.append(f"fixes.{fid} must name at least one required or excluded checkout")
        for cid in sorted(sets["required"] & sets["excluded"]):
            problems.append(f"fixes.{fid}: {cid} is both required and excluded")
        required[fid], excluded[fid] = sets["required"], sets["excluded"]

    if problems:
        raise DeclarationError(problems)
    return CarrierPolicy(checkouts=checkouts, required=required, excluded=excluded)
