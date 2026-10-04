#!/usr/bin/env python3
"""C2 (G-LOG-0110, G-LOG-0111; package v4.1 §3 H4): the TWO-WAY REACHABILITY test between the R7 verifier and the
agent-output annex (R7 addendum §3.5, the table between the R7-ANNEX markers; the contract is the sole authority).

(a) code → annex. Every literal key the R7 verifier path reads, and every enum-like literal it compares, appears in the
    annex (in a row of the artifact for the functions dedicated to one artifact), or is on the reviewed allow-list
    below with a reason (tool-written inputs, witness records, verifier-internal structures). The static extraction is
    the logic of the frozen tool `audit-p3b/canary-diag/tools/extract_keys.py` (sha c6434cdd…, G-LOG-0111; NOT
    modified) COPIED into `extract()` here, with its REACHED set EXTENDED (the B1–B5 functions the frozen list predates)
    and with the dynamic key sources the AST pass misses: keys iterated from literal tuples, f-string keys, the
    registry paths (U:load_contract) and the prepare SCHEMA tables (p3b_s5_prepare ENUMS / SCHEMA).
(b) annex → code. Every row with status impl or agree (and the two rows that state no status) is either
    - PROBED here: a synthetic valid record GENERATED FROM THE ANNEX (domain/format column) passes the verifier
      functions, and the same record mutated to violate exactly that row fails with a string attributable to the row
      ("unit" probes; the "full" probes run the production verifier on the valid synthetic batch r7_full_fixture and
      mutate it with a value taken from / outside the annex domain);
    - CROSS-REFERENCED to an existing mutation test of the suite that exercises exactly that rule (resolved by name);
    - EXEMPT with a reason (doc and PENDING rows; rows that state no checkable predicate);
    - or listed as UNCOVERED (a stated rule with no mutation test or no code check: reported findings).
A row-level probe exercises ONE clause of a row (C-REVIEW MATERIAL-1). The CLAUSE level — every clause of every impl,
agree and partial row, one probe per checked clause, a marker on every unchecked clause — is the companion
test_p3b_s5_r7_annex_clauses (C4), which reuses this module's helpers.
No corpus, no repository write (temp dirs only). Failure messages carry row addresses and code literals only.
  cd scripts/tests && PYTHONPATH=.:.. python3 -m unittest test_p3b_s5_r7_annex_reachability
"""
import ast
import collections
import copy
import hashlib
import importlib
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
import p3b_s5_r7_universe as U                      # noqa: E402
import p3b_s5_r7_evidence as E                      # noqa: E402
import p3b_s5_r7_reconstruction as C                # noqa: E402
import p3b_s5_r7_verify as V7                       # noqa: E402
import p3b_s5_verify as V                           # noqa: E402
import p3b_s5_prepare as PREP                       # noqa: E402

ROWS, AF = U.load_frozen_annex(CR)
REG7, _CONS, _CF = U.load_frozen_contract(CR)
BY_ADDR = {r["address"]: r for r in ROWS}
AGENT_CODES = ("ALL", "OBJ", "REG", "GAP", "FRR")
FROZEN_TOOL = os.path.join(CR, "audit-p3b", "canary-diag", "tools", "extract_keys.py")
FROZEN_TOOL_SHA = "c6434cdd38491ceb24b7f1dd64428eb0fd9a4b12b6d605d1a708ec2137506492"


def row(art, key):
    return BY_ADDR[f"{art} · {key}"]


def braced(art, key):
    m = re.search(r"\{([^{}]*)\}", row(art, key)["domain"])
    return [x.strip().strip("`").rstrip("?") for x in m.group(1).split(",")]


def ticked(art, key, col="domain"):
    return re.findall(r"`([^`]+)`", row(art, key)[col])


# ====================================================================================== (a) code → annex
def annex_key_tokens(codes):
    """Lower-case key tokens the annex states for artifacts `codes` (plus ALL): the key column (pseudo-keys in
    parentheses excluded), every {...} set of domain/format, and back-ticked identifiers of domain/format and rule."""
    T = set()
    for r in ROWS:
        if not set(r["artifacts"]) & (set(codes) | {"ALL"}):
            continue
        if not r["key"].startswith("("):
            T |= set(re.findall(r"[a-z][a-z0-9_]*", r["key"].split("§")[0]))
        for b in re.findall(r"\{([^{}]*)\}", r["domain"]):
            T |= set(re.findall(r"[a-z][a-z0-9_]*", b))
        for col in ("domain", "rule"):
            T |= {x for x in re.findall(r"`([^`]+)`", r[col]) if re.fullmatch(r"[A-Za-z_][A-Za-z0-9_]*", x)}
    return T


ENUM_RX = re.compile(r"[A-Z][A-Z0-9]*(?:-[A-Z0-9]+)*")
ANNEX_ENUMS = {t for r in ROWS for col in ("key", "domain", "rule")
               for t in re.findall(r"(?<![A-Za-z0-9_-])" + ENUM_RX.pattern, r[col])}


def frozen_reached():
    """The REACHED literal of the frozen extractor (read with ast; the tool is never executed or modified)."""
    tree = ast.parse(open(FROZEN_TOOL, encoding="utf-8").read())
    return next(ast.literal_eval(n.value) for n in tree.body
                if isinstance(n, ast.Assign) and getattr(n.targets[0], "id", "") == "REACHED")


# EXTENSION of the frozen REACHED (reviewed): the universe module is taken whole (its B1–B5 and C2 functions —
# register_violations, gap_violations, _b3_object_violations, _common_formats, stage1_ledger_keys, the annex loader —
# postdate the frozen list); p3b_s5_verify gains the R7 helpers it calls on the rev7 path.
REACHED_EXTENSION = {
    "p3b_s5_r7_universe.py": None,
    "p3b_s5_verify.py": {"g12_layer_a_r7", "fid_layer_a_r7", "test_plan_check", "test_plan_sha256", "read_jsonl",
                         "no_dup_hook"},
}


def reached():
    R = frozen_reached()
    for fn, extra in REACHED_EXTENSION.items():
        R[fn] = None if extra is None or R.get(fn) is None else set(R[fn]) | extra
    return R


def extract():
    """COPY of the frozen extract_keys.py logic (get / subscript / compare literals per reached function), returning
    (file, line, function, kind, literal), plus kind "loop": a literal of a for-loop tuple whose target is then used
    as a .get / subscript key in the loop body (a dynamic key source the AST pass alone misses), and "fstr": a
    JoinedStr used as a .get / subscript key (returned unparsed)."""
    out = []
    for fn, keep in reached().items():
        tree = ast.parse(open(os.path.join(SCRIPTS, fn), encoding="utf-8").read())
        funcs = {}
        for n in ast.walk(tree):
            if isinstance(n, ast.FunctionDef):
                for m in ast.walk(n):
                    if hasattr(m, "lineno"):
                        funcs.setdefault(m.lineno, n.name)
        ok = lambda ln: keep is None or funcs.get(ln, "<module>") in keep      # noqa: E731
        for n in ast.walk(tree):
            kind = lit = None
            if isinstance(n, ast.Call) and isinstance(n.func, ast.Attribute) and n.func.attr == "get" and n.args:
                a = n.args[0]
                if isinstance(a, ast.Constant) and isinstance(a.value, str):
                    kind, lit = "get", a.value
                elif isinstance(a, ast.JoinedStr):
                    kind, lit = "fstr", ast.unparse(a)
            elif isinstance(n, ast.Subscript):
                if isinstance(n.slice, ast.Constant) and isinstance(n.slice.value, str):
                    kind, lit = "sub", n.slice.value
                elif isinstance(n.slice, ast.JoinedStr):
                    kind, lit = "fstr", ast.unparse(n.slice)
            elif isinstance(n, ast.Compare):
                for c in [n.left] + n.comparators:
                    if isinstance(c, ast.Constant) and isinstance(c.value, str) and ok(n.lineno):
                        out.append((fn, n.lineno, funcs.get(n.lineno, "<module>"), "cmp", c.value))
                continue
            elif isinstance(n, ast.For) and isinstance(n.target, ast.Name) and isinstance(n.iter, (ast.Tuple, ast.List, ast.Set)) \
                    and all(isinstance(e, ast.Constant) and isinstance(e.value, str) for e in n.iter.elts):
                tname = n.target.id
                used = any((isinstance(m, ast.Call) and isinstance(m.func, ast.Attribute) and m.func.attr == "get"
                            and m.args and isinstance(m.args[0], ast.Name) and m.args[0].id == tname)
                           or (isinstance(m, ast.Subscript) and isinstance(m.slice, ast.Name) and m.slice.id == tname)
                           for b in n.body for m in ast.walk(b))
                if used and ok(n.lineno):
                    out += [(fn, n.lineno, funcs.get(n.lineno, "<module>"), "loop", e.value) for e in n.iter.elts]
                continue
            if kind and ok(n.lineno):
                out.append((fn, n.lineno, funcs.get(n.lineno, "<module>"), kind, lit))
    return out


# Functions dedicated to ONE agent artifact: a key they read must be an annex token of THAT artifact.
FUNC_ARTIFACT = {
    ("p3b_s5_r7_universe.py", "register_violations"): "REG",
    ("p3b_s5_r7_universe.py", "gap_violations"): "GAP",
    ("p3b_s5_r7_universe.py", "validation_violations"): "OBJ",
    ("p3b_s5_r7_universe.py", "_b3_object_violations"): "OBJ",
    ("p3b_s5_r7_evidence.py", "_well_formed_records"): "FRR",
    ("p3b_s5_r7_evidence.py", "_well_formed_facts"): "FRR",
    ("p3b_s5_r7_evidence.py", "_good_pair_check"): "FRR",
}

# Reviewed allow-list: keys the R7 verifier path reads that are NOT keys of an agent artifact. reason → keys.
ALLOW_KEYS = {
    "tool-written frozen slice (the run's input, not an agent artifact)": {
        "bundle", "rows_verbatim", "stage2_files", "p3a_pairs", "pairs_touching_missing", "search_records",
        "ledger_hits", "raw_hits", "hits_ref", "record", "label", "source_tracks", "best_historical_date",
        "provenance", "note", "value", "types", "a", "b"},
    "tool-written plan, manifest entry and header, input manifests I(run), binary decisions": {
        "contract", "sha256", "path", "revision", "labels", "runs", "files", "role", "units", "packing_order",
        "row_sources", "binary_decisions", "entries", "category", "persisted_outputs", "owner_run", "manifest_sha256",
        "r7_activation_commit", "r7_archive", "r7_binary_decisions_authority", "r7_binary_decisions_sha256",
        "r7_plan_sha256", "r7_reader_abs", "legacy_dirs", "legacy_ledger_sha256", "slice_root", "slice_sha256",
        "hub_batch", "family_md", "family_md_status", "decisions", "decision", "authority", "authorized_by",
        "content_sha256", "body", "output_sha256", "slices"},
    "Annex E EMPTY object (tool-written, EMPTY-OBJECT v1; generation_parameters of the tool object)": {"rule", "mode"},
    "witness, transcript and reader page records (harness / reader written, never agent fields)": {
        "agent_id", "agents", "command", "content", "file_path", "dup_uuid", "events", "marker", "t", "t_call",
        "t_result", "task_id", "timestamp", "toolUseId", "tool_use_id", "tool_uses", "transcripts", "stage", "prompt",
        "parent_missing", "printed_record_hashes", "byte_start", "byte_end", "page", "n_pages", "page_sha256",
        "verified", "run", "reads", "records", "stages", "refused", "source_ids", "bytes", "tool", "occurrences",
        "term", "batch", "decoder_sha256", "extractor_sha256"},
    "verifier-internal structures (claims, coverage, registry rows) and the verify report": {
        "_rx", "_disc", "_anchored", "fields", "id", "whole", "source", "kind_or_rule", "discriminator", "consumer",
        "read_set", "have", "n", "complete", "bad", "failures", "predicates", "claim_matches", "derived_positions",
        "anchored_quotes", "anchoring_open", "undetermined", "coverage_by_label", "binary_decided", "dispositions",
        "scanner_calls", "file_reads_1_7", "predicted_file_reads", "predicted", "stage1_bytes", "stage2_bytes",
        "pointer", "U", "W", "R6", "R7", "root", "key", "artifact", "__parse_error__", "evaluated",
        "__raw__", "READ-LOG.jsonl", "reader_calls", "stage2b_occurrences"},
    "prepare ENUMS / SCHEMA table names (revision-shared tables; their values are equality-tested against the annex "
    "in test_p3b_s5_r7_annex.KeptConstants)": {
        "object_record", "register_record", "p1_gap_record", "absences.<dimension>.resolution",
        "dependency_edges[].kind", "escalations[].reason", "gap_status (register kind GAP)", "secondary_roles[]",
        "stage2_dispositions[].by_dimension.<dimension>", "stage2_dispositions[].method"},
}
# Enum-like literals the R7 path compares that are not agent values. reason → literals.
ALLOW_ENUMS = {
    "plan paths, manifest categories and input-manifest modes (tool-written)": {
        "DECOMPOSED", "PLAN", "SLICE", "UNIT-RECORDS", "DECLARED-SYNTHESIS-INPUT", "ALLOWED", "BINARY-DECISIONS",
        "EXTRACT"},
    "slice metadata values (tool-written)": {"EXPLICIT", "MTIME"},
    "verifier-derived edge class (D-6; agents write no edge_class)": {"R1-STRUCTURAL", "R2-EVIDENCED"},
    "witness markers and orchestrator lines": {"S5-RUN-BINDING", "UNITS-VALIDATED"},
    "verdicts and verifier-internal tags": {"BATCH-PASS", "STATISTICS-VALID", "UNVERIFIABLE-WITNESS", "AMBIGUOUS"},}
ALLOW_LOWER_CMPS = {
    "module guard and type names": {"__main__", "str"},
    "parse-error sentinels (verifier-internal)": {"__parse_error__", "__raw__"},
    "witness record kinds and tool-input keys": {"read", "write", "refused", "completed", "content", "main",
                                                 "p3b_read_source"},
    "input-manifest and SLICE-VIEW internals": {"manifest_sha256", "root"},
}
# The f-string keys found on the path, each mapped to the annex row it instantiates (or a reason).
FSTRING_KEYS = {
    "f'first_{k}'": "OBJ · timeline_summary.first_<kind>",
    "f'absences.{dim}'": "OBJ · escalations[*].field",
    "f'agent-{aid}{suf}'": "witness transcript file name (not an agent field)",
    "f'{L}S'": "planned synthesis run id in the tool-written plan (p3b_s5_r6.plan_derive)",
}


def flat(d):
    return {x for v in d.values() for x in v}


def show(names):
    """Literal names for a failure message: S-id-like and lower-case kebab-case literals are suppressed."""
    return sorted(x if not (re.search(r"S\d{4}", x) or (x == x.lower() and re.search(r"[a-z]-[a-z]", x)))
                  else "<suppressed>" for x in names)


class CodeToAnnex(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.LITS = extract()
        cls.KT = annex_key_tokens(AGENT_CODES)

    def test_the_frozen_extractor_is_unchanged_and_the_copy_covers_its_reach(self):
        self.assertEqual(hashlib.sha256(open(FROZEN_TOOL, "rb").read()).hexdigest(), FROZEN_TOOL_SHA)
        R, F = reached(), frozen_reached()
        for fn, keep in F.items():
            self.assertIn(fn, R)
            self.assertTrue(R[fn] is None or (keep is not None and set(keep) <= set(R[fn])), fn)

    def test_every_key_read_is_an_annex_key_or_allow_listed(self):
        allow = flat(ALLOW_KEYS) | set(U.ANNEX_BOUND)       # ANNEX_BOUND: U.ANNEX_VALUES[...] names (C2 binding)
        bad = {l for _, _, _, k, l in self.LITS if k in ("get", "sub", "loop") and l not in self.KT and l not in allow}
        self.assertEqual(show(bad), [])

    def test_functions_dedicated_to_one_artifact_read_only_its_keys(self):
        bad = set()
        for fn, _, func, k, l in self.LITS:
            art = FUNC_ARTIFACT.get((fn, func))
            if art and k in ("get", "sub", "loop") and l not in annex_key_tokens((art,)) and l not in flat(ALLOW_KEYS):
                bad.add(f"{func}:{l}")
        self.assertEqual(show(bad), [])

    def test_every_enum_compared_is_in_the_annex_or_allow_listed(self):
        bad = {l for _, _, _, k, l in self.LITS if k == "cmp" and ENUM_RX.fullmatch(l)
               and l not in ANNEX_ENUMS and l not in flat(ALLOW_ENUMS)}
        self.assertEqual(show(bad), [])
        low = {l for _, _, _, k, l in self.LITS if k == "cmp" and re.fullmatch(r"[a-z_][a-z0-9_]*", l)
               and l not in self.KT and l not in flat(ALLOW_LOWER_CMPS)}
        self.assertEqual(show(low), [])

    def test_the_allow_lists_are_not_stale_and_not_redundant(self):
        keys = {l for _, _, _, k, l in self.LITS if k in ("get", "sub", "loop")}
        cmps = {l for _, _, _, k, l in self.LITS if k == "cmp"}
        self.assertEqual(show(flat(ALLOW_KEYS) - keys), [])
        self.assertEqual(show(flat(ALLOW_ENUMS) - cmps), [])
        self.assertEqual(show(flat(ALLOW_LOWER_CMPS) - cmps), [])
        self.assertEqual(show(flat(ALLOW_KEYS) & self.KT), [])                 # an annex key needs no allowance
        self.assertEqual(show(flat(ALLOW_ENUMS) & ANNEX_ENUMS), [])

    def test_fstring_keys_are_reviewed(self):
        got = {l for _, _, _, k, l in self.LITS if k == "fstr"}
        self.assertEqual(got, set(FSTRING_KEYS))
        for tpl, target in FSTRING_KEYS.items():
            if " · " in target:
                self.assertIn(target, BY_ADDR)
        self.assertTrue({f"first_{k}" for k in U.KINDS} <= U.TL_SUMMARY_KEYS)
        self.assertIn("absences.<dimension>", row("OBJ", "escalations[*].field")["domain"])

    def test_registry_paths_are_annex_object_keys(self):
        """Dynamic source U:load_contract — the REGISTRY rows type object locations by path."""
        kt = annex_key_tokens(("OBJ",))
        bad = set()
        for r in REG7:
            p = re.sub(r"<[^>]*>", "", r["path"])
            bad |= {t for t in re.findall(r"[a-z][a-z0-9_]*", p) if t not in kt}
        self.assertEqual(show(bad), [])

    def test_prepare_schema_keys_are_annex_keys(self):
        """Dynamic source p3b_s5_prepare SCHEMA (the verifier's exact-key and shape gates)."""
        for table, art in (("object_record", "OBJ"), ("register_record", "REG"), ("p1_gap_record", "GAP")):
            kt = annex_key_tokens((art,))
            keys = {k for k in PREP.SCHEMA[table] if not k.startswith("profile (")}   # a description, not a key
            self.assertEqual(show(keys - kt), [], table)
        prof = PREP.SCHEMA["register_record"]["profile (HYPOTHESIS / STRUCTURE-CANDIDATE)"]
        self.assertTrue(set(V.PROFILE) <= set(re.findall(r"[a-z_]+", prof)))


# ====================================================================================== (b) annex → code
# --- the annex-generated synthetic world (unit probes) ------------------------------------------------------------
B = "OB9001"
RUN7 = f"{B}-R7"
READ_RUN = f"{B}-R7-L01S"
LAB, LAB2 = "lab-alpha", "lab-beta"
S1, S2, S3 = "S9001", "S9002", "S9003"
Q = "The alpha construct is defined here as a closed relation over the beta terms."
Q2 = "A second passage restates the alpha construct with the same closed relation."
STATEMENT = "This register statement is long enough to be matched in layer A by G-12 tests."
CONTENTS = {S1: ("# Heading one\n" + Q + "\n").encode(), S2: ("# Heading two\n" + Q2 + "\n").encode(),
            S3: b"# Heading three\nplain text\n"}
READS = [{"kind": "read", "verified": True, "run": READ_RUN, "source_id": s, "page": 1, "n_pages": 1,
          "byte_start": 0, "byte_end": len(CONTENTS[s])} for s in sorted(CONTENTS)]
PAIR_ID = "RP001"
DIMS = frozenset({"dim-a"})          # the label's DIMENSIONs (the slice DIMENSION search records; C3, GAP · dimension)


def first(art, key):
    return braced(art, key)[0]


def obj_from_annex():
    """A valid object record built from the annex: key sets from the closed-element rows, enum values from the
    domain/format sets, literal values from back-ticked domain values."""
    def point(sid, change, quote):
        p = {k: None for k in braced("OBJ", "timeline[*]")}
        p.update(source_id=sid, historical_position="an early draft", date_basis="the header date",
                 order=first("OBJ", "timeline[*].order"), states={"epistemic_class": "SOURCE", "quote": quote},
                 change_vs_previous=change, date_applies_to_file=first("OBJ", "timeline[*].date_applies_to_file"))
        return p
    o = {k: None for k in PREP.SCHEMA["object_record"] if k != "checklist_examined"}
    ts = {k: None for k in braced("OBJ", "timeline_summary")}
    ts.update(later_support=[], later_refinement=[], rejected_by=[],
              contradicted_by=[dict(zip(braced("OBJ", "timeline_summary.contradicted_by"), (S2, S1)))],
              current_lifecycle="SUPERSEDED in part", first_lexical=f"ESTABLISHED-LEXICAL-BIRTH[{S1}]")
    births = {k: "NOT-EVIDENCED-IN-CAPTURE" for k in braced("OBJ", "births")}
    births["lexical"] = f"ESTABLISHED-LEXICAL-BIRTH[{S1}]"
    sb_keys = braced("OBJ", "status_basis.<field>")
    o.update(
        run_id=RUN7, batch_id=B, contract_sha256="a" * 64, input_manifest_sha256="b" * 64,
        model_id=ticked("OBJ, REG, GAP", "model_id")[1], generation_parameters={"temperature": "default"},
        working_label=LAB, tier=first("OBJ", "tier"), tier_causing_pair_ids=[], hub=False,
        timeline=[point(S1, "FIRST", Q), point(S2, "CONTRADICTS", Q2)], timeline_summary=ts,
        superseded_by_sources=[{"source_id": S2}], semantic_status=None,
        semantic_status_rule=first("OBJ", "semantic_status_rule"), semantic_status_note="copied note",
        semantic_evidence={"d4": [dict(zip(braced("OBJ", "semantic_evidence.d4[*], semantic_evidence.d5[*]"),
                                           (S2, Q2)))], "d5": []},
        pair_breakdown={}, type_status=first("OBJ", "type_status"), mathematical_status=first("OBJ", "mathematical_status"),
        primary_layer=first("OBJ", "primary_layer"), secondary_roles=[], escalations=[], births=births,
        absences={"dim-a": {"resolution": "FOUND", "negative_label": first("OBJ", "absences.<dim>.negative_label"),
                            "population_basis": ticked("OBJ", "absences.<dim>.population_basis")[0],
                            "supplied_by": {"source_id": S1, "anchor": "§1 Heading one", "quote": Q},
                            "reason": "stated in the heading section"}},
        stage2_dispositions=[],
        census_reading_disagreements=[{"dimension": "dim-a", "source_id": S1, "anchor": "§1 Heading one", "quote": Q,
                                       "stage1_terms": ["alpha"]}],
        dependency_edges=[{"target_label": LAB2, "kind": first("OBJ", "dependency_edges[*].kind"), "source_id": S1,
                           "quote": Q}],
        status_basis={"type_status": dict(zip(sb_keys, ([S1], "rule", "SOURCE", "what says", "what would", "answer")))},
        track_composition={}, hindsight_dependency=[S1], proposed_by=ticked("OBJ", "proposed_by")[0],
        evidence_presentation=ticked("OBJ", "evidence_presentation")[0], record_status=first("OBJ", "record_status"),
        author_role=ticked("OBJ, REG", "author_role")[0], analysis_date="2026-10-01")
    assert set(sb_keys) == {"sources", "rule_or_reasoning", "epistemic_class", "what_says_this",
                            "what_would_make_this_wrong", "anti_projection"} and sb_keys[0] == "sources"
    return o


def reg_from_annex():
    return {"rs_id": f"{RUN7}:{B}:1001", "batch_id": B, "run_id": RUN7, "contract_sha256": "a" * 64,
            "model_id": ticked("OBJ, REG, GAP", "model_id")[1], "generation_parameters": "default",
            "working_label": LAB, "kind": "SUGGESTION-METHOD", "topics": [first("REG", "topics")],
            "lens": first("REG", "lens"), "scale": first("REG", "scale"), "statement": STATEMENT,
            "epistemic_class": first("REG", "epistemic_class"), "output_layer": "C",
            "supporting_evidence": [{"source_id": S1, "anchor": "§1", "quote": Q,
                                     "evidence_kind": first("REG", "supporting_evidence[*].evidence_kind")}],
            "historical_anchor": [{"source_id": S1, "historical_position": "early", "date_basis": "header"}],
            "research_time": "2026-10-01T09:00:00+00:00", "origin": ticked("REG", "origin")[0], "related_labels": [],
            "derived_from_records": [], "lifecycle_stage": first("REG", "lifecycle_stage"),
            "author_role": ticked("OBJ, REG", "author_role")[0],
            "execution_impact": U.EXECUTION_IMPACT["SUGGESTION-METHOD"][0]}


def gap_from_annex():
    g = {k: None for k in braced("GAP", "(record)")}
    g.update(run_id=RUN7, batch_id=B, contract_sha256="a" * 64, model_id=ticked("OBJ, REG, GAP", "model_id")[1],
             generation_parameters="default", gap_id=f"{RUN7}:{B}:G1001", working_label=LAB, source_id=S1,
             anchor="§1", quote=Q, what_p1_missed="the heading definition", dimension=None,
             found_via=first("GAP", "found_via"))
    return g


def frr_from_annex():
    """One file-reading record per source, with a fact of each kind the object's claims need (kind fields from the
    annex row FRR · facts[*].<kind field>, enum values from its finding / birth_kind rows)."""
    def fact(fid, kind, quote, **fields):
        f = {"fact_id": fid, "kind": kind, "quote": quote}
        assert set(fields) == set(E.FACT_KINDS[kind])
        f.update(fields)
        return f
    recs = {s: {k: None for k in braced("FRR", "(record)")} for s in sorted(CONTENTS)}
    for s in recs:
        recs[s].update(source_id=s, reading_state=first("FRR", "reading_state"), facts=[], pair_evidence_checks=[])
    recs[S1]["facts"] = [fact(1, "TIMELINE", Q, change_candidate="FIRST"),
                         fact(2, "BIRTH", Q, birth_kind="lexical"),
                         fact(3, "ABSENCE", Q, dimension="dim-a", finding=first("FRR", "facts[*].finding")),
                         fact(4, "DEPENDENCY", Q, target_label=LAB2), fact(5, "CENSUS", Q, dimension="dim-a")]
    recs[S2]["facts"] = [fact(1, "TIMELINE", Q2, change_candidate="CONTRADICTS"),
                         fact(2, "CONTRADICTION", Q2, contradicts_source=S1),
                         fact(3, "LIFECYCLE", Q2, lifecycle="SUPERSEDED")]
    recs[S1]["pair_evidence_checks"] = [{"pair_id": PAIR_ID, "supports": first("FRR", "pair_evidence_checks[*].supports"),
                                         "quote": Q}]
    return recs


PAIRS = [{"pair_id": PAIR_ID, "a": LAB, "b": LAB2, "what_says_this": f"{S1} says so", "basis": "row"}]


def world():
    return {"obj": obj_from_annex(), "reg": [reg_from_annex()], "gap": [gap_from_annex()], "frr": frr_from_annex()}


def unit_failures(w):
    """Every record-level R7 check callable without a batch, on the world w."""
    o, regs, gaps, frr = w["obj"], w["reg"], w["gap"], w["frr"]
    recs = [frr[s] for s in sorted(frr)] if isinstance(frr, dict) else frr
    lab = o.get("working_label")
    runs = {READ_RUN}
    aq = E.anchored_quote_paths(o, CONTENTS, READS, runs)
    stmts = [" ".join(r["statement"].split()) for r in regs if isinstance(r.get("statement"), str)
             and len(r["statement"].strip()) >= 40]
    F = U.validation_violations(o) + U.typing_violations(REG7, o) + U.meta_violations(REG7, o)
    F += E.quote_violations(o, CONTENTS, READS, runs)
    F += V.g12_layer_a_r7(o, lab, RUN7, B, stmts, aq, C) + V.fid_layer_a_r7(o, lab, aq, C)
    F += C.s3_violations([o] + regs + gaps, lab, RUN7, B, None, None, layer_a={0}, anchored={0: aq})
    F += C.lifecycle_violations(o, {})
    for r in regs:
        F += U.register_violations(r, RUN7, B)
    for g in gaps:
        F += U.gap_violations(g, DIMS)
    cov = E.coverage(READS)
    F += E.record_violations(READ_RUN, set(CONTENTS), recs, cov, CONTENTS, READS)
    good = E._well_formed_records(recs)
    states = {x.get("source_id"): x.get("reading_state") for x in good}
    idx = E.facts_index({READ_RUN: good}, CONTENTS, READS)
    claims = U.claims(REG7, o)
    F += E.claim_violations(claims, idx, states, cov, runs, lab)
    F += E.reading_rule_violations(o, states, claims)
    F += C.s1_violations(PAIRS, lab, set(CONTENTS), good, CONTENTS, o, regs)
    return F


def parse_failures(raw):
    """The agent-file readers on one line of bytes: the FRR reader (V7._jl_agent) and the assembly-file reader
    (p3b_s5_verify.read_jsonl, no-duplicate-keys at R7)."""
    d = tempfile.mkdtemp(prefix="c2annex-")
    p = os.path.join(d, "f.jsonl")
    try:
        with open(p, "wb") as f:
            f.write(raw + b"\n")
        F = []
        V7._jl_agent(p, F, "R7-E r: file-reading-records.jsonl")
        F += ["SCHEMA parse " + x["__parse_error__"] for x in V.read_jsonl(p, no_dup=True) if "__parse_error__" in x]
        return F
    finally:
        os.remove(p)
        os.rmdir(d)


def at(path):
    """A mutator setting the value at a dotted path of the world (int segments index lists)."""
    def setter(value):
        def m(w):
            x = w
            for k in path[:-1]:
                x = x[k]
            if value is DEL:
                del x[path[-1]]
            else:
                x[path[-1]] = value
        return m
    return setter


DEL = object()
OUT = "X-OUTSIDE-THE-ANNEX-DOMAIN"
TP0 = ("obj", "timeline", 0)


def add_esc(**e):
    return lambda w: w["obj"]["escalations"].append(e)


# address → (mutator of the world, failure regex attributable to the row)
UNIT = {
    "ALL · (closed schema Σ)": (at(TP0 + ("states", "extra"))("x"), r"unknown key\(s\) in a closed element \(row 7a\)"),
    "ALL · (S-id ranges)": (at(TP0 + ("historical_position",))(f"{S1}-{S2}"), r"S3 .*S-id range"),
    "ALL · (F-ids and FIREWALL-LIMITED)": (at(TP0 + ("date_basis",))("see F1234"), r"G-01 .*F-id .*outside an anchored quote"),
    "ALL · (layer separation)": (at(TP0 + ("date_basis",))("see the register"), r"G-12 .*pointer phrase in layer A"),
    "OBJ · (layer-A pointer phrases)": (at(TP0 + ("historical_position",))("cf. the register"),
                                        r"S3 .*pointer phrase in layer A"),
    "OBJ · (register ids in layer A)": (at(TP0 + ("historical_position",))(f"{B}#3"), r"register id in layer A"),
    "OBJ · (register statement text)": (at(("obj", "absences", "dim-a", "reason"))(STATEMENT),
                                        r"G-12 .*register statement text"),
    "OBJ · (unread required file)": (at(("frr", S3, "reading_state"))("READ-PARTIAL"),
                                     r"is READ-PARTIAL without a CONTRACT-DEVIATION escalation"),
    # registry NONE rows: an S-id there is never typed (default-deny / typed NONE) → R7-U
    "OBJ · tier_causing_pair_ids": (at(("obj", "tier_causing_pair_ids"))([S1]),
                                    r"typed NONE|untyped S-id-bearing location 'tier_causing_pair_ids"),
    "OBJ · pair_breakdown": (at(("obj", "pair_breakdown"))({"rel|basis": S1}),
                             r"typed NONE|untyped S-id-bearing location 'pair_breakdown"),
    "OBJ · timeline": (at(("obj", "timeline"))("x"), r"timeline is not a list"),
    "OBJ · timeline[*]": (lambda w: w["obj"]["timeline"].append(copy.deepcopy(w["obj"]["timeline"][0])),
                          r"timeline: duplicate point"),
    "OBJ · timeline[*].source_id": (at(TP0 + ("source_id",))(DEL), r"without source_id \(required\)"),
    "OBJ · timeline[*].states": (at(TP0 + ("states", "class"))("x"), r"states: 1 unknown key"),
    "OBJ · timeline[*].states.epistemic_class": (at(TP0 + ("states", "quote"))(" "), r"SOURCE without a non-empty quote \(row 14\)"),
    "OBJ · timeline[*].states.quote": (at(TP0 + ("states", "quote"))("text the source never contains"),
                                       r"timeline quote for .* is not anchored"),
    "OBJ · timeline[*].states.step": (at(TP0 + ("states", "epistemic_class"))("INFERENCE"),
                                      r"INFERENCE without a non-empty step \(row 14\)"),
    "OBJ · timeline[*].change_vs_previous": (at(TP0 + ("change_vs_previous",))(OUT), r"outside the closed enum"),
    "OBJ · timeline_summary": (at(("obj", "timeline_summary", "later_support"))(DEL), r"missing keys .*row 17"),
    "OBJ · timeline_summary.later_support": (at(("obj", "timeline_summary", "later_support"))(["x"]),
                                             r"later_support must be a list of S-ids"),
    "OBJ · timeline_summary.later_refinement": (at(("obj", "timeline_summary", "later_refinement"))([S1, S1]),
                                                r"later_refinement: duplicate entry"),
    "OBJ · timeline_summary.rejected_by": (at(("obj", "timeline_summary", "rejected_by"))("x"),
                                           r"rejected_by must be a list of S-ids"),
    "OBJ · timeline_summary.contradicted_by": (at(("obj", "timeline_summary", "contradicted_by", 0, "contradicts"))(DEL),
                                               r"contradicted_by\[0\] must be exactly"),
    "OBJ · timeline_summary.current_lifecycle": (at(("obj", "timeline_summary", "current_lifecycle"))("ACTIVE"),
                                                 r"SUPERSEDED ⇔ non-empty"),
    "OBJ · superseded_by_sources": (at(("obj", "superseded_by_sources", 0, "since"))("x"),
                                    r"superseded_by_sources\[0\] must be \{source_id: S-id\}"),
    "OBJ · semantic_evidence.d4[*], semantic_evidence.d5[*]": (at(("obj", "semantic_evidence", "d4", 0, "x"))("y"),
                                                               r"semantic_evidence\.d4\[0\]: 1 unknown key"),
    "OBJ · escalations[*].field": (add_esc(field="timeline[S9999].order", reason="SCHEMA-LIMITATION", detail="d"),
                                   r"is not an own-object location"),
    "OBJ · absences.<dim>.supplied_by": (at(("obj", "absences", "dim-a", "supplied_by", "page"))(1),
                                         r"supplied_by: 1 unknown key"),
    "OBJ · absences.<dim>.supplied_by.quote": (at(("obj", "absences", "dim-a", "supplied_by", "quote"))("never in the source"),
                                               r"absences\.dim-a quote for .* is not anchored"),
    "OBJ · census_reading_disagreements[*]": (at(("obj", "census_reading_disagreements", 0, "x"))(1),
                                              r"census_reading_disagreements\[0\]: 1 unknown key"),
    "OBJ · census_reading_disagreements[*].quote": (at(("obj", "census_reading_disagreements", 0, "quote"))("never there"),
                                                    r"census_reading_disagreements quote for .* is not anchored"),
    "OBJ · dependency_edges[*]": (at(("obj", "dependency_edges", 0, "edge_class"))("R2-EVIDENCED"),
                                  r"dependency_edges\[0\]: 1 unknown key"),
    "OBJ · dependency_edges[*].quote": (at(("obj", "dependency_edges", 0, "quote"))("never there"),
                                        r"dependency_edges quote for .* is not anchored"),
    "OBJ · status_basis.<field>": (at(("obj", "status_basis", "type_status", "x"))("y"),
                                   r"status_basis\.type_status: 1 unknown key"),
    "OBJ · status_basis.<field>.rule_or_reasoning, .what_says_this, .what_would_make_this_wrong":
        (at(("obj", "status_basis", "type_status", "what_says_this"))(5), r"what_says_this is not a string \(row 30a\)"),
    "OBJ · status_basis.<field>.epistemic_class": (at(("obj", "status_basis", "type_status", "epistemic_class"))("VERIFIED"),
                                                   r"\(row 31a\)"),
    "OBJ · status_basis.<field>.sources": (at(("obj", "status_basis", "type_status", "sources"))([S3]),
                                           r"status_basis.*outside the object's cited sources"),
    "OBJ · (verified cited sources)": (at(("obj", "status_basis", "type_status", "sources"))([S1, S3]),
                                       r"outside the object's cited sources"),
    "OBJ · hindsight_dependency": (at(("obj", "hindsight_dependency"))([S3]),
                                   r"hindsight_dependency.*outside the object's cited sources"),
    "OBJ · track_composition": (at(("obj", "track_composition"))({OUT: 1}), r"\(row 31d\)"),
    "OBJ, REG · author_role": (at(("reg", 0, "author_role"))("HUMAN"), r"author_role is not AI-AGENT \(row 34\)"),
    "OBJ · analysis_date": (at(("obj", "analysis_date"))("2026-13-01"), r"analysis_date is not YYYY-MM-DD"),
    "OBJ, REG, GAP · generation_parameters": (at(("gap", 0, "generation_parameters"))(5),
                                              r"generation_parameters is neither a string nor an object"),
    "REG · epistemic_class": (at(("reg", 0, "epistemic_class"))("SOURCE"), r"\(row 31b\)"),
    "REG · supporting_evidence[*]": (at(("reg", 0, "supporting_evidence", 0, "page"))(1),
                                     r"supporting_evidence\[0\]: 1 unknown key"),
    "REG · supporting_evidence[*].anchor": (lambda w: w["reg"][0]["supporting_evidence"][0].update(anchor=" ", quote=""),
                                            r"supporting_evidence\[0\] needs a source_id and an anchor or a quote"),
    "REG · historical_anchor[*]": (at(("reg", 0, "historical_anchor", 0, "x"))(1), r"historical_anchor\[0\]: 1 unknown key"),
    "REG · derived_from_records": (at(("reg", 0, "derived_from_records"))([f"{B}:1"]), r"\(row 32e\)"),
    "REG · claim_type": (at(("reg", 0, "claim_type"))(OUT), r"claim_type outside .*\(row 32b\)"),
    "REG · execution_impact": (at(("reg", 0, "execution_impact"))("AFFECTS-CURRENT-BATCH"), r"\(row 32c\)"),
    "REG · (VERDICT-EVIDENCE-CONFLICT record)": (at(("frr", S1, "pair_evidence_checks", 0, "supports"))("NO"),
                                                 r"NO without a VERDICT-EVIDENCE-CONFLICT register record"),
    # C3 (G-LOG-0110/0111): four of the five rows C2 reported UNCOVERED with no code check (REG · (record top level),
    # aligned to the adopted G15 rows 29 / 7b, is probed in FULL)
    "REG · historical_anchor[*].historical_position, historical_anchor[*].date_basis":
        (at(("reg", 0, "historical_anchor", 0, "date_basis"))(" "),
         r"historical_anchor\[0\]\.date_basis is not a non-empty string \(row 13a\)"),
    "OBJ · census_reading_disagreements[*].anchor": (at(("obj", "census_reading_disagreements", 0, "anchor"))(DEL),
                                                     r"census_reading_disagreements\[0\]\.anchor is not a non-empty "
                                                     r"string \(row 13b\)"),
    "GAP · source_id": (at(("gap", 0, "source_id"))("not-an-s-id"), r"P1-gap .*: source_id is not an S-id "
                                                                    r"\(§3\.5 GAP · source_id\)"),
    "GAP · dimension": (at(("gap", 0, "dimension"))("no-such-dimension"),
                        r"P1-gap .*: dimension is neither null nor a DIMENSION of the label \(§3\.5 GAP · dimension\)"),
    "FRR · (record)": (at(("frr", S3, "notes"))("x"), r"file-reading record: 1 unknown key"),
    "FRR · source_id": (at(("frr", S3, "source_id"))([S3]), r"non-scalar source_id \[PARSE\]"),
    "FRR · reading_state": (at(("frr", S3, "reading_state"))(OUT), r"reading_state .* off-scale"),
    "FRR · ack_tokens": (at(("frr", S3, "ack_tokens"))(["x"]), r"file-reading record: 1 unknown key"),
    "FRR · facts": (at(("frr", S3, "facts"))("x"), r"facts is not a list \[PARSE\]"),
    "FRR · facts[*]": (at(("frr", S1, "facts", 0, "offset"))(3), r"unknown key\(s\) in a closed element of kind TIMELINE"),
    "FRR · facts[*].fact_id": (at(("frr", S1, "facts", 1, "fact_id"))(1), r"missing or duplicate fact_id"),
    "FRR · facts[*].kind": (at(("frr", S3, "facts"))([{"fact_id": 1, "kind": "SUMMARY", "quote": "plain text"}]),
                            r"outside the closed fact kinds"),
    "FRR · facts[*].quote": (at(("frr", S1, "facts", 0, "quote"))("never in the source"), r"quote not anchored"),
    "FRR · facts[*].<kind field>": (at(("frr", S1, "facts", 1, "birth_kind"))(DEL), r"missing field"),
    "FRR · facts[*].change_candidate, facts[*].concepts, facts[*].type": (at(("frr", S1, "facts", 0, "change_candidate"))(""),
                                                                         r"missing field"),
    "FRR · facts[*].birth_kind": (at(("frr", S1, "facts", 1, "birth_kind"))("Lexical"), r"birth_kind outside .*\(row 31c\)"),
    "FRR · facts[*].finding": (at(("frr", S1, "facts", 2, "finding"))("defines"), r"finding outside .*\(row 31c\)"),
    "FRR · facts[*].dimension": (at(("frr", S1, "facts", 2, "dimension"))("dim-b"), r"claim absence:dim-a .*\[FIELD-MISMATCH"),
    "FRR · facts[*].target_label": (at(("frr", S1, "facts", 3, "target_label"))("lab-gamma"),
                                    r"claim edge:.* \[FIELD-MISMATCH"),
    "FRR · facts[*].contradicts_source": (at(("frr", S2, "facts", 1, "contradicts_source"))(S3),
                                          r"claim contra:.* \[FIELD-MISMATCH"),
    "FRR · facts[*].lifecycle": (at(("frr", S2, "facts", 2, "lifecycle"))("RETIRED"), r"claim lifecycle:.* \[FIELD-MISMATCH"),
    "FRR · pair_evidence_checks": (at(("frr", S3, "pair_evidence_checks"))("x"), r"pair_evidence_checks is not a list \[PARSE\]"),
    "FRR · pair_evidence_checks[*]": (at(("frr", S1, "pair_evidence_checks", 0, "x"))(1), r"pair check 0: 1 unknown key"),
    "FRR · pair_evidence_checks[*].pair_id": (at(("frr", S1, "pair_evidence_checks", 0, "pair_id"))("RP002"),
                                              r"no pair-evidence check for pair"),
    "FRR · pair_evidence_checks[*].supports": (at(("frr", S1, "pair_evidence_checks", 0, "supports"))("MAYBE"),
                                               r"supports 'MAYBE' off-scale"),
    "FRR · pair_evidence_checks[*].quote": (at(("frr", S1, "pair_evidence_checks", 0, "quote"))("never there"),
                                            r"quote not anchored .*\(row 37\)"),
}
# address → (bytes of one agent-file line, failure regex)
PARSE = {
    "ALL · (line format)": (b"[1, 2]", r"not a JSON object"),
    "ALL · (duplicate keys)": (b'{"a": 1, "a": 2}', r"duplicate key \[PARSE\]"),
    "ALL · (malformed agent JSON)": (b"\xff\xfe{}", r"not UTF-8 \[PARSE\]"),
    "CODE · [PARSE]": (b'{"a": ', r"malformed JSON \[PARSE\]"),
    "CODE · [PARSE] duplicate key": (b'{"a": {"b": 1, "b": 1}}', r"SCHEMA parse .*duplicate key"),
}

# address → [(test module, test method)] of existing mutation tests that exercise exactly that rule
XREF = {
    # C4 re-check MINOR-D: ALL · (S-id citation) moved to FULL (T99/T100 sit in a class skipped without git history)
    "ALL · (INV-LEX mentions)": [("test_p3b_s5_r7_inv_lex", "test_T98_meta_mention_changes_nothing_but_typing"),
                                 ("test_p3b_s5_r7_inv_lex", "test_mutation_unknown_sid_creates_no_claim")],
    "OBJ · (EMPTY object)": [("test_p3b_s5_r7_full", "test_row34_annex_e_role_on_a_non_empty_label_fails_U"),
                             ("test_p3b_s5_r7_assemble", "test_T116_objects_in_manifest_order_and_the_empty_object_is_annex_e")],
    "OBJ · (precedence)": [("test_p3b_s5_r7_reconstruction", "test_T74_lateness_requires_established_precedence"),
                           ("test_p3b_s5_r7_full", "test_D5_derived_positions_reported_on_the_positive_control")],
    "OBJ · (declared stage values)": [("test_p3b_s5_r7_full", "test_T16_T18_declared_stages_must_equal_derived")],
    "OBJ · timeline_summary.first_<kind>": [("test_p3b_s5_r7_reconstruction", "test_first_kind_derived_from_births")],
    "OBJ · (CONTESTED via D4)": [("test_p3b_s5_r7_reconstruction", "test_every_relation"),
                                 ("test_p3b_s5_r7_full", "test_T05_d4_without_contradiction_fact")],
    "OBJ · escalations[*].hub_record": [("test_p3b_s5_r7_assemble", "test_T118_hub_empty_label_through_the_verifier"),
                                        ("test_p3b_s5_verify", "test_hub_load_wrong_hub_record")],
    "OBJ · absences.<dim>.relative_timing": [("test_p3b_s5_verify", "test_d23_found_track_b_needs_relative_timing")],
    "OBJ · (Track-B rules, rev3 §14.5)": [("test_p3b_s5_verify", "test_d23_birth_on_track_b")],
    "OBJ · (stage-2 hit file read)": [("test_p3b_s5_r7_full", "test_T114_undecided_unread_file_still_fails_G04")],
    "OBJ · checklist_examined": [("test_p3b_s5_r7_assemble", "test_T124_in_checklist_field_absent_or_incomplete_fails_G09"),
                                 ("test_p3b_s5_r7_assemble", "test_T125_field_on_a_non_checklist_empty_label_fails_schema")],
    "OBJ · (anchored quote locations)": [("test_p3b_s5_r7_evidence", "test_the_six_locations_only_and_not_a_non_found_supplied_by"),
                                         ("test_p3b_s5_r7_full", "test_the_phrase_under_a_non_anchored_quote_key_fails")],
    "OBJ · (anchoring undetermined)": [("test_p3b_s5_r7_full", "test_review_1_no_archive_anchored_location_phrase_is_undetermined"),
                                       ("test_p3b_s5_r7_reconstruction", "test_review_1_anchoring_undetermined_pointer_hits_are_separated")],
    "OBJ · (OMQ-14 row sources)": [("test_p3b_s5_verify", "test_omq14_contract_deviation_escape")],
    "GAP · (file name)": [("test_p3b_s5_r7_assemble", "test_T_04_a_stray_capture_file_in_a_run_directory_is_ignored_and_counted")],
    "FRR · (writers)": [("test_p3b_s5_r7_witness", "test_B5_row4_synthesis_file_reading_records_write_is_w8")],
    "CLAIM · (claim enumeration)": [("test_p3b_s5_r7_universe", "test_claims_enumerated_from_types"),
                                    ("test_p3b_s5_r7_universe", "test_moved_quote_and_escalated_reason_create_no_birth_claim")],
    "CLAIM · (claim search)": [("test_p3b_s5_r7_evidence", "test_claim_resolves_by_search_and_records_the_match"),
                               ("test_p3b_s5_r7_evidence", "test_fact_at_another_source_is_not_a_candidate")],
    "CLAIM · (per-claim codes)": [("test_p3b_s5_r7_evidence", "test_precedence_across_candidates"),
                                  ("test_p3b_s5_r7_evidence", "test_no_fact_of_kind")],
    "CLAIM · (claim_matches)": [("test_p3b_s5_r7_evidence", "test_deterministic_minimal_match"),
                                ("test_p3b_s5_r7_full", "test_H1c_claim_matches_reported_for_audit")],
    "CE · claim-evidence.json": [("test_p3b_s5_r7_witness", "test_H1c_claim_evidence_write_is_w8")],
    "LINT · S3-LINT.json": [("test_p3b_s5_r7_witness", "test_H1b_s3_lint_write_is_w8")],
    "READ-LOG · (file)": [("test_p3b_s5_r7_evidence", "test_T14_T15_readlog_vs_witness")],
    "TOOL · (tool artifacts)": [("test_p3b_s5_verify", "test_tool_loaders_raise_the_refusal")],
    "CODE · (claim failure)": [("test_p3b_s5_r7_evidence", "test_no_fact_of_kind")],
    "CODE · (untyped hit_key)": [("test_p3b_s5_r7_universe", "test_non_copied_anchor_with_sid_stays_r7u")],
    "CODE · (W8 Write content)": [("test_p3b_s5_r7_witness", "test_H3_non_string_content_fails_cleanly")],
    "CODE · (W5 assembly binding)": [("test_p3b_s5_r7_witness", "test_H1b_final_validated_hash_differs_from_assembled")],
    "CODE · (tool-artifact refusal)": [("test_p3b_s5_verify", "test_tool_loaders_raise_the_refusal")],
    "CALLS · (reader invocation)": [("test_p3b_s5_r7_universe", "test_canonical_reader_grammar"),
                                    ("test_p3b_s5_r7_witness", "test_T20_T21_T22_wrong_batch_run_label")],
    "CALLS · (Stage-2A scan tool)": [("test_p3b_s5_r7_full", "test_T49_T50_T51_T52_T53_capability_closure")],
    "CALLS · (Read)": [("test_p3b_s5_r7_full", "test_T90_displayed_input_content_mismatch")],
    "CALLS · content_match": [("test_p3b_s5_r7_witness", "test_T90_displayed_content_mismatch")],
    "CALLS · (Write)": [("test_p3b_s5_r7_witness", "test_B5_row4_synthesis_file_reading_records_write_is_w8"),
                        ("test_p3b_s5_r7_witness", "test_H1b_s3_lint_write_is_w8")],
    "CALLS · (file edits)": [("test_p3b_s5_r7_witness", "test_H3_edit_tools_on_a_permitted_path_are_strict")],
    "CALLS · (call counts)": [("test_p3b_s5_r7_witness", "test_T56_zero_tool_and_declined")],
    "CALLS · (synthesis reader calls)": [("test_p3b_s5_r7_witness", "test_T19_synthesis_reader_call")],
    "CALLS · (hub reads)": [("test_p3b_s5_verify", "test_step7_read_for_hub"),
                            ("test_p3b_s5_verify", "test_hub_step10_hit_file_not_read_at_step1")],
    "CALLS · (forbidden tools)": [("test_p3b_s5_r7_witness", "test_T49_T50_T51_T52_unauthorized_tools")],
    "CALLS · (SEAL)": [("test_p3b_s5_r7_witness", "test_H3_non_allowed_holdout_sid_in_a_write_is_a_seal_stop"),
                       ("test_p3b_s5_r7_witness", "test_H3_allowed_mention_in_a_permitted_write_is_no_seal_stop")],
    "CALLS · (handback)": [("test_p3b_s5_r7_properties", "test_T94_every_tool_call_maps_to_exactly_one_class_or_a_violation")],
    # C3: the two rows C2 reported UNCOVERED for want of a mutation test
    "CALLS · (reads after the last Write)": [("test_p3b_s5_r7_witness",
                                              "test_C3_single_reader_call_after_the_last_write_is_w5")],
    "RUN-MANIFEST · (file)": [("test_p3b_s5_r7_witness", "test_C3_run_manifest_write_is_w8")],
}

# rows with impl / agree status that state no checkable predicate (reason each)
EXEMPT_NO_PREDICATE = {
    "ALL · (supersession of rev3 and R5/R6)": "scope and precedence statement of the annex itself; no record predicate",
}   # C3: OBJ · census_reading_disagreements[*].stage1_terms now states status doc in its source column
# stated rules without a mutation test or without a code check: REPORTED FINDINGS, not exempt. C2 reported seven
# (REG · (record top level); REG · historical_anchor[*] strings; OBJ · census_reading_disagreements[*].anchor;
# GAP · source_id; GAP · dimension; CALLS · (reads after the last Write); RUN-MANIFEST · (file)); C3 enforced four of
# the five without a code check (UNIT probes above) and added the two missing mutation tests (XREF above). The fifth,
# REG · (record top level), was aligned to the adopted G15 rows 29 / 7b (open; S-id-bearing extra keys free; status
# keys forbidden) and is probed in FULL (a `status` key fails; an S-id-bearing extra key passes). None remains.
UNCOVERED = {}


def _resolve(mod, meth):
    """The test ids named meth in module mod that RUN here: a test skipped by a class- or method-level unittest.skip /
    skipIf / skipUnless decision does not resolve (C4 re-check MINOR-D: a skipped test is no coverage)."""
    m = importlib.import_module(mod)
    return [f"{mod}.{n}.{meth}" for n, c in vars(m).items()
            if isinstance(c, type) and issubclass(c, unittest.TestCase) and meth in vars(c)
            and not getattr(c, "__unittest_skip__", False) and not getattr(vars(c)[meth], "__unittest_skip__", False)]


class AnnexToCode(unittest.TestCase):
    longMessage = False

    def test_classification_is_complete_and_disjoint(self):
        maps = {"unit": set(UNIT), "parse": set(PARSE), "full": set(FULL), "xref": set(XREF),
                "exempt": set(EXEMPT_NO_PREDICATE), "uncovered": set(UNCOVERED)}
        for name, s in maps.items():
            self.assertEqual(sorted(s - set(BY_ADDR)), [], name)                  # every address is an annex row
        seen = collections.Counter(a for s in maps.values() for a in s)
        self.assertEqual(sorted(a for a, n in seen.items() if n > 1), [])
        need = {r["address"] for r in ROWS if r["status"] in ("impl", "agree", "partial", None)}   # C4: + partial
        self.assertEqual(sorted(need - set(seen)), [])
        self.assertEqual(sorted(a for a in seen if BY_ADDR[a]["status"] in ("doc", "PENDING")), [])

    def test_exempt_doc_and_pending_rows(self):
        ex = {r["address"]: ("doc: descriptive, not checked" if r["status"] == "doc" else "PENDING: not enforced yet")
              for r in ROWS if r["status"] in ("doc", "PENDING")}
        self.assertEqual(len(ex), 14)                    # C3: + OBJ · census_reading_disagreements[*].stage1_terms
        self.assertFalse([r["address"] for r in ROWS if r["status"] is None])        # C3: every row states a status

    def test_unit_positive_control_generated_from_the_annex(self):
        self.assertEqual(len(unit_failures(world())), 0)

    def test_unit_mutations(self):
        for addr, (mut, rx) in UNIT.items():
            with self.subTest(row=addr):
                w = world()
                mut(w)
                F = unit_failures(w)
                self.assertTrue(any(re.search(rx, x) for x in F), addr)

    def test_parse_positive_control_and_mutations(self):
        self.assertEqual(parse_failures(b'{"a": 1}'), [])
        for addr, (raw, rx) in PARSE.items():
            with self.subTest(row=addr):
                self.assertTrue(any(re.search(rx, x) for x in parse_failures(raw)), addr)

    def test_cross_references_resolve(self):
        for addr, refs in XREF.items():
            for mod, meth in refs:
                with self.subTest(row=addr, test=meth):
                    self.assertEqual(len(_resolve(mod, meth)), 1, f"{addr}: {mod}.{meth}")

    def test_c4_a_skipped_test_never_counts_as_a_cross_reference(self):
        """C4 re-check MINOR-D: a cross-referenced test that is skipped in this environment (class- or method-level
        unittest.skip / skipIf / skipUnless) does not resolve, so it never counts as coverage."""
        import types
        m = types.ModuleType("c4_skip_probe_module")

        class Live(unittest.TestCase):
            def test_live(self):
                pass

            @unittest.skip("method skipped")
            def test_method_skipped(self):
                pass

        @unittest.skipIf(True, "class skipped")
        class Dead(unittest.TestCase):
            def test_in_skipped_class(self):
                pass
        m.Live, m.Dead = Live, Dead
        sys.modules[m.__name__] = m
        try:
            self.assertEqual(_resolve(m.__name__, "test_live"), [f"{m.__name__}.Live.test_live"])
            self.assertEqual(_resolve(m.__name__, "test_method_skipped"), [])
            self.assertEqual(_resolve(m.__name__, "test_in_skipped_class"), [])
        finally:
            del sys.modules[m.__name__]

    def test_no_uncovered_row_remains(self):
        self.assertEqual(UNCOVERED, {})

    def test_register_top_level_is_open_for_s_id_bearing_keys(self):
        """REG · (record top level), adopted G15 rows 29 / 7b: additional keys are free, S-id-bearing ones included
        (e.g. the rev3 §13.4 'where the gap becomes visible' content)."""
        self.assertIn("including S-id-bearing ones", row("REG", "(record top level)")["rule"])
        self.assertNotIn("R7-U", row("REG", "(record top level)")["rule"])
        for v in (f"visible at {S1}", {"where": [S1, S2]}, [S1]):
            w = world()
            at(("reg", 0, "free_note"))(v)(w)
            self.assertEqual(unit_failures(w), [])

    def test_c3_rows_variants_fail_coded_and_never_raise(self):
        """C3: further violations of the four rows (agent-authored values of any JSON type) are coded failures."""
        cases = {
            "row 13a": [at(("reg", 0, "historical_anchor", 0, "historical_position"))(""),
                        at(("reg", 0, "historical_anchor", 0, "historical_position"))(5),
                        at(("reg", 0, "historical_anchor", 0, "date_basis"))(DEL),
                        at(("reg", 0, "historical_anchor", 0, "date_basis"))(None)],
            "row 13b": [at(("obj", "census_reading_disagreements", 0, "anchor"))(""),
                        at(("obj", "census_reading_disagreements", 0, "anchor"))(None),
                        at(("obj", "census_reading_disagreements", 0, "anchor"))(["§1"])],
            "GAP · source_id": [at(("gap", 0, "source_id"))(None), at(("gap", 0, "source_id"))([S1]),
                                at(("gap", 0, "source_id"))(f"{S1} "), at(("gap", 0, "source_id"))(DEL)],
            "GAP · dimension": [at(("gap", 0, "dimension"))(["dim-a"]), at(("gap", 0, "dimension"))({"d": 1}),
                                at(("gap", 0, "dimension"))(3), at(("gap", 0, "dimension"))(DEL)],
        }
        for needle, muts in cases.items():
            for i, mut in enumerate(muts):
                with self.subTest(rule=needle, case=i):
                    w = world()
                    mut(w)
                    self.assertTrue(any(needle in x for x in unit_failures(w)), (needle, i))

    def test_c3_rows_admit_what_the_annex_admits(self):
        """A P1-gap dimension that is a DIMENSION of the label, or null, passes; without a known slice only the type
        is checked; a non-empty historical_anchor / census anchor string passes."""
        for mut in (at(("gap", 0, "dimension"))("dim-a"), at(("gap", 0, "dimension"))(None),
                    at(("reg", 0, "historical_anchor", 0, "date_basis"))("x"),
                    at(("obj", "census_reading_disagreements", 0, "anchor"))("§2")):
            w = world()
            mut(w)
            self.assertEqual(unit_failures(w), [])
        g = gap_from_annex()
        self.assertEqual(U.gap_violations(dict(g, dimension="any-text")), [])            # dims unknown: type only
        self.assertTrue(U.gap_violations(dict(g, dimension=["any-text"])))
        self.assertTrue(U.gap_violations(dict(g, dimension="any-text"), frozenset()))    # no DIMENSION: null only

    def test_line_format_nan_and_infinity_are_parse_failures(self):
        """ALL · (line format): no NaN or Infinity. Both agent-file readers at R7 fail them with a coded [PARSE] /
        SCHEMA parse string (json parse_constant), never an exception; revisions <= 6 keep json.loads unchanged."""
        self.assertIn("no NaN or Infinity", row("ALL", "(line format)")["domain"])
        for raw in (b'{"a": NaN}', b'{"a": Infinity}', b'{"a": [-Infinity]}', b'{"a": {"b": NaN}}'):
            with self.subTest(raw=raw):
                F = parse_failures(raw)
                self.assertTrue(any(re.search(r"line 1: NaN or Infinity \[PARSE\]", x) for x in F), F)
                self.assertTrue(any(re.search(r"SCHEMA parse .*:1: NaN or Infinity", x) for x in F), F)
        d = tempfile.mkdtemp(prefix="c3nan-")
        p = os.path.join(d, "f.jsonl")
        try:
            with open(p, "wb") as f:
                f.write(b'{"a": NaN}\n')
            self.assertEqual(len(V.read_jsonl(p)), 1)
            self.assertNotIn("__parse_error__", V.read_jsonl(p)[0])
        finally:
            os.remove(p)
            os.rmdir(d)

    def test_run_manifest_is_no_permitted_write(self):
        for role in ("UNIT", "SINGLE", "SYNTHESIS"):
            self.assertFalse(any(p.endswith("RUN-MANIFEST.json") for p in U.permitted_writes(READ_RUN, role)))


# --- full probes: the production verifier on the valid synthetic batch (r7_full_fixture) --------------------------
def _objs(st):
    return st["ctx"]["objs"]


def _pick(st, pred):
    """The object of the first SINGLE label (plan order) satisfying pred (no label name is written here)."""
    for lab, L in st["plan"]["labels"].items():
        o = next(x for x in _objs(st) if x["working_label"] == lab)
        if L["path"] == "SINGLE" and pred(o):
            return o
    raise LookupError("no SINGLE object with the required shape")


RICH = lambda o: bool(o.get("dependency_edges")) and any(                         # noqa: E731
    a.get("resolution") == "FOUND" for a in o["absences"].values()) and any(
    d.get("hit_kind") == "raw" for d in o.get("stage2_dispositions") or [])


def _relabel_assembled_object(root, adir, info):
    """post hook: the assembled objects.jsonl names a label that is not assigned (the fixture builds its run outputs
    by label, so the label is changed in the assembly file the verifier reads)."""
    import r7_full_fixture as FX
    p = os.path.join(root, U.LEDGER, f"{FX.OB}-R7", "objects.jsonl")
    lines = open(p, encoding="utf-8").read().splitlines()
    o = json.loads(lines[0])
    o["working_label"] = "lab-not-assigned"
    lines[0] = json.dumps(o, sort_keys=True, separators=(",", ":"), ensure_ascii=False)
    with open(p, "w", encoding="utf-8") as f:
        f.write("\n".join(lines) + "\n")


TIER_Z = lambda o: o.get("tier") == "Z"                                              # noqa: E731


def _o(pred=RICH):
    def deco(f):
        return lambda st: f(_pick(st, pred), st)
    return deco


def _reg_of(st, o, pred=lambda r: True):
    return next(r for r in st["ctx"]["reg"] if r.get("working_label") == o["working_label"] and pred(r))


def _found(o):
    return next(a for a in o["absences"].values() if a.get("resolution") == "FOUND")


def _first_s2(o, kind=None):
    return next(d for d in o["stage2_dispositions"] if kind is None or d.get("hit_kind") == kind)


FULL = {
    # C4 re-check MINOR-D: a non-skippable probe (an S-id outside the slice, 02-FILES and the reads: AUDIT)
    "ALL · (S-id citation)": (_o()(lambda o, st: o["timeline"][0].update(date_basis="dated by S0000")),
                              r"^AUDIT cited S-ids"),
    "OBJ, REG, GAP · run_id": (_o()(lambda o, st: o.update(run_id=f"{o['batch_id']}-R7-L01S")), r"G-07 .*provenance ids"),
    "OBJ, REG, GAP · batch_id": (_o()(lambda o, st: o.update(batch_id="OB0000")), r"G-07 .*provenance ids"),
    "OBJ, REG, GAP · contract_sha256": (_o()(lambda o, st: o.update(contract_sha256="0" * 64)), r"G-07 .*provenance ids"),
    "OBJ · input_manifest_sha256": (_o()(lambda o, st: o.update(input_manifest_sha256="0" * 64)), r"G-07 .*provenance ids"),
    "OBJ, REG, GAP · model_id": (_o()(lambda o, st: o.update(model_id=OUT)), r"G-07 .*model_id"),
    "REG, GAP · input_manifest_sha256": (lambda st: st["ctx"]["gap"][0].update(input_manifest_sha256="0" * 64),
                                         r"SCHEMA .*keys differ from the schema"),
    "OBJ, REG · (forbidden status keys)": (_o()(lambda o, st: o.update(status="ACCEPTED")), r"G-09 .*STATUS field"),
    "OBJ · (closed top level)": (_o()(lambda o, st: o.update(finding="x")), r"SCHEMA .*keys outside the schema"),
    "OBJ · working_label": (lambda st: st.update(post=_relabel_assembled_object), r"G-02 object labels differ"),
    "OBJ · tier": (_o()(lambda o, st: o.update(tier=OUT)), r"G-05 .*: tier="),
    "OBJ · hub": (_o()(lambda o, st: o.update(hub=True)), r"HUB .*record hub=True"),
    "OBJ · timeline[*].historical_position": (_o()(lambda o, st: o["timeline"][0].pop("historical_position")),
                                              r"SCHEMA .*timeline\[.*\] keys"),
    "OBJ · timeline[*].date_basis": (_o()(lambda o, st: o["timeline"][0].pop("date_basis")), r"SCHEMA .*timeline\[.*\] keys"),
    "OBJ · timeline[*].order": (_o()(lambda o, st: o["timeline"][0].update(order=OUT)), r"G-05 .*order="),
    "OBJ · timeline[*].date_applies_to_file": (_o()(lambda o, st: o["timeline"][0].update(date_applies_to_file=OUT)),
                                               r"G-05 .*date_applies_to_file="),
    "OBJ · semantic_status": (_o(TIER_Z)(lambda o, st: o.update(semantic_status="CONTESTED")), r"SEMANTIC .*Tier Z must be"),
    "OBJ · semantic_status_rule": (_o()(lambda o, st: o.update(semantic_status_rule="ROW-9")),
                                   r"G-05 .*semantic_status_rule"),
    "OBJ · semantic_status_note": (_o(TIER_Z)(lambda o, st: o.update(semantic_status_note="another note")),
                                   r"SEMANTIC .*Tier Z must be"),
    "OBJ · semantic_evidence": (_o()(lambda o, st: o["semantic_evidence"].pop("d5")), r"SCHEMA .*semantic_evidence keys"),
    "OBJ · type_status": (_o()(lambda o, st: o.update(type_status=OUT)), r"G-05 .*type_status="),
    "OBJ · mathematical_status": (_o()(lambda o, st: o.update(mathematical_status=OUT)), r"G-05 .*mathematical_status="),
    "OBJ · primary_layer": (_o()(lambda o, st: o.update(primary_layer=OUT)), r"G-05 .*primary_layer="),
    "OBJ · secondary_roles": (_o()(lambda o, st: o.update(secondary_roles=[OUT])), r"G-05 .*secondary_role"),
    "OBJ · escalations[*]": (_o()(lambda o, st: o["escalations"].append(
        {"field": "type_status", "reason": "OTHER", "detail": "d", "note": "x"})), r"SCHEMA .*escalation keys"),
    "OBJ · escalations[*].reason": (_o()(lambda o, st: o["escalations"].append(
        {"field": "type_status", "reason": OUT, "detail": "d"})), r"G-05 .*escalation reason"),
    "OBJ · escalations[*].detail": (_o()(lambda o, st: o["escalations"].append(
        {"field": "type_status", "reason": "OTHER"})), r"SCHEMA .*escalation keys"),
    "OBJ · births": (_o()(lambda o, st: o["births"].pop("formal")), r"SCHEMA .*births keys"),
    "OBJ · births.<kind>": (_o()(lambda o, st: o["births"].update(formal=OUT)), r"G-05 .*births\.formal="),
    "OBJ · absences.<dim>": (_o()(lambda o, st: _found(o).update(page=1)), r"SCHEMA .*absences\..* keys"),
    "OBJ · absences.<dim>.resolution": (_o()(lambda o, st: _found(o).update(resolution=OUT)), r"G-05 .*resolution="),
    "OBJ · (GENUINELY-UNDEFINED census)": (_o()(lambda o, st: _found(o).update(
        resolution="GENUINELY-UNDEFINED-AFTER-CENSUS", supplied_by=None)),
        r"G-04 .*GENUINELY-UNDEFINED .*(not FALSE-HIT/UNSUPPLIED|no stage-2 dispositions)"),
    "OBJ · absences.<dim>.negative_label": (_o()(lambda o, st: _found(o).update(
        negative_label=next(x for x in braced("OBJ", "absences.<dim>.negative_label") if x != _found(o)["negative_label"]))),
        r"G-04 .*negative_label ≠"),
    "OBJ · absences.<dim>.population_basis": (_o()(lambda o, st: _found(o).update(population_basis=OUT)),
                                              r"G-09 .*population_basis"),
    "OBJ · absences.<dim>.reason": (_o()(lambda o, st: _found(o).pop("reason")), r"SCHEMA .*absences\..* keys"),
    "OBJ · absences.<dim>.supplied_by.anchor": (_o()(lambda o, st: _found(o)["supplied_by"].update(anchor="")),
                                                r"G-04 .*without supplied_by source/anchor/quote"),
    "OBJ · stage2_dispositions": (_o()(lambda o, st: o["stage2_dispositions"].append("x")),
                                  r"SCHEMA .*stage2 entry not an object"),
    "OBJ · stage2_dispositions[*].source_id": (_o()(lambda o, st: _first_s2(o).update(source_id="S0000")),
                                               r"G-04 .*dispositions cover"),
    "OBJ · stage2_dispositions[*].hit_kind": (_o()(lambda o, st: _first_s2(o).update(hit_kind=OUT)),
                                              r"G-04 .*dispositions cover"),
    "OBJ · stage2_dispositions[*].hit_key": (_o()(lambda o, st: _first_s2(o, "raw").update(
        hit_key=str(_first_s2(o, "raw")["hit_key"]))), r"SCHEMA .*raw hit_key"),
    "OBJ · stage2_dispositions[*].term_index": (_o()(lambda o, st: _first_s2(o).update(
        term_index=str(_first_s2(o)["term_index"]))), r"SCHEMA .*term_index .* is not an integer"),
    "OBJ · stage2_dispositions[*].by_dimension.<dimension>": (_o()(lambda o, st: _first_s2(o)["by_dimension"].update(
        {next(iter(_first_s2(o)["by_dimension"])): OUT})), r"G-05 .*disposition"),
    "OBJ · stage2_dispositions[*].reason": (_o()(lambda o, st: _first_s2(o).pop("reason")), r"SCHEMA .*disposition keys"),
    "OBJ · dependency_edges[*].kind": (_o()(lambda o, st: o["dependency_edges"][0].update(kind=OUT)), r"G-05 .*: edge"),
    "OBJ · status_basis": (_o()(lambda o, st: next(iter(o["status_basis"].values())).update(anti_projection="")),
                           r"G-08 .*without an anti_projection"),
    "OBJ · status_basis.<field>.anti_projection": (_o()(lambda o, st: next(iter(o["status_basis"].values())).pop(
        "anti_projection")), r"G-08 .*without an anti_projection"),
    "OBJ · proposed_by": (_o()(lambda o, st: o.update(proposed_by="HUMAN")), r"G-05 .*proposed_by="),
    "OBJ · evidence_presentation": (_o()(lambda o, st: o.update(evidence_presentation=OUT)), r"G-05 .*evidence_presentation="),
    "OBJ · record_status": (_o()(lambda o, st: o.update(record_status="ACCEPTED")), r"G-11 .*record_status"),
    "REG · (record top level)": (_o()(lambda o, st: _reg_of(st, o).update(status="SUPPORTED")), r"G-09 .*STATUS field"),
    "REG · rs_id": (_o()(lambda o, st: _reg_of(st, o).update(rs_id="x:1")), r"G-07 .*rs_id not"),
    "REG · working_label": (_o()(lambda o, st: _reg_of(st, o).update(working_label="lab-not-assigned")),
                            r"G-02 .*working_label not assigned"),
    "REG · kind": (_o()(lambda o, st: _reg_of(st, o).update(kind=OUT)), r"G-05 .*kind"),
    "REG · lens": (_o()(lambda o, st: _reg_of(st, o).update(lens=OUT)), r"G-09 .*lens="),
    "REG · scale": (_o()(lambda o, st: _reg_of(st, o).update(scale=OUT)), r"G-09 .*scale="),
    "REG · statement": (_o()(lambda o, st: _reg_of(st, o).pop("statement")), r"SCHEMA .*missing \[.*statement"),
    "REG · output_layer": (_o()(lambda o, st: _reg_of(st, o).update(
        output_layer={"B": "C", "C": "B"}[_reg_of(st, o)["output_layer"]])), r"G-05 .*output_layer"),
    "REG · supporting_evidence[*].evidence_kind": (_o()(lambda o, st: _reg_of(st, o, lambda r: r.get(
        "supporting_evidence"))["supporting_evidence"][0].update(evidence_kind=OUT)), r"G-05 .*evidence_kind"),
    "REG · origin": (_o()(lambda o, st: _reg_of(st, o).update(origin=OUT)), r"G-05 .*origin"),
    "REG · related_labels": (_o()(lambda o, st: _reg_of(st, o).update(related_labels="x")),
                             r"SCHEMA .*related_labels is not a list"),
    "REG · lifecycle_stage": (_o()(lambda o, st: _reg_of(st, o).update(lifecycle_stage=OUT)), r"G-09 .*lifecycle_stage="),
    "REG · gap_status": (lambda st: next(r for r in st["ctx"]["reg"] if r.get("kind") == "GAP").update(gap_status=OUT),
                         r"G-09 .*GAP without a §13\.4 gap_status"),
    "REG · proposed_topic_definitions": (_o()(lambda o, st: _reg_of(st, o)["topics"].append("PROPOSED:NEW-TOPIC")),
                                         r"G-12 .*PROPOSED:NEW-TOPIC without a definition"),
    "REG · (profile keys)": (_o()(lambda o, st: _reg_of(st, o).update(kind="HYPOTHESIS", output_layer="C",
                                                                      lifecycle_stage="TEST-DEFINED")),
                             r"G-09 .*: missing \["),
    "REG · (SCHEMA-LIMITATION record)": (_o()(lambda o, st: o["escalations"].append(
        {"field": "type_status", "reason": "SCHEMA-LIMITATION", "detail": "d"})),
        r"G-09 .*SCHEMA-LIMITATION escalation without a SCHEMA-LIMITATION register record"),
    "GAP · (record)": (lambda st: st["ctx"]["gap"][0].update(note="x"), r"SCHEMA .*keys differ from the schema"),
    "GAP · gap_id": (lambda st: st["ctx"]["gap"][0].update(gap_id="x:G1"), r"G-07 .*gap_id not"),
    "GAP · working_label": (lambda st: st["ctx"]["gap"][0].update(working_label="lab-not-assigned"),
                            r"G-02 .*working_label not assigned"),
    "GAP · anchor": (lambda st: st["ctx"]["gap"][0].pop("anchor"), r"SCHEMA .*keys differ from the schema"),
    "GAP · quote, what_p1_missed": (lambda st: st["ctx"]["gap"][0].pop("what_p1_missed"),
                                    r"SCHEMA .*keys differ from the schema"),
    "GAP · found_via": (lambda st: st["ctx"]["gap"][0].update(found_via=OUT), r"G-05 .*found_via"),
}


class FullProbes(unittest.TestCase):
    """The production verifier (p3b_s5_verify.verify → verify_r7) on r7_full_fixture: the valid batch passes; each
    probe mutates one value to a value outside the annex domain (or removes a key the annex requires)."""
    longMessage = False

    @classmethod
    def setUpClass(cls):
        import r7_full_fixture as FX
        cls.FX = FX
        cls.BASE = FX.base()

    def test_positive_control_and_fixture_values_lie_in_the_annex_domains(self):
        body = self.FX.verify(self.BASE)
        self.assertEqual(body["result"], "BATCH-PASS")
        for o in _objs(self.BASE):
            self.assertIn(o["tier"], braced("OBJ", "tier"))
            self.assertIn(o["primary_layer"], braced("OBJ", "primary_layer"))
            self.assertIn(o["record_status"], braced("OBJ", "record_status"))
            for p in o["timeline"]:
                self.assertIn(p["order"], braced("OBJ", "timeline[*].order"))
                self.assertIn(p["change_vs_previous"], braced("OBJ", "timeline[*].change_vs_previous"))
            for a in o["absences"].values():
                self.assertIn(a["resolution"], braced("OBJ", "absences.<dim>.resolution"))
            for d in o["stage2_dispositions"]:
                self.assertIn(d["method"], braced("OBJ", "stage2_dispositions[*].method"))
        for r in self.BASE["ctx"]["reg"]:
            self.assertIn(r["lens"], braced("REG", "lens"))
            self.assertIn(r["lifecycle_stage"], braced("REG", "lifecycle_stage"))
        for g in self.BASE["ctx"]["gap"]:
            self.assertIn(g["found_via"], braced("GAP", "found_via"))

    def test_register_extra_s_id_bearing_key_passes_the_production_verifier(self):
        """REG · (record top level) (adopted G15 rows 29 / 7b): an additional register key carrying an S-id cited by
        the label's object is free — the production verifier still passes the batch."""
        def mut(st):
            o = _pick(st, RICH)
            _reg_of(st, o).update(visibility_note=f"the gap becomes visible at {o['timeline'][0]['source_id']}")
        self.assertEqual(self.FX.verify(self.BASE, mutate=mut)["result"], "BATCH-PASS")

    def test_mutations(self):
        for addr, (mut, rx) in FULL.items():
            with self.subTest(row=addr):
                body = self.FX.verify(self.BASE, mutate=mut)
                self.assertNotEqual(body["result"], "BATCH-PASS", addr)
                self.assertTrue(any(re.search(rx, x) for x in body["failures"]), addr)


class Counts(unittest.TestCase):
    def test_coverage_counts(self):
        probed = set(UNIT) | set(PARSE) | set(FULL)
        n = {"rows": len(ROWS), "probed (annex-generated mutation)": len(probed), "cross-referenced": len(XREF),
             "exempt doc/PENDING": sum(1 for r in ROWS if r["status"] in ("doc", "PENDING")),
             "exempt no predicate": len(EXEMPT_NO_PREDICATE), "uncovered (reported)": len(UNCOVERED)}
        self.assertEqual(sum(v for k, v in n.items() if k != "rows"), len(ROWS))


if __name__ == "__main__":
    unittest.main()
