#!/usr/bin/env python3
"""B3 EVIDENCE (R7 v2.3 §6, W6, HD-5): coverage from witnessed reads; byte-exact anchoring; claim → fact resolution;
reading rule; READ-LOG reconciliation. Synthetic bytes only.
  cd scripts/tests && PYTHONPATH=.:.. python3 -m unittest test_p3b_s5_r7_evidence
"""
import hashlib
import os
import sys
import unittest

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, os.path.dirname(HERE))
import p3b_s5_r7_evidence as E                      # noqa: E402
import p3b_s5_r7_universe as U                      # noqa: E402

r5 = U.r5
RAW = ("alpha beta gamma. The   quoted\n  sentence spans lines. " + "".join(f"filler text line ä {i:05d}\n" for i in range(2500))
       + "filler text line ä repeated\n" * 3 + "tail marker here\n").encode()
PAGES = r5.byte_pages(RAW)


def reads(run, sid, pages):
    out = []
    for k in pages:
        _, rec = r5.byte_page_record(sid, RAW, k, hashlib.sha256(RAW).hexdigest())
        out.append({"kind": "read", "run": run, "source_id": sid, "page": k, "n_pages": len(PAGES),
                    "byte_start": rec["byte_start"], "byte_end": rec["byte_end"], "page_sha256": rec["page_sha256"],
                    "verified": True, "step": 7})
    return out


class Anchoring(unittest.TestCase):
    def iv(self, pages, run="R1"):
        return E.witnessed_intervals(reads(run, "S1", pages), run, "S1")

    def test_exact_on_witnessed_page(self):
        self.assertTrue(E.anchored("alpha beta gamma", RAW, self.iv([1])))

    def test_T29_not_witnessed(self):
        self.assertFalse(E.anchored("alpha beta gamma", RAW, self.iv([2])))

    def test_T63_multiple_occurrences_one_witnessed(self):
        q = "filler text line ä repeated"
        last = len(PAGES)
        self.assertTrue(E.anchored(q, RAW, self.iv([last])))
        self.assertFalse(E.anchored("alpha beta gamma", RAW, self.iv([last])))

    def test_nws_normalization_with_offset_map(self):
        self.assertTrue(E.anchored("The quoted sentence spans lines.", RAW, self.iv([1])))

    def test_T64_non_permitted_normalization(self):
        self.assertFalse(E.anchored("ALPHA BETA GAMMA", RAW, self.iv([1])))

    def test_T65_T66_T67_cross_page(self):
        a, b = PAGES[0][1] - 6, PAGES[0][1] + 6
        q = RAW[a:b].decode("utf-8", errors="strict")
        self.assertTrue(E.anchored(q, RAW, self.iv([1, 2])))
        self.assertFalse(E.anchored(q, RAW, self.iv([1])))
        mixed = E.witnessed_intervals(reads("R1", "S1", [1]) + reads("R2", "S1", [2]), "R1", "S1")
        self.assertFalse(E.anchored(q, RAW, mixed))

    def test_coverage_complete_only_with_all_verified_pages(self):
        cov = E.coverage(reads("R1", "S1", range(1, len(PAGES) + 1)))
        self.assertTrue(cov[("R1", "S1")]["complete"])
        cov = E.coverage(reads("R1", "S1", range(1, len(PAGES))))
        self.assertFalse(cov[("R1", "S1")]["complete"])


class Reconciliation(unittest.TestCase):
    def test_T14_T15_readlog_vs_witness(self):
        w = reads("R1", "S1", [1, 2])
        log = [{"run_id": "R1", "source_ids": ["S1"], "refused": False, "page": {"page": e["page"], "page_sha256": e["page_sha256"]}}
               for e in w]
        self.assertEqual(E.readlog_violations(w, log, 0), [])
        self.assertTrue(E.readlog_violations(w, log[:1], 0))                    # deleted line
        self.assertTrue(E.readlog_violations(w[:1], log, 0))                    # fabricated line
        self.assertTrue(E.readlog_violations(w, log + [{"run_id": "R1", "refused": True, "source_ids": ["S1"]}], 0))  # refusal residue


class AckTokensDerivedNotAttested(unittest.TestCase):
    """H1(a) (G-LOG-0110, package v4.1): the acknowledgement token is a function of the witnessed page sha (R7 W3:
    a consistency check only, never evidence) and is checked on the reader trailer. The agent no longer attests it, so
    an absent or wrong `ack_tokens` field on a WHOLE-FILE record with complete witnessed coverage is not an R7-E failure."""

    def check(self, **extra):
        w = reads("R1", "S1", range(1, len(PAGES) + 1))
        rec = dict({"source_id": "S1", "reading_state": "WHOLE-FILE", "facts": []}, **extra)
        return E.record_violations("R1", {"S1"}, [rec], E.coverage(w), {"S1": RAW}, w)

    def test_absent_ack_field_is_not_a_failure(self):
        self.assertFalse([f for f in self.check() if "acknowledgement" in f])

    def test_wrong_ack_tokens_are_ignored(self):
        self.assertFalse([f for f in self.check(ack_tokens=["ACK-000000000000"]) if "acknowledgement" in f])

    def test_whole_file_still_needs_complete_witnessed_coverage(self):
        w = reads("R1", "S1", range(1, len(PAGES)))
        rec = {"source_id": "S1", "reading_state": "WHOLE-FILE", "facts": []}
        F = E.record_violations("R1", {"S1"}, [rec], E.coverage(w), {"S1": RAW}, w)
        self.assertTrue([f for f in F if "WHOLE-FILE without complete witnessed coverage" in f])


class MalformedAgentRecords(unittest.TestCase):
    """H3 parse robustness (G-LOG-0110, package v4.1 H3, inventory row 68 / P-8): malformed agent-authored content is a
    coded R7-E failure, never an exception."""

    def check(self, recs):
        w = reads("R1", "S1", range(1, len(PAGES) + 1))
        idx = E.facts_index({"R1": [r for r in recs if isinstance(r, dict)]}, {"S1": RAW}, w)
        return E.record_violations("R1", {"S1"}, recs, E.coverage(w), {"S1": RAW}, w), idx

    def test_non_object_fact_and_unhashable_fact_id(self):
        F, idx = self.check([{"source_id": "S1", "reading_state": "WHOLE-FILE",
                              "facts": ["not an object", {"fact_id": ["F1"], "kind": "TIMELINE", "quote": "alpha beta gamma"}]}])
        self.assertTrue([f for f in F if "[PARSE]" in f and "fact" in f])
        self.assertEqual(idx, {})

    def test_non_object_record(self):
        F, _ = self.check(["not an object", {"source_id": "S1", "reading_state": "WHOLE-FILE", "facts": []}])
        self.assertTrue([f for f in F if "[PARSE]" in f and "record" in f])

    def test_non_string_fact_kind(self):
        F, _ = self.check([{"source_id": "S1", "reading_state": "WHOLE-FILE",
                            "facts": [{"fact_id": "F1", "kind": ["TIMELINE"], "quote": "alpha beta gamma"}]}])
        self.assertTrue([f for f in F if "kind" in f])

    def test_malformed_pair_evidence_checks(self):
        for bad in ("a string", [1, 2], 7, [{"pair_id": ["RP1"], "supports": "YES", "quote": "q"}],
                    [{"pair_id": "RP1", "supports": "YES", "quote": ["q"]}]):
            with self.subTest(bad=bad):
                recs = [{"source_id": "S1", "reading_state": "WHOLE-FILE", "facts": [], "pair_evidence_checks": bad}]
                F, _ = self.check(recs)
                self.assertTrue([f for f in F if "[PARSE]" in f and "pair" in f], F)
                for r in E._well_formed_records(recs):
                    for ck in r.get("pair_evidence_checks") or []:
                        self.assertIsInstance(ck, dict)
                        self.assertIsInstance(ck.get("pair_id"), str)

    def test_quote_violations_with_non_object_states(self):
        for st in (5, [1], "x"):
            obj = {"working_label": "lab", "timeline": [{"source_id": "S1", "states": st}]}
            self.assertIsInstance(E.quote_violations(obj, {"S1": RAW}, [], {"R1"}), list)

    def test_facts_not_a_list(self):
        F, _ = self.check([{"source_id": "S1", "reading_state": "WHOLE-FILE", "facts": {"F1": {}}}])
        self.assertTrue([f for f in F if "[PARSE]" in f])


class Claims(unittest.TestCase):
    """H1(c) (G-LOG-0110, package v4.1): no agent-authored claim map. The verifier searches the label's reading-run
    facts for a qualifying fact itself; a failing claim carries a code (precedence RUN-NOT-READING > NO-FACT-OF-KIND >
    FIELD-MISMATCH > UNANCHORED > NOT-WHOLE, i.e. the evaluation order; across candidates the highest-precedence code is
    reported) and the number of candidates examined; the minimal qualifying (run, source, fact_id) under the
    canonical-JSON order is recorded for audit."""

    W_ALL = reads("R1", "S1", range(1, len(PAGES) + 1))
    CLAIM = {"id": "timeline:S1", "kind": "TIMELINE", "source": "S1", "fields": {}, "whole": True}

    def run_claims(self, facts, claim=None, reading_state="WHOLE-FILE", w=None, matches=None):
        w = self.W_ALL if w is None else w
        rec = {"source_id": "S1", "reading_state": reading_state, "facts": facts}
        idx = E.facts_index({"R1": [rec]}, {"S1": RAW}, w)
        return E.claim_violations([claim or self.CLAIM], idx, {"S1": reading_state}, E.coverage(w), {"R1"}, "lab",
                                  matches=matches)

    @staticmethod
    def fact(fid="F1", quote="alpha beta gamma", **kw):
        return dict({"fact_id": fid, "kind": "TIMELINE", "change_candidate": "CONTRADICTS", "quote": quote}, **kw)

    def test_claim_resolves_by_search_and_records_the_match(self):
        m = {}
        self.assertEqual(self.run_claims([self.fact()], matches=m), [])
        self.assertEqual(m, {"timeline:S1": ["R1", "S1", "F1"]})

    def test_no_fact_of_kind(self):
        F = self.run_claims([dict(self.fact(), kind="BIRTH", birth_kind="term")])
        self.assertEqual(len(F), 1)
        self.assertIn("NO-FACT-OF-KIND", F[0])
        self.assertIn("candidates=0", F[0])

    def test_field_mismatch(self):
        claim = dict(self.CLAIM, id="birth:term:S1", kind="BIRTH", fields={"birth_kind": "term"})
        F = self.run_claims([self.fact(kind="BIRTH", birth_kind="concept")], claim=claim)
        self.assertIn("FIELD-MISMATCH", F[0])
        self.assertIn("candidates=1", F[0])

    def test_unanchored(self):
        F = self.run_claims([self.fact(quote="fabricated sentence not in the source")])
        self.assertIn("UNANCHORED", F[0])

    def test_not_whole(self):
        F = self.run_claims([self.fact()], reading_state="READ-PARTIAL", w=self.W_ALL[:-1])
        self.assertIn("NOT-WHOLE", F[0])

    def test_precedence_across_candidates(self):
        claim = dict(self.CLAIM, id="birth:term:S1", kind="BIRTH", fields={"birth_kind": "term"})
        F = self.run_claims([self.fact("F1", kind="BIRTH", birth_kind="concept"),
                             self.fact("F2", kind="BIRTH", birth_kind="term", quote="not in the source at all")], claim=claim)
        self.assertIn("FIELD-MISMATCH", F[0])                 # FIELD-MISMATCH > UNANCHORED
        self.assertIn("candidates=2", F[0])

    def test_deterministic_minimal_match(self):
        m = {}
        self.assertEqual(self.run_claims([self.fact("F2"), self.fact("F10")], matches=m), [])
        self.assertEqual(m["timeline:S1"], ["R1", "S1", "F10"])          # canonical JSON order: "F10" < "F2"

    def test_non_string_fact_id_is_ordered(self):
        m = {}
        self.assertEqual(self.run_claims([self.fact(7), self.fact("F1")], matches=m), [])
        self.assertEqual(m["timeline:S1"][2], "F1")        # canonical JSON: ..."F1"] (0x22) sorts before ...7] (0x37)

    def test_fact_at_another_source_is_not_a_candidate(self):
        """H1C-REVIEW finding 6: a fact recorded under a different source cannot support the claim's source."""
        w = reads("R1", "S2", range(1, len(PAGES) + 1))
        rec = {"source_id": "S2", "reading_state": "WHOLE-FILE", "facts": [self.fact()]}
        idx = E.facts_index({"R1": [rec]}, {"S2": RAW}, w)
        F = E.claim_violations([self.CLAIM], idx, {"S2": "WHOLE-FILE"}, E.coverage(w), {"R1"}, "lab")
        self.assertIn("NO-FACT-OF-KIND", F[0])
        self.assertIn("candidates=0", F[0])

    def test_claim_resolution_and_whole_file(self):
        self.assertEqual(self.run_claims([self.fact()]), [])
        self.assertTrue(self.run_claims([]))
        self.assertTrue(self.run_claims([self.fact()], reading_state="READ-PARTIAL", w=self.W_ALL[:-1]))

    def test_T96_input_read_is_never_evidence(self):
        rec = {"source_id": "S1", "reading_state": "WHOLE-FILE",
               "facts": [{"fact_id": "F1", "kind": "TIMELINE", "change_candidate": "EXTENDS", "quote": "alpha beta gamma"}]}
        inputs_only = [{"kind": "read-input", "run": "R1", "path": "sr/OB/lab.json"}]
        idx = E.facts_index({"R1": [rec]}, {"S1": RAW}, inputs_only)
        self.assertFalse(idx[("R1", "S1", "F1")]["_anchored"])


class DecidedBinaryRowSource(unittest.TestCase):
    """Activation dry-run finding AF-1 (G-LOG-0101): a decided binary that is only a ROW source of a label (no stage-2
    hit there) has no disposition to give. Dispositions are required only for a decided file among the label's stage-2
    files; the other conditions (unread, NOT-CONSUMED, not cited, CONTRACT-DEVIATION for NOT-CONSUMED-ESCALATED) stay."""

    def obj(self, escalate=True, timeline_on_it=False):
        o = {"working_label": "lab", "stage2_dispositions": [], "timeline": [], "escalations": []}
        if escalate:
            o["escalations"].append({"field": "reading", "reason": "CONTRACT-DEVIATION", "detail": "S0675 not consumed (binary)"})
        return o

    def test_row_only_decided_file_passes_without_disposition(self):
        F, ok, fh = E.binary_decision_violations(self.obj(), {"S0675": "NOT-CONSUMED-ESCALATED"}, {"S0675": "NOT-CONSUMED"},
                                                 [], {"R1"}, [], stage2_files=set())
        self.assertEqual((F, ok), ([], {"S0675"}))

    def test_stage2_decided_file_still_needs_a_disposition(self):
        F, ok, _ = E.binary_decision_violations(self.obj(), {"S0675": "NOT-CONSUMED-ESCALATED"}, {"S0675": "NOT-CONSUMED"},
                                                [], {"R1"}, [], stage2_files={"S0675"})
        self.assertTrue(any("no disposition" in x for x in F))

    def test_row_only_decided_file_still_needs_escalation_and_no_citation(self):
        F, _, _ = E.binary_decision_violations(self.obj(escalate=False), {"S0675": "NOT-CONSUMED-ESCALATED"},
                                               {"S0675": "NOT-CONSUMED"}, [], {"R1"}, [], stage2_files=set())
        self.assertTrue(any("CONTRACT-DEVIATION" in x for x in F))
        F, _, _ = E.binary_decision_violations(self.obj(), {"S0675": "NOT-CONSUMED-ESCALATED"}, {"S0675": "NOT-CONSUMED"},
                                               [], {"R1"}, [{"source": "S0675"}], stage2_files=set())
        self.assertTrue(any("cited" in x for x in F))


class RejectedByWholeFile(unittest.TestCase):
    """B2 / G1.5 row 19 (INV R-2): a DIRECT check, independent of the point's class and of claim enumeration: each
    rejected_by member's source has reading state WHOLE-FILE and complete witnessed coverage in a reading run."""

    def o(self, *rb):
        return {"working_label": "lab", "timeline_summary": {"rejected_by": list(rb)}}

    def cov(self, complete):
        return {("R1", "S0002"): {"complete": complete, "have": {1}, "n": 1}}

    def test_whole_and_complete_passes(self):
        self.assertEqual(E.rejected_by_violations(self.o("S0002"), {"S0002": "WHOLE-FILE"}, self.cov(True), {"R1"}), [])
        self.assertEqual(E.rejected_by_violations(self.o(), {}, {}, {"R1"}), [])

    def test_not_whole_or_incomplete_or_foreign_run_fails(self):
        msg = ["R7-E lab: rejected_by member S0002 lacks WHOLE-FILE with complete witnessed coverage (row 19, INV R-2)"]
        for states, cov, reading in (({"S0002": "READ-PARTIAL"}, self.cov(True), {"R1"}),
                                     ({"S0002": "WHOLE-FILE"}, self.cov(False), {"R1"}),
                                     ({"S0002": "WHOLE-FILE"}, self.cov(True), {"R2"}),
                                     ({}, {}, {"R1"})):
            self.assertEqual(E.rejected_by_violations(self.o("S0002"), states, cov, reading), msg, (states, reading))


class B3AnchoredQuoteType(unittest.TestCase):
    """B2 review item 3 (fixed in B3, G-LOG-0111): a non-string or empty / whitespace-only quote is NOT anchored;
    anchored() returns False and never raises; every caller turns it into a clean failure."""
    W = reads("R1", "S1", [1])

    def test_non_string_and_blank_quotes_are_not_anchored(self):
        iv = E.witnessed_intervals(self.W, "R1", "S1")
        for q in (None, "", " ", "  \n\t ", 5, 1.5, ["alpha"], {"q": "alpha"}, b"alpha", True):
            self.assertFalse(E.anchored(q, RAW, iv), repr(q))
        self.assertTrue(E.anchored("alpha", RAW, iv))

    def test_callers_fail_cleanly(self):
        obj = {"working_label": "lab", "dependency_edges": [{"source_id": "S1", "quote": 5}],
               "timeline": [{"source_id": "S1", "states": {"quote": ["x"]}}], "census_reading_disagreements":
               [{"source_id": "S1", "quote": "   "}]}
        F = E.quote_violations(obj, {"S1": RAW}, self.W, {"R1"})
        self.assertEqual(len([x for x in F if "is not anchored on witnessed bytes" in x]), 3, F)
        rec = {"source_id": "S1", "reading_state": "READ-PARTIAL",
               "facts": [{"fact_id": "F1", "kind": "TIMELINE", "change_candidate": "c", "quote": 7}]}
        F = E.record_violations("R1", {"S1"}, [rec], E.coverage(self.W), {"S1": RAW}, self.W)
        self.assertTrue([x for x in F if "quote not anchored" in x], F)
        idx = E.facts_index({"R1": [rec]}, {"S1": RAW}, self.W)
        self.assertFalse(idx[("R1", "S1", "F1")]["_anchored"])


class B3FileReadingRecords(unittest.TestCase):
    """B3 / G1.5 rows 7a (FRR record, fact, pair check closed), 31c (finding, birth_kind enums), 37 (pair-check quotes
    anchored on pages witnessed by the owning run) — CONTRACT-WINS, G-LOG-0111."""
    W1 = reads("R1", "S1", [1])

    def check(self, rec, w=None):
        w = self.W1 if w is None else w
        return E.record_violations("R1", {"S1"}, [rec], E.coverage(w), {"S1": RAW}, w)

    def rec(self, facts=(), checks=(), **kw):
        return dict({"source_id": "S1", "reading_state": "READ-PARTIAL", "facts": list(facts),
                     "pair_evidence_checks": list(checks)}, **kw)

    def tagged(self, F, tag):
        return [x for x in F if tag in x]

    def test_valid_record_has_no_b3_failure(self):
        F = self.check(self.rec(
            facts=[{"fact_id": "F1", "kind": "ABSENCE", "dimension": "d", "finding": "MENTIONS", "quote": "alpha"},
                   {"fact_id": "F2", "kind": "BIRTH", "birth_kind": "formal", "quote": "alpha"}],
            checks=[{"pair_id": "RP1", "supports": "YES", "quote": "beta gamma"},
                    {"pair_id": "RP2", "supports": "NOT-DETERMINABLE"}]))
        self.assertEqual([x for x in F if "(row " in x], [])

    def test_7a_record_fact_and_pair_check_are_closed(self):
        F = self.check(self.rec(ack_tokens=["ACK-1"]))
        self.assertEqual(self.tagged(F, "(row 7a)"),
                         ["R7-E R1 S1: file-reading record: 1 unknown key(s) in a closed element (row 7a)"])
        F = self.check(self.rec(facts=[{"fact_id": "F1", "kind": "TIMELINE", "change_candidate": "c", "quote": "alpha",
                                        "birth_kind": "formal", "offset": 3}]))
        self.assertEqual(self.tagged(F, "(row 7a)"),
                         ["R7-E R1 S1 fact 'F1': 2 unknown key(s) in a closed element of kind TIMELINE (row 7a)"])
        F = self.check(self.rec(checks=[{"pair_id": "RP1", "supports": "YES", "quote": "alpha", "basis": "b"}]))
        self.assertEqual(self.tagged(F, "(row 7a)"),
                         ["R7-E R1 S1: pair check 0: 1 unknown key(s) in a closed element (row 7a)"])

    def test_31c_finding_and_birth_kind_enums(self):
        for fd, ok in (("DEFINES", True), ("MENTIONS", True), ("NONE", True), ("defines", False), ("ABSENT", False)):
            F = self.check(self.rec(facts=[{"fact_id": "F1", "kind": "ABSENCE", "dimension": "d", "finding": fd,
                                            "quote": "alpha"}]))
            self.assertEqual(not self.tagged(F, "finding outside {DEFINES, MENTIONS, NONE} (row 31c)"), ok, fd)
        for bk, ok in (("lexical", True), ("conceptual", True), ("formal", True), ("operational", True),
                       ("governance", True), ("FORMAL", False), ("structural", False), (["formal"], False)):
            F = self.check(self.rec(facts=[{"fact_id": "F1", "kind": "BIRTH", "birth_kind": bk, "quote": "alpha"}]))
            self.assertEqual(not self.tagged(F, "birth_kind outside the five lower-case kinds (row 31c)"), ok, bk)

    def test_37_pair_check_quote_anchored_on_the_owning_runs_witnessed_pages(self):
        tail = "tail marker here"                                   # in the file, but on the last (unwitnessed) page
        msg = "R7-E R1 S1: pair check 0 YES quote not anchored on a page witnessed by the owning run (row 37)"
        F = self.check(self.rec(checks=[{"pair_id": "RP1", "supports": "YES", "quote": tail}]))
        self.assertEqual(self.tagged(F, "(row 37)"), [msg])
        F = self.check(self.rec(checks=[{"pair_id": "RP1", "supports": "NO", "quote": tail}]))
        self.assertEqual(self.tagged(F, "(row 37)"), [msg.replace(" YES ", " NO ")])
        other = reads("R2", "S1", [len(PAGES)])                     # witnessed, but by another run
        F = self.check(self.rec(checks=[{"pair_id": "RP1", "supports": "YES", "quote": tail}]), w=self.W1 + other)
        self.assertEqual(self.tagged(F, "(row 37)"), [msg])
        mine = reads("R1", "S1", [1, len(PAGES)])
        F = self.check(self.rec(checks=[{"pair_id": "RP1", "supports": "YES", "quote": tail}]), w=mine)
        self.assertEqual(self.tagged(F, "(row 37)"), [])
        for ck in ({"pair_id": "RP1", "supports": "NOT-DETERMINABLE"}, {"pair_id": "RP1", "supports": "NOT-DETERMINABLE",
                                                                        "quote": tail}):
            self.assertEqual(self.tagged(self.check(self.rec(checks=[ck])), "(row 37)"), [], ck)
        F = self.check(self.rec(checks=[{"pair_id": "RP1", "supports": "YES"}]))      # YES without a quote
        self.assertEqual(self.tagged(F, "(row 37)"), [msg])


class B4AnchoredQuotePaths(unittest.TestCase):
    """B4 / G1.5 rows 11, 11b (CONTRACT-WINS, G-LOG-0111): the paths of the six anchored quote locations whose quote
    E's anchoring accepts (bytes witnessed by a reading run of the label). Only these are exempt from the layer-A
    pointer-phrase and register-statement tests."""
    W = reads("R1", "S1", [1])
    Q = "alpha beta gamma"
    SIX = {("timeline", 0, "states", "quote"), ("absences", "lexical", "supplied_by", "quote"),
           ("dependency_edges", 0, "quote"), ("semantic_evidence", "d4", 0, "quote"),
           ("semantic_evidence", "d5", 0, "quote"), ("census_reading_disagreements", 0, "quote")}

    def six(self, q):
        return {"working_label": "lab",
                "timeline": [{"source_id": "S1", "states": {"epistemic_class": "SOURCE", "quote": q}}],
                "absences": {"lexical": {"resolution": "FOUND", "supplied_by": {"source_id": "S1", "quote": q}},
                             "formal": {"resolution": "ESCALATED", "supplied_by": {"source_id": "S1", "quote": q}}},
                "dependency_edges": [{"source_id": "S1", "quote": q}],
                "semantic_evidence": {"d4": [{"source_id": "S1", "quote": q}], "d5": [{"source_id": "S1", "quote": q}]},
                "census_reading_disagreements": [{"source_id": "S1", "quote": q}],
                "status_basis": {"x": {"source_id": "S1", "quote": q}}}

    def test_the_six_locations_only_and_not_a_non_found_supplied_by(self):
        self.assertEqual(E.anchored_quote_paths(self.six(self.Q), {"S1": RAW}, self.W, {"R1"}), self.SIX)

    def test_an_unanchored_quote_is_not_exempt(self):
        self.assertEqual(E.anchored_quote_paths(self.six("not in the source bytes"), {"S1": RAW}, self.W, {"R1"}), set())

    def test_unwitnessed_page_or_a_non_reading_run_is_not_exempt(self):
        self.assertEqual(E.anchored_quote_paths(self.six(self.Q), {"S1": RAW}, reads("R1", "S1", [2]), {"R1"}), set())
        self.assertEqual(E.anchored_quote_paths(self.six(self.Q), {"S1": RAW}, reads("R2", "S1", [1]), {"R1"}), set())
        self.assertEqual(E.anchored_quote_paths(self.six(self.Q), {}, self.W, {"R1"}), set())

    def test_malformed_shapes_never_raise(self):
        for o in ({"timeline": {"a": 1}, "absences": [1], "semantic_evidence": "x", "dependency_edges": 5},
                  {"timeline": [{"states": 5}], "absences": {"lexical": "FOUND"}, "semantic_evidence": {"d4": 3}},
                  {"census_reading_disagreements": [None, "q"], "absences": None}):
            self.assertEqual(E.anchored_quote_paths(o, {"S1": RAW}, self.W, {"R1"}), set())

    def test_quote_violations_unchanged_by_the_shared_enumeration(self):
        self.assertEqual(E.quote_violations(self.six(self.Q), {"S1": RAW}, self.W, {"R1"}), [])
        F = E.quote_violations(self.six("not in the source bytes"), {"S1": RAW}, self.W, {"R1"})
        self.assertEqual(len(F), 6, F)


if __name__ == "__main__":
    unittest.main()
