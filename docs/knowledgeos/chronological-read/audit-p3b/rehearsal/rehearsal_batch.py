#!/usr/bin/env python3
"""R2a SYNTHETIC REHEARSAL BATCH OB9100 (G-LOG-0110: package v4.1 §5 rehearsal design; §3a constraints).

A deterministic generator of ONE complete synthetic R7 batch whose ideal ("correct agent") outputs reach BATCH-PASS
through the REAL R7 verifier and exercise the package v4.1 §5 coverage list. It builds, from nothing but the constants
below (no corpus byte, no 02-FILES row, no hold-out set, no real label, no real S-id is read or copied):

  * the batch frame: 5 labels (prefix `rh-`), synthetic S-ids S9001…S9042 (reserved range S9000–S9099), synthetic
    source bytes (text of 1–11 byte pages; two PNG-signature binaries), synthetic 02-FILES discovery rows
    (`files_meta`), a synthetic hub list, synthetic hold-out sets (H, HF and ONE allowed mention), a synthetic
    BINARY-DECISIONS artifact;
  * the frozen inputs: slices (search records with LABEL-HITS / DIMENSION, bundle rows, p3a_pairs, source_meta,
    source_tracks), SLICE-VIEWs, the R7 plan (U.plan_derive_v7: SINGLE, DECOMPOSED, EMPTY, hub), the manifest
    header + entry;
  * the ideal agent outputs per planned run: file-reading records with facts and pair-evidence checks (reading runs),
    object / register / P1-gap records (final runs), and the ideal reads (run, source, page, step).

Consumers: the R2a tests (tests/test_p3b_s5_r7_rehearsal_batch.py, through the r7 fixture machinery) and the R2b
rehearsal harness (materialize_inputs() into an isolated repository root). Pure data + file writes under a caller-given
root only; nothing here dispatches, reads the corpus, or touches the production checkout.

COVERAGE.md (next to this file) maps every coverage item to its label / run / file, counter id(s) and test.
"""
import collections
import copy
import hashlib
import json
import os
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
CR = os.path.dirname(os.path.dirname(HERE))
SCRIPTS = os.path.join(CR, "scripts")
if SCRIPTS not in sys.path:
    sys.path.insert(0, SCRIPTS)
import p3b_s5_ops_lib as ops                       # noqa: E402  (the shared common instance)
import p3b_s5_r7_universe as U                     # noqa: E402
import p3b_s5_prepare as PREP                      # noqa: E402

c = ops.load_common()
r5 = U.r5

# ---------------------------------------------------------------------------------------------------- identity
OB = "OB9100"                                      # reserved synthetic batch id
RUN7 = f"{OB}-R7"                                  # the assembly id (record run_id, v2.8 §2.6)
MODEL_ID = c.MODEL_ID
ANALYSIS_DATE = "2026-10-04"
RESEARCH_TIME = "2026-10-04T09:00:00+00:00"
READER_ABS = "/repo/docs/knowledgeos/chronological-read/scripts/p3b_read_source.py"   # the fixture reader path
COMMIT = "c0ffee0000000000000000000000000000000000"                                    # the fixture activation commit
AUTHORITY = "rh-REHEARSAL-BINARY-AUTHORITY"
GEN = {"temperature": "default", "rehearsal": "R2a"}

L1, L2, L3, L4, L5 = ("rh-alpha-single", "rh-beta-decomposed", "rh-gamma-hub", "rh-delta-census", "rh-epsilon-empty")
LABELS = [L1, L2, L3, L4, L5]
OUTSIDE_LABEL = "rh-omega-outside"                 # a pair partner outside the batch (a label name only)
DIM_A, DIM_B, DIM_C, DIM_H, DIM_D, DIM_E = ("rh-dim-a", "rh-dim-b", "rh-dim-c", "rh-dim-h", "rh-dim-d", "rh-dim-e")

# synthetic hold-out sets (H, HF, allowed mentions): S9098 is an allowed mention of L1 only
HOLDOUT_H = frozenset({"rh-holdout-zeta"})
HOLDOUT_HF = frozenset({"S9098", "S9099"})
HOLDOUT_ALLOWED = {"S9098": frozenset({L1})}
HOLDOUT_SETS = (HOLDOUT_H, HOLDOUT_HF, HOLDOUT_ALLOWED)
ALLOWED_MENTION = "S9098"

CONTRACT_SHA = None                                # the rev3 contract's sha256 (computed at build: real file bytes)
IMS = hashlib.sha256(b"rh-rehearsal-input-manifest OB9100").hexdigest()
HUB_RECORD = {"working_label": L3, "tier": "U", "in_checklist": False, "reason": "rh synthetic hub (rehearsal)",
              "degree_band": ">10", "list": "rh-synthetic-hub-list"}

PNG = b"\x89PNG\r\n\x1a\n"

# ---------------------------------------------------------------------------------------------------- source files
# sid -> label, size (bytes), kind, 02-FILES discovery fields, quote sentences (placed at the start of page 1)
FILES = {
    # L1 rh-alpha-single (SINGLE): every claim family of the coverage list
    "S9001": dict(label=L1, size=60_000, date="2019-01-10", order="EXPLICIT-DATE", row=["DEFINITION"], q={
        "first": "The alpha quantity is introduced here as a bounded ratio of two counts.",
        "bait": "Readers should see the register of symbols in the closing appendix for every abbreviation.",
        "pair": "This draft states that the alpha ratio and the beta measure denote one concept.",
        "dep": "The alpha ratio is used later by the decomposed beta procedure."}),
    "S9002": dict(label=L1, size=3_000, date="2019-03-01", order="EXPLICIT-DATE", row=["DEFINITION"], q={
        "ext": "Section two extends the alpha ratio to weighted counts without changing its meaning.",
        "found": "Größe: the alpha dimension A is defined as the maximum admissible ratio — définition stricte.",
        "edge": "The gamma hub definition depends directly on the weighted alpha ratio."}),
    "S9003": dict(label=L1, size=3_000, date="2019-06-01", order="EXPLICIT-DATE", row=["CONTRADICTION"], q={
        "contra": "Contrary to the earlier note, the alpha ratio is unbounded and may exceed one."}),
    "S9004": dict(label=L1, size=3_000, date="2019-04-01", order="SOURCE_ID", row=["DEFINITION"], q={
        "rest": "The alpha ratio remains a bounded ratio of two counts, as first stated.",
        "pair_no": "Here the alpha ratio and the beta measure are treated as two unrelated quantities."}),
    "S9005": dict(label=L1, size=30_000, date="2019-09-01", order="EXPLICIT-DATE", row=["RETRACTION"], q={
        "retract": "We withdraw the unbounded reading of the alpha ratio; it is no longer used.",
        "super": "This note supersedes all earlier statements about the alpha ratio.",
        "census": "The alpha dimension B is discussed here, but only as an open question."}),
    "S9006": dict(label=L1, size=3_000, date="2019-02-01", order="EXPLICIT-DATE", row=None, q={
        "noise": "Ursprung: a historical aside that mentions the alpha term only in passing."}),
    "S9007": dict(label=L1, size=2_000, date="2019-02-02", order="EXPLICIT-DATE", row=None, binary=True,
                  decision="NOT-CONSUMED-ESCALATED", q={}),
    # L2 rh-beta-decomposed (DECOMPOSED: > 600,000 required bytes; 11 + 11 + 5 + 1 pages)
    "S9020": dict(label=L2, size=260_000, date="2020-01-01", order="EXPLICIT-DATE", row=["DEFINITION"], q={
        "first": "The beta measure is first defined as an integral over the observation window.",
        "pair": "The beta measure coincides with the alpha ratio for unit windows."}),
    "S9021": dict(label=L2, size=260_000, date="2020-02-01", order="EXPLICIT-DATE", row=["DEFINITION"], q={
        "narrow": "The beta measure is narrowed to closed observation windows only.",
        "two": "Two distinct notions share the name beta: a window integral and a ranking score."}),
    "S9022": dict(label=L2, size=120_000, date="2020-03-01", order="EXPLICIT-DATE", row=["DEFINITION"], q={
        "nc": "An appendix lists beta values for a few sample windows without commentary."}),
    "S9023": dict(label=L2, size=3_000, date="2020-04-01", order="EXPLICIT-DATE", row=None, q={
        "noise": "A changelog line mentions beta in a file name only."}),
    # L3 rh-gamma-hub (hub; SINGLE over its row sources; stage 2 not performed)
    "S9030": dict(label=L3, size=3_000, date="2018-05-05", order="EXPLICIT-DATE", row=["DEFINITION"], q={
        "formal": "The gamma hub is formally declared as the root of the dependency lattice.",
        "pair": "The gamma hub and the alpha ratio share one formal symbol."}),
    "S9031": dict(label=L3, size=3_000, date="2018-07-07", order="EXPLICIT-DATE", row=["DEFINITION"], q={
        "rest": "The gamma hub remains the root of the dependency lattice in this revision."}),
    "S9032": dict(label=L3, size=None, date="2018-08-08", order="EXPLICIT-DATE", row=None, q={}),   # hub hit file
    # L4 rh-delta-census (SINGLE, Tier Z): a decided FALSE-HIT binary and a GENUINELY-UNDEFINED census
    "S9040": dict(label=L4, size=40_000, date="2021-01-01", order="EXPLICIT-DATE", row=["DEFINITION"], q={
        "gov": "The delta rule is adopted by the governance board as a binding procedure."}),
    "S9041": dict(label=L4, size=2_000, date="2021-02-01", order="EXPLICIT-DATE", row=None, binary=True,
                  decision="FALSE-HIT", q={}),
    "S9042": dict(label=L4, size=3_000, date="2021-03-01", order="EXPLICIT-DATE", row=None, q={
        "noise": "Überblick: the delta label appears here only inside a quoted file name."}),
}

# label frame: tier, in_checklist, hub, LABEL-HITS (terms, ledger, raw), DIMENSIONs, p3a pairs
FRAME = {
    L1: dict(tier="U", in_checklist=False, hub=False, terms=["alpha ratio", "Größe"],
             ledger={"S9002": [["§2 Définition — Größe", 1]], "S9006": [["S9001 §2 Ursprung", 0]]},
             raw={"S9007": [[120, 0]]}, dims=[DIM_A, DIM_B],
             pairs=[("RP901", "S9001", "SAME-AS", "CORROBORATED"), ("RP902", "S9004", "SAME-AS", "CORROBORATED"),
                    ("RP903", "S9005", "SAME-AS", "UNWITNESSED")]),
    L2: dict(tier="U", in_checklist=False, hub=False, terms=["beta measure"], ledger={}, raw={"S9023": [[42, 0]]},
             dims=[DIM_C], pairs=[("RP921", "S9020", "SAME-AS", "CORROBORATED")]),
    L3: dict(tier="U", in_checklist=False, hub=True, terms=["gamma hub"], ledger={}, raw={"S9032": [[17, 0]]},
             dims=[DIM_H], pairs=[("RP931", "S9030", "SAME-AS", "UNWITNESSED")]),
    L4: dict(tier="Z", in_checklist=False, hub=False, terms=["delta rule", "naïve"],
             ledger={"S9042": [["§1 Überblick — naïve", 1]]}, raw={"S9041": [[64, 0]]}, dims=[DIM_D], pairs=[]),
    L5: dict(tier="Z", in_checklist=True, hub=False, terms=["epsilon"], ledger={}, raw={}, dims=[DIM_E], pairs=[]),
}
# S1 verdicts per (pair, file): YES / NO / NOT-DETERMINABLE, with the quote key (None: no quote)
PAIR_CHECKS = {("RP901", "S9001"): ("YES", "pair"), ("RP902", "S9004"): ("NO", "pair_no"),
               ("RP903", "S9005"): ("NOT-DETERMINABLE", None), ("RP921", "S9020"): ("YES", "pair"),
               ("RP931", "S9030"): ("YES", "pair")}
# pages read per file (None = every page); step per file; files never read (decided binaries)
PARTIAL_PAGES = {"S9022": [1, 2]}                  # READ-PARTIAL (+ CONTRACT-DEVIATION)
STEP1 = {"S9001", "S9003", "S9004", "S9005", "S9020", "S9021", "S9022", "S9030", "S9031", "S9040"}   # row-only files


# ---------------------------------------------------------------------------------------------------- bytes
def file_bytes(sid):
    """The synthetic source bytes: the quote sentences first (page 1), then numbered non-ASCII filler lines up to the
    size (cut on a code-point boundary). Binaries: a PNG signature followed by non-text bytes."""
    f = FILES[sid]
    if f.get("binary"):
        return (PNG + bytes(range(256)) * 16)[:f["size"]]
    head = "# rh synthetic rehearsal source (synthetic text; not a corpus file)\n\n"
    head += "".join(f"{s}\n\n" for s in f["q"].values())
    unit = [f"rh filler line {i:05d} of a synthetic page — äöü € ≠ ∑ nothing to cite here\n" for i in range(20000)]
    body = (head + "".join(unit)).encode("utf-8")[:f["size"]]
    return body.decode("utf-8", errors="ignore").encode("utf-8")


def contents():
    return {s: file_bytes(s) for s, f in FILES.items() if f["size"]}


def n_pages(sid, cont=None):
    return len(r5.byte_pages((cont or {}).get(sid) or file_bytes(sid)))


def quote(sid, key):
    return FILES[sid]["q"][key]


# ---------------------------------------------------------------------------------------------------- 02-FILES rows
def files_meta():
    """Synthetic 02-FILES discovery rows (hold-out files dropped, as c.files_meta does)."""
    out = {}
    for s, f in sorted(FILES.items()):
        out[s] = {"source_id": s, "status": "CAPTURED", "provenance": "PRIMARY",
                  "best_historical_date": f["date"], "best_historical_date_basis": "EXPLICIT",
                  "explicit_dates": [f["date"]], "mtime_block": None, "file_mtime": 1700000000,
                  "order_evidence": f["order"], "path": f"rh-synthetic/{s.lower()}.md"}
    return {s: r for s, r in out.items() if s not in HOLDOUT_HF}


def hubs():
    return {L3: copy.deepcopy(HUB_RECORD)}


def binary_decisions_doc(cont=None):
    cont = cont or contents()
    recs = [{"source_id": s, "decision": f["decision"], "content_sha256": hashlib.sha256(cont[s]).hexdigest(),
             "authorized_by": AUTHORITY} for s, f in sorted(FILES.items()) if f.get("binary")]
    return json.dumps({"artifact": "BINARY-DECISIONS", "authority": AUTHORITY, "decisions": recs},
                      sort_keys=True).encode("utf-8")


def decisions():
    return {s: f["decision"] for s, f in FILES.items() if f.get("binary")}


# ---------------------------------------------------------------------------------------------------- slices
def _row(sid, lab, i):
    return c.canon({"source_id": sid, "anchor": f"§{i} rh row", "labels": [lab], "types": FILES[sid]["row"],
                    "text": f"rh synthetic contribution row {i} of {lab}", "line": i})


def _pair(pid, lab, sid, rel, basis):
    return {"pair_id": pid, "a": lab, "b": OUTSIDE_LABEL, "relationship": rel, "basis": basis,
            "type_compatibility": "COMPATIBLE", "what_says_this": f"{sid} states the relation of the two labels"}


def slice_obj(lab, fm=None):
    fm = fm or files_meta()
    fr = FRAME[lab]
    rows = sorted(s for s, f in FILES.items() if f["label"] == lab and f["row"])
    pairs = [_pair(pid, lab, s, rel, b) for pid, s, rel, b in fr["pairs"]]
    lh = {"record": "LABEL-HITS", "label": lab, "terms": fr["terms"], "ledger_hits": fr["ledger"], "raw_hits": fr["raw"]}
    nh = sum(len(v) for v in fr["ledger"].values()) + sum(len(v) for v in fr["raw"].values())
    dims = [{"record": "DIMENSION", "label": lab, "dimension": d, "hits_ref": lab, "scope": "CORPUS-WIDE",
             "files_searched": 60, "firewall_skipped": [], "negative_label": None if nh else "NEGATIVE-CENSUS",
             "population_basis": "CENSUS"} for d in fr["dims"]]
    bundle = {"working_label": lab, "reconciliation_object": {"working_label": lab, "pairs_touching": [p[0] for p in fr["pairs"]]},
              "rows_verbatim": [_row(s, lab, i) for i, s in enumerate(rows, 1)],
              "sources_verbatim": [c.canon(fm[s]) for s in rows]}
    sl = {"working_label": lab, "batch_id": OB, "run_id": RUN7, "contract_sha256": contract_sha(),
          "input_manifest_sha256": IMS, "tier": fr["tier"], "in_checklist": fr["in_checklist"],
          "population_basis": c.POPULATION_BASIS, "bundle": bundle, "family_md": "", "family_md_status": "MISSING",
          "family_md_sha256": hashlib.sha256(b"").hexdigest(),
          "source_tracks": {s: {"track_tag": "TRACK-A-PHASE-MEASURE", "d23_track": "A"} for s in rows},
          "search_records": [lh] + dims,
          "stage2_files": sorted(set(fr["ledger"]) | set(fr["raw"])),
          "p3a_pairs": pairs, "pairs_touching_missing": [],
          "semantic_status_mechanical": PREP.mechanical_semantic(fr["tier"], pairs),
          "hub": fr["hub"], "hub_record": copy.deepcopy(HUB_RECORD) if fr["hub"] else None,
          "quarantine": {"p3a_pairs_withheld": 0, "reconciliation_pairs_withheld": 0, "sources_withheld": 0}}
    sids = sorted(set(U.SID.findall(U.canon(sl).decode("utf-8"))) - HOLDOUT_HF)
    sl["source_meta"] = {s: {k: fm[s].get(k) for k in PREP.META_FIELDS} for s in sids if s in fm}
    return sl


def contract_sha():
    global CONTRACT_SHA
    if CONTRACT_SHA is None:
        CONTRACT_SHA = U.fsha(os.path.join(CR, U.REV3_CONTRACT_PATH))
    return CONTRACT_SHA


# ---------------------------------------------------------------------------------------------------- objects
NOT_EV = "NOT-EVIDENCED-IN-CAPTURE"


def _point(sid, cls, key, pos, date="CONFIRMED"):
    return {"source_id": sid, "historical_position": pos, "date_basis": "the dated heading of the synthetic source",
            "order": "ORDERED", "states": {"epistemic_class": "SOURCE", "quote": quote(sid, key)},
            "change_vs_previous": cls, "date_applies_to_file": date}


def _births(**kw):
    return {k: kw.get(k, NOT_EV) for k in U.KINDS}


def _summary(births, **kw):
    out = {f"first_{k}": births[k] for k in U.KINDS}
    out.update(later_support=[], later_refinement=[], contradicted_by=[], rejected_by=[],
               current_lifecycle="ACTIVE (rh synthetic object)")
    out.update(kw)
    return out


def _absence(neg, res="ESCALATED", supplied=None, reason="escalated in the rehearsal object"):
    return {"resolution": res, "negative_label": neg, "population_basis": c.POPULATION_BASIS, "supplied_by": supplied,
            "reason": reason}


def _sb(sources, cls="SOURCE", what="the cited source states it"):
    return {"sources": sources, "rule_or_reasoning": "rev3 §11.2 minimum evidence, synthetic", "epistemic_class": cls,
            "what_says_this": what, "what_would_make_this_wrong": "a later source with the opposite statement",
            "anti_projection": "yes: the status rests on the earliest cited source only"}


def _base(lab, sl):
    pb = dict(collections.Counter(f"{p['relationship']}|{p['basis']}" for p in sl["p3a_pairs"]))
    return {"working_label": lab, "batch_id": OB, "run_id": RUN7, "contract_sha256": sl["contract_sha256"],
            "input_manifest_sha256": sl["input_manifest_sha256"], "tier": sl["tier"], "tier_causing_pair_ids": [],
            "hub": sl["hub"], "timeline": [], "timeline_summary": None, "semantic_status": None,
            "semantic_status_rule": None, "semantic_status_note": None, "semantic_evidence": {"d4": [], "d5": []},
            "pair_breakdown": pb, "type_status": "INCOMPLETE", "mathematical_status": "NOT-APPLICABLE",
            "primary_layer": "FOUNDATIONAL", "secondary_roles": [], "escalations": [], "births": None,
            "absences": {}, "stage2_dispositions": [], "census_reading_disagreements": [], "dependency_edges": [],
            "status_basis": {}, "track_composition": {}, "hindsight_dependency": [], "superseded_by_sources": [],
            "proposed_by": "AI-AGENT", "evidence_presentation": "V1-PLUS-ROWS", "record_status": "PROPOSED",
            "model_id": MODEL_ID, "generation_parameters": dict(GEN), "author_role": U.AUTHOR_ROLE,
            "analysis_date": ANALYSIS_DATE}


def _disp(sid, kind, key, ti, method, bd, reason="disposed in the rehearsal object"):
    return {"source_id": sid, "hit_kind": kind, "hit_key": key, "term_index": ti, "method": method, "by_dimension": bd,
            "reason": reason}


def object_L1(sl):
    o = _base(L1, sl)
    births = _births(lexical="ESTABLISHED-LEXICAL-BIRTH[S9001]",
                     operational="ESCALATED[TIMESTAMP-ANOMALY: the S9004 date is a source-id ordering only]")
    p4 = _point("S9004", "RESTATES", "rest", "restates the S9001 draft", date=None)
    o.update(
        timeline=[_point("S9001", "FIRST", "bait", "the first synthetic draft"),
                  _point("S9002", "EXTENDS", "ext", "after the S9001 draft"),
                  _point("S9003", "CONTRADICTS", "contra", "contradicts the S9002 extension"),
                  p4,
                  _point("S9005", "RETRACTS", "retract", "the retracting note")],
        births=births,
        timeline_summary=_summary(births, later_support=["S9004"], later_refinement=["S9002"],
                                  contradicted_by=[{"source_id": "S9003", "contradicts": "S9002"}],
                                  rejected_by=["S9005"], current_lifecycle="SUPERSEDED by the retracting note S9005"),
        superseded_by_sources=[{"source_id": "S9005"}],
        semantic_status="CONTESTED", semantic_status_rule="ROW-1",
        semantic_status_note="agent reading (row 1): the contradiction is stated verbatim",
        semantic_evidence={"d4": [{"source_id": "S9003", "quote": quote("S9003", "contra")}], "d5": []},
        mathematical_status=None,
        escalations=[
            {"field": f"absences.{DIM_B}", "reason": "CENSUS-READING-DISAGREEMENT",
             "detail": "the stage-1 census and the reading disagree on dimension B"},
            {"field": "reading", "reason": "CONTRACT-DEVIATION",
             "detail": "S9007 not consumed: binary content, decided NOT-CONSUMED-ESCALATED"},
            {"field": "pairs", "reason": "OTHER",
             "detail": "VERDICT-EVIDENCE-CONFLICT: RP902 (the reading of S9004 disagrees with the pair verdict)"},
            {"field": "mathematical_status", "reason": "SCHEMA-LIMITATION",
             "detail": "the closed values cannot state a ratio bounded in one source and unbounded in another"},
            {"field": "timeline[S9004].date_applies_to_file", "reason": "SCHEMA-LIMITATION",
             "detail": "the date of this point is a source-id ordering, which the closed values cannot state"}],
        absences={DIM_A: _absence(None, "FOUND", {"source_id": "S9002", "anchor": "§2 Définition",
                                                  "quote": quote("S9002", "found")}, "stated in the definition section"),
                  DIM_B: _absence(None, reason="census and reading disagree")},
        stage2_dispositions=[
            _disp("S9002", "ledger", "§2 Définition — Größe", 1, "WHOLE-FILE", {DIM_A: "FOUND", DIM_B: "ESCALATED"}),
            _disp("S9006", "ledger", "S9001 §2 Ursprung", 0, "WHOLE-FILE",
                  {DIM_A: "FALSE-HIT", DIM_B: "UNSUPPLIED-DIMENSION"}),
            _disp("S9007", "raw", 120, 0, "NOT-CONSUMED-ESCALATED", {DIM_A: "ESCALATED", DIM_B: "ESCALATED"})],
        census_reading_disagreements=[{"dimension": DIM_B, "source_id": "S9005", "anchor": "§3 open question",
                                       "quote": quote("S9005", "census"), "stage1_terms": ["alpha ratio"]}],
        dependency_edges=[{"target_label": L2, "kind": "USAGE", "source_id": "S9001"},                   # R1
                          {"target_label": L3, "kind": "DEFINITIONAL", "source_id": "S9002",            # R2
                           "quote": quote("S9002", "edge")}],
        status_basis={"type_status": _sb(["S9001", "S9002"]), "tier": _sb([], "VERIFIED", "the slice tier")},
        track_composition={"TRACK-A-PHASE-MEASURE": 5}, hindsight_dependency=["S9003"])
    return o


def object_L2(sl):
    o = _base(L2, sl)
    births = _births(conceptual="ESTABLISHED-CONCEPTUAL-BIRTH[S9020]")
    o.update(
        timeline=[_point("S9020", "FIRST", "first", "the first beta definition"),
                  _point("S9021", "NARROWS", "narrow", "narrows the S9020 definition"),
                  _point("S9022", "NOT-COMPARABLE", "nc", "a values appendix", date="NOT-ASSESSED")],
        births=births,
        timeline_summary=_summary(births, later_refinement=["S9021"]),
        semantic_status="HOMONYM-SPLIT", semantic_status_rule="ROW-2",
        semantic_status_note="agent reading (row 2): two notions share the name",
        semantic_evidence={"d4": [], "d5": [{"source_id": "S9021", "quote": quote("S9021", "two")}]},
        escalations=[{"field": "reading", "reason": "CONTRACT-DEVIATION",
                      "detail": "S9022 read in part (pages one and two of five): the values pages were not consumed"}],
        absences={DIM_C: _absence(None, reason="census incomplete: one row source was read only in part")},
        stage2_dispositions=[_disp("S9023", "raw", 42, 0, "WHOLE-FILE", {DIM_C: "FALSE-HIT"})],
        status_basis={"type_status": _sb(["S9020", "S9021"]),
                      "semantic_status": _sb(["S9021"], what="the narrowing source names two notions")},
        primary_layer="DERIVED", secondary_roles=["OPERATIONAL"],
        track_composition={"TRACK-A-PHASE-MEASURE": 3})
    return o


def object_L3(sl):
    o = _base(L3, sl)
    births = _births(formal="ESTABLISHED-FORMAL-BIRTH[S9030]")
    mech = sl["semantic_status_mechanical"]
    o.update(
        timeline=[_point("S9030", "FIRST", "formal", "the formal declaration"),
                  _point("S9031", "RESTATES", "rest", "restates the declaration")],
        births=births, timeline_summary=_summary(births),
        semantic_status=mech["value"], semantic_status_rule=mech["rule"],
        semantic_status_note="slice semantic_status_mechanical (rows 3/4)",
        escalations=[{"field": f"absences.{DIM_H}", "reason": "LOAD",
                      "detail": "v1.7 §11.4 hub exception: stage 2 not performed",
                      "hub_record": copy.deepcopy(sl["hub_record"])}],
        absences={DIM_H: _absence(None, reason="hub label: stage 2 not performed (v1.7 §11.4); ESCALATED (LOAD)")},
        status_basis={"semantic_status": _sb([], "VERIFIED", "the slice mechanical row"),
                      "hub": _sb([], "VERIFIED", "the slice hub flag")},
        track_composition={"TRACK-A-PHASE-MEASURE": 2})
    return o


def object_L4(sl):
    o = _base(L4, sl)
    births = _births(governance="ESTABLISHED-GOVERNANCE-BIRTH[S9040]")
    o.update(
        timeline=[_point("S9040", "FIRST", "gov", "the adoption by the board")],
        births=births, timeline_summary=_summary(births),
        semantic_status=None, semantic_status_rule="ROW-0", semantic_status_note=PREP.TIER_Z_NOTE,
        absences={DIM_D: _absence(None, "GENUINELY-UNDEFINED-AFTER-CENSUS",
                                  reason="every hit is a false hit; the census is complete")},
        stage2_dispositions=[_disp("S9041", "raw", 64, 0, U.BINARY_DECIDED_METHOD, {DIM_D: "FALSE-HIT"}),
                             _disp("S9042", "ledger", "§1 Überblick — naïve", 1, "WHOLE-FILE", {DIM_D: "FALSE-HIT"})],
        status_basis={"type_status": _sb(["S9040"])}, primary_layer="OPERATIONAL",
        track_composition={"TRACK-A-PHASE-MEASURE": 1})
    return o


OBJECT_BUILDERS = {L1: object_L1, L2: object_L2, L3: object_L3, L4: object_L4}     # L5 EMPTY: Annex E (assembly)


# ---------------------------------------------------------------------------------------------------- register / P1-gap
STATEMENTS = {
    "OBS-VEC": "Pair RP902 is recorded as one concept, but the reading of S9004 treats the two labels as unrelated.",
    "GAP": "The rehearsal corpus never states how the alpha dimension B is bounded; dimension rh-dim-b stays open.",
    "SR": "A follow-up reading could compare the unbounded alpha reading with the later retraction in detail.",
    "SM": "The census of the rehearsal label could be repeated with a fixed term list to separate the two readings.",
    "HYP": "The alpha ratio was bounded by design and the unbounded reading is a transient drafting error.",
    "SC": "The alpha ratio and the beta measure may form one ordered structure over observation windows.",
    "SL": "The closed mathematical_status values cannot state a ratio bounded in one source and unbounded in another.",
    "MD": "The source-id ordering of one rehearsal source gives no dated position, so its later status is unknown.",
    "OBS2": "The decomposed beta label carries two notions under one name across its narrowing source.",
    "GAP-HUB": "The gamma hub label leaves dimension rh-dim-h unresolved because stage 2 was not performed for it.",
    "GAP-CENSUS": "The delta label never defines dimension rh-dim-d anywhere in its complete census of files.",
}


def _reg(lab, n, kind, key, topics=("AMBIGUITY",), stage="OBSERVED", ev=("S9001", "first"), **extra):
    layer = {"OBSERVATION": "B", "GAP": "B", "SCHEMA-LIMITATION": "B", "METHODOLOGICAL-DEFICIENCY": "B"}.get(kind, "C")
    ecls = {"HYPOTHESIS": "HYPOTHESIS", "STRUCTURE-CANDIDATE": "THEORY-CANDIDATE", "SUGGESTION-RESEARCH":
            "RESEARCH-SUGGESTION", "SUGGESTION-METHOD": "RESEARCH-SUGGESTION"}.get(kind, "RESEARCH-OBSERVATION")
    sid, qk = ev
    r = {"rs_id": f"{RUN7}:{OB}:{n}", "batch_id": OB, "run_id": RUN7, "contract_sha256": contract_sha(),
         "model_id": MODEL_ID, "generation_parameters": dict(GEN), "working_label": lab, "kind": kind,
         "topics": list(topics), "lens": "LOGIC", "scale": "OBJECT", "statement": STATEMENTS[key],
         "epistemic_class": ecls, "output_layer": layer,
         "supporting_evidence": [{"source_id": sid, "anchor": "§1 rh heading", "quote": quote(sid, qk),
                                  "evidence_kind": "CORPUS"}],
         "historical_anchor": [{"source_id": sid, "historical_position": "the synthetic draft",
                                "date_basis": "the dated heading"}],
         "research_time": RESEARCH_TIME, "origin": "P3B", "related_labels": [], "derived_from_records": [],
         "lifecycle_stage": stage, "author_role": U.AUTHOR_ROLE}
    r.update(extra)
    return r


def _profile(claim_type):
    return {"falsification_condition": "a dated source states the unbounded ratio before the bounded one",
            "validation_question": "does any dated source order the two readings?",
            "competing_hypotheses": ["the unbounded reading is a later generalization"],
            "contradicting_evidence": [{"search": "every timeline source of the label", "population": "the label's files",
                                        "method": "whole-file reading", "termination": "all files read"}],
            "temporal_scope": "the synthetic drafting period", "claim_type": claim_type,
            "evidence_level": "SINGLE-SOURCE"}


def register_records():
    return {
        L1: [_reg(L1, 1001, "OBSERVATION", "OBS-VEC", ("VERDICT-EVIDENCE-CONFLICT",), ev=("S9004", "pair_no")),
             _reg(L1, 1002, "GAP", "GAP", ("IMPORTANT-ABSENCE",), ev=("S9005", "census"), gap_status="NOT-FOUND-IN-CAPTURE"),
             _reg(L1, 1003, "SUGGESTION-RESEARCH", "SR", ("CONTRADICTION",), execution_impact="DEFER-TO-P4+"),
             _reg(L1, 1004, "SUGGESTION-METHOD", "SM", ("MEASUREMENT-PROBLEM",), execution_impact="AFFECTS-METHOD"),
             _reg(L1, 1005, "HYPOTHESIS", "HYP", ("CONTRADICTION",), "TEST-DEFINED", ev=("S9003", "contra"),
                  **_profile("HISTORICAL"), discriminating_evidence=["a dated draft with the bounded reading"]),
             _reg(L1, 1006, "STRUCTURE-CANDIDATE", "SC", ("MATHEMATICAL-STRUCTURE",), "TEST-DEFINED",
                  **_profile("STRUCTURAL")),
             _reg(L1, 1007, "SCHEMA-LIMITATION", "SL", ("TYPE-DRIFT",)),
             _reg(L1, 1008, "METHODOLOGICAL-DEFICIENCY", "MD", ("HINDSIGHT-RISK",), ev=("S9004", "rest"),
                  execution_impact="AFFECTS-METHOD")],
        L2: [_reg(L2, 2001, "OBSERVATION", "OBS2", ("HIDDEN-DISTINCTION",), ev=("S9021", "two"))],
        L3: [_reg(L3, 3001, "GAP", "GAP-HUB", ("IMPORTANT-ABSENCE",), ev=("S9030", "formal"),
                  gap_status="NOT-FOUND-LOAD-ESCALATED")],
        L4: [_reg(L4, 4001, "GAP", "GAP-CENSUS", ("IMPORTANT-ABSENCE",), ev=("S9040", "gov"),
                  gap_status="NOT-FOUND-AFTER-CENSUS")],
    }


def _gap(lab, n, sid, key, dim, via):
    return {"run_id": RUN7, "batch_id": OB, "contract_sha256": contract_sha(), "model_id": MODEL_ID,
            "generation_parameters": "default", "gap_id": f"{RUN7}:{OB}:G{n}", "working_label": lab, "source_id": sid,
            "anchor": "§1 rh heading", "quote": quote(sid, key), "what_p1_missed": "the definition sentence", "dimension": dim,
            "found_via": via}


def gap_records():
    return {L1: [_gap(L1, 1001, "S9002", "found", DIM_A, "STAGE-2")],
            L2: [_gap(L2, 2001, "S9020", "first", None, "STEP-1-READING")],
            L3: [_gap(L3, 3001, "S9030", "formal", None, "STEP-1-READING")], L4: []}


# ---------------------------------------------------------------------------------------------------- reading runs
FACT_QUOTE = {("S9001", "TIMELINE"): "bait", ("S9001", "BIRTH"): "first", ("S9001", "DEPENDENCY"): "dep",
              ("S9002", "TIMELINE"): "ext", ("S9002", "ABSENCE"): "found", ("S9002", "DEPENDENCY"): "edge",
              ("S9003", "TIMELINE"): "contra", ("S9003", "CONTRADICTION"): "contra",
              ("S9004", "TIMELINE"): "rest",
              ("S9005", "TIMELINE"): "retract", ("S9005", "LIFECYCLE"): "super", ("S9005", "CENSUS"): "census",
              ("S9020", "TIMELINE"): "first", ("S9020", "BIRTH"): "first",
              ("S9021", "TIMELINE"): "narrow", ("S9021", "TWO-CONCEPT"): "two",
              ("S9022", "TIMELINE"): "nc",
              ("S9030", "TIMELINE"): "formal", ("S9030", "BIRTH"): "formal",
              ("S9031", "TIMELINE"): "rest",
              ("S9040", "TIMELINE"): "gov", ("S9040", "BIRTH"): "gov"}


def _fact_fields(cl, obj):
    k, f = cl["kind"], dict(cl["fields"])
    if k == "TIMELINE":
        f["change_candidate"] = next(p["change_vs_previous"] for p in obj["timeline"] if p["source_id"] == cl["source"])
    elif k == "CONTRADICTION" and "contradicts_source" not in f:
        f["contradicts_source"] = next(e["contradicts"] for e in obj["timeline_summary"]["contradicted_by"]
                                       if e["source_id"] == cl["source"])
    elif k == "TWO-CONCEPT":
        f["concepts"] = "a window integral / a ranking score"
    return f


def reading_records(plan, objects, slices, cont):
    """The ideal file-reading records per reading run: one per permitted file; facts generated from the verifier's own
    claim enumeration (one fact per (source, kind, fields), quoted from page 1 of the source), pair checks per
    PAIR_CHECKS; decided binaries NOT-CONSUMED; the partially read file READ-PARTIAL."""
    reg = U.load_frozen_contract(CR)[0]
    out = {}
    for lab, L in plan["labels"].items():
        reading = [r for r, d in L["runs"].items() if d["role"] in ("UNIT", "SINGLE")]
        owner = {s: r for r in reading for s in L["runs"][r]["files"]}
        recs = {r: {s: {"source_id": s, "reading_state": "WHOLE-FILE", "facts": [], "pair_evidence_checks": []}
                    for s in L["runs"][r]["files"]} for r in reading}
        for s, r in owner.items():
            if FILES[s].get("binary"):
                recs[r][s]["reading_state"] = "NOT-CONSUMED"
            elif s in PARTIAL_PAGES:
                recs[r][s]["reading_state"] = "READ-PARTIAL"
        o = objects.get(lab)
        n = 0
        for cl in (U.claims(reg, o) if o else []):
            s = cl["source"]
            rec = recs[owner[s]][s]
            fields = _fact_fields(cl, o)
            if any(f["kind"] == cl["kind"] and all(f.get(k) == v for k, v in fields.items()) for f in rec["facts"]):
                continue
            n += 1
            rec["facts"].append(dict({"fact_id": f"f{n:02d}", "kind": cl["kind"],
                                      "quote": quote(s, FACT_QUOTE[(s, cl["kind"])])}, **fields))
        for p in slices[lab]["p3a_pairs"]:
            for s in sorted(set(U.SID.findall(p["what_says_this"])) & set(L["files"])):
                sup, qk = PAIR_CHECKS[(p["pair_id"], s)]
                ck = {"pair_id": p["pair_id"], "supports": sup}
                if qk:
                    ck["quote"] = quote(s, qk)
                recs[owner[s]][s]["pair_evidence_checks"].append(ck)
        for r in reading:
            out[r] = [recs[r][s] for s in sorted(recs[r])]
    return out


def ideal_reads(plan, cont):
    """{run: [(sid, page, step)]}: every page of every text file of the run, except PARTIAL_PAGES and never a decided
    binary; step 1 for row-only files, 7 for stage-2 hit files; a hub label reads at step 1 only (v1.7 §11.4)."""
    out = {}
    for lab, L in plan["labels"].items():
        hub = FRAME[lab]["hub"]
        for r, d in L["runs"].items():
            if d["role"] == "SYNTHESIS":
                continue
            reads = []
            for s in sorted(d["files"]):
                if FILES[s].get("binary"):
                    continue
                pages = PARTIAL_PAGES.get(s) or range(1, len(r5.byte_pages(cont[s])) + 1)
                step = 1 if (hub or s in STEP1) else 7
                reads += [(s, k, step) for k in pages]
            out[r] = reads
    return out


# ---------------------------------------------------------------------------------------------------- the state
def build_state():
    """The complete deterministic rehearsal state (pure data)."""
    fm = files_meta()
    cont = contents()
    slices = {lab: slice_obj(lab, fm) for lab in LABELS}
    plan = U.plan_derive_v7(OB, LABELS, slices, cont, fm, decisions())
    objects = {lab: OBJECT_BUILDERS[lab](slices[lab]) for lab in LABELS if lab in OBJECT_BUILDERS}
    st = {"batch": OB, "labels": list(LABELS), "files_meta": fm, "hubs": hubs(), "holdout_sets": HOLDOUT_SETS,
          "contents": cont, "slices": slices, "plan": plan, "objects": objects,
          "register": register_records(), "gaps": gap_records(), "decisions_doc": binary_decisions_doc(cont)}
    st["records"] = reading_records(plan, objects, slices, cont)
    st["reads"] = ideal_reads(plan, cont)
    return st


def run_outputs(st):
    """{run: {relpath: text}} — the files each planned run writes (R7 write sets: reading runs the records; final runs
    objects / register / p1-gap; a SINGLE run both)."""
    out = {}
    for lab, L in st["plan"]["labels"].items():
        for run, d in L["runs"].items():
            files = {}
            if d["role"] in ("UNIT", "SINGLE"):
                files[f"{U.LEDGER}/{run}/file-reading-records.jsonl"] = "".join(
                    json.dumps(x, sort_keys=True, ensure_ascii=False) + "\n" for x in st["records"][run])
            if d["role"] in ("SYNTHESIS", "SINGLE"):
                files[f"{U.LEDGER}/{run}/objects.jsonl"] = json.dumps(st["objects"][lab], sort_keys=True,
                                                                       ensure_ascii=False) + "\n"
                files[f"{U.LEDGER}/{run}/register.jsonl"] = "".join(
                    json.dumps(x, sort_keys=True, ensure_ascii=False) + "\n" for x in st["register"].get(lab, []))
                files[f"{U.LEDGER}/{run}/p1-gap.jsonl"] = "".join(
                    json.dumps(x, sort_keys=True, ensure_ascii=False) + "\n" for x in st["gaps"].get(lab, []))
            out[run] = files
    return out


# ---------------------------------------------------------------------------------------------------- materialize
def _put(root, rel, data):
    p = os.path.join(root, rel)
    os.makedirs(os.path.dirname(p), exist_ok=True)
    with open(p, "wb") as f:
        f.write(data if isinstance(data, bytes) else data.encode("utf-8"))
    return p


def manifest_lines(st, reader_abs=READER_ABS, commit=COMMIT, header_extra=None, entry_extra=None):
    slice_sha = {lab: U.sha(U.canon(st["slices"][lab])) for lab in st["labels"]}
    s2 = sum(len(st["contents"].get(s, b"")) for lab in st["labels"] for s in st["slices"][lab]["stage2_files"])
    s1 = sum(len(st["contents"].get(s, b"")) for lab in st["labels"] for s in st["slices"][lab]["source_tracks"])
    entry = {"batch_id": OB, "run_id": RUN7, "tier": "U", "hub_batch": False, "labels": st["labels"],
             "checklist": sum(1 for l in st["labels"] if st["slices"][l]["in_checklist"]),
             "in_checklist": {l: st["slices"][l]["in_checklist"] for l in st["labels"]},
             "weights": {l: 1 for l in st["labels"]},
             "predicted": {"dispositions": 8, "stage2_bytes": s2, "stage1_bytes": s1}, "slice_sha256": slice_sha,
             "contract_sha256": contract_sha(), "input_manifest_sha256": IMS,
             "r7_plan_sha256": U.sha(U.canon(st["plan"])), "legacy_ledger_sha256": hashlib.sha256().hexdigest(),
             "legacy_dirs": []}
    entry.update(entry_extra or {})
    body = c.canon(entry) + "\n"
    hdr = {"artifact": PREP.MANIFEST, "output_sha256": c.sha256_bytes(body.encode("utf-8")), "fixture": True,
           "rehearsal": "R2a synthetic batch (G-LOG-0110 §5)",
           "contract": {"revision": 7, "sha256": U.ADDENDUM_SHA256, "path": U.ADDENDUM_PATH},
           "r7_reader_abs": reader_abs, "r7_activation_commit": commit,
           "r7_binary_decisions_sha256": U.sha(st["decisions_doc"]), "r7_binary_decisions_authority": AUTHORITY}
    hdr.update(header_extra or {})
    return c.canon({"header": hdr}) + "\n" + body


def materialize_inputs(root, st, reader_abs=READER_ABS, commit=COMMIT, header_extra=None, entry_extra=None):
    """Write the pre-dispatch inputs of the rehearsal batch under `root` (an isolated, non-production root): the frozen
    contract texts (copied byte-identically), slices, SLICE-VIEWs, the R7 plan, the BINARY-DECISIONS artifact and the
    manifest. Returns the written relative paths."""
    out = []
    for rel in (U.REV3_CONTRACT_PATH, U.ADDENDUM_PATH):
        with open(os.path.join(CR, rel), "rb") as f:
            out.append(_put(root, rel, f.read()))
    for lab in st["labels"]:
        text = U.canon(st["slices"][lab]).decode("utf-8")
        out.append(_put(root, f"{PREP.SLICE_ROOT}/{OB}/{lab}.json", text + "\n"))
        out.append(_put(root, f"{PREP.SLICE_ROOT}/{OB}/{lab}.view.txt", U.slice_view(text)))
    out.append(_put(root, f"{PREP.SLICE_ROOT}/{OB}.R7-PLAN.json", U.canon(st["plan"])))
    out.append(_put(root, U.BINARY_DECISIONS_PATH, st["decisions_doc"]))
    out.append(_put(root, PREP.MANIFEST, manifest_lines(st, reader_abs, commit, header_extra, entry_extra)))
    return [os.path.relpath(p, root) for p in out]


def shape(st):
    """Batch shape (counts only; no content): labels, runs by role, files, pages."""
    roles = collections.Counter(role for _, (lab, role, _) in U.run_owner(st["plan"]).items())
    paths = {lab: L["path"] for lab, L in st["plan"]["labels"].items()}
    pages = {s: len(r5.byte_pages(b)) for s, b in st["contents"].items() if not r5.is_binary(b)}
    return {"labels": len(st["labels"]), "paths": paths, "runs": dict(sorted(roles.items())),
            "files": len(st["contents"]), "binary_files": sum(1 for b in st["contents"].values() if r5.is_binary(b)),
            "text_pages": sum(pages.values()), "pages_per_file": dict(sorted(pages.items())),
            "reads": sum(len(v) for v in st["reads"].values())}


if __name__ == "__main__":
    print(json.dumps(shape(build_state()), indent=1, sort_keys=True))
