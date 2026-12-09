"""What produced a briefing: five identities, two claims, package drift (EKS-118 G-3 slice 2).

Governing: EKS-ADR-G3-01 §4.3 items 4-6, §4.7.1, §4.10 (docs/eks/evaluation/
20261209-0023-eks-118-g3-adr-eks-adr-g3-01-accepted.md); acceptance conditions in the G-3
decision record §10.2: (b) the executed entry point is part of the tool identity; (d)
NOT_REPRODUCIBLE whenever a required identity is incomplete.

IDENTITIES (kept apart)
  1 source snapshot   resolution commit, head state, history fingerprint (METADATA, not a
                      repository identity), shallow, grafts, replacement disabled, and each
                      cited source's blob id at the resolution commit
  2 tool              the entry point (the `__main__` file) and every module of the tool's own
                      top-level package (`knowledgeos`, test modules excluded) that is LOADED in
                      this run (read from sys.modules, not from import statements): path, blob id
                      at the resolution commit, state (clean | modified | untracked | outside the
                      repository). Repository code outside that package is not covered.
                      The G-3 selection rules are NOT implemented: no rule id is claimed
  3 dependency        third-party TOP-LEVEL modules named in absolute import statements of the
                      tool files above AND loaded in this run: distribution, version, content
                      hash (an unreadable file is a reported gap, never fatal). Transitive imports of
                      those dependencies, dynamic imports, and an ambiguous module-to-distribution
                      mapping (the first distribution is taken) are NOT resolved; a missing
                      distribution or version is shown as null but not yet listed as incomplete.
                      Complete only against a DECLARED identity, of which none exists
  4 runtime           interpreter implementation, version, build, compiler, platform, Git version;
                      the standard-library location class (ADR) is "not recorded": no vocabulary
                      is defined, so the runtime identity is never complete today
  5 configuration     the arguments (repository paths relative, outside paths pseudonymous, task
                      text only as SHA-256), the environment that can affect the run, stdout
                      encoding, and the PKS package contract version and scope-rule identity:
                      MISSING, because PKS has declared no field for them (none is invented here)

CLAIMS. `source_snapshot_reproducible` iff identity 1 is complete. `execution` is REPRODUCIBLE
iff all five are complete, else NOT_REPRODUCIBLE (the default), with every incomplete item listed
and the use stated: diagnostic only, never validation evidence.

DRIFT. Per supplied package: the blob at the resolution commit against the blob at its
`reviewed_at_commit`: `none` | `drifted` | `not comparable: <reason>`. Reported, never reconciled.
"""
from __future__ import annotations

import ast
import functools
import hashlib
import importlib.metadata
import os
import platform
import sys
from pathlib import Path
from typing import Any, Callable, Mapping, Optional, Sequence

from .git_snapshot import Snapshot

NOT_REPRODUCIBLE_USE = "diagnostic only; never validation evidence"
SELECTION_RULES = "pre-G-3 contract (no G-3 rule implemented)"
NO_PKS_FIELD = "MISSING"
NOT_RECORDED = "not recorded"

Masker = Callable[[str], str]           # an absolute path outside the repository -> pseudonym
Relative = Callable[[Path], Optional[str]]   # a file -> its repository-relative path, or None


# --- 1 source snapshot -----------------------------------------------------------------------

def source_identity(snapshot: Snapshot, cited: Sequence[tuple[str, Optional[str], str]]) -> dict[str, Any]:
    """`cited` = (role, repository-relative path or None, shown name)."""
    sources = []
    for role, rel, shown in cited:
        blob = snapshot.blob(rel) if rel is not None else None
        sources.append({"role": role, "path": rel if rel is not None else shown, "blob": blob or "absent"})
    shallow, grafts = snapshot.shallow(), snapshot.grafts_present()
    missing = [s for s in sources if s["blob"] == "absent"]
    incomplete = (["shallow repository"] if shallow else []) + (["grafts file present"] if grafts else []) \
        + [f"{s['role']} {s['path']} not at the resolution commit" for s in missing]
    return {"resolution_commit": snapshot.commit, "head_state": snapshot.head_state,
            "head_branch": snapshot.head_branch,
            "history_fingerprint": snapshot.history_fingerprint(),
            "history_fingerprint_is": "metadata, not a repository identity",
            "shallow": shallow, "grafts_present": grafts, "replacement_disabled": True,
            "sources": sources, "complete": not incomplete, "_incomplete": incomplete}


# --- 2 tool ------------------------------------------------------------------------------------

def tool_identity(snapshot: Snapshot, entry: Optional[Path], modules: Sequence[Path],
                  relative: Relative, mask: Masker) -> dict[str, Any]:
    files = ([entry] if entry is not None else []) + sorted(set(modules) - {entry}, key=lambda p: str(p))
    rels = [relative(f) for f in files]
    work = snapshot.working_blobs([f for f, r in zip(files, rels) if r is not None])
    work_iter = iter(work)
    described = []
    for f, rel in zip(files, rels):
        if rel is None:
            described.append({"path": mask(str(f)), "blob": "absent", "state": "outside the repository"})
            continue
        blob, current = snapshot.blob(rel), next(work_iter)
        state = "untracked" if blob is None else ("clean" if current == blob else "modified")
        described.append({"path": rel, "blob": blob or "absent", "state": state})
    entry_d = described[0] if entry is not None else None
    mods = described[1:] if entry is not None else described
    incomplete = ([] if entry is not None else ["entry point not identified"]) + \
        [f"{d['path']} {d['state']}" for d in described if d["state"] != "clean"]
    return {"entry_point": entry_d, "modules": mods, "selection_rules": SELECTION_RULES,
            "complete": not incomplete, "_incomplete": incomplete}


# --- 3 dependency --------------------------------------------------------------------------------

def _imported_top_names(files: Sequence[Path]) -> set[str]:
    names: set[str] = set()
    for f in files:
        try:
            tree = ast.parse(f.read_bytes())
        except (OSError, SyntaxError, ValueError):
            continue
        for node in ast.walk(tree):
            if isinstance(node, ast.Import):
                names.update(a.name.split(".")[0] for a in node.names)
            elif isinstance(node, ast.ImportFrom) and node.level == 0 and node.module:
                names.add(node.module.split(".")[0])
    return names


def _read_bytes(path: Path) -> bytes:   # seam: an unreadable file is simulated in tests
    return path.read_bytes()


def _content_sha256(module: Any) -> tuple[Optional[str], Optional[str]]:
    """(hash, None) or (None, reason). Hashes the files of the module's package directory
    (or its single file), __pycache__ excluded. A read failure is an identity GAP, reported
    by the caller; it never aborts the briefing (independent review F-C)."""
    origin = getattr(module, "__file__", None)
    if not origin:
        return None, "no file"
    path = Path(origin)
    base = path.parent if path.name == "__init__.py" else path
    try:
        files = sorted(p for p in base.rglob("*") if p.is_file() and "__pycache__" not in p.parts) \
            if base.is_dir() else [base]
        digest = hashlib.sha256()
        for p in files:
            digest.update(p.relative_to(base.parent).as_posix().encode("utf-8") + b"\0")
            digest.update(hashlib.sha256(_read_bytes(p)).hexdigest().encode("ascii") + b"\n")
    except OSError as exc:
        return None, type(exc).__name__
    return digest.hexdigest(), None


@functools.lru_cache(maxsize=1)
def _packages_distributions() -> Mapping[str, list[str]]:
    # ~0.4 s (it scans every installed distribution); constant within one process
    return importlib.metadata.packages_distributions()


def dependency_identity(tool_files: Sequence[Path], own_package: str) -> dict[str, Any]:
    stdlib = set(getattr(sys, "stdlib_module_names", ())) | {"__future__"}
    names = sorted(n for n in _imported_top_names(tool_files) if n not in stdlib and n != own_package)
    dists = _packages_distributions()
    imported, gaps = [], []
    for name in names:
        module = sys.modules.get(name)
        if module is None:   # named in source but not imported by this run
            continue
        dist = (dists.get(name) or [None])[0]
        version = None
        if dist:
            try:
                version = importlib.metadata.version(dist)
            except importlib.metadata.PackageNotFoundError:
                version = None
        content, why = _content_sha256(module)
        if content is None:
            gaps.append(f"{name} content not hashable ({why})")
        imported.append({"module": name, "distribution": dist, "version": version, "content_sha256": content})
    return {"imported": imported, "declared": NO_PKS_FIELD, "complete": False,
            "_incomplete": ["no declared dependency identity (lock or manifest)"] + gaps}


# --- 4 runtime ------------------------------------------------------------------------------------

def runtime_identity(snapshot: Snapshot) -> dict[str, Any]:
    rt = {"implementation": platform.python_implementation(), "version": platform.python_version(),
          "build": list(platform.python_build()), "compiler": platform.python_compiler(),
          "platform": platform.platform(), "git": snapshot.git_version()}
    missing = [k for k, v in rt.items() if not v]
    # independent review F-B: the ADR (§4.10 identity 4) requires a standard-library location
    # class, but defines no vocabulary for it. None is invented and no local path is classified:
    # it is reported "not recorded", so the runtime identity is never claimed complete.
    return {**rt, "stdlib_location_class": NOT_RECORDED, "complete": False,
            "_incomplete": [f"{k} not recorded" for k in missing]
            + ["standard-library location class not recorded"]}


# --- 5 configuration ---------------------------------------------------------------------------------

def configuration_identity(arguments: Mapping[str, Any], stdout_encoding: Optional[str]) -> dict[str, Any]:
    env = {"PYTHONPATH_set": bool(os.environ.get("PYTHONPATH")),
           "PYTHONNOUSERSITE": os.environ.get("PYTHONNOUSERSITE"),
           "PYTHONIOENCODING": os.environ.get("PYTHONIOENCODING"),
           "isolated_mode": bool(sys.flags.isolated)}
    return {"arguments": dict(arguments), "environment": env, "stdout_encoding": stdout_encoding,
            "package_contract_version": NO_PKS_FIELD, "scope_rule_identity": NO_PKS_FIELD,
            "complete": False,
            "_incomplete": [f"package contract version {NO_PKS_FIELD} (no PKS-declared field)",
                            f"scope-rule identity {NO_PKS_FIELD} (no PKS-declared field)"]}


# --- claims ---------------------------------------------------------------------------------------------

_LABELS = (("source_snapshot", "1 source snapshot"), ("tool", "2 tool implementation"),
           ("dependency", "3 dependency"), ("runtime", "4 runtime"), ("configuration", "5 configuration"))


def finish(identities: dict[str, dict[str, Any]]) -> tuple[dict[str, Any], dict[str, Any]]:
    """Strip the internal reasons into one list and state both claims."""
    incomplete = []
    for key, label in _LABELS:
        incomplete += [f"{label}: {why}" for why in identities[key].pop("_incomplete")]
    execution = "REPRODUCIBLE" if not incomplete else "NOT_REPRODUCIBLE"
    reproducibility = {"source_snapshot_reproducible": identities["source_snapshot"]["complete"],
                       "execution": execution, "incomplete": incomplete,
                       "use": NOT_REPRODUCIBLE_USE if incomplete else "reproducible execution"}
    return identities, reproducibility


# --- package drift ------------------------------------------------------------------------------------

def package_drift(snapshot: Snapshot, packages: Sequence[tuple[Optional[str], str, Optional[str]]]
                  ) -> list[dict[str, Any]]:
    """`packages` = (repository-relative path or None, shown name, reviewed_at_commit or None)."""
    found = []
    for rel, shown, reviewed in packages:
        entry: dict[str, Any] = {"path": rel if rel is not None else shown, "reviewed_at_commit": reviewed}
        here = snapshot.blob(rel) if rel is not None else None
        if here is None:
            entry["state"] = "not comparable: package not at the resolution commit"
        elif reviewed is None:
            entry["state"] = "not comparable: no reviewed_at_commit"
        else:
            full = snapshot.resolve_commit(reviewed)
            then = snapshot.blob(rel, full) if full else None
            entry["state"] = ("not comparable: reviewed_at_commit does not resolve to a commit" if full is None
                              else "not comparable: package absent at reviewed_at_commit" if then is None
                              else "none" if then == here else "drifted")
        found.append(entry)
    return found
