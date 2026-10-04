#!/usr/bin/env python3
"""R7 VERIFY REPORT `evaluated` COUNTERS (G-LOG-0110: package v4.1 §3 H4 "per-check evaluated-item counters in the
verify report"; §5 pass criterion (ii)).

Per check, the number of items the R7 verifier actually EVALUATED (not the failures): a coverage statement, so that a
BATCH-PASS can be read together with how much each check had to look at (a check that evaluated nothing passes
vacuously). The counters are incremented WHERE THE CHECKS RUN (the Universe, Witness, Evidence and Reconstruction
contexts, the R7 composer and the rev7 path of p3b_s5_verify) through add(); p3b_s5_verify opens one collection per
verify() call and writes report() into the rev7 report body as `evaluated`. Revisions <= 6 get no key (their reports
stay byte-identical).

Counting never changes a verdict or a failure string: add() only increments a Counter; outside a collection (or with
ENABLED[0] False) it does nothing. The report is deterministic (every CHECKS id, sorted, 0 when nothing was evaluated)
and sanitized: check ids and integer counts only — no agent text, no S-id, no label. Value-dependent ids (claim family,
register kind, pair-check support, edge class) are mapped from CLOSED tuples; any other value counts under OTHER.
Pure Python; no I/O; one module instance (imported by name, so every context shares the active collection).
"""
import collections
import contextlib

CHECKS = {
    # ---------------------------------------------------------------- Universe (p3b_s5_r7_universe, p3b_s5_r7_verify)
    "U.binary_decision_records": "records of a header-bound BINARY-DECISIONS artifact validated (v2.6-DC3)",
    "U.binary_integrity_files": "required files checked for decision/resolver-byte agreement or an undecided binary",
    "U.input_manifest_entries": "frozen input-manifest entries checked for presence and sha256 at verification",
    "U.slice_views": "SLICE-VIEWs compared with the view derived from their frozen slice (v2.7 EG-2)",
    "U.validation_objects": "layer-A objects validated against the R7 closed schema (validation_violations)",
    "U.typing_locations": "S-id-bearing object locations evaluated by the typing registry (incl. hit_key exemptions)",
    "U.typing_hit_key_exemptions": "stage-2 ledger hit_key locations exempted by a byte-equal stage-1 ledger key (H3)",
    "U.meta_locations": "META-typed locations whose row rule was evaluated (meta_violations)",
    "U.register.GAP": "register records of kind GAP checked by register_violations",
    "U.register.HYPOTHESIS": "register records of kind HYPOTHESIS checked by register_violations",
    "U.register.METHODOLOGICAL-DEFICIENCY": "register records of kind METHODOLOGICAL-DEFICIENCY checked",
    "U.register.OBSERVATION": "register records of kind OBSERVATION checked by register_violations",
    "U.register.SCHEMA-LIMITATION": "register records of kind SCHEMA-LIMITATION checked by register_violations",
    "U.register.STRUCTURE-CANDIDATE": "register records of kind STRUCTURE-CANDIDATE checked by register_violations",
    "U.register.SUGGESTION-METHOD": "register records of kind SUGGESTION-METHOD checked by register_violations",
    "U.register.SUGGESTION-RESEARCH": "register records of kind SUGGESTION-RESEARCH checked by register_violations",
    "U.register.OTHER": "register records of any other (off-scale) kind checked by register_violations",
    "U.p1_gap_records": "P1-gap records checked by gap_violations",
    # ---------------------------------------------------------------- Witness (p3b_s5_r7_witness, p3b_s5_r7_verify)
    "W.dispatches": "orchestrator Agent dispatches carrying this batch's binding line evaluated (W2)",
    "W.agent_transcripts": "subagent transcripts evaluated for completion, chain and count (W1)",
    "W.tool_calls": "agent tool calls classified by the capability closure (W8)",
    "W.seal.label_aware": "SEAL checks on the content of a permitted record Write, label-aware (H3)",
    "W.seal.strict": "SEAL checks in strict mode (a whole tool input, or the non-content part of a permitted Write)",
    "W.reader_calls": "canonical reader calls evaluated (W2/W3/W4)",
    "W.reader_pages_recomputed": "reader pages whose page sha256 and byte range were recomputed from resolver bytes (W3)",
    "W.input_reads": "Read calls of a frozen input or an announced persisted output content-matched (W8)",
    "W.writes": "Write calls checked against the run's permitted write paths (W8)",
    "W.w5_last_writes": "permitted files compared with their last witnessed Write (W5)",
    "W.w5_unit_record_hashes": "unit record files compared with the hash printed at UNITS-VALIDATED (W5, R19)",
    "W.w5_assembly_files": "assembly files compared with the ASSEMBLED / FINAL-VALIDATED printed hashes (W5, H1(b))",
    "W.w5_declared_stages": "declared R7-PROVENANCE stages compared with the harness-derived stages (W5)",
    "W.w7_freeze_comparisons": "committed witness / digest freezes compared with the re-derived ones (W7, W7a)",
    # ---------------------------------------------------------------- Evidence (p3b_s5_r7_evidence, p3b_s5_r7_verify)
    "E.agent_lines_parsed": "non-blank lines of agent-written file-reading records parsed under the [PARSE] rules",
    "E.reading_records": "well-formed file-reading records evaluated (record_violations)",
    "E.facts": "well-formed facts evaluated (record_violations)",
    "E.anchor.fact": "fact quotes anchoring-evaluated on the owning run's witnessed pages",
    "E.anchor.pair_check": "YES / NO pair-check quotes anchoring-evaluated (row 37)",
    "E.anchor.object_quote": "object-level quote locations anchoring-evaluated (quote_violations)",
    "E.layer_a_quote_locations": "anchored-quote locations evaluated for the layer-A exemption (rows 11 / 11b)",
    "E.layer_a_quotes_anchored": "layer-A quote locations stripped as anchored (exempt from S3 / G-12 / G-01 tests)",
    "E.layer_a_quotes_open": "layer-A quote locations whose anchoring is open (W = U; undetermined channel)",
    "E.claims.timeline": "TIMELINE claims evaluated (claim -> fact -> record -> witnessed bytes)",
    "E.claims.birth": "BIRTH claims evaluated",
    "E.claims.absence": "absence FOUND claims evaluated",
    "E.claims.stage2": "stage-2 disposition FOUND claims evaluated",
    "E.claims.d4": "semantic_evidence.d4 CONTRADICTION claims evaluated",
    "E.claims.d5": "semantic_evidence.d5 TWO-CONCEPT claims evaluated",
    "E.claims.lifecycle": "superseded_by_sources LIFECYCLE claims evaluated",
    "E.claims.contradiction": "contradicted_by CONTRADICTION claims evaluated",
    "E.claims.census": "census_reading_disagreements CENSUS claims evaluated",
    "E.claims.dependency": "dependency-edge DEPENDENCY claims evaluated",
    "E.binary_decisions": "decided binaries of a label checked for the decided disposition (v2.6-DC3)",
    "E.reading_states": "required files' reading states checked by the reading rule",
    "E.census_absences": "GENUINELY-UNDEFINED absences checked for a complete census and no DEFINES fact",
    "E.rejected_by": "rejected_by members checked for WHOLE-FILE with complete witnessed coverage (row 19)",
    "E.w6_witnessed_reads": "witnessed reads reconciled against the READ-LOG (W6)",
    "E.w6_readlog_entries": "READ-LOG entries reconciled against the witness (W6)",
    # ---------------------------------------------------------------- Reconstruction (p3b_s5_r7_reconstruction)
    "R.s1_pair_checks.YES": "S1 pair-evidence checks evaluated with supports YES (distinct pair and source)",
    "R.s1_pair_checks.NO": "S1 pair-evidence checks evaluated with supports NO",
    "R.s1_pair_checks.NOT-DETERMINABLE": "S1 pair-evidence checks evaluated with supports NOT-DETERMINABLE",
    "R.s1_pair_checks.OTHER": "S1 pair-evidence checks evaluated with an off-scale supports value",
    "R.s2_birth_citations": "birth citations checked against the label's row sources (S2, row 23)",
    "R.s3_records": "records scanned by S3 (S-id ranges, quarantine)",
    "R.s3_layer_a_records": "layer-A records scanned by S3 for register ids and pointer phrases (rows 10 / 11)",
    "R.edge_class.R1-STRUCTURAL": "dependency edges whose derived class is R1-STRUCTURAL (D-6)",
    "R.edge_class.R2-EVIDENCED": "dependency edges whose derived class is R2-EVIDENCED (D-6)",
    "R.contradicted_by_relations": "contradicted_by relations checked for membership",
    "R.row20_d4": "contradicted_by sources checked for a semantic_evidence.d4 entry (row 20, INV R-3)",
    "R.precedence": "precedence derivations from A.10 dated positions (FD-1'c)",
    "R.positions.timeline": "dated positions derived for timeline points (D-5)",
    "R.positions.superseded": "file positions derived for superseded_by_sources entries (D-5, row 22)",
    "R.later_candidates": "later_support / later_refinement candidates evaluated for ESTABLISHED precedence (D-5)",
    "R.later_dropped": "later_* candidates dropped for lacking ESTABLISHED precedence (D-5; report later_dropped)",
    "R.lifecycle_objects": "objects checked for SUPERSEDED <=> superseded_by_sources (FD-3')",
    "R.empty_objects": "EMPTY-path labels checked by the EMPTY rules",
    # ---------------------------------------------------------------- rev7 path of p3b_s5_verify
    "V.output_lines_parsed": "object / register / P1-gap lines parsed under the R7 no-duplicate / non-finite rules",
    "V.g12_objects": "objects checked by G-12 layer A (rows 10 / 11b)",
    "V.g01_fid_objects": "objects checked for F-ids outside an anchored quote (G-01, row 11b)",
    "V.test_plans_hashed": "TEST-DEFINED test plans hashed by the verifier (H1, G1.5 D-7)",
    "V.hub_labels": "hub labels evaluated under the hub discipline (v1.7 §11.4)",
    "V.u_channel_notes": "hits routed to the undetermined channel (UNDETERMINED (no witness) notes)",
}

ENABLED = [True]                 # tests switch counting off to prove that it changes no verdict or failure
_ACTIVE = [None]                 # the collection of the verify() in progress (None: counting is a no-op)

CLAIM_FAMILY = {"timeline": "E.claims.timeline", "birth": "E.claims.birth", "absence": "E.claims.absence",
                "stage2": "E.claims.stage2", "d4": "E.claims.d4", "d5": "E.claims.d5",
                "lifecycle": "E.claims.lifecycle", "contra": "E.claims.contradiction", "census": "E.claims.census",
                "edge": "E.claims.dependency"}
REGISTER_KINDS = ("GAP", "HYPOTHESIS", "METHODOLOGICAL-DEFICIENCY", "OBSERVATION", "SCHEMA-LIMITATION",
                  "STRUCTURE-CANDIDATE", "SUGGESTION-METHOD", "SUGGESTION-RESEARCH")
PAIR_SUPPORTS = ("YES", "NO", "NOT-DETERMINABLE")
EDGE_CLASSES = ("R1-STRUCTURAL", "R2-EVIDENCED")


def add(check_id, n=1):
    """Count n evaluated items for check_id in the active collection (a no-op outside one)."""
    if check_id not in CHECKS:
        raise KeyError(f"unknown evaluated-counter id {check_id!r}")
    t = _ACTIVE[0]
    if t is not None and ENABLED[0] and n:
        t[check_id] += int(n)


def begin():
    """Open a collection (the previous one is restored by end); -> token."""
    tok = (collections.Counter(), _ACTIVE[0])
    _ACTIVE[0] = tok[0]
    return tok


def end(tok):
    _ACTIVE[0] = tok[1]
    return tok[0]


@contextlib.contextmanager
def collecting():
    tok = begin()
    try:
        yield tok[0]
    finally:
        end(tok)


def active():
    return _ACTIVE[0] is not None and ENABLED[0]


def report(counter):
    """The report map: every check id, sorted, with its count (0 when nothing was evaluated)."""
    return {k: int((counter or {}).get(k, 0)) for k in sorted(CHECKS)}


# ---------------------------------------------------------------- value -> id (closed tuples only)
def claim_id(cid):
    """The counter of a verifier-enumerated claim, by the family prefix of its id (U.claims)."""
    return CLAIM_FAMILY.get(str(cid).split(":", 1)[0])


def register_id(kind):
    return f"U.register.{kind}" if isinstance(kind, str) and kind in REGISTER_KINDS else "U.register.OTHER"


def pair_check_id(supports):
    return f"R.s1_pair_checks.{supports}" if isinstance(supports, str) and supports in PAIR_SUPPORTS \
        else "R.s1_pair_checks.OTHER"


def edge_class_id(cls):
    return f"R.edge_class.{cls}" if cls in EDGE_CLASSES else None


def add_claim(cid):
    """One evaluated claim, counted under its family (an id outside the closed families is not counted)."""
    k = claim_id(cid)
    if k is not None:
        add(k)


def add_edge_class(cls):
    k = edge_class_id(cls)
    if k is not None:
        add(k)


def add_pair_checks(records):
    """S1: the pair checks the S1 rule evaluates — one per distinct (pair_id, source_id), the last one kept (the same
    keying as p3b_s5_r6.s1_violations_v6), counted by its supports value. Records reach S1 well-formed (string pair_id,
    hashable source_id: p3b_s5_r7_evidence._well_formed_records)."""
    if not active():
        return
    got = {}
    for r in records or []:
        for ck in r.get("pair_evidence_checks") or []:
            got[(ck.get("pair_id"), r.get("source_id"))] = ck.get("supports")
    for sup in got.values():
        add(pair_check_id(sup))
