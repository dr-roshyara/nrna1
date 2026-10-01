#!/usr/bin/env python3
"""B4 RECONSTRUCTION (R7 v2.3 §4, DR-01/02; FD-1′a/b/c, FD-2′, FD-3′): summary relations, contradiction relation +
computed precedence (A.10 dated positions only), lifecycle, S3 with the canonical matcher, EMPTY. Synthetic metadata.
  cd scripts/tests && PYTHONPATH=.:.. python3 -m unittest test_p3b_s5_r7_reconstruction
"""
import copy
import itertools
import os
import sys
import unittest

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, os.path.dirname(HERE))
import p3b_s5_r7_reconstruction as C                # noqa: E402

META = {  # S0001 < S0002 dated; S0003 undated (MTIME); S0004 SOURCE_ID-only; S0005 BULK; S0006 same day as S0002
    "S0001": {"best_historical_date_basis": "EXPLICIT", "best_historical_date": "2024-01-01", "order_evidence": "FILENAME-DATESTAMP", "mtime_block": None},
    "S0002": {"best_historical_date_basis": "EXPLICIT", "best_historical_date": "2024-06-01", "order_evidence": "FILENAME-DATESTAMP|SOURCE_ID", "mtime_block": None},
    "S0003": {"best_historical_date_basis": "MTIME", "best_historical_date": 1700000000, "order_evidence": "SOURCE_ID", "mtime_block": None},
    "S0004": {"best_historical_date_basis": "EXPLICIT", "best_historical_date": "2024-02-01", "order_evidence": "SOURCE_ID", "mtime_block": None},
    "S0005": {"best_historical_date_basis": "EXPLICIT", "best_historical_date": "2024-03-01", "order_evidence": "STEP-NUMBER", "mtime_block": "BULK-01"},
    "S0006": {"best_historical_date_basis": "EXPLICIT", "best_historical_date": "2024-06-01", "order_evidence": "INTERNAL-TIMESTAMP", "mtime_block": None}}


def pt(s, cls, conf="CONFIRMED"):
    return {"source_id": s, "change_vs_previous": cls, "date_applies_to_file": conf}


def obj(tl, **summary):
    ts_ = {"later_support": [], "later_refinement": [], "contradicted_by": [], "rejected_by": [], "current_lifecycle": "SOURCE-CLAIMED-ACTIVE"}
    ts_.update(summary)
    return {"working_label": "lab", "timeline": tl, "timeline_summary": ts_, "superseded_by_sources": []}


class Precedence(unittest.TestCase):
    def test_established_only_by_dated_positions(self):
        tl = {p["source_id"]: p for p in [pt("S0001", "FIRST"), pt("S0002", "EXTENDS"), pt("S0003", "EXTENDS"),
                                          pt("S0004", "EXTENDS"), pt("S0005", "EXTENDS"), pt("S0006", "EXTENDS")]}
        P = lambda a, b: C.precedence(a, b, tl, META)
        self.assertEqual(P("S0001", "S0002"), "ESTABLISHED")
        unconf = dict(tl, S0002=pt("S0002", "EXTENDS", conf="NOT-CONFIRMED"))
        self.assertEqual(C.precedence("S0001", "S0002", unconf, META), "NOT-ESTABLISHED")   # file-dated, point not confirmed
        self.assertEqual(P("S0002", "S0001"), "NOT-ESTABLISHED")
        for undated in ("S0003", "S0004", "S0005"):
            self.assertEqual(P("S0001", undated), "NOT-ESTABLISHED", undated)
        self.assertEqual(P("S0002", "S0006"), "NOT-ESTABLISHED")                   # same day: not established

    def test_precedence_is_a_strict_partial_order_exhaustively(self):
        tl = {s: pt(s, "EXTENDS") for s in META}
        rel = {(a, b) for a, b in itertools.product(META, META) if C.precedence(a, b, tl, META) == "ESTABLISHED"}
        for a in META:
            self.assertNotIn((a, a), rel)                                          # irreflexive
        for a, b in rel:
            self.assertNotIn((b, a), rel)                                          # asymmetric
        for (a, b), (b2, c) in itertools.product(rel, rel):
            if b == b2:
                self.assertIn((a, c), rel)                                         # transitive

    def test_never_array_order(self):
        tl = [pt("S0003", "FIRST", "NOT-CONFIRMED"), pt("S0004", "EXTENDS")]
        self.assertEqual(C.precedence("S0003", "S0004", {p["source_id"]: p for p in tl}, META), "NOT-ESTABLISHED")


class SummaryRelations(unittest.TestCase):
    def test_T72_S4_restates_S3_may_contradict_S1(self):
        o = obj([pt("S0001", "FIRST"), pt("S0002", "CONTRADICTS"), pt("S0006", "RESTATES")],
                contradicted_by=[{"source_id": "S0002", "contradicts": "S0001"}, {"source_id": "S0006", "contradicts": "S0001"}])
        self.assertEqual(C.summary_violations(o, META), [])

    def test_T73_contradicts_point_missing_from_contradicted_by(self):
        o = obj([pt("S0001", "FIRST"), pt("S0002", "CONTRADICTS")])
        self.assertTrue(any("CONTRADICTS point S0002" in x for x in C.summary_violations(o, META)))

    def test_retracts_obligation_and_first_point_without_predecessor(self):
        o = obj([pt("S0001", "FIRST"), pt("S0002", "RETRACTS")])
        self.assertTrue(any("rejected_by" in x for x in C.summary_violations(o, META)))
        o = obj([pt("S0001", "CONTRADICTS")])
        self.assertTrue(any("no predecessor" in x for x in C.summary_violations(o, META)))

    def test_T74_lateness_requires_established_precedence(self):
        """B2 / D-5 (G-LOG-0111; V29-PENDING OPEN 3): later_* lists are CANDIDATES. An entry without verifier-derived
        ESTABLISHED precedence is filtered out (reported), not a failure."""
        ok = obj([pt("S0001", "FIRST"), pt("S0002", "EXTENDS")], later_refinement=["S0002"])
        self.assertEqual(C.summary_violations(ok, META), [])
        self.assertEqual(C.later_dropped(ok, META), {"later_support": [], "later_refinement": []})
        cand = obj([pt("S0001", "FIRST"), pt("S0003", "EXTENDS")], later_refinement=["S0003"])
        self.assertEqual(C.summary_violations(cand, META), [])                     # filtered, not failed
        self.assertEqual(C.later_dropped(cand, META), {"later_support": [], "later_refinement": ["S0003"]})
        unconf = obj([pt("S0001", "FIRST"), pt("S0002", "RESTATES", "NOT-CONFIRMED")], later_support=["S0002"])
        self.assertEqual(C.summary_violations(unconf, META), [])
        self.assertEqual(C.later_dropped(unconf, META), {"later_support": ["S0002"], "later_refinement": []})

    def test_D5_filtering_keeps_membership_and_class_checks(self):
        o = obj([pt("S0001", "FIRST"), pt("S0003", "EXTENDS")], later_support=["S0003"])
        self.assertTrue(any("FD-1′b" in x for x in C.summary_violations(o, META)))  # class rule still FAILS
        o = obj([pt("S0001", "FIRST")], later_refinement=["S0009"])
        self.assertTrue(any("not a timeline point" in x for x in C.summary_violations(o, META)))
        self.assertEqual(C.later_dropped(o, META)["later_refinement"], [])           # a non-point is failed, not filtered

    def test_D5_derived_positions_report(self):
        o = obj([pt("S0001", "FIRST"), pt("S0002", "EXTENDS", "NOT-CONFIRMED"), pt("S0003", "EXTENDS")],
                later_refinement=["S0003"])
        o["superseded_by_sources"] = [{"source_id": "S0002"}, {"source_id": "S0003", "position": "2099-01-01"}]
        self.assertEqual(C.derived_positions(o, META),
                         {"timeline": {"S0001": "2024-01-01", "S0002": "UNDATED", "S0003": "UNDATED"},
                          "superseded_by_sources": {"S0002": "2024-06-01", "S0003": "UNDATED"},
                          "later_dropped": {"later_support": [], "later_refinement": ["S0003"]}})

    def test_FD1b_extends_belongs_to_later_refinement_not_support(self):
        o = obj([pt("S0001", "FIRST"), pt("S0002", "EXTENDS")], later_support=["S0002"])
        self.assertTrue(any("later_support" in x for x in C.summary_violations(o, META)))

    def test_T75_summary_entry_not_a_timeline_point(self):
        o = obj([pt("S0001", "FIRST"), pt("S0002", "RESTATES")], later_support=["S0009"])
        self.assertTrue(any("not a timeline point" in x for x in C.summary_violations(o, META)))

    def test_T44_T46_T47_T48_contradiction_relation(self):
        und = obj([pt("S0003", "FIRST", "NOT-CONFIRMED"), pt("S0004", "CONTRADICTS", "NOT-CONFIRMED")],
                  contradicted_by=[{"source_id": "S0004", "contradicts": "S0003"}])
        self.assertEqual(C.summary_violations(und, META), [])                      # NOT-ESTABLISHED contradiction: valid
        for rel, needle in (({"source_id": "S0002", "contradicts": "S0009"}, "not a timeline point"),
                            ({"source_id": "S0002", "contradicts": "S0002"}, "itself")):
            o = obj([pt("S0001", "FIRST"), pt("S0002", "CONTRADICTS")],
                    contradicted_by=[{"source_id": "S0002", "contradicts": "S0001"}, rel])
            self.assertTrue(any(needle in x for x in C.summary_violations(o, META)), needle)


class Lifecycle(unittest.TestCase):
    def test_FD3_and_derived_position(self):
        o = obj([pt("S0001", "FIRST")], current_lifecycle="SOURCE-CLAIMED-SUPERSEDED")
        self.assertTrue(C.lifecycle_violations(o, META))
        o["superseded_by_sources"] = [{"source_id": "S0002", "position": "2024-06-01"}]
        self.assertEqual(C.lifecycle_violations(o, META), [])
        o["superseded_by_sources"] = [{"source_id": "S0003", "position": "UNDATED"}]
        self.assertEqual(C.lifecycle_violations(o, META), [])
        o2 = obj([pt("S0001", "FIRST")])
        o2["superseded_by_sources"] = [{"source_id": "S0002", "position": "2024-06-01"}]
        self.assertTrue(C.lifecycle_violations(o2, META))                          # list without SUPERSEDED lifecycle

    def test_D5_row22_position_is_derived_not_attested(self):
        """B2 / D-5, row 22: the agent's position is not required (absent passes) and, if present, ignored (the
        verifier derives it: C.file_position, reported under derived_positions)."""
        o = obj([pt("S0001", "FIRST")], current_lifecycle="SOURCE-CLAIMED-SUPERSEDED")
        for e in ({"source_id": "S0002"}, {"source_id": "S0003", "position": "2023-11-14"},
                  {"source_id": "S0002", "position": "UNDATED"}):
            o["superseded_by_sources"] = [e]
            self.assertEqual(C.lifecycle_violations(o, META), [], e)


class EdgeClassDerived(unittest.TestCase):
    """B2 / D-6: dependency_edges[*].edge_class is derived by the verifier (R2-EVIDENCED iff quote and source_id;
    else R1-STRUCTURAL, whose source must be a plan row source). The agent's edge_class is ignored."""

    def edges(self, *es):
        return {"working_label": "lab", "dependency_edges": list(es), "births": {}}

    def test_derived_class(self):
        self.assertEqual(C.derived_edge_class({"source_id": "S0002", "quote": "q"}), "R2-EVIDENCED")
        for e in ({"source_id": "S0002"}, {"quote": "q"}, {"source_id": "S0002", "quote": ""}, {}):
            self.assertEqual(C.derived_edge_class(e), "R1-STRUCTURAL", e)

    def test_b3_r2_needs_a_non_empty_string_quote(self):
        """B2 review item 3 (fixed in B3): a non-string or whitespace-only quote cannot make an edge R2."""
        for q in (" ", "\n\t ", 5, ["q"], {"q": 1}, True):
            self.assertEqual(C.derived_edge_class({"source_id": "S0002", "quote": q}), "R1-STRUCTURAL", repr(q))
        self.assertEqual(C.derived_edge_class({"source_id": 7, "quote": "q"}), "R1-STRUCTURAL")

    def test_agent_edge_class_absent_or_wrong_is_ignored(self):
        for ec in (None, "R1-STRUCTURAL", "BOGUS"):
            e = {"target_label": "t", "kind": "k", "source_id": "S0002", "quote": "q"}
            if ec:
                e["edge_class"] = ec
            self.assertEqual(C.edge_and_s2_violations(self.edges(e), {"S0001"}), [], ec)

    def test_r1_must_be_grounded_in_a_row_source(self):
        ok = {"target_label": "t", "kind": "k", "source_id": "S0001", "edge_class": "R2-EVIDENCED"}
        self.assertEqual(C.edge_and_s2_violations(self.edges(ok), {"S0001"}), [])
        bad = {"target_label": "t", "kind": "k", "source_id": "S0002"}
        self.assertEqual(C.edge_and_s2_violations(self.edges(bad), {"S0001"}),
                         ["R7-R lab: edge to t: derived R1-STRUCTURAL (no quote with a source_id) "
                          "not grounded in a row source [D-6]"])


class ContestedD4EveryRelation(unittest.TestCase):
    """B2 / row 20 (INV R-3): CONTESTED with ROW-1 ⇒ EVERY contradicted_by source has a semantic_evidence.d4 entry."""

    def o(self, d4):
        x = obj([pt("S0001", "FIRST"), pt("S0002", "CONTRADICTS"), pt("S0006", "CONTRADICTS")],
                contradicted_by=[{"source_id": "S0002", "contradicts": "S0001"}, {"source_id": "S0006", "contradicts": "S0002"}])
        x.update(semantic_status="CONTESTED", semantic_status_rule="ROW-1",
                 semantic_evidence={"d4": [{"source_id": s, "quote": "q"} for s in d4], "d5": []})
        return x

    def test_every_relation(self):
        self.assertEqual(C.summary_violations(self.o(["S0002", "S0006"]), META), [])
        self.assertEqual([x for x in C.summary_violations(self.o(["S0002"]), META) if "d4" in x],
                         ["R7-R lab: CONTESTED (ROW-1, D4): contradicted_by source S0006 has no semantic_evidence.d4 "
                          "entry (every relation, INV R-3)"])
        self.assertEqual(len([x for x in C.summary_violations(self.o([]), META) if "d4" in x]), 2)


class S3(unittest.TestCase):
    def test_canonical_matcher_ranges_and_slash_enumeration(self):
        for t in ("S0101-S0120", "S0101 through S0120", "S0101..S0120", "S0101–S0120", "between S0101 and S0120",
                  "S0101 up to S0120", "S0101‐S0120"):
            self.assertTrue(C.s3_violations([{"x": t}], "lab", "R", "B"), t)
        for t in ("S0957/S2361", "S0957 / S2361", "S0957, S2361"):
            self.assertEqual(C.s3_violations([{"x": t}], "lab", "R", "B"), [], t)

    def test_pointer_variants_normalized(self):
        for t in ("see  the register", "see the register", "rs-id 4", "cf. register", "B：3"):
            self.assertTrue(C.s3_violations([{"working_label": "lab", "note": t}], "lab", "R", "B", layer_a={0}), t)


# B4 / G1.5 rows 10 (CODE-WINS) and 11 (CONTRACT-WINS, restricted), G-LOG-0111
G12_PHRASES = ("see register", "see the register", "research register", "register record", "register id",
               "register entry", "rs_id", "register OBSERVATION", "register GAP", "register HYPOTHESIS",
               "register STRUCTURE-CANDIDATE", "register SCHEMA-LIMITATION", "register METHODOLOGICAL-DEFICIENCY",
               "register SUGGESTION-METHOD")
S3_PHRASES = ("research-register", "rs-id", "rs id", "rsid", "cf register", "cf. register", "cf the register",
              "cf. the register")
PH = "see the register entry"
TLQ = ("timeline", 0, "states", "quote")
PTR = "pointer phrase in layer A outside an anchored quote"
RID = "register id in layer A (full text, row 10)"


class B4PointerUnionS3(unittest.TestCase):
    def o(self, q=PH, **extra):
        return dict({"working_label": "lab", "timeline": [{"source_id": "S0001", "states": {"epistemic_class": "SOURCE",
                                                                                            "quote": q}}]}, **extra)

    def s3(self, rec, anchored=None):
        return C.s3_violations([rec], "lab", "B-R7", "B", layer_a={0}, anchored=anchored)

    def test_one_list_covers_both_old_lists_case_insensitive(self):
        for p in G12_PHRASES + S3_PHRASES:
            for t in (p, p.upper(), p.lower()):
                self.assertTrue(C.POINTER_R7.search(t), t)
        for t in ("registered", "the register", "registry id", "cf. registry", "see registers"):
            self.assertIsNone(C.POINTER_R7.search(t), t)

    def test_S3_now_carries_the_G12_register_kind_phrases(self):
        for p in G12_PHRASES:
            self.assertTrue([x for x in self.s3({"working_label": "lab", "note": f"x {p} 3"}) if PTR in x], p)

    def test_whitespace_normalized_inside_a_string(self):
        for t in ("see\nthe register", "see \t the\n register", "register\nOBSERVATION", "cf.\nregister"):
            self.assertTrue([x for x in self.s3({"working_label": "lab", "note": t}) if PTR in x], repr(t))

    def test_anchored_quote_with_a_pointer_phrase_passes(self):
        self.assertEqual(self.s3(self.o(), anchored={0: {TLQ}}), [])

    def test_the_same_quote_unanchored_fails(self):
        for a in (None, {}, {0: set()}, {1: {TLQ}}):
            self.assertTrue([x for x in self.s3(self.o(), anchored=a) if PTR in x], a)

    def test_a_quote_key_at_a_non_anchored_location_fails(self):
        o = self.o(absences={"formal": {"resolution": "ESCALATED", "supplied_by": {"source_id": "S0001", "quote": PH}}})
        self.assertTrue([x for x in self.s3(o, anchored={0: {TLQ}}) if PTR in x])
        o = self.o(dependency_edges=[{"source_id": "S0001", "quote": PH}])
        self.assertTrue([x for x in self.s3(o, anchored={0: {TLQ}}) if PTR in x])

    def test_any_other_field_fails(self):
        self.assertTrue([x for x in self.s3(self.o(note=PH), anchored={0: {TLQ}}) if PTR in x])

    def test_rsid_ranges_quarantine_on_the_full_text_even_in_an_anchored_quote(self):
        for q in ("B:3", "B#3", "B-R7:B:4", "B : 5"):
            self.assertTrue([x for x in self.s3(self.o(q), anchored={0: {TLQ}}) if RID in x], q)
        self.assertTrue([x for x in self.s3(self.o("S0001-S0009"), anchored={0: {TLQ}}) if "S-id range" in x])
        qh = lambda txt, label, sets: (1, 0) if PH in txt else (0, 0)
        F = C.s3_violations([self.o()], "lab", "B-R7", "B", qh, None, layer_a={0}, anchored={0: {TLQ}})
        self.assertTrue([x for x in F if "quarantine hit" in x])

    def test_non_layer_a_records_unchanged(self):
        self.assertEqual(C.s3_violations([{"x": PH}], "lab", "R", "B"), [])

    def test_review_2a_format_characters_do_not_hide_a_phrase(self):
        for t in ("see​register", "see‍the register", "regis­ter id", "rs​id", "cf.⁠register"):
            self.assertTrue([x for x in self.s3({"working_label": "lab", "note": t}) if PTR in x], repr(t))

    def test_review_1_anchoring_undetermined_pointer_hits_are_separated(self):
        und = C.s3_anchoring_undetermined(self.o(), "lab", "B-R7", "B", {TLQ}, {TLQ})
        self.assertTrue([x for x in und if PTR in x])
        self.assertEqual(self.s3(self.o(), anchored={0: {TLQ}}), [])
        self.assertEqual(C.s3_anchoring_undetermined(self.o(), "lab", "B-R7", "B", {TLQ}, set()), [])
        o2 = self.o(note=PH)                                # definite outside the six locations: F, never U
        self.assertEqual(C.s3_anchoring_undetermined(o2, "lab", "B-R7", "B", {TLQ}, {TLQ}), [])
        self.assertTrue([x for x in self.s3(o2, anchored={0: {TLQ}}) if PTR in x])
        o3 = self.o("B#3")                                  # register ids stay definite on the full text
        self.assertEqual(C.s3_anchoring_undetermined(o3, "lab", "B-R7", "B", {TLQ}, {TLQ}), [])
        self.assertTrue([x for x in self.s3(o3, anchored={0: {TLQ}}) if RID in x])


class FirstEqualsBirths(unittest.TestCase):
    def test_first_kind_derived_from_births(self):
        o = obj([pt("S0001", "FIRST")], first_lexical="S0001")
        o["births"] = {"lexical": "ESTABLISHED-LEXICAL-BIRTH[S0001]"}
        self.assertEqual(C.summary_violations(o, META), [])
        o["timeline_summary"]["first_lexical"] = "S0002"
        self.assertTrue(any("first_lexical" in x for x in C.summary_violations(o, META)))


class S2RowSourcesR7(unittest.TestCase):
    def test_r7_s2_uses_birth_cited(self):
        """B1 review finding 7 (G1.5 row 23): the R7 path runs S2 over birth_cited(), not every token."""
        o = {"working_label": "lab", "births": {"lexical": "MOVED[S0001, 'was S0009']",
                                                 "formal": "ESCALATED[G-08: sole basis S0006 is UNKNOWN]"}}
        self.assertEqual(C.edge_and_s2_violations(o, {"S0001"}),
                         ["R7-R S2: births.formal cites S0006, not a row source of the label"])


if __name__ == "__main__":
    unittest.main()
