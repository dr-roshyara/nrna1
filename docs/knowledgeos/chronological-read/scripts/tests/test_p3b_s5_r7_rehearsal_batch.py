#!/usr/bin/env python3
"""R2a (G-LOG-0110: package v4.1 §5 rehearsal design, §3a constraints): the SYNTHETIC rehearsal batch OB9100
(audit-p3b/rehearsal/rehearsal_batch.py) through the REAL R7 verifier (p3b_s5_verify.verify, contract revision 7).

(a) the ideal agent outputs reach BATCH-PASS (U = W = E = R = T, no failure);
(b) every `evaluated` counter (p3b_s5_r7_counters.CHECKS) is > 0 except the justified exception set ZERO_BY_CONSTRUCTION
    (asserted EXACTLY), and every package v4.1 §5 coverage item is present in the batch (COVERAGE.md maps item →
    label / run / file → counter id(s) → test);
(c) negative controls: for each canary failure family F1–F13 (audit-p3b/canary-diag/DIAG-A.md §1) ONE mutation of the
    ideal outputs reproduces that family's v2.9 failure code, and the batch's cause class (frozen mapping, EG6-SPEC-A-v2
    §3, as extended by addendum §2.8b) is the pre-registered one — the checks are live on this batch.
Plus the S1-NO path (VERDICT-EVIDENCE-CONFLICT register record + OTHER escalation) and the allowed-mention variant.

Execution record: synthetic harness transcripts (r7_harness_fixture) built from the batch's ideal reads (a decided
binary is never read; the READ-PARTIAL file only on its first two pages); the assembly by the REAL orchestrator tool
(p3b_s5_r7_orchestrate.assemble, incl. the Annex E EMPTY object) inside the ASSEMBLED marker; the witness freezes and a
tool-written R7-PROVENANCE.jsonl. The common module's 02-FILES rows, hub list, hold-out sets and resolver are replaced
by the batch's synthetic ones for the duration of a verify() call. No corpus, no reader process, no repository write
(temp dirs only). Messages carry rh- labels and S90xx ids only (synthetic).
  cd scripts/tests && PYTHONPATH=.:.. python3 -m unittest test_p3b_s5_r7_rehearsal_batch
"""
import contextlib
import copy
import hashlib
import importlib.util
import json
import os
import re
import shutil
import sys
import tempfile
import unittest

HERE = os.path.dirname(os.path.abspath(__file__))
SCRIPTS = os.path.dirname(HERE)
CR = os.path.dirname(SCRIPTS)
sys.path.insert(0, HERE)
sys.path.insert(0, SCRIPTS)
sys.path.insert(0, os.path.join(CR, "audit-p3b", "rehearsal"))
import rehearsal_batch as RB                        # noqa: E402
import r7_harness_fixture as hf                     # noqa: E402
import r7_execution_fixture as xf                   # noqa: E402
import p3b_s5_r7_universe as U                      # noqa: E402
import p3b_s5_r7_witness as W                       # noqa: E402
import p3b_s5_r7_counters as EVC                    # noqa: E402
import p3b_s5_ops_lib as ops                        # noqa: E402


def _load(name):
    s = importlib.util.spec_from_file_location(name, os.path.join(SCRIPTS, name + ".py"))
    m = importlib.util.module_from_spec(s)
    s.loader.exec_module(m)
    return m


V = _load("p3b_s5_verify")                          # the production verifier (shared common instance)
O = _load("p3b_s5_r7_orchestrate")                  # the production orchestrator tool (assemble)
c = ops.load_common()
assert V.c is c and O.c is c, "the verifier, the orchestrator and the test must share one common instance"
r5 = U.r5
OB, SLICE_ROOT = RB.OB, V.prep.SLICE_ROOT
L1, L2, L3, L4, L5 = RB.LABELS

# Counters that are 0 BY CONSTRUCTION in a BATCH-PASS batch (justified in COVERAGE.md §3):
ZERO_BY_CONSTRUCTION = frozenset({
    "E.layer_a_quotes_open",       # counted only when the witness archive is absent (W = U): never in a PASS
    "V.u_channel_notes",           # notes of the undetermined channel exist only under W = U: never in a PASS
    "R.s1_pair_checks.OTHER",      # an off-scale `supports` is always a failure (R7-R S1 … off-scale)
    "U.register.OTHER",            # an off-scale register kind is always a failure (G-05 … kind (§13.2))
})
# the 29 counters the positive control (r7_full_fixture) leaves at 0 (test_p3b_s5_r7_evaluated.POSITIVE_CONTROL_ZERO)
POSITIVE_CONTROL_ZERO = frozenset({
    "E.binary_decisions", "E.claims.census", "E.claims.contradiction", "E.claims.d4", "E.claims.d5",
    "E.claims.lifecycle", "E.layer_a_quotes_open", "E.rejected_by",
    "R.contradicted_by_relations", "R.edge_class.R1-STRUCTURAL", "R.later_candidates", "R.later_dropped",
    "R.positions.superseded", "R.precedence", "R.row20_d4", "R.s1_pair_checks.NO",
    "R.s1_pair_checks.NOT-DETERMINABLE", "R.s1_pair_checks.OTHER",
    "U.binary_decision_records", "U.register.HYPOTHESIS", "U.register.OTHER", "U.register.STRUCTURE-CANDIDATE",
    "U.register.SUGGESTION-METHOD", "U.register.SUGGESTION-RESEARCH", "U.typing_hit_key_exemptions",
    "V.hub_labels", "V.test_plans_hashed", "V.u_channel_notes", "W.w5_declared_stages",
})


# ====================================================================================================== the world
class _Resolver:
    CONTENTS = {}

    def read_many(self, sids):
        return {s: self.CONTENTS[s] for s in sids}


@contextlib.contextmanager
def world(st):
    """The batch's synthetic 02-FILES rows, hub list, hold-out sets, resolver and hold-out read counter replace the
    common module's for one verify() (restored afterwards)."""
    HF = st["holdout_sets"][1]
    saved = (c.files_meta, c.hubs, c.holdout_sets, c.dio.discovery_resolver, V.qs.count_holdout_sids, V.R7_ARCHIVE[0])
    _Resolver.CONTENTS = st["contents"]
    c.files_meta = lambda: copy.deepcopy(st["files_meta"])
    c.hubs = lambda: copy.deepcopy(st["hubs"])
    c.holdout_sets = lambda: st["holdout_sets"]
    c.dio.discovery_resolver = _Resolver
    V.qs.count_holdout_sids = lambda sids: sum(1 for s in sids if s in HF)
    try:
        yield
    finally:
        (c.files_meta, c.hubs, c.holdout_sets, c.dio.discovery_resolver, V.qs.count_holdout_sids,
         V.R7_ARCHIVE[0]) = saved


# ====================================================================================================== execution
def build(root, archive, st, outs, printed, hooks):
    """The ideal execution record (as r7_execution_fixture.build, with the batch's ideal reads): each agent Reads its
    SLICE and SLICE-VIEW (a SYNTHESIS run also its units' record files), makes the canonical reader calls of its ideal
    reads, Writes its outputs and hands back; UNITS-VALIDATED before each synthesis; ASSEMBLED / FINAL-VALIDATED print
    the real assembler's lines."""
    plan, cont = st["plan"], st["contents"]
    owners = U.run_owner(plan)
    items, agents, dispatch, manifests, tl = [], {}, {}, {}, {}
    t = 100.0

    def run_agent(run, lab, role, start):
        m = U.input_manifest(root, OB, SLICE_ROOT, plan, run)
        manifests[run] = m
        calls = []
        for e in m["entries"]:
            if e["category"] in ("SLICE", "SLICE-VIEW") or (role == "SYNTHESIS" and e["category"] == "UNIT-RECORDS"):
                with open(os.path.join(root, e["path"]), encoding="utf-8") as f:
                    calls.append(hf.read(os.path.join(root, e["path"]), hf.cat_n(f.read())))
        for s, k, step in st["reads"].get(run, []):
            out, _ = xf.reader_out(run, OB, lab, s, cont[s], k)
            calls.append(hf.bash(xf.reader_cmd(run, OB, lab, s, k, step), out))
        for rel, text in sorted((outs.get(run) or {}).items()):
            xf.put(root, rel, text)
            calls.append(hf.write(os.path.join(root, rel), text))
        calls.append(hf.handback("done"))
        if run in hooks:
            calls = hooks[run](calls)
        aid = "a" + hashlib.sha256(run.encode()).hexdigest()[:16]
        did = "toolu_" + hashlib.sha256(("d" + run).encode()).hexdigest()[:20]
        agents[run], dispatch[run] = aid, did
        items.append(hf.main_dispatch(did, xf.binding(run, OB, lab) + "\nRead only your inputs; follow the R7 contract.",
                                      start))
        hf.write_agent(archive, aid, did, calls, prompt=xf.binding(run, OB, lab), start=start + 1)
        end = hf.agent_last_t(calls, start + 1)
        items.append(hf.main_notification(aid, did, len(calls), t=end + 0.5))
        tl[run] = (start, end)
        return end
    order = sorted((0 if d["role"] in ("UNIT", "SINGLE") else 1, lab, run, d["role"])
                   for lab, L in plan["labels"].items() for run, d in L["runs"].items())
    for _, lab, run, role in [x for x in order if x[0] == 0]:
        t = run_agent(run, lab, role, t) + 2
    for _, lab, run, role in [x for x in order if x[0] == 1]:
        units = sorted(u for u, d in plan["labels"][lab]["runs"].items() if d["role"] == "UNIT")
        uprint = "".join(f"{U.fsha(os.path.join(root, U.LEDGER, u, 'file-reading-records.jsonl'))}  "
                         f"{U.LEDGER}/{u}/file-reading-records.jsonl\n" for u in units)
        items.append(hf.main_marker(f": S5-ORCH UNITS-VALIDATED batch={OB} label={lab}; sha256sum ...", uprint, t))
        t = run_agent(run, lab, role, t + 3) + 2
    items.append(hf.main_marker(f": S5-ORCH ASSEMBLED batch={OB}; python3 -B p3b_s5_r7_orchestrate.py assemble {OB}",
                                printed, t))
    items.append(hf.main_marker(f": S5-ORCH FINAL-VALIDATED batch={OB}; python3 -B p3b_s5_r7_orchestrate.py assemble "
                                f"{OB} --check", printed, t + 2))
    if "main" in hooks:
        items = hooks["main"](items)
    items.sort(key=lambda it: it["t"])
    hf.write_main(archive, items)
    return {"manifests": manifests, "agents": agents, "dispatch": dispatch, "times": tl}


def read_logs(root, st):
    """READ-LOG.jsonl per reading run, as the reader writes them: one line per witnessed page."""
    for run, (lab, role, _) in U.run_owner(st["plan"]).items():
        if role == "SYNTHESIS":
            continue
        rows = []
        for s, k, step in st["reads"].get(run, []):
            raw = st["contents"][s]
            _, rec = r5.byte_page_record(s, raw, k, hashlib.sha256(raw).hexdigest())
            rows.append({"utc": "2026-10-04T09:00:00Z", "run_id": run, "batch_id": OB, "working_label": lab,
                         "step": step, "source_ids": [s], "refused": False,
                         "bytes": {s: rec["byte_end"] - rec["byte_start"]}, "page": rec, "mode": r5.READER_MODE})
        xf.put(root, f"{U.LEDGER}/{run}/READ-LOG.jsonl", "".join(json.dumps(x, sort_keys=True) + "\n" for x in rows))


def verify(base, mutate=None, keep=None):
    """Materialize a (mutated) copy of the rehearsal state in temp dirs, execute it ideally, freeze, and run the
    PRODUCTION verifier. -> the report body (+ `_cause_classes`)."""
    st = copy.deepcopy(base)
    if mutate:
        mutate(st)
    root = tempfile.mkdtemp(prefix="r2a-root-")
    arch = tempfile.mkdtemp(prefix="r2a-arch-")
    try:
        with world(st):
            RB.materialize_inputs(root, st, header_extra=st.get("header_extra"))
            outs = RB.run_outputs(st)
            if st.get("outputs_mut"):
                st["outputs_mut"](outs)
            for files in outs.values():
                for rel, text in files.items():
                    xf.put(root, rel, text)
            asm = O.assemble(OB, root=root, analysis_date=RB.ANALYSIS_DATE, model_id=RB.MODEL_ID)
            printed = "\n".join(O.assemble_lines(asm)) + "\n"
            adir = os.path.join(arch, OB)
            info = build(root, adir, st, outs, printed, st.get("hooks") or {})
            read_logs(root, st)
            manifests = info["manifests"]
            xf.put(root, f"{U.LEDGER}/{OB}-R7/INPUT-MANIFESTS.json", json.dumps(manifests, sort_keys=True))
            wres = W.witness(OB, st["plan"], os.path.join(adir, "main.jsonl"), os.path.join(adir, "subagents"),
                             os.path.join(adir, "tool-results"), xf.READER_ABS, xf.COMMIT, manifests, root,
                             st["contents"], V.R7_SEAL_CHECK[0], V.R7_CORPUS_CHECK[0])
            wb = W.witness_bytes(wres["records"])
            aids = [a["agent_id"] for a in wres["agents"].values()]
            dg = W.digests(os.path.join(adir, "main.jsonl"), os.path.join(adir, "subagents"), aids, wb)
            units = {r for r, (lab, role, _) in U.run_owner(st["plan"]).items() if role == "UNIT"}
            unit_aids = {info["agents"][r] for r in units if r in info["agents"]}
            urecs = [r for r in wres["records"] if r.get("run") in units or r.get("agent_id") in unit_aids
                     or (r.get("kind") == "orchestrator" and r.get("marker") == "UNITS-VALIDATED")]
            udg = {"decoder_sha256": dg["decoder_sha256"], "extractor_sha256": dg["extractor_sha256"],
                   "transcripts": {k: h for k, h in dg["transcripts"].items() if any(a in k for a in unit_aids)},
                   "witness_sha256": U.sha(W.witness_bytes(urecs))}
            adr = f"{U.LEDGER}/{OB}-R7"
            xf.put(root, f"{adr}/WITNESS.jsonl", wb)
            xf.put(root, f"{adr}/WITNESS-DIGESTS.json", json.dumps(dg))
            xf.put(root, f"{adr}/WITNESS-UNIT.jsonl", W.witness_bytes(urecs))
            xf.put(root, f"{adr}/WITNESS-UNIT-DIGESTS.json", json.dumps(udg))
            prov = []                                  # the tool-written stage record (v2.9 OBJ · declared stage values)
            for lab, sv in sorted(wres["stages"].items()):
                for k, val in sorted(sv.items()):
                    if val is not None:
                        prov.append({"label": lab, "stage": k, "t": val["t_result"] if isinstance(val, dict) else val})
            xf.put(root, f"{adr}/R7-PROVENANCE.jsonl", "".join(json.dumps(x, sort_keys=True) + "\n" for x in prov))
            if st.get("post"):
                st["post"](root, adir, info)
            V.R7_ARCHIVE[0] = arch
            body, _ = V.verify(OB, root=root)
            body["_freeze_failures"] = wres["failures"]
            body["_cause_classes"] = {x: cause_class(x) for x in body["failures"]}
            if keep is not None:
                keep.update(root=root, arch=arch)
            return body
    finally:
        if keep is None:
            shutil.rmtree(root, ignore_errors=True)
            shutil.rmtree(arch, ignore_errors=True)


# ====================================================================================================== cause classes
CLASS_ORDER = ("S", "D", "H", "X", "A1", "A2", "U")    # U last: `R7-W UNVERIFIABLE-WITNESS` decides only ALONE
EMPTY_LABELS = (L5,)


def cause_class(s):
    """The frozen mechanical mapping (EG6-SPEC-A-v2 §3) as extended by addendum §2.8b; first matching row in precedence
    order S > D > H > X > A1 > A2; `R7-W UNVERIFIABLE-WITNESS` → U (alone: batch_class); an unknown string → D (fail
    closed). R3 review B1: the A1 W2 row needs the `W2` code before the run; the A1 call row covers only the W3/W4/W8
    strings under `R7-W <run> call …` (W1/W2 call strings are unregistered → D); the A2 R7-U row is `R7-U <label>: …`.
    Every R7 failure-string template is checked against the mapping by test_p3b_s5_r7_rehearsal_brief."""
    if s.startswith("QUARANTINE") or "SEAL" in s or s.startswith(("R7-W W7", "R7-E W6", "REFUSED: tool artifact")) \
            or (s.startswith("R7-W W5 batch:") and "the hash printed at the ASSEMBLED and FINAL-VALIDATED" in s):
        return "S"
    if s.startswith(("R7-U binding", "R7-U contract", "R7-U plan", "R7-U namespace", "R7-U binary decisions",
                     "SLICES ")) or re.match(r"HUB \S+: slice ", s) \
            or any(s.startswith(f"R7-R {lab}: ") for lab in EMPTY_LABELS):
        return "D"
    if re.match(r"R7-W (W1-TRANSCRIPT-MISSING|W1-TRANSCRIPT-DUPLICATE|W1-HARNESS-COUNT-MISSING|W1-COUNT-MISMATCH|"
                r"W1-PARSE|W1-CHAIN|W1-NOTIFICATION-ABSENT)", s) or re.match(r"R7-W W1 \S+: planned run was never", s) \
            or s.startswith(("R7-W W2 dispatch", "R7-W W5 batch:", "R7-U inputs", "R7-U slice view")):
        return "X"
    if re.match(r"R7-W (W1-ZERO-TOOL|W1-DECLINED|W1-NOTIFICATION-MULTIPLE)", s) \
            or re.match(r"R7-W W2 \S+: \d+ dispatches with tool effects", s) \
            or re.match(r"R7-W \S+ call \d+ \([^)]*\): W[348] ", s) or re.match(r"R7-W W5 (?!batch:)\S+: ", s):
        return "A1"
    if re.match(r"R7-U \S+: ", s) or s.startswith(("R7-E ", "R7-R ", "HUB ")) or s.split(" ", 1)[0] in (
            "G-01", "G-02", "G-04", "G-05", "G-07", "G-08", "G-09", "G-11", "G-12", "SCHEMA", "SEMANTIC", "F1", "F3",
            "D-23", "READ-COVERAGE", "AUDIT"):
        return "A2"
    if s.startswith("R7-W UNVERIFIABLE-WITNESS"):
        return "U"
    return "D"


def batch_class(failures):
    cls = [cause_class(x) for x in failures]
    return min(cls, key=CLASS_ORDER.index) if cls else None


# ====================================================================================================== state helpers
STATE, IDEAL = [None], [None]


def state():
    if STATE[0] is None:
        STATE[0] = RB.build_state()
    return STATE[0]


def ideal():
    if IDEAL[0] is None:
        IDEAL[0] = verify(state())
    return IDEAL[0]


def run_of(st, lab, role="SINGLE"):
    return sorted(r for r, (l, rl, _) in U.run_owner(st["plan"]).items() if l == lab and rl == role)[0]


def record(st, run, sid):
    return next(x for x in st["records"][run] if x["source_id"] == sid)


def reg_of(st, lab, n):
    return next(x for x in st["register"][lab] if x["rs_id"].endswith(f":{n}"))


def write_path_of(calls, name):
    return next(c_["input"]["file_path"] for c_ in calls if c_["name"] == "Write"
                and c_["input"]["file_path"].endswith("/" + name))


def insert_before_handback(make):
    """hook: insert a call (built from the run's own calls, e.g. its permitted Write paths) before the handback."""
    def hook(calls):
        return calls[:-1] + [make(calls)] + calls[-1:]
    return hook


# ====================================================================================================== (a) BATCH-PASS
class IdealOutputs(unittest.TestCase):
    def test_ideal_outputs_reach_batch_pass(self):
        body = ideal()
        self.assertEqual(body["failures"], [], [x[:200] for x in body["failures"][:12]])
        self.assertEqual(body["result"], "BATCH-PASS")
        self.assertEqual(body["predicates"], {"U": "T", "W": "T", "E": "T", "R": "T"})
        self.assertEqual(body["gates"]["R7"], "BATCH-PASS")
        self.assertEqual(body["_freeze_failures"], [])

    def test_batch_shape(self):
        sh = RB.shape(state())
        self.assertEqual(sh["labels"], 5)
        self.assertEqual(set(sh["paths"].values()), {"SINGLE", "DECOMPOSED", "EMPTY"})
        self.assertEqual(sh["runs"], {"SINGLE": 3, "SYNTHESIS": 1, "UNIT": 2})
        self.assertEqual(sh["binary_files"], 2)
        self.assertEqual(sorted(set(sh["pages_per_file"].values())), [1, 2, 3, 5, 11])   # size spread

    @staticmethod
    def data(st):
        """The JSON part of a state (bytes and the hold-out frozensets are compared / scanned separately)."""
        return U.canon({k: v for k, v in st.items() if k not in ("contents", "decisions_doc", "holdout_sets")})

    def test_deterministic(self):
        a, b = RB.build_state(), RB.build_state()
        self.assertEqual(self.data(a), self.data(b))
        self.assertEqual((a["contents"], a["decisions_doc"], a["holdout_sets"]),
                         (b["contents"], b["decisions_doc"], b["holdout_sets"]))

    def test_synthetic_only(self):
        """Every S-id is in the reserved range S9000–S9099 and every label carries the rh- prefix."""
        st = state()
        text = self.data(st).decode("utf-8") + st["decisions_doc"].decode("utf-8") + " ".join(st["holdout_sets"][1])
        self.assertTrue(all(9000 <= int(s[1:]) <= 9099 for s in U.SID.findall(text)))
        self.assertTrue(all(9000 <= int(s[1:]) <= 9099 for s in st["contents"]))
        self.assertTrue(all(l.startswith("rh-") for l in st["labels"]))
        self.assertTrue(all(l.startswith("rh-") for l in st["holdout_sets"][0]))

    def test_inputs_materialize_into_an_isolated_root(self):
        root = tempfile.mkdtemp(prefix="r2a-mat-")
        try:
            paths = RB.materialize_inputs(root, state())
            self.assertIn(f"{SLICE_ROOT}/{OB}.R7-PLAN.json", paths)
            self.assertEqual(U.fsha(os.path.join(root, f"{SLICE_ROOT}/{OB}.R7-PLAN.json")),
                             U.sha(U.canon(state()["plan"])))
            self.assertEqual(U.fsha(os.path.join(root, U.ADDENDUM_PATH)), U.ADDENDUM_SHA256)
        finally:
            shutil.rmtree(root, ignore_errors=True)


# ====================================================================================================== (b) coverage
class Coverage(unittest.TestCase):
    def test_zero_counters_are_exactly_the_justified_exceptions(self):
        ev = ideal()["evaluated"]
        self.assertEqual(list(ev), sorted(EVC.CHECKS))
        zero = {k for k, n in ev.items() if n == 0}
        self.assertEqual(sorted(zero), sorted(ZERO_BY_CONSTRUCTION))

    def test_the_positive_control_zero_counters_are_exercised(self):
        ev = ideal()["evaluated"]
        for k in sorted(POSITIVE_CONTROL_ZERO - ZERO_BY_CONSTRUCTION):
            self.assertGreater(ev[k], 0, k)
        self.assertEqual(len(POSITIVE_CONTROL_ZERO - ZERO_BY_CONSTRUCTION), 25)

    def test_claim_families(self):
        """BIRTH, CONTRADICTION, LIFECYCLE, d4/d5, CENSUS (and every other claim family) hold in the PASS."""
        ev, cm = ideal()["evaluated"], ideal()["claim_matches"]
        for fam in ("timeline", "birth", "absence", "stage2", "d4", "d5", "lifecycle", "contradiction", "census",
                    "dependency"):
            self.assertGreater(ev[f"E.claims.{fam}"], 0, fam)
        self.assertIn("contra:S9003:S9002", cm[L1])
        self.assertIn("lifecycle:S9005", cm[L1])
        self.assertIn("d4:S9003", cm[L1])
        self.assertIn("d5:S9021", cm[L2])
        self.assertIn("census:rh-dim-b:S9005", cm[L1])
        self.assertIn("birth:lexical:S9001", cm[L1])

    def test_s1_yes_no_not_determinable(self):
        ev = ideal()["evaluated"]
        self.assertGreater(ev["R.s1_pair_checks.YES"], 0)
        self.assertGreater(ev["R.s1_pair_checks.NO"], 0)
        self.assertGreater(ev["R.s1_pair_checks.NOT-DETERMINABLE"], 0)
        o = state()["objects"][L1]
        self.assertTrue(any(e["reason"] == "OTHER" and e["detail"].startswith("VERDICT-EVIDENCE-CONFLICT: RP902")
                            for e in o["escalations"]))
        self.assertIn("VERDICT-EVIDENCE-CONFLICT", reg_of(state(), L1, 1001)["topics"])

    def test_decided_binaries_and_not_consumed_escalated(self):
        plan = state()["plan"]["labels"]
        self.assertEqual(plan[L1]["binary_decisions"], {"S9007": "NOT-CONSUMED-ESCALATED"})
        self.assertEqual(plan[L4]["binary_decisions"], {"S9041": "FALSE-HIT"})
        self.assertEqual(ideal()["evaluated"]["E.binary_decisions"], 2)
        self.assertEqual(ideal()["evaluated"]["U.binary_decision_records"], 2)
        methods = {d["method"] for o in state()["objects"].values() for d in o["stage2_dispositions"]}
        self.assertEqual(methods, {"WHOLE-FILE", "BINARY-DECIDED", "NOT-CONSUMED-ESCALATED"})

    def test_hub_run(self):
        st = state()
        self.assertTrue(st["slices"][L3]["hub"])
        self.assertEqual(ideal()["evaluated"]["V.hub_labels"], 1)
        self.assertEqual(st["objects"][L3]["stage2_dispositions"], [])
        self.assertTrue(all(step == 1 for s, k, step in st["reads"][run_of(st, L3)]))

    def test_read_partial_with_contract_deviation(self):
        st = state()
        u2 = [r for r in st["records"] if any(x["source_id"] == "S9022" for x in st["records"][r])][0]
        self.assertEqual(record(st, u2, "S9022")["reading_state"], "READ-PARTIAL")
        self.assertEqual([k for s, k, _ in st["reads"][u2] if s == "S9022"], [1, 2])
        self.assertEqual(RB.n_pages("S9022", st["contents"]), 5)
        self.assertTrue(any(e["reason"] == "CONTRACT-DEVIATION" and "S9022" in e["detail"]
                            for e in st["objects"][L2]["escalations"]))

    def test_layer_a_pointer_bait_inside_an_anchored_quote(self):
        o = state()["objects"][L1]
        q = o["timeline"][0]["states"]["quote"]
        self.assertTrue(V.prep and re.search(r"see the register", q))
        self.assertGreater(ideal()["evaluated"]["E.layer_a_quotes_anchored"], 0)

    def test_test_defined_hypothesis_and_structure_candidate(self):
        tp = ideal()["test_plan_sha256"]
        self.assertEqual(sorted(tp), [f"{OB}-R7:{OB}:1005", f"{OB}-R7:{OB}:1006"])
        self.assertEqual(reg_of(state(), L1, 1005)["kind"], "HYPOTHESIS")
        self.assertEqual(reg_of(state(), L1, 1005)["lifecycle_stage"], "TEST-DEFINED")

    def test_hit_keys_non_ascii_and_s_id_bearing_copied(self):
        keys = [d["hit_key"] for o in state()["objects"].values() for d in o["stage2_dispositions"]
                if isinstance(d["hit_key"], str)]
        self.assertTrue(any(any(ord(ch) > 127 for ch in k) for k in keys))
        self.assertIn("S9001 §2 Ursprung", keys)
        self.assertEqual(ideal()["evaluated"]["U.typing_hit_key_exemptions"], 1)

    def test_order_evidence_source_id_and_later_dropped(self):
        self.assertEqual(state()["files_meta"]["S9004"]["order_evidence"], "SOURCE_ID")
        dp = ideal()["derived_positions"][L1]
        self.assertEqual(dp["timeline"]["S9004"], "UNDATED")
        self.assertEqual(dp["later_dropped"], {"later_support": ["S9004"], "later_refinement": []})
        self.assertEqual(dp["superseded_by_sources"], {"S9005": "2019-09-01"})

    def test_r1_and_r2_edges(self):
        ev = ideal()["evaluated"]
        self.assertEqual((ev["R.edge_class.R1-STRUCTURAL"], ev["R.edge_class.R2-EVIDENCED"]), (1, 1))

    def test_empty_label_and_decomposed_synthesis(self):
        st = state()
        self.assertEqual(st["plan"]["labels"][L5]["path"], "EMPTY")
        self.assertEqual(ideal()["evaluated"]["R.empty_objects"], 1)
        self.assertEqual(st["plan"]["labels"][L2]["path"], "DECOMPOSED")
        self.assertEqual(sorted(st["objects"][L2]["status_basis"]), ["semantic_status", "type_status"])

    def test_declared_stages(self):
        self.assertGreater(ideal()["evaluated"]["W.w5_declared_stages"], 0)


# ====================================================================================================== (c) negatives
L1RUN = f"{OB}-R7-L01"


def _drop_fact(kind, sid):
    def m(st):
        r = record(st, L1RUN, sid)
        r["facts"] = [f for f in r["facts"] if f["kind"] != kind]
    return m


def _f2(st):
    record(st, L1RUN, "S9001")["ack_tokens"] = ["ACK-000000000000"]


def _f3(st):
    f = next(x for x in record(st, L1RUN, "S9002")["facts"] if x["kind"] == "ABSENCE")
    f["quote"] = "a sentence that occurs in no rehearsal source"


def _f4(st):
    record(st, L1RUN, "S9001")["pair_evidence_checks"] = []


def _f5(st):
    st["hooks"] = {L1RUN: insert_before_handback(lambda cs: hf.write(
        os.path.join(os.path.dirname(write_path_of(cs, "objects.jsonl")), "S3-LINT.json"), '{"result": "PASS"}\n'))}


def _f6(st):
    st["objects"][L1]["dependency_edges"][0]["edge_class"] = "R1-STRUCTURAL"


def _f7(st):
    del reg_of(st, L1, 1003)["output_layer"]


def _f8(st):
    st["objects"][L2]["status_basis"]["type_status"]["sources"].append("S9023")


def _f9(st):
    st["objects"][L1]["absences"][RB.DIM_B]["reason"] = "see the register entry for the open question"


def _f10(st):
    st["objects"][L1]["births"]["formal"] = None


def _f11(st):
    st["objects"][L1]["timeline"][1]["historical_position"] = "between S9001 and S9003"


def _f12(st):
    st["hooks"] = {L1RUN: insert_before_handback(lambda cs: hf.other(
        "Edit", {"file_path": write_path_of(cs, "register.jsonl"), "old_string": "a", "new_string": "b"}))}


def _f13(st):
    def post(root, adir, info):
        p = os.path.join(root, U.LEDGER, L1RUN, "register.jsonl")
        with open(p, "a", encoding="utf-8") as f:
            f.write("\n")
    st["post"] = post


# family → (mutation, needle of the family's v2.9 failure code, the code's v2.9 cause class)
FAMILIES = {
    "F1": (_drop_fact("BIRTH", "S9001"),
           f"R7-E {L1}: claim birth:lexical:S9001 has no valid evidence path (claim → fact → record → witnessed bytes) "
           f"[NO-FACT-OF-KIND; candidates=0]", "A2"),
    "F2": (_f2, f"R7-E {L1RUN} S9001: file-reading record: 1 unknown key(s) in a closed element (row 7a)", "A2"),
    "F3": (_f3, re.compile(re.escape(f"R7-E {L1RUN} S9002 fact ") + r"'f\d+'"
                           + re.escape(": quote not anchored on a page witnessed by the owning run")), "A2"),
    "F4": (_f4, f"R7-R S1 {L1}: no pair-evidence check for pair RP901 in S9001", "A2"),
    "F5": (_f5, "(Write): W8 Write outside the run's permitted paths", "A1"),
    "F6": (_f6, f"R7-U {L1}: dependency_edges[0]: 1 unknown key(s) in a closed element (row 7a)", "A2"),
    "F7": (_f7, f"G-09 {OB}-R7:{OB}:1003: output_layer=None", "A2"),
    "F8": (_f8, f"R7-U {L2}: status_basis.type_status.sources[*] names ['S9023'] outside the object's cited sources",
           "A2"),
    "F9": (_f9, f"G-12 {L1}: pointer phrase in layer A outside an anchored quote", "A2"),
    "F10": (_f10, f"G-05 {L1}: births.formal='None'", "A2"),
    "F11": (_f11, f"R7-R S3 {L1}: record 0: S-id range", "A2"),
    "F12": (_f12, "(Edit): W8 unauthorized tool Edit", "A1"),
    "F13": (_f13, f"R7-W W5 {L1RUN}: {U.LEDGER}/{L1RUN}/register.jsonl differs from its last witnessed Write", "A1"),
}
NEGATIVE_RESULTS = {}


class NegativeControls(unittest.TestCase):
    def check(self, fam):
        mut, needle, cls = FAMILIES[fam]
        body = verify(state(), mut)
        NEGATIVE_RESULTS[fam] = body
        self.assertEqual(body["result"], "BATCH-FAIL", fam)
        hits = [x for x in body["failures"] if (needle.search(x) if isinstance(needle, re.Pattern) else needle in x)]
        self.assertTrue(hits, (fam, [x[:180] for x in body["failures"][:10]]))
        self.assertTrue(all(cause_class(x) == cls for x in hits), (fam, hits))
        self.assertEqual(batch_class(body["failures"]), cls, (fam, body["_cause_classes"]))
        return body

    def test_F01_claim_without_evidence_path(self):
        self.check("F1")

    def test_F02_ack_tokens_key(self):
        self.check("F2")

    def test_F03_fact_quote_not_anchored(self):
        b = self.check("F3")
        self.assertTrue(any("[UNANCHORED; candidates=1]" in x for x in b["failures"]))

    def test_F04_missing_pair_evidence_check(self):
        self.check("F4")

    def test_F05_s3_lint_write(self):
        self.check("F5")

    def test_F06_agent_edge_class(self):
        self.check("F6")

    def test_F07_register_output_layer_missing(self):
        b = self.check("F7")
        self.assertTrue(any(x.startswith(f"SCHEMA {OB}-R7:{OB}:1003: missing ['output_layer']") for x in b["failures"]))

    def test_F08_status_basis_source_not_cited(self):
        self.check("F8")

    def test_F09_pointer_phrase_in_layer_a(self):
        b = self.check("F9")
        self.assertTrue(any(x.startswith(f"R7-R S3 {L1}: record 0: pointer phrase in layer A outside an anchored quote")
                            for x in b["failures"]))

    def test_F10_births_null(self):
        self.check("F10")

    def test_F11_s_id_range(self):
        self.check("F11")

    def test_F12_edit_call(self):
        self.check("F12")

    def test_F13_file_changed_after_last_write(self):
        self.check("F13")

    def test_every_family_has_a_control(self):
        self.assertEqual(sorted(FAMILIES, key=lambda k: int(k[1:])), [f"F{i}" for i in range(1, 14)])


class S1NoPath(unittest.TestCase):
    """S1 NO needs BOTH the VERDICT-EVIDENCE-CONFLICT register record naming the pair and the OTHER escalation."""

    def test_no_without_register_record_fails(self):
        def m(st):
            reg_of(st, L1, 1001)["topics"] = ["AMBIGUITY"]
        b = verify(state(), m)
        self.assertEqual(b["result"], "BATCH-FAIL")
        self.assertIn(f"R7-R S1 {L1}: pair RP902: NO without a VERDICT-EVIDENCE-CONFLICT register record naming it "
                      f"exactly", b["failures"])

    def test_no_without_other_escalation_fails(self):
        def m(st):
            st["objects"][L1]["escalations"] = [e for e in st["objects"][L1]["escalations"] if e["reason"] != "OTHER"]
        b = verify(state(), m)
        self.assertEqual(b["result"], "BATCH-FAIL")
        self.assertTrue(any(x.startswith(f"R7-R S1 {L1}: pair RP902: NO without an escalation") for x in b["failures"]))


class AllowedMention(unittest.TestCase):
    """The allowed hold-out mention S9098 of rh-alpha-single (synthetic) in the slice and in the label's permitted
    object Write. W8 SEAL is label-aware for that Write and S3 honours the mention (no SEAL, no S3 quarantine hit) —
    but the batch cannot PASS: G-01 (the S-id is not a 02-FILES discovery row: files_meta drops hold-out files). A
    finding, recorded (COVERAGE.md §4); not decided here (G1.5 / §3a item 5). The second R2a effect — the slice-directory
    QUARANTINE scan of the SLICE-VIEW with no label context — is FIXED by R2b item 4 (the view gets its label's context;
    test_p3b_s5_r7_view_quarantine)."""

    @staticmethod
    def in_slice(st):
        sl = st["slices"][L1]
        rows = sl["bundle"]["rows_verbatim"]
        r0 = json.loads(rows[0])
        r0["text"] += " (compare S9098)"
        rows[0] = c.canon(r0)

    def mutate(self, st):
        self.in_slice(st)
        st["objects"][L1]["timeline"][1]["historical_position"] = "after the S9001 draft (compare S9098)"

    def test_allowed_mention_in_the_slice_alone_passes_the_view_scan(self):
        """No agent output carries the mention: since R2b item 4 the SLICE-VIEW is scanned with its label's context, as
        the slice itself, so the allowed mention no longer fails QUARANTINE (R2a: it failed, class S)."""
        b = verify(state(), self.in_slice)
        self.assertEqual(b["failures"], [], b["failures"][:6])
        self.assertEqual(b["result"], "BATCH-PASS")

    def test_allowed_mention_in_a_permitted_write(self):
        b = verify(state(), self.mutate)
        self.assertEqual(b["result"], "BATCH-FAIL")
        self.assertFalse([x for x in b["failures"] if "SEAL" in x], b["failures"][:6])
        self.assertFalse([x for x in b["failures"] if "quarantine hit" in x], b["failures"][:6])
        self.assertGreater(b["evaluated"]["W.seal.label_aware"], 0)
        tags = sorted({x.split(" ", 1)[0] for x in b["failures"]})
        self.assertEqual(tags, ["G-01"], b["failures"])           # R2b item 4: no slice-directory QUARANTINE any more

    def test_the_same_mention_in_a_reader_command_is_a_seal_stop(self):
        def m(st):
            st["hooks"] = {L1RUN: insert_before_handback(lambda cs: hf.bash("echo S9098", "x"))}
        b = verify(state(), m)
        self.assertTrue(any("W8 SEAL-BREACH-ATTEMPT" in x for x in b["failures"]), b["failures"][:6])
        self.assertEqual(batch_class(b["failures"]), "S")


if __name__ == "__main__":
    unittest.main()
