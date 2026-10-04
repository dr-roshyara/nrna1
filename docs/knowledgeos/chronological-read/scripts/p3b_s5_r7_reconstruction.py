#!/usr/bin/env python3
"""R7 bounded context RECONSTRUCTION — "what follows, and is it well-formed?" (frozen addendum v2.3 §4, §13; DR-01/01b,
DR-02/02b; FD-1′a/b/c, FD-2′, FD-3′).

Summary relations are OBJECT-LEVEL relations, not projections of the adjacent `change_vs_previous` class: membership +
inheritance + one-directional class constraints (CONTRADICTS ⇒ ∈ contradicted_by targeting its predecessor; RETRACTS ⇒
∈ rejected_by), never equality. The later-list assignment (FD-1′b, frozen): RESTATES → later_support; EXTENDS, NARROWS,
CHANGES-* → later_refinement (a relationship classification, not a truth judgment). Lateness requires ESTABLISHED
precedence (FD-1′c). A contradiction is a relation {source_id, contradicts}; its precedence is COMPUTED from A.10 dated
positions only (never array, list, source_id, UNORDERED-BLOCK or STEP-NUMBER order). Plus lifecycle (FD-3′, derived
position), S1 (carried over; duplicate pair checks FAIL), S2, S3 with the CANONICAL range matcher and normalized pointer
matching, EMPTY, edge classes. Depends on Evidence/Universe only through its inputs. Failure strings are tagged "R7-R".
"""
import importlib.util
import json
import os
import re
import sys
import unicodedata

_HERE = os.path.dirname(os.path.abspath(__file__))
if _HERE not in sys.path:
    sys.path.insert(0, _HERE)
import p3b_s5_r7_counters as EVC  # noqa: E402  (one shared instance: report `evaluated`, G-LOG-0110 H4)


def _load(name):
    s = importlib.util.spec_from_file_location(name, os.path.join(_HERE, name + ".py"))
    m = importlib.util.module_from_spec(s)
    s.loader.exec_module(m)
    return m


U = _load("p3b_s5_r7_universe")
c = _load("p3b_s5_common")
r5, r6 = U.r5, U.r6
SUPPORT_CLASSES = {"RESTATES"}                                                        # FD-1′b (frozen)
REFINEMENT_CLASSES = {"EXTENDS", "NARROWS", "CHANGES-DEFINITION", "CHANGES-TYPE", "CHANGES-TERM"}
POINTER7 = re.compile(r"\bsee (the )?register\b|\bresearch[- ]register\b|\bregister (record|id|entry)\b|\brs[-_ ]?id\b|"
                      r"\bcf\.? (the )?register\b", re.IGNORECASE)
# v2.9 G1.5 row 10 (CODE-WINS, G-LOG-0111): ONE layer-A pointer phrase list = the G-12 POINTER (p3b_s5_verify) ∪
# POINTER7, case-insensitive, matched on whitespace-normalized text (pointer_text). G-12 and S3 both load THIS list at
# R7; the revision ≤ 6 G-12 keeps POINTER.
POINTER_R7 = re.compile(r"\bsee (the )?register\b|\bresearch[- ]register\b|\bregister (record|id|entry)\b|"
                        r"\brs[-_ ]?id\b|\bcf\.? (the )?register\b|"
                        r"\bregister (OBSERVATION|GAP|HYPOTHESIS|STRUCTURE-CANDIDATE|SCHEMA-LIMITATION|"
                        r"METHODOLOGICAL-DEFICIENCY|SUGGESTION-\w+)\b", re.IGNORECASE)


# ---------------------------------------------------------------- A.10 dated positions and precedence
def dated_position(sid, point, meta):
    """The A.10 dated position (ISO day) of a timeline point, or None (undated)."""
    m = meta.get(sid) or {}
    if m.get("best_historical_date_basis") != "EXPLICIT" or m.get("order_evidence") == "SOURCE_ID" \
            or str(m.get("mtime_block") or "").startswith("BULK-"):
        return None
    if point is not None and point.get("date_applies_to_file") != "CONFIRMED":
        return None
    d = c.to_date(m.get("best_historical_date"))
    return d.isoformat() if d else None


def file_position(sid, meta):
    """A.10 FILE-level dated position (for superseded_by_sources): the file test only; else 'UNDATED'."""
    return dated_position(sid, None, meta) or "UNDATED"


def precedence(t, s, points, meta):
    """ESTABLISHED iff both points have A.10 dated positions and date(t) < date(s), strictly; otherwise NOT-ESTABLISHED."""
    EVC.add("R.precedence")
    a, b = dated_position(t, points.get(t), meta), dated_position(s, points.get(s), meta)
    return "ESTABLISHED" if a and b and a < b else "NOT-ESTABLISHED"


# ---------------------------------------------------------------- summary relations (PF-1/PF-2)
def summary_violations(obj, meta):
    lab = obj.get("working_label")
    tl = [p for p in obj.get("timeline") or [] if isinstance(p, dict)]
    pts = {p.get("source_id"): p for p in tl}
    ts_ = obj.get("timeline_summary") or {}
    cb = [e for e in ts_.get("contradicted_by") or [] if isinstance(e, dict)]
    F = []
    for i, p in enumerate(tl):
        cls, s = p.get("change_vs_previous"), p.get("source_id")
        if cls in ("CONTRADICTS", "RETRACTS"):
            if i == 0:
                F.append(f"{cls} point {s} has no predecessor in the timeline list (one-directional constraint unsatisfiable)")
                continue
            pred = tl[i - 1].get("source_id")
            if cls == "CONTRADICTS" and not any(e.get("source_id") == s and e.get("contradicts") == pred for e in cb):
                F.append(f"CONTRADICTS point {s} missing from contradicted_by (target = its predecessor {pred})")
            if cls == "RETRACTS" and s not in (ts_.get("rejected_by") or []):
                F.append(f"RETRACTS point {s} missing from rejected_by")
    births = obj.get("births") if isinstance(obj.get("births"), dict) else {}
    for k in U.KINDS:                                                    # DERIVED: first_<kind> = births.<kind>
        if f"first_{k}" in ts_ and set(U.SID.findall(str(ts_.get(f"first_{k}") or ""))) != set(U.SID.findall(str(births.get(k) or ""))):
            F.append(f"timeline_summary.first_{k} ≠ births.{k} (DERIVED equality)")
    for fld in ("later_support", "later_refinement", "rejected_by"):
        for s in ts_.get(fld) or []:
            if s not in pts:
                F.append(f"{fld} entry {s} is not a timeline point of this object")
    for s in ts_.get("later_support") or []:
        if s in pts and pts[s].get("change_vs_previous") not in SUPPORT_CLASSES:
            F.append(f"later_support entry {s} is {pts[s].get('change_vs_previous')} (FD-1′b: only RESTATES)")
    for s in ts_.get("later_refinement") or []:
        if s in pts and pts[s].get("change_vs_previous") not in REFINEMENT_CLASSES:
            F.append(f"later_refinement entry {s} is {pts[s].get('change_vs_previous')} "
                     f"(FD-1′b: EXTENDS, NARROWS, CHANGES-*)")
    # lateness (FD-1′c): v2.9 D-5 (G-LOG-0110 H1; V29-PENDING OPEN 3) — the later_* lists are CANDIDATES; an entry
    # without verifier-derived ESTABLISHED precedence is filtered out and reported (later_dropped), never a failure
    for e in cb:
        EVC.add("R.contradicted_by_relations")
        s, t = e.get("source_id"), e.get("contradicts")
        if s not in pts or t not in pts:
            F.append(f"contradicted_by {s} → {t}: a member is not a timeline point of this object")
        elif s == t:
            F.append(f"contradicted_by {s} contradicts itself")
    if obj.get("semantic_status") == "CONTESTED" and obj.get("semantic_status_rule") == "ROW-1" and cb:
        d4 = {x.get("source_id") for x in (obj.get("semantic_evidence") or {}).get("d4") or [] if isinstance(x, dict)}
        for s in dict.fromkeys(e.get("source_id") for e in cb):          # G1.5 row 20 (INV R-3): EVERY relation
            EVC.add("R.row20_d4")
            if s not in d4:
                F.append(f"CONTESTED (ROW-1, D4): contradicted_by source {s} has no semantic_evidence.d4 entry "
                         f"(every relation, INV R-3)")
    return [f"R7-R {lab}: {x}" for x in F]


def later_dropped(obj, meta):
    """D-5: the later_* candidates (timeline points of this object) WITHOUT verifier-derived ESTABLISHED precedence over
    the object's earliest dated point. They are dropped from the effective lists and reported (report key
    `later_dropped`, B2 review item 2: the persisted agent lists are candidates; effective = candidates − dropped); a
    non-point entry is failed by summary_violations, not filtered."""
    pts = {p.get("source_id"): p for p in obj.get("timeline") or [] if isinstance(p, dict)}
    ts_ = obj.get("timeline_summary") if isinstance(obj.get("timeline_summary"), dict) else {}
    dated = sorted((d, s) for s, p in pts.items() for d in [dated_position(s, p, meta)] if d)
    first = dated[0][1] if dated else None
    out = {}
    for fld in ("later_support", "later_refinement"):
        v = ts_.get(fld) if isinstance(ts_.get(fld), list) else []
        cands = [s for s in v if isinstance(s, str) and s in pts]
        EVC.add("R.later_candidates", len(cands))
        out[fld] = [s for s in cands if first is None or precedence(first, s, pts, meta) != "ESTABLISHED"]
        EVC.add("R.later_dropped", len(out[fld]))
    return out


def derived_positions(obj, meta):
    """D-5 / row 22 report data: the A.10 positions the verifier derives (agents declare none): per timeline point its
    dated position (point test, else UNDATED), per superseded_by_sources entry its FILE position, and the filtered
    later_* candidates."""
    pts = [p for p in obj.get("timeline") or [] if isinstance(p, dict) and isinstance(p.get("source_id"), str)]
    sbs = [e for e in obj.get("superseded_by_sources") or [] if isinstance(e, dict) and isinstance(e.get("source_id"), str)]
    EVC.add("R.positions.timeline", len(pts))
    EVC.add("R.positions.superseded", len(sbs))
    return {"timeline": {p["source_id"]: dated_position(p["source_id"], p, meta) or "UNDATED" for p in pts},
            "superseded_by_sources": {e["source_id"]: file_position(e["source_id"], meta) for e in sbs},
            "later_dropped": later_dropped(obj, meta)}


def contradiction_precedence(obj, meta):
    """Computed qualifier per relation (reported; never taken from the object)."""
    pts = {p.get("source_id"): p for p in obj.get("timeline") or [] if isinstance(p, dict)}
    return {(e.get("source_id"), e.get("contradicts")): precedence(e.get("contradicts"), e.get("source_id"), pts, meta)
            for e in (obj.get("timeline_summary") or {}).get("contradicted_by") or [] if isinstance(e, dict)}


def lifecycle_violations(obj, meta):
    lab = obj.get("working_label")
    F = []
    EVC.add("R.lifecycle_objects")
    life = str((obj.get("timeline_summary") or {}).get("current_lifecycle") or "")
    sbs = [e for e in obj.get("superseded_by_sources") or [] if isinstance(e, dict)]
    if ("SUPERSEDED" in life) != bool(sbs):
        F.append(f"current_lifecycle {life!r} vs superseded_by_sources ({len(sbs)}): SUPERSEDED ⇔ non-empty (FD-3′)")
    # v2.9 D-5 / row 22: the position is DERIVED by the verifier (file_position, reported in derived_positions); the
    # agent's `position` is not required and, if present, ignored (no comparison)
    return [f"R7-R {lab}: {x}" for x in F]


# ---------------------------------------------------------------- S1, S3, EMPTY
def s1_violations(pairs, label, files, records, contents, obj, register):
    F = []
    EVC.add_pair_checks(records)
    seen = {}
    for r in records:
        for ck in r.get("pair_evidence_checks") or []:
            k = (ck.get("pair_id"), r.get("source_id"))
            if k in seen:
                F.append(f"R7-R S1 {label}: duplicate pair check for {k[0]} in {k[1]} (no last-wins)")
            seen[k] = ck
    return F + [x.replace("R6 S1", "R7-R S1") for x in r6.s1_violations_v6(pairs, label, files, records, contents, obj, register)]


def _pointer_norm(text):
    t = c._range_norm(text)
    t = re.sub(r"\s+", " ", t)
    return re.sub(r"\s*:\s*", ":", t)


def _ws_values(x, cf_space=False):
    """Every string value whitespace-normalized, so a newline or tab inside a value cannot split a phrase (keys are
    kept as they are: normalizing them could merge two keys and drop a value from the scan). cf_space: Unicode format
    (Cf) characters become a space first (B4 review 2a; _range_norm would delete them)."""
    if isinstance(x, dict):
        return {k: _ws_values(v, cf_space) for k, v in x.items()}
    if isinstance(x, list):
        return [_ws_values(v, cf_space) for v in x]
    if isinstance(x, str):
        if cf_space:
            x = "".join(" " if unicodedata.category(ch) == "Cf" else ch for ch in x)
        return " ".join(x.split())
    return x


def pointer_text(x, cf_space=False):
    """Row 10: the text the one pointer list and the register-id forms are matched on (Unicode-, whitespace- and
    colon-normalized; whitespace inside a string value is normalized before JSON escaping)."""
    return _pointer_norm(json.dumps(_ws_values(x, cf_space), ensure_ascii=False))


def pointer_hit(x):
    """The one pointer list on x (row 10). B4 review 2a: matched with Cf characters deleted (soft hyphen inside a word)
    AND with Cf characters as a space (zero-width joiner between words); either match is a hit."""
    return POINTER_R7.search(pointer_text(x)) or POINTER_R7.search(pointer_text(x, cf_space=True))


def rsid_r7(run, batch):
    """Row 10: both register-id forms, `[<run>:]<B>:<n>` and `<B>#<n>` (searched on the FULL text by G-12 and S3)."""
    return re.compile(r"\b(?:" + re.escape(run) + r":)?" + re.escape(batch) + r":\d+\b|\b" + re.escape(batch) + r"#\d+\b")


def strip_paths(x, paths, at=()):
    """A copy of x with the value at each path in `paths` blanked (None); rows 11 / 11b pass the anchored-quote paths
    of E.anchored_quote_paths. Every other value, other `quote` keys included, is kept."""
    if at in paths:
        return None
    if isinstance(x, dict):
        return {k: strip_paths(v, paths, at + (k,)) for k, v in x.items()}
    if isinstance(x, list):
        return [strip_paths(v, paths, at + (i,)) for i, v in enumerate(x)]
    return x


def s3_violations(records, label, run, batch, quarantine_hits=None, sets=None, layer_a=(), anchored=None):
    """S3 on object + register + P1-gap: canonical SID_RANGE/SID_BETWEEN (after the canonical normalization), and
    layer-A pointers / register ids matched after Unicode and whitespace normalization. v2.9 G1.5 rows 10 / 11
    (G-LOG-0111): the pointer test uses the ONE list POINTER_R7 and ignores only the values at the anchored-quote paths
    `anchored[i]` of record i (E.anchored_quote_paths; none when not given); S-id ranges, quarantine and register ids
    stay on the full text."""
    out = []
    rsid = rsid_r7(run, batch)
    for i, r in enumerate(records):
        EVC.add("R.s3_records")
        txt = json.dumps(r, ensure_ascii=False)
        n = c._range_norm(txt)
        if c.SID_RANGE.search(n) or c.SID_BETWEEN.search(n):
            out.append(f"R7-R S3 {label}: record {i}: S-id range")
        if i in layer_a:
            EVC.add("R.s3_layer_a_records")
            full = {k: v for k, v in r.items() if k not in ("run_id", "batch_id")}
            if rsid.search(pointer_text(full)):
                out.append(f"R7-R S3 {label}: record {i}: register id in layer A (full text, row 10)")
            if pointer_hit(strip_paths(full, set((anchored or {}).get(i) or ()))):
                out.append(_s3_pointer_msg(label, i))
        if quarantine_hits is not None:
            nl, nf = quarantine_hits(txt, label, sets)
            if nl or nf:
                out.append(f"R7-R S3 {label}: record {i}: quarantine hit")
    return out


def _s3_pointer_msg(label, i):
    return f"R7-R S3 {label}: record {i}: pointer phrase in layer A outside an anchored quote (rows 10/11)"


def s3_anchoring_undetermined(record, label, run, batch, anchored, open_paths, i=0):
    """B4 review finding 1: when anchoring cannot be evaluated (W = U), `anchored` holds every anchored-location path
    (optimistic) and `open_paths` those whose anchoring is open. A pointer hit that appears ONLY when the open paths
    are scanned is anchoring-dependent: returned here (for the undetermined channel), never an S3 failure. A hit that
    s3_violations already reports with `anchored` is definite (F) and is not repeated."""
    full = {k: v for k, v in record.items() if k not in ("run_id", "batch_id")}
    if not open_paths or pointer_hit(strip_paths(full, set(anchored))):
        return []
    return [_s3_pointer_msg(label, i)] if pointer_hit(strip_paths(full, set(anchored) - set(open_paths))) else []


def empty_violations(obj, claims):
    EVC.add("R.empty_objects")
    F = [x.replace("R6 S", "R7-R") for x in r6.empty_violations_v6(obj)]
    if claims:
        F.append(f"R7-R {obj.get('working_label')}: EMPTY label carries {len(claims)} source-requiring claim(s)")
    ts_ = obj.get("timeline_summary") or {}
    if any(ts_.get(k) for k in ("later_support", "later_refinement", "contradicted_by", "rejected_by")) or obj.get("superseded_by_sources"):
        F.append(f"R7-R {obj.get('working_label')}: EMPTY label carries summary relations or lifecycle sources")
    return F


def derived_edge_class(e):
    """v2.9 D-6 (G-LOG-0110 H1 "edge_class"): R2-EVIDENCED iff the edge has a quote and a source_id; else R1-STRUCTURAL.
    B3 (B2 review item 3): the quote must be a non-empty, non-blank string and the source_id a string."""
    q, s = e.get("quote"), e.get("source_id")
    return "R2-EVIDENCED" if isinstance(q, str) and q.strip() and isinstance(s, str) and s else "R1-STRUCTURAL"


def edge_class_violations(obj, row_sources):
    """D-6: the class is derived (the agent's `edge_class` is not required and, if present, ignored). A derived
    R1-STRUCTURAL edge must be grounded in a plan row source (the r5 R1 rule; r5.edge_class_violations stays the
    revision ≤ 6 path)."""
    out = []
    for e in obj.get("dependency_edges") or []:
        s = e.get("source_id") if isinstance(e, dict) else None
        cls = derived_edge_class(e) if isinstance(e, dict) else None
        EVC.add_edge_class(cls)
        if isinstance(e, dict) and cls == "R1-STRUCTURAL" and not (isinstance(s, str) and s in row_sources):
            out.append(f"edge to {str(e.get('target_label'))[:40]}: derived R1-STRUCTURAL (no quote with a source_id) "
                       f"not grounded in a row source [D-6]")
    return out


def edge_and_s2_violations(obj, rows):
    lab = obj.get("working_label")
    ec = [f"R7-R {lab}: {x}" for x in edge_class_violations(obj, rows)]
    s2 = [x if x.startswith("R7") else f"R7-R {x}" for x in r5.s2_violations(obj, rows, rev=U.REVISION)]   # row 23
    EVC.add("R.s2_birth_citations", sum(len(r5.birth_sids(v, U.REVISION)) for v in (obj.get("births") or {}).values()))
    return ec + s2
