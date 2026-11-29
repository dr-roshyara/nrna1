#!/usr/bin/env python3
"""B1 UNIVERSE (R7 v2.3): registry sovereignty, discovery vs validation, claims, plan, namespace, binding, I(run), W8
grammar. Synthetic objects and temp roots only; the registry is loaded from the frozen addendum (sha-checked).
  cd scripts/tests && PYTHONPATH=.:.. python3 -m unittest test_p3b_s5_r7_universe
"""
import copy
import json
import os
import shutil
import sys
import tempfile
import unittest

HERE = os.path.dirname(os.path.abspath(__file__))
SCRIPTS = os.path.dirname(HERE)
CR = os.path.dirname(SCRIPTS)
sys.path.insert(0, SCRIPTS)
import p3b_s5_r7_universe as U                      # noqa: E402

REG, CONS, CF = U.load_frozen_contract(CR)


def obj(**kw):
    o = {"working_label": "lab-a",
         "timeline": [{"source_id": "S0001", "change_vs_previous": "FIRST", "states": {"epistemic_class": "SOURCE", "quote": "q"}},
                      {"source_id": "S0002", "change_vs_previous": "CONTRADICTS", "states": {"epistemic_class": "SOURCE", "quote": "q"}}],
         "timeline_summary": {"first_lexical": "ESTABLISHED-LEXICAL-BIRTH[S0001]", "later_support": [], "later_refinement": [],
                              "contradicted_by": [{"source_id": "S0002", "contradicts": "S0001"}], "rejected_by": [],
                              "current_lifecycle": "SOURCE-CLAIMED-ACTIVE",           # B2 row 17: all ten keys
                              "first_conceptual": None, "first_formal": None, "first_operational": None,
                              "first_governance": None},
         "births": {"lexical": "ESTABLISHED-LEXICAL-BIRTH[S0001]", "conceptual": "NOT-EVIDENCED-IN-CAPTURE",
                    "formal": "NOT-EVIDENCED-IN-CAPTURE", "operational": "NOT-EVIDENCED-IN-CAPTURE", "governance": "NOT-EVIDENCED-IN-CAPTURE"},
         "absences": {"d1": {"resolution": "FOUND", "supplied_by": {"source_id": "S0001", "anchor": "L1", "quote": "q"}},
                      "d2": {"resolution": "NOT-EVIDENCED-IN-CAPTURE", "supplied_by": None}},
         "stage2_dispositions": [], "dependency_edges": [], "semantic_evidence": {"d4": [], "d5": []},
         "superseded_by_sources": [], "escalations": [], "status_basis": {}, "hindsight_dependency": []}
    o.update(kw)
    return o


class Contract(unittest.TestCase):
    def test_frozen_contract_loads_without_violation(self):
        self.assertEqual(CF, [])
        # v2.3: 35 + the four v2.4 META rows (G-LOG-0089) = 39; v2.9 (C1, G-LOG-0110/0111): − the DERIVED row
        # superseded_by_sources[*].position (A-23) + the five v2.9 META rows (A-24) = 43
        self.assertEqual(len(REG), 43)
        self.assertEqual(len(CONS), 8)

    def test_modified_contract_bytes_are_detected(self):
        raw = open(os.path.join(CR, U.ADDENDUM_PATH), "rb").read()
        _, _, F = U.load_contract(raw + b" ")
        self.assertTrue(any("differ from the frozen sha256" in x for x in F))

    def test_T43_consumer_conformance(self):
        self.assertEqual(U.consumer_violations(REG, CONS), [])
        bad = CONS + [{"consumer": "rogue", "read_set": "status_basis.<field>.<text>"}]
        self.assertTrue(U.consumer_violations(REG, bad))


class DiscoveryValidationTyping(unittest.TestCase):
    def test_valid_object_fully_typed_and_valid(self):
        o = obj()
        self.assertEqual(U.typing_violations(REG, o), [])
        self.assertEqual(U.validation_violations(o), [])

    def test_T01_null_source_is_discovered_and_invalid(self):
        o = obj()
        o["timeline"][0]["source_id"] = None
        self.assertTrue(any("null source" in x or "untyped" in x for x in U.typing_violations(REG, o)))
        self.assertTrue(any("not an S-id" in x for x in U.validation_violations(o)))

    def test_T02_missing_source_only_validation_detects(self):
        o = obj()
        del o["timeline"][0]["source_id"]
        self.assertEqual([x for x in U.typing_violations(REG, o) if "timeline[*]" in x and "source" in x], [])
        self.assertTrue(any("without source_id" in x for x in U.validation_violations(o)))

    def test_T03_unknown_sid_bearing_key(self):
        o = obj(x_notes="see S0003 for details")
        self.assertTrue(any("untyped S-id-bearing location 'x_notes'" in x for x in U.typing_violations(REG, o)))

    def test_T04_non_object_timeline_element(self):
        o = obj()
        o["timeline"].append("S0009 restates")
        self.assertTrue(any("is not an object" in x for x in U.validation_violations(o)))

    def test_T39_missing_change_class_T41_unknown_discriminator_T42_cardinality(self):
        o = obj()
        del o["timeline"][1]["change_vs_previous"]
        self.assertTrue(any("without change_vs_previous" in x for x in U.validation_violations(o)))
        o = obj()
        o["timeline"][1]["change_vs_previous"] = "REFUTES"
        self.assertTrue(any("closed enum" in x for x in U.validation_violations(o)))
        self.assertTrue(any("untyped" in x for x in U.typing_violations(REG, o)))       # no registry row matches
        o = obj()
        o["timeline"].append(dict(o["timeline"][0]))
        self.assertTrue(any("duplicate point" in x for x in U.validation_violations(o)))

    def test_T07_duplicate_relation(self):
        o = obj()
        o["timeline_summary"]["contradicted_by"].append({"source_id": "S0002", "contradicts": "S0001"})
        self.assertTrue(any("duplicate relation" in x for x in U.validation_violations(o)))

    def test_B2_row14_states_quote_and_step_by_class(self):
        """B2 / G1.5 row 14: SOURCE ⇒ non-empty quote; INFERENCE ⇒ non-empty step (not mutually exclusive)."""
        for st, ok in (({"epistemic_class": "SOURCE", "quote": "q"}, True),
                       ({"epistemic_class": "SOURCE", "quote": "q", "step": "s"}, True),
                       ({"epistemic_class": "INFERENCE", "step": "s"}, True),
                       ({"epistemic_class": "INFERENCE", "step": "s", "quote": "q"}, True),
                       ({"epistemic_class": "SOURCE"}, False), ({"epistemic_class": "SOURCE", "quote": ""}, False),
                       ({"epistemic_class": "SOURCE", "quote": 7}, False),
                       ({"epistemic_class": "INFERENCE", "quote": "q"}, False),
                       ({"epistemic_class": "INFERENCE", "step": "  "}, False)):
            o = obj()
            o["timeline"][1]["states"] = st
            got = [x for x in U.validation_violations(o) if "row 14" in x]
            want = [] if ok else [f"R7-U lab-a: timeline[1].states: {st['epistemic_class']} without a non-empty "
                                  f"{'quote' if st['epistemic_class'] == 'SOURCE' else 'step'} (row 14)"]
            self.assertEqual(got, want, st)

    def test_B2_row17_timeline_summary_exactly_ten_keys(self):
        o = obj()
        del o["timeline_summary"]["first_formal"], o["timeline_summary"]["rejected_by"]
        self.assertIn("R7-U lab-a: timeline_summary: missing keys ['first_formal', 'rejected_by'] (exactly the ten keys, "
                      "row 17)", U.validation_violations(o))
        self.assertEqual(len(U.TL_SUMMARY_KEYS), 10)

    def test_B2_row22_superseded_position_optional(self):
        for e, ok in (({"source_id": "S0002"}, True), ({"source_id": "S0002", "position": "anything"}, True),
                      ({"position": "UNDATED"}, False), ({"source_id": "S0002", "x": 1}, False)):
            o = obj(superseded_by_sources=[e])
            self.assertEqual(not any("superseded_by_sources[0]" in x for x in U.validation_violations(o)), ok, e)

    def test_found_absence_discriminated_by_value(self):
        o = obj()
        o["absences"]["d2"]["supplied_by"] = {"source_id": "S0001", "anchor": "x", "quote": "q"}   # non-FOUND with a source
        self.assertTrue(any("absences.d2.supplied_by" in x for x in U.typing_violations(REG, o)))

    def test_T103_dc1_own_location_escalation_field_is_typed(self):
        """v2.4 (G-LOG-0089, DC-1): a rule-(b) escalation naming this object's own timeline location is typed META
        and satisfies the self-reference rule; it creates no claim."""
        o = obj(escalations=[{"field": "timeline[S0001].order", "reason": "SCHEMA-LIMITATION", "detail": "x"}])
        self.assertEqual(U.typing_violations(REG, o), [])
        self.assertEqual(U.meta_violations(REG, o), [])
        self.assertEqual(U.claims(REG, o), U.claims(REG, obj()))

    def test_T104_dc1_field_that_is_not_an_own_location_fails(self):
        for f in ("timeline[S0009].order", "timeline[S0001].order S0001", "S0001 supports this", "timeline[S0001].states",
                  "timeline[S0001].order, timeline[S0002].order"):
            o = obj(escalations=[{"field": f, "reason": "SCHEMA-LIMITATION", "detail": "x"}])
            self.assertTrue(any("not an own-object location" in x for x in U.meta_violations(REG, o)), f)
        o = obj(escalations=[{"field": "timeline[S12].order", "reason": "SCHEMA-LIMITATION", "detail": "x"}])
        self.assertEqual(U.meta_violations(REG, o), [])                  # malformed id: not discovered, inert

    def test_ndb1_reason_and_position_mentions_are_typed_meta(self):
        """v2.4 (G-LOG-0089, NDB-1): S-id mentions in the rev3 free-text locations are META: typed, no claim (INV-LEX)."""
        o = obj()
        o["absences"]["d1"]["reason"] = "S0001 defines it; S0002 only mentions it"
        o["absences"]["d2"]["reason"] = "census over S0001, S0002"
        o["stage2_dispositions"] = [{"source_id": "S0002", "by_dimension": {"d2": "UNSUPPLIED-DIMENSION"}, "reason": "hit in S0002"}]
        o["timeline"][1]["historical_position"] = "2026-09-07 (after S0001)"
        self.assertEqual(U.typing_violations(REG, o), [])
        self.assertEqual(U.meta_violations(REG, o), [])
        self.assertEqual(U.claims(REG, o), U.claims(REG, obj()))
        o["timeline"][1]["x_position_note"] = "after S0001"             # an unregistered path stays default-deny
        self.assertTrue(any("untyped" in x for x in U.typing_violations(REG, o)))

    def test_claims_enumerated_from_types(self):
        ids = {c["id"] for c in U.claims(REG, obj())}
        self.assertEqual(ids, {"timeline:S0001", "timeline:S0002", "birth:lexical:S0001", "contra:S0002:S0001", "absence:d1"})
        whole = {c["id"]: c["whole"] for c in U.claims(REG, obj())}
        self.assertFalse(whole["timeline:S0001"])
        self.assertTrue(whole["timeline:S0002"])


class HitKeyCopyExemption(unittest.TestCase):
    """H3 must-copy anchor typing (G-LOG-0110, package v4.1 H3; inventory row 23): a stage-2 disposition's `hit_key` is
    exempt from typing iff (source_id, hit_key) byte-equals a ledger hit of the SAME label's slice (G-04 key equality);
    otherwise an S-id there stays untyped R7-U. Every other location is typed as before."""

    SLICE = {"search_records": [{"record": "LABEL-HITS", "label": "lab-a", "terms": ["t"],
                                 "raw_hits": {}, "ledger_hits": {"S0001": [["anchor citing S0042 here", 0]]}},
                                {"record": "LABEL-HITS", "label": "lab-b", "terms": ["t"],
                                 "raw_hits": {}, "ledger_hits": {"S0001": [["other anchor S0043", 0]]}}]}

    def disp(self, sid="S0001", key="anchor citing S0042 here", kind="ledger"):
        return {"source_id": sid, "hit_kind": kind, "hit_key": key, "term_index": 0, "method": "WHOLE-FILE",
                "by_dimension": {"d1": "FOUND"}, "reason": "r"}

    def untyped(self, d, slice_=None):
        o = obj(stage2_dispositions=[d])
        keys = U.stage1_ledger_keys(self.SLICE if slice_ is None else slice_, "lab-a")
        return [x for x in U.typing_violations(REG, o, stage1_keys=keys) if "hit_key" in x]

    def test_copied_anchor_is_exempt(self):
        self.assertEqual(self.untyped(self.disp()), [])

    def test_non_copied_anchor_with_sid_stays_r7u(self):
        self.assertTrue(self.untyped(self.disp(key="invented anchor S0042")))

    def test_anchor_of_another_source_stays_r7u(self):
        self.assertTrue(self.untyped(self.disp(sid="S0002")))

    def test_anchor_of_another_label_stays_r7u(self):
        self.assertTrue(self.untyped(self.disp(key="other anchor S0043")))

    def test_without_slice_keys_nothing_is_exempt(self):
        o = obj(stage2_dispositions=[self.disp()])
        self.assertTrue([x for x in U.typing_violations(REG, o) if "hit_key" in x])

    def test_list_valued_source_id_does_not_crash(self):
        """H3HKP-REVIEW finding 1 (regression of the exemption): an unhashable source_id is simply not exempt."""
        self.assertTrue(self.untyped(self.disp(sid=["S0001"])))

    def test_other_locations_still_typed(self):
        d = dict(self.disp(), method="WHOLE-FILE S0042")          # `method` has no registry row (reason is META)
        o = obj(stage2_dispositions=[d])
        F = U.typing_violations(REG, o, stage1_keys=U.stage1_ledger_keys(self.SLICE, "lab-a"))
        self.assertFalse([x for x in F if "hit_key" in x])
        self.assertTrue([x for x in F if "stage2_dispositions[*].method" in x])


class PlanNamespaceBinding(unittest.TestCase):
    def setUp(self):
        self.d = tempfile.mkdtemp(prefix="u-")

    def tearDown(self):
        shutil.rmtree(self.d, ignore_errors=True)

    def test_namespace_T09_T11_and_legacy_digest(self):
        led = os.path.join(self.d, "ledger")
        for dname in ("OB9020-R2", "OB9020-R7", "OB9020-R7-L01"):
            os.makedirs(os.path.join(led, dname))
        open(os.path.join(led, "OB9020-R2", "READ-LOG.jsonl"), "w").write("{}\n")
        planned = {"OB9020-R7-L01"}
        dig = U.legacy_digest(led, "OB9020", planned, "OB9020-R7")
        self.assertEqual(U.namespace_violations(led, "OB9020", planned, dig, ["OB9020-R2"]), [])
        os.makedirs(os.path.join(led, "OB9020-R7-L03U09"))
        self.assertTrue(any("OB9020-R7-L03U09" in x for x in U.namespace_violations(led, "OB9020", planned, dig, ["OB9020-R2"])))
        os.rmdir(os.path.join(led, "OB9020-R7-L03U09"))
        open(os.path.join(led, "OB9020-R2", "READ-LOG.jsonl"), "a").write("{}\n")         # a read under the legacy run
        self.assertTrue(any("legacy directories differ" in x for x in U.namespace_violations(led, "OB9020", planned, dig, ["OB9020-R2"])))

    def test_T13_revision_binding(self):
        ok = {"contract": {"revision": 7, "sha256": U.ADDENDUM_SHA256, "path": U.ADDENDUM_PATH}}
        self.assertEqual(U.revision_violations(ok), [])
        for bad in ({"revision": "7"}, {"revision": 7, "sha256": "0" * 64}, {"revision": 8}):
            h = copy.deepcopy(ok)
            h["contract"].update(bad)
            self.assertTrue(U.revision_violations(h), bad)

    def test_canonical_reader_grammar(self):
        rx = U.canonical_reader("/abs/p3b_read_source.py")
        good = "python3 -B /abs/p3b_read_source.py --run OB9020-R7-L01 --batch OB9020 --label lab-a --step 7 --mode bytes --page 1 S0001"
        self.assertTrue(rx.match(good))
        for bad in (good + " | head", good.replace("OB9020-R7-L01", "OB9020-R2"), "cd x && " + good,
                    good.replace("--label lab-a", "--label $L"), good + "; " + good, good.replace("R7-L01", "R7-L01S")):
            self.assertIsNone(rx.match(bad), bad)


class InputManifest(unittest.TestCase):
    def plan(self):
        return {"batch_id": "OB9020", "revision": 7, "labels": {
            "lab-a": {"index": 1, "path": "DECOMPOSED", "runs": {"OB9020-R7-L01U01": {"role": "UNIT", "files": ["S1"]},
                                                                 "OB9020-R7-L01U02": {"role": "UNIT", "files": ["S2"]},
                                                                 "OB9020-R7-L01S": {"role": "SYNTHESIS", "files": []}}},
            "lab-b": {"index": 2, "path": "SINGLE", "runs": {"OB9020-R7-L02": {"role": "SINGLE", "files": ["S3"]}}}}}

    def test_synthesis_manifest_contains_same_label_unit_records_only(self):
        d = tempfile.mkdtemp(prefix="im-")
        try:
            m = U.input_manifest(d, "OB9020", "sr", self.plan(), "OB9020-R7-L01S")
            cats = [e["category"] for e in m["entries"]]
            self.assertEqual(cats.count("UNIT-RECORDS"), 2)
            self.assertTrue(all("L01U" in e["path"] for e in m["entries"] if e["category"] == "UNIT-RECORDS"))
            u = U.input_manifest(d, "OB9020", "sr", self.plan(), "OB9020-R7-L01U01")
            self.assertNotIn("UNIT-RECORDS", [e["category"] for e in u["entries"]])
            self.assertTrue(any("without sha256" in x for x in U.input_manifest_violations(m, self.plan(), "OB9020", "sr")))
        finally:
            shutil.rmtree(d, ignore_errors=True)

    def test_T95_prohibited_entries_reported(self):
        m = {"run": "OB9020-R7-L01S", "role": "SYNTHESIS", "persisted_outputs": "ALLOWED", "entries": [
            {"path": "P3B-HOLDOUT-SEAL.json", "owner_run": "OB9020-R7-L01S", "category": "PLAN", "sha256": "x", "declared_role": "SYNTHESIS"},
            {"path": "ledger-p3b-r2/OB9020-R7-L02/file-reading-records.jsonl", "owner_run": "OB9020-R7-L01S",
             "category": "UNIT-RECORDS", "sha256": "x", "declared_role": "SYNTHESIS"},
            {"path": "sr/OB9020/lab-b.json", "owner_run": "OB9020-R7-L01S", "category": "SLICE", "sha256": "x",
             "declared_role": "SYNTHESIS"},
            {"path": "app/Models/User.php", "owner_run": "OB9020-R7-L01S", "category": "DECLARED-SYNTHESIS-INPUT",
             "sha256": "x", "declared_role": "SYNTHESIS"}]}
        m["manifest_sha256"] = U.sha(U.canon(m))
        F = U.input_manifest_violations(m, self.plan(), "OB9020", "sr")
        self.assertTrue(any("prohibited path" in x and "HOLDOUT" in x for x in F))
        self.assertTrue(any("not of the same label" in x for x in F))
        self.assertTrue(any("not the run's own label slice" in x for x in F))
        self.assertTrue(any("app/Models" in x for x in F))
        self.assertEqual(len(m["entries"]), 4)                  # reported, never removed


SB_OK = {"sources": ["S0001"], "rule_or_reasoning": "r", "epistemic_class": "SOURCE", "what_says_this": "w",
         "what_would_make_this_wrong": "x", "anti_projection": "a"}


def b3(o):
    """The B3 (G-LOG-0111) failures of an object: the rows' distinctive tags only."""
    return [x for x in U.validation_violations(o) if "(row 7a)" in x or "(row 30a)" in x or "(row 31a)" in x
            or "(row 31d)" in x or "(row 34)" in x or "B2 review 3" in x]


class B3ObjectClosures(unittest.TestCase):
    """B3 / G1.5 row 7a (CONTRACT-WINS, G-LOG-0111): every element whose key set the annex states is closed — an
    unknown key fails with or without an S-id. superseded_by_sources is not in row 7a's list and keeps
    {source_id, position} (position allowed and ignored, B2)."""

    def test_valid_object_has_no_b3_failure(self):
        o = obj(dependency_edges=[{"target_label": "t", "kind": "USAGE", "source_id": "S0001", "quote": "q"}],
                semantic_evidence={"d4": [{"source_id": "S0001", "quote": "q"}], "d5": []},
                census_reading_disagreements=[{"dimension": "d1", "source_id": "S0001", "anchor": "§1", "quote": "q",
                                               "stage1_terms": ["t"]}],
                status_basis={"births.lexical": dict(SB_OK)}, track_composition={"UNCLASSIFIED": 2},
                analysis_date="2026-10-01", author_role="AI-AGENT", generation_parameters={"t": 0})
        o["timeline"][0]["states"]["step"] = "s"
        self.assertEqual(b3(o), [])

    def test_each_closed_element_rejects_an_unknown_key(self):
        cases = {
            "dependency_edges[0]": lambda o: o.update(dependency_edges=[
                {"target_label": "t", "kind": "USAGE", "source_id": "S0001", "quote": "q", "edge_class": "R2-EVIDENCED"}]),
            "semantic_evidence.d5[0]": lambda o: o.update(semantic_evidence={"d4": [], "d5": [
                {"source_id": "S0001", "quote": "q", "note": "x"}]}),
            "census_reading_disagreements[0]": lambda o: o.update(census_reading_disagreements=[
                {"dimension": "d1", "source_id": "S0001", "anchor": "§1", "quote": "q", "stage1_terms": [], "extra": 1}]),
            "absences.d1.supplied_by": lambda o: o["absences"]["d1"]["supplied_by"].update(page=3),
            "timeline[0].states": lambda o: o["timeline"][0]["states"].update(note="n"),
            "status_basis.births·lexical": lambda o: o.update(status_basis={"births.lexical": dict(SB_OK, extra="e")}),
        }
        for where, mut in cases.items():
            o = obj()
            mut(o)
            got = b3(o)
            self.assertEqual(len(got), 1, where)
            self.assertIn(f"{where}: 1 unknown key(s) in a closed element (row 7a)", got[0], where)

    def test_superseded_position_still_allowed(self):
        o = obj(superseded_by_sources=[{"source_id": "S0002", "position": "UNDATED"}])
        self.assertEqual(b3(o), [])

    def test_edge_quote_must_be_a_string(self):
        for q in (5, ["q"], {"q": 1}):
            o = obj(dependency_edges=[{"target_label": "t", "kind": "USAGE", "source_id": "S0001", "quote": q}])
            self.assertTrue(any("dependency_edges[0].quote is not a string (B2 review 3)" in x for x in b3(o)), q)


class B3ObjectDomains(unittest.TestCase):
    """B3 / G1.5 rows 30a, 31a, 31d, 34 (CONTRACT-WINS, G-LOG-0111)."""

    def test_30a_status_basis_text_fields_are_strings(self):
        for k in ("rule_or_reasoning", "what_says_this", "what_would_make_this_wrong"):
            for bad in (["S0001"], {"a": 1}, 7, None):
                o = obj(status_basis={"births.lexical": dict(SB_OK, **{k: bad})})
                self.assertEqual([x for x in b3(o) if "(row 30a)" in x],
                                 [f"R7-U lab-a: status_basis.births·lexical.{k} is not a string (row 30a)"], (k, bad))

    def test_31a_status_basis_epistemic_class(self):
        def fails(fld, cls, rule="ROW-1"):
            o = obj(status_basis={fld: dict(SB_OK, epistemic_class=cls)}, semantic_status_rule=rule)
            return bool([x for x in b3(o) if "(row 31a)" in x])
        self.assertFalse(fails("births.lexical", "SOURCE"))
        self.assertFalse(fails("births.lexical", "INFERENCE"))
        for bad in ("VERIFIED", "DOMAIN-INTERPRETATION", "HYPOTHESIS", "GOVERNANCE", None, ["SOURCE"]):
            self.assertTrue(fails("births.lexical", bad), bad)
        for fld in ("tier", "pair_breakdown", "hub"):
            self.assertFalse(fails(fld, "VERIFIED"), fld)
        for rule in ("ROW-0", "ROW-3", "ROW-4"):
            self.assertFalse(fails("semantic_status", "VERIFIED", rule), rule)
        for rule in ("ROW-1", "ROW-2"):
            self.assertTrue(fails("semantic_status", "VERIFIED", rule), rule)

    def test_31d_track_composition(self):
        for tc, ok in (({}, True), ({"TRACK-A-PHASE-MEASURE": 1, "TRACK-A-VERIFICATION-CLUSTER-UNCONFIRMED": 0,
                                     "TRACK-B-GAP-DISCOVERY": 3, "UNCLASSIFIED": 2}, True),
                       ({"TRACK-C": 1}, False), ({"UNCLASSIFIED": -1}, False), ({"UNCLASSIFIED": 1.5}, False),
                       ({"UNCLASSIFIED": True}, False), ({"UNCLASSIFIED": "2"}, False), (["UNCLASSIFIED"], False)):
            o = obj(track_composition=tc)
            self.assertEqual(not [x for x in b3(o) if "(row 31d)" in x], ok, tc)

    def test_34_object_formats(self):
        for kw, ok in (({"analysis_date": "2026-10-01"}, True), ({"analysis_date": "2026-10-1"}, False),
                       ({"analysis_date": "2026-13-01"}, False), ({"analysis_date": "2026-10-01T00:00:00Z"}, False),
                       ({"analysis_date": 20261001}, False),
                       ({"author_role": "AI-AGENT"}, True), ({"author_role": "HUMAN"}, False),
                       ({"generation_parameters": "default"}, True), ({"generation_parameters": {}}, True),
                       ({"generation_parameters": None}, False), ({"generation_parameters": [1]}, False),
                       ({"generation_parameters": 0}, False)):
            o = obj(**kw)
            self.assertEqual(not [x for x in b3(o) if "(row 34)" in x], ok, kw)


class B3AnnexEEmptyObject(unittest.TestCase):
    """B3 fix (orchestrator instruction): row 34 governs AGENT-authored records. The Annex E EMPTY object (orchestrator
    EMPTY_AUTHOR_ROLE, generation_parameters rule EMPTY-OBJECT v1 / mode DETERMINISTIC-NO-MODEL-CALL) passes every B3
    rule; that role without that rule and mode fails. The constants are imported from the orchestrator."""

    @classmethod
    def setUpClass(cls):
        import p3b_s5_r7_orchestrate as O
        cls.O = O

    def gp(self, **kw):
        return dict({"producer": self.O.EMPTY_PRODUCER, "producer_sha256": "0" * 64, "rule": self.O.EMPTY_OBJECT_V1,
                     "mode": self.O.EMPTY_MODE}, **kw)

    def test_annex_e_object_passes_every_b3_rule(self):
        o = obj(author_role=self.O.EMPTY_AUTHOR_ROLE, generation_parameters=self.gp(), status_basis={},
                track_composition={}, analysis_date="2026-10-01")
        self.assertEqual(b3(o), [])

    def test_annex_e_role_without_the_annex_e_rule_fails(self):
        for gp in (self.gp(rule="OTHER"), self.gp(mode="MODEL-CALL"), "default", {}):
            o = obj(author_role=self.O.EMPTY_AUTHOR_ROLE, generation_parameters=gp)
            self.assertTrue([x for x in b3(o) if "author_role is not AI-AGENT (row 34)" in x], gp)


def reg_rec(**kw):
    r = {"rs_id": "OB9001-R7:OB9001:1001", "working_label": "lab-a", "kind": "OBSERVATION", "topics": ["AMBIGUITY"],
         "epistemic_class": "RESEARCH-OBSERVATION", "supporting_evidence": [{"source_id": "S0001", "quote": "q",
                                                                            "evidence_kind": "CORPUS"}],
         "historical_anchor": [{"source_id": "S0001", "historical_position": "p", "date_basis": "d"}],
         "research_time": "2026-10-01T12:00:00Z", "derived_from_records": [], "author_role": "AI-AGENT",
         "generation_parameters": "default"}
    r.update(kw)
    return r


class B3Register(unittest.TestCase):
    """B3 / G1.5 rows 7a (REG elements), 31b, 32a-e, 34 (CONTRACT-WINS, G-LOG-0111); the register top level stays
    open (row 7b)."""
    RUN = "OB9001-R7"

    def f(self, r, tag=None):
        F = U.register_violations(r, self.RUN, "OB9001")
        return [x for x in F if tag is None or tag in x]

    def test_valid_record_and_open_top_level(self):
        self.assertEqual(self.f(reg_rec()), [])

    def test_non_string_kind_is_no_exception(self):
        """B3-REVIEW finding 1: an agent-written non-string `kind` must never raise (H3: coded failure only)."""
        for k in (["x"], {}, 7):
            with self.subTest(kind=k):
                self.assertIsInstance(self.f(reg_rec(kind=k)), list)
        self.assertEqual(self.f(reg_rec(free_content_key="x")), [])            # row 7b: top level open

    def test_31b_epistemic_class(self):
        for cls in ("RESEARCH-OBSERVATION", "DOMAIN-INTERPRETATION", "EXTERNAL-THEORY-COMPARISON", "RESEARCH-SUGGESTION",
                    "HYPOTHESIS", "THEORY-CANDIDATE"):
            self.assertEqual(self.f(reg_rec(epistemic_class=cls), "(row 31b)"), [], cls)
        for cls in ("SOURCE", "INFERENCE", "VERIFIED", "GOVERNANCE", None):
            self.assertTrue(self.f(reg_rec(epistemic_class=cls), "(row 31b)"), cls)

    def test_32a_topics(self):
        self.assertEqual(self.f(reg_rec(topics=["CONTRADICTION", "VERDICT-EVIDENCE-CONFLICT", "PROPOSED:STATE-MACHINE"]),
                                "(row 32a)"), [])
        for bad in (["contradiction"], ["NEW-TOPIC"], ["PROPOSED:"], [7], "AMBIGUITY"):
            self.assertTrue(self.f(reg_rec(topics=bad), "(row 32a)"), bad)

    def test_32b_claim_type_and_external_correspondence(self):
        for v in ("EMPIRICAL-GENERALIZATION", "HISTORICAL", "DEFINITIONAL", "STRUCTURAL", "EXPLANATORY"):
            self.assertEqual(self.f(reg_rec(claim_type=v), "(row 32b)"), [], v)
        self.assertTrue(self.f(reg_rec(claim_type="CAUSAL"), "(row 32b)"))
        for v in ("CORRESPONDS", "CORRESPONDS-PARTIALLY", "DOES-NOT-CORRESPOND", "NOT-DETERMINED"):
            self.assertEqual(self.f(reg_rec(external_correspondence=v), "(row 32b)"), [], v)
        self.assertTrue(self.f(reg_rec(external_correspondence="MAYBE"), "(row 32b)"))

    def test_32c_execution_impact(self):
        for kind in ("SUGGESTION-RESEARCH", "SUGGESTION-METHOD"):
            for v in ("NONE", "DEFER-TO-P4+", "AFFECTS-METHOD"):
                self.assertEqual(self.f(reg_rec(kind=kind, execution_impact=v), "(row 32c)"), [], (kind, v))
            for v in ("AFFECTS-CURRENT-BATCH", None):
                self.assertTrue(self.f(reg_rec(kind=kind, execution_impact=v), "(row 32c)"), (kind, v))
            self.assertTrue(self.f(reg_rec(kind=kind), "(row 32c)"), kind)                  # required
        k = "METHODOLOGICAL-DEFICIENCY"
        for v in ("NONE", "AFFECTS-CURRENT-BATCH", "AFFECTS-METHOD"):
            self.assertEqual(self.f(reg_rec(kind=k, execution_impact=v), "(row 32c)"), [], v)
        self.assertTrue(self.f(reg_rec(kind=k, execution_impact="DEFER-TO-P4+"), "(row 32c)"))
        self.assertTrue(self.f(reg_rec(kind=k), "(row 32c)"))
        self.assertEqual(self.f(reg_rec(kind="OBSERVATION"), "(row 32c)"), [])               # other kinds: not required

    def test_32d_supporting_evidence_and_7a_closures(self):
        for ev, ok in (({"source_id": "S0001", "anchor": "§2", "evidence_kind": "CORPUS"}, True),
                       ({"source_id": "S0001", "quote": "q", "anchor": "§2", "evidence_kind": "CORPUS"}, True),
                       ({"source_id": "S0001", "evidence_kind": "CORPUS"}, False),
                       ({"quote": "q", "evidence_kind": "CORPUS"}, False),
                       ({"source_id": "S0001", "quote": "", "evidence_kind": "CORPUS"}, False)):
            self.assertEqual(not self.f(reg_rec(supporting_evidence=[ev]), "(row 32d)"), ok, ev)
        ev = {"source_id": "S0001", "quote": "q", "evidence_kind": "CORPUS", "page": 2}
        self.assertTrue(self.f(reg_rec(supporting_evidence=[ev]), "supporting_evidence[0]: 1 unknown key(s) in a closed "
                                                                  "element (row 7a)"))
        ha = {"source_id": "S0001", "historical_position": "p", "date_basis": "d", "order": 1}
        self.assertTrue(self.f(reg_rec(historical_anchor=[ha]), "historical_anchor[0]: 1 unknown key(s) in a closed "
                                                                "element (row 7a)"))

    def test_32e_derived_from_records(self):
        self.assertEqual(self.f(reg_rec(derived_from_records=["OB9001-R7:OB9001:1002"]), "(row 32e)"), [])
        for bad in (["OB9001:1002"], ["OB9002-R7:OB9002:1002"], ["OB9001-R7:OB9001:G1002"], [5], "OB9001-R7:OB9001:1"):
            self.assertTrue(self.f(reg_rec(derived_from_records=bad), "(row 32e)"), bad)

    def test_34_register_formats(self):
        for kw, ok in (({"research_time": "2026-10-01T12:00:00Z"}, True), ({"research_time": "2026-10-01T12:00:00+00:00"}, True),
                       ({"research_time": "2026-10-01"}, False), ({"research_time": "yesterday"}, False),
                       ({"research_time": 1727780000}, False),
                       ({"author_role": "HUMAN"}, False), ({"generation_parameters": None}, False)):
            self.assertEqual(not self.f(reg_rec(**kw), "(row 34)"), ok, kw)

    def test_gap_generation_parameters(self):
        g = {"gap_id": "OB9001-R7:OB9001:G1001", "working_label": "lab-a", "generation_parameters": "default",
             "source_id": "S0001", "dimension": None}     # C3: GAP · source_id and GAP · dimension are required
        self.assertEqual(U.gap_violations(g), [])
        self.assertTrue([x for x in U.gap_violations(dict(g, generation_parameters=[1])) if "(row 34)" in x])


class MetaSubset(unittest.TestCase):
    def test_status_basis_sources_must_be_cited(self):
        o = obj(status_basis={"births.lexical": {"sources": ["S0001"], "what_says_this": "birth [S0001]"}})
        self.assertEqual(U.meta_violations(REG, o), [])
        o = obj(status_basis={"births.lexical": {"sources": ["S0007"], "what_says_this": "x"}}, hindsight_dependency=["S0008"])
        F = U.meta_violations(REG, o)
        self.assertTrue(any("S0007" in x for x in F) and any("S0008" in x for x in F))


class BirthClaimEnumeration(unittest.TestCase):
    """B1 (G-LOG-0111; G1.5 table D-11, package v4.1 §3 H3 'Birth-claim enumeration (18)'): BIRTH claims are enumerated
    only from birth_basis() of each births value; an S-id in a MOVED quote or an ESCALATED reason is not a claim."""
    def births(self, **kw):
        b = dict(obj()["births"])
        b.update(kw)
        return b

    def birth(self, o):
        return {c["id"]: c["whole"] for c in U.claims(REG, o) if c["kind"] == "BIRTH"}

    def test_moved_quote_and_escalated_reason_create_no_birth_claim(self):
        o = obj(births=self.births(lexical="MOVED[S0001, 'renamed from S0002 in S0003']",
                                   conceptual="ESCALATED[TIMESTAMP-ANOMALY: S0004 predates S0005]",
                                   formal="ESCALATED[G-08: sole basis S0006 is SECONDARY-SYNTHESIS]"))
        self.assertEqual(self.birth(o), {"birth:lexical:S0001": True})

    def test_every_basis_form_still_creates_its_claim(self):
        o = obj(births=self.births(conceptual="ESTABLISHED-CONCEPTUAL-BIRTH[S0002]", formal="MOVED[S0001, 'q S0002']",
                                   operational="BIRTH-UNRESOLVED-MTIME-ONLY[S0002]"))
        self.assertEqual(self.birth(o), {"birth:lexical:S0001": True, "birth:conceptual:S0002": True,
                                         "birth:formal:S0001": True, "birth:operational:S0002": False})
        self.assertEqual(U.r5.birth_basis("MOVED[S0001, 'q S0002']"), "S0001")
        self.assertIsNone(U.r5.birth_basis("ESCALATED[G-08: sole basis S0006 is UNKNOWN]"))
        self.assertIsNone(U.r5.birth_basis(None))


BIN = b"\x00\x01binary\x00" * 10
TXT = b"plain text file\n" * 10


def decisions_bytes(recs=None, authority="G-LOG-0096", artifact="BINARY-DECISIONS"):
    recs = recs if recs is not None else [
        {"source_id": "S0001", "decision": "FALSE-HIT", "content_sha256": U.sha(BIN), "authorized_by": authority},
        {"source_id": "S0002", "decision": "NOT-CONSUMED-ESCALATED", "content_sha256": U.sha(BIN), "authorized_by": authority}]
    return json.dumps({"artifact": artifact, "authority": authority, "decisions": recs}, sort_keys=True).encode()


class BinaryDecisionsArtifact(unittest.TestCase):
    """v2.6-DC3 hardening (AG-1 checklist): an invalid decision artifact never lets execution continue silently; a valid
    one applies exactly the governed decisions, with provenance kept."""

    def load(self, raw, authority="G-LOG-0096", sha=None):
        return U.binary_decisions(raw, sha or (U.sha(raw) if raw is not None else "0" * 64), authority)

    def test_valid_artifact_keeps_both_classes_and_provenance(self):
        dec, recs, F = self.load(decisions_bytes())
        self.assertEqual(F, [])
        self.assertEqual(dec, {"S0001": "FALSE-HIT", "S0002": "NOT-CONSUMED-ESCALATED"})
        self.assertEqual(recs["S0001"]["content_sha256"], U.sha(BIN))
        self.assertEqual(recs["S0002"]["authorized_by"], "G-LOG-0096")

    def test_no_header_binding_means_no_decisions(self):
        self.assertEqual(U.binary_decisions(decisions_bytes(), None, None), ({}, {}, []))

    def test_rejections(self):
        good = {"source_id": "S0003", "decision": "FALSE-HIT", "content_sha256": U.sha(BIN), "authorized_by": "G-LOG-0096"}
        cases = {
            "unavailable": (None, None),
            "hash mismatch (tampering / replacement)": (decisions_bytes(), "1" * 64),
            "malformed": (b"{not json", None),
            "empty": (decisions_bytes(recs=[]), None),
            "wrong artifact": (decisions_bytes(artifact="SOMETHING-ELSE"), None),
            "wrong authority": (decisions_bytes(authority="G-LOG-0001"), None),
            "duplicate": (decisions_bytes(recs=[good, dict(good)]), None),
            "EXTRACT": (decisions_bytes(recs=[dict(good, decision="EXTRACT")]), None),
            "unsupported value": (decisions_bytes(recs=[dict(good, decision="MAYBE")]), None),
            "missing content sha": (decisions_bytes(recs=[{k: v for k, v in good.items() if k != "content_sha256"}]), None),
            "record authority ≠ artifact authority": (decisions_bytes(recs=[dict(good, authorized_by="G-LOG-0002")]), None),
        }
        for name, (raw, sha) in cases.items():
            want = sha or (U.sha(raw) if raw is not None else "0" * 64)
            dec, recs, F = U.binary_decisions(raw, want, "G-LOG-0096")
            self.assertTrue(F, name)
            self.assertEqual(dec, {}, f"{name}: an invalid artifact applies NO decision")

    def test_integrity_against_resolver_bytes(self):
        _, recs, _ = self.load(decisions_bytes())
        ok = U.binary_decision_integrity(recs, {"S0001": BIN, "S0002": BIN, "S0009": TXT}, {"S0001", "S0002", "S0009"})
        self.assertEqual(ok, [])
        F = U.binary_decision_integrity(recs, {"S0001": TXT, "S0002": BIN}, {"S0001", "S0002"})
        self.assertTrue(any("not binary" in x for x in F))                       # reader/verifier disagreement
        F = U.binary_decision_integrity(recs, {"S0001": BIN[::-1], "S0002": BIN}, {"S0001", "S0002"})
        self.assertTrue(any("content sha256" in x for x in F))                   # the decided bytes changed
        F = U.binary_decision_integrity(recs, {"S0001": BIN, "S0002": BIN, "S0007": BIN}, {"S0001", "S0002", "S0007"})
        self.assertTrue(any("undecided binary" in x and "S0007" in x for x in F))  # a missing decision
        self.assertEqual(U.binary_decision_integrity(recs, {"S0009": TXT}, {"S0009"}), [])   # decisions for other batches


if __name__ == "__main__":
    unittest.main()
