"""Output adapter for the Engineering Briefing (EKS-83, S3.2): strict JSON and Markdown.

STRICT JSON (GF-3, NF-9). The briefing carries package data unchanged, and YAML
can produce values JSON cannot hold: NaN and infinities (`.nan`, `.inf`), dates
and datetimes, binary. This adapter DESCRIBES them instead of passing them on
or converting them silently:

    NaN / ±inf      -> {"type": "float", "value": "nan" | "inf" | "-inf"}
    date            -> {"type": "date", "value": "2026-11-27"}
    datetime        -> {"type": "datetime", "value": "2026-11-27T10:15:00"}
    bytes           -> {"type": "bytes", "length": n}
    set (!!set)     -> {"type": "set", "items": [...sorted]}                 (EKS-91, HF-1)
    mapping with any non-string key
                    -> {"type": "mapping", "entries": [{"key", "key_type", "value"}, ...]}
                       in source order, so 1 / "1" / True never collide  (EKS-91, HF-1)
    anything else   -> {"type": "<python type name>"}  (safe_load produces none today)

Mappings whose keys are all strings keep their plain JSON shape. Nothing is dropped.

The result always passes json.dumps(..., allow_nan=False). The domain is not
changed: presentation is an adapter's concern.

MARKDOWN is a bounded, human-readable presentation of the same result. It
adds nothing that is not in the JSON.
"""
from __future__ import annotations

import datetime as _dt
import json
from typing import Any, Mapping

from ..domain.briefing import ABSENT_IS_NOT_INAPPLICABLE, CRITICAL_IS_NOT_AUTHORITY


def to_strict_json_value(value: Any) -> Any:
    if isinstance(value, bool) or value is None or isinstance(value, (str, int)):
        return value
    if isinstance(value, float):
        if value != value:
            return {"type": "float", "value": "nan"}
        if value in (float("inf"), float("-inf")):
            return {"type": "float", "value": "inf" if value > 0 else "-inf"}
        return value
    if isinstance(value, Mapping):
        if all(isinstance(k, str) for k in value):
            return {k: to_strict_json_value(v) for k, v in value.items()}
        # EKS-91, HF-1: a non-string key would collide after str() (1 / "1", True / "True")
        # and silently overwrite an entry. Describe the mapping instead, in source order.
        return {"type": "mapping", "entries": [
            {"key": to_strict_json_value(k), "key_type": type(k).__name__, "value": to_strict_json_value(v)}
            for k, v in value.items()]}
    if isinstance(value, (list, tuple)):
        return [to_strict_json_value(v) for v in value]
    if isinstance(value, (set, frozenset)):  # EKS-91, HF-1: YAML !!set keeps its items, sorted
        return {"type": "set", "items": sorted((to_strict_json_value(v) for v in value), key=repr)}
    if isinstance(value, _dt.datetime):            # before date: datetime is a date subclass
        return {"type": "datetime", "value": value.isoformat()}
    if isinstance(value, _dt.date):
        return {"type": "date", "value": value.isoformat()}
    if isinstance(value, (bytes, bytearray)):
        return {"type": "bytes", "length": len(value)}
    return {"type": type(value).__name__}


def dumps_strict(document: Any) -> str:
    return json.dumps(to_strict_json_value(document), ensure_ascii=False, indent=2, allow_nan=False)


def _entries(value: Any) -> list[Any]:
    """EKS-92, JF-3: the Markdown view shows what the package holds, even when a list-shaped
    field (gaps, conflicts) holds a single value. Nothing is reinterpreted: a scalar is shown
    as one entry, exactly as in the JSON."""
    if isinstance(value, list):
        return value
    return [] if value is None else [value]


_DESCRIBED_KEYS = {"type", "entries"}
_ENTRY_KEYS = {"key", "key_type", "value"}


def _is_described_mapping(value: Any) -> bool:
    """EKS-94, LF-1: ONLY the exact shape that to_strict_json_value produces. Package data that
    merely contains `type: mapping` and `entries` (with other keys, or with malformed entries)
    is package data and is shown as itself, never read as a description. A package mapping of
    exactly this shape stays indistinguishable from a description (residual R-94a)."""
    return (isinstance(value, Mapping) and set(value) == _DESCRIBED_KEYS and value["type"] == "mapping"
            and isinstance(value["entries"], list)
            and all(isinstance(e, Mapping) and set(e) == _ENTRY_KEYS for e in value["entries"]))


def _view(value: Any) -> Any:
    """EKS-93, KF-4: a DISPLAY view of a described mapping ({"type": "mapping", "entries": ...},
    produced for mappings with a non-string key). Text keys read as themselves; other keys
    as e.g. "1 (int)", so `id`, `provenance` and `extract` are found again instead of rendering
    as None. Display only: the JSON keeps the described form (canonical)."""
    if _is_described_mapping(value):
        return {(e["key"] if e["key_type"] == "str" else f"{e['key']} ({e['key_type']})"): e["value"]
                for e in value["entries"]}
    return value


def _non_text_keys(value: Any) -> list[str]:
    if _is_described_mapping(value):
        return [f"{e['key']} ({e['key_type']})" for e in value["entries"] if e["key_type"] != "str"]
    return []


def _clauses(item: Mapping[str, Any], item_prov: Mapping[str, Any]) -> list[str]:
    lines = []
    for clause in item.get("extract") or []:
        view = _view(clause)
        lines.append(f"> {view.get('text') if isinstance(view, Mapping) else clause}")
        own = _view(view.get("provenance")) if isinstance(view, Mapping) else None
        # EKS-110: a clause quoted from elsewhere names its own source, right under it
        if isinstance(own, Mapping) and (own.get("file"), own.get("line"), own.get("commit")) != (
                item_prov.get("file"), item_prov.get("line"), item_prov.get("commit")):
            lines.append(f"> (quoted from `{own.get('file')}:{own.get('line')}` at `{own.get('commit')}`)")
    return lines


RECORD_BOUNDARY = ("This records what EKS prepared and printed. It is not evidence that it was read, "
                   "understood, followed, implemented or effective.")


def _contribution_record(document: Mapping[str, Any]) -> list[str]:
    """EKS-117 (audit RC-H; DEC-1 §8 "agent and human"): a fixed record of what EKS supplied,
    built ONLY from fields the envelope already holds. It records preparation and printing,
    never use (the measurement boundary). No task text (data minimisation)."""
    result = document["result"]
    lines = ["", "## EKS contribution record", "",
             f"- **Contribution:** {document['outcome']} `{document['briefing_id']}` "
             f"at repository commit `{document['head_commit']}`"]
    if document["outcome"] == "refusal":
        lines += [f"- **Delivery status:** refusal, reason `{result['reason']}`: nothing was supplied",
                  # EKS-117 review F-1: only what the refusal holds. Several refusals
                  # (MISSING_PACKAGE, MALFORMED_PACKAGE, SOURCE_UNAVAILABLE, EXTRACT_NOT_VERBATIM)
                  # come AFTER the scope was resolved, so no resolution status is claimed.
                  f"- **Scope:** {len(result['candidates'])} candidate context(s) named",
                  f"- **Sources:** package files {', '.join(f'`{s}`' for s in document['package_sources']) or 'none'}"]
    else:
        pkg = result["package"]
        critical = [str(_view(i).get("id")) for i in result["critical"]]
        by_ref = [str(_view(i).get("id")) for i in result["by_reference"]]
        conflicts, gaps = _entries(result.get("conflicts")), _entries(result.get("gaps"))
        lines += [
            "- **Delivery status:** briefing (prepared and printed)",
            f"- **Scope:** context `{result['context']}`; " + ("; ".join(result["resolution"]) or "no resolution lines"),
            f"- **Supplied:** {len(critical)} critical item(s): {', '.join(critical) or 'none'}; "
            f"{len(by_ref)} by reference: {', '.join(by_ref) or 'none'}; "
            f"{len(_entries(pkg.get('test_refs')))} verification reference(s)",
            f"- **Sources and authority:** package `{pkg.get('package')}` ({pkg.get('knowledge_id')}), "
            f"status: {pkg.get('status')}. {CRITICAL_IS_NOT_AUTHORITY}",
            f"- **Limitations:** {len(conflicts)} conflict(s) and {len(gaps)} gap(s) (listed above). "
            f"{ABSENT_IS_NOT_INAPPLICABLE}"]
    return lines + ["", RECORD_BOUNDARY]


def render_markdown(document: Mapping[str, Any]) -> str:
    """`document` is the strict-JSON envelope produced by the CLI."""
    result = document["result"]
    head = [f"- **Briefing ID:** `{document['briefing_id']}`",
            f"- **Repository commit:** `{document['head_commit']}`",
            f"- **Package sources:** {', '.join(f'`{s}`' for s in document['package_sources']) or 'none'}"]
    if "resolution_commit" in document:   # EKS-118 G-3 slice 1 (EKS-ADR-G3-01 §4.3, §4.11)
        state = (f"branch `{document['head_branch']}`" if document.get("head_state") == "branch"
                 else "detached HEAD")
        head.append(f"- **Resolution commit:** `{document['resolution_commit']}` ({state}); "
                    "sources are read from this commit")
        if document.get("dirty_inputs"):
            head.append("- **Uncommitted inputs (reported, not used; the briefing reflects the committed "
                        "snapshot):** " + ", ".join(f"`{d['path']}` ({d['kind']})" for d in document["dirty_inputs"]))
    rep = document.get("reproducibility")
    if rep:   # EKS-118 G-3 slice 2 (EKS-ADR-G3-01 §4.10)
        head.append(f"- **Execution:** {rep['execution']} ({rep['use']})"
                    + (": " + "; ".join(rep["incomplete"]) if rep["incomplete"] else ""))
        head.append(f"- **Source snapshot reproducible:** {'yes' if rep['source_snapshot_reproducible'] else 'no'}")
    for d in document.get("package_drift") or []:   # §4.3 item 4: reported, never reconciled
        head.append(f"- **Package drift:** `{d['path']}`: {d['state']}")
    if document["outcome"] == "refusal":
        lines = ["# Engineering Briefing: REFUSED", "", *head, "",
                 f"**Reason:** `{result['reason']}`", "", result["message"], "", "## Candidates", ""]
        for c in result["candidates"]:
            lines.append(f"- `{c['context']}`" + (f": {c['scope']}" if c.get("scope") else ""))
        if not result["candidates"]:
            lines.append("- (none)")
        lines += _contribution_record(document)   # EKS-117
        return "\n".join(lines) + "\n"

    pkg = result["package"]
    lines = [f"# Engineering Briefing: {result['context']}", "", *head,
             f"- **Package:** `{pkg.get('package')}` ({pkg.get('knowledge_id')}), "
             f"status: {pkg.get('status')}, reviewed at `{pkg.get('reviewed_at_commit')}`", "",
             "## Notices", "", *[f"- {n}" for n in result["notices"]], "",
             "## Resolution", "", *[f"- {r}" for r in result["resolution"]], "",
             f"## Critical items ({len(result['critical'])})", ""]
    for raw_item in result["critical"]:
        item = _view(raw_item)
        prov = _view(item.get("provenance") or {})
        lines += [f"### {item.get('id')} ({item.get('kind')})", "",
                  f"Source: `{prov.get('file')}:{prov.get('line')}` at `{prov.get('commit')}`", "",
                  *_clauses(item, prov), "",f"Authority: {item.get('authority')}", ""]
        if _non_text_keys(raw_item):   # surfaced, never dropped silently (EKS-93, KF-4)
            lines += [f"_Fields with non-text keys (see the JSON output): {', '.join(_non_text_keys(raw_item))}_", ""]
    lines += [f"## By reference ({len(result['by_reference'])})", ""]
    lines += [f"- {_view(i).get('id')}: `{_view(i).get('source')}`" for i in result["by_reference"]] or ["- (none)"]
    # EKS-115 (audit RC-C; DEC-1 §7.4 item 9): the package's verification references, which
    # the JSON always carried, in package order and unaltered. Listed, never run or checked.
    refs = _entries(pkg.get("test_refs"))
    lines += ["", f"## Verification references ({len(refs)})", "",
              "_Declared by the package; listed, not run. Existence and relevance are not checked._", ""]
    lines += [f"- `{r}`" for r in refs] or ["- (none in this package)"]
    conflicts = [_view(c) for c in _entries(result.get("conflicts"))]
    gaps = [_view(g) for g in _entries(result.get("gaps"))]
    lines += ["", f"## Conflicts ({len(conflicts)})", ""]
    lines += [f"- {c.get('id', '?')}: {c.get('status', '')} {c.get('text', '')}".rstrip()
              if isinstance(c, Mapping) else f"- {c}" for c in conflicts] or ["- (none)"]
    lines += ["", f"## Gaps ({len(gaps)})", ""]
    lines += [f"- {g.get('id', '?')}: {g.get('text', '')}" if isinstance(g, Mapping) else f"- {g}"
              for g in gaps] or ["- (none)"]
    if result.get("residuals_note"):
        lines += ["", f"**Residuals:** {result['residuals_note']}"]
    lines += _contribution_record(document)   # EKS-117
    return "\n".join(lines) + "\n"
