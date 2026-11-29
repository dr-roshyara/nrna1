#!/usr/bin/env python3
"""C2 (G-LOG-0110, G-LOG-0111; package v4.1 §3 H2 step 6): the R7 agent-output ANNEX (addendum §3.5, the table between
the R7-ANNEX markers) is loaded by the verifier like the REGISTRY — from the frozen addendum, sha-checked — and is the
authority for the closed key and value sets the verifier checks. Two parts:
  1. the loader (U.load_annex / U.load_frozen_annex; malformed tables are contract violations, never exceptions);
  2. the wiring: every hard-coded closed set is either LOADED from the annex at runtime (U.ANNEX_BOUND) or KEPT as a
     constant with an equality test against the annex here (a value the table states in prose).
No corpus, no repository write.
  cd scripts/tests && PYTHONPATH=.:.. python3 -m unittest test_p3b_s5_r7_annex
"""
import collections
import os
import re
import sys
import unittest

HERE = os.path.dirname(os.path.abspath(__file__))
SCRIPTS = os.path.dirname(HERE)
CR = os.path.dirname(SCRIPTS)
sys.path.insert(0, SCRIPTS)
import p3b_s5_r7_universe as U                      # noqa: E402
import p3b_s5_r7_evidence as E                      # noqa: E402
import p3b_s5_verify as V                           # noqa: E402

RAW = open(os.path.join(CR, U.ADDENDUM_PATH), "rb").read()
TEXT = RAW.decode("utf-8")
ROWS, AF = U.load_frozen_annex(CR) if hasattr(U, "load_frozen_annex") else ([], ["no annex loader"])


def row(art, key):
    hits = [r for r in ROWS if r["artifact"] == art and r["key"] == key]
    assert len(hits) == 1, (art, key, len(hits))
    return hits[0]


def braced(cell):
    """The items of the first {...} in a cell (backticks and the optional mark `?` removed)."""
    m = re.search(r"\{([^{}]*)\}", cell)
    return [x.strip().strip("`").rstrip("?") for x in m.group(1).split(",")]


def with_annex_body(body):
    """The addendum with the annex table body replaced (markers kept)."""
    a, rest = TEXT.split(U.ANNEX_BEGIN, 1)
    _, b = rest.split(U.ANNEX_END, 1)
    return (a + U.ANNEX_BEGIN + "\n" + body + "\n" + U.ANNEX_END + b).encode("utf-8")


HEADER = "| artifact | key | type | required | domain/format | rule | source |\n|---|---|---|---|---|---|---|"


class Loader(unittest.TestCase):
    def test_frozen_annex_loads_without_violation(self):
        self.assertEqual(AF, [])
        self.assertEqual(len(ROWS), 211)
        self.assertEqual(set(ROWS[0]) >= {"artifact", "artifacts", "key", "type", "required", "domain", "rule", "source",
                                          "status", "address"}, True)

    def test_row_counts_equal_the_addendum_s_own_mechanical_count(self):
        line = next(l for l in TEXT.splitlines() if l.startswith("**Row counts**"))
        by_art = dict((m.group(1), int(m.group(2))) for m in
                      re.finditer(r"([A-Z][A-Z, -]*?) (\d+)(?= ·|\. By code)", line.split("By artifact:")[1]))
        self.assertEqual(by_art, dict(collections.Counter(r["artifact"] for r in ROWS)))
        stated = dict((k, int(n)) for n, k in [(m.group(2), m.group(1)) for m in
                                               re.finditer(r"(PENDING|impl|doc|agree|partial) (\d+)", line)])
        got = collections.Counter(r["status"] or "agree" for r in ROWS)     # see test_rows_without_a_status_token
        self.assertEqual(stated, dict(got))

    def test_rows_without_a_status_token(self):
        # ANNEX DEFECT reported by C2 (two census rows stated no code status) — fixed by C3: anchor is `impl (C3)`,
        # stage1_terms is `doc`; every row now states a status, and the stated counts are mechanical.
        self.assertEqual(sorted(r["address"] for r in ROWS if r["status"] is None), [])
        # C4: its "heading or §-anchor" / "never a line number" clauses are not checked (marked), so the row is partial
        self.assertEqual(row("OBJ", "census_reading_disagreements[*].anchor")["status"], "partial")
        self.assertEqual(row("OBJ", "census_reading_disagreements[*].stage1_terms")["status"], "doc")

    def test_c4_partial_status_token(self):
        """C4 (G-LOG-0110/0111; C-REVIEW MATERIAL-1): a row whose enforced clauses keep their status while other clauses
        are marked unenforced states the status `partial` (legend); READ-PARTIAL is a value, never the token."""
        self.assertEqual(U._annex_status("AD:1; agree; partial (C4: the unenforced clauses are marked)"), "partial")
        self.assertEqual(U._annex_status("AD:1; impl B3 `00d4e163a`; partial (C4)"), "partial")
        self.assertEqual(U._annex_status("READ-PARTIAL is a state; agree"), "agree")
        self.assertEqual(U._annex_status("AD:1; PENDING: x"), "PENDING")
        self.assertIn("- `partial` (C4", TEXT.split(U.ANNEX_BEGIN)[0].split("**Code status**")[1])

    def test_pending_rows_are_the_six_the_addendum_names(self):
        self.assertEqual(sorted(r["address"] for r in ROWS if r["status"] == "PENDING"),
                         sorted(["OBJ · stage2_dispositions[*]", "OBJ · stage2_dispositions[*].method", "REG · topics",
                                 "REG · research_time", "REG · test_plan_sha256", "REG · external_correspondence"]))

    def test_artifact_codes_equal_the_addendum_s_code_table(self):
        part = TEXT.split("**Artifact codes:**")[1].split("Placeholders:")[0]
        codes = set()
        for l in part.strip().splitlines()[2:]:
            codes |= {c.strip() for c in l.strip("|").split("|")[0].split(",")}
        self.assertEqual(codes, set(U.ANNEX_ARTIFACTS))

    def test_escaped_pipe_is_one_cell(self):
        self.assertIn("relationship|basis", row("OBJ", "pair_breakdown")["domain"])

    def test_modified_bytes_are_detected(self):
        rows, F = U.load_annex(RAW + b" ")
        self.assertEqual(len(rows), 211)
        self.assertTrue(any("differ from the frozen sha256" in x for x in F))

    def test_missing_markers(self):
        rows, F = U.load_annex(TEXT.replace(U.ANNEX_BEGIN, "").encode("utf-8"))
        self.assertEqual(rows, [])
        self.assertTrue(any("annex markers" in x for x in F))

    def test_no_row(self):
        _, F = U.load_annex(with_annex_body(HEADER))
        self.assertTrue(any("annex has no row" in x for x in F))

    def test_wrong_header(self):
        _, F = U.load_annex(with_annex_body(HEADER.replace("| rule |", "| rules |") + "\n| OBJ | k | str | — | — | — | agree |"))
        self.assertTrue(any("annex header" in x for x in F))

    def test_wrong_cell_count(self):
        _, F = U.load_annex(with_annex_body(HEADER + "\n| OBJ | k | str | — | — | agree |"))
        self.assertTrue(any("6 cells" in x for x in F))

    def test_duplicate_address(self):
        _, F = U.load_annex(with_annex_body(HEADER + "\n| OBJ | k | str | — | — | — | agree |"
                                                     "\n| OBJ | k | int | — | — | — | agree |"))
        self.assertTrue(any("duplicate row address OBJ · k" in x for x in F))

    def test_duplicate_after_expanding_a_multi_code_cell(self):
        _, F = U.load_annex(with_annex_body(HEADER + "\n| OBJ, REG | k | str | — | — | — | agree |"
                                                     "\n| OBJ | k | int | — | — | — | agree |"))
        self.assertTrue(any("duplicate row address OBJ · k" in x for x in F))

    def test_unknown_artifact_code(self):
        _, F = U.load_annex(with_annex_body(HEADER + "\n| OBJ, XYZ | k | str | — | — | — | agree |"))
        self.assertTrue(any("unknown artifact code 'XYZ'" in x for x in F))

    def test_malformed_input_never_raises(self):
        for raw in (b"\xff\xfe", b"", U.ANNEX_BEGIN.encode() + b"|x|" + U.ANNEX_END.encode()):
            rows, F = U.load_annex(raw)
            self.assertTrue(F)

    def test_load_contract_carries_annex_violations(self):
        reg, cons, F = U.load_frozen_contract(CR)
        self.assertEqual(F, [])
        _, _, F = U.load_contract(with_annex_body(HEADER))
        self.assertTrue(any("annex has no row" in x for x in F))


class RuntimeBound(unittest.TestCase):
    """Constants the verifier LOADS from the annex at runtime (U.ANNEX_BOUND: name → (artifact, key)). The literal
    values below are the pre-C2 hard-coded constants: loading changed no behaviour."""
    PRE_C2 = {
        "STATES_KEYS": {"epistemic_class", "quote", "step"},
        "EDGE_KEYS": {"target_label", "kind", "source_id", "quote"},
        "D45_KEYS": {"source_id", "quote"},
        "CENSUS_KEYS": {"dimension", "source_id", "anchor", "quote", "stage1_terms"},
        "SUPPLIED_BY_KEYS": {"source_id", "anchor", "quote"},
        "STATUS_BASIS_KEYS": {"sources", "rule_or_reasoning", "epistemic_class", "what_says_this",
                              "what_would_make_this_wrong", "anti_projection"},
        "SUPPORTING_EVIDENCE_KEYS": {"source_id", "anchor", "quote", "evidence_kind"},
        "HISTORICAL_ANCHOR_KEYS": {"source_id", "historical_position", "date_basis"},
        "TRACK_TAGS": {"TRACK-A-PHASE-MEASURE", "TRACK-A-VERIFICATION-CLUSTER-UNCONFIRMED", "TRACK-B-GAP-DISCOVERY",
                       "UNCLASSIFIED"},
        "REG_EPISTEMIC": {"RESEARCH-OBSERVATION", "DOMAIN-INTERPRETATION", "EXTERNAL-THEORY-COMPARISON",
                          "RESEARCH-SUGGESTION", "HYPOTHESIS", "THEORY-CANDIDATE"},
        "SEED_TOPICS": {"CONTRADICTION", "AMBIGUITY", "HIDDEN-DISTINCTION", "POSSIBLE-DUPLICATE", "TERMINOLOGY-INSTABILITY",
                        "TYPE-DRIFT", "INVARIANT-CANDIDATE", "TRANSITION-RULE-CANDIDATE", "MATHEMATICAL-STRUCTURE",
                        "MEASUREMENT-PROBLEM", "COUNTEREXAMPLE", "ONTOLOGY-GAP", "UNRESOLVED-RELATIONSHIP",
                        "IMPORTANT-ABSENCE", "HINDSIGHT-RISK", "CROSS-TRACK", "VERDICT-EVIDENCE-CONFLICT"},
        "CLAIM_TYPES": {"EMPIRICAL-GENERALIZATION", "HISTORICAL", "DEFINITIONAL", "STRUCTURAL", "EXPLANATORY"},
        "EXTERNAL_CORRESPONDENCE": {"CORRESPONDS", "CORRESPONDS-PARTIALLY", "DOES-NOT-CORRESPOND", "NOT-DETERMINED"},
        "TL_SUMMARY_KEYS": {"first_lexical", "first_conceptual", "first_formal", "first_operational", "first_governance",
                            "later_support", "later_refinement", "contradicted_by", "rejected_by", "current_lifecycle"},
        "RECORD_KEYS": {"source_id", "reading_state", "facts", "pair_evidence_checks"},
        "FACT_BASE_KEYS": {"fact_id", "kind", "quote"},
        "PAIR_CHECK_KEYS": {"pair_id", "supports", "quote"},
    }
    PRE_C2_FACT_KINDS = {"TIMELINE": ("change_candidate",), "BIRTH": ("birth_kind",), "ABSENCE": ("dimension", "finding"),
                         "DEPENDENCY": ("target_label",), "CONTRADICTION": ("contradicts_source",),
                         "TWO-CONCEPT": ("concepts",), "LIFECYCLE": ("lifecycle",), "CENSUS": ("dimension",),
                         "OMQ14": ("type",)}

    def test_every_bound_name_is_derived_from_its_annex_row(self):
        av = U.annex_values(ROWS)
        self.assertEqual(set(U.ANNEX_BOUND), set(self.PRE_C2) | {"FACT_KINDS"})
        for name, (art, key) in U.ANNEX_BOUND.items():
            row(art, key)                                                   # the row exists, exactly once
            self.assertEqual(av[name], getattr(E if hasattr(E, name) and not hasattr(U, name) else U, name), name)

    def test_values_unchanged_from_the_pre_c2_constants(self):
        for name, want in self.PRE_C2.items():
            got = getattr(U, name) if hasattr(U, name) else getattr(E, name)
            self.assertEqual(set(got), want, name)
        self.assertEqual(E.FACT_KINDS, self.PRE_C2_FACT_KINDS)
        self.assertEqual(list(E.FACT_KINDS), list(self.PRE_C2_FACT_KINDS))     # order kept as well
        self.assertIsInstance(U.TL_SUMMARY_KEYS, set)
        for name in ("STATES_KEYS", "EDGE_KEYS", "D45_KEYS", "CENSUS_KEYS", "SUPPLIED_BY_KEYS", "STATUS_BASIS_KEYS",
                     "SUPPORTING_EVIDENCE_KEYS", "HISTORICAL_ANCHOR_KEYS", "TRACK_TAGS"):
            self.assertIsInstance(getattr(U, name), frozenset, name)
        for name in ("RECORD_KEYS", "FACT_BASE_KEYS", "PAIR_CHECK_KEYS"):
            self.assertIsInstance(getattr(E, name), frozenset, name)

    def test_the_verifier_follows_the_annex_not_a_literal(self):
        # a synthetic annex that adds a key to timeline[*].states yields that key in the derived closed set
        rows = [dict(r) for r in ROWS]
        r = next(x for x in rows if x["artifact"] == "OBJ" and x["key"] == "timeline[*].states")
        r["domain"] = r["domain"].replace("step}", "step, extra_key}")
        self.assertIn("extra_key", U.annex_values(rows)["STATES_KEYS"])

    def test_a_missing_bound_row_is_an_error_never_a_silent_default(self):
        rows = [r for r in ROWS if not (r["artifact"] == "REG" and r["key"] == "claim_type")]
        with self.assertRaises(ValueError):
            U.annex_values(rows)


class KeptConstants(unittest.TestCase):
    """Constants KEPT in code because the annex states the value in prose (or the order matters to a golden hash):
    each equals the annex value here."""

    def test_status_basis_classes_and_verified_fields(self):
        r = row("OBJ", "status_basis.<field>.epistemic_class")
        self.assertEqual(set(U.STATUS_BASIS_CLASSES) | {"VERIFIED"}, set(braced(r["domain"])))
        self.assertEqual(set(U.STATUS_BASIS_CLASSES), set(braced(r["domain"])) - {"VERIFIED"})
        named = re.findall(r"`([a-z_]+)`", r["rule"])
        self.assertEqual(set(U.VERIFIED_FIELDS) | {"semantic_status"}, set(named))
        m = re.search(r"ROW-(\d)/(\d)/(\d)", r["rule"])
        self.assertEqual(set(U.VERIFIED_SEMANTIC_RULES), {f"ROW-{d}" for d in m.groups()})

    def test_execution_impact(self):
        r = row("REG", "execution_impact")
        kinds = braced(row("REG", "kind")["domain"])
        want = {}
        for part in r["domain"].split(";"):
            head, vals = part.split(":", 1)
            head = head.strip()
            for k in kinds:
                if k == head or (head.endswith("*") and k.startswith(head[:-1])):
                    want[k] = tuple(braced(vals))
        self.assertEqual(U.EXECUTION_IMPACT, want)

    def test_author_role(self):
        self.assertEqual(re.findall(r"`([^`]+)`", row("OBJ, REG", "author_role")["domain"]), [U.AUTHOR_ROLE])

    def test_proposed_topic_grammar(self):
        r = row("REG", "topics")
        self.assertIn("`PROPOSED:<NAME>`", r["domain"])
        self.assertIn("`PROPOSED:` followed by one or more non-space characters", r["source"])
        self.assertEqual(U.PROPOSED_TOPIC.pattern, r"PROPOSED:\S+")

    def test_findings_and_birth_kinds(self):
        self.assertEqual(set(E.FINDINGS), set(braced(row("FRR", "facts[*].finding")["domain"])))
        self.assertEqual(tuple(E.BIRTH_KINDS), tuple(braced(row("FRR", "facts[*].birth_kind")["domain"])))
        self.assertEqual(tuple(U.KINDS), tuple(braced(row("OBJ", "births")["domain"])))

    def test_change_classes(self):
        self.assertEqual(tuple(U.CLASSES), tuple(braced(row("OBJ", "timeline[*].change_vs_previous")["domain"])))
        whole_free = set(re.match(r"(.+?) need no whole file",
                                  row("OBJ", "timeline[*].change_vs_previous")["rule"]).group(1).replace(" and ", ", ")
                         .split(", "))
        self.assertEqual(set(U.WHOLE_NOT_REQUIRED), whole_free)

    def test_write_sets(self):
        d = row("CALLS", "(Write)")["domain"]
        reading, final = d.split(";")
        self.assertIn("UNIT, SINGLE", reading)
        self.assertEqual(U.UNIT_WRITES, tuple(p.rsplit("/", 1)[-1] for p in re.findall(r"`([^`]+)`", reading)))
        self.assertIn("SINGLE and SYNTHESIS", final)
        self.assertEqual(U.SYNTHESIS_WRITES, tuple(re.findall(r"`([^`]+)`", final)))
        self.assertEqual(U.FINAL_WRITES, U.UNIT_WRITES + U.SYNTHESIS_WRITES)

    def test_claim_codes_in_precedence_order(self):
        r = row("CLAIM", "(per-claim codes)")
        self.assertEqual(set(E.CLAIM_CODES), set(braced(r["domain"])))
        order = re.search(r"in the order ([A-Z> -]+?);", r["rule"]).group(1).split(" > ")
        self.assertEqual(tuple(E.CLAIM_CODES), tuple(order))
        self.assertIn("with no candidate the code is NO-FACT-OF-KIND", r["rule"])

    def test_model_ids(self):
        dom = row("OBJ, REG, GAP", "model_id")["domain"]
        self.assertEqual(set(V.MODEL_IDS), set(re.findall(r"`([^`]+)`", dom.split("it is one of", 1)[1])))

    def test_register_kinds_and_profile(self):
        self.assertEqual(set(V.REG_KINDS), set(braced(row("REG", "kind")["domain"])))
        prof = row("REG", "(profile keys)")["domain"].split(":", 1)[1]
        self.assertEqual(set(V.PROFILE), {x.strip() for x in prof.split(",")})

    def test_shared_enums_of_the_verifier(self):
        """prep.ENUMS is shared with revisions <= 6; at R7 every enum the verifier checks equals the annex domain,
        except the PENDING method row (STAGE-2A-2B still listed; BINARY-DECIDED and NOT-CONSUMED-ESCALATED are
        admitted by the R7 branch of the check, p3b_s5_verify G-05)."""
        en = V.E
        pairs = {"type_status": ("OBJ", "type_status"), "mathematical_status": ("OBJ", "mathematical_status"),
                 "primary_layer": ("OBJ", "primary_layer"), "secondary_roles[]": ("OBJ", "secondary_roles"),
                 "dependency_edges[].kind": ("OBJ", "dependency_edges[*].kind"),
                 "absences.<dimension>.resolution": ("OBJ", "absences.<dim>.resolution"),
                 "escalations[].reason": ("OBJ", "escalations[*].reason"),
                 "stage2_dispositions[].by_dimension.<dimension>": ("OBJ", "stage2_dispositions[*].by_dimension.<dimension>"),
                 "timeline[].order": ("OBJ", "timeline[*].order"),
                 "timeline[].date_applies_to_file": ("OBJ", "timeline[*].date_applies_to_file"),
                 "timeline[].change_vs_previous": ("OBJ", "timeline[*].change_vs_previous"),
                 "semantic_status_rule": ("OBJ", "semantic_status_rule"), "record_status": ("OBJ", "record_status"),
                 "lifecycle_stage (register)": ("REG", "lifecycle_stage"),
                 "gap_status (register kind GAP)": ("REG", "gap_status"), "tier": ("OBJ", "tier"),
                 "lens (register)": ("REG", "lens"), "scale (register)": ("REG", "scale"),
                 "output_layer (register)": ("REG", "output_layer")}
        for name, (art, key) in pairs.items():
            want = {None if x == "null" else x for x in braced(row(art, key)["domain"])}
            self.assertEqual({x for x in en[name]}, want, name)
        dom = row("OBJ", "semantic_status")["domain"]
        rec = re.search(r"`(RECONCILED\(.*?\)\[; …\])`", dom).group(1)            # the one templated value
        ss = {None if x == "null" else x for x in braced(dom.replace(f"`{rec}`", "RECONCILED"))}
        self.assertEqual({("RECONCILED" if x and x.startswith("RECONCILED") else x) for x in en["semantic_status"]}, ss)
        self.assertIn(rec, en["semantic_status"])
        method = set(braced(row("OBJ", "stage2_dispositions[*].method")["domain"]))
        self.assertEqual(set(en["stage2_dispositions[].method"]) - method, {"STAGE-2A-2B"})      # PENDING (P-…)
        self.assertEqual(method - set(en["stage2_dispositions[].method"]),
                         {U.BINARY_DECIDED_METHOD, *V.SCHEMA_V4_METHODS})


if __name__ == "__main__":
    unittest.main()
