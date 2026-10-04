#!/usr/bin/env python3
"""R1 (G-LOG-0110: package v4.1 §3 H4 "per-check evaluated-item counters in the verify report"; §5 pass criterion
(ii)): the R7 verify report body carries `evaluated` = {check_id: n}, the items each check EVALUATED (not failures).

Unit tests per counter family (a synthetic input with a known number of items gives that count; zero when absent),
the static id closure (every id used at a check site is documented in p3b_s5_r7_counters.CHECKS), and full-pipeline
tests on the valid synthetic batch (r7_full_fixture): the positive control's non-zero / zero counters, counting changes
no verdict and no failure string, determinism, sanitization, and no key for revisions <= 6.
No corpus, no repository write (temp dirs only). Messages carry check ids and counts only.
  cd scripts/tests && PYTHONPATH=.:.. python3 -m unittest test_p3b_s5_r7_evaluated
"""
import ast
import hashlib
import json
import os
import re
import sys
import tempfile
import unittest

HERE = os.path.dirname(os.path.abspath(__file__))
SCRIPTS = os.path.dirname(HERE)
CR = os.path.dirname(SCRIPTS)
sys.path.insert(0, HERE)
sys.path.insert(0, SCRIPTS)
import p3b_s5_r7_counters as EVC                    # noqa: E402
import p3b_s5_r7_universe as U                      # noqa: E402
import p3b_s5_r7_evidence as E                      # noqa: E402
import p3b_s5_r7_reconstruction as C                # noqa: E402
import p3b_s5_r7_verify as V7                       # noqa: E402
import p3b_s5_r7_witness as W                       # noqa: E402
import r7_full_fixture as FX                        # noqa: E402
import r7_execution_fixture as xf                   # noqa: E402

REG, _CONS, _CF = U.load_frozen_contract(CR)
INSTRUMENTED = ("p3b_s5_r7_universe.py", "p3b_s5_r7_witness.py", "p3b_s5_r7_evidence.py",
                "p3b_s5_r7_reconstruction.py", "p3b_s5_r7_verify.py", "p3b_s5_verify.py")
S1, S2, S3 = "S9101", "S9102", "S9103"           # synthetic S-ids (not corpus files)


def counted(fn, *a, **k):
    with EVC.collecting() as n:
        fn(*a, **k)
    return EVC.report(n)


def nonzero(rep, prefix=""):
    return {k: v for k, v in rep.items() if v and k.startswith(prefix)}


# ====================================================================================== the counter module itself
class CounterModule(unittest.TestCase):
    def test_every_check_has_a_one_line_meaning(self):
        for k, m in EVC.CHECKS.items():
            self.assertRegex(k, r"^[UWERV]\.[A-Za-z0-9_.-]+$")
            self.assertTrue(isinstance(m, str) and m and "\n" not in m, k)

    def test_report_is_sorted_complete_and_zero_without_a_collection(self):
        EVC.add("E.facts", 5)                          # outside a collection: a no-op
        with EVC.collecting() as n:
            EVC.add("E.facts", 2)
            EVC.add("E.facts")
        rep = EVC.report(n)
        self.assertEqual(list(rep), sorted(EVC.CHECKS))
        self.assertEqual(rep["E.facts"], 3)
        self.assertEqual(sum(rep.values()), 3)
        self.assertEqual(EVC.report(None), {k: 0 for k in sorted(EVC.CHECKS)})

    def test_unknown_id_is_a_programming_error(self):
        with self.assertRaises(KeyError):
            EVC.add("E.no-such-check")

    def test_disabled_counting_counts_nothing(self):
        EVC.ENABLED[0] = False
        try:
            with EVC.collecting() as n:
                EVC.add("E.facts", 4)
        finally:
            EVC.ENABLED[0] = True
        self.assertEqual(sum(EVC.report(n).values()), 0)

    def test_value_ids_come_from_closed_tuples(self):
        self.assertEqual(EVC.register_id("HYPOTHESIS"), "U.register.HYPOTHESIS")
        self.assertEqual(EVC.register_id(["x"]), "U.register.OTHER")
        self.assertEqual(EVC.register_id("free text"), "U.register.OTHER")
        self.assertEqual(EVC.pair_check_id("NO"), "R.s1_pair_checks.NO")
        self.assertEqual(EVC.pair_check_id("MAYBE"), "R.s1_pair_checks.OTHER")
        self.assertEqual(EVC.claim_id("edge:x:S9101"), "E.claims.dependency")
        self.assertIsNone(EVC.claim_id("unknown:S9101"))
        produced = set(EVC.CLAIM_FAMILY.values()) | {EVC.register_id(k) for k in EVC.REGISTER_KINDS + ("?",)} \
            | {EVC.pair_check_id(s) for s in EVC.PAIR_SUPPORTS + ("?",)} | {EVC.edge_class_id(c) for c in EVC.EDGE_CLASSES}
        self.assertTrue(produced <= set(EVC.CHECKS), sorted(produced - set(EVC.CHECKS)))


class StaticClosure(unittest.TestCase):
    """Every literal id at a check site is documented; every documented id has a check site (literal or produced
    from a closed tuple through a value -> id helper)."""

    def test_ids_used_equal_ids_documented(self):
        used = set()
        for fn in INSTRUMENTED:
            tree = ast.parse(open(os.path.join(SCRIPTS, fn), encoding="utf-8").read())
            for n in ast.walk(tree):
                if isinstance(n, ast.Call) and isinstance(n.func, ast.Attribute) and n.func.attr == "add" \
                        and isinstance(n.func.value, ast.Name) and n.func.value.id == "EVC" and n.args \
                        and isinstance(n.args[0], ast.Constant):
                    used.add(n.args[0].value)
        self.assertTrue(used, "no EVC.add check site found")
        self.assertEqual(sorted(used - set(EVC.CHECKS)), [])
        produced = set(EVC.CLAIM_FAMILY.values()) | {EVC.register_id(k) for k in EVC.REGISTER_KINDS + ("?",)} \
            | {EVC.pair_check_id(s) for s in EVC.PAIR_SUPPORTS + ("?",)} | {EVC.edge_class_id(c) for c in EVC.EDGE_CLASSES}
        self.assertEqual(sorted(set(EVC.CHECKS) - used - produced), [])


# ====================================================================================== Universe family
def _decisions_doc(n):
    recs = [{"source_id": f"S91{i:02d}", "decision": "FALSE-HIT", "content_sha256": "0" * 64, "authorized_by": "A"}
            for i in range(n)]
    raw = json.dumps({"artifact": "BINARY-DECISIONS", "authority": "A", "decisions": recs}).encode()
    return raw, hashlib.sha256(raw).hexdigest()


class UniverseCounters(unittest.TestCase):
    def test_binary_decision_records(self):
        raw, h = _decisions_doc(3)
        self.assertEqual(counted(U.binary_decisions, raw, h, "A")["U.binary_decision_records"], 3)
        self.assertEqual(nonzero(counted(U.binary_decisions, None, None, None)), {})

    def test_binary_integrity_files(self):
        rep = counted(U.binary_decision_integrity, {}, {S1: b"text", S2: b"text"}, {S1, S2, S3})
        self.assertEqual(rep["U.binary_integrity_files"], 3)
        self.assertEqual(nonzero(counted(U.binary_decision_integrity, {}, {}, set())), {})

    def _typed_obj(self):
        return {"working_label": "x", "timeline": [{"source_id": S1, "historical_position": f"after {S2}"}],
                "stage2_dispositions": [{"source_id": S1, "hit_kind": "ledger", "hit_key": f"{S2} anchor"},
                                        {"source_id": S1, "hit_kind": "ledger", "hit_key": f"{S3} anchor"}]}

    def test_typing_locations_and_hit_key_exemptions(self):
        o = self._typed_obj()
        rep = counted(U.typing_violations, REG, o, stage1_keys=frozenset({(S1, f"{S2} anchor")}))
        self.assertEqual(rep["U.typing_locations"], len(U.discover(o)))
        self.assertEqual(rep["U.typing_hit_key_exemptions"], 1)
        self.assertEqual(nonzero(counted(U.typing_violations, REG, {"working_label": "x"})), {})

    def test_meta_locations(self):
        o = self._typed_obj()
        want = sum(1 for _, raw, _, _, _ in U.discover(o)
                   if isinstance(U.type_of(REG, o, raw)[0], dict) and U.type_of(REG, o, raw)[0]["type"] == "META")
        self.assertGreater(want, 0)
        self.assertEqual(counted(U.meta_violations, REG, o)["U.meta_locations"], want)

    def test_validation_objects(self):
        rep = counted(lambda: [U.validation_violations({"working_label": f"l{i}"}) for i in range(2)])
        self.assertEqual(rep["U.validation_objects"], 2)

    def test_register_records_by_kind(self):
        recs = [{"kind": "HYPOTHESIS"}, {"kind": "HYPOTHESIS"}, {"kind": "GAP"}, {"kind": ["not", "a", "kind"]}]
        rep = counted(lambda: [U.register_violations(r, "OB9999-R7", "OB9999") for r in recs])
        self.assertEqual(nonzero(rep, "U.register."), {"U.register.HYPOTHESIS": 2, "U.register.GAP": 1,
                                                       "U.register.OTHER": 1})
        self.assertEqual(nonzero(counted(lambda: None)), {})

    def test_p1_gap_records(self):
        rep = counted(lambda: [U.gap_violations({"source_id": S1, "dimension": None}) for _ in range(3)])
        self.assertEqual(rep["U.p1_gap_records"], 3)


# ====================================================================================== Evidence family
def _fact(fid, kind, quote):
    f = {"fact_id": fid, "kind": kind, "quote": quote}
    f.update({k: "x" for k in E.FACT_KINDS.get(kind, ())})
    return f


RAW = b"alpha beta gamma delta"
READS = [{"kind": "read", "verified": True, "run": "R", "source_id": S1, "page": 1, "n_pages": 1, "byte_start": 0,
          "byte_end": len(RAW), "page_sha256": "p"}]


class EvidenceCounters(unittest.TestCase):
    def test_reading_records_facts_and_anchorings(self):
        recs = [{"source_id": S1, "reading_state": "WHOLE-FILE",
                 "facts": [_fact("a", "TIMELINE", "alpha"), _fact("b", "BIRTH", "beta"), _fact("c", "NOT-A-KIND", "x")],
                 "pair_evidence_checks": [{"pair_id": "RP1", "supports": "YES", "quote": "gamma"},
                                          {"pair_id": "RP2", "supports": "NOT-DETERMINABLE", "quote": ""}]},
                {"source_id": S2, "reading_state": "WHOLE-FILE", "facts": [_fact("d", "LIFECYCLE", "zzz")]},
                "not an object"]
        rep = counted(E.record_violations, "R", {S1, S2}, recs, E.coverage(READS), {S1: RAW, S2: b""}, READS)
        self.assertEqual(rep["E.reading_records"], 2)
        self.assertEqual(rep["E.facts"], 4)
        self.assertEqual(rep["E.anchor.fact"], 3)                       # the off-kind fact is not anchoring-evaluated
        self.assertEqual(rep["E.anchor.pair_check"], 1)                 # only YES / NO quotes are anchored
        self.assertEqual(nonzero(counted(E.record_violations, "R", set(), [], {}, {}, [])), {})

    def test_claims_per_family(self):
        claims = [{"id": f"timeline:{S1}", "kind": "TIMELINE", "source": S1, "fields": {}, "whole": False},
                  {"id": f"timeline:{S2}", "kind": "TIMELINE", "source": S2, "fields": {}, "whole": False},
                  {"id": f"birth:formal:{S1}", "kind": "BIRTH", "source": S1, "fields": {}, "whole": True},
                  {"id": f"edge:t:{S1}", "kind": "DEPENDENCY", "source": S1, "fields": {}, "whole": False},
                  {"id": f"contra:{S2}:{S1}", "kind": "CONTRADICTION", "source": S2, "fields": {}, "whole": True},
                  {"id": f"d5:{S1}", "kind": "TWO-CONCEPT", "source": S1, "fields": {}, "whole": True},
                  {"id": f"census:dim:{S1}", "kind": "CENSUS", "source": S1, "fields": {}, "whole": True}]
        rep = counted(E.claim_violations, claims, {}, {}, {}, {"R"}, "x")
        self.assertEqual(nonzero(rep, "E.claims."), {"E.claims.timeline": 2, "E.claims.birth": 1,
                                                     "E.claims.dependency": 1, "E.claims.contradiction": 1,
                                                     "E.claims.d5": 1, "E.claims.census": 1})
        self.assertEqual(nonzero(counted(E.claim_violations, [], {}, {}, {}, {"R"}, "x")), {})

    def _quoted_obj(self):
        return {"working_label": "x",
                "timeline": [{"source_id": S1, "states": {"quote": "alpha"}}, {"source_id": S1, "states": {"quote": "nope"}}],
                "dependency_edges": [{"source_id": S1, "quote": "delta"}]}

    def test_object_quote_anchorings_and_layer_a_paths(self):
        o = self._quoted_obj()
        self.assertEqual(counted(E.quote_violations, o, {S1: RAW}, READS, {"R"})["E.anchor.object_quote"], 3)
        rep = counted(E.anchored_quote_paths, o, {S1: RAW}, READS, {"R"})
        self.assertEqual((rep["E.layer_a_quote_locations"], rep["E.layer_a_quotes_anchored"]), (3, 2))
        self.assertEqual(counted(E.location_paths, o)["E.layer_a_quotes_open"], 3)
        self.assertEqual(nonzero(counted(E.anchored_quote_paths, {"working_label": "x"}, {}, [], {"R"})), {})

    def test_binary_decisions_reading_states_census_rejected_by(self):
        obj = {"working_label": "x", "absences": {"d1": {"resolution": "GENUINELY-UNDEFINED-AFTER-CENSUS"},
                                                 "d2": {"resolution": "GENUINELY-UNDEFINED-AFTER-CENSUS"},
                                                 "d3": {"resolution": "FOUND"}},
               "timeline_summary": {"rejected_by": [S1, S1, S2]}}
        states = {S1: "WHOLE-FILE", S2: "READ-PARTIAL", S3: "NOT-CONSUMED"}
        rep = counted(E.binary_decision_violations, obj, {S3: "FALSE-HIT", S2: "NOT-CONSUMED-ESCALATED"}, states, [],
                      {"R"}, [])
        self.assertEqual(rep["E.binary_decisions"], 2)
        self.assertEqual(counted(E.reading_rule_violations, obj, states, [])["E.reading_states"], 3)
        self.assertEqual(counted(E.census_violations, obj, states, {}, {}, {"R"})["E.census_absences"], 2)
        self.assertEqual(counted(E.rejected_by_violations, obj, states, {}, {"R"})["E.rejected_by"], 2)
        empty = {"working_label": "x"}
        for fn, args in ((E.binary_decision_violations, (empty, {}, {}, [], {"R"}, [])),
                         (E.reading_rule_violations, (empty, {}, [])), (E.census_violations, (empty, {}, {}, {}, {"R"})),
                         (E.rejected_by_violations, (empty, {}, {}, {"R"}))):
            self.assertEqual(nonzero(counted(fn, *args)), {}, fn.__name__)

    def test_w6_reconciliation(self):
        logs = [{"run_id": "R", "source_ids": [S1], "page": {"page": 1, "page_sha256": "p"}},
                {"run_id": "R", "refused": True}]
        rep = counted(E.readlog_violations, READS * 3, logs, 1)
        self.assertEqual((rep["E.w6_witnessed_reads"], rep["E.w6_readlog_entries"]), (3, 2))
        self.assertEqual(nonzero(counted(E.readlog_violations, [], [], 0)), {})

    def test_agent_lines_parsed(self):
        with tempfile.TemporaryDirectory() as d:
            p = os.path.join(d, "f.jsonl")
            with open(p, "wb") as f:
                f.write(b'{"a": 1}\n\n{"a": 1, "a": 2}\nnot json\n')
            F = []
            rep = counted(V7._jl_agent, p, F, "tag")
            self.assertEqual(rep["E.agent_lines_parsed"], 3)
            self.assertEqual(len(F), 2)
            self.assertEqual(nonzero(counted(V7._jl_agent, os.path.join(d, "absent"), [], "tag")), {})


# ====================================================================================== Reconstruction family
META = {S1: {"best_historical_date_basis": "EXPLICIT", "best_historical_date": "2024-01-01"},
        S2: {"best_historical_date_basis": "EXPLICIT", "best_historical_date": "2024-02-01"},
        S3: {"best_historical_date_basis": "MTIME", "best_historical_date": "2024-03-01"}}


def _recon_obj():
    tl = [{"source_id": S1, "change_vs_previous": "FIRST", "date_applies_to_file": "CONFIRMED"},
          {"source_id": S2, "change_vs_previous": "CONTRADICTS", "date_applies_to_file": "CONFIRMED"},
          {"source_id": S3, "change_vs_previous": "RESTATES", "date_applies_to_file": "CONFIRMED"}]
    return {"working_label": "x", "timeline": tl, "semantic_status": "CONTESTED", "semantic_status_rule": "ROW-1",
            "semantic_evidence": {"d4": [{"source_id": S2, "quote": "q"}], "d5": []},
            "timeline_summary": {"contradicted_by": [{"source_id": S2, "contradicts": S1},
                                                     {"source_id": S3, "contradicts": S2}],
                                 "later_support": [S3], "later_refinement": [S2], "rejected_by": []},
            "superseded_by_sources": [{"source_id": S3}],
            "births": {"formal": f"ESTABLISHED-FORMAL-BIRTH[{S1}]", "lexical": "NOT-EVIDENCED-IN-CAPTURE"},
            "dependency_edges": [{"target_label": "t", "source_id": S1, "quote": "q"}, {"target_label": "u"}]}


class ReconstructionCounters(unittest.TestCase):
    def test_s1_pair_checks_by_support(self):
        recs = [{"source_id": S1, "pair_evidence_checks": [{"pair_id": "RP1", "supports": "YES"},
                                                           {"pair_id": "RP2", "supports": "NO"},
                                                           {"pair_id": "RP3", "supports": "MAYBE"}]},
                {"source_id": S2, "pair_evidence_checks": [{"pair_id": "RP1", "supports": "NOT-DETERMINABLE"},
                                                           {"pair_id": "RP1", "supports": "YES"}]}]
        rep = counted(C.s1_violations, [], "x", {S1, S2}, recs, {}, {"working_label": "x"}, [])
        self.assertEqual(nonzero(rep, "R.s1_pair_checks."), {"R.s1_pair_checks.YES": 2, "R.s1_pair_checks.NO": 1,
                                                             "R.s1_pair_checks.OTHER": 1})
        self.assertEqual(nonzero(counted(C.s1_violations, [], "x", set(), [], {}, {"working_label": "x"}, [])), {})

    def test_edge_classes_and_s2(self):
        rep = counted(C.edge_and_s2_violations, _recon_obj(), {S1})
        self.assertEqual((rep["R.edge_class.R1-STRUCTURAL"], rep["R.edge_class.R2-EVIDENCED"]), (1, 1))
        self.assertEqual(rep["R.s2_birth_citations"], 1)
        self.assertEqual(nonzero(counted(C.edge_and_s2_violations, {"working_label": "x"}, set())), {})

    def test_s3_records(self):
        rep = counted(C.s3_violations, [{"a": 1}, {"b": 2}, {"c": 3}], "x", "OB9999-R7", "OB9999", layer_a={0},
                      anchored={0: set()})
        self.assertEqual((rep["R.s3_records"], rep["R.s3_layer_a_records"]), (3, 1))
        self.assertEqual(nonzero(counted(C.s3_violations, [], "x", "OB9999-R7", "OB9999")), {})

    def test_summary_relations_and_row20(self):
        rep = counted(C.summary_violations, _recon_obj(), META)
        self.assertEqual((rep["R.contradicted_by_relations"], rep["R.row20_d4"]), (2, 2))
        self.assertEqual(nonzero(counted(C.summary_violations, {"working_label": "x"}, META)), {})

    def test_positions_precedence_and_later(self):
        rep = counted(C.derived_positions, _recon_obj(), META)
        self.assertEqual(rep["R.positions.timeline"], 3)
        self.assertEqual(rep["R.positions.superseded"], 1)
        self.assertEqual(rep["R.later_candidates"], 2)
        self.assertEqual(rep["R.later_dropped"], 1)                     # S3 is MTIME-dated: no ESTABLISHED precedence
        self.assertEqual(rep["R.precedence"], 2)
        self.assertEqual(counted(C.contradiction_precedence, _recon_obj(), META)["R.precedence"], 2)
        self.assertEqual(nonzero(counted(C.derived_positions, {"working_label": "x"}, META)), {})

    def test_lifecycle_and_empty(self):
        self.assertEqual(counted(C.lifecycle_violations, _recon_obj(), META)["R.lifecycle_objects"], 1)
        self.assertEqual(counted(C.empty_violations, {"working_label": "x"}, [])["R.empty_objects"], 1)


# ====================================================================================== full pipeline
STATE = [None]


def state():
    if STATE[0] is None:
        STATE[0] = FX.base()
    return STATE[0]


POSITIVE = [None]


def positive():
    if POSITIVE[0] is None:
        POSITIVE[0] = FX.verify(state())
    return POSITIVE[0]


# The counters the valid synthetic batch does NOT exercise (recorded so the rehearsal brief knows which coverage items
# the positive control leaves at 0; each of them has a unit test above or a full-pipeline mutation test below).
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


class FullPipeline(unittest.TestCase):
    def test_positive_control_counters(self):
        body = positive()
        self.assertEqual(body["result"], "BATCH-PASS")
        ev = body["evaluated"]
        self.assertEqual(list(ev), sorted(EVC.CHECKS))
        self.assertTrue(all(type(n) is int and n >= 0 for n in ev.values()))
        zero = {k for k, n in ev.items() if n == 0}
        self.assertEqual(sorted(zero - POSITIVE_CONTROL_ZERO), [], "counters unexpectedly 0")
        self.assertEqual(sorted(POSITIVE_CONTROL_ZERO - zero), [], "counters the fixture now exercises")

    def test_positive_control_counts_agree_with_the_report(self):
        body = positive()
        ev, cnt = body["evaluated"], body["counts"]
        self.assertEqual(ev["V.output_lines_parsed"], cnt["objects"] + cnt["research_records"] + cnt["p1_gap_records"])
        self.assertEqual(ev["V.g12_objects"], cnt["objects"])
        self.assertEqual(ev["V.g01_fid_objects"], cnt["objects"])
        self.assertEqual(ev["V.test_plans_hashed"], len(body["test_plan_sha256"]))
        self.assertEqual(sum(v for k, v in ev.items() if k.startswith("U.register.")), cnt["research_records"])
        self.assertEqual(ev["U.p1_gap_records"], cnt["p1_gap_records"])
        self.assertEqual(ev["U.validation_objects"], cnt["objects"])
        self.assertEqual(ev["R.empty_objects"], 1)                         # the fixture's one EMPTY label
        self.assertEqual(ev["W.seal.strict"], ev["W.tool_calls"])           # one strict check per tool call
        owners = U.run_owner(state()["plan"])
        finals = sum(1 for _, role, _ in owners.values() if role in ("SINGLE", "SYNTHESIS"))
        self.assertEqual(ev["W.seal.label_aware"], finals * len(W.SEAL_LABEL_FILES))   # the final runs' record Writes
        self.assertEqual(ev["W.dispatches"], len(owners))
        self.assertEqual(ev["W.agent_transcripts"], len(owners))
        self.assertEqual(ev["W.reader_calls"], ev["W.reader_pages_recomputed"])        # every positive call is a page
        self.assertEqual(ev["W.w5_assembly_files"], 3)
        self.assertEqual(ev["W.w7_freeze_comparisons"], 3)                  # final witness, digests, unit freeze
        self.assertEqual(ev["E.w6_witnessed_reads"], ev["W.reader_pages_recomputed"])
        self.assertEqual(sum(v for k, v in ev.items() if k.startswith("E.claims.")),
                         sum(len(m) for m in body["claim_matches"].values()))      # every claim matched in a PASS
        self.assertEqual(ev["R.positions.timeline"],
                         sum(len(d["timeline"]) for d in body["derived_positions"].values()))

    def test_counting_changes_no_verdict_and_no_failure(self):
        mut = lambda st: FX.objs_of(st, FX.EMPTY_LAB).update(timeline=[{"source_id": S1}])   # noqa: E731
        for m in (None, mut):
            on = FX.verify(state(), m)
            EVC.ENABLED[0] = False
            try:
                off = FX.verify(state(), m)
            finally:
                EVC.ENABLED[0] = True
            self.assertEqual(set(off["evaluated"].values()), {0})
            strip = lambda b: {k: v for k, v in b.items() if k != "evaluated"}   # noqa: E731
            self.assertEqual(json.dumps(strip(on), sort_keys=True), json.dumps(strip(off), sort_keys=True))
            self.assertEqual((on["result"], on["predicates"], on["failures"]),
                             (off["result"], off["predicates"], off["failures"]))
        self.assertEqual(on["result"], "BATCH-FAIL")                       # the mutated run is a genuine failure

    def test_deterministic(self):
        self.assertEqual(FX.verify(state())["evaluated"], positive()["evaluated"])

    def test_sanitized(self):
        ev = positive()["evaluated"]
        self.assertTrue(set(ev) <= set(EVC.CHECKS))
        text = json.dumps(ev)
        self.assertIsNone(re.search(r"\bS\d{4}\b", text))
        for lab in state()["ctx"]["labels"]:
            self.assertNotIn(lab, text)

    def test_witness_counters_zero_without_the_archive(self):
        body = FX.verify(state(), lambda st: st.update(no_archive=True))
        self.assertEqual(body["result"], "BATCH-UNDETERMINED")
        self.assertEqual(nonzero(body["evaluated"], "W.w5_"), {})
        self.assertEqual(body["evaluated"]["W.tool_calls"], 0)
        self.assertGreater(body["evaluated"]["E.layer_a_quotes_open"], 0)
        self.assertGreater(body["evaluated"]["V.u_channel_notes"], 0)

    def test_hub_label_counted(self):
        lab = state()["ctx"]["labels"][0]
        body = FX.verify(state(), lambda st: st["ctx"]["slices"][lab].update(hub=True))
        self.assertEqual(body["evaluated"]["V.hub_labels"], 1)

    def test_declared_stages_counted(self):
        line = json.dumps({"label": "x", "stage": "produced", "t": "2026-01-01T00:00:00Z"}) + "\n"
        body = FX.verify(state(), lambda st: st.update(post=lambda r, a, i: xf.put(
            r, f"{U.LEDGER}/{FX.OB}-R7/R7-PROVENANCE.jsonl", line * 2)))
        self.assertEqual(body["evaluated"]["W.w5_declared_stages"], 2)

    def test_no_key_for_revisions_up_to_6(self):
        body = FX.verify(state(), lambda st: st.update(header_extra={"contract": {
            "revision": 6, "sha256": U.ADDENDUM_SHA256, "path": U.ADDENDUM_PATH}}))
        self.assertNotIn("evaluated", body)


if __name__ == "__main__":
    unittest.main()
