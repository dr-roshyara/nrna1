#!/usr/bin/env python3
"""R7 VERIFIER — a COMPOSER OF PREDICATES, not a source of truth (frozen addendum v2.3 §0, §10; DR-13, DR-15).

It evaluates the four batch predicates in their bounded contexts — U (Universe), W (Witness), E (Evidence), R
(Reconstruction) — and composes them by the strong-Kleene conjunction: BATCH-FAIL if any is F; otherwise
BATCH-UNDETERMINED if any is U; otherwise BATCH-PASS. It contains no epistemic rule of its own. It never emits a bare
PASS and never a statistics or programme verdict (STATISTICS-* comes only from p3b_s5_r7_stats.estimate_v7;
PROGRAM-ACCEPTED := ∀b BATCH-PASS(b) ∧ STATISTICS-VALID is a mechanical precondition for, never the act of, governance
acceptance). Its resolver reads are integrity-verification operations only; they create no Evidence, Reconstruction or
Theory object. Called by p3b_s5_verify.verify for contract revision 7.
"""
import importlib.util
import json
import os
import sys

_HERE = os.path.dirname(os.path.abspath(__file__))
CR = os.path.dirname(_HERE)
if _HERE not in sys.path:
    sys.path.insert(0, _HERE)
import p3b_s5_r7_counters as EVC  # noqa: E402  (one shared instance: report `evaluated`, G-LOG-0110 H4)


def _load(name):
    s = importlib.util.spec_from_file_location(name, os.path.join(_HERE, name + ".py"))
    m = importlib.util.module_from_spec(s)
    s.loader.exec_module(m)
    return m


U = _load("p3b_s5_r7_universe")
W = _load("p3b_s5_r7_witness")
E = _load("p3b_s5_r7_evidence")
C = _load("p3b_s5_r7_reconstruction")
LEDGER = U.LEDGER
DEFAULT_ARCHIVE = os.path.expanduser("~/knowledgeos-witness-archive")


def compose(values):
    """Strong-Kleene conjunction over {T, F, U}."""
    if "F" in values.values():
        return "BATCH-FAIL"
    if "U" in values.values():
        return "BATCH-UNDETERMINED"
    return "BATCH-PASS"


def program_accepted(batch_verdicts, statistics_verdict):
    """PROGRAM-ACCEPTED := (∀ b ∈ Batches(frame): BATCH-PASS(b)) ∧ STATISTICS-VALID — a mechanical precondition for,
    never the act of, governance acceptance (a human act recorded in the governance log)."""
    return bool(batch_verdicts) and all(v == "BATCH-PASS" for v in batch_verdicts.values()) \
        and statistics_verdict == "STATISTICS-VALID"


def _value(fails, undetermined=False):
    return "F" if fails else ("U" if undetermined else "T")


class MalformedToolArtifact(OSError):
    """H3 parse robustness (G-LOG-0110): a tool artifact (plan, INPUT-MANIFESTS, R7-PROVENANCE, WITNESS-DIGESTS,
    READ-LOG) that does not parse is an integrity refusal (class S), surfaced through the verifier's refusal path
    (main catches OSError) — never a retirable BATCH-FAIL and never a raw exception."""


def _tool_refusal(path, why):
    return MalformedToolArtifact(f"tool artifact {os.path.basename(path)} does not parse ({why})")


def _jl(path):
    """A TOOL-written JSONL artifact: every line a JSON object, UTF-8; anything else is a refusal (class S)."""
    if not path or not os.path.isfile(path):
        return None
    try:
        with open(path, encoding="utf-8") as f:
            out = [json.loads(x) for x in f if x.strip()]
    except json.JSONDecodeError as e:
        raise _tool_refusal(path, e.msg) from None
    except UnicodeDecodeError:
        raise _tool_refusal(path, "not UTF-8") from None
    if any(not isinstance(x, dict) for x in out):
        raise _tool_refusal(path, "a line is not a JSON object")
    return out


def _js(path):
    """A TOOL-written JSON artifact: a JSON object, UTF-8; anything else is a refusal (class S)."""
    if not path or not os.path.isfile(path):
        return None
    try:
        with open(path, encoding="utf-8") as f:
            out = json.load(f)
    except json.JSONDecodeError as e:
        raise _tool_refusal(path, e.msg) from None
    except UnicodeDecodeError:
        raise _tool_refusal(path, "not UTF-8") from None
    if not isinstance(out, dict):
        raise _tool_refusal(path, "not a JSON object")
    return out


class _DuplicateKey(ValueError):
    pass


def _no_dup(pairs):
    out = {}
    for k, v in pairs:
        if k in out:
            raise _DuplicateKey(k)
        out[k] = v
    return out


class _NonFinite(ValueError):
    pass


def _no_nonfinite(name):
    """json parse_constant: NaN, Infinity and -Infinity are not JSON values of an agent line (C3; §3.5 ALL ·
    (line format))."""
    raise _NonFinite(name)


def _jl_agent(path, F, tag):
    """H3: an AGENT-authored JSONL file; a line that does not parse (JSON or UTF-8) is a coded failure (F), never an
    exception. Non-object lines are returned and reported by E.record_violations. B3 (G1.5 row 8, G-LOG-0111): a key
    that occurs twice in any object of a line is a [PARSE] failure too (no last-wins); the line is dropped. C3
    (G-LOG-0110/0111; §3.5 ALL · (line format)): NaN / Infinity / -Infinity is a [PARSE] failure; the line is dropped."""
    if not path or not os.path.isfile(path):
        return None
    out = []
    with open(path, "rb") as f:
        for n, raw in enumerate(f, 1):
            if not raw.strip():
                continue
            EVC.add("E.agent_lines_parsed")
            try:
                out.append(json.loads(raw.decode("utf-8"), object_pairs_hook=_no_dup, parse_constant=_no_nonfinite))
            except _DuplicateKey:
                F.append(f"{tag} line {n}: duplicate key [PARSE]")
            except _NonFinite:
                F.append(f"{tag} line {n}: NaN or Infinity [PARSE]")
            except UnicodeDecodeError:
                F.append(f"{tag} line {n}: not UTF-8 [PARSE]")
            except json.JSONDecodeError:
                F.append(f"{tag} line {n}: malformed JSON [PARSE]")
    return out


def verify_r7(batch, root, mhdr, entry, labels, slices, objs, reg_records, gap_records, resolver_factory, files_meta,
              logical, quarantine_hits=None, holdout_tokens=(), corpus_tokens=(), archive_root=None,
              slice_root="_batch_input_r2/s5"):
    """-> {"verdict", "predicates": {U,W,E,R}, "failures": {U,W,E,R: [...]}, "reads", "coverage_by_label"}."""
    FU, FW, FE, FR = [], [], [], []
    w_undetermined = False
    # ------------------------------------------------------------ Universe
    FU += U.revision_violations(mhdr)
    reg, cons, cf = U.load_frozen_contract(CR)
    FU += cf + U.consumer_violations(reg, cons)
    need = sorted({s for lab in labels if lab in slices for s in U.r6.slice_required(slices[lab])[0]})
    contents = resolver_factory().read_many(need) if need else {}                  # integrity read (not evidence)
    braw = None                                                                     # v2.6-DC3 (G-LOG-0099)
    if mhdr.get("r7_binary_decisions_sha256") is not None:            # read only when the manifest header binds it
        bpath = logical(root, U.BINARY_DECISIONS_PATH)
        braw = open(bpath, "rb").read() if bpath and os.path.isfile(bpath) else None
    decisions, brecs, bf = U.binary_decisions(braw, mhdr.get("r7_binary_decisions_sha256"),
                                              mhdr.get("r7_binary_decisions_authority"))
    FU += bf
    FU += U.binary_decision_integrity(brecs, contents, set(need))   # agreement with the resolver bytes; missing ones
    derived = U.plan_derive_v7(batch, [l for l in labels if l in slices], slices, contents, files_meta, decisions)
    declared = _js(logical(root, f"{slice_root}/{batch}.R7-PLAN.json"))
    FU += U.plan_violations(declared, derived, entry.get("r7_plan_sha256"))
    owners = U.run_owner(derived)
    ldir = os.path.join(root, LEDGER)
    FU += U.namespace_violations(ldir, batch, set(owners), entry.get("legacy_ledger_sha256"), entry.get("legacy_dirs") or [])
    committed_m = _js(os.path.join(ldir, f"{batch}-R7", "INPUT-MANIFESTS.json")) or {}
    for run in sorted(owners):
        m = committed_m.get(run)
        if m is None:
            FU.append(f"R7-U inputs: no frozen input manifest for planned run {run}")
            continue
        FU += U.input_manifest_violations(m, derived, batch, slice_root)
        want = U.input_manifest(root, batch, slice_root, derived, run, m.get("persisted_outputs") or "ALLOWED")
        if want is not None and [(e["category"], e["path"]) for e in want["entries"]] != \
                [(e.get("category"), e.get("path")) for e in m.get("entries") or []]:
            FU.append(f"R7-U inputs {run}: the frozen input manifest ≠ the Universe derivation of I(run)")
        for e in m.get("entries") or []:
            EVC.add("U.input_manifest_entries")
            p = os.path.join(root, e.get("path") or "")
            if not os.path.isfile(p):          # RC-03 (G-LOG-0092): an absent file is a failed check, never a skipped one
                FU.append(f"R7-U inputs {run}: {e.get('path')} missing at verification (frozen-integrity failure)")
            elif U.fsha(p) != e.get("sha256"):
                FU.append(f"R7-U inputs {run}: {e.get('path')} bytes ≠ the frozen manifest sha256 (frozen-integrity failure)")
    for lab in sorted({o[0] for o in owners.values()}):                 # v2.7 EG-2: every read label's SLICE-VIEW
        sp, vp = os.path.join(root, slice_root, batch, f"{lab}.json"), os.path.join(root, slice_root, batch, f"{lab}.view.txt")
        st_ = open(sp, encoding="utf-8").read().rstrip("\n") if os.path.isfile(sp) else None
        vt_ = open(vp, encoding="utf-8").read() if os.path.isfile(vp) else None
        if st_ is not None:
            EVC.add("U.slice_views")
            FU += U.slice_view_violations(st_, vt_, f"{batch}/{lab}")
    by_obj = {o.get("working_label"): o for o in objs}
    for o in objs:
        s1k = U.stage1_ledger_keys(slices.get(o.get("working_label")) or {}, o.get("working_label"))   # H3 (row 23)
        FU += U.validation_violations(o) + U.typing_violations(reg, o, stage1_keys=s1k) + U.meta_violations(reg, o)
    for r in reg_records:                              # B3 (G-LOG-0111): G1.5 rows 7a, 31b, 32a-e, 34 (register)
        FU += U.register_violations(r, f"{batch}-R7", batch)
    for g in gap_records:                              # B3: G1.5 row 34 (P1-gap generation_parameters); C3: §3.5
        glab = g.get("working_label")                  # GAP · source_id, GAP · dimension (the label's slice DIMENSIONs)
        FU += U.gap_violations(g, U.slice_dimensions(slices.get(glab) if isinstance(glab, str) else None))
    # ------------------------------------------------------------ Witness
    arch = os.path.join(archive_root or mhdr.get("r7_archive") or DEFAULT_ARCHIVE, batch)
    main_path, sub_dir, tr_dir = os.path.join(arch, "main.jsonl"), os.path.join(arch, "subagents"), os.path.join(arch, "tool-results")
    reads, stages = [], {}
    if not os.path.isfile(main_path):
        w_undetermined = True                                                     # UNVERIFIABLE-WITNESS: W = U
        wres = {"reads": [], "records": [], "stages": {}, "failures": [], "agents": {}}
    else:
        declared_st = _jl(os.path.join(ldir, f"{batch}-R7", "R7-PROVENANCE.jsonl"))
        wres = W.witness(batch, derived, main_path, sub_dir, tr_dir, mhdr.get("r7_reader_abs"), mhdr.get("r7_activation_commit"),
                         committed_m, root, contents, holdout_tokens, corpus_tokens, declared_st)
        FW += wres["failures"]
        reads, stages = wres["reads"], wres["stages"]
        wb = W.witness_bytes(wres["records"])
        agents = [a["agent_id"] for a in wres["agents"].values()]
        dg = W.digests(main_path, sub_dir, agents, wb)
        adir = os.path.join(ldir, f"{batch}-R7")
        cw = open(os.path.join(adir, "WITNESS.jsonl"), "rb").read() if os.path.isfile(os.path.join(adir, "WITNESS.jsonl")) else None
        cd = _js(os.path.join(adir, "WITNESS-DIGESTS.json"))
        EVC.add("W.w7_freeze_comparisons", 2)
        if cw != wb:
            FW.append("R7-W W7: the committed WITNESS.jsonl ≠ the witness re-derived from the archive")
        if cd != dg:
            FW.append("R7-W W7: the committed WITNESS-DIGESTS.json ≠ the digests of the archive and extractor")
        if any(L["path"] == "DECOMPOSED" for L in derived["labels"].values()):
            ub = open(os.path.join(adir, "WITNESS-UNIT.jsonl"), "rb").read() if os.path.isfile(os.path.join(adir, "WITNESS-UNIT.jsonl")) else None
            ud = _js(os.path.join(adir, "WITNESS-UNIT-DIGESTS.json"))
            if ub is None or ud is None:
                FW.append("R7-W W7: the unit-validation witness freeze is missing")
            else:
                EVC.add("W.w7_freeze_comparisons")
                FW += W.monotonicity_violations(ub, wb, ud, dg)
    # ------------------------------------------------------------ Evidence + Reconstruction (per label)
    cov = E.coverage(reads)
    cov_by_label = {}
    binary_decided = {}                               # v2.6-DC3: conforming decided binaries per label (G-04 coverage)
    claim_matches = {}                                # H1(c): {label: {claim id: [run, source, fact_id]}} for audit
    derived_pos = {}                                  # v2.9 D-5: {label: C.derived_positions(...)} for audit
    anchored_quotes = {}                              # v2.9 rows 11 / 11b: {label: anchored-quote paths of the object}
    anchoring_open = {}                               # B4 review 1: {label: paths whose anchoring is open (W = U)}
    RU = []                                           # B4 review 1: anchoring-dependent R hits under W = U (value U)
    all_logs = []
    for run in owners:
        all_logs += _jl(logical(root, f"{LEDGER}/{run}/READ-LOG.jsonl")) or []
    refusals = sum(1 for r in wres["records"] if r.get("kind") == "refused")
    FE += E.readlog_violations(reads, all_logs, refusals)
    reg_by, gap_by = {}, {}
    for r in reg_records:
        reg_by.setdefault(r.get("working_label"), []).append(r)
    for g in gap_records:
        gap_by.setdefault(g.get("working_label"), []).append(g)
    for lab, L in sorted(derived["labels"].items()):
        obj = by_obj.get(lab)
        if obj is None:
            FR.append(f"R7-R {lab}: no object in the assembled batch")
            continue
        runs = {r: d["role"] for r, d in L["runs"].items()}
        reading = {r for r, role in runs.items() if role in ("UNIT", "SINGLE")}
        final = next((r for r, role in runs.items() if role in ("SYNTHESIS", "SINGLE")), None)
        rows = set(L["row_sources"])
        claims = U.claims(reg, obj)
        final_records = [obj] + reg_by.get(lab, []) + gap_by.get(lab, [])
        if w_undetermined:                       # B4 review 1: W = U, anchoring cannot be evaluated — the six
            aq = E.location_paths(obj)           # locations are stripped for the definite (F) tests and their
            anchoring_open[lab] = set(aq)        # anchoring-dependent hits go to the undetermined channel (U)
        else:
            aq = E.anchored_quote_paths(obj, contents, reads, reading)   # v2.9 G1.5 rows 11 / 11b (G-LOG-0111)
            anchoring_open[lab] = set()
        anchored_quotes[lab] = aq                                        # G-12 (row 11b) strips only these
        FR += C.s3_violations(final_records, lab, final or f"{batch}-R7", batch, quarantine_hits, None, layer_a={0},
                              anchored={0: aq})
        RU += C.s3_anchoring_undetermined(obj, lab, final or f"{batch}-R7", batch, aq, anchoring_open[lab])
        FR += C.edge_and_s2_violations(obj, rows)
        FR += C.summary_violations(obj, files_meta) + C.lifecycle_violations(obj, files_meta)
        derived_pos[lab] = C.derived_positions(obj, files_meta)          # v2.9 D-5 / row 22: verifier-derived, reported
        if L["path"] != "EMPTY" and obj.get("author_role") != U.AUTHOR_ROLE \
                and obj.get("author_role") == U.annex_e_constants()[0]:   # B3 row 34: the Annex E role is tool-only
            FU.append(f"R7-U {lab}: the Annex E EMPTY-object author_role on a label whose plan path is not EMPTY "
                      f"(row 34)")
        if L["path"] == "EMPTY":
            FR += C.empty_violations(obj, claims)
            continue
        records_by_run, states = {}, {}
        for run in sorted(reading):
            recs = _jl_agent(logical(root, f"{LEDGER}/{run}/file-reading-records.jsonl"), FE,       # H3: agent file
                             f"R7-E {run}: file-reading-records.jsonl") or []
            FE += E.record_violations(run, set(L["runs"][run]["files"]), recs, cov, contents, reads)
            records_by_run[run] = E._well_formed_records(recs)          # downstream (facts, S1) sees objects only
            for x in records_by_run[run]:
                if x.get("source_id") in set(L["runs"][run]["files"]):
                    states[x["source_id"]] = x.get("reading_state")
        cov_by_label[lab] = {s: {"complete": v["complete"], "have": v["have"], "n": v["n"], "bad": 0}
                             for (r, s), v in cov.items() if r in reading}
        idx = E.facts_index(records_by_run, contents, reads)
        FE += E.claim_violations(claims, idx, states, cov, reading, lab,                # H1(c): verifier-side search
                                 matches=claim_matches.setdefault(lab, {}))
        FE += E.quote_violations(obj, contents, reads, reading)
        s2f = set() if slices[lab].get("hub") else set(slices[lab].get("stage2_files") or [])     # AF-1 (G-LOG-0101)
        bdF, b_ok, b_fh = E.binary_decision_violations(obj, L.get("binary_decisions") or {}, states, reads, reading, claims,
                                                       s2f)
        FE += bdF
        binary_decided[lab] = sorted(b_ok)
        FE += E.reading_rule_violations(obj, states, claims, frozenset(b_fh))
        FE += E.census_violations(obj, states, cov, idx, reading, frozenset(b_fh))
        FE += E.rejected_by_violations(obj, states, cov, reading)                  # v2.9 G1.5 row 19: direct check
        all_recs = [x for rs in records_by_run.values() for x in rs]
        FR += C.s1_violations(slices[lab].get("p3a_pairs") or [], lab, set(L["files"]), all_recs, contents, obj, reg_by.get(lab, []))
    if w_undetermined:
        # Evidence is derived from the witness: without it, E cannot be evaluated (U), never F from absent reads
        FE = []
    preds = {"U": _value(FU), "W": _value(FW, w_undetermined), "E": _value(FE, w_undetermined), "R": _value(FR, bool(RU))}
    if w_undetermined:
        FW.append("R7-W UNVERIFIABLE-WITNESS: the transcript archive is absent (W = U; E = U)")
    return {"verdict": compose(preds), "predicates": preds, "failures": {"U": FU, "W": FW, "E": FE, "R": FR},
            "reads": reads, "coverage_by_label": cov_by_label, "stages": stages, "binary_decided": binary_decided,
            "claim_matches": claim_matches, "derived_positions": derived_pos, "anchored_quotes": anchored_quotes,
            "anchoring_open": anchoring_open, "undetermined": RU}
