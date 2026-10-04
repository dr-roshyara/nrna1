#!/usr/bin/env python3
"""C4 (G-LOG-0110, G-LOG-0111; C-REVIEW MATERIAL-1): the CLAUSE-LEVEL audit of the R7 agent-output annex (addendum §3.5),
the companion of test_p3b_s5_r7_annex_reachability (whose helpers, synthetic world and fixture probes it reuses).

A row-level probe exercises ONE clause of a row's rule, so a compound rule could claim `agree` / `impl` for clauses the
verifier does not check. Every agree / impl / partial row is split here into its atomic clauses (exact substrings of
its domain/format or rule cell), each with a verdict:
  enforced    — the verifier checks it; evidence file:line; its OWN probe (one mutation per clause: unit / full /
                parse / raise / full_absent, or an xref to an existing exact mutation test), or "row" (the row-level
                UNIT / FULL / PARSE / XREF entry of the reachability test exercises exactly this clause; at most one);
  audit       — semantic / judgement, not a verifier predicate → the cell carries MARK_AUDIT right after the clause;
  pending     — mechanically checkable but not built → the cell carries MARK_PENDING right after the clause;
  descriptive — a definition, pointer, typing or scope statement (no predicate on the agent's output).
SPLITS: a clause whose text cannot be cut further but which has a second part with another verdict (an enforced clause
whose checked part is narrower than the text; or, C4 re-check MINOR-C, a PENDING presence part with an audit-criterion
adequacy part); the cell carries, after the clause's own mark if any, the second part's marker plus a qualifier naming
it. QUALIFIERS: the qualifier after an unenforced clause's own mark. Evidence file:line refers to scripts/ at
88042d202.
The table audit-p3b/canary-diag/annex/ANNEX-CLAUSE-AUDIT.md is generated from CLAUSES (no S-id, no label name).
No corpus, no repository write (temp dirs only).
  cd scripts/tests && PYTHONPATH=.:.. python3 -m unittest test_p3b_s5_r7_annex_clauses
"""
import collections
import re
import unittest

import test_p3b_s5_r7_annex_reachability as R

# the reachability module's helpers and fixture constants (its TestCase classes are NOT imported: no double run)
globals().update({k: v for k, v in vars(R).items()
                  if not k.startswith("__") and not (isinstance(v, type) and issubclass(v, unittest.TestCase))})

MARK_AUDIT = "[not a verifier predicate — audit criterion (§21)]"
MARK_PENDING = "[PENDING — proposed for G3]"
MARKS = {"audit": MARK_AUDIT, "pending": MARK_PENDING}
VERDICTS = ("enforced", "audit", "pending", "descriptive")


# ==================================================================================================== group A
# C4 clause audit, group A (addendum lines 459-483: ALL rows, OBJ/REG/GAP provenance rows, OBJ top-level rows up to
# OBJ · timeline). Paste after FULL in tests/test_p3b_s5_r7_annex_reachability.py (helpers of that module in scope).
# Skipped (doc / PENDING): none in this range.


def _ca_holdout_id():
    """A synthetic hold-out file id of the test seal (testlib.FAKE_HF; never printed)."""
    import p3b_s5_ops_testlib as TL
    return sorted(TL.FAKE_HF)[0]


def _ca_dup_assembled_object(root, adir, info):
    """post hook: the assembled objects.jsonl carries its first object twice (one label repeated, G-02)."""
    import r7_full_fixture as FX
    p = os.path.join(root, U.LEDGER, f"{FX.OB}-R7", "objects.jsonl")
    lines = open(p, encoding="utf-8").read().splitlines()
    with open(p, "w", encoding="utf-8") as f:
        f.write("\n".join(lines + lines[:1]) + "\n")


def _ca_firewall(st):
    """The first timeline source of the RICH object is marked FIREWALL-LIMITED in the verifier's discovery rows for
    exactly one files_meta() call (the self-restoring patch is consumed by p3b_s5_verify.verify; nothing printed)."""
    import r7_full_fixture as FX
    cm = FX.v.c
    orig = cm.files_meta
    sid = _pick(st, RICH)["timeline"][0]["source_id"]

    def patched():
        cm.files_meta = orig
        m = dict(orig())
        m[sid] = dict(m.get(sid) or {}, status="FIREWALL-LIMITED")
        return m
    cm.files_meta = patched


CLAUSES_A = {
    "ALL · (supersession of rev3 and R5/R6)": [
        ("Under R7, the rev3 schema-E id formats, the §C file names, the §A.4 scratch directory and the §A.1 reader "
         "grammar are replaced by R7 §2.6, §5.4 and §5.5", "descriptive",
         "scope statement (the replacing rules are rows of R7 §2.6/§5.4/§5.5); EXEMPT_NO_PREDICATE", None),
        ("rev3 text on them does not apply", "descriptive", "precedence statement; EXEMPT_NO_PREDICATE", None),
        ("This annex is the complete agent-output schema under R7", "descriptive",
         "scope statement; completeness is what the H4 reachability test checks (CodeToAnnex)", None),
        ("where it differs from rev3, R5 or R6 text, this annex governs", "descriptive", "precedence statement", None),
        ("R5/R6 text binds an agent only through a row of this annex", "descriptive", "precedence statement", None),
    ],
    "ALL · (line format)": [
        ("one JSON object per line", "enforced",
         "p3b_s5_r7_evidence.py record_violations (not a JSON object); p3b_s5_verify.py:357 read_jsonl; "
         "PARSE row probe `[1, 2]`", "row"),
        ("UTF-8", "enforced", "p3b_s5_r7_verify.py:139 _jl_agent; p3b_s5_verify.py:351 read_jsonl",
         ("parse", b'{"a": "\xff"}', r"line 1: not UTF-8 \[PARSE\]")),
        ("no duplicate keys", "enforced", "p3b_s5_r7_verify.py:133 _jl_agent; p3b_s5_verify.py:343 read_jsonl",
         ("parse", b'{"a": 1, "a": 2}', r"line 1: duplicate key \[PARSE\]")),
        ("no NaN or Infinity", "enforced", "p3b_s5_r7_verify.py:135 _jl_agent; p3b_s5_verify.py:347 read_jsonl",
         ("parse", b'{"a": -Infinity}', r"SCHEMA parse .*:1: NaN or Infinity")),
        ("a run file need not be canonical", "descriptive", "a permission (no predicate)", None),
        ("The assembly writes canonical JSON lines (sorted keys, compact separators)", "enforced",
         "p3b_s5_r7_orchestrate.py:771 (U.canon per line) — a tool property, tested on the assembly",
         ("xref", [("test_p3b_s5_r7_assemble",
                    "test_T116_T_03_blocks_in_manifest_order_file_order_kept_canonical_lines")])),
    ],
    "ALL · (duplicate keys)": [
        ("no key may occur twice in one JSON object; there is no last-wins", "enforced",
         "p3b_s5_r7_verify.py:107 _no_dup (object_pairs_hook, every nesting level); p3b_s5_verify.py:308",
         ("parse", b'{"a": {"b": 1, "b": 2}}', r"R7-E r: file-reading-records\.jsonl line 1: duplicate key \[PARSE\]")),
        ("In an object, register or P1-gap run file the assembly refuses (R4)", "enforced",
         "p3b_s5_r7_orchestrate.py:631 _no_dup, :655 R4",
         ("xref", [("test_p3b_s5_r7_assemble", "test_T_07_R4_malformed_lines")])),
        ("In `file-reading-records.jsonl` it is a coded R7-E failure of the [PARSE] family", "enforced",
         "p3b_s5_r7_verify.py:133; PARSE row probe (duplicate key [PARSE])", "row"),
    ],
    "ALL · (malformed agent JSON)": [
        ("a line of an agent-written file that is not UTF-8, not JSON, or not a JSON object is a coded failure, never "
         "an exception", "enforced", "p3b_s5_r7_verify.py:121-142; p3b_s5_verify.py:327-362; PARSE row probe "
                                     "(not UTF-8, both readers)", "row"),
        ("`file-reading-records.jsonl` → R7-E [PARSE] (CODE · [PARSE])", "enforced", "p3b_s5_r7_verify.py:141",
         ("parse", b'{"a": ', r"^R7-E r: file-reading-records\.jsonl line 1: malformed JSON \[PARSE\]$")),
        ("an object, register or P1-gap run file → the assembly refuses (R4)", "enforced",
         "p3b_s5_r7_orchestrate.py:647-657",
         ("xref", [("test_p3b_s5_r7_assemble", "test_T_07_R4_malformed_lines")])),
        ("an assembly file → `SCHEMA parse`", "enforced", "p3b_s5_verify.py:539 (read_jsonl __parse_error__)",
         ("parse", b'"text"', r"^SCHEMA parse f\.jsonl:1: not a JSON object$")),
    ],
    "ALL · (closed schema Σ)": [
        ("Σ = the rev3 object record as amended by R7 and by this annex", "descriptive", "definition of Σ", None),
        ("validation covers required keys", "enforced", "p3b_s5_verify.py:620-623 (SCHEMA missing)",
         ("full", _o()(lambda o, st: o.pop("primary_layer")), r"SCHEMA .*: missing \[")),
        ("non-null", "enforced", "p3b_s5_r7_universe.py:399-400 (source_id non-null S-id)",
         ("unit", at(TP0 + ("source_id",))(None), r"is not an S-id \(required, non-null\)")),
        ("forbidden", "enforced", "p3b_s5_verify.py:649-650 (G-09 STATUS field)",
         ("full", _o()(lambda o, st: o.update(corpus_status="x")), r"G-09 .*STATUS field")),
        ("unknown keys", "enforced", "p3b_s5_verify.py:621-625 (SCHEMA keys outside the schema)",
         ("full", _o()(lambda o, st: o.update(extra_key="x")), r"SCHEMA .*keys outside the schema")),
        ("value types", "enforced", "p3b_s5_verify.py:626-629 (SCHEMA shape)",
         ("full", _o()(lambda o, st: o.update(secondary_roles="FOUNDATIONAL")), r"SCHEMA .*secondary_roles is not a list")),
        ("closed enums (every discriminator)", "enforced", "p3b_s5_verify.py:675-676 (G-05 closed values)",
         ("full", _o()(lambda o, st: o.update(evidence_presentation="V2")), r"G-05 .*evidence_presentation=")),
        ("cardinality", "enforced", "p3b_s5_r7_universe.py:414-416 (one point per source)",
         ("unit", lambda w: w["obj"]["timeline"].append(dict(copy.deepcopy(w["obj"]["timeline"][0]),
                                                             change_vs_previous="RESTATES")),
          r"timeline: duplicate point")),
        ("the uniqueness keys K", "enforced", "p3b_s5_r7_universe.py:459-461 (superseded_by_sources unique source)",
         ("unit", lambda w: w["obj"]["superseded_by_sources"].append({"source_id": S2}),
          r"superseded_by_sources: duplicate source")),
        ("An unknown key fails with or without an S-id (T03, T40)", "enforced",
         "p3b_s5_verify.py:621-625 (exact key set, value-independent)",
         ("full", _o()(lambda o, st: o.update(extra_note=f"see {o['timeline'][0]['source_id']}")),
          r"SCHEMA .*keys outside the schema")),
        ("An unknown discriminator value is R7-U", "enforced", "p3b_s5_r7_universe.py:401-405 (closed enum, R7-U)",
         ("unit", at(TP0 + ("change_vs_previous",))("SUPERSEDES"), r"^R7-U .*outside the closed enum")),
        ("An element row marked **closed** admits exactly the keys it lists", "enforced",
         "p3b_s5_r7_universe.py:570-572 _closed (row 7a); UNIT row probe (states extra key)", "row"),
        ("An element marked **open** admits further keys, but a further key that carries an S-id is an untyped "
         "location → R7-U", "enforced", "p3b_s5_r7_universe.py:722-741 typing_violations (default-deny)",
         ("unit", at(("obj", "generation_parameters", "note"))(f"after {S1}"),
          r"^R7-U .*untyped S-id-bearing location 'generation_parameters\.note'")),
    ],
    "ALL · (S-id citation)": [
        ("each S-id written individually as `S####`", "enforced",
         "p3b_s5_r7_reconstruction.py:241-243 + p3b_s5_common.py:182-183 (abbreviated / joined ids are S3 ranges)",
         ("unit", at(TP0 + ("historical_position",))(f"{S1}-02"), r"S3 .*S-id range")),
        ("every cited S-id is in the run's slice or in a witnessed, non-refused read of the batch (AUDIT)", "enforced",
         "p3b_s5_verify.py:1144-1150",
         ("full", _o()(lambda o, st: o["timeline"][0].update(date_basis="dated by S0000")), r"^AUDIT cited S-ids")),
        ("every S-id is in 02-FILES (G-01)", "enforced", "p3b_s5_verify.py:1151-1153",
         ("full", _o()(lambda o, st: o["timeline"][0].update(date_basis="dated by S0000")),
          r"^G-01 S-ids not in 02-FILES")),
        ("hold-out ids never occur (QUARANTINE)", "enforced", "p3b_s5_verify.py:1175-1185",
         ("full", _o()(lambda o, st: o["timeline"][0].update(date_basis=f"dated by {_ca_holdout_id()}")),
          r"^QUARANTINE outputs carry")),
    ],
    "ALL · (S-id ranges)": [
        ("two S-ids joined by a dash", "enforced", "p3b_s5_common.py:179; UNIT row probe", "row"),
        ("by two or more dots", "enforced", "p3b_s5_common.py:180",
         ("unit", at(TP0 + ("historical_position",))(f"{S1}..{S2}"), r"S3 .*S-id range")),
        ("or by the words to, through, thru, until, till, bis or up to", "enforced", "p3b_s5_common.py:177, 181",
         ("unit", at(TP0 + ("historical_position",))(f"{S1} up to {S2}"), r"S3 .*S-id range")),
        ("\"between S#### and S####\"", "enforced", "p3b_s5_common.py:183 SID_BETWEEN",
         ("unit", at(TP0 + ("historical_position",))(f"between {S1} and {S2}"), r"S3 .*S-id range")),
        ("\"from S#### to S####\"", "enforced", "p3b_s5_common.py:183 SID_BETWEEN",
         ("unit", at(TP0 + ("historical_position",))(f"from {S1} to {S2}"), r"S3 .*S-id range")),
        ("also with an abbreviated second id", "enforced", "p3b_s5_common.py:182 (S?(\\d{1,4}))",
         ("unit", at(TP0 + ("historical_position",))(f"between {S1} and {S2[1:]}"), r"S3 .*S-id range")),
        ("forbidden anywhere in an object, register or P1-gap record", "enforced",
         "p3b_s5_r7_reconstruction.py:239-243 (every record passed: object + register + P1-gap)",
         ("unit", at(("gap", 0, "what_p1_missed"))(f"{S1}-{S2}"), r"S3 .*record 2: S-id range")),
        ("quotes included", "enforced", "p3b_s5_r7_reconstruction.py:240 (full json text, quotes not stripped)",
         ("unit", at(("reg", 0, "supporting_evidence", 0, "quote"))(f"{S1}-{S2}"), r"S3 .*record 1: S-id range")),
        ("Enumerate with \", \" or \"/\"", "descriptive", "authoring guidance (the permitted form)", None),
        ("\"/\", \":\" and arrows are not ranges", "descriptive",
         "definition of a range (p3b_s5_common.py:172-176: not matched by human ruling G-LOG-0045)", None),
        ("`\\u` decoding", "pending",
         "JSON-level escapes are decoded by the line parser (p3b_s5_verify.py:339), but a literal backslash-u sequence "
         "in a string value is re-escaped by json.dumps (p3b_s5_r7_reconstruction.py:240) and p3b_s5_common.py:187 "
         "then leaves a backslash before the decoded dash, so SID_RANGE does not match; probe: historical_position "
         "<S> + literal backslash-u2013 + <S> passes the unit checks (no S3 failure)", None),
        ("NFKC", "enforced", "p3b_s5_common.py:188",
         ("unit", at(TP0 + ("historical_position",))(S1 + "－" + S2), r"S3 .*S-id range")),
        ("removal of format characters", "enforced", "p3b_s5_common.py:191-192",
         ("unit", at(TP0 + ("historical_position",))(S1 + "​-​" + S2), r"S3 .*S-id range")),
        ("dash folding", "enforced", "p3b_s5_common.py:194",
         ("unit", at(TP0 + ("historical_position",))(S1 + "–" + S2), r"S3 .*S-id range")),
    ],
    "ALL · (INV-LEX mentions)": [
        ("an S-id in a META or NONE location is a mention only", "descriptive",
         "definition (INV-LEX); the consequences are the next clauses", None),
        ("It creates no claim, evidence, precedence or lifecycle", "enforced",
         "p3b_s5_r7_universe.py:770 claims() reads fixed typed paths; XREF row tests (T98, unknown S-id creates no "
         "claim)", "row"),
        ("G-01", "enforced", "p3b_s5_verify.py:1151-1153 (every S-id of the record text)",
         ("full", _o()(lambda o, st: o["timeline"][0].update(historical_position="after S0000")),
          r"^G-01 S-ids not in 02-FILES")),
        ("AUDIT", "enforced", "p3b_s5_verify.py:1144-1150",
         ("full", _o()(lambda o, st: o["timeline"][0].update(historical_position="after S0000")),
          r"^AUDIT cited S-ids")),
        ("QUARANTINE", "enforced", "p3b_s5_verify.py:1175-1185",
         ("full", _o()(lambda o, st: o["timeline"][0].update(historical_position=f"after {_ca_holdout_id()}")),
          r"^QUARANTINE outputs carry")),
        ("S3", "enforced", "p3b_s5_r7_reconstruction.py:241-243 (META date_basis text)",
         ("unit", at(TP0 + ("date_basis",))(f"{S1}-{S2}"), r"S3 .*S-id range")),
        ("its META row's rule", "enforced", "p3b_s5_r7_universe.py:745-767 meta_violations (⊆ verified cited sources)",
         ("unit", at(("obj", "hindsight_dependency"))([S1, S3]), r"hindsight_dependency\[\*\] names .* outside the object's "
                                                                  r"cited sources")),
    ],
    "ALL · (F-ids and FIREWALL-LIMITED)": [
        ("no F-id (`F####`) in an object record except inside a value at one of the six anchored quote locations "
         "whose quote the verifier anchors", "enforced", "p3b_s5_verify.py:261-273 fid_layer_a_r7; UNIT row probe",
         "row"),
        ("rev3's G-01 rule is unchanged; only its quote exemption is narrowed", "descriptive",
         "change-history statement (P-19)", None),
        ("No file marked FIREWALL-LIMITED in the 02-FILES discovery rows (their `status`, as `files_meta` reads them) "
         "may be cited as evidence", "enforced",
         "p3b_s5_verify.py:437, 1154-1173 (the mark is read from the 02-FILES discovery rows via files_meta; C4 "
         "re-check MINOR-A corrected the cell, which said 'in the slice')",
         ("full", _ca_firewall, r"^G-01 FIREWALL-LIMITED file used as evidence")),
    ],
    "ALL · (layer separation)": [
        ("layer-B/C content never enters a layer-A field", "audit",
         "no general check: only the proxies (pointer phrases, register ids, register statement text >= 40 chars, "
         "research_time key, status_basis class) are checked (p3b_s5_verify.py:227-258, 736); probe (full): a "
         "paraphrased hypothesis / structure-candidate text in a FOUND absence reason passes the production verifier", None),
        ("no timeline point cites a register record (G-12)", "enforced",
         "p3b_s5_verify.py:243-249 (pointer phrase); UNIT row probe (timeline date_basis 'see the register')", "row"),
        ("The layer-A rows below (OBJ · pointer phrases, register ids, register statement text, research_time) make "
         "this checkable", "descriptive", "pointer to the proxy rows", None),
    ],
    "OBJ, REG, GAP · run_id": [
        ("exactly `<B>-R7` (the assembly id)", "enforced", "p3b_s5_verify.py:1092-1094 (register G-07)",
         ("full", _o()(lambda o, st: _reg_of(st, o).update(run_id=f"{o['batch_id']}-R6")), r"^G-07 .*provenance ids")),
        ("the dispatched run id never appears here (T123)", "enforced",
         "p3b_s5_verify.py:639-641; FULL row probe (object run_id = a dispatched id)", "row"),
        ("The dispatched run id is used only for the ledger directory, the reader's `--run`, the READ-LOG, I(run) "
         "and the binding line", "descriptive", "where the other id is used (not a record predicate)", None),
    ],
    "OBJ, REG, GAP · batch_id": [
        ("`<B>`", "enforced", "p3b_s5_verify.py:639-641, 1092, 1133; FULL row probe", "row"),
    ],
    "OBJ, REG, GAP · contract_sha256": [
        ("64 lower-case hex", "enforced", "p3b_s5_verify.py:639-641 (equality with the manifest entry's value)",
         ("full", _o()(lambda o, st: o.update(contract_sha256=o["contract_sha256"].upper())), r"^G-07 .*provenance ids")),
        ("copy the value of the slice field `contract_sha256`", "enforced", "p3b_s5_verify.py:639-641; FULL row probe",
         "row"),
        ("It is the manifest entry's `contract_sha256`, which is the rev3 contract's sha256", "descriptive",
         "definition of the copied value", None),
        ("it is **not** the `contract.sha256` of R7 §2.5", "enforced", "p3b_s5_verify.py:639-641",
         ("full", _o()(lambda o, st: o.update(contract_sha256=U.ADDENDUM_SHA256)), r"^G-07 .*provenance ids")),
    ],
    "OBJ · input_manifest_sha256": [
        ("64 lower-case hex", "enforced", "p3b_s5_verify.py:639-641 (equality with the slice value)",
         ("full", _o()(lambda o, st: o.update(input_manifest_sha256=o["input_manifest_sha256"].upper())),
          r"^G-07 .*provenance ids")),
        ("copy the value of the slice field `input_manifest_sha256`", "enforced",
         "p3b_s5_verify.py:639-641; FULL row probe", "row"),
    ],
    "REG, GAP · input_manifest_sha256": [
        ("not a key of the register", "pending",
         "no code: the register top level is open (p3b_s5_r7_universe.py:636-638; p3b_s5_verify.py:1058-1070 checks "
         "missing core keys only); probe: a register record with input_manifest_sha256 passes the production verifier",
         None),
        ("In a P1-gap record it fails the closed key set", "enforced",
         "p3b_s5_verify.py:1130-1131; FULL row probe", "row"),
    ],
    "OBJ, REG, GAP · model_id": [
        ("exactly the string given on the dispatch prompt's `model_id:` line", "enforced",
         "p3b_s5_r7_orchestrate.py:265-297 (PL-1 renders the served id), :734-735 (R10: object = --model-id); the "
         "verifier itself checks membership only (p3b_s5_verify.py:143)",
         ("xref", [("test_p3b_s5_r7_assemble", "test_B5_row6_model_id_line_carries_the_passed_served_id")])),
        ("it is one of `claude-opus-5-5`, `claude-opus-5-5[1m]`", "enforced",
         "p3b_s5_verify.py:126, 642-643, 1093, 1134; FULL row probe", "row"),
        ("the assembly refuses an object whose `model_id` differs from the orchestrator's served id (R10)", "enforced",
         "p3b_s5_r7_orchestrate.py:734-735",
         ("xref", [("test_p3b_s5_r7_assemble", "test_T122_R10_model_id")])),
        ("Every record of the run carries the same value", "pending",
         "no code: the assembly compares only the object (orchestrate.py:734); register / P1-gap records are checked "
         "for membership only (verify.py:1093, 1134); probe: a register record with the other served id passes the "
         "production verifier", None),
    ],
    "OBJ, REG, GAP · generation_parameters": [
        ("a string, or a JSON object", "enforced", "p3b_s5_r7_universe.py:559-567 _common_formats; UNIT row probe",
         "row"),
        ("any other JSON type fails", "enforced", "p3b_s5_r7_universe.py:565-566 (object record)",
         ("unit", at(("obj", "generation_parameters"))(["default"]),
          r"generation_parameters is neither a string nor an object")),
    ],
    "OBJ · (EMPTY object)": [
        ("Annex E (EMPTY-OBJECT v1)", "enforced", "p3b_s5_r7_orchestrate.py:571-620 empty_object, :712-716",
         ("xref", [("test_p3b_s5_r7_assemble",
                    "test_T116_objects_in_manifest_order_and_the_empty_object_is_annex_e")])),
        ("tool-written by the assembly", "enforced",
         "p3b_s5_r7_orchestrate.py:706-716 (R5: an agent run directory for an EMPTY label is refused)",
         ("xref", [("test_p3b_s5_r7_assemble", "test_T_07_R5_a_run_directory_for_the_empty_label")])),
        ("Agents never write an EMPTY object", "enforced",
         "p3b_s5_r7_verify.py:267-270 (Annex E role on a non-EMPTY label); XREF row test row34", "row"),
    ],
    "OBJ, REG · (forbidden status keys)": [
        ("`status`, `STATUS` and `corpus_status` are forbidden keys", "enforced",
         "p3b_s5_verify.py:649-650; FULL row probe (object `status`)", "row"),
        ("in object and register records", "enforced", "p3b_s5_verify.py:1095-1096 (register)",
         ("full", _o()(lambda o, st: _reg_of(st, o).update(STATUS="SUPPORTED")), r"^G-09 .*: STATUS field")),
    ],
    "OBJ · (closed top level)": [
        ("the rev3 schema-E object keys as amended here", "descriptive", "definition of the key set", None),
        ("the object's top-level key set is closed", "enforced", "p3b_s5_verify.py:621-625",
         ("full", _o()(lambda o, st: o.update(object_note="x")), r"SCHEMA .*keys outside the schema")),
        ("Slice-only names (`best_historical_date_basis`, `mtime_block`, `order_evidence`, `source_meta`, "
         "`in_checklist`)", "enforced", "p3b_s5_verify.py:621-625",
         ("full", _o()(lambda o, st: o.update(mtime_block={})), r"SCHEMA .*keys outside the schema")),
        ("`finding`", "enforced", "p3b_s5_verify.py:621-625; FULL row probe", "row"),
        ("`topics` and `research_time` are not object keys and fail", "enforced",
         "p3b_s5_verify.py:621-625 (and G-12 research_time, :241)",
         ("full", _o()(lambda o, st: o.update(topics=["AMBIGUITY"])), r"SCHEMA .*keys outside the schema")),
    ],
    "OBJ · working_label": [
        ("the assigned label", "enforced", "p3b_s5_verify.py:591-595; FULL row probe (unassigned label)", "row"),
        ("each assigned label exactly once (G-02)", "enforced", "p3b_s5_verify.py:591-595 (repeated)",
         ("full", lambda st: st.update(post=_ca_dup_assembled_object), r"G-02 object labels differ .*repeated 1")),
    ],
    "OBJ · tier": [
        ("{U, Z}", "enforced", "p3b_s5_verify.py:674-676; FULL row probe", "row"),
        ("copy the slice `tier`", "enforced", "p3b_s5_verify.py:677-678",
         ("full", _o()(lambda o, st: o.update(tier={"U": "Z", "Z": "U"}[o["tier"]])), r"G-05 .*≠ slice tier")),
        ("`semantic_status` null", "enforced", "p3b_s5_verify.py:769-771",
         ("full", _o(TIER_Z)(lambda o, st: o.update(semantic_status="HOMONYM-SPLIT")), r"SEMANTIC .*Tier Z must be")),
        ("the H-11a note", "enforced", "p3b_s5_verify.py:769-771",
         ("full", _o(TIER_Z)(lambda o, st: o.update(semantic_status_note="NO-PAIR-EVIDENCE")),
          r"SEMANTIC .*Tier Z must be")),
        ("rule ROW-0", "enforced", "p3b_s5_verify.py:769-771",
         ("full", _o(TIER_Z)(lambda o, st: o.update(semantic_status_rule="ROW-3")), r"SEMANTIC .*Tier Z must be")),
    ],
    "OBJ · tier_causing_pair_ids": [
        ("pair ids", "enforced", "p3b_s5_verify.py:689-690 (⊆ the slice's pair ids)",
         ("full", _o()(lambda o, st: o.update(tier_causing_pair_ids=["RP-NOT-A-PAIR"])),
          r"G-05 .*tier_causing_pair_ids not among the slice's pairs")),
        ("registry NONE: no S-id may occur", "enforced", "p3b_s5_r7_universe.py:738-739; UNIT row probe", "row"),
    ],
    "OBJ · hub": [
        ("true or false", "enforced", "p3b_s5_verify.py:626-629 (shape bool)",
         ("full", _o()(lambda o, st: o.update(hub="false")), r"SCHEMA .*: hub is not a bool")),
        ("copy the slice `hub`", "enforced", "p3b_s5_verify.py:630-631; FULL row probe", "row"),
    ],
    "OBJ · timeline": [
        ("a JSON list", "enforced", "p3b_s5_r7_universe.py:389-391; UNIT row probe", "row"),
        ("`[]` when no timeline evidence exists", "pending",
         "no code: a null timeline is skipped (universe.py:389 tests only non-null non-lists; verify.py:628 skips "
         "None); probe (full): a RICH object with timeline null (summary relations cleared, births NOT-EVIDENCED) "
         "passes the production verifier, identically to timeline []", None),
        ("with no evidence write `timeline: []`", "pending", "as the domain clause (same probe)", None),
        ("NOT-EVIDENCED-IN-CAPTURE is then carried by `births` and `current_lifecycle`", "pending",
         "no code links an empty timeline to births / current_lifecycle values (only ESTABLISHED needs a CONFIRMED "
         "point, verify.py:722-723); probe (full): timeline [] with current_lifecycle 'ACTIVE' passes the production "
         "verifier, identically to current_lifecycle NOT-EVIDENCED-IN-CAPTURE", None),
        ("A non-object element fails (T04)", "enforced", "p3b_s5_r7_universe.py:394-396",
         ("unit", lambda w: w["obj"]["timeline"].append("x"), r"timeline\[2\] is not an object")),
        ("The predecessor of a point is the previous list element", "descriptive",
         "definition (used by the change_vs_previous rules)", None),
        ("Historical order and completeness (one point per stating source) are audited, not checked", "audit",
         "stated as audited; no code; probe (full): two timeline points of a SINGLE object swapped in list order pass "
         "the production verifier", None),
    ],
}

# ==================================================================================================== group B
# C4 group B (addendum lines 484-513): clause-level audit of OBJ · timeline[*] … OBJ · mathematical_status.
# Every row of the range is agree/impl (no doc / PENDING row in this range).
# Paths in evidence are relative to scripts/. "row" = the row's existing UNIT/FULL/XREF entry exercises this clause.


def _cb_drop_fact(sid, kind):
    def m(w):
        w["frr"][sid]["facts"] = [f for f in w["frr"][sid]["facts"] if f["kind"] != kind]
    return m


def _cb_partial(sid, extra=None):
    def m(w):
        w["frr"][sid]["reading_state"] = "READ-PARTIAL"
        if extra:
            extra(w)
    return m


def _cb_d5(w):
    w["obj"]["semantic_evidence"]["d5"].append({"source_id": S1, "quote": Q})


_TWO = lambda o: len(o.get("timeline") or []) >= 2 and RICH(o)                     # noqa: E731

CLAUSES_B = {
    "OBJ · timeline[*]": [
        ("closed: {source_id, historical_position, date_basis, order, states, change_vs_previous, date_applies_to_file}",
         "enforced", "p3b_s5_verify.py:696-697 (exact key set, SCHEMA)",
         ("full", _o()(lambda o, st: o["timeline"][0].update(extra_key="x")), r"SCHEMA .*timeline\[.*\] keys")),
        ("uniqueness key `source_id` (T42)", "enforced", "p3b_s5_r7_universe.py:413-415; UNIT row probe (duplicate point)",
         "row"),
    ],
    "OBJ · timeline[*].source_id": [
        ("`S####`", "enforced", "p3b_s5_r7_universe.py:399-400",
         ("unit", at(TP0 + ("source_id",))("not-an-s-id"), r"timeline\[0\]\.source_id .* is not an S-id")),
        ("missing or null → R7-U (T01, T02)", "enforced",
         "p3b_s5_r7_universe.py:397-400 (missing; null fails the S-id test); UNIT row probe (missing)", "row"),
    ],
    "OBJ · timeline[*].historical_position": [
        ("free", "descriptive", "no format beyond the next clause", None),
        ("non-empty string", "pending",
         "only key presence is checked (p3b_s5_verify.py:696-697, the required column; FULL row probe pops the key); "
         "probe: the value '', 5 or null passes the unit checks and the production verifier (BATCH-PASS)", None),
        ("registry META", "descriptive",
         "typing statement (contract REGISTRY row, loaded by U.load_contract); states no agent predicate", None),
        ("Not a precedence input", "descriptive",
         "verifier behaviour by construction: p3b_s5_r7_reconstruction.py:42-51 dated_position reads only slice meta "
         "and date_applies_to_file", None),
        ("S-ids allowed (META row exists)", "descriptive", "permission, not a predicate", None),
    ],
    "OBJ · timeline[*].date_basis": [
        ("free", "descriptive", "no format beyond the next clause", None),
        ("non-empty string", "pending",
         "only key presence is checked (p3b_s5_verify.py:696-697, the required column; FULL row probe pops the key); "
         "probe: the value '', 5 or null passes the unit checks and the production verifier (BATCH-PASS)", None),
        ("not a precedence input", "descriptive",
         "verifier behaviour by construction: p3b_s5_r7_reconstruction.py:42-51 (date_basis never read)", None),
        ("Registry META (§3.3, v2.9 row): an S-id here is a mention (§3.0)", "descriptive",
         "typing statement (contract REGISTRY META row); states no agent predicate", None),
    ],
    "OBJ · timeline[*].order": [
        ("{ORDERED, UNORDERED-BLOCK}", "enforced", "p3b_s5_verify.py:701-706 (G-05); FULL row probe", "row"),
        ("a NOT-CONFIRMED point keeps its order value (null only with a rule-(b) escalation, F1)", "enforced",
         "p3b_s5_verify.py:704-709 (F1)",
         ("full", _o()(lambda o, st: o["timeline"][0].update(date_applies_to_file="NOT-CONFIRMED", order=None)),
          r"F1 .*NOT-CONFIRMED point .* has no order value")),
        ("UNORDERED-BLOCK position is never precedence", "descriptive",
         "verifier behaviour by construction: p3b_s5_r7_reconstruction.py:42-58 (precedence never reads order)", None),
    ],
    "OBJ · timeline[*].states": [
        ("closed: ⊆ {epistemic_class, quote, step}", "enforced", "p3b_s5_r7_universe.py:590-592 (_closed, row 7a); "
         "UNIT row probe", "row"),
    ],
    "OBJ · timeline[*].states.epistemic_class": [
        ("{SOURCE, INFERENCE}", "enforced", "p3b_s5_verify.py:698-700 (G-05)",
         ("full", _o()(lambda o, st: o["timeline"][0]["states"].update(epistemic_class=OUT)),
          r"G-05 .*states\.epistemic_class not SOURCE\|INFERENCE")),
        ("SOURCE ⇒ a non-empty `quote`", "enforced", "p3b_s5_r7_universe.py:406-411 (row 14); UNIT row probe", "row"),
        ("INFERENCE ⇒ a non-empty `step`", "enforced", "p3b_s5_r7_universe.py:406-411 (row 14)",
         ("unit", at(TP0 + ("states", "epistemic_class"))("INFERENCE"), r"INFERENCE without a non-empty step \(row 14\)")),
        ("The two are not mutually exclusive", "descriptive", "permission, not a predicate", None),
    ],
    "OBJ · timeline[*].states.quote": [
        ("verbatim source text", "enforced", "p3b_s5_r7_evidence.py:330-337, 92-116 (byte anchoring, N-WS only)",
         ("unit", at(TP0 + ("states", "quote"))(Q.upper()), r"timeline quote for .* is not anchored")),
        ("registry QUOTE of `timeline[*].source_id`", "enforced",
         "p3b_s5_r7_evidence.py:288-293, 330-337 (anchored on the point's own source_id)",
         ("unit", at(TP0 + ("states", "quote"))(Q2), r"timeline quote for .* is not anchored")),
        ("Anchored by the verifier on the owning reading run's witnessed bytes (§6)", "enforced",
         "p3b_s5_r7_evidence.py:330-337; UNIT row probe", "row"),
    ],
    "OBJ · timeline[*].states.step": [
        ("the reasoning step", "audit",
         "no code judges that the text is a reasoning step; probe: INFERENCE with step 'x' passes the unit checks (0 failures)", None),
        ("written out", "enforced", "p3b_s5_r7_universe.py:406-411 (non-empty string, row 14); UNIT row probe", "row"),
        ("registry META (§3.3, v2.9 row)", "descriptive", "typing statement (contract REGISTRY META row)", None),
    ],
    "OBJ · timeline[*].change_vs_previous": [
        ("{FIRST, RESTATES, EXTENDS, NARROWS, CHANGES-DEFINITION, CHANGES-TYPE, CHANGES-TERM, CONTRADICTS, RETRACTS, "
         "NOT-COMPARABLE}", "enforced", "p3b_s5_r7_universe.py:401-405; UNIT row probe", "row"),
        ("FIRST, RESTATES, EXTENDS and NOT-COMPARABLE need no whole file", "descriptive",
         "permission (p3b_s5_r7_universe.py:778 WHOLE_NOT_REQUIRED); not a predicate", None),
        ("all others need WHOLE-FILE", "enforced", "p3b_s5_r7_universe.py:777-778 (claim whole); "
         "p3b_s5_r7_evidence.py:345-346",
         ("unit", _cb_partial(S2), r"timeline:\S+ requires whole-file evidence")),
        ("CONTRADICTS ⇒ the point is in `contradicted_by` with the predecessor as target", "enforced",
         "p3b_s5_r7_reconstruction.py:69-77",
         ("xref", [("test_p3b_s5_r7_reconstruction", "test_T73_contradicts_point_missing_from_contradicted_by")])),
        ("RETRACTS ⇒ the point is in `rejected_by`", "enforced", "p3b_s5_r7_reconstruction.py:78-79",
         ("xref", [("test_p3b_s5_r7_reconstruction", "test_retracts_obligation_and_first_point_without_predecessor")])),
        ("with no predecessor → R7-R", "enforced", "p3b_s5_r7_reconstruction.py:72-74",
         ("full", _o(_TWO)(lambda o, st: o["timeline"][0].update(change_vs_previous="CONTRADICTS")),
          r"R7-R .*CONTRADICTS point .* has no predecessor")),
        ("Missing → R7-U (T39)", "enforced", "p3b_s5_r7_universe.py:401-403",
         ("unit", at(TP0 + ("change_vs_previous",))(DEL), r"without change_vs_previous \(required\)")),
    ],
    "OBJ · timeline[*].date_applies_to_file": [
        ("{CONFIRMED, NOT-CONFIRMED, NOT-ASSESSED}", "enforced", "p3b_s5_verify.py:701-706 (G-05); FULL row probe", "row"),
        ("write NOT-ASSESSED where the question does not arise", "audit",
         "judgement (whether the question arises); no code reads NOT-ASSESSED (grep); probe: a CONFIRMED point set to "
         "NOT-ASSESSED passes the unit checks", None),
        ("null only with a rule-(b) escalation whose `field` is `timeline[S####].date_applies_to_file`", "enforced",
         "p3b_s5_verify.py:703-706",
         ("full", _o()(lambda o, st: o["timeline"][0].update(date_applies_to_file=None)),
          r"G-05 .*date_applies_to_file=None")),
        ("This value stays agent-attested", "descriptive", "scope statement, not a predicate", None),
        ("CONFIRMED is a condition of a dated position", "enforced",
         "p3b_s5_r7_reconstruction.py:47-48 (dated_position needs CONFIRMED)",
         ("xref", [("test_p3b_s5_r7_reconstruction", "test_established_only_by_dated_positions")])),
    ],
    "OBJ · (precedence)": [
        ("agents declare no precedence", "enforced",
         "p3b_s5_verify.py:696-697 (closed point key set) and :620-623 (closed top level): a declared precedence key fails",
         ("full", _o()(lambda o, st: o["timeline"][1].update(precedence="after")), r"SCHEMA .*timeline\[.*\] keys")),
        ("Precedence between timeline points is derived by the verifier from the slice and 02-FILES metadata (R7 §4.2)",
         "enforced", "p3b_s5_r7_reconstruction.py:42-58; XREF row entries (T74, D5 derived positions)", "row"),
    ],
    "OBJ · (declared stage values)": [
        ("agents declare no stage value", "enforced", "R7-PROVENANCE declared stages must equal derived (W); XREF row",
         "row"),
        ("Stage values are tool-written (R7-PROVENANCE)", "descriptive", "scope statement", None),
    ],
    "OBJ · timeline_summary": [
        ("closed: exactly {first_lexical, first_conceptual, first_formal, first_operational, first_governance, "
         "later_support, later_refinement, contradicted_by, rejected_by, current_lifecycle}", "enforced",
         "p3b_s5_r7_universe.py:421-422 (unknown keys)",
         ("unit", at(("obj", "timeline_summary", "extra_key"))([]), r"timeline_summary: unknown keys")),
        ("all ten keys are present", "enforced", "p3b_s5_r7_universe.py:423-425 (row 17); UNIT row probe", "row"),
    ],
    "OBJ · timeline_summary.first_<kind>": [
        ("as `births.<kind>`", "descriptive", "format pointer to OBJ · births.<kind>; the copy rule is the rule-cell clause",
         None),
        ("copy `births.<kind>`; compared on its S-id set", "enforced", "p3b_s5_r7_reconstruction.py:81-84; XREF row",
         "row"),
    ],
    "OBJ · timeline_summary.later_support": [
        ("JSON list of", "enforced", "p3b_s5_r7_universe.py:426-429",
         ("unit", at(("obj", "timeline_summary", "later_support"))("x"), r"later_support must be a list of S-ids")),
        ("unique", "enforced", "p3b_s5_r7_universe.py:430-431",
         ("unit", at(("obj", "timeline_summary", "later_support"))([S1, S1]), r"later_support: duplicate entry")),
        ("`S####` strings", "enforced", "p3b_s5_r7_universe.py:428-429; UNIT row probe", "row"),
        ("each element is a `timeline[*].source_id` of this object", "enforced", "p3b_s5_r7_reconstruction.py:85-88",
         ("xref", [("test_p3b_s5_r7_reconstruction", "test_T75_summary_entry_not_a_timeline_point")])),
        ("whose point is RESTATES", "enforced", "p3b_s5_r7_reconstruction.py:89-91",
         ("xref", [("test_p3b_s5_r7_reconstruction", "test_FD1b_extends_belongs_to_later_refinement_not_support")])),
        ("The list is a **candidate** list", "descriptive", "definition", None),
        ("an entry without verifier-derived ESTABLISHED precedence over the object's earliest dated point is filtered "
         "out and reported under `derived_positions.<label>.later_dropped`, never a failure (R7 §4.1.5)", "enforced",
         "p3b_s5_r7_reconstruction.py:104-120, 123-131",
         ("xref", [("test_p3b_s5_r7_reconstruction", "test_T74_lateness_requires_established_precedence")])),
        ("The effective list is the candidates minus the dropped entries", "descriptive", "definition", None),
        ("a downstream reader (audit, §21) subtracts them (P-14)", "audit",
         "an obligation of the audit reader, not of the verifier: the report only lists later_dropped "
         "(p3b_s5_r7_reconstruction.py:104-120); no mutation applies (nothing an agent writes violates it)",
         None),
    ],
    "OBJ · timeline_summary.later_refinement": [
        ("JSON list of", "enforced", "p3b_s5_r7_universe.py:426-429",
         ("unit", at(("obj", "timeline_summary", "later_refinement"))("x"), r"later_refinement must be a list of S-ids")),
        ("unique", "enforced", "p3b_s5_r7_universe.py:430-431; UNIT row probe (duplicate entry)", "row"),
        ("`S####` strings", "enforced", "p3b_s5_r7_universe.py:428-429",
         ("unit", at(("obj", "timeline_summary", "later_refinement"))(["x"]), r"later_refinement must be a list of S-ids")),
        ("each element is a `timeline[*].source_id` of this object", "enforced", "p3b_s5_r7_reconstruction.py:85-88",
         ("xref", [("test_p3b_s5_r7_reconstruction", "test_D5_filtering_keeps_membership_and_class_checks")])),
        ("whose point is EXTENDS, NARROWS or CHANGES-*", "enforced", "p3b_s5_r7_reconstruction.py:92-95",
         ("full", _o(_TWO)(lambda o, st: o["timeline_summary"].update(later_refinement=[o["timeline"][0]["source_id"]])),
          r"R7-R .*later_refinement entry .* \(FD-1′b")),
        ("Candidates, filtered and reported as for later_support", "enforced", "p3b_s5_r7_reconstruction.py:104-120",
         ("xref", [("test_p3b_s5_r7_reconstruction", "test_D5_derived_positions_report")])),
    ],
    "OBJ · timeline_summary.rejected_by": [
        ("JSON list of", "enforced", "p3b_s5_r7_universe.py:426-429; UNIT row probe (a string)", "row"),
        ("unique", "enforced", "p3b_s5_r7_universe.py:430-431",
         ("unit", at(("obj", "timeline_summary", "rejected_by"))([S1, S1]), r"rejected_by: duplicate entry")),
        ("`S####` strings", "enforced", "p3b_s5_r7_universe.py:428-429",
         ("unit", at(("obj", "timeline_summary", "rejected_by"))(["x"]), r"rejected_by must be a list of S-ids")),
        ("each element is a `timeline[*].source_id` of this object", "enforced", "p3b_s5_r7_reconstruction.py:85-88",
         ("full", _o()(lambda o, st: o["timeline_summary"].update(rejected_by=["S0000"])),
          r"R7-R .*rejected_by entry .* is not a timeline point")),
        ("Each element's source has reading state WHOLE-FILE with complete witnessed coverage (a direct check, else R7-E)",
         "enforced", "p3b_s5_r7_evidence.py:404-415 (row 19)",
         ("xref", [("test_p3b_s5_r7_full", "test_row19_rejected_by_non_retracts_member_not_whole")])),
    ],
    "OBJ · timeline_summary.contradicted_by": [
        ("elements closed: {source_id, contradicts}", "enforced", "p3b_s5_r7_universe.py:437-440; UNIT row probe", "row"),
        ("`source_id` and `contradicts` are two distinct timeline points of this object", "enforced",
         "p3b_s5_r7_reconstruction.py:98-103",
         ("xref", [("test_p3b_s5_r7_reconstruction", "test_T44_T46_T47_T48_contradiction_relation")])),
        ("Needs a CONTRADICTION fact (`contradicts_source` = the target)", "enforced",
         "p3b_s5_r7_universe.py:784-787 (claim contra); p3b_s5_r7_evidence.py:246-278",
         ("unit", at(("frr", S2, "facts", 1, "contradicts_source"))(S3), r"claim contra:\S+ .*\[FIELD-MISMATCH")),
        ("and WHOLE-FILE", "enforced", "p3b_s5_r7_universe.py:787 (whole); p3b_s5_r7_evidence.py:345-346",
         ("unit", _cb_partial(S2), r"contra:\S+ requires whole-file evidence")),
        ("Uniqueness on (source_id, contradicts)", "enforced", "p3b_s5_r7_universe.py:444-445",
         ("unit", lambda w: w["obj"]["timeline_summary"]["contradicted_by"].append(
             dict(w["obj"]["timeline_summary"]["contradicted_by"][0])), r"contradicted_by: duplicate relation")),
    ],
    "OBJ · timeline_summary.current_lifecycle": [
        ("free string", "pending",
         "no type check (p3b_s5_r7_reconstruction.py:157 reads str(...)); probe: current_lifecycle = a JSON list "
         "containing the word SUPERSEDED passes the unit checks", None),
        ("the substring `SUPERSEDED` appears iff `superseded_by_sources` is non-empty", "enforced",
         "p3b_s5_r7_reconstruction.py:153-161; UNIT row probe", "row"),
    ],
    "OBJ · superseded_by_sources": [
        ("elements {source_id, position?}", "enforced", "p3b_s5_r7_universe.py:446-450 (source_id required)",
         ("unit", at(("obj", "superseded_by_sources", 0))({"position": "2020-01-01"}),
          r"superseded_by_sources\[0\] must be \{source_id: S-id\}")),
        ("`source_id` an S-id", "enforced", "p3b_s5_r7_universe.py:448",
         ("unit", at(("obj", "superseded_by_sources", 0, "source_id"))("not-an-s-id"),
          r"superseded_by_sources\[0\] must be \{source_id: S-id\}")),
        ("an agent-written `position` is optional and ignored (never compared)", "enforced",
         "p3b_s5_r7_reconstruction.py:158-160 (no comparison); permission verified by an existing test",
         ("xref", [("test_p3b_s5_r7_reconstruction", "test_D5_row22_position_is_derived_not_attested")])),
        ("no other key", "enforced", "p3b_s5_r7_universe.py:447; UNIT row probe (extra key)", "row"),
        ("EVIDENTIARY LIFECYCLE", "enforced", "p3b_s5_r7_universe.py:788-791 (claim lifecycle); p3b_s5_r7_evidence.py:246-278",
         ("unit", _cb_drop_fact(S2, "LIFECYCLE"), r"claim lifecycle:\S+ .*\[NO-FACT-OF-KIND")),
        ("WHOLE-FILE", "enforced", "p3b_s5_r7_universe.py:791 (whole); p3b_s5_r7_evidence.py:345-346",
         ("unit", _cb_partial(S2), r"lifecycle:\S+ requires whole-file evidence")),
        ("(a LIFECYCLE fact with `lifecycle` = `SUPERSEDED`)", "enforced", "p3b_s5_r7_universe.py:790-791 (fields)",
         ("unit", at(("frr", S2, "facts", 2, "lifecycle"))("RETIRED"), r"claim lifecycle:\S+ .*\[FIELD-MISMATCH")),
        ("Agents need write no `position`", "descriptive", "permission, not a predicate", None),
        ("the verifier derives the A.10 file-level position (ISO `YYYY-MM-DD` or `UNDATED`) and reports it under "
         "`derived_positions.<label>.superseded_by_sources`", "enforced",
         "p3b_s5_r7_reconstruction.py:123-131 (file_position), p3b_s5_r7_verify.py derived_positions report",
         ("xref", [("test_p3b_s5_r7_reconstruction", "test_D5_derived_positions_report")])),
    ],
    "OBJ · semantic_status": [
        ("{null, CONTESTED, HOMONYM-SPLIT, `RECONCILED(<relationship>/<basis>, type <tc>)[; …]`, IDENTITY-UNWITNESSED}",
         "enforced",
         "p3b_s5_verify.py:769-783: every rule fixes the value (Tier Z/ROW-0 null, ROW-1 CONTESTED, ROW-2 HOMONYM-SPLIT, "
         "ROW-3/4 = the slice's mechanical value), so a value outside the set fails",
         ("full", _o()(lambda o, st: o.update(semantic_status=OUT)), r"SEMANTIC ")),
        ("Tier Z: null", "enforced", "p3b_s5_verify.py:769-771; FULL row probe", "row"),
        ("ROW-0 (Tier U), ROW-3 and ROW-4: the value", "enforced", "p3b_s5_verify.py:773-778",
         ("full", _o()(lambda o, st: o.update(semantic_status="HOMONYM-SPLIT")),
          r"SEMANTIC .*value differs from the slice's semantic_status_mechanical")),
        ("and note are copied from the slice `semantic_status_mechanical`", "pending",
         "the note is compared for ROW-0 only (p3b_s5_verify.py:775); for ROW-3/ROW-4 only the value is compared "
         "(:777); probe: a ROW-4 object with a different semantic_status_note passes the production verifier "
         "(BATCH-PASS)", None),
        ("ROW-1 and ROW-2 need d4 or d5 evidence", "enforced", "p3b_s5_verify.py:779-783",
         ("full", _o()(lambda o, st: (o.update(semantic_status="CONTESTED", semantic_status_rule="ROW-1"),
                                      o["semantic_evidence"].update(d4=[]))),
          r"SEMANTIC .*ROW-1 needs value CONTESTED and d4 evidence")),
    ],
    "OBJ · semantic_status_rule": [
        ("{ROW-0, ROW-1, ROW-2, ROW-3, ROW-4}", "enforced", "p3b_s5_verify.py:767-768; FULL row probe", "row"),
    ],
    "OBJ · semantic_status_note": [
        ("Tier Z: `NO-PAIR-EVIDENCE — out of domain (H-11a option iii)`", "enforced",
         "p3b_s5_verify.py:769-771; FULL row probe", "row"),
        ("ROW-0/3/4: copied from the slice", "pending",
         "compared for ROW-0 only (p3b_s5_verify.py:775), not for ROW-3/ROW-4 (:777); probe: a ROW-4 object with a "
         "different note passes the production verifier (BATCH-PASS)", None),
        ("registry META", "descriptive", "typing statement (contract REGISTRY META row)", None),
    ],
    "OBJ · (CONTESTED via D4)": [
        ("if `semantic_status` is CONTESTED with ROW-1, every `timeline_summary.contradicted_by[*].source_id` has a "
         "`semantic_evidence.d4` entry", "enforced", "p3b_s5_r7_reconstruction.py:104-109 (INV R-3); XREF row", "row"),
        ("and the d4 sources are PRIMARY per the slice `source_meta` (G-08)", "pending",
         "p3b_s5_verify.py:784-787 checks that AT LEAST ONE d4 source is PRIMARY, not that every d4 source is; probe: "
         "a CONTESTED object with one PRIMARY and one non-PRIMARY d4 source has no G-08 CONTESTED failure", None),
    ],
    "OBJ · semantic_evidence": [
        ("{d4: [...], d5: [...]}", "enforced", "p3b_s5_verify.py:765-766; FULL row probe", "row"),
        ("d4 entries are EVIDENTIARY CONTRADICTION", "enforced",
         "p3b_s5_r7_universe.py:807-811 (claim d4 of kind CONTRADICTION); p3b_s5_r7_evidence.py:246-278",
         ("unit", _cb_drop_fact(S2, "CONTRADICTION"), r"claim d4:\S+ .*\[NO-FACT-OF-KIND")),
        (", whole;", "enforced", "p3b_s5_r7_universe.py:811 (whole); p3b_s5_r7_evidence.py:345-346 (the d4 whole clause)",
         ("unit", _cb_partial(S2), r"d4:\S+ requires whole-file evidence")),
        ("d5 entries are EVIDENTIARY", "enforced",
         "p3b_s5_r7_universe.py:807-811 (claim d5 of kind TWO-CONCEPT; this clause text ends before its kind word, "
         "which is shared with the d5 whole clause)",
         ("unit", _cb_d5, r"claim d5:\S+ .*\[NO-FACT-OF-KIND")),
        ("TWO-CONCEPT, whole", "enforced", "p3b_s5_r7_universe.py:811 (whole); p3b_s5_r7_evidence.py:345-346",
         ("unit", _cb_partial(S1, _cb_d5), r"d5:\S+ requires whole-file evidence")),
    ],
    "OBJ · semantic_evidence.d4[*], semantic_evidence.d5[*]": [
        ("closed: {source_id, quote}", "enforced", "p3b_s5_r7_universe.py:595-597 (row 7a); UNIT row probe", "row"),
        ("`quote` is QUOTE of the entry's `source_id`", "enforced",
         "p3b_s5_r7_evidence.py:302-306, 330-337 (anchored on the entry's own source_id)",
         ("unit", at(("obj", "semantic_evidence", "d4", 0, "quote"))(Q),
          r"semantic_evidence\.d4 quote for .* is not anchored")),
        ("anchored by the verifier", "enforced", "p3b_s5_r7_evidence.py:330-337",
         ("unit", at(("obj", "semantic_evidence", "d4", 0, "quote"))("text the source never contains"),
          r"semantic_evidence\.d4 quote for .* is not anchored")),
    ],
    "OBJ · pair_breakdown": [
        ('map "relationship|basis" → count', "enforced", "p3b_s5_verify.py:625-628 (SCHEMA shape dict)",
         ("full", _o()(lambda o, st: o.update(pair_breakdown=[])), r"SCHEMA .*pair_breakdown is not a dict")),
        ("equals the consumed pairs exactly (G-05)", "enforced", "p3b_s5_verify.py:686-688",
         ("full", _o()(lambda o, st: o["pair_breakdown"].update({"X-REL|X-BASIS": 1})),
          r"G-05 .*pair_breakdown differs from the slice's consumed pairs")),
        ("empty for Tier Z", "enforced", "p3b_s5_verify.py:686-688 (Tier Z slices consume no pair)",
         ("full", _o(TIER_Z)(lambda o, st: o.update(pair_breakdown={"X-REL|X-BASIS": 1})),
          r"G-05 .*pair_breakdown differs from the slice's consumed pairs")),
        ("registry NONE", "enforced", "p3b_s5_r7_universe.py:738-739 (typed NONE); UNIT row probe", "row"),
    ],
    "OBJ · type_status": [
        ("{CLOSED, INCOMPLETE, UNTYPED, null}", "enforced", "p3b_s5_verify.py:670-673 (G-05); FULL row probe", "row"),
        ("null only with an escalation for it", "enforced", "p3b_s5_verify.py:670-673 (SCHEMA-LIMITATION escalation)",
         ("full", _o()(lambda o, st: o.update(type_status=None)), r"G-05 .*type_status=None \(null without")),
        ("CLOSED needs a cited row with a complete type signature", "pending",
         "presence part (C4 re-check MINOR-C): no CLOSED check in the verifier path (grep); probe: type_status CLOSED "
         "on an object with no status_basis entry passes the production verifier (BATCH-PASS). The adequacy part is "
         "the SPLITS entry (audit criterion, rev3 §11.2 minimum evidence)", None),
    ],
    "OBJ · mathematical_status": [
        ("{CONSISTENT, INCONSISTENT, UNDER-SPECIFIED, UNDECIDABLE-FROM-CORPUS, NOT-APPLICABLE, null}", "enforced",
         "p3b_s5_verify.py:670-673 (G-05); FULL row probe", "row"),
        ("null only with an escalation", "enforced", "p3b_s5_verify.py:670-673 (SCHEMA-LIMITATION escalation)",
         ("full", _o()(lambda o, st: o.update(mathematical_status=None)), r"G-05 .*mathematical_status=None \(null without")),
        ("NOT-APPLICABLE only with a reason", "pending",
         "presence part (C4 re-check MINOR-C): no NOT-APPLICABLE check (grep finds only the prepare ENUM); probe: "
         "NOT-APPLICABLE with no status_basis entry passes the production verifier (BATCH-PASS). The adequacy part is "
         "the SPLITS entry (audit criterion)", None),
        ("INCONSISTENT needs two quoted statements", "pending",
         "presence part (C4 re-check MINOR-C): no INCONSISTENT check (grep finds only the prepare ENUM); probe: "
         "INCONSISTENT with no status_basis entry passes the production verifier (BATCH-PASS). The adequacy part is "
         "the SPLITS entry (audit criterion)", None),
    ],
}

# ==================================================================================================== group C
# C4 clause audit, group C (addendum lines 514-572: OBJ · primary_layer … OBJ · (unread required file)).
# Skipped (status doc / PENDING): OBJ · stage2_dispositions[*] (PENDING); OBJ · stage2_dispositions[*].method (PENDING);
# OBJ · census_reading_disagreements[*].stage1_terms (doc).
# Paste after FULL in tests/test_p3b_s5_r7_annex_reachability.py (helpers of that module in scope).
# File:line evidence refers to scripts/ (p3b_s5_verify.py = V, p3b_s5_r7_universe.py = U, p3b_s5_r7_evidence.py = E,
# p3b_s5_r7_reconstruction.py = C, p3b_s5_r6.py = r6) at the C3 head 88042d202.


def _c_gu(o):
    """The first GENUINELY-UNDEFINED-AFTER-CENSUS dimension of o (None if none)."""
    return next((d for d, a in o["absences"].items() if a.get("resolution") == "GENUINELY-UNDEFINED-AFTER-CENSUS"), None)


def _c_fd(o):
    """The first FOUND dimension of o."""
    return next(d for d, a in o["absences"].items() if a.get("resolution") == "FOUND")


def _c_estab(o):
    """(kind, basis) of o's first ESTABLISHED birth."""
    k, v = next((k, v) for k, v in o["births"].items() if str(v).startswith("ESTABLISHED-"))
    return k, U.r5.birth_basis(v)


def _c_mtime(o):
    return U.r5.birth_basis(next(v for v in o["births"].values() if str(v).startswith("BIRTH-UNRESOLVED-MTIME-ONLY")))


def _c_recs(st, o):
    """The file-reading records of o's first reading run (the fixture's records, written as the run's file)."""
    L = st["plan"]["labels"][o["working_label"]]
    return st["records"][next(r for r, d in sorted(L["runs"].items()) if d["role"] in ("UNIT", "SINGLE"))]


def _c_add_defines(st, o):
    import r7_full_fixture as FX
    r = _c_recs(st, o)[0]
    r["facts"].append({"fact_id": "FX-C4", "kind": "ABSENCE", "quote": FX.marker(r["source_id"]),
                       "dimension": _c_gu(o), "finding": "DEFINES"})


def _c_track(st, o, s_b):
    """Track A for o's first timeline point (its earliest evidence), Track B for s_b (≠ the first point)."""
    tr = st["ctx"]["slices"][o["working_label"]].setdefault("source_tracks", {})
    tr[o["timeline"][0]["source_id"]] = {"track_tag": "TRACK-A-PHASE-MEASURE", "d23_track": "A"}
    tr[s_b] = {"track_tag": "TRACK-B-GAP-DISCOVERY", "d23_track": "B"}


def _c_second(o):
    """A timeline source of o that is not its first point."""
    return o["timeline"][1]["source_id"]


def _c_edge_b(o, st):
    s = _c_second(o)
    o["dependency_edges"][0]["source_id"] = s
    _c_track(st, o, s)


def _c_sb_b(o, st):
    s = _c_second(o)
    next(iter(o["status_basis"].values()))["sources"] = [s]
    _c_track(st, o, s)


def _c_contested_b(o, st):
    import r7_full_fixture as FX
    s = _c_second(o)
    o.update(semantic_status="CONTESTED", semantic_status_rule="ROW-1")
    o["semantic_evidence"]["d4"] = [{"source_id": s, "quote": FX.marker(s)}]
    _c_track(st, o, s)


def _c_census_on_found(o, st):
    import r7_full_fixture as FX
    s = _found(o)["supplied_by"]["source_id"]
    o["census_reading_disagreements"].append({"dimension": _c_fd(o), "source_id": s, "anchor": "§1",
                                              "quote": FX.marker(s), "stage1_terms": []})


def _c_no_found_disposition(o, st):
    dim, s = _c_fd(o), _found(o)["supplied_by"]["source_id"]
    for d in o["stage2_dispositions"]:
        if d.get("source_id") == s and d["by_dimension"].get(dim) == "FOUND":
            d["by_dimension"][dim] = "FALSE-HIT"


def _c_partial_s1(w, named=True):
    """Unit world: S1 read in part, with a CONTRACT-DEVIATION escalation naming it (so only whole-file claims fail)."""
    w["frr"][S1]["reading_state"] = "READ-PARTIAL"
    w["obj"]["escalations"].append({"field": "type_status", "reason": "CONTRACT-DEVIATION",
                                    "detail": f"{S1} read in part" if named else "a file read in part"})


def _c_s1_no(w):
    """Unit world: S1 NO with the VERDICT-EVIDENCE-CONFLICT register record but without the OTHER escalation."""
    w["frr"][S1]["pair_evidence_checks"][0]["supports"] = "NO"
    w["reg"].append(dict(reg_from_annex(), rs_id=f"{RUN7}:{B}:1002", topics=["VERDICT-EVIDENCE-CONFLICT"],
                         statement=f"The pair {PAIR_ID} conflicts with the witnessed evidence of this file."))


RICH_GU = lambda o: RICH(o) and _c_gu(o) is not None                                   # noqa: E731
GU = lambda o: _c_gu(o) is not None                                                    # noqa: E731
ESTAB = lambda o: any(str(v).startswith("ESTABLISHED-") for v in o["births"].values())  # noqa: E731
MTIME = lambda o: any(str(v).startswith("BIRTH-UNRESOLVED-MTIME-ONLY") for v in o["births"].values())  # noqa: E731
LEDGER = lambda o: any(d.get("hit_kind") == "ledger" for d in o["stage2_dispositions"])  # noqa: E731
TL2 = lambda o: RICH(o) and len(o["timeline"]) > 1                                     # noqa: E731
CHK = r"\(row 31a\)"

CLAUSES_C = {
    "OBJ · primary_layer": [
        ("{FOUNDATIONAL, DERIVED, OPERATIONAL, META-THEORETICAL, LAYER-UNRESOLVED}", "enforced",
         "p3b_s5_verify.py:674-676 (G-05 primary_layer ∉ ENUMS)", "row"),
    ],
    "OBJ · secondary_roles": [
        ("{FOUNDATIONAL, DERIVED, OPERATIONAL, META-THEORETICAL}", "enforced",
         "p3b_s5_verify.py:679-681 (G-05 secondary_role)", "row"),
    ],
    "OBJ · escalations[*]": [
        ("closed: {field, reason, detail, hub_record?}", "enforced",
         "p3b_s5_verify.py:656-657 (SCHEMA escalation keys)", "row"),
        ("hub: one LOAD entry per hit-bearing absence dimension", "enforced",
         "p3b_s5_verify.py:922-926 (HUB without a LOAD escalation; existence per dimension, a second LOAD is not "
         "failed); LOAD on a non-hub label p3b_s5_verify.py:666-668",
         ("xref", [("test_p3b_s5_verify", "test_hub_missing_load"),
                   ("test_p3b_s5_verify", "test_non_hub_load_escalation")])),
        ("A null field needs a SCHEMA-LIMITATION escalation", "enforced",
         "p3b_s5_verify.py:670-673 (status fields), 701-706 (timeline fields, rule (b))",
         ("full", _o()(lambda o, st: o.update(type_status=None)),
          r"G-05 .*type_status=None \(null without a SCHEMA-LIMITATION escalation")),
        ("and a SCHEMA-LIMITATION register record", "enforced",
         "p3b_s5_verify.py:663-665 (G-09 SCHEMA-LIMITATION escalation without a register record)",
         ("full", _o()(lambda o, st: o["escalations"].append(
             {"field": "type_status", "reason": "SCHEMA-LIMITATION", "detail": "d"})),
          r"G-09 .*SCHEMA-LIMITATION escalation without a SCHEMA-LIMITATION register record")),
    ],
    "OBJ · escalations[*].field": [
        ("hub LOAD: `absences.<dimension>`", "enforced",
         "p3b_s5_verify.py:922-924 (the LOAD is looked up under esc_by_field['absences.<dim>']; a LOAD under another "
         "field is not found → HUB without a LOAD escalation); exact probe C4 renames the LOAD field",
         ("xref", [("test_p3b_s5_verify", "test_C4_hub_load_under_another_field_is_no_load")])),
        ("If it carries an S-id: exactly `timeline[S####].<order or date_applies_to_file or change_vs_previous>` with "
         "the S-id among this object's timeline source_ids", "enforced",
         "p3b_s5_r7_universe.py:765-768 (META SELF_REF rule, SELF_REF at :44)", "row"),
        ("META", "descriptive", "registry typing (§3.3 row escalations[*].field META); states no agent obligation "
         "beyond the self-reference rule", None),
        ("never a source reference; otherwise R7-U (T103, T104)", "enforced",
         "p3b_s5_r7_universe.py:765-768 (a value with an S-id that is not an own timeline location → R7-U)",
         ("unit", add_esc(field=f"see {S2}", reason="OTHER", detail="d"), r"is not an own-object location")),
    ],
    "OBJ · escalations[*].reason": [
        ("{LOAD, SCHEMA-LIMITATION, TIMESTAMP-ANOMALY, G-08, CENSUS-READING-DISAGREEMENT, CONTRACT-DEVIATION, OTHER}",
         "enforced", "p3b_s5_verify.py:658-659 (G-05 escalation reason)", "row"),
    ],
    "OBJ · escalations[*].detail": [
        ("text", "pending", "no type check: p3b_s5_verify.py:658 checks key presence only; probe C4-NEG detail=5 "
         "(integer) on an OTHER escalation passes the production verifier", None),
        ("META", "descriptive", "registry typing (§3.3 row escalations[*].detail META)", None),
        ("A CONTRACT-DEVIATION detail names the unread file's S-id", "enforced",
         "p3b_s5_r7_evidence.py:346-350 (non-WHOLE-FILE file without a CONTRACT-DEVIATION escalation NAMING it)",
         ("unit", lambda w: (w["frr"][S3].update(reading_state="READ-PARTIAL"), w["obj"]["escalations"].append(
             {"field": "type_status", "reason": "CONTRACT-DEVIATION", "detail": "an unread file"})),
          r"is READ-PARTIAL without a CONTRACT-DEVIATION escalation naming it")),
        ("and the reason", "audit", "no code: whether the detail states the reason is judgement; probe C4-NEG a "
         "CONTRACT-DEVIATION detail naming the file with no reason passes", None),
        ("On S1 NO: reason OTHER, detail `VERDICT-EVIDENCE-CONFLICT: <pair_id>`", "enforced",
         "p3b_s5_r6.py:270-288 (S1 NO without an escalation reason OTHER, detail 'VERDICT-EVIDENCE-CONFLICT: <pid>')",
         ("unit", _c_s1_no, r"NO without an escalation \(reason OTHER")),
    ],
    "OBJ · escalations[*].hub_record": [
        ("the slice `hub_record`, as an object or as its JSON string", "enforced",
         "p3b_s5_verify.py:1294-1302 (hub_rec_eq: an object compared by equality, a string by json.loads equality, "
         "every other JSON type false); exact probe C4: JSON string accepted, a list fails",
         ("xref", [("test_p3b_s5_verify", "test_C4_hub_record_as_its_json_string_passes_another_type_fails")])),
        ("equals the slice line", "enforced", "p3b_s5_verify.py:925-926 (HUB LOAD escalation does not carry the "
         "slice's hub_record)", "row"),
    ],
    "OBJ · births": [
        ("keys {lexical, conceptual, formal, operational, governance}", "enforced",
         "p3b_s5_verify.py:713-714 (SCHEMA births keys)", "row"),
    ],
    "OBJ · births.<kind>": [
        ("{`ESTABLISHED-<KIND>-BIRTH[S####]`, `MOVED[S####, quote]`, `UNORDERED-BLOCK[BULK-nn]`, "
         "`BIRTH-UNRESOLVED-MTIME-ONLY[S####]`, `ESCALATED[TIMESTAMP-ANOMALY: reason]`, `ESCALATED[G-08: sole basis S#### "
         "is SECONDARY-SYNTHESIS, PROVENANCE-UNRESOLVED or UNKNOWN]`, `NOT-EVIDENCED-IN-CAPTURE`}", "enforced",
         "p3b_s5_verify.py:715-718, birth_ok :152-156 (G-05 births.<kind> outside the value forms)", "row"),
        ("**birth basis** = the first bracketed S-id of an ESTABLISHED, MOVED or BIRTH-UNRESOLVED-MTIME-ONLY value",
         "descriptive", "definition (r5.birth_basis)", None),
        ("A BIRTH claim exists only for the birth basis", "enforced",
         "p3b_s5_r7_universe.py:782-786 (claims(): one BIRTH claim per basis, r5.birth_basis)",
         ("xref", [("test_p3b_s5_r7_universe", "test_every_basis_form_still_creates_its_claim"),
                   ("test_p3b_s5_r7_universe", "test_moved_quote_and_escalated_reason_create_no_birth_claim")])),
        ("(whole-file unless BIRTH-UNRESOLVED-*)", "enforced",
         "p3b_s5_r7_universe.py:786 (whole = not BIRTH-UNRESOLVED-); p3b_s5_r7_evidence.py:345-346 (whole-file claim "
         "on a non-WHOLE-FILE source)",
         ("unit", _c_partial_s1, r"birth:lexical:\S+ requires whole-file evidence")),
        ("S2 applies to the birth basis", "enforced",
         "p3b_s5_r7_reconstruction.py:302-305 → p3b_s5_r5.py:473-477 (S2 over birth_sids/birth_cited :460-470)",
         ("full", _o(ESTAB)(lambda o, st: o["births"].update(lexical="ESTABLISHED-LEXICAL-BIRTH[S0000]")),
          r"S2: births\.lexical cites")),
        ("and to the S-id named by an `ESCALATED[G-08: …]` value: it must be a row source of the label", "enforced",
         "p3b_s5_r5.py:473-477 (birth_cited includes the ESCALATED[G-08] S-id at R7)",
         ("xref", [("test_p3b_s5_r7_reconstruction", "test_r7_s2_uses_birth_cited")])),
        ("ESTABLISHED needs a CONFIRMED timeline point", "enforced",
         "p3b_s5_verify.py:722-723 (G-04 ESTABLISHED birth without a CONFIRMED timeline point)",
         ("full", _o(ESTAB)(lambda o, st: next(p for p in o["timeline"] if p["source_id"] == _c_estab(o)[1]).update(
             date_applies_to_file="NOT-ASSESSED")),
          r"G-04 .*ESTABLISHED birth \w+ on \S+ without a CONFIRMED timeline point")),
        ("the basis is PRIMARY per the slice `source_meta` (G-08)", "enforced",
         "p3b_s5_verify.py:720-721 (G-08 births.<kind> rests on a non-PRIMARY source)",
         ("full", _o(ESTAB)(lambda o, st: st["ctx"]["slices"][o["working_label"]]["source_meta"][_c_estab(o)[1]].update(
             provenance="SECONDARY-SYNTHESIS")), r"G-08 .*births\.\w+ rests on")),
        ("BIRTH-UNRESOLVED-MTIME-ONLY uses the slice `source_meta` values", "enforced",
         "p3b_s5_verify.py:724-728 (G-04 BIRTH-UNRESOLVED-MTIME-ONLY without MTIME basis / NOT-CONFIRMED / no BULK)",
         ("full", _o(MTIME)(lambda o, st: st["ctx"]["slices"][o["working_label"]]["source_meta"][_c_mtime(o)].update(
             best_historical_date_basis="EXPLICIT")), r"G-04 .*BIRTH-UNRESOLVED-MTIME-ONLY\[\S+ without MTIME basis")),
        ("Other S-ids in the value (a MOVED quote, a TIMESTAMP-ANOMALY reason) create no claim", "enforced",
         "p3b_s5_r7_universe.py:782-786 (only r5.birth_basis creates a claim)",
         ("xref", [("test_p3b_s5_r7_universe", "test_moved_quote_and_escalated_reason_create_no_birth_claim")])),
        ("and stay subject to AUDIT, G-01, QUARANTINE, S3 ranges and this row's typing", "enforced",
         "p3b_s5_verify.py:1143-1153 (G-01 over every S-id of the record); S3/QUARANTINE p3b_s5_r7_reconstruction.py:"
         "231-255; typing p3b_s5_r7_universe.py:725-746",
         ("full", _o(ESTAB)(lambda o, st: o["births"].update(
             {_c_estab(o)[0]: f'MOVED[{_c_estab(o)[1]}, "renamed from S0000"]'})), r"G-01 S-ids not in 02-FILES")),
    ],
    "OBJ · absences.<dim>": [
        ("closed: {resolution, negative_label, population_basis, supplied_by, reason, relative_timing?}", "enforced",
         "p3b_s5_verify.py:903-904 (SCHEMA absences.<dim> keys)", "row"),
    ],
    "OBJ · absences.<dim>.resolution": [
        ("{FOUND, GENUINELY-UNDEFINED-AFTER-CENSUS, FIREWALL-BLOCKED, ESCALATED}", "enforced",
         "p3b_s5_verify.py:906-907 (G-05 absences.<dim>.resolution)", "row"),
        ("the value is `GENUINELY-UNDEFINED-AFTER-CENSUS`", "enforced",
         "p3b_s5_verify.py:906-907 (the bare prefix GENUINELY-UNDEFINED is outside the enum)",
         ("full", _o(GU)(lambda o, st: o["absences"][_c_gu(o)].update(resolution="GENUINELY-UNDEFINED")),
          r"G-05 .*resolution='GENUINELY-UNDEFINED'")),
        ("the registry's `GENUINELY-UNDEFINED` names the prefix class", "descriptive",
         "definition of the registry discriminator", None),
        ("Hub hit-bearing dimension → ESCALATED", "enforced",
         "p3b_s5_verify.py:917-921 (HUB hit-bearing dimension resolves ≠ ESCALATED)",
         ("xref", [("test_p3b_s5_verify", "test_found_on_hub_dimension")])),
    ],
    "OBJ · (GENUINELY-UNDEFINED census)": [
        ("(1) every file of the label's reading runs is WHOLE-FILE, except a conforming FALSE-HIT decided file",
         "enforced", "p3b_s5_r7_evidence.py:391-397 (census_violations: incomplete census)",
         ("full", _o(GU)(lambda o, st: _c_recs(st, o)[0].update(reading_state="READ-PARTIAL")),
          r"GENUINELY-UNDEFINED with an incomplete census")),
        ("(2) no witnessed ABSENCE fact with `finding` DEFINES exists for the dimension", "enforced",
         "p3b_s5_r7_evidence.py:398-401 (census_violations: a witnessed fact DEFINES it)",
         ("full", _o(GU)(lambda o, st: _c_add_defines(st, o)),
          r"GENUINELY-UNDEFINED although a witnessed fact DEFINES it")),
        ("(3) every stage-2 value of the dimension is FALSE-HIT or UNSUPPLIED-DIMENSION, with dispositions present",
         "enforced", "p3b_s5_verify.py:948-951 (G-04 not FALSE-HIT/UNSUPPLIED; no stage-2 dispositions)", "row"),
    ],
    "OBJ · absences.<dim>.negative_label": [
        ("{NEGATIVE-CENSUS, NEGATIVE-BOUNDED}", "enforced",
         "p3b_s5_verify.py:913-914 (equality with the slice DIMENSION record implies the slice's closed value)",
         ("full", _o()(lambda o, st: _found(o).update(negative_label=OUT)), r"G-04 .*negative_label ≠")),
        ("copy the slice DIMENSION search-record value", "enforced",
         "p3b_s5_verify.py:913-914 (G-04 negative_label ≠ the stage-1 search record)", "row"),
        ("NEGATIVE-CENSUS only when there is no hit at all", "descriptive",
         "property of the copied slice value (set by the tool, not the agent); the copy is enforced above", None),
    ],
    "OBJ · absences.<dim>.population_basis": [
        ("`DISCOVERY-POPULATION (HS-3d32dd44d162)`", "enforced",
         "p3b_s5_verify.py:910-911 (G-09 population_basis ≠ c.POPULATION_BASIS)", "row"),
    ],
    "OBJ · absences.<dim>.supplied_by": [
        ("null unless `resolution` = FOUND", "pending",
         "no null check for a non-FOUND resolution (p3b_s5_verify.py:928-942 reads supplied_by only under FOUND); "
         "an S-id-bearing value is caught only indirectly by default-deny typing (p3b_s5_r7_universe.py:725-746, no "
         "registry row for supplied_by under a non-FOUND resolution); probe C4-NEG supplied_by={anchor, quote} without "
         "an S-id on a GENUINELY-UNDEFINED dimension passes the production verifier", None),
        ("then closed {source_id, anchor, quote}", "enforced",
         "p3b_s5_r7_universe.py:600-603 (_closed supplied_by, row 7a)", "row"),
        ("FOUND needs: a FOUND stage-2 hit disposition for that source", "enforced",
         "p3b_s5_verify.py:938-939 (G-04 FOUND without a FOUND hit disposition)",
         ("full", _o()(_c_no_found_disposition), r"G-04 .*FOUND \S+ from \S+ without a FOUND hit disposition")),
        ("a whole-file reader read of it at step 1 or 7", "enforced",
         "p3b_s5_verify.py:940-941 (G-04 FOUND source has no whole-file reader read)",
         ("xref", [("test_p3b_s5_verify", "test_found_without_whole_file_read")])),
        ("and a PRIMARY source per the slice `source_meta` (G-08)", "enforced",
         "p3b_s5_verify.py:936-937 (G-08 FOUND rests on a non-PRIMARY source)",
         ("full", _o()(lambda o, st: st["ctx"]["slices"][o["working_label"]]["source_meta"][
             _found(o)["supplied_by"]["source_id"]].update(provenance="SECONDARY-SYNTHESIS")),
          r"G-08 .*FOUND \S+ rests on")),
        ("EVIDENTIARY ABSENCE", "enforced",
         "p3b_s5_r7_universe.py:795-798 (ABSENCE claim, finding DEFINES); p3b_s5_r7_evidence.py:246-278",
         ("unit", at(("frr", S1, "facts", 2, "finding"))("MENTIONS"), r"claim absence:dim-a .*FIELD-MISMATCH")),
        (", whole", "enforced", "p3b_s5_r7_universe.py:798 (whole True); p3b_s5_r7_evidence.py:345-346",
         ("unit", _c_partial_s1, r"absence:dim-a requires whole-file evidence")),
    ],
    "OBJ · absences.<dim>.supplied_by.anchor": [
        ("free non-empty", "enforced", "p3b_s5_verify.py:932-933 (G-04 FOUND without supplied_by source/anchor/quote: "
         "truthiness)", "row"),
        ("string", "pending", "no type check: p3b_s5_verify.py:932 tests truthiness only; probe C4-NEG anchor=5 "
         "(integer) passes the production verifier", None),
        ("naming a heading or §-anchor", "audit", "no code: whether the text names a heading is judgement; probe "
         "C4-NEG anchor='zzz' passes", None),
        ("line numbers are never anchors (rev3)", "pending", "no code (grep: no line-number pattern in the verifier "
         "path); probe C4-NEG anchor='line 12' passes", None),
        ("Checked for presence only.", "descriptive", "self-disclosure of the check", None),
        ("Registry META (§3.3, v2.9 row)", "descriptive", "registry typing", None),
    ],
    "OBJ · absences.<dim>.supplied_by.quote": [
        ("verbatim", "descriptive", "restated by this row's anchoring clause", None),
        ("QUOTE of `supplied_by.source_id`; anchored", "enforced",
         "p3b_s5_r7_evidence.py:288-338 (quote_locations / quote_violations)", "row"),
    ],
    "OBJ · absences.<dim>.reason": [
        ("justification", "audit", "no code: the quality of the justification is judgement; probe C4-NEG reason='x' "
         "passes", None),
        ("text", "pending", "no type check (p3b_s5_verify.py:903 checks the key only); probe C4-NEG reason=5 passes "
         "the production verifier", None),
        ("META; no claim, no anchor", "descriptive", "registry typing (META) and a statement of verifier behaviour "
         "(claims() enumerates no reason; quote_locations has no reason); no agent obligation", None),
    ],
    "OBJ · absences.<dim>.relative_timing": [
        ("{LATER-THAN-FIRST-APPEARANCE}", "pending", "no enum check: the value is read only under the Track-B "
         "condition (p3b_s5_verify.py:944-947); probe C4-NEG relative_timing='X-OUTSIDE-THE-ANNEX-DOMAIN' on a FOUND "
         "absence passes the production verifier", None),
        ("when the object's earliest evidence is Track A, a FOUND resting solely on a Track-B source needs this value",
         "enforced", "p3b_s5_verify.py:944-947 (D-23 FOUND on Track-B without relative_timing)", "row"),
    ],
    "OBJ · (Track-B rules, rev3 §14.5)": [
        ("no birth", "enforced", "p3b_s5_verify.py:953-958 (D-23 births on Track-B)", "row"),
        ("FOUND (without `relative_timing`)", "enforced", "p3b_s5_verify.py:944-947",
         ("xref", [("test_p3b_s5_verify", "test_d23_found_track_b_needs_relative_timing")])),
        ("dependency edge", "enforced", "p3b_s5_verify.py:959-961 (D-23 dependency edge rests solely on Track-B)",
         ("full", _o(TL2)(_c_edge_b), r"D-23 .*dependency edge to .* rests solely on Track-B")),
        ("`status_basis` entry", "enforced", "p3b_s5_verify.py:962-965 (D-23 status_basis rests solely on Track-B)",
         ("full", _o(TL2)(_c_sb_b), r"D-23 .*status_basis\.\S+ rests solely on Track-B sources")),
        ("CONTESTED status", "enforced", "p3b_s5_verify.py:966-969 (D-23 CONTESTED rests solely on Track-B)",
         ("full", _o(TL2)(_c_contested_b), r"D-23 .*CONTESTED rests solely on Track-B sources")),
    ],
    "OBJ · stage2_dispositions": [
        ("a list", "enforced", "p3b_s5_verify.py:626-629 (SCHEMA shape of the prepare SCHEMA '[…]' → list)",
         ("full", _o()(lambda o, st: o.update(stage2_dispositions="x")), r"SCHEMA .*stage2_dispositions is not a list")),
        ("hub: empty", "enforced", "p3b_s5_verify.py:826-827 (HUB stage2_dispositions on a hub label)",
         ("xref", [("test_p3b_s5_verify", "test_hub_with_stage2_dispositions")])),
        ("one entry per distinct stage-1 hit key", "enforced",
         "p3b_s5_verify.py:887-889 (G-04 dispositions cover … missing / extra / repeated)",
         ("xref", [("test_p3b_s5_verify", "test_disposition_coverage")])),
        ("Decided binary files: at least one disposition if the file is a stage-2 hit file", "enforced",
         "p3b_s5_r7_evidence.py:373-374 (binary decision not honoured: no disposition)",
         ("xref", [("test_p3b_s5_r7_evidence", "test_stage2_decided_file_still_needs_a_disposition")])),
    ],
    "OBJ · stage2_dispositions[*].source_id": [
        ("`S####`", "enforced", "p3b_s5_verify.py:834-835, 887-889 (the key must equal a slice LABEL-HITS key)", "row"),
    ],
    "OBJ · stage2_dispositions[*].hit_kind": [
        ("{raw, ledger}", "enforced", "p3b_s5_verify.py:834-835, 887-889 (G-04 coverage keyed on hit_kind)", "row"),
    ],
    "OBJ · stage2_dispositions[*].hit_key": [
        ("raw → the integer character offset", "enforced", "p3b_s5_verify.py:837-838 (SCHEMA raw hit_key not int)",
         "row"),
        ("ledger → the anchor value unchanged", "enforced", "p3b_s5_verify.py:834-835, 887-889 (G-04 coverage on the "
         "exact JSON key)",
         ("full", _o(LEDGER)(lambda o, st: _first_s2(o, "ledger").update(
             hit_key=str(_first_s2(o, "ledger")["hit_key"]) + " (edited)")), r"G-04 .*dispositions cover")),
        ("each (source_id, hit_kind, hit_key, term_index) matches exactly one slice LABEL-HITS pair", "enforced",
         "p3b_s5_verify.py:887-889 (G-04 missing / extra / repeated)",
         ("full", _o()(lambda o, st: _first_s2(o, "raw").update(hit_key=_first_s2(o, "raw")["hit_key"] + 10 ** 9)),
          r"G-04 .*dispositions cover")),
        ("A ledger `hit_key` byte-equal to a stage-1 ledger key of the same source in the label's own slice is exempt "
         "from typing; any other `hit_key` that carries an S-id is an untyped location → R7-U", "enforced",
         "p3b_s5_r7_universe.py:725-737 (typing_violations with stage1_ledger_keys)",
         ("xref", [("test_p3b_s5_r7_universe", "test_non_copied_anchor_with_sid_stays_r7u"),
                   ("test_p3b_s5_r7_universe", "test_anchor_of_another_label_stays_r7u")])),
    ],
    "OBJ · stage2_dispositions[*].term_index": [
        ("copied from the slice LABEL-HITS entry", "enforced", "p3b_s5_verify.py:834-835, 887-889 (G-04 coverage keyed "
         "on term_index)",
         ("full", _o()(lambda o, st: _first_s2(o).update(term_index=_first_s2(o)["term_index"] + 1000)),
          r"G-04 .*dispositions cover")),
    ],
    "OBJ · stage2_dispositions[*].by_dimension.<dimension>": [
        ("{FOUND, FALSE-HIT, UNSUPPLIED-DIMENSION, ESCALATED}", "enforced", "p3b_s5_verify.py:844-846 (G-05 "
         "disposition)", "row"),
        ("BINARY-DECIDED: all FALSE-HIT", "pending",
         "checked only for a file decided in the bound binary decisions (p3b_s5_r7_evidence.py:374-379); "
         "p3b_s5_verify.py:851-853 admits the method at R7 without a value check; probe C4-NEG method BINARY-DECIDED on "
         "a disposition carrying FOUND (undecided, read file) passes the production verifier", None),
        ("NOT-CONSUMED-ESCALATED: all ESCALATED", "enforced",
         "p3b_s5_verify.py:854-859 (G-05 NOT-CONSUMED-ESCALATED needs every dimension ESCALATED); decided files also "
         "p3b_s5_r7_evidence.py:374-379",
         ("full", _o()(lambda o, st: _first_s2(o).update(method="NOT-CONSUMED-ESCALATED")),
          r"G-05 .*NOT-CONSUMED-ESCALATED \S+ needs every dimension ESCALATED")),
    ],
    "OBJ · stage2_dispositions[*].reason": [
        ("justification", "audit", "no code: quality of the justification is judgement; probe C4-NEG reason='x' passes",
         None),
        ("text", "pending", "no type check (p3b_s5_verify.py:832-833 checks the key only); probe C4-NEG reason=5 passes "
         "the production verifier", None),
        ("META", "descriptive", "registry typing (§3.3 row stage2_dispositions[*].reason META)", None),
    ],
    "OBJ · (stage-2 hit file read)": [
        ("a stage-2 hit file must be read (at least one page at step 1 or 7), unless it is a conforming decided file "
         "(G-04)", "enforced", "p3b_s5_verify.py:988-993 (G-04 stage-2 hit files neither read whole nor scanned; "
         "conforming decided binaries excepted)", "row"),
    ],
    "OBJ · census_reading_disagreements[*]": [
        ("closed: {dimension, source_id, anchor, quote, stage1_terms}", "enforced",
         "p3b_s5_r7_universe.py:596-597 (_closed census entry, row 7a)",
         ("unit", at(("obj", "census_reading_disagreements", 0, "page"))(1),
          r"census_reading_disagreements\[0\]: 1 unknown key")),
        ("EVIDENTIARY CENSUS", "enforced", "p3b_s5_r7_universe.py:815-818 (CENSUS claim with field dimension); "
         "p3b_s5_r7_evidence.py:246-278",
         ("unit", at(("frr", S1, "facts", 4, "dimension"))("dim-b"), r"claim census:dim-a:\S+ .*FIELD-MISMATCH")),
        (", whole", "enforced", "p3b_s5_r7_universe.py:818 (whole True); p3b_s5_r7_evidence.py:345-346",
         ("unit", _c_partial_s1, r"census:dim-a:\S+ requires whole-file evidence")),
        ("the dimension resolves ESCALATED, never FOUND", "enforced",
         "p3b_s5_verify.py:915-916 (G-04 census–reading disagreement on <dim> but resolution …)",
         ("full", _o()(_c_census_on_found), r"G-04 .*census–reading disagreement on \S+ but resolution FOUND")),
    ],
    "OBJ · census_reading_disagreements[*].anchor": [
        ("free non-empty string", "enforced", "p3b_s5_r7_universe.py:598-599 (C3, row 13b)", "row"),
        ("naming a heading or §-anchor", "audit", "no code: judgement; probe C4-NEG anchor='zzz' passes", None),
        ("never a line number", "pending", "no code (grep: no line-number pattern); probe C4-NEG anchor='line 12' "
         "passes", None),
        ("not checked beyond presence", "descriptive", "self-disclosure of the check", None),
        ("Registry META (§3.3, v2.9 row)", "descriptive", "registry typing", None),
    ],
    "OBJ · census_reading_disagreements[*].quote": [
        ("verbatim", "descriptive", "restated by this row's anchoring clause", None),
        ("QUOTE of the entry's `source_id`; anchored", "enforced", "p3b_s5_r7_evidence.py:288-338", "row"),
    ],
    "OBJ · dependency_edges[*]": [
        ("closed: {target_label, kind, source_id, quote}", "enforced", "p3b_s5_r7_universe.py:588-589 (_closed edge, "
         "row 7a)", ("unit", at(("obj", "dependency_edges", 0, "page"))(1), r"dependency_edges\[0\]: 1 unknown key")),
        ("only with a source row that states the dependency", "audit",
         "no code decides whether the row STATES the dependency (judgement); the verifier checks an agent-written "
         "DEPENDENCY fact (claim) and R1 grounding only; probe C4-NEG: the unit positive control's edge quote states no "
         "dependency and passes", None),
        ("EVIDENTIARY DEPENDENCY", "enforced", "p3b_s5_r7_universe.py:806-809 (DEPENDENCY claim); "
         "p3b_s5_r7_evidence.py:246-278",
         ("unit", lambda w: w["frr"][S1]["facts"].pop(3), r"claim edge:\S+ .*NO-FACT-OF-KIND")),
        (", not whole", "descriptive", "statement of the claim's whole flag (p3b_s5_r7_universe.py:809 whole False); "
         "no agent obligation", None),
        ("Agents write no `edge_class`", "enforced", "p3b_s5_r7_universe.py:588-589 (an edge_class key is an unknown "
         "key)", "row"),
        ("the verifier derives it from the edge's own quote and source (R2 needs a quote; R1 needs a plan row source)",
         "enforced", "p3b_s5_r7_reconstruction.py:282-299 (derived_edge_class; R1 not grounded in a row source)",
         ("xref", [("test_p3b_s5_r7_reconstruction", "test_r1_must_be_grounded_in_a_row_source")])),
    ],
    "OBJ · dependency_edges[*].kind": [
        ("{DEFINITIONAL, DERIVATIONAL, USAGE, EXPLANATORY, VALIDATION, GOVERNANCE}", "enforced",
         "p3b_s5_verify.py:682-684 (G-05 edge)", "row"),
    ],
    "OBJ · dependency_edges[*].quote": [
        ("verbatim", "descriptive", "restated by this row's anchoring clause", None),
        ("QUOTE of the edge's `source_id`; anchored", "enforced", "p3b_s5_r7_evidence.py:288-338", "row"),
    ],
    "OBJ · status_basis": [
        ("{<status field>: entry}", "pending", "no check that a key is a status field (p3b_s5_r7_universe.py:604-618 "
         "iterates any key); probe C4-NEG status_basis.no_such_field with a valid entry passes", None),
        ("no entry is required", "descriptive", "permission, no predicate", None),
        ("Each entry present has a non-empty `anti_projection`", "enforced",
         "p3b_s5_verify.py:732-734 (G-08 status_basis without an anti_projection answer)", "row"),
    ],
    "OBJ · status_basis.<field>": [
        ("closed: {sources, rule_or_reasoning, epistemic_class, what_says_this, what_would_make_this_wrong, "
         "anti_projection}", "enforced", "p3b_s5_r7_universe.py:609 (_closed status_basis, row 7a)", "row"),
    ],
    "OBJ · status_basis.<field>.sources": [
        ("`S####`", "pending", "no element format check: the META rule (p3b_s5_r7_universe.py:759-764) tests only the "
         "S-ids it finds; probe C4-NEG sources=['x'] passes", None),
        ("META.", "descriptive", "registry typing", None),
        ("Every S-id is the source of a claim of this object", "enforced",
         "p3b_s5_r7_universe.py:759-764 (META '⊆ verified cited sources')", "row"),
    ],
    "OBJ · status_basis.<field>.rule_or_reasoning, .what_says_this, .what_would_make_this_wrong": [
        ("strings", "descriptive", "restated by the rule clause of the same row", None),
        ("any other JSON type fails, with or without an S-id", "enforced", "p3b_s5_r7_universe.py:610-612 (row 30a)",
         "row"),
        ("META", "descriptive", "registry typing (status_basis.<field>.<text> META)", None),
    ],
    "OBJ · status_basis.<field>.epistemic_class": [
        ("{SOURCE, INFERENCE, VERIFIED}", "enforced", "p3b_s5_r7_universe.py:613-618 (row 31a)",
         ("unit", at(("obj", "status_basis", "type_status", "epistemic_class"))("RESEARCH-OBSERVATION"),
          r"status_basis\.type_status\.epistemic_class .*" + CHK)),
        ("SOURCE or INFERENCE", "descriptive", "the permitted default; the restriction is stated by the next clauses",
         None),
        ("VERIFIED only on entries for the slice-copied mechanical fields `tier`, `pair_breakdown`, `hub` and a "
         "ROW-0/3/4 `semantic_status`", "enforced", "p3b_s5_r7_universe.py:613-618 (row 31a)", "row"),
        ("Everything else fails", "enforced", "p3b_s5_r7_universe.py:614-618 (VERIFIED on semantic_status under ROW-1 "
         "fails)",
         ("unit", lambda w: (w["obj"].update(semantic_status_rule="ROW-1"), w["obj"]["status_basis"].update(
             semantic_status=dict(w["obj"]["status_basis"]["type_status"], epistemic_class="VERIFIED"))),
          r"status_basis\.semantic_status\.epistemic_class .*" + CHK)),
    ],
    "OBJ · status_basis.<field>.anti_projection": [
        ("non-empty", "enforced", "p3b_s5_verify.py:733-734 (G-08: an empty string is falsy)",
         ("full", _o()(lambda o, st: next(iter(o["status_basis"].values())).update(anti_projection="")),
          r"G-08 .*without an anti_projection")),
        ("string", "pending", "no type check: p3b_s5_verify.py:733 tests truthiness only; probe C4-NEG "
         "anti_projection=5 passes the production verifier", None),
        ("answering the rev3 §14.4 question", "audit", "no code: whether the text answers the question is judgement; "
         "probe C4-NEG anti_projection='x' passes", None),
        ("G-08: present", "enforced", "p3b_s5_verify.py:733-734", "row"),
    ],
    "OBJ · (verified cited sources)": [
        ("the sources of the verifier-enumerated claims of this object", "enforced",
         "p3b_s5_r7_universe.py:759-764, claims() :773-820", "row"),
    ],
    "OBJ · track_composition": [
        ("keys ⊆ {TRACK-A-PHASE-MEASURE, TRACK-A-VERIFICATION-CLUSTER-UNCONFIRMED, TRACK-B-GAP-DISCOVERY, "
         "UNCLASSIFIED}", "enforced", "p3b_s5_r7_universe.py:624-626 (row 31d)", "row"),
        ("values non-negative integers", "enforced", "p3b_s5_r7_universe.py:627-628 (row 31d)",
         ("unit", at(("obj", "track_composition"))({"UNCLASSIFIED": -1}),
          r"track_composition: a count is not a non-negative integer \(row 31d\)")),
        ("registry NONE", "enforced", "an S-id can occur here only as a key, which is outside the four track tags "
         "(p3b_s5_r7_universe.py:624-626, row 31d); values are integers",
         ("unit", at(("obj", "track_composition"))({S1: 1}), r"track_composition: 1 key\(s\) outside the four")),
    ],
    "OBJ · hindsight_dependency": [
        ("`S####`", "pending", "no element format check: the META rule (p3b_s5_r7_universe.py:759-764) tests only the "
         "S-ids it finds; probe C4-NEG hindsight_dependency=['x'] passes", None),
        ("META.", "descriptive", "registry typing", None),
        ("Every S-id is a verified cited source", "enforced", "p3b_s5_r7_universe.py:756-761 (META '⊆ verified cited "
         "sources')", "row"),
    ],
    "OBJ · proposed_by": [
        ("`AI-AGENT`", "enforced", "p3b_s5_verify.py:646-648 (G-05 proposed_by)", "row"),
        ("one object-level key", "descriptive", "statement of where the attribution lives (the closed top level "
         "already admits no per-field key)", None),
        ("It satisfies rev3 §16.5 and §18 for every AI-derived field of the record", "descriptive",
         "statement of contract conformance, no predicate", None),
    ],
    "OBJ · evidence_presentation": [
        ("`V1-PLUS-ROWS`", "enforced", "p3b_s5_verify.py:646-648 (G-05 evidence_presentation)", "row"),
    ],
    "OBJ · record_status": [
        ("{PROPOSED}", "enforced", "p3b_s5_verify.py:644-645 (G-11 record_status)", "row"),
        ("G-11", "descriptive", "pointer to the gate", None),
    ],
    "OBJ, REG · author_role": [
        ("exactly `AI-AGENT`", "enforced", "p3b_s5_r7_universe.py:562-570 (_common_formats, row 34; OBJ and REG)",
         "row"),
    ],
    "OBJ · analysis_date": [
        ("`YYYY-MM-DD` (full match)", "enforced", "p3b_s5_r7_universe.py:517-525, 629-630 (row 34)", "row"),
    ],
    "OBJ · checklist_examined": [
        ("§9C question numbers 1–23", "enforced", "p3b_s5_verify.py:633-635 (G-09 checklist_examined is not the full "
         "1..23: a number outside 1..23 makes the set unequal)",
         ("full", _o()(lambda o, st: (st["ctx"]["slices"][o["working_label"]].update(in_checklist=True),
                                      o.update(checklist_examined=list(range(1, 25))))),
          r"G-09 .*checklist_examined is not the full 1\.\.23")),
        ("all 23 questions", "enforced", "p3b_s5_verify.py:633-635", "row"),
    ],
    "OBJ · (layer-A pointer phrases)": [
        ("case-insensitive", "enforced", "p3b_s5_r7_reconstruction.py:40 POINTER_R7 (re.I), pointer_hit :208-211",
         ("unit", at(TP0 + ("historical_position",))("SEE THE REGISTER"), r"S3 .*pointer phrase in layer A")),
        ("whitespace-normalized", "enforced", "p3b_s5_r7_reconstruction.py:187-205 (_ws_values / pointer_text)",
         ("unit", at(TP0 + ("historical_position",))("see\n  the\tregister"), r"S3 .*pointer phrase in layer A")),
        ('"see register", "see the register", "research register", "research-register", "register record", '
         '"register id", "register entry", "rs_id", "rs-id", "rs id", "rsid", "cf register", "cf. register", '
         '"cf the register", "cf. the register"', "enforced", "p3b_s5_r7_reconstruction.py:40 POINTER_R7",
         ("unit", at(TP0 + ("historical_position",))("the rsid is 4"), r"G-12 .*pointer phrase in layer A")),
        ('"register" followed by OBSERVATION, GAP, HYPOTHESIS, STRUCTURE-CANDIDATE, SCHEMA-LIMITATION, '
         'METHODOLOGICAL-DEFICIENCY or SUGGESTION-<word>', "enforced", "p3b_s5_r7_reconstruction.py:40 POINTER_R7",
         ("unit", at(TP0 + ("historical_position",))("as in register HYPOTHESIS"), r"G-12 .*pointer phrase in layer A")),
        ("forbidden in an object record, except inside a value at one of the six anchored quote locations", "enforced",
         "p3b_s5_r7_reconstruction.py:248-249 (S3), p3b_s5_verify.py:243-248 (G-12)", "row"),
        ("G-12 and S3 use this one list", "enforced", "p3b_s5_verify.py:245 and p3b_s5_r7_reconstruction.py:248 both "
         "call C.pointer_hit (POINTER_R7)",
         ("xref", [("test_p3b_s5_r7_reconstruction", "test_S3_now_carries_the_G12_register_kind_phrases"),
                   ("test_p3b_s5_verify", "test_union_and_whitespace_normalization")])),
        ("A `quote` key anywhere else is scanned", "enforced", "p3b_s5_r7_reconstruction.py:219-228 (strip_paths blanks "
         "only the anchored paths)",
         ("xref", [("test_p3b_s5_r7_full", "test_the_phrase_under_a_non_anchored_quote_key_fails"),
                   ("test_p3b_s5_r7_reconstruction", "test_a_quote_key_at_a_non_anchored_location_fails")])),
    ],
    "OBJ · (anchored quote locations)": [
        ("`timeline[*].states.quote`; `absences.<dim>.supplied_by.quote` with resolution FOUND; "
         "`dependency_edges[*].quote`; `semantic_evidence.d4[*].quote`; `semantic_evidence.d5[*].quote`; "
         "`census_reading_disagreements[*].quote`", "enforced", "p3b_s5_r7_evidence.py:288-312 (quote_locations)",
         "row"),
        ("only these six are exempt from the pointer-phrase and register-statement tests", "enforced",
         "p3b_s5_r7_evidence.py:315-321; p3b_s5_verify.py:243-251; p3b_s5_r7_reconstruction.py:248",
         ("xref", [("test_p3b_s5_r7_reconstruction", "test_any_other_field_fails"),
                   ("test_p3b_s5_verify", "test_register_statement_rule_restricted_to_anchored_quotes")])),
        ("and only where the verifier's anchoring accepts the quote", "enforced",
         "p3b_s5_r7_evidence.py:315-321 (anchored_quote_paths: anchoring accepted)",
         ("xref", [("test_p3b_s5_r7_reconstruction", "test_the_same_quote_unanchored_fails"),
                   ("test_p3b_s5_r7_full", "test_the_same_phrase_unanchored_fails_G12_and_S3")])),
        ("S-id ranges, quarantine and register ids are checked on the full text", "enforced",
         "p3b_s5_r7_reconstruction.py:241-253; p3b_s5_verify.py:237-239",
         ("xref", [("test_p3b_s5_r7_reconstruction", "test_rsid_ranges_quarantine_on_the_full_text_even_in_an_anchored_quote"),
                   ("test_p3b_s5_r7_full", "test_register_id_hash_form_in_an_anchored_quote_fails_on_the_full_text")])),
    ],
    "OBJ · (anchoring undetermined)": [
        ("with no witness archive (W = U) the verifier cannot anchor a quote", "descriptive",
         "statement of fact (p3b_s5_r7_verify.py:208, 262-265)", None),
        ("are then notes `UNDETERMINED (no witness): <failure string>`: the predicate is U, never F", "enforced",
         "p3b_s5_r7_verify.py:262-268; p3b_s5_verify.py:253-257, 1227-1231; p3b_s5_r7_reconstruction.py:261-269", "row"),
        ("Register ids, S-id ranges and quarantine are checked on the full text and stay F", "enforced",
         "p3b_s5_r7_reconstruction.py:241-253 (s3_violations on the full text whatever the anchoring); "
         "p3b_s5_verify.py:237-239",
         ("full", _o()(lambda o, st: (st.update(no_archive=True), o["timeline"][0].setdefault("states", {}).update(
             quote=f"ref {o['batch_id']}#3"))), r"S3 .*register id in layer A \(full text")),
        ("With the witness present the six locations are exempt only where the anchoring accepts the quote",
         "enforced", "p3b_s5_r7_evidence.py:315-321",
         ("xref", [("test_p3b_s5_r7_full", "test_the_same_phrase_unanchored_fails_G12_and_S3")])),
    ],
    "OBJ · (register ids in layer A)": [
        ("`<B>-R7:<B>:<n>`", "enforced", "p3b_s5_r7_reconstruction.py:214-216 (rsid_r7 with the run prefix)",
         ("unit", at(TP0 + ("historical_position",))(f"see {RUN7}:{B}:1001"), r"register id in layer A")),
        ("`<B>:<n>`", "enforced", "p3b_s5_r7_reconstruction.py:214-216",
         ("unit", at(TP0 + ("historical_position",))(f"see {B}:7"), r"register id in layer A")),
        ("`<B>#<n>`", "enforced", "p3b_s5_r7_reconstruction.py:214-216", "row"),
        ("forbidden anywhere in an object record, quotes included", "enforced",
         "p3b_s5_r7_reconstruction.py:245-247 (full text, quotes included)",
         ("unit", at(TP0 + ("states", "quote"))(Q + f" {B}#3"), r"S3 .*register id in layer A")),
    ],
    "OBJ · (register statement text)": [
        ("whitespace-normalized", "enforced", "p3b_s5_verify.py:249-250 (both sides ' '.join(split()))",
         ("unit", at(("obj", "absences", "dim-a", "reason"))(STATEMENT.replace(" ", " \n  ")),
          r"G-12 .*register statement text")),
        ("of a register record of the batch that has at least 40 characters must not occur inside an object string "
         "value outside the six anchored quote locations", "enforced", "p3b_s5_verify.py:249-251", "row"),
    ],
    "OBJ · (OMQ-14 row sources)": [
        ("a source whose slice rows are typed CONTRADICTION, CORRECTION or RETRACTION is read whole, or named in a "
         "CONTRACT-DEVIATION escalation (READ-COVERAGE)", "enforced", "p3b_s5_verify.py:1036-1046", "row"),
    ],
    "OBJ · (unread required file)": [
        ("a non-WHOLE-FILE required file needs a CONTRACT-DEVIATION escalation naming it", "enforced",
         "p3b_s5_r7_evidence.py:346-350", "row"),
    ],
}

# Negative probes (C4-NEG): one mutation per unenforced clause that violates it and is NOT failed. Runner: unit → the
# world has no failure; full → BATCH-PASS. Evidence only (not part of the reachability test unless the builder wants).

# ==================================================================================================== group D
# C4 clause audit, group D: annex rows REG and GAP (addendum lines 575-614).
# Skipped (status PENDING): REG · topics; REG · research_time; REG · test_plan_sha256; REG · external_correspondence.
# Skipped (status doc): REG · temporal_scope, evidence_level; REG · relation_source, §13.11 property statuses.
# Paste after the FULL dict of test_p3b_s5_r7_annex_reachability.py (uses its helpers).


def _d_extra_write(name):
    """full-probe mutator: the first SINGLE run also Writes `name` in its own run directory (before its handback)."""
    def m(st):
        import r7_full_fixture as FX
        import r7_execution_fixture as XF
        run = next(r for L in st["plan"]["labels"].values() if L["path"] == "SINGLE"
                   for r, d in L["runs"].items() if d["role"] == "SINGLE")

        def hook(calls):
            p = os.path.join(FX.CURRENT["root"], U.LEDGER, run, name)
            return calls[:-1] + [XF.hf.write(p, "")] + calls[-1:]
        st["hooks"] = dict(st.get("hooks") or {}, **{run: hook})
    return m


def _d_vec(topic, token):
    """unit-probe mutator: an S1 NO with its OTHER escalation, and the register record carrying the VERDICT-EVIDENCE-
    CONFLICT topic (topic=True) and/or the exact pair token (token=True)."""
    def m(w):
        w["frr"][S1]["pair_evidence_checks"][0]["supports"] = "NO"
        w["obj"]["escalations"].append({"field": "type_status", "reason": "OTHER",
                                        "detail": f"VERDICT-EVIDENCE-CONFLICT: {PAIR_ID}"})
        r = w["reg"][0]
        if topic:
            r["topics"] = r["topics"] + ["VERDICT-EVIDENCE-CONFLICT"]
        if token:
            r["statement"] = r["statement"] + f" Pair {PAIR_ID}."
    return m


def _d_hub_gap_stage2(st):
    """full-probe mutator: a label of the batch made a hub (slice and object), one of its P1-gap records found via
    STAGE-2."""
    lab = next(g["working_label"] for g in st["ctx"]["gap"]
               if next((L for l, L in st["plan"]["labels"].items() if l == g["working_label"]), {}).get("path") == "SINGLE")
    st["ctx"]["slices"][lab]["hub"] = True
    next(o for o in st["ctx"]["objs"] if o["working_label"] == lab)["hub"] = True
    next(g for g in st["ctx"]["gap"] if g["working_label"] == lab)["found_via"] = "STAGE-2"


_D_ASM = [("test_p3b_s5_r7_assemble", "test_T115_T_11_R11_n_out_of_range")]

CLAUSES_D = {
    "REG · (record top level)": [
        ("**open**", "descriptive", "restates the rule's first clause", None),
        ("the register record is open: keys beyond the rows below are free, including S-id-bearing ones", "enforced",
         "no key-set check on register records (p3b_s5_verify.py:1068-1074 checks missing core keys and shapes only; "
         "p3b_s5_r7_universe.py:636-681 no top-level closure); mutation tests add an S-id-bearing extra key and pass",
         ("xref", [("test_p3b_s5_r7_annex_reachability", "test_register_top_level_is_open_for_s_id_bearing_keys"),
                   ("test_p3b_s5_r7_annex_reachability",
                    "test_register_extra_s_id_bearing_key_passes_the_production_verifier")])),
        ("only the seven profile keys are required (REG · (profile keys))", "descriptive",
         "pointer to REG · (profile keys), enforced there", None),
        ("`status`, `STATUS` and `corpus_status` are forbidden", "enforced",
         "p3b_s5_verify.py:1095 (G-09 STATUS field); row FULL probe", "row"),
        ("Re-decided once the content keys are named (row 29)", "descriptive", "governance note, no predicate", None),
    ],
    "REG · rs_id": [
        ("`<B>-R7:<B>:<n>`", "enforced", "p3b_s5_verify.py:1066 (G-07 rs_id grammar); row FULL probe", "row"),
        ("n = 1000·L + k (L = the label's 1-based manifest position, k = 1…999", "enforced",
         "assembly only: p3b_s5_r7_orchestrate.py:739-746 (R11); the verifier does not recheck the range at verify time "
         "(p3b_s5_verify.py:1066 accepts any n; the full fixture's rs_id n=1 passes)", ("xref", _D_ASM)),
        ("the record's position among the run's register records", "pending",
         "no code: R11 checks the range only (p3b_s5_r7_orchestrate.py:744), the verifier the grammar only; probe "
         "D-rsid-k-not-position (an in-range n that is not the record's position) passes", None),
        ("an n outside the label's range: the assembly refuses (R11)", "descriptive",
         "names the enforcing mechanism of the range clause above", None),
    ],
    "REG · working_label": [
        ("the run owner's label", "enforced",
         "assembly p3b_s5_r7_orchestrate.py:741 (R3′, another label); verifier p3b_s5_verify.py:596-598 (G-02, a label "
         "not assigned to the batch; row FULL probe)",
         ("xref", [("test_p3b_s5_r7_assemble", "test_R3_prime_a_record_naming_another_agent_label")])),
        ("another label: the assembly refuses (T128)", "descriptive",
         "names the enforcing mechanism of the domain clause", None),
    ],
    "REG · kind": [
        ("{OBSERVATION, GAP, SUGGESTION-RESEARCH, SUGGESTION-METHOD, HYPOTHESIS, STRUCTURE-CANDIDATE, SCHEMA-LIMITATION, "
         "METHODOLOGICAL-DEFICIENCY}", "enforced", "p3b_s5_verify.py:1076-1077 (G-05 kind); row FULL probe", "row"),
    ],
    "REG · lens": [
        ("{MATHEMATICAL, STATISTICAL, DDD, LOGIC, EPISTEMIC, CHRONOLOGICAL, MIXED}", "enforced",
         "p3b_s5_verify.py:1080-1083 (G-09 lens); row FULL probe", "row"),
    ],
    "REG · scale": [
        ("{OBJECT}", "enforced", "p3b_s5_verify.py:1080-1083 (G-09 scale); row FULL probe", "row"),
    ],
    "REG · statement": [
        ("text", "enforced", "p3b_s5_verify.py:1071-1074 (SCHEMA shape str); the row FULL probe covers presence (the "
         "required column)",
         ("full", _o()(lambda o, st: _reg_of(st, o).update(statement=5)), r"SCHEMA .*statement is not a str")),
    ],
    "REG · epistemic_class": [
        ("{RESEARCH-OBSERVATION, DOMAIN-INTERPRETATION, EXTERNAL-THEORY-COMPARISON, RESEARCH-SUGGESTION, HYPOTHESIS, "
         "THEORY-CANDIDATE}", "enforced", "p3b_s5_r7_universe.py:640-641 (row 31b); row UNIT probe", "row"),
    ],
    "REG · output_layer": [
        ("{B, C}", "enforced", "p3b_s5_verify.py:1080-1083 (G-09 output_layer enum)",
         ("full", _o()(lambda o, st: _reg_of(st, o).update(output_layer=OUT)), r"G-09 .*output_layer=")),
        ("determined by `kind` (rev3 §13.2)", "enforced",
         "p3b_s5_verify.py:1078-1079 (G-05 output_layer for kind); row FULL probe swaps B/C", "row"),
    ],
    "REG · supporting_evidence[*]": [
        ("closed: ⊆ {source_id, anchor, quote, evidence_kind}", "enforced",
         "p3b_s5_r7_universe.py:659 (row 7a); row UNIT probe", "row"),
        ("with `source_id` and at least one of `anchor`, `quote`", "enforced", "p3b_s5_r7_universe.py:660-661 (row 32d)",
         ("unit", at(("reg", 0, "supporting_evidence", 0, "source_id"))(DEL),
          r"supporting_evidence\[0\] needs a source_id and an anchor or a quote")),
    ],
    "REG · supporting_evidence[*].evidence_kind": [
        ("{CORPUS, EXTERNAL-THEORY}", "enforced", "p3b_s5_verify.py:1088-1091 (G-05 evidence_kind); row FULL probe",
         "row"),
        ("EXTERNAL-THEORY never sets a corpus STATUS", "audit",
         "no code (register records carry no status key at all, G-09); whether external-theory evidence drove a "
         "conclusion is a judgement; probe D-ext-theory-status-claim (EXTERNAL-THEORY evidence, a statement asserting a "
         "corpus status) passes", None),
    ],
    "REG · supporting_evidence[*].anchor": [
        ("free non-empty string", "pending",
         "p3b_s5_r7_universe.py:660 requires a non-empty anchor OR quote, so a present but empty or non-string anchor "
         "beside a quote is not failed; probe D-se-anchor-empty-with-quote passes (the row UNIT probe exercises the "
         "REG · supporting_evidence[*] either-or clause, not this one)", None),
        ("naming a heading or §-anchor", "audit",
         "no code; whether a free string names a heading is a judgement; probe D-se-anchor-line-number passes", None),
        ("never a line number", "pending",
         "no code (grep: no line-number pattern); a line-number pattern on the anchor string is mechanical, as for "
         "the census and supplied_by anchors (C4 re-check MINOR-B); probe D-se-anchor-line-number passes", None),
        ("not checked beyond presence", "descriptive", "disclosure of the check scope", None),
    ],
    "REG · historical_anchor[*]": [
        ("closed: {source_id, historical_position, date_basis}", "enforced",
         "p3b_s5_r7_universe.py:663 (row 7a); row UNIT probe", "row"),
        ("kept separate from `research_time` (G-12)", "audit",
         "p3b_s5_verify.py:1119-1120 only requires both fields; whether a historical anchor was derived from research "
         "time is a judgement; probe D-ha-date-basis-is-research-time passes", None),
    ],
    "REG · historical_anchor[*].historical_position, historical_anchor[*].date_basis": [
        ("free non-empty strings", "enforced", "p3b_s5_r7_universe.py:664-667 (row 13a); row UNIT probe", "row"),
        ("not precedence inputs", "descriptive", "states how the verifier treats the values; no record predicate", None),
    ],
    "REG · origin": [
        ("`P3B`", "enforced", "p3b_s5_verify.py:1086-1087 (G-05 origin); row FULL probe", "row"),
    ],
    "REG · related_labels": [
        ("labels", "pending",
         "only the list shape is checked (p3b_s5_verify.py:1071-1074, the row FULL probe = the type column); the "
         "elements are not checked to be labels or strings; probes D-related-labels-unknown and "
         "D-related-labels-non-string pass", None),
    ],
    "REG · derived_from_records": [
        ("each element matches the batch `rs_id` grammar `<B>-R7:<B>:<n>`", "enforced",
         "p3b_s5_r7_universe.py:668-676 (row 32e); row UNIT probe", "row"),
    ],
    "REG · lifecycle_stage": [
        ("{OBSERVED, ANALYSED, HYPOTHESIS-STATED, TEST-DEFINED}", "enforced",
         "p3b_s5_verify.py:1080-1083 (G-09 lifecycle_stage); row FULL probe", "row"),
        ("HYPOTHESIS and STRUCTURE-CANDIDATE reach at least TEST-DEFINED", "enforced",
         "p3b_s5_verify.py:1099-1101 (G-09 not at TEST-DEFINED)",
         ("full", _o()(lambda o, st: _reg_of(st, o).update(kind="HYPOTHESIS", output_layer="C",
                                                           lifecycle_stage="ANALYSED")),
          r"G-09 .*HYPOTHESIS not at TEST-DEFINED")),
    ],
    "REG · gap_status": [
        ("{NOT-FOUND-IN-CAPTURE, NOT-FOUND-BOUNDED, NOT-FOUND-AFTER-CENSUS, NOT-FOUND-LOAD-ESCALATED}", "enforced",
         "p3b_s5_verify.py:1097-1098 (G-09 GAP without a §13.4 gap_status); row FULL probe", "row"),
        ("hub hit-bearing dimension: NOT-FOUND-LOAD-ESCALATED", "enforced",
         "p3b_s5_verify.py:983-984 (HUB GAP on hit-bearing hub dimension); the full fixture has no hub label",
         ("xref", [("test_p3b_s5_verify", "test_hub_gap_status")])),
    ],
    "REG · proposed_topic_definitions": [
        ("`PROPOSED:<topic>`", "pending",
         "the map's keys are not checked (p3b_s5_verify.py:1115-1118 only looks up each PROPOSED topic); probe "
         "D-ptd-foreign-key (a non-PROPOSED key with a non-string value added to the map) passes", None),
        ("definition", "enforced",
         "p3b_s5_verify.py:1115-1118 (G-12 PROPOSED topic without a definition; any truthy value counts, its type is "
         "not checked); row FULL probe", "row"),
    ],
    "REG · (profile keys)": [
        ("exactly these 7 are required: falsification_condition, validation_question, competing_hypotheses, "
         "contradicting_evidence, temporal_scope, claim_type, evidence_level", "enforced",
         "p3b_s5_verify.py:1102-1104 (G-09 missing); row FULL probe", "row"),
        ("further keys are free", "descriptive", "a consequence of REG · (record top level) (open); states no failure",
         None),
    ],
    "REG · claim_type": [
        ("{EMPIRICAL-GENERALIZATION, HISTORICAL, DEFINITIONAL, STRUCTURAL, EXPLANATORY}", "enforced",
         "p3b_s5_r7_universe.py:649-650 (row 32b); row UNIT probe", "row"),
    ],
    "REG · execution_impact": [
        ("SUGGESTION-*: {NONE, DEFER-TO-P4+, AFFECTS-METHOD}", "enforced",
         "p3b_s5_r7_universe.py:498-500, 653-655 (row 32c); row UNIT probe", "row"),
        ("METHODOLOGICAL-DEFICIENCY: {NONE, AFFECTS-CURRENT-BATCH, AFFECTS-METHOD}", "enforced",
         "p3b_s5_r7_universe.py:498-500, 653-655 (row 32c)",
         ("unit", lambda w: w["reg"][0].update(kind="METHODOLOGICAL-DEFICIENCY", execution_impact="DEFER-TO-P4+"),
          r"METHODOLOGICAL-DEFICIENCY without an execution_impact in its per-kind enum \(row 32c\)")),
        ("required for these kinds", "enforced", "p3b_s5_r7_universe.py:653-655 (row 32c; a missing value is not in "
         "the enum)",
         ("unit", at(("reg", 0, "execution_impact"))(DEL),
          r"SUGGESTION-METHOD without an execution_impact in its per-kind enum \(row 32c\)")),
        ("in its per-kind enum", "descriptive", "restates the two domain clauses", None),
    ],
    "REG · (VERDICT-EVIDENCE-CONFLICT record)": [
        ("topic VERDICT-EVIDENCE-CONFLICT", "enforced", "p3b_s5_r6.py:281-285 (via p3b_s5_r7_reconstruction.py:169-178)",
         ("unit", _d_vec(topic=False, token=True), r"NO without a VERDICT-EVIDENCE-CONFLICT register record")),
        ("with the exact pair token", "enforced", "p3b_s5_r6.py:282 (PAIR_TOKEN.findall: exact token)",
         ("unit", _d_vec(topic=True, token=False), r"NO without a VERDICT-EVIDENCE-CONFLICT register record")),
        ("S1", "descriptive", "names the predicate family", None),
    ],
    "REG · (SCHEMA-LIMITATION record)": [
        ("kind SCHEMA-LIMITATION", "enforced",
         "p3b_s5_verify.py:600, 663-665 (G-09: a SCHEMA-LIMITATION escalation needs a SCHEMA-LIMITATION register record "
         "of the label); row FULL probe", "row"),
        ("paired with a null", "pending",
         "no code for the record → null direction, and the label-level check (verify.py:664) does not pair records "
         "with fields; probe D-sl-record-unpaired (a SCHEMA-LIMITATION record with no null and no escalation) passes",
         None),
        ("a SCHEMA-LIMITATION escalation", "pending",
         "no code for the record → escalation direction (verify.py:663-665 checks escalation → record only); probe "
         "D-sl-record-unpaired passes", None),
    ],
    "GAP · (file name)": [
        ("the run writes `p1-gap.jsonl`", "enforced",
         "p3b_s5_r7_universe.py:63, 1139-1141 (permitted writes; any other path is W8); assembly reads p1-gap.jsonl "
         "(p3b_s5_r7_orchestrate.py:732)",
         ("full", _d_extra_write("p1-gap-capture.jsonl"), r"W8 Write outside the run's permitted paths")),
        ("the assembly writes `p1-gap-capture.jsonl` from it", "descriptive",
         "tool behaviour (p3b_s5_r7_orchestrate.py:750), no agent predicate", None),
        ("a run-directory `p1-gap-capture.jsonl` is ignored", "enforced",
         "p3b_s5_r7_orchestrate.py:748-749 (ignored and counted); row XREF", "row"),
    ],
    "GAP · (record)": [
        ("closed: exactly {run_id, batch_id, contract_sha256, model_id, generation_parameters, gap_id, working_label, "
         "source_id, anchor, quote, what_p1_missed, dimension, found_via}", "enforced",
         "p3b_s5_verify.py:1129-1130 (SCHEMA keys differ); row FULL probe", "row"),
    ],
    "GAP · gap_id": [
        ("`<B>-R7:<B>:G<n>`", "enforced", "p3b_s5_verify.py:1131-1132 (G-07 gap_id grammar); row FULL probe", "row"),
        ("n = 1000·L + k", "enforced",
         "assembly only: p3b_s5_r7_orchestrate.py:739-746 (R11); the verifier checks the grammar only",
         ("xref", _D_ASM)),
        ("an n outside the label's range: the assembly refuses", "descriptive",
         "names the enforcing mechanism of the range clause", None),
    ],
    "GAP · working_label": [
        ("the run owner's label", "enforced",
         "assembly p3b_s5_r7_orchestrate.py:741 (R3′); verifier p3b_s5_verify.py:596-598 (G-02, unassigned label; row "
         "FULL probe)",
         ("xref", [("test_p3b_s5_r7_assemble", "test_T119_R3_prime_a_gap_record_naming_the_empty_label")])),
        ("another label: the assembly refuses", "descriptive", "names the enforcing mechanism of the domain clause",
         None),
    ],
    "GAP · source_id": [
        ("`S####`", "enforced", "p3b_s5_r7_universe.py:700-702 (C3); row UNIT probe", "row"),
    ],
    "GAP · anchor": [
        ("free non-empty string", "pending",
         "only key presence is checked (p3b_s5_verify.py:1129, the required column; row FULL probe); no type or "
         "non-empty check on P1-gap values; probes D-gap-anchor-empty and D-gap-anchor-non-string pass", None),
        ("naming a heading or §-anchor", "audit",
         "no code; whether a free string names a heading is a judgement; probe D-gap-anchor-line-number passes", None),
        ("never a line number", "pending",
         "no code (grep: no line-number pattern); a line-number pattern on the anchor string is mechanical, as for "
         "the census and supplied_by anchors (C4 re-check MINOR-B); probe D-gap-anchor-line-number passes", None),
        ("not checked beyond presence", "descriptive", "disclosure of the check scope", None),
    ],
    "GAP · quote, what_p1_missed": [
        ("text", "pending",
         "only key presence is checked (p3b_s5_verify.py:1129; row FULL probe); the P1-gap SCHEMA shapes `str` are not "
         "applied to P1-gap records; probe D-gap-text-non-string passes", None),
    ],
    "GAP · dimension": [
        ("a DIMENSION of the label, or null", "enforced", "p3b_s5_r7_universe.py:703-705 (C3); row UNIT probe", "row"),
    ],
    "GAP · found_via": [
        ("{STAGE-2, STEP-1-READING}", "enforced", "p3b_s5_verify.py:1136-1137 (G-05 found_via); row FULL probe", "row"),
        ("on a hub label never STAGE-2", "enforced", "p3b_s5_verify.py:1139-1140 (HUB P1-gap found via STAGE-2)",
         ("full", _d_hub_gap_stage2, r"HUB .*P1-gap found via STAGE-2 on a hub label")),
    ],
}

# ==================================================================================================== group E
# C4 clause audit, group E (addendum lines 615-669: FRR, CLAIM, CE, LINT, RUN-MANIFEST, READ-LOG, TOOL, CODE, CALLS).
# Paste after FULL in tests/test_p3b_s5_r7_annex_reachability.py (all module helpers in scope).
# Skipped (status doc): CLAIM · (known weak spot); CALLS · (SLICE-VIEW paging); CALLS · (step-10 cap).
#
# Two probe kinds beyond FORMAT.md are used (see the report; the runner below the dicts shows their semantics):
#   ("raise", fn, "MalformedToolArtifact")  fn() must raise V7.MalformedToolArtifact (tool-artifact refusal: the
#                                           production verifier raises, so no failure string exists to match)
#   ("full_absent", mutator, regex)         the mutated batch is NOT BATCH-PASS and NO failure matches regex
#                                           (a clearing rule: the clause says a failure is removed)
import os as _e_os
import tempfile as _e_tempfile


# ------------------------------------------------------------------------------------------- helpers (group E)
def _e_runs(st, role=None, nfiles=None):
    """[(run, label, files)] of the plan, sorted by run id, filtered by role / number of permitted files."""
    return [(r, lab, files) for r, (lab, rl, files) in sorted(U.run_owner(st["plan"]).items())
            if (role is None or rl == role) and (nfiles is None or len(files) == nfiles)]


def _e_hook(st, run, fn):
    st.setdefault("hooks", {})[run] = fn


def _e_hf():
    import r7_harness_fixture as hf
    return hf


def _e_writes(cs):
    return [c for c in cs if c["name"] == "Write"]


def _e_full_frr_moved(st):
    """A UNIT run writes its file-reading records one directory below the permitted path."""
    r = _e_runs(st, "UNIT")[0][0]
    _e_hook(st, r, lambda cs: [dict(c, input=dict(c["input"], file_path=c["input"]["file_path"].replace(
        "/file-reading-records.jsonl", "/x/file-reading-records.jsonl"))) if c["name"] == "Write" else c for c in cs])


def _e_full_unit_writes_other_frr(st):
    """A UNIT run writes the file-reading records of ANOTHER unit run (a reading-run path, not its own)."""
    u = _e_runs(st, "UNIT")
    _e_hook(st, u[0][0], lambda cs: cs[:-1] + [_e_hf().write(_e_writes(cs)[0]["input"]["file_path"].replace(
        u[0][0], u[1][0]), "{}\n")] + cs[-1:])


def _e_full_unit_writes_objects(st):
    """A UNIT run writes objects.jsonl in its own run directory (only SINGLE and SYNTHESIS may)."""
    r = _e_runs(st, "UNIT")[0][0]
    _e_hook(st, r, lambda cs: cs[:-1] + [_e_hf().write(_e_writes(cs)[0]["input"]["file_path"].replace(
        "file-reading-records.jsonl", "objects.jsonl"), "{}\n")] + cs[-1:])


def _e_full_readlog_write(st):
    """A SINGLE run writes its own READ-LOG.jsonl (the reader writes it, never the agent)."""
    r = _e_runs(st, "SINGLE", 1)[0][0]
    _e_hook(st, r, lambda cs: cs[:-1] + [_e_hf().write(_e_writes(cs)[0]["input"]["file_path"].rsplit("/", 1)[0]
                                                       + "/READ-LOG.jsonl", "{}\n")] + cs[-1:])


def _e_full_second_write(st):
    """A SINGLE run re-Writes its objects.jsonl with other content after the file was produced (disk ≠ last Write)."""
    r = _e_runs(st, "SINGLE", 1)[0][0]
    _e_hook(st, r, lambda cs: cs[:-1] + [_e_hf().write(next(c for c in _e_writes(cs) if c["input"]["file_path"]
                                                             .endswith("/objects.jsonl"))["input"]["file_path"],
                                                        "{}\n")] + cs[-1:])


def _e_full_no_write(st):
    """The final (SINGLE) run makes no Write."""
    r = _e_runs(st, "SINGLE", 1)[0][0]
    _e_hook(st, r, lambda cs: [c for c in cs if c["name"] != "Write"])


def _e_full_nonstring_write(st):
    r = _e_runs(st, "SINGLE", 1)[0][0]
    _e_hook(st, r, lambda cs: cs[:-1] + [_e_hf().other("Write", {"file_path": _e_writes(cs)[0]["input"]["file_path"],
                                                                 "content": 5})] + cs[-1:])


def _e_full_read_past_eof(st):
    """The run's slice Read displays a line number past the end of the file."""
    r = _e_runs(st, "SINGLE", 1)[0][0]
    _e_hook(st, r, lambda cs: [dict(cs[0], out=cs[0]["out"].rstrip("\n") + "\n99999\textra line\n")] + cs[1:])


def _e_full_ack(st):
    """The reader trailer's acknowledgement token differs from the header page sha256."""
    import re as _re
    r = _e_runs(st, "SINGLE", 1)[0][0]

    def h(cs):
        out = []
        for c in cs:
            if c["name"] == "Bash" and not out_done[0]:
                o = _re.sub(r"ACK-([0-9a-f]{12})", lambda m: "ACK-" + ("0" * 12 if m.group(1) != "0" * 12 else "1" * 12),
                            c["out"], count=1)
                c = dict(c, out=o)
                out_done[0] = True
            out.append(c)
        return out
    out_done = [False]
    _e_hook(st, r, h)


def _e_full_reader_arg(which):
    """--run (or --label) of the run's reader calls replaced by another SINGLE run's (or its label)."""
    def m(st):
        (r1, l1, _), (r2, l2, _) = _e_runs(st, "SINGLE")[:2]
        old, new = (f"--run {r1} ", f"--run {r2} ") if which == "run" else (f"--label {l1} ", f"--label {l2} ")
        _e_hook(st, r1, lambda cs: [dict(c, input=dict(c["input"], command=c["input"]["command"].replace(old, new)))
                                    if c["name"] == "Bash" else c for c in cs])
    return m


def _e_full_source_not_permitted(st):
    """The run's reader call names a file of another run (not in perm(run))."""
    r1, _, f1 = _e_runs(st, "SINGLE", 1)[0]
    s = sorted(f1)[0]
    t = sorted(next(f for r, _, f in _e_runs(st, "SINGLE") if r != r1))[0]
    _e_hook(st, r1, lambda cs: [dict(c, input=dict(c["input"], command=c["input"]["command"][:-len(s)] + t))
                                if c["name"] == "Bash" and c["input"]["command"].endswith(" " + s) else c for c in cs])


def _e_post_frr(fn):
    """post hook: rewrite the file-reading records of the 1-file SINGLE run with fn(text)."""
    def m(st):
        r = _e_runs(st, "SINGLE", 1)[0][0]

        def post(root, adir, info):
            p = _e_os.path.join(root, U.LEDGER, r, "file-reading-records.jsonl")
            t = open(p, encoding="utf-8").read()
            with open(p, "w", encoding="utf-8") as f:
                f.write(fn(t))
        st["post"] = post
    return m


def _e_full_decided_state(st):
    """A decided (FALSE-HIT) binary file whose file-reading record is not NOT-CONSUMED."""
    import test_p3b_s5_r7_full as TF
    TF.DC3DecidedBinary("test_T110_decided_false_hit_passes").decide(st, "FALSE-HIT")
    for recs in st["records"].values():
        for r in recs:
            if r["source_id"] == TF.DC3DecidedBinary.SID:
                r["reading_state"] = "READ-FAILED"


def _e_full_parse_cleared(st):
    st["no_archive"] = True
    _e_post_frr(lambda t: t + "{not json\n")(st)


def _e_raise_tool(data):
    """The production loaders of tool-written artifacts on bytes `data` (JSONL via _jl, JSON via _js)."""
    def fn():
        d = _e_tempfile.mkdtemp(prefix="c4tool-")
        p = _e_os.path.join(d, "READ-LOG.jsonl" if data[1] == "jsonl" else "INPUT-MANIFESTS.json")
        try:
            with open(p, "wb") as f:
                f.write(data[0])
            (V7._jl if data[1] == "jsonl" else V7._js)(p)
        finally:
            _e_os.remove(p)
            _e_os.rmdir(d)
    return fn


def _e_add_fact(sid, **f):
    return lambda w: w["frr"][sid]["facts"].append(dict({"fact_id": 9, "quote": Q}, **f))


def _e_seq(*fs):
    def m(w):
        for f in fs:
            f(w)
    return m


def _e_frr_list_with(x):
    return lambda w: w.update(frr=[w["frr"][s] for s in sorted(w["frr"])] + [x])


def _e_timeline_fact_with_birth_kind(w):
    f = w["frr"][S1]["facts"][0]
    f.pop("change_candidate")
    f["birth_kind"] = "lexical"


AE, PE = "[not a verifier predicate — audit criterion (§21)]", "[PENDING — proposed for G3]"   # marker texts (reference)

CLAUSES_E = {
    # ------------------------------------------------------------------------------------------------ FRR
    "FRR · (writers)": [
        ("`ledger-p3b-r2/<run>/file-reading-records.jsonl`", "enforced",
         "p3b_s5_r7_universe.py:1136 (permitted_writes), p3b_s5_r7_witness.py:350; p3b_s5_r7_verify.py:285 reads only this path",
         ("full", _e_full_frr_moved, r"W8 Write outside the run's permitted paths")),
        ("only reading runs (UNIT, SINGLE) write file-reading records and facts. A SYNTHESIS run writes none", "enforced",
         "p3b_s5_r7_witness.py:345-351 (SYNTHESIS_WRITES lacks it); row XREF test_B5_row4_synthesis_file_reading_records_write_is_w8",
         "row"),
        ("the verifier reads records from reading runs only", "descriptive",
         "verifier read set (p3b_s5_r7_verify.py:258,284), states no agent predicate", None),
    ],
    "FRR · (record)": [
        ("closed: {source_id, reading_state, facts, pair_evidence_checks}", "enforced", "p3b_s5_r7_evidence.py:207-209",
         "row"),
        ("the facts schema (R6 P, as changed by R7 §3.3) is in force through this annex", "descriptive",
         "scope statement", None),
        ("A source that several reading runs record takes the reading state of the last reading run in run-id order",
         "descriptive",
         "derivation rule of the verifier (p3b_s5_r7_verify.py:284-291, sorted(reading), later run overwrites); not "
         "reachable by an agent mutation under a valid plan (run file sets are disjoint; a record for a non-permitted "
         "file fails 'exactly one per permitted file' and is not taken, :290)", None),
    ],
    "FRR · source_id": [
        ("`S####`, a permitted file of the run", "enforced", "p3b_s5_r7_evidence.py:194-196",
         ("unit", at(("frr", S3, "source_id"))("S0000"), r"file-reading records ≠ exactly one per permitted file")),
        ("a non-scalar value is a [PARSE] failure", "enforced", "p3b_s5_r7_evidence.py:172-173", "row"),
    ],
    "FRR · reading_state": [
        ("{WHOLE-FILE, READ-PARTIAL, READ-FAILED, NOT-CONSUMED}", "enforced", "p3b_s5_r7_evidence.py:199-200", "row"),
        # SPLIT: the ⇒ direction only; the ⇐ direction is unenforced (see SPLIT_E)
        ("WHOLE-FILE ⇔ every page witnessed in the owning run", "enforced",
         "⇒ only: p3b_s5_r7_evidence.py:201-202 (WHOLE-FILE without complete witnessed coverage); ⇐ NOT checked, see SPLIT_E",
         ("xref", [("test_p3b_s5_r7_full", "test_T29_quote_on_unwitnessed_pages")])),
        ("A decided binary file: NOT-CONSUMED", "enforced", "p3b_s5_r7_evidence.py:311-312 (binary_decision_violations)",
         ("full", _e_full_decided_state, r"binary decision FALSE-HIT for S\d{4} not honoured: .*record state 'READ-FAILED' ≠ NOT-CONSUMED")),
    ],
    "FRR · ack_tokens": [
        ("not a key", "enforced", "p3b_s5_r7_evidence.py:207 (closed record)",
         ("unit", at(("frr", S1, "ack_tokens"))([]), r"file-reading record: 1 unknown key")),
        ("Acknowledgement tokens are checked on the reader trailer only (W3)", "enforced", "p3b_s5_r7_witness.py:405-406",
         ("full", _e_full_ack, r"W3 trailer acknowledgement ≠ the header page sha256")),
        ("agents write none", "enforced", "p3b_s5_r7_evidence.py:207 (any value of the key fails)",
         ("unit", at(("frr", S2, "ack_tokens"))(None), r"file-reading record: 1 unknown key")),
        ("Under the closed record set an `ack_tokens` key fails", "enforced", "p3b_s5_r7_evidence.py:207", "row"),
    ],
    "FRR · facts": [
        ("a JSON list", "enforced", "p3b_s5_r7_evidence.py:175-176",
         ("unit", at(("frr", S3, "facts"))({"a": 1}), r"facts is not a list \[PARSE\]")),
        ("a non-list value is a [PARSE] failure", "enforced", "p3b_s5_r7_evidence.py:175-176", "row"),
    ],
    "FRR · facts[*]": [
        ("closed: {fact_id, kind, quote} ∪ the kind's fields (FRR · facts[*].<kind field>)", "enforced",
         "p3b_s5_r7_evidence.py:218-221", "row"),
        ("the kind's fields are non-empty", "enforced", "p3b_s5_r7_evidence.py:222-223",
         ("unit", at(("frr", S1, "facts", 3, "target_label"))(""), r"fact 4: missing field\(s\)")),
        ("The quote is anchored by the verifier (§6)", "enforced", "p3b_s5_r7_evidence.py:230-231",
         ("unit", at(("frr", S1, "facts", 4, "quote"))("never in the source"), r"fact 5: quote not anchored")),
        ("A non-object fact is a [PARSE] failure", "enforced", "p3b_s5_r7_evidence.py:178-179",
         ("unit", lambda w: w["frr"][S3]["facts"].append("x"), r"fact 0 is not a JSON object \[PARSE\]")),
    ],
    "FRR · facts[*].fact_id": [
        ("a JSON string or integer", "pending",
         "only hashability is checked (p3b_s5_r7_evidence.py:180-181, 211-213); probe fact_id 1.5 (or true) passes", None),
        ("unique within its record", "enforced", "p3b_s5_r7_evidence.py:211-213", "row"),
        ("missing or duplicate → R7-E", "enforced", "p3b_s5_r7_evidence.py:212 (None in ids)",
         ("unit", lambda w: w["frr"][S1]["facts"][0].pop("fact_id"), r"missing or duplicate fact_id")),
        ("A non-scalar value (list, object) is a [PARSE] failure", "enforced", "p3b_s5_r7_evidence.py:180-181",
         ("unit", at(("frr", S1, "facts", 0, "fact_id"))([1]), r"fact 0 has a non-scalar fact_id \[PARSE\]")),
    ],
    "FRR · facts[*].kind": [
        ("{TIMELINE, BIRTH, ABSENCE, DEPENDENCY, CONTRADICTION, TWO-CONCEPT, LIFECYCLE, CENSUS, OMQ14}", "enforced",
         "p3b_s5_r7_evidence.py:215-217",
         ("unit", at(("frr", S1, "facts", 0, "kind"))("OTHER"), r"kind 'OTHER' outside the closed fact kinds")),
        ("SUMMARY is not a fact kind", "enforced", "p3b_s5_r7_evidence.py:215-217", "row"),
    ],
    "FRR · facts[*].quote": [
        ("exact UTF-8 source bytes", "enforced", "p3b_s5_r7_evidence.py:95-102,230", "row"),
        ("anchored on the owning run's witnessed pages", "enforced", "p3b_s5_r7_evidence.py:53-64,229-231",
         ("xref", [("test_p3b_s5_r7_full", "test_T63_only_occurrence_on_unwitnessed_page")])),
        ("cross-page only over byte-contiguous pages of the same run", "enforced", "p3b_s5_r7_evidence.py:53-64",
         ("xref", [("test_p3b_s5_r7_full", "test_T66_cross_page_one_unwitnessed")])),
        ("only N-WS normalization", "enforced", "p3b_s5_r7_evidence.py:71-111",
         ("xref", [("test_p3b_s5_r7_full", "test_T64_non_permitted_normalization_T96_input_only_quote")])),
        ("agents submit no offsets", "enforced", "p3b_s5_r7_evidence.py:218-221 (closed fact: an offset key fails)",
         ("unit", at(("frr", S1, "facts", 0, "byte_start"))(0),
          r"fact 1: 1 unknown key\(s\) in a closed element of kind TIMELINE")),
        ("a quote found only in an input file → R7-E", "enforced",
         "p3b_s5_r7_evidence.py:53-64 (anchoring uses reader-witnessed reads only)",
         ("xref", [("test_p3b_s5_r7_evidence", "test_T96_input_read_is_never_evidence")])),
        ("a non-string, empty or whitespace-only quote is never anchored", "enforced", "p3b_s5_r7_evidence.py:95-96",
         ("unit", at(("frr", S1, "facts", 0, "quote"))("   "), r"fact 1: quote not anchored")),
        ("No minimum length (§6; P-15 is a PROPOSAL for G3)", "descriptive",
         "states the absence of a rule (P-15 proposal)", None),
    ],
    "FRR · facts[*].<kind field>": [
        ("TIMELINE `change_candidate`; BIRTH `birth_kind`; ABSENCE `dimension`, `finding`; DEPENDENCY `target_label`; "
         "CONTRADICTION `contradicts_source`; TWO-CONCEPT `concepts`; LIFECYCLE `lifecycle`; CENSUS `dimension`; "
         "OMQ14 `type`", "enforced", "p3b_s5_r7_evidence.py:218-223 (FACT_KINDS loaded from this cell)",
         ("unit", _e_timeline_fact_with_birth_kind, r"fact 1: missing field\(s\)")),
        ("non-empty", "enforced", "p3b_s5_r7_evidence.py:222-223", "row"),
    ],
    "FRR · facts[*].change_candidate, facts[*].concepts, facts[*].type": [
        # SPLIT: non-empty enforced, string type not (see SPLIT_E)
        ("free non-empty string", "enforced",
         "non-empty only: p3b_s5_r7_evidence.py:222 (`not f.get(fld)`); string type NOT checked, see SPLIT_E", "row"),
        ("no claim reads them", "descriptive", "statement about U.claims (p3b_s5_r7_universe.py:775-820)", None),
    ],
    "FRR · facts[*].birth_kind": [
        ("{lexical, conceptual, formal, operational, governance}", "enforced", "p3b_s5_r7_evidence.py:226-228", "row"),
        ("a BIRTH claim needs `birth_kind` = the lower-case `births` key", "enforced",
         "p3b_s5_r7_universe.py:785 (fields), p3b_s5_r7_evidence.py:252-253",
         ("unit", at(("frr", S1, "facts", 1, "birth_kind"))("formal"), r"claim birth:lexical:\S+ .*\[FIELD-MISMATCH")),
    ],
    "FRR · facts[*].finding": [
        ("{DEFINES, MENTIONS, NONE}", "enforced", "p3b_s5_r7_evidence.py:224-225", "row"),
        ("an ABSENCE claim needs `finding` = DEFINES", "enforced",
         "p3b_s5_r7_universe.py:798 (fields), p3b_s5_r7_evidence.py:252-253",
         ("unit", at(("frr", S1, "facts", 2, "finding"))("MENTIONS"), r"claim absence:dim-a .*\[FIELD-MISMATCH")),
    ],
    "FRR · facts[*].dimension": [
        ("a DIMENSION of the label", "pending",
         "no check of a fact's dimension against the label's DIMENSIONs (only claim equality); probe: an extra CENSUS "
         "fact with dimension 'no-such-dim' passes", None),
        ("an ABSENCE claim needs it equal to the absence's dimension", "enforced", "p3b_s5_r7_universe.py:798", "row"),
        ("a CENSUS claim to the entry's `dimension`", "enforced", "p3b_s5_r7_universe.py:818",
         ("unit", at(("frr", S1, "facts", 4, "dimension"))("dim-b"), r"claim census:dim-a:\S+ .*\[FIELD-MISMATCH")),
    ],
    "FRR · facts[*].target_label": [
        ("a label", "pending",
         "no check outside claim equality; probe: an extra DEPENDENCY fact with target_label 'no-such-label' passes "
         "(checkable only against a supplied label universe)", None),
        ("a DEPENDENCY claim needs it equal to the edge's `target_label`", "enforced", "p3b_s5_r7_universe.py:809",
         "row"),
    ],
    "FRR · facts[*].contradicts_source": [
        ("`S####`", "pending",
         "no format check outside claim equality; probe: an extra CONTRADICTION fact with contradicts_source "
         "'not-an-s-id' passes", None),
        ("a `contradicted_by` claim needs it equal to the entry's `contradicts`", "enforced",
         "p3b_s5_r7_universe.py:790", "row"),
    ],
    "FRR · facts[*].lifecycle": [
        ("`SUPERSEDED` for a `superseded_by_sources` claim", "enforced", "p3b_s5_r7_universe.py:794", "row"),
    ],
    "FRR · pair_evidence_checks": [
        ("a JSON list", "enforced", "p3b_s5_r7_evidence.py:183-184",
         ("unit", at(("frr", S3, "pair_evidence_checks"))({"a": 1}), r"pair_evidence_checks is not a list \[PARSE\]")),
        ("a non-list value is a [PARSE] failure", "enforced", "p3b_s5_r7_evidence.py:183-184", "row"),
    ],
    "FRR · pair_evidence_checks[*]": [
        ("closed: {pair_id, supports, quote}", "enforced", "p3b_s5_r7_evidence.py:233-235", "row"),
        # SPLIT: `quote` null is accepted (not absent) — see SPLIT_E
        ("`pair_id` a string", "enforced", "p3b_s5_r7_evidence.py:136-137,185-188",
         ("unit", at(("frr", S1, "pair_evidence_checks", 0, "pair_id"))(5), r"pair check 0 is malformed .*\[PARSE\]")),
        ("`quote` a string or absent", "enforced",
         "p3b_s5_r7_evidence.py:136-137 (a null quote also passes, see SPLIT_E)",
         ("unit", at(("frr", S1, "pair_evidence_checks", 0, "quote"))(5), r"pair check 0 is malformed .*\[PARSE\]")),
        ("otherwise a [PARSE] failure and the check is dropped before S1", "enforced",
         "p3b_s5_r7_evidence.py:149-151 (_well_formed_records), p3b_s5_r7_verify.py:288",
         ("unit", at(("frr", S1, "pair_evidence_checks", 0, "pair_id"))(["x"]), r"no pair-evidence check for pair")),
        ("Uniqueness key `pair_id`", "enforced", "p3b_s5_r7_reconstruction.py:171-177",
         ("unit", lambda w: w["frr"][S1]["pair_evidence_checks"].append(dict(w["frr"][S1]["pair_evidence_checks"][0])),
          r"duplicate pair check for")),
    ],
    "FRR · pair_evidence_checks[*].pair_id": [
        ("the exact pair token", "enforced", "p3b_s5_r6.py:264-269", "row"),
    ],
    "FRR · pair_evidence_checks[*].supports": [
        ("{YES, NO, NOT-DETERMINABLE}", "enforced", "p3b_s5_r6.py:274-276", "row"),
        ("NO → a VERDICT-EVIDENCE-CONFLICT register record", "enforced", "p3b_s5_r6.py:281-285",
         ("unit", at(("frr", S1, "pair_evidence_checks", 0, "supports"))("NO"),
          r"NO without a VERDICT-EVIDENCE-CONFLICT register record")),
        ("+ an OTHER escalation", "enforced", "p3b_s5_r6.py:270-271,286-288",
         ("unit", _e_seq(at(("frr", S1, "pair_evidence_checks", 0, "supports"))("NO"),
                         lambda w: w["reg"][0].update(topics=["VERDICT-EVIDENCE-CONFLICT"],
                                                      statement=STATEMENT + " Pair " + PAIR_ID + ".")),
          r"NO without an escalation \(reason OTHER")),
    ],
    "FRR · pair_evidence_checks[*].quote": [
        ("exact source bytes", "enforced", "p3b_s5_r7_evidence.py:236-238", "row"),
        ("anchored like a fact quote: on the owning run's witnessed pages (R7 §6)", "enforced",
         "p3b_s5_r7_evidence.py:236-238",
         ("xref", [("test_p3b_s5_r7_full", "test_row37_pair_check_quote_not_witnessed_fails_E")])),
    ],
    # ------------------------------------------------------------------------------------------------ CLAIM
    "CLAIM · (claim enumeration)": [
        ("claim ids: `timeline:<S>`, `birth:<kind>:<S>`, `contra:<S>:<T>`, `lifecycle:<S>`, `absence:<dim>`, "
         "`stage2:<S>:<hit_kind>:<json(hit_key)>:<term_index>:<dim>`, `edge:<target>:<S>`, `d4:<S>`, `d5:<S>`, "
         "`census:<dim>:<S>`", "enforced", "p3b_s5_r7_universe.py:775-820 (the ten id forms)", "row"),
        ("the verifier enumerates claims from the registry-typed object locations", "descriptive",
         "definition of the claim set (U.claims)", None),
        ("agents write no claim map and no claim id", "enforced",
         "closed object top level (p3b_s5_verify.py SCHEMA gate) and CE W8 (p3b_s5_r7_witness.py:350)",
         ("full", _o()(lambda o, st: o.update(claims={})), r"SCHEMA .*keys outside the schema")),
        ("SUMMARY entries inherit the referenced timeline point's TIMELINE claim (no own id)", "descriptive",
         "definition of the claim set (U.claims has no summary id form)", None),
        ("BIRTH claims come from the birth basis only", "enforced", "p3b_s5_r7_universe.py:783-786",
         ("xref", [("test_p3b_s5_r7_universe", "test_moved_quote_and_escalated_reason_create_no_birth_claim")])),
    ],
    "CLAIM · (claim search)": [
        ("a fact of the claim's kind at the claim's source in a reading run of the label", "enforced",
         "p3b_s5_r7_evidence.py:247-248 (kind, source, reading_runs; records come from reading runs only, "
         "p3b_s5_r7_verify.py:284)",
         ("xref", [("test_p3b_s5_r7_evidence", "test_fact_at_another_source_is_not_a_candidate")])),
        ("A candidate qualifies if it has the claim's fields", "enforced", "p3b_s5_r7_evidence.py:252-253",
         ("xref", [("test_p3b_s5_r7_evidence", "test_field_mismatch")])),
        ("is anchored on that run's witnessed bytes", "enforced", "p3b_s5_r7_evidence.py:254-255",
         ("xref", [("test_p3b_s5_r7_evidence", "test_unanchored")])),
        ("where the claim is whole-file, the source is WHOLE-FILE with complete coverage in that run", "enforced",
         "p3b_s5_r7_evidence.py:256-257", ("xref", [("test_p3b_s5_r7_evidence", "test_not_whole")])),
        ("A claim holds iff at least one candidate qualifies", "enforced", "p3b_s5_r7_evidence.py:258-266", "row"),
    ],
    "CLAIM · (per-claim codes)": [
        ("{RUN-NOT-READING, NO-FACT-OF-KIND, FIELD-MISMATCH, UNANCHORED, NOT-WHOLE}", "descriptive",
         "the verifier's output code vocabulary (CLAIM_CODES, p3b_s5_r7_evidence.py:241), no agent predicate", None),
        ("a failing claim reports one code and `candidates=<n>`", "enforced", "p3b_s5_r7_evidence.py:267-269", "row"),
        ("Each candidate is tested in the order fields → anchoring → whole-file and records the first test it fails",
         "enforced", "p3b_s5_r7_evidence.py:252-257 (if / elif chain)",
         ("unit", _e_seq(at(("frr", S1, "facts", 1, "birth_kind"))("formal"),
                         at(("frr", S1, "facts", 1, "quote"))("never in the source")),
          r"claim birth:lexical:\S+ .*\[FIELD-MISMATCH; candidates=1\]")),
        ("The reported code is the highest-precedence recorded code in the order RUN-NOT-READING > NO-FACT-OF-KIND > "
         "FIELD-MISMATCH > UNANCHORED > NOT-WHOLE", "enforced", "p3b_s5_r7_evidence.py:267",
         ("xref", [("test_p3b_s5_r7_evidence", "test_precedence_across_candidates")])),
        ("with no candidate the code is NO-FACT-OF-KIND", "enforced", "p3b_s5_r7_evidence.py:267",
         ("xref", [("test_p3b_s5_r7_evidence", "test_no_fact_of_kind")])),
        ("RUN-NOT-READING is kept in the precedence text but is unreachable: only reading-run facts are searched",
         "descriptive", "disclosure (p3b_s5_r7_evidence.py:239-240)", None),
    ],
    "CLAIM · (claim_matches)": [
        ("report key `claim_matches`: {label: {claim id: [run, source, fact_id]}}", "enforced",
         "p3b_s5_r7_verify.py:296, p3b_s5_verify.py:1271-1276 (report shape; no agent input to mutate)",
         ("xref", [("test_p3b_s5_r7_full", "test_H1c_claim_matches_reported_for_audit")])),
        ("for every holding claim, the minimal qualifying (run, source, fact_id) under the canonical-JSON order",
         "enforced", "p3b_s5_r7_evidence.py:247-248,259-262", "row"),
        ("Audit data only, never evidence", "descriptive", "statement of use", None),
        ("every element is stringified and passes the report sanitizer", "enforced", "p3b_s5_verify.py:1276-1284",
         ("xref", [("test_p3b_s5_verify", "test_every_element_is_sanitized_and_stringified")])),
    ],
    # ------------------------------------------------------------------------- CE, LINT, RUN-MANIFEST, READ-LOG, TOOL
    "CE · claim-evidence.json": [
        ("not an agent artifact under R7 v2.9", "descriptive", "status statement; its predicate is the W8 clause", None),
        ("It is not a permitted write: a Write is W8 (Write outside the permitted paths)", "enforced",
         "p3b_s5_r7_witness.py:350", "row"),
        ("The R6 claim-evidence path stays R6-only", "descriptive", "scope statement (other revision)", None),
    ],
    "LINT · S3-LINT.json": [
        ("not an agent artifact under R7 v2.9", "descriptive", "status statement; its predicate is the W8 clause", None),
        ("The verifier runs S3 itself", "descriptive", "verifier behaviour (p3b_s5_r7_verify.py:270)", None),
        ("A Write is W8", "enforced", "p3b_s5_r7_witness.py:350", "row"),
        ("The R6 S3-LINT path stays R6-only", "descriptive", "scope statement (other revision)", None),
    ],
    "RUN-MANIFEST · (file)": [
        ("not written by the agent and not used under R7", "descriptive",
         "status statement; 'not written' is the W8 clause, 'not used': no R7 reader of the file", None),
        ("A Write is W8", "enforced", "p3b_s5_r7_witness.py:350", "row"),
    ],
    "READ-LOG · (file)": [
        ("written by the reader, never by the agent", "enforced", "p3b_s5_r7_witness.py:350 (not a permitted write)",
         ("full", _e_full_readlog_write, r"W8 Write outside the run's permitted paths")),
        ("It remains non-authoritative (untrusted)", "descriptive", "status statement", None),
        ("it is only reconciled against the witness (W6)", "enforced", "p3b_s5_r7_evidence.py:410-421", "row"),
        ("and is never evidence", "descriptive",
         "coverage and anchoring read witnessed reads only (p3b_s5_r7_evidence.py:37-40,53-55); no predicate", None),
    ],
    "TOOL · (tool artifacts)": [
        ("plan, INPUT-MANIFESTS, R7-PROVENANCE, WITNESS-DIGESTS, READ-LOG", "descriptive", "the list of artifacts", None),
        ("not UTF-8", "enforced", "p3b_s5_r7_verify.py:74-75,90-91",
         ("raise", _e_raise_tool((b'{"a": "\xff\xfe"}\n', "jsonl")), "MalformedToolArtifact")),
        ("not JSON", "enforced", "p3b_s5_r7_verify.py:72-73,88-89",
         ("raise", _e_raise_tool((b"{broken", "json")), "MalformedToolArtifact")),
        ("(for JSONL) has a line that is not a JSON object", "enforced", "p3b_s5_r7_verify.py:76-77",
         ("raise", _e_raise_tool((b'{"a": 1}\n[1]\n', "jsonl")), "MalformedToolArtifact")),
        ("never a BATCH-FAIL and never a raw exception", "enforced",
         "p3b_s5_r7_verify.py:55-62 (OSError subclass), p3b_s5_verify.py:1360 (main prints REFUSED)", "row"),
    ],
    # ------------------------------------------------------------------------------------------------ CODE
    "CODE · [PARSE]": [
        ("the R7-E failure strings below, all ending in `[PARSE]`", "descriptive", "summary of the list below", None),
        ("file-reading-records.jsonl line <n>: not UTF-8 [PARSE]", "enforced", "p3b_s5_r7_verify.py:138-139",
         ("parse", b"\xff\xfe{}", r"file-reading-records.jsonl line 1: not UTF-8 \[PARSE\]")),
        ("… line <n>: malformed JSON [PARSE]", "enforced", "p3b_s5_r7_verify.py:140-141", "row"),
        ("file-reading record <i> is not a JSON object [PARSE]", "enforced", "p3b_s5_r7_evidence.py:170-171",
         ("unit", _e_frr_list_with("x"), r"file-reading record 3 is not a JSON object \[PARSE\]")),
        ("file-reading record <i> has a non-scalar source_id [PARSE]", "enforced", "p3b_s5_r7_evidence.py:172-173",
         ("unit", at(("frr", S3, "source_id"))({"a": 1}), r"file-reading record \d has a non-scalar source_id \[PARSE\]")),
        ("facts is not a list [PARSE]", "enforced", "p3b_s5_r7_evidence.py:175-176",
         ("unit", at(("frr", S3, "facts"))(5), r"facts is not a list \[PARSE\]")),
        ("fact <j> is not a JSON object [PARSE]", "enforced", "p3b_s5_r7_evidence.py:178-179",
         ("unit", lambda w: w["frr"][S3]["facts"].append(7), r"fact 0 is not a JSON object \[PARSE\]")),
        ("fact <j> has a non-scalar fact_id [PARSE]", "enforced", "p3b_s5_r7_evidence.py:180-181",
         ("unit", at(("frr", S1, "facts", 1, "fact_id"))({"a": 1}), r"fact 1 has a non-scalar fact_id \[PARSE\]")),
        ("pair_evidence_checks is not a list [PARSE]", "enforced", "p3b_s5_r7_evidence.py:183-184",
         ("unit", at(("frr", S3, "pair_evidence_checks"))(5), r"pair_evidence_checks is not a list \[PARSE\]")),
        ("pair check <j> is malformed (object with a string pair_id and quote required) [PARSE]", "enforced",
         "p3b_s5_r7_evidence.py:185-188",
         ("unit", lambda w: w["frr"][S3]["pair_evidence_checks"].append("x"),
          r"pair check 0 is malformed \(object with a string pair_id and quote required\) \[PARSE\]")),
        ("Line `<n>` counts file lines", "enforced", "p3b_s5_r7_verify.py:129 (enumerate over file lines, blanks counted)",
         ("parse", b'\n{"a": ', r"file-reading-records.jsonl line 2: malformed JSON \[PARSE\]")),
        ("record `<i>` counts the parsed records, not file lines", "enforced",
         "p3b_s5_r7_evidence.py:169 (enumerate over parsed records)",
         ("full", _e_post_frr(lambda t: t + "{not json\n" + '["x"]\n'),
          r"R7-E \S+: file-reading record 1 is not a JSON object \[PARSE\]")),
        ("Downstream checks see well-formed records only", "enforced", "p3b_s5_r7_verify.py:288",
         ("xref", [("test_p3b_s5_r7_full", "test_H3_non_object_reading_record_fails_cleanly")])),
        ("[PARSE] failures belong to the E predicate, so with the transcript archive absent they are cleared with the "
         "rest of E (W = U, E = U)", "enforced", "p3b_s5_r7_verify.py:285,308-311",
         ("full_absent", _e_full_parse_cleared, r"\[PARSE\]")),
    ],
    "CODE · [PARSE] duplicate key": [
        ("`R7-E <run>: file-reading-records.jsonl line <n>: duplicate key [PARSE]`", "enforced",
         "p3b_s5_r7_verify.py:134-135",
         ("parse", b'{"a": 1, "a": 2}', r"file-reading-records.jsonl line 1: duplicate key \[PARSE\]")),
        ("the line is dropped", "enforced", "p3b_s5_r7_verify.py:133-135 (no append on the exception)",
         ("full", _e_post_frr(lambda t: t.replace('"reading_state": ', '"reading_state": "WHOLE-FILE", "reading_state": ', 1)),
          r"R7-E \S+: file-reading records ≠ exactly one per permitted file")),
        ("The verifier's object, register and P1-gap readers report `SCHEMA parse <file>:<n>: duplicate key`",
         "enforced", "p3b_s5_verify.py (read_jsonl no_dup at R7)", "row"),
    ],
    "CODE · (claim failure)": [
        ("`R7-E <label>: claim <claim id> has no valid evidence path (claim → fact → record → witnessed bytes) "
         "[<CODE>; candidates=<n>]`", "enforced", "p3b_s5_r7_evidence.py:268-269", "row"),
        ("`<CODE>` per CLAIM · (per-claim codes)", "descriptive", "pointer to another row", None),
    ],
    "CODE · (untyped hit_key)": [
        ("`R7-U <label>: untyped S-id-bearing location 'stage2_dispositions[*].hit_key' (default-deny)`", "enforced",
         "p3b_s5_r7_universe.py (typing_violations, stage1_keys)", "row"),
        ("cause: a non-copied anchor carrying an S-id, distinct from a genuinely untyped location", "descriptive",
         "explains the cause; no further predicate", None),
    ],
    "CODE · (W8 Write content)": [
        ("`R7-W <run> call <i> (Write): W8 Write with non-string content`", "enforced", "p3b_s5_r7_witness.py:341-342",
         ("full", _e_full_nonstring_write, r"R7-W \S+ call \d+ \(Write\): W8 Write with non-string content")),
        ("a Write whose `content` is not a string fails cleanly", "enforced", "p3b_s5_r7_witness.py:341-344", "row"),
    ],
    "CODE · (W5 assembly binding)": [
        ("`R7-W W5 batch: <path> ≠ the hash printed at the ASSEMBLED and FINAL-VALIDATED markers`", "enforced",
         "p3b_s5_r7_witness.py:471-474", "row"),
        ("per assembly file (R7 §7)", "enforced", "p3b_s5_r7_witness.py:471 (loop over U.ASSEMBLY_FILES)",
         ("xref", [("test_p3b_s5_r7_witness", "test_H1b_assembly_file_not_printed_at_assembled")])),
    ],
    "CODE · (tool-artifact refusal)": [
        ("verifier exit `REFUSED: tool artifact <file> does not parse (<why>)`", "enforced",
         "p3b_s5_r7_verify.py:61-62, p3b_s5_verify.py:1360", "row"),
        ("an integrity refusal (class S), not a failure string of a verdict", "enforced",
         "p3b_s5_r7_verify.py:55-58 (OSError subclass raised, never appended to a failure list)",
         ("raise", _e_raise_tool((b"[1, 2]", "json")), "MalformedToolArtifact")),
    ],
    # ------------------------------------------------------------------------------------------------ CALLS
    "CALLS · (reader invocation)": [
        ("exactly `python3 -B <READER_ABS> --run <run> --batch <B> --label <label> --step <1 or 7 or 10> --mode bytes "
         "--page <k> <S####>`, literal values only", "enforced", "p3b_s5_r7_universe.py:1141-1144; witness.py:296-305",
         "row"),
        ("`--run` = the bound run", "enforced", "p3b_s5_r7_witness.py:375-376",
         ("full", _e_full_reader_arg("run"), r"W2 reader call under run")),
        ("`--label` = the plan owner", "enforced", "p3b_s5_r7_witness.py:377-378",
         ("full", _e_full_reader_arg("label"), r"W2 reader call with label")),
        ("the source ∈ perm(run)", "enforced", "p3b_s5_r7_witness.py:379-380",
         ("full", _e_full_source_not_permitted, r"W8 reader call for S\d{4}, not permitted for this run")),
        ("The rev3 grammar does not apply", "descriptive", "scope statement", None),
        ("A refused, denied or malformed reader call (including page > n) is a stop", "enforced",
         "p3b_s5_r7_witness.py:384-395 (W4); page > n: the reader refuses (W4), a forged success fails W3 (:408-414)",
         ("xref", [("test_p3b_s5_r7_witness", "test_refused_malformed_denied_are_stop_conditions")])),
        ("The reader is never called on a decided binary file", "enforced",
         "p3b_s5_r7_evidence.py:308-309 (read although decided); the reader refuses it (W4)",
         ("xref", [("test_p3b_s5_r7_full", "test_reader_call_on_a_decided_binary_is_a_W4_stop")])),
    ],
    "CALLS · (Stage-2A scan tool)": [
        ("not permitted under R7: any Bash command other than the canonical reader invocation is W8", "enforced",
         "p3b_s5_r7_witness.py:296-305", "row"),
    ],
    "CALLS · (Read)": [
        ("a path ∈ I(run)", "enforced", "p3b_s5_r7_witness.py:309-312,333-335",
         ("xref", [("test_p3b_s5_r7_full", "test_T85_T86_T87_T88_input_reads_outside_I_run")])),
        ("read only within the file: a Read whose displayed range goes past the end of the file fails `content_match` "
         "(W8)", "enforced", "p3b_s5_r7_witness.py:89-99 (1 <= n <= len(lines)), :315-317",
         ("full", _e_full_read_past_eof, r"W8 read-input \S+: content_match false")),
        ("Hub runs display every line of R(run)", "audit",
         "not a verifier/witness check: R(run) coverage is report-only (§5.9a; p3b_s5_r7_orchestrate.py:824 "
         "RI-1b 'never raises on NOT-COVERED'); grep R(run)/hub in p3b_s5_r7_witness.py, p3b_s5_r7_verify.py: none. "
         "No mutation probe: the full fixture has no hub label (see report)", None),
    ],
    "CALLS · content_match": [
        ("true or false", "descriptive", "value type of a witness-derived field", None),
        ("derived by the witness, not written by the agent", "enforced", "p3b_s5_r7_witness.py:315-320", "row"),
    ],
    "CALLS · (Write)": [
        ("reading runs (UNIT, SINGLE): `ledger-p3b-r2/<run>/file-reading-records.jsonl`", "enforced",
         "p3b_s5_r7_universe.py:1136-1138; p3b_s5_r7_witness.py:345-351",
         ("full", _e_full_unit_writes_other_frr, r"W8 Write outside the run's permitted paths")),
        ("SINGLE and SYNTHESIS: also `objects.jsonl`, `register.jsonl`, `p1-gap.jsonl`", "enforced",
         "p3b_s5_r7_universe.py:1136-1138",
         ("full", _e_full_unit_writes_objects, r"W8 Write outside the run's permitted paths")),
        ("directories are pre-created", "descriptive", "orchestrator behaviour", None),
        ("A Write elsewhere, including `claim-evidence.json`, `S3-LINT.json`, `RUN-MANIFEST.json` and any scratch path, "
         "is W8", "enforced", "p3b_s5_r7_witness.py:349-351", "row"),
        ("The final bytes of a file are its last witnessed Write", "enforced", "p3b_s5_r7_witness.py:361-364",
         ("full", _e_full_second_write, r"W5 \S+: \S+/objects\.jsonl differs from its last witnessed Write")),
    ],
    "CALLS · (file edits)": [
        ("Edit and MultiEdit are forbidden (W8)", "enforced", "p3b_s5_r7_witness.py:353-356", "row"),
        ("to change a written file, re-Write the whole file", "descriptive", "guidance", None),
    ],
    "CALLS · (reads after the last Write)": [
        ("no reader call completes after the last Write of any permitted file of the run (W5)", "enforced",
         "p3b_s5_r7_witness.py:455-456", "row"),
    ],
    "CALLS · (call counts)": [
        ("at least one non-handback call per run", "enforced", "p3b_s5_r7_witness.py:212-215", "row"),
        ("the final run (SINGLE or SYNTHESIS) must Write", "enforced", "p3b_s5_r7_witness.py:457-458",
         ("full", _e_full_no_write, r"W5 \S+: the final run has no witnessed output Write")),
    ],
    "CALLS · (synthesis reader calls)": [
        ("no reader call", "enforced", "p3b_s5_r7_witness.py:373-374", "row"),
    ],
    "CALLS · (hub reads)": [
        ("no step-7 read", "enforced",
         "p3b_s5_verify.py:972-975 (on the R7 path over witnessed reads, :559); xref tests run the shared check at rev<7",
         ("xref", [("test_p3b_s5_verify", "test_step7_read_for_hub")])),
        # SPLIT: only stage-2 hit files are checked (see SPLIT_E)
        ("a step-10 read only of a file already read at step 1", "enforced",
         "p3b_s5_verify.py:976-978 — ONLY for stage-1 hit files (s10 & stage2_files); see SPLIT_E",
         ("xref", [("test_p3b_s5_verify", "test_hub_step10_hit_file_not_read_at_step1")])),
    ],
    "CALLS · (forbidden tools)": [
        ("Grep, Glob, Edit, MultiEdit, NotebookEdit, web tools and Agent spawning are W8", "enforced",
         "p3b_s5_r7_witness.py:353-356 (any non-allowed tool name)", "row"),
    ],
    "CALLS · (SEAL)": [
        ("a hold-out identifier", "enforced", "p3b_s5_r7_witness.py:276-285 (quarantine_hits over the tool input)",
         "row"),
        ("hold-out path token", "enforced", "p3b_s5_r7_witness.py:284-285",
         ("xref", [("test_p3b_s5_r7_witness", "test_T53_T88_holdout_is_seal_stop")])),
        # SPLIT: corpus paths are SEAL-checked only in Bash commands and Read paths (see SPLIT_E)
        ("or corpus path outside the reader in any tool input is a SEAL stop", "enforced",
         "p3b_s5_r7_witness.py:302-303 (Bash), :333-335 (Read path) ONLY; see SPLIT_E",
         ("xref", [("test_p3b_s5_r7_witness", "test_T49_T50_T51_T52_unauthorized_tools")])),
        ("Only the `content` of a Write to the run's own `objects.jsonl`, `register.jsonl` or `p1-gap.jsonl` is checked "
         "label-aware, honouring the label's allowed mentions as S3 does", "enforced", "p3b_s5_r7_witness.py:276-283",
         ("xref", [("test_p3b_s5_r7_witness", "test_H3_allowed_mention_in_reading_records_is_a_seal_stop")])),
        ("The path, every other Write, Bash, Read and every other tool input are checked strictly", "enforced",
         "p3b_s5_r7_witness.py:279-283",
         ("xref", [("test_p3b_s5_r7_witness", "test_H3_extra_input_key_on_a_permitted_write_is_strict"),
                   ("test_p3b_s5_r7_witness", "test_H3_allowed_token_in_a_non_permitted_write_is_a_seal_stop")])),
        ("Hold-out label names are strict everywhere", "enforced", "p3b_s5_common.py:213-215 (labels counted with or "
         "without a label)", ("xref", [("test_p3b_s5_r7_witness", "test_H3_holdout_label_name_in_a_write_is_a_seal_stop")])),
    ],
    "CALLS · (handback)": [
        ("the harness's final handback mechanism", "enforced", "p3b_s5_r7_universe.py:53, p3b_s5_r7_witness.py:290",
         "row"),
    ],
}

# Clauses whose ONE cell text carries an enforced and an unenforced part (cannot be split into non-overlapping
# substrings). Recorded under CLAUSES_E as enforced for the enforced part; the unenforced part needs an explicit marker
# appended right after the clause text in the cell (suggested wording), so the row becomes `partial`.


# (address, clause text) -> (verdict of the unchecked part, qualifier written after the marker, evidence)
SPLITS = {
    ("FRR · reading_state", "WHOLE-FILE ⇔ every page witnessed in the owning run"):
        ("pending", "the ⇐ direction; the ⇒ direction is checked",
         "a fully witnessed file recorded READ-PARTIAL (with a CONTRACT-DEVIATION escalation naming it) passes"),
    ("FRR · facts[*].change_candidate, facts[*].concepts, facts[*].type", "free non-empty string"):
        ("pending", "the string type; non-empty is checked", "change_candidate = 5 passes (p3b_s5_r7_evidence.py:222)"),
    ("FRR · pair_evidence_checks[*]", "`quote` a string or absent"):
        ("pending", "a JSON null quote is accepted; a non-string, non-null quote is checked",
         "a null quote with NOT-DETERMINABLE passes (p3b_s5_r7_evidence.py:136-137)"),
    ("CALLS · (hub reads)", "a step-10 read only of a file already read at step 1"):
        ("pending", "for a file that is not a stage-1 hit file; hit files are checked",
         "p3b_s5_verify.py:976-978 checks s10 ∩ stage2_files only; a non-hit step-10 read passes the shared hub check"),
    ("CALLS · (SEAL)", "or corpus path outside the reader in any tool input is a SEAL stop"):
        ("pending", "a corpus path in Write content, in a Write path or in another tool input; Bash commands and Read "
                    "paths are checked",
         "p3b_s5_r7_witness.py:302-303 (Bash), :333-335 (Read) only; a Write path fails W8, not SEAL"),
    ("OBJ · escalations[*]", "hub: one LOAD entry per hit-bearing absence dimension"):
        ("pending", "at most one per dimension; at least one is checked",
         "p3b_s5_verify.py:922-926 tests existence per dimension; a second LOAD for the same dimension is not failed"),
    # C4 re-check MINOR-C: the clause's mechanical PRESENCE part is PENDING (the clause verdict, with its qualifier);
    # its ADEQUACY part stays an audit criterion (second mark, after the first)
    ("OBJ · type_status", "CLOSED needs a cited row with a complete type signature"):
        ("audit", "adequacy: that the cited row gives a complete type signature",
         "rev3 §11.2 minimum evidence (OBJ · (§11.2 minimum evidence)); judging a type signature complete is semantic"),
    ("OBJ · mathematical_status", "NOT-APPLICABLE only with a reason"):
        ("audit", "adequacy of the reason", "rev3 §11.2 minimum evidence; whether a reason justifies NOT-APPLICABLE is "
                                            "semantic"),
    ("OBJ · mathematical_status", "INCONSISTENT needs two quoted statements"):
        ("audit", "adequacy: that the two statements are verbatim and contradict each other",
         "rev3 §11.2 minimum evidence; contradiction between statements is semantic"),
}
# qualifiers written after the marker of an unenforced clause (where only part of the clause's scope is unchecked)
QUALIFIERS = {
    ("OBJ · semantic_status", "and note are copied from the slice `semantic_status_mechanical`"):
        "the ROW-3 and ROW-4 note; the ROW-0 note is checked",
    ("OBJ · semantic_status_note", "ROW-0/3/4: copied from the slice"):
        "the ROW-3 and ROW-4 note; the ROW-0 note is checked",
    ("CALLS · (Read)", "Hub runs display every line of R(run)"):
        "an orchestrator report (RI-1b, §5.9a); it changes no verdict",
    ("OBJ · type_status", "CLOSED needs a cited row with a complete type signature"):
        "presence: a `status_basis.type_status` entry with non-empty `sources`",
    ("OBJ · mathematical_status", "NOT-APPLICABLE only with a reason"):
        "presence: a `status_basis.mathematical_status` entry with a non-empty `rule_or_reasoning`",
    ("OBJ · mathematical_status", "INCONSISTENT needs two quoted statements"):
        "presence: at least two quoted statements (two `sources` of `status_basis.mathematical_status`)",
}


CLAUSES = {**CLAUSES_A, **CLAUSES_B, **CLAUSES_C, **CLAUSES_D, **CLAUSES_E}
PROBE_KINDS = ("unit", "full", "parse", "xref", "raise", "full_absent")


def _clause_cells(addr):
    r = BY_ADDR[addr]
    return {"domain": r["domain"], "rule": r["rule"]}


def expected_mark(addr, text, verdict):
    """The exact text the cell must carry right after an unenforced clause (its mark and qualifier) and/or a split
    clause (the mark and qualifier of its second, unchecked part); None if none."""
    out = ""
    if verdict in MARKS:
        q = QUALIFIERS.get((addr, text))
        out += f" {MARKS[verdict]}" + (f" ({q})" if q else "")
    if (addr, text) in SPLITS:
        v, q, _ = SPLITS[(addr, text)]
        out += f" {MARKS[v]} ({q})"
    return out or None


def _clause_probes(kind):
    return [(addr, i, p) for addr, cl in CLAUSES.items() for i, (_, v, _, p) in enumerate(cl)
            if v == "enforced" and isinstance(p, tuple) and p[0] == kind]


def clause_counts():
    """{verdict: n} over all audited clauses; a split clause counts once for its own verdict and once for its second,
    unchecked part."""
    n = collections.Counter(v for cl in CLAUSES.values() for _, v, _, _ in cl)
    for (_, _), (v, _, _) in SPLITS.items():
        n[v] += 1
    return n


def partial_rows():
    return sorted(a for a, cl in CLAUSES.items()
                  if any(v in MARKS or (a, t) in SPLITS for t, v, _, _ in cl))


class ClauseAudit(unittest.TestCase):
    longMessage = False

    def test_every_agree_impl_partial_row_is_clause_audited(self):
        need = {r["address"] for r in ROWS if r["status"] in ("impl", "agree", "partial")}
        self.assertEqual(sorted(need - set(CLAUSES)), [])
        self.assertEqual(sorted(set(CLAUSES) - need), [])

    def test_clause_entries_are_well_formed(self):
        for addr, cl in CLAUSES.items():
            self.assertTrue(cl, addr)
            for text, verdict, evidence, probe in cl:
                with self.subTest(row=addr, clause=text[:40]):
                    self.assertIn(verdict, VERDICTS)
                    self.assertTrue(text.strip() and evidence.strip())
                    self.assertEqual(probe is None, verdict != "enforced")
        for (addr, text), (v, q, ev) in SPLITS.items():
            verdicts = [x for t, x, _, _ in CLAUSES[addr] if t == text]
            self.assertEqual(len(verdicts), 1, addr)
            self.assertIn(v, MARKS)
            self.assertNotEqual(v, verdicts[0], addr)        # a second part has another verdict than the clause
            self.assertTrue(q.strip() and ev.strip())
        for (addr, text) in QUALIFIERS:
            self.assertIn(text, [t for t, x, _, _ in CLAUSES[addr] if x in MARKS], addr)

    def test_clause_texts_are_disjoint_substrings_of_the_row_cells(self):
        for addr, cl in CLAUSES.items():
            cells = _clause_cells(addr)
            spans = []
            for text, *_ in cl:
                with self.subTest(row=addr, clause=text[:40]):
                    hits = [(c, m.start()) for c, s in cells.items() for m in re.finditer(re.escape(text), s)]
                    self.assertEqual(len(hits), 1, "a clause text must occur exactly once in the domain/rule cells")
                    spans.append((hits[0][0], hits[0][1], hits[0][1] + len(text)))
            for i, a in enumerate(spans):
                for b in spans[i + 1:]:
                    self.assertFalse(a[0] == b[0] and a[1] < b[2] and b[1] < a[2], (addr, "overlapping clauses"))

    def test_every_unenforced_clause_carries_its_marker(self):
        """Every audit / pending clause (and the unchecked part of every split clause) is followed in its cell by
        exactly its marker; no enforced or descriptive clause is followed by a marker."""
        for addr, cl in CLAUSES.items():
            cells = " ".join(_clause_cells(addr).values())
            for text, verdict, _, _ in cl:
                with self.subTest(row=addr, clause=text[:40]):
                    want = expected_mark(addr, text, verdict)
                    followed = [m for m in MARKS.values() if text + " " + m in cells]
                    if want is None:
                        self.assertEqual(followed, [])
                    else:
                        self.assertIn(text + want, cells)
                        self.assertEqual(len(followed), 1)

    def test_every_marker_belongs_to_a_registered_clause_and_status_follows(self):
        for r in ROWS:
            cells = r["domain"] + " " + r["rule"]
            n = sum(cells.count(m) for m in MARKS.values())
            cl = CLAUSES.get(r["address"], [])
            k = sum((v in MARKS) + ((r["address"], t) in SPLITS) for t, v, _, _ in cl)   # a clause may carry two marks
            with self.subTest(row=r["address"]):
                self.assertEqual(n, k)
                if r["status"] in ("impl", "agree", "partial"):
                    self.assertEqual(r["status"] == "partial", k > 0)
                else:
                    self.assertEqual(n, 0)

    def test_every_enforced_clause_of_a_multi_clause_row_has_its_own_probe(self):
        row_level = set(UNIT) | set(PARSE) | set(FULL) | set(XREF)
        for addr, cl in CLAUSES.items():
            enforced = [p for _, v, _, p in cl if v == "enforced"]
            with self.subTest(row=addr):
                self.assertLessEqual(sum(1 for p in enforced if p == "row"), 1)
                if any(p == "row" for p in enforced):
                    self.assertIn(addr, row_level)
                for p in enforced:
                    self.assertTrue(p == "row" or (isinstance(p, tuple) and p[0] in PROBE_KINDS), p)

    def test_clause_unit_probes(self):
        for addr, i, (_, mut, rx) in _clause_probes("unit"):
            with self.subTest(row=addr, clause=i):
                w = world()
                mut(w)
                self.assertTrue(any(re.search(rx, x) for x in unit_failures(w)), (addr, i))

    def test_clause_parse_probes(self):
        for addr, i, (_, raw, rx) in _clause_probes("parse"):
            with self.subTest(row=addr, clause=i):
                self.assertTrue(any(re.search(rx, x) for x in parse_failures(raw)), (addr, i))

    def test_clause_raise_probes(self):
        """Tool-artifact refusal clauses: the production loader raises the refusal (no failure string exists)."""
        for addr, i, (_, fn, exc) in _clause_probes("raise"):
            with self.subTest(row=addr, clause=i):
                with self.assertRaises(getattr(V7, exc)):
                    fn()

    def test_clause_cross_references_resolve(self):
        for addr, i, (_, refs) in _clause_probes("xref"):
            for mod, meth in refs:
                with self.subTest(row=addr, clause=i, test=meth):
                    self.assertEqual(len(_resolve(mod, meth)), 1, f"{addr}: {mod}.{meth}")

    def test_clause_counts(self):
        n = clause_counts()
        self.assertEqual(sum(n.values()), sum(len(cl) for cl in CLAUSES.values()) + len(SPLITS))
        self.assertEqual(sorted(a for a in CLAUSES if BY_ADDR[a]["status"] == "partial"), partial_rows())


class ClauseFullProbes(unittest.TestCase):
    """C4: the per-clause probes that need the production verifier on r7_full_fixture."""
    longMessage = False

    @classmethod
    def setUpClass(cls):
        import r7_full_fixture as FX
        cls.FX = FX
        cls.BASE = FX.base()

    def test_clause_full_probes(self):
        for addr, i, (_, mut, rx) in _clause_probes("full"):
            with self.subTest(row=addr, clause=i):
                body = self.FX.verify(self.BASE, mutate=mut)
                self.assertNotEqual(body["result"], "BATCH-PASS", (addr, i))
                self.assertTrue(any(re.search(rx, x) for x in body["failures"]), (addr, i))

    def test_clause_full_absent_probes(self):
        """Clearing clauses: the mutated batch is not BATCH-PASS and no failure matches (the failure is cleared)."""
        for addr, i, (_, mut, rx) in _clause_probes("full_absent"):
            with self.subTest(row=addr, clause=i):
                body = self.FX.verify(self.BASE, mutate=mut)
                self.assertNotEqual(body["result"], "BATCH-PASS", (addr, i))
                self.assertFalse([x for x in body["failures"] if re.search(rx, x)], (addr, i))


if __name__ == "__main__":
    unittest.main()
